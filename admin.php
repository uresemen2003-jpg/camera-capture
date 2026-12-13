<?php
declare(strict_types=1);
session_start();

$adminPassword = getenv('ADMIN_PASSWORD') ?: '';
if ($adminPassword === '') {
    http_response_code(503);
    exit('Set the ADMIN_PASSWORD environment variable before using the admin page.');
}
if (isset($_POST['password'])) {
    if (hash_equals($adminPassword, (string)$_POST['password'])) {
        session_regenerate_id(true);
        $_SESSION['camera_admin'] = true;
    } else {
        $error = 'Неверный пароль.';
    }
}
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}
if (empty($_SESSION['camera_admin'])):
?><!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Вход администратора</title><link rel="stylesheet" href="assets/style.css"><main class="shell"><section class="panel"><h1>Администратор</h1><?php if (!empty($error)): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form method="post"><label>Пароль<input type="password" name="password" required autocomplete="current-password"></label><button class="button" type="submit">Войти</button></form></section></main></html><?php
exit;
endif;

$files = glob(__DIR__ . '/storage/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
rsort($files);
?><!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Полученные фотографии</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="shell"><section class="panel wide"><div class="admin-head"><h1>Полученные фотографии</h1><a href="?logout=1">Выйти</a></div>
<?php if (!$files): ?><p>Пока нет фотографий.</p><?php else: ?><div class="gallery">
<?php foreach ($files as $file): $base = basename($file); ?>
<figure><a href="<?= 'storage/' . rawurlencode($base) ?>" target="_blank" rel="noopener"><img src="<?= 'storage/' . rawurlencode($base) ?>" alt="Полученная фотография"></a><figcaption><?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?></figcaption></figure>
<?php endforeach; ?></div><?php endif; ?></section></main></body></html>
