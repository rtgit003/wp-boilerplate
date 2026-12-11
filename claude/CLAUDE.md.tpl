# CLAUDE.md — {{TITLE}}

Site WordPress creat din [wp-boilerplate](https://github.com/rtgit003/wp-boilerplate). Autor: Sergiu Pascaru.

- **Local:** {{URL}} (MAMP) · admin: `{{URL}}/wp-admin/` · datele de acces în `.credentials.local`
- **DB:** `{{DB_NAME}}` · **Tema:** `wp-content/themes/{{SLUG}}/` · namespace PHP `{{NAMESPACE}}\` · prefix funcții `{{PREFIX}}_`
- **Pluginuri:** Secure Custom Fields (SCF, necesar), Contact Form 7, Query Monitor (doar local). Recomandate, cu motivul
  fiecăruia: *Aspect → Pluginuri recomandate* (`inc/Admin/Plugins.php`): BiscuitWP (acord cookie-uri), pluginul multilingv
  propriu. Fără ACF Pro, fără WPML, fără Yoast.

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
4. **Template-urile din `templates/` se completează din câmpuri, fără Gutenberg** (`inc/Admin/Editor.php`), la fel ca prima
   pagină. Un template nou primește grupul lui de câmpuri SCF (locație: *Page Template*). Doar dacă template-ul chiar
   are nevoie de editorul de blocuri, pune în antet `Editor: yes` (ca `templates/landing.php`).
5. **Cod în engleză** (fișiere, clase, funcții, comentarii). **Texte pentru oameni în română**, prin `__()` / `esc_html_e()`
   cu text domain `{{SLUG}}` (vor fi traduse de pluginul multilingv propriu).

## Comenzi (din `wp-content/themes/{{SLUG}}/`)

```bash
npm run dev        # Vite pe :5173, hot reload; PHP salvat = pagina se reîncarcă
npm run build      # dist/ pentru producție (obligatoriu înainte de deploy; dist/ nu e în git)
npm run check      # php -l pe toate fișierele + build
npm run lighthouse -- {{URL}}/   # scor mobil, ca PageSpeed; eșuează sub 90 (SEO sub 95)
npm run screenshot -- {{URL}}/   # screenshot.png din prima pagină (când designul e gata)
npm run deploy                   # check + build, apoi arată ce s-ar urca pe server (fără să urce)
npm run deploy -- --go           # urcă tema pe server (rsync), prin alias-ul @live din wp-cli.yml
```

**Deploy:** serverul se scrie o singură dată în `wp-cli.yml` (`@live: ssh: host-alias/cale/public_html`); conexiunea
(user, port, cheie) stă în `~/.ssh/config`. Se urcă doar tema, fără `node_modules`, surse SCSS/JS și configurări.
Fișierele adăugate direct pe server rămân; `--delete` le șterge (doar când știi că nu e nimic acolo de păstrat).
Nu se face deploy cu modificări necomise și niciodată fără să i se ceară lui Claude explicit.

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
- „Setări temă" (pagină de opțiuni): contacte, rețele sociale, nume organizație, imagine și descriere implicite (SEO).
- „SEO" pe orice pagină, articol și termen: `seo_title`, `seo_description`, `seo_image`, `seo_noindex`.
- **Admin compact:** câmpurile scurte (text, email, telefon, link, URL, imagine, da/nu) stau câte 2–3 pe rând, prin
  lățimea câmpului (`"wrapper": {"width": "50"}` / `"33"`). Pe tot rândul doar textele lungi, editoarele și repeater-ele.
  Câmpurile legate stau unul lângă altul (titlu + buton, text + imagine).

## Performanță (PageSpeed 90+) — de respectat la fiecare schimbare

- Fără jQuery în front. JS nou = modul în `src/js/…` legat de HTML prin `data-module="nume"`; se încarcă doar pe paginile
  care îl folosesc. Ce trebuie pe toate paginile se importă direct în `main.js`.
- Bootstrap pe bucăți: activezi un modul în `src/scss/settings/_bootstrap.scss`. CSS-ul nefolosit e scos la build
  (PurgeCSS, `postcss.config.js`); clasele adăugate doar din admin/JS/pluginuri merg în SAFELIST.
- Imagini doar prin `{{PREFIX}}_image()` (srcset, width/height, lazy). Imaginea principală de sus (LCP) cu `$priority = true`.
  Dă întotdeauna `sizes` realist.
- Fonturi doar locale, `woff2`, declarate în `inc/Core/Fonts.php` (preload doar pentru 1–2 fișiere). Fără Google Fonts.
- Fără slidere grele, fără scripturi externe în `<head>`. Un plugin nou: verifică ce încarcă în front (Query Monitor).
- O dimensiune nouă de imagine pentru `srcset`: adaugă și variante mai mici cu **aceleași proporții** (ca `hero`, `hero-lg`,
  `hero-md`); WordPress pune în `srcset` doar dimensiunile cu proporții identice.
- **La fiecare design nou: `npm run lighthouse` pe prima pagină și pe o pagină interioară.** Scorul depinde de design
  (poza principală, fonturi, scripturi externe), nu doar de temă.
- **Imaginea din primul ecran nu se amână niciodată.** Doar cardurile *sigur* aflate sub primul ecran primesc
  `'defer' => true` (`template-parts/components/card.php`); așa nu concurează cu poza principală pe conexiuni lente.
  Pozele din carduri au oricum `fetchpriority="low"`.
- **Hero:** pe telefon primește o imagine verticală (`hero-mobile`, decupată automat din mijloc); dacă subiectul nu e
  la mijloc, se completează câmpul „Imagine pentru telefon”. Calitatea pozelor hero: `Images::HERO_QUALITY`
  (80 implicit; doar pe o pagină grea care nu ajunge la 100 și are gradient închis peste poză: 55–65), apoi
  `wp media regenerate`.
- **WooCommerce** (dacă e activ): `inc/Shop/WooCommerce.php` îi încarcă CSS-ul și JS-ul doar pe paginile magazinului
  (magazin, produs, categorie, coș, finalizare, cont, pagini cu bloc/shortcode WooCommerce). O secțiune a temei care
  arată produse pe altă pagină cere fișierele cu filtrul `{{SLUG}}/woocommerce/load_assets`. Paginile magazinului
  se randează prin `woocommerce.php` (stiluri: `src/scss/pages/_woocommerce.scss`).
- Video de fundal (câmpurile hero_video): pornește la prima interacțiune, nu singur după încărcare; altfel devine
  el LCP-ul, cu secunde mai târziu.
- Elementele create doar din JS (de ex. `canvas` din three.js) se stilizează prin **clasă**, nu prin etichetă: PurgeCSS
  șterge selectorii de etichete care nu apar în PHP/JS.

## SEO

Titlu, descriere, canonical, robots, Open Graph, JSON-LD (Organization, WebSite, WebPage, Article, BreadcrumbList) și
sitemap (`/wp-sitemap.xml`) sunt în `inc/Seo/`. Nu instala Yoast/Rank Math. Un singur `<h1>` pe pagină.
Local, `blog_public` e 0 (site ascuns); pe producție trebuie pus 1 (Setări → Citire).
