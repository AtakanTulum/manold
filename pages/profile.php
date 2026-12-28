<?php
if (!isset($_SESSION['user'])) {
    redirect('?page=login');
}

$profilePhoto = (string) ($_SESSION['user']['profile_photo'] ?? '');
?>
<main class="wrap content">
    <section class="form-card profile-card">
        <span class="eyebrow" style="display:block;text-align:center" data-i18n="profileEyebrow">Hesap ayarları</span>
        <h1 data-i18n="profileTitle">Profilim</h1>
        <p class="form-intro" data-i18n="profileIntro">Profil fotoğrafını buradan güncelleyebilirsin.</p>
        <?php if ($profilePhoto !== ''): ?>
            <img class="profile-photo-preview" src="<?= e($profilePhoto) ?>" alt="Profil fotoğrafı" data-i18n-alt="profilePhotoAlt">
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="update_profile">
            <div class="field">
                <label for="profile-photo" data-i18n="profilePhotoLabel">Profil fotoğrafı</label>
                <input id="profile-photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required data-profile-photo>
                <small class="field-hint" data-i18n="profilePhotoHint">JPG, PNG veya WebP. 5 MB'a kadar; fotoğrafı kare içinde sürükleyip yakınlaştırarak kırpabilirsin.</small>
                <small class="field-hint profile-photo-error" data-profile-photo-error hidden></small>
            </div>
            <div class="profile-cropper" data-profile-cropper hidden>
                <div class="profile-crop-viewport" data-profile-crop-viewport role="group" tabindex="0" data-i18n-aria="profileCropInstructions" aria-label="Fotoğrafı kare içinde sürükleyerek konumlandır.">
                    <img class="profile-crop-image" data-profile-crop-image alt="">
                </div>
                <p class="field-hint" data-i18n="profileCropInstructions">Fotoğrafı kare içinde sürükleyerek konumlandır.</p>
                <div class="profile-crop-controls">
                    <label class="field-label" for="profile-crop-zoom" data-i18n="profileCropZoom">Yakınlaştırma</label>
                    <input id="profile-crop-zoom" type="range" min="1" max="3" step="0.01" value="1" data-profile-crop-zoom>
                    <output for="profile-crop-zoom" data-profile-crop-zoom-value>100%</output>
                    <button class="button button-light profile-crop-reset" type="button" data-profile-crop-reset data-i18n="profileCropReset">Ortala</button>
                    <button class="button button-light profile-crop-flip" type="button" data-profile-crop-flip aria-pressed="false" data-i18n="profileCropFlip">Yatay çevir</button>
                </div>
            </div>
            <button class="button" type="submit" data-i18n="saveProfilePhoto">Fotoğrafı kaydet</button>
        </form>
        <a class="button button-light" href="?page=orders" data-i18n="myOrders">Siparişlerim</a>
    </section>
</main>
