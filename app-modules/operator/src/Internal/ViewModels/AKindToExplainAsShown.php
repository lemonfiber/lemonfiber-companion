<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

/**
 * One kind a release may be explained as, by the wire's word, with its words and whether it is chosen.
 */
final readonly class AKindToExplainAsShown
{
    public function __construct(public string $word, public string $said, public bool $chosen) {}
}
