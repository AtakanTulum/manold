<?php
    $subcategoryFilter = trim((string) ($_GET['subcategory'] ?? ''));
    $categoryFilterNormalized = $categoryFilter === '' ? '' : t($categoryFilter);
    $subcategoryFilterNormalized = $subcategoryFilter === '' ? '' : t($subcategoryFilter);
    $collectionLabel = current_language() === 'en' ? 'collection' : 'koleksiyonu';
    $searchResultsLabel = current_language() === 'en' ? 'Results for "%s"' : '"%s" için sonuçlar';
    $visibleProducts = array_filter($products, static function (array $item) use ($search, $categoryFilterNormalized, $subcategoryFilterNormalized): bool {
        $searchTarget = t($item['name']) . ' ' . t($item['category']) . ' ' . t($item['subcategory']);
        $matchesSearch = $search === '' || stripos($searchTarget, $search) !== false;
        $matchesCategory = $categoryFilterNormalized === '' || t($item['category']) === $categoryFilterNormalized;
        $matchesSubcategory = $subcategoryFilterNormalized === '' || t($item['subcategory']) === $subcategoryFilterNormalized;
        return $matchesSearch && $matchesCategory && $matchesSubcategory;
    });
    ?>
    <?php if ($search === '' && $categoryFilter === '' && $subcategoryFilter === ''): ?>
        <section class="hero">
            <div class="hero-inner">
                <div class="hero-copy">
                    <span class="eyebrow" data-i18n="newSeasonEyebrow">ManOld · Yeni sezon</span>
                    <h1 data-i18n="heroTitle">Az ama<br>öz, tam sen.</h1>
                    <p data-i18n="heroText">Vintage dokular, sıcak kahve tonları ve şehir hayatına uyum sağlayan modern klasikler. Her gün yeniden seveceğin parçalar.</p>
                    <a class="button" href="#products" data-i18n="exploreCollection">Koleksiyonu keşfet</a>
                </div>
                <img class="hero-image" src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=85" alt="Şehirli stil ve yeni sezon moda koleksiyonu">
            </div>
        </section>
    <?php endif; ?>

    <main class="wrap section" id="products">
        <div class="section-heading">
            <span class="eyebrow"><?= $search !== '' ? '<span data-i18n="searchResults">Arama sonuçları</span>' : '<span data-i18n="manOldSelection">ManOld seçkisi</span>' ?></span>
            <h2 data-i18n="wardrobeClassics"><?= $search !== '' ? sprintf($searchResultsLabel, e($search)) : ($categoryFilter !== '' ? e(t($categoryFilter)) . ' ' . e($collectionLabel) : e(t('Gardırobun klasikleri'))) ?></h2>
            <p data-i18n="sectionTagline">Vintage esintiler, zengin dokular ve modern klasikler.</p>
        </div>
        <?php
        $usdRateLabel = current_language() === 'en' ? 'Reference USD rate (provider updates daily)' : 'Referans USD kuru (sağlayıcı günlük günceller)';
        $usdUpdatedLabel = current_language() === 'en' ? 'Data time' : 'Veri saati';
        $usdRefreshError = current_language() === 'en'
            ? 'USD rate could not be refreshed; displayed conversions use the last available rate.'
            : 'USD kuru yenilenemedi; gösterilen karşılıklar son alınan kura göredir.';
        ?>
        <p class="exchange-rate-note" data-usd-rate-note data-rate-label="<?= e($usdRateLabel) ?>" data-updated-label="<?= e($usdUpdatedLabel) ?>" data-refresh-error="<?= e($usdRefreshError) ?>"><?= e(usd_rate_note($usdTryRate)) ?></p>
        <?php if ($categoryFilter !== '' || $search !== ''): ?>
            <div class="category-bar">
                <span class="eyebrow"><?= count($visibleProducts) ?> <span data-i18n="productsLabel">ürün</span></span>
                <div class="category-chips">
                    <a class="chip <?= $categoryFilter === '' ? 'active' : '' ?>" href="?page=home" data-i18n="allProducts">Tüm ürünler</a>
                    <?php foreach (array_keys($categories) as $categoryName): ?>
                        <a class="chip <?= $categoryFilter === $categoryName ? 'active' : '' ?>" href="?page=home&category=<?= urlencode($categoryName) ?>"><?= e(t($categoryName)) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($visibleProducts): ?>
            <div class="product-grid">
                <?php foreach ($visibleProducts as $id => $item): ?>
                    <?php
                    $productImage = (string) ($item['images'][0] ?? '');
                    $uploadedProductImage = str_starts_with($productImage, 'assets/uploads/products/');
                    ?>
                    <article class="product-card">
                        <a class="product-photo" href="?page=product&id=<?= urlencode((string) $id) ?>">
                            <img class="<?= $uploadedProductImage ? 'uploaded-product-image' : '' ?>" src="<?= e($productImage) ?>" alt="<?= e(t($item['name'])) ?>" loading="lazy">
                            <span class="badge"><?= e(t($item['badge'])) ?></span>
                        </a>
                        <div class="product-info">
                            <a class="product-name" href="?page=product&id=<?= urlencode((string) $id) ?>"><?= e(t($item['name'])) ?></a>
                            <div class="product-meta">
                                <span class="product-price-stack">
                                    <span><?= money((float) $item['price']) ?><?php if ($item['old_price']): ?><span class="old-price"><?= money((float) $item['old_price']) ?></span><?php endif; ?></span>
                                    <?php $usdPrice = usd_money((float) $item['price'], $usdTryRate); ?>
                                    <span class="usd-price js-usd-price" data-usd-try-price="<?= e(number_format((float) $item['price'], 2, '.', '')) ?>"><?= $usdPrice !== null ? '≈ ' . e($usdPrice) : '—' ?></span>
                                </span>
                                <span><?= e(t($item['category'])) ?></span>
                            </div>
                            <div class="product-color"><?= e(t($item['color'])) ?></div>
                            <div class="cotton-note" data-i18n="cottonNote">Doğal dokunuş <span>·</span> %100 Pamuk</div>
                            <form method="post">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                <input type="hidden" name="action" value="add_to_cart">
                                <input type="hidden" name="product_id" value="<?= e((string) $id) ?>">
                                <button class="card-add" type="submit" data-i18n="addToCart">Sepete ekle</button>
                            </form>
                            <a class="whatsapp-order" href="<?= e(whatsapp_link($whatsappNumber, 'Merhaba, ' . t($item['name']) . ' ürünü (' . money((float) $item['price']) . ') hakkında bilgi almak ve sipariş vermek istiyorum.')) ?>" target="_blank" rel="noopener noreferrer" data-i18n="orderByWhatsapp">WhatsApp ile sipariş ver</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><h2 data-i18n="notFoundTitle">Aradığın ürünü bulamadık.</h2><p data-i18n="notFoundText">Başka bir kelime deneyebilir veya tüm ürünlere göz atabilirsin.</p><a class="button" href="?page=home" data-i18n="viewAllProducts">Tüm ürünleri gör</a></div>
        <?php endif; ?>
    </main>
    <section class="benefits">
        <div class="benefits-inner">
            <div class="benefit"><span>✧</span><strong data-i18n="benefitFabric">Nitelikli kumaşlar</strong><span data-i18n="benefitFabricText">Yıllarca severek kullanacağın dokular</span></div>
            <div class="benefit"><span>◇</span><strong data-i18n="benefitShipping">Ücretsiz kargo</strong><span data-i18n="benefitShippingText">Güvenli ve özenli teslimat</span></div>
            <div class="benefit"><span>↺</span><strong data-i18n="benefitSupport">Kişisel destek</strong><span data-i18n="benefitSupportText">WhatsApp üzerinden bize ulaş</span></div>
        </div>
    </section>
