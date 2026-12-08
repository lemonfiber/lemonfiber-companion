<?php

declare(strict_types=1);

namespace Modules\Household\Internal\ViewModels;

use Modules\Kernel\Api\WhetherTheDeviceMayPlay;

/**
 * What letting another device in came to, as a member is told it.
 *
 * Whether the device may play where the core answered, and what stood in the
 * way where something did.
 */
final readonly class WhatLettingADeviceInShows
{
    private const string MAY_PLAY = 'household.another_device.may_play';

    private const string MAY_NOT = 'household.another_device.may_not';

    private function __construct(
        public ?string $said,
        public ?WhatStoppedAMember $stopped,
    ) {}

    /** The core said whether the device may play. */
    public static function answered(WhetherTheDeviceMayPlay $may): self
    {
        return new self($may === WhetherTheDeviceMayPlay::MayPlay ? self::MAY_PLAY : self::MAY_NOT, null);
    }

    /** Something stood in the way. */
    public static function stoppedBy(WhatStoppedAMember $stopped): self
    {
        return new self(null, $stopped);
    }
}
