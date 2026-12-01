<?php
?>

<section class="auth-section">
    <form class="auth-form" action="index.php?action=login" method="POST">
        <?= csrf_field() ?>

        <h1 class="auth-form__title">Автоматизированный прокат СИМ</h1>
        <p class="auth-form__subtitle">Вход в личный кабинет</p>

        <?php foreach ($auth->errors as $error): ?>
            <p class="auth-form__error-message auth-form__error-message--visible"><?= e($error) ?></p>
        <?php endforeach; ?>

        <div class="auth-form__group">
            <label class="auth-form__label" for="email">Электронная почта (Email)</label>
            <input 
                class="auth-form__input" 
                type="email" 
                id="email" 
                name="email" 
                value="<?= e($auth->old['email'] ?? '') ?>" 
                placeholder="Например: client@sim.ru" 
                required
            >
        </div>

        <div class="auth-form__group">
            <label class="auth-form__label" for="password">Пароль</label>
            <div class="auth-form__password-field">
                <input class="auth-form__input" type="password" id="password" name="password" placeholder="Введите пароль" required>
                <button class="auth-form__password-toggle" type="button" data-password-toggle data-target="password" aria-controls="password" aria-pressed="false">Показать</button>
            </div>
        </div>

        <button class="auth-form__button" type="submit">Войти в систему</button>

        <p class="auth-form__register-link">Нет аккаунта? <a href="index.php?action=register">Зарегистрироваться</a></p>
    </form>
</section>
