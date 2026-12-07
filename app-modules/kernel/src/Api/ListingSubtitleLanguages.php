<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Asking a stack for the household's subtitle languages, by name, as a member is offered them.
 */
interface ListingSubtitleLanguages
{
    public function subtitleLanguagesOf(Stack $stack, Session $session): WhatTheHouseReadsIn;
}
