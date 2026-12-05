<?php

declare(strict_types=1);

return [
    // Where the services stand against the versions the stack's build pins.
    // Only the first two answer a reading; the other three describe a run
    // that was agreed to.
    'pins' => [
        'current' => 'Up to date',
        'updates-available' => 'An update is waiting',
        'updated' => 'Updated',
        'partial' => 'Part of the update went through',
        'failed' => 'The update did not go through',
    ],
    'ended' => [
        'updated' => 'Updated',
        'not-fetched' => 'The download never arrived',
        'not-started' => 'It would not start on the new version',
        'not-reached' => 'Started, but it has not answered',
    ],
    'undo' => [
        'rollback' => 'Can be undone by going back to the previous version',
        'restore' => 'Can be undone by putting back the snapshot taken first',
    ],
    'about_to_take' => 'About to update the services',
    'would_change' => '{1} One service will stop and start again|[2,*] :count services will stop and start again',
    'changes_nothing' => 'This release changes no service on this machine.',

    // Said before the yes rather than after it, and against the services it is
    // true of. Undoing the update puts the rest back and not these, so an
    // operator reading this is deciding something different from the rest of
    // the evening.
    'cannot_be_put_back' => '{1} One of these cannot be put back|[2,*] :count of these cannot be put back',
    'cannot_be_put_back_after' => 'Undoing the update afterwards will not reverse this.',
    'take_them' => '{1} Update 1 service|[2,*] Update :count services',
    'last_update' => 'The last update',
    'did_not_arrive' => '{1} One service is not where you wanted it|[2,*] :count services are not where you wanted it',
    'unanswered' => 'Some services started and have not answered, so the stack cannot say what they are doing.',
    'undo_carries_data' => 'Undoing this puts the data back as well',
    'nothing_applied' => 'Take an update here and what became of each service is shown here.',
    'still_updating' => 'The update is running.',
    'no_outcome' => 'The stack no longer has an outcome for that update.',
    'no_outcome_action' => 'It may have finished. Ask again to see where the services stand now.',
    'touched_nothing' => 'The update finished without changing any service.',
    'running_on' => 'Running :version',
    'behind' => '{1} 1 service is behind|[2,*] :count services are behind',
    'newer_in' => 'lemonfiber :version has newer versions of them.',
    'running_withdrawn' => 'This version has been withdrawn',
    'what_it_changed' => 'What :version changed',
    'history' => 'Release history',
    'withdrawn' => 'Withdrawn',
    'no_history' => 'The stack listed no releases.',
    // Where a release carries no prose. Said rather than left blank: an empty
    // line reads as a screen that failed to load something, and this is a
    // release the stack has nothing to say about.
    'delivers_unsaid' => 'The stack did not say what this one changes',

    'guards' => [
        'heading' => 'lemonfiber\'s own guards',
        'no_yes' => 'Moving one takes no yes of its own and is not undone.',
        'moved' => ':plugin now runs in place of :service, for good',
        'would_move' => ':plugin would take the place of :service, for good',
        'on_offer' => ':plugin could not take the place of :service, which stays on offer',
    ],
    'moves' => [
        'heading' => 'Moving in place',
        'would_take' => ':plugin will take the place of :service, keeping its data and settings',
        'on_offer' => ':plugin can take the place of :service',
        'an_update_takes_it' => 'Starting the stack does not move it. Taking the update does.',
        'took' => ':plugin now runs in place of :service',
        'did_not_take' => ':plugin did not take the place of :service, which runs as before',
        'why_unsaid' => 'The stack did not say why.',
        'beyond_the_shapes' => 'A move that asks an approval beyond the extra access above stays on offer. Take it at the terminal.',
    ],

    'would_be_noticed' => 'The household will see the difference',
    'would_not_be_noticed' => 'Nobody will notice this one',
];
