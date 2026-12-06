<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * A release's score as the stack explained it, or the reason it could not be asked.
 */
final readonly class WhatTheScoreCameTo
{
    private function __construct(private TheScoreExplained|Obstacle $answer) {}

    public static function explained(TheScoreExplained $said): self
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
     * @param Closure(TheScoreExplained): TSaid $said
     * @param Closure(Obstacle): TMet        $met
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
