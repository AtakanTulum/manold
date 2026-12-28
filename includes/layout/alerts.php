<?php if (isset($_SESSION['user'])): ?><div class="wrap notice member-welcome"><span data-i18n="welcomeGreeting">Hoş geldin</span>, <?= e((string) ($_SESSION['user']['name'] ?? '')) ?>!</div><?php endif; ?>
<?php if ($notice): ?><div class="wrap notice"><?= e((string) $notice) ?></div><?php endif; ?>
<?php if ($error): ?><div class="wrap error"><?= e($error) ?></div><?php endif; ?>
