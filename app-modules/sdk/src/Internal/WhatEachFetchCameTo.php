<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function is_array;

use Modules\Kernel\Api\AFetch;
use Modules\Kernel\Api\ALanguageFetched;
use Modules\Kernel\Api\HowAFetchWent;
use Modules\Kernel\Api\TheFetches;
use Modules\Kernel\Api\WhatAFetchFound;
use Modules\Sdk\Api\Fields\SubtitlesField;
use Modules\Sdk\Api\SubtitlesAreUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * The `fetched` list of a `subtitles` envelope: what each fetch asked for came to.
 */
final readonly class WhatEachFetchCameTo
{
    /**
     * Each fetch, in the order sent; an entry with an unknown outcome or anything unreadable is refused.
     *
     * @param array<mixed> $rows
     */
    public static function in(array $rows): TheFetches
    {
        $found = [];

        foreach (InTheOrderSent::rows($rows) as $position => $row) {
            if (! is_array($row)) {
                throw SubtitlesAreUnreadable::entry(SubtitlesField::Fetched, WireField::Item, $position);
            }

            $item = ASubtitledItemRead::on($row, SubtitlesAreUnreadable::entry(SubtitlesField::Fetched, WireField::Item, $position));
            $refused = SubtitlesAreUnreadable::entry(SubtitlesField::Fetched, WireField::Outcome, $position);
            $outcome = array_key_exists(WireField::Outcome->value, $row) && is_array($row[WireField::Outcome->value]) ? $row[WireField::Outcome->value] : throw $refused;

            $found[] = match (HowAFetchWent::tryFrom(Required::text($outcome, WireField::State, $refused))) {
                HowAFetchWent::Fetched => AFetch::fetched($item, self::found($outcome, $refused)),
                HowAFetchWent::Rehearsed => AFetch::rehearsed($item),
                HowAFetchWent::Unanswered => AFetch::unanswered($item, Required::text($outcome, WireField::Why, $refused)),
                null => throw $refused,
            };
        }

        return TheFetches::these(...$found);
    }

    /** @param array<mixed> $outcome */
    private static function found(array $outcome, SubtitlesAreUnreadable $refused): WhatAFetchFound
    {
        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($outcome, WireField::Placed, $refused)) as $placed) {
            $found[] = is_array($placed)
                ? ALanguageFetched::placed(Required::text($placed, SubtitlesField::File, $refused), Required::text($placed, SubtitlesField::Language, $refused), Required::text($placed, SubtitlesField::Provider, $refused))
                : throw $refused;
        }

        foreach (InTheOrderSent::rows(Required::rows($outcome, SubtitlesField::Unfound, $refused)) as $unfound) {
            $found[] = is_array($unfound)
                ? ALanguageFetched::unfound(Required::text($unfound, SubtitlesField::Language, $refused), Required::text($unfound, WireField::Why, $refused))
                : throw $refused;
        }

        return WhatAFetchFound::these(...$found);
    }
}
