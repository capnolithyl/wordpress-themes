#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
for var in HOSTINGER_HOST HOSTINGER_USERNAME HOSTINGER_SSH_PORT HOSTINGER_SSH_KEY HOSTINGER_HOST_FINGERPRINT HOSTINGER_TARGET; do
  [[ -n "${!var:-}" ]] || { echo "::error::Missing $var"; exit 1; }
done
[[ "$HOSTINGER_HOST" =~ ^[a-zA-Z0-9][a-zA-Z0-9.-]*$ ]]
[[ "$HOSTINGER_USERNAME" =~ ^[a-zA-Z0-9_][a-zA-Z0-9_.-]*$ ]]
[[ "$HOSTINGER_SSH_PORT" =~ ^[0-9]{1,5}$ ]]
[[ "$HOSTINGER_HOST_FINGERPRINT" =~ ^SHA256:[A-Za-z0-9+/=]+$ ]]
target="${HOSTINGER_TARGET%/}"
[[ "$target" =~ ^/[a-zA-Z0-9_./-]+$ && "$target" != / && "$target" != *..* ]] || { echo 'Invalid WordPress root'; exit 1; }
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT
chmod 700 "$tmp"
printf '%s\n' "$HOSTINGER_SSH_KEY" | tr -d '\r' > "$tmp/key"
chmod 600 "$tmp/key"
ssh-keyscan -T 15 -p "$HOSTINGER_SSH_PORT" "$HOSTINGER_HOST" > "$tmp/scanned" 2>/dev/null
touch "$tmp/known_hosts"
while IFS= read -r line; do
  [[ "$line" != \#* && -n "$line" ]] || continue
  fp="$(printf '%s\n' "$line" | ssh-keygen -E sha256 -lf - | awk '{print $2}')"
  if [[ "$fp" == "$HOSTINGER_HOST_FINGERPRINT" ]]; then printf '%s\n' "$line" >> "$tmp/known_hosts"; fi
done < "$tmp/scanned"
[[ -s "$tmp/known_hosts" ]] || { echo 'Hostinger SSH key fingerprint mismatch'; exit 1; }
cat > "$tmp/config" <<EOF
Host theme-staging
  HostName $HOSTINGER_HOST
  User $HOSTINGER_USERNAME
  Port $HOSTINGER_SSH_PORT
  IdentityFile $tmp/key
  UserKnownHostsFile $tmp/known_hosts
  GlobalKnownHostsFile /dev/null
  StrictHostKeyChecking yes
  IdentitiesOnly yes
  BatchMode yes
  ConnectTimeout 20
EOF
echo 'Verifying SSH access and WordPress installation'
ssh -F "$tmp/config" theme-staging "test -f '$target/wp-includes/version.php' || { echo 'HOSTINGER_TARGET is not a WordPress root' >&2; exit 1; }; test -d '$target/wp-content/themes' && test ! -L '$target/wp-content/themes' && test -w '$target/wp-content/themes' || { echo 'WordPress themes directory is missing, a symlink, or not writable' >&2; exit 1; }; command -v rsync >/dev/null || { echo 'rsync is not available on the server' >&2; exit 1; }"
echo 'SSH and WordPress directory checks passed'
python3 scripts/build-themes.py
shopt -s nullglob
themes=(themes/*/style.css)
(("${#themes[@]}" > 0))
for style in "${themes[@]}"; do
  dir="$(dirname "$style")"
  slug="$(basename "$dir")"
  [[ "$slug" =~ ^[a-z0-9][a-z0-9-]*$ ]]
  dest="$target/wp-content/themes/$slug"
  ssh -F "$tmp/config" theme-staging "test ! -L '$dest' && mkdir -p '$dest' && test -d '$dest' && test -w '$dest'"
  echo "Deploying $slug"
  rsync -rtz --delete-delay --delay-updates --exclude='.git/' --exclude='.DS_Store' -e "ssh -F $tmp/config" "$dir/" "theme-staging:$dest/"
  ssh -F "$tmp/config" theme-staging "test -f '$dest/style.css'"
done
echo 'Theme files deployed. WordPress activation, database, plugins and uploads untouched.'


# Staging-only gallery. Keep WP core and the database in place. Refuse to replace an
# existing independent installation or an unmanaged front controller.
gallery="$target/wp-content/mu-plugins"
gallery_dir="$gallery/theme-gallery"
shim="$target/meridian/index.php"
ssh -F "$tmp/config" theme-staging "test ! -L '$gallery' && test ! -L '$gallery_dir' && test ! -L '$gallery/theme-gallery.php' && test ! -L '$target/meridian' && test ! -L '$shim' && test ! -e '$target/meridian/wp-load.php' && { test ! -e '$shim' || grep -q 'Theme Studio managed Meridian front controller' '$shim'; } && { test ! -e '$gallery/theme-gallery.php' || grep -q 'Plugin Name: Theme Gallery (staging only)' '$gallery/theme-gallery.php'; } && mkdir -p '$gallery_dir' '$target/meridian'"
vesper_shim="$target/vesper/index.php"
ssh -F "$tmp/config" theme-staging "test ! -L '$target/vesper' && test ! -L '$vesper_shim' && test ! -e '$target/vesper/wp-load.php' && { test ! -e '$vesper_shim' || grep -q 'Theme Studio managed Vesper front controller' '$vesper_shim'; } && mkdir -p '$target/vesper'"
aureum_shim="$target/aureum/index.php"
ssh -F "$tmp/config" theme-staging "test ! -L '$target/aureum' && test ! -L '$aureum_shim' && test ! -e '$target/aureum/wp-load.php' && { test ! -e '$aureum_shim' || grep -q 'Theme Studio managed Aureum front controller' '$aureum_shim'; } && mkdir -p '$target/aureum'"
mkdir -p "$tmp/gallery"
cp staging/theme-gallery/gallery.php staging/theme-gallery/gallery.css "$tmp/gallery/"
python3 scripts/build-gallery.py "$tmp/gallery/catalog.json"
echo 'Deploying staging theme gallery'
rsync -rtz --delay-updates -e "ssh -F $tmp/config" "$tmp/gallery/" "theme-staging:$gallery_dir/"
rsync -rtz --delay-updates -e "ssh -F $tmp/config" staging/meridian/index.php "theme-staging:$shim"
rsync -rtz --delay-updates -e "ssh -F $tmp/config" staging/vesper/index.php "theme-staging:$vesper_shim"
rsync -rtz --delay-updates -e "ssh -F $tmp/config" staging/aureum/index.php "theme-staging:$aureum_shim"
rsync -rtz --delay-updates -e "ssh -F $tmp/config" staging/theme-gallery.php "theme-staging:$gallery/theme-gallery.php"
echo 'Theme gallery deployed; WordPress core, stored URLs and database untouched.'
# Public checks are informational: HTTP caches or access restrictions can hide fresh deployments.
for path in / /meridian/ /meridian/ministries/ /vesper/ /vesper/ministries/ /aureum/ /aureum/ministries/; do
  marker='id="theme-gallery"'
  [[ "$path" == /meridian/ ]] && marker='meridian-showcase-home'
  [[ "$path" == /meridian/ministries/ ]] && marker='data-md-archive="md_ministry"'
  [[ "$path" == /vesper/ ]] && marker='vesper-showcase'
  [[ "$path" == /vesper/ministries/ ]] && marker='data-md-archive="md_ministry"'
  [[ "$path" == /aureum/ ]] && marker='aureum-showcase'
  [[ "$path" == /aureum/ministries/ ]] && marker='data-md-archive="md_ministry"'
  if curl -fsSL --max-time 20 "https://wp.marcusborger.com$path?utm_source=theme-studio-${GITHUB_SHA:-check}" -o "$tmp/page.html" && grep -q "$marker" "$tmp/page.html"; then
    echo "Verified public route $path"
  else
    echo "::warning::Could not verify public route $path; check caching and routing in browser"
  fi
done
