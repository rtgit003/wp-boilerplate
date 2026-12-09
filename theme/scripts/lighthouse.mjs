// npm run lighthouse -- http://localhost:8888/site/
// Runs Lighthouse (mobile, like PageSpeed Insights) on a page and fails below MIN.

import { execFileSync } from 'node:child_process';

const url = process.argv[2];
const MIN = { performance: 90, accessibility: 90, 'best-practices': 90, seo: 95 };

if (!url) {
  console.error('Usage: npm run lighthouse -- <url>');
  process.exit(1);
}

const json = execFileSync(
  'npx',
  ['--yes', 'lighthouse', url, '--output=json', '--quiet', '--chrome-flags=--headless=new', '--only-categories=performance,accessibility,best-practices,seo'],
  { maxBuffer: 64 * 1024 * 1024 },
).toString();

const { categories, audits } = JSON.parse(json);

// A local copy is "noindex" on purpose (Settings > Reading), which alone costs ~45 SEO points.
const hiddenLocally = audits['is-crawlable']?.score === 0;

let failed = false;
for (const [id, min] of Object.entries(MIN)) {
  const score = Math.round((categories[id]?.score ?? 0) * 100);
  if (id === 'seo' && hiddenLocally) {
    console.log(`- ${categories[id]?.title.padEnd(16)} ${score} (skipped: site is noindex; for a real score run  wp option update blog_public 1)`);
    continue;
  }
  const ok = score >= min;
  failed ||= !ok;
  console.log(`${ok ? '✓' : '✗'} ${categories[id]?.title.padEnd(16)} ${score} (min ${min})`);
}
for (const id of ['largest-contentful-paint', 'cumulative-layout-shift', 'total-blocking-time']) {
  console.log(`  ${audits[id].title}: ${audits[id].displayValue}`);
}
process.exit(failed ? 1 : 0);
