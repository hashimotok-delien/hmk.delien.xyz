<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>でりえんカレンダー - Cultivate ドキュメント</title>
<meta name="description" content="でりえんカレンダー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="でりえんカレンダー - Cultivate ドキュメント">
<meta property="og:description" content="でりえんカレンダー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\delien-calendar">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="でりえんカレンダー - Cultivate ドキュメント">
<meta name="twitter:description" content="でりえんカレンダー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta name="twitter:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<link rel="icon" type="image/svg+xml"
      href="../assets/img/favicon.svg">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="../../assets/fonts/noto-sans-jp-400.woff2?v=1">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="../../assets/fonts/noto-sans-jp-700.woff2?v=1">
<link rel="stylesheet"
      href="../assets/css/style.css?v=0">
<script src="../assets/js/main.js?v=0"
        defer></script>

</head>
<body>
  <button class="mobile-menu-btn" id="mobile-menu-btn">☰</button>
<div class="mobile-menu-overlay" id="menu-overlay"></div>

<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="logo">𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮</div>
    <div class="logo-sub">ドキュメント</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">はじめに</div>
    <a href="../"><span class="nav-icon">🏠</span>トップ</a>
    <a href="../getting-started"><span class="nav-icon">🚀</span>導入方法</a>
    <a href="../commands"><span class="nav-icon">📜</span>コマンド一覧</a>
    <a href="../faq"><span class="nav-icon">❓</span>FAQ</a>
    <a href="../server-spec"><span class="nav-icon">🖥️</span>サーバースペック</a>

    <div class="nav-section">運営系機能</div>
    <!-- <a href="../features/role-panel"><span class="nav-icon">👤</span>役職パネル</a> -->
    <a href="../features/settings"><span class="nav-icon">⚙️</span>設定パネル</a>
    <a href="../features/welcome-message"><span class="nav-icon">👋</span>ウェルカムメッセージ</a>
    <a href="../features/boost-message"><span class="nav-icon">🚀</span>ブーストメッセージ</a>
    <a href="../features/bump-notice"><span class="nav-icon">🔔</span>BUMP通知</a>
    <a href="../features/sticky"><span class="nav-icon">📌</span>吊下げメッセージ</a>
    <a href="../features/category-name"><span class="nav-icon">📂</span>カテゴリ名設定</a>
    <a href="../features/role-check"><span class="nav-icon">🛂</span>必須ロール確認</a>
    <a href="../features/server-cooperation"><span class="nav-icon">🔗</span>サーバー連携</a>
    <a href="../features/role-sync"><span class="nav-icon">🎭</span>ロール同期</a>
    <a href="../features/log"><span class="nav-icon">🗂️</span>ログ</a>
    <a href="../features/auto-kick"><span class="nav-icon">🦵</span>自動KICK</a>
    <a href="../features/dm-friend-certification"><span class="nav-icon">🤝</span>DM/フレンド許可取り</a>
    <a href="../features/author-settings"><span class="nav-icon">👤</span>投稿者設定</a>
    <!-- <a href="../features/ch-role"><span class="nav-icon">📝</span>自動ロール付与</a> -->
    <a href="../features/auto-reaction"><span class="nav-icon">😊</span>自動リアクション</a>
    <a href="../features/category-sync"><span class="nav-icon">📋</span>カテゴリ権限同期</a>
    <a href="../features/template-channel"><span class="nav-icon">📂</span>テンプレチャンネル設定</a>
    <a href="../features/period-message"><span class="nav-icon">⏰</span>定期メッセージ</a>
    <a href="../features/delien-calendar"><span class="nav-icon">📅</span>でりえんカレンダー</a>
    <a href="../features/recruitment"><span class="nav-icon">🔱</span>裏募集</a>
    <a href="../features/secret-delivery"><span class="nav-icon">💌</span>ひみつ便</a>

    <div class="nav-section">VC系機能</div>
    <a href="../features/back-2shot"><span class="nav-icon">🔒</span>裏2shot</a>
    <a href="../features/sleep"><span class="nav-icon">💤</span>寝落ち送り</a>
    <a href="../features/vc-control"><span class="nav-icon">🎤</span>VC制御</a>
    <a href="../features/vc-counter"><span class="nav-icon">📊</span>VCカウンター</a>
    <a href="../features/inchat-clean"><span class="nav-icon">🧹</span>インチャ掃除</a>

    <div class="nav-section">ユーザー機能</div>
    <a href="../features/profile"><span class="nav-icon">🖼️</span>プロフィール(v1)</a>
    <a href="../features/profile-v2"><span class="nav-icon">🆕</span>プロフィール v2</a>
    <a href="../features/profile-judging"><span class="nav-icon">🧑‍⚖️</span>プロフ審査</a>
    <a href="../features/profile-template-check"><span class="nav-icon">📝</span>プロフテンプレ</a>
    <a href="../features/reaction"><span class="nav-icon">❤️</span>プロフリアクション</a>
    <a href="../features/rank"><span class="nav-icon">🏆</span>ランクシステム</a>
    <a href="../features/schedule-message"><span class="nav-icon">📅</span>予約投稿</a>
    <a href="../features/self-message-delete"><span class="nav-icon">🗑️</span>自己メッセージ削除</a>

    <div class="nav-section">🎲 ゲーム・ユーティリティ</div>
    <a href="../features/king-game"><span class="nav-icon">👑</span>王様ゲーム</a>
    <a href="../features/spectate-panel"><span class="nav-icon">👀</span>見学パネル</a>
    <a href="../features/timer"><span class="nav-icon">⏰</span>タイマー</a>
    <a href="../features/dice"><span class="nav-icon">🎲</span>ダイス</a>

    <div class="nav-section">その他</div>
    <a href="../updates"><span class="nav-icon">📋</span>更新履歴</a>
    <a href="../known-issues"><span class="nav-icon">⚠️</span>既知の不具合</a>
    <a href="../features/spoiler-check"><span class="nav-icon">🔞</span>スポイラー判定</a>
    <a href="../features/command-prefix"><span class="nav-icon">⌨️</span>接頭辞変更</a>
    <!-- <a href="../features/analytics"><span class="nav-icon">📊</span>アナリティクス</a> -->
    <a href="../features/mbti"><span class="nav-icon">🧠</span>MBTI機能</a>
    <!-- <a href="../features/character"><span class="nav-icon">🎭</span>キャラクター設定</a> -->
  </nav>
</aside>


  <main class="main-content">
    <div class="topbar">
  <div class="page-title">でりえんカレンダー - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📅</div>
        <h1>でりえんカレンダー</h1>
        <p>DeLien Calender の予定をDiscordへ自動通知</p>
      </div>

      <div class="alert alert-info">
        <p><strong>🆕 新機能:</strong> この機能は <strong>v1.9.0</strong> で追加されました。</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 でりえんカレンダーとは？</strong>
        <a href="https://calendar.delien.xyz/">DeLien Calender</a> に
        登録した予定の作成・編集・削除・開始前リマインドを
        指定したチャンネルへ自動で投稿する機能です。
        予定の取得はBotが<strong>約30秒ごと</strong>に行います。</p>
      </div>

      <h2>概要</h2>
      <p>
        でりえんカレンダー連携は、DeLien Calender の Web API（v1）を
        利用して予定の通知をDiscordへ配信します。
        通知先のチャンネルは<strong>サーバーごと</strong>に、
        通知する内容（対象イベント・リマインド時刻・通知本文）は
        <strong>カレンダーごと</strong>に設定できます。
      </p>
      <p>
        APIトークンは<strong>ユーザー単位（全サーバー共通）</strong>で
        保存されるため、一度登録すれば
        同じアカウントで管理しているサーバーすべてで利用できます。
        カレンダー所有者がサーバーで共有したあとは、
        そのサーバーの<strong>管理者であれば誰でも</strong>
        設定を変更できます。
      </p>

      <h2>機能一覧</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>機能</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>トークン管理</td>
            <td>DeLien Calender のAPIトークンを登録・削除（暗号化して保存／登録した本人のみ表示）</td>
          </tr>
          <tr>
            <td>予定の自動通知</td>
            <td>予定作成・編集・削除・開始前リマインドを指定チャンネルへ投稿</td>
          </tr>
          <tr>
            <td>サーバーごとの通知先</td>
            <td>カレンダーごとに投稿先チャンネルと有効・無効を設定</td>
          </tr>
          <tr>
            <td>共有設定の共同管理</td>
            <td>カレンダー所有者が共有したあとは、そのサーバーの管理者なら誰でも設定を変更</td>
          </tr>
          <tr>
            <td>投稿者設定</td>
            <td>Webhook投稿の表示名・アイコンをサーバーごとに変更</td>
          </tr>
          <tr>
            <td>トリガー別の通知本文</td>
            <td>予定作成・編集・削除・開始前リマインドで本文を個別に設定</td>
          </tr>
          <tr>
            <td>予定一覧</td>
            <td><code>/でりえんカレンダー</code> で予定を期間指定して表示</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "でりえんカレンダー設定画面のプレビュー",
  "screens": [
    {
      "tab": "メインパネル",
      "channel": "でりえんカレンダー設定",
      "avatar": "📅",
      "embed": {
        "title": "📅 でりえんカレンダー設定",
        "desc": "**トークン**: わたしのカレンダー（✅ 有効）<br>**識別子**: `1a2b3c4d`（このトークンでAPIへアクセスします）<br>**スコープ**: read, write<br><br>このトークンはこのサーバーの登録です。通知の中身はカレンダー共通、送信先はサーバーごとに設定します。",
        "fields": [
          {"name": "このサーバーの通知設定", "value": "・**サークル予定**（`circle`）｜ 所有者: 管理者 → #general ｜ 有効 ｜ 作成・編集・削除・リマインド"}
        ],
        "footer": "共有中のカレンダーは、管理者であれば誰でも設定を変更できます。"
      },
      "buttons": [
        {"label": "⚙️ カレンダー設定", "style": "primary"},
        {"label": "🔑 トークン再登録", "style": "green"},
        {"label": "🗑️ トークン削除", "style": "danger"},
        {"label": "🔄 同期"}
      ],
      "caption": "▲ <code>/でりえんカレンダー設定</code> のメインパネル。"
    },
    {
      "tab": "カレンダー設定",
      "channel": "通知設定",
      "avatar": "📅",
      "embed": {
        "title": "📅 サークル予定 の通知設定（1 / 2）",
        "desc": "カレンダー `circle` ｜ 共有元: 管理者",
        "fields": [
          {"name": "📢 送信先チャンネル", "value": "#general"},
          {"name": "🔔 通知", "value": "有効"},
          {"name": "🔗 共有状態", "value": "共有中"},
          {"name": "🔔 通知イベント（カレンダー共通）", "value": "作成・編集・削除・リマインド"},
          {"name": "⏰ リマインド（カレンダー共通）", "value": "15分前"},
          {"name": "📝 通知本文（カレンダー共通）", "value": "**作成**: @everyone 新しい予定が追加されました<br>**編集**: 予定が変更されました<br>**削除**: 予定が削除されました<br>**リマインド**: まもなく開始します"}
        ],
        "footer": "通知イベント・本文・リマインドはカレンダー共通の設定です。"
      },
      "select": "🔔 通知イベント（カレンダー共通）",
      "buttons": [
        {"label": "◀ 前へ"},
        {"label": "次へ ▶"},
        {"label": "📢 送信先チャンネル", "style": "primary"},
        {"label": "📝 本文/リマインド", "style": "primary"},
        {"label": "👤 投稿者設定"},
        {"label": "🔔 通知: 有効", "style": "green"},
        {"label": "🗑️ 設定を削除", "style": "danger"},
        {"label": "↩️ 戻る"}
      ],
      "caption": "▲ 「⚙️ カレンダー設定」から開く、カレンダーごとの通知設定。"
    }
  ]
}
        </script>
      </div>

      <h2>使い方</h2>

      <h3>1. APIトークンを発行する</h3>
      <p>
        <a href="https://calendar.delien.xyz/api_tokens.php">DeLien Calender
        の管理画面</a>でAPIトークンを発行します。
        トークンは<strong>カレンダーの所有者（作成者）のみ</strong>が
        発行できます。発行時に一度だけ表示されるので、
        コピーしておいてください。
      </p>

      <h3>2. トークンを登録する</h3>
      <p>
        <code>/でりえんカレンダー設定</code> を実行し、
        「🔑 トークン登録」からAPIトークンを入力します。
        登録したトークンは全サーバー共通で、
        <strong>登録した本人だけが表示・管理できます</strong>
        （他の管理者にはトークンの状態も表示されません）。
      </p>

      <h3>3. サーバーでカレンダーを共有する</h3>
      <p>
        「カレンダー設定」から、共有するカレンダーの
        <strong>送信先チャンネル</strong>を設定し、
        通知を<strong>有効</strong>にします。
        送信先を設定していないカレンダーはそのサーバーへ
        通知されません。
      </p>

      <h3>4. 以降は管理者なら誰でも設定を変更できる</h3>
      <p>
        共有したあとは、そのサーバーの管理者であれば
        <strong>誰でも</strong>送信先チャンネル・有効／無効・
        投稿者などを変更できます。
        設定の変更はカレンダー所有者のトークンでAPIへ同期されるため、
        変更した人がトークンを持っている必要はありません。
      </p>

      <h3>設定画面の操作</h3>
      <p>メインパネル:</p>
      <ul>
        <li><strong>カレンダー設定</strong>: カレンダーごとの通知設定を開く</li>
        <li><strong>🔑 トークン登録 / トークン再登録</strong>: 自分のトークンを登録・差し替え</li>
        <li><strong>トークン削除</strong>: 自分のトークンを削除</li>
      </ul>
      <p>カレンダー設定ページ（全ページ共通の操作）:</p>
      <ul>
        <li><strong>前へ / 次へ</strong>: カレンダーを切り替え</li>
        <li><strong>通知イベント</strong>（セレクト）: 通知するイベントを選択（カレンダー共通）</li>
        <li><strong>送信先チャンネル</strong>: 通知先を選択（サーバーごと）</li>
        <li><strong>本文/リマインド</strong>: 予定作成・予定編集・予定削除・開始前リマインドの<strong>本文をそれぞれ個別に</strong>設定し、何分前に通知するかを指定（カレンダー共通）</li>
        <li><strong>投稿者設定</strong>: Webhook投稿の表示名とアイコン（サーバーごと）</li>
        <li><strong>通知: 有効 / 通知: 無効</strong>: そのサーバーでの通知の切り替え</li>
        <li><strong>設定を削除</strong>: そのサーバーの共有設定を削除</li>
        <li><strong>戻る</strong>: メインパネルへ戻る</li>
      </ul>
      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        トークンが失効している場合は 401 が返り、
        自動的に「失効」として記録されます。
        新しいトークンを登録し直してください。</p>
      </div>

      <h2>トークンをリセットしたとき</h2>
      <p>
        「トークン削除」ではトークンのみを削除し、
        <strong>各サーバーの共有設定（送信先チャンネル・有効設定・
        投稿者設定）は保持されます</strong>。
        同じアカウントでトークンを再登録すると、
        各サーバーで操作することなく元の設定のまま通知が再開します。
      </p>
      <p>
        トークンを再登録すると、その場で新しいトークンへ購読を
        貼り直すため、再起動や定期同期を待つ必要はありません。
        古いトークン側の購読は自動的に解除されます。
        なお、トークンは約20秒ごとにデータベースから読み直すため、
        別のプロセスで更新した場合も再起動なしで反映されます。
        古いトークンで認証エラーが返っても、
        差し替え後の新しいトークンが失効扱いになることはありません。
      </p>
      <p>
        パネルとログにはトークンの<strong>識別子</strong>
        （トークンのSHA-256の先頭8文字）が表示されます。
        「いまどのトークンで処理しているか」をこれで確認できます。
      </p>

      <h2>設定のスコープ</h2>
      <p>
        APIの購読はトークン単位で置き換わるため、
        通知の中身はカレンダー共通、送信先はサーバーごとになります。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>設定項目</th>
            <th>スコープ</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>通知イベント / 通知本文（トリガー別）/ リマインド分数</td>
            <td>カレンダー共通（同じカレンダーを使う全サーバーに反映）</td>
          </tr>
          <tr>
            <td>送信先チャンネル / 有効・無効 / 投稿者名・アイコン</td>
            <td>サーバーごと</td>
          </tr>
        </tbody>
      </table></div>

      <h2>トリガー別の通知本文</h2>
      <p>
        「本文/リマインド」から、次の4種類の本文を個別に設定できます。
        <strong>空欄にしたイベントは本文なし</strong>
        （Embedのみ）で投稿されます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>入力欄</th>
            <th>対象</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>作成時の本文</td>
            <td>予定が作成されたとき</td>
          </tr>
          <tr>
            <td>編集時の本文</td>
            <td>予定が編集されたとき</td>
          </tr>
          <tr>
            <td>削除時の本文</td>
            <td>予定が削除されたとき</td>
          </tr>
          <tr>
            <td>リマインド時の本文</td>
            <td>開始前リマインドのとき</td>
          </tr>
        </tbody>
      </table></div>
      <p>
        メンションは本文に直接書きます
        （例: <code>@everyone</code>、
        <code>&lt;@&amp;ロールID&gt;</code>）。
        旧バージョンで設定した共通のメンション本文は、
        すべてのイベントの本文として引き継がれます。
      </p>

      <h2>投稿方法</h2>
      <p>
        投稿はサーバー内に作成される
        <strong>「DeLien Calendar」という名前のWebhook</strong>から行われます
        （既定の表示名は <code>DeLien Calendar</code>、
        アイコンはサービスアイコン）。
        投稿者設定を変更すると、その名前・アイコンで投稿されます。
      </p>
      <p>
        Webhookを作成できない場合は、Botの通常メッセージとして
        投稿されます。
      </p>

      <h2>予定一覧コマンド</h2>
      <p>
        <code>/でりえんカレンダー</code> で予定の一覧を表示します。
        カレンダーは入力候補から選べます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>期間</th>
            <th>表示範囲</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>今週</td>
            <td>今週はじめから今週末まで</td>
          </tr>
          <tr>
            <td>今月</td>
            <td>今月1日から月末まで</td>
          </tr>
          <tr>
            <td>今後30日</td>
            <td>今日から30日後まで（既定）</td>
          </tr>
          <tr>
            <td>過去30日</td>
            <td>30日前から今日まで</td>
          </tr>
        </tbody>
      </table></div>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/でりえんカレンダー設定</div>
        <div class="cmd-desc">
          APIトークンの登録・削除と、カレンダーごとの
          通知設定を管理します。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/でりえんカレンダー</div>
        <div class="cmd-desc">
          カレンダーの予定一覧を表示します。
          <code>カレンダー</code>・<code>期間</code> を指定できます。
        </div>
        <div class="cmd-meta"><span class="tag tag-feature">全ユーザー</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>APIトークンはカレンダーの所有者のみ発行できます</li>
        <li>トークンを登録した本人だけがトークンの状態を確認・変更できます（他の管理者には表示されません）</li>
        <li>購読の登録はカレンダーの所有者であるアカウントでのみ行えます（所有者以外は拒否されます）</li>
        <li>予定の取得は約30秒間隔です（登録から通知まで最大30秒ほどかかります）</li>
        <li>予定が削除された場合も、削除の通知がそのまま投稿されます</li>
        <li>「設定を削除」でサーバーの共有を解除すると、そのサーバーへの通知は停止します（カレンダー共通設定は残ります）</li>
        <li>Webhookは投稿先チャンネルごとに作成されるため、Botに「Webhookの管理」権限が必要です</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
