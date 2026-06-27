/* =========================================================
   BhojanVerse — main.js
   Core site-wide behaviors: nav, toasts, favorites, reveal anim
   ========================================================= */

const BV = {
  baseUrl: document.querySelector('meta[name="bv-base-url"]')?.content || '/',
};

/* ---------------------------------------------------------
   Toasts
--------------------------------------------------------- */
function showToast(message, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.textContent = message;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(10px)';
    setTimeout(() => toast.remove(), 300);
  }, 3200);
}

/* ---------------------------------------------------------
   Mobile nav toggle
--------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('mobileToggle');
  const mobileNav = document.getElementById('mobileNav');
  if (toggle && mobileNav) {
    toggle.addEventListener('click', () => {
      toggle.classList.toggle('open');
      mobileNav.classList.toggle('show');
    });
  }

  // User dropdown
  const userBtn = document.getElementById('userMenuBtn');
  const userDropdown = document.getElementById('userDropdown');
  if (userBtn && userDropdown) {
    userBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdown.classList.toggle('show');
    });
    document.addEventListener('click', (e) => {
      if (!userDropdown.contains(e.target) && e.target !== userBtn) {
        userDropdown.classList.remove('show');
      }
    });
  }

  initFadeUpObserver();
  initFavoriteButtons();
});

/* ---------------------------------------------------------
   Scroll reveal animation (IntersectionObserver)
--------------------------------------------------------- */
function initFadeUpObserver() {
  const els = document.querySelectorAll('.fade-up');
  if (!els.length || !('IntersectionObserver' in window)) {
    els.forEach(el => el.classList.add('in-view'));
    return;
  }
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  els.forEach(el => observer.observe(el));
}

/* ---------------------------------------------------------
   Favorites (AJAX save/remove)
   Expects buttons: <button class="save-btn" data-food-id="123">
--------------------------------------------------------- */
function initFavoriteButtons() {
  document.querySelectorAll('.save-btn[data-food-id]').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      e.stopPropagation();
      const foodId = btn.dataset.foodId;
      const isSaved = btn.classList.contains('saved');
      const action = isSaved ? 'remove' : 'add';

      try {
        const res = await fetch(BV.baseUrl + 'api/favorite.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `food_id=${encodeURIComponent(foodId)}&action=${action}`,
        });
        const data = await res.json();

        if (data.status === 'unauthenticated') {
          showToast('Please log in to save dishes.', 'error');
          setTimeout(() => { window.location.href = BV.baseUrl + 'pages/login.php'; }, 1000);
          return;
        }
        if (data.status === 'success') {
          btn.classList.toggle('saved', data.saved);
          btn.innerHTML = data.saved ? '<i class="fa-solid fa-heart"></i>' : '<i class="fa-regular fa-heart"></i>';
          showToast(data.saved ? 'Saved to favorites' : 'Removed from favorites', 'success');
        } else {
          showToast(data.message || 'Something went wrong.', 'error');
        }
      } catch (err) {
        showToast('Network error. Please try again.', 'error');
      }
    });
  });
}

/* ---------------------------------------------------------
   Debounce helper
--------------------------------------------------------- */
function debounce(fn, delay = 300) {
  let timer;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => fn(...args), delay);
  };
}
