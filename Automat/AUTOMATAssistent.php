<?php

declare(strict_types=1);

/**
 * Einrichtungsassistent (nur ab Symcon 9.1: PopupAlert mit Seiten). Eine Seite je Art (Dietmar 02.12.2026).
 *
 * Ablauf: „Arten“ (welche Arten durchgehen) → je angehakter Art eine Seite (Vorschläge abhaken, zwei, drei wichtige
 * Einstellungen) → „Zusammenfassung“. Der Assistent schreibt NIE in die Automatismen-Liste: am Ende steht ein Entwurf im
 * Attribut WizardDraft, und im Formular erscheint der Knopf „Aus dem Assistenten in die Liste“. Erst dieser Knopf fügt die
 * Zeilen ein — über denselben Weg wie „Entdecken → Übernehmen“, der am 02.12.2026 an der Testinstanz #38186 gespeichert hat.
 * Grund: per UpdateFormField(values) aus einem Assistenten gefüllte Listen wurden bei Prognose und Verschattung nicht
 * gespeichert (SUITE.md, Einrichtungsassistent Regel 3); außerdem sieht ein Assistent die offene Liste nicht (Regel 6).
 *
 * Regeln (SUITE.md): Seitenskripte nutzen nur Felder der eigenen Seite; nextPage liest nur eigene Felder oder den
 * Entwurf, den eine FRÜHERE Seite geschrieben hat; UpdateFormField im Assistenten nur auf einfache Felder.
 * Die Zahl der Vorschlags-Plätze je Seite steht beim Formularbau fest (Attribut WizardSlots), damit die Skripte alle
 * Feldnamen kennen. Ab 0.4.3 so viele Plätze wie Vorschläge (höchstens 40): unsichtbare Plätze belegten in der Konsole
 * trotzdem Abstand und schoben die Einstellungen weit nach unten (Dietmar 03.12.2026).
 */
trait AUTOMATAssistent
{
    /** Plätze für Vorschläge je Art-Seite (mehr zeigt die Seite als Hinweis auf „Entdecken“). Keine Konstante: Traits erst ab PHP 8.2. */
    private static function wizSlots(): int
    {
        return 40;
    }

    /** Beschriftung höchstens 40 Zeichen (SUITE.md „Einheitliche Formular-Optik“); der volle Text steht in der Erklärung darunter. */
    private static function wizardShort(string $text): string
    {
        return mb_strlen($text) > 40 ? rtrim(mb_substr($text, 0, 39)) . '…' : $text;
    }

    /** Den Assistenten gibt es erst ab Symcon 9.1 (Seiten im Popup); Mindestversion des Moduls bleibt 9.0. */
    private function wizardAvailable(): bool
    {
        return function_exists('IPS_GetKernelVersion') && version_compare((string)IPS_GetKernelVersion(), '9.1', '>=');
    }

    private function wizardDraft(): array
    {
        $d = json_decode($this->aStr('WizardDraft'), true);
        return is_array($d) ? $d : [];
    }

    private function wizardSaveDraft(array $d): void
    {
        $this->WriteAttributeString('WizardDraft', json_encode($d));
    }

    /** Einstellungsfelder einer Art (Katalog-Definition), in der Reihenfolge von WIZ_FIELDS. */
    private static function wizardFieldDefs(string $type): array
    {
        $by = [];
        foreach (AUTOMATKatalog::fields($type) as $f) {
            if (isset($f['n'])) {
                $by[$f['n']] = $f;
            }
        }
        $out = [];
        foreach (AUTOMATKatalog::WIZ_FIELDS[$type] ?? [] as $n) {
            if (isset($by[$n]) && in_array($by[$n]['k'], ['int', 'float', 'bool'], true)) {
                $out[$n] = $by[$n];
            }
        }
        return $out;
    }

    /** Ausdruck für ein Seitenskript: alle genannten Felder als JSON (Feldname => Wert). */
    private static function wizardJsonOf(array $names): string
    {
        $parts = array_map(function (string $n): string {
            return '"' . $n . '" => $' . $n;
        }, $names);
        return 'json_encode([' . implode(', ', $parts) . '])';
    }

    private static function wizardKindNames(): array
    {
        return array_map(function (string $t): string {
            return 'WK_' . $t;
        }, array_keys(AUTOMATKatalog::types()));
    }

    /** Plätze einer Art-Seite, wie sie beim Formularbau festgelegt wurden (Skripte und Seite müssen übereinstimmen). */
    private function wizardSlotCount(string $type): int
    {
        $m = json_decode($this->aStr('WizardSlots'), true);
        return is_array($m) && isset($m[$type]) ? max(0, min(self::wizSlots(), (int)$m[$type])) : self::wizSlots();
    }

    /** Beim Formularbau: je Art so viele Plätze wie Vorschläge (höchstens 40) merken. */
    private function wizardFixSlots(): void
    {
        $m = array_fill_keys(array_keys(AUTOMATKatalog::types()), 0);
        foreach ($this->sortedSuggestions(0) as $s) {
            $t = (string)$s['type'];
            if (isset($m[$t])) {
                $m[$t] = min(self::wizSlots(), $m[$t] + 1);
            }
        }
        $this->WriteAttributeString('WizardSlots', json_encode($m));
    }

    private function wizardPageNames(string $type): array
    {
        $n = ['WE_' . $type];
        for ($i = 0; $i < $this->wizardSlotCount($type); $i++) {
            $n[] = 'WP_' . $type . '_' . $i;
        }
        foreach (array_keys(self::wizardFieldDefs($type)) as $f) {
            $n[] = 'WS_' . $type . '_' . $f;
        }
        return $n;
    }

    /** Das Popup mit allen Seiten (Formularbau). Öffnet sich bei einer neuen, leeren Instanz einmal von selbst. */
    private function WizardElement(): array
    {
        if (!$this->wizardAvailable()) {
            return [];
        }
        $auto = count($this->rows()) === 0 && !$this->aBool('WizardAutoShown');
        if ($auto) {
            $this->WriteAttributeBoolean('WizardAutoShown', true);
            $this->wizardSaveDraft([]);
            if ($this->aInt('LastDiscoveryTs') === 0) {
                $this->Discover();
            }
        }
        $this->wizardFixSlots();
        $types = array_keys(AUTOMATKatalog::types());
        $pages = [[
            'name' => 'start', 'caption' => AUTOMATText::t('Setup assistant · Kinds'),
            'items' => 'return AUTOMAT_UIWizardItems($id, "start");',
            'onConfirm' => 'AUTOMAT_UIWizardStore($id, "start", ' . self::wizardJsonOf(self::wizardKindNames()) . ');',
            'nextPage' => 'return AUTOMAT_UIWizardNext($id, "start", ' . self::wizardJsonOf(self::wizardKindNames()) . ');',
        ]];
        foreach ($types as $t) {
            $pages[] = [
                'name' => 'k_' . $t, 'caption' => AUTOMATKatalog::label($t),
                'items' => 'return AUTOMAT_UIWizardItems($id, "' . $t . '");',
                'onConfirm' => 'AUTOMAT_UIWizardStore($id, "' . $t . '", ' . self::wizardJsonOf($this->wizardPageNames($t)) . ');',
                // Folgeseite aus dem Entwurf der Seite „Arten“ (frühere Seite, SUITE.md Regel 5 Gegenbefund)
                'nextPage' => 'return AUTOMAT_UIWizardNext($id, "' . $t . '", "{}");',
                'onUndo' => 'AUTOMAT_UIWizardBack($id, "' . $t . '");',
            ];
        }
        $pages[] = [
            'name' => 'summary', 'caption' => AUTOMATText::t('Setup assistant · Summary'),
            'items' => 'return AUTOMAT_UIWizardItems($id, "summary");',
            'onConfirm' => 'echo AUTOMAT_UIWizardFinish($id);',
            'nextPage' => -1,
        ];
        return [
            'type' => 'PopupAlert', 'name' => 'Wizard', 'visible' => $auto,
            'popup' => ['caption' => AUTOMATText::t('Setup assistant'), 'width' => '900px', 'closeCaption' => AUTOMATText::t('Cancel'), 'initialPage' => 'start', 'pages' => $pages],
        ];
    }

    /** Knöpfe im Automatismen-Bereich: Assistent öffnen, Ergebnis übernehmen. */
    private function wizardButtons(): array
    {
        if (!$this->wizardAvailable()) {
            return [];
        }
        $n = $this->wizardPendingCount();
        return [['type' => 'RowLayout', 'items' => [
            ['type' => 'Button', 'caption' => AUTOMATText::t('🧭 Setup assistant'), 'onClick' => 'AUTOMAT_UIWizardOpen($id);'],
            ['type' => 'Button', 'name' => 'WizardApplyBtn', 'visible' => $n > 0, 'caption' => $this->wizardApplyCaption($n),
                'onClick' => '$r = []; foreach ($Automations as $x) { $r[] = $x; } echo AUTOMAT_UIWizardApply($id, json_encode($r));'],
        ]]];
    }

    private function wizardApplyCaption(int $n): string
    {
        return AUTOMATText::t('➕ Add %s automations from the assistant to the list', $n);
    }

    /** Wie viele Automatismen der fertige Entwurf anlegen würde. */
    private function wizardPendingCount(): int
    {
        $d = $this->wizardDraft();
        return empty($d['done']) ? 0 : count($this->wizardPlannedRows($d)[0]);
    }

    /** AUTOMAT_UIWizardOpen($id) — Knopf „Einrichtungsassistent“: frisch suchen, Entwurf leeren, Popup ab Seite 1 öffnen. */
    public function UIWizardOpen(): void
    {
        if ($this->now() - $this->aInt('LastDiscoveryTs') > 600) {
            $this->Discover();
        }
        $this->wizardSaveDraft([]);
        $this->UpdateFormField('Wizard', 'popup.initialPage', 'start');
        $this->UpdateFormField('Wizard', 'visible', true);
    }

    /** Vorschläge einer Art, wie die Seite sie zeigt (gemerkt, damit Platz i später den richtigen Vorschlag meint). */
    private function wizardSuggestionsOf(string $type): array
    {
        return array_values(array_filter($this->sortedSuggestions(0), function ($s) use ($type) {
            return (string)$s['type'] === $type;
        }));
    }

    /** AUTOMAT_UIWizardItems($id, $page): array — Inhalt einer Seite, gebaut beim Anzeigen. */
    public function UIWizardItems(string $page): array
    {
        $d = $this->wizardDraft();
        if ($page === 'start') {
            return $this->wizardStartItems($d);
        }
        if ($page === 'summary') {
            return $this->wizardSummaryItems($d);
        }
        if (!AUTOMATKatalog::has($page)) {
            return [['type' => 'Label', 'caption' => '?']];
        }
        return $this->wizardKindItems($page, $d);
    }

    private function wizardExisting(string $type): array
    {
        return array_values(array_filter($this->rows(), function ($r) use ($type) {
            return (string)($r['Type'] ?? '') === $type;
        }));
    }

    private function wizardStartItems(array $d): array
    {
        $items = [
            ['type' => 'Label', 'caption' => AUTOMATText::t('The assistant goes through the kinds of automations one page at a time. Tick the kinds you want to look at — kinds with suggestions from your devices are already ticked.')],
            ['type' => 'Label', 'caption' => AUTOMATText::t('Nothing is created or switched in the assistant. At the end a button appears in the form that adds the chosen automations to the list; they only work after "Apply changes".')],
        ];
        $chosen = (array)($d['kinds'] ?? []);
        foreach (AUTOMATKatalog::categories() as $cat => $catLabel) {
            $items[] = ['type' => 'Label', 'caption' => $catLabel, 'bold' => true];
            foreach (AUTOMATKatalog::types() as $t => $def) {
                if ($def['cat'] !== $cat) {
                    continue;
                }
                $n = count($this->wizardSuggestionsOf($t));
                $have = count($this->wizardExisting($t));
                $info = ($n > 0 ? AUTOMATText::t('%s suggestions', $n) : AUTOMATText::t('no suggestions'))
                    . ($have > 0 ? AUTOMATText::t(', %s already set up', $have) : '');
                // Beschriftung = Art (höchstens 40 Zeichen, SUITE.md), Zahlen als Erklärung darunter
                $items[] = ['type' => 'CheckBox', 'name' => 'WK_' . $t, 'caption' => AUTOMATKatalog::label($t),
                    'value' => $chosen !== [] ? in_array($t, $chosen, true) : $n > 0];
                $items[] = ['type' => 'Label', 'name' => 'WK_' . $t . 'Hint', 'caption' => '      ' . $info];
            }
        }
        return $items;
    }

    private function wizardKindItems(string $t, array $d): array
    {
        $def = AUTOMATKatalog::types()[$t];
        $sugg = $this->wizardSuggestionsOf($t);
        $slots = $this->wizardSlotCount($t);
        // Gezeigte Vorschläge merken: Platz i gehört zu diesem Schlüssel
        $d['shown'][$t] = array_map(function ($s) {
            return (string)$s['key'];
        }, array_slice($sugg, 0, $slots));
        $this->wizardSaveDraft($d);
        $prev = (array)($d['pick'][$t] ?? []);
        $items = [['type' => 'Label', 'caption' => $def['desc']]];
        $have = $this->wizardExisting($t);
        if ($have !== []) {
            $names = array_map(function ($r) {
                return (string)($r['Name'] ?? '');
            }, array_slice($have, 0, 8));
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('✅ Already set up: %s', implode(', ', $names) . (count($have) > 8 ? ' …' : ''))];
        }
        $houseWide = in_array($t, AUTOMATErkennung::HOUSE_WIDE, true);
        if ($sugg !== []) {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('Suggestions from your devices — ticked ones are created:'), 'bold' => true];
        } elseif ($houseWide && $have !== []) {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('One automation of this kind covers the whole house. New devices are added there with ✏️.')];
        } else {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('No matching devices found.')];
        }
        for ($i = 0; $i < $slots; $i++) {
            $s = $sugg[$i] ?? null;
            $warn = $s !== null ? array_values(array_filter((array)$s['conflicts'], function ($c) {
                return strpos((string)$c, '⚠️') === 0;
            })) : [];
            $room = $s !== null ? (trim((string)$s['room']) ?: AUTOMATText::t('no room')) : '';
            $val = $s !== null ? (array_key_exists($s['key'], $prev) ? (bool)$prev[$s['key']] : $warn === []) : false;
            // Beschriftung = Name des künftigen Automatismus (kurz), Raum und Vorschlag als Erklärung darunter (SUITE.md)
            $items[] = ['type' => 'CheckBox', 'name' => 'WP_' . $t . '_' . $i, 'visible' => $s !== null, 'value' => $val,
                'caption' => $s !== null ? self::wizardShort((string)($s['row']['Name'] ?? $s['title'])) : ''];
            // Erklärung: Begründung des Vorschlags (welche Geräte, welche Werte), sonst der Titel
            $hint = $s !== null ? $room . ' · ' . (trim((string)($s['why'] ?? '')) ?: $s['title']) : '';
            if ($warn !== []) {
                $hint .= "\n" . mb_substr((string)$warn[0], 0, 200) . (count($warn) > 1 ? AUTOMATText::t(' (+%s more)', count($warn) - 1) : '');
            }
            $items[] = ['type' => 'Label', 'name' => 'WP_' . $t . '_' . $i . 'Hint', 'visible' => $s !== null, 'caption' => $hint];
        }
        if (count($sugg) > $slots) {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('ℹ️ %s more suggestions of this kind are in "🔎 Discover".', count($sugg) - $slots)];
        }
        $emptyShown = $sugg === [] && !($houseWide && $have !== []);
        $items[] = ['type' => 'CheckBox', 'name' => 'WE_' . $t, 'visible' => $emptyShown,
            'caption' => AUTOMATText::t('Create an empty automation'), 'value' => (bool)($d['empty'][$t] ?? false)];
        $items[] = ['type' => 'Label', 'name' => 'WE_' . $t . 'Hint', 'visible' => $emptyShown,
            'caption' => AUTOMATText::t('Create an empty automation of this kind anyway (enter the devices afterwards with ✏️)')];
        $fields = self::wizardFieldDefs($t);
        if ($fields !== []) {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('Settings for the automations created here (changeable later with ✏️):'), 'bold' => true];
        }
        foreach ($fields as $n => $f) {
            $v = $d['set'][$t][$n] ?? $f['d'];
            $el = ['name' => 'WS_' . $t . '_' . $n, 'caption' => $f['c']];
            if ($f['k'] === 'bool') {
                $items[] = $el + ['type' => 'CheckBox', 'value' => (bool)$v];
            } else {
                $items[] = $el + ['type' => 'NumberSpinner', 'value' => $f['k'] === 'float' ? (float)$v : (int)$v, 'digits' => $f['k'] === 'float' ? 1 : 0,
                    'suffix' => $f['suffix'] ?? '', 'minimum' => $f['min'] ?? 0, 'maximum' => $f['max'] ?? 100000];
            }
            if (isset($f['h'])) {
                $items[] = ['type' => 'Label', 'name' => 'WS_' . $t . '_' . $n . 'Hint', 'caption' => $f['h']];
            }
        }
        return $items;
    }

    /** AUTOMAT_UIWizardStore($id, $page, $json) — Eingaben einer Seite in den Entwurf (onConfirm). */
    public function UIWizardStore(string $page, string $json): void
    {
        $v = json_decode($json, true);
        $v = is_array($v) ? $v : [];
        $d = $this->wizardDraft();
        if ($page === 'start') {
            $d['kinds'] = self::wizardKindsFrom($v);
            $this->wizardSaveDraft($d);
            return;
        }
        if (!AUTOMATKatalog::has($page)) {
            return;
        }
        $shown = (array)($d['shown'][$page] ?? []);
        $d['pick'][$page] = [];
        foreach ($shown as $i => $key) {
            $d['pick'][$page][$key] = (bool)($v['WP_' . $page . '_' . $i] ?? false);
        }
        $d['empty'][$page] = (bool)($v['WE_' . $page] ?? false);
        $d['set'][$page] = [];
        foreach (self::wizardFieldDefs($page) as $n => $f) {
            if (!array_key_exists('WS_' . $page . '_' . $n, $v)) {
                continue;
            }
            $x = $v['WS_' . $page . '_' . $n];
            $d['set'][$page][$n] = $f['k'] === 'bool' ? (bool)$x : ($f['k'] === 'float' ? (float)$x : (int)$x);
        }
        $this->wizardSaveDraft($d);
    }

    private static function wizardKindsFrom(array $v): array
    {
        $k = [];
        foreach (array_keys(AUTOMATKatalog::types()) as $t) {
            if (!empty($v['WK_' . $t])) {
                $k[] = $t;
            }
        }
        return $k;
    }

    /**
     * AUTOMAT_UIWizardNext($id, $page, $json): string — Folgeseite. Auf „Arten“ aus den eigenen Häkchen ($json),
     * danach aus dem Entwurf, den „Arten“ geschrieben hat.
     */
    public function UIWizardNext(string $page, string $json): string
    {
        if ($page === 'start') {
            $v = json_decode($json, true);
            $kinds = self::wizardKindsFrom(is_array($v) ? $v : []);
        } else {
            $kinds = (array)($this->wizardDraft()['kinds'] ?? []);
        }
        $types = array_keys(AUTOMATKatalog::types());
        $after = $page === 'start' ? -1 : (int)array_search($page, $types, true);
        foreach ($types as $i => $t) {
            if ($i > $after && in_array($t, $kinds, true)) {
                return 'k_' . $t;
            }
        }
        return 'summary';
    }

    /** AUTOMAT_UIWizardBack($id, $page) — „Zurück“: gemerkte Eingaben wieder einsetzen (nur einfache Felder). */
    public function UIWizardBack(string $page): void
    {
        $d = $this->wizardDraft();
        if (!AUTOMATKatalog::has($page)) {
            return;
        }
        foreach ((array)($d['shown'][$page] ?? []) as $i => $key) {
            if (array_key_exists($key, (array)($d['pick'][$page] ?? []))) {
                $this->UpdateFormField('WP_' . $page . '_' . $i, 'value', (bool)$d['pick'][$page][$key]);
            }
        }
        if (isset($d['empty'][$page])) {
            $this->UpdateFormField('WE_' . $page, 'value', (bool)$d['empty'][$page]);
        }
        foreach ((array)($d['set'][$page] ?? []) as $n => $x) {
            $this->UpdateFormField('WS_' . $page . '_' . $n, 'value', $x);
        }
    }

    /**
     * Was der Entwurf anlegen würde: [Zeilen, Hinweise]. Nur Arten, die auf „Arten“ angehakt waren; Vorschläge, die es
     * inzwischen nicht mehr gibt (angelegt, ausgeblendet), fallen mit Hinweis weg.
     */
    private function wizardPlannedRows(array $d): array
    {
        $byKey = [];
        foreach ($this->suggestions() as $s) {
            $byKey[(string)$s['key']] = $s;
        }
        $rows = [];
        $notes = [];
        foreach ((array)($d['kinds'] ?? []) as $t) {
            if (!AUTOMATKatalog::has((string)$t)) {
                continue;
            }
            $set = (array)($d['set'][$t] ?? []);
            foreach ((array)($d['pick'][$t] ?? []) as $key => $on) {
                if (!$on) {
                    continue;
                }
                if (!isset($byKey[$key])) {
                    $notes[] = AUTOMATText::t('A suggestion of the kind "%s" no longer exists and is skipped.', AUTOMATKatalog::label((string)$t));
                    continue;
                }
                $rows[] = $set + $byKey[$key]['row'];
            }
            if (!empty($d['empty'][$t])) {
                $row = AUTOMATKatalog::defaults((string)$t);
                $row['Name'] = AUTOMATKatalog::types()[$t]['label'];
                $row['Room'] = '';
                $rows[] = $set + $row;
            }
        }
        return [$rows, $notes];
    }

    private function wizardSummaryItems(array $d): array
    {
        [$rows, $notes] = $this->wizardPlannedRows($d);
        $items = [];
        if ($rows === []) {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('Nothing ticked — no automation will be created. Go back or close the assistant.')];
        } else {
            $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('These %s automations are prepared:', count($rows)), 'bold' => true];
            foreach (array_slice($rows, 0, 40) as $r) {
                $room = trim((string)($r['Room'] ?? ''));
                $items[] = ['type' => 'Label', 'caption' => '• ' . AUTOMATKatalog::label((string)$r['Type']) . ': ' . (string)($r['Name'] ?? '') . ($room !== '' ? ' (' . $room . ')' : '')];
            }
            if (count($rows) > 40) {
                $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('… and %s more.', count($rows) - 40)];
            }
        }
        foreach (array_unique($notes) as $n) {
            $items[] = ['type' => 'Label', 'caption' => 'ℹ️ ' . $n];
        }
        $items[] = ['type' => 'Label', 'caption' => AUTOMATText::t('After "OK", click "➕ Add … from the assistant to the list" in the form, check the new rows and then "Apply changes".')];
        return $items;
    }

    /** AUTOMAT_UIWizardFinish($id): string — „OK“ auf der Zusammenfassung: Entwurf fertig, Knopf im Formular zeigen. */
    public function UIWizardFinish(): string
    {
        $d = $this->wizardDraft();
        $d['done'] = true;
        $this->wizardSaveDraft($d);
        $n = count($this->wizardPlannedRows($d)[0]);
        $this->UpdateFormField('WizardApplyBtn', 'caption', $this->wizardApplyCaption($n));
        $this->UpdateFormField('WizardApplyBtn', 'visible', $n > 0);
        return $n > 0
            ? AUTOMATText::t('✅ %s automations prepared. Now click "➕ Add %s automations from the assistant to the list" in the form.', $n, $n)
            : AUTOMATText::t('ℹ️ Nothing was ticked.');
    }

    /**
     * AUTOMAT_UIWizardApply($id, $rowsJson): string — Knopf im Formular: vorbereitete Automatismen in die OFFENE Liste
     * einfügen (wie „Entdecken → Übernehmen“; gespeichert wird erst mit „Änderungen übernehmen“).
     */
    public function UIWizardApply(string $rowsJson): string
    {
        $d = $this->wizardDraft();
        [$rows, $notes] = $this->wizardPlannedRows($d);
        if (empty($d['done']) || $rows === []) {
            $this->UpdateFormField('WizardApplyBtn', 'visible', false);
            return AUTOMATText::t('ℹ️ The assistant has nothing prepared (any more).');
        }
        $this->wizardSaveDraft([]);
        $this->UpdateFormField('WizardApplyBtn', 'visible', false);
        $res = $this->insertRows($rows, $rowsJson, AUTOMATText::t('%s automations from the assistant', count($rows)));
        return $res . (count($notes) > 0 ? "\n" . implode("\n", array_unique($notes)) : '');
    }
}
