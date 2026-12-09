// template-parts/components/card.php ('defer' => true): images get their real src only
// when they come within 300px of the screen. Without JS, <noscript> shows the real image.

export default function deferMedia() {
  const images = document.querySelectorAll('img[data-src]');
  if (!images.length) return;

  const load = (img) => {
    if (img.dataset.sizes) img.sizes = img.dataset.sizes;
    if (img.dataset.srcset) img.srcset = img.dataset.srcset;
    img.src = img.dataset.src;
    img.removeAttribute('data-src');
  };

  if (!('IntersectionObserver' in window)) {
    images.forEach(load);
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      load(entry.target);
      observer.unobserve(entry.target);
    });
  }, { rootMargin: '300px 0px' });

  images.forEach((img) => observer.observe(img));
}
