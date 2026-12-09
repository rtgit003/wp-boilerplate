# CLAUDE.md — {{TITLE}}

Site WordPress creat din [wp-boilerplate](https://github.com/rtgit003/wp-boilerplate). Autor: Sergiu Pascaru.

- **Local:** {{URL}} (MAMP) · admin: `{{URL}}/wp-admin/` · datele de acces în `.credentials.local`
- **DB:** `{{DB_NAME}}` · **Tema:** `wp-content/themes/{{SLUG}}/` · namespace PHP `{{NAMESPACE}}\` · prefix funcții `{{PREFIX}}_`
- **Pluginuri:** Secure Custom Fields (SCF), Contact Form 7, Query Monitor, SVG Support. Fără ACF Pro, fără WPML, fără Yoast.

## Reguli de lucru (obligatorii)

1. **Codul scris de Sergiu nu se șterge și nu se rescrie.** Sergiu editează direct fișierele `.scss`, `.php`, `.js`.
   Modifică doar rândurile necesare (Edit), niciodată un fișier întreg peste unul existent. Înainte de a schimba
   un fișier, citește-l: ce e acolo poate fi scris de mână. Dacă o schimbare cere să ștergi sau să muți cod
   existent, întreabă întâi.
2. **Git înainte de lucru.** La începutul unei sesiuni, `git status`: dacă sunt modificări necomise, spune-i lui
   Sergiu și nu le amesteca cu ale tale.
3. **Regula 1:1.** Fiecare bucată are același nume în fiecare folder:
   - `template-parts/sections/hero.php` ↔ `src/scss/sections/_hero.scss` ↔ `src/js/sections/hero.js` (doar dacă are JS)
   - `template-parts/components/card.php` ↔ `src/scss/components/_card.scss`
   - `templates/contact.php` (Template Name) ↔ `src/scss/templates/_contact.scss`
   - `front-page.php`, `single.php`… ↔ `src/scss/pages/_front-page.scss`, `_single.scss`…
   - `header.php` / `footer.php` ↔ `src/scss/layout/_header.scss` / `_footer.scss`
   Un fișier SCSS nou se adaugă în `src/scss/main.scss`. Fiecare fișier începe cu un comentariu care numește perechea lui.
4. **Cod în engleză** (fișiere, clase, funcții, comentarii). **Texte pentru oameni în română**, prin `__()` / `esc_html_e()`
   cu text domain `{{SLUG}}` (vor fi traduse de pluginul multilingv propriu).

## Comenzi (din `wp-content/themes/{{SLUG}}/`)

```bash
npm run dev        # Vite pe :5173, hot reload; PHP salvat = pagina se reîncarcă
npm run build      # dist/ pentru producție (obligatoriu înainte de deploy; dist/ nu e în git)
npm run check      # php -l pe toate fișierele + build
npm run lighthouse -- {{URL}}/   # scor mobil, ca PageSpeed; eșuează sub 90 (SEO sub 95)
```

DEV vs PROD: cât timp rulează `npm run dev` există fișierul `.vite-hot` și WordPress încarcă de pe Vite.
Altfel încarcă din `dist/` după `dist/.vite/manifest.json` (`inc/Core/Assets.php`).

## Arhitectura temei

- `functions.php` → `inc/Bootstrap.php` pornește clasele: `Core/` (Setup, Assets, Fonts, Cleanup, Performance, Images,
  Security, Fields), `Seo/` (Data, Meta, Schema, Sitemap), `Nav/` (NavWalker, Breadcrumb, Pagination), `PostTypes/Registry`,
  `Forms/ContactForm7`. Autoload PSR-4: `{{NAMESPACE}}\Core\Assets` → `inc/Core/Assets.php`.
- Helpers pentru template-uri (`inc/helpers.php`): `{{PREFIX}}_section()`, `{{PREFIX}}_component()`, `{{PREFIX}}_field()`,
  `{{PREFIX}}_option()`, `{{PREFIX}}_image()`, `{{PREFIX}}_asset()`.
- CPT nou: o clasă în `inc/PostTypes/`, adăugată în `Registry::TYPES` (exemplu în fișier).

## Câmpuri (SCF)

- Grupurile de câmpuri se salvează automat ca JSON în `acf-json/` și intră în git. După un pull: *Câmpuri personalizate →
  Sincronizare*.
- „Setări temă" (pagină de opțiuni): contacte, rețele sociale, nume organizație, imagine implicită pentru distribuire.
- „SEO" pe orice pagină, articol și termen: `seo_title`, `seo_description`, `seo_image`, `seo_noindex`.

## Performanță (PageSpeed 90+) — de respectat la fiecare schimbare

- Fără jQuery în front. JS nou = modul în `src/js/…` legat de HTML prin `data-module="nume"`; se încarcă doar pe paginile
  care îl folosesc. Ce trebuie pe toate paginile se importă direct în `main.js`.
- Bootstrap pe bucăți: activezi un modul în `src/scss/settings/_bootstrap.scss`. CSS-ul nefolosit e scos la build
  (PurgeCSS, `postcss.config.js`); clasele adăugate doar din admin/JS/pluginuri merg în SAFELIST.
- Imagini doar prin `{{PREFIX}}_image()` (srcset, width/height, lazy). Imaginea principală de sus (LCP) cu `$priority = true`.
  Dă întotdeauna `sizes` realist.
- Fonturi doar locale, `woff2`, declarate în `inc/Core/Fonts.php` (preload doar pentru 1–2 fișiere). Fără Google Fonts.
- Fără slidere grele, fără scripturi externe în `<head>`. Un plugin nou: verifică ce încarcă în front (Query Monitor).

## SEO

Titlu, descriere, canonical, robots, Open Graph, JSON-LD (Organization, WebSite, WebPage, Article, BreadcrumbList) și
sitemap (`/wp-sitemap.xml`) sunt în `inc/Seo/`. Nu instala Yoast/Rank Math. Un singur `<h1>` pe pagină.
Local, `blog_public` e 0 (site ascuns); pe producție trebuie pus 1 (Setări → Citire).
