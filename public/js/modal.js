/**
 * Guntur Geni Gym - Modal Module
 * Handles Lightbox Gallery Popup & Membership Registration Modal.
 */

document.addEventListener('DOMContentLoaded', () => {
  // Membership Registration Modal
  const modalBackdrop = document.getElementById('joinModal');
  const modalCloseBtns = document.querySelectorAll('.modal-close-trigger');
  const openModalBtns = document.querySelectorAll('.open-join-modal');
  const modalPlanTitle = document.getElementById('modalPlanTitle');
  const modalPlanInput = document.getElementById('modalPlanInput');

  if (modalBackdrop) {
    openModalBtns.forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const plan = btn.getAttribute('data-plan') || 'Member Baru';
        if (modalPlanTitle) modalPlanTitle.textContent = `Pendaftaran - ${plan}`;
        if (modalPlanInput) modalPlanInput.value = plan;

        modalBackdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    });

    modalCloseBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        modalBackdrop.classList.remove('active');
        document.body.style.overflow = '';
      });
    });

    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) {
        modalBackdrop.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  }

  // Lightbox Modal for Gallery
  const lightboxModal = document.getElementById('lightboxModal');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const galleryLinks = document.querySelectorAll('.gallery-item');

  if (lightboxModal && lightboxImg) {
    galleryLinks.forEach(item => {
      item.addEventListener('click', () => {
        const img = item.querySelector('img');
        const caption = item.getAttribute('data-title') || 'Guntur Geni Gym';

        if (img) {
          lightboxImg.src = img.src;
          if (lightboxCaption) lightboxCaption.textContent = caption;
          lightboxModal.classList.add('active');
          document.body.style.overflow = 'hidden';
        }
      });
    });

    const closeLightbox = document.querySelectorAll('.lightbox-close');
    closeLightbox.forEach(btn => {
      btn.addEventListener('click', () => {
        lightboxModal.classList.remove('active');
        document.body.style.overflow = '';
      });
    });

    lightboxModal.addEventListener('click', (e) => {
      if (e.target === lightboxModal) {
        lightboxModal.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  }
});
