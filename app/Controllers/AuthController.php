<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../../include/functions.php';

final class AuthController
{
    public array $errors = [];
    public array $old = [];

    public function register(): void
    {
        if (!empty($_SESSION['user']['user_id'])) {
            header('Location: index.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        verify_csrf();

        $name = $this->postString('full_name');
        $surname = $this->postString('last_name');
        $patronymic = $this->postString('patronymic');
        $email = strtolower(trim($this->postString('email')));
        $password = $this->postString('password');
        $confirm = $this->postString('password_confirm');
        $this->old = [
            'full_name' => $name,
            'last_name' => $surname,
            'patronymic' => $patronymic,
            'email' => $email,
        ];

        if ($name === '' || !$this->isValidName($name) || $this->unicodeLength($name) > 100) {
            $this->errors[] = 'Имя: только русские буквы, без пробелов и символов.';
        }
        if ($surname === '' || !$this->isValidName($surname) || $this->unicodeLength($surname) > 100) {
            $this->errors[] = 'Фамилия: только русские буквы, без пробелов и символов.';
        }
        if (($patronymic !== '' && !$this->isValidName($patronymic)) || $this->unicodeLength($patronymic) > 100) {
            $this->errors[] = 'Отчество: только русские буквы, одним словом.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $this->errors[] = 'Введите корректный e-mail длиной не более 150 символов.';
        }
        $this->validateNewPassword($password, $confirm);

        if (!$this->errors) {
            try {
                if (User::findByEmail($email) !== null) {
                    $this->errors[] = 'Не удалось создать аккаунт. Проверьте e-mail и попробуйте снова.';
                } else {
                    $hash = password_hash($password, password_algorithm(), password_options());
                    $id = User::create(
                        $name,
                        $surname,
                        $patronymic === '' ? null : $patronymic,
                        $email,
                        $hash
                    );
                    $this->signIn(User::findById($id));
                    header('Location: index.php');
                    exit;
                }
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    $this->errors[] = 'Не удалось создать аккаунт. Проверьте e-mail и попробуйте снова.';
                } else {
                    error_log('Ошибка регистрации пользователя.');
                    $this->errors[] = 'Не удалось создать аккаунт. Попробуйте позже.';
                }
            }
        }
    }

    public function login(): void
    {
        if (!empty($_SESSION['user']['user_id'])) {
            header('Location: index.php');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        verify_csrf();

        $email = strtolower(trim($this->postString('email')));
        $password = $this->postString('password');
        $this->old = ['email' => $email];

        try {
            $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? User::findByEmail($email) : null;
            $valid = $user !== null
                && (int) $user['is_blocked'] === 0
                && password_verify($password, (string) $user['password_hash']);

            if (!$valid) {
                if ($user !== null && (int) $user['is_blocked'] === 0) {
                    $attempts = min(3, (int) $user['failed_attempts'] + 1);
                    User::updateLoginState((int) $user['user_id'], $attempts, $attempts >= 3 ? 1 : 0);
                }
                $this->errors[] = 'Неверный e-mail или пароль.';
                return;
            }

            if (password_needs_rehash($user['password_hash'], password_algorithm(), password_options())) {
                User::updatePasswordHash(
                    (int) $user['user_id'],
                    password_hash($password, password_algorithm(), password_options())
                );
            }
            User::updateLoginState((int) $user['user_id'], 0, 0);
            $this->signIn($user);
            header('Location: index.php');
            exit;
        } catch (PDOException $exception) {
            error_log('Ошибка авторизации пользователя.');
            $this->errors[] = 'Не удалось выполнить вход. Попробуйте позже.';
        }
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Метод не поддерживается.');
        }
        verify_csrf();
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }

    public function profile(): ?array
    {
        require_login();
        $user = User::findById($_SESSION['user']['user_id']);
        if ($user === null) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php?action=login');
            exit;
        }
        return $user;
    }

    public function updateProfile(): ?array
    {
        require_login();
        $user = $this->profile();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $user;
        }
        verify_csrf();

        $name = trim($this->postString('full_name'));
        $surname = trim($this->postString('last_name'));
        $patronymic = trim($this->postString('patronymic'));
        $phone = trim($this->postString('phone'));
        $city = trim($this->postString('city'));
        $birthDate = trim($this->postString('birth_date'));
        $aboutMe = trim($this->postString('about_me'));
        $this->old = compact('name', 'surname', 'patronymic', 'phone', 'city', 'birthDate', 'aboutMe');

        if ($name === '' || !$this->isValidName($name) || $this->unicodeLength($name) > 100) {
            $this->errors[] = 'Имя: только русские буквы, без пробелов и символов.';
        }
        if ((($user['last_name'] ?? '') !== '' && $surname === '')
            || ($surname !== '' && !$this->isValidName($surname))
            || $this->unicodeLength($surname) > 100) {
            $this->errors[] = 'Фамилия: только русские буквы, без пробелов и символов.';
        }
        if (($patronymic !== '' && !$this->isValidName($patronymic)) || $this->unicodeLength($patronymic) > 100) {
            $this->errors[] = 'Отчество: только русские буквы, одним словом.';
        }
        if (strlen($phone) > 30 || ($phone !== '' && !preg_match('/^[0-9+().\- ]+$/', $phone))) {
            $this->errors[] = 'Проверьте номер телефона (до 30 символов).';
        }
        if (strlen($city) > 100) {
            $this->errors[] = 'Название города не должно превышать 100 символов.';
        }
        if (strlen($aboutMe) > 500) {
            $this->errors[] = 'Информация о себе не должна превышать 500 символов.';
        }

        $dateValue = null;
        if ($birthDate !== '') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
            $dateErrors = DateTimeImmutable::getLastErrors();
            if ($date === false || ($dateErrors !== false && ($dateErrors['warning_count'] || $dateErrors['error_count']))
                || $date->format('Y-m-d') !== $birthDate || $date > new DateTimeImmutable('today')) {
                $this->errors[] = 'Укажите корректную дату рождения не позднее сегодняшнего дня.';
            } else {
                $dateValue = $birthDate;
            }
        }

        if (!$this->errors) {
            try {
                User::updateProfile(
                    $_SESSION['user']['user_id'],
                    $name,
                    $surname,
                    $patronymic === '' ? null : $patronymic,
                    $phone === '' ? null : $phone,
                    $city === '' ? null : $city,
                    $dateValue,
                    $aboutMe === '' ? null : $aboutMe
                );
                $_SESSION['user']['full_name'] = $this->displayName($name, $surname, $patronymic);
                $_SESSION['user_name'] = $_SESSION['user']['full_name'];
                $_SESSION['flash_success'] = 'Профиль сохранён.';
                header('Location: index.php?action=profile');
                exit;
            } catch (PDOException $exception) {
                error_log('Ошибка обновления профиля пользователя.');
                $this->errors[] = 'Не удалось сохранить профиль. Попробуйте позже.';
            }
        }
        return array_merge($user, [
            'full_name' => $name,
            'last_name' => $surname,
            'patronymic' => $patronymic,
            'phone' => $phone,
            'city' => $city,
            'birth_date' => $birthDate,
            'about_me' => $aboutMe,
        ]);
    }

    public function changePassword(): void
    {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Метод не поддерживается.');
        }
        verify_csrf();

        $current = $this->postString('current_password');
        $new = $this->postString('new_password');
        $confirm = $this->postString('new_password_confirm');
        $user = User::findByEmail((string) $_SESSION['user']['email']);
        if ($user === null || !password_verify($current, $user['password_hash'])) {
            $_SESSION['flash_error'] = 'Текущий пароль указан неверно.';
        } else {
            $this->validateNewPassword($new, $confirm);
            if ($this->errors) {
                $_SESSION['flash_error'] = implode(' ', $this->errors);
            } else {
                User::updatePasswordHash(
                    $_SESSION['user']['user_id'],
                    password_hash($new, password_algorithm(), password_options())
                );
                session_regenerate_id(true);
                unset($_SESSION['csrf_token']);
                csrf_token();
                $_SESSION['flash_success'] = 'Пароль изменён.';
            }
        }
        header('Location: index.php?action=profile-edit');
        exit;
    }

    private function signIn(?array $user): void
    {
        if ($user === null) {
            throw new RuntimeException('Созданную учётную запись не удалось загрузить.');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $displayName = $this->displayName(
            $user['full_name'],
            $user['last_name'] ?? '',
            $user['patronymic'] ?? ''
        );
        $_SESSION['user_name'] = $displayName;
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'full_name' => $displayName,
            'email' => $user['email'],
            'role' => $user['role'],
            'balance' => (float) $user['balance'],
        ];
        unset($_SESSION['csrf_token']);
        csrf_token();
    }

    private function validateNewPassword(string $password, string $confirm): void
    {
        if ($this->unicodeLength($password) < 9) {
            $this->errors[] = 'Пароль должен содержать не менее 9 символов.';
        }
        if (!preg_match('/\p{Lu}/u', $password)) {
            $this->errors[] = 'Добавьте в пароль хотя бы одну заглавную букву.';
        }
        if (!preg_match('/[^\p{L}\p{N}]/u', $password)) {
            $this->errors[] = 'Добавьте в пароль хотя бы один специальный символ.';
        }
        if (password_algorithm() === PASSWORD_DEFAULT && strlen($password) > 72) {
            $this->errors[] = 'Для выбранного алгоритма пароль не должен превышать 72 байта.';
        }
        if ($password !== $confirm) {
            $this->errors[] = 'Пароли не совпадают.';
        }
    }

    private function displayName(string $name, string $surname, ?string $patronymic): string
    {
        return implode(' ', array_filter([$name, $surname, $patronymic], static fn ($part) => $part !== null && trim($part) !== ''));
    }

    private function unicodeLength(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }
        $count = preg_match_all('/./us', $value);
        return $count === false ? strlen($value) : $count;
    }

    private function isValidName(string $value): bool
    {
        return preg_match('/\A[А-ЯЁа-яё]+\z/u', $value) === 1;
    }

    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }
}
