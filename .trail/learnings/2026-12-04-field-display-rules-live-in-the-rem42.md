---
title: "Field display rules live in the PHP field classes, themes only write markup (2.0)"
author: Rem42
date: 2026-12-04
branch: refactor/deepen-modules
cost: { minutes: 13, tokens: 242460 }
id: l-19a406df
scope: repo
status: active
src: agent
touches:
  - UPGRADE.md
  - docs/layouts.md
  - docs/reference/twig.md
  - src/Model/Layout/SideNav.php
  - src/Model/Layout/SideNavDivider.php
  - src/Model/Layout/Tab.php
  - src/Symfony/DependencyInjection/Configuration.php
  - tests/Application/src/Show/ProductShow.php
  - tests/Functional/Application/Show/KitchenSinkShow.php
---

## Decided
- How a value is displayed (masking, truncation, enum label/badge color, color mapping defaults, URL safety, progress percent, image source) is a method on the field class, called from Twig (`field.format(value)`, `field.getHref(value)`...). Themes (bootstrap, shadcn) only turn results into markup, so both render the same thing and the rules are unit-tested without HTML.
- Emptiness is decided by `FieldInterface::isEmpty()` and rendered by the renderer through the `empty` template type; field templates never receive an empty value (except TwigField, which handles its own). Field attributes are applied on a wrapper when there is no label row.
- Translation, date and number formatting stay in Twig: they depend on the Twig/translator configuration.
- These changes target 2.0 (breaking allowed, documented in UPGRADE.md "From 1.x to 2.0"), chosen by the maintainer over a BC 1.1.

## Watch out
- SensitiveField blur mode keeps the real value in the HTML (hover to reveal) on purpose; masked mode is the one that never sends it. The maintainer asked to keep both modes selectable.
- Layout templates must not compare `element.type` strings: ask the model (`element.columns`, `element.isDivider(item)`).

In the code: src/Model/Value.php, src/Model/Field/*, src/Renderer/TwigShowRenderer.php, src/Model/Layout/GridTrait.php, tests/Unit/Model/FieldPresentationTest.php, UPGRADE.md
