const header = document.querySelector('.site-header');
const main = document.querySelector('main');

if (main && !main.id) {
  main.id = 'main-content';
}

if (!document.querySelector('.skip-link')) {
  const skipLink = document.createElement('a');
  skipLink.className = 'skip-link';
  skipLink.href = '#main-content';
  skipLink.textContent = 'Skip to main content';
  document.body.prepend(skipLink);
}
const mobileToggle = document.querySelector('.mobile-toggle');
const mobilePanel = document.querySelector('.mobile-panel');
const revealItems = document.querySelectorAll('.reveal');

document.querySelectorAll('.hero, .page-hero').forEach((hero) => {
  if (hero.querySelector('.ambient-3d')) {
    return;
  }

  const scene = document.createElement('div');
  scene.className = 'ambient-3d';
  scene.setAttribute('aria-hidden', 'true');
  scene.innerHTML = `
    <span class="ambient-top-left" aria-hidden="true">
      <span class="ambient-top-core"></span>
      <span class="ambient-top-ring ambient-top-ring-one"></span>
      <span class="ambient-top-ring ambient-top-ring-two"></span>
    </span>
    <span class="ambient-orb ambient-orb-one"></span>
    <span class="ambient-orb ambient-orb-two"></span>
    <span class="ambient-orb ambient-orb-three"></span>
    <span class="ambient-grid-plane"></span>
  `;
  hero.prepend(scene);

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return;
  }

  hero.addEventListener('pointermove', (event) => {
    const bounds = hero.getBoundingClientRect();
    const x = ((event.clientX - bounds.left) / bounds.width - 0.5) * 2;
    const y = ((event.clientY - bounds.top) / bounds.height - 0.5) * 2;

    scene.style.setProperty('--scene-x', `${(-y * 2).toFixed(2)}deg`);
    scene.style.setProperty('--scene-y', `${(x * 2).toFixed(2)}deg`);
  });

  hero.addEventListener('pointerleave', () => {
    scene.style.setProperty('--scene-x', '0deg');
    scene.style.setProperty('--scene-y', '0deg');
  });
});

if (header) {
  const setHeaderState = () => {
    if (window.scrollY > 10) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  setHeaderState();
  window.addEventListener('scroll', setHeaderState);
}

if (mobileToggle && mobilePanel) {
  mobileToggle.addEventListener('click', () => {
    const isOpen = header.classList.toggle('open');
    mobileToggle.setAttribute('aria-expanded', String(isOpen));
  });

  mobilePanel.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      header.classList.remove('open');
      mobileToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

const prefersReducedMotion =
  typeof window.matchMedia === 'function' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let revealObserver;

const observeRevealItems = (container = document) => {
  const items = container.querySelectorAll('.reveal:not(.visible)');

  if (!('IntersectionObserver' in window) || prefersReducedMotion) {
    items.forEach((item) => item.classList.add('visible'));
    return;
  }

  if (!revealObserver) {
    revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
  }

  items.forEach((item) => revealObserver.observe(item));
};

observeRevealItems();

const loadPortfolioPage = async (url, updateHistory) => {
  const response = await fetch(url, {
    headers: {
      Accept: 'text/html',
      'X-Requested-With': 'XMLHttpRequest',
    },
  });

  if (!response.ok) {
    throw new Error(`Portfolio navigation failed with status ${response.status}.`);
  }

  const documentFragment = new DOMParser().parseFromString(await response.text(), 'text/html');
  const currentFilters = document.querySelector('[data-portfolio-filters]');
  const currentGrid = document.querySelector('[data-portfolio-grid]');
  const currentPagination = document.querySelector('[data-portfolio-pagination]');
  const currentStatus = document.querySelector('[data-portfolio-status]');
  const currentHeading = document.querySelector('#portfolio-results-heading');
  const nextFilters = documentFragment.querySelector('[data-portfolio-filters]');
  const nextGrid = documentFragment.querySelector('[data-portfolio-grid]');
  const nextPagination = documentFragment.querySelector('[data-portfolio-pagination]');
  const nextStatus = documentFragment.querySelector('[data-portfolio-status]');
  const nextHeading = documentFragment.querySelector('#portfolio-results-heading');

  if (
    !currentFilters ||
    !currentGrid ||
    !currentPagination ||
    !currentStatus ||
    !currentHeading ||
    !nextFilters ||
    !nextGrid ||
    !nextPagination ||
    !nextStatus ||
    !nextHeading
  ) {
    throw new Error('The portfolio response did not contain the expected results sections.');
  }

  currentFilters.replaceWith(nextFilters);
  currentGrid.replaceWith(nextGrid);
  currentPagination.replaceWith(nextPagination);
  currentStatus.replaceWith(nextStatus);
  currentHeading.replaceWith(nextHeading);

  if (updateHistory) {
    window.history.pushState({}, '', url);
  }

  observeRevealItems(nextGrid);
  document.querySelector('#portfolio-results-heading')?.focus({ preventScroll: true });
};

document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) {
    return;
  }

  const link = event.target.closest('[data-portfolio-link], [data-portfolio-pagination] a');

  if (
    !link ||
    event.defaultPrevented ||
    event.button !== 0 ||
    event.metaKey ||
    event.ctrlKey ||
    event.shiftKey ||
    event.altKey ||
    link.origin !== window.location.origin
  ) {
    return;
  }

  event.preventDefault();
  loadPortfolioPage(link.href, true).catch((error) => {
    console.error('Unable to update the portfolio without navigating.', error);
    window.location.assign(link.href);
  });
});

window.addEventListener('popstate', () => {
  if (!document.querySelector('[data-portfolio-grid]')) {
    return;
  }

  loadPortfolioPage(window.location.href, false).catch((error) => {
    console.error('Unable to restore the portfolio history state.', error);
    window.location.reload();
  });
});
