#!/usr/bin/env bash
# Upload Go Italia Trips to its Hostinger site. Usage: bash scripts/deploy.sh
# Logs in with the SSH key ~/.ssh/hostinger_ed25519 (or GIT_SSH_KEY); GIT_SSH_PASSWORD='...' still works as a fallback.
# Files are copied straight to the server over SSH (nothing is pushed to GitHub). Server details come from
# .deploy.env (git-ignored); no key or password is ever stored in the repo. Commit your work first: only committed files are sent.
set -euo pipefail
cd "$(dirname "$0")/.."
source .deploy.env   # GIT_SSH_HOST, GIT_SSH_PORT, GIT_SSH_USER, GIT_REMOTE_APP, GIT_URL

KEY="${GIT_SSH_KEY:-$HOME/.ssh/hostinger_ed25519}"; ASK=""; trap '[ -n "$ASK" ] && rm -f "$ASK" || true' EXIT
if [ -n "${GIT_SSH_PASSWORD:-}" ]; then
  ASK="$(mktemp)"; printf '#!/bin/sh\necho "$GIT_SSH_PASSWORD"\n' > "$ASK"; chmod +x "$ASK"
  export SSH_ASKPASS="$ASK" SSH_ASKPASS_REQUIRE=force DISPLAY=x GIT_SSH_PASSWORD
  SSH=(ssh -p "$GIT_SSH_PORT" -o PubkeyAuthentication=no "$GIT_SSH_USER@$GIT_SSH_HOST")
elif [ -f "$KEY" ]; then
  SSH=(ssh -p "$GIT_SSH_PORT" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$GIT_SSH_USER@$GIT_SSH_HOST")
else
  echo "No SSH key at $KEY and no GIT_SSH_PASSWORD set" >&2; exit 1
fi
PHP=/opt/alt/php84/usr/bin/php

echo "== build assets"; npm run build >/dev/null
echo "== upload"
# tracked files except tests, videos, old German logos; public/.htaccess is kept as it is on the server (it selects PHP 8.4)
{ git ls-files | grep -vE '^(tests/|public/videos/.*\.mp4|public/images/logo/go-germany|public/\.htaccess)'; find public/build -type f; } \
  | tar czf - -T - | "${SSH[@]}" "set -e; cd $GIT_REMOTE_APP && tar xzf - && $PHP \$(which composer) install --no-dev -o -n -q && $PHP artisan migrate --force && $PHP artisan optimize >/dev/null"
echo "== live check (503 = maintenance mode is on)"; curl -s -o /dev/null -w "%{http_code}\n" "$GIT_URL"
