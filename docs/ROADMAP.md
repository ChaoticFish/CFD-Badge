# Chaotic Fish Design Badge (mod_cfdbadge): roadmap

Current release: **1.0.3**. Simple Joomla 5/6 site module, no package
wrapper (unlike Pecking Order/Reel Fishy/Wayfin) - just the module
itself. First tracked in this project as of 1.0.3; 1.0.0-1.0.2 were
built in a separate chat not yet linked into this project's docs, so
their decisions aren't captured here beyond what the shipped code and
README show.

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
- **Custom CSS** param (`filter="raw"`) as the general escape hatch for
  per-site tweaks (e.g. `margin:0 auto` centering, flex alignment inside
  a template's banner column) instead of growing dedicated params for
  every layout situation that comes up.

## Decisions

- **CSS inlined in `tmpl/default.php`**, not WebAssetManager - same
  reasoning as the rest of this project's T4 work (see
  `ways-of-working.md`): T4 doesn't reliably call `attach()` for
  third-party module assets. Small enough here to live directly in the
  template rather than a separate attached stylesheet.
- **Admin radio fields use plain `type="radio"`, no switcher layout** -
  the new Link Target field (1.0.3) follows the a11ytoolbar precedent:
  `class="switcher"`/the switcher layout rendered invisible on a live
  Joomla 6 admin test for that module, so plain native radios are the
  standing choice for this project's admin fields until that's
  re-verified fixed upstream.
- **`rel="noopener noreferrer"` only output for `target="_blank"`**
  (1.0.3) - it has no purpose on `_self` and wasn't worth a conditional
  the field doesn't need to ask about.

## Known gaps

- **1.0.1/1.0.2 history, reconstructed (2026-11-30)** from the shipped
  zips in the GitHub repo: 1.0.1 added `margin: 0 auto` to `.cfd-badge`
  (the badge centres itself); 1.0.2 added the Custom CSS field. Both
  zips still had `<version>1.0.0</version>` in the manifest, fixed in 1.0.3.
- **The wink overlay's position is hand-computed against the current
  fish SVG artwork**, not derived at runtime. If the fish logo art is
  ever revised (not just re-optimized), the eyelid's percentage
  position in `tmpl/default.php` needs recomputing against the new eye
  path's bounding box.
- No package wrapper, no `README.md`/changelog existed before 1.0.3 -
  both added alongside the update-server tag.

## Update server

Added in 1.0.3: `<updateservers><server type="collection"
name="Chaotic Fish Design">https://chaoticfishdesign.com/updates/cfd.xml</server></updateservers>`,
per the shared CFD update server (see `cfd-update-server.md`). Registry
entry (`mod_cfdbadge`) is still marked `"confirmed": false` there pending
a real test release through the update server - flip once Fishie
confirms Find Updates offers and installs 1.0.3 (or later) cleanly from
an older installed copy.

## Shipped so far

- **1.0.3** (2026-11-09) - Update server tag; new Link Target param
  (New Tab/Same Tab, default New Tab); README + changelog added to the
  package.
- **1.0.2** - Custom CSS field.
- **1.0.1** - The badge centres itself (`margin: 0 auto`).
- **1.0.0** - Initial build: the
  fish/wordmark crossfade badge, idle wink (eye position computed from
  the SVG path's bounding box via `svgpathtools`), aria-hidden images +
  aria-label accessibility pass, Custom CSS param.
