<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Each subtitle a fetch placed and each language it did not find, in the stack's order.
 *
 * @implements IteratorAggregate<int, ALanguageFetched>
 */
final readonly class WhatAFetchFound implements IteratorAggregate
{
    /** @param list<ALanguageFetched> $each */
    private function __construct(private array $each) {}

    public static function these(ALanguageFetched ...$each): self
    {
        return new self(array_values($each));
    }

    public function isEmpty(): bool
    {
        return $this->each === [];
    }

    /** @return Traversable<int, ALanguageFetched> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
