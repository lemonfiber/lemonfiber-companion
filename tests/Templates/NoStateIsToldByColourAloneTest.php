<?php

declare(strict_types=1);

use Tests\Support\Template;

const A_TONES_GLYPH = '{{ $says->glyph() }}';

const GLYPHS_THAT_SAY_NO_STATE = ['chevron_right'];

const COLOUR_CHOSEN_AT_RUNTIME = '/\bcolor="[^"]*\{\{/';

const COLOUR_WRITTEN = '/\b(?:bg|text|border)-theme-[a-z-]+\b|\bcolor="[^"]*"/';

/** Whether the branches of one `@if` differ in colour and in nothing else. */
function differsOnlyInColour(string $block): bool
{
    $split = preg_split('/^[ \t]*@(?:if|unless|elseif|else|endif|endunless)\b.*$/m', $block);
    $branches = array_slice($split === false ? [] : $split, 1, -1);
    $written = array_map(static fn(string $branch): string => (string) preg_replace('/\s+/', ' ', trim($branch)), $branches);
    $uncoloured = array_map(static fn(string $branch): string => (string) preg_replace(COLOUR_WRITTEN, '', $branch), $written);

    return count($written) > 1 && count(array_unique($uncoloured)) === 1 && count(array_unique($written)) > 1;
}

/**
 * The line of every `@if` in a template whose branches differ in colour and in nothing else.
 *
 * @return list<int>
 */
function branchesThatDifferOnlyInColour(Template $template): array
{
    $innermost = '/^[ \t]*@(?:if|unless)\b(?:(?!^[ \t]*@(?:if|unless|endif|endunless)\b).)*?^[ \t]*@end(?:if|unless)\b[^\n]*/ms';
    $source = $template->source;
    $found = [];

    while (preg_match($innermost, $source, $match, PREG_OFFSET_CAPTURE) === 1) {
        [$block, $offset] = $match[0];

        if (differsOnlyInColour($block)) {
            $found[] = substr_count($source, "\n", 0, $offset) + 1;
        }

        $standIn = sprintf('@@%s%s', hash('sha256', (string) preg_replace(COLOUR_WRITTEN, '', $block)), str_repeat("\n", substr_count($block, "\n")));
        $source = substr_replace($source, $standIn, $offset, strlen($block));
    }

    sort($found);

    return $found;
}

$templates = Template::all();

it('finds colours chosen at runtime and branches that differ only in colour to judge', function () use ($templates): void {
    $chosen = 0;
    $branches = 0;

    foreach ($templates as $template) {
        $branches += count(branchesThatDifferOnlyInColour($template));

        foreach ($template->elements() as $element) {
            $chosen += preg_match(COLOUR_CHOSEN_AT_RUNTIME, $element['attributes']) === 1 ? 1 : 0;
        }
    }

    expect($chosen)->toBeGreaterThan(0)
        ->and($branches)->toBeGreaterThan(0);
});

it('paints a colour chosen at runtime only on the glyph of a tone or a glyph that says no state', function () use ($templates): void {
    $offenders = [];

    foreach ($templates as $template) {
        foreach ($template->elements() as $element) {
            if (preg_match(COLOUR_CHOSEN_AT_RUNTIME, $element['attributes']) !== 1) {
                continue;
            }

            preg_match('/\bname="([^"]*)"/', $element['attributes'], $name);
            $glyph = $name[1] ?? '';

            if ($element['tag'] !== 'icon' || ($glyph !== A_TONES_GLYPH && ! in_array($glyph, GLYPHS_THAT_SAY_NO_STATE, strict: true))) {
                $offenders[] = $template->describe($element['tag'], $element['line']);
            }
        }
    }

    expect($offenders)->toBe([], sprintf(
        "These paint a colour chosen at runtime on something other than a tone's glyph:\n  %s\n\n"
        . 'No state may be told by colour alone (G3-R1). A colour that changes with a state belongs on '
        . 'the glyph of the `Tone` that state reads as, which has a shape of its own on both platforms, '
        . 'with the words beside it.',
        implode("\n  ", $offenders),
    ));
});

it('draws the glyph of a tone wherever branches differ only in colour', function () use ($templates): void {
    $offenders = [];

    foreach ($templates as $template) {
        if (str_contains($template->source, A_TONES_GLYPH)) {
            continue;
        }

        foreach (branchesThatDifferOnlyInColour($template) as $line) {
            $offenders[] = sprintf('%s:%d', $template->path, $line);
        }
    }

    expect($offenders)->toBe([], sprintf(
        "These choose a colour by state and draw nothing else that changes with it:\n  %s\n\n"
        . 'No state may be told by colour alone (G3-R1). Draw the state\'s `Tone` glyph beside the '
        . 'colour, or say the state in words.',
        implode("\n  ", $offenders),
    ));
});

it('tells branches that differ only in colour from branches that differ in what they say', function (): void {
    $colourOnly = new Template('colour-only.blade.php', "@if (\$a)\n<native:row class=\"bg-theme-warn-tint\">\n@else\n<native:row class=\"bg-theme-raised\">\n@endif\n");
    $saysMore = new Template('says-more.blade.php', "@if (\$a)\n<native:text class=\"text-theme-alarm\">Broken</native:text>\n@else\n<native:text class=\"text-theme-ok\">Fine</native:text>\n@endif\n");

    $nested = new Template('nested.blade.php', "@if (\$b)\n@if (\$a)\n<native:row class=\"bg-theme-alarm-tint\">\n@else\n<native:row class=\"bg-theme-raised\">\n@endif\n@else\n<native:text>Gone</native:text>\n@endif\n");

    expect(branchesThatDifferOnlyInColour($colourOnly))->toBe([1])
        ->and(branchesThatDifferOnlyInColour($saysMore))->toBe([])
        ->and(branchesThatDifferOnlyInColour($nested))->toBe([2]);
});

it('names the selected tab in words, and every tab to a screen reader', function () use ($templates): void {
    $bars = 0;
    $offenders = [];

    foreach ($templates as $template) {
        foreach ($template->elements() as $element) {
            $bars += $element['tag'] === 'bottom-nav' ? 1 : 0;

            if ($element['tag'] === 'bottom-nav' && ! str_contains($element['attributes'], 'label-visibility="selected"')) {
                $offenders[] = $template->describe($element['tag'], $element['line']);
            }

            if ($element['tag'] === 'bottom-nav-item' && preg_match('/\bbadge-label="[^"]+"/', $element['attributes']) !== 1) {
                $offenders[] = $template->describe($element['tag'], $element['line']);
            }
        }
    }

    expect($bars)->toBeGreaterThan(0)
        ->and($offenders)->toBe([], sprintf(
            "These leave the selected tab told by its tint alone, or a tab without a spoken name:\n  %s\n\n"
            . 'Below iOS 26 the tab bar marks the selected tab by its tint (G3-R1). Each bar shows the '
            . 'selected tab\'s name (`label-visibility="selected"`), and each tab, whose name is then '
            . 'hidden while it is not selected, says it through `badge-label`.',
            implode("\n  ", $offenders),
        ));
});

it('shows the name of the selected tab alone on iOS', function (): void {
    expect((string) file_get_contents(base_path('vendor/nativephp/mobile/resources/xcode/NativePHP/NativeRender/NativeRootTabsRenderer.swift')))
        ->toContain('return tabId == selection ? rawLabel : ""');
});
