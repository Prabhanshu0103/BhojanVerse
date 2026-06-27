/* =========================================================
   BhojanVerse — search.js
   AJAX live search for hero input (and reusable for listing page)
   ========================================================= */

(function () {
  const input = document.getElementById('heroSearchInput');
  const dropdown = document.getElementById('heroSearchDropdown');
  if (!input || !dropdown) return;

  const baseUrl = document.querySelector('meta[name="bv-base-url"]')?.content || '/';

  async function runSearch(query) {
    if (query.length < 2) {
      dropdown.classList.remove('show');
      dropdown.innerHTML = '';
      return;
    }
    try {
      const res = await fetch(`${baseUrl}api/search.php?q=${encodeURIComponent(query)}&limit=6`);
      const data = await res.json();
      renderResults(data.results || []);
    } catch (err) {
      dropdown.innerHTML = '<div class="sd-empty">Search failed. Please try again.</div>';
      dropdown.classList.add('show');
    }
  }

  function renderResults(results) {
    if (!results.length) {
      dropdown.innerHTML = '<div class="sd-empty">No dishes found. Try another keyword.</div>';
      dropdown.classList.add('show');
      return;
    }
    dropdown.innerHTML = results.map(r => `
      <a href="${r.detail_url}">
        <img src="${r.image_url}" alt="${escapeHtml(r.name)}" onerror="this.src='${baseUrl}assets/images/food-placeholder.svg'">
        <div>
          <div class="sd-name">${escapeHtml(r.name)}</div>
          <div class="sd-meta">${escapeHtml(r.state_name || 'India')} · ⭐ ${parseFloat(r.avg_rating).toFixed(1)}</div>
        </div>
      </a>
    `).join('');
    dropdown.classList.add('show');
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }

  input.addEventListener('input', debounce((e) => runSearch(e.target.value.trim()), 280));
  input.addEventListener('search-submit', () => {
    const q = input.value.trim();
    if (q) window.location.href = `${baseUrl}pages/foods.php?q=${encodeURIComponent(q)}`;
  });
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      const q = input.value.trim();
      if (q) window.location.href = `${baseUrl}pages/foods.php?q=${encodeURIComponent(q)}`;
    }
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target) && e.target !== input) {
      dropdown.classList.remove('show');
    }
  });
})();
