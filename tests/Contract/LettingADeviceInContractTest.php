<?php

declare(strict_types=1);

use Modules\Kernel\Api\ACodeADeviceShows;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowLettingADeviceInWent;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\LettingADeviceIn;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\WhetherTheDeviceMayPlay;
use Modules\Sdk\Api\PinnedClients;
use Modules\Sdk\Api\Welcomers;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;
use Tests\Support\Fakes\AHouseThatLetsDevicesIn;
use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

afterEach(function (): void {
    MockClient::destroyGlobal();
});

/** The house a member lets a device into. */
function aHouseToLetADeviceInto(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('a', Nonce::SHORTEST))),
        StackName::of('Home'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('f', Fingerprint::CHARACTERS)),
    );
}

/**
 * What the core answers a code with, changed where a case says.
 *
 * @param  array<mixed> $changed
 * @return array<string, mixed>
 */
function whatTheCoreSaidOfTheCode(array $changed = []): array
{
    return ['api_version' => 1, 'kind' => 'approval', 'data' => ['approved' => true, 'rehearsed' => false, ...$changed]];
}

/**
 * What the core refuses a code with where it let no device in.
 *
 * @return array<string, mixed>
 */
function aRefusalOfTheDevicesCode(): array
{
    return ['api_version' => 1, 'kind' => 'error', 'data' => [
        'code' => 'PLAY-22', 'severity' => 'warning', 'state' => 'actionable',
        'summary' => 'That code did not let a device in.', 'meaning' => 'No device was let in.',
        'remedies' => [['action' => 'Check the code the device shows and type it again']],
    ]];
}

/** The adapter, answered with these responses in order. */
function aWelcomerAnswered(MockResponse ...$answered): LettingADeviceIn
{
    MockClient::destroyGlobal();
    MockClient::global($answered);

    return new Welcomers(new PinnedClients(), SequencedEntropy::counting());
}

/** What letting the device showing this code in came to, as a line. */
function lettingTheDeviceIn(LettingADeviceIn $letting, string $code = '482913'): string
{
    return $letting->letIn(aHouseToLetADeviceInto(), Session::of('a-session-not-a-secret'), ACodeADeviceShows::typed($code))->either(
        answered: static fn(WhetherTheDeviceMayPlay $may): TheWordCarriedOut => new TheWordCarriedOut($may->value),
        refused: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->name),
    )->said;
}

it('reads whether the device may play, either way', function (): void {
    foreach ([true, false] as $approved) {
        $may = WhetherTheDeviceMayPlay::said($approved);
        $fake = AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::answered($may));
        $adapter = aWelcomerAnswered(MockResponse::make((string) json_encode(whatTheCoreSaidOfTheCode(['approved' => $approved]))));

        foreach (['the fake' => $fake, 'the adapter' => $adapter] as $which => $letting) {
            expect(lettingTheDeviceIn($letting))->toBe($may->value, $which);
        }
    }
});

it('sends the code as typed, without the space around it, to the action under a key of its own, and nobody by name', function (): void {
    $welcomers = aWelcomerAnswered(
        MockResponse::make((string) json_encode(whatTheCoreSaidOfTheCode())),
        MockResponse::make((string) json_encode(whatTheCoreSaidOfTheCode())),
    );

    lettingTheDeviceIn($welcomers, ' 482913 ');
    lettingTheDeviceIn($welcomers, '482913');

    [$first, $again] = array_map(
        static fn(Response $recorded): array => [
            'to' => $recorded->getPendingRequest()->getRequest()->resolveEndpoint(),
            'body' => $recorded->getPendingRequest()->body()?->all(),
            'key' => $recorded->getPendingRequest()->headers()->get('Idempotency-Key'),
        ],
        MockClient::global()->getRecordedResponses(),
    );

    expect($first['to'])->toBe('/api/actions/device-approve')
        ->and($first['body'])->toBe(['code' => '482913'])
        ->and($again['body'])->toBe(['code' => '482913'])
        ->and($first['key'])->not->toBeEmpty()
        ->and($first['key'])->not->toBe($again['key']);
});

it('comes away with the obstacle, in the core\'s words where it gave any, where the core let no device in', function (): void {
    $went = aWelcomerAnswered(MockResponse::make((string) json_encode(aRefusalOfTheDevicesCode()), 422))
        ->letIn(aHouseToLetADeviceInto(), Session::of('a-session-not-a-secret'), ACodeADeviceShows::typed('000000'));

    expect($went->either(
        answered: static fn(): TheWordCarriedOut => new TheWordCarriedOut('answered'),
        refused: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->whatTheHouseholdWasTold()->sentence()),
    )->said)->toBe('That code did not let a device in.');

    foreach ([[MockResponse::make('{"error":"no"}', 401), KindOfObstacle::CredentialWasRefused], [MockResponse::make('not json at all'), KindOfObstacle::AnswerCouldNotBeRead]] as [$answered, $kind]) {
        expect(lettingTheDeviceIn(aWelcomerAnswered($answered)))->toBe($kind->name);
    }
});

it('an answer this app cannot read is an answer it could not read, never a device let in', function (array $changed): void {
    expect(lettingTheDeviceIn(aWelcomerAnswered(MockResponse::make((string) json_encode(whatTheCoreSaidOfTheCode($changed))))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->name);
})->with([
    'no saying whether it may play' => [['approved' => null]],
    'a word where a yes or no belongs' => [['approved' => 'yes']],
]);

it('stands in for a stack with payloads the contract would accept', function (): void {
    expect(WhatTheContractAccepts::complaintsAbout('ApprovalEnvelope', whatTheCoreSaidOfTheCode()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n")
        ->and(WhatTheContractAccepts::complaintsAbout('ErrorEnvelope', aRefusalOfTheDevicesCode()))
        ->toBe([], "The refusal this suite stands in for a stack with is not one a stack would send.\n");
});
