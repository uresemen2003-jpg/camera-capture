<?php
declare(strict_types=1);
session_start();
?><!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Фото с камеры — Camera Capture</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="shell">
  <section class="panel">
    <div class="eyebrow">CAMERA CAPTURE</div>
    <h1>Сделать фотографию</h1>
    <p class="lead">Камера включится только после нажатия кнопки и разрешения в браузере. Снимок будет отправлен только после вашего подтверждения.</p>

    <div class="camera-wrap">
      <video id="video" autoplay playsinline muted></video>
      <canvas id="canvas" hidden></canvas>
      <div id="placeholder" class="placeholder">
        <span class="camera-icon">◎</span>
        <span>Камера пока выключена</span>
      </div>
    </div>

    <div class="controls">
      <button id="start" class="button secondary" type="button">Включить камеру</button>
      <button id="take" class="button" type="button" disabled>Сделать снимок</button>
    </div>

    <div id="previewBox" class="preview-box" hidden>
      <h2>Предпросмотр</h2>
      <img id="preview" alt="Предпросмотр сделанной фотографии">
      <label class="consent">
        <input id="consent" type="checkbox">
        Я согласен(на) отправить эту фотографию владельцу сайта.
      </label>
      <button id="send" class="button" type="button" disabled>Подтвердить и отправить</button>
    </div>
    <p id="status" class="status" role="status" aria-live="polite"></p>
    <p class="privacy">Фотография не отправляется автоматически. Вы можете закрыть страницу, не отправляя снимок.</p>
  </section>
</main>
<script src="assets/camera.js" defer></script>
</body>
</html>
