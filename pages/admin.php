<?php
if (!is_admin_user()) {
    redirect('?page=home');
}

$users = load_users();
$orders = read_json_store(orders_store_path());
$products = load_products($products);
$customerCount = count($users);
$categoryStats = [];
$productCount = count($products);
foreach ($products as $product) {
    $categoryName = t($product['category'] ?? '');
    $categoryStats[$categoryName] = ($categoryStats[$categoryName] ?? 0) + 1;
}
$totalRevenue = 0.0;
foreach ($orders as $order) {
    if (is_array($order) && isset($order['total'])) {
        $totalRevenue += (float) $order['total'];
    }
}
?>
<main class="wrap content">
    <section class="form-card" style="max-width:1100px; margin:30px auto;">
        <span class="eyebrow" style="display:block; margin-bottom:10px;">Admin Panel</span>
        <h1 style="margin-bottom:20px;">Yönetim</h1>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:24px;">
            <div style="padding:18px; border:1px solid var(--line); border-radius:18px; background:var(--paper);">
                <div style="font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--muted);">Toplam kullanıcı</div>
                <div style="font-size:32px; margin-top:8px; font-weight:700;"><?= (int) $customerCount ?></div>
            </div>
            <div style="padding:18px; border:1px solid var(--line); border-radius:18px; background:var(--paper);">
                <div style="font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--muted);">Toplam sipariş</div>
                <div style="font-size:32px; margin-top:8px; font-weight:700;"><?= count($orders) ?></div>
            </div>
            <div style="padding:18px; border:1px solid var(--line); border-radius:18px; background:var(--paper);">
                <div style="font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:var(--muted);">Ciro</div>
                <div style="font-size:32px; margin-top:8px; font-weight:700;"><?= money($totalRevenue) ?></div>
            </div>
        </div>

        <section class="admin-category-stats" aria-labelledby="category-stats-title">
            <h2 id="category-stats-title" data-i18n="categoryProductStats">Kategori ürün dağılımı</h2>
            <p class="admin-stats-note" data-i18n="categoryStatsDescription">Yüzdeler toplam ürün sayısına göre hesaplanır.</p>
            <?php if ($categoryStats): ?>
                <div class="admin-category-grid">
                    <?php foreach ($categoryStats as $categoryName => $categoryCount): ?>
                        <?php $categoryPercent = $productCount > 0 ? ($categoryCount / $productCount) * 100 : 0; ?>
                        <div class="admin-category-stat">
                            <strong><?= e($categoryName) ?></strong>
                            <span><?= (int) $categoryCount ?> <span data-i18n="productsLabel">ürün</span></span>
                            <span class="admin-category-percent"><?= number_format($categoryPercent, 1, ',', '.') ?>%</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="admin-stats-note" data-i18n="noCategoryProducts">Henüz kategorilerde ürün yok.</p>
            <?php endif; ?>
        </section>

        <div style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:24px; margin-top:24px;">
            <div>
                <h2 style="margin-bottom:12px;">Kayıtlı kullanıcılar</h2>
                <div style="display:flex; flex-direction:column; gap:12px;">
                    <?php foreach ($users as $user): ?>
                        <div style="padding:14px; border:1px solid var(--line); border-radius:16px; background:var(--paper);">
                            <form method="post" style="display:grid; gap:10px;">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                <input type="hidden" name="action" value="admin_update_user">
                                <input type="hidden" name="user_id" value="<?= e((string) ($user['id'] ?? '')) ?>">
                                <div style="display:grid; grid-template-columns:1fr 1fr 120px; gap:10px;">
                                    <input type="text" name="name" value="<?= e((string) ($user['name'] ?? '')) ?>" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                                    <input type="email" name="email" value="<?= e((string) ($user['email'] ?? '')) ?>" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                                    <select name="role" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                                        <option value="customer" <?= ((string) ($user['role'] ?? 'customer')) === 'customer' ? 'selected' : '' ?>>customer</option>
                                        <option value="admin" <?= ((string) ($user['role'] ?? 'customer')) === 'admin' ? 'selected' : '' ?>>admin</option>
                                    </select>
                                </div>
                                <div style="display:flex; gap:10px; justify-content:flex-end; flex-wrap:wrap;">
                                    <button type="submit" class="button" style="padding:9px 16px;">Kaydet</button>
                            </form>
                                    <form method="post">
                                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                        <input type="hidden" name="action" value="admin_delete_user">
                                        <input type="hidden" name="user_id" value="<?= e((string) ($user['id'] ?? '')) ?>">
                                        <button type="submit" class="button button-light" style="padding:9px 16px;">Sil</button>
                                    </form>
                                </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h2 style="margin-bottom:12px;">Ürün yönetimi</h2>
                <form id="admin-product-form" method="post" enctype="multipart/form-data" style="display:grid; gap:12px; padding:14px; border:1px solid var(--line); border-radius:16px; background:var(--paper); margin-bottom:18px;">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="admin_add_product">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <input type="text" name="product_id" placeholder="ürün-kodu" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                        <input type="number" step="0.01" min="0" name="price" placeholder="fiyat" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <input type="text" name="name_tr" placeholder="Türkçe isim" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                        <input type="text" name="name_en" placeholder="İngilizce isim" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <input type="text" name="category_tr" placeholder="Kategori TR" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                        <input type="text" name="category_en" placeholder="Kategori EN" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <input type="text" name="subcategory_tr" placeholder="Alt kategori TR" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                        <input type="text" name="subcategory_en" placeholder="Alt kategori EN" style="padding:10px 12px; border:1px solid var(--line); border-radius:10px; background:transparent;">
                    </div>
                    <div class="field admin-product-image-field">
                        <label for="product-images">Ürün fotoğrafları (en fazla 5)</label>
                        <input id="product-images" name="product_images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required data-product-images>
                        <small class="field-hint">JPG, PNG veya WebP; her biri en fazla 5 MB. Fotoğrafları kırpıp her biri için ayrı filtre seçebilirsin.</small>
                        <div class="admin-product-crops" data-product-crops></div>
                        <small class="field-hint profile-photo-error" data-product-image-error hidden></small>
                    </div>
                    <button type="submit" class="button">Ürün ekle</button>
                </form>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <?php foreach ($products as $productId => $product): ?>
                        <?php
                        $productName = is_array($product['name'] ?? null)
                            ? $product['name']
                            : ['tr' => t($product['name'] ?? ''), 'en' => t($product['name'] ?? '')];
                        $productCategory = is_array($product['category'] ?? null)
                            ? $product['category']
                            : ['tr' => t($product['category'] ?? ''), 'en' => t($product['category'] ?? '')];
                        $productSubcategory = is_array($product['subcategory'] ?? null)
                            ? $product['subcategory']
                            : ['tr' => t($product['subcategory'] ?? ''), 'en' => t($product['subcategory'] ?? '')];
                        $productDescription = is_array($product['description'] ?? null)
                            ? $product['description']
                            : ['tr' => t($product['description'] ?? ''), 'en' => t($product['description'] ?? '')];
                        $productImages = is_array($product['images'] ?? null)
                            ? $product['images']
                            : [(string) ($product['images'] ?? '')];
                        ?>
                        <article class="admin-product-item">
                            <div class="admin-product-summary">
                                <div>
                                    <div style="font-weight:700;"><?= e(t($product['name'])) ?></div>
                                    <div style="color:var(--muted); font-size:12px;"><?= e(t($product['category'])) ?> / <?= e(t($product['subcategory'])) ?></div>
                                    <div class="admin-product-price"><?= e(money((float) ($product['price'] ?? 0))) ?></div>
                                </div>
                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="action" value="admin_delete_product">
                                    <input type="hidden" name="product_id" value="<?= e((string) $productId) ?>">
                                    <button type="submit" class="button button-light">Kaldır</button>
                                </form>
                            </div>
                            <details class="admin-product-edit">
                                <summary>Ürünü düzenle</summary>
                                <form method="post" enctype="multipart/form-data" class="admin-product-edit-form">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="action" value="admin_update_product">
                                    <input type="hidden" name="product_id" value="<?= e((string) $productId) ?>">
                                    <div class="admin-product-edit-grid">
                                        <label>Ürün adı (TR)
                                            <input type="text" name="name_tr" required value="<?= e((string) ($productName['tr'] ?? '')) ?>">
                                        </label>
                                        <label>Ürün adı (EN)
                                            <input type="text" name="name_en" required value="<?= e((string) ($productName['en'] ?? '')) ?>">
                                        </label>
                                        <label>Fiyat (TL)
                                            <input type="number" step="0.01" min="0.01" name="price" required value="<?= e((string) ($product['price'] ?? '')) ?>">
                                        </label>
                                        <label>Kategori (TR)
                                            <input type="text" name="category_tr" required value="<?= e((string) ($productCategory['tr'] ?? '')) ?>">
                                        </label>
                                        <label>Kategori (EN)
                                            <input type="text" name="category_en" required value="<?= e((string) ($productCategory['en'] ?? '')) ?>">
                                        </label>
                                        <label>Alt kategori (TR)
                                            <input type="text" name="subcategory_tr" required value="<?= e((string) ($productSubcategory['tr'] ?? '')) ?>">
                                        </label>
                                        <label>Alt kategori (EN)
                                            <input type="text" name="subcategory_en" required value="<?= e((string) ($productSubcategory['en'] ?? '')) ?>">
                                        </label>
                                        <label>Açıklama (TR)
                                            <textarea name="description_tr" rows="4" required><?= e((string) ($productDescription['tr'] ?? '')) ?></textarea>
                                        </label>
                                        <label>Açıklama (EN)
                                            <textarea name="description_en" rows="4" required><?= e((string) ($productDescription['en'] ?? '')) ?></textarea>
                                        </label>
                                    </div>
                                    <?php if ($productImages !== []): ?>
                                        <div class="admin-product-existing-images" aria-label="Mevcut ürün fotoğrafları">
                                            <?php foreach ($productImages as $productImage): ?>
                                                <?php if (is_string($productImage) && $productImage !== ''): ?>
                                                    <img src="<?= e($productImage) ?>" alt="">
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="field admin-product-image-field">
                                        <label class="admin-product-image-label">Yeni fotoğraflar (en fazla 5)
                                            <input name="product_images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple data-product-images>
                                        </label>
                                        <small class="field-hint">Fotoğraf seçmezsen mevcut fotoğraflar korunur. Yeni fotoğraf seçersen galeri yenilenir; kırpıp her biri için filtre seçebilirsin.</small>
                                        <div class="admin-product-crops" data-product-crops></div>
                                        <small class="field-hint profile-photo-error" data-product-image-error hidden></small>
                                    </div>
                                    <button type="submit" class="button">Değişiklikleri kaydet</button>
                                </form>
                            </details>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>
