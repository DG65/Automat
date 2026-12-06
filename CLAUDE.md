# CLAUDE.md — Automat (DG65-Toolkit)

Konventionen: `/Users/dietmar/Nextcloud/Claude/TOOLKIT.md` und `SUITE.md` (Formular-Optik, Store-Review-Checkliste,
Stolpersteine). Kickoff mit Recherche (Symcon-Ökosystem + 11 andere Systeme): `/Users/dietmar/Nextcloud/Claude/Automat-Kickoff.md`.

- Anzeigename „DG65-Toolkit Automat" (Bindestrich, Dietmar 13.10.2026), Store-Name „Automat". Technischer Name
  Klasse `Automat`, Präfix `AUTOMAT`, Repo `DG65/Automat` — eingefroren, sobald eine Instanz läuft.
- Entscheidungen ausschließlich in `Automat/AUTOMATLogik.php` (reine Funktionen, ohne IPS); Typen und Felder in
  `AUTOMATKatalog.php`; Erkennung in `AUTOMATErkennung.php`. `module.php` sammelt Werte, schaltet, meldet, zeigt an.
  Klassen tragen den Präfix AUTOMAT (globale Klassennamen kollidieren sonst zwischen Modulen).
- Neuer Typ: Katalog (Felder mit eindeutigem Kürzel, z. B. `zl_`), Logik (`step()`-Zweig), Prüfstand-Block.
  Dialogfelder dürfen weder untereinander noch mit Formularnamen kollidieren — der Prüfstand prüft das.
- Echo-Erkennung (`Sent`/`consumeEcho`) ist der Kern von „Handbedienung hat Vorrang": jeder Schaltbefehl geht über
  `switchVariable()`. Prüfstand C2 enthält den Fall, der ohne Echo-Erkennung kaputt geht (Vorwarnung).
- Formular: Liste mit `loadValuesFromConfiguration:false` und eingespeisten Werten; Bearbeiten-Dialog als PHP-Code
  (`AUTOMAT_UIEditForm`), im Dialog NUR die eigene Art (ab 0.1.36 — alle 20 Arten zusammen ließen die Konsole beim Speichern hängen, weil Symcon jedes Dialogfeld in die Zeile schreibt); neue Zeilen über „+“ wählen erst die Art. „Übernehmen"-Buttons schreiben nur per
  `UpdateFormField` in die offene Liste (Store-Regel 1). Ob die Liste im `onClick` als `foreach`-fähige Zeilen
  ankommt, ist live geprüft (02.12.2026, Testinstanz #38186, 0.3.1): zwei „Entdecken“-Vorschläge per
  `UpdateFormField('Automations','values',…)` übernommen, „Änderungen übernehmen“ → beide Zeilen vollständig gespeichert
  (anders als SUITE-Regel 3 bei Prognose/Verschattung). `insertRow()` fällt sonst auf den gespeicherten Stand zurück.
- „Neu bis Version" erst ab der ersten veröffentlichten Version (`NEWS_VERSIONS` bleibt bis dahin leer).
- Logging nur `$this->LogMessage`, nie `IPS_LogMessage`; Datum sichtbar TT.MM.JJJJ; keine `±86400`-Rechnung.
- Vor jedem Commit: `php .tools/test-automat.php`, `php .tools/check-standalone.php`, `php -l`.
- Branches: `beta` (Store-Beta) und ab 0.2.0 `main` (Store-Stable, Dietmar 04.11.2026). Kein `IPS_SetProperty`/`IPS_ApplyChanges`
  im Modul (Prüfstand prüft das); Objekt-Eigenschaften eigener Variablen (versteckt, Position) nur beim Anlegen vorgeben.
- Nicht live geprüft (Stand 0.1.0): alles. Insbesondere: Dialog mit Typwechsel per `UpdateFormField`, `$Automations`
  im onClick, Echo-Laufzeiten echter Aktoren (Z-Wave), Push-Zustellung, Kachel in der echten Visualisierung.
- Ab 0.1.31: Alarm, Rollladen, Standby, Lüften, Heizung nach Hausmodus, Taster, Aufwachlicht sind nur am Prüfstand
  getestet — Dietmar hat diese Geräte nicht. Rückmeldungen anderer Nutzer ernst nehmen und zuerst am Prüfstand nachbauen.
- Ab 0.1.35 ebenfalls nur am Prüfstand: Gehen-Check, Türklingel, Sommer-Lüften, Ausfall-Wächter, Zeitschaltuhr,
  Duplizieren, Probelauf, Feiertage, Statistik. (Gewohnheitsvorschläge aus dem Archiv ab 0.4.3 entfernt — schalteten am Median aus.)
- Ab 0.1.47 (vollständige Prüfung 17.10.2026):
  - `process()` rechnet und speichert unter einer Sperre (`lockEnter`/`lockLeave`) und schaltet erst danach. Nie eine Sperre halten, während `RequestAction` läuft, denn die Gerätemeldung kommt wieder hier an.
  - `Sent` ist eine Liste je Variable. Zwischenwerte gelten als eigenes Echo.
  - `VM_UPDATE` ohne Wertänderung wird bei Ausgängen ignoriert.
  - Kontakt-Richtung je Sensor über `ctx['inv']`.
  - `cleanupChanged()` gibt beim Abschalten, Löschen, Probelauf oder Umbau frei.
  - Neue Arten, die etwas festhalten (Sollwerte), brauchen einen Zweig in `AUTOMATLogik::cleanup()`.
  - Der Prüfstand bildet Gerätemeldungen mit `geändert`/`alter Wert` nach (`fire()`, `PENDING`).
- Ab 0.2.0 zweisprachig: nutzersichtbare Texte nur als englischer Quelltext über `AUTOMATText::t('… %s', $x)`, die deutsche
  Fassung in `.tools/locale-teile/<teil>.json`, danach `php .tools/locale-bauen.php` (erzeugt `Automat/locale.json`, nie von Hand
  bearbeiten). Katalog-Konstanten bleiben englisch, angezeigt über `modes()/categories()/roles()/types()/tr()`. Prüfblock E
  (`.tools/test-englisch.inc.php`) findet fehlende Übersetzungen, falsche Platzhalter und deutsche Reste auf Englisch.
  Erkennungsmuster für Gerätenamen bleiben deutsch (beschreiben die Objekte des Nutzers).
- Ab 0.3.0: Rollladen liest `VSCH_GetState` (Vertrag shading ≥ 1.1) und überlässt beschattete Behänge der Verschattung
  (`ctx['shading']`, `st['held']`, Nachholen bis zum Schließen); `AUTOMAT_GetShutters` = Vertrag „shutters“ 1.1 (SUITE.md, ab 0.3.1 `lastCommand` aus `st['last']`; `st['nores']` = keine Rückmeldung).
  Eigene Variablen nur mit Darstellungen (`presMode/presSwitch/presPresence`), keine neuen Profile; Typ-Name über
  locale-bauen.php (`'Automat' => 'DG65-Toolkit Automat'`).
- Ab 0.4.0: Einrichtungsassistent (`AUTOMATAssistent.php`, Trait, nur ab Symcon 9.1, Mindestversion 9.0) schreibt NIE die Liste:
  Entwurf `WizardDraft` → Knopf `WizardApplyBtn` → `insertRows()` in die offene Liste. Seiten haben feste Feldnamen (40 Plätze
  je Art), Prüfstand W prüft Regel 6/7 (nur eigene Felder, Parameterzahl). `AUTOMATErkennung::uncovered()` entscheidet, was
  als angelegt gilt (auch Zeilen anderer Automat-Instanzen). Nicht live geprüft: der ganze Assistent in der Konsole.
- Ab 0.4.1: Formular-Optik nach SUITE.md — Eingabefeld-Beschriftung höchstens 40 Zeichen, Erklärung als `<Feld>Hint`-Label direkt
  darunter. Lange Katalogtexte über `AUTOMATKatalog::SHORT_CAPTIONS` (alter Text → `h`). Prüfstand X misst Formular, alle Dialoge
  und Assistentenseiten in DE und EN — neue Felder gleich kurz anlegen.
- Ab 0.4.2: jede automatische Verbindung hat eine Statuszeile im Formular (`shadingStatusLine`, `airplayStatusLine`, dazu
  RoomSource/PresenceSource); neue Partner-Anbindungen bekommen ebenso eine (✅ 🔗 grün / ⚠️ / ℹ️), Prüfblock Y.
- Ab 0.4.4: Push-Fehlschläge zählt `notePush()` (Attribut `PushFail`, Statuszeile `PushStatus`); Alarme (`$urgent`) weichen bei
  gescheitertem Push auf alle Nicht-Push-Wege aus (`AUTOMATLogik::alarmFallbackWays`). Prüfblock P. Automat-Verbrauch am Limit
  06.12.: 23 Meldungen in 30 Tagen — nicht der Verursacher.
