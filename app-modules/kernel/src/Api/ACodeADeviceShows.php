<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * The code another device's own app shows, as a member typed it.
 */
final readonly class ACodeADeviceShows
{
    private function __construct(private string $code) {}

    /** The code as typed, without the space around it. */
    public static function typed(string $code): self
    {
        return new self(trim($code));
    }

    /** Whether nothing was typed. */
    public function saysNothing(): bool
    {
        return $this->code === '';
    }

    /** The code, as the core is sent it. */
    public function sent(): string
    {
        return $this->code;
    }
}
