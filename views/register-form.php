<section class="auth-section">
    <form class="auth-form" action="index.php?action=register" method="POST">
        <?= csrf_field() ?>
        <h1 class="auth-form__title">Создать аккаунт</h1>
        <p class="auth-form__subtitle">Регистрация клиента проката</p>
        <?php foreach ($auth->errors as $error): ?>
            <p class="auth-form__error-message auth-form__error-message--visible"><?= e($error) ?></p>
        <?php endforeach; ?>
        <div class="auth-form__group">
            <label class="auth-form__label" for="full_name">Имя</label>
            <input class="auth-form__input" id="full_name" name="full_name" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" required value="<?= e($auth->old['full_name'] ?? '') ?>">
        </div>
        <div class="auth-form__group">
            <label class="auth-form__label" for="last_name">Фамилия</label>
            <input class="auth-form__input" id="last_name" name="last_name" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" required value="<?= e($auth->old['last_name'] ?? '') ?>">
        </div>
        <div class="auth-form__group">
            <label class="auth-form__label" for="patronymic">Отчество (необязательно)</label>
            <input class="auth-form__input" id="patronymic" name="patronymic" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" value="<?= e($auth->old['patronymic'] ?? '') ?>">
        </div>
        <div class="auth-form__group">
            <label class="auth-form__label" for="register_email">Электронная почта</label>
            <input class="auth-form__input" id="register_email" name="email" type="email" maxlength="150" autocomplete="email" required value="<?= e($auth->old['email'] ?? '') ?>">
        </div>
        <div class="auth-form__group">
            <label class="auth-form__label" for="register_password">Пароль (от 9 символов, заглавная буква и спецсимвол)</label>
            <div class="auth-form__password-field">
                <input class="auth-form__input" id="register_password" name="password" type="password" minlength="9" autocomplete="new-password" required>
                <button class="auth-form__password-toggle" type="button" data-password-toggle data-target="register_password" aria-controls="register_password" aria-pressed="false">Показать</button>
            </div>
        </div>
        <div class="auth-form__group">
            <label class="auth-form__label" for="password_confirm">Повторите пароль</label>
            <div class="auth-form__password-field">
                <input class="auth-form__input" id="password_confirm" name="password_confirm" type="password" minlength="9" autocomplete="new-password" required>
                <button class="auth-form__password-toggle" type="button" data-password-toggle data-target="password_confirm" aria-controls="password_confirm" aria-pressed="false">Показать</button>
            </div>
        </div>
        <button class="auth-form__button" type="submit">Зарегистрироваться</button>
        <p class="auth-form__register-link">Уже есть аккаунт? <a href="index.php?action=login">Войти</a></p>
    </form>
</section>
