-- Add profile fields to the users table.
-- Run once against an existing week9 database:
--   ddev mysql -uroot -proot week9 < database/migrations/2026-12-04_add_profile_fields.sql

ALTER TABLE users
    ADD COLUMN display_name VARCHAR(80) NOT NULL DEFAULT '' AFTER email,
    ADD COLUMN bio TEXT NULL AFTER display_name;
