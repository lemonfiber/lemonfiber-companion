<?php

declare(strict_types=1);

namespace Modules\Household\Internal\Presenters;

use Modules\Household\Internal\ViewModels\AChoiceAsShown;
use Modules\Household\Internal\ViewModels\TheirLanguagesAsShown;
use Modules\Kernel\Api\HearIn;
use Modules\Kernel\Api\ReadIn;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Kernel\Api\TheirLanguages;

/**
 * A member's choice of languages, as the two rows of chips Profile offers it with.
 *
 * `F2`: data in, view model out. Every case of {@see HearIn} is offered, and
 * no subtitles beside each language the house offers subtitles in, by the
 * name the house gives it.
 */
final readonly class HowTheirLanguagesRead
{
    public function chosen(TheirLanguages $chosen, TheHousesSubtitleLanguages $offered): TheirLanguagesAsShown
    {
        $read = [$this->noSubtitles($chosen)];

        foreach ($offered as $language) {
            $read[] = $this->readIn($language, $chosen);
        }

        return new TheirLanguagesAsShown(hear: $this->hear($chosen), read: $read, unread: false);
    }

    /** Where the house did not say which languages it offers: no subtitles, and the language chosen where one is. */
    public function unread(TheirLanguages $chosen): TheirLanguagesAsShown
    {
        $read = [$this->noSubtitles($chosen)];

        if (! $chosen->read()->isNothing()) {
            $read[] = $this->readIn($chosen->read(), $chosen);
        }

        return new TheirLanguagesAsShown(hear: $this->hear($chosen), read: $read, unread: true);
    }

    /** @return list<AChoiceAsShown> */
    private function hear(TheirLanguages $chosen): array
    {
        $hear = [];

        foreach (HearIn::cases() as $case) {
            $hear[] = new AChoiceAsShown(said: $this->heard($case), word: $case->value, chosen: $case === $chosen->hear());
        }

        return $hear;
    }

    private function noSubtitles(TheirLanguages $chosen): AChoiceAsShown
    {
        $none = ReadIn::nothing();

        return new AChoiceAsShown(said: 'household.languages.no_subtitles', word: $none->word(), chosen: $none->is($chosen->read()));
    }

    private function readIn(ReadIn $language, TheirLanguages $chosen): AChoiceAsShown
    {
        return new AChoiceAsShown(
            said: 'household.languages.named_by_the_house',
            word: $language->word(),
            chosen: $language->is($chosen->read()),
            named: $language->name() ?? '',
        );
    }

    /** The catalogue key for the words that offer hearing titles in this language. */
    private function heard(HearIn $case): string
    {
        return match ($case) {
            HearIn::TheOriginal => 'household.languages.hear_original',
            HearIn::Dutch => 'household.languages.dutch',
            HearIn::English => 'household.languages.english',
        };
    }
}
