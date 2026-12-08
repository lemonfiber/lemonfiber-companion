<?php

declare(strict_types=1);

use Lemonfiber\Sdk\Admission;
use Lemonfiber\Sdk\Contract\HouseholdReads;
use Lemonfiber\Sdk\Contract\MachineReads;
use Lemonfiber\Sdk\Generated\Kind;
use Lemonfiber\Sdk\Http\AdmissionRequest;
use Lemonfiber\Sdk\Http\CodeAskRequest;
use Lemonfiber\Sdk\JobStanding;
use Modules\Dx\Internal\WhatTheContractDeclares;
use Tests\Support\Tree;
use Tests\Support\WhatTheReadersRead;

/**
 * Every action available from another surface is offered by the app,
 * except where a requirement says otherwise and why.
 *
 * The stack's surface is not a list somebody maintains here: it is the `Kind`
 * enum the SDK generates from `contract/web-api.contract.json`. Every kind is
 * something another surface can show or do, so the question is
 * answerable by reading it.
 *
 * **Three lists, and no count anywhere.** The obvious shape is a burndown — a
 * number of unoffered kinds that may only fall — and it has a failure this does
 * not: the number can rise on its own, because the stack can grow a kind. A
 * rule that reads a rise as a regression blames whoever is standing nearest,
 * and a rule that tolerates one cannot tell the two apart. Naming every kind
 * instead makes a new one *unclassified*, which fails saying which it is.
 *
 * So this does not measure progress. It refuses a surface nobody has looked at.
 */

/**
 * Kinds the app offers today.
 *
 * Held to what the readers actually open rather than kept by hand. This said
 * *none* for as long as it existed while nine readers landed under it, and
 * nothing noticed: the three lists were held to covering every kind between
 * them, and no list was ever held to being true.
 */
const OFFERED = [
    'Adoption', 'Alert', 'Alerts', 'Approval', 'Archives', 'Askable', 'AskableKinds', 'Asked', 'Automations', 'Backup', 'Boot', 'Bandwidth', 'Beside', 'Bundle', 'Capabilities', 'Catalogue', 'Channels', 'Clients', 'Config', 'Copying',
    'Credentials', 'Dashboard', 'Doctor', 'Error', 'Forms', 'FrontDoor', 'Glossary', 'Grant', 'Guide', 'Held', 'History', 'Hosting',
    'Handoff', 'Household', 'Import', 'InFlight', 'Invitation', 'Job', 'Keys', 'DeviceKeys', 'DeviceKey', 'DeviceChallenge', 'KeyClaim', 'Lifecycle', 'Log', 'Migration', 'Music', 'News', 'NewsItems', 'Notify', 'NotifyMine', 'Outbound', 'Pairing', 'PartWay', 'Pausing', 'Playing', 'PluginCatalogue', 'Plugins', 'Preview',
    'Provenance', 'Pull', 'PushEndpoint', 'PushEndpoints', 'Quality', 'Queue', 'Ran', 'Removal', 'Repair', 'Replacement', 'Replay', 'Reset', 'Restore', 'Seed', 'SelfUpdate', 'Served', 'Settings', 'Settled', 'Space', 'Stack',
    'Start', 'Status', 'Step', 'StopSeeding', 'Stored', 'Stuck', 'Substitution', 'SubtitleLanguages', 'Subtitles', 'Title', 'Trace', 'Tuned', 'Undo', 'Uninstall', 'Update', 'Upgrade',
    'Version', 'Walkthrough', 'Watch', 'Watched', 'Watcher', 'Wiring', 'Word',
];

/**
 * Kinds the app offers through a class of the SDK's that reads the envelope itself.
 *
 * Signing in is one: the door the SDK opens sends a request that reads
 * `AdmissionEnvelope` and hands back a session, so no reader here opens it and
 * `OFFERED` cannot hold it. Work that ended before it finished is another: the
 * standing the SDK reads hands why to the arm this app gives it. Each entry
 * names the SDK class this app uses and the SDK class that reads the kind, and
 * is held to the second reading it, the first sending it where they differ, and
 * this app using the first.
 *
 * @var array<string, array{class-string, class-string}>
 */
const THROUGH_THE_SDK = [
    'Admission' => [Admission::class, AdmissionRequest::class],
    'Ended' => [JobStanding::class, JobStanding::class],
    'SignInCode' => [Admission::class, CodeAskRequest::class],
];

/**
 * Kinds the app deliberately does not offer, each with the requirement saying
 * why.
 *
 * The escape clause is narrow on purpose — "except where a requirement
 * here states otherwise **and why**" — so an entry needs a requirement, not a
 * judgement. Anything that merely has not been built yet belongs below.
 */
const ELSEWHERE = [
    // First-run setup is the one thing the companion is required *not* to
    // carry out: it happens at the machine, and the app says so and why. So
    // the two kinds that are setup are not omissions. Each is read off what
    // the stack answers with rather than off its name: the setup endpoints
    // answer with `wizard`, and `setup` is produced by the command line's own
    // setup and by no endpoint.
    //
    // A walkthrough is not one of them. It is an ordinary action taking an
    // item — the first acquisition narrated end to end, on a stack already
    // set up — and its lines and its handover are for the app to show. It
    // waits below with everything else nobody has offered yet.
    'Setup' => 'N1-R4 — setup settles at the machine, and the app says so rather than offering it',
    'Wizard' => 'N1-R4 — the wizard is setup asking its questions, which happens at the machine',
    'Certificate' => 'N1-R79 — replacing the certificate paired phones pin is done at the machine: the phone that asked would refuse the machine once it is replaced',
    'MintedKey' => 'N29-R2 — the app mints a key only as a claim, whose answer is `key-claim`; `minted-key` carries the secret, which the app never receives',
    'Play' => 'N3-R45 — a title plays through the grant the core gave this device, never on the pass in an address the `play` kind carries for a browser',
    'Caller' => 'N1-R80 — who a request proves to be is read by the surface itself to admit it',
    'Standing' => 'N1-R80 — what the surface composes its routes from is read by the surface itself',
    'NotifyHeard' => 'N1-R80 — an event a service posted is handed on by the surface itself',
    'Renewed' => 'N1-R80 — the surface itself renews the grant of a member whose client spoke',
    'Untuned' => 'N1-R80 — the surface itself closes the live streams whose passes lapsed',
    'Password' => 'N1-R80 — the surface\'s password is typed at the machine',
    'WalkthroughOffer' => 'N1-R80 — the walkthrough is offered by setup at the machine',
    'Logs' => 'N1-R80 — the command line\'s account of a read, whose lines the app takes from `GET /api/logs`',
    'LogsExported' => 'N1-R80 — where the command line\'s log viewer wrote an export of what it showed',
    'PluginClaims' => 'N1-R80 — a plugin author\'s check at their own checkout',
    'PluginConformance' => 'N1-R80 — a plugin author\'s check at their own checkout',
    'PluginProvenance' => 'N1-R80 — a plugin author\'s check at their own checkout',
    'PluginRecording' => 'N1-R80 — a plugin author\'s check at their own checkout',
];

/**
 * Kinds nobody has offered yet.
 *
 * A kind the stack grows lands here only after somebody has looked: moving one
 * up to `OFFERED` is the work, and moving one to `ELSEWHERE` needs a
 * requirement written first.
 *
 * @var list<string>
 */
const NOT_YET = ['SubtitleFlag'];

it('every kind the stack offers has been looked at', function (): void {
    // A set difference rather than a membership test in a loop, and the
    // reason is worth writing down: the analyser can prove these lists cover
    // every case, so `in_array(...) === false` reads to it as always false and
    // it reports an error — an error that is present exactly while the code is
    // right, and that goes away when the stack grows a kind. A check that
    // passes only when it has nothing to say is not a check.
    $unclassified = array_values(array_diff(
        array_map(static fn(Kind $kind): string => $kind->name, Kind::cases()),
        [...OFFERED, ...array_keys(THROUGH_THE_SDK), ...array_keys(ELSEWHERE), ...NOT_YET],
    ));

    expect($unclassified)->toBe([], sprintf(
        "The stack offers these and nobody here has said anything about them:\n  %s\n\n"
        . 'N1-R2 says every action available from another surface is offered by the app, '
        . 'except where a requirement states otherwise and why. A kind that appears in '
        . "the SDK and in none of these lists is one nobody has answered for.\n"
        . 'Put it in OFFERED if a screen offers it, in ELSEWHERE with the requirement '
        . 'that excuses it, or in NOT_YET — which claims nothing except that somebody '
        . 'looked (N1-R2).',
        implode("\n  ", $unclassified),
    ));
});

/**
 * The kinds something in this app actually opens.
 *
 * Asked of the readers rather than of the screens, and that is the honest
 * reach of it: a kind nothing reads cannot be on a screen, and one that is
 * read is one this app has taken a position on. Following it further — to the
 * screen that draws it — is the next thing this could be taught, and until it
 * is, `OFFERED` claims *read* rather than *drawn*.
 *
 * `WhatTheReadersRead` is what answers, so a reader reaching the wire by a
 * route this file has never heard of is still counted. That matters already:
 * a log window arrives held in its envelopes rather than through
 * `LogEnvelope::in`, and a rule scanning for the latter would call the one
 * screen built on it unoffered.
 *
 * @return list<string>
 */
function everyKindThisAppOpens(): array
{
    $kinds = [];

    foreach (WhatTheReadersRead::envelopes() as $envelope) {
        $kinds[] = str_replace('Envelope', '', $envelope);
    }

    // A payload the contract declares as one bare value has no field for the
    // following to seat on, so a reader of one is found by where it opens it.
    foreach (Tree::filesUnder(Tree::at('app-modules/sdk/src'), '.php') as $file) {
        preg_match_all('/\b([A-Z][A-Za-z]+)Envelope::in\(/', (string) file_get_contents($file), $opened);

        foreach ($opened[1] as $kind) {
            if (in_array(WhatTheContractDeclares::shapeOf(sprintf('%sEnvelope', $kind)), ['string', 'int', 'bool'], strict: true)) {
                $kinds[] = $kind;
            }
        }
    }

    $kinds = array_values(array_unique($kinds));
    sort($kinds);

    return $kinds;
}

it('every kind said to be offered is one something here reads', function (): void {
    // The claim in the other direction, and the one no rule made. Three lists
    // were held to covering every kind between them and none was held to being
    // true, so `OFFERED` could say anything — including nothing, which is what
    // it said while nine readers landed under it.
    $claimed = array_values(array_diff(OFFERED, everyKindThisAppOpens()));

    expect($claimed)->toBe([], sprintf(
        "These are claimed as offered and nothing here reads them:\n  %s\n\n"
        . 'A kind in `OFFERED` that no reader opens is a surface this file says exists '
        . "and the app does not have.\n"
        . 'Move it to `NOT_YET`, or to `ELSEWHERE` with the requirement that excuses '
        . 'it (N1-R2).',
        implode("\n  ", $claimed),
    ));
});

it('nothing read here is still waiting to be offered', function (): void {
    // The drift that actually happened, now caught the moment it starts. A
    // reader lands, nobody moves the kind up, and `NOT_YET` goes on saying
    // somebody has yet to build the thing they just built — which reads as a
    // to-do list and is a lie about the app.
    $built = array_values(array_intersect(
        [...NOT_YET, ...array_keys(ELSEWHERE), ...array_keys(THROUGH_THE_SDK)],
        everyKindThisAppOpens(),
    ));

    expect($built)->toBe([], sprintf(
        "Something here reads these and they are not in `OFFERED`:\n  %s\n\n"
        . '`NOT_YET` claims nobody has offered it and `ELSEWHERE` claims a requirement '
        . "says not to, and a reader opening it contradicts both.\n"
        . 'Move it up (N1-R2).',
        implode("\n  ", $built),
    ));
});

it('nothing is claimed for a kind the stack no longer offers', function (): void {
    // The other direction, and the one that rots quietly. A kind removed from
    // the contract leaves an entry here describing a surface that is gone —
    // which reads as current, and which would let `ELSEWHERE` go on excusing
    // something nobody could offer anyway.
    $stale = array_values(array_diff(
        [...OFFERED, ...array_keys(THROUGH_THE_SDK), ...array_keys(ELSEWHERE), ...NOT_YET],
        array_map(static fn(Kind $kind): string => $kind->name, Kind::cases()),
    ));

    expect($stale)->toBe([], sprintf(
        "These are classified here and the stack no longer offers them:\n  %s\n\n"
        . 'An entry for a kind that is gone describes a surface that does not exist, and '
        . 'reads as current. Remove it (N1-R2).',
        implode("\n  ", $stale),
    ));
});

it('a kind is in exactly one list', function (): void {
    // Two lists claiming the same kind is two answers to one question, and the
    // one that gets read depends on which list somebody opened.
    $named = [...OFFERED, ...array_keys(THROUGH_THE_SDK), ...array_keys(ELSEWHERE), ...NOT_YET];
    $twice = array_values(array_diff_assoc($named, array_unique($named)));

    expect($twice)->toBe([], sprintf(
        "These are classified twice:\n  %s\n\n"
        . 'Two answers to one question, and which one is read depends on which list '
        . 'somebody opened first (N1-R2).',
        implode("\n  ", $twice),
    ));
});

it('holds every kind offered through the SDK to a class that reads it, used here', function (): void {
    $source = '';

    foreach ([...Tree::filesUnder(Tree::at('app-modules'), '.php'), ...Tree::filesUnder(Tree::at('bridge/src'), '.php')] as $file) {
        if (! str_contains($file, '/tests/')) {
            $source .= (string) file_get_contents($file);
        }
    }

    foreach (THROUGH_THE_SDK as $kind => [$used, $reader]) {
        $reads = (string) file_get_contents((string) new ReflectionClass($reader)->getFileName());
        $sends = (string) file_get_contents((string) new ReflectionClass($used)->getFileName());

        expect(str_contains($reads, sprintf('%sEnvelope::in(', $kind)) || str_contains($reads, sprintf('Kind::%s->value', $kind)))->toBeTrue($kind)
            ->and($used === $reader || str_contains($sends, sprintf('new %s(', new ReflectionClass($reader)->getShortName())))->toBeTrue($kind)
            ->and($source)->toContain(sprintf('use %s;', $used));
    }
});

/**
 * The kinds a read the stack serves answers with, as the SDK names them beside each endpoint.
 *
 * @return list<string>
 */
function everyKindAServedReadAnswers(): array
{
    $kinds = [];

    foreach ([MachineReads::class, HouseholdReads::class] as $reads) {
        preg_match_all('/Generated\\\\([A-Z][A-Za-z]+)Envelope\b/', (string) file_get_contents((string) new ReflectionClass($reads)->getFileName()), $named);

        foreach ($named[1] as $kind) {
            $kinds[] = $kind;
        }
    }

    $kinds = array_values(array_unique($kinds));
    sort($kinds);

    return $kinds;
}

/**
 * The kinds excused because the core gives them only to its command line or to the surface itself.
 *
 * @return list<string>
 */
function everyKindNoRemoteCallerIsServed(): array
{
    $kinds = [];

    foreach (ELSEWHERE as $kind => $because) {
        if (str_starts_with($because, 'N1-R80 — ')) {
            $kinds[] = $kind;
        }
    }

    return $kinds;
}

it('no kind a served read answers waits unread', function (): void {
    $unread = array_values(array_intersect([...NOT_YET, ...everyKindNoRemoteCallerIsServed()], everyKindAServedReadAnswers()));

    expect(everyKindAServedReadAnswers())->not->toBeEmpty()
        ->and($unread)->toBe([], sprintf(
            "The stack serves a read answering with these, and nothing here reads them:\n  %s\n\n"
            . 'A served read is an answer the app can ask for today, so `NOT_YET` is not '
            . 'where it waits, and N1-R80 no longer excuses it. Read it, or put it in '
            . '`ELSEWHERE` with the requirement that excuses it (N1-R2, N1-R80).',
            implode("\n  ", $unread),
        ));
});

it('excuses exactly the thirteen kinds the core serves no remote caller', function (): void {
    expect(everyKindNoRemoteCallerIsServed())->toBe([
        'Caller', 'Standing', 'NotifyHeard', 'Renewed', 'Untuned', 'Password', 'WalkthroughOffer', 'Logs', 'LogsExported', 'PluginClaims', 'PluginConformance', 'PluginProvenance', 'PluginRecording',
    ]);
});

it('every excuse names a requirement', function (): void {
    // The escape clause is "except where a requirement here states otherwise
    // and why". An entry saying "not needed" is a judgement, not a
    // requirement, and judgements are what this clause exists to keep out.
    $unexplained = [];

    foreach (ELSEWHERE as $kind => $because) {
        if (preg_match('/\AN[0-9]+-R[0-9]+ — .+/', $because) !== 1) {
            $unexplained[] = sprintf('%s — %s', $kind, $because);
        }
    }

    expect($unexplained)->toBe([], sprintf(
        "These are excused without naming a requirement:\n  %s\n\n"
        . 'N1-R2 allows an exception only "where a requirement here states otherwise and '
        . 'why". A sentence that is not a requirement is a judgement, and a judgement is '
        . "what the clause exists to keep out.\nWrite the requirement first, then cite "
        . 'it here as `N1-R35 — the reason` (N1-R2).',
        implode("\n  ", $unexplained),
    ));
});
