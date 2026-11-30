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

    # ----------------------------------------------------------------------------------------
    # Demo-Webseiten und Entfernen (Theme)
    # ----------------------------------------------------------------------------------------
    "There is no demo content for this design.": "Für dieses Design gibt es keine Demo-Inhalte.",
    "Demo content added: %d entry. You can remove it again under “Manage website › Tools”.": (
        "Demo-Inhalte ergänzt: %d Eintrag. Du kannst ihn unter „Webseite verwalten › Werkzeuge“ wieder entfernen.",
        "Demo-Inhalte ergänzt: %d Einträge. Du kannst sie unter „Webseite verwalten › Werkzeuge“ wieder entfernen.",
    ),
    "changed by you": "von dir geändert",
    "used in: %s": "verwendet in: %s",
    "still used": "wird noch verwendet",
    "and %d more": "und %d weitere",
    "%d entry moved to the trash.": ("%d Eintrag in den Papierkorb gelegt.", "%d Einträge in den Papierkorb gelegt."),
    "%d image deleted.": ("%d Bild gelöscht.", "%d Bilder gelöscht."),
    "%d entry is now your own content.": ("%d Eintrag ist jetzt dein eigener Inhalt.", "%d Einträge sind jetzt dein eigener Inhalt."),
    "These entries were kept because you changed them or they are still used:":
        "Diese Einträge sind geblieben, weil du sie geändert hast oder weil sie noch verwendet werden:",
    "Keep them as my own content": "Als eigene Inhalte übernehmen",
    "%d image of the sample content is no longer used. It stays in the media library until you delete it.": (
        "%d Bild der Beispielinhalte wird nicht mehr verwendet. Es bleibt in der Mediathek, bis du es löschst.",
        "%d Bilder der Beispielinhalte werden nicht mehr verwendet. Sie bleiben in der Mediathek, bis du sie löschst.",
    ),
    "Delete unused images…": "Ungenutzte Bilder löschen …",
    "Remove sample content?": "Beispielinhalte entfernen?",
    "Move to trash": "In den Papierkorb legen",
    "%d unchanged entry goes to the trash. You can restore it from there.": (
        "%d unveränderter Eintrag kommt in den Papierkorb. Von dort lässt er sich wiederherstellen.",
        "%d unveränderte Einträge kommen in den Papierkorb. Von dort lassen sie sich wiederherstellen.",
    ),
    "There is nothing that can be removed without risk.": "Es gibt nichts, was sich gefahrlos entfernen lässt.",
    "These stay:": "Diese bleiben:",
    "Images are deleted only in a second step after you confirm again.":
        "Bilder werden erst in einem zweiten Schritt gelöscht, nachdem du noch einmal bestätigt hast.",
    "Delete unused images?": "Ungenutzte Bilder löschen?",
    "Delete images": "Bilder löschen",
    "The images are deleted for good. Pages you later restore from the trash will then show no images.":
        "Die Bilder werden endgültig gelöscht. Seiten, die du später aus dem Papierkorb zurückholst, zeigen dann keine Bilder mehr.",
    "Also add the demo content of this design (sample club with all kinds of pages, removable at any time)":
        "Auch die Demo-Inhalte dieses Designs ergänzen (Beispielverein mit allen Seitenarten, jederzeit wieder entfernbar)",
    "Remove sample content…": "Beispielinhalte entfernen …",
    "No demo websites are available.": "Es sind keine Demo-Webseiten verfügbar.",
    "Demo website created with %d pages. Look at it on the website.":
        "Demo-Webseite mit %d Seiten angelegt. Schau sie dir auf der Webseite an.",
    "Imported: %1$d entries, %2$d of them changed by you.": "Importiert: %1$d Einträge, davon %2$d von dir geändert.",
    "Remove…": "Entfernen …",
    "Import the demo website “%s”?": "Demo-Webseite „%s“ importieren?",
    "Pages, posts, projects, events, people, partners and pictures of a sample club are added. Nothing you have made is overwritten: pages with an address that already exists are skipped, and only empty organisation details are filled.":
        "Seiten, Beiträge, Projekte, Termine, Personen, Partner und Bilder eines Beispielvereins kommen dazu. Nichts, was du angelegt hast, wird überschrieben: Seiten mit einer schon vergebenen Adresse werden übersprungen, und nur leere Vereinsdaten werden ausgefüllt.",
    "Everything is marked as demo content and can be removed again here. Content you change is kept.":
        "Alles ist als Demo-Inhalt gekennzeichnet und lässt sich hier wieder entfernen. Was du änderst, bleibt erhalten.",
    "Switch to the matching design (your current design is saved and comes back when you remove the demo)":
        "Zum passenden Design wechseln (dein aktuelles Design wird gesichert und kommt beim Entfernen der Demo zurück)",
    "Demo websites": "Demo-Webseiten",
    "A complete sample club for each design – to try things out, for training and to compare the designs.":
        "Ein vollständiger Beispielverein für jedes Design – zum Ausprobieren, für Schulungen und um die Designs zu vergleichen.",

    # Demo-Webseiten (Begleitplugin)
    "This demo website does not exist.": "Diese Demo-Webseite gibt es nicht.",
    "This demo website has already been imported. Remove it first if you want to import it again.":
        "Diese Demo-Webseite wurde schon importiert. Entferne sie zuerst, wenn du sie noch einmal importieren möchtest.",
    "The design could not be switched.": "Das Design konnte nicht gewechselt werden.",
    "“%s” was skipped because its module is switched off.": "„%s“ wurde übersprungen, weil das Modul ausgeschaltet ist.",
    "The page “%s” already exists and was kept; the demo page was skipped.":
        "Die Seite „%s“ gibt es schon; sie bleibt, und die Demo-Seite wurde übersprungen.",
    "Main menu (demo: %s)": "Hauptmenü (Demo: %s)",
    "Front page": "Startseite",
    "Logo of the website": "Logo der Webseite",
    "Site icon": "Website-Symbol",
    "Page for posts": "Seite für Beiträge",
    "Privacy policy page": "Seite für die Datenschutzerklärung",
    "Setting “%s”": "Einstellung „%s“",
    "%1$s “%2$s”": "%1$s „%2$s“",
    "Example": "Beispiel",
}
