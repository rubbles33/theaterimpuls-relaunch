# Projektregeln für Codex

## Ziel und Geltungsbereich

Dieses Projekt dient dem Relaunch von theaterimpuls.de durch eine **Teilmigration** der bestehenden WordPress-Installation `TheaterImPuls2020` in eine neue **IONOS Managed WordPress-Instanz**. Eine vollständige Kopie der bestehenden Website ist nicht automatisch das Ziel.

**Auftragsumfang (präzisiert am 1. Dezember 2026):** Bereitstellung der technischen Plattform: WordPress, benötigte Plugins, Twenty Twenty-Five, WordPress-Templates für Startseite und Standardseite, gemeinsamer Header und Footer sowie Medienbibliothek. Die Medienbibliothek sowie die Seiten Impressum und Datenschutz aus `TheaterImPuls2020` sind zur technischen Übernahme festgelegt. Weitere einzelne Seiten nur nach entsprechender Festlegung. Redaktionelle Aufgaben und die individuelle Gestaltung/Befüllung einzelner Seiten gehören nicht zum Auftrag. Die DOCX dient als Kontext für technische Anforderungen; ihre redaktionellen Aufgaben sind kein Arbeitsauftrag an das technische Team. Globale Templates sind von der Gestaltung konkreter Seiten zu unterscheiden.

Diese Regeln gelten für den gesamten Projektordner. Ausdrückliche Anweisungen des Nutzers haben Vorrang.

## Kontext vor Arbeitsbeginn

- Vor Migrationsarbeiten `WORDPRESS-PRODUKTION.md` als technische Bestandsaufnahme und `MIGRATIONSPLAN.md` für Umfang, Entscheidungen und Fortschritt lesen.
- Die Bestandsaufnahme ist auf den 30. November 2026 datiert. Veränderliche Angaben vor davon abhängigen Eingriffen erneut prüfen.
- `Struktur Neue Hompage 2026.11.19.docx` wurde am 1. Dezember 2026 inhaltlich und strukturell ausgewertet. Vor Arbeiten an Seitenstruktur und Inhalten die Auswertung in `MIGRATIONSPLAN.md` lesen; offene Entscheidungen und Umsetzungsvorschläge sind dort von den Vorgaben der Unterlage getrennt.
- Projektdokumentation auf Deutsch führen.

## Quelle und Ziel eindeutig unterscheiden

- Migrationsquelle: `/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020`, Datenbank `dbs519972`, SSH-Alias `ionos_theaterimpuls_prod`.
- Die ältere Installation `TheaterImPuls` ist **nicht** die Migrationsquelle. Sie nicht verändern oder löschen.
- Beide vorhandenen Installationen enthalten dieselbe öffentliche Website-URL. Die Quelle deshalb anhand von Verzeichnis und Datenbank identifizieren.
- Die neue IONOS Managed WordPress-Instanz im Tarif **Grow** ist das Ziel (Tarif vom Nutzer am 1. Dezember 2026 bestätigt). Der Stage-SSH-Zugang über `ionos_theaterimpuls_stage` ist seit dem 1. Dezember 2026 per Public Key bestätigt; Hostangaben stehen in `WORDPRESS-PRODUKTION.md`. Die Zieladresse ist `stage.theaterimpuls.de`, das festgelegte Ziel-Theme ist **Twenty Twenty-Five** (Nutzerangaben vom 1. Dezember 2026). WordPress liegt auf Stage unter `/home/www/public`; Twenty Twenty-Five 1.5 ist aktiv (lesend geprüft am 1. Dezember 2026). Der Nutzer bestätigt administrativen Zugang und Erreichbarkeit von außen. Öffentliche Grow-Tarifleistungen sind dokumentiert; Produktionssicherung und getestete Wiederherstellung über IONOS sind vom Nutzer bestätigt; Stage bleibt bis zur Umschaltung von der Suchmaschinenindexierung ausgenommen. Ein weiterer Tarif-/Vertragsabgleich ist laut Nutzer nicht erforderlich. Stage-Hosting-Backups sind vom Nutzer geprüft und als in Ordnung bestätigt. Der externe Cron-Auslöser bleibt offen; konkrete Laufzeitgrenzen nur bei Bedarf für eine anstehende technische Aufgabe prüfen; Details stehen in `WORDPRESS-PRODUKTION.md`. Keine Gleichheit mit den technischen Möglichkeiten des bisherigen Hostings voraussetzen.

## Umgang mit Produktion und Freigaben

- Die bestehende Produktionsumgebung zunächst ausschließlich lesend untersuchen.
- Schreibende Änderungen an der bestehenden Produktion sowie eine Domain- oder DNS-Umschaltung erfordern eine ausdrückliche Freigabe des Nutzers für den konkreten Schritt. Bereits erteilte, weiterhin passende Freigaben nicht erneut anfordern.
- Lokale Dokumentation, lesende Bestandsaufnahmen und die Vorbereitung überprüfbarer Änderungen können im beauftragten Umfang selbstständig erfolgen.
- Vor Migrationen und Änderungen an bestehenden Daten eine geeignete Sicherung und einen Wiederherstellungsweg prüfen. Ein installiertes Backup-Plugin allein ist kein Nachweis.
- Die bestehende Website während des Aufbaus der Zielinstanz verfügbar halten. Keine automatischen Bereinigungen oder Aktualisierungen der Quelle durchführen.

## WordPress-Standard vor Eigenentwicklung

- Anforderungen möglichst mit WordPress-Standardfunktionen umsetzen, insbesondere mit Block-Editor, Website-Editor, Templates, Template-Teilen und globalen Stilen.
- Wenn Standardfunktionen nicht ausreichen, geeignete bestehende Plugins bevorzugen. Bereits eingesetzte Plugins auf passende Funktionen prüfen, bevor zusätzliche Komponenten eingeführt werden.
- Eigene MU-Plugins nur in begründeten Ausnahmefällen erstellen, wenn sich die konkrete Anforderung mit Standardfunktionen oder geeigneten bestehenden Plugins nicht angemessen erfüllen lässt. MU-Plugins sind kein Standardweg für Anpassungen.
- Bei einer solchen Ausnahme die geprüften Alternativen, den Grund für die Eigenentwicklung und den vorgesehenen Funktionsumfang in `MIGRATIONSPLAN.md` dokumentieren. Eigenen Code auf das notwendige Maß begrenzen.

## Migrationsumfang und Qualität

- Benötigte Ziel-Plugins laut Nutzer: Simple History, Uptrends, UpdraftPlus, CCM19 und Wordfence. Konkrete Integrationsvarianten und Konfiguration vor Einrichtung prüfen; insbesondere Uptrends nicht ohne Klärung durch ein anderes Produkt ersetzen. Vorhandene Hosting-Plugins nicht automatisch entfernen.

- Inhalte, Medien, Gestaltung und Funktionen nur im vereinbarten Umfang übernehmen. Offene Entscheidungen in `MIGRATIONSPLAN.md` kennzeichnen.
- Abhängigkeiten von Impreza, UpSolution Core, WPBakery und ACF prüfen, bevor Inhalte übernommen oder Komponenten ersetzt werden.
- Externe Integrationen wie Brevo und Twingle gesondert berücksichtigen. Tests dürfen keine unbeabsichtigten Nachrichten, Anmeldungen oder Zahlungen auslösen.
- Technische Plattform, gemeinsame Templates, Header/Footer, Navigation, mobile Darstellung und Medienfunktion prüfen; Formulare, Links und Weiterleitungen im vereinbarten technischen Umfang testen. Redaktionelle Abnahme und individuelle Seitengestaltung liegen beim zuständigen Inhaltsteam.
- Entscheidungen, Ergebnisse und noch offene Punkte im Migrationsplan nachvollziehbar aktualisieren. Geplante Schritte nicht als erledigt darstellen.

## Vertrauliche Daten

- Keine Passwörter, privaten Schlüssel, WordPress-Salts oder API-Schlüssel in Dokumentation, Repository oder Ausgaben aufnehmen.
- Zugangsdaten nur über die dafür vorgesehenen Konfigurationen verwenden. Bei personenbezogenen Daten nur den für die konkrete Aufgabe notwendigen Umfang verarbeiten.
