<?php
/*
 * Zusatzfunktionen
 * 1. Zehn wachsende Level mit unterschiedlichen Gegnern und Endboss.
 * 2. Fähigkeiten und Inventar mit Doppelsprung, Dash, Wurfsternen und Heiltränken.
 * 3. Hintergrundmusik und Soundeffekte mit getrennten Lautstärkereglern.
 * 4. Automatischer lokaler Checkpoint zum Fortsetzen ab Levelbeginn.
 */
$levels = require __DIR__ . '/levels.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#121426">
    <title>Ninja Arashi – Schattenpfad</title>
    <link rel="stylesheet" href="css/game.css">
</head>
<body>
<main id="game">
    <canvas id="g" aria-label="Spielfeld von Ninja Arashi"></canvas>
    <header class="hud">
        <div class="hud-left">
            <div class="eyebrow" id="level-number">LEVEL 01 / 10</div>
            <div id="level-name">Bambuswald</div>
            <div class="meters">
                <div class="health" role="meter" aria-label="Lebenspunkte" aria-valuemin="0" aria-valuemax="100" aria-valuenow="100"><span id="health-bar"></span></div>
                <div id="health-label">100 HP</div>
            </div>
        </div>
        <div class="hud-right">
            <div id="score">0 PUNKTE</div>
            <div id="remaining">3 Gegner übrig</div>
            <button type="button" id="pause" title="Pause" aria-label="Pause"></button>
            <button type="button" id="fullscreen" aria-label="Vollbild umschalten" aria-pressed="false" title="Vollbild umschalten">⛶</button>
            <button type="button" id="sound" aria-label="Ton stummschalten" aria-pressed="false" title="Ton stummschalten">♪</button>
            <button type="button" id="settings" aria-label="Einstellungen" title="Einstellungen">⚙</button>
            <button type="button" id="help" aria-label="Spielhilfe" title="Spielhilfe">?</button>
        </div>
        <div class="route" aria-hidden="true"><span id="progress"></span></div>
        <div id="notice" class="notice" role="status" hidden></div>
    </header>

    <section id="overlay" class="overlay" aria-labelledby="screen-title">
        <div class="panel">
            <p id="screen-tag" class="eyebrow">10 LEVEL · DER SCHATTENPFAD</p>
            <h1 id="screen-title">Ninja Arashi</h1>
            <p id="screen-text">Durchquere den Schattenpfad. Besiege alle Gegner, um das nächste Tor zu öffnen.</p>
            <div class="menu-actions">
                <button type="button" id="screen-action">Neue Reise</button>
                <button type="button" id="continue" class="secondary" hidden>Fortsetzen</button>
            </div>
            <p id="save-info" class="save-info">Automatischer Checkpoint am Beginn jedes Levels.</p>
            <div class="menu-links">
                <button type="button" id="menu-settings" class="secondary">Ton einstellen</button>
                <button type="button" id="menu-help" class="secondary">Spielhilfe</button>
            </div>
            <p class="keyboard-help">← → Laufen · Leertaste Springen · X Schwert · C Spezialangriff · V Wurfstern · H Heiltrank · Esc Pause</p>
            <p class="touch-help">Pfeile zum Laufen · ⬆ Springen · ⚔ Schwert · ✦ Spezialangriff · ★ Wurfstern · + Heiltrank</p>
        </div>
    </section>

    <footer class="controls" aria-label="Touch-Steuerung">
        <div class="direction">
            <button type="button" data-key="ArrowLeft" aria-label="Links">◀</button>
            <button type="button" data-key="ArrowRight" aria-label="Rechts">▶</button>
        </div>
        <div class="actions">
            <button type="button" data-key="ShiftLeft" id="dash" aria-label="Dash" hidden>➜</button>
            <button type="button" data-key="KeyV" id="star" aria-label="Wurfstern">★</button>
            <button type="button" data-key="KeyH" id="potion" aria-label="Heiltrank">+</button>
            <button type="button" data-key="KeyC" id="special" aria-label="Spezialangriff">✦</button>
            <button type="button" data-key="KeyX" aria-label="Schwert">⚔</button>
            <button type="button" data-key="Space" aria-label="Springen">⬆</button>
        </div>
    </footer>
    <aside class="abilities" aria-label="Fähigkeiten">
        <span id="dash-status" hidden>⇧ Dash</span>
        <span id="jump-status" hidden>⤒ Doppelsprung</span>
        <span id="special-status">C Spezialangriff</span>
        <span id="star-status">V Sterne 8</span>
        <span id="potion-status">H Tränke 2</span>
    </aside>
    <dialog id="settings-dialog" aria-labelledby="settings-title">
        <div class="dialog-heading"><h2 id="settings-title">Klang des Schattenpfads</h2><button type="button" data-close="settings-dialog" aria-label="Einstellungen schließen">×</button></div>
        <p>Musik und Effekte werden direkt im Spiel erzeugt.</p>
        <label for="music-volume">Musik <output id="music-value">22 %</output></label>
        <input id="music-volume" type="range" min="0" max="100" step="1" value="22">
        <label for="effects-volume">Soundeffekte <output id="effects-value">55 %</output></label>
        <input id="effects-volume" type="range" min="0" max="100" step="1" value="55">
        <label class="mute-option"><input id="mute" type="checkbox"> Gesamten Ton ausschalten</label>
        <button type="button" id="sound-test">Sound testen</button>
        <p id="audio-info" class="small-note" role="status">Die Einstellungen gelten für diesen Browser.</p>
    </dialog>
    <dialog id="help-dialog" aria-labelledby="help-title">
        <div class="dialog-heading"><h2 id="help-title">Dein Weg durch die Schatten</h2><button type="button" data-close="help-dialog" aria-label="Spielhilfe schließen">×</button></div>
        <p>Besiege alle Gegner und erreiche das Tor rechts. Schriftrollen heilen und bringen Punkte.</p>
        <dl class="help-list">
            <dt>← →</dt><dd>Laufen und Blickrichtung ändern</dd>
            <dt>Leertaste</dt><dd>Springen. Loslassen und in der Luft erneut drücken für den Doppelsprung.</dd>
            <dt>X / C</dt><dd>Schwert / Spezialangriff mit größerer Reichweite</dd>
            <dt>V / H</dt><dd>Wurfstern werfen / Heiltrank mit 35 Lebenspunkten trinken</dd>
            <dt>Umschalt</dt><dd>Dash ab Level 4</dd>
            <dt>Esc</dt><dd>Pause oder ein geöffnetes Hilfefenster schließen</dd>
        </dl>
        <p>Jedes Level beginnt mit 8 Wurfsternen und 2 Heiltränken. Gefallene Gegner hinterlassen abwechselnd Nachschub. Laufe darüber, um ihn einzusammeln.</p>
        <p>Schildgegner blocken Schwerthiebe und Wurfsterne von vorn. Nutze den Spezialangriff oder greife von hinten an. Der Endboss in Level 10 wird bei halben Lebenspunkten schneller.</p>
        <p>Der Checkpoint speichert das zuletzt betretene Level und die Punkte vom Levelbeginn lokal in diesem Browser. „Fortsetzen“ beginnt dieses Level erneut. Eine neue Reise ersetzt den bisherigen Checkpoint.</p>
    </dialog>
</main>
<script id="level-data" type="application/json"><?= json_encode($levels, JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?></script>
<script src="js/game.js" type="module"></script>
</body>
</html>
