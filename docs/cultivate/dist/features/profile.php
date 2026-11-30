<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>プロフィール - Cultivate ドキュメント</title>
<meta name="description" content="プロフィール - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="プロフィール - Cultivate ドキュメント">
<meta property="og:description" content="プロフィール - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\profile">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="プロフィール - Cultivate ドキュメント">
<meta name="twitter:description" content="プロフィール - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">プロフィール - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🖼️</div>
        <h1>プロフィール機能</h1>
        <p>メッセージリンクからプロフィールを保存・表示</p>
      </div>

      <h2>概要</h2>
      <p>
        プロフィール機能は、自分のプロフィールメッセージを保存し、VC 内のインチャなどで再表示できる機能です。
        これにより、VC に入るたびにプロフィールを送信する手間を省けます。
      </p>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "プロフィール設定パネルのプレビュー",
  "screens": [
    {
      "tab": "設定パネル",
      "channel": "設定パネル",
      "avatar": "🖼️",
      "embed": {
        "title": "プロフィール関連 設定パネル（PREVIEW）",
        "desc": "📺 プロフ自動保存: 🟢ON<br>　 チャンネル: #profile<br><br>**ロール紐づけ:**<br>- #profile: @Member<br><br>🔊 VCプロフィール: 🟢ON",
        "color": "green",
        "fields": [
          {"name": "⚙️ 機能の状態", "value": "📺 プロフ自動保存: 🟢ON<br>🔊 VCプロフィール: 🟢ON"},
          {"name": "📝 VCﾌﾟﾛﾌ - メッセージ内容", "value": "`未設定`"}
        ]
      },
      "select": "設定項目を選択...",
      "buttons": [
        {"label": "保存", "style": "green", "disabled": true},
        {"label": "キャンセル"}
      ],
      "caption": "▲ <code>/設定パネル</code> → <strong>プロフィールv1設定</strong> で開く設定パネル。選択メニューから「プロフィールチャンネル登録」「プロフィールロール紐づけ」「VCプロフィール設定」を選びます。"
    }
  ]
}
        </script>
      </div>

      <h2>プロフィールチャンネル（自動記録）</h2>
      <p>
        管理者が<strong>設定パネル</strong>（<code>/設定パネル</code> → プロフィールv1設定）から
        プロフィールチャンネルを登録すると、そのチャンネルに投稿されたメッセージが
        自動的にプロフィールとして記録されます。
      </p>

      <h3>設定項目</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>プロフィールチャンネル登録</td>
            <td>メッセージをプロフィールとして自動記録するチャンネルを設定します（複数可）</td>
          </tr>
          <tr>
            <td>プロフィールロール紐づけ</td>
            <td>チャンネルごとにプロフィールを記録できるロールを制限できます</td>
          </tr>
          <tr>
            <td>VCプロフィール設定</td>
            <td>VC 入室時に自動表示するプロフィールメッセージの内容や表示方法をカスタマイズします</td>
          </tr>
        </tbody>
      </table></div>

      <div class="alert alert-info">
        <p><strong>💡 使い方:</strong> プロフィールチャンネルを設定するだけで、メンバーが投稿したメッセージが自動的にプロフィールとして記録され、VC 入室時に表示されるようになります。
        手動で保存したい場合は <code>/プロフィール保存</code> コマンドも使用できます。</p>
      </div>

      <h2>コマンド</h2>

      <h3>プロフィール保存</h3>
      <pre><code>/プロフィール保存 &lt;url&gt;</code></pre>
      <p>
        保存したいプロフィールメッセージのリンクを指定して実行します。
        保存したプロフィールは VC 入室時に自動表示されます。
      </p>
      <p>
        リンク先のチャンネルが
        <a href="profile-v2">プロフィール v2</a> の対象チャンネルに
        含まれる場合は、v2 のプロフィールとして保存されます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>引数</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>url</td>
            <td>保存するプロフィールメッセージのリンク（同サーバーのメッセージのみ）</td>
          </tr>
        </tbody>
      </table></div>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> 保存できるメッセージリンクは <strong>同じサーバー</strong> のもののみです。他サーバーのメッセージリンクは使用できません。</p>
      </div>

      <h3>プロフィール再表示</h3>
      <pre><code>/プロフィール再表示</code></pre>
      <p>
        VC 内のインチャに保存されているプロフィールを全員分再表示します。
        プロフィールが表示されなくなった場合などに使用します。
        <a href="profile-v2">プロフィール v2</a> の VCインチャ設定が
        あるサーバーでは、v2 のプロフカードを再表示します。
      </p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
