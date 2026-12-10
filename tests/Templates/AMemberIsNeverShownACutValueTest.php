<?php

declare(strict_types=1);

use Tests\Support\Template;

// On a member's screen a value is drawn whole: a time, a channel number, a
// count, a year or where a request stands cut short reads as a different
// value. A name may be cut to fit its tile, and only inside a pressable that
// says the whole name as its label and opens what reads it whole.

/** Where a member's screens and their parts are written. */
const A_MEMBERS_DRAWINGS = 'app-modules/household/resources/views/';

/**
 * Each name a member's screen cuts to fit, by the template drawing it.
 *
 * @var array<string, list<string>>
 */
const NAMES_A_MEMBER_SEES_CUT = [
    'components/channel.blade.php' => ['$channel->name', '$lettered'],
    'components/guide-cell.blade.php' => ['$cell->title'],
    'components/hero.blade.php' => ['$titled'],
    'components/listed-programme.blade.php' => ['$programme->title'],
    'components/poster.blade.php' => ['$titled'],
    'what-is-on-live-tv.blade.php' => ['$row->name'],
];

/**
 * A template whose cut name sits in a tile that may open nothing itself, and what reads it whole instead.
 *
 * @var array<string, string>
 */
const A_NAME_READ_WHOLE_BESIDE_ITS_TILE = [
    'components/hero.blade.php' => 'More, drawn under the tile, opens the title; the tile opening it too would be heard twice.',
    'components/poster.blade.php' => 'A poster opens nothing only at the head of the screen it would open, a title, a found title or an ask, '
        . 'which writes the whole name beside it, and in the operator\'s preview of a member\'s Home, which opens nothing.',
];

/**
 * Every text a template cuts to a number of lines, with what it draws and the pressables open around it.
 *
 * Pressables never nest, so a closing one closes every pressable opened
 * before it, the openers of each branch of an `@if` among them.
 *
 * @return list<array{line: int, says: string, within: list<string>}>
 */
function textsCutShortIn(string $source): array
{
    preg_match_all(
        '/<(\/?)native:([a-z-]+)((?:[^>"\']|"[^"]*"|\'[^\']*\')*?)(\/?)>/i',
        $source,
        $tags,
        PREG_SET_ORDER | PREG_OFFSET_CAPTURE,
    );

    $open = [];
    $cut = [];

    foreach ($tags as $tag) {
        $open = pressablesOpenAfter($open, sprintf('%s%s%s', $tag[1][0], $tag[2][0], $tag[4][0]), $tag[3][0]);

        if ($tag[1][0] === '' && $tag[2][0] === 'text' && isCutShort($tag[3][0])) {
            $cut[] = [...whatACutTextSays($source, $tag[0][0], $tag[0][1]), 'within' => $open];
        }
    }

    return $cut;
}

/**
 * The pressables open once this tag is read, the tag written as its slash, its name and its closing slash.
 *
 * @param list<string> $open
 *
 * @return list<string>
 */
function pressablesOpenAfter(array $open, string $tag, string $attributes): array
{
    return match ($tag) {
        '/pressable' => [],
        'pressable' => [...$open, $attributes],
        default => $open,
    };
}

/** Whether these attributes cut a text to a number of lines. */
function isCutShort(string $attributes): bool
{
    return preg_match('/(?:^|\s):?(?:max-lines|line-clamp|truncate)\s*=|\b(?:truncate|line-clamp-\d+)\b/', $attributes) === 1;
}

/**
 * The line a text opens on and what it draws, read up to its closing tag.
 *
 * @return array{line: int, says: string}
 */
function whatACutTextSays(string $source, string $opening, int $at): array
{
    $after = $at + strlen($opening);
    $ends = strpos($source, '</native:text>', $after);

    return [
        'line' => substr_count($source, "\n", 0, $at) + 1,
        'says' => trim(substr($source, $after, ($ends === false ? $after : $ends) - $after)),
    ];
}

/**
 * Every template drawn for a member, by its path under {@see A_MEMBERS_DRAWINGS}.
 *
 * @return array<string, Template>
 */
function theMembersDrawings(): array
{
    $found = [];

    foreach (Template::all() as $template) {
        if (str_starts_with($template->path, A_MEMBERS_DRAWINGS)) {
            $found[substr($template->path, strlen(A_MEMBERS_DRAWINGS))] = $template;
        }
    }

    ksort($found);

    return $found;
}

it('reads the member\'s templates, and finds each name it lets them cut', function (): void {
    $drawings = theMembersDrawings();
    $missing = array_values(array_diff(array_keys(NAMES_A_MEMBER_SEES_CUT), array_keys($drawings)));

    expect(count($drawings))->toBeGreaterThan(20)
        ->and($missing)->toBe([], 'these templates are gone; take them off NAMES_A_MEMBER_SEES_CUT');
});

it('cuts no value short for a member, and a name only inside a tile that says and opens it whole', function (): void {
    $wrong = [];
    $named = [];

    foreach (theMembersDrawings() as $path => $template) {
        foreach (textsCutShortIn($template->source) as $text) {
            $where = sprintf('%s%s:%d', A_MEMBERS_DRAWINGS, $path, $text['line']);
            $expression = trim((string) preg_replace('/^\{\{\s*(.*?)\s*\}\}$/s', '$1', $text['says']));

            if (! in_array($expression, NAMES_A_MEMBER_SEES_CUT[$path] ?? [], strict: true)) {
                $wrong[] = sprintf('%s cuts %s, which is no name listed for it', $where, $text['says']);

                continue;
            }

            $named[$path][] = $expression;

            if ($text['within'] === []) {
                $wrong[] = sprintf('%s cuts %s outside a pressable, so nothing says it whole', $where, $text['says']);
            }

            foreach ($text['within'] as $tile) {
                if (preg_match('/(?:^|\s):?a11y-label\s*=/', $tile) !== 1) {
                    $wrong[] = sprintf('%s cuts %s in a tile with no label to say it whole', $where, $text['says']);
                }

                if (preg_match('/@(?:press|navigate)\s*=/', $tile) !== 1 && ! array_key_exists($path, A_NAME_READ_WHOLE_BESIDE_ITS_TILE)) {
                    $wrong[] = sprintf('%s cuts %s in a tile that opens nothing', $where, $text['says']);
                }
            }
        }
    }

    $unused = [];

    foreach (NAMES_A_MEMBER_SEES_CUT as $path => $names) {
        foreach (array_diff($names, $named[$path] ?? []) as $name) {
            $unused[] = sprintf('%s%s no longer cuts %s', A_MEMBERS_DRAWINGS, $path, $name);
        }
    }

    expect($wrong)->toBe([], sprintf(
        "A member is shown these cut short:\n  %s\n\n"
        . 'A value — a time, a number, a count, a year, where something stands — is drawn whole, '
        . 'wrapping where it must (G3-R10). A name may be cut only where it is listed in '
        . 'NAMES_A_MEMBER_SEES_CUT, inside a pressable whose a11y-label says it whole and which opens '
        . 'what reads it whole.',
        implode("\n  ", $wrong),
    ))->and($unused)->toBe([], implode("\n", $unused));
});
