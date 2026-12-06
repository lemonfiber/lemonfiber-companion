<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use InvalidArgumentException;

use function sprintf;

/**
 * A release to explain was asked for without a title, or as something that is neither a film nor a series.
 */
final class NotAReleaseToExplain extends InvalidArgumentException
{
    public static function untitled(): self
    {
        return new self('A release to explain needs its title.');
    }

    public static function ofAnotherKind(KindOfTitle $kind): self
    {
        return new self(sprintf('A release is explained as a film or a series, not as `%s`.', $kind->value));
    }
}
