<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['ok' => false, 'message' => 'Method not allowed']);
}
if (!isset($_POST['consent']) || $_POST['consent'] !== 'yes') {
    respond(400, ['ok' => false, 'message' => 'Необходимо подтвердить отправку снимка.']);
}
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    respond(400, ['ok' => false, 'message' => 'Файл не получен.']);
}

$maxBytes = 5 * 1024 * 1024;
if ($_FILES['photo']['size'] > $maxBytes) {
    respond(413, ['ok' => false, 'message' => 'Максимальный размер фотографии — 5 МБ.']);
}

$tmp = $_FILES['photo']['tmp_name'];
$info = @getimagesize($tmp);
if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
    respond(415, ['ok' => false, 'message' => 'Разрешены только JPEG, PNG и WebP.']);
}

$config = require __DIR__ . '/config.php';
$storage = __DIR__ . '/storage';
if (!is_dir($storage) && !mkdir($storage, 0750, true) && !is_dir($storage)) {
    respond(500, ['ok' => false, 'message' => 'Не удалось подготовить хранилище.']);
}

$extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime']];
$name = gmdate('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
$destination = $storage . DIRECTORY_SEPARATOR . $name;

if (!move_uploaded_file($tmp, $destination)) {
    respond(500, ['ok' => false, 'message' => 'Не удалось сохранить фотографию.']);
}
@chmod($destination, 0640);

// Optional email notification. The image remains stored even if mail is unavailable.
$mailSent = false;
if (!empty($config['notify_email']) && filter_var($config['notify_email'], FILTER_VALIDATE_EMAIL)) {
    $subject = 'Новая фотография с сайта';
    $body = "Получена фотография: {$name}\nВремя UTC: " . gmdate('c');
    $headers = "Content-Type: text/plain; charset=UTF-8\r\n";
    $mailSent = @mail($config['notify_email'], '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

respond(200, [
    'ok' => true,
    'message' => 'Фотография успешно отправлена.',
    'notification' => $mailSent ? 'email_sent' : 'email_not_configured_or_failed'
]);
