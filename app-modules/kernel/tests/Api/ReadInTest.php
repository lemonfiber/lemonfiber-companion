<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;

use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\ReadIn;
use Modules\Kernel\Api\ReadInSaysNothing;
use Tests\Support\TheWordCarriedOut;

/** The choice, as a word drawn through its two arms. Named for this file. */
function whichArmItTakes(ReadIn $read): string
{
    return $read->either(
        nothing: static fn(): TheWordCarriedOut => new TheWordCarriedOut('nothing'),
        in: static fn(Language $language): TheWordCarriedOut => new TheWordCarriedOut($language->englishName()),
    )->said;
}

it('is kept under none, or under the code of the language chosen', function (): void {
    $none = ReadIn::nothing();
    $twi = ReadIn::in(Language::Twi);

    expect($none->word())->toBe('none')
        ->and($none->isNothing())->toBeTrue()
        ->and(whichArmItTakes($none))->toBe('nothing')
        ->and($twi->word())->toBe('tw')
        ->and($twi->isNothing())->toBeFalse()
        ->and(whichArmItTakes($twi))->toBe('Twi');
});

it('reads back the choice kept under a word', function (): void {
    expect(ReadIn::kept('none'))->toEqual(ReadIn::nothing())
        ->and(ReadIn::kept('tw'))->toEqual(ReadIn::in(Language::Twi));
});

it('refuses a word that is neither none nor a language code', function (string $word): void {
    expect(static fn(): ReadIn => ReadIn::kept($word))->toThrow(ReadInSaysNothing::class, $word);
})->with(['not a language', 'NL', '']);

it('is the same choice as another kept under the same word', function (): void {
    expect(ReadIn::nothing()->is(ReadIn::nothing()))->toBeTrue()
        ->and(ReadIn::in(Language::Dutch)->is(ReadIn::kept('nl')))->toBeTrue()
        ->and(ReadIn::in(Language::Dutch)->is(ReadIn::nothing()))->toBeFalse()
        ->and(ReadIn::in(Language::Dutch)->is(ReadIn::in(Language::English)))->toBeFalse();
});
