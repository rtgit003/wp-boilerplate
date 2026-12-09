---
description: Creează un site WordPress nou în MAMP din wp-boilerplate (WordPress, DB, pluginuri, temă, git)
argument-hint: <folder> [--title "Nume site"]
allowed-tools: Bash, Read
---

Creează un site WordPress nou din boilerplate-ul lui Sergiu.

Argumente primite: `$ARGUMENTS`

1. Dacă lipsește numele folderului, întreabă-l (devine și URL-ul: `http://localhost:8888/<folder>`). Dacă lipsește
   `--title`, întreabă numele site-ului; dacă Sergiu nu vrea să-l dea, continuă fără (se folosește folderul).
2. Actualizează boilerplate-ul: `git -C ~/Dropbox/MAMP/htdocs/wp-boilerplate pull --ff-only` (dacă nu merge, spune și continuă
   cu ce e local).
3. Rulează scriptul și urmărește-l până la capăt:
   `~/Dropbox/MAMP/htdocs/wp-boilerplate/scripts/new-site.sh $ARGUMENTS`
   Scriptul nu suprascrie nimic: dacă se oprește pentru că folderul sau baza de date există, spune-i lui Sergiu și nu
   șterge nimic singur.
4. La final, verifică: `curl -s -o /dev/null -w "%{http_code}" <URL>` trebuie să dea 200.
5. Raportează scurt: URL-ul site-ului, linkul spre admin, unde e parola (`.credentials.local`, nu o afișa), folderul temei
   și comanda `npm run dev`. Amintește că fișierul `CLAUDE.md` din site conține regulile proiectului.
