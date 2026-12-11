@use('Modules\Operator\Internal\AGlossedWord')
@use('Modules\Stacks\Api\AStacksScreen')
<x-wayfinding::stack-opens :back="$this->hasAWayBack()" :title="$this->stack()->name()->shown()" :stacks="$this->stacksToChooseFrom()" :choosing="$this->choosingAStack" :words="$this->wordsOnThisScreen(AGlossedWord::Plugin, AGlossedWord::Port, AGlossedWord::Transcoding)" />

@if ($this->answer()->went->cameBack())
<x-operator::content>
@if ($this->answer()->waitsForTheStack)
    {{-- What the phone kept, said for what it is: how long ago it was
         read, and above it what stopped the reading asked for now. Asking
         again is the column's own, below. --}}
    @if (! $this->answer()->askedNow->cameBack())
        <x-operator::what-stood-in-the-way
            :settings-would-not-open="$this->theSettingsWouldNotOpen"
            :went="$this->answer()->askedNow"
            ask-again=""
            :goes="$this->goes()"
        />
    @endif
    <x-design::note>{{ __('health.summary.as_of', ['ago' => trans_choice($this->answer()->readAgo->said, $this->answer()->readAgo->count)]) }}</x-design::note>
@endif

@if ($this->asking() !== null)
    @if ($this->movedOn !== null)
        {{-- The last yes was refused because what it was given for moved:
             what the stack said comes first, then the question as it stands
             now, rehearsed afresh. --}}
        <x-design::card>
            <x-operator::refused-in-its-words :refused="$this->movedOn" />
        </x-design::card>
    @endif
    {{-- What this will take away, stated before the yes and not
         after it. A confirmation an operator can tap past without reading
         is the same as no confirmation. --}}
    <x-design::title>{{ __('health.about_to', ['what' => $this->asking()->named()]) }}</x-design::title>
    <x-design::body>{{ __($this->asking()->doing()->saidOnTheScreen()) }}</x-design::body>

    @if ($this->willRun?->command !== null)
        {{-- The exact command the yes will run, from the stack's own
             rehearsal of it, read before agreeing rather than after. Nothing
             is drawn until the stack has said, and a rehearsal that could not
             be read is said as that, apart from a verb with no command: the
             question stands either way. --}}
        <x-design::note>{{ __('stacks.command.will_run') }}</x-design::note>
        <x-design::verbatim>{{ $this->willRun->command }}</x-design::verbatim>
    @elseif ($this->willRun !== null)
        <x-design::note>{{ __('stacks.command.unread') }}</x-design::note>
    @endif

    {{-- How long for, as the stack reported it. Said here because
         this is the moment it is any use: *a second* and *three minutes*
         are different decisions, and the decision is made before the verb
         runs. There is no fallback sentence: a length this app invented
         would be a guess at something the stack knows, wrong in exactly the
         cases somebody most needs it, and wrong silently. Nothing is said
         while the listing drawn is one the phone kept: the length is the
         fresh listing's to state. --}}
    @if ($this->whatItTakesAway() !== null)
        @if ($this->whatItTakesAway()->first !== '')
            <x-design::note>{{ __($this->whatItTakesAway()->first) }}</x-design::note>
        @endif
        <x-design::note>{{ __($this->whatItTakesAway()->said, ['seconds' => $this->whatItTakesAway()->seconds]) }}</x-design::note>
    @endif

    @if ($this->thing()->isAForm)
        {{-- A whole form is every service in it, which is more than the
             operator picked and has to be said as such. --}}
        <x-design::notice>
            <x-design::body>{{ __('health.about_to_form') }}</x-design::body>
        </x-design::notice>
    @else
        @if ($this->aRestartWouldNotHelp())
            {{-- The honest statement for a restart of a service that is
                 already being started over and over: another restart adds a
                 start to a queue of starts. --}}
            <x-design::notice>
                <x-design::strong>{{ __('health.would_not_help') }}</x-design::strong>
            </x-design::notice>
        @endif

        @if (count($this->thing()->service?->leaning ?? []) > 0)
            {{-- What will not work without it. The part an
                 operator cannot work out from the row they tapped. --}}
            <x-operator::heading>{{ __('health.depends_on_it') }}</x-operator::heading>
            @forelse ($this->thing()->service->leaning as $name)
                <x-design::body>{{ $name }}</x-design::body>
                <x-operator::rule />
            @empty
                {{-- Unreachable while the branch above guards it, and
                     written anyway: `F6` wants the empty case to be the
                     same edit as the loop, so that removing the guard
                     cannot silently turn *nothing depends on it* into a
                     blank space. --}}
                <x-design::body>{{ __('health.nothing_leans_on_it') }}</x-design::body>
            @endforelse
        @else
            <x-design::body>{{ __('health.nothing_leans_on_it') }}</x-design::body>
        @endif
    @endif

    {{-- Drawn and not usable while the listing drawn is one the phone kept:
         a verb is agreed to only against a fresh one. --}}
    @if ($this->comingDown !== null)
        <x-operator::what-a-stop-interrupts :coming-down="$this->comingDown" />
    @endif
    @if ($this->comingDown?->offersWaiting())
        <x-design::action :label="__('health.coming.let_them_finish')" tap="agree('for_the_downloads')" :disabled="$this->answer()->waitsForTheStack" />
        <x-design::action :label="__('health.coming.go_ahead_now')" tap="agree('go_ahead_now')" tone="tonal" :disabled="$this->answer()->waitsForTheStack" />
    @else
        <x-design::action :label="__('health.go_ahead')" tap="agree()" :disabled="$this->answer()->waitsForTheStack" />
    @endif
    @if ($this->answer()->waitsForTheStack)
        <x-design::note>{{ __('connection.usable_once_the_stack_answers', ['ago' => trans_choice($this->answer()->readAgo->said, $this->answer()->readAgo->count)]) }}</x-design::note>
    @endif
    <x-operator::quiet-action :label="__('health.never_mind')" tap="neverMind()" />
@elseif ($this->thing()->waits)
    {{-- Not a service of this name, and the forms are read on the next
         frame: nothing is said about it until they are. --}}
@elseif (! $this->thing()->isRun())
    {{-- A route naming something the machine is not running. Real rather
         than defensive: a list tapped a moment before the stack changed,
         or a screen restored after a service was taken out of the form.
         Said plainly, because a frame with nothing on it reads as a screen
         that failed to draw rather than as an answer. --}}
    <x-design::notice tone="unknown">
        <x-design::strong>{{ __('health.nothing_of_that_name', ['name' => $this->thing()->named]) }}</x-design::strong>
    </x-design::notice>
    <x-design::action :label="__('health.back_to_what_runs')" :goes="$this->goes()->to(AStacksScreen::Services)" />
@else
    {{-- Which thing, and for a service how it stands: led by its port in the
         tone its row on the list carries, and the words for how it runs under
         its name. --}}
    @if ($this->thing()->isAForm)
        <x-design::title>{{ $this->thing()->named }}</x-design::title>
    @else
        <native:row class="w-full gap-3 items-center">
            <x-operator::port :tone="$this->thing()->service->tone" />
            <native:column class="flex-1 gap-1">
                <x-design::title>{{ $this->thing()->service->name }}</x-design::title>
                <x-design::note>{{ __($this->thing()->service->runsSaid) }}</x-design::note>
            </native:column>
        </native:row>
    @endif

    @if ($this->whatItCameTo()->stands->wasAsked())
        {{-- What the last verb sent from here came to, from the stack's own
             report of it. The listing below says where things stand; this
             says what the verb did, which the listing cannot. --}}
        <x-design::card>
            <x-operator::heading>{{ __('health.came_to.heading') }}</x-operator::heading>

            @if (! $this->whatItCameTo()->stands->went->cameBack())
                {{-- Asking again is the column's own, at its foot. --}}
                <x-operator::what-stood-in-the-way
                    :settings-would-not-open="$this->theSettingsWouldNotOpen"
                    :went="$this->whatItCameTo()->stands->went"
                    ask-again=""
                    :goes="$this->goes()"
                />
                <x-operator::try-again :went="$this->whatItCameTo()->stands->went" tap="tryAgain()" />
                <x-operator::shapes-unapproved :shapes="$this->shapesUnapproved()" />
            @elseif ($this->whatItCameTo()->stands->isWorking())
                @if ($this->waitsOn !== '')
                    {{-- The stack's own line for what the start is waiting for,
                         in place of this screen's sentence and with no progress
                         figure of its own beside it. --}}
                    <x-design::body>{{ $this->waitsOn }}</x-design::body>
                @else
                    <x-design::body>{{ __('health.came_to.running') }}</x-design::body>
                @endif
            @elseif ($this->whatItCameTo()->stands->hasEnded())
                <x-operator::why-it-ended :stands="$this->whatItCameTo()->stands" />
                {{-- Not a failure: it may well have worked, and the listing is
                     where to look. --}}
                <x-design::body>{{ __('health.came_to.no_outcome') }}</x-design::body>
            @else
                @if ($this->whatItCameTo()->wasRehearsed)
                    {{-- A rehearsal changed nothing, and every sentence below is
                         worded as what would happen. --}}
                    <x-design::strong>{{ __('health.came_to.a_rehearsal') }}</x-design::strong>
                @endif

                <x-design::body>{{ __($this->whatItCameTo()->cameToSaid, ['why' => $this->whatItCameTo()->because]) }}</x-design::body>
                @if ($this->whatItCameTo()->amountsToSaid !== '')
                    {{-- Where the stack did not say what the services amount
                         to, nothing is said in its place: what the verb did
                         stands on its own. --}}
                    <x-design::note>{{ __($this->whatItCameTo()->amountsToSaid) }}</x-design::note>
                @endif

                @if ($this->whatItCameTo()->namesWhatDidNotComeBack)
                    {{-- Every service short of running, by name and with where it
                         stood: a restart that brought back four of five is never
                         a completed start, and the fifth is the one to go to. --}}
                    @forelse ($this->whatItCameTo()->notBack as $service)
                        <x-design::note>{{ __('health.came_to.not_back', ['name' => $service->name, 'runs' => __($service->runsSaid)]) }}</x-design::note>
                    @empty
                        <x-design::note>{{ __('health.came_to.none_named') }}</x-design::note>
                    @endforelse
                @endif

                @forelse ($this->whatItCameTo()->leftOut as $left)
                    {{-- Left out on purpose, with what it needed, so a service
                         filtered by the configuration never reads as one that
                         failed. --}}
                    <x-design::note>{{ __($this->whatItCameTo()->leftOutSaid, ['name' => $left->name, 'needs' => __($left->needsSaid)]) }}</x-design::note>
                @empty
                    {{-- Nothing left out is nothing to say about the verb. --}}
                @endforelse

                @forelse ($this->whatItCameTo()->portsHeld as $held)
                    {{-- The stack goes ahead where a port is shared, and names
                         both sides so a service that cannot bind can be traced
                         to what holds its port. --}}
                    <x-design::note>{{ __('health.came_to.port_held', ['port' => $held->port, 'wanted_by' => $held->wantedBy, 'held_by' => $held->heldBy]) }}</x-design::note>
                @empty
                    {{-- No port it wanted was held, which is the ordinary case. --}}
                @endforelse

                @if ($this->whatItCameTo()->commandSaid !== null)
                    {{-- The exact command, at the foot where it does not lead:
                         what somebody at a terminal checks the run against. A
                         start the stack declined ran nothing, and has none. --}}
                    <x-design::note>{{ __($this->whatItCameTo()->commandSaid) }}</x-design::note>
                    <x-design::verbatim>{{ $this->whatItCameTo()->command }}</x-design::verbatim>
                @endif
            @endif
        </x-design::card>

        <x-operator::edits-kept :edits="$this->whatItCameTo()->editsKept" />

        <x-operator::moves-in-place :moves="$this->whatItCameTo()->movesOnOffer" :after="__('updates.moves.an_update_takes_it')" />

        <x-operator::guards-moved :guards="$this->whatItCameTo()->guards" />

        {{-- Each part a start offers to install: it wrote and started nothing
             for want of a yes, which a start of the form carries back. --}}
        @forelse ($this->whatItCameTo()->installs as $install)
            <x-operator::entry>
                @if ($loop->first)
                    <x-design::heading>{{ __('health.installs.heading') }}</x-design::heading>
                    <x-operator::note>{{ __($this->howTheInstallsAreAgreed()) }}</x-operator::note>
                @endif
                <x-design::body>{{ __('health.installs.would_install', ['plugin' => $install->plugin]) }}</x-design::body>
                @if ($install->why !== '')
                    <x-operator::note>{{ $install->why }}</x-operator::note>
                @endif
            </x-operator::entry>
        @empty
            {{-- It offered to install nothing, which is the ordinary case. --}}
        @endforelse

        @if (count($this->whatItCameTo()->installs) > 0)
            <x-operator::shapes-taken :shapes="$this->shapesOnOffer($this->mayInstallAndStart())" :approvable="$this->mayInstallAndStart()" approving="approveTheShape" />
        @endif

        @if ($this->mayInstallAndStart())
            <x-design::action :label="__('health.installs.install_and_start')" tap="installAndStart()" :disabled="$this->answer()->waitsForTheStack" />
        @endif

        {{-- Each service written without the host's render devices, in the
             stack's words, and why the group owning them was not asked or kept. --}}
        @forelse ($this->whatItCameTo()->withoutRender as $service)
            <x-operator::entry>
                @if ($loop->first)
                    <x-design::heading>{{ __('health.render.heading') }}</x-design::heading>
                    @if ($this->whatItCameTo()->whyNoRender !== '')
                        <x-operator::note>{{ $this->whatItCameTo()->whyNoRender }}</x-operator::note>
                    @endif
                @endif
                <x-design::body>{{ $service }}</x-design::body>
            </x-operator::entry>
        @empty
            {{-- Every service taking `render` has the devices, which is the ordinary case. --}}
        @endforelse
    @endif

    @if ($this->thing()->isAForm)
        {{-- What a form is, said once, because the verbs below reach every
             service in it and that is more than the word suggests. --}}
        <x-design::body>{{ __('health.a_whole_form') }}</x-design::body>

        {{-- What starting it would come to, before the verbs that start it,
             and labelled as a rehearsal: nothing below has started. A service
             left out says what it would need, so a service filtered on
             purpose never reads as one that failed. --}}
        <x-design::card>
            <x-operator::heading>{{ __('health.rehearsal.heading') }}</x-operator::heading>
            <x-design::note>{{ __('health.rehearsal.nothing_started') }}</x-design::note>

            @if ($this->rehearsal() === null)
                {{-- Rehearsed on the next frame. --}}
            @elseif (! $this->rehearsal()->went->cameBack())
                {{-- Asking again is the column's own, at its foot. --}}
                <x-operator::what-stood-in-the-way
                    :settings-would-not-open="$this->theSettingsWouldNotOpen"
                    :went="$this->rehearsal()->went"
                    ask-again=""
                    :goes="$this->goes()"
                />
            @else
                @if ($this->rehearsal()->read->runningUnread)
                    {{-- Said once, above a list that still says what would
                         start, because the stack could not tell which of these
                         are up already. --}}
                    <x-design::note>{{ __('health.rehearsal.running_unread') }}</x-design::note>
                @endif

                @forelse ($this->rehearsal()->read->wouldStart as $service)
                    <x-design::body>{{ __($service->said, ['name' => $service->name]) }}</x-design::body>
                @empty
                    <x-design::body>{{ __('health.rehearsal.would_start_nothing') }}</x-design::body>
                @endforelse

                @forelse ($this->rehearsal()->read->leftOut as $left)
                    <x-design::note>{{ __('health.rehearsal.left_out', ['name' => $left->name, 'needs' => __($left->needsSaid)]) }}</x-design::note>
                @empty
                    <x-design::note>{{ __('health.rehearsal.nothing_left_out') }}</x-design::note>
                @endforelse

                {{-- The stack's estimate, said as one, and the services it could
                     not estimate, so a short sum reads as short. --}}
                <x-operator::figure
                    :figure="(string) $this->rehearsal()->read->estimatedMib"
                    :unit="__('health.rehearsal.estimate_unit')"
                    :eyebrow="__('health.rehearsal.estimate')"
                    :caption="__('health.rehearsal.estimate_said')"
                />

                @if ($this->rehearsal()->read->unestimated !== [])
                    <x-design::note>{{ __('health.rehearsal.unestimated', ['services' => implode(', ', $this->rehearsal()->read->unestimated)]) }}</x-design::note>
                @endif
            @endif
        </x-design::card>
    @else
        <x-operator::heading>{{ __('health.what_it_is') }}</x-operator::heading>
        <x-design::body>{{ __($this->thing()->service->mattersSaid) }}</x-design::body>

        @if ($this->thing()->service->stoppedSaid !== '')
            {{-- How it stopped, with an error or without one. A service
                 that is running has no exit code at all, so this line
                 appears only where there is one; the code itself is said
                 where its logs are read. --}}
            <x-design::note>{{ __($this->thing()->service->stoppedSaid) }}</x-design::note>
        @endif

        {{-- Every service that will not work without it, one a row on a
             hairline, and said where there is none. --}}
        <x-operator::heading>{{ __('health.depends_on_it') }}</x-operator::heading>
        @forelse ($this->thing()->service->leaning as $name)
            <x-design::body>{{ $name }}</x-design::body>
            <x-operator::rule />
        @empty
            <x-design::body>{{ __('health.nothing_leans_on_it') }}</x-design::body>
        @endforelse
    @endif

    @forelse ($this->thing()->verbs as $verb)
        {{-- The verbs, and only the ones this state can take. There is
             one subject on this frame, so the label is the whole name a
             reader needs — which is the difference between a verb here and
             the same verb drawn once per row on the listing. --}}
        {{-- Drawn and not usable while the listing drawn is one the phone
             kept, or while the stack does not offer the verb, never hidden,
             and the note says why. A line of words cannot be marked as not
             usable, so such a verb is the platform's quiet button, disabled,
             which a screen reader announces as such. --}}
        <x-operator::offered-action :label="__($verb->saidOnTheScreen())" :tap="$this->tapping('wouldYouLike', $verb->value)" :offer="$this->offered($verb)" tone="tonal" drawn="quiet" :disabled="$this->answer()->waitsForTheStack" />
    @empty
        {{-- Said rather than left blank: a thing this stack runs and offers
             nothing for reads as a frame whose buttons failed to draw. --}}
        @if ($this->thing()->service?->isOurs === false)
            {{-- The reason, where there is one worth giving. A verb about
                 something the host runs would be refused by the machine, and
                 *nothing to do with it* alone reads as the app having run out
                 of ideas rather than as the machine's own arrangement. --}}
            <x-design::note>{{ __('health.host_runs_it') }}</x-design::note>
        @else
            <x-design::note>{{ __('health.nothing_to_do_with_it') }}</x-design::note>
        @endif
    @endforelse

    @if ($this->answer()->waitsForTheStack && $this->thing()->verbs !== [])
        {{-- Drawn and not usable while the listing drawn is one the phone
             kept, never hidden: beside them, why they wait and how old the
             listing is. --}}
        <x-design::note>{{ __('connection.usable_once_the_stack_answers', ['ago' => trans_choice($this->answer()->readAgo->said, $this->answer()->readAgo->count)]) }}</x-design::note>
    @endif

    @unless ($this->thing()->isAForm)
        <x-operator::quiet-action
            :label="__('health.read_its_logs')"
            :goes="$this->goes()->about(AStacksScreen::Logs, $this->thing()->service->id)"
            :carries="$this->thing()->service->carriedToTheLogs()"
        />
    @endunless

    <x-operator::quiet-action :label="__('health.ask_again')" tap="askAgain()" />
@endif
</x-operator::content>
@else
    <x-operator::what-stopped-the-reading
        :settings-would-not-open="$this->theSettingsWouldNotOpen"
        :went="$this->answer()->went"
        :goes="$this->goes()"
    />
@endif

@if ($this->waitsForTheNextFrame())
    <x-design::the-next-frame />
@endif

<x-operator::screen-closes :goes="$this->goes()" :here="$this->itsTab()" :marks="$this->marks()" />
