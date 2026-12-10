<?php

declare(strict_types=1);

use Tests\Support\OurCode;
use Tests\Support\Tree;

// Every file excluded from coverage is one a suite genuinely cannot reach.
//
// `AGENTS.md` says the list is "listed by name in phpunit.xml with its reason,
// and a test asserts that list does not grow silently". This is that test, and
// it was written when the list gained its first entry — which is the only
// moment writing it costs nothing.
//
// The failure it guards against is not a wrong entry. It is a *right-looking*
// one: "hard to cover" and "cannot be covered" are indistinguishable from
// inside a file, and the first is a design problem that an exclusion turns into
// a permanent one. So this refuses anything but a named file, refuses an entry
// with no reason beside it, and refuses one naming a path that is gone — the
// three shapes a list rots into.
//
// **The block is found by the parser and an entry is read as an element**, and
// both of those are the difference between this holding and this reading as
// though it held.
//
// `exclude` is a name a `<testsuite>` may carry as well, and every testsuite in
// this file is declared above `<source>` — so the first block in the document
// is not necessarily the one this rule is about. A search would read an
// unrelated block and report nothing wrong with a list it never opened. And a
// text search for `<source` finds the paragraph above the settings before it
// finds the element, because every comment in this repository quotes the thing
// it explains.
//
// An entry carries attributes — `<directory suffix=".php">` — so matching the
// bare tag walks past the one form that matters, and nothing else here would
// see it either: it is not a `<file>`, so it falls outside the count, outside
// the ratchet, and outside the reason check, which then compares a comment
// total against zero entries. One line, four assertions, all green, and a
// module's whole source tree unmeasured.

/**
 * How many files may be excluded from coverage.
 *
 * Flush with the list, because a ceiling above it is a budget wearing a
 * ratchet's name: at three against one entry, two more files could be excluded
 * — the whole of what this rule is about — without anything going red. The
 * number falls with the list and rises only where somebody argues for it here,
 * which is where a reviewer meets it.
 */
const THE_MOST_THAT_CAN_BE_EXCLUDED = 1;

/** Where this repository is, from a file two directories inside it. */
function theRepositoryRoot(): string
{
    return dirname(__DIR__, 2);
}

/**
 * The `<exclude>` block of the `<source>` element, as the text that wrote it.
 *
 * Located by the parser and handed on as text, because the two halves of this
 * rule need different things: the entries want an element and the reasons want
 * the comments a parser drops. `asXML()` is where those meet — it serialises
 * the element the xpath found, comments and all.
 */
function theExclusions(): string
{
    $configuration = simplexml_load_file(sprintf('%s/phpunit.xml', theRepositoryRoot()));

    expect($configuration)->not->toBeFalse('phpunit.xml could not be parsed, so nothing below was read');

    $found = $configuration === false ? [] : $configuration->xpath('/phpunit/source/exclude');
    $blocks = is_array($found) ? array_values($found) : [];

    expect($blocks)->toHaveCount(1, implode(PHP_EOL, [
        'phpunit.xml does not hold exactly one <exclude> under <source>.',
        '',
        'None means nothing is excluded and every rule below passes having read no list.',
        'More than one means this rule reads whichever came first and says nothing about',
        'the rest.',
    ]));

    return implode('', array_map(
        static fn(SimpleXMLElement $block): string => (string) $block->asXML(),
        $blocks,
    ));
}

/**
 * What one `<exclude>` block names, as elements rather than as text.
 *
 * Every child, whatever it is called, because the rule below is that each one
 * is a `<file>` — and a check that only looked for the tags it expected could
 * not report the tag it did not.
 *
 * @return list<array{tag: string, path: string}>
 */
function exclusionsIn(string $block): array
{
    $element = simplexml_load_string($block);
    $entries = $element === false ? null : $element->children();

    if ($entries === null) {
        return [];
    }

    $found = [];

    foreach ($entries as $tag => $entry) {
        $found[] = ['tag' => $tag, 'path' => trim((string) $entry)];
    }

    return $found;
}

/**
 * The entries that are not one named file.
 *
 * @param list<array{tag: string, path: string}> $entries
 *
 * @return list<string>
 */
function notOneNamedFile(array $entries): array
{
    return array_values(array_map(
        static fn(array $entry): string => sprintf('<%s>%s</%s>', $entry['tag'], $entry['path'], $entry['tag']),
        array_filter($entries, static fn(array $entry): bool => $entry['tag'] !== 'file'),
    ));
}

it('excludes files one at a time, never a directory', function (): void {
    // A directory excludes whatever is put in it later, by whoever puts it
    // there, with no decision and no reason — which is the whole mechanism
    // failing quietly rather than a mistake somebody could notice.
    $wider = notOneNamedFile(exclusionsIn(theExclusions()));

    expect($wider)->toBe([], sprintf(
        "These exclude something other than one named file:\n  %s\n\n"
        . 'A directory excludes whatever lands in it next. Name each file, with why %s',
        implode("\n  ", $wider),
        'it cannot be covered rather than why it was not.',
    ));
});

it('reads an entry as an element, not as the tag somebody happened to type', function (): void {
    // The judgement, handed the violation. There is no file to plant this in:
    // the list lives in the `phpunit.xml` of the run doing the reading, so an
    // entry added to it changes that run rather than a fixture — and what it
    // changes is a coverage report this suite does not produce.
    $withATree = <<<'XML'
        <exclude>
            <file>bootstrap/Composition/NativePHP/TheRunloop.php</file>
            <directory suffix=".php">app-modules/device/src</directory>
        </exclude>
        XML;

    expect(notOneNamedFile(exclusionsIn($withATree)))
        ->toBe(['<directory>app-modules/device/src</directory>']);

    // Counted too, so the ratchet and the reason check are asked about the
    // whole list rather than about the half of it written one way.
    expect(exclusionsIn($withATree))->toHaveCount(2);

    // And the empty answer is one it can give rather than the only one it has.
    expect(exclusionsIn('<exclude></exclude>'))->toBe([]);
    expect(notOneNamedFile(exclusionsIn('<exclude><file>a.php</file></exclude>')))->toBe([]);
});

it('names a reason beside each one', function (): void {
    // An entry with no reason records that somebody excluded it and nothing
    // about whether that is still true — which is what the next reader needs.
    $commented = substr_count(theExclusions(), '<!--');

    expect($commented)->toBeGreaterThanOrEqual(
        count(exclusionsIn(theExclusions())),
        sprintf(
            'Every excluded path needs a comment saying why a suite cannot reach it. %s',
            'Without one, nobody after you can tell a device-only file from a file somebody found awkward.',
        ),
    );
});

it('names only paths that are still here', function (): void {
    // A path that has moved leaves an exclusion excusing nothing, and the file
    // it used to name is now measured — or not — with nobody the wiser.
    foreach (exclusionsIn(theExclusions()) as $entry) {
        expect(file_exists(sprintf('%s/%s', theRepositoryRoot(), $entry['path'])))->toBeTrue(sprintf(
            '%s is excluded from coverage and is not there. Remove the entry, or point it '
            . 'at wherever it went.',
            $entry['path'],
        ));
    }
});

it('stays short, because the list is the exception and not a budget', function (): void {
    // A ratchet in the same spirit as the architecture suite's `planned` count:
    // this may fall and it may not rise without somebody arguing for the rise
    // here, in the number, where a reviewer meets it.
    expect(count(exclusionsIn(theExclusions())))->toBeLessThanOrEqual(
        THE_MOST_THAT_CAN_BE_EXCLUDED,
        sprintf(
            'Raising this is a decision about how much of this application is not measured. %s',
            'Make it deliberately: a file that is hard to cover wants a seam, and a seam is '
            . 'what keeps this list from being the answer to every awkward file.',
        ),
    );
});

/**
 * What one key of `sonar-project.properties` names, split at its commas.
 *
 * Read as text rather than parsed, because a properties file has no parser
 * here and the one line this needs is unambiguous. Absent is an empty list
 * rather than a failure, so the assertion reading it says what is wrong in its
 * own words.
 *
 * @return list<string>
 */
function whatSonarNames(string $key): array
{
    $said = file_get_contents(sprintf('%s/sonar-project.properties', theRepositoryRoot()));

    expect($said)->not->toBeFalse('sonar-project.properties could not be read, so nothing below was read');

    if (! is_string($said) || preg_match(sprintf('/^%s=(.*)$/m', preg_quote($key, '/')), $said, $matched) !== 1) {
        return [];
    }

    return array_values(array_filter(array_map(trim(...), explode(',', $matched[1])), static fn(string $named): bool => $named !== ''));
}

/** Whether a path matches a Sonar wildcard pattern: `**` any number of directories, `*` and `?` within one. */
function matchesTheSonarPattern(string $path, string $pattern): bool
{
    $regex = strtr(preg_quote($pattern, '#'), [
        '\*\*/' => '(?:[^/]+/)*',
        '/\*\*' => '(?:/[^/]+)*',
        '\*' => '[^/]*',
        '\?' => '[^/]',
    ]);

    return preg_match(sprintf('#^%s$#', $regex), $path) === 1;
}

/**
 * Whether a path matches any of these Sonar wildcard patterns.
 *
 * @param list<string> $patterns
 */
function matchesASonarPattern(string $path, array $patterns): bool
{
    return array_any($patterns, fn(string $pattern): bool => matchesTheSonarPattern($path, $pattern));
}

/**
 * Each file the coverage gate and the coverage report disagree about, and which way.
 *
 * A file phpunit measures is one under a `<source>` directory and not named in
 * its `<exclude>`; every other file Sonar reads is one phpunit does not measure,
 * and those, and only those, are what Sonar is to forgive.
 *
 * @param list<string> $read     the PHP files Sonar reads, from the repository root
 * @param list<string> $measured phpunit's `<source>` directories
 * @param list<string> $excluded phpunit's `<exclude>` files
 * @param list<string> $forgiven `sonar.coverage.exclusions`
 *
 * @return list<string>
 */
function whereTheGateAndTheReportDisagree(array $read, array $measured, array $excluded, array $forgiven): array
{
    $under = array_map(static fn(string $directory): string => sprintf('%s/**', $directory), $measured);
    $disagree = [];

    foreach ($read as $file) {
        $isMeasured = matchesASonarPattern($file, $under) && ! in_array($file, $excluded, strict: true);

        if ($isMeasured === matchesASonarPattern($file, $forgiven)) {
            $disagree[] = sprintf($isMeasured ? '%s is measured and forgiven at once' : '%s is not measured and Sonar asks for its coverage', $file);
        }
    }

    return $disagree;
}

/**
 * Every PHP file Sonar reads as source, from the repository root.
 *
 * @return list<string>
 */
function thePhpSonarReads(): array
{
    $skipped = whatSonarNames('sonar.exclusions');
    $read = [];

    foreach (whatSonarNames('sonar.sources') as $tree) {
        foreach (Tree::filesUnder(Tree::at($tree), '.php') as $file) {
            $relative = substr($file, strlen(Tree::root()) + 1);

            if (! matchesASonarPattern($relative, $skipped)) {
                $read[] = $relative;
            }
        }
    }

    sort($read);

    return $read;
}

it('forgives in the gate exactly what the report does not measure', function (): void {
    // SonarCloud reads the report phpunit writes, and treats a file missing
    // from it as code nobody covered. So the files it forgives are derived from
    // phpunit.xml rather than chosen: every file Sonar reads that phpunit does
    // not measure, and none it does.
    $read = thePhpSonarReads();
    $excluded = array_map(static fn(array $entry): string => $entry['path'], exclusionsIn(theExclusions()));

    expect($read)->not->toBe([], 'Sonar reads no PHP file, so nothing below was compared.');

    expect(whereTheGateAndTheReportDisagree($read, OurCode::sourceTrees(), $excluded, whatSonarNames('sonar.coverage.exclusions')))
        ->toBe([], implode(PHP_EOL, [
            'phpunit.xml and sonar.coverage.exclusions disagree.',
            '',
            'A file phpunit does not measure and Sonar asks about is one the quality',
            'gate refuses a pull request over. One phpunit measures and Sonar forgives',
            'is coverage nobody is held to.',
        ]));

    // Each file phpunit excludes is named one at a time in Sonar too, so the
    // reason beside it in phpunit.xml is the reason for both.
    expect(array_values(array_intersect($excluded, whatSonarNames('sonar.coverage.exclusions'))))->toBe($excluded);
});

it('finds a file forgiven while measured, and one asked about while not', function (): void {
    $read = ['app-modules/a/src/Measured.php', 'app-modules/a/database/Unmeasured.php', 'bootstrap/Composition/Device.php', 'lang/en/words.php'];
    $measured = ['app-modules/*/src', 'bootstrap/Composition'];
    $excluded = ['bootstrap/Composition/Device.php'];

    expect(whereTheGateAndTheReportDisagree($read, $measured, $excluded, ['app-modules/*/database/**', 'lang/**', 'bootstrap/Composition/Device.php']))
        ->toBe([])
        ->and(whereTheGateAndTheReportDisagree($read, $measured, $excluded, ['app-modules/**', 'lang/**', 'bootstrap/Composition/Device.php']))
        ->toBe(['app-modules/a/src/Measured.php is measured and forgiven at once'])
        ->and(whereTheGateAndTheReportDisagree($read, $measured, $excluded, ['app-modules/*/database/**']))
        ->toBe([
            'bootstrap/Composition/Device.php is not measured and Sonar asks for its coverage',
            'lang/en/words.php is not measured and Sonar asks for its coverage',
        ]);

    expect(matchesTheSonarPattern('app-modules/health/database/migrations/x.php', 'app-modules/*/database/**'))->toBeTrue()
        ->and(matchesTheSonarPattern('app-modules/health/src/database/x.php', 'app-modules/*/database/**'))->toBeFalse()
        ->and(matchesTheSonarPattern('lang/en/stacks/a.php', '**/stacks/*.php'))->toBeTrue()
        ->and(matchesTheSonarPattern('lang/en/a.php', 'lang/*.php'))->toBeFalse();
});
