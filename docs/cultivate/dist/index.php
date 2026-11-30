<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>Cultivate ドキュメント</title>
<meta name="description" content="Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="Cultivate ドキュメント">
<meta property="og:description" content="Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/index">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Cultivate ドキュメント">
<meta name="twitter:description" content="Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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


  <!-- Main Content -->
  <main class="main-content">
    <div class="topbar">
  <div class="page-title">Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <!-- Hero -->
      <div class="feature-hero">
        <div class="feature-icon">🌱</div>
        <h1>Cultivate ドキュメント</h1>
        <p>これ1つで"運営が回る"界隈サーバーを構築</p>
        <a href="getting-started" class="btn" style="margin-top: 20px;">導入する</a>
      </div>

      <!-- About -->
      <h2>Cultivate とは</h2>
      <p>
        Cultivate は、Discord サーバーの運営を自動化・効率化するために開発された多機能 Bot です。
        役職パネル、吊下げメッセージ、VC 管理、プロフィール保存、自動リアクションなど、
        界隈サーバー運営に必要な機能を1つにまとめて提供します。
      </p>
      <p>
        バージョン <strong>1.9.8</strong>
        <span style="display: inline-block; margin-left: 16px;">
          <a href="updates" style="font-size: 0.9rem;">📋 更新履歴を見る</a>
        </span>
      </p>

      <!-- Features Grid -->
      <h2>機能一覧</h2>
      <div class="card-grid">

        <!-- <div class="card">
          <h3>👤 役職パネル</h3>
          <p>ユーザー自身がロールを選択・取得できるパネルを設置。複数選択や単一選択、付与専用・剥奪専用など細かな設定が可能です。</p>
          <a href="features/role-panel">詳しく見る →</a>
        </div> -->

        <div class="card">
          <h3>📌 吊下げメッセージ</h3>
          <p>指定チャンネルに常時表示されるメッセージを設定。埋め込みやWebhookにも対応し、情報掲示に最適です。</p>
          <a href="features/sticky">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🔒 裏2shot</h3>
          <p>性別ロールに基づいたプライベート VC を作成。ノック機能で安全なコミュニケーションを実現します。</p>
          <a href="features/back-2shot">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>⚙️ 設定パネル</h3>
          <p>Bot の各種設定を一元的に管理できるパネル。寝落ち送りやスポイラー判定などの ON/OFF を切り替えられます。</p>
          <a href="features/settings">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>💤 寝落ち送り</h3>
          <p>VC で寝落ちしたメンバーを専用の VC に移動させます。切断ロールの設定も可能。</p>
          <a href="features/sleep">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🎤 VC制御</h3>
          <p>Bot の VC 入退室時に自動で人数制限を調整。快適な VC 環境を維持します。</p>
          <a href="features/vc-control">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🖼️ プロフィール</h3>
          <p>メッセージリンクからプロフィールを保存・再表示。VC 内での交流をスムーズにします。</p>
          <a href="features/profile">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>❤️ プロフリアクション</h3>
          <p>プロフィールに付いたリアクションを確認できる機能。誰がリアクションしたかをチェックできます。</p>
          <a href="features/reaction">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>📝 自動ロール付与</h3>
          <p>特定チャンネルへの投稿時に自動でロールを付与・剥奪。運営の手間を削減します。</p>
          <a href="features/ch-role">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🤝 DM/フレンド許可取り</h3>
          <p>DM・フレンド申請をパネルボタンで受け付け、許可状況を一覧管理します。鯖内DM・鯖内フレンドにも対応。</p>
          <a href="features/dm-friend-certification">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>😊 自動リアクション</h3>
          <p>メッセージ投稿時に自動でリアクションを追加。コミュニケーションを活性化します。</p>
          <a href="features/auto-reaction">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🔞 スポイラー判定</h3>
          <p>指定チャンネルでのスポイラーなし画像投稿を禁止し、自動で削除します。</p>
          <a href="features/spoiler-check">詳しく見る →</a>
        </div>

        <!-- <div class="card">
          <h3>📊 アナリティクス</h3>
          <p>サーバーの性別比率などをグラフ表示。データに基づいた運営をサポートします。</p>
          <a href="features/analytics">詳しく見る →</a>
        </div> -->

        <div class="card">
          <h3>🧠 MBTI機能</h3>
          <p>MBTI診断パネルや新規開拓VCパネルを設置。コミュニティの交流を促進します。</p>
          <a href="features/mbti">詳しく見る →</a>
        </div>

        <!-- <div class="card">
          <h3>🎭 キャラクター設定</h3>
          <p>吊り下げメッセージなどで使用するキャラクター（名前・アイコン）を作成・管理できます。</p>
          <a href="features/character">詳しく見る →</a>
        </div> -->

        <div class="card">
          <h3>📋 カテゴリ権限同期</h3>
          <p>カテゴリの権限設定を別のカテゴリにコピー。サーバー構成を一貫して管理できます。</p>
          <a href="features/category-sync">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🎭 ロール同期</h3>
          <p>連携元サーバーのロールを、連携先サーバーの対応ロールへ自動付与。サーバー連携と組み合わせてロール構成を引き継げます。</p>
          <a href="features/role-sync">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🗂️ ログ</h3>
          <p>VC・モデレーション・メッセージ・ロール・チャンネル・絵文字・スタンプなど全30種の操作ログをWebhookで送信。グループ別・個別の送信先や除外設定に対応しています。</p>
          <a href="features/log">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🔱 裏募集</h3>
          <p>募集パネルから募集の投稿・編集・削除と立候補・辞退が可能。立候補は DM / スレッド / DM→スレッド で通知し、記名・匿名や複数宛先にも対応します。</p>
          <a href="features/recruitment">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🏆 ランクシステム</h3>
          <p>チャット・VCの活動を計測してレベルアップ。ミュート勢も安心の設計で、数式自由設定が可能です。メイン設定・ログ出力機能を搭載。</p>
          <a href="features/rank">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>📊 VCカウンター</h3>
          <p>メンバー数やロール数などをVC名で自動表示。多彩なプレースホルダーと四則演算に対応し、10分間隔で自動更新。</p>
          <a href="features/vc-counter">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>📅 予約投稿</h3>
          <p>メッセージリンクを登録し、指定日時に自動投稿。Webhook対応で名前・アイコンのカスタマイズも可能。</p>
          <a href="features/schedule-message">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>👤 投稿者設定</h3>
          <p>Webhook投稿時の表示名・アイコンをプリセットとして一元管理。吊り下げや予約投稿で一括反映できます。</p>
          <a href="features/author-settings">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>👑 王様ゲーム</h3>
          <p>VC にいるメンバーから王様をランダム選出。見学・観戦タグで参加管理し、家来番号も自動で振れます。</p>
          <a href="features/king-game">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>👀 見学パネル</h3>
          <p>表示名の先頭に「見学」「観戦」タグを付けて、王様ゲームの参加 / 不参加をボタンで切り替えられます。</p>
          <a href="features/spectate-panel">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>⏰ タイマー</h3>
          <p>秒数や 1h1m1s 形式で時間を指定して計測。終了時にメンション通知し、再起動後も動作し続けます。</p>
          <a href="features/timer">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🎲 ダイス</h3>
          <p>1d100 などの形式でサイコロを振れます。1〜6 はダイス絵文字で表示。</p>
          <a href="features/dice">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🧹 インチャ掃除</h3>
          <p>VC / ステージチャンネルが空になったら、チャンネル内のメッセージを自動削除。複数チャンネル設定・遅延削除に対応。</p>
          <a href="features/inchat-clean">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🗑️ 自己メッセージ削除</h3>
          <p>実行したチャンネル内の自分のメッセージを一括削除。誰でも実行でき、テキスト・スレッド・VCのインチャで利用可能。</p>
          <a href="features/self-message-delete">詳しく見る →</a>
        </div>

        <div class="card">
          <h3>🖥️ サーバースペック</h3>
          <p>Cultivate サーバー運営に使用している PC・回線環境の構成をまとめたページです。</p>
          <a href="server-spec">詳しく見る →</a>
        </div>

      </div>

      <!-- Support -->
      <h2>サポート</h2>
      <p>
        ご質問や不具合の報告は、サポートサーバーまでお気軽にお越しください。
      </p>
      <a href="https://discord.gg/AmMkFhhD2D" class="btn btn-outline" target="_blank">💬 サポートサーバーに参加</a>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
