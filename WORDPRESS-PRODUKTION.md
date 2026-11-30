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

UpdraftPlus ist aktiv. Backup-Ziele, Zeitpläne, letzte erfolgreiche Sicherung und Wiederherstellbarkeit wurden nicht geprüft. Vor einem Relaunch ist daher eine verifizierte Sicherung von Dateien und Datenbank erforderlich.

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

## Hinweise für den Relaunch

1. Für Export und Migration die Installation `TheaterImPuls2020` und die Datenbank `dbs519972` verwenden; die Domainzuordnung vor einer Umschaltung im Hostingportal abschließend kontrollieren.
2. Abhängigkeiten von Impreza, UpSolution Core, WPBakery und ACF bei der Inhaltsmigration berücksichtigen. Brevo und Twingle als externe Integrationen gesondert prüfen, ohne Zugangsdaten in diese Dokumentation zu übernehmen.
3. Backup und Wiederherstellung vor Änderungen prüfen. Die Existenz eines Backup-Plugins genügt als Nachweis nicht.
4. Bei einem Verzeichniswechsel den absoluten Wordfence-WAF-Pfad berücksichtigen. Alte PHP-Handler- und Cache-Konfiguration erst nach Prüfung der Hostingwirkung bereinigen.
5. Die ältere Installation erst nach Klärung ihrer Verwendung und einer Sicherung archivieren oder entfernen.

## Quellen und Grenzen

Primärquellen: lokale SSH-Konfiguration; serverseitige `wp-config.php`, `wp-includes/version.php`, `.htaccess`, `.user.ini`, `php.ini`, Theme- und Plugin-Header; ausgewählte WordPress-Optionen direkt per SQL; Datenbankserver-Version aus der Verbindung; HTTP-Header und HTML von https://theaterimpuls.de/.

Die Dokumentation ist eine technische Bestandsaufnahme, kein vollständiges Sicherheits-, Integritäts- oder Update-Audit. Benutzerlisten, personenbezogene Inhalte, API-Schlüssel, SMTP-Zugangsdaten und vollständige Optionsbestände wurden nicht ausgelesen.
