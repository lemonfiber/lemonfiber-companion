<?php

declare(strict_types=1);

namespace Tests\Support;

use LogicException;
use Modules\Kernel\Api\ReadIn;

use function sprintf;

/** A choice to read subtitles in a language every house can name, for a test that needs one. */
final readonly class ReadingIn
{
    public static function dutch(): ReadIn
    {
        return self::code('nl');
    }

    public static function english(): ReadIn
    {
        return self::code('en');
    }

    public static function code(string $code): ReadIn
    {
        return ReadIn::tryFrom($code) ?? throw new LogicException(sprintf('`%s` is no ISO 639-1 code.', $code));
    }
}
