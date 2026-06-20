/* =========================================================
   EduTrack — Scripts
   - Mobile navigation toggle
   - Modals (terms / privacy / contact)
   ========================================================= */

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Mobile navigation ---------- */
  const navToggle = document.getElementById('navToggle');
  const nav = document.getElementById('nav');

  if (navToggle && nav) {
    navToggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', isOpen);
    });

    // Close mobile menu when a link is clicked
    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ---------- Modals (terms / privacy / contact) ---------- */
  const allModals = document.querySelectorAll('.modal');

  function openModal(modalEl) {
    modalEl.hidden = false;
    document.body.style.overflow = 'hidden';
    modalEl.querySelector('.modal__close').focus();
  }

  function closeAllModals() {
    allModals.forEach((m) => { m.hidden = true; });
    document.body.style.overflow = '';
  }

  // Links/buttons that open a modal via data-open-modal="modalId"
  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
      event.preventDefault();
      const target = document.getElementById(trigger.getAttribute('data-open-modal'));
      if (target) openModal(target);
    });
  });

  // Any element with data-close-modal closes whichever modal it's inside
  document.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', closeAllModals);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeAllModals();
  });
});