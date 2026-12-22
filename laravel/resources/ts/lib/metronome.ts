// メトロノームの計算（DOM に依存しない部分）。音とタイマーはページの TS（tools/metronome.ts）で扱う

export const MIN_BPM = 30;
export const MAX_BPM = 300;
export const DEFAULT_BPM = 110;
export const BEATS_PER_BAR_CHOICES = [2, 3, 4, 6] as const;
export type BeatsPerBar = (typeof BEATS_PER_BAR_CHOICES)[number];
export const DEFAULT_BEATS_PER_BAR: BeatsPerBar = 4;

// タップテンポ：前のタップからこれより空いたら、測り直す（ミリ秒）
export const TAP_RESET_MS = 2000;
// タップテンポ：平均に使う、直近のタップの数（最初のほうのぶれを引きずらないよう、古いものは捨てる）
export const TAP_WINDOW = 12;

// 入力された BPM を 0.1 刻みに丸めて、範囲に収める（数でなければ null）
// 0.1 刻みにするのは、生成した曲などが 110.4 のような整数でないテンポのことがあるため（整数のメトロノームだと、揺れていなくても少しずつずれて聞こえる）
export function clampBpm(value: number): number | null {
    if (!Number.isFinite(value)) {
        return null;
    }
    return Math.min(MAX_BPM, Math.max(MIN_BPM, Math.round(value * 10) / 10));
}

export function parseBeatsPerBar(value: string): BeatsPerBar {
    const beats = Number(value);
    return (BEATS_PER_BAR_CHOICES as readonly number[]).includes(beats) ? (beats as BeatsPerBar) : DEFAULT_BEATS_PER_BAR;
}

// 表示用：整数ならそのまま、小数なら 1 けた（110 / 110.4）
export const formatBpm = (bpm: number): string => (Number.isInteger(bpm) ? String(bpm) : bpm.toFixed(1));

// 1 拍の長さ（秒）
export const beatSeconds = (bpm: number): number => 60 / bpm;

// 何拍目か（0 始まり）。小節の頭だけ強く鳴らす
export const isDownbeat = (beatIndex: number, beatsPerBar: number): boolean => beatIndex % beatsPerBar === 0;

export interface TapResult {
    // 測った BPM（小数 1 けた）。タップが 2 回に満たないときは null
    readonly bpm: number | null;
    // 平均に使ったタップの数
    readonly taps: number;
}

// タップした時刻（ミリ秒）の並びから BPM を出す。間隔の平均ではなく、最初と最後の差を間隔の数で割る（同じことだが、丸めの誤差がたまらない）
export function tapBpm(times: readonly number[]): TapResult {
    const recent = times.slice(-TAP_WINDOW);
    if (recent.length < 2) {
        return { bpm: null, taps: recent.length };
    }
    const span = recent[recent.length - 1]! - recent[0]!;
    if (span <= 0) {
        return { bpm: null, taps: recent.length };
    }
    const bpm = (60000 * (recent.length - 1)) / span;
    return { bpm: Math.round(bpm * 10) / 10, taps: recent.length };
}

// タップを 1 つ足した並びを返す。前のタップから TAP_RESET_MS 以上空いていたら、そこから測り直す
export function addTap(times: readonly number[], now: number): number[] {
    const last = times[times.length - 1];
    if (last === undefined || now - last >= TAP_RESET_MS || now <= last) {
        return [now];
    }
    return [...times, now].slice(-TAP_WINDOW);
}

// 測った BPM と設定の BPM の差を、文章にする
export function describeDifference(tapped: number, target: number): string {
    const diff = Math.round((tapped - target) * 10) / 10;
    if (Math.abs(diff) < 0.5) {
        return `設定（${target}）とほぼ同じです`;
    }
    return `設定（${target}）より ${Math.abs(diff).toFixed(1)} BPM ${diff > 0 ? "速い" : "遅い"}です`;
}
