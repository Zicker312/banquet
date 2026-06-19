<?php
require 'includes/app.php';

require_user();
$user_id = current_user_id();
$review_success = '';
$review_error = '';

if (is_post() && isset($_POST['review_create'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $text = trim($_POST['review_text'] ?? '');
    [$review_success, $review_error] = submit_review($user_id, $order_id, $text);
}

$orders = get_user_orders($user_id);
?>
<?php render_head('личный кабинет'); ?>
<div class="app-shell">
    <?php render_topbar('cab.php', ['order.php' => 'Новая заявка', '#history' => 'История', 'out.php' => 'Выход']); ?>

    <main class="dashboard">
        <section class="welcome">
            <div>
                <p class="eyebrow">Личный кабинет</p>
                <h1><?= e(current_user_name()) ?></h1>
            </div>
            <a class="btn" href="order.php">Оформить заявку</a>
        </section>

        <?php render_slider(); ?>

        <section id="history">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Заявки</p>
                    <h2>История бронирований</h2>
                </div>
                <span class="counter"><?= count($orders) ?></span>
            </div>

            <?php if ($review_success): ?><div class="msg ok"><?= e($review_success) ?></div><?php endif; ?>
            <?php if ($review_error): ?><div class="msg err"><?= e($review_error) ?></div><?php endif; ?>

            <div class="grid">
                <?php foreach ($orders as $order): ?>
                    <article class="card <?= e($order['status']) ?>">
                        <div class="card-top">
                            <strong>Заявка №<?= $order['id'] ?></strong>
                            <span class="status"><?= ORDER_STATUSES[$order['status']] ?></span>
                        </div>
                        <dl class="details">
                            <div><dt>Помещение</dt><dd><?= VENUE_TYPES[$order['venue']] ?? e($order['venue']) ?></dd></div>
                            <div><dt>Дата банкета</dt><dd><?= format_date_ru($order['banquet_date']) ?></dd></div>
                            <div><dt>Оплата</dt><dd><?= PAYMENT_TYPES[$order['pay']] ?? e($order['pay']) ?></dd></div>
                        </dl>

                        <?php if ($order['review_text']): ?>
                            <div class="review-box"><?= e($order['review_text']) ?></div>
                        <?php elseif (can_review_order($order['status'])): ?>
                            <form method="POST" class="review-form">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <textarea name="review_text" rows="3" placeholder="Ваш отзыв о банкете" required></textarea>
                                <button type="submit" name="review_create">Оставить отзыв</button>
                            </form>
                        <?php else: ?>
                            <p class="muted">Отзыв станет доступен после изменения статуса администратором.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
                <?php if (!$orders): ?>
                    <div class="empty-state">
                        <h3>Заявок пока нет</h3>
                        <p>Выберите помещение, дату банкета и способ оплаты.</p>
                        <a class="btn" href="order.php">Создать первую заявку</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</div>
<?php render_page_end(); ?>
