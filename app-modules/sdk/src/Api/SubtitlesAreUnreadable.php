<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use InvalidArgumentException;

use function sprintf;

/**
 * The `subtitles` envelope did not hold what the contract says it holds.
 */
final class SubtitlesAreUnreadable extends InvalidArgumentException
{
    /** A field it needs is missing or not what the contract says. */
    public static function missing(NamesAWireField $field): self
    {
        return new self(sprintf(
            'The subtitles envelope has no readable `%s`. This answer did not come from a lemonfiber of a version this app can read.',
            $field->value,
        ));
    }

    /** A field one entry of a list needs is missing or not what the contract says. */
    public static function entry(NamesAWireField $list, NamesAWireField $field, int $position): self
    {
        return new self(sprintf(
            'The subtitles envelope has an entry of `%s` at position %d with no readable `%s`. This answer did not come from a lemonfiber of a version this app can read.',
            $list->value,
            $position,
            $field->value,
        ));
    }
}
