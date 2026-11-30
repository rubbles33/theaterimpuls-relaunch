# Projektregeln für Codex

## Ziel und Geltungsbereich

Dieses Projekt dient dem Relaunch von theaterimpuls.de durch eine **Teilmigration** der bestehenden WordPress-Installation `TheaterImPuls2020` in eine neue **IONOS Managed WordPress-Instanz**. Eine vollständige Kopie der bestehenden Website ist nicht automatisch das Ziel.

Diese Regeln gelten für den gesamten Projektordner. Ausdrückliche Anweisungen des Nutzers haben Vorrang.

## Kontext vor Arbeitsbeginn

- Vor Migrationsarbeiten `WORDPRESS-PRODUKTION.md` als technische Bestandsaufnahme und `MIGRATIONSPLAN.md` für Umfang, Entscheidungen und Fortschritt lesen.
- Die Bestandsaufnahme ist auf den 30. November 2026 datiert. Veränderliche Angaben vor davon abhängigen Eingriffen erneut prüfen.
- `Struktur Neue Hompage 2026.11.19.docx` ist eine vorhandene Planungsunterlage. Vor Arbeiten an Seitenstruktur und Inhalten auswerten; ihr Inhalt wurde bisher nicht geprüft.
- Projektdokumentation auf Deutsch führen.

## Quelle und Ziel eindeutig unterscheiden

- Migrationsquelle: `/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020`, Datenbank `dbs519972`, SSH-Alias `ionos_theaterimpuls_prod`.
- Die ältere Installation `TheaterImPuls` ist **nicht** die Migrationsquelle. Sie nicht verändern oder löschen.
- Beide vorhandenen Installationen enthalten dieselbe öffentliche Website-URL. Die Quelle deshalb anhand von Verzeichnis und Datenbank identifizieren.
- Die neue IONOS Managed WordPress-Instanz ist das Ziel. Zieladresse, Zugänge und verfügbare Funktionen sind noch zu ermitteln. Keine Gleichheit mit den technischen Möglichkeiten des bisherigen Hostings voraussetzen.

## Umgang mit Produktion und Freigaben

- Die bestehende Produktionsumgebung zunächst ausschließlich lesend untersuchen.
- Schreibende Änderungen an der bestehenden Produktion sowie eine Domain- oder DNS-Umschaltung erfordern eine ausdrückliche Freigabe des Nutzers für den konkreten Schritt. Bereits erteilte, weiterhin passende Freigaben nicht erneut anfordern.
- Lokale Dokumentation, lesende Bestandsaufnahmen und die Vorbereitung überprüfbarer Änderungen können im beauftragten Umfang selbstständig erfolgen.
- Vor Migrationen und Änderungen an bestehenden Daten eine geeignete Sicherung und einen Wiederherstellungsweg prüfen. Ein installiertes Backup-Plugin allein ist kein Nachweis.
- Die bestehende Website während des Aufbaus der Zielinstanz verfügbar halten. Keine automatischen Bereinigungen oder Aktualisierungen der Quelle durchführen.

## Migrationsumfang und Qualität

- Inhalte, Medien, Gestaltung und Funktionen nur im vereinbarten Umfang übernehmen. Offene Entscheidungen in `MIGRATIONSPLAN.md` kennzeichnen.
- Abhängigkeiten von Impreza, UpSolution Core, WPBakery und ACF prüfen, bevor Inhalte übernommen oder Komponenten ersetzt werden.
- Externe Integrationen wie Brevo und Twingle gesondert berücksichtigen. Tests dürfen keine unbeabsichtigten Nachrichten, Anmeldungen oder Zahlungen auslösen.
- Zielinstanz vor Veröffentlichung auf Inhalte, Navigation, mobile Darstellung, Formulare, Medien, interne Links und Weiterleitungen prüfen.
- Entscheidungen, Ergebnisse und noch offene Punkte im Migrationsplan nachvollziehbar aktualisieren. Geplante Schritte nicht als erledigt darstellen.

## Vertrauliche Daten

- Keine Passwörter, privaten Schlüssel, WordPress-Salts oder API-Schlüssel in Dokumentation, Repository oder Ausgaben aufnehmen.
- Zugangsdaten nur über die dafür vorgesehenen Konfigurationen verwenden. Bei personenbezogenen Daten nur den für die konkrete Aufgabe notwendigen Umfang verarbeiten.
