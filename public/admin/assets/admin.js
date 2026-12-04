/* ALOMaster.com — admin panel scripts (no dependencies) */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const L = document.documentElement.lang === 'az' ? 'az' : 'ru';
  const T = {
    saved: { ru: 'Порядок сохранён', az: 'Sıra yadda saxlanıldı' },
    copied: { ru: 'Скопировано', az: 'Kopyalandı' },
    error: { ru: 'Ошибка. Обновите страницу.', az: 'Xəta. Səhifəni yeniləyin.' },
    orders: { ru: 'заказов', az: 'sifariş' },
  };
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
