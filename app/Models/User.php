<?php
require_once __DIR__ . '/../../config.php';

final class User
{
    public static function findByEmail(string $email): ?array
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'SELECT user_id, full_name, last_name, patronymic, email, password_hash, role, balance,
                    failed_attempts, is_blocked, created_at
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }

    public static function findById(int $id): ?array
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'SELECT user_id, full_name, last_name, patronymic, email, role, balance, created_at,
                    phone, city, birth_date, about_me
             FROM users WHERE user_id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }

    public static function create(string $name, string $surname, ?string $patronymic, string $email, string $hash): int
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'INSERT INTO users (full_name, last_name, patronymic, email, password_hash, role)
             VALUES (:name, :surname, :patronymic, :email, :hash, :role)'
        );
        $stmt->execute([
            'name' => $name,
            'surname' => $surname,
            'patronymic' => $patronymic,
            'email' => $email,
            'hash' => $hash,
            'role' => 'Клиент',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateProfile(
        int $id,
        string $name,
        string $surname,
        ?string $patronymic,
        ?string $phone,
        ?string $city,
        ?string $birthDate,
        ?string $aboutMe
    ): void {
        global $pdo;
        $stmt = $pdo->prepare(
            'UPDATE users
             SET full_name = :name, last_name = :surname, patronymic = :patronymic,
                 phone = :phone, city = :city,
                 birth_date = :birth_date, about_me = :about_me
             WHERE user_id = :id'
        );
        $stmt->execute([
            'name' => $name,
            'surname' => $surname,
            'patronymic' => $patronymic,
            'phone' => $phone,
            'city' => $city,
            'birth_date' => $birthDate,
            'about_me' => $aboutMe,
            'id' => $id,
        ]);
    }

    public static function updatePasswordHash(int $id, string $hash): void
    {
        global $pdo;
        $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE user_id = :id');
        $stmt->execute(['hash' => $hash, 'id' => $id]);
    }

    public static function updateLoginState(int $id, int $attempts, int $blocked): void
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'UPDATE users SET failed_attempts = :attempts, is_blocked = :blocked
             WHERE user_id = :id'
        );
        $stmt->execute(['attempts' => $attempts, 'blocked' => $blocked, 'id' => $id]);
    }
}
