<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * An automation's one answer to whether it works: what the proof says, what it ran against, when, and why it is not working.
 */
final readonly class ItsProof
{
    private function __construct(
        private WhatTheProofSays $says,
        private string $against,
        private WhenItSays $checked,
        private string $why,
    ) {}

    /** The proof as the stack gave it; `why` is empty where it gave none. */
    public static function of(WhatTheProofSays $says, string $against, WhenItSays $checked, string $why): self
    {
        return new self($says, trim($against), $checked, trim($why));
    }

    public function says(): WhatTheProofSays
    {
        return $this->says;
    }

    public function against(): string
    {
        return $this->against;
    }

    public function checked(): WhenItSays
    {
        return $this->checked;
    }

    public function why(): string
    {
        return $this->why;
    }
}
