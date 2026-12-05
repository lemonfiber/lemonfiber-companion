<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One thing a curator's quality sync writes, as a line of the detail: a format or profile created, a format removed, or a score or limit changed.
 */
final readonly class AChangeAsShown
{
    /** @param array<string, string> $with */
    public function __construct(public string $said, public array $with, public string $limitSaid) {}
}
