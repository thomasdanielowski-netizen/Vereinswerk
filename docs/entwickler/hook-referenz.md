# Hook-Referenz

Erzeugt von `node tools/check-hooks-doc.mjs --write` aus den DocBlocks im Code (T-UNIT-HOOKS-DOC). Nicht von Hand ändern.

| Name | Art | Ort | Beschreibung |
|---|---|---|---|
| `wir_mittendrin_admin_shell_registered` | Aktion | `themes/wir-mittendrin/inc/Admin/AdminShell.php` | Der Wir-mittendrin-Verwaltungsbereich des Themes ist registriert |
| `wir_mittendrin_demo_imported` | Aktion | `plugins/wir-mittendrin-core/src/Demo/Importer.php` | Eine Demo-Webseite wurde importiert. |
| `wir_mittendrin_demo_removed` | Aktion | `plugins/wir-mittendrin-core/src/Demo/Remover.php` | Demo- oder Beispielinhalte wurden entfernt. |
| `wir_mittendrin_design_switched` | Aktion | `themes/wir-mittendrin/inc/Design/DesignManager.php` | Das Design wurde gewechselt. |
| `wir_mittendrin_form_submitted` | Aktion | `plugins/wir-mittendrin-core/src/Modules/Forms/Handler.php` | Nach dem Absenden (z. B. für eine Mitgliederverwaltung). Enthält personenbezogene Daten. |
| `wir_mittendrin_imported` | Aktion | `themes/wir-mittendrin/inc/Admin/TransferController.php` | Ein Import wurde ausgeführt. |
| `wir_mittendrin_kernel_loaded` | Aktion | `packages/kernel-php/src/Kernel.php` | Der Kern ist geladen; Theme und Plugin registrieren hier ihre Einstellungen. |
| `wir_mittendrin_settings_published` | Aktion | `packages/kernel-php/src/Settings/Store.php` | Ein Einstellungsbereich wurde veröffentlicht. |
| `wir_mittendrin_setup_finished` | Aktion | `themes/wir-mittendrin/inc/Admin/Assistant.php` | Einrichtungsassistent abgeschlossen. |
| `wir_mittendrin_admin_sections` | Filter | `themes/wir-mittendrin/inc/Admin/AdminShell.php` | Zusätzliche Bereiche (z. B. aus dem Plugin): id, area, label, capability, url, description. |
| `wir_mittendrin_beginner_blocks` | Filter | `packages/kernel-php/src/Editor/UserMode.php` | Erlaubte Blöcke im Einsteigermodus. |
| `wir_mittendrin_cache_plugin` | Filter | `plugins/wir-mittendrin-core/src/Modules/Integrations.php` | Name des erkannten Plugins für Seiten-Cache, für Hinweise in Cockpit und Werkzeugen (A44). |
| `wir_mittendrin_capability_map` | Filter | `themes/wir-mittendrin/inc/Admin/Capabilities.php` | Zuordnung der Aufgabenbereiche zu Capabilities anpassen (Plan §17). |
| `wir_mittendrin_cockpit_checks` | Filter | `themes/wir-mittendrin/inc/Admin/Cockpit.php` | Weitere Prüfungen der Übersicht. |
| `wir_mittendrin_cockpit_data` | Filter | `themes/wir-mittendrin/inc/Admin/Cockpit.php` | Daten der Übersicht (Erweiterungspunkt für das Begleitplugin und andere Plugins). |
| `wir_mittendrin_consent_plugin` | Filter | `plugins/wir-mittendrin-core/src/Modules/Integrations.php` | Name eines Einwilligungs-Plugins, an das Einbettungen übergeben werden (leer: keins). |
| `wir_mittendrin_demo_set_dirs` | Filter | `plugins/wir-mittendrin-core/src/Demo/DemoSets.php` | Weitere Demo-Sets (Kennung => Ordner mit manifest.json). |
| `wir_mittendrin_designs` | Filter | `themes/wir-mittendrin/inc/Design/DesignManager.php` | Designs erweitern (z. B. ein fünftes Design, Plan §8.1). Jeder Eintrag verweist auf |
| `wir_mittendrin_disable_emoji_loader` | Filter | `packages/kernel-php/src/Privacy/Defaults.php` | Emoji-Lader deaktivieren (Standard: ja). |
| `wir_mittendrin_donation_providers` | Filter | `plugins/wir-mittendrin-core/src/Modules/Donations/Render.php` | Externe Spendenlösung (z. B. GiveWP): HTML statt der Spendenbox. |
| `wir_mittendrin_encryption_key` | Filter | `plugins/wir-mittendrin-core/src/Modules/Forms/Crypto/Keyring.php` | Schlüssel für die Verschlüsselung der Einsendungen (statt der Konstante WIR_MITTENDRIN_ENCRYPTION_KEY). |
| `wir_mittendrin_encryption_key_previous` | Filter | `plugins/wir-mittendrin-core/src/Modules/Forms/Crypto/Keyring.php` | Bisheriger Schlüssel beim Wechsel (statt der Konstante WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS). |
| `wir_mittendrin_event_registration_providers` | Filter | `plugins/wir-mittendrin-core/src/Modules/Events/Module.php` | Anmeldelösungen anderer Plugins (A20.30). |
| `wir_mittendrin_form_client_ip` | Filter | `plugins/wir-mittendrin-core/src/Modules/Forms/Guard.php` | IP-Adresse für das Rate Limit (z. B. hinter einem Proxy aus einem vertrauenswürdigen Header). |
| `wir_mittendrin_form_spam_checks` | Filter | `plugins/wir-mittendrin-core/src/Modules/Forms/Guard.php` | Weitere Spamprüfungen (z. B. ein eigener Dienst). Ein `WP_Error` lehnt die Einsendung ab. |
| `wir_mittendrin_imprint_url` | Filter | `packages/kernel-php/src/Organization/Organization.php` | Adresse des Impressums (z. B. eine Seite eines anderen Plugins oder eine externe Adresse). |
| `wir_mittendrin_kernel_candidates` | Filter | `packages/kernel-php/src/loader.php` | Angemeldete Kernkopien: Verzeichnis => Version. |
| `wir_mittendrin_language_versions` | Filter | `themes/wir-mittendrin/inc/Accessibility/Toolbar.php` | Sprachfassungen der aktuellen Seite (liefert das Plugin, Modul Sprachfassungen). |
| `wir_mittendrin_language_versions_count` | Filter | `themes/wir-mittendrin/inc/Accessibility/ToolbarChecks.php` | Zahl der Seiten mit zugeordneter Sprachfassung (liefert das Plugin, Modul Sprachfassungen). |
| `wir_mittendrin_membership_providers` | Filter | `plugins/wir-mittendrin-core/src/Modules/Forms/Render.php` | HTML eines externen Anbieters statt des Formulars (z. B. Link oder Shortcode-Ausgabe). |
| `wir_mittendrin_motion_allowed` | Filter | `plugins/wir-mittendrin-core/src/Blocks/Blocks.php` | Filtert, ob Blöcke von Wir-mittendrin Bewegung zeigen dürfen. |
| `wir_mittendrin_multilingual_plugin` | Filter | `plugins/wir-mittendrin-core/src/Modules/Integrations.php` | Name des erkannten Plugins für Mehrsprachigkeit, für Hinweise in Cockpit und Werkzeugen (A44). |
| `wir_mittendrin_pattern_library` | Filter | `themes/wir-mittendrin/inc/Editor/PatternLibrary.php` | Einträge der Vorlagenbibliothek ergänzen oder ändern. |
| `wir_mittendrin_seo_plugin` | Filter | `plugins/wir-mittendrin-core/src/Modules/Integrations.php` | Name eines SEO-Plugins, das Meta-Angaben und strukturierte Daten übernimmt (leer: keins). |
| `wir_mittendrin_settings_sanitize` | Filter | `packages/kernel-php/src/Settings/Registry.php` | Zusätzliche, bereichsspezifische Bereinigung bzw. Prüfung. |
| `wir_mittendrin_smtp_plugin` | Filter | `plugins/wir-mittendrin-core/src/Modules/Integrations.php` | Name des erkannten Plugins für E-Mail-Versand (SMTP), für Hinweise in Cockpit und Werkzeugen (A44). |
| `wir_mittendrin_smtp_signs` | Filter | `themes/wir-mittendrin/inc/Admin/Cockpit.php` | Klassen oder Konstanten, an denen ein eingerichteter Maildienst erkannt wird. |
| `wir_mittendrin_update_trusted_keys` | Filter | `packages/kernel-php/src/Updates/SignatureVerifier.php` | Vertrauenswürdige öffentliche Schlüssel (nur für Tests und Schlüsselrotation). |
| `wir_mittendrin_user_mode` | Filter | `packages/kernel-php/src/Editor/UserMode.php` | Modus eines Nutzers (z. B. für feste Vorgaben je Rolle, Phase 4). |
| `wir-mittendrin/v1/forms/submissions/(?P<id>\d+)` | REST-Route (GET, DELETE) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})` | REST-Route (GET, PATCH) | `packages/kernel-php/src/Settings/RestController.php` | Routen registrieren. |
| `wir-mittendrin/v1/samples` | REST-Route (GET, POST, DELETE) | `plugins/wir-mittendrin-core/src/Demo/ModuleSamples.php` | Beispielinhalte der Module: Stand abfragen, anlegen, entfernen. |
| `wir-mittendrin/v1/forms` | REST-Route (GET, POST) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/setup` | REST-Route (GET, POST) | `themes/wir-mittendrin/inc/Admin/Assistant.php` | REST-Routen. |
| `wir-mittendrin/v1/cockpit` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/AdminRestController.php` | Routen. |
| `wir-mittendrin/v1/demo` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/demo/` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/designs` | REST-Route (GET) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/(?P<design>[a-z0-9-]+)/summary` | REST-Route (GET) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/backups` | REST-Route (GET) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/versions` | REST-Route (GET) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/drafts` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/AdminRestController.php` | Routen. |
| `wir-mittendrin/v1/events/(?P<id>\d+)/occurrences` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Modules/Events/Rest.php` | Routen. |
| `wir-mittendrin/v1/forms/(?P<id>\d+)/token` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/forms/submissions` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/keys` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/library` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/QuickStart.php` | REST-Routen. |
| `wir-mittendrin/v1/privacy/checklist` | REST-Route (GET) | `plugins/wir-mittendrin-core/src/Modules/Privacy/Checklist.php` | REST-Route. |
| `wir-mittendrin/v1/quickstart/pages` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/QuickStart.php` | REST-Routen. |
| `wir-mittendrin/v1/settings-index` | REST-Route (GET) | `packages/kernel-php/src/Settings/RestController.php` | Routen registrieren. |
| `wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/backups` | REST-Route (GET) | `packages/kernel-php/src/Settings/RestController.php` | Routen registrieren. |
| `wir-mittendrin/v1/transfer` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/TransferController.php` | Routen. |
| `wir-mittendrin/v1/transfer/export` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/TransferController.php` | Routen. |
| `wir-mittendrin/v1/usage` | REST-Route (GET) | `themes/wir-mittendrin/inc/Admin/AdminRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/draft` | REST-Route (PATCH, DELETE) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/cockpit/preferences` | REST-Route (POST) | `themes/wir-mittendrin/inc/Admin/AdminRestController.php` | Routen. |
| `wir-mittendrin/v1/demo/` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/demo/` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/demo/` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/demo/entries/adopt` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Demo/DemoRest.php` | Routen. |
| `wir-mittendrin/v1/designs/(?P<design>[a-z0-9-]+)/reset` | REST-Route (POST) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/backups/(?P<id>[a-f0-9-]{36})/restore` | REST-Route (POST) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/draft/publish` | REST-Route (POST) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/switch` | REST-Route (POST) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/designs/versions/(?P<id>\\d+)/restore` | REST-Route (POST) | `themes/wir-mittendrin/inc/Design/DesignRestController.php` | Routen. |
| `wir-mittendrin/v1/events/(?P<id>\d+)/detach` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Modules/Events/Rest.php` | Routen. |
| `wir-mittendrin/v1/events/(?P<id>\d+)/skip` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Modules/Events/Rest.php` | Routen. |
| `wir-mittendrin/v1/forms/(?P<id>\d+)/test` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/keys/(?P<action>rotate-dek|rotate-kek|recovery|restore)` | REST-Route (POST) | `plugins/wir-mittendrin-core/src/Modules/Forms/Rest.php` | Routen registrieren. |
| `wir-mittendrin/v1/quickstart/` | REST-Route (POST) | `themes/wir-mittendrin/inc/Admin/QuickStart.php` | REST-Routen. |
| `wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/` | REST-Route (POST) | `packages/kernel-php/src/Settings/RestController.php` | Routen registrieren. |
| `wir-mittendrin/v1/settings/(?P<section>[a-z0-9-]{2,40})/restore` | REST-Route (POST) | `packages/kernel-php/src/Settings/RestController.php` | Routen registrieren. |
| `wir-mittendrin/v1/setup/finish` | REST-Route (POST) | `themes/wir-mittendrin/inc/Admin/Assistant.php` | REST-Routen. |
| `wir-mittendrin/v1/setup/restart` | REST-Route (POST) | `themes/wir-mittendrin/inc/Admin/Assistant.php` | REST-Routen. |
| `wir-mittendrin/v1/transfer/` | REST-Route (POST) | `themes/wir-mittendrin/inc/Admin/TransferController.php` | Routen. |
