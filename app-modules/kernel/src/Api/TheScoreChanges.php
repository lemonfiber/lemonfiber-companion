<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every score a sync would change, in the stack's order.
 *
 * @implements IteratorAggregate<int, AScoreChange>
 */
final readonly class TheScoreChanges implements IteratorAggregate
{
    /** @param list<AScoreChange> $changes */
    private function __construct(private array $changes) {}

    public static function these(AScoreChange ...$changes): self
    {
        return new self(array_values($changes));
    }

    public function isEmpty(): bool
    {
        return $this->changes === [];
    }

    /** @return Traversable<int, AScoreChange> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->changes);
    }
}
