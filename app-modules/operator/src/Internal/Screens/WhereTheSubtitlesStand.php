<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Screens;

use Modules\Connection\Api\LetsGoOfARefusedSession;
use Modules\Design\Api\WritesItsTaps;
use Modules\Kernel\Api\Clock;
use Modules\Kernel\Api\Concealed;
use Modules\Kernel\Api\FindingSubtitles;
use Modules\Kernel\Api\HearingTheJobs;
use Modules\Kernel\Api\ItsContent;
use Modules\Kernel\Api\SecureStorage;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\TheAppsSettings;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhatItShowsDoes;
use Modules\Operator\Internal\AwaitsAnOutcome;
use Modules\Operator\Internal\FetchesSubtitlesNow;
use Modules\Operator\Internal\OffersTheAppsSettings;
use Modules\Operator\Internal\Presenters\HowTheSubtitlesRead;
use Modules\Operator\Internal\ViewModels\TheSubtitlesAsShown;
use Modules\Wayfinding\Api\Screens\AsksTheStackAgain;
use Modules\Wayfinding\Api\Screens\DrawsItsTemplate;
use Modules\Wayfinding\Api\TheWayAround;
use Modules\Wayfinding\Api\WhatItListensWith;
use Native\Mobile\Attributes\Lazy;
use Native\Mobile\Edge\NativeComponent;

/**
 * The subtitle finder: where it stands, the languages wanted, each provider, each item missing a language and the wiring's proof, with fetching now and the proof offered, to the operator alone.
 */
#[Lazy]
#[Concealed]
#[ItsContent(WhatItShowsDoes::ChangesOnItsOwn)]
final class WhereTheSubtitlesStand extends NativeComponent implements AwaitsAnOutcome
{
    use WritesItsTaps;
    use AsksTheStackAgain;
    use OffersTheAppsSettings;
    use LetsGoOfARefusedSession;
    use DrawsItsTemplate;
    use FetchesSubtitlesNow, FindsItsWayAround {
        FetchesSubtitlesNow::letGoOfWhatElseItHears insteadof FindsItsWayAround;
    }

    public const string TEMPLATE = 'operator::where-the-subtitles-stand';

    /** The subtitle finder, once the frame has asked or a fetch or a proof has answered. */
    public ?TheSubtitlesAsShown $answered = null;

    public function __construct(
        private readonly FindingSubtitles $finding,
        private readonly SecureStorage $storage,
        private readonly Clock $clock,
        protected readonly TheWayAround $around,
        protected readonly TheAppsSettings $settings,
        protected readonly WhatItListensWith $listening,
        protected readonly HearingTheJobs $hearingTheJobs,
    ) {}

    /** Let go of the reading, so the next frame takes it again. */
    public function again(): void
    {
        $this->answered = null;
    }

    /** The subtitle finder, asked once. */
    public function answer(): TheSubtitlesAsShown
    {
        if (! $this->answered instanceof TheSubtitlesAsShown) {
            $stack = $this->stack();
            $this->answered = $this->storage->resume($stack->id())->either(
                held: fn(Session $session): TheSubtitlesAsShown => $this->finding->subtitles($stack, $session)->either(
                    said: fn(TheSubtitleFinder $finder): TheSubtitlesAsShown => new HowTheSubtitlesRead()->these($finder, $this->clock->now()),
                    met: $this->lettingGoIfRefused($stack, new HowTheSubtitlesRead()->met(...)),
                ),
                notHeld: static fn(): TheSubtitlesAsShown => new HowTheSubtitlesRead()->signedOut(),
            );
        }

        return $this->answered;
    }
}
