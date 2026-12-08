<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Whether the core let a device play on the member's account.
 */
enum WhetherTheDeviceMayPlay: string
{
    /** The device may play now. */
    case MayPlay = 'may_play';

    /** The core answered and the device may not play. */
    case MayNot = 'may_not';

    /** Read off the wire's boolean, which is the only place one is taken. */
    public static function said(bool $approved): self
    {
        return $approved ? self::MayPlay : self::MayNot;
    }
}
