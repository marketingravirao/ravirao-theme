(() => {
  'use strict';

  let videoDialog;

  const createVideoDialog = () => {
    const dialog = document.createElement('dialog');
    dialog.className = 'rrj-video-dialog';
    dialog.setAttribute('aria-label', 'Media viewer');

    const panel = document.createElement('div');
    panel.className = 'rrj-video-dialog__panel';

    const player = document.createElement('div');
    player.className = 'rrj-video-dialog__player';

    const close = document.createElement('button');
    close.className = 'rrj-video-dialog__close';
    close.type = 'button';
    close.setAttribute('aria-label', 'Close media');
    close.textContent = '×';
    close.addEventListener('click', () => dialog.close());

    panel.append(player, close);
    dialog.append(panel);
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) {
        dialog.close();
      }
    });
    dialog.addEventListener('close', () => {
      player.replaceChildren();
      dialog.classList.remove('rrj-video-dialog--image');
    });
    document.body.append(dialog);

    return { dialog, player };
  };

  document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
      return;
    }

    const button = event.target.closest('[data-rrj-video-embed], [data-rrj-video-file], [data-rrj-image-popup]');
    if (!button) {
      return;
    }

    const embedUrl = button.dataset.rrjVideoEmbed;
    const fileUrl = button.dataset.rrjVideoFile;
    const imageUrl = button.dataset.rrjImagePopup;
    if (!embedUrl && !fileUrl && !imageUrl) {
      return;
    }

    event.preventDefault();
    if (!videoDialog) {
      videoDialog = createVideoDialog();
    }

    const title = button.dataset.rrjVideoTitle || button.dataset.rrjImageAlt || 'Video';
    videoDialog.dialog.setAttribute('aria-label', `${imageUrl ? 'Image viewer' : 'Video player'}: ${title}`);

    if (imageUrl) {
      videoDialog.dialog.classList.add('rrj-video-dialog--image');
      const image = document.createElement('img');
      image.src = imageUrl;
      image.alt = button.dataset.rrjImageAlt || title;
      image.decoding = 'async';
      videoDialog.player.replaceChildren(image);
    } else if (embedUrl) {
      videoDialog.dialog.classList.remove('rrj-video-dialog--image');
      const iframe = document.createElement('iframe');
      const url = new URL(embedUrl, window.location.href);
      url.searchParams.set('autoplay', '1');
      iframe.src = url.href;
      iframe.title = title;
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      iframe.allowFullscreen = true;
      iframe.referrerPolicy = 'strict-origin-when-cross-origin';
      videoDialog.player.replaceChildren(iframe);
    } else {
      videoDialog.dialog.classList.remove('rrj-video-dialog--image');
      const video = document.createElement('video');
      video.src = fileUrl;
      video.controls = true;
      video.autoplay = true;
      video.playsInline = true;
      video.preload = 'metadata';
      video.setAttribute('aria-label', title);
      if (button.dataset.rrjVideoPoster) {
        video.poster = button.dataset.rrjVideoPoster;
      }
      videoDialog.player.replaceChildren(video);
    }

    videoDialog.dialog.showModal();
  });
})();
