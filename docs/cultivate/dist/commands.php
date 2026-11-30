<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>コマンド一覧 - Cultivate ドキュメント</title>
<meta name="description" content="コマンド一覧 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="コマンド一覧 - Cultivate ドキュメント">
<meta property="og:description" content="コマンド一覧 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/commands">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="コマンド一覧 - Cultivate ドキュメント">
<meta name="twitter:description" content="コマンド一覧 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">コマンド一覧 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <h1>📜 コマンド一覧</h1>
      <p>
        Cultivate で使用できる全コマンドの一覧です。
        <span class="tag tag-admin">管理者専用</span>
        <span class="tag tag-user">ユーザー用</span>
      </p>

      <h2>コマンド</h2>

      <h3>🔧 設定・管理</h3>

      <div class="command-block">
        <div class="cmd-name">/設定パネル</div>
        <div class="cmd-desc">設定用パネルを表示します。Bot の各種機能の ON/OFF を切り替えられます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ログ設定</div>
        <div class="cmd-desc">各種操作ログの送信設定パネルを開きます。全ログ送信先・グループ別送信先・個別送信先・除外チャンネル／ロール・イベントのON/OFFを設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ウェルカムメッセージ設定</div>
        <div class="cmd-desc">ウェルカムメッセージの設定パネルを開きます。送信チャンネル・日中/深夜メッセージ・カード表示を設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ブーストメッセージ設定</div>
        <div class="cmd-desc">ブーストメッセージの設定パネルを開きます。送信チャンネル・ブースト/深夜メッセージ・ブースト数増加通知・カード表示を設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/bump通知設定</div>
        <div class="cmd-desc">DISBOARD / ディス速のBUMP通知設定パネルを開きます。検知チャンネル・メッセージ・タイマー通知を設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/dmフレンド許可設定</div>
        <div class="cmd-desc">DM/フレンド許可設定のプリセットを管理します（新規作成・編集・削除）。種別（DM / フレンド / 鯖内DM / 鯖内フレンド）や許可ロール、テンプレ文を設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/dmフレンド許可パネル設定</div>
        <div class="cmd-desc">DM/フレンド許可パネル設定のプリセットを管理・設置します。Embed やボタン、テンプレ文をカスタマイズして任意のチャンネルにパネルを送信できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <!-- <div class="command-block">
        <div class="cmd-name">/イベ鯖設定パネル</div>
        <div class="cmd-desc">イベントサーバー用の設定パネルを表示します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/bot管理</div>
        <div class="cmd-desc">Bot の管理コマンド。導入サーバー一覧の表示や退出などが行えます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">Bot所有者専用</span></div>
      </div> -->

      <h3>👤 役職パネル</h3>

      <div class="command-block">
        <div class="cmd-name">/役職パネル作成 &lt;タイトル&gt; &lt;種類&gt; &lt;ロールA&gt; [&lt;説明&gt;] [&lt;ロールB&gt;]...</div>
        <div class="cmd-desc">役職パネルを新規作成します。種類は「付与専用」「取外専用」「許可」「禁止」「特殊」から選択できます。最大25個のロールを設定可能です。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/役職パネル編集 &lt;種類&gt;</div>
        <div class="cmd-desc">既存の役職パネルの設定を編集します。タイトル、説明、重複許可などを変更できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🔒 裏2shot</h3>

      <div class="command-block">
        <div class="cmd-name">/裏2shot 新規作成 &lt;プリセット名&gt;</div>
        <div class="cmd-desc">裏2shot の設定を新規作成します。複数のプリセットを作成できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/裏2shot 設定変更 &lt;プリセット名&gt;</div>
        <div class="cmd-desc">既存の裏2shot 設定を変更します。プリセット名はオートコンプリートに対応。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/裏2shot パネル設置 &lt;プリセット名&gt;</div>
        <div class="cmd-desc">裏2shot 作成パネルを現在のチャンネルに設置します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>📌 スティッキー（吊下げメッセージ）</h3>

      <div class="command-block">
        <div class="cmd-name">!?sticky &lt;オプション&gt;</div>
        <div class="cmd-desc">吊下げメッセージを設定します。各種埋め込みオプションに対応。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">!?unsticky</div>
        <div class="cmd-desc">指定チャンネルの吊下げメッセージを削除します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/unsticky</div>
        <div class="cmd-desc">実行チャンネルの吊下げメッセージを削除します。<code>!?unsticky</code> と同じ動作です。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/sticky list</div>
        <div class="cmd-desc">サーバー内に設定されている全吊下げメッセージの一覧を表示します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/sticky edit [&lt;チャンネル&gt;]</div>
        <div class="cmd-desc">指定チャンネルの吊下げメッセージ設定を編集します。チャンネル省略時はコマンド実行チャンネルが対象です。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🖼️ プロフィール</h3>

      <div class="command-block">
        <div class="cmd-name">/プロフィール保存 &lt;url&gt;</div>
        <div class="cmd-desc">メッセージリンクを指定してプロフィールを保存します。保存したプロフィールは VC 内などで再表示できます。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/プロフィール再表示</div>
        <div class="cmd-desc">VC 内のインチャに保存されているプロフィールを全員分再表示します。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h3>❤️ リアクション</h3>

      <div class="command-block">
        <div class="cmd-name">/プロフリアクション確認</div>
        <div class="cmd-desc">自分のプロフィールに付いたリアクションを調べます。結果は DM で送信されます。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h3>🧑‍⚖️ プロフ審査</h3>

      <div class="command-block">
        <div class="cmd-name">コンテキストメニュー → アプリ → プロフ審査登録</div>
        <div class="cmd-desc">メッセージを右クリック（長押し）して「プロフ審査登録」を選択すると、そのメッセージをプロフ審査に新規登録、または審査中の内容を更新できます。自動転送OFF設定のサーバーでも手動で転送できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/プロフリアクション設定 &lt;モード&gt;</div>
        <div class="cmd-desc">プロフリアクションに関する設定を行います。モード: 登録/確認/削除/計測</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/自動リアクション設定</div>
        <div class="cmd-desc">自動リアクションの設定を行います。絵文字を指定せずに実行すると設定パネルが表示され、現在の設定確認・設定解除・再付与が行えます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <!-- <h3>📝 チャンネルロール</h3>

      <div class="command-block">
        <div class="cmd-name">/チャンネル投稿時ロール設定</div>
        <div class="cmd-desc">特定チャンネルにメッセージを投稿した際に、自動でロールを付与/剥奪する設定を行います。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div> -->

      <h3>📋 カテゴリ管理</h3>

      <div class="command-block">
        <div class="cmd-name">/カテゴリ権限コピー</div>
        <div class="cmd-desc">あるカテゴリの権限設定を別のカテゴリにコピー（上書き）します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">manage_roles権限必要</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/テンプレチャンネル設定</div>
        <div class="cmd-desc">チャンネル構成をテンプレート化し、指定カテゴリに一括作成します。テンプレートはユーザー単位でサーバーをまたいで使用できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🎤 VC</h3>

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

      <div class="command-block">
        <div class="cmd-name">/呼び出しパネル</div>
        <div class="cmd-desc">呼び出しボタンのパネルを設置します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>� メッセージ削除</h3>

      <div class="command-block">
        <div class="cmd-name">/インチャ掃除設定</div>
        <div class="cmd-desc">インチャ掃除の設定プリセット一覧を表示します。新規作成・編集・削除ができます。対象VCが空になったらチャンネル内のメッセージを自動削除します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/自己メッセージ削除</div>
        <div class="cmd-desc">実行したチャンネル内の自分のメッセージを一括削除します。テキスト・スレッド・VCのインチャなどで利用できます。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h3>�🧠 MBTI</h3>

      <div class="command-block">
        <div class="cmd-name">/mbti新規開拓パネル設置</div>
        <div class="cmd-desc">MBTI 新規開拓 VC 用のパネルを設置します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/mbti診断パネル設置</div>
        <div class="cmd-desc">MBTI 診断パネルを設置します。全員/異性/同性の診断ボタン付き。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🎲 ゲーム・ユーティリティ</h3>

      <div class="command-block">
        <div class="cmd-name">/王様</div>
        <div class="cmd-desc">VC にいる対象メンバーから王様をランダム選出し、王様パネルを表示します。再表示・王様選出・家来ボタンで進行できます。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/見学パネル</div>
        <div class="cmd-desc">見学・観戦タグを切り替えるパネルを表示します。タグの付いたメンバーは王様の選出対象から除外されます。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/タイマー &lt;time&gt;</div>
        <div class="cmd-desc">時間を指定してタイマーを開始します。終了時にメンション通知されます。再起動後も動作します。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ダイス [&lt;ダイスタイプ&gt;]</div>
        <div class="cmd-desc">サイコロを振って結果を表示します。例: 1d100（省略時は 1d6）。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <!-- <h3>🎭 キャラクター</h3>

      <div class="command-block">
        <div class="cmd-name">/キャラクター設定</div>
        <div class="cmd-desc">吊り下げメッセージなどで使用するキャラクター（名前・アイコン）を作成・管理します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div> -->

      <h3>📊 その他</h3>

      <!-- <div class="command-block">
        <div class="cmd-name">/analytics &lt;type&gt;</div>
        <div class="cmd-desc">アナリティクスを表示します。現在は性別のみ対応。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/依頼</div>
        <div class="cmd-desc">依頼サーバーで個人依頼を受ける用のカテゴリを複製します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">特定サーバー限定</span></div>
      </div> -->

      <div class="command-block">
        <div class="cmd-name">/help</div>
        <div class="cmd-desc">ヘルプコマンド。全てのコマンド一覧を表示します。</div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h3>🏆 ランクシステム</h3>

      <div class="command-block">
        <div class="cmd-name">/ランク [@ユーザー]</div>
        <div class="cmd-desc">
          自分または指定ユーザーのランクを表示します。
          ⭐ メイン設定されたプリセットの情報が表示されます。
        </div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ランキング [period]</div>
        <div class="cmd-desc">
          サーバー内のXPランキングTOP10を表示します。
          プリセット選択後、種別・期間を選んで表示。
        </div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ランク設定</div>
        <div class="cmd-desc">
          ランクシステムの設定パネルを開きます。
          各設定の「📥 CSV読み込み/書き出し」からレベル・XPをCSVで入出力できます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/レベル設定 &lt;設定&gt; &lt;メンバー&gt; &lt;レベル&gt; [プリセット]</div>
        <div class="cmd-desc">
          指定メンバーのレベルを直接設定します。
          設定: チャット / インチャット / VC<br>
          プリセットは任意（省略時は⭐メイン設定）。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/経験値設定 &lt;設定&gt; &lt;メンバー&gt; &lt;経験値&gt; [プリセット]</div>
        <div class="cmd-desc">
          指定メンバーの経験値を直接設定します。
          設定: チャット / インチャット / VC<br>
          プリセットは任意（省略時は⭐メイン設定）。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>📊 VCカウンター</h3>

      <div class="command-block">
        <div class="cmd-name">/サーバーカウンター設定</div>
        <div class="cmd-desc">VC名を自動更新するカウンター設定を管理します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>📂 カテゴリ名設定</h3>

      <div class="command-block">
        <div class="cmd-name">/カテゴリ名設定</div>
        <div class="cmd-desc">カテゴリ名を自動更新する設定を管理します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>📅 予約投稿</h3>

      <div class="command-block">
        <div class="cmd-name">/予約投稿設定</div>
        <div class="cmd-desc">予約投稿設定を管理します。作成・編集・削除ができます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>⏰ 定期メッセージ</h3>

      <div class="command-block">
        <div class="cmd-name">/定期メッセージ設定</div>
        <div class="cmd-desc">定期メッセージ設定を管理します。作成・編集・削除ができます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>💌 ひみつ便</h3>

      <div class="command-block">
        <div class="cmd-name">/ひみつ便設定</div>
        <div class="cmd-desc">ひみつ便設定を管理します（作成・編集・削除・有効/無効）。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ひみつ便パネル送信</div>
        <div class="cmd-desc">設定をもとにひみつ便パネルを送信します。チャンネル・所持ロール・ユーザーを指定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>📅 でりえんカレンダー</h3>

      <div class="command-block">
        <div class="cmd-name">/でりえんカレンダー設定</div>
        <div class="cmd-desc">APIトークンの登録と、カレンダーごとの通知先・通知イベントを管理します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/でりえんカレンダー</div>
        <div class="cmd-desc">カレンダーの予定一覧を表示します（期間を指定できます）。</div>
        <div class="cmd-meta"><span class="tag tag-user">全ユーザー</span></div>
      </div>

      <h3>👤 投稿者設定</h3>

      <div class="command-block">
        <div class="cmd-name">/投稿者設定</div>
        <div class="cmd-desc">Webhook投稿用の投稿者プリセット（表示名・アイコン）を管理します。吊り下げや予約投稿で選択できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🦵 自動KICK</h3>

      <div class="command-block">
        <div class="cmd-name">/自動キック設定</div>
        <div class="cmd-desc">自動KICKの設定パネルを開きます。有効 / 無効、経過日数、導入日時、必須ロール、免除ロール、DM通知、実行ログチャンネルを設定できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/メインサーバー退出時キック設定</div>
        <div class="cmd-desc">サーバー連携しているメインサーバーから退出したメンバーを、このサーバー（サブサーバー）からKICKする設定を管理します。サーバー連携機能が必要です。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🔱 裏募集</h3>

      <div class="command-block">
        <div class="cmd-name">/裏募集設定</div>
        <div class="cmd-desc">裏募集設定のプリセットを管理します。募集文・対象ロール・通知先・通知メンションをプリセットとして作成・編集・削除できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/裏募集パネル設定</div>
        <div class="cmd-desc">裏募集パネル設定のプリセットを管理します。パネル本文・通知方式・使用する募集設定を決めてチャンネルへ設置できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>🎭 ロール同期</h3>

      <div class="command-block">
        <div class="cmd-name">/ロール同期グループ</div>
        <div class="cmd-desc">サーバー間ロール同期のグループを管理します（連携元用）。グループの作成・対象ロール設定・トークン再発行を行います。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ロール同期設定</div>
        <div class="cmd-desc">他サーバーのロール同期グループとの紐づけを管理します（連携先用）。トークンでリンクを作成し、ロールを対応付けます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ロール同期実行</div>
        <div class="cmd-desc">ロール同期を手動で実行します。メンバーを指定しない場合は全対象メンバーを同期します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>📋 共通管理コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/設定パネル</div>
        <div class="cmd-desc">設定用パネルを表示します。Bot の各種機能の ON/OFF を切り替えられます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>コンテキストメニュー</h2>
      <p>メッセージを右クリック（長押し）→「アプリ」から使用できるコマンドです。</p>

      <div class="command-block">
        <div class="cmd-name">管理者オプション</div>
        <div class="cmd-desc">役職パネル設定やプロフィール関連のオプションを選択できます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">役職パネル選択</div>
        <div class="cmd-desc">Bot のメッセージに対して役職パネルを選択します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
