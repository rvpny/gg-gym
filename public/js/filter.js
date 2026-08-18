/**
 * Guntur Geni Gym - Filter Module
 * Handles filterable Program cards and Gallery categories.
 */

document.addEventListener('DOMContentLoaded', () => {
  // Program Filtering
  const programTabs = document.querySelectorAll('.program-tab-btn');
  const programCards = document.querySelectorAll('.program-card-wrapper');

  if (programTabs.length > 0 && programCards.length > 0) {
    programTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs
        programTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const filterValue = tab.getAttribute('data-filter');

        programCards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (filterValue === 'all' || category === filterValue) {
            card.style.display = 'block';
            setTimeout(() => {
              card.style.opacity = '1';
              card.style.transform = 'scale(1)';
            }, 50);
          } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.95)';
            setTimeout(() => {
              card.style.display = 'none';
            }, 250);
          }
        });
      });
    });
  }

  // Gallery Filtering
  const galleryTabs = document.querySelectorAll('.gallery-tab-btn');
  const galleryItems = document.querySelectorAll('.gallery-item-wrapper');

  if (galleryTabs.length > 0 && galleryItems.length > 0) {
    galleryTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        galleryTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const filterValue = tab.getAttribute('data-filter');

        galleryItems.forEach(item => {
          const category = item.getAttribute('data-category');
          if (filterValue === 'all' || category === filterValue) {
            item.style.display = 'block';
            setTimeout(() => {
              item.style.opacity = '1';
            }, 50);
          } else {
            item.style.opacity = '0';
            setTimeout(() => {
              item.style.display = 'none';
            }, 250);
          }
        });
      });
    });
  }
});
