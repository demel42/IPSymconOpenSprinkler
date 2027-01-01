# Versions-Historie

- 2.0.3 @ 01.01.2027 13:36
  - update submodule CommonStubs
    - nur noch IPSModuleStrict
    - Fix: Maskierung in Debug-Ausgaben

- 2.0.2 @ 31.12.2026 18:27
  - Fix: Referenzen (Skripte, Wasserzähler, Variablen der Listen) gingen beim Öffnen der Konfiguration verloren
  - Fix: Sensorwerte werden nur in vorhandene Variablen geschrieben
  - interne Änderungen
    - Vorgaben für Objekt-Auswahlfelder `OBJECTID_INVALID` statt `0`
  - update submodule CommonStubs
    - Konstanten `OBJECTID_INVALID`/`OBJECTID_MIN`/`OBJECTID_MAX`, Stand der Umstellung in `Migrate()`
    - Übersetzung: Schaltfläche „Update abschließen“

- 2.0.1 @ 23.12.2026 15:43
  - Neu: Passwort im Formular verdeckt, mit _einblenden_ lesbar
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ nur noch im Panel „Protokollierung und Debug“
  - Änderung: Listen der Bewässerungskreise, Sensoren und Programme 5 bis 20 Zeilen hoch (scrollen)
  - interne Änderungen
    - `curl_close()` entfernt (ohne Wirkung seit PHP 8.0)
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON), doppelte Einträge entfernt
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 20.12.2026 13:16
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)
    - Fix: Datenfluss mit sehr großen Datenpaketen; Abbruch beim Empfang ungültiger Daten

- 1.14 @ 18.12.2026 11:16
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“ (Geheimnisse im Debug anzeigen), Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Mindestversion Symcon 8.0
  - update submodule CommonStubs
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit, Dauer, Datenrate
    - AdjustAction() stellt die Darstellung passend zur Aktion um
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.13.5 @ 15.12.2026 14:20
  - Änderung: bei gewählten Darstellungen werden keine Variablenprofile mehr angelegt und die Profile der Instanz (Auswahl der Kreise/Programme, Aktionen) nicht mehr gepflegt; vorhandene Profile bleiben erhalten
  - Neu: bei Darstellungen im Experten-Bereich „Nicht mehr benutzte Variablenprofile löschen“ (mit Rückfrage) statt „Variablenprofile erneut einrichten“
  - update submodule CommonStubs
    - Schaltfläche „Variablenprofile erneut einrichten“ bzw. „nicht mehr benutzte löschen“ (`DeleteVarProfiles()`)
    - fehlendes Profil beim Rückfall auf Variablenprofile nachlegen

- 1.13.4 @ 15.12.2026 13:09
  - Änderung: bei gewählten Darstellungen erhalten auch die Variablen mit Standardprofilen eine Darstellung (Schalter, Zeitpunkte, Übersichten); Farben als Hintergrundfarbe wie im Profil; Voreinstellung bei neu angelegten Instanzen: Darstellungen
  - update submodule CommonStubs
    - `IsNewInstance()`; Darstellungen bei neuen Instanzen voreingestellt
    - Farben als Hintergrundfarbe wie im Profil
    - Zuordnung der Standardprofile zu Darstellungen (`StandardProfile2Presentation()`)
    - `ApiCallCollect()`: wechselnde Zahlen im Fehlertext von curl vereinheitlicht

- 1.13.3 @ 14.12.2026 11:25
  - Änderung: „freier Arbeitsspeicher“ und „freier Speicherplatz“ (Darstellung) abgestuft in KB, MB bzw. GB

- 1.13.2 @ 13.12.2026 15:51
  - Änderung: Variablen, die eine Aktion haben können, behalten ihre bedienbare Darstellung, auch wenn die Aktion gerade abgeschaltet ist (die Kachel zeigt dann nur den Wert); betrifft „Manueller Start eines Kreises“ und dessen Laufzeit, „Schwellenwert der Überwachung des Wasserdurchfluss“ und „Bewässerungsniveau“
  - update submodule CommonStubs
    - Aufzählung: Profil-Suffix an den Texten

- 1.13.1 @ 13.12.2026 15:25
  - Neu: Darstellungen auch für Bewässerungskreis- und Programm-Auswahl (Aufzählung mit den Namen, zur Laufzeit nachgeführt) sowie für „Pause der Warteschlange ausführen“ und „Manueller Start eines Kreises“ (Aufzählung mit beiden Optionen Setzen/Löschen bzw. Start/Stop)
  - Neu: Darstellungen auch für Variablen mit eigenen Variablenprofilen ohne Werte-Zuordnungen: Wertanzeige mit Einheit/Nachkommastellen, Eingaben von Stunden/Minuten/Sekunden als Schieberegler bzw. Werteingabe; Zeitdauern in Sekunden als _Dauer_ (h:mm:ss)
  - Fix: „Pause der Warteschlange setzen“ hob eine bereits laufende Pause auf
  - Fix: lehnt der Controller einen Befehl ab (z. B. Start eines deaktivierten Kreises), blieb die Instanz im Fehlerstatus hängen; jetzt nur eine Warnung im Log
  - Fix: Darstellung von „Bewässerungslevel“ wurde bei Änderung der Wettermethode nicht nachgeführt
  - Änderung: ist der gewählte Kreis deaktiviert, sind „Manueller Start“ und die Laufzeit-Eingabe nicht bedienbar
  - update submodule CommonStubs
    - `GetVarProfileDef()`, `UpdateVariablePresentation()`, `RefreshVariablePresentation()`, `VarProfile2SimplePresentation()`

- 1.13 @ 13.12.2026 14:08
  - Neu: Darstellungen statt Variablenprofilen (ab Symcon 9.0), wählbar per Instanz-Eigenschaft (Standard: Variablenprofile); betrifft Variablen mit eigenen Variablenprofilen mit Werte-Zuordnungen
  - interne Änderungen: Definition der Variablenprofile in ModuleVarProfile()
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen: `RegisterPresentationProperty()`, `UsePresentation()`, `GetPresentationFormItem()`, `CommonMaintainVariable()`, `VarProfile2Presentation()`
    - Darstellungen: Platzhalter in Zuordnungen (Wertanzeige bzw. Schieberegler mit Intervallen)

- 1.12 @ 07.12.2026 12:20
  - Änderung: Geheimnisse (Passwort-Hash, Token, Passwörter und Keys aus den Controller-Einstellungen) werden im Debug maskiert; im Panel „Information“ lassen sie sich für eine begrenzte Zeit einblenden
  - Fix: Schreibfehler in der Dokumentation
  - update submodule CommonStubs
    - MaskSecrets(), optional unmaskierte Ausgabe im Panel „Information“
    - GetOAuthState(), CheckOAuthState(), ClearOAuthState(), UnregisterOAuth()
    - Fix UnregisterHook()

- 1.11.1 @ 30.11.2026 19:35
  - Neu: bei Remote-Stationen (OTC) wird die Station auf dem Zielgerät angezeigt
  - Fix: Fehlermeldung beim Schreiben der Backup-Datei nutzte eine undefinierte Variable

- 1.11 @ 30.11.2026 18:41
  - Neu: Benachrichtigung, wenn ein Bewässerungskreis mindestens eine Minute lief, aber kein Wasserverbrauch gemessen wurde (nur bei Wasseruhr oder einem vom Kreis nicht ignorierten Durchflusssensor)
  - Fix: Timer wurden beim Systemstart auch bei deaktivierter Instanz gestartet; der Backup-Timer wird beim Deaktivieren jetzt ebenfalls gestoppt
  - Fix: bei Remote-Stationen (IP) wurde die eigene statt der entfernten Stationsnummer angezeigt
  - Fix: Backup-Dateien enthalten JSON und haben jetzt die Endung _.json_ (statt _.csv_); alte _.csv_-Backups werden weiterhin aufgeräumt
  - Änderung: Ja/Nein-Variablen verwenden das Standard-Profil _~Switch_, das Profil _OpenSprinkler.YesNo_ entfällt
  - Änderung: „Station“ heißt in den deutschen Texten jetzt „Bewässerungskreis“
  - Fix: Tippfehler in den (englischen) Texten zum Wetter-Status
  - Beispielskript _docs/sendNotification.php_ um den Meldungstyp _usage_ ergänzt
  - interne Änderungen
    - zusätzliche Debug-Ausgaben (Grund bei Wetter-Fehlern, Daten spezieller Stationen, MQTT-Filter)
    - GitHub-Action (Style-Check) entfernt
  - Versions-Historie aus README.md nach CHANGELOG.md verschoben
  - update submodule CommonStubs
    - Fix: _GetArrayElem()_ lieferte bei nicht gefundenem Pfad nicht in allen Fällen den Default-Wert
    - GitHub-Action und Submodul .style entfernt

- 1.10 @ 07.07.2026 15:19
  - Neu: optionales zyklisches Backup der Opensprinkler-Konfiguration
  - Neu: optionaler Empfang von analogen Sensorwerten per MQTT

- 1.9 @ 16.05.2026 12:53
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.8 @ 18.04.2026 17:13
  - Verbesserung: optionale Variablen für den verfügbaren Arbeitsspeicher und Speicherplatz
  - Ergänzung: Unterstützung für die Hardware-Version 4.0
  - Fix: Beachten des Schalters "verwende" bei der Erzeugung von Nachrichten zur Wertübertragung an der Controller

- 1.7 @ 31.03.2026 08:42
  - Verbesserung: Prüfen, ob bei dem Empfang von MQTT der Basis-Topic zu der Instanz passt
  - Verbesserung: nur dann eine Nachricht zur Werte-Übertragung per MQTT erzeugen, wenn ein Topic sowie entsprechende Variablen konfiguriert sind

- 1.6 @ 29.03.2026 15:18
  - Fix: Unterschied zwischen fehlerhaften json-Daten und leerem Array beachten
  - Neu: Ausgabe des Memory-Verbrauchs des OpenSprinkler-Controller im Instanz-Debug

- 1.5 @ 28.03.2026 10:00
  - Fix: Angabe zum "vendor" fehlte
  - Änderung: Daten vom OpenSprinkler kommen nun UTF8-kodiert
  - Änderung: Variablen StationInfo, StationRunning, StationLast und ProgramInfo, ProgrammRunning, ProgramLast sind nun keine ~TextBox sondern ohne Variablenprofil
  - Fix: Anpassung für IPS 9
  - Fix: interne Änderung
  - update submodule CommonStubs

- 1.4 @ 18.08.2025 18:31
  - Neu: Angabe von Dauern (Unterbrechung, Pause, Laufzeit) kann nun optional alternativ als Zeichenkette angegeben werden

- 1.3.1 @ 14.08.2025 11:07
  - Fix: Typo in Beispiel-Script docs/notify.php

- 1.3 @ 09.07.2025 12:55
  - Neu: internes Log incl. Abruffunktion GetLogs()
  - Neu: testhalber Abruf und Auswertung vom Log des OpenSprinkler-Controllers; Ausgabe im Debug
  - Neu: Rundung von Wasserdurchfluß und Wasserverbrauch
  - Neu: Zusammenfassung der Bewässerung für das ganze System mit Auswahl von Gruppierung und Anzahl Tagen und pro Bewässerungskreis
  - Verbesserung: vervollständigte Auswertung von MQTT 'station/#' mit Berücksichtigung des externen Wasserzählers  und Erzeugung des internen Log-Eintrags.
  - Verbesserung: die MQTT-Nachrichten (insbesondere auch 'station/#') kommen nicht in der Reihenfolge des realen Ablaufs, das wird nun abgefangen
  - Verbesserung: README überarbeitet
  - Fix: diverse Anpassungen und Korrekturen

- 1.2 @ 13.04.2025 17:17
  - Neu: externe Wasseruhr zur Ermittlung des Wasserverbrauchs
  - Neu: Script zur Ausgabe von Warnungen (derzeit Strömungsmenge und Monitoring (Bestandteil des Software-Erweiterung des OpenSprinklerShop)
  - Fix: diverse Anpassungen und Korrekturen

- 1.1 @ 23.03.2025 15:07
  - Fix: Änderung in der API: der Abruf "je" liefert einen Leerstring, denn keine special-stations definiert sind
  - Fix: fehlende Übersetzung
  - Fix: Schreibfehler

- 1.0 @ 02.01.2025 13:48
  - Initiale Version
