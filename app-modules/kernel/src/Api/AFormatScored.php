<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One custom format a release matches, and the score the profile gives it.
 */
final readonly class AFormatScored
{
    private function __construct(private string $format, private int $score) {}

    public static function of(string $format, int $score): self
    {
        return new self($format, $score);
    }

    public function format(): string
    {
        return $this->format;
    }

    public function score(): int
    {
        return $this->score;
    }
}
