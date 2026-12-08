<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use function array_key_exists;
use function is_array;
use function is_bool;

use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Generated\ApprovalEnvelope;
use Modules\Kernel\Api\WhetherTheDeviceMayPlay;
use Modules\Sdk\Api\Fields\ApprovalField;
use Modules\Sdk\Internal\Wire;

/**
 * Reads whether the device may play out of the `approval` envelope.
 */
final readonly class WhatLettingADeviceInCameTo
{
    /**
     * What the envelope says of the device.
     *
     * @param Envelope<mixed> $envelope the `approval` envelope the action answered with
     */
    public static function in(Envelope $envelope): WhetherTheDeviceMayPlay
    {
        $data = self::payload(Wire::checked($envelope));

        if (! is_array($data) || ! array_key_exists(ApprovalField::Approved->value, $data) || ! is_bool($data[ApprovalField::Approved->value])) {
            throw ApprovalIsUnreadable::missing(ApprovalField::Approved);
        }

        return WhetherTheDeviceMayPlay::said($data[ApprovalField::Approved->value]);
    }

    /** @param Envelope<mixed> $envelope */
    private static function payload(Envelope $envelope): mixed
    {
        return ApprovalEnvelope::in($envelope)->data;
    }
}
