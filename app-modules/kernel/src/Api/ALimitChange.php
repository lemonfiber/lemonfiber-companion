<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One score limit of one profile, as a sync would change it.
 */
final readonly class ALimitChange
{
    private function __construct(private string $profile, private WhichLimit $limit, private int $from, private int $to) {}

    public static function of(string $profile, WhichLimit $limit, int $from, int $to): self
    {
        return new self($profile, $limit, $from, $to);
    }

    public function profile(): string
    {
        return $this->profile;
    }

    public function limit(): WhichLimit
    {
        return $this->limit;
    }

    public function from(): int
    {
        return $this->from;
    }

    public function to(): int
    {
        return $this->to;
    }
}
