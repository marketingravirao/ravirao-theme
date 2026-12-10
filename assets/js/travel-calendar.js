(() => {
  'use strict';

  const calendarSelector = '#travel-calendar .tcal';
  const navigationSelector = '.tc-nav a[href], .tc-chips a[href]';
  const calendar = document.querySelector(calendarSelector);
  if (!calendar || !window.fetch || !window.AbortController || !window.history.pushState) {
    return;
  }

  const calendarParams = ['travel_month', 'travel_year', 'travel_category'];
  const calendarKey = (url) => JSON.stringify(calendarParams.map((key) => url.searchParams.get(key)));
  let renderedKey = calendarKey(new URL(window.location.href));
  let pending;

  const loadCalendar = async (url, clickedLink) => {
    pending?.abort();
    const controller = new AbortController();
    pending = controller;
    calendar.setAttribute('aria-busy', 'true');

    try {
      const response = await fetch(url, { signal: controller.signal });
      if (!response.ok) {
        throw new Error('Travel calendar request failed.');
      }

      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      const replacement = page.querySelector(calendarSelector);
      if (!replacement?.querySelector('.tc-month')) {
        throw new Error('Travel calendar was missing from the response.');
      }
      if (pending !== controller) {
        return;
      }

      const left = window.scrollX;
      const top = window.scrollY;
      const focusedIndex = [...calendar.querySelectorAll(navigationSelector)].indexOf(document.activeElement);
      if (clickedLink && window.location.href !== url.href) {
        window.history.pushState(null, '', url.href);
      }
      calendar.replaceChildren(...replacement.childNodes);
      renderedKey = calendarKey(url);
      if (focusedIndex !== -1) {
        calendar.querySelectorAll(navigationSelector)[focusedIndex]?.focus({ preventScroll: true });
      }
      if (window.scrollX !== left || window.scrollY !== top) {
        window.scrollTo({ left, top, behavior: 'instant' });
      }
    } catch {
      if (!controller.signal.aborted) {
        if (clickedLink) {
          window.location.assign(url.href);
        } else {
          window.location.reload();
        }
      }
    } finally {
      if (pending === controller) {
        pending = null;
        calendar.removeAttribute('aria-busy');
      }
    }
  };

  calendar.addEventListener('click', (event) => {
    const link = event.target.closest(navigationSelector);
    if (!link || event.defaultPrevented || event.button !== 0 ||
        event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ||
        link.target || link.hasAttribute('download')) {
      return;
    }

    const current = new URL(window.location.href);
    const url = new URL(link.href);
    if (url.origin !== current.origin || url.pathname !== current.pathname) {
      return;
    }

    // Calendar links define the new month and filter. Keep unrelated parameters from the current page.
    for (const name of new Set(current.searchParams.keys())) {
      if (!calendarParams.includes(name) && !url.searchParams.has(name)) {
        for (const value of current.searchParams.getAll(name)) {
          url.searchParams.append(name, value);
        }
      }
    }

    event.preventDefault();
    loadCalendar(url, link);
  });

  window.addEventListener('popstate', () => {
    const url = new URL(window.location.href);
    if (calendarKey(url) !== renderedKey) {
      loadCalendar(url);
    } else {
      pending?.abort();
    }
  });
})();
