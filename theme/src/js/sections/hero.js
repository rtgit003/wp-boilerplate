// template-parts/sections/hero.php — background video.
//
// The photo stays the LCP element. A playing video is a bigger paint, so starting it on
// its own would make it the LCP (seconds later). It starts at the visitor's first
// interaction (mouse move, scroll, touch, key), when the browser stops measuring LCP,
// and only where it makes sense: no "reduce motion", no data saver, no slow connection.
// Smaller file under 992px. It fades in once playing.

export default function hero(section) {
  const video = section.querySelector('video[data-src]');
  if (!video) return;

  const connection = navigator.connection || {};
  const slow = connection.saveData || /(^|-)2g$/.test(connection.effectiveType || '');
  if (slow || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const start = () => {
    const small = window.matchMedia('(max-width: 991.98px)').matches;
    video.src = (small && video.dataset.srcSmall) || video.dataset.src;
    video.addEventListener('playing', () => section.classList.add('has-video'), { once: true });
    video.play().catch(() => {});
  };

  const events = ['pointermove', 'pointerdown', 'scroll', 'touchstart', 'keydown'];
  const onFirstInteraction = () => {
    events.forEach((type) => window.removeEventListener(type, onFirstInteraction));
    start();
  };
  events.forEach((type) => window.addEventListener(type, onFirstInteraction, { passive: true, once: true }));
}
