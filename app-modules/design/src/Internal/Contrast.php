<?php

declare(strict_types=1);

namespace Modules\Design\Internal;

use function hexdec;
use function ltrim;
use function max;
use function min;

/** The contrast ratio between two `#RRGGBB` colours, as WCAG 2 defines it. */
final readonly class Contrast
{
    /** How much of a colour's luminance each channel carries, keyed by how far the channel sits from the low end: red, green, blue. */
    private const array WEIGHTS = [16 => 0.2126, 8 => 0.7152, 0 => 0.0722];

    /** The largest value one channel takes. */
    private const int CHANNEL = 255;

    /** The channel value at and below which the sRGB curve is a straight line. */
    private const float STRAIGHT_UP_TO = 0.03928;

    /** The slope of the sRGB curve's straight part. */
    private const float SLOPE = 12.92;

    /** The offset of the sRGB curve's power part. */
    private const float OFFSET = 0.055;

    /** The exponent of the sRGB curve's power part. */
    private const float GAMMA = 2.4;

    /** The flare WCAG adds to both luminances before dividing. */
    private const float FLARE = 0.05;

    /** The ratio between two colours, the lighter over the darker. */
    public static function between(string $hex, string $other): float
    {
        $one = self::luminance($hex);
        $two = self::luminance($other);

        return (max($one, $two) + self::FLARE) / (min($one, $two) + self::FLARE);
    }

    /** The WCAG 2 relative luminance of a `#RRGGBB` colour. */
    private static function luminance(string $hex): float
    {
        $colour = (int) hexdec(ltrim($hex, '#'));
        $luminance = 0.0;

        foreach (self::WEIGHTS as $shift => $weight) {
            $luminance += $weight * self::linear(($colour >> $shift) & self::CHANNEL);
        }

        return $luminance;
    }

    /** One channel, linearised. */
    private static function linear(int $channel): float
    {
        $value = $channel / self::CHANNEL;

        return $value <= self::STRAIGHT_UP_TO ? $value / self::SLOPE : (($value + self::OFFSET) / (1 + self::OFFSET)) ** self::GAMMA;
    }
}
