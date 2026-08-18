/**
 * Guntur Geni Gym — Main Core Script
 * Scroll animation observer & Counter animation.
 * (Modal + form submission handled inline in index.html for Bootstrap compatibility)
 */

document.addEventListener('DOMContentLoaded', () => {

  // ── 1. Scroll Reveal Observer (.fade-up elements) ─────────────────────
  const fadeElements = document.querySelectorAll('.fade-up');

  if (fadeElements.length > 0) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -40px 0px'
    });

    fadeElements.forEach(el => revealObserver.observe(el));
  }

  // ── 2. Animated Counter ───────────────────────────────────────────────
  const counters = document.querySelectorAll('.counter');

  if (counters.length > 0) {
    const counterObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counter = entry.target;
          const target  = parseInt(counter.getAttribute('data-target'), 10);
          const suffix  = counter.getAttribute('data-suffix') || '';
          const speed   = 180; // lower = faster

          let count = 0;

          const updateCount = () => {
            const inc = Math.ceil(target / speed);
            count = Math.min(count + inc, target);
            counter.textContent = count + (count >= target ? suffix : '');
            if (count < target) {
              requestAnimationFrame(updateCount);
            }
          };

          requestAnimationFrame(updateCount);
          observer.unobserve(counter);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));
  }

  // ── 3. Contact / WhatsApp form (if present on page) ──────────────────
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', e => {
      e.preventDefault();
      const name    = document.getElementById('formName')?.value ?? '';
      const phone   = document.getElementById('formPhone')?.value ?? '';
      const program = document.getElementById('formProgram')?.value ?? '';
      const message = document.getElementById('formMessage')?.value ?? '';

      const text = `Halo Guntur Geni Gym Magelang,%0A%0ASaya *${encodeURIComponent(name)}* (📱 ${encodeURIComponent(phone)}) tertarik dengan program *${encodeURIComponent(program)}*.%0A%0A*Pesan:* ${encodeURIComponent(message)}`;
      window.open(`https://wa.me/6281234567890?text=${text}`, '_blank');
    });
  }

});
