<main class="wrap content">
    <section class="form-card">
<span class="eyebrow" style="display:block;text-align:center" data-i18n="newStart">Yeni bir başlangıç</span>
                <h1 data-i18n="registerTitle">Aramıza katıl</h1>
                <p class="form-intro" data-i18n="registerIntro">ManOld hesabını oluştur, zamansız parçaları keşfet.</p>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="register">
                    <div class="field"><label for="name" data-i18n="fullNameLabel">Ad soyad</label><input id="name" name="name" type="text" autocomplete="name" required value="<?= e((string) ($_POST['name'] ?? '')) ?>"></div>
                    <div class="field"><label for="email" data-i18n="emailLabel">E-posta adresi</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e((string) ($_POST['email'] ?? '')) ?>"></div>
                    <div class="field"><label for="password" data-i18n="passwordRegisterLabel">Şifre (en az 8 karakter)</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required></div>
                    <button class="button" type="submit" data-i18n="createAccountButton">Hesap oluştur</button>
                </form>
                <p class="form-foot"><span data-i18n="alreadyAccount">Zaten hesabın var mı?</span> <a href="?page=login" data-i18n="loginAction">Giriş yap</a></p>
                <div class="demo-note" data-i18n="registerDemoNote">Bu demo mağazada kayıt bilgileri veritabanı yerine mevcut PHP oturumu boyunca saklanır. Şifreler oturumda güvenli özet olarak tutulur.</div>
    </section>
</main>
