# WordPress Themes

Reusable, CSS-only WordPress themes and child themes. Each theme has its own installable directory under `themes/`. No WordPress core, uploads, database dumps, commercial plugin packages, or credentials belong in this repository.

## Collection

- `themes/meridian/`: Meridian 0.1.1 parent theme (Catholic parish and diocesan websites).
- `themes/meridian-child/`: starter child theme, used for the test site; create client-specific copies for production.
- `tests/meridian/`: dependency-free registration and configuration tests.
- `scripts/`: shared validation, packaging and deployment tools.
- `.github/workflows/`: CI and Hostinger staging deployment.

Meridian registers only Ministries (`md_ministry`) and Staff (`md_staff`). Posts are native. GIS owns parishes, schools, offices and jobs; separate plugins provide bulletins and events. Use plugin blocks/shortcodes rather than duplicate CPTs. Other pages use Gutenberg and patterns. ACF PRO is required for Meridian's custom blocks and options. Gravity Forms and Simple Calendar are supported, not bundled. See [Meridian documentation](themes/meridian/README.md).

## Development

Run `bash scripts/validate.sh` with PHP 8.1+, Node and Python 3 installed. It validates every theme's PHP, JS, JSON and runs each smoke test. Add future themes as additional direct children of `themes/`, each with its own style.css and optional child theme. Include a smoke test in `tests/<theme>/smoke.php`.

## Staging: wp.marcusborger.com

Main-branch pushes affecting theme files, scripts, tests or the workflow trigger validation, ZIP packaging and deployment to the existing WordPress installation. Pull requests validate and package without deployment. A manual workflow dispatch on main also works. Each theme is synced separately to its own directory. This never syncs WordPress core, uploads, plugins, other installed themes, or database content. Stale tracked-theme files are removed inside that theme's directory; do not edit those folders directly on staging. Deployments are serialized.

### One-time GitHub setup

Open Settings → Secrets and variables → Actions and create repository secrets:

| Secret | Value |
| --- | --- |
| HOSTINGER_HOST | SSH hostname or IP from Hostinger hPanel |
| HOSTINGER_USERNAME | SSH username |
| HOSTINGER_SSH_PORT | SSH port from hPanel |
| HOSTINGER_SSH_KEY | Dedicated private SSH key authorized on that account (unencrypted for CI) |
| HOSTINGER_HOST_FINGERPRINT | Trusted SSH server public key fingerprint, SHA256:... |
| HOSTINGER_TARGET | Absolute filesystem path of the **WordPress root** for wp.marcusborger.com, containing wp-includes and wp-content (not the themes directory) |

Enable SSH access in hPanel and authorize the deployment public key. Confirm the actual document root in hPanel or through SSH; do not assume a path or reuse the static portfolio site's deployment target. Obtain the server fingerprint through a trusted Hostinger source or an already verified SSH connection, not an unverified first scan. The workflow refuses to connect if the scanned key does not match the configured fingerprint. Hostinger must have rsync installed and the account must have write access to wp-content/themes.

After secrets are configured, run the **Validate and deploy themes** workflow manually from the Actions tab on main. Missing secrets leave deployment skipped, not successful. On the first deployment install licensed ACF PRO and any needed plugins through WordPress, then activate Meridian Child under Appearance → Themes and run Appearance → Meridian Starter. Activation and database changes are intentionally manual; deployment updates files only. If a theme is already active, new files take effect on deployment. Clear host/cache plugin caches if needed. Check the site and wp-admin after each deployment.

ZIPs are available in workflow artifacts even without deployment credentials. Revert a faulty commit on main to redeploy the prior source. Keep Hostinger backups and test updates before releasing them to production; this pipeline targets the development site only, not client sites.


## Theme Studio gallery

The staging root is a gallery, independent of any theme ZIP. Meridian is served at
https://wp.marcusborger.com/meridian/ using the existing WordPress installation.
WordPress core, plugins, uploads, database and admin remain at their existing
locations (wp-admin at the root). A staging-only MU plugin scopes front-end
home URLs to /meridian/ and renders the root gallery. A tiny front controller
in /meridian/ boots the original WordPress installation; old ministry/staff
and demo-page paths redirect to their prefixed equivalents.

The deployment builds the gallery catalog automatically from every parent
theme in the repository. Child themes and unmanaged WordPress themes are
excluded. Optional presentation metadata lives in staging/catalog/<slug>.json.
Meridian is live when Meridian or its child is active. For another parent
theme, provision its own WordPress installation in /<slug>/, install/activate
that theme and seed its content. The card is shown as in development until
an independent installation is present. Do not globally switch the active
theme of the existing Meridian site. Future installation provisioning and
deployments to those installations require their own explicit setup.

Gallery files are deployed only to staging; they are not in distributable theme
ZIPs. To roll back the gallery, remove wp-content/mu-plugins/theme-gallery.php
and the managed /meridian/index.php front controller (do not remove the
WordPress root). Existing site URLs and data are not modified. The root gallery
is noindex; old URLs use temporary redirects during staging.

## Vesper and shared theme builds

`theme-variants/vesper/` contains Vesper's independent design. `python3 scripts/build-themes.py` assembles a standalone `themes/vesper/` using the common Meridian functionality and the Vesper overrides. CI builds, validates, packages and deploys it automatically. Never edit the generated folder. Vesper's public `/vesper/` route selects its template only for that read-only frontend request and uses the existing fictional content. Admin remains Meridian; separate production installs have independent settings. This is an intentional shared-data exception for side-by-side church design comparisons. Other future themes may have separate installations as described above.

## Independent showcase appearance

Appearance → Showcase Content imports shared fictional data. Appearance → Meridian Design and Vesper Design edit theme-specific palettes, colors, fonts, sizing, corners and spacing without ACF PRO. Parent themes with a `design.json` manifest receive their own design screen automatically. The old shared palette is retained as a Meridian-only fallback; Vesper defaults to Electric Blue. Each theme has its own native option. Production ACF settings are separate and unchanged in storage.

### Frontend design preview

When showcase mode is enabled, a floating Design preview panel lets visitors try palettes, individual colors, fonts and text size. Overrides are stored only in per-theme browser sessionStorage and never written to WordPress. Reset removes that theme's preview and restores saved settings. On shared-data staging routes the theme links preserve the corresponding content path and supported search/category query. Full theme switches use regular navigation; palette previews are immediate. No preview controls appear when showcase mode is disabled.

## Aureum

Aureum is a cathedral-inspired standalone variant with its own design manifest and motion. The staging `/aureum/` route shares fictional content with Meridian and Vesper, not design settings. CI builds and deploys it automatically; its independent Appearance → Aureum Design screen and public design preview are discovered from the manifest and catalog.
