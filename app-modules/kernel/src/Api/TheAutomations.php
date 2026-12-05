<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * Every automation the stack runs, in the order it listed them.
 *
 * @implements IteratorAggregate<int, AnAutomation>
 */
final readonly class TheAutomations implements IteratorAggregate
{
    /** @param list<AnAutomation> $automations */
    private function __construct(private array $automations) {}

    public static function these(AnAutomation ...$automations): self
    {
        return new self(array_values($automations));
    }

    /** @return Traversable<int, AnAutomation> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->automations);
    }
}
