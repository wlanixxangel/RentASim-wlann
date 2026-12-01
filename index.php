<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/include/functions.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';

$auth = new AuthController();
$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : 'index';
$profile = null;

if ($action === 'login') {
    $auth->login();
} elseif ($action === 'register') {
    $auth->register();
} elseif ($action === 'logout') {
    $auth->logout();
} elseif ($action === 'profile') {
    $profile = $auth->profile();
} elseif ($action === 'profile-edit') {
    $profile = $auth->updateProfile();
} elseif ($action === 'change-password') {
    $auth->changePassword();
}

$currentUser = $_SESSION['user'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Автоматизированный прокат СИМ</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/auth-form.css">
    <link rel="stylesheet" href="assets/css/map-view.css">
    <link rel="stylesheet" href="assets/css/user-panel.css">
    <script src="assets/js/password-toggle.js" defer></script>
</head>
<body class="page">

    <?php if ($currentUser): ?>
        <header class="header">
            <div class="header__container">
                <div class="header__brand">
                    <a class="header__logo" href="index.php">СИМ Прокат</a>
                    <span class="header__role-badge"><?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="header__user-info">
                    <span class="header__user-name"><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <a class="header__logout-btn" href="index.php?action=profile">Профиль</a>
                    <form class="header__logout-form" action="index.php?action=logout" method="POST">
                        <?= csrf_field() ?>
                        <button class="header__logout-btn" type="submit">Выйти</button>
                    </form>
                </div>
            </div>
        </header>
    <?php endif; ?>

    <main class="main">
        <?php if ($flashSuccess !== ''): ?>
            <div class="alert alert--success"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="alert alert--error"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php
        if ($action === 'register') {
            require __DIR__ . '/views/register-form.php';
        } elseif ($action === 'profile' && $profile !== null) {
            require __DIR__ . '/views/profile.php';
        } elseif ($action === 'profile-edit' && $profile !== null) {
            require __DIR__ . '/views/profile-edit.php';
        } elseif (!$currentUser) {
            // Неавторизованный пользователь -> форма входа
            require_once __DIR__ . '/views/auth-form.php';
        } else {
            // Роутинг по ролям из README.md
            switch ($currentUser['role']) {
                case 'Клиент':
                    require_once __DIR__ . '/views/client-panel.php';
                    break;
                case 'Менеджер':
            case 'Администратор':
                require_once __DIR__ . '/views/admin-panel.php';
                break;
                default:
                    echo '<div class="alert alert--error">Неизвестная роль пользователя.</div>';
            }
        }
        ?>
    </main>

</body>
</html>
