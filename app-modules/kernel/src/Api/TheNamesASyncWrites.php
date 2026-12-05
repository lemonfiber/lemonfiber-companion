<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Names a quality sync carries in a list, in the stack's order: formats or profiles it creates or removes, or how a curator differs.
 *
 * @implements IteratorAggregate<int, string>
 */
final readonly class TheNamesASyncWrites implements IteratorAggregate
{
    /** @param list<string> $names */
    private function __construct(private array $names) {}

    public static function these(string ...$names): self
    {
        return new self(array_values($names));
    }

    public function isEmpty(): bool
    {
        return $this->names === [];
    }

    /** @return Traversable<int, string> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->names);
    }
}
