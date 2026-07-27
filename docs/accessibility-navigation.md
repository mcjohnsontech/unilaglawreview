# Accessibility and navigation

## Responsive navigation

The masthead exposes a real button below 980px. The button controls
`#mast-navigation` through `aria-controls` and reports its state through
`aria-expanded`.

`assets/js/navigation.js`:

- opens and closes the menu from the button;
- closes it after a navigation choice on small screens;
- closes it with Escape and returns focus to the button;
- closes it after an outside click; and
- clears the mobile state when the viewport returns to desktop width.

The menu remains visible without JavaScript at every width. The collapsed mobile
control is enabled only after the navigation script initializes successfully.

## Keyboard and focus behavior

Interactive elements receive a visible `:focus-visible` outline. Navigation
links preserve their normal tab order, and the active destination uses
`aria-current="page"`.

Article copy and print actions are buttons. Clipboard results are announced by
an atomic live status region, including repeated attempts. PDF links use normal
same-context navigation so users retain control over tabs and windows.

## Motion

The theme honors `prefers-reduced-motion: reduce` by reducing decorative
animation and transition durations and disabling smooth scrolling.

## Link integrity

Theme-owned links must resolve to a published page, archive, post, or existing
section ID. Placeholder content is rendered as non-interactive text. Optional
footer destinations should be omitted until a real destination is configured.

## Manual verification

Before release, verify:

1. Tab through the header, main content, forms, article actions, and footer.
2. At widths below 980px, open the menu, choose a link, press Escape, and click
   outside the open menu.
3. Confirm focus remains visible against light and dark backgrounds.
4. Confirm every jump link lands on its named section.
5. Enable reduced motion at operating-system level and reload the page.
6. Trigger citation copy success and failure and confirm both are announced.
