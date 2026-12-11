<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_map;
use function array_values;

use ArrayIterator;

use function count;

use Countable;

use function explode;
use function implode;

use IteratorAggregate;
use Traversable;

/**
 * The words one screen draws that the glossary explains, named in the path
 * of the screen that lists them.
 *
 * A word is written on one line of its own in the path, since no word a
 * screen draws holds a line break.
 *
 * @implements IteratorAggregate<int, AWordInUse>
 */
final readonly class TheWordsOnAScreen implements Countable, IteratorAggregate, WhatAScreenIsAbout
{
    /** What sits between two words in the path. */
    private const string BETWEEN = "\n";

    /** @param list<AWordInUse> $words */
    private function __construct(private array $words) {}

    /** These words, as a screen draws them, in its order; none, or a blank one, is refused. */
    public static function named(string ...$words): self
    {
        if ($words === []) {
            throw WordsSayNothing::about('words');
        }

        return new self(array_map(AWordInUse::named(...), array_values($words)));
    }

    /** The words a path named, as {@see self::namedInAPath()} wrote them; a blank one is refused. */
    public static function fromThePath(string $named): self
    {
        return new self(array_map(AWordInUse::named(...), explode(self::BETWEEN, $named)));
    }

    public function namedInAPath(): string
    {
        return implode(self::BETWEEN, array_map(static fn(AWordInUse $word): string => $word->said(), $this->words));
    }

    /** @return Traversable<int, AWordInUse> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->words);
    }

    public function count(): int
    {
        return count($this->words);
    }
}
