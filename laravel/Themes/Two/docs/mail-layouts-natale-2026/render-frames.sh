#!/bin/bash
# uso: render.sh <svg> <outdir> <larghezza> <frames> <passo_ms>
SVG=$1; OUT=$2; W=$3; N=$4; STEP=$5; H=$(( W * 320 / 600 ))
mkdir -p $OUT; rm -f $OUT/f*.png
python3 - "$SVG" "$OUT" "$W" "$H" <<'PY'
import sys
svg=open(sys.argv[1]).read(); out,w,h=sys.argv[2],sys.argv[3],sys.argv[4]
open(out+'/render.html','w').write('<!doctype html><html><head><meta charset="utf-8"><style>html,body{margin:0;padding:0;overflow:hidden}svg{display:block;width:'+w+'px;height:'+h+'px}</style></head><body>'+svg+'<script>const t=parseFloat(location.hash.slice(1)||"0");document.getAnimations().forEach(a=>{a.pause();a.currentTime=t;});</script></body></html>')
PY
# CHROME: percorso di chrome-headless-shell (es. ~/.cache/puppeteer/chrome-headless-shell/...). Su server senza librerie
# grafiche servono anche le .so di libnss3/libgbm/... in LD_LIBRARY_PATH (vedi README).
C=${CHROME:?imposta CHROME al percorso di chrome-headless-shell}
for i in $(seq 0 $((N-1))); do t=$((i*STEP)); timeout 40 $C --no-sandbox --hide-scrollbars --window-size=$W,$H --virtual-time-budget=1000 --screenshot=$OUT/f$(printf %02d $i).png "file://$OUT/render.html#$t" >/dev/null 2>&1; done
ls $OUT/f*.png | wc -l
