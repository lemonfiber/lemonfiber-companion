<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function array_values;

use ArrayIterator;

use function count;

use Countable;
use IteratorAggregate;
use Traversable;

/**
 * Every key the operator names as signing a plugin's images, in the order named.
 *
 * None is an answer: an image no key is named for is installed as unproven.
 *
 * @implements IteratorAggregate<int, ASigner>
 */
final readonly class TheSigners implements Countable, IteratorAggregate
{
    /** @param list<ASigner> $signers */
    private function __construct(private array $signers) {}

    /** These, in the order named; reindexed for a named spread's keys. */
    public static function of(ASigner ...$signers): self
    {
        return new self(array_values($signers));
    }

    /** The same, with this one named last. */
    public function naming(ASigner $signer): self
    {
        return new self([...$this->signers, $signer]);
    }

    /** The same, without that one; one never named changes nothing. */
    public function without(ASigner $gone): self
    {
        $left = [];

        foreach ($this->signers as $signer) {
            if (! $signer->is($gone)) {
                $left[] = $signer;
            }
        }

        return new self($left);
    }

    /** @return Traversable<int, ASigner> */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->signers);
    }

    public function count(): int
    {
        return count($this->signers);
    }
}
