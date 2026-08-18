/**
 * Guntur Geni Gym — Navigation Module (Bootstrap 5 Compatible)
 * Handles scrollspy active-link highlighting for Bootstrap navbar.
 * Note: Hamburger toggle is handled natively by Bootstrap collapse.
 */

document.addEventListener('DOMContentLoaded', () => {
  const sections  = document.querySelectorAll('section[id]');
  const navLinks  = document.querySelectorAll('#navbarNav .nav-link');

  // ── Scrollspy: Highlight active nav link based on visible section ──────
  const handleScrollspy = () => {
    const scrollY = window.pageYOffset;

    sections.forEach(section => {
      const sectionTop    = section.offsetTop - 100;
      const sectionBottom = sectionTop + section.offsetHeight;
      const sectionId     = section.getAttribute('id');

      if (scrollY >= sectionTop && scrollY < sectionBottom) {
        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === `#${sectionId}`) {
            link.classList.add('active');
          }
        });
      }
    });
  };

  window.addEventListener('scroll', handleScrollspy, { passive: true });
  handleScrollspy(); // Run on load

  // ── Close mobile navbar when a nav link is clicked ────────────────────
  const navCollapse    = document.getElementById('navbarNav');
  const bsNavCollapse  = navCollapse ? bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false }) : null;

  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (navCollapse && navCollapse.classList.contains('show')) {
        bsNavCollapse.hide();
      }
    });
  });
});
