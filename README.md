# wp-boilerplate

Punctul de plecare pentru site-urile WordPress ale lui **Sergiu Pascaru**: tema **Temelie**, rapidă și prietenoasă cu SEO, plus
un script care creează tot site-ul în MAMP dintr-o singură comandă.

- **Temă:** Vite, Bootstrap 5 importat pe bucăți și curățat la build (PurgeCSS), fără jQuery, PHP cu namespace.
- **Câmpuri:** Secure Custom Fields (SCF), salvate ca JSON în temă.
- **WooCommerce, dacă e instalat:** tema îl detectează singură, îi dă layout-ul ei și îi încarcă fișierele (3 CSS,
  jQuery, ~7 scripturi, inclusiv sourcebuster.js cu cookie-urile lui) doar pe paginile magazinului.
- **SEO în temă:** titlu, descriere, canonical, Open Graph, JSON-LD, sitemap. Fără Yoast sau Rank Math.
- **Viteză:** testat cu Lighthouse pe mobil, la 100 / 100 / 100 / 100 (Performance, Accessibility, Best Practices, SEO),
  inclusiv pe un demo greu (video în hero, model 3D, animații). Hero cu imagine separată pentru telefon și video care
  pornește la prima interacțiune; cardurile de sub primul ecran își pot amâna pozele (`'defer' => true`).

## Site nou

Din Claude Code:

```
/wp-new client.md --title "Numele clientului"
```

Sau direct:

```bash
scripts/new-site.sh client.md --title "Numele clientului"
```

Rezultatul e `http://localhost:8888/client.md`, cu:

- WordPress în română, baza de date `wp_client_md` și un `wp-config.php` local (debug în log);
- pluginurile din `plugins.txt`;
- tema copiată în `wp-content/themes/client-md` și redenumită: namespace `ClientMd\`, funcții `client_md_*`;
- paginile Acasă, Noutăți și Contact (cu formular), plus meniul principal; prima pagină și template-urile din
  `templates/` se completează din câmpuri, fără Gutenberg;
- `CLAUDE.md` cu regulile proiectului, `.gitignore` (doar codul nostru intră în git) și primul commit;
- parola de admin în `.credentials.local`.

### Ordinea instalării

1. WordPress (în română), `wp-config.php` local și baza de date.
2. Setările: fus orar, permalinks, comentarii închise, conținutul demo șters.
3. Pluginurile din `plugins.txt`, cu traducerile lor, apoi activarea. Implicit: SCF, Contact Form 7, Query Monitor.
4. Tema: copiată, redenumită, activată, `npm install` și build.
5. Paginile Acasă, Noutăți și Contact, plus meniul.
6. `CLAUDE.md`, `.gitignore`, primul commit.

Restul pluginurilor (BiscuitWP pentru cookie-uri, pluginul multilingv, SVG Support) se instalează cu un click din
*Aspect → Pluginuri recomandate*, unde scrie și de ce e nevoie de fiecare. Dacă SCF lipsește, adminul afișează un
avertisment.

Scriptul nu suprascrie nimic: se oprește dacă folderul sau baza de date există deja.

Opțiuni: `--title`, `--email` (implicit `git config user.email`), `--user` (implicit utilizatorul macOS),
`--locale` (implicit `ro_RO`), `--no-build`. Pentru MAMP cu alte setări: `MAMP_PORT`, `DB_HOST`, `DB_USER`, `DB_PASS`.

### Comanda /wp-new pentru Claude Code (o singură dată)

```bash
ln -s ~/Dropbox/MAMP/htdocs/wp-boilerplate/claude/wp-new.md ~/.claude/commands/wp-new.md
```

## Structura temei

Fiecare bucată are același nume în fiecare folder, ca să știi mereu unde să editezi:

```
theme/
├── style.css  functions.php  theme.json
├── header.php  footer.php  index.php  front-page.php  page.php  single.php  archive.php  search.php  404.php
├── templates/                  contact.php, landing.php      (Template Name: se aleg din editor)
├── template-parts/
│   ├── sections/               hero.php, services.php, cta.php
│   └── components/             card.php, breadcrumb.php, pagination.php
├── src/
│   ├── scss/
│   │   ├── main.scss           ordinea fișierelor
│   │   ├── settings/           _variables.scss (culori, fonturi), _bootstrap.scss (ce părți din Bootstrap)
│   │   ├── base/  layout/      _header.scss ↔ header.php, _footer.scss ↔ footer.php
│   │   ├── sections/           _hero.scss ↔ template-parts/sections/hero.php
│   │   ├── components/         _card.scss ↔ template-parts/components/card.php
│   │   ├── pages/              _single.scss ↔ single.php
│   │   └── templates/          _contact.scss ↔ templates/contact.php
│   ├── js/                     main.js + sections/, components/, templates/ (se încarcă doar unde e nevoie)
│   ├── fonts/  images/
├── inc/                        Core/, Seo/, Nav/, PostTypes/, Forms/, helpers.php
└── acf-json/                   grupurile de câmpuri SCF
```

## Lucrul pe temă

```bash
npm run dev          # Vite + hot reload (WordPress îl detectează singur prin .vite-hot)
npm run build        # dist/ pentru producție
npm run check        # php -l pe toate fișierele + build
npm run lighthouse -- http://localhost:8888/client.md/
npm run screenshot -- http://localhost:8888/client.md/   # screenshot.png al temei, din prima pagină
npm run deploy                   # verificare + build, apoi arată ce s-ar urca (mod de probă)
npm run deploy -- --go           # urcă tema pe server
```

## Deploy

Serverul se completează o singură dată în `wp-cli.yml`, în rădăcina site-ului:

```yaml
@live:
  ssh: host-alias/home/user/domains/client.md/public_html
```

`host-alias` e un `Host` din `~/.ssh/config` (cu user, port și cheie); în proiect nu ajunge nicio parolă. Același
alias merge și pentru `wp @live …`.

`npm run deploy` rulează `npm run check` (php -l + build), apoi `rsync` doar pentru tema din
`wp-content/themes/<temă>/`: fără `node_modules`, surse SCSS/JS, scripturi și configurări; fișiere 644, foldere 755.
Implicit e mod de probă; `-- --go` urcă de-adevăratelea, iar la final golește cache-ul cu `wp @live cache flush`.

| Opțiune | Ce face |
|---|---|
| `--go` | urcă de-adevăratelea |
| `--delete` | șterge de pe server fișierele temei care nu mai există local (altfel rămân) |
| `--target host:/cale` | altă destinație (de ex. un server de test) sau un folder local |
| `--skip-check` | sare peste verificare și build (doar dacă tocmai le-ai rulat) |

Deploy-ul refuză să pornească dacă rulează `npm run dev`.

## Licență

Tema e sub GPL-2.0-or-later, ca orice temă WordPress.
