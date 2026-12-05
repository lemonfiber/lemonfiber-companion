<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One curator's quality sync as drawn: where it stands, everything it would write, how it differs, its proof and what applying did.
 */
final readonly class ACuratorsSyncAsShown
{
    /**
     * @param list<AChangeAsShown> $changes
     * @param list<string>               $differences
     */
    public function __construct(
        public string $curator,
        public string $mediaType,
        public string $stateSaid,
        public string $tone,
        public array $changes,
        public array $differences,
        public ItsProofAsShown $proof,
        public WhatApplyingDidAsShown $applied,
    ) {}
}
