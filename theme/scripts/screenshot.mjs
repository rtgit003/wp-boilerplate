// npm run screenshot -- http://localhost:8888/site/
// Photographs the site's home page at 1200x900 into screenshot.png, the image shown in
// Appearance > Themes. Run it once the site has its real design.

import { execFileSync } from 'node:child_process';
import { existsSync } from 'node:fs';
import path from 'node:path';

const url = process.argv[2];
if (!url) {
  console.error('Usage: npm run screenshot -- <home page url>');
  process.exit(1);
}

const candidates = [
  process.env.CHROME_PATH,
  '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
  '/Applications/Chromium.app/Contents/MacOS/Chromium',
  '/usr/bin/google-chrome',
  '/usr/bin/chromium',
  '/usr/bin/chromium-browser',
].filter(Boolean);
const chrome = candidates.find((file) => existsSync(file));
if (!chrome) {
  console.error('Chrome not found. Set CHROME_PATH to the Chrome or Chromium binary.');
  process.exit(1);
}

const out = path.resolve(import.meta.dirname, '..', 'screenshot.png');
execFileSync(
  chrome,
  ['--headless=new', '--disable-gpu', '--hide-scrollbars', '--window-size=1200,900', `--screenshot=${out}`, url],
  { stdio: 'ignore' },
);
console.log(`Saved ${out}`);
