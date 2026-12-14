# Changelog

## 0.4.5 (Build 76) — 14.12.2026

- Lehnt ein Gerät einen Schaltbefehl mit einer Warnung ab (z. B. Matter-Thermostate unter Symcon 10.0: „Error::ConstraintError“, Dietmar 14.12.2026), fängt Automat die Warnung ab: statt einer nackten PHP-Warnung ohne Gerätenamen steht im Meldungsprotokoll eine Warnung „Schalten fehlgeschlagen: <Gerät> → <Wert> (<Grund>)“. Fehler gelten als Fehlschlag, auch wenn die Aktion „Erfolg“ meldet; bloße Hinweise bleiben Erfolg (nur Debug). Prüfblock Q. Ein Ausweichwert wurde bewusst nicht gebaut: dasselbe TRV nahm 11,5–14,5 °C über HomeKit an, die Ablehnung liegt an der Symcon-Instanz.

## 0.4.4 (Build 75) — 07.12.2026

- Alarm (Wasser/Rauch): Kommt der Push nicht an (z. B. Push-Limit der Notification Control erreicht), geht die Meldung zusätzlich über alle anderen eingerichteten Wege (E-Mail, Durchsage, Skript), auch wenn der Alarm sie nicht gewählt hat. Im Protokoll steht, worüber ausgewichen wurde (Hinweis Dashboard-Sitzung 06.12.2026: Limit 250 auf Privat erreicht).
- Neue Statuszeile unter „🔔 Meldungen“: wie viele Pushes seit wann fehlgeschlagen sind, mit Hinweis auf das Push-Limit; verschwindet, sobald wieder ein Push durchkommt. Die Warnung im Meldungsprotokoll nennt jetzt auch den Grund. Prüfblock P.

## 0.4.3 (Build 74) — 03.12.2026

- Gewohnheitsvorschläge entfernt (Zeitschaltuhr „Licht … aus (Gewohnheit)“ aus dem Archiv): Sie schalteten zur üblichen Uhrzeit (Median) aus, also an jedem zweiten Abend Licht, das noch gebraucht wurde; vergessenes Licht stellt ein Bewegungs-/Abwesenheits-Automatismus sicherer aus (Dietmar 03.12.2026). Bereits angelegte Zeilen bleiben unverändert. Entdecken liest dafür kein Archiv mehr.
- Einrichtungsassistent: unter jedem Vorschlag steht jetzt die Begründung (welche Geräte, welche Werte) statt nur des Titels.
- Einrichtungsassistent: Eine Art-Seite hat nur noch so viele Plätze, wie es Vorschläge gibt. Die unsichtbaren Plätze hatten in der Konsole einen großen Leerraum vor den Einstellungen erzeugt.
- Statuszeile Verschattung ohne Rollladen-Automatismus: statt „0 von 0 Behängen“ der Hinweis, dass hier noch nichts abzustimmen ist (live 03.12.2026, Testinstanz #38186).
- Feedback-Hinweis im einheitlichen Wortlaut (SUITE.md Formular-Optik Punkt 4, Dietmar 02.12.2026, Hinweis EMS): Titel „💬  Feedback im Symcon-Forum“, ein Satz (Stable-Fassung), zwei Knöpfe ohne Emoji; Repository-Knopf ins Doku-Panel. Prüfstand 846 (Block Z).

## 0.4.2 (Build 73) — 02.12.2026

- Veröffentlichungs-Checkliste des EMS (02.12.2026) gegen SUITE.md geprüft; Lücke „Statuszeile je automatischer Verbindung“ geschlossen (Dietmar „Ja“): `shadingStatusLine()` (NRG-Stack Verschattung: ✅ 🔗 bekannte/beschattete Behänge, ⚠️ ohne Vertrag shading 1.1, ℹ️ nicht installiert, nur mit Rollladen-Automatismus) im Bereich Hausmodus (`ShadingSource`) und oben im Rollladen-Dialog (`rl_shadingInfo`); `airplayStatusLine()` (✅ 🔗 HomePods mit Namen, ⚠️ nicht installiert bei vorhandenem Durchsage-Weg, ⚠️ keine HomePod-Instanz) im Bereich Meldungen (`AirplaySource`). 🔗-Zeilen grün 0x2E8B3D.
- Dialog: „Zusätzliche Bedingung (optional)“ kurz, Erklärung als `CondHint` (SelectCondition zählt jetzt in Prüfblock X mit).
- CHANGELOG nicht gekürzt: SUITE.md behält die letzten ~20 Versionen oder ~6 Monate, je nachdem was mehr übrig lässt — alle Automat-Versionen stammen aus den letzten 2 Monaten.
- Prüfstand 842 (Block Y).

## 0.4.1 (Build 72) — 02.12.2026

- Formular-Optik nach SUITE.md „Einheitliche Formular-Optik“ (Dietmar 02.12.2026: „baue 0.4.1 nach SUITE.md“; vorher 56 Eingabefelder über 40 Zeichen in Formular und Assistent, dazu die Dialoge): Beschriftung höchstens 40 Zeichen, der bisherige lange Text als Erklärungszeile `<Feld>Hint` direkt darunter (Übersetzungen bleiben gültig).
  - Katalog: `AUTOMATKatalog::SHORT_CAPTIONS` (60 Felder) → `fieldDefs()` setzt `c` kurz und `h` = alter Text; Dialog zeigt `<n>Hint` mit dem Feld zusammen, `UIDeps` blendet die Erklärung mit aus.
  - Hauptformular: Hausmodus (automatisch umschalten, Helligkeitssensor, Haltezeit, Feiertage, Anwesenheit, umgekehrt), Meldungen (Störungen, Ruhezeit); Dialog: Raum, Probelauf.
  - Assistent: Arten-Häkchen = Art, Zahlen als Erklärung; Vorschlags-Häkchen = Name des künftigen Automatismus (gekürzt auf 40), Raum/Vorschlag/Warnung als Erklärung; „Leeren Automatismus anlegen“; Einstellungen mit Erklärung.
- Prüfstand 833 (Block X): misst jede sichtbare Beschriftung von Eingabefeldern in Formular, allen Dialogen und Assistentenseiten auf Deutsch und Englisch; jede `<Feld>Hint`-Zeile steht hinter ihrem Feld; ausgeblendete Felder nehmen ihre Erklärung mit.

## 0.4.0 (Build 71) — 02.12.2026

- Einrichtungsassistent ab Symcon 9.1 (Dietmar 02.12.2026: „eine Assi-Seite je schaltbarem Ereignis“ → eine Seite je Art; Mindestversion bleibt 9.0): PopupAlert `Wizard` mit Seiten „Arten“ (WK_<Art>, vorab angehakt bei Vorschlägen) → je Art `k_<Art>` (40 feste Plätze WP_<Art>_<i>, leerer Automatismus WE_<Art>, Einstellungen WS_<Art>_<Feld> aus `AUTOMATKatalog::WIZ_FIELDS`) → „Zusammenfassung“. Entwurf im Attribut `WizardDraft`; der Assistent schreibt NIE die Liste (SUITE.md Regel 3), sondern zeigt nach „OK“ den Knopf „➕ … aus dem Assistenten in die Liste“, der über `insertRows()` die OFFENE Liste füllt (derselbe Weg wie „Entdecken → Übernehmen“, am 02.12.2026 an Testinstanz #38186 gespeichert). nextPage nur aus eigenen Häkchen bzw. dem Entwurf der Seite „Arten“; onUndo setzt einfache Felder zurück. Neue, leere Instanz: öffnet einmal von selbst (`WizardAutoShown`). Ab 9.1 startet „Entdecken“ zugeklappt.
- Angelegtes wird nicht mehr vorgeschlagen (Dietmar 02.12.2026): `AUTOMATErkennung::uncovered()` — erledigt bei gleicher Variable und Art, hausweite Arten (`HOUSE_WIDE`) schon bei einem vorhandenen Automatismus dieser Art, Gerätetitel (Wächter, Gerät fertig, Dämmerung) bei gleichem Raum+Titel; gleichnamige Vorschläge nur einmal (live: „Essen Terrassentür“ bis zu 4×, „Melder zurücksetzen“ trotz vorhandenem). Zeilen anderer Automat-Instanzen zählen mit (`allRows()`, nur lesend).
- Prüfstand 827 (Blöcke V, W).

## 0.3.1 (Build 70) — 02.12.2026

- Rollladen „keine Rückmeldung“ (live 25.11.2026: Z-Wave-Jalousien fuhren um 08:12/08:14, meldeten aber keine Stellung, RequestAction mit Fehler; Nachkontrolle meldete „hat auch auf den zweiten Befehl nicht reagiert“, der Zustand zeigte trotzdem „⬆️ Offen“): `st['nores']` nach der zweiten erfolglosen Nachkontrolle, Zustand „⚠️ Keine Rückmeldung von … seit HH:MM (Stellung unbestätigt) · …“, bis die Stellung stimmt oder ein neuer Befehl kommt.
- Vertrag shutters 1.1 (additiv, mit der Verschattung abgestimmt): `AUTOMAT_GetShutters` je Behang `lastCommand` = {value, ts} oder null (`st['last']`, auch bei Wiederholung der Nachkontrolle).
- Prüfstand 797.

## 0.3.0 (Build 69) — 25.11.2026

- Rollladen + NRG-Stack Verschattung (Abstimmung mit der Verschattungs-Sitzung 25.11.2026, Dietmar „Ja“): `shadingMap()` liest `VSCH_GetState` (Vertrag shading ≥ 1.1, `devices[].positionID`/`shading`, GUID {DAD1C0DF-D8EA-4839-8CAC-84C36A944F2D}, function_exists-abgesichert) → `ctx['shading']`. Beim morgendlichen Öffnen bleiben beschattete Behänge unten (`st['held']`, nur für heute), Protokoll „Die Verschattung hält … gegen die Sonne“; sobald `shading` false wird, Öffnen nachgeholt („Verschattung gibt frei“), solange nicht geschlossen ist. Schließen unverändert, beendet das Nachholen. Von Hand ⬆ öffnet alle. Nachkontrolle nur für Behänge mit Befehl.
- Neu `AUTOMAT_GetShutters($id): array` — Vertrag „shutters“ 1.0 (nur lesend): je Behang `positionID`, `uid`, `name`, `enabled`, `open`, `close` (lesbar, Systemsprache). Nutzer: Verschattung (Spalte „Nachts“ sperren/warnen).
- Darstellungen statt Profilen (SUITE.md, Dietmar 23.11.2026): Hausmodus als Aufzählung (gleiche Farben, Symbol House), Pause/gesperrt/Dauerlicht als Schalter, „Jemand zu Hause“ mit Vorlage Anwesenheit. Das Profil `AUTOMAT.Hausmodus` wird nicht mehr angelegt, aber auch nicht gelöscht. Eigene Darstellungen des Nutzers bleiben.
- Typ-Spalte (SUITE.md, Dietmar 24.11.2026): locale.json übersetzt „Automat“ → „DG65-Toolkit Automat“; module.json `name` unverändert.
- Prüfstand 791 (A8e2, Modul-Block Verschattung/GetShutters, Darstellungen, Typ-Spalte); Gegenprobe ohne Verschattungsabfrage: 6 Prüfungen schlagen fehl.

## 0.2.11 (Build 68) — 21.11.2026

- Ausgefallene Durchsage im Protokoll (live 21.11.2026: Terrassentür-Test um 23:14 in der Ruhezeit 22–7, nur Durchsage-Weg gewählt → nichts kam, Grund stand nur im Debug): „🔇 Durchsage „…“ entfällt: Ruhezeit (22–7 Uhr) / niemand zu Hause (Hausmodus …) — „Titel““. `sayBlocked()` liefert jetzt `quiet`/`away`. Prüfstand 772.

## 0.2.10 (Build 67) — 21.11.2026

- Dialog: „Melden“ und die Wahl der Meldewege stehen im eigenen Abschnitt „🔔 Meldungen dieses Automatismus“ (`sec_notify`) direkt nach den Einstellungen, statt unten im Einstellungs-Abschnitt (Dietmar 21.11.2026: nicht gefunden). Prüfstand 770.

## 0.2.9 (Build 66) — 21.11.2026

- Durchsage-Lautstärke in 5-%-Schritten (5–100 %) statt 10er-Schritten (Dietmar 21.11.2026, nach erstem Live-Test). Prüfstand 769.

## 0.2.8 (Build 65) — 21.11.2026

- Meldeweg „Durchsage“ (`Typ` = `say`, Dietmar 21.11.2026): `deliverSay()` ruft `AIRP_SayAsync($id, $text, $vol, $chime)` der DG65-Toolkit AirPlay-Steuerung (reiht nur ein, wartet nie), abgesichert mit `function_exists`. Ziel = AirPlay-Gerät (GUID geprüft), 0 = alle. Je Weg `Vol` (−1 = Instanz-Einstellung, 10–100 %) und `Chime` (Gong, Standard an).
- `AUTOMATLogik::spokenText()`: Titel + Text als Satz ohne Emojis, Pfeile, Links, Symbole; Gedankenstrich → Pause, „°C“ → „Grad“; höchstens 400 Zeichen. `sayBlocked()`: in der Ruhezeit (Weg mit „Ruhezeit beachten“) entfällt die Durchsage ohne Nachholen, bei Hausmodus Abwesend/Urlaub ebenso; dringend (Alarm) spricht immer. Nachgeholte Meldungen überspringen Durchsage-Wege.
- Prüfstand 768 (Block C15b).

## 0.2.7 (Build 64) — 15.11.2026

- Fix zu 0.2.3 (live 15.11.2026, Küche: 22:18:01 Bewegung → an, bestätigt; 22:18:06 von Hand aus; 22:18:23 „🔁 … an wiederholt“): `checkUnanswered()` wiederholt und meldet nur noch, wenn sich der Wert seit dem Befehl gar nicht geändert hat (`VariableChanged` < Befehlszeit). Steht der Wert wieder wie vorher, nachdem das Gerät reagiert hat, war es Handbedienung.
- Prüfstand: `VariableChanged` im Nachbau, Funkverlust als `LOST_RA`; Küchen-Fall als Prüfung (Gegenprobe ohne Fix schlägt fehl). 757 Prüfungen.

## 0.2.6 (Build 63) — 15.11.2026

- Selbstüberwachung des Timers (Anlass 05.11.2026): `Tick()` schreibt `TimerRan` (nicht beim Sicherheitsnetz-Aufruf, `$netCall`), `reschedule()` schreibt `TimerDue`. `checkTimerStall()` in `MessageSink`: Timer `STALL_S` = 120 s über fällig → einmalig Protokoll, `LogMessage` KL_WARNING, Formular-Hinweis, Meldung bei `cfg_NotifyFaults`; läuft er wieder → „läuft wieder“.
- „Melder zurücksetzen“ ehrlich (Anlass 07.11.2026): `ctx['ro']` aus `ObjectIsReadOnly` (Symcon 9 schützt Gerätevariablen unabhängig von „Variablen sperren“) → kein Versuch, Status nennt sie bzw. „⛔ Nicht möglich“; je Melder höchstens ein Versuch je Meldung (`tried` = VariableUpdated), Fehlschlag (`fail`) zählt nicht in der Statistik; Entdecken schlägt die Art nur für beschreibbare Melder vor (Item `ro`).
- Store-Punkt 25: `AUTOMATText::forForm()` — Formular und Dialoge werden fertig übersetzt gebaut, danach stehen in Beschriftungen, die genau eine Übersetzung sind, wieder die englischen Quelltexte (die Konsole übersetzt zurück); zusammengesetzte Texte bleiben übersetzt. Prüfblock H stellt die Konsolen-Übersetzung nach und vergleicht mit der Vollübersetzung (Hauptformular und alle 21 Dialoge identisch).
- Prüfstand 756.

## 0.2.5 (Build 62) — 15.11.2026

- Variablen wiederfinden (live 15.11.2026: Matter-Kontakte am 09.11. als „Composite Device“ neu angelernt, alle IDs neu, Ident `BooleanState_State` → `E1_BooleanState_State`, „Windfang Haustür“ → „Windfang Haustüre“; elf Automatismen „Variable existiert nicht mehr“): Attribut `VarPrints` (Typ, Ident, Name, Gerät, Ordner, Profil je benutzter Variable), `relink()` in ApplyChanges und alle `RELINK_S` = 600 s im Tick. `AUTOMATErkennung::findSuccessor()`: gleicher Typ + Ident-Kern (ohne `E<n>_`) + ähnlicher Gerätename (≤ 2 Zeichen Unterschied), Punkte für gleichen Ordner/Namen/Profil. Eindeutig → `Relink` (wirkt über `rows()`, Protokoll „🔗“, Formular bietet die neue ID zum Übernehmen an; Konfiguration schreibt Automat nie selbst). Mehrdeutig → `RelinkAsk`, Hinweis mit Kandidaten im Formular.
- Live: elf Automatismen von Dietmar freigegeben neu zugeordnet; Gehen-Check um Küche, Bad (2) und Treppe (2) ergänzt, doppelten WC-Eintrag entfernt.
- Prüfstand 742.

## 0.2.4 (Build 61) — 07.11.2026

- Korrektur zu 0.2.2: `DoorLockDoorState` (Z-Wave-Schloss „Türstatus“) meldet das Schloss, nicht die Tür (live 07.11.2026: Tür 13:39:25 zu, 13:39:57 automatisch verriegelt → wahr „Gesperrt“; Windfang wurde bei geschlossener Tür abgesenkt). Sonderregel entfernt, Richtung wieder nach Beschriftung.
- `AUTOMATErkennung::isLockState()`: Türstatus, Riegel, Schnappverschluss und Profil ~Lock sind keine Kontakte — Entdecken schlägt sie nicht mehr vor; steht einer im Automatismus, warnt der Bearbeiten-Dialog.
- Live: Türstatus aus „Fenster offen Windfang“ entfernt (Dietmars Auftrag).
- Prüfstand 734.

## 0.2.3 (Build 60) — 07.11.2026

- Wiederholung verlorener Schaltbefehle (live 07.11.2026: Flurlicht um 18:13:13 „aus“ geschickt, Z-Wave-Lampe meldete nie zurück, blieb an; Automat hielt sie für aus, und „hell genug“ kam vom eigenen Licht): `checkUnanswered()` wiederholt einen Befehl ohne Wirkung bis zu `MAX_RETRY` = 2-mal (nur frische Befehle ≤ ECHO_S + 60 s, nur Variablen mit Aktion), Protokoll „🔁 … Befehl wiederholt (n von 2)“, danach wie bisher Störung. Sent-Eintrag trägt [4] = Wiederholung.
- Prüfstand 732.

## 0.2.2 (Build 59) — 05.11.2026

- Übersetzung nach dem Merkliste-Muster (Entscheidung Dietmar über EMS, SUITE.md Stolperstein 24, Vorbild WPModbusHub): `AUTOMATText::mitMerkliste()` fragt jeden Text höchstens einmal je Prozess über `Translate()` und merkt ihn; `mitTabelle()` (eigenes Lesen der locale.json) entfernt — Store: Dateizugriff nur als Ausnahme.
- Kachel: Textliste (`texte`) nur im ersten Bild (`GetVisualizationTile`), Aktualisierungen ohne; module.html behält die Texte. Spart je Tick 44 Übersetzungen.
- Store-Review 20724 (SUITE.md Punkt 26): Variablen entfernter Automatismen über `$this->UnregisterVariable($ident)` statt `IPS_DeleteVariable`.
- Fix (live 06.11.2026, Windfang abgesenkt bei geschlossener Haustür): `DoorLockDoorState` (Z-Wave-Schloss, Profil ~Lock) meldet die Tür, wahr = offen — vor jeder Beschriftung erkannt (die Annahme vom 17.10. war falsch herum). `AUTOMATErkennung::contactPolarity()` dreiwertig (zu/offen/unbekannt); `ctx['inv']` trägt auch „wahr = offen“, `AUTOMATLogik::contactInvert()` nimmt den Zeilen-Haken nur noch für Kontakte ohne erkannte Richtung.
- Prüfstand 726: zweites Formular fragt nicht mehr; Tick nach dem ersten ≤ 5 Fragen, mit leerer Merkliste ≤ 80; kein eigenes Lesen der locale.json.

## 0.2.1 (Build 58) — 05.11.2026

- Fix (live 05.11.2026, Küche/HWR blieben an): Symcons `Translate()` liest locale.json bei jedem Aufruf; mit hunderten Texten je Durchlauf (Kachel bei jedem Tick) dauerte ein Tick 2,5 s, das Formular 5,4 s, und der Timer „Tick“ blieb überfällig liegen. `AUTOMATText::mitTabelle()` fragt Symcon nur einmal nach der Sprache und liest die deutsche Tabelle selbst (andere Sprachen: je Text einmal fragen und merken).
- Sicherheitsnetz: `MessageSink` holt einen Durchlauf nach, wenn eine Frist (`Due`) mehr als `OVERDUE_S` = 10 s überfällig ist.
- Prüfstand: 718 Prüfungen (ein Translate()-Aufruf je Formular; Nachholen bei überfälliger Frist).

## 0.2.0 (Build 57) — 04.11.2026

- Zweisprachig (Deutsch/Englisch) nach RoboHub-Muster: Quelltexte englisch über `AUTOMATText::t()` (neue Datei `AUTOMATText.php`, Übersetzer im Konstruktor auf `$this->Translate()`), Deutsch in `Automat/locale.json` (rund 1.250 Texte), gebaut aus `.tools/locale-teile/*.json` mit `php .tools/locale-bauen.php`.
- Katalog: Konstanten englisch, Anzeige über `modes()`, `categories()`, `roles()`, `types()`, `tr()`; `fields()` liefert übersetzte Captions/Hilfen/Optionen, Aufbau in `fieldDefs()`.
- Kachel: Texte als `KACHEL_TEXTE` mit `texte`-Tabelle im Payload, `T()` in module.html.
- `ensureVar()` erkennt deutsche und englische Standard-Endungen der Variablennamen; `tileState()` deutsche und englische Statusanfänge.
- Deutsche Ausgabe Zeichen für Zeichen unverändert (Prüfstand 700 deutsche Prüfungen + Vergleichsläufe alt/neu); neuer Prüfblock E (Übersetzungstabelle, Platzhalter, Formular/Dialoge/Kachel ohne deutsche Reste).
- README.en.md.
- Store-Review (vor erster Stable-Einreichung): ApplyChanges schreibt Zeilen ohne Kennung nicht mehr per `IPS_SetProperty`/`IPS_ApplyChanges` fest; `rows()` vergibt eine kollisionsfreie Ersatzkennung `r<n>`, die mit dem nächsten „Übernehmen“ des Nutzers gespeichert wird. Variable „store“ wird nur beim Anlegen versteckt (`IPS_SetHidden`), danach entscheidet der Nutzer.

## 0.1.55 (Build 56) — 29.10.2026

- Formular: Aufbau an SUITE.md 3a angeglichen: `doc` aus `LAYOUT_KEYS` entfernt, „Dokumentation & Hilfe“ fest nach Wozu/Neu (nicht mehr wählbar/ausblendbar); gespeicherte `doc`-Zeilen werden als unbekannter Schlüssel ignoriert. Erklärtext nennt Doku bei den festen Bereichen. Prüfstand: Doku fest oben, unbekannter Schlüssel, Reset mit 6 Bereichen. Fachpanels in `actions` gibt es nicht.

## 0.1.54 (Build 55) — 29.10.2026

- Wächter: neues Feld `wa_frei` (nur bei „größer als“/„kleiner als“) — Freigabe-Schwelle (Hysterese). Nach einer Meldung gilt der Zustand erst als vorbei (Entwarnung, wieder meldebereit), wenn der Wert über/unter diese Schwelle zurück ist (`AUTOMATLogik::waechterFrei()`). Anlass: Frigate-Speicher-Meldung (FrigateHub #45351), Wunsch Dietmar.

## 0.1.53 (Build 54) — 26.10.2026

- Neue Art `ruecksetzen` „Melder zurücksetzen“ (Präfix `mr_`): Melder auf „wahr“ ohne neue Meldung seit `mr_halt` (Standard 60 s, gemessen ab der letzten Meldung bzw. `VariableUpdated`) → `SetValue(false)`. Schreibweg `switchVariable(..., raw)` für Variablen ohne Aktion; gesperrte Variablen („Variablen sperren“ der Z-Wave-Instanz, Symcon: „read-only“) ergeben einen klaren Hinweis. Status mit Zählern je Melder (7 Tage). „Entdecken“ schlägt sie für alle Bewegungsmelder vor. Anlass: Dietmar hat Ablaufpläne „Zwangsschaltung Aus“ mit Klartext-Passwort/JSON-RPC gelöscht; Sensoren gleichzeitig auf Rückfall 30 s / Totzeit 8 s / 2 Impulse umgestellt.

## 0.1.52 (Build 53) — 17.10.2026

- Rollladen-Richtung je Gerät: `shutterDir()` liest das Profil (`~Shutter` → offen 0 / zu Höchstwert; `~Shutter.Reversed` → offen Höchstwert / zu 0) und gibt es als `ctx['rlDir']` an Rollladen und Alarm; `AUTOMATLogik::shutterTarget()` nutzt es vor `rl_auf`/`rl_zu` bzw. `al_hochwert`. Nachkontrolle mit Zielwert je Rollladen. Live Dietmar: Z-Wave-Jalousien (~Shutter) und Shelly (~Shutter.Reversed) mit einheitlich „offen 100 / zu 0“ — die Z-Wave-Jalousien fuhren abends auf statt zu.

## 0.1.51 (Build 52) — 17.10.2026

- Rollladen: `$set` sendet an alle Rollläden, auch wenn die Position schon am Ziel steht (vorher übersprungen). Z-Wave-Aktoren setzen die Position beim Befehl; nach einem verlorenen Funkbefehl stand die Anzeige „richtig“ und weder Zeitplan noch „⬇ Rollläden schließen“ schickten etwas (live Dietmar, Wohnzimmer). Protokoll vermerkt „laut Anzeige schon so — Befehl trotzdem gesendet“.

## 0.1.50 (Build 51) — 17.10.2026

- Von Hand auslösen (Wunsch Dietmar: Wohnzimmer-Jalousien oben, im Modul nicht nach unten zu bringen): `AUTOMAT_RunNow($id, $uid, $what)` mit Ereignis `run` — Rollladen `down`/`up` (auch in Pause/Sperre, Aussperrschutz gilt), Szene sofort ohne Verzögerung, Zeitschaltuhr stellt den jetzt gültigen Zustand her, Treppenlicht startet, Gehen-Check prüft probeweise ohne Moduswechsel, Heizung vergisst Handeingriffe und setzt neu; andere Arten machen einen normalen Durchlauf (`RUN_TYPES`). Formular: Buttons für angehakte Zeilen (`UIRunMarked`), Kachel: ⬆/⬇ bzw. ▶ je Automatismus. Probelauf bleibt Probelauf.
- Hauptliste: Spalte `Gen` (unsichtbar, gespeichert) — die Kennung des Filterstands geht damit sicher nicht verloren.

## 0.1.49 (Build 50) — 17.10.2026

- Kontakt-Richtung nach Beschriftung: `contactInverted()` prüft zuerst die Beschriftung für wahr/falsch (Darstellung `OPTIONS`, sonst Profil-Zuordnungen `assoc`) — „Gesperrt/Geschlossen/Verriegelt/…“ bei wahr → wahr = zu; „Offen/Geöffnet/Entriegelt/Entsperrt“ bei wahr → wahr = offen. Danach Matter „Boolean State“, zuletzt „…Reversed“. Damit gilt ein Türschloss mit „~Lock“ als zu, wenn es „Gesperrt“ meldet; „~Lock.Reversed“ (vorher wegen „Reversed“ falsch herum) stimmt jetzt. Gilt für Kontaktfelder, Wächter-Vorschläge aus „Entdecken“. Live: Dietmar, Haustüre #32185 (Z-Wave).

## 0.1.48 (Build 49) — 17.10.2026

Restliche Punkte der Prüfung vom 17.10.2026 (673 Prüfungen):
- `checkUnanswered()`: Schaltbefehl, auf den der Wert 20 s später noch auf dem alten Stand ist → Protokoll und optional Störungsmeldung (Rollläden ausgenommen, eigene Nachkontrolle). Timer plant die Nachkontrolle ein.
- Hausmodus „Abend“ über „Ist es Tag“/Helligkeitssensor und Rollladen „bei Dunkelheit“: frühestens 2 h vor Sonnenuntergang (`ssAny`).
- Ausfall-Wächter: Warnung bei Messwert ohne Aktualisierung seit ≥ 6 h (`ctx['upd']`, `staleTold`).
- Alarm: weiterer Melder während des Alarms wird sofort gemeldet.
- Türklingel: Trigger ohne Wertänderung (`changed`) kein neues Klingeln; Option `kl_impuls` für Klingeln, die immer denselben Wert melden.
- Wächter: Werteauswahl „zu/offen“ bei erkannten Matter-Kontakten ohne Beschriftung.
- Dialog: `AUTOMAT_UIEditFormRow($id, json_encode($Automations))` — Zeile aus der offenen Liste (nicht übernommene Zeilen zeigen alle Plätze, Feldprüfung auf dem aktuellen Stand). `UIEditForm` bleibt.
- Filter: Kennung des Filterstands (`Gen`) an sichtbaren und ausgeblendeten Zeilen; alte ausgeblendete Zeilen gelten nach einem Speichern ohne Filter nicht mehr (Gelöschtes kommt nicht zurück). Sicherer Rückfall, falls Symcon die Kennung nicht speichert; Altbestand bleibt gültig.
- Zeilen ohne Kennung bekommen beim Übernehmen einmal eine feste (`IPS_SetProperty` + `IPS_ApplyChanges`) statt „r<Index>“.

Bewusst so belassen: Melder-Rückfall bei durchgehend „Bewegung“ ohne neue Meldung (gewollt: gelernte Grenze 3 × p90; jede neue Meldung des Melders schaltet wieder ein).

## 0.1.47 (Build 48) — 17.10.2026

Ergebnis einer vollständigen Prüfung aller Arten und des Gerüsts (vier Prüfberichte), Anlass: Rollladen Essen/Wohnen live. Jeder Fund mit eigenem Prüfstand-Fall (661 Prüfungen).

**Gerüst**
- Sperre (`IPS_SemaphoreEnter`) um Lesen → Rechnen → Speichern in `process()` (aufgeteilt in `evaluateRow()`/`applyResult()`), um `Sent` und die Ruhezeit-Warteschlange; nie während eines Schaltbefehls gehalten. Fehler in einem Automatismus halten die anderen nicht mehr auf.
- Echo-Erkennung: `Sent` als Liste je Variable (alle Befehle der letzten 15 s, nicht verbraucht), Zwischenwerte zwischen altem und Zielwert gelten als eigenes Echo, Toleranz am Wertebereich (Ganzzahl mind. 1). `VM_UPDATE` ohne Wertänderung (`$Data[1]`) wird bei Ausgängen und der Anwesenheitsquelle ignoriert.
- `cleanupChanged()`: abgeschaltete, gelöschte, auf Probelauf gestellte oder umgebaute Automatismen stellen abgesenkte Sollwerte zurück (`AUTOMATLogik::cleanup()`), Zustand beginnt neu (Attribut `Fp`).
- Hausmodus per `SetValue` von außen wird erkannt (`ModeKnown`, `announceMode()`).
- Ruhezeit: Kappung auf 50 wird geloggt, Zustellfehler einzeln abgefangen.
- Duplizieren: Vollständigkeit je Kopie statt über alle.

**Arten**
- Heizung nach Hausmodus: Handbedienung nur an einer echten fremden Änderung (nicht am Tick); fährt nicht in ein von „Fenster offen“ gehaltenes Thermostat (`ctx['held']`); Grundwert bleibt über Handeingriff und Moduswechsel gemerkt.
- Fenster offen: stellt alle gemerkten Sollwerte zurück (auch entfernte), merkt ohne Messwert nichts.
- Rollladen: Protokoll nennt gesendete und schon stehende; Nachkontrolle nach 3 min mit einem zweiten Versuch, danach Störungsmeldung; Aussperrschutz über Mitternacht (`waitDay`); Schließzeiten vor 12 Uhr als Problem gemeldet. Status „Zu-Befehl gesendet“.
- Alarm: „Rollladen öffnen“ nutzt den `rl_auf` eines Rollladen-Automatismus mit demselben Rollladen (`ctx['rlOpen']`).
- Bewegungslicht: Nachlauf erst nach Bewegungsende auch nach Handeinschaltung, Dauerlicht-Ende, Sperre; Melderzustand wird während Sperre/Dauerlicht nachgeführt (kein falscher Funkverlust). Vorwarnung höchstens halbe Dauer (auch Treppenlicht). Sperre in der Vorwarn-Sekunde schaltet Schalter wieder ein.
- Dämmerung: Ausschaltzeit nur dann auf den Folgetag, wenn sie vor Einschalten und vor Mittag liegt; sonst heute nicht schalten (statt fast 24 h an).
- Zeitschaltuhr: Zufallsversatz je Starttag (`jits`), Ende trotz weicher Sperre, Hand-Wiedereinschalten im Fenster, Status berücksichtigt das Fenster von gestern.
- Aufwachlicht: Zeitstempel mit Datum in der Zukunft nur an seinem Tag; beginnt beim aktuellen Pegel; Einschlaflicht „bei Nacht“ ohne Kalendertag-Sperre (6 h Abstand).
- Sommer-Lüften: meldet, sobald Lage und Fensterzustand passen, auch nach dem Umschlag. Lüften: erste Erinnerung auch nach weicher Sperre, Problem bei „Wieder gut unter“ ≥ „Erinnern ab“. Ausfall-Wächter: nach Pause/Sperre/fehlendem Messwert neu beginnen, Alarmphasen nicht als „längste Pause“.
- Taster: „aus/falsch/0“ ausdrücklich zuordenbar. Gehen-Check: schaltet nur schaltbare Variablen, Leistungswerte bleiben „noch an“. Anwesenheit: Ergebnis bei jedem Lauf (nach Probelauf richtig).
- Erkennung: Rollladen-Fahrbefehle (`~ShutterMoveStop/Step`) sind keine Position; Riegel/Schnappverschluss eines Schlosses keine Kontakte. Feiertage Schweiz: Karfreitag, Ostermontag, Pfingstmontag, Stephanstag ergänzt.

**Bewusst offen** (Verdacht, live zu prüfen): `AutomationsHidden` nach Löschen ohne Filter, leere Kennung bei „+“, Wächter-Vergleich bei Matter-Kontakten (bewusst roher Wert), eingefrorene Leistungswerte beim Ausfall-Wächter, Abend-Modus bei Gewitter.

## 0.1.46 (Build 47) — 17.10.2026

- Fehlerbehebung Kontakt-Richtung: Erkennung je Variable statt Häkchen je Automatismus. `AUTOMATErkennung::contactInverted()` erkennt zusätzlich Matter „Boolean State“ (Ident `BooleanState…`, wahr = Kontakt = geschlossen); `context()` füllt `ctx['inv']` für alle Kontaktfelder (`CONTACT_FIELDS`), `AUTOMATLogik::contactInvert()` nutzt das vor dem Häkchen (kein doppeltes Umdrehen). Gilt für Fenster offen, Gehen-Check, Sommer-Lüften, Rollladen-Aussperrschutz, Lüftungserinnerung. Live gefunden bei Dietmar: geschlossene Matter-Terrassentür hielt den Rollladen Essen oben.
- Namen „Instanz / Variable“ nur einmal, wenn beide gleich heißen („Essen Terrassentür / Essen Terrassentür“).

## 0.1.45 (Build 46) — 16.10.2026

- Bewegungslicht, lernender Nachlauf: Obergrenze `LEARN_FACTOR_MAX` (4 × Grundwert, nie über „höchstens“); Fehlabschaltung nur bei Wieder-An innerhalb des eingestellten Nachlaufs (mind. 30 s, höchstens 3 min, `falseOffWindow()`) statt pauschal 3 min; geänderter Grundwert verwirft das Gelernte (`learnBase`); Protokoll „Licht geht um … aus“ nennt gelernten und eingestellten Wert. Beim Update beginnt das Lernen neu (Zustände ohne `learnBase`). Live gefunden bei Dietmar: Flur mit 30 s hatte sich in zwei Tagen über 8 „Fehlabschaltungen“ auf 12:57 min hochgelernt.

## 0.1.44 (Build 45) — 16.10.2026

- Fehlerbehebung Bewegungslicht: Die Ausnahme „kurz nach dem eigenen Ausschalten zählt die Helligkeit nicht“ galt ohne Zeitgrenze — `offAt` blieb nach jedem automatischen Aus bis zum nächsten Einschalten stehen, die Helligkeitsschwelle wurde so lange nie geprüft. Jetzt nur im Fehlabschaltungs-Fenster (`FALSE_OFF_WINDOW`, 3 min). Live gefunden bei Dietmar: Flur bei 66 lx (Schwelle 6 lx) und Küche bei 539 lx (Schwelle 31 lx) mittags eingeschaltet.

## 0.1.43 (Build 44) — 16.10.2026

- Kachel: Symbol größer und links über beide Zeilen, Name und Zustand brechen um (vorher mit „…“ abgeschnitten), Spalten mindestens 270 px, Sperr-/Dauerlicht-Knöpfe etwas größer. Rückmeldung Dietmar.

## 0.1.42 (Build 43) — 15.10.2026

- Mehrfachfelder ohne feste Obergrenze: Der Dialog bietet hinter dem letzten belegten Platz immer `SPARE` (8) freie Plätze an; die Katalog-Anzahl ist nur noch der Startwert. Lesen (`vars`, `sanitize`, `fieldProblems`, Duplizieren, Melder-Hinweise) richtet sich nach den Plätzen der Zeile (`slotsIn`). Sind alle belegt, erscheint ein Hinweis. „Entdecken“ übernimmt alle gefundenen Geräte (vorher abgeschnitten). Rückmeldung Dietmar (Gehen-Check: nur 8 Geräte).

## 0.1.41 (Build 42) — 15.10.2026

- Fehlerbehebung Datenverlust: Die unsichtbare Liste `AutomationsHidden` (ab 0.1.37) speicherte in Symcon nur ihre Spalten (Kennung, Art) — ausgefilterte Automatismen verloren beim „Übernehmen“ mit aktivem Filter alle Einstellungen. Jetzt steckt die ganze Zeile als JSON in der Spalte `Data`; beim Lesen und erneuten Filtern wird sie ausgepackt. Altbestand ohne `Data` bleibt als leere Zeile sichtbar. Prüfstand bildet das echte Speicherverhalten nach. Fund Dietmar (filtern + duplizieren).

## 0.1.40 (Build 41) — 15.10.2026

- Dialog: Mehrfachfelder (Melder, Lichter, Kontakte, Rollläden, Anwesenheitssignale …) zeigen nur die belegten Plätze und einen freien; wird er gefüllt, erscheint der nächste, geleerte freie Plätze verschwinden wieder. Rückmeldung Dietmar.

## 0.1.39 (Build 40) — 15.10.2026

- Zentraler Helligkeitssensor: Der Sensor unter „🏠 Hausmodus“ (Schwellen, Haltezeit) gilt auch für Rollläden „wenn es dunkel wird“ (eigene Sensorfelder dort entfallen) und für die Dämmerungsschaltung, wenn sie keinen eigenen Sensor hat. Der Bereich ist immer sichtbar. Rückmeldung Dietmar („Wie oft muss man sagen, wann es dunkel wird?“).

## 0.1.38 (Build 39) — 14.10.2026

- Bearbeiten-Dialog: Felder erscheinen nur, wenn sie zur Auswahl passen (Katalog-Angabe `when`), beim Öffnen und sofort beim Umstellen. Rollladen (Uhrzeit/Versatz/Helligkeitssensor), Dämmerung, Aufwachlicht, Szene, Taster, Zeitschaltuhr, Wächter. Rückmeldung Dietmar.

## 0.1.37 (Build 38) — 14.10.2026

- Filter für „⚙️ Automatismen“ (Suchtext, Raum, Funktion/Art, Zustand) und „🔎 Entdecken“ (Suchtext, Raum, Art). Wunsch Dietmar.
- Ausgefilterte Automatismen stehen in einer unsichtbaren zweiten Liste (`AutomationsHidden`), die mit „Übernehmen“ gespeichert und beim Lesen zusammengeführt wird — Symcon speichert sonst nur, was in der Liste steht, ausgefilterte wären gelöscht.

## 0.1.36 (Build 37) — 14.10.2026

- **Behoben: Konsole hing beim Speichern** (Dietmar, live). Der Bearbeiten-Dialog enthielt die Felder aller 20 Arten (rund 100 KB), und Symcon speichert jedes Dialogfeld in die Listenzeile — über 350 Werte je Zeile. Jetzt: bestehende Automatismen zeigen nur die eigene Art (Art nicht mehr umstellbar), neue über „+“ erst die Art-Auswahl (danach mit ✏️ einstellen). Felder fremder Arten werden beim Lesen entfernt; beim nächsten „Übernehmen“ wird die Liste klein gespeichert.

## 0.1.35 (Build 36) — 14.10.2026

Wunsch Dietmar („alles auf einmal“). Neu und **nur am Prüfstand getestet**:
- Fünf Automatismen: 🚪 Gehen-Check, 🛎 Türklingel (Kamerabild an Skript-Meldewege als `$_IPS['MEDIA']`), ☀️ Sommer-Lüften (Taupunkt), 🧊 Ausfall-Wächter, 📅 Zeitschaltuhr.
- 📄 Duplizieren mit Übertragen auf einen anderen Raum (Geräte gleicher Rolle werden eingesetzt).
- 🧪 Probelauf je Automatismus.
- 📅 Feiertage (DE nach Bundesland, AT, CH) für Rollläden, Aufwachlicht, Zeitschaltuhr.
- 📊 Statistik (Schaltungen/Meldungen je Automatismus, Hinweis „30 Tage nichts getan“).
- 💡 Gewohnheitsvorschläge aus dem Archiv (Licht werktags meist zur selben Zeit aus → Zeitschaltuhr „nur ausschalten“).
- Entdecken erkennt Türklingeln, Kühlschränke/Gefriertruhen mit Leistungsmessung und Raum-/Außentemperaturen.

## 0.1.34 (Build 35) — 14.10.2026

- Forum-Thread verlinkt (Hinweis „Rückmeldungen“ und „Dokumentation & Hilfe“), README-Stand aktualisiert.
- Erster Eintrag im „🆕 Neu bis Version“-Bereich (gepflegt ab der Store-Veröffentlichung).

## 0.1.33 (Build 34) — 14.10.2026

- Zustandstexte zeigen Uhrzeiten mit Stunden Abstand ohne Sekunden („Rollläden schließen um 18:41 Uhr“ statt „18:41:36 Uhr“); kurze Countdowns behalten die Sekunden.

## 0.1.32 (Build 33) — 14.10.2026

Store-Reifeprüfung (SUITE.md-Checkliste, Formular-Optik, Stolpersteine):
- Alle Lesezugriffe auf Einstellungen und Speicher typsicher (während die Instanz neu lädt, liefert Symcon dort `false` — Checkliste 9c).
- Eigene Variablen behalten ihre Position im Objektbaum; vorgegeben wird sie nur beim Anlegen (9m).
- Variable einer fremden Instanz ohne Aktion wird nicht mehr per SetValue „geschaltet“ (änderte nur die Anzeige) — stattdessen klarer Grund im Protokoll und Meldungslog.
- Meldewege ohne Visualisierung bzw. ohne Skript werden im Meldungslog vermerkt (vorher nur im Debug).
- Offenes Formular wird nachgezogen: Katalog-Zeilen „gefunden/fehlt“ nach der Suche, Knopf „Ausgeblendete Vorschläge wieder anzeigen“ nach Ausblenden/Wiederholen.
- Helligkeitswerte in den Einstellungen mit der Einheit des Sensors statt fest „lx“; Profile, die in der Darstellung stecken, werden für Einheit und Werteauswahl berücksichtigt.
- Formular-Aufbau: berechnete Spalte „Bereich“ wird nicht gespeichert. Beispieltext ohne Namen der Entwickleranlage. README-Abzeichen mit aktueller Version.

## 0.1.31 (Build 32) — 13.10.2026

Sieben neue Automatismen (Wunsch Dietmar: „alles zusammen einbauen“). **Nur am Prüfstand getestet — an echter Hardware ungeprüft** (Dietmar hat die Geräte nicht):
- 🚨 **Wasser-/Rauchmelder-Reaktion**: Licht voll an, Rollläden auf, Wasserventil/Geräte aus, dringende Meldung (auch in der Ruhezeit und bei Pause), Erinnerung bis Entwarnung; schaltet danach bewusst nichts zurück.
- 🪟 **Rollladen nach Zeit/Sonne**: öffnen zur Uhrzeit, bei Sonnenaufgang ± Versatz oder bei „Tag“; werktags/Wochenende frühestens; schließen zur Uhrzeit, bei Sonnenuntergang, bei Dunkelheit (nur nachmittags) oder bei „Nacht“, spätestens; Aussperrschutz (Tür offen → bleibt oben, schließt, sobald zu); fährt beim Einrichten nicht sofort.
- 🔌 **Standby-Abschaltung**: unter X W für Y min → Steckdose aus.
- 💨 **Lüftungserinnerung**: Feuchte oder CO₂ zu hoch (mit Wartezeit) → „Bitte lüften“, Erinnerung; Fenster offen und Luft gut → „kann wieder zu“.
- 🌡 **Heizung nach Hausmodus**: bei Abwesend/Urlaub/(Nacht) absenken, alten Sollwert merken und zurückstellen; von Hand geänderte Sollwerte bleiben.
- 🔘 **Taster-Zuordnung**: kurz/doppelt/lang (Werte wie „single“/„double“/„hold“ oder 1/2/3) → umschalten, an, aus, Wert oder Hausmodus.
- 🌅 **Aufwach-/Einschlaflicht**: Rampe bis zur Weckzeit (Uhrzeit oder Weckzeit-Variable) bzw. herunter bis aus (auch bei „Nacht“); Handeingriff beendet sie.
- Entdecken erkennt dafür Wasser-/Rauchmelder, Rollläden, Raumluft (Feuchte/CO₂, ohne Boden-/Außen-/Prognosewerte) und Taster und schlägt Alarm, Rollläden, Heizung, Lüften je Raum und Taster vor.
- Alarm, Heizung und Szene zeigen im Dialog keine allgemeinen Modus-Häkchen (Sicherheit bzw. der Modus ist der Auslöser). Kachel: Alarm/„Bitte lüften“ gelten als auffällig, Rampe/Absenkung/Standby als laufend.

## 0.1.30 (Build 31) — 13.10.2026

- **Kachel neu gestaltet** (Rückmeldung Dietmar: zu viel Platz, keine Sortierung, Filter oder Suche):
  - Kompakt und mehrspaltig: Gruppen stehen als Kästen nebeneinander, ein Raum mit einem Automatismus belegt keine ganze Zeile mehr; auf dem Handy einspaltig.
  - Suche über Name, Raum, Art und Zustand; der Fokus bleibt beim sekündlichen Mitlaufen der Restzeiten erhalten (nur die Restzeiten werden nachgeführt).
  - Filter mit Anzahl: Alle · Läuft · Auffällig · Gesperrt/inaktiv. Farbiger Rand: blau = läuft, orange = auffällig.
  - Gruppieren nach Raum, nach Funktion oder ohne Gruppen; sortieren nach Name, Zustand oder Art; Gruppen per Klick zuklappen. Die Wahl merkt sich der Browser.
  - Kacheldaten: flache Liste mit Raum, Funktion und Zustand je Automatismus.

## 0.1.29 (Build 30) — 13.10.2026

- Der Schalter je Automatismus heißt jetzt „Aktiv“ statt „Eingeschaltet“ (Dialog und Listenspalte, vorher „An“); Zustand „⚫ Nicht aktiv“, Zusammenfassung „… aktiv“. „Eingeschaltet“ war mit dem Schalten der Geräte zu verwechseln. Rückmeldung Dietmar.

## 0.1.28 (Build 29) — 13.10.2026

- Neuer Automatismus **🌙 Zentral-Aus / Szene nach Hausmodus** (Wunsch Dietmar): Beim Wechsel des Hausmodus auf angekreuzte Modi (Standard: Nacht, Abwesend, Urlaub) bis zu 16 Geräte ausschalten, einschalten (Dimmer mit Helligkeit) oder auf einen Wert setzen (z. B. 17 °C). Wahlweise verzögert (wechselt der Modus vorher weiter, entfällt es). Was schon richtig steht, wird nicht angefasst. Nur beim Wechsel — danach darf jeder wieder schalten. Optional Meldung, was geschaltet wurde (über die gewählten Meldewege).
- Steuert ein anderer Automatismus dasselbe Licht (z. B. Bewegungslicht), gilt das Ausschalten durch die Szene als „zentral“ statt als Handbedienung: keine Handpause, die nächste Bewegung schaltet wieder ein; das Protokoll nennt die Szene. Doppelregelung wird hier nur als ℹ️ (gewollt) angezeigt.
- Entdecken schlägt „Zentral-Aus nach Hausmodus“ mit den gefundenen Lichtern vor. Im Dialog der Szene sind die allgemeinen Modus-Häkchen ausgeblendet (der Modus ist hier der Auslöser).

## 0.1.27 (Build 28) — 13.10.2026

- **Meldewege je Meldung** (Wunsch Dietmar): Unter „🔔 Meldungen“ legst du beliebig viele benannte Meldewege an — Push an alle oder eine bestimmte Visualisierung (Kachel/WebFront), E-Mail über eine SMTP-Instanz an bestimmte Empfänger, oder ein Skript (bekommt $_IPS['TITLE'] und $_IPS['TEXT'], z. B. für Telegram, Pushover, Sprachausgabe). Je Weg: „Standard“ und „Ruhezeit beachten“.
- Im Dialog jedes meldenden Automatismus (Wächter, Gerät fertig, Anwesenheit) hakst du an, über welche Wege er meldet; ohne Haken gelten die Standard-Wege. Die Übersicht im Panel zeigt je Automatismus seine Wege.
- Ruhezeit je Weg: Wege ohne „Ruhezeit beachten“ melden sofort, die anderen holen danach nach — jeweils nur über ihren eigenen Weg.
- Testmeldung über alle Wege mit Ergebnis je Weg. Störungen gehen über die Standard-Wege.
- Übernahme: Die bisherigen Einstellungen (Push an alle/gewählte Visualisierungen, E-Mail) erscheinen als erste Meldewege und gelten weiter, bis du die Liste mit „Übernehmen“ speicherst.

## 0.1.26 (Build 27) — 13.10.2026

- „🪟 Formular: Aufbau“ jetzt mit Kontrollkästchen statt Auswahlliste, genau wie der Batteriewächter 0.16.5 (Anregung Dietmar): Spalten Aufgeklappt | Zugeklappt | 🙈 Ausgeblendet | Position. Kein Haken = Standard; bei mehreren Haken gilt Ausgeblendet vor Zugeklappt vor Aufgeklappt, die Liste zeigt dann nur den geltenden. Gespeicherte Einstellungen aus 0.1.24 werden weiter gelesen. Zurücksetzen leert alle Haken.

## 0.1.25 (Build 26) — 13.10.2026

- Wächter: Der Vergleichswert lässt sich aus den möglichen Werten der Variable auswählen („… oder aus den möglichen Werten der Variable wählen“) — aus der Darstellung (z. B. Matter-Kontakt „Offen“/„Geschlossen“), aus den Profil-Zuordnungen oder bei Schaltern „an / wahr“ / „aus / falsch“. Die Auswahl schreibt den echten Wert ins Feld (wichtig, wo „wahr“ „Geschlossen“ bedeutet) und stellt „ist an/aus“ auf „ist gleich“ um. Wechselt die Variable, folgt die Auswahl sofort; bei Messwerten ohne feste Werte bleibt nur das Eintippen. Meldungen zeigen die Beschriftung („ist gleich Offen … (aktuell Offen)“) statt „false“. Wunsch Dietmar.

## 0.1.24 (Build 25) — 13.10.2026

- **Meldungen: was und wie entscheidet der Nutzer** (Aufbau wie beim Batteriewächter). Neuer Bereich „🔔 Meldungen“:
  - Was: je Automatismus „Melden“ im Dialog (Wächter, Gerät fertig — und neu „Anwesenheit zusammenfassen“: „Alle weg“ / „Heimgekommen“, Standard aus); Übersicht, welche Automatismen melden; wahlweise auch Störungen (Gerät ließ sich nicht schalten).
  - Wie: Push an alle oder nur ausgewählte Visualisierungen (Kachel und WebFront), E-Mail über eine SMTP-Instanz an einen oder mehrere Empfänger (Fehlergrund verständlich, z. B. „Anmeldung abgelehnt“), Ruhezeit (z. B. 22–7 Uhr) mit Nachholen danach.
  - Testmeldung zeigt das Ergebnis je Weg.
  - Bisher ging Push fest an alle Visualisierungen; das bleibt der Standard, bis du etwas anderes wählst.
- **🪟 Formular: Aufbau** (wie Batteriewächter, zusätzlich „🙈 Ausgeblendet“): je Bereich beim Öffnen auf-/zugeklappt, Position, oder ganz ausblenden — für Bereiche, die man selten oder nur einmal braucht (Katalog, Entdecken, Dokumentation). Ausgeblendete Bereiche arbeiten weiter; die Kopfzeile nennt, wie viele ausgeblendet sind, Zurücksetzen holt alle zurück.
- „Meldungen, Protokoll und Kachel“ aufgeteilt in „🔔 Meldungen“ und „📜 Protokoll und Kachel“.
- Wunsch Dietmar.

## 0.1.23 (Build 24) — 13.10.2026

- Hausmodus/Helligkeitssensor: Die Sensor-Vorschläge („💡 Passende Sensoren gefunden …“) erscheinen jetzt sofort beim Umstellen auf „wenn es hell/dunkel wird“, nicht erst nach dem Übernehmen; Einstrahlung von Wetterstationen steht vor Lux-Sensoren in Räumen. Hinweis, dass manche Wetterstationen W/m² mit „lx“ beschriften. Rückmeldung Dietmar.

## 0.1.22 (Build 23) — 13.10.2026

- Hausmodus: Alle Zeitpunkte der Location Control stehen zur Auswahl, jeweils mit der heutigen Uhrzeit — Tag ab Sonnenaufgang oder Beginn der bürgerlichen/nautischen/astronomischen Dämmerung, Abend ab Sonnenuntergang oder Ende einer Dämmerung, „Ist es Tag“. Neu auch „Nacht beginnt“ wahlweise zur Uhrzeit oder am Ende einer Dämmerung. Jeweils mit Versatz. Wunsch Dietmar.
- Hausmodus nach **Helligkeitssensor** (z. B. Einstrahlung einer Wetterstation in W/m² oder Helligkeit in lx): „Tag beginnt, wenn es hell wird“ / „Abend beginnt, wenn es dunkel wird“ — mit zwei Schwellen (hell ab / dunkel unter) und Haltezeit (Standard 10 min), damit eine Wolke nicht umschaltet. Das Formular schlägt passende Sensoren vor, zeigt die Einheit an den Schwellen und den aktuellen Wert mit Zustand. Fehlt der Sensor, gelten die Uhrzeiten. Wunsch Dietmar.

## 0.1.21 (Build 22) — 13.10.2026

- Hausmodus: Die grüne Zeile „🔗 … aus Symcons Location Control“ klang, als sei schon alles verbunden. Ersetzt durch eine Infozeile, die nur nennt, was die Auswahl wirklich nutzt, mit den heutigen Werten (z. B. „Sonnenaufgang heute 07:45 Uhr · „Ist es Tag“ gerade: ja“); bei „zur Uhrzeit“ ausgeblendet, ohne Location Control ⚠️ mit Rückfall auf die Uhrzeiten. Folgt dem Umstellen sofort. Rückmeldung Dietmar.

## 0.1.20 (Build 21) — 13.10.2026

- Hausmodus: Es sind nur noch die Felder sichtbar, die zur Auswahl passen — „zur Uhrzeit“ zeigt die Uhrzeit, Sonnenaufgang/-untergang den Versatz, „Ist es Tag“ keins von beiden. Wechselt sofort beim Umstellen. Rückmeldung Dietmar.

## 0.1.19 (Build 20) — 13.10.2026

- Hausmodus/Anwesenheit: Gibt es einen Automatismus „Anwesenheit zusammenfassen“, wird das Feld für eine eigene Anwesenheits-Variable ausgeblendet — dessen Ergebnis nutzt der Hausmodus ohnehin. Ist dort die Ergebnisvariable selbst eingetragen, gilt sie als automatische Quelle (mit Hinweis, dass der Eintrag nicht nötig ist). Steht dort eine fremde Variable, bleibt das Feld sichtbar und hat Vorrang. Rückmeldung Dietmar.

## 0.1.18 (Build 19) — 13.10.2026

- „Anwesenheit zusammenfassen“ nimmt jetzt bis zu 8 Signale auf (vorher 4) — genug für größere Haushalte oder mehrere Signale je Person (z. B. Geofency und WLAN). Entdecken übernimmt entsprechend bis zu 8. Die Platzzahl ist jetzt je Feld festgelegt; alle anderen Mehrfachfelder bleiben bei 4. Wunsch Dietmar.

## 0.1.17 (Build 18) — 13.10.2026

- Neuer Automatismus **🏠 Anwesenheit zusammenfassen**: bis zu 4 Anwesenheitssignale (z. B. Geofency je Person, „Anwesenheit“-Variablen) ergeben eine Variable „Jemand zu Hause“. Sobald einer da ist: sofort „jemand da“; sind alle weg, erst nach einer Wartezeit (Standard 10 min) „niemand da“ — kurzes GPS-Springen schaltet nichts um. Status nennt, wer zu Hause ist; Kommen/Gehen im Protokoll. Entdecken schlägt ihn vor; Fahrzeuge („Zu Hause“ eines Autos), Kalender-Planwerte und Präsenzmelder im Raum zählen nicht. Wunsch Dietmar.
- Hausmodus nutzt das Ergebnis automatisch für „Abwesend“, wenn keine eigene Anwesenheits-Variable eingetragen ist (eine eingetragene hat Vorrang); das Panel zeigt, woher die Anwesenheit kommt.
- Hausmodus: „Tag beginnt“ wahlweise zur Uhrzeit, bei Sonnenaufgang (± Versatz) oder wenn „Ist es Tag“ der Location Control wahr wird; „Abend beginnt“ bei Sonnenuntergang (± Versatz), zur Uhrzeit oder wenn „Ist es Tag“ falsch wird. „Nacht ab“ nach Mitternacht (z. B. 00:30) wird richtig behandelt. Wunsch Dietmar.

## 0.1.16 (Build 17) — 13.10.2026

- Hausmodus-Schalter neu formuliert: „automatisch nach Tageszeit umschalten … (wann genau, legst du darunter fest — z. B. Abend ab Sonnenuntergang)“ — er schaltet nicht zwingend zu festen Zeiten. Rückmeldung Dietmar.

## 0.1.15 (Build 16) — 13.10.2026

- Hausmodus-Automatik ist für neue Instanzen standardmäßig an (bestimmt nur, welcher Modus gilt; schaltet selbst nichts). Bestehende Instanzen behalten ihre Einstellung.
- Verständlicher Schalter: „Hausmodus automatisch umschalten: morgens auf „Tag“, abends auf „Abend“, nachts auf „Nacht“ (Zeiten darunter)“, darunter eine Zustandszeile (folgt dem Schalter sofort); Panel-Überschrift und Zusammenfassung über der Liste zeigen „automatisch“ bzw. „Automatik aus — nur von Hand“. Rückmeldung Dietmar.

## 0.1.14 (Build 15) — 13.10.2026

- Gedächtnis der Automatismen (gemerkte Heizungs-Sollwerte, gelernter Nachlauf, Melderzustände) liegt jetzt in einer versteckten Variable „Gedächtnis (intern)“ statt in einem Attribut — es übersteht damit ein Neueinbinden des Moduls in der Modulverwaltung. Der bisherige Stand wird beim ersten „Übernehmen“ übernommen.
- Sicherheitsnetz beim Start: Steht ein Thermostat noch abgesenkt, obwohl alle Fenster des Automatismus zu sind (z. B. Fenster während eines Updates geschlossen), stellt Automat den gemerkten Sollwert zurück und vermerkt „Beim Start nachgeholt“ im Protokoll. Wunsch Dietmar.

## 0.1.13 (Build 14) — 13.10.2026

- Bewegungslicht lernt aus Fehlabschaltungen: Geht das Licht innerhalb von 3 Minuten nach dem automatischen Ausschalten wieder an (Bewegung oder von Hand), verlängert sich der Nachlauf um die Hälfte (bis zum einstellbaren Höchstwert, Standard 30 min); ohne Fehlabschaltung geht er je Tag um 10 % Richtung Grundwert zurück. Kurz nach dem eigenen Aus zählt der Helligkeitssensor nicht (Restlicht). Anzeige in „Einstellungen“ („🕒 Nachlauf gelernt 4:30 min · 3× zu früh aus (7 Tage)“), im Dialog am Nachlauf-Feld und im Protokoll; abschaltbar. Standardmäßig an — auch für bestehende Bewegungslichter.
- Weitere Anzeichen für Anwesenheit (bis zu 4 Variablen, z. B. Herd-/Dunstabzug-Leistung, Fernseher, Musik): Solange eines aktiv ist (Schalter an bzw. Zahl über der Schwelle), beginnt kein Nachlauf und eine Vorwarnung wird zurückgenommen; sie schalten nie selbst ein.
- Anlass: Dietmars Archiv — Esszimmer 7, Küche 6 Fehlabschaltungen in 3 Tagen.

## 0.1.12 (Build 13) — 13.10.2026

- Impuls-Melder werden erkannt: Sendet ein Melder mindestens 10× „Bewegung“ und nie „keine Bewegung“, steht in „Einstellungen“ „ℹ️ Impuls-Melder erkannt“ und im Dialog direkt am Schalter „Nachlauf bei jeder Bewegungsmeldung“ ein Hinweis mit dem Meldernamen.
- Funkqualität: Jeder Eingriff des Melder-Rückfalls wird je Melder gezählt — „📶 3× Meldung verloren (7 Tage)“ in „Einstellungen“, im Dialog direkt unter dem betroffenen Melder mit Tipp (Empfang, Batterie, Standort), auch in der Übersicht.
- README: Abschnitt „Melder unterschiedlicher Systeme“.

## 0.1.11 (Build 12) — 13.10.2026

- Bewegungslicht: Melder-Rückfall für verlorene „keine Bewegung“-Meldungen (z. B. Z-Wave). Automat lernt je Melder, wie lange „Bewegung“ üblicherweise ansteht — zum Start aus dem Archiv der letzten 3 Tage, danach laufend — und wertet einen Melder nach dem Dreifachen des 90-%-Werts (30 s bis 1 h, ohne Daten 10 min) ohne neue Meldung als still. Steht im Protokoll; eine neue Bewegungsmeldung setzt die Zeit zurück. Fester Wert im Dialog möglich (0 = automatisch), gelernter Wert in der Spalte „Einstellungen“. Anlass: Dietmars Z-Wave-Melder (üblich 10 s, einzelne Fälle 8–15 min).

## 0.1.10 (Build 11) — 13.10.2026

- Wird im Bearbeiten-Dialog ein Variablenfeld geleert, setzt Automat es sofort auf 0 (Symcon lieferte dafür teils 1) — gespeichert wird so eine saubere 0. Wunsch Dietmar.

## 0.1.9 (Build 10) — 13.10.2026

- Leere Variablenfelder: Symcons Auswahlfeld speichert beim Leeren teils den Wert 1 statt 0 — Werte unter 10000 (echte Objekt-IDs sind fünfstellig) gelten jetzt als „nicht gewählt“. Die falsche Meldung „Variable #1 existiert nicht mehr“ verschwindet.
- Bearbeiten-Dialog markiert Problemfelder: Unter jedem Variablenfeld, dessen Variable nicht mehr existiert oder das als Pflichtfeld leer ist, steht ein roter Hinweis; der Abschnitt trägt ⛔, oben steht eine Zusammenfassung. Wählt man eine gültige Variable, verschwindet der Hinweis sofort. Wunsch Dietmar.

## 0.1.8 (Build 9) — 13.10.2026

- Räume: Kurz- und Langform gelten als derselbe Raum — Essen/Esszimmer, Wohnen/Wohnzimmer, Schlafen/Schlafzimmer, Kind/Kinderzimmer, Bad/Badezimmer, Gäste/Gästezimmer, Arbeiten/Arbeitszimmer. Nummern bleiben unterschieden („Kind II“ → „Kinderzimmer II“). Der Raumname folgt Raumstruktur, falls vorhanden. Hinweis Dietmar.

## 0.1.7 (Build 8) — 13.10.2026

- Entdecken: Vorschläge direkt in der Liste anhaken (Spalte „✔“) und mit „Angehakte in die Liste übernehmen“ alle auf einmal anlegen bzw. mit „Angehakte ausblenden“ wegräumen; das separate Auswahlfeld „Vorschlag“ entfällt.
- Räume: Geräte ohne Raum in Raumstruktur, deren Name einen bekannten Raum nennt („Thermostat Kind II“), kommen in genau diesen Raum; Schreibweise aus Raumstruktur („HWR“ statt „Hwr“); „Kind I“ und „Kind II“ werden nicht mehr zusammengelegt.
- Gerät fertig: ein Vorschlag je Gerät, auch wenn es mehrere Leistungsvariablen hat (bevorzugt die ohne „Original“).
- Doppelsteuerung: Die Anwesenheitssimulation gilt nicht mehr als zweiter Regler (ℹ️ mit Tipp, den Automatismus im Hausmodus „Abwesend“ abzuwählen). Rückmeldungen Dietmar.

## 0.1.6 (Build 7) — 13.10.2026

- Entdecken: Vorschläge als sortierbare Liste (Raum, Art, Vorschlag, Warum, Hinweise) statt Textblock; „Ordnen nach“ Raum oder Funktion, Spaltenköpfe Raum/Art gruppieren wie in der Hauptliste; Vorschläge mit Doppelsteuerung gelb.
- Auswahl „Vorschlag“ folgt derselben Ordnung und nennt Raum und Art („Flur · 🚶 Bewegungslicht: …“). Wunsch Dietmar.

## 0.1.5 (Build 6) — 13.10.2026

- Prüfung auf doppelte Steuerung im Bearbeiten-Dialog: jede Fundstelle mit „Öffnen“-Knopf (springt ins Objekt), in eigenem Abschnitt (aufgeklappt, wenn etwas dasselbe schaltet).
- Ereignisse in Klartext statt Symcons automatischem Namen: wo sie hängen (z. B. „unter Skript „Auslösung Alarmsensor Kochen“ (…\\Alarmanlage\\…)“), worauf sie reagieren und was sie tun (schaltet Variable X / startet das Skript); ⚠️ nur, wenn sie nachweislich dieselbe Variable schalten, sonst ℹ️.
- Instanzen mit Modulname und Ort; Module, die Variablen nur weitergeben oder anzeigen (z. B. HomeKit Bridge, Sprachassistenten, Visualisierungen), gelten nicht mehr als zweiter Regler (ℹ️ statt ⚠️). Rückmeldung Dietmar.

## 0.1.4 (Build 5) — 13.10.2026

- Liste der Automatismen: mindestens 12 Zeilen hoch (wächst bis 25), neue Spalte „Einstellungen“ mit den wichtigsten Werten (z. B. „Nachlauf 2:00 min · unter 30 lx (jetzt 12 lx) · 100 %, Nacht 20 %“).
- Gruppieren: Spaltenkopf „Raum“ ordnet nach Raum und darin nach Art, „Art“ nach Funktion und darin nach Raum; „Ordnen nach“ merkt sich die Wahl (Wunsch Dietmar).

## 0.1.3 (Build 4) — 13.10.2026

- Neue Variable „… · Restzeit“ je Automatismus: zeigt, wie lange es noch dauert, bis das Licht ausgeht, die Heizung abgesenkt, eine Meldung gesendet oder die nächste Dämmerungsschaltung fällig ist; wird alle 5 s nachgeführt, solange der Countdown unter einer Stunde liegt, sonst minütlich; leer, wenn nichts ansteht (Wunsch Dietmar).
- Kachel zählt jetzt bis zum eigentlichen Ereignis herunter (vorher bei Vorwarnung bis zum Warnzeitpunkt).

## 0.1.2 (Build 3) — 13.10.2026

- Bewegungslicht: verständlicherer Text für den Schalter „Melder setzt die Variable nie (oder erst sehr spät) auf „aus“ zurück“ und ein Hilfe-Knopf „Wann brauche ich diesen Schalter?“ direkt darunter (Rückmeldung Dietmar aus dem ersten Live-Test).

## 0.1.1 (Build 2) — 13.10.2026

- Räume kommen aus dem umbenannten Toolkit-Modul **Raumstruktur** (vormals Katasteramt): Automat ruft `RAUM_GetStructure` auf, `STRUKT_GetStructure` bleibt als Rückfall, bis alle umgestellt haben.
- Texte nennen die neuen Toolkit-Namen (Raumstruktur, Anwesenheitssimulation, Messwertrechner).

## 0.1.0 (Build 1) — 13.10.2026

Erste Version, nur Prüfstand (noch nicht an einer echten Symcon-Installation geprüft).

- Sechs Automatismen in einer Instanz: Zeitlicht (Treppenlicht), Bewegungslicht, Dämmerungs- und
  Zeitschaltung, Fenster offen → Heizung runter, Wächter „bleibt zu lange so", Gerät fertig.
- Eine Liste mit Bearbeiten-Dialog je Zeile (Art im Dialog wählbar, nur die passenden Felder sichtbar),
  Zustandsspalte, unvollständige Zeilen rot.
- Entdecken: Geräte-Rollen aus Profilen, Darstellungen und Namen, Räume aus Katasteramt oder aus
  Gerätenamen, Vorschläge mit Warnung bei doppelter Steuerung, ausblendbar.
- Katalog mit Hinweis, ob passende Geräte vorhanden sind.
- Querschnitt: Sperre und Dauerlicht als Variablen, globale Pause, Hausmodus (manuell, nach Uhrzeit/
  Sonnenuntergang, nach Anwesenheit), Symcon-Bedingungen, Erkennung von Handbedienung (Echo eigener
  Befehle zählt nicht), Protokoll mit Entscheidungsgründen.
- Meldungen an alle WebFront-/Kachel-Visualisierungen und in die Variable „Letzte Meldung".
- Kachel: Übersicht je Raum mit laufenden Restzeiten, Sperren, Dauerlicht, Hausmodus, Pause, Protokoll.
