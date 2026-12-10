<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AFetch;
use Modules\Kernel\Api\ALanguageFetched;
use Modules\Kernel\Api\AnItemMissingSubtitles;
use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\ASubtitleProvider;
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
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Kernel\Api\WhenItSays;
use Modules\Kernel\Api\WhereTheFinderStands;
use Modules\Kernel\Api\Whose;
use Modules\Operator\Internal\Screens\WhereTheSubtitlesStand;
use Modules\Stacks\Api\AStacksScreen;
use Native\Mobile\Edge\NativeRouter;
use Tests\Support\AroundThePhone;
use Tests\Support\Catalogue;
use Tests\Support\Fakes\AJobThatSays;
use Tests\Support\Fakes\AKeychainInMemory;
use Tests\Support\Fakes\AppsSettingsThatOpen;
use Tests\Support\Fakes\AStackThatFindsSubtitles;
use Tests\Support\Fakes\FrozenClock;
use Tests\Support\Fakes\StacksInMemory;
use Tests\Support\WhatTheDeviceWouldDraw;

/** When the screen is drawn, in these tests. */
const WHEN_THE_SUBTITLES_ARE_READ = 1_795_563_600;

function theSubtitledStack(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('b', Fingerprint::CHARACTERS)),
    );
}

/**
 * @param array<string, string> $with
 */
function aSubtitlesLine(string $key, array $with = []): string
{
    return Catalogue::words()->for($key, $with);
}

function anEpisodeMissingDutch(): ASubtitledItem
{
    return ASubtitledItem::episode(KindOfTitle::Series, 42, 1, 3);
}

/** A finder not yet proven, with a provider of each state and two items missing a language, which `$fetched` says of a fetch. */
function aFinderMissingTwo(WhereTheFinderStands $stands = WhereTheFinderStands::Unproven, ?TheFetches $fetched = null, WhatTheProofSays $proof = WhatTheProofSays::Unproven): TheSubtitleFinder
{
    return TheSubtitleFinder::reported(
        $stands,
        'bazarr',
        SubtitleLanguages::these('nl', 'en'),
        TheSubtitleProviders::these(
            ASubtitleProvider::standing('opensubtitles', inUse: true, paid: false, account: true, stands: HowAProviderStands::Working),
            ASubtitleProvider::rateLimited('podnapisi', inUse: true, paid: false, account: false, until: Instant::atEpochSeconds(WHEN_THE_SUBTITLES_ARE_READ + 7_200)),
            ASubtitleProvider::because('napiprojekt', inUse: true, paid: true, account: false, stands: HowAProviderStands::Refused, why: 'the key was refused'),
        ),
        TheItemsMissingSubtitles::these(
            AnItemMissingSubtitles::of(anEpisodeMissingDutch(), SubtitleLanguages::these('nl')),
            AnItemMissingSubtitles::of(ASubtitledItem::whole(KindOfTitle::Film, 7), SubtitleLanguages::these('nl', 'en')),
        ),
        ItsProof::of($proof, 'a local item', WhenItSays::unsaid(), $proof === WhatTheProofSays::Working ? '' : 'no test fetch has placed one yet'),
    )->fetching($fetched ?? TheFetches::these(), rehearsed: false);
}

function aFinderMissingNone(): TheSubtitleFinder
{
    return TheSubtitleFinder::reported(
        WhereTheFinderStands::Unconfigured,
        '',
        SubtitleLanguages::these(),
        TheSubtitleProviders::these(),
        TheItemsMissingSubtitles::these(),
        ItsProof::of(WhatTheProofSays::Unknown, 'a local item', WhenItSays::unsaid(), ''),
    );
}

function theSubtitlesScreen(AStackThatFindsSubtitles $finding, bool $signedIn = true): WhereTheSubtitlesStand
{
    $stack = theSubtitledStack();
    $keychain = AKeychainInMemory::working();

    if ($signedIn) {
        $keychain->keep($stack->id(), Session::of('a-session-not-a-secret'), Whose::theOperator());
    }

    $screen = new WhereTheSubtitlesStand(
        $finding,
        $keychain,
        FrozenClock::at(Instant::atEpochSeconds(WHEN_THE_SUBTITLES_ARE_READ)),
        AroundThePhone::holding(StacksInMemory::holding($stack)),
        new AppsSettingsThatOpen(),
        AroundThePhone::listening(),
        AJobThatSays::nothing(),
    );
    $screen->setParams(['stack' => $stack->id()->stored()]);

    return $screen;
}

it('is served at its own path', function (): void {
    expect(data_get(NativeRouter::resolve(str_replace('{stack}', theSubtitledStack()->id()->stored(), AStacksScreen::Subtitles->value)), 'class'))->toBe(WhereTheSubtitlesStand::class);
});

it('shows the finder, its state, the languages wanted, each provider and each item missing a language, and never an unproven finder as working', function (): void {
    $said = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingTwo())))->said();

    expect($said)->toContain(aSubtitlesLine('subtitles.state.unproven'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.finder', ['finder' => 'bazarr']))
        ->and($said)->toContain('nl, en')
        ->and($said)->toContain(aSubtitlesLine('automations.proof.unproven'))
        ->and($said)->toContain('no test fetch has placed one yet')
        ->and($said)->not->toContain(aSubtitlesLine('automations.proof.working'))
        ->and($said)->toContain('opensubtitles')
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.working'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.account'))
        ->and($said)->toContain('podnapisi')
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.rate-limited'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.until', ['when' => trans_choice('health.in.hours', 2)]))
        ->and($said)->toContain('napiprojekt')
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.refused'))
        ->and($said)->toContain('the key was refused')
        ->and($said)->toContain(aSubtitlesLine('subtitles.provider.paid'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.item.tv_episode', ['id' => '42', 'season' => '1', 'episode' => '3']))
        ->and($said)->toContain(aSubtitlesLine('subtitles.misses', ['languages' => 'nl']))
        ->and($said)->toContain(aSubtitlesLine('subtitles.item.movies', ['id' => '7']))
        ->and($said)->toContain(aSubtitlesLine('subtitles.misses', ['languages' => 'nl, en']));
});

it('says so where no item misses a language, no finder is named and no language is wanted, and offers no fetch for all', function (): void {
    $drawn = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingNone())));

    expect($drawn->said())->toContain(aSubtitlesLine('subtitles.none_missing'))
        ->and($drawn->said())->toContain(aSubtitlesLine('subtitles.no_finder'))
        ->and($drawn->said())->toContain(aSubtitlesLine('subtitles.no_languages'))
        ->and($drawn->said())->toContain(aSubtitlesLine('subtitles.no_providers'))
        ->and($drawn->offers())->not->toContain(aSubtitlesLine('subtitles.now.fetch_all'))
        ->and($drawn->offers())->toContain(aSubtitlesLine('subtitles.now.prove'));
});

it('offers fetching for all, for each item and the proof', function (): void {
    $offers = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingTwo())))->offers();

    expect($offers)->toContain(aSubtitlesLine('subtitles.now.fetch_all'))
        ->and(array_count_values($offers)[aSubtitlesLine('subtitles.now.fetch_one')] ?? 0)->toBe(2)
        ->and($offers)->toContain(aSubtitlesLine('subtitles.now.prove'));
});

it('asks for a session rather than the finder where this device holds none', function (): void {
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo());
    $screen = theSubtitlesScreen($finding, signedIn: false);
    $screen->fetchEveryMissing();

    expect($screen->answer()->went->isSignedIn)->toBeFalse()
        ->and($finding->asked())->toBe([]);
});

it('says what stood in the way where the stack could not be asked', function (): void {
    $screen = theSubtitlesScreen(AStackThatFindsSubtitles::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));

    expect($screen->answer()->went->cameBack())->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(aSubtitlesLine(KindOfObstacle::StackDidNotAnswer->said()));
});

it('fetches for every item missing a language, follows it, and shows what was placed and what was not found', function (): void {
    $fetched = aFinderMissingTwo(fetched: TheFetches::these(AFetch::fetched(anEpisodeMissingDutch(), WhatAFetchFound::these(
        ALanguageFetched::placed('/tv/show/s01e03.nl.srt', 'nl', 'opensubtitles'),
        ALanguageFetched::unfound('en', 'no provider had it'),
    ))));
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo())->working(WhatBecameOfTheWork::underway(Job::named(AStackThatFindsSubtitles::THE_WORK)), WhatBecameOfTheWork::answered($fetched));
    $screen = theSubtitlesScreen($finding);
    $screen->fetchEveryMissing();
    $running = WhatTheDeviceWouldDraw::by($screen);

    expect($screen->awaitsAnOutcome())->toBeTrue()
        ->and($running->said())->toContain(aSubtitlesLine('subtitles.now.running.subtitles-fetch'))
        ->and($running->offers())->not->toContain(aSubtitlesLine('subtitles.now.fetch_all'));

    $screen->whileItRuns();
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($finding->asked())->toBe(['fetch every missing', 'subtitles', sprintf('followed %s', AStackThatFindsSubtitles::THE_WORK)])
        ->and($said)->toContain(aSubtitlesLine('subtitles.fetch.fetched'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.fetch.placed', ['language' => 'nl', 'provider' => 'opensubtitles', 'file' => '/tv/show/s01e03.nl.srt']))
        ->and($said)->toContain(aSubtitlesLine('subtitles.fetch.unfound', ['language' => 'en', 'why' => 'no provider had it']));
});

it('never shows an item as having its subtitles where nothing was placed, and says why the finder did not answer', function (): void {
    $fetched = aFinderMissingTwo(fetched: TheFetches::these(
        AFetch::fetched(anEpisodeMissingDutch(), WhatAFetchFound::these(ALanguageFetched::unfound('nl', 'no provider had it'))),
        AFetch::unanswered(ASubtitledItem::whole(KindOfTitle::Film, 7), 'the finder timed out'),
        AFetch::rehearsed(ASubtitledItem::whole(KindOfTitle::Film, 7)),
    ));
    $said = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with($fetched)))->said();

    expect($said)->toContain(aSubtitlesLine('subtitles.fetch.none_placed'))
        ->and($said)->not->toContain(aSubtitlesLine('subtitles.fetch.fetched'))
        ->and($said)->toContain(aSubtitlesLine('subtitles.fetch.unanswered'))
        ->and($said)->toContain('the finder timed out')
        ->and($said)->toContain(aSubtitlesLine('subtitles.fetch.rehearsed'));
});

it('fetches for one item the reading lists, and asks nothing for one it does not', function (): void {
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo());
    $screen = theSubtitlesScreen($finding);
    $screen->fetchFor('music:9');

    expect($finding->asked())->toBe(['subtitles']);

    $screen->fetchFor('tv:42');

    expect($finding->asked())->toBe(['subtitles', 'fetch tv 42']);
});

it('runs the proof, sends nothing more while it runs, and shows the finder as the proof left it', function (): void {
    $proved = aFinderMissingTwo(WhereTheFinderStands::Ready, proof: WhatTheProofSays::Working);
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo())->working(WhatBecameOfTheWork::underway(Job::named(AStackThatFindsSubtitles::THE_WORK)), WhatBecameOfTheWork::answered($proved));
    $screen = theSubtitlesScreen($finding);
    $screen->prove();
    $screen->fetchEveryMissing();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(aSubtitlesLine('subtitles.now.running.subtitles-prove'));

    $screen->whileItRuns();
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($finding->asked())->toBe(['prove', 'subtitles', sprintf('followed %s', AStackThatFindsSubtitles::THE_WORK)])
        ->and($said)->toContain(aSubtitlesLine('subtitles.state.ready'))
        ->and($said)->toContain(aSubtitlesLine('automations.proof.working'))
        ->and($said)->not->toContain(aSubtitlesLine('subtitles.fetch.nothing'));
});

it('says the finder had nothing to fetch where a fetch comes back with none, and that nothing was placed or missed where a fetch names no language', function (): void {
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo())->working(WhatBecameOfTheWork::underway(Job::named(AStackThatFindsSubtitles::THE_WORK)), WhatBecameOfTheWork::answered(aFinderMissingNone()));
    $screen = theSubtitlesScreen($finding);
    $screen->fetchEveryMissing();
    $screen->whileItRuns();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(aSubtitlesLine('subtitles.fetch.nothing'));

    $rehearsed = aFinderMissingTwo(fetched: TheFetches::these(AFetch::rehearsed(ASubtitledItem::whole(KindOfTitle::Film, 7))));

    expect(WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with($rehearsed)))->said())->toContain(aSubtitlesLine('subtitles.fetch.no_languages'))
        ->and(WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingTwo())))->said())->not->toContain(aSubtitlesLine('subtitles.fetch.nothing'));
});

it('says the stack no longer says what came of a fetch, and that it was refused', function (): void {
    $ended = theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingTwo())->working(WhatBecameOfTheWork::noOutcome(), WhatBecameOfTheWork::noOutcome()));
    $ended->fetchEveryMissing();

    expect(WhatTheDeviceWouldDraw::by($ended)->said())->toContain(aSubtitlesLine('subtitles.now.no_outcome'));

    $refused = theSubtitlesScreen(AStackThatFindsSubtitles::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $refused->prove();

    expect($refused->howTheWorkGoes()->stands->went->cameBack())->toBeFalse();
});

it('asks once a frame, and again when asked again', function (): void {
    $finding = AStackThatFindsSubtitles::with(aFinderMissingTwo());
    $screen = theSubtitlesScreen($finding);
    WhatTheDeviceWouldDraw::by($screen);
    $screen->answer();

    expect($finding->asked())->toBe(['subtitles']);

    $screen->again();
    WhatTheDeviceWouldDraw::by($screen);

    expect($finding->asked())->toBe(['subtitles', 'subtitles']);
});

it('says before any fetch that the stack gives no bound for it, and that the proof is one fetch the stack picks', function (): void {
    $missing = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingTwo())))->said();

    $noneMissing = WhatTheDeviceWouldDraw::by(theSubtitlesScreen(AStackThatFindsSubtitles::with(aFinderMissingNone())))->said();

    expect($missing)->toContain(aSubtitlesLine('subtitles.now.fetching_has_no_bound'))
        ->and($missing)->toContain(aSubtitlesLine('subtitles.now.the_proof_is_one_fetch'))
        ->and($noneMissing)->not->toContain(aSubtitlesLine('subtitles.now.fetching_has_no_bound'))
        ->and($noneMissing)->toContain(aSubtitlesLine('subtitles.now.the_proof_is_one_fetch'));
});
