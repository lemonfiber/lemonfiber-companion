<?php

declare(strict_types=1);

namespace Modules\Kernel\Api;

/**
 * The forms the operator chose as the stack's active set; at least one.
 */
final readonly class TheFormsToSwitchTo
{
    private function __construct(private Forms $forms, private AnOffer $offer, private PluginLines $approved) {}

    /** These forms as the active set; none at all is refused. */
    public static function these(Form ...$forms): self
    {
        if ($forms === []) {
            throw SwitchNamesNoForm::atAll();
        }

        return new self(Forms::these(...$forms), AnOffer::none(), PluginLines::none());
    }

    /** The same forms, given to what the rehearsal offered under this name. */
    public function quoting(AnOffer $offer): self
    {
        return new self($this->forms, $offer, $this->approved);
    }

    /** The same forms, approving these shapes apart from the offer, each written `<shape>@<service>`. */
    public function approving(PluginLines $shapes): self
    {
        return new self($this->forms, $this->offer, $shapes);
    }

    /** The name the rehearsal gave the installs it offered, or none. */
    public function offer(): AnOffer
    {
        return $this->offer;
    }

    /** Every shape approved apart from the offer, or none. */
    public function approved(): PluginLines
    {
        return $this->approved;
    }

    public function forms(): Forms
    {
        return $this->forms;
    }
}
