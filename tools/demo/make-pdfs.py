#!/usr/bin/env python3
"""Beispiel-Dokumente für den Downloadbereich der Demo-Sets (A37.16), selbst erstellt (CC0).

Schreibt plugins/wir-mittendrin-core/demo/_shared/dokumente/*.pdf – kurze, deutlich als
Beispiel gekennzeichnete Dokumente ohne echten Verein.
"""

import os

from reportlab.lib.pagesizes import A4
from reportlab.lib.units import mm
from reportlab.pdfgen import canvas

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(ROOT, "plugins/wir-mittendrin-core/demo/_shared/dokumente")

DOCS = {
    "satzung": ("Satzung (Beispiel)", ["§ 1 Name, Sitz: Der Verein führt einen erfundenen Namen und hat seinen Sitz in Beispielstadt.",
                                       "§ 2 Zweck: Der Verein fördert das Miteinander in seiner Nachbarschaft.",
                                       "§ 3 Mitgliedschaft: Mitglied kann jede natürliche und juristische Person werden.",
                                       "§ 4 Organe: Mitgliederversammlung und Vorstand."]),
    "geschaeftsordnung": ("Geschäftsordnung (Beispiel)", ["1. Der Vorstand trifft sich einmal im Monat.", "2. Beschlüsse werden mit einfacher Mehrheit gefasst."]),
    "beitragsordnung": ("Beitragsordnung (Beispiel)", ["Mitglied: 24 Euro im Jahr", "Ermäßigt: 12 Euro im Jahr", "Familie: 36 Euro im Jahr", "Fördermitglied: ab 60 Euro im Jahr"]),
    "mitgliedsantrag": ("Mitgliedsantrag (Beispiel)", ["Name: ______________________", "Anschrift: ______________________", "E-Mail: ______________________", "Datum, Unterschrift: ______________________"]),
    "foerdermitgliedschaft": ("Antrag auf Fördermitgliedschaft (Beispiel)", ["Ich möchte den Verein mit einem regelmäßigen Beitrag unterstützen.", "Betrag im Jahr: ________ Euro"]),
    "sepa": ("SEPA-Lastschriftmandat (Beispiel)", ["Gläubiger-ID: DE00ZZZ00000000000 (Beispiel)", "IBAN: ______________________", "Datum, Unterschrift: ______________________"]),
    "jahresbericht-2025": ("Jahresbericht 2025 (Beispiel)", ["Einnahmen und Ausgaben eines erfundenen Vereins.", "Alle Zahlen sind Beispielwerte."]),
    "jahresbericht-2024": ("Jahresbericht 2024 (Beispiel)", ["Einnahmen und Ausgaben eines erfundenen Vereins.", "Alle Zahlen sind Beispielwerte."]),
    "jahresbericht-2023": ("Jahresbericht 2023 (Beispiel)", ["Einnahmen und Ausgaben eines erfundenen Vereins.", "Alle Zahlen sind Beispielwerte."]),
}


def main():
    os.makedirs(OUT, exist_ok=True)
    for key, (title, lines) in DOCS.items():
        path = os.path.join(OUT, key + ".pdf")
        c = canvas.Canvas(path, pagesize=A4, invariant=1)
        c.setTitle(title)
        c.setAuthor("Wir-mittendrin (Demo-Inhalt)")
        c.setFont("Helvetica-Bold", 18)
        c.drawString(25 * mm, 265 * mm, title)
        c.setFont("Helvetica", 11)
        c.drawString(25 * mm, 255 * mm, "Beispieldokument eines erfundenen Vereins – Demo-Inhalt von Wir-mittendrin.")
        y = 240
        for line in lines:
            c.drawString(25 * mm, y * mm, line)
            y -= 9
        c.showPage()
        c.save()
        print("✓", os.path.relpath(path, ROOT), os.path.getsize(path), "Bytes")


if __name__ == "__main__":
    main()
