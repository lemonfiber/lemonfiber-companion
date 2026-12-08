<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\APlugin;
use Modules\Kernel\Api\APluginActWasNotRehearsed;
use Modules\Kernel\Api\APluginUpdateAgreed;
use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\KeysAreTheCataloguesToName;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\TheRecipes;
use Modules\Kernel\Api\TheSigners;
use Modules\Kernel\Api\WhatVouchesForAPlugin;
use Tests\Support\APluginAsItArrives;
use Tests\Support\APluginsImagesAsTheyArrive;

/** Another plugin than the one every reading here is about. */
function aPluginNoReadingIsAbout(): APlugin
{
    return APlugin::named('unmanic', '0.2.0', 'Unmanic', WhatVouchesForAPlugin::recorded('unmanic', '', '', reviewed: false, upstream: '', licence: ''), TheRecipes::these());
}

it('agrees to an update only against a reading of updating that plugin', function (): void {
    $tdarr = APluginAsItArrives::held();

    foreach ([
        'the listing' => [APluginAsItArrives::theListing(), $tdarr],
        'what an update came to' => [APluginAsItArrives::theUpdateNotHeld(), $tdarr],
        'a reading of removing it' => [APluginAsItArrives::theRemovalReading(), $tdarr],
        'a reading of installing' => [APluginAsItArrives::theReading(), $tdarr],
        'another plugin' => [APluginAsItArrives::theUpdateReading(), aPluginNoReadingIsAbout()],
    ] as $which => [$reading, $plugin]) {
        expect(static fn(): APluginUpdateAgreed => APluginUpdateAgreed::after($reading, $plugin, PluginLines::none(), TheSigners::of()))
            ->toThrow(APluginActWasNotRehearsed::class, 'Agreed to update a plugin', $which);
    }

    $agreed = APluginUpdateAgreed::after(APluginAsItArrives::theUpdateReading(), $tdarr, PluginLines::under('approved', 'secrets@elsewhere', APluginAsItArrives::APPROVAL), TheSigners::of());
    $approved = [];

    foreach ($agreed->approved() as $value) {
        $approved[] = $value;
    }

    expect($agreed->plugin())->toBe('tdarr')
        ->and($agreed->source()->said())->toBe('tdarr')
        ->and($agreed->agreement())->toBe(APluginAsItArrives::AGREEMENT)
        ->and($approved)->toBe([APluginAsItArrives::APPROVAL]);
});

it('refuses a yes to updating against a reading that names no agreement to quote', function (): void {
    expect(static fn(): APluginUpdateAgreed => APluginUpdateAgreed::after(APluginAsItArrives::theUpdateReading(''), APluginAsItArrives::held(), PluginLines::none(), TheSigners::of()))
        ->toThrow(APluginActWasNotRehearsed::class);
});

it('carries the keys named for a plugin the catalogue did not sign, and refuses keys for one it signed', function (): void {
    $key = ASigner::aKey('PEM');
    $agreed = APluginUpdateAgreed::after(APluginAsItArrives::theUpdateReading(), APluginsImagesAsTheyArrive::unsigned(), PluginLines::none(), TheSigners::of($key));

    expect($agreed->source()->said())->toBe(APluginsImagesAsTheyArrive::SOURCE)
        ->and(iterator_to_array($agreed->source()->signers(), preserve_keys: false))->toBe([$key])
        ->and(static fn(): APluginUpdateAgreed => APluginUpdateAgreed::after(APluginAsItArrives::theUpdateReading(), APluginAsItArrives::held(), PluginLines::none(), TheSigners::of($key)))
        ->toThrow(KeysAreTheCataloguesToName::class);
});
