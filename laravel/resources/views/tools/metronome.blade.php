@extends('layouts.common')
@section('title', 'メトロノーム')
@section('description', 'BPM と拍子を選んで鳴らすメトロノームです。曲に合わせてタップすると BPM を測り、設定とのずれを出します。音を消して光だけで拍を見ることもできます。音はブラウザの中で作って鳴らします。')
@push('head')
    @vite('resources/ts/laravel/tools/metronome.ts')
@endpush
@section('content')

{{-- 音はブラウザの中で合成して鳴らす（音のファイルも入力もサーバーに送らない。設定も保存しない） --}}
<div class="container devtool-container metronome-container">
    <h1 class="devtool-title font-heading">メトロノーム</h1>
    <p class="devtool-lead">別のタブで曲を流しながら鳴らして、テンポが合っているかを耳で確かめられます。</p>

    <section class="devtool-card" aria-labelledby="metronome-heading">
        <h2 class="visually-hidden" id="metronome-heading">鳴らす</h2>

        {{-- 拍ごとに光らせる（小節の頭は色を変える）。数は拍子に合わせてスクリプトで作り直す --}}
        <div class="metronome-lights" id="metronome-lights" aria-hidden="true"></div>

        <div class="metronome-bpm">
            <div class="metronome-steps">
                <button type="button" class="btn btn-outline-secondary metronome-step" data-bpm-step="-1" aria-label="BPM を 1 下げる">−1</button>
                <button type="button" class="btn btn-outline-secondary btn-sm metronome-step" data-bpm-step="-0.1" aria-label="BPM を 0.1 下げる">−0.1</button>
            </div>
            <div class="metronome-bpm-value">
                <label class="visually-hidden" for="metronome-bpm">BPM</label>
                <input type="number" class="form-control metronome-bpm-input" id="metronome-bpm" min="30" max="300" step="0.1" value="110" inputmode="decimal">
                <span class="metronome-bpm-unit">BPM</span>
            </div>
            <div class="metronome-steps">
                <button type="button" class="btn btn-outline-secondary metronome-step" data-bpm-step="1" aria-label="BPM を 1 上げる">+1</button>
                <button type="button" class="btn btn-outline-secondary btn-sm metronome-step" data-bpm-step="0.1" aria-label="BPM を 0.1 上げる">+0.1</button>
            </div>
        </div>
        <input type="range" class="form-range metronome-slider" id="metronome-slider" min="30" max="300" step="0.1" value="110" aria-label="BPM（スライダー）">

        <div class="metronome-play-row">
            <button type="button" class="btn btn-success btn-lg metronome-play" id="metronome-play" aria-pressed="false">▶ 鳴らす</button>
        </div>

        <div class="metronome-options">
            <div>
                <label class="form-label" for="metronome-beats">拍子</label>
                <select class="form-select" id="metronome-beats">
                    @foreach ([2, 3, 4, 6] as $beats)
                        <option value="{{ $beats }}" @selected($beats === 4)>{{ $beats }} 拍子</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="metronome-volume">音量</label>
                <input type="range" class="form-range" id="metronome-volume" min="0" max="100" step="1" value="70">
            </div>
            <div class="form-check form-switch metronome-mute">
                <input class="form-check-input" type="checkbox" role="switch" id="metronome-mute">
                <label class="form-check-label" for="metronome-mute">音を消して、光だけにする</label>
            </div>
        </div>

        <p class="devtool-help mb-0">
            スペースキーで鳴らす・止める、↑ ↓ キーで BPM を 1 ずつ、Shift を押しながらだと 0.1 ずつ変えられます（入力欄を選んでいないとき）。<br>
            音はサーバーに送らず、お使いのブラウザの中で作って鳴らします。設定も保存しないため、ページを閉じると元に戻ります。
        </p>
    </section>

    <section class="devtool-card" aria-labelledby="metronome-tap-heading">
        <h2 class="devtool-heading" id="metronome-tap-heading">タップで BPM を測る</h2>
        <p>曲の拍に合わせて、ボタンを押すか T キーを押し続けてください。押した間隔から BPM を出し、上の設定とのずれも表示します。2 秒あくと測り直します。</p>
        <p class="devtool-help">曲の BPM は整数とは限りません。設定とわずかに違うだけでも、少しずつ一方向にずれて聞こえます（0.5 BPM 違うと、7 秒ほどで気づけるくらいずれます）。そのときは測った BPM を設定にして、ずれたり戻ったりするか（テンポが揺れているか）を聴いてみてください。</p>
        <div class="metronome-tap-row">
            <button type="button" class="btn btn-outline-success btn-lg metronome-tap" id="metronome-tap">タップ</button>
            <div class="metronome-tap-result" aria-live="polite">
                <p class="metronome-tap-bpm mb-0"><span id="metronome-tap-bpm">—</span> <span class="metronome-bpm-unit">BPM</span></p>
                <p class="devtool-help mb-0" id="metronome-tap-diff">2 回以上押すと表示します</p>
            </div>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm mt-3" id="metronome-tap-apply" disabled>測った BPM を設定にする</button>
        <p class="devtool-help mt-2 mb-0">直近の 12 回のタップで測ります。押す回数が多いほど、測った値は安定します。</p>
    </section>
</div>

@endsection
