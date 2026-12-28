<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['cart'] = $_SESSION['cart'] ?? [];
$_SESSION['users'] = $_SESSION['users'] ?? [];
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

function e(string $value): string

{

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

}


function resize_uploaded_photo(string $sourcePath, string $targetPath): ?string
{
    if (!extension_loaded('gd')) {
        return 'Sunucuda GD görsel işleme eklentisi etkin değil.';
    }

    $imageInfo = @getimagesize($sourcePath);
    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!is_array($imageInfo) || !in_array((string) ($imageInfo['mime'] ?? ''), $allowedImageTypes, true)) {
        return 'Yalnızca geçerli JPG, PNG veya WebP fotoğrafları yükleyebilirsiniz.';
    }

    $sourceWidth = (int) $imageInfo[0];
    $sourceHeight = (int) $imageInfo[1];
    if ($sourceWidth < 1 || $sourceHeight < 1 || $sourceWidth * $sourceHeight > 12000000) {
        return 'Fotoğrafın boyutları işlenemeyecek kadar büyük.';
    }

    $sourceImage = @imagecreatefromstring((string) file_get_contents($sourcePath));
    if ($sourceImage === false) {
        return 'Fotoğraf okunamadı. Lütfen başka bir dosya deneyin.';
    }

    $scale = min(1, 500 / $sourceWidth, 500 / $sourceHeight);
    $targetWidth = max(1, (int) round($sourceWidth * $scale));
    $targetHeight = max(1, (int) round($sourceHeight * $scale));
    $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);
    $white = imagecolorallocate($targetImage, 255, 255, 255);
    imagefill($targetImage, 0, 0, $white);

    $resampled = imagecopyresampled(
        $targetImage,
        $sourceImage,
        0,
        0,
        0,
        0,
        $targetWidth,
        $targetHeight,
        $sourceWidth,
        $sourceHeight
    );
    $saved = $resampled && imagejpeg($targetImage, $targetPath, 86);

    imagedestroy($sourceImage);
    imagedestroy($targetImage);

    return $saved ? null : 'Fotoğraf yeniden boyutlandırılamadı veya kaydedilemedi.';
}

function store_product_images(array $imageUpload): array
{
    $imageNames = $imageUpload['name'] ?? [];
    if (!is_array($imageNames)) {
        return ['images' => [], 'error' => 'Ürün fotoğrafları geçerli bir biçimde yüklenemedi.'];
    }

    $selectedIndices = array_keys(array_filter(
        $imageNames,
        static fn ($imageName): bool => is_string($imageName) && $imageName !== ''
    ));
    if ($selectedIndices === []) {
        return ['images' => [], 'error' => null];
    }
    if (count($selectedIndices) > 5) {
        return ['images' => [], 'error' => 'Bir ürüne en fazla 5 fotoğraf ekleyebilirsiniz.'];
    }

    $uploadErrors = $imageUpload['error'] ?? [];
    $temporaryPaths = $imageUpload['tmp_name'] ?? [];
    $uploadSizes = $imageUpload['size'] ?? [];
    if (!is_array($uploadErrors) || !is_array($temporaryPaths) || !is_array($uploadSizes)) {
        return ['images' => [], 'error' => 'Ürün fotoğrafları geçerli bir biçimde yüklenemedi.'];
    }

    $uploadDirectory = __DIR__ . '/../assets/uploads/products';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        return ['images' => [], 'error' => 'Ürün fotoğrafı klasörü oluşturulamadı. Sunucu izinlerini kontrol edin.'];
    }

    $uploadedImages = [];
    $createdImagePaths = [];
    $error = null;
    foreach ($selectedIndices as $index) {
        $uploadError = (int) ($uploadErrors[$index] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError !== UPLOAD_ERR_OK) {
            $error = $uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
                ? 'Her ürün fotoğrafı en fazla 5 MB olabilir.'
                : 'Ürün fotoğrafı yüklenemedi. Lütfen tekrar deneyin.';
            break;
        }

        $temporaryPath = (string) ($temporaryPaths[$index] ?? '');
        if ((int) ($uploadSizes[$index] ?? 0) > 5 * 1024 * 1024) {
            $error = 'Her ürün fotoğrafı en fazla 5 MB olabilir.';
            break;
        }
        if (!is_uploaded_file($temporaryPath)) {
            $error = 'Yüklenen ürün fotoğrafı geçerli değil.';
            break;
        }

        $photoName = bin2hex(random_bytes(16)) . '.jpg';
        $storedPath = $uploadDirectory . DIRECTORY_SEPARATOR . $photoName;
        $createdImagePaths[] = $storedPath;
        $processingError = resize_uploaded_photo($temporaryPath, $storedPath);
        if ($processingError !== null) {
            $error = $processingError;
            break;
        }

        $uploadedImages[] = 'assets/uploads/products/' . $photoName;
    }

    if ($error !== null) {
        foreach ($createdImagePaths as $createdImagePath) {
            if (is_file($createdImagePath) && !unlink($createdImagePath)) {
                error_log('Could not remove incomplete product image: ' . $createdImagePath);
            }
        }

        return ['images' => [], 'error' => $error];
    }

    return ['images' => $uploadedImages, 'error' => null];
}

function current_language(): string
{
    $lang = $_COOKIE['manold_lang'] ?? $_SESSION['lang'] ?? 'tr';
    return in_array($lang, ['en', 'tr'], true) ? $lang : 'tr';
}

function category_translation_map(): array
{
    return [
        'tr' => [
            'Üst Giyim' => 'Üst Giyim',
            'Alt Giyim' => 'Alt Giyim',
            'Gömlek' => 'Gömlek',
            'Polo Yaka' => 'Polo Yaka',
            'Triko' => 'Triko',
            'Ceket' => 'Ceket',
            'Kumaş Pantolon' => 'Kumaş Pantolon',
            'Chino' => 'Chino',
            'Jean' => 'Jean',
            'Şort' => 'Şort',
            'Gardırobun klasikleri' => 'Gardırobun klasikleri',
            'Topwear' => 'Üst Giyim',
            'Bottoms' => 'Alt Giyim',
            'Shirt' => 'Gömlek',
            'Polo' => 'Polo Yaka',
            'Knitwear' => 'Triko',
            'Jacket' => 'Ceket',
            'Fabric Trousers' => 'Kumaş Pantolon',
            'Jeans' => 'Jean',
            'Shorts' => 'Şort',
        ],
        'en' => [
            'Üst Giyim' => 'Topwear',
            'Alt Giyim' => 'Bottoms',
            'Gömlek' => 'Shirt',
            'Polo Yaka' => 'Polo',
            'Triko' => 'Knitwear',
            'Ceket' => 'Jacket',
            'Kumaş Pantolon' => 'Fabric Trousers',
            'Chino' => 'Chino',
            'Jean' => 'Jeans',
            'Şort' => 'Shorts',
            'Gardırobun klasikleri' => 'Wardrobe classics',
            'Topwear' => 'Topwear',
            'Bottoms' => 'Bottoms',
            'Shirt' => 'Shirt',
            'Polo' => 'Polo',
            'Knitwear' => 'Knitwear',
            'Jacket' => 'Jacket',
            'Fabric Trousers' => 'Fabric Trousers',
            'Jeans' => 'Jeans',
            'Shorts' => 'Shorts',
        ],
    ];
}

function t(mixed $value, ?string $fallback = null): string
{
    if (is_array($value)) {
        $lang = current_language();
        if (isset($value[$lang]) && is_string($value[$lang])) {
            return $value[$lang];
        }
        if (isset($value['tr']) && is_string($value['tr'])) {
            return $value['tr'];
        }
        $first = reset($value);
        return is_string($first) ? $first : ($fallback ?? '');
    }

    if (is_string($value)) {
        $lang = current_language();
        $categoryMap = category_translation_map();
        if (isset($categoryMap[$lang][trim($value)])) {
            return $categoryMap[$lang][trim($value)];
        }
        if (isset($categoryMap['tr'][trim($value)])) {
            return $categoryMap['tr'][trim($value)];
        }
        return $value;
    }

    return $fallback ?? '';
}

function money(float $amount): string
{
    return number_format($amount, 2, ',', '.') . ' TL';
}

function current_usd_try_rate(): ?array
{
    $now = time();
    $cached = $_SESSION['usd_try_rate'] ?? null;
    $cacheIsValid = is_array($cached)
        && isset($cached['rate'], $cached['updated_at'], $cached['fetched_at'])
        && is_numeric($cached['rate'])
        && is_finite((float) $cached['rate'])
        && (float) $cached['rate'] > 0
        && is_numeric($cached['updated_at'])
        && (int) $cached['updated_at'] <= $now + 300
        && (int) $cached['updated_at'] >= $now - 3 * 86400
        && is_numeric($cached['fetched_at'])
        && (int) $cached['fetched_at'] <= $now;

    if ($cacheIsValid && ($now - (int) $cached['fetched_at']) < 300) {
        return $cached;
    }

    $curl = curl_init('https://open.er-api.com/v6/latest/USD');
    if ($curl === false) {
        error_log('USD/TRY rate request could not be initialized.');
        return $cacheIsValid ? $cached : null;
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);

    $response = curl_exec($curl);
    $httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if (!is_string($response) || $httpStatus !== 200) {
        error_log('USD/TRY rate request failed: ' . ($curlError !== '' ? $curlError : 'HTTP ' . $httpStatus));
        return $cacheIsValid ? $cached : null;
    }

    $data = json_decode($response, true);
    $rate = is_array($data) ? ($data['rates']['TRY'] ?? null) : null;
    $updatedAt = is_array($data) ? ($data['time_last_update_unix'] ?? null) : null;
    if (
        !is_array($data)
        || ($data['result'] ?? null) !== 'success'
        || ($data['base_code'] ?? null) !== 'USD'
        || !is_numeric($rate)
        || !is_finite((float) $rate)
        || (float) $rate <= 0
        || !is_numeric($updatedAt)
        || (int) $updatedAt > $now + 300
        || (int) $updatedAt < $now - 3 * 86400
    ) {
        error_log('USD/TRY rate response was invalid or outdated.');
        return $cacheIsValid ? $cached : null;
    }

    $rateInfo = [
        'rate' => (float) $rate,
        'updated_at' => (int) $updatedAt,
        'fetched_at' => $now,
    ];
    $_SESSION['usd_try_rate'] = $rateInfo;

    return $rateInfo;
}

function usd_money(float $tryAmount, ?array $rateInfo): ?string
{
    $rate = (float) ($rateInfo['rate'] ?? 0);
    if (!is_finite($tryAmount) || $tryAmount < 0 || !is_finite($rate) || $rate <= 0) {
        return null;
    }

    return '$' . number_format($tryAmount / $rate, 2, '.', ',');
}

function usd_rate_note(?array $rateInfo): string
{
    if ($rateInfo === null) {
        return current_language() === 'en'
            ? 'USD rate is unavailable; prices are shown in TRY only.'
            : 'USD kuru şu an alınamadı; fiyatlar yalnızca TL olarak gösteriliyor.';
    }

    $rateLabel = current_language() === 'en'
        ? 'Reference USD rate (provider updates daily)'
        : 'Referans USD kuru (sağlayıcı günlük günceller)';
    $updatedLabel = current_language() === 'en' ? 'Data time' : 'Veri saati';

    return $rateLabel
        . ': 1 USD = '
        . number_format((float) $rateInfo['rate'], 4, ',', '.')
        . ' TL · '
        . $updatedLabel
        . ': '
        . gmdate('d.m.Y H:i', (int) $rateInfo['updated_at'])
        . ' UTC';
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function users_store_path(): string
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    return $dir . DIRECTORY_SEPARATOR . 'users.json';
}

function products_store_path(): string
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    return $dir . DIRECTORY_SEPARATOR . 'products.json';
}

function orders_store_path(): string
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    return $dir . DIRECTORY_SEPARATOR . 'orders.json';
}

function read_json_store(string $path): array
{
    static $cache = [];

    if (isset($cache[$path])) {
        return $cache[$path];
    }

    if (!file_exists($path)) {
        file_put_contents($path, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        $cache[$path] = [];
        return $cache[$path];
    }

    $content = @file_get_contents($path);
    if ($content === false || trim($content) === '') {
        $cache[$path] = [];
        return $cache[$path];
    }

    $decoded = json_decode($content, true);
    $cache[$path] = is_array($decoded) ? $decoded : [];
    return $cache[$path];
}

function write_json_store(string $path, array $data): void
{
    static $cache = [];

    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    $cache[$path] = $data;
}

function load_users(): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }

    $users = read_json_store(users_store_path());
    $normalized = [];
    foreach ($users as $index => $user) {
        if (!is_array($user)) {
            continue;
        }

        $email = strtolower(trim((string) ($user['email'] ?? '')));
        if ($email === '') {
            continue;
        }

        $password = (string) ($user['password'] ?? '');
        if ($email === 'admin@manold.com' && !str_starts_with($password, '$2y$')) {
            $password = password_hash('Admin123', PASSWORD_DEFAULT);
        }

        $normalized[] = [
            'id' => (string) ($user['id'] ?? 'usr_' . bin2hex(random_bytes(4))),
            'name' => (string) ($user['name'] ?? 'User'),
            'email' => $email,
            'password' => $password,
            'role' => (string) ($user['role'] ?? 'customer'),
            'profile_photo' => (string) ($user['profile_photo'] ?? ''),
            'created_at' => (string) ($user['created_at'] ?? date('c')),
        ];
    }

    if ($normalized !== $users) {
        write_json_store(users_store_path(), $normalized);
    }

    foreach ($normalized as $user) {
        if (($user['email'] ?? '') === 'admin@manold.com') {
            $cache = $normalized;
            return $cache;
        }
    }

    $normalized[] = [
        'id' => 'admin_01',
        'name' => 'Admin',
        'email' => 'admin@manold.com',
        'password' => password_hash('Admin123', PASSWORD_DEFAULT),
        'role' => 'admin',
        'created_at' => date('c'),
    ];
    write_json_store(users_store_path(), $normalized);
    $cache = $normalized;
    return $cache;
}

function save_users(array $users): void
{
    $normalized = [];
    foreach ($users as $user) {
        if (!is_array($user)) {
            continue;
        }

        $normalized[] = [
            'id' => (string) ($user['id'] ?? 'usr_' . bin2hex(random_bytes(4))),
            'name' => (string) ($user['name'] ?? 'User'),
            'email' => strtolower(trim((string) ($user['email'] ?? ''))),
            'password' => (string) ($user['password'] ?? ''),
            'role' => (string) ($user['role'] ?? 'customer'),
            'profile_photo' => (string) ($user['profile_photo'] ?? ''),
            'created_at' => (string) ($user['created_at'] ?? date('c')),
        ];
    }

    write_json_store(users_store_path(), $normalized);
}

function find_user_by_email(string $email): ?array
{
    $email = strtolower(trim($email));
    foreach (load_users() as $user) {
        if (is_array($user) && strtolower((string) ($user['email'] ?? '')) === $email) {
            return $user;
        }
    }

    return null;
}

function load_products(array $fallback = []): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }

    $path = products_store_path();
    $current = read_json_store($path);
    if (is_array($current) && $current !== []) {
        $cache = $current;
        return $cache;
    }

    if ($fallback === []) {
        $cache = [];
        return $cache;
    }

    write_json_store($path, $fallback);
    $cache = $fallback;
    return $cache;
}

function save_products(array $products): void
{
    write_json_store(products_store_path(), $products);
}

function is_admin_user(): bool
{
    $user = $_SESSION['user'] ?? [];
    return is_array($user) && (($user['role'] ?? '') === 'admin');
}

function whatsapp_link(string $phone, string $message): string
{
    return 'https://wa.me/' . rawurlencode($phone) . '?text=' . rawurlencode($message);
}
