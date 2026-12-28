<!DOCTYPE html>
<html lang="tr" data-theme="light" data-lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ManOld ile zamansız stili, old money esintilerini ve rafine klasikleri keşfedin.">
    <meta name="theme-color" content="#202b35">
    <title><?= $page === 'product' && $product ? e(t($product['name'])) . ' | ' : '' ?>ManOld — Zamansız stil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=20261207-7">

</head>
<body>
<div class="announcement" data-i18n="announcement">500 TL VE ÜZERİ ALIŞVERİŞLERDE ÜCRETSİZ KARGO · YENİ SEZONU KEŞFET</div>
<header class="header">
    <div class="header-main">
        <div class="brand">
            <a class="logo" href="?page=home">ManOld</a>
            <div class="tagline" data-i18n="tagline">ZAMANSIZ STİL · HERKES İÇİN</div>
        </div>
        <form class="search" action="" method="get" role="search">
            <input type="hidden" name="page" value="home">
            <input type="search" name="q" value="<?= e($search) ?>" data-i18n-placeholder="searchPlaceholder" placeholder="Ürün veya kategori ara..." aria-label="Ürün ara">
            <button type="submit" data-i18n-aria="searchButton" aria-label="Ara">⌕</button>
        </form>
        <div class="header-actions">
            <div class="header-tools">
                <button class="theme-toggle" type="button" aria-label="Tema değiştir" data-theme-toggle>
                    <span aria-hidden="true">☀️</span>
                </button>
                <div class="lang-switcher" aria-label="Dil seçimi">
                    <button type="button" class="lang-option active" data-lang-option="tr">TR</button>
                    <button type="button" class="lang-option" data-lang-option="en">EN</button>
                </div>
            </div>
            <?php if (!empty($_SESSION['user']['profile_photo'])): ?>
                <img class="header-avatar" src="<?= e((string) $_SESSION['user']['profile_photo']) ?>" alt="" aria-hidden="true">
            <?php endif; ?>
            <a class="account-link" href="?page=<?= isset($_SESSION['user']) ? 'profile' : 'login' ?>" <?= isset($_SESSION['user']) ? 'title="' . e($_SESSION['user']['email']) . '"' : 'data-i18n="myAccount"' ?>><?= isset($_SESSION['user']) ? e($_SESSION['user']['email']) : 'Hesabım' ?></a>
            <?php if (isset($_SESSION['user'])): ?>
                <?php if (is_admin_user()): ?>
                    <a class="account-link" href="?page=admin">Admin</a>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="logout">
                    <button class="icon-button" type="submit" data-i18n="logout">Çıkış</button>
                </form>
            <?php else: ?>
                <a class="account-link" href="?page=register" data-i18n="signUp">Kayıt ol</a>
            <?php endif; ?>
            <a class="cart-link" href="?page=cart"><span data-i18n="cart">Sepet</span> <span class="cart-count"><?= $cartCount ?></span></a>
        </div>
    </div>
    <form class="search mobile-search" action="" method="get" role="search">
        <input type="hidden" name="page" value="home">
        <input type="search" name="q" value="<?= e($search) ?>" data-i18n-placeholder="searchPlaceholder" placeholder="Ürün veya kategori ara..." aria-label="Ürün ara">
        <button type="submit" data-i18n-aria="searchButton" aria-label="Ara">⌕</button>
    </form>
    <nav class="nav" aria-label="Ana menü">
        <ul class="nav-list">
            <li class="nav-item"><a class="nav-link" href="?page=home" data-i18n="home">ANASAYFA</a></li>
            <li class="nav-item"><a class="nav-link" href="?page=tools" data-i18n="tools">Araçlar</a></li>
            <li class="nav-item"><a class="nav-link" href="?page=support" data-i18n="support">Destek</a></li>
            <?php foreach ($categories as $categoryName => $subcategories): ?>
                <li class="nav-item">
                    <a class="nav-link" href="?page=home&category=<?= urlencode($categoryName) ?>"><?= e(t($categoryName)) ?>⌄</a>
                    <div class="dropdown">
                        <?php foreach ($subcategories as $subcategory): ?>
                            <a href="?page=home&category=<?= urlencode($categoryName) ?>&subcategory=<?= urlencode($subcategory) ?>"><?= e(t($subcategory)) ?></a>
                        <?php endforeach; ?>
                    </div>
                </li>
            <?php endforeach; ?>
            <li class="nav-item"><a class="nav-link" href="?page=home#products" data-i18n="newSeason">YENİ SEZON</a></li>
        </ul>
    </nav>
</header>
