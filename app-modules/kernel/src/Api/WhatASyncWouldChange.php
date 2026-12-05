<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Everything one curator's sync would write: formats and profiles created, formats removed, scores and limits changed.
 */
final readonly class WhatASyncWouldChange
{
    private function __construct(
        private TheNamesASyncWrites $formatsCreated,
        private TheNamesASyncWrites $formatsRemoved,
        private TheNamesASyncWrites $profilesCreated,
        private TheScoreChanges $scores,
        private TheLimitChanges $limits,
    ) {}

    public static function of(TheNamesASyncWrites $formatsCreated, TheNamesASyncWrites $formatsRemoved, TheNamesASyncWrites $profilesCreated, TheScoreChanges $scores, TheLimitChanges $limits): self
    {
        return new self($formatsCreated, $formatsRemoved, $profilesCreated, $scores, $limits);
    }

    public function formatsCreated(): TheNamesASyncWrites
    {
        return $this->formatsCreated;
    }

    public function formatsRemoved(): TheNamesASyncWrites
    {
        return $this->formatsRemoved;
    }

    public function profilesCreated(): TheNamesASyncWrites
    {
        return $this->profilesCreated;
    }

    public function scores(): TheScoreChanges
    {
        return $this->scores;
    }

    public function limits(): TheLimitChanges
    {
        return $this->limits;
    }

    /** Whether it would write nothing at all. */
    public function isEmpty(): bool
    {
        return $this->formatsCreated->isEmpty() && $this->formatsRemoved->isEmpty() && $this->profilesCreated->isEmpty() && $this->scores->isEmpty() && $this->limits->isEmpty();
    }
}
