<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Model\Field;

use Rem42\SyliusUiShow\Model\Value;

class FileField extends UrlField
{
    public function getType(): string
    {
        return 'file';
    }

    /**
     * Default link text: the last segment of the path.
     */
    public function getFileName(mixed $value): string
    {
        $path = Value::toString($value);
        $position = strrpos($path, '/');

        return false === $position ? $path : substr($path, $position + 1);
    }
}
