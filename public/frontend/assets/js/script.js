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

// ═══ Get In Touch Inquiry Modal ═══
const inquiryBackdrop = document.getElementById('inquiryModalBackdrop');
const inquiryModalClose = document.getElementById('inquiryModalClose');
const modalServiceSelect = document.getElementById('modal-service');
const modalFormNameInput = document.querySelector('#get-in-touch-form input[name="form_name"]');

function openInquiryModal(serviceSlug = '', formName = 'Get In Touch Form') {
  if (!inquiryBackdrop) return;
  if (modalFormNameInput) {
    modalFormNameInput.value = formName || 'Get In Touch Form';
  }
  if (modalServiceSelect) {
    if (serviceSlug && [...modalServiceSelect.options].some((o) => o.value === serviceSlug)) {
      modalServiceSelect.value = serviceSlug;
    } else if (!serviceSlug) {
      modalServiceSelect.value = '';
    }
  }
  inquiryBackdrop.hidden = false;
  requestAnimationFrame(() => inquiryBackdrop.classList.add('is-open'));
  document.body.style.overflow = 'hidden';
  const firstInput = inquiryBackdrop.querySelector('input:not([type="hidden"])');
  if (firstInput) setTimeout(() => firstInput.focus(), 120);
}

function closeInquiryModal() {
  if (!inquiryBackdrop) return;
  inquiryBackdrop.classList.remove('is-open');
  document.body.style.overflow = '';
  setTimeout(() => {
    if (!inquiryBackdrop.classList.contains('is-open')) {
      inquiryBackdrop.hidden = true;
    }
  }, 220);
}

document.addEventListener('click', (event) => {
  const trigger = event.target.closest('[data-open-inquiry-modal]');
  if (!trigger) return;
  event.preventDefault();
  openInquiryModal(
    trigger.getAttribute('data-service-slug') || '',
    trigger.getAttribute('data-form-name') || 'Get In Touch Form'
  );
});

if (inquiryModalClose) {
  inquiryModalClose.addEventListener('click', closeInquiryModal);
}

if (inquiryBackdrop) {
  inquiryBackdrop.addEventListener('click', (event) => {
    if (event.target === inquiryBackdrop) closeInquiryModal();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !inquiryBackdrop.hidden) closeInquiryModal();
  });
}

// ═══ Unified AJAX Enquiry Forms with Bootstrap-Style Live Validation ═══
document.querySelectorAll('.js-ajax-enquiry-form').forEach((form) => {
  const statusEl = form.querySelector('.form-status');
  const submitBtn = form.querySelector('button[type="submit"]');
  const endpoint = (form.dataset.endpoint || form.getAttribute('action') || '').trim();
  const selectEl = form.elements.namedItem('service');
  const controls = [...form.querySelectorAll('input:not([type="hidden"]), select, textarea')];

  if (form.id === 'enquiry-form' && selectEl) {
    const urlService = new URLSearchParams(location.search).get('service');
    if (urlService && [...selectEl.options].some((o) => o.value === urlService)) {
      selectEl.value = urlService;
    }
  }

  function setStatus(message, isError = false) {
    if (!statusEl) return;
    statusEl.classList.toggle('error', isError);
    statusEl.textContent = message;
  }

  function getErrorMessage(field) {
    const val = field.value.trim();
    if (field.hasAttribute('required') && !val) {
      return field.dataset.msgRequired || 'This field is required.';
    }
    if (field.type === 'email' && val) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(val)) {
        return field.dataset.msgEmail || 'Please enter a valid email address.';
      }
    }
    if (field.type === 'tel' && val) {
      const digits = val.replace(/\D/g, '');
      if (!/^[\d\s+\-().]{8,25}$/.test(val) || digits.length < 8) {
        return field.dataset.msgPhone || 'Please enter a valid phone number (at least 8 digits).';
      }
    }
    return '';
  }

  function applyFieldState(field, errorMsg, showValid = true) {
    const group = field.closest('.form-field-group');
    const feedback = group ? group.querySelector('.invalid-feedback') : null;

    if (errorMsg) {
      field.classList.add('is-invalid');
      field.classList.remove('is-valid');
      if (group) {
        group.classList.add('has-error');
        group.classList.remove('has-valid');
      }
      if (feedback) {
        feedback.textContent = errorMsg;
        feedback.style.display = 'block';
      }
      return false;
    }

    field.classList.remove('is-invalid');
    if (group) group.classList.remove('has-error');
    if (feedback) {
      feedback.textContent = '';
      feedback.style.display = '';
    }
    if (showValid && field.value.trim() !== '') {
      field.classList.add('is-valid');
      if (group) group.classList.add('has-valid');
    } else {
      field.classList.remove('is-valid');
      if (group) group.classList.remove('has-valid');
    }
    return true;
  }

  controls.forEach((field) => {
    const handler = () => {
      if (form.classList.contains('was-validated') || field.dataset.touched === 'true') {
        const msg = getErrorMessage(field);
        applyFieldState(field, msg, true);
      }
    };
    field.addEventListener('input', () => {
      field.dataset.touched = 'true';
      handler();
    });
    field.addEventListener('change', () => {
      field.dataset.touched = 'true';
      handler();
    });
    field.addEventListener('blur', () => {
      field.dataset.touched = 'true';
      handler();
    });
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (form.dataset.submitting === 'true') return;

    form.classList.add('was-validated');
    let firstInvalid = null;

    controls.forEach((field) => {
      field.dataset.touched = 'true';
      const msg = getErrorMessage(field);
      const valid = applyFieldState(field, msg, true);
      if (!valid && !firstInvalid) {
        firstInvalid = field;
      }
    });

    if (firstInvalid) {
      setStatus('Please correct the highlighted fields below.', true);
      firstInvalid.focus();
      return;
    }

    const formData = new FormData(form);
    form.dataset.submitting = 'true';
    form.classList.add('is-submitting');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.classList.add('is-loading');
    }
    setStatus('Sending your enquiry…', false);

    try {
      const csrfToken = formData.get('_token') || '';
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(csrfToken ? { 'X-CSRF-TOKEN': String(csrfToken) } : {}),
        },
        body: formData,
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok || !data.success) {
        if (data?.errors && typeof data.errors === 'object') {
          Object.entries(data.errors).forEach(([name, msgs]) => {
            const target = form.elements.namedItem(name);
            if (target && Array.isArray(msgs) && msgs[0]) {
              applyFieldState(target, msgs[0], false);
            }
          });
        }
        const firstError = data?.errors
          ? Object.values(data.errors).flat()[0]
          : (data?.message || 'Your enquiry could not be sent. Please check your details and try again.');
        throw new Error(firstError);
      }

      setStatus('Enquiry sent! Redirecting…', false);
      window.location.href = data.redirect || '/thank-you';
    } catch (err) {
      setStatus(err.message || 'Your enquiry could not be sent. Please try again.', true);
      form.dataset.submitting = 'false';
      form.classList.remove('is-submitting');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('is-loading');
      }
    }
  });
});
