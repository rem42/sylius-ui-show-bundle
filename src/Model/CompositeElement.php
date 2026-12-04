<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model;

abstract class CompositeElement extends AbstractElement implements CompositeElementInterface
{
    use ChildrenTrait;
}
