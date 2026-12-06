<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * What the stack said of its subtitle finder, or the reason that could not be learned.
 */
final readonly class WhatTheFinderSays
{
    private function __construct(private TheSubtitleFinder|Obstacle $answer) {}

    public static function said(TheSubtitleFinder $said): self
    {
        return new self($said);
    }

    public static function met(Obstacle $why): self
    {
        return new self($why);
    }

    /**
     * @template TSaid of object
     * @template TMet of object
     *
     * @param Closure(TheSubtitleFinder): TSaid $said
     * @param Closure(Obstacle): TMet           $met
     *
     * @return TSaid|TMet
     */
    public function either(Closure $said, Closure $met): object
    {
        return $this->answer instanceof Obstacle
            ? $met($this->answer)
            : $said($this->answer);
    }
}
