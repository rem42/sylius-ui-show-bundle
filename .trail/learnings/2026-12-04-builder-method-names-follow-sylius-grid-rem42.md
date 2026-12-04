---
title: "Builder method names follow Sylius Grid conventions, and renames keep a deprecated alias"
author: Rem42
date: 2026-12-04
branch: main
cost: { minutes: 4, tokens: 109784 }
id: l-e6493cfd
scope: repo
status: active
src: agent
touches:
  - src/Model/CompositeElementInterface.php
  - UPGRADE.md
  - src/Model/CompositeElement.php
  - src/Model/AbstractElement.php
---

## Decided
- Naming follows SyliusGridBundle's GridBuilder/Field: `addX(one)` adds one item, `withX(...many)` adds several (variadic), `setX()` sets/replaces, `removeX(name)` removes. Boolean flags are `setX(bool = true)` / `isX()`.
- Fields guessed by name go through `withFields()` / `addField()`, which accept a field name (becomes an AutoField) or a field object, like `GridBuilder::withFields()`.
- v1.0.x is tagged, so a renamed public method keeps the old name as `@deprecated since 1.1` calling `trigger_deprecation()`, to be removed in 2.0, and is listed in UPGRADE.md.

## Watch out
- `trigger_deprecation()` is a global function from symfony/deprecation-contracts: do not `use function` it from a namespace.

In the code: src/Model/CompositeElement.php, src/Model/AbstractElement.php, UPGRADE.md, tests/Unit/Model/DeprecatedMethodsTest.php
