<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * What each fetch asked for came to, in the stack's order; none where none was asked.
 *
 * @implements IteratorAggregate<int, AFetch>
 */
final readonly class TheFetches implements IteratorAggregate
{
    /** @param list<AFetch> $each */
    private function __construct(private array $each) {}

    public static function these(AFetch ...$each): self
    {
        return new self(array_values($each));
    }

    public function isEmpty(): bool
    {
        return $this->each === [];
    }

    /** @return Traversable<int, AFetch> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
