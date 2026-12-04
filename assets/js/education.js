(() => {
  'use strict';

  document.querySelectorAll('.rr-education-form').forEach((form) => {
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
      submitButton.disabled = false;
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const success = form.querySelector('.rr-education-form-success');
      if (success) {
        success.hidden = false;
      }
      form.reset();
    });
  });

  document.querySelectorAll('.rr-jyotisha__video-player').forEach((player) => {
    const video = player.querySelector('video');
    const playButton = player.querySelector('.rr-jyotisha__video-play');
    const status = player.querySelector('.rr-jyotisha__video-status');
    if (!video || !playButton) {
      return;
    }

    video.controls = false;
    playButton.hidden = false;
    playButton.addEventListener('click', () => {
      video.controls = true;
      playButton.remove();
      const playback = video.play();
      if (playback && typeof playback.catch === 'function') {
        playback.catch(() => {
          if (status) {
            status.hidden = false;
          }
        });
      }
    });
  });

  document.querySelectorAll('.rr-jyotisha__teacher-panel').forEach((panel) => {
    const more = panel.querySelector('.rr-jyotisha__teacher-more');
    const button = panel.querySelector('.rr-jyotisha__teacher-readmore');
    if (!more || !button || !window.matchMedia) {
      return;
    }

    const mediaQuery = window.matchMedia('(max-width: 900px)');
    const updateFold = () => {
      if (mediaQuery.matches) {
        panel.classList.add('is-folded');
        button.hidden = false;
        button.setAttribute('aria-expanded', panel.classList.contains('is-open') ? 'true' : 'false');
        button.textContent = panel.classList.contains('is-open') ? 'Show less \u2191' : 'Read more \u2193';
        return;
      }

      panel.classList.remove('is-folded', 'is-open');
      button.hidden = true;
      button.setAttribute('aria-expanded', 'false');
      button.textContent = 'Read more \u2193';
    };

    updateFold();
    if (mediaQuery.addEventListener) {
      mediaQuery.addEventListener('change', updateFold);
    } else {
      mediaQuery.addListener(updateFold);
    }
    button.addEventListener('click', () => {
      const isOpen = panel.classList.toggle('is-open');
      button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      button.textContent = isOpen ? 'Show less \u2191' : 'Read more \u2193';
    });
  });

  document.querySelectorAll('[data-session-filter]').forEach((button) => {
    button.addEventListener('click', () => {
      const filter = button.getAttribute('data-session-filter');
      const section = button.closest('.rr-education-upcoming');
      if (!section) {
        return;
      }
      section.querySelectorAll('[data-session-filter]').forEach((filterButton) => {
        filterButton.classList.toggle('is-active', filterButton === button);
      });
      section.querySelectorAll('.rr-education-session-row').forEach((row) => {
        row.hidden = filter !== 'all' && row.getAttribute('data-session-format') !== filter;
      });
    });
  });
})();
