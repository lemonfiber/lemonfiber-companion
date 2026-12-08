<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\ListingSubtitleLanguages;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Kernel\Api\WhatTheHouseReadsIn;
use Modules\Sdk\Api\HouseholdSubtitleLanguages;
use Modules\Sdk\Api\PinnedClients;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\Support\Fakes\AHouseThatNamesItsLanguages;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

afterEach(function (): void {
    MockClient::destroyGlobal();
});

function aHouseNamingItsLanguages(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('d', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('e', Fingerprint::CHARACTERS)),
    );
}

/**
 * The `subtitle-languages` envelope a stack answers with.
 *
 * @param  list<mixed>|null $languages the languages, or null to leave them out
 * @return array<string, mixed>
 */
function whatAHouseSaysOfItsLanguages(?array $languages = ['Dutch', 'English', 'Twi']): array
{
    return ['api_version' => 1, 'kind' => 'subtitle-languages', 'data' => $languages === null ? [] : ['languages' => $languages]];
}

function householdSubtitleLanguagesAnswering(MockResponse $answered): HouseholdSubtitleLanguages
{
    MockClient::destroyGlobal();
    MockClient::global([$answered]);

    return new HouseholdSubtitleLanguages(new PinnedClients());
}

function whatTheHouseSaidOfItsLanguages(WhatTheHouseReadsIn $answer): string
{
    return $answer->either(
        told: static fn(TheHousesSubtitleLanguages $languages): TheWordCarriedOut => new TheWordCarriedOut(implode(',', array_map(
            static fn(Language $language): string => sprintf('%s=%s', $language->value, $language->englishName()),
            iterator_to_array($languages, preserve_keys: false),
        ))),
        refused: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

/**
 * Both ways of asking, each set up to produce the same answer.
 *
 * @return array<string, Closure(): ListingSubtitleLanguages>
 */
function everyWayOfAskingForTheLanguages(MockResponse $answered, ?Obstacle $why = null): array
{
    return [
        'the fake' => static fn(): ListingSubtitleLanguages => $why instanceof Obstacle
            ? AHouseThatNamesItsLanguages::met($why)
            : AHouseThatNamesItsLanguages::naming('Dutch', 'English', 'Twi'),
        'the adapter' => static fn(): ListingSubtitleLanguages => householdSubtitleLanguagesAnswering($answered),
    ];
}

it('comes away with the household\'s subtitle languages in its order, each by its code and its name', function (): void {
    $said = [];

    foreach (everyWayOfAskingForTheLanguages(MockResponse::make((string) json_encode(whatAHouseSaysOfItsLanguages()))) as $which => $make) {
        $said[$which] = whatTheHouseSaidOfItsLanguages($make()->subtitleLanguagesOf(aHouseNamingItsLanguages(), Session::of('a-session-not-a-secret')));
    }

    expect($said['the adapter'])->toBe($said['the fake'])
        ->and($said['the fake'])->toBe('nl=Dutch,en=English,tw=Twi');
});

it('asks for the languages where the stack serves them', function (): void {
    householdSubtitleLanguagesAnswering(MockResponse::make((string) json_encode(whatAHouseSaysOfItsLanguages([]))))
        ->subtitleLanguagesOf(aHouseNamingItsLanguages(), Session::of('a-session-not-a-secret'));

    expect(MockClient::global()->getRecordedResponses()[0]->getPendingRequest()->getRequest()->resolveEndpoint())->toBe('/api/subtitles/languages');
});

it('tells a session that has ended from a stack that is not answering', function (): void {
    $table = [
        [MockResponse::make('{"error":"no"}', 401), Obstacle::of(KindOfObstacle::CredentialWasRefused)],
        [MockResponse::make('{"error":"gone"}', 500), Obstacle::of(KindOfObstacle::StackDidNotAnswer)],
        [MockResponse::make('not json at all'), Obstacle::of(KindOfObstacle::AnswerCouldNotBeRead)],
    ];

    foreach ($table as [$answered, $why]) {
        foreach (everyWayOfAskingForTheLanguages($answered, $why) as $which => $make) {
            expect(whatTheHouseSaidOfItsLanguages($make()->subtitleLanguagesOf(aHouseNamingItsLanguages(), Session::of('a-session-not-a-secret'))))
                ->toBe($why->kind()->value, sprintf('%s / %s', $which, $why->kind()->value));
        }
    }
});

it('refuses languages it cannot read, rather than offering none', function (?array $languages): void {
    /** @var list<mixed>|null $languages */
    expect(whatTheHouseSaidOfItsLanguages(householdSubtitleLanguagesAnswering(MockResponse::make((string) json_encode(whatAHouseSaysOfItsLanguages($languages))))
        ->subtitleLanguagesOf(aHouseNamingItsLanguages(), Session::of('a-session-not-a-secret'))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
})->with([
    'no languages' => [null],
    'a language that is not text' => [[7]],
]);

it('stands in for a stack with what the contract accepts', function (): void {
    expect(WhatTheContractAccepts::complaintsAbout('SubtitleLanguagesEnvelope', whatAHouseSaysOfItsLanguages()))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n");
});
