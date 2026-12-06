<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use function is_array;
use function is_string;

use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Generated\SubtitlesEnvelope;
use Modules\Kernel\Api\AnItemMissingSubtitles;
use Modules\Kernel\Api\SubtitleLanguages;
use Modules\Kernel\Api\TheItemsMissingSubtitles;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhereTheFinderStands;
use Modules\Sdk\Api\Fields\SubtitlesField;
use Modules\Sdk\Internal\ASubtitledItemRead;
use Modules\Sdk\Internal\InTheOrderSent;
use Modules\Sdk\Internal\ItsProofRead;
use Modules\Sdk\Internal\Optional;
use Modules\Sdk\Internal\Required;
use Modules\Sdk\Internal\SubtitleProvidersRead;
use Modules\Sdk\Internal\WhatEachFetchCameTo;
use Modules\Sdk\Internal\Wire;

/**
 * The `subtitles` envelope, as the subtitle finder and what a fetch came to.
 */
final readonly class TheSubtitlesRead
{
    /**
     * The finder as the stack answered it; anything unreadable, an unknown state or kind included, is refused.
     *
     * @param Envelope<mixed> $envelope the `subtitles` envelope, as the client returned it
     */
    public static function in(Envelope $envelope): TheSubtitleFinder
    {
        $data = self::payload(Wire::checked($envelope));

        if (! is_array($data)) {
            throw SubtitlesAreUnreadable::missing(WireField::Data);
        }

        $finder = Optional::text($data, SubtitlesField::Finder, SubtitlesAreUnreadable::missing(SubtitlesField::Finder));

        return TheSubtitleFinder::reported(
            WhereTheFinderStands::tryFrom(Required::text($data, WireField::State, SubtitlesAreUnreadable::missing(WireField::State)))
                ?? throw SubtitlesAreUnreadable::missing(WireField::State),
            $finder,
            self::languages($data, SubtitlesAreUnreadable::missing(SubtitlesField::Languages)),
            SubtitleProvidersRead::in($data),
            self::missing($data),
            ItsProofRead::on($data, SubtitlesAreUnreadable::missing(WireField::Proof)),
        )->fetching(
            WhatEachFetchCameTo::in(Optional::rows($data, SubtitlesField::Fetched, SubtitlesAreUnreadable::missing(SubtitlesField::Fetched))),
            Required::flag($data, WireField::Rehearsed, SubtitlesAreUnreadable::missing(WireField::Rehearsed)),
        );
    }

    /** @param array<mixed> $data */
    private static function missing(array $data): TheItemsMissingSubtitles
    {
        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($data, WireField::Missing, SubtitlesAreUnreadable::missing(WireField::Missing))) as $position => $row) {
            if (! is_array($row)) {
                throw SubtitlesAreUnreadable::entry(WireField::Missing, WireField::Item, $position);
            }

            $refused = SubtitlesAreUnreadable::entry(WireField::Missing, WireField::Item, $position);
            $found[] = AnItemMissingSubtitles::of(
                ASubtitledItemRead::on($row, $refused),
                self::languages($row, SubtitlesAreUnreadable::entry(WireField::Missing, SubtitlesField::Languages, $position)),
            );
        }

        return TheItemsMissingSubtitles::these(...$found);
    }

    /** @param array<mixed> $table */
    private static function languages(array $table, SubtitlesAreUnreadable $refused): SubtitleLanguages
    {
        $languages = [];

        foreach (InTheOrderSent::rows(Required::rows($table, SubtitlesField::Languages, $refused)) as $language) {
            $languages[] = is_string($language) ? $language : throw $refused;
        }

        return SubtitleLanguages::these(...$languages);
    }

    /** @param Envelope<mixed> $envelope */
    private static function payload(Envelope $envelope): mixed
    {
        return SubtitlesEnvelope::in($envelope)->data;
    }
}
