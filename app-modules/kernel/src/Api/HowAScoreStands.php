<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * How a release's total stands against the profile that scores it, by the wire's word.
 */
enum HowAScoreStands: string
{
    case BelowMinimum = 'below-minimum';
    case Taken = 'taken';
    case AtCutoff = 'at-cutoff';
    case Unprofiled = 'unprofiled';
    case Unknown = 'unknown';

    /** The key for this standing, where a release's score is explained. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.explain.standing.%s', $this->value);
    }

    /** Whether the total was scored by a profile at all. */
    public function wasScored(): bool
    {
        return match ($this) {
            self::BelowMinimum, self::Taken, self::AtCutoff => true,
            self::Unprofiled, self::Unknown => false,
        };
    }

    /** Whether the curator was asked what the release matches, so its formats are known. */
    public function wasMatched(): bool
    {
        return $this !== self::Unknown;
    }
}
