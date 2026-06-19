<?php
require 'includes/app.php';

require_guest();
$error = '';

if (is_post()) {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['pass'] ?? '';
    $error = authenticate($login, $password);
}
?>
<?php render_head('вход'); ?>
<div class="app-shell">
    <?php render_topbar('index.php', ['reg.php' => 'Регистрация']); ?>

    <main class="auth-layout">
        <section class="hero-panel">
            <?php render_slider(); ?>
            <div class="hero-copy">
                <p class="eyebrow">Бронирование банкетов</p>
                <h1>Подберите помещение для праздника</h1>
                <p>Зал, ресторан, летняя или закрытая веранда с заявкой на удобную дату.</p>
            </div>
        </section>

        <section class="panel auth-card">
            <h2>Вход в личный кабинет</h2>
            <?php if (isset($_GET['registered'])): ?>
                <div class="msg ok">Регистрация завершена. Теперь войдите в личный кабинет.</div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="msg err"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="form-stack">
                <label>
                    <span>Логин</span>
                    <input type="text" name="login" autocomplete="username" required>
                </label>
                <label>
                    <span>Пароль</span>
                    <input type="password" name="pass" autocomplete="current-password" required>
                </label>
                <button type="submit">Войти</button>
                <a href="reg.php" class="text-link">Еще не зарегистрированы? Регистрация</a>
            </form>
        </section>
    </main>
</div>
<?php render_page_end(); ?>
