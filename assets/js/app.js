document.querySelectorAll('.category-tree li').forEach((item) => {
  if (item.querySelector('ul')) {
    item.classList.add('has-children');
  }
});

document.querySelectorAll('.sidebar-group').forEach((group) => {
  const button = group.querySelector('.sidebar-link');
  button?.addEventListener('click', () => {
    document.querySelectorAll('.sidebar-group').forEach((other) => {
      if (other !== group) {
        other.classList.remove('is-open');
        other.querySelector('.sidebar-link')?.setAttribute('aria-expanded', 'false');
      }
    });
    const isOpen = group.classList.toggle('is-open');
    button.setAttribute('aria-expanded', String(isOpen));
  });
});

document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
  document.body.classList.toggle('sidebar-visible');
});

const mapFrame = document.querySelector('#depokMap');
const mapItems = Array.from(document.querySelectorAll('.location-item'));
const mapFilters = Array.from(document.querySelectorAll('.map-filter-chip'));
const mapSearch = document.querySelector('#mapLocationSearch');
const mapCount = document.querySelector('#mapLocationCount');
const mapEmpty = document.querySelector('#mapLocationEmpty');
const mapFilterNotice = document.querySelector('#mapFilterNotice');
let activeMapCategory = '';

function focusMapLocation(item) {
  if (!item || !mapFrame) {
    return;
  }

  const lat = item.dataset.lat;
  const lng = item.dataset.lng;
  const delta = 0.028;
  const bbox = [
    Number(lng) - delta,
    Number(lat) - delta,
    Number(lng) + delta,
    Number(lat) + delta,
  ].join(',');

  mapFrame.src = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat},${lng}`;
  mapItems.forEach((other) => other.classList.remove('active'));
  item.classList.add('active');
  item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
}

function updateMapList() {
  const query = (mapSearch?.value || '').trim().toLowerCase();
  if (!activeMapCategory) {
    if (mapCount) mapCount.textContent = `0 lokasi ditampilkan`;
    if (mapEmpty) mapEmpty.hidden = true;
    if (mapFilterNotice) mapFilterNotice.hidden = false;
    mapItems.forEach((item) => { item.hidden = true; });
    return;
  }
  if (mapFilterNotice) mapFilterNotice.hidden = true;
  let visible = 0;
  let firstVisible = null;

  mapItems.forEach((item) => {
    const matchesCategory = !activeMapCategory || item.dataset.category === activeMapCategory;
    const matchesSearch = !query || (item.dataset.name || '').includes(query);
    const show = matchesCategory && matchesSearch;

    item.hidden = !show;
    if (show) {
      visible += 1;
      if (!firstVisible) {
        firstVisible = item;
      }
    }
  });

  if (mapCount) {
    mapCount.textContent = `${visible} lokasi ditampilkan`;
  }
  if (mapEmpty) {
    mapEmpty.hidden = visible > 0;
  }

  const activeItem = mapItems.find((item) => item.classList.contains('active') && !item.hidden);
  if (activeItem) {
    focusMapLocation(activeItem);
  } else if (firstVisible) {
    focusMapLocation(firstVisible);
  }
}

mapItems.forEach((item) => {
  item.addEventListener('click', () => focusMapLocation(item));
  item.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      focusMapLocation(item);
    }
  });
});

mapFilters.forEach((chip) => {
  chip.addEventListener('click', () => {
    activeMapCategory = chip.dataset.category || '';
    mapFilters.forEach((other) => {
      const isActive = other === chip;
      other.classList.toggle('active', isActive);
      other.setAttribute('aria-selected', String(isActive));
    });
    if (mapFilterNotice) mapFilterNotice.hidden = true;
    updateMapList();
  });
});

mapSearch?.addEventListener('input', updateMapList);

// MODAL PENUTUPAN (COMPLAINT SUCCESS MODAL)
document.querySelectorAll('[data-modal-close]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const modal = btn.closest('.modal-overlay');
    if (modal) {
      modal.classList.remove('is-open');
    }
  });
});

document.querySelectorAll('.modal-overlay').forEach((modal) => {
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.remove('is-open');
    }
  });
});

