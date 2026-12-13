#!/usr/bin/env python3
"""Seed milestones, issues and discussions from tracked, unfinished BMAD stories.

Modes: selftest (no network), plan (read only, writes manifest.json),
apply (writes to GitHub from the reviewed manifest, resumable), verify.
"""
from __future__ import annotations

import hashlib
import json
import re
import subprocess
import sys
import time
from pathlib import Path
from urllib.parse import quote

REPO = "laraxot/base_techplanner_fila5"
BRANCH = "dev"
HERE = Path(__file__).resolve().parent
ROOT = HERE.parent.parent
MANIFEST = HERE / "manifest.json"
SIGNATURE = "— Agente (Claude Sonnet 5.5)"
MINIMUM = 10
PACE_SECONDS = 2.0
BACKOFF_SECONDS = (60, 120, 300, 600)

STORY_GLOBS = (
    "laravel/Modules/*/docs/stories/*.story.md",
    "laravel/Modules/*/docs/bmad/stories/*.story.md",
    "laravel/Themes/*/docs/stories/*.story.md",
    "laravel/Themes/*/docs/bmad/stories/*.story.md",
    "docs/stories/*.story.md",
)

QUARTERS = tuple(f"Q{n}" for n in range(1, 11))

NEW_MILESTONES = {
    "Q5": ("Q5 · Front office e SEO",
           "Pagine pubbliche, contenuti CMS, blog, temi e SEO.\n\n"
           "Uscita: le story collegate sono chiuse con verifica sulle pagine pubbliche."),
    "Q6": ("Q6 · Interfaccia Filament e accessibilità",
           "Componenti e risorse Filament, esperienza d'uso e accessibilità.\n\n"
           "Uscita: le story collegate sono chiuse con verifica sull'interfaccia."),
    "Q7": ("Q7 · Traduzioni",
           "Chiavi di traduzione, lingue supportate e modulo Lang.\n\n"
           "Uscita: le story collegate sono chiuse, senza testi fissi né chiavi mancanti nel loro perimetro."),
    "Q8": ("Q8 · Notifiche, code e media",
           "Notifiche, job in coda, media e registro attività.\n\n"
           "Uscita: le story collegate sono chiuse con verifica nei moduli owner."),
    "Q9": ("Q9 · Dominio di business, Geo e Rating",
           "TechPlanner, personale, geolocalizzazione e valutazioni.\n\n"
           "Uscita: le story collegate sono chiuse con i contratti del dominio documentati."),
    "Q10": ("Q10 · Architettura modulare e repository",
            "Confini tra moduli, basi condivise, multi-tenant e igiene dei repository.\n\n"
            "Uscita: le story collegate sono chiuse e le decisioni registrate."),
}

# Existing GitHub items, placed as listed in the plan's code map.
EXISTING_ISSUES = {
    "Q1": (22, 34, 36, 44, 46, 55, 62, 64),
    "Q4": (7, 9, 11, 15, 18, 24, 38, 39),
    "Q5": (1, 2, 3, 40, 61, 63),
    "Q6": (4, 5),
    "Q8": (56,),
    "Q10": (13, 16, 20, 21, 23, 42, 45, 53),
}
EXISTING_DISCUSSIONS = {
    "Q1": (25, 35, 37, 47),
    "Q4": (8, 10, 12, 19),
    "Q5": (41,),
    "Q6": (6,),
    "Q10": (14, 17, 43, 54),
}

# Q1-Q4 take stories by topic (title and file name), preferred in this order.
TOPICS = (
    ("Q3", r"gdpr|privacy|consens|consent|cookie|retention|conservazione|anonim|polic(y|ies)|disclaimer|"
           r"permess|permission|ruol[oi]|\broles?\b|authoriz|autorizz|informativa|trattament"),
    ("Q2", r"\btests?\b|testing|testcase|\bpest\b|coverage|copertura|phpunit|\be2e\b|playwright|invariant"),
    ("Q1", r"phpstan|\bpint\b|phpmd|phpinsights|\bci\b|quality|qualit[aà]|\blint|rector|"
           r"static analysis|analisi statica|type[- ]coverage"),
    ("Q4", r"\bdocs?\b|documenta|\bwiki\b|\badr\b|readme|frontmatter|\bqmd\b|knowledge|second[- ]brain"),
    # The Lang module alone has too few unfinished stories, so translation work elsewhere counts too.
    ("Q7", r"i18n|traduz|tradott|translat|localiz|\blingue\b"),
)
# Q5-Q10 take stories by owner module (also the fallback when a topic quarter is full).
OWNERS = {
    "Q5": ("Cms", "Seo", "Blog", "Theme Two", "Theme Zero", "Theme Meetup", "Theme TwentyOne",
           "Theme Barthelemy", "Theme docs"),
    "Q6": ("UI", "User", "Comment"),
    "Q7": ("Lang",),
    "Q8": ("Notify", "Job", "Media", "Activity"),
    "Q9": ("TechPlanner", "Geo", "Rating", "Employee"),
    "Q10": ("Xot", "Tenant", "AI", "Root"),
}
# The Gdpr module is the privacy topic as a whole.
OWNER_TOPIC = {"Gdpr": "Q3"}
# Decided while reviewing the manifest: content is about policy, though the title does not say it.
TOPIC_OVERRIDE = {
    "laravel/Modules/Blog/docs/stories/0006-inbound-editorial-governance.story.md": "Q3",
    "laravel/Modules/Comment/docs/stories/0016-cmt-019-comment-resource-moderation-blueprint-qa.story.md": "Q3",
}
# Stories rejected while reviewing the manifest (path -> reason).
REVIEW_EXCLUDE = {
    "laravel/Modules/Job/docs/bmad/stories/0005-e1-job-policy-create-deny.story.md": "authorisation finding",
    "laravel/Modules/Gdpr/docs/stories/0010-dcp-135-registrazione-documenti-accettati-termini-e-consensi-registrati.story.md":
        "privacy compliance gap",
    "docs/stories/0006-mobile-ui-ux-pass.story.md": "describes an authorisation hole in a policy",
    "laravel/Modules/AI/docs/stories/0010-user-ids-as-strings.story.md": "records attributed to the wrong user",
    "laravel/Modules/Rating/docs/stories/0004-rating-readme-agnostic-zshrc.story.md": "personal machine configuration",
}

SENSITIVE = re.compile(
    r"secur|sicurezz|vulnerab|\bxss\b|csrf|inject|iniezion|\bidor\b|ssrf|\brce\b|exploit|bypass|"
    r"credenzial|credential|password|passwd|secret|segret(?!eri)|allowlist|deny-default|\btoken|api[ _-]?key|\bleak|espost|esposizion|"
    r"\bexpos|disclosure|privilege|escalat|unauthori[sz]|non autorizzat|backdoor|malware|pentest|"
    r"\bcve-|owasp|sanitiz|harden|breach|violazion|mass[ -]assign|traversal|open redirect|hijack|"
    r"takeover|brute|impersona|private key|chiave privata|\bssh\b|webhook|passport|oauth|\b2fa\b|\botp\b|"
    r"sql grezz|raw sql|whereraw|db::raw|remediation|non conform|falla|attacc|attack|malevol|abus[oi]|"
    r"in chiaro|plaintext|\.env\b|debugbar|app_debug|pubblicamente accessibil|accesso anonimo|"
    r"si fidava|poteva (impostare|approvare|leggere|modificare|cancellare|accedere)",
    re.I,
)

EMAIL = re.compile(r"[\w.+-]+@[\w-]+\.[A-Za-z][\w.-]*")
IPV4 = re.compile(r"(?<![\w.])(?:\d{1,3}\.){3}\d{1,3}(?![\w]|\.\d)")
IPV6 = re.compile(r"(?<![\w:])(?:[0-9a-fA-F]{1,4}:){3,}[0-9a-fA-F]{0,4}|(?<![\w:])::1(?!\w)")
ABS_PATH = re.compile(r"(?<![\w.\-/<\]\)\*>}])/(?=[A-Za-z_.~])"
                      r"|(?<![\w.\-])/(?:var/www|home/|mnt/|etc/|tmp/|usr/|opt/|srv/|root/)"
                      r"|(?<![\w/])~/|\b[A-Za-z]:\\|file://")
STRAY_REF = re.compile(r"#\d+(?![0-9A-Za-z])|\bGH-\d+")
FILE_LINE = re.compile(r"\.(?:php|js|ts|py|sh|json|neon|ya?ml|xml|css|md)\s*(?::|#L)\s*\d+", re.I)
PERSONAL = re.compile(r"zorin|marco76|\+39[\s\d]{6,}|(?<!\d)\d{9,}(?!\d)|p\.? ?iva|codice fiscale", re.I)
URL = re.compile(r"<?\bhttps?://[^\s)>\]`]+>?")

CONTEXT_HEADS = ("context and problem statement", "contesto", "context", "problem statement", "problema", "problem",
                 "scopo", "richiesta / scopo", "richiesta", "user request", "obiettivo", "story", "user story",
                 "perché", "perche",
                 "perche'", "overview", "summary", "intent", "rationale", "sintomo", "causa", "understand",
                 "fase bmad", "stato", "preamble")
# Text left behind by the automatic conversion to MADR: it says nothing about the story.
PLACEHOLDER = re.compile(r"migrazione automatica a MADR|^\s*[-*] (Status quo \(non fare\)|"
                         r"Implementare come descritto nel Decision Outcome)\s*$|TODO: story description|<!--")
OPTION_HEADS = ("considered options", "opzioni considerate", "opzioni", "alternative", "decisioni aperte")
ACCEPT_HEADS = ("acceptance criteria", "criteri di accettazione", "acceptance", "accettazione")

CLOSED_STATUS = re.compile(r"\W*(done|complet|implement|supersed|linked|analysis-complete)")
OPEN_STATUS = (
    (3, re.compile(r"\W*(ready(?!-for-decision)|todo|backlog|proposed|planned|approved)")),
    (2, re.compile(r"\W*(in[-_ ]progress|open|active|pending|draft|needs|ready-for-decision|blocked|"
                   r"planning|deferred|awaiting|investigated)")),
    (1, re.compile(r"\W*(in[-_ ]review|review)")),
)


# ---------------------------------------------------------------- text safety

def neutralise(text: str) -> str:
    """Remove mentions and issue auto-links; keep the words readable."""
    text = re.sub(r"\bGH-(\d+)", r"GH n. \1", text)
    text = re.sub(r"#(\d+)(?![0-9A-Za-z])", r"n. \1", text)
    return text.replace("@", "")


def clean_line(line: str) -> str | None:
    """Return a publishable version of one markdown line, or None to drop it."""
    line = re.sub(r"!\[[^\]]*\]\([^)]*\)", "", line)
    line = re.sub(r"\[\[([^\]|]+)(?:\|[^\]]+)?\]\]", r"\1", line)
    line = re.sub(r"\[([^\]]*)\]\([^)]*\)", r"\1", line)
    if EMAIL.search(line) or PERSONAL.search(line):
        return None
    if URL.search(line):
        return None
    # Raw HTML goes; tags and generics quoted as code stay.
    line = "".join(part if part.startswith("`") else re.sub(r"</?[A-Za-z][^<>]*>", "", part)
                   for part in re.split(r"(`[^`]*`)", line))
    if IPV4.search(line) or IPV6.search(line) or FILE_LINE.search(line) or ABS_PATH.search(line):
        return None
    line = neutralise(line).rstrip()
    return line.replace("<!--", "").replace("-->", "")


def clean_block(lines: list[str], max_lines: int = 14, max_chars: int = 1000) -> list[str]:
    """Clean a section: no code fences, no comments, no tables, bounded size."""
    text = re.sub(r"<!--.*?-->", "", "\n".join(lines), flags=re.S)
    out: list[str] = []
    fenced = False
    size = 0
    for raw in text.split("\n"):
        if re.match(r"\s*(```|~~~)", raw):
            fenced = not fenced
            continue
        if fenced or raw.lstrip().startswith("|") or re.match(r"\s*(---+|\*\*\*+)\s*$", raw):
            continue
        if re.match(r"(<{7}|={7}|>{7})", raw):
            continue
        line = clean_line(re.sub(r"^\s*#{1,6}\s+", "", raw))
        if line is None:
            continue
        if not line.strip() and (not out or not out[-1].strip()):
            continue
        if len(line) > 500:
            line = line[:497].rsplit(" ", 1)[0] + "…"
        if len(out) >= max_lines or size + len(line) > max_chars:
            out.append("…")
            break
        out.append(line)
        size += len(line)
    while out and (not out[-1].strip() or out[-1].rstrip().endswith(":")):
        out.pop()
    return out


def unsafe_findings(text: str) -> list[str]:
    """What the acceptance criteria forbid in any new title or body."""
    checks = (("mention", re.compile("@")), ("email", EMAIL), ("ipv4", IPV4), ("ipv6", IPV6),
              ("absolute path", ABS_PATH), ("stray reference", STRAY_REF))
    return [f"{name}: {m.group(0)!r}" for name, rx in checks if (m := rx.search(text))]


# ---------------------------------------------------------------- stories

def frontmatter(text: str) -> tuple[str, str]:
    m = re.match(r"^---\n(.*?)\n---\n", text, re.S)
    return (m.group(1), text[m.end():]) if m else ("", text)


def story_status(fm: str, body: str) -> str:
    m = re.search(r"^status:[ \t]*(.*)$", fm, re.M)
    if not m:
        m = re.search(r"^[ \t]*(?:[-*>][ \t]+)?(?:\*\*)?(?:Status|Stato)(?:\*\*)?[ \t]*:(?:\*\*)?[ \t]*(.+)$",
                      body, re.M | re.I)
    if not m:
        m = re.search(r"^##+[ \t]*(?:Status|Stato)[ \t]*\n+(.+)$", body, re.M | re.I)
    if not m:
        return ""
    return m.group(1).split("#")[0].strip().strip("\"'*").strip().lower()


def status_rank(status: str) -> int:
    """0 means finished or unknown: the story is not a source."""
    if not status or CLOSED_STATUS.match(status):
        return 0
    return next((rank for rank, rx in OPEN_STATUS if rx.match(status)), 0)


def sections(body: str) -> dict[str, list[str]]:
    """Level 2 sections by normalised heading; "preamble" is the text before the first one."""
    found: dict[str, list[str]] = {"preamble": []}
    current: list[str] | None = found["preamble"]
    fenced = False
    for line in body.split("\n"):
        if re.match(r"\s*(```|~~~)", line):
            fenced = not fenced
        m = None if fenced else re.match(r"^##\s+(.+?)\s*$", line)
        if m:
            key = re.sub(r"\s*(\(.*|[—–-]\s.*|:.*)$", "", m.group(1).strip().lower()).strip()
            current = found.setdefault(key, [])
        elif current is found["preamble"] and re.match(r"^#\s", line):
            continue
        else:
            current.append(line)
    return found


def first_section(found: dict[str, list[str]], heads: tuple[str, ...], at_least: int = 1,
                  **limits: int) -> list[str]:
    """The first section, in heading priority order, with enough publishable text."""
    for head in heads:
        for key, lines in found.items():
            # "contesto agenti" is working notes for agents, not the story's context.
            if (key != head and not key.startswith(head + " ")) or "agenti" in key:
                continue
            block = clean_block([line for line in lines if not PLACEHOLDER.search(line)], **limits)
            if len(" ".join(block)) >= at_least:
                return block
    return []


def owner_of(path: str) -> str:
    parts = path.split("/")
    if parts[0] != "laravel":
        return "Root"
    return parts[2] if parts[1] == "Modules" else f"Theme {parts[2]}"


def story_title(fm: str, body: str, path: str) -> str:
    """Frontmatter title, else the first heading, without the decorations story files carry."""
    m = re.search(r"^title:[ \t]*(.+)$", fm, re.M)
    title = m.group(1).strip() if m else ""
    if title[:1] in "\"'" and title[-1:] == title[:1]:
        title = title[1:-1]
    if not title or title[0] in ">|<" or title.endswith(".md"):
        h1 = re.search(r"^#\s+(.+)$", body, re.M)
        title = h1.group(1) if h1 else Path(path).name.removesuffix(".story.md").replace("-", " ")
    title = re.sub(r"\*\*|`", "", title)
    title = re.sub(r"\s*\.story\b|\[story\]\s*|^\W*bmad story:\s*", "", title.strip(), flags=re.I)
    title = re.sub(r"^(?:story|bmad story)\s*[\d.]*\s*[:—–-]\s*", "", title.strip(), flags=re.I)
    title = re.sub(rf"^{re.escape(owner_of(path))}\s*[:—–-]\s*", "", title, flags=re.I)
    title = re.sub(r"\s+", " ", title).strip(" .\"'")
    return title[:1].upper() + title[1:]


def shorten(text: str, limit: int) -> str:
    return text if len(text) <= limit else text[: limit - 1].rsplit(" ", 1)[0].rstrip(" ,;:—-") + "…"


def classify(path: str, title: str, owner: str) -> list[str]:
    """Quarters this story may serve, preferred first: its topic, then its owner module."""
    if path in TOPIC_OVERRIDE:
        return [TOPIC_OVERRIDE[path]]
    if owner in OWNER_TOPIC:
        return [OWNER_TOPIC[owner]]
    haystack = f"{Path(path).name.removesuffix('.story.md').replace('-', ' ')} {title}".lower()
    found = [quarter for quarter, pattern in TOPICS if re.search(pattern, haystack)]
    return found + [q for q, owners in OWNERS.items() if owner in owners and q not in found]


def parse_story(path: str, text: str) -> tuple[dict | None, str]:
    """Return (story, "") or (None, reason for not using it)."""
    fm, body = frontmatter(text)
    if "Themes/Sixteen/" in path:
        return None, "theme out of scope"
    if Path(path).name.startswith("0000-"):
        return None, "template"
    status = story_status(fm, body)
    rank = status_rank(status)
    if not status or (not rank and not CLOSED_STATUS.match(status)):
        # No recognised status: unfinished only if the story itself lists work still to do.
        rank = 1 if re.search(r"^\s*[-*] \[ \]|^##+\s*(task|aperto|da fare|prossimi|decisioni aperte)",
                              body, re.M | re.I) else 0
        status = "non dichiarato"
    if not rank:
        return None, "finished"
    if path in REVIEW_EXCLUDE:
        return None, "rejected at review"
    if re.search(rf"github\.com/{REPO}/(issues|discussions)/\d+", text):
        return None, "already tracked on GitHub"
    if re.search(r"^(<{7}|>{7}) ", text, re.M):
        return None, "conflict markers"
    raw_title = story_title(fm, body, path)
    if EMAIL.search(raw_title) or IPV4.search(raw_title) or ABS_PATH.search(raw_title) or PERSONAL.search(raw_title):
        return None, "unsafe title"
    found = sections(body)
    context = first_section(found, CONTEXT_HEADS, at_least=80) or first_section(found, CONTEXT_HEADS, at_least=30)
    options = first_section(found, OPTION_HEADS, at_least=30, max_lines=12, max_chars=900)
    accept = first_section(found, ACCEPT_HEADS, at_least=20, max_lines=8, max_chars=700)
    if not context or len(" ".join(context + accept)) < 120:
        return None, "no usable context"
    published = "\n".join([path, raw_title, *context, *options, *accept])
    if SENSITIVE.search(published):
        return None, "sensitive"
    owner = owner_of(path)
    title = neutralise(raw_title)
    quarters = classify(path, title, owner)
    if not quarters:
        return None, "owner not mapped"
    return {
        "path": path, "owner": owner, "quarters": quarters, "title": title,
        "status": neutralise(shorten(status, 40)), "rank": rank,
        "context": context, "options": options, "accept": accept,
    }, ""


# ---------------------------------------------------------------- bodies

def marker(kind: str, path: str) -> str:
    return f"<!-- gh-seed:{kind}:{hashlib.sha1(path.encode()).hexdigest()[:16]} -->"


def quoted(lines: list[str]) -> str:
    return "\n".join(f"> {line}".rstrip() for line in lines)


def render_body(kind: str, story: dict) -> str:
    url = f"https://github.com/{REPO}/blob/{BRANCH}/{quote(story['path'])}"
    parts = [
        marker(kind, story["path"]),
        f"**Story sorgente:** [{story['path']}]({url})\n"
        f"**Area:** {story['owner']} · **Stato dichiarato nella story:** {story['status']}",
        "## Contesto (dalla story)\n\n" + quoted(story["context"]),
    ]
    if kind == "issue":
        if story["accept"]:
            parts.append("## Criteri di accettazione (dalla story)\n\n" + quoted(story["accept"]))
        parts.append("Questa issue traccia il lavoro descritto nella story, che resta la fonte completa.")
    else:
        if story["options"]:
            parts.append("## Opzioni o decisioni aperte (dalla story)\n\n" + quoted(story["options"]))
        else:
            parts.append("La story non elenca opzioni alternative.")
        parts.append("Thread per le decisioni ancora aperte su questo lavoro: osservazioni e scelte qui, "
                     "poi riportate nella story.")
    parts.append("Estratto automatico: alcune righe possono essere omesse.")
    parts.append(f"---\n\n{SIGNATURE}")
    return "\n\n".join(parts) + "\n"


def item_title(kind: str, story: dict) -> str:
    prefix = f"[{story['owner']}] "
    suffix = "" if kind == "issue" else " — decisioni aperte"
    return prefix + shorten(story["title"], 120 - len(prefix) - len(suffix)) + suffix


def discussion_link(quarter: str) -> str:
    return f"https://github.com/{REPO}/discussions?discussions_q=label%3A{label_name(quarter)}"


def label_name(quarter: str) -> str:
    return f"ms-q{int(quarter[1:]):02d}"


def quotas(quarter: str) -> tuple[int, int]:
    """(new issues, new discussions) needed to reach the minimum."""
    return (max(0, MINIMUM - len(EXISTING_ISSUES.get(quarter, ()))),
            max(0, MINIMUM - len(EXISTING_DISCUSSIONS.get(quarter, ()))))


def normalised(text: str, owner: str) -> str:
    text = re.sub(re.escape(owner), "", text, flags=re.I)
    return re.sub(r"[^a-z0-9]+", "", text.lower())


def select(stories: list[dict], taken_titles: set[str]) -> tuple[dict[str, list[dict]], list[str]]:
    """Pick the sources per quarter, scarcest quarter first, spread across owners; report shortages."""
    chosen: dict[str, list[dict]] = {}
    shortages: list[str] = []
    seen: set[str] = set()
    supply = {q: sum(q in s["quarters"] for s in stories) for q in QUARTERS}
    for quarter in sorted(QUARTERS, key=lambda q: supply[q] - max(quotas(q))):
        need = max(quotas(quarter))
        ranked = sorted((s for s in stories if quarter in s["quarters"]),
                        key=lambda s: (-bool(s["options"]), -s["rank"], -bool(s["accept"]), s["path"]))
        picked: list[dict] = []
        # Stories that prefer this quarter first, then those that only fall back to it.
        for preferred in (True, False):
            pool: dict[str, list[dict]] = {}
            for s in ranked:
                if (s["quarters"][0] == quarter) == preferred:
                    pool.setdefault(s["owner"], []).append(s)
            while len(picked) < need and any(pool.values()):
                for owner in sorted(pool):
                    while pool[owner] and len(picked) < need:
                        s = pool[owner].pop(0)
                        keys = {
                            "t:" + normalised(s["title"], s["owner"]),
                            "c:" + normalised(" ".join(s["context"]), s["owner"]),
                            f"f:{s['owner']}/{Path(s['path']).name}",
                        }
                        if keys & seen or any(item_title(k, s) in taken_titles for k in ("issue", "discussion")):
                            continue
                        seen |= keys
                        picked.append(s)
                        break
        if len(picked) < need:
            shortages.append(f"{quarter}: {len(picked)} sources for {need} needed")
        chosen[quarter] = sorted(picked, key=lambda s: (-s["rank"], -bool(s["accept"]), s["path"]))
    return {q: chosen[q] for q in QUARTERS}, shortages


def build_manifest(chosen: dict[str, list[dict]]) -> dict:
    issues, discussions = [], []
    for quarter, stories in chosen.items():
        n_issues, n_discussions = quotas(quarter)
        for kind, bucket, count in (("issue", issues, n_issues), ("discussion", discussions, n_discussions)):
            for s in stories[:count]:
                bucket.append({"quarter": quarter, "story": s["path"], "marker": marker(kind, s["path"]),
                               "title": item_title(kind, s), "body": render_body(kind, s)})
    return {
        "repo": REPO,
        "milestones": [{"quarter": q, "title": t, "description": d} for q, (t, d) in NEW_MILESTONES.items()],
        "issues": issues,
        "discussions": discussions,
    }


def manifest_errors(manifest: dict) -> list[str]:
    errors = []
    if manifest.get("repo") != REPO:
        errors.append("manifest is for another repository")
    for kind, key, index in (("issue", "issues", 0), ("discussion", "discussions", 1)):
        items = manifest[key]
        for quarter in QUARTERS:
            have = sum(i["quarter"] == quarter for i in items)
            if have < quotas(quarter)[index]:
                errors.append(f"{quarter}: {have} new {key}, {quotas(quarter)[index]} needed")
        for field in ("title", "marker", "story"):
            if len({i[field] for i in items}) != len(items):
                errors.append(f"duplicate {field} in {key}")
        for i in items:
            errors += [f"{kind} {i['story']}: {f}" for f in unsafe_findings(i["title"] + "\n" + i["body"])]
            if SENSITIVE.search(i["title"]) or SENSITIVE.search(i["body"]):
                errors.append(f"{kind} {i['story']}: security term")
            if i["marker"] not in i["body"] or not i["body"].rstrip().endswith(SIGNATURE):
                errors.append(f"{kind} {i['story']}: marker or signature missing")
    for m in manifest["milestones"]:
        errors += [f"milestone {m['quarter']}: {f}" for f in unsafe_findings(m["title"] + "\n" + m["description"])]
    return errors


# ---------------------------------------------------------------- GitHub

class GhError(RuntimeError):
    pass


def is_rate_limit(message: str) -> bool:
    return bool(re.search(r"rate limit|secondary limit|abuse detection|submitted too quickly|HTTP 429",
                          message, re.I))


def gh(args: list[str], payload: dict | None = None) -> object:
    """One gh api call; a refused (rate limited) call is retried, any other failure raises."""
    waits = list(BACKOFF_SECONDS)
    while True:
        try:
            proc = subprocess.run(
                ["gh", "api", *args, *(["--input", "-"] if payload is not None else [])],
                input=json.dumps(payload) if payload is not None else None,
                capture_output=True, text=True, timeout=90,
            )
        except subprocess.TimeoutExpired as exc:
            raise GhError(f"timeout on {args[:3]}; re-run to resume") from exc
        if proc.returncode == 0:
            return json.loads(proc.stdout) if proc.stdout.strip() else None
        message = (proc.stderr + proc.stdout).strip()
        if not is_rate_limit(message) or not waits:
            raise GhError(f"gh api {args[:3]} failed: {message[:600]}")
        wait = waits.pop(0)
        print(f"rate limited, waiting {wait}s", flush=True)
        time.sleep(wait)


def write(args: list[str], payload: dict) -> object:
    result = gh(args, payload)
    time.sleep(PACE_SECONDS)
    return result


def graphql(query: str, variables: dict, mutate: bool = False) -> dict:
    call = write if mutate else gh
    return call(["graphql"], {"query": query, "variables": variables})["data"]


def rest_list(path: str) -> list[dict]:
    items: list[dict] = []
    page = 1
    while True:
        sep = "&" if "?" in path else "?"
        batch = gh([f"repos/{REPO}/{path}{sep}per_page=100&page={page}"])
        items += batch
        if len(batch) < 100:
            return items
        page += 1


def list_issues() -> list[dict]:
    """All issues via GraphQL: the REST listing lags by minutes after many writes, which breaks re-runs."""
    owner, name = REPO.split("/")
    query = """query($owner:String!,$name:String!,$after:String){repository(owner:$owner,name:$name){
      issues(first:100,after:$after){pageInfo{hasNextPage endCursor} nodes{number title body milestone{number}}}}}"""
    nodes: list[dict] = []
    after = None
    while True:
        page = graphql(query, {"owner": owner, "name": name, "after": after})["repository"]["issues"]
        nodes += page["nodes"]
        if not page["pageInfo"]["hasNextPage"]:
            return nodes
        after = page["pageInfo"]["endCursor"]


def foreign_milestones(titles: list[str]) -> list[str]:
    """Milestones that reuse a new quarter number under another title: someone else's plan."""
    return [t for t in titles for q, (own, _) in NEW_MILESTONES.items() if t.startswith(f"{q} ·") and t != own]


def list_discussions() -> tuple[str, str, list[dict]]:
    """(repository id, General category id, all discussions)."""
    owner, name = REPO.split("/")
    query = """query($owner:String!,$name:String!,$after:String){repository(owner:$owner,name:$name){
      id discussionCategories(first:25){nodes{id name}}
      discussions(first:100,after:$after){pageInfo{hasNextPage endCursor}
        nodes{id number title body labels(first:50){nodes{name}}}}}}"""
    nodes: list[dict] = []
    after = None
    while True:
        repo = graphql(query, {"owner": owner, "name": name, "after": after})["repository"]
        nodes += repo["discussions"]["nodes"]
        page = repo["discussions"]["pageInfo"]
        if not page["hasNextPage"]:
            break
        after = page["endCursor"]
    general = next((c["id"] for c in repo["discussionCategories"]["nodes"] if c["name"] == "General"), None)
    if general is None:
        raise GhError("no General discussion category")
    return repo["id"], general, nodes


def find_existing(items: list[dict], wanted: dict) -> dict | None:
    return (next((i for i in items if wanted["marker"] in (i.get("body") or "")), None)
            or next((i for i in items if i["title"] == wanted["title"]), None))


# ---------------------------------------------------------------- modes

def tracked_stories() -> list[str]:
    out = subprocess.run(["git", "-C", str(ROOT), "ls-files", "-z", *(f":(glob){g}" for g in STORY_GLOBS)],
                         capture_output=True, text=True, check=True).stdout
    return sorted(p for p in out.split("\0") if p)


def published_paths() -> set[str]:
    """Paths present on the remote-tracking branch, so that story links resolve."""
    remote = subprocess.run(["git", "-C", str(ROOT), "rev-parse", "--abbrev-ref", "@{u}"],
                            capture_output=True, text=True, check=True).stdout.strip()
    out = subprocess.run(["git", "-C", str(ROOT), "ls-tree", "-r", "-z", "--name-only", remote],
                         capture_output=True, text=True, check=True).stdout
    return set(out.split("\0"))


def plan() -> int:
    paths, published = tracked_stories(), published_paths()
    stories, rejected = [], {}
    for path in paths:
        if path not in published:
            rejected["not on the remote"] = rejected.get("not on the remote", 0) + 1
            continue
        story, reason = parse_story(path, (ROOT / path).read_text(encoding="utf-8", errors="replace"))
        if story:
            stories.append(story)
        else:
            rejected[reason] = rejected.get(reason, 0) + 1
    _, _, discussions = list_discussions()
    foreign = {i["title"] for i in [*list_issues(), *discussions] if "gh-seed:" not in (i.get("body") or "")}
    chosen, shortages = select(stories, foreign)
    print(f"stories tracked: {len(paths)}, usable: {len(stories)}")
    print("not used:", json.dumps(rejected, sort_keys=True))
    for q in QUARTERS:
        print(f"  {q}: eligible {sum(q in s['quarters'] for s in stories)}, picked {len(chosen[q])}")
    manifest = build_manifest(chosen)
    errors = shortages + manifest_errors(manifest)
    if errors:
        print("\n".join(errors), file=sys.stderr)
        return 1
    MANIFEST.write_text(json.dumps(manifest, ensure_ascii=False, indent=1) + "\n", encoding="utf-8")
    print(f"manifest: {len(manifest['milestones'])} milestones, {len(manifest['issues'])} issues, "
          f"{len(manifest['discussions'])} discussions")
    return 0


def apply() -> int:
    manifest = json.loads(MANIFEST.read_text(encoding="utf-8"))
    if errors := manifest_errors(manifest):
        print("\n".join(errors), file=sys.stderr)
        return 1
    made = dict.fromkeys(("milestones", "labels", "issues", "discussions"), 0)
    updated = 0

    # Read everything before the first write.
    repo_id, category_id, discussions = list_discussions()
    issues = list_issues()
    labels = {l["name"]: l["node_id"] for l in rest_list("labels")}
    milestones = rest_list("milestones?state=all")
    if foreign := foreign_milestones([m["title"] for m in milestones]):
        print("another writer's milestones are present, nothing written: " + "; ".join(foreign), file=sys.stderr)
        return 1
    by_issue = {i["number"]: i for i in issues}
    by_discussion = {d["number"]: d for d in discussions}
    missing = [f"issue {n}" for ns in EXISTING_ISSUES.values() for n in ns if n not in by_issue]
    missing += [f"discussion {n}" for ns in EXISTING_DISCUSSIONS.values() for n in ns if n not in by_discussion]
    if missing:
        print("expected items not found: " + ", ".join(missing), file=sys.stderr)
        return 1

    for q in QUARTERS:
        name = label_name(q)
        if name not in labels:
            created = write(["-X", "POST", f"repos/{REPO}/labels"],
                            {"name": name, "color": "5319e7", "description": f"Discussioni della milestone {q}"})
            labels[name] = created["node_id"]
            made["labels"] += 1

    numbers: dict[str, int] = {}
    new = {m["quarter"]: m for m in manifest["milestones"]}
    for q in QUARTERS:
        found = next((m for m in milestones if m["title"].startswith(f"{q} ·")), None)
        link = f"Discussioni: {discussion_link(q)}"
        if found is None:
            if q not in new:
                print(f"milestone {q} is missing", file=sys.stderr)
                return 1
            found = write(["-X", "POST", f"repos/{REPO}/milestones"],
                          {"title": new[q]["title"], "description": f"{new[q]['description']}\n\n{link}"})
            made["milestones"] += 1
        elif discussion_link(q) not in (found.get("description") or ""):
            text = "\n\n".join(filter(None, [(found.get("description") or "").rstrip(), link]))
            write(["-X", "PATCH", f"repos/{REPO}/milestones/{found['number']}"], {"description": text})
            updated += 1
        numbers[q] = found["number"]

    def set_milestone(issue: dict, quarter: str) -> int:
        if issue.get("milestone"):
            return 0
        write(["-X", "PATCH", f"repos/{REPO}/issues/{issue['number']}"], {"milestone": numbers[quarter]})
        return 1

    def add_label(discussion: dict, quarter: str) -> int:
        if label_name(quarter) in (l["name"] for l in discussion["labels"]["nodes"]):
            return 0
        graphql("mutation($id:ID!,$labels:[ID!]!){addLabelsToLabelable(input:{labelableId:$id,labelIds:$labels})"
                "{clientMutationId}}", {"id": discussion["id"], "labels": [labels[label_name(quarter)]]}, True)
        return 1

    for q, ns in EXISTING_ISSUES.items():
        updated += sum(set_milestone(by_issue[n], q) for n in ns)
    for q, ns in EXISTING_DISCUSSIONS.items():
        updated += sum(add_label(by_discussion[n], q) for n in ns)

    for done, item in enumerate(manifest["issues"], 1):
        if found := find_existing(issues, item):
            updated += set_milestone(found, item["quarter"])
            continue
        write(["-X", "POST", f"repos/{REPO}/issues"],
              {"title": item["title"], "body": item["body"], "milestone": numbers[item["quarter"]]})
        made["issues"] += 1
        print(f"issue {done}/{len(manifest['issues'])}", flush=True)

    for done, item in enumerate(manifest["discussions"], 1):
        if found := find_existing(discussions, item):
            updated += add_label(found, item["quarter"])
            continue
        created = graphql(
            "mutation($repo:ID!,$cat:ID!,$title:String!,$body:String!){createDiscussion(input:"
            "{repositoryId:$repo,categoryId:$cat,title:$title,body:$body}){discussion{id}}}",
            {"repo": repo_id, "cat": category_id, "title": item["title"], "body": item["body"]}, True,
        )["createDiscussion"]["discussion"]
        made["discussions"] += 1
        add_label({"id": created["id"], "labels": {"nodes": []}}, item["quarter"])
        print(f"discussion {done}/{len(manifest['discussions'])}", flush=True)

    print(f"created: {sum(made.values())} ({', '.join(f'{k} {v}' for k, v in made.items())}); "
          f"updates to existing items: {updated}")
    return 0


def verify() -> int:
    errors: list[str] = []
    milestones = [m for m in rest_list("milestones?state=open")]
    issues = list_issues()
    _, _, discussions = list_discussions()
    if len(milestones) < MINIMUM:
        errors.append(f"only {len(milestones)} open milestones")
    for m in sorted(milestones, key=lambda m: m["number"]):
        match = re.match(r"(Q\d+) ·", m["title"])
        if not match:
            errors.append(f"unexpected milestone title: {m['title']}")
            continue
        q = match.group(1)
        n_issues = sum((i.get("milestone") or {}).get("number") == m["number"] for i in issues)
        n_disc = sum(label_name(q) in (l["name"] for l in d["labels"]["nodes"]) for d in discussions)
        linked = discussion_link(q) in (m.get("description") or "")
        print(f"{q:4} issues {n_issues:3}  discussions {n_disc:3}  link {'yes' if linked else 'NO'}")
        if n_issues < MINIMUM or n_disc < MINIMUM or not linked:
            errors.append(f"{q} below target")
    for kind, items in (("issue", issues), ("discussion", discussions)):
        seeded = [i for i in items if "<!-- gh-seed:" in (i.get("body") or "")]
        markers = [re.search(r"<!-- gh-seed:[^>]+-->", i["body"]).group(0) for i in seeded]
        titles = [i["title"] for i in items]
        if len(set(markers)) != len(markers):
            errors.append(f"duplicate {kind} markers")
        for i in seeded:
            text = i["title"] + "\n" + i["body"].replace("\r\n", "\n")
            errors += [f"{kind} {i['number']}: {f}" for f in unsafe_findings(text)]
            if titles.count(i["title"]) > 1:
                errors.append(f"{kind} {i['number']}: duplicate title")
            if not text.rstrip().endswith(SIGNATURE):
                errors.append(f"{kind} {i['number']}: signature missing")
        print(f"seeded {kind}s scanned: {len(seeded)}")
    if errors:
        print("\n".join(errors), file=sys.stderr)
        return 1
    print(f"ok: {len(milestones)} open milestones")
    return 0


def selftest() -> int:
    assert neutralise("see #12, GH-3 and @var") == "see n. 12, GH n. 3 and var"
    assert story_title('title: "[STORY] Geo: mappa .story"', "", "laravel/Modules/Geo/docs/stories/a.story.md") == "Mappa"
    assert story_title("title: Chiavi in lang_service.php", "", "docs/stories/a.story.md").endswith("lang_service.php")
    assert clean_line("usa `<x-cms::head>` e <br> qui") == "usa `<x-cms::head>` e  qui"
    assert first_section({"contesto agenti": ["x" * 90], "scopo": ["y" * 90]}, CONTEXT_HEADS, 80) == ["y" * 90]
    assert first_section({"perché": ["x" * 90], "richiesta / scopo": ["y" * 90]}, CONTEXT_HEADS, 80) == ["y" * 90]
    assert status_rank(story_status("", "- Stato: done (2026-10-07)")) == 0
    assert neutralise("colour #0d6efd") == "colour #0d6efd"
    for bad in ("mail a@b.it", "host 10.100.200.15 down", "run in /var/www/x", "open ~/notes", "ref Foo.php:42",
                "see https://example.org/x", "vedi (/etc/hosts)", "tel +39 333 1234567"):
        assert clean_line(bad) is None, bad
    assert clean_line("Il filtro (`laravel/Modules/Lang`) e/o [doc](../a.md)") == \
        "Il filtro (`laravel/Modules/Lang`) e/o doc"
    assert clean_line("ping @someone about #7") == "ping someone about n. 7"
    assert SENSITIVE.search("Fix XSS in form") and SENSITIVE.search("credenziali nel repo")
    assert not SENSITIVE.search("Aggiungere il widget delle scadenze")
    assert clean_block(["a", "```", "secret()", "```", "| t |", "<!-- x", "y -->", "b"]) == ["a", "", "b"] \
        or clean_block(["a", "```", "secret()", "```", "| t |", "<!-- x", "y -->", "b"]) == ["a", "b"]
    assert status_rank("done") == 0 and status_rank("") == 0 and status_rank("done-partial") == 0
    assert status_rank("ready-for-dev") == 3 and status_rank("in_progress") == 2 and status_rank("review") == 1
    context = "La pagina elenco non mostra le scadenze dei controlli e l'ufficio le scopre in ritardo. " * 2
    text = f"---\ntitle: \"Scadenze #4\"\nstatus: proposed\n---\n\n# x\n\n## Context and Problem Statement\n\n{context}\n"
    story, reason = parse_story("laravel/Modules/TechPlanner/docs/stories/scadenze.story.md", text)
    assert story and not reason and story["quarters"] == ["Q9"] and story["title"] == "Scadenze n. 4", reason
    body = render_body("issue", story)
    assert not unsafe_findings(item_title("issue", story) + "\n" + body), unsafe_findings(body)
    assert body.rstrip().endswith(SIGNATURE) and marker("issue", story["path"]) in body
    assert marker("issue", "a") != marker("discussion", "a")
    assert foreign_milestones([NEW_MILESTONES["Q5"][0], "Q1 · altro", "Q8 · Altro piano"]) == ["Q8 · Altro piano"]
    assert parse_story("laravel/Modules/Xot/docs/stories/a.story.md", text.replace("proposed", "done"))[0] is None
    assert parse_story("laravel/Modules/Xot/docs/stories/0000-template.story.md", text)[1] == "template"
    bare = text.replace("status: proposed", "kind: note")
    assert parse_story("laravel/Modules/Xot/docs/stories/a.story.md", bare)[1] == "finished"
    assert parse_story("laravel/Modules/Xot/docs/stories/a.story.md", bare + "\n- [ ] da fare\n")[0]
    migrated = text.replace(context, "Descritto nel Decision Outcome (migrazione automatica a MADR).") \
        + f"\n## Contesto misurato\n\n{context}\n"
    assert parse_story("laravel/Modules/Xot/docs/stories/a.story.md", migrated)[0]["context"] == [context.rstrip()]
    assert parse_story("laravel/Modules/Xot/docs/stories/a.story.md",
                       text.replace("La pagina", "La vulnerabilità"))[1] == "sensitive"
    assert [sum(quotas(q)[i] for q in QUARTERS) for i in (0, 1)] == [67, 86]
    assert classify("laravel/Modules/Rating/docs/stories/phpstan-x.story.md", "x", "Rating") == ["Q1", "Q9"]
    assert len(select([story], set())[1]) == len(QUARTERS)
    two = [dict(story, path="p1"), dict(story, path="p2")]
    assert len(select(two, set())[0]["Q9"]) == 1, "same title and context must be used once"
    wanted = {"marker": "<!-- gh-seed:issue:1 -->", "title": "T"}
    assert find_existing([{"title": "z", "body": "<!-- gh-seed:issue:1 -->"}], wanted)
    assert find_existing([{"title": "T", "body": None}], wanted)
    assert not find_existing([{"title": "z", "body": ""}], wanted)
    assert is_rate_limit("You have exceeded a secondary rate limit") and not is_rate_limit("HTTP 404: Not Found")
    assert unsafe_findings("@x 1.2.3.4 /home/a #5") and not unsafe_findings(f"{discussion_link('Q3')} a/b e/o")
    print("selftest ok")
    return 0


if __name__ == "__main__":
    modes = {"selftest": selftest, "plan": plan, "apply": apply, "verify": verify}
    if len(sys.argv) != 2 or sys.argv[1] not in modes:
        sys.exit(f"usage: seed.py {'|'.join(modes)}")
    try:
        sys.exit(modes[sys.argv[1]]())
    except GhError as error:
        sys.exit(str(error))
