# Upgrade

## From 1.x to 2.0

### Field envelope: empty state and attributes

- Field templates are no longer rendered for empty values. `FieldInterface::isEmpty($value)` decides (null, `''` and
  empty iterables by default, only `null` for `BooleanField`, never for `TwigField`) and the new `empty` template type
  (`field/_empty.html.twig`) renders the translated `getEmptyValue()`. Custom field templates can drop their
  `{% if value is null %}` branch; a custom field implementing `FieldInterface` directly must add `isEmpty()`.
- Custom themes must provide `field/_empty.html.twig` (context: `field`, `value`, `resource`, `options`).
- `CollectionField::setEmptyMessage()` / `getEmptyMessage()` are removed: use `setEmptyValue()`, which defaults to
  `sylius.ui.no_results_to_display` for collections. The empty collection is rendered by the `empty` template.
- Field attributes (`addClass()`, `setAttribute()`) are no longer dropped without a label row (`render_label: false`,
  `setLabel(false)`, `Datagrid`, `DetailsTable`, collection columns): the value is wrapped in a `<div>` carrying them.

## From 1.0 to 1.1

Method names now follow the conventions of the Sylius Grid and Resource bundles (`addX()` adds one item, `withX()`
adds several, `setX()` replaces). The old names still work but trigger a deprecation and will be removed in 2.0:

| Deprecated                                 | Replacement                                                   |
|--------------------------------------------|---------------------------------------------------------------|
| `CompositeElement::add('a', 'b')`          | `withFields('a', 'b')` (also accepts field objects), `addField('a')` |
| `AbstractElement::addOptions([])`          | `withOptions([])`                                             |
| `IconField::setAllowSvg()`                 | `setSvgAllowed()`                                             |
| `SensitiveField::blur($radius)`            | `setBlurred($radius)`                                         |
| `SensitiveField::mask($char, $visible)`    | `setMasked($maskCharacter, $visibleCharacters)`               |
| `SensitiveField::getChar()`                | `getMaskCharacter()`                                          |
| `SensitiveField::getVisible()`             | `getVisibleCharacters()`                                      |

New methods: `setOptions()`, `removeOption()`, `withAttributes()`, `removeAttribute()`, `Tabs::withTabs()`,
`SideNav::withItems()`, `SensitiveField::isBlurred()` / `isMasked()`.

Custom `sensitive` templates should use `field.masked`, `field.maskCharacter` and `field.visibleCharacters`.
