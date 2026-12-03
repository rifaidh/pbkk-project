(() => {
  const cards = Array.from(document.querySelectorAll('[data-event-card]'));
  const filters = Array.from(document.querySelectorAll('[data-event-filter]'));
  const searchInputs = Array.from(document.querySelectorAll('[data-event-search]'));
  const resultCount = document.getElementById('event-results');
  const emptyState = document.getElementById('event-empty');

  if (cards.length === 0 || filters.length === 0 || searchInputs.length === 0) {
    return;
  }

  let activeCategory = 'all';

  const updateEvents = () => {
    const query = searchInputs[0].value.trim().toLocaleLowerCase();
    let visibleCount = 0;

    cards.forEach((card) => {
      const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
      const matchesSearch = card.dataset.search.includes(query);
      const isVisible = matchesCategory && matchesSearch;

      card.hidden = !isVisible;
      visibleCount += isVisible ? 1 : 0;
    });

    resultCount.textContent = `Menampilkan ${visibleCount} dari ${cards.length} acara`;
    emptyState.hidden = visibleCount > 0;
  };

  filters.forEach((filter) => {
    filter.addEventListener('click', () => {
      activeCategory = filter.dataset.eventFilter;

      filters.forEach((button) => {
        const isActive = button === filter;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-pressed', String(isActive));
      });

      updateEvents();
    });
  });

  searchInputs.forEach((input) => {
    input.addEventListener('input', () => {
      searchInputs.forEach((otherInput) => {
        if (otherInput !== input) {
          otherInput.value = input.value;
        }
      });

      updateEvents();
    });
  });

  updateEvents();
})();
