# Chaotic Fish Design Badge (mod_cfdbadge): roadmap

Current release: **1.0.3**. Simple Joomla 5/6 site module, no package
wrapper (unlike Pecking Order/Reel Fishy/Wayfin) - just the module
itself.

## What it is

The CF fish logo and wordmark as one hover-crossfade badge, linking out
to chaoticfishdesign.com (or wherever a site owner points it) - meant to
be the shared "built by CFD" credit across every CFD-built site, as a
drop-in module install instead of copy-pasted markup that drifts.

- Fish SVG crossfades to wordmark SVG on hover/focus-visible.
- Idle wink: a black overlay positioned against the fish eye path's
  actual computed bounding box, scaling in/out every 3-8s while not
  hovered. Respects `prefers-reduced-motion`.
- Accessible by design: both inner `<img>`s are `aria-hidden`, the link
  carries the only `aria-label`. This pairs with `mod_a11ytoolbar`
  1.4.1's Read Aloud fallback (textContent → aria-label) - that fix was
  made on the toolbar's side after this badge's icon-only link turned up
  as the case with nothing for Read Aloud's `textContent` check to find.
- **Custom CSS** param (`filter="raw"`, added 1.0.2) as the general
  escape hatch for per-site tweaks (e.g. `margin:0 auto` centering, flex
  alignment inside a template's banner column) instead of growing
  dedicated params for every layout situation that comes up.

## Decisions

- **CSS inlined in `tmpl/default.php`**, not WebAssetManager: T4 doesn't
  reliably call `attach()` for third-party module assets. Small enough
  here to live directly in the template rather than a separate attached
  stylesheet.
- **Admin radio fields use plain `type="radio"`, no switcher layout** -
  the new Link Target field (1.0.3) follows the a11ytoolbar precedent:
  `class="switcher"`/the switcher layout rendered invisible on a live
  Joomla 6 admin test for that module, so plain native radios are the
  standing choice for these admin fields until that's re-verified fixed
  upstream.
- **`rel="noopener noreferrer"` only output for `target="_blank"`**
  (1.0.3) - it has no purpose on `_self` and wasn't worth a conditional
  the field doesn't need to ask about.

## Known gaps

- **The wink overlay's position is hand-computed against the current
  fish SVG artwork**, not derived at runtime. If the fish logo art is
  ever revised (not just re-optimized), the eyelid's percentage
  position in `tmpl/default.php` needs recomputing against the new eye
  path's bounding box.
- No package wrapper.

## Update server

Added in 1.0.3: `<updateservers><server type="collection"
name="Chaotic Fish Design">https://chaoticfishdesign.com/updates/cfd.xml</server></updateservers>`,
per the shared CFD update server. Pending a real test release through
the update server: confirm Find Updates offers and installs 1.0.3 (or
later) cleanly from an older installed copy. This matters more than
usual for this module: since 1.0.1 and 1.0.2 never bumped `<version>`
(see Shipped so far), a site reinstalled from an older zip by filename
alone could silently be missing the margin or Custom CSS fixes with no
version number to reveal it. 1.0.3 is the first release in the sequence
where the manifest version and the shipped content actually line up -
worth treating as the real baseline for anything already live.

## Shipped so far

- **1.0.3** (2026-11-09) - Update server tag; new Link Target param
  (New Tab/Same Tab, default New Tab); README + changelog added to the
  package (its first).
- **1.0.2** - Added the Custom CSS param (`filter="raw"` textarea),
  output after the module's own styles. Manifest version left at 1.0.0.
- **1.0.1** - Added `margin: 0 auto` to `.cfd-badge` so it centers
  itself in its container. Manifest version left at 1.0.0.
- **1.0.0** - Initial release: fish/wordmark crossfade badge, idle wink
  (eye position computed from the SVG path's bounding box via
  `svgpathtools`), aria-hidden images + aria-label accessibility pass.

1.0.1 and 1.0.2 were confirmed by diffing the actual zips against 1.0.0
and each other (2026-11-09) - each point release is exactly one isolated
change (margin, then Custom CSS), nothing else differs. The
filename-vs-manifest mismatch that originally flagged this (caught while
adding the 1.0.3 update-server tag) is now fully resolved; no more
unknown history in this sequence.
