/* ALOMaster.com — public site scripts (no dependencies). */
(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const T = window.ALM || {};

  /* sticky header shadow */
  const header = $('#header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', scrollY > 10);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* mobile menu: a full-screen panel (#mnav) opened by the burger */
  const mnav = $('#mnav');
  const burger = $('#burger');
  if (mnav && burger) {
    const panel = $('.mnav-panel', mnav);
    const lang = $('.mlang', mnav);
    const isOpen = () => mnav.classList.contains('open');
    const setOpen = open => {
      if (open === isOpen()) return;
      mnav.classList.toggle('open', open);
      mnav.inert = !open;
      document.body.classList.toggle('menu-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) $('.mnav-close', mnav).focus({ preventScroll: true });
      else {
        if (lang) lang.open = false;
        if (mnav.contains(document.activeElement)) burger.focus({ preventScroll: true });
      }
    };
    burger.addEventListener('click', () => setOpen(true));
    $$('[data-close-menu]', mnav).forEach(b => b.addEventListener('click', () => setOpen(false)));
    // links close the menu (the price link then opens its dialog)
    $$('.mnav-links a, .mnav-foot a', mnav).forEach(a => a.addEventListener('click', () => setOpen(false)));
    // a click on the dark area next to the panel (tablets)
    mnav.addEventListener('click', e => { if (!panel.contains(e.target)) setOpen(false); });
    if (lang) document.addEventListener('click', e => { if (lang.open && !lang.contains(e.target)) lang.open = false; });
    document.addEventListener('keydown', e => {
      if (e.key !== 'Escape' || !isOpen()) return;
      if (lang && lang.open) { lang.open = false; $('summary', lang).focus(); } else setOpen(false);
    });
    matchMedia('(min-width:1200px)').addEventListener?.('change', ev => { if (ev.matches) setOpen(false); });
  }

  /* toast */
  const toast = $('#toast');
  const showToast = (msg, err = false) => {
    if (!toast || !msg) return;
    toast.textContent = msg;
    toast.classList.toggle('toast-err', err);
    toast.classList.add('show');
    clearTimeout(showToast.t);
    showToast.t = setTimeout(() => toast.classList.remove('show'), 4200);
  };
  if (toast && toast.dataset.msg) {
    setTimeout(() => showToast(toast.dataset.msg, toast.classList.contains('toast-err')), 300);
  }
  // drop ?sorgu=… from the address bar so a refresh does not repeat the message
  if (/[?&]sorgu=/.test(location.search) && history.replaceState) {
    const u = new URL(location.href);
    u.searchParams.delete('sorgu');
    history.replaceState(null, '', u.pathname + u.search + u.hash);
  }

  /* hero slider */
  const hero = $('[data-slider]');
  if (hero) {
    const texts = $$('.slide-t', hero);
    const imgs = $$('.slide-img', hero);
    const navEl = $('.hero-nav', hero);
    const dots = navEl ? $$('button', navEl) : [];
    const DUR = 6000;
    let cur = 0, timer, paused = false;
    if (navEl) navEl.style.setProperty('--dur', DUR + 'ms');
    const go = i => {
      if (!texts.length) return;
      cur = (i + texts.length) % texts.length;
      texts.forEach((t, k) => { t.classList.toggle('is-active', k === cur); t.setAttribute('aria-hidden', k === cur ? 'false' : 'true'); });
      imgs.forEach((t, k) => {
        if (k === cur && t.dataset.src) { t.src = t.dataset.src; t.removeAttribute('data-src'); }
        t.classList.toggle('is-active', k === cur);
      });
      dots.forEach((d, k) => {
        d.classList.remove('is-active');
        d.classList.toggle('done', k < cur);
        d.setAttribute('aria-current', k === cur ? 'true' : 'false');
        void d.offsetWidth;
        if (k === cur) d.classList.add('is-active');
      });
      schedule();
    };
    const schedule = () => {
      clearTimeout(timer);
      if (!paused && texts.length > 1) timer = setTimeout(() => go(cur + 1), DUR);
    };
    const pause = p => {
      paused = p;
      navEl && navEl.classList.toggle('paused', p);
      if (p) clearTimeout(timer); else go(cur);
    };
    dots.forEach((d, k) => d.addEventListener('click', () => go(k)));
    document.addEventListener('visibilitychange', () => pause(document.hidden));
    // swipe on the picture
    const frame = $('.media-frame', hero);
    if (frame && texts.length > 1) {
      let x0 = null;
      frame.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
      frame.addEventListener('touchend', e => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 40) go(cur + (dx < 0 ? 1 : -1));
        x0 = null;
      });
    }
    // load the other slide pictures once the page is ready
    addEventListener('load', () => imgs.forEach(img => { if (img.dataset.src) { img.src = img.dataset.src; img.removeAttribute('data-src'); } }));
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) paused = true;
    go(0);
  }

  /* partner logos: endless strip */
  $$('[data-marquee]').forEach(el => {
    const clone = n => { const c = n.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.tabIndex = -1; return c; };
    const orig = [...el.children];
    if (!orig.length) return;
    for (let i = 0; el.scrollWidth < innerWidth + 200 && i < 12; i++) orig.forEach(n => el.appendChild(clone(n)));
    [...el.children].forEach(n => el.appendChild(clone(n)));
  });

  /* Cloudflare Turnstile on the price forms (when it is switched on in the admin).
     A widget is drawn the first time its form is visible: inline forms at once, the dialog when it opens. */
  const tsDraw = box => {
    if (!T.ts || !window.turnstile || box.dataset.wid || !box.offsetParent) return;
    box.dataset.wid = window.turnstile.render(box, { sitekey: T.ts, theme: 'light' });
  };
  const tsReset = form => {
    const box = $('[data-ts]', form);
    if (box && box.dataset.wid && window.turnstile) window.turnstile.reset(box.dataset.wid);
  };
  T.tsDraw = () => $$('[data-ts]').forEach(tsDraw);
  if (T.tsOn || window.turnstile) T.tsDraw();

  /* price request dialog */
  const modal = $('#priceModal');
  const canDialog = modal && typeof modal.showModal === 'function';
  if (canDialog) {
    $$('[data-open-price]').forEach(b => b.addEventListener('click', e => {
      e.preventDefault();
      const form = $('form', modal);
      const svc = b.dataset.service;
      const problem = form && form.elements.problem;
      if (svc && problem && !problem.value.trim()) problem.value = svc;
      modal.showModal();
      const ts = $('[data-ts]', modal);
      if (ts) tsDraw(ts);
      const first = form && [...form.elements].find(f => f.name && f.type !== 'hidden' && !f.closest('.hp') && !f.value);
      first && setTimeout(() => first.focus(), 50);
    }));
    $('[data-close]', modal)?.addEventListener('click', () => modal.close());
    modal.addEventListener('click', e => { if (e.target === modal) modal.close(); });
  }

  /* price request forms: send without reloading the page */
  $$('form[data-ajax-form]').forEach(form => {
    const alertBox = $('.form-alert', form);
    const btn = $('button[type=submit]', form);
    const label = btn && $('span', btn);
    const setAlert = (msg, ok) => {
      if (!alertBox) return;
      alertBox.innerHTML = '';
      if (!msg) return;
      const div = document.createElement('div');
      div.className = 'alert ' + (ok ? 'alert-ok' : 'alert-err');
      div.innerHTML = '<svg class="ico" aria-hidden="true"><use href="#' + (ok ? 'i-ok' : 'i-alert') + '"/></svg><span></span>';
      div.lastChild.textContent = msg;
      alertBox.appendChild(div);
    };
    form.addEventListener('submit', async e => {
      if (!window.fetch || !window.FormData) return; // plain form post
      e.preventDefault();
      if (btn.disabled) return;
      const original = label ? label.textContent : '';
      btn.disabled = true;
      if (label) label.textContent = T.sending || '…';
      setAlert('');
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (res.ok && data.ok) {
          form.reset();
          const dlg = form.closest('dialog');
          if (dlg) { dlg.close(); showToast(data.message); }
          else setAlert(data.message, true);
        } else {
          setAlert(data.message || T.netErr, false);
        }
      } catch (err) {
        setAlert(T.netErr, false);
      } finally {
        btn.disabled = false;
        if (label) label.textContent = original;
        tsReset(form); // a Turnstile answer is good for one sending only
      }
    });
  });

  /* tracking forms: shake when the code is empty */
  $$('form[data-track-form]').forEach(f => f.addEventListener('submit', e => {
    const code = f.elements.kod;
    if (code && !code.value.trim()) {
      e.preventDefault();
      f.classList.remove('shake'); void f.offsetWidth; f.classList.add('shake');
      code.focus();
    }
  }));

  /* services page: highlight the service in view */
  const side = $('[data-spy]');
  if (side && 'IntersectionObserver' in window) {
    const links = $$('a[href*="#"]', side);
    const byId = new Map(links.map(a => [decodeURIComponent(a.hash.slice(1)), a]));
    const spy = new IntersectionObserver(entries => entries.forEach(en => {
      if (!en.isIntersecting) return;
      links.forEach(a => a.classList.remove('on'));
      const a = byId.get(en.target.id);
      if (a) {
        a.classList.add('on');
        const nav = a.parentElement;
        if (nav.scrollWidth > nav.clientWidth) nav.scrollTo({ left: a.offsetLeft - 8, behavior: 'smooth' });
      }
    }), { rootMargin: '-30% 0px -60% 0px' });
    byId.forEach((a, id) => { const el = document.getElementById(id); el && spy.observe(el); });
  }

  /* reveal on scroll */
  const items = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (!en.isIntersecting) return;
      const el = en.target;
      el.classList.add('in');
      io.unobserve(el);
      // afterwards the element gets its own hover transitions back
      setTimeout(() => { el.classList.remove('reveal', 'in'); el.style.transitionDelay = ''; }, 1100);
    }), { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    items.forEach((el, i) => { el.style.transitionDelay = (i % 4) * 60 + 'ms'; io.observe(el); });
  } else {
    items.forEach(el => el.classList.add('in'));
  }
})();
