(() => {
  'use strict';

  let videoDialog;
  let group = [];
  let groupIndex = 0;
  let captionsHidden = false;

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

    const arrow = (name, label, path, step) => {
      const control = document.createElement('button');
      control.type = 'button';
      control.className = 'rrj-video-dialog__arrow rrj-video-dialog__arrow--' + name;
      control.setAttribute('aria-label', label);
      control.innerHTML = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="' + path + '"></path></svg>';
      control.addEventListener('click', () => showGroupImage(groupIndex + step));
      return control;
    };
    const prev = arrow('prev', 'Previous photo', 'M15 4 7 12l8 8', -1);
    const next = arrow('next', 'Next photo', 'm9 4 8 8-8 8', 1);
    const bar = document.createElement('div');
    bar.className = 'rrj-video-dialog__bar';
    const count = document.createElement('span');
    count.className = 'rrj-video-dialog__count';
    const caption = document.createElement('span');
    caption.className = 'rrj-video-dialog__caption';
    caption.setAttribute('aria-live', 'polite');
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'rrj-video-dialog__toggle';
    toggle.addEventListener('click', () => {
      captionsHidden = !captionsHidden;
      showGroupImage(groupIndex);
    });
    bar.append(count, caption, toggle);

    panel.append(player, prev, next, bar, close);
    dialog.addEventListener('keydown', (event) => {
      if (!dialog.classList.contains('rrj-video-dialog--gallery')) {
        return;
      }
      if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
        event.preventDefault();
        showGroupImage(groupIndex + (event.key === 'ArrowLeft' ? -1 : 1));
      }
    });
    dialog.append(panel);
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) {
        dialog.close();
      }
    });
    dialog.addEventListener('close', () => {
      player.replaceChildren();
      dialog.classList.remove('rrj-video-dialog--image', 'rrj-video-dialog--gallery');
    });
    document.body.append(dialog);

    return { dialog, player, prev, next, count, caption, toggle };
  };

  const showGroupImage = (position) => {
    if (!group.length) {
      return;
    }
    groupIndex = (position + group.length) % group.length;
    const item = group[groupIndex];
    const image = document.createElement('img');
    image.src = item.dataset.rrjImagePopup;
    image.alt = item.dataset.rrjImageAlt || '';
    image.decoding = 'async';
    videoDialog.player.replaceChildren(image);
    const text = item.dataset.rrjImageCaption || '';
    videoDialog.count.textContent = (groupIndex + 1) + ' / ' + group.length;
    videoDialog.caption.textContent = captionsHidden ? '' : text;
    videoDialog.toggle.textContent = captionsHidden ? 'Show caption' : 'Hide caption';
    videoDialog.toggle.hidden = !text;
    videoDialog.prev.hidden = videoDialog.next.hidden = group.length < 2;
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

    const groupName = button.dataset.rrjImageGroup;
    if (imageUrl && groupName) {
      group = Array.from(document.querySelectorAll('[data-rrj-image-group]')).filter((item) => item.dataset.rrjImageGroup === groupName);
      videoDialog.dialog.classList.add('rrj-video-dialog--image', 'rrj-video-dialog--gallery');
      videoDialog.dialog.setAttribute('aria-label', 'Image viewer');
      showGroupImage(group.indexOf(button));
    } else if (imageUrl) {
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
