<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use Lemonfiber\Sdk\Exception\ApiVersionMismatch;
use Lemonfiber\Sdk\Exception\CertificateWasRefused;
use Lemonfiber\Sdk\Exception\RequestFailed;
use Lemonfiber\Sdk\Exception\UnexpectedKind;
use Lemonfiber\Sdk\Exception\Unreachable;
use Lemonfiber\Sdk\Exception\UnreadableResponse;
use Lemonfiber\Sdk\Generated\DeviceApproveAction;
use Modules\Kernel\Api\ACodeADeviceShows;
use Modules\Kernel\Api\Entropy;
use Modules\Kernel\Api\HowLettingADeviceInWent;
use Modules\Kernel\Api\IdempotencyKey;
use Modules\Kernel\Api\LettingADeviceIn;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Sdk\Internal\GatedClient;
use Modules\Sdk\Internal\WhatARefusalMeant;
use Override;

/**
 * Letting a device in through the core's `device-approve` action, which answers at once rather than with a job.
 *
 * Sent with the member's own session, so the core approves the code for that
 * member alone, under a key of its own each time it is sent.
 */
final readonly class Welcomers implements LettingADeviceIn
{
    public function __construct(private Clients $clients, private Entropy $entropy) {}

    #[Override]
    public function letIn(Stack $stack, Session $session, ACodeADeviceShows $code): HowLettingADeviceInWent
    {
        $client = GatedClient::of($this->clients, $stack, $session);
        $key = IdempotencyKey::from($this->entropy->nonce());

        try {
            return HowLettingADeviceInWent::answered(WhatLettingADeviceInCameTo::in($client->act(new DeviceApproveAction(code: $code->sent()), $key->sent())));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return HowLettingADeviceInWent::refused(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|ApprovalIsUnreadable $why) {
            return HowLettingADeviceInWent::refused($this->clients->whatStoodInTheWay($stack, $why));
        }
    }
}
