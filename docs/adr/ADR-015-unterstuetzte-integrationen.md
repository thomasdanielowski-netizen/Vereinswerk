# ADR-015: Unterstützte Integrationen mit anderen Plugins

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme, Plugin, CI |

## Kontext

- PA 42 verlangt die Berücksichtigung etablierter Plugins (SEO, Caching, Sicherheit, Backups, SMTP, Mehrsprachigkeit, Cookie-Einwilligung, Spenden, Mitgliederverwaltung, Veranstaltungen, WooCommerce sofern sinnvoll) und eine klare Unterscheidung zwischen **ausdrücklich getesteten** und **grundsätzlich möglichen** Integrationen.
- PA 3: keine kostenpflichtigen Plugins zwingend erforderlich.

## Entscheidung (Vorschlag)

| Kategorie | Plugins |
|---|---|
| **getestet** | Yoast SEO, Rank Math, WP Super Cache, LiteSpeed Cache, WP Mail SMTP, Complianz, Real Cookie Banner, Polylang, UpdraftPlus |
| **grundsätzlich möglich** | WPML, Borlabs Cookie (kostenpflichtig, nicht in CI), GiveWP, The Events Calendar (als Alternative), WooCommerce (nur Basis-Styling, nach 1.0) |

Ergänzende Festlegungen aus dem Plan:
- Consent-Plugins: Wird eines der unterstützten Plugins erkannt (Ziel: Complianz, Real Cookie Banner, Borlabs Cookie), delegiert Wir-mittendrin die Einbettungs-Einwilligung an dieses; **kein eigenes Cookie-Banner** (Plan 14).
- Backups: kein eigenes Backup-System; Dokumentation von UpdraftPlus, BackWPup und hosterseitigen Backups (Plan 18, 18.1).
- Weiterleitungen: Empfehlung „Redirection“ oder Serverregel (Plan 19).
- Erweiterungspunkte für Spenden, Mitgliedschaft und Veranstaltungsanmeldung über Filter (`wir_mittendrin_donation_providers`, `wir_mittendrin_membership_providers`, `wir_mittendrin_event_registration_providers`).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Eigene Lösungen für Cookie-Consent, Backup, SEO, Ticketing, Zahlungen, Mitgliederverwaltung, Shop | verworfen: „Bewusst nicht entwickelt“, stattdessen Erweiterungspunkte (Plan 3) |

## Konsequenzen

**Positiv**
- Klare Erwartung für Anwender, welche Kombinationen geprüft sind.

**Negativ / Risiken**
- Getestete Integrationen erzeugen dauerhaften CI- und Pflegeaufwand.
- Kostenpflichtige Plugins (Borlabs) können nicht in CI geprüft werden.

## Offene Punkte und Validierung

- Liste der Consent-Plugins wird in Phase 6 verifiziert (Plan 14).
- Ob Polylang/WPML besondere Anpassungen erfordern: offen.
- Test-IDs pro Integration noch zu vergeben (Testkatalog).

## Verweise

- Plan Abschnitte 3, 13.3, 14, 18, 18.1, 19, 24
- Projektauftrag Abschnitte 3, 42
- Verwandt: ADR-014, ADR-007
