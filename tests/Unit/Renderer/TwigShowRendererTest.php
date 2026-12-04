<?php

declare(strict_types=1);

namespace Tests\Rem42\SyliusUiShow\Unit\Renderer;

use PHPUnit\Framework\TestCase;
use Rem42\SyliusUiShow\Accessor\ValueAccessor;
use Rem42\SyliusUiShow\Model\Field\BooleanField;
use Rem42\SyliusUiShow\Model\Field\StringField;
use Rem42\SyliusUiShow\Model\Field\TwigField;
use Rem42\SyliusUiShow\Model\Layout\Card;
use Rem42\SyliusUiShow\Model\Layout\Template;
use Rem42\SyliusUiShow\Renderer\TemplateResolver;
use Rem42\SyliusUiShow\Renderer\TwigShowRenderer;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

/**
 * @internal
 */
final class TwigShowRendererTest extends TestCase
{
    private TwigShowRenderer $renderer;

    protected function setUp(): void
    {
        $twig = new Environment(new ArrayLoader([
            'row' => '<row{{ field.attributes.class is defined ? " class=" ~ field.attributes.class }}>{{ content }}</row>',
            'empty' => '<empty>{{ field.emptyValue }}</empty>',
            'string' => '<string>{{ value }}</string>',
            'boolean' => '<boolean>{{ value ? "yes" : "no" }}</boolean>',
            'twig' => '<twig>{{ value ?? "custom empty" }}</twig>',
            'card' => '<card>{{ options.flag ?? "" }}</card>',
            'template' => '<template>{{ element.name }}|{{ foo }}</template>',
        ]));

        $this->renderer = new TwigShowRenderer(
            $twig,
            new TemplateResolver([
                'field_row' => 'row',
                'empty' => 'empty',
                'string' => 'string',
                'boolean' => 'boolean',
                'twig' => 'twig',
                'card' => 'card',
                'template' => 'template',
            ]),
            new ValueAccessor(PropertyAccess::createPropertyAccessor()),
        );
    }

    public function testFieldIsRenderedInsideItsRow(): void
    {
        self::assertSame('<row><string>Book</string></row>', $this->renderer->render(StringField::create('title'), (object) ['title' => 'Book']));
    }

    public function testEmptyValueUsesTheEmptyTemplate(): void
    {
        $field = StringField::create('title')->setEmptyValue('n/a');

        self::assertSame('<row><empty>n/a</empty></row>', $this->renderer->render($field, (object) ['title' => null]));
        self::assertSame('<row><empty>n/a</empty></row>', $this->renderer->render($field, (object) ['title' => '']));
        self::assertSame('<row><empty>n/a</empty></row>', $this->renderer->render($field, (object) ['title' => []]));
    }

    public function testFieldsDecideWhatEmptyMeans(): void
    {
        self::assertSame('<row><boolean>no</boolean></row>', $this->renderer->render(BooleanField::create('published'), (object) ['published' => false]));
        self::assertSame('<row><twig>custom empty</twig></row>', $this->renderer->render(TwigField::create('title'), (object) ['title' => null]));
    }

    public function testAttributesAreKeptWithoutTheRow(): void
    {
        $field = StringField::create('title')->addClass('fw-bold')->setAttribute('data-x', 'y');

        self::assertSame('<row class=fw-bold><string>Book</string></row>', $this->renderer->render($field, (object) ['title' => 'Book']));
        self::assertSame('<div class="fw-bold" data-x="y"><string>Book</string></div>', $this->renderer->render($field, (object) ['title' => 'Book'], ['render_label' => false]));
        self::assertSame('<div class="fw-bold" data-x="y"><empty>-</empty></div>', $this->renderer->render($field->setLabel(false), (object) ['title' => null]));
    }

    public function testFieldWithoutAttributesAndLabelIsNotWrapped(): void
    {
        self::assertSame('<string>Book</string>', $this->renderer->render(StringField::create('title')->setLabel(false), (object) ['title' => 'Book']));
    }

    public function testDisabledElementRendersNothing(): void
    {
        self::assertSame('', $this->renderer->render(Card::create('card')->setEnabled(false), null));
    }

    public function testOptionsArePassedToLayouts(): void
    {
        self::assertSame('<card>on</card>', $this->renderer->render(Card::create('card'), null, ['flag' => 'on']));
    }

    public function testTemplateContextCannotOverrideTheElement(): void
    {
        $template = Template::create('custom')->setContext(['foo' => 'bar', 'element' => 'hijacked']);

        self::assertSame('<template>custom|bar</template>', $this->renderer->render($template, null));
    }
}
