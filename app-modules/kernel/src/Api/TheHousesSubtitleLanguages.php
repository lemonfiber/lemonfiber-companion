<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * The languages a house offers subtitles in, most wanted first, each a language a member may choose to read in.
 *
 * @implements IteratorAggregate<int, Language>
 */
final readonly class TheHousesSubtitleLanguages implements IteratorAggregate
{
    /** @param list<Language> $each */
    private function __construct(private array $each) {}

    /** The languages the house named, in its order; a name no language has is left out. */
    public static function named(string ...$names): self
    {
        $each = [];

        foreach ($names as $name) {
            foreach (Language::cases() as $language) {
                if ($language->englishName() === $name) {
                    $each[] = $language;
                }
            }
        }

        return new self($each);
    }

    /** @return Traversable<int, Language> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->each);
    }
}
