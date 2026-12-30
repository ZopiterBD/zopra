/* Zopra effects: three mouse cursors, "a click anywhere opens" and the quick slide in.
   The settings are in the Advanced tab of every container and widget. */
( function () {
'use strict';
const editing = document.body.classList.contains('elementor-editor-active');

// ---------- cursors. The class nearest to the mouse wins.
if (matchMedia('(hover:hover) and (pointer:fine)').matches) {
  const make = (cls, html) => {
    const el = document.createElement('div'); el.className = 'zopra-cursor ' + cls; el.setAttribute('aria-hidden', 'true');
    el.innerHTML = html; document.body.append(el); return el;
  };
  const all = {
    'zopra-cursor-arrow': make('is-arrow', '<svg class="turn" viewBox="0 0 120 120"><circle cx="60" cy="60" r="47" fill="none" stroke="#020a2e" stroke-width="22"/><path id="zopra-cursor-path" d="M60 17a43 43 0 1 1-.01 0" fill="none"/><text><textPath href="#zopra-cursor-path"></textPath></text></svg><svg class="tip" viewBox="0 0 44 44"><path d="M3 3l33 11-13 5 17 17-5 5-17-17-5 13z"/></svg>'),
    'zopra-cursor-ring': make('is-ring', '<i></i>'),
    'zopra-cursor-label': make('is-label', '<span></span><svg class="go" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></svg>')
  };
  const pick = '.zopra-cursor-arrow,.zopra-cursor-ring,.zopra-cursor-label,.zopra-cursor-off';
  const names = Object.keys(all);
  let on = null, words = '', x = -200, y = -200, waiting = false;
  const setText = (name, t) => {
    if (words === name + t) return; words = name + t;
    if (name === 'zopra-cursor-label') all[name].querySelector('span').textContent = t;
    if (name === 'zopra-cursor-arrow') {
      const p = all[name].querySelector('textPath'), len = 268, once = t.toUpperCase() + ' • ';
      const n = Math.max(1, Math.round(len / (once.length * 8.6)));
      p.textContent = once.repeat(n); p.setAttribute('textLength', len);
    }
  };
  const over = t => {
    const el = t && t.closest ? t.closest(pick) : null, name = el && names.find(n => el.classList.contains(n));
    const next = name ? all[name] : null;
    if (next !== on) { on && on.classList.remove('is-on'); on = next; on && on.classList.add('is-on'); }
    document.documentElement.classList.toggle('zopra-cursor-hide', name === 'zopra-cursor-arrow');
    if (!name) return;
    if (name !== 'zopra-cursor-ring') setText(name, el.dataset.zopraText || (name === 'zopra-cursor-arrow' ? 'Explore More' : 'Explore'));
    on.classList.toggle('is-link', !!t.closest('a,button,summary'));
  };
  const place = () => { if (on) on.style.transform = `translate3d(${x}px,${y}px,0)`; };
  // no easing here: the cursor is always exactly where the mouse is
  addEventListener('pointermove', e => { if (e.pointerType !== 'mouse') return; x = e.clientX; y = e.clientY; over(e.target); place(); }, { passive: true });
  addEventListener('scroll', () => {
    if (waiting || x < 0) return; waiting = true;
    requestAnimationFrame(() => { waiting = false; over(document.elementFromPoint(x, y)); place(); });
  }, { passive: true, capture: true });
  document.documentElement.addEventListener('pointerleave', () => { x = -200; over(null); });
}

// ---------- a click anywhere opens a link
document.addEventListener('click', e => {
  const el = e.target.closest('[data-zopra-link]');
  if (!el || editing || e.target.closest('a,button,input,summary') || e.pointerType === 'touch' || String(getSelection())) return;
  location.href = el.dataset.zopraLink;
});

// ---------- slide in. Only parts below the first screen are hidden, so nothing flashes and nothing waits for this script.
if (!editing && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const seen = new IntersectionObserver(list => list.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('is-in'); seen.unobserve(e.target);
    setTimeout(() => e.target.classList.remove('is-waiting', 'is-in'), 700);
  }), { rootMargin: '0px 0px -6% 0px' });
  document.querySelectorAll('.zopra-reveal-yes').forEach(el => {
    if (el.getBoundingClientRect().top > innerHeight) { el.classList.add('is-waiting'); seen.observe(el); }
  });
}
}() );
