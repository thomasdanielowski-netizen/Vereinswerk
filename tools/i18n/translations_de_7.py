"""Deutsche Übersetzungen (Du-Form) der Texte aus Phase 7: Import und Export,
Demo-Webseiten, Entfernen von Demo- und Beispielinhalten."""

PHASE7 = {
    # ----------------------------------------------------------------------------------------
    # Import und Export (Kernel, Theme)
    # ----------------------------------------------------------------------------------------
    "%d pattern contains no blocks and is skipped.": (
        "%d Muster enthält keine Blöcke und wird übersprungen.",
        "%d Muster enthalten keine Blöcke und werden übersprungen.",
    ),
    "Patterns with a name that already exists are added as a copy with “(imported)”. Nothing is overwritten.":
        "Muster mit einem Namen, den es schon gibt, kommen als Kopie mit „(importiert)“ dazu. Nichts wird überschrieben.",
    "Own patterns": "Eigene Muster",
    "You are not allowed to create patterns.": "Du darfst keine Muster anlegen.",
    "%s (imported)": "%s (importiert)",
    "%d pattern added.": ("%d Muster hinzugefügt.", "%d Muster hinzugefügt."),
    "You are not allowed to change the design.": "Du darfst das Design nicht ändern.",
    "Skipped.": "Übersprungen.",
    "Imported. The previous state was saved and can be restored.":
        "Importiert. Der bisherige Stand wurde gesichert und lässt sich wiederherstellen.",
    "There is an unpublished design draft. Publish or discard it first.":
        "Es gibt einen nicht veröffentlichten Design-Entwurf. Veröffentliche oder verwirf ihn zuerst.",
    "This design is not active. The imported settings are saved for it and appear when you switch to it.":
        "Dieses Design ist nicht aktiv. Die importierte Gestaltung wird dafür gespeichert und erscheint, wenn du zu diesem Design wechselst.",
    "The design in this file does not exist in this version of Wir-mittendrin.":
        "Das Design aus dieser Datei gibt es in dieser Version von Wir-mittendrin nicht.",
    "The layout values in this file are not valid.": "Die Layoutwerte in dieser Datei sind nicht gültig.",
    "The file is larger than 2 MB. Export files of Wir-mittendrin are much smaller – please check that you chose the right file.":
        "Die Datei ist größer als 2 MB. Export-Dateien von Wir-mittendrin sind viel kleiner – bitte prüfe, ob du die richtige Datei gewählt hast.",
    "This is not an export file of Wir-mittendrin (no valid JSON).":
        "Das ist keine Export-Datei von Wir-mittendrin (kein gültiges JSON).",
    "This file has a different format. Choose an export file of Wir-mittendrin (settings, design or patterns).":
        "Diese Datei hat ein anderes Format. Wähle eine Export-Datei von Wir-mittendrin (Einstellungen, Design oder Muster).",
    "This file was created by a newer or unknown version of Wir-mittendrin and cannot be imported here. Please update Wir-mittendrin first.":
        "Diese Datei stammt aus einer neueren oder unbekannten Version von Wir-mittendrin und lässt sich hier nicht importieren. Aktualisiere Wir-mittendrin bitte zuerst.",
    "The file is incomplete.": "Die Datei ist unvollständig.",
    "The file was changed or damaged after the export (checksum does not match). Export it again.":
        "Die Datei wurde nach dem Export verändert oder beschädigt (die Prüfsumme stimmt nicht). Exportiere sie bitte noch einmal.",
    "This area does not exist here (for example a module of the companion plugin that is not installed). It is skipped.":
        "Diesen Bereich gibt es hier nicht (zum Beispiel ein Modul des Begleitplugins, das nicht installiert ist). Er wird übersprungen.",
    "Not known in this version and therefore not imported: %s":
        "In dieser Version unbekannt und deshalb nicht importiert: %s",
    "“%s” refers to an image of the other website and is not imported. Choose the image here again.":
        "„%s“ verweist auf ein Bild der anderen Webseite und wird nicht übernommen. Wähle das Bild hier neu aus.",
    "“%s” refers to a page of the other website and is not imported. Choose the page here again.":
        "„%s“ verweist auf eine Seite der anderen Webseite und wird nicht übernommen. Wähle die Seite hier neu aus.",
    "There is an unpublished draft in this area. Publish or discard it first.":
        "In diesem Bereich gibt es einen nicht veröffentlichten Entwurf. Veröffentliche oder verwirf ihn zuerst.",
    "You are not allowed to change this area.": "Du darfst diesen Bereich nicht ändern.",
    "This area does not exist here.": "Diesen Bereich gibt es hier nicht.",
    "Already identical – nothing to do.": "Schon gleich – nichts zu tun.",
    "Someone changed this area at the same moment. Please try again.":
        "Jemand hat diesen Bereich im selben Moment geändert. Bitte versuche es noch einmal.",
    "The values in the file are not valid: %s": "Die Werte in der Datei sind nicht gültig: %s",
    "Import and export": "Import und Export",
    "Transfer settings, a design or patterns": "Einstellungen, ein Design oder Muster übertragen",
    "(empty)": "(leer)",
    "on": "an",
    "off": "aus",
    "Export": "Exportieren",
    "Saves a file on your computer. It contains no pages, posts, images or messages – only the chosen settings.":
        "Speichert eine Datei auf deinem Computer. Sie enthält keine Seiten, Beiträge, Bilder oder Nachrichten – nur die gewählten Einstellungen.",
    "Export settings": "Einstellungen exportieren",
    "%s (active)": "%s (aktiv)",
    "Colours, fonts, header and footer of this design, including your adjustments.":
        "Farben, Schriften, Kopf- und Fußbereich dieses Designs, mit deinen Anpassungen.",
    "Export design": "Design exportieren",
    "%d own pattern.": ("%d eigenes Muster.", "%d eigene Muster."),
    "There are no own patterns yet.": "Es gibt noch keine eigenen Muster.",
    "Export patterns": "Muster exportieren",
    "(name exists – added as a copy)": "(Name vorhanden – kommt als Kopie dazu)",
    "No changes.": "Keine Änderungen.",
    "Setting": "Einstellung",
    "Now": "Jetzt",
    "From the file": "Aus der Datei",
    "Apply": "Übernehmen",
    "Merge": "Zusammenführen",
    "cannot be imported": "nicht importierbar",
    "already identical": "schon gleich",
    "What should happen with “%s”?": "Was soll mit „%s“ passieren?",
    "Show changes (only values you have not changed here)":
        "Änderungen zeigen (nur Werte, die du hier noch nicht geändert hast)",
    "Show changes": "Änderungen zeigen",
    "Import finished. The previous state was backed up.":
        "Import abgeschlossen. Der bisherige Stand wurde gesichert.",
    "Restore earlier state": "Früheren Stand wiederherstellen",
    "Import": "Importieren",
    "Choose an export file of Wir-mittendrin. You first see what would change – nothing is changed before you confirm.":
        "Wähle eine Export-Datei von Wir-mittendrin. Du siehst zuerst, was sich ändern würde – vor deiner Bestätigung ändert sich nichts.",
    "Export file (.json)": "Export-Datei (.json)",
    "%1$s · created with Wir-mittendrin %2$s · %3$s": "%1$s · erstellt mit Wir-mittendrin %2$s · %3$s",
    "Import…": "Importieren …",
    "Result": "Ergebnis",
    "Import now?": "Jetzt importieren?",
    "%d area will be changed. The current state is backed up first and can be restored under “Tools”.": (
        "%d Bereich wird geändert. Der aktuelle Stand wird vorher gesichert und lässt sich unter „Werkzeuge“ wiederherstellen.",
        "%d Bereiche werden geändert. Der aktuelle Stand wird vorher gesichert und lässt sich unter „Werkzeuge“ wiederherstellen.",
    ),
    "Save settings, a design or your own patterns as a file and use them on another Wir-mittendrin website.":
        "Einstellungen, ein Design oder eigene Muster als Datei sichern und auf einer anderen Wir-mittendrin-Webseite verwenden.",
    "Transfer settings between two websites, for example from a test website to the real one.":
        "Einstellungen zwischen zwei Webseiten übertragen, zum Beispiel von einer Testseite auf die echte Webseite.",
    "Only the areas you choose change. Pages, posts, images and messages are not part of the file.":
        "Nur die gewählten Bereiche ändern sich. Seiten, Beiträge, Bilder und Nachrichten sind nicht Teil der Datei.",
    "Use “Merge” if you have already adjusted this website: then only values you have not changed yet are taken over.":
        "Nimm „Zusammenführen“, wenn du diese Webseite schon angepasst hast: Dann werden nur Werte übernommen, die du hier noch nicht geändert hast.",
    "Depending on the area: organisation details, header and footer, colours or modules.":
        "Je nach Bereich: Vereinsdaten, Kopf- und Fußbereich, Farben oder Module.",
    "Before every import the current state is backed up. Restore it under “Tools”.":
        "Vor jedem Import wird der aktuelle Stand gesichert. Wiederherstellen kannst du ihn unter „Werkzeuge“.",
    "export, import, file, transfer, move, copy settings, another website":
        "Export, Import, Datei, übertragen, umziehen, Einstellungen kopieren, andere Webseite",
    "Animations and effects": "Animationen und Effekte",
    "No design backups yet. A backup is created automatically before a design is reset or imported.":
        "Noch keine Design-Sicherungen. Vor jedem Zurücksetzen oder Import eines Designs entsteht automatisch eine Sicherung.",
    "before an import": "vor einem Import",
    "before importing demo content": "vor dem Import von Demo-Inhalten",
}
