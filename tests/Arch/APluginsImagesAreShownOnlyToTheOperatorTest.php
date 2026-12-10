<?php

declare(strict_types=1);

use Tests\Support\Tree;

/** What a household file would have to name to draw a plugin's images. */
const WHAT_DRAWS_A_PLUGINS_IMAGES = [
    '->images()',
    'ImageVouchedFor',
    'ImagesVouchedFor',
    'ImageIsVouchedFor',
    'plugins.image',
    'the-plugin',
];

it('draws no plugin\'s images on any screen a member is shown', function (): void {
    $household = array_values(array_filter(
        Tree::filesUnder(Tree::at('app-modules/household'), '.php'),
        static fn(string $file): bool => ! str_contains($file, '/tests/'),
    ));

    expect($household)->not->toBe([]);

    foreach ($household as $file) {
        $said = (string) file_get_contents($file);

        foreach (WHAT_DRAWS_A_PLUGINS_IMAGES as $naming) {
            expect($said)->not->toContain($naming, sprintf('%s names %s: a plugin\'s images are shown to the operator alone.', $file, $naming));
        }
    }
});
