/** Lokale Einstellungen und ein Checkpoint am Beginn des aktuellen Levels. */
export class GameStorage {
    constructor(levelCount) {
        this.levelCount = levelCount;
        this.checkpointKey = 'ninja-arashi.checkpoint.v1';
        this.settingsKey = 'ninja-arashi.audio.v1';
    }

    read(key) {
        try {
            return JSON.parse(localStorage.getItem(key));
        } catch {
            return null;
        }
    }

    write(key, data) {
        try {
            localStorage.setItem(key, JSON.stringify(data));
            return true;
        } catch {
            return false;
        }
    }

    checkpoint() {
        const data = this.read(this.checkpointKey);
        if (!data || data.version !== 1 || !Number.isInteger(data.index) || data.index < 0 ||
            data.index >= this.levelCount || !Number.isInteger(data.score) || data.score < 0 || data.score > 10000000) {
            return null;
        }
        return { index: data.index, score: data.score };
    }

    saveCheckpoint(index, score) {
        return this.write(this.checkpointKey, { version: 1, index, score });
    }

    finish() {
        try {
            localStorage.removeItem(this.checkpointKey);
            return true;
        } catch {
            return false;
        }
    }

    audioSettings() {
        const data = this.read(this.settingsKey);
        const volume = (value, fallback) => typeof value === 'number' && Number.isFinite(value)
            ? Math.max(0, Math.min(1, value)) : fallback;
        return {
            music: volume(data?.music, .22),
            effects: volume(data?.effects, .55),
            muted: data?.muted === true,
        };
    }

    saveAudio(settings) {
        return this.write(this.settingsKey, settings);
    }
}
