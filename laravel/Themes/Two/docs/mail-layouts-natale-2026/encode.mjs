// uso: node encode.mjs <dir con fNN.png> <out.gif> <ritardo_ms>
import fs from 'node:fs';
import path from 'node:path';
import { PNG } from 'pngjs';
import gifenc from 'gifenc';
const { GIFEncoder, quantize, applyPalette } = gifenc;
const [dir, out, delay] = process.argv.slice(2);
const files = fs.readdirSync(dir).filter(f => /^f\d+\.png$/.test(f)).sort();
const frames = files.map(f => PNG.sync.read(fs.readFileSync(path.join(dir, f))));
const { width, height } = frames[0];
// palette unica su un campione di tutti i fotogrammi: niente sfarfallio di colore fra frame
const sample = new Uint8Array(frames.length * width * height * 4 / 4);
let k = 0;
for (const fr of frames) for (let p = 0; p < fr.data.length && k < sample.length; p += 16) { sample.set(fr.data.subarray(p, p + 4), k); k += 4; }
const palette = quantize(sample, 255, { format: 'rgb565' });
const TRANSPARENT = palette.length; palette.push([255, 0, 255]);
const gif = GIFEncoder();
let prev = null;
frames.forEach((fr, i) => {
  const idx = applyPalette(fr.data, palette.slice(0, TRANSPARENT), 'rgb565');
  let outIdx = idx;
  if (prev) { outIdx = idx.slice(); for (let p = 0; p < idx.length; p++) if (idx[p] === prev[p]) outIdx[p] = TRANSPARENT; }
  gif.writeFrame(outIdx, width, height, { palette: i === 0 ? palette : undefined, delay: Number(delay), repeat: 0, transparent: i > 0, transparentIndex: TRANSPARENT, dispose: 1 });
  prev = idx;
});
gif.finish();
fs.writeFileSync(out, gif.bytes());
console.log(out, width + 'x' + height, frames.length + ' frame', (gif.bytes().length / 1024).toFixed(0) + ' KB');
