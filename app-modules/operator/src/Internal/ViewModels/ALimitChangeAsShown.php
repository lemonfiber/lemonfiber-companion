<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One score limit a sync would change, as drawn.
 */
final readonly class ALimitChangeAsShown
{
    public function __construct(public string $profile, public string $limitSaid, public int $from, public int $to) {}
}
