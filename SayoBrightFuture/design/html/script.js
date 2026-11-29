document.documentElement.classList.add('js');

const menu = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');
const services = nav.querySelector('details');

function setMenu(open) {
  menu.setAttribute('aria-expanded', String(open));
  menu.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  nav.classList.toggle('is-open', open);
  if (!open) services.open = false;
}

menu.addEventListener('click', () => {
  setMenu(menu.getAttribute('aria-expanded') === 'false');
});

nav.addEventListener('click', (event) => {
  if (event.target.closest('a') && menu.getAttribute('aria-expanded') === 'true') {
    setMenu(false);
  }
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  if (services.open) {
    services.open = false;
    services.querySelector('summary').focus();
  } else if (nav.classList.contains('is-open')) {
    setMenu(false);
    menu.focus();
  }
});

document.addEventListener('click', (event) => {
  if (!services.contains(event.target)) services.open = false;
  if (!nav.contains(event.target) && !menu.contains(event.target)) setMenu(false);
});

matchMedia('(max-width: 54rem)').addEventListener('change', () => setMenu(false));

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
