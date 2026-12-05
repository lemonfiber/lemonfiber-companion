<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every score limit a sync would change, in the stack's order.
 *
 * @implements IteratorAggregate<int, ALimitChange>
 */
final readonly class TheLimitChanges implements IteratorAggregate
{
    /** @param list<ALimitChange> $changes */
    private function __construct(private array $changes) {}

    public static function these(ALimitChange ...$changes): self
    {
        return new self(array_values($changes));
    }

    public function isEmpty(): bool
    {
        return $this->changes === [];
    }

    /** @return Traversable<int, ALimitChange> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->changes);
    }
}
