document.documentElement.classList.add('js');

const menu = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');
const desktopMq = matchMedia('(min-width: 54.01rem)');

function setMenu(open) {
  if (!menu || !nav) return;
  menu.setAttribute('aria-expanded', String(open));
  menu.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  nav.classList.toggle('is-open', open);
  if (!open) {
    nav.querySelectorAll('details[open]').forEach((d) => { d.open = false; });
  }
}

function animateDetailsToggle(details, shouldOpen, onDone) {
  const panel = details.querySelector(':scope > .dropdown, :scope > .dropdown-sub, :scope > div');
  if (!panel || matchMedia('(prefers-reduced-motion: reduce)').matches) {
    details.open = shouldOpen;
    if (onDone) onDone();
    return;
  }

  panel.style.overflow = 'hidden';
  if (shouldOpen) {
    details.open = true;
    const targetH = panel.scrollHeight;
    panel.style.height = '0px';
    panel.style.opacity = '0';
    panel.style.transition = 'height 240ms ease, opacity 200ms ease';
    requestAnimationFrame(() => {
      panel.style.height = targetH + 'px';
      panel.style.opacity = '1';
    });
    panel.addEventListener('transitionend', function handler(e) {
      if (e.propertyName !== 'height') return;
      panel.removeEventListener('transitionend', handler);
      panel.style.height = '';
      panel.style.overflow = '';
      panel.style.transition = '';
      panel.style.opacity = '';
      if (onDone) onDone();
    });
  } else {
    const startH = panel.scrollHeight;
    panel.style.height = startH + 'px';
    panel.style.opacity = '1';
    panel.style.transition = 'height 220ms ease, opacity 180ms ease';
    requestAnimationFrame(() => {
      panel.style.height = '0px';
      panel.style.opacity = '0';
    });
    panel.addEventListener('transitionend', function handler(e) {
      if (e.propertyName !== 'height') return;
      panel.removeEventListener('transitionend', handler);
      details.open = false;
      panel.style.height = '';
      panel.style.overflow = '';
      panel.style.transition = '';
      panel.style.opacity = '';
      if (onDone) onDone();
    });
  }
}

if (menu && nav) {
  menu.addEventListener('click', () => {
    setMenu(menu.getAttribute('aria-expanded') === 'false');
  });

  nav.addEventListener('click', (event) => {
    const summary = event.target.closest('summary');
    if (summary && nav.contains(summary)) {
      const details = summary.parentElement;
      if (desktopMq.matches) return;
      event.preventDefault();
      const willOpen = !details.open;
      if (willOpen && details.parentElement) {
        details.parentElement.querySelectorAll(':scope > details[open]').forEach((sibling) => {
          if (sibling !== details) animateDetailsToggle(sibling, false);
        });
      }
      animateDetailsToggle(details, willOpen);
      return;
    }

    if (event.target.closest('a') && menu.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
    }
  });

  // Desktop hover-to-open for multi-level submenus
  nav.querySelectorAll('details').forEach((details) => {
    let closeTimer = null;
    details.addEventListener('mouseenter', () => {
      if (!desktopMq.matches) return;
      clearTimeout(closeTimer);
      if (details.parentElement) {
        details.parentElement.querySelectorAll(':scope > details[open]').forEach((s) => {
          if (s !== details) s.open = false;
        });
      }
      details.open = true;
    });
    details.addEventListener('mouseleave', () => {
      if (!desktopMq.matches) return;
      closeTimer = setTimeout(() => { details.open = false; }, 120);
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const openDetails = [...nav.querySelectorAll('details[open]')].pop();
    if (openDetails) {
      openDetails.open = false;
      openDetails.querySelector('summary')?.focus();
    } else if (nav.classList.contains('is-open')) {
      setMenu(false);
      menu.focus();
    }
  });

  document.addEventListener('click', (event) => {
    if (!nav.contains(event.target)) {
      nav.querySelectorAll('details[open]').forEach((d) => { d.open = false; });
    }
    if (!nav.contains(event.target) && !menu.contains(event.target)) setMenu(false);
  });

  matchMedia('(max-width: 54rem)').addEventListener('change', () => setMenu(false));
}

// Smooth FAQ Accordion
document.querySelectorAll('.faq').forEach((faqGroup) => {
  faqGroup.addEventListener('click', (event) => {
    const summary = event.target.closest('summary');
    if (!summary || !faqGroup.contains(summary)) return;
    const details = summary.parentElement;
    if (!details || details.tagName !== 'DETAILS') return;

    event.preventDefault();
    const willOpen = !details.open;
    if (willOpen) {
      faqGroup.querySelectorAll('details[open]').forEach((other) => {
        if (other !== details) animateDetailsToggle(other, false);
      });
    }
    animateDetailsToggle(details, willOpen);
  });
});

if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      if (!isIntersecting) return;
      target.classList.add('reveal');
      observer.unobserve(target);
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));
}

const form = document.querySelector('#enquiry-form');
if (form) {
  const status = document.querySelector('#form-status');
  const submit = form.querySelector('button[type="submit"]');
  const service = new URLSearchParams(location.search).get('service');
  const select = form.elements.namedItem('service');
  const endpoint = form.dataset.endpoint.trim();

  if ([...select.options].some((option) => option.value === service)) {
    select.value = service;
  }
  document.querySelector('#form-note').hidden = Boolean(endpoint);
  if (endpoint) {
    document.querySelector('#enquiry-title').textContent = 'Send an enquiry.';
  } else {
    submit.textContent = 'Check enquiry';
  }

  function updateStatus(message, error = false) {
    status.classList.toggle('error', error);
    status.textContent = message;
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const fields = Object.fromEntries(new FormData(form));

    if (!fields.name.trim() || !fields.message.trim()) {
      updateStatus('Please enter your name and a short message.', true);
      form.elements.namedItem(fields.name.trim() ? 'message' : 'name').focus();
      return;
    }

    if (!endpoint) {
      updateStatus('Your enquiry is ready. Please call 0402 933 561 to discuss it with our team.');
      return;
    }

    submit.disabled = true;
    updateStatus('Sending your enquiry…');

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(fields),
      });
      if (!response.ok) throw new Error('Enquiry delivery failed');
      form.reset();
      updateStatus('Thank you. Your enquiry has been sent.');
    } catch {
      updateStatus('Your enquiry could not be sent. Please try again or call 0402 933 561.', true);
    } finally {
      submit.disabled = false;
    }
  });
}
