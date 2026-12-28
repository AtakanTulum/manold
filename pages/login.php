<main class="wrap content">
    <section class="form-card">
<span class="eyebrow" style="display:block;text-align:center" data-i18n="welcomeMessage">ManOld dünyasına hoş geldin</span>
                <h1 data-i18n="loginTitle">Giriş yap</h1>
                <p class="form-intro" data-i18n="loginIntro">Hesabına giriş yap, favori parçalarını keşfetmeye devam et.</p>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="login">
                    <div class="field"><label for="email" data-i18n="emailLabel">E-posta adresi</label><input id="email" name="email" type="email" autocomplete="email" required></div>
                    <div class="field"><label for="password" data-i18n="passwordLabel">Şifre</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                    <button class="button" type="submit" data-i18n="loginButton">Giriş yap</button>
                </form>
                <p class="form-foot"><span data-i18n="registerPrompt">Henüz hesabın yok mu?</span> <a href="?page=register" data-i18n="signUpAction">Kayıt ol</a></p>
                <div class="demo-note" data-i18n="loginDemoNote">Demo bilgi: Hesaplar veritabanı yerine mevcut PHP oturumu boyunca saklanır. Gerçek kullanım için kalıcı kullanıcı veritabanı ve güvenli parola sıfırlama akışı eklenmelidir.</div>
    </section>
</main>
