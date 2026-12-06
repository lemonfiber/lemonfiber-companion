<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One item the subtitle finder tracks that lacks a wanted language, with the languages it lacks.
 */
final readonly class AnItemMissingSubtitles
{
    private function __construct(private ASubtitledItem $item, private SubtitleLanguages $languages) {}

    public static function of(ASubtitledItem $item, SubtitleLanguages $languages): self
    {
        return new self($item, $languages);
    }

    public function item(): ASubtitledItem
    {
        return $this->item;
    }

    public function languages(): SubtitleLanguages
    {
        return $this->languages;
    }
}
