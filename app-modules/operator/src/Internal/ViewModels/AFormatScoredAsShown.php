<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One custom format a release matches, with what the profile gives it.
 */
final readonly class AFormatScoredAsShown
{
    public function __construct(public string $format, public int $score) {}
}
