<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;

use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\ASignerSaysNothing;

use function sprintf;

use Tests\Support\TheWordCarriedOut;

/** Which arm a key takes, and what it hands that arm. Named for this file. */
function whatTheKeySays(ASigner $signer): string
{
    return $signer->either(
        key: static fn(string $pem): TheWordCarriedOut => new TheWordCarriedOut(sprintf('key %s', $pem)),
        identity: static fn(string $issuer, string $subject): TheWordCarriedOut => new TheWordCarriedOut(sprintf('identity %s by %s', $subject, $issuer)),
    )->said;
}

it('carries a pasted key whole, trimmed, and an identity as its issuer and subject', function (): void {
    expect(whatTheKeySays(ASigner::aKey("  PEM\n")))->toBe('key PEM')
        ->and(whatTheKeySays(ASigner::anIdentity(' https://token.actions.githubusercontent.com ', ' repo:o/r ')))->toBe('identity repo:o/r by https://token.actions.githubusercontent.com');
});

it('refuses a blank key, issuer or subject', function (string $field, callable $named): void {
    expect($named)->toThrow(ASignerSaysNothing::class, sprintf('`%s`', $field));
})->with([
    'a blank key' => ['pem', static fn(): ASigner => ASigner::aKey('  ')],
    'a blank issuer' => ['issuer', static fn(): ASigner => ASigner::anIdentity('', 'repo:o/r')],
    'a blank subject' => ['subject', static fn(): ASigner => ASigner::anIdentity('https://issuer', ' ')],
]);

it('is the same key as another naming the same key or the same identity', function (): void {
    expect(ASigner::aKey('PEM')->is(ASigner::aKey(' PEM ')))->toBeTrue()
        ->and(ASigner::aKey('PEM')->is(ASigner::aKey('OTHER')))->toBeFalse()
        ->and(ASigner::anIdentity('i', 's')->is(ASigner::anIdentity('i', 's')))->toBeTrue()
        ->and(ASigner::anIdentity('i', 's')->is(ASigner::anIdentity('i', 't')))->toBeFalse()
        ->and(ASigner::anIdentity('i', 's')->is(ASigner::anIdentity('j', 's')))->toBeFalse()
        ->and(ASigner::aKey('s')->is(ASigner::anIdentity('i', 's')))->toBeFalse();
});
