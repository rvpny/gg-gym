/**
 * Guntur Geni Gym - Main Core Script
 * Scroll animation observer, Counter animation, and Contact Form handling.
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Scroll Reveal Observer
  const fadeElements = document.querySelectorAll('.fade-up');

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.15
  });

  fadeElements.forEach(el => revealObserver.observe(el));

  // 2. Animated Counter for Stats
  const counters = document.querySelectorAll('.counter');

  const counterObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const counter = entry.target;
        const target = +counter.getAttribute('data-target');
        const speed = 200; // lower = faster

        const updateCount = () => {
          const count = +counter.innerText.replace('+', '');
          const inc = target / speed;

          if (count < target) {
            counter.innerText = Math.ceil(count + inc);
            setTimeout(updateCount, 15);
          } else {
            counter.innerText = target + (counter.getAttribute('data-suffix') || '');
          }
        };

        updateCount();
        observer.unobserve(counter);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => counterObserver.observe(counter));

  // 3. WhatsApp Direct Contact Form Submission
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('formName').value;
      const phone = document.getElementById('formPhone').value;
      const program = document.getElementById('formProgram').value;
      const message = document.getElementById('formMessage').value;

      const whatsappText = `Halo Guntur Geni Gym Magelang,%0A%0ASaya *${encodeURIComponent(name)}* (%0A📱 ${encodeURIComponent(phone)}) tertarik dengan program *${encodeURIComponent(program)}*.%0A%0A*Pesan:* ${encodeURIComponent(message)}`;
      
      // Target Instagram / WhatsApp fast response
      window.open(`https://wa.me/6281234567890?text=${whatsappText}`, '_blank');
    });
  }

  // 4. Modal Form Submission
  const joinForm = document.getElementById('joinForm');
  if (joinForm) {
    joinForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('modalName').value;
      const plan = document.getElementById('modalPlanInput').value;

      const text = `Halo Admin Guntur Geni Gym! Saya *${encodeURIComponent(name)}* ingin mendaftar paket *${encodeURIComponent(plan)}*. Tolong info prosedur selanjutnya ya!`;
      window.open(`https://wa.me/6281234567890?text=${text}`, '_blank');
      
      const modalBackdrop = document.getElementById('joinModal');
      if (modalBackdrop) modalBackdrop.classList.remove('active');
    });
  }
});
