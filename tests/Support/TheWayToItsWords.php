<?php

declare(strict_types=1);

namespace Tests\Support;

use function array_merge;
use function is_array;
use function is_string;

use Native\Mobile\Edge\NativeComponent;

/** The control in a screen's bar that opens the words the screen draws, as the device is handed it. */
final readonly class TheWayToItsWords
{
    /** The node type a bar's control arrives as. */
    private const string A_BARS_CONTROL = 'top_bar_action';

    /**
     * Each such control's label and where it goes, in the order drawn.
     *
     * @return list<array{label: string, url: string}>
     */
    public static function on(NativeComponent $screen): array
    {
        return self::under(WhatTheDeviceWouldDraw::tree($screen));
    }

    /**
     * @param array<array-key, mixed> $node
     *
     * @return list<array{label: string, url: string}>
     */
    private static function under(array $node): array
    {
        $found = ($node['type'] ?? null) === self::A_BARS_CONTROL ? [self::said(is_array($node['props'] ?? null) ? $node['props'] : [])] : [];

        foreach (is_array($node['children'] ?? null) ? $node['children'] : [] as $child) {
            $found = array_merge($found, is_array($child) ? self::under($child) : []);
        }

        return $found;
    }

    /**
     * @param array<array-key, mixed> $props
     *
     * @return array{label: string, url: string}
     */
    private static function said(array $props): array
    {
        return [
            'label' => is_string($props['label'] ?? null) ? $props['label'] : '',
            'url' => is_string($props['url'] ?? null) ? $props['url'] : '',
        ];
    }
}
