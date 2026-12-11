# Bugs (Issue / Cause / Fix)

### 2026-12-10 - Box around hero intro text on every page
- Issue: hero `.lead` paragraph showed a border/padding box.
- Cause: admin CSS rule `.lead{border…}` used the same class name as the hero intro.
- Fix: admin rules scoped to `.adminbox .lead` in assets/style.css.

### 2026-12-11 - Portrait blank when using WebP
- Issue: hero photo showed as a grey box.
- Cause: founder-portrait.webp (root + assets/) is a blank placeholder, not the real photo.
- Fix: hero uses founder-portrait.jpg only.
