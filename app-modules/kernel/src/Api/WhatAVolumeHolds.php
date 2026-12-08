<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function sprintf;

/**
 * Which volume a reading is about.
 *
 * Each is reported whether or not they are one drive, because any of them
 * filling stops the stack, and in different ways.
 */
enum WhatAVolumeHolds: string
{
    /** Where the media and the downloads live. */
    case Data = 'data';

    /** Where the services keep their own configuration and databases. */
    case Services = 'services';

    /** Where the container engine keeps the images it pulls. */
    case Images = 'images';

    /** The catalogue key for this, as an operator reads it. */
    public function saidOnTheScreen(): string
    {
        return sprintf('stacks.room.holds.%s', $this->value);
    }
}
