<?php
$currentUserId = (string) ($_SESSION['user']['id'] ?? '');
$currentUserEmail = strtolower(trim((string) ($_SESSION['user']['email'] ?? '')));
$storedOrders = read_json_store(orders_store_path());
$orders = array_values(array_filter(
    $storedOrders,
    static function ($order) use ($currentUserId, $currentUserEmail): bool {
        if (!is_array($order)) {
            return false;
        }

        $orderUserId = trim((string) ($order['customer_id'] ?? ''));
        if ($orderUserId !== '') {
            return $currentUserId !== '' && $orderUserId === $currentUserId;
        }

        return $currentUserEmail !== ''
            && strtolower(trim((string) ($order['customer_email'] ?? ''))) === $currentUserEmail;
    }
));
usort($orders, static function (array $left, array $right): int {
    $leftTime = strtotime((string) ($left['created_at'] ?? '')) ?: 0;
    $rightTime = strtotime((string) ($right['created_at'] ?? '')) ?: 0;
    return $rightTime <=> $leftTime;
});

$isEnglish = current_language() === 'en';
?>
<main class="wrap content">
    <div class="section-heading">
        <span class="eyebrow"><?= $isEnglish ? 'Your account' : 'Hesabın' ?></span>
        <h1 class="page-title"><?= $isEnglish ? 'My orders' : 'Siparişlerim' ?></h1>
    </div>
    <p class="orders-note"><?= $isEnglish
        ? 'This demo store does not accept online payments. The amount shown is the recorded order total; payment is arranged with the store.'
        : 'Bu demo mağazada online ödeme alınmıyor. Gösterilen tutar sipariş toplamıdır; ödeme mağazayla ayrıca netleştirilir.' ?></p>

    <?php if ($orders === []): ?>
        <div class="empty-state">
            <h2><?= $isEnglish ? 'You have no orders yet.' : 'Henüz siparişin yok.' ?></h2>
            <p><?= $isEnglish ? 'Your orders and tracking codes will appear here.' : 'Siparişlerin ve takip kodların burada görünecek.' ?></p>
            <a class="button" href="?page=home"><?= $isEnglish ? 'Browse products' : 'Ürünleri keşfet' ?></a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
                <?php
                $items = is_array($order['items'] ?? null) ? $order['items'] : [];
                $itemSubtotal = 0.0;
                foreach ($items as $item) {
                    if (is_array($item)) {
                        $itemSubtotal += (float) ($item['price'] ?? 0) * max(0, (int) ($item['quantity'] ?? 0));
                    }
                }
                $orderTotal = $items !== []
                    ? round($itemSubtotal + ($itemSubtotal >= 500 ? 0 : 59.90), 2)
                    : (float) ($order['total'] ?? 0);
                $trackingCode = trim((string) ($order['tracking_code'] ?? ''));
                $createdAt = strtotime((string) ($order['created_at'] ?? ''));
                ?>
                <article class="order-card">
                    <div class="order-card-heading">
                        <div>
                            <span class="eyebrow"><?= $isEnglish ? 'Order' : 'Sipariş' ?></span>
                            <strong><?= e((string) ($order['order_id'] ?? '—')) ?></strong>
                        </div>
                        <?php if ($createdAt !== false): ?>
                            <time datetime="<?= e((string) ($order['created_at'] ?? '')) ?>"><?= e(date('d.m.Y H:i', $createdAt)) ?></time>
                        <?php endif; ?>
                    </div>
                    <div class="order-card-details">
                        <div>
                            <span><?= $isEnglish ? 'Tracking code' : 'Takip kodu' ?></span>
                            <strong><?= e($trackingCode !== '' ? $trackingCode : ($isEnglish ? 'Unavailable' : 'Bulunamadı')) ?></strong>
                        </div>
                        <div>
                            <span><?= $isEnglish ? 'Order total (including shipping)' : 'Sipariş toplamı (kargo dahil)' ?></span>
                            <strong><?= e(money($orderTotal)) ?></strong>
                        </div>
                    </div>
                    <?php if ($items !== []): ?>
                        <ul class="order-items">
                            <?php foreach ($items as $item): ?>
                                <?php if (is_array($item)): ?>
                                    <li>
                                        <span><?= e((string) ($item['name'] ?? '')) ?> × <?= max(0, (int) ($item['quantity'] ?? 0)) ?></span>
                                        <span><?= e(money((float) ($item['price'] ?? 0) * max(0, (int) ($item['quantity'] ?? 0)))) ?></span>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
