<?php

declare(strict_types=1);

use Modules\Household\Internal\ViewModels\AChoiceAsShown;
use Modules\Kernel\Api\Address;
use Modules\Kernel\Api\Fingerprint;
use Modules\Kernel\Api\HearIn;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Language;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\ReadIn;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\StackId;
use Modules\Kernel\Api\StackName;
use Modules\Kernel\Api\TheirLanguages;
use Modules\Kernel\Api\Whose;
use Tests\Support\AMemberOnTheirProfile;
use Tests\Support\Fakes\AHouseThatNamesItsLanguages;
use Tests\Support\ReadingIn;
use Tests\Support\TheWordCarriedOut;
use Tests\Support\WhatTheDeviceWouldDraw;

// A member chooses, from Profile, the language they hear titles in and the
// one they read subtitles in, among the subtitle languages the house names.
// The choice is theirs, on this phone, for this house: it is never sent to the
// house, and nobody else signed in here gets it.

/** A house a member chooses languages in. Named for this file. */
function aHouseToChooseLanguagesIn(): Stack
{
    return Stack::of(
        StackId::of(Nonce::of(str_repeat('c', Nonce::SHORTEST))),
        StackName::of('The loft'),
        Address::of('https://192.168.1.48'),
        Fingerprint::of(str_repeat('c', Fingerprint::CHARACTERS)),
    );
}

/**
 * The words chosen in a row of chips, marked where chosen. Named for this file.
 *
 * @param list<AChoiceAsShown> $offered
 *
 * @return list<string>
 */
function theLanguagesOffered(array $offered): array
{
    return array_map(static fn(AChoiceAsShown $language): string => sprintf('%s%s', $language->word, $language->chosen ? '*' : ''), $offered);
}

it('offers every language to hear and each the house names to read, with the title as it comes chosen until the member chooses', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $profile = new AMemberOnTheirProfile($house)->profileOf($house);
    $drawn = WhatTheDeviceWouldDraw::by($profile)->said();

    expect(theLanguagesOffered($profile->languages()->hear))->toBe(['original*', 'nl', 'en'])
        ->and(theLanguagesOffered($profile->languages()->read))->toBe(['none*', 'nl', 'en'])
        ->and($drawn)->toContain(__('household.languages.hear'), __('household.languages.read'), __('household.languages.kept_on_this_phone'));
});

it('keeps what the member chose for them on this house, and draws it chosen the next time Profile opens', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $profile = $phone->profileOf($house);

    $profile->languages();
    $profile->hearIn(HearIn::Dutch->value);
    $profile->readIn(ReadingIn::english()->word());
    $profile->hearIn('not a language');
    $profile->readIn('not a language');
    $again = $phone->profileOf($house);

    expect(theLanguagesOffered($profile->languages()->hear))->toBe(['original', 'nl*', 'en'])
        ->and(theLanguagesOffered($again->languages()->read))->toBe(['none', 'nl', 'en*'])
        ->and($phone->languages->of($house->id(), Whose::member('robin')))->toEqual(TheirLanguages::of(HearIn::Dutch, ReadingIn::english()));
});

it('reads what the member chose once a frame, and again once they choose', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $profile = $phone->profileOf($house);

    $profile->languages();
    $phone->languages->hearIn($house->id(), HearIn::Dutch);

    expect(theLanguagesOffered($profile->languages()->hear))->toBe(['original*', 'nl', 'en']);

    $profile->readIn(ReadingIn::english()->word());

    expect(theLanguagesOffered($profile->languages()->hear))->toBe(['original', 'nl*', 'en']);
});

it('hands another member signed in to the same house nothing the first one chose', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $phone->profileOf($house)->hearIn(HearIn::English->value);

    $phone->keychain->keep($house->id(), Session::of('another-session'), Whose::member('sam'));

    expect(theLanguagesOffered($phone->profileOf($house)->languages()->hear))->toBe(['original*', 'nl', 'en']);
});

it('keeps nothing, and offers the title as it comes, where nobody is signed in to the house', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $phone->keychain->forgetTheStack($house->id());
    $profile = $phone->profileOf($house);

    $profile->hearIn(HearIn::Dutch->value);

    expect(theLanguagesOffered($profile->languages()->hear))->toBe(['original*', 'nl', 'en'])
        ->and($phone->languages->keepsAnythingOf($house->id()))->toBeFalse();
});

it('offers subtitles in the languages the house names, in its order and by its names, and leaves out a name that is no language', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $profile = new AMemberOnTheirProfile($house)->profileOf($house, house: AHouseThatNamesItsLanguages::naming('English', 'Twi', 'Klingon'));
    $drawn = WhatTheDeviceWouldDraw::by($profile)->said();

    expect(theLanguagesOffered($profile->languages()->read))->toBe(['none*', 'en', 'tw'])
        ->and($profile->languages()->unread)->toBeFalse()
        ->and($drawn)->toContain('Twi')
        ->and($drawn)->not->toContain('Klingon')
        ->and($drawn)->not->toContain(__('household.languages.unread'));
});

it('keeps a language the house names by its code, which is what the player is handed', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $profile = $phone->profileOf($house, house: AHouseThatNamesItsLanguages::naming('Twi'));

    $profile->readIn('tw');

    expect(theLanguagesOffered($profile->languages()->read))->toBe(['none', 'tw*'])
        ->and($phone->languages->of($house->id(), Whose::member('robin'))->read()->word())->toBe('tw');
});

it('still draws the language chosen, and says the house did not say, where its languages could not be asked', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $phone->languages->readIn($house->id(), ReadIn::in(Language::Twi));
    $profile = $phone->profileOf($house, house: AHouseThatNamesItsLanguages::met(Obstacle::of(KindOfObstacle::StackDidNotAnswer)));
    $drawn = WhatTheDeviceWouldDraw::by($profile)->said();

    expect(theLanguagesOffered($profile->languages()->read))->toBe(['none', 'tw*'])
        ->and($profile->languages()->unread)->toBeTrue()
        ->and($drawn)->toContain('Twi', __('household.languages.unread'));
});

it('offers no subtitles alone, and says the house did not say, where nobody is signed in to ask it', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);
    $phone->keychain->forgetTheStack($house->id());

    expect(theLanguagesOffered($phone->profileOf($house)->languages()->read))->toBe(['none*'])
        ->and($phone->profileOf($house)->languages()->unread)->toBeTrue();
});

it('lets go of a session the house refused while it was asked for its languages', function (): void {
    $house = aHouseToChooseLanguagesIn();
    $phone = new AMemberOnTheirProfile($house);

    $phone->profileOf($house, house: AHouseThatNamesItsLanguages::met(Obstacle::of(KindOfObstacle::CredentialWasRefused)))->languages();

    expect($phone->keychain->resume($house->id())->whoseItIs(
        nobody: static fn(): TheWordCarriedOut => new TheWordCarriedOut('nobody'),
        theirs: static fn(Whose $whose): TheWordCarriedOut => new TheWordCarriedOut($whose->forTheStore()),
    )->said)->toBe('nobody');
});
