<?php

declare(strict_types=1);

namespace Tests\Support\Fakes;

use Modules\Kernel\Api\ACodeADeviceShows;
use Modules\Kernel\Api\HowLettingADeviceInWent;
use Modules\Kernel\Api\LettingADeviceIn;
use Modules\Kernel\Api\Session;
use Modules\Kernel\Api\Stack;

/**
 * A house answering every code as a test says, and remembering each code it was sent.
 */
final class AHouseThatLetsDevicesIn implements LettingADeviceIn
{
    /** @var list<string> */
    private array $sent = [];

    private function __construct(private readonly HowLettingADeviceInWent $answer) {}

    /** A house answering every code this way. */
    public static function answering(HowLettingADeviceInWent $answer): self
    {
        return new self($answer);
    }

    public function letIn(Stack $stack, Session $session, ACodeADeviceShows $code): HowLettingADeviceInWent
    {
        $this->sent[] = $code->sent();

        return $this->answer;
    }

    /** @return list<string> */
    public function sent(): array
    {
        return $this->sent;
    }
}
