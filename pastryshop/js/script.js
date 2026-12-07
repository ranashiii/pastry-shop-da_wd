document.addEventListener('DOMContentLoaded', () => {
  setActiveNavLink();
  setupMobileNav();
  setupOrderForm();
  setupCookiesBoxAutoQty();
  setupFlavorCards();
});

function setActiveNavLink() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a').forEach(link => {
    const linkPage = link.getAttribute('href').split('#')[0] || 'index.php';
    if (linkPage === currentPage) {
      link.setAttribute('aria-current', 'page');
    }
  });
}


function setupMobileNav() {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.main-nav');
  if (!toggle || !nav) return;

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  nav.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });
}

/**
 * When the person picks "Box of 4" or "Box of 6" for cookies, the quantity
 * is no longer a per-piece manual entry — it's fixed by the box size, and
 * the Cookies Type field is meant to hold the mixed flavors (comma separated)
 * for that box. So we auto-fill Quantity to match the box size and lock it
 * (readonly, not disabled, so the value still submits with the form).
 * Picking the blank option unlocks Quantity again for a normal per-piece order.
 */
function setupCookiesBoxAutoQty() {
  const boxSelect = document.getElementById('cookies-box');
  const qtyInput = document.getElementById('cookies-qty');
  if (!boxSelect || !qtyInput) return;

  boxSelect.addEventListener('change', () => {
    const boxSize = boxSelect.value;

    if (boxSize) {
      qtyInput.value = boxSize;
      qtyInput.readOnly = true;
      qtyInput.classList.add('is-locked');
    } else {
      qtyInput.readOnly = false;
      qtyInput.classList.remove('is-locked');
      qtyInput.value = '';
    }
  });
}

function setupOrderForm() {
  const form = document.getElementById('order-form');
  if (!form) return;

  const errorEl = document.getElementById('form-error');

  form.addEventListener('submit', (event) => {
    errorEl.textContent = '';

    const hasCookies = form.cookiesType.value.trim() !== '' && form.cookiesQty.value.trim() !== '';
    const hasBrownies = form.browniesType.value.trim() !== '' && form.browniesQty.value.trim() !== '';
    const hasBanana = form.bananaQty.value.trim() !== '';

    if (!hasCookies && !hasBrownies && !hasBanana) {
      event.preventDefault();
      errorEl.textContent = 'Please add at least one item to your order.';
      return;
    }

    // If a box size was picked, the Cookies Type field should list enough
    // flavors to match it (mix & match). Nudge the person instead of blocking
    // the submission outright, in case they only want a single flavor box.
    const boxSize = form.cookiesBox ? form.cookiesBox.value : '';
    if (boxSize) {
      const flavorCount = form.cookiesType.value.split(',').filter(f => f.trim() !== '').length;
      if (flavorCount > 1 && flavorCount !== Number(boxSize)) {
        event.preventDefault();
        errorEl.textContent = `You picked a Box of ${boxSize} — please list exactly ${boxSize} flavors (comma separated) or just one flavor for a single-flavor box.`;
        return;
      }
    }

    // No client-side problems found — let the form submit for real to
    // process_order.php. Native "required" attributes already cover the
    // Name/Phone/Date/Time fields, so the browser blocks submission itself
    // if any of those are empty.
  });
}

function formatDate(isoDate) {
  const [year, month, day] = isoDate.split('-');
  if (!year) return isoDate;
  return `${month}/${day}/${year}`;
}

/**
 * Products page: click a cookie flavor to enlarge it and reveal its
 * description. Click the enlarged card again (or press Escape) to go back.
 */
function setupFlavorCards() {
  const grid = document.querySelector('.flavor-grid');
  if (!grid) return;
  const cards = grid.querySelectorAll('.flavor-card');

  function open(card) {
    cards.forEach(c => {
      c.classList.remove('is-open');
      c.setAttribute('aria-expanded', 'false');
    });
    card.classList.add('is-open');
    card.setAttribute('aria-expanded', 'true');
    grid.classList.add('has-open');
  }

  function close() {
    const openCard = grid.querySelector('.flavor-card.is-open');
    grid.classList.remove('has-open');
    cards.forEach(c => {
      c.classList.remove('is-open');
      c.setAttribute('aria-expanded', 'false');
    });
    if (openCard) openCard.focus({ preventScroll: true });
  }

  cards.forEach(card => {
    card.setAttribute('tabindex', '0');
    card.setAttribute('role', 'button');
    card.setAttribute('aria-expanded', 'false');

    card.addEventListener('click', () => {
      card.classList.contains('is-open') ? close() : open(card);
    });

    const backBtn = card.querySelector('.flavor-back');
    if (backBtn) {
      backBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        close();
      });
    }
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.classList.contains('is-open') ? close() : open(card);
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && grid.classList.contains('has-open')) close();
  });
}