<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * What a release's explained score draws: how the asking went, who scored it, each format it matches, and how its total stands.
 */
final readonly class TheScoreAsShown
{
    /**
     * @param ALineToSay                 $scorer  who scored it
     * @param list<AFormatScoredAsShown> $formats each format it matches
     * @param bool                       $matched whether the curator said what it matches, so its formats are drawn
     * @param bool                       $scored  whether a profile scored it, so its total and each score are drawn
     */
    public function __construct(
        public HowTheReadingWent $went,
        public string $release,
        public ALineToSay $scorer,
        public array $formats,
        public bool $matched,
        public bool $scored,
        public int $total,
        public string $standingSaid,
        public string $tone,
        public string $why,
    ) {}
}
