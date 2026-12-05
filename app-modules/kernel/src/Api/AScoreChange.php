<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * One custom format's score in one profile, as a sync would change it, from the score it had or from none.
 */
final readonly class AScoreChange
{
    private function __construct(private string $profile, private string $format, private ?int $from, private int $to) {}

    public static function scored(string $profile, string $format, int $from, int $to): self
    {
        return new self($profile, $format, $from, $to);
    }

    /** A format the profile gave no score before. */
    public static function unscored(string $profile, string $format, int $to): self
    {
        return new self($profile, $format, null, $to);
    }

    public function profile(): string
    {
        return $this->profile;
    }

    public function format(): string
    {
        return $this->format;
    }

    /**
     * The score it had, or that it had none.
     *
     * @template TWas of object
     * @template TNone of object
     *
     * @param Closure(int): TWas $was
     * @param Closure(): TNone   $unscored
     *
     * @return TWas|TNone
     */
    public function from(Closure $was, Closure $unscored): object
    {
        return $this->from === null ? $unscored() : $was($this->from);
    }

    public function to(): int
    {
        return $this->to;
    }
}
