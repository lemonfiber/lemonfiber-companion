<?php

declare(strict_types=1);

namespace Modules\Sdk\Api\Fields;

use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\SaysWhereItSits;

/**
 * What the wire calls each field of the `quality` envelope that no other envelope this module reads carries.
 *
 * {@see \Modules\Sdk\Api\WireField} holds the words more than one envelope
 * carries; this holds the rest of this one's.
 */
enum QualityField: string implements NamesAWireField
{
    use SaysWhereItSits;

    /** The resolution and encode a preset aims for. */
    case Resolution = 'resolution';

    /** What playing a preset costs, in plain terms. */
    case Transcoding = 'transcoding';

    /** Whether this machine would have to transcode a preset in software. */
    case NeedsTranscodingHere = 'needs_transcoding_here';

    /** The format chosen for music, where one is set. */
    case Music = 'music';

    /** Whether the quality configuration was edited by hand since the stack wrote it. */
    case Customised = 'customised';

    /** Every resolution preset a choice may be made from. */
    case Presets = 'presets';

    /** Every format music may take. */
    case Formats = 'formats';

    /** Every kind of media a choice may be made for apart from everything at once. */
    case MediaTypes = 'media_types';

    /** Each curator's quality sync. */
    case Sync = 'sync';

    /** The service a quality sync holds to the preset. */
    case Curator = 'curator';

    /** How a curator differs from the preset, line by line. */
    case Differences = 'differences';

    /** The custom formats a sync would create. */
    case FormatsCreated = 'formats_created';

    /** The custom formats a sync would remove. */
    case FormatsRemoved = 'formats_removed';

    /** The quality profiles a sync would create. */
    case ProfilesCreated = 'profiles_created';

    /** The scores a sync would change. */
    case ScoresChanged = 'scores_changed';

    /** The score limits a sync would change. */
    case LimitsChanged = 'limits_changed';

    /** The quality profile a score or limit is in, or that scores a release. */
    case Profile = 'profile';

    /** A release's score explained, where the read was asked with a release. */
    case Explained = 'explained';

    /** What a profile gives a custom format a release matches. */
    case Score = 'score';

    /** A profile's minimum score. */
    case Minimum = 'minimum';

    /** A profile's cutoff score. */
    case Cutoff = 'cutoff';
}
