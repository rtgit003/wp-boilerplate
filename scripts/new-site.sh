#!/usr/bin/env bash
#
# Creates a complete WordPress site in MAMP from this boilerplate.
#
#   scripts/new-site.sh <folder> [--title "Site name"] [--email you@example.com]
#                                [--user admin-login] [--locale ro_RO] [--no-build]
#
# <folder> is the folder in htdocs and the local URL: client.md -> http://localhost:8888/client.md
#
# What it does: downloads WordPress, creates the database and wp-config.php, installs the
# plugins from plugins.txt, copies the theme and renames it for the project, creates the
# Home / News / Contact pages and the main menu, builds the assets, and makes the first
# git commit. Nothing is ever overwritten: it stops if the folder or database exists.

set -euo pipefail

BOILERPLATE="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
HTDOCS="${HTDOCS:-$(dirname "$BOILERPLATE")}"
MAMP_PORT="${MAMP_PORT:-8888}"
DB_HOST="${DB_HOST:-127.0.0.1:8889}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-root}"
MYSQL_BIN="${MYSQL_BIN:-/Applications/MAMP/Library/bin/mysql80/bin/mysql}"

# --- arguments -------------------------------------------------------------------------

FOLDER="${1:-}"
[[ -z "$FOLDER" || "$FOLDER" == -* ]] && { sed -n '3,14p' "$0" | sed 's/^# \{0,1\}//'; exit 1; }
shift

TITLE="" EMAIL="" ADMIN_USER="" LOCALE="ro_RO" BUILD=1
while [[ $# -gt 0 ]]; do
  case "$1" in
    --title)  TITLE="$2"; shift 2 ;;
    --email)  EMAIL="$2"; shift 2 ;;
    --user)   ADMIN_USER="$2"; shift 2 ;;
    --locale) LOCALE="$2"; shift 2 ;;
    --no-build) BUILD=0; shift ;;
    *) echo "Unknown option: $1" >&2; exit 1 ;;
  esac
done

[[ "$FOLDER" =~ ^[A-Za-z0-9][A-Za-z0-9._-]*$ ]] || { echo "Folder name: letters, digits, . _ - only." >&2; exit 1; }

SITE="$HTDOCS/$FOLDER"
URL="http://localhost:$MAMP_PORT/$FOLDER"
TITLE="${TITLE:-$FOLDER}"
EMAIL="${EMAIL:-$(git config user.email || true)}"
ADMIN_USER="${ADMIN_USER:-$(whoami)}"

# client.md -> theme "client-md", functions "client_md_", namespace "ClientMd", constants "CLIENT_MD_"
SLUG="$(echo "$FOLDER" | tr '[:upper:]' '[:lower:]' | sed -E 's/[^a-z0-9]+/-/g; s/^-+|-+$//g')"
[[ "$SLUG" =~ ^[0-9] ]] && SLUG="site-$SLUG"
PREFIX="${SLUG//-/_}"
CONST="$(echo "$PREFIX" | tr '[:lower:]' '[:upper:]')"
NAMESPACE="$(echo "$SLUG" | awk -F- '{ for (i = 1; i <= NF; i++) printf "%s", toupper(substr($i,1,1)) substr($i,2) }')"
DB_NAME="wp_${PREFIX}"
THEME_DIR="$SITE/wp-content/themes/$SLUG"

# --- checks ----------------------------------------------------------------------------

step() { printf '\n\033[1;34m==> %s\033[0m\n' "$*"; }
fail() { printf '\n\033[1;31m%s\033[0m\n' "$*" >&2; exit 1; }

for tool in wp node npm git; do command -v "$tool" >/dev/null || fail "Missing: $tool"; done
[[ -x "$MYSQL_BIN" ]] || MYSQL_BIN="$(command -v mysql || true)"
[[ -n "$MYSQL_BIN" ]] || fail "MySQL client not found (set MYSQL_BIN)."
[[ -e "$SITE" ]] && fail "$SITE already exists. Nothing was changed."
[[ -z "$EMAIL" ]] && fail "Admin email missing: pass --email or set git config user.email."

mysql_q() { "$MYSQL_BIN" -h"${DB_HOST%:*}" -P"${DB_HOST#*:}" -u"$DB_USER" -p"$DB_PASS" -N -e "$1" 2>/dev/null; }
mysql_q "SELECT 1" >/dev/null || fail "Cannot reach MySQL at $DB_HOST. Is MAMP running?"
[[ -n "$(mysql_q "SHOW DATABASES LIKE '$DB_NAME'")" ]] && fail "Database $DB_NAME already exists. Nothing was changed."

# WP-CLI runs on MAMP's PHP (same as the site) and without PHP 8.4 deprecation noise.
MAMP_PHP="$(ls -d /Applications/MAMP/bin/php/php8.3*/bin/php 2>/dev/null | sort -V | tail -1 || true)"
[[ -n "$MAMP_PHP" ]] && export WP_CLI_PHP="$MAMP_PHP"
export WP_CLI_PHP_ARGS="-d error_reporting=E_ALL&~E_DEPRECATED"

trap 'printf "\n\033[1;31mStopped at line %s.\033[0m Created so far: %s, database %s. Remove them by hand before retrying.\n" "$LINENO" "$SITE" "$DB_NAME" >&2' ERR

wp() { (cd "$SITE" && command wp --quiet "$@"); }

# --- WordPress -------------------------------------------------------------------------

step "WordPress ($LOCALE) in $SITE"
mkdir -p "$SITE"
wp core download --locale="$LOCALE"

cat > "$SITE/wp-cli.yml" <<YML
# WP-CLI settings for this project.
apache_modules:
  - mod_rewrite

# Production server over SSH. Fill it in once; then
#   wp @live plugin list                      runs WP-CLI on the server
#   npm run deploy (in the theme folder)      uploads the theme there (dry run; add -- --go)
# Format: host-alias/absolute/path/to/public_html  (user@host:port/path also works).
# The SSH host, user and key belong in ~/.ssh/config, never here.
# @live:
#   ssh: host-alias/home/user/domains/site.md/public_html
YML

wp config create --dbname="$DB_NAME" --dbuser="$DB_USER" --dbpass="$DB_PASS" --dbhost="$DB_HOST" \
  --dbcharset=utf8mb4 --locale="$LOCALE" --extra-php <<'PHP'
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_POST_REVISIONS', 10 );
PHP

step "Database $DB_NAME"
wp db create

ADMIN_PASS="$(openssl rand -base64 48 | tr -dc 'A-Za-z0-9' | cut -c1-24)"
wp core install --url="$URL" --title="$TITLE" --admin_user="$ADMIN_USER" --admin_password="$ADMIN_PASS" \
  --admin_email="$EMAIL" --skip-email

step "Settings"
wp option update timezone_string "Europe/Chisinau"
wp option update date_format "d.m.Y"
wp option update time_format "H:i"
wp option update blog_public 0                    # local copy: hidden from search engines
wp option update default_comment_status closed
wp option update default_ping_status closed
wp option update default_pingback_flag 0
wp rewrite structure '/%postname%/' --hard
wp post delete 1 2 3 --force >/dev/null 2>&1 || true   # sample post, page, privacy draft
wp plugin delete akismet hello >/dev/null 2>&1 || true

# --- plugins ---------------------------------------------------------------------------

step "Plugins"
PLUGINS=()
while IFS= read -r line; do
  line="${line%%#*}"; line="$(echo "$line" | xargs)"
  [[ -z "$line" ]] && continue
  if [[ "$line" == http*://*.zip ]]; then
    wp plugin install "$line"
    PLUGINS+=("$(basename "$line" .zip)")
  elif [[ "$line" == *.zip ]]; then
    wp plugin install "$BOILERPLATE/$line"
    PLUGINS+=("$(unzip -Z1 "$BOILERPLATE/$line" | head -1 | cut -d/ -f1)")
  else
    wp plugin install "$line"
    PLUGINS+=("$line")
  fi
done < "$BOILERPLATE/plugins.txt"
# Translations before activation, so what plugins create on activation (CF7's default
# form) comes out in the site language.
wp language plugin install --all "$LOCALE" >/dev/null 2>&1 || true
[[ ${#PLUGINS[@]} -gt 0 ]] && wp plugin activate "${PLUGINS[@]}"

# --- theme -----------------------------------------------------------------------------

step "Theme $SLUG (namespace $NAMESPACE)"
mkdir -p "$THEME_DIR"
rsync -a --exclude node_modules --exclude dist --exclude .vite-hot --exclude .DS_Store "$BOILERPLATE/theme/" "$THEME_DIR/"

# Rename the placeholders. The GitHub link (wp-boilerplate) is left as it is.
export SLUG PREFIX CONST NAMESPACE TITLE
find "$THEME_DIR" -type f \( -name '*.php' -o -name '*.js' -o -name '*.mjs' -o -name '*.scss' -o -name '*.css' -o -name '*.json' -o -name '*.md' \) -print0 |
  xargs -0 perl -CSD -pi -e '
    s/(?<![\w-])boilerplate_/$ENV{PREFIX}_/g;
    s/BOILERPLATE_/$ENV{CONST}_/g;
    s/(?<![\w-])Boilerplate(?=\\|\b)/$ENV{NAMESPACE}/g;
    s/(?<!wp-)(?<![\w])boilerplate(?![\w])/$ENV{SLUG}/g;
  '
# Theme shown as "Site title (Temelie)"; only the first sentence of the description changes. Byte mode (no -CSD): the title comes from %ENV as UTF-8 bytes.
perl -pi -e 's/^(Theme Name:\s*).*/$1$ENV{TITLE} (Temelie)/; s/^(Description:\s*)[^.]*\./$1Tema site-ului $ENV{TITLE}, construit\x{c4}\x{83} pe Temelie./;' "$THEME_DIR/style.css"
wp theme activate "$SLUG"
for t in $(wp theme list --field=name --status=inactive); do wp theme delete "$t" >/dev/null 2>&1 || true; done

if [[ "$BUILD" == 1 ]]; then
  step "npm install + build"
  (cd "$THEME_DIR" && npm install --no-audit --no-fund --loglevel=error && npm run build --silent)
fi

# --- content ---------------------------------------------------------------------------

step "Pages and menu"
HOME_ID="$(wp post create --post_type=page --post_status=publish --post_title='Acasă' --porcelain)"
NEWS_ID="$(wp post create --post_type=page --post_status=publish --post_title='Noutăți' --post_name='noutati' --porcelain)"
CONTACT_ID="$(wp post create --post_type=page --post_status=publish --post_title='Contact' --page_template='templates/contact.php' --porcelain)"
# Contact is built from fields (no block editor): intro text + the CF7 form.
FORM_ID="$(wp post list --post_type=wpcf7_contact_form --field=ID --posts_per_page=1 2>/dev/null | head -1 || true)"
wp post meta update "$CONTACT_ID" contact_intro "Scrie-ne și îți răspundem în cel mai scurt timp." >/dev/null
wp post meta update "$CONTACT_ID" _contact_intro field_contact_intro >/dev/null
if [[ -n "$FORM_ID" ]]; then
  wp post meta update "$CONTACT_ID" contact_form "$FORM_ID" >/dev/null
  wp post meta update "$CONTACT_ID" _contact_form field_contact_form >/dev/null
fi

wp option update show_on_front page
wp option update page_on_front "$HOME_ID"
wp option update page_for_posts "$NEWS_ID"

wp menu create "Principal" >/dev/null
for id in "$HOME_ID" "$NEWS_ID" "$CONTACT_ID"; do wp menu item add-post principal "$id" >/dev/null; done
wp menu location assign principal primary

# --- project files and git -------------------------------------------------------------

step "CLAUDE.md, .gitignore, git"
export URL DB_NAME
perl -pe '
  s/\{\{TITLE\}\}/$ENV{TITLE}/g; s/\{\{SLUG\}\}/$ENV{SLUG}/g; s/\{\{PREFIX\}\}/$ENV{PREFIX}/g;
  s/\{\{NAMESPACE\}\}/$ENV{NAMESPACE}/g; s/\{\{URL\}\}/$ENV{URL}/g; s/\{\{DB_NAME\}\}/$ENV{DB_NAME}/g;
' < "$BOILERPLATE/claude/CLAUDE.md.tpl" > "$SITE/CLAUDE.md"

cat > "$SITE/.gitignore" <<GIT
# Only our own code is versioned: WordPress core, uploads and third-party plugins are not.
/*
!/.gitignore
!/CLAUDE.md
!/wp-cli.yml
!/wp-content/
/wp-content/*
!/wp-content/themes/
/wp-content/themes/*
!/wp-content/themes/$SLUG/
# Own plugins: add them like this
# !/wp-content/plugins/
# /wp-content/plugins/*
# !/wp-content/plugins/our-plugin/

node_modules/
dist/
.vite-hot
.DS_Store
*.log
GIT

cat > "$SITE/.credentials.local" <<CRED
Local only (not in git).
Admin:    $URL/wp-admin/
User:     $ADMIN_USER
Password: $ADMIN_PASS
Database: $DB_NAME ($DB_USER@$DB_HOST)
CRED
chmod 600 "$SITE/.credentials.local"

(
  cd "$SITE"
  git init -q
  git add -A
  git commit -q -m "Initial site from wp-boilerplate"
)

trap - ERR
printf '\n\033[1;32mDone.\033[0m\n'
printf '  Site:     %s\n' "$URL"
printf '  Admin:    %s/wp-admin/  (user %s, password in %s/.credentials.local)\n' "$URL" "$ADMIN_USER" "$SITE"
printf '  Theme:    %s\n' "$THEME_DIR"
printf '  Dev:      cd "%s" && npm run dev\n' "$THEME_DIR"
