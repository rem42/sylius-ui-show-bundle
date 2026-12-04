<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Renderer;

use Rem42\SyliusUiShow\Model\ElementInterface;
use Rem42\SyliusUiShow\Model\Value;

/**
 * Renders the HTML attributes of an element, merged with default ones (classes are concatenated).
 */
final class HtmlAttributes
{
    private function __construct() {}

    /**
     * @param array<string, mixed> $defaults
     */
    public static function render(ElementInterface $element, array $defaults = []): string
    {
        $attributes = array_merge($defaults, $element->getAttributes());

        $classes = trim(sprintf('%s %s', Value::toString($defaults['class'] ?? ''), Value::toString($element->getAttributes()['class'] ?? '')));
        unset($attributes['class']);

        if ('' !== $classes) {
            $attributes = ['class' => $classes] + $attributes;
        }

        $html = '';

        foreach ($attributes as $name => $value) {
            if (null === $value || false === $value) {
                continue;
            }

            $name = htmlspecialchars((string) $name, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8');

            $html .= true === $value
                ? ' ' . $name
                : sprintf(' %s="%s"', $name, htmlspecialchars(Value::toString($value), \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8'));
        }

        return $html;
    }
}
