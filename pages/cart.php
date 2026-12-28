<main class="wrap content">
        <div class="section-heading"><span class="eyebrow" data-i18n="selectedLabel">Seçtiklerin</span><h1 class="page-title" data-i18n="cartTitle">Alışveriş sepetin</h1></div>
        <?php
        $usdRateLabel = current_language() === 'en' ? 'Reference USD rate (provider updates daily)' : 'Referans USD kuru (sağlayıcı günlük günceller)';
        $usdUpdatedLabel = current_language() === 'en' ? 'Data time' : 'Veri saati';
        $usdRefreshError = current_language() === 'en'
            ? 'USD rate could not be refreshed; displayed conversions use the last available rate.'
            : 'USD kuru yenilenemedi; gösterilen karşılıklar son alınan kura göredir.';
        ?>
        <p class="exchange-rate-note" data-usd-rate-note data-rate-label="<?= e($usdRateLabel) ?>" data-updated-label="<?= e($usdUpdatedLabel) ?>" data-refresh-error="<?= e($usdRefreshError) ?>"><?= e(usd_rate_note($usdTryRate)) ?></p>
        <?php $cartProducts = array_filter($_SESSION['cart'], static fn ($quantity, $id): bool => isset($products[$id]) && (int) $quantity > 0, ARRAY_FILTER_USE_BOTH); ?>
        <?php if (!$cartProducts): ?>
            <div class="empty-state"><h2 data-i18n="cartEmptyTitle">Sepetin şu an boş.</h2><p data-i18n="cartEmptyText">Günlük stiline eşlik edecek parçalar seni bekliyor.</p><a class="button" href="?page=home" data-i18n="startShopping">Alışverişe başla</a></div>
        <?php else: ?>
            <form method="post" id="cart-form">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="action" value="update_cart">
                <table class="cart-table">
                    <thead><tr><th data-i18n="productHeader">Ürün</th><th data-i18n="unitPriceHeader">Birim fiyat</th><th data-i18n="quantityHeader">Adet</th><th data-i18n="totalHeader">Toplam</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($cartProducts as $id => $quantity): $item = $products[$id]; $itemName = t($item['name'] ?? ''); $itemColor = t($item['color'] ?? ''); $itemImage = is_array($item['images'] ?? null) ? ($item['images'][0] ?? '') : ($item['images'] ?? ''); ?>
                            <tr>
                                <td><a class="cart-product" href="?page=product&id=<?= urlencode((string) $id) ?>"><img src="<?= e($itemImage) ?>" alt=""><span><strong><?= e($itemName) ?></strong><span><?= e($itemColor) ?></span></span></a></td>
                                <td>
                                    <span class="cart-price-stack"><?= money((float) $item['price']) ?>
                                        <?php $usdUnitPrice = usd_money((float) $item['price'], $usdTryRate); ?>
                                        <span class="usd-price js-usd-price" data-usd-try-price="<?= e(number_format((float) $item['price'], 2, '.', '')) ?>"><?= $usdUnitPrice !== null ? '≈ ' . e($usdUnitPrice) : '—' ?></span>
                                    </span>
                                </td>
                                <td><input class="quantity-input" type="number" name="quantity[<?= e((string) $id) ?>]" value="<?= (int) $quantity ?>" min="0" max="99" aria-label="<?= e($itemName) ?> adedi"></td>
                                <td>
                                    <?php $lineTotal = (float) $item['price'] * (int) $quantity; $usdLineTotal = usd_money($lineTotal, $usdTryRate); ?>
                                    <span class="cart-price-stack"><?= money($lineTotal) ?><span class="usd-price js-usd-price" data-usd-try-price="<?= e(number_format($lineTotal, 2, '.', '')) ?>"><?= $usdLineTotal !== null ? '≈ ' . e($usdLineTotal) : '—' ?></span></span>
                                </td>
                                <td>
                                    <button class="text-button" type="submit" form="remove-<?= e((string) $id) ?>" data-i18n="removeItem">Kaldır</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
                <div class="cart-bottom">
                    <button class="button button-light" type="submit" form="cart-form" data-i18n="updateCart">Sepeti güncelle</button>
                    <div class="cart-summary">
                        <div class="summary-row"><span data-i18n="subtotalLabel">Ara toplam</span><span class="cart-price-stack"><?= money($cartTotal) ?><?php $usdSubtotal = usd_money($cartTotal, $usdTryRate); ?><span class="usd-price js-usd-price" data-usd-try-price="<?= e(number_format($cartTotal, 2, '.', '')) ?>"><?= $usdSubtotal !== null ? '≈ ' . e($usdSubtotal) : '—' ?></span></span></div>
                        <div class="summary-row"><span data-i18n="shippingLabel">Kargo</span><span><?= $cartTotal >= 500 ? 'Ücretsiz' : '₺59,90' ?></span></div>
                        <div class="summary-row summary-total"><span data-i18n="totalLabel">Toplam</span><span class="cart-price-stack"><?php $cartGrandTotal = $cartTotal + ($cartTotal >= 500 ? 0 : 59.90); $usdCartGrandTotal = usd_money($cartGrandTotal, $usdTryRate); ?><?= money($cartGrandTotal) ?><span class="usd-price js-usd-price" data-usd-try-price="<?= e(number_format($cartGrandTotal, 2, '.', '')) ?>"><?= $usdCartGrandTotal !== null ? '≈ ' . e($usdCartGrandTotal) : '—' ?></span></span></div>
                        <?php
                        $orderMessage = "Merhaba, ManOld üzerinden sipariş vermek istiyorum:\n";
                        foreach ($cartProducts as $id => $quantity) {
                            $orderMessage .= '- ' . t($products[$id]['name'] ?? '') . ' / ' . (int) $quantity . ' adet' . "\n";
                        }
                        $orderMessage .= 'Sepet toplamı: ' . money($cartTotal + ($cartTotal >= 500 ? 0 : 59.90));
                        ?>
                        <div class="cart-order-actions" style="display:grid;gap:12px;margin-top:18px;">
                            <form method="post">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                <input type="hidden" name="action" value="place_order">
                                <button class="button" type="submit" data-i18n="placeOrder">Sipariş ver</button>
                            </form>
                            <a class="whatsapp-order" href="<?= e(whatsapp_link($whatsappNumber, $orderMessage)) ?>" target="_blank" rel="noopener noreferrer" data-i18n="completeOrder">WhatsApp ile siparişi tamamla</a>
                        </div>
                        <p class="demo-note" data-i18n="checkoutNote">Sipariş detaylarını WhatsApp üzerinden ekibimizle netleştirip ödemeyi güvenle tamamlayabilirsin.</p>
                    </div>
                </div>
            <?php foreach ($cartProducts as $id => $_): ?>
                <form method="post" id="remove-<?= e((string) $id) ?>" hidden>
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="remove_from_cart">
                    <input type="hidden" name="product_id" value="<?= e((string) $id) ?>">
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
