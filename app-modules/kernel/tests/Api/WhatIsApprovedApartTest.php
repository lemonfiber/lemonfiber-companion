<?php

declare(strict_types=1);

namespace Modules\Kernel\Tests\Api;

use function expect;
use function it;

use Modules\Kernel\Api\AgreedTo;
use Modules\Kernel\Api\AMoveInPlace;
use Modules\Kernel\Api\AnInstallAStartOffers;
use Modules\Kernel\Api\AnOffer;
use Modules\Kernel\Api\APluginId;
use Modules\Kernel\Api\APrivilegedShape;
use Modules\Kernel\Api\AShapeTaken;
use Modules\Kernel\Api\Form;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\ServiceId;
use Modules\Kernel\Api\TheFormsToSwitchTo;
use Modules\Kernel\Api\TheInstallsAStartOffers;
use Modules\Kernel\Api\TheMovesInPlace;
use Modules\Kernel\Api\TheServicesNamed;
use Modules\Kernel\Api\TheShapesTaken;
use Modules\Kernel\Api\TheSwitch;
use Modules\Kernel\Api\WhatIsApprovedApart;
use Modules\Kernel\Api\WhatToDoWithIt;
use Modules\Kernel\Api\WhetherItWasRehearsed;
use Modules\Kernel\Api\WhetherToWait;

use function sprintf;

/** One service taking a shape, approved as `<shape>@<service>`. */
function oneTaking(string $service, APrivilegedShape $shape): AShapeTaken
{
    return AShapeTaken::by($service, $shape, PluginLines::none(), PluginLines::none(), sprintf('%s@%s', $shape->value, $service));
}

/**
 * Each service taking a shape, every shape's approval, and whether anything beyond them is asked.
 *
 * @return list{list<string>, list<string>, bool}
 */
function whatIsAsked(WhatIsApprovedApart $asks): array
{
    $services = [];

    foreach ($asks->taking() as $taken) {
        $services[] = $taken->service();
    }

    return [$services, [...$asks->taking()->approvals()], $asks->asksBeyondTheShapes()];
}

it('asks nothing apart from an offer by default, for an install, a move and their lists', function (): void {
    expect(whatIsAsked(WhatIsApprovedApart::nothing()))->toBe([[], [], false])
        ->and(whatIsAsked(AnInstallAStartOffers::of('plugin-gluetun', '')->asks()))->toBe([[], [], false])
        ->and(whatIsAsked(AMoveInPlace::of(ServiceId::called('gluetun'), APluginId::called('gluetun'))->asks()))->toBe([[], [], false])
        ->and(whatIsAsked(TheInstallsAStartOffers::these()->asks()))->toBe([[], [], false])
        ->and(whatIsAsked(TheMovesInPlace::none()->asks()))->toBe([[], [], false]);
});

it('asks only for its shapes where every approval is one a shape is approved by, and beyond them where any other line is asked', function (): void {
    $guard = TheShapesTaken::these(oneTaking('gluetun', APrivilegedShape::EgressGuard));

    expect(WhatIsApprovedApart::of($guard, PluginLines::under('approvals', 'egress-guard@gluetun'))->asksBeyondTheShapes())->toBeFalse()
        ->and(WhatIsApprovedApart::of($guard, PluginLines::none())->asksBeyondTheShapes())->toBeFalse()
        ->and(WhatIsApprovedApart::of($guard, PluginLines::under('approvals', 'egress-guard@gluetun', 'api_key@prowlarr'))->asksBeyondTheShapes())->toBeTrue()
        ->and(WhatIsApprovedApart::of(TheShapesTaken::these(), PluginLines::under('approvals', 'api_key@prowlarr'))->asksBeyondTheShapes())->toBeTrue();
});

it('gathers what every install and every move asks, in the stack\'s order', function (): void {
    $guard = WhatIsApprovedApart::of(TheShapesTaken::these(oneTaking('gluetun', APrivilegedShape::EgressGuard)), PluginLines::under('approvals', 'egress-guard@gluetun'));
    $render = WhatIsApprovedApart::of(TheShapesTaken::these(oneTaking('tdarr', APrivilegedShape::Render)), PluginLines::under('approvals', 'render@tdarr', 'api_key@prowlarr'));
    $installs = TheInstallsAStartOffers::these(AnInstallAStartOffers::of('plugin-gluetun', '')->asking($guard), AnInstallAStartOffers::of('plugin-radarr', ''), AnInstallAStartOffers::of('plugin-tdarr', '')->asking($render));
    $moves = TheMovesInPlace::these(AMoveInPlace::of(ServiceId::called('tdarr'), APluginId::called('tdarr'))->asking($render), AMoveInPlace::of(ServiceId::called('gluetun'), APluginId::called('gluetun'))->asking($guard));

    expect(whatIsAsked($installs->asks()))->toBe([['gluetun', 'tdarr'], ['egress-guard@gluetun', 'render@tdarr'], true])
        ->and(whatIsAsked($moves->asks()))->toBe([['tdarr', 'gluetun'], ['render@tdarr', 'egress-guard@gluetun'], true])
        ->and(whatIsAsked($guard->and($guard)))->toBe([['gluetun', 'gluetun'], ['egress-guard@gluetun', 'egress-guard@gluetun'], false]);
});

it('keeps the shapes approved through every other change to a start\'s yes, and approves none until asked', function (): void {
    $start = AgreedTo::theForm(WhatToDoWithIt::Start, Form::called('library'));
    $approved = PluginLines::under('approved', 'egress-guard@gluetun');

    expect([...$start->approved()])->toBe([])
        ->and([...$start->approving($approved)->quoting(AnOffer::named('an-offer'))->letting(WhetherToWait::ForTheDownloads)->approved()])->toBe(['egress-guard@gluetun'])
        ->and($start->approving($approved)->quoting(AnOffer::named('an-offer'))->offer())->toEqual(AnOffer::named('an-offer'))
        ->and($start->approving($approved)->letting(WhetherToWait::ForTheDownloads)->waiting())->toBe(WhetherToWait::ForTheDownloads)
        ->and([...AgreedTo::theService(WhatToDoWithIt::Start, ServiceId::called('sonarr'))->approved()])->toBe([]);
});

it('carries a switch\'s offer and shapes approved, each kept through the other', function (): void {
    $forms = TheFormsToSwitchTo::these(Form::called('library'));
    $approved = PluginLines::under('approved', 'egress-guard@gluetun');

    expect([...$forms->approved()])->toBe([])
        ->and($forms->offer()->wasNamed())->toBeFalse()
        ->and([...$forms->approving($approved)->quoting(AnOffer::named('an-offer'))->approved()])->toBe(['egress-guard@gluetun'])
        ->and($forms->quoting(AnOffer::named('an-offer'))->approving($approved)->offer())->toEqual(AnOffer::named('an-offer'))
        ->and([...$forms->quoting(AnOffer::named('an-offer'))->forms()][0]->named())->toBe('library');
});

it('lets a yes be given to a switch offering no install, or one whose offer is named and asks only for shapes', function (): void {
    $switch = TheSwitch::said(WhetherItWasRehearsed::Rehearsed, TheServicesNamed::of(), TheServicesNamed::of(), TheServicesNamed::of());
    $guard = AnInstallAStartOffers::of('plugin-gluetun', '')->asking(WhatIsApprovedApart::of(TheShapesTaken::these(oneTaking('gluetun', APrivilegedShape::EgressGuard)), PluginLines::under('approvals', 'egress-guard@gluetun')));
    $beyond = AnInstallAStartOffers::of('plugin-sonarr', '')->asking(WhatIsApprovedApart::of(TheShapesTaken::these(), PluginLines::under('approvals', 'api_key@prowlarr')));

    expect($switch->mayBeAgreed())->toBeTrue()
        ->and($switch->offeringToInstall(TheInstallsAStartOffers::these($guard), AnOffer::named('an-offer'))->mayBeAgreed())->toBeTrue()
        ->and($switch->offeringToInstall(TheInstallsAStartOffers::these($guard), AnOffer::none())->mayBeAgreed())->toBeFalse()
        ->and($switch->offeringToInstall(TheInstallsAStartOffers::these($guard, $beyond), AnOffer::named('an-offer'))->mayBeAgreed())->toBeFalse()
        ->and($switch->offer()->wasNamed())->toBeFalse()
        ->and(AnOffer::named('  ')->wasNamed())->toBeFalse()
        ->and(AnOffer::named('an-offer')->wasNamed())->toBeTrue();
});
