<?php

function render_head(string $title): void
{
    ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME . ' - ' . $title) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
}

function render_topbar(string $home, array $links = []): void
{
    ?>
    <header class="topbar">
        <a class="brand" href="<?= e($home) ?>">
            <span class="brand-mark">Б</span>
            <span><?= APP_NAME ?></span>
        </a>
        <?php if ($links): ?>
            <nav class="nav">
                <?php foreach ($links as $href => $label): ?>
                    <a href="<?= e($href) ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </header>
<?php
}

function render_slider(): void
{
    $slides = [
        ['assets/banquet-1.svg', 'Банкетный зал'],
        ['assets/banquet-2.svg', 'Ресторан'],
        ['assets/banquet-3.svg', 'Летняя веранда'],
        ['assets/banquet-4.svg', 'Закрытая веранда'],
    ];
    ?>
    <section class="slider-container" aria-label="Помещения для банкетов">
        <div class="slider-track">
            <?php foreach ($slides as [$src, $alt]): ?>
                <div class="slide"><img src="<?= e($src) ?>" alt="<?= e($alt) ?>"></div>
            <?php endforeach; ?>
        </div>
        <button class="slider-btn prev" type="button" onclick="prevSlide()" aria-label="Предыдущий слайд">‹</button>
        <button class="slider-btn next" type="button" onclick="nextSlide()" aria-label="Следующий слайд">›</button>
    </section>
<?php
}

function render_options(array $items, string $selected = ''): void
{
    foreach ($items as $key => $label) {
        $is_selected = $selected === (string)$key ? ' selected' : '';
        echo '<option value="' . e((string)$key) . '"' . $is_selected . '>' . e($label) . '</option>';
    }
}

function render_page_end(): void
{
    ?>
<script src="script.js"></script>
</body>
</html>
<?php
}
