(() => {
    const section = document.querySelector('#api-motion');
    if (!section) return;

    const toggle = section.querySelector('.motion-toggle');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const groups = section.querySelectorAll('.motion-group');
    let paused = false;

    // A second identical set completes the loop. Keep a single keyboard stop per link.
    for (const group of groups) {
        const copy = group.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        for (const link of copy.querySelectorAll('a')) link.tabIndex = -1;
        group.after(copy);
    }

    function update() {
        section.classList.toggle('rolling', !paused && !reduced.matches);
        toggle.hidden = reduced.matches;
        toggle.querySelector('span').textContent = paused ? 'Play motion' : 'Pause motion';
    }
    toggle.addEventListener('click', () => {
        paused = !paused;
        update();
    });
    section.addEventListener('focusin', event => {
        if (event.target.matches('.motion-group a:focus-visible')) {
            paused = true;
            update();
            event.target.scrollIntoView({block: 'nearest', inline: 'nearest'});
        }
    });
    reduced.addEventListener('change', update);
    update();
})();
