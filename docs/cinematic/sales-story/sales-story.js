(() => {
  const nav = document.querySelector('[data-ss-nav]');
  const menuButton = nav?.querySelector('.ss-menu-button');

  const closeMenu = () => {
    if (!nav || !menuButton) return;
    nav.dataset.open = 'false';
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Open main navigation');
  };

  menuButton?.addEventListener('click', () => {
    const open = nav.dataset.open !== 'true';
    nav.dataset.open = String(open);
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Close main navigation' : 'Open main navigation');
  });

  nav?.addEventListener('click', (event) => {
    if (event.target.closest('a')) closeMenu();
  });

  document.addEventListener('click', (event) => {
    if (nav && !nav.contains(event.target)) closeMenu();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && nav?.dataset.open === 'true') {
      closeMenu();
      menuButton.focus();
    }
  });

  const mobile = window.matchMedia('(max-width: 760px)');
  mobile.addEventListener('change', closeMenu);

  const story = document.querySelector('[data-story]');
  if (!story) return;

  const chapters = [...story.querySelectorAll('[data-story-chapter]')];
  const visuals = [...story.querySelectorAll('[data-story-visual]')];
  if (!chapters.length || !visuals.length) return;

  const showScene = (scene) => {
    for (const visual of visuals) {
      visual.classList.toggle('is-active', visual.dataset.storyVisual === scene);
    }
    for (const chapter of chapters) {
      chapter.classList.toggle('is-active', chapter.dataset.storyChapter === scene);
    }
  };

  if (!window.gsap || !window.ScrollTrigger) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reducedMotion) {
    window.gsap.fromTo('.ss-hero-copy', { opacity: 0, y: 14 }, {
      opacity: 1,
      y: 0,
      duration: 0.62,
      ease: 'power2.out',
      clearProps: 'transform,opacity',
    });
  }

  window.gsap.registerPlugin(window.ScrollTrigger);

  let chapterCenters = [];
  const measure = () => {
    chapterCenters = chapters.map((chapter) => chapter.getBoundingClientRect().top + window.scrollY + Math.min(chapter.offsetHeight * 0.32, 150));
  };

  const update = () => {
    const focusLine = window.scrollY + Math.min(window.innerHeight * 0.47, 390);
    let active = 0;
    for (let index = 0; index < chapterCenters.length; index += 1) {
      if (focusLine >= chapterCenters[index]) active = index;
    }
    showScene(chapters[active].dataset.storyChapter);
  };

  window.ScrollTrigger.create({
    trigger: story,
    start: 'top top',
    end: 'bottom bottom',
    invalidateOnRefresh: true,
    onRefresh: () => {
      measure();
      update();
    },
    onUpdate: update,
  });

  window.addEventListener('load', () => window.ScrollTrigger.refresh(), { once: true });
})();
