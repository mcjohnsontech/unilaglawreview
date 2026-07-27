# Theme design system

The theme uses a single token layer in `style.css` and exposes its public
colour and spacing choices to the block editor through `theme.json`.

## Brand palette

The approved UNILAG Law Review logo is the source of the primary palette.

| Token | Value | Use |
| --- | --- | --- |
| `--color-brand-600` | `#154884` | Links, active states, marks, and primary actions |
| `--color-brand-700` | `#0c2e4d` | Hover states and dark brand surfaces |
| `--color-brand-100` | `#e8f0f8` | Quiet highlighted surfaces |
| `--color-gold-500` | `#b08a3e` | Reserved secondary accent |

The paper and ink neutrals preserve the journal’s editorial appearance.
White is used for cards and form controls, while the warm paper colour is the
default page background.

## Token responsibilities

- `--color-*` contains semantic colours.
- `--font-*`, `--text-*`, and `--leading-*` contain typography choices.
- `--space-*` provides a compact spacing scale.
- `--layout-*` controls gutters and readable/wide widths.
- `--border-*`, `--radius-*`, `--shadow-*`, and `--transition-*` cover shared
  component treatment.

The shorter variables such as `--accent`, `--paper`, and `--max` are
compatibility aliases. New CSS should use the descriptive canonical tokens.
The `--unilaglaw-*` aliases remain temporarily for the older Article and
archive components and can be removed only after those components are retired.

## Gutenberg alignment

`theme.json` exposes the same brand, ink, paper, surface, and border palette to
editors. It also limits custom colour and gradient creation so editor content
does not introduce arbitrary colours. The editor content width matches the
reading column, and the wide width matches the site wrapper.

## Accessibility rules

- Body text uses ink on paper; muted text uses `--color-ink-600`, not the
  lighter decorative neutral.
- Primary links and controls use the brand blue against paper or white.
- Keyboard focus uses a three-pixel brand-blue outline with an offset.
- Motion tokens are disabled by the theme’s `prefers-reduced-motion` rule.
- Decorative gold must not be used as the sole colour for body text or state.

## Adding styles

Prefer an existing token before adding a literal value. Add a new token only
when the value has a repeatable semantic role. Keep component rules near their
related section and put shared responsive behavior at the end of that section.
