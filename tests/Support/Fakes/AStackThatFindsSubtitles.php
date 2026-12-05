<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\FindingSubtitles;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhatBecameOfTheWork;
use Modules\Kernel\Api\WhatTheFinderSays;

use function sprintf;

/**
 * A stack where a test says what its subtitle finder answers and what a fetch or a proof comes to, and which remembers being asked.
 */
final class AStackThatFindsSubtitles implements FindingSubtitles
{
    /** The handle a fetch or a proof is taken on, unless a test says otherwise. */
    public const string THE_WORK = 'subtitles-job';

    /** @var list<string> */
    private array $asked = [];

    /**
     * @param WhatBecameOfTheWork<TheSubtitleFinder> $sent
     * @param WhatBecameOfTheWork<TheSubtitleFinder> $followed
     */
    private function __construct(
        private readonly WhatTheFinderSays $answer,
        private readonly WhatBecameOfTheWork $sent,
        private readonly WhatBecameOfTheWork $followed,
    ) {}

    /** A stack whose finder answers this, taking a fetch or a proof on {@see self::THE_WORK} and saying no more of it. */
    public static function with(TheSubtitleFinder $said): self
    {
        return new self(WhatTheFinderSays::said($said), WhatBecameOfTheWork::underway(Job::named(self::THE_WORK)), WhatBecameOfTheWork::noOutcome());
    }

    /** A stack the operator could not reach, for the reason given. */
    public static function met(Obstacle $why): self
    {
        return new self(WhatTheFinderSays::met($why), WhatBecameOfTheWork::met($why), WhatBecameOfTheWork::met($why));
    }

    /**
     * The same stack, answering a fetch or a proof with `$sent` and following it with `$followed`.
     *
     * @param WhatBecameOfTheWork<TheSubtitleFinder> $sent
     * @param WhatBecameOfTheWork<TheSubtitleFinder> $followed
     */
    public function working(WhatBecameOfTheWork $sent, WhatBecameOfTheWork $followed): self
    {
        return new self($this->answer, $sent, $followed);
    }

    /** @return list<string> each thing asked, in order */
    public function asked(): array
    {
        return $this->asked;
    }

    public function subtitles(Stack $stack, Session $session): WhatTheFinderSays
    {
        $this->asked[] = 'subtitles';

        return $this->answer;
    }

    /** @return WhatBecameOfTheWork<TheSubtitleFinder> */
    public function fetchEveryMissing(Stack $stack, Session $session): WhatBecameOfTheWork
    {
        $this->asked[] = 'fetch every missing';

        return $this->sent;
    }

    /** @return WhatBecameOfTheWork<TheSubtitleFinder> */
    public function fetchFor(Stack $stack, Session $session, ASubtitledItem $item): WhatBecameOfTheWork
    {
        $this->asked[] = sprintf('fetch %s %d', $item->filedAs()->value, $item->id());

        return $this->sent;
    }

    /** @return WhatBecameOfTheWork<TheSubtitleFinder> */
    public function prove(Stack $stack, Session $session): WhatBecameOfTheWork
    {
        $this->asked[] = 'prove';

        return $this->sent;
    }

    /** @return WhatBecameOfTheWork<TheSubtitleFinder> */
    public function whatBecameOf(Stack $stack, Session $session, Job $job): WhatBecameOfTheWork
    {
        $this->asked[] = sprintf('followed %s', $job->shown());

        return $this->followed;
    }
}
