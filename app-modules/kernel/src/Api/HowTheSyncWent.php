<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * What a sync did to one curator, by the wire's word.
 */
enum HowTheSyncWent: string
{
    case Written = 'written';
    case Rehearsed = 'rehearsed';
    case Unchanged = 'unchanged';
    case Kept = 'kept';
    case Refused = 'refused';

    /** The key for this outcome, on the quality sync's detail. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.sync.applied.%s', $this->value);
    }
}
