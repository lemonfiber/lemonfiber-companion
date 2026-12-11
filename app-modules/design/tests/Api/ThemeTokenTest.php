<?php

declare(strict_types=1);

namespace Modules\Design\Tests\Api;

use function array_filter;
use function array_values;
use function expect;
use function implode;
use function it;

use Modules\Design\Api\DrawnAs;
use Modules\Design\Api\ThemeToken;
use Modules\Design\Api\WhoseTheme;

use function preg_match;
use function round;
use function sprintf;

/**
 * Every pairing this surface sets text in, as foreground => grounds.
 *
 * A tonal button is text on a line-coloured fill, and a label on an accent
 * fill is on-accent on accent.
 *
 * @return list<array{ThemeToken, ThemeToken}>
 */
function pairingsSetAsText(): array
{
    return [
        [ThemeToken::Text, ThemeToken::Surface],
        [ThemeToken::Text, ThemeToken::Raised],
        [ThemeToken::Muted, ThemeToken::Surface],
        [ThemeToken::Muted, ThemeToken::Raised],
        [ThemeToken::Faint, ThemeToken::Surface],
        [ThemeToken::Faint, ThemeToken::Raised],
        [ThemeToken::Text, ThemeToken::Line],
        [ThemeToken::OnAccent, ThemeToken::Accent],
        [ThemeToken::Text, ThemeToken::WarnTint],
        [ThemeToken::Text, ThemeToken::AlarmTint],
        [ThemeToken::Muted, ThemeToken::WarnTint],
        [ThemeToken::Muted, ThemeToken::AlarmTint],
        [ThemeToken::OwnAction, ThemeToken::Surface],
        [ThemeToken::OwnAction, ThemeToken::Raised],
    ];
}

/**
 * Every severity glyph and every ground it is drawn on.
 *
 * @return list<array{ThemeToken, ThemeToken}>
 */
function glyphsOnTheirGrounds(): array
{
    $pairs = [];

    foreach ([ThemeToken::Ok, ThemeToken::Warn, ThemeToken::Alarm, ThemeToken::Activity] as $glyph) {
        foreach ([ThemeToken::Surface, ThemeToken::Raised, ThemeToken::WarnTint, ThemeToken::AlarmTint] as $ground) {
            $pairs[] = [$glyph, $ground];
        }
    }

    $pairs[] = [ThemeToken::OnAlarm, ThemeToken::Alarm];

    return $pairs;
}

it('measures contrast as the brand publishes it', function (): void {
    expect(round(ThemeToken::Text->contrastWith(ThemeToken::Surface, WhoseTheme::Operator), 2))->toBe(16.92)
        ->and(round(ThemeToken::Accent->contrastWith(ThemeToken::Surface, WhoseTheme::Member), 2))->toBe(11.52)
        ->and(round(ThemeToken::Faint->contrastWith(ThemeToken::Raised, WhoseTheme::Operator), 2))->toBe(4.65)
        ->and(ThemeToken::Surface->contrastWith(ThemeToken::Text, WhoseTheme::Operator))
        ->toBe(ThemeToken::Text->contrastWith(ThemeToken::Surface, WhoseTheme::Operator))
        ->and(ThemeToken::Line->contrastWith(ThemeToken::Line, WhoseTheme::Member))->toBe(1.0);
});

it('answers every role with a hex the parser can paint, in both themes', function (WhoseTheme $theme): void {
    $malformed = [];

    foreach (ThemeToken::cases() as $token) {
        $hex = $token->in($theme);

        if (preg_match('/^#[0-9A-F]{6}$/', $hex) !== 1) {
            $malformed[] = sprintf('%s answers %s', $token->value, $hex);
        }
    }

    expect($malformed)->toBe([], implode("\n", $malformed));
})->with(WhoseTheme::cases());

it('sets every text pairing at AA or better, in both themes', function (WhoseTheme $theme): void {
    $short = [];

    foreach (pairingsSetAsText() as [$text, $ground]) {
        $ratio = $text->contrastWith($ground, $theme);

        if ($ratio < ThemeToken::READABLE) {
            $short[] = sprintf('%s on %s: %.2f', $text->value, $ground->value, $ratio);
        }
    }

    expect($short)->toBe([], sprintf(
        "These pairings fall below WCAG AA (4.5:1):\n  %s\n\nEvery text-on-surface pairing "
        . 'this surface uses must meet AA in both themes.',
        implode("\n  ", $short),
    ));
})->with(WhoseTheme::cases());

it('sets as text only the roles that are foregrounds', function (): void {
    expect(ThemeToken::Text->safeAsText())->toBeTrue()
        ->and(ThemeToken::Muted->safeAsText())->toBeTrue()
        ->and(ThemeToken::Faint->safeAsText())->toBeTrue()
        ->and(ThemeToken::OnAccent->safeAsText())->toBeTrue()
        ->and(ThemeToken::OwnAction->safeAsText())->toBeTrue()
        ->and(ThemeToken::Accent->safeAsText())->toBeFalse()
        ->and(ThemeToken::OnAlarm->safeAsText())->toBeFalse()
        ->and(ThemeToken::Surface->safeAsText())->toBeFalse()
        ->and(ThemeToken::Raised->safeAsText())->toBeFalse()
        ->and(ThemeToken::Line->safeAsText())->toBeFalse()
        ->and(ThemeToken::Ok->safeAsText())->toBeFalse()
        ->and(ThemeToken::Warn->safeAsText())->toBeFalse()
        ->and(ThemeToken::Alarm->safeAsText())->toBeFalse()
        ->and(ThemeToken::Activity->safeAsText())->toBeFalse()
        ->and(ThemeToken::WarnTint->safeAsText())->toBeFalse()
        ->and(ThemeToken::AlarmTint->safeAsText())->toBeFalse();
});

it('computes the words from what each role is drawn as and what it measures', function (): void {
    $words = [];

    foreach (ThemeToken::cases() as $role) {
        if ($role->safeAsText()) {
            $words[] = $role;
        }
    }

    expect($words)->toBe([ThemeToken::OnAccent, ThemeToken::Text, ThemeToken::Muted, ThemeToken::Faint, ThemeToken::OwnAction]);
});

it('never sets a fill, a ground or a glyph as words, however well it measures', function (): void {
    expect(ThemeToken::Accent->contrastWith(ThemeToken::Surface, WhoseTheme::Operator))->toBeGreaterThan(ThemeToken::READABLE)
        ->and(ThemeToken::Accent->drawnAs())->toBe(DrawnAs::Fill)
        ->and(ThemeToken::Ok->contrastWith(ThemeToken::Raised, WhoseTheme::Operator))->toBeGreaterThan(ThemeToken::READABLE)
        ->and(ThemeToken::Ok->drawnAs())->toBe(DrawnAs::Glyph)
        ->and(ThemeToken::Surface->contrastWith(ThemeToken::Accent, WhoseTheme::Operator))->toBeGreaterThan(ThemeToken::READABLE)
        ->and(ThemeToken::Surface->drawnAs())->toBe(DrawnAs::Ground);
});

it('reads a foreground on every ground and a role on a fill on that fill alone', function (WhoseTheme $theme): void {
    expect(ThemeToken::OnAccent->drawnAs())->toBe(DrawnAs::OnAFill)
        ->and(ThemeToken::OnAccent->contrastWith(ThemeToken::Surface, $theme))->toBeLessThan(ThemeToken::READABLE)
        ->and(ThemeToken::OnAccent->contrastWith(ThemeToken::Accent, $theme))->toBeGreaterThan(ThemeToken::READABLE)
        ->and(ThemeToken::OnAccent->safeAsText())->toBeTrue();
})->with(WhoseTheme::cases());

it('declares what every role is drawn as, and draws every screen on a ground', function (): void {
    $drawnAs = static fn(DrawnAs $as): array => array_values(array_filter(
        ThemeToken::cases(),
        static fn(ThemeToken $role): bool => $role->drawnAs() === $as,
    ));

    expect($drawnAs(DrawnAs::Ground))->toBe([ThemeToken::Surface, ThemeToken::Raised])
        ->and($drawnAs(DrawnAs::OnAFill))->toBe([ThemeToken::OnAccent])
        ->and(array_filter(DrawnAs::cases(), static fn(DrawnAs $as): bool => $drawnAs($as) === []))->toBe([]);
});

it('draws every severity glyph at 3:1 or better on every ground it sits on, in both themes', function (WhoseTheme $theme): void {
    $short = [];

    foreach (glyphsOnTheirGrounds() as [$glyph, $ground]) {
        $ratio = $glyph->contrastWith($ground, $theme);

        if ($ratio < ThemeToken::VISIBLE) {
            $short[] = sprintf('%s on %s: %.2f', $glyph->value, $ground->value, $ratio);
        }
    }

    expect($short)->toBe([], sprintf(
        "These glyphs fall below the 3:1 a graphic needs:\n  %s",
        implode("\n  ", $short),
    ));
})->with(WhoseTheme::cases());

it('paints how a thing stands in the operator\'s theme from the ink theme\'s severity colours, with fiber as warning and as activity', function (): void {
    expect(ThemeToken::Ok->in(WhoseTheme::Operator))->toBe('#9DB856')
        ->and(ThemeToken::Warn->in(WhoseTheme::Operator))->toBe('#F09A3C')
        ->and(ThemeToken::Alarm->in(WhoseTheme::Operator))->toBe('#E8705C')
        ->and(ThemeToken::Activity->in(WhoseTheme::Operator))->toBe('#F09A3C')
        ->and(ThemeToken::WarnTint->in(WhoseTheme::Operator))->toBe('#35240F')
        ->and(ThemeToken::AlarmTint->in(WhoseTheme::Operator))->toBe('#3A1C16');
});

it('draws no severity colour in the member\'s theme', function (): void {
    $member = WhoseTheme::Member;

    expect(ThemeToken::Ok->in($member))->toBe(ThemeToken::Text->in($member))
        ->and(ThemeToken::Warn->in($member))->toBe(ThemeToken::Text->in($member))
        ->and(ThemeToken::Alarm->in($member))->toBe(ThemeToken::Text->in($member))
        ->and(ThemeToken::Activity->in($member))->toBe(ThemeToken::Text->in($member))
        ->and(ThemeToken::WarnTint->in($member))->toBe(ThemeToken::Raised->in($member))
        ->and(ThemeToken::AlarmTint->in($member))->toBe(ThemeToken::Raised->in($member));
});

it('paints the member on the ink theme\'s canvas and the operator on its ink', function (): void {
    expect(ThemeToken::Surface->in(WhoseTheme::Member))->toBe('#100F0A')
        ->and(ThemeToken::Surface->in(WhoseTheme::Operator))->toBe('#17160F');
});

it('sets the member\'s text in paper and text-muted alone, and only the operator\'s in text-faint', function (): void {
    expect(ThemeToken::Faint->in(WhoseTheme::Member))->toBe(ThemeToken::Muted->in(WhoseTheme::Member))
        ->and(ThemeToken::Faint->in(WhoseTheme::Operator))->toBe('#8D8972');
});

it('tells the two themes apart by the ground, the faintest text, how a thing stands and the operator\'s own actions alone', function (): void {
    $differ = [];

    foreach (ThemeToken::cases() as $role) {
        if ($role->in(WhoseTheme::Member) !== $role->in(WhoseTheme::Operator)) {
            $differ[] = $role;
        }
    }

    expect($differ)->toBe([
        ThemeToken::Surface,
        ThemeToken::Faint,
        ThemeToken::Ok,
        ThemeToken::Warn,
        ThemeToken::Alarm,
        ThemeToken::Activity,
        ThemeToken::WarnTint,
        ThemeToken::AlarmTint,
        ThemeToken::OwnAction,
    ]);
});

it('keeps lemon as the accent with ink on it, in both themes', function (WhoseTheme $theme): void {
    expect(ThemeToken::Accent->in($theme))->toBe('#F0C419')
        ->and(ThemeToken::OnAccent->in($theme))->toBe('#17160F');
})->with(WhoseTheme::cases());

it('resolves no name it was not given', function (): void {
    expect(ThemeToken::tryFrom('background'))->toBeNull()
        ->and(ThemeToken::tryFrom('on-surface'))->toBeNull()
        ->and(ThemeToken::tryFrom('primary'))->toBeNull();
});

it('sets lemon as words only in the operator\'s own actions, and only in the operator\'s theme', function (): void {
    $lemonAsWords = [];

    foreach (WhoseTheme::cases() as $theme) {
        foreach (ThemeToken::cases() as $role) {
            if ($role->safeAsText() && $role->in($theme) === ThemeToken::Accent->in($theme)) {
                $lemonAsWords[] = [$role, $theme];
            }
        }
    }

    expect($lemonAsWords)->toBe([[ThemeToken::OwnAction, WhoseTheme::Operator]])
        ->and(ThemeToken::OwnAction->in(WhoseTheme::Member))->toBe(ThemeToken::Muted->in(WhoseTheme::Member))
        ->and(ThemeToken::Accent->safeAsText())->toBeFalse();
});

it('draws the glyph on an alarm fill in ink, in both themes', function (WhoseTheme $theme): void {
    expect(ThemeToken::OnAlarm->in($theme))->toBe(ThemeToken::OnAccent->in($theme));
})->with(WhoseTheme::cases());
