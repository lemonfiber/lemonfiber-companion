<?php

declare(strict_types=1);

use Modules\Kernel\Api\HowAScoreStands;
use Modules\Kernel\Api\WhatBecameOfTheChoice;
use Modules\Kernel\Api\WhereTheAskingStands;
use Tests\Support\TheGeneratedEnvelopes;
use Tests\Support\TheWireUnions;

it('everything a quality choice can become has a case, on both envelopes that carry it', function (): void {
    // The one where a missing case would be worst: a disposition drawn as the
    // nearest one could call a held choice recorded, and nobody would be asked
    // to confirm it.
    $quality = TheWireUnions::unionIn(TheGeneratedEnvelopes::theGeneratedEnvelope('QualityEnvelope'), 'disposition');
    $music = TheWireUnions::unionIn(TheGeneratedEnvelopes::theGeneratedEnvelope('MusicEnvelope'), 'disposition');

    expect($quality)->not->toBe([], 'no disposition union was found in the generated quality envelope');
    expect(TheWireUnions::valuesOf(WhatBecameOfTheChoice::cases()))->toBe($quality)->toBe($music);
});

it('everything asking a service about quality can come to has a case', function (): void {
    // Tags on objects of their own rather than a union, because the failing
    // one carries a detail beside it, so they are gathered by tag.
    preg_match_all("/\\bstate: '([a-z_-]+)'/", TheGeneratedEnvelopes::theGeneratedEnvelope('UpgradeEnvelope'), $found);
    $words = array_values(array_unique($found[1]));
    sort($words);

    expect($words)->not->toBe([], 'no outcome states were found in the generated upgrade envelope');
    expect(TheWireUnions::valuesOf(WhereTheAskingStands::cases()))->toBe($words);
});

it('everywhere the score of a release can stand has a case', function (): void {
    $standings = TheWireUnions::unionIn(TheGeneratedEnvelopes::theGeneratedEnvelope('QualityEnvelope'), 'standing');

    expect($standings)->not->toBe([], 'no standing union was found in the generated quality envelope');
    expect(TheWireUnions::valuesOf(HowAScoreStands::cases()))->toBe($standings);
});
