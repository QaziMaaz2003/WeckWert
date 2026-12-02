// Dumps the React site's content (src/content/*.ts) to wordpress/build/content.json,
// which seed.php turns into WordPress pages, projects and team members.
// usage (from the project root):  node wordpress/build/extract-content.mjs
import { build } from 'esbuild';
import { writeFileSync } from 'node:fs';
import { pathToFileURL } from 'node:url';
import { resolve } from 'node:path';

const out = resolve('wordpress/build/.content-bundle.mjs');
await build({
  stdin: {
    contents: `export * as site from './src/content/site';
export { projects } from './src/content/projects';
export { team } from './src/content/team';`,
    resolveDir: process.cwd(),
    loader: 'ts',
  },
  bundle: true,
  platform: 'node',
  format: 'esm',
  outfile: out,
  logLevel: 'error',
});
const mod = await import(pathToFileURL(out).href);
const json = JSON.parse(JSON.stringify({ site: { ...mod.site }, projects: mod.projects, team: mod.team }));
writeFileSync('wordpress/build/content.json', JSON.stringify(json, null, 1));
import('node:fs').then((fs) => fs.unlinkSync(out));
console.log('content.json written:', Object.keys(json.site).join(', '), '|', json.projects.length, 'projects |', json.team.length, 'team');
