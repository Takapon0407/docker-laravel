@extends('layouts.common')
@section('title', 'プライバシーポリシー・免責事項')
@section('description', 'てくてくテック（たかぽんのポートフォリオサイト）で扱うデータと、便利ツールの免責事項です。')
@section('content')

<div class="container policy-container">
    <h1 class="policy-title font-heading">プライバシーポリシー・免責事項</h1>
    <p class="policy-lead">
        てくてくテック（以下「このサイト」）は、たかぽん（以下「運営者」）が個人で運営しているポートフォリオサイトです。
        このページでは、このサイトで扱うデータと、便利ツールを使うときの注意をまとめています。
    </p>

    <section class="policy-section">
        <h2 class="policy-heading">1. 集めていないもの</h2>
        <ul>
            <li>このサイトには会員登録・ログイン・お問い合わせのフォームはなく、氏名・メールアドレスなどを入力してもらうことはありません。</li>
            <li>このサイト自身は Cookie を使っていません。アクセス解析や広告のサービスも使っていません（YouTube の動画を再生したときは、次の「2. 自動で記録されるもの」のとおり YouTube の仕組みが動きます）。</li>
        </ul>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">2. 自動で記録されるもの</h2>
        <p>
            ページを開くと、サーバーの仕組みとして、アクセスの記録（IP アドレス・日時・開いたページ・ブラウザの種類など）が残ります。
            この記録は、障害の調査と不正なアクセスへの対応のためだけに使い、一定の量を超えた古いものから自動で消えます。
        </p>
        <p class="mb-0">
            見出しのフォントは Google Fonts から読み込んでいるため、ページを開くとブラウザが Google のサーバーに接続します。
            Google での扱いは <a href="https://policies.google.com/privacy?hl=ja" target="_blank" rel="noopener noreferrer">Google のプライバシーポリシー</a> をご覧ください。
        </p>
        <p class="mt-3 mb-0">
            作品のページの YouTube の動画は、再生のボタンを押したときだけ、YouTube のプレーヤー（プライバシー強化モードの youtube-nocookie.com）を読み込みます。
            押すまで YouTube には接続しません。押したあとは YouTube の仕組みとして、お使いのブラウザに情報が保存されたり、視聴の記録が YouTube に送られたりすることがあります。扱いは同じく Google のプライバシーポリシーによります。
            作品のページの曲は、このサイトのサーバーから配信しており、聴いた曲が外部のサービスに送られることはありません。
        </p>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">3. 便利ツールで扱うデータ</h2>
        <h3 class="policy-subheading">端末内で完結するツール</h3>
        <p>
            割り勘計算・寿命の計算・カウントダウン・ドット絵メーカー・雨音コードプレイヤー・メトロノーム・文字数カウント・QR コード作成・JSON 整形・日時の変換・正規表現チェック・テキスト差分は、入力した内容をブラウザの中だけで処理し、サーバーには送りません。
            割り勘計算は、次に開いたときに続きから使えるよう、入力した内容をお使いのブラウザ（localStorage）に残します。ブラウザのサイトデータを消すと、なくなります。
            寿命の計算は、「この端末に覚える」を選んだときだけ、次に開いたときにすぐ結果を出せるよう、誕生日と性別をお使いのブラウザ（localStorage）に残します。チェックを外すか、ブラウザのサイトデータを消すと、なくなります。
            カウントダウンは、マイ記念日（名前と月・日）をお使いのブラウザ（localStorage）に残します。削除ボタンを押すか、ブラウザのサイトデータを消すと、なくなります。
            文字数カウントは、「X に投稿する」を押したときだけ、入力した文章を URL に含めて X の投稿画面に渡します（投稿するかどうかは X の画面で選べます）。X に渡したあとの扱いは、X の規約によります。
            QR コード作成は、入力した URL・文章や Wi-Fi の設定（パスワードを含む）をブラウザの中だけで QR コードにし、どこにも保存しません。
            ドット絵メーカーは、選んだ画像をブラウザの中だけで変換し、どこにも保存しません（ページを閉じると消えます）。
            雨音コードプレイヤーは、音をブラウザの中で作って鳴らします。次に開いたときに続きから使えるよう、入力したコード進行と設定（テンポ・弾き方・重ねる音など）をお使いのブラウザ（localStorage）に残します。ブラウザのサイトデータを消すと、なくなります。
        </p>
        <p>
            寿命の計算の「共有する」を押すと、確認の画面で文章を見せたうえで、お使いの端末の共有メニューに「あと約 ◯ 年」という文章とこのページの URL を渡します（共有メニューがないブラウザでは、文章をコピーします）。
            誕生日や日数は渡しませんが、平均寿命の値から、おおよその年齢がわかります。共有したあとの扱いは、選んだアプリやサービスの規約によります。
        </p>

        <h3 class="policy-subheading">匿名質問ボード（サーバーに保存するツール）</h3>
        <p>質問ボードは、参加者に投稿を届けるため、次のデータをサーバー（Amazon Web Services の東京リージョン）に保存します。</p>
        <div class="table-responsive">
            <table class="table table-sm policy-table">
                <thead>
                    <tr><th scope="col">保存するもの</th><th scope="col">目的</th><th scope="col">保存する期間</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ルームの名前・トピック・設定、投稿（本文・ニックネーム・いいねの数など）</td>
                        <td>参加者に届けるため</td>
                        <td>ルームを作るときに選んだ保存期間（24 時間・7 日・30 日）まで</td>
                    </tr>
                    <tr>
                        <td>接続元の IP アドレス、ブラウザごとの ID（ランダムな文字列）</td>
                        <td>ルームの作成・投稿の回数に上限を設けて、荒らしを防ぐため。いいねを 1 人 1 回にするため</td>
                        <td>IP アドレスは最大 3 時間。ブラウザごとの ID は、いいねとあわせてルームの保存期間まで</td>
                    </tr>
                    <tr>
                        <td>エラーの記録</td>
                        <td>障害の調査のため</td>
                        <td>2 週間</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="mb-0">
            期間が過ぎたデータは自動で削除します（削除の処理が実際に動くまで、数日かかることがあります）。
            ブラウザごとの ID・ニックネーム・主催者用の鍵・自分の投稿を取り消すための鍵は、お使いのブラウザ（localStorage）にも残します。
            投稿はルームの参加者全員が見られます。個人を特定できる内容は書かないでください。
        </p>
    </section>

    {{-- 運営者が自分の YouTube チャンネルを分析するためのアプリ（Google Cloud の OAuth アプリ）。同意画面のホームページ・プライバシーポリシーにこのサイトの URL を使うため、ここに書く --}}
    <section class="policy-section">
        <h2 class="policy-heading">4. YouTube 分析ツール（Google API の利用）</h2>
        <p>
            運営者は、自分が運営する YouTube チャンネルを分析するためのツール「R&amp;R Analytics」（Google の同意画面に出る名前。以下「分析ツール」）を使っています。
            分析ツールは、このサイトを閲覧する方のデータは扱いません。
        </p>
        <h3 class="policy-subheading">取得するデータ</h3>
        <p>
            運営者の Google アカウント（ブランドアカウント「Rain &amp; Realms」）で許可したうえで、YouTube のデータを<strong>読み取り専用</strong>で取得します。
            使う権限（スコープ）は <code>youtube.readonly</code> と <code>yt-analytics.readonly</code> だけで、動画の投稿・編集・削除はできません。
            取得するのは、チャンネルと動画の一覧、再生回数、視聴時間、チャンネル登録者の増減などの統計です。
        </p>
        <h3 class="policy-subheading">使い方と保存先</h3>
        <p>
            取得したデータは、運営者自身のチャンネルの分析にだけ使います。第三者に提供したり、販売したり、広告に使ったりすることはありません。
            分析した結果は、レポートとして運営者だけが見られる非公開の保存先（GitHub の非公開のリポジトリと、Slack）に保存します。
            YouTube から取得した数字は、このレポートの形でだけ保存し、運営者が不要になった時点で削除します。
        </p>
        <p>
            Google から受け取る認証の情報（OAuth のリフレッシュトークン）は、分析を実行するクラウドの実行環境にシークレットとして保存し、このサイトのサーバーには置きません。
        </p>
        <h3 class="policy-subheading">連携の解除</h3>
        <p>
            Google アカウントの<a href="https://myaccount.google.com/connections" target="_blank" rel="noopener noreferrer">サードパーティ製のアプリとサービス</a>から、分析ツールへのアクセス権をいつでも削除できます。削除すると、保存しているリフレッシュトークンも使えなくなり、新しくデータを取得できなくなります。
        </p>
        <h3 class="policy-subheading">Google のポリシー</h3>
        <p class="mb-0">
            分析ツールが Google API から受け取った情報の使用と、ほかのアプリへの転送は、<a href="https://developers.google.com/terms/api-services-user-data-policy" target="_blank" rel="noopener noreferrer" lang="en">Google API Services User Data Policy</a>（Limited Use の要件を含む）に従います。
            YouTube のデータは <a href="https://developers.google.com/youtube/terms/api-services-terms-of-service" target="_blank" rel="noopener noreferrer">YouTube API サービスの利用規約</a>にもとづいて取得しており、Google での扱いは <a href="https://policies.google.com/privacy?hl=ja" target="_blank" rel="noopener noreferrer">Google のプライバシーポリシー</a> をご覧ください。
        </p>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">5. 第三者への提供</h2>
        <p class="mb-0">
            保存したデータを、法令にもとづく場合を除き、第三者に提供することはありません。
            サーバーには Amazon Web Services を使っており、データはその上で保管しています。
        </p>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">6. 免責事項</h2>
        <ul class="mb-0">
            <li>便利ツールの結果（計算・変換・整形・正規表現の判定など）は目安です。正しさを保証するものではなく、結果を使って生じた損害について運営者は責任を負いません。大切な用途では、ほかの方法でも確かめてください。</li>
            <li>寿命の計算は、公表されている平均寿命（0 歳の平均余命）をもとにしたもので、ひとりひとりの寿命を表すものではありません。</li>
            <li>匿名質問ボードの投稿の内容は、投稿した人の責任です。法令に反する投稿や他人を傷つける投稿は、運営者が削除することがあります。</li>
            <li>ツールやページは、予告なく変更・停止することがあります。</li>
            <li>このサイトからリンクしている外部のサイトの内容について、運営者は責任を負いません。</li>
            <li>QR コードは株式会社デンソーウェーブの登録商標です。</li>
        </ul>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">7. お問い合わせ</h2>
        <p class="mb-0">
            このページの内容や、質問ボードの投稿の削除などについては、運営者の X（<a href="https://x.com/TakaponEng" target="_blank" rel="noopener noreferrer">@TakaponEng</a>）までご連絡ください。
        </p>
    </section>

    <section class="policy-section">
        <h2 class="policy-heading">8. 変更</h2>
        <p class="mb-0">このページの内容は、必要に応じて変更します。変更したときは、このページでお知らせします。</p>
    </section>

    <p class="policy-date">2026 年 11 月 4 日 制定<br>2027 年 1 月 1 日 改定</p>
</div>

@endsection
