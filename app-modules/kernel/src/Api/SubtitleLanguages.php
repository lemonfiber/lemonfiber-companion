<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Languages a subtitle finder names, each as an ISO 639-1 code, in the stack's order: the ones wanted, most wanted first, or the ones an item misses.
 *
 * @implements IteratorAggregate<int, string>
 */
final readonly class SubtitleLanguages implements IteratorAggregate
{
    /** @param list<string> $each */
    private function __construct(private array $each) {}

    public static function these(string ...$each): self
    {
        return new self(array_values($each));
    }

    public function isEmpty(): bool
    {
        return $this->each === [];
    }

    /** @return Traversable<int, string> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
