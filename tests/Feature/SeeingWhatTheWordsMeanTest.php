<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AWord;
use Modules\Kernel\Api\AWordInUse;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackIsUnidentified;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheGlossary;
use Modules\Kernel\Api\TheWordsOnAScreen;
use Modules\Kernel\Api\WhatElseItIsCalled;
use Modules\Kernel\Api\Whose;
use Modules\Operator\Internal\Screens\WhatTheWordsMean;
use Modules\Operator\Internal\ViewModels\AWordAsShown;
use Modules\Stacks\Api\AStacksScreen;
use Native\Mobile\Edge\NativeRouter;
use Tests\Support\AroundThePhone;
use Tests\Support\Fakes\AKeychainInMemory;
use Tests\Support\Fakes\AppsSettingsThatOpen;
use Tests\Support\Fakes\AStackThatExplainsItsWords;
use Tests\Support\Fakes\StacksInMemory;
use Tests\Support\WhatTheDeviceWouldDraw;
use Tests\Support\WhatTheFieldsHold;

// What lemonfiber's words mean, as the stack's glossary explains them.
//
// Here rather than in the operator module's own tests because a screen renders,
// and rendering needs the application.

/** The machine this screen is about. */
function theStackWhoseWordsAreRead(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('b', Fingerprint::CHARACTERS)),
    );
}

/** Three words: one with a longer gloss, one with other names, one with neither. */
function aFewWords(): TheGlossary
{
    return TheGlossary::of(
        AWord::explained('pin', 'The version a service is held at', 'A service runs the version it is pinned to until an update moves the pin.'),
        AWord::explained('seeding', 'Sharing a finished download', '', 'sharing', 'uploading'),
        AWord::explained('stack', 'Everything lemonfiber runs on a machine', ''),
    );
}

/** The screen, with a stack it knows and a keychain holding whatever a test says. Named for this file (`G10`). */
function theWordsScreen(
    AStackThatExplainsItsWords $explaining,
    ?AKeychainInMemory $keychain = null,
    bool $signedIn = true,
): WhatTheWordsMean {
    $stack = theStackWhoseWordsAreRead();
    $keychain ??= AKeychainInMemory::working();

    if ($signedIn) {
        $keychain->keep($stack->id(), Session::of('a-session-not-a-secret'), Whose::theOperator());
    }

    $screen = new WhatTheWordsMean($explaining, $keychain, AroundThePhone::holding(StacksInMemory::holding($stack)), new AppsSettingsThatOpen(), AroundThePhone::listening());
    $screen->setParams(['stack' => $stack->id()->stored()]);

    return $screen;
}

it('draws every word with its short gloss and what else it is called, and the longer gloss closed', function (): void {
    $drawn = WhatTheDeviceWouldDraw::by(theWordsScreen(AStackThatExplainsItsWords::with(aFewWords())))->said();

    expect($drawn)->toContain('pin')
        ->and($drawn)->toContain('The version a service is held at')
        ->and($drawn)->toContain(__('stacks.words.also_called', ['names' => 'sharing, uploading']))
        ->and($drawn)->toContain('Everything lemonfiber runs on a machine')
        ->and($drawn)->not->toContain('A service runs the version it is pinned to until an update moves the pin.');
});

it('offers the longer gloss only where there is one, and opens and closes it', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));

    expect(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('stacks.words.more', ['word' => 'pin']), __('health.ask_again')]);

    $screen->toggle('0');

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain('A service runs the version it is pinned to until an update moves the pin.')
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('stacks.words.less', ['word' => 'pin']), __('health.ask_again')]);

    $screen->toggle('0');

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->not->toContain('A service runs the version it is pinned to until an update moves the pin.');
    expect($screen->open)->toBe('');
});

it('opening a word with no more to say, or a place that is not drawn, opens nothing', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));

    $screen->toggle('1');
    $screen->toggle('9');

    expect($screen->answer()->words[1]->isOpen)->toBeFalse()
        ->and($screen->open)->toBe('seeding');
});

it('finds a word by name or by what else it is called, and keeps an open word open while searching', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->toggle('0');

    $screen->looking = 'uploading';
    $found = $screen->answer();

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $found->words))->toBe(['seeding'])
        ->and($found->isSearching)->toBeTrue();

    $screen->looking = 'PIN';

    expect($screen->answer()->words[0]->isOpen)->toBeTrue();
});

it('a search that finds nothing is not a glossary with nothing in it', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->looking = 'nothing like it';

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('stacks.words.nothing_matched'))
        ->and(WhatTheDeviceWouldDraw::by(theWordsScreen(AStackThatExplainsItsWords::with(TheGlossary::of())))->said())->toContain(__('stacks.words.none'));
});

it('a search narrows what is shown without asking the machine again', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $screen = theWordsScreen($explaining);

    $screen->answer();
    $screen->looking = 'seed';
    $screen->answer();

    expect($explaining->askings())->toBe(1)
        ->and($explaining->wasGivenASession())->toBeTrue()
        ->and($explaining->askedAbout()?->id()->stored())->toBe(theStackWhoseWordsAreRead()->id()->stored());
});

it('a glossary that could not be read is not an empty one', function (): void {
    $answer = theWordsScreen(AStackThatExplainsItsWords::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)))->answer();

    expect($answer->went->cameBack())->toBeFalse()
        ->and($answer->went->met)->toEqual(KindOfObstacle::StackDidNotAnswer->said())
        ->and($answer->words)->toBe([])
        ->and($answer->isSearching)->toBeFalse();
});

it('a session that has ended asks nothing', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $answer = theWordsScreen($explaining, signedIn: false)->answer();

    expect($answer->went->isSignedIn)->toBeFalse()
        ->and($answer->words)->toBe([])
        ->and($answer->isSearching)->toBeFalse()
        ->and($explaining->askings())->toBe(0);
});

it('a credential the stack refused signs this device out and lets the session go', function (): void {
    $keychain = AKeychainInMemory::working();
    $screen = theWordsScreen(AStackThatExplainsItsWords::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)), $keychain);

    expect($screen->answer()->went->isSignedIn)->toBeFalse()
        ->and($keychain->isHolding(theStackWhoseWordsAreRead()->id()))->toBeFalse();
});

it('asking again asks the machine again', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $screen = theWordsScreen($explaining);

    $screen->answer();
    $screen->again();
    $screen->answer();

    expect($explaining->askings())->toBe(2);
});

it('refuses a route parameter that is not text', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::met(Obstacle::of(KindOfObstacle::DeviceHasNoNetwork)));
    $screen->setParams(['stack' => 42]);

    expect(fn(): Stack => $screen->stack())->toThrow(StackIsUnidentified::class);
});

it('the way here and the way back are routes', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));

    expect(NativeRouter::resolve($screen->goes()->to(AStacksScreen::Health)))->not->toBeNull()
        ->and(NativeRouter::resolve($screen->goes()->to(AStacksScreen::Words)))->not->toBeNull();
});

it('renders its own view', function (): void {
    expect(theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()))->render()->name())->toBe('operator::what-the-words-mean');
});

it('opens on the word another screen sent somebody to, by any name it goes by, and closes it on a tap', function (): void {
    $glossary = TheGlossary::of(
        AWord::explained('grab', 'Sending a release to the download client', 'The indexer found it; the client has it now.', 'snatch'),
        AWord::explained('pin', 'The version a service is held at', ''),
    );
    $screen = theWordsScreen(AStackThatExplainsItsWords::with($glossary));
    $screen->mount('snatch');

    expect($screen->looking)->toBe('snatch')
        ->and($screen->answer()->words)->toHaveCount(1)
        ->and($screen->answer()->words[0]->isOpen)->toBeTrue();

    $screen->toggle('0');

    expect($screen->answer()->words[0]->isOpen)->toBeFalse();
});

it('opens on no word where the route names none, or a blank', function (string ...$named): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->mount(...$named);

    expect([$screen->looking, $screen->open])->toBe(['', ''])
        ->and($screen->answer()->words)->toHaveCount(3);
})->with([
    'nothing' => [],
    'a blank' => [' '],
]);

it('the way to one word is a route to this screen', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));

    expect(NativeRouter::resolve($screen->goes()->about(AStacksScreen::WordAbout, AWordInUse::named('pin'))))->not->toBeNull();
});

it('carries a word with a space or a slash to the screen as it was drawn', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));

    foreach (['port forwarding', 'AC/DC', 'Dune: Part Two'] as $word) {
        expect(NativeRouter::resolve($screen->goes()->about(AStacksScreen::WordAbout, AWordInUse::named($word))))->toHaveKey('params.about', $word);
    }
});

/** What the stack explains when asked for one word its glossary does not list. */
function aWordOnlyAskedFor(): TheGlossary
{
    return TheGlossary::of(
        AWord::explained('grab', 'Sending a release to the download client', 'The indexer found it; the client has it now.', 'snatch')
            ->writtenAs(WhatElseItIsCalled::formsOf('grabbed')),
    );
}

it('offers to ask the stack for a word the glossary it holds has no entry for, and asks nothing until tapped', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->alsoExplaining(aWordOnlyAskedFor());
    $screen = theWordsScreen($explaining);
    $screen->looking = 'grabbed ';

    expect(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('stacks.words.ask', ['word' => 'grabbed']), __('health.ask_again')])
        ->and($explaining->wordsAsked())->toBe([]);
});

it('offers nothing to ask where the glossary it holds explains the word, or nothing is looked for', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->alsoExplaining(aWordOnlyAskedFor());
    $screen = theWordsScreen($explaining);

    foreach (['PIN', 'uploading', ''] as $looking) {
        $screen->looking = $looking;
        $screen->askTheStack();

        expect($screen->answer()->mayAsk)->toBeNull($looking);
    }

    expect($explaining->wordsAsked())->toBe([]);
});

it('asks nothing before the glossary has been read', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->alsoExplaining(aWordOnlyAskedFor());
    $screen = theWordsScreen($explaining);
    $screen->looking = 'grabbed';

    $screen->askTheStack();

    expect($explaining->wordsAsked())->toBe([])
        ->and($explaining->askings())->toBe(0);
});

it('a word the stack explains joins the words, drawn, searched and opened as every other word is', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->alsoExplaining(aWordOnlyAskedFor());
    $screen = theWordsScreen($explaining);
    $screen->looking = 'grabbed';
    $screen->answer();

    $screen->askTheStack();

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $screen->answer()->words))->toBe(['grab'])
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain('Sending a release to the download client')
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('stacks.words.also_called', ['names' => 'snatch']))
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('stacks.words.more', ['word' => 'grab']), __('health.ask_again')])
        ->and($explaining->wordsAsked())->toBe(['grabbed'])
        ->and($explaining->askings())->toBe(1);

    $screen->looking = 'snatch';
    $screen->toggle('0');

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain('The indexer found it; the client has it now.');

    // Joined to the words already held, not in place of them.
    $screen->looking = '';

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $screen->answer()->words))->toBe(['pin', 'seeding', 'stack', 'grab']);
});

it('a word the stack has no entry for either is shown as it came, and not offered again', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $screen = theWordsScreen($explaining);
    $screen->looking = 'Grabber';
    $screen->answer();

    $screen->askTheStack();
    $screen->askTheStack();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('stacks.words.unexplained', ['word' => 'Grabber']))
        ->and($screen->answer()->askingMet)->toBeNull()
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('health.ask_again')])
        ->and($explaining->wordsAsked())->toBe(['Grabber']);
});

it('what one word came to is not said of another word looked for next', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $screen = theWordsScreen($explaining);
    $screen->looking = 'Grabber';
    $screen->answer();
    $screen->askTheStack();

    $screen->looking = 'indexer';

    expect($screen->answer()->unexplained)->toBeNull()
        ->and($screen->answer()->askingMet)->toBeNull()
        ->and($screen->answer()->mayAsk)->toBe('indexer');
});

it('what stood in the way of asking is said, and asking stays offered', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->meetingWhenAskedAlone(Obstacle::of(KindOfObstacle::StackDidNotAnswer));
    $screen = theWordsScreen($explaining);
    $screen->looking = 'grabbed';
    $screen->answer();

    $screen->askTheStack();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__(KindOfObstacle::StackDidNotAnswer->said()))
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->toBe([__('stacks.words.ask', ['word' => 'grabbed']), __('health.ask_again')]);
});

it('a credential the stack refused while asking for one word lets the session go', function (): void {
    $keychain = AKeychainInMemory::working();
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords())->meetingWhenAskedAlone(Obstacle::of(KindOfObstacle::CredentialWasRefused)), $keychain);
    $screen->looking = 'grabbed';
    $screen->answer();

    $screen->askTheStack();

    expect($keychain->isHolding(theStackWhoseWordsAreRead()->id()))->toBeFalse();
});

it('a session that ended before asking for one word asks nothing, and the screen says it ended', function (): void {
    $keychain = AKeychainInMemory::working();
    $explaining = AStackThatExplainsItsWords::with(aFewWords())->alsoExplaining(aWordOnlyAskedFor());
    $screen = theWordsScreen($explaining, $keychain);
    $screen->looking = 'grabbed';
    $screen->answer();
    $keychain->forget(theStackWhoseWordsAreRead()->id());

    $screen->askTheStack();

    expect($explaining->wordsAsked())->toBe([])
        ->and($screen->answer()->went->isSignedIn)->toBeFalse();
});

it('asking again forgets what asking for one word came to', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->looking = 'Grabber';
    $screen->answer();
    $screen->askTheStack();

    $screen->again();

    expect($screen->asked)->toBeNull()
        ->and($screen->answer()->mayAsk)->toBe('Grabber');
});

it('draws what is typed in the search box', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->looking = 'seed';

    expect(WhatTheFieldsHold::on($screen))->toBe(['seed']);
});

it('lists only the words another screen draws, in its order, with no search, and the way to every word', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->mount(TheWordsOnAScreen::named('sharing', 'pin')->namedInAPath());
    $drawn = WhatTheDeviceWouldDraw::by($screen)->said();

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $screen->answer()->words))->toBe(['seeding', 'pin'])
        ->and($screen->answer()->notExplained)->toBe('')
        ->and(WhatTheFieldsHold::on($screen))->toBe([])
        ->and($drawn)->toContain(__('stacks.words.on_this_screen_heading'))
        ->and($drawn)->toContain(__('stacks.words.every_word'))
        ->and($drawn)->not->toContain(__('stacks.words.heading'))
        ->and($drawn)->not->toContain('Everything lemonfiber runs on a machine');
});

it('names a word another screen draws that the glossary has no entry for, and lists each entry once', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $screen->mount(TheWordsOnAScreen::named('seeding', 'sharing', 'tracker', 'ratio')->namedInAPath());

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $screen->answer()->words))->toBe(['seeding'])
        ->and($screen->answer()->notExplained)->toBe('tracker, ratio')
        ->and(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(__('stacks.words.on_this_screen_unexplained', ['words' => 'tracker, ratio']));
});

it('opens and closes a word in a screen\'s list, and asks again for the same list', function (): void {
    $explaining = AStackThatExplainsItsWords::with(aFewWords());
    $screen = theWordsScreen($explaining);
    $screen->mount(TheWordsOnAScreen::named('seeding', 'pin')->namedInAPath());
    $screen->toggle('1');

    expect($screen->answer()->words[1]->isOpen)->toBeTrue();

    $screen->again();

    expect(array_map(static fn(AWordAsShown $word): string => $word->word, $screen->answer()->words))->toBe(['seeding', 'pin']);
});

it('carries a screen\'s words to this screen as they were drawn', function (): void {
    $screen = theWordsScreen(AStackThatExplainsItsWords::with(aFewWords()));
    $words = TheWordsOnAScreen::named('download client', 'down/up ratio');

    expect(NativeRouter::resolve($screen->goes()->about(AStacksScreen::WordAbout, $words)))->toHaveKey('params.about', "download client\ndown/up ratio");
});
