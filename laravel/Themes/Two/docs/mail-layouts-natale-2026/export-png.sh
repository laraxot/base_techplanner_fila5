#!/bin/bash
# Esporta SVG in PNG 2× con sfondo trasparente (Gmail e Outlook non mostrano SVG).
# uso: CHROME=<chrome-headless-shell> ./export-png.sh <cartella> <nome> [nome...]   (nome senza .svg)
C=${CHROME:?imposta CHROME al percorso di chrome-headless-shell}
DIR=$1; shift; TMP=$(mktemp -d)
for n in "$@"; do
  read -r w h < <(python3 -c "import re;s=open('$DIR/$n.svg').read();m=re.search(r'width=\"(\d+)\" height=\"(\d+)\"',s);print(int(m[1])*2,int(m[2])*2)")
  printf '<!doctype html><html><head><style>html,body{margin:0;background:transparent}svg{display:block;width:%spx;height:%spx}</style></head><body>%s</body></html>' "$w" "$h" "$(cat "$DIR/$n.svg")" > "$TMP/$n.html"
  timeout 30 "$C" --no-sandbox --hide-scrollbars --default-background-color=00000000 --window-size="$w,$h" --screenshot="$DIR/$n.png" "file://$TMP/$n.html" >/dev/null 2>&1
  echo "$n.png ${w}x${h}"
done
