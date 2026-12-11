<?php

declare(strict_types=1);

namespace Modules\Design\Tests\Internal;

use function expect;
use function it;

use Modules\Design\Internal\Contrast;

use function round;

it('measures contrast as WCAG does', function (): void {
    expect(Contrast::between('#000000', '#FFFFFF'))->toBe(21.0)
        ->and(Contrast::between('#FFFFFF', '#000000'))->toBe(21.0)
        ->and(round(Contrast::between('#767676', '#FFFFFF'), 2))->toBe(4.54)
        ->and(round(Contrast::between('#777777', '#FFFFFF'), 2))->toBe(4.48)
        ->and(round(Contrast::between('#FF0000', '#FFFFFF'), 2))->toBe(4.0)
        ->and(round(Contrast::between('#0000FF', '#FFFFFF'), 2))->toBe(8.59)
        ->and(round(Contrast::between('#0A0A0A', '#FFFFFF'), 2))->toBe(19.8)
        ->and(Contrast::between('#F0C419', '#F0C419'))->toBe(1.0);
});
