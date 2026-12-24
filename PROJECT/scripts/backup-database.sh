#!/usr/bin/env bash
set -euo pipefail

project_dir="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
: "${BACKUP_DIR:?Set BACKUP_DIR to the mounted backup destination}"
mkdir -p "$BACKUP_DIR"

stamp="$(date -u +%Y%m%dT%H%M%SZ)"
temporary_file="$(mktemp "$BACKUP_DIR/.portofolio-${stamp}-XXXXXX")"
trap 'rm -f "$temporary_file"' EXIT

docker compose -f "$project_dir/docker-compose.yml" exec -T db sh -c '
    export MYSQL_PWD="$MARIADB_PASSWORD"
    exec mariadb-dump --single-transaction --user="$MARIADB_USER" "$MARIADB_DATABASE"
' | gzip -c > "$temporary_file"

mv "$temporary_file" "$BACKUP_DIR/portofolio-${stamp}.sql.gz"
printf 'Backup selesai: %s\n' "$BACKUP_DIR/portofolio-${stamp}.sql.gz"
