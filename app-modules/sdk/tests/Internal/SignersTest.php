<?php

declare(strict_types=1);

namespace Modules\Sdk\Tests\Internal;

use function expect;
use function it;

use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\TheSigners;
use Modules\Sdk\Internal\Signers;

it('sends a key as its pem and an identity as its issuer, subject and repository, in the order named', function (): void {
    expect(Signers::named(TheSigners::of(ASigner::aKey('PEM'), ASigner::anIdentity('https://issuer', 'repo:o/r', 'o/r'))))
        ->toBe([['pem' => 'PEM'], ['issuer' => 'https://issuer', 'subject' => 'repo:o/r', 'repository' => 'o/r']])
        ->and(Signers::named(TheSigners::of()))->toBe([]);
});
