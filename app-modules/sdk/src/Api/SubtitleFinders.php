<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use Lemonfiber\Sdk\Contract\Api;
use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Exception\ApiVersionMismatch;
use Lemonfiber\Sdk\Exception\CertificateWasRefused;
use Lemonfiber\Sdk\Exception\RequestFailed;
use Lemonfiber\Sdk\Exception\UnexpectedKind;
use Lemonfiber\Sdk\Exception\Unreachable;
use Lemonfiber\Sdk\Exception\UnreadableResponse;
use Lemonfiber\Sdk\Generated\SubtitlesFetchAction;
use Lemonfiber\Sdk\Generated\SubtitlesProveAction;
use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\Entropy;
use Modules\Kernel\Api\FindingSubtitles;
use Modules\Kernel\Api\InstantIsBeforeTheEpoch;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhatBecameOfTheWork;
use Modules\Kernel\Api\WhatTheFinderSays;
use Modules\Sdk\Internal\GatedClient;
use Modules\Sdk\Internal\TheWorkAsked;
use Modules\Sdk\Internal\WhatARefusalMeant;

/**
 * The one place this application asks a stack about its subtitle finder, fetches through `subtitles-fetch` and proves its wiring through `subtitles-prove`.
 */
final readonly class SubtitleFinders implements FindingSubtitles
{
    public function __construct(private Clients $clients, private Entropy $entropy) {}

    public function subtitles(Stack $stack, Session $session): WhatTheFinderSays
    {
        $client = GatedClient::of($this->clients, $stack, $session);

        try {
            return WhatTheFinderSays::said(TheSubtitlesRead::in($client->read(Api::SUBTITLES_ENDPOINT)));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return WhatTheFinderSays::met(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|SubtitlesAreUnreadable|InstantIsBeforeTheEpoch $why) {
            return WhatTheFinderSays::met($this->clients->whatStoodInTheWay($stack, $why));
        }
    }

    /**
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function fetchEveryMissing(Stack $stack, Session $session): WhatBecameOfTheWork
    {
        return $this->work()->sent($stack, $session, new SubtitlesFetchAction());
    }

    /**
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function fetchFor(Stack $stack, Session $session, ASubtitledItem $item): WhatBecameOfTheWork
    {
        return $this->work()->sent($stack, $session, new SubtitlesFetchAction(mediaType: $item->filedAs()->value, itemId: $item->id()));
    }

    /**
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function prove(Stack $stack, Session $session): WhatBecameOfTheWork
    {
        return $this->work()->sent($stack, $session, new SubtitlesProveAction());
    }

    /**
     * @return WhatBecameOfTheWork<TheSubtitleFinder>
     */
    public function whatBecameOf(Stack $stack, Session $session, Job $job): WhatBecameOfTheWork
    {
        try {
            return $this->work()->followed($stack, $session, $job, static fn(Envelope $envelope): TheSubtitleFinder => TheSubtitlesRead::in($envelope));
        } catch (SubtitlesAreUnreadable|InstantIsBeforeTheEpoch $why) {
            return WhatBecameOfTheWork::met($this->clients->whatStoodInTheWay($stack, $why));
        }
    }

    private function work(): TheWorkAsked
    {
        return new TheWorkAsked($this->clients, $this->entropy);
    }
}
