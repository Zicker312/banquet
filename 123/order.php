<?php
require 'includes/app.php';

require_user();

$error = '';

if (is_post()) {
    $selected_venue = $_POST['venue'] ?? '';
    $date_text = trim($_POST['banquet_date'] ?? '');
    $pay = $_POST['pay'] ?? '';
    $error = submit_banquet_order(current_user_id(), $selected_venue, $date_text, $pay);
}
?>
<?php render_head('новая заявка'); ?>
<div class="app-shell compact">
    <?php render_topbar('cab.php', ['cab.php' => 'Кабинет', 'out.php' => 'Выход']); ?>

    <main class="single-column">
        <section class="panel">
            <p class="eyebrow">Согласование администратором</p>
            <h1>Заявка на банкет</h1>
            <?php if ($error): ?><div class="msg err"><?= e($error) ?></div><?php endif; ?>

            <form method="POST" class="form-stack">
                <label>
                    <span>Помещение</span>
                    <select name="venue" required>
                        <?php render_options(VENUE_TYPES, $_POST['venue'] ?? ''); ?>
                    </select>
                </label>
                <label>
                    <span>Дата начала банкета</span>
                    <input type="text" name="banquet_date" placeholder="ДД.ММ.ГГГГ" inputmode="numeric" value="<?= e($_POST['banquet_date'] ?? '') ?>" required>
                </label>
                <label>
                    <span>Способ оплаты</span>
                    <select name="pay" required>
                        <?php render_options(PAYMENT_TYPES, $_POST['pay'] ?? ''); ?>
                    </select>
                </label>
                <button type="submit">Отправить заявку</button>
            </form>
        </section>
    </main>
</div>
<?php render_page_end(); ?>
