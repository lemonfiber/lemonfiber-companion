<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function is_array;

use Modules\Kernel\Api\AnImageVouchedFor;
use Modules\Kernel\Api\HowAnImageIsVouchedFor;
use Modules\Kernel\Api\ImageDigest;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\TheImagesVouchedFor;
use Modules\Sdk\Api\Fields\PluginsField;
use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\PluginsAreUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * What vouched for each image a plugin pins, as a plugin's record and an install's reading both carry it.
 *
 * Absent is none, as a record written before images were kept says. A signed
 * image names the key it verified against and any other names why; a row
 * missing either, or naming a standing the contract does not, is refused.
 */
final readonly class ImageVouchRows
{
    /** @param array<mixed> $row */
    public static function of(array $row): TheImagesVouchedFor
    {
        if (! array_key_exists(PluginsField::Images->value, $row)) {
            return TheImagesVouchedFor::of();
        }

        if (! is_array($row[PluginsField::Images->value])) {
            throw PluginsAreUnreadable::missing(PluginsField::Images);
        }

        $found = [];

        foreach (InTheOrderSent::rows($row[PluginsField::Images->value]) as $at => $image) {
            $found[] = is_array($image) ? self::one($image, $at) : throw PluginsAreUnreadable::entry(PluginsField::Images, WireField::Image, $at);
        }

        return TheImagesVouchedFor::of(...$found);
    }

    /** @param array<mixed> $image */
    private static function one(array $image, int $at): AnImageVouchedFor
    {
        $standing = HowAnImageIsVouchedFor::tryFrom(self::text($image, PluginsField::Provenance, $at))
            ?? throw PluginsAreUnreadable::entry(PluginsField::Images, PluginsField::Provenance, $at);

        return AnImageVouchedFor::of(
            ServiceId::called(self::text($image, WireField::Service, $at)),
            self::text($image, WireField::Image, $at),
            ImageDigest::of(self::text($image, WireField::Digest, $at)),
            $standing,
            match ($standing) {
                HowAnImageIsVouchedFor::Signed => self::text($image, WireField::By, $at),
                HowAnImageIsVouchedFor::Unproven, HowAnImageIsVouchedFor::Refused => self::text($image, WireField::Why, $at),
            },
        );
    }

    /** @param array<mixed> $image */
    private static function text(array $image, NamesAWireField $field, int $at): string
    {
        return Required::text($image, $field, PluginsAreUnreadable::entry(PluginsField::Images, $field, $at));
    }
}
