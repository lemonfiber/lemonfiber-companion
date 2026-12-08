<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * A member letting another device of theirs play, as the action the core is asked by.
 */
enum WatchingOnAnotherDevice: string implements AnAction
{
    case LetADeviceIn = 'let_a_device_in';

    public function asked(): string
    {
        return match ($this) {
            self::LetADeviceIn => 'device-approve',
        };
    }
}
