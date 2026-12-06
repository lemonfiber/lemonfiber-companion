<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What applying a sync did to one curator, as drawn: the key for the outcome and the path or reason it carries; empty where nothing was applied.
 */
final readonly class WhatApplyingDidAsShown
{
    public function __construct(public string $said, public string $detail) {}

    public static function nothing(): self
    {
        return new self('', '');
    }
}
