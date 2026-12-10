(() => {
  'use strict';

  const form = document.querySelector('[data-rrj-live-filter]');
  if (!form) {
    return;
  }

  const mode = form.dataset.rrjLiveMode;
  const results = document.querySelector('#rrj-live-results');
  const landing = document.querySelector('#rrj-landing-content');
  const status = form.querySelector('[data-rrj-filter-status]');
  if (!results || !status) {
    return;
  }

  let activeRequest = null;
  let searchTimer = null;

  const setStatus = (message, isError = false) => {
    status.textContent = message;
    status.classList.toggle('screen-reader-text', !isError);
    status.classList.toggle('rrj-filter__status--error', isError);
  };

  const filterUrl = () => {
    const url = new URL(form.action, window.location.href);
    const values = new FormData(form);
    ['journal_search', 'j_type', 'j_topic'].forEach((name) => {
      const value = String(values.get(name) || '').trim();
      if (value) {
        url.searchParams.set(name, value);
      } else {
        url.searchParams.delete(name);
      }
    });
    return url;
  };

  const updateForm = (documentFromResponse) => {
    const nextForm = documentFromResponse.querySelector('[data-rrj-live-filter]');
    if (!nextForm) {
      return;
    }

    const nextValues = new FormData(nextForm);
    form.querySelectorAll('input[type="search"]').forEach((input) => {
      input.value = String(nextValues.get(input.name) || '');
    });
    form.querySelectorAll('input[type="radio"]').forEach((input) => {
      input.checked = nextValues.get(input.name) === input.value;
    });
  };

  const showUnfilteredJournal = (url) => {
    if (!landing || landing.childElementCount === 0) {
      window.location.assign(url.href);
      return false;
    }

    if (activeRequest) {
      activeRequest.abort();
      activeRequest = null;
    }
    results.hidden = true;
    landing.hidden = false;
    form.removeAttribute('aria-busy');
    setStatus('');
    window.history.replaceState(null, '', url.href);
    return true;
  };

  const loadResults = async (url) => {
    const hasFilters = ['journal_search', 'j_type', 'j_topic'].some((name) =>
      String(url.searchParams.get(name) || '').trim() !== ''
    );
    if (mode === 'journal' && !hasFilters) {
      showUnfilteredJournal(url);
      return;
    }

    if (activeRequest) {
      activeRequest.abort();
    }

    const controller = new AbortController();
    activeRequest = controller;
    form.setAttribute('aria-busy', 'true');
    setStatus(form.dataset.rrjLoadingText);

    try {
      const response = await fetch(url.href, {
        cache: 'no-store',
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: controller.signal,
      });
      if (!response.ok) {
        throw new Error(`The server returned ${response.status}.`);
      }

      const responseHtml = await response.text();
      const responseDocument = new DOMParser().parseFromString(responseHtml, 'text/html');
      const nextResults = responseDocument.querySelector('#rrj-live-results');
      if (!nextResults) {
        throw new Error('The results section was missing from the response.');
      }

      results.innerHTML = nextResults.innerHTML;
      results.hidden = false;
      if (landing) {
        landing.hidden = true;
      }
      updateForm(responseDocument);
      window.history.replaceState(null, '', url.href);
      const count = Number(results.querySelector('[data-result-count]')?.dataset.resultCount || 0);
      setStatus(`${count} ${count === 1 ? form.dataset.rrjResultSingular : form.dataset.rrjResultsPlural}`);
    } catch (error) {
      if (error.name !== 'AbortError') {
        setStatus(form.dataset.rrjErrorText, true);
      }
    } finally {
      if (activeRequest === controller) {
        activeRequest = null;
        form.removeAttribute('aria-busy');
      }
    }
  };

  form.addEventListener('input', (event) => {
    if (event.target.matches('input[type="search"]')) {
      window.clearTimeout(searchTimer);
      searchTimer = window.setTimeout(() => loadResults(filterUrl()), 300);
    }
  });

  form.addEventListener('change', (event) => {
    if (event.target.matches('input[type="radio"]')) {
      window.clearTimeout(searchTimer);
      loadResults(filterUrl());
    }
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    window.clearTimeout(searchTimer);
    loadResults(filterUrl());
  });

  results.addEventListener('click', (event) => {
    const link = event.target.closest('.rrj-pagination a');
    if (!link || event.defaultPrevented || event.button !== 0 ||
        event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }

    window.clearTimeout(searchTimer);
    const url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) {
      return;
    }

    event.preventDefault();
    loadResults(url);
  });

  window.addEventListener('popstate', () => {
    loadResults(new URL(window.location.href));
  });
})();
