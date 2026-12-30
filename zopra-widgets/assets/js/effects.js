/* Zopra effects: "a click anywhere opens" and the quick slide in.
   The settings are in the Advanced tab of every container and widget. */
( function () {
'use strict';
const editing = document.body.classList.contains('elementor-editor-active');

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
