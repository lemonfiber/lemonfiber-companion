<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * What the subtitle finder's screen asks a stack to do.
 */
enum FetchingSubtitles: string implements AnAction
{
    /** Fetch subtitles now, for every item missing a language or for one. */
    case Fetch = 'subtitles-fetch';

    /** Run the wiring proof. */
    case Prove = 'subtitles-prove';

    public function asked(): string
    {
        return $this->value;
    }
}
