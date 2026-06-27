/* =========================================================
   BhojanVerse — listing.js
   Drives the food listing page: filters, AJAX fetch, render, load more
   ========================================================= */

(function () {
  const baseUrl = document.querySelector('meta[name="bv-base-url"]')?.content || '/';
  const grid = document.getElementById('foodGrid');
  const meta = document.getElementById('resultsMeta');
  const loadMoreBtn = document.getElementById('loadMoreBtn');

  if (!grid) return;

  const els = {
    search: document.getElementById('filterSearch'),
    state: document.getElementById('filterState'),
    category: document.getElementById('filterCategory'),
    type: document.getElementById('filterType'),
    sort: document.getElementById('filterSort'),
  };

  let state = { page: 1, append: false };

  // Pre-fill from URL params (e.g. coming from homepage "?state=kerala" or "?q=biryani")
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('q')) els.search.value = urlParams.get('q');
  if (urlParams.get('state')) els.state.value = urlParams.get('state');
  if (urlParams.get('category')) els.category.value = urlParams.get('category');
  if (urlParams.get('type')) els.type.value = urlParams.get('type');
  if (urlParams.get('sort')) els.sort.value = urlParams.get('sort');

  function buildQuery(page) {
    const params = new URLSearchParams({
      q: els.search.value.trim(),
      state: els.state.value,
      category: els.category.value,
      type: els.type.value,
      sort: els.sort.value,
      page: page,
    });
    return params.toString();
  }

  function foodCardHtml(f) {
    const heartClass = f.is_favorite ? 'solid saved' : 'regular';
    const badgeMap = {
      veg: ['Veg', 'badge-veg'],
      'non-veg': ['Non-Veg', 'badge-nonveg'],
      egg: ['Egg', 'badge-egg'],
      vegan: ['Vegan', 'badge-vegan'],
    };
    const [label, cls] = badgeMap[f.food_type] || ['Veg', 'badge-veg'];
    return `
      <article class="card food-card">
        <div class="thumb">
          <a href="${f.detail_url}" aria-label="${escapeHtml(f.name)}">
            <img src="${f.image_url}" alt="${escapeHtml(f.name)}" loading="lazy" onerror="this.src='${baseUrl}assets/images/food-placeholder.svg'">
          </a>
          <button class="save-btn ${f.is_favorite ? 'saved' : ''}" data-food-id="${f.food_id}" aria-label="Save to favorites">
            <i class="fa-${f.is_favorite ? 'solid' : 'regular'} fa-heart"></i>
          </button>
        </div>
        <div class="body">
          <h4><a href="${f.detail_url}">${escapeHtml(f.name)}</a></h4>
          <span class="food-badge ${cls}"><i class="dot"></i>${label}</span>
          <p style="font-size:0.85rem;margin:0;">${escapeHtml(truncate(f.short_description || '', 80))}</p>
          <div class="meta-row">
            <span class="loc"><i class="fa-solid fa-location-dot"></i> ${escapeHtml(f.state_name || 'India')}</span>
            <span>⭐ ${parseFloat(f.avg_rating).toFixed(1)} (${f.review_count})</span>
          </div>
        </div>
      </article>
    `;
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }
  function truncate(str, n) {
    return str.length > n ? str.slice(0, n) + '…' : str;
  }

  async function fetchFoods() {
    if (!state.append) {
      grid.innerHTML = Array(8).fill('<div class="card skeleton" style="height:280px;"></div>').join('');
      meta.textContent = 'Loading dishes…';
    }
    loadMoreBtn.disabled = true;

    try {
      const res = await fetch(`${baseUrl}api/foods.php?${buildQuery(state.page)}`);
      const data = await res.json();

      if (data.status !== 'success') {
        meta.textContent = 'Something went wrong loading dishes.';
        return;
      }

      const html = data.foods.map(foodCardHtml).join('');
      if (state.append) {
        grid.insertAdjacentHTML('beforeend', html);
      } else {
        grid.innerHTML = html || '<p class="muted" style="grid-column:1/-1;text-align:center;padding:2rem;">No dishes match your filters. Try adjusting them.</p>';
      }

      meta.textContent = `${data.total} dish${data.total === 1 ? '' : 'es'} found`;
      loadMoreBtn.style.display = data.has_more ? 'inline-flex' : 'none';
      loadMoreBtn.disabled = false;

      if (window.initFavoriteButtons) window.initFavoriteButtons();
      else rebindFavoriteButtons();
    } catch (err) {
      meta.textContent = 'Could not load dishes. Please check your connection.';
    }
  }

  // Fallback local rebind in case main.js's initFavoriteButtons isn't globally exposed
  function rebindFavoriteButtons() {
    document.querySelectorAll('.save-btn[data-food-id]').forEach(btn => {
      if (btn.dataset.bound) return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', async (e) => {
        e.preventDefault();
        const foodId = btn.dataset.foodId;
        const isSaved = btn.classList.contains('saved');
        const action = isSaved ? 'remove' : 'add';
        const res = await fetch(`${baseUrl}api/favorite.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `food_id=${foodId}&action=${action}`,
        });
        const data = await res.json();
        if (data.status === 'unauthenticated') {
          showToast('Please log in to save dishes.', 'error');
          setTimeout(() => (window.location.href = baseUrl + 'pages/login.php'), 900);
          return;
        }
        if (data.status === 'success') {
          btn.classList.toggle('saved', data.saved);
          btn.innerHTML = data.saved ? '<i class="fa-solid fa-heart"></i>' : '<i class="fa-regular fa-heart"></i>';
          showToast(data.saved ? 'Saved to favorites' : 'Removed from favorites', 'success');
        }
      });
    });
  }

  function resetAndFetch() {
    state.page = 1;
    state.append = false;
    fetchFoods();
  }

  els.search.addEventListener('input', debounce(resetAndFetch, 350));
  [els.state, els.category, els.type, els.sort].forEach(el => el.addEventListener('change', resetAndFetch));

  loadMoreBtn.addEventListener('click', () => {
    state.page += 1;
    state.append = true;
    fetchFoods();
  });

  resetAndFetch();
})();
