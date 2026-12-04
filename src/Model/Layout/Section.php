<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Layout;

use Rem42\SyliusUiShow\Model\CompositeElement;

/**
 * A row of a 12 columns grid: use it to lay out {@see Column}s or cards side by side.
 */
class Section extends CompositeElement
{
    use GridTrait;

    public function getType(): string
    {
        return 'section';
    }
}
