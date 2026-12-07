<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * One image a plugin pins, by the service it runs as, and what vouched for it.
 *
 * A signed image carries the key it verified against; an unproven or refused
 * one carries the stack's reason. Both are the stack's words, kept as said.
 */
final readonly class AnImageVouchedFor
{
    private function __construct(
        private ServiceId $service,
        private string $image,
        private ImageDigest $digest,
        private HowAnImageIsVouchedFor $standing,
        private string $said,
    ) {}

    /** The image that service runs, at that digest, standing so, with the key or the reason the stack gave; a blank image is refused. */
    public static function of(ServiceId $service, string $image, ImageDigest $digest, HowAnImageIsVouchedFor $standing, string $said): self
    {
        if (trim($image) === '') {
            throw PluginSaysNothing::about('image');
        }

        return new self($service, $image, $digest, $standing, $said);
    }

    public function service(): ServiceId
    {
        return $this->service;
    }

    public function image(): string
    {
        return $this->image;
    }

    public function digest(): ImageDigest
    {
        return $this->digest;
    }

    public function standing(): HowAnImageIsVouchedFor
    {
        return $this->standing;
    }

    /** The key a signed image verified against, or why one is unproven or refused. */
    public function said(): string
    {
        return $this->said;
    }
}
