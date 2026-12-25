#!/bin/sh
# Database backups, run by the "backup" service in docker-compose.yml:
#   docker compose run --rm backup                       make a backup and prove it restores
#   docker compose run --rm backup restore FILE          replace the database with a backup
# Files land in ./backups (ignored by git and Docker: they hold personal data).
set -eu

DIR=/backups
CHECK_DB="${PGDATABASE}_backup_check"
KEEP=14

if [ "${1:-}" = "restore" ]; then
    FILE="$DIR/$(basename "${2:?Usage: restore FILE}")"
    [ -f "$FILE" ] || { echo "No such backup: $FILE" >&2; exit 1; }
    # One transaction: if anything fails, the current data stays as it is.
    pg_restore --clean --if-exists --no-owner --single-transaction --exit-on-error -d "$PGDATABASE" "$FILE"
    echo "Restored $(basename "$FILE")"
    exit 0
fi

FILE="$DIR/$PGDATABASE-$(date -u +%Y%m%d-%H%M%S).dump"
trap 'rm -f "$FILE.partial"; dropdb --if-exists "$CHECK_DB" >/dev/null 2>&1 || true' EXIT

pg_dump --format=custom --no-owner --file="$FILE.partial"

# A backup nobody has restored is only a hope: load it into a scratch database and look.
dropdb --if-exists "$CHECK_DB" 2>/dev/null
createdb "$CHECK_DB"
pg_restore --no-owner --exit-on-error -d "$CHECK_DB" "$FILE.partial"
for table in users events orders tickets; do
    echo "  $table: $(psql -d "$CHECK_DB" -Atc "SELECT COUNT(*) FROM $table") rows"
done

mv "$FILE.partial" "$FILE"
echo "Backup ok: $(basename "$FILE")"

# Keep the newest $KEEP of this database's backups.
ls -1t "$DIR/$PGDATABASE"-*.dump | tail -n +$((KEEP + 1)) | while read -r old; do rm -f "$old"; done
