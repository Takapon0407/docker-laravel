import {
    addTap,
    beatSeconds,
    clampBpm,
    DEFAULT_BPM,
    describeDifference,
    formatBpm,
    isDownbeat,
    parseBeatsPerBar,
    tapBpm,
} from "@/lib/metronome";

// 予約の間隔と、どれだけ先まで予約するか（秒）。雨音コードプレイヤーと同じ方式
// 曲は別のタブで流すため、このタブは裏にあることが多い。裏ではタイマーが 1 秒おきに間引かれるので、長めに予約する
const TICK_MS = 25;
const LOOKAHEAD_SECONDS = 0.15;
const HIDDEN_LOOKAHEAD_SECONDS = 1.5;
// 1 回の音の長さ（秒）と高さ（Hz）。小節の頭は高くする
const CLICK_SECONDS = 0.05;
const DOWNBEAT_HZ = 1760;
const BEAT_HZ = 1320;
// 光らせておく長さ（秒）
const LIGHT_SECONDS = 0.1;
// 止めてから AudioContext を休ませるまで（ミリ秒）
const SUSPEND_DELAY_MS = 1000;

function element<T extends HTMLElement>(id: string): T {
    return document.getElementById(id) as T;
}

// キー操作を、入力欄などの操作と取り合わないようにする
function isTyping(target: EventTarget | null): boolean {
    return target instanceof HTMLInputElement || target instanceof HTMLSelectElement || target instanceof HTMLTextAreaElement;
}

document.addEventListener("DOMContentLoaded", () => {
    const bpmInput = element<HTMLInputElement>("metronome-bpm");
    const slider = element<HTMLInputElement>("metronome-slider");
    const playButton = element<HTMLButtonElement>("metronome-play");
    const beatsSelect = element<HTMLSelectElement>("metronome-beats");
    const volumeInput = element<HTMLInputElement>("metronome-volume");
    const muteInput = element<HTMLInputElement>("metronome-mute");
    const lightsBox = element<HTMLElement>("metronome-lights");
    const tapButton = element<HTMLButtonElement>("metronome-tap");
    const tapBpmOutput = element<HTMLElement>("metronome-tap-bpm");
    const tapDiff = element<HTMLElement>("metronome-tap-diff");
    const tapApply = element<HTMLButtonElement>("metronome-tap-apply");

    let bpm = DEFAULT_BPM;
    let beatsPerBar = parseBeatsPerBar(beatsSelect.value);
    let context: AudioContext | null = null;
    let volume: GainNode | null = null;
    let playing = false;
    // 鳴らすたびに増やす。準備を待つ間に「止める → 鳴らす」と押されたとき、前の再生を始めないようにする
    let generation = 0;
    let timer = 0;
    let suspendTimer = 0;
    let nextTime = 0;
    let beatIndex = 0;
    let lightQueue: { time: number; beat: number }[] = [];
    let lit: { until: number; element: HTMLElement } | null = null;
    let taps: number[] = [];
    let tapped: number | null = null;

    function renderLights(): void {
        lightsBox.replaceChildren(
            ...Array.from({ length: beatsPerBar }, (_, i) => {
                const light = document.createElement("span");
                light.className = i === 0 ? "metronome-light is-downbeat" : "metronome-light";
                return light;
            }),
        );
    }

    function setBpm(value: number): void {
        const next = clampBpm(value);
        if (next === null) {
            return;
        }
        bpm = next;
        bpmInput.value = formatBpm(bpm);
        slider.value = String(bpm);
        renderTap();
    }

    function volumeLevel(): number {
        // 耳の感じ方に近づけるため、2 乗にする
        return muteInput.checked ? 0 : (Number(volumeInput.value) / 100) ** 2;
    }

    function applyVolume(): void {
        if (context !== null && volume !== null) {
            volume.gain.setTargetAtTime(volumeLevel(), context.currentTime, 0.01);
        }
    }

    // ブラウザは操作のあとでないと音を出せないため、AudioContext は最初に鳴らすボタンを押したときに作る
    async function ready(): Promise<AudioContext> {
        if (context === null) {
            context = new AudioContext();
            volume = new GainNode(context, { gain: volumeLevel() });
            volume.connect(context.destination);
        }
        clearTimeout(suspendTimer);
        if (context.state !== "running") {
            await context.resume();
        }
        return context;
    }

    function click(audio: AudioContext, time: number, downbeat: boolean): void {
        if (muteInput.checked || volume === null) {
            return;
        }
        const oscillator = new OscillatorNode(audio, { type: "sine", frequency: downbeat ? DOWNBEAT_HZ : BEAT_HZ });
        const envelope = new GainNode(audio, { gain: 0 });
        envelope.gain.setValueAtTime(0, time);
        envelope.gain.linearRampToValueAtTime(1, time + 0.002);
        envelope.gain.exponentialRampToValueAtTime(0.001, time + CLICK_SECONDS);
        oscillator.connect(envelope).connect(volume);
        oscillator.start(time);
        oscillator.stop(time + CLICK_SECONDS + 0.01);
    }

    function tick(): void {
        if (context === null) {
            return;
        }
        const now = context.currentTime;
        // 予約が遅れていたら（タブが長く止められていたときなど）、まとめて鳴らさずに今から続ける
        if (nextTime < now) {
            nextTime = now + 0.05;
        }
        const lookahead = document.hidden ? HIDDEN_LOOKAHEAD_SECONDS : LOOKAHEAD_SECONDS;
        while (nextTime < now + lookahead) {
            const beat = beatIndex % beatsPerBar;
            click(context, nextTime, isDownbeat(beat, beatsPerBar));
            lightQueue.push({ time: nextTime, beat });
            nextTime += beatSeconds(bpm);
            beatIndex++;
        }
    }

    // 予約した拍の時刻になったら光らせる（音と同じ AudioContext の時計で合わせる）
    function drawLoop(): void {
        if (context === null) {
            return;
        }
        const now = context.currentTime;
        if (lit !== null && now >= lit.until) {
            lit.element.classList.remove("is-on");
            lit = null;
        }
        while (lightQueue.length > 0 && lightQueue[0]!.time <= now) {
            const { time, beat } = lightQueue.shift()!;
            lit?.element.classList.remove("is-on");
            const light = lightsBox.children[beat];
            if (light instanceof HTMLElement) {
                light.classList.add("is-on");
                lit = { until: time + LIGHT_SECONDS, element: light };
            }
        }
        if (playing || lit !== null) {
            requestAnimationFrame(drawLoop);
        }
    }

    function updatePlayButton(): void {
        playButton.textContent = playing ? "■ 止める" : "▶ 鳴らす";
        playButton.setAttribute("aria-pressed", String(playing));
    }

    async function start(): Promise<void> {
        // 準備を待つ間にもう一度押されても、二重に鳴らさない（止めるほうに働き、そのあと押されたら新しい再生だけを始める）
        playing = true;
        const id = ++generation;
        updatePlayButton();
        const audio = await ready();
        if (!playing || id !== generation) {
            return;
        }
        beatIndex = 0;
        lightQueue = [];
        nextTime = audio.currentTime + 0.08;
        tick();
        timer = window.setInterval(tick, TICK_MS);
        requestAnimationFrame(drawLoop);
    }

    function stop(): void {
        playing = false;
        clearInterval(timer);
        lightQueue = [];
        updatePlayButton();
        // 予約済みの音が鳴り終わってから休ませる（電池を使わないように）
        suspendTimer = window.setTimeout(() => {
            if (!playing) {
                void context?.suspend();
            }
        }, SUSPEND_DELAY_MS);
    }

    function toggle(): void {
        if (playing) {
            stop();
        } else {
            void start();
        }
    }

    function renderTap(): void {
        tapBpmOutput.textContent = tapped === null ? "—" : tapped.toFixed(1);
        tapDiff.textContent = tapped === null ? "2 回以上押すと表示します" : describeDifference(tapped, bpm);
        tapApply.disabled = tapped === null;
    }

    // 押した瞬間の時刻（event.timeStamp）で測る。click は指を離したときに起きるため使わない
    function tap(time: number): void {
        taps = addTap(taps, time);
        tapped = tapBpm(taps).bpm;
        tapButton.classList.remove("is-tapped");
        void tapButton.offsetWidth;
        tapButton.classList.add("is-tapped");
        renderTap();
    }

    bpmInput.addEventListener("change", () => setBpm(Number(bpmInput.value === "" ? bpm : bpmInput.value)));
    slider.addEventListener("input", () => setBpm(Number(slider.value)));
    document.querySelectorAll<HTMLButtonElement>("[data-bpm-step]").forEach((button) => {
        button.addEventListener("click", () => setBpm(bpm + Number(button.dataset.bpmStep)));
    });
    playButton.addEventListener("click", toggle);
    beatsSelect.addEventListener("change", () => {
        beatsPerBar = parseBeatsPerBar(beatsSelect.value);
        // 拍子を変えたら、次の拍を小節の頭にする
        beatIndex = 0;
        lightQueue = [];
        lit = null;
        renderLights();
    });
    volumeInput.addEventListener("input", applyVolume);
    muteInput.addEventListener("change", applyVolume);

    tapButton.addEventListener("pointerdown", (event) => tap(event.timeStamp));
    tapButton.addEventListener("keydown", (event) => {
        if ((event.key === " " || event.key === "Enter") && !event.repeat) {
            event.preventDefault();
            tap(event.timeStamp);
        }
    });
    tapApply.addEventListener("click", () => {
        if (tapped !== null) {
            setBpm(tapped);
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.ctrlKey || event.metaKey || event.altKey || isTyping(event.target)) {
            return;
        }
        // タップと再生は、押しっぱなしでくり返さない（↑ ↓ は押しっぱなしで続けて変えられる）
        if ((event.key === "t" || event.key === "T") && !event.repeat) {
            tap(event.timeStamp);
        } else if (event.key === " " && !event.repeat && !(event.target instanceof HTMLButtonElement)) {
            // ボタンを選んでいるときのスペースは、そのボタンを押す操作に任せる
            event.preventDefault();
            toggle();
        } else if (event.key === "ArrowUp" || event.key === "ArrowDown") {
            event.preventDefault();
            // Shift を押しながらだと 0.1 ずつ
            const step = event.shiftKey ? 0.1 : 1;
            setBpm(bpm + (event.key === "ArrowUp" ? step : -step));
        }
    });

    renderLights();
    setBpm(Number(bpmInput.value));
});
