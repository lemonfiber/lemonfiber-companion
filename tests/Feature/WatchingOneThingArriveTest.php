<?php

declare(strict_types=1);

use Modules\Kernel\Api\ALineItSaid;
use Modules\Kernel\Api\AWalkthrough;
use Modules\Kernel\Api\AWord;
use Modules\Kernel\Api\HearingTheJobs;
use Modules\Kernel\Api\HowTheImportLinked;
use Modules\Kernel\Api\HowTheWalkthroughIsGoing;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\KindOfWork;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackIsUnidentified;
use Modules\Kernel\Api\TheGlossary;
use Modules\Kernel\Api\TheLinesItSaid;
use Modules\Kernel\Api\WalkthroughStep;
use Modules\Kernel\Api\WhatElseItIsCalled;
use Modules\Kernel\Api\WhatTheServicesWereSaying;
use Modules\Kernel\Api\WhatToDoNext;
use Modules\Kernel\Api\WhatToWalk;
use Modules\Kernel\Api\WhatWasWalked;
use Modules\Kernel\Api\WhereItStopped;
use Modules\Kernel\Api\WhereTheWalkthroughIs;
use Modules\Kernel\Api\WhichWalk;
use Modules\Kernel\Api\WhyTheWalkthroughStopped;
use Modules\Operator\Internal\Screens\WatchingOneArrive;
use Modules\Operator\Internal\TheOnlyJob;
use Modules\Operator\Internal\ViewModels\AStepOnAsShown;
use Modules\Operator\Internal\ViewModels\TheWalkthroughAsRecorded;
use Modules\Operator\Internal\ViewModels\WhatTheWalkthroughTurnedOutToBe;
use Modules\Operator\Internal\ViewModels\WhereItStoppedAsShown;
use Modules\Stacks\Api\AStacksScreen;
use Modules\Wayfinding\Internal\TheMenu;
use Native\Mobile\Edge\NativeRouter;
use Tests\Support\Fakes\AKeychainInMemory;
use Tests\Support\Fakes\AStackThatExplainsItsWords;
use Tests\Support\Fakes\AStackThatNarrates;
use Tests\Support\Fakes\AStackThatWalksThrough;
use Tests\Support\Fakes\WorkLeftRunningInMemory;
use Tests\Support\TheWalkthroughScreenOfTheLoft;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WalkthroughsToFollow;
use Tests\Support\WhatTheDeviceWouldDraw;
use Tests\Support\WhatTheFieldsHold;

// Watching one thing arrive: a walkthrough started, followed while it runs,
// and its record drawn once it finishes.
//
// Here rather than in the operator module's own tests because a screen renders,
// and rendering needs the application.

/** A screen that started a walkthrough of `Big Buck Bunny` and has asked after it once. */
function aScreenThatWalked(
    AStackThatWalksThrough $walking,
    ?AKeychainInMemory $keychain = null,
    ?AStackThatExplainsItsWords $explaining = null,
    ?WorkLeftRunningInMemory $left = null,
): WatchingOneArrive {
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, $keychain, explaining: $explaining, left: $left);
    $screen->looking = 'Big Buck Bunny';
    $screen->walk();
    $screen->whileItRuns();

    return $screen;
}

/** The handle a return to the screen would follow, or a word saying there is none. */
function theWalkLeftOn(WorkLeftRunningInMemory $left): string
{
    return $left->whatWasLeft(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id(), KindOfWork::Walkthrough)->either(
        job: static fn(Job $job): TheWordCarriedOut => new TheWordCarriedOut($job->shown()),
        nothing: static fn(): TheWordCarriedOut => new TheWordCarriedOut('(nothing left running)'),
    )->said;
}

/** The handle of the walk the screen follows, or nothing where it follows none. */
function theWalkFollowedBy(WatchingOneArrive $screen): ?string
{
    return array_key_exists(TheOnlyJob::Followed->name, $screen->followed) ? $screen->followed[TheOnlyJob::Followed->name]->job->shown() : null;
}

/** A device that holds the handle of a walk an earlier screen left running on the stack. */
function aPhoneThatLeftAWalkRunning(string $job = AStackThatWalksThrough::THE_JOB): WorkLeftRunningInMemory
{
    return WorkLeftRunningInMemory::working()->leftBefore(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id(), KindOfWork::Walkthrough, Job::named($job));
}

/** What the screen was asked to walk, as the stack would be told. */
function whatItWasAskedToWalk(WhatToWalk $asked): string
{
    return $asked->either(
        named: static fn(string $item): TheWordCarriedOut => new TheWordCarriedOut($item),
        likeliest: static fn(): TheWordCarriedOut => new TheWordCarriedOut('(whatever is likely)'),
    )->said;
}

/** The record a finished screen holds, or a failure saying it holds none. */
function theRecordOn(WatchingOneArrive $screen): TheWalkthroughAsRecorded
{
    $record = $screen->answer()->record;

    if (! $record instanceof TheWalkthroughAsRecorded) {
        throw new RuntimeException('The screen holds no record, so this case read nothing.');
    }

    return $record;
}

/**
 * Where a line is drawn among the others, refused where it is not drawn at all.
 *
 * @param list<string> $drawn
 */
function whereItIsDrawn(array $drawn, mixed $said): int
{
    $at = array_search($said, $drawn, strict: true);

    return is_int($at) ? $at : throw new RuntimeException('That line is not drawn, so its place cannot be compared.');
}

/**
 * Every field of a state that carries no record, so a state is held to saying only its own.
 *
 * @return array{isSignedIn: bool, met: string, wasStarted: bool, isWorking: bool, hasEnded: bool, record: null, road: list<string>}
 */
function everythingAStateSays(WhatTheWalkthroughTurnedOutToBe $answer): array
{
    return [
        'isSignedIn' => $answer->stands->went->isSignedIn,
        'met' => $answer->stands->went->met,
        'wasStarted' => $answer->wasStarted,
        'isWorking' => $answer->stands->isWorking(),
        'hasEnded' => $answer->stands->hasEnded(),
        'record' => $answer->record instanceof TheWalkthroughAsRecorded ? throw new RuntimeException('a state without a record carried one') : null,
        'road' => $answer->road,
    ];
}

it('before a walk, asks only for the glossary and draws the road a walk takes', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $explaining = AStackThatExplainsItsWords::with(TheGlossary::of(
        AWord::explained('grab', 'Sending a release to the download client', '')->writtenAs(WhatElseItIsCalled::formsOf('grabbing')),
    ));
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, explaining: $explaining);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => true, 'met' => '', 'wasStarted' => false, 'isWorking' => false, 'hasEnded' => false, 'record' => null,
        'road' => ['choosing', 'searching', 'grabbing', 'downloading', 'importing', 'scanning', 'available'],
    ])
        ->and($walking->walked())->toBe([])
        ->and($walking->followed())->toBe([])
        ->and($explaining->askings())->toBe(1)
        ->and($drawn->said())->toContain(
            __('health.walkthrough.offer'),
            __('health.walkthrough.blank_picks'),
            __('health.walkthrough.road'),
            __('health.at_stage', ['stage' => 'choosing']),
            __('health.at_stage', ['stage' => 'grab']),
            __('stacks.words.in_place', ['word' => 'grab', 'short' => 'Sending a release to the download client']),
            __('health.at_stage', ['stage' => 'available']),
        )
        ->and($drawn->said())->not->toContain(__('health.walkthrough.no_road'))
        ->and($drawn->offers())->toContain(__('health.walkthrough.walk'))
        ->and($drawn->offers())->not->toContain(__('health.ask_again'))
        ->and(WhatTheFieldsHold::on($screen))->toBe(['']);
});

it('before a walk, says what stood in the way of reaching the machine, and leaves a way back', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, explaining: AStackThatExplainsItsWords::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => true, 'met' => KindOfObstacle::StackDidNotAnswer->said(), 'wasStarted' => true, 'isWorking' => false, 'hasEnded' => false, 'record' => null, 'road' => [],
    ])
        ->and($drawn->offers())->toContain(__('health.ask_again'))
        ->and($walking->walked())->toBe([]);
});

it('walks what was typed, empties the box, and says it is running', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking);
    $screen->looking = '  Big Buck Bunny ';

    $screen->walk();
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($walking->walked())->toHaveCount(1)
        ->and(whatItWasAskedToWalk($walking->walked()[0]))->toBe('Big Buck Bunny')
        ->and($screen->looking)->toBe('')
        ->and(theWalkFollowedBy($screen))->toBe(AStackThatWalksThrough::THE_JOB)
        ->and(everythingAStateSays($screen->answer()))->toBe([
            'isSignedIn' => true, 'met' => '', 'wasStarted' => true, 'isWorking' => true, 'hasEnded' => false, 'record' => null, 'road' => [],
        ])
        ->and($drawn->said())->toContain(
            __('health.walkthrough.walking'),
        )
        // Running, so there is no second walk to start and no record to draw.
        ->and($drawn->offers())->not->toContain(__('health.walkthrough.walk'))
        ->and($drawn->said())->not->toContain(__('health.walkthrough.record'));
});

it('leaves the choice to the stack where nothing was typed', function (string $typed): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking);
    $screen->looking = $typed;

    $screen->walk();

    expect(whatItWasAskedToWalk($walking->walked()[0]))->toBe('(whatever is likely)');
})->with(['nothing' => [''], 'only spaces' => ['   ']]);

it('asks after the handle it was given while the walk runs, and not once it has finished', function (): void {
    $running = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = aScreenThatWalked($running);
    $screen->answer();
    $screen->whileItRuns();
    $screen->answer();

    $finished = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked()));
    $done = aScreenThatWalked($finished);
    $done->answer();
    $done->whileItRuns();
    $done->answer();

    expect($running->followed())->toHaveCount(2)
        ->and($running->followed()[0]->shown())->toBe(AStackThatWalksThrough::THE_JOB)
        ->and($finished->followed())->toHaveCount(1);
});

it('asks again when asked to', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked()));
    $screen = aScreenThatWalked($walking);
    $screen->answer();
    $screen->again();
    $screen->answer();

    expect($walking->followed())->toHaveCount(2)
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->toContain(__('health.ask_again'));
});

it('draws every line as said and in the order said, as a record', function (): void {
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked())));
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();
    $saidAt = static fn(mixed $said): int => whereItIsDrawn($drawn, $said);

    expect($drawn)->toContain(__('health.walkthrough.record'), 'Searching indexers…', '3 indexers, 47 results', 'Available in Jellyfin')
        ->and($saidAt('Searching indexers…'))->toBeLessThan($saidAt('Selecting best match…'))
        ->and($saidAt('Selecting best match…'))->toBeLessThan($saidAt('Sending to download client…'))
        ->and($saidAt('Importing…'))->toBeLessThan($saidAt('Available in Jellyfin'))
        ->and($saidAt(__('health.walkthrough.record')))->toBeLessThan($saidAt('Searching indexers…'))
        // Nothing arrives line by line: the record is drawn whole, and nothing
        // on it says the walk is still going.
        ->and($drawn)->not->toContain(__('health.walkthrough.walking'));
});

it('carries every field of a walk that worked, and a line without a detail has none', function (): void {
    $record = theRecordOn(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked()))));
    $lines = [];

    foreach ($record->lines as $line) {
        $lines[] = [$line->step, $line->said, $line->detail];
    }

    expect($record->item)->toBe('Big Buck Bunny')
        ->and($record->alreadyHere)->toBeFalse()
        ->and($record->shapeSaid)->toBe(WhichWalk::Pipeline->saidOnTheScreen())
        ->and($record->stateSaid)->toBe(WhereTheWalkthroughIs::Complete->saidOnTheScreen())
        ->and($record->proves)->toBe('That every link from the indexers to the library works.')
        ->and($lines)->toBe([
            ['searching', 'Searching indexers…', '3 indexers, 47 results'],
            ['choosing', 'Selecting best match…', '1080p, matches your Balanced preset'],
            ['grabbing', 'Sending to download client…', 'SABnzbd, via usenet'],
            ['downloading', 'Downloading…', '2.1 GB · 14 MB/s · ~2m'],
            ['importing', 'Importing…', 'copied to /data/media/movies'],
            ['available', 'Available in Jellyfin', ''],
        ])
        ->and($record->suggestions)->toBe([])
        ->and($record->inBackground)->toBeFalse()
        ->and($record->linkSaid)->toBe(HowTheImportLinked::Copied->saidOnTheScreen())
        ->and(array_map(static fn(AStepOnAsShown $step): array => [$step->said, $step->leadsToWhereToWatch], $record->next))->toBe([
            [WhatToDoNext::MoreContent->saidOnTheScreen(), false],
            [WhatToDoNext::Household->saidOnTheScreen(), false],
            [WhatToDoNext::ClientApps->saidOnTheScreen(), true],
        ])
        ->and($record->stopped)->toEqual(WhereItStoppedAsShown::nowhere())
        ->and([$record->stopped->didStop, $record->stopped->step, $record->stopped->whySaid, $record->stopped->remedy, $record->stopped->logs])->toBe([false, '', '', '', []]);
});

it('names what to do next where it finished, and what the import did', function (): void {
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked())));
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    // The one next step this app has a screen for is a row that leads there,
    // saying where; the others are lines that lead nowhere.
    $offered = WhatTheDeviceWouldDraw::by($screen)->offers();

    expect($offered)->toContain(__(WhatToDoNext::ClientApps->saidOnTheScreen()))
        ->and($offered)->not->toContain(__(WhatToDoNext::MoreContent->saidOnTheScreen()))
        ->and($offered)->not->toContain(__(WhatToDoNext::Household->saidOnTheScreen()))
        ->and($drawn)->toContain(__('health.walkthrough.where_to_watch'))
        ->and(NativeRouter::resolve($screen->goes()->to(AStacksScreen::Clients)))->not->toBeNull();

    expect($drawn)->toContain(
        __('health.walkthrough.what_next'),
        __(WhatToDoNext::MoreContent->saidOnTheScreen()),
        __(WhatToDoNext::Household->saidOnTheScreen()),
        __(WhatToDoNext::ClientApps->saidOnTheScreen()),
        __(HowTheImportLinked::Copied->saidOnTheScreen()),
        __('health.walkthrough.walked', ['item' => 'Big Buck Bunny']),
        __(WhereTheWalkthroughIs::Complete->saidOnTheScreen()),
        __(WhichWalk::Pipeline->saidOnTheScreen()),
        __('health.walkthrough.proves', ['proves' => 'That every link from the indexers to the library works.']),
    )
        ->and($drawn)->not->toContain(__('health.walkthrough.in_background'))
        ->and($drawn)->not->toContain(__('health.walkthrough.suggested'));
});

it('draws no handover where it names nothing to do next', function (): void {
    $empty = WhatTheDeviceWouldDraw::by(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkOfSomethingAlreadyHere()))))->said();
    $none = WhatTheDeviceWouldDraw::by(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatMatchedNothing()))))->said();

    expect($empty)->not->toContain(__('health.walkthrough.what_next'))
        ->and($none)->not->toContain(__('health.walkthrough.what_next'));
});

it('says already here first and as its own outcome, never as a search that matched nothing', function (): void {
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkOfSomethingAlreadyHere())));
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();
    $already = __('health.walkthrough.already_here', ['item' => 'Sintel']);

    expect(theRecordOn($screen)->alreadyHere)->toBeTrue()
        ->and(theRecordOn($screen)->stopped->didStop)->toBeFalse()
        ->and($drawn)->toContain($already, __('health.walkthrough.in_background'), __(HowTheImportLinked::Hardlinked->saidOnTheScreen()))
        ->and(whereItIsDrawn($drawn, $already))->toBeLessThan(whereItIsDrawn($drawn, __(WhereTheWalkthroughIs::Complete->saidOnTheScreen())))
        ->and($drawn)->not->toContain(__(WhyTheWalkthroughStopped::NothingMatched->saidOnTheScreen()))
        ->and($drawn)->not->toContain(__('health.walkthrough.walked', ['item' => 'Sintel']));
});

it('says already here without a name where it never named what it found', function (): void {
    $walk = AWalkthrough::reported(
        WhichWalk::Pipeline,
        WhereTheWalkthroughIs::Complete,
        'That it works.',
        WhatWasWalked::nothingChosen(),
        TheLinesItSaid::of(),
        inBackground: false,
        alreadyHere: true,
    );
    $drawn = WhatTheDeviceWouldDraw::by(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done($walk))))->said();

    expect($drawn)->toContain(__('health.walkthrough.already_here_unnamed'), __('health.walkthrough.said_nothing'))
        ->and(theRecordOn(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done($walk))))->item)->toBe('');
});

it('names no item where it never chose one and nothing was already here', function (): void {
    $walk = AWalkthrough::reported(
        WhichWalk::Pipeline,
        WhereTheWalkthroughIs::Offered,
        'That it works.',
        WhatWasWalked::nothingChosen(),
        TheLinesItSaid::of(),
        inBackground: false,
        alreadyHere: false,
    );
    $drawn = WhatTheDeviceWouldDraw::by(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done($walk))))->said();

    expect($drawn)->toContain(__(WhereTheWalkthroughIs::Offered->saidOnTheScreen()))
        ->and($drawn)->not->toContain(__('health.walkthrough.already_here_unnamed'))
        ->and(array_filter($drawn, static fn(string $line): bool => str_contains($line, '“')))->toBe([]);
});

it('says where it stopped, why, what to try, and what the services were saying', function (): void {
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatMatchedNothing())));
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();
    $stopped = theRecordOn($screen)->stopped;

    expect($stopped->didStop)->toBeTrue()
        ->and($stopped->step)->toBe('searching')
        ->and($stopped->whySaid)->toBe(WhyTheWalkthroughStopped::NothingMatched->saidOnTheScreen())
        ->and($stopped->remedy)->toBe('Try one of the suggestions, which are well seeded.')
        ->and($stopped->logs)->toBe(['prowlarr: query returned 0 results', ''])
        ->and(theRecordOn($screen)->linkSaid)->toBe('')
        ->and(theRecordOn($screen)->next)->toBe([])
        ->and($drawn)->toContain(
            __('health.walkthrough.stopped_at', ['step' => 'searching']),
            __(WhyTheWalkthroughStopped::NothingMatched->saidOnTheScreen()),
            __('health.walkthrough.try', ['remedy' => 'Try one of the suggestions, which are well seeded.']),
            __('health.walkthrough.logs'),
            'prowlarr: query returned 0 results',
        )
        ->and($drawn)->not->toContain(__('health.walkthrough.no_logs'));
});

it('says the services said nothing where a stop carries no logs', function (): void {
    $walk = AWalkthrough::reported(
        WhichWalk::Pipeline,
        WhereTheWalkthroughIs::Failed,
        'That it works.',
        WhatWasWalked::nothingChosen(),
        TheLinesItSaid::of(ALineItSaid::withoutDetail(WalkthroughStep::Downloading, 'Downloading…')),
        inBackground: false,
        alreadyHere: false,
    )->stoppedAt(WhereItStopped::at(WalkthroughStep::Downloading, WhyTheWalkthroughStopped::Stalled, 'Look at the download client.', WhatTheServicesWereSaying::of()));

    expect(WhatTheDeviceWouldDraw::by(aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done($walk))))->said())
        ->toContain(__('health.walkthrough.no_logs'), __(WhyTheWalkthroughStopped::Stalled->saidOnTheScreen()));
});

it('offers what it suggests, and walks the one tapped', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatMatchedNothing()));
    $screen = aScreenThatWalked($walking);

    expect(WhatTheDeviceWouldDraw::by($screen)->offers())->toContain(
        __('health.walkthrough.walk_this', ['item' => 'Big Buck Bunny']),
        __('health.walkthrough.walk_this', ['item' => 'Sintel']),
    );

    $screen->walkSuggested(1);

    expect($walking->walked())->toHaveCount(2)
        ->and(whatItWasAskedToWalk($walking->walked()[1]))->toBe('Sintel');

    $screen->whileItRuns();
    $screen->walkSuggested(0);

    expect($walking->walked())->toHaveCount(3)
        ->and(whatItWasAskedToWalk($walking->walked()[2]))->toBe('Big Buck Bunny');
});

it('walks nothing for a place the suggestions do not have, or before there are any', function (int $place): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatMatchedNothing()));
    $screen = aScreenThatWalked($walking);

    $screen->walkSuggested($place);

    $running = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $still = aScreenThatWalked($running);
    $still->walkSuggested(0);

    $fresh = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($fresh)->walkSuggested(0);

    expect($walking->walked())->toHaveCount(1)
        ->and($running->walked())->toHaveCount(1)
        ->and($fresh->walked())->toBe([]);
})->with(['past the end' => [2], 'before the start' => [-1]]);

it('draws each step as the glossary\'s word for it, explained in place', function (): void {
    $explaining = AStackThatExplainsItsWords::with(TheGlossary::of(
        AWord::explained('search', 'Looking through the indexers for a release', '')->writtenAs(WhatElseItIsCalled::formsOf('searching')),
    ));
    $drawn = WhatTheDeviceWouldDraw::onTheSecondFrame(aScreenThatWalked(
        AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked())),
        explaining: $explaining,
    ))->said();

    expect($drawn)->toContain(
        __('health.at_stage', ['stage' => 'search']),
        __('stacks.words.in_place', ['word' => 'search', 'short' => 'Looking through the indexers for a release']),
        // A step the glossary does not carry is drawn as it came, unexplained.
        __('health.at_stage', ['stage' => 'grabbing']),
    )
        ->and($drawn)->not->toContain(__('health.at_stage', ['stage' => 'searching']))
        ->and($explaining->askings())->toBe(1);
});

it('reads where a walk got to on a frame of its own, and explains its steps on the next', function (): void {
    $explaining = AStackThatExplainsItsWords::with(TheGlossary::of(
        AWord::explained('search', 'Looking through the indexers for a release', '')->writtenAs(WhatElseItIsCalled::formsOf('searching')),
    ));
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked()));
    $screen = aScreenThatWalked($walking, explaining: $explaining);
    $screen->again();
    $first = WhatTheDeviceWouldDraw::by($screen)->said();
    $askedOnTheFirst = $explaining->askings();
    $waited = $screen->waitsForTheNextFrame();
    $second = WhatTheDeviceWouldDraw::by($screen)->said();
    $explained = __('stacks.words.in_place', ['word' => 'search', 'short' => 'Looking through the indexers for a release']);

    expect([$askedOnTheFirst, $waited, in_array($explained, $first, strict: true)])->toBe([0, true, false])
        ->and($explaining->askings())->toBe(1)
        ->and($second)->toContain($explained);
});

it('reads a walk that finished while nobody was looking the same as one that was watched', function (): void {
    // The handle is all a screen keeps. One opened again after the walk has
    // finished asks once, and draws the same record in the same order.
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked()));
    $left = WorkLeftRunningInMemory::working();
    $watched = aScreenThatWalked($walking, left: $left);
    $returnedTo = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: $left);

    expect(WhatTheDeviceWouldDraw::by($returnedTo)->said())->toBe(WhatTheDeviceWouldDraw::by($watched)->said())
        ->and($walking->walked())->toHaveCount(1);
});

it('says while a walk runs that leaving does not stop it, and keeps what to find it by', function (): void {
    $left = WorkLeftRunningInMemory::working();
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()), left: $left);
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($drawn)->toContain(__('health.walkthrough.leaving'))
        ->and($drawn)->not->toContain(__('health.walkthrough.leaving_not_noted'))
        ->and($screen->willBeFoundAgain)->toBeTrue()
        ->and(theWalkLeftOn($left))->toBe(AStackThatWalksThrough::THE_JOB);
});

it('says coming back will not find a walk this phone could not note, and still follows it here', function (): void {
    // The walk goes on either way; what is lost is the way back to it, and
    // this screen is the last place anybody can be told. Said on every frame
    // while it runs, not only on the one that started it.
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $left = WorkLeftRunningInMemory::refusing();
    $screen = aScreenThatWalked($walking, left: $left);
    $screen->whileItRuns();
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($drawn)->toContain(__('health.walkthrough.leaving_not_noted'))
        ->and($drawn)->not->toContain(__('health.walkthrough.leaving'))
        ->and($screen->answer()->stands->isWorking())->toBeTrue()
        ->and($walking->followed())->toHaveCount(2)
        ->and($walking->followed()[1]->shown())->toBe(AStackThatWalksThrough::THE_JOB)
        ->and(theWalkLeftOn($left))->toBe('(nothing left running)');
});

it('shows where a walk left running got to when the screen is opened again, and starts nothing', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $returnedTo = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: aPhoneThatLeftAWalkRunning());
    $drawn = WhatTheDeviceWouldDraw::by($returnedTo);

    expect(theWalkFollowedBy($returnedTo))->toBe(AStackThatWalksThrough::THE_JOB)
        ->and(everythingAStateSays($returnedTo->answer()))->toBe([
            'isSignedIn' => true, 'met' => '', 'wasStarted' => true, 'isWorking' => true, 'hasEnded' => false, 'record' => null, 'road' => [],
        ])
        ->and($drawn->said())->toContain(__('health.walkthrough.walking'), __('health.walkthrough.leaving'))
        ->and($drawn->said())->not->toContain(__('health.walkthrough.leaving_not_noted'))
        ->and($drawn->offers())->not->toContain(__('health.walkthrough.walk'))
        ->and($walking->walked())->toBe([])
        ->and($walking->followed())->toHaveCount(1)
        ->and($walking->followed()[0]->shown())->toBe(AStackThatWalksThrough::THE_JOB);
});

it('hears the stage a walk left running is at from the first wake after the screen is opened again', function (): void {
    // Opening the screen reads the device and waits on nothing, so the stream
    // is not opened on the way in; the wake that asks after the handle is the
    // first one that listens.
    $narrating = AStackThatNarrates::holdingOpen(TheWalkthroughScreenOfTheLoft::aStepTheWalkSaid(WalkthroughStep::Downloading, 'Downloading Big Buck Bunny', '40% of 1.2 GB'));
    $returnedTo = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(
        AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()),
        left: aPhoneThatLeftAWalkRunning(),
        narrating: $narrating,
    );

    $drawn = WhatTheDeviceWouldDraw::by($returnedTo)->said();

    // Nothing has failed before the first wake, so the stage is one not said
    // yet rather than one that could not be heard.
    expect($returnedTo->answer()->stands->isWorking())->toBeTrue()
        ->and($narrating->asked())->toBe(0)
        ->and($drawn)->toContain(__('health.walkthrough.stage_not_said_yet'))
        ->and($drawn)->not->toContain(__('health.walkthrough.stage_unheard'));

    $returnedTo->whileItRuns();

    expect(WhatTheDeviceWouldDraw::by($returnedTo)->said())->toContain(
        __('health.walkthrough.at_stage_now', ['stage' => 'downloading']),
        'Downloading Big Buck Bunny',
    )
        ->and($narrating->asked())->toBe(1);
});

it('opens on the road where no walk was left running', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: WorkLeftRunningInMemory::working());

    expect(theWalkFollowedBy($screen))->toBeNull()
        ->and($screen->answer()->wasStarted)->toBeFalse()
        ->and($walking->followed())->toBe([]);
});

it('keeps a finished record for the next return', function (): void {
    $left = aPhoneThatLeftAWalkRunning();
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::done(WalkthroughsToFollow::aWalkThatWorked())), left: $left);

    expect(theRecordOn($screen)->item)->toBe('Big Buck Bunny')
        ->and(theWalkLeftOn($left))->toBe(AStackThatWalksThrough::THE_JOB);
});

it('lets go of a walk the stack no longer knows, so the next opening offers a new one', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::noOutcome());
    $left = aPhoneThatLeftAWalkRunning();
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: $left);

    expect($screen->answer()->stands->hasEnded())->toBeTrue()
        ->and(theWalkLeftOn($left))->toBe('(nothing left running)')
        ->and(TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: $left)->answer()->wasStarted)->toBeFalse()
        ->and($walking->followed())->toHaveCount(1);
});

it('lets go of the walk before it when another is asked for, even where the start is refused', function (): void {
    $left = aPhoneThatLeftAWalkRunning('an-earlier-walk');
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)), left: $left);

    // Opened on the earlier walk, and moved on from it by asking for another.
    expect(theWalkFollowedBy($screen))->toBe('an-earlier-walk');

    $screen->walk();

    expect(theWalkLeftOn($left))->toBe('(nothing left running)')
        ->and(theWalkFollowedBy($screen))->toBeNull();
});

it('keeps the walk left running where the stack cannot be reached or the session has ended', function (): void {
    // The walk is on the stack whoever can reach it, so neither is a reason to
    // lose the way back to it: reaching it again, or signing in again, finds it.
    $unreached = aPhoneThatLeftAWalkRunning();
    TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)), left: $unreached)->answer();

    $signedOut = aPhoneThatLeftAWalkRunning();
    TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()), signedIn: false, left: $signedOut)->answer();

    expect(theWalkLeftOn($unreached))->toBe(AStackThatWalksThrough::THE_JOB)
        ->and(theWalkLeftOn($signedOut))->toBe(AStackThatWalksThrough::THE_JOB);
});

it('says a walk the stack no longer knows has no outcome, which is not a failure', function (): void {
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::noOutcome()));
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => true, 'met' => '', 'wasStarted' => true, 'isWorking' => false, 'hasEnded' => true, 'record' => null, 'road' => [],
    ])
        ->and($drawn->said())->toContain(__('health.walkthrough.no_outcome'), __('health.walkthrough.no_outcome_action'))
        ->and($drawn->offers())->toContain(__('health.walkthrough.walk'));
});

it('says what stood in the way of starting one, and follows nothing', function (): void {
    $walking = AStackThatWalksThrough::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer));
    // A handle from an earlier walk is not one this start answered, so it is
    // not kept to be followed.
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, left: aPhoneThatLeftAWalkRunning('an-earlier-walk'));
    $screen->walk();

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => true, 'met' => KindOfObstacle::StackDidNotAnswer->said(), 'wasStarted' => true, 'isWorking' => false, 'hasEnded' => false, 'record' => null, 'road' => [],
    ])
        ->and($screen->answer()->stands->went->remedy)->toEqual(KindOfObstacle::StackDidNotAnswer->remedy())
        ->and(theWalkFollowedBy($screen))->toBeNull()
        ->and($walking->followed())->toBe([]);
});

it('lets go of a session the stack refused, before a walk, starting or following', function (): void {
    $before = AKeychainInMemory::working();
    $refusedBefore = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()), $before, explaining: AStackThatExplainsItsWords::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)));

    expect($refusedBefore->answer()->stands->went->isSignedIn)->toBeFalse()
        ->and($before->isHolding(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id()))->toBeFalse();

    $starting = AKeychainInMemory::working();
    TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)), $starting)->walk();

    $following = AKeychainInMemory::working();
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)), $following, left: aPhoneThatLeftAWalkRunning());

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => false, 'met' => '', 'wasStarted' => true, 'isWorking' => false, 'hasEnded' => false, 'record' => null, 'road' => [],
    ])
        ->and($starting->isHolding(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id()))->toBeFalse()
        ->and($following->isHolding(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id()))->toBeFalse();
});

it('starts and follows nothing on a phone whose session ended', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, signedIn: false);
    $screen->walk();

    $following = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, signedIn: false, left: aPhoneThatLeftAWalkRunning());

    expect(everythingAStateSays($screen->answer()))->toBe([
        'isSignedIn' => false, 'met' => '', 'wasStarted' => true, 'isWorking' => false, 'hasEnded' => false, 'record' => null, 'road' => [],
    ])
        ->and(everythingAStateSays($following->answer()))->toBe(everythingAStateSays($screen->answer()))
        ->and($walking->walked())->toBe([])
        ->and($walking->followed())->toBe([])
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->not->toContain(__('health.walkthrough.offer'));
});

it('is where it says it is', function (): void {
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()));

    expect(NativeRouter::resolve(TheMenu::FollowADownload->screen()->forTheStack($screen->stack()->id())))->toHaveKey('params.stack', TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id()->stored())
        ->and(TheMenu::FollowADownload->screen()->forTheStack($screen->stack()->id()))->toBe(sprintf('/stacks/%s/walkthrough', TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id()->stored()));
});

it('refuses a route parameter that is not text', function (): void {
    // A parameter arrives as `mixed`, because the navigation stack's own
    // parameter array is untyped. Anything that is not a string names no stack.
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()));
    $screen->setParams(['stack' => 42]);

    expect(fn(): Stack => $screen->stack())->toThrow(StackIsUnidentified::class);
});

it('says the session ended where it ended after the walk was started, and keeps the way back to the walk', function (): void {
    $keychain = AKeychainInMemory::working();
    $left = WorkLeftRunningInMemory::working();
    $screen = aScreenThatWalked(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()), $keychain, left: $left);
    $keychain->forget(TheWalkthroughScreenOfTheLoft::theStackAWalkRunsOn()->id());
    $screen->whileItRuns();

    expect($screen->answer()->stands->went->isSignedIn)->toBeFalse()
        ->and($screen->awaitsAnOutcome())->toBeFalse()
        ->and(theWalkLeftOn($left))->toBe(AStackThatWalksThrough::THE_JOB);
});

it('asks after a running walk once a wake and takes its own stream once, holding no stream of job lines', function (): void {
    $walking = AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning());
    $narrating = AStackThatNarrates::holdingOpen();
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen($walking, narrating: $narrating);
    $screen->walk();
    WhatTheDeviceWouldDraw::by($screen);
    $asked = count($walking->followed());
    $taken = $narrating->asked();

    foreach ([1, 2, 3] as $wake) {
        $screen->whileItRuns();
        WhatTheDeviceWouldDraw::by($screen);
    }

    $ports = array_map(static fn(ReflectionParameter $port): string => (string) $port->getType(), new ReflectionMethod(WatchingOneArrive::class, '__construct')->getParameters());

    expect(count($walking->followed()) - $asked)->toBe(3)
        ->and($narrating->asked() - $taken)->toBe(3)
        ->and($ports)->not->toContain(HearingTheJobs::class);
});

it('says before a walk that it fetches as a fetch does, open-ended, and says it no more while the walk runs', function (): void {
    $screen = TheWalkthroughScreenOfTheLoft::theWalkthroughScreen(AStackThatWalksThrough::whichWalked(HowTheWalkthroughIsGoing::stillRunning()));
    $before = WhatTheDeviceWouldDraw::by($screen)->said();
    $screen->walk();

    expect($before)->toContain(__('health.fetch_may_take_long'), __('health.fetch_unbounded'))
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->not->toContain(__('health.fetch_may_take_long'));
});
