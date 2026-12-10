<?php

declare(strict_types=1);

use Modules\Design\Api\ThemeToken;
use Modules\Design\View\Tone;
use Modules\Kernel\Api\HowItStands;
use Modules\Kernel\Api\Severity;

it('gives every tone a glyph of its own on both platforms', function (): void {
    $android = array_map(static fn(Tone $tone): string => $tone->glyph(), Tone::cases());
    $ios = array_map(static fn(Tone $tone): string => $tone->iosGlyph(), Tone::cases());

    expect($android)->toBe(['check_circle', 'warning', 'error', 'help', 'schedule', 'radio_button_unchecked'])
        ->and($ios)->toBe([
            'checkmark.circle.fill',
            'exclamationmark.triangle.fill',
            'exclamationmark.octagon.fill',
            'questionmark.circle.fill',
            'clock.fill',
            'circle',
        ]);
});

it('paints each tone\'s glyph in its severity, and the rest in the text roles', function (): void {
    expect(array_map(static fn(Tone $tone): ThemeToken => $tone->colour(), Tone::cases()))->toBe([
        ThemeToken::Ok,
        ThemeToken::Warn,
        ThemeToken::Alarm,
        ThemeToken::Muted,
        ThemeToken::Activity,
        ThemeToken::Faint,
    ]);
});

it('raises a notice on a tint only where something wants looking at or is broken', function (): void {
    expect(array_map(static fn(Tone $tone): ThemeToken => $tone->ground(), Tone::cases()))->toBe([
        ThemeToken::Raised,
        ThemeToken::WarnTint,
        ThemeToken::AlarmTint,
        ThemeToken::Raised,
        ThemeToken::Raised,
        ThemeToken::Raised,
    ]);
});

it('draws a finding the operator must be shown now as broken, and the rest as wanting a look', function (Severity $severity, Tone $tone): void {
    expect(Tone::ofASeverity($severity))->toBe($tone);
})->with([
    'critical' => [Severity::Critical, Tone::Trouble],
    'error' => [Severity::Error, Tone::Trouble],
    'warning' => [Severity::Warning, Tone::Attention],
    'advisory' => [Severity::Advisory, Tone::Attention],
]);

it('draws a stopped stack and failures only advisory as wanting a look, a healthy one as fine, and one nobody can tell as unknown', function (HowItStands $standing, Tone $tone): void {
    expect(Tone::ofAStanding($standing))->toBe($tone);
})->with([
    'healthy' => [HowItStands::Healthy, Tone::Fine],
    'stopped' => [HowItStands::Stopped, Tone::Attention],
    'unconfigured' => [HowItStands::Unconfigured, Tone::Attention],
    'advisory' => [HowItStands::Advisory, Tone::Attention],
    'degraded' => [HowItStands::Degraded, Tone::Attention],
    'broken' => [HowItStands::Broken, Tone::Trouble],
    'critical' => [HowItStands::Critical, Tone::Trouble],
    'unknown' => [HowItStands::Unknown, Tone::Unknown],
]);
