<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>サーバー連携 - Cultivate ドキュメント</title>
<meta name="description" content="サーバー連携 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="サーバー連携 - Cultivate ドキュメント">
<meta property="og:description" content="サーバー連携 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\server-cooperation">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="サーバー連携 - Cultivate ドキュメント">
<meta name="twitter:description" content="サーバー連携 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">サーバー連携 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🔗</div>
        <h1>サーバー連携</h1>
        <p>複数サーバー間の連携を成立させ、横断機能の土台を作る</p>
      </div>

      <h2>概要</h2>
      <p>
        サーバー連携機能は、複数のサーバー間で「連携が成立している」状態を作る
        ための基盤機能です。<code>/サーバー連携設定</code> でプリセットを作成し、
        互いのサーバーIDを登録して<strong>両方のサーバーで有効</strong>にすると
        連携が成立します。
      </p>
      <p>
        ロール同期・自動KICK・メンバーログ・プロフィール v2 の VCインチャなど、
        サーバーをまたぐ機能は、この連携が成立していることを前提に動作します。
      </p>

      <div class="alert alert-warning">
        <p><strong>⚠️ 連携は「相互」で成立します:</strong>
        片方のサーバーだけで設定しても連携は成立しません。
        連携したい両方のサーバーで、それぞれ相手のサーバーIDを登録し、
        プリセットを有効にする必要があります。</p>
      </div>

      <h2>連携が成立する条件</h2>
      <ol class="steps">
        <li>
          <strong>自サーバー側</strong>
          有効なプリセットに相手サーバーIDが含まれている
        </li>
        <li>
          <strong>相手サーバー側</strong>
          有効なプリセットに自サーバーIDが含まれている
        </li>
        <li>
          <strong>両方が揃って成立</strong>
          どちらかが無効・未登録・削除されると、その時点で連携は成立しなくなります
        </li>
      </ol>

      <h2>サーバー連携でできること</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>機能</th>
            <th>サーバー連携の使われ方</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>🎭 ロール同期</td>
            <td>連携先サーバーで「連携元サーバー」として指定できるのは、
                相互に連携が成立しているサーバーだけです</td>
          </tr>
          <tr>
            <td>🦵 自動KICK</td>
            <td>連携している「メインサーバー」から退出したメンバーを検知して、
                連携先サーバーで KICK します</td>
          </tr>
          <tr>
            <td>🗂 メンバーログ</td>
            <td>記録元サーバーと連携先サーバーの間で記録を共有し、
                条件を満たしたメンバーへ自動でロールを付与します</td>
          </tr>
          <tr>
            <td>🖼️ プロフィール v2</td>
            <td>VCインチャプロフィールで、連携先サーバーのプロフィールを
                表示できます（連携先の「メイン」かつ有効な設定が対象）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "サーバー連携設定画面のプレビュー",
  "screens": [
    {
      "channel": "サーバー連携設定",
      "avatar": "🔗",
      "embed": {
        "title": "🔗 サーバー連携設定",
        "fields": [
          {"name": "#1 メイン鯖連携", "value": "<strong>状態</strong>: 🟢 有効<br><strong>連携先</strong>:<br>・メインサーバー (`123456789012345678`)"}
        ],
        "footer": "サーバー: 987654321098765432 | 1/1"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"},
        {"label": "🔘 有効/無効"},
        {"label": "◀ 前へ"},
        {"label": "次へ ▶"}
      ],
      "caption": "▲ <code>/サーバー連携設定</code> で開く管理パネル。プリセットは1件ずつページ表示されます。<br>新規作成・編集はモーダルで、<strong>プリセット名</strong>と<strong>連携先サーバーID（カンマ区切り）</strong>を入力します。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>
      <ol class="steps">
        <li>
          <strong>連携先サーバーのIDを控える</strong>
          Discord の「設定 → 詳細設定 → 開発者モード」を有効にし、
          相手サーバーを右クリックして「サーバーIDをコピー」します
        </li>
        <li>
          <strong>コマンドを実行</strong>
          <code>/サーバー連携設定</code> を管理者権限で実行します
          （結果は実行者のみに表示されます）
        </li>
        <li>
          <strong>プリセットを作成</strong>
          「➕ 新規作成」から<strong>プリセット名</strong>と
          <strong>連携先サーバーID</strong> を入力します
          （複数指定する場合は半角カンマ区切り）
        </li>
        <li>
          <strong>有効化する</strong>
          「🔘 有効/無効」でプリセットを <strong>🟢 有効</strong> にします
          （新規作成時は有効で作成されます）
        </li>
        <li>
          <strong>相手サーバーでも同じ設定を行う</strong>
          相手側でも <code>/サーバー連携設定</code> を実行し、
          こちら側のサーバーIDを登録して有効化します
        </li>
        <li>
          <strong>連携を確認</strong>
          双方のパネルに相手サーバーが「連携先」として表示されていれば成立です
        </li>
      </ol>

      <h2>パネルのボタン</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>➕ 新規作成</td>
            <td>プリセット名と連携先サーバーIDを入力して作成します</td>
          </tr>
          <tr>
            <td>✏️ 編集</td>
            <td>表示中のプリセットの名前と連携先サーバーIDを変更します</td>
          </tr>
          <tr>
            <td>🔘 有効/無効</td>
            <td>表示中のプリセットの有効・無効を切り替えます</td>
          </tr>
          <tr>
            <td>🗑️ 削除</td>
            <td>確認のうえ、表示中のプリセットを削除します</td>
          </tr>
          <tr>
            <td>◀ 前へ / 次へ ▶</td>
            <td>プリセットのページを移動します</td>
          </tr>
        </tbody>
      </table></div>

      <h2>注意事項</h2>
      <ul>
        <li>連携は<strong>相互設定</strong>が必須です。片側だけでは機能しません</li>
        <li>パネルを操作できるのはコマンドを実行した本人のみです</li>
        <li>パネルは一定時間（約5分）操作がないとボタンが無効になります。
            その場合はコマンドを再実行してください</li>
        <li>有効/無効の切り替え・削除はすぐに反映され、
            そのサーバーを前提とする機能も動作しなくなります</li>
        <li>サーバー名やプロフィールを参照する機能を使う場合、
            Bot が相手サーバーにも参加している必要があります</li>
        <li>プリセットは複数作成できます。用途ごとに分けて管理できます</li>
      </ul>

      <h2>関連機能</h2>
      <div class="card-grid">
        <div class="card">
          <h3>🎭 ロール同期</h3>
          <p>連携元のロールを連携先へ自動付与します。</p>
          <a href="role-sync">詳細を見る →</a>
        </div>
        <div class="card">
          <h3>🦵 自動KICK</h3>
          <p>メインサーバー退出時に連携先で KICK します。</p>
          <a href="auto-kick">詳細を見る →</a>
        </div>
        <div class="card">
          <h3>🖼️ プロフィール v2</h3>
          <p>VCインチャで連携先のプロフィールを表示します。</p>
          <a href="profile-v2">詳細を見る →</a>
        </div>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
