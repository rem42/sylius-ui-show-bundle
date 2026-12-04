<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Layout;

use Rem42\SyliusUiShow\Model\CompositeElementInterface;

/**
 * Lays its children out on a 12 columns grid: a child that is not a {@see Column} takes the full width.
 *
 * @phpstan-require-implements CompositeElementInterface
 */
trait GridTrait
{
    /**
     * Enabled children sorted by priority, each one being a column: the other children are wrapped in a full-width one.
     *
     * @return array<string, Column>
     */
    public function getColumns(): array
    {
        $columns = [];

        foreach ($this->getChildren() as $name => $child) {
            $columns[$name] = $child instanceof Column ? $child : Column::create($name)->addChild($child);
        }

        return $columns;
    }
}
