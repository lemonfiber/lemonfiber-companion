<?php

declare(strict_types=1);

namespace Modules\Operator\Internal;

/**
 * A word an operator's screen draws that the stack's glossary explains, as
 * the screen draws it.
 *
 * The cases are the words the screens draw, each a term of the contract's
 * list of what needs explaining:
 * `tests/Templates/EveryWordAnOperatorReadsIsExplainedTest.php` reads each
 * screen's lines and refuses a screen whose bar names other words than it
 * draws, and a case no screen names.
 */
enum AGlossedWord: string
{
    case Certificate = 'certificate';
    case Compose = 'compose';
    case Config = 'config';
    case Configuration = 'configuration';
    case Container = 'container';
    case Containers = 'containers';
    case Curator = 'curator';
    case CustomFormat = 'custom format';
    case DownloadClient = 'download client';
    case Engine = 'engine';
    case Grab = 'grab';
    case Hardlink = 'hardlink';
    case Image = 'image';
    case Indexer = 'indexer';
    case Indexers = 'indexers';
    case MediaServer = 'media server';
    case Plugin = 'plugin';
    case Port = 'port';
    case Quality = 'quality';
    case Seed = 'seed';
    case Seeding = 'seeding';
    case Transcode = 'transcode';
    case Transcoding = 'transcoding';
    case Upstream = 'upstream';
}
