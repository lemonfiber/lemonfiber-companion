<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use function array_shift;
use function array_values;
use function implode;

use Modules\Kernel\Api\APlugin;
use Modules\Kernel\Api\APluginInstallAgreed;
use Modules\Kernel\Api\APluginProofAgreed;
use Modules\Kernel\Api\APluginRemovalAgreed;
use Modules\Kernel\Api\APluginSource;
use Modules\Kernel\Api\APluginUpdateAgreed;
use Modules\Kernel\Api\ARecipe;
use Modules\Kernel\Api\ARecipeRunAgreed;
use Modules\Kernel\Api\ExtendingTheStack;
use Modules\Kernel\Api\HowExtendingItIsGoing;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\KindOfObstacle;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\PluginLines;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\ThePluginCatalogue;
use Modules\Kernel\Api\ThePlugins;
use Modules\Kernel\Api\TheSigners;
use Modules\Kernel\Api\WhatWasFoundOfThePluginCatalogue;
use Modules\Kernel\Api\WhatWasFoundOfThePlugins;

use function sprintf;

use Tests\Support\TheWordCarriedOut;

/**
 * A stack that lists the plugins a test gave it, answers each act with the next answer in line, and remembers what it was asked.
 *
 * {@see AStackThatTakesItOff}'s sibling: the listing is answered at once, and
 * the rehearsal and the install are work to follow.
 *
 * Not `readonly`: what was asked is written when the asking happens.
 */
final class AStackThatExtendsItself implements ExtendingTheStack
{
    /** @var list<string> each thing asked, in order, as the method that was asked and what it was asked with */
    private array $asked = [];

    /** What every reading of the catalogue answers: by default, a stack that does not offer one. */
    private ?WhatWasFoundOfThePluginCatalogue $catalogue = null;

    /** How many times the catalogue was read, apart from what was asked, so a screen reading it beside its listing changes no other count. */
    private int $cataloguesRead = 0;

    /** @param list<HowExtendingItIsGoing> $answers */
    private function __construct(private readonly WhatWasFoundOfThePlugins $listing, private array $answers) {}

    /** A stack whose every listing is this one, answering the work with these, one per thing asked, and then with no outcome. */
    public static function listing(ThePlugins $plugins, HowExtendingItIsGoing ...$answers): self
    {
        return new self(WhatWasFoundOfThePlugins::found($plugins), array_values($answers));
    }

    /** A stack the operator could not reach, for the reason given, however it is asked. */
    public static function met(Obstacle $why): self
    {
        return new self(WhatWasFoundOfThePlugins::met($why), [HowExtendingItIsGoing::met($why), HowExtendingItIsGoing::met($why)]);
    }

    /** The same stack, whose every reading of the catalogue answers this. */
    public function cataloguing(ThePluginCatalogue $catalogue): self
    {
        $this->catalogue = WhatWasFoundOfThePluginCatalogue::found($catalogue);

        return $this;
    }

    /** @return list<string> */
    public function asked(): array
    {
        return $this->asked;
    }

    public function cataloguesRead(): int
    {
        return $this->cataloguesRead;
    }

    public function installedOn(Stack $stack, Session $session): WhatWasFoundOfThePlugins
    {
        $this->asked[] = 'list';

        return $this->listing;
    }

    public function catalogueOf(Stack $stack, Session $session): WhatWasFoundOfThePluginCatalogue
    {
        $this->cataloguesRead++;

        return $this->catalogue ?? $this->listing->either(
            found: static fn(): WhatWasFoundOfThePluginCatalogue => WhatWasFoundOfThePluginCatalogue::met(Obstacle::of(KindOfObstacle::NotOnThisStack)),
            met: static fn(Obstacle $why): WhatWasFoundOfThePluginCatalogue => WhatWasFoundOfThePluginCatalogue::met($why),
        );
    }

    public function rehearseInstalling(Stack $stack, Session $session, APluginSource $source): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('rehearse:%s%s', $source->said(), $this->keys($source->signers()));

        return $this->next();
    }

    public function install(Stack $stack, Session $session, APluginInstallAgreed $agreed): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('install:%s:%s:%s%s', $agreed->source()->said(), $agreed->agreement(), $this->joined($agreed->approved()), $this->keys($agreed->source()->signers()));

        return $this->next();
    }

    public function rehearseUpdating(Stack $stack, Session $session, APlugin $plugin, TheSigners $signers): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('rehearse update:%s:%s%s', $plugin->id(), $plugin->vouched()->source(), $this->keys($signers));

        return $this->next();
    }

    public function update(Stack $stack, Session $session, APluginUpdateAgreed $agreed): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('update:%s:%s:%s:%s%s', $agreed->plugin(), $agreed->source()->said(), $agreed->agreement(), $this->joined($agreed->approved()), $this->keys($agreed->source()->signers()));

        return $this->next();
    }

    public function rehearseRemoving(Stack $stack, Session $session, APlugin $plugin): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('rehearse removal:%s', $plugin->id());

        return $this->next();
    }

    public function remove(Stack $stack, Session $session, APluginRemovalAgreed $agreed): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('remove:%s:%s', $agreed->plugin(), $agreed->agreement());

        return $this->next();
    }

    public function readProving(Stack $stack, Session $session, APlugin $plugin): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('read proving:%s', $plugin->id());

        return $this->next();
    }

    public function prove(Stack $stack, Session $session, APluginProofAgreed $agreed): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('prove:%s:%s', $agreed->plugin(), $agreed->agreement());

        return $this->next();
    }

    public function rehearseRunning(Stack $stack, Session $session, APlugin $plugin, ARecipe $recipe): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('rehearse running:%s:%s', $plugin->id(), $recipe->id());

        return $this->next();
    }

    public function run(Stack $stack, Session $session, ARecipeRunAgreed $agreed): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('run:%s:%s:%s:%s', $agreed->plugin(), $agreed->recipe(), $agreed->agreement(), $this->joined($agreed->approved()));

        return $this->next();
    }

    public function whatBecameOf(Stack $stack, Session $session, Job $job): HowExtendingItIsGoing
    {
        $this->asked[] = sprintf('after:%s', $job->shown());

        return $this->next();
    }

    /** Every value approved, joined. */
    private function joined(PluginLines $approved): string
    {
        $listed = [];

        foreach ($approved as $approval) {
            $listed[] = $approval;
        }

        return implode(',', $listed);
    }

    /** The next answer in line, or the stack having no outcome once they have all been given. */
    private function next(): HowExtendingItIsGoing
    {
        return array_shift($this->answers) ?? HowExtendingItIsGoing::noOutcome();
    }

    /** The keys named, as ` signed by` each, or nothing where none is. */
    private function keys(TheSigners $signers): string
    {
        $named = '';

        foreach ($signers as $signer) {
            $named .= sprintf(' signed by %s', $signer->either(
                key: static fn(string $pem): TheWordCarriedOut => new TheWordCarriedOut($pem),
                identity: static fn(string $issuer, string $subject, string $repository): TheWordCarriedOut => new TheWordCarriedOut(sprintf('%s as %s in %s', $subject, $issuer, $repository)),
            )->said);
        }

        return $named;
    }
}
