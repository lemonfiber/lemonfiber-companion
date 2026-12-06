<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * The subtitle finder as the stack answers it: where it stands, the finder, the languages wanted, each provider, each item missing a language, the wiring's proof, and what a fetch came to.
 */
final readonly class TheSubtitleFinder
{
    private function __construct(
        private WhereTheFinderStands $stands,
        private string $finder,
        private SubtitleLanguages $languages,
        private TheSubtitleProviders $providers,
        private TheItemsMissingSubtitles $missing,
        private ItsProof $proof,
        private TheFetches $fetched,
        private bool $rehearsed,
    ) {}

    /** What the stack answered, with no fetch asked; `$finder` is empty where the stack names none. */
    public static function reported(
        WhereTheFinderStands $stands,
        string $finder,
        SubtitleLanguages $languages,
        TheSubtitleProviders $providers,
        TheItemsMissingSubtitles $missing,
        ItsProof $proof,
    ): self {
        return new self($stands, $finder, $languages, $providers, $missing, $proof, fetched: TheFetches::these(), rehearsed: false);
    }

    /** The same answer, with what each fetch it was asked came to and whether it was a rehearsal. */
    public function fetching(TheFetches $fetched, bool $rehearsed): self
    {
        return new self($this->stands, $this->finder, $this->languages, $this->providers, $this->missing, $this->proof, $fetched, $rehearsed);
    }

    public function stands(): WhereTheFinderStands
    {
        return $this->stands;
    }

    /** The finder, by the service id it runs under; empty where the stack has none. */
    public function finder(): string
    {
        return $this->finder;
    }

    /** The languages wanted, most wanted first; none where the profile is unset. */
    public function languages(): SubtitleLanguages
    {
        return $this->languages;
    }

    public function providers(): TheSubtitleProviders
    {
        return $this->providers;
    }

    public function missing(): TheItemsMissingSubtitles
    {
        return $this->missing;
    }

    public function proof(): ItsProof
    {
        return $this->proof;
    }

    public function fetched(): TheFetches
    {
        return $this->fetched;
    }

    public function wasRehearsed(): bool
    {
        return $this->rehearsed;
    }
}
