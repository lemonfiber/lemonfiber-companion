<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One key the operator named for a plugin's images, as its line reads.
 */
final readonly class ASignerAsShown
{
    /**
     * @param string                $said    the catalogue key for the line
     * @param array<string, string> $filling what fills it: the key whole, or the identity's subject and issuer
     * @param string                $forget  the tap that takes it back
     */
    public function __construct(
        public string $said,
        public array $filling,
        public string $forget,
    ) {}
}
