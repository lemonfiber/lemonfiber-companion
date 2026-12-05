<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One automation the stack runs: what it does, the service running it, and its proof.
 */
final readonly class AnAutomation
{
    private function __construct(private WhatAnAutomationRuns $runs, private string $name, private ItsProof $proof) {}

    public static function runs(WhatAnAutomationRuns $runs, string $name, ItsProof $proof): self
    {
        return new self($runs, $name, $proof);
    }

    public function kind(): WhatAnAutomationRuns
    {
        return $this->runs;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function proof(): ItsProof
    {
        return $this->proof;
    }
}
