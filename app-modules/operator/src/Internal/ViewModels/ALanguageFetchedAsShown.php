<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One language a fetch looked for: the subtitle placed, with its file and provider, or why none was found.
 */
final readonly class ALanguageFetchedAsShown
{
    public function __construct(public string $language, public bool $placed, public string $file, public string $provider, public string $why) {}
}
