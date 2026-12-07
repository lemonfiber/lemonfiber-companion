<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * The language a member chose to read a title's subtitles in, or none.
 *
 * Kept under its word: `none`, or the language's ISO 639-1 code, which is
 * also the tag a player matches a track by.
 */
final readonly class ReadIn
{
    private const string NOTHING = 'none';

    private function __construct(private ?Language $language) {}

    /** No subtitles. */
    public static function nothing(): self
    {
        return new self(null);
    }

    public static function in(Language $language): self
    {
        return new self($language);
    }

    /** The choice kept under this word; a word that is neither none nor an ISO 639-1 code is refused. */
    public static function kept(string $word): self
    {
        if ($word === self::NOTHING) {
            return self::nothing();
        }

        $language = Language::tryFrom($word);

        if (! $language instanceof Language) {
            throw ReadInSaysNothing::of($word);
        }

        return self::in($language);
    }

    /** The word it is kept under, and for a language the tag a player matches a track by. */
    public function word(): string
    {
        return $this->language instanceof Language ? $this->language->value : self::NOTHING;
    }

    public function isNothing(): bool
    {
        return ! $this->language instanceof Language;
    }

    public function is(self $other): bool
    {
        return $this->language === $other->language;
    }

    /**
     * @template T of object
     *
     * @param Closure(): T $nothing
     * @param Closure(Language): T $in
     *
     * @return T
     */
    public function either(Closure $nothing, Closure $in): object
    {
        return $this->language instanceof Language ? $in($this->language) : $nothing();
    }
}
