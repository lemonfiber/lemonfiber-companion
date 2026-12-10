<?php

declare(strict_types=1);

use Lemonfiber\Sdk\Generated\HouseholdWords;
use Modules\Operator\Internal\AGlossedWord;
use Modules\Operator\Internal\NamesTheWordsItDraws;
use Modules\Operator\Internal\Screens\WhatExtendsThisStack;
use Tests\Support\Catalogue;
use Tests\Support\Template;
use Tests\Support\Tree;

// A word an operator reads is explained on the screen that draws it.
//
// The words are the contract's list of terms a member is never shown, which is
// the list of what needs explaining. A screen's lines are the catalogue
// entries its template and the parts it stands in name, and the ones its own
// class names. A screen drawing one of those words, other than a word declared
// ordinary below, names them in its bar, which then carries the way to the
// stack's explanation of each.

/**
 * The words in that list an operator reads without an explanation, and why each needs none.
 *
 * @var array<string, string>
 */
const WORDS_EVERY_OPERATOR_KNOWS = [
    'stack' => 'The machine lemonfiber runs, named in every command and on every screen; the first screen an operator sees is a stack, and the words screen explains it to whoever opens it.',
    'service' => 'One program the stack runs, in the sense every operating system and router uses; each is listed by name with what it is for.',
    'services' => 'The plural of service.',
    'server' => 'A machine that answers others, in the sense of every household router and the media server named beside it.',
    'error' => 'An error is what any app calls something that went wrong, and the screen says what it was beside it.',
    'storage' => 'Where things are kept, as the phone\'s own settings say it.',
    'disk' => 'The drive the stack keeps things on, as the phone and every computer say it.',
    'logs' => 'What a program wrote down as it ran, which every operating system shows under the same word.',
    'byte' => 'A unit beside a figure, read as one.',
    'bytes' => 'The plural of byte.',
    'downloaded' => 'Fetched, as every browser says it.',
    'downloading' => 'Being fetched, as every browser says it.',
    'queue' => 'A line of things waiting their turn, in its everyday sense.',
    'id' => 'An identifier shown beside the thing it identifies.',
    'api' => 'Declared ordinary for an operator in EveryAcronymAnOperatorReadsTest, for the reason given there.',
];

/**
 * The words a screen's template names in its bar, or none.
 *
 * @return list<string>
 */
function wordsAScreenNames(Template $template): array
{
    if (preg_match('/<x-(?:wayfinding::stack|operator::screen)-opens\b[^\n]*:words="\$this->wordsOnThisScreen\(([^)]*)\)"/', $template->source, $call) !== 1) {
        return [];
    }

    preg_match_all('/AGlossedWord::(\w+)/', $call[1], $cases);

    $saidAs = [];

    foreach (AGlossedWord::cases() as $word) {
        $saidAs[$word->name] = $word->value;
    }

    return array_map(static fn(string $case): string => array_key_exists($case, $saidAs) ? $saidAs[$case] : $case, $cases[1]);
}

/** Where the operator's screens are written. */
const WHERE_AN_OPERATOR_SCREEN_IS_WRITTEN = 'app-modules/operator/src/Internal/Screens';

/**
 * Every operator screen, by its class, with the template it renders.
 *
 * @return array<class-string, Template>
 */
function everyOperatorScreenWithItsTemplate(): array
{
    $templates = [];

    foreach (Template::all() as $template) {
        $templates[$template->path] = $template;
    }

    $screens = [];

    foreach (Tree::filesUnder(Tree::at(WHERE_AN_OPERATOR_SCREEN_IS_WRITTEN), '.php') as $file) {
        $source = (string) file_get_contents($file);

        if (preg_match("/'operator::([a-z0-9-]+)'/", $source, $rendered) !== 1) {
            continue;
        }

        $path = sprintf('app-modules/operator/resources/views/%s.blade.php', $rendered[1]);
        $class = sprintf('Modules\\Operator\\Internal\\Screens\\%s', basename($file, '.php'));

        if (array_key_exists($path, $templates) && class_exists($class)) {
            $screens[$class] = $templates[$path];
        }
    }

    ksort($screens);

    return $screens;
}

/**
 * The words a screen draws that need explaining, in the contract's order.
 *
 * @param class-string $screen
 *
 * @return list<string>
 */
function wordsAScreenDraws(string $screen, Template $template): array
{
    $catalogue = Catalogue::all('en');
    $source = sprintf('%s%s', $template->composedSource(), (string) file_get_contents((string) new ReflectionClass($screen)->getFileName()));

    preg_match_all("/'([a-z][a-z0-9_-]*(?:\\.[a-z0-9_-]+)+)'/", $source, $named);

    $lines = array_values(array_filter(
        array_map(static fn(string $key): string => $catalogue[$key] ?? '', array_unique($named[1])),
        static fn(string $line): bool => $line !== '',
    ));

    return array_values(array_filter(
        HouseholdWords::TERMS,
        static fn(string $term): bool => ! array_key_exists($term, WORDS_EVERY_OPERATOR_KNOWS)
            && array_any($lines, static fn(string $line): bool => preg_match(sprintf('/\b%s\b/iu', preg_quote($term, '/')), $line) === 1),
    ));
}

it('reads the operator\'s screens and the words they draw', function (): void {
    $screens = everyOperatorScreenWithItsTemplate();

    expect(count($screens))->toBeGreaterThan(60)
        ->and(wordsAScreenDraws(WhatExtendsThisStack::class, $screens[WhatExtendsThisStack::class]))->toContain('plugin')
        ->and(wordsAScreenNames($screens[WhatExtendsThisStack::class]))->toContain('plugin');
});

it('names in its bar the words each operator screen draws, as the screen draws them', function (): void {
    $drawn = [];
    $named = [];

    foreach (everyOperatorScreenWithItsTemplate() as $screen => $template) {
        $drawn[$screen] = wordsAScreenDraws($screen, $template);
        $named[$screen] = wordsAScreenNames($template);
    }

    $drawn = array_filter($drawn);

    expect(array_filter($named))->toBe($drawn, sprintf(
        "The screens do not name in their bar the words they draw. As drawn now:\n%s\n\n"
        . 'A word an operator reads is explained where it appears (G2-R1). Name the words in the bar, '
        . 'or declare one ordinary in WORDS_EVERY_OPERATOR_KNOWS with the reason it needs no explanation.',
        implode("\n", array_map(
            static fn(string $screen, array $words): string => sprintf('  %s: %s', $screen, implode(', ', $words)),
            array_keys($drawn),
            $drawn,
        )),
    ));
});

it('names its words through the way every screen names them', function (): void {
    $without = [];

    foreach (everyOperatorScreenWithItsTemplate() as $screen => $template) {
        if (wordsAScreenNames($template) !== [] && ! in_array(NamesTheWordsItDraws::class, new ReflectionClass($screen)->getTraitNames(), strict: true)) {
            $without[] = $screen;
        }
    }

    expect($without)->toBe([]);
});

it('names as a word the glossary explains only a word some screen draws', function (): void {
    $named = [];

    foreach (everyOperatorScreenWithItsTemplate() as $template) {
        $named = [...$named, ...wordsAScreenNames($template)];
    }

    expect(array_values(array_diff(array_column(AGlossedWord::cases(), 'value'), $named)))->toBe([]);
});

it('declares ordinary only words the contract lists', function (): void {
    expect(array_values(array_diff(array_keys(WORDS_EVERY_OPERATOR_KNOWS), HouseholdWords::TERMS)))->toBe([]);
});
