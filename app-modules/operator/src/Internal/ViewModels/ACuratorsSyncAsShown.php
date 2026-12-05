<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One curator's quality sync as drawn: where it stands, everything it would write, how it differs, its proof and what applying did.
 */
final readonly class ACuratorsSyncAsShown
{
    /**
     * @param list<string>               $formatsCreated
     * @param list<string>               $formatsRemoved
     * @param list<string>               $profilesCreated
     * @param list<AScoreChangeAsShown>  $scores
     * @param list<ALimitChangeAsShown>  $limits
     * @param list<string>               $differences
     */
    public function __construct(
        public string $curator,
        public string $mediaType,
        public string $stateSaid,
        public string $tone,
        public array $formatsCreated,
        public array $formatsRemoved,
        public array $profilesCreated,
        public array $scores,
        public array $limits,
        public array $differences,
        public ItsProofAsShown $proof,
        public WhatApplyingDidAsShown $applied,
    ) {}
}
