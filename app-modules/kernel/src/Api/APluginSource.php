<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function trim;

/**
 * Where a plugin comes from, as the operator typed it or chose it from the stack's catalogue, with the keys the operator names for its images.
 *
 * One of three shapes, and the stack tells them apart rather than this app: a
 * name in the catalogue, a directory on the machine, or a git repository with
 * the branch, tag or commit after its last `@`. Whether it holds a plugin is
 * the stack's answer.
 *
 * **Keys only where the operator names the source.** A source typed, or the
 * one a plugin the catalogue did not sign was installed from, takes them; an
 * entry chosen from the catalogue, or a plugin it signed, is vouched for by the
 * catalogue and takes none.
 */
final readonly class APluginSource
{
    private function __construct(private string $said, private bool $takesKeys, private TheSigners $signers) {}

    /** What was typed, trimmed; blank is refused. */
    public static function typed(string $said): self
    {
        $trimmed = trim($said);

        if ($trimmed === '') {
            throw PluginSaysNothing::about('source');
        }

        return new self($trimmed, takesKeys: true, signers: TheSigners::of());
    }

    /** The entry chosen from the stack's catalogue, by the name it is installed by: the same source a typed name would be. */
    public static function listed(ACatalogueEntry $entry): self
    {
        return new self($entry->id(), takesKeys: false, signers: TheSigners::of());
    }

    /** The source an update of this plugin fetches again, which takes keys unless the catalogue signed it. */
    public static function toUpdate(APlugin $plugin): self
    {
        $source = self::typed($plugin->vouched()->source());

        return $plugin->vouched()->signed() === '' ? $source : new self($source->said, takesKeys: false, signers: TheSigners::of());
    }

    /** The same source, with these keys named for its images; keys for a source that takes none are refused. */
    public function signedBy(TheSigners $signers): self
    {
        if (! $this->takesKeys && $signers->count() > 0) {
            throw KeysAreTheCataloguesToName::for($this->said);
        }

        return new self($this->said, $this->takesKeys, $signers);
    }

    /** The source, as it is sent and shown. */
    public function said(): string
    {
        return $this->said;
    }

    /** Whether the operator may name the keys its images are signed with. */
    public function takesKeys(): bool
    {
        return $this->takesKeys;
    }

    /** Every key named for its images. */
    public function signers(): TheSigners
    {
        return $this->signers;
    }
}
