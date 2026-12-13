<?php use App\Turnier\Service\TurnierFormService;

?>

<div class="w3-panel w3-card-4">
    <h3 id="result" class="w3-text-secondary">Turnierblock</h3>
    <div class="w3-panel w3-leftbar w3-border-grey w3-light-grey">
        <p>
            Ein Turnier kann automatisch um einen Block nach oben oder unten erweitert werden.
            Beim Übergang in die Setzphase wird zuerst die passende Blockzugehörigkeit getestet und im Anschluss das Turnier erweitert. 
        </p>
        <p>
            Danach erfolgt eine weitere Prüfung. Eine automatische Erweiterung auf ein ABCDEF Turnier ist nicht möglich. 
            Diese muss manuell in den eigenen Turnieren unter "Turnier bearbeiten" erfolgen.
        </p>
        <?php if (isset($turnier)): ?>
        <p>
            <b><?= Html::link(link: "tc_turnier_erweitern.php?turnier_id=" . $turnier->id(), bezeichnung: "Turnierblock hier in der Setzphase erweitern.", icon: "launch") ?></b>
        </p>
        <?php endif; ?>
        <p>
            Es gibt Fälle, in denen die automatische Erweiterung eingerichtet ist, aber nur durchgeführt wird. 
            Beispiel: Handelt es sich beim Übergang in die Setzphase um ein A- oder AB-Turnier, dann ist eine Erweiterung um den nächsten höheren Block nicht möglich.
        </p>
    </div>

    <?php if ($art_block_split ?? false): ?>
    <!-- LA: Turnierart und Turnierblock getrennt bearbeiten -->
    <?php
        $art_options = [
            'I' => 'Blockeigenes Turnier (I)',
            'II' => 'Blockhöheres Turnier (II)',
            'fixed' => 'Fixierter Turnierblock',
            'final' => 'Abschlussturnier',
            'spass' => 'Spaßturnier',
        ];
        $block_options = Config::BLOCK_ALL;
        if (($turnier_block ?? null) !== null && !in_array($turnier_block, $block_options, true)) {
            $block_options[] = $turnier_block; // Unbekannten aktuellen Block trotzdem anzeigen
        }
        ?>
    <div>
        <p>
            <label class="w3-text-primary" for="art">Turnierart<span class="w3-text-secondary">*</span></label>
            <select required class="w3-select w3-border w3-border-primary w3-padding" id="art" name="art">
                <?php foreach ($art_options as $value => $label): ?>
                    <option <?php if (($turnier_art ?? '') === $value): ?> selected <?php endif; ?> value="<?= $value ?>"><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label class="w3-text-primary" for="block">Turnierblock</label>
            <select class="w3-select w3-border w3-border-primary w3-padding" id="block" name="block">
                <option <?php if (($turnier_block ?? null) === null): ?> selected <?php endif; ?> value="">Kein Block</option>
                <?php foreach ($block_options as $block): ?>
                    <option <?php if (($turnier_block ?? null) === $block): ?> selected <?php endif; ?> value="<?= e($block) ?>"><?= e($block) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p class="w3-small w3-text-grey">
            Ausrichterblock: <?= e($ausrichter_block) ?>.
            I: Turnierblock = Ausrichterblock. II: Turnierblock höher als Ausrichterblock.
        </p>
    </div>
    <?php else: ?>
    <div>
        <p>
            <label class="w3-text-primary" for="art_block">Turnierblock<span class="w3-text-secondary">*</span></label>
            <select required <?php if (!$turnier_from_form && !TurnierFormService::isEditable('art_block', $turnier)): ?> disabled <?php endif; ?> class="w3-select w3-border w3-border-primary w3-padding" id="art_block" name="art_block">
                <option value="" disabled selected>Wähle einen Turnierblock</option>
                <!-- Blockhöhere Turniere -->
                <?php foreach ($block_higher as $block): ?>
                    <option <?php if (($turnier_art_block ?? '') === 'II_' . $block): ?> selected <?php endif; ?> value='II_<?=$block?>'><?=$block?>: Blockhöheres Turnier (II)</option>
                <?php endforeach; ?>
                <!-- Blockeigenes Turnier -->
                <option <?php if (($turnier_art_block ?? '') === 'I_' . $ausrichter_block) {?> selected <?php } ?> value=I_<?= $ausrichter_block ?>><?= $ausrichter_block?>: Blockeigenes Turnier (I)</option>
                <?php if (Helper::$ligacenter): ?>
                    <!-- LA: Turnier mit fixiertem Block -->
                    <?php foreach (Config::BLOCK as $block): ?>
                        <option <?php if (($turnier_art_block ?? '') === 'fixed_' . $block): ?> selected <?php endif; ?> value='fixed_<?=$block?>'><?=$block?>: Fixierter Turnierblock</option>
                    <?php endforeach; ?>
                    <!-- LA: Abschlussturnier -->
                    <option <?php if (($turnier_art_block ?? '') === 'final') {?> selected <?php } ?> value='final'>Abschlussturnier</option>
                <?php endif; ?>
                <!-- Spaßturnier -->
                <option <?php if (($turnier_art_block ?? '') === 'spass') {?> selected <?php } ?> value="spass">Spaßturnier</option>
            </select>
        </p>
    </div>
    <?php endif; ?>

    <div id="immediately_open_div">
        <p>
            <label class="w3-text-primary" for="sofort_oeffnen">Automatische Erweiterung des Turniers<span class="w3-text-secondary">*</span></label>
            <select required <?php if (!TurnierFormService::isEditable('sofort_oeffnen', $turnier)): ?> disabled <?php endif; ?> class="w3-select w3-border w3-border-primary w3-padding" id="sofort_oeffnen" name="sofort_oeffnen">
                <option value="" disabled selected>Wähle eine Option</option>
                <option <?php if (($sofort_oeffnen ?? '') == 'higher') {?> selected <?php } ?> value="higher">Automatisch einen Block nach oben erweitern</option>
                <option <?php if (($sofort_oeffnen ?? '') == 'lower') {?> selected <?php } ?> value="lower">Automatisch einen Block nach unten erweitern</option>
                <option <?php if (($sofort_oeffnen ?? '') == 'none') {?> selected <?php } ?> value="none">Keine automatische Erweiterung vornehmen</option>
            </select>
        </p>
    </div>

    <p>
        <span class="w3-text-secondary">*</span>Pflichtfeld
    </p>

</div>