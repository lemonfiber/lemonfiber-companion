<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\ViewModels;

use Modules\Operator\Internal\Presenters\AgoAsShown;

/**
 * An automation's proof as drawn: what it says, in which tone, against what, when it was last checked and why it is not working.
 */
final readonly class ItsProofAsShown
{
    public function __construct(public string $said, public string $tone, public string $against, public AgoAsShown $checked, public string $why) {}
}
