<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\AFormatScored;
use Modules\Kernel\Api\AReleaseToExplain;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowAScoreStands;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\NotAReleaseToExplain;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheAutomations;
use Modules\Kernel\Api\TheFormatsScored;
use Modules\Kernel\Api\TheScoreExplained;
use Modules\Kernel\Api\WatchingTheAutomations;
use Modules\Kernel\Api\WhatTheScoreCameTo;
use Modules\Kernel\Api\WhoScoresIt;
use Modules\Sdk\Api\Automators;
use Modules\Sdk\Api\PinnedClients;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Tests\Support\Fakes\AStackThatRunsAutomations;
use Tests\Support\Fakes\SequencedEntropy;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheContractAccepts;

afterEach(function (): void {
    MockClient::destroyGlobal();
});

function aStackThatScoresReleases(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('c', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.42:8443'),
        Fingerprint::of(str_repeat('d', Fingerprint::CHARACTERS)),
    );
}

/**
 * The quality envelope a read asked with a release answers with, the release's score explained in it.
 *
 * @param  array<string, mixed>|null $explained
 * @return array<string, mixed>
 */
function whatAStackSaysOfAReleasesScore(?array $explained = []): array
{
    $data = [
        'choices' => [],
        'customised' => false,
        'disposition' => 'shown',
        'offered' => ['formats' => [], 'media_types' => ['tv', 'movies'], 'presets' => []],
        'rehearsed' => false,
    ];

    if ($explained !== null) {
        $data['explained'] = [
            'release' => 'Sintel.2010.1080p.BluRay.x265',
            'media_type' => 'movies',
            'curator' => 'radarr',
            'profile' => 'Balanced',
            'minimum' => 10,
            'cutoff' => 150,
            'formats' => [['format' => 'x265', 'score' => 100], ['format' => 'BluRay', 'score' => 25]],
            'total' => 125,
            'standing' => 'taken',
            ...$explained,
        ];
    }

    return ['api_version' => 1, 'kind' => 'quality', 'data' => $data];
}

/** What both implementations answer with: the release above, as `radarr` scores it under `Balanced`. */
function theSameScore(): WhatTheScoreCameTo
{
    return WhatTheScoreCameTo::explained(TheScoreExplained::of(
        'Sintel.2010.1080p.BluRay.x265',
        'movies',
        WhoScoresIt::profiled('radarr', 'Balanced', 10, 150),
        TheFormatsScored::these(AFormatScored::of('x265', 100), AFormatScored::of('BluRay', 25)),
        125,
        HowAScoreStands::Taken,
        '',
    ));
}

function aScoreSaid(WhatTheScoreCameTo $came): string
{
    return $came->either(
        said: static fn(TheScoreExplained $explained): TheWordCarriedOut => new TheWordCarriedOut(sprintf(
            '%s as %s by %s: %s total %d %s why %s',
            $explained->release(),
            $explained->mediaType(),
            $explained->scorer()->either(
                profiled: static fn(string $curator, string $profile, int $minimum, int $cutoff): TheWordCarriedOut => new TheWordCarriedOut(sprintf('%s/%s %d..%d', $curator, $profile, $minimum, $cutoff)),
                unprofiled: static fn(string $curator): TheWordCarriedOut => new TheWordCarriedOut(sprintf('%s unprofiled', $curator)),
                noCurator: static fn(): TheWordCarriedOut => new TheWordCarriedOut('no curator'),
            )->said,
            implode(',', array_map(
                static fn(AFormatScored $format): string => sprintf('%s=%d', $format->format(), $format->score()),
                iterator_to_array($explained->formats(), preserve_keys: false),
            )),
            $explained->total(),
            $explained->stands()->value,
            $explained->why(),
        )),
        met: static fn(Obstacle $why): TheWordCarriedOut => new TheWordCarriedOut($why->kind()->value),
    )->said;
}

function automatorsExplaining(MockResponse ...$answered): Automators
{
    MockClient::destroyGlobal();
    MockClient::global($answered);

    return new Automators(new PinnedClients(), SequencedEntropy::counting());
}

function explainedBy(WatchingTheAutomations $asking): string
{
    return aScoreSaid($asking->explain(aStackThatScoresReleases(), Session::of('a-session-not-a-secret'), AReleaseToExplain::of('Sintel.2010.1080p.BluRay.x265', KindOfTitle::Film)));
}

it('comes away with the release, who scores it, each format with its score, the total and where it stands', function (): void {
    $adapter = automatorsExplaining(MockResponse::make((string) json_encode(whatAStackSaysOfAReleasesScore())));
    $fake = AStackThatRunsAutomations::with(TheAutomations::these())->explaining(theSameScore());

    $said = explainedBy($fake);

    expect(explainedBy($adapter))->toBe($said)
        ->and($said)->toBe('Sintel.2010.1080p.BluRay.x265 as movies by radarr/Balanced 10..150: x265=100,BluRay=25 total 125 taken why ')
        ->and($fake->asked())->toBe(['explain Sintel.2010.1080p.BluRay.x265 as movies']);
});

it('asks the quality read with the title and the kind of media as the contract names them', function (): void {
    explainedBy(automatorsExplaining(MockResponse::make((string) json_encode(whatAStackSaysOfAReleasesScore()))));

    $asked = MockClient::global()->getRecordedResponses()[0]->getPendingRequest();

    expect($asked->getRequest()->resolveEndpoint())->toBe('/api/quality')
        ->and($asked->query()->all())->toBe(['release' => 'Sintel.2010.1080p.BluRay.x265', 'media_type' => 'movies']);
});

it('reads a release no profile scores, and one no curator was asked about, with why', function (array $explained, string $said): void {
    /** @var array<string, mixed> $explained */
    expect(explainedBy(automatorsExplaining(MockResponse::make((string) json_encode(whatAStackSaysOfAReleasesScore($explained))))))->toBe($said);
})->with([
    'no profile' => [
        ['profile' => null, 'minimum' => null, 'cutoff' => null, 'total' => 0, 'standing' => 'unprofiled', 'why' => 'no quality profile matches the movie'],
        'Sintel.2010.1080p.BluRay.x265 as movies by radarr unprofiled: x265=100,BluRay=25 total 0 unprofiled why no quality profile matches the movie',
    ],
    'no curator' => [
        ['curator' => null, 'profile' => null, 'minimum' => null, 'cutoff' => null, 'formats' => [], 'total' => 0, 'standing' => 'unknown', 'why' => 'radarr did not answer'],
        'Sintel.2010.1080p.BluRay.x265 as movies by no curator:  total 0 unknown why radarr did not answer',
    ],
    'below the minimum' => [
        ['formats' => [['format' => 'x264', 'score' => -50]], 'total' => -50, 'standing' => 'below-minimum'],
        'Sintel.2010.1080p.BluRay.x265 as movies by radarr/Balanced 10..150: x264=-50 total -50 below-minimum why ',
    ],
    'at the cutoff' => [
        ['formats' => [['format' => 'Remux', 'score' => 150]], 'total' => 150, 'standing' => 'at-cutoff'],
        'Sintel.2010.1080p.BluRay.x265 as movies by radarr/Balanced 10..150: Remux=150 total 150 at-cutoff why ',
    ],
]);

it('refuses a score it cannot read, rather than drawing an unscored release as scored', function (array $explained): void {
    /** @var array<string, mixed> $explained */
    expect(explainedBy(automatorsExplaining(MockResponse::make((string) json_encode(whatAStackSaysOfAReleasesScore($explained))))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
})->with([
    'a standing it has no case for' => [['standing' => 'fine']],
    'no standing' => [['standing' => null]],
    'no total' => [['total' => null]],
    'no release' => [['release' => null]],
    'no kind of media' => [['media_type' => null]],
    'no formats' => [['formats' => null]],
    'a format that is not an object' => [['formats' => ['x265']]],
    'a format with no score' => [['formats' => [['format' => 'x265']]]],
    'a format with no name' => [['formats' => [['score' => 100]]]],
    'a profile with no minimum' => [['minimum' => null]],
    'a profile with no cutoff' => [['cutoff' => null]],
    'a profile with no curator' => [['curator' => null]],
    'a why that is not text' => [['why' => 7]],
]);

it('refuses a quality answer that explains nothing, since a read asked with a release must', function (): void {
    expect(explainedBy(automatorsExplaining(MockResponse::make((string) json_encode(whatAStackSaysOfAReleasesScore(null))))))
        ->toBe(KindOfObstacle::AnswerCouldNotBeRead->value);
});

it('tells a session that has ended from a stack that is not answering', function (): void {
    $table = [
        [MockResponse::make('{"error":"no"}', 401), KindOfObstacle::CredentialWasRefused],
        [MockResponse::make('{"error":"gone"}', 500), KindOfObstacle::StackDidNotAnswer],
        [MockResponse::make('not json at all'), KindOfObstacle::AnswerCouldNotBeRead],
    ];

    foreach ($table as [$answered, $why]) {
        expect(explainedBy(automatorsExplaining($answered)))->toBe($why->value)
            ->and(explainedBy(AStackThatRunsAutomations::met(Obstacle::of($why))))->toBe($why->value);
    }
});

it('explains only a titled film or series', function (string $title, KindOfTitle $kind): void {
    AReleaseToExplain::of($title, $kind);
})->with([
    'no title' => ['', KindOfTitle::Film],
    'a title of spaces' => ['   ', KindOfTitle::Series],
    'neither a film nor a series' => ['Sintel', KindOfTitle::Music],
])->throws(NotAReleaseToExplain::class);

it('stands in for a stack with what the contract accepts', function (array $explained): void {
    /** @var array<string, mixed> $explained */
    expect(WhatTheContractAccepts::complaintsAbout('QualityEnvelope', whatAStackSaysOfAReleasesScore($explained)))
        ->toBe([], "The payload this suite stands in for a stack with is not one a stack would send.\n");
})->with([
    'scored' => [[]],
    'unprofiled' => [['profile' => null, 'minimum' => null, 'cutoff' => null, 'total' => 0, 'standing' => 'unprofiled', 'why' => 'no quality profile matches the movie']],
    'no curator' => [['curator' => null, 'profile' => null, 'minimum' => null, 'cutoff' => null, 'formats' => [], 'total' => 0, 'standing' => 'unknown', 'why' => 'radarr did not answer']],
]);
