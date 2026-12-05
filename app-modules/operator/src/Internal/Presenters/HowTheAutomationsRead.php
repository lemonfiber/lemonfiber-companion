<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Presenters;

use Modules\Design\View\Tone;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\ItsProof;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\WhatAnAutomationRuns;
use Modules\Kernel\Api\WhatTheProofSays;
use Modules\Operator\Internal\ViewModels\AnAutomationAsShown;
use Modules\Operator\Internal\ViewModels\HowTheReadingWent;
use Modules\Operator\Internal\ViewModels\ItsProofAsShown;
use Modules\Operator\Internal\ViewModels\TheAutomationsAsShown;

/**
 * Turns the automations the stack runs into what the automations screen draws.
 */
final readonly class HowTheAutomationsRead
{
    /** This device no longer holds a session for that stack. */
    public function signedOut(): TheAutomationsAsShown
    {
        return new TheAutomationsAsShown(HowTheReadingWent::theSessionEnded(), []);
    }

    /** It did not answer, and this is what the operator met. */
    public function met(Obstacle $why): TheAutomationsAsShown
    {
        return new TheAutomationsAsShown(HowTheReadingWent::somethingStopped($why), []);
    }

    /** The stack listed what it runs. */
    public function these(TheAutomations $automations, Instant $now): TheAutomationsAsShown
    {
        $shown = [];

        foreach ($automations as $automation) {
            $shown[] = new AnAutomationAsShown(
                $automation->kind()->saidOnTheScreen(),
                $automation->name(),
                self::proof($automation->proof(), $now),
                $automation->kind() === WhatAnAutomationRuns::QualitySync,
            );
        }

        return new TheAutomationsAsShown(HowTheReadingWent::itCameBack(), $shown);
    }

    /** One proof as drawn; a proof that never ran says nothing of when. */
    public static function proof(ItsProof $proof, Instant $now): ItsProofAsShown
    {
        $tone = match ($proof->says()) {
            WhatTheProofSays::Working => Tone::Fine,
            WhatTheProofSays::Unproven => Tone::Attention,
            WhatTheProofSays::Unknown => Tone::Unknown,
        };

        return new ItsProofAsShown(
            $proof->says()->saidOnTheScreen(),
            $tone->value,
            $proof->against(),
            $proof->checked()->either(
                at: static fn(Instant $then): AgoAsShown => AgoAsShown::since($then, $now),
                unsaid: static fn(): AgoAsShown => AgoAsShown::saysNothing(),
            ),
            $proof->why(),
        );
    }
}
