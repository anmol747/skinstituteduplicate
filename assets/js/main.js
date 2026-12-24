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

  /* ---------- Header ---------- */
  const header = $('[data-header]');
  const toTop = $('[data-to-top]');
  let lastY = 0;
  const onScroll = () => {
    const y = window.scrollY;
    if (header) {
      header.classList.toggle('is-scrolled', y > 40);
      const goingDown = y > lastY && y > 320;
      if (!document.body.classList.contains('menu-open')) header.classList.toggle('is-hidden', goingDown);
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
        gsap.from($$('.mobile-menu__nav a, .mobile-menu__foot > *', menu), { y: 40, opacity: 0, stagger: 0.05, duration: 0.6, delay: 0.2, ease: 'power3.out' });
      }
      const first = $('a', menu);
      first && setTimeout(() => first.focus(), 50);
    } else {
      lenis && lenis.start();
      const done = () => { menu.hidden = true; };
      if (hasGsap && !calm) gsap.to(menu, { clipPath: 'circle(0% at 100% 0%)', duration: 0.5, ease: 'power3.inOut', onComplete: done });
      else done();
    }
  };
  if (toggle) toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && document.body.classList.contains('menu-open')) { setMenu(false); toggle.focus(); } });
  menu && $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));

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

    // Home hero
    const heroImg = $('[data-hero-img]');
    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });
    if (heroImg) tl.from(heroImg, { scale: 1.18, duration: 2.2, ease: 'power3.out' }, 0);
    if ($$('[data-hero-line]').length) tl.from('[data-hero-line]', { yPercent: 110, duration: 1.2, stagger: 0.12 }, 0.15);
    const heroTitle = $('[data-hero-title]');
    if (heroTitle) tl.from(splitWords(heroTitle), { yPercent: 110, duration: 1.1, stagger: 0.04 }, 0.15);
    if ($$('[data-hero-fade]').length) tl.from('[data-hero-fade]', { y: 30, opacity: 0, duration: 1, stagger: 0.1 }, 0.5);
    if ($$('[data-hero-card]').length) tl.from('[data-hero-card]', { y: 50, opacity: 0, duration: 1.1, stagger: 0.15 }, 0.75);
    if ($('.hero__pill')) tl.from('.hero__pill', { width: 0, duration: 1.2, ease: 'power3.inOut' }, 0.6);
    if (heroImg && $('.hero')) {
      gsap.to(heroImg, { yPercent: 12, ease: 'none', scrollTrigger: { trigger: heroImg.parentElement, start: 'top top', end: 'bottom top', scrub: true } });
    }

    // Headings that rise word by word
    $$('[data-split]').forEach((el) => {
      const words = splitWords(el);
      gsap.from(words, { yPercent: 110, duration: 1.1, stagger: 0.035, ease: 'power4.out', scrollTrigger: { trigger: el, start: 'top 85%' } });
    });

    // Fade-up blocks
    $$('[data-reveal]').forEach((el) => {
      gsap.from(el, { y: 50, opacity: 0, duration: 1.1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%' } });
    });
    $$('[data-reveal-group]').forEach((group) => {
      gsap.from($$('[data-reveal-item]', group), { y: 50, opacity: 0, duration: 1, stagger: 0.1, ease: 'power3.out', scrollTrigger: { trigger: group, start: 'top 85%' } });
    });

    // Parallax images
    $$('[data-parallax]').forEach((fig) => {
      const img = $('img', fig) || fig;
      const amt = parseFloat(fig.dataset.parallax) || 0.1;
      gsap.fromTo(img, { yPercent: -amt * 50 }, { yPercent: amt * 50, ease: 'none', scrollTrigger: { trigger: fig, start: 'top bottom', end: 'bottom top', scrub: true } });
    });

    // Cards that scale in slightly
    $$('.t-card, .post-card, .case-card').forEach((card) => {
      gsap.from(card, { y: 40, opacity: 0, duration: 0.9, ease: 'power3.out', scrollTrigger: { trigger: card, start: 'top 92%' } });
    });

    // Footer word
    const word = $('.site-footer__word');
    if (word) gsap.from(word, { yPercent: 60, opacity: 0, duration: 1.4, ease: 'power3.out', scrollTrigger: { trigger: word, start: 'top 98%' } });

    // Counters on scroll
    $$('[data-count]').forEach((el) => {
      el.textContent = '0';
      ScrollTrigger.create({ trigger: el, start: 'top 90%', once: true, onEnter: () => countUp(el) });
    });

    addEventListener('load', () => ScrollTrigger.refresh());
  }

  /* ---------- "What we treat" list ---------- */
  $$('[data-treat]').forEach((wrap) => {
    const items = $$('[data-treat-item]', wrap);
    const imgs = $$('[data-treat-img]', wrap);
    const open = (idx) => {
      items.forEach((it, i) => {
        const on = i === idx;
        it.classList.toggle('is-open', on);
        $('.treat__head', it).setAttribute('aria-expanded', String(on));
      });
      imgs.forEach((im, i) => im.classList.toggle('is-active', i === idx));
    };
    items.forEach((it, i) => {
      $('.treat__head', it).addEventListener('click', () => open(i));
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
  $$('[data-filter]').forEach((group) => {
    const target = document.getElementById(group.dataset.filter);
    if (!target) return;
    const btns = $$('[data-filter-value]', group);
    const items = $$('[data-cat]', target);
    const empty = $('[data-empty]', target.parentElement);
    const apply = (val, push) => {
      btns.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.filterValue === val)));
      let shown = 0;
      items.forEach((it) => {
        const show = val === 'all' || it.dataset.cat.split(' ').includes(val);
        it.hidden = !show;
        if (show) shown++;
      });
      if (empty) empty.hidden = shown > 0;
      if (hasGsap && !calm) {
        gsap.fromTo(items.filter((i) => !i.hidden), { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, stagger: 0.04, ease: 'power3.out' });
        ScrollTrigger.refresh();
      }
      if (push && group.dataset.filterParam) {
        const u = new URL(location.href);
        if (val === 'all') u.searchParams.delete(group.dataset.filterParam); else u.searchParams.set(group.dataset.filterParam, val);
        history.replaceState(null, '', u);
      }
    };
    btns.forEach((b) => b.addEventListener('click', () => apply(b.dataset.filterValue, true)));
    const initial = group.dataset.filterParam && new URL(location.href).searchParams.get(group.dataset.filterParam);
    if (initial && btns.some((b) => b.dataset.filterValue === initial)) apply(initial, false);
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

  /* ---------- Booking steps ---------- */
  $$('[data-booking]').forEach((form) => {
    const panes = $$('.pane', form);
    const steps = $$('.stepper li');
    const sum = $('[data-summary]');
    let current = 0;
    const show = (i) => {
      current = i;
      panes.forEach((p, n) => { p.hidden = n !== i; });
      steps.forEach((s, n) => {
        s.classList.toggle('is-current', n === i);
        s.classList.toggle('is-done', n < i);
        s.toggleAttribute('aria-current', n === i);
      });
      const h = $('h2', panes[i]);
      if (h) { h.tabIndex = -1; h.focus({ preventScroll: true }); }
      scrollTo(form.closest('section') || form);
      if (hasGsap && !calm) gsap.from(panes[i], { y: 24, opacity: 0, duration: 0.6, ease: 'power3.out' });
    };
    const val = (name) => {
      const el = form.elements[name];
      if (!el) return '';
      if (el instanceof RadioNodeList) { const c = [...el].find((r) => r.checked); return c ? (c.dataset.label || c.value) : ''; }
      return el.value;
    };
    const updateSummary = () => {
      if (!sum) return;
      const date = val('date');
      const map = {
        concern: val('concern') || 'Not chosen yet',
        date: date ? new Date(date + 'T00:00').toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' }) : 'Not chosen yet',
        time: val('time') || 'Not chosen yet',
        name: val('name') || 'Not added yet',
      };
      Object.entries(map).forEach(([k, v]) => { const dd = $(`[data-sum="${k}"]`, sum); if (dd) dd.textContent = v; });
      const review = $('[data-review]', form);
      if (review) {
        review.innerHTML = '';
        [['Concern', map.concern], ['Date', map.date], ['Time', map.time], ['Name', val('name')], ['Phone', val('phone')], ['Email', val('email') || 'Not given']].forEach(([k, v]) => {
          const row = document.createElement('div');
          const dt = document.createElement('dt'); dt.textContent = k;
          const dd = document.createElement('dd'); dd.textContent = v;
          row.append(dt, dd); review.appendChild(row);
        });
      }
    };
    form.addEventListener('change', updateSummary);
    form.addEventListener('input', updateSummary);
    $$('[data-next]', form).forEach((b) => b.addEventListener('click', () => {
      if (!validateAll(panes[current])) return;
      updateSummary();
      show(Math.min(current + 1, panes.length - 1));
    }));
    $$('[data-prev]', form).forEach((b) => b.addEventListener('click', () => show(Math.max(current - 1, 0))));
    const dateInput = form.elements.date;
    if (dateInput) {
      const t = new Date();
      dateInput.min = `${t.getFullYear()}-${String(t.getMonth() + 1).padStart(2, '0')}-${String(t.getDate()).padStart(2, '0')}`;
    }
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!validateAll(panes[current])) return;
      const done = $('[data-booking-done]');
      if (done) {
        form.hidden = true;
        done.hidden = false;
        const nm = $('[data-done-name]', done);
        if (nm) nm.textContent = val('name').split(' ')[0] || 'there';
        steps.forEach((s) => { s.classList.remove('is-current'); s.classList.add('is-done'); });
        scrollTo(done);
      }
    });
    updateSummary();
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

  /* Static counters when motion is off */
  if (!hasGsap || calm) $$('[data-count]').forEach((el) => { el.textContent = fmt(parseFloat(el.dataset.count)); });
})();
