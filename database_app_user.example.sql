-- Замените значение пароля перед выполнением. Не сохраняйте настоящий пароль в Git.
CREATE USER 'rentasim_app'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_A_LONG_RANDOM_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE
    ON sim_rent_db.* TO 'rentasim_app'@'localhost';
