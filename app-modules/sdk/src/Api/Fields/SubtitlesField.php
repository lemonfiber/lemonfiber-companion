<?php

declare(strict_types=1);

namespace Modules\Sdk\Api\Fields;

use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\SaysWhereItSits;

/**
 * What the wire calls each field of the `subtitles` envelope that no other envelope this module reads carries.
 */
enum SubtitlesField: string implements NamesAWireField
{
    use SaysWhereItSits;

    /** The finder, by the service id it runs under. */
    case Finder = 'finder';

    /** The languages wanted, most wanted first, or the ones an item misses. */
    case Languages = 'languages';

    /** Each provider the finder offers. */
    case Providers = 'providers';

    /** What each fetch asked for came to. */
    case Fetched = 'fetched';

    /** Whether a provider is in use. */
    case InUse = 'in_use';

    /** Whether a provider is paid. */
    case Paid = 'paid';

    /** Whether a provider needs an account. */
    case Account = 'account';

    /** Whether an item is filed as a film or a series. */
    case Which = 'which';

    /** Each language a fetch did not find. */
    case Unfound = 'unfound';

    /** The file a fetch placed. */
    case File = 'file';

    /** One language, as an ISO 639-1 code. */
    case Language = 'language';

    /** The provider a placed subtitle came from. */
    case Provider = 'provider';

    /** A provider that answers again only after a time it gave. */
    case RateLimited = 'rate-limited';

    /** A provider that could not be reached. */
    case Unavailable = 'unavailable';
}
