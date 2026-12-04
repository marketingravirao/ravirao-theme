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
