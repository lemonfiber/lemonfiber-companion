<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What the subtitle finder's screen draws: how the reading went, where the finder stands, the languages wanted, each provider, each item missing a language, the wiring's proof, and what a fetch came to.
 */
final readonly class TheSubtitlesAsShown
{
    /**
     * @param list<string>              $languages
     * @param list<AProviderAsShown>    $providers
     * @param list<AMissingItemAsShown> $missing
     * @param list<AFetchAsShown>       $fetched
     */
    public function __construct(
        public HowTheReadingWent $went,
        public string $stateSaid,
        public string $tone,
        public string $finder,
        public array $languages,
        public array $providers,
        public array $missing,
        public ?ItsProofAsShown $proof,
        public array $fetched,
    ) {}
}
