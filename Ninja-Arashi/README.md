# Ninja Arashi – Schattenpfad

Ein 2D-Browserspiel mit zehn Levels. PHP erstellt die Level und Gegner als Objekte. JavaScript steuert das Spiel und zeichnet es im Canvas.

## Start mit XAMPP

1. Die ZIP-Datei entpacken.
2. Den Ordner `Ninja-Arashi` nach `C:\xampp\htdocs\` kopieren. Wenn dort bereits eine Version liegt, den neuen Ordner zum Beispiel `Ninja-Arashi-10-Level` nennen.
3. Apache im XAMPP Control Panel starten.
4. Im Browser `http://localhost/Ninja-Arashi/` öffnen. Bei einem anderen Ordnernamen die URL entsprechend anpassen.

Voraussetzungen sind PHP ab 7.3 und ein aktueller Browser. Eine Datenbank ist nicht nötig.

## Steuerung

| Aktion | Tastatur | Touch |
| --- | --- | --- |
| Laufen | Pfeiltasten links und rechts | ◀ und ▶ |
| Springen | Leertaste | ⬆ |
| Schwert | X | ⚔ |
| Spezialangriff | C | ✦ |
| Wurfstern | V | Taste mit Stern |
| Heiltrank | H | Taste mit Plus |
| Dash ab Level 4 | Umschalttaste | ➜ |
| Doppelsprung ab Level 1 | In der Luft erneut Leertaste drücken | In der Luft erneut ⬆ tippen |
| Pause | Esc | Ⅱ |

Das Spiel nutzt die gesamte Browserfläche. Über die Schaltfläche ⛶ lässt sich der Vollbildmodus aktivieren, wenn der Browser ihn anbietet.

## Spielregeln

- Besiege alle Gegner und gehe durch das Tor am rechten Ende der Strecke. Die Strecken werden mit jedem Level um 240 Spieleinheiten länger.
- Schriftrollen bringen Punkte und stellen Lebenspunkte wieder her. Beim Eintritt in ein neues Level starten die Lebenspunkte wieder bei 100.
- Schildgegner reduzieren den Schaden von Schwerthieben von vorn. Der Spezialangriff funktioniert auch gegen den Schild.
- Bei Game Over kannst du das aktuelle Level wiederholen. Die Punkte und Fähigkeiten vom Beginn dieses Levels bleiben erhalten.
- Der Endboss wartet in Level 10 und wird bei halben Lebenspunkten schneller.
- Pro Level stehen zu Beginn 8 Wurfsterne und 2 Heiltränke bereit. Wurfsterne verursachen 32 Schaden. Ein Trank heilt bis zu 35 Lebenspunkte, höchstens bis 100. Bei voller Gesundheit wird kein Trank verbraucht.
- Gegner hinterlassen abwechselnd Wurfstern-Nachschub und einen Heiltrank. Darüberlaufen sammelt den Gegenstand ein. Es können höchstens 20 Sterne und 3 Tränke getragen werden.
- Schildgegner reduzieren auch Wurfstern-Schaden von vorn.

## Projektstruktur

| Datei | Aufgabe |
| --- | --- |
| `index.php` | Lädt die Level und gibt die HTML-Seite samt Leveldaten als JSON aus |
| `levels.php` | Erstellt die zehn `Level`-Objekte und ihre `Enemy`-Objekte |
| `src/Level.php`, `src/Enemy.php` | PHP-Klassen für die Level- und Gegnerdaten |
| `js/game.js` | Steuerung, Spielfigur, Gegner, Kampf und Levelwechsel |
| `js/view.js` | Kamera, Grafik und Animationen |
| `css/game.css` | Layout, Vollbildfläche und Touch-Steuerung |

## Musik und Sound

Über das Zahnrad oder „Ton einstellen“ öffnen sich getrennte Regler für Musik und Effekte. Die Notentaste schaltet den gesamten Ton ein oder aus. Die eigenen synthetischen Klänge werden mit der Web-Audio-Funktion des Browsers erzeugt. Der Ton startet nach „Neue Reise“ oder „Fortsetzen“. Bei Pause, Hilfe oder Einstellungen stoppt die Musik. Audioeinstellungen bleiben lokal im Browser gespeichert, soweit der Browser dies erlaubt.

## Checkpoints

Das Spiel speichert automatisch am Anfang jedes betretenen Levels die Levelnummer und die Punkte vom Levelbeginn. Nach einem Neuladen erscheint „Fortsetzen“. Damit startet das zuletzt betretene Level erneut mit 100 Lebenspunkten, 8 Wurfsternen und 2 Tränken. Positionen und bereits besiegte Gegner innerhalb des Levels werden beim Fortsetzen zurückgesetzt. Eine neue Reise ersetzt den Checkpoint, ein Gesamtsieg entfernt ihn.

Der Checkpoint gehört zu diesem Browserprofil und dieser Website-Adresse. Gesperrter Browserspeicher wird abgefangen und im Menü gemeldet. Das Spiel bleibt dann spielbar. Auf einem anderen Gerät oder nach Löschen der Browserdaten steht der Checkpoint nicht zur Verfügung.

## Neue Dateien

- js/audio.js erzeugt Musik und Ereignis-Soundeffekte und regelt die Lautstärke.
- js/storage.js liest, prüft und speichert Checkpoints und Audioeinstellungen.
- Die größeren Zusatzfunktionen sind am Anfang von index.php kommentiert.

## Vorlage für das spätere Nutzerhandbuch

Die bereitgestellten Beispielseiten eines Spielehandbuchs dienen als Gestaltungsreferenz. Für Ninja Arashi sind eine illustrierte Tastaturübersicht, beschriftete Screenshots der Anzeigen, Gegnerporträts, Fähigkeiten sowie eigene Abschnitte zu Ton und Checkpoints vorgesehen. Die Anleitung muss die tatsächlichen Tasten und Funktionen dieser Version beschreiben.
