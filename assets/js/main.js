/**
 * Front-end behavior: header state, navigation, scroll reveal, carousels,
 * dismissible notices. No dependencies.
 *
 * Markup contracts:
 *  - Nav:      #menu-btn, #site-nav, li[data-sub] > button + ul
 *  - Reveal:   [data-reveal]  (CSS handles the animation; ".js" is set in the head)
 *  - Carousel: [data-carousel] with [data-slide] children, optional
 *              [data-carousel-prev], [data-carousel-next], [data-carousel-dots]
 *  - Notices:  [data-dismissible] containing a [data-dismiss] button
 */
(function () {
  'use strict';

  var doc = document;
  var toArray = function (list) { return Array.prototype.slice.call(list); };

  /* ---------- Header: solid background after scrolling ---------- */
  var header = doc.getElementById('site-header');
  if (header) {
    var ticking = false;
    var update = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
      ticking = false;
    };
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
    }, { passive: true });
    update();
  }

  /* ---------- Navigation ---------- */
  var btn = doc.getElementById('menu-btn');
  var nav = doc.getElementById('site-nav');
  if (btn && nav) {
    var desktop = window.matchMedia('(min-width: 1024px)');
    var items = toArray(nav.querySelectorAll('[data-sub]'));
    var timers = new WeakMap();
    var label = btn.querySelector('.label');
    var menuText = label ? label.textContent : '';
    var closeText = (btn.getAttribute('data-close-label')) || 'Close';

    var setSub = function (li, open) {
      li.setAttribute('data-open', String(open));
      li.querySelector('button').setAttribute('aria-expanded', String(open));
      if (!open) { delete li.dataset.kb; }
    };
    var closeAll = function (except) {
      items.forEach(function (li) { if (li !== except) { setSub(li, false); } });
    };
    var setMenu = function (open) {
      nav.setAttribute('data-open', String(open));
      btn.setAttribute('aria-expanded', String(open));
      if (label) { label.textContent = open ? closeText : menuText; }
      if (!open) { closeAll(); }
    };

    btn.addEventListener('click', function () { setMenu(nav.getAttribute('data-open') !== 'true'); });

    items.forEach(function (li) {
      var b = li.querySelector('button');
      b.addEventListener('click', function (e) {
        var open = b.getAttribute('aria-expanded') !== 'true';
        // A pointer click on desktop keeps a hover-opened panel open; keyboard toggles.
        if (desktop.matches && e.detail > 0) { open = true; }
        closeAll(li);
        setSub(li, open);
        if (open && e.detail === 0) { li.dataset.kb = '1'; }
      });
      li.addEventListener('mouseenter', function () {
        if (!desktop.matches) { return; }
        clearTimeout(timers.get(li));
        closeAll(li);
        setSub(li, true);
      });
      li.addEventListener('mouseleave', function () {
        if (!desktop.matches) { return; }
        timers.set(li, setTimeout(function () {
          if (li.dataset.kb !== '1') { setSub(li, false); }
        }, 160));
      });
      li.addEventListener('focusout', function (e) {
        if (desktop.matches && !li.contains(e.relatedTarget)) { setSub(li, false); }
      });
    });

    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) { closeAll(); if (!desktop.matches) { setMenu(false); } }
    });
    doc.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !btn.contains(e.target)) { closeAll(); }
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') { return; }
      var open = items.filter(function (li) { return li.getAttribute('data-open') === 'true'; })[0];
      if (open) { setSub(open, false); open.querySelector('button').focus(); }
      else if (!desktop.matches && nav.getAttribute('data-open') === 'true') { setMenu(false); btn.focus(); }
    });
    var onChange = function () { setMenu(false); };
    if (desktop.addEventListener) { desktop.addEventListener('change', onChange); }
    else if (desktop.addListener) { desktop.addListener(onChange); }
  }

  /* ---------- Scroll reveal ---------- */
  var reveals = toArray(doc.querySelectorAll('[data-reveal]'));
  if (reveals.length) {
    if (!('IntersectionObserver' in window)) {
      reveals.forEach(function (el) { el.classList.add('is-in'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (x) {
          if (x.isIntersecting) { x.target.classList.add('is-in'); io.unobserve(x.target); }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
      reveals.forEach(function (el) { io.observe(el); });
    }
  }

  /* ---------- Carousels (dots are generated from the real slides) ---------- */
  toArray(doc.querySelectorAll('[data-carousel]')).forEach(function (root) {
    var slides = toArray(root.querySelectorAll('[data-slide]'));
    var scope = root.closest('[data-carousel-scope]') || root.parentNode;
    var prev = scope.querySelector('[data-carousel-prev]');
    var next = scope.querySelector('[data-carousel-next]');
    var dotsBox = scope.querySelector('[data-carousel-dots]');
    var controls = scope.querySelector('[data-carousel-controls]');
    var dots = [];
    var index = 0;

    if (slides.length < 2) {
      if (controls) { controls.hidden = true; }
      return; // One slide: nothing to rotate, and it stays visible.
    }

    var show = function (n) {
      index = (n + slides.length) % slides.length;
      slides.forEach(function (el, k) { el.hidden = k !== index; });
      dots.forEach(function (d, k) { d.setAttribute('aria-current', k === index ? 'true' : 'false'); });
    };

    if (dotsBox) {
      var template = dotsBox.getAttribute('data-dot-label') || 'Show slide %d';
      slides.forEach(function (_, k) {
        var d = doc.createElement('button');
        d.type = 'button';
        d.className = 'group grid h-11 w-11 place-items-center';
        d.setAttribute('aria-label', template.replace('%d', String(k + 1)));
        d.innerHTML = '<span class="h-3.5 w-3.5 rounded-full border-2 border-current transition-colors group-aria-[current=true]:bg-current"></span>';
        d.addEventListener('click', function () { show(k); });
        dotsBox.appendChild(d);
        dots.push(d);
      });
    }

    if (prev) { prev.addEventListener('click', function () { show(index - 1); }); }
    if (next) { next.addEventListener('click', function () { show(index + 1); }); }
    if (controls) {
      controls.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { show(index - 1); }
        if (e.key === 'ArrowRight') { show(index + 1); }
      });
    }
    show(0);
  });

  /* ---------- Dismissible notices ---------- */
  // Legacy markup: #alert with an #alert-close button.
  var legacyAlert = doc.getElementById('alert');
  var legacyClose = doc.getElementById('alert-close');
  if (legacyAlert && legacyClose) {
    legacyClose.addEventListener('click', function () { legacyAlert.remove(); });
  }
  // Generic markup: [data-dismissible] containing a [data-dismiss] button.
  doc.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-dismiss]');
    if (!trigger) { return; }
    var box = trigger.closest('[data-dismissible]');
    if (box) { box.remove(); }
  });
})();