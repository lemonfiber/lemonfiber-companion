<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

/** What the wire calls each field that more than one envelope this module reads carries. */
enum WireField: string implements NamesAWireField
{
    use SaysWhereItSits;

    /** What the operator can do about a problem, on one remedy. */
    case Action = 'action';

    /** Which part of the machine a check is about. */
    case Category = 'category';

    /** The stable identifier for the thing a check established. */
    case Check = 'check';

    /** Whether the household could be read at all, which is why its list is empty. */
    case Available = 'available';

    /** The stable identifier for a kind of problem, quotable and searchable. */
    case Code = 'code';

    /** A health as the stack computed it: the dashboard's one line, or how a run-and-exit service's last run exited. */
    case Health = 'health';

    /** The newest of something: a back-end's delivery, or a run-and-exit service's run. */
    case Last = 'last';

    /** The body of an envelope, under its kind and version. */
    case Data = 'data';

    /** The rows of a diagnostic run, in the order the checks produced them. */
    case Findings = 'findings';

    /** The member a session plays for, or who chose a back-end alerts go to, by name. */
    case Member = 'member';

    /** A proof's id, which its verdict is reported against; what proving a plugin again came to; or how far a back-end alerts go to is proven. */
    case Proof = 'proof';

    /** Every capability a removal would leave with nothing filling it, or what is sent to use a hosted back-end. */
    case Leaves = 'leaves';

    /** The figure inside an estimate, and the room an answered cleanup gave back. */
    case Bytes = 'bytes';

    /** How many files were found under something that is not lemonfiber's, and how many a category of the disk holds. */
    case Files = 'files';

    /** What a stack calls one request, for naming it when acting on it, or the id a search listed a title under. */
    case Id = 'id';

    /** What approving one value's carriage is written as, or the household sentence on whether what a member asks for waits for approval. */
    case Approval = 'approval';

    /** What to do next, in order, under a walkthrough's handover, or where the next page of a search begins. */
    case Next = 'next';

    /** What something is called: a household member, or a credential in the operator's words. */
    case Name = 'name';

    /** What something comes to for the operator, in the core's words: a problem, or the front door. */
    case Meaning = 'meaning';

    /**
     * Which arm of the verdict union this is — the tag, not a field beside it —
     * and what became of asking a service to act on a quality choice.
     */
    case Outcome = 'outcome';

    /**
     * The technical detail under a verdict, where the core gave one; a
     * service's own account of why it refused to act on a quality choice; and
     * what was specifically true of one line a walkthrough said, in its record
     * or on the event stream as it ran.
     */
    case Detail = 'detail';

    /**
     * The step a walkthrough's line narrates, in its record or on the event
     * stream as it ran, or the one a walkthrough stopped at.
     */
    case Step = 'step';

    /** What a walkthrough's line says it is doing, in plain language, in its record or on the event stream. */
    case Said = 'said';

    /** Why a check has no answer, on the arms that produced none. */
    case Reason = 'reason';

    /**
     * That something was turned down: what a household request's decline
     * carried, and whether the stack will not make one of an update's changes.
     * One word on the wire, so one case for both meanings.
     */
    case Refused = 'refused';

    /** What to do about a problem, likeliest first. Plural on the wire. */
    case Remedies = 'remedies';

    /** How much a problem matters, in the engine's judgement. */
    case Severity = 'severity';

    /** Where a problem stands with respect to being fixed; where a credential stands; what became of asking a service; whether a running copy is working, paced or stalled. */
    case State = 'state';

    /**
     * Which service something belongs to — a finding, or a stalled item — and
     * the service the household begins at, or can reach beside it.
     */
    case Service = 'service';

    /** Every kind of device somebody might be holding, in the order they are likely to be holding one; and the devices a plugin's service is given. */
    case Devices = 'devices';

    /** Which walk a walkthrough was; and the privileged shape a plugin's service takes. */
    case Shape = 'shape';

    /** Every service an install would have take a privileged shape: a plugin's own, a part a start offers, and a move an update offers. */
    case Taking = 'taking';

    /** Whether a service taking a privileged shape is added to the group owning its devices on the engine's host. */
    case Grouped = 'grouped';

    /** Every approval an install asks apart from its offer, on a part a start offers and a move an update offers. */
    case Approvals = 'approvals';

    /** What something is called in the core's words: a check, or a stalled item. */
    case Title = 'title';

    /** When something happened, where the thing that wrote it said so. */
    case At = 'at';

    /**
     * When something was taken: the line's measurement, in seconds since the
     * epoch, and a support bundle, with the versions it came from.
     */
    case Taken = 'taken';

    /**
     * What is not there: the program a hosted command's definition names where
     * nothing is there any more, and what a support bundle could not collect.
     */
    case Missing = 'missing';

    /** The services a stack has, each with its own state. */
    case Services = 'services';

    /**
     * Forms, in the two senses the wire uses the word: the forms a stack
     * declares, listed on the `forms` envelope and named by an action, and
     * the forms lemonfiber writes one of its words in, on each word of the
     * `glossary` and on the one `word` asked for.
     */
    case Forms = 'forms';

    /**
     * Stopped, in each sense the wire uses the word: where and why a
     * `walkthrough` stopped, the services stopped to stand in place of a setup
     * already here, and whether a guard that saw the data location go stopped
     * the forms it was guarding, on the `watch`.
     */
    case Stopped = 'stopped';

    /** Whether an install started the command it acted on (`hosting`), what a switch started (`lifecycle`), and when a running copy started (`copying`). */
    case Started = 'started';

    /**
     * What is gone: what became of an answered offer to stop seeding, absent
     * where the offer is all there is, what taking lemonfiber off removed,
     * by the name its reading gave it, and what an answered cleanup took.
     */
    case Gone = 'gone';

    /**
     * What was left: what putting a run back did not put back, or could not
     * promise, each with why, what taking lemonfiber off could not take,
     * with how to finish it by hand, and what an answered cleanup could not
     * take, with why.
     */
    case Left = 'left';

    /**
     * One of lemonfiber's words, on each word of the `glossary` and on the
     * one `word` asked for, which is also what the word is asked for by.
     */
    case Word = 'word';

    /** What a word means, in a line, on the `glossary` and the `word`. */
    case Short = 'short';

    /** What a word means at length, on the `glossary` and the `word`. */
    case Deep = 'deep';

    /** What else a word is called, on the `glossary` and the `word`. */
    case AlsoCalled = 'also_called';

    /**
     * The services the forms asked for left out, each with what it would
     * need: of the forms running, on the `status` envelope, and of the forms
     * named, on the `preview` envelope.
     */
    case Filtered = 'filtered';

    /** What a service left out would have needed to be started, and what other settings a value or a reader needs. */
    case Needs = 'needs';

    /** The presets in force, the overall choice first, and the values a setting accepts. */
    case Choices = 'choices';

    /** The services held back until the operator gives what they need to start. */
    case Waiting = 'waiting';

    /** Everything a service held back waits for. */
    case Wants = 'wants';

    /**
     * Which of the two things an update reading is about, the thing a listing's limits say the stack cannot act on, and
     * whether a `copying` is a backup or a restore: one case, unlike {@see self::Refusal}, as the wire spends one word on one idea.
     */
    case What = 'what';

    /**
     * Why, in the operator's terms: why the stack cannot act on something,
     * what is wrong behind a symptom, and why a service is not the front door.
     */
    case Because = 'because';

    /** What taking an update would change, service by service. */
    case Changes = 'changes';

    /** The way back the stack named for one service. */
    case Reversal = 'reversal';

    /**
     * Whether a setting's value was withheld rather than shown.
     *
     * Read as the two arms of {@see \Modules\Kernel\Api\WhatASettingHolds}
     * rather than carried on as a flag, so that no screen holds a value beside
     * a boolean saying whether it may be printed.
     */
    case Secret = 'secret';

    /** Whether applying a change is cheap or consequential. */
    case Cost = 'cost';

    /**
     * Who put a setting's value there, as the tagged word inside `origin`: the
     * contract spells the table and the word that says its arm alike, which is
     * not worth a second case. On the `credentials` envelope it is a plain
     * word, not a table: who produced the credential.
     */
    case Origin = 'origin';

    /**
     * Which plugin an origin is attributing a value to, only on the `plugin`
     * arm. Read into {@see \Modules\Kernel\Api\WhoPutItThere} rather than
     * carried on beside the word, so that no screen holds a name it has not
     * checked belongs to the arm that has one. On the front door, what the
     * operator named as the door where the stack refused it.
     */
    case Named = 'named';

    /**
     * Why an origin could not be established, only on the `unknown` arm and
     * required there: a stack says unknown rather than guess, and *unknown*
     * with no reason after it is read as a default by everyone who sees it.
     * Also why an answered cleanup left one item behind.
     */
    case Why = 'why';

    /** What a plugin's change replaced, on the `overridden` arm of an origin. */
    case Replaced = 'replaced';

    /** Whether a replaced value is withheld because the setting holds a credential. */
    case Withheld = 'withheld';

    /** Where something was before: a setting's value before a proposed change, absent where it holds nothing and never read as blank, or where a value a plugin replaced came from. */
    case From = 'from';

    /**
     * What a setting holds, or the stack's note that it is set and withheld,
     * and the value a plugin replaced.
     */
    case Value = 'value';

    /** Where something stands: one long-running command, or the household's front door. */
    case Standing = 'standing';

    /** What an alert preset, a quality preset or a music format means, in the operator's terms. */
    case Means = 'means';

    /** What throttling the upload costs, where an upload limit is in force. */
    case Ratio = 'ratio';

    /** What is running: the running lemonfiber's version on `self-update`, the release in use in an `update` changelog, the services already up on a `preview`, or the backup or restore running on a `copying`; absent or null where the stack has none or could not read it. */
    case Running = 'running';

    /**
     * What is on offer: the repairs a stack says it would carry out, and the
     * newest version of lemonfiber released.
     */
    case Offered = 'offered';

    /**
     * What to type: how a long-running command is typed in a terminal, which
     * is what hosting installs, exactly what to type to update lemonfiber, and
     * the command line a start, a stop or a restart ran, word by word.
     */
    case Command = 'command';

    /**
     * What to do instead: where putting a change back stops short, why there
     * is nothing exact to type to update lemonfiber, what to use on a device
     * that is poorly served, and what stops playback straining.
     */
    case Instead = 'instead';

    /**
     * A stage in the pipeline: how far a stalled item got before it stopped,
     * and each stage a traced item reached.
     */
    case Stage = 'stage';

    /**
     * Two meanings under one word, each in its own envelope: whether an event
     * set apart is heard about, whatever the preset says, and how many parts
     * of a traced series were asked for.
     */
    case Wanted = 'wanted';

    /**
     * What happened, in one plain sentence, on an `error`; and what the
     * credential store is, before any claim about what it protects against.
     */
    case Summary = 'summary';

    /**
     * A preset by the name it was chosen under: the alert preset in force, the
     * quality preset that strains playback on this machine, each quality
     * preset in force, and the bar an upgrade would fetch a kind of media to.
     */
    case Preset = 'preset';

    /**
     * How far something reaches: what a quality choice applies to, everything,
     * one kind of media or music; and how much a copy covers, on a copy taken
     * and on a copy put back — and, inside it, the word that says which of the
     * three scopes it is.
     */
    case Scope = 'scope';

    /**
     * Why something is: a request leaving the stack on the outbound reading,
     * and what a key's minter said it is for on the keys listing.
     */
    case Purpose = 'purpose';

    /** Roughly how much room an hour of media takes at a quality, as the stack words it. */
    case SizePerHour = 'size_per_hour';

    /** A music format by its plain-language name. */
    case Format = 'format';

    /** The audio format a music choice aims for, in plain terms. */
    case Targets = 'targets';

    /** The caveat worth knowing about a music format: playing it, or finding it. */
    case Note = 'note';

    /** What the stack did with a quality choice: shown, recorded, rehearsed or held. */
    case Disposition = 'disposition';

    /**
     * What sits beside the thing asked about: what is on the machine that is
     * not the stack's to keep, and the services the household can reach that
     * are not the front door.
     */
    case Beside = 'beside';

    /**
     * What is worth knowing before starting: on a device an app is recommended
     * for, on what strains playback, and on an address handed to the household.
     */
    case Caution = 'caution';

    /**
     * How the running copy got onto the machine, on a `self-update`; and
     * whether a hosting run installed a command rather than took it back.
     */
    case Installed = 'installed';

    /**
     * Where somebody is sent: a service beside the front door, or the one
     * address an invitation hands over. Either way the machine's own text.
     */
    case Address = 'address';

    /** Where a Compose file saying where each service listens was written (a move beside), the one line a code carries (`pairing`), and the bytes a running copy has written (`copying`). */
    case Written = 'written';

    /** A volume's own size or its quota, how far up the ratings an invited member may watch, and the bytes a second a paced backup is held to. */
    case Limit = 'limit';

    /** A part the plain Compose words do not bring up as lemonfiber does, by its id; and the area a running copy is writing now. */
    case Part = 'part';

    /** What lemonfiber last wrote where a hand-edit was found; and when a stalled copy last wrote. */
    case Wrote = 'wrote';

    /**
     * What was taken back: a release that no longer stands, or the invitations
     * nobody claimed in time.
     */
    case Withdrawn = 'withdrawn';

    /**
     * The release record, which the `update` and `version` envelopes both
     * carry: the release running, and every release the record holds.
     */
    case Changelog = 'changelog';

    /** What one release is called, in the release record either envelope carries. */
    case Version = 'version';

    /** What a release delivers, in the stack's own prose; optional, so it is read into the two arms of {@see \Modules\Kernel\Api\WhatAReleaseDelivers}, keeping nothing said apart from nothing to print. */
    case Delivers = 'delivers';

    /** Whether somebody in the house would notice a release. */
    case UserFacing = 'user_facing';

    /**
     * The version of the stack: the one a copy was taken from, in `bundle`,
     * and the one a copy of lemonfiber operates, in `version`.
     */
    case Stack = 'stack';

    /**
     * What an action wrote: what became of each service an update touched, and
     * what an invitation wrote on the account.
     */
    case Applied = 'applied';

    /**
     * Whether an act was only described rather than carried out: a hosting
     * run, in which case nothing it lists happened, an invitation, in which
     * case no account was made, and a copy, in which case nothing was written.
     */
    case Rehearsed = 'rehearsed';

    /**
     * Whether something disturbs what is running: what each verb takes away,
     * on a reading of what is running, and whether a mode of moving in stops
     * or alters what is already here.
     */
    case Disturbs = 'disturbs';

    /**
     * What would put something right, in one sentence: the single thing to do
     * about an unverified check, what would fix a layout that cannot hold a
     * hardlink, and what to try about a walkthrough that stopped; and, on a
     * `handoff`, the name of what there is to do next.
     */
    case Remedy = 'remedy';

    /** Where something would go: what a setting would hold, and the port a service would take instead. */
    case To = 'to';

    /**
     * Two groups under one word: the people in a household, each with what
     * they have asked for, and what a copy holds, each with its label.
     */
    case Members = 'members';

    /**
     * The name a stack gives one listing, quoted back on a yes: a listing of
     * repairs, what putting a copy back would do, what stopping seeding
     * one download would cost, and what costs nothing to give back.
     */
    case Agreement = 'agreement';

    /**
     * What removing a completed download costs, where it costs anything: on
     * each download the account of the disk lists, and on the one an offer to
     * stop seeding is about.
     */
    case Consequence = 'consequence';

    /**
     * A Compose project: the one a set of existing services was started under,
     * and the one a copy of an existing setup was taken from.
     */
    case Project = 'project';

    /**
     * What something was done or would be done to: one change on the record,
     * and one change putting a run back reversed, left or noted.
     */
    case Target = 'target';

    /**
     * What something does, in one word or one sentence: what one repair would
     * do, in the stack's words, and what putting one change back does, in its
     * word for the kind of reversal.
     */
    case Does = 'does';

    /**
     * What something is or does, in the machine's words rather than this app's:
     * what a container is running, and what a service does for the house.
     */
    case Describes = 'describes';

    /** How much a household loses when one service is not running, on a reading of what runs and in the catalogue. */
    case Criticality = 'criticality';

    /** The host trees a copy of an existing setup read. */
    case Trees = 'trees';

    /** Where one of those trees was read from on the machine. */
    case HostPath = 'host_path';

    /**
     * What something is about, as the stack names it: the term a trace
     * searched for, and what a walkthrough walked — which is also the name a
     * walkthrough is asked to walk by.
     */
    case Item = 'item';

    /**
     * What a set of services amounts to, as one word: the whole stack on a
     * reading of what is running, and the services a verb acted on in its
     * report.
     */
    case Condition = 'condition';

    /** Three things held under one word: every credential a stack holds, and why a start or a run at once ran nothing. */
    case Held = 'held';

    /** What a run came to: a plugin's demand recipe's, or a run-and-exit service's asked to run at once. */
    case Ran = 'ran';

    /** The last lines a run-and-exit service's run wrote, oldest first. */
    case Log = 'log';

    /** The host port a conflict is about, on a survey and on a verb's report. */
    case Port = 'port';

    /** The lemonfiber service that would publish a port already held. */
    case WantedBy = 'wanted_by';

    /** The project already holding it. */
    case HeldBy = 'held_by';

    /**
     * Which kind of stopped something is: on a trace, why one item stopped,
     * and on the dashboard, the category a stopped row is in.
     */
    case Stall = 'stall';

    /**
     * The rows of the stuck listing, and on the dashboard, how many items one
     * stopped row stands for. One word on the wire for a list in one envelope
     * and a count in the other, which is why the readers say which they read.
     */
    case Items = 'items';

    /**
     * Where a proposed change stands: a setting's, on a `config` review, and
     * each of the four ways of moving in beside what is already on a machine.
     */
    case Stance = 'stance';

    /** Why nothing was written, where the reason is not that nobody said yes: on a setting's review, and on each of the four ways of moving in; a field apart from `refused`. */
    case Refusal = 'refusal';

    /** A row's kind, by the name the stack gives it: an event set apart from an alert preset, and a record an import carries across. */
    case Kind = 'kind';

    /** The kinds of notification a stack raises as it is configured, and the kinds a member can ask for. */
    case Kinds = 'kinds';

    /**
     * A judgement: how a single check turned out, as a tagged union, and
     * which of two versions of a service is the later, in one word.
     */
    case Verdict = 'verdict';

    /**
     * lemonfiber's own: every request it makes on its own account, and the
     * version it pins for a service it would adopt.
     */
    case Ours = 'ours';

    /**
     * Host ports: every port an existing service publishes, and where each
     * service would listen to stand beside what is already here.
     */
    case Ports = 'ports';

    /**
     * Whether a service's database must be copied before lemonfiber opens it:
     * in a survey, and in what adopting the setup came to.
     */
    case BackupFirst = 'backup_first';

    /**
     * What could not be carried across, and why: what no mode carries, in a
     * survey, and what an import could not bring.
     */
    case NotCarried = 'not_carried';

    /**
     * What one member has asked their stack for: the requests themselves on a
     * reading of the household, and how many go with them on a removal.
     */
    case Requests = 'requests';

    /**
     * Whether the operator said yes: on an upgrade, without it nothing was
     * asked of any service; on a reset, without it nothing was written; and on
     * a removal, without it nothing was changed, only described.
     */
    case Confirmed = 'confirmed';

    /** What something would do or did, listed: a copy's own account of itself, or what a removal reaches. */
    case Manifest = 'manifest';

    /** How sure a reading is: of the item a trace followed, or of how much of a removal was read. */
    case Confidence = 'confidence';

    /**
     * What is kept: each thing a stack keeps on its machine, or why one line
     * of a removal stays where it is.
     */
    case Kept = 'kept';

    /**
     * Where a file is: where a support bundle was written, absent on a run
     * that only described it, and a stack file the operator edited, within the
     * stack directory.
     */
    case Path = 'path';

    /**
     * The lines of a stack file the operator edited that differ from
     * lemonfiber's own, the operator's marked `-` and lemonfiber's `+`.
     */
    case Diff = 'diff';

    /** The stack files the operator edited, kept as they set them by a start or an update. */
    case StackEdits = 'stack_edits';

    /** The moves in place on offer, named by a start and taken by a confirmed update. */
    case Moves = 'moves';

    /** Every secret a service's environment names, never with its value; and every secret a plugin declares. */
    case Secrets = 'secrets';

    /** Each of lemonfiber's own guards an act moved onto its plugin, or on a rehearsal would move. */
    case Guards = 'guards';

    /** A plugin's id: the name it is installed under, and the plugin a move in place puts in a service's place. */
    case Plugin = 'plugin';

    /** The bytes a copy came to, and what became of each move in place an update tried. */
    case Moved = 'moved';

    /**
     * What a service that has ended exited with, absent while it runs: on a
     * service in the listing, and on an item of the health summary that is a
     * service which stopped.
     */
    case Exit = 'exit';

    /**
     * How far along a scale something stands: where a machine, or one of its
     * volumes, stands for room, and the severity a log line declared.
     */
    case Level = 'level';

    /**
     * What somebody would call a device: one an app is recommended for, one a
     * hand-off names an app for, and one signed in to an account.
     */
    case Device = 'device';

    /** The app on a device: the one recommended for it, or the one it signed in with; and a download client, by the name the stack knows it under. */
    case Client = 'client';

    /** Every app a device can be pointed at the stack with, on a hand-off; and every download client the stack runs, on pausing or resuming them. */
    case Clients = 'clients';

    /** Whether an app is open source, where one is recommended or handed over. */
    case OpenSource = 'open_source';

    /** The number an episode is filed under within its season, in a trace. */
    case Number = 'number';

    /**
     * A library: the paths the services hold and what moving the data location
     * does to each, and where a service found already here keeps its own.
     */
    case Library = 'library';

    /**
     * What could not be read: the sources a removal reading did not get an
     * answer from, in the words of whatever refused, and the kinds a stack
     * could not list as new.
     */
    case Unread = 'unread';

    /**
     * The releases in a stack's record: every one in what it lists as new, and
     * the newest of them where its event stream names what is newest.
     */
    case Updates = 'updates';

    /**
     * The checks a stack found wrong: every one in what it lists as new, and
     * the most recent where its event stream names what is newest.
     */
    case Problems = 'problems';

    /** When a check went wrong, in whole seconds since the epoch. */
    case Onset = 'onset';

    /**
     * Who asked: the member behind a request, the service a link runs from,
     * and the service a choice of filler would leave without a capability.
     */
    case By = 'by';

    /** The capability a link asks for, that nothing fills, or that a choice fills. */
    case Capability = 'capability';

    /** The operation behind a change on the record, or the one a plugin's adapter was asked. */
    case Operation = 'operation';

    /** What stood before: the data root a copy was taken against, and the service a choice of filler replaces. */
    case Was = 'was';

    /** What the stack's own checks made of an install, or the check after a start that ran after the latest one. */
    case Verified = 'verified';

    /** What stands after: the data root a copy goes to here, and the service a choice of filler makes answer. */
    case Now = 'now';

    /**
     * Where a project's source is published: a service's, where its licence is
     * checked, and a plugin's, as it names it.
     */
    case Upstream = 'upstream';

    /**
     * The licence a service or a plugin is distributed under.
     *
     * Spelled as the wire spells it, which is the American way; the kernel's
     * word is `licence` and this case is the one place the two meet.
     */
    case License = 'license';

    /** One thing after another, in order: how somebody signs in on a new device, and the calls a plugin's recipe makes. */
    case Steps = 'steps';

    /**
     * Whether something was written down: a service's destinations, where
     * false is *nobody knows*, and a plugin install, which a reading leaves
     * false.
     */
    case Recorded = 'recorded';

    /** What would be: putting a copy back, read before anything is overwritten, and the plugin an install settles. */
    case Would = 'would';

    /** Every candidate in a contest, named: on the wiring, and among what a plugin install would leave contested. */
    case Claimants = 'claimants';

    /** What putting something back reversed, or would: a run of changes, and a plugin install that did not hold. */
    case Reversed = 'reversed';

    /** What going back means beyond the changes themselves, where a run or a plugin install was put back; absent where nothing does. */
    case Noted = 'noted';

    /** What was taken away: the services the stack has dropped, whether a plugin removal wrote the record without the plugin, and the push endpoint a removal named. */
    case Removed = 'removed';

    /** A removal's own account: what taking lemonfiber off did, and what taking a plugin off would do or did. */
    case Removal = 'removal';

    /** The household's door: what the operator named as it, and the certificate it presents beside a title's location. */
    case Door = 'door';

    /** A fingerprint: a certificate's, in pairing material and on the door a title's location is pinned to, and a push endpoint's address's as a stack keeps it. */
    case Fingerprint = 'fingerprint';

    /** How far into a title a member is, in whole seconds: told by the player, and answered of what they were part-way through. */
    case Position = 'position';

    /** Where a title, an episode or something part-way through streams from at the household's door. */
    case StreamFrom = 'stream_from';

    /** Why no location is stated beside a title, an episode, something part-way through or a channel, where none is. */
    case Unlocated = 'unlocated';

    /** The certificate a title or a programme on a channel carries where the operator lives. */
    case Certificate = 'certificate';

    /** When something lapses, in seconds since the Unix epoch: a key's claim link, and a live stream's passes. */
    case Lapses = 'lapses';

    /** A service log line's mouth, and the live stream a channel opened for a member is renewed and stopped by. */
    case Stream = 'stream';

    /** The name a stack gives what it showed before a yes: an update's reading, a restart's rehearsal. */
    case Offer = 'offer';

    /** What kind of thing a holding is: on the shelf, and on a title read in full. */
    case Medium = 'medium';

    /** When a holding came out, where the core could date it: on the shelf, and on a title read in full. */
    case Year = 'year';

    /** A series' seasons in order: on a trace, and on a title read in full. */
    case Seasons = 'seasons';

    /** The sessions a media server holds: the devices signed in to an account, and what the household is playing. */
    case Sessions = 'sessions';

    /** A season's number: on a trace, and on an episode the household is playing. */
    case Season = 'season';

    /** The kinds of media an upgrade covers, and the kind of thing a request is for. */
    case Media = 'media';

    /** Which of pausing and resuming was asked for, and what a download client was asked to hold a direction to. */
    case Asked = 'asked';

    /** How long a disturbance's clock runs for, and how long a lift of the line's limits has left or ran out ago. */
    case Seconds = 'seconds';

    /** The keys a listing holds: integration keys in the order they were minted, phone keys in the order they were registered. */
    case Keys = 'keys';

    /** When a key was last used: an integration key last admitted, a phone key last proving a mint, where either has been. */
    case Used = 'used';

    /** How far taking somebody out got; and when a phone key was revoked, where it has been. */
    case Revoked = 'revoked';

    /** Where a phone key lives, as its attestation said: on the listing, and on a key just registered. */
    case Backing = 'backing';

    /** When a phone key was registered: on the listing, and on a key just registered. */
    case Registered = 'registered';

    /** What an import did with the file, on a walkthrough; and the link that collects a key minted as a claim, once. */
    case Link = 'link';

    /** Who chose a wiring, where a choice is recorded; and whose a setting or a secret is. */
    case Whose = 'whose';

    /** Which kind of category a line of the space account is; and which kind of owner a setting has. */
    case Of = 'of';

    /** Everything the stack is set to, on the `config` envelope; and every setting the services read, on the `settings` envelope. */
    case Settings = 'settings';

    /** The difference a configuration review is about; and the change to one setting the services read. */
    case Change = 'change';

    /** One bundled setting a plugin changes; and the setting a settings change is about. */
    case Setting = 'setting';

    /** Every running service a change restarts, a settings change's or ending a grant's. */
    case Restarts = 'restarts';

    /** Why the services a change restarts were not restarted, where they were not. */
    case Unrestarted = 'unrestarted';

    /** Whether the member finished it; and whether a grant was ended rather than read. */
    case Ended = 'ended';

    /** The kernel capabilities a service taking a privileged shape is granted; and every grant of a credential on the credentials read. */
    case Grants = 'grants';

    /** The setting a credential granted to a plugin is held under. */
    case Credential = 'credential';

    /** The capability of the plugin's own a credential was granted to fill. */
    case For = 'for';

    /** How an ask was settled, and where a replacement of a credential settled, each tagged by its own word. */
    case Settled = 'settled';

    /** Which of lemonfiber's own requests a row is, and how far a replacement reached one holder. */
    case Reach = 'reach';

    /** What a removal leaves alone; and what a configuration change leaves exactly as it is. */
    case Keeps = 'keeps';

    /** How far along one download is, from none to a hundred. */
    case Progress = 'progress';

    /** Which way one download is coming down. */
    case Protocol = 'protocol';

    /** Whether this machine was found to have something lemonfiber cannot remove; and what a hand-edited file holds now. */
    case Found = 'found';

    /** What was carried across; and whether a library survives moving the data location. */
    case Carried = 'carried';

    /** Whether something is switched on, or what is still coming down where a change would interrupt it. */
    case Active = 'active';

    /** What something covers. */
    case Covers = 'covers';

    /** A job the stack runs, by its handle or its name. */
    case Job = 'job';

    /** A grace allowed before acting, in seconds: after a heartbeat was due, or before a new download is touched. */
    case GraceS = 'grace_s';

    /** Whether a listing is short of what the stack actually holds. */
    case Incomplete = 'incomplete';

    /** Why a value is released away from the service it was read from; and a release, by its name in the download client. */
    case Release = 'release';

    /** What upgrading one kind takes in total, as bytes or as why it could not be worked out; and what a release's formats score together. */
    case Total = 'total';

    /** Where a figure for the line came from; whether a machine runs the bundled stack or the operator's own. */
    case Source = 'source';

    /** The form a placeholder writes its secret's value in; the words an action runs with without a question. */
    case Form = 'form';

    /** The events set apart from an alert preset; the parts plain Compose words do not bring up as lemonfiber does. */
    case Exceptions = 'exceptions';

    /** The live TV channels a member may watch, listed with what is on now or in the guide. */
    case Channels = 'channels';

    /** When a programme ends, on a channel now and in the guide. */
    case Ends = 'ends';

    /** Every service held back a change starts; and when a programme in the guide starts. */
    case Starts = 'starts';

    /** One setting's name; and the setting that turns reaching the plugin catalogue on. */
    case Key = 'key';

    /** The changes one group of the release notes lists; and the plugins a catalogue lists. */
    case Entries = 'entries';

    /** What going without one service, or one plugin, costs the house. */
    case WithoutIt = 'without_it';

    /** What a check ran against: what a credential store protects against, or what an automation's proof was run against. */
    case Against = 'against';

    /** The instant an automation's proof last ran. */
    case Checked = 'checked';

    /** The kind of media something is for: an upgrade asked for one kind, or one curator's quality sync. */
    case MediaType = 'media_type';

    /** Whether something was placed: everything a version put back, or a subtitle a fetch found. */
    case Placed = 'placed';

    /** An episode: its number in its season, or the one episode an item names. */
    case Episode = 'episode';

    /** Until when something holds: what a disturbance with no clock waits for, or until when a provider is rate-limited. */
    case Until = 'until';

    /** Languages: those a subtitle finder wants or an item misses, or the household's subtitle languages by name. */
    case Languages = 'languages';

    /** The image a service runs, without a version. */
    case Image = 'image';

    /** The digest an image is pinned to. */
    case Digest = 'digest';
}
