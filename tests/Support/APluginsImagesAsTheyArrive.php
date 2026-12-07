<?php

declare(strict_types=1);

namespace Tests\Support;

use Modules\Kernel\Api\AnImageVouchedFor;
use Modules\Kernel\Api\APlugin;
use Modules\Kernel\Api\HowAnImageIsVouchedFor;
use Modules\Kernel\Api\ImageDigest;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\TheAnswersOutOfContract;
use Modules\Kernel\Api\TheImagesVouchedFor;
use Modules\Kernel\Api\TheInstalledPlugins;
use Modules\Kernel\Api\ThePlugins;
use Modules\Kernel\Api\ThePluginSources;
use Modules\Kernel\Api\TheRecipes;
use Modules\Kernel\Api\WhatVouchesForAPlugin;

/** Tdarr installed from a repository nothing in the catalogue signed, and what vouched for each image it pins. */
final readonly class APluginsImagesAsTheyArrive
{
    public const string SOURCE = 'https://example.com/tdarr.git@v2';

    public const string DIGEST = 'sha256:5e6f';

    public const string KEY = '-----BEGIN PUBLIC KEY-----MFkw-----END PUBLIC KEY-----';

    /** Tdarr as installed from a repository the operator typed, signed by nothing in the catalogue. */
    public static function unsigned(): APlugin
    {
        return APlugin::named(
            'tdarr',
            '2.1.0',
            'Tdarr',
            WhatVouchesForAPlugin::recorded(self::SOURCE, 'abc123', '', reviewed: false, upstream: '', licence: ''),
            TheRecipes::these(),
            ServiceId::called('tdarr'),
        )->vouchingFor(self::theImages());
    }

    /** One image signed by the operator's key, one unproven and one refused, each with the stack's words. */
    public static function theImages(): TheImagesVouchedFor
    {
        return TheImagesVouchedFor::of(
            AnImageVouchedFor::of(ServiceId::called('tdarr'), 'ghcr.io/haveagitgat/tdarr:2.1.0', ImageDigest::of(self::DIGEST), HowAnImageIsVouchedFor::Signed, 'the operator\'s key SHA256:k1'),
            AnImageVouchedFor::of(ServiceId::called('tdarr-node'), 'ghcr.io/haveagitgat/tdarr_node:2.1.0', ImageDigest::of('sha256:7a8b'), HowAnImageIsVouchedFor::Unproven, 'No key was named for it'),
            AnImageVouchedFor::of(ServiceId::called('tdarr-cache'), 'docker.io/library/redis:7', ImageDigest::of('sha256:9c0d'), HowAnImageIsVouchedFor::Refused, 'Its signature does not verify against any key named'),
        );
    }

    /** What is installed: the unsigned Tdarr alone. */
    public static function theListing(): ThePlugins
    {
        return ThePlugins::listed(TheInstalledPlugins::these(self::unsigned()), ThePluginSources::these(), TheAnswersOutOfContract::these());
    }
}
