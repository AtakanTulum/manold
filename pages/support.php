<?php
$supportName = (string) ($_POST['support_name'] ?? ($_SESSION['user']['name'] ?? ''));
$supportSender = (string) ($_POST['support_email'] ?? ($_SESSION['user']['email'] ?? ''));
$supportMessage = (string) ($_POST['support_message'] ?? '');
?>
<main class="wrap content">
    <section class="form-card support-card">
        <span class="eyebrow" style="display:block;text-align:center" data-i18n="supportEyebrow">ManOld destek</span>
        <h1 data-i18n="supportTitle">Bize yazın</h1>
        <p class="form-intro" data-i18n="supportIntro">Üye olmanız gerekmez. Adınızı, e-posta adresinizi ve mesajınızı gönderin; size e-posta üzerinden dönüş yapalım.</p>
        <div class="support-layout">
            <aside class="store-location">
                <div class="store-location-head">
                    <span class="eyebrow" data-i18n="storeLocationEyebrow">Mağaza konumu</span>
                    <h2 data-i18n="storeLocationTitle">Mecidiyeköy Mağazamız</h2>
                </div>
                <div class="store-map">
                    <img src="assets/images/store-map-mecidiyekoy.png" alt="Mecidiyeköy mağaza haritası" data-i18n-alt="storeLocationMapAlt">
                </div>
                <address>
                    <strong data-i18n="storeLocationName">ManOld Mecidiyeköy</strong>
                    <span data-i18n="storeLocationAddress">Mecidiyeköy, Şişli / İstanbul</span>
                </address>
                <a class="store-directions" href="https://www.google.com/maps/search/?api=1&amp;query=Mecidiyek%C3%B6y%20%C5%9Ei%C5%9Fli%20%C4%B0stanbul" target="_blank" rel="noopener noreferrer" data-i18n="storeLocationDirections">Yol tarifi al</a>
            </aside>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="action" value="send_support_request">
                <div class="support-honeypot" aria-hidden="true">
                    <label for="support-website">Website</label>
                    <input id="support-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="field">
                    <label for="support-name" data-i18n="supportNameLabel">Adınız</label>
                    <input id="support-name" name="support_name" type="text" maxlength="120" autocomplete="name" required value="<?= e($supportName) ?>" data-i18n-placeholder="supportNamePlaceholder" placeholder="Adınızı yazın">
                </div>
                <div class="field">
                    <label for="support-email" data-i18n="supportEmailLabel">E-posta adresiniz</label>
                    <input id="support-email" name="support_email" type="email" maxlength="254" autocomplete="email" required value="<?= e($supportSender) ?>" data-i18n-placeholder="supportEmailPlaceholder" placeholder="ornek@eposta.com">
                </div>
                <div class="field">
                    <label for="support-message" data-i18n="supportMessageLabel">Mesajınız</label>
                    <textarea id="support-message" name="support_message" rows="6" maxlength="5000" required data-i18n-placeholder="supportMessagePlaceholder" placeholder="Size nasıl yardımcı olabiliriz?"><?= e($supportMessage) ?></textarea>
                </div>
                <button class="button" type="submit" data-i18n="supportSendButton">Gönder</button>
                <?php if (is_string($supportMailto) && $supportMailto !== '' && is_string($supportGmailCompose) && $supportGmailCompose !== ''): ?>
                    <p class="field-hint support-mailto-note"><?= current_language() === 'en'
                        ? 'Automatic email delivery is unavailable. You can open your email app or Gmail to send this message yourself.'
                        : 'Otomatik e-posta gönderimi şu an kullanılamıyor. Mesajı e-posta uygulamanızda veya Gmail’de açıp kendiniz gönderebilirsiniz.' ?></p>
                    <a class="button button-light support-mailto-link" href="<?= e($supportMailto) ?>"><?= current_language() === 'en' ? 'Open email app' : 'E-posta uygulamasında aç' ?></a>
                    <a class="button button-light support-mailto-link" href="<?= e($supportGmailCompose) ?>" target="_blank" rel="noopener noreferrer"><?= current_language() === 'en' ? 'Open Gmail' : 'Gmail’de aç' ?></a>
                <?php endif; ?>
            </form>
        </div>
    </section>
</main>
