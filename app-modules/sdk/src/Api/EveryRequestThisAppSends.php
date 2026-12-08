<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use function array_map;

use IteratorAggregate;
use Lemonfiber\Sdk\Contract\Api;
use Lemonfiber\Sdk\Repair;
use Modules\Kernel\Api\Ability;
use Modules\Kernel\Api\ABundleAsked;
use Modules\Kernel\Api\AcceptingAChoice;
use Modules\Kernel\Api\AGuardAskedFor;
use Modules\Kernel\Api\AnAction;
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
use Modules\Kernel\Api\GivingBackTheRoom;
use Modules\Kernel\Api\HandingOver;
use Modules\Kernel\Api\MovingInBy;
use Modules\Kernel\Api\ReplacingACertificate;
use Modules\Kernel\Api\RevokingAGrant;
use Modules\Kernel\Api\RunningItNow;
use Modules\Kernel\Api\SearchingTheIndexers;
use Modules\Kernel\Api\SwitchingTheForms;
use Modules\Kernel\Api\TakingAnUpdate;
use Modules\Kernel\Api\TakingItOff;
use Modules\Kernel\Api\TakingThemOut;
use Modules\Kernel\Api\WatchingOnAnotherDevice;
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
use Modules\Sdk\Internal\OneTitle;
use Traversable;

/**
 * Every request this app sends a stack, by the path the stack serves it at.
 *
 * The registry each request is declared in, keyed the way a stack declares
 * what it serves: a stack's declaration is a map of these same paths, so this
 * is the list a gated request is asked about. A request an adapter sends that
 * is missing here, and a line here no adapter sends, are each refused by a
 * rule, which is what keeps this list the app rather than a description of it.
 *
 * **What is not here.** The declaration itself, the event stream, and what
 * became of work: none of them is a request the stack offers, and none is
 * asked about before it is sent.
 *
 * @implements IteratorAggregate<int, Ability>
 */
final readonly class EveryRequestThisAppSends implements IteratorAggregate
{
    /** @param list<Ability> $paths */
    private function __construct(private array $paths) {}

    /** Every path, the readings first and then the actions. */
    public static function listed(): self
    {
        return new self(array_map(
            Ability::of(...),
            [...self::readings(), ...self::actions()],
        ));
    }

    /** @return Traversable<int, Ability> */
    public function getIterator(): Traversable
    {
        yield from $this->paths;
    }

    /**
     * Every reading a screen opens on.
     *
     * @return list<string>
     */
    private static function readings(): array
    {
        return [
            Api::ALERTS_ENDPOINT, Api::ASKABLE_ENDPOINT, Api::AUTOMATIONS_ENDPOINT, Api::ASKABLE_KINDS_ENDPOINT, Api::ASKABLE_POSTER_ENDPOINT, Api::BACKDROP_ENDPOINT, Api::BACKUPS_ENDPOINT, Api::BANDWIDTH_ENDPOINT, Api::BOOT_ENDPOINT, Api::CATALOGUE_ENDPOINT, Api::CHANNELS_ENDPOINT,
            Api::CHECKS_ENDPOINT, Api::CLIENTS_ENDPOINT, Api::CONFIG_ENDPOINT, Api::COPYING_ENDPOINT, Api::CREDENTIALS_ENDPOINT,
            Api::EXPLAIN_ENDPOINT, Api::FORMS_ENDPOINT, Api::FRONT_DOOR_ENDPOINT, Api::GUIDE_ENDPOINT, Api::HELD_ENDPOINT,
            Api::HISTORY_ENDPOINT, Api::HOSTING_ENDPOINT, Api::IN_FLIGHT_ENDPOINT, Api::LOGS_ENDPOINT, Api::MIGRATION_ENDPOINT,
            Api::NEWS_ENDPOINT, Api::NOTIFY_ENDPOINT, Api::NOTIFY_MINE_ENDPOINT, Api::OUTBOUND_ENDPOINT, Api::PLAYING_ENDPOINT, Api::PLUGINS_ENDPOINT, Api::PLUGIN_CATALOGUE_ENDPOINT, Api::POSTER_ENDPOINT, Api::PROVENANCE_ENDPOINT, Api::QUALITY_ENDPOINT, Api::QUEUE_ENDPOINT,
            Api::REQUESTS_ENDPOINT, Api::REQUEST_POSTER_ENDPOINT, Api::SERVED_ENDPOINT, Api::SETTINGS_ENDPOINT, Api::SETTLED_ENDPOINT, Api::SPACE_ENDPOINT, Api::STACK_ENDPOINT, Api::STATUS_ENDPOINT, Api::STORED_ENDPOINT,
            Api::STUCK_ENDPOINT, Api::SUBTITLES_ENDPOINT, Api::SUBTITLE_LANGUAGES_ENDPOINT, Api::TRACE_ENDPOINT, Api::UNINSTALL_ENDPOINT, Api::UPDATE_ENDPOINT,
            Api::VERSION_ENDPOINT, Api::WATCHER_ENDPOINT, Api::WATCHING_ENDPOINT, Api::WIRING_ENDPOINT, OneTitle::asDeclared(),
        ];
    }

    /**
     * Every action's path: the repair the SDK spells, each single action the
     * kernel names, and every case of each closed set of them.
     *
     * @return list<string>
     */
    private static function actions(): array
    {
        $cases = [
            ...AcceptingAChoice::cases(), ...ChoosingHowToBeTold::cases(), ...CheckingWhatDisturbs::cases(), ...RevokingAGrant::cases(), ...ReplacingACertificate::cases(), ...GivingBackTheRoom::cases(), ...SearchingTheIndexers::cases(), ...AskingForIt::cases(), ...AskingThemIn::cases(), ...ChangingASetting::cases(), ...ChangingTheLine::cases(), ...ChoosingWhatIsAllowed::cases(), ...ConnectingADevice::cases(), ...ExtendingIt::cases(), ...ForgettingWhatIsKept::cases(), ...HandingOver::cases(), ...RunningItNow::cases(), ...FetchingSubtitles::cases(),
            ...MovingInBy::cases(), ...SwitchingTheForms::cases(), ...TakingItOff::cases(), ...TakingThemOut::cases(), ...WhatToChange::cases(), ...WhatToDoAboutPairing::cases(),
            ...WhatToDoAboutQuality::cases(), ...WhatToDoAboutWiring::cases(), ...WhatToDoWithACopy::cases(),
            ...WhatToDoWithADownload::cases(), ...WhatToDoWithTheDownloads::cases(), ...WhatToDoWithARun::cases(), ...WhatToDoWithIt::cases(),
            ...WhatWasDecided::cases(), ...WhatThePlayerAsks::cases(), ...WatchingOnAnotherDevice::cases(),
        ];

        return [
            Repair::offer()->request()->endpoint(),
            Api::action(ABundleAsked::named()),
            Api::action(AGuardAskedFor::named()),
            Api::action(TakingAnUpdate::named()),
            Api::action(WhatToWalk::named()),
            ...array_map(static fn(AnAction $action): string => Api::action($action->asked()), $cases),
        ];
    }
}
