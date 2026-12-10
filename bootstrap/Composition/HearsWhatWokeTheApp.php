<?php

declare(strict_types=1);

namespace Bootstrap\Composition;

use Illuminate\Console\Command;

use function is_string;

use Lemonfiber\Native\Wakes;
use Modules\Kernel\Api\StackId;
use Modules\Wayfinding\Api\HearingWhileAway;
use Override;

use function sprintf;

/** The console command a wake runs: the one stack a push woke the app for, or every stack where it named none. */
final class HearsWhatWokeTheApp extends Command
{
    /** @var string */
    #[Override]
    protected $description = 'Hear each stack the operator is signed in to, or the one a push woke the app for, and tell what it raised while the app was away';

    public function __construct()
    {
        $this->signature = sprintf('%s {--stack=}', Wakes::COMMAND);

        parent::__construct();
    }

    public function handle(HearingWhileAway $hearing): void
    {
        $woke = $this->option('stack');

        is_string($woke) && $woke !== '' ? $hearing->hearOnly(StackId::rememberedAs($woke)) : $hearing->hear();
    }
}
