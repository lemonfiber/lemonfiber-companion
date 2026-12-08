<?php

declare(strict_types=1);

namespace Lemonfiber\Companion\PHPStan\Rules\OneHome;

use function array_keys;

use Bootstrap\Composition\NativePHP\TheHarnessInstead;
use Bootstrap\Composition\NativePHP\TheTheme;
use Lemonfiber\Native\Link;
use Modules\Device\Api\NotifyingWithinACap;
use Modules\Device\Api\SystemEntropy;
use Modules\Dx\Api\AStandInStack;
use Modules\Dx\Internal\WhatAStackWouldSay;
use Modules\Dx\Internal\WhatTheContractDeclares;
use Modules\Dx\Internal\WhatTheWireWouldAnswer;
use Modules\Household\Internal\Presenters\HowAShelfReads;
use Modules\Household\Internal\Presenters\HowTheGuideReads;
use Modules\Kernel\Api\AMomentAsWritten;
use Modules\Kernel\Api\APushName;
use Modules\Kernel\Api\ARatio;
use Modules\Kernel\Api\AtAGlance;
use Modules\Kernel\Api\AWakeFingerprint;
use Modules\Kernel\Api\HowFarADownloadIs;
use Modules\Kernel\Api\Nonce;
use Modules\Kernel\Api\ReadIn;
use Modules\News\Internal\TheNewsAsKept;
use Modules\Operator\Internal\Presenters\HowTheCopyRunningReads;
use Modules\Sdk\Api\WhatTheStackSaidOfItself;
use Modules\Sdk\Internal\WhatARefusalMeant;
use Modules\Vault\Api\PlatformWorkLeftRunning;

use function sprintf;

use Tests\Support\Fakes\AStoreOnAHandset;
use Tests\Support\WhatAReaderNames;
use Tests\Support\WhatTheDeviceWouldDraw;
use Tests\Support\WhatTheReadersRead;
use Tests\Support\WhereAnExpressionPoints;

/**
 * D9 — the constants whose value matches another's without being the same
 * decision, each with what it means.
 *
 * Most are coincidences: four is the years between leap years and the
 * characters in a group read at a glance, and neither changes with the other.
 * The rest are kept apart on purpose. A stand-in speaks the wire the way a
 * stack does, a double speaks for a native half, and the native half's words
 * are the bridge's to read: one home would have the reader and what it reads
 * agree by construction, so a mistake in one would be copied into the other
 * and every test would pass.
 *
 * `TheExemptionsOnlyShrinkTest` refuses an entry naming a constant nothing
 * declares, and one that does not say what it means.
 */
final readonly class Coincidences
{
    /** @var array<class-string, array<string, string>> by class, each constant and what it means */
    public const array OF = [
        SystemEntropy::class => ['BYTES' => 'the bytes of randomness a nonce is drawn from'],
        Nonce::class => ['SHORTEST' => 'the fewest characters a nonce may have'],
        HowTheGuideReads::class => ['POINTS_PER_MINUTE' => 'how wide a minute of the live TV guide is drawn, in points'],
        AStandInStack::class => ['IS_ANSWERING' => 'the status a working stand-in answers with, written as a stack writes it'],
        TheHarnessInstead::class => ['THE_ROUTE_IS_THERE' => 'the status a suite is answered with for a route that names a screen'],
        WhatAStackWouldSay::class => ['A_NUMBER' => 'the integer a stand-in payload is given'],
        WhatTheWireWouldAnswer::class => ['A_FEW_LINES' => 'the lines a stand-in scrollback holds'],
        WhatTheContractDeclares::class => ['EACH' => 'how a path names each entry of a list'],
        WhatARefusalMeant::class => ['A_REFUSAL' => 'the first status that is a refusal'],
        AMomentAsWritten::class => [
            'LEAP_EVERY' => 'the years between leap years',
            'LAST_SECOND' => 'the highest second a timestamp may write, a leap second included',
        ],
        ARatio::class => ['HUNDREDTHS' => 'the hundredths in a ratio of one'],
        WhatTheStackSaidOfItself::class => ['BUNDLED' => 'the word the stack read writes for the stack this build ships, which a setting\'s `bundled` origin only shares a word with'],
        ReadIn::class => ['NOTHING' => 'the word this phone keeps a choice of no subtitles under, which the other closed sets saying none only share a word with'],
        TheNewsAsKept::class => ['OFF' => 'the key this phone keeps the kinds of news switched off under, which the queue read\'s healing switch only shares a word with'],
        PlatformWorkLeftRunning::class => ['JOB_UNDER' => 'the key this phone keeps the job left running under, which the watcher read\'s `job` key only shares a word with'],
        APushName::class => ['PHONE' => 'the name this phone registers a push endpoint under where its key\'s name holds nothing a stack accepts, which the notify read\'s `phone` field only shares a word with'],
        HowAShelfReads::class => ['NEW_IN_THE_HOUSE' => 'the newest holdings the first row of a member\'s shelf shows'],
        HowFarADownloadIs::class => ['ALL_OF_IT' => 'the percentage a finished download has reached'],
        HowTheCopyRunningReads::class => ['ALL_WRITTEN' => 'the percentage a backup or restore has written once it has written all of it'],
        NotifyingWithinACap::class => ['AT_MOST' => 'how many notifications one stack may raise within a minute'],
        AtAGlance::class => ['MIXED_BY' => 'the hash a fingerprint is mixed by before it is read at a glance'],
        AWakeFingerprint::class => ['DIGITS' => 'the hexadecimal digits of a push endpoint\'s SHA-256 a stack names it by, which the base hexadecimal is read in only shares a number with'],
        Link::class => ['UNREACHABLE' => "the native half's word for no network"],
        AStoreOnAHandset::class => [
            'THE_NARROWEST' => 'what the double of the native store answers a word it does not know with, spelled apart from the bridge it stands behind',
            'WHENEVER_THE_APP_RUNS' => "what the double of Android's store grants every value, spelled apart from the bridge it stands behind",
        ],
        WhatAReaderNames::class => ['SETTLING' => "the passes before a method's local names settle"],
        WhatTheReadersRead::class => ['THE_MOST_PASSES' => 'the passes before reading the readers gives up'],
        WhatTheDeviceWouldDraw::class => [
            'SAID' => "the prop EDGE carries a node's words on",
            'LABELLED' => "the prop EDGE carries a control's words on",
        ],
        WhereAnExpressionPoints::class => ['PAYLOAD' => 'the property an SDK envelope carries its payload on'],
        TheTheme::class => ['THE_FACE_WHERE_NONE_IS_NAMED' => "mobile-ui's alias for the face a text that names none is set in"],
    ];

    /**
     * Every listed constant, as `Class::NAME`.
     *
     * @return list<string>
     */
    public static function named(): array
    {
        $named = [];

        foreach (self::OF as $class => $constants) {
            foreach (array_keys($constants) as $constant) {
                $named[] = sprintf('%s::%s', $class, $constant);
            }
        }

        return $named;
    }
}
