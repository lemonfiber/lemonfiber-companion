<?php

declare(strict_types=1);

use Modules\Dx\Providers\DxServiceProvider;
use Modules\Kernel\Api\Stacks;
use Modules\Operator\Internal\AwaitsAnOutcome;
use Modules\Operator\Internal\Screens\AskingForHelpHere;
use Modules\Operator\Internal\Screens\AskingSomebodyIn;
use Modules\Operator\Internal\Screens\ConnectingADeviceForThem;
use Modules\Operator\Internal\Screens\GivingRoomBack;
use Modules\Operator\Internal\Screens\GuardingWhileYouWatch;
use Modules\Operator\Internal\Screens\HowCopiesRun;
use Modules\Operator\Internal\Screens\HowCurrentThisStackIs;
use Modules\Operator\Internal\Screens\HowTheLineIsSharedHere;
use Modules\Operator\Internal\Screens\HowTheServicesAreWired;
use Modules\Operator\Internal\Screens\HowThisPluginIsSet;
use Modules\Operator\Internal\Screens\LettingADownloadGo;
use Modules\Operator\Internal\Screens\PairingAPhone;
use Modules\Operator\Internal\Screens\PausingTheDownloads;
use Modules\Operator\Internal\Screens\PuttingACopyBack;
use Modules\Operator\Internal\Screens\PuttingThatRunBack;
use Modules\Operator\Internal\Screens\PuttingTheConfigurationBack;
use Modules\Operator\Internal\Screens\TakingACopyHere;
use Modules\Operator\Internal\Screens\TakingItOffThisMachine;
use Modules\Operator\Internal\Screens\TakingSomebodyOut;
use Modules\Operator\Internal\Screens\TheScheduledRuns;
use Modules\Operator\Internal\Screens\WatchingOneArrive;
use Modules\Operator\Internal\Screens\WhatAcceptingItCosts;
use Modules\Operator\Internal\Screens\WhatExtendsThisStack;
use Modules\Operator\Internal\Screens\WhatIsAlreadyOnThisMachine;
use Modules\Operator\Internal\Screens\WhatItHoldsToLetThemIn;
use Modules\Operator\Internal\Screens\WhatRunningACheckDisturbs;
use Modules\Operator\Internal\Screens\WhatRunningChecksDisturbs;
use Modules\Operator\Internal\Screens\WhatSetupDecided;
use Modules\Operator\Internal\Screens\WhatTheHouseholdIsAllowed;
use Modules\Operator\Internal\Screens\WhatTheStackItselfReads;
use Modules\Operator\Internal\Screens\WhatThisMachineKeepsHere;
use Modules\Operator\Internal\Screens\WhatThisServiceWaitsFor;
use Modules\Operator\Internal\Screens\WhatThisStackIsSetTo;
use Modules\Operator\Internal\Screens\WhatThisStackRuns;
use Modules\Operator\Internal\Screens\WhatToDoWithThis;
use Modules\Operator\Internal\Screens\WhatWouldBePutRight;
use Modules\Operator\Internal\Screens\WhereTheSubtitlesStand;
use Modules\Operator\Internal\Screens\WhereThisGotTo;
use Native\Mobile\Edge\NativeComponent;
use Tests\Support\Fakes\AScreenUnderTheLock;

// The AwaitsAnOutcome contract, run against every screen that follows work it
// sent and against the fake the lock's own tests stand on.
//
// What they all promise is the half the lock depends on most: a screen that has
// sent nothing awaits nothing, so the device may ask by itself over it. The
// other half — a screen still following what it sent says so — is each
// screen's own cadence, held by the screen's own tests.

/** Every screen that follows work it sent. */
const EVERY_SCREEN_FOLLOWING_WORK = [
    AskingForHelpHere::class,
    AskingSomebodyIn::class,
    ConnectingADeviceForThem::class,
    GivingRoomBack::class,
    GuardingWhileYouWatch::class,
    HowCopiesRun::class,
    HowCurrentThisStackIs::class,
    HowTheLineIsSharedHere::class,
    HowTheServicesAreWired::class,
    HowThisPluginIsSet::class,
    LettingADownloadGo::class,
    PausingTheDownloads::class,
    PairingAPhone::class,
    PuttingACopyBack::class,
    PuttingThatRunBack::class,
    PuttingTheConfigurationBack::class,
    TakingACopyHere::class,
    TakingItOffThisMachine::class,
    TakingSomebodyOut::class,
    TheScheduledRuns::class,
    WhereTheSubtitlesStand::class,
    WatchingOneArrive::class,
    WhatIsAlreadyOnThisMachine::class,
    WhatThisMachineKeepsHere::class,
    WhatThisStackRuns::class,
    WhatToDoWithThis::class,
    WhatAcceptingItCosts::class,
    WhatRunningACheckDisturbs::class,
    WhatRunningChecksDisturbs::class,
    WhereThisGotTo::class,
    WhatExtendsThisStack::class,
    WhatItHoldsToLetThemIn::class,
    WhatTheHouseholdIsAllowed::class,
    WhatTheStackItselfReads::class,
    WhatThisServiceWaitsFor::class,
    WhatThisStackIsSetTo::class,
    WhatSetupDecided::class,
    WhatWouldBePutRight::class,
];

/** One of them, built as the router builds it, about the stack the stand-in holds. */
function aScreenThatSentNothing(string $class): AwaitsAnOutcome
{
    $screen = app()->make($class);

    if (! $screen instanceof NativeComponent || ! $screen instanceof AwaitsAnOutcome) {
        throw new RuntimeException(sprintf('%s is not a screen following work.', $class));
    }

    foreach (app()->make(Stacks::class)->configured() as $stack) {
        $screen->setParams(['stack' => $stack->id()->stored(), 'about' => 'gluetun']);
    }

    return $screen;
}

it('awaits nothing where nothing was sent', function (): void {
    config(['dx.stands_in' => true]);
    app()->register(new DxServiceProvider(app()), force: true);

    foreach (EVERY_SCREEN_FOLLOWING_WORK as $class) {
        expect(aScreenThatSentNothing($class)->awaitsAnOutcome())->toBeFalse($class);
    }

    expect(AScreenUnderTheLock::atRest()->awaitsAnOutcome())->toBeFalse();
});

it('says so where what it sent is still being carried out', function (): void {
    expect(AScreenUnderTheLock::awaitingAnOutcome()->awaitsAnOutcome())->toBeTrue();
});
