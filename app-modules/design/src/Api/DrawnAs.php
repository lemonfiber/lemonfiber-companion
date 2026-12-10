<?php

declare(strict_types=1);

namespace Modules\Design\Api;

/**
 * What a colour role is drawn as, which decides what it is measured against.
 *
 * A role declares what it is drawn as once, on {@see ThemeToken::drawnAs()},
 * and whether it may be set as words is computed from that and the measured
 * contrast, never listed beside it.
 */
enum DrawnAs: string
{
    /** Words, read on every ground a screen or a card is drawn on. */
    case Foreground = 'foreground';

    /** What a screen or a card is drawn on. */
    case Ground = 'ground';

    /** Drawn behind something smaller than a card: a button, a bar, a notice, a hairline. */
    case Fill = 'fill';

    /** A mark beside the words that say a state, and never the words. */
    case Glyph = 'glyph';

    /** Words on one fill alone, the role named `on-` and that fill's name. */
    case OnAFill = 'on-a-fill';
}
