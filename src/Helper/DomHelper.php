<?php

namespace Wexample\PhpHtml\Helper;

use function htmlspecialchars;
use function implode;
use function is_null;
use function preg_replace;
use function trim;

use Wexample\Helpers\Helper\TextHelper;

class DomHelper
{
    public const TAG_DIV = 'div';

    public const TAG_SPAN = 'span';

    public const TAG_LINK = 'link';

    public const TAG_ALLOWS_AUTO_CLOSING = [
        'div' => false,
        'span' => false,
    ];

    /**
     * Values are escaped: an attribute may carry json or text typed by
     * someone, and a quote in it would close the attribute.
     */
    public static function buildTagAttributes(array $attributes): string
    {
        $output = [];

        foreach ($attributes as $key => $value) {
            if (null !== $value) {
                $output[] = $key . '="' . htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
            }
        }

        return implode(' ', $output);
    }

    public static function buildTag(
        string $tagName,
        array $attributes = [],
        string $body = '',
        ?bool $allowSingleTag = null
    ): string {
        $output = '<' . $tagName;

        $outputAttributes = static::buildTagAttributes($attributes);
        $output .= $outputAttributes ? ' ' . $outputAttributes : '';

        if (is_null($allowSingleTag)) {
            $allowSingleTag = static::TAG_ALLOWS_AUTO_CLOSING[$tagName] ?? false;
        }

        if ($allowSingleTag && ! $body) {
            $output .= '/>';
        } else {
            $output .= '>' . $body . '</' . $tagName . '>';
        }

        return $output;
    }

    /**
     * Build a stable identifier from a string.
     *
     * Rules (kept in sync with @wexample/js-helpers `stringBuildIdentifier()`):
     * - Replace any non [a-zA-Z0-9-] character with '-'
     * - Convert to kebab-case
     * - Collapse multiple '-' into one and trim '-' at both ends
     * - Keep legacy behavior by removing dashes before numbers (e.g. "vue-2" -> "vue2")
     */
    public static function buildStringIdentifier(string $string): string
    {
        return trim(
            preg_replace(
                '/-+/',
                '-',
                TextHelper::toKebab(
                    preg_replace(
                        '/[^a-zA-Z0-9-]/',
                        '-',
                        $string
                    )
                )
            ),
            '-'
        );
    }
}
