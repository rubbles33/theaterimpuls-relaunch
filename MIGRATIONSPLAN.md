# Migrationsplan – Theater ImPuls

Stand: 30. November 2026

## Ziel

Die bestehende Website theaterimpuls.de soll teilweise aus der WordPress-Installation `TheaterImPuls2020` in eine neue IONOS Managed WordPress-Instanz übernommen und dort für den Relaunch aufgebaut werden. Der genaue Übernahmeumfang ist noch offen. Eine vollständige Migration von Datenbank, Plugins oder Gestaltung ist bislang nicht beschlossen.

Die technischen Bestandsdaten stehen in [WORDPRESS-PRODUKTION.md](WORDPRESS-PRODUKTION.md), die Arbeitsregeln in [AGENTS.md](AGENTS.md).

## Ausgangslage

| Bereich | Bestätigter Stand |
| --- | --- |
| Öffentliche Website | https://theaterimpuls.de/ |
| Quellinstallation | `clickandbuilds/TheaterImPuls2020` |
| Quelldatenbank | `dbs519972` |
| SSH-Zugriff | Schlüsselbasierter Zugriff über `ionos_theaterimpuls_prod` erfolgreich getestet |
| WordPress | 7.1.5 laut Bestandsaufnahme |
| Gestaltung / Inhaltsaufbau | Impreza 9.5.1, UpSolution Core, WPBakery und ACF vorhanden |
| Externe Integrationen | Brevo und WP Twingle als aktive Plugins vorhanden; genaue Nutzung ungeprüft |
| Backup | UpdraftPlus aktiv; Sicherungsstand und Wiederherstellbarkeit ungeprüft |
| Ziel | Neue IONOS Managed WordPress-Instanz; konkrete Instanz und Zugriff noch nicht dokumentiert |
| Planungsunterlage | `Struktur Neue Hompage 2026.11.19.docx` vorhanden, noch nicht ausgewertet |

Die ältere Installation `clickandbuilds/TheaterImPuls` gehört nicht zur vorgesehenen Migrationsquelle. Ihre weitere Verwendung ist ungeklärt.

## Bisherige Entscheidungen

| Entscheidung | Status |
| --- | --- |
| Teilmigration statt automatisch vollständiger Übernahme | Vom Nutzer vorgegeben |
| Quelle ist `TheaterImPuls2020` | Vom Nutzer vorgegeben; mit öffentlicher Website abgeglichen |
| Ziel ist eine neue IONOS Managed WordPress-Instanz | Vom Nutzer vorgegeben |
| Dokumentationssprache Deutsch | Vom Nutzer vorgegeben |
| Bestehende Produktion zunächst nur lesend behandeln | Arbeitsregel; konkrete Änderungen separat freigeben |

## Offene Entscheidungen zum Umfang

Die folgenden Bereiche sind Prüfpunkte, keine bereits beauftragte Übernahme.

| Bereich | Zu klären | Entscheidung |
| --- | --- | --- |
| Seitenstruktur | Welche Seiten und Navigation ergeben sich aus der Planungsunterlage? | Offen |
| Inhalte | Welche Seiten, Beiträge und gegebenenfalls weiteren Inhaltstypen übernehmen, überarbeiten oder weglassen? | Offen |
| Medien | Welche Bilder und Dokumente werden benötigt; sind Nutzungsrechte und Alternativtexte geklärt? | Offen |
| Gestaltung | Impreza und WPBakery weiterverwenden oder einen neuen Aufbau wählen? | Offen |
| Strukturierte Felder | Welche ACF-Felder und Daten werden tatsächlich genutzt und benötigt? | Offen |
| Funktionen | Welche Formulare und sonstigen Funktionen benötigt die neue Website? | Offen |
| Brevo | Welche Newsletter-, Formular- oder E-Mail-Funktionen sollen erhalten bleiben? | Offen |
| Twingle | Welche Spendenfunktionen und Einbindungen sollen übernommen werden? | Offen |
| Benutzer | Welche Benutzer und Rollen werden auf dem Ziel benötigt? | Offen |
| URLs und SEO | Welche URLs bleiben bestehen, welche benötigen Weiterleitungen? | Offen |
| Datenschutz | Welche Einwilligungsfunktionen und rechtlichen Seiten benötigt der neue Aufbau? | Offen |

## Vorgehen und Fortschritt

### 1. Bestand und Anforderungen

- [x] SSH-Zugriff auf die Quelle prüfen.
- [x] Technische Bestandsaufnahme erstellen.
- [x] Projektregeln und Migrationsplan anlegen.
- [ ] Vorhandene DOCX-Planungsunterlage auswerten.
- [ ] Inhalte, Navigation, Medien und tatsächlich genutzte Funktionen inventarisieren.
- [ ] Zu übernehmende, zu überarbeitende und entfallende Inhalte festlegen.
- [ ] Theme-, Builder- und Plugin-Strategie entscheiden.

### 2. Zielinstanz und Sicherung

- [ ] Zielinstanz, temporäre URL und Verwaltungszugänge identifizieren.
- [ ] Verfügbare Importwege, Datei- und Datenbankzugriffe, PHP-Version, Plugin-Einschränkungen und Backup-Funktionen im konkreten Tarif prüfen.
- [ ] Ziel vor unbeabsichtigter Veröffentlichung und Suchmaschinenindexierung schützen; geeigneten Zugriffsschutz prüfen.
- [ ] Vollständige Quellsicherung und einen überprüfbaren Wiederherstellungsweg sicherstellen.
- [ ] Passendes Migrationsverfahren anhand des vereinbarten Umfangs auswählen.

### 3. Aufbau und Teilmigration

- [ ] Zielkonfiguration und benötigte Komponenten einrichten.
- [ ] Ausgewählte Inhalte und Medien übernehmen.
- [ ] Seitenstruktur, Gestaltung und Navigation umsetzen.
- [ ] Benötigte Integrationen mit kontrollierten Tests einrichten.
- [ ] Interne Links, Medienpfade und gegebenenfalls serialisierte Daten mit geeigneten Werkzeugen prüfen.
- [ ] Zuordnung alter zu neuer URLs und erforderliche Weiterleitungen vorbereiten.

### 4. Prüfung und Abnahme

- [ ] Übernommene Inhalte mit dem vereinbarten Umfang abgleichen.
- [ ] Desktop- und mobile Darstellung, Navigation und grundlegende Barrierefreiheit prüfen.
- [ ] Formulare, E-Mail-Zustellung und Spendenintegration kontrolliert testen, soweit im Umfang enthalten.
- [ ] HTTPS, Medien, interne Links, Weiterleitungen, Metadaten und Indexierungseinstellungen prüfen.
- [ ] Backup und Wiederherstellung des Ziels prüfen.
- [ ] Abnahme durch den Nutzer dokumentieren.

### 5. Veröffentlichung

- [ ] Vorgehen für zwischenzeitliche Inhaltsänderungen auf der Quelle festlegen.
- [ ] Konkreten Umschalt- und Rückfallplan mit Verantwortlichkeiten vorbereiten; bestehende E-Mail-DNS-Einträge berücksichtigen.
- [ ] Ausdrückliche Freigabe für Domain-/DNS-Umschaltung einholen, sofern nicht bereits für diesen Schritt erteilt.
- [ ] Umschaltung durchführen und öffentliche Erreichbarkeit sowie zentrale Funktionen prüfen.
- [ ] Suchmaschinenfreigabe und Weiterleitungen kontrollieren.
- [ ] Betriebsdokumentation aktualisieren und Aufbewahrung der bisherigen Umgebung festlegen.

## Besondere Abhängigkeiten

- Beide bestehenden Installationen verwenden dieselbe Website-URL in ihren Datenbanken. Quelle immer über Verzeichnis und Datenbank identifizieren.
- Impreza, UpSolution Core, WPBakery und ACF können für die Darstellung vorhandener Inhalte erforderlich sein. Eine reine Inhaltsübernahme ohne Prüfung dieser Abhängigkeiten ist nicht ausreichend.
- Die Wordfence-Konfiguration enthält einen absoluten Pfad zur Quellinstallation. Diese Konfiguration nicht ungeprüft in die Zielinstanz übernehmen.
- Alte PHP-Handler- und Cache-Dateien sind vorhanden. Für das Managed-WordPress-Ziel dessen tatsächliche Anforderungen prüfen, statt die Quellkonfiguration vollständig zu kopieren.
- Vorhandene Backup- und Sicherheitsplugins belegen weder erfolgreiche Sicherungen noch die vollständige Absicherung der Umgebung.

## Nächster Arbeitsschritt

Die vorhandene Planungsunterlage auswerten und daraus einen Vorschlag für Seitenstruktur und Übernahmeumfang erstellen. Parallel dazu die konkrete neue IONOS-Instanz und ihre verfügbaren Zugriffs- und Importmöglichkeiten klären. Bis dahin keine Migration oder Änderung der Produktionsumgebung durchführen.

## Änderungsprotokoll

| Datum | Eintrag |
| --- | --- |
| 30.11.2026 | Plan auf Grundlage des Nutzerziels und der lesenden technischen Bestandsaufnahme erstellt. Noch keine Inhalte migriert und keine Zielinstanz eingerichtet. |
