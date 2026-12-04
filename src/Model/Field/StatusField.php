<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Field;

use Rem42\SyliusUiShow\Model\AbstractField;

class StatusField extends AbstractField
{
    use ColorMappingTrait;

    public function getType(): string
    {
        return 'status';
    }

    public function setAnimated(bool $animated = true): static
    {
        return $this->setOption('animated', $animated);
    }

    public function isAnimated(): bool
    {
        return true === $this->getOption('animated', false);
    }
}
