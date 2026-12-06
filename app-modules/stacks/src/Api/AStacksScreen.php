<?php

declare(strict_types=1);

namespace Modules\Stacks\Api;

use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\WhatAScreenIsAbout;

use function rawurlencode;
use function str_contains;
use function str_replace;
use function trim;

/**
 * Every screen a stack has, and the one place each one's path is written.
 *
 * The providers register these patterns and every builder fills them, so a
 * path and the pattern it has to match are one string. Both the operator's
 * and the member's surfaces send people here, which is why it is published by
 * a capability module neither surface owns.
 */
enum AStacksScreen: string
{
    /** How this machine is doing, which is what the app is for. */
    case Health = '/stacks/{stack}';

    /** Where a password is offered, and a session that ended is renewed. */
    case SignIn = '/stacks/{stack}/sign-in';

    /** Where a member signs in by a code a service outside the house approves. */
    case SignInByCode = '/stacks/{stack}/sign-in/code';

    /** What the household has asked this machine for. */
    case Requests = '/stacks/{stack}/requests';

    /** What this machine says the household may ask it for, read by the operator. */
    case Allowance = '/stacks/{stack}/allowance';

    /** What this machine would put right, stated before any yes. */
    case Repairs = '/stacks/{stack}/repairs';

    /** What has stopped coming in, which is the first of four. */
    case Stuck = '/stacks/{stack}/stuck';


    /** What this machine is running, as a list of rows. */
    case Services = '/stacks/{stack}/services';

    /** What this machine keeps running when nobody is signed in. */
    case Hosting = '/stacks/{stack}/keeps-running';

    /** What happened while nobody was looking: what this machine came back to after it last started. */
    case WhileNobodyWasLooking = '/stacks/{stack}/while-nobody-was-looking';

    /** What the outside watcher sees, beside what the stack says of the same services. */
    case Watcher = '/stacks/{stack}/watcher';

    /** How the queue heals itself: what it would act on and why, and every run it took. */
    case Queue = '/stacks/{stack}/queue';

    /** Every run-and-exit service and how its last run went. */
    case Scheduled = '/stacks/{stack}/scheduled';

    /** Every automation the stack runs, each with its proof, and its quality sync. */
    case Automations = '/stacks/{stack}/automations';

    /** The subtitle finder, each item missing a language, and fetching now and its proof. */
    case Subtitles = '/stacks/{stack}/subtitles';

    /** What setup settled, as facts about the stack. */
    case Settled = '/stacks/{stack}/settled';

    /** Every decision setup makes, held or not, and changing each through the stack's review. */
    case Decided = '/stacks/{stack}/decided';

    /** How the stack serves its web surface, and the certificate it presents. */
    case Served = '/stacks/{stack}/served';

    /** A guard on this machine's data location, held only while its screen keeps asking. */
    case Guard = '/stacks/{stack}/guard';

    /** Everything this machine is set to, as the machine itself lists it. */
    case Settings = '/stacks/{stack}/settings';

    /** Every setting and secret in the machine's stores that no installed plugin reads, and changing a setting. */
    case OwnSettings = '/stacks/{stack}/settings/own';

    /** Every area the operator told this machine to leave alone, with their reason and what it covers now. */
    case LeftAlone = '/stacks/{stack}/left-alone';

    /** What this phone keeps of this machine, and taking it off the phone. */
    case OnThisPhone = '/stacks/{stack}/on-this-phone';

    /**
     * One thing this machine runs, and the verbs about it.
     *
     * A service or a whole form, which is the two granularities arriving
     * at one screen. The second segment is the name either goes by:
     * {@see Screens\WhatToDoWithThis} reads a service first and a form second,
     * which is the narrower reading and the safer one where a stack has named
     * a service after its form.
     */
    case Doing = '/stacks/{stack}/do/{about}';

    /** Where this machine stands on being up to date. */
    case Updates = '/stacks/{stack}/updates';

    /** What is running here that this machine's own configuration never declared. */
    case Elsewhere = '/stacks/{stack}/elsewhere';

    /** What one of this machine's services has been saying. */
    case Logs = '/stacks/{stack}/logs/{about}';

    /** Everything one service this machine holds back waits for, and giving it the settings among that. */
    case Waiting = '/stacks/{stack}/waiting/{about}';

    /**
     * What this machine says the member holding the session is owed, and what
     * they have asked it for: the member's Requests tab.
     *
     * The member's four tabs are cases here rather than an enum of their own
     * for the reason the type carries: each is a screen under one machine,
     * reached by naming that machine, and a second enum spelling
     * `/stacks/{stack}/` would be the drift this exists to prevent with the
     * placeholder in a different file.
     */
    case Owed = '/stacks/{stack}/yours';

    /**
     * What this machine says the member holding the session may watch: the
     * member's Home tab, where a member lands.
     *
     * Not under `yours`: what a member may ask for and what they already have
     * are two readings of two endpoints, and one path covering both would be
     * a screen having to decide which the person meant.
     */
    case Shelf = '/stacks/{stack}/watch';

    /**
     * One title on the member's shelf, opened from the poster that shows it:
     * its name, kind and year, and the action it carries.
     *
     * Under `watch` because it is reached from nowhere else: it details one
     * thing Home shows, which is what the second segment names.
     */
    case Title = '/stacks/{stack}/watch/{about}';

    /** The live TV guide, opened from See all on Home's Live TV shelf: every channel's programmes across the window the core answers. */
    case Guide = '/stacks/{stack}/guide';

    /** The member's Search tab: titles the house does not hold yet, found by the core under their limits. */
    case Search = '/stacks/{stack}/search';

    /**
     * One title a member's search found, with what asking for it would come to and the ask.
     *
     * Under `found` because it is reached only from a search: the second
     * segment is the id the search listed it under, and the rest of what the
     * search said of it is carried along.
     */
    case Found = '/stacks/{stack}/found/{about}';

    /** One music or book ask of the member's, opened from Home: its name, its kind, and where it stands as the action, not usable. */
    case Asked = '/stacks/{stack}/asked/{about}';

    /** The member's own corner of the app: changing house, the phone's settings and taking the house off the phone. */
    case Profile = '/stacks/{stack}/profile';

    /**
     * The member's side as somebody invited with the household's defaults sees
     * it: the operator's preview.
     *
     * Not under the member's own paths. It is opened with the operator's
     * session and is never built for a member's, so a path a member's tab could
     * lead to would be a route the guard had to tell apart by something other
     * than its name.
     */
    case AsAMember = '/stacks/{stack}/as-a-member';

    /** Every session the media server is playing now, for the operator. */
    case Playing = '/stacks/{stack}/playing';

    /**
     * What this machine has changed about itself, and how far each could be put back.
     *
     * Beside what it is set to rather than under it: that screen is a setting
     * as it stands now, and this is how it came to stand there.
     */
    case Record = '/stacks/{stack}/record';

    /**
     * Putting back one run the record shows, agreed to before anything is asked.
     *
     * The second segment is the stamp the record keeps the run under.
     */
    case RunBack = '/stacks/{stack}/record/{about}';

    /**
     * Where every service on this machine comes from.
     *
     * Beside the record: that screen is what was done, and this is what it was
     * done with.
     */
    case Origins = '/stacks/{stack}/origins';

    /**
     * What each service on this machine is for, and what became of any it dropped.
     *
     * Beside where each comes from: that screen is what a service is made of,
     * and this is what the house goes without while it is down.
     */
    case Catalogue = '/stacks/{stack}/catalogue';

    /**
     * Everything that leaves this machine: lemonfiber's own requests, and its
     * services'.
     */
    case Leaving = '/stacks/{stack}/leaving';

    /** What this machine will tell its operator about. */
    case Told = '/stacks/{stack}/told';

    /** Where this machine's alerts go: every back-end, how far each is proven, and how its deliveries went. */
    case Alerts = '/stacks/{stack}/alerts';

    /** One back-end this machine's alerts go to, with every delivery it failed since the last confirmed one. */
    case AlertBackEnd = '/stacks/{stack}/alerts/{about}';

    /** How this machine shares its line with the household, and changing it. */
    case Line = '/stacks/{stack}/line';

    /** What this machine keeps, where, and why, and the copies it holds. */
    case Keeps = '/stacks/{stack}/keeps';

    /** Taking a copy of this machine's stack, of all of it or of one service. */
    case Copy = '/stacks/{stack}/copy';

    /** The stack's two settings for a running copy: the limit a backup is held to, and the minutes that make one stalled. */
    case CopiesRun = '/stacks/{stack}/copy/settings';

    /**
     * Putting one copy back, rehearsed before anything is agreed to.
     *
     * The second segment is the name a copy was written under.
     */
    case PutBack = '/stacks/{stack}/copies/{about}';

    /** Asking for help: a support bundle, described before it is written. */
    case Help = '/stacks/{stack}/help';

    /** How full this machine is, and where the room went. */
    case Room = '/stacks/{stack}/room';

    /**
     * Stopping seeding one completed download, with what it costs before anything is agreed to.
     *
     * The second segment is the name the account of the disk gave a download.
     */
    case LetGo = '/stacks/{stack}/room/{about}';

    /**
     * Giving back one category of the room the stack offers as costing nothing, confirmed once before anything is removed.
     *
     * The second segment is the category, as the stack names it.
     */
    case GiveBack = '/stacks/{stack}/give-back/{about}';

    /**
     * Pausing every download client, or letting them fetch again, rehearsed before anything is agreed to.
     *
     * The second segment is which of the two, as this app names it.
     */
    case Downloads = '/stacks/{stack}/downloads/{about}';

    /** Which version of lemonfiber this machine runs, and whether a newer one exists. */
    case Itself = '/stacks/{stack}/itself';

    /**
     * Which versions this machine runs — lemonfiber, the stack, the container
     * engine — and what the running release changed.
     *
     * Under {@see self::Itself} because it is the detail of what that screen
     * says is running, and is reached from there.
     */
    case Versions = '/stacks/{stack}/itself/versions';

    /** The credentials this machine holds to let services in, and what uses each. */
    case Credentials = '/stacks/{stack}/credentials';

    /** The keys a stack has minted for apps, and beside them the phone keys that may prove a mint, each revocable by name. */
    case Keys = '/stacks/{stack}/keys';

    /** Which app the household should watch on, device by device. */
    case Clients = '/stacks/{stack}/clients';

    /** Where the household comes in, and what else they can reach. */
    case FrontDoor = '/stacks/{stack}/front-door';

    /** Asking somebody in: what an invitation would grant, sending it, and handing it over. */
    case Invite = '/stacks/{stack}/invite';

    /**
     * Asking somebody in with their name already typed, opened where handing over a device found no account.
     *
     * The second segment is the name they were asked for by.
     */
    case InviteNamed = '/stacks/{stack}/invite/{about}';

    /** Pairing another phone with this machine: a code it scans, or a line it types. */
    case Pair = '/stacks/{stack}/pair';

    /**
     * Taking one member out of the household, said as what it would cost before it is agreed to.
     *
     * The second segment is the name the member's account is held under.
     */
    case TakeOut = '/stacks/{stack}/household/{about}';

    /**
     * Connecting one member's device: the code that points it at the media server, and whether it has signed in.
     *
     * The second segment is the name the member's account is held under. It is
     * not under {@see self::TakeOut}'s path, whose name takes the rest of it.
     */
    case Device = '/stacks/{stack}/device/{about}';

    /** What is already on this machine that is not lemonfiber's, and what may be done about it. */
    case AlreadyHere = '/stacks/{stack}/already-here';

    /** How good this machine's media should be, and upgrading what is already here. */
    case Quality = '/stacks/{stack}/quality';

    /** Wiring the services to each other, and how each connection turned out. */
    case Wiring = '/stacks/{stack}/wiring';

    /** The plugins that extend this machine, and installing one, rehearsed before it is agreed to. */
    case Plugins = '/stacks/{stack}/plugins';

    /** One plugin's settings and secrets, and changing a setting, rehearsed before it is agreed to. */
    case PluginSettings = '/stacks/{stack}/plugins/{about}';

    /** Taking lemonfiber off this machine, one removal at a time, each read before it is agreed to. */
    case Uninstall = '/stacks/{stack}/uninstall';

    /** What lemonfiber's words mean. */
    case Words = '/stacks/{stack}/words';

    /**
     * What one of lemonfiber's words means, opened where another screen drew it.
     *
     * The second segment is the word.
     */
    case WordAbout = '/stacks/{stack}/words/{about}';

    /** Where one item got to, followed through the services by the name it is known by. */
    case Trace = '/stacks/{stack}/trace/{about}';

    /** What accepting one warning about a choice costs, said before the operator accepts it; the second segment is the check. */
    case Accept = '/stacks/{stack}/accept/{about}';

    /** Running a check the stack leaves unverified because it disturbs something, said before it runs; the second segment is the check. */
    case Run = '/stacks/{stack}/run/{about}';

    /** Running every check, or every check of one family, the ones that disturb included, said before it runs; the second segment is what it covers. */
    case RunChecks = '/stacks/{stack}/run-every/{about}';

    /** Watching one thing arrive, narrated end to end, and the record of what was said. */
    case Walkthrough = '/stacks/{stack}/walkthrough';

    /** Putting the configuration back to lemonfiber's own, previewed file by file before any yes. */
    case Reset = '/stacks/{stack}/reset';

    /** What the router holds a machine under. */
    public const string NAMED = '{stack}';

    /** What it holds the one thing a screen is about under. */
    public const string ABOUT = '{about}';

    /** This screen's path, for one machine; a case that also names what it is about is refused. */
    public function forTheStack(StackId $stack): string
    {
        if ($this->isAboutOneThing()) {
            throw AScreenNeedsMoreThanAStack::toBeReached($this);
        }

        return str_replace(self::NAMED, $stack->stored(), $this->value);
    }

    /** This screen's path, for one thing on one machine, encoded; a case that names only the machine is refused. */
    public function forTheStacks(StackId $stack, WhatAScreenIsAbout $about): string
    {
        if (! $this->isAboutOneThing()) {
            throw AScreenNeedsMoreThanAStack::andThisOneDoesNot($this);
        }

        return str_replace([self::NAMED, self::ABOUT], [$stack->stored(), rawurlencode($about->namedInAPath())], $this->value);
    }

    /** The name the router gives the one thing a screen is about, which is its placeholder without the braces. */
    public static function aboutIsCalled(): string
    {
        return trim(self::ABOUT, '{}');
    }

    /** Whether the pattern names one thing on the machine as well as the machine. */
    public function isAboutOneThing(): bool
    {
        return str_contains($this->value, self::ABOUT);
    }
}
