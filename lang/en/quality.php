<?php

declare(strict_types=1);

return [

    // What became of the choice. A rehearsal and a held choice each have a
    // sentence of their own, and neither says the choice was recorded.
    'became' => [
        'shown' => 'What is chosen now',
        'recorded' => 'Recorded: this is what is chosen now',
        'rehearsed' => 'A rehearsal: nothing has been recorded',
        'held' => 'Held, not recorded: this machine would have to transcode it in software',
        'reapplied' => 'The preset was put back over the configuration you edited',
        'would-reapply' => 'A rehearsal: putting the preset back would overwrite the configuration you edited, and nothing has been written',
        'synced' => 'Each curator\'s difference from the preset was recorded and applied',
        'would-sync' => 'A rehearsal: each curator\'s difference from the preset is shown, and nothing has been written',
    ],
    'held_unexplained' => 'The stack held it without naming a preset that would transcode here.',
    'confirm' => 'Choose it anyway',

    'customised' => 'The quality configuration was edited by hand. It is left as you set it, and the preset is not in charge of it.',
    'not_put_back' => 'Putting the preset back over your edits is not offered here.',

    'for' => 'For :scope',
    'per_hour' => 'Size: :size',
    'transcodes_here' => 'This machine would have to transcode this in software',
    'no_presets' => 'The stack reports no preset in force.',

    // Music has no resolution, and is said to be chosen by its format.
    'music' => [
        'heading' => 'Music, by format',
        'targets' => 'Aims for :targets',
        'unset' => 'No format is chosen for music.',
    ],

    'choose' => [
        'heading' => 'Choose a preset',
        'kind' => 'For',
        'everything' => 'Everything',
        'preset' => 'Preset',
        'format' => 'Or a format for music',
        'none_offered' => 'The stack offers none',
        'act' => 'Choose',
    ],

    'upgrade' => [
        'heading' => 'Upgrading what\'s here',
        'apart' => 'Offered on its own, and described kind by kind before anything is fetched.',
        'describe' => 'Preview the upgrade',
        'described' => 'What upgrading would come to. Nothing has been fetched.',
        'carried_out' => 'Upgrading: each service was asked to search again',
        'kind' => ':kind, at :preset',
        'takes' => 'Takes :figure :unit to fetch again',
        'takes_unknown' => 'What it takes could not be worked out: :why',
        'nothing' => 'The stack names nothing to upgrade.',
        'agree' => 'Upgrade what\'s here',
    ],

    // What became of asking a service, whether to search again or to take a
    // format for music.
    'asked' => [
        'nothing-asked' => 'Nothing has been asked of its service',
        'started' => 'Its service accepted, and is at it now',
        'not-started' => 'Its service had not finished starting, so nothing was asked of it',
        'failed' => 'Its service refused, or could not be reached',
    ],
];
