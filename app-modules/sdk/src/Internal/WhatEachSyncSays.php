<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function is_array;

use Lemonfiber\Sdk\Generated\QualityEnvelope;
use Modules\Kernel\Api\ACuratorsSync;
use Modules\Kernel\Api\ALimitChange;
use Modules\Kernel\Api\AScoreChange;
use Modules\Kernel\Api\HowTheSyncWent;
use Modules\Kernel\Api\TheLimitChanges;
use Modules\Kernel\Api\TheNamesASyncWrites;
use Modules\Kernel\Api\TheQualitySyncs;
use Modules\Kernel\Api\TheScoreChanges;
use Modules\Kernel\Api\WhatASyncWouldChange;
use Modules\Kernel\Api\WhatTheSyncWrote;
use Modules\Kernel\Api\WhereASyncStands;
use Modules\Kernel\Api\WhichLimit;
use Modules\Sdk\Api\Fields\QualityField;
use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\QualityIsUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * Each curator's quality sync, read off the `quality` envelope's `sync`.
 */
final readonly class WhatEachSyncSays
{
    /**
     * Every curator's sync in the stack's order, or none where the answer carries no `sync`.
     *
     * @param array<mixed> $data
     */
    public static function in(array $data): TheQualitySyncs
    {
        $found = [];

        foreach (InTheOrderSent::rows(Optional::rows($data, QualityField::Sync, self::refused(QualityField::Sync, 0))) as $position => $row) {
            if (! is_array($row)) {
                throw self::refused(QualityField::Curator, $position);
            }

            $found[] = ACuratorsSync::of(
                Required::text($row, QualityField::Curator, self::refused(QualityField::Curator, $position)),
                Required::text($row, WireField::MediaType, self::refused(WireField::MediaType, $position)),
                WhereASyncStands::tryFrom(Required::text($row, WireField::State, self::refused(WireField::State, $position)))
                    ?? throw self::refused(WireField::State, $position),
                self::diff($row, $position),
                TheNamesASyncWrites::these(...self::texts($row, QualityField::Differences, $position)),
                ItsProofRead::on($row, self::refused(WireField::Proof, $position)),
                self::applied($row, $position),
            );
        }

        return TheQualitySyncs::these(...$found);
    }

    /** @param array<mixed> $row */
    private static function diff(array $row, int $position): WhatASyncWouldChange
    {
        if (! array_key_exists(WireField::Diff->value, $row) || ! is_array($row[WireField::Diff->value])) {
            throw self::refused(WireField::Diff, $position);
        }

        $diff = $row[WireField::Diff->value];

        $scores = [];

        foreach (Required::rows($diff, QualityField::ScoresChanged, self::refused(QualityField::ScoresChanged, $position)) as $score) {
            $score = is_array($score) ? $score : throw self::refused(QualityField::ScoresChanged, $position);
            $profile = Required::text($score, QualityField::Profile, self::refused(QualityField::ScoresChanged, $position));
            $format = Required::text($score, WireField::Format, self::refused(QualityField::ScoresChanged, $position));
            $from = Optional::number($score, WireField::From, self::refused(QualityField::ScoresChanged, $position));
            $to = Required::number($score, WireField::To, self::refused(QualityField::ScoresChanged, $position));
            $scores[] = $from === null ? AScoreChange::unscored($profile, $format, $to) : AScoreChange::scored($profile, $format, $from, $to);
        }

        $limits = [];

        foreach (Optional::rows($diff, QualityField::LimitsChanged, self::refused(QualityField::LimitsChanged, $position)) as $limit) {
            $limit = is_array($limit) ? $limit : throw self::refused(QualityField::LimitsChanged, $position);
            $limits[] = ALimitChange::of(
                Required::text($limit, QualityField::Profile, self::refused(QualityField::LimitsChanged, $position)),
                WhichLimit::tryFrom(Required::text($limit, WireField::Limit, self::refused(QualityField::LimitsChanged, $position)))
                    ?? throw self::refused(QualityField::LimitsChanged, $position),
                Required::number($limit, WireField::From, self::refused(QualityField::LimitsChanged, $position)),
                Required::number($limit, WireField::To, self::refused(QualityField::LimitsChanged, $position)),
            );
        }

        return WhatASyncWouldChange::of(
            TheNamesASyncWrites::these(...self::texts($diff, QualityField::FormatsCreated, $position)),
            TheNamesASyncWrites::these(...self::texts($diff, QualityField::FormatsRemoved, $position)),
            TheNamesASyncWrites::these(...self::texts($diff, QualityField::ProfilesCreated, $position)),
            TheScoreChanges::these(...$scores),
            TheLimitChanges::these(...$limits),
        );
    }

    /** @param array<mixed> $row */
    private static function applied(array $row, int $position): WhatTheSyncWrote
    {
        if (! array_key_exists(WireField::Applied->value, $row) || $row[WireField::Applied->value] === null) {
            return WhatTheSyncWrote::nothing();
        }

        $applied = $row[WireField::Applied->value];

        if (! is_array($applied)) {
            throw self::refused(WireField::Applied, $position);
        }

        $went = HowTheSyncWent::tryFrom(Required::text($applied, WireField::Outcome, self::refused(WireField::Applied, $position)));

        return match ($went) {
            HowTheSyncWent::Written, HowTheSyncWent::Rehearsed, HowTheSyncWent::Unchanged => WhatTheSyncWrote::plainly($went),
            HowTheSyncWent::Kept => WhatTheSyncWrote::kept(Required::text($applied, WireField::Path, self::refused(WireField::Applied, $position))),
            HowTheSyncWent::Refused => WhatTheSyncWrote::refused(Required::text($applied, WireField::Why, self::refused(WireField::Applied, $position))),
            null => throw self::refused(WireField::Applied, $position),
        };
    }

    /**
     * @param  array<mixed> $table
     * @return list<string>
     */
    private static function texts(array $table, NamesAWireField $field, int $position): array
    {
        $found = [];

        foreach (Required::rows($table, $field, self::refused($field, $position)) as $word) {
            $found[] = Required::isText($word) ? $word : throw self::refused($field, $position);
        }

        return $found;
    }

    private static function refused(NamesAWireField $field, int $position): QualityIsUnreadable
    {
        return QualityIsUnreadable::entry(QualityEnvelope::KIND->value, QualityField::Sync, $field, $position);
    }
}
