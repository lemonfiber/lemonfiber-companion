<?php

declare(strict_types=1);

use Modules\Sdk\Api\Fields\AdoptionField;
use Modules\Sdk\Api\Fields\AlertField;
use Modules\Sdk\Api\Fields\ApprovalField;
use Modules\Sdk\Api\Fields\ArchivesField;
use Modules\Sdk\Api\Fields\AskableField;
use Modules\Sdk\Api\Fields\AskableKindsField;
use Modules\Sdk\Api\Fields\AutomationsField;
use Modules\Sdk\Api\Fields\BackupField;
use Modules\Sdk\Api\Fields\BandwidthField;
use Modules\Sdk\Api\Fields\BootField;
use Modules\Sdk\Api\Fields\BundleField;
use Modules\Sdk\Api\Fields\CapabilitiesField;
use Modules\Sdk\Api\Fields\CatalogueField;
use Modules\Sdk\Api\Fields\ClientsField;
use Modules\Sdk\Api\Fields\ConfigField;
use Modules\Sdk\Api\Fields\CopyingField;
use Modules\Sdk\Api\Fields\CredentialsField;
use Modules\Sdk\Api\Fields\DashboardField;
use Modules\Sdk\Api\Fields\DeviceChallengeField;
use Modules\Sdk\Api\Fields\DoctorField;
use Modules\Sdk\Api\Fields\FrontDoorField;
use Modules\Sdk\Api\Fields\GlossaryField;
use Modules\Sdk\Api\Fields\GrantField;
use Modules\Sdk\Api\Fields\GuideField;
use Modules\Sdk\Api\Fields\HandoffField;
use Modules\Sdk\Api\Fields\HeldField;
use Modules\Sdk\Api\Fields\HistoryField;
use Modules\Sdk\Api\Fields\HostingField;
use Modules\Sdk\Api\Fields\HouseholdField;
use Modules\Sdk\Api\Fields\ImportField;
use Modules\Sdk\Api\Fields\InFlightField;
use Modules\Sdk\Api\Fields\InvitationField;
use Modules\Sdk\Api\Fields\KeysField;
use Modules\Sdk\Api\Fields\LifecycleField;
use Modules\Sdk\Api\Fields\LogField;
use Modules\Sdk\Api\Fields\MigrationField;
use Modules\Sdk\Api\Fields\MusicField;
use Modules\Sdk\Api\Fields\NewsItemsField;
use Modules\Sdk\Api\Fields\NotifyField;
use Modules\Sdk\Api\Fields\NotifyMineField;
use Modules\Sdk\Api\Fields\OutboundField;
use Modules\Sdk\Api\Fields\PairingField;
use Modules\Sdk\Api\Fields\PartWayField;
use Modules\Sdk\Api\Fields\PausingField;
use Modules\Sdk\Api\Fields\PlayingField;
use Modules\Sdk\Api\Fields\PluginCatalogueField;
use Modules\Sdk\Api\Fields\PluginsField;
use Modules\Sdk\Api\Fields\PreviewField;
use Modules\Sdk\Api\Fields\ProvenanceField;
use Modules\Sdk\Api\Fields\QualityField;
use Modules\Sdk\Api\Fields\QueueField;
use Modules\Sdk\Api\Fields\RemovalField;
use Modules\Sdk\Api\Fields\RepairField;
use Modules\Sdk\Api\Fields\ReplacementField;
use Modules\Sdk\Api\Fields\ReplayField;
use Modules\Sdk\Api\Fields\ResetField;
use Modules\Sdk\Api\Fields\RestoreField;
use Modules\Sdk\Api\Fields\SeedField;
use Modules\Sdk\Api\Fields\SelfUpdateField;
use Modules\Sdk\Api\Fields\ServedField;
use Modules\Sdk\Api\Fields\SettingsField;
use Modules\Sdk\Api\Fields\SettledField;
use Modules\Sdk\Api\Fields\SpaceField;
use Modules\Sdk\Api\Fields\StackField;
use Modules\Sdk\Api\Fields\StatusField;
use Modules\Sdk\Api\Fields\StopSeedingField;
use Modules\Sdk\Api\Fields\StoredField;
use Modules\Sdk\Api\Fields\SubstitutionField;
use Modules\Sdk\Api\Fields\SubtitlesField;
use Modules\Sdk\Api\Fields\TitleField;
use Modules\Sdk\Api\Fields\TraceField;
use Modules\Sdk\Api\Fields\TunedField;
use Modules\Sdk\Api\Fields\UninstallField;
use Modules\Sdk\Api\Fields\UpdateField;
use Modules\Sdk\Api\Fields\UpgradeField;
use Modules\Sdk\Api\Fields\VersionField;
use Modules\Sdk\Api\Fields\WalkthroughField;
use Modules\Sdk\Api\Fields\WatcherField;
use Modules\Sdk\Api\Fields\WiringField;
use Modules\Sdk\Api\NamesAWireField;
use Modules\Sdk\Api\WireField;

// The NamesAWireField contract, run against every enum that names wire fields.
//
// `G2`'s shape with more than two implementations: each enum is one, and a
// reader takes any of them where it takes a field. What every one of them
// promises is that a case's value is the word on the wire, and that a path
// through two of them is written the same way whichever enums they are.

/**
 * Every field every implementation names, the shared words first.
 *
 * @return list<NamesAWireField>
 */
function everyFieldNamedOnTheWire(): array
{
    return [
        ...WireField::cases(),
        ...AdoptionField::cases(),
        ...ApprovalField::cases(),
        ...AlertField::cases(),
        ...ArchivesField::cases(),
        ...BackupField::cases(),
        ...BandwidthField::cases(),
        ...BootField::cases(),
        ...CatalogueField::cases(),
        ...BundleField::cases(),
        ...CapabilitiesField::cases(),
        ...ClientsField::cases(),
        ...ConfigField::cases(),
        ...CopyingField::cases(),
        ...CredentialsField::cases(),
        ...KeysField::cases(),
        ...DeviceChallengeField::cases(),
        ...DashboardField::cases(),
        ...DoctorField::cases(),
        ...GlossaryField::cases(),
        ...HandoffField::cases(),
        ...GrantField::cases(),
        ...GuideField::cases(),
        ...PartWayField::cases(),
        ...HeldField::cases(),
        ...TitleField::cases(),
        ...FrontDoorField::cases(),
        ...InvitationField::cases(),
        ...HistoryField::cases(),
        ...HostingField::cases(),
        ...HouseholdField::cases(),
        ...ImportField::cases(),
        ...InFlightField::cases(),
        ...LifecycleField::cases(),
        ...LogField::cases(),
        ...MigrationField::cases(),
        ...MusicField::cases(),
        ...OutboundField::cases(),
        ...PairingField::cases(),
        ...PluginCatalogueField::cases(),
        ...AutomationsField::cases(),
        ...SubtitlesField::cases(),
        ...PluginsField::cases(),
        ...PreviewField::cases(),
        ...ProvenanceField::cases(),
        ...QualityField::cases(),
        ...QueueField::cases(),
        ...RemovalField::cases(),
        ...RepairField::cases(),
        ...ReplacementField::cases(),
        ...ReplayField::cases(),
        ...ResetField::cases(),
        ...RestoreField::cases(),
        ...SeedField::cases(),
        ...SettingsField::cases(),
        ...SelfUpdateField::cases(),
        ...ServedField::cases(),
        ...SettledField::cases(),
        ...SpaceField::cases(),
        ...StackField::cases(),
        ...StatusField::cases(),
        ...StopSeedingField::cases(),
        ...PausingField::cases(),
        ...AskableField::cases(),
        ...AskableKindsField::cases(),
        ...NotifyField::cases(),
        ...NotifyMineField::cases(),
        ...PlayingField::cases(),
        ...StoredField::cases(),
        ...NewsItemsField::cases(),
        ...SubstitutionField::cases(),
        ...TraceField::cases(),
        ...TunedField::cases(),
        ...UninstallField::cases(),
        ...UpdateField::cases(),
        ...UpgradeField::cases(),
        ...WatcherField::cases(),
        ...VersionField::cases(),
        ...WalkthroughField::cases(),
        ...WiringField::cases(),
    ];
}

it('names each field by a word the wire could carry', function (): void {
    // A hyphen as well as an underscore: the `removal` envelope spells one of
    // its fields `asks-through-the-request-service`, and the word is the wire's.
    foreach (everyFieldNamedOnTheWire() as $field) {
        expect(preg_match('/^[a-z][a-z_-]*$/', $field->value))->toBe(1, sprintf('%s::%s is `%s`', $field::class, $field->name, $field->value));
    }
});

it('writes a path through two fields the same way, whichever enums they are in', function (): void {
    foreach (everyFieldNamedOnTheWire() as $field) {
        expect($field->under(WireField::Data))->toBe(sprintf('data.%s', $field->value))
            ->and(WireField::Data->under($field))->toBe(sprintf('%s.data', $field->value))
            ->and($field->under($field))->toBe(sprintf('%s.%s', $field->value, $field->value));
    }
});
