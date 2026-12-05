<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every provider the subtitle finder offers, in the stack's order.
 *
 * @implements IteratorAggregate<int, ASubtitleProvider>
 */
final readonly class TheSubtitleProviders implements IteratorAggregate
{
    /** @param list<ASubtitleProvider> $each */
    private function __construct(private array $each) {}

    public static function these(ASubtitleProvider ...$each): self
    {
        return new self(array_values($each));
    }

    public function isEmpty(): bool
    {
        return $this->each === [];
    }

    /** @return Traversable<int, ASubtitleProvider> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
