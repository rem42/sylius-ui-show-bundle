<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model;

interface FieldInterface extends ElementInterface
{
    /**
     * Property path used to read the value from the resource. "." means the resource itself.
     */
    public function getPath(): string;

    public function setPath(string $path): static;

    /**
     * Whether the value is rendered by the "empty" template instead of the field template.
     */
    public function isEmpty(mixed $value): bool;

    /**
     * Value displayed when the value is empty (translated).
     */
    public function getEmptyValue(): string;

    public function setEmptyValue(string $emptyValue): static;
}
