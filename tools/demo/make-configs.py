#!/usr/bin/env python3
"""Quelle der vier Demo-Sets (Phase 7, A37): gemeinsamer Seitenaufbau und die Texte der
vier erfundenen Beispielvereine. Schreibt tools/demo/sets/{set}.json; daraus baut
tools/demo/build-sets.php die Sets im Begleitplugin.

    python3 tools/demo/make-configs.py && WPDIR=.local/wordpress php tools/demo/build-sets.php

Alle Namen, Adressen, Bankdaten und Personen sind erfunden (Beispiel). Die IBAN ist eine
bekannte Test-IBAN mit gültiger Prüfziffer.
"""

import json
import os

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
OUT = os.path.join(ROOT, "tools/demo/sets")

INTRO_HEAD = '<h2 class="wp-block-heading">Über uns</h2>'
INTRO_LEAD = "Ein kurzer, größerer Einleitungssatz sagt in einem Atemzug, worum es vor allem geht."
INTRO_BODY = ("Hier ist Platz für Einzelheiten: was euer Verein anbietet, wie er organisiert ist und wer mitmacht. "
              "Auf großen Bildschirmen wird der Text automatisch auf zwei Spalten verteilt, auf dem Smartphone steht er in einer Spalte.")
PAGE_LEAD = "Beschreibe in zwei, drei Sätzen, worum es auf dieser Seite geht und was Besucherinnen und Besucher hier erwartet."
PAGE_BODY = "Schreib in deinen eigenen Worten, so wie du mit jemandem an der Tür eures Vereins sprechen würdest."
START_LINE = "Unser Verein bringt Menschen zusammen – beschreibe hier in ein, zwei Sätzen, was ihr tut und für wen ihr da seid."


def intro(head, lead, body):
    return {
        INTRO_HEAD: f'<h2 class="wp-block-heading">{head}</h2>',
        INTRO_LEAD: lead,
        INTRO_BODY: body,
    }


def more_links(title="Mehr über uns"):
    items = [
        ("vorstand", "Vorstand und Ansprechpersonen"),
        ("partner", "Partner und Förderer"),
        ("galerie", "Bildergalerie"),
        ("faq", "Häufige Fragen"),
        ("downloads", "Satzung und Formulare"),
    ]
    lis = "".join(
        f'<!-- wp:list-item -->\n<li><a href="{{{{page:{slug}}}}}">{label}</a></li>\n<!-- /wp:list-item -->\n'
        for slug, label in items
    )
    return (
        '<!-- wp:group {"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}} -->\n'
        '<div class="wp-block-group alignfull is-style-abschnitt-hell"><!-- wp:heading -->\n'
        f'<h2 class="wp-block-heading">{title}</h2>\n<!-- /wp:heading -->\n\n'
        f'<!-- wp:list -->\n<ul class="wp-block-list">{lis}</ul>\n<!-- /wp:list --></div>\n<!-- /wp:group -->'
    )


def legal(c):
    """Impressum und Datenschutz: erfundene Angaben, deutlich als Beispiel gekennzeichnet."""
    note = ("Vorlage – keine Rechtsberatung. Ersetze alle markierten Platzhalter und lass den Text prüfen, "
            "wenn du unsicher bist.")
    example = "Beispieltext eines erfundenen Vereins – keine Rechtsberatung."
    return {
        "impressum": {
            note: example,
            "[Namen der vertretungsberechtigten Vorstandsmitglieder laut Satzung]": f"{c['people'][0][0]} (Vorsitz), {c['people'][1][0]} (stellvertretender Vorsitz)",
            "[Vereinsregister: Amtsgericht, Registernummer]": "Vereinsregister beim Amtsgericht Beispielstadt, VR 0000 (Beispiel)",
            "[Name und Anschrift der verantwortlichen Person]": f"{c['people'][0][0]}, {c['street']}, {c['postal_code']} {c['city']}",
            "[Optional: Finanzamt, Steuernummer, Datum des letzten Freistellungsbescheids]": "Finanzamt Beispielstadt, Steuernummer 00/000/00000 (Beispiel)",
        },
        "datenschutz": {
            note: example,
            "[Hosting-Anbieter: Name, Anschrift, Vertrag zur Auftragsverarbeitung]": "Die Webseite liegt bei der Beispiel-Hosting GmbH (Beispiel). Mit ihr besteht ein Vertrag zur Auftragsverarbeitung.",
            "[Kontakt per E-Mail oder Formular: Zweck, Rechtsgrundlage, Speicherdauer]": "Wenn du uns schreibst, verwenden wir deine Angaben nur, um deine Anfrage zu beantworten (Art. 6 Abs. 1 lit. b und f DSGVO). Nachrichten löschen wir spätestens nach sechs Monaten.",
            "[Weitere eingesetzte Dienste, falls vorhanden]": "Weitere Dienste setzen wir nicht ein.",
            "[Zuständige Aufsichtsbehörde eures Bundeslandes]": "Zuständig ist die Datenschutzaufsicht des Landes (Beispiel).",
        },
    }


def pages(c):
    """Gemeinsamer Seitenaufbau: 15 Seiten (Tradition: 16), alle Seitentypen nach ADR-023."""
    t = c["texts"]
    lg = legal(c)
    out = [
        {"slug": "startseite", "title": t["front_title"], "patterns": [c["start"]], "front": True, "menu": 1,
         "menu_label": "Start", "replace": t["start"]},
        {"slug": "ueber-uns", "title": "Über uns", "patterns": ["seite-ueber-uns"], "menu": 2,
         "replace": {PAGE_LEAD: t["about_lead"], PAGE_BODY: t["about_body"], **t.get("about", {})}, "append": more_links()},
        {"slug": "projekte", "title": t.get("projects_title", "Projekte"), "patterns": ["seite-projekte"], "menu": 3,
         "replace": intro(*t["projects_intro"])},
        {"slug": "aktuelles", "title": "Aktuelles", "posts_page": True, "menu": 4},
        {"slug": "termine", "title": "Termine", "patterns": ["seite-kalender"], "menu": 5},
        {"slug": "mitmachen", "title": "Mitglied werden", "patterns": ["seite-mitglied-werden-formular"], "menu": 6,
         "menu_label": "Mitmachen", "replace": t.get("member", {})},
        {"slug": "kontakt", "title": "Kontakt", "patterns": ["seite-kontakt-formular"], "menu": 7,
         "replace": t.get("contact", {})},
        {"slug": "spenden", "title": "Spenden", "patterns": ["seite-spenden"],
         "replace": {PAGE_LEAD: t["donate_lead"], PAGE_BODY: t["donate_body"]}},
        {"slug": "vorstand", "title": "Vorstand", "patterns": ["seite-vorstand"], "replace": intro(*t["board_intro"])},
        {"slug": "partner", "title": "Partner und Förderer", "patterns": ["seite-partner"], "replace": intro(*t["partner_intro"])},
        {"slug": "galerie", "title": "Bildergalerie", "patterns": ["seite-bildergalerie"],
         "replace": {**intro(*t["gallery_intro"]), "Foto: Name der Fotografin oder des Fotografen": t["gallery_credit"],
                     **t.get("gallery", {})}},
        {"slug": "faq", "title": "Häufige Fragen", "patterns": ["seite-faq"], "replace": intro(*t["faq_intro"])},
        {"slug": "downloads", "title": "Downloads", "patterns": ["seite-downloads"], "replace": intro(*t["downloads_intro"])},
        {"slug": "impressum", "title": "Impressum", "patterns": ["seite-impressum"], "replace": lg["impressum"]},
        {"slug": "datenschutz", "title": "Datenschutzerklärung", "patterns": ["seite-datenschutz"], "privacy": True,
         "replace": lg["datenschutz"]},
    ]
    return out + c.get("extra_pages", [])


def entries(c):
    out = []
    for i, (name, role, groups, bio) in enumerate(c["people"]):
        key = "person-" + str(i + 1)
        out.append({
            "type": "vw_person", "key": key, "title": name, "excerpt": bio, "order": i + 1, "image": key,
            "meta": {
                "wm_role_title": role,
                "wm_email": key + "@example.org",
                "wm_publish_email": "vorstand" in groups or "ansprechpartner" in groups,
                "wm_detail_page": i == 0,
            },
            "terms": {"vw_person_group": {g: {"vorstand": "Vorstand", "ansprechpartner": "Ansprechpersonen", "team": "Team"}[g] for g in groups}},
        })
    for i, (name, category, featured, text) in enumerate(c["partners"]):
        key = "partner-" + str(i + 1)
        out.append({
            "type": "vw_partner", "key": key, "title": name, "excerpt": text, "order": i + 1, "image": key,
            "meta": {"wm_featured": featured, "wm_url": "https://example.org/", "wm_link_enabled": False},
            "terms": {"vw_partner_category": {category.lower().replace("ö", "oe"): category}},
        })
    for i, p in enumerate(c["projects"]):
        out.append({
            "type": "vw_project", "key": "projekt-" + str(i + 1), "title": p["title"], "excerpt": p["excerpt"],
            "content": p["content"], "image": p["image"],
            "meta": {k: v for k, v in {
                "wm_start_date": p["start"],
                "wm_end_date": p.get("end"),
                "wm_funding_goal": p.get("goal"),
                "wm_funding_raised": p.get("raised"),
                "wm_featured": i == 0,
                "wm_contact_person": "@person-" + str(p.get("contact", 1)),
                "wm_partners": ["@partner-" + str(n) for n in p.get("partners", [])],
            }.items() if v is not None},
            "terms": {"vw_project_status": {p["status"]: {"laufend": "Laufend", "in-vorbereitung": "In Vorbereitung", "abgeschlossen": "Abgeschlossen"}[p["status"]]},
                      "vw_project_category": {p["category"].lower().replace(" ", "-").replace("ä", "ae").replace("ü", "ue"): p["category"]}},
        })
    for i, e in enumerate(c["events"]):
        meta = {
            "wm_start": "{{date:" + e["when"] + "}}T" + e["from"],
            "wm_end": "{{date:" + e["when"] + "}}T" + e["to"],
            "wm_venue_name": e["venue"],
            "wm_venue_address": c["street"] + "\n" + c["postal_code"] + " " + c["city"],
            "wm_cost": e.get("cost", "Eintritt frei"),
            "wm_featured": i == 0,
            "wm_contact_person": "@person-" + str(e.get("contact", 1)),
        }
        if e.get("weekly"):
            meta["wm_recurrence"] = {"freq": "weekly", "interval": 1, "byday": [e["weekly"]], "end": "never"}
        if e.get("info"):
            meta["wm_registration_info"] = e["info"]
        out.append({
            "type": "vw_event", "key": "termin-" + str(i + 1), "title": e["title"], "excerpt": e["excerpt"],
            "content": e["content"], "image": e.get("image"), "meta": meta,
            "terms": {"vw_event_category": {e["category"].lower().replace(" ", "-"): e["category"]}},
        })
    return out


# Downloads (Titel im Downloads-Block der Vorlage → Beispiel-PDF in demo/_shared/dokumente).
DOCUMENTS = {
    "satzung": "Satzung (aktuelle Fassung)",
    "geschaeftsordnung": "Geschäftsordnung",
    "beitragsordnung": "Beitragsordnung",
    "mitgliedsantrag": "Mitgliedsantrag",
    "foerdermitgliedschaft": "Antrag auf Fördermitgliedschaft",
    "sepa": "SEPA-Lastschriftmandat",
    "jahresbericht-2025": "Jahresbericht 2025",
    "jahresbericht-2024": "Jahresbericht 2024",
    "jahresbericht-2023": "Jahresbericht 2023",
}


def links(c):
    """Ziele für Links der Vorlagen, die nur auf „#“ zeigen (nach Linktext)."""
    from urllib.parse import quote
    out = {
        "Jetzt beantragen": "{{page:kontakt}}",
        "Jetzt Mitglied werden": "{{page:mitmachen}}",
        "Mitglied werden": "{{page:mitmachen}}",
        "Mach mit": "{{page:mitmachen}}",
        "Jetzt unterstützen": "{{page:spenden}}",
        "Lerne uns kennen": "{{page:ueber-uns}}",
        "Zu den Angeboten": "{{page:projekte}}",
        "Termine ansehen": "{{page:termine}}",
        "Alle Einzelheiten": "{{page:termine}}",
        "Satzung lesen": "{{url:doc-satzung}}",
        "Mehr zum Wohnen": "{{page:haus-beispielhof}}",
        "Haus besichtigen": "{{page:haus-beispielhof}}",
        "In einem Kartendienst öffnen": "https://www.openstreetmap.org/search?query=" + quote(c["street"] + ", " + c["postal_code"] + " " + c["city"]),
    }
    return out


def photo_credits(set_id):
    """Ausgewählte CC0-Fotos (fetch-media.mjs) mit Titel und Alternativtext, sonst leer."""
    path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "sets", set_id + ".credits.json")
    if not os.path.exists(path):
        return {}
    with open(path, encoding="utf-8") as f:
        return json.load(f)["images"]


def media(set_id, c):
    m = {}
    photos = photo_credits(set_id)
    for key, (title, alt) in c["photos"].items():
        p = photos.get(key)
        if p:
            m[key] = {"file": "medien/" + key + ".webp", "title": p["title"], "alt": p["alt"],
                      "credit": "Foto: WordPress-Fotoverzeichnis, CC0 1.0 (" + p["source"] + ")"}
        else:
            m[key] = {"file": "medien/" + key + ".webp", "title": title, "alt": alt, "credit": "Platzhalter (selbst erstellt, CC0)"}
    m["logo"] = {"file": "medien/logo.png", "title": "Logo " + c["club"], "alt": c["club"], "credit": "selbst erstellt (CC0)"}
    for i, (name, role, _, _) in enumerate(c["people"]):
        m["person-" + str(i + 1)] = {"file": "../_shared/person-" + str(i + 1) + ".jpg", "title": "Beispielbild " + name,
                                     "alt": "Beispielbild für " + name + " (keine echte Person)", "credit": "selbst erstellt (CC0)"}
    for key, title in DOCUMENTS.items():
        m["doc-" + key] = {"file": "../_shared/dokumente/" + key + ".pdf", "title": title, "alt": "", "credit": "selbst erstellt (CC0)"}
    for i, (name, _, _, _) in enumerate(c["partners"]):
        m["partner-" + str(i + 1)] = {"file": "../_shared/partner-" + str(i + 1) + ".png", "title": "Logo " + name,
                                      "alt": "Logo " + name + " (Beispiel)", "credit": "selbst erstellt (CC0)"}
    return m


def config(set_id, c):
    return {
        "manifest": {
            "title": c["design_title"],
            "club": c["club"],
            "description": c["description"],
            "design": set_id,
            "logo": "logo",
            "media": media(set_id, c),
            "forms": [{"key": "kontakt", "kind": "contact", "title": "Kontakt"}, {"key": "mitglied", "kind": "membership", "title": "Mitgliedschaft"}],
            "entries": entries(c),
            "posts": c["posts"],
            "settings": {
                "organization": {
                    "name": c["club"], "description": c["claim"], "street": c["street"], "postal_code": c["postal_code"],
                    "city": c["city"], "email": c["email"], "phone": c["phone"], "account_holder": c["club"],
                    "bank_name": "Beispielbank", "iban": "DE02120300000000202051", "bic": "BYLADEM1001",
                    "opening_hours": c["hours"],
                },
                "layout": {"header_button_label": "Spenden", "header_button_url": "{{page:spenden}}"},
                "donations": {"default_purpose": "Spende " + c["club"]},
                # Barrierefreiheits-Werkzeugleiste: Demos zeigen sie eingeschaltet (Teil-Freigabe 15, Freigabe 16).
                "toolbar": {"enabled": True, "variant": "leiste"},
            },
        },
        "images": {k: k for k in ("banner", "fest", "garten", "gemeinschaft", "hochformat", "video-poster")},
        # Galerien reihum mit allen Fotos des Sets (build-sets.php), damit sich nichts wiederholt.
        "gallery": ["gemeinschaft", "garten", "fest", "hochformat", "p1", "p2", "p3", "e1", "e2"],
        "replace": c.get("replace_all", {}),
        "links": links(c),
        "documents": {title: "doc-" + key for key, title in DOCUMENTS.items()},
        "pages": pages(c),
    }


from clubs import CLUBS  # noqa: E402  (Texte der vier Vereine, tools/demo/clubs.py)

os.makedirs(OUT, exist_ok=True)
for set_id, club in CLUBS.items():
    path = os.path.join(OUT, set_id + ".json")
    with open(path, "w", encoding="utf-8") as fh:
        json.dump(config(set_id, club), fh, ensure_ascii=False, indent="\t")
        fh.write("\n")
    print("✓", os.path.relpath(path, ROOT))
