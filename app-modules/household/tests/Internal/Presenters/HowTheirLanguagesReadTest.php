<?php

declare(strict_types=1);

use Modules\Household\Internal\Presenters\HowTheirLanguagesRead;
use Modules\Household\Internal\ViewModels\AChoiceAsShown;
use Modules\Kernel\Api\HearIn;
use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\ReadIn;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Kernel\Api\TheirLanguages;
use Tests\TestCase;

// The catalogue is read, so the application is booted.
uses(TestCase::class);

/**
 * Each language offered, as the word it is kept under, marked where chosen. Named for this file.
 *
 * @param list<AChoiceAsShown> $offered
 *
 * @return list<string>
 */
function theLanguagesItOffers(array $offered): array
{
    return array_map(static fn(AChoiceAsShown $language): string => sprintf('%s%s', $language->word, $language->chosen ? '*' : ''), $offered);
}

/**
 * Each language offered as the member reads it, in this locale. Named for this file.
 *
 * @param list<AChoiceAsShown> $offered
 *
 * @return list<string>
 */
function theLanguagesItSays(array $offered, string $locale): array
{
    $said = [];

    foreach ($offered as $language) {
        $line = __($language->said, ['language' => $language->named], $locale);
        $said[] = is_string($line) ? $line : '';
    }

    return $said;
}

it('offers every language to hear, and no subtitles beside each the house names, marking the ones chosen', function (): void {
    $shown = new HowTheirLanguagesRead()->chosen(TheirLanguages::of(HearIn::Dutch, ReadIn::nothing()), TheHousesSubtitleLanguages::named('Dutch', 'English'));

    expect(theLanguagesItOffers($shown->hear))->toBe(['original', 'nl*', 'en'])
        ->and(theLanguagesItOffers($shown->read))->toBe(['none*', 'nl', 'en'])
        ->and($shown->unread)->toBeFalse();
});

it('marks no language the house names where the one chosen is none of them', function (): void {
    $shown = new HowTheirLanguagesRead()->chosen(TheirLanguages::of(HearIn::TheOriginal, ReadIn::in(Language::Twi)), TheHousesSubtitleLanguages::named('English'));

    expect(theLanguagesItOffers($shown->read))->toBe(['none', 'en']);
});

it('offers no subtitles and the language chosen, and says the house did not say, where it could not be asked', function (): void {
    $chosen = new HowTheirLanguagesRead()->unread(TheirLanguages::of(HearIn::TheOriginal, ReadIn::in(Language::Twi)));
    $none = new HowTheirLanguagesRead()->unread(TheirLanguages::asTheTitleComes());

    expect(theLanguagesItOffers($chosen->read))->toBe(['none', 'tw*'])
        ->and(theLanguagesItOffers($chosen->hear))->toBe(['original*', 'nl', 'en'])
        ->and($chosen->unread)->toBeTrue()
        ->and(theLanguagesItOffers($none->read))->toBe(['none*']);
});

it('says each subtitle language by the name the house gives it, in every language, and every language to hear apart from the others', function (string $locale): void {
    $shown = new HowTheirLanguagesRead()->chosen(TheirLanguages::asTheTitleComes(), TheHousesSubtitleLanguages::named('Dutch', 'Twi'));
    $heard = theLanguagesItSays($shown->hear, $locale);

    expect(theLanguagesItSays($shown->read, $locale))->toBe([__('household.languages.no_subtitles', locale: $locale), 'Dutch', 'Twi'])
        ->and(array_unique($heard))->toHaveCount(count($shown->hear));

    foreach ($shown->hear as $language) {
        expect(__($language->said, locale: $locale))->not->toBe($language->said);
    }
})->with(['en', 'nl']);
