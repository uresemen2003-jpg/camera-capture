(() => {
  const video = document.querySelector('#video');
  const canvas = document.querySelector('#canvas');
  const start = document.querySelector('#start');
  const take = document.querySelector('#take');
  const previewBox = document.querySelector('#previewBox');
  const preview = document.querySelector('#preview');
  const download = document.querySelector('#download');
  const placeholder = document.querySelector('#placeholder');
  const status = document.querySelector('#status');
  let stream = null;
  let photoUrl = null;
  const say = (text, error = false) => {
    status.textContent = text;
    status.classList.toggle('error', error);
  };
  start.addEventListener('click', async () => {
    if (!navigator.mediaDevices?.getUserMedia) {
      say('Камера недоступна. Откройте страницу по HTTPS в современном браузере.', true);
      return;
    }
    try {
      stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'},audio:false});
      video.srcObject = stream;
      video.hidden = false;
      placeholder.hidden = true;
      take.disabled = false;
      start.textContent = 'Камера включена';
      say('Камера включена. Нажмите «Сделать снимок», когда будете готовы.');
    } catch {
      say('Вы не предоставили доступ к камере или камера недоступна.', true);
    }
  });
  take.addEventListener('click', () => {
    if (!stream || !video.videoWidth) return;
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    canvas.toBlob(blob => {
      if (!blob) return say('Не удалось создать снимок.', true);
      if (photoUrl) URL.revokeObjectURL(photoUrl);
      photoUrl = URL.createObjectURL(blob);
      preview.src = photoUrl;
      previewBox.hidden = false;
      say('Снимок готов. Он не отправлялся в интернет.');
    }, 'image/jpeg', 0.9);
  });
  download.addEventListener('click', () => {
    if (!photoUrl) return;
    const link = document.createElement('a');
    link.href = photoUrl;
    link.download = 'camera-photo.jpg';
    link.click();
  });
  function stopCamera() {
    if (stream) stream.getTracks().forEach(track => track.stop());
    stream = null;
    video.srcObject = null;
    video.hidden = true;
    placeholder.hidden = false;
    take.disabled = true;
  }
  window.addEventListener('pagehide', stopCamera);
})();