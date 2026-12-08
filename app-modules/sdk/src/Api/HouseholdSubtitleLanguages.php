<?php

declare(strict_types=1);

namespace Modules\Sdk\Api;

use Lemonfiber\Sdk\Contract\Api;
use Lemonfiber\Sdk\Exception\ApiVersionMismatch;
use Lemonfiber\Sdk\Exception\CertificateWasRefused;
use Lemonfiber\Sdk\Exception\RequestFailed;
use Lemonfiber\Sdk\Exception\UnexpectedKind;
use Lemonfiber\Sdk\Exception\Unreachable;
use Lemonfiber\Sdk\Exception\UnreadableResponse;
use Modules\Kernel\Api\ListingSubtitleLanguages;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;
use Modules\Kernel\Api\WhatTheHouseReadsIn;
use Modules\Sdk\Internal\GatedClient;
use Modules\Sdk\Internal\WhatARefusalMeant;

/**
 * The one place this application asks a stack for the household's subtitle languages, as a member is offered them.
 */
final readonly class HouseholdSubtitleLanguages implements ListingSubtitleLanguages
{
    public function __construct(private Clients $clients) {}

    public function subtitleLanguagesOf(Stack $stack, Session $session): WhatTheHouseReadsIn
    {
        $client = GatedClient::of($this->clients, $stack, $session);

        try {
            return WhatTheHouseReadsIn::told(TheSubtitleLanguagesRead::in($client->read(Api::SUBTITLE_LANGUAGES_ENDPOINT)));
        } catch (CertificateWasRefused|RequestFailed $why) {
            return WhatTheHouseReadsIn::refused(WhatARefusalMeant::obstacle($why));
        } catch (ApiVersionMismatch|Unreachable|TheStackDoesNotOfferIt|UnreadableResponse|UnexpectedKind|SubtitleLanguagesAreUnreadable $why) {
            return WhatTheHouseReadsIn::refused($this->clients->whatStoodInTheWay($stack, $why));
        }
    }
}
