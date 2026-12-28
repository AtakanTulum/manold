<?php
$lang = current_language();
$isEnglish = $lang === 'en';
?>
<main class="wrap content">
    <section class="form-card success-card" style="max-width:560px;">
        <span class="eyebrow" style="display:block;text-align:center;">ManOld</span>
        <h1 style="text-align:center;"><?= $isEnglish ? 'Your order has been placed' : 'Siparişiniz alındı' ?></h1>
        <p class="form-intro" style="margin-bottom:20px;"><?= $isEnglish ? 'You can find your tracking code and order total in My orders.' : 'Takip kodunu ve sipariş tutarını Siparişlerim bölümünde görebilirsin.' ?></p>

        <?php $trackingCode = $_GET['code'] ?? ($_SESSION['last_order_code'] ?? ''); ?>
        <?php if ($trackingCode !== ''): ?>
            <div class="success-box" style="background:var(--cream);padding:18px;border:1px solid var(--line);text-align:center;margin-bottom:20px;">
                <div style="font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;"><?= $isEnglish ? 'Tracking code' : 'Takip kodu' ?></div>
                <strong style="font-size:30px;letter-spacing:.16em;display:block;"><?= e($trackingCode) ?></strong>
            </div>
        <?php endif; ?>

        <p class="form-intro" style="margin-bottom:25px;"><?= $isEnglish ? 'Your order was created successfully. Online payment is not available in this demo store.' : 'Siparişiniz başarıyla oluşturuldu. Bu demo mağazada online ödeme aktif değildir.' ?></p>

        <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
            <a class="button" href="?page=home"><?= $isEnglish ? 'Back to home' : 'Anasayfaya dön' ?></a>
            <a class="button button-light" href="?page=orders"><?= $isEnglish ? 'My orders' : 'Siparişlerim' ?></a>
            <a class="button button-light" href="?page=cart"><?= $isEnglish ? 'View cart' : 'Sepetime bak' ?></a>
        </div>
    </section>
</main>
