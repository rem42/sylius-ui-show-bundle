<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Layout;

use Rem42\SyliusUiShow\Model\AbstractElement;

/**
 * A labelled separator between the {@see Tab}s of a {@see SideNav}.
 */
class SideNavDivider extends AbstractElement
{
    public function getType(): string
    {
        return 'side_nav_divider';
    }
}
