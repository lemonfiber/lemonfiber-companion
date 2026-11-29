<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * Whether a title a member found is a film, a series, music, books, comics, an audiobook or a podcast, as the core's search names it.
 *
 * The wire's words, held to the contract by `EveryWireValueIsACaseTest`. A
 * search names a title by its id and this kind together, and asking for it or
 * reading its poster names both again.
 */
enum KindOfTitle: string
{
    /** A film. */
    case Film = 'movies';

    /** A series. */
    case Series = 'tv';

    /** An album or a whole artist. */
    case Music = 'music';

    /** A book, a whole author or a series of books. */
    case Books = 'books';

    /** A comic. */
    case Comics = 'comics';

    /** An audiobook. */
    case Audiobooks = 'audiobooks';

    /** A podcast. */
    case Podcasts = 'podcasts';
}
