'use strict';
var cioCoverStoryButton = document.getElementById('cio-cover-story-button');
var cioCoverStoryDialog = document.getElementById('cio-cover-story-dialog');
if (cioCoverStoryButton && cioCoverStoryDialog) {
  var cioCoverStoryClose = cioCoverStoryDialog.querySelector('.cio-story-dialog__close');
  if (cioCoverStoryClose) {
    cioCoverStoryClose.addEventListener('click', function () {
      cioCoverStoryDialog.close();
    });
  }
  cioCoverStoryDialog.addEventListener('click', function (event) {
    if (event.target === cioCoverStoryDialog) {
      cioCoverStoryDialog.close();
    }
  });
  cioCoverStoryButton.addEventListener('click', function () {
    cioCoverStoryDialog.showModal();
  });
}

/* --- videos: load hosted and YouTube players only on click --- */
document.querySelectorAll('.video-frame[data-youtube-id]').forEach(function (frame) {
  var playButton = frame.querySelector('.vf-poster');
  if (!playButton) return;
  playButton.addEventListener('click', function () {
    var youtubeId = frame.getAttribute('data-youtube-id');
    if (!youtubeId) return;
    var iframe = document.createElement('iframe');
    var params = new URLSearchParams({
      autoplay: '1',
      rel: '0',
      modestbranding: '1',
      playsinline: '1'
    });
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(youtubeId) + '?' + params.toString();
    iframe.title = playButton.getAttribute('aria-label') || 'YouTube video';
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';
    iframe.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0';
    frame.appendChild(iframe);
    playButton.remove();
  });
});

document.querySelectorAll('.home-film__frame[data-playback-id]').forEach(function (frame) {
  var playButton = frame.querySelector('.home-film__play');
  var cover = frame.querySelector('.home-film__cover');
  var playbackId = frame.getAttribute('data-playback-id');
  if (!playButton || !playbackId) return;
  var streamUrl = 'https://stream.mux.com/' + encodeURIComponent(playbackId) + '.m3u8';

  function showStreamLink(message) {
    var status = document.createElement('p');
    status.className = 'home-film__error';
    status.setAttribute('role', 'alert');
    status.appendChild(document.createTextNode(message + ' '));
    var link = document.createElement('a');
    link.href = streamUrl;
    link.target = '_blank';
    link.rel = 'noopener noreferrer';
    link.textContent = 'Open the video stream';
    status.appendChild(link);
    frame.replaceChildren(status);
  }

  function showNativeFallback(message) {
    var fallbackVideo = document.createElement('video');
    fallbackVideo.className = 'home-film__fallback-video';
    fallbackVideo.controls = true;
    fallbackVideo.playsInline = true;
    fallbackVideo.preload = 'metadata';
    if (cover) fallbackVideo.poster = cover.currentSrc || cover.src;
    fallbackVideo.addEventListener('error', function () {
      showStreamLink('This browser could not play the video.');
    }, { once: true });

    if (fallbackVideo.canPlayType('application/vnd.apple.mpegurl')) {
      fallbackVideo.src = streamUrl;
      frame.replaceChildren(fallbackVideo);
    } else {
      showStreamLink(message);
    }
  }

  playButton.disabled = false;
  var playerModulesPromise;
  playButton.addEventListener('click', function () {
    if (playButton.disabled) return;
    playButton.disabled = true;
    playButton.setAttribute('aria-busy', 'true');

    var moduleUrls = [
      'https://cdn.jsdelivr.net/npm/@videojs/cdn@10.7.1/video.js',
      'https://cdn.jsdelivr.net/npm/@videojs/cdn@10.7.1/media/mux-video.js'
    ];
    if (!playerModulesPromise) {
      playerModulesPromise = moduleUrls.reduce(function (promise, url) {
        return promise.then(function () {
          return new Promise(function (resolve, reject) {
            var script = document.createElement('script');
            script.type = 'module';
            script.src = url;
            script.onload = resolve;
            script.onerror = function () {
              reject(new Error('Failed to load Video.js module: ' + url));
            };
            document.head.appendChild(script);
          });
        });
      }, Promise.resolve()).catch(function (error) {
        playerModulesPromise = null;
        throw error;
      });
    }

    playerModulesPromise.then(function () {
      var player = document.createElement('video-player');
      var skin = document.createElement('video-skin');
      var video = document.createElement('mux-video');

      player.setAttribute('aria-label', 'Dr. Ravi Rao — film');
      skin.className = 'home-film__skin';
      video.addEventListener('error', function () {
        showNativeFallback('The video player could not be loaded.');
      }, { once: true });
      video.setAttribute('src', streamUrl);
      video.setAttribute('playsinline', '');
      video.setAttribute('crossorigin', 'anonymous');
      video.setAttribute('autoplay', '');
      video.setAttribute('preload', 'metadata');
      skin.appendChild(video);
      player.appendChild(skin);
      frame.replaceChildren(player);
    }).catch(function (error) {
      showNativeFallback('The video player could not be loaded.');
      window.console.error(error);
    });
  });
});
(function () {
  var dl = function (o) { (window.dataLayer = window.dataLayer || []).push(o); };
  /* --- mobile menu --- */
  var mb = document.querySelector('.menu-btn'), menu = document.getElementById('site-menu');
  if (mb && menu) {
    mb.addEventListener('click', function () { var o = menu.classList.toggle('open'); mb.setAttribute('aria-expanded', o); mb.textContent = o ? 'Close' : 'Menu'; });
    menu.addEventListener('click', function (e) { if (e.target.tagName === 'A') { menu.classList.remove('open'); mb.setAttribute('aria-expanded', 'false'); mb.textContent = 'Menu'; } });
  }
  /* --- quick-contact button appears after the hero --- */
  var wa = document.querySelector('.wa-float');
  if (wa) { var t = function () { wa.classList.toggle('show', window.scrollY > 760); }; window.addEventListener('scroll', t, { passive: true }); t(); }
  /* --- CTA click tracking (GTM / GA4 ready: dataLayer event "cta_click") --- */
  document.addEventListener('click', function (e) { var a = e.target.closest('[data-cta]'); if (a) dl({ event: 'cta_click', cta: a.getAttribute('data-cta') }); });
  /* --- consultation form --- */
  var f = document.getElementById('consultation-form'); if (!f) return;
  var q = new URLSearchParams(location.search);
  ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'].forEach(function (k) { if (f.elements[k] && q.get(k)) f.elements[k].value = q.get(k); });
  f.elements.page_url.value = location.href.split('#')[0];
  var pre = (q.get('service') || '').toLowerCase();
  if (pre) Array.prototype.forEach.call(f.elements.service.options, function (o) { if (o.text.toLowerCase().indexOf(pre) === 0) f.elements.service.value = o.value || o.text; });
  var st = f.querySelector('.form-status');
  function say(msg, err) { st.textContent = msg; st.className = 'form-status show' + (err ? ' err' : ''); }
  f.addEventListener('submit', function (e) {
    e.preventDefault();
    if (f.elements.website.value) return;                       /* honeypot */
    if (!f.checkValidity()) { f.reportValidity(); return; }
    var d = {}; new FormData(f).forEach(function (v, k) { d[k] = v; });
    dl({ event: 'lead_submit', form: 'homepage_consultation', service: d.service || '' });
    var ep = f.getAttribute('data-endpoint'), btn = f.querySelector('button[type=submit]');
    if (ep) {                                                    /* production: POST to the CRM / form handler */
      btn.disabled = true;
      fetch(ep, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(d) })
        .then(function (r) { if (!r.ok) throw new Error(r.status); f.reset(); say('Thank you. Your request has been received and the team will contact you shortly.'); })
        .catch(function () { say('Sorry, the request could not be sent. Please call +91 90996 08886 or write to office@ravirao.com.', true); })
        .then(function () { btn.disabled = false; });
    } else {                                                     /* until an endpoint is configured: prepare an e-mail */
      var body = ['Name: ' + d.name, 'Phone / WhatsApp: ' + d.phone, 'Email: ' + (d.email || '-'), 'Consultation type: ' + (d.service || '-'), '', d.message || ''].join('\n');
      window.location.href = 'mailto:office@ravirao.com?subject=' + encodeURIComponent('Consultation request: ' + (d.service || 'General')) + '&body=' + encodeURIComponent(body);
      say('Your e-mail application should open with the request prepared. If it does not, write to office@ravirao.com or message the office on WhatsApp.');
    }
  });
})();
