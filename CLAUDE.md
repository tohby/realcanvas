# Real Canvas theme

Custom WooCommerce block theme for realcanvasofficiel.com, an online store
selling handcrafted framed posters. Standalone block theme (no parent, no page
builder). The design source of truth is the Figma file "Real Canvas — Website
Design": https://www.figma.com/design/vGYmNDTMzIv5eFQnODanfl

Local site: WordPress Studio, site folder `~/Studio/real-canvas-officiel`
(SQLite, WordPress 7.2). This theme lives at `wp-content/themes/realcanvas`.

## Commands

Always use `studio wp`, never a bare `wp` (see the site's STUDIO.md).
Run from the site root `~/Studio/real-canvas-officiel`:

```bash
studio status                                   # URL + admin login
studio wp theme activate realcanvas
studio wp plugin list --status=active
studio wp eval 'realcanvas_create_home_page();' # rebuild Home page (only if option realcanvas_home_created is unset)
studio wp option delete realcanvas_home_created # allow the Home page to be rebuilt
studio wp post list --post_type=wp_template,wp_template_part,wp_global_styles --fields=ID,post_name,post_type
                                                # DB overrides of theme files (should be empty)
npm install                                     # in the theme folder, once: block build tools
npm run start                                   # rebuild blocks while editing src/blocks
npm run build                                   # build/blocks (committed; run before every commit that touches src/)
php -l functions.php                            # syntax check after PHP edits
```

## The core rule

**Design lives in files. Content lives in the database.** Never solve a design
problem by editing content in the database, and never put content the shop
owner should edit into a template file.

| Concern | File |
|---|---|
| Colours, fonts, font sizes, spacing, button + heading styles | `theme.json` |
| Things theme.json can't do (frames, placards, WooCommerce grid tweaks) | `assets/css/theme.css` |
| Header / footer | `parts/header.html`, `parts/footer.html` |
| Page layouts | `templates/*.html` (homepage uses `page-canvas.html`) |
| Homepage sections | `patterns/*.php`, copied into the **Home** page once |
| Hero slider block | `src/blocks/*` (source), `build/blocks/*` (built, never edit) |
| Block registration, collection counts, hero images, newsletter form lookup | `inc/blocks.php` |
| Product card markup (stage, meta line, finish dots) | `inc/woocommerce.php` |
| Editor guardrails, block styles, Home page setup | `functions.php` |
| Logo, reversed logo, favicon (Appearance → Brand) | `inc/brand.php`, `assets/brand/` |
| Updates from GitHub releases (see README, *Releasing an update*) | `inc/updater.php`, `.github/workflows/theme.yml` |

## Design tokens (match Figma, don't invent new ones)

Colours (theme.json slugs): `wall` #F3EEE6 (page bg), `wall-deep` #E8E0D3,
`paper` #FBF8F3, `ink` #161412 (text), `ink-muted` #6E675F, `line` #DDD5C8,
`accent` #00706F ("Accent (teal)", the only UI accent), `accent-on-dark`
#7CC4C1 ("Accent on dark", only on `ink` backgrounds), `frame-black` #1E1A17.

Where the accent goes: eyebrow labels (`accent` on light sections,
`accent-on-dark` on ink), the italic emphasis word in headlines, the hero
placard number, the active progress bar, the header's current-page line and cart badge, button and link
hover. On ink sections: ✦ separators in the category strip, studio
numerals and links, footer column headings.

Logo colours: teal #008080 + coral #FF6F61. They live **only inside the logo
files** and are not in the editor palette; teal reaches the UI only through
`accent`. The logo is a `core/site-logo` block (header 46px tall, 33px in
the compact header; footer 46px, 39px on phones, with the `is-style-reversed` block style),
locked in both parts.

## Hero slider (`realcanvas/hero-slider`)

- Parent block: InnerBlocks of `realcanvas/hero-slide` only, 1 to 5 slides,
  three by default. Keep `ancestor` (not `parent`) in the slide's block.json:
  `parent` lets WordPress insert past the maximum.
- Slide attributes: `imageId`, `imageUrl`, `imageAlt` (required, locks saving),
  `defaultImage` (bundled file name), `eyebrow`, `headline`, `emphasis`,
  `headlineEnd` (one line each), `body`, `primaryText`/`primaryUrl`,
  `secondaryText`/`secondaryUrl`, `placardNumber`, `placardTitle`,
  `placardMeta`. No colour, font or spacing controls: keep it that way.
- Both are dynamic (`render.php`), so markup changes never invalidate content.
  Only slide 1 is an `<h1>`; its photo is eager with high fetch priority.
- **Decision:** Splide for behaviour, plain CSS for animation (`is-active` and
  `--i`, in `style.scss`). No Swiper, Slick, GSAP, jQuery or CDN. `FADE` in
  `view.js` must equal `--rc-fade`.

## Brand assets (`inc/brand.php`)

- Appearance → Brand (`manage_options`, Settings API, group
  `realcanvas_brand`). Fields: light logo = core option **`site_logo`**,
  reversed logo = theme option **`realcanvas_logo_reversed`** (attachment
  ID), site icon = core option **`site_icon`**. Don't re-register the two
  core options; the page adds them via `allowed_options` and validates them
  in `sanitize_option_*` only while this page is saving.
- **Footer swap:** a `render_block_core/site-logo` filter. A block with class
  `is-style-reversed` gets the `realcanvas_logo_reversed` image
  (`wp_get_attachment_image`, alt = site name, `loading="lazy"`), falling back
  to `assets/brand/logo-reversed.png`. Any other site-logo block with no
  `site_logo` set renders `assets/brand/logo-colour.svg`.
- Favicon: core's `wp_site_icon()` when `site_icon` is set; otherwise the
  theme prints `assets/brand/site-icon-512.png` (icon + apple-touch-icon).
  Never print icon tags when `has_site_icon()` is true.
- "Restore theme defaults" imports the PNGs once (meta key
  `_realcanvas_brand_default`) and is idempotent.
- Never enable SVG uploads (no sanitiser). Bundled SVGs in `assets/brand/`
  are fine.

**No new accent colours. Artwork is the colour; the UI stays neutral.**

Fonts: `display` = Bodoni Moda (variable weight + optical size, headings,
italics for emphasis; `font-optical-sizing: auto`), `body` = Instrument Sans
(labels and buttons SemiBold, uppercase, 0.14em). Self-hosted in `assets/fonts/`. Do not add Google
Fonts or any other font.

Font size slugs: `label`, `small`, `medium`, `large`, `display-s`,
`display-m`, `display-l`, `display-xl`. Spacing slugs: `10`–`60`.
Layout: content 760px, wide 1200px, set only in `theme.json`
(`settings.layout`; gutter in `styles.spacing.padding`). Never type those
numbers anywhere else: sections use
`"contentSize":"var(--wp--style--global--wide-size)"`, CSS uses the same
variable, the header uses `--rc-edge-left/right`. Edge-to-edge blocks use
`"align":"full"`, never `100vw` or negative margins. Buttons are square (no radius),
uppercase, letter-spaced. Shadow preset: `frame`.

Art direction: a gallery, not a catalogue. Calm off-white walls, lots of
space, big high-contrast serif headlines, every poster shown matted and framed with a
soft shadow. Section headers use an "eyebrow" label (`is-style-eyebrow`) above
the heading, e.g. "01 — Collections".

Block styles registered in `functions.php`: `core/image` → `framed`,
`core/paragraph` → `eyebrow`, `core/group` → `placard`,
`core/site-logo` → `reversed`. Product images are
framed automatically by CSS.

## Rules for writing block markup

- Hand-written block markup must match exactly what the block's save function
  outputs, or the editor shows "This block contains unexpected content". Every
  attribute in the `<!-- wp:... {json} -->` comment must have its matching
  class/style in the HTML, and nothing extra. When unsure, build the block in
  the editor, copy it via Code editor, and paste it into the file.
- Never add inline styles to blocks that aren't produced by block attributes.
  Put extra styling in `assets/css/theme.css` with a class.
- Use preset references (`var:preset|color|ink`, `var:preset|spacing|50`),
  not raw hex or px, except where Figma has a one-off value.
- Every homepage section pattern has a top-level Group with
  `"templateLock":"contentOnly"` and a `metadata.name`. Keep it that way.
- New patterns: `patterns/<slug>.php`, header with Title, Slug
  `realcanvas/<slug>`, Categories `realcanvas`. Theme images via
  `get_theme_file_uri( 'assets/images/...' )`.
- Don't create `templates/front-page.html` or `home.html`. They would
  override the Home page and push homepage editing back into the Site Editor.

## Template drift (the main gotcha)

When a template, template part or global styles is saved in the Site Editor,
WordPress stores a database copy that overrides the theme file. If a file edit
"does nothing":

1. Check for DB overrides with the `studio wp post list ...` command above.
2. If the DB version has changes worth keeping, export them into the files
   with Create Block Theme → Save Changes to Theme.
3. Then delete the override (Site Editor → template → ⋮ → Reset, or
   `studio wp post delete <ID> --force`).

Pattern changes don't update the existing Home page (patterns are copied in
once). To apply a redesigned section, replace that section on the Home page,
or delete the page, unset `realcanvas_home_created` and rebuild it, but only on
local, never on live content without asking.

## Shop owner guardrails (don't weaken these)

In `theme.json` and `functions.php`: no custom colours, gradients, duotone,
font sizes or spacing; no default palette; no core or remote patterns; Font
Library and Openverse disabled; non-admins can't open the Site Editor,
can't unlock blocks and have no Code editor. The owner uses a **Shop Manager**
account. Any new feature must keep him editing content only.

## WooCommerce

- WooCommerce provides the shop, product, cart and checkout templates. They
  inherit theme.json styles plus `theme.css`. A custom
  `templates/single-product.html` matching the Figma product page is still to
  do.
- Product cards read the product attributes *Size* and *Finish*; finish dot
  colours are `.rc-finish-dot--{slug}` in `theme.css`.
- Homepage "Now showing" uses the `[products]` shortcode (8 newest, 4 columns).
- Prices in USD for now. Placeholder prices/specs in patterns must be confirmed
  with the owner before launch.

## Before you finish a change

- `php -l` on edited PHP files; `theme.json` must be valid JSON.
- Load the page in the browser and check the editor for block validation
  warnings on any pattern or template you touched.
- Check mobile (390px) as well as desktop (1440px); the Figma file has both.
- Keep `README.md` in sync if you change how the theme is organised.

## Don't

- Don't edit WordPress core, Studio files (`wp-config.php`,
  `wp-content/db.php`, `wp-content/database/`) or other themes.
- Don't add a page builder, starter theme or parent theme.
- Don't reproduce copyrighted artwork or real artists' posters in theme
  assets; images in `assets/images/` are placeholders.
