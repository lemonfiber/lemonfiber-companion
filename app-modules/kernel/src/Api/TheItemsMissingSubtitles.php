<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every item the subtitle finder tracks that lacks a wanted language, in the stack's order.
 *
 * @implements IteratorAggregate<int, AnItemMissingSubtitles>
 */
final readonly class TheItemsMissingSubtitles implements IteratorAggregate
{
    /** @param list<AnItemMissingSubtitles> $each */
    private function __construct(private array $each) {}

    public static function these(AnItemMissingSubtitles ...$each): self
    {
        return new self(array_values($each));
    }

    public function isEmpty(): bool
    {
        return $this->each === [];
    }

    /** @return Traversable<int, AnItemMissingSubtitles> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
