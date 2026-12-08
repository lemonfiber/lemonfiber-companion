<?php

declare(strict_types=1);

namespace Modules\Operator\Tests\Internal\Presenters;

use function expect;
use function it;

use Modules\Design\Api\ATap;
use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\TheSigners;
use Modules\Operator\Internal\Presenters\HowTheSignersRead;

it('draws each key named as a line of its own, with a tap that takes back the one in its place', function (): void {
    $shown = new HowTheSignersRead()->these(TheSigners::of(ASigner::aKey('PEM'), ASigner::anIdentity('https://issuer', 'repo:o/r', 'o/r')));

    expect($shown)->toHaveCount(2)
        ->and($shown[0]->said)->toBe('plugins.keys.a_key')
        ->and($shown[0]->filling)->toBe(['key' => 'PEM'])
        ->and($shown[0]->forget)->toBe(ATap::calling('forgetTheKey', 0)->written())
        ->and($shown[1]->said)->toBe('plugins.keys.an_identity')
        ->and($shown[1]->filling)->toBe(['subject' => 'repo:o/r', 'issuer' => 'https://issuer', 'repository' => 'o/r'])
        ->and($shown[1]->forget)->toBe(ATap::calling('forgetTheKey', 1)->written())
        ->and(new HowTheSignersRead()->these(TheSigners::of()))->toBe([]);
});
