<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * What one item's fetch came to, by the wire's word.
 */
enum HowAFetchWent: string
{
    /** The finder answered: what it placed and what it did not find. */
    case Fetched = 'fetched';

    /** It was a rehearsal, and nothing was fetched. */
    case Rehearsed = 'rehearsed';

    /** The finder did not answer. */
    case Unanswered = 'unanswered';

    /** The key for this outcome, on the subtitle finder's screen. */
    public function saidOnTheScreen(): string
    {
        return sprintf('subtitles.fetch.%s', $this->value);
    }
}
