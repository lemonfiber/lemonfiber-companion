<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function is_array;

use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Generated\QualityEnvelope;
use Modules\Kernel\Api\AFormatScored;
use Modules\Kernel\Api\HowAScoreStands;
use Modules\Kernel\Api\TheFormatsScored;
use Modules\Kernel\Api\TheScoreExplained;
use Modules\Kernel\Api\WhoScoresIt;
use Modules\Sdk\Api\Fields\QualityField;
use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\QualityIsUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * One release's score, read off the `quality` envelope's `explained`.
 */
final readonly class HowAScoreIsExplained
{
    /**
     * The score explained, which a read asked with a release must carry.
     *
     * @param Envelope<mixed> $envelope the `quality` envelope, as the client returned it
     */
    public static function in(Envelope $envelope): TheScoreExplained
    {
        $data = self::payload(Wire::checked($envelope));

        if (! is_array($data) || ! array_key_exists(QualityField::Explained->value, $data) || ! is_array($data[QualityField::Explained->value])) {
            throw QualityIsUnreadable::missing(QualityEnvelope::KIND->value, QualityField::Explained);
        }

        $explained = $data[QualityField::Explained->value];

        return TheScoreExplained::of(
            Required::text($explained, WireField::Release, self::refused(WireField::Release)),
            Required::text($explained, WireField::MediaType, self::refused(WireField::MediaType)),
            self::scorer($explained),
            self::formats($explained),
            Required::number($explained, WireField::Total, self::refused(WireField::Total)),
            HowAScoreStands::tryFrom(Required::text($explained, WireField::Standing, self::refused(WireField::Standing)))
                ?? throw self::refused(WireField::Standing),
            Optional::text($explained, WireField::Why, self::refused(WireField::Why)),
        );
    }

    /** @param Envelope<mixed> $envelope */
    private static function payload(Envelope $envelope): mixed
    {
        return QualityEnvelope::in($envelope)->data;
    }

    /** @param array<mixed> $explained */
    private static function scorer(array $explained): WhoScoresIt
    {
        $curator = Optional::text($explained, QualityField::Curator, self::refused(QualityField::Curator));
        $profile = Optional::text($explained, QualityField::Profile, self::refused(QualityField::Profile));

        if ($curator === '') {
            return $profile === '' ? WhoScoresIt::noCurator() : throw self::refused(QualityField::Curator);
        }

        if ($profile === '') {
            return WhoScoresIt::unprofiled($curator);
        }

        return WhoScoresIt::profiled(
            $curator,
            $profile,
            Required::number($explained, QualityField::Minimum, self::refused(QualityField::Minimum)),
            Required::number($explained, QualityField::Cutoff, self::refused(QualityField::Cutoff)),
        );
    }

    /** @param array<mixed> $explained */
    private static function formats(array $explained): TheFormatsScored
    {
        $found = [];

        foreach (InTheOrderSent::rows(Required::rows($explained, QualityField::Formats, self::refused(QualityField::Formats))) as $row) {
            $row = is_array($row) ? $row : throw self::refused(QualityField::Formats);
            $found[] = AFormatScored::of(
                Required::text($row, WireField::Format, self::refused(WireField::Format)),
                Required::number($row, QualityField::Score, self::refused(QualityField::Score)),
            );
        }

        return TheFormatsScored::these(...$found);
    }

    private static function refused(NamesAWireField $field): QualityIsUnreadable
    {
        return QualityIsUnreadable::under(QualityEnvelope::KIND->value, QualityField::Explained, $field);
    }
}
