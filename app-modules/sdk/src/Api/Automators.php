<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use Lemonfiber\Sdk\Contract\Api;
use Lemonfiber\Sdk\Exception\ApiVersionMismatch;
use Lemonfiber\Sdk\Exception\CertificateWasRefused;
use Lemonfiber\Sdk\Exception\RequestFailed;
use Lemonfiber\Sdk\Exception\UnexpectedKind;
use Lemonfiber\Sdk\Exception\Unreachable;
use Lemonfiber\Sdk\Exception\UnreadableResponse;
use Lemonfiber\Sdk\Generated\QualitySyncAction;
use Modules\Kernel\Api\AReleaseToExplain;
use Modules\Kernel\Api\ASyncPreviewed;
use Modules\Kernel\Api\Entropy;
use Modules\Kernel\Api\IdempotencyKey;
use Modules\Kernel\Api\InstantIsBeforeTheEpoch;
use Modules\Kernel\Api\QualitySaysNothing;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatTheAutomationsAre;
use Modules\Kernel\Api\WhatTheScoreCameTo;
use Modules\Kernel\Api\WhatWasFoundOfTheQuality;
use Modules\Sdk\Internal\GatedClient;
use Modules\Sdk\Internal\HowAScoreIsExplained;
use Modules\Sdk\Internal\WhatARefusalMeant;

/**
 * The one place this application asks a stack what its automations are doing, previews and applies its quality sync through `quality-sync`, and asks how a release scores.
 */
final readonly class Automators implements WatchingTheAutomations
{
    public function __construct(private Clients $clients, private Entropy $entropy) {}

    public function automations(Stack $stack, Session $session): WhatTheAutomationsAre
    {
        $client = GatedClient::of($this->clients, $stack, $session);

        try {
            return WhatTheAutomationsAre::said(TheAutomationsRead::in($client->read(Api::AUTOMATIONS_ENDPOINT)));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return WhatTheAutomationsAre::met(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|AutomationsAreUnreadable|InstantIsBeforeTheEpoch $why) {
            return WhatTheAutomationsAre::met($this->clients->whatStoodInTheWay($stack, $why));
        }
    }

    public function previewTheSync(Stack $stack, Session $session): WhatWasFoundOfTheQuality
    {
        return $this->syncing($stack, $session, new QualitySyncAction()->rehearsed());
    }

    public function sync(Stack $stack, Session $session, ASyncPreviewed $previewed): WhatWasFoundOfTheQuality
    {
        return $this->syncing($stack, $session, new QualitySyncAction());
    }

    public function explain(Stack $stack, Session $session, AReleaseToExplain $release): WhatTheScoreCameTo
    {
        $client = GatedClient::of($this->clients, $stack, $session);

        try {
            return WhatTheScoreCameTo::explained(HowAScoreIsExplained::in($client->read(Api::QUALITY_ENDPOINT, [
                WireField::Release->value => $release->title(),
                WireField::MediaType->value => $release->kind()->value,
            ])));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return WhatTheScoreCameTo::met(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|QualityIsUnreadable $why) {
            return WhatTheScoreCameTo::met($this->clients->whatStoodInTheWay($stack, $why));
        }
    }

    private function syncing(Stack $stack, Session $session, QualitySyncAction $action): WhatWasFoundOfTheQuality
    {
        $client = GatedClient::of($this->clients, $stack, $session);

        try {
            return WhatWasFoundOfTheQuality::found(WhatIsChosen::in($client->act($action, IdempotencyKey::from($this->entropy->nonce())->sent())));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return WhatWasFoundOfTheQuality::met(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|QualityIsUnreadable|QualitySaysNothing|InstantIsBeforeTheEpoch $why) {
            return WhatWasFoundOfTheQuality::met($this->clients->whatStoodInTheWay($stack, $why));
        }
    }
}
