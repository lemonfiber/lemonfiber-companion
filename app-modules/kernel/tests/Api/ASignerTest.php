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
        identity: static fn(string $issuer, string $subject, string $repository): TheWordCarriedOut => new TheWordCarriedOut(sprintf('identity %s by %s in %s', $subject, $issuer, $repository)),
    )->said;
}

it('carries a pasted key whole, trimmed, and an identity as its issuer, subject and repository', function (): void {
    expect(whatTheKeySays(ASigner::aKey("  PEM\n")))->toBe('key PEM')
        ->and(whatTheKeySays(ASigner::anIdentity(' https://token.actions.githubusercontent.com ', ' repo:o/r ', ' o/r ')))->toBe('identity repo:o/r by https://token.actions.githubusercontent.com in o/r');
});

it('refuses a blank key, issuer, subject or repository', function (string $field, callable $named): void {
    expect($named)->toThrow(ASignerSaysNothing::class, sprintf('`%s`', $field));
})->with([
    'a blank key' => ['pem', static fn(): ASigner => ASigner::aKey('  ')],
    'a blank issuer' => ['issuer', static fn(): ASigner => ASigner::anIdentity('', 'repo:o/r', 'o/r')],
    'a blank subject' => ['subject', static fn(): ASigner => ASigner::anIdentity('https://issuer', ' ', 'o/r')],
    'a blank repository' => ['repository', static fn(): ASigner => ASigner::anIdentity('https://issuer', 'repo:o/r', ' ')],
]);

it('is the same key as another naming the same key or the same identity', function (): void {
    expect(ASigner::aKey('PEM')->is(ASigner::aKey(' PEM ')))->toBeTrue()
        ->and(ASigner::aKey('PEM')->is(ASigner::aKey('OTHER')))->toBeFalse()
        ->and(ASigner::anIdentity('i', 's', 'r')->is(ASigner::anIdentity('i', 's', 'r')))->toBeTrue()
        ->and(ASigner::anIdentity('i', 's', 'r')->is(ASigner::anIdentity('i', 't', 'r')))->toBeFalse()
        ->and(ASigner::anIdentity('i', 's', 'r')->is(ASigner::anIdentity('j', 's', 'r')))->toBeFalse()
        ->and(ASigner::anIdentity('i', 's', 'r')->is(ASigner::anIdentity('i', 's', 'q')))->toBeFalse()
        ->and(ASigner::aKey('s')->is(ASigner::anIdentity('i', 's', 'r')))->toBeFalse();
});
