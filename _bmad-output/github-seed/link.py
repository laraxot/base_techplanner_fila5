#!/usr/bin/env python3
"""Tie the discussions of laraxot/base_techplanner_fila5 to their milestones.

Modes: dry (default), apply, verify, selftest. Only additive or reversible writes:
reopen milestones that hold issues, restore this run's own issue placements, label
each discussion with the milestone its body points to, append the filtered link to
milestone descriptions. Nothing is created except missing labels; nothing is deleted.
"""
import json
import re
import subprocess
import sys
import time
from datetime import datetime, timezone

OWNER, NAME = "laraxot", "base_techplanner_fila5"
REPO = f"{OWNER}/{NAME}"
MINIMUM = 10
QUIET_SECONDS = 300
OWN_PLACEMENTS = {10: [13, 16, 20, 21, 23, 42, 45]}
MOVED = {41: 6, 6: 7}  # discussion -> milestone, for labels this run had put under another theme
NUMBERS = range(1, 14)


def label(number: int) -> str:
    return f"ms-q{number:02d}"


def link(number: int) -> str:
    return f"https://github.com/{REPO}/discussions?discussions_q=label%3A{label(number)}"


def gh(args: list[str], payload: dict | None = None) -> object:
    for attempt in range(5):
        run_ = subprocess.run(["gh", "api", *args, *(["--input", "-"] if payload is not None else [])],
                              input=None if payload is None else json.dumps(payload),
                              capture_output=True, text=True)
        if run_.returncode == 0:
            return json.loads(run_.stdout or "null")
        if "rate limit" not in (run_.stderr + run_.stdout).lower() or attempt == 4:
            sys.exit(f"gh {' '.join(args)} failed: {run_.stderr.strip()[:300]}")
        time.sleep(60 * (attempt + 1))


def graphql(query: str, **variables: object) -> dict:
    return gh(["graphql"], {"query": query, "variables": variables})["data"]


def pages(field: str, selection: str) -> list[dict]:
    items, cursor = [], None
    while True:
        page = graphql("query($c:String){repository(owner:\"%s\",name:\"%s\"){%s(first:100,after:$c)"
                       "{pageInfo{hasNextPage endCursor} nodes{%s}}}}" % (OWNER, NAME, field, selection),
                       c=cursor)["repository"][field]
        items += page["nodes"]
        if not page["pageInfo"]["hasNextPage"]:
            return items
        cursor = page["pageInfo"]["endCursor"]


def state() -> tuple[dict, list, list, dict]:
    milestones = {m["number"]: m for m in pages("milestones", "number title state description")}
    issues = pages("issues", "number title createdAt milestone{number}")
    discussions = pages("discussions", "id number createdAt body labels(first:20){nodes{id name}}")
    labels = {l["name"]: l for l in pages("labels", "id name color")}
    return milestones, issues, discussions, labels


def target(discussion: dict) -> int | None:
    """The milestone a discussion belongs to: forced move, else the one its body points to."""
    if discussion["number"] in MOVED:
        return MOVED[discussion["number"]]
    found = set(re.findall(rf"github\.com/{REPO}/milestone/(\d+)\b", discussion["body"] or ""))
    return int(found.pop()) if len(found) == 1 else None


def names(discussion: dict) -> dict[str, str]:
    return {l["name"]: l["id"] for l in discussion["labels"]["nodes"]}


def run(write: bool) -> None:
    milestones, issues, discussions, labels = state()
    newest = max(i["createdAt"] for i in issues + discussions)
    age = (datetime.now(timezone.utc) - datetime.fromisoformat(newest.replace("Z", "+00:00"))).total_seconds()
    if write and age < QUIET_SECONDS:
        sys.exit(f"someone created an item {int(age)}s ago, nothing written")
    done = dict.fromkeys(("labels", "reopened", "placed", "labelled", "unlabelled", "linked"), 0)

    def act(kind: str, call) -> None:
        done[kind] += 1
        if write:
            call()
            time.sleep(1.2)

    ids = {name: l["id"] for name, l in labels.items()}
    for n in NUMBERS:
        if label(n) not in ids:
            def create(n=n):
                made = gh([f"repos/{REPO}/labels", "-X", "POST"],
                          {"name": label(n), "color": labels[label(1)]["color"],
                           "description": f"Discussion della milestone {n}"})
                ids[made["name"]] = made["node_id"]
            act("labels", create)
    held = {n: sum((i["milestone"] or {}).get("number") == n for i in issues) for n in NUMBERS}
    for n in NUMBERS:
        if milestones[n]["state"] == "CLOSED" and held[n]:
            act("reopened", lambda n=n: gh([f"repos/{REPO}/milestones/{n}", "-X", "PATCH"], {"state": "open"}))
    placed = {i["number"]: i["milestone"] for i in issues}
    for n, numbers in OWN_PLACEMENTS.items():
        for number in numbers:
            if placed[number] is None:
                act("placed", lambda number=number, n=n: gh([f"repos/{REPO}/issues/{number}", "-X", "PATCH"],
                                                            {"milestone": n}))
    managed = {label(n) for n in NUMBERS}
    for d in discussions:
        n = target(d)
        if n is None:
            continue
        stale = [i for name, i in names(d).items() if name in managed - {label(n)}]
        if stale:
            act("unlabelled", lambda d=d, stale=stale: graphql(
                "mutation($i:ID!,$l:[ID!]!){removeLabelsFromLabelable(input:{labelableId:$i,labelIds:$l})"
                "{clientMutationId}}", i=d["id"], l=stale))
        if label(n) not in names(d):
            act("labelled", lambda d=d, n=n: graphql(
                "mutation($i:ID!,$l:[ID!]!){addLabelsToLabelable(input:{labelableId:$i,labelIds:$l})"
                "{clientMutationId}}", i=d["id"], l=[ids[label(n)]]))
    for n in NUMBERS:
        if link(n) not in (milestones[n]["description"] or ""):
            def append(n=n):
                current = gh([f"repos/{REPO}/milestones/{n}"])["description"] or ""
                if link(n) not in current:
                    gh([f"repos/{REPO}/milestones/{n}", "-X", "PATCH"],
                       {"description": f"{current}\n\nDiscussioni: {link(n)}"})
            act("linked", append)
    print(("applied " if write else "would do ") + " ".join(f"{k}={v}" for k, v in done.items()))


def verify() -> None:
    milestones, issues, discussions, _ = state()
    opened = [m for m in milestones.values() if m["state"] == "OPEN"]
    bad = [] if len(opened) >= MINIMUM else [f"only {len(opened)} open milestones"]
    for m in sorted(opened, key=lambda m: m["number"]):
        n = m["number"]
        titles = [i["title"] for i in issues if (i["milestone"] or {}).get("number") == n]
        tagged = sum(label(n) in names(d) for d in discussions)
        linked = link(n) in (m["description"] or "")
        print(f"m{n:<3} issues {len(titles):3} distinct {len(set(titles)):3} discussions {tagged:3} "
              f"link {'yes' if linked else 'NO'}  {m['title']}")
        if len(set(titles)) < MINIMUM or tagged < MINIMUM or not linked:
            bad.append(f"milestone {n} below target")
    if bad:
        sys.exit("\n".join(bad))
    print(f"ok: {len(opened)} open milestones")


def selftest() -> None:
    body = f"**Milestone:** [x](https://github.com/{REPO}/milestone/13)"
    assert target({"number": 999, "body": body}) == 13
    assert target({"number": 999, "body": body + f" https://github.com/{REPO}/milestone/1"}) is None
    assert target({"number": 999, "body": "no link"}) is None
    assert target({"number": 41, "body": ""}) == 6
    assert label(3) == "ms-q03" and label(13) == "ms-q13"
    print("selftest ok")


if __name__ == "__main__":
    mode = sys.argv[1] if len(sys.argv) > 1 else "dry"
    {"dry": lambda: run(False), "apply": lambda: run(True), "verify": verify, "selftest": selftest}[mode]()
