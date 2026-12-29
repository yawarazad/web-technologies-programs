#!/usr/bin/env bash
# Stores the database in a compressed file; keeps the files of 14 days.
set -euo pipefail
folder="$HOME/backups"
mkdir -p "$folder"
umask 077

file="$folder/campus-$(date +%F-%H%M%S).sql.gz"
mysqldump --single-transaction --no-tablespaces campus | gzip > "$file.part"
mv "$file.part" "$file"
find "$folder" -name 'campus-*.sql.gz' -mtime +14 -delete
echo "Stored: $(basename "$file")"
