/* Skinstitute theme — interactions and animations.
   Works without GSAP too: every animation only enhances content that is already visible. */
(() => {
  'use strict';

  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasGsap = !!(window.gsap && window.ScrollTrigger);

  /* ---------- Toast ---------- */
  const toastEl = $('[data-toast]');
  let toastTimer;
  const toast = (msg) => {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('is-visible'), 4200);
  };

  /* ---------- Smooth scroll ---------- */
  let lenis = null;
  if (window.Lenis && !calm) {
    lenis = new Lenis({ lerp: 0.1, smoothWheel: true });
    if (hasGsap) {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((t) => lenis.raf(t * 1000));
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
  }
  const scrollTo = (target) => {
    if (lenis) lenis.scrollTo(target, { offset: -90 });
    else (typeof target === 'number' ? window.scrollTo({ top: target, behavior: calm ? 'auto' : 'smooth' }) : target.scrollIntoView({ behavior: calm ? 'auto' : 'smooth' }));
  };
  $$('a[href^="#"]').forEach((a) => a.addEventListener('click', (e) => {
    const id = a.getAttribute('href');
    if (id.length < 2) return;
    const el = document.getElementById(id.slice(1));
    if (!el) return;
    e.preventDefault();
    scrollTo(el);
  }));

  /* ---------- Header dropdowns (Skin, Hair, Laser) ---------- */
  // Mouse: opens on hover. Touch and keyboard: opens on tap or Enter.
  // Closes on mouse leave, Esc, a click outside, or when focus leaves it.
  const drops = $$('[data-drop]');
  const setDrop = (d, open) => {
    d.classList.toggle('is-open', open);
    const b = $('[data-drop-toggle]', d);
    b && b.setAttribute('aria-expanded', String(open));
    if (!open) delete d.dataset.hover;
  };
  const closeDrops = (except) => drops.forEach((d) => { if (d !== except && d.classList.contains('is-open')) setDrop(d, false); });
  drops.forEach((d) => {
    const btn = $('[data-drop-toggle]', d);
    let timer;
    d.addEventListener('pointerenter', (e) => {
      if (e.pointerType !== 'mouse') return;
      clearTimeout(timer);
      closeDrops(d);
      d.dataset.hover = '1';
      setDrop(d, true);
    });
    d.addEventListener('pointerleave', (e) => {
      if (e.pointerType !== 'mouse') return;
      timer = setTimeout(() => setDrop(d, false), 180);
    });
    btn && btn.addEventListener('click', () => {
      if (d.dataset.hover && d.classList.contains('is-open')) return; // already open from the mouse
      const open = !d.classList.contains('is-open');
      closeDrops(d);
      setDrop(d, open);
    });
    d.addEventListener('focusout', (e) => { if (!d.contains(e.relatedTarget)) setDrop(d, false); });
  });
  if (drops.length) {
    document.addEventListener('click', (e) => { if (!e.target.closest('[data-drop]')) closeDrops(); });
    addEventListener('keydown', (e) => {
      if (e.key !== 'Escape') return;
      const open = drops.find((d) => d.classList.contains('is-open'));
      if (open) { setDrop(open, false); $('[data-drop-toggle]', open).focus(); }
    });
  }

  /* ---------- Header ---------- */
  const header = $('[data-header]');
  const toTop = $('[data-to-top]');
  let lastY = 0;
  const onScroll = () => {
    const y = window.scrollY;
    if (header) {
      header.classList.toggle('is-scrolled', y > 40);
      const goingDown = y > lastY + 2 && y > 320;
      const goingUp = y < lastY - 2;
      if (!document.body.classList.contains('menu-open')) {
        if (goingDown) { header.classList.add('is-hidden'); closeDrops(); }
        else if (goingUp || y < 320) header.classList.remove('is-hidden');
      }
    }
    if (toTop) toTop.classList.toggle('is-visible', y > 900);
    lastY = y;
  };
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', () => scrollTo(0));

  /* ---------- Mobile menu ---------- */
  const menu = $('[data-menu]');
  const toggle = $('[data-menu-toggle]');
  const setMenu = (open) => {
    if (!menu || !toggle) return;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.querySelector('.sr-only').textContent = open ? 'Close menu' : 'Open menu';
    document.body.classList.toggle('menu-open', open);
    header && header.classList.remove('is-hidden');
    if (open) {
      menu.hidden = false;
      lenis && lenis.stop();
      if (hasGsap && !calm) {
        gsap.fromTo(menu, { clipPath: 'circle(0% at 100% 0%)' }, { clipPath: 'circle(150% at 100% 0%)', duration: 0.7, ease: 'power3.inOut' });
        gsap.from($$('.mobile-menu__nav > a, .mm-group__toggle, .mobile-menu__foot > *', menu), { y: 40, opacity: 0, stagger: 0.05, duration: 0.6, delay: 0.2, ease: 'power3.out' });
      }
      const first = $('.mobile-menu__nav a, .mobile-menu__nav button', menu);
      first && setTimeout(() => first.focus(), 50);
    } else {
      lenis && lenis.start();
      const done = () => { menu.hidden = true; mmGroups.forEach((g) => setGroup(g, false)); };
      if (hasGsap && !calm) gsap.to(menu, { clipPath: 'circle(0% at 100% 0%)', duration: 0.5, ease: 'power3.inOut', onComplete: done });
      else done();
    }
  };
  if (toggle) toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && document.body.classList.contains('menu-open')) { setMenu(false); toggle.focus(); } });
  menu && $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));

  /* Mobile menu: Skin, Hair and Laser open their list of pages, one at a time */
  function setGroup(g, open) {
    const b = $('[data-mm-toggle]', g);
    const list = $('[data-mm-list]', g);
    b && b.setAttribute('aria-expanded', String(open));
    if (list) list.hidden = !open;
  }
  const mmGroups = $$('[data-mm-group]');
  mmGroups.forEach((g) => {
    const b = $('[data-mm-toggle]', g);
    b && b.addEventListener('click', () => {
      const open = b.getAttribute('aria-expanded') !== 'true';
      const switching = mmGroups.some((o) => o !== g && $('[data-mm-toggle]', o).getAttribute('aria-expanded') === 'true');
      mmGroups.forEach((o) => { if (o !== g) setGroup(o, false); });
      setGroup(g, open);
      if (!open || !menu) return;
      // Scroll the menu only as far as needed, keeping the title below the logo bar
      if (switching) menu.scrollTop = 0;
      const line = parseFloat(getComputedStyle(menu).paddingTop) || 0;
      const box = g.getBoundingClientRect();
      const over = box.bottom - (innerHeight - 16);
      let by = 0;
      if (box.top < line) by = box.top - line;
      else if (over > 0) by = Math.min(over, box.top - line);
      if (by) menu.scrollBy({ top: by, behavior: calm ? 'auto' : 'smooth' });
    });
  });

  /* ---------- Split headings into words ---------- */
  const splitWords = (el) => {
    const walk = (node) => {
      [...node.childNodes].forEach((child) => {
        if (child.nodeType === 3) {
          const parts = child.textContent.split(/(\s+)/);
          const frag = document.createDocumentFragment();
          parts.forEach((p) => {
            if (!p) return;
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(' ')); return; }
            const w = document.createElement('span');
            w.className = 'split-w';
            const i = document.createElement('span');
            i.textContent = p;
            w.appendChild(i);
            frag.appendChild(w);
          });
          child.replaceWith(frag);
        } else if (child.nodeType === 1 && !child.classList.contains('split-w')) {
          walk(child);
        }
      });
    };
    walk(el);
    return $$('.split-w > span', el);
  };

  /* ---------- Count up ---------- */
  const fmt = (n) => Math.round(n).toLocaleString('en-IN');
  const countUp = (el) => {
    const end = parseFloat(el.dataset.count);
    if (!isFinite(end) || calm) { el.textContent = fmt(end); return; }
    const obj = { v: 0 };
    if (hasGsap) gsap.to(obj, { v: end, duration: 1.8, ease: 'power2.out', onUpdate: () => { el.textContent = fmt(obj.v); } });
    else el.textContent = fmt(end);
  };

  /* ---------- GSAP animations ---------- */
  if (hasGsap && !calm) {
    gsap.registerPlugin(ScrollTrigger);
    document.documentElement.classList.add('has-motion');

    const root = document.documentElement;

    // About Us: the entrance photo opens out from the centre, then its address box slides up
    const entrance = $('.ab-entrance');
    if (entrance) {
      const pic = $('img', entrance);
      const box = $('.td-spec', entrance);
      // The clip is drawn from one number (1 = small centre shape, 0 = fully open)
      const shape = { v: 1 };
      const draw = () => { const t = shape.v; entrance.style.clipPath = 'inset(' + 24 * t + '% ' + 32 * t + '% ' + 24 * t + '% ' + 32 * t + '% round ' + 40 * t + 'px)'; };
      draw();
      gsap.set(pic, { scale: 1.3 });
      if (box) gsap.set(box, { opacity: 0, y: 36 });
      const open = gsap.timeline({ delay: 0.45 });
      open.to(shape, { v: 0, duration: 1.5, ease: 'power3.inOut', onUpdate: draw, onComplete: () => { entrance.style.clipPath = ''; } })
        .to(pic, { scale: 1, duration: 1.8, ease: 'power3.out' }, 0);
      if (box) open.to(box, { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out', clearProps: 'transform' }, '>-0.15');
    }

    // Home hero: opening sequence (photo, then title sharpens, then details, then buttons)
    const heroImg = $('[data-hero-img]');
    const frame = $('.hero__frame');
    if (frame && root.classList.contains('intro')) {
      const titleLines = $$('[data-intro="title"]');
      const details = $$('[data-intro="details"]');
      const actions = $$('[data-intro="actions"]');
      const chips = $$('[data-intro="chips"]');
      gsap.set(heroImg, { opacity: 0, scale: 1.06 });
      gsap.set(titleLines, { opacity: 0, filter: 'blur(14px)' });
      gsap.set([...details, ...actions, ...chips], { opacity: 0, y: 14 });
      root.classList.remove('intro');
      const tl = gsap.timeline({ defaults: { ease: 'power2.out' } });
      tl.to(heroImg, { opacity: 1, duration: 0.45, ease: 'power1.out' }, 0.3)
        .to(heroImg, { scale: 1, duration: 1.6, ease: 'power3.out' }, 0.3)
        .to(titleLines, { opacity: 1, filter: 'blur(0px)', duration: 0.6, stagger: 0.08, clearProps: 'filter' }, 0.6)
        .to(details, { opacity: 1, y: 0, duration: 0.5, stagger: 0.04 }, 1.0)
        .to(actions, { opacity: 1, y: 0, duration: 0.5 }, 1.3)
        .to(chips, { opacity: 1, y: 0, duration: 0.5 }, 1.4);
    } else {
      root.classList.remove('intro');
    }
    if (frame) {
      // Hero card shrinks inward as you scroll past it
      gsap.to(frame, { scale: 0.88, borderRadius: 64, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
      if (heroImg) gsap.to(heroImg, { yPercent: 10, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
    }

    // Headings that rise word by word (photo pills grow in with them)
    $$('[data-split]').forEach((el) => {
      const words = splitWords(el);
      const st = { trigger: el, start: 'top 85%' };
      gsap.from(words, { yPercent: 110, duration: 1.1, stagger: 0.035, ease: 'power4.out', scrollTrigger: st });
      const pills = $$('.h-pill', el);
      if (pills.length) gsap.from(pills, { scale: 0.3, opacity: 0, duration: 0.9, delay: 0.25, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    });

    // Big statement headings: words go from pale to full colour as you scroll
    $$('[data-scrub]').forEach((el) => {
      splitWords(el);
      const parts = $$('.split-w > span, .h-pill', el);
      gsap.fromTo(parts, { opacity: 0.16 }, { opacity: 1, ease: 'none', stagger: 0.1, scrollTrigger: { trigger: el, start: 'top 82%', end: 'bottom 45%', scrub: 0.6 } });
    });

    // Fade-up blocks
    $$('[data-reveal]').forEach((el) => {
      gsap.fromTo(el, { y: 50, opacity: 0 }, { y: 0, opacity: 1, duration: 1.1, ease: 'power3.out', clearProps: 'transform', scrollTrigger: { trigger: el, start: 'top 88%' } });
    });
    $$('[data-reveal-group]').forEach((group) => {
      // fromTo with fixed end values: cards with a CSS transform transition would
      // otherwise be measured mid-transition and stay pushed down.
      gsap.fromTo($$('[data-reveal-item]', group), { y: 50, opacity: 0 }, { y: 0, opacity: 1, duration: 1, stagger: 0.1, ease: 'power3.out', clearProps: 'transform', scrollTrigger: { trigger: group, start: 'top 85%' } });
    });

    // Parallax images
    $$('[data-parallax]').forEach((fig) => {
      const img = $('img', fig) || fig;
      const amt = parseFloat(fig.dataset.parallax) || 0.1;
      gsap.fromTo(img, { yPercent: -amt * 50 }, { yPercent: amt * 50, ease: 'none', scrollTrigger: { trigger: fig, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    // Cards that scale in slightly
    $$('.t-card, .post-card, .case-card').forEach((card) => {
      gsap.fromTo(card, { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.9, ease: 'power3.out', clearProps: 'transform', scrollTrigger: { trigger: card, start: 'top 92%' } });
    });

    // Footer word
    const word = $('.site-footer__word');
    // Triggered by the whole footer, so it always plays even though the word sits at the very bottom of the page.
    if (word) gsap.fromTo(word, { yPercent: 60, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 1.4, ease: 'power3.out', scrollTrigger: { trigger: word.closest('footer') || word, start: 'top 85%', once: true } });

    // Counters on scroll
    $$('[data-count]').forEach((el) => {
      el.textContent = '0';
      ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: () => countUp(el) });
    });

    addEventListener('load', () => ScrollTrigger.refresh());
  } else {
    document.documentElement.classList.remove('intro');
  }

  /* ---------- "What we treat" list ---------- */
  $$('[data-treat]').forEach((wrap) => {
    const items = $$('[data-treat-item]', wrap);
    const imgs = $$('[data-treat-img]', wrap);
    const open = (idx) => {
      items.forEach((it, i) => {
        const on = i === idx;
        it.classList.toggle('is-open', on);
        $('[data-treat-head]', it).setAttribute('aria-expanded', String(on));
      });
      imgs.forEach((im, i) => im.classList.toggle('is-active', i === idx));
    };
    items.forEach((it, i) => {
      $('[data-treat-head]', it).addEventListener('click', () => open(i));
      it.addEventListener('mouseenter', () => { if (matchMedia('(hover: hover) and (min-width: 992px)').matches) open(i); });
    });
  });

  /* ---------- Before / after sliders ---------- */
  $$('[data-ba]').forEach((ba) => {
    const range = $('.ba__range', ba);
    const set = (v) => ba.style.setProperty('--pos', v + '%');
    range.addEventListener('input', () => set(range.value));
    set(range.value);
  });

  /* ---------- Tabs ---------- */
  $$('[data-tabs]').forEach((tabs) => {
    const list = $$('[role="tab"]', tabs);
    const select = (tab) => {
      list.forEach((t) => {
        const on = t === tab;
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        const panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.hidden = !on;
      });
      if (hasGsap) ScrollTrigger.refresh();
    };
    list.forEach((t, i) => {
      t.addEventListener('click', () => select(t));
      t.addEventListener('keydown', (e) => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        const next = list[(i + (e.key === 'ArrowRight' ? 1 : -1) + list.length) % list.length];
        next.focus(); select(next);
      });
    });
  });

  /* ---------- Accordions ---------- */
  $$('[data-accordion]').forEach((acc) => {
    $$('.accordion__btn', acc).forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.accordion__item');
        const willOpen = !item.classList.contains('is-open');
        $$('.accordion__item', acc).forEach((it) => {
          it.classList.remove('is-open');
          $('.accordion__btn', it).setAttribute('aria-expanded', 'false');
        });
        if (willOpen) { item.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true'); }
        if (hasGsap) setTimeout(() => ScrollTrigger.refresh(), 500);
      });
    });
  });

  /* ---------- Filters (treatments, results, blog) ---------- */
  // A list with data-per-page also gets numbered pages, which follow the active filter.
  // The page number is kept in the address (?page=2) so Refresh and Back return to it.
  $$('[data-filter]').forEach((group) => {
    const target = document.getElementById(group.dataset.filter);
    if (!target) return;
    const btns = $$('[data-filter-value]', group);
    const items = $$('[data-cat]', target);
    const empty = $('[data-empty]', target.parentElement);
    const per = parseInt(target.dataset.perPage || '0', 10);
    const pager = per ? $('[data-pager]', target.parentElement) : null;
    let matched = items;
    let cur = 1;
    const narrow = window.matchMedia('(max-width: 575px)');

    const setParam = (key, val) => {
      const u = new URL(location.href);
      if (val === null) u.searchParams.delete(key); else u.searchParams.set(key, val);
      history.replaceState(null, '', u);
    };

    const pageBtn = (label, page, opts = {}) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'pager__btn' + (opts.cls ? ' ' + opts.cls : '');
      b.innerHTML = label;
      b.setAttribute('aria-label', opts.aria || 'Page ' + page);
      if (opts.current) b.setAttribute('aria-current', 'page');
      if (opts.disabled) b.disabled = true;
      else b.addEventListener('click', () => go(page, true));
      return b;
    };

    const buildPager = (pages) => {
      if (!pager) return;
      pager.replaceChildren();
      pager.hidden = pages <= 1;
      if (pages <= 1) return;
      const arrowL = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>';
      const arrowR = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';
      pager.append(pageBtn(arrowL + '<span>Prev</span>', cur - 1, { cls: 'pager__step', aria: 'Previous page', disabled: cur === 1 }));
      const span = narrow.matches ? 0 : 1; // phones show fewer page numbers
      let last = 0;
      for (let n = 1; n <= pages; n++) {
        const edge = n === 1 || n === pages;
        if (!edge && Math.abs(n - cur) > span) continue;
        if (n - last > 1) {
          const dots = document.createElement('span');
          dots.className = 'pager__dots';
          dots.textContent = '…';
          dots.setAttribute('aria-hidden', 'true');
          pager.append(dots);
        }
        pager.append(pageBtn(String(n), n, { current: n === cur }));
        last = n;
      }
      pager.append(pageBtn('<span>Next</span>' + arrowR, cur + 1, { cls: 'pager__step', aria: 'Next page', disabled: cur === pages }));
    };

    const show = () => {
      const pages = per ? Math.max(1, Math.ceil(matched.length / per)) : 1;
      cur = Math.min(Math.max(1, cur), pages);
      const from = (cur - 1) * per;
      items.forEach((it) => { it.hidden = true; });
      matched.forEach((it, i) => { it.hidden = per ? i < from || i >= from + per : false; });
      if (empty) empty.hidden = matched.length > 0;
      buildPager(pages);
      if (hasGsap && !calm) {
        gsap.fromTo(matched.filter((i) => !i.hidden), { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, stagger: 0.04, ease: 'power3.out' });
        ScrollTrigger.refresh();
      }
    };

    const go = (page, user) => {
      cur = page;
      show();
      if (!user) return;
      setParam('page', cur > 1 ? String(cur) : null);
      scrollTo(group);
      const focusBtn = pager && $('[aria-current="page"]', pager);
      focusBtn && focusBtn.focus({ preventScroll: true });
    };

    const apply = (val, push) => {
      btns.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.filterValue === val)));
      matched = items.filter((it) => val === 'all' || it.dataset.cat.split(' ').includes(val));
      if (push) {
        cur = 1;
        if (per) setParam('page', null);
        if (group.dataset.filterParam) setParam(group.dataset.filterParam, val === 'all' ? null : val);
      }
      show();
    };

    btns.forEach((b) => b.addEventListener('click', () => apply(b.dataset.filterValue, true)));
    if (pager) narrow.addEventListener('change', () => buildPager(Math.max(1, Math.ceil(matched.length / per))));
    const params = new URL(location.href).searchParams;
    const initial = group.dataset.filterParam && params.get(group.dataset.filterParam);
    if (per) cur = parseInt(params.get('page') || '1', 10) || 1;
    if (initial && btns.some((b) => b.dataset.filterValue === initial)) apply(initial, false);
    else if (per) show();
  });

  /* ---------- Form validation helpers ---------- */
  const validateField = (input) => {
    const field = input.closest('.field');
    if (!field) return input.checkValidity();
    const err = $('.field__error', field);
    let msg = '';
    if (!input.checkValidity()) {
      if (input.validity.valueMissing) msg = 'Please fill this in.';
      else if (input.validity.typeMismatch && input.type === 'email') msg = 'Please enter a valid email address.';
      else if (input.validity.patternMismatch) msg = input.dataset.patternMsg || 'Please check this.';
      else if (input.validity.rangeUnderflow && input.type === 'date') msg = 'Please pick today or a later date.';
      else msg = 'Please check this.';
    }
    field.classList.toggle('is-invalid', !!msg);
    if (err) err.textContent = msg;
    return !msg;
  };
  const validateAll = (root) => {
    const fields = $$('input, select, textarea', root).filter((i) => i.type !== 'radio' && i.type !== 'hidden');
    let ok = true;
    fields.forEach((f) => { if (!validateField(f)) ok = false; });
    const radios = [...new Set($$('input[type="radio"][required]', root).map((r) => r.name))];
    radios.forEach((name) => {
      if (!$(`input[name="${CSS.escape(name)}"]:checked`, root)) {
        ok = false;
        const box = $(`[data-radio-error="${CSS.escape(name)}"]`, root);
        if (box) box.textContent = 'Please choose one option.';
      } else {
        const box = $(`[data-radio-error="${CSS.escape(name)}"]`, root);
        if (box) box.textContent = '';
      }
    });
    if (!ok) { const bad = $('.is-invalid input, .is-invalid select, .is-invalid textarea', root); bad && bad.focus(); }
    return ok;
  };
  $$('.field input, .field select, .field textarea').forEach((i) => i.addEventListener('blur', () => { if (i.value) validateField(i); }));

  /* Small one-field forms (call back, newsletter). Backend comes in the next phase. */
  $$('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = $('input', form);
      const msg = $('.form-msg', form);
      if (!input.checkValidity() || (input.type === 'tel' && input.value.replace(/\D/g, '').length < 10)) {
        msg.className = 'form-msg is-error';
        msg.textContent = input.type === 'email' ? 'Please enter a valid email address.' : 'Please enter a 10-digit phone number.';
        input.focus();
        return;
      }
      msg.className = 'form-msg is-ok';
      msg.textContent = input.type === 'email' ? 'Thank you. You are on the list.' : 'Thank you. The clinic will call you back soon.';
      form.reset();
    });
  });

  /* Full forms (contact). */
  $$('[data-form]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!validateAll(form)) return;
      const done = $('[data-form-done]', form.parentElement);
      if (done) { form.hidden = true; done.hidden = false; done.focus(); }
      else toast('Thank you. Your message is ready to send once the form is connected.');
      form.reset();
    });
  });

  /* ---------- Booking form: live "Your booking" box ---------- */
  $$('[data-booking]').forEach((form) => {
    const sum = $('[data-summary]');
    const val = (name) => { const el = form.elements[name]; return el ? el.value.trim() : ''; };
    const short = (t) => { const one = t.replace(/\s+/g, ' '); if (one.length <= 60) return one; const cut = one.slice(0, 60); return cut.slice(0, cut.lastIndexOf(' ') > 30 ? cut.lastIndexOf(' ') : 60) + '...'; };
    const updateSummary = () => {
      if (!sum) return;
      const date = val('date');
      const map = {
        name: val('name'),
        phone: val('phone'),
        email: val('email'),
        date: date ? (() => { const d = new Date(date + 'T00:00'); const f = (o) => d.toLocaleDateString('en-IN', o); return `${f({ weekday: 'short' })}, ${d.getDate()} ${f({ month: 'short' })} ${d.getFullYear()}`; })() : '',
        message: short(val('message')),
      };
      Object.entries(map).forEach(([k, v]) => { const dd = $(`[data-sum="${k}"]`, sum); if (dd) { dd.textContent = v || 'Not added yet'; dd.classList.toggle('is-empty', !v); } });
    };
    form.addEventListener('input', updateSummary);
    form.addEventListener('change', updateSummary);
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!validateAll(form)) return;
      const done = $('[data-booking-done]');
      if (done) {
        form.hidden = true;
        const h = $('h2', form.parentElement); if (h && h !== $('h2', done)) h.hidden = true;
        done.hidden = false;
        const nm = $('[data-done-name]', done);
        if (nm) nm.textContent = val('name').split(' ')[0] || 'there';
        done.focus();
        scrollTo(done);
      }
    });
    updateSummary();
  });

  /* ---------- Patient stories: white review cards slide on phones, pause on hover or touch ---------- */
  $$('[data-review-slider]').forEach((track) => {
    const phone = matchMedia('(max-width: 767px)');
    const cards = $$('.n-review:not(.n-review--rose)', track);
    const dotsWrap = track.parentElement.querySelector('[data-review-dots]');
    if (cards.length < 2) return;
    let index = 0, paused = false, visible = false, resumeT = 0, raf = 0;
    const dots = cards.map((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', `Show review ${i + 1} of ${cards.length}`);
      b.addEventListener('click', () => go(i));
      if (dotsWrap) dotsWrap.appendChild(b);
      return b;
    });
    const target = (c) => c.offsetLeft - (track.clientWidth - c.offsetWidth) / 2;
    const mark = () => dots.forEach((d, i) => d.setAttribute('aria-current', i === index ? 'true' : 'false'));
    const go = (i) => {
      index = (i + cards.length) % cards.length;
      track.scrollTo({ left: target(cards[index]), behavior: calm ? 'auto' : 'smooth' });
      mark();
    };
    track.addEventListener('scroll', () => {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        const mid = track.scrollLeft + track.clientWidth / 2;
        let best = 0, dist = Infinity;
        cards.forEach((c, i) => { const d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - mid); if (d < dist) { dist = d; best = i; } });
        if (best !== index) { index = best; mark(); }
      });
    }, { passive: true });
    const hold = () => { paused = true; clearTimeout(resumeT); };
    const release = (ms) => { clearTimeout(resumeT); resumeT = setTimeout(() => { paused = false; }, ms); };
    track.addEventListener('mouseenter', hold);
    track.addEventListener('mouseleave', () => release(0));
    track.addEventListener('touchstart', hold, { passive: true });
    track.addEventListener('touchend', () => release(2500), { passive: true });
    track.addEventListener('touchcancel', () => release(2500), { passive: true });
    track.addEventListener('focusin', hold);
    track.addEventListener('focusout', () => release(0));
    if (dotsWrap) { dotsWrap.addEventListener('mouseenter', hold); dotsWrap.addEventListener('mouseleave', () => release(0)); }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => { visible = e.isIntersecting; }, { threshold: 0.3 }).observe(track);
    } else { visible = true; }
    mark();
    if (!calm) setInterval(() => { if (phone.matches && visible && !paused && !document.hidden) go(index + 1); }, 3500);
  });

  /* ---------- Home gallery slider: whole photos, auto slide, pause on hover ---------- */
  $$('[data-gallery]').forEach((g) => {
    const vp = $('.n-gal__viewport', g);
    const track = $('.n-gal__track', g);
    const items = $$('.n-gal__item', g);
    const bar = $('.n-gal__bar span', g);
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let i = 0, timer = null, hold = false, seen = false;
    const per = () => parseInt(getComputedStyle(g).getPropertyValue('--per'), 10) || 1;
    const last = () => Math.max(0, items.length - per());
    const go = (to) => {
      const m = last();
      i = to > m ? 0 : to < 0 ? m : to;
      const step = items.length > 1 ? items[1].offsetLeft - items[0].offsetLeft : 0;
      track.style.transform = 'translateX(' + (-i * step) + 'px)';
      if (bar) bar.style.width = Math.min(100, (i + per()) / items.length * 100) + '%';
      items.forEach((it, k) => {
        const on = k >= i && k < i + per();
        it.setAttribute('aria-hidden', String(!on));
        const b = $('button', it); if (b) b.tabIndex = on ? 0 : -1;
      });
    };
    const stop = () => { if (timer) clearInterval(timer); timer = null; };
    const start = () => { stop(); if (!reduce && !hold && seen && last() > 0) timer = setInterval(() => go(i + 1), 3500); };
    $('[data-gal-prev]', g).addEventListener('click', () => { go(i - 1); start(); });
    $('[data-gal-next]', g).addEventListener('click', () => { go(i + 1); start(); });
    g.addEventListener('mouseenter', () => { hold = true; stop(); });
    g.addEventListener('mouseleave', () => { hold = false; start(); });
    g.addEventListener('focusin', () => { hold = true; stop(); });
    g.addEventListener('focusout', (e) => { if (!g.contains(e.relatedTarget)) { hold = false; start(); } });
    let x0 = null, moved = false;
    vp.addEventListener('pointerdown', (e) => { x0 = e.clientX; moved = false; });
    vp.addEventListener('pointerup', (e) => {
      if (x0 === null) return;
      const dx = e.clientX - x0; x0 = null;
      if (Math.abs(dx) > 40) { moved = true; go(i + (dx < 0 ? 1 : -1)); start(); }
    });
    vp.addEventListener('pointercancel', () => { x0 = null; });
    vp.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    let rz = null;
    addEventListener('resize', () => { clearTimeout(rz); rz = setTimeout(() => go(Math.min(i, last())), 120); });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([en]) => { seen = en.isIntersecting; if (seen) start(); else stop(); }, { threshold: 0.3 }).observe(g);
    } else { seen = true; start(); }
    go(0);
  });

  /* ---------- Gallery lightbox ---------- */
  const lb = $('[data-lightbox]');
  if (lb) {
    const lbImg = $('img', lb);
    const lbCap = $('.lightbox__caption', lb);
    let opener = null;
    const close = () => { lb.hidden = true; lenis && lenis.start(); opener && opener.focus(); };
    $$('[data-lightbox-src]').forEach((btn) => btn.addEventListener('click', () => {
      opener = btn;
      lbImg.src = btn.dataset.lightboxSrc;
      lbImg.alt = btn.dataset.caption || '';
      lbCap.textContent = btn.dataset.caption || '';
      lb.hidden = false;
      lenis && lenis.stop();
      $('.lightbox__close', lb).focus();
      if (hasGsap && !calm) gsap.from(lbImg, { scale: 0.92, opacity: 0, duration: 0.5, ease: 'power3.out' });
    }));
    $('.lightbox__close', lb).addEventListener('click', close);
    lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && !lb.hidden) close(); });
  }

  /* ---------- Article: progress, table of contents, copy link ---------- */
  const progress = $('.progress');
  const article = $('[data-article]');
  if (progress && article) {
    const upd = () => {
      const r = article.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, -r.top / Math.max(1, r.height - innerHeight)));
      progress.style.setProperty('--p', p.toFixed(4));
    };
    addEventListener('scroll', upd, { passive: true });
    upd();
  }
  const toc = $('[data-toc]');
  if (toc && article) {
    const heads = $$('h2[id]', article);
    const links = $$('a', toc);
    const tocObs = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) links.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === '#' + en.target.id));
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    heads.forEach((h) => tocObs.observe(h));
  }
  $$('[data-copy-link]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(location.href); toast('Link copied.'); }
    catch (err) { toast('Copy failed. Please copy the address bar link.'); }
  }));

  /* ---------- Home: featured before/after case switcher ---------- */
  $$('[data-cases]').forEach((box) => {
    let cases = [];
    try { cases = JSON.parse(box.dataset.cases); } catch (err) { return; }
    const before = $('.ba__img--before img', box);
    const after = $('.ba__img--after img', box);
    const cap = $('.n-ba__caption', box);
    const ba = $('[data-ba]', box);
    const range = $('.ba__range', box);
    const thumbs = $$('[data-case-thumb]', box);
    const fade = [$('.ba', box), $('[data-case-text]', box), $('[data-case-rows]', box)].filter(Boolean);
    const esc = (t) => String(t).replace(/[&<>"]/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ch]));
    const show = (i) => {
      const c = cases[i];
      if (!c) return;
      thumbs.forEach((t, j) => { t.classList.toggle('is-active', j === i); t.setAttribute('aria-pressed', String(j === i)); });
      fade.forEach((el) => el.classList.add('is-swapping'));
      setTimeout(() => {
        if (before) { before.src = c.b; before.alt = c.t + ', before treatment'; }
        if (after) { after.src = c.a; after.alt = c.t + ', after treatment'; }
        if (cap) cap.textContent = c.cap;
        $('[data-case-title]', box).textContent = c.t;
        $('[data-case-text-p]', box).textContent = c.p;
        $('[data-case-no]', box).textContent = 'Case 0' + (i + 1);
        $('[data-case-count]', box).textContent = '0' + (i + 1) + ' / 0' + cases.length;
        $('[data-case-rows]', box).innerHTML = c.rows.map((r) => '<div><dt>' + esc(r[0]) + '</dt><dd>' + esc(r[1]) + '</dd></div>').join('');
        $('[data-case-link]', box).href = c.h;
        if (range && ba) { range.value = 50; ba.style.setProperty('--pos', '50%'); }
        fade.forEach((el) => el.classList.remove('is-swapping'));
      }, 280);
    };
    thumbs.forEach((t, i) => t.addEventListener('click', () => show(i)));
  });

  /* ---------- Home: long review with "Read more" ---------- */
  $$('[data-clamp-btn]').forEach((btn) => {
    const q = document.getElementById(btn.getAttribute('aria-controls'));
    if (!q) return;
    const check = () => { if (!q.classList.contains('is-open')) btn.hidden = q.scrollHeight <= q.clientHeight + 2; };
    check();
    addEventListener('resize', check);
    btn.addEventListener('click', () => {
      const open = q.classList.toggle('is-open');
      btn.textContent = open ? 'Read less' : 'Read more';
      btn.setAttribute('aria-expanded', String(open));
      if (hasGsap) setTimeout(() => ScrollTrigger.refresh(), 100);
    });
  });

  /* ---------- Home: "People also search for" typing bar ---------- */
  $$('[data-kw]').forEach((wrap) => {
    const items = $$('[data-kw-item]', wrap).map((a) => [a.textContent, a.href]);
    const text = $('[data-kw-text]', wrap);
    const link = $('[data-kw-link]', wrap);
    if (!items.length || !text || calm) return;
    let k = 0; let c = items[0][0].length; let del = true;
    const tick = () => {
      if (del) {
        c -= 1; text.textContent = items[k][0].slice(0, c);
        if (c <= 0) { del = false; k = (k + 1) % items.length; link.href = items[k][1]; }
        setTimeout(tick, 35);
      } else {
        c += 1; text.textContent = items[k][0].slice(0, c);
        if (c >= items[k][0].length) { del = true; setTimeout(tick, 2200); } else setTimeout(tick, 70);
      }
    };
    setTimeout(tick, 2600);
  });

  /* Static counters when motion is off */
  if (!hasGsap || calm) $$('[data-count]').forEach((el) => { el.textContent = fmt(parseFloat(el.dataset.count)); });
})();
