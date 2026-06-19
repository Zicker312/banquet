<?php
require 'includes/app.php';

require_admin();
$success = '';

if (is_post()) {
    $status = $_POST['status'] ?? 'new';
    $id = (int)($_POST['id'] ?? 0);
    $success = change_order_status($id, $status);
}

$filter_status = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 6;
$admin_page = get_admin_orders_page($filter_status, $sort, $page, $per_page);
$orders = $admin_page['orders'];
$total = $admin_page['total'];
$pages = $admin_page['pages'];
$page = $admin_page['page'];
?>
<?php render_head('администратор'); ?>
<div class="app-shell">
    <?php render_topbar('admin.php', ['admin.php' => 'Все заявки', 'out.php' => 'Выход']); ?>

    <main class="dashboard">
        <section class="section-head">
            <div>
                <p class="eyebrow">Панель управления</p>
                <h1>Заявки на банкеты</h1>
            </div>
            <span class="counter"><?= $total ?></span>
        </section>

        <?php if ($success): ?><div class="msg ok toast"><?= e($success) ?></div><?php endif; ?>

        <form method="GET" class="toolbar">
            <label>
                <span>Фильтр</span>
                <select name="status">
                    <option value="">Все статусы</option>
                    <?php render_options(ORDER_STATUSES, $filter_status); ?>
                </select>
            </label>
            <label>
                <span>Сортировка</span>
                <select name="sort">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Сначала новые</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Сначала старые</option>
                    <option value="date" <?= $sort === 'date' ? 'selected' : '' ?>>По дате банкета</option>
                    <option value="fio" <?= $sort === 'fio' ? 'selected' : '' ?>>По ФИО</option>
                </select>
            </label>
            <button type="submit">Применить</button>
        </form>

        <section class="grid">
            <?php foreach ($orders as $order): ?>
                <article class="card <?= e($order['status']) ?>">
                    <div class="card-top">
                        <strong>Заявка №<?= $order['id'] ?></strong>
                        <span class="status"><?= ORDER_STATUSES[$order['status']] ?></span>
                    </div>
                    <dl class="details">
                        <div><dt>Клиент</dt><dd><?= e($order['fio']) ?></dd></div>
                        <div><dt>Контакты</dt><dd><?= e($order['phone']) ?><br><?= e($order['email']) ?></dd></div>
                        <div><dt>Помещение</dt><dd><?= VENUE_TYPES[$order['venue']] ?? e($order['venue']) ?></dd></div>
                        <div><dt>Дата</dt><dd><?= format_date_ru($order['banquet_date']) ?></dd></div>
                        <div><dt>Оплата</dt><dd><?= PAYMENT_TYPES[$order['pay']] ?? e($order['pay']) ?></dd></div>
                    </dl>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        <label>
                            <span>Новый статус</span>
                            <select name="status">
                                <?php render_options(ORDER_STATUSES, $order['status']); ?>
                            </select>
                        </label>
                        <button type="submit">Обновить статус</button>
                    </form>
                </article>
            <?php endforeach; ?>
            <?php if (!$orders): ?>
                <div class="empty-state">
                    <h3>Заявки не найдены</h3>
                    <p>Измените фильтр или вернитесь к полному списку.</p>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="Постраничная навигация">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>" href="?status=<?= urlencode($filter_status) ?>&sort=<?= urlencode($sort) ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </main>
</div>
<?php render_page_end(); ?>
