#!/bin/bash
# Deploy ke cPanel cvimpresia.com tanpa SSH: unggah rilis lewat API cPanel, lalu cron sekali-jalan memasangnya.
# Kredensial & rahasia ada di ~/.config/impresia (di luar repo):
#   cpanel.env  (CPANEL_*, SITE_DOMAIN, SITE_DOCROOT) · cp.sh (helper API) · deploy.env (DB_*, APP_KEY, admin; dibuat oleh setup)
# Pemakaian:
#   deploy/cpanel-deploy.sh setup        # sekali: database, PHP 8.4 + INI untuk cvimpresia.com saja
#   deploy/cpanel-deploy.sh              # build dari main + unggah + pasang
#   deploy/cpanel-deploy.sh cron-queue   # sekali: cron tiap menit untuk antrean/scheduler (idempoten)
#   deploy/cpanel-deploy.sh mail-setup   # sekali: akun noreply@<domain> + SMTP lokal, lalu deploy dengan email uji ke akun itu
# Akun cPanel ini juga melayani situs lain (pesantrenriyadhulquran.com, royalharamain.com): skrip hanya menyentuh
# ~/impresia, ~/impresia-deploy, database pesm4254_impresia, dan docroot cvimpresia.com.
set -euo pipefail
CFG=~/.config/impresia; CP="$CFG/cp.sh"; set -a; . "$CFG/cpanel.env"; [ -f "$CFG/deploy.env" ] && . "$CFG/deploy.env"; set +a
REPO="$(cd "$(dirname "$0")/.." && pwd)"; U="$CPANEL_USER"; H="/home/$U"; DOMAIN="$SITE_DOMAIN"; DR="$SITE_DOCROOT"
PHPV=ea-php84; PHPBIN=/opt/cpanel/ea-php84/root/usr/bin/php
ok(){ python3 -c "import sys,json;d=json.load(sys.stdin);r=d.get('cpanelresult',d);e=r.get('errors') or r.get('error') or ((r.get('data') or [{}])[0].get('reason') if isinstance(r.get('data'),list) and r.get('data') and isinstance(r['data'][0],dict) and not r['data'][0].get('result',1) else None);print('  ERR:',e) if e else print('  ok');sys.exit(1 if e else 0)"; }
setvar(){ touch "$CFG/deploy.env"; chmod 600 "$CFG/deploy.env"; grep -q "^$1=" "$CFG/deploy.env" && sed -i "s|^$1=.*|$1=$2|" "$CFG/deploy.env" || echo "$1=$2" >> "$CFG/deploy.env"; }
upload(){ local T; T=$(cat "$CFG/token.txt"); curl -s --max-time 900 -b "$CFG/cj.txt" --form-string "dir=$1" --form-string "overwrite=1" -F "file-1=@$2;filename=$3" "https://$CPANEL_HOST:$CPANEL_PORT$T/execute/Fileman/upload_files" | ok; }
mkdirr(){ "$CP" api2 Fileman mkdir path="$H" name="$1" >/dev/null || true; }
cron_cmd="/bin/bash $H/impresia-deploy/run.sh"
queue_cmd="cd $H/impresia && $PHPBIN artisan schedule:run >> /dev/null 2>&1"

guard_main(){
  [ "${IMPRESIA_DEPLOY_ANY:-0}" = 1 ] && return
  [ -z "$(git -C "$REPO" status --porcelain)" ] || { echo "DITOLAK: working tree kotor. Commit/stash dulu." >&2; exit 1; }
  git -C "$REPO" fetch -q origin main
  [ "$(git -C "$REPO" rev-parse HEAD)" = "$(git -C "$REPO" rev-parse origin/main)" ] || { echo "DITOLAK: HEAD bukan origin/main. Deploy hanya dari main yang sudah di-merge." >&2; exit 1; }
}

case "${1:-deploy}" in
setup)
  "$CP" uapi Variables/get_user_information >/dev/null
  DBN="${U}_impresia"
  if [ -z "${DB_PASSWORD:-}" ]; then
    PW=$(openssl rand -base64 33 | tr -d '/+=' | cut -c1-32)
    echo "- database $DBN"; "$CP" uapi Mysql/create_database name="$DBN" | ok || true
    echo "- user $DBN"; "$CP" uapi Mysql/create_user name="$DBN" password="$PW" | ok
    echo "- hak akses"; "$CP" uapi Mysql/set_privileges_on_database user="$DBN" database="$DBN" privileges='ALL PRIVILEGES' | ok
    setvar DB_DATABASE "$DBN"; setvar DB_USERNAME "$DBN"; setvar DB_PASSWORD "$PW"
  else echo "- database sudah ada ($DB_DATABASE)"; fi
  [ -n "${APP_KEY:-}" ] || setvar APP_KEY "base64:$(openssl rand -base64 32)"
  [ -n "${ADMIN_EMAIL:-}" ] || setvar ADMIN_EMAIL "impresiaadiyatamamandiri@gmail.com"
  [ -n "${ADMIN_PASSWORD:-}" ] || setvar ADMIN_PASSWORD "$(openssl rand -base64 24 | tr -d '/+=' | cut -c1-20)"
  echo "- PHP $PHPV hanya untuk $DOMAIN"; "$CP" uapi LangPHP/php_set_vhost_versions version="$PHPV" vhost="$DOMAIN" | ok
  # MultiPHP INI Editor tidak tersedia di akun ini; batas unggah diatur lewat php_value di public/.htaccess.
  echo "- INI $DOMAIN (unggah video 128 MB; boleh gagal)"
  "$CP" uapi LangPHP/php_ini_set_user_basic_directives type=vhost vhost="$DOMAIN" \
    directive-1="upload_max_filesize:128M" directive-2="post_max_size:128M" directive-3="memory_limit:256M" directive-4="max_execution_time:120" | ok || true
  mkdirr impresia; mkdirr impresia-deploy
  ;;
deploy)
  [ -n "${DB_PASSWORD:-}" ] || { echo "Jalankan 'setup' dulu."; exit 1; }
  guard_main
  "$REPO/deploy/build.sh"; Z=$(ls -t "$REPO"/build/impresia-*.zip | head -1); REV=$(basename "$Z" .zip | sed 's/^impresia-//')-$(date +%Y%m%d%H%M%S)
  TMP=$(mktemp -d); trap 'rm -rf "$TMP"' EXIT; chmod 700 "$TMP"
  echo "$REV" > "$TMP/REV"; echo "$DR" > "$TMP/docroot"; printf '%s' "$ADMIN_PASSWORD" > "$TMP/adminpw"; echo "$ADMIN_EMAIL" > "$TMP/adminemail"
  cat > "$TMP/env" <<ENV
APP_NAME=Impresia
APP_ENV=production
APP_KEY=$APP_KEY
APP_DEBUG=false
APP_URL=https://$DOMAIN
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta
LOG_CHANNEL=daily
LOG_LEVEL=warning
DB_CONNECTION=mariadb
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=$DB_DATABASE
DB_USERNAME=$DB_USERNAME
DB_PASSWORD=$DB_PASSWORD
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
MEDIA_DISK=public
PAGE_CACHE=true
MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=noreply@$DOMAIN
MAIL_FROM_NAME=Impresia
SEED_DEMO=false
ENV
  "$CP" uapi Variables/get_user_information >/dev/null
  mkdirr impresia-deploy; D="$H/impresia-deploy"
  echo "- unggah rilis $REV ($(du -h "$Z" | cut -f1))"; upload "$D" "$Z" release.zip
  echo "- unggah skrip & data"; upload "$D" "$REPO/deploy/remote-run.sh" run.sh; upload "$D" "$TMP/REV" REV; upload "$D" "$TMP/docroot" docroot
  echo "- unggah .env + admin awal (hanya dipakai saat instalasi pertama)"; upload "$D" "$TMP/env" env; upload "$D" "$TMP/adminpw" adminpw; upload "$D" "$TMP/adminemail" adminemail
  [ -s "${ENV_SET_FILE:-/dev/null}" ] && { echo "- perubahan .env"; upload "$D" "$ENV_SET_FILE" env-set; }
  [ -s "${MAILTEST_FILE:-/dev/null}" ] && { echo "- email uji"; upload "$D" "$MAILTEST_FILE" mailtest; }
  echo "- pasang cron sekali-jalan"; KEY=$("$CP" api2 Cron add_line minute='*' hour='*' day='*' month='*' weekday='*' command="$cron_cmd" | python3 -c "import sys,json;print(json.load(sys.stdin)['cpanelresult']['data'][0]['linekey'])")
  echo -n "- menunggu cron"; for i in $(seq 1 36); do sleep 10; echo -n .
    if "$CP" uapi Fileman/get_file_information path="$D/done-$REV" | grep -q '"type"'; then break; fi; done; echo
  "$CP" api2 Cron remove_line linekey="$KEY" >/dev/null; echo "- cron sekali-jalan dihapus"
  "$CP" uapi Fileman/get_file_content dir="$D" file="run-$REV.log" | python3 -c "import sys,json;print((json.load(sys.stdin).get('data') or {}).get('content','(log tidak ada)'))"
  # Pemanasan: permintaan pertama setelah deploy menyalakan PHP (1-2 dtk). Lakukan di sini agar pengunjung
  # pertama tidak menanggungnya, sekaligus mengisi ulang cache halaman publik yang baru dikosongkan.
  echo "- pemanasan halaman publik"
  for p in / /about /services /portfolio /contact /privacy; do
    printf '  %-11s %s\n' "$p" "$(curl -s -o /dev/null -w '%{http_code} %{time_total}dtk' "https://$DOMAIN$p")"
  done
  ;;
cron-queue)
  if "$CP" api2 Cron listcron | grep -qF "impresia && $PHPBIN artisan schedule:run"; then echo "cron antrean sudah ada"; else
    "$CP" api2 Cron add_line minute='*' hour='*' day='*' month='*' weekday='*' command="$queue_cmd" | ok; echo "cron antrean dipasang: $queue_cmd"; fi ;;
mail-setup)
  # PHP hosting menonaktifkan mail() dan proc_open (sendmail tidak bisa dipakai): kirim lewat SMTP exim lokal.
  MAILBOX="noreply@$DOMAIN"
  if [ -z "${MAIL_PASSWORD:-}" ]; then
    PW=$(openssl rand -base64 33 | tr -d '/+=' | cut -c1-28)
    echo "- akun email $MAILBOX"; "$CP" uapi Email/add_pop email=noreply domain="$DOMAIN" password="$PW" quota=50 | ok
    setvar MAIL_PASSWORD "$PW"; MAIL_PASSWORD="$PW"
  else echo "- akun email $MAILBOX sudah ada"; fi
  F=$(mktemp); M=$(mktemp); chmod 600 "$F"
  printf '%s\n' "MAIL_MAILER=smtp" "MAIL_HOST=localhost" "MAIL_PORT=587" "MAIL_USERNAME=$MAILBOX" "MAIL_PASSWORD=$MAIL_PASSWORD" \
    "MAIL_VERIFY_PEER=false" "MAIL_FROM_ADDRESS=$MAILBOX" > "$F"
  echo "$MAILBOX" > "$M"
  ENV_SET_FILE="$F" MAILTEST_FILE="$M" "$0" deploy; rm -f "$F" "$M" ;;
*) echo "Perintah: setup | deploy | cron-queue | mail-setup"; exit 1 ;;
esac
