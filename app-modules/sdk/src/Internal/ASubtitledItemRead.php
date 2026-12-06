<?php

declare(strict_types=1);

namespace Modules\Sdk\Internal;

use function array_key_exists;
use function is_array;

use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Sdk\Api\Fields\SubtitlesField;
use Modules\Sdk\Api\SubtitlesAreUnreadable;
use Modules\Sdk\Api\WireField;

/**
 * The `item` a subtitles entry names: filed as a film or a series, the curator's id for it, and the one episode where it names one.
 */
final readonly class ASubtitledItemRead
{
    /**
     * The item under `item` on one entry; anything unreadable in it, a kind other than a film or a series included, is refused with `$refused`.
     *
     * @param array<mixed> $row
     */
    public static function on(array $row, SubtitlesAreUnreadable $refused): ASubtitledItem
    {
        $item = array_key_exists(WireField::Item->value, $row) && is_array($row[WireField::Item->value]) ? $row[WireField::Item->value] : throw $refused;
        $filedAs = KindOfTitle::tryFrom(Required::text($item, SubtitlesField::Which, $refused));

        if ($filedAs !== KindOfTitle::Film && $filedAs !== KindOfTitle::Series) {
            throw $refused;
        }

        $id = Required::number($item, WireField::Id, $refused);
        if (! array_key_exists(WireField::Episode->value, $item) || $item[WireField::Episode->value] === null) {
            return ASubtitledItem::whole($filedAs, $id);
        }

        $episode = $item[WireField::Episode->value];

        return is_array($episode)
            ? ASubtitledItem::episode($filedAs, $id, Required::number($episode, WireField::Season, $refused), Required::number($episode, WireField::Number, $refused))
            : throw $refused;
    }
}
