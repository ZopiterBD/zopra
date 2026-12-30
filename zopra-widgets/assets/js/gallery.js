/* Project gallery: filter buttons, "show more", and laptop and phone screens that scroll by themselves. */
( function () {
'use strict';

// ---------- filter and "show more"
const filter = box => {
  const list = box.querySelector('.zc-gallery__list'), cards = [...list.children], tabs = [...box.querySelectorAll('.zc-gallery__filter button')];
  const more = box.querySelector('.zc-gallery__more'), limit = +list.dataset.limit || cards.length;
  let group = '', all = false;
  const draw = (move, from = 0) => {
    const fit = cards.filter(c => !group || c.dataset.group === group), shown = all ? fit : fit.slice(0, limit);
    cards.forEach(c => {
      const n = shown.indexOf(c); c.hidden = n < 0; c.classList.remove('is-new');
      if (move && n >= from) { void c.offsetWidth; c.style.setProperty('--n', n - from); c.classList.add('is-new'); }
    });
    if (more) more.hidden = shown.length === fit.length;
    return shown;
  };
  tabs.forEach(t => t.addEventListener('click', () => {
    group = t.dataset.group; all = false;
    tabs.forEach(b => b.setAttribute('aria-pressed', b === t));
    t.parentNode.scrollTo({ left: t.offsetLeft - t.parentNode.clientWidth / 2 + t.offsetWidth / 2, behavior: 'smooth' });
    draw(true);
  }));
  more?.addEventListener('click', () => { all = true; const s = draw(true, limit); s[limit]?.querySelector('a, .zc-screen')?.focus({ preventScroll: true }); });
  draw(false);
};

// ---------- screens: the page inside scrolls up and down by itself.
// Mouse wheel or finger anywhere on the frame moves the page inside instead of the page behind it.
// At the top or bottom end the normal page scroll continues. Auto scroll returns 2.5 s after the visitor stops.
const devices = root => {
const still = !root.classList.contains('zc-gallery--moving') || matchMedia('(prefers-reduced-motion: reduce)').matches;
const list = [...root.querySelectorAll('.zc-laptop,.zc-phone')].map(box => ({ box, el: box.querySelector('.zc-screen'), dir: 1, pos: 0, to: null, hold: 0, seen: false })).filter(s => s.el);
const by = new Map(list.map(s => [s.box, s]));
const room = s => s.el.scrollHeight - s.el.clientHeight;
let running = false, last = 0;
const step = now => {
  const dt = Math.min((now - last) / 1000, .1); last = now;
  const live = list.filter(s => s.seen);
  for (const s of live) {
    const max = room(s); if (max < 4) continue;
    if (s.to !== null) {                                          // mouse wheel: glide to where the visitor asked
      s.pos += (s.to - s.pos) * Math.min(1, dt * 14);
      if (Math.abs(s.to - s.pos) < .6) { s.pos = s.to; s.to = null; }
      s.el.scrollTop = s.pos;
    } else if (now < s.hold || still) {                           // finger or keyboard: the browser scrolls, we follow
      const y = s.el.scrollTop;
      if (Math.abs(y - s.pos) > 1) { s.dir = y > s.pos ? 1 : -1; s.hold = Math.max(s.hold, now + 2500); }
      s.pos = y;
    } else {
      s.pos += s.dir * dt * Math.max(max / 22, 34);
      if (s.pos >= max || s.pos <= 0) { s.pos = Math.min(Math.max(s.pos, 0), max); s.dir *= -1; s.hold = now + 1200; }
      s.el.scrollTop = s.pos;
    }
  }
  if (live.length) requestAnimationFrame(step); else running = false;
};
const io = new IntersectionObserver(es => {
  es.forEach(e => { const s = by.get(e.target); s.seen = e.isIntersecting; s.pos = s.el.scrollTop; s.to = null; });
  if (!running && list.some(s => s.seen)) { running = true; last = performance.now(); requestAnimationFrame(step); }
}, { threshold: .05 });

list.forEach(s => {
  io.observe(s.box);
  const pause = () => { s.hold = performance.now() + 2500; };
  const canGo = d => { const y = s.to ?? s.el.scrollTop; return d > 0 ? y < room(s) - 1 : y > 1; };

  s.box.addEventListener('wheel', e => {
    if (e.ctrlKey || !e.deltaY || Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
    pause();
    if (!canGo(e.deltaY) || !e.cancelable) return;                // at the end: the page behind scrolls as usual
    e.preventDefault();
    const d = e.deltaY * (e.deltaMode === 1 ? 36 : e.deltaMode === 2 ? s.el.clientHeight : 1);
    if (s.to === null) s.pos = s.el.scrollTop;
    s.to = Math.min(Math.max((s.to ?? s.pos) + d, 0), room(s)); s.dir = d > 0 ? 1 : -1;
  }, { passive: false });

  // a finger on the screen scrolls natively; a finger on the frame around it is passed on to the screen
  let y0 = null;
  s.box.addEventListener('touchstart', e => { pause(); s.to = null; y0 = e.target.closest('.zc-screen') || e.touches.length > 1 ? null : e.touches[0].clientY; }, { passive: true });
  s.box.addEventListener('touchmove', e => {
    pause(); if (y0 === null) return;
    const y = e.touches[0].clientY, d = y0 - y; y0 = y;
    if (d && canGo(d) && e.cancelable) { e.preventDefault(); s.el.scrollTop += d; }
  }, { passive: false });
  s.box.addEventListener('touchend', pause, { passive: true });
  s.box.addEventListener('keydown', pause);
});
};

const run = root => root.querySelectorAll('.zc-gallery').forEach(box => {
  if (!box.zopraReady) { box.zopraReady = true; filter(box); devices(box); }
});
run(document);

// In the Elementor editor a widget is printed again after each change.
const editor = () => window.elementorFrontend.hooks.addAction('frontend/element_ready/zopra-gallery.default', scope => run(scope[0]));
if (window.elementorFrontend && window.elementorFrontend.hooks) editor();
else if (window.jQuery) window.jQuery(window).on('elementor/frontend/init', editor);
}() );
