<?php

declare(strict_types=1);

use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HowLettingADeviceInWent;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\WatchingOnAnotherDevice;
use Modules\Kernel\Api\WhatTheHouseholdWasTold;
use Modules\Kernel\Api\WhetherItIsOffered;
use Modules\Kernel\Api\WhetherTheDeviceMayPlay;
use Tests\Support\AMemberOnTheirProfile;
use Tests\Support\Fakes\AHouseThatLetsDevicesIn;
use Tests\Support\Fakes\AStackThatOffers;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheDeviceWouldDraw;

// A member lets another device of theirs play from Profile: one field for the
// code that device shows, offered only where the house says it can let one
// in, and the core's answer in household words.

/** The house the member is in. Named for this file. */
function aHouseThatMayLetADeviceIn(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('d', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.48'),
        Fingerprint::of(str_repeat('d', Fingerprint::CHARACTERS)),
    );
}

/** A house saying this of letting a device in, and that it offers everything else. */
function aHouseSayingOfDevices(WhetherItIsOffered $said): AStackThatOffers
{
    return AStackThatOffers::onTheStack(aHouseThatMayLetADeviceIn()->id(), WhetherItIsOffered::Offered, [
        WatchingOnAnotherDevice::LetADeviceIn->asked() => $said,
    ]);
}

it('offers watching on another device only where the house says it can let one in', function (WhetherItIsOffered $said, bool $offered): void {
    $home = aHouseThatMayLetADeviceIn();
    $profile = new AMemberOnTheirProfile($home)->profileOf($home, offering: aHouseSayingOfDevices($said));

    expect($profile->letsADeviceIn())->toBe($offered)
        ->and(in_array(__('household.another_device.open'), WhatTheDeviceWouldDraw::by($profile)->said(), strict: true))->toBe($offered);
})->with([
    'it says so' => [WhetherItIsOffered::Offered, true],
    'it cannot' => [WhetherItIsOffered::NeedsANewerLemonfiber, false],
    'it could not be asked' => [WhetherItIsOffered::NotKnown, false],
    'it is not this account\'s' => [WhetherItIsOffered::NotTheirs, false],
]);

it('opens one field for the code over the tab, and closes it without sending anything', function (): void {
    $home = aHouseThatMayLetADeviceIn();
    $house = AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::answered(WhetherTheDeviceMayPlay::MayPlay));
    $profile = new AMemberOnTheirProfile($home)->profileOf($home, welcoming: $house);

    expect((string) json_encode(WhatTheDeviceWouldDraw::tree($profile)))->not->toContain(__('household.another_device.how'));

    $profile->deviceCode = 'left over';
    $profile->watchOnAnotherDevice();
    $drawn = (string) json_encode(WhatTheDeviceWouldDraw::tree($profile));

    expect($profile->deviceCode)->toBe('')
        ->and($drawn)->toContain(__('household.another_device.how'), __('household.another_device.let_in'));

    $profile->stayOnThisDevice();

    expect($profile->lettingADeviceIn)->toBeFalse()
        ->and($house->sent())->toBe([]);
});

it('sends nothing where nothing but space was typed', function (): void {
    $home = aHouseThatMayLetADeviceIn();
    $house = AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::answered(WhetherTheDeviceMayPlay::MayPlay));
    $profile = new AMemberOnTheirProfile($home)->profileOf($home, welcoming: $house);
    $profile->watchOnAnotherDevice();
    $profile->deviceCode = '   ';

    $profile->letTheDeviceIn();

    expect($house->sent())->toBe([])
        ->and($profile->letIn)->toBeNull();
});

it('sends the code typed, clears the field, and says whether the device may play', function (WhetherTheDeviceMayPlay $may, string $said): void {
    $home = aHouseThatMayLetADeviceIn();
    $house = AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::answered($may));
    $profile = new AMemberOnTheirProfile($home)->profileOf($home, welcoming: $house);
    $profile->watchOnAnotherDevice();
    $profile->deviceCode = ' 482913 ';

    $profile->letTheDeviceIn();

    expect($house->sent())->toBe(['482913'])
        ->and($profile->deviceCode)->toBe('')
        ->and((string) json_encode(WhatTheDeviceWouldDraw::tree($profile)))->toContain(__($said));
})->with([
    'it may play' => [WhetherTheDeviceMayPlay::MayPlay, 'household.another_device.may_play'],
    'it may not' => [WhetherTheDeviceMayPlay::MayNot, 'household.another_device.may_not'],
]);

it('says why not in the core\'s own sentence where the core let no device in', function (): void {
    $home = aHouseThatMayLetADeviceIn();
    $refused = Obstacle::of(KindOfObstacle::StackDidNotAnswer)->withWhatTheHouseholdWasTold(WhatTheHouseholdWasTold::said('That code did not let a device in.', 'Check the code the device shows'));
    $profile = new AMemberOnTheirProfile($home)->profileOf($home, welcoming: AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::refused($refused)));
    $profile->watchOnAnotherDevice();
    $profile->deviceCode = '000000';

    $profile->letTheDeviceIn();

    $drawn = (string) json_encode(WhatTheDeviceWouldDraw::tree($profile));

    expect($drawn)->toContain('That code did not let a device in.', 'Check the code the device shows')
        ->and($drawn)->not->toContain(__('household.another_device.may_play'));
});

it('lets go of a session the house refused, and says so rather than sending on nothing', function (): void {
    $home = aHouseThatMayLetADeviceIn();
    $member = new AMemberOnTheirProfile($home);
    $profile = $member->profileOf($home, welcoming: AHouseThatLetsDevicesIn::answering(HowLettingADeviceInWent::refused(Obstacle::of(KindOfObstacle::CredentialWasRefused))));
    $profile->watchOnAnotherDevice();
    $profile->deviceCode = '482913';

    $profile->letTheDeviceIn();
    $first = $profile->letIn;
    $profile->deviceCode = '482913';
    $profile->letTheDeviceIn();

    expect($first?->stopped?->endsTheSession())->toBeTrue()
        ->and($profile->letIn?->stopped?->endsTheSession())->toBeTrue()
        ->and($member->keychain->resume($home->id())->either(
            held: static fn(): TheWordCarriedOut => new TheWordCarriedOut('held'),
            notHeld: static fn(): TheWordCarriedOut => new TheWordCarriedOut('gone'),
        )->said)->toBe('gone');
});
