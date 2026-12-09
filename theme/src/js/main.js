// Single entry point (loaded as a module, so it never blocks rendering).
//
// - The SCSS is imported here so Vite builds it into dist/css.
// - Code needed on every page is imported directly.
// - Code for one section/component/template runs only when that part is on the page:
//   mark its HTML with data-module="name" and create src/js/{sections,components,templates}/name.js
//   exporting a default function (el) {…}. Vite turns each into its own small file.

import '../scss/main.scss';
import nav from './components/nav.js';
import deferMedia from './components/defer-media.js';

document.querySelectorAll('[data-module="nav"]').forEach(nav);
deferMedia();

const modules = import.meta.glob(['./sections/*.js', './components/*.js', './templates/*.js', '!./components/nav.js', '!./components/defer-media.js']);

document.querySelectorAll('[data-module]').forEach((el) => {
  for (const name of el.dataset.module.split(/\s+/)) {
    const path = Object.keys(modules).find((key) => key.endsWith(`/${name}.js`));
    if (path) {
      modules[path]().then((mod) => mod.default?.(el));
    }
  }
});
