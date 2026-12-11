<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use function array_map;

use Modules\Kernel\Api\TheWordsOnAScreen;
use Modules\Stacks\Api\AStacksScreen;
use Native\Mobile\Edge\NativeComponent;

/**
 * A screen whose bar carries the way to the words it draws that the stack's
 * glossary explains.
 *
 * Its template names the words where it draws the bar.
 * `tests/Templates/EveryWordAnOperatorReadsIsExplainedTest.php` reads each
 * screen's lines and refuses words that differ from them.
 *
 * @phpstan-require-extends NativeComponent
 */
trait NamesTheWordsItDraws
{
    /** Where these words, the ones this screen draws, are explained. */
    public function wordsOnThisScreen(AGlossedWord ...$words): string
    {
        return $this->goes()->about(AStacksScreen::WordAbout, TheWordsOnAScreen::named(...array_map(static fn(AGlossedWord $word): string => $word->value, $words)));
    }

    /** Where this screen's stack's screens are. */
    abstract public function goes(): WhereAStackIs;
}
