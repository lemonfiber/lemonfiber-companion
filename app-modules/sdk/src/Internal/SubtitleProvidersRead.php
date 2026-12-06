<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function count;
use function is_array;
use function is_string;

use Modules\Kernel\Api\ASubtitleProvider;
use Modules\Kernel\Api\HowAProviderStands;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\TheSubtitleProviders;
use Modules\Sdk\Api\Fields\SubtitlesField;
use Modules\Sdk\Api\SubtitlesAreUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * The `providers` list of a `subtitles` envelope: each provider the finder offers, with where it stands.
 */
final readonly class SubtitleProvidersRead
{
    /**
     * Each provider, in the order sent; a state it has no case for, or anything unreadable, is refused.
     *
     * @param array<mixed> $data
     */
    public static function in(array $data): TheSubtitleProviders
    {
        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($data, SubtitlesField::Providers, SubtitlesAreUnreadable::missing(SubtitlesField::Providers))) as $position => $row) {
            if (! is_array($row)) {
                throw SubtitlesAreUnreadable::entry(SubtitlesField::Providers, WireField::Name, $position);
            }

            $found[] = self::one($row, $position);
        }

        return TheSubtitleProviders::these(...$found);
    }

    /** @param array<mixed> $row */
    private static function one(array $row, int $position): ASubtitleProvider
    {
        $refused = SubtitlesAreUnreadable::entry(SubtitlesField::Providers, WireField::State, $position);
        $name = Required::text($row, WireField::Name, SubtitlesAreUnreadable::entry(SubtitlesField::Providers, WireField::Name, $position));
        $inUse = Required::flag($row, SubtitlesField::InUse, SubtitlesAreUnreadable::entry(SubtitlesField::Providers, SubtitlesField::InUse, $position));
        $paid = Required::flag($row, SubtitlesField::Paid, SubtitlesAreUnreadable::entry(SubtitlesField::Providers, SubtitlesField::Paid, $position));
        $account = Required::flag($row, SubtitlesField::Account, SubtitlesAreUnreadable::entry(SubtitlesField::Providers, SubtitlesField::Account, $position));
        $state = array_key_exists(WireField::State->value, $row) ? $row[WireField::State->value] : throw $refused;

        if (is_string($state)) {
            return ASubtitleProvider::standing($name, $inUse, $paid, $account, self::plainly($state, $refused));
        }

        return self::because($name, $inUse, $paid, $account, is_array($state) && count($state) === 1 ? $state : throw $refused, $refused);
    }

    private static function plainly(string $state, SubtitlesAreUnreadable $refused): HowAProviderStands
    {
        $stands = HowAProviderStands::tryFrom($state);

        return $stands === HowAProviderStands::Working || $stands === HowAProviderStands::Off ? $stands : throw $refused;
    }

    /** @param array<mixed> $state */
    private static function because(string $name, bool $inUse, bool $paid, bool $account, array $state, SubtitlesAreUnreadable $refused): ASubtitleProvider
    {
        if (array_key_exists(SubtitlesField::RateLimited->value, $state) && is_array($state[SubtitlesField::RateLimited->value])) {
            return ASubtitleProvider::rateLimited($name, $inUse, $paid, $account, Instant::atEpochSeconds(Required::number($state[SubtitlesField::RateLimited->value], WireField::Until, $refused)));
        }

        if (array_key_exists(SubtitlesField::Unavailable->value, $state) && is_array($state[SubtitlesField::Unavailable->value])) {
            return ASubtitleProvider::because($name, $inUse, $paid, $account, HowAProviderStands::Unavailable, Required::text($state[SubtitlesField::Unavailable->value], WireField::Why, $refused));
        }

        if (array_key_exists(WireField::Refused->value, $state) && is_array($state[WireField::Refused->value])) {
            return ASubtitleProvider::because($name, $inUse, $paid, $account, HowAProviderStands::Refused, Required::text($state[WireField::Refused->value], WireField::Why, $refused));
        }

        throw $refused;
    }
}
