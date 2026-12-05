<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Where one curator's quality sync stands, by the wire's word.
 */
enum WhereASyncStands: string
{
    case Unconfigured = 'unconfigured';
    case InSync = 'in-sync';
    case Drift = 'drift';
    case Previewed = 'previewed';
    case Waiting = 'waiting';
    case Failed = 'failed';
    case Unreached = 'unreached';
    case Conflict = 'conflict';
    case SourceUnavailable = 'source-unavailable';

    /** The key for this state, on the quality sync's detail. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.sync.state.%s', $this->value);
    }
}
