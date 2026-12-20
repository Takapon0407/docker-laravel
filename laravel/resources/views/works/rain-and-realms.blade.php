@extends('layouts.common')
{{-- 「&」を含むため HtmlString で渡す（文字列のままだと、ここでエスケープされ、レイアウトでもう一度エスケープされる）。中身は設定の文章だけ --}}
@section('title', new \Illuminate\Support\HtmlString($album['page_title']))
@section('description', new \Illuminate\Support\HtmlString($album['description'].'アルバムの全 '.count($tracks).' 曲をこのページで聴けます。'))
@section('og_image', asset($album['cover']))
@push('head')
    @vite('resources/ts/laravel/works/album.ts')
@endpush
@section('content')

{{-- アルバムごとの文章は config/rain-and-realms.php。「作曲した」とは書かない（曲と映像は AI で生成し、担当したのは企画・選曲・後処理・配信と、それを回す仕組みづくり） --}}
<div class="container works-container">
    <p class="works-breadcrumb"><a href="{{ route('works.index') }}">作品</a></p>

    <header class="album-hero">
        <img class="album-cover" src="{{ asset($album['cover']) }}" alt="{{ $album['cover_alt'] }}" width="640" height="640">
        <div class="album-hero-body">
            <p class="album-artist">{{ $album['artist'] }}</p>
            <h1 class="album-title">{{ $album['title'] }}</h1>
            <p class="album-subtitle">{{ $album['subtitle'] }}</p>
            <p class="album-meta">{{ count($tracks) }} 曲・約 {{ $totalMinutes }} 分・{{ \Illuminate\Support\Carbon::parse($album['released'])->format('Y 年 n 月 j 日') }} 公開</p>
        </div>
    </header>

    <section class="works-section">
        @foreach ($album['intro'] as $paragraph)
            <p @if ($loop->last) class="mb-0" @endif>{{ $paragraph }}</p>
        @endforeach
    </section>

    <section class="works-section">
        <h2 class="works-heading font-heading">動画</h2>
        {{-- 押すまで YouTube には接続しない（押したら youtube-nocookie.com のプレーヤーに差し替える） --}}
        <div class="video-embed" id="video-embed" data-youtube-id="{{ $album['youtube_id'] }}">
            <button type="button" class="video-embed-button" id="video-embed-button">
                <img src="{{ asset($album['youtube_thumbnail']) }}" alt="" width="960" height="540" loading="lazy">
                <span class="video-embed-play" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="36" height="36"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                </span>
                <span class="visually-hidden">YouTube の動画（1 時間版）を読み込んで再生する</span>
            </button>
        </div>
        <p class="works-help mt-2 mb-0">押すと YouTube のプレーヤーを読み込みます（YouTube に接続します）。</p>
        @if ($album['videos'] !== [])
            <h3 class="album-links-heading">ほかの長さ・音の版</h3>
            <ul class="works-links">
                @foreach ($album['videos'] as $video)
                    <li><a class="btn btn-sm btn-outline-dark" href="{{ $video['url'] }}" target="_blank" rel="noopener noreferrer">{{ $video['label'] }}</a></li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="works-section" aria-labelledby="album-player-heading">
        <h2 class="works-heading font-heading" id="album-player-heading">曲を聴く</h2>

        <div class="album-player" id="album-player" data-artist="{{ $album['artist'] }}" data-album="{{ $album['title'] }}" data-artwork="{{ asset($album['cover']) }}">
            <div class="album-now">
                <div class="album-controls">
                    <button type="button" class="album-control" id="album-prev" aria-label="前の曲" disabled>
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6h2v12H6zm3.5 6 8.5 6V6z" fill="currentColor"/></svg>
                    </button>
                    <button type="button" class="album-control is-main" id="album-play" aria-label="再生">
                        <svg class="album-icon-play" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                        <svg class="album-icon-pause" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path d="M6 19h4V5H6zm8-14v14h4V5z" fill="currentColor"/></svg>
                    </button>
                    <button type="button" class="album-control" id="album-next" aria-label="次の曲" disabled>
                        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 18l8.5-6L6 6zM16 6v12h2V6z" fill="currentColor"/></svg>
                    </button>
                </div>
                <div class="album-now-body">
                    <p class="album-now-title" id="album-now-title" aria-live="polite">曲を選ぶと再生します</p>
                    <div class="album-progress">
                        <span class="album-time" id="album-current">0:00</span>
                        <input type="range" class="form-range album-seek" id="album-seek" min="0" max="0" step="1" value="0" aria-label="再生位置" disabled>
                        <span class="album-time" id="album-duration">0:00</span>
                    </div>
                </div>
            </div>

            {{-- 再生できなかったとき（アクセスが多い月に配信を止めたときなど）に出す --}}
            <div class="album-unavailable" id="album-unavailable" role="alert" hidden>
                今はここで再生できませんでした。通信の状態を確かめて、もう一度押してみてください。
                アクセスが多い月は、費用を抑えるためにここでの再生を止めることがあります。そのときは <a href="#album-links">YouTube や各配信サービス</a>でお楽しみください。
            </div>

            <ol class="album-tracks">
                @foreach ($tracks as $track)
                    <li class="album-track-row">
                        <button type="button" class="album-track" data-album-track="{{ $loop->index }}" data-src="{{ $track['src'] }}" data-title="{{ $track['title_en'] }}">
                            <span class="album-track-no">{{ $track['no'] }}</span>
                            <span class="album-track-titles">
                                <span class="album-track-ja">{{ $track['title_ja'] }}</span>
                                <span class="album-track-en" lang="en">{{ $track['title_en'] }}</span>
                            </span>
                            <span class="album-track-duration">{{ $track['duration'] }}</span>
                        </button>
                        <span class="album-downloads">
                            @foreach ($track['downloads'] as $download)
                                <a class="album-download" href="{{ $download['href'] }}" download="{{ $download['filename'] }}" aria-label="「{{ $track['title_en'] }}」を {{ $download['label'] }} でダウンロード">{{ $download['label'] }}</a>
                            @endforeach
                        </span>
                    </li>
                @endforeach
            </ol>
            {{-- 押すまで読み込まない（ページを開いただけでは音源を取りに行かない） --}}
            <audio id="album-audio" preload="none"></audio>
        </div>
        <p class="works-help mt-2 mb-0">1 曲終わると次の曲を再生します。</p>
        <p class="works-help mt-1 mb-0" id="album-download-terms">
            MP3・WAV のボタンから曲を保存できます（WAV は 1 曲 約 40MB）。
            「Rain &amp; Realms」のクレジットを書いていただければ、動画や配信の BGM などに自由に使えます。音源そのものの再配布・販売はご遠慮ください。
        </p>
    </section>

    <section class="works-section">
        <h2 class="works-heading font-heading">作り方</h2>
        <p>{{ $album['steps_lead'] }}</p>
        <ol class="works-steps">
            @foreach ($album['steps'] as $step)
                <li>
                    <h3 class="works-step-title">{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    @isset($album['highlights'])
        <section class="works-section" aria-labelledby="album-highlights-heading">
            <h2 class="works-heading font-heading" id="album-highlights-heading">{{ $album['highlights']['heading'] }}</h2>
            <p>{{ $album['highlights']['lead'] }}</p>
            <ul class="album-facts">
                @foreach ($album['highlights']['facts'] as $fact)
                    <li class="album-fact">
                        <span class="album-fact-value">{{ $fact['value'] }}</span>
                        <span class="album-fact-label">{{ $fact['label'] }}</span>
                    </li>
                @endforeach
            </ul>
            <ul class="album-highlights">
                @foreach ($album['highlights']['items'] as $item)
                    <li>
                        <h3 class="works-step-title">{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endisset

    @if ($others !== [])
        <section class="works-section">
            <h2 class="works-heading font-heading">ほかのアルバム</h2>
            <ul class="works-list">
                @foreach ($others as $other)
                    <li>
                        <a class="works-card" href="{{ $other['url'] }}">
                            <img class="works-card-image" src="{{ asset($other['cover']) }}" alt="" width="640" height="640" loading="lazy">
                            <div class="works-card-body">
                                <h3 class="works-card-title font-heading">{{ $other['title'] }}</h3>
                                <p class="works-card-subtitle mb-0">{{ $other['subtitle'] }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="works-section" id="album-links">
        <h2 class="works-heading font-heading">リンク</h2>
        <div class="album-platforms">
            @foreach ($album['links'] as $platform)
                <section class="album-platform" aria-labelledby="album-platform-{{ $loop->index }}">
                    <h3 class="album-platform-heading" id="album-platform-{{ $loop->index }}">{{ $platform['heading'] }}</h3>
                    <dl class="album-platform-rows">
                        @foreach ($platform['rows'] as $row)
                            <div class="album-platform-row">
                                <dt>{{ $row['label'] }}</dt>
                                <dd>
                                    <ul class="works-links">
                                        @foreach ($row['items'] as $link)
                                            <li><a class="btn btn-sm btn-outline-dark" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">{{ $link['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>
    </section>
</div>

@endsection
