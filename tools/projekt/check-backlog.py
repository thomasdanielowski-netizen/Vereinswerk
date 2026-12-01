"""Konsistenzprüfung (Plan §27.2, E12.12): Backlog ↔ Anforderungsmatrix ↔ Testkatalog.

Aufruf: python3 tools/projekt/check-backlog.py  (optional WIR_MITTENDRIN_PHASE=<phase>)
Unabhängige Konsistenzprüfung Backlog ↔ Anforderungsmatrix ↔ Testkatalog (liest nur die Markdown-Dateien)."""
import glob
import os
import re
import sys

D = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "..", "docs")
BL = open(f"{D}/projekt/backlog.md", encoding="utf-8").read()
MX = open(f"{D}/projekt/anforderungsmatrix.md", encoding="utf-8").read()
TK = open(f"{D}/tests/testkatalog.md", encoding="utf-8").read()
ADRS = {os.path.basename(p)[:7] for p in glob.glob(f"{D}/adr/ADR-*.md")}

ID_RE = r"(?:A(?:0[1-9]|[1-3]\d|4[0-7])|E(?:0[1-9]|1[0-2])|W(?:0[1-9]|1[0-3]))\.\d\d|Q[1-6]\.\d\d"
TEST_RE = r"T-(?:UNIT|E2E|A11Y|VIS|PERF|SEC|MAN|USER)-[A-Z0-9-]*[A-Z0-9]"
STATUS = {"offen", "in Arbeit", "umgesetzt", "abgenommen", "zurückgestellt (mit Abstimmung)"}
TSTATUS = {"geplant", "automatisiert – bestanden", "automatisiert – fehlgeschlagen", "manuell – bestanden",
           "manuell – fehlgeschlagen", "nicht durchgeführt", "–"}
USER_SCENARIOS = 22  # Anzahl Nutzerszenarien (Plan §20; T-USER-22 seit 28.11.2026)
PHASES = {"1", "1b", "2", "3", "4a", "4b", "5", "6", "7", "8", "9"}
CATS = ("Theme+Plugin", "Theme", "Plugin", "Doku", "Build/CI", "Prozess")
err, warn = [], []


def split_row(line):
    cells = [c.strip() for c in re.split(r"(?<!\\)\|", line.strip())[1:-1]]
    return cells


# ---------------------------------------------------------------- Backlog
rows = {}
order = []
for n, line in enumerate(BL.splitlines(), 1):
    if not re.match(rf"\| ({ID_RE}) \|", line):
        continue
    c = split_row(line)
    if len(c) != 11:
        err.append(f"Backlog Z.{n}: {len(c)} statt 11 Spalten")
        continue
    rid = c[0]
    if rid in rows:
        err.append(f"Backlog: ID doppelt {rid}")
    rows[rid] = dict(text=c[1], prio=c[2], phase=c[3], comp=c[4], deps=c[5], crit=c[6], tests=c[7],
                     ts=c[8], st=c[9], note=c[10])
    order.append(rid)
    if c[2] not in ("P1", "P2", "P3"):
        err.append(f"{rid}: Prio {c[2]!r}")
    if c[9] not in STATUS and not c[9].startswith("verschoben → "):
        err.append(f"{rid}: Status {c[9]!r}")
    if c[8] not in TSTATUS:
        err.append(f"{rid}: Teststatus {c[8]!r}")
    for tok in re.split(r",\s*", c[3]):
        if tok not in PHASES and not re.fullmatch(r"\d–\d", tok):
            err.append(f"{rid}: Phase {tok!r}")
    for comp in c[4].split(";"):
        if not comp.strip().startswith(CATS):
            err.append(f"{rid}: Komponente {comp!r}")
    if not c[6] or c[6] == "–":
        err.append(f"{rid}: Abnahmekriterium fehlt")
    if (c[7] == "–") != (c[8] == "–"):
        err.append(f"{rid}: Test-ID/Teststatus inkonsistent ({c[7]!r} / {c[8]!r})")

groups = {}
for rid in order:
    groups.setdefault(rid.split(".")[0], []).append(rid)
expected = [f"A{i:02d}" for i in range(1, 48)] + [f"E{i:02d}" for i in range(1, 13)] + [f"Q{i}" for i in range(1, 7)] + [f"W{i:02d}" for i in range(1, 14)]
for g in expected:
    if g not in groups:
        err.append(f"Backlog: Bereich {g} fehlt")
        continue
    nums = [int(x.split(".")[1]) for x in groups[g]]
    if nums != list(range(1, len(nums) + 1)):
        err.append(f"Backlog: {g} nicht lückenlos nummeriert")

# Abhängigkeiten
for rid, r in rows.items():
    if r["deps"] == "–":
        continue
    for d in re.split(r",\s*", r["deps"]):
        if re.fullmatch(r"ADR-\d{3}", d):
            if d not in ADRS:
                err.append(f"{rid}: {d} existiert nicht in docs/adr/")
        elif re.fullmatch(ID_RE, d):
            if d not in rows:
                err.append(f"{rid}: Abhängigkeit {d} existiert nicht")
        elif d in groups:
            pass
        else:
            err.append(f"{rid}: Abhängigkeit unbekannt {d!r}")

# Verweise im Freitext (Notizen + Abschnitte 8/9) auf existierende IDs
for m in re.finditer(rf"\b({ID_RE})\b", BL):
    if m.group(1) not in rows:
        err.append(f"Backlog-Text verweist auf unbekannte ID {m.group(1)}")

bl_tests = set()
for rid, r in rows.items():
    if r["tests"] != "–":
        for t in re.split(r",\s*", r["tests"]):
            if not re.fullmatch(TEST_RE, t):
                err.append(f"{rid}: ungültige Test-ID {t!r}")
            bl_tests.add(t)

# ---------------------------------------------------------------- Testkatalog
cat_tests = {}
for line in TK.splitlines():
    m = re.match(rf"\| ({TEST_RE}) \|", line)
    if m:
        c = split_row(line)
        if len(c) != 7:
            err.append(f"Katalog: {m.group(1)} hat {len(c)} Spalten")
        if m.group(1) in cat_tests:
            err.append(f"Katalog: Test-ID doppelt {m.group(1)}")
        cat_tests[m.group(1)] = c
        # „geplant“ oder ein Status aus §2 mit Nachweis in Klammern (seit Paket 8-1); ob der Nachweis
        # existiert, prüft tools/projekt/check-testnachweise.py.
        if c[5] != "geplant" and not re.match(
            r"(automatisiert – (bestanden|fehlgeschlagen)|manuell – (bestanden|fehlgeschlagen)|nicht durchgeführt)(, teilweise)? \(.+\)$",
            c[5],
        ):
            err.append(f"Katalog: {m.group(1)} Status {c[5]!r}")
        if c[2] not in ("automatisiert", "manuell", "Nutzertest"):
            err.append(f"Katalog: {m.group(1)} Art {c[2]!r}")
user_sections = re.findall(r"^### (T-USER-\d\d) – ", TK, re.M)
if user_sections != [f"T-USER-{i:02d}" for i in range(1, USER_SCENARIOS + 1)]:
    err.append(f"Katalog: Nutzerszenarien unvollständig: {user_sections}")
for us in user_sections:
    block = TK.split(f"### {us} – ", 1)[1].split("\n### ", 1)[0]
    for field in ("Aufgabe", "Startzustand", "Erwartetes Ergebnis", "Messgrößen", "Status"):
        if f"| {field}" not in block:
            err.append(f"Katalog: {us} ohne Feld {field}")
    if "SEQ 1–7" not in block:
        err.append(f"Katalog: {us} ohne SEQ")

for t in sorted(bl_tests - set(cat_tests)):
    err.append(f"Test-ID aus Backlog fehlt im Katalog: {t}")
unused = sorted(set(cat_tests) - bl_tests)
if unused:
    warn.append(f"Katalog-Tests ohne Backlog-Bezug: {unused}")

# Katalog-Spalte „Anforderungen“ verweist auf existierende IDs
for t, c in cat_tests.items():
    for m in re.finditer(rf"({ID_RE})", c[6]):
        if m.group(1) not in rows:
            err.append(f"Katalog {t}: unbekannte Anforderung {m.group(1)}")

# ---------------------------------------------------------------- Matrix
mx_groups = {}
for line in MX.splitlines():
    m = re.match(rf"\| ((?:A\d\d|E\d\d|Q\d|W\d\d)): ({ID_RE})(?:–({ID_RE}))? \| (\d+) \|", line)
    if m:
        g, a, b, n = m.group(1), m.group(2), m.group(3) or m.group(2), int(m.group(4))
        mx_groups[g] = (a, b, n)
        c = split_row(line)
        for t in re.split(r",\s*", c[5]) if c[5] != "–" else []:
            if t not in cat_tests:
                err.append(f"Matrix {g}: Test-ID {t} fehlt im Katalog")
for g in expected:
    if g not in mx_groups:
        err.append(f"Matrix: Bereich {g} fehlt")
        continue
    a, b, n = mx_groups[g]
    ids = groups.get(g, [])
    if not ids or (a, b, n) != (ids[0], ids[-1], len(ids)):
        err.append(f"Matrix {g}: {a}–{b} ({n}) passt nicht zum Backlog {ids[:1]}–{ids[-1:]} ({len(ids)})")
for m in re.finditer(rf"\b({ID_RE})\b", MX):
    if m.group(1) not in rows:
        err.append(f"Matrix verweist auf unbekannte ID {m.group(1)}")
for m in re.finditer(TEST_RE, MX):
    if m.group(0) not in cat_tests and not m.group(0).startswith("T-USER-0"):
        pass
mx_tests = set(m.group(0) for m in re.finditer(TEST_RE, MX) if MX[m.end():m.end()+2] != "-*" and MX[m.end():m.end()+3] != "-\\*")  # Wildcards wie T-VIS-SITE-* ausgenommen
for t in sorted(mx_tests - set(cat_tests)):
    if t not in ("T-USER-01", f"T-USER-{USER_SCENARIOS:02d}"):
        err.append(f"Matrix: Test-ID {t} fehlt im Katalog")

# ---------------------------------------------------------------- inhaltliche Stichproben
must_p2 = ["Masonry", "Collage", "Galerie mit Filterfunktion", "Vorher-Nachher", "Parallax", "Kalenderansicht", "Proof-of-Work"]
for k in must_p2:
    hits = [rid for rid, r in rows.items() if k in r["text"] and r["prio"] == "P2"]
    if not hits:
        err.append(f"P2 fehlt: {k}")
    for h in hits:
        if "nur mit Abstimmung" not in rows[h]["note"]:
            err.append(f"{h}: P2-Hinweis fehlt")
# Statusregeln für den laufenden Betrieb (nicht nur Erstanlage):
# - Status „umgesetzt“/„abgenommen“ nur, wenn die erste Phase bereits begonnen hat (Phase-Reihenfolge).
# - Teststatus „bestanden“ ist nur zulässig, wenn ein Nachweis in der Bemerkungsspalte steht (CI-Lauf/Protokoll).
PHASE_ORDER = ["1", "1b", "2", "3", "4a", "4b", "5", "6", "7", "8", "9"]
CURRENT_PHASE = os.environ.get("WIR_MITTENDRIN_PHASE", "1b")
for rid, r in rows.items():
    first = re.split(r",\s*|–", r["phase"])[0].strip()
    if first in PHASE_ORDER and PHASE_ORDER.index(first) > PHASE_ORDER.index(CURRENT_PHASE) and r["st"] not in ("offen", "zurückgestellt (mit Abstimmung)") and not r["st"].startswith("verschoben"):
        err.append(f"{rid}: Status {r['st']} obwohl Phase {first} noch nicht begonnen hat (aktuell {CURRENT_PHASE})")
    if "bestanden" in r["ts"] and not re.search(r"(CI|Protokoll|Lauf|#)", r["note"]):
        err.append(f"{rid}: Teststatus {r['ts']} ohne Nachweis")
for sec in ("## 8. Offene Entscheidungen", "## 9. Bekannte Einschränkungen", "## 10. Änderungsprotokoll", "| 27.11.2026 | Erstanlage"):
    if sec not in BL:
        err.append(f"Backlog: Abschnitt fehlt: {sec}")

# ---------------------------------------------------------------- Ergebnis
print(f"Backlog-Einträge: {len(rows)}  (A: {sum(1 for r in rows if r[0]=='A')}, E: {sum(1 for r in rows if r[0]=='E')}, Q: {sum(1 for r in rows if r[0]=='Q')}, W: {sum(1 for r in rows if r[0]=='W')})")
print(f"Bereiche im Backlog: {len(groups)} / erwartet {len(expected)}; in Matrix: {len(mx_groups)}")
print(f"Test-IDs: Katalog {len(cat_tests)}, im Backlog verwendet {len(bl_tests)}, in Matrix {len(mx_tests & set(cat_tests))}")
for w in warn:
    print("WARNUNG:", w)
if err:
    print(f"FEHLER ({len(err)}):")
    print("\n".join(err[:200]))
    sys.exit(1)
print("Konsistenzprüfung: OK")
