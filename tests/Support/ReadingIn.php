<?php

declare(strict_types=1);

namespace Tests\Support;

use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\ReadIn;

/** A choice to read subtitles in a language every house can name, for a test that needs one. */
final readonly class ReadingIn
{
    public static function dutch(): ReadIn
    {
        return ReadIn::in(Language::Dutch);
    }

    public static function english(): ReadIn
    {
        return ReadIn::in(Language::English);
    }
}
