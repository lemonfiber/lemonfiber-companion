<?php

declare(strict_types=1);

namespace Modules\Sdk\Api\Fields;

use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\SaysWhereItSits;

/**
 * What the wire calls each field of the `upgrade` envelope that no other envelope this module reads carries.
 *
 * {@see \Modules\Sdk\Api\WireField} holds the words more than one envelope
 * carries; this holds the rest of this one's.
 */
enum UpgradeField: string implements NamesAWireField
{
    use SaysWhereItSits;


    /** What upgrading one kind takes in total, as bytes or as why it could not be worked out. */
    case Total = 'total';

    /** The arm of a total the stack could not work out, with why. */
    case Unknown = 'unknown';
}
