<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Presenters;

use Modules\Design\View\Tone;
use Modules\Kernel\Api\HowAScoreStands;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\TheScoreExplained;
use Modules\Operator\Internal\ViewModels\AFormatScoredAsShown;
use Modules\Operator\Internal\ViewModels\ALineToSay;
use Modules\Operator\Internal\ViewModels\HowTheReadingWent;
use Modules\Operator\Internal\ViewModels\TheScoreAsShown;

/**
 * Turns a release's explained score into what the quality sync's detail draws beneath it.
 */
final readonly class HowTheScoreReads
{
    /** This device no longer holds a session for that stack. */
    public function signedOut(): TheScoreAsShown
    {
        return $this->without(HowTheReadingWent::theSessionEnded());
    }

    /** It did not answer, and this is what the operator met. */
    public function met(Obstacle $why): TheScoreAsShown
    {
        return $this->without(HowTheReadingWent::somethingStopped($why));
    }

    /** The stack explained the release's score. */
    public function this(TheScoreExplained $explained): TheScoreAsShown
    {
        $formats = [];

        foreach ($explained->formats() as $format) {
            $formats[] = new AFormatScoredAsShown($format->format(), $format->score());
        }

        $scorer = $explained->scorer()->either(
            profiled: static fn(string $curator, string $profile, int $minimum, int $cutoff): ALineToSay => new ALineToSay('automations.explain.scored_by', ['curator' => $curator, 'profile' => $profile, 'minimum' => (string) $minimum, 'cutoff' => (string) $cutoff]),
            unprofiled: static fn(string $curator): ALineToSay => new ALineToSay('automations.explain.asked_of', ['curator' => $curator]),
            noCurator: static fn(): ALineToSay => new ALineToSay('automations.explain.no_curator', []),
        );

        return new TheScoreAsShown(
            went: HowTheReadingWent::itCameBack(),
            release: $explained->release(),
            scorer: $scorer,
            formats: $formats,
            matched: $explained->stands()->wasMatched(),
            scored: $explained->stands()->wasScored(),
            total: $explained->total(),
            standingSaid: $explained->stands()->saidOnTheScreen(),
            tone: $this->tone($explained->stands())->value,
            why: $explained->why(),
        );
    }

    private function tone(HowAScoreStands $stands): Tone
    {
        return match ($stands) {
            HowAScoreStands::Taken, HowAScoreStands::AtCutoff => Tone::Fine,
            HowAScoreStands::BelowMinimum, HowAScoreStands::Unprofiled => Tone::Attention,
            HowAScoreStands::Unknown => Tone::Unknown,
        };
    }

    private function without(HowTheReadingWent $went): TheScoreAsShown
    {
        return new TheScoreAsShown($went, '', new ALineToSay('', []), [], matched: false, scored: false, total: 0, standingSaid: '', tone: Tone::Unknown->value, why: '');
    }
}
