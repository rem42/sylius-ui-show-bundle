<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Field;

use Rem42\SyliusUiShow\Model\AbstractField;

class BadgeField extends AbstractField
{
    use ColorMappingTrait;

    public function getType(): string
    {
        return 'badge';
    }

    /**
     * Values displayed as badges: every item of an iterable, or the value itself.
     *
     * @return list<mixed>
     */
    public function getItems(mixed $value): array
    {
        return is_iterable($value) ? iterator_to_array($value, false) : [$value];
    }

    public function setOutline(bool $outline = true): static
    {
        return $this->setOption('outline', $outline);
    }

    public function isOutline(): bool
    {
        return true === $this->getOption('outline', false);
    }

    public function setPill(bool $pill = true): static
    {
        return $this->setOption('pill', $pill);
    }

    public function isPill(): bool
    {
        return true === $this->getOption('pill', false);
    }
}
