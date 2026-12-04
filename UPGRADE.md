# Upgrade

## From 1.x to 2.0

### Presentation rules move from the templates to the fields

The rules shared by both themes now live in the field classes; overridden field templates should call them:

| Before (template)                                               | After                                                   |
|-----------------------------------------------------------------|---------------------------------------------------------|
| truncation with `field.maxLength`                               | `field.format(value)` (`StringField`)                   |
| masking with `field.maskCharacter` / `field.visibleCharacters`  | `field.format(value)` (`SensitiveField`)                |
| `value / field.max * 100`                                       | `field.getPercent(value)` (`ProgressField`)             |
| `field.choices[value.value ?? value.name ?? value]`             | `field.getChoiceLabel(value)` (`EnumField`)             |
| `field.badge` / `badge[key] ?? 'secondary'`                     | `field.hasBadge` / `field.getBadgeColor(value)`         |
| `field.colorMapping[key] ?? field.defaultColor`                 | `field.getColorFor(value)` (`BadgeField`, `StatusField`) |
| `value matches '/^\\s*(javascript\|data\|vbscript):/i'`         | `field.getHref(value)` is null (`UrlField`, `FileField`) |
| `(field.basePath ?? '') ~ value`, lightbox safety               | `field.getSource(value)` / `field.getLightboxHref(value)` |
| `field.svgAllowed and '<svg' in value`                          | `field.isSvg(value)` (`IconField`)                      |

- `EnumField::getBadge()` is removed: use `hasBadge()` and `getBadgeColor($value)`.
- `StatusField` gains `setDefaultColor()` (default `secondary`, as before).

### SideNavItem is replaced by Tab

A pane of a `SideNav` is a (vertical) tab: `SideNavItem` is removed, use `Tab` (`SideNav::addItem(Tab|SideNavDivider)`).
The `side_nav_item` template type is removed; a `side_nav_item` override must move to `tab`.

```diff
-SideNavItem::create('general')->withChildren(/* ... */)
+Tab::create('general')->withChildren(/* ... */)
```

### Layout templates no longer compare type strings

- `Section` and `Card` have `getColumns()`: children that are not a `Column` are wrapped in a full-width `Column`.
  Custom `section`/`card` templates should iterate `element.columns` instead of testing `child.type == 'column'`.
  In the `shadcn` theme, such children now get the column classes (`col-span-12 min-w-0 flex flex-col gap-4`).
- `SideNav` has `getPanes()` and `isDivider($child)`: custom `side_nav` templates should use them instead of testing
  `item.type == 'side_nav_divider'`.

### CollectionField columns are children

`CollectionField` implements `CompositeElementInterface`: its columns are ordinary children, so columns given by name
are guessed, against the item class (`setItemClass()`, or the PHP type of the collection property).

| Removed                               | Replacement                                    |
|---------------------------------------|------------------------------------------------|
| `CollectionField::addColumn($field)`  | `addField($field)` (also accepts a field name) |
| `CollectionField::withColumns(...)`   | `withFields(...)` (also accepts field names)   |
| `CollectionField::removeColumn($name)`| `removeChild($name)`                           |
| `CollectionField::getColumns()`       | `getChildren()` (`field.children` in Twig)     |
| `CollectionField::getAllColumns()`    | `getAllChildren()`                             |

`AutoFieldResolverInterface::resolve()` accepts a `null` class (fields given by name then become `StringField`).
`CompositeElement`'s implementation moved to `ChildrenTrait`.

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
