<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Asking a stack what its automations are doing, previewing and applying its quality sync, and explaining a release's score.
 */
interface WatchingTheAutomations
{
    /** Ask a stack for every automation it runs, each with its proof, or come away with a reason. */
    public function automations(Stack $stack, Session $session): WhatTheAutomationsAre;

    /** Ask what a quality sync would write to each curator, writing nothing. */
    public function previewTheSync(Stack $stack, Session $session): WhatWasFoundOfTheQuality;

    /** Apply the quality sync whose preview the operator was shown. */
    public function sync(Stack $stack, Session $session, ASyncPreviewed $previewed): WhatWasFoundOfTheQuality;

    /** Ask how the curator filing a release's kind scores that release. */
    public function explain(Stack $stack, Session $session, AReleaseToExplain $release): WhatTheScoreCameTo;
}
