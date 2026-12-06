<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * What an automation the stack runs beside its services does, by the wire's word.
 */
enum WhatAnAutomationRuns: string
{
    /** Seeding what is already here on other trackers. */
    case CrossSeed = 'cross-seed';

    /** Grabbing from announce channels. */
    case Announce = 'announce';

    /** Holding each curator's quality profiles to the household's preset. */
    case QualitySync = 'quality-sync';

    /** Finding what the library could give back. */
    case Cleanup = 'cleanup';

    /** Keeping what was played. */
    case PlaybackStats = 'playback-stats';

    /** Collecting the stack's metrics. */
    case Metrics = 'metrics';

    /** The key for this kind, on the automations screen. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.kind.%s', $this->value);
    }
}
