<?php

declare(strict_types=1);

namespace Modules\Sdk\Api\Fields;

use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\SaysWhereItSits;

/**
 * What the wire calls each field of the `automations` envelope that no other envelope this module reads carries.
 */
enum AutomationsField: string implements NamesAWireField
{
    use SaysWhereItSits;

    /** Every automation the stack runs. */
    case Automations = 'automations';
}
