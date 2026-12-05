<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_any;
use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every curator's quality sync, in the order the stack listed them; none where no sync is settled.
 *
 * @implements IteratorAggregate<int, ACuratorsSync>
 */
final readonly class TheQualitySyncs implements IteratorAggregate
{
    /** @param list<ACuratorsSync> $syncs */
    private function __construct(private array $syncs) {}

    public static function these(ACuratorsSync ...$syncs): self
    {
        return new self(array_values($syncs));
    }

    /** Whether applying would write anything to any curator. */
    public function wouldWrite(): bool
    {
        return array_any($this->syncs, fn(ACuratorsSync $sync): bool => ! $sync->diff()->isEmpty());
    }

    /** @return Traversable<int, ACuratorsSync> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->syncs);
    }
}
