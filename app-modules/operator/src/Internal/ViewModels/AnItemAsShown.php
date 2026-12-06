<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One item the subtitle finder tracks, as the stack names it, with the key a fetch for it is asked by.
 */
final readonly class AnItemAsShown
{
    public function __construct(public string $key, public string $said, public string $filedAs, public int $id, public int $season, public int $episode) {}
}
