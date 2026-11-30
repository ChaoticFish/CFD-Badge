# Chaotic Fish Design Badge (mod_cfdbadge)

A drop-in Joomla module: the CF fish logo crossfades to the wordmark on
hover/focus and links out to Chaotic Fish Design Studio. Built so the
"credit badge" on every CFD-built site is one module install instead of
copy-pasted markup drifting apart site to site.

## Requirements

- Joomla 5 or 6 (manifest `version="4.0"`, `method="upgrade"`)

## Installation

1. Zip this folder's *contents* (not the folder itself) -
   `mod_cfdbadge.xml` should be at the root of the zip.
2. Joomla admin → System → Install → Extensions → upload the zip.
3. Content → Site Modules → New → Chaotic Fish Design Badge → assign to
   a position and pages, publish.

## What it does

- **Fish → wordmark crossfade.** Two SVGs (`images/cf-fish-logo.svg`,
  `images/cf-fish-logo-text.svg`) stacked via `object-fit: contain` in a
  box locked to the fish's aspect ratio (990:500); CSS opacity transition
  on hover/focus-visible swaps one for the other.
- **Idle wink.** A small black overlay (`.cfd-badge__eyelid`), positioned
  over the fish's eye by the eye path's actual computed bounding box
  (not eyeballed), scales in and out every 3-8 seconds while the badge
  isn't hovered. Fades out with the rest of the fish layer during the
  hover crossfade.
- **`prefers-reduced-motion: reduce`** disables both the crossfade
  transition and the wink timer entirely - the JS doesn't even start the
  loop for a visitor who's asked for less motion.
- **Both inner `<img>`s are `aria-hidden`**, and the link itself carries
  the only accessible name (`aria-label`, from the Alt / Aria Label Text
  param). Without this, some screen readers land on the images directly
  and announce their own `alt` text instead of (or in addition to) the
  link's label - verified against real behavior, not assumed from spec
  text alone.
- **Read Aloud compatibility.** The companion `mod_a11ytoolbar`'s Read
  Aloud feature speaks `textContent`, which an icon-only link like this
  one doesn't have. That was fixed on the toolbar's side (v1.4.1): it now
  falls back to `aria-label` when `textContent` is empty. This module's
  `aria-label` is what that fallback reads - nothing on this module's own
  side changed for that fix, but the two only work together as of
  a11ytoolbar 1.4.1.

## Module parameters

- **Link URL** - where the badge sends visitors. Defaults to
  `https://chaoticfishdesign.com`.
- **Link Target** - New Tab (default) or Same Tab. Added in 1.0.3.
  When New Tab, the link carries `rel="noopener noreferrer"`; omitted
  entirely for Same Tab, where it serves no purpose.
- **Badge Width (px)** - fixed pixel width; height follows the fish
  logo's own aspect ratio automatically. Default 200.
- **Alt / Aria Label Text** - the link's accessible name (see above).
  Default "Chaotic Fish Design Studio".
- **Custom CSS** - optional raw CSS (`filter="raw"` in the manifest, so
  it isn't stripped), output in its own `<style>` block after the
  module's own styles, so it wins the cascade without needing
  `!important`. Empty by default. Note this is unescaped by design -
  same trust level Joomla already extends to `mod_custom` - fine for a
  site owner editing their own module, worth knowing before handing
  module-edit access to anyone else.

## Why CSS is inlined in the template, not WebAssetManager

Per this project's standing `ways-of-working` note on T4: WebAssetManager
(`useStyle()`) depends on the active template calling its `attach()`
step, which T4 doesn't reliably do for third-party modules. Document-level
`addStyleSheet()`/inline styles are the dependable path across Joomla
versions and templates - same reasoning as `mod_a11ytoolbar`'s README,
applied here at module scale (CSS lives directly in `tmpl/default.php`
rather than a separate attached file, since it's small and single-use).

## Known limitations

- No update server before 1.0.3 - any site running 1.0.0-1.0.2 needs a
  manual reinstall once to pick up the Chaotic Fish Design collection
  update server; after that, updates surface normally.
- The wink overlay's position is computed against the fish SVG's current
  artwork. If the fish logo artwork itself is ever revised (not just
  optimized/minified), the eyelid's `left`/`top`/`width`/`height`
  percentages in `tmpl/default.php` need recomputing against the new eye
  path's bounding box - they will not track an edited logo automatically.

## Changelog

- **1.0.3** (2026-11-09) - Added the Chaotic Fish Design collection
  update server to the manifest. Added **Link Target** param (New
  Tab/Same Tab); `rel="noopener noreferrer"` now only output for New Tab.
- **1.0.2** - (version jump from 1.0.0; no changelog entry was carried
  forward for 1.0.1/1.0.2 - manifest had not been bumped past 1.0.0, so
  the exact prior content of this release isn't reconstructable from the
  package alone.)
- **1.0.0** - Initial release: fish/wordmark crossfade badge, idle wink,
  accessibility pass (aria-hidden images + aria-label on the link),
  Custom CSS param.
