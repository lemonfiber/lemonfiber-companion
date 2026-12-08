<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\ACatalogueEntry;
use Modules\Kernel\Api\APluginSource;
use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\KeysAreTheCataloguesToName;
use Modules\Kernel\Api\PluginSaysNothing;
use Modules\Kernel\Api\TheSigners;
use Tests\Support\APluginAsItArrives;
use Tests\Support\APluginsImagesAsTheyArrive;

it('takes keys for a source the operator typed, and for an update of a plugin the catalogue did not sign', function (): void {
    $key = ASigner::aKey('PEM');
    $typed = APluginSource::typed('  https://example.com/tdarr.git@v2 ')->signedBy(TheSigners::of($key));
    $update = APluginSource::toUpdate(APluginsImagesAsTheyArrive::unsigned());

    expect($typed->said())->toBe('https://example.com/tdarr.git@v2')
        ->and($typed->takesKeys())->toBeTrue()
        ->and(iterator_to_array($typed->signers(), preserve_keys: false))->toBe([$key])
        ->and(APluginSource::typed('tdarr')->signers())->toHaveCount(0)
        ->and($update->said())->toBe(APluginsImagesAsTheyArrive::SOURCE)
        ->and($update->takesKeys())->toBeTrue();
});

it('takes no key for an entry chosen from the catalogue, or for an update of a plugin it signed', function (): void {
    $listed = APluginSource::listed(ACatalogueEntry::offered('bazarr', 'Bazarr', 'Finds subtitles for films and series.', '1.4.0', 'Films and series play without subtitles.'));
    $signed = APluginSource::toUpdate(APluginAsItArrives::held());

    expect($listed->takesKeys())->toBeFalse()
        ->and($signed->takesKeys())->toBeFalse()
        ->and($signed->said())->toBe('tdarr')
        ->and($listed->signedBy(TheSigners::of())->signers())->toHaveCount(0)
        ->and(static fn(): APluginSource => $listed->signedBy(TheSigners::of(ASigner::aKey('PEM'))))->toThrow(KeysAreTheCataloguesToName::class, '`bazarr`')
        ->and(static fn(): APluginSource => $signed->signedBy(TheSigners::of(ASigner::aKey('PEM'))))->toThrow(KeysAreTheCataloguesToName::class, '`tdarr`');
});

it('refuses a blank source', function (): void {
    expect(static fn(): APluginSource => APluginSource::typed('  '))->toThrow(PluginSaysNothing::class);
});
