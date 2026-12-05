<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * A quality sync the stack previewed without writing, which the operator may apply.
 *
 * {@see WatchingTheAutomations::sync()} takes one of these and nothing else, and
 * the only way to make one is from a rehearsed answer.
 */
final readonly class ASyncPreviewed
{
    private function __construct(private TheQualitySyncs $shown) {}

    /** The preview the stack answered; an answer that was not a rehearsal is refused. */
    public static function by(TheQualityChosen $previewed): self
    {
        if (! $previewed->wasRehearsed()) {
            throw ThereIsNothingToAgreeTo::previewed();
        }

        return new self($previewed->syncs());
    }

    /** What the preview said each curator would be written. */
    public function shown(): TheQualitySyncs
    {
        return $this->shown;
    }
}
