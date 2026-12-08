<?php
$this->extend('layouts/admin', ['title' => 'Sản phẩm', 'heading' => 'Sản phẩm']);

$categoryId = (string) ($categoryId ?? '');
$minPrice = (string) ($minPrice ?? '');
$maxPrice = (string) ($maxPrice ?? '');
$stockFilter = (string) ($stock ?? '');
$statusFilter = (string) ($status ?? '');
$hasActiveFilter = ($q !== '') || ($categoryId !== '') || ($minPrice !== '') || ($maxPrice !== '') || ($stockFilter !== '') || ($statusFilter !== '');
?>

<div class="card">
    <div class="toolbar">
        <form method="get" class="inline" style="flex-wrap: wrap; gap: 8px; align-items: center;">
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tên hoặc SKU...">

            <select name="category_id" aria-label="Lọc theo danh mục">
                <option value="">Tất cả danh mục</option>
                <?php foreach (($categories ?? []) as $catId => $catName): ?>
                    <option value="<?= (int) $catId ?>" <?= $categoryId === (string) $catId ? 'selected' : '' ?>>
                        <?= e((string) $catName) ?>
                    </option>
                <?php endforeach ?>
            </select>

            <input type="number" name="min_price" value="<?= e($minPrice) ?>" min="0" step="1000" placeholder="Giá từ (₫)" aria-label="Giá tối thiểu" style="width: 130px;">
            <input type="number" name="max_price" value="<?= e($maxPrice) ?>" min="0" step="1000" placeholder="Giá đến (₫)" aria-label="Giá tối đa" style="width: 130px;">

            <select name="stock" aria-label="Lọc theo tồn kho">
                <option value="">Tất cả tồn kho</option>
                <option value="in_stock" <?= $stockFilter === 'in_stock' ? 'selected' : '' ?>>Còn hàng (&gt; 0)</option>
                <option value="low_stock" <?= $stockFilter === 'low_stock' ? 'selected' : '' ?>>Sắp hết (≤ 5)</option>
                <option value="out_of_stock" <?= $stockFilter === 'out_of_stock' ? 'selected' : '' ?>>Hết hàng (= 0)</option>
            </select>

            <select name="status" aria-label="Lọc theo trạng thái">
                <option value="">Tất cả trạng thái</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Đang bán</option>
                <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Nháp</option>
            </select>

            <button class="btn btn-sm" type="submit">Lọc</button>
            <?php if ($hasActiveFilter): ?>
                <a class="btn btn-sm btn-ghost" href="<?= url('/admin/products') ?>">Xóa lọc</a>
            <?php endif ?>
        </form>

        <div class="inline">
            <a class="btn btn-ghost" href="<?= url('/admin/products/trash') ?>">🗑 Thùng rác (<?= (int) $trashCount ?>)</a>
            <a class="btn" href="<?= url('/admin/products/create') ?>">+ Thêm sản phẩm</a>
        </div>
    </div>

    <?php if (!$pager['data']): ?>
        <div class="empty">Không có sản phẩm phù hợp với bộ lọc.</div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th></th>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pager['data'] as $p): ?>
                    <tr>
                        <td><span class="cart-thumb"><?= $this->insert('partials/product-image', ['product' => $p]) ?></span></td>
                        <td><strong><?= e($p['name']) ?></strong><br><small class="muted"><?= e($p['sku'] ?? '') ?></small><?= $p['is_featured'] ? ' <span class="pill pill-info">Nổi bật</span>' : '' ?><?= $p['has_variants'] ? ' <span class="pill pill-warning">Có phân loại</span>' : '' ?></td>
                        <td data-label="Danh mục"><?= e($categories[$p['category_id']] ?? '—') ?></td>
                        <td data-label="Giá">
                            <?= $p['has_variants'] ? 'Từ ' : '' ?><?= money(App\Services\PriceCalculator::unitPrice($p)) ?>
                            <?php if ($p['sale_price']): ?><br><del class="muted"><?= money($p['price']) ?></del><?php endif ?>
                        </td>
                        <td data-label="Tồn kho" class="<?= (int) $p['stock'] <= 5 ? 'text-danger' : '' ?>"><?= (int) $p['stock'] ?></td>
                        <td data-label="Trạng thái"><span class="pill pill-<?= $p['status'] === 'active' ? 'success' : 'warning' ?>"><?= $p['status'] === 'active' ? 'Đang bán' : 'Nháp' ?></span></td>
                        <td class="actions">
                            <a class="btn btn-sm btn-ghost" href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>">Sửa</a>
                            <a class="btn btn-sm btn-ghost" href="<?= url('/admin/products/' . (int) $p['id'] . '/edit#product-variants-manager') ?>">Biến thể</a>
                            <form action="<?= url('/admin/products/' . (int) $p['id']) ?>" method="post">
                                <?= csrf_field() ?><?= method_field('DELETE') ?>
                                <button class="btn btn-sm btn-danger" type="submit" data-confirm="Chuyển sản phẩm này vào thùng rác?">Xoá</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <?= $this->insert('partials/pagination', ['pager' => $pager]) ?>
    <?php endif ?>
</div>