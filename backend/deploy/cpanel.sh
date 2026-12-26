#!/bin/bash
# Installs or updates the site on cPanel from this Git copy. See DEPLOY-GITHUB.md.
#
#   bash ~/supra-code/backend/deploy/cpanel.sh install    first time
#   bash ~/supra-code/backend/deploy/cpanel.sh            every update
#
# Optional settings: WEB=~/other-folder (default ~/suprememed.net), URL=https://example.com, PHP=/path/to/php
set -euo pipefail

stop() { echo "STOPPED: $*" >&2; exit 1; }

find_php() {
  local p
  for p in "${PHP:-}" /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php "$(command -v php || true)"; do
    if [ -n "$p" ] && [ -x "$p" ] && "$p" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' 2>/dev/null; then echo "$p"; return; fi
  done
  stop "PHP 8.3 or newer was not found. Ask your host for its path, then run again with PHP=/path/to/php in front."
}

make_env() {
  local url="${URL:-https://suprememed.net}" host
  host="${url#*://}"; host="${host#www.}"
  sed -e 's|^APP_ENV=.*|APP_ENV=production|' -e 's|^APP_DEBUG=.*|APP_DEBUG=false|' -e "s|^APP_URL=.*|APP_URL=$url|" \
    -e '/^DB_CONNECTION=/d' -e 's|^# DB_CONNECTION=.*|DB_CONNECTION=mysql|' -e 's|^# DB_HOST=.*|DB_HOST=localhost|' \
    -e 's|^# DB_DATABASE=.*|DB_DATABASE=CHANGE_ME|' -e 's|^# DB_USERNAME=.*|DB_USERNAME=CHANGE_ME|' -e 's|^# DB_PASSWORD=.*|DB_PASSWORD="CHANGE_ME"|' \
    -e 's|^MAIL_MAILER=.*|MAIL_MAILER=smtp|' -e "s|^MAIL_HOST=.*|MAIL_HOST=mail.$host|" -e 's|^MAIL_USERNAME=.*|MAIL_USERNAME=info@suprememed.net|' \
    -e 's|^MAIL_PASSWORD=.*|MAIL_PASSWORD="CHANGE_ME"|' .env.example > .env
  chmod 600 .env
}

copy_public() {
  local handler=""
  if [ -f "$WEB/.htaccess" ]; then
    # Kept once, in case the previous site had rules of its own.
    [ -f "$HOME/htaccess-before-supra" ] || cp "$WEB/.htaccess" "$HOME/htaccess-before-supra"
    # cPanel stores the domain's PHP version here. Losing it would switch the site to the wrong PHP.
    handler="$(sed -n '/^# php -- BEGIN cPanel-generated handler/,/^# php -- END cPanel-generated handler/p' "$WEB/.htaccess")"
  fi
  cp -R public/. "$WEB/" # Uploaded photos have their own names and stay where they are.
  if [ -n "$handler" ]; then printf '\n%s\n' "$handler" >> "$WEB/.htaccess"; fi
}

main() {
  local app php composer link mode="${1:-update}"
  WEB="${WEB:-$HOME/suprememed.net}" # Not public_html: on a shared account that is another website.
  app="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd -P)"
  link="$(dirname "$WEB")/supra-app"
  cd "$app"

  [ "$mode" = install ] || [ "$mode" = update ] || stop "Use 'install' or nothing."
  [ -d "$WEB" ] || stop "The website folder $WEB does not exist. Set it with WEB=~/folder in front."
  [ ! -f "$WEB/wp-config.php" ] || stop "$WEB contains a WordPress site. Check that this is the right folder."
  case "$app/" in "$(cd "$WEB" && pwd -P)"/*) stop "This Git copy is inside the public website folder. Clone it into your home folder instead.";; esac
  if [ -e "$link" ] && [ "$(cd "$link" && pwd -P)" != "$app" ]; then
    stop "$link already exists and is a different copy (from a zip upload?). Rename it first, and copy its .env into $app if you want to keep its settings."
  fi
  echo "Website folder: $WEB"
  if [ "$mode" = update ] && [ ! -f .env ]; then stop "No .env file yet. Run this with 'install' first."; fi

  php="$(find_php)"
  echo "PHP: $php"
  composer="$(command -v composer || true)"
  [ -n "$composer" ] || { [ -f "$HOME/composer.phar" ] && composer="$HOME/composer.phar"; } || stop "Composer was not found. See 'If something goes wrong' in DEPLOY-GITHUB.md."

  if [ "$mode" = update ]; then echo "Getting the newest code..."; git pull --ff-only; fi

  echo "Installing packages..."
  local run=("$php" "$composer")
  # Some hosts wrap Composer in a shell script. Run that directly, with the right PHP first in the path.
  if head -n 1 "$composer" | grep -qaE '^#!.*[/ ](ba|da)?sh'; then run=("$composer"); fi
  PATH="$(dirname "$php"):$PATH" "${run[@]}" install --no-dev --no-interaction --no-progress --optimize-autoloader --quiet
  [ -f vendor/autoload.php ] || stop "Composer did not install the packages."

  [ -f .env ] || make_env
  if grep -q '^APP_KEY=$' .env; then "$php" artisan key:generate --force --quiet; fi
  if grep -q CHANGE_ME .env; then
    echo
    echo "Now fill in your settings:  nano $app/.env"
    echo "Replace every CHANGE_ME, save, then run this same command again."
    exit 0
  fi

  if [ "$mode" = update ]; then "$php" artisan down --quiet; trap '"'"$php"'" artisan up --quiet' EXIT; fi
  echo "Updating the database..."
  "$php" artisan migrate --force
  if [ "$mode" = install ]; then "$php" artisan db:seed --force; fi

  echo "Copying website files to $WEB..."
  copy_public
  [ -e "$link" ] || ln -s "$app" "$link"
  "$php" artisan optimize:clear --quiet

  echo
  echo "Done: $(git log -1 --format='%h %s')"
  if [ "$mode" = install ]; then echo "Create your login:  cd $app && $php artisan supra:admin you@example.com"; fi
}

# In a function so that git pull can replace this file while it runs.
main "$@"; exit
