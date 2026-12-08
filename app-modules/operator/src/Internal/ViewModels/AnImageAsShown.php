<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One image a plugin pins, by the service it runs as, and what vouched for it.
 */
final readonly class AnImageAsShown
{
    /**
     * @param string $service the service it runs as
     * @param string $image   the image, without a version
     * @param string $digest  the digest it is pinned to
     * @param string $said    the catalogue key for what vouched for it
     * @param string $because the key it verified against, or why it is unproven or refused
     */
    public function __construct(
        public string $service,
        public string $image,
        public string $digest,
        public string $said,
        public string $because,
    ) {}
}
