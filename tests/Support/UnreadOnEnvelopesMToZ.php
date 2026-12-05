<?php

declare(strict_types=1);

namespace Tests\Support;

/**
 * The paths this app does not read on an envelope named `M` to `Z`, and why.
 *
 * `PluginsEnvelope` has a class of its own, {@see UnreadOnThePluginsEnvelope}.
 *
 * Part of {@see WhatThisAppDoesNotRead::rows()}.
 */
final readonly class UnreadOnEnvelopesMToZ
{
    /** @var list<array{path: string, because: string}> */
    public const array ROWS = [
        [
            'path' => 'NewsItemsEnvelope.requests[].asked',
            'because' => 'When a request in the news was asked for. The news lists requests in the core\'s order, newest asked first, and no requirement asks a row to say when (`N1-R17`).',
        ],
        [
            'path' => 'NewsItemsEnvelope.requests[].kind',
            'because' => 'The kind of title a request in the news asks for. The news names a request by its title and who asked, and no requirement asks it to say the kind (`N1-R17`); the household\'s list says it.',
        ],
        [
            'path' => 'NewsItemsEnvelope.requests[].unit',
            'because' => 'What an ask for music or books in the news asks for, for `NewsItemsEnvelope.requests[].kind`\'s reason.',
        ],
        [
            'path' => 'NotifyEnvelope.rehearsed',
            'because' => 'Whether the answer was a rehearsal. Where alerts go is only read, never rehearsed, so every answer the app reads is the machine as it stands.',
        ],
        [
            'path' => 'NotifyMineEnvelope.rehearsed',
            'because' => 'Whether the answer was a rehearsal. The app sends no rehearsal of a member\'s choice of how they are told, so every answer it reads is one carried out.',
        ],
        [
            'path' => 'MusicEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'PlayingEnvelope.member',
            'because' => 'The member a report was narrowed to, which is empty for the operator\'s whole-household report and never asked for: the operator sees every session, and no screen narrows it.',
        ],
        [
            'path' => 'PlayingEnvelope.sessions[].medium',
            'because' => 'What kind of thing a session plays. An episode is told apart by its series, which is read and drawn; `N2-R28` asks for the title or the series, season and episode, and no requirement asks for the kind beside them.',
        ],
        [
            'path' => 'PlayingEnvelope.sessions[].member_id',
            'because' => 'The media server\'s identifier for the member watching. `N2-R28` asks for the member, and the name beside it is what the operator recognises; nothing opens a member from this screen.',
        ],
        [
            'path' => 'PushEndpointEnvelope.host',
            'because' => 'The push service the stack reaches this phone through. The phone confirms the registration by the `fingerprint` of the address it sent, the switch names the distributor by what it is called (`N4-R29`), and no requirement asks a screen to name the host.',
        ],
        [
            'path' => 'PushEndpointEnvelope.registered',
            'because' => 'When the stack registered the endpoint. The switch says whether the stack wakes this phone (`N4-R26`), and no requirement asks when it began to.',
        ],
        [
            'path' => 'PushEndpointEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'PushEndpointsEnvelope.endpoints',
            'because' => 'Every phone the stack wakes, after one was removed. This phone removes only its own endpoint, read back by name from `removed`, and no requirement asks it to list another phone\'s.',
        ],
        [
            'path' => 'PushEndpointsEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'QualityEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'RanEnvelope.due',
            'because' => 'Whether a time fell due or a run was asked for at once. This app asks only at once, where it always holds; whether anything ran is read off `ran` and `held` (`N2-R41`).',
        ],
        [
            'path' => 'RanEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'RanEnvelope.service',
            'because' => 'The service the run was of, which is the one this app just asked to run and names from the schedule it read.',
        ],
        [
            'path' => 'RanEnvelope.skipped',
            'because' => 'The times that fell due while this run went. The schedule is read again once the stack answers, and it carries each service\'s count (`N2-R39`).',
        ],
        [
            'path' => 'RemovalEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'RepairEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'ReplacementEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'ResetEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'RestoreEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'SettingsEnvelope.unvetted',
            'because' => WhatThisAppDoesNotRead::THE_OPERATORS_OVERLAY,
        ],
        [
            'path' => 'SettingsEnvelope.settings[].environment',
            'because' => 'The environment file\'s key a setting is held under. A setting is listed and changed by its name, with each service and the variable it reads it into (`N25-R12`); where the stack writes it is the stack\'s.',
        ],
        [
            'path' => 'SpaceEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'StopSeedingEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'SubstitutionEnvelope.rehearsed',
            'because' => 'Whether a choice of filler was rehearsed. lemonfiber answers a choice\'s reading as the reading itself, with this `false` whether or not `dry_run` was sent; whether anything was written is `applied`, which is read.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.setting',
            'because' => 'The setting a choice of filler is recorded under, in lemonfiber\'s own spelling of it. The screen says the same thing in the operator\'s terms, from the capability and the service that would answer it.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.leaves_behind[].kind',
            'because' => 'The stable id of a kind of thing that stays behind. `N5-R14` asks for each in the stack\'s words, which `said` carries; the id tells kinds apart for a machine, not for an operator.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.leaves_unfilled[].native',
            'because' => 'As `WiringEnvelope.unfilled[].native`: a capability the substitution leaves unanswered is drawn as lost, which it is, and no requirement asks which upstream API its ask talks in.',
        ],
        [
            'path' => 'SubstitutionEnvelope.unvetted',
            'because' => WhatThisAppDoesNotRead::THE_OPERATORS_OVERLAY,
        ],
        [
            'path' => 'StoredEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'UninstallEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'UpdateEnvelope.moves[].configured_by',
            'because' => 'As `LifecycleEnvelope.moves[].configured_by`: `N2-R31` asks an update\'s confirmation to name each move\'s service and the plugin that would take its place, which are read, and no `N` requirement asks it to name the adapter that writes the moved service\'s configuration (`N1-R17`).',
        ],
        [
            'path' => 'UpdateEnvelope.moves[].approvals',
            'because' => 'As `LifecycleEnvelope.installing[].approvals`: an update takes a move in place, and what it would be approved by is the same.',
        ],
        [
            'path' => 'UpdateEnvelope.moves[].taking',
            'because' => 'As `LifecycleEnvelope.installing[].approvals`: the services a moved plugin has take a privileged shape are what those approvals would be given for.',
        ],
        [
            'path' => 'UpdateEnvelope.unvetted',
            'because' => WhatThisAppDoesNotRead::THE_OPERATORS_OVERLAY,
        ],
        [
            'path' => 'UpdateEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'UpgradeEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'WatchEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'WatchedEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'PartWayEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'PartWayEnvelope.id',
            'because' => 'The member it was read for, by the media server\'s id, echoed back, for `HeldEnvelope.member`\'s reason: the app named the member in the request.',
        ],
        [
            'path' => 'PartWayEnvelope.member',
            'because' => 'The member it was read for, by name, echoed back, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'PartWayEnvelope.available',
            'because' => 'Whether the library could be reached when it was read. Home reads that off the shelf, '
                . 'asked beside this, and says it there once; a row of what the member was part-way through '
                . 'that the library could not answer has nothing in it, and a row with nothing in it is not drawn.',
        ],
        [
            'path' => 'PartWayEnvelope.findings',
            'because' => 'What the core found while reading it, for `PartWayEnvelope.available`\'s reason: the '
                . 'shelf\'s own findings are what Home says.',
        ],
        [
            'path' => 'PartWayEnvelope.part_way[].poster',
            'because' => 'Where its poster is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'PartWayEnvelope.part_way[].backdrop',
            'because' => 'Where its backdrop is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'PartWayEnvelope.part_way[].unlocated.code',
            'because' => 'The code that names why an item has no location, for `HeldEnvelope.findings[].code`\'s reason.',
        ],
        [
            'path' => 'PartWayEnvelope.part_way[].unlocated.remedy',
            'because' => 'What to do about an item having no location, for `HeldEnvelope.findings[].remedy`\'s reason.',
        ],
        [
            'path' => 'PairingEnvelope.material.stack',
            'because' => 'The stack\'s own identifier, carried inside the pairing line for the other phone to know this stack by. Nothing on the screen that makes the code names it, and no requirement asks it to.',
        ],
        [
            'path' => 'PairingEnvelope.until',
            'because' => 'When the code stops being good, written as a date and a time in UTC. The screen says the same moment, `material.expires`, as the clock on the phone holding it reads, which is the time somebody pairing a phone is looking at.',
        ],
        [
            'path' => 'RestoreEnvelope.would.manifest.scope.trees[].archive_path',
            'because' => 'Where each tree of an existing setup sits inside the archive, for `BackupEnvelope.scope.trees[].archive_path`\'s reason.',
        ],
        [
            'path' => 'RestoreEnvelope.done.scope.trees[].archive_path',
            'because' => 'Where each tree of an existing setup sits inside the archive, for `BackupEnvelope.scope.trees[].archive_path`\'s reason.',
        ],
        [
            'path' => 'RestoreEnvelope.would.manifest.members[].archive_path',
            'because' => 'Where each thing a copy holds sits inside the archive. What it is called is read and listed as what putting it back would overwrite; the place inside the file is the archive\'s own layout.',
        ],
        [
            'path' => 'RestoreEnvelope.would.manifest.data_root',
            'because' => 'The data root the copy was taken against. Where that differs from this machine\'s, the stack says so in `relocation`, which is read and drawn before the yes; where it does not, the data goes back where it was, which the screen says.',
        ],
        [
            'path' => 'RestoreEnvelope.would.manifest.schema',
            'because' => 'The archive format. Whether this machine can read it is the stack\'s decision, and one it cannot is refused before anything is listed, so a listing that arrives is one it can restore.',
        ],
        [
            'path' => 'RestoreEnvelope.would.manifest.sensitive',
            'because' => 'Whether the copy carries credentials, as its own account of itself records it. The copy\'s report says so when it is taken, and every capture the stack takes carries them; `N6` asks nothing of a restore\'s listing about it.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.id',
            'because' => 'The identifier, inside a service, of what a removal or a reconfigure is about. What each reversal was against is drawn from `target` and what going back did from `does`; an identifier inside a service names nothing an operator can look up from a phone.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.resource',
            'because' => 'The kind of resource, inside a service, a removal or a reconfigure is about. `target` names the service and `does` what going back did, and both are drawn; the resource kind is the instruction the stack carried out with.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.key',
            'because' => 'The setting a restore put back, or the file key a withdrawal took a region out of. `target` and `does` are drawn for every reversal; the key is the instruction the stack carried out with.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.value',
            'because' => 'What a setting was put back to. A value can be a credential, and this app draws no value a reversal carries, which is the line `N6-R7` draws for what the stack holds.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.wrote',
            'because' => 'What lemonfiber had written to a setting, carried so the stack can tell its own work from the operator\'s before it acts, and a value that can be a credential. A setting somebody chose since is reported in `left` with why, which is read.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.path',
            'because' => 'The file a deletion or a withdrawal acted on. `target` names what the change was against and is drawn; the path is on a machine the operator has no filesystem in front of.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.owner',
            'because' => 'Whose region a withdrawal takes out, as the file\'s markers name it: the stack\'s check that the region is its own. A region edited since is reported in `left` with why, which is read.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.written',
            'because' => 'The checksum of the region a withdrawal takes out: the stack\'s check that it is still its own work, and a number that means nothing on a screen.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.current',
            'because' => 'The version a run moved a service to, which a repin checks is still running. The stack carries no repin out: a run carried out reports it in `left` with why, which is read, and a rehearsal names it with `does`, which is drawn.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.name',
            'because' => 'The name of the key a revoke takes away or a reinstatement would make good again. `target` names what the change was against and `does` says a key is revoked or reinstated, and both are drawn; no requirement asks this app to name a key (`N1-R17`).',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.recorded',
            'because' => 'What lemonfiber recorded in a setting of its own store, which a resettle checks is still there before it puts the setting back: the stack\'s check that the work is its own, and a value that can be a credential. A setting changed since is reported in `left` with why, which is read.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.earlier',
            'because' => 'The fingerprint of the secret a rehold puts back. A fingerprint of a secret means nothing on a screen, and this app draws nothing a secret store holds (`N6-R7`).',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.give',
            'because' => 'Whether a regrant gives a grant back or ends the one the change gave. The reversal is drawn by what it does and its target, which `regrant` says, and no requirement asks for the direction apart from it.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.grant',
            'because' => 'The grant a regrant gives back or ends, named by the setting the credential is held under and never by its value. No requirement asks this app to list a plugin\'s grants, so it is drawn by what it does and its target alone.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.plugin',
            'because' => 'The plugin a regrant gives a grant back to or takes one from. The reversal is drawn by what it does and its target, and no requirement asks for the plugin apart from it.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.filed',
            'because' => 'The environment file\'s setting a secret goes back to, where it was moved out of one. `target` names what the change was against and `does` says the secret is put back, and both are drawn; the file\'s setting is the instruction the stack carries out with.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.kept',
            'because' => 'The fingerprint of what lemonfiber kept, which a rehold checks is still there: the stack\'s check that the work is its own. A secret changed since is reported in `left` with why, which is read.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.previous',
            'because' => 'The version a repin would put back, for `UndoEnvelope.reversed[].action.current`\'s reason.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.field',
            'because' => 'The field of a service\'s own resource a reconfigure puts back. `target` names the service and `does` says its own setting went back, and both are drawn; a service that did not answer is reported in `left` with why, which is read.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.from',
            'because' => 'Where a move back puts a service\'s state again. `target` names what the change was against and `does` says its state went back, and both are drawn; the path is on a machine the operator has no filesystem in front of.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.to',
            'because' => 'Where a moved service\'s state is, or where a kept copy of a volume is, for `UndoEnvelope.reversed[].action.from`\'s reason.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.volume',
            'because' => 'The volume a kept copy was taken from. `target` names what the change was against and `does` says the copy is kept and the volume was never changed, and both are drawn; no requirement asks this app to name a volume (`N1-R17`).',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.kind',
            'because' => 'The kind of media a curator files a release it grabs again under. `target` names what the change was against and `does` says the release is grabbed again, and both are drawn; no requirement asks a reversal to name the kind of media (`N1-R17`).',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.title',
            'because' => 'The curator\'s own id for the title a regrab is about. An id inside a service names nothing an operator can look up from a phone, for `UndoEnvelope.reversed[].action.id`\'s reason.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.release',
            'because' => 'The fingerprint of the release a regrab asks for again, the instruction the curator carries out with. A fingerprint means nothing on a screen, and `does` says the release is grabbed again, which is drawn.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.reference',
            'because' => 'The curator\'s own reference for what an unask removes, the instruction the curator carries out with. A reference inside a service names nothing an operator can look up from a phone, for `UndoEnvelope.reversed[].action.id`\'s reason, and `does` says what is removed, which is drawn.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.unit',
            'because' => 'What the ask an unask removes was for: an album or a whole artist, a book or a whole author or series. `target` names what the change was against and `does` says the ask is removed, and both are drawn; no requirement asks a reversal to name what an ask was for (`N1-R17`).',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.whole',
            'because' => 'Whether the curator held none of it before, which decides whether anything is removed at all. `does` says what going back does, which is drawn; no requirement asks a reversal to say what the curator held before (`N1-R17`).',
        ],
        [
            'path' => 'WatchEnvelope.would',
            'because' => 'The guard a run would keep — the data location, how often it looks, and the command it '
                . 'would run — which is exactly what a guard is owed before it starts. It is answered only by a '
                . 'rehearsal, and no argument the watch action takes over the web API asks for one, so no answer '
                . 'this app can ask for carries it: a guard started here is a real one, and its answer arrives '
                . 'without this. The gap is in `WhatTheContractDoesNotCarryTest`, and this is read the day an '
                . 'answer this app can ask for carries it.',
        ],
        [
            'path' => 'QualityEnvelope.overwritten',
            'because' => 'The hand-edited configuration a re-assert replaced, or a rehearsed one would, with the '
                . 'diff. Carried only where the preset was put back over a hand-edit, and this app does not '
                . 'offer that: `N24-R5` shows a hand-edit as respected and keeps the re-assert off this surface, '
                . 'so no answer it asks for carries one.',
        ],
        [
            'path' => 'QualityEnvelope.sync',
            'because' => 'Each curator\'s quality sync with its state, its difference from the preset and its proof (`ARCH-R481`). `N26-R8` and `N26-R9` ask for it on the operator\'s screen of what the automation is doing, which this app does not have, and the quality screen draws the choice the household made, which is read.',
        ],
        [
            'path' => 'QualityEnvelope.explained',
            'because' => 'One release\'s score explained. Carried only where the read is asked with `release` and `media_type`, which this app never sends, and no `N` requirement asks the app to explain a release\'s score (`N1-R17`).',
        ],
        [
            'path' => 'PreviewEnvelope.installing',
            'because' => 'Each part this build would install, offered before a start writes anything. A start '
                . 'answers with the same parts at the top of `lifecycle`, under `installing` and `offer`, '
                . 'and that is where the app reads them and asks for the yes.',
        ],
        [
            'path' => 'PreviewEnvelope.offer',
            'because' => 'The offer that takes the parts this build would install, for `PreviewEnvelope.installing`\'s reason.',
        ],
        [
            'path' => 'PreviewEnvelope.dropped',
            'because' => 'The profiles a start would leave out, each with what it would need. `filtered` '
                . 'says the same service by service, which is what an operator knows the stack by, and it '
                . 'is what the rehearsal reads.',
        ],
        [
            'path' => 'PreviewEnvelope.filtered[].profile',
            'because' => 'Which profile a service left out belongs to. The service is named, with what it '
                . 'would need; its profile is the stack\'s grouping of it and nothing an operator starts.',
        ],
        [
            'path' => 'StatusEnvelope.filtered[].profile',
            'because' => 'Which profile a service the running forms left out belongs to, for the reason '
                . 'the same field on the rehearsal is not read.',
        ],
        [
            'path' => 'PreviewEnvelope.forms',
            'because' => 'The forms the rehearsal was asked about, repeated back. The screen asked about one '
                . 'form and draws the rehearsal under that form\'s own name, so the echo says nothing the '
                . 'screen does not already hold.',
        ],
        [
            'path' => 'PreviewEnvelope.vanished',
            'because' => 'Each installed plugin naming a form this stack no longer declares, with those forms. It changes nothing this start does: what the form would start is in `services` and what it would leave out in `filtered` (`N18-R4`), and no requirement asks for the form names a plugin\'s manifest holds.',
        ],
        [
            'path' => 'PreviewEnvelope.profiles',
            'because' => 'The profiles a start would bring up. `N18-R4` asks for what would start and what '
                . 'would be left out, with the reason for each; the services are what would start, and a '
                . 'profile is the stack\'s grouping of them rather than something an operator starts.',
        ],
        [
            'path' => 'StatusEnvelope.forms',
            'because' => 'The forms this reading was asked about, which is not the forms the stack declares. '
                . '`/api/status` asks about none, so on the one reading of it this app makes the field is '
                . 'always empty — read as the stack\'s forms, it drew no form control against a real stack. '
                . 'The forms are read from `FormsEnvelope.forms`, the one answer that lists them.',
        ],
        [
            'path' => 'StatusEnvelope.disturbs.stopping_after_downloads',
            'because' => 'What stopping after the downloads finish would take away. `N2-R7` offers start, stop '
                . 'and restart, so this app has no verb this bound belongs to — and `N2-R8` states the bound on '
                . 'a disruptive action the operator is about to confirm, not on every verb the stack has.',
        ],
        [
            'path' => 'StatusEnvelope.disturbs.switching',
            'because' => 'What switching would take away, read off the status. A switch is offered by its own '
                . 'rehearsal, which names each service it would stop, start and keep (`N18-R11`); this bound '
                . 'beside it would be a second statement of the same cost, able to disagree with the first.',
        ],
        [
            'path' => 'StatusEnvelope.services[].profile',
            'because' => 'The compose profile a service belongs to. Profiles are how the stack assembles a '
                . 'form, and `B1` keeps them from the operator: they are not selectable (`B1-R8`), and the '
                . 'one place `N18` shows them is a form\'s preview before it is started (`N18-R4`), which '
                . 'is the `preview` reading rather than this field.',
        ],
        [
            'path' => 'StatusEnvelope.services[].describes',
            'because' => 'What a service is for, in the stack\'s words. Genuinely operator-facing — somebody '
                . 'reading a list of nineteen names would be better off knowing which is the one that fetches '
                . 'series — and no requirement in `N1` to `N4` asks for it. Raise it against the spec before '
                . 'reading it, which is `N1-R17`.',
        ],
        [
            'path' => 'TunedEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'TunedEnvelope.channel',
            'because' => 'The channel it was opened for, echoed back: the app named the channel it pressed, and a renewal or a stop names the stream.',
        ],
        [
            'path' => 'TunedEnvelope.member',
            'because' => 'The member it was opened for, by name, echoed back, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'TunedEnvelope.unlocated.code',
            'because' => 'The code that names why a channel has no location, for `HeldEnvelope.findings[].code`\'s reason.',
        ],
        [
            'path' => 'TunedEnvelope.unlocated.remedy',
            'because' => 'What to do about a channel having no location, for `HeldEnvelope.findings[].remedy`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'TitleEnvelope.id',
            'because' => 'The member the title was read for, by the media server\'s id, echoed back, for `HeldEnvelope.member`\'s reason: the app named the member in the request.',
        ],
        [
            'path' => 'TitleEnvelope.member',
            'because' => 'The member the title was read for, by name, echoed back, for `HeldEnvelope.member`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.poster',
            'because' => 'Where the title\'s poster is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason: '
                . 'the title\'s page letters its poster with its name (`N3-R24`).',
        ],
        [
            'path' => 'TitleEnvelope.title.backdrop',
            'because' => 'Where the title\'s backdrop is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].id',
            'because' => 'What the media server tells a season apart by. A season is drawn by its name, in the core\'s order, '
                . 'and nothing here asks for one season on its own.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].number',
            'because' => 'Where a season falls in the series. A season is drawn by its name, which the media server '
                . 'writes with its number in it, in the core\'s order.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].poster',
            'because' => 'Where an episode\'s picture is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].backdrop',
            'because' => 'Where an episode\'s backdrop is served at the door, for `HeldEnvelope.holdings[].poster`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].medium',
            'because' => 'What kind of thing an episode is, which is always an episode: it is listed under its season.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].year',
            'because' => 'The year an episode came out. The title\'s page dates the title, and an episode is drawn by its '
                . 'number, its name and how long it runs; no companion requirement asks for an episode\'s year.',
        ],
        [
            'path' => 'TitleEnvelope.title.unlocated.code',
            'because' => 'The code that names why the title has no location, for `HeldEnvelope.findings[].code`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.unlocated.remedy',
            'because' => 'What to do about the title having no location, for `HeldEnvelope.findings[].remedy`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].unlocated.code',
            'because' => 'The code that names why an episode has no location, for `HeldEnvelope.findings[].code`\'s reason.',
        ],
        [
            'path' => 'TitleEnvelope.title.seasons[].episodes[].unlocated.remedy',
            'because' => 'What to do about an episode having no location, for `HeldEnvelope.findings[].remedy`\'s reason.',
        ],
        [
            'path' => 'UpdateEnvelope.applied[].detail',
            'because' => 'What went wrong for one service, in the core\'s words. `N2-R18` has the app report '
                . 'how the update ended for each service and tell the four endings apart, which the row does. '
                . 'A detail line under each is `G4-R4`\'s shape and `G4-R4` is about an error; this is an '
                . 'outcome. Worth raising rather than assuming.',
        ],
        [
            'path' => 'UpdateEnvelope.applied[].from',
            'because' => 'The version a service came off. `N2-R18` asks what became of it, not what it was — '
                . 'and the app already says what the stack is on now.',
        ],
        [
            'path' => 'UpdateEnvelope.applied[].to',
            'because' => 'The version it was going to, and the same answer.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.releases[].patches',
            'because' => 'The same, for what a release fixes.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.releases[].released_on',
            'because' => 'When a release was published. `N2-R13` has a reading carry its age wherever it is '
                . 'shown, which is about how old the *app\'s* answer is rather than how old a release is.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.requirements',
            'because' => 'Which requirement each release shipped, with a link. That is the spec talking about '
                . 'itself, and an operator deciding whether tonight is the night is not reading requirement '
                . 'identifiers.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.running.carried',
            'because' => 'What the release in use brought forward from the one before it. The app reads a '
                . 'release\'s version, what it delivers, whether the household would notice and whether it was '
                . 'taken back, which is what `N2-R16` and `E5-R6` ask of it; the rest of the entry is a '
                . 'changelog screen nobody has asked for.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.running.patches',
            'because' => 'The same, for what the release in use fixes.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.running.released_on',
            'because' => 'The same, for when it was published.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.running.tag',
            'because' => 'The name the release was published under, beside the version it is. Two names for one '
                . 'release on one screen is the shape an operator reads as two releases, and `N2-R15` asks for '
                . 'the one the stack reports itself as being on.',
        ],
        [
            'path' => 'UpdateEnvelope.changelog.running.groups',
            'because' => 'The release notes for the version in use, grouped and entry by entry, and everything '
                . 'under them. `N2-R16` has the stack answer whether the household will notice, which it does '
                . 'in a flag beside this. The notes are drawn on the version screen, which reads them off the '
                . '`version` envelope.',
        ],
        [
            'path' => 'VersionEnvelope.attestation_status',
            'because' => 'When the list an Android phone key\'s attestation is checked against was taken. Whether '
                . 'a phone key is accepted is the stack\'s decision at registration, and a refusal is shown in its '
                . 'words (`N29-R9`); the date of the list behind it is nothing an operator acts on from a phone.',
        ],
        [
            'path' => 'VersionEnvelope.supported_schema',
            'because' => 'The generations of the stack\'s own definition this copy of lemonfiber reads. Whether '
                . 'a definition is one it can read is the machine\'s decision, taken before anything is shown, '
                . 'and a list of generation numbers is nothing an operator can act on from a phone; the version '
                . 'screen names the stack by the version it runs instead.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.releases',
            'because' => 'Every release the record holds. The version screen answers what runs and what the '
                . 'running release changed (`N14-R7`); the list of releases is the update screen\'s, which reads '
                . 'the same list off the `update` envelope.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.requirements',
            'because' => 'Which requirement each release shipped, for `UpdateEnvelope.changelog.requirements`\'s reason.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.carried',
            'because' => 'What the release in use brought forward from the one before it, for '
                . '`UpdateEnvelope.changelog.running.carried`\'s reason.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.patches',
            'because' => 'The same, for what the release in use fixes.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.released_on',
            'because' => 'The same, for when it was published.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.tag',
            'because' => 'The name the release was published under, for `UpdateEnvelope.changelog.running.tag`\'s reason.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.groups[].entries[].reference',
            'because' => 'Where a change was reviewed. The notes are read for what changed, in the stack\'s own '
                . 'words; a link to a review on a forge is not something an operator decides anything with.',
        ],
        [
            'path' => 'VersionEnvelope.changelog.running.groups[].entries[].requirements',
            'because' => 'Which requirements a change served, for `UpdateEnvelope.changelog.requirements`\'s reason.',
        ],
        [
            'path' => 'UpdateEnvelope.changes[].because',
            'because' => 'Why the stack would make this change. `N2-R17` has the confirmation name the services '
                . 'an update would change, and a reason per service is a paragraph where a list belongs.',
        ],
        [
            'path' => 'UpdateEnvelope.changes[].current',
            'because' => 'The version a service is on. Said once for the stack (`N2-R15`) rather than per '
                . 'service, because a confirmation is about the evening rather than about nineteen numbers.',
        ],
        [
            'path' => 'UpdateEnvelope.changes[].target',
            'because' => 'The version it would go to, and the same answer.',
        ],
        [
            'path' => 'UpdateEnvelope.changes[].jump',
            'because' => 'How large the version jump is — major, minor, patch, or untellable. `N2-R16` already '
                . 'has the stack answer the question an operator is actually asking, which is whether the '
                . 'household will notice; a semantic-version magnitude is a different claim and a weaker one.',
        ],
        [
            'path' => 'RepairEnvelope.beyond',
            'because' => 'Remedies for checks this repair did not attempt. `N2-R4` offers the repair the core '
                . 'offers for the finding in hand; a list of other checks belongs to a screen about the whole '
                . 'run, and no requirement asks for one.',
        ],
        [
            'path' => 'RepairEnvelope.acted',
            'because' => 'What became of a repair is read from its outcome, which says what happened rather '
                . 'than whether anything did. A boolean beside it is a second answer to one question, and '
                . '`N2-R4` has the app state what a repair did in the words the core produced.',
        ],
        [
            'path' => 'SelfUpdateEnvelope.asked',
            'because' => 'The version an operator asked to move to. This app asks about the running copy and names '
                . 'no version, since it moves nothing (`N14-R6`), so every reading it asks for leaves this empty.',
        ],
        [
            'path' => 'SelfUpdateEnvelope.at',
            'because' => 'Where the running binary is on the machine, which tells apart several copies on one search '
                . 'path. That is a question asked at the machine, where the command is run; the screen names the '
                . 'version running and how it was installed (`N14-R1`), and a path adds nothing a phone can act on.',
        ],
        [
            'path' => 'SelfUpdateEnvelope.changed',
            'because' => 'The newest release\'s notes as its release page words them, in markdown. About names the '
                . 'newer version and what updating to it brings (`N14-R5`); the running release\'s notes are drawn '
                . 'grouped on the versions screen from the `changelog` block (`N14-R4`, `N14-R7`). Drawn here, this '
                . 'text arrived as one unparsed run of markdown, longer than the screen could scroll past.',
        ],
        [
            'path' => 'SelfUpdateEnvelope.configuration',
            'because' => 'Whether a named version can read this machine\'s configuration. It is filled only where a '
                . 'version was asked for, and this app asks for none.',
        ],
        [
            'path' => 'SelfUpdateEnvelope.replaceable',
            'because' => 'Whether the process answering can write where the binary sits. That describes the account '
                . 'the stack runs as, not the one an operator types the command in, so it cannot say whether the '
                . 'command shown will work for them; the command itself, or why there is none, is what `N14-R2` asks for.',
        ],
        [
            'path' => 'SpaceEnvelope.reclaimable[].category.name',
            'because' => 'A tree\'s name, on a line of what could be got back. A tree is got back only by losing content, so it is never on offer as costing nothing (`N30-R4`), and the account above already names it.',
        ],
        [
            'path' => 'SpaceEnvelope.reclaimable[].tally.shared',
            'because' => 'How many of a category\'s names point at a file already counted. Giving a category back is agreed to by its size and how many files it holds (`N30-R12`); the count of shared names answers neither.',
        ],
        [
            'path' => 'SpaceEnvelope.reclaimed.left[].at',
            'because' => 'Where an item left behind sits. What came back is said with each item left behind and the stack\'s reason, and never a path (`N30-R12`, `N12-R6`).',
        ],
        [
            'path' => 'SpaceEnvelope.reclaimed.rehearsed',
            'because' => WhatThisAppDoesNotRead::NEVER_ASKED_FOR_A_REHEARSAL,
        ],
        [
            'path' => 'SpaceEnvelope.outsized',
            'because' => 'Single files far out of line with the rest, named by path. `N12-R6` has the room shown by '
                . 'the categories the contract gives and never as a file listing, and a list of paths is one.',
        ],
        [
            'path' => 'SpaceEnvelope.interrupted',
            'because' => 'Imports that stopped part-way, with what is on disk for each. A stall is `N8`\'s, and the '
                . '`stuck` envelope is where this app reads what did not come in; `N12` asks nothing about it.',
        ],
        [
            'path' => 'SpaceEnvelope.volumes[].at',
            'because' => 'The path the stack measured. The screen names a volume by where it is mounted, which is '
                . 'what its limit and every figure beside it belong to.',
        ],
        [
            'path' => 'SpaceEnvelope.consumption[].tally.files',
            'because' => 'How many names a line counted. The line answers where the room went in bytes, and a count '
                . 'of names beside it answers nothing `N12` asks.',
        ],
        [
            'path' => 'SpaceEnvelope.consumption[].tally.shared',
            'because' => 'How many of those names point at a file already counted. What sharing saves is shown as '
                . 'the difference between what a line occupies and what it would take with nothing shared, which '
                . 'is the figure an operator can weigh; the count of names is not.',
        ],
        [
            'path' => 'UpdateEnvelope.backup',
            'because' => 'The snapshot taken before a run. `N2-R19` has the app say which way back the stack '
                . 'named, and the stack performs it — naming the snapshot would be this app describing a file '
                . 'it cannot reach. `app-modules/backups/src/README.md` holds the rest of this answer.',
        ],
        [
            'path' => 'UpdateEnvelope.confirmed',
            'because' => 'Whether the run that answered was agreed to. The reading this app asks for never is, '
                . 'and `N2-R17` is about the operator confirming *here*, before it runs — reading the stack\'s '
                . 'own flag would let a confirmation somewhere else stand in for the one this app asked for.',
        ],
        [
            'path' => 'UpdateEnvelope.halted',
            'because' => 'Why the stack is not as a run found it, where a run stopped part way or left it down. '
                . '`N2-R18` reports what became of each service, which is what an operator acts on; a '
                . 'sentence about the run as a whole is a second answer and no requirement asks for one.',
        ],
        [
            'path' => 'UpdateEnvelope.in_flight',
            'because' => 'What the download clients are still transferring, named so an operator can tell '
                . 'whether what they are waiting for is among them. `E1-R12` has an update report these '
                . 'before it runs; no `N2` requirement asks the app to, and the downloads screen is where an '
                . 'operator reads what is in flight.',
        ],
        [
            'path' => 'MigrationEnvelope.linking.links',
            'because' => 'Whether imports can be hardlinks across the existing layout. It is false whenever '
                . '`linking` is sent at all, because a layout that links is not reported, so the presence of '
                . '`linking` already carries the whole answer and this flag could only repeat it.',
        ],
        [
            'path' => 'MigrationEnvelope.linking.forced',
            'because' => 'Whether lemonfiber would carry the remedy out itself. It is always false: the '
                . 'layout and the library in it are the operator\'s. `N7-R13` draws the remedy as words with '
                . 'no act beside them, which is what this flag being false asks, so reading it would change '
                . 'nothing drawn.',
        ],
        [
            'path' => 'MigrationEnvelope.carrying[].existing',
            'because' => 'The version of a service standing here now. Adopting is asked about as an act of its '
                . 'own, and its answer carries the same versions for every service it would open, in '
                . '`AdoptionEnvelope.upgrades[]`, which is read and drawn before the yes (`N7-R4`). The '
                . 'survey reads the service, what adopting it means, whether a copy is wanted first and '
                . 'whether adopting is refused, and draws none of them: choosing a mode is where they are said.',
        ],
        [
            'path' => 'MigrationEnvelope.carrying[].ours',
            'because' => 'The version lemonfiber pins for that service. Read with `existing`, for its reason.',
        ],
        [
            'path' => 'MigrationEnvelope.carrying[].verdict',
            'because' => 'Which of the two versions is the later, in one word. Read with `existing`, for its '
                . 'reason.',
        ],
        [
            'path' => 'WiringEnvelope.wired[].origin',
            'because' => 'Where the service asking came from: this build\'s stack or a named plugin. Each link '
                . 'is drawn with the service asking, what it reaches and where each service it reaches came '
                . 'from; no requirement asks where the one asking came from.',
        ],
        [
            'path' => 'WiringEnvelope.unfilled[].native',
            'because' => 'The upstream\'s own API an unanswered ask talks in, where no filler declares it. The ask is drawn as answered by nothing, which it is, and no requirement asks which API it talks in.',
        ],
        [
            'path' => 'WiringEnvelope.wired[].reaches.native',
            'because' => 'The upstream\'s own API an ask reaches in place of the adapter that fronts it. The screen names the service the ask reaches, which is what an operator acts on, and no requirement asks which API it talks in.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.service',
            'because' => 'The service a run or an unreplaced certificate is about. `target` names what the change was against and `does` says what going back did, and both are drawn; the service beside them is the instruction the stack carried out with.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.curator',
            'because' => 'The curator a quality sync is left on. `target` names the curator the change was against and `does` says what going back did, and both are drawn; the curator beside them is the target said again.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.running',
            'because' => 'Whether going back leaves a service running. `does` says the run went back, which is drawn; whether that left it running or stopped is what the services listing shows, and no requirement asks a reversal to say it again (`N1-R17`).',
        ],
        [
            'path' => 'SeedEnvelope.wirings[].state.service',
            'because' => 'The service restarted to take a wiring up. The wiring is drawn as restarted beside the service it belongs to; no requirement asks for the service that was restarted apart from it (`N1-R17`).',
        ],
        [
            'path' => 'SettingsEnvelope.settings[].readers[].met',
            'because' => 'Whether the settings a service writes a setting under hold what it needs now. A setting\'s choices are drawn with each value\'s needs (`N25-R27`), and a service held back is drawn with what it waits for (`N25-R29`); no requirement asks for the variable\'s own condition beside them (`N1-R17`).',
        ],
        [
            'path' => 'SettingsEnvelope.settings[].readers[].needs',
            'because' => 'The values of other settings under which a service reads a setting into its variable, for `SettingsEnvelope.settings[].readers[].met`\'s reason.',
        ],
        [
            'path' => 'SettingsEnvelope.secrets[].readers[].met',
            'because' => 'As `SettingsEnvelope.settings[].readers[].met`: a secret is never entered from the phone (`N25-R13`), and a service waiting on one is drawn with it (`N25-R29`).',
        ],
        [
            'path' => 'SettingsEnvelope.secrets[].readers[].needs',
            'because' => 'As `SettingsEnvelope.settings[].readers[].needs`, for a secret.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.starts',
            'because' => 'The parts a choice of filler would start. The choice is drawn as the capability, the service that would answer it and what it would leave unanswered; no `N` requirement asks it to name each part it starts (`N1-R17`).',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.stops',
            'because' => 'The parts a choice of filler would take out of its form, for `SubstitutionEnvelope.substitution.starts`\'s reason.',
        ],
        [
            'path' => 'SubstitutionEnvelope.unran',
            'because' => 'Each part a choice of filler was to stop or start and could not, with why. Whether the choice was written is `applied`, which is read, and what runs afterwards is what the services listing shows; no requirement asks a choice to name each part (`N1-R17`).',
        ],
        [
            'path' => 'SeedEnvelope.wirings[].state.path',
            'because' => 'The file a wiring\'s state names on the machine. The wiring is drawn by what it is and where it stands; the path is on a machine the operator has no filesystem in front of.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.leaves_unfilled[].files',
            'because' => 'As `WiringEnvelope.unfilled[].files`: a capability the substitution leaves unanswered is drawn as lost, which it is, and no requirement asks which medium its ask files.',
        ],
        [
            'path' => 'UndoEnvelope.reversed[].action.secret',
            'because' => 'The minted secret a reseed writes back into a starting file, by its id and never a value. The reversal is drawn by what it does and its target, and no requirement asks for the secret apart from it.',
        ],
        [
            'path' => 'WiringEnvelope.unfilled[].files',
            'because' => 'The medium an unanswered ask asked a filler of. The ask is drawn as answered by nothing, which it is, and no requirement asks which medium it files.',
        ],
        [
            'path' => 'WiringEnvelope.wired[].reaches.files',
            'because' => 'The medium the filler an ask reaches files, where the ask is narrowed to one. The screen names the service the ask reaches, and no requirement asks which medium it files.',
        ],
        [
            'path' => 'SubstitutionEnvelope.substitution.leaves_unfilled[].media_types',
            'because' => 'As `WiringEnvelope.unfilled[].media_types`: a capability the substitution leaves unanswered is drawn as lost, which it is, and no requirement asks which media its ask names.',
        ],
        [
            'path' => 'WiringEnvelope.unfilled[].media_types',
            'because' => 'The media an unanswered ask asked a filler of. The ask is drawn as answered by nothing, which it is, and no requirement asks which media it names.',
        ],
        [
            'path' => 'WiringEnvelope.wired[].reaches.media_types',
            'because' => 'The media the fillers an ask reaches file, where the ask is narrowed to those. The screen names the service the ask reaches, and no requirement asks which media it files.',
        ],
    ];
}
