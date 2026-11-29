document.documentElement.classList.add('js');

const mobileNavOpen = document.querySelector('#mobileNavOpen') || document.querySelector('.menu-toggle');
const mobileNavClose = document.querySelector('#mobileNavClose');
const mobileNavBackdrop = document.querySelector('#mobileNavBackdrop');
const mobileDrawer = document.querySelector('.mobile-drawer');
const nav = document.querySelector('.nav');
const desktopMq = matchMedia('(min-width: 54.01rem)');

function setMobileDrawer(open) {
  if (mobileNavOpen) {
    mobileNavOpen.setAttribute('aria-expanded', String(open));
    mobileNavOpen.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  }
  if (!mobileDrawer) return;

  if (open) {
    mobileDrawer.hidden = false;
    if (mobileNavBackdrop) mobileNavBackdrop.hidden = false;
    mobileDrawer.setAttribute('aria-hidden', 'false');
    requestAnimationFrame(() => {
      mobileDrawer.classList.add('is-open');
      if (mobileNavBackdrop) mobileNavBackdrop.classList.add('is-open');
    });
    document.body.style.overflow = 'hidden';
  } else {
    mobileDrawer.classList.remove('is-open');
    if (mobileNavBackdrop) mobileNavBackdrop.classList.remove('is-open');
    mobileDrawer.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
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

if (mobileNavOpen && mobileDrawer) {
  mobileNavOpen.addEventListener('click', () => {
    setMobileDrawer(!mobileDrawer.classList.contains('is-open'));
  });
}

if (mobileNavClose) {
  mobileNavClose.addEventListener('click', () => {
    setMobileDrawer(false);
    mobileNavOpen?.focus();
  });
}

if (mobileNavBackdrop) {
  mobileNavBackdrop.addEventListener('click', () => {
    setMobileDrawer(false);
  });
}

function slidePanel(panel, shouldOpen, onDone) {
  if (!panel) return;
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
    panel.hidden = !shouldOpen;
    panel.classList.toggle('is-open', shouldOpen);
    panel.classList.remove('is-animating');
    if (onDone) onDone();
    return;
  }

  panel.classList.add('is-animating');
  panel.style.overflow = 'hidden';

  if (shouldOpen) {
    panel.hidden = false;
    panel.classList.add('is-open');
    const targetH = panel.scrollHeight;
    panel.style.height = '0px';
    panel.style.opacity = '0';
    panel.offsetHeight; // force reflow so browser paints 0px before transitioning
    panel.style.transition = 'height 300ms cubic-bezier(0.22, 1, 0.36, 1), opacity 240ms ease';
    requestAnimationFrame(() => {
      panel.style.height = targetH + 'px';
      panel.style.opacity = '1';
    });
    panel.addEventListener('transitionend', function handler(e) {
      if (e.propertyName !== 'height') return;
      panel.removeEventListener('transitionend', handler);
      panel.classList.remove('is-animating');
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
    panel.offsetHeight; // force reflow before collapsing
    panel.style.transition = 'height 260ms cubic-bezier(0.22, 1, 0.36, 1), opacity 200ms ease';
    requestAnimationFrame(() => {
      panel.style.height = '0px';
      panel.style.opacity = '0';
    });
    panel.addEventListener('transitionend', function handler(e) {
      if (e.propertyName !== 'height') return;
      panel.removeEventListener('transitionend', handler);
      panel.classList.remove('is-open', 'is-animating');
      panel.hidden = true;
      panel.style.height = '';
      panel.style.overflow = '';
      panel.style.transition = '';
      panel.style.opacity = '';
      if (onDone) onDone();
    });
  }
}

if (mobileDrawer) {
  mobileDrawer.addEventListener('click', (event) => {
    const toggle = event.target.closest('.mobile-nav-toggle');
    if (toggle && mobileDrawer.contains(toggle)) {
      const group = toggle.closest('.mobile-nav-group, .mobile-nav-item, li');
      const controlsId = toggle.getAttribute('aria-controls');
      const submenu = controlsId
        ? document.getElementById(controlsId)
        : group?.querySelector(':scope > .mobile-nav-submenu');
      const willOpen = toggle.getAttribute('aria-expanded') !== 'true';
      if (willOpen && group?.parentElement) {
        group.parentElement.querySelectorAll(':scope > .mobile-nav-group > .mobile-nav-row > .mobile-nav-toggle[aria-expanded="true"]').forEach((otherToggle) => {
          if (otherToggle === toggle) return;
          otherToggle.setAttribute('aria-expanded', 'false');
          const otherSub = otherToggle.closest('.mobile-nav-group')?.querySelector(':scope > .mobile-nav-submenu');
          slidePanel(otherSub, false);
        });
      }
      toggle.setAttribute('aria-expanded', String(willOpen));
      slidePanel(submenu, willOpen);
      return;
    }

    if (event.target.closest('.mobile-drawer-body a[href]')) {
      setMobileDrawer(false);
    }
  });
}

if (nav) {
  // Desktop hover-to-open for multi-level submenus (li.children > ul.submenu)
  nav.querySelectorAll('li.children').forEach((item) => {
    let closeTimer = null;
    item.addEventListener('mouseenter', () => {
      if (!desktopMq.matches) return;
      clearTimeout(closeTimer);
      if (item.parentElement) {
        item.parentElement.querySelectorAll(':scope > li.children.is-open').forEach((sibling) => {
          if (sibling !== item) sibling.classList.remove('is-open');
        });
      }
      item.classList.add('is-open');
    });
    item.addEventListener('mouseleave', () => {
      if (!desktopMq.matches) return;
      closeTimer = setTimeout(() => { item.classList.remove('is-open'); }, 120);
    });
  });

  document.addEventListener('click', (event) => {
    if (!nav.contains(event.target)) {
      nav.querySelectorAll('li.children.is-open').forEach((item) => { item.classList.remove('is-open'); });
    }
  });
}

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  if (mobileDrawer && mobileDrawer.classList.contains('is-open')) {
    setMobileDrawer(false);
    mobileNavOpen?.focus();
    return;
  }
  if (nav) {
    const openItem = [...nav.querySelectorAll('li.children.is-open')].pop();
    if (openItem) {
      openItem.classList.remove('is-open');
      openItem.querySelector(':scope > a')?.focus();
    }
  }
});

desktopMq.addEventListener('change', (event) => {
  if (event.matches) setMobileDrawer(false);
});

// Mobile-only Collapsible Footer Accordions (with smooth slideUp/slideDown)
document.querySelectorAll('.footer-col-toggle').forEach((toggle) => {
  toggle.addEventListener('click', () => {
    if (desktopMq.matches) return;
    const col = toggle.closest('.footer-col');
    const body = col?.querySelector(':scope > .footer-col-body');
    if (!col || !body) return;

    const willOpen = !col.classList.contains('is-open');
    if (willOpen) {
      document.querySelectorAll('.footer-col.is-open').forEach((otherCol) => {
        if (otherCol === col) return;
        const otherToggle = otherCol.querySelector(':scope > .footer-col-toggle');
        const otherBody = otherCol.querySelector(':scope > .footer-col-body');
        otherCol.classList.remove('is-open');
        otherToggle?.setAttribute('aria-expanded', 'false');
        slidePanel(otherBody, false);
      });
    }

    col.classList.toggle('is-open', willOpen);
    toggle.setAttribute('aria-expanded', String(willOpen));
    slidePanel(body, willOpen);
  });
});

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
