<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use InvalidArgumentException;

use function sprintf;

/** A word kept for a choice of subtitles that is neither none nor an ISO 639-1 code. */
final class ReadInSaysNothing extends InvalidArgumentException
{
    public static function of(string $word): self
    {
        return new self(sprintf('`%s` is neither none nor an ISO 639-1 code, so it names no choice of subtitles.', $word));
    }
}
