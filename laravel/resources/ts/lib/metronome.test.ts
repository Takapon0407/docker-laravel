import { test } from "node:test";
import assert from "node:assert/strict";
import {
    addTap,
    clampBpm,
    formatBpm,
    DEFAULT_BEATS_PER_BAR,
    describeDifference,
    isDownbeat,
    MAX_BPM,
    MIN_BPM,
    parseBeatsPerBar,
    TAP_RESET_MS,
    TAP_WINDOW,
    tapBpm,
} from "./metronome.ts";

test("BPM：0.1 刻みに丸めて範囲に収め、数でなければ null", () => {
    assert.equal(clampBpm(110), 110);
    assert.equal(clampBpm(104.4), 104.4);
    assert.equal(clampBpm(115.46), 115.5);
    // 0.1 を足していっても、浮動小数の誤差を残さない
    assert.equal(clampBpm(110 + 0.1 + 0.1 + 0.1), 110.3);
    assert.equal(clampBpm(5), MIN_BPM);
    assert.equal(clampBpm(999), MAX_BPM);
    assert.equal(clampBpm(Number.NaN), null);
});

test("BPM の表示：整数はそのまま、小数は 1 けた", () => {
    assert.equal(formatBpm(110), "110");
    assert.equal(formatBpm(110.4), "110.4");
});

test("拍子：選べるものだけ受け付け、ほかは 4 拍子", () => {
    assert.equal(parseBeatsPerBar("3"), 3);
    assert.equal(parseBeatsPerBar("6"), 6);
    assert.equal(parseBeatsPerBar("5"), DEFAULT_BEATS_PER_BAR);
    assert.equal(parseBeatsPerBar("abc"), DEFAULT_BEATS_PER_BAR);
});

test("小節の頭だけ強く鳴らす", () => {
    assert.deepEqual([0, 1, 2, 3, 4, 5].map((beat) => isDownbeat(beat, 4)), [true, false, false, false, true, false]);
    assert.deepEqual([0, 1, 2, 3].map((beat) => isDownbeat(beat, 3)), [true, false, false, true]);
});

test("タップテンポ：2 回に満たないと出さず、間隔から BPM を出す", () => {
    assert.deepEqual(tapBpm([]), { bpm: null, taps: 0 });
    assert.deepEqual(tapBpm([1000]), { bpm: null, taps: 1 });
    // 500ms おき＝120 BPM
    assert.deepEqual(tapBpm([0, 500, 1000, 1500]), { bpm: 120, taps: 4 });
    // 110 BPM ≒ 545.45ms おき。小数 1 けたに丸める
    const times = [0, 545, 1091, 1636, 2182];
    assert.equal(tapBpm(times).bpm, 110);
});

test("タップテンポ：直近のタップだけで測る", () => {
    // 最初はゆっくり（1000ms おき）、そのあと 500ms おき
    const slow = [0, 1000, 2000];
    const fast = Array.from({ length: TAP_WINDOW }, (_, i) => 2500 + i * 500);
    assert.equal(tapBpm([...slow, ...fast]).bpm, 120);
});

test("タップを足す：間が空いたら測り直し、数は TAP_WINDOW まで", () => {
    assert.deepEqual(addTap([], 100), [100]);
    assert.deepEqual(addTap([100], 600), [100, 600]);
    assert.deepEqual(addTap([100, 600], 600 + TAP_RESET_MS), [600 + TAP_RESET_MS]);
    // 時計が戻ったときも測り直す
    assert.deepEqual(addTap([100, 600], 500), [500]);
    let times: number[] = [];
    for (let i = 0; i < TAP_WINDOW + 5; i++) {
        times = addTap(times, i * 500);
    }
    assert.equal(times.length, TAP_WINDOW);
    assert.equal(times[times.length - 1], (TAP_WINDOW + 4) * 500);
});

test("設定との差を文章にする", () => {
    assert.equal(describeDifference(110.3, 110), "設定（110）とほぼ同じです");
    assert.equal(describeDifference(111.2, 110), "設定（110）より 1.2 BPM 速いです");
    assert.equal(describeDifference(107, 110), "設定（110）より 3.0 BPM 遅いです");
});
