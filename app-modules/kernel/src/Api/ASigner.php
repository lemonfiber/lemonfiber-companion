<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use Closure;

use function trim;

/**
 * Who the operator names as signing a plugin's images: a public key, pasted whole, or a keyless identity.
 *
 * Carried as typed. Whether a key is one the stack can read is the stack's to
 * say, and it refuses one it cannot in its own words.
 */
final readonly class ASigner
{
    private function __construct(private string $key, private string $issuer, private string $subject, private string $repository) {}

    /** A public key, as pasted; blank is refused. */
    public static function aKey(string $pem): self
    {
        if (trim($pem) === '') {
            throw ASignerSaysNothing::about('pem');
        }

        return new self(trim($pem), '', '', '');
    }

    /** A keyless identity, as the issuer, the subject and the source repository its certificate names; any blank is refused. */
    public static function anIdentity(string $issuer, string $subject, string $repository): self
    {
        foreach (['issuer' => $issuer, 'subject' => $subject, 'repository' => $repository] as $field => $said) {
            if (trim($said) === '') {
                throw ASignerSaysNothing::about($field);
            }
        }

        return new self('', trim($issuer), trim($subject), trim($repository));
    }

    /** Whether that names the same key, or the same identity. */
    public function is(self $other): bool
    {
        return $this->key === $other->key && $this->issuer === $other->issuer && $this->subject === $other->subject && $this->repository === $other->repository;
    }

    /**
     * The key, or the identity, handed to whichever is asked of it.
     *
     * @template T of object
     *
     * @param Closure(string): T         $key
     * @param Closure(string, string, string): T $identity
     *
     * @return T
     */
    public function either(Closure $key, Closure $identity): object
    {
        return $this->key === '' ? $identity($this->issuer, $this->subject, $this->repository) : $key($this->key);
    }
}
