<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One curator's quality sync for one kind of media: where it stands, what it would write, how it differs, its proof and what applying did.
 */
final readonly class ACuratorsSync
{
    private function __construct(
        private string $curator,
        private string $mediaType,
        private WhereASyncStands $stands,
        private WhatASyncWouldChange $diff,
        private TheNamesASyncWrites $differences,
        private ItsProof $proof,
        private WhatTheSyncWrote $applied,
    ) {}

    public static function of(string $curator, string $mediaType, WhereASyncStands $stands, WhatASyncWouldChange $diff, TheNamesASyncWrites $differences, ItsProof $proof, WhatTheSyncWrote $applied): self
    {
        return new self($curator, $mediaType, $stands, $diff, $differences, $proof, $applied);
    }

    public function curator(): string
    {
        return $this->curator;
    }

    public function mediaType(): string
    {
        return $this->mediaType;
    }

    public function stands(): WhereASyncStands
    {
        return $this->stands;
    }

    public function diff(): WhatASyncWouldChange
    {
        return $this->diff;
    }

    public function differences(): TheNamesASyncWrites
    {
        return $this->differences;
    }

    public function proof(): ItsProof
    {
        return $this->proof;
    }

    public function applied(): WhatTheSyncWrote
    {
        return $this->applied;
    }
}
