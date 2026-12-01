"""Nachweis-Abgleich (Paket 8-1): Jede automatisierte Test-ID im Testkatalog hat einen Nachweis.

Aufruf: python3 tools/projekt/check-testnachweise.py [--liste]

Ein Nachweis ist eines von beiden:
  1. Die Test-ID steht wörtlich in einer Testdatei, einem Prüfwerkzeug oder im CI-Workflow
     (tests/, tools/, .github/workflows/). Platzhalter wie `T-VIS-SITE-*` zählen für alle
     IDs, die mit dem Präfix beginnen (Testkatalog §3).
  2. Ein Eintrag in docs/tests/nachweise.json verweist auf eine vorhandene Datei (optional mit
     einem Text, der darin vorkommen muss, z. B. ein Testname) oder auf einen CI-Job.

Deckt ein Nachweis nur einen Teil der Beschreibung ab, steht der Eintrag als Objekt
{"belege": [...], "luecke": "…"} in nachweise.json. Solche IDs werden als „teilweise“ ausgewiesen;
im Katalog darf ihr Status dann nicht ohne den Zusatz „teilweise“ als bestanden gelten.

IDs aus Phase 9 und ausdrücklich zurückgestellte IDs (Abschnitt `spaeter`) werden gesondert
ausgewiesen und zählen nicht als fehlend. Fehlt für eine andere automatisierte ID ein Nachweis,
endet das Werkzeug mit Code 1. Steht im Katalog „automatisiert – bestanden“ ohne Nachweis,
ebenfalls.
"""
import json
import os
import re
import signal
import sys

ROOT = os.path.normpath(os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", ".."))
KATALOG = os.path.join(ROOT, "docs", "tests", "testkatalog.md")
NACHWEISE = os.path.join(ROOT, "docs", "tests", "nachweise.json")
CI = os.path.join(ROOT, ".github", "workflows", "ci.yml")
QUELLEN = ("tests", "tools", os.path.join(".github", "workflows"))
ENDUNGEN = (".php", ".js", ".mjs", ".cjs", ".py", ".yml", ".yaml", ".sh", ".json")
AUSNAHMEN = ("node_modules", "__snapshots__", "vendor", os.path.join("tools", "projekt"))
ID_RE = re.compile(r"T-(?:UNIT|E2E|A11Y|VIS|PERF|SEC)-[A-Z0-9-]*[A-Z0-9](?:-\*)?")

err = []


def katalog():
    """Automatisierte Tests: ID → (Phase, Status)."""
    ids = {}
    for line in open(KATALOG, encoding="utf-8"):
        if not line.startswith("| T-"):
            continue
        c = [x.strip() for x in line.strip().strip("|").split("|")]
        if len(c) < 7 or c[2] != "automatisiert":
            continue
        ids[c[0]] = (c[4], c[5])
    return ids


def ids_im_code():
    """Welche IDs stehen in welchen Dateien (relativ zu ROOT)."""
    fund = {}
    for quelle in QUELLEN:
        for base, dirs, files in os.walk(os.path.join(ROOT, quelle)):
            rel = os.path.relpath(base, ROOT)
            if any(a in rel.split(os.sep) or rel.startswith(a) for a in AUSNAHMEN):
                dirs[:] = []
                continue
            for f in files:
                if not f.endswith(ENDUNGEN):
                    continue
                pfad = os.path.join(base, f)
                try:
                    text = open(pfad, encoding="utf-8").read()
                except (UnicodeDecodeError, OSError):
                    continue
                for m in set(ID_RE.findall(text)):
                    fund.setdefault(m, set()).add(os.path.relpath(pfad, ROOT))
    return fund


def ci_jobs():
    jobs = set()
    for line in open(CI, encoding="utf-8"):
        m = re.match(r"^  ([a-z0-9-]+):\s*$", line)
        if m:
            jobs.add(m.group(1))
    return jobs


def pruefe_eintrag(tid, e, jobs):
    """Gibt eine Beschreibung des Nachweises zurück oder None (und vermerkt den Fehler)."""
    if "job" in e:
        if e["job"] not in jobs:
            err.append(f"{tid}: CI-Job „{e['job']}“ gibt es in ci.yml nicht")
            return None
        return f"CI-Job {e['job']}"
    pfad = os.path.join(ROOT, e.get("datei", ""))
    if not e.get("datei") or not os.path.isfile(pfad):
        err.append(f"{tid}: Datei „{e.get('datei')}“ fehlt")
        return None
    text = e.get("enthaelt")
    if text and text not in open(pfad, encoding="utf-8").read():
        err.append(f"{tid}: „{text}“ steht nicht in {e['datei']}")
        return None
    return e["datei"] + (f" ({text})" if text else "")


def main():
    liste = "--liste" in sys.argv
    tests = katalog()
    code = ids_im_code()
    jobs = ci_jobs()
    daten = json.load(open(NACHWEISE, encoding="utf-8"))
    phase9 = set(daten.get("phase9", []))
    spaeter = daten.get("spaeter", {})
    zuordnung = daten.get("nachweise", {})

    for tid in list(zuordnung) + list(phase9) + list(spaeter):
        if tid not in tests:
            err.append(f"nachweise.json: {tid} ist kein automatisierter Test im Katalog")
    for tid in phase9:
        if tid in tests and tests[tid][0] != "9":
            err.append(f"nachweise.json: {tid} steht unter phase9, Katalog nennt Phase {tests[tid][0]}")
    for tid, (phase, _) in tests.items():
        if phase == "9" and tid not in phase9:
            err.append(f"{tid}: Phase 9 im Katalog, fehlt in nachweise.json unter phase9")

    platzhalter = {k[:-1]: v for k, v in code.items() if k.endswith("-*")}
    ergebnis = {"belegt": [], "teilweise": [], "Phase 9": [], "später": [], "fehlt": []}
    for tid, (phase, status) in sorted(tests.items()):
        belege = sorted(code.get(tid, set()))
        for praefix, dateien in platzhalter.items():
            if tid.startswith(praefix):
                belege += sorted(dateien)
        eintrag = zuordnung.get(tid, [])
        luecke = eintrag.get("luecke") if isinstance(eintrag, dict) else None
        for e in (eintrag.get("belege", []) if isinstance(eintrag, dict) else eintrag):
            b = pruefe_eintrag(tid, e, jobs)
            if b:
                belege.append(b)
        if belege and luecke:
            art = "teilweise"
            belege.append("Lücke: " + luecke)
        elif belege:
            art = "belegt"
        elif tid in phase9:
            art = "Phase 9"
        elif tid in spaeter:
            art = "später"
            belege = [spaeter[tid]]
        else:
            art = "fehlt"
        ergebnis[art].append((tid, belege))
        if status.startswith("automatisiert – bestanden") and art not in ("belegt", "teilweise"):
            err.append(f"{tid}: Status „automatisiert – bestanden“ ohne Nachweis")
        if status.startswith("automatisiert – bestanden") and art == "teilweise" and "teilweise" not in status:
            err.append(f"{tid}: nur teilweise belegt, Status muss „teilweise“ nennen")

    if liste:
        for art, eintraege in ergebnis.items():
            for tid, belege in eintraege:
                print(f"{art:9} {tid:34} {'; '.join(belege)}")
    for tid, _ in ergebnis["fehlt"]:
        err.append(f"{tid}: kein Nachweis (Testdatei, Prüfwerkzeug oder CI-Job)")

    zahl = ", ".join(f"{len(v)} {k}" for k, v in ergebnis.items())
    print(f"Nachweis-Abgleich: {len(tests)} automatisierte Tests – {zahl}")
    for e in err:
        print("FEHLER:", e)
    return 1 if err else 0


if __name__ == "__main__":
    signal.signal(signal.SIGPIPE, signal.SIG_DFL)
    sys.exit(main())
