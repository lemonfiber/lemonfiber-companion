<?php

declare(strict_types=1);

namespace Modules\Operator\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Operator\Internal\ViewModels\AShapeTakenAsShown;

use function view;

/** Each service a yes did not allow to take its privileged shape, with why it needs it, one a row. */
final class ShapesUnapproved extends Component
{
    /** @param list<AShapeTakenAsShown> $shapes */
    public function __construct(public readonly array $shapes) {}

    public function render(): View
    {
        return view('operator::components.shapes-unapproved');
    }
}
