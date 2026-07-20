let unlocked = false;
let pendingHref = null;

document.addEventListener('DOMContentLoaded', function() {
  const tocLinks = document.querySelectorAll('.toc-link');
  const modal = document.getElementById('login-modal');
  const closeModalBtn = document.getElementById('close-modal');
  const loginForm = document.getElementById('login-form');
  const thankyou = document.getElementById('thankyou-message');

  // Lock all links initially
  tocLinks.forEach(link => {
    link.classList.add('locked');
    link.addEventListener('click', function(e) {
      if (!unlocked) {
        e.preventDefault();
        pendingHref = link.getAttribute('href');
        openModal();
      }
    });
  });

  function openModal() {
    modal.classList.add('active');
    thankyou.style.display = 'none';
    loginForm.style.display = 'flex';
    loginForm.reset();
  }

  function closeModal() {
    modal.classList.remove('active');
    pendingHref = null;
  }

  closeModalBtn.addEventListener('click', closeModal);

  loginForm.addEventListener('submit', function(e) {
    e.preventDefault();
    loginForm.style.display = 'none';
    thankyou.style.display = 'block';
    setTimeout(() => {
      unlocked = true;
      modal.classList.remove('active');
      // Unlock all links for this session
      tocLinks.forEach(link => {
        link.classList.remove('locked');
        link.onclick = null; // remove modal trigger
      });
      // Redirect to intended page
      if (pendingHref) {
        window.location.href = pendingHref;
        pendingHref = null;
      }
    }, 950);
  });

  // Optional: close modal on Escape
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      closeModal();
    }
  });
});