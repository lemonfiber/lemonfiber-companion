<?php

declare(strict_types=1);

namespace Modules\Design\Api;

/**
 * The smallest target a finger can hit, as each platform states it.
 */
final readonly class TheSmallestTarget
{
    /** iOS's minimum, in points across and down. */
    public const int ON_IOS = 44;

    /** Android's minimum, in density-independent pixels across and down. */
    public const int ON_ANDROID = 48;

    /** The larger of the two, which a target drawn alike on both platforms clears. */
    public const int POINTS = self::ON_ANDROID;
}
