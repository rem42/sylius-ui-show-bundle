<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Guesser;

use Rem42\SyliusUiShow\Model\CompositeElementInterface;

interface AutoFieldResolverInterface
{
    /**
     * Replaces every AutoField of the tree by the field guessed for the given resource class (a StringField when
     * nothing can be guessed). The columns of a CollectionField are guessed for the class of its items.
     *
     * @param class-string|null $resourceClass null when the class is unknown
     */
    public function resolve(CompositeElementInterface $element, ?string $resourceClass): void;
}
