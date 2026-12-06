<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * A release's score as the stack explains it: who scored it, each format it matches, their total, how that stands, and why it could not be explained.
 */
final readonly class TheScoreExplained
{
    private function __construct(
        private string $release,
        private string $mediaType,
        private WhoScoresIt $scorer,
        private TheFormatsScored $formats,
        private int $total,
        private HowAScoreStands $stands,
        private string $why,
    ) {}

    /** The score as the stack gave it; `why` is empty where it gave none. */
    public static function of(string $release, string $mediaType, WhoScoresIt $scorer, TheFormatsScored $formats, int $total, HowAScoreStands $stands, string $why): self
    {
        return new self($release, $mediaType, $scorer, $formats, $total, $stands, trim($why));
    }

    public function release(): string
    {
        return $this->release;
    }

    public function mediaType(): string
    {
        return $this->mediaType;
    }

    public function scorer(): WhoScoresIt
    {
        return $this->scorer;
    }

    public function formats(): TheFormatsScored
    {
        return $this->formats;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function stands(): HowAScoreStands
    {
        return $this->stands;
    }

    public function why(): string
    {
        return $this->why;
    }
}
