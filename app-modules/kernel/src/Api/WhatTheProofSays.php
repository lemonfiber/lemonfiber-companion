<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Whether an automation's proof held against real data, by the wire's word.
 */
enum WhatTheProofSays: string
{
    /** The proof held against real data. */
    case Working = 'working';

    /** The proof has not held, or has not run. */
    case Unproven = 'unproven';

    /** The stack could not tell. */
    case Unknown = 'unknown';

    /** The key for this answer, on the automations screen. */
    public function saidOnTheScreen(): string
    {
        return sprintf('automations.proof.%s', $this->value);
    }
}
