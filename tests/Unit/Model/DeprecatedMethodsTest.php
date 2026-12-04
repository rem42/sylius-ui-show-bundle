<?php

declare(strict_types=1);

namespace Tests\Rem42\SyliusUiShow\Unit\Model;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Rem42\SyliusUiShow\Model\Field\AutoField;
use Rem42\SyliusUiShow\Model\Field\IconField;
use Rem42\SyliusUiShow\Model\Field\SensitiveField;
use Rem42\SyliusUiShow\Model\Field\StringField;
use Rem42\SyliusUiShow\Model\Layout\Card;

/**
 * Methods renamed in 1.1 keep working until 2.0.
 *
 * @internal
 */
#[IgnoreDeprecations]
final class DeprecatedMethodsTest extends TestCase
{
    public function testAdd(): void
    {
        $this->expectUserDeprecationMessage('Since rem42/sylius-ui-show-bundle 1.1: Method "Rem42\SyliusUiShow\Model\CompositeElement::add()" is deprecated, use "Rem42\SyliusUiShow\Model\Layout\Card::withFields()" instead.');

        self::assertInstanceOf(AutoField::class, Card::create('card')->add('name')->getChild('name'));
    }

    public function testAddOptions(): void
    {
        $this->expectUserDeprecationMessage('Since rem42/sylius-ui-show-bundle 1.1: Method "Rem42\SyliusUiShow\Model\AbstractElement::addOptions()" is deprecated, use "Rem42\SyliusUiShow\Model\Field\StringField::withOptions()" instead.');

        self::assertSame(['a' => 1], StringField::create('name')->addOptions(['a' => 1])->getOptions());
    }

    public function testSetAllowSvg(): void
    {
        $this->expectUserDeprecationMessage('Since rem42/sylius-ui-show-bundle 1.1: Method "Rem42\SyliusUiShow\Model\Field\IconField::setAllowSvg()" is deprecated, use "Rem42\SyliusUiShow\Model\Field\IconField::setSvgAllowed()" instead.');

        self::assertTrue(IconField::create('logo')->setAllowSvg()->isSvgAllowed());
    }

    public function testSensitiveFieldModes(): void
    {
        $field = SensitiveField::create('iban')->mask('#', 2);

        self::assertTrue($field->isMasked());
        self::assertSame('#', $field->getChar());
        self::assertSame(2, $field->getVisible());
        self::assertTrue($field->blur('3px')->isBlurred());
    }
}
