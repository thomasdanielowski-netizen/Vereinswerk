# ADR-017: Schlüsselverwaltung für gespeicherte Formulardaten (Umschlagverschlüsselung)

| Feld | Wert |
|---|---|
| Status | **entschieden** (umgesetzt in 6b, Wiederherstellung per Schlüsselpaar angenommen, Freigabe 14, 29.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Plugin (Modul Formulare, `vw_submission`, Option `wir_mittendrin_keyring`) |

## Kontext

- E7: Die geplante Ableitung des Verschlüsselungsschlüssels aus `wp_salt` ist zu überprüfen. Eine Änderung der WordPress-Sicherheitsschlüssel darf nicht unkontrolliert zum Verlust der Entschlüsselbarkeit führen. Gefordert sind Schlüsselrotation, Wiederherstellung, Migration bestehender Daten, Backup- und Restore-Verhalten und Administratoren-Dokumentation. Gespeicherte Formulardaten dürfen niemals versehentlich öffentlich erreichbar sein.
- PA 25 (Formulare), PA 30 (Datenschutz), PA 33 (Sicherheit).

## Verworfener Ansatz: Ableitung aus `wp_salt()`

Ein aus `wp_salt()` abgeleiteter Schlüssel ist **ungeeignet**. Das Ändern der Sicherheitsschlüssel in `wp-config.php` – eine übliche Maßnahme nach einem Sicherheitsvorfall, die viele Sicherheits-Plugins automatisieren – würde alle gespeicherten Einsendungen unlesbar machen. **Der Vorschlag wird verworfen** (Plan 13.1).

## Entscheidung (Vorschlag)

**Datenschlüssel (DEK):** zufällige 256-Bit-Schlüssel (`random_bytes`), versioniert (`key_id`). Jede Einsendung wird mit XChaCha20-Poly1305 (`sodium_crypto_aead_xchacha20poly1305_ietf_*`) mit dem aktiven DEK verschlüsselt; Zusatzdaten (AAD) = Formular-ID und Einsendungs-ID.

**Hauptschlüssel (KEK):** schützt die DEKs, die nur eingepackt in der Option `wir_mittendrin_keyring` liegen. Quellen in absteigender Priorität:
1. Konstante `WIR_MITTENDRIN_ENCRYPTION_KEY` in `wp-config.php` (empfohlen; ein Datenbank-Leak allein reicht dann nicht zum Entschlüsseln).
2. Ersatzweise ein bei der Einrichtung zufällig erzeugter KEK in einer eigenen Option. Das Cockpit warnt dann, dass ein Datenbank-Backup die Daten nicht schützt, mit Anleitung zum Umzug in die Konstante.

**Rotation:**
- KEK-Rotation: DEKs werden neu eingepackt, Einsendungen bleiben unverändert.
- DEK-Rotation: neuer DEK aktiv; alte Einsendungen per fortsetzbarem Hintergrund-Batch (WP-Cron, Fortschrittsanzeige) neu verschlüsselt; alter DEK wird erst entfernt, wenn ihn keine Einsendung mehr nutzt.
- Beide als Admin-Werkzeug mit Bestätigung und als WP-CLI-Befehl.

**Wiederherstellung:** Bei Aktivierung der Speicherung wird ein **Wiederherstellungsschlüssel** (KEK, Base64, mit Prüfsumme) angezeigt und als Datei angeboten, mit Hinweis auf Offline-Verwahrung. Ohne Schlüssel bleiben Daten unlesbar – beabsichtigt und dokumentiert; die Daten werden **nicht** gelöscht, das Cockpit erklärt die Lage.

**Prüfwert:** verschlüsselter Testwert im Schlüsselbund; passt der KEK nicht, klare Fehlermeldung, neue Einsendungen werden nicht gespeichert, sondern nur per E-Mail zugestellt (mit Hinweis an den Administrator).

**Backup/Restore:** Datenbank-Backup enthält Einsendungen und eingepackte DEKs, `wp-config.php` den KEK; das Administratorhandbuch beschreibt die gemeinsame Sicherung und die Wiederherstellung auf einem neuen Server.

**Migration:** `schema_version` für Schlüsselbund und Einsendungen; Verfahrenswechsel als fortsetzbare Neu-Verschlüsselung mit vorheriger Sicherung (ADR-018).

**Datenminimierung:** Speicherung standardmäßig **aus**; Löschfristen gelten auch für verschlüsselte Daten.

**Nicht-Öffentlichkeit (Plan 13.2):** `vw_submission` mit `public=false`, `publicly_queryable=false`, `show_in_rest=false`, `exclude_from_search=true`, `rewrite=false`, `query_var=false`, `can_export=false`, eigene Capabilities; ausgeschlossen aus Sitemaps, Feeds, Suche, oEmbed und WXR-Export; Zugriff nur über eigene REST-Route mit `permission_callback` + Nonce und `Cache-Control: private, no-store`.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Schlüssel aus `wp_salt()` ableiten | **verworfen** (siehe oben): Salt-Wechsel macht alle Daten unlesbar |
| Unverschlüsselte Speicherung | im Plan nicht vorgesehen; Speicherung ist standardmäßig aus und, wenn aktiv, verschlüsselt |
| Nur KEK in der Datenbank | nur als Ersatzlösung mit Warnung, da ein Datenbank-Leak dann zum Entschlüsseln reicht |

## Konsequenzen

**Positiv**
- Rotation der WordPress-Salts beeinträchtigt die Daten nicht.
- Datenbank-Leak allein reicht bei Konstanten-KEK nicht zum Entschlüsseln.
- Nachvollziehbare Rotation, Wiederherstellung und Migration.

**Negativ / Risiken**
- Verlust von KEK und Wiederherstellungsschlüssel bedeutet dauerhaft unlesbare Daten (gewollt, muss verständlich kommuniziert werden).
- Zusätzlicher Bedien- und Dokumentationsaufwand für Administratoren (Konstante setzen, Schlüssel verwahren).
- Abhängigkeit von der PHP-Erweiterung sodium (Verfügbarkeit im Hosting ist zu prüfen – offen).

## Offene Punkte und Validierung

- Automatisierte Negativtests (anonym, Mitarbeiter, Autor, Redakteur) gegen `/wp-json/wp/v2/*` inkl. `?rest_route=`, `_embed`, `_fields`, `/wp/v2/search`, `?p=ID`, `?post_type=vw_submission`, Feeds, Sitemap, Export, Privacy-Exporter, Wir-mittendrin-Routen, Admin-AJAX (Plan 13.2). Erwartung: kein Zugriff, keine Metadaten.
- CI-Test: jede Wir-mittendrin-REST-Route hat einen `permission_callback` außer `__return_true` (Positivliste für öffentliche Lese-Routen).
- PHPUnit für Rotation, Prüfwert, Wiederherstellung und Migration; Test-IDs noch zu vergeben.
- Administratorhandbuch-Kapitel Backup/Restore: Phase 9.
- Security-Audit vor 1.0 (`docs/sicherheit/audit-1.0.md`).

## Verweise

- Plan Abschnitte 7, 13, 13.1, 13.2, 14
- Projektauftrag Abschnitte 25, 30, 33; Ergänzung E7
- Verwandt: ADR-006, ADR-018

## Umsetzung (Teilphase 6b, 29.11.2026)

- `Modules/Forms/Crypto/Keyring`: DEK 256 Bit, XChaCha20-Poly1305, AAD `form:<id>|submission:<id>`; Chiffrat `wm1:<key_id>:<base64>`. DEKs mit dem KEK verpackt in `wir_mittendrin_keyring` (nicht automatisch geladen), Prüfwert, `schema_version`.
- KEK aus `WIR_MITTENDRIN_ENCRYPTION_KEY` (Base64 mit 32 Byte direkt, sonst BLAKE2b-Ableitung) bzw. Filter `wir_mittendrin_encryption_key`; sonst Zufallsschlüssel in `wir_mittendrin_kek` mit Hinweis im Cockpit. Nie `wp_salt()` (PHPUnit: Salt-Wechsel ohne Folgen).
- **KEK-Wechsel:** Öffnet `WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS` oder die Option den Schlüsselbund, werden die DEKs sofort mit dem aktuellen KEK neu verpackt (Umzug von der Option in die wp-config.php ohne Zutun).
- **DEK-Wechsel:** neuer aktiver DEK, Neuverschlüsselung in Stapeln (50) per Cron, Fortschritt im Status, alte DEKs werden erst entfernt, wenn sie nicht mehr vorkommen. Unlesbare Einträge werden markiert, nie gelöscht.
- **Wiederherstellung (geändert gegenüber dem Vorschlag):** statt eines Schlüssels mit allen DEKs ein Schlüsselpaar (`crypto_box`). Der öffentliche Teil liegt im Schlüsselbund; jeder DEK wird zusätzlich dafür versiegelt – auch DEKs aus späteren Rotationen. Der geheime Teil ist der Wiederherstellungsschlüssel `WMR1-…` (Base64url mit Prüfsumme), einmal angezeigt. Er bleibt nach Rotationen gültig.
- Gesperrt (falscher KEK): nichts wird gespeichert, Nachrichten gehen nur per E-Mail, Hinweis im Cockpit; keine Löschung.
- Bedienung: Webseite verwalten › Formulare (Status, Wiederherstellungsschlüssel, Datenschlüssel wechseln, Wiederherstellen) und WP-CLI `wp wir-mittendrin keys status|generate-constant|rotate-dek|rotate-kek|recovery-key|restore`.
- Nicht öffentlich: `vw_submission` mit den Argumenten oben, Status `private`, eigenes Recht `wir_mittendrin_manage_submissions` (nur Administrator), REST nur über `/wir-mittendrin/v1/forms/submissions` mit `no-store`. Negativtests: PHPUnit (`FormsTest::test_submissions_are_never_public`, alle Rollen) und E2E.
- Dokumentation für Administratoren: `docs/testinstallation/schluesselverwaltung.md`.
- Offen: Verfügbarkeit von sodium bei Hostern wird im Cockpit angezeigt, nicht verhindert; Sicherheitsaudit durch Dritte vor 1.0.
