<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Asking a stack about its subtitle finder, fetching subtitles now and proving its wiring.
 */
interface FindingSubtitles
{
    /** Ask a stack where its subtitle finder stands, or come away with a reason. */
    public function subtitles(Stack $stack, Session $session): WhatTheFinderSays;

    /**
     * Fetch now for every item missing a wanted language.
     *
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function fetchEveryMissing(Stack $stack, Session $session): WhatBecameOfTheWork;

    /**
     * Fetch now for this one item, as the finder listed it.
     *
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function fetchFor(Stack $stack, Session $session, ASubtitledItem $item): WhatBecameOfTheWork;

    /**
     * Run the wiring proof, with a test fetch the stack picks.
     *
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function prove(Stack $stack, Session $session): WhatBecameOfTheWork;

    /**
     * What became of a fetch or a proof, by the handle it answered.
     *
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function whatBecameOf(Stack $stack, Session $session, Job $job): WhatBecameOfTheWork;
}
