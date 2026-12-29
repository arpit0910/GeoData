(() => {
  const pinRecords = { '302001': { city: 'Jaipur', state: 'Rajasthan' }, '400001': { city: 'Mumbai', state: 'Maharashtra' } };
  const ifscRecords = { SBIN0000691: { bank: 'State Bank of India', label: 'Branch', value: 'New Delhi Main Branch' }, HDFC0000001: { bank: 'HDFC Bank', label: 'City', value: 'Mumbai' } };
  const updatePin = (value) => {
    const record = pinRecords[value];
    if (!record) return false;
    document.querySelector('#hero-pin').value = value;
    document.querySelector('#hero-city').textContent = record.city;
    document.querySelector('#hero-region').textContent = record.state + ' · India';
    document.querySelector('#chapter-city').textContent = record.city;
    document.querySelector('#chapter-region').textContent = record.state + ' · ' + value;
    document.querySelector('#json-city').textContent = record.city;
    document.querySelectorAll('[data-pin]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.pin === value)));
    return true;
  };
  document.querySelector('#hero-pin-submit').addEventListener('click', () => {
    const input = document.querySelector('#hero-pin');
    if (!updatePin(input.value.trim())) {
      input.setAttribute('aria-invalid', 'true');
      input.setCustomValidity('Choose sample PIN 302001 or 400001');
      input.reportValidity();
    } else {
      input.removeAttribute('aria-invalid');
      input.setCustomValidity('');
    }
  });
  document.querySelector('#hero-pin').addEventListener('input', (event) => {
    event.currentTarget.removeAttribute('aria-invalid');
    event.currentTarget.setCustomValidity('');
  });
  document.querySelectorAll('[data-pin]').forEach((button) => button.addEventListener('click', () => updatePin(button.dataset.pin)));
  document.querySelectorAll('[data-ifsc]').forEach((button) => button.addEventListener('click', () => {
    const record = ifscRecords[button.dataset.ifsc];
    if (!record) return;
    document.querySelector('#ifsc-code').textContent = button.dataset.ifsc;
    document.querySelector('#bank-name').textContent = record.bank;
    document.querySelector('#branch-label').textContent = record.label;
    document.querySelector('#branch-name').textContent = record.value;
    document.querySelectorAll('[data-ifsc]').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
  }));
  document.querySelectorAll('[data-variant]').forEach((button) => button.addEventListener('click', () => {
    const network = button.dataset.variant === 'network';
    const hero = document.querySelector('.hero');
    hero.classList.toggle('hero-network', network);
    document.querySelectorAll('[data-variant]').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
    document.querySelector('#hero-title').textContent = network ? 'Indian location and financial data, ready to connect.' : 'A better checkout can start with six digits.';
    document.querySelector('.hero-sub').textContent = network
      ? 'Connect address lookups, bank branch references and market data to the products people use every day.'
      : 'Turn an Indian PIN code into a useful locality suggestion. Then connect the next step with banking and market data APIs built for your product.';
    document.querySelector('.hero-note').textContent = network
      ? 'Examples use public sample records from the API catalogue.'
      : 'Examples use public sample records. Your app still confirms the customer’s street address.';
    document.querySelector('.lookup-window').hidden = network;
  }));
  const menu = document.querySelector('.menu-toggle');
  menu.addEventListener('click', () => {
    const open = menu.getAttribute('aria-expanded') !== 'true';
    menu.setAttribute('aria-expanded', String(open));
    document.querySelector('#primary-nav').classList.toggle('open', open);
  });
  document.querySelectorAll('#primary-nav a').forEach((link) => link.addEventListener('click', () => {
    menu.setAttribute('aria-expanded', 'false');
    document.querySelector('#primary-nav').classList.remove('open');
  }));
  const nodes = { pin: document.querySelector('.node-pin'), ifsc: document.querySelector('.node-ifsc'), market: document.querySelector('.node-market') };
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      const visible = entries.filter((entry) => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
      if (!visible) return;
      const active = visible.target.dataset.chapter;
      Object.entries(nodes).forEach(([key, node]) => node.classList.toggle('active', key === active));
      document.querySelector('.journey').style.setProperty('--rail-progress', (18 + ['pin', 'ifsc', 'market'].indexOf(active) * 30) + '%');
    }, { rootMargin: '-20% 0px -48% 0px', threshold: [0, .15, .35, .6] });
    document.querySelectorAll('[data-chapter]').forEach((chapter) => observer.observe(chapter));
  }
})();
