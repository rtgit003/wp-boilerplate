// npm run deploy            -> check + build, then shows what WOULD be uploaded (dry run)
// npm run deploy -- --go    -> uploads the theme for real
//
// Options:
//   --delete          also remove files on the server that no longer exist locally
//                     (off by default: files changed or added on the server stay)
//   --target <dest>   upload somewhere else: "host:/path/to/theme" or a local folder
//   --skip-check      skip php -l + build (only if you just ran them)
//
// The server comes from the @live alias in the site's wp-cli.yml (one level above
// wp-content), the same one `wp @live …` uses:
//
//   @live:
//     ssh: host-alias/home/user/domains/site.md/public_html
//
// The host alias, user, port and key live in ~/.ssh/config, never in the project.
// Only the theme folder is uploaded; WordPress core, plugins and uploads are untouched.

import { execFileSync, spawnSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const theme = path.resolve(import.meta.dirname, '..');
const slug = path.basename(theme);
const siteRoot = path.resolve(theme, '../../..');
const args = process.argv.slice(2);
const go = args.includes('--go');
const del = args.includes('--delete');
const skipCheck = args.includes('--skip-check');
const targetArg = args.includes('--target') ? args[args.indexOf('--target') + 1] : '';

const fail = (message) => {
  console.error(`\n✗ ${message}\n`);
  process.exit(1);
};

// Never ship from a dev session: assets would point at localhost:5173.
if (existsSync(path.join(theme, '.vite-hot'))) {
  fail('Vite dev server is running (.vite-hot exists). Stop `npm run dev` first.');
}

/** @live ssh value from wp-cli.yml -> { host, port, path } */
function liveAlias() {
  const file = path.join(siteRoot, 'wp-cli.yml');
  if (!existsSync(file)) return null;
  const lines = readFileSync(file, 'utf8').split('\n');
  const start = lines.findIndex((line) => /^@live:\s*$/.test(line));
  if (start === -1) return null;
  for (const line of lines.slice(start + 1)) {
    if (/^\S/.test(line)) break; // next top-level key
    const m = line.match(/^\s+ssh:\s*(\S+)/);
    if (!m) continue;
    // WP-CLI format: [user@]host[:port]/path
    const ssh = m[1].match(/^((?:[^@/\s]+@)?[^:/\s]+)(?::(\d+))?(\/.*)$/);
    if (!ssh) fail(`Cannot read "ssh: ${m[1]}" in wp-cli.yml (expected host/path/to/public_html).`);
    return { host: ssh[1], port: ssh[2] || '', path: ssh[3].replace(/\/$/, '') };
  }
  return null;
}

let destination;
let sshCommand = '';
let live = null;
if (targetArg) {
  destination = targetArg.replace(/\/?$/, '/');
} else {
  live = liveAlias();
  if (!live) {
    fail(`No @live alias in ${path.join(siteRoot, 'wp-cli.yml')}.\n  Add one (see the comment in that file), or pass --target host:/path/to/theme.`);
  }
  destination = `${live.host}:${live.path}/wp-content/themes/${slug}/`;
  if (live.port) sshCommand = `ssh -p ${live.port}`;
}

// 1. Check + build (php -l on every file, production build into dist/)
if (!skipCheck) {
  console.log('→ npm run check (php -l + build)…');
  const check = spawnSync('npm', ['run', 'check', '--silent'], { cwd: theme, stdio: 'inherit' });
  if (check.status !== 0) fail('Check failed: nothing was uploaded.');
}
if (!existsSync(path.join(theme, 'dist/.vite/manifest.json'))) fail('dist/ is missing: the build did not run.');

// 2. Warn about uncommitted work (deploy what is in git, ideally)
try {
  const dirty = execFileSync('git', ['status', '--porcelain', '--', '.'], { cwd: theme, encoding: 'utf8' }).trim();
  if (dirty) console.log(`\n⚠ Uncommitted changes in the theme (they will be uploaded too):\n${dirty.split('\n').slice(0, 10).map((l) => '   ' + l).join('\n')}\n`);
} catch {
  // not a git repo: nothing to warn about
}

// 3. rsync
const EXCLUDE = [
  'node_modules/', '.git/', '.gitignore', '.vite-hot', '.DS_Store', '*.map',
  'src/scss/', 'src/js/', 'scripts/', 'vite.config.js', 'postcss.config.js',
  'package.json', 'package-lock.json', 'README.md', '*.log',
];
const rsyncArgs = [
  '-rlptz', '--itemize-changes', '--human-readable', '--stats',
  '--chmod=D755,F644',
  ...EXCLUDE.flatMap((pattern) => ['--exclude', pattern]),
  ...(del ? ['--delete', '--delete-excluded'] : []),
  ...(go ? [] : ['--dry-run']),
  ...(sshCommand ? ['-e', sshCommand] : []),
  theme + '/',
  destination,
];

console.log(`\n→ ${go ? 'UPLOADING' : 'DRY RUN (nothing is uploaded)'}: ${slug} → ${destination}${del ? '  [--delete]' : ''}\n`);
const rsync = spawnSync('rsync', rsyncArgs, { stdio: 'inherit' });
if (rsync.status !== 0) fail(`rsync failed (exit ${rsync.status}). Check the SSH alias and the path.`);

if (!go) {
  console.log('\nThat was a dry run. To upload for real:  npm run deploy -- --go\n');
  process.exit(0);
}

// 4. After upload: flush the object cache on the server, if WP-CLI can reach it.
if (live) {
  const flush = spawnSync('wp', ['@live', 'cache', 'flush'], { cwd: siteRoot, encoding: 'utf8' });
  console.log(flush.status === 0 ? '→ wp @live cache flush: OK' : '→ wp @live cache flush skipped (WP-CLI not reachable on the server).');
}
console.log('\n✓ Deployed. If field groups changed: Custom Fields → Field Groups → Sync on the server.\n');
