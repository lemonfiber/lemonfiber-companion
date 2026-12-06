<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AFetch;
use Modules\Kernel\Api\ALanguageFetched;
use Modules\Kernel\Api\AnItemMissingSubtitles;
use Modules\Kernel\Api\ARefusalInItsWords;
use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\ASubtitleProvider;
use Modules\Kernel\Api\FindingSubtitles;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowAProviderStands;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\ItsProof;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\SubtitleLanguages;
use Modules\Kernel\Api\TheFetches;
use Modules\Kernel\Api\TheItemsMissingSubtitles;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\TheSubtitleProviders;
use Modules\Kernel\Api\WhatAFetchFound;
use Modules\Kernel\Api\WhatBecameOfTheWork;
use Modules\Kernel\Api\WhatTheFinderSays;
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Kernel\Api\WhenItSays;
use Modules\Kernel\Api\WhereTheFinderStands;
use Modules\Sdk\Api\PinnedClients;
use Modules\Sdk\Api\SubtitleFinders;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\Support\Fakes\AStackThatFindsSubtitles;
use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

afterEach(function (): void {
    MockClient::destroyGlobal();
});

/** When a provider in these tests answers again. */
const WHEN_THE_PROVIDER_ANSWERS_AGAIN = 1_795_567_200;

function aStackFindingSubtitles(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('b', Fingerprint::CHARACTERS)),
    );
}

/** What both implementations answer with: a degraded finder with a provider of each state, two items missing a language, and a fetch of each outcome. */
function theSameFinder(): TheSubtitleFinder
{
    $episode = ASubtitledItem::episode(KindOfTitle::Series, 42, 1, 3);
    $film = ASubtitledItem::whole(KindOfTitle::Film, 7);

    return TheSubtitleFinder::reported(
        WhereTheFinderStands::Degraded,
        'bazarr',
        SubtitleLanguages::these('nl', 'en'),
        TheSubtitleProviders::these(
            ASubtitleProvider::standing('opensubtitles', inUse: true, paid: false, account: true, stands: HowAProviderStands::Working),
            ASubtitleProvider::standing('addic7ed', inUse: false, paid: false, account: false, stands: HowAProviderStands::Off),
            ASubtitleProvider::rateLimited('podnapisi', inUse: true, paid: false, account: false, until: Instant::atEpochSeconds(WHEN_THE_PROVIDER_ANSWERS_AGAIN)),
            ASubtitleProvider::because('subdl', inUse: true, paid: true, account: true, stands: HowAProviderStands::Unavailable, why: 'it did not answer'),
            ASubtitleProvider::because('napiprojekt', inUse: true, paid: false, account: false, stands: HowAProviderStands::Refused, why: 'the key was refused'),
        ),
        TheItemsMissingSubtitles::these(
            AnItemMissingSubtitles::of($episode, SubtitleLanguages::these('nl')),
            AnItemMissingSubtitles::of($film, SubtitleLanguages::these('nl', 'en')),
        ),
        ItsProof::of(WhatTheProofSays::Unproven, 'a local item', WhenItSays::unsaid(), 'no test fetch has placed one yet'),
    )->fetching(
        TheFetches::these(
            AFetch::fetched($episode, WhatAFetchFound::these(ALanguageFetched::placed('/tv/show/s01e03.nl.srt', 'nl', 'opensubtitles'), ALanguageFetched::unfound('en', 'no provider had it'))),
            AFetch::rehearsed($film),
            AFetch::unanswered($film, 'the finder timed out'),
        ),
        rehearsed: false,
    );
}

/**
 * The `subtitles` envelope a stack answers with, matching {@see theSameFinder()}.
 *
 * @param  array<string, mixed> $with each field replaced
 * @param  list<string>         $leftOut each field of the payload left out
 * @return array<string, mixed>
 */
function whatAStackSaysOfItsSubtitles(array $with = [], array $leftOut = []): array
{
    $episode = ['which' => 'tv', 'id' => 42, 'episode' => ['season' => 1, 'number' => 3]];
    $film = ['which' => 'movies', 'id' => 7];
    $data = [
        'state' => 'degraded',
        'finder' => 'bazarr',
        'languages' => ['nl', 'en'],
        'providers' => [
            ['name' => 'opensubtitles', 'in_use' => true, 'paid' => false, 'account' => true, 'state' => 'working'],
            ['name' => 'addic7ed', 'in_use' => false, 'paid' => false, 'account' => false, 'state' => 'off'],
            ['name' => 'podnapisi', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['rate-limited' => ['until' => WHEN_THE_PROVIDER_ANSWERS_AGAIN]]],
            ['name' => 'subdl', 'in_use' => true, 'paid' => true, 'account' => true, 'state' => ['unavailable' => ['why' => 'it did not answer']]],
            ['name' => 'napiprojekt', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['refused' => ['why' => 'the key was refused']]],
        ],
        'missing' => [['item' => $episode, 'languages' => ['nl']], ['item' => $film, 'languages' => ['nl', 'en']]],
        'proof' => ['state' => 'unproven', 'against' => 'a local item', 'why' => 'no test fetch has placed one yet'],
        'fetched' => [
            ['item' => $episode, 'outcome' => ['state' => 'fetched', 'placed' => [['file' => '/tv/show/s01e03.nl.srt', 'language' => 'nl', 'provider' => 'opensubtitles']], 'unfound' => [['language' => 'en', 'why' => 'no provider had it']]]],
            ['item' => $film, 'outcome' => ['state' => 'rehearsed']],
            ['item' => $film, 'outcome' => ['state' => 'unanswered', 'why' => 'the finder timed out']],
        ],
        'rehearsed' => false,
        ...$with,
    ];

    foreach ($leftOut as $field) {
        unset($data[$field]);
    }

    return ['api_version' => 1, 'kind' => 'subtitles', 'data' => $data];
}

/**
 * Both ways of asking, each set up to produce the same answer.
 *
 * @return array<string, Closure(): FindingSubtitles>
 */
function everyWayOfAskingAboutSubtitles(MockResponse $answered, ?Obstacle $why = null): array
{
    return [
        'the fake' => static fn(): FindingSubtitles => $why instanceof Obstacle
            ? AStackThatFindsSubtitles::met($why)
            : AStackThatFindsSubtitles::with(theSameFinder()),
        'the adapter' => static fn(): FindingSubtitles => subtitleFindersAnswering($answered),
    ];
}

function subtitleFindersAnswering(MockResponse ...$answered): SubtitleFinders
{
    MockClient::destroyGlobal();
    MockClient::global($answered);

    return new SubtitleFinders(new PinnedClients(), SequencedEntropy::counting());
}

function aSubtitledItemSaid(ASubtitledItem $item): string
{
    return $item->either(
        whole: static fn(): TheWordCarriedOut => new TheWordCarriedOut(sprintf('%s %d', $item->filedAs()->value, $item->id())),
        episode: static fn(int $season, int $number): TheWordCarriedOut => new TheWordCarriedOut(sprintf('%s %d s%de%d', $item->filedAs()->value, $item->id(), $season, $number)),
    )->said;
}

function aSubtitleProviderSaid(ASubtitleProvider $provider): string
{
    return sprintf(
        '%s %s until %s why %s%s%s%s',
        $provider->name(),
        $provider->stands()->value,
        $provider->until()->either(
            at: static fn(Instant $at): TheWordCarriedOut => new TheWordCarriedOut((string) $at->epochSeconds()),
            unsaid: static fn(): TheWordCarriedOut => new TheWordCarriedOut('never'),
        )->said,
        $provider->why(),
        $provider->inUse() ? ' in use' : '',
        $provider->paid() ? ' paid' : '',
        $provider->needsAnAccount() ? ' account' : '',
    );
}

function aSubtitleFetchSaid(AFetch $fetch): string
{
    $found = [];

    foreach ($fetch->found() as $language) {
        $found[] = $language->wasPlaced()
            ? sprintf('placed %s from %s at %s', $language->language(), $language->provider(), $language->file())
            : sprintf('unfound %s: %s', $language->language(), $language->why());
    }

    return sprintf('fetch %s %s [%s] why %s', aSubtitledItemSaid($fetch->item()), $fetch->went()->value, implode(',', $found), $fetch->why());
}

function aSubtitleFinderSaid(TheSubtitleFinder $finder): string
{
    $said = [sprintf('%s by %s wants [%s]', $finder->stands()->value, $finder->finder(), implode(',', iterator_to_array($finder->languages(), preserve_keys: false)))];

    foreach ($finder->providers() as $provider) {
        $said[] = aSubtitleProviderSaid($provider);
    }

    foreach ($finder->missing() as $missing) {
        $said[] = sprintf('missing %s [%s]', aSubtitledItemSaid($missing->item()), implode(',', iterator_to_array($missing->languages(), preserve_keys: false)));
    }

    $said[] = sprintf('proof %s against %s why %s', $finder->proof()->says()->value, $finder->proof()->against(), $finder->proof()->why());

    foreach ($finder->fetched() as $fetch) {
        $said[] = aSubtitleFetchSaid($fetch);
    }

    $said[] = $finder->wasRehearsed() ? 'rehearsed' : 'done';

    return implode(' | ', $said);
}

function everythingTheFinderSays(WhatTheFinderSays $says): string
{
    return $says->either(
        said: static fn(TheSubtitleFinder $finder): TheWordCarriedOut => new TheWordCarriedOut(aSubtitleFinderSaid($finder)),
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

/** @param WhatBecameOfTheWork<TheSubtitleFinder> $became */
function whatTheSubtitleWorkCameTo(WhatBecameOfTheWork $became): string
{
    return $became->either(
        underway: static fn(Job $job): TheWordCarriedOut => new TheWordCarriedOut(sprintf('following %s', $job->shown())),
        answered: static fn(TheSubtitleFinder $finder): TheWordCarriedOut => new TheWordCarriedOut(aSubtitleFinderSaid($finder)),
        ended: static fn(): TheWordCarriedOut => new TheWordCarriedOut('ended'),
        refused: static fn(ARefusalInItsWords $why): TheWordCarriedOut => new TheWordCarriedOut(sprintf('refused: %s', $why->summary())),
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

function aSubtitleJobTakenOn(string $action, string $job): MockResponse
{
    return MockResponse::make((string) json_encode(['api_version' => 1, 'kind' => 'job', 'data' => ['action' => $action, 'job' => $job]]), 202);
}

it('comes away with the finder, each provider, each item missing a language, the proof and each fetch as the stack gave them', function (): void {
    $answered = MockResponse::make((string) json_encode(whatAStackSaysOfItsSubtitles()));
    $said = [];

    foreach (everyWayOfAskingAboutSubtitles($answered) as $which => $make) {
        $said[$which] = everythingTheFinderSays($make()->subtitles(aStackFindingSubtitles(), Session::of('a-session-not-a-secret')));
    }

    expect($said['the adapter'])->toBe($said['the fake'])
        ->and($said['the fake'])->toBe(implode(' | ', [
            'degraded by bazarr wants [nl,en]',
            'opensubtitles working until never why  in use account',
            'addic7ed off until never why ',
            sprintf('podnapisi rate-limited until %d why  in use', WHEN_THE_PROVIDER_ANSWERS_AGAIN),
            'subdl unavailable until never why it did not answer in use paid account',
            'napiprojekt refused until never why the key was refused in use',
            'missing tv 42 s1e3 [nl]',
            'missing movies 7 [nl,en]',
            'proof unproven against a local item why no test fetch has placed one yet',
            'fetch tv 42 s1e3 fetched [placed nl from opensubtitles at /tv/show/s01e03.nl.srt,unfound en: no provider had it] why ',
            'fetch movies 7 rehearsed [] why ',
            'fetch movies 7 unanswered [] why the finder timed out',
            'done',
        ]));
});

it('reads a finder the stack names none of, with no profile, provider, missing item or fetch', function (): void {
    $answered = whatAStackSaysOfItsSubtitles(['state' => 'unconfigured', 'finder' => null, 'languages' => [], 'providers' => [], 'missing' => []], leftOut: ['fetched']);

    expect(everythingTheFinderSays(subtitleFindersAnswering(MockResponse::make((string) json_encode($answered)))->subtitles(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'))))
        ->toBe('unconfigured by  wants [] | proof unproven against a local item why no test fetch has placed one yet | done');
});

it('tells a session that has ended from a stack that is not answering', function (): void {
    $table = [
        [MockResponse::make('{"error":"no"}', 401), Obstacle::of(KindOfObstacle::CredentialWasRefused)],
        [MockResponse::make('{"error":"gone"}', 500), Obstacle::of(KindOfObstacle::StackDidNotAnswer)],
        [MockResponse::make('not json at all'), Obstacle::of(KindOfObstacle::AnswerCouldNotBeRead)],
    ];

    foreach ($table as [$answered, $why]) {
        foreach (everyWayOfAskingAboutSubtitles($answered, $why) as $which => $make) {
            expect(everythingTheFinderSays($make()->subtitles(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'))))->toBe($why->kind()->value, sprintf('%s / %s', $which, $why->kind()->value));
        }
    }
});

it('refuses a finder it cannot read, rather than drawing an item as having its subtitles', function (array $with, array $leftOut): void {
    /** @var array<string, mixed> $with */
    /** @var list<string> $leftOut */
    expect(everythingTheFinderSays(subtitleFindersAnswering(MockResponse::make((string) json_encode(whatAStackSaysOfItsSubtitles($with, $leftOut))))->subtitles(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
})->with([
    'a state it has no case for' => [['state' => 'sleeping'], []],
    'no state' => [[], ['state']],
    'no languages' => [[], ['languages']],
    'a language that is not text' => [['languages' => [7]], []],
    'no providers' => [[], ['providers']],
    'no missing' => [[], ['missing']],
    'no proof' => [[], ['proof']],
    'no rehearsed' => [[], ['rehearsed']],
    'a finder that is not text' => [['finder' => 7], []],
    'a provider that is not an object' => [['providers' => ['opensubtitles']], []],
    'a provider with no name' => [['providers' => [['in_use' => true, 'paid' => false, 'account' => false, 'state' => 'working']]], []],
    'a provider not saying whether it is in use' => [['providers' => [['name' => 'a', 'paid' => false, 'account' => false, 'state' => 'working']]], []],
    'a provider not saying whether it is paid' => [['providers' => [['name' => 'a', 'in_use' => true, 'account' => false, 'state' => 'working']]], []],
    'a provider not saying whether it needs an account' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'state' => 'working']]], []],
    'a provider state it has no case for' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => 'sleeping']]], []],
    'a provider state word that needs more' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => 'refused']]], []],
    'a provider state with two arms' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['refused' => ['why' => 'x'], 'unavailable' => ['why' => 'y']]]]], []],
    'a provider state arm it has no case for' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['working' => ['why' => 'x']]]]], []],
    'a provider state arm that is not an object' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['refused' => 'x']]]], []],
    'a rate limit with no until' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['rate-limited' => []]]]], []],
    'a rate limit before the epoch' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['rate-limited' => ['until' => -1]]]]], []],
    'a refusal with no why' => [['providers' => [['name' => 'a', 'in_use' => true, 'paid' => false, 'account' => false, 'state' => ['refused' => []]]]], []],
    'a missing item that is not an object' => [['missing' => ['tv']], []],
    'a missing item with no item' => [['missing' => [['languages' => ['nl']]]], []],
    'a missing item of a kind it has no case for' => [['missing' => [['item' => ['which' => 'music', 'id' => 1], 'languages' => ['nl']]]], []],
    'a missing item with no id' => [['missing' => [['item' => ['which' => 'tv'], 'languages' => ['nl']]]], []],
    'a missing item with an episode that is not an object' => [['missing' => [['item' => ['which' => 'tv', 'id' => 1, 'episode' => 3], 'languages' => ['nl']]]], []],
    'a missing item with an episode with no season' => [['missing' => [['item' => ['which' => 'tv', 'id' => 1, 'episode' => ['number' => 3]], 'languages' => ['nl']]]], []],
    'a missing item with no languages' => [['missing' => [['item' => ['which' => 'tv', 'id' => 1]]]], []],
    'a fetch that is not an object' => [['fetched' => ['tv']], []],
    'a fetch with no outcome' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1]]]], []],
    'a fetch outcome it has no case for' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'lost']]]], []],
    'a fetch with no item' => [['fetched' => [['outcome' => ['state' => 'rehearsed']]]], []],
    'a fetch answered with nothing placed listed' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'fetched', 'unfound' => []]]]], []],
    'a fetch answered with nothing unfound listed' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'fetched', 'placed' => []]]]], []],
    'a placed subtitle with no file' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'fetched', 'placed' => [['language' => 'nl', 'provider' => 'a']], 'unfound' => []]]]], []],
    'a placed subtitle that is not an object' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'fetched', 'placed' => ['nl'], 'unfound' => []]]]], []],
    'an unfound language with no why' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'fetched', 'placed' => [], 'unfound' => [['language' => 'nl']]]]]], []],
    'an unanswered fetch with no why' => [['fetched' => [['item' => ['which' => 'tv', 'id' => 1], 'outcome' => ['state' => 'unanswered']]]], []],
]);

it('fetches for every item missing a language, for one item, and runs the proof, each through its action and followed by the job the stack named', function (): void {
    $fake = AStackThatFindsSubtitles::with(theSameFinder());
    $asked = [
        'every missing' => [static fn(FindingSubtitles $finding): WhatBecameOfTheWork => $finding->fetchEveryMissing(aStackFindingSubtitles(), Session::of('a-session-not-a-secret')), '/api/actions/subtitles-fetch', ['media_type' => null, 'item_id' => null]],
        'one item' => [static fn(FindingSubtitles $finding): WhatBecameOfTheWork => $finding->fetchFor(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'), ASubtitledItem::whole(KindOfTitle::Series, 42)), '/api/actions/subtitles-fetch', ['media_type' => 'tv', 'item_id' => 42]],
        'the proof' => [static fn(FindingSubtitles $finding): WhatBecameOfTheWork => $finding->prove(aStackFindingSubtitles(), Session::of('a-session-not-a-secret')), '/api/actions/subtitles-prove', []],
    ];

    foreach ($asked as $which => [$asking, $to, $body]) {
        $adapter = subtitleFindersAnswering(aSubtitleJobTakenOn('subtitles-fetch', AStackThatFindsSubtitles::THE_WORK));
        $said = whatTheSubtitleWorkCameTo($asking($adapter));
        $sent = MockClient::global()->getRecordedResponses()[0]->getPendingRequest();

        expect($said)->toBe(whatTheSubtitleWorkCameTo($asking($fake)), $which)
            ->and($said)->toBe(sprintf('following %s', AStackThatFindsSubtitles::THE_WORK), $which)
            ->and($sent->getRequest()->resolveEndpoint())->toBe($to, $which)
            ->and($sent->body()?->all() ?? [])->toBe($body, $which)
            ->and($sent->headers()->get('Idempotency-Key'))->toMatch('/\S/');
    }

    expect($fake->asked())->toBe(['fetch every missing', 'fetch tv 42', 'prove']);
});

it('reads what a fetch or a proof came to once its job answers, says one still going is underway, and one the stack no longer has is ended', function (): void {
    $follow = static fn(MockResponse $answered): string => whatTheSubtitleWorkCameTo(subtitleFindersAnswering($answered)->whatBecameOf(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'), Job::named('a-job')));

    expect($follow(MockResponse::make((string) json_encode(whatAStackSaysOfItsSubtitles()))))->toBe(aSubtitleFinderSaid(theSameFinder()))
        ->and($follow(MockResponse::make((string) json_encode(['api_version' => 1, 'kind' => 'job', 'data' => ['action' => 'subtitles-fetch', 'job' => 'a-job', 'state' => 'running']]), 202)))->toBe('following a-job')
        ->and($follow(MockResponse::make('{"error":"no such job"}', 404)))->toBe('ended')
        ->and($follow(MockResponse::make((string) json_encode(whatAStackSaysOfItsSubtitles(['state' => 'sleeping'])))))->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
});

it('reads a refusal of a fetch as the stack\'s own sentence', function (): void {
    $refused = MockResponse::make((string) json_encode(['api_version' => 1, 'kind' => 'error', 'data' => [
        'code' => 'HOST-7',
        'severity' => 'error',
        'state' => 'guided',
        'summary' => 'the stack runs no subtitle finder',
        'meaning' => 'No installed plugin finds subtitles, so nothing was fetched.',
        'remedies' => [['action' => 'List what is installed', 'detail' => 'lemonfiber plugin list']],
    ]]), 422);

    expect(whatTheSubtitleWorkCameTo(subtitleFindersAnswering($refused)->fetchEveryMissing(aStackFindingSubtitles(), Session::of('a-session-not-a-secret'))))
        ->toBe('refused: the stack runs no subtitle finder');
});

it('stands in for a stack with what the contract accepts', function (): void {
    expect(WhatTheContractAccepts::complaintsAbout('SubtitlesEnvelope', whatAStackSaysOfItsSubtitles()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n")
        ->and(WhatTheContractAccepts::complaintsAbout('SubtitlesEnvelope', whatAStackSaysOfItsSubtitles(['state' => 'unconfigured', 'finder' => null, 'languages' => [], 'providers' => [], 'missing' => []], leftOut: ['fetched'])))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n");
});
