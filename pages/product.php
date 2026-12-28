<main class="wrap content">
        <?php if (!$product): ?>
            <div class="empty-state"><h1 data-i18n="productNotFound">Ürün bulunamadı.</h1><a class="button" href="?page=home" data-i18n="backToStore">Mağazaya dön</a></div>
        <?php else: ?>
            <?php
            $firstProductImage = (string) ($product['images'][0] ?? '');
            $firstProductImageUploaded = str_starts_with($firstProductImage, 'assets/uploads/products/');
            ?>
            <div class="breadcrumb"><a href="?page=home" data-i18n="homeBreadcrumb">Anasayfa</a> / <?= e(t($product['category'])) ?> / <?= e(t($product['name'])) ?></div>
            <section class="detail">
                <div class="gallery <?= count($product['images']) === 1 ? 'gallery-single' : '' ?>">
                    <?php if (count($product['images']) > 1): ?>
                        <div class="thumbnails">
                            <?php foreach ($product['images'] as $index => $image): ?>
                                <?php $uploadedProductImage = str_starts_with((string) $image, 'assets/uploads/products/'); ?>
                                <button class="thumbnail <?= $index === 0 ? 'active' : '' ?>" type="button" data-image="<?= e($image) ?>" data-image-fit="<?= $uploadedProductImage ? 'contain' : 'cover' ?>" aria-label="Ürün fotoğrafı <?= $index + 1 ?>">
                                    <img class="<?= $uploadedProductImage ? 'uploaded-product-image' : '' ?>" src="<?= e($image) ?>" alt="" loading="lazy">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <img class="main-image <?= $firstProductImageUploaded ? 'uploaded-product-image' : '' ?>" id="main-product-image" src="<?= e($firstProductImage) ?>" alt="<?= e(t($product['name'])) ?>">
                </div>
                <div class="detail-info">
                    <span class="eyebrow"><?= e(t($product['category'])) ?> · <?= e(t($product['subcategory'])) ?></span>
                    <h1><?= e(t($product['name'])) ?></h1>
                    <div class="detail-price"><?= money((float) $product['price']) ?><?php if ($product['old_price']): ?><span class="old-price"><?= money((float) $product['old_price']) ?></span><?php endif; ?></div>
                    <?php
                    $productUsdPrice = usd_money((float) $product['price'], $usdTryRate);
                    $usdRateLabel = current_language() === 'en' ? 'Reference USD rate (provider updates daily)' : 'Referans USD kuru (sağlayıcı günlük günceller)';
                    $usdUpdatedLabel = current_language() === 'en' ? 'Data time' : 'Veri saati';
                    $usdRefreshError = current_language() === 'en'
                        ? 'USD rate could not be refreshed; displayed conversions use the last available rate.'
                        : 'USD kuru yenilenemedi; gösterilen karşılıklar son alınan kura göredir.';
                    ?>
                    <div class="usd-price js-usd-price detail-usd-price" data-usd-try-price="<?= e(number_format((float) $product['price'], 2, '.', '')) ?>"><?= $productUsdPrice !== null ? '≈ ' . e($productUsdPrice) : '—' ?></div>
                    <p class="exchange-rate-note" data-usd-rate-note data-rate-label="<?= e($usdRateLabel) ?>" data-updated-label="<?= e($usdUpdatedLabel) ?>" data-refresh-error="<?= e($usdRefreshError) ?>"><?= e(usd_rate_note($usdTryRate)) ?></p>
                    <div class="installment-hint" data-i18n="startingFromThreeInstallments">₺<?= number_format((float) $product['price'] / 3, 2, ',', '.') ?>'den başlayan 3 taksit seçeneği</div>
                    <p class="description"><?= e(t($product['description'])) ?></p>
                    <p class="detail-cotton-note"><span data-i18n="naturalTouchLabel">Her parçada doğal dokunuş:</span> <strong><?= e(t($product['composition'])) ?></strong></p>
                    <div class="size-label" data-i18n="chooseSize">BEDENİNİ SEÇ</div>
                    <div class="sizes" role="group" aria-label="Beden seçimi">
                        <?php foreach (['S', 'M', 'L', 'XL', 'XXL'] as $index => $size): ?>
                            <button class="size <?= $index === 2 ? 'selected' : '' ?>" type="button"><?= e($size) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <ul class="detail-list">
                        <li><span data-i18n="colorLabel">Renk</span><strong><?= e(t($product['color'])) ?></strong></li>
                        <li><span data-i18n="fitLabel">Kalıp</span><strong><?= e(t($product['fit'])) ?></strong></li>
                        <li><span data-i18n="contentLabel">İçerik</span><strong><?= e(t($product['composition'])) ?></strong></li>
                        <li><span data-i18n="careLabel">Bakım</span><strong><?= e(t($product['care'])) ?></strong></li>
                    </ul>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                        <input type="hidden" name="action" value="add_to_cart">
                        <input type="hidden" name="product_id" value="<?= e($productId) ?>">
                        <button class="button" type="submit"><span data-i18n="addToCartButton">Sepete ekle</span> — <?= money((float) $product['price']) ?></button>
                    </form>
                    <a class="whatsapp-order whatsapp-product" href="<?= e(whatsapp_link($whatsappNumber, 'Merhaba, ' . t($product['name']) . ' (' . money((float) $product['price']) . ') ürününü sipariş etmek istiyorum. Beden ve stok bilgisi paylaşabilir misiniz?')) ?>" target="_blank" rel="noopener noreferrer" data-i18n="orderByWhatsapp">WhatsApp ile sipariş ver</a>
                    <a class="button button-light" href="?page=cart" data-i18n="viewCart">Sepetimi görüntüle</a>
                    <div class="installments">
                        <h3 data-i18n="installmentTitle">Kredi kartına taksit seçenekleri</h3>
                        <table>
                            <thead><tr><th data-i18n="installmentHeader">Taksit</th><th data-i18n="monthlyPayment">Aylık ödeme</th><th data-i18n="totalHeader">Toplam</th></tr></thead>
                            <tbody>
                                <?php foreach ([['1', 0], ['2', 0.03], ['3', 0.05], ['6', 0.12]] as [$installment, $rate]): ?>
                                    <?php $total = $product['price'] * (1 + $rate); ?>
                                    <tr><td><?= $installment ?> <span data-i18n="installmentOption">taksit</span><?= $rate ? ' (%' . number_format($rate * 100, 0) . ')' : ' (faizsiz)' ?></td><td><?= money($total / (int) $installment) ?></td><td><?= money($total) ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <p data-i18n="installmentInfo">Bu tablo bilgilendirme amaçlı örnek hesaplamadır; gerçek faiz ve taksit koşulları bankaya, karta ve ödeme sağlayıcısına göre değişebilir. Canlı ödeme/banka bağlantısı bulunmamaktadır.</p>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>
