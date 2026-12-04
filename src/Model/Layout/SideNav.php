<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Layout;

use Rem42\SyliusUiShow\Model\CompositeElement;
use Rem42\SyliusUiShow\Model\ElementInterface;

/**
 * A vertical navigation switching between {@see SideNavItem} panes, optionally separated by {@see SideNavDivider}s.
 */
class SideNav extends CompositeElement
{
    public function getType(): string
    {
        return 'side_nav';
    }

    /**
     * Enabled panes (every item but the dividers), sorted by priority.
     *
     * @return array<string, ElementInterface>
     */
    public function getPanes(): array
    {
        return array_filter($this->getChildren(), fn (ElementInterface $child): bool => !$this->isDivider($child));
    }

    public function isDivider(ElementInterface $child): bool
    {
        return $child instanceof SideNavDivider;
    }

    public function addItem(SideNavItem|SideNavDivider $item): static
    {
        return $this->addChild($item);
    }

    public function withItems(SideNavItem|SideNavDivider ...$items): static
    {
        foreach ($items as $item) {
            $this->addItem($item);
        }

        return $this;
    }
}
