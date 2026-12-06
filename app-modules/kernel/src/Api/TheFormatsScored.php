<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every custom format a release matches, in the stack's order.
 *
 * @implements IteratorAggregate<int, AFormatScored>
 */
final readonly class TheFormatsScored implements IteratorAggregate
{
    /** @param list<AFormatScored> $formats */
    private function __construct(private array $formats) {}

    public static function these(AFormatScored ...$formats): self
    {
        return new self(array_values($formats));
    }

    /** @return Traversable<int, AFormatScored> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->formats);
    }
}
