<?php
$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'product', 'login', 'register', 'cart', 'success', 'admin', 'profile', 'orders', 'tools', 'support'];
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

$notice = $_SESSION['notice'] ?? null;
unset($_SESSION['notice']);
$error = null;
$supportMailto = null;
$supportGmailCompose = null;
$cartTotal = 0.0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    if (isset($products[$id])) {
        $cartTotal += $products[$id]['price'] * (int) $quantity;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        $error = 'Oturum doğrulanamadı. Sayfayı yenileyip tekrar deneyin.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_to_cart') {
            $id = (string) ($_POST['product_id'] ?? '');
            if (isset($products[$id])) {
                $_SESSION['cart'][$id] = min(99, (int) ($_SESSION['cart'][$id] ?? 0) + 1);
                $_SESSION['notice'] = 'Ürün sepetine eklendi.';
                redirect('?page=cart');
            }
            $error = 'Ürün bulunamadı.';
        } elseif ($action === 'remove_from_cart') {
            $id = (string) ($_POST['product_id'] ?? '');
            unset($_SESSION['cart'][$id]);
            $_SESSION['notice'] = 'Ürün sepetinden kaldırıldı.';
            redirect('?page=cart');
        } elseif ($action === 'register') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $users = load_users();

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                $error = 'Lütfen adınızı, geçerli bir e-posta adresini ve en az 8 karakterli güvenli bir şifreyi girin.';
                $page = 'register';
            } elseif (find_user_by_email($email) !== null) {
                $error = 'Bu e-posta adresiyle daha önce kayıt oluşturulmuş. Lütfen farklı bir hesap deneyin.';
                $page = 'register';
            } else {
                $users[] = [
                    'id' => 'usr_' . bin2hex(random_bytes(4)),
                    'name' => $name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'customer',
                    'profile_photo' => '',
                    'created_at' => date('c'),
                ];
                save_users($users);
                $_SESSION['user'] = ['id' => $users[count($users) - 1]['id'], 'name' => $name, 'email' => $email, 'role' => 'customer', 'profile_photo' => ''];
                redirect('?page=home');
            }
        } elseif ($action === 'login') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $user = find_user_by_email($email);

            if ($user && password_verify($password, (string) ($user['password'] ?? ''))) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (string) ($user['id'] ?? 'usr_' . bin2hex(random_bytes(4))),
                    'name' => (string) ($user['name'] ?? 'User'),
                    'email' => strtolower((string) ($user['email'] ?? $email)),
                    'role' => (string) ($user['role'] ?? 'customer'),
                    'profile_photo' => (string) ($user['profile_photo'] ?? ''),
                ];
                redirect('?page=home');
            }
            $error = 'E-posta adresi veya şifre hatalı. Lütfen bilgilerinizi kontrol edip tekrar deneyin.';
            $page = 'login';
        } elseif ($action === 'logout') {
            unset($_SESSION['user']);
            $_SESSION['notice'] = 'Güvenli çıkış yaptınız.';
            redirect('?page=home');
        } elseif ($action === 'send_support_request') {
            $isEnglish = current_language() === 'en';
            $name = preg_replace('/[\r\n\x00-\x1F\x7F]+/u', ' ', trim((string) ($_POST['support_name'] ?? ''))) ?? '';
            $email = trim((string) ($_POST['support_email'] ?? ''));
            $message = trim(str_replace(["\r\n", "\r"], "\n", (string) ($_POST['support_message'] ?? '')));
            $message = strip_tags($message);
            $message = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $message) ?? '';
            $honeypot = trim((string) ($_POST['website'] ?? ''));
            $nameLength = preg_match_all('/./us', $name);
            $messageLength = preg_match_all('/./us', $message);
            $supportInputIsValid = $nameLength !== false
                && $nameLength >= 1
                && $nameLength <= 120
                && filter_var($email, FILTER_VALIDATE_EMAIL)
                && strlen($email) <= 254
                && $messageLength !== false
                && $messageLength >= 10
                && $messageLength <= 5000;

            if ($honeypot === '' && $supportInputIsValid) {
                $mailSubject = $isEnglish ? 'ManOld support request' : 'ManOld destek mesajı';
                $mailBody = $isEnglish
                    ? "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}"
                    : "Ad: {$name}\nE-posta: {$email}\n\nMesaj:\n{$message}";
                $supportMailto = 'mailto:' . $supportEmail
                    . '?subject=' . rawurlencode($mailSubject)
                    . '&body=' . rawurlencode($mailBody);
                $supportGmailCompose = 'https://mail.google.com/mail/?view=cm&fs=1'
                    . '&to=' . rawurlencode($supportEmail)
                    . '&su=' . rawurlencode($mailSubject)
                    . '&body=' . rawurlencode($mailBody);
            }

            if (!rate_limit('support_form', 5, 3600)) {
                $error = $supportInputIsValid && $honeypot === ''
                    ? ($isEnglish
                        ? 'Automated email attempts are paused. Your message is ready below; open it in Gmail or your email app, then press Send.'
                        : 'Otomatik e-posta denemeleri beklemeye alındı. Mesajınız aşağıda hazır; Gmail’de veya e-posta uygulamanızda açıp Gönder’e basın.')
                    : ($isEnglish ? 'Please wait before sending another message.' : 'Yeni bir mesaj göndermeden önce lütfen bekleyin.');
                $page = 'support';
            } elseif ($honeypot !== '') {
                $error = $isEnglish ? 'The request could not be verified.' : 'İstek doğrulanamadı.';
                $page = 'support';
            } elseif (!$supportInputIsValid) {
                $error = $isEnglish
                    ? 'Enter a valid name and email address, and a message between 10 and 5,000 characters.'
                    : 'Geçerli bir ad ve e-posta adresi ile 10–5.000 karakter arası bir mesaj girin.';
                $page = 'support';
            } elseif ($supportSmtpUsername === '' || $supportSmtpPassword === '') {
                $error = $isEnglish
                    ? 'Gmail SMTP is not configured. Set MANOLD_SMTP_PASSWORD on the server; the username defaults to the support email.'
                    : 'Gmail SMTP ayarı yapılmamış. Sunucuda MANOLD_SMTP_PASSWORD değişkenini tanımlayın; kullanıcı adı destek e-postasıdır.';
                $page = 'support';
            } elseif (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
                $error = $isEnglish
                    ? 'The email library is not installed. Run composer install on the server.'
                    : 'E-posta kitaplığı kurulu değil. Sunucuda composer install komutunu çalıştırın.';
                $page = 'support';
            } else {
                try {
                    $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);
                    $mailer->isSMTP();
                    $mailer->Host = 'smtp.gmail.com';
                    $mailer->SMTPAuth = true;
                    $mailer->Username = $supportSmtpUsername;
                    $mailer->Password = $supportSmtpPassword;
                    $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                    $mailer->Port = 587;
                    $mailer->Timeout = 15;
                    $mailer->CharSet = 'UTF-8';
                    $mailer->setFrom($supportSmtpUsername, 'ManOld Support');
                    $mailer->addAddress($supportEmail);
                    $mailer->addReplyTo($email, $name);
                    $mailer->Subject = 'ManOld support request';
                    $mailer->Body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
                    $mailer->send();
                    $_SESSION['notice'] = $isEnglish
                        ? 'Your support message has been sent.'
                        : 'Destek mesajınız gönderildi.';
                    redirect('?page=support');
                } catch (\PHPMailer\PHPMailer\Exception $exception) {
                    $smtpError = $exception->getMessage();
                    error_log('Support email delivery failed: ' . $smtpError);
                    $connectionFailed = stripos($smtpError, 'Could not connect to SMTP host') !== false
                        || stripos($smtpError, 'Failed to connect to server') !== false;
                    $error = $connectionFailed
                        ? ($isEnglish
                            ? 'The server cannot reach Gmail SMTP on port 587. Allow outbound connections to smtp.gmail.com:587, then try again.'
                            : 'Sunucu Gmail SMTP’ye 587 portundan bağlanamıyor. Güvenlik duvarında smtp.gmail.com:587 için giden bağlantıya izin verip tekrar deneyin.')
                        : ($isEnglish
                            ? 'The email could not be sent. Check the Gmail SMTP settings and try again.'
                            : 'E-posta gönderilemedi. Gmail SMTP ayarlarını kontrol edip tekrar deneyin.');
                    $page = 'support';
                }
            }
        } elseif ($action === 'update_profile') {
            if (!isset($_SESSION['user'])) {
                $error = 'Profil fotoğrafı yüklemek için giriş yapmalısınız.';
                $page = 'login';
            } else {
                $file = $_FILES['profile_photo'] ?? null;
                if (!is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    $error = 'Lütfen bir profil fotoğrafı seçin.';
                    $page = 'profile';
                } elseif ((int) ($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                    $error = (int) $file['error'] === UPLOAD_ERR_INI_SIZE || (int) $file['error'] === UPLOAD_ERR_FORM_SIZE
                        ? 'Sunucunun dosya yükleme sınırı aşıldı. PHP upload_max_filesize ayarının en az 5M olduğundan emin olun.'
                        : 'Fotoğraf yüklenemedi. Lütfen dosyayı tekrar seçin.';
                    $page = 'profile';
                } elseif ((int) ($file['size'] ?? 0) > 5 * 1024 * 1024) {
                    $error = 'Profil fotoğrafı 5 MB sınırını aşamaz.';
                    $page = 'profile';
                } elseif (!is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
                    $error = 'Yüklenen dosya geçerli değil.';
                    $page = 'profile';
                } else {
                    $uploadDirectory = __DIR__ . '/../assets/uploads/profile-photos';
                    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                        $error = 'Fotoğraf klasörü oluşturulamadı. Sunucu izinlerini kontrol edin.';
                        $page = 'profile';
                    } else {
                        $photoName = bin2hex(random_bytes(16)) . '.jpg';
                        $photoPath = 'assets/uploads/profile-photos/' . $photoName;
                        $processingError = resize_uploaded_photo(
                            (string) $file['tmp_name'],
                            $uploadDirectory . DIRECTORY_SEPARATOR . $photoName
                        );

                        if ($processingError !== null) {
                            $error = $processingError;
                            $page = 'profile';
                        } else {
                            $users = load_users();
                            $userId = (string) ($_SESSION['user']['id'] ?? '');
                            foreach ($users as &$user) {
                                if ((string) ($user['id'] ?? '') === $userId) {
                                    $user['profile_photo'] = $photoPath;
                                    break;
                                }
                            }
                            unset($user);
                            save_users($users);
                            $_SESSION['user']['profile_photo'] = $photoPath;
                            $_SESSION['notice'] = 'Profil fotoğrafınız güncellendi.';
                            redirect('?page=profile');
                        }
                    }
                }
            }
        } elseif ($action === 'admin_delete_user') {
            if (!is_admin_user()) {
                $error = 'Bu işlemi yapmak için yönetici olmanız gerekir.';
                $page = 'home';
            } else {
                $userId = trim((string) ($_POST['user_id'] ?? ''));
                $users = load_users();
                $users = array_values(array_filter($users, static fn (array $user): bool => (string) ($user['id'] ?? '') !== $userId));
                save_users($users);
                $_SESSION['notice'] = 'Kullanıcı silindi.';
                redirect('?page=admin');
            }
        } elseif ($action === 'admin_update_user') {
            if (!is_admin_user()) {
                $error = 'Bu işlemi yapmak için yönetici olmanız gerekir.';
                $page = 'home';
            } else {
                $userId = trim((string) ($_POST['user_id'] ?? ''));
                $name = trim((string) ($_POST['name'] ?? ''));
                $email = strtolower(trim((string) ($_POST['email'] ?? '')));
                $role = in_array((string) ($_POST['role'] ?? 'customer'), ['admin', 'customer'], true) ? (string) $_POST['role'] : 'customer';
                $users = load_users();
                foreach ($users as &$user) {
                    if ((string) ($user['id'] ?? '') === $userId) {
                        $user['name'] = $name !== '' ? $name : ($user['name'] ?? 'User');
                        $user['email'] = $email !== '' ? $email : ($user['email'] ?? '');
                        $user['role'] = $role;
                        break;
                    }
                }
                unset($user);
                save_users($users);
                $_SESSION['notice'] = 'Kullanıcı bilgileri güncellendi.';
                redirect('?page=admin');
            }
        } elseif ($action === 'admin_add_product') {
            if (!is_admin_user()) {
                $error = 'Bu işlemi yapmak için yönetici olmanız gerekir.';
                $page = 'home';
            } else {
                $productId = strtolower(trim((string) ($_POST['product_id'] ?? '')));
                $nameTr = trim((string) ($_POST['name_tr'] ?? ''));
                $nameEn = trim((string) ($_POST['name_en'] ?? ''));
                $categoryTr = trim((string) ($_POST['category_tr'] ?? ''));
                $categoryEn = trim((string) ($_POST['category_en'] ?? ''));
                $subcategoryTr = trim((string) ($_POST['subcategory_tr'] ?? ''));
                $subcategoryEn = trim((string) ($_POST['subcategory_en'] ?? ''));
                $priceInput = trim((string) ($_POST['price'] ?? ''));
                $price = is_numeric($priceInput) ? (float) $priceInput : 0;
                $products = load_products($products);

                if ($productId === '' || $nameTr === '' || $nameEn === '' || $categoryTr === '' || $categoryEn === '' || $subcategoryTr === '' || $subcategoryEn === '' || $price <= 0) {
                    $error = 'Ürün için tüm zorunlu alanları doldurun.';
                    $page = 'admin';
                } else {
                    $imageResult = store_product_images($_FILES['product_images'] ?? []);
                    if ($imageResult['error'] !== null) {
                        $error = $imageResult['error'];
                        $page = 'admin';
                    } elseif ($imageResult['images'] === []) {
                        $error = 'Ürün için 1 ile 5 arasında fotoğraf seçin.';
                        $page = 'admin';
                    } else {
                        $products[$productId] = [
                            'name' => ['tr' => $nameTr, 'en' => $nameEn],
                            'category' => ['tr' => $categoryTr, 'en' => $categoryEn],
                            'subcategory' => ['tr' => $subcategoryTr, 'en' => $subcategoryEn],
                            'price' => $price,
                            'old_price' => null,
                            'color' => ['tr' => 'Standart', 'en' => 'Standard'],
                            'badge' => ['tr' => 'Yeni', 'en' => 'New'],
                            'description' => ['tr' => 'Yönetici tarafından eklenen ürün.', 'en' => 'Product added by an administrator.'],
                            'composition' => ['tr' => '%100 pamuk', 'en' => '100% cotton'],
                            'fit' => ['tr' => 'Standart kesim', 'en' => 'Standard fit'],
                            'care' => ['tr' => 'Bakım bilgisi eklenmedi.', 'en' => 'Care details not provided.'],
                            'images' => $imageResult['images'],
                        ];
                        save_products($products);
                        $_SESSION['notice'] = 'Ürün eklendi.';
                        redirect('?page=admin');
                    }
                }
            }
        } elseif ($action === 'admin_update_product') {
            if (!is_admin_user()) {
                $error = 'Bu işlemi yapmak için yönetici olmanız gerekir.';
                $page = 'home';
            } else {
                $productId = trim((string) ($_POST['product_id'] ?? ''));
                $products = load_products($products);

                if (!isset($products[$productId])) {
                    $error = 'Düzenlenecek ürün bulunamadı.';
                    $page = 'admin';
                } else {
                    $nameTr = trim((string) ($_POST['name_tr'] ?? ''));
                    $nameEn = trim((string) ($_POST['name_en'] ?? ''));
                    $categoryTr = trim((string) ($_POST['category_tr'] ?? ''));
                    $categoryEn = trim((string) ($_POST['category_en'] ?? ''));
                    $subcategoryTr = trim((string) ($_POST['subcategory_tr'] ?? ''));
                    $subcategoryEn = trim((string) ($_POST['subcategory_en'] ?? ''));
                    $descriptionTr = trim((string) ($_POST['description_tr'] ?? ''));
                    $descriptionEn = trim((string) ($_POST['description_en'] ?? ''));
                    $priceInput = trim((string) ($_POST['price'] ?? ''));
                    $price = is_numeric($priceInput) ? (float) $priceInput : 0;

                    if (
                        $nameTr === '' || $nameEn === '' ||
                        $categoryTr === '' || $categoryEn === '' ||
                        $subcategoryTr === '' || $subcategoryEn === '' ||
                        $descriptionTr === '' || $descriptionEn === '' ||
                        $price <= 0
                    ) {
                        $error = 'Ürün için tüm zorunlu alanları doldurun ve geçerli bir fiyat girin.';
                        $page = 'admin';
                    } else {
                        $imageResult = store_product_images($_FILES['product_images'] ?? []);
                        if ($imageResult['error'] !== null) {
                            $error = $imageResult['error'];
                            $page = 'admin';
                        } else {
                            $products[$productId]['name'] = ['tr' => $nameTr, 'en' => $nameEn];
                            $products[$productId]['category'] = ['tr' => $categoryTr, 'en' => $categoryEn];
                            $products[$productId]['subcategory'] = ['tr' => $subcategoryTr, 'en' => $subcategoryEn];
                            $products[$productId]['description'] = ['tr' => $descriptionTr, 'en' => $descriptionEn];
                            $products[$productId]['price'] = $price;
                            if ($imageResult['images'] !== []) {
                                $products[$productId]['images'] = $imageResult['images'];
                            }

                            save_products($products);
                            $_SESSION['notice'] = 'Ürün bilgileri güncellendi.';
                            redirect('?page=admin');
                        }
                    }
                }
            }
        } elseif ($action === 'admin_delete_product') {
            if (!is_admin_user()) {
                $error = 'Bu işlemi yapmak için yönetici olmanız gerekir.';
                $page = 'home';
            } else {
                $productId = trim((string) ($_POST['product_id'] ?? ''));
                $products = load_products($products);
                unset($products[$productId]);
                save_products($products);
                $_SESSION['notice'] = 'Ürün kaldırıldı.';
                redirect('?page=admin');
            }
        } elseif ($action === 'update_cart') {
            foreach (($_POST['quantity'] ?? []) as $id => $quantity) {
                if (isset($products[$id])) {
                    $quantity = max(0, min(99, (int) $quantity));
                    if ($quantity === 0) {
                        unset($_SESSION['cart'][$id]);
                    } else {
                        $_SESSION['cart'][$id] = $quantity;
                    }
                }
            }
            $_SESSION['notice'] = 'Sepetin güncellendi.';
            redirect('?page=cart');
        } elseif ($action === 'place_order') {
            if (!isset($_SESSION['user'])) {
                $error = 'Sipariş vermeden önce giriş yapmalısın.';
                $page = 'login';
            } elseif (empty($_SESSION['cart'])) {
                $error = 'Sepetiniz boş olduğundan sipariş verilemez.';
                $page = 'cart';
            } else {
                $orders = read_json_store(orders_store_path());
                $trackCode = strtoupper(bin2hex(random_bytes(4)));
                $items = [];
                foreach ($_SESSION['cart'] as $productId => $quantity) {
                    if (isset($products[$productId])) {
                        $items[] = [
                            'product_id' => $productId,
                            'name' => t($products[$productId]['name']),
                            'quantity' => (int) $quantity,
                            'price' => (float) $products[$productId]['price'],
                        ];
                    }
                }

                $orders[] = [
                    'order_id' => 'MO-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2))),
                    'customer_id' => (string) ($_SESSION['user']['id'] ?? ''),
                    'customer_email' => $_SESSION['user']['email'],
                    'customer_name' => $_SESSION['user']['name'],
                    'items' => $items,
                    'total' => round($cartTotal + ($cartTotal >= 500 ? 0 : 59.90), 2),
                    'tracking_code' => $trackCode,
                    'created_at' => date('c'),
                ];
                write_json_store(orders_store_path(), $orders);
                $_SESSION['last_order_code'] = $trackCode;
                $_SESSION['last_order_total'] = round($cartTotal + ($cartTotal >= 500 ? 0 : 59.90), 2);
                $_SESSION['cart'] = [];
                redirect('?page=success&code=' . urlencode($trackCode));
            }
        }
    }
}

if (in_array($page, ['profile', 'orders'], true) && !isset($_SESSION['user'])) {
    redirect('?page=login');
}

$productId = (string) ($_GET['id'] ?? '');
$product = $products[$productId] ?? null;
$search = trim((string) ($_GET['q'] ?? ''));
$categoryFilter = (string) ($_GET['category'] ?? '');
$cartCount = array_sum(array_map('intval', $_SESSION['cart']));
?>
