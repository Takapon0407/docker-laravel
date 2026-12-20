<?php

namespace Tests\Feature;

use App\Http\Controllers\WorksController;
use Tests\TestCase;

class WorksPageTest extends TestCase
{
    /**
     * ヘッダーから作品の一覧へ、一覧から Rain & Realms のページへたどれること
     */
    public function test_works_index_links_to_rain_and_realms(): void
    {
        $response = $this->get('/works');

        $response->assertOk();
        $response->assertSee('<title>作品 | てくてくテック</title>', false);
        $response->assertSee('<link rel="canonical" href="'.url('/works').'">', false);
        $response->assertSee('href="'.route('works.index').'"', false);
        $response->assertSee('href="'.route('works.rain-and-realms').'"', false);
        $response->assertSee('href="'.url('/works/rain-and-realms/kominka-snow').'"', false);
    }

    /**
     * 2 作目のアルバムも、1 作目と同じ形（全曲のプレーヤー・ダウンロード・YouTube・リンク）で載ること
     */
    public function test_second_album_page(): void
    {
        $response = $this->get('/works/rain-and-realms/kominka-snow');

        $response->assertOk();
        $response->assertSee('<title>Rain &amp; Realms：雪の古民家 | てくてくテック</title>', false);
        $response->assertSee('<link rel="canonical" href="'.url('/works/rain-and-realms/kominka-snow').'">', false);
        $response->assertSee('<meta property="og:image" content="'.asset('images/works/rain-and-realms/kominka-snow/cover.jpg').'">', false);
        $response->assertSee('Snowy Night in an Old Japanese House');
        // 曲の長さの合計（62 分 51 秒）を四捨五入する
        $response->assertSee('18 曲・約 63 分', false);
        $response->assertSee('data-src="/media/rain-and-realms/kominka-snow/01-first-snow-on-the-engawa.m4a"', false);
        $response->assertSee('data-src="/media/rain-and-realms/kominka-snow/18-toward-dawn.m4a"', false);
        $response->assertSee('href="/media/rain-and-realms/kominka-snow/14-pencil-resting-eyes-closed.wav" download="Rain &amp; Realms - 14 Pencil Resting, Eyes Closed.wav"', false);
        $this->assertSame(18 * 2, substr_count((string) $response->getContent(), 'class="album-download"'));
        $response->assertSee('data-youtube-id="Y86WYj-Kcbs"', false);
        $response->assertSee('images/works/rain-and-realms/kominka-snow/youtube-1h.jpg', false);
        $response->assertSee('https://distrokid.com/hyperfollow/rainandrealms/snowy-night-in-an-old-japanese-house', false);
        $response->assertSee('href="https://www.youtube.com/playlist?list=PLOMwi00nSz8U"', false);
        // 1 作目からの進化（作った日数と、新しく作った見せどころ）を目立つ欄に出す
        $response->assertSee('id="album-highlights-heading"', false);
        $response->assertSee('ほぼ 2 日で作り上げました');
        $response->assertSee('降る雪のレイヤーを自作');
        $response->assertSee('3 本のクリップをつないだ「お茶を淹れに行く」');
        // 「&」を含む説明文が二重にエスケープされない
        $response->assertSee('BGM。Rain &amp; Realms の 2 作目で、', false);
        $response->assertDontSee('&amp;amp;', false);
        $this->get('/works/rain-and-realms')->assertSee('BGM「Rain &amp; Realms」', false)->assertDontSee('&amp;amp;', false);
        // 1 作目の文章が混ざらない
        $response->assertDontSee('ケルト音楽の作業用 BGM のチャンネルです');
        $response->assertDontSee('作曲');
    }

    /**
     * アルバムのページから、同じチャンネルのほかのアルバムへたどれること
     */
    public function test_albums_link_to_each_other(): void
    {
        $this->get('/works/rain-and-realms')->assertSee('href="'.url('/works/rain-and-realms/kominka-snow').'"', false);
        $this->get('/works/rain-and-realms/kominka-snow')->assertSee('href="'.url('/works/rain-and-realms').'"', false);
    }

    /**
     * 既定のアルバムはキーを付けた URL でも開けるが、同じ内容なのでキーなしへ 301。ないアルバムは 404
     */
    public function test_default_album_key_redirects_and_unknown_album_is_not_found(): void
    {
        $this->get('/works/rain-and-realms/kominka-rain')->assertRedirect('/works/rain-and-realms')->assertStatus(301);
        $this->get('/works/rain-and-realms/no-such-album')->assertNotFound();
    }

    /**
     * アルバムの全曲を、ページを開いただけでは読み込まないプレーヤーに並べること
     */
    public function test_rain_and_realms_lists_all_tracks_without_preloading(): void
    {
        $response = $this->get('/works/rain-and-realms');

        $response->assertOk();
        $response->assertSee('<title>Rain &amp; Realms | てくてくテック</title>', false);
        $response->assertSee('<meta property="og:image" content="'.asset('images/works/rain-and-realms/cover.jpg').'">', false);
        // 曲の長さの合計（61 分 51 秒）を四捨五入する
        $response->assertSee('19 曲・約 62 分', false);
        // 押すまで音源を取りに行かない
        $response->assertSee('<audio id="album-audio" preload="none"></audio>', false);
        $response->assertSee('data-src="/media/rain-and-realms/kominka-rain/01-first-drops-on-the-engawa.m4a"', false);
        $response->assertSee('data-src="/media/rain-and-realms/kominka-rain/19-when-the-rain-stops.m4a"', false);
        $response->assertSee('縁に初雨の落つる');
        $response->assertSee('When the Rain Stops');
        // 再生できなかったときに、ほかで聴ける場所を案内する
        $response->assertSee('id="album-unavailable"', false);
        $response->assertSee('id="album-links"', false);
        // 1 時間版のほかの動画 4 本と、ストアごとのアルバム・ショートへのリンク
        foreach (['ErEeDqq0czg', 'DNMAN8mN498', 'dnhyEJ4Rt7A', '6kNKCHLJUbE'] as $videoId) {
            $response->assertSee('href="https://youtu.be/'.$videoId.'"', false);
        }
        $response->assertSee('href="https://open.spotify.com/album/6QFCTyCxNL4AasMGvOm7Jw"', false);
        $response->assertSee('href="https://music.amazon.co.jp/albums/B0HQZN8GDV"', false);
        // ショートはアルバムごとの再生リスト（チャンネルのショートの一覧だと 2 作目も混ざる）
        $response->assertSee('href="https://www.youtube.com/playlist?list=PLTGv1DBaSc0E"', false);
        $response->assertDontSee('@RainRealmsBGM/shorts', false);
        $response->assertSee('自分で録った本物の雨の音');
        // 前のアルバムがない 1 作目には「進化」の欄を出さない
        $response->assertDontSee('id="album-highlights-heading"', false);
    }

    /**
     * 曲ごとに MP3・WAV をダウンロードでき、保存するときの名前は曲名になること。使ってよい範囲もそばに書く
     */
    public function test_each_track_can_be_downloaded_as_mp3_and_wav(): void
    {
        $response = $this->get('/works/rain-and-realms');

        $response->assertSee('href="/media/rain-and-realms/kominka-rain/01-first-drops-on-the-engawa.mp3" download="Rain &amp; Realms - 01 First Drops on the Engawa.mp3"', false);
        $response->assertSee('href="/media/rain-and-realms/kominka-rain/19-when-the-rain-stops.wav" download="Rain &amp; Realms - 19 When the Rain Stops.wav"', false);
        $this->assertSame(19 * 2, substr_count((string) $response->getContent(), 'class="album-download"'));
        $response->assertSee('id="album-download-terms"', false);
        $response->assertSee('クレジット');
    }

    /**
     * 音源の置き場所を設定で変えられること（R2 などに移すとき）。CSP もその配信元を許可する
     */
    public function test_media_url_can_be_moved_to_another_origin(): void
    {
        config(['works.media_url' => 'https://media.example.com']);

        $response = $this->get('/works/rain-and-realms');

        $response->assertSee('data-src="https://media.example.com/rain-and-realms/kominka-rain/01-first-drops-on-the-engawa.m4a"', false);
        $this->assertStringContainsString("media-src 'self' https://media.example.com;", (string) $response->headers->get('Content-Security-Policy'));
    }

    /**
     * 既定以外のポートの配信元は、ポートも含めて CSP で許可すること（落とすと音源がブロックされる）
     */
    public function test_media_origin_keeps_port(): void
    {
        config(['works.media_url' => 'https://media.example.com:8443/files']);

        $response = $this->get('/works/rain-and-realms');

        $this->assertStringContainsString("media-src 'self' https://media.example.com:8443;", (string) $response->headers->get('Content-Security-Policy'));
    }

    /**
     * YouTube は押すまで読み込まず、外部へのリンクは参照元を送らないこと（Rain & Realms 側にこのサイトを出さない）
     */
    public function test_youtube_is_loaded_on_demand_and_links_hide_referrer(): void
    {
        $response = $this->get('/works/rain-and-realms');

        $response->assertDontSee('<iframe', false);
        $response->assertSee('data-youtube-id="s1191DgMU5U"', false);
        $this->assertStringContainsString('frame-src \'self\' https://www.youtube-nocookie.com', (string) $response->headers->get('Content-Security-Policy'));

        $content = (string) $response->getContent();
        preg_match_all('/<a [^>]*href="https:\/\/[^"]*"[^>]*>/', $content, $matches);
        $external = array_filter($matches[0], fn (string $tag): bool => ! str_contains($tag, 'href="'.url('/')));
        // 動画 5 本・ショート・チャンネル・ストア 4 つ
        $this->assertGreaterThanOrEqual(12, count($external));
        foreach ($external as $tag) {
            $this->assertStringContainsString('rel="noopener noreferrer"', $tag);
        }

        // 曲は AI で生成しているため、「作曲した」とは書かない
        $response->assertDontSee('作曲');
    }

    public function test_seconds_of_duration(): void
    {
        $this->assertSame(213, WorksController::secondsOf('3:33'));
        $this->assertSame(3723, WorksController::secondsOf('1:02:03'));
        $this->assertNull(WorksController::secondsOf('3:75'));
        $this->assertNull(WorksController::secondsOf('3:5'));
        $this->assertNull(WorksController::secondsOf(''));
    }

    /**
     * 設定の曲の長さがすべて読めること（書き間違えると、合計の分数が黙って少なくなるため）
     */
    public function test_all_track_durations_are_readable(): void
    {
        $albums = config()->array('rain-and-realms.albums');
        $this->assertNotEmpty($albums);
        foreach ($albums as $key => $album) {
            $this->assertIsArray($album);
            $tracks = $album['tracks'] ?? null;
            $this->assertIsArray($tracks);
            $this->assertNotEmpty($tracks);
            foreach ($tracks as $track) {
                $this->assertIsArray($track);
                $duration = $track['duration'] ?? null;
                $this->assertIsString($duration);
                $this->assertNotNull(WorksController::secondsOf($duration), "{$key} の曲の長さ「{$duration}」が読めない");
            }
        }
    }
}
