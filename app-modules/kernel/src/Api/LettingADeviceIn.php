<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * A member letting a device of theirs play on their own account, by the code that device's own app shows.
 *
 * The core approves the code for the member the session belongs to and
 * answers only whether the device may play now; no token or session reaches
 * the phone.
 */
interface LettingADeviceIn
{
    /** Let the device showing this code play on the account the session belongs to. */
    public function letIn(Stack $stack, Session $session, ACodeADeviceShows $code): HowLettingADeviceInWent;
}
