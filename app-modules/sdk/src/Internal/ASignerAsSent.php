<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

/**
 * One key named for a plugin's images, as one entry of `signers`.
 */
final readonly class ASignerAsSent
{
    /** @param array{pem: string}|array{issuer: string, repository: string, subject: string} $fields */
    public function __construct(public array $fields) {}
}
