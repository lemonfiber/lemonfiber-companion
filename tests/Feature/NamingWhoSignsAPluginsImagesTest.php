<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\ARefusalInItsWords;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowExtendingItIsGoing;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\ThePlugins;
use Modules\Kernel\Api\WhatTheRefusalNamed;
use Modules\Operator\Internal\Screens\WhatExtendsThisStack;
use Tests\Support\APluginAsItArrives;
use Tests\Support\APluginsImagesAsTheyArrive;
use Tests\Support\Fakes\AStackThatExtendsItself;
use Tests\Support\ThePluginsScreen;
use Tests\Support\WhatTheDeviceWouldDraw;

// Who signs a plugin's images: keys named for a source the operator typed or
// an update of a plugin the catalogue did not sign, each rehearsed again, and
// what vouched for each image an installed plugin pins.

/** The screen, signed in, in front of this stack. Named for this file. */
function theSigningScreen(AStackThatExtendsItself $extending): WhatExtendsThisStack
{
    return ThePluginsScreen::on(
        Stack::of(
            StackId::of(Nonce::of(str_repeat('c', Nonce::SHORTEST))),
            StackName::of('The loft'),
            Address::of('https://192.168.1.42:8443'),
            Fingerprint::of(str_repeat('d', Fingerprint::CHARACTERS)),
        ),
        $extending,
    );
}

/**
 * Each answer a rehearsal is followed to, once for every time it is asked. Named for this file.
 *
 * @return list<HowExtendingItIsGoing>
 */
function rehearsedEachTime(ThePlugins $reading, int $times): array
{
    $answers = [];

    for ($at = 1; $at <= $times; $at++) {
        $answers[] = HowExtendingItIsGoing::underway(Job::named(sprintf('j-%d', $at)));
        $answers[] = HowExtendingItIsGoing::done($reading);
    }

    return $answers;
}

/**
 * A line of the plugins catalogue, filled in. Named for this file.
 *
 * @param array<string, string> $with
 */
function aSigningLine(string $key, array $with = []): string
{
    $said = __($key, $with);

    return is_string($said) ? $said : '';
}

/**
 * The line for each image Tdarr pins, with what vouched for it in the stack's words. Named for this file.
 *
 * @return list<string>
 */
function theImageLines(): array
{
    return [
        aSigningLine('plugins.image', ['service' => 'tdarr', 'image' => 'ghcr.io/haveagitgat/tdarr:2.1.0', 'digest' => APluginsImagesAsTheyArrive::DIGEST]),
        aSigningLine('plugins.image_signed', ['because' => 'the operator\'s key SHA256:k1']),
        aSigningLine('plugins.image_unproven', ['because' => 'No key was named for it']),
        aSigningLine('plugins.image_refused', ['because' => 'Its signature does not verify against any key named']),
    ];
}

/** The screen rehearsing an install from a source typed. Named for this file. */
function aTypedSourceRehearsed(WhatExtendsThisStack $screen): void
{
    $screen->installOne();
    $screen->source = 'tdarr';
    $screen->rehearse();
    $screen->whileItRuns();
}

it('offers keys for a source typed, rehearses again with each named or taken back, and sends those named on the yes', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...[...rehearsedEachTime(APluginAsItArrives::theReading(), 4), HowExtendingItIsGoing::underway(Job::named('j-5'))]);
    $screen = theSigningScreen($extending);
    aTypedSourceRehearsed($screen);
    $offered = WhatTheDeviceWouldDraw::by($screen);
    $screen->pastedKey = ' PEM ';
    $screen->nameAKey();
    $screen->whileItRuns();
    $screen->keyIssuer = 'https://issuer';
    $screen->keySubject = 'repo:o/r';
    $screen->keyRepository = 'o/r';
    $screen->nameAKey();
    $screen->whileItRuns();
    $named = WhatTheDeviceWouldDraw::by($screen);
    $screen->forgetTheKey(0);
    $screen->whileItRuns();
    $screen->answer();
    $screen->agree();

    expect($offered->said())->toContain(aSigningLine('plugins.keys.heading'), aSigningLine('plugins.keys.none'))
        ->and($named->said())->toContain('PEM', aSigningLine('plugins.keys.an_identity', ['subject' => 'repo:o/r', 'issuer' => 'https://issuer', 'repository' => 'o/r']))
        ->and($screen->pastedKey)->toBe('')
        ->and($screen->keyIssuer)->toBe('')
        ->and($screen->keyRepository)->toBe('')
        ->and($extending->asked())->toBe([
            'rehearse:tdarr', 'after:j-1',
            'rehearse:tdarr signed by PEM', 'after:j-2',
            'rehearse:tdarr signed by PEM signed by repo:o/r as https://issuer in o/r', 'after:j-3',
            'rehearse:tdarr signed by repo:o/r as https://issuer in o/r', 'after:j-4',
            sprintf('install:tdarr:%s: signed by repo:o/r as https://issuer in o/r', APluginAsItArrives::AGREEMENT),
        ]);
});

it('names nothing where nothing is typed, or only half an identity, and takes back nothing for a place none holds', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...rehearsedEachTime(APluginAsItArrives::theReading(), 1));
    $screen = theSigningScreen($extending);
    aTypedSourceRehearsed($screen);
    $screen->nameAKey();
    $screen->keyIssuer = 'https://issuer';
    $screen->nameAKey();
    $screen->keySubject = 'repo:o/r';
    $screen->nameAKey();
    $screen->forgetTheKey(0);

    expect($screen->takesKeys())->toBeTrue()
        ->and($screen->keysAsNamed())->toBe([])
        ->and($extending->asked())->toBe(['rehearse:tdarr', 'after:j-1']);
});

it('offers keys for an update of a plugin the catalogue did not sign, and sends them on the yes', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginsImagesAsTheyArrive::theListing(), ...[...rehearsedEachTime(APluginAsItArrives::theUpdateReading(), 2), HowExtendingItIsGoing::underway(Job::named('j-3'))]);
    $screen = theSigningScreen($extending);
    $screen->answer();
    $screen->actOnTheRow('update', 0);
    $screen->whileItRuns();
    $offered = WhatTheDeviceWouldDraw::by($screen);
    $screen->pastedKey = 'PEM';
    $screen->nameAKey();
    $screen->whileItRuns();
    $screen->answer();
    $screen->agree();
    $source = APluginsImagesAsTheyArrive::SOURCE;

    expect($offered->said())->toContain(aSigningLine('plugins.keys.heading'))
        ->and($extending->asked())->toBe([
            'list',
            sprintf('rehearse update:tdarr:%s', $source), 'after:j-1',
            sprintf('rehearse update:tdarr:%s signed by PEM', $source), 'after:j-2',
            sprintf('update:tdarr:%s:%s: signed by PEM', $source, APluginAsItArrives::AGREEMENT),
        ]);
});

it('offers no key for an update of a plugin the catalogue signed, and names none it is handed', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...rehearsedEachTime(APluginAsItArrives::theUpdateReading(), 1));
    $screen = theSigningScreen($extending);
    $screen->answer();
    $screen->actOnTheRow('update', 0);
    $screen->whileItRuns();
    $screen->pastedKey = 'PEM';
    $screen->nameAKey();
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($screen->takesKeys())->toBeFalse()
        ->and($drawn->said())->not->toContain(aSigningLine('plugins.keys.heading'))
        ->and($extending->asked())->toBe(['list', 'rehearse update:tdarr:tdarr', 'after:j-1']);
});

it('draws each image an installed plugin pins with what vouched for it in the stack\'s words', function (): void {
    $screen = theSigningScreen(AStackThatExtendsItself::listing(APluginsImagesAsTheyArrive::theListing()));
    $said = WhatTheDeviceWouldDraw::by($screen)->said();

    expect($said)->toContain(aSigningLine('plugins.images'), ...theImageLines());
});

it('says a plugin\'s record names no images where it names none', function (): void {
    $screen = theSigningScreen(AStackThatExtendsItself::listing(APluginAsItArrives::theListing()));

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(aSigningLine('plugins.images'), aSigningLine('plugins.images_none'))
        ->and(WhatTheDeviceWouldDraw::by(theSigningScreen(AStackThatExtendsItself::listing(APluginsImagesAsTheyArrive::theListing())))->said())->not->toContain(aSigningLine('plugins.images_none'));
});

it('asks nothing again while a rehearsal is still followed', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), HowExtendingItIsGoing::underway(Job::named('j-1')));
    $screen = theSigningScreen($extending);
    $screen->installOne();
    $screen->source = 'tdarr';
    $screen->rehearse();
    $screen->rehearse();

    expect($extending->asked())->toBe(['rehearse:tdarr']);
});

it('takes back no key for an update of a plugin the catalogue signed', function (): void {
    $extending = AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...rehearsedEachTime(APluginAsItArrives::theUpdateReading(), 1));
    $screen = theSigningScreen($extending);
    $screen->answer();
    $screen->actOnTheRow('update', 0);
    $screen->whileItRuns();
    $screen->forgetTheKey(0);

    expect($extending->asked())->toBe(['list', 'rehearse update:tdarr:tdarr', 'after:j-1']);
});

it('draws each image a rehearsed install would pin with what would vouch for it', function (): void {
    $screen = theSigningScreen(AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...rehearsedEachTime(APluginAsItArrives::aReadingOf(APluginsImagesAsTheyArrive::unsigned()), 1)));
    aTypedSourceRehearsed($screen);

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(...theImageLines());
});

it('draws each image a rehearsed update would pin with what would vouch for it', function (): void {
    $screen = theSigningScreen(AStackThatExtendsItself::listing(APluginAsItArrives::theListing(), ...rehearsedEachTime(APluginAsItArrives::anUpdateReadingOf(APluginsImagesAsTheyArrive::unsigned()), 1)));
    $screen->answer();
    $screen->actOnTheRow('update', 0);
    $screen->whileItRuns();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain(...theImageLines());
});

it('draws a rehearsal refused for the keys named in the stack\'s words', function (): void {
    $refused = 'No key named verifies ghcr.io/haveagitgat/tdarr:2.1.0';
    $extending = AStackThatExtendsItself::listing(
        APluginAsItArrives::theListing(),
        ...[
            ...rehearsedEachTime(APluginAsItArrives::theReading(), 1),
            HowExtendingItIsGoing::underway(Job::named('j-2')),
            HowExtendingItIsGoing::refused(ARefusalInItsWords::said($refused, 'Nothing was installed and nothing was written.', WhatTheRefusalNamed::nothing())),
        ],
    );
    $screen = theSigningScreen($extending);
    aTypedSourceRehearsed($screen);
    $screen->pastedKey = APluginsImagesAsTheyArrive::KEY;
    $screen->nameAKey();
    $screen->whileItRuns();

    expect(WhatTheDeviceWouldDraw::by($screen)->said())->toContain($refused)
        ->and($extending->asked())->toBe(['rehearse:tdarr', 'after:j-1', sprintf('rehearse:tdarr signed by %s', APluginsImagesAsTheyArrive::KEY), 'after:j-2']);
});
