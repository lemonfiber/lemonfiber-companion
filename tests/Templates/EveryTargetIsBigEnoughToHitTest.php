<?php

declare(strict_types=1);

use Modules\Design\Api\TheSmallestTarget;
use Modules\Household\Internal\Presenters\HowTheGuideReads;
use Modules\Household\Internal\ViewModels\WhatACellSays;
use Modules\Kernel\Api\AChannelsGuide;
use Modules\Kernel\Api\AnAiring;
use Modules\Kernel\Api\ChannelId;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\TheGuide;
use Modules\Kernel\Api\WhenItSays;
use Modules\Kernel\Api\Zone;
use Native\Mobile\Edge\TailwindParser;
use Tests\Support\Template;
use Tests\Support\WhatMarkupDraws;

// A target is bigger than the words on it.
//
// The platform paints one button style, so a screen with a second thing to
// offer draws it as text that is tapped. What that costs is a target the size
// of the words: a line of note text with eight points of padding is about
// thirty, against the 44 iOS asks for and the 48 Android does — and these are
// the controls somebody reaches for one-handed when something has gone wrong.
//
// A button is the platform's own and carries its own height; a `pressable` is
// a container this repository draws, so its target is whatever the class list
// says. That is the one this rule reads, through the edge's own parser.
//
// **It asks for a minimum rather than a height.** A row holding two lines is
// already past 48 and setting a fixed height would shrink it; `min-h-` says
// *at least this*, which is what a target is.
//
// **A width bound to a value is measured as drawn.** The guide draws each
// programme as wide as it runs, so its template cannot say how wide a cell
// is: a binding this rule knows is drawn below from every cell a crowded
// guide gives, and any other binding is refused.

/** The larger of the two platforms' minimum targets, in points: Android's 48 over iOS's 44. */
const A_FINGER_NEEDS = TheSmallestTarget::POINTS;

/** Each width a template binds to a value, which the test that draws the guide measures as drawn. */
const MEASURED_AS_DRAWN = ['$cell->width'];

/** Every element a finger operates, which is the one this repository draws. */
const OPERATED_BY_A_FINGER = 'pressable';

/**
 * Every tappable element a template draws, as the tag it is written as.
 *
 * Read off the composed source, so a screen that moved its rows into a
 * component is a screen this still reads — six rules in this suite have gone
 * quiet that way.
 *
 * @return list<string>
 */
function everyTargetIn(Template $template): array
{
    preg_match_all(
        sprintf('/<native:%s\b.*?>/s', OPERATED_BY_A_FINGER),
        $template->composedSource(),
        $found,
    );

    return $found[0];
}

/**
 * What the edge draws a target's class list as.
 *
 * @return array<mixed>
 */
function whatTheEdgeDraws(string $tag): array
{
    return preg_match('/\sclass="([^"]*)"/', $tag, $class) === 1 ? TailwindParser::parse($class[1]) : [];
}

/** A measure the edge drew, in points, or nothing where it drew none a finger could use. */
function inPoints(mixed $measure): float
{
    if (is_int($measure) || is_float($measure)) {
        return (float) $measure;
    }

    return 0.0;
}

/** Whether a finger can hit a target the edge draws so. */
function aFingerCanHit(string $tag): bool
{
    if (preg_match('/\s:width="([^"]*)"/', $tag, $bound) === 1 && ! in_array($bound[1], MEASURED_AS_DRAWN, strict: true)) {
        return false;
    }

    $drawn = whatTheEdgeDraws($tag);

    return inPoints($drawn['minHeight'] ?? null) >= A_FINGER_NEEDS
        && inPoints($drawn['width'] ?? A_FINGER_NEEDS) >= A_FINGER_NEEDS;
}

it('every tappable element is drawn at least as tall and as wide as a finger needs', function (): void {
    $small = [];
    $looked = 0;

    foreach (Template::all() as $template) {
        foreach (everyTargetIn($template) as $tag) {
            $looked++;

            if (! aFingerCanHit($tag)) {
                $small[] = sprintf('%s — %s', $template->path, trim(preg_replace('/\s+/', ' ', $tag) ?? ''));
            }
        }
    }

    expect($looked)->toBeGreaterThan(2, 'no tappable element was found, so this rule read nothing');

    expect($small)->toBe([], sprintf(
        "These are tapped and drawn smaller than a finger needs:\n  %s\n\n"
        . 'Give each a `min-h-` of at least 48 the edge can read — `min-h-12` is 48, which clears both '
        . 'platform minima — and no fixed width under it. Enlarge the target around the words rather '
        . "than making the words bigger.\n",
        implode("\n  ", $small),
    ));
});

it('reads a target too short, too narrow or declaring no floor as one a finger cannot hit', function (string $tag): void {
    expect(aFingerCanHit($tag))->toBeFalse();
})->with([
    'no floor' => ['<native:pressable class="w-full py-2">'],
    'a floor too low' => ['<native:pressable class="w-full min-h-10">'],
    'too narrow' => ['<native:pressable class="w-10 min-h-12">'],
    'no class at all' => ['<native:pressable a11y-label="Open">'],
    'a width bound to a value nothing measures' => ['<native:pressable class="min-h-12" :width="$row->width">'],
]);

it('reads a target at a finger\'s size or past it as one a finger can hit', function (string $tag): void {
    expect(aFingerCanHit($tag))->toBeTrue();
})->with([
    'a full-width row' => ['<native:pressable class="w-full min-h-12 py-2">'],
    'a fixed width past it' => ['<native:pressable class="w-12 min-h-12">'],
    'a taller floor' => ['<native:pressable class="w-28 h-16 min-h-16">'],
]);

/** Ten past eight in the evening, UTC: the grid starts at eight. */
const A_CROWDED_EVENING = 1_893_442_200;

/** A programme from so many minutes after eight to so many. */
function onAt(string $title, int $starts, int $ends): AnAiring
{
    return AnAiring::of($title, Instant::atEpochSeconds(A_CROWDED_EVENING + (($starts - 10) * 60)), Instant::atEpochSeconds(A_CROWDED_EVENING + (($ends - 10) * 60)), '');
}

/** One channel of a crowded guide: an edge at the grid's start, then programmes of every length from a minute up with gaps between, its guide ending mid-programme. */
function aCrowdedChannel(int $shortest): AChannelsGuide
{
    $airings = [onAt('began before', -30, $shortest % 5)];
    $at = $shortest % 5;

    foreach (range(0, 15) as $one) {
        $length = (($one * $shortest) % 13) + 1;
        $gap = ($one + $shortest) % 4 === 0 ? ($one % 3) + 1 : 0;
        $airings[] = onAt(sprintf('%d-%d', $shortest, $one), $at + $gap, $at + $gap + $length);
        $at += $gap + $length;
    }

    return AChannelsGuide::of(ChannelId::called(sprintf('c%d', $shortest)), sprintf('Channel %d', $shortest), '', WhenItSays::at(Instant::atEpochSeconds(A_CROWDED_EVENING + (($at - 10 - ($shortest % 3)) * 60))), ...$airings);
}

/**
 * Every cell of a guide as crowded as one gets.
 *
 * @return list<WhatACellSays>
 */
function everyCellOfACrowdedGuide(): array
{
    $cells = [];
    $guide = TheGuide::of(...array_map(aCrowdedChannel(...), range(1, 12)));

    foreach (new HowTheGuideReads(Zone::utc(), Instant::atEpochSeconds(A_CROWDED_EVENING))->these($guide)->rows as $row) {
        $cells = [...$cells, ...$row->cells];
    }

    return $cells;
}

/**
 * Every pressable in a drawn tree, as its layout.
 *
 * @param array<array-key, mixed> $node
 *
 * @return list<array<array-key, mixed>>
 */
function everyPressableDrawnIn(array $node): array
{
    $found = ($node['type'] ?? null) === OPERATED_BY_A_FINGER && is_array($node['layout'] ?? null) ? [$node['layout']] : [];

    foreach (is_array($node['children'] ?? null) ? $node['children'] : [] as $child) {
        if (is_array($child)) {
            $found = [...$found, ...everyPressableDrawnIn($child)];
        }
    }

    return $found;
}

/** @param array<array-key, mixed> $layout */
function drawnBigEnough(array $layout): bool
{
    $width = $layout['width'] ?? 'fill';

    return inPoints($layout['min_height'] ?? null) >= A_FINGER_NEEDS
        && ($width === 'fill' || inPoints($width) >= A_FINGER_NEEDS);
}

it('draws every cell of the guide a finger presses at least as wide and as tall as a finger needs, however crowded the guide', function (): void {
    $small = [];
    $pressed = 0;
    $edges = 0;
    $together = 0;

    foreach (everyCellOfACrowdedGuide() as $cell) {
        if ($cell->isAGap()) {
            continue;
        }

        $drawn = everyPressableDrawnIn(WhatMarkupDraws::drawn('<x-household::guide-cell :cell="$cell" channel="NPO 1" />', ['cell' => $cell]));
        $edges += $cell->isAnEdge && $drawn === [] ? 1 : 0;
        $together += $cell->isSeveral() ? 1 : 0;

        foreach ($cell->together as $programme) {
            $drawn = [...$drawn, ...everyPressableDrawnIn(WhatMarkupDraws::drawn('<x-household::listed-programme :programme="$programme" channel="NPO 1" />', ['programme' => $programme]))];
        }

        foreach ($drawn as $layout) {
            $pressed++;

            if (! drawnBigEnough($layout)) {
                $small[] = sprintf('%s (%s) drawn %s', $cell->title === '' ? $cell->times : $cell->title, $cell->times, json_encode($layout));
            }
        }
    }

    expect($pressed)->toBeGreaterThan(100, 'the crowded guide drew too few targets to measure')
        ->and($edges)->toBeGreaterThan(2, 'the crowded guide drew no edge to leave unpressed')
        ->and($together)->toBeGreaterThan(5, 'the crowded guide drew no programmes together')
        ->and($small)->toBe([], sprintf("These guide targets are drawn smaller than a finger needs:\n  %s\n", implode("\n  ", $small)));
});

it('reads a drawn target too narrow or too short as one a finger cannot hit, and one past both as one it can', function (array $layout, bool $hit): void {
    expect(drawnBigEnough($layout))->toBe($hit);
})->with([
    'too narrow' => [['width' => 40, 'min_height' => 48], false],
    'too short' => [['width' => 120, 'min_height' => 40], false],
    'no floor' => [['width' => 120], false],
    'across its parent' => [['width' => 'fill', 'min_height' => 64], true],
    'a finger exactly' => [['width' => 48, 'min_height' => 48], true],
]);

/** Where the package draws its iOS controls. */
const IOS_CONTROLS_ARE_DRAWN_IN = 'vendor/nativephp/mobile-ui/resources/ios/';

/** Where the package draws its Android controls. */
const ANDROID_CONTROLS_ARE_DRAWN_IN = 'vendor/nativephp/mobile-ui/resources/android/';

/** Where the package draws its iOS bars. */
const IOS_BARS_ARE_DRAWN_IN = 'vendor/nativephp/mobile/resources/xcode/NativePHP/NativeRender/';

/** Where the package draws its Android bars. */
const ANDROID_BARS_ARE_DRAWN_IN = 'vendor/nativephp/mobile/resources/androidstudio/app/src/main/java/com/nativephp/mobile/ui/nativerender/';

/**
 * Every element a template draws that a finger operates, with each renderer that draws it on each platform.
 *
 * @var array<string, array{ios: list<array{string, string}>, android: list<array{string, string}>}>
 */
const EVERY_CONTROL = [
    'button' => ['ios' => [[IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUIButtonRenderer.swift']], 'android' => [[ANDROID_CONTROLS_ARE_DRAWN_IN, 'ButtonRenderer.kt']]],
    'chip' => ['ios' => [[IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUIChipRenderer.swift']], 'android' => [[ANDROID_CONTROLS_ARE_DRAWN_IN, 'ChipRenderer.kt']]],
    'toggle' => ['ios' => [[IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUIToggleRenderer.swift']], 'android' => [[ANDROID_CONTROLS_ARE_DRAWN_IN, 'ToggleRenderer.kt']]],
    'list-item' => ['ios' => [[IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUIListItemRenderer.swift']], 'android' => [[ANDROID_CONTROLS_ARE_DRAWN_IN, 'ListItemRenderer.kt']]],
    'outlined-text-input' => ['ios' => [[IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUIOutlinedTextInputRenderer.swift']], 'android' => [[ANDROID_CONTROLS_ARE_DRAWN_IN, 'OutlinedTextInputRenderer.kt']]],
    'top-bar' => [
        'ios' => [[IOS_BARS_ARE_DRAWN_IN, 'NativeRootStackRenderer.swift'], [IOS_BARS_ARE_DRAWN_IN, 'NativeRootTabsRenderer.swift'], [IOS_CONTROLS_ARE_DRAWN_IN, 'NativeUINavRenderers.swift']],
        'android' => [[ANDROID_BARS_ARE_DRAWN_IN, 'NativeRootStackRenderer.kt'], [ANDROID_BARS_ARE_DRAWN_IN, 'NativeRootTabsRenderer.kt'], [ANDROID_CONTROLS_ARE_DRAWN_IN, 'NavRenderers.kt']],
    ],
    'top-bar-action' => [
        'ios' => [[IOS_BARS_ARE_DRAWN_IN, 'NativeRootStackRenderer.swift'], [IOS_BARS_ARE_DRAWN_IN, 'NativeRootTabsRenderer.swift']],
        'android' => [[ANDROID_BARS_ARE_DRAWN_IN, 'NativeRootStackRenderer.kt']],
    ],
    'bottom-nav-item' => ['ios' => [], 'android' => [[ANDROID_BARS_ARE_DRAWN_IN, 'NativeRootTabsRenderer.kt']]],
    'lemonfiber-reorderable' => ['ios' => [['bridge/resources/ios/', 'ReorderableRenderer.swift']], 'android' => [['bridge/resources/android/', 'ReorderableRenderer.kt']]],
];

/** Each control a platform draws in its own bar, which no renderer here lays out, with what draws it. */
const THE_PLATFORM_DRAWS = [
    'bottom-nav-item' => ['ios' => 'the system tab bar a SwiftUI `TabView` draws'],
];

/** Every element whose target the markup states, which the rule above reads. */
const THE_MARKUP_STATES_ITS_TARGET = [OPERATED_BY_A_FINGER];

/** Every element moved by a gesture across all it holds, a sheet pulled down or a list pulled to refresh, rather than tapped. */
const MOVED_ACROSS_WHAT_IT_HOLDS = ['bottom-sheet', 'refreshable'];

/** Every element a template draws that takes no touch of its own. */
const TAKES_NO_TOUCH = ['activity-indicator', 'bottom-nav', 'column', 'divider', 'icon', 'image', 'list', 'progress-bar', 'rect', 'row', 'scroll-view', 'stack', 'text', 'top-bar-title'];

/**
 * Every element the templates draw, by the name it is written as.
 *
 * @return list<string>
 */
function everyElementTheTemplatesDraw(): array
{
    $drawn = [];

    foreach (Template::all() as $template) {
        preg_match_all('/<native:([a-z][a-z-]*)/', $template->composedSource(), $found);
        $drawn = [...$drawn, ...$found[1]];
    }

    $drawn = array_values(array_unique($drawn));
    sort($drawn);

    return $drawn;
}

/** Whether a renderer's source grows a target to its platform's minimum, in code rather than in a comment. */
function growsItsTarget(string $source): bool
{
    return preg_match('/^(?!\s*(?:\/\/|\*|\/\*))[^\n]*\.nuiMinTapTarget\(\)/m', $source) === 1;
}

it('names every element a template draws as a control, a target the markup states, a gesture across what it holds or nothing a finger operates', function (): void {
    $classes = [array_keys(EVERY_CONTROL), THE_MARKUP_STATES_ITS_TARGET, MOVED_ACROSS_WHAT_IT_HOLDS, TAKES_NO_TOUCH];
    $named = array_merge(...$classes);
    $drawn = everyElementTheTemplatesDraw();

    expect($drawn)->toContain('button', 'pressable', 'text')
        ->and(array_values(array_diff($drawn, $named)))->toBe([], 'a template draws an element this rule does not name: say whether a finger operates it and, if so, which renderers draw it')
        ->and(array_values(array_diff($named, $drawn)))->toBe([], 'this rule names an element no template draws any more: take it out')
        ->and(count($named))->toBe(count(array_unique($named)), 'an element is named twice');
});

it('grows the target of every control in each renderer that draws it, on both platforms', function (): void {
    $small = [];
    $read = 0;

    foreach (EVERY_CONTROL as $control => $platforms) {
        foreach ($platforms as $platform => $renderers) {
            if ($renderers === [] && ! array_key_exists($platform, THE_PLATFORM_DRAWS[$control] ?? [])) {
                $small[] = sprintf('%s on %s: no renderer named', $control, $platform);
            }

            foreach ($renderers as [$where, $file]) {
                $read++;
                $renderer = sprintf('%s%s', $where, $file);
                $source = file_get_contents(base_path($renderer));

                if (! is_string($source) || ! growsItsTarget($source)) {
                    $small[] = sprintf('%s on %s: %s', $control, $platform, $renderer);
                }
            }
        }
    }

    expect($read)->toBeGreaterThan(15, 'the renderers were not read, so this rule read nothing')
        ->and($small)->toBe([], sprintf(
            "These controls are drawn by a renderer that does not grow their target:\n  %s\n\n"
            . 'Apply `.nuiMinTapTarget()` on the node that takes the press, through a patch in `scripts/patch_nativephp/`. '
            . "It enlarges the target around what is drawn rather than making the words bigger.\n",
            implode("\n  ", $small),
        ));
});

it('declares the minimum of each platform once, at the size the platform states', function (string $declaredIn, string $declaration, int $states, string $grows): void {
    $source = (string) file_get_contents(base_path($declaredIn));

    expect(preg_match_all($declaration, $source, $found))->toBe(1)
        ->and((int) $found[1][0])->toBe($states)
        ->and($source)->toContain($grows);
})->with([
    'iOS' => [
        sprintf('%sNativeUITheme.swift', IOS_CONTROLS_ARE_DRAWN_IN),
        '/static let points: CGFloat = (\d+)\b/',
        TheSmallestTarget::ON_IOS,
        'frame(minWidth: NativeUITarget.points, minHeight: NativeUITarget.points)',
    ],
    'Android' => [
        sprintf('%sNodeModifiers.kt', ANDROID_BARS_ARE_DRAWN_IN),
        '/val NUI_MIN_TAP_TARGET: Dp = (\d+)\.dp/',
        TheSmallestTarget::ON_ANDROID,
        'fun Modifier.nuiMinTapTarget(): Modifier = this.sizeIn(minWidth = NUI_MIN_TAP_TARGET, minHeight = NUI_MIN_TAP_TARGET)',
    ],
]);

it('reads a renderer as growing its target only where it applies the growth in code', function (string $source, bool $grows): void {
    expect(growsItsTarget($source))->toBe($grows);
})->with([
    'applied to a view' => ["Toggle(label, isOn: \$isOn)\n    .nuiMinTapTarget()\n", true],
    'applied to a modifier' => ['val rowModifier = modifier.nuiMinTapTarget().nuiA11y(label, hint)', true],
    'only declared' => ["func nuiMinTapTarget() -> some View {\n    frame(minWidth: 44)\n}", false],
    'only said in a comment' => ["// Deliberately NOT `.nuiMinTapTarget()` here.\nText(label)", false],
    'only said in a doc comment' => ["/**\n * Grows it with .nuiMinTapTarget() elsewhere.\n */\nText(label)", false],
    'not applied at all' => ['Button(action: action) { content }', false],
]);
