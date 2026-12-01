-- Добавляет фамилию и отчество в существующую таблицу users.
-- Выполнить один раз для уже созданной базы sim_rent_db.
USE sim_rent_db;

ALTER TABLE users
    ADD COLUMN last_name VARCHAR(100) NOT NULL DEFAULT '' AFTER full_name,
    ADD COLUMN patronymic VARCHAR(100) NULL AFTER last_name;
