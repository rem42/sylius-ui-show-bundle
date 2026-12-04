<?php

declare(strict_types=1);

namespace Rem42\SyliusUiShow\Renderer;

use Rem42\SyliusUiShow\Accessor\ValueAccessorInterface;
use Rem42\SyliusUiShow\Model\ElementInterface;
use Rem42\SyliusUiShow\Model\FieldInterface;
use Rem42\SyliusUiShow\Model\Layout\Template;
use Twig\Environment;
use Twig\Markup;

final class TwigShowRenderer implements ShowRendererInterface
{
    public function __construct(
        private readonly Environment $twig,
        private readonly TemplateResolverInterface $templateResolver,
        private readonly ValueAccessorInterface $valueAccessor,
    ) {}

    public function render(ElementInterface $element, mixed $resource, array $options = []): string
    {
        if (!$element->isEnabled()) {
            return '';
        }

        $context = [
            'element' => $element,
            'resource' => $resource,
            'options' => $options,
        ];

        if ($element instanceof Template) {
            $context = array_merge($element->getContext(), $context);
        }

        if (!$element instanceof FieldInterface) {
            return $this->twig->render($this->templateResolver->resolve($element), $context);
        }

        $value = $this->valueAccessor->getValue($resource, $element->getPath());
        $context['field'] = $element;
        $context['value'] = $value;

        // The field template only renders a value: the empty state is the same for every field of a theme.
        $template = $element->isEmpty($value)
            ? $this->templateResolver->getTemplate(TemplateResolver::EMPTY)
            : $this->templateResolver->resolve($element);

        $content = $this->twig->render($template, $context);

        if (false === ($options['render_label'] ?? true) || false === $element->getLabel()) {
            // Without the row, the field attributes would be lost: they go on a wrapper instead.
            return [] === $element->getAttributes()
                ? $content
                : sprintf('<div%s>%s</div>', HtmlAttributes::render($element), $content);
        }

        return $this->twig->render($this->templateResolver->getFieldRowTemplate(), array_merge($context, [
            'content' => new Markup($content, $this->twig->getCharset()),
        ]));
    }
}
