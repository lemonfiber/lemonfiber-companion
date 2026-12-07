<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\AnImageVouchedFor;
use Modules\Kernel\Api\HowAnImageIsVouchedFor;
use Modules\Kernel\Api\ImageDigest;
use Modules\Kernel\Api\PluginSaysNothing;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\TheImagesVouchedFor;

it('holds an image by the service it runs as, its digest, how it stands and the stack\'s words for it', function (): void {
    $image = AnImageVouchedFor::of(ServiceId::called('tdarr'), 'ghcr.io/haveagitgat/tdarr:2.1.0', ImageDigest::of('sha256:5e6f'), HowAnImageIsVouchedFor::Unproven, 'No key was named for it');

    expect($image->service()->named())->toBe('tdarr')
        ->and($image->image())->toBe('ghcr.io/haveagitgat/tdarr:2.1.0')
        ->and($image->digest()->said())->toBe('sha256:5e6f')
        ->and($image->standing())->toBe(HowAnImageIsVouchedFor::Unproven)
        ->and($image->said())->toBe('No key was named for it');
});

it('refuses an image named blank', function (): void {
    expect(static fn(): AnImageVouchedFor => AnImageVouchedFor::of(ServiceId::called('tdarr'), ' ', ImageDigest::of('sha256:5e6f'), HowAnImageIsVouchedFor::Signed, 'k'))
        ->toThrow(PluginSaysNothing::class, '`image`');
});

it('keeps every image in the stack\'s order, and none where the record names none', function (): void {
    $one = AnImageVouchedFor::of(ServiceId::called('a'), 'a:1', ImageDigest::of('sha256:1'), HowAnImageIsVouchedFor::Signed, 'k');
    $two = AnImageVouchedFor::of(ServiceId::called('b'), 'b:1', ImageDigest::of('sha256:2'), HowAnImageIsVouchedFor::Refused, 'r');

    expect(iterator_to_array(TheImagesVouchedFor::of($one, $two), preserve_keys: false))->toBe([$one, $two])
        ->and(TheImagesVouchedFor::of($one, $two))->toHaveCount(2)
        ->and(TheImagesVouchedFor::of())->toHaveCount(0);
});
