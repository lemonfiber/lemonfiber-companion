<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Screens;

use Closure;
use Modules\Connection\Api\LetsGoOfARefusedSession;
use Modules\Design\Api\WritesItsTaps;
use Modules\Kernel\Api\ASyncPreviewed;
use Modules\Kernel\Api\ChoosingQuality;
use Modules\Kernel\Api\Clock;
use Modules\Kernel\Api\Concealed;
use Modules\Kernel\Api\ItsContent;
use Modules\Kernel\Api\SecureStorage;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheAppsSettings;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\TheQualityChosen;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatItShowsDoes;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;
use Modules\Operator\Internal\ExplainsAReleasesScore;
use Modules\Operator\Internal\NamesTheWordsItDraws;
use Modules\Operator\Internal\OffersTheAppsSettings;
use Modules\Operator\Internal\Presenters\HowTheAutomationsRead;
use Modules\Operator\Internal\Presenters\HowTheSyncReads;
use Modules\Operator\Internal\ViewModels\TheAutomationsAsShown;
use Modules\Operator\Internal\ViewModels\TheSyncAsShown;
use Modules\Wayfinding\Api\Screens\AsksTheStackAgain;
use Modules\Wayfinding\Api\Screens\DrawsItsTemplate;
use Modules\Wayfinding\Api\TheWayAround;
use Modules\Wayfinding\Api\WhatItListensWith;
use Native\Mobile\Attributes\Lazy;
use Native\Mobile\Edge\NativeComponent;

/**
 * Every automation the stack runs with its proof, its quality sync previewed and applied, and a release's score explained, to the operator alone.
 */
#[Lazy]
#[Concealed]
#[ItsContent(WhatItShowsDoes::ChangesOnlyWhenAsked)]
final class WhatTheAutomationIsDoing extends NativeComponent
{
    use NamesTheWordsItDraws;
    use WritesItsTaps;
    use AsksTheStackAgain;
    use OffersTheAppsSettings;
    use LetsGoOfARefusedSession;
    use FindsItsWayAround;
    use DrawsItsTemplate;
    use ExplainsAReleasesScore;

    public const string TEMPLATE = 'operator::what-the-automation-is-doing';

    /** The automations, once the frame has asked. */
    public ?TheAutomationsAsShown $answered = null;

    /** Whether the quality sync's detail is open. */
    public bool $syncOpen = false;

    /** The quality sync's detail, once asked. */
    public ?TheSyncAsShown $sync = null;

    /** The preview the operator was shown, while it waits on a yes. */
    public ?ASyncPreviewed $previewed = null;

    public function __construct(
        private readonly WatchingTheAutomations $automations,
        private readonly ChoosingQuality $quality,
        private readonly SecureStorage $storage,
        private readonly Clock $clock,
        protected readonly TheWayAround $around,
        protected readonly TheAppsSettings $settings,
        protected readonly WhatItListensWith $listening,
    ) {}

    /** Ask again, and forget every answer and the yes on offer. */
    public function again(): void
    {
        $this->answered = null;
        $this->sync = null;
        $this->previewed = null;
        $this->explained = null;
    }

    /** The automations, asked once. */
    public function answer(): TheAutomationsAsShown
    {
        if (! $this->answered instanceof TheAutomationsAsShown) {
            $stack = $this->stack();
            $this->answered = $this->storage->resume($stack->id())->either(
                held: fn(Session $session): TheAutomationsAsShown => $this->automations->automations($stack, $session)->either(
                    said: fn(TheAutomations $automations): TheAutomationsAsShown => new HowTheAutomationsRead()->these($automations, $this->clock->now()),
                    met: $this->lettingGoIfRefused($stack, new HowTheAutomationsRead()->met(...)),
                ),
                notHeld: static fn(): TheAutomationsAsShown => new HowTheAutomationsRead()->signedOut(),
            );
        }

        return $this->answered;
    }

    /** Open the quality sync's detail. */
    public function openTheSync(): void
    {
        $this->syncOpen = true;
    }

    /** Back to the list, forgetting the detail and the yes on offer. */
    public function closeTheSync(): void
    {
        $this->syncOpen = false;
        $this->sync = null;
        $this->previewed = null;
        $this->explained = null;
    }

    /** Where each curator's sync stands, asked once. */
    public function theSync(): TheSyncAsShown
    {
        return $this->sync ??= $this->syncing(static fn(WatchingTheAutomations $automations, ChoosingQuality $quality, Stack $stack, Session $session): WhatWasFoundOfTheQuality
            => $quality->inForceOn($stack, $session));
    }

    /** Ask what a sync would write, writing nothing. */
    public function preview(): void
    {
        $this->sync = $this->syncing(static fn(WatchingTheAutomations $automations, ChoosingQuality $quality, Stack $stack, Session $session): WhatWasFoundOfTheQuality
            => $automations->previewTheSync($stack, $session));
    }

    /** Apply the sync that was previewed. */
    public function apply(): void
    {
        $previewed = $this->previewed;

        if (! $previewed instanceof ASyncPreviewed) {
            return;
        }

        $this->sync = $this->syncing(static fn(WatchingTheAutomations $automations, ChoosingQuality $quality, Stack $stack, Session $session): WhatWasFoundOfTheQuality
            => $automations->sync($stack, $session, $previewed));
    }

    /** Whether a preview that would write something waits on the operator's yes. */
    public function mayApply(): bool
    {
        return $this->previewed instanceof ASyncPreviewed && $this->previewed->shown()->wouldWrite();
    }

    /**
     * The one path to the stack the detail takes; the yes on offer is whatever this answer offers.
     *
     * @param Closure(WatchingTheAutomations, ChoosingQuality, Stack, Session): WhatWasFoundOfTheQuality $asking
     */
    private function syncing(Closure $asking): TheSyncAsShown
    {
        $stack = $this->stack();
        $this->previewed = null;

        return $this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheSyncAsShown => $asking($this->automations, $this->quality, $stack, $session)->either(
                found: fn(TheQualityChosen $quality): TheSyncAsShown => $this->shown($quality),
                met: $this->lettingGoIfRefused($stack, new HowTheSyncReads()->met(...)),
            ),
            notHeld: static fn(): TheSyncAsShown => new HowTheSyncReads()->signedOut(),
        );
    }

    private function shown(TheQualityChosen $quality): TheSyncAsShown
    {
        if ($quality->wasRehearsed()) {
            $this->previewed = ASyncPreviewed::by($quality);
        }

        return new HowTheSyncReads()->these($quality, $this->clock->now());
    }
}
