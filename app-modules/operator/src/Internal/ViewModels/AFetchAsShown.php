<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What one item's fetch came to, as the subtitle finder's screen draws it.
 */
final readonly class AFetchAsShown
{
    /** @param list<ALanguageFetchedAsShown> $languages */
    public function __construct(public AnItemAsShown $item, public string $wentSaid, public string $tone, public string $why, public array $languages) {}
}
