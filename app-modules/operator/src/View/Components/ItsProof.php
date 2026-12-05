<?php

declare(strict_types=1);

namespace Modules\Operator\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Operator\Internal\ViewModels\ItsProofAsShown;

use function view;

/**
 * An automation's proof: what it says, against what, when it was last checked, and why it is not working.
 */
final class ItsProof extends Component
{
    public function __construct(public readonly ItsProofAsShown $proof) {}

    public function render(): View
    {
        return view('operator::components.its-proof');
    }
}
