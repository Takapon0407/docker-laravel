<?php

namespace Tests\Feature;

use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class PageMetaTest extends TestCase
{
    /**
     * トップページと同じ内容だった /profile は、トップページへ恒久的に転送すること
     */
    public function test_profile_url_redirects_permanently_to_top(): void
    {
        $response = $this->get('/profile');

        $response->assertStatus(301);
        $response->assertRedirect(url('/'));
    }

    /**
     * ページごとのタイトル・説明・canonical・OGP を出力すること
     */
    public function test_pages_output_title_description_and_ogp(): void
    {
        Storage::fake('s3');
        $this->app->instance(S3Client::class, Mockery::mock(S3Client::class));

        $top = $this->get('/');
        $top->assertSee('<title>てくてくテック</title>', false);
        $top->assertSee('<link rel="canonical" href="'.url('/').'">', false);
        $top->assertSee('<meta property="og:title" content="てくてくテック">', false);
        $top->assertSee('<meta name="description" content="Webエンジニア・たかぽんのポートフォリオサイトです。', false);
        // ヘッダーのロゴもサイト名と同じ表記にそろえる
        $top->assertDontSee('てくてくてっく');

        $hobbies = $this->get('/hobbies');
        $hobbies->assertSee('<title>趣味 | てくてくテック</title>', false);
        $hobbies->assertSee('<link rel="canonical" href="'.url('/hobbies').'">', false);
        $hobbies->assertSee('<meta property="og:title" content="趣味 | てくてくテック">', false);
        $hobbies->assertSee('<meta name="description" content="Webエンジニア・たかぽんの趣味のページです。α7R3で撮った写真、弾いている楽器、これまで遊んできたゲームを紹介しています。">', false);

        $warikan = $this->get('/tools/warikan');
        $warikan->assertOk();
        $warikan->assertSee('<title>割り勘計算 | てくてくテック</title>', false);
        $warikan->assertSee('<link rel="canonical" href="'.url('/tools/warikan').'">', false);
        // ヘッダーからツールの一覧へ、一覧から割り勘へたどれること
        $warikan->assertSee('href="'.route('tools.index').'"', false);
        // ホーム画面には割り勘専用のアプリとして追加する（ほかのページはポートフォリオの manifest のまま）
        $warikan->assertSee('<link rel="manifest" href="'.asset('manifest-warikan.json').'">', false);
        $warikan->assertSee('<link rel="apple-touch-icon" href="'.asset('icons/warikan-apple-touch-icon.png').'">', false);
        $top->assertSee('<link rel="manifest" href="'.asset('manifest.json').'">', false);
        $top->assertSee('<link rel="apple-touch-icon" href="'.asset('icons/apple-touch-icon.png').'">', false);

        // プライバシーポリシー・免責事項：全ページの下からたどれる
        $privacy = $this->get('/privacy');
        $privacy->assertOk();
        $privacy->assertSee('<title>プライバシーポリシー・免責事項 | てくてくテック</title>', false);
        $privacy->assertSee('<link rel="canonical" href="'.url('/privacy').'">', false);
        // Google の OAuth アプリ（YouTube 分析ツール）の審査で求められる記載：読み取り専用のスコープ・Limited Use・連携の解除の方法
        $privacy->assertSee('「R&amp;R Analytics」', false);
        $privacy->assertSee('<code>youtube.readonly</code> と <code>yt-analytics.readonly</code>', false);
        $privacy->assertSee('href="https://developers.google.com/terms/api-services-user-data-policy"', false);
        $privacy->assertSee('（Limited Use の要件を含む）に従います。', false);
        $privacy->assertSee('href="https://myaccount.google.com/connections"', false);
        foreach ([$top, $hobbies, $warikan] as $page) {
            $page->assertSee('<a href="'.route('privacy').'">プライバシーポリシー・免責事項</a>', false);
        }

        $tools = $this->get('/tools');
        $tools->assertOk();
        $tools->assertSee('<title>便利ツール | てくてくテック</title>', false);
        $tools->assertSee('<link rel="canonical" href="'.url('/tools').'">', false);
        $tools->assertSee('href="'.route('tools.warikan').'"', false);
        // 割り勘は入力をサーバーに送らないツールとして、絞り込んでも残す
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.warikan'));
        $tools->assertSee('id="tools-filter-local"', false);
        $tools->assertSee('id="tools-filter-server"', false);
        $tools->assertSee('id="tools-purpose-dev"', false);

        // 寿命の計算：一般向け・端末内で完結。出典の統計へのリンクを載せる
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.lifespan'));
        $lifespan = $this->get(route('tools.lifespan'));
        $lifespan->assertOk();
        $lifespan->assertSee('<title>寿命の計算 | てくてくテック</title>', false);
        $lifespan->assertSee('href="https://www.mhlw.go.jp/toukei/saikin/hw/life/life25/index.html"', false);
        $lifespan->assertSee('href="https://population.un.org/wpp/"', false);
        // 共有する前に、おおよその年齢がわかることを確かめる画面を出す
        $lifespan->assertSee('id="lifespan-share-dialog"', false);
        $lifespan->assertSee('あなたのおおよその年齢がわかります', false);
        // ホーム画面には寿命の計算のアプリとして追加し、誕生日はチェックしたときだけ端末に覚える
        $lifespan->assertSee('<link rel="manifest" href="'.asset('manifest-lifespan.json').'">', false);
        $lifespan->assertSee('id="lifespan-remember"', false);

        // カウントダウン：一般向け・端末内で完結。祝日の決まりの出典へのリンクを載せ、ホーム画面には専用のアプリとして追加する
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.countdown'));
        $countdown = $this->get(route('tools.countdown'));
        $countdown->assertOk();
        $countdown->assertSee('<title>カウントダウン | てくてくテック</title>', false);
        $countdown->assertSee('href="https://www8.cao.go.jp/chosei/shukujitsu/gaiyou.html"', false);
        $countdown->assertSee('href="https://www.jma.go.jp/jma/kishou/know/yougo_hp/toki.html"', false);
        $countdown->assertSee('<link rel="manifest" href="'.asset('manifest-countdown.json').'">', false);

        // ドット絵メーカー：一般向け・端末内で完結。画像を送らないことをページに書く
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.pixel-art'));
        $pixelArt = $this->get(route('tools.pixel-art'));
        $pixelArt->assertOk();
        $pixelArt->assertSee('<title>ドット絵メーカー | てくてくテック</title>', false);
        $pixelArt->assertSee('画像はサーバーに送らず、お使いのブラウザの中だけで変換します。', false);

        // 雨音コードプレイヤー：一般向け・端末内で完結。入力を送らないことをページに書く
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.chord-player'));
        $chordPlayer = $this->get(route('tools.chord-player'));
        $chordPlayer->assertOk();
        $chordPlayer->assertSee('<title>雨音コードプレイヤー | てくてくテック</title>', false);
        $chordPlayer->assertSee('<link rel="canonical" href="'.route('tools.chord-player').'">', false);
        $chordPlayer->assertSee('音はお使いのブラウザの中で作って鳴らし、入力した内容はサーバーに送りません。', false);
        // 始まりのコードから 1 つずつ組み立てる欄がある
        $chordPlayer->assertSee('id="chord-start-root"', false);
        $chordPlayer->assertSee('id="chord-suggestions"', false);

        // メトロノーム：一般向け・端末内で完結。音を送らず設定も残さないことをページに書く
        $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route('tools.metronome'));
        $metronome = $this->get(route('tools.metronome'));
        $metronome->assertOk();
        $metronome->assertSee('<title>メトロノーム | てくてくテック</title>', false);
        $metronome->assertSee('<link rel="canonical" href="'.route('tools.metronome').'">', false);
        $metronome->assertSee('音はサーバーに送らず、お使いのブラウザの中で作って鳴らします。', false);
        // BPM の入力・光だけにする切り替え・タップテンポがある
        $metronome->assertSee('id="metronome-bpm"', false);
        $metronome->assertSee('id="metronome-mute"', false);
        $metronome->assertSee('id="metronome-tap"', false);

        // 文字数カウント・QR コード作成：一般向け・端末内で完結。入力を送らないことをページに書く
        foreach ([
            'tools.char-count' => ['文字数カウント', '文章はサーバーに送らず、お使いのブラウザの中だけで数えます。', 'id="count-post-x"'],
            'tools.qr' => ['QR コード作成', '入力した内容（Wi-Fi のパスワードも）はサーバーに送らず、お使いのブラウザの中だけで QR コードにします。', 'id="qr-mode-wifi"'],
        ] as $route => [$title, $note, $input]) {
            $this->assertToolCard($tools, 'data-purpose="general" data-storage="local"', route($route));
            $page = $this->get(route($route));
            $page->assertOk();
            $page->assertSee('<title>'.$title.' | てくてくテック</title>', false);
            $page->assertSee('<link rel="canonical" href="'.route($route).'">', false);
            $page->assertSee($note, false);
            $page->assertSee($input, false);
        }
        // テキスト差分：使っているアルゴリズム（Myers）と論文へのリンクを載せる
        $diff = $this->get(route('tools.diff'));
        $diff->assertSee('Myers のアルゴリズム');
        $diff->assertSee('<a href="https://doi.org/10.1007/BF01840446" target="_blank" rel="noopener noreferrer" lang="en">', false);

        // 「QR コード」はデンソーウェーブの登録商標なので、そのことを書く
        $this->get(route('tools.qr'))->assertSee('QR コードは株式会社デンソーウェーブの登録商標です。');

        // 開発向けのツール：一覧から「端末内で完結」としてたどれ、ページごとのタイトルを出す
        foreach ([
            'tools.json' => 'JSON 整形',
            'tools.datetime' => '日時の変換（UTC / JST）',
            'tools.regex' => '正規表現チェック',
            'tools.diff' => 'テキスト差分',
        ] as $route => $title) {
            $this->assertToolCard($tools, 'data-purpose="dev" data-storage="local"', route($route));
            $page = $this->get(route($route));
            $page->assertOk();
            $page->assertSee('<title>'.$title.' | てくてくテック</title>', false);
            $page->assertSee('<link rel="canonical" href="'.route($route).'">', false);
        }
    }
}
