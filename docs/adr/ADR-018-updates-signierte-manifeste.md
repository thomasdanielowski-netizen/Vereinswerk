# ADR-018: Updates über den nativen Upgrader mit Ed25519-signierten Manifesten und Paketen

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen; Spike in Phase 2 ausstehend (Signaturprüfung)** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme, Plugin, Release-Prozess |

## Kontext

- PA 45: nachvollziehbarer Update-Prozess, dokumentierte Releases.
- E8: signierte Release-Manifeste zusätzlich zu SHA-256, sichere Herkunftsprüfung, gegenseitige Kompatibilitätsprüfung Theme ↔ Plugin, verständliche Update-Hinweise mit wichtigsten Änderungen, getrennt konfigurierbare Auto-Updates, Wiederherstellung bei fehlgeschlagenen Updates oder Migrationen, Tests für Updates von älteren Versionen, Schutz vor inkompatiblen Kombinationen; möglichst native Mechanismen; **kein vollständiges eigenes Backup-System**, aber gezielte Sicherung der durch eigene Migrationen betroffenen Daten.
- Eigener Vertrieb über GitHub Releases (ADR-004).

## Entscheidung (Vorschlag)

**Nativer Mechanismus:** `Update URI` im Header; Filter `update_themes_{hostname}` / `update_plugins_{hostname}` liefern Update-Informationen an die normale WordPress-Update-Oberfläche (Dashboard › Aktualisierungen, Auto-Update-Schalter, Upgrader). Kein eigener Installer.

**Herkunftsprüfung:**
- Release-Manifest `release.json` (Version, Paket-URL, SHA-256, Mindestvoraussetzungen, Kompatibilitätsbereich, Hinweise), signiert mit **Ed25519** (`release.json.sig`).
- Fest eingebettete öffentliche Schlüssel in Theme und Plugin (Liste für Schlüsselrotation).
- ZIP ebenfalls signiert. Bevorzugt Core-Signaturprüfung von `download_url()` über `wp_signature_hosts` / `wp_trusted_keys` (Spike: ob sie für Theme- und Plugin-Upgrades greift); sonst eigene Prüfung im Hook `upgrader_pre_download` mit `sodium_crypto_sign_verify_detached` und SHA-256-Abgleich.
- Fehlende oder ungültige Signatur: Update wird **abgebrochen**, mit verständlicher Meldung.
- Signierschlüssel nur offline bzw. als geschütztes CI-Secret; Rotation und Kompromittierung in `docs/entwickler/release.md`.

**Kompatibilität Theme ↔ Plugin:** beide deklarieren eine Integrations-API-Version und einen kompatiblen Versionsbereich der Gegenseite. `upgrader_pre_install` stoppt Updates, die zu einer inkompatiblen Kombination führen („Bitte zuerst Vereinswerk Core auf 1.3 aktualisieren“). Zur Laufzeit wird bei Inkompatibilität nur die Integration deaktiviert, mit Cockpit-Hinweis.

**Hinweise:** deutsche Kurzinfo zu den wichtigsten Änderungen im Update-Dialog und Cockpit; Kennzeichnung von Sicherheitsupdates; Warnung bei Versionen mit Datenmigration.

**Automatische Updates:** native Schalter getrennt für Theme und Plugin; zusätzlich „Nur Fehlerbehebungs- und Sicherheitsupdates automatisch“ (Filter `auto_update_theme`/`auto_update_plugin`, SemVer-Vergleich). Standard: aus, Empfehlung im Cockpit.

**Migrationen und Wiederherstellung:** versioniert, idempotent, schrittweise, fortsetzbar; beim ersten Admin-Request nach dem Update oder per WP-CLI. Vor jedem Schritt Sicherung genau der betroffenen Optionen, Meta und Tabellenzeilen in `vw_migration_backup` (mit Ablaufdatum). Bei Fehler: Rollback des Schritts, Hinweis, alte Datenversion bleibt nutzbar (Lesecode N-1), „Erneut versuchen“. Fehlgeschlagene Paket-Updates fängt der native Rollback bzw. Recovery-Modus auf; manuelles Downgrade per ZIP-Upload ist dokumentiert.

**Backups:** kein eigenes Backup-System; Dokumentation von UpdraftPlus, BackWPup und hosterseitigen Backups mit Checkliste vor Updates.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Eigener Installer/Updater | verworfen: E8 fordert möglichst native Mechanismen |
| Nur SHA-256-Prüfsummen | verworfen: E8 fordert zusätzlich signierte Manifeste (Prüfsumme allein belegt keine Herkunft) |
| Eigenes Backup-System | verworfen: ausdrücklich ausgeschlossen (E8) |

## Konsequenzen

**Positiv**
- Anwender nutzen die gewohnte WordPress-Update-Oberfläche.
- Manipulierte Pakete und inkompatible Kombinationen werden vor der Installation abgefangen.

**Negativ / Risiken**
- Betrieb einer Signierinfrastruktur und Schlüsselrotation.
- Ob die Core-Signaturprüfung für Theme-/Plugin-Upgrades greift, ist offen (Spike); sonst eigene Prüfung in einem Upgrader-Hook.
- N-1-Lesefähigkeit erhöht den Wartungsaufwand des Datenzugriffscodes.

## Offene Punkte und Validierung

- **Spike Phase 2:** Update-Signaturprüfung (`download_url()`-Signaturprüfung, Verifikation an Primärquellen in Phase 1b, ADR-002); Rollback von Auto-Updates verifizieren.
- Tests (Plan 18.1): PHPUnit-Migrationstests mit Fixtures jeder veröffentlichten Schema-Version; E2E: Installation N-1 und N-2 per ZIP, Inhalte anlegen, Update, Prüfung; Negativtests: manipuliertes ZIP, falsche Signatur, inkompatible Kombination, abgebrochene Migration. Test-IDs noch zu vergeben.

## Verweise

- Plan Abschnitte 3, 13, 18, 18.1, 22 (Phase 2, 9)
- Projektauftrag Abschnitt 45; Ergänzung E8
- Verwandt: ADR-002, ADR-004, ADR-017
