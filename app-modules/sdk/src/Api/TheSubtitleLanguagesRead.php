<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use function is_array;
use function is_string;

use Lemonfiber\Sdk\Envelope\Envelope;
use Lemonfiber\Sdk\Generated\SubtitleLanguagesEnvelope;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Sdk\Internal\InTheOrderSent;
use Modules\Sdk\Internal\Required;
use Modules\Sdk\Internal\Wire;

/**
 * The `subtitle-languages` envelope, as the household's subtitle languages by name, most wanted first.
 */
final readonly class TheSubtitleLanguagesRead
{
    /**
     * The languages as the stack named them; a list that is missing, or a name that is not text, is refused.
     *
     * @param Envelope<mixed> $envelope the `subtitle-languages` envelope, as the client returned it
     */
    public static function in(Envelope $envelope): TheHousesSubtitleLanguages
    {
        $data = self::payload(Wire::checked($envelope));
        $refused = SubtitleLanguagesAreUnreadable::missing(WireField::Languages);

        if (! is_array($data)) {
            throw SubtitleLanguagesAreUnreadable::missing(WireField::Data);
        }

        $names = [];

        foreach (InTheOrderSent::rows(Required::rows($data, WireField::Languages, $refused)) as $name) {
            $names[] = is_string($name) ? $name : throw $refused;
        }

        return TheHousesSubtitleLanguages::named(...$names);
    }

    /** @param Envelope<mixed> $envelope */
    private static function payload(Envelope $envelope): mixed
    {
        return SubtitleLanguagesEnvelope::in($envelope)->data;
    }
}
