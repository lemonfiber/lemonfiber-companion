<?php

declare(strict_types=1);

use Modules\Kernel\Api\ACuratorsSync;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AFormatScored;
use Modules\Kernel\Api\ALimitChange;
use Modules\Kernel\Api\AnAutomation;
use Modules\Kernel\Api\APresetInForce;
use Modules\Kernel\Api\AScoreChange;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowAScoreStands;
use Modules\Kernel\Api\HowTheSyncWent;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\ItsProof;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\TheFormatsScored;
use Modules\Kernel\Api\TheLimitChanges;
use Modules\Kernel\Api\TheNamesASyncWrites;
use Modules\Kernel\Api\ThePresetsInForce;
use Modules\Kernel\Api\TheQualityChosen;
use Modules\Kernel\Api\TheQualitySyncs;
use Modules\Kernel\Api\TheScoreChanges;
use Modules\Kernel\Api\TheScoreExplained;
use Modules\Kernel\Api\WhatAChoiceMayBeMadeFrom;
use Modules\Kernel\Api\WhatAnAutomationRuns;
use Modules\Kernel\Api\WhatASyncWouldChange;
use Modules\Kernel\Api\WhatBecameOfTheChoice;
use Modules\Kernel\Api\WhatMusicIsSetTo;
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Kernel\Api\WhatTheScoreCameTo;
use Modules\Kernel\Api\WhatTheSyncWrote;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;
use Modules\Kernel\Api\WhenItSays;
use Modules\Kernel\Api\WhereASyncStands;
use Modules\Kernel\Api\WhichLimit;
use Modules\Kernel\Api\WhoScoresIt;
use Modules\Kernel\Api\Whose;
use Modules\Kernel\Api\WordsToChooseFrom;
use Modules\Operator\Internal\Screens\WhatTheAutomationIsDoing;
use Modules\Operator\Internal\ViewModels\AKindToExplainAsShown;
use Modules\Stacks\Api\AStacksScreen;
use Native\Mobile\Edge\NativeRouter;
use Tests\Support\AroundThePhone;
use Tests\Support\Catalogue;
use Tests\Support\Fakes\AKeychainInMemory;
use Tests\Support\Fakes\AppsSettingsThatOpen;
use Tests\Support\Fakes\AStackThatChoosesQuality;
use Tests\Support\Fakes\AStackThatRunsAutomations;
use Tests\Support\Fakes\FrozenClock;
use Tests\Support\Fakes\StacksInMemory;
use Tests\Support\WhatTheDeviceWouldDraw;

/** When the screen is drawn, in these tests. */
const WHEN_THE_AUTOMATIONS_ARE_READ = 1_795_563_600;

function theAutomatedStack(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('b', Fingerprint::CHARACTERS)),
    );
}

/** The quality answer around these syncs, as a rehearsal answers it where previewed. */
function theQualityAround(WhatBecameOfTheChoice $became, ACuratorsSync ...$syncs): TheQualityChosen
{
    return TheQualityChosen::reported(
        ThePresetsInForce::of(APresetInForce::reported('everything', 'balanced', 'Looks right on a TV.', '1080p', 'about 2 GB per hour', 'plays directly', transcodesHere: false)),
        WhatMusicIsSetTo::unset(),
        $became,
        customised: false,
        offered: WhatAChoiceMayBeMadeFrom::of(WordsToChooseFrom::under('presets'), WordsToChooseFrom::under('formats'), WordsToChooseFrom::under('media_types')),
        changes: '',
    )->syncing(TheQualitySyncs::these(...$syncs), rehearsed: $became === WhatBecameOfTheChoice::WouldSync);
}

/** Sonarr's sync, standing as said, writing what is said. */
function sonarrsSync(WhereASyncStands $stands, WhatASyncWouldChange $diff, WhatTheSyncWrote $applied, WhatTheProofSays $proof = WhatTheProofSays::Unproven): ACuratorsSync
{
    return ACuratorsSync::of('sonarr', 'tv', $stands, $diff, TheNamesASyncWrites::these('x265 is not scored'), ItsProof::of($proof, 'the sonarr instance', WhenItSays::unsaid(), $proof === WhatTheProofSays::Working ? '' : 'not read back yet'), $applied);
}

function aDiffThatWrites(): WhatASyncWouldChange
{
    return WhatASyncWouldChange::of(TheNamesASyncWrites::these('x265'), TheNamesASyncWrites::these('old'), TheNamesASyncWrites::these('Balanced'), TheScoreChanges::these(AScoreChange::unscored('Balanced', 'x265', 100), AScoreChange::scored('Balanced', 'HDR', 5, 50)), TheLimitChanges::these(ALimitChange::of('Balanced', WhichLimit::Cutoff, 10, 20)));
}

function aDiffThatWritesNothing(): WhatASyncWouldChange
{
    return WhatASyncWouldChange::of(TheNamesASyncWrites::these(), TheNamesASyncWrites::these(), TheNamesASyncWrites::these(), TheScoreChanges::these(), TheLimitChanges::these());
}

function theAutomationsScreen(AStackThatRunsAutomations $automations, ?AStackThatChoosesQuality $quality = null, bool $signedIn = true): WhatTheAutomationIsDoing
{
    $stack = theAutomatedStack();
    $keychain = AKeychainInMemory::working();

    if ($signedIn) {
        $keychain->keep($stack->id(), Session::of('a-session-not-a-secret'), Whose::theOperator());
    }

    $screen = new WhatTheAutomationIsDoing(
        $automations,
        $quality ?? AStackThatChoosesQuality::with(theQualityAround(WhatBecameOfTheChoice::Synced, sonarrsSync(WhereASyncStands::Drift, aDiffThatWrites(), WhatTheSyncWrote::nothing()))),
        $keychain,
        FrozenClock::at(Instant::atEpochSeconds(WHEN_THE_AUTOMATIONS_ARE_READ)),
        AroundThePhone::holding(StacksInMemory::holding($stack)),
        new AppsSettingsThatOpen(),
        AroundThePhone::listening(),
    );
    $screen->setParams(['stack' => $stack->id()->stored()]);

    return $screen;
}

/**
 * @param array<string, string> $with
 */
function anAutomationsLine(string $key, array $with = []): string
{
    return Catalogue::words()->for($key, $with);
}

function theAutomationsRunning(): TheAutomations
{
    return TheAutomations::these(
        AnAutomation::runs(WhatAnAutomationRuns::QualitySync, 'recyclarr', ItsProof::of(WhatTheProofSays::Unproven, 'the sonarr instance', WhenItSays::unsaid(), 'nothing has read the scores back yet')),
        AnAutomation::runs(WhatAnAutomationRuns::Metrics, 'prometheus', ItsProof::of(WhatTheProofSays::Working, 'every target', WhenItSays::at(Instant::atEpochSeconds(WHEN_THE_AUTOMATIONS_ARE_READ - 7_200)), '')),
        AnAutomation::runs(WhatAnAutomationRuns::CrossSeed, 'cross-seed', ItsProof::of(WhatTheProofSays::Unknown, 'a local item', WhenItSays::unsaid(), 'the client could not be read')),
    );
}

it('is served at its own path', function (): void {
    expect(data_get(NativeRouter::resolve(str_replace('{stack}', theAutomatedStack()->id()->stored(), AStacksScreen::Automations->value)), 'class'))->toBe(WhatTheAutomationIsDoing::class);
});

it('shows each automation the stack runs with its proof, never an unproven or unknown one as working', function (): void {
    $said = WhatTheDeviceWouldDraw::by(theAutomationsScreen(AStackThatRunsAutomations::with(theAutomationsRunning())))->said();

    expect($said)->toContain('recyclarr')
        ->and($said)->toContain(anAutomationsLine('automations.kind.quality-sync'))
        ->and($said)->toContain(anAutomationsLine('automations.proof.unproven'))
        ->and($said)->toContain(anAutomationsLine('automations.against', ['against' => 'the sonarr instance']))
        ->and($said)->toContain('nothing has read the scores back yet')
        ->and($said)->toContain(anAutomationsLine('automations.never_checked'))
        ->and($said)->toContain('prometheus')
        ->and($said)->toContain(anAutomationsLine('automations.kind.metrics'))
        ->and($said)->toContain(anAutomationsLine('automations.proof.working'))
        ->and($said)->toContain(anAutomationsLine('automations.checked', ['ago' => trans_choice('health.ago.hours', 2)]))
        ->and($said)->toContain(anAutomationsLine('automations.kind.cross-seed'))
        ->and($said)->toContain(anAutomationsLine('automations.proof.unknown'))
        ->and($said)->toContain('the client could not be read')
        ->and(array_count_values($said)[anAutomationsLine('automations.proof.working')])->toBe(1)
        ->and(array_count_values($said)[anAutomationsLine('automations.sync.open')])->toBe(1);
});

it('says so where the stack runs no automation, and shows none it does not run', function (): void {
    $said = WhatTheDeviceWouldDraw::by(theAutomationsScreen(AStackThatRunsAutomations::with(TheAutomations::these())))->said();

    expect($said)->toContain(anAutomationsLine('automations.nothing'))
        ->and($said)->not->toContain(anAutomationsLine('automations.kind.cleanup'))
        ->and($said)->not->toContain(anAutomationsLine('automations.sync.open'));
});

it('asks for a session rather than the automations where this device holds none', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning());
    $screen = theAutomationsScreen($automations, signedIn: false);

    expect($screen->answer()->went->isSignedIn)->toBeFalse()
        ->and($screen->theSync()->went->isSignedIn)->toBeFalse()
        ->and($automations->asked())->toBe([]);
});

it('says what stood in the way where the stack could not be asked', function (): void {
    $screen = theAutomationsScreen(AStackThatRunsAutomations::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));

    expect($screen->answer()->went->cameBack())->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine(KindOfObstacle::StackDidNotAnswer->said()));

    $screen = theAutomationsScreen(AStackThatRunsAutomations::with(theAutomationsRunning()), AStackThatChoosesQuality::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $screen->openTheSync();

    expect($screen->theSync()->went->cameBack())->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine(KindOfObstacle::StackDidNotAnswer->said()));
});

it('opens the quality sync on where each curator stands, offering a preview and no yes until one is shown', function (): void {
    $screen = theAutomationsScreen(AStackThatRunsAutomations::with(theAutomationsRunning()));
    $screen->openTheSync();
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($said)->toContain(anAutomationsLine('automations.sync.title'))
        ->and($said)->toContain(anAutomationsLine('automations.sync.curator', ['curator' => 'sonarr', 'media' => 'tv']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.state.drift'))
        ->and($said)->toContain(anAutomationsLine('automations.proof.unproven'))
        ->and($said)->toContain('x265 is not scored')
        ->and($said)->toContain(anAutomationsLine('automations.sync.preview'))
        ->and($said)->not->toContain(anAutomationsLine('automations.sync.apply'))
        ->and($said)->not->toContain(anAutomationsLine('automations.sync.previewed'))
        ->and($screen->mayApply())->toBeFalse();
});

it('previews every create, removal and score change, and applies only after that preview', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->syncing(
        WhatWasFoundOfTheQuality::found(theQualityAround(WhatBecameOfTheChoice::WouldSync, sonarrsSync(WhereASyncStands::Previewed, aDiffThatWrites(), WhatTheSyncWrote::plainly(HowTheSyncWent::Rehearsed)))),
        WhatWasFoundOfTheQuality::found(theQualityAround(WhatBecameOfTheChoice::Synced, sonarrsSync(WhereASyncStands::InSync, aDiffThatWrites(), WhatTheSyncWrote::plainly(HowTheSyncWent::Written), WhatTheProofSays::Working))),
    );
    $screen = theAutomationsScreen($automations);
    $screen->openTheSync();
    $screen->apply();

    expect($automations->asked())->toBe([]);

    $screen->preview();
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($said)->toContain(anAutomationsLine('automations.sync.previewed'))
        ->and($said)->toContain(anAutomationsLine('automations.sync.state.previewed'))
        ->and($said)->toContain(anAutomationsLine('automations.sync.applied.rehearsed'))
        ->and($said)->toContain(anAutomationsLine('automations.sync.format_created', ['format' => 'x265']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.format_removed', ['format' => 'old']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.profile_created', ['profile' => 'Balanced']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.score_new', ['profile' => 'Balanced', 'format' => 'x265', 'to' => '100']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.score', ['profile' => 'Balanced', 'format' => 'HDR', 'from' => '5', 'to' => '50']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.limit_changed', ['profile' => 'Balanced', 'limit' => anAutomationsLine('automations.sync.limit.cutoff'), 'from' => '10', 'to' => '20']))
        ->and($said)->toContain(anAutomationsLine('automations.sync.apply'))
        ->and($screen->mayApply())->toBeTrue();

    $screen->apply();
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect(array_values(array_diff($automations->asked(), ['automations'])))->toBe(['preview', 'sync'])
        ->and($said)->toContain(anAutomationsLine('automations.sync.state.in-sync'))
        ->and($said)->toContain(anAutomationsLine('automations.sync.applied.written'))
        ->and($said)->toContain(anAutomationsLine('automations.proof.working'))
        ->and($said)->not->toContain(anAutomationsLine('automations.sync.apply'))
        ->and($screen->mayApply())->toBeFalse();
});

it('offers no yes for a preview that would write nothing, and forgets a yes when the detail closes', function (): void {
    $nothing = AStackThatRunsAutomations::with(theAutomationsRunning())->syncing(
        WhatWasFoundOfTheQuality::found(theQualityAround(WhatBecameOfTheChoice::WouldSync, sonarrsSync(WhereASyncStands::InSync, aDiffThatWritesNothing(), WhatTheSyncWrote::plainly(HowTheSyncWent::Unchanged)))),
        WhatWasFoundOfTheQuality::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)),
    );
    $screen = theAutomationsScreen($nothing);
    $screen->openTheSync();
    $screen->preview();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine('automations.sync.nothing_to_write'))
        ->and($screen->mayApply())->toBeFalse();

    $writes = AStackThatRunsAutomations::with(theAutomationsRunning())->syncing(
        WhatWasFoundOfTheQuality::found(theQualityAround(WhatBecameOfTheChoice::WouldSync, sonarrsSync(WhereASyncStands::Previewed, aDiffThatWrites(), WhatTheSyncWrote::nothing()))),
        WhatWasFoundOfTheQuality::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)),
    );
    $screen = theAutomationsScreen($writes);
    $screen->openTheSync();
    $screen->preview();
    $screen->closeTheSync();

    expect($screen->mayApply())->toBeFalse()
        ->and($screen->syncOpen)->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine('automations.title'));
});

it('says each state a curator can stand in, and what applying did, in its own words', function (WhereASyncStands $stands, WhatTheSyncWrote $applied, string $said): void {
    $screen = theAutomationsScreen(AStackThatRunsAutomations::with(theAutomationsRunning()), AStackThatChoosesQuality::with(theQualityAround(WhatBecameOfTheChoice::Synced, sonarrsSync($stands, aDiffThatWritesNothing(), $applied))));
    $screen->openTheSync();
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($drawn)->toContain(anAutomationsLine($stands->saidOnTheScreen()))
        ->and($drawn)->toContain($said === '' ? anAutomationsLine($stands->saidOnTheScreen()) : $said);
})->with([
    'conflict, kept' => [WhereASyncStands::Conflict, WhatTheSyncWrote::kept('/config/sonarr.yml'), 'A hand edit was kept at /config/sonarr.yml'],
    'failed, refused' => [WhereASyncStands::Failed, WhatTheSyncWrote::refused('the key was refused'), 'The curator refused it: the key was refused'],
    'unreached' => [WhereASyncStands::Unreached, WhatTheSyncWrote::nothing(), ''],
    'source unavailable' => [WhereASyncStands::SourceUnavailable, WhatTheSyncWrote::nothing(), ''],
    'waiting' => [WhereASyncStands::Waiting, WhatTheSyncWrote::nothing(), ''],
    'unconfigured' => [WhereASyncStands::Unconfigured, WhatTheSyncWrote::nothing(), ''],
]);

it('says so where no curator is held to the preset', function (): void {
    $screen = theAutomationsScreen(AStackThatRunsAutomations::with(theAutomationsRunning()), AStackThatChoosesQuality::with(theQualityAround(WhatBecameOfTheChoice::Shown)));
    $screen->openTheSync();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine('automations.sync.none'));
});

it('asks once a frame, and again when asked again', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning());
    $screen = theAutomationsScreen($automations);
    WhatTheDeviceWouldDraw::by($screen);
    $screen->answer();

    expect($automations->asked())->toBe(['automations']);

    $screen->again();
    WhatTheDeviceWouldDraw::by($screen);

    expect($automations->asked())->toBe(['automations', 'automations']);
});

/** A release's score as `radarr` explains it, standing as given. */
function aScoreExplained(HowAScoreStands $stands, WhoScoresIt $scorer, string $why = '', AFormatScored ...$formats): WhatTheScoreCameTo
{
    $total = 0;

    foreach ($formats as $format) {
        $total += $format->score();
    }

    return WhatTheScoreCameTo::explained(TheScoreExplained::of('Sintel.2010.1080p.BluRay.x265', 'movies', $scorer, TheFormatsScored::these(...$formats), $stands->wasScored() ? $total : 0, $stands, $why));
}

/** The quality sync's detail, open, with `$release` typed and asked about as a film. */
function theScoreAskedAbout(AStackThatRunsAutomations $automations, string $release = 'Sintel.2010.1080p.BluRay.x265'): WhatTheAutomationIsDoing
{
    $screen = theAutomationsScreen($automations);
    $screen->openTheSync();
    $screen->release = $release;
    $screen->explainAs(KindOfTitle::Film->value);
    $screen->explain();

    return $screen;
}

it('explains a typed release as the curator filing it scores it: each format, the total, and where it stands', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained(
        HowAScoreStands::Taken,
        WhoScoresIt::profiled('radarr', 'Balanced', 10, 150),
        '',
        AFormatScored::of('x265', 100),
        AFormatScored::of('BluRay', 25),
    ));
    $said = WhatTheDeviceWouldDraw::by(theScoreAskedAbout($automations))->said();

    expect(array_values(array_diff($automations->asked(), ['automations'])))->toBe(['explain Sintel.2010.1080p.BluRay.x265 as movies'])
        ->and($said)->toContain(anAutomationsLine('automations.explain.title'))
        ->and($said)->toContain(anAutomationsLine(HowAScoreStands::Taken->saidOnTheScreen()))
        ->and($said)->toContain(anAutomationsLine('automations.explain.scored_by', ['curator' => 'radarr', 'profile' => 'Balanced', 'minimum' => '10', 'cutoff' => '150']))
        ->and($said)->toContain(anAutomationsLine('automations.explain.format_scores', ['format' => 'x265', 'score' => '100']))
        ->and($said)->toContain(anAutomationsLine('automations.explain.format_scores', ['format' => 'BluRay', 'score' => '25']))
        ->and($said)->toContain(anAutomationsLine('automations.explain.total', ['total' => '125']));
});

it('says where each scored total stands against the minimum and the cutoff', function (HowAScoreStands $stands, int $score): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained($stands, WhoScoresIt::profiled('radarr', 'Balanced', 10, 150), '', AFormatScored::of('x265', $score)));
    $said = WhatTheDeviceWouldDraw::by(theScoreAskedAbout($automations))->said();

    expect($said)->toContain(anAutomationsLine($stands->saidOnTheScreen()))
        ->and($said)->toContain(anAutomationsLine('automations.explain.total', ['total' => (string) $score]));
})->with([
    'below the minimum' => [HowAScoreStands::BelowMinimum, -50],
    'at the cutoff' => [HowAScoreStands::AtCutoff, 150],
]);

it('says a release no profile scores is not scored, and draws no total or score for it', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained(
        HowAScoreStands::Unprofiled,
        WhoScoresIt::unprofiled('radarr'),
        'no quality profile matches the movie',
        AFormatScored::of('x265', 0),
    ));
    $said = WhatTheDeviceWouldDraw::by(theScoreAskedAbout($automations))->said();

    expect($said)->toContain(anAutomationsLine(HowAScoreStands::Unprofiled->saidOnTheScreen()))
        ->and($said)->toContain(anAutomationsLine('automations.explain.asked_of', ['curator' => 'radarr']))
        ->and($said)->toContain('no quality profile matches the movie')
        ->and($said)->toContain(anAutomationsLine('automations.explain.format_matched', ['format' => 'x265']))
        ->and($said)->not->toContain(anAutomationsLine('automations.explain.format_scores', ['format' => 'x265', 'score' => '0']))
        ->and($said)->not->toContain(anAutomationsLine('automations.explain.total', ['total' => '0']));
});

it('says a release the curator could not be asked about cannot be told, with why, and claims no format for it', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained(HowAScoreStands::Unknown, WhoScoresIt::noCurator(), 'no curator files movies'));
    $said = WhatTheDeviceWouldDraw::by(theScoreAskedAbout($automations))->said();

    expect($said)->toContain(anAutomationsLine(HowAScoreStands::Unknown->saidOnTheScreen()))
        ->and($said)->toContain(anAutomationsLine('automations.explain.no_curator'))
        ->and($said)->toContain('no curator files movies')
        ->and($said)->not->toContain(anAutomationsLine('automations.explain.no_formats'))
        ->and($said)->not->toContain(anAutomationsLine('automations.explain.total', ['total' => '0']));
});

it('says what stood in the way where the score could not be asked', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(WhatTheScoreCameTo::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $screen = theScoreAskedAbout($automations);

    expect($screen->explained?->went->cameBack())->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(anAutomationsLine(KindOfObstacle::StackDidNotAnswer->said()));
});

it('asks nothing without a title, explains only as a series or a film, and forgets the score when the detail closes', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained(HowAScoreStands::Unknown, WhoScoresIt::noCurator(), 'no curator files movies'));
    $screen = theScoreAskedAbout($automations, '   ');

    expect($screen->mayExplain())->toBeFalse()
        ->and($screen->explained)->toBeNull()
        ->and(array_values(array_diff($automations->asked(), ['automations'])))->toBe([]);

    $screen->explainAs(KindOfTitle::Music->value);
    $screen->explainAs('juggling');

    expect($screen->explainedAs)->toBe(KindOfTitle::Film->value)
        ->and(array_map(static fn(AKindToExplainAsShown $kind): string => $kind->word, $screen->kindsToExplainAs()))->toBe([KindOfTitle::Film->value, KindOfTitle::Series->value]);

    $screen->release = 'Sintel';
    $screen->explainedAs = KindOfTitle::Music->value;
    $screen->explain();

    expect($screen->mayExplain())->toBeFalse()
        ->and($screen->explained)->toBeNull();

    $screen->explainAs(KindOfTitle::Series->value);
    $screen->explain();

    expect($screen->explained)->not->toBeNull()
        ->and(array_values(array_diff($automations->asked(), ['automations'])))->toBe(['explain Sintel as tv']);

    $screen->closeTheSync();

    expect($screen->explained)->toBeNull();
});

it('asks for a session rather than the score where this device holds none', function (): void {
    $automations = AStackThatRunsAutomations::with(theAutomationsRunning())->explaining(aScoreExplained(HowAScoreStands::Unknown, WhoScoresIt::noCurator(), 'no curator files movies'));
    $screen = theAutomationsScreen($automations, signedIn: false);
    $screen->release = 'Sintel';
    $screen->explain();

    expect($screen->explained?->went->isSignedIn)->toBeFalse()
        ->and($automations->asked())->toBe([]);
});
