# Meridian WordPress theme — 0.1.1

A classic PHP parent theme with Gutenberg-first content authoring, designed for managed Catholic parish and diocesan sites. Based on the visual language of the Meridian Astro prototype, not a copy of any proprietary Diocesan theme. This is a first implementation intended for staging and review, not a certified fleet release.

## Changes in 0.1.1

Only Ministries and Staff are registered by Meridian. Native Posts remain for news. The twelve removed CPTs are no longer registered; no stored posts, terms or metadata are deleted. Existing test content from 0.1.0 may need migration, and pages using the removed Events or Bulletins blocks need replacement with the relevant plugin blocks. No changes to the GIS, events or bulletin plugins themselves.

## Installation

1. On a staging site running WordPress 6.7+ and PHP 8.1+, install licensed ACF **PRO** 6.6+ (ACF Blocks v3 and repeaters/options pages required). Install Gravity Forms and Simple Calendar if the site needs those features. Plugin packages/licences are not included.
2. Upload `Meridian-Parent.zip` through Appearance → Themes → Add New → Upload Theme. The installed folder must be named `meridian`.
3. Upload and activate `Meridian-Child.zip`. Rename the child folder/theme metadata per client if desired, but leave `Template: meridian` unchanged. The parent automatically enqueues the child stylesheet.
4. As an administrator, go to Appearance → Meridian Starter. Choose Parish or Diocese, optionally assign the new homepage and menu, then create starter pages. This never overwrites existing page content. It does not publish fake addresses, staff, Mass schedules or donations. Leave the checkboxes clear if an existing site's homepage/menu must not change.
5. Fill Site Information (logo, parish name, contact, schedules, optional client navigation). Set Theme Settings and Dev Settings. Populate the post types; adjust each archive's Settings submenu. Use the Meridian category in the block inserter / Patterns when building additional pages.
6. Configure real form and calendar IDs in the relevant blocks. Verify giving, social links and external feeds. Use Settings → Permalinks → Save if migrating or changing archive slugs. Enable backups and test a release on staging before production.

## Permissions

- **Client Editors:** normal WordPress Editor permissions for pages, posts, CPT records, uploads, terms, Site Information, archive content/settings and ordering. Can enable client-editable navigation under Site Information; alternatively administrators manage the ordinary WordPress menus. Use an Editor-derived role rather than Administrator. Clients cannot access the design or developer option pages or the starter wizard. ACF admin UI and custom color/typography controls are hidden; protected ACF writes and WordPress option writes are guarded server-side. Unfiltered HTML is disabled for non-admins by this theme. Editors can still choose content structures (e.g. card grid vs list) as expected in Gutenberg.
- **Agency administrators:** `manage_options` capability controls Theme Settings (six palette presets, five color overrides, heading/body fonts, base size, corner style, section spacing, hero style), Dev Settings (library version pins and source switches) and starter page creation. Theme preview includes a contrast hint, not an accessibility certification.
- **Plugin-specific access:** this theme does not grant Gravity Forms entry access, Google Calendar credentials, plugin installation, ACF field group management, or administrator privileges. Grant only necessary capabilities with a role plugin. Consider per-site roles in multisite; a WordPress administrator cannot be restricted from administering their own site by this theme alone.
- Options are separate ACF storage namespaces: `meridian_site`, `meridian_design`, `meridian_dev`, `meridian_type_{post_type}`. Do not rename the keys after rollout. Local field keys are deterministic and defined in PHP; do not modify them on live sites via the ACF UI.

## Content model

Standard Pages and Posts remain native; news uses Posts (native sticky UI). Two custom post types use `md_` prefixes to avoid common collisions. Every CPT has Gutenberg, featured images, excerpts, revisions, manual order, a separate category taxonomy, sticky field, public archive, single page and archive settings submenu.

| Key | Archive | Main fields |
| --- | --- | --- |
| md_ministry | /ministries/ | contact, address, role, website, related staff |
| md_staff | /staff/ | role, contact, hours, photo |

The registry in `inc/content-types.php` is extensible with `meridian/content_types`. Each CPT's category key is `{post_type}_cat`; native posts use `category`. Do not use a regular page with the exact same slug as a registered archive. For fully block-built landing pages, choose a different page slug and insert the corresponding collection/directory block, or override the archive template in the child theme. No separate named page templates are needed.

### Images and ordering

- Single/page header: explicit page header → first manually ordered category's configured header (where applicable) → type archive header → global header → global featured → solid color title band. Category archive: own category header → type archive header → global header → global featured → solid color. Type archive: configured archive header → global header → global featured → solid color. The featured image is not automatically promoted to that item's page header.
- Card thumbnail: native featured → first ordered category thumbnail → type default card image → global featured → bundled decorative sanctuary SVG. Staff cards use a portrait crop. WordPress handles uploaded image sizes, srcset and media library alt text; decorative linked thumbnails/headers use empty alt intentionally because the title provides context.
- Every post/CPT menu has **Reorder items & categories**. Drag with the handle or use Up/Down buttons, then save. Sticky items come first, followed by saved manual order and finally unordered items. Native posts use WordPress sticky; CPTs use their ACF Sticky / featured item field. Categories are stored in term meta and preserve parent assignments. New/unordered content is not excluded. Ordering applies to Meridian archives/collections, not arbitrary third-party queries with their own order.
- Searchable Directory blocks search only loaded records (max 500) and provide a link to the full paginated archive when truncated. This is not a geocoded radius search or external directory integration. Use a dedicated search solution for very large diocesan directories.

## Blocks and patterns

18 ACF blocks: Hero, Quick Links, Welcome & Mass Times, Mass Times, Contact & Address, Feature Cards, Content Collection, Searchable Directory, Image & Text, Giving / CTA, Simple Calendar, Gravity Form, Accordion / FAQ, Card Carousel, Announcement, Livestream / Media, External News Feed, Parish & School Finder. Standard Gutenberg blocks remain available. The ACF fields provide editable content and controlled layouts, not arbitrary custom CSS. 10 dynamic patterns plus one core-block fallback pattern are included. Pattern links are starter suggestions, so review them before launch.

The Simple Calendar wrapper uses `[calendar id="…"]`; it requires a valid calendar and the plugin's Google/ICS credentials as applicable. Gravity Forms uses the native `gravity_form` API. Native Gravity Forms blocks and native shortcodes can also be used. The RSS block uses WordPress fetch_feed with safe URL validation and WordPress caching; it is not a guaranteed integration with any particular publisher. Livestream accepts supported WordPress oEmbed providers; arbitrary embeds are not enabled. The GIS, bulletin and event plugins own their data and presentation. Use their native blocks/shortcodes or links to their pages. The optional Parish & School Finder block is simply a configurable link panel for GIS destinations; it does not query GIS or invent archive URLs. The announcement and accordion blocks are editable inline content, not CPTs. No proprietary plugin shortcode or API is assumed.

## Maintainability and child themes

```
meridian/
  functions.php               # bootstrap only
  inc/
    setup.php                 # theme support, common utilities, navigation
    content-types.php         # registry and taxonomies
    settings.php              # options pages, design tokens, authorization
    fields.php                # version-controlled ACF field groups
    images.php                # image resolution and fallbacks
    query.php                 # archive/grid priority and term ordering
    ordering.php              # ordering admin UI and AJAX
    assets.php                # asset loading, version pins and integrations
    blocks.php                # definitions, field helpers and registration
    patterns.php              # editable starter layouts
    starter.php               # opt-in starter setup
    admin.php                 # dependency notices, design preview
  assets/css/                 # tokens, base, layout, components, blocks,
                              # integrations, responsive, admin
  assets/js/                  # navigation, search, carousel, admin ordering/design
  assets/images/              # fallback artwork
  blocks/<block>/             # block.json and render.php
  patterns/                   # core fallback patterns
  template-parts/             # shared brand, header, cards, details, schedule, contact
  page.php / single.php / archive.php / home.php / search.php / 404.php / index.php
  header.php / footer.php / searchform.php / theme.json / style.css
meridian-child/
  functions.php
  style.css
```

CSS only. No SCSS, Tailwind, build-time package manager or generated asset compilation required. Client-specific changes belong in a child theme:

- Add custom CSS to `meridian-child/style.css` (or enqueue additional CSS files from its functions.php).
- Override a template part by copying its relative path into the child, e.g. `template-parts/card.php`; override an entire archive by using `archive-md_ministry.php` or a single via `single-md_staff.php` only when needed. Parent templates are intentionally generic.
- Override a block renderer by providing `blocks/<slug>/render.php` in the child; override `block.json` as well only if metadata must change. Hooks `meridian/after_header` and `meridian/before_footer`, filters `meridian/content_types`, `meridian/post_type_args`, `meridian/theme_tokens`, `meridian/block_definitions`, `meridian/library_url` enable extensions without touching parent files.
- For client-specific CPT fields, use a child hook on `acf/init` and unique field keys. For shared changes, version the parent, release once and deploy to all child sites. Avoid editing local field groups or template files in production.
- Font Awesome defaults to 6.7.2; Slick defaults to 1.8.1; jQuery UI defaults to the **WordPress-bundled** version plus matching theme CSS. Dev Settings supports pinned custom jQuery UI CDN version (default suggestion 1.13.3) but defers to core if another enqueued script depends on a core UI module. It never replaces core jQuery or core admin assets. CDN pins are syntax-validated, not remotely verified; use known released versions. For production, self-host approved assets on the agency CDN via `meridian/library_url` filter and keep licenses/asset files together. CDN packages are not bundled; if offline or blocked, content still works, but icons/carousels can degrade.
- Use a private source repository for the parent, tag releases, and deploy through a controlled update service or managed WP-CLI pipeline (e.g. `wp theme install /path/Meridian-Parent.zip --force` on staging then approved production batches). `Update URI` prevents a similarly named WordPress.org theme from replacing this one; it is not an update feed. Automatic fleet update infrastructure is not included.
- For long-term portability, consider moving the content registry, field schemas and ordering into a small companion plugin before the fleet rollout. This initial version intentionally installs as a theme; data remains in the database on switch, but CPTs and ACF blocks require Meridian or equivalent registrations to be available. Existing Diocesan CPT names/data require an explicit migration map; none of the original backend schemas were accessible for verification.

## Suggested optional plugins

- MainWP (or your existing fleet tooling): staged updates, centralized health checks and backups across client installations.
- Members: assign Editor-derived roles and selected Gravity Forms/calendar capabilities without making clients administrators.
- Admin Columns (Pro if needed): useful list columns for staff roles, ministry contacts and other ACF metadata. Do not add another ordering plugin unless you intentionally disable Meridian's ordering logic.
- Redirection: migration redirects for old staff, ministry, bulletin and category URLs.
- The SEO Framework or your existing SEO plugin: XML sitemap, metadata, canonical URLs; choose one.
- WP Mail SMTP (or managed transactional mail): reliable form notifications. Configure service credentials and test submissions.
- Two-Factor or your organization's authentication plugin: protect agency accounts.

## Verification and release gate

PHP 8.4 syntax lint, JavaScript syntax checks, block JSON parsing, ZIP integrity and the dependency-free registration harness were run locally. `php tests/meridian/smoke.php` exercises mocked WP/ACF registration, unique field keys and serialized patterns, theme token sanitization, settings access guards and image fallback resolution. It is **not** a live WordPress/ACF integration test.

The build environment cannot download WordPress or licensed plugins. Before deployment, test on actual supported WordPress/PHP versions with ACF PRO, Gravity Forms and Simple Calendar enabled: install/activate both themes, create both starter layouts, save/reload all ACF blocks and settings, test Editor vs Administrator access and crafted writes, publish each CPT and category, verify single/archive URLs and pagination, verify sticky/ordering across pages, test image uploads and fallbacks, check keyboard/mobile navigation, run accessibility and browser smoke tests, confirm child overrides, test form submissions/calendar display, and simulate parent upgrades/rollback. Do not deploy across the fleet until these pass. The baseline CPTs were inferred from publicly visible reference modules; match the registry and migrations against the actual production schemas before adopting it.
