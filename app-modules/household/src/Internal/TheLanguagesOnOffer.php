<?php

declare(strict_types=1);

namespace Modules\Household\Internal;

use Modules\Connection\Api\LetsGoOfARefusedSession;
use Modules\Household\Internal\Presenters\HowTheirLanguagesRead;
use Modules\Household\Internal\ViewModels\TheirLanguagesAsShown;
use Modules\Kernel\Api\ListingSubtitleLanguages;
use Modules\Kernel\Api\SecureStorage;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\TheHousesSubtitleLanguages;
use Modules\Watching\Api\KeepingTheirLanguages;

/**
 * Profile's languages: what the member chose on this phone, and the house's subtitle languages to choose from, asked with their session.
 *
 * Where the house does not say, the chosen language is still drawn, and a
 * session the stack refused is let go of here, where the refusal is in hand.
 */
final readonly class TheLanguagesOnOffer
{
    use LetsGoOfARefusedSession;

    public function __construct(
        private SecureStorage $storage,
        private ListingSubtitleLanguages $house,
        private KeepingTheirLanguages $kept,
    ) {}

    public function on(Stack $stack): TheirLanguagesAsShown
    {
        $chosen = $this->kept->chosenOn($stack->id());
        $shown = new HowTheirLanguagesRead();

        return $this->storage->resume($stack->id())->either(
            held: fn(Session $session): TheirLanguagesAsShown => $this->house->subtitleLanguagesOf($stack, $session)->either(
                told: static fn(TheHousesSubtitleLanguages $offered): TheirLanguagesAsShown => $shown->chosen($chosen, $offered),
                refused: $this->lettingGoIfRefused($stack, static fn(): TheirLanguagesAsShown => $shown->unread($chosen)),
            ),
            notHeld: static fn(): TheirLanguagesAsShown => $shown->unread($chosen),
        );
    }
}
