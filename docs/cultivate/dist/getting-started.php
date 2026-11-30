<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>導入方法 - Cultivate ドキュメント</title>
<meta name="description" content="導入方法 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="導入方法 - Cultivate ドキュメント">
<meta property="og:description" content="導入方法 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/getting-started">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="導入方法 - Cultivate ドキュメント">
<meta name="twitter:description" content="導入方法 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta name="twitter:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<link rel="icon" type="image/svg+xml"
      href="./assets/img/favicon.svg">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="./../assets/fonts/noto-sans-jp-400.woff2?v=1">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="./../assets/fonts/noto-sans-jp-700.woff2?v=1">
<link rel="stylesheet"
      href="./assets/css/style.css?v=0">
<script src="./assets/js/main.js?v=0"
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
    <a href="./"><span class="nav-icon">🏠</span>トップ</a>
    <a href="./getting-started"><span class="nav-icon">🚀</span>導入方法</a>
    <a href="./commands"><span class="nav-icon">📜</span>コマンド一覧</a>
    <a href="./faq"><span class="nav-icon">❓</span>FAQ</a>
    <a href="./server-spec"><span class="nav-icon">🖥️</span>サーバースペック</a>

    <div class="nav-section">運営系機能</div>
    <!-- <a href="./features/role-panel"><span class="nav-icon">👤</span>役職パネル</a> -->
    <a href="./features/settings"><span class="nav-icon">⚙️</span>設定パネル</a>
    <a href="./features/welcome-message"><span class="nav-icon">👋</span>ウェルカムメッセージ</a>
    <a href="./features/boost-message"><span class="nav-icon">🚀</span>ブーストメッセージ</a>
    <a href="./features/bump-notice"><span class="nav-icon">🔔</span>BUMP通知</a>
    <a href="./features/sticky"><span class="nav-icon">📌</span>吊下げメッセージ</a>
    <a href="./features/category-name"><span class="nav-icon">📂</span>カテゴリ名設定</a>
    <a href="./features/role-check"><span class="nav-icon">🛂</span>必須ロール確認</a>
    <a href="./features/server-cooperation"><span class="nav-icon">🔗</span>サーバー連携</a>
    <a href="./features/role-sync"><span class="nav-icon">🎭</span>ロール同期</a>
    <a href="./features/log"><span class="nav-icon">🗂️</span>ログ</a>
    <a href="./features/auto-kick"><span class="nav-icon">🦵</span>自動KICK</a>
    <a href="./features/dm-friend-certification"><span class="nav-icon">🤝</span>DM/フレンド許可取り</a>
    <a href="./features/author-settings"><span class="nav-icon">👤</span>投稿者設定</a>
    <!-- <a href="./features/ch-role"><span class="nav-icon">📝</span>自動ロール付与</a> -->
    <a href="./features/auto-reaction"><span class="nav-icon">😊</span>自動リアクション</a>
    <a href="./features/category-sync"><span class="nav-icon">📋</span>カテゴリ権限同期</a>
    <a href="./features/template-channel"><span class="nav-icon">📂</span>テンプレチャンネル設定</a>
    <a href="./features/period-message"><span class="nav-icon">⏰</span>定期メッセージ</a>
    <a href="./features/delien-calendar"><span class="nav-icon">📅</span>でりえんカレンダー</a>
    <a href="./features/recruitment"><span class="nav-icon">🔱</span>裏募集</a>
    <a href="./features/secret-delivery"><span class="nav-icon">💌</span>ひみつ便</a>

    <div class="nav-section">VC系機能</div>
    <a href="./features/back-2shot"><span class="nav-icon">🔒</span>裏2shot</a>
    <a href="./features/sleep"><span class="nav-icon">💤</span>寝落ち送り</a>
    <a href="./features/vc-control"><span class="nav-icon">🎤</span>VC制御</a>
    <a href="./features/vc-counter"><span class="nav-icon">📊</span>VCカウンター</a>
    <a href="./features/inchat-clean"><span class="nav-icon">🧹</span>インチャ掃除</a>

    <div class="nav-section">ユーザー機能</div>
    <a href="./features/profile"><span class="nav-icon">🖼️</span>プロフィール(v1)</a>
    <a href="./features/profile-v2"><span class="nav-icon">🆕</span>プロフィール v2</a>
    <a href="./features/profile-judging"><span class="nav-icon">🧑‍⚖️</span>プロフ審査</a>
    <a href="./features/profile-template-check"><span class="nav-icon">📝</span>プロフテンプレ</a>
    <a href="./features/reaction"><span class="nav-icon">❤️</span>プロフリアクション</a>
    <a href="./features/rank"><span class="nav-icon">🏆</span>ランクシステム</a>
    <a href="./features/schedule-message"><span class="nav-icon">📅</span>予約投稿</a>
    <a href="./features/self-message-delete"><span class="nav-icon">🗑️</span>自己メッセージ削除</a>

    <div class="nav-section">🎲 ゲーム・ユーティリティ</div>
    <a href="./features/king-game"><span class="nav-icon">👑</span>王様ゲーム</a>
    <a href="./features/spectate-panel"><span class="nav-icon">👀</span>見学パネル</a>
    <a href="./features/timer"><span class="nav-icon">⏰</span>タイマー</a>
    <a href="./features/dice"><span class="nav-icon">🎲</span>ダイス</a>

    <div class="nav-section">その他</div>
    <a href="./updates"><span class="nav-icon">📋</span>更新履歴</a>
    <a href="./known-issues"><span class="nav-icon">⚠️</span>既知の不具合</a>
    <a href="./features/spoiler-check"><span class="nav-icon">🔞</span>スポイラー判定</a>
    <a href="./features/command-prefix"><span class="nav-icon">⌨️</span>接頭辞変更</a>
    <!-- <a href="./features/analytics"><span class="nav-icon">📊</span>アナリティクス</a> -->
    <a href="./features/mbti"><span class="nav-icon">🧠</span>MBTI機能</a>
    <!-- <a href="./features/character"><span class="nav-icon">🎭</span>キャラクター設定</a> -->
  </nav>
</aside>


  <main class="main-content">
    <div class="topbar">
  <div class="page-title">導入方法 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <h1>🚀 導入方法</h1>
      <p>
        Cultivate をサーバーに導入する手順を説明します。
      </p>

      <h2>導入の流れ</h2>
      <ol class="steps">
        <li>
          <strong>サポートサーバーに参加</strong>
          下記のリンクからサポートサーバーに参加してください。
          <br>
          <a href="https://discord.gg/AmMkFhhD2D" class="btn btn-outline" style="margin-top: 8px;" target="_blank">サポートサーバーへ</a>
        </li>
        <li>
          <strong>ルールを確認・同意</strong>
          サポートサーバー内のルールを確認し、同意してください。
        </li>
        <li>
          <strong>導入チケットを送信</strong>
          サポートサーバー内のチケットシステムから導入リクエストを送信してください。
          導入にはサーバーの管理者権限が必要です。
        </li>
        <li>
          <strong>Bot が参加</strong>
          チケット処理後、Bot があなたのサーバーに参加します。
        </li>
      </ol>

      <div class="alert alert-info">
        <p><strong>💡 注意:</strong> Cultivate は界隈サーバー専用の無料配布 Bot です。導入にはサーバー管理者権限が必要です。</p>
      </div>

      <h2>初期設定</h2>
      <p>Bot が参加したら、以下の設定を行ってください。</p>

      <h3>1. 設定パネルを開く</h3>
      <p>
        管理者権限を持つアカウントで、以下のコマンドを実行します。
      </p>
      <pre><code>/設定パネル</code></pre>
      <p>
        設定パネルが表示されます。このパネルは管理用のため、一般ユーザーから見えないチャンネルに設置することを推奨します。
      </p>

      <h3>2. 各機能の設定</h3>
      <p>設定パネルから以下の機能を ON/OFF できます。</p>
      <ul>
        <li><strong>寝落ち送り機能</strong> — VC 寝落ちメンバーの自動移動</li>
        <li><strong>Bot 接続時自動人数調整</strong> — Bot の VC 入退室時の人数制限調整</li>
        <li><strong>画像投稿スポイラー判定</strong> — スポイラーなし画像の自動削除</li>
      </ul>

      <h3>3. 各機能の詳細設定</h3>
      <p>
        各機能の詳細な設定方法は、サイドバーから各機能のドキュメントを参照してください。
      </p>

      <div class="card-grid" style="margin-top: 32px;">
        <!-- <div class="card">
          <h3>👤 役職パネル</h3>
          <p>ユーザー自身がロールを選択できるパネルを設置します。</p>
          <a href="features/role-panel">設定方法 →</a>
        </div> -->
        <div class="card">
          <h3>🔒 裏2shot</h3>
          <p>性別ベースのプライベート VC を作成します。</p>
          <a href="features/back-2shot">設定方法 →</a>
        </div>
        <div class="card">
          <h3>📌 吊下げメッセージ</h3>
          <p>チャンネルに固定メッセージを表示します。</p>
          <a href="features/sticky">設定方法 →</a>
        </div>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
