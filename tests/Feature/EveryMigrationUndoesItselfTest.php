<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\Support\AKeptDatabase;

/**
 * Every table the migrations made, with its columns in order of name, leaving out the migrator's own ledger.
 *
 * @return array<string, list<string>>
 */
function theSchemaAsMigrated(): array
{
    $builder = DB::getSchemaBuilder();
    $schema = [];

    foreach ($builder->getTableListing(schemaQualified: false) as $table) {
        if ($table === 'migrations') {
            continue;
        }

        $columns = $builder->getColumnListing($table);
        sort($columns);
        $schema[$table] = $columns;
    }

    ksort($schema);

    return $schema;
}

/** How many migrations the migrator holds as run. */
function migrationsRun(): int
{
    return DB::table('migrations')->count();
}

/** Undo the migration run last, and answer the exit code the migrator gave. */
function rolledBackOnce(): int
{
    return Artisan::call('migrate:rollback', ['--step' => 1, '--force' => true]);
}

/** Run every migration not yet run, and answer the exit code the migrator gave. */
function migratedAgain(): int
{
    return Artisan::call('migrate', ['--force' => true]);
}

/**
 * What one schema holds that another does not: each table gone, or each column gone from a table still there.
 *
 * @param array<string, list<string>> $before
 * @param array<string, list<string>> $after
 *
 * @return list<string>
 */
function takenAway(array $before, array $after): array
{
    $gone = [];

    foreach ($before as $table => $columns) {
        if (! array_key_exists($table, $after)) {
            $gone[] = $table;

            continue;
        }

        foreach (array_diff($columns, $after[$table]) as $column) {
            $gone[] = sprintf('%s.%s', $table, $column);
        }
    }

    return $gone;
}

it('takes away what each migration made as it is rolled back, and migrating again brings back the same tables and columns', function (): void {
    AKeptDatabase::migrated();
    $migrated = theSchemaAsMigrated();
    $run = migrationsRun();

    expect($run)->toBeGreaterThan(0)
        ->and($migrated)->not->toBe([]);

    for ($left = $run; $left > 0; $left--) {
        $before = theSchemaAsMigrated();

        expect(rolledBackOnce())->toBe(0);

        $after = theSchemaAsMigrated();

        expect(migrationsRun())->toBe($left - 1)
            ->and(takenAway($before, $after))->not->toBe([], sprintf('Rolling back migration %d of %d took nothing away.', $left, $run))
            ->and(takenAway($after, $before))->toBe([], sprintf('Rolling back migration %d of %d made something.', $left, $run));
    }

    expect(theSchemaAsMigrated())->toBe([]);

    expect(migratedAgain())->toBe(0)
        ->and(migrationsRun())->toBe($run)
        ->and(theSchemaAsMigrated())->toBe($migrated);
});
