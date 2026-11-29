"""Deutsche Übersetzungen (Du-Form) der Texte aus Teilphase 6b: Formulare, Verschlüsselung,
Spenden, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen, Verwaltung und
Schnellstart."""

PHASE6B = {
    # ----------------------------------------------------------------------------------------
    # Verwaltung (Theme)
    # ----------------------------------------------------------------------------------------
    "The forms module is switched off.": "Das Modul „Formulare“ ist ausgeschaltet.",
    "Please enter a valid email address.": "Bitte gib eine gültige E-Mail-Adresse ein.",
    "The donations module is switched off.": "Das Modul „Spenden“ ist ausgeschaltet.",
    "Privacy": "Datenschutz",
    "Search engines": "Suchmaschinen",
    "Stored messages": "Gespeicherte Nachrichten",
    "%1$d new in the last 7 days, %2$d stored in total.": "%1$d neu in den letzten 7 Tagen, insgesamt %2$d gespeichert.",
    "Open messages": "Nachrichten öffnen",
    "Organisation details, functions, forms, donations, privacy, search engines and backups.":
        "Vereinsdaten, Funktionen, Formulare, Spenden, Datenschutz, Suchmaschinen und Sicherungen.",
    "Recipients, spam protection and stored messages": "Empfänger, Spamschutz und gespeicherte Nachrichten",
    "Purpose of payment, PayPal, notes on receipts": "Verwendungszweck, PayPal, Hinweise zu Spendenbescheinigungen",
    "Embedded videos and maps, privacy checklist": "Eingebettete Videos und Karten, Datenschutz-Checkliste",
    "Descriptions and preview pictures": "Beschreibungen und Vorschaubilder",
    "Try out the modules with sample content: 3 projects, 4 events (one repeats weekly), 6 people, 6 partners with neutral pictures and a contact form. Sample content is marked and can be removed again; entries you have changed are kept.":
        "Probiere die Module mit Beispielinhalten aus: 3 Projekte, 4 Veranstaltungen (eine wiederholt sich wöchentlich), 6 Personen, 6 Partner mit neutralen Bildern und ein Kontaktformular. Beispielinhalte sind gekennzeichnet und lassen sich wieder entfernen; Einträge, die du geändert hast, bleiben erhalten.",
    "This area is provided by the companion plugin “Wir-mittendrin Core”. Activate it to use forms, donations and privacy functions.":
        "Diesen Bereich stellt das Begleitplugin „Wir-mittendrin Core“ bereit. Aktiviere es, um Formulare, Spenden und Datenschutz-Funktionen zu nutzen.",
    "Message deleted.": "Nachricht gelöscht.",
    "No stored messages. Messages are only stored for forms where you switched on “Also store messages on the website”; otherwise they only arrive by email.":
        "Keine gespeicherten Nachrichten. Gespeichert wird nur bei Formularen, bei denen du „Nachrichten auch auf der Webseite speichern“ eingeschaltet hast; sonst kommen sie nur per E-Mail an.",
    "This message cannot be decrypted at the moment (encryption key not available).":
        "Diese Nachricht lässt sich gerade nicht entschlüsseln (Schlüssel nicht verfügbar).",
    "Newer": "Neuere",
    "Page %1$d of %2$d": "Seite %1$d von %2$d",
    "Older": "Ältere",
    "Delete this message?": "Diese Nachricht löschen?",
    "The message is deleted permanently. This cannot be undone.": "Die Nachricht wird endgültig gelöscht. Das lässt sich nicht rückgängig machen.",
    "Keys restored. Stored messages can be read again.": "Schlüssel wiederhergestellt. Gespeicherte Nachrichten sind wieder lesbar.",
    "Done.": "Erledigt.",
    "Encryption is not available on this server (PHP extension “sodium” missing). Messages are only sent by email.":
        "Auf diesem Server ist keine Verschlüsselung verfügbar (PHP-Erweiterung „sodium“ fehlt). Nachrichten werden nur per E-Mail verschickt.",
    "The encryption key does not match the stored messages. Nothing has been deleted. Restore the previous key in wp-config.php or enter the recovery key below.":
        "Der Schlüssel passt nicht zu den gespeicherten Nachrichten. Es wurde nichts gelöscht. Stelle den bisherigen Schlüssel in der wp-config.php wieder her oder gib unten den Wiederherstellungsschlüssel ein.",
    "Stored messages are encrypted. The key is stored in wp-config.php.":
        "Gespeicherte Nachrichten sind verschlüsselt. Der Schlüssel steht in der wp-config.php.",
    "Stored messages are encrypted. The key is stored in the database; it is safer in wp-config.php (ask whoever maintains your hosting).":
        "Gespeicherte Nachrichten sind verschlüsselt. Der Schlüssel liegt in der Datenbank; sicherer ist er in der wp-config.php (frag, wer euer Hosting betreut).",
    "Encryption of stored messages": "Verschlüsselung gespeicherter Nachrichten",
    "Line for wp-config.php (generate with “wp wir-mittendrin keys generate-constant” or ask your hosting provider): define( 'WIR_MITTENDRIN_ENCRYPTION_KEY', '…' );":
        "Zeile für die wp-config.php (erzeugen mit „wp wir-mittendrin keys generate-constant“ oder beim Hosting-Anbieter erfragen): define( 'WIR_MITTENDRIN_ENCRYPTION_KEY', '…' );",
    "Create new recovery key": "Neuen Wiederherstellungsschlüssel erzeugen",
    "Create recovery key": "Wiederherstellungsschlüssel erzeugen",
    "Change data key": "Datenschlüssel wechseln",
    "Your recovery key – shown only once. Print it or keep it in a password manager:":
        "Dein Wiederherstellungsschlüssel – er wird nur einmal angezeigt. Drucke ihn aus oder bewahre ihn in einem Passwortmanager auf:",
    "Recovery key": "Wiederherstellungsschlüssel",
    "Changing the data key: %d message encrypted again so far.": (
        "Datenschlüssel wird gewechselt: bisher %d Nachricht neu verschlüsselt.",
        "Datenschlüssel wird gewechselt: bisher %d Nachrichten neu verschlüsselt."),
    "Create a recovery key?": "Wiederherstellungsschlüssel erzeugen?",
    "Change the data key?": "Datenschlüssel wechseln?",
    "Continue": "Weiter",
    "A new key is shown once. An earlier recovery key stops working.":
        "Der neue Schlüssel wird einmal angezeigt. Ein früherer Wiederherstellungsschlüssel gilt dann nicht mehr.",
    "All stored messages are encrypted again with a new key, in the background. Nothing is lost.":
        "Alle gespeicherten Nachrichten werden im Hintergrund mit einem neuen Schlüssel verschlüsselt. Nichts geht verloren.",
    "Defaults for all contact and enquiry forms.": "Vorgaben für alle Kontakt- und Anfrageformulare.",
    "Messages arrive by email. Storing on the website is optional per form and encrypted.":
        "Nachrichten kommen per E-Mail an. Speichern auf der Webseite ist je Formular wählbar und verschlüsselt.",
    "Enter a general address of your organisation as recipient. Only store messages if you really need them.":
        "Trage als Empfänger eine allgemeine Adresse eures Vereins ein. Speichere Nachrichten nur, wenn ihr sie wirklich braucht.",
    "Recipients, texts and storage of a single form are set in the form itself (Content › Forms).":
        "Empfänger, Texte und Speicherung eines einzelnen Formulars stellst du im Formular selbst ein (Inhalte › Formulare).",
    "Change the values again at any time.": "Du kannst die Werte jederzeit wieder ändern.",
    "Texts and links for the donation box.": "Texte und Links für die Spendenbox.",
    "The donation box shows your bank details with a QR code for banking apps, these notes and links.":
        "Die Spendenbox zeigt eure Bankverbindung mit QR-Code für Banking-Apps, diese Hinweise und Links.",
    "Enter the bank details under “Organisation details”. Payment data is never processed on your website.":
        "Die Bankverbindung trägst du unter „Vereinsdaten“ ein. Zahlungsdaten werden auf eurer Webseite nie verarbeitet.",
    "In every donation box and on the donation page.": "In jeder Spendenbox und auf der Spendenseite.",
    "Empty fields are simply not shown.": "Leere Felder werden einfach nicht angezeigt.",
    "OK": "In Ordnung",
    "Please check": "Bitte prüfen",
    "Privacy checklist": "Datenschutz-Checkliste",
    "What your website loads, sends and stores – as orientation for your privacy policy. Not legal advice.":
        "Was eure Webseite lädt, versendet und speichert – als Orientierung für eure Datenschutzerklärung. Keine Rechtsberatung.",
    "Two clicks (recommended)": "Zwei Klicks (empfohlen)",
    "Cookie plugin decides (if installed)": "Cookie-Plugin entscheidet (falls installiert)",
    "Load directly (not recommended)": "Direkt laden (nicht empfohlen)",
    "How videos, maps and posts from other services are shown.": "Wie Videos, Karten und Beiträge anderer Dienste angezeigt werden.",
    "With two clicks, visitors first see a placeholder and decide themselves whether the content is loaded.":
        "Mit zwei Klicks sehen Besucherinnen und Besucher zuerst einen Platzhalter und entscheiden selbst, ob der Inhalt geladen wird.",
    "Keep “Two clicks” unless you use a cookie plugin such as Complianz or Real Cookie Banner.":
        "Bleib bei „Zwei Klicks“, außer ihr nutzt ein Cookie-Plugin wie Complianz oder Real Cookie Banner.",
    "Wherever YouTube, Vimeo, maps or posts from social networks are embedded.":
        "Überall, wo YouTube, Vimeo, Karten oder Beiträge aus sozialen Netzwerken eingebettet sind.",
    "Switch back at any time; the content itself does not change.": "Du kannst jederzeit zurückstellen; die Inhalte selbst ändern sich nicht.",
    "Descriptions, preview pictures and structured data for search engines and social media.":
        "Beschreibungen, Vorschaubilder und strukturierte Daten für Suchmaschinen und soziale Medien.",
    "Search engines and social networks show your pages with a fitting text and picture.":
        "Suchmaschinen und soziale Netzwerke zeigen eure Seiten mit passendem Text und Bild.",
    "Leave it on. Write a short description for important pages in the editor (panel “Search engines”).":
        "Lass es eingeschaltet. Schreib für wichtige Seiten im Editor eine kurze Beschreibung (Bereich „Suchmaschinen“).",
    "Not visible on the page itself – in search results and when links are shared.":
        "Nicht auf der Seite selbst sichtbar – in Suchergebnissen und wenn Links geteilt werden.",
    "Switch off at any time.": "Jederzeit abschaltbar.",
    "%s is active and takes care of search engines. Wir-mittendrin does not add its own information, so nothing appears twice.":
        "%s ist aktiv und kümmert sich um Suchmaschinen. Wir-mittendrin fügt keine eigenen Angaben hinzu, damit nichts doppelt erscheint.",
    "Who should receive the messages?": "Wer soll die Nachrichten bekommen?",
    "Email address for messages": "E-Mail-Adresse für Nachrichten",
    "Messages from the contact form arrive here. Use a general address of your organisation. Empty: the default recipient.":
        "Hier kommen die Nachrichten aus dem Kontaktformular an. Nimm eine allgemeine Adresse eures Vereins. Leer: der Standard-Empfänger.",
    "Please enter a valid email address, for example info@example.org.": "Bitte gib eine gültige E-Mail-Adresse ein, zum Beispiel info@example.org.",
    "The page gets a contact form with name, email address, message and privacy consent, next to your contact details. Spam protection works without external services.":
        "Die Seite bekommt ein Kontaktformular mit Name, E-Mail-Adresse, Nachricht und Datenschutz-Einwilligung neben euren Kontaktdaten. Der Spamschutz kommt ohne externe Dienste aus.",
    "Your donation page": "Deine Spendenseite",
    "The bank details from your organisation details are shown, with a QR code for banking apps.":
        "Die Bankverbindung aus euren Vereinsdaten wird angezeigt, mit QR-Code für Banking-Apps.",
    "No bank details yet. Enter them under “Manage website › Organisation details” – they then appear on the page automatically.":
        "Noch keine Bankverbindung. Trag sie unter „Webseite verwalten › Vereinsdaten“ ein – sie erscheint dann automatisch auf der Seite.",
    "Purpose and example amounts": "Verwendungszweck und Beispielbeträge",
    "Purpose of payment": "Verwendungszweck",
    "Empty: the default from “Manage website › Donations”.": "Leer: die Vorgabe aus „Webseite verwalten › Spenden“.",
    "Example amounts": "Beispielbeträge",
    "Shown as a suggestion only – never as donations received.": "Nur als Vorschlag – nie als eingegangene Spenden.",
    "My donation page": "Meine Spendenseite",
    "Bank details with QR code, purpose and example amounts – a page asking for donations.":
        "Bankverbindung mit QR-Code, Verwendungszweck und Beispielbeträgen – eine Seite, die um Spenden bittet.",
    "My contact page": "Meine Kontaktseite",
    "A contact form with your email address and your contact details.": "Ein Kontaktformular mit eurer E-Mail-Adresse und euren Kontaktdaten.",

    # ----------------------------------------------------------------------------------------
    # Plugin: Spenden
    # ----------------------------------------------------------------------------------------
    "IBAN copied": "IBAN kopiert",
    "Copy IBAN": "IBAN kopieren",
    "QR code for the bank transfer (GiroCode)": "QR-Code für die Überweisung (GiroCode)",
    "Scan with your banking app. The code contains the account holder, IBAN, BIC and purpose of payment shown here – you enter the amount yourself.":
        "Mit der Banking-App scannen. Der Code enthält Kontoinhaber, IBAN, BIC und Verwendungszweck wie hier angezeigt – den Betrag gibst du selbst ein.",
    "For example %s – every amount helps, you decide yourself.": "Zum Beispiel %s – jeder Betrag hilft, du entscheidest selbst.",
    "Donate online for this project": "Online für dieses Projekt spenden",
    "Donate with PayPal": "Mit PayPal spenden",
    "Donate via %s": "Über %s spenden",
    "(external website)": "(externe Webseite)",
    "Support us regularly as a supporting member": "Unterstütze uns regelmäßig als Fördermitglied",
    "Donation": "Spende",
    "%s €": "%s €",
    "Purpose of payment, PayPal and donation platforms, and notes on donation receipts. The bank details are taken from the organisation details.":
        "Verwendungszweck, PayPal und Spendenplattformen sowie Hinweise zu Spendenbescheinigungen. Die Bankverbindung kommt aus den Vereinsdaten.",
    "Suggested text for the transfer, for example “Donation”. On project pages the project name is added.":
        "Vorschlag für die Überweisung, zum Beispiel „Spende“. Auf Projektseiten kommt der Projektname dazu.",
    "PayPal link": "PayPal-Link",
    "Full address of your PayPal donation page, starting with https://. Empty: no PayPal button.":
        "Vollständige Adresse eurer PayPal-Spendenseite, beginnend mit https://. Leer: kein PayPal-Knopf.",
    "Donation platforms": "Spendenplattformen",
    "One platform per line in the form “Name | https://…”, for example “betterplace | https://www.betterplace.org/…”.":
        "Eine Plattform je Zeile in der Form „Name | https://…“, zum Beispiel „betterplace | https://www.betterplace.org/…“.",
    "Note on donation receipts": "Hinweis zu Spendenbescheinigungen",
    "For example: “For donations of 300 € or more we send you a donation receipt. Please give your address in the purpose of payment.”":
        "Zum Beispiel: „Ab 300 € schicken wir dir eine Spendenbescheinigung. Gib dafür bitte deine Adresse im Verwendungszweck an.“",
    "Note on charitable status": "Hinweis zur Gemeinnützigkeit",
    "For example who recognised your organisation as charitable and when. Please check the wording yourself – not legal advice.":
        "Zum Beispiel, wer euren Verein wann als gemeinnützig anerkannt hat. Bitte prüft den Wortlaut selbst – keine Rechtsberatung.",
    "Page about supporting membership": "Seite zur Fördermitgliedschaft",
    "Address of the page where people can become supporting members. Empty: no link.":
        "Adresse der Seite, auf der man Fördermitglied werden kann. Leer: kein Link.",
    "Enter the bank details under “Manage website › Organisation details” – then they appear here.":
        "Trag die Bankverbindung unter „Webseite verwalten › Vereinsdaten“ ein – dann erscheint sie hier.",
    "Empty: the default from “Manage website › Donations”; on project pages with the project name.":
        "Leer: die Vorgabe aus „Webseite verwalten › Spenden“; auf Projektseiten mit dem Projektnamen.",
    "For example “25, 50, 100”. Shown as a suggestion only – never as donations received.":
        "Zum Beispiel „25, 50, 100“. Nur als Vorschlag – nie als eingegangene Spenden.",
    "QR code for banking apps": "QR-Code für Banking-Apps",
    "PayPal and donation platforms": "PayPal und Spendenplattformen",
    "Notes on donation receipts and charitable status": "Hinweise zu Spendenbescheinigung und Gemeinnützigkeit",
    "Donation box": "Spendenbox",
    "Bank details from your organisation details with “Copy IBAN”, a QR code for banking apps, example amounts as suggestions and links to PayPal or donation platforms. No payment data is processed on your website.":
        "Bankverbindung aus euren Vereinsdaten mit „IBAN kopieren“, QR-Code für Banking-Apps, Beispielbeträgen als Vorschlag und Links zu PayPal oder Spendenplattformen. Auf eurer Webseite werden keine Zahlungsdaten verarbeitet.",
    "iban": "IBAN",
    "bank": "Bank",
    "qr": "QR",
    "girocode": "GiroCode",
    "paypal": "PayPal",
    "Membership enquiry and membership application as forms (requires the forms module).":
        "Mitgliedschaftsanfrage und Beitrittsantrag als Formulare (braucht das Modul „Formulare“).",
    # ----------------------------------------------------------------------------------------
    # Plugin: Schlüsselverwaltung
    # ----------------------------------------------------------------------------------------
    "This is not a valid recovery key.": "Das ist kein gültiger Wiederherstellungsschlüssel.",
    "The recovery key contains a typing error (checksum does not match).": "Der Wiederherstellungsschlüssel enthält einen Tippfehler (die Prüfsumme passt nicht).",
    "This recovery key does not belong to this website.": "Dieser Wiederherstellungsschlüssel gehört nicht zu dieser Webseite.",
    "A data key could not be recovered.": "Ein Datenschlüssel konnte nicht wiederhergestellt werden.",
    "No encryption key is available on this website.": "Auf dieser Webseite ist kein Schlüssel verfügbar.",
    "The encryption key does not match the stored data. Nothing was changed. Restore the previous key or use the recovery key.":
        "Der Schlüssel passt nicht zu den gespeicherten Daten. Es wurde nichts geändert. Stelle den bisherigen Schlüssel wieder her oder nutze den Wiederherstellungsschlüssel.",
    # ----------------------------------------------------------------------------------------
    # Plugin: Formulare
    # ----------------------------------------------------------------------------------------
    "Sorry, you are not allowed to do that.": "Das darfst du leider nicht.",
    "The form was open for a long time. Your entries are still here – please send the form again.":
        "Das Formular war lange geöffnet. Deine Eingaben sind noch da – bitte schick das Formular noch einmal ab.",
    "That was very fast. Please check your entries and send the form again.":
        "Das ging sehr schnell. Bitte prüf deine Eingaben und schick das Formular noch einmal ab.",
    "Many messages have been sent from your connection in a short time. Please try again in a few minutes.":
        "Von deiner Verbindung wurden in kurzer Zeit viele Nachrichten gesendet. Bitte versuch es in ein paar Minuten noch einmal.",
    "The automatic spam check in your browser did not finish. Please send the form again.":
        "Die automatische Spamprüfung in deinem Browser ist nicht fertig geworden. Bitte schick das Formular noch einmal ab.",
    "The form could not be sent from this address. Please open the page again and send the form from there.":
        "Von dieser Adresse aus ließ sich das Formular nicht senden. Bitte öffne die Seite neu und schick das Formular von dort ab.",
    "The message could not be accepted. Please try again later.": "Die Nachricht konnte nicht angenommen werden. Bitte versuch es später noch einmal.",
    "This form is not available.": "Dieses Formular ist nicht verfügbar.",
    "Please check the marked fields.": "Bitte prüf die markierten Felder.",
    "Your message could not be sent because of a technical problem. Your entries are still here – please try again later or contact us another way.":
        "Deine Nachricht konnte wegen eines technischen Problems nicht gesendet werden. Deine Eingaben sind noch da – bitte versuch es später noch einmal oder melde dich auf anderem Weg bei uns.",
    "Thank you! Your message has been sent.": "Danke! Deine Nachricht wurde gesendet.",
    "Contact form": "Kontaktformular",
    "Name, email address and message.": "Name, E-Mail-Adresse und Nachricht.",
    "Membership enquiry": "Mitgliedschaftsanfrage",
    "Non-binding: someone is interested and would like to hear more.": "Unverbindlich: Jemand hat Interesse und möchte mehr erfahren.",
    "Membership application": "Beitrittsantrag",
    "Binding application to join, with address, date of birth and acceptance of the statutes.":
        "Verbindlicher Antrag auf Mitgliedschaft mit Adresse, Geburtsdatum und Anerkennung der Satzung.",
    "Event enquiry": "Veranstaltungsanfrage",
    "Request for an event, with preferred date and number of people.": "Anfrage für eine Veranstaltung mit Wunschtermin und Personenzahl.",
    "Volunteering enquiry": "Anfrage Ehrenamt",
    "Someone would like to help: areas of interest and availability.": "Jemand möchte mithelfen: Interessen und Zeit.",
    "Individual form": "Eigenes Formular",
    "Starts with name and email address; add the fields you need.": "Beginnt mit Name und E-Mail-Adresse; ergänze die Felder, die du brauchst.",
    "Your name": "Dein Name",
    "Your email address": "Deine E-Mail-Adresse",
    "Phone number": "Telefonnummer",
    "Optional – only if you would like us to call you.": "Freiwillig – nur wenn wir dich anrufen sollen.",
    "I have read the privacy information and agree that my details are used to answer my request.":
        "Ich habe die Datenschutzhinweise gelesen und bin einverstanden, dass meine Angaben zur Beantwortung meiner Anfrage verwendet werden.",
    "Type of membership": "Art der Mitgliedschaft",
    "Full member": "Ordentliches Mitglied",
    "Supporting member": "Fördermitglied",
    "Interested in joining? Send us a non-binding enquiry – we will get in touch and answer your questions.":
        "Du möchtest mitmachen? Schick uns eine unverbindliche Anfrage – wir melden uns und beantworten deine Fragen.",
    "Your questions or a few words about yourself": "Deine Fragen oder ein paar Worte zu dir",
    "With this form you apply to become a member. The application is binding once we confirm it.":
        "Mit diesem Formular beantragst du die Mitgliedschaft. Der Antrag wird verbindlich, sobald wir ihn bestätigen.",
    "First name": "Vorname",
    "Last name": "Nachname",
    "Date of birth": "Geburtsdatum",
    "Street and number": "Straße und Hausnummer",
    "Postal code": "Postleitzahl",
    "City": "Ort",
    "I accept the statutes of the organisation.": "Ich erkenne die Satzung des Vereins an.",
    "Preferred date": "Wunschtermin",
    "Number of people": "Anzahl Personen",
    "What are you planning?": "Was hast du vor?",
    "Great that you would like to help! Tell us what interests you – there is no obligation.":
        "Schön, dass du mithelfen möchtest! Erzähl uns, was dich interessiert – ganz unverbindlich.",
    "Where would you like to help?": "Wo möchtest du mithelfen?",
    "Events": "Veranstaltungen",
    "Projects": "Projekte",
    "Public relations": "Öffentlichkeitsarbeit",
    "Wherever needed": "Wo Hilfe gebraucht wird",
    "When do you have time?": "Wann hast du Zeit?",
    "Your message": "Deine Nachricht",
    "[%1$s] New message via “%2$s”": "[%1$s] Neue Nachricht über „%2$s“",
    "yes": "ja",
    "no": "nein",
    "Sent from: %s": "Gesendet von: %s",
    "A copy is stored encrypted in the administration of the website (Manage website › Forms).":
        "Eine Kopie ist verschlüsselt in der Verwaltung der Webseite gespeichert (Webseite verwalten › Formulare).",
    "This message is not stored on the website.": "Diese Nachricht wird nicht auf der Webseite gespeichert.",
    "Thank you for your message. We have received it and will get back to you as soon as possible.\\n\\nKind regards\\n%s":
        "Danke für deine Nachricht. Sie ist bei uns angekommen, wir melden uns so bald wie möglich.\\n\\nViele Grüße\\n%s",
    "Your message to %s": "Deine Nachricht an %s",
    "[%1$s] Test message for “%2$s”": "[%1$s] Testnachricht für „%2$s“",
    "This is a test message. If you can read it, messages from this form reach you.":
        "Das ist eine Testnachricht. Wenn du sie lesen kannst, kommen Nachrichten aus diesem Formular bei dir an.",
    "Forms": "Formulare",
    "Form": "Formular",
    "Add form": "Formular hinzufügen",
    "Edit form": "Formular bearbeiten",
    "New form": "Neues Formular",
    "Search forms": "Formulare durchsuchen",
    "No forms yet.": "Noch keine Formulare.",
    "No forms in the trash.": "Keine Formulare im Papierkorb.",
    "All forms": "Alle Formulare",
    "Send another message": "Weitere Nachricht senden",
    "Checking for spam protection …": "Spamschutz wird geprüft …",
    "Please leave this field empty": "Bitte lass dieses Feld leer",
    "Required field": "Pflichtfeld",
    "Send": "Senden",
    "Error:": "Fehler:",
    "Privacy policy (opens in a new tab)": "Datenschutzerklärung (öffnet in neuem Tab)",
    "Please choose": "Bitte wählen",
    "Submission not found.": "Einsendung nicht gefunden.",
    "Default recipient, spam protection and how long stored submissions are kept.":
        "Standard-Empfänger, Spamschutz und wie lange gespeicherte Einsendungen aufbewahrt werden.",
    "Default recipient": "Standard-Empfänger",
    "Email address that receives messages when a form has no recipient of its own. Empty: the email address of the organisation, otherwise that of the website.":
        "E-Mail-Adresse, an die Nachrichten gehen, wenn ein Formular keinen eigenen Empfänger hat. Leer: die E-Mail-Adresse des Vereins, sonst die der Webseite.",
    "email": "E-Mail",
    "contact": "Kontakt",
    "Keep stored submissions for (days)": "Gespeicherte Einsendungen aufbewahren (Tage)",
    "Only applies to forms where storing is switched on (off by default). Older submissions are deleted automatically once a day.":
        "Gilt nur für Formulare mit eingeschalteter Speicherung (standardmäßig aus). Ältere Einsendungen werden einmal täglich automatisch gelöscht.",
    "Messages per visitor and form within 10 minutes": "Nachrichten je Besucher und Formular innerhalb von 10 Minuten",
    "Protects against floods of messages. Visitors are recognised by a short-lived, encrypted fingerprint of their address, never by the address itself.":
        "Schützt vor Nachrichtenfluten. Besucher werden an einem kurzlebigen, verschlüsselten Fingerabdruck ihrer Adresse erkannt, nie an der Adresse selbst.",
    "Additional spam check in the browser": "Zusätzliche Spamprüfung im Browser",
    "The browser of the visitor solves a small arithmetic task before sending (usually under a second, no external service). Without JavaScript the form still works with the other checks.":
        "Der Browser der Besucher löst vor dem Senden eine kleine Rechenaufgabe (meist unter einer Sekunde, ohne externen Dienst). Ohne JavaScript funktioniert das Formular weiter mit den übrigen Prüfungen.",
    "Form submissions": "Formular-Einsendungen",
    "Form submission": "Formular-Einsendung",
    "Submissions cannot be stored because the encryption key is not available.":
        "Einsendungen können nicht gespeichert werden, weil der Schlüssel nicht verfügbar ist.",
    "Form submissions (Wir-mittendrin)": "Formular-Einsendungen (Wir-mittendrin)",
    "Date": "Datum",
    "Note": "Hinweis",
    "The content cannot be decrypted at the moment (encryption key not available).":
        "Der Inhalt lässt sich gerade nicht entschlüsseln (Schlüssel nicht verfügbar).",
    "If you send us a message using a form on this website, we use your details to answer your request. The message is sent to us by email. Forms ask only for what is needed to answer you; required fields are marked.":
        "Wenn du uns über ein Formular auf dieser Webseite schreibst, verwenden wir deine Angaben, um deine Anfrage zu beantworten. Die Nachricht wird uns per E-Mail zugestellt. Formulare fragen nur, was für die Antwort nötig ist; Pflichtfelder sind gekennzeichnet.",
    "Storing messages on the website is switched off by default. If it is switched on for a form, the message is stored encrypted and deleted automatically after the period set for that form (90 days by default).":
        "Das Speichern von Nachrichten auf der Webseite ist standardmäßig ausgeschaltet. Ist es für ein Formular eingeschaltet, wird die Nachricht verschlüsselt gespeichert und nach der für das Formular eingestellten Frist automatisch gelöscht (standardmäßig 90 Tage).",
    "To protect against spam, a short-lived, encrypted fingerprint of your connection is kept for up to 10 minutes; your IP address itself is not stored. No external services are used for spam protection.":
        "Zum Schutz vor Spam wird ein kurzlebiger, verschlüsselter Fingerabdruck deiner Verbindung bis zu 10 Minuten aufbewahrt; deine IP-Adresse selbst wird nicht gespeichert. Für den Spamschutz werden keine externen Dienste genutzt.",
    "Suggested text – not legal advice. Please check and adapt it to your organisation.":
        "Textvorschlag – keine Rechtsberatung. Bitte prüft und passt ihn an euren Verein an.",
    "Wir-mittendrin forms": "Wir-mittendrin-Formulare",
    "Please confirm that you have read the privacy information.": "Bitte bestätige, dass du die Datenschutzhinweise gelesen hast.",
    "Please tick this box to continue.": "Bitte setz hier einen Haken, um fortzufahren.",
    "Please choose an option.": "Bitte wähl eine Möglichkeit aus.",
    "Please fill in this field.": "Bitte füll dieses Feld aus.",
    "Please choose from the options shown.": "Bitte wähl aus den angezeigten Möglichkeiten.",
    "Please use at most %d characters.": "Bitte nutze höchstens %d Zeichen.",
    "Please enter a valid email address, for example name@example.org.": "Bitte gib eine gültige E-Mail-Adresse ein, zum Beispiel name@example.org.",
    "Please enter a phone number using digits, spaces and + ( ) / - only.": "Bitte gib eine Telefonnummer nur mit Ziffern, Leerzeichen und + ( ) / - ein.",
    "Please enter a date in the form YYYY-MM-DD.": "Bitte gib ein Datum in der Form JJJJ-MM-TT ein.",
    "Please choose a date on or after %s.": "Bitte wähl ein Datum ab dem %s.",
    "Please choose a date on or before %s.": "Bitte wähl ein Datum bis zum %s.",
    # Editor: Formular und Formularfelder
    "(no label yet)": "(noch keine Beschriftung)",
    "Field": "Feld",
    "Label": "Beschriftung",
    "Text next to the box": "Text neben dem Kästchen",
    "Visible above the field. Say clearly what you are asking for.": "Steht über dem Feld. Sag deutlich, wonach du fragst.",
    "Required field": "Pflichtfeld",
    "Always required. A link to your privacy policy (Settings › Privacy) is added automatically.":
        "Immer Pflicht. Ein Link zu eurer Datenschutzerklärung (Einstellungen › Datenschutz) wird automatisch ergänzt.",
    "Help text": "Hilfetext",
    "Optional hint below the label, for example what the information is used for.":
        "Freiwilliger Hinweis unter der Beschriftung, zum Beispiel wofür die Angabe gebraucht wird.",
    "Placeholder": "Platzhalter",
    "Example inside the empty field. Does not replace the label.": "Beispiel im leeren Feld. Ersetzt nicht die Beschriftung.",
    "Options": "Auswahlmöglichkeiten",
    "One option per line.": "Eine Möglichkeit je Zeile.",
    "Earliest date": "Frühestes Datum",
    "Latest date": "Spätestes Datum",
    "Advanced": "Erweitert",
    "Technical name": "Technischer Name",
    "Used internally and in stored submissions. Lowercase letters, digits and dashes.":
        "Wird intern und in gespeicherten Einsendungen verwendet. Kleinbuchstaben, Ziffern und Bindestriche.",
    "Choose a form": "Formular wählen",
    "Choose an existing form or create a new one from a template. You can change the fields afterwards.":
        "Wähl ein vorhandenes Formular oder leg ein neues aus einer Vorlage an. Die Felder kannst du danach ändern.",
    "New form from template": "Neues Formular aus Vorlage",
    "Name of the form (optional)": "Name des Formulars (freiwillig)",
    "Create form": "Formular anlegen",
    "Edit fields": "Felder bearbeiten",
    "Fields, recipients and the confirmation message are set in the form itself (“Edit fields”). Changes apply wherever the form is used.":
        "Felder, Empfänger und die Bestätigung stellst du im Formular selbst ein („Felder bearbeiten“). Änderungen gelten überall, wo das Formular verwendet wird.",
    "Send test message": "Testnachricht senden",
    "Save first – the test uses the saved recipients.": "Erst speichern – der Test nutzt die gespeicherten Empfänger.",
    "Test message sent to %s.": "Testnachricht an %s gesendet.",
    "The test message could not be sent. Please check the email settings of the website (for example with an SMTP plugin).":
        "Die Testnachricht konnte nicht gesendet werden. Bitte prüf die E-Mail-Einstellungen der Webseite (zum Beispiel mit einem SMTP-Plugin).",
    "Recipients": "Empfänger",
    "Email addresses that receive the messages, separated by commas. Empty: the default recipient from “Manage website › Forms”.":
        "E-Mail-Adressen, die die Nachrichten bekommen, durch Kommas getrennt. Leer: der Standard-Empfänger aus „Webseite verwalten › Formulare“.",
    "Message after sending": "Meldung nach dem Senden",
    "Shown on the page after the form has been sent. Empty: “Thank you! Your message has been sent.”":
        "Erscheint auf der Seite, nachdem das Formular gesendet wurde. Leer: „Danke! Deine Nachricht wurde gesendet.“",
    "Text on the button": "Text auf dem Knopf",
    "Send a confirmation email to the sender": "Bestätigungs-E-Mail an die Absenderin oder den Absender",
    "Only the text below is sent, never the entries – so the form cannot be misused to send spam.":
        "Verschickt wird nur der Text unten, nie die Eingaben – so lässt sich das Formular nicht zum Spamversand missbrauchen.",
    "Text of the confirmation email": "Text der Bestätigungs-E-Mail",
    "Also store messages on the website": "Nachrichten auch auf der Webseite speichern",
    "Off by default. If on, messages are stored encrypted under “Manage website › Forms” and deleted automatically after the period below.":
        "Standardmäßig aus. Wenn an, werden Nachrichten verschlüsselt unter „Webseite verwalten › Formulare“ gespeichert und nach der Frist unten automatisch gelöscht.",
    "Delete stored messages after (days)": "Gespeicherte Nachrichten löschen nach (Tagen)",
    "0: the default from “Manage website › Forms” (90 days).": "0: die Vorgabe aus „Webseite verwalten › Formulare“ (90 Tage).",
    "Sending and storing": "Versand und Speicherung",
    "Form field": "Formularfeld",
    "A field of the form with label, optional help text and required marker. Checked again on the server when the form is sent.":
        "Ein Feld des Formulars mit Beschriftung, freiwilligem Hilfetext und Pflicht-Kennzeichnung. Wird beim Senden auf dem Server erneut geprüft.",
    "field": "Feld",
    "input": "Eingabe",
    "form": "Formular",
    "Text field": "Textfeld",
    "A single line of text, for example a name.": "Eine Textzeile, zum Beispiel ein Name.",
    "Multi-line text field": "Mehrzeiliges Textfeld",
    "Space for a longer message.": "Platz für eine längere Nachricht.",
    "Email address": "E-Mail-Adresse",
    "Checked for a valid address; also used as reply address.": "Wird auf eine gültige Adresse geprüft und als Antwortadresse verwendet.",
    "Digits, spaces and + ( ) / - only.": "Nur Ziffern, Leerzeichen und + ( ) / -.",
    "Dropdown": "Auswahlliste",
    "Choose one of several options.": "Eine von mehreren Möglichkeiten wählen.",
    "Multiple choice": "Mehrfachauswahl",
    "Tick several options.": "Mehrere Möglichkeiten ankreuzen.",
    "Checkbox": "Kästchen zum Ankreuzen",
    "A single tick box, for example to accept something.": "Ein einzelnes Kästchen, zum Beispiel um etwas zu bestätigen.",
    "A date with an optional earliest and latest day.": "Ein Datum, wahlweise mit frühestem und spätestem Tag.",
    "Privacy consent": "Datenschutz-Einwilligung",
    "Required consent with a link to the privacy policy.": "Pflicht-Einwilligung mit Link zur Datenschutzerklärung.",
    "Shows a contact or enquiry form. Spam protection without external services; messages are sent by email and only stored if you switch it on.":
        "Zeigt ein Kontakt- oder Anfrageformular. Spamschutz ohne externe Dienste; Nachrichten gehen per E-Mail und werden nur gespeichert, wenn du es einschaltest.",
    "enquiry": "Anfrage",
    "membership": "Mitgliedschaft",
    "volunteer": "Ehrenamt",
    # ----------------------------------------------------------------------------------------
    # Plugin: Datenschutz, Checkliste, Cockpit
    # ----------------------------------------------------------------------------------------
    "Fonts": "Schriften",
    "The fonts of the Wir-mittendrin theme are loaded from your own website, not from Google or other services.":
        "Die Schriften des Wir-mittendrin-Themes werden von eurer eigenen Webseite geladen, nicht von Google oder anderen Diensten.",
    "Another theme is active. Please check whether it loads fonts from external services.":
        "Ein anderes Theme ist aktiv. Bitte prüf, ob es Schriften von externen Diensten lädt.",
    "Videos, maps and posts from other services": "Videos, Karten und Beiträge anderer Dienste",
    "Embedded content is handled by %s.": "Eingebettete Inhalte übernimmt %s.",
    "Embedded content is only loaded after a click (two-click solution).": "Eingebettete Inhalte werden erst nach einem Klick geladen (Zwei-Klick-Lösung).",
    "Embedded content is loaded immediately. Data is sent to the services without asking the visitors.":
        "Eingebettete Inhalte werden sofort geladen. Daten gehen an die Dienste, ohne die Besucher zu fragen.",
    "Privacy policy": "Datenschutzerklärung",
    "A privacy policy page is set (Settings › Privacy). Forms and placeholders link to it.":
        "Eine Datenschutzerklärung ist festgelegt (Einstellungen › Datenschutz). Formulare und Platzhalter verlinken darauf.",
    "No privacy policy page is set. Create one under Settings › Privacy – WordPress offers suggested text, including text for Wir-mittendrin forms.":
        "Es ist keine Datenschutzerklärung festgelegt. Leg sie unter Einstellungen › Datenschutz an – WordPress schlägt Text vor, auch für die Wir-mittendrin-Formulare.",
    "Stored form messages": "Gespeicherte Formularnachrichten",
    "No form stores messages on the website; they are only sent by email.": "Kein Formular speichert Nachrichten auf der Webseite; sie gehen nur per E-Mail.",
    "%d form stores messages – encrypted and deleted automatically after the set period.": (
        "%d Formular speichert Nachrichten – verschlüsselt und nach der eingestellten Frist automatisch gelöscht.",
        "%d Formulare speichern Nachrichten – verschlüsselt und nach der eingestellten Frist automatisch gelöscht."),
    "%d form stores messages, but the encryption key is not yet in wp-config.php. See “Manage website › Forms”.": (
        "%d Formular speichert Nachrichten, aber der Schlüssel steht noch nicht in der wp-config.php. Siehe „Webseite verwalten › Formulare“.",
        "%d Formulare speichern Nachrichten, aber der Schlüssel steht noch nicht in der wp-config.php. Siehe „Webseite verwalten › Formulare“."),
    "Spam protection": "Spamschutz",
    "Forms are protected without external services (no reCAPTCHA). Only a short-lived, encrypted fingerprint of the connection is kept for up to 10 minutes.":
        "Formulare sind ohne externe Dienste geschützt (kein reCAPTCHA). Nur ein kurzlebiger, verschlüsselter Fingerabdruck der Verbindung wird bis zu 10 Minuten aufbewahrt.",
    "Sending emails": "E-Mail-Versand",
    "Emails are sent through %s.": "E-Mails werden über %s verschickt.",
    "Emails are sent by the web server. With an SMTP plugin (for example WP Mail SMTP) they arrive more reliably – mention the mail provider in your privacy policy.":
        "E-Mails verschickt der Webserver. Mit einem SMTP-Plugin (zum Beispiel WP Mail SMTP) kommen sie zuverlässiger an – nennt den Mail-Anbieter in eurer Datenschutzerklärung.",
    "Contact details of people": "Kontaktdaten von Personen",
    "Email address or phone number of %d person is published. Only publish them with consent.": (
        "E-Mail-Adresse oder Telefonnummer von %d Person ist veröffentlicht. Veröffentliche sie nur mit Einverständnis.",
        "E-Mail-Adressen oder Telefonnummern von %d Personen sind veröffentlicht. Veröffentliche sie nur mit Einverständnis."),
    "Comments": "Kommentare",
    "Comments are switched off for new posts.": "Kommentare sind für neue Beiträge ausgeschaltet.",
    "Comments are open for new posts. WordPress then stores name, email address and IP address of commenters.":
        "Kommentare sind für neue Beiträge geöffnet. WordPress speichert dann Name, E-Mail-Adresse und IP-Adresse der Kommentierenden.",
    "Encryption not available": "Verschlüsselung nicht verfügbar",
    "The PHP extension “sodium” is missing. Form messages are only sent by email, not stored. Ask your hosting provider.":
        "Die PHP-Erweiterung „sodium“ fehlt. Formularnachrichten werden nur per E-Mail verschickt, nicht gespeichert. Frag euren Hosting-Anbieter.",
    "Encryption key does not match": "Schlüssel passt nicht",
    "Stored form messages cannot be read and new ones are not stored. Restore the previous key or use the recovery key. Nothing has been deleted.":
        "Gespeicherte Formularnachrichten sind nicht lesbar und neue werden nicht gespeichert. Stell den bisherigen Schlüssel wieder her oder nutze den Wiederherstellungsschlüssel. Es wurde nichts gelöscht.",
    "Store the encryption key in wp-config.php": "Schlüssel in der wp-config.php hinterlegen",
    "Form messages are encrypted, but the key is stored in the database. It is safer in wp-config.php – the forms page shows how.":
        "Formularnachrichten sind verschlüsselt, der Schlüssel liegt aber in der Datenbank. Sicherer ist er in der wp-config.php – wie das geht, zeigt die Seite „Formulare“.",
    "Create a recovery key": "Wiederherstellungsschlüssel erzeugen",
    "Without a recovery key, stored messages cannot be read again if the encryption key is lost.":
        "Ohne Wiederherstellungsschlüssel lassen sich gespeicherte Nachrichten nicht mehr lesen, wenn der Schlüssel verloren geht.",
    "A form message could not be sent": "Eine Formularnachricht konnte nicht gesendet werden",
    "The last attempt to send a form message by email failed. Please check the email settings (for example with an SMTP plugin) and send a test message from the form.":
        "Der letzte Versuch, eine Formularnachricht per E-Mail zu senden, ist fehlgeschlagen. Bitte prüf die E-Mail-Einstellungen (zum Beispiel mit einem SMTP-Plugin) und schick aus dem Formular eine Testnachricht.",
    "Open forms": "Formulare öffnen",
    "How content from other services (videos, maps, social media) is embedded, and what your website loads and stores.":
        "Wie Inhalte anderer Dienste (Videos, Karten, soziale Medien) eingebettet werden und was eure Webseite lädt und speichert.",
    "Embedded videos, maps and posts": "Eingebettete Videos, Karten und Beiträge",
    "“Two clicks” (recommended): visitors first see a placeholder and decide themselves whether content is loaded from the other service. “Cookie plugin”: an installed consent plugin (Complianz, Real Cookie Banner, Borlabs) takes over. “Directly”: content loads immediately – data is sent to the service without being asked.":
        "„Zwei Klicks“ (empfohlen): Besucher sehen zuerst einen Platzhalter und entscheiden selbst, ob Inhalte vom anderen Dienst geladen werden. „Cookie-Plugin“: Ein installiertes Einwilligungs-Plugin (Complianz, Real Cookie Banner, Borlabs) übernimmt. „Direkt“: Inhalte laden sofort – Daten gehen ungefragt an den Dienst.",
    "map": "Karte",
    "cookies": "Cookies",
    "consent": "Einwilligung",
    "This content is provided by %s. When it is loaded, data such as your IP address is sent to the service.":
        "Dieser Inhalt wird von %s bereitgestellt. Beim Laden werden Daten wie deine IP-Adresse an den Dienst übertragen.",
    "Content from %s": "Inhalt von %s",
    "Load content from %s": "Inhalt von %s laden",
    "Open on %s": "Auf %s öffnen",
    "an external service": "einem externen Dienst",
    "Descriptions and preview pictures for search engines and social media. If you use an SEO plugin, it takes over.":
        "Beschreibungen und Vorschaubilder für Suchmaschinen und soziale Medien. Nutzt ihr ein SEO-Plugin, übernimmt es diese Aufgabe.",
    "Basic search engine information": "Grundangaben für Suchmaschinen",
    "Adds a description, a preview picture for social media and structured data about your organisation. Switched off automatically while an SEO plugin such as Yoast SEO or Rank Math is active.":
        "Ergänzt eine Beschreibung, ein Vorschaubild für soziale Medien und strukturierte Daten über euren Verein. Schaltet sich automatisch ab, solange ein SEO-Plugin wie Yoast SEO oder Rank Math aktiv ist.",
    "description": "Beschreibung",
    "Home": "Startseite",
    "Empty: the beginning of the text is used.": "Leer: Der Anfang des Textes wird verwendet.",
    "%1$d characters – search engines usually show about %2$d. The rest is cut off.":
        "%1$d Zeichen – Suchmaschinen zeigen meist etwa %2$d. Der Rest wird abgeschnitten.",
    "%1$d of about %2$d characters.": "%1$d von etwa %2$d Zeichen.",
    "Description for search engines": "Beschreibung für Suchmaschinen",
    "Event published.": "Veranstaltung veröffentlicht.",
    "Event updated.": "Veranstaltung aktualisiert.",
    "Event reverted to draft.": "Veranstaltung ist wieder ein Entwurf.",
    "Event scheduled.": "Veranstaltung geplant.",
    "Form published.": "Formular veröffentlicht.",
    "Form updated.": "Formular aktualisiert.",
    "Form reverted to draft.": "Formular ist wieder ein Entwurf.",
    "Form scheduled.": "Formular geplant.",
    "Partner published.": "Partner veröffentlicht.",
    "Partner updated.": "Partner aktualisiert.",
    "Partner reverted to draft.": "Partner ist wieder ein Entwurf.",
    "Partner scheduled.": "Partner geplant.",
    "Person published.": "Person veröffentlicht.",
    "Person updated.": "Person aktualisiert.",
    "Person reverted to draft.": "Person ist wieder ein Entwurf.",
    "Person scheduled.": "Person geplant.",
    "Project published.": "Projekt veröffentlicht.",
    "Project updated.": "Projekt aktualisiert.",
    "Project reverted to draft.": "Projekt ist wieder ein Entwurf.",
    "Project scheduled.": "Projekt geplant.",
    "Legal notice page": "Seite für das Impressum",
    "Linked in the footer next to the privacy policy. Automatic: the published page with the address /impressum/.":
        "Wird im Fußbereich neben der Datenschutzerklärung verlinkt. Automatisch: die veröffentlichte Seite mit der Adresse /impressum/.",
    "Legal": "Rechtliches",
    "Automatic: the published page with the address /impressum/": "Automatisch: die veröffentlichte Seite mit der Adresse /impressum/",
    "%s (draft – appears once published)": "%s (Entwurf – erscheint erst nach dem Veröffentlichen)",
    "(no title)": "(ohne Titel)",
    "Links to the legal notice and the privacy policy. Hide them only if both are in the footer menu.":
        "Links zum Impressum und zur Datenschutzerklärung. Blende sie nur aus, wenn beide im Fußbereich-Menü stehen.",
}
