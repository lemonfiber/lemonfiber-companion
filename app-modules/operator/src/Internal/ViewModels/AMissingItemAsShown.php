<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One item missing a wanted language, with the languages it misses.
 */
final readonly class AMissingItemAsShown
{
    /** @param list<string> $languages */
    public function __construct(public AnItemAsShown $item, public array $languages) {}
}
