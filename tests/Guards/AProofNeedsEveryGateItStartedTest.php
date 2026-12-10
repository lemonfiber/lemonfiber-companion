<?php

declare(strict_types=1);

use Tests\Support\Tree;

/**
 * A tree is recorded as proven only where every gate `scope` started succeeded.
 *
 * A proven tree skips every gate on the next run, so a proof recorded beside a
 * gate that never ran, such as one no runner took up, lets that tree merge
 * with the gate unasked. Over the text of the workflow, as the other guards
 * here are.
 */

/** The PHP gates every proof needs, by job id. */
const THE_PHP_GATES_A_PROOF_NEEDS = ['guards', 'checks', 'tests'];

/** The outputs of `scope` that are not a gate it starts. */
const WHAT_SCOPE_SAYS_BESIDE_ITS_GATES = ['tree', 'proved', 'code'];

/** The job each bridge gate `scope` starts runs in, by the output that starts it. */
const THE_JOB_EACH_BRIDGE_GATE_RUNS_IN = [
    'typecheck' => 'swift',
    'kotlin' => 'kotlin',
    'swift' => 'swift',
    'agreement' => 'agreement',
];

/** One job of the workflow: its id's line and every line indented under it, up to the next job. */
function theProvenTreeWorkflowJob(string $id): string
{
    preg_match(sprintf('/^  %s:\n(?:(?:    .*|)\n)+/m', preg_quote($id, '/')), (string) file_get_contents(Tree::at('.github/workflows/ci.yml')), $found);

    return $found[0] ?? '';
}

/**
 * Every bridge gate `scope` decides, by the output that starts it.
 *
 * @return list<string>
 */
function theBridgeGatesScopeStarts(): array
{
    preg_match('/^    outputs:\n((?:      .+\n)+)/m', theProvenTreeWorkflowJob('scope'), $outputs);
    preg_match_all('/^      ([a-z]+):/m', $outputs[1] ?? '', $named);

    return array_values(array_diff($named[1], WHAT_SCOPE_SAYS_BESIDE_ITS_GATES));
}

it('records a proof only where each PHP gate succeeded', function (string $gate): void {
    expect(theProvenTreeWorkflowJob('proved-tree'))->toContain(sprintf("needs.%s.result == 'success'", $gate));
})->with(THE_PHP_GATES_A_PROOF_NEEDS);

it('records a proof only where each bridge gate scope started succeeded', function (): void {
    $recording = theProvenTreeWorkflowJob('proved-tree');
    $gates = theBridgeGatesScopeStarts();

    expect($gates)->not->toBe([], 'scope names no bridge gate, so this guard read nothing')
        ->and($gates)->toEqualCanonicalizing(array_keys(THE_JOB_EACH_BRIDGE_GATE_RUNS_IN), 'scope starts a bridge gate this guard names no job for');

    foreach (THE_JOB_EACH_BRIDGE_GATE_RUNS_IN as $gate => $job) {
        expect(str_contains($recording, sprintf("(needs.scope.outputs.%s != 'true' || needs.%s.result == 'success')", $gate, $job)))
            ->toBeTrue(sprintf('a proof is recorded where the %s gate scope started did not succeed', $gate));
    }
});
