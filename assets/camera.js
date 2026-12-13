(() => {
  const video = document.querySelector('#video');
  const canvas = document.querySelector('#canvas');
  const startButton = document.querySelector('#start');
  const takeButton = document.querySelector('#take');
  const sendButton = document.querySelector('#send');
  const consent = document.querySelector('#consent');
  const previewBox = document.querySelector('#previewBox');
  const preview = document.querySelector('#preview');
  const placeholder = document.querySelector('#placeholder');
  const status = document.querySelector('#status');
  let stream = null;
  let photoBlob = null;

  const say = (message, isError = false) => {
    status.textContent = message;
    status.classList.toggle('error', isError);
  };

  startButton.addEventListener('click', async () => {
    if (!navigator.mediaDevices?.getUserMedia) {
      say('Браузер не поддерживает доступ к камере. Откройте сайт по HTTPS.', true);
      return;
    }
    try {
      stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
        audio: false
      });
      video.srcObject = stream;
      placeholder.hidden = true;
      video.hidden = false;
      takeButton.disabled = false;
      startButton.textContent = 'Камера включена';
      say('Камера включена. Нажмите «Сделать снимок», когда будете готовы.');
    } catch (error) {
      say('Нет доступа к камере. Проверьте разрешение браузера и HTTPS.', true);
    }
  });

  takeButton.addEventListener('click', () => {
    if (!stream || !video.videoWidth) return;
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    canvas.toBlob(blob => {
      if (!blob) {
        say('Не удалось создать снимок. Попробуйте ещё раз.', true);
        return;
      }
      photoBlob = blob;
      preview.src = URL.createObjectURL(blob);
      previewBox.hidden = false;
      consent.checked = false;
      sendButton.disabled = true;
      say('Проверьте фотографию и подтвердите отправку, если согласны.');
    }, 'image/jpeg', 0.88);
  });

  consent.addEventListener('change', () => {
    sendButton.disabled = !consent.checked || !photoBlob;
  });

  sendButton.addEventListener('click', async () => {
    if (!photoBlob || !consent.checked) return;
    sendButton.disabled = true;
    say('Отправка фотографии…');
    const data = new FormData();
    data.append('photo', photoBlob, 'camera-photo.jpg');
    data.append('consent', 'yes');
    try {
      const response = await fetch('upload.php', { method: 'POST', body: data });
      const result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.message || 'Ошибка отправки.');
      say(result.message + (result.notification === 'email_sent'
        ? ' Уведомление отправлено на почту.'
        : ' Фото сохранено на сервере; проверьте настройки email-уведомлений.'));
      previewBox.hidden = true;
      photoBlob = null;
      stopCamera();
    } catch (error) {
      say(error.message || 'Не удалось отправить фотографию.', true);
      sendButton.disabled = !consent.checked;
    }
  });

  function stopCamera() {
    if (stream) stream.getTracks().forEach(track => track.stop());
    stream = null;
    video.srcObject = null;
    video.hidden = true;
    placeholder.hidden = false;
    takeButton.disabled = true;
    startButton.textContent = 'Включить камеру';
  }
  window.addEventListener('pagehide', stopCamera);
})();
