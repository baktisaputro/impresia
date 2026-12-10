#!/bin/bash
# Dijalankan SEKALI oleh cron di hosting (tanpa SSH). Memasang rilis yang diunggah ke ~/impresia-deploy.
# Log: ~/impresia-deploy/run-<rev>.log ; penanda selesai: ~/impresia-deploy/done-<rev>
set -uo pipefail
D="$HOME/impresia-deploy"; APP="$HOME/impresia"; REV="$(cat "$D/REV")"
[ -e "$D/done-$REV" ] && exit 0
[ -f "$D/release.zip" ] || exit 0
exec 9>"$D/lock"; flock -n 9 || exit 0
exec >"$D/run-$REV.log" 2>&1
echo "== mulai $(date -Is) rev=$REV"
PHP="${PHP_BIN:-}"; [ -n "$PHP" ] || for p in /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php /opt/alt/php84/usr/bin/php; do
  [ -x "$p" ] && "$p" -v 2>/dev/null | grep -q '(cli)' && { PHP="$p"; break; }; done
[ -n "$PHP" ] || { echo "GAGAL: PHP CLI 8.3+ tidak ditemukan"; touch "$D/done-$REV"; exit 1; }
echo "php: $PHP ($($PHP -r 'echo PHP_VERSION;'))"
echo "disable_functions (CLI): $($PHP -r 'echo ini_get("disable_functions") ?: "-";')"
MISSING=$("$PHP" -r 'foreach (["bcmath","ctype","curl","dom","fileinfo","gd","intl","mbstring","openssl","pdo_mysql","tokenizer","xml","zip"] as $e) if (!extension_loaded($e)) echo $e," ";')
[ -z "$MISSING" ] || { echo "GAGAL: ekstensi PHP belum aktif: $MISSING"; touch "$D/done-$REV"; exit 1; }
art(){ echo "\$ artisan $*"; "$PHP" "$APP/artisan" "$@" --no-interaction; }

STAGE="$D/stage"; rm -rf "$STAGE"; mkdir -p "$STAGE"
"$PHP" -r '$z=new ZipArchive; if($z->open($argv[1])!==true) exit(1); $z->extractTo($argv[2]); $z->close();' "$D/release.zip" "$STAGE" || { echo "GAGAL ekstrak"; touch "$D/done-$REV"; exit 1; }

FIRST=0; [ -f "$APP/.env" ] || FIRST=1
mkdir -p "$APP"
# --render: pengunjung mendapat halaman 503 bermerek selama vendor/ disalin, bukan HTTP 500.
[ $FIRST = 0 ] && art down --retry=15 --render=errors::503
if command -v rsync >/dev/null; then rsync -a --delete --exclude='/.env' --exclude='/storage/' "$STAGE/" "$APP/"; mkdir -p "$APP/storage"; rsync -a --ignore-existing "$STAGE/storage/" "$APP/storage/"
else find "$APP" -mindepth 1 -maxdepth 1 ! -name .env ! -name storage -exec rm -rf {} +; (cd "$STAGE" && find . -mindepth 1 -maxdepth 1 ! -name storage -exec cp -a {} "$APP/" \;); cp -an "$STAGE/storage" "$APP/" 2>/dev/null || true; fi
# .htaccess folder unggahan selalu versi terbaru (menolak eksekusi skrip).
cp -f "$STAGE/storage/app/public/.htaccess" "$APP/storage/app/public/.htaccess"
if [ $FIRST = 1 ]; then mv "$D/env" "$APP/.env"; chmod 600 "$APP/.env"; fi
rm -f "$D/env"
# Perubahan kunci .env (deploy/cpanel-deploy.sh mail-setup / env): baris KUNCI=nilai, menimpa atau menambah.
if [ -s "$D/env-set" ]; then
  while IFS= read -r line; do k="${line%%=*}"; [ -n "$k" ] || continue
    grep -v "^$k=" "$APP/.env" > "$APP/.env.tmp" || true; echo "$line" >> "$APP/.env.tmp"; mv "$APP/.env.tmp" "$APP/.env"; echo "env: $k diperbarui"
  done < "$D/env-set"; chmod 600 "$APP/.env"; rm -f "$D/env-set"
fi
chmod -R u+rwX "$APP/storage" "$APP/bootstrap/cache"
# PHP di hosting ini tidak boleh memanggil symlink(); tautan storage dibuat dari shell.
ln -sfn "$APP/storage/app/public" "$APP/public/storage"

ADMIN_ARGS=()
if [ $FIRST = 1 ] && [ -s "$D/adminemail" ]; then ADMIN_ARGS=(--admin-email="$(cat "$D/adminemail")" --admin-name="Admin Impresia" --admin-password-file="$D/adminpw"); fi
art impresia:install "${ADMIN_ARGS[@]}" || { echo "GAGAL install"; art up; touch "$D/done-$REV"; exit 1; }
rm -f "$D/adminpw" "$D/adminemail"
[ -s "$D/mailtest" ] && { art impresia:mail-test "$(cat "$D/mailtest")" || true; rm -f "$D/mailtest"; }

# Docroot addon domain (di dalam public_html) berisi berkas milik cPanel (.well-known AutoSSL, .user.ini, php.ini,
# blok cPanel di .htaccess) yang dipertahankan. Isi public/ disalin; index.php diarahkan ke aplikasi di ~/impresia.
if [ -s "$D/docroot" ]; then DR="$(cat "$D/docroot")"; mkdir -p "$DR"
  KEEP=(.well-known cgi-bin .user.ini php.ini .htaccess index.php)
  if command -v rsync >/dev/null; then EX=(); for k in "${KEEP[@]}"; do EX+=(--exclude="/$k"); done; rsync -a --delete "${EX[@]}" "$APP/public/" "$DR/"
  else (cd "$APP/public" && find . -mindepth 1 -maxdepth 1 ! -name .htaccess ! -name index.php -exec cp -a {} "$DR/" \;); fi
  sed -e "s#__DIR__.'/../#'$APP/#g" "$APP/public/index.php" > "$DR/index.php"
  CPB="$( [ -f "$DR/.htaccess" ] && sed -n '/BEGIN cPanel-generated/,/END cPanel-generated/p' "$DR/.htaccess")"
  { [ -n "$CPB" ] && printf '%s\n\n' "$CPB"; echo "# BEGIN Impresia (dibuat oleh deploy, jangan diubah)"; cat "$APP/public/.htaccess"; echo "# END Impresia"; } > "$DR/.htaccess.new" && mv "$DR/.htaccess.new" "$DR/.htaccess"
  echo "docroot diperbarui: $DR"
fi
art up
rm -rf "$STAGE" "$D/release.zip"
echo "== selesai $(date -Is) OK"
touch "$D/done-$REV"
