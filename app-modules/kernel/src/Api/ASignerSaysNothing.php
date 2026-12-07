<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use InvalidArgumentException;

use function sprintf;

/**
 * A key named for a plugin's images was left blank where it owes a word.
 */
final class ASignerSaysNothing extends InvalidArgumentException
{
    public static function about(string $field): self
    {
        return new self(sprintf('A key named for a plugin\'s images has its `%s` blank, and a blank key checks nothing.', $field));
    }
}
