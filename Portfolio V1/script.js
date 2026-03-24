// Mobile nav toggle
const toggle = document.querySelector('.nav-toggle');
const menu = document.querySelector('#nav-menu');
if (toggle && menu) {
  toggle.addEventListener('click', () => {
    const open = menu.style.display === 'block';
    menu.style.display = open ? 'none' : 'block';
    toggle.setAttribute('aria-expanded', String(!open));
  });
}

// Footer avec l'année
const yearEl = document.querySelector('#year');
if (yearEl) yearEl.textContent = new Date().getFullYear();

// formulaire pour contacter
const form = document.querySelector('.contact-form');
const status = document.querySelector('.form-status');
if (form && status) {
  form.addEventListener('submit', (e) => {
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const message = form.message.value.trim();
    if (!name || !email || !message) {
      e.preventDefault();
      status.textContent = 'Veuillez compléter tous les champs.';
      status.style.color = '#ffb74d';
    } else {
      status.textContent = 'Envoi en cours...';
      status.style.color = '#9fb0c0';
    }
  });
}
