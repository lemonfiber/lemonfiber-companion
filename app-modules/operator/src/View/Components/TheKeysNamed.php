<?php

declare(strict_types=1);

namespace Modules\Operator\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Operator\Internal\ViewModels\ASignerAsShown;

use function view;

/** Who the operator names as signing a plugin's images: each key named, and a key or an identity to name next. */
final class TheKeysNamed extends Component
{
    /** @param list<ASignerAsShown> $keys in the order named */
    public function __construct(public readonly array $keys) {}

    public function render(): View
    {
        return view('operator::components.the-keys-named');
    }
}
