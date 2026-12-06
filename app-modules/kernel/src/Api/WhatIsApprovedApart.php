<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

use function in_array;

/**
 * Every approval an install asks apart from its offer, with each service among them that takes a privileged shape.
 *
 * Agreeing to the offer approves none of them. The app approves the shapes,
 * each on its own, and no other line an install may ask.
 */
final readonly class WhatIsApprovedApart
{
    private function __construct(private TheShapesTaken $taking, private PluginLines $approvals) {}

    /** Nothing asked apart from the offer. */
    public static function nothing(): self
    {
        return new self(TheShapesTaken::these(), PluginLines::none());
    }

    /** Each service taking a shape, and every approval asked, in the stack's order. */
    public static function of(TheShapesTaken $taking, PluginLines $approvals): self
    {
        return new self($taking, $approvals);
    }

    /** Each service taking a privileged shape. */
    public function taking(): TheShapesTaken
    {
        return $this->taking;
    }

    /** Whether some approval it asks is one no shape among these is approved by, which only the terminal gives. */
    public function asksBeyondTheShapes(): bool
    {
        $shapes = [...$this->taking->approvals()];

        foreach ($this->approvals as $approval) {
            if (! in_array($approval, $shapes, strict: true)) {
                return true;
            }
        }

        return false;
    }

    /** These and then those, in order. */
    public function and(self $those): self
    {
        return new self(
            TheShapesTaken::these(...$this->taking, ...$those->taking),
            PluginLines::under('approvals', ...$this->approvals, ...$those->approvals),
        );
    }
}
