<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * The paths this app does not read on an envelope named `A` to `L`, and why.
 *
 * Part of {@see WhatThisAppDoesNotRead::rows()}.
 */
final readonly class UnreadOnEnvelopesAToL
{
    /** @var list<array{path: string, because: string}> */
    public const array ROWS = [
        [
            'path' => 'AdoptionEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'AskableEnvelope.asking',
            'because' => 'What the member\'s period allows and has left, in parts. A member is told it in the core\'s '
                . 'own sentence: the rehearsal of each ask says what that ask would leave, and Requests says '
                . 'what the period has left. Composing a sentence here out of the parts would be a second '
                . 'voice for the household\'s rules.',
        ],
        [
            'path' => 'AskableEnvelope.kinds',
            'because' => 'The kinds the house can fetch right now. Every title on the page names its own kind, and '
                . 'a kind the house cannot fetch is refused by the core in its own words when it is asked for.',
        ],
        [
            'path' => 'AskableEnvelope.member',
            'because' => 'Whose search this was, which is the member signed in: the core answered the session that asked.',
        ],
        [
            'path' => 'AskableEnvelope.term',
            'because' => 'The words searched for, as the core trimmed them. The app sent them and holds them already.',
        ],
        [
            'path' => 'AskableEnvelope.titles[].cover',
            'because' => 'Where a cover of music or books is published. The app loads nothing that is not the core\'s own answer (`N1-R16`): a cover reaches it through the core\'s poster read or not at all.',
        ],
        [
            'path' => 'AskableKindsEnvelope.member',
            'because' => 'Whose list this is, which is the member signed in: the core answered the session that asked.',
        ],
        [
            'path' => 'AskedEnvelope.kind',
            'because' => 'The kind of the title asked for, which the page asking holds from the search that found it.',
        ],
        [
            'path' => 'AskedEnvelope.leaves',
            'because' => 'What the ask leaves of each kind, in parts. The core\'s `said` is the sentence for all of it, '
                . 'and that is what the member is shown.',
        ],
        [
            'path' => 'AskedEnvelope.member',
            'because' => 'Whose ask this was, which is the member signed in.',
        ],
        [
            'path' => 'AskedEnvelope.released',
            'because' => 'Whether the title is out yet. The core\'s `said` says so where it is not, and nothing else '
                . 'on the page turns on it.',
        ],
        [
            'path' => 'AskedEnvelope.seasons',
            'because' => 'The seasons asked for. The app names none, which asks for every season not already here or '
                . 'on its way, so the answer repeats what was sent.',
        ],
        [
            'path' => 'AskedEnvelope.request',
            'because' => 'The reference the household list names an ask the core keeps by, which only music and books have. An answered ask points the member at Requests, which lists every ask, rather than at one by its reference.',
        ],
        [
            'path' => 'AskedEnvelope.unit',
            'because' => 'What an ask for music or books is within its kind. The page that asked holds the title it asked for, unit and all, so the answer\'s copy of it is not read again.',
        ],
        [
            'path' => 'AskedEnvelope.title',
            'because' => 'The name of the title asked for, which the page asking holds from the search that found it.',
        ],
        [
            'path' => 'BesideEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'BundleEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'ChannelsEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'ChannelsEnvelope.id',
            'because' => 'The member it was read for, by the media server\'s id, echoed back, for `HeldEnvelope.member`\'s reason: the app named the member in the request.',
        ],
        [
            'path' => 'ChannelsEnvelope.member',
            'because' => 'The member it was read for, by name, echoed back, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'CopyingEnvelope.running.scope.trees[].archive_path',
            'because' => 'Where each tree of an existing setup sits inside the archive, for `BackupEnvelope.scope.trees[].archive_path`\'s reason.',
        ],
        [
            'path' => 'CopyingEnvelope.running.job',
            'because' => 'The job an accepting reply named the copy. A screen follows its own job by the name its own reply gave it, and the reading is drawn the same whoever started the copy (`N6-R4`).',
        ],
        [
            'path' => 'CredentialsEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'KeysEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'DeviceKeysEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'DoctorEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'GrantEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'GrantEnvelope.granted',
            'because' => 'Whether a session was opened, which only a rehearsal answers no to. This app asks for '
                . 'none, and an answer carrying no token is refused as unreadable rather than kept as a grant '
                . 'of nothing.',
        ],
        [
            'path' => 'GrantEnvelope.member',
            'because' => 'Whose account the device now plays as, echoed back. The session that asked is the '
                . 'member\'s own and the core narrowed the grant to them, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'GuideEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'GuideEnvelope.id',
            'because' => 'The member it was read for, by the media server\'s id, echoed back, for `ChannelsEnvelope.id`\'s reason.',
        ],
        [
            'path' => 'GuideEnvelope.member',
            'because' => 'The member it was read for, by name, echoed back, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'HeldEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'HostingEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'ImportEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'HandoffEnvelope.quick_connect',
            'because' => 'Whether the media server lets a device be approved with a short code. Where it does, the stack says so in the steps, which are read and drawn in its words; the flag beside them says it again.',
        ],
        [
            'path' => 'HandoffEnvelope.rehearsed',
            'because' => 'Whether the hand-off was only described. This app never asks for a rehearsal: the first asking is the one that writes down when the code was given, which is the operator\'s tap.',
        ],
        [
            'path' => 'ClientsEnvelope.devices[].deep_link',
            'because' => 'A link that opens the suggested client. The screen names the client for the person to find on their own device, which is often not the phone holding this app; no requirement asks the app to open another one.',
        ],
        [
            'path' => 'BackupEnvelope.path',
            'because' => 'Where the copy was written on the machine. A copy is named on the screen by the name the listing of copies gives it, which is what putting it back is asked for by; a path on a machine the operator has no filesystem in front of names nothing they can use.',
        ],
        [
            'path' => 'BackupEnvelope.scope.trees[].archive_path',
            'because' => 'Where each tree of an existing setup sits inside the archive. The host path each was read from is what says whose directories were copied, and it is read; the place inside the file is the archive\'s own layout.',
        ],
        [
            'path' => 'BandwidthEnvelope.metered',
            'because' => 'What the stack itself moved this calendar month, and what that count leaves out. It belongs beside the cap it is measured against, with its exclusions always said, and it is not read yet: the cap\'s standing already says within, warning or exceeded, and a byte count drawn without its exclusions would read as the whole line\'s usage.',
        ],
        [
            'path' => 'BandwidthEnvelope.clients[].answer.period',
            'because' => 'Which side of the household\'s day a client that keeps the hours itself says it is on. The line\'s standing already says whether the house is up or asleep right now, and a client\'s own view of it is drawn nowhere a change to the line is judged.',
        ],
        [
            'path' => 'BandwidthEnvelope.down.limit',
            'because' => 'How the download limit was expressed — unlimited, a share, or a figure. The `says` sentence beside it carries the limit together with the line it is a share of, which is the rule the stack keeps in one place so that no surface shows a share without its figure; reading the structure here as well would be a second place for that rule.',
        ],
        [
            'path' => 'BandwidthEnvelope.down.resolved',
            'because' => 'What the download limit comes to against the measured line. Carried in the `says` sentence, for `down.limit`\'s reason.',
        ],
        [
            'path' => 'BandwidthEnvelope.up.limit',
            'because' => 'How the upload limit was expressed. Carried in the `says` sentence, for `down.limit`\'s reason.',
        ],
        [
            'path' => 'BandwidthEnvelope.up.resolved',
            'because' => 'What the upload limit comes to. Carried in the `says` sentence, for `down.limit`\'s reason.',
        ],
        [
            'path' => 'AlertEnvelope.summary',
            'because' => 'The stack\'s one sentence on what happened. A notification is worded from this app\'s '
                . 'own words for the alert\'s kind, plain or guarded, because a sentence the stack wrote can name '
                . 'a requested title or a member, which no notification may carry (`N4-R10`). The same condition, '
                . 'while it stands, is an affected item of the health summary, sentence and all.',
        ],
        [
            'path' => 'AlertEnvelope.meaning',
            'because' => 'What the condition means for the household. Read from the health summary\'s affected '
                . 'item while the condition stands, on the screen that tapping the notification opens; a '
                . 'notification carries only what it is filed and worded by (`N4-R10`).',
        ],
        [
            'path' => 'AlertEnvelope.remedies',
            'because' => 'What to do about it. Read from the health summary\'s affected item, for `meaning`\'s '
                . 'reason: the remedies are offered on the stack\'s own screen, not in a notification.',
        ],
        [
            'path' => 'AlertEnvelope.affected',
            'because' => 'Which other checks the condition reaches. Read from the health summary as each affected '
                . 'item\'s `downstream`, for `meaning`\'s reason.',
        ],
        [
            'path' => 'AlertEnvelope.check',
            'because' => 'The check that raised it. A notification is filed under the alert\'s `id`, which an '
                . 'onset and its resolution share, and worded by its `kind`; the check is named on the health '
                . 'summary\'s affected item.',
        ],
        [
            'path' => 'AlertEnvelope.exit',
            'because' => 'The exit code the check ended with. A detail of the check, for `check`\'s reason, and '
                . 'read from the health summary\'s affected item.',
        ],
        [
            'path' => 'BootEnvelope.verified.against',
            'because' => 'The start a check ran after. The stack already says which check ran after the latest start, under `verified`, and that the newest is under `last_verified`; this app draws each as what the stack filed it under and never places a check by a time of its own.',
        ],
        [
            'path' => 'BootEnvelope.last_verified.against',
            'because' => 'As `BootEnvelope.verified.against`: the newest check is drawn as an earlier one wherever it is not also under `verified`.',
        ],
        [
            'path' => 'AlertsEnvelope.changed',
            'because' => 'Whether the call that answered changed what the operator is told about. This app '
                . 'reads the setting and never changes it — what is heard about is the core\'s decision, '
                . 'configured where the core is — so every answer it asks for says no, and a screen showing '
                . 'that would be reporting on an act it did not perform.',
        ],
        [
            'path' => 'AlertsEnvelope.rehearsed',
            'because' => 'Whether the call that answered only reported what it would have written. The same '
                . 'reason as `changed`: this app makes no call that writes, so it makes none that '
                . 'rehearses, and a rehearsal label on a plain reading would describe something that never '
                . 'happened.',
        ],
        [
            'path' => 'HostingEnvelope.commands[].definition',
            'because' => 'The service definition installed for a command — the plist or unit file. Technical '
                . 'detail, which is available and does not lead: it is what somebody opens a terminal for '
                . 'after the screen has told them which command is wrong, and putting a file path on the row '
                . 'itself would make the list unreadable for the nine times out of ten nobody needs it.',
        ],
        [
            'path' => 'HostingEnvelope.commands[].runs',
            'because' => 'The whole command line the definition runs, which is not the command as it is '
                . 'typed. They differ where the manager wraps it, and the wrapped form is what somebody '
                . 'debugging a launch agent needs — the same technical-detail decision as `definition`, and '
                . 'it becomes readable on the same day.',
        ],
        [
            'path' => 'ConfigEnvelope.review.findings.library[].host',
            'because' => 'The host directory a library path would resolve to after moving the data location. '
                . 'Each library is drawn with its service, the path the service holds it under, the stack\'s '
                . 'reason and whether it is carried over, which is what the operator weighs before the yes.',
        ],
        [
            'path' => 'ConfigEnvelope.review.proof',
            'because' => 'What proving a replacement credential against its live service came to. Present for '
                . 'exactly those settings and absent everywhere else — and this app does not offer to change a '
                . 'credential at all, so there is no path through this surface that could produce one. It '
                . 'becomes readable the day that changes, and not before.',
        ],
        [
            'path' => 'ConfigEnvelope.changed',
            'because' => 'Whether the proposal in `review` was written. The review\'s `stance` answers the same '
                . 'question, `applied` or not, and is what the screen reads after the yes; a second answer about '
                . 'the same write could only disagree with it.',
        ],
        [
            'path' => 'ConfigEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'CredentialsEnvelope.held[].from',
            'because' => 'Whose line the credential is: the stack\'s own, or an installed plugin\'s. `N9-R3` asks '
                . 'who produced it, which `origin` answers. A plugin\'s secrets are listed on the plugin from '
                . 'the settings read, with whether each is held and where it came from (`N25-R13`), so the list of '
                . 'credentials does not need to say whose line each is.',
        ],
        [
            'path' => 'CredentialsEnvelope.held[].location',
            'because' => 'Where the value lives on the machine, as a path. It is where somebody at the machine '
                . 'goes to set it, which is never done from here (`N9-R4`), and the internal certificate replaced from '
                . 'here is made in place by the core (`N9-R14`); a path on a phone is a direction to a place the person '
                . 'holding it is not.',
        ],
        [
            'path' => 'CredentialsEnvelope.rotated.credential',
            'because' => 'Which credential a replacement was of, by the inventory\'s name. This app asks to replace the internal '
                . 'certificate alone, so the answer is about the one it asked of, which the credentials screen lists by its '
                . 'own entry (`N9-R13`).',
        ],
        [
            'path' => 'CredentialsEnvelope.rotated.settled.afterwards',
            'because' => 'What a rehearsed replacement would still owe once carried out. The internal certificate\'s reading '
                . 'owes nothing afterwards, and `N9-R14` asks for the holders and the restart, which `detail` says in '
                . 'the stack\'s words.',
        ],
        [
            'path' => 'CredentialsEnvelope.rotated.settled.location',
            'because' => 'Where on the machine the value a replacement would write over is kept, as a path. It is where somebody '
                . 'at the machine goes, and a path on a phone is a direction to a place the person holding it is not; '
                . '`N9-R14` asks for what the replacement does, not where.',
        ],
        [
            'path' => 'CredentialsEnvelope.rotated.settled.known',
            'because' => 'The credential names a stack would have accepted, where none answers to the one asked. This app '
                . 'asks by the one name the contract gives the internal certificate, and says the stack holds none; '
                . 'a list of names to ask by instead is for the terminal (`N9-R15`).',
        ],
        [
            'path' => 'CredentialsEnvelope.revealed',
            'because' => 'One value, handed back only where an operator asked at the terminal to see it and '
                . 'confirmed. This app never asks for one and never draws one (`N9-R4`), so the field that '
                . 'could carry a value is the one field of this envelope that is never read.',
        ],
        [
            'path' => 'KeysEnvelope.keys[].revoked',
            'because' => 'When a revoked key was revoked. The listing says a key is revoked by its `state`, '
                . 'which is all `N29-R1` and `N29-R6` ask the screen to show; the moment is the journal\'s.',
        ],
        [
            'path' => 'DeviceKeysEnvelope.revoked',
            'because' => 'The name a revoke answered for. This app revokes one phone key it named, and the listing '
                . 'that comes back shows that key as revoked (`N29-R7`), so the name come back is the one this app sent.',
        ],
        [
            'path' => 'DeviceKeysEnvelope.keys[].app',
            'because' => 'The app identity a phone key was registered from. `N29-R7` lists a phone key with where it '
                . 'lives; which build made it is the stack\'s to check at registration (`C10-R29`), and its spelling '
                . 'is a package and a certificate digest nobody acts on from a phone.',
        ],
        [
            'path' => 'DeviceKeysEnvelope.keys[].fingerprint',
            'because' => 'The digest of a phone key\'s public half. `N29-R7` names a phone key by the name it was '
                . 'registered under; the digest tells two keys apart for a machine, not for an operator.',
        ],
        [
            'path' => 'DeviceKeyEnvelope.app',
            'because' => 'The app identity a phone key was just registered from, which is this app: the stack checked it '
                . 'at registration (`C10-R29`), and the phone has nothing to do with its spelling.',
        ],
        [
            'path' => 'DeviceKeyEnvelope.fingerprint',
            'because' => 'The digest of the public half this phone just sent. It tells two keys apart for a machine; '
                . 'the phone knows its own key by the name it registered it under (`N29-R7`).',
        ],
        [
            'path' => 'DeviceChallengeEnvelope.expires',
            'because' => 'When a challenge stops being good. The phone signs it at once, behind face or fingerprint, '
                . 'and a challenge that lapsed meanwhile is refused by the core in its own words (`N29-R9`).',
        ],
        [
            'path' => 'KeyClaimEnvelope.scope',
            'because' => 'What the key minted as a claim admits, which the operator chose a moment ago and this app sent; '
                . 'the screen shows the link and when it lapses (`N29-R4`).',
        ],
        [
            'path' => 'KeyClaimEnvelope.purpose',
            'because' => 'What the key minted as a claim is for, which the operator chose a moment ago and this app sent; '
                . 'the screen shows the link and when it lapses (`N29-R4`).',
        ],
        [
            'path' => 'KeysEnvelope.keys[].proved_by',
            'because' => 'The device key whose signature proved a key\'s mint. `N29-R1` lists a key by name, scope, '
                . 'purpose, state, minting time and last use, and which phone proved it is the journal\'s, as the '
                . 'password a mint was proved by is.',
        ],
        [
            'path' => 'KeysEnvelope.revoked',
            'because' => 'The name a revoke answered for. This app revokes one key it named, and the listing '
                . 'that comes back shows that key as the core now answers it (`N29-R6`), so the name come back '
                . 'is the one this app sent.',
        ],
        [
            'path' => 'CapabilitiesEnvelope.scope',
            'because' => 'Whose credential asked. The admission that opened the session names the member, or '
                . 'nobody for the operator, and that decides which application a person is given (`N3-R1`); '
                . 'nothing here is inferred from which reads came back permitted. A second answer to the same '
                . 'question on every declaration could only disagree with the first.',
        ],
        [
            'path' => 'CapabilitiesEnvelope.stack',
            'because' => 'The stack\'s own identifier, the one pairing material carries. This app learns it '
                . 'from the pairing (`N1-R63`) and asks over a connection pinned to that stack\'s certificate, '
                . 'so the answer\'s copy is the same value come back, for `HeldEnvelope.id`\'s reason.',
        ],
        [
            'path' => 'DashboardEnvelope.scheduled',
            'because' => 'The run-and-exit services and how their last run went, which the schedule screen reads off `StatusEnvelope.scheduled` when it is opened (`N2-R39`); the front page stays the stack\'s one line.',
        ],
        [
            'path' => 'DashboardEnvelope.downloaders',
            'because' => 'Every download client and whether it is paused. Pausing and resuming downloads '
                . 'read each client before and after from `PausingEnvelope`, which the action answers with, '
                . 'so the same clients inside the front page would be a second reading of them on a screen '
                . 'that does not draw them.',
        ],
        [
            'path' => 'DashboardEnvelope.alerts',
            'because' => 'Alerts as they start and resolve, each with its remedies. What a stack will wake somebody for is read from `AlertsEnvelope`, and every condition standing now reaches this app as an affected item of the health summary, with its remedies. A feed of onsets and resolutions is a log, and no companion requirement asks for one.',
        ],
        [
            'path' => 'DashboardEnvelope.door',
            'because' => 'How the household reaches the stack. Read from `FrontDoorEnvelope` for the front door\'s own screen; the same answer inside the front page would be a second reading of it on a screen that does not draw it.',
        ],
        [
            'path' => 'DashboardEnvelope.household',
            'because' => 'The household\'s members and what they asked for. Read from `HouseholdEnvelope` for what the house asked; the same answer inside the front page would be a second reading of it on a screen that does not draw it.',
        ],
        [
            'path' => 'DashboardEnvelope.queue',
            'because' => 'How deep each service\'s queue is and how many items are stuck in it. What stopped coming in is read from `StuckEnvelope`, and a queue that matters to the operator reaches the health summary as an affected item.',
        ],
        [
            'path' => 'DashboardEnvelope.services',
            'because' => 'Every service and the state it is in. Read from `StatusEnvelope` for what runs here, from the same gather that feeds this envelope.',
        ],
        [
            'path' => 'DashboardEnvelope.storage',
            'because' => 'Free space, how long until it runs out, and whether imports link or copy. Read from `SpaceEnvelope` for how full the machine is.',
        ],
        [
            'path' => 'DashboardEnvelope.telemetry',
            'because' => 'Whether the core\'s own view of the stack is live, degraded or disconnected. The summary\'s word is already `unknown` where the core cannot tell, and whether this app\'s own reading is current is decided by the stream\'s heartbeat, which is about the connection this app holds rather than about the core\'s.',
        ],
        [
            'path' => 'DashboardEnvelope.vpn',
            'because' => 'The tunnel\'s exit and whether traffic leaves through it. VPN verification reaches this app as findings in the doctor report, and a failed one as an affected item of the health summary.',
        ],
        [
            'path' => 'DashboardEnvelope.health.affected[].onset',
            'because' => 'When the check went wrong. `N27-R19` says which problems are new by it, and '
                . '`/api/news` carries the same moment for each problem, so that read is where it is taken. '
                . 'The health summary draws what is wrong, not since when.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].onset',
            'because' => 'When the check went wrong, the same moment `/api/news` carries for it, which is '
                . 'where `N27-R19` takes it. The diagnosis screen draws each finding\'s verdict and remedy, '
                . 'and no requirement asks it to say since when.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].said',
            'because' => 'A summary line beside the meaning. `N2-R3` has a finding carry its code, its meaning '
                . 'and its remedy, and a second sentence saying roughly the meaning again is the core being '
                . 'chatty rather than a fact a screen is short of.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.note',
            'because' => 'A note on a check that passed. `N2-R3` is about what a finding must carry when '
                . 'something is wrong, and nothing is.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.cause',
            'because' => 'The whole error again, nested under the finding it explains. The app attributes a '
                . 'finding to what caused it from `caused_by`, which names the check — a name a screen can show '
                . 'two rows up. Reading the nested copy would give one finding two accounts of itself that can '
                . 'disagree, and `G4-R3` asks for the cause reported rather than each symptom, not for both.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.summary',
            'because' => 'What the check found, in a sentence, before the meaning explains it. A screen shows '
                . 'the code, the meaning, the remedies and what the core said underneath, which is `N2-R3` and '
                . '`G4-R4` together; a fifth line saying the meaning shorter is the one an operator skips.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.remedies[].detail',
            'because' => 'A remedy is an action an operator takes. `N2-R3` has it carried in the words the core '
                . 'produced, and the action is those words — a second line under each one turns a list of things '
                . 'to try into a page to read.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.remedy.detail',
            'because' => 'The same field on the single remedy an unverified verdict offers, and the same answer.',
        ],
        [
            'path' => 'ErrorEnvelope.remedies[].detail',
            'because' => 'The same again on a refusal. An error body reaches the operator as an obstacle, which '
                . 'is one of four sentences this app has written and not a page of the core\'s.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.steps',
            'because' => 'Every step of a plugin\'s recipe and what each came to, where a run of them stopped '
                . 'part-way. This app installs no plugin and runs no recipe, so no screen here has a run to '
                . 'account for, and no companion requirement asks for one — `N1-R17`.',
        ],
        [
            'path' => 'ErrorEnvelope.steps',
            'because' => 'The same steps on a refusal, and the same answer: the refusal reaches the operator as '
                . 'an obstacle, and nothing this app asks for runs a recipe.',
        ],
        [
            'path' => 'FrontDoorEnvelope.reaches',
            'because' => WhatThisAppDoesNotRead::REACHED_FROM_HERE,
        ],
        [
            'path' => 'FrontDoorEnvelope.beside[].reaches',
            'because' => WhatThisAppDoesNotRead::REACHED_FROM_HERE,
        ],
        [
            'path' => 'FrontDoorEnvelope.unaddressed',
            'because' => WhatThisAppDoesNotRead::WHY_NO_ADDRESS,
        ],
        [
            'path' => 'FrontDoorEnvelope.beside[].unaddressed',
            'because' => WhatThisAppDoesNotRead::WHY_NO_ADDRESS,
        ],
        [
            'path' => 'FormsEnvelope.forms[].name',
            'because' => 'What a form is called, in the stack\'s words. The `id` is what `up`, `down` and '
                . '`restart` are told, and a control here shows the id so that its label and its request '
                . 'cannot disagree. The stack\'s own name beside it would read better, and no requirement in '
                . '`N2` asks for it — raise it before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'FormsEnvelope.forms[].description',
            'because' => 'What a form is for, in one line of the stack\'s. `N18-R4` has what a form would '
                . 'start shown before it is started, and that is the `preview` reading rather than this '
                . 'line; nothing asks for the line on its own.',
        ],
        [
            'path' => 'FormsEnvelope.forms[].composable',
            'because' => 'Whether a form can run alongside another. This app starts one form per tap, and a '
                . 'combination the stack cannot compose is refused by the stack in its own words, which is '
                . 'an answer. Saying it before the choice is made is a screen `N18` has not reached.',
        ],
        [
            'path' => 'LifecycleEnvelope.unvetted',
            'because' => WhatThisAppDoesNotRead::THE_OPERATORS_OVERLAY,
        ],
        [
            'path' => 'LifecycleEnvelope.action',
            'because' => 'The Compose subcommand that was run. The screen judges the report against the verb the '
                . 'operator agreed to, which it sent and holds; reading the subcommand to decide would put a '
                . 'second answer beside that one, for `JobEnvelope.action`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.forwarding',
            'because' => 'What starting did about the VPN\'s forwarded port, where it did anything. No `N` '
                . 'requirement asks what a verb came to to carry it: `N2-R9` has VPN verification reachable, '
                . 'which is a reading of the tunnel rather than a sentence on one start. Raise it against the '
                . 'spec before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'LifecycleEnvelope.forwarded',
            'because' => 'The VPN\'s forwarded port before a start and after it, and whether every client takes it. '
                . 'No `N` requirement asks what a verb came to to carry it, for `LifecycleEnvelope.forwarding`\'s '
                . 'reason: `N2-R9` has VPN verification reachable, which is a reading of the tunnel rather than '
                . 'of one start.',
        ],
        [
            'path' => 'LifecycleEnvelope.watched',
            'because' => 'What holding the outside watcher to the stack\'s monitors came to on a verb, where it was more than held already. No `N` requirement asks what a verb came to to carry it: `N16-R1` to `N16-R4` ask for the watcher\'s own readings, which are a reading of the watcher rather than a sentence on one start (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.passing',
            'because' => 'Why the pass service was left out of the project a start wrote, where the stream guard is '
                . 'filled and it was. No `N` requirement asks what a verb came to to carry it: `N18-R3` has a '
                . 'service filtered out of a form shown with its reason, which is read off `plan.filtered`, and '
                . 'the pass service is lemonfiber\'s own, placed beside the guard rather than brought by a form. '
                . 'Raise it against the spec before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'LifecycleEnvelope.fencing',
            'because' => 'Why the addresses of the engine\'s host were not asked or kept for a fence, on a start where a service is fenced. No `N` requirement asks what a verb came to to carry it: a fenced service a start holds back does not run, and what `N16-R6` asks a start to name is what did not come back, which is read (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.unfenced',
            'because' => 'Each fenced service a start holds back because no fence can be written for it, in the stack\'s words. What `N16-R6` asks a start to name is what did not come back, which is read off the services it answers with; no `N` requirement asks for the stack\'s sentence on why (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.moves[].configured_by',
            'because' => 'The adapter that writes the configuration a moved service reads, once the move is taken. `N2-R31` asks a move in place to name the stack\'s own service and the plugin that would take its place, which are read; no `N` requirement asks it to name the adapter (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.moves[].approvals',
            'because' => 'As `LifecycleEnvelope.installing[].approvals`: a move in place installs its plugin, and what it would be approved by is the same.',
        ],
        [
            'path' => 'LifecycleEnvelope.moves[].taking',
            'because' => 'As `LifecycleEnvelope.installing[].approvals`: the services a moved plugin has take a privileged shape are what those approvals would be given for.',
        ],
        [
            'path' => 'LifecycleEnvelope.networks_created',
            'because' => 'Every network of the project the engine held none of, created before a start or named by a rehearsal. No `N` requirement asks what a verb came to to name a network, for `LifecycleEnvelope.swept`\'s reason (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.networks_recreated',
            'because' => 'Every network the engine held in another shape than the project gives it, taken away and created again before a start or named by a rehearsal. No `N` requirement asks what a verb came to to name a network, for `LifecycleEnvelope.swept`\'s reason (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.swept',
            'because' => 'Every network the engine held for the project that the project no longer declares, taken away before a start or named by a rehearsal. No `N` requirement asks what a verb came to to name a network: what `N16-R6` asks a start to name is what did not come back, which is read.',
        ],
        [
            'path' => 'LifecycleEnvelope.status',
            'because' => 'The exit status of the command. What the verb came to is read off the condition and '
                . 'off each service the stack waited for, which say what came back; a process status beside '
                . 'them is a second answer about the same run and names nothing `N16-R6` asks to be named.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.installing',
            'because' => 'Empty on every plan but a preview\'s, for `PreviewEnvelope.installing`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.offer',
            'because' => 'Unset on every plan but a preview\'s, for `PreviewEnvelope.offer`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.dropped',
            'because' => 'The profiles the verb left out, each with what it would need. `filtered` says the '
                . 'same service by service, which is what the report draws, for `PreviewEnvelope.dropped`\'s '
                . 'reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.filtered[].profile',
            'because' => 'Which profile a service left out belongs to, for `PreviewEnvelope.filtered[].profile`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.footprint',
            'because' => 'What the stack estimated the services would need. It is drawn before a start, as the '
                . 'rehearsal (`N18-R5`); after one, what came back is the answer, and an estimate beside it '
                . 'would read as a measurement of what is running, which `N18-R5` refuses.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.forms',
            'because' => 'The forms the operator named, repeated back. The screen sent the one it is about and '
                . 'draws the report under that name, for `PreviewEnvelope.forms`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.profiles',
            'because' => 'The profiles the verb activated, for `PreviewEnvelope.profiles`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.vanished',
            'because' => 'Each installed plugin naming a form this stack no longer declares, for `PreviewEnvelope.vanished`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.running',
            'because' => 'Which of the services were already running when the verb was asked for. It is drawn '
                . 'before a start, from the rehearsal (`N18-R10`); after one, `services` says where each ended up '
                . 'and is read, and a list of what was up beforehand would describe a moment already past.',
        ],
        [
            'path' => 'LifecycleEnvelope.plan.services',
            'because' => 'The services the plan named. Where the stack waited for them, `services` says where '
                . 'each ended up and is read; the plan\'s list beside it would name them twice. Where it did '
                . 'not wait, which is a stop, the listing read afterwards says where they stand.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].criticality',
            'because' => 'How much a service\'s absence costs. `N16-R6` asks for what did not come back to be '
                . 'named, which is its name and where it stood; the service\'s own frame draws how much it '
                . 'matters, off the listing read now rather than a report of a moment ago.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].depends_on',
            'because' => 'What a service will not work without. Drawn on the service\'s own frame off the '
                . 'listing, for `services[].criticality`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].describes',
            'because' => 'What a service is for, in the stack\'s words, for `StatusEnvelope.services[].describes`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].exit',
            'because' => 'What a service exited with. Drawn on the service\'s own frame off the listing, which '
                . 'carries the same field, for `services[].criticality`\'s reason.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].forms',
            'because' => 'The forms that brought a service in. `N18-R1` has that drawn where what is running is '
                . 'listed, and it is, off the listing; the report names what did not come back.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].id',
            'because' => 'The service\'s identifier. The report names a service by what an operator reads, and '
                . 'nothing on it is asked for by identifier.',
        ],
        [
            'path' => 'LifecycleEnvelope.services[].profile',
            'because' => 'The compose profile a service belongs to, for `StatusEnvelope.services[].profile`\'s reason.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].access',
            'because' => 'What one member is allowed — administrator, disabled, which libraries, which ratings. '
                . 'Nothing reads it because nothing may act on it: what a member can do is the core\'s answer, '
                . 'and a surface holding the entitlement is a surface that could hide a control on its own '
                . 'reading of it, which `N3-R3` refuses. The app asks and the core refuses, which is why this '
                . 'stays unread even though the member\'s own reading is now narrowed to them. '
                . '`app-modules/household/src/README.md` holds the rest.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].asking',
            'because' => 'What one member has left of an allowance and when it comes back, in parts: a policy, '
                . 'a standing, two counts, an instant. `N3-R4` and `N3-R5` have this told to the member before '
                . 'they ask and it is — off `to_hand_over`, which carries the same facts as sentences the core '
                . 'wrote. Reading the parts as well would be a surface assembling its own wording for *within a '
                . 'limit*, which is a permission model with a template around it. The operator\'s reading of '
                . 'this payload (`N2-R11`) is about requests awaiting a decision rather than somebody\'s quota.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].last_seen',
            'because' => 'When a member was last about. The same block, and the same distinction — `N2-R13` has '
                . 'a *reading* carry its age, which is how old this app\'s answer is rather than how long ago '
                . 'somebody opened a client.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].kind',
            'because' => 'The kind of title a request asks for, as a value. `media` says what it is in the household\'s words, which is read and is what says a whole artist, author or series; this says the same as the kind the curator files it under.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].unit',
            'because' => 'What an ask for music or books asks for, as a value. `media` says the same in the household\'s words, which is read, for `HouseholdEnvelope.members[].requests[].kind`\'s reason.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].waiting_days',
            'because' => 'How long a request has waited. Genuinely operator-facing — a fortnight is a different '
                . 'decision from an hour — and no requirement in `N1` to `N4` asks for it. Raise it against the '
                . 'spec before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].refused.expired',
            'because' => 'Whether a decline has lapsed. `N3-R7` has a refused request carry the reason it was '
                . 'given, which is what this app reads off `reason` and `at`; whether the refusal still stands '
                . 'is the stack\'s answer to somebody asking again, and nothing here asks again.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].refused.told',
            'because' => 'That the member was told, and who. `D7-R7` has a decline reach them by name and the '
                . 'stack is what reaches them; a screen here reporting that a notification was sent would be '
                . 'this app describing a message it neither sent nor can see.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].arrived',
            'because' => 'When the title arrived on the media server. A request is drawn by where it stands, '
                . 'and no companion requirement asks a screen to say when it arrived — raise it against the '
                . 'spec before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].shelf_id',
            'because' => 'The media server\'s handle for the title once it has arrived, the one the held read '
                . 'names it by. No screen opens a title from a request, so there is nothing for the handle '
                . 'to find.',
        ],
        [
            'path' => 'HouseholdEnvelope.members[].requests[].year',
            'because' => 'The year the title came out. `N2-R11` asks for enough to decide on, and the title '
                . 'beside it is what a person recognises; no requirement asks for the year — `N1-R17`.',
        ],
        [
            'path' => 'JobEnvelope.action',
            'because' => 'Which action the stack acknowledged. The caller already knows — it is the one that '
                . 'just asked — so reading it to check would be this app telling a stack what it had been asked, '
                . 'and reading it to decide would put a second answer beside the one the call site is holding.',
        ],
        [
            'path' => 'ErrorEnvelope.retry_after',
            'because' => 'No reader here opens it: the wait a refusal names reaches the app as sdk-php\'s '
                . '`TooManyAttempts::seconds()`, and the core sends the same seconds in `Retry-After` (`ARCH-R138`). '
                . 'A refused sign-in draws its wait from there.',
        ],
        [
            'path' => 'DoctorEnvelope.findings[].verdict.retry_after',
            'because' => 'How long a check that warned says to wait before asking again. A finding shows its '
                . 'code, meaning and remedies (`N2-R3`), and Health is run when the operator asks for it; no '
                . 'companion requirement asks a finding to time the next run — `N1-R17`.',
        ],
        [
            'path' => 'ErrorEnvelope.cause',
            'because' => 'What lay under a refusal, as whatever shape the check that raised it had. `N1-R10` '
                . 'has the app tell a refused credential from a stack that is not answering, and it decides '
                . 'that from the response rather than from a body — a stack that is asleep sends no envelope '
                . 'at all, so a reading that depended on one would work only where it was least needed.',
        ],
        [
            'path' => 'ErrorEnvelope.detail',
            'because' => 'No reader here opens it: the SDK\'s `Refusal` does, and it quotes what a service '
                . 'said, fit to show to the person who asked and not to log, report or forward. A refused '
                . 'bundle, a run the stack would not put back and a copy it will not restore carry it from '
                . 'there to the screen that asked as `WhatTheRefusalNamed`, and every other refusal reaches '
                . 'the operator as an obstacle, which is one of four sentences this app has written.',
        ],
        [
            'path' => 'HeldEnvelope.id',
            'because' => 'Which machine the shelf was read from, echoed back. This app asked a stack it '
                . 'already holds, over a connection pinned against that stack\'s fingerprint, so reading '
                . 'the answer\'s idea of which machine it is would be a second opinion about something '
                . 'already settled — and the only way the two could ever differ is a connection that went '
                . 'somewhere else, which the pin refuses before a body is read.',
        ],
        [
            'path' => 'HeldEnvelope.member',
            'because' => 'Whose shelf it is, echoed back. The app named the member in the request, so this '
                . 'is the same value returning; trusting the answer\'s copy over the one it sent would let a '
                . 'stack decide who is looking, which is the decision the signed-in identity makes. A screen '
                . 'showing a member their own name is not what a shelf is for.',
        ],
        [
            'path' => 'HeldEnvelope.holdings[].poster',
            'because' => 'Where a holding\'s poster is served at the door. An image there is fetched with '
                . 'the member\'s grant over the door\'s pin, and nothing in this app fetches one: it issues no '
                . 'request of its own and the bridge fetches only what the player plays. Every poster is '
                . 'lettered with its name (`N3-R24`).',
        ],
        [
            'path' => 'HeldEnvelope.holdings[].backdrop',
            'because' => 'Where a holding\'s backdrop is served at the door, for `holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'HeldEnvelope.holdings[].stream_from',
            'because' => 'Where a holding streams from. Play, on the title\'s own page (`N3-R22`) and across '
                . 'Home, asks `/api/held/{id}` for that one title as it is pressed; the shelf\'s copy would be a '
                . 'second, older answer to the question Play asks.',
        ],
        [
            'path' => 'HeldEnvelope.holdings[].door',
            'because' => 'The door\'s fingerprint beside a holding\'s location, for `holdings[].stream_from`\'s reason.',
        ],
        [
            'path' => 'HeldEnvelope.holdings[].unlocated',
            'because' => 'Why a holding has no location, for `holdings[].stream_from`\'s reason.',
        ],
        [
            'path' => 'HeldEnvelope.findings[].code',
            'because' => 'The code that names what stood in the way of reading the shelf. A member is shown the '
                . 'sentence the core wrote, which is the whole of what Home says, and no requirement asks this '
                . 'app to word an obstacle again by its code or to show a member a code at all.',
        ],
        [
            'path' => 'HeldEnvelope.findings[].remedy',
            'because' => 'What to do about what stood in the way of reading the shelf. It is something to do at '
                . 'the machine, which is the operator\'s, and a member is told only that the shelf could not be '
                . 'read, in the core\'s sentence.',
        ],
        [
            'path' => 'HouseholdEnvelope.allows',
            'because' => 'What the house\'s own policy allows in a period, said about the house. A member is '
                . 'told what applies to *them* in `to_hand_over`, written to them by the core and rendered '
                . 'unchanged, so a house-level sentence beside it would be a second statement of the same rule '
                . 'and able to disagree with the first the day one member is treated differently. The '
                . 'operator\'s reading of this payload is about requests awaiting a decision rather than about '
                . 'the house\'s defaults. `app-modules/household/src/README.md` holds the rest.',
        ],
        [
            'path' => 'HouseholdEnvelope.filtering',
            'because' => 'What the limits on this household are and are not. The same answer as `allows`: it '
                . 'is said about the house, and what a member reads is the core\'s sentences written to them.',
        ],
        [
            'path' => 'HouseholdEnvelope.policy',
            'because' => 'What happens to what the household asks for where nobody chose otherwise for one '
                . 'person. The house\'s default, and a member is owed what applies to them rather than what '
                . 'applies by default — which `to_hand_over` already says to them in the core\'s own words.',
        ],
        [
            'path' => 'DashboardEnvelope.health.affected[].acknowledged',
            'because' => 'Whether the operator declined the item\'s fix, which the stack remembers so it stops '
                . 'offering that fix until the fault clears and comes back. The item stands and is counted '
                . 'either way, and the summary draws it as it draws every other; no `N` requirement asks it to '
                . 'mark a declined fix. Raise it against the spec before reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'DashboardEnvelope.transfers.data[].eta',
            'because' => 'How long a moving download has left. A run that disturbs names each download it '
                . 'interrupts by what it is (`N30-R2`), and no requirement asks how far off each one is; a figure '
                . 'that moves every second is one this app would draw late.',
        ],
        [
            'path' => 'DashboardEnvelope.transfers.data[].progress',
            'because' => 'How far along a moving download is. A run that disturbs names each download it '
                . 'interrupts by what it is (`N30-R2`), and no requirement asks how far along it got.',
        ],
        [
            'path' => 'DashboardEnvelope.transfers.data[].protocol',
            'because' => 'How a moving download is fetched. A run that disturbs names each download it '
                . 'interrupts by what it is (`N30-R2`), and no requirement asks how it arrives.',
        ],
        [
            'path' => 'DashboardEnvelope.transfers.data[].speed',
            'because' => 'How fast a moving download is coming. A run that disturbs names each download it '
                . 'interrupts by what it is (`N30-R2`); a speed moves every second, and no requirement asks for '
                . 'it beside the name.',
        ],
        [
            'path' => 'DashboardEnvelope.transfers.data.reason',
            'because' => 'Why the stack could not say which downloads are moving. A run that disturbs names '
                . 'the downloads the stack reported moving (`N30-R2`); where it could report none, there is '
                . 'nothing to name, and no requirement asks the reason beside a check about to run.',
        ],
        [
            'path' => 'LifecycleEnvelope.secured',
            'because' => 'What asking the egress guard to take up its control credential came to on a start. No `N` requirement asks what a verb came to to carry it: an install\'s account names it, and what `N16-R6` asks a start to name is what did not come back, which is read (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.installing[].offer',
            'because' => 'The name one part\'s install offer goes by. The report\'s own `offer` answers them all, and the web API\'s `up` takes no offer, so the phone gives no yes to it (`N2-R36`).',
        ],
        [
            'path' => 'LifecycleEnvelope.installing[].approvals',
            'because' => 'Each line a part\'s install would be approved by, and each service in it that takes a privileged shape with what the shape gives it (`ARCH-R475`). `N25-R11` asks the app to approve a shape for a plugin\'s own install and update, and no `N` requirement asks it of a start, a switch or an update of the stack. This app sends no approval in `approved`, so the stack refuses a start whose install takes a shape with nothing of the form written or started, and keeps a move that takes one on offer, naming the service and why (`N1-R17`).',
        ],
        [
            'path' => 'LifecycleEnvelope.installing[].taking',
            'because' => 'As `LifecycleEnvelope.installing[].approvals`: the services that take a privileged shape are what those approvals would be given for.',
        ],
    ];
}
