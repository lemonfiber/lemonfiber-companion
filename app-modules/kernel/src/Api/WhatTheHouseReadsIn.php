<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/** The languages a house offers subtitles in, or why it would not say. */
final readonly class WhatTheHouseReadsIn
{
    private function __construct(private TheHousesSubtitleLanguages|Obstacle $answer) {}

    public static function told(TheHousesSubtitleLanguages $languages): self
    {
        return new self($languages);
    }

    public static function refused(Obstacle $why): self
    {
        return new self($why);
    }

    /**
     * @template TTold of object
     * @template TRefused of object
     *
     * @param Closure(TheHousesSubtitleLanguages): TTold $told
     * @param Closure(Obstacle): TRefused                $refused
     *
     * @return TTold|TRefused
     */
    public function either(Closure $told, Closure $refused): object
    {
        return $this->answer instanceof Obstacle ? $refused($this->answer) : $told($this->answer);
    }
}
