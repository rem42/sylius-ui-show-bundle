<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Guesser;

use Rem42\SyliusUiShow\Model\AbstractField;
use Rem42\SyliusUiShow\Model\CompositeElementInterface;
use Rem42\SyliusUiShow\Model\Field\AutoField;
use Rem42\SyliusUiShow\Model\Field\CollectionField;
use Rem42\SyliusUiShow\Model\Field\StringField;
use Symfony\Component\PropertyInfo\PropertyTypeExtractorInterface;
use Symfony\Component\TypeInfo\Type\CollectionType;
use Symfony\Component\TypeInfo\Type\NullableType;
use Symfony\Component\TypeInfo\Type\ObjectType;

final class AutoFieldResolver implements AutoFieldResolverInterface
{
    public function __construct(
        private readonly FieldGuesserInterface $guesser,
        private readonly ?PropertyTypeExtractorInterface $typeExtractor = null,
    ) {}

    public function resolve(CompositeElementInterface $element, ?string $resourceClass): void
    {
        foreach ($element->getAllChildren() as $name => $child) {
            if ($child instanceof AutoField) {
                $child = $this->createField($child, $resourceClass);
                $element->replaceChild($name, $child);
            }

            if ($child instanceof CollectionField) {
                // The columns of a collection describe its items, not the resource.
                $this->resolve($child, $child->getItemClass() ?? $this->guessItemClass($child, $resourceClass));
            } elseif ($child instanceof CompositeElementInterface) {
                $this->resolve($child, $resourceClass);
            }
        }
    }

    /**
     * @param class-string|null $resourceClass
     */
    private function createField(AutoField $autoField, ?string $resourceClass): AbstractField
    {
        $path = $autoField->getPath();

        // Nested paths ("customer.email") cannot be guessed from the resource class.
        $guess = null === $resourceClass || str_contains($path, '.') ? null : $this->guesser->guess($resourceClass, $path);

        $field = null !== $guess ? $guess->createField($autoField->getName()) : StringField::create($autoField->getName());

        return $field->mergeStateFrom($autoField);
    }

    /**
     * Item class from the PHP type of the collection property, e.g. "@var Collection<int, Variant>" or "Variant[]".
     *
     * @param class-string|null $resourceClass
     *
     * @return class-string|null
     */
    private function guessItemClass(CollectionField $collection, ?string $resourceClass): ?string
    {
        $path = $collection->getPath();

        if (null === $resourceClass || null === $this->typeExtractor || str_contains($path, '.')) {
            return null;
        }

        $type = $this->typeExtractor->getType($resourceClass, $path);
        $type = $type instanceof NullableType ? $type->getWrappedType() : $type;

        if (!$type instanceof CollectionType) {
            return null;
        }

        $itemType = $type->getCollectionValueType();
        $itemType = $itemType instanceof NullableType ? $itemType->getWrappedType() : $itemType;

        if (!$itemType instanceof ObjectType) {
            return null;
        }

        $itemClass = $itemType->getClassName();

        return class_exists($itemClass) || interface_exists($itemClass) ? $itemClass : null;
    }
}
