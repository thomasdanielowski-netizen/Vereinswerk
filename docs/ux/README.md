# UX-Entwürfe der Verwaltung (Phase 4a)

Stand: 28.11.2026 · Freigabe der Entwürfe durch den Auftraggeber: **erteilt am 28.11.2026** (Freigabe 6). Sie sind die Referenz für Phase 4b; der erste Nutzertest erfolgt am Produkt in 4b.

| Dokument | Inhalt |
|---|---|
| [entwurf/](entwurf/index.html) | **Klickbarer Entwurf** (statisch gebaut, Beispieldaten; lokal: `npm run build:ux`, dann `npm run start:ux` → http://localhost:8890) |
| [richtlinien.md](richtlinien.md) | Gestaltungsrichtlinien der Verwaltung: Typografie, Abstände, Farben, Zustände, Bewegung, Aktionslogik, Tonalität |
| [benutzerfluesse.md](benutzerfluesse.md) | Abläufe der wichtigsten Nutzerszenarien mit Schrittzahl |
| [abgleich-nutzerszenarien.md](abgleich-nutzerszenarien.md) | Alle 22 Nutzerszenarien × Bildschirme: abgedeckt, Lücke, Phase |
| [einsteiger-checkliste.md](einsteiger-checkliste.md) | Einsteiger-Checkliste je Bildschirm (Q5) |
| [testleitfaden.md](testleitfaden.md), [testprotokoll-vorlage.md](testprotokoll-vorlage.md) | Informeller Test mit 2–3 Personen |

**Quellcode:**
- Bausteine: `packages/admin-ui/` (wandern in Phase 4b in die echte Verwaltung)
- Entwurf: `prototypes/admin/`
- Prüfungen: `tests/ux/`

**Entscheidungen:**
- ADR-020 (Informationsarchitektur, Q4/Q5 konkretisiert)
- ADR-026 (Admin-Designsystem und Bedienbausteine)

**Grenzen des Entwurfs:**
- Beispieldaten, nichts wird gespeichert. Aktionen, die im Produkt neue Fenster öffnen (Vorschau, Mediathek, Website-Editor), melden sich nur mit einem Hinweis.
- Editor-Bildschirme (Seitenaufbau, Slideshow) sind **nachgebildet**. Im Produkt sind es Panels im echten Block-Editor (ADR-016).
- Texte stehen hier direkt auf Deutsch. Im Produkt werden sie englische Quelltexte mit deutscher Übersetzung (ADR-009).
