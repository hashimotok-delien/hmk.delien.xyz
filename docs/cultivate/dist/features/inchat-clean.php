<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>インチャ掃除 - Cultivate ドキュメント</title>
<meta name="description" content="インチャ掃除 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="インチャ掃除 - Cultivate ドキュメント">
<meta property="og:description" content="インチャ掃除 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\inchat-clean">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="インチャ掃除 - Cultivate ドキュメント">
<meta name="twitter:description" content="インチャ掃除 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">インチャ掃除 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🧹</div>
        <h1>インチャ掃除</h1>
        <p>VC が空になったらチャンネル内のメッセージを自動削除</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 インチャ掃除とは？</strong>
        VC / ステージチャンネルから<strong>全員が退出した</strong>タイミングで、
        そのチャンネル内のメッセージを自動的に削除する機能です。
        インチャ（VC 内チャット）に溜まったプロフィールや雑談を、
        誰もいなくなったタイミングで自動的にキレイにできます。</p>
      </div>

      <h2>概要</h2>
      <p>
        <code>/インチャ掃除設定</code> で作成した設定プリセットに従って、
        対象チャンネルの人数が 0 になったらチャンネル内のメッセージを
        一括削除します。設定は複数作成でき、チャンネルごとに
        異なる条件を割り当てられます。
      </p>
      <ul>
        <li>対象チャンネルは複数選択可能（VC / ステージ）</li>
        <li>削除前に遅延時間を設定可能（デフォルト 0 秒）</li>
        <li>「空」の判定に Bot を含めるか切り替え可能</li>
        <li>設定は DB に保存され、Bot の再起動後も保持</li>
        <li>起動時にすでに空のチャンネルも自動で掃除</li>
      </ul>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/インチャ掃除設定</div>
        <div class="cmd-desc">
          インチャ掃除の設定プリセット一覧を表示します。
          新規作成・編集・削除ができます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "インチャ掃除設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定一覧",
      "channel": "インチャ掃除設定",
      "avatar": "🧹",
      "embed": {
        "title": "🧹 メインVC掃除",
        "desc": "🟢 設定 (ID: 1)",
        "fields": [
          {"name": "📌 対象チャンネル", "value": "🔊 雑談VC"},
          {"name": "🤖 Botを含む", "value": "❌ OFF"},
          {"name": "⏱️ 削除遅延", "value": "0秒"}
        ],
        "footer": "サーバーID: 123456789 | 1/1"
      },
      "buttons": [
        {"label": "✏️ 編集", "style": "primary"},
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/インチャ掃除設定</code> で開く設定一覧。"
    },
    {
      "tab": "編集パネル",
      "channel": "設定の編集",
      "avatar": "🧹",
      "embed": {
        "title": "🧹 メインVC掃除",
        "desc": "🔴 **無効**",
        "fields": [
          {"name": "📌 対象チャンネル", "value": "🔊 雑談VC"},
          {"name": "🤖 Botを含む", "value": "✅ ON"},
          {"name": "⏱️ 削除遅延", "value": "30秒"}
        ]
      },
      "buttons": [
        {"label": "⚙️ 基本設定", "style": "primary"},
        {"label": "🟢 有効化", "style": "green"},
        {"label": "◀️ 戻る"}
      ],
      "caption": "▲ 「✏️ 編集」で開く編集パネル。基本設定モーダルで項目をまとめて変更できます。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>

      <h3>設定一覧を開く</h3>
      <p>
        <code>/インチャ掃除設定</code> を実行すると、現在登録されている
        設定プリセットの一覧が表示されます。<br>
        <em>このコマンドは管理者権限を持つメンバーのみ実行可能です。</em>
      </p>

      <h3>新規作成</h3>
      <ol class="steps">
        <li>
          <strong>「➕ 新規作成」を押す</strong>
          新しい設定プリセットが作成され、編集パネルが表示されます
        </li>
        <li>
          <strong>「⚙️ 基本設定」を押す</strong>
          基本設定モーダルが開くので、各項目を入力します
        </li>
        <li>
          <strong>「🟢 有効化」を押す</strong>
          設定を有効にすると自動削除が動作します
        </li>
      </ol>

      <h2>基本設定の項目</h2>
      <p>
        基本設定は <strong>1 つのモーダル</strong>でまとめて
        設定できます（Component v2 対応）。
      </p>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>設定項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>📝 設定名</td>
            <td>プリセットの名前（管理用・必須）</td>
          </tr>
          <tr>
            <td>📌 対象チャンネル</td>
            <td>
              掃除するチャンネルを選択（<strong>VC / ステージ</strong>・
              複数選択可・未選択可）
            </td>
          </tr>
          <tr>
            <td>🤖 空条件の人数にBotを含む</td>
            <td>
              チェックボックス。OFF（デフォルト）の場合は
              Bot だけが残っていても「空」と判定。
              ON の場合は Bot がいる間は掃除しない
            </td>
          </tr>
          <tr>
            <td>⏱️ 削除遅延秒数</td>
            <td>
              人数が 0 になってから削除するまでの待機秒数
              （デフォルト 0 秒・0 以上の整数）
            </td>
          </tr>
        </tbody>
      </table>
      </div>

      <h2>編集パネルの操作</h2>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>⚙️ 基本設定</td>
            <td>基本設定モーダルを開いて項目を編集します</td>
          </tr>
          <tr>
            <td>🔴 無効化 / 🟢 有効化</td>
            <td>設定の有効・無効を切り替えます</td>
          </tr>
          <tr>
            <td>◀️ 戻る</td>
            <td>設定一覧に戻ります</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h2>自動削除の動作</h2>
      <ol class="steps">
        <li>
          <strong>退出を検知</strong>
          対象チャンネルから誰かが退出（または別チャンネルへ移動）すると、
          空かどうかをチェックします
        </li>
        <li>
          <strong>空の判定</strong>
          対象チャンネルの人数が 0（または Bot を除いて 0）なら
          掃除を開始します
        </li>
        <li>
          <strong>遅延待機</strong>
          削除遅延秒数が設定されている場合はその間待機し、
          再度空かどうかを確認してから削除します
          （間に人が入った場合はキャンセル）
        </li>
        <li>
          <strong>メッセージ削除</strong>
          チャンネル内の全メッセージを一括削除します
        </li>
      </ol>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> 削除したメッセージは元に戻せません。
        重要な内容が残っている可能性があるチャンネルを対象にする場合は、
        削除遅延秒数を設定して誤削除を防ぐことを推奨します。</p>
      </div>

      <h2>関連機能</h2>
      <p>
        チャンネル内の<strong>自分のメッセージだけ</strong>を削除したい場合は、
        <a href="self-message-delete">自己メッセージ削除</a> をご利用ください。
        こちらは誰でも実行できます。
      </p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
