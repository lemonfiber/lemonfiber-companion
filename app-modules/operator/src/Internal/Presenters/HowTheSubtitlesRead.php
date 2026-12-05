<?php

declare(strict_types=1);

namespace Modules\Operator\Internal\Presenters;

use Modules\Design\View\Tone;
use Modules\Kernel\Api\AFetch;
use Modules\Kernel\Api\ALanguageFetched;
use Modules\Kernel\Api\ASubtitledItem;
use Modules\Kernel\Api\ASubtitleProvider;
use Modules\Kernel\Api\HowAFetchWent;
use Modules\Kernel\Api\HowAProviderStands;
use Modules\Kernel\Api\Instant;
use Modules\Kernel\Api\Obstacle;
use Modules\Kernel\Api\SubtitleLanguages;
use Modules\Kernel\Api\TheSubtitleFinder;
use Modules\Kernel\Api\WhereTheFinderStands;
use Modules\Operator\Internal\ViewModels\AFetchAsShown;
use Modules\Operator\Internal\ViewModels\ALanguageFetchedAsShown;
use Modules\Operator\Internal\ViewModels\AMissingItemAsShown;
use Modules\Operator\Internal\ViewModels\AnItemAsShown;
use Modules\Operator\Internal\ViewModels\AProviderAsShown;
use Modules\Operator\Internal\ViewModels\HowTheReadingWent;
use Modules\Operator\Internal\ViewModels\TheSubtitlesAsShown;

use function sprintf;

/**
 * Turns the subtitle finder the stack answered into what the subtitle finder's screen draws.
 */
final readonly class HowTheSubtitlesRead
{
    /** This device no longer holds a session for that stack. */
    public function signedOut(): TheSubtitlesAsShown
    {
        return $this->without(HowTheReadingWent::theSessionEnded());
    }

    /** It did not answer, and this is what the operator met. */
    public function met(Obstacle $why): TheSubtitlesAsShown
    {
        return $this->without(HowTheReadingWent::somethingStopped($why));
    }

    /** The stack answered where its finder stands. */
    public function these(TheSubtitleFinder $finder, Instant $now): TheSubtitlesAsShown
    {
        $providers = [];

        foreach ($finder->providers() as $provider) {
            $providers[] = $this->provider($provider, $now);
        }

        $missing = [];

        foreach ($finder->missing() as $item) {
            $missing[] = new AMissingItemAsShown($this->item($item->item()), $this->languages($item->languages()));
        }

        $fetched = [];

        foreach ($finder->fetched() as $fetch) {
            $fetched[] = $this->fetch($fetch);
        }

        return new TheSubtitlesAsShown(
            HowTheReadingWent::itCameBack(),
            $finder->stands()->saidOnTheScreen(),
            $this->toneOf($finder->stands())->value,
            $finder->finder(),
            $this->languages($finder->languages()),
            $providers,
            $missing,
            HowTheAutomationsRead::proof($finder->proof(), $now),
            $fetched,
        );
    }

    /** The key a fetch for one item is asked by: how it is filed and the curator's id for it. */
    private function keyOf(ASubtitledItem $item): string
    {
        return sprintf('%s:%d', $item->filedAs()->value, $item->id());
    }

    private function without(HowTheReadingWent $went): TheSubtitlesAsShown
    {
        return new TheSubtitlesAsShown($went, '', Tone::Unknown->value, '', [], [], [], null, []);
    }

    private function toneOf(WhereTheFinderStands $stands): Tone
    {
        return match ($stands) {
            WhereTheFinderStands::Ready, WhereTheFinderStands::Complete => Tone::Fine,
            WhereTheFinderStands::Fetching => Tone::Working,
            WhereTheFinderStands::Unconfigured, WhereTheFinderStands::NoProfile, WhereTheFinderStands::Unproven => Tone::Attention,
            WhereTheFinderStands::Degraded => Tone::Trouble,
        };
    }

    private function provider(ASubtitleProvider $provider, Instant $now): AProviderAsShown
    {
        return new AProviderAsShown(
            $provider->name(),
            $provider->stands()->saidOnTheScreen(),
            $this->providerTone($provider->stands())->value,
            $provider->until()->either(
                at: static fn(Instant $then): AgoAsShown => AgoAsShown::until($then, $now),
                unsaid: static fn(): AgoAsShown => AgoAsShown::saysNothing(),
            ),
            $provider->why(),
            $provider->inUse(),
            $provider->paid(),
            $provider->needsAnAccount(),
        );
    }

    private function fetch(AFetch $fetch): AFetchAsShown
    {
        $languages = [];
        $placed = false;

        foreach ($fetch->found() as $language) {
            $languages[] = $this->language($language);
            $placed = $placed || $language->wasPlaced();
        }

        return new AFetchAsShown(
            $this->item($fetch->item()),
            $fetch->went() === HowAFetchWent::Fetched && ! $placed ? 'subtitles.fetch.none_placed' : $fetch->went()->saidOnTheScreen(),
            $this->fetchTone($fetch->went(), $placed)->value,
            $fetch->why(),
            $languages,
        );
    }

    private function providerTone(HowAProviderStands $stands): Tone
    {
        return match ($stands) {
            HowAProviderStands::Working => Tone::Fine,
            HowAProviderStands::Off => Tone::Quiet,
            HowAProviderStands::RateLimited => Tone::Attention,
            HowAProviderStands::Unavailable, HowAProviderStands::Refused => Tone::Trouble,
        };
    }

    private function fetchTone(HowAFetchWent $went, bool $placed): Tone
    {
        return match ($went) {
            HowAFetchWent::Fetched => $placed ? Tone::Fine : Tone::Attention,
            HowAFetchWent::Rehearsed => Tone::Quiet,
            HowAFetchWent::Unanswered => Tone::Trouble,
        };
    }

    /**
     * The languages as the stack listed them, collected by hand: the list holds them in its order, so there are no keys to keep or drop.
     *
     * @return list<string>
     */
    private function languages(SubtitleLanguages $languages): array
    {
        $listed = [];

        foreach ($languages as $language) {
            $listed[] = $language;
        }

        return $listed;
    }

    private function language(ALanguageFetched $language): ALanguageFetchedAsShown
    {
        return new ALanguageFetchedAsShown($language->language(), $language->wasPlaced(), $language->file(), $language->provider(), $language->why());
    }

    private function item(ASubtitledItem $item): AnItemAsShown
    {
        $key = $this->keyOf($item);

        return $item->either(
            whole: static fn(): AnItemAsShown => new AnItemAsShown($key, sprintf('subtitles.item.%s', $item->filedAs()->value), $item->filedAs()->value, $item->id(), 0, 0),
            episode: static fn(int $season, int $episode): AnItemAsShown => new AnItemAsShown($key, sprintf('subtitles.item.%s_episode', $item->filedAs()->value), $item->filedAs()->value, $item->id(), $season, $episode),
        );
    }
}
