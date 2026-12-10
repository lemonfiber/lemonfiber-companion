<?php

declare(strict_types=1);

use Tests\Support\Catalogue;

// Each concept has one term per audience: the operator's on an operator's
// screen, the household's on a member's. The source locale is checked here;
// every other locale is held to the source's names by
// TheNamesThisProductGivesTest.

/**
 * Every concept with a term of its own, and the words that would be a second term for it.
 *
 * Keyed by audience, then by the term. Each refused word is a pattern matched
 * case-blind at word boundaries, so a phrase refuses exactly that phrase.
 *
 * @var array<string, array<string, list<string>>>
 */
const ONE_TERM_FOR_EACH_CONCEPT = [
    'operator' => [
        'stack' => ['this server', 'your server', 'instance', 'installation', 'deployment'],
        'this phone' => ['this device', 'this handset', 'this mobile'],
        'form' => ['groups?', 'profile combinations?'],
        'plugin' => ['extensions?', 'add-ons?', 'addons?'],
        'problem' => ['findings?', 'issues?'],
        'restart' => ['reboot', 'rebooting', 'rebooted'],
        'film' => ['movies?'],
        'member' => ['users?'],
    ],
    'member' => [
        'request' => ['(?:your|an|the|their) ask'],
        'this phone' => ['this device', 'this handset', 'this mobile'],
        'film' => ['movies?'],
        'series' => ['tv shows?'],
    ],
];

/**
 * The lines that use a refused word for another concept, by key, with the reason.
 *
 * @var array<string, string>
 */
const A_WORD_THAT_NAMES_SOMETHING_ELSE = [
    'plugins.joins_devices_group' => 'The machine\'s own user group that owns a device, which is not a form.',
    'plugins.shape.render' => 'The machine\'s own user group that owns the render devices, which is not a form.',
    'settled.runs_as_from.set' => 'The machine\'s own user and group a service runs as, which are not a member or a form.',
    'stacks.outbound.asks_for.echo' => '"Finding" is the verb here, looking the address up, and not a problem found.',
];

/**
 * Every line of the English catalogue, keyed and sorted by whose screen draws it.
 *
 * @return array{operator: array<string, string>, member: array<string, string>}
 */
function linesByWhoReadsThem(): array
{
    $lines = ['operator' => [], 'member' => []];

    foreach (Catalogue::all('en') as $key => $line) {
        $lines[str_starts_with($key, 'household.') ? 'member' : 'operator'][$key] = $line;
    }

    return $lines;
}

/**
 * Each refused word a line uses, as `word` => the term it stands in for.
 *
 * @return array<string, string>
 */
function secondTermsIn(string $line, string $audience): array
{
    $found = [];

    foreach (ONE_TERM_FOR_EACH_CONCEPT[$audience] as $term => $refused) {
        foreach ($refused as $word) {
            if (preg_match(sprintf('/\b%s\b/iu', $word), $line) === 1) {
                $found[$word] = $term;
            }
        }
    }

    return $found;
}

it('finds lines for both audiences to hold to one term', function (): void {
    $lines = linesByWhoReadsThem();

    expect(count($lines['operator']))->toBeGreaterThan(1000)
        ->and(count($lines['member']))->toBeGreaterThan(100);
});

it('calls each concept by its one term, on every screen of its audience', function (): void {
    $second = [];
    $spared = [];

    foreach (linesByWhoReadsThem() as $audience => $lines) {
        foreach ($lines as $key => $line) {
            $uses = secondTermsIn($line, $audience);

            if (array_key_exists($key, A_WORD_THAT_NAMES_SOMETHING_ELSE)) {
                if ($uses !== []) {
                    $spared[] = $key;
                }

                continue;
            }

            foreach ($uses as $word => $term) {
                $second[] = sprintf('%s (%s) says /%s/ for `%s`: %s', $key, $audience, $word, $term, $line);
            }
        }
    }

    $stale = array_values(array_diff(array_keys(A_WORD_THAT_NAMES_SOMETHING_ELSE), $spared));

    expect($second)->toBe([], sprintf(
        "These call a concept by a second term:\n  %s\n\n"
        . 'One concept uses one term for each audience (G2-R3). Use the term, or, where the word '
        . 'names something else here, list the key with the reason in A_WORD_THAT_NAMES_SOMETHING_ELSE.',
        implode("\n  ", $second),
    ))->and($stale)->toBe([], sprintf(
        "These are let off a refused word they no longer use, or are no line at all:\n  %s\n\n"
        . 'Take them off A_WORD_THAT_NAMES_SOMETHING_ELSE.',
        implode("\n  ", $stale),
    ));
});
