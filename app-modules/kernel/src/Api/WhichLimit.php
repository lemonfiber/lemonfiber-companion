<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Which score limit of a quality profile a sync changes, by the wire's word.
 */
enum WhichLimit: string
{
    case Minimum = 'minimum';
    case Cutoff = 'cutoff';

    /** The key for this limit, on the quality sync's detail. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.sync.limit.%s', $this->value);
    }
}
