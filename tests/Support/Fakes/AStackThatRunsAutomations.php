<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use Modules\Kernel\Api\ASyncPreviewed;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatTheAutomationsAre;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;

/**
 * A stack where a test says which automations run and what previewing and applying its quality sync come to, and which remembers being asked.
 */
final class AStackThatRunsAutomations implements WatchingTheAutomations
{
    /** @var list<string> */
    private array $asked = [];

    private function __construct(
        private readonly WhatTheAutomationsAre $answer,
        private readonly WhatWasFoundOfTheQuality $preview,
        private readonly WhatWasFoundOfTheQuality $applied,
    ) {}

    /** A stack running these automations, which does not answer about its sync until told what to say. */
    public static function with(TheAutomations $said): self
    {
        $silent = WhatWasFoundOfTheQuality::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer));

        return new self(WhatTheAutomationsAre::said($said), $silent, $silent);
    }

    /** A stack the operator could not reach, for the reason given. */
    public static function met(Obstacle $why): self
    {
        return new self(WhatTheAutomationsAre::met($why), WhatWasFoundOfTheQuality::met($why), WhatWasFoundOfTheQuality::met($why));
    }

    /** The same stack, answering a preview with `$preview` and applying with `$applied`. */
    public function syncing(WhatWasFoundOfTheQuality $preview, WhatWasFoundOfTheQuality $applied): self
    {
        return new self($this->answer, $preview, $applied);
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
}
