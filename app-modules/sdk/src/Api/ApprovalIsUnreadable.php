<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use InvalidArgumentException;
use Lemonfiber\Sdk\Generated\Kind;

use function sprintf;

/**
 * The `approval` envelope did not hold what the contract says it holds.
 *
 * A developer reads it, so it is `sprintf` and never translated. Refused rather
 * than salvaged: a device the phone cannot confirm was let in is not one it
 * tells the member may play.
 */
final class ApprovalIsUnreadable extends InvalidArgumentException
{
    /** A field is absent or not what the contract says it is. */
    public static function missing(NamesAWireField $field): self
    {
        return new self(sprintf('The %s envelope has no readable `%s`, so it did not come from a lemonfiber this app can read.', Kind::Approval->value, $field->value));
    }
}
