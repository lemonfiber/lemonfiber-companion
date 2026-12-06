<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

/**
 * Who scored a release: a curator and the profile it parsed the release under with that profile's minimum and cutoff, a curator that named no such profile, or no curator at all.
 */
final readonly class WhoScoresIt
{
    private function __construct(private string $curator, private string $profile, private int $minimum, private int $cutoff) {}

    public static function profiled(string $curator, string $profile, int $minimum, int $cutoff): self
    {
        return new self($curator, $profile, $minimum, $cutoff);
    }

    public static function unprofiled(string $curator): self
    {
        return new self($curator, '', 0, 0);
    }

    public static function noCurator(): self
    {
        return new self('', '', 0, 0);
    }

    /**
     * @template TProfiled of object
     * @template TUnprofiled of object
     * @template TNobody of object
     *
     * @param Closure(string, string, int, int): TProfiled $profiled the curator, the profile, its minimum and its cutoff
     * @param Closure(string): TUnprofiled                 $unprofiled the curator
     * @param Closure(): TNobody                           $noCurator
     *
     * @return TProfiled|TUnprofiled|TNobody
     */
    public function either(Closure $profiled, Closure $unprofiled, Closure $noCurator): object
    {
        if ($this->curator === '') {
            return $noCurator();
        }

        return $this->profile === ''
            ? $unprofiled($this->curator)
            : $profiled($this->curator, $this->profile, $this->minimum, $this->cutoff);
    }
}
