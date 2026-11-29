<?php

declare(strict_types=1);

use Modules\Household\Internal\Presenters\HowAFoundTitleReads;
use Modules\Household\Internal\Screens\AskingForATitle;
use Modules\Household\Internal\Screens\LookingForATitle;
use Modules\Household\Internal\ThePicturesItDraws;
use Modules\Household\Internal\ViewModels\AFoundTitleAsShown;
use Modules\Household\Internal\WhatAFoundTitleIsOpenedWith;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AFoundTitle;
use Modules\Kernel\Api\Artwork;
use Modules\Kernel\Api\ArtworkKey;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowAnAskWent;
use Modules\Kernel\Api\HowArtworkCame;
use Modules\Kernel\Api\HowASearchWent;
use Modules\Kernel\Api\HowTheKindsWent;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\UnitOfTitle;
use Modules\Kernel\Api\Waiting;
use Modules\Kernel\Api\WhatAnAskBecame;
use Modules\Kernel\Api\WhatAnAskCameTo;
use Modules\Kernel\Api\WhatASearchFound;
use Modules\Kernel\Api\WhatCanBeAskedFor;
use Modules\Kernel\Api\WhatTheSearchVouched;
use Modules\Kernel\Api\WhenItCameOut;
use Modules\Kernel\Api\WhereAFoundTitleStands;
use Modules\Kernel\Api\WhereTheNextPageBegins;
use Modules\Kernel\Api\WhetherItWasRehearsed;
use Modules\Kernel\Api\Whose;
use Modules\Stacks\Api\AStacksScreen;
use Tests\Support\AroundThePhone;
use Tests\Support\Catalogue;
use Tests\Support\Fakes\AKeychainInMemory;
use Tests\Support\Fakes\AppsSettingsThatOpen;
use Tests\Support\Fakes\ArtworkHeldInMemory;
use Tests\Support\Fakes\AStackThatFindsTitles;
use Tests\Support\Fakes\AStackThatTakesAsks;
use Tests\Support\Fakes\AStackWithPosters;
use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\Fakes\StacksInMemory;
use Tests\Support\ThePicturesOnScreen;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheDeviceWouldDraw;

/** The house a member searches from their phone. */
function theHouseSearchedFrom(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('h', Nonce::SHORTEST))),
        StackName::of('Home'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('e', Fingerprint::CHARACTERS)),
    );
}

/** A keychain holding a member's session for the house, or an operator's where a test says. */
function aKeychainSignedInAs(Whose $whose): AKeychainInMemory
{
    $keychain = AKeychainInMemory::working();
    $keychain->keep(theHouseSearchedFrom()->id(), Session::of('a-session-not-a-secret'), $whose);

    return $keychain;
}

/** The Search tab, asking the house given. */
function theSearchTab(AStackThatFindsTitles $finding, ?AKeychainInMemory $keychain = null, ?ThePicturesItDraws $pictures = null): LookingForATitle
{
    $keychain ??= aKeychainSignedInAs(Whose::member('sanne'));
    $screen = new LookingForATitle($finding, $pictures ?? ThePicturesOnScreen::none(), $keychain, AroundThePhone::holding(StacksInMemory::holding(theHouseSearchedFrom()), storage: $keychain), new AppsSettingsThatOpen());
    $screen->setParams(['stack' => theHouseSearchedFrom()->id()->stored()]);

    return $screen;
}

/** A film the member may ask for. */
function dune(): AFoundTitle
{
    return AFoundTitle::listed('438631', KindOfTitle::Film, 'Dune', WhenItCameOut::in(2021), WhereAFoundTitleStands::Askable)->vouchedFor(WhatTheSearchVouched::given('a-signed-dune'));
}

/** A first page, with another after it. */
function aFirstPage(): WhatASearchFound
{
    return WhatASearchFound::before(
        WhereTheNextPageBegins::at('page-2'),
        'What you ask for arrives without waiting for a yes.',
        dune(),
        AFoundTitle::listed('90228', KindOfTitle::Series, 'Dune: Prophecy', WhenItCameOut::unstated(), WhereAFoundTitleStands::OnItsWay),
    );
}

/** The last page. */
function aLastPage(): WhatASearchFound
{
    return WhatASearchFound::lastly('What you ask for now waits for a yes.', AFoundTitle::listed('693134', KindOfTitle::Film, 'Dune: Part Two', WhenItCameOut::in(2024), WhereAFoundTitleStands::Here));
}

/** A found title's page, opened from its search row, asking the house given. */
function theFoundPage(AStackThatTakesAsks $asking, AFoundTitle $title, bool $carried = true, ?ThePicturesItDraws $pictures = null): AskingForATitle
{
    $keychain = aKeychainSignedInAs(Whose::member('sanne'));
    $screen = new AskingForATitle($asking, $pictures ?? ThePicturesOnScreen::none(), $keychain, SequencedEntropy::counting(), AroundThePhone::holding(StacksInMemory::holding(theHouseSearchedFrom()), storage: $keychain), new AppsSettingsThatOpen());
    $screen->setParams(['stack' => theHouseSearchedFrom()->id()->stored(), 'about' => $title->id()]);

    if ($carried) {
        $screen->setData([
            WhatAFoundTitleIsOpenedWith::Kind->value => $title->kind()->value,
            WhatAFoundTitleIsOpenedWith::Unit->value => $title->among()->unitWord(),
            WhatAFoundTitleIsOpenedWith::Title->value => $title->title(),
            WhatAFoundTitleIsOpenedWith::By->value => $title->by(named: static fn(string $by): TheWordCarriedOut => new TheWordCarriedOut($by), unnamed: static fn(): TheWordCarriedOut => new TheWordCarriedOut(''))->said,
            WhatAFoundTitleIsOpenedWith::Year->value => $title->year()->either(dated: static fn(int $year): TheWordCarriedOut => new TheWordCarriedOut((string) $year), unstated: static fn(): TheWordCarriedOut => new TheWordCarriedOut(''))->said,
            WhatAFoundTitleIsOpenedWith::Stands->value => $title->stands()->value,
            WhatAFoundTitleIsOpenedWith::Vouched->value => $title->vouched()->token(),
        ]);
    }

    return $screen;
}

/**
 * One line of the catalogue, filled.
 *
 * @param array<string, string> $filling
 */
function aSearchLine(string $key, array $filling = []): string
{
    $line = __($key, $filling);

    return is_string($line) ? $line : '';
}

/**
 * The rows the search tab found so far.
 *
 * @return list<AFoundTitleAsShown>
 */
function theRowsFound(LookingForATitle $screen): array
{
    return $screen->answer()->found->rows ?? [];
}

/** A rehearsal answered in the core's words. */
function aRehearsalSaid(string $said): HowAnAskWent
{
    return HowAnAskWent::answered(WhatAnAskCameTo::answered(WhatAnAskBecame::Waiting, WhetherItWasRehearsed::Rehearsed, $said));
}

it('asks nothing until the member searches, and nothing for fewer words than the core searches for', function (): void {
    $finding = AStackThatFindsTitles::finding(aFirstPage());
    $screen = theSearchTab($finding);

    expect($screen->answer()->searched())->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('household.search.explained'));

    $screen->typed = ' d ';
    $screen->search();

    expect($screen->maySearch())->toBeFalse()
        ->and($finding->asked())->toBe([]);
});

it('shows every title on the page with its year, kind and standing, under the core\'s sentence on approval', function (): void {
    $screen = theSearchTab(AStackThatFindsTitles::finding(aFirstPage()));
    $screen->typed = '  dune ';
    $screen->search();
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($drawn)->toContain(
        'What you ask for arrives without waiting for a yes.',
        'Dune',
        aSearchLine('household.search.line', ['year' => '2021', 'kind' => aSearchLine('household.medium.film'), 'stands' => aSearchLine('household.search.askable')]),
        'Dune: Prophecy',
        aSearchLine('household.search.line_undated', ['kind' => aSearchLine('household.medium.series'), 'stands' => aSearchLine('household.asked.getting')]),
    )
        ->and($screen->goes()->found(theRowsFound($screen)[0]->found))->toBe(AStacksScreen::Found->forTheStacks(theHouseSearchedFrom()->id(), dune()))
        ->and(theRowsFound($screen)[0]->carries)->toBe([
            WhatAFoundTitleIsOpenedWith::Kind->value => 'movies',
            WhatAFoundTitleIsOpenedWith::Unit->value => '',
            WhatAFoundTitleIsOpenedWith::Title->value => 'Dune',
            WhatAFoundTitleIsOpenedWith::By->value => '',
            WhatAFoundTitleIsOpenedWith::Year->value => '2021',
            WhatAFoundTitleIsOpenedWith::Stands->value => 'askable',
            WhatAFoundTitleIsOpenedWith::Vouched->value => 'a-signed-dune',
        ]);
});

it('opens a found title with the token its search vouched for it with, and with none where it carried none', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('Asking for Dune waits for a yes.'), aRehearsalSaid('Dune is asked for.'));

    expect(theFoundPage($asking, dune())->title()?->vouched()->token())->toBe('a-signed-dune')
        ->and(theFoundPage($asking, rumours())->title()?->vouched()->vouches())->toBeFalse();
});

it('names music, books, comics, audiobooks and podcasts by their own kind on the page', function (): void {
    $screen = theSearchTab(AStackThatFindsTitles::finding(WhatASearchFound::lastly(
        'What you ask for now waits for a yes.',
        AFoundTitle::listed('7', KindOfTitle::Music, 'Dune: Original Soundtrack', WhenItCameOut::in(2021), WhereAFoundTitleStands::Askable),
        AFoundTitle::listed('8', KindOfTitle::Books, 'Dune', WhenItCameOut::unstated(), WhereAFoundTitleStands::Here),
        AFoundTitle::listed('11', KindOfTitle::Comics, 'Dune: House Atreides', WhenItCameOut::in(2020), WhereAFoundTitleStands::Here),
        AFoundTitle::listed('9', KindOfTitle::Audiobooks, 'Dune Messiah', WhenItCameOut::in(2007), WhereAFoundTitleStands::OnItsWay),
        AFoundTitle::listed('10', KindOfTitle::Podcasts, 'Dune Pod', WhenItCameOut::unstated(), WhereAFoundTitleStands::Askable),
    )));
    $screen->typed = 'dune';
    $screen->search();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(
        aSearchLine('household.search.line', ['year' => '2021', 'kind' => aSearchLine('household.search.kind.music'), 'stands' => aSearchLine('household.search.askable')]),
        aSearchLine('household.search.line_undated', ['kind' => aSearchLine('household.search.kind.books'), 'stands' => aSearchLine('household.search.already_here')]),
        aSearchLine('household.search.line', ['year' => '2020', 'kind' => aSearchLine('household.search.kind.comics'), 'stands' => aSearchLine('household.search.already_here')]),
        aSearchLine('household.search.line', ['year' => '2007', 'kind' => aSearchLine('household.search.kind.audiobooks'), 'stands' => aSearchLine(Waiting::Getting->saidToTheMember())]),
        aSearchLine('household.search.line_undated', ['kind' => aSearchLine('household.search.kind.podcasts'), 'stands' => aSearchLine('household.search.askable')]),
    );
});

it('names every kind of title in every language, each in a word of its own', function (string $locale): void {
    $catalogue = Catalogue::all($locale);
    $keys = array_map(static fn(KindOfTitle $kind): string => new HowAFoundTitleReads()->kind($kind), KindOfTitle::cases());

    expect(array_diff($keys, array_keys($catalogue)))->toBe([], sprintf('missing from the %s catalogue', $locale))
        ->and(Catalogue::saidTwice($locale, array_intersect_key($catalogue, array_flip($keys))))->toBe([]);
})->with(Catalogue::locales());

it('reads the next page as the member reaches the end, from the place the last page named, and adds it beneath', function (): void {
    $finding = AStackThatFindsTitles::finding(aFirstPage(), aLastPage());
    $screen = theSearchTab($finding);
    $screen->typed = 'dune';
    $screen->search();
    $screen->typed = 'something else';
    $screen->more();
    $screen->more();

    expect($finding->asked())->toBe(['dune', 'dune after page-2'])
        ->and(array_map(static fn(AFoundTitleAsShown $row): string => $row->titled, theRowsFound($screen)))->toBe(['Dune', 'Dune: Prophecy', 'Dune: Part Two'])
        ->and($screen->answer()->found?->next)->toBeNull()
        ->and($screen->answer()->found?->approval)->toBe('What you ask for now waits for a yes.');
});

it('says in as many words that nothing matched, rather than drawing a blank list', function (): void {
    $screen = theSearchTab(AStackThatFindsTitles::finding(WhatASearchFound::lastly('Asks wait for a yes.')));
    $screen->typed = 'zzzz';
    $screen->search();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('household.search.nothing_found', ['words' => 'zzzz']));
});

it('draws what stopped a search in the core\'s words, and offers searching again', function (): void {
    $screen = theSearchTab(AStackThatFindsTitles::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $screen->typed = 'dune';
    $screen->search();
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($screen->answer()->stopped?->met)->toBe(KindOfObstacle::StackDidNotAnswer->saidToTheHousehold())
        ->and($drawn->offers())->toContain(__('household.search.again'));
});

it('lets go of a refused session and offers signing in again', function (): void {
    $keychain = aKeychainSignedInAs(Whose::member('sanne'));
    $screen = theSearchTab(AStackThatFindsTitles::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)), $keychain);
    $screen->typed = 'dune';
    $screen->search();

    expect($screen->answer()->isSignedIn)->toBeFalse()
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('household.signed_out'));
});

it('rehearses on its first frame and shows the core\'s sentence on approval and allowance before the member asks', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('Asking for Dune waits for a yes, and leaves room for 1 more film.'), aRehearsalSaid('unused'));
    $page = theFoundPage($asking, dune());
    $drawn = WhatTheDeviceWouldDraw::by($page);

    expect($drawn->said())->toContain('Dune', 'Asking for Dune waits for a yes, and leaves room for 1 more film.')
        ->and($drawn->offers())->toContain(__('household.found.ask'))
        ->and($asking->rehearsed())->toBe(['movies 438631'])
        ->and($asking->asked())->toBe([]);
});

it('asks once under one key, keeps the key while no answer came, and lets it go once one did', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('It waits for a yes.'), HowAnAskWent::refused(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $page = theFoundPage($asking, dune());
    $page->ask();

    expect(WhatTheDeviceWouldDraw::by($page)->said())->toContain(__('household.found.may_have_gone'));

    $asking->answerTheAskWith(HowAnAskWent::answered(WhatAnAskCameTo::answered(WhatAnAskBecame::Waiting, WhetherItWasRehearsed::CarriedOut, 'Dune is asked for, and waits for a yes.')));
    $page->ask();
    [$first, $again] = $asking->asked();

    expect($first)->toBe($again)
        ->and($page->key)->toBeNull()
        ->and(WhatTheDeviceWouldDraw::by($page)->said())->toContain('Dune is asked for, and waits for a yes.')
        ->and(WhatTheDeviceWouldDraw::by($page)->said())->toContain(aSearchLine('household.search.line', ['year' => '2021', 'kind' => aSearchLine('household.medium.film'), 'stands' => aSearchLine('household.found.became.waiting')]));
});

it('draws where a title stands as its one action, not usable, where it cannot be asked for', function (WhereAFoundTitleStands $stands): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused'));
    $page = theFoundPage($asking, AFoundTitle::listed('1', KindOfTitle::Film, 'Dune', WhenItCameOut::unstated(), $stands));
    $drawn = WhatTheDeviceWouldDraw::by($page);

    expect($drawn->said())->toContain(__(new HowAFoundTitleReads()->stands($stands)))
        ->and($drawn->offersThatWait())->toContain(__(new HowAFoundTitleReads()->stands($stands)))
        ->and($asking->rehearsed())->toBe([]);
})->with([
    'here' => [WhereAFoundTitleStands::Here],
    'partly here' => [WhereAFoundTitleStands::PartlyHere],
    'on its way' => [WhereAFoundTitleStands::OnItsWay],
]);

it('opened with nothing carried, says to open it from Search and asks nothing', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused'));
    $page = theFoundPage($asking, dune(), carried: false);

    expect(WhatTheDeviceWouldDraw::by($page)->said())->toContain(__('household.found.from_search'))
        ->and($asking->rehearsed())->toBe([]);
});

it('keeps the titles already shown and draws what stopped the next page beneath them', function (): void {
    $screen = theSearchTab(AStackThatFindsTitles::answering(HowASearchWent::found(aFirstPage()), HowASearchWent::refused(Obstacle::of(KindOfObstacle::StackDidNotAnswer))));
    $screen->typed = 'dune';
    $screen->search();
    $screen->more();

    expect(array_map(static fn(AFoundTitleAsShown $row): string => $row->titled, theRowsFound($screen)))->toBe(['Dune', 'Dune: Prophecy'])
        ->and($screen->answer()->stopped?->met)->toBe(KindOfObstacle::StackDidNotAnswer->saidToTheHousehold())
        ->and($screen->answer()->found?->next)->toBeNull();
});

it('opened with a blank title carried, says to open it from Search, and asks nothing when told to ask', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused'));
    $page = theFoundPage($asking, dune(), carried: false);
    $page->setData([
        WhatAFoundTitleIsOpenedWith::Kind->value => KindOfTitle::Film->value,
        WhatAFoundTitleIsOpenedWith::Title->value => '  ',
        WhatAFoundTitleIsOpenedWith::Year->value => '',
        WhatAFoundTitleIsOpenedWith::Stands->value => WhereAFoundTitleStands::Askable->value,
    ]);

    $page->ask();

    expect($page->title())->toBeNull()
        ->and($page->shown())->toBeNull()
        ->and($asking->asked())->toBe([])
        ->and(WhatTheDeviceWouldDraw::by($page)->said())->toContain(__('household.found.from_search'));
});

it('opened with no title carried at all, says to open it from Search', function (): void {
    $page = theFoundPage(AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused')), dune(), carried: false);
    $page->setData([
        WhatAFoundTitleIsOpenedWith::Kind->value => KindOfTitle::Film->value,
        WhatAFoundTitleIsOpenedWith::Year->value => '2021',
        WhatAFoundTitleIsOpenedWith::Stands->value => WhereAFoundTitleStands::Askable->value,
    ]);

    expect($page->title())->toBeNull();
});

it('reads a title carried with no year as one whose year is unstated', function (): void {
    $prophecy = AFoundTitle::listed('90228', KindOfTitle::Series, 'Dune: Prophecy', WhenItCameOut::unstated(), WhereAFoundTitleStands::Askable);

    expect(theFoundPage(AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused')), $prophecy)->title()?->year()->either(
        dated: static fn(int $year): TheWordCarriedOut => new TheWordCarriedOut((string) $year),
        unstated: static fn(): TheWordCarriedOut => new TheWordCarriedOut('unstated'),
    )->said)->toBe('unstated');
});

it('draws no poster for a found title where the member\'s session is not held', function (): void {
    $held = ArtworkHeldInMemory::working();
    $posters = AStackWithPosters::answering(HowArtworkCame::arrived(Artwork::of('a poster')));
    $keychain = AKeychainInMemory::working();
    $page = new AskingForATitle(AStackThatTakesAsks::answering(aRehearsalSaid('unused'), aRehearsalSaid('unused')), new ThePicturesItDraws($held, $posters), $keychain, SequencedEntropy::counting(), AroundThePhone::holding(StacksInMemory::holding(theHouseSearchedFrom()), storage: $keychain), new AppsSettingsThatOpen());
    $page->setParams(['stack' => theHouseSearchedFrom()->id()->stored(), 'about' => dune()->id()]);
    $page->setData([
        WhatAFoundTitleIsOpenedWith::Kind->value => KindOfTitle::Film->value,
        WhatAFoundTitleIsOpenedWith::Title->value => 'Dune',
        WhatAFoundTitleIsOpenedWith::Year->value => '2021',
        WhatAFoundTitleIsOpenedWith::Stands->value => WhereAFoundTitleStands::Askable->value,
    ]);

    expect($page->pictured())->toBeNull()
        ->and($posters->asked())->toBe(0);
});

it('rehearses again when asked to check again', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('Asks wait for a yes.'), aRehearsalSaid('unused'));
    $page = theFoundPage($asking, dune());
    $page->rehearsal();

    $page->askAgain();
    $page->rehearsal();

    expect($asking->rehearsed())->toHaveCount(2);
});

it('draws each title\'s poster from what the phone holds, fetched once, and letters a title with none', function (): void {
    $held = ArtworkHeldInMemory::working();
    $posters = AStackWithPosters::answering(HowArtworkCame::arrived(Artwork::of('a poster')));
    $screen = theSearchTab(AStackThatFindsTitles::finding(aFirstPage(), aFirstPage()), pictures: new ThePicturesItDraws($held, $posters));
    $screen->typed = 'dune';
    $screen->search();
    $screen->search();

    $sources = array_map(static fn(AFoundTitleAsShown $row): ?string => $row->pictured, theRowsFound($screen));

    expect($sources)->each->toStartWith(ArtworkKey::SCHEME)
        ->and($posters->asked())->toBe(2)
        ->and($held->howMany())->toBe(2);

    $lettered = theSearchTab(AStackThatFindsTitles::finding(aFirstPage()));
    $lettered->typed = 'dune';
    $lettered->search();

    expect(array_map(static fn(AFoundTitleAsShown $row): ?string => $row->pictured, theRowsFound($lettered)))->each->toBeNull();
});

it('draws the found title\'s poster from what the phone holds, and none where it was opened with nothing', function (): void {
    $held = ArtworkHeldInMemory::working();
    $posters = AStackWithPosters::answering(HowArtworkCame::arrived(Artwork::of('a poster')));
    $page = theFoundPage(AStackThatTakesAsks::answering(aRehearsalSaid('It arrives without waiting.'), aRehearsalSaid('unused')), dune(), pictures: new ThePicturesItDraws($held, $posters));
    $drawn = WhatTheDeviceWouldDraw::by($page)->said();

    expect($page->pictured())->toStartWith(ArtworkKey::SCHEME)
        ->and($drawn)->toContain('Dune')
        ->and(theFoundPage(AStackThatTakesAsks::answering(aRehearsalSaid('It arrives without waiting.'), aRehearsalSaid('unused')), dune(), carried: false, pictures: new ThePicturesItDraws($held, $posters))->pictured())->toBeNull()
        ->and($posters->asked())->toBe(1);
});

it('draws each title\'s poster again once back on view, after the lock let go of every one, and leaves an empty tab as it was', function (): void {
    $held = ArtworkHeldInMemory::working();
    $posters = AStackWithPosters::answering(HowArtworkCame::arrived(Artwork::of('a poster')));
    $screen = theSearchTab(AStackThatFindsTitles::finding(aFirstPage()), pictures: new ThePicturesItDraws($held, $posters));
    $untouched = theSearchTab(AStackThatFindsTitles::finding(aFirstPage()), pictures: new ThePicturesItDraws($held, $posters));
    $screen->typed = 'dune';
    $screen->search();

    $held->letGoOf(theHouseSearchedFrom()->id());
    $screen->onResume();
    $untouched->onResume();

    expect($held->howMany())->toBe(2)
        ->and($posters->asked())->toBe(4)
        ->and($untouched->shown)->toBeNull();
});

/** An album the member may ask for, by the band that made it. */
function rumours(): AFoundTitle
{
    return AFoundTitle::curated('mb-1', KindOfTitle::Music, UnitOfTitle::Album, 'Rumours', 'Fleetwood Mac', WhenItCameOut::in(1977), WhereAFoundTitleStands::Askable);
}

/** What a house with curators for music and books lets a member ask for. */
function everythingAskable(): HowTheKindsWent
{
    return HowTheKindsWent::listed(WhatCanBeAskedFor::listing()
        ->and(KindOfTitle::Series)
        ->and(KindOfTitle::Film)
        ->and(KindOfTitle::Music, UnitOfTitle::Album, UnitOfTitle::Artist)
        ->and(KindOfTitle::Books, UnitOfTitle::Book, UnitOfTitle::Author, UnitOfTitle::Series));
}

it('draws a chip for each kind the core lists, and the units of the one chosen, asking for the list once', function (): void {
    $finding = AStackThatFindsTitles::finding(aFirstPage())->listing(everythingAskable());
    $screen = theSearchTab($finding);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($drawn->offers())->toContain(__('household.search.among.films-and-series'), __('household.search.among.music'), __('household.search.among.books'))
        ->and($drawn->offers())->not->toContain(__('household.search.unit.album'))
        ->and($drawn->said())->toContain(__('household.search.explained_everything'));

    $screen->choose('music');

    expect(WhatTheDeviceWouldDraw::by($screen)->offers())->toContain(__('household.search.unit.album'), __('household.search.unit.artist'))
        ->and($finding->listed())->toBe(1)
        ->and($finding->asked())->toBe([]);
});

it('searches among what was chosen, and searches the words last searched for again at once when the member chooses again', function (): void {
    $herbert = AFoundTitle::curated('ol-1', KindOfTitle::Books, UnitOfTitle::Author, 'Frank Herbert', 'Frank Herbert', WhenItCameOut::unstated(), WhereAFoundTitleStands::OnItsWay);
    $finding = AStackThatFindsTitles::finding(WhatASearchFound::lastly('Asks wait for a yes.', rumours(), $herbert))->listing(everythingAskable());
    $screen = theSearchTab($finding);
    $screen->choose('music');
    $screen->typed = 'rumours';
    $screen->search();
    $screen->typed = 'tusk';
    $screen->choose('music/artist');
    $screen->choose('films-and-series');

    expect($finding->asked())->toBe(['rumours among music/album', 'rumours among music/artist', 'rumours'])
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(
            'Rumours',
            aSearchLine('household.search.line_by', ['by' => 'Fleetwood Mac', 'kind' => aSearchLine('household.unit.album'), 'year' => '1977', 'stands' => aSearchLine('household.search.askable')]),
            aSearchLine('household.search.line_by_undated', ['by' => 'Frank Herbert', 'kind' => aSearchLine('household.unit.author'), 'stands' => aSearchLine('household.asked.getting')]),
        );
});

it('searches films and series alone, with no chip, where the list could not be read or there is no session to ask on', function (): void {
    $refused = AStackThatFindsTitles::finding(aFirstPage())->listing(HowTheKindsWent::refused(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $screen = theSearchTab($refused);
    $screen->choose('music');
    $screen->typed = 'dune';
    $screen->search();
    $signedOut = AStackThatFindsTitles::finding(aFirstPage())->listing(everythingAskable());
    $nobody = theSearchTab($signedOut, AKeychainInMemory::working());

    expect($refused->asked())->toBe(['dune'])
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->not->toContain(__('household.search.among.music'))
        ->and(theSearchTab($refused)->choices()->explained)->toBe('household.search.explained')
        ->and($nobody->choices()->kinds)->toBe([])
        ->and($signedOut->listed())->toBe(0);
});

it('opens an album with its unit and maker, lettered with its name, and asks for it with its unit', function (): void {
    $asking = AStackThatTakesAsks::answering(aRehearsalSaid('Asking for Rumours waits for a yes.'), HowAnAskWent::answered(WhatAnAskCameTo::answered(WhatAnAskBecame::Waiting, WhetherItWasRehearsed::CarriedOut, 'Rumours is asked for.')));
    $page = theFoundPage($asking, rumours());
    $drawn = WhatTheDeviceWouldDraw::by($page);
    $page->ask();

    expect($page->title()?->named())->toBe(rumours()->named())
        ->and($drawn->said())->toContain('Rumours', 'Asking for Rumours waits for a yes.', aSearchLine('household.search.line_by', ['by' => 'Fleetwood Mac', 'kind' => aSearchLine('household.unit.album'), 'year' => '1977', 'stands' => aSearchLine('household.search.askable')]))
        ->and($page->poster()?->titled)->toBe('Rumours')
        ->and($page->poster()?->pictured)->toBeNull()
        ->and($page->poster()?->filling)->toBe(['title' => 'Rumours', 'year' => '1977'])
        ->and(theFoundPage($asking, AFoundTitle::curated('mb-2', KindOfTitle::Music, UnitOfTitle::Artist, 'Fleetwood Mac', '', WhenItCameOut::unstated(), WhereAFoundTitleStands::Askable))->poster()?->filling)->toBe(['title' => 'Fleetwood Mac'])
        ->and($asking->rehearsed())->toBe(['music/album mb-1'])
        ->and($asking->asked())->toHaveCount(1)
        ->and(theFoundPage($asking, rumours(), carried: false)->poster())->toBeNull();
});
