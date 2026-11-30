# Schlüsselverwaltung für gespeicherte Formularnachrichten (E07.07, ADR-017)

Für Administratorinnen und Administratoren. Betrifft nur Formulare, bei denen „Nachrichten auch auf der Webseite speichern“ eingeschaltet ist – standardmäßig ist das aus, dann wird nichts gespeichert und es gibt nichts zu verwalten.

## Wie es funktioniert

- Jede gespeicherte Nachricht ist mit einem **Datenschlüssel** verschlüsselt (XChaCha20-Poly1305).
- Die Datenschlüssel sind ihrerseits mit dem **Hauptschlüssel** verschlüsselt. Er steht am besten in der `wp-config.php`. Fehlt er dort, erzeugt Wir-mittendrin einen in der Datenbank und zeigt im Cockpit einen Hinweis.
- Die WordPress-Sicherheitsschlüssel (`AUTH_KEY` …) werden **nicht** verwendet. Ein Wechsel dieser Schlüssel macht nichts unlesbar.

## Hauptschlüssel in die wp-config.php eintragen (empfohlen)

1. Zeile erzeugen: `wp wir-mittendrin keys generate-constant` (oder beim Hosting-Anbieter bzw. von der Person, die die Webseite betreut).
2. Die ausgegebene Zeile `define( 'WIR_MITTENDRIN_ENCRYPTION_KEY', '…' );` oberhalb von „That's all, stop editing!“ in die `wp-config.php` einfügen.
3. Fertig. Beim nächsten Aufruf zieht der Schlüsselbund aus der Datenbank in den neuen Schlüssel um; der Hinweis im Cockpit verschwindet.

## Wiederherstellungsschlüssel

- Webseite verwalten › Formulare › „Wiederherstellungsschlüssel erzeugen“. Er wird **nur einmal** angezeigt (`WMR1-…`). Ausdrucken oder im Passwortmanager ablegen – nicht auf dem Server.
- Er bleibt gültig, auch wenn später der Datenschlüssel gewechselt wird. Ein neuer Wiederherstellungsschlüssel macht den alten ungültig.

## Hauptschlüssel wechseln

1. Bisherigen Wert als `WIR_MITTENDRIN_ENCRYPTION_KEY_PREVIOUS` in die `wp-config.php` übernehmen, neuen Wert als `WIR_MITTENDRIN_ENCRYPTION_KEY` eintragen.
2. Eine Seite der Verwaltung aufrufen: Die Datenschlüssel werden mit dem neuen Hauptschlüssel neu verpackt.
3. Die Zeile `…_PREVIOUS` danach entfernen.

## Datenschlüssel wechseln

Webseite verwalten › Formulare › „Datenschlüssel wechseln“ (oder `wp wir-mittendrin keys rotate-dek`). Alle gespeicherten Nachrichten werden im Hintergrund neu verschlüsselt; der Fortschritt steht auf der Seite. Nichts geht verloren.

## Schlüssel verloren?

- Passt der Hauptschlüssel nicht mehr (z. B. `wp-config.php` neu aufgesetzt), werden **keine** Nachrichten gelöscht. Neue Nachrichten gehen dann nur per E-Mail raus, das Cockpit warnt.
- Lösung 1: alten Wert wieder eintragen.
- Lösung 2: Webseite verwalten › Formulare › Wiederherstellungsschlüssel eingeben › „Wiederherstellen“ (oder `wp wir-mittendrin keys restore WMR1-…`).
- Ohne beides bleiben die gespeicherten Nachrichten unlesbar.

## Sicherung und Wiederherstellung (E07.06)

- Eine Datenbanksicherung enthält die verschlüsselten Nachrichten und den verpackten Schlüsselbund, aber **nicht** den Hauptschlüssel aus der `wp-config.php`. Sichere die `wp-config.php` bzw. den Wert der Konstanten getrennt (Passwortmanager).
- Beim Umzug auf einen anderen Server: Datenbank und Konstante übernehmen – fertig. Fehlt die Konstante, hilft der Wiederherstellungsschlüssel.
- Gespeicherte Nachrichten werden nach der eingestellten Frist automatisch gelöscht (Standard 90 Tage) und lassen sich über die Datenschutz-Werkzeuge von WordPress (Werkzeuge › Personenbezogene Daten exportieren/löschen) je E-Mail-Adresse herausgeben oder löschen.
