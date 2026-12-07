<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * The language a member chose to read a title's subtitles in, or none.
 *
 * Kept under its word: `none`, or the language's ISO 639-1 code, which is
 * also the tag a player matches a track by.
 */
final readonly class ReadIn
{
    private const string NOTHING = 'none';

    private function __construct(private string $word) {}

    /** No subtitles. */
    public static function nothing(): self
    {
        return new self(self::NOTHING);
    }

    /** The choice this word keeps, or null where it is neither the word for none nor an ISO 639-1 code. */
    public static function tryFrom(string $word): ?self
    {
        return $word === self::NOTHING || LanguageNames::of($word) !== null ? new self($word) : null;
    }

    /** The language named this in English, or null where no language is. */
    public static function named(string $name): ?self
    {
        $code = LanguageNames::codeOf($name);

        return $code === null ? null : new self($code);
    }

    /** The word it is kept under, and for a language the tag a player matches a track by. */
    public function word(): string
    {
        return $this->word;
    }

    /** The language's English name, or null for no subtitles. */
    public function name(): ?string
    {
        return LanguageNames::of($this->word);
    }

    public function isNothing(): bool
    {
        return $this->word === self::NOTHING;
    }

    public function is(self $other): bool
    {
        return $this->word === $other->word;
    }
}
