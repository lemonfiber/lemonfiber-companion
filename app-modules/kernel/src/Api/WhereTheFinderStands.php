<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Where a subtitle finder stands, by the wire's word.
 */
enum WhereTheFinderStands: string
{
    /** No provider is in use, or a curator is not watched. */
    case Unconfigured = 'unconfigured';

    /** The language profile is unset. */
    case NoProfile = 'no-profile';

    /** No test fetch has placed a subtitle in a wanted language. */
    case Unproven = 'unproven';

    /** The test fetch placed one. */
    case Ready = 'ready';

    /** A fetch is running. */
    case Fetching = 'fetching';

    /** No item misses a wanted language. */
    case Complete = 'complete';

    /** A provider in use is refused, rate-limited or unavailable. */
    case Degraded = 'degraded';

    /** The key for this state, on the subtitle finder's screen. */
    public function saidOnTheScreen(): string
    {
        return sprintf('subtitles.state.%s', $this->value);
    }
}
