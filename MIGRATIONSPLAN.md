# Migrationsplan – Theater ImPuls

Stand: 2. Dezember 2026

## Ziel

Unser Auftrag ist die Bereitstellung der technischen WordPress-Plattform für den Relaunch von theaterimpuls.de auf der neuen IONOS Managed WordPress-Instanz im Tarif **Grow** unter `stage.theaterimpuls.de`. Dazu gehören WordPress, benötigte Plugins, das festgelegte Theme **Twenty Twenty-Five**, WordPress-Templates für Startseite und Standardseite, gemeinsamer Header und Footer sowie die Medienbibliothek. Die Medienbibliothek sowie die Seiten **Impressum** und **Datenschutz** werden aus `TheaterImPuls2020` technisch übernommen (vom Nutzer am 01.12.2026 festgelegt). Weitere einzelne Seiten nur nach entsprechender Festlegung.

**Nicht zum Auftrag gehören redaktionelle Arbeiten und die individuelle Gestaltung oder Befüllung einzelner Seiten.** Auswahl, Kürzung und Erstellung von Texten, redaktionelle Bildauswahl, Pflege und inhaltliche Abnahme liegen beim zuständigen Inhaltsteam. Das Startseiten-Template ist Teil der technischen Leistung; die Gestaltung und redaktionelle Ausarbeitung der konkreten Startseite ist es nicht. Eine vollständige Website-Migration ist nicht beauftragt.

### Technischer Leistungsumfang und Übergabe

| Bestandteil | Unsere Leistung | Abgrenzung / noch benötigte Vorgabe |
| --- | --- | --- |
| WordPress und Plugins | Technische Einrichtung, Konfiguration und Funktionsprüfung | Zielliste festgelegt: Simple History, Uptrends, UpdraftPlus, CCM19 und Wordfence; konkrete Einrichtung prüfen |
| Theme | Twenty Twenty-Five als gemeinsame technische Grundlage | Globale Vorgaben nach bereitgestellter CI; keine individuellen Seitenlayouts |
| Templates | Wiederverwendbare Templates für Startseite und Standardseite | Anforderungen an Inhaltsbereich und globale Elemente konkretisieren; keine redaktionelle Befüllung |
| Header und Footer | Gemeinsame Template-Teile einschließlich technischer Navigation und Links | Logo, CI, Menüstruktur, Kontaktdaten und Linkziele werden vorgegeben |
| Medienbibliothek | Medienbibliothek aus Produktion auf Stage übernommen: 363 Medien, 2.422 Dateien und 675 persistente Metadatenwerte | Am 01.12.2026 technisch verifiziert; keine redaktionelle Bearbeitung. Details im Migrationsprotokoll unten |
| Einzelne Seiten | Impressum und Datenschutz technisch übernehmen, einschließlich erforderlicher Abhängigkeiten | Beschlossen; kein Umschreiben oder individuelles Neugestalten. Weitere Seiten noch nicht festgelegt |
| Technische Übergabe | Funktion von Plattform, Templates und Medienbibliothek prüfen und dokumentieren | Inhaltsteam gestaltet und pflegt die Seiten; redaktionelle Abnahme liegt außerhalb unseres Auftrags |

Die DOCX-Auswertung bleibt als Kontext und Schnittstelle zum Inhaltsteam erhalten. Redaktionelle Unklarheiten verhindern nicht pauschal die Bereitstellung der technischen Plattform; nur für eine konkrete technische Komponente notwendige Vorgaben müssen vor ihrer Umsetzung vorliegen.

Die technischen Bestandsdaten stehen in [WORDPRESS-PRODUKTION.md](WORDPRESS-PRODUKTION.md), die Arbeitsregeln in [AGENTS.md](AGENTS.md).

### Festgelegte Plugins für die Zielplattform

Vom Nutzer am 01.12.2026 als benötigt benannt: **Simple History, Uptrends, UpdraftPlus, CCM19 und Wordfence**. Die Liste dokumentiert den Sollumfang; sie ist kein Nachweis einer abgeschlossenen Installation oder Konfiguration. Bestandsangaben beziehen sich auf die lesende Stage-Prüfung vom 01.12.2026.

| Plugin / Integration | Bestätigter Stage-Bestand | Nächster technischer Schritt |
| --- | --- | --- |
| Simple History | In der bisherigen Bestandsaufnahme nicht vorhanden | Passendes Plugin und Konfiguration prüfen, anschließend einrichten |
| Uptrends | In der bisherigen Bestandsaufnahme nicht vorhanden | Nutzer übernimmt die Prüfung von Plugin-/Integrationsvariante und Kontokonfiguration; Ergebnis ausstehend. Keine parallele Auswahl durch Codex |
| UpdraftPlus | Version 1.26.16 aktiv | Sicherungsumfang, Ziel, Zeitplan und Wiederherstellung prüfen und vervollständigen |
| CCM19 | In der bisherigen Bestandsaufnahme nicht vorhanden | Nutzer übernimmt die Prüfung der konkreten Einbindung und Kontokonfiguration; Ergebnis ausstehend. Weitere technische Einrichtung darauf abstimmen |
| Wordfence | Version 9.1.1 aktiv | Zielkonfiguration und WAF-Einbindung prüfen |

Die Prüfung konkreter Plugin-/Integrationsvarianten und Konfiguration übernimmt der Nutzer, insbesondere für Uptrends und CCM19. Codex wartet hierzu auf seine Rückmeldung; unabhängige Plattformaufgaben können weitergehen. Erforderliche Lizenzen, Konten und Integrationsparameter werden vor der jeweiligen Einrichtung geklärt. Geheimnisse gehören nicht in die Dokumentation. Über vorhandene IONOS-/Hosting-Plugins ist damit keine Entfernungsentscheidung getroffen. Brevo und Twingle bleiben gesonderte offene Integrationsfragen.

## Ausgangslage

| Bereich | Bestätigter Stand |
| --- | --- |
| Öffentliche Website | https://theaterimpuls.de/ |
| Quellinstallation | `clickandbuilds/TheaterImPuls2020` |
| Quelldatenbank | `dbs519972` |
| SSH-Zugriff Quelle | Schlüsselbasierter Zugriff über `ionos_theaterimpuls_prod` erfolgreich getestet |
| WordPress | 7.1.5 laut Bestandsaufnahme |
| Gestaltung / Inhaltsaufbau | Impreza 9.5.1, UpSolution Core, WPBakery und ACF vorhanden |
| Externe Integrationen | Brevo und WP Twingle als aktive Plugins vorhanden; genaue Nutzung ungeprüft |
| Backup Produktion | IONOS sichert die Produktion; Wiederherstellung über IONOS-Tools möglich und getestet, vom Nutzer am 01.12.2026 bestätigt |
| Ziel | Neue IONOS Managed WordPress-Instanz unter `stage.theaterimpuls.de`; HTTPS geprüft; Erreichbarkeit von außen vom Nutzer bestätigt (frühere Prüfung zeigte Wartungsseite); WordPress in `/home/www/public` |
| Hosting-Tarif Stage | IONOS Managed WordPress **Grow**, vom Nutzer am 01.12.2026 bestätigt; öffentliche Tarifleistungen in WORDPRESS-PRODUKTION.md dokumentiert; weiterer Tarif-/Vertragsabgleich laut Nutzer nicht erforderlich |
| Ziel-Theme | Twenty Twenty-Five 1.5, Aktivierung per Datenbank bestätigt |
| SSH-Zugriff Stage | `ionos_theaterimpuls_stage` → `access-5022030119.webspace-host.com:22`, Benutzer `su469140`; Public-Key-Anmeldung am 01.12.2026 erfolgreich getestet |
| Stage-Verbindungstest | Hostname `www`, Startverzeichnis `/home/www`; WordPress-Verzeichnis `/home/www/public` |
| Planungsunterlage | `Struktur Neue Hompage 2026.11.19.docx`, Stand 19.11.2026; am 01.12.2026 inhaltlich und strukturell ausgewertet |

Die ältere Installation `clickandbuilds/TheaterImPuls` gehört nicht zur vorgesehenen Migrationsquelle. Ihre weitere Verwendung ist ungeklärt.

## Bisherige Entscheidungen

| Entscheidung | Status |
| --- | --- |
| Technische Plattform, gemeinsame Templates, Header/Footer und Medienbibliothek; optional einzelne Seiten | Vom Nutzer am 01.12.2026 präzisiert |
| Medienbibliothek, Impressum und Datenschutz aus der Quelle übernehmen | Vom Nutzer am 01.12.2026 festgelegt; Mediathek übernommen; Datenschutz als Stage-Entwurf übernommen; Impressum noch ausstehend |
| Redaktion und individuelle Seitengestaltung außerhalb unseres Auftrags | Vom Nutzer am 01.12.2026 ausdrücklich abgegrenzt |
| Teilmigration statt automatisch vollständiger Übernahme | Nur im konkret vereinbarten technischen Umfang |
| Quelle ist `TheaterImPuls2020` | Vom Nutzer vorgegeben; mit öffentlicher Website abgeglichen |
| Ziel ist eine neue IONOS Managed WordPress-Instanz im Tarif Grow | Vom Nutzer vorgegeben; Tarif am 01.12.2026 bestätigt |
| Zieladresse ist `stage.theaterimpuls.de` | Vom Nutzer am 01.12.2026 mitgeteilt |
| Ziel-Theme ist Twenty Twenty-Five | Vom Nutzer am 01.12.2026 festgelegt |
| Dokumentationssprache Deutsch | Vom Nutzer vorgegeben |
| Bestehende Produktion zunächst nur lesend behandeln | Arbeitsregel; konkrete Änderungen separat freigeben |

## Offene technische Entscheidungen und Zulieferungen

| Bereich | Zu klären | Zuständigkeit / Grenze |
| --- | --- | --- |
| Templates | Technische Struktur von Startseiten- und Standardseiten-Template, gemeinsame globale Stile | Technisches Team; konkrete Seitengestaltung ausgeschlossen |
| Header / Footer | CI-Werte, Logo, Menüstruktur, Social-Links, Kontakt-/Bankdaten und Newsletter-Ziel | Inhaltsteam liefert freigegebene Vorgaben; technische Umsetzung durch uns |
| Medienbibliothek | Technisch übernommen und verifiziert; spätere neue Quellmedien gegebenenfalls gesondert nachführen | Abgeschlossener Stand vom 01.12.2026, siehe Migrationsprotokoll |
| Einzelne Seiten | Datenschutz: Quellseite 3; Impressum: Angaben im globalen Footerblock 6, keine eigenständige Quellseite. Technischer Befund dokumentiert | Übernahme noch ausstehend; Zielseiten-/URL-Zuordnung berücksichtigen |
| Plugins / strukturierte Felder | Erforderliche Funktionen und gegebenenfalls ACF-/Builder-Abhängigkeiten ausgewählter Seiten | Technisches Team; keine pauschale Plugin-Migration |
| Brevo / Twingle | Nur Verlinkung oder technische Integration erforderlich? | Funktionsumfang offen; technische Umsetzung nur soweit vereinbart |
| Benutzer | Benötigte Zugänge und Rollen für das Inhaltsteam | Technisches Team nach Vorgabe |
| URLs / Weiterleitungen | Welche bestehenden URLs beibehalten werden sollen, ist in Klärung | Nutzer klärt die Auswahl; Rückmeldung steht aus. Danach technische URL-Zuordnung und erforderliche Weiterleitungen planen |
| Rechtliche Inhalte | Bestehendes Impressum und bestehende Datenschutzseite technisch übernehmen; Verlinkung und nötige Einwilligungsfunktionen klären | Redaktionelle/rechtliche Aktualisierung und Freigabe durch Inhaltsteam; nicht Teil der technischen Übernahme |

## Auswertung der Planungsunterlage vom 19. November 2026

Quelle: `Struktur Neue Hompage 2026.11.19.docx`, ausgewertet am 01.12.2026. Vollständiger Dokumenttext, Navigationstabelle, Kopfzeile und vorhandene Fuß-/Endnotenbestandteile wurden aus dem DOCX gelesen. Keine eingebetteten Abbildungen und keine Kommentar-Datei gefunden. Ein Änderungsmarker enthält keinen zusätzlichen Text. Die Auswertung betrifft Inhalt und Struktur; eine visuelle Seitenprüfung wurde nicht durchgeführt. Die Originaldatei bleibt unverändert.

Die Unterlage beschreibt eine redaktionelle Teilmigration mit deutlich gekürzten Bestandsinhalten, neuen Texten und neuer Navigation. Sie enthält weder einen vollständigen Seitenbestand mit bisherigen URLs noch fertige Texte oder eine technische Plugin-Entscheidung. Die folgenden Vorgaben stammen aus der Unterlage und beschreiben auch Aufgaben des Inhaltsteams. Sie erweitern unseren technischen Auftrag nicht und sind keine bereits ausgeführte Migration oder Löschfreigabe für die Produktion.

### Vorgesehene Navigation

Die Startseite erscheint beim Aufruf der Website und ist über das TIP-Logo erreichbar; sie erhält ausdrücklich keinen eigenen Menüpunkt. Damit ergeben sich fünf Hauptmenüpunkte. Die Bezeichnung „Unterreiter“ in der Tabelle legt noch nicht für jeden Inhalt fest, ob er eine eigene URL oder einen Abschnitt erhält.

| Bereich | Geplante Inhalte in Tabellenreihenfolge | Zielgruppen laut Unterlage |
| --- | --- | --- |
| Startseite, ohne Menüpunkt | Teaser, Kurzbeschreibung, Aktuelles; im Fließtext zusätzlich Logoleiste aktueller Förderer | Alle |
| Projekte | Theaterprojekte, Theaterkurse, Ferienwochen, Forumtheater, Quartiersarbeit, Archiv / Geschichte, Videos | Eltern, Lehrkräfte, Netzwerk, Förderer |
| Über uns | Leitbild, Team, Arbeitsweisen, Transparenz, Andere über uns | Förderer, Netzwerk, Spender |
| Partner | Wirkung, Förderer, Kooperationspartner, Schulen, Familiengrundschulzentren, Jugendeinrichtungen | Netzwerk, Förderer |
| Spenden | Stiftungen, Unternehmen, Geldauflagen, Spenden statt Geschenke, Ansprechpartner | Die im Bereich genannten Gruppen |
| Mitmachen, neue Kategorie | Praxissemester, Ehrenamt; Fließtext verwendet „Praktikum“ | Studierende, ehrenamtlich Wirkende |

### Übergreifende Anforderungen

- Kopfzeile mit Logo, Facebook-/Instagram-Icons und Navigation bleibt beim Scrollen sichtbar.
- Fußzeile ähnlich dem Bestand mit Kontaktdaten, Bankdaten und Newsletter-Verlinkung. Aktuelle Angaben und Linkziele müssen aus dem Bestand geprüft werden.
- Aktuelle, aussagekräftige Fotos auswählen und TIP-Farben gemäß Corporate Identity einsetzen. Die DOCX liefert keine verbindlichen Farbwerte oder fertige Bildauswahl.
- Ziel-Theme Twenty Twenty-Five ist eine spätere Nutzerentscheidung; die DOCX selbst legt kein Theme fest.

### Redaktionelle Anforderungen der DOCX außerhalb unseres Auftrags

| Bereich | Überarbeiten oder übernehmen | Neu erstellen oder klären | Laut Planung im Ziel weglassen |
| --- | --- | --- | --- |
| Startseite | Teaser, Kurzbeschreibung und aktuelle Meldungen; Fördererlogos | Pflege aktueller Projekte als Aufgabe von BV/Projektverantwortlichen etablieren; Zuständigkeit konkretisieren | Jahresbericht-Verlinkung innerhalb von Aktuelles |
| Projekte | Theaterprojekte und Ferienwochen kürzen/aktualisieren; Titel als Übersicht mit aufklappbaren Details | Neue Texte für Forumtheater, Theaterkurse, Quartiersarbeit; PDFs/Flyer optional; Videoauswahl und YouTube-Verlinkung klären | Keine pauschale Löschung des Projektbestands vorgesehen |
| Archiv / Geschichte | Bestehende Projektinformationen auswählen und verdichten | Timeline, neueste Einträge oben; Datum, Titel, Förderer und aufklappbarer Text mit höchstens drei inhaltlichen Sätzen | Umfang und Zeitraum der Archivübernahme noch offen |
| Leitbild | Deutlich kürzen | Endfassung redaktionell abstimmen | Überlange Bestandsfassung nicht unverändert übernehmen |
| Team | Teamzusammensetzung aktualisieren | Neue Foto- oder illustrierte Porträts; Einverständnis und Teilnahme der in der Quelle genannten Personen einzeln klären | Einleitungssätze und die in der Quelle ausdrücklich zum Entfernen genannten Profile; ablehnende Wünsche berücksichtigen |
| Arbeitsweisen | Kernaussagen in einem kurzen Text, gegebenenfalls Stichpunkte/Zwischenüberschriften | Endfassung schreiben | Bisherige Unterpunkte wie Kurzzeitpädagogik und Arbeit im Team als eigenständige Gliederung |
| Transparenz | Aktuelle Dokumente als PDF-Liste | Aufbewahrungs-/Auswahlgrenze für Jahresberichte und weitere Dokumente festlegen | Veraltete Jahresberichte und Dokumente laut Planung; keine konkrete Jahresgrenze genannt |
| Andere über uns | Fachbeiträge und neueste Erfahrungsberichte aus der Praxis auswählen | Aktualität und Nutzungsrechte prüfen | Pressebereich laut Planung wegen veralteter Inhalte und ungeklärter Rechte |
| Partner / Wirkung | Wirkungstext deutlich kürzen; Informationen zu Evaluationsmethoden erhalten und integrieren | Geeignete O-Töne auswählen, mögliche Laufleiste prüfen; Einwilligungen berücksichtigen | Evaluationsmethoden als eigener Navigationspunkt |
| Partnerlisten | Förderer, Kooperationspartner, Schulen und Jugendeinrichtungen prüfen und jeweils alphabetisch ordnen | Familiengrundschulzentren ergänzen; Verlinkungen anfragen | Keine Rangfolge nach Gewichtung |
| Spenden | Stiftungen, Unternehmen, Geldauflagen/Bußgelder und Spenden statt Geschenke kürzen; Fotoauswahl prüfen | Rubriken nach Relevanz ordnen; Unternehmensoptionen als Stichpunkte; „Ansprechpartner“ statt „Ihr Kontakt“ | Einzeln anklickbare Kategorien für die Unternehmensoptionen |
| Mitmachen | Neuer Bereich | Dauerhafte Praktikumsausschreibung mit Aufforderung zu Initiativbewerbungen; konkrete Ehrenamtsaufgaben; jeweils Ansprechperson | Keine Ausschlussliste genannt |

Die personenbezogenen Einzelnotizen zum Team verbleiben in der Originalunterlage. Vor Veröffentlichung ist eine aktuelle redaktionelle Freigabe der vorgesehenen Profile und Porträts erforderlich. Die in der DOCX genannten Rechtefragen werden als Prüfbedarf übernommen, nicht als abschließend geprüfte rechtliche Bewertung.

### Hinweise für eine gegebenenfalls vereinbarte technische Teilmigration

1. Nur für konkret zur Übernahme benannte Seiten und Medien eine technische Bestandsprüfung und URL-Zuordnung erstellen. Eine vollständige redaktionelle Bestandsinventur gehört nicht zu unserem Auftrag.
2. Texte und Medien gezielt übernehmen; WPBakery-/Impreza-Struktur nicht ungeprüft in das Ziel-Theme übertragen. Insbesondere aufklappbare Inhalte, Archivdaten und bisherige ACF-Felder vor der Konvertierung prüfen.
3. Newsletter-Verlinkung ist ausdrücklich vorgesehen. Ob Brevo-Formulare oder weitere Newsletter-Funktionen benötigt werden, bleibt offen. Der Spendenbereich allein legt noch keine Twingle-Einbindung oder ein Zahlungsformular fest.
4. Jahresberichte nicht pauschal entfernen: Die Planung entfernt den Link aus Aktuelles, sieht aber aktuelle Dokumente unter Transparenz weiterhin vor. „Presse weglassen“ betrifft nicht automatisch Fachbeiträge oder Praxisberichte.
5. Ausgelassene Inhalte zunächst nur für das Ziel kennzeichnen. Keine Quellinhalte löschen; alte URLs und erforderliche Weiterleitungen gesondert bewerten.

### Umsetzungsvorschlag für Twenty Twenty-Five

Technischer Rahmen: gemeinsame Header-/Footer-Template-Teile und wiederverwendbare Templates für Startseite und Standardseite. Eine technisch funktionsfähige Medienbibliothek und die vereinbarten Plugins ergänzen die Plattform. Globale Darstellung und mobile Nutzbarkeit dieser gemeinsamen Elemente sind durch uns zu prüfen.

Die fünf Bereichsseiten, Projekt-/Archivdarstellungen, O-Ton-Laufleisten und individuelle Inhaltsabschnitte aus der DOCX sind keine automatisch beauftragten Umsetzungen. Das Inhaltsteam gestaltet die konkreten Seiten. Zusätzliche technische Komponenten werden nur aufgenommen, wenn ihr Bedarf und Umfang vereinbart sind.

### Offene Fragen der DOCX an das Inhaltsteam

| Frage | Warum sie noch offen ist |
| --- | --- |
| Welche Unterreiter werden eigene Seiten, welche Abschnitte? | Die Tabelle nennt Unterreiter; der Text fordert stellenweise aufklappbare Inhalte statt zusätzlicher Kategorien |
| „Praxissemester“, „Praktikum“ oder beides? | Unterschiedliche Bezeichnungen in Tabelle und Fließtext |
| „Geldauflagen“ oder „Bußgelder“? | Unterschiedliche Bezeichnungen; endgültige Menü-/Seitenbezeichnung festlegen |
| Welche Reihenfolge im Spendenbereich? | Reihenfolge nach Relevanz gefordert, aber nicht konkret abschließend benannt |
| Welche Projekte, Archivjahre und Berichte bleiben? | Keine vollständige Auswahl oder zeitliche Grenze in der DOCX |
| Wer liefert und genehmigt Texte, Porträts, O-Töne und Bilder? | Aufgaben und einzelne Rückfragen sind genannt, verbindliche Zuständigkeiten/Termine fehlen |
| Welche Bilddateien und gegebenenfalls abweichenden CI-Vorgaben sind verbindlich? | Produktionsfarben am 01.12.2026 technisch ermittelt und in WORDPRESS-PRODUKTION.md dokumentiert; eine gesonderte CI-Spezifikation und globale Bild-/Logo-Assets bleiben zu klären |
| Newsletter-Link oder Formular; Twingle ja/nein? | Technische Integrationen nicht festgelegt |
| Wo stehen Kontakt und rechtliche Seiten? | Kontaktdaten im Footer vorgesehen; eigene Kontaktseite, Impressum und Datenschutz nicht in der Navigationstabelle spezifiziert |
| Wie werden Aktuelles und Archiv dauerhaft gepflegt? | Zuständigkeit für aktuelle Projekte angeregt; technisches Inhaltsmodell und Archivpflege offen |

## Vorgehen und Fortschritt

### 1. Bestand und Anforderungen

- [x] SSH-Zugriff auf die Quelle prüfen.
- [x] Technische Bestandsaufnahme erstellen.
- [x] Projektregeln und Migrationsplan anlegen.
- [x] Vorhandene DOCX-Planungsunterlage inhaltlich und strukturell auswerten; Navigation und redaktionelle Anforderungen dokumentieren.
- [x] Technischen Auftrag gegenüber Redaktion und individueller Seitengestaltung abgrenzen.
- [ ] Anforderungen an gemeinsame Templates, Header/Footer, Plugins und Medienbibliothek konkretisieren.
- [x] Übernahmeumfang festlegen: Medienbibliothek sowie Impressum und Datenschutz.
- [x] Technischen Medienbestand prüfen.
- [x] Quellstruktur und Abhängigkeiten für Impressum/Datenschutz prüfen: Datenschutz ist normales HTML auf Seite 3; Impressumsangaben stehen im WPBakery-Footerblock 6 (Details unten).
- [x] Ziel-Theme festlegen: Twenty Twenty-Five.
- [x] Produktionsfarben aus Theme-Optionen und öffentlichem CSS ermitteln und mit Verwendungsrollen dokumentieren.
- [x] Benötigte Plugins festlegen: Simple History, Uptrends, UpdraftPlus, CCM19 und Wordfence.
- [ ] Konkrete Plugin-/Integrationsvarianten und Konfiguration prüfen, insbesondere Uptrends und CCM19. **Zuständig: Nutzer; Aufgabe übernommen, Rückmeldung ausstehend.** Codex führt diese Prüfung nicht parallel aus.
- [ ] Technische Abhängigkeiten der zur Übernahme vorgesehenen Seiten prüfen.

### 2. Zielinstanz und Sicherung

- [x] Stage-SSH-Host dokumentieren und Public-Key-Zugriff ohne Passwortabfrage testen.
- [x] Zieladresse dokumentieren: `stage.theaterimpuls.de` (Nutzerangabe).
- [x] WordPress-Installationspfad, HTTPS-Erreichbarkeit und Theme-Aktivierung technisch prüfen.
- [x] Administrativer Stage-Zugang beim Nutzer vorhanden (am 01.12.2026 bestätigt; kein eigener Login-Test durch Codex).
- [x] Stage-Bestandsaufnahme zu Datenbank, CLI, Plugins, Einstellungen und lokalem Backup-Stand dokumentieren.
- [x] Öffentliche IONOS-Grow-Tarifleistungen und dokumentierten Hosting-Wiederherstellungsweg recherchieren.
- Tarif-/Vertragsabgleich entfällt auf Nutzeranweisung; dokumentierte Grow-Leistungen dienen als Planungsgrundlage.
- [x] Stage-Hosting-Backups prüfen: vom Nutzer am 01.12.2026 geprüft und als in Ordnung bestätigt.
- Konkrete Import-/PHP-Grenzen oder Plugin-Einschränkungen nur bei Bedarf für die jeweilige technische Umsetzung prüfen.
- [x] Stage bis zur Umschaltung von der Suchmaschinenindexierung ausnehmen (vom Nutzer am 01.12.2026 bestätigt).
- [ ] Separaten Zugriffsschutz bei Bedarf abstimmen; deaktivierte Indexierung ist keine Zugangssperre.
- [x] Sicherung der Produktion und Wiederherstellungsweg sicherstellen: IONOS-Sicherung und getestete Wiederherstellung über IONOS-Tools vom Nutzer bestätigt.
- [ ] Passendes Migrationsverfahren anhand des vereinbarten Umfangs auswählen.

### 3. Aufbau und Teilmigration

- [ ] Zielkonfiguration und benötigte Komponenten einrichten.
- [ ] WordPress-Templates für Startseite und Standardseite bereitstellen.
- [ ] Gemeinsamen Header und Footer einschließlich Navigation nach gelieferten Vorgaben umsetzen.
- [x] Medienbibliothek einschließlich Dateien und zugehöriger WordPress-Medieneinträge/Metadaten technisch übernehmen und verifizieren (01.12.2026).
- [ ] Seite Impressum technisch übernehmen, ohne redaktionelle Überarbeitung oder individuelles Neugestalten.
- [x] Seite Datenschutz technisch übernehmen, ohne redaktionelle Überarbeitung oder individuelles Neugestalten (01.12.2026, Stage-ID 3, Entwurf).
- [ ] Benötigte Integrationen mit kontrollierten Tests einrichten.
- [ ] Interne Links, Medienpfade und gegebenenfalls serialisierte Daten mit geeigneten Werkzeugen prüfen.
- [ ] Rückmeldung des Nutzers zu den beizubehaltenden URLs aufnehmen (in Klärung).
- [ ] Anschließend Zuordnung alter zu neuer URLs und erforderliche Weiterleitungen vorbereiten; bis dahin keine endgültigen Ziel-URLs oder Weiterleitungsregeln festlegen.

### 4. Prüfung und Abnahme

- [ ] **Rechtliche Prüfung von Impressum und Datenschutz veranlassen und Freigabe vor Veröffentlichung dokumentieren.** Zuständigkeit noch festzulegen; außerhalb des technischen Auftrags.

- [ ] Technische Vollständigkeit gegebenenfalls übernommener Seiten/Medien mit dem vereinbarten Umfang abgleichen; keine redaktionelle Abnahme.
- [ ] Desktop- und mobile Darstellung, Navigation und grundlegende Barrierefreiheit der gemeinsamen Templates und Komponenten prüfen.
- [ ] Formulare, E-Mail-Zustellung und Spendenintegration kontrolliert testen, soweit im Umfang enthalten.
- [ ] HTTPS, Medien, interne Links, Weiterleitungen, Metadaten und Indexierungseinstellungen prüfen.
- [ ] Backup und Wiederherstellung des Ziels prüfen.
- [ ] Technische Abnahme und Übergabe an das Inhaltsteam dokumentieren.

### 5. Technische Veröffentlichung nach gesonderter Freigabe

- [ ] Vorgehen für zwischenzeitliche Inhaltsänderungen auf der Quelle festlegen.
- [ ] Konkreten Umschalt- und Rückfallplan mit Verantwortlichkeiten vorbereiten; bestehende E-Mail-DNS-Einträge berücksichtigen.
- [ ] Ausdrückliche Freigabe für Domain-/DNS-Umschaltung einholen, sofern nicht bereits für diesen Schritt erteilt.
- [ ] Umschaltung durchführen und öffentliche Erreichbarkeit sowie zentrale Funktionen prüfen.
- [ ] Suchmaschinenfreigabe und Weiterleitungen kontrollieren.
- [ ] Betriebsdokumentation aktualisieren und Aufbewahrung der bisherigen Umgebung festlegen.

## Abhängigkeitsprüfung Impressum und Datenschutz

Lesend geprüft am **01.12.2026** in `TheaterImPuls2020` / `dbs519972`, durch SELECT-Abfragen ohne WordPress-Bootstrap sowie Abgleich der öffentlichen Seite. Keine Quelle oder Stage-Inhalte verändert.

**Ergebnis:** Für die Übernahme der Texte ist keine Installation von Impreza, UpSolution Core oder WPBakery auf Stage erforderlich. Die vermutete Builder-Abhängigkeit betrifft den globalen Footer und Header, nicht den eigentlichen Datenschutztext. Allerdings existieren in der Quelle nicht zwei eigenständige Seiten.

| Gegenstand | Bestätigter Quellbefund | Konsequenz für die technische Übernahme |
| --- | --- | --- |
| Datenschutz | Seite ID **3**, Titel „Impressum / DSGVO“, Slug `impressumdsgvo`, veröffentlicht; öffentlich unter `https://theaterimpuls.de/impressumdsgvo/` mit HTTP 200 erreichbar | Text als WordPress-Standardinhalt übernehmen; endgültige Ziel-URL weiterhin nach Nutzerklärung |
| Inhalt der Seite 3 | Datenschutzerklärung mit rund 37.835 Zeichen; 34 H4-Überschriften, fünf Listen mit 38 Listeneinträgen, zwei HTML-Links; sonst klassischer Text mit Absatzumbrüchen | Keine Shortcode-Konvertierung nötig. Absatzumbrüche beim Überführen korrekt erhalten; kein bloßes Zusammenziehen des Rohtexts |
| WPBakery auf Seite 3 | `_wpb_vc_js_status = false`; keine `vc_*`-, `us_*`- oder sonstigen Shortcodes im Seiteninhalt | WPBakery nicht für diesen Text erforderlich |
| Medien / dynamische Einbindungen | Keine Bilder, Formulare, Skripte oder Iframes im Seiteninhalt; im öffentlichen Hauptinhalt ebenfalls keine entsprechenden Tags gefunden | Kein seitenspezifischer Medien-, Formular-, Brevo- oder Twingle-Import erforderlich; globale Website-Integrationen sind davon getrennt |
| ACF / Gestaltung | Keine ACF-Feldreferenzen oder ACF-Feldmetadaten festgestellt; keine CSS-Klassen im Text, nur fünfmal `list-style: none;` an Listen | Keine nachgewiesene ACF-Abhängigkeit; Listenformatierung bei Standard-Übernahme berücksichtigen |
| Impressum | Keine eigene Impressumsseite unter den 16 vorhandenen `page`-Datensätzen (einschließlich Entwürfen) gefunden. Vereins-/Register-/Vertretungsangaben stehen unter „IMPRESSUM“ im globalen Footer | Für eine separate Zielseite den vorhandenen Impressumstext aus dem Footer extrahieren, statt irrtümlich Seite 3 zweimal zu importieren |
| Footer | ID **6**, „Standard Fußzeile“, Typ `us_page_block`; WPBakery aktiv; `vc_row`, `vc_column`, `vc_column_text`, `us_separator`, `us_socials` sowie Impreza-Farbschema und codiertes CSS | Nur benötigte Text-/Linkinhalte übernehmen. Footer-Shortcodes und altes Spaltenlayout nicht in Twenty Twenty-Five kopieren |
| Globaler Header | ID **7**, Typ `us_header`, Impreza-spezifische JSON-Konfiguration; Logo verweist auf Medien-ID 2827 | Kein Bestandteil des Textimports. Neuer gemeinsamer Header wird separat mit WordPress-Template-Teilen erstellt |

Die öffentlichen 34 H4-Überschriften stimmen in Reihenfolge und Text mit dem Quellinhalt überein. Der Footer verlinkt auf `/impressumdsgvo` mit der Beschriftung „Datenschutzerklärung“. Die WordPress-Option `wp_page_for_privacy_policy` verweist in der Quelle auf ID 3. Es wurde keine rechtliche Bewertung des Textes vorgenommen; Erwähnungen von Diensten im Rechtstext belegen keine technisch aktive Integration.

### Metadaten und Konflikte auf Stage

Seite 3 verwendet `_wp_page_template = default` und globale Impreza-Zuordnungen (`us_header_id`, `us_footer_id`, `us_titlebar_id`, `us_sidebar_id`, `us_content_id` jeweils `__defaults__`). Diese Layout-Metadaten gehören zum alten Theme und sollen nicht blind übernommen werden. Gleiches gilt für Builder-Status, Migrations-/CSS-Caches, Bearbeitungssperren und den alten Yoast-Inhaltsscore; diese Daten sind für die Textwiedergabe nicht erforderlich.

**ID-Konflikt:** Auf Stage existiert bereits ID **3**, „Privacy Policy“, Slug `privacy-policy`, als Entwurf; auch dort zeigt `wp_page_for_privacy_policy` auf ID 3. Außerdem besteht ID 2 „Sample Page“. Anders als beim Medienimport darf die Quell-ID 3 deshalb nicht ungeprüft erzwungen oder als bereits migrierte Seite behandelt werden. Bei der Übernahme den vorhandenen Datenschutzentwurf kontrolliert zuordnen oder eine neue Ziel-ID verwenden und anschließend die Datenschutzseiten-Einstellung korrekt setzen. Bestehende Zielinhalte vorher erneut prüfen und sichern.

### Empfohlenes technisches Vorgehen

1. Datenschutz unverändert im Wortlaut als klassischen WordPress-Inhalt beziehungsweise Classic-Block übernehmen. Das ist zunächst die verlustärmste Standardlösung für das vorhandene HTML mit impliziten Absätzen. Eine anschließende Umwandlung in native Absatz-, Überschrift- und Listenblöcke ist möglich, muss aber vollständig gegen den Quelltext geprüft werden und ist kein redaktioneller Auftrag.
2. Für die gewünschte separate Impressumsseite die vorhandenen Vereins-/Register-/Vertretungsangaben aus Footerblock 6 technisch herauslösen. Der Footer enthält außerdem Kontakt-/Adressdaten, Bankdaten, Social-Links und einen Medienrechte-Hinweis. Deren Zuordnung zu einer vollständigen Ziel-Impressumsseite vom Inhaltsteam vorgeben lassen; keine rechtliche Ergänzung oder Neufassung durch das technische Team.
3. Beide Inhalte im gemeinsamen Standardseiten-Template von Twenty Twenty-Five ausgeben. Header/Footer neu als bereits beauftragte globale Template-Teile umsetzen; keine individuelle Rekonstruktion des Impreza-Seitenlayouts und kein MU-Plugin notwendig.
4. Wortlaut, Absatz-/Listenstruktur, alle Links und gegebenenfalls die Datenschutzseiten-Einstellung nach dem Import prüfen. Bei den Footer-Kontaktdaten sind Mail-/Telefon-Links im Quellcode mit `href="&lt;span"` fehlerhaft; diese nicht ungeprüft übernehmen, sondern bei der technischen Linkeinrichtung passende `mailto:`-/`tel:`-Ziele verwenden.
5. Endgültige Slugs, Footer-Verlinkung und gegebenenfalls Weiterleitung von `/impressumdsgvo/` erst nach der laufenden URL-Klärung festlegen. Im Prüfauftrag wurden noch keine Zielseiten angelegt, ersetzt oder veröffentlicht.

Die verbleibende Schwierigkeit ist damit vor allem die saubere Zuordnung von Footer-Inhalten und Zielseiten sowie der vorhandene Stage-Datenschutzentwurf. Ein aufwendiger WPBakery-Umbau des Datenschutztextes ist nach diesem Befund nicht erforderlich.

## Migrationsprotokoll Partner vom 2. Dezember 2026

**Status: technisch auf Stage übernommen.** Auf ausdrücklichen Nutzerauftrag wurde ausschließlich die öffentliche Quellseite `/partner/` aus `TheaterImPuls2020` (Seite 308) lesend exportiert und als neue Stage-Seite 3223 unter `https://stage.theaterimpuls.de/partner/` veröffentlicht. Die Quellinstallation blieb unverändert. Die vorläufige Beibehaltung dieses Slugs betrifft nur Stage; die allgemeine URL- und Weiterleitungsentscheidung bleibt offen.

Der Quellinhalt besteht aus WPBakery-/Impreza-Shortcodes. Für Twenty Twenty-Five wurden die vorhandenen Inhalte technisch in WordPress-Core-Blöcke übertragen: 45 Gruppen, 39 Spaltenreihen, 93 Spalten, 34 Überschriften, 34 HTML-Textblöcke und 56 Bilder. Die vier vorhandenen Abschnittsanker `foerderer`, `kooperation`, `schulen` und `jugend` blieben erhalten. Alle 56 Bildverweise verwenden die bereits migrierten Medieneinträge und Stage-Upload-URLs. Externe Linkziele wurden aus der Quelle übernommen; ihre redaktionelle Aktualität wurde nicht geprüft. Rein gestalterische Impreza-Abstandshalter und Builder-CSS wurden nicht übernommen. Es wurden weder Plugins installiert noch individuelle Seitentemplates angelegt.

Vor dem Import wurde ein frischer vollständiger Stage-Datenbankexport unter `/home/www/partner-migration-20261202/stage-before.sql.gz` außerhalb des Webroots angelegt und per `gzip -t` geprüft (Verzeichnis 700, Sicherung 600). Für einen gezielten Rückfall kann die neu angelegte Stage-Seite 3223 nach Sicherung zwischenzeitlicher Änderungen entfernt werden; ein vollständiger Datenbank-Restore würde auch andere spätere Änderungen betreffen. Die Stage-Hosting-Backups waren bereits vom Nutzer bestätigt. Eine Wiederherstellung wurde nicht ausgeführt.

Prüfung: Die gespeicherte `post_content` stimmt bytegenau mit der übertragenen Importdatei überein. WordPress erkennt die genannten Blockzahlen; die serverseitige Inhaltsausgabe enthält 56 Bilder, die Einleitung und alle vier Anker, aber keine Builder-Shortcodes. Der öffentliche HTTPS-Abruf von `/partner/` liefert derzeit weiterhin die vorgeschaltete IONOS-Seite „Construction“ (Status 200); eine visuelle Frontend- und Mobilprüfung der Partnerseite ist dadurch noch nicht möglich. Redaktionelle Überarbeitung, Partnerlisten, Bildauswahl und Linkprüfung bleiben beim Inhaltsteam entsprechend der DOCX-Auswertung.

Einmalige lokale Hilfsskripte: `tools/page-migration/convert-partner.py`, `import-partner.php` und `verify-partner.php`. Private Export- und Mappingdateien wurden nicht ins Repository übernommen.

## Migrationsprotokoll Header vom 2. Dezember 2026

Auf ausdrücklichen Nutzerauftrag wurde der **aktuell öffentlich ausgelieferte Produktions-Header** lesend geprüft und als gemeinsamer Twenty-Twenty-Five-Template-Teil auf Stage umgesetzt. Quelle war Impreza-Header ID 7: weißer Hintergrund, TIP-Logo links, Navigation rechts, fixiertes Verhalten; in diesem Produktions-Header selbst sind keine Social-Icons sichtbar. Das Logo ist der bereits migrierte Medieneintrag 2827 und verlinkt auf die Stage-Startseite.

Stage verwendet jetzt den benutzerdefinierten WordPress-Template-Teil `header` (ID 3227), die vorhandene Core-Navigation ID 4 mit fünf Hauptpunkten und insgesamt 28 Menülinks sowie WordPress-Zusatz-CSS für Farben, Dropdowns und Ebenenregel. Der Header bleibt beim Scrollen sichtbar. Die ursprüngliche große, beim Scrollen schrumpfende Impreza-Logoanimation wurde nicht nachgebildet; das Logo ist für einen dauerhaft sichtbaren Header auf 150 px Breite gesetzt, auf schmaleren Viewports höchstens 110 px. Das mobile Menü verwendet den Standard-Overlaymodus des Core-Navigationsblocks.

Die Reihenfolge und Bezeichnungen entsprechen dem aktuellen Produktionsmenü: Über uns, Projekte, Spenden/Unterstützen, Partner, Praktika/Stellen samt vorhandenen Unterpunkten. Partner und seine vier Abschnittslinks führen auf Stage. Noch nicht migrierte Ziele führen vorläufig auf die aktuelle Produktion; sie müssen bei weiteren Seitenmigrationen gezielt auf Stage umgestellt werden. Diese Bestandsnavigation ist eine Zwischenlösung und ersetzt nicht die in der DOCX vorgesehene spätere Navigation mit anderen Bezeichnungen und Bereichen.

Vor der Änderung wurde eine vollständige Stage-Datenbanksicherung unter `/home/www/header-migration-20261202/stage-before.sql.gz` außerhalb des Webroots angelegt und per `gzip -t` geprüft (Verzeichnis 700, Datei 600). WordPress löst den neuen Header als benutzerdefinierten Template-Teil auf; Logo- und Startseiten-URL zeigen auf Stage, alle 28 Menülinks werden gerendert, Sticky-Markup und Zusatz-CSS sind vorhanden. Der öffentliche Aufruf zeigt weiterhin „Construction“, sodass Desktop-/Mobil-Sichtprüfung und Menübedienung im Browser noch ausstehen. Einmalige Hilfsskripte: `tools/page-migration/import-header.php`, `fix-header-css.php` und `verify-header.php`. Die Produktion wurde nicht verändert.

## Globale Layoutbreiten und Partner-Abschnitte vom 2. Dezember 2026

Auf Nutzerauftrag am 02.12.2026 wurden die globalen Twenty-Twenty-Five-Layoutwerte auf **760 px Inhaltsbreite** und **1.200 px breite Ausrichtung** gesetzt. Die seitlichen globalen Abstände sind `clamp(20px, 3vw, 40px)`; auf schmalen Viewports beträgt der Mindestabstand 20 px. Die fünf obersten Gruppen der Partnerseite verwenden `alignwide`, damit Listen und Bildspalten die breite Ausrichtung nutzen. Die Core-Spalten sind für mobiles Stapeln nicht deaktiviert. Diese globalen Werte gelten auch für andere Seiten unter dem aktiven Theme.

Vor der Änderung wurde eine frische vollständige Stage-Datenbanksicherung unter `/home/www/layout-20261202/stage-before.sql.gz` außerhalb des Webroots angelegt und per `gzip -t` geprüft (Verzeichnis 700, Datei 600). Das einmalige Änderungs-Skript liegt unter `tools/page-migration/apply-layout.php`. Die WordPress-Prüfung bestätigte `contentSize=760px`, `wideSize=1200px`, beide Seitenabstände sowie fünf breite Partner-Gruppen. Die 56 Bilder, 34 Überschriften, vier Anker und shortcodefreie Inhaltsausgabe blieben erhalten. Ein öffentlicher Desktop-/Mobil-Sichttest ist wegen der vorgeschalteten IONOS-Seite „Construction“ weiter ausstehend.

## Migrationsprotokoll Datenschutz vom 1. Dezember 2026

**Status: technisch übernommen, als Entwurf.** Aktueller Inhalt der Produktionsseite ID 3 (`impressumdsgvo`, „Impressum / DSGVO“) wurde ausschließlich lesend exportiert und in den vorhandenen Stage-Datenschutzentwurf ID 3 übernommen. Titel auf Stage: **Datenschutz**. Der bestehende Slug `privacy-policy` bleibt vorläufig erhalten; die endgültige URL ist nicht entschieden. Bearbeitung nach Anmeldung: https://stage.theaterimpuls.de/wp-admin/post.php?post=3&action=edit.

Die Übernahme erfolgte über `wp_update_post` mittels WP-CLI als klassischer WordPress-Inhalt, ohne Impreza-/WPBakery-Metadaten, zusätzliches Plugin oder MU-Plugin. Der Text wurde nicht redaktionell oder rechtlich überarbeitet. `wp_page_for_privacy_policy` bleibt korrekt auf Stage-ID 3 gesetzt; der Status bleibt `draft`. Eine Veröffentlichung oder Weiterleitung wurde nicht eingerichtet.

Prüfung: gespeicherter Inhalt stimmt bytegenau mit dem aktuellen Export überein (37.835 Zeichen, 38.357 UTF-8-Bytes). Die Ausgabe über den WordPress-Inhaltsfilter enthält weiterhin 34 H4-Überschriften, fünf Listen mit 38 Listeneinträgen und zwei Links. Übrige Beiträge/Seiten/Medien sowie die vorhandenen Metadaten der Zielseite sind unverändert; WordPress darf eine Revision der bearbeiteten Seite anlegen. Ein visueller Test im angemeldeten Frontend wurde nicht durchgeführt. Rechtliche Prüfung und Freigabe bleiben offen.

Sicherung außerhalb des Webroots unter `/home/www/privacy-migration-20261201` (Verzeichnis 700, Dateien 600): frischer vollständiger Datenbankexport `stage-before.sql.gz` vor der Änderung, gzip-Prüfung erfolgreich; zusätzlich `target-before.json` mit vorherigem Seiteninhalt, Metadaten und Datenschutzseiten-Zuordnung, `source.json` sowie `verification.json`. Für einen gezielten Rückfall den vorherigen Seitentitel und Inhalt aus `target-before.json` über `wp_update_post` wiederherstellen und Status/Slug/Zuordnung prüfen. Ein vollständiger Datenbank-Restore würde auch spätere Änderungen betreffen und ist dafür nicht pauschal nötig. Wiederherstellung nicht ausgeführt. Einmaliges Hilfsskript: `tools/page-migration/import-privacy.php`; gegen ungeprüfte Wiederholung abgesichert.

## Migrationsprotokoll Mediathek vom 1. Dezember 2026

**Status: abgeschlossen und technisch geprüft.** Quelle ausschließlich lesend über `ionos_theaterimpuls_prod`, Installation `TheaterImPuls2020`, Datenbank `dbs519972`; Ziel `ionos_theaterimpuls_stage`, `/home/www/public`, Datenbank `dbs16400153`. Ausdrücklicher Nutzerauftrag: Mediathek jetzt von Produktion nach Stage migrieren. Impressum und Datenschutz waren nicht Teil dieses Durchlaufs und bleiben ausstehend.

### Umfang und Ergebnis

| Prüfpunkt | Ergebnis |
| --- | --- |
| Medieneinträge | 363, zuvor keine auf Stage |
| Zugehörige Dateien | 2.422, zusammen 588.366.264 Bytes (rund 588 MB); Originale, vorhandene Bildgrößen und Bildbearbeitungs-Backups |
| Dateitypen | 194 JPEG, 61 PNG, 93 PDF, 4 SVG, 6 GIF, 1 BMP, 2 WOFF, 2 DOCX |
| Persistente Metadaten | 675 Werte übernommen und exakt gegen die Quelle verglichen |
| Medien-IDs | Alle ursprünglichen IDs erhalten; Bereich 246–3220, keine Kollisionen |
| Titel / Beschriftungen | Titel und drei vorhandene Beschriftungen erhalten; Beschreibungen waren leer |
| Alternativtexte | In der Quelle keine `_wp_attachment_image_alt`-Werte vorhanden; keine neuen Texte erstellt |
| Elternseiten | 147 ursprüngliche Zuordnungen im privaten Mapping gesichert; alle importierten Medien vorerst ohne Elternseite |
| Autoren | Technisch dem vorhandenen Stage-Administrator mit ID 1 zugeordnet; ursprüngliche Autoren-IDs im Mapping erhalten, keine Benutzerkonten migriert |
| Medien-URLs | WordPress liefert Stage-URLs unter `https://stage.theaterimpuls.de/wp-content/uploads/` |
| Vorhandene Stage-Inhalte | Sieben Nicht-Medien-Datensätze, deren Metadaten und sieben zentrale Einstellungen per Vorher-/Nachher-Prüfsummen unverändert |

Die 24 GB im Quell-Upload-Verzeichnis enthielten rund 23 GB alte BackWPup-Sicherungen. Diese Archive, Plugin-Caches, generierte Theme-Assets und nicht zu registrierten Medien gehörende Dateien wurden nicht als Mediathek übernommen. Alle von den registrierten Medien referenzierten Originale, Größen und Backup-Bilder waren vorhanden. Bestehende Stage-Dateien wurden nicht überschrieben.

### Technischer Ablauf und Standardfunktionen

Ein lesender SQL-Export ohne WordPress-Bootstrap auf Produktion erfasste ausschließlich Attachment-Datensätze und ihre Metadaten. Ein Dateimanifest mit SHA-256-Prüfsummen definierte den Übertragungsumfang. Dateien wurden per SSH archiviert, lokal vollständig geprüft, über SSH übertragen und auf Stage vor dem Entpacken erneut geprüft. SFTP akzeptierte den SSH-Dateipfad nicht; deshalb wurde die Dateiübertragung über SSH durchgeführt.

Die Registrierung erfolgte einmalig über WP-CLI mit WordPress-Core-Funktionen (`wp_insert_attachment`, `add_post_meta`), ohne dauerhaftes Plugin oder MU-Plugin. Normale Plugins und das Theme wurden für diesen CLI-Lauf nicht geladen; das vorhandene Installatron-MU-Plugin wurde vorher lesend geprüft. Der Standard-WXR-Importer wurde als Alternative geprüft: In der installierten CLI-Version fehlt der dokumentierte lokale Dateiquellen-Parameter; ein erneuter HTTP-Download mit Neuberechnung der Bildgrößen hätte die exakte Übernahme vorhandener Dateien und Metadaten erschwert. Der einmalige API-Import erhält diese Struktur, ohne WordPress auf Produktion auszuführen oder eine neue permanente Komponente einzuführen. Hilfsskripte liegen unter `tools/media-migration/`; sie sind keine allgemein freigegebenen, beliebig wiederholbaren Migrationsbefehle.

Übernommen wurden `_wp_attached_file`, `_wp_attachment_metadata`, `_wp_attachment_backup_sizes` sowie vorhandene `us_attachment_link`-Werte. Bearbeitungssperren, letzte Bearbeiter und oEmbed-Caches wurden bewusst nicht migriert. Die 15 vorhandenen Impreza-Zusatzlinks bleiben als Metadaten erhalten; ihre Darstellung durch Twenty Twenty-Five wird damit nicht zugesichert. Ihre Linkziele wurden angesichts der offenen URL-Entscheidung nicht pauschal ersetzt. Elternseiten-IDs werden erst bei einer passenden späteren Seitenmigration zugeordnet. WordPress setzt technische Änderungszeitpunkte beim Anlegen neu; ursprüngliche Datensätze bleiben im Export erhalten.

### Sicherungen und Wiederherstellungsweg

Privates Verzeichnis auf Stage, außerhalb des Webroots, Zugriffsmodus 700: `/home/www/media-migration-20261201`. Die Sicherungs- und Exportdateien sind nur für den SSH-Benutzer lesbar (600).

- `stage-before.sql.gz`: vollständiger Stage-Datenbankexport vor Import, rund 177 KiB; gzip-Prüfung erfolgreich.
- `stage-before-files.tar.gz`: vollständiges Verzeichnis `public` vor Import, rund 71 MiB; Archiv vollständig lesbar, Konfiguration und Upload-Verzeichnis enthalten.
- `source-media.json` und `source-media.tar`: lesender Quell-Medienexport und zugehörige Dateien; keine vollständige Produktionssicherung, da Produktion unverändert bleibt.
- `attachment-map.json`: alte/neue Medien-IDs, ursprüngliche Eltern-/Autoren-IDs und relative Dateipfade.
- `verification.json`: Ergebnis der vollständigen Datei-/Metadatenprüfung.

Der Quell-Medienexport liegt zusätzlich lokal unter `%TEMP%/theaterimpuls-media-20261201/`, einschließlich Dateimanifest und HTTPS-Prüfprotokoll. Private Exportdaten und Sicherungen wurden nicht ins Repository aufgenommen. Die Server-Sicherungen enthalten vertrauliche Bestandsdaten und verbleiben außerhalb des Webroots.

Rückfall bei einem unmittelbar festgestellten Importproblem: weitere Stage-Änderungen anhalten, aktuellen Stand zusätzlich sichern, die Stage-Datenbank aus `stage-before.sql.gz` mit dem Standardbefehl `wp db import` wiederherstellen und ausschließlich die durch `source-media.json` belegten neu hinzugefügten Upload-Dateien entfernen. Vor Entfernen jeden Pfad gegen `/home/www/public/wp-content/uploads` und seine Export-Prüfsumme prüfen; keine pauschale Bereinigung des Upload-Verzeichnisses. Die vorherigen Dateien können aus `stage-before-files.tar.gz` wiederhergestellt werden. Nach zwischenzeitlichen Benutzeränderungen keinen blinden vollständigen Rollback durchführen, sondern diese Änderungen vorher abgleichen. Eine tatsächliche Wiederherstellung wurde nicht ausgeführt; Archivlesbarkeit und Wiederherstellungsweg sind geprüft. Nachtrag: IONOS-Sicherung und getestete Wiederherstellung der Produktion sind inzwischen vom Nutzer bestätigt. Auch die Stage-Hosting-Backups sind inzwischen vom Nutzer geprüft und als in Ordnung bestätigt.

### Abschlussprüfung

- SHA-256-Prüfung sämtlicher 2.422 Dateien beim Export, Archivvergleich und auf Stage erfolgreich.
- 363 WordPress-Medieneinträge, Dateizugriff und Stage-URL-Erzeugung sowie 675 persistente Metadatenwerte erfolgreich geprüft.
- 13 HTTPS-Abrufe: eine Originaldatei je acht MIME-Typen und fünf Vorschaubilder; Status 200 und identische Dateiprüfsummen.
- Vorhandene Nicht-Medien-Inhalte und zentrale Optionen unverändert; keine Seiten, Plugins, Formulare oder Domainzuordnungen migriert/geändert.
- Kein visueller Test der angemeldeten Medienverwaltung durchgeführt. Keine neuen Bildgrößen generiert; bestehende Größen erhalten. Kein redaktioneller Qualitäts- oder Rechtecheck.

## Besondere Abhängigkeiten

- Beide bestehenden Installationen verwenden dieselbe Website-URL in ihren Datenbanken. Quelle immer über Verzeichnis und Datenbank identifizieren.
- Impreza, UpSolution Core, WPBakery und ACF können für die Darstellung vorhandener Inhalte erforderlich sein. Eine reine Inhaltsübernahme ohne Prüfung dieser Abhängigkeiten ist nicht ausreichend.
- Die Wordfence-Konfiguration enthält einen absoluten Pfad zur Quellinstallation. Diese Konfiguration nicht ungeprüft in die Zielinstanz übernehmen.
- Alte PHP-Handler- und Cache-Dateien sind vorhanden. Für das Managed-WordPress-Ziel dessen tatsächliche Anforderungen prüfen, statt die Quellkonfiguration vollständig zu kopieren.
- Vorhandene Backup- und Sicherheitsplugins belegen weder erfolgreiche Sicherungen noch die vollständige Absicherung der Umgebung.

## Nächster Arbeitsschritt

Der Nutzer klärt derzeit, welche bestehenden URLs beibehalten werden sollen. Die endgültige URL-Zuordnung und Weiterleitungsplanung warten auf diese Rückmeldung. Die davon unabhängige Arbeit an der technischen Plattform kann fortgesetzt werden.

Als Nächstes die technische Plattform konkret planen: Anforderungen an Startseiten- und Standardseiten-Template, Header/Footer, benötigte Plugins und Medienbibliothek zusammenstellen. Vorhandene CI-Vorgaben und globale Assets berücksichtigen. Die Mediathek ist übernommen. Die technische Abhängigkeitsprüfung für Impressum und Datenschutz ist abgeschlossen: Datenschutz liegt als klassischer HTML-Inhalt vor, die Impressumsangaben im Footer. Datenschutz ist inzwischen in Stage-ID 3 als Entwurf übernommen; URL-Klärung und rechtliche Freigabe bleiben offen. Als nächste Migrationsaufgabe die aus dem Footer auf die Impressumsseite zu übernehmenden Angaben konkretisieren; eine vollständige redaktionelle Inventur oder Seitengestaltung ist kein nächster Arbeitsschritt unseres Teams.

Vor Änderungen an bestehenden Daten und einer Migration Sicherung/Wiederherstellung prüfen. Die Produktionssicherung samt getesteter Wiederherstellung über IONOS ist vom Nutzer bestätigt. Stage bleibt laut Nutzer bis zur Umschaltung von der Suchmaschinenindexierung ausgeschlossen. Die Stage-Hosting-Backups sind vom Nutzer geprüft und als in Ordnung bestätigt. Als offene Betriebsfrage bleibt der externe Cron-Auslöser. Eine allgemeine Tarifprüfung ist nicht erforderlich. Der Nutzer bestätigt administrativen Zugang und Erreichbarkeit von außen. Bei der früheren technischen Prüfung wurde auch für robots.txt eine Wartungsseite ausgeliefert; der aktuelle Wartungs-/Indexierungsstatus wurde seit der Rückmeldung nicht erneut geprüft. Die Stage-Zeitzone wurde laut Nutzer auf `Europe/Amsterdam` eingestellt. Keine Produktionsänderung oder Domainumschaltung ohne passende konkrete Freigabe.

## Änderungsprotokoll

| Datum | Eintrag |
| --- | --- |
| 30.11.2026 | Plan auf Grundlage des Nutzerziels und der lesenden technischen Bestandsaufnahme erstellt. Noch keine Inhalte migriert und keine Zielinstanz eingerichtet. |
| 01.12.2026 | Stage-Host aus lokaler SSH-Konfiguration dokumentiert. Nach manueller Schlüsselhinterlegung durch den Nutzer Public-Key-Anmeldung ohne Passwortabfrage erfolgreich getestet (`hostname`: `www`, `pwd`: `/home/www`). Keine Migration durchgeführt; WordPress-Zuordnung und Ziel-URL weiterhin offen. |
| 01.12.2026 | Zieladresse `stage.theaterimpuls.de` und Ziel-Theme Twenty Twenty-Five laut Nutzer ergänzt. Frühere offene Zieladress- und Theme-Entscheidung damit geklärt; technische Prüfung von Erreichbarkeit, Aktivierung und Version steht noch aus. |
| 01.12.2026 | Stage lesend geprüft: WordPress 7.1.5 in `/home/www/public`, Twenty Twenty-Five 1.5 aktiv, MariaDB 11.8.10, PHP CLI 8.3.37 und WP-CLI 2.12.0. HTTPS/Wartungsseite und Login erreichbar. `blog_public=0`, UTC-Zeitzone, WordPress-Cron deaktiviert. Nur Datenbanksicherung nachgewiesen; vollständige Sicherung/Wiederherstellung, Hosting-Zeitplan und Schutz weiterhin offen. Details in WORDPRESS-PRODUKTION.md. |
| 01.12.2026 | Nutzer hat die Stage-Zeitzone auf Amsterdam (`Europe/Amsterdam`) eingestellt. Zeitzonenpunkt damit erledigt; keine erneute technische Prüfung vorgenommen. |
| 01.12.2026 | DOCX-Planungsunterlage vollständig inhaltlich und strukturell ausgewertet. Fünf Hauptmenüpunkte plus Startseite, redaktioneller Arbeitsumfang, Umsetzungsvorschlag für Twenty Twenty-Five und offene Entscheidungen dokumentiert. Originaldatei und Server unverändert; keine Seitenmigration oder Löschung durchgeführt. |
| 01.12.2026 | Auftrag präzisiert: technische WordPress-Plattform, Plugins, Twenty Twenty-Five, Templates für Startseite und Standardseite, Header/Footer und Medienbibliothek; optional technische Übernahme einzelner Seiten. Redaktion und individuelle Seitengestaltung ausdrücklich ausgeschlossen. Arbeitspakete und nächste Schritte entsprechend korrigiert; DOCX-Redaktionsanforderungen bleiben nur als Kontext für das Inhaltsteam erhalten. |
| 01.12.2026 | Produktionsfarben lesend ermittelt: globale Palette mit Hellblau `#83C2DF`, Dunkelblau `#428BAD`, Dunkelgrau `#333333`, Grau `#999999`, Linien `#E5E5E5`, Flächen `#F2F2F2` und Weiß. Header/Footer, lokale Überschreibungen und zusätzliche Button-Stile getrennt in WORDPRESS-PRODUKTION.md dokumentiert. Keine Farbänderungen auf Quelle oder Ziel. |
| 01.12.2026 | Nutzer übernimmt die Klärung der beizubehaltenden URLs; Rückmeldung ausstehend. Endgültige URL-Zuordnung und Weiterleitungsplanung bleiben bis dahin offen. Unabhängige Plattformarbeiten können fortgesetzt werden. |
| 01.12.2026 | Übernahme der Medienbibliothek sowie der Seiten Impressum und Datenschutz verbindlich festgelegt. Technische Umsetzung steht aus; keine redaktionelle Überarbeitung oder individuelle Seitengestaltung. Die Klärung beizubehaltender URLs durch den Nutzer bleibt davon unabhängig offen. |
| 01.12.2026 | Nutzer bestätigt vorhandenen administrativen Zugang und Erreichbarkeit der Stage-Seite von außen. Zugang als vorhanden dokumentiert; kein eigener administrativer Login-Test oder erneuter HTTP-Test durchgeführt. Die Rückmeldung bestätigt nicht ausdrücklich die Abschaltung des Wartungsmodus. |
| 01.12.2026 | Benötigte Ziel-Plugins festgelegt: Simple History, Uptrends, UpdraftPlus, CCM19 und Wordfence. UpdraftPlus und Wordfence laut bisheriger Stage-Prüfung bereits aktiv; Einrichtung/Konfiguration der Zielliste noch nicht abgeschlossen. Keine Plugin-Änderungen durchgeführt. |
| 01.12.2026 | Stage-Hosting als IONOS Managed WordPress Grow dokumentiert (Nutzerangabe). Daraus keine ungeprüften Aussagen zu Speicher, Backups, Limits oder sonstigen Tarifleistungen abgeleitet. |
| 01.12.2026 | Offizielle deutsche IONOS-Tarifbeschreibung und Backup-Anleitung recherchiert und mit Quellen in WORDPRESS-PRODUKTION.md dokumentiert. Öffentliche Leistungen von Vertrags-/Instanznachweisen getrennt; Backup-Prüfung bleibt offen. Keine Tarifänderung oder Aktivierung von Zusatzleistungen. |
| 01.12.2026 | Mediathek von Produktion nach Stage migriert: 363 Attachments, 2.422 Dateien, 675 persistente Metadatenwerte; Medien-IDs erhalten. Stage vorher gesichert; Datei-Hashes, Metadaten, HTTPS-Stichproben und unveränderte sonstige Stage-Inhalte geprüft. Quelle unverändert. Impressum und Datenschutz weiterhin ausstehend. |
| 01.12.2026 | Impressum/Datenschutz lesend geprüft: Seite 3 enthält Datenschutz ohne Builder-Shortcodes; Impressumsangaben im WPBakery-Footerblock 6, keine separate Quell-Impressumsseite. Standard-WordPress-Übernahme empfohlen; Stage-ID-3-Konflikt und offene Zuordnung dokumentiert. Keine Seiten migriert oder verändert. |
| 01.12.2026 | Nutzer übernimmt die Aufgabe „Konkrete Plugin-/Integrationsvarianten und Konfiguration prüfen“, insbesondere Uptrends und CCM19. Aufgabe bleibt bis zur Rückmeldung offen; keine parallele Prüfung durch Codex. |
| 01.12.2026 | Nutzer bestätigt: Produktion wird von IONOS gesichert; Wiederherstellung über IONOS-Tools ist möglich und getestet. Stage ist bis zur Umschaltung von der Suchmaschinenindexierung ausgenommen. Entsprechende Punkte in Phase 2 erledigt; keine erneute technische Prüfung oder Änderung durch Codex. |
| 01.12.2026 | Nutzer erklärt weiteren Tarif-/Vertragsabgleich für nicht erforderlich. Aus offenen Aufgaben entfernt; dokumentierte Grow-Leistungen bleiben Planungsgrundlage. Keine tatsächlich durchgeführte Vertragsprüfung behauptet. |
| 01.12.2026 | Nutzer bestätigt Stage-Hosting-Backups als geprüft und in Ordnung. Backup-Prüfpunkt in Phase 2 erledigt; kein zusätzlicher Wiederherstellungstest durch Codex durchgeführt. |
| 01.12.2026 | Offene Aufgabe ergänzt: rechtliche Prüfung von Impressum und Datenschutz sowie Freigabe vor Veröffentlichung. Zuständigkeit noch festzulegen; keine rechtliche Prüfung durchgeführt. |
| 01.12.2026 | Datenschutztext aus Produktion aktuell exportiert und bytegenau in Stage-Seite 3 übernommen; Titel Datenschutz, Status Entwurf, Slug vorläufig privacy-policy. Frische Datenbanksicherung und Seitensnapshot erstellt; Text-/Strukturvergleich erfolgreich. Rechtliche Freigabe und endgültige URL bleiben offen; Impressum noch nicht übernommen. |
| 02.12.2026 | Partnerseite 308 auf ausdrücklichen Nutzerauftrag als Stage-Seite 3223 unter `/partner/` übernommen. WPBakery-/Impreza-Inhalt in Core-Blöcke umgewandelt; 56 vorhandene Medien verknüpft und serverseitig geprüft. Stage-Datenbank vorher gesichert. Öffentliche Sichtprüfung durch IONOS-Wartungsseite noch ausstehend. |
| 02.12.2026 | Globale Stage-Breiten auf 760/1.200 px gesetzt, Seitenränder flexibel ab 20 px; fünf Partner-Abschnitte breit ausgerichtet. Vorherige Stage-Datenbank gesichert, WordPress-Werte und Inhaltsstruktur geprüft. Visuelle Prüfung durch Wartungsseite noch offen. |
| 02.12.2026 | Aktuellen Produktions-Header als Stage-Template-Teil mit migriertem TIP-Logo, fünf Hauptpunkten und 28 Links umgesetzt. Partner-Links zeigen auf Stage, nicht migrierte Ziele vorläufig auf Produktion. Technisch gerendert und vorher gesichert; öffentliche Sichtprüfung durch Wartungsseite offen. |
