<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * A release the operator asks the stack to explain the score of: its title, and whether it is a film or a series.
 */
final readonly class AReleaseToExplain
{
    private function __construct(private string $title, private KindOfTitle $kind) {}

    /** This release; a blank title, or a kind that is neither a film nor a series, is refused. */
    public static function of(string $title, KindOfTitle $kind): self
    {
        if (trim($title) === '') {
            throw NotAReleaseToExplain::untitled();
        }

        if (! self::canBe($kind)) {
            throw NotAReleaseToExplain::ofAnotherKind($kind);
        }

        return new self(trim($title), $kind);
    }

    /** Whether a release can be explained as this kind: a series or a film. */
    public static function canBe(KindOfTitle $kind): bool
    {
        return $kind === KindOfTitle::Series || $kind === KindOfTitle::Film;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function kind(): KindOfTitle
    {
        return $this->kind;
    }
}
