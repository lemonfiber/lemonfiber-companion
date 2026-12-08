<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use Modules\Kernel\Api\APlugin;
use Modules\Kernel\Api\APluginSource;
use Modules\Kernel\Api\ASigner;
use Modules\Kernel\Api\ExtendingIt;
use Modules\Kernel\Api\HowExtendingItIsGoing;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheSigners;
use Modules\Operator\Internal\Presenters\HowTheSignersRead;
use Modules\Operator\Internal\ViewModels\ASignerAsShown;

use function trim;

/**
 * Naming who signs a plugin's images, for an install from a source the operator typed or an update of a plugin the catalogue did not sign.
 *
 * **Every key is rehearsed.** Naming one or taking one back asks the stack
 * again with the keys now named, so the rehearsal on the screen, and the yes
 * that quotes it, carry exactly those. What each image would be vouched for is
 * the rehearsal's to say, so a typed name the catalogue vouches for shows the
 * catalogue's key rather than the operator's.
 *
 * **The catalogue's plugins take none.** An entry chosen from the catalogue,
 * or a plugin the catalogue signed, is vouched for by the catalogue that
 * reviewed it, and naming a key for it names nothing.
 *
 * The screen that uses it takes {@see \Modules\Kernel\Api\ExtendingTheStack}
 * as `$extending`, holds the act and its subject as `$act` and `$subject`,
 * puts the work to the stack through `putTheAct()` and lets go of a rehearsal
 * through `letGoOfTheRehearsal()`.
 */
trait NamesWhoSignsItsImages
{
    /** A public key, as the operator is pasting it. */
    public string $pastedKey = '';

    /** The issuer of a keyless identity, as the operator is typing it. */
    public string $keyIssuer = '';

    /** The subject a keyless identity's certificate names, as the operator is typing it. */
    public string $keySubject = '';

    /** The source repository a keyless identity's certificate names, as the operator is typing it. */
    public string $keyRepository = '';

    /** Every key named for the images of the plugin in hand. */
    public ?TheSigners $signers = null;

    /** Name the pasted key, or else the identity typed, and rehearse again with it; nothing typed, or a plugin whose keys are the catalogue's, names nothing. */
    public function nameAKey(): void
    {
        $signer = match (true) {
            trim($this->pastedKey) !== '' => ASigner::aKey($this->pastedKey),
            trim($this->keyIssuer) !== '' && trim($this->keySubject) !== '' && trim($this->keyRepository) !== '' => ASigner::anIdentity($this->keyIssuer, $this->keySubject, $this->keyRepository),
            default => null,
        };

        if (! $signer instanceof ASigner || ! $this->takesKeys()) {
            return;
        }

        $this->pastedKey = '';
        $this->keyIssuer = '';
        $this->keySubject = '';
        $this->keyRepository = '';
        $this->rehearseWith($this->keysNamed()->naming($signer));
    }

    /** Take back the key in that place among those named, and rehearse again without it; a place none holds changes nothing. */
    public function forgetTheKey(int $at): void
    {
        if (! $this->takesKeys()) {
            return;
        }

        foreach ($this->keysNamed() as $place => $signer) {
            if ($place === $at) {
                $this->rehearseWith($this->keysNamed()->without($signer));

                return;
            }
        }
    }

    /** Whether the plugin in hand takes keys the operator names. */
    public function takesKeys(): bool
    {
        $subject = $this->subject;

        return match (true) {
            $this->awaitsAnOutcome(PluginActFollowed::TheAct) => false,
            $subject instanceof APluginSource => $subject->takesKeys(),
            $subject instanceof APlugin && $this->act === ExtendingIt::Update => APluginSource::toUpdate($subject)->takesKeys(),
            default => false,
        };
    }

    /**
     * Every key named so far, one line each.
     *
     * @return list<ASignerAsShown>
     */
    public function keysAsNamed(): array
    {
        return new HowTheSignersRead()->these($this->keysNamed());
    }

    /** Every key named so far. */
    private function keysNamed(): TheSigners
    {
        return $this->signers ?? TheSigners::of();
    }

    /** Ask what installing from this source, with the keys it carries, would do; nothing while other work is followed. */
    private function rehearseInstallingFrom(APluginSource $source): void
    {
        if ($this->awaitsAnOutcome(PluginActFollowed::TheAct)) {
            return;
        }

        $this->letGoOfTheRehearsal();
        $this->act = ExtendingIt::Install;
        $this->subject = $source;
        $this->signers = $source->signers();

        $this->reported($this->putTheAct(
            fn(Stack $stack, Session $session): HowExtendingItIsGoing => $this->extending->rehearseInstalling($stack, $session, $source),
        ), PluginActFollowed::TheAct);
    }

    /** Rehearse the act in hand again, with these keys. */
    private function rehearseWith(TheSigners $signers): void
    {
        $subject = $this->subject;

        if ($subject instanceof APluginSource) {
            $this->rehearseInstallingFrom($subject->signedBy($signers));

            return;
        }

        if ($subject instanceof APlugin) {
            $this->rehearseUpdating($subject, $signers);
        }
    }

    /** Ask what updating this plugin, with these keys, would do. */
    private function rehearseUpdating(APlugin $plugin, TheSigners $signers): void
    {
        $this->letGoOfTheRehearsal();
        $this->act = ExtendingIt::Update;
        $this->subject = $plugin;
        $this->signers = $signers;

        $this->reported($this->putTheAct(
            fn(Stack $stack, Session $session): HowExtendingItIsGoing => $this->extending->rehearseUpdating($stack, $session, $plugin, $signers),
        ), PluginActFollowed::TheAct);
    }
}
