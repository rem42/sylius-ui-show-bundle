# Upgrade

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
