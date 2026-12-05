<?php

declare(strict_types=1);

namespace Modules\Sdk\Tests\Api;

use function afterEach;

use Closure;

use function expect;
use function is_string;
use function it;
use function json_encode;

use Lemonfiber\Sdk\Contract\Api;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AgreedTo;
use Modules\Kernel\Api\AnOffer;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\Form;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\WhatToDoWithIt;
use Modules\Sdk\Api\PinnedClients;
use Modules\Sdk\Api\Supervisors;
use RuntimeException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

use function sprintf;
use function str_repeat;

use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\WhatTheContractAccepts;

/**
 * What the adapter puts on the wire, which the contract cannot ask about.
 *
 * `SupervisingContractTest` runs both implementations against the same
 * assertions, and a fake dials nothing — so the path an action is asked for at
 * and the argument it carries have nowhere to be checked there. They are
 * checked here, and they are worth checking: reaching the right endpoint at all
 * rests on the path, and the argument is the difference between stopping one
 * service and stopping the form it belongs to.
 */
afterEach(function (): void {
    MockClient::destroyGlobal();
});

/** The stack these are asked of. */
function theSupervisedStack(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('e', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('f', Fingerprint::CHARACTERS)),
    );
}

/**
 * The payload a stack sends when it takes a verb on.
 *
 * Separate from the response so the rule at the foot of this file reads the
 * same array the adapter is given. A fixture checked in one place and sent in
 * another is a fixture that can drift from itself.
 *
 * @return array<string, mixed>
 */
function whatAStackTakingAVerbSends(): array
{
    return ['api_version' => 1, 'kind' => 'job', 'data' => ['action' => 'down', 'job' => 'a-job']];
}

/**
 * The payload a stack sends where it is running nothing at all.
 *
 * Nothing running and every field present, which are different facts: the empty
 * lists are what this case is about, and `disturbs` and `undeclared` are what
 * every stack sends whether or not anything is running. A fixture short of them
 * is a sample of a payload no stack sends, and the reader that gets written
 * against it next would be written against a shape that does not exist.
 *
 * @return array<string, mixed>
 */
function whatAStackRunningNothingSends(): array
{
    return [
        'api_version' => 1,
        'kind' => 'status',
        'data' => [
            'condition' => 'inactive',
            'disturbs' => [
                'restarting' => ['bound' => 'bounded', 'seconds' => 30],
                'starting' => ['bound' => 'bounded', 'seconds' => 45],
                'stopping' => ['bound' => 'bounded', 'seconds' => 20],
                'stopping_after_downloads' => ['bound' => 'open-ended', 'until' => 'downloads'],
                'switching' => ['bound' => 'bounded', 'seconds' => 60],
                'fetching' => ['bound' => 'bounded', 'seconds' => 1800],
            ],
            'active_forms' => [],
            'filtered' => [],
            'forms' => [],
            'services' => [],
            'scheduled' => [],
            'undeclared' => [],
            'waiting' => [],
        ],
    ];
}

/**
 * The payload a stack sends when asked which forms it declares.
 *
 * @return array<string, mixed>
 */
function whatAStackDeclaringFormsSends(): array
{
    return [
        'api_version' => 1,
        'kind' => 'forms',
        'data' => ['forms' => [[
            'id' => 'library',
            'name' => 'Library',
            'description' => 'Serve what exists. Requires no third-party accounts.',
            'composable' => true,
        ]]],
    ];
}

/** What a stack answers a verb with. */
function anAcknowledgement(): MockResponse
{
    return MockResponse::make((string) json_encode(whatAStackTakingAVerbSends()));
}

/** The request the adapter actually sent, having said that. */
function whatWasSentSaying(AgreedTo $agreed): PendingRequest
{
    MockClient::destroyGlobal();
    $mock = MockClient::global([anAcknowledgement()]);

    new Supervisors(new PinnedClients(), SequencedEntropy::counting())->told(
        theSupervisedStack(),
        Session::of('a-session-not-a-secret'),
        $agreed,
    );

    $sent = $mock->getLastPendingRequest();

    // Raised rather than expected, so the type is narrowed for whoever reads
    // it next: a case that asserted about a request nobody sent would pass on
    // an adapter that had stopped sending one.
    if (! $sent instanceof PendingRequest) {
        throw new RuntimeException('The adapter sent nothing, so this case read nothing.');
    }

    return $sent;
}

/**
 * A stop, which is the verb these cases say when the verb is not the subject.
 */
function aStopOfOneService(): AgreedTo
{
    return AgreedTo::theService(WhatToDoWithIt::Stop, ServiceId::called('sonarr'));
}

/**
 * The key one attempt travelled under.
 *
 * Raised rather than expected where there is none, for the reason
 * {@see whatWasSentSaying()} raises: a case comparing two absent keys would
 * find them equal and report that nothing was reused.
 */
function theKeyIn(?PendingRequest $sent): string
{
    $key = $sent?->headers()->get(Api::IDEMPOTENCY_HEADER);

    if (! is_string($key) || $key === '') {
        throw new RuntimeException('That attempt named no key, so this case read nothing.');
    }

    return $key;
}

/**
 * The key each of several attempts travelled under, through one adapter.
 *
 * One {@see Supervisors} for all of them deliberately. Building a fresh one per
 * attempt would make every key different by construction and prove nothing
 * about the object a screen actually holds, which is bound once and told many
 * times.
 *
 * @param list<MockResponse> $answers
 *
 * @return list<string>
 */
function theKeysOfAttemptsAnswered(array $answers): array
{
    MockClient::destroyGlobal();
    $mock = MockClient::global($answers);

    $supervisors = new Supervisors(new PinnedClients(), SequencedEntropy::counting());
    $keys = [];

    foreach ($answers as $ignored) {
        $supervisors->told(theSupervisedStack(), Session::of('a-session-not-a-secret'), aStopOfOneService());

        $keys[] = theKeyIn($mock->getLastPendingRequest());
    }

    return $keys;
}

it('names the attempt in the header, and not in what the action takes', function (): void {
    $sent = whatWasSentSaying(aStopOfOneService());

    // Compared against what `Entropy` would hand out first, so this says where
    // the name came from as well as that there was one. A key built out of
    // anything this side already knows — the stack, the verb, the service — is
    // the same key on every attempt at the same thing, which is the shape that
    // reads as correct and replays.
    //
    // The body stays the action's arguments. That surface reads them against
    // the closed list the action offers and refuses a field it does not name,
    // so a key put there would turn every verb into a refusal.
    expect($sent->headers()->get(Api::IDEMPOTENCY_HEADER))
        ->toBe(SequencedEntropy::counting()->nonce()->shown())
        ->and($sent->body()?->all())->toBe(['forms' => [], 'services' => ['sonarr'], 'wait' => false]);
});

it('a second attempt is a second name, through the same adapter', function (): void {
    // The requirement's load-bearing half. A key that is minted once and held
    // makes the second verb a re-send of the first, which is the one thing a
    // key exists to stop being possible.
    [$first, $second] = theKeysOfAttemptsAnswered([anAcknowledgement(), anAcknowledgement()]);

    expect($second)->not->toBe($first);
});

it('an attempt that was refused is not tried again under its own name', function (): void {
    // The reconnection case, which is where holding a key looks kindest. The
    // first attempt does not reach the stack; the operator presses again, and
    // that is a new attempt rather than a replay of one nobody can see the
    // moment of any more.
    [$refused, $again] = theKeysOfAttemptsAnswered([
        MockResponse::make('the stack could not be reached', 503),
        anAcknowledgement(),
    ]);

    expect($again)->not->toBe($refused);
});

it('asks for a verb at the path the SDK composes for it', function (): void {
    $sent = whatWasSentSaying(AgreedTo::theService(WhatToDoWithIt::Stop, ServiceId::called('sonarr')));

    // `down`, not `stop`. The value is lemonfiber's word for the verb, and a
    // name that surface does not offer would be refused by name — which is the
    // failure this case exists to have happen here rather than on a phone.
    expect($sent->getUrl())->toEndWith('/api/actions/down');
});

it('names one service under `services`, and no form', function (): void {
    $sent = whatWasSentSaying(AgreedTo::theService(WhatToDoWithIt::Stop, ServiceId::called('sonarr')));

    expect($sent->body()?->all())->toBe(['forms' => [], 'services' => ['sonarr'], 'wait' => false]);
});

it('names a whole form under `forms`, and no service', function (): void {
    // The two are different requests on that surface rather than one with an
    // option, so a form's name sent as a service's would stop nothing and
    // report that it had.
    $sent = whatWasSentSaying(AgreedTo::theForm(WhatToDoWithIt::Restart, Form::called('downloads')));

    expect($sent->getUrl())->toEndWith('/api/actions/restart');
    expect($sent->body()?->all())->toBe(['forms' => ['downloads'], 'services' => [], 'offer' => null]);
});

it('carries the offer a start of a form named back with its yes, and none with a start of one service', function (): void {
    $form = whatWasSentSaying(AgreedTo::theForm(WhatToDoWithIt::Start, Form::called('library'))->quoting(AnOffer::named('the-installs-offer')));
    $service = whatWasSentSaying(AgreedTo::theService(WhatToDoWithIt::Start, ServiceId::called('sonarr'))->quoting(AnOffer::named('the-installs-offer')));

    expect($form->body()?->all())->toBe(['forms' => ['library'], 'services' => [], 'offer' => 'the-installs-offer', 'approved' => []])
        ->and($service->body()?->all())->toBe(['forms' => [], 'services' => ['sonarr'], 'offer' => null, 'approved' => []]);
});

it('carries every shape approved apart from the offer with the yes to a start, as the stack spells each', function (): void {
    $sent = whatWasSentSaying(AgreedTo::theForm(WhatToDoWithIt::Start, Form::called('library'))->quoting(AnOffer::named('the-installs-offer'))->approving(PluginLines::under('approved', 'egress-guard@gluetun', 'render@tdarr')));

    expect($sent->body()?->all())->toBe(['forms' => ['library'], 'services' => [], 'offer' => 'the-installs-offer', 'approved' => ['egress-guard@gluetun', 'render@tdarr']]);
});

it('asks for a start at the same door as a stop', function (): void {
    $sent = whatWasSentSaying(AgreedTo::theForm(WhatToDoWithIt::Start, Form::called('media')));

    expect($sent->getUrl())->toEndWith('/api/actions/up');
});

/**
 * Every address one reading asked, in order.
 *
 * @param Closure(Supervisors): mixed $reading
 * @param list<MockResponse>          $answers
 *
 * @return list<string>
 */
function whatOneReadingAsked(Closure $reading, array $answers): array
{
    MockClient::destroyGlobal();
    $mock = MockClient::global($answers);

    $reading(new Supervisors(new PinnedClients(), SequencedEntropy::counting()));

    $asked = [];

    foreach ($mock->getRecordedResponses() as $response) {
        $asked[] = $response->getPendingRequest()->getUrl();
    }

    return $asked;
}

it('reads what is running at its own endpoint and nothing else', function (): void {
    $asked = whatOneReadingAsked(
        static fn(Supervisors $supervisors): mixed => $supervisors->running(theSupervisedStack(), Session::of('a-session-not-a-secret')),
        [MockResponse::make((string) json_encode(whatAStackRunningNothingSends()))],
    );

    expect($asked)->toHaveCount(1)
        ->and($asked[0])->toEndWith(Api::STATUS_ENDPOINT);
});

it('reads the forms the stack declares where it lists them, and nowhere else', function (): void {
    // The status envelope's `forms` are the forms that reading asked about —
    // none — so the forms a verb can be asked for by are read where the stack
    // lists them.
    $asked = whatOneReadingAsked(
        static fn(Supervisors $supervisors): mixed => $supervisors->formsOn(theSupervisedStack(), Session::of('a-session-not-a-secret')),
        [MockResponse::make((string) json_encode(whatAStackDeclaringFormsSends()))],
    );

    expect($asked)->toHaveCount(1)
        ->and($asked[0])->toEndWith(Api::FORMS_ENDPOINT);
});

it('asks after a verb by the name its handle carries, and carries no key', function (): void {
    // A read of work already named: a key on it would be a key a caller could
    // replay, and nothing here changes a stack.
    MockClient::destroyGlobal();
    $mock = MockClient::global([MockResponse::make('{"error":"no such job"}', 404)]);

    new Supervisors(new PinnedClients(), SequencedEntropy::counting())->whatBecameOf(theSupervisedStack(), Session::of('a-session-not-a-secret'), Job::named('a-restart'));

    $sent = $mock->getLastPendingRequest();

    expect($sent?->getUrl())->toEndWith('/api/jobs/a-restart')
        ->and($sent?->headers()->get(Api::IDEMPOTENCY_HEADER))->toBeNull();
});

it('stands in for a stack with payloads the contract would accept', function (): void {
    $payloads = [
        'the handle' => ['JobEnvelope', whatAStackTakingAVerbSends()],
        'the listing' => ['StatusEnvelope', whatAStackRunningNothingSends()],
        'the forms' => ['FormsEnvelope', whatAStackDeclaringFormsSends()],
    ];

    foreach ($payloads as $which => [$envelope, $payload]) {
        expect(WhatTheContractAccepts::complaintsAbout($envelope, $payload))->toBe(
            [],
            sprintf("The payload this suite stands in for a stack with is not one a stack would send: %s.\n", $which),
        );
    }
});
