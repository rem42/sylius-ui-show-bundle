<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Layout;

use Rem42\SyliusUiShow\Model\CompositeElement;

/**
 * Renders its fields on a responsive grid, each label above its value.
 */
class Datagrid extends CompositeElement
{
    public function getType(): string
    {
        return 'datagrid';
    }
}
