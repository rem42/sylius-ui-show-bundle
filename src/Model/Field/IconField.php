<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Field;

use Rem42\SyliusUiShow\Model\AbstractField;
use Rem42\SyliusUiShow\Model\Value;

/**
 * Renders a CSS icon class (e.g. "ti ti-star"). Raw SVG output must be explicitly allowed as it is not escaped.
 */
class IconField extends AbstractField
{
    public function getType(): string
    {
        return 'icon';
    }

    public function setSvgAllowed(bool $svgAllowed = true): static
    {
        return $this->setOption('allow_svg', $svgAllowed);
    }

    /**
     * @deprecated since 1.1, use {@see setSvgAllowed()} instead
     */
    public function setAllowSvg(bool $allowSvg = true): static
    {
        trigger_deprecation('rem42/sylius-ui-show-bundle', '1.1', 'Method "%s()" is deprecated, use "%s::setSvgAllowed()" instead.', __METHOD__, static::class);

        return $this->setSvgAllowed($allowSvg);
    }

    public function isSvgAllowed(): bool
    {
        return true === $this->getOption('allow_svg', false);
    }

    /**
     * Whether the value is raw SVG to output unescaped: only when explicitly allowed.
     */
    public function isSvg(mixed $value): bool
    {
        return $this->isSvgAllowed() && str_contains(Value::toString($value), '<svg');
    }
}
