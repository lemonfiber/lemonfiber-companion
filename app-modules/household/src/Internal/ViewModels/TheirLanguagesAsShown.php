<?php

declare(strict_types=1);

namespace Modules\Household\Internal\ViewModels;

/**
 * What a member chose to hear and read titles in, and every language they can choose for each.
 */
final readonly class TheirLanguagesAsShown
{
    /**
     * @param list<AChoiceAsShown> $hear every language to hear titles in, the one chosen now marked
     * @param list<AChoiceAsShown> $read   every language the house offers subtitles in, and none, the one chosen now marked
     * @param bool                 $unread whether the house did not say which languages it offers subtitles in
     */
    public function __construct(
        public array $hear,
        public array $read,
        public bool $unread,
    ) {}
}
