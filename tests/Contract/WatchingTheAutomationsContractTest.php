<?php

declare(strict_types=1);

use Modules\Kernel\Api\ACuratorsSync;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\ALimitChange;
use Modules\Kernel\Api\AnAutomation;
use Modules\Kernel\Api\AScoreChange;
use Modules\Kernel\Api\ASyncPreviewed;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowTheSyncWent;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\ItsProof;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\ThePresetsInForce;
use Modules\Kernel\Api\TheQualityChosen;
use Modules\Kernel\Api\TheQualitySyncs;
use Modules\Kernel\Api\ThereIsNothingToAgreeTo;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatAChoiceMayBeMadeFrom;
use Modules\Kernel\Api\WhatAnAutomationRuns;
use Modules\Kernel\Api\WhatBecameOfTheChoice;
use Modules\Kernel\Api\WhatMusicIsSetTo;
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;
use Modules\Kernel\Api\WhenItSays;
use Modules\Kernel\Api\WordsToChooseFrom;
use Modules\Sdk\Api\Automators;
use Modules\Sdk\Api\PinnedClients;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;
use Tests\Support\Fakes\AStackThatRunsAutomations;
use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

afterEach(function (): void {
    MockClient::destroyGlobal();
});

/** When the proofs in these tests last ran. */
const WHEN_THE_PROOF_RAN = 1_795_563_600;

function aStackRunningAutomations(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('b', Fingerprint::CHARACTERS)),
    );
}

/** What both implementations answer with: one working, one not yet proven and never run, one the stack cannot tell. */
function theSameAutomations(): TheAutomations
{
    return TheAutomations::these(
        AnAutomation::runs(WhatAnAutomationRuns::QualitySync, 'recyclarr', ItsProof::of(WhatTheProofSays::Unproven, 'the sonarr instance', WhenItSays::unsaid(), 'nothing has read the scores back yet')),
        AnAutomation::runs(WhatAnAutomationRuns::Metrics, 'prometheus', ItsProof::of(WhatTheProofSays::Working, 'every target', WhenItSays::at(Instant::atEpochSeconds(WHEN_THE_PROOF_RAN)), '')),
        AnAutomation::runs(WhatAnAutomationRuns::CrossSeed, 'cross-seed', ItsProof::of(WhatTheProofSays::Unknown, 'a local item', WhenItSays::at(Instant::atEpochSeconds(WHEN_THE_PROOF_RAN)), 'the client could not be read')),
    );
}

/**
 * @param  list<mixed>|null     $automations
 * @return array<string, mixed>
 */
function whatAStackSaysOfItsAutomations(?array $automations = null): array
{
    return ['api_version' => 1, 'kind' => 'automations', 'data' => ['automations' => $automations ?? [
        ['kind' => 'quality-sync', 'name' => 'recyclarr', 'proof' => ['state' => 'unproven', 'against' => 'the sonarr instance', 'why' => 'nothing has read the scores back yet']],
        ['kind' => 'metrics', 'name' => 'prometheus', 'proof' => ['state' => 'working', 'against' => 'every target', 'checked' => WHEN_THE_PROOF_RAN]],
        ['kind' => 'cross-seed', 'name' => 'cross-seed', 'proof' => ['state' => 'unknown', 'against' => 'a local item', 'checked' => WHEN_THE_PROOF_RAN, 'why' => 'the client could not be read']],
    ]]];
}

/**
 * The quality envelope a sync answers with, one curator in it.
 *
 * @param  array<string, mixed> $sync
 * @param  list<string>         $leftOut each field of the payload left out
 * @return array<string, mixed>
 */
function whatAStackSaysOfItsSync(array $sync = [], bool $rehearsed = true, array $leftOut = []): array
{
    $data = [
        'choices' => [['means' => 'Looks right on a TV.', 'needs_transcoding_here' => false, 'preset' => 'balanced', 'resolution' => '1080p', 'scope' => 'everything', 'size_per_hour' => 'about 2 GB per hour', 'transcoding' => 'plays directly']],
        'customised' => false,
        'disposition' => $rehearsed ? 'would-sync' : 'synced',
        'music' => null,
        'offered' => ['formats' => ['lossless'], 'media_types' => ['tv'], 'presets' => ['balanced']],
        'rehearsed' => $rehearsed,
        'sync' => [[
            'curator' => 'sonarr',
            'media_type' => 'tv',
            'state' => 'previewed',
            'diff' => [
                'formats_created' => ['x265'],
                'formats_removed' => ['old'],
                'profiles_created' => ['Balanced'],
                'scores_changed' => [['profile' => 'Balanced', 'format' => 'x265', 'to' => 100], ['profile' => 'Balanced', 'format' => 'HDR', 'from' => 5, 'to' => 50]],
                'limits_changed' => [['profile' => 'Balanced', 'limit' => 'cutoff', 'from' => 10, 'to' => 20]],
            ],
            'differences' => ['x265 is not scored'],
            'proof' => ['state' => 'unproven', 'against' => 'sonarr', 'why' => 'not read back yet'],
            'applied' => ['outcome' => 'kept', 'path' => '/config/sonarr.yml'],
            ...$sync,
        ]],
    ];

    foreach ($leftOut as $field) {
        unset($data[$field]);
    }

    return ['api_version' => 1, 'kind' => 'quality', 'data' => $data];
}

/**
 * Both ways of asking, each set up to produce the same answer.
 *
 * @return array<string, Closure(): WatchingTheAutomations>
 */
function everyWayOfAskingAboutTheAutomations(MockResponse $answered, ?Obstacle $why = null): array
{
    return [
        'the fake' => static fn(): WatchingTheAutomations => $why instanceof Obstacle
            ? AStackThatRunsAutomations::met($why)
            : AStackThatRunsAutomations::with(theSameAutomations()),
        'the adapter' => static function () use ($answered): WatchingTheAutomations {
            MockClient::destroyGlobal();
            MockClient::global([$answered]);

            return new Automators(new PinnedClients(), SequencedEntropy::counting());
        },
    ];
}

function aProofSaid(ItsProof $proof): string
{
    return sprintf(
        '%s against %s checked %s why %s',
        $proof->says()->value,
        $proof->against(),
        $proof->checked()->either(
            at: static fn(Instant $at): TheWordCarriedOut => new TheWordCarriedOut((string) $at->epochSeconds()),
            unsaid: static fn(): TheWordCarriedOut => new TheWordCarriedOut('never'),
        )->said,
        $proof->why(),
    );
}

function everythingTheAutomationsSay(WatchingTheAutomations $asking): string
{
    return $asking->automations(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))->either(
        said: static function (TheAutomations $automations): TheWordCarriedOut {
            $said = [];

            foreach ($automations as $automation) {
                $said[] = sprintf('%s %s: %s', $automation->kind()->value, $automation->name(), aProofSaid($automation->proof()));
            }

            return new TheWordCarriedOut(implode(' | ', $said));
        },
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

function aCuratorsSyncSaid(ACuratorsSync $sync): string
{
    $scores = array_map(static fn(AScoreChange $score): string => sprintf('%s/%s %s>%d', $score->profile(), $score->format(), $score->from(
        was: static fn(int $from): TheWordCarriedOut => new TheWordCarriedOut((string) $from),
        unscored: static fn(): TheWordCarriedOut => new TheWordCarriedOut('none'),
    )->said, $score->to()), iterator_to_array($sync->diff()->scores(), preserve_keys: false));
    $limits = array_map(static fn(ALimitChange $limit): string => sprintf('%s/%s %d>%d', $limit->profile(), $limit->limit()->value, $limit->from(), $limit->to()), iterator_to_array($sync->diff()->limits(), preserve_keys: false));

    return sprintf(
        '%s %s %s +[%s] -[%s] profiles[%s] scores[%s] limits[%s] differs[%s] %s applied %s',
        $sync->curator(),
        $sync->mediaType(),
        $sync->stands()->value,
        implode(',', iterator_to_array($sync->diff()->formatsCreated(), preserve_keys: false)),
        implode(',', iterator_to_array($sync->diff()->formatsRemoved(), preserve_keys: false)),
        implode(',', iterator_to_array($sync->diff()->profilesCreated(), preserve_keys: false)),
        implode(',', $scores),
        implode(',', $limits),
        implode(',', iterator_to_array($sync->differences(), preserve_keys: false)),
        aProofSaid($sync->proof()),
        $sync->applied()->either(
            applied: static fn(HowTheSyncWent $went, string $said): TheWordCarriedOut => new TheWordCarriedOut(trim(sprintf('%s %s', $went->value, $said))),
            nothing: static fn(): TheWordCarriedOut => new TheWordCarriedOut('nothing'),
        )->said,
    );
}

function whatTheSyncCameTo(WhatWasFoundOfTheQuality $found): string
{
    return $found->either(
        found: static function (TheQualityChosen $chosen): TheWordCarriedOut {
            $said = [$chosen->wasRehearsed() ? 'rehearsed' : 'applied'];

            foreach ($chosen->syncs() as $sync) {
                $said[] = aCuratorsSyncSaid($sync);
            }

            return new TheWordCarriedOut(implode(' | ', $said));
        },
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

/** @return array{to: string, body: array<mixed>} */
function whatWasSentToSync(Response $recorded): array
{
    $body = $recorded->getPendingRequest()->body()?->all();

    return ['to' => $recorded->getPendingRequest()->getRequest()->resolveEndpoint(), 'body' => is_array($body) ? $body : []];
}

/** A preview the operator could apply. */
function aSyncToApply(): ASyncPreviewed
{
    return ASyncPreviewed::by(TheQualityChosen::reported(
        ThePresetsInForce::of(),
        WhatMusicIsSetTo::unset(),
        WhatBecameOfTheChoice::WouldSync,
        customised: false,
        offered: WhatAChoiceMayBeMadeFrom::of(WordsToChooseFrom::under('presets'), WordsToChooseFrom::under('formats'), WordsToChooseFrom::under('media_types')),
        changes: '',
    )->syncing(TheQualitySyncs::these(), rehearsed: true));
}

function automatorsAnswering(MockResponse ...$answered): Automators
{
    MockClient::destroyGlobal();
    MockClient::global($answered);

    return new Automators(new PinnedClients(), SequencedEntropy::counting());
}

it('comes away with each automation, what it runs, and its proof as the stack gave it', function (): void {
    $answered = MockResponse::make((string) json_encode(whatAStackSaysOfItsAutomations()));
    $said = [];

    foreach (everyWayOfAskingAboutTheAutomations($answered) as $which => $make) {
        $said[$which] = everythingTheAutomationsSay($make());
    }

    expect($said['the adapter'])->toBe($said['the fake'])
        ->and($said['the fake'])->toBe(sprintf(
            'quality-sync recyclarr: unproven against the sonarr instance checked never why nothing has read the scores back yet | metrics prometheus: working against every target checked %d why  | cross-seed cross-seed: unknown against a local item checked %d why the client could not be read',
            WHEN_THE_PROOF_RAN,
            WHEN_THE_PROOF_RAN,
        ));
});

it('comes away with nothing where the stack runs no automation', function (): void {
    expect(everythingTheAutomationsSay(automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsAutomations([]))))))->toBe('');
});

it('tells a session that has ended from a stack that is not answering', function (): void {
    $table = [
        [MockResponse::make('{"error":"no"}', 401), Obstacle::of(KindOfObstacle::CredentialWasRefused)],
        [MockResponse::make('{"error":"gone"}', 500), Obstacle::of(KindOfObstacle::StackDidNotAnswer)],
        [MockResponse::make('not json at all'), Obstacle::of(KindOfObstacle::AnswerCouldNotBeRead)],
    ];

    foreach ($table as [$answered, $why]) {
        foreach (everyWayOfAskingAboutTheAutomations($answered, $why) as $which => $make) {
            expect(everythingTheAutomationsSay($make()))->toBe($why->kind()->value, sprintf('%s / %s', $which, $why->kind()->value));
        }
    }
});

it('refuses an automation it cannot read, rather than drawing an unproven one as working', function (array $automations): void {
    /** @var list<mixed> $automations */
    expect(everythingTheAutomationsSay(automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsAutomations($automations))))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
})->with([
    'a kind it has no case for' => [[['kind' => 'juggling', 'name' => 'a', 'proof' => ['state' => 'working', 'against' => 'x']]]],
    'no kind' => [[['name' => 'a', 'proof' => ['state' => 'working', 'against' => 'x']]]],
    'no name' => [[['kind' => 'metrics', 'proof' => ['state' => 'working', 'against' => 'x']]]],
    'no proof' => [[['kind' => 'metrics', 'name' => 'a']]],
    'a proof that is not an object' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => 'working']]],
    'a proof state it has no case for' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => ['state' => 'running', 'against' => 'x']]]],
    'a proof against nothing' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => ['state' => 'working']]]],
    'a check that is not a moment' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => ['state' => 'working', 'against' => 'x', 'checked' => 'today']]]],
    'a check before the epoch' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => ['state' => 'working', 'against' => 'x', 'checked' => -1]]]],
    'a why that is not text' => [[['kind' => 'metrics', 'name' => 'a', 'proof' => ['state' => 'unproven', 'against' => 'x', 'why' => 7]]]],
    'an automation that is not an object' => [['metrics']],
]);

it('refuses an answer with no automations listed', function (): void {
    // `automations` is stood in for and not judged: it leaves out the list the contract requires, which is the case.
    expect(everythingTheAutomationsSay(automatorsAnswering(MockResponse::make((string) json_encode(['api_version' => 1, 'kind' => 'automations', 'data' => []])))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
});

it('previews the sync as a dry run and applies it without one, reading each curator\'s diff, proof and outcome', function (): void {
    $automators = automatorsAnswering(
        MockResponse::make((string) json_encode(whatAStackSaysOfItsSync())),
        MockResponse::make((string) json_encode(whatAStackSaysOfItsSync(['state' => 'in-sync', 'applied' => ['outcome' => 'written'], 'proof' => ['state' => 'working', 'against' => 'sonarr', 'checked' => WHEN_THE_PROOF_RAN]], rehearsed: false))),
    );
    $stack = aStackRunningAutomations();
    $session = Session::of('a-session-not-a-secret');

    $preview = $automators->previewTheSync($stack, $session);
    $applied = $automators->sync($stack, $session, aSyncToApply());

    [$rehearsal, $yes] = array_map(whatWasSentToSync(...), MockClient::global()->getRecordedResponses());

    expect(whatTheSyncCameTo($preview))->toBe('rehearsed | sonarr tv previewed +[x265] -[old] profiles[Balanced] scores[Balanced/x265 none>100,Balanced/HDR 5>50] limits[Balanced/cutoff 10>20] differs[x265 is not scored] unproven against sonarr checked never why not read back yet applied kept /config/sonarr.yml')
        ->and(whatTheSyncCameTo($applied))->toBe(sprintf('applied | sonarr tv in-sync +[x265] -[old] profiles[Balanced] scores[Balanced/x265 none>100,Balanced/HDR 5>50] limits[Balanced/cutoff 10>20] differs[x265 is not scored] working against sonarr checked %d why  applied written', WHEN_THE_PROOF_RAN))
        ->and($rehearsal['to'])->toBe('/api/actions/quality-sync')
        ->and($rehearsal['body']['dry_run'] ?? false)->toBeTrue()
        ->and($yes['to'])->toBe('/api/actions/quality-sync')
        ->and($yes['body']['dry_run'] ?? false)->toBeFalse();
});

it('reads a quality answer with no sync as no curator, and a refused write with its reason', function (): void {
    $none = whatAStackSaysOfItsSync(rehearsed: false, leftOut: ['sync']);

    expect(whatTheSyncCameTo(automatorsAnswering(MockResponse::make((string) json_encode($none)))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))))->toBe('applied')
        ->and(whatTheSyncCameTo(automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsSync(['applied' => ['outcome' => 'refused', 'why' => 'the key was refused']]))))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))))
        ->toEndWith('applied refused the key was refused')
        ->and(whatTheSyncCameTo(automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsSync(['applied' => null]))))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))))
        ->toEndWith('applied nothing');
});

it('builds no yes from an answer that was not a rehearsal', function (): void {
    $found = automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsSync(rehearsed: false))))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'));

    $found->either(
        found: static fn(TheQualityChosen $chosen): ASyncPreviewed => ASyncPreviewed::by($chosen),
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    );
})->throws(ThereIsNothingToAgreeTo::class);

it('refuses a curator\'s sync it cannot read, rather than drawing an unconfirmed write as in sync', function (array $sync): void {
    /** @var array<string, mixed> $sync */
    expect(whatTheSyncCameTo(automatorsAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsSync($sync))))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
})->with([
    'a state it has no case for' => [['state' => 'fine']],
    'no curator' => [['curator' => null]],
    'no kind of media' => [['media_type' => null]],
    'no diff' => [['diff' => null]],
    'a score with no target' => [['diff' => ['formats_created' => [], 'formats_removed' => [], 'profiles_created' => [], 'scores_changed' => [['profile' => 'p', 'format' => 'f']]]]],
    'a score that is not an object' => [['diff' => ['formats_created' => [], 'formats_removed' => [], 'profiles_created' => [], 'scores_changed' => ['f']]]],
    'a limit it has no case for' => [['diff' => ['formats_created' => [], 'formats_removed' => [], 'profiles_created' => [], 'scores_changed' => [], 'limits_changed' => [['profile' => 'p', 'limit' => 'ceiling', 'from' => 1, 'to' => 2]]]]],
    'a limit that is not an object' => [['diff' => ['formats_created' => [], 'formats_removed' => [], 'profiles_created' => [], 'scores_changed' => [], 'limits_changed' => ['cutoff']]]],
    'a created format that is not text' => [['diff' => ['formats_created' => [7], 'formats_removed' => [], 'profiles_created' => [], 'scores_changed' => []]]],
    'no differences' => [['differences' => null]],
    'no proof' => [['proof' => null]],
    'an outcome it has no case for' => [['applied' => ['outcome' => 'shrugged']]],
    'an outcome that is not an object' => [['applied' => 'written']],
    'a kept edit with no path' => [['applied' => ['outcome' => 'kept']]],
    'a refusal with no reason' => [['applied' => ['outcome' => 'refused']]],
]);

it('refuses a quality answer that does not say whether it was a rehearsal', function (): void {
    $answer = whatAStackSaysOfItsSync(leftOut: ['rehearsed']);

    expect(whatTheSyncCameTo(automatorsAnswering(MockResponse::make((string) json_encode($answer)))->previewTheSync(aStackRunningAutomations(), Session::of('a-session-not-a-secret'))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
});

it('stands in for a stack with what the contract accepts', function (): void {
    expect(WhatTheContractAccepts::complaintsAbout('AutomationsEnvelope', whatAStackSaysOfItsAutomations()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n")
        ->and(WhatTheContractAccepts::complaintsAbout('QualityEnvelope', whatAStackSaysOfItsSync()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n")
        ->and(WhatTheContractAccepts::complaintsAbout('QualityEnvelope', whatAStackSaysOfItsSync(['state' => 'in-sync', 'applied' => ['outcome' => 'written'], 'proof' => ['state' => 'working', 'against' => 'sonarr', 'checked' => WHEN_THE_PROOF_RAN]], rehearsed: false)))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n");
});
