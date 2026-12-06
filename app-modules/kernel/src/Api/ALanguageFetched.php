<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One language a fetch looked for: the subtitle it placed, with its file and provider, or that it found none, with why.
 */
final readonly class ALanguageFetched
{
    private function __construct(
        private string $language,
        private bool $placed,
        private string $file,
        private string $provider,
        private string $why,
    ) {}

    public static function placed(string $file, string $language, string $provider): self
    {
        return new self($language, placed: true, file: $file, provider: $provider, why: '');
    }

    public static function unfound(string $language, string $why): self
    {
        return new self($language, placed: false, file: '', provider: '', why: $why);
    }

    public function language(): string
    {
        return $this->language;
    }

    public function wasPlaced(): bool
    {
        return $this->placed;
    }

    /** The file it placed; empty where none was. */
    public function file(): string
    {
        return $this->file;
    }

    /** The provider it came from; empty where none was placed. */
    public function provider(): string
    {
        return $this->provider;
    }

    /** Why none was found; empty where one was placed. */
    public function why(): string
    {
        return $this->why;
    }
}
