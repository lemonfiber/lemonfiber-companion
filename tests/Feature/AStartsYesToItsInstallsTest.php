<?php

declare(strict_types=1);

use Modules\Kernel\Api\AgreedTo;
use Modules\Kernel\Api\AnInstallAStartOffers;
use Modules\Kernel\Api\AnOffer;
use Modules\Kernel\Api\ARefusalInItsWords;
use Modules\Kernel\Api\HowAgreedWorkIsGoing;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\TheInstallsAStartOffers;
use Modules\Kernel\Api\ThePortsHeld;
use Modules\Kernel\Api\TheServicesLeftOut;
use Modules\Kernel\Api\TheStackEdits;
use Modules\Kernel\Api\WhatBecameOfTheMovesInPlace;
use Modules\Kernel\Api\WhatElseAVerbSaid;
use Modules\Kernel\Api\WhatIsApprovedApart;
use Modules\Kernel\Api\WhatTheRefusalNamed;
use Modules\Kernel\Api\WhatTheVerbCameTo;
use Modules\Kernel\Api\WhatToDoWithIt;
use Modules\Kernel\Api\WhereTheServicesEndedUp;
use Modules\Kernel\Api\WhetherItWasRehearsed;
use Modules\Operator\Internal\Screens\WhatToDoWithThis;
use Tests\Support\APluginAsItArrives;
use Tests\Support\Fakes\AStackThatSupervises;
use Tests\Support\TheThingScreenOfTheShed;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatAMachineRuns;
use Tests\Support\WhatTheDeviceWouldDraw;

/** A start that wrote and started nothing for want of a yes to these installs, under the offer named. */
function aStartWaitingOnAYes(AnOffer $offer, AnInstallAStartOffers ...$installs): WhatTheVerbCameTo
{
    return WhatTheVerbCameTo::unstarted(WhetherItWasRehearsed::CarriedOut, WhereTheServicesEndedUp::of(), TheServicesLeftOut::of(), ThePortsHeld::of(), TheStackEdits::these())
        ->offering($offer)
        ->saying(WhatElseAVerbSaid::these(WhatBecameOfTheMovesInPlace::none(), TheInstallsAStartOffers::these(...$installs), PluginLines::none(), ''));
}

/** A stack declaring the library form, whose every start comes to `$report`. */
function aStackWhoseStartsComeTo(WhatTheVerbCameTo $report): AStackThatSupervises
{
    return AStackThatSupervises::with(WhatAMachineRuns::twoThings())
        ->declaring(WhatAMachineRuns::libraryAndFull())
        ->whichCameTo(HowAgreedWorkIsGoing::done($report));
}

/** Start the library form from its screen, and the screen as the second frame left it. */
function startingTheLibrary(AStackThatSupervises $stack): WhatToDoWithThis
{
    $screen = TheThingScreenOfTheShed::theScreen($stack, 'library');
    WhatTheDeviceWouldDraw::onTheSecondFrame($screen);
    $screen->wouldYouLike(WhatToDoWithIt::Start->value);
    TheThingScreenOfTheShed::aWakeOf($screen);
    WhatTheDeviceWouldDraw::onTheSecondFrame($screen);

    return $screen;
}

/**
 * What each start told the stack carried as its yes.
 *
 * @return list<string>
 */
function theYesesEachStartCarried(AStackThatSupervises $stack): array
{
    return array_map(
        static fn(AgreedTo $told): string => sprintf('%s %s %s', $told->doing()->value, $told->named(), $told->offer()->either(
            named: static fn(string $named): TheWordCarriedOut => new TheWordCarriedOut($named),
            none: static fn(): TheWordCarriedOut => new TheWordCarriedOut('no-offer'),
        )->said),
        $stack->whatItWasToldToDo(),
    );
}

/** The guard's plugin, whose install has gluetun take the egress guard's shape, and asks `$approvals` apart from the offer. */
function anInstallTakingTheGuard(string ...$approvals): AnInstallAStartOffers
{
    return AnInstallAStartOffers::of('plugin-gluetun', '')->asking(WhatIsApprovedApart::of(APluginAsItArrives::theGuard(), PluginLines::under('approvals', ...$approvals)));
}

/**
 * What each start told the stack it approved apart from its offer.
 *
 * @return list<list<string>>
 */
function theShapesEachStartApproved(AStackThatSupervises $stack): array
{
    return array_map(static fn(AgreedTo $told): array => [...$told->approved()], $stack->whatItWasToldToDo());
}

it('offers a yes to the installs a start of a form named, and the yes carries their offer back', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), AnInstallAStartOffers::of('plugin-jellyfin', '')));
    $screen = startingTheLibrary($stack);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($drawn->said())->toContain(__('health.installs.offline'))
        ->and($drawn->offers())->toContain(__('health.installs.install_and_start'));

    $screen->installAndStart();

    expect(theYesesEachStartCarried($stack))->toBe(['start library no-offer', 'start library the-installs-offer']);
});

it('offers no yes where an install a start named could not be read, and says so beside it', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::none(), AnInstallAStartOffers::of('plugin-sonarr', 'Its manifest could not be read')));
    $screen = startingTheLibrary($stack);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($drawn->said())->toContain(__('health.installs.unreadable'), 'Its manifest could not be read')
        ->and($drawn->offers())->not->toContain(__('health.installs.install_and_start'));

    $screen->installAndStart();

    expect(theYesesEachStartCarried($stack))->toBe(['start library no-offer']);
});

it('says a start of one service is not where its installs are agreed, and offers no yes there', function (): void {
    $stack = TheThingScreenOfTheShed::aStoppedSonarrThatCameTo(HowAgreedWorkIsGoing::done(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), AnInstallAStartOffers::of('plugin-jellyfin', ''))));
    $screen = TheThingScreenOfTheShed::theScreen($stack);
    $drawn = TheThingScreenOfTheShed::whatStartingSonarrDrew($screen);

    expect($drawn)->toContain(__('health.installs.by_its_form'))
        ->and(WhatTheDeviceWouldDraw::by($screen)->offers())->not->toContain(__('health.installs.install_and_start'));

    $screen->installAndStart();

    expect($stack->whatItWasToldToDo())->toHaveCount(1);
});

it('starts the form again with no yes where the installs it offered have moved, so it names them as they are now', function (): void {
    $moved = ARefusalInItsWords::said('The installs on offer changed since they were read', '', WhatTheRefusalNamed::nothing(), 'Start it again to read them afresh');
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), AnInstallAStartOffers::of('plugin-jellyfin', '')));
    $screen = startingTheLibrary($stack);
    $stack->fromNowOnComingTo(HowAgreedWorkIsGoing::moved($moved));

    $screen->installAndStart();
    TheThingScreenOfTheShed::aWakeOf($screen);
    WhatTheDeviceWouldDraw::onTheSecondFrame($screen);

    expect(array_slice(theYesesEachStartCarried($stack), 0, 3))->toBe(['start library no-offer', 'start library the-installs-offer', 'start library no-offer']);
});

it('shows each service an install takes a privileged shape for, with what it gives, and approves none with the yes', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), anInstallTakingTheGuard(APluginAsItArrives::SHAPE_APPROVAL)));
    $screen = startingTheLibrary($stack);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($drawn->said())->toContain('gluetun', __('plugins.shape.egress-guard'), __('plugins.granted', ['grant' => 'NET_ADMIN']), __('plugins.given', ['device' => '/dev/net/tun']))
        ->and($drawn->offers())->toContain(__('plugins.approve_shape', ['service' => 'gluetun']), __('health.installs.install_and_start'));

    $screen->installAndStart();

    expect(theShapesEachStartApproved($stack))->toBe([[], []]);
});

it('sends each shape approved apart from the offer, as the stack spells it, and takes an approval back on a second tap', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), anInstallTakingTheGuard(APluginAsItArrives::SHAPE_APPROVAL)));
    $screen = startingTheLibrary($stack);

    $screen->approveTheShape(0);
    $screen->approveTheShape(0);
    $screen->approveTheShape(0);
    $screen->approveTheShape(7);
    $screen->installAndStart();

    expect(theShapesEachStartApproved($stack))->toBe([[], [APluginAsItArrives::SHAPE_APPROVAL]])
        ->and(theYesesEachStartCarried($stack))->toBe(['start library no-offer', 'start library the-installs-offer'])
        ->and($screen->approvedShapes)->toBe([]);
});

it('names each service a refused yes left unapproved, and why it needs the shape', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), anInstallTakingTheGuard(APluginAsItArrives::SHAPE_APPROVAL)));
    $screen = startingTheLibrary($stack);
    $stack->fromNowOnComingTo(HowAgreedWorkIsGoing::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));

    $screen->installAndStart();
    TheThingScreenOfTheShed::aWakeOf($screen);
    $drawn = WhatTheDeviceWouldDraw::onTheSecondFrame($screen);

    expect($drawn->said())->toContain(__('plugins.shape_unapproved', ['service' => 'gluetun']), __('plugins.shape.egress-guard'));
});

it('names no service unapproved where the refused yes approved each shape', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), anInstallTakingTheGuard(APluginAsItArrives::SHAPE_APPROVAL)));
    $screen = startingTheLibrary($stack);
    $stack->fromNowOnComingTo(HowAgreedWorkIsGoing::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));

    $screen->approveTheShape(0);
    $screen->installAndStart();
    TheThingScreenOfTheShed::aWakeOf($screen);
    $drawn = WhatTheDeviceWouldDraw::onTheSecondFrame($screen);

    expect($drawn->said())->not->toContain(__('plugins.shape_unapproved', ['service' => 'gluetun']));
});

it('offers no yes where an install asks an approval beyond its shapes, and says it is given at the terminal', function (): void {
    $stack = aStackWhoseStartsComeTo(aStartWaitingOnAYes(AnOffer::named('the-installs-offer'), anInstallTakingTheGuard(APluginAsItArrives::SHAPE_APPROVAL, 'api_key@prowlarr')));
    $screen = startingTheLibrary($stack);
    $drawn = WhatTheDeviceWouldDraw::by($screen);

    expect($drawn->said())->toContain(__('health.installs.beyond_the_shapes'), 'gluetun')
        ->and($drawn->offers())->not->toContain(__('health.installs.install_and_start'), __('plugins.approve_shape', ['service' => 'gluetun']));

    $screen->installAndStart();

    expect($stack->whatItWasToldToDo())->toHaveCount(1);
});
