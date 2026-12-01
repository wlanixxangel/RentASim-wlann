-- Перед выполнением сделайте резервную копию sim_rent_db.
-- Запускать один раз для уже существующей таблицы users.
USE sim_rent_db;

ALTER TABLE users
    ADD COLUMN phone VARCHAR(30) NULL,
    ADD COLUMN city VARCHAR(100) NULL,
    ADD COLUMN birth_date DATE NULL,
    ADD COLUMN about_me VARCHAR(500) NULL;
