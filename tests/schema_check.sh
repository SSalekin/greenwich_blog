#!/usr/bin/env bash
set -euo pipefail

DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"
DB_NAME="${DB_NAME:-week9_test}"

MYSQL=(mysql -u "$DB_USER" -N -B)
if [[ -n "$DB_PASS" ]]; then
    MYSQL+=("-p$DB_PASS")
fi

tables=$("${MYSQL[@]}" -e "SELECT COUNT(*) FROM information_schema.tables
  WHERE table_schema='$DB_NAME'
  AND table_name IN ('users','articles','comments','images');")
[[ "$tables" == "4" ]]

for col in "users.username" "users.email" "users.role" "articles.user_id" \
           "articles.title" "articles.body" "comments.article_id" \
           "comments.user_id" "images.article_id" "images.file_path"; do
    table="${col%%.*}"
    column="${col#*.}"
    found=$("${MYSQL[@]}" -e "SELECT COUNT(*) FROM information_schema.columns
      WHERE table_schema='$DB_NAME' AND table_name='$table' AND column_name='$column';")
    [[ "$found" == "1" ]]
done

fk=$("${MYSQL[@]}" -e "SELECT COUNT(*) FROM information_schema.referential_constraints
  WHERE constraint_schema='$DB_NAME';")
[[ "$fk" -ge 4 ]]

echo "schema ok"
