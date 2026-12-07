/* ALOMaster.com — admin panel scripts (no dependencies) */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const L = ['az', 'en'].includes(document.documentElement.lang) ? document.documentElement.lang : 'ru';
  const T = {
    saved: { ru: 'Порядок сохранён', az: 'Sıra yadda saxlanıldı', en: 'Order saved' },
    copied: { ru: 'Скопировано', az: 'Kopyalandı', en: 'Copied' },
    error: { ru: 'Ошибка. Обновите страницу.', az: 'Xəta. Səhifəni yeniləyin.', en: 'Error. Reload the page.' },
    orders: { ru: 'заказов', az: 'sifariş', en: 'orders' },
  };
  const tr = (ru, az, en) => (L === 'az' ? az : L === 'en' ? en : ru);
  const csrf = $('meta[name=csrf]')?.content || '';

  const toast = msg => {
    const t = $('#toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(t._h);
    t._h = setTimeout(() => t.classList.remove('show'), 2200);
  };

  /* sidebar (mobile) */
  document.addEventListener('click', e => {
    if (e.target.closest('[data-open-sidebar]')) document.body.classList.add('sb-open');
    if (e.target.closest('[data-close-sidebar]')) document.body.classList.remove('sb-open');
  });

  /* clickable table rows */
  document.addEventListener('click', e => {
    const tr = e.target.closest('tr[data-href]');
    if (!tr || e.target.closest('a,button,input,select,textarea,form,label')) return;
    if (e.ctrlKey || e.metaKey) window.open(tr.dataset.href, '_blank');
    else location.href = tr.dataset.href;
  });

  /* confirmations */
  document.addEventListener('submit', e => {
    const f = e.target.closest('[data-confirm]');
    if (f && !confirm(f.dataset.confirm)) { e.preventDefault(); e.stopImmediatePropagation(); }
  }, true);

  /* success alerts fade out */
  $$('.alert-success[data-autohide]').forEach(a => setTimeout(() => { a.style.transition = 'opacity .4s'; a.style.opacity = '0'; setTimeout(() => a.remove(), 400); }, 4500));

  /* language tabs: switch every multilingual pane inside the same form/card */
  const scopeOf = el => el.closest('form') || el.closest('.card') || document;
  const markEmpty = scope => {
    $$('.lang-tabs', scope).forEach(tabs => $$('[data-lang-tab]', tabs).forEach(b => {
      const lang = b.dataset.langTab;
      if (lang === 'az') return;
      const empty = $$(`.ml-pane[data-lang="${lang}"]`, scope).some(p => {
        const inp = $('input,textarea', p);
        const az = inp && $(`[name="${inp.name.replace(/(_|\[)(en|ru)(\]?)$/, '$1az$3')}"]`, scope);
        return inp && !inp.value.trim() && az && az.value.trim();
      });
      b.classList.toggle('empty', empty);
    }));
  };
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-lang-tab]');
    if (!b) return;
    const scope = scopeOf(b), lang = b.dataset.langTab;
    $$('[data-lang-tab]', scope).forEach(x => x.classList.toggle('on', x.dataset.langTab === lang));
    $$('.ml-pane', scope).forEach(p => { p.hidden = p.dataset.lang !== lang; });
    $$('.ml-pane:not([hidden]) [data-autosize]', scope).forEach(autosize);
  });
  $$('form').forEach(markEmpty);
  document.addEventListener('input', e => { if (e.target.closest('.ml-pane')) markEmpty(scopeOf(e.target)); });

  /* image preview */
  document.addEventListener('change', e => {
    const inp = e.target.closest('[data-image-input]');
    if (!inp || !inp.files[0]) return;
    const box = inp.closest('.img-box')?.querySelector('[data-preview]');
    if (box) box.innerHTML = `<img src="${URL.createObjectURL(inp.files[0])}" alt="">`;
    inp.closest('.pg-photo')?.classList.add('is-new'); // page form: mark the card until it is saved
  });

  /* unsaved changes warning */
  $$('form[data-dirty]').forEach(f => {
    let dirty = false;
    f.addEventListener('input', () => { dirty = true; });
    f.addEventListener('change', () => { dirty = true; });
    f.addEventListener('submit', () => { dirty = false; });
    window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  });

  /* "waiting" status shows the reason field */
  $$('[data-status-select]').forEach(sel => {
    const box = $('[data-wait-box]', sel.closest('form'));
    const sync = () => { if (box) box.hidden = sel.value !== 'waiting'; };
    sel.addEventListener('change', sync);
    sync();
  });

  /* copy to clipboard */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-copy]');
    if (!b) return;
    const inp = $(b.dataset.copy);
    if (!inp) return;
    inp.select();
    (navigator.clipboard ? navigator.clipboard.writeText(inp.value) : Promise.resolve(document.execCommand('copy'))).then(() => toast(T.copied[L]));
  });

  /* show / hide password */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-toggle-pass]');
    if (!b) return;
    const inp = b.parentElement.querySelector('input');
    inp.type = inp.type === 'password' ? 'text' : 'password';
  });

  /* settings tabs */
  $$('form[data-tabs]').forEach(f => {
    const show = name => {
      if (!$(`[data-pane="${name}"]`, f)) return;
      $$('[data-tab]', f).forEach(a => a.classList.toggle('on', a.dataset.tab === name));
      $$('[data-pane]', f).forEach(p => { p.hidden = p.dataset.pane !== name; });
      const hid = $('[data-tab-input]', f);
      if (hid) hid.value = name;
    };
    f.addEventListener('click', e => {
      const a = e.target.closest('[data-tab]');
      if (!a) return;
      e.preventDefault();
      show(a.dataset.tab);
      history.replaceState(null, '', '#' + a.dataset.tab);
    });
    if (location.hash) show(location.hash.slice(1));
  });

  /* textarea auto height */
  const autosize = t => { if (!t.offsetParent) return; t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight + 2, 480) + 'px'; };
  $$('[data-autosize]').forEach(autosize);
  document.addEventListener('input', e => { if (e.target.matches('[data-autosize]')) autosize(e.target); });

  /* page forms: AZ on the left, the language picked in the header on the right (kept while the tab is open).
     If the form came back with an error in a language that is not shown, that language opens. */
  const LG = $$('[data-lg-set]').map(b => b.dataset.lgSet);
  if (LG.length && $('.lang[data-lg]')) {
    const KEEP = 'alm-lg2';
    const setLang = l => {
      if (!LG.includes(l)) l = LG[0];
      document.documentElement.dataset.lg = l;
      $$('[data-lg-set]').forEach(b => b.setAttribute('aria-pressed', b.dataset.lgSet === l ? 'true' : 'false'));
      try { sessionStorage.setItem(KEEP, l); } catch (err) { /* private mode: not remembered */ }
      $$(`.lang[data-lg="${l}"] [data-autosize]`).forEach(autosize);
    };
    let first = '';
    try { first = sessionStorage.getItem(KEEP) || ''; } catch (err) { /* nothing */ }
    const bad = $('.lang.is-bad:not([data-lg="az"])');
    setLang(bad ? bad.dataset.lg : first);
    document.addEventListener('click', e => { const b = e.target.closest('[data-lg-set]'); if (b) setLang(b.dataset.lgSet); });
  }

  /* copy a text (picture address) */
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-copy-text]');
    if (!b) return;
    const txt = b.dataset.copyText;
    const done = () => toast(T.copied[L]);
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(txt).then(done, () => {});
    else {
      const ta = document.createElement('textarea');
      ta.value = txt; ta.style.position = 'fixed'; ta.style.opacity = '0';
      document.body.appendChild(ta); ta.select();
      try { document.execCommand('copy'); done(); } catch (err) { /* nothing */ }
      ta.remove();
    }
  });

  /* file drop zone: shows how many files are chosen */
  $$('[data-drop]').forEach(z => {
    const inp = $('input[type=file]', z), lbl = $('[data-drop-label]', z), orig = lbl.textContent;
    const max = +inp.dataset.maxFiles || 20;
    const show = () => {
      const n = inp.files.length;
      z.classList.toggle('has-files', n > 0);
      lbl.textContent = !n ? orig : n === 1 ? inp.files[0].name : tr(`Выбрано файлов: ${n}`, `${n} fayl seçilib`, `${n} files selected`) + (n > max ? tr(` — загрузятся только первые ${max}`, ` — yalnız ilk ${max} yüklənəcək`, ` — only the first ${max} will be uploaded`) : '');
    };
    inp.addEventListener('change', show);
    ['dragenter', 'dragover'].forEach(ev => z.addEventListener(ev, () => z.classList.add('is-over')));
    ['dragleave', 'drop'].forEach(ev => z.addEventListener(ev, () => z.classList.remove('is-over')));
  });

  /* SMTP encryption changes the port when it still has a standard value */
  $$('[data-port-for]').forEach(sel => {
    const port = $(`[name="${sel.dataset.portFor}"]`, sel.form);
    const std = { ssl: '465', tls: '587', none: '25' };
    sel.addEventListener('change', () => { if (port && (!port.value || Object.values(std).includes(port.value))) port.value = std[sel.value] || port.value; });
  });

  /* length counter of SEO fields: longer than the norm is cut by search engines. An empty field counts the text the site puts itself. */
  $$('[data-count]').forEach(el => {
    const max = +el.dataset.count || 0;
    const out = document.createElement('span');
    out.className = 'count';
    el.after(out);
    const update = () => {
      const own = el.value.trim().length, n = own || (el.placeholder || '').length;
      const txt = tr(`${n} из ${max} знаков`, `${n} / ${max} simvol`, `${n} of ${max} characters`);
      out.textContent = own || !n ? txt : txt + tr(' — текст сайта', ' — saytın mətni', ' — site text');
      out.classList.toggle('is-long', n > max);
    };
    el.addEventListener('input', update);
    update();
  });

  /* drag & drop sorting */
  $$('.sortable').forEach(list => {
    let dragged = null;
    list.addEventListener('dragstart', e => {
      dragged = e.target.closest('.sort-row');
      if (!dragged) return;
      dragged.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
      e.dataTransfer.setData('text/plain', dragged.dataset.id);
    });
    list.addEventListener('dragover', e => {
      e.preventDefault();
      const over = e.target.closest('.sort-row');
      $$('.drop-target', list).forEach(x => x.classList.remove('drop-target'));
      if (over && over !== dragged) over.classList.add('drop-target');
    });
    list.addEventListener('drop', e => {
      e.preventDefault();
      const over = e.target.closest('.sort-row');
      if (over && dragged && over !== dragged) {
        const rect = over.getBoundingClientRect();
        over.parentNode.insertBefore(dragged, e.clientY > rect.top + rect.height / 2 ? over.nextSibling : over);
        save();
      }
    });
    list.addEventListener('dragend', () => {
      dragged?.classList.remove('dragging');
      $$('.drop-target', list).forEach(x => x.classList.remove('drop-target'));
      dragged = null;
    });
    const save = () => fetch(list.dataset.sortUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ ids: $$('.sort-row', list).map(r => +r.dataset.id) }),
    }).then(r => r.ok ? r.json() : Promise.reject()).then(() => toast(T.saved[L])).catch(() => toast(T.error[L]));
  });

  /* customer autocomplete in the order form */
  const idInput = $('[data-customer-id]');
  $$('[data-ac]').forEach(inp => {
    const list = inp.closest('.ac-wrap').querySelector('.ac-list');
    let timer, items = [], active = -1;
    const close = () => { list.hidden = true; active = -1; };
    const pick = c => {
      $('[name=customer_name]').value = c.name;
      $('[name=customer_phone]').value = c.phone;
      const em = $('[name=customer_email]'), lg = $('[name=customer_lang]');
      if (em) em.value = c.email || '';
      if (lg && c.lang) lg.value = c.lang;
      if (idInput) idInput.value = c.id;
      close();
    };
    const render = () => {
      if (!items.length) return close();
      list.innerHTML = '';
      items.forEach((c, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = i === active ? 'on' : '';
        b.innerHTML = '<span><b></b><br><small></small></span><small></small>';
        b.querySelector('b').textContent = c.name || '—';
        b.querySelector('span small').textContent = c.phone;
        b.lastChild.textContent = c.orders + ' ' + T.orders[L];
        b.addEventListener('mousedown', ev => { ev.preventDefault(); pick(c); });
        list.appendChild(b);
      });
      list.hidden = false;
    };
    inp.addEventListener('input', () => {
      if (idInput && inp.dataset.ac === 'phone') idInput.value = '';
      clearTimeout(timer);
      const q = inp.value.trim();
      if (q.length < 2) return close();
      timer = setTimeout(() => fetch('index.php?section=customers&action=search&q=' + encodeURIComponent(q))
        .then(r => r.json()).then(j => { items = j.items || []; active = -1; render(); }).catch(close), 220);
    });
    inp.addEventListener('keydown', e => {
      if (list.hidden) return;
      if (e.key === 'ArrowDown') { active = Math.min(items.length - 1, active + 1); render(); e.preventDefault(); }
      else if (e.key === 'ArrowUp') { active = Math.max(0, active - 1); render(); e.preventDefault(); }
      else if (e.key === 'Enter' && active >= 0) { pick(items[active]); e.preventDefault(); }
      else if (e.key === 'Escape') close();
    });
    inp.addEventListener('blur', () => setTimeout(close, 150));
  });
})();
