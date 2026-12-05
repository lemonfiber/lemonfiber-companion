<?php

declare(strict_types=1);

namespace Modules\Sdk\Tests\Api;

use function afterEach;
use function expect;
use function is_array;
use function it;
use function json_encode;

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AgainstThePins;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowServicesTookIt;
use Modules\Kernel\Api\HowTheNotesStand;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\Releases;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\Services;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TakingAnUpdate;
use Modules\Kernel\Api\TheStackEdits;
use Modules\Kernel\Api\Underway;
use Modules\Kernel\Api\Upkeep;
use Modules\Sdk\Api\PinnedClients;
use Modules\Sdk\Api\Upkeepers;
use RuntimeException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

use function str_repeat;

use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

/**
 * What the adapter puts on the wire, and what it does with an answer it cannot use.
 *
 * `KeepingCurrentContractTest` runs both implementations against the same
 * assertions, and a fake dials nothing — so the path, the argument, and every
 * way a real conversation can fail have nowhere to be checked there.
 *
 * **The argument matters as much as the path.** This endpoint serves two
 * readings and answers a request naming neither in prose rather than with an
 * envelope, so a call that forgot to say which one it wants fails as *the stack
 * did not answer* — which is true and useless, and points at the machine
 * instead of at the request.
 */
afterEach(function (): void {
    MockClient::destroyGlobal();
});

/** The stack whose upkeep these are asked of. */
function theStackWhoseUpkeepTheAdapterAsksAfter(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('d', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('c', Fingerprint::CHARACTERS)),
    );
}

/** The adapter, answering with whatever a case says. */
function theUpkeepAdapterAnswering(MockResponse ...$answers): Upkeepers
{
    MockClient::destroyGlobal();
    MockClient::global($answers);

    return new Upkeepers(new PinnedClients(), SequencedEntropy::counting());
}

/** What the reading turned out to be, as a word a case can compare. */
function whatTheAdapterMade(MockResponse $answer): string
{
    return theUpkeepAdapterAnswering($answer)->standing(
        theStackWhoseUpkeepTheAdapterAsksAfter(),
        Session::of('a-session-not-a-secret'),
    )->either(
        // A reading that came through is not what any case here is about, and
        // is named so that one meaning to assert an obstacle cannot pass by
        // meeting a payload it could read.
        stands: static fn(): TheWordCarriedOut => new TheWordCarriedOut('a reading'),
        met: static fn(Obstacle $why): TheWordCarriedOut
            => new TheWordCarriedOut($why->kind()->name),
    )->said;
}

/** The update a reading offered, moving two services. */
function theUpdateTheAdapterIsHanded(): TakingAnUpdate
{
    return TakingAnUpdate::offeredBy(Upkeep::reported(
        AgainstThePins::UpdatesAvailable,
        Releases::none(),
        Services::these(ServiceId::called('jellyfin'), ServiceId::called('sonarr')),
        Services::none(),
        HowServicesTookIt::none(),
        HowTheNotesStand::Current,
        TheStackEdits::none(),
    ));
}

/** The same for the verb, which answers a different type. */
function whatTakingItMade(MockResponse $answer): Underway
{
    return theUpkeepAdapterAnswering($answer)->take(
        theStackWhoseUpkeepTheAdapterAsksAfter(),
        Session::of('a-session-not-a-secret'),
        theUpdateTheAdapterIsHanded(),
    );
}

/**
 * The payload a stack sends where it took an update on.
 *
 * Both fields, because the contract requires both. A `job` payload short of
 * its `action` is a sample of an acknowledgement no stack sends, and a reader
 * tested only against it has been tested against nothing.
 *
 * @return array<string, mixed>
 */
function whatAStackTakingAnUpdateSends(): array
{
    return [
        'api_version' => 1,
        'kind' => 'job',
        'data' => ['action' => 'update', 'job' => 'an-update'],
    ];
}

/** What the far end would say to a taking. */
function aTakingWasStarted(): MockResponse
{
    return MockResponse::make((string) json_encode(whatAStackTakingAnUpdateSends()));
}

/**
 * The request the adapter actually sent, asking after upkeep.
 *
 * The mock is made here and held, rather than through the helper above: that
 * one replaces the global client, so a handle taken before it is a handle to a
 * client nothing dialled.
 */
function whatWasSentAskingAfterUpkeep(): PendingRequest
{
    MockClient::destroyGlobal();
    $mock = MockClient::global([MockResponse::make('not an envelope at all')]);

    new Upkeepers(new PinnedClients(), SequencedEntropy::counting())->standing(
        theStackWhoseUpkeepTheAdapterAsksAfter(),
        Session::of('a-session-not-a-secret'),
    );

    $sent = $mock->getLastPendingRequest();

    // Raised rather than expected, for the reason {@see whatWasSentSaying()}
    // gives: a case that asserted about a request nobody sent would pass on an
    // adapter that had stopped sending one.
    if (! $sent instanceof PendingRequest) {
        throw new RuntimeException('The adapter sent nothing, so this case read nothing.');
    }

    return $sent;
}

it('says which of the two readings it wants', function (): void {
    // The endpoint serves what is running and where this copy of lemonfiber
    // stands. A request naming neither is answered in prose, so this is the
    // difference between a screen and an obstacle.
    $sent = whatWasSentAskingAfterUpkeep()->query()->all();

    expect($sent)->toHaveKey('what')
        ->and($sent['what'])->toBe('stack');
});

it('tells a credential that was refused from a stack that is not answering', function (): void {
    $table = [
        [MockResponse::make('{"error":"no"}', 401), Obstacle::of(KindOfObstacle::CredentialWasRefused)],
        [MockResponse::make('{"error":"gone"}', 500), Obstacle::of(KindOfObstacle::StackDidNotAnswer)],
    ];

    foreach ($table as [$answered, $why]) {
        expect(whatTheAdapterMade($answered))->toBe($why->kind()->name);
    }
});

it('a payload this side cannot read is an obstacle, not an exception', function (): void {
    // The case the fake cannot be asked about, because it has no payload to be
    // short of. An operator meets the same thing either way: the stack said
    // something, and this app cannot act on it.
    // Payloads no stack would send, which is the whole of what this asks: each
    // is a different way for the far end to answer with something this side
    // cannot act on, and the operator meets the same thing every time.
    $unreadable = [
        'not an envelope at all',
        (string) json_encode(anEnvelopeOfTheWrongKind()),
        (string) json_encode(anUpdateNobodyCanRead()),
        (string) json_encode(anUpdateWhoseChangelogNobodyCanRead()),
    ];

    foreach ($unreadable as $said) {
        expect(whatTheAdapterMade(MockResponse::make($said)))->toEqual(KindOfObstacle::AnswerCouldNotBeRead->name);
    }
});

it('confirms the update and names no services the action would refuse', function (): void {
    // Unconfirmed, the stack's `update` action only says what would change, so
    // a yes that did not say `confirm` would start nothing. The action narrows
    // to one `service`, and confirmed with none it moves every service it did
    // not refuse — the ones the confirmation named.
    MockClient::destroyGlobal();
    $mock = MockClient::global([aTakingWasStarted()]);

    new Upkeepers(new PinnedClients(), SequencedEntropy::counting())->take(
        theStackWhoseUpkeepTheAdapterAsksAfter(),
        Session::of('a-session-not-a-secret'),
        theUpdateTheAdapterIsHanded(),
    );

    expect(whatWasSentAgreeing($mock))->toBe(['wait' => false, 'service' => null, 'offer' => null, 'confirm' => true, 'approved' => []]);
});

it('carries every shape approved apart from the offer with the update taken, as the stack spells each', function (): void {
    MockClient::destroyGlobal();
    $mock = MockClient::global([aTakingWasStarted()]);

    new Upkeepers(new PinnedClients(), SequencedEntropy::counting())->take(
        theStackWhoseUpkeepTheAdapterAsksAfter(),
        Session::of('a-session-not-a-secret'),
        theUpdateTheAdapterIsHanded()->approving(PluginLines::under('approved', 'egress-guard@gluetun')),
    );

    expect(whatWasSentAgreeing($mock))->toBe(['wait' => false, 'service' => null, 'offer' => null, 'confirm' => true, 'approved' => ['egress-guard@gluetun']]);
});

it('carries the agreement through to the job the stack started', function (): void {
    // The started arm, named by the job the stack handed back, so a case
    // meaning to assert an evening is under way cannot pass by meeting an
    // obstacle whose name happens to match.
    expect(whatBecameOfTheTaking(whatTakingItMade(aTakingWasStarted())))->toBe('an-update');
});

it('a refused taking is told apart from a stack that did not answer', function (): void {
    // The verb's own arms. They are separate code from the reading's, and a
    // refusal reaching an operator under the wrong headline sends them to reset
    // a credential that is working.
    $refused = whatTakingItMade(MockResponse::make('{"error":"no"}', 401));
    $silent = whatTakingItMade(MockResponse::make('{"error":"gone"}', 500));

    expect(whatBecameOfTheTaking($refused))->toEqual(KindOfObstacle::CredentialWasRefused->name)
        ->and(whatBecameOfTheTaking($silent))->toEqual(KindOfObstacle::StackDidNotAnswer->name);
});

it('an acknowledgement this side cannot read is an obstacle too', function (): void {
    // The stack started something and this app cannot say what. Reported as an
    // obstacle rather than thrown, because the operator's question is whether
    // the evening is under way and the honest answer is that it is not known.
    $unreadable = whatTakingItMade(MockResponse::make(
        (string) json_encode(['api_version' => 1, 'kind' => 'job', 'data' => []]),
    ));

    expect(whatBecameOfTheTaking($unreadable))->toEqual(KindOfObstacle::AnswerCouldNotBeRead->name);
});

/**
 * The body a taking actually put on the wire.
 *
 * @return array<mixed>
 */
function whatWasSentAgreeing(MockClient $mock): array
{
    $sent = $mock->getLastPendingRequest();

    if (! $sent instanceof PendingRequest) {
        throw new RuntimeException('The adapter sent nothing, so this case read nothing.');
    }

    $body = $sent->body()?->all();

    return is_array($body) ? $body : [];
}

/**
 * An envelope answering about something else entirely.
 *
 * @return array<string, mixed>
 */
function anEnvelopeOfTheWrongKind(): array
{
    return ['api_version' => 1, 'kind' => 'status', 'data' => []];
}

/**
 * An `update` envelope whose state is a word this side has no case for.
 *
 * @return array<string, mixed>
 */
function anUpdateNobodyCanRead(): array
{
    return ['api_version' => 1, 'kind' => 'update', 'data' => ['state' => 'nearly']];
}

/**
 * An `update` envelope whose pins are readable and whose changelog is not.
 *
 * The shared reader's refusal, which the adapter has to catch beside its own.
 *
 * @return array<string, mixed>
 */
function anUpdateWhoseChangelogNobodyCanRead(): array
{
    return ['api_version' => 1, 'kind' => 'update', 'data' => [
        'state' => 'current',
        'changelog' => ['state' => 'current', 'releases' => 'two', 'requirements' => []],
    ]];
}

/** What became of a taking, as a word a case can compare. */
function whatBecameOfTheTaking(Underway $underway): string
{
    return $underway->either(
        started: static fn(Job $job): TheWordCarriedOut
            => new TheWordCarriedOut($job->shown()),
        met: static fn(Obstacle $why): TheWordCarriedOut
            => new TheWordCarriedOut($why->kind()->name),
    )->said;
}

it('stands in for a stack with a payload the contract would accept', function (): void {
    // Only the acknowledgement. The two above it are payloads a stack cannot
    // send, deliberately — they are what this suite exists to watch the adapter
    // refuse, and holding them to the contract would be asking them to stop
    // being the thing under test.
    expect(WhatTheContractAccepts::complaintsAbout('JobEnvelope', whatAStackTakingAnUpdateSends()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n");
});
