<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>FAQ - Cultivate ドキュメント</title>
<meta name="description" content="FAQ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="FAQ - Cultivate ドキュメント">
<meta property="og:description" content="FAQ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/faq">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="FAQ - Cultivate ドキュメント">
<meta name="twitter:description" content="FAQ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">FAQ - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <h1>❓ FAQ</h1>
      <p>よくある質問とその回答をまとめています。</p>

      <h2>導入について</h2>

      <h3>Q. Cultivate は無料で使えますか？</h3>
      <p>
        <strong>A.</strong> はい、無料で基本利用できます。界隈サーバー専用の無料配布 Bot です。ただし，サーバーのストレージを圧迫するような機能やDiscordとの通信を多用する機能は制限されており，将来的に有料プランが導入される可能性があります。
      </p>

      <h3>Q. 導入には何が必要ですか？</h3>
      <p>
        <strong>A.</strong> サーバーの管理者権限が必要です。サポートサーバーに参加し、チケットから導入リクエストを送信してください。
      </p>

      <h3>Q. 複数のサーバーで使用できますか？</h3>
      <p>
        <strong>A.</strong> 基本的には1サーバーにつき1つの導入となります。詳細はサポートサーバーでお問い合わせください。
      </p>

      <h2>機能について</h2>

      <h3>Q. 裏2shot のプリセットはいくつまで作成できますか？</h3>
      <p>
        <strong>A.</strong> 特に上限は設定されていません。サーバーの規模や用途に応じて複数のプリセットを作成できます。
      </p>

      <h3>Q. 吊下げメッセージはいくつまで設定できますか？</h3>
      <p>
        <strong>A.</strong> 1サーバーあたり最大50個まで設定可能です。1チャンネルにつき1つの吊下げメッセージを設定できます。
      </p>

      <h3>Q. 役職パネルにはいくつのロールを設定できますか？</h3>
      <p>
        <strong>A.</strong> 1つのパネルにつき最大25個のロールを設定できます。
      </p>

      <h3>Q. 自動リアクションにはいくつの絵文字を設定できますか？</h3>
      <p>
        <strong>A.</strong> 最大20個の絵文字を設定できます。
      </p>

      <h2>トラブルシューティング</h2>

      <h3>Q. Bot が反応しません</h3>
      <p>
        <strong>A.</strong> 以下の点をご確認ください。
      </p>
      <ul>
        <li>Bot がサーバーにオンラインで参加しているか</li>
        <li>コマンドを実行するチャンネルで Bot の権限が適切に設定されているか</li>
        <li>必要な権限（メッセージ管理、ロール管理など）が付与されているか</li>
      </ul>

      <h3>Q. 設定パネルが表示されません</h3>
      <p>
        <strong>A.</strong> 管理者権限を持っているか確認してください。また、パネルの設置チャンネルが適切かどうかもご確認ください。
      </p>

      <h3>Q. エラーが発生した場合の対処法は？</h3>
      <p>
        <strong>A.</strong> エラーメッセージに記載されているエラーコード（例: C0, C1）をメモして、サポートサーバーまでご報告ください。
      </p>

      <h2>その他</h2>

      <h3>Q. 機能のリクエストはできますか？</h3>
      <p>
        <strong>A.</strong> サポートサーバーにて機能リクエストを受け付けています。ただし、すべてのリクエストにお応えできるとは限りません。
      </p>

      <h3>Q. バグ報告はどこにすればいいですか？</h3>
      <p>
        <strong>A.</strong> サポートサーバーまでご連絡ください。可能であれば、発生した状況やエラーメッセージのスクリーンショットなどを添付していただけると助かります。
      </p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
