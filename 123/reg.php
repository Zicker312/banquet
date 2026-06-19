<?php
require 'includes/app.php';

require_guest();

$errors = [];
$values = [
    'fio' => '',
    'phone' => '',
    'email' => '',
    'login' => '',
];

if (is_post()) {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    $password = $_POST['pass'] ?? '';
    $errors = register_account($values, $password);
}
?>
<?php render_head('регистрация'); ?>
<div class="app-shell compact">
    <?php render_topbar('index.php', ['index.php' => 'Вход']); ?>

    <main class="single-column">
        <section class="panel">
            <p class="eyebrow">Новый клиент</p>
            <h1>Регистрация</h1>
            <form method="POST" class="form-stack">
                <label>
                    <span>ФИО</span>
                    <input type="text" name="fio" value="<?= e($values['fio']) ?>" required>
                    <?php if (isset($errors['fio'])): ?><small class="field-error"><?= e($errors['fio']) ?></small><?php endif; ?>
                </label>
                <label>
                    <span>Телефон</span>
                    <input type="tel" name="phone" placeholder="+7(999)-123-45-67" value="<?= e($values['phone']) ?>" required>
                    <?php if (isset($errors['phone'])): ?><small class="field-error"><?= e($errors['phone']) ?></small><?php endif; ?>
                </label>
                <label>
                    <span>E-mail</span>
                    <input type="email" name="email" value="<?= e($values['email']) ?>" required>
                    <?php if (isset($errors['email'])): ?><small class="field-error"><?= e($errors['email']) ?></small><?php endif; ?>
                </label>
                <label>
                    <span>Логин</span>
                    <input type="text" name="login" value="<?= e($values['login']) ?>" required>
                    <?php if (isset($errors['login'])): ?><small class="field-error"><?= e($errors['login']) ?></small><?php endif; ?>
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="pass" required>
                    <?php if (isset($errors['pass'])): ?><small class="field-error"><?= e($errors['pass']) ?></small><?php endif; ?>
                </label>
                <button type="submit">Зарегистрироваться</button>
                <a href="index.php" class="text-link">Уже зарегистрированы? Войти</a>
            </form>
        </section>
    </main>
</div>
<?php render_page_end(); ?>
