<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Where one subtitle provider stands, by the wire's word.
 */
enum HowAProviderStands: string
{
    /** It answers. */
    case Working = 'working';

    /** It is not in use. */
    case Off = 'off';

    /** It answers again only after a time it gave. */
    case RateLimited = 'rate-limited';

    /** It could not be reached. */
    case Unavailable = 'unavailable';

    /** It refused the finder. */
    case Refused = 'refused';

    /** The key for this state, on the subtitle finder's screen. */
    public function saidOnTheScreen(): string
    {
        return sprintf('subtitles.provider.%s', $this->value);
    }
}
