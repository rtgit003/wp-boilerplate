// npm run check: PHP syntax of every theme file + a production build.
// Stops at the first problem, so it can run before every deploy.

import { execFileSync } from 'node:child_process';
import { readdirSync, statSync } from 'node:fs';
import path from 'node:path';

const root = path.resolve(import.meta.dirname, '..');
const skip = new Set(['node_modules', 'dist', '.git']);

function phpFiles(dir) {
  return readdirSync(dir).flatMap((name) => {
    if (skip.has(name)) return [];
    const file = path.join(dir, name);
    if (statSync(file).isDirectory()) return phpFiles(file);
    return name.endsWith('.php') ? [file] : [];
  });
}

const files = phpFiles(root);
for (const file of files) {
  try {
    execFileSync('php', ['-l', file], { stdio: 'pipe' });
  } catch (error) {
    console.error(String(error.stdout || error.message));
    process.exit(1);
  }
}
console.log(`PHP: ${files.length} files OK`);

execFileSync('npx', ['vite', 'build'], { cwd: root, stdio: 'inherit' });
