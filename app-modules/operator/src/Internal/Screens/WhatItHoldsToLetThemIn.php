<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Screens;

use Closure;
use Modules\Connection\Api\LetsGoOfARefusedSession;
use Modules\Design\Api\WritesItsTaps;
use Modules\Kernel\Api\ACredentialGrant;
use Modules\Kernel\Api\ACredentialRevoke;
use Modules\Kernel\Api\ACredentialRevokeAgreed;
use Modules\Kernel\Api\ARefusalInItsWords;
use Modules\Kernel\Api\Clock;
use Modules\Kernel\Api\Concealed;
use Modules\Kernel\Api\EndingACredentialGrant;
use Modules\Kernel\Api\FollowingWhatIsPlaying;
use Modules\Kernel\Api\HearingTheJobs;
use Modules\Kernel\Api\ItsContent;
use Modules\Kernel\Api\Job;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\ReplacingTheInternalCertificate;
use Modules\Kernel\Api\Safekeeping;
use Modules\Kernel\Api\SecureStorage;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheAppsSettings;
use Modules\Kernel\Api\TheCredentialsHeld;
use Modules\Kernel\Api\WhatARevokeCameTo;
use Modules\Kernel\Api\WhatBecameOfTheWork;
use Modules\Kernel\Api\WhatItShowsDoes;
use Modules\Kernel\Api\WhyTheWorkEnded;
use Modules\Operator\Internal\AwaitsAnOutcome;
use Modules\Operator\Internal\CredentialsFollowed;
use Modules\Operator\Internal\FollowsAJob;
use Modules\Operator\Internal\NamesTheWordsItDraws;
use Modules\Operator\Internal\OffersTheAppsSettings;
use Modules\Operator\Internal\Presenters\HowACredentialRevokeReads;
use Modules\Operator\Internal\Presenters\HowAReplacementReads;
use Modules\Operator\Internal\Presenters\HowTheCredentialsRead;
use Modules\Operator\Internal\ReplacesTheInternalCertificate;
use Modules\Operator\Internal\ViewModels\TheCredentialRevokeTurnedOutToBe;
use Modules\Operator\Internal\ViewModels\TheCredentialsTurnedOutToBe;
use Modules\Operator\Internal\ViewModels\TheReplacementTurnedOutToBe;
use Modules\Wayfinding\Api\Screens\AsksTheStackAgain;
use Modules\Wayfinding\Api\Screens\DrawsItsTemplate;
use Modules\Wayfinding\Api\TheWayAround;
use Modules\Wayfinding\Api\WhatItListensWith;
use Native\Mobile\Attributes\Lazy;
use Native\Mobile\Edge\NativeComponent;
use UnitEnum;

/**
 * The credentials a stack holds to let services in, each with the grants of it to third-party plugins, ending a grant, and replacing the media server's internal certificate.
 *
 * Each state is drawn in its own words, so a stale credential, an invalid one
 * and one mid-rotation are three different rows. A credential nothing uses
 * says so. What the store protects against, and what it does not, closes the
 * list.
 *
 * **It sets, changes and shows no value.** None reaches this app, and a
 * credential's value is set at the machine. A grant is ended by reading what
 * ending it would restart first, and the yes carries the offer that reading
 * named; the answer replaces what was read. The media server's internal
 * certificate is replaced the same way, through
 * {@see ReplacesTheInternalCertificate}: the core makes it on the machine,
 * and it is not the certificate this app pinned for the stack.
 *
 * `Concealed` for the reason every stack-facing screen here is.
 */
#[Lazy]
#[Concealed]
#[ItsContent(WhatItShowsDoes::ChangesOnItsOwn)]
final class WhatItHoldsToLetThemIn extends NativeComponent implements AwaitsAnOutcome
{
    use NamesTheWordsItDraws;
    use WritesItsTaps;
    use ReplacesTheInternalCertificate;
    use AsksTheStackAgain;
    use OffersTheAppsSettings;
    use LetsGoOfARefusedSession;
    use DrawsItsTemplate;
    /** @use FollowsAJob<TheCredentialRevokeTurnedOutToBe|TheReplacementTurnedOutToBe> */
    use FollowsAJob, FindsItsWayAround {
        FollowsAJob::letGoOfWhatElseItHears insteadof FindsItsWayAround;
    }

    public const string TEMPLATE = 'operator::what-it-holds-to-let-them-in';

    /** Every credential and grant, as last read or as ending a grant answered. */
    public ?TheCredentialsHeld $held = null;

    /** The grant being ended, while one is. */
    public ?ACredentialGrant $revoking = null;

    /** What the stack read of ending it, which is what a yes agrees to. */
    public ?ACredentialRevoke $reading = null;

    public function __construct(
        private readonly Safekeeping $safekeeping,
        private readonly EndingACredentialGrant $ending,
        protected readonly ReplacingTheInternalCertificate $replacingIt,
        protected readonly FollowingWhatIsPlaying $playing,
        private readonly Clock $clock,
        private readonly SecureStorage $storage,
        protected readonly TheWayAround $around,
        protected readonly TheAppsSettings $settings,
        protected readonly WhatItListensWith $listening,
        protected readonly HearingTheJobs $hearingTheJobs,
    ) {}

    /** What came back, after where ending a grant or replacing the certificate has got to; the machine is asked only where nothing it said is held. */
    public function answer(): TheCredentialsTurnedOutToBe
    {
        $this->howItIsGoing();
        $this->howTheReplacementGoes();

        return $this->ask();
    }

    /** Ask what ending the grant at that place would do; anywhere else, or while work runs, nothing is asked. */
    public function revoke(int $which): void
    {
        $grant = $this->theGrantAt($which);

        if ($this->awaitsAnOutcome() || ! $grant instanceof ACredentialGrant) {
            return;
        }

        $this->backToTheCredentials();
        $this->revoking = $grant;
        $this->reported($this->put(fn(Stack $stack, Session $session): WhatBecameOfTheWork => $this->ending->read($stack, $session, $grant)), CredentialsFollowed::TheRevoke);
    }

    /** End the grant the reading on the screen described; anywhere else, nothing is sent. */
    public function agree(): void
    {
        $grant = $this->revoking;
        $reading = $this->reading;

        if (! $grant instanceof ACredentialGrant || ! $reading instanceof ACredentialRevoke || ! $reading->readsARevokeOf($grant)) {
            return;
        }

        $agreed = ACredentialRevokeAgreed::after($reading, $grant);
        $this->reading = null;
        $this->forget(CredentialsFollowed::TheRevoke);
        $this->reported($this->put(fn(Stack $stack, Session $session): WhatBecameOfTheWork => $this->ending->end($stack, $session, $agreed)), CredentialsFollowed::TheRevoke);
    }

    /** Read the credentials and grants again, because the operator said so. */
    public function again(): void
    {
        $this->held = null;
    }

    /** Leave ending a grant or replacing the certificate, back to the list as last read. */
    public function backToTheCredentials(): void
    {
        $this->revoking = null;
        $this->reading = null;
        $this->forget(CredentialsFollowed::TheRevoke);
        $this->leaveTheReplacement();
    }

    /** Where ending a grant has got to, asked once per frame. */
    public function howItIsGoing(): TheCredentialRevokeTurnedOutToBe
    {
        $report = $this->whatBecameOfTheJob(CredentialsFollowed::TheRevoke);

        return $report instanceof TheCredentialRevokeTurnedOutToBe ? $report : new HowACredentialRevokeReads()->notAsked();
    }

    protected function whatBecameOfIt(Stack $stack, Session $session, Job $job, UnitEnum $for): TheCredentialRevokeTurnedOutToBe|TheReplacementTurnedOutToBe
    {
        return match (CredentialsFollowed::asked($for)) {
            CredentialsFollowed::TheRevoke => $this->shown($this->ending->whatBecameOf($stack, $session, $job), $stack),
            CredentialsFollowed::TheReplacement => $this->whatTheReplacementCameTo($stack, $session, $job),
        };
    }

    protected function whileNothingIsFollowed(UnitEnum $for): TheCredentialRevokeTurnedOutToBe|TheReplacementTurnedOutToBe
    {
        return match (CredentialsFollowed::asked($for)) {
            CredentialsFollowed::TheRevoke => new HowACredentialRevokeReads()->notAsked(),
            CredentialsFollowed::TheReplacement => new HowAReplacementReads()->notAsked(),
        };
    }

    protected function withoutASession(UnitEnum $for): TheCredentialRevokeTurnedOutToBe|TheReplacementTurnedOutToBe
    {
        return match (CredentialsFollowed::asked($for)) {
            CredentialsFollowed::TheRevoke => new HowACredentialRevokeReads()->signedOut(),
            CredentialsFollowed::TheReplacement => new HowAReplacementReads()->signedOut(),
        };
    }

    /** The grant at that place among those last read, or none. */
    private function theGrantAt(int $which): ?ACredentialGrant
    {
        $found = null;

        foreach ($this->held instanceof TheCredentialsHeld ? $this->held->grants() : [] as $at => $grant) {
            $found = $at === $which ? $grant : $found;
        }

        return $found;
    }

    /** Resume the session, ask the machine, and flatten what came back. */
    private function ask(): TheCredentialsTurnedOutToBe
    {
        $stack = $this->stack();

        return $this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheCredentialsTurnedOutToBe => $this->asked($stack, $session),
            notHeld: static fn(): TheCredentialsTurnedOutToBe => new HowTheCredentialsRead()->signedOut(),
        );
    }

    /** What the machine said it holds, or what the operator met instead; what ending a grant answered stands for it. */
    private function asked(Stack $stack, Session $session): TheCredentialsTurnedOutToBe
    {
        $held = $this->held;

        if ($held instanceof TheCredentialsHeld) {
            return new HowTheCredentialsRead()->these($held, $this->clock->now());
        }

        return $this->safekeeping->heldOn($stack, $session)->either(
            found: function (TheCredentialsHeld $held): TheCredentialsTurnedOutToBe {
                $this->held = $held;

                return new HowTheCredentialsRead()->these($held, $this->clock->now());
            },
            met: $this->lettingGoIfRefused($stack, new HowTheCredentialsRead()->met(...)),
        );
    }

    /**
     * One act put to the stack, with the session this device holds for it.
     *
     * @param Closure(Stack, Session): WhatBecameOfTheWork<WhatARevokeCameTo> $asking
     */
    private function put(Closure $asking): TheCredentialRevokeTurnedOutToBe
    {
        $stack = $this->stack();

        return $this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheCredentialRevokeTurnedOutToBe => $this->shown($asking($stack, $session), $stack),
            notHeld: static fn(): TheCredentialRevokeTurnedOutToBe => new HowACredentialRevokeReads()->signedOut(),
        );
    }

    /**
     * What the stack said, as the screen draws it, holding what to follow or to agree to.
     *
     * Every answer carries the credentials and grants as they stand, which
     * replace what was read. A refusal reads them again, so a grant already
     * ended is drawn as gone.
     *
     * @param WhatBecameOfTheWork<WhatARevokeCameTo> $became
     */
    private function shown(WhatBecameOfTheWork $became, Stack $stack): TheCredentialRevokeTurnedOutToBe
    {
        return $became->either(
            underway: function (Job $job): TheCredentialRevokeTurnedOutToBe {
                $this->follow($job, CredentialsFollowed::TheRevoke);

                return new HowACredentialRevokeReads()->running();
            },
            answered: function (WhatARevokeCameTo $came): TheCredentialRevokeTurnedOutToBe {
                $this->held = $came->held();
                $this->reading = $came->revoke();

                return new HowACredentialRevokeReads()->answered($came, $this->clock->now());
            },
            ended: static fn(?WhyTheWorkEnded $why): TheCredentialRevokeTurnedOutToBe => new HowACredentialRevokeReads()->ended($why),
            refused: function (ARefusalInItsWords $why): TheCredentialRevokeTurnedOutToBe {
                $this->held = null;

                return new HowACredentialRevokeReads()->refused($why);
            },
            met: function (Obstacle $why) use ($stack): TheCredentialRevokeTurnedOutToBe {
                $this->letGoOfTheSession($why, $stack);

                return new HowACredentialRevokeReads()->met($why);
            },
        );
    }
}
