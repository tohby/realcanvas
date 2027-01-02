# Real Canvas — block theme

Custom block theme for realcanvasofficiel.com, built from the Figma design
(style guide, homepage, product page). No parent theme, no page builder.

## How this theme is organised

| What | Where | Who changes it |
|---|---|---|
| Colours, fonts, sizes, spacing, buttons | `theme.json` | Developer (in code) |
| Frames, placards, product grid tweaks | `assets/css/theme.css` | Developer |
| Header / footer | `parts/*.html` | Developer |
| Page layouts | `templates/*.html` | Developer |
| Hero slider (the block) | `src/blocks/` → built into `build/blocks/` | Developer |
| Homepage sections | `patterns/*.php` → inserted into the **Home** page | Developer writes them, owner edits the words and images |
| Homepage words, images, products, other pages | WordPress database | Shop owner |

**The one rule:** design lives in files, content lives in the database.
Almost every "Site Editor mess" comes from breaking this rule.

## The header

`parts/header.html` is one header for every screen size; `assets/css/theme.css`
rearranges it.

- **Desktop (1200px and up):** announcement bar, then a three-column grid
  (`1fr auto 1fr`): logo left, navigation dead centre on the page,
  icons right (search, account, cart).
- **Below 1200px:** one 64px row: menu + search left, logo centred,
  account + cart right. The breakpoint is 1200px rather than 782px
  because the logo, five links and icons don't fit on one centred row below
  that.
- **Icons:** the search, customer-account and mini-cart blocks (and the nav's
  menu toggle) keep their own buttons and labels, but their built-in SVGs are
  hidden and replaced with `assets/icons/*.svg` via CSS `mask-image`. To
  change an icon, edit the SVG file.
- **Current page:** the nav links are custom URLs, which WordPress never marks
  as current, so `functions.php` adds `current-menu-item` +
  `aria-current="page"` when the link's path matches the page.
- WooCommerce auto-inserts an account icon and a mini-cart next to any
  navigation that lacks them. Keep both blocks in the header, or they'll
  reappear in the wrong place.
- The cart icon is hidden for logged-out visitors while WooCommerce
  "Coming soon" mode is on. That's WooCommerce, not the theme.

## Page width and gutters

Every width comes from `theme.json`. Change it there and the header, sections,
hero and footer all follow.

| What | Where in `theme.json` | In CSS and block markup |
|---|---|---|
| Sections, header, footer, shop (1200px) | `settings.layout.wideSize` | `var(--wp--style--global--wide-size)` |
| Reading text: pages, posts, newsletter (760px) | `settings.layout.contentSize` | `var(--wp--style--global--content-size)` |
| Side gutter, 20px on phones to 120px on desktop | `styles.spacing.padding` | `var(--wp--style--root--padding-left)` / `-right` |

- **A normal section** is a Group with `"align":"full"` (the background
  reaches the screen edges) and
  `"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}`
  (the content doesn't).
- **Something edge to edge on purpose:** set that block's alignment to *Full
  width*, inside a section or directly on a page. WordPress cancels the gutter
  for that block only.
- The header is a grid, not a constrained group, so `theme.css` works out the
  same edges for it (`--rc-edge-left`, `--rc-edge-right`).
- The 1200px header *breakpoint* is a separate number: the width at which the
  nav stops fitting on one row.

## Colours and logo

- **One UI accent: `accent` #00706F (teal).** Eyebrow labels, the hero's
  "cultured", the placard number, the header's current-page line and cart
  badge, button and link hover.
- **`accent-on-dark` #7CC4C1**, only on ink backgrounds: dark-section
  eyebrows, the ✦ in the category strip, studio numerals and link, footer
  column headings. Link hover on ink sections uses it too, because #00706F is
  too dark to read there.
- **Logo colours** (teal #008080, coral #FF6F61) exist only inside the logo
  files and are deliberately not in the editor palette.
- **No new accent colours. Artwork is the colour; the UI stays neutral.**
- **Logo:** `core/site-logo` in the header (46px tall, 33px in the compact
  header) and the footer (46px, 39px on phones, block style *Reversed (dark backgrounds)*,
  `is-style-reversed`). Both blocks are locked (can't be moved or removed).
  See *Brand assets* below for where to change it.

## Brand assets

**To change the logo or favicon: Appearance → Brand** (administrators only).
Three fields, each with Select / Replace / Remove and a live preview:

| Field | Stored in | Used for |
|---|---|---|
| Logo — light backgrounds | core option `site_logo` | Header. Same value as Site Identity and the Site Logo block. |
| Logo — reversed, for dark backgrounds | theme option `realcanvas_logo_reversed` | Footer (ink). |
| Site icon (favicon) | core option `site_icon` | Browser tab, home-screen icon. WordPress prints every size. |

- Logos: PNG or WebP, transparent background, at least 480px wide, no empty
  space around them. Anything that isn't an image is rejected on save.
- Site icon: square, at least 512 × 512px. Anything else is rejected on save
  with a notice. On save the theme makes the 32/180/192/270px sizes WordPress
  serves.
- **Defaults** live in `assets/brand/`: `logo-colour.svg/.png`,
  `logo-reversed.svg/.png`, `mark.svg`, `site-icon-512.png`. Until something
  is uploaded, the header shows `logo-colour.svg`, the footer
  `logo-reversed.png`, and the favicon is `site-icon-512.png` (printed only
  while no site icon is set, so core's tags are never duplicated).
- **Restore theme defaults** (bottom of the Brand page) copies
  `logo-colour.png`, `logo-reversed.png` and `site-icon-512.png` into the
  Media Library and selects them. It's safe to click twice: it reuses the
  attachments it made earlier (meta key `_realcanvas_brand_default`).
- **SVG uploads are deliberately not enabled** (an XSS risk without a
  sanitiser). The bundled SVGs are fine because they ship with the theme. If
  uploaded SVG logos are needed, add a sanitiser plugin first; don't just
  allow the mime type.
- The Shop Manager account can't see the Brand page (or the Site Editor).
  Changing the logo is an administrator job.
- In the Site Editor the footer logo previews the *light* logo; the reversed
  swap happens when the page is rendered.
- Code: `inc/brand.php` (page, validation, defaults, footer swap),
  `assets/js/brand-admin.js`, `assets/css/brand-admin.css`.

## The hero slider

The top of the homepage is a custom block, `realcanvas/hero-slider`, holding
one to five `realcanvas/hero-slide` blocks.

- **For the owner:** in Pages → Home the slides are stacked ("Slide 1 of 3").
  Type straight onto them, *Replace photo* for the picture, the link icon on a
  button for its address, arrows in the toolbar to reorder. Every photo needs
  a description (alt text); the page can't be saved without one. Photos look
  best at 1160 × 1400px or larger, portrait.
- **On the site:** changes every 6 seconds and pauses on hover, on keyboard
  focus and in a hidden tab. Arrows, progress bars, ← → keys and swipe all
  work. Visitors who ask for reduced motion get no autoplay and no movement.
  Without JavaScript the first slide shows on its own.
- **How it's built:** [Splide](https://splidejs.com) handles state, swipe and
  accessibility; every animation is plain CSS driven by its `is-active` class.
  The script and styles load only on pages that use the block. No CDN, jQuery
  or animation library.

```bash
npm install        # once
npm run start      # rebuild while you edit src/blocks
npm run build      # before committing; build/ is committed
```

## Product cards, counts and the newsletter form

- **Product cards** read two product attributes: *Size* ("Abstract · from A3",
  from the first size listed) and *Finish* (the coloured dots: Black Oak,
  Natural Ash, Walnut, Gallery White, Brushed Brass). Without them the card
  leaves that part out. Code: `inc/woocommerce.php`.
- **Collection cards** count the products in the categories `music`, `anime`,
  `sports` and `quotes`, and say "Explore" while a category is empty.
- **Newsletter:** the section uses the first enabled MailPoet form. Create one
  (email field with its label inside, button "Subscribe") *before* the Home
  page is built; with no form the section shows a button to `/newsletter/`.
  The look comes from `theme.css`, not MailPoet's form designer.

## Why the editor stays tidy

1. **The homepage is a normal Page, not a template.** On first admin load the
   theme builds a page called *Home* from the section patterns and sets it as
   the front page (template: *Full-width page (no title)*). The owner edits it
   at Pages → Home, with revisions and an undo history. He never needs the
   Site Editor to change homepage text.
2. **Every section is content-only locked** (`"templateLock":"contentOnly"`).
   The owner can change text, links and images. He can't drag columns around,
   delete half a section or change spacing.
3. **Only brand choices exist.** `theme.json` turns off custom colours,
   gradients, duotone, custom font sizes, custom spacing and border radius,
   and removes the default WordPress palette. The colour picker shows only the
   9 Real Canvas colours.
4. **No stray patterns or fonts.** Core and directory patterns are removed, so
   the inserter only shows "Real Canvas sections". The Font Library is
   disabled, so nobody installs Comic Sans by accident.
5. **Non-administrators can't reach the Site Editor**, can't unlock blocks and
   don't get the Code editor (see `functions.php`). Give the owner a
   **Shop Manager** account and keep the Administrator account for yourself.
6. **Products frame themselves.** Every WooCommerce product image, and any
   image with the *Framed* block style, gets the mat + black frame + shadow
   with CSS. The owner uploads the flat poster file, nothing else.

## Your development workflow (avoid "template drift")

When anyone saves a template or template part in the Site Editor, WordPress
stores a copy in the database, and that copy **overrides the file** from then
on. Editing `templates/page.html` afterwards appears to do nothing. That's the
classic block-theme headache.

- **Make design changes in the files**, in VS Code, then refresh.
- If you do design something in the Site Editor (it's fine for exploring),
  use the **Create Block Theme** plugin → *Save Changes to Theme* to write it
  back into the files, then go to the template → ⋮ → **Reset** so the
  database copy is deleted and the file is in charge again.
- Changed a file and nothing happened? The template has a database copy.
  Site Editor → Templates (or Patterns → Template parts) → ⋮ → Reset.
- Global Styles saved in the Site Editor behave the same way: Styles → ⋮ →
  Reset styles.
- Keep the theme folder in git. A clean `git status` + no customised
  templates in the Site Editor = the files are the truth.

## Editing a homepage section's design

Patterns are only copied into the Home page when it's created. To change a
section's *design* later: edit the pattern file, then on the Home page delete
the old section and insert the updated one from the inserter
(Patterns → Real Canvas sections), or ask the owner for 2 minutes to re-enter
his text. For quick content edits, just edit the page.

## Releasing an update

The theme lives at https://github.com/tohby/realcanvas. Pushing to `main` only
runs checks. Pushing a version tag publishes a release, which WordPress sites
running the theme then offer as an update.

```bash
npm run build                  # only if src/ changed; commit build/ too
npm version patch              # or minor / major: bumps both versions, commits, tags
git push --follow-tags
```

- `.github/workflows/theme.yml` checks the tag against `style.css` and
  `package.json`, the PHP and the build, then publishes `realcanvas.zip` and
  `update.json`. If a check fails, nothing is released.
- On the site: Dashboard → Updates → Check again (WordPress otherwise checks
  about twice a day). Code: `inc/updater.php`. The theme must be active.
- **No updates are offered where the theme folder contains `.git`**, because
  an update replaces the whole folder.
- Updates change files only. Home page content and templates customised in the
  Site Editor stay as they are in the database.
- **Before making the repo private**, release and install a version whose
  updater can authenticate. Otherwise sites stop seeing updates.

## Moving to the live site

Install `realcanvas.zip` from the latest GitHub release once (Appearance →
Themes → Add New → Upload); later versions arrive as normal updates. The *Home* page content, products and settings are in the database; move
them with Studio's sync / an export, or rebuild the Home page on live (it's
created automatically on first admin load if `realcanvas_home_created` isn't
set). Images inside the Home page point at the theme folder, so check the
domain in those URLs after a migration (WP-CLI `search-replace` fixes it).

## Placeholder content to replace

- `assets/images/hero-*.jpg`, `studio.jpg`, `art-*.png`: design mockups, not
  real products. Replace with real photos.
- Finish prices (+$10, +$15 …), "Ochre Bloom, 2026", links like
  `/custom-framing/`, `/newsletter/`, social URLs.
- `assets/images/hero.png` and `studio.png` belong to the old homepage and are
  no longer used.

## Fonts

Bodoni Moda and Instrument Sans, self-hosted from `assets/fonts/` (both SIL
Open Font License 1.1, via Fontsource). No Google Fonts requests.
