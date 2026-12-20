<?php

// /works/rain-and-realms 以下に載せる、Rain & Realms のアルバム
// リンクはこのサイト → Rain & Realms の一方向だけにする（Rain & Realms 側にはこのサイトの名前を出さない）
// 音源は再生（.m4a）に加えて、MP3・WAV でダウンロードできる。クレジット（Rain & Realms）を書けば動画や配信の BGM に使えるが、音源そのものの再配布・販売は不可
// 曲と映像は AI で生成しているため、ページの文章に「作曲した」とは書かない（担当したのは企画・選曲・後処理・配信と、それを回す仕組みづくり）

return [
    // /works/rain-and-realms で出すアルバム。ほかのアルバムは /works/rain-and-realms/{キー}
    'default' => 'kominka-rain',

    // アルバムのキーは URL に使う。並び順は「ほかのアルバム」の順。description の後ろには「アルバムの全 N 曲をこのページで聴けます。」が付く
    'albums' => [
        'kominka-rain' => [
            'page_title' => 'Rain & Realms',
            'description' => '雨の古民家で勉強する女の子の映像と、ケルト音楽の作業用 BGM「Rain & Realms」。AI で生成した曲と映像を選び、後処理・長時間の動画づくり・配信までを 1 人で仕組みにしました。',
            'title' => 'Rainy Day in an Old Japanese House',
            'subtitle' => '雨の古民家 × ケルト音楽',
            'artist' => 'Rain & Realms',
            'released' => '2026-11-09',
            'cover' => 'images/works/rain-and-realms/cover.jpg',
            'cover_alt' => 'アルバムのジャケット：雨の古民家で勉強する女の子',
            'youtube_id' => 's1191DgMU5U',
            'youtube_thumbnail' => 'images/works/rain-and-realms/youtube-1h.jpg',
            'intro' => [
                '雨の日の古民家で勉強する女の子と、ケルト音楽の作業用 BGM のチャンネルです。映像はループしながら、ときどき背伸び・お茶・うたた寝などの「小さな出来事」が不規則に起こります。',
                '曲と映像は AI（Suno・Google Flow など）で生成しています。私が担当したのは、企画・選曲・映像の後処理・配信までのプロデュースと、それを 1 人で回すための仕組みづくりです。',
            ],
            'steps_lead' => '企画から配信までを 1 人で回せるよう、手作業を減らす仕組みを作りました。',
            'steps' => [
                ['title' => '企画', 'text' => 'テーマ（雨の古民家 × ケルト音楽）、曲順、英語と古語調の日本語の曲名を決めます。'],
                ['title' => '音楽', 'text' => 'Suno で生成した候補から 19 曲を選び、音量（ラウドネス）をそろえて、曲の間を 3 秒のクロスフェードでつなぎます。'],
                ['title' => '雨音', 'text' => '雨音は、自分で録った本物の雨の音です。音楽に重ねた版と、雨音だけの版も作りました。'],
                ['title' => '映像', 'text' => 'Adobe Firefly で作った基準の画像 1 枚から、Google Flow で「最初と最後が同じポーズ」の 8 秒のクリップを十数本（基本のループと、出来事ごとのクリップ）作ります。'],
                ['title' => '後処理（Python・OpenCV・ffmpeg）', 'text' => 'AI の映像に出る 0.5〜2 ピクセルのブレを位相相関で打ち消し、家の中は静止画で固定したまま雨粒だけを通して合成します。止まって見えてしまう雨には、3 層の雨のレイヤーを重ねます。'],
                ['title' => '動画の組み立て', 'text' => '基本のループの間に、出来事を 5〜10 分おきに不規則に挟むルール（同じ出来事を続けない、など）を作り、1〜3 時間の動画を自動で組み立てます。'],
                ['title' => '書き出しの自動化', 'text' => 'アルバムごとの設定ファイル 1 つから、音源のミックス・チャプター・説明文・サムネイル・ジャケット・動画までをまとめて書き出します。'],
                ['title' => '公開', 'text' => 'YouTube（AI を使っていることを申告）と、DistroKid を通じて Spotify・Apple Music など 20 以上のサービスで配信しています。Spotify では全 19 曲に、ループ映像から作った約 7 秒の縦型の映像（Spotify Canvas）を付けました。'],
            ],
            // 埋め込みの 1 時間版のほかに公開している動画（動画の欄の下に並べる）
            'videos' => [
                ['label' => '3 時間版', 'url' => 'https://youtu.be/ErEeDqq0czg'],
                ['label' => '1 時間版（雨音つき）', 'url' => 'https://youtu.be/DNMAN8mN498'],
                ['label' => '3 時間版（雨音つき）', 'url' => 'https://youtu.be/dnhyEJ4Rt7A'],
                ['label' => '3 時間版（雨音だけ）', 'url' => 'https://youtu.be/6kNKCHLJUbE'],
            ],
            // 外部へのリンク。サービスごとの枠（heading）の中を、行（label）ごとに分けて並べる。ストアの URL は Rain & Realms 側の記録と、実際に開いて確かめたもの
            'links' => [
                ['heading' => 'YouTube', 'rows' => [
                    ['label' => '本編', 'items' => [
                        ['label' => '1 時間版', 'url' => 'https://youtu.be/s1191DgMU5U'],
                        ['label' => '3 時間版', 'url' => 'https://youtu.be/ErEeDqq0czg'],
                        ['label' => '1 時間版（雨音つき）', 'url' => 'https://youtu.be/DNMAN8mN498'],
                        ['label' => '3 時間版（雨音つき）', 'url' => 'https://youtu.be/dnhyEJ4Rt7A'],
                        ['label' => '3 時間版（雨音だけ）', 'url' => 'https://youtu.be/6kNKCHLJUbE'],
                    ]],
                    ['label' => 'ショート', 'items' => [
                        ['label' => '予定のない雨の日', 'url' => 'https://youtube.com/shorts/HRkQMuliteo'],
                        ['label' => '再生リスト（16 本）', 'url' => 'https://www.youtube.com/playlist?list=PLTGv1DBaSc0E'],
                    ]],
                    ['label' => 'チャンネル', 'items' => [
                        ['label' => 'Rain & Realms', 'url' => 'https://www.youtube.com/@RainRealmsBGM'],
                    ]],
                ]],
                ['heading' => '音楽配信サービス', 'rows' => [
                    ['label' => 'アルバム', 'items' => [
                        ['label' => 'Spotify', 'url' => 'https://open.spotify.com/album/6QFCTyCxNL4AasMGvOm7Jw'],
                        ['label' => 'Apple Music', 'url' => 'https://music.apple.com/jp/album/rainy-day-in-an-old-japanese-house/6832467320'],
                        ['label' => 'Amazon Music', 'url' => 'https://music.amazon.co.jp/albums/B0HQZN8GDV'],
                    ]],
                    ['label' => 'まとめ', 'items' => [
                        ['label' => 'そのほかのサービス（DistroKid）', 'url' => 'https://distrokid.com/hyperfollow/rainandrealms/rainy-day-in-an-old-japanese-house'],
                    ]],
                ]],
            ],
            // 音源の場所（config('works.media_url') からの相対パス）。再生用の file と同じ名前の .mp3・.wav も置く。
            // ブラウザに長くキャッシュさせるため、中身を差し替えるときはファイル名かフォルダを変える
            'media_path' => 'rain-and-realms/kominka-rain',
            // 曲名は英語と、古語調の日本語。duration は「分:秒」
            'tracks' => [
                ['title_en' => 'First Drops on the Engawa', 'title_ja' => '縁に初雨の落つる', 'duration' => '3:33', 'file' => '01-first-drops-on-the-engawa.m4a'],
                ['title_en' => 'The Old House Breathes', 'title_ja' => '古き家の息づかひ', 'duration' => '3:08', 'file' => '02-the-old-house-breathes.m4a'],
                ['title_en' => 'Ink and Rainfall', 'title_ja' => '墨の香と雨音と', 'duration' => '3:32', 'file' => '03-ink-and-rainfall.m4a'],
                ['title_en' => 'Steam Rising from the Teacup', 'title_ja' => '茶の湯気たちのぼる', 'duration' => '2:58', 'file' => '04-steam-rising-from-the-teacup.m4a'],
                ['title_en' => 'Moss on the Stepping Stones', 'title_ja' => '飛び石の苔', 'duration' => '3:04', 'file' => '05-moss-on-the-stepping-stones.m4a'],
                ['title_en' => 'A Letter Never Sent', 'title_ja' => '宛名なき文', 'duration' => '3:17', 'file' => '06-a-letter-never-sent.m4a'],
                ['title_en' => 'Shoji Light', 'title_ja' => '障子のあかり', 'duration' => '2:51', 'file' => '07-shoji-light.m4a'],
                ['title_en' => 'The Sleeping Cat', 'title_ja' => '眠れる猫', 'duration' => '3:19', 'file' => '08-the-sleeping-cat.m4a'],
                ['title_en' => 'Where the Page Goes', 'title_ja' => '一葉の行方', 'duration' => '3:12', 'file' => '09-where-the-page-goes.m4a'],
                ['title_en' => 'Song of the Rain', 'title_ja' => '雨の唄', 'duration' => '3:20', 'file' => '10-song-of-the-rain.m4a'],
                ['title_en' => 'Wooden Floors, Warm Hands', 'title_ja' => '板の間とあたたかい手', 'duration' => '3:08', 'file' => '11-wooden-floors-warm-hands.m4a'],
                ['title_en' => 'Dusk over the Garden', 'title_ja' => '庭に暮れゆく', 'duration' => '3:23', 'file' => '12-dusk-over-the-garden.m4a'],
                ['title_en' => 'Lantern in the Mist', 'title_ja' => '霧にけぶる灯籠', 'duration' => '3:12', 'file' => '13-lantern-in-the-mist.m4a'],
                ['title_en' => 'A Dream Between Lessons', 'title_ja' => '文机の夢枕', 'duration' => '3:07', 'file' => '14-a-dream-between-lessons.m4a'],
                ['title_en' => 'Tea Gone Cold', 'title_ja' => '湯気の去りし後', 'duration' => '3:22', 'file' => '15-tea-gone-cold.m4a'],
                ['title_en' => 'Whispers of the Eaves', 'title_ja' => '軒のささめき', 'duration' => '3:33', 'file' => '16-whispers-of-the-eaves.m4a'],
                ['title_en' => 'Lamp-lit Pages', 'title_ja' => '灯にうつる書', 'duration' => '3:17', 'file' => '17-lamp-lit-pages.m4a'],
                ['title_en' => 'The Last Raindrops', 'title_ja' => '名残の雨', 'duration' => '3:26', 'file' => '18-the-last-raindrops.m4a'],
                ['title_en' => 'When the Rain Stops', 'title_ja' => '雨やみぬ', 'duration' => '3:30', 'file' => '19-when-the-rain-stops.m4a'],
            ],
        ],

        'kominka-snow' => [
            'page_title' => 'Rain & Realms：雪の古民家',
            'description' => '雪の夜の古民家で勉強する女の子の映像と、北欧フォーク風の作業用 BGM。Rain & Realms の 2 作目で、1 作目の仕組みを使い回してほぼ 2 日で作り上げ、降る雪のレイヤーと、3 本のクリップをつないだ「お茶を淹れに行く」場面を新しく作りました。',
            'title' => 'Snowy Night in an Old Japanese House',
            'subtitle' => '雪の古民家 × 北欧フォーク',
            'artist' => 'Rain & Realms',
            'released' => '2026-12-20',
            'cover' => 'images/works/rain-and-realms/kominka-snow/cover.jpg',
            'cover_alt' => 'アルバムのジャケット：雪の夜の古民家で、こたつ机に向かって勉強する女の子と、座布団で眠る猫',
            'youtube_id' => 'Y86WYj-Kcbs',
            'youtube_thumbnail' => 'images/works/rain-and-realms/kominka-snow/youtube-1h.jpg',
            'intro' => [
                'Rain & Realms の 2 作目です。雪の夜の古民家で勉強する女の子のループ映像と、北欧フォーク風のインスト 18 曲。初雪から夜更け、月夜、雪がやんで明け方まで、一晩の流れになるよう曲順を組みました。',
                '曲と映像は AI（Suno・Adobe Firefly・Google Flow）で生成しています。私が担当したのは、企画・選曲・映像の後処理・配信までのプロデュースと、それを 1 人で回すための仕組みづくりです。',
            ],
            // 前のアルバムからの進化（なければ欄ごと出さない）。facts は大きな数字で見せる
            'highlights' => [
                'heading' => '1 作目からの進化',
                'lead' => '1 作目で作った仕組みを使い回せたので、Google Flow の映像の素材づくりに 1 日、音楽と動画づくりに 1 日の、ほぼ 2 日で作り上げました。そのぶん、映像の見せどころを 2 つ新しく作りました。',
                'facts' => [
                    ['value' => '1 日', 'label' => 'Google Flow で映像の素材を用意'],
                    ['value' => '1 日', 'label' => '78 曲から 18 曲を選び、1 時間版・3 時間版の動画まで書き出し'],
                ],
                'items' => [
                    ['title' => '降る雪のレイヤーを自作', 'text' => 'AI の映像に描かれた雪は止めて画面を静止画で固定し、降る雪は Python で作ったレイヤーを後から重ねています。奥・中・手前の 3 層に分け、庭と空のマスクの中にだけ降らせました。雪の量はゆっくり不規則に増えたり減ったりする 4 分のループで、長い動画でも繰り返しが目立たないようにしています。'],
                    ['title' => '3 本のクリップをつないだ「お茶を淹れに行く」', 'text' => '女の子が席を立ち、お茶を淹れて戻ってくるまでを、「出ていく」「誰もいない部屋」「戻ってくる」の 3 本のクリップをつないで作りました。女の子とマグだけを消した無人の部屋の画像を用意し、それを Google Flow のクリップの最初と最後の画像に指定することで、3 本の境目がずれずにつながるようにしています。'],
                ],
            ],
            'steps_lead' => '1 作目で作った仕組みを使い回しながら、雪の表現と、見てもらうための公開のしかたを新しく足しました。',
            'steps' => [
                ['title' => '企画', 'text' => 'テーマ（雪の古民家 × 北欧フォーク）と、一晩の流れ（初雪 → 夜更け → 月夜 → 雪やむ → 明け方）に沿った曲順、英語と古語調の日本語の曲名を決めます。'],
                ['title' => '音楽', 'text' => 'Suno で 78 曲を生成し、試聴して 18 曲を選びます。'],
                ['title' => '映像', 'text' => 'Adobe Firefly で作った基準の画像から、Google Flow で「書く」「考える」などの基本のループと、手を温める・みかん・猫の伸びなどの出来事のクリップを作ります。お茶を淹れに行く場面は、3 本のクリップをつないで作りました。'],
                ['title' => '降る雪のレイヤー（Python）', 'text' => '降る雪を、映像に後から重ねるレイヤーとして Python で生成します。奥・中・手前の 3 層に分け、庭と空のマスクで外にだけ降らせ、雪の量がゆっくり不規則に増えたり減ったりする 4 分のループにしました。'],
                ['title' => 'タイトルとサムネイル', 'text' => '視聴者の約 9 割が日本からだったので、タイトルとサムネイルを日本語が先に来る形に変えました。'],
                ['title' => '公開', 'text' => 'YouTube と、DistroKid を通じて Spotify・Apple Music などで配信しています。ショート動画 12 本はまとめて予約投稿し、関連動画まで設定しました。'],
            ],
            // 3 時間版（https://youtu.be/POL1lad2CSc）は 2026-12-24 21:00 公開なので、公開されたら videos に足す
            'videos' => [],
            // ストアに反映されたら（DistroKid の申請は 2026-12-20）、Spotify・Apple Music・Amazon Music のアルバムの URL に替える
            'links' => [
                ['heading' => 'YouTube', 'rows' => [
                    ['label' => '本編', 'items' => [
                        ['label' => '1 時間版', 'url' => 'https://youtu.be/Y86WYj-Kcbs'],
                    ]],
                    // 予約投稿の 12 本（2026-12-21〜2027-01-16）が公開されるたびに、この再生リストに出る
                    ['label' => 'ショート', 'items' => [
                        ['label' => '再生リスト', 'url' => 'https://www.youtube.com/playlist?list=PLOMwi00nSz8U'],
                    ]],
                    ['label' => 'チャンネル', 'items' => [
                        ['label' => 'Rain & Realms', 'url' => 'https://www.youtube.com/@RainRealmsBGM'],
                    ]],
                ]],
                ['heading' => '音楽配信サービス', 'rows' => [
                    ['label' => 'アーティスト', 'items' => [
                        ['label' => 'Apple Music', 'url' => 'https://music.apple.com/jp/artist/rain-realms/6832467321'],
                    ]],
                    ['label' => 'まとめ', 'items' => [
                        ['label' => 'Spotify・Apple Music など（DistroKid）', 'url' => 'https://distrokid.com/hyperfollow/rainandrealms/snowy-night-in-an-old-japanese-house'],
                    ]],
                ]],
            ],
            'media_path' => 'rain-and-realms/kominka-snow',
            'tracks' => [
                ['title_en' => 'First Snow on the Engawa', 'title_ja' => '縁に初雪の積もる', 'duration' => '3:47', 'file' => '01-first-snow-on-the-engawa.m4a'],
                ['title_en' => 'Soft Snow on Old Timber', 'title_ja' => 'やはらかき雪の降る家', 'duration' => '3:44', 'file' => '02-soft-snow-on-old-timber.m4a'],
                ['title_en' => 'Ink on a Snowy Night', 'title_ja' => '雪夜に墨をする', 'duration' => '3:33', 'file' => '03-ink-on-a-snowy-night.m4a'],
                ['title_en' => 'Mandarins by the Lamp', 'title_ja' => '灯のもとの蜜柑', 'duration' => '3:33', 'file' => '04-mandarins-by-the-lamp.m4a'],
                ['title_en' => 'Moonlight on the Shoji', 'title_ja' => '障子に月影', 'duration' => '3:22', 'file' => '05-moonlight-on-the-shoji.m4a'],
                ['title_en' => 'Stone Lantern Under Snow', 'title_ja' => '雪かづく石灯籠', 'duration' => '3:32', 'file' => '06-stone-lantern-under-snow.m4a'],
                ['title_en' => 'The Cat Dreams of Spring', 'title_ja' => '猫は春を夢む', 'duration' => '3:38', 'file' => '07-the-cat-dreams-of-spring.m4a'],
                ['title_en' => 'The Silent Garden', 'title_ja' => 'しじまの庭', 'duration' => '3:34', 'file' => '08-the-silent-garden.m4a'],
                ['title_en' => 'A Fresh Cup of Tea', 'title_ja' => '茶を淹れなほして', 'duration' => '3:06', 'file' => '09-a-fresh-cup-of-tea.m4a'],
                ['title_en' => 'Yuki no Yoru', 'title_ja' => '雪の夜', 'duration' => '3:44', 'file' => '10-yuki-no-yoru.m4a'],
                ['title_en' => 'A Long Winter Night', 'title_ja' => '冬の夜長', 'duration' => '3:23', 'file' => '11-a-long-winter-night.m4a'],
                ['title_en' => 'Untrodden Snow', 'title_ja' => 'まだ踏まれぬ雪', 'duration' => '3:33', 'file' => '12-untrodden-snow.m4a'],
                ['title_en' => 'The Old House in Moonlight', 'title_ja' => '月夜の古家', 'duration' => '3:42', 'file' => '13-the-old-house-in-moonlight.m4a'],
                ['title_en' => 'Pencil Resting, Eyes Closed', 'title_ja' => '筆をとめて', 'duration' => '3:33', 'file' => '14-pencil-resting-eyes-closed.m4a'],
                ['title_en' => 'Snow-laden Pines', 'title_ja' => '雪を負ふ松', 'duration' => '3:18', 'file' => '15-snow-laden-pines.m4a'],
                ['title_en' => 'When the Snow Stops', 'title_ja' => '雪やみぬ', 'duration' => '2:51', 'file' => '16-when-the-snow-stops.m4a'],
                ['title_en' => 'A Gentle Hope', 'title_ja' => 'ほのかなる望み', 'duration' => '3:28', 'file' => '17-a-gentle-hope.m4a'],
                ['title_en' => 'Toward Dawn', 'title_ja' => '明けゆく雪明り', 'duration' => '3:30', 'file' => '18-toward-dawn.m4a'],
            ],
        ],
    ],
];
