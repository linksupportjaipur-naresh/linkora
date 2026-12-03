/*
 * Shrinks Font Awesome to only the icons this project uses (~300 KB of fonts → a few KB).
 *
 * Source (full Font Awesome 6.5.2):  resources/fontawesome/
 * Output (what the site loads):      public/assets/vendor/fontawesome/
 *
 * Run it again whenever you start using a NEW icon (a new "fa-..." class) anywhere:
 *     npm install            (once, installs subset-font)
 *     npm run icons
 *
 * It scans resources/, app/, config/ and public/assets/js/ for "fa-xxx" names.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import subsetFont from 'subset-font';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const src = path.join(root, 'resources/fontawesome');
const out = path.join(root, 'public/assets/vendor/fontawesome');

// 1. Every "fa-name" used in the project
const used = new Set();
const scanDirs = ['resources/views', 'app', 'config', 'public/assets/js'];
function scan(dir) {
    for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
        const p = path.join(dir, e.name);
        if (e.isDirectory()) scan(p);
        else if (/\.(php|js)$/.test(e.name)) for (const m of fs.readFileSync(p, 'utf8').matchAll(/fa-([a-z0-9-]+)/g)) used.add(m[1]);
    }
}
scanDirs.forEach((d) => scan(path.join(root, d)));

// 2. CSS: keep every rule except icon rules (".fa-x:before{content:"\f123"}") for icons nobody uses
const css = fs.readFileSync(path.join(src, 'all.min.css'), 'utf8');
const codepoints = new Set();
let kept = 0, dropped = 0;
const outCss = css.replace(/([^{}]+)\{content:"\\([0-9a-f]+)"\}/g, (rule, selectors, hex) => {
    const sels = selectors.split(',');
    const isIconRule = sels.every((s) => /^\.fa-[a-z0-9-]+:{1,2}before$/.test(s));
    if (!isIconRule) return rule;
    const keep = sels.filter((s) => used.has(s.match(/^\.fa-([a-z0-9-]+)/)[1]));
    if (!keep.length) { dropped++; return ''; }
    kept++;
    codepoints.add(parseInt(hex, 16));
    return `${keep.join(',')}{content:"\\${hex}"}`;
})
    // woff2 only (every supported browser reads it); the .ttf fallbacks are not shipped
    .replace(/,url\(\.\.\/webfonts\/[a-z0-9-]+\.ttf\) format\("truetype"\)/g, '')
    .replace(/font-display:block/g, 'font-display:swap');

fs.mkdirSync(path.join(out, 'css'), { recursive: true });
fs.mkdirSync(path.join(out, 'webfonts'), { recursive: true });
fs.writeFileSync(path.join(out, 'css/all.min.css'), outCss);

// 3. Fonts: keep only the glyphs of the icons above
const text = String.fromCodePoint(...codepoints);
for (const f of fs.readdirSync(path.join(src, 'webfonts')).filter((n) => n.endsWith('.woff2'))) {
    const buf = await subsetFont(fs.readFileSync(path.join(src, 'webfonts', f)), text, { targetFormat: 'woff2' });
    fs.writeFileSync(path.join(out, 'webfonts', f), buf);
    console.log(`${f}: ${(buf.length / 1024).toFixed(1)} KB`);
}
console.log(`Icons kept: ${kept}, removed: ${dropped}. CSS: ${(outCss.length / 1024).toFixed(1)} KB`);
