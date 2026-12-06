<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

use function trim;

/**
 * What applying a sync did to one curator, with the path it kept a hand edit at or the reason it was refused.
 */
final readonly class WhatTheSyncWrote
{
    private function __construct(private ?HowTheSyncWent $went, private string $said) {}

    public static function nothing(): self
    {
        return new self(null, '');
    }

    /** Written, rehearsed or unchanged, which carry nothing further. */
    public static function plainly(HowTheSyncWent $went): self
    {
        return new self($went, '');
    }

    public static function kept(string $path): self
    {
        return new self(HowTheSyncWent::Kept, trim($path));
    }

    public static function refused(string $why): self
    {
        return new self(HowTheSyncWent::Refused, trim($why));
    }

    /**
     * What applying did, with the path kept at or the reason refused, or that no sync was applied to this curator.
     *
     * @template TApplied of object
     * @template TNothing of object
     *
     * @param Closure(HowTheSyncWent, string): TApplied $applied
     * @param Closure(): TNothing                      $nothing
     *
     * @return TApplied|TNothing
     */
    public function either(Closure $applied, Closure $nothing): object
    {
        return $this->went instanceof HowTheSyncWent ? $applied($this->went, $this->said) : $nothing();
    }
}
