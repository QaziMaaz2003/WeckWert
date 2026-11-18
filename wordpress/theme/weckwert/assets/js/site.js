/* Weckwert theme — small, dependency-free enhancements.
   Everything degrades gracefully: without JavaScript the pages still read fine. */
(function () {
  'use strict';

  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ICON = {
    x: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
    prev: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
    next: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>'
  };

  function el(tag, cls, html) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (html != null) n.innerHTML = html;
    return n;
  }
  function text(n) { return n ? n.textContent.replace(/\s+/g, ' ').trim() : ''; }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function pad2(n) { return (n < 10 ? '0' : '') + n; }

  /* ---------- Header: shadow on scroll, mobile menu ---------- */
  function initHeader() {
    var header = $('.wk-header');
    if (!header) return;
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 40); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    var burger = $('.wk-burger', header);
    var menu = $('#wk-mobile-menu');
    if (!burger || !menu) return;
    function setOpen(open) {
      menu.hidden = !open;
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      header.classList.toggle('is-open', open);
      document.body.classList.toggle('wk-menu-open', open);
    }
    burger.addEventListener('click', function () { setOpen(menu.hidden); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { setOpen(false); burger.focus(); } });
    window.addEventListener('resize', function () { if (window.innerWidth > 1024 && !menu.hidden) setOpen(false); });
    $$('.wk-mobile__link, .wk-mobile__sub a, .wk-mobile__foot a', menu).forEach(function (a) {
      a.addEventListener('click', function () { setOpen(false); });
    });
    $$('.wk-mobile__toggle', menu).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var sub = btn.closest('.wk-mobile__item').querySelector('.wk-mobile__sub');
        if (!sub) return;
        var open = btn.getAttribute('aria-expanded') !== 'true';
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        sub.hidden = !open;
      });
    });
  }

  /* ---------- Scroll reveal (only for things below the first screen) ---------- */
  function initReveal() {
    if (reduceMotion || !('IntersectionObserver' in window)) return;
    var sel = '.wk-head, .wk-cell, .wk-stats__item, .wk-person, .wk-bio, .wk-timeline__item, .wk-spot, .wk-plan, .wk-spec, .wk-brief, .wk-visit, .wk-feature, .wk-tabs, .wk-accordion, .wp-block-gallery .wp-block-image, .wk-prose, .wk-frame, .wk-pcard, .wk-mosaic, .wk-states, .wk-mapcard, .wk-facts__item, .wk-aside';
    var vh = window.innerHeight;
    var items = $$(sel).filter(function (n) { return n.getBoundingClientRect().top > vh * 0.95; });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    items.forEach(function (n) {
      n.setAttribute('data-reveal', '');
      var sibs = n.parentNode ? Array.prototype.indexOf.call(n.parentNode.children, n) : 0;
      n.style.transitionDelay = (sibs % 3) * 70 + 'ms';
      io.observe(n);
    });
    // Safety net: content must never stay hidden, so also reveal on scroll/resize.
    var pending = items.slice(), ticking = false;
    function sweep() {
      ticking = false;
      pending = pending.filter(function (n) {
        if (n.classList.contains('is-in')) return false;
        if (n.getBoundingClientRect().top < window.innerHeight * 0.95) { n.classList.add('is-in'); return false; }
        return true;
      });
    }
    function onScrollSweep() { if (!ticking) { ticking = true; requestAnimationFrame(sweep); } }
    window.addEventListener('scroll', onScrollSweep, { passive: true });
    window.addEventListener('resize', onScrollSweep);
    window.addEventListener('load', function () { setTimeout(sweep, 400); });
  }

  /* ---------- Count-up numbers ---------- */
  function initCounters() {
    $$('.wk-stats__value').forEach(function (node) {
      var raw = text(node);
      var m = raw.match(/^(\d[\d,]*)(.*)$/);
      if (!m) return;
      var target = parseInt(m[1].replace(/,/g, ''), 10);
      var suffix = m[2];
      node.setAttribute('aria-label', raw);
      var render = function (n) { node.innerHTML = '<span class="wk-counter" aria-hidden="true">' + n + (suffix ? '<span class="wk-counter__suffix">' + esc(suffix) + '</span>' : '') + '</span>'; };
      if (reduceMotion || !('IntersectionObserver' in window)) { render(target); return; }
      render(0);
      var io = new IntersectionObserver(function (entries) {
        if (!entries[0].isIntersecting) return;
        io.disconnect();
        var start = performance.now(), dur = 1600;
        (function tick(t) {
          var p = Math.min(1, (t - start) / dur);
          render(Math.round(target * (1 - Math.pow(1 - p, 3))));
          if (p < 1) requestAnimationFrame(tick);
        })(start);
      }, { rootMargin: '0px 0px -10% 0px' });
      io.observe(node);
    });
  }

  /* ---------- Process tabs (built from plain blocks) ---------- */
  function initTabs() {
    $$('.wk-tabs-src').forEach(function (src, idx) {
      var phases = $$('.wk-phase', src).map(function (p) {
        var icon = (p.className.match(/wk-ic-[\w-]+/) || [''])[0];
        return {
          icon: icon,
          title: text($('h3, h2, h4', p)),
          text: text($('p', p)),
          points: $$('li', p).map(text)
        };
      });
      if (!phases.length) return;
      var wrap = el('div', 'wk-tabs'); wrap.setAttribute('data-widget', 'tabs');
      var list = el('div', 'wk-tabs__list'); list.setAttribute('role', 'tablist'); list.setAttribute('aria-orientation', 'vertical');
      var panel = el('div', 'wk-tabs__panel'); panel.setAttribute('role', 'tabpanel'); panel.id = 'wk-phase-panel-' + idx;
      var tabs = [];
      function show(i, focus) {
        tabs.forEach(function (t, k) {
          var on = k === i;
          t.classList.toggle('is-active', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
          t.tabIndex = on ? 0 : -1;
        });
        var ph = phases[i];
        panel.setAttribute('aria-labelledby', tabs[i].id);
        panel.innerHTML = '<span class="wk-tabs__icon ' + esc(ph.icon) + '" aria-hidden="true"></span>' +
          '<p class="wk-tabs__phase">Phase ' + pad2(i + 1) + '</p>' +
          '<h3 class="wk-tabs__title">' + esc(ph.title) + '</h3>' +
          '<p class="wk-tabs__text">' + esc(ph.text) + '</p>' +
          '<ul class="wk-tabs__points">' + ph.points.map(function (p) { return '<li><span class="wk-ic-check" aria-hidden="true"></span>' + esc(p) + '</li>'; }).join('') + '</ul>';
        panel.style.animation = 'none'; void panel.offsetWidth; panel.style.animation = '';
        if (focus) tabs[i].focus();
      }
      phases.forEach(function (ph, i) {
        var b = el('button', 'wk-tabs__tab', '<span class="wk-tabs__num">' + pad2(i + 1) + '</span><span>' + esc(ph.title) + '</span>');
        b.type = 'button'; b.setAttribute('role', 'tab'); b.id = 'wk-phase-tab-' + idx + '-' + i; b.setAttribute('aria-controls', panel.id);
        b.addEventListener('click', function () { show(i); });
        b.addEventListener('keydown', function (e) {
          var n = phases.length, next = null;
          if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = (i + 1) % n;
          if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') next = (i - 1 + n) % n;
          if (next !== null) { e.preventDefault(); show(next, true); }
        });
        tabs.push(b); list.appendChild(b);
      });
      wrap.appendChild(list); wrap.appendChild(panel);
      src.parentNode.insertBefore(wrap, src);
      src.hidden = true;
      show(0);
    });
  }

  /* ---------- Regions (state tiles + map card) ---------- */
  function initRegions() {
    $$('.wk-regions-src').forEach(function (src, idx) {
      var regions = $$('.wk-region', src).map(function (r) {
        var ps = $$('p', r);
        return { code: text($('.wk-region__code', r)), state: text($('h3, h2, h4', r)), note: text($('.wk-region__note', r)), text: text($('.wk-region__text', r)), projects: $$('li', r).map(text) };
      });
      var split = src.closest('.wk-split');
      if (!regions.length || !split) return;
      var states = el('div', 'wk-states'); states.setAttribute('role', 'tablist'); states.setAttribute('aria-label', 'States');
      var card = el('div', 'wk-mapcard'); card.setAttribute('role', 'tabpanel'); card.id = 'wk-state-panel-' + idx;
      var tiles = [];
      function show(i) {
        tiles.forEach(function (t, k) { t.classList.toggle('is-active', k === i); t.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
        var r = regions[i];
        card.setAttribute('aria-labelledby', tiles[i].id);
        card.innerHTML = '<span class="wk-mapcard__pin wk-ic-map-pin" aria-hidden="true"></span>' +
          '<p class="wk-mapcard__code">' + esc(r.code) + '</p><h3 class="wk-mapcard__state">' + esc(r.state) + '</h3>' +
          '<p class="wk-mapcard__text">' + esc(r.text) + '</p>' +
          '<ul class="wk-mapcard__projects">' + r.projects.map(function (p) { return '<li>' + esc(p) + '</li>'; }).join('') + '</ul>';
      }
      regions.forEach(function (r, i) {
        var b = el('button', 'wk-states__tile', '<span class="wk-states__code">' + esc(r.code) + '</span><span class="wk-states__note">' + esc(r.note) + '</span>');
        b.type = 'button'; b.setAttribute('role', 'tab'); b.id = 'wk-state-' + idx + '-' + i; b.setAttribute('aria-controls', card.id);
        b.addEventListener('click', function () { show(i); });
        tiles.push(b); states.appendChild(b);
      });
      src.parentNode.insertBefore(states, src);
      split.appendChild(card);
      src.hidden = true;
      show(0);
    });
  }

  /* ---------- Name marquee ---------- */
  function initMarquee() {
    $$('.wk-marquee').forEach(function (m) {
      var src = $('.wk-marquee__src', m);
      if (!src) return;
      var names = $$('li', src).map(text);
      var track = el('div', 'wk-marquee__track');
      [false, true].forEach(function (dup) {
        var ul = el('ul', 'wk-marquee__row', names.map(function (n) { return '<li>' + esc(n) + '</li>'; }).join(''));
        if (dup) ul.setAttribute('aria-hidden', 'true');
        track.appendChild(ul);
      });
      m.appendChild(track);
      src.hidden = true;
    });
  }

  /* ---------- Project filter ---------- */
  function initFilter() {
    $$('.wk-filter').forEach(function (bar) {
      var grid = bar.nextElementSibling;
      if (!grid || !grid.classList.contains('wk-pgrid')) return;
      var cards = $$('.wk-pcard', grid);
      var limit = parseInt(grid.getAttribute('data-limit'), 10) || 0;
      var feature = grid.getAttribute('data-feature') === '1';
      function apply(f) {
        var shown = 0, first = null;
        var matching = cards.filter(function (c) { return f === 'all' || c.getAttribute('data-type') === f; });
        var cap = limit ? Math.min(limit, matching.length) : matching.length;
        cards.forEach(function (c) { c.classList.remove('wk-pcard--wide'); });
        cards.forEach(function (c) {
          var idx = matching.indexOf(c);
          var show = idx > -1 && (!limit || idx < limit);
          c.hidden = !show;
          if (show && !first) first = c;
        });
        if (feature && first && (cap + 1) % 3 === 0) first.classList.add('wk-pcard--wide');
      }
      $$('.wk-filter__btn', bar).forEach(function (btn) {
        btn.addEventListener('click', function () {
          $$('.wk-filter__btn', bar).forEach(function (b) { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
          apply(btn.getAttribute('data-filter'));
        });
      });
    });
  }

  /* ---------- Photo viewer (any link to an image inside page content) ---------- */
  function initLightbox() {
    var imgRe = /\.(jpe?g|png|gif|webp|avif)(\?.*)?$/i;
    var scope = $('.wk-content') || document;
    var links = $$('a[href]', scope).filter(function (a) { return imgRe.test(a.getAttribute('href')) && !a.classList.contains('wk-no-lightbox'); });
    if (!links.length) return;
    var current = [], index = 0, box = null, lastFocus = null;

    function captionFor(a) {
      var fig = a.closest('figure');
      var cap = fig && fig.querySelector('figcaption');
      var img = a.querySelector('img');
      var plan = a.closest('.wk-plan');
      var title = plan && plan.querySelector('.wk-plan__title');
      return (title ? text(title) + (cap ? ' — ' + text(cap) : '') : (cap ? text(cap) : (img ? img.getAttribute('alt') || '' : text(a))));
    }
    function setFor(a) {
      var group = a.closest('.wp-block-gallery, .wk-plans, .wk-mosaic, .wk-gallery, .wk-specs, .wk-prose, .wk-feature') || a.parentNode;
      var seen = {}, set = [];
      $$('a[href]', group).forEach(function (x) {
        var h = x.getAttribute('href');
        if (!imgRe.test(h) || seen[h]) return;
        seen[h] = 1; set.push({ href: h, caption: captionFor(x), alt: (x.querySelector('img') || {}).alt || '' });
      });
      var h0 = a.getAttribute('href');
      if (!seen[h0]) set.push({ href: h0, caption: captionFor(a), alt: '' });
      return set;
    }
    function render() {
      var it = current[index];
      $('img', box).src = it.href; $('img', box).alt = it.alt || it.caption;
      $('.wk-lightbox__cap', box).textContent = it.caption;
      var c = $('.wk-lightbox__count', box); c.textContent = current.length > 1 ? (index + 1) + ' / ' + current.length : '';
      $$('.wk-lightbox__nav', box).forEach(function (b) { b.hidden = current.length < 2; });
    }
    function go(d) { index = (index + d + current.length) % current.length; render(); }
    function close() {
      if (!box) return;
      document.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
      box.remove(); box = null;
      if (lastFocus) lastFocus.focus();
    }
    function onKey(e) {
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowRight') go(1);
      if (e.key === 'ArrowLeft') go(-1);
    }
    function open(a) {
      current = setFor(a);
      index = Math.max(0, current.map(function (c) { return c.href; }).indexOf(a.getAttribute('href')));
      lastFocus = a;
      box = el('div', 'wk-lightbox');
      box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true'); box.setAttribute('aria-label', 'Image viewer');
      box.innerHTML = '<button type="button" class="wk-lightbox__close" aria-label="Close">' + ICON.x + '</button>' +
        '<button type="button" class="wk-lightbox__nav wk-lightbox__nav--prev" aria-label="Previous image">' + ICON.prev + '</button>' +
        '<button type="button" class="wk-lightbox__nav wk-lightbox__nav--next" aria-label="Next image">' + ICON.next + '</button>' +
        '<figure class="wk-lightbox__figure"><img alt=""><figcaption><span class="wk-lightbox__cap"></span><span class="wk-lightbox__count"></span></figcaption></figure>';
      box.addEventListener('click', function (e) {
        if (e.target.closest('.wk-lightbox__close') || e.target === box) return close();
        if (e.target.closest('.wk-lightbox__nav--prev')) return go(-1);
        if (e.target.closest('.wk-lightbox__nav--next')) return go(1);
      });
      document.body.appendChild(box);
      document.body.style.overflow = 'hidden';
      document.addEventListener('keydown', onKey);
      render();
      $('.wk-lightbox__close', box).focus();
    }
    links.forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
        e.preventDefault(); open(a);
      });
    });
  }

  /* ---------- Contact form: live summary, chips, send without reloading ---------- */
  function initForms() {
    $$('.wk-brief').forEach(function (brief) {
      var form = $('[data-wk-form]', brief);
      if (!form) return;
      var summary = $('[data-wk-summary]', brief);
      function update() {
        var parts = [form.elements.wk_category && form.elements.wk_category.value, form.elements.wk_scale && form.elements.wk_scale.value];
        var r = form.querySelector('input[name="wk_timeline"]:checked');
        parts.push(r ? r.value : '');
        if (summary) summary.textContent = parts.filter(Boolean).join(' · ');
        $$('.wk-chip', form).forEach(function (c) { c.classList.toggle('is-active', !!c.querySelector('input:checked')); });
      }
      form.addEventListener('change', update);

      var err = $('[data-wk-error]', brief), ok = $('[data-wk-success]', brief);
      form.addEventListener('submit', function (e) {
        if (!window.fetch || !window.FormData || !window.WK) return; // plain form post still works
        if (!form.checkValidity()) return; // let the browser show its messages
        e.preventDefault();
        var btn = $('button[type=submit]', form), label = btn.querySelector('span');
        var original = label ? label.textContent : '';
        btn.disabled = true; if (label) label.textContent = 'Sending…';
        if (err) err.hidden = true;
        fetch(window.WK.ajax, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
          .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
          .then(function (res) {
            if (res.ok && res.j.success) {
              form.hidden = true;
              if (ok) {
                var t = $('[data-wk-success-title]', ok);
                if (t) t.textContent = res.j.who ? 'Thank you, ' + res.j.who + '.' : 'Thank you.';
                ok.hidden = false; ok.focus();
              }
            } else {
              if (err) { err.textContent = (res.j && res.j.message) || 'Sorry, your message could not be sent. Please call us instead.'; err.hidden = false; }
              btn.disabled = false; if (label) label.textContent = original;
            }
          })
          .catch(function () { form.submit(); }); // network hiccup: fall back to a normal page post
      });
    });
  }

  function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }
  ready(function () {
    initHeader();
    initTabs();
    initRegions();
    initMarquee();
    initCounters();
    initFilter();
    initLightbox();
    initForms();
    initReveal();
  });
})();
