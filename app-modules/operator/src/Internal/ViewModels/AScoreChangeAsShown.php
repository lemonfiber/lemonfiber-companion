<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One score a sync would change, as drawn; `from` is null where the profile gave the format none.
 */
final readonly class AScoreChangeAsShown
{
    public function __construct(public string $profile, public string $format, public ?int $from, public int $to) {}
}
