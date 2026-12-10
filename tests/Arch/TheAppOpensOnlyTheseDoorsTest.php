<?php

declare(strict_types=1);

use Lemonfiber\Sdk\ActionRequest;
use Lemonfiber\Sdk\Client;
use Modules\Kernel\Api\ABundleAsked;
use Modules\Kernel\Api\AcceptingAChoice;
use Modules\Kernel\Api\AgainstThePins;
use Modules\Kernel\Api\AGuardAskedFor;
use Modules\Kernel\Api\AskingForIt;
use Modules\Kernel\Api\AskingThemIn;
use Modules\Kernel\Api\ChangingASetting;
use Modules\Kernel\Api\ChangingTheLine;
use Modules\Kernel\Api\CheckingWhatDisturbs;
use Modules\Kernel\Api\ChoosingHowToBeTold;
use Modules\Kernel\Api\ChoosingWhatIsAllowed;
use Modules\Kernel\Api\ConnectingADevice;
use Modules\Kernel\Api\ExtendingIt;
use Modules\Kernel\Api\FetchingSubtitles;
use Modules\Kernel\Api\ForgettingWhatIsKept;
use Modules\Kernel\Api\Forms;
use Modules\Kernel\Api\GivingBackTheRoom;
use Modules\Kernel\Api\HandingOver;
use Modules\Kernel\Api\HowManyLines;
use Modules\Kernel\Api\HowServicesTookIt;
use Modules\Kernel\Api\HowTheNotesStand;
use Modules\Kernel\Api\MovingInBy;
use Modules\Kernel\Api\Releases;
use Modules\Kernel\Api\ReplacingACertificate;
use Modules\Kernel\Api\RevokingAGrant;
use Modules\Kernel\Api\RunningItNow;
use Modules\Kernel\Api\SearchingTheIndexers;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\Services;
use Modules\Kernel\Api\SettingsToReveal;
use Modules\Kernel\Api\SwitchingTheForms;
use Modules\Kernel\Api\TakingAnUpdate;
use Modules\Kernel\Api\TakingItOff;
use Modules\Kernel\Api\TakingThemOut;
use Modules\Kernel\Api\TheStackEdits;
use Modules\Kernel\Api\Upkeep;
use Modules\Kernel\Api\WatchingOnAnotherDevice;
use Modules\Kernel\Api\WhatFilenamesShow;
use Modules\Kernel\Api\WhatThePlayerAsks;
use Modules\Kernel\Api\WhatToChange;
use Modules\Kernel\Api\WhatToDoAboutPairing;
use Modules\Kernel\Api\WhatToDoAboutQuality;
use Modules\Kernel\Api\WhatToDoAboutWiring;
use Modules\Kernel\Api\WhatToDoWithACopy;
use Modules\Kernel\Api\WhatToDoWithADownload;
use Modules\Kernel\Api\WhatToDoWithARun;
use Modules\Kernel\Api\WhatToDoWithIt;
use Modules\Kernel\Api\WhatToDoWithTheDownloads;
use Modules\Kernel\Api\WhatToWalk;
use Modules\Kernel\Api\WhatWasDecided;
use Tests\Support\Tree;

// The doors this application is allowed to open on a stack.
//
// Two requirements with one shape. The app must not offer first-run
// setup, and must not offer to set or change a credential's
// value. Both are about writes, and both are stated in the spec as things a
// screen must not do — which is a rule about prose, and prose is what the
// household module's README argues cannot be checked without a rule that fires
// on its own documentation.
//
// What can be checked is the door. The SDK's client publishes a handful of
// methods and one of them, `act()`, takes an action — it is how anything on a
// stack is changed, and it is the only way this app could ever configure a
// machine or write a credential. A screen that offered setup would have to call
// it. So the rule is a list of the doors this app opens, each with the reason it
// is open.
//
// What goes through `act()` is held by the type: it takes an `ActionRequest`,
// and the SDK generates one class per action the contract lists, so an action
// is named by the class that asks for it and never by a string at a call site.
// Two things are left to check here. An action class of the app's own would be
// a name this app chose, so none is allowed. And the actions the app does build
// are checked against the list of reasons in both directions, because the
// forward check catches one that lost its reason and only the reverse catches
// the verb somebody adds to the list by hand.
//
// The list is compared against the client rather than trusted: a method renamed
// in the SDK fails here rather than leaving this rule describing a door that no
// longer exists, which is the failure mode a hand-kept list has.

/** Every method this application calls on an SDK client, and why that one. */
const DOORS_THE_APP_OPENS = [
    // One read per frame: a screen reads once and renders what came back. Every
    // read this app does — the doctor run, the household, what has stopped —
    // goes through this one.
    'read' => 'reads an envelope from a named endpoint, changing nothing',

    // The bounded read. Its own door rather than `read()` because the
    // answer is one document a line rather than one envelope.
    'logs' => 'reads the tail of one service, bounded and named',

    // The event stream, which is where the core publishes the health summary
    // and nowhere else, and where it says each step of a running walk as it
    // happens. It reads and changes nothing, and a screen holds it only while
    // somebody can see it.
    'eventSource' => 'listens to the stack\'s event stream for the health summary, the steps of a running walk and what the household is playing, changing nothing',

    // The one read whose answer is a file rather than an envelope: a support
    // bundle the stack already wrote, fetched by the name its path ends in so
    // the operator can hand it over through the device's own sharing. It
    // changes nothing on the machine, and nothing is sent back through it.
    'bundle' => 'reads one support bundle the stack wrote, by its name, changing nothing',

    // A title's poster and backdrop, a found title's poster and a kept ask's
    // cover, read from the core's own paths and held in the device's memory
    // only. Pictures rather than envelopes, so they have a door of their own.
    'pictures' => 'reads a held title\'s poster and backdrop, a found title\'s poster and a kept ask\'s cover, changing nothing',

    // The one thing this app can ask a stack to change,
    // and it takes a `Repair` the stack itself offered rather than an endpoint
    // and a body. A caller cannot spell an arbitrary change through it.
    'repair' => 'carries out a repair the stack offered, against the reading it was offered on',

    // The other half of an undelivered action: work that answered with a name is asked after by
    // that name. It reads and changes nothing — a job's standing is what the
    // stack already decided — and it is how a repair's outcome arrives at all.
    // It was opened when the repairs screen was built and this rule could not see it: the
    // call is chained off `client(...)` rather than landing in a variable, and
    // the rule matched a receiver.
    'whatBecameOf' => 'asks what became of work the stack named, changing nothing',

    // The one way to end work the stack named. Opened for the guard on the
    // data location alone, which has no ending of its own: the screen holding
    // it lets it go when it is left, rather than leaving it to lapse.
    'letGoOf' => 'ends a guard this app started, when the screen holding it is left',

    'pushEndpoints' => 'reaches this phone\'s push endpoint, to register it with the stack and remove it there as waking is turned on and off (`N4-R26`, `N4-R30`)',
    'keys' => 'reaches the integration keys, to revoke one by its name once the operator confirmed it stops working at once and cannot be undone (`N29-R6`)',

    // The verbs below, and nothing else can reach it: it takes an action the
    // SDK generates from the contract, and the rule below holds the ones this
    // app builds to the list.
    'act' => 'asks for one of the verbs the list below explains, as the class the SDK generates for it',

    // The one door that does nothing to anybody's machine: it answers every
    // request from a mock, so none reaches a stack. Opened in exactly one place
    // and for the opposite of the usual reason — `Modules\Dx\Api\ClientsThatReachNothing`
    // uses it so that a build somebody is looking at answers every screen
    // without a stack and without a socket.
    //
    // Listed rather than exempted, because the rule is about what this app *can*
    // do and standing a mock in for a stack is a real capability. What bounds it
    // is the SDK: the client still refuses a request for anywhere but its own
    // stack, and still holds that stack to the pin it was introduced under.
    'withMockClient' => 'answers every request from the contract instead of the network, so a stand-in reaches no stack',
];

/**
 * Every door the client has under a name this application gives methods of its own, which it never opens.
 *
 * The rule reads doors by name, so it cannot tell these calls from a client's.
 * The analyser can: each is a disallowed call on the client in
 * `phpstan/disallowed-methods-and-names.neon`, refused by the type it is called on.
 */
const DOORS_THE_APP_ONLY_SHARES_A_NAME_WITH = [
    'forget' => 'the stores this app keeps forget what they hold for a stack; the client\'s lets a job\'s name go and leaves its work running (`ARCH-R464`), which no screen asks for',
];

/** Every verb this application can ask a stack for, and why that one. */
const VERBS_THE_APP_ASKS_FOR = [
    // The one that writes a setting, and the one this list exists to be read
    // carefully about. Unconfirmed it changes nothing and answers with the
    // review; confirmed it writes. Both go through this name, and which of
    // the two happened is decided by an argument rather than by a second
    // verb — so a reader asking *what can this app write* gets one answer
    // here rather than having to find the flag.
    //
    // It cannot reach a credential's value. The app offers a change only on a
    // setting the stack showed it a value for, and a withheld one is not a
    // value — so the control an operator would type into never appears beside
    // one. That is a property of the type the listing is read into rather
    // than of this list, which is why it is worth saying here: this line
    // would otherwise read as the app being able to set anything.
    'config-set' => 'puts a value in one setting, having first been told what that would come to',

    // Two requests under one name. Unconfirmed it compares the operator's
    // files and connections with lemonfiber's and writes nothing; confirmed it
    // writes lemonfiber's back. The yes is only ever sent after a preview that
    // would revert something, which is the one thing `AResetAgreed` can be
    // built from. The app names no value: what the stack writes is
    // lemonfiber's own configuration over the operator's edits, and the
    // preview shows a withheld line masked, as every diff of a stack file is.
    'reset' => 'puts every edited file and connection back to lemonfiber\'s own, having first previewed what that reverts',

    // A start disturbs nothing, which is why it is the one verb
    // that asks for no confirmation.
    'up' => 'starts a form, or a service inside one',

    // A fetch takes nothing away and brings nothing up: a form's images are
    // brought onto the machine ahead of a start. It is said before it runs
    // that it may take long and use a lot of the line, and it names a form,
    // never one service.
    'pull' => 'fetches a form\'s images ahead of starting it',

    // The verb a confirmation exists for: it takes something away from
    // everybody in the house until somebody says otherwise.
    'down' => 'stops a form, or a service inside one',

    // A stop that means to come back, and still a gap the household
    // is in — so it is asked about as the stop is.
    'restart' => 'stops and starts it again',

    // The household's player asking for a grant to play on the member's own
    // account, for this device. It changes nothing on the machine; the core
    // opens a session on the media server and answers its token once.
    'grant' => 'asks for a grant for this device to play the member\'s titles',

    // The player telling the core where the member is, so the core keeps their
    // place. It changes nothing on the machine but that member's place.
    'watched' => 'tells the core where the member is in what they are watching',
    'tune' => 'opens a channel\'s live stream for the member, renews its passes before they lapse, and closes it when it stops',

    // The household's two, which are not verbs about a machine at all. They settle
    // one thing somebody in the house already asked for, and they are here
    // because this list is about what may go through `act()` rather
    // than about services — a second list would be a second answer to *what
    // can this app ask a stack to do*, and the two would drift.
    // This line is the requirement: a pending request is approvable from lemonfiber
    // without opening Seerr. The verb going to the stack's own endpoint is what
    // makes that true — there is no road from this app to the tool the request
    // came from, and this is the one that replaces it.
    'household-approve' => 'gives one waiting request the thing it asked for',

    // This one carries a sentence because a refusal owes the person who
    // asked a reason, and {@see \Modules\Kernel\Api\Decided} cannot be built
    // without one.
    'household-decline' => 'turns one waiting request down, with the reason it was turned down for',

    // The one verb that moves the stack onto different software. It cannot be
    // asked for bare: the only thing that spells it is an agreement naming the
    // release and the services it would change, and a release is one the stack
    // listed as waiting — so what reaches the wire is an update somebody was
    // shown and said yes to.
    'update' => 'takes a release the stack listed as waiting, against the services the operator was told it would change',

    'invite' => 'says what an invitation would grant and when it lapses, and makes the account only when that same request is agreed to',

    'reissue' => 'takes a member\'s password off so they choose the next one, naming the person and never a password',

    'household-handoff' => 'hands one member\'s device the server\'s address and reads whether a device of theirs has signed in since; it writes down only when the code was first given, carries no credential, and nothing is asked until the operator taps',
    'companion-pair' => 'makes a fresh pairing code another phone adds this stack with; it carries no credential and admits nobody, and nothing is asked until the operator taps',

    // Two requests under one name. Without the yes it says what taking
    // somebody out would cost and takes nobody out; with it, it takes out the
    // person that reading named, and nobody else.
    'remove' => 'says what taking one member out of the household would cost, and takes them out only on a yes given beneath that reading',
    // Unconfirmed it records the choice, or holds one this machine would
    // transcode in software; confirmed it records a held one. The yes is only
    // ever sent with a choice the stack held, which is the one thing
    // `AHeldChoice` can be built from.
    'quality-set' => 'chooses a quality preset, and confirms one the stack held because this machine would transcode it',

    // Unconfirmed it only says what it would come to; confirmed it asks each
    // service to search again. The yes is only ever sent after a description,
    // which is the one thing `AnUpgradeDescribed` can be built from.
    'quality-upgrade' => 'upgrades what is already in the library, having first said what that comes to kind by kind',
    'subtitles-fetch' => 'fetches subtitles now, for every item the finder lists as missing a wanted language or for one of them',
    'subtitles-prove' => 'runs the subtitle finder\'s wiring proof, a test fetch the stack picks, so the operator sees whether it holds',
    'quality-sync' => 'holds each curator\'s quality profiles to the preset, having first shown every create, removal and score change it would write',

    // A copy of the stack's configuration, of the whole stack or one service.
    // It overwrites nothing; what it can remove is older copies, which the
    // stack reports with the copy.
    'backup' => 'takes a copy of the whole stack or of one service, and says which older copies it removed',

    // Two requests under one name. Without the yes it reads a copy's own
    // account of itself and changes nothing; with it, it puts back exactly
    // the listing the operator was shown, and nothing else, because the yes
    // quotes that listing by name.
    'restore' => 'says what putting one copy back would do, and puts it back only against that listing',

    // Two requests under one name, each answered as work. Naming only the
    // download it says what letting it go would cost and lets nothing go;
    // naming the offer as well, it asks the download client to let that one
    // download go. There is no blanket yes: the offer's own name is the only
    // one the stack takes.
    'stop-seeding' => 'says what stopping seeding one download would cost, and stops it only against that offer',
    // The offer is the account of the disk Storage already read; the yes
    // quotes it by name and narrows it to the one category agreed to.
    'space' => 'gives back one category of what the disk\'s offer holds as costing nothing, only against that offer and only that category',
    'downloads-pause' => 'rehearses pausing every download client, and pauses them only against that rehearsal',
    // A member's own ask for a title their search found, rehearsed first and
    // sent under a key so a retry is one ask.
    'ask' => 'rehearses asking for a title a member found, and asks for it as that member once under one key',
    'device-approve' => 'lets a device of the member\'s play on their own account, by the code that device\'s own app shows',
    'downloads-resume' => 'rehearses letting every download client fetch again, and resumes them only against that rehearsal',
    // Every part of a change to the line is sent as the operator wrote it, for
    // the core to read. The yes sends the change the rehearsal was asked with,
    // never what is in the fields when it is tapped.
    'bandwidth' => 'rehearses a change to how the line is shared, and makes it only as that rehearsal was asked',
    'household-allow' => 'rehearses a change to what the household or one member may ask for, and makes it only as that rehearsal was asked',
    'plugin-prove' => 'reads what proving a plugin again would ask, and proves it only carrying back the offer that reading named',
    'plugin-run' => 'rehearses running one of a plugin\'s demand recipes that asks for no value, and runs it only carrying back the offer that rehearsal named, with each value it would carry approved apart',
    'settings-set' => 'rehearses giving one setting a plugin\'s services read a value of the operator\'s, and writes it only carrying back the offer that rehearsal named; a secret is never named',
    'settings-clear' => 'rehearses putting one setting a plugin\'s services read back to its default, and writes it only carrying back the offer that rehearsal named',
    'adopt' => 'rehearses keeping the operator\'s own edits as the expected state, and adopts them only against that rehearsal',
    'switch' => 'rehearses making the forms chosen from the stack\'s own list the active set, and makes it only as that rehearsal was asked',
    'forget' => 'asks what removing everything lemonfiber keeps would take, and removes it only with that list shown',
    'accept' => 'accepts one warning the stack\'s own report raises, named from that report, after what it costs is shown',
    'search' => 'asks the indexers about the item a trace followed, with the term and season the trace was read with, only where the stack\'s own trace says a search would settle it and after what it spends is shown; never rehearsed',
    'credentials-revoke' => 'ends one grant of a credential to a third-party plugin, from the credentials screen, after the stack read what ending it would restart and said that the plugin stays installed and only rotating takes back what was handed; read first with no offer, and the yes carries the offer back',
    'internal-certificate-replace' => 'replaces the certificate the media server presents inside the stack, from its card on the credentials screen, after the stack read who is handed the new SHA-256 and whether the media server restarts; read first with no offer, and the yes carries the offer back; the core makes the certificate and its key on the machine, and the certificate this app pins is never touched',
    'diagnose' => 'runs the checks that disturb something: one the stack\'s own report leaves unverified, narrowed as that report names it, every check of a family, or every check, each after what it disturbs and its bound are shown; never rehearsed',
    // One run the record shows, named by its stamp. It takes no yes and offers
    // no rehearsal over the wire, so the only thing that spells it is an
    // agreement built from the record's own rows for that run — and a run the
    // record says cannot go back builds none.
    'run' => 'runs one run-and-exit service at once, named from the schedule the stack read, after one yes naming it; never rehearsed',
    'undo' => 'puts back one run the record shows, named by its stamp, after the record\'s rows for it were agreed to',
    // One removal at a time, and only against the reading of it the operator
    // was shown: the yes quotes that reading by name, so a reading that has
    // moved on is refused by the stack rather than carried out.
    'uninstall' => 'takes one of the four removals off the machine, against the reading of it the operator was shown and agreed to',

    // A long-running command handed to the machine's service manager, or taken
    // back from it. Each is asked for on its own and named by the command, so
    // nothing comes to run on a machine as a side effect of another act.
    'hosting-install' => 'hands one command the stack hosts to the machine\'s service manager, which keeps it running',
    'hosting-remove' => 'takes one command back from the machine\'s service manager, so it runs only while a terminal holds it',

    // A plugin, rehearsed and then installed. Asked with no offer it is the
    // reading and writes nothing; asked with the reading's name and every
    // value a recipe carries elsewhere approved as itself, it installs what
    // was shown. The stack runs the plugin's proofs and its own checks, and
    // puts the install back where either does not hold.
    'plugin-install' => 'rehearses installing one plugin, and installs the one rehearsed on a second yes with each value it sends approved',

    // The same two parts for a plugin already installed. An update fetches
    // the source the record names again, takes the installed version's
    // changes off, and puts it back on where the new one does not hold; a
    // removal takes the plugin's changes off and writes the record last.
    'plugin-update' => 'rehearses updating one installed plugin from the source its record names, and updates it on a second yes with each value it sends approved',
    'plugin-remove' => 'rehearses removing one installed plugin, naming every service it stops and every capability it leaves unfilled, and removes it on a second yes',

    // The one verb that fetches something. It names at most a title, and
    // with none the stack chooses something likely to work; the stack
    // refuses to grab outside the tunnel and never re-fetches what is
    // already here, so what it can do is what an operator asked to watch.
    'walkthrough' => 'fetches one thing while the operator watches, narrated end to end, on a stack already set up',

    // A support bundle, described and then written. Described, it writes
    // nothing; written, it is a file on the stack's own machine, holding
    // what the description listed. A setting is shown as it is only where
    // the operator named it and agreed to it on its own.
    'support' => 'describes a support bundle, and writes the one described on a second yes',

    // Moving in beside what is already on the machine, one verb per mode.
    // Each is asked twice: without the yes it says what it would come to and
    // does nothing; with it, it is carried out. The yes is only ever sent
    // after a pending answer to the same verb, which is the one thing
    // `AMoveAgreed` can be built from.
    'migrate-adopt' => 'takes over the setup already here, having first said what it would open and what it copies first',
    'migrate-import' => 'carries the old setup\'s own records across, having first said what would and would not come',
    'migrate-beside' => 'stands lemonfiber up beside the setup already here, having first said where each service would listen',
    'migrate-replace' => 'stops the setup already here and stands in its place, having first said what it would stop',
    'notify-choose' => 'chooses which of the ways the operator offered tell the member who holds the session that something they asked for has arrived, and none other',

    // Wires the services to each other. It changes nothing already right and
    // keeps what the operator changed, and it overwrites nothing of theirs.
    'seed' => 'wires the services to each other, keeping what the operator changed and changing nothing already right',

    // Chooses which service answers a capability two or more claim. Without
    // an offer it works the choice out and writes nothing, and it is sent as
    // a rehearsal besides; the write names the reading the operator was
    // shown, and the stack refuses it where that reading has moved.
    'wiring-fill' => 'chooses which service answers a capability, having first said what answers it now, what would after, and what it would leave unfilled',

    // A guard on the data location for the forms the operator names. It
    // stops those forms if the location goes, and never starts them again;
    // it is held only while the screen that started it keeps asking.
    'watch' => 'guards the data location for the forms named, while the screen that started it asks',
];

/** A verb that takes nothing away from what runs. */
const A_VERB_DISTURBS_NOTHING = 'nothing';

/** A verb whose screen names, before the yes, the bound of what it takes away. */
const A_VERB_DISTURBS_BOUNDED = 'bounded';

/** A verb whose screen says, before the yes, that no bound is given and none is guessed. */
const A_VERB_DISTURBS_OPEN_ENDED = 'open-ended';

/**
 * Every verb this application asks for, with what it disturbs, what bounds it,
 * and the screen test that shows the operator or member says so before acting.
 *
 * @var array<string, array{string, string, string}>
 */
const WHAT_EACH_VERB_DISTURBS = [
    'config-set' => [A_VERB_DISTURBS_BOUNDED, 'the services the staged change stops or interrupts, in the stack\'s words', 'tests/Feature/SeeingWhatAStackIsSetToTest.php::draws what a staged change would disturb before the yes, each in the stack\'s words'],
    'reset' => [A_VERB_DISTURBS_OPEN_ENDED, 'the stack says nothing beforehand of what putting it back disturbs', 'tests/Feature/PuttingTheConfigurationBackTest.php::says beside the yes that the stack gives no bound for what putting it back disturbs, and says it nowhere else'],
    'up' => [A_VERB_DISTURBS_NOTHING, 'a start takes nothing away, so it is a tap', 'tests/Feature/DecidingWhatToDoWithOneThingTest.php::a start is not asked about, because it disturbs nothing'],
    'pull' => [A_VERB_DISTURBS_OPEN_ENDED, 'a fetch may take long and use the line, with no length unless the stack reports one', 'tests/Feature/DecidingWhatToDoWithOneThingTest.php::draws the fetch\'s warning where a length would stand, and no length'],
    'down' => [A_VERB_DISTURBS_BOUNDED, 'the length the stack reports, or until the downloads named finish', 'tests/Feature/DecidingWhatToDoWithOneThingTest.php::the confirmation says how long the verb takes it away for'],
    'restart' => [A_VERB_DISTURBS_BOUNDED, 'the length the stack reports for a restart, its own figure', 'tests/Feature/DecidingWhatToDoWithOneThingTest.php::a stop and a restart are not held to the same clock'],
    'grant' => [A_VERB_DISTURBS_NOTHING, 'a grant for this device to play; nothing on the machine changes', 'tests/Feature/PlayingATitleTest.php::hands the player the location and door the core states, the grant it answered, from the start, under the title\'s name'],
    'watched' => [A_VERB_DISTURBS_NOTHING, 'the member\'s own place in a title; nothing on the machine changes', 'tests/Feature/KeepingTheMembersPlaceTest.php::tells the core where the member is while it plays and when it pauses'],
    'tune' => [A_VERB_DISTURBS_BOUNDED, 'one channel\'s stream, closed when it stops playing', 'tests/Feature/WatchingLiveTvTest.php::tells the core a channel closed on the player stopped, and says nothing'],
    'household-approve' => [A_VERB_DISTURBS_BOUNDED, 'the size of what it fetches, measured or labelled an estimate', 'tests/Feature/SeeingWhatTheHouseholdAskedForTest.php::an estimate is labelled as one, and a measurement is not'],
    'household-decline' => [A_VERB_DISTURBS_NOTHING, 'a sentence to the member; nothing on the machine changes', 'tests/Feature/SeeingWhatTheHouseholdAskedForTest.php::turning one down asks for the sentence before it sends anything'],
    'update' => [A_VERB_DISTURBS_BOUNDED, 'the services named stop and start again', 'tests/Feature/SeeingHowCurrentAStackIsTest.php::asks before it takes one, and names what it would change'],
    'invite' => [A_VERB_DISTURBS_NOTHING, 'an account and what it grants; nothing running changes', 'tests/Feature/AskingSomebodyInTest.php::says what the invitation would grant, and when it lapses, before anything is sent'],
    'reissue' => [A_VERB_DISTURBS_BOUNDED, 'one member\'s password, named', 'tests/Feature/AskingSomebodyInTest.php::takes a password off only once asked twice, for somebody listed, naming them and nothing else'],
    'household-handoff' => [A_VERB_DISTURBS_NOTHING, 'a code shown for one member; nothing on the machine changes', 'tests/Feature/ConnectingADeviceTest.php::asks nothing on open, and offers to show the code for the member it names'],
    'companion-pair' => [A_VERB_DISTURBS_NOTHING, 'a pairing code that admits nobody; nothing on the machine changes', 'tests/Feature/PairingAPhoneTest.php::asks nothing on open, and offers to make a code'],
    'remove' => [A_VERB_DISTURBS_BOUNDED, 'one member, and the requests named that go with them', 'tests/Feature/TakingSomebodyOutTest.php::draws what taking them out would cost, said to be only that, and offers the yes beneath it'],
    'quality-set' => [A_VERB_DISTURBS_NOTHING, 'a preset recorded; one the machine would transcode is held and said', 'tests/Feature/ChoosingHowGoodItShouldBeTest.php::shows a held choice with why it was held, and confirming is a tap of its own'],
    'quality-upgrade' => [A_VERB_DISTURBS_BOUNDED, 'what it fetches again, kind by kind', 'tests/Feature/ChoosingHowGoodItShouldBeTest.php::describes upgrading kind by kind before anything is fetched, and upgrades only on a second tap'],
    'subtitles-fetch' => [A_VERB_DISTURBS_OPEN_ENDED, 'the providers are asked, and the stack says nothing beforehand of what that disturbs or for how long', 'tests/Feature/SeeingWhereTheSubtitlesStandTest.php::says before any fetch that the stack gives no bound for it, and that the proof is one fetch the stack picks'],
    'subtitles-prove' => [A_VERB_DISTURBS_BOUNDED, 'one test fetch the stack picks', 'tests/Feature/SeeingWhereTheSubtitlesStandTest.php::says before any fetch that the stack gives no bound for it, and that the proof is one fetch the stack picks'],
    'quality-sync' => [A_VERB_DISTURBS_BOUNDED, 'every create, removal and score change previewed', 'tests/Feature/SeeingWhatTheAutomationIsDoingTest.php::previews every create, removal and score change, and applies only after that preview'],
    'backup' => [A_VERB_DISTURBS_BOUNDED, 'the copy named, and that older copies may be removed', 'tests/Feature/TakingACopyTest.php::names the whole stack before anything is taken, and takes nothing until the yes'],
    'restore' => [A_VERB_DISTURBS_BOUNDED, 'what the rehearsal lists it puts back, overwrites and moves', 'tests/Feature/PuttingACopyBackTest.php::rehearses first, labelled as one, with the scope, what wrote it, what it holds and where the data would go'],
    'stop-seeding' => [A_VERB_DISTURBS_BOUNDED, 'one download, and nothing else on the machine', 'tests/Feature/StoppingSeedingOneDownloadTest.php::asks what stopping seeding would cost first, and draws all of it as its own act before the yes'],
    'space' => [A_VERB_DISTURBS_BOUNDED, 'one category, its size and its files', 'tests/Feature/GivingRoomBackTest.php::confirms once, naming the category, its size, how many files it holds and that it cannot be undone'],
    'downloads-pause' => [A_VERB_DISTURBS_BOUNDED, 'every download client, each listed', 'tests/Feature/PausingTheDownloadsTest.php::rehearses first, and draws what every client is doing and the one it could not reach, before the yes'],
    'ask' => [A_VERB_DISTURBS_NOTHING, 'a request the core weighs; nothing on the machine changes before it does', 'tests/Feature/SearchingForATitleTest.php::rehearses on its first frame and shows the core\'s sentence on approval and allowance before the member asks'],
    'device-approve' => [A_VERB_DISTURBS_NOTHING, 'one device of the member\'s may play; nothing on the machine changes', 'tests/Feature/WatchingOnAnotherDeviceTest.php::opens one field for the code over the tab, and closes it without sending anything'],
    'downloads-resume' => [A_VERB_DISTURBS_BOUNDED, 'every download client, each listed', 'tests/Feature/PausingTheDownloadsTest.php::rehearses a resume as a resume, with the caution a spent cap carries'],
    'bandwidth' => [A_VERB_DISTURBS_BOUNDED, 'each client\'s limit, and a lift lasting at most four hours', 'tests/Feature/ChangingHowTheLineIsSharedTest.php::rehearses every part as typed, follows the work, and draws it labelled as a rehearsal with each client'],
    'household-allow' => [A_VERB_DISTURBS_NOTHING, 'what the household may ask for; nothing running changes', 'tests/Feature/ChangingWhatTheHouseholdMayAskTest.php::rehearses for the member chosen, follows the work, and draws the stack\'s words labelled as a rehearsal'],
    'plugin-prove' => [A_VERB_DISTURBS_BOUNDED, 'what the proof would ask, read first', 'tests/Feature/ProvingAPluginAgainTest.php::reads what the proof would ask and which capability a pass would clear, before the yes'],
    'plugin-run' => [A_VERB_DISTURBS_BOUNDED, 'every step of the recipe, rehearsed first', 'tests/Feature/RunningAPluginsRecipeTest.php::rehearses the run first, labelled a rehearsal, with every step and each pair it carries off the machine on a switch of its own, all off'],
    'settings-set' => [A_VERB_DISTURBS_BOUNDED, 'the services named restart', 'tests/Feature/ChangingAPluginsSettingTest.php::rehearses what is typed, follows the work, and draws it labelled as a rehearsal with every service it restarts'],
    'settings-clear' => [A_VERB_DISTURBS_BOUNDED, 'the services named restart, or none', 'tests/Feature/ChangingAPluginsSettingTest.php::rehearses putting a setting back to its default, and says where that restarts nothing'],
    'adopt' => [A_VERB_DISTURBS_OPEN_ENDED, 'the stack says nothing beforehand of what adopting disturbs', 'tests/Feature/AdoptingTheEditsTest.php::says beside the adopting yes that the stack gives no bound for what adopting disturbs'],
    'switch' => [A_VERB_DISTURBS_BOUNDED, 'what would stop, start and keep running', 'tests/Feature/SwitchingTheFormsTest.php::rehearses, follows the work, and draws what would stop, start and keep labelled as a rehearsal'],
    'forget' => [A_VERB_DISTURBS_NOTHING, 'what this app keeps; the library, the downloads and the running containers are not touched', 'tests/Feature/RemovingEverythingKeptTest.php::says what is not touched and that this app\'s session ends, before anything is asked'],
    'accept' => [A_VERB_DISTURBS_NOTHING, 'an acceptance recorded, with what the choice costs in the stack\'s words', 'tests/Feature/AcceptingAChoiceTest.php::says what the choice costs in the stack\'s words before anything is sent, and offers accepting it'],
    'search' => [A_VERB_DISTURBS_BOUNDED, 'what the search spends and covers, in the stack\'s words', 'tests/Feature/SeeingWhereThisGotToTest.php::offers asking the indexers only where the stack says a search would settle the trace, with what it spends and covers first'],
    'credentials-revoke' => [A_VERB_DISTURBS_BOUNDED, 'the services named restart', 'tests/Feature/EndingAGrantTest.php::reads what ending a grant would do first, labelled as nothing ended yet, with what restarts and what stays'],
    'internal-certificate-replace' => [A_VERB_DISTURBS_BOUNDED, 'the media server, and who is watching on it now', 'tests/Feature/ReplacingTheInternalCertificateTest.php::reads what replacing it would do first, labelled as nothing replaced yet, in the stack\'s words, with who is watching now'],
    'diagnose' => [A_VERB_DISTURBS_BOUNDED, 'the bound the stack gives each check, or that it gives none and none is guessed', 'tests/Feature/RunningACheckThatDisturbsTest.php::says what running it disturbs and the bound the stack gives before anything is sent, never as a rehearsal'],
    'run' => [A_VERB_DISTURBS_OPEN_ENDED, 'the stack says nothing beforehand of what a run disturbs or how long it takes', 'tests/Feature/SeeingWhatRunsOnAScheduleTest.php::says before the yes that the stack gives no bound for what a run disturbs or how long it takes'],
    'undo' => [A_VERB_DISTURBS_BOUNDED, 'the record\'s rows for the run', 'tests/Feature/PuttingARunBackTest.php::shows what goes with the run from the record\'s own rows, before anything is agreed to'],
    'uninstall' => [A_VERB_DISTURBS_BOUNDED, 'every line going, and what is kept', 'tests/Feature/TakingItOffThisMachineTest.php::says how much of it was read before anything else, then every line going, what is kept and why, and what goes takes'],
    'hosting-install' => [A_VERB_DISTURBS_BOUNDED, 'one command, handed to the machine\'s service manager', 'tests/Feature/SeeingWhatKeepsRunningTest.php::says before the yes what handing one command over or back does to the machine, and to that command alone'],
    'hosting-remove' => [A_VERB_DISTURBS_BOUNDED, 'one command, taken back from the machine\'s service manager', 'tests/Feature/SeeingWhatKeepsRunningTest.php::says before the yes what handing one command over or back does to the machine, and to that command alone'],
    'plugin-install' => [A_VERB_DISTURBS_BOUNDED, 'the changes the rehearsal lists, or none', 'tests/Feature/WhatExtendsThisStackTest.php::rehearses an install and draws all of it as a rehearsal, every proof not asked'],
    'plugin-update' => [A_VERB_DISTURBS_BOUNDED, 'the services named stop', 'tests/Feature/WhatExtendsThisStackTest.php::rehearses an update and draws it as a rehearsal: from and to, what stops, what comes off, and the new version'],
    'plugin-remove' => [A_VERB_DISTURBS_BOUNDED, 'the services named stop, and the capabilities named are left unfilled', 'tests/Feature/WhatExtendsThisStackTest.php::rehearses a removal with what it would leave unfilled, and says one whose record was not written is partial and not removed'],
    'walkthrough' => [A_VERB_DISTURBS_OPEN_ENDED, 'a walk fetches, which may take long and use the line, with no length said', 'tests/Feature/WatchingOneThingArriveTest.php::says before a walk that it fetches as a fetch does, open-ended, and says it no more while the walk runs'],
    'support' => [A_VERB_DISTURBS_NOTHING, 'one file written where the description says; nothing leaves the machine', 'tests/Feature/AskingForHelpTest.php::draws the description whole, what it reveals and what is missing among it, and writes nothing'],
    'migrate-adopt' => [A_VERB_DISTURBS_NOTHING, 'what is already running is left as it is, as the stack says of the mode', 'tests/Feature/MovingInBesideWhatIsHereTest.php::says what it copies first before the yes, and sends the yes only beneath a pending answer'],
    'migrate-import' => [A_VERB_DISTURBS_NOTHING, 'records carried across; the stack says of each mode whether it disturbs', 'tests/Feature/SeeingWhatIsAlreadyHereTest.php::offers the modes in the stack\'s order, each with what it comes to and whether it disturbs, and chooses only adopting'],
    'migrate-beside' => [A_VERB_DISTURBS_BOUNDED, 'the services named move to the ports named', 'tests/Feature/SeeingWhatIsAlreadyHereTest.php::names what holds a port in the way, and where a moved service would be reached'],
    'migrate-replace' => [A_VERB_DISTURBS_BOUNDED, 'what is already running that it would stop, each named', 'tests/Feature/MovingInBesideWhatIsHereTest.php::says what replacing would stop, or what would not stop ahead of what it stopped'],
    'notify-choose' => [A_VERB_DISTURBS_NOTHING, 'the member\'s own choice of how they are told; nothing on the machine changes', 'tests/Feature/SeeingWhatYouAreOwedTest.php::sends the whole choice when a way is pressed, and draws what the core answered'],
    'seed' => [A_VERB_DISTURBS_OPEN_ENDED, 'the stack says nothing beforehand of what a run disturbs', 'tests/Feature/WiringTheServicesTest.php::says beside the run it offers that the stack gives no bound for what a run disturbs, and says it no more while one runs'],
    'wiring-fill' => [A_VERB_DISTURBS_BOUNDED, 'what answers the capability now, what would after, and what is left unfilled', 'tests/Feature/ChoosingWhoAnswersTest.php::a tap asks what the choice would come to, writes nothing, and draws all of it before the yes'],
    'watch' => [A_VERB_DISTURBS_BOUNDED, 'the forms named, only while this screen asks', 'tests/Feature/GuardingWhileYouWatchTest.php::says, before any guard starts, that it lives only while this screen asks and is not hosted, and what one does'],
];

/**
 * Every action the application builds, by the name the contract gives it.
 *
 * Read off what each source imports from the SDK's generated actions: an
 * action can be built only by a class that names it, so an import is where
 * every one shows. The name is the class's own `ACTION`, which is the
 * contract's word rather than this app's.
 *
 * @return list<string>
 */
function everyActionTheAppBuilds(): array
{
    $found = [];

    foreach (theApplicationsSources() as $path) {
        preg_match_all('/^use (Lemonfiber\\\\Sdk\\\\Generated\\\\\w+Action);$/m', (string) file_get_contents($path), $imported);

        foreach ($imported[1] as $class) {
            $name = class_exists($class) ? new ReflectionClass($class)->getConstant('ACTION') : false;

            if (is_subclass_of($class, ActionRequest::class) && is_string($name)) {
                $found[] = $name;
            }
        }
    }

    $found = array_values(array_unique($found));
    sort($found);

    return $found;
}

/**
 * Every class of this application's own that would be an action.
 *
 * An action class written here is a name this app chose rather than one the
 * contract lists, and `setup` is a name — which is the whole of what is
 * refused. An anonymous class extending it is the same thing written inline.
 *
 * @return list<string>
 */
function everyActionOfTheAppsOwn(): array
{
    $found = [];

    foreach (theApplicationsSources() as $path) {
        if (preg_match('/extends\s+\\\\?(Lemonfiber\\\\Sdk\\\\)?ActionRequest\b/', (string) file_get_contents($path)) === 1) {
            $found[] = $path;
        }
    }

    return $found;
}

/**
 * Every file of this application, leaving its tests out.
 *
 * @return list<string>
 */
function theApplicationsSources(): array
{
    $sources = [
        ...Tree::filesUnder(Tree::at('app-modules'), '.php'),
        ...Tree::filesUnder(Tree::at('bootstrap'), '.php'),
    ];

    return array_values(array_filter(
        $sources,
        static fn(string $path): bool => ! str_contains($path, '/tests/'),
    ));
}

/**
 * An agreement to take an update, which is the only thing that spells `update`.
 *
 * Built rather than read off an enum, because there is no enum: one thing can
 * be done about an update, and the name lives on the agreement. Nothing about
 * the services changes what it is asked by, so the smallest update a reading
 * can offer is enough to ask it.
 */
function anUpdateSomebodyAgreedTo(): TakingAnUpdate
{
    return TakingAnUpdate::offeredBy(Upkeep::reported(
        AgainstThePins::UpdatesAvailable,
        Releases::none(),
        Services::these(ServiceId::called('jellyfin')),
        Services::none(),
        HowServicesTookIt::none(),
        HowTheNotesStand::Current,
        TheStackEdits::none(),
    ));
}

/**
 * Every method the application actually calls on a client.
 *
 * Driven by the client's own method names rather than by a receiver named
 * `$client`, and that is the whole of whether this rule works. Matching the
 * receiver reads one spelling of a call: `$door = $client; $door->act(...)`
 * walked past every assertion here, and so did the two calls `Menders` already
 * makes — `$this->clients->client(...)->whatBecameOf(...)` is chained and never
 * lands in a variable at all, so a door this app has opened since the repairs screen was
 * built was one this rule had never seen.
 *
 * It over-approximates: a method of the same name on something that is not a
 * client counts too, and `Mending::whatBecameOf()` is one. That is the safe
 * direction — this rule can then ask for an explanation it did not need, and
 * never miss one it did. Under-approximating is what let `setup` through.
 *
 * @return list<string>
 */
function everyDoorTheAppOpens(): array
{
    $said = implode("\n", array_map(
        static fn(string $path): string => (string) file_get_contents($path),
        theApplicationsSources(),
    ));

    $found = [];

    foreach (everyDoorTheClientHas() as $door) {
        if (preg_match(sprintf('/->%s\s*\(/', preg_quote($door, '/')), $said) === 1) {
            $found[] = $door;
        }
    }

    sort($found);

    return $found;
}

/**
 * Every method the SDK's client publishes.
 *
 * Read from the class rather than listed, so a door added to the SDK is one
 * this rule can see the day it arrives — which is the half a hand-kept list
 * cannot have.
 *
 * @return list<string>
 */
function everyDoorTheClientHas(): array
{
    $found = [];

    foreach (new ReflectionClass(Client::class)->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        // Statics are not doors. `Client::at()` builds a client rather than
        // doing anything to a stack, and what may build one is
        // `NothingOpensAConnectionByHandTest`'s question — every connection
        // through `PinnedClients`, so the certificate pin lives in one file.
        // Left in, it also reads `$stack->at()` as a door, which is an address
        // accessor with the same name and nothing to do with a client.
        if ($method->isConstructor() || $method->isStatic()) {
            continue;
        }

        $found[] = $method->getName();
    }

    return $found;
}

it('the app opens only the doors it has a reason for', function (): void {
    $opened = everyDoorTheAppOpens();

    expect($opened)->not->toBe([], 'no call on a client was found anywhere, so this rule read nothing');

    $explained = array_map(strval(...), array_keys(DOORS_THE_APP_OPENS));
    $unexplained = array_values(array_diff($opened, $explained, array_keys(DOORS_THE_APP_ONLY_SHARES_A_NAME_WITH)));

    expect($unexplained)->toBe([], sprintf(
        "These are called on a stack's client and this rule has no reason for them:\n  %s\n\n"
        . 'Every door is a thing this app can do to somebody\'s machine. `act()` in particular '
        . 'takes an endpoint and a body, which is how a stack is configured and how a credential '
        . "would be written — `N1-R4` and `N2-R12` refuse both by name.\n"
        . "Add the door here with the requirement it serves, or do not open it.\n",
        implode("\n  ", $unexplained),
    ));
});

it('every door this rule names is one the client still has', function (): void {
    // The other direction. A method renamed in the SDK would leave this rule
    // permitting a door that no longer exists and silently permitting nothing —
    // which is a rule that goes on passing while describing a contract nobody
    // speaks any more.
    $missing = [];

    foreach (array_keys(DOORS_THE_APP_OPENS) as $door) {
        if (! method_exists(Client::class, $door)) {
            $missing[] = $door;
        }
    }

    expect($missing)->toBe([], sprintf(
        "This rule names doors the SDK's client does not have:\n  %s\n",
        implode("\n  ", $missing),
    ));
});

it('every door the app only shares a name with is one the client has, the app does not open, and the analyser refuses on the client', function (): void {
    $refused = (string) file_get_contents(Tree::at('phpstan/disallowed-methods-and-names.neon'));
    $unrefused = [];

    foreach (array_keys(DOORS_THE_APP_ONLY_SHARES_A_NAME_WITH) as $door) {
        $call = sprintf("'%s::%s()'", Client::class, $door);

        if (! in_array($door, everyDoorTheClientHas(), strict: true) || array_key_exists($door, DOORS_THE_APP_OPENS) || ! str_contains($refused, $call)) {
            $unrefused[] = $door;
        }
    }

    expect($unrefused)->toBe([], sprintf(
        "These are said to share a name with the client's doors, and are not a door of the client's that the app leaves shut and the analyser refuses:\n  %s\n",
        implode("\n  ", $unrefused),
    ));
});

it('the door that writes is handed only the actions the contract lists', function (): void {
    // Named rather than left to the list above, because this is the one that
    // matters and a reader of the list should not have to work out which.
    // Asked by name through reflection, so a client that stopped having `act()`
    // fails here rather than leaving this case passing about a door that is
    // gone — the same both-directions shape as the rule above.
    $doors = array_map(
        static fn(ReflectionMethod $method): string => $method->getName(),
        new ReflectionClass(Client::class)->getMethods(ReflectionMethod::IS_PUBLIC),
    );

    expect($doors)->toContain('act');

    expect(everyActionOfTheAppsOwn())->toBe([], sprintf(
        "These write an action of their own for the writing door:\n  %s\n\n"
        . 'An action this app writes is a name it chose, and the door takes any name a stack '
        . "offers — `setup` among them (`N1-R4`), and the ones that write a credential (`N2-R12`). "
        . "Build the class the SDK generates for the action instead.\n",
        implode("\n  ", everyActionOfTheAppsOwn()),
    ));

    $built = everyActionTheAppBuilds();
    $explained = array_map(strval(...), array_keys(VERBS_THE_APP_ASKS_FOR));
    sort($explained);

    expect($built)->not->toBe([], 'no action the app builds was found, so this rule read nothing')
        ->and($built)->toBe($explained, sprintf(
            "The actions this app builds and the verbs this rule explains are not the same set:\n"
            . "  built:     %s\n  explained: %s\n",
            implode(', ', $built),
            implode(', ', $explained),
        ));
});

it('every action this app asks for has a reason, and every reason an action', function (): void {
    // Both directions, because they catch different mistakes. The forward check
    // finds a case that lost its reason; only the reverse finds the verb
    // somebody adds to this list by hand, which is the edit that would widen
    // what this app can ask for without widening the enum.
    // Every closed set, and the one agreement that is not a set, because a
    // screen asks whether a stack offers each by these names and the rule is
    // about that door rather than about services. One left out here is a verb this app can ask for
    // and this rule does not explain, which is the shape of a rule claiming
    // more than it enforces.
    $asked = [
        ...array_map(static fn(WhatToDoWithIt $doing): string => $doing->asked(), WhatToDoWithIt::cases()),
        ...array_map(static fn(WhatWasDecided $decided): string => $decided->asked(), WhatWasDecided::cases()),
        ...array_map(static fn(WhatToChange $change): string => $change->asked(), WhatToChange::cases()),
        ...array_map(static fn(AskingThemIn $asking): string => $asking->asked(), AskingThemIn::cases()),
        ...array_map(static fn(TakingThemOut $out): string => $out->asked(), TakingThemOut::cases()),
        ...array_map(static fn(WhatToDoAboutQuality $about): string => $about->asked(), WhatToDoAboutQuality::cases()),
        ...array_map(static fn(WhatToDoWithACopy $copy): string => $copy->asked(), WhatToDoWithACopy::cases()),
        ...array_map(static fn(WhatToDoAboutPairing $pairing): string => $pairing->asked(), WhatToDoAboutPairing::cases()),
        ...array_map(static fn(ConnectingADevice $connecting): string => $connecting->asked(), ConnectingADevice::cases()),
        ...array_map(static fn(MovingInBy $by): string => $by->asked(), MovingInBy::cases()),
        ...array_map(static fn(WhatToDoAboutWiring $about): string => $about->asked(), WhatToDoAboutWiring::cases()),
        ...array_map(static fn(WhatToDoWithADownload $download): string => $download->asked(), WhatToDoWithADownload::cases()),
        ...array_map(static fn(WhatToDoWithTheDownloads $downloads): string => $downloads->asked(), WhatToDoWithTheDownloads::cases()),
        ...array_map(static fn(ChangingTheLine $line): string => $line->asked(), ChangingTheLine::cases()),
        ...array_map(static fn(ChangingASetting $setting): string => $setting->asked(), ChangingASetting::cases()),
        ...array_map(static fn(ChoosingWhatIsAllowed $allowed): string => $allowed->asked(), ChoosingWhatIsAllowed::cases()),
        ...array_map(static fn(AcceptingAChoice $accepting): string => $accepting->asked(), AcceptingAChoice::cases()),
        ...array_map(static fn(CheckingWhatDisturbs $checking): string => $checking->asked(), CheckingWhatDisturbs::cases()),
        ...array_map(static fn(RevokingAGrant $revoking): string => $revoking->asked(), RevokingAGrant::cases()),
        ...array_map(static fn(ReplacingACertificate $replacing): string => $replacing->asked(), ReplacingACertificate::cases()),
        ...array_map(static fn(GivingBackTheRoom $giving): string => $giving->asked(), GivingBackTheRoom::cases()),
        ...array_map(static fn(SearchingTheIndexers $searching): string => $searching->asked(), SearchingTheIndexers::cases()),
        ...array_map(static fn(ForgettingWhatIsKept $forgetting): string => $forgetting->asked(), ForgettingWhatIsKept::cases()),
        ...array_map(static fn(SwitchingTheForms $switching): string => $switching->asked(), SwitchingTheForms::cases()),
        ...array_map(static fn(WhatToDoWithARun $run): string => $run->asked(), WhatToDoWithARun::cases()),
        ...array_map(static fn(RunningItNow $now): string => $now->asked(), RunningItNow::cases()),
        ...array_map(static fn(FetchingSubtitles $fetching): string => $fetching->asked(), FetchingSubtitles::cases()),
        ...array_map(static fn(TakingItOff $off): string => $off->asked(), TakingItOff::cases()),
        ...array_map(static fn(AskingForIt $ask): string => $ask->asked(), AskingForIt::cases()),
        ...array_map(static fn(WatchingOnAnotherDevice $device): string => $device->asked(), WatchingOnAnotherDevice::cases()),
        ...array_map(static fn(ChoosingHowToBeTold $told): string => $told->asked(), ChoosingHowToBeTold::cases()),
        ...array_map(static fn(HandingOver $over): string => $over->asked(), HandingOver::cases()),
        ...array_map(static fn(ExtendingIt $extending): string => $extending->asked(), ExtendingIt::cases()),
        ...array_map(static fn(WhatThePlayerAsks $player): string => $player->asked(), WhatThePlayerAsks::cases()),
        anUpdateSomebodyAgreedTo()->asked(),
        WhatToWalk::called('')->asked(),
        ABundleAsked::described(HowManyLines::asMuchAsAPhoneShows(), WhatFilenamesShow::Replaced, SettingsToReveal::none())->asked(),
        AGuardAskedFor::of(Forms::none())->asked(),
    ];
    $explained = array_map(strval(...), array_keys(VERBS_THE_APP_ASKS_FOR));

    sort($asked);
    sort($explained);

    expect($asked)->toBe($explained, sprintf(
        "The verbs this app can ask for and the verbs this rule explains are not the same set:\n"
        . "  asked:     %s\n  explained: %s\n",
        implode(', ', $asked),
        implode(', ', $explained),
    ));
});

it('says of every verb what it disturbs, and names the screen test that shows it before the act', function (): void {
    $classes = [A_VERB_DISTURBS_NOTHING, A_VERB_DISTURBS_BOUNDED, A_VERB_DISTURBS_OPEN_ENDED];
    $unproven = [];

    foreach (WHAT_EACH_VERB_DISTURBS as $verb => [, $bound, $shown]) {
        [$file, $title] = explode('::', $shown, 2);
        $source = is_file(Tree::at($file)) ? (string) file_get_contents(Tree::at($file)) : '';

        if (trim($bound) === '' || ! str_contains($source, sprintf("it('%s'", str_replace("'", "\\'", $title)))) {
            $unproven[] = sprintf('%s: %s', $verb, $shown);
        }
    }

    expect(array_keys(WHAT_EACH_VERB_DISTURBS))->toBe(array_keys(VERBS_THE_APP_ASKS_FOR))
        ->and(array_values(array_diff(array_unique(array_column(WHAT_EACH_VERB_DISTURBS, 0)), $classes)))->toBe([])
        ->and($unproven)->toBe([], sprintf(
            "These verbs do not class what they disturb, or name no screen test that exists:\n  %s\n\n"
            . 'Every verb states before it acts whether what it disturbs is nothing, bounded (naming the bound) '
            . 'or open-ended, and names the test that shows its screen says so (B2-R16).',
            implode("\n  ", $unproven),
        ));
});
