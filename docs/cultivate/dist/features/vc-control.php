<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>VC制御 - Cultivate ドキュメント</title>
<meta name="description" content="VC制御 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="VC制御 - Cultivate ドキュメント">
<meta property="og:description" content="VC制御 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\vc-control">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="VC制御 - Cultivate ドキュメント">
<meta name="twitter:description" content="VC制御 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">VC制御 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🎤</div>
        <h1>VC制御</h1>
        <p>Bot の VC 入退室を制御し、快適な VC 環境を維持</p>
      </div>

      <h2>概要</h2>
      <p>
        VC制御機能は、Bot の VC への入退室管理や、人数制限の自動調整を行う機能です。
      </p>

      <h3>Bot 接続時自動人数調整</h3>
      <p>
        Bot が人数制限のある VC へ入退室した際に、VC の人数制限を自動で調整します。
        Bot が入室したときは制限人数を +1 し、退室したときは -1 することで、
        本来のユーザー収容数を維持します。
      </p>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "設定パネル（VC設定）のプレビュー",
  "screens": [
    {
      "channel": "設定パネル",
      "embed": {
        "title": "どの設定を変更しますか？",
        "fields": [
          {"name": "コマンド設定", "value": "⌨️接頭辞変更(デフォルト`!?`)"},
          {"name": "VC設定", "value": "🤖Bot接続時自動人数調整"},
          {"name": "投稿設定", "value": "🖼️画像投稿スポイラー判定"},
          {"name": "パネル更新", "value": "🔄 パネル更新"}
        ],
        "footer": "Cultivate"
      },
      "buttons": [
        {"label": "⌨️", "title": "接頭辞変更"},
        {"label": "🤖", "style": "green", "title": "Bot接続時自動人数調整"},
        {"label": "🖼️", "title": "画像投稿スポイラー判定"},
        {"label": "🔄", "title": "パネル更新"}
      ],
      "caption": "▲ <code>/設定パネル</code> の 🤖 ボタンを押すと「Bot接続時自動人数調整」の ON / OFF が切り替わり、結果が実行者だけに表示されます。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>
      <ol class="steps">
        <li>
          <strong>設定パネルを開く</strong>
          <code>/設定パネル</code> を実行
        </li>
        <li>
          <strong>機能を ON にする</strong>
          「Bot接続時自動人数調整」を ON に設定
        </li>
      </ol>

      <h2>VC入退室コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/join</div>
        <div class="cmd-desc">現在自分がいる VC に Bot を呼びます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/leave</div>
        <div class="cmd-desc">現在 Bot がいる VC から切断します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>空VC自動削除</h3>
      <p>
        Bot は VC から全員が切断された際に、自動で空の VC を削除する処理を行います。
        これにより、不要な VC が残り続けることを防ぎます。
      </p>

      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> 自動人数調整機能は、裏2shot の VC やイベント用 VC など、人数制限が重要なシーンで特に役立ちます。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
