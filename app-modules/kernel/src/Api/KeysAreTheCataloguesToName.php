<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use InvalidArgumentException;

use function sprintf;

/**
 * Keys were named for a plugin the catalogue vouches for, which the operator's keys do not widen.
 */
final class KeysAreTheCataloguesToName extends InvalidArgumentException
{
    public static function for(string $source): self
    {
        return new self(sprintf(
            'Keys were named for `%s`, which the catalogue vouches for: its images are checked against the keys the catalogue names, and an operator\'s key would widen what is trusted for it.',
            $source,
        ));
    }
}
