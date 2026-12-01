<section class="user-profile">
    <h1 class="user-profile__title">Личный кабинет</h1>
    <p class="user-profile__lead">Ваши данные аккаунта проката.</p>
    <dl class="user-profile__details">
        <div class="user-profile__row"><dt>ID аккаунта</dt><dd><?= (int) $profile['user_id'] ?></dd></div>
        <div class="user-profile__row"><dt>Имя</dt><dd><?= e($profile['full_name']) ?></dd></div>
        <div class="user-profile__row"><dt>Фамилия</dt><dd><?= e($profile['last_name']) ?: 'Не указана' ?></dd></div>
        <div class="user-profile__row"><dt>Отчество</dt><dd><?= e($profile['patronymic']) ?: 'Не указано' ?></dd></div>
        <div class="user-profile__row"><dt>E-mail</dt><dd><?= e($profile['email']) ?></dd></div>
        <div class="user-profile__row"><dt>Роль</dt><dd><?= e($profile['role']) ?></dd></div>
        <div class="user-profile__row"><dt>Телефон</dt><dd><?= e($profile['phone']) ?: 'Не указан' ?></dd></div>
        <div class="user-profile__row"><dt>Город</dt><dd><?= e($profile['city']) ?: 'Не указан' ?></dd></div>
        <div class="user-profile__row"><dt>Дата рождения</dt><dd><?= e($profile['birth_date']) ?: 'Не указана' ?></dd></div>
        <div class="user-profile__row"><dt>О себе</dt><dd><?= nl2br(e($profile['about_me'])) ?: 'Не указано' ?></dd></div>
        <div class="user-profile__row"><dt>Дата регистрации</dt><dd><?= e($profile['created_at']) ?></dd></div>
    </dl>
    <a class="profile-action" href="index.php?action=profile-edit">Редактировать профиль</a>
</section>
