<section class="user-profile">
    <h1 class="user-profile__title">Редактирование профиля</h1>
    <?php foreach ($auth->errors as $error): ?>
        <p class="alert alert--error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form class="profile-form" action="index.php?action=profile-edit" method="POST">
        <?= csrf_field() ?>
        <label class="profile-form__field">Имя
            <input name="full_name" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" required value="<?= e($auth->old['name'] ?? $profile['full_name']) ?>">
        </label>
        <label class="profile-form__field">Фамилия
            <input name="last_name" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" <?= !empty($profile['last_name']) ? 'required' : '' ?> value="<?= e($auth->old['surname'] ?? $profile['last_name']) ?>">
        </label>
        <label class="profile-form__field">Отчество (необязательно)
            <input name="patronymic" type="text" maxlength="100" pattern="[А-ЯЁа-яё]+" title="Одно слово русскими буквами" value="<?= e($auth->old['patronymic'] ?? $profile['patronymic']) ?>">
        </label>
        <label class="profile-form__field">Телефон
            <input name="phone" type="tel" maxlength="30" value="<?= e($auth->old['phone'] ?? $profile['phone']) ?>">
        </label>
        <label class="profile-form__field">Город
            <input name="city" type="text" maxlength="100" value="<?= e($auth->old['city'] ?? $profile['city']) ?>">
        </label>
        <label class="profile-form__field">Дата рождения
            <input name="birth_date" type="date" max="<?= e(date('Y-m-d')) ?>" value="<?= e($auth->old['birthDate'] ?? $profile['birth_date']) ?>">
        </label>
        <label class="profile-form__field">О себе
            <textarea name="about_me" maxlength="500" rows="4"><?= e($auth->old['aboutMe'] ?? $profile['about_me']) ?></textarea>
        </label>
        <button class="auth-form__button" type="submit">Сохранить профиль</button>
    </form>

    <h2 class="user-profile__subtitle">Смена пароля</h2>
    <form class="profile-form" action="index.php?action=change-password" method="POST">
        <?= csrf_field() ?>
        <label class="profile-form__field">Текущий пароль
            <input name="current_password" type="password" autocomplete="current-password" required>
        </label>
        <label class="profile-form__field">Новый пароль (от 9 символов, заглавная буква и спецсимвол)
            <span class="auth-form__password-field">
                <input id="new_password" name="new_password" type="password" minlength="9" autocomplete="new-password" required>
                <button class="auth-form__password-toggle" type="button" data-password-toggle data-target="new_password" aria-controls="new_password" aria-pressed="false">Показать</button>
            </span>
        </label>
        <label class="profile-form__field">Повторите новый пароль
            <span class="auth-form__password-field">
                <input id="new_password_confirm" name="new_password_confirm" type="password" minlength="9" autocomplete="new-password" required>
                <button class="auth-form__password-toggle" type="button" data-password-toggle data-target="new_password_confirm" aria-controls="new_password_confirm" aria-pressed="false">Показать</button>
            </span>
        </label>
        <button class="auth-form__button" type="submit">Изменить пароль</button>
    </form>
</section>
