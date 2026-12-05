<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Presenters;

use Modules\Design\View\Tone;
use Modules\Kernel\Api\ACuratorsSync;
use Modules\Kernel\Api\HowTheSyncWent;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\TheNamesASyncWrites;
use Modules\Kernel\Api\TheQualityChosen;
use Modules\Kernel\Api\WhereASyncStands;
use Modules\Operator\Internal\ViewModels\ACuratorsSyncAsShown;
use Modules\Operator\Internal\ViewModels\ALimitChangeAsShown;
use Modules\Operator\Internal\ViewModels\AScoreChangeAsShown;
use Modules\Operator\Internal\ViewModels\HowTheReadingWent;
use Modules\Operator\Internal\ViewModels\TheSyncAsShown;
use Modules\Operator\Internal\ViewModels\WhatApplyingDidAsShown;

/**
 * Turns each curator's quality sync into what the quality sync's detail draws.
 */
final readonly class HowTheSyncReads
{
    /** This device no longer holds a session for that stack. */
    public function signedOut(): TheSyncAsShown
    {
        return new TheSyncAsShown(HowTheReadingWent::theSessionEnded(), [], previewed: false, wouldWrite: false);
    }

    /** It did not answer, and this is what the operator met. */
    public function met(Obstacle $why): TheSyncAsShown
    {
        return new TheSyncAsShown(HowTheReadingWent::somethingStopped($why), [], previewed: false, wouldWrite: false);
    }

    /** The stack said where each curator's sync stands, previewed where it was a rehearsal. */
    public function these(TheQualityChosen $quality, Instant $now): TheSyncAsShown
    {
        $shown = [];

        foreach ($quality->syncs() as $sync) {
            $shown[] = $this->curator($sync, $now);
        }

        return new TheSyncAsShown(HowTheReadingWent::itCameBack(), $shown, $quality->wasRehearsed(), $quality->syncs()->wouldWrite());
    }

    private function curator(ACuratorsSync $sync, Instant $now): ACuratorsSyncAsShown
    {
        $scores = [];

        foreach ($sync->diff()->scores() as $score) {
            $scores[] = $score->from(
                was: static fn(int $from): AScoreChangeAsShown => new AScoreChangeAsShown($score->profile(), $score->format(), $from, $score->to()),
                unscored: static fn(): AScoreChangeAsShown => new AScoreChangeAsShown($score->profile(), $score->format(), null, $score->to()),
            );
        }

        $limits = [];

        foreach ($sync->diff()->limits() as $limit) {
            $limits[] = new ALimitChangeAsShown($limit->profile(), $limit->limit()->saidOnTheScreen(), $limit->from(), $limit->to());
        }

        return new ACuratorsSyncAsShown(
            curator: $sync->curator(),
            mediaType: $sync->mediaType(),
            stateSaid: $sync->stands()->saidOnTheScreen(),
            tone: $this->tone($sync->stands())->value,
            formatsCreated: $this->names($sync->diff()->formatsCreated()),
            formatsRemoved: $this->names($sync->diff()->formatsRemoved()),
            profilesCreated: $this->names($sync->diff()->profilesCreated()),
            scores: $scores,
            limits: $limits,
            differences: $this->names($sync->differences()),
            proof: HowTheAutomationsRead::proof($sync->proof(), $now),
            applied: $sync->applied()->either(
                applied: static fn(HowTheSyncWent $went, string $said): WhatApplyingDidAsShown => new WhatApplyingDidAsShown($went->saidOnTheScreen(), $said),
                nothing: static fn(): WhatApplyingDidAsShown => WhatApplyingDidAsShown::nothing(),
            ),
        );
    }

    /** @return list<string> */
    private function names(TheNamesASyncWrites $names): array
    {
        $shown = [];

        foreach ($names as $name) {
            $shown[] = $name;
        }

        return $shown;
    }

    private function tone(WhereASyncStands $stands): Tone
    {
        return match ($stands) {
            WhereASyncStands::InSync => Tone::Fine,
            WhereASyncStands::Drift, WhereASyncStands::Previewed, WhereASyncStands::Waiting => Tone::Attention,
            WhereASyncStands::Failed, WhereASyncStands::Conflict => Tone::Trouble,
            WhereASyncStands::Unreached, WhereASyncStands::SourceUnavailable => Tone::Unknown,
            WhereASyncStands::Unconfigured => Tone::Quiet,
        };
    }
}
