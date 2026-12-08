<?php
/** @var array{page: int, last_page: int, total: int} $pager */
if (($pager['last_page'] ?? 1) <= 1) {
    return;
}

$rawQuery = request()->query();
$query = [];
if (is_array($rawQuery)) {
    foreach ($rawQuery as $key => $value) {
        if (!is_string($key) || $key === '' || $key === 'page') {
            continue;
        }
        if ($value === null || $value === '') {
            continue;
        }
        $query[$key] = $value;
    }
}

$currentPage = max(1, (int) ($pager['page'] ?? 1));
$lastPage = max(1, (int) ($pager['last_page'] ?? 1));
$path = request()->path();

$link = static function (int $page) use ($path, $query): string {
    return url($path, array_merge($query, ['page' => max(1, $page)]));
};

$start = max(1, $currentPage - 2);
$end = min($lastPage, $currentPage + 2);
?>
<nav class="pagination" aria-label="Phân trang">
    <?php if ($currentPage > 1): ?>
        <a href="<?= e($link($currentPage - 1)) ?>" aria-label="Trang trước">‹</a>
    <?php endif ?>

    <?php for ($i = $start; $i <= $end; $i++): ?>
        <a href="<?= e($link($i)) ?>" class="<?= $i === $currentPage ? 'current' : '' ?>" <?= $i === $currentPage ? 'aria-current="page"' : '' ?>><?= $i ?></a>
    <?php endfor ?>

    <?php if ($currentPage < $lastPage): ?>
        <a href="<?= e($link($currentPage + 1)) ?>" aria-label="Trang sau">›</a>
    <?php endif ?>
</nav>