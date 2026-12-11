import fs from 'node:fs'; import { PNG } from 'pngjs'; import omggif from 'omggif';
const [gifPath, dir] = process.argv.slice(2);
const r = new omggif.GifReader(fs.readFileSync(gifPath));
const W = r.width, H = r.height, buf = new Uint8Array(W * H * 4);
let worst = 0, report = [];
for (let i = 0; i < r.numFrames(); i++) {
  r.decodeAndBlitFrameRGBA(i, buf);
  const png = PNG.sync.read(fs.readFileSync(`${dir}/f${String(i).padStart(2, '0')}.png`));
  let err = 0;
  for (let p = 0; p < buf.length; p += 4) err += Math.abs(buf[p] - png.data[p]) + Math.abs(buf[p+1] - png.data[p+1]) + Math.abs(buf[p+2] - png.data[p+2]);
  const mean = err / (W * H * 3); worst = Math.max(worst, mean);
  report.push(mean.toFixed(2));
}
const a = PNG.sync.read(fs.readFileSync(`${dir}/f00.png`)), b = PNG.sync.read(fs.readFileSync(`${dir}/f04.png`));
let moved = 0; for (let p = 0; p < a.data.length; p += 4) if (Math.abs(a.data[p]-b.data[p]) + Math.abs(a.data[p+1]-b.data[p+1]) + Math.abs(a.data[p+2]-b.data[p+2]) > 30) moved++;
const px = (x, y) => { const o = (y * W + x) * 4; r.decodeAndBlitFrameRGBA(0, buf); return '#' + [buf[o], buf[o+1], buf[o+2]].map(v => v.toString(16).padStart(2, '0')).join(''); };
console.log(`frames=${r.numFrames()} loop=${r.loopCount()} delay=${r.frameInfo(1).delay}cs errore medio per canale (0-255) peggiore=${worst.toFixed(2)}`);
console.log(`pixel cambiati fra frame 0 e 4: ${(moved / (W*H) * 100).toFixed(1)}%`);
console.log(`campioni frame 0 (coordinate viewBox): cielo(300,100)=${px(600,200)} testa(250,130)=${px(500,260)} cappello(240,95)=${px(480,190)} pompon(322,128)=${px(644,256)} regalo(415,270)=${px(830,540)} neve-suolo(300,310)=${px(600,620)}`);
