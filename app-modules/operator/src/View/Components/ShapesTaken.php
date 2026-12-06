<?php

declare(strict_types=1);

namespace Modules\Operator\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Design\Api\WritesItsTaps;
use Modules\Operator\Internal\ViewModels\AShapeTakenAsShown;

use function view;

/**
 * Every service that would take a privileged shape, with what it is granted and given and why, each with its own switch apart from the offer while it can be approved.
 *
 * One component for a plugin's install and update and for a start, a switch
 * and an update of the stack, so every one says a shape the same way.
 */
final class ShapesTaken extends Component
{
    use WritesItsTaps;

    /**
     * @param list<AShapeTakenAsShown> $shapes
     * @param string                   $approving the screen's method a switch calls with its place
     */
    public function __construct(public readonly array $shapes, public readonly bool $approvable, public readonly string $approving) {}

    public function render(): View
    {
        return view('operator::components.shapes-taken');
    }
}
