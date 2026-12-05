<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * One provider a subtitle finder offers: its name, whether it is in use, paid and needs an account, and where it stands.
 */
final readonly class ASubtitleProvider
{
    private function __construct(
        private string $name,
        private bool $inUse,
        private bool $paid,
        private bool $account,
        private HowAProviderStands $stands,
        private WhenItSays $until,
        private string $why,
    ) {}

    /** A provider that is working or off, which carries nothing more. */
    public static function standing(string $name, bool $inUse, bool $paid, bool $account, HowAProviderStands $stands): self
    {
        return new self($name, $inUse, $paid, $account, $stands, WhenItSays::unsaid(), '');
    }

    /** A provider rate-limited until then. */
    public static function rateLimited(string $name, bool $inUse, bool $paid, bool $account, Instant $until): self
    {
        return new self($name, $inUse, $paid, $account, HowAProviderStands::RateLimited, WhenItSays::at($until), '');
    }

    /** A provider unavailable or refused, for the reason the stack gave. */
    public static function because(string $name, bool $inUse, bool $paid, bool $account, HowAProviderStands $stands, string $why): self
    {
        return new self($name, $inUse, $paid, $account, $stands, WhenItSays::unsaid(), $why);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function inUse(): bool
    {
        return $this->inUse;
    }

    public function paid(): bool
    {
        return $this->paid;
    }

    public function needsAnAccount(): bool
    {
        return $this->account;
    }

    public function stands(): HowAProviderStands
    {
        return $this->stands;
    }

    /** Until when it is rate-limited; unsaid for any other state. */
    public function until(): WhenItSays
    {
        return $this->until;
    }

    /** Why it is unavailable or refused; empty for any other state. */
    public function why(): string
    {
        return $this->why;
    }
}
