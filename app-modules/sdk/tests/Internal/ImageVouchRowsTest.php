<?php

declare(strict_types=1);

namespace Modules\Sdk\Tests\Internal;

use function array_map;
use function expect;
use function it;
use function iterator_to_array;

use Modules\Kernel\Api\AnImageVouchedFor;
use Modules\Sdk\Api\PluginsAreUnreadable;
use Modules\Sdk\Internal\ImageVouchRows;

use function sprintf;

/**
 * One image as `images` carries it, with whatever a case changes.
 *
 * @param array<string, mixed> $changed
 *
 * @return array<string, mixed>
 */
function anImageOnTheWire(array $changed = []): array
{
    return [...['service' => 'tdarr', 'image' => 'ghcr.io/haveagitgat/tdarr:2.1.0', 'digest' => 'sha256:5e6f', 'provenance' => 'signed', 'by' => 'the operator\'s key SHA256:k1'], ...$changed];
}

/**
 * Each image read, as service, image, digest, standing and the stack's words.
 *
 * @param array<mixed> $row
 *
 * @return list<string>
 */
function theImagesRead(array $row): array
{
    return array_map(
        static fn(AnImageVouchedFor $image): string => sprintf('%s %s %s %s: %s', $image->service()->named(), $image->image(), $image->digest()->said(), $image->standing()->value, $image->said()),
        iterator_to_array(ImageVouchRows::of($row), preserve_keys: false),
    );
}

it('reads each image a record pins, with the key a signed one verified against and why any other stands as it does', function (): void {
    expect(theImagesRead(['images' => [
        anImageOnTheWire(),
        anImageOnTheWire(['service' => 'tdarr-node', 'provenance' => 'unproven', 'by' => null, 'why' => 'No key was named for it']),
        anImageOnTheWire(['service' => 'tdarr-cache', 'provenance' => 'refused', 'by' => null, 'why' => 'Its signature does not verify']),
    ]]))->toBe([
        'tdarr ghcr.io/haveagitgat/tdarr:2.1.0 sha256:5e6f signed: the operator\'s key SHA256:k1',
        'tdarr-node ghcr.io/haveagitgat/tdarr:2.1.0 sha256:5e6f unproven: No key was named for it',
        'tdarr-cache ghcr.io/haveagitgat/tdarr:2.1.0 sha256:5e6f refused: Its signature does not verify',
    ]);
});

it('reads none where a record names no images', function (): void {
    expect(theImagesRead(['plugin' => 'tdarr']))->toBe([])
        ->and(theImagesRead(['images' => []]))->toBe([]);
});

it('refuses images that are not a list, and an image missing a part or naming a standing the contract does not', function (array $row): void {
    expect(static fn(): array => theImagesRead($row))->toThrow(PluginsAreUnreadable::class);
})->with([
    'images not a list' => [['images' => 'signed']],
    'an image not a row' => [['images' => ['tdarr']]],
    'no service' => [['images' => [anImageOnTheWire(['service' => null])]]],
    'no image' => [['images' => [anImageOnTheWire(['image' => ''])]]],
    'no digest' => [['images' => [anImageOnTheWire(['digest' => null])]]],
    'a standing it has no case for' => [['images' => [anImageOnTheWire(['provenance' => 'trusted'])]]],
    'signed by nobody' => [['images' => [anImageOnTheWire(['by' => null])]]],
    'unproven for no reason' => [['images' => [anImageOnTheWire(['provenance' => 'unproven', 'by' => null])]]],
]);
