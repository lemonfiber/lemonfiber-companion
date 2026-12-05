<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use Closure;
use Modules\Kernel\Api\ARefusalInItsWords;
use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\FetchingSubtitles;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhatBecameOfTheWork;
use Modules\Kernel\Api\WhyTheWorkEnded;
use Modules\Operator\Internal\Presenters\HowTheRunReads;
use Modules\Operator\Internal\Presenters\HowTheSubtitlesRead;
use Modules\Operator\Internal\ViewModels\TheRunTurnedOutToBe;
use Modules\Operator\Internal\ViewModels\TheSubtitlesAsShown;
use Native\Mobile\Edge\NativeComponent;

/**
 * Fetching subtitles now, for every item missing a language or for one, and running the wiring proof, from the subtitle finder's screen: each followed to its end, and the finder as the stack then answers it.
 *
 * Only an item the screen's reading lists can be fetched for. The screen
 * that uses it takes {@see \Modules\Kernel\Api\FindingSubtitles} as a private
 * `$finding`, {@see \Modules\Kernel\Api\SecureStorage} as a private `$storage`
 * and {@see \Modules\Kernel\Api\Clock} as a private `$clock`, and holds its
 * reading as a public `$answered`.
 *
 * @phpstan-require-extends NativeComponent
 */
trait FetchesSubtitlesNow
{
    /** @use FollowsOneJobAtATime<TheRunTurnedOutToBe> */
    use FollowsOneJobAtATime;

    /** What was asked last, by the action's name, while it runs and once it has answered. */
    public string $asked = '';

    /** Fetch now for every item missing a wanted language; nothing is sent while a fetch or a proof runs. */
    public function fetchEveryMissing(): void
    {
        $this->sending(FetchingSubtitles::Fetch, fn(Stack $stack, Session $session): WhatBecameOfTheWork => $this->finding->fetchEveryMissing($stack, $session));
    }

    /** Fetch now for one item the reading lists, by its key; one it does not list asks nothing. */
    public function fetchFor(string $item): void
    {
        foreach ($this->answer()->missing as $missing) {
            if ($missing->item->key === $item) {
                $kind = KindOfTitle::from($missing->item->filedAs);
                $this->sending(FetchingSubtitles::Fetch, fn(Stack $stack, Session $session): WhatBecameOfTheWork => $this->finding->fetchFor($stack, $session, ASubtitledItem::whole($kind, $missing->item->id)));

                return;
            }
        }
    }

    /** Run the wiring proof; nothing is sent while a fetch or a proof runs. */
    public function prove(): void
    {
        $this->sending(FetchingSubtitles::Prove, fn(Stack $stack, Session $session): WhatBecameOfTheWork => $this->finding->prove($stack, $session));
    }

    /** Where the fetch or the proof has got to: not asked, still running, or what it came to. */
    public function howTheWorkGoes(): TheRunTurnedOutToBe
    {
        return $this->whatBecameOfTheJob();
    }

    /** The subtitle finder, as the screen reads it. */
    abstract public function answer(): TheSubtitlesAsShown;

    protected function whatTheJobCameTo(Stack $stack, Session $session, Job $job): TheRunTurnedOutToBe
    {
        return $this->workShown($this->finding->whatBecameOf($stack, $session, $job), $stack);
    }

    protected function whileNoJobIsFollowed(): TheRunTurnedOutToBe
    {
        return new HowTheRunReads()->notAsked();
    }

    protected function withNoSessionHeld(): TheRunTurnedOutToBe
    {
        return new HowTheRunReads()->signedOut();
    }

    /** @param Closure(Stack, Session): WhatBecameOfTheWork<TheSubtitleFinder> $asking */
    private function sending(FetchingSubtitles $asked, Closure $asking): void
    {
        if ($this->awaitsAnOutcome()) {
            return;
        }

        $this->asked = $asked->value;
        $this->forget();
        $stack = $this->stack();
        $this->reported($this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheRunTurnedOutToBe => $this->workShown($asking($stack, $session), $stack),
            notHeld: $this->withNoSessionHeld(...),
        ));
    }

    /** @param WhatBecameOfTheWork<TheSubtitleFinder> $became */
    private function workShown(WhatBecameOfTheWork $became, Stack $stack): TheRunTurnedOutToBe
    {
        return $became->either(
            underway: function (Job $job): TheRunTurnedOutToBe {
                $this->follow($job);

                return new HowTheRunReads()->running();
            },
            answered: function (TheSubtitleFinder $finder): TheRunTurnedOutToBe {
                $this->answered = new HowTheSubtitlesRead()->these($finder, $this->clock->now());

                return new HowTheRunReads()->answered();
            },
            ended: static fn(?WhyTheWorkEnded $why): TheRunTurnedOutToBe => new HowTheRunReads()->ended($why),
            refused: static fn(ARefusalInItsWords $why): TheRunTurnedOutToBe => new HowTheRunReads()->refused($why),
            met: function (Obstacle $why) use ($stack): TheRunTurnedOutToBe {
                $this->letGoOfTheSession($why, $stack);

                return new HowTheRunReads()->met($why);
            },
        );
    }
}
