"""Update-Test: Zustand vorher ↔ nachher vergleichen.

Aufruf: python3 tools/update-test/vergleich.py vorher.json nachher.json

Regeln:
- Alles, was vorher da war, ist nachher unverändert da (Optionen, Einstellungen, Inhalte samt
  Meta-Daten, Begriffe, entschlüsselte Einsendung).
- Neu hinzugekommene Einstellungsbereiche stehen auf ihren Standardwerten (eine neue Funktion
  ändert nichts von selbst, z. B. die Werkzeugleiste bleibt aus).
- Erwartete Änderungen stehen in ERWARTET mit Begründung; alles andere ist ein Fehler.
"""
import json
import sys

# Pfad → Begründung: Änderungen, die ein Update ändern muss.
ERWARTET = {
    "/optionen/wir_mittendrin_modules_rewrite": "Prüfsumme aus aktiven Modulen und Plugin-Version "
    "(ModuleRegistry::maybe_flush); ändert sich mit jeder Version und schreibt die Permalinks einmal neu",
}


def flach(obj, pfad=""):
    if isinstance(obj, dict):
        for k, v in obj.items():
            yield from flach(v, f"{pfad}/{k}")
    elif isinstance(obj, list) and obj and all(isinstance(x, (dict, list)) for x in obj):
        for i, v in enumerate(obj):
            yield from flach(v, f"{pfad}[{i}]")
    else:
        yield pfad, obj


def main():
    vorher = json.load(open(sys.argv[1], encoding="utf-8"))
    nachher = json.load(open(sys.argv[2], encoding="utf-8"))
    print(f"Version vorher: {vorher['versionen']}, nachher: {nachher['versionen']}")
    fehler, neu, erwartet = [], [], []

    alt = dict(flach({k: v for k, v in vorher.items() if k not in ("versionen", "standards")}))
    jetzt = dict(flach({k: v for k, v in nachher.items() if k not in ("versionen", "standards")}))
    for pfad, wert in alt.items():
        grund = next((g for p, g in ERWARTET.items() if pfad.startswith(p)), None)
        if pfad not in jetzt:
            (erwartet if grund else fehler).append(f"fehlt nachher: {pfad} (vorher {wert!r})" + (f" – {grund}" if grund else ""))
        elif jetzt[pfad] != wert:
            (erwartet if grund else fehler).append(f"geändert: {pfad}: {wert!r} → {jetzt[pfad]!r}" + (f" – {grund}" if grund else ""))
    for pfad in jetzt:
        if pfad not in alt:
            neu.append(pfad)

    for bereich, werte in nachher["einstellungen"].items():
        if bereich in vorher["einstellungen"]:
            continue
        if werte != nachher["standards"].get(bereich):
            fehler.append(f"neuer Bereich {bereich} nicht auf Standardwerten: {werte}")
        else:
            print(f"neuer Bereich {bereich}: Standardwerte ✓")

    if not vorher["einsendungen"]:
        fehler.append("keine Einsendung im Ausgangszustand")
    for key, daten in nachher["einsendungen"].items():
        if daten is None:
            fehler.append(f"Einsendung {key} nach dem Update nicht lesbar")

    zahl = {k: len(vorher[k]) for k in ("optionen", "einstellungen", "inhalte", "begriffe", "einsendungen")}
    print(f"Verglichen: {zahl}; {len(alt)} Einzelwerte")
    print(f"Neu nach dem Update (erlaubt): {len(neu)} Werte")
    for z in neu[:40]:
        print("  +", z)
    for z in erwartet:
        print("  erwartet:", z)
    for z in fehler:
        print("FEHLER:", z)
    print("✓ Daten unverändert und lesbar" if not fehler else f"✗ {len(fehler)} Abweichungen")
    return 1 if fehler else 0


if __name__ == "__main__":
    sys.exit(main())
