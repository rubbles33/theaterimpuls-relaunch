# Theater ImPuls – WordPress-Produktionsumgebung

Stand: 30. November 2026. Bestandsaufnahme per SSH, ausschließlich lesende Dateizugriffe und SQL-SELECT-Abfragen. Abgleich mit der öffentlichen Website über HTTPS. Keine Konfiguration, Plugins oder Datenbankinhalte wurden geändert. Passwörter, private Schlüssel und WordPress-Salts sind nicht Bestandteil dieser Dokumentation.

## Zuordnung der Installation

Die Produktionswebsite ist https://theaterimpuls.de/. Die Installation unter `clickandbuilds/TheaterImPuls2020` passt zur öffentlich ausgelieferten WordPress-Version und zu den ausgelieferten Theme- und Plugin-Versionen. Die Domainzuordnung im IONOS-Verwaltungsportal wurde nicht separat eingesehen.

Auf demselben Webspace existiert zusätzlich `clickandbuilds/TheaterImPuls` mit WordPress 5.4.4. **Beide Datenbanken enthalten dieselbe öffentliche Website-URL.** Die URL allein genügt daher nicht zur Unterscheidung. Die ältere Installation wurde weder verändert noch gelöscht; ihre weitere Verwendung ist ungeklärt.

## Hosting und Zugriff

| Merkmal | Wert |
| --- | --- |
| Hosting | IONOS / 1&1; Click & Build-Verzeichnisstruktur |
| SSH-Alias | `ionos_theaterimpuls_prod` |
| SSH-Host | `home66096949.1and1-data.host` |
| SSH-Port | `22` |
| SSH-Benutzer | `p33707209` |
| Authentifizierung | SSH-Schlüssel erfolgreich getestet |
| Lokale SSH-Konfiguration | `C:\Users\andre\.ssh\config` |
| Lokaler privater Schlüssel – nur Pfadangabe | `C:\Users\andre\.ssh\aknegt_ssh_key` |
| Webspace-Basis | `/homepages/3/d66096949/htdocs` |
| Produktionsverzeichnis | `/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020` |
| WordPress-Konfiguration | `wp-config.php` im Produktionsverzeichnis |
| Administration | https://theaterimpuls.de/wp-admin/ |

Verbindung mit der vorhandenen lokalen Konfiguration:

```powershell
ssh -o PasswordAuthentication=no ionos_theaterimpuls_prod
```

## Stage-Zugang für das Relaunch-Ziel

Ergänzung vom 1. Dezember 2026. Die Produktionsbestandsaufnahme oben bleibt auf dem Stand vom 30. November 2026. Die Angaben wurden durch lokale SSH-Konfiguration, lesende Dateizugriffe, ausgewählte SQL-SELECT-Abfragen in einer READ-ONLY-Transaktion und HTTP/HTTPS-Abrufe geprüft. WordPress wurde nicht über WP-CLI gestartet; `wp --info` prüfte nur das Werkzeug. Keine Konfiguration, Plugins oder Datenbankinhalte wurden verändert.

| Merkmal | Wert |
| --- | --- |
| Hosting-Tarif Stage | IONOS Managed WordPress **Grow** – Nutzerangabe vom 01.12.2026; öffentliche Tarifleistungen unten dokumentiert; weiterer Tarif-/Vertragsabgleich laut Nutzer nicht erforderlich |
| Zieladresse | https://stage.theaterimpuls.de/ – Erreichbarkeit von außen vom Nutzer bestätigt; frühere technische Prüfung zeigte Wartungsseite |
| Ziel-Theme | Twenty Twenty-Five 1.5 – Aktivierung per Datenbank bestätigt |
| SSH-Alias | `ionos_theaterimpuls_stage` |
| SSH-Host | `access-5022030119.webspace-host.com` |
| SSH-Port | `22` |
| SSH-Benutzer | `su469140` |
| Authentifizierung | Public Key am 01.12.2026 erfolgreich ohne Passwortabfrage getestet |
| Lokale SSH-Konfiguration | `C:\Users\andre\.ssh\config` |
| IdentityFile – nur Pfadangabe | `C:\Users\andre\.ssh\aknegt_ssh_key` |
| Serverseitiger Hostname laut `hostname` | `www` |
| Startverzeichnis laut `pwd` | `/home/www` |

Verbindung beziehungsweise erneuter Test ausschließlich per Public Key:

```powershell
ssh -o BatchMode=yes -o PreferredAuthentications=publickey -o PasswordAuthentication=no ionos_theaterimpuls_stage
```

Der Nutzer hat den öffentlichen Schlüssel manuell hinterlegt. Der Stage-Zugang ist von der Migrationsquelle `ionos_theaterimpuls_prod` getrennt.

### Stage: Öffentliche Tarifleistungen IONOS Grow

Recherche vom **01.12.2026**, deutsche IONOS-Produktseite. Dies beschreibt das öffentliche Angebot; gebuchte Vertragsgeneration, aktivierte Zusatzleistungen und konkrete Kontolimits wurden nicht im Kundenkonto abgeglichen.

| Leistung | Grow laut Anbieter |
| --- | --- |
| Plattform | Eine Website, isoliertes Linux-Containerhosting |
| Webspace | 50 GB NVMe-SSD |
| Datenbank | MariaDB, 2 GB, höchstens 18 Benutzerverbindungen |
| Leistung | Performance Level 4; unbegrenzter Traffic |
| PHP | 8.2, 8.3, 8.4; Standard 8.3 |
| Aktualisierungen | Konfigurierbare automatische Core-, Plugin-, Theme- und PHP-Updates |
| Zugriffe | SSH, WP-CLI, SFTP, `.htaccess`, Git |
| Domains / SSL | Unbegrenzte Subdomains; ein DV-Wildcard-Zertifikat; eine Domain im ersten Jahr bei zwölfmonatiger Vertragslaufzeit |
| E-Mail | Fünf Postfächer mit jeweils 2 GB |
| Schutz | Schwachstellen-/Malware-Scans; automatische Malware-Entfernung nicht in Grow |
| Backups | Täglich, bis sieben Tage; zusätzlich zwölf Monate Jetpack-Backup-Angebot per Gutschein |
| Weitere Ausstattung | WebAnalytics Basic, BeyondSEO-Basisversion, KI-Builder/-Assistent, 24/7-Support |

Quelle: [IONOS WordPress-Hosting und Tarifvergleich](https://www.ionos.de/hosting/wordpress-hosting). Preise werden nicht als Vertragsdaten übernommen, da die Angebotsseite mehrere Laufzeit-/Aktionsvarianten enthält.

**Wiederherstellungsweg laut IONOS:** Im Kundenkonto unter **Web-Projekte → Website verwalten → Backups** einen Sicherungspunkt auswählen. Die Wiederherstellung umfasst WordPress und Datenbank, überschreibt spätere Änderungen und verursacht vorübergehende Nichterreichbarkeit. IONOS beschreibt einen täglichen Sicherungspunkt für maximal die letzten sieben Tage. Quelle: [IONOS-Anleitung zur Wiederherstellung](https://www.ionos.de/hilfe/wordpress/wordpress-installation-und-datenbank-ueber-ionos-konto-wiederherstellen/).

**Abgleich mit unserem Projekt:** SSH, WP-CLI und MariaDB sind auf Stage bereits technisch bestätigt. Die im Shell-Befehl `df` angezeigte Größe des gemeinsamen Dateisystems ist keine Vertragsquote. Vor der Medienübernahme tatsächlichen freien Kontospeicher und Importumfang ermitteln. Die bisher lokal gefundene UpdraftPlus-Datenbanksicherung sagt nichts über zusätzliche IONOS-Sicherungspunkte aus; diese müssen im Kundenkonto geprüft werden. Der beschlossene Einsatz von UpdraftPlus und Wordfence bleibt bestehen. Jetpack ist damit nicht zusätzlich beauftragt oder aktiviert.

Ein weiterer Tarif-/Vertragsabgleich entfällt auf Nutzeranweisung; die dokumentierten Grow-Leistungen dienen als Planungsgrundlage. Die Stage-Hosting-Backups wurden vom Nutzer geprüft und als in Ordnung bestätigt (01.12.2026). Offen bleibt der externe Auslöser bei deaktiviertem WordPress-Cron. Laufzeit-/Importgrenzen und Plugin-Einschränkungen nur bei konkretem technischem Bedarf prüfen. Es wurden weder Tarife geändert noch Zusatzangebote aktiviert oder Wiederherstellungen gestartet.

### Stage: Installation, Laufzeit und Datenbank

| Merkmal | Befund am 01.12.2026 |
| --- | --- |
| WordPress-Verzeichnis | `/home/www/public` |
| WordPress / Datenbankschema | `7.1.5` / `61833` |
| PHP CLI | `8.3.37`, `/usr/bin/php`; WP-CLI meldet `/usr/bin/php8.3` |
| Webserver | Apache laut HTTPS-Header; Web-PHP-Version nicht separat nachgewiesen |
| WP-CLI | `2.12.0`, über `/usr/local/bin/wp` verfügbar |
| Weitere CLI-Werkzeuge | `mysql` (MariaDB-Client 10.11.19), `mysqldump`, `tar`, `unzip` vorhanden; Exporte/Importe nicht ausgeführt |
| Datenbankserver | `11.8.10-MariaDB-log` |
| Datenbankhost | `db5022030121.hosting-data.io` |
| Datenbank / Benutzer | `dbs16400153` / `dbu3922861` |
| Tabellenpräfix | `gh7m_` |
| DB_CHARSET / DB_COLLATE | `utf8mb4` / leer |
| Verzeichnisumfang | Rund 232 MiB unter `/home/www/public` laut `du`; Hosting-Speicherquote nicht ermittelt |

Die Datenbankverbindung und SELECT-Zugriffe funktionieren. Schreibrechte und Importgrenzen wurden nicht getestet. Passwörter verbleiben in `wp-config.php`.

### Stage: Einstellungen und Inhalte

| Einstellung | Befund |
| --- | --- |
| `home` / `siteurl` | `https://stage.theaterimpuls.de` |
| Website-Titel | TheaterImpuls Neu |
| Sprache | `de_DE` |
| Theme / Parent-Theme | `twentytwentyfive` / `twentytwentyfive`; kein separates Child-Theme ausgewählt |
| Zeitzone | `Europe/Amsterdam` – vom Nutzer am 01.12.2026 eingestellt und mitgeteilt; nach der Änderung nicht erneut technisch geprüft |
| Permalinks | `/%postname%/` |
| Startseite | Neueste Beiträge (`show_on_front = posts`, `page_on_front = 0`) |
| Suchmaschinen-Sichtbarkeit | `blog_public = 0` |
| Öffentliche Registrierung | Aus (`users_can_register = 0`) |
| Uploads | Kein abweichender Upload-Pfad und keine abweichende Upload-URL gesetzt |
| Debug | `WP_DEBUG = false` |
| WordPress-Cron | `DISABLE_WP_CRON = true`; `crontab` nicht verfügbar, Hosting-Zeitplan ungeprüft |

Aggregierter Inhaltsstand der ersten Bestandsaufnahme (vor Medienmigration): eine veröffentlichte Seite, ein Seitenentwurf, ein veröffentlichter Beitrag, ein automatischer Beitragsentwurf, zwei globale Stil-Datensätze und eine Navigation. Inhalte und Personen wurden nicht ausgelesen; dies ist keine inhaltliche Abnahme.

### Stage: Nachtrag zur Medienmigration

Am 01.12.2026 wurde die Mediathek aus `TheaterImPuls2020` nach Stage übernommen: **363 Medieneinträge, 2.422 zugehörige Dateien und 675 persistente Metadatenwerte**. Das Stage-Upload-Verzeichnis umfasst danach rund 562 MiB. Ursprüngliche Medien-IDs sind erhalten; Medien-URLs zeigen auf Stage. Vorherige Seiten und zentrale Einstellungen blieben unverändert. Die Quellinstallation wurde ausschließlich gelesen.

Vor dem Import wurden Stage-Datenbank und vollständiger Webroot unter `/home/www/media-migration-20261201` außerhalb des öffentlichen Verzeichnisses gesichert und die Archive geprüft. Details zu Dateiauswahl, Autor-/Elternzuordnung, Prüfergebnissen und Rückfallweg stehen im Abschnitt „Migrationsprotokoll Mediathek“ in [MIGRATIONSPLAN.md](MIGRATIONSPLAN.md). Diese gezielte Sicherung ergänzt den früheren Backup-Befund; die Stage-Hosting-Backups sind inzwischen vom Nutzer geprüft und als in Ordnung bestätigt. Ein tatsächlicher Stage-Wiederherstellungstest durch Codex wurde nicht durchgeführt.

### Stage: Nachtrag Datenschutz

Am 01.12.2026 wurde der Datenschutztext aus Produktionsseite 3 bytegenau in den vorhandenen Stage-Entwurf ID 3 übernommen. Titel: **Datenschutz**, Status: `draft`, vorläufiger Slug: `privacy-policy`. Die WordPress-Datenschutzseiten-Zuordnung verweist weiterhin auf ID 3. Sicherung und Prüfprotokoll stehen im Abschnitt „Migrationsprotokoll Datenschutz“ in [MIGRATIONSPLAN.md](MIGRATIONSPLAN.md). Rechtliche Freigabe und endgültige URL bleiben offen; keine Veröffentlichung erfolgt.

### Stage: Nachtrag Partner

Am 02.12.2026 wurde die ausdrücklich beauftragte Quellseite `/partner/` (ID 308) als Stage-Seite ID 3223 unter demselben Slug angelegt. Der Builder-Inhalt wurde in WordPress-Core-Blöcke umgewandelt; 56 bereits migrierte Bilder und vier Abschnittsanker sind eingebunden. Serverseitige Ausgabe geprüft, öffentlicher Frontend-Abruf zeigt weiterhin die IONOS-Wartungsseite. Sicherung, Umfang und offene redaktionelle Prüfung stehen im Abschnitt „Migrationsprotokoll Partner“ in [MIGRATIONSPLAN.md](MIGRATIONSPLAN.md).

Auf weiteren Nutzerauftrag wurden am 02.12.2026 die globalen Layoutbreiten in den Twenty-Twenty-Five-Stilen auf 760 px (`contentSize`) und 1.200 px (`wideSize`) sowie die seitlichen Abstände auf `clamp(20px, 3vw, 40px)` gesetzt. Die fünf obersten Partner-Gruppen nutzen `alignwide`. Technisch geprüft; der öffentliche Sichttest auf Desktop und Mobilgeräten bleibt wegen der Wartungsseite offen. Details und Sicherung im Migrationsplan.

### Stage: Nachtrag Header

Am 02.12.2026 wurde auf Nutzerauftrag der derzeit öffentlich sichtbare Produktions-Header als Twenty-Twenty-Five-Template-Teil ID 3227 auf Stage nachgebildet: migriertes TIP-Logo ID 2827, WordPress-Navigation ID 4 mit fünf Hauptpunkten und 28 gerenderten Links, weißer Hintergrund, blaue Akzente und Sticky-Verhalten. Partner-Links zeigen auf Stage, noch nicht migrierte Ziele vorläufig auf Produktion. Die Impreza-Schrumpfanimation wurde nicht übernommen. Die WordPress-Ausgabe wurde technisch geprüft; die öffentliche visuelle Prüfung bleibt wegen der IONOS-Wartungsseite ausstehend. Sicherung und Details stehen im Migrationsplan.

### Stage: Themes und Plugins

| Komponente | Version | Status |
| --- | --- | --- |
| Twenty Twenty-Five | 1.5 | Aktiv |
| Extendable | 2.2.2 | Installiert, nicht aktiv |
| Site Assistant (`01-ext-ion8dhas7`) | 1.0.0 | Aktiv |
| Extendify WordPress Onboarding and AI Assistant | 3.3.3 | Aktiv |
| IONOS Essentials | 1.7.5 | Aktiv |
| IONOS Marketplace | 2.3.0 | Aktiv |
| IONOS Single Sign-On | 2.3.2 | Aktiv |
| UpdraftPlus | 1.26.16 | Aktiv |
| Wordfence Security | 9.1.1 | Aktiv |
| BeyondSEO | 1.3.12 | Installiert, nicht aktiv |
| WordPress automation by Installatron | Keine Version im geprüften Header | Must-use-Plugin |

Automatische Updates sind für beide Themes sowie Site Assistant, Extendify, Essentials, Marketplace, Single Sign-On, Wordfence und BeyondSEO eingetragen. UpdraftPlus steht nicht in der geprüften Auto-Update-Liste. Erfolgreiche Update-Ausführung und Hosting-Vorgaben sind damit nicht nachgewiesen. Impreza, WPBakery, UpSolution Core, ACF, Brevo und WP Twingle wurden in der geprüften Stage-Plugin-/Theme-Struktur nicht gefunden; bei der Teilmigration sind ihre Quellabhängigkeiten weiterhin zu prüfen.

### Stage: Erreichbarkeit und Schutz

Aktueller Nutzerstand vom 01.12.2026: Stage ist bis zur Umschaltung von der Suchmaschinenindexierung ausgenommen. Dies wird als bestätigte Einstellung dokumentiert; keine erneute technische Prüfung durch Codex. Frühere Abrufbefunde unten bleiben als zeitlich vorherige Beobachtung erhalten.

Nachtrag vom 01.12.2026: Der Nutzer bestätigt einen vorhandenen administrativen Zugang und die Erreichbarkeit der Stage-Seite von außen. Ein eigener administrativer Login-Test und ein erneuter HTTP-Abgleich wurden nach dieser Rückmeldung nicht durchgeführt. Die nachfolgenden technischen Befunde stammen aus der vorherigen Prüfung; die Rückmeldung allein bestätigt keine Abschaltung des Wartungsmodus.

- HTTP und HTTPS auf `/` führen zur HTTPS-Wartungsseite `/maintenance` (Endantwort 200, Titel „Construction“). Der HTTPS-Abruf bestand die reguläre Zertifikatsprüfung.
- Auch `/robots.txt` führt zu dieser HTML-Wartungsseite; eine reguläre robots.txt wurde nicht ausgeliefert. Dort wurden weder ein Robots-Meta-Tag noch `X-Robots-Tag` beobachtet. `blog_public = 0` allein belegt daher keinen wirksamen Indexierungsschutz der vorgeschalteten Wartungsseite.
- `/wp-admin/` führt zur WordPress-Anmeldung; diese liefert `noindex, nofollow, noarchive`. Ein administrativer Login wurde nicht getestet.
- Die öffentliche Theme-Darstellung ist durch die Wartungsseite nicht überprüfbar. Ein passwortbasierter Stage-Zugriffsschutz ist nicht nachgewiesen; Wartungsseite und Indexierungseinstellung ersetzen diesen Nachweis nicht.
- `.htaccess` enthält WordPress-Rewrite-Regeln, Schutz für `wp-config.php` und Include-Dateien sowie Komprimierungs-/Cache-Regeln. Die Ursache der vorgeschalteten Wartungsseite wurde nicht abschließend ermittelt.
- Wordfence ist aktiv; eine erweiterte WAF-Integration wurde nicht nachgewiesen. `/home/www/public/.user.ini` wurde nicht gefunden.

### Stage: PHP-Grenzen, Backups und offene Betriebsfragen

Die lokale `php.ini` nennt 768 MiB `memory_limit` und 64 MiB `upload_max_filesize`. Ihre Wirkung auf Web-Anfragen ist ungeprüft. Die CLI verwendet `/etc/php/8.3/cli/php.ini` und meldet abweichend 512 MiB Speicher, 128 MiB Upload-Limit und 1024 MiB POST-Limit. Diese CLI-Werte sind keine bestätigten Web-Importgrenzen.

UpdraftPlus ist auf wöchentliche Dateisicherungen und tägliche Datenbanksicherungen eingestellt. Die geprüfte Backup-Historie enthält eine Datenbanksicherung vom **01.12.2026, 12:04:37 Uhr Europe/Berlin** (11:04:37 UTC). Lokal liegt dazu eine `.gz`-Datei mit 201.650 Bytes vor; ihr Anfang ließ sich als gzip lesen. Eine vollständige Integritätsprüfung oder Wiederherstellung wurde nicht durchgeführt. In der geprüften Historie und im lokalen Updraft-Verzeichnis wurden keine Dateiarchive für Plugins, Themes oder Uploads gefunden.

`/home/www/backup_storage/content` enthält eine kleine `backup.json`; dies belegt keine vollständige Hosting-Sicherung. IONOS beschreibt tägliche Hosting-Backups mit bis zu sieben Tagen Aufbewahrung (siehe Tarifabschnitt). Nachtrag vom 01.12.2026: Der Nutzer hat die Stage-Hosting-Backups geprüft und als in Ordnung bestätigt. Konkrete Sicherungszeitpunkte wurden durch Codex nicht eingesehen; ein tatsächlicher Wiederherstellungstest auf Stage wurde nicht ausdrücklich bestätigt. Insbesondere muss bei deaktiviertem WordPress-Cron der externe Auslöser für Backups und andere geplante Aufgaben geklärt werden.

Vor einer Migration offen:

1. Produktionssicherung und getestete Wiederherstellung über IONOS sind vom Nutzer bestätigt. Stage-Sicherungen und Wiederherstellungsweg gesondert berücksichtigen; die Sicherung vor der Medienmigration ist dokumentiert.
2. Hosting-Zeitplan bei deaktiviertem WordPress-Cron klären. Keine weitere allgemeine Tarifprüfung; Laufzeit-/Importgrenzen nur bei konkretem technischem Bedarf prüfen.
3. Administrativer Zugang ist laut Nutzer vorhanden. Stage bleibt laut Nutzer bis zur Umschaltung von der Suchmaschinenindexierung ausgenommen; zur Veröffentlichung die gezielte Suchmaschinenfreigabe prüfen. Ein gesonderter Zugriffsschutz ist davon unabhängig.
4. Builder-/Plugin-Strategie für Twenty Twenty-Five festlegen und anschließend kontrolliert umsetzen. Die Zeitzone hat der Nutzer inzwischen auf Amsterdam eingestellt.
5. Theme-Darstellung, mobile Ansicht, Inhalte und Funktionen im zugänglichen Ziel prüfen. Keine Formulare, Nachrichten oder Zahlungen wurden ausgelöst.

Die folgenden Abschnitte dokumentieren weiterhin ausschließlich die **Produktion als Migrationsquelle**, Stand 30. November 2026.

## Laufzeit und Datenbank

| Merkmal | Befund |
| --- | --- |
| WordPress | `7.1.5`, aus `wp-includes/version.php` und öffentlichem HTML |
| WordPress-Datenbankschema | `61833` laut Core-Datei |
| PHP-Mindestversion des installierten Core | `7.4` |
| PHP der öffentlichen Website | `8.3.37` laut HTTP-Header `X-Powered-By` |
| Webserver | `Apache` laut HTTP-Header |
| Datenbankserver | MySQL `5.7.42-log`, über Datenbankverbindung ermittelt |
| Datenbankhost | `db5000541550.hosting-data.io` |
| Datenbankname | `dbs519972` |
| Datenbankbenutzer | `dbu906615` |
| Tabellenpräfix | `OcyCTeDt` – ohne zusätzlichen Unterstrich |
| `DB_CHARSET` | `utf8` |
| `DB_COLLATE` | Leere Zeichenfolge |

Das Datenbankpasswort verbleibt in der serverseitigen `wp-config.php`. Der konfigurierte Zeichensatz ist hier dokumentiert; die tatsächlichen Zeichensätze sämtlicher Tabellen wurden nicht separat geprüft.

**CLI-Besonderheit:** Der unversionierte Aufruf `php -v` liefert PHP 4.4.9 und entspricht damit nicht der Web-Laufzeit. Für die lesende Datenbankinspektion wurde ausdrücklich `/usr/bin/php8.3-cli` verwendet. `/usr/bin/wp` ist vorhanden; WordPress wurde für diese Bestandsaufnahme nicht über WP-CLI gestartet.

## Website-Einstellungen

| Einstellung | Wert |
| --- | --- |
| Website-Titel | Theater ImPuls |
| `home` und `siteurl` | `https://theaterimpuls.de` |
| Sprache | `de_DE` |
| Zeitzone | `Europe/Berlin` |
| Permalink-Struktur | `/%postname%/` |
| Suchmaschinen-Sichtbarkeit | `blog_public = 1` |
| Öffentliche Benutzerregistrierung | Deaktiviert (`users_can_register = 0`) |
| Standardrolle neuer Benutzer | `subscriber` |
| Aktives Theme / Parent-Theme | `Impreza` / `Impreza`; kein separates Child-Theme ausgewählt |
| Upload-Pfad / Upload-URL | Keine abweichenden Werte in den geprüften Optionen; reguläres Verzeichnis `wp-content/uploads` |

Website-Beschreibung: „Theater ImPuls e.V. führt seit 1997 theaterpädagogische Projekte insbesondere mit sozial benachteiligten Kindern und Jugendlichen durch.“

## Theme und Plugins

Installiertes und aktives Theme: **Impreza 9.5.1**. Die Plugin-Aktivierung stammt aus der Datenbankoption `active_plugins`, die Versionsnummern aus den installierten Plugin-Dateien.

| Aktives Plugin | Version | Verzeichnis |
| --- | --- | --- |
| Advanced Custom Fields | 6.8.12 | `advanced-custom-fields` |
| Cookie Compliance / Cookie Notice | 3.1.21 | `cookie-notice` |
| Disable & Remove Google Fonts | 2.0.3 | `disable-remove-google-fonts` |
| WPBakery Page Builder | 9.1 | `js_composer` |
| Brevo | 3.3.6 | `mailin` |
| UpdraftPlus – Backup/Restore | 1.26.16 | `updraftplus` |
| UpSolution Core | 9.5.2 | `us-core` |
| Wordfence Security | 9.1.1 | `wordfence` |
| WP Twingle | 1.3 | `wp-twingle` |

Zusätzlich installiert, aber nicht in `active_plugins`: **Compromise Scanner for wp2shell 1.1.0** (`compromise-scanner-for-wp2shell`). Sein Vorhandensein allein belegt keinen Sicherheitsvorfall.

Must-use-Plugin: `1and1-subdomain.php`, **1&1 Product Subdomain 1.1.0**. Es setzt unter den Hosting-Produktdomains `apps-1and1.net` und `apps-1and1.com` die Suchmaschinen-Sichtbarkeit herab und behandelt dort die robots.txt-Regeln.

### Automatische Updates

In `auto_update_themes` ist `Impreza` eingetragen. Die Option `auto_update_plugins` enthält ACF, Akismet, Cookie Notice, Disable & Remove Google Fonts, Brevo, UpdraftPlus, UpSolution Core, Yoast SEO, WPBakery, Wordfence und Ultimate VC Addons. Einige dieser Einträge gehören nicht zu den aktuell vorgefundenen Plugins. WP Twingle ist nicht in dieser Liste enthalten.

Die Einträge dokumentieren die gespeicherte Auswahl. Erfolgreiche Update-Ausführung, Lizenzstatus und mögliche Filter durch Plugins wurden nicht geprüft.

## HTTPS, Cache und PHP-Konfiguration

- `FORCE_SSL_ADMIN = true` in `wp-config.php`.
- `WP_CACHE = false`; die Zeile trägt einen Kommentar von WP Rocket. Ein aktives WP-Rocket-Plugin wurde nicht gefunden.
- `wp-content/advanced-cache.php` ist vorhanden. Die Existenz der Datei belegt bei deaktiviertem `WP_CACHE` keinen aktiven Seiten-Cache.
- `.htaccess` enthält eine Weiterleitung von Port 80 auf HTTPS und WordPress-Rewrite-Regeln auf `/index.php`.
- Komprimierung wird über `mod_deflate` konfiguriert, sofern das Modul verfügbar ist.
- `mod_expires` konfiguriert überwiegend 28 Tage für statische Ressourcen und eine Stunde für HTML/Text/XML. Die tatsächliche Auslieferung sämtlicher Ressourcentypen wurde nicht geprüft.
- `.htaccess` enthält weiterhin `AddHandler x-mapp-php5.5 .php`. Dies weicht von der öffentlich gemeldeten PHP-Version 8.3.37 ab. Die effektive Handler-Zuordnung muss bei Änderungen im Hosting geprüft werden; aus der alten Zeile darf nicht auf PHP 5.5 als aktuelle Web-Laufzeit geschlossen werden.

Lokale `php.ini` im Produktionsverzeichnis:

| Direktive | Dateiwert | Umgerechnet |
| --- | --- | --- |
| `memory_limit` | `268435456` | 256 MiB |
| `post_max_size` | `67108864` | 64 MiB |
| `upload_max_filesize` | `67108864` | 64 MiB |
| `safe_mode` | `off` | Historische Direktive |

Diese Werte stammen aus der Datei; ihre effektive Übernahme durch die Web-Laufzeit wurde nicht über eine Diagnose-Seite geprüft.

## Sicherheit, Backups und geplante Aufgaben

Wordfence ist aktiv. `.user.ini` konfiguriert als `auto_prepend_file`:

```text
/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls2020/wordfence-waf.php
```

Die `.htaccess` enthält zusätzlich einen Zugriffsschutz für `.user.ini`. Die tatsächliche WAF-Ausführung wurde nicht separat getestet.

UpdraftPlus ist aktiv; seine Backup-Ziele und Zeitpläne wurden nicht geprüft. **Nachtrag vom 01.12.2026:** Der Nutzer bestätigt, dass die Produktion durch IONOS gesichert wird und die Wiederherstellung über IONOS-Tools möglich und getestet ist. Dieser bestätigte Wiederherstellungsweg besteht unabhängig von UpdraftPlus. Ein eigener Wiederherstellungstest durch Codex wurde nicht durchgeführt; konkrete Sicherungszeitpunkte wurden nicht eingesehen.

Bei der gezielten Suche in `wp-config.php` wurden keine expliziten Einträge für `WP_DEBUG`, `DISABLE_WP_CRON`, `DISALLOW_FILE_EDIT`, `DISALLOW_FILE_MODS`, `WP_AUTO_UPDATE_CORE`, `AUTOMATIC_UPDATER_DISABLED`, `MULTISITE`, `WP_HOME` oder `WP_SITEURL` gefunden. Daraus lassen sich mögliche Laufzeitänderungen durch andere Dateien oder Plugins nicht ausschließen. Die Abfrage der Benutzer-Crontab lieferte keine Einträge; ein vollständiger Nachweis über Hosting-Zeitpläne liegt nicht vor.

## Abgrenzung zur älteren Installation

| Merkmal | Ältere Installation |
| --- | --- |
| Verzeichnis | `/homepages/3/d66096949/htdocs/clickandbuilds/TheaterImPuls` |
| WordPress | 5.4.4 |
| Datenbankhost | `db759531278.hosting-data.io` |
| Datenbankname | `db759531278` |
| Datenbankbenutzer | `dbo759531278` |
| Datenbankserver | `11.8.10-MariaDB-log` |
| Tabellenpräfix | `OcyCTeDt` |
| Gespeicherte Website-URL | Ebenfalls `https://theaterimpuls.de` |

## Produktionsfarben für die technische Plattform

Lesend geprüft am **1. Dezember 2026** in der Quelle `TheaterImPuls2020`, Datenbank `dbs519972`: aktuelle Option `usof_options_Impreza`, gespeicherte Palette `usof_color_palette_Impreza` und öffentlich ausgelieferte Inline-Styles auf https://theaterimpuls.de/. Datenbankzugriffe erfolgten als SELECT in einer READ-ONLY-Transaktion ohne WordPress-Bootstrap. Die zusätzlich vorhandene Backup-Option wurde nicht als aktueller Farbstand verwendet.

Die folgenden Werte sind technische Bestandsfarben, keine gesondert freigegebene CI-Spezifikation. Theme-Einstellungen und öffentlich ausgelieferte Farbvariablen stimmen für die globale Palette überein. Lokale Elementstile können diese Werte überschreiben. Keine Farben auf Quelle oder Stage geändert.

### Globale Palette

| Farbe | HEX | RGB | Verwendung in der Produktion |
| --- | --- | --- | --- |
| Hellblau | `#83C2DF` | 131, 194, 223 | Primärfarbe, Links, Menü-Akzente, Dropdown-Hintergrund, Fokusmarkierung; zusätzlich als Footer-Hintergrund konfiguriert |
| Dunkelblau | `#428BAD` | 66, 139, 173 | Sekundärfarbe, Link-Hover, aktiver Dropdown-Eintrag |
| Dunkelgrau | `#333333` | 51, 51, 51 | Überschriften, Fließtext, Header-Text; Subfooter-Hintergrund |
| Mittelgrau | `#999999` | 153, 153, 153 | Zurückgenommener Text, konfigurierter Subfooter-Text |
| Hellgrau für Linien | `#E5E5E5` | 229, 229, 229 | Inhalts-/Formularrahmen, Footer-Rahmen, Subfooter-Links |
| Hellgrau für Flächen | `#F2F2F2` | 242, 242, 242 | Alternative Inhaltsflächen und Formularfelder |
| Weiß | `#FFFFFF` | 255, 255, 255 | Hauptinhalt, mittlerer Header, invertierte Texte |

Die gespeicherte Palette enthält diese sieben unterschiedlichen Farben; `#333333` steht dort zweimal, für Überschriften und Text.

### Header und Navigation

| Element / Zustand | Hintergrund | Text / Akzent |
| --- | --- | --- |
| Mittlerer Header | `#FFFFFF` | `#333333`, Hover `#83C2DF` |
| Oberer Header laut Farbvariablen | `#F5F5F5` | `#718590`, Hover `#83C2DF` |
| Unterer Header laut Theme-Optionen | `#F5F5F5` | `#718590`, Hover `#83C2DF`; auf der Startseite nicht als eigene Farbvariablen nachgewiesen |
| Transparenter Header | `transparent` | `#FFFFFF` auch bei Hover |
| Transparenter oberer Header | `rgba(0,0,0,0.2)` | `rgba(255,255,255,0.66)`, Hover Weiß |
| Hauptmenü Hover | `#83C2DF` | `#FFFFFF` |
| Aktiver Hauptmenüpunkt | `transparent` | `#83C2DF` |
| Dropdown normal | `#83C2DF` | `#FFFFFF` |
| Dropdown Hover / Fokus | `#FFFFFF` | `#83C2DF` |
| Aktiver Dropdown-Eintrag | `#428BAD` | `#FFFFFF` |

Zusätzlich konfiguriert: aktiver Text im transparenten Menü `#E3F6FF`; Menübutton Hellblau/Weiß mit dunkelblauem Hover; Suche Weiß/Hellblau. Dies belegt die gespeicherte Konfiguration, nicht die Sichtbarkeit jeder Header-Variante.

### Footer und lokale Überschreibungen

| Farbschema | Hintergrund / alternative Fläche | Rahmen | Text | Links / Hover |
| --- | --- | --- | --- | --- |
| Footer, konfiguriert | `#83C2DF` / `#F2F2F2` | `#E5E5E5` | `#718590` | `#83C2DF` / `#428BAD` |
| Subfooter, konfiguriert | `#333333` / `#292929` | `#444444` | `#999999` | `#E5E5E5` / `#83C2DF` |

Auf der öffentlichen Startseite verwendet die Footer-Section die Klasse `color_footer-bottom` (Subfooter-Schema). Die zusätzliche Regel `.us_custom_6df4bc3a{color:#ffffff!important}` setzt ihre Textfarbe auf Weiß; außerdem sind einzelne weiße Inline-Texte vorhanden. Deshalb den konfigurierten hellblauen Footer nicht pauschal als tatsächlich sichtbaren Hintergrund aller Footer-Bereiche übernehmen. Eine Prüfung berechneter Browserstile für sämtliche Unterelemente wurde nicht durchgeführt. Eigene Footer-Überschriftenfarben sind in den Optionen leer und damit nicht separat festgelegt.

### Weitere Flächen und Effekte

- Äußerer Seitenhintergrund laut Theme-Option: `#EEEEEE`.
- Alternative Inhaltsrahmen: `#DDDDDD`.
- Obere Headerfläche / Browser-Toolbar: `#F5F5F5`; ergänzender Textton `#718590`.
- Inhalts-Overlay: `rgba(0,0,0,0.75)`.
- Abgeschwächte Primärfarbe im öffentlichen CSS: `rgba(131,194,223,0.15)`.
- Formularfelder: Fläche `#F2F2F2`, Text `#333333`, Rahmen `#E5E5E5`, Fokus-Schatten `#83C2DF`, normaler Schatten `rgba(0,0,0,0.08)`.
- Zurück-nach-oben-Farbe laut Option: `rgba(0,0,0,0.3)`; Button-Schatten `rgba(0,0,0,0.2)`.
- Lokale Startseitenregeln verwenden ebenfalls Hellblau als Fläche und für `.startseitenlinie`, Dunkelblau als Text sowie Weiß, Dunkelgrau und Schwarz (`#000000`) in Inline-Texten.

### Zusätzlich hinterlegte Button-Stile

Die Zuordnung erfolgt nach den öffentlich ausgelieferten CSS-Klassen, nicht nach den Array-Positionen der Theme-Optionen.

| CSS-Stil | Hintergrund | Text | Hover-Hintergrund | Hover-Text |
| --- | --- | --- | --- | --- |
| `us-btn-style_1` | Pink `#E95095` | `#FFFFFF` | Violett `#7049BA` | `#FFFFFF` |
| Zweiter konfigurierter Button-Stil | `#E8E8E8` | `#333333` | `rgba(0,0,0,0.05)` | `#333333` |
| `us-btn-style_3` und `us-btn-style_5` | Orange `#F4A641` | `#FFFFFF` | `#FFFFFF` | Bordeaux `#921245` |
| `us-btn-style_4` | `#FFFFFF` | Bordeaux `#921245` | `#FFFFFF` | Bordeaux `#921245` |
| `us-btn-style_6` | Sekundärfarbe `#428BAD` | `#FFFFFF` | Kein eigener Wert in der Option | Sekundärfarbe `#428BAD`, Hover-Rahmen ebenfalls Dunkelblau |

Zusätzlich definiert das ausgelieferte CSS `.button` mit Orange `#F4A641` und weißem Text. Auf der geprüften Startseite wurden keine `a`-, `button`- oder `input`-Elemente mit den genannten Button-Klassen festgestellt. Die Definitionen allein belegen daher keine aktuell sichtbare Verwendung dieser Zusatzfarben auf der Startseite. Andere Seiten und Formularzustände wurden hierfür nicht vollständig geprüft. Social-Media-Markenfarben und allgemeine Plugin-/Theme-Standardfarben gehören nicht automatisch zur TIP-Palette.

### Verwendung für Twenty Twenty-Five

Für die weitere technische Planung stehen die sieben globalen Farben mit ihren bisherigen Rollen zur Verfügung. Header-/Footer- und Button-Sonderfarben sind separat dokumentiert. Eine Übernahme in die globale WordPress-Palette, Templates oder Template-Teile ist noch nicht erfolgt; die konkrete Zuordnung zu Twenty Twenty-Five bleibt ein Umsetzungsschritt. Die Bestandsaufnahme umfasst keine individuelle Seitengestaltung und keine vollständige Kontrastprüfung.

## Hinweise für den Relaunch

1. Für Export und Migration die Installation `TheaterImPuls2020` und die Datenbank `dbs519972` verwenden; die Domainzuordnung vor einer Umschaltung im Hostingportal abschließend kontrollieren.
2. Abhängigkeiten von Impreza, UpSolution Core, WPBakery und ACF bei der Inhaltsmigration berücksichtigen. Brevo und Twingle als externe Integrationen gesondert prüfen, ohne Zugangsdaten in diese Dokumentation zu übernehmen.
3. Backup und Wiederherstellung vor Änderungen prüfen. Die Existenz eines Backup-Plugins genügt als Nachweis nicht.
4. Bei einem Verzeichniswechsel den absoluten Wordfence-WAF-Pfad berücksichtigen. Alte PHP-Handler- und Cache-Konfiguration erst nach Prüfung der Hostingwirkung bereinigen.
5. Die ältere Installation erst nach Klärung ihrer Verwendung und einer Sicherung archivieren oder entfernen.

## Quellen und Grenzen

Primärquellen: lokale SSH-Konfiguration; serverseitige `wp-config.php`, `wp-includes/version.php`, `.htaccess`, `.user.ini`, `php.ini`, Theme- und Plugin-Header; ausgewählte WordPress-Optionen direkt per SQL; Datenbankserver-Version aus der Verbindung; HTTP-Header und HTML von https://theaterimpuls.de/.

Die Dokumentation ist eine technische Bestandsaufnahme, kein vollständiges Sicherheits-, Integritäts- oder Update-Audit. Benutzerlisten, personenbezogene Inhalte, API-Schlüssel, SMTP-Zugangsdaten und vollständige Optionsbestände wurden nicht ausgelesen.
