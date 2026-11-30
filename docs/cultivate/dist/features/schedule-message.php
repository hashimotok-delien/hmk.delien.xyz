<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>予約投稿 - Cultivate ドキュメント</title>
<meta name="description" content="予約投稿 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="予約投稿 - Cultivate ドキュメント">
<meta property="og:description" content="予約投稿 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\schedule-message">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="予約投稿 - Cultivate ドキュメント">
<meta name="twitter:description" content="予約投稿 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">予約投稿 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📅</div>
        <h1>予約投稿</h1>
        <p>メッセージを指定日時に自動投稿</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 予約投稿とは？</strong>
         Discordのメッセージリンクを登録し、指定した日時に
         <strong>自動で再投稿</strong>する機能です。
         お知らせやイベント告知などを事前に準備しておけます。</p>
      </div>

      <h2>概要</h2>
      <p>
        予約投稿機能は、メッセージリンクを設定に登録し、
        指定した日時になると自動的に指定チャンネルに投稿します。
        投稿にはWebhookを使用することも可能で、
        名前やアイコンをカスタマイズして送信できます。
      </p>
      <p>
        バックグラウンドループが30秒ごとに動作し、
        投稿時刻を過ぎた設定を自動で処理します。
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
            <td>メッセージリンク登録</td>
            <td>既存のメッセージリンクから内容を取得して予約</td>
          </tr>
          <tr>
            <td>日時指定投稿</td>
            <td>特定の日時に自動投稿（秒単位で指定可能）</td>
          </tr>
          <tr>
            <td>チャンネル指定</td>
            <td>投稿先チャンネルを個別に設定</td>
          </tr>
          <tr>
            <td>Webhook投稿</td>
            <td>Webhookを使用して名前・アイコンをカスタマイズ</td>
          </tr>
          <tr>
            <td>投稿者プリセット</td>
            <td><a href="author-settings">投稿者設定</a>
            （<code>/投稿者設定</code>）で作成した投稿者を選択して投稿</td>
          </tr>
          <tr>
            <td>有効/無効切替</td>
            <td>個別の予約設定を一時的に無効化可能</td>
          </tr>
          <tr>
            <td>ステータス管理</td>
            <td>pending / posted / cancelled の状態管理</td>
          </tr>
          <tr>
            <td>自動ループ</td>
            <td>30秒間隔で投稿チェック＆自動実行</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "予約投稿設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定一覧",
      "channel": "予約投稿設定",
      "embed": {
        "title": "📅 朝の挨拶",
        "fields": [
          {"name": "ステータス", "value": "🕐 待機中"},
          {"name": "📌 投稿先チャンネル", "value": "#general"},
          {"name": "🔗 メッセージリンク", "value": "https://discord.com/channels/123456789012345678/234567890123456789/345678901234567890"}
        ],
        "footer": "ページ 1/1 | 合計: 1件"
      },
      "buttons": [
        {"label": "✏️ 編集", "style": "primary"},
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/予約投稿設定</code> で開く設定一覧。設定はページ送りで1件ずつ表示されます。"
    },
    {
      "tab": "編集画面",
      "channel": "予約投稿設定",
      "embed": {
        "title": "📅 朝の挨拶",
        "fields": [
          {"name": "ステータス", "value": "🕐 待機中"},
          {"name": "予約投稿", "value": "🟢 有効"},
          {"name": "📌 投稿先チャンネル", "value": "#general"},
          {"name": "投稿日時", "value": "2026/12/31 23:59"}
        ]
      },
      "buttons": [
        {"label": "🔗 基本設定", "style": "primary"},
        {"label": "🟢 有効", "style": "green"},
        {"label": "📌 投稿先設定"},
        {"label": "👤 投稿者設定"},
        {"label": "💾 保存", "style": "green"},
        {"label": "🔙 戻る"}
      ],
      "caption": "▲ 編集画面。有効/無効ボタンは現在の状態を表し、押すと切り替わります。"
    }
  ]
}
        </script>
      </div>

      <h2>設定項目</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>名前</td>
            <td>設定の管理名</td>
          </tr>
          <tr>
            <td>メッセージリンク</td>
            <td>予約するメッセージのURL
              （<code>https://discord.com/channels/...</code> 形式）</td>
          </tr>
          <tr>
            <td>投稿チャンネル</td>
            <td>メッセージを投稿する先のチャンネル
              （編集画面の「📌 投稿先設定」で選択。
              現在の投稿先はセレクトに初期表示されます）</td>
          </tr>
          <tr>
            <td>投稿日時</td>
            <td>投稿を実行する日時（秒単位で指定）</td>
          </tr>
          <tr>
            <td>Webhook名</td>
            <td>Webhook使用時の投稿者名（省略可・投稿者プリセットを
            選択した場合は不要）</td>
          </tr>
          <tr>
            <td>Webhookアイコン</td>
            <td>Webhook使用時のアイコンURL（省略可・投稿者プリセットを
            選択した場合は不要）</td>
          </tr>
          <tr>
            <td>有効/無効</td>
            <td>この予約設定を有効にするかどうか
              （編集画面のボタンは現在の状態を表し、
              押すと切り替わります）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>使い方の流れ</h2>
      <ol class="steps">
        <li>
          <strong>メッセージを準備</strong>
          予約したい内容のメッセージを任意のチャンネルに投稿します。
        </li>
        <li>
          <strong>メッセージリンクをコピー</strong>
          投稿したメッセージのリンクをコピーします
          （Shift+右クリック → 「メッセージリンクをコピー」）。
        </li>
        <li>
          <strong>/予約投稿設定 を実行</strong>
          設定パネルを開き、新規作成から予約設定を登録します。
          メッセージリンク、投稿先チャンネル、投稿日時を入力します。
        </li>
        <li>
          <strong>自動投稿</strong>
          指定日時になると自動で投稿されます。
        </li>
      </ol>

      <h2>編集画面の操作</h2>
      <ul>
        <li>「🟢 有効」／「🔴 無効」ボタンは
        <strong>現在の状態</strong>を表します。ボタンを押すと
        有効・無効が切り替わり、「💾 保存」で確定します</li>
        <li>「📌 投稿先設定」では、現在の投稿先チャンネルが
        セレクトの初期値として選択された状態で開きます</li>
      </ul>

      <h2>投稿者設定（プリセット連携）</h2>
      <p>
        予約投稿の編集画面の「👤 投稿者設定」ボタンから、
        <a href="author-settings">投稿者設定</a>
        （<code>/投稿者設定</code>）で作成した投稿者プリセットを
        選択できます。プリセットを選択すると、そのプリセットに
        設定された表示名・アイコンが自動で適用されるため、
        個別設定の名前・アイコンは入力不要です。
      </p>
      <ul>
        <li>プリセット未選択の場合は、従来どおり名前・アイコンを
        手動で設定できます</li>
        <li>プリセットを後から編集すると、この予約投稿にも
        変更が自動反映されます</li>
      </ul>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/予約投稿設定</div>
        <div class="cmd-desc">
          予約投稿設定パネルを開きます。
          予約設定の作成・編集・削除・一覧表示が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>メッセージリンクは同じサーバー内のメッセージである必要があります</li>
        <li>Botがメッセージを取得するには、元のメッセージが存在し、かつBotがそのチャンネルを閲覧できる必要があります</li>
        <li>投稿後も設定は削除されず、ステータスが <code>posted</code> に変わります（再度有効化して再利用可能）</li>
        <li>Webhookを使用する場合、BotにWebhook管理権限が必要です</li>
        <li>投稿チャンネルはテキストチャンネルである必要があります</li>
        <li>既に投稿済みの設定を再有効化すると、同じ内容が再度投稿されます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>