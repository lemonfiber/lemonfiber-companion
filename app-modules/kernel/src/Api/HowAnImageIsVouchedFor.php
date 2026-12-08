<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * What the stack established of one image a plugin pins, by the word it writes it in.
 */
enum HowAnImageIsVouchedFor: string
{
    /** A signature verified against a key named for it. */
    case Signed = 'signed';

    /** Nothing was established: no signature offered, no registry reached, or no key named. */
    case Unproven = 'unproven';

    /** A signature was offered and verified against none of the keys named. */
    case Refused = 'refused';
}
