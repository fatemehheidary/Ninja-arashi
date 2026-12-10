/**
 * Eigene synthetische Musik und Effekte. Keine externen Audiodateien.
 * Der AudioContext wird erst durch eine bewusste Benutzereingabe aktiviert.
 */
export class GameAudio {
    constructor(settings) {
        this.settings = { ...settings };
        this.context = null;
        this.active = false;
        this.timer = null;
        this.notes = new Set();
        this.step = 0;
        this.level = 1;
    }

    unlock() {
        try {
            if (!this.context) {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return false;
                this.context = new AudioContext();
                this.master = this.context.createGain();
                this.effects = this.context.createGain();
                this.music = this.context.createGain();
                this.master.connect(this.context.destination);
                this.effects.connect(this.master);
                this.music.connect(this.master);
                this.setSettings(this.settings);
            }
            if (this.context.state === 'suspended') this.context.resume().catch(() => {});
            return true;
        } catch {
            return false;
        }
    }

    setSettings(settings) {
        this.settings = { ...settings };
        if (!this.context) return;
        const now = this.context.currentTime;
        this.master.gain.setTargetAtTime(settings.muted ? 0 : .65, now, .025);
        this.music.gain.setTargetAtTime(settings.music, now, .025);
        this.effects.gain.setTargetAtTime(settings.effects, now, .025);
    }

    tone(frequency, duration, volume, type, bus, when = 0, endFrequency = frequency) {
        if (!this.context || this.context.state !== 'running' || this.notes.size > 48) return;
        const start = this.context.currentTime + when;
        const oscillator = this.context.createOscillator();
        const gain = this.context.createGain();
        oscillator.type = type;
        oscillator.frequency.setValueAtTime(frequency, start);
        oscillator.frequency.exponentialRampToValueAtTime(Math.max(20, endFrequency), start + duration);
        gain.gain.setValueAtTime(.0001, start);
        gain.gain.exponentialRampToValueAtTime(Math.max(.0002, volume), start + .008);
        gain.gain.exponentialRampToValueAtTime(.0001, start + duration);
        oscillator.connect(gain);
        gain.connect(bus);
        this.notes.add(oscillator);
        oscillator.onended = () => {
            this.notes.delete(oscillator);
            oscillator.disconnect();
            gain.disconnect();
        };
        oscillator.start(start);
        oscillator.stop(start + duration + .02);
    }

    effect(name) {
        if (!this.context || this.settings.muted || !this.settings.effects) return;
        const play = (f, d, v = .17, type = 'sine', delay = 0, end = f) =>
            this.tone(f, d, v, type, this.effects, delay, end);
        switch (name) {
            case 'jump': play(260, .15, .12, 'sine', 0, 620); break;
            case 'doubleJump': play(480, .19, .12, 'sine', 0, 1050); break;
            case 'sword': play(850, .12, .09, 'sawtooth', 0, 130); break;
            case 'special':
                play(180, .3, .15, 'triangle', 0, 740);
                play(370, .26, .08, 'sine', .05, 1100);
                break;
            case 'star': play(1150, .13, .1, 'triangle', 0, 390); break;
            case 'dash': play(650, .17, .08, 'sawtooth', 0, 100); break;
            case 'hit': play(125, .13, .15, 'triangle', 0, 55); break;
            case 'hurt': play(170, .22, .21, 'sawtooth', 0, 70); break;
            case 'pickup':
            case 'heal':
                play(660, .18, .16);
                play(880, .22, .12, 'sine', .09);
                break;
            case 'defeat': play(180, .2, .17, 'triangle', 0, 45); break;
            case 'over': [220, 185, 130].forEach((f, i) => play(f, .32, .13, 'triangle', i * .17)); break;
            case 'level':
            case 'win': [330, 440, 660, 880].forEach((f, i) => play(f, .4, .11, 'sine', i * .12)); break;
        }
    }

    play(level) {
        this.pause();
        this.level = level;
        this.active = true;
        this.step = 0;
        this.beat();
        this.timer = window.setInterval(() => this.beat(), 310);
    }

    beat() {
        if (!this.active || !this.context || this.settings.muted || !this.settings.music) return;
        const melody = [0, 7, 12, 14, 7, 3, 10, 7, 0, 3, 7, 15, 14, 10, 7, 3];
        const root = 146.83 * 2 ** ((this.level - 1) % 3 / 12);
        const note = melody[this.step % melody.length];
        this.tone(root * 2 ** (note / 12), .6, .11, 'sine', this.music);
        if (this.step % 4 === 0) this.tone(root / 2, 1.1, .14, 'triangle', this.music);
        this.step++;
    }

    pause() {
        this.active = false;
        if (this.timer !== null) window.clearInterval(this.timer);
        this.timer = null;
        for (const note of this.notes) {
            try { note.stop(); } catch { /* Bereits beendeter Klang. */ }
        }
        this.notes.clear();
    }
}
