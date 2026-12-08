<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * What came of letting a device in: whether it may play, or the reason the core did not say.
 */
final readonly class HowLettingADeviceInWent
{
    private function __construct(private WhetherTheDeviceMayPlay|Obstacle $answer) {}

    /** The core answered. */
    public static function answered(WhetherTheDeviceMayPlay $answer): self
    {
        return new self($answer);
    }

    /** It did not, and this is why. */
    public static function refused(Obstacle $why): self
    {
        return new self($why);
    }

    /**
     * Say what happens in both cases, and get back what you built.
     *
     * @template TAnswered of object
     * @template TRefused of object
     *
     * @param  Closure(WhetherTheDeviceMayPlay): TAnswered  $answered
     * @param  Closure(Obstacle): TRefused  $refused
     * @return TAnswered|TRefused
     */
    public function either(Closure $answered, Closure $refused): object
    {
        return $this->answer instanceof WhetherTheDeviceMayPlay ? $answered($this->answer) : $refused($this->answer);
    }
}
