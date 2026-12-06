<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

use function array_filter;

use Modules\Kernel\Api\AReleaseToExplain;
use Modules\Kernel\Api\KindOfTitle;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\TheScoreExplained;
use Modules\Operator\Internal\Presenters\HowTheScoreReads;
use Modules\Operator\Internal\ViewModels\AKindToExplainAsShown;
use Modules\Operator\Internal\ViewModels\TheScoreAsShown;
use Native\Mobile\Edge\NativeComponent;

use function sprintf;
use function trim;

/**
 * Asking how the curator filing a release's kind scores that release, from the quality sync's detail.
 *
 * The screen that uses it takes {@see \Modules\Kernel\Api\WatchingTheAutomations}
 * as a private `$automations` and {@see \Modules\Kernel\Api\SecureStorage} as a
 * private `$storage`.
 *
 * @phpstan-require-extends NativeComponent
 */
trait ExplainsAReleasesScore
{
    /** The release's title, as the operator typed it. */
    public string $release = '';

    /** Whether the release is a series or a film, by the wire's word. */
    public string $explainedAs = KindOfTitle::Series->value;

    /** The release's score, once asked. */
    public ?TheScoreAsShown $explained = null;

    /** Explain the release as a series or a film; any other word chooses nothing. */
    public function explainAs(string $word): void
    {
        $kind = KindOfTitle::tryFrom($word);

        if ($kind instanceof KindOfTitle && AReleaseToExplain::canBe($kind)) {
            $this->explainedAs = $kind->value;
            $this->explained = null;
        }
    }

    /** Whether a title is typed and a kind a release is explained as is chosen, so the score may be asked. */
    public function mayExplain(): bool
    {
        $kind = KindOfTitle::tryFrom($this->explainedAs);

        return trim($this->release) !== '' && $kind instanceof KindOfTitle && AReleaseToExplain::canBe($kind);
    }

    /** Ask the stack how the typed release scores; nothing is asked without a title. */
    public function explain(): void
    {
        if (! $this->mayExplain()) {
            return;
        }

        $release = AReleaseToExplain::of($this->release, KindOfTitle::from($this->explainedAs));
        $stack = $this->stack();
        $this->explained = $this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheScoreAsShown => $this->automations->explain($stack, $session, $release)->either(
                said: static fn(TheScoreExplained $explained): TheScoreAsShown => new HowTheScoreReads()->this($explained),
                met: $this->lettingGoIfRefused($stack, new HowTheScoreReads()->met(...)),
            ),
            notHeld: static fn(): TheScoreAsShown => new HowTheScoreReads()->signedOut(),
        );
    }

    /**
     * The kinds a release may be explained as, each with whether it is chosen.
     *
     * @return list<AKindToExplainAsShown>
     */
    public function kindsToExplainAs(): array
    {
        $kinds = [];

        foreach (array_filter(KindOfTitle::cases(), AReleaseToExplain::canBe(...)) as $kind) {
            $kinds[] = new AKindToExplainAsShown($kind->value, sprintf('automations.explain.as.%s', $kind->value), $kind->value === $this->explainedAs);
        }

        return $kinds;
    }
}
