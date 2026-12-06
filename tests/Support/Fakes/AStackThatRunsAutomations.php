<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use Modules\Kernel\Api\AReleaseToExplain;
use Modules\Kernel\Api\ASyncPreviewed;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatTheAutomationsAre;
use Modules\Kernel\Api\WhatTheScoreCameTo;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;

use function sprintf;

/**
 * A stack where a test says which automations run, what previewing and applying its quality sync come to and how it explains a release's score, and which remembers being asked.
 */
final class AStackThatRunsAutomations implements WatchingTheAutomations
{
    /** @var list<string> */
    private array $asked = [];

    private function __construct(
        private readonly WhatTheAutomationsAre $answer,
        private readonly WhatWasFoundOfTheQuality $preview,
        private readonly WhatWasFoundOfTheQuality $applied,
        private readonly WhatTheScoreCameTo $explained,
    ) {}

    /** A stack running these automations, which does not answer about its sync until told what to say. */
    public static function with(TheAutomations $said): self
    {
        $silent = WhatWasFoundOfTheQuality::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer));

        return new self(WhatTheAutomationsAre::said($said), $silent, $silent, WhatTheScoreCameTo::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    }

    /** A stack the operator could not reach, for the reason given. */
    public static function met(Obstacle $why): self
    {
        return new self(WhatTheAutomationsAre::met($why), WhatWasFoundOfTheQuality::met($why), WhatWasFoundOfTheQuality::met($why), WhatTheScoreCameTo::met($why));
    }

    /** The same stack, answering a preview with `$preview` and applying with `$applied`. */
    public function syncing(WhatWasFoundOfTheQuality $preview, WhatWasFoundOfTheQuality $applied): self
    {
        return new self($this->answer, $preview, $applied, $this->explained);
    }

    /** The same stack, explaining every release it is asked about with `$explained`. */
    public function explaining(WhatTheScoreCameTo $explained): self
    {
        return new self($this->answer, $this->preview, $this->applied, $explained);
    }

    /** @return list<string> each thing asked, in order */
    public function asked(): array
    {
        return $this->asked;
    }

    public function automations(Stack $stack, Session $session): WhatTheAutomationsAre
    {
        $this->asked[] = 'automations';

        return $this->answer;
    }

    public function previewTheSync(Stack $stack, Session $session): WhatWasFoundOfTheQuality
    {
        $this->asked[] = 'preview';

        return $this->preview;
    }

    public function sync(Stack $stack, Session $session, ASyncPreviewed $previewed): WhatWasFoundOfTheQuality
    {
        $this->asked[] = 'sync';

        return $this->applied;
    }

    public function explain(Stack $stack, Session $session, AReleaseToExplain $release): WhatTheScoreCameTo
    {
        $this->asked[] = sprintf('explain %s as %s', $release->title(), $release->kind()->value);

        return $this->explained;
    }
}
