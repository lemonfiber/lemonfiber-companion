<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use Modules\Kernel\Api\AnOffer;
use Modules\Kernel\Api\PluginLines;

/**
 * An offer as a yes carries it on the wire, its name or nothing where the stack named none, and every approval given apart from it.
 */
final readonly class Quoted
{
    private function __construct(private ?string $word) {}

    public static function offer(AnOffer $offer): ?string
    {
        return $offer->either(
            named: static fn(string $named): self => new self($named),
            none: static fn(): self => new self(null),
        )->word;
    }

    /**
     * Every approval given apart from the offer, as the reading spells each.
     *
     * @return list<string>
     */
    public static function approvals(PluginLines $approved): array
    {
        $listed = [];

        foreach ($approved as $approval) {
            $listed[] = $approval;
        }

        return $listed;
    }
}
