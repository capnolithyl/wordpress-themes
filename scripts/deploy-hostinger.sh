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
