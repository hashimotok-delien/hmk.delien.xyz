<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>必須ロール確認 - Cultivate ドキュメント</title>
<meta name="description" content="必須ロール確認 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="必須ロール確認 - Cultivate ドキュメント">
<meta property="og:description" content="必須ロール確認 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\role-check">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="必須ロール確認 - Cultivate ドキュメント">
<meta name="twitter:description" content="必須ロール確認 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">必須ロール確認 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🛂</div>
        <h1>必須ロール確認</h1>
        <p>指定したロールを保持しているかどうかを確認できるパネル</p>
      </div>

      <h2>概要</h2>
      <p>
        必須ロール確認機能は、サーバー参加者に対して特定のロールを保持しているかを
        確認するためのパネルを設置できる機能です。「本男」「本女」などのロールを
        1つ以上保持しているかどうかをグループ単位でチェックし、不足している場合は
        その旨を通知します。
      </p>

      <div class="alert alert-info">
        <p><strong>💡 ユースケース:</strong> 性別ロール・年齢ロール・居住地域ロールなど、
        サーバー参加時に最低限必要なロールの確認に利用できます。</p>
      </div>

      <h2>機能詳細</h2>

      <h3>ロールグループ</h3>
      <p>
        複数のロールを「グループ」としてまとめて管理します。グループ内のロールを
        <strong>いずれか1つ</strong> 保持していれば、そのグループは満たされたと判定されます。
        判定は <strong>全グループ</strong> に対して行われ、すべてのグループを満たした場合に
        「合格」となります。
      </p>
      <ul>
        <li>グループごとに任意の数のロールを設定可能</li>
        <li>グループごとに名前を設定可能（例: 性別ロール、年齢確認ロール）</li>
        <li>グループごとに案内メッセージリンクを設定可能</li>
      </ul>

      <h3>合格時ロール操作</h3>
      <p>
        すべての必須ロールグループを満たしていた場合に、自動でロールの
        <strong>付与・剥奪</strong> を行うことができます。
        設定ごとに任意のロールを指定可能です。
      </p>
      <ul>
        <li>付与ロール: 合格時に自動で付与（未所持の場合のみ）</li>
        <li>剥奪ロール: 合格時に自動で剥奪（所持している場合のみ）</li>
      </ul>

      <h3>確認パネル</h3>
      <p>
        設定した内容をもとに、任意のテキストチャンネルに確認パネルを送信できます。
        パネルには確認ボタンが配置され、ユーザーがボタンを押すとロール保持状況が
        判定されます。
      </p>
      <ul>
        <li>Embed のタイトル・説明文・色を自由にカスタマイズ可能</li>
        <li>ボタンのラベル・色も自由に変更可能</li>
        <li>パネル送信後も内容を更新可能（🔄 パネル更新）</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "必須ロール確認設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定パネル",
      "channel": "必須ロール確認設定",
      "embed": {
        "title": "⚙️ サポートサーバー確認",
        "fields": [
          {"name": "📛 設定名", "value": "<code>サポートサーバー確認</code>"},
          {"name": "🖼️ Embedタイトル", "value": "<code>必須ロール確認</code>"},
          {"name": "📝 Embed説明", "value": "<code>参加に必要なロールを持っているか確認できます</code>"},
          {"name": "🎨 Embed色", "value": "`#00BFFF`"},
          {"name": "🔘 ボタンラベル", "value": "<code>✅ ロールを確認</code>"},
          {"name": "🎨 ボタン色", "value": "緑"},
          {"name": "👥 ロールグループ", "value": "<strong>本男</strong>: 2個のロール"}
        ]
      },
      "buttons": [
        {"label": "📛 設定名変更"},
        {"label": "🖼️ Embed設定"},
        {"label": "🔘 ボタン設定"},
        {"label": "👥 ロールグループ"},
        {"label": "📨 パネル送信"},
        {"label": "🔄 パネル更新"},
        {"label": "🎁 合格時ロール操作"},
        {"label": "💾 保存", "style": "green"}
      ],
      "caption": "▲ <code>/必須ロール確認設定</code> で開く設定パネル。各ボタンからModalで内容を編集します。"
    }
  ]
}
        </script>
      </div>

      <h2>設定手順</h2>

      <ol class="steps">
        <li>
          <strong>設定パネルを開く</strong>
          <code>/必須ロール確認設定</code> を実行（管理者専用）
        </li>
        <li>
          <strong>新規作成</strong>
          「➕ 新規作成」ボタンで設定を作成
        </li>
        <li>
          <strong>設定名を変更</strong>
          「📛 設定名変更」で管理しやすい名前を設定
        </li>
        <li>
          <strong>Embed を設定</strong>
          「🖼️ Embed設定」でパネルのタイトル・説明文・色を設定
        </li>
        <li>
          <strong>ボタンを設定</strong>
          「🔘 ボタン設定」で確認ボタンのラベル・色を設定
        </li>
        <li>
          <strong>ロールグループを追加</strong>
          「👥 ロールグループ」→「➕ グループ追加」で必須ロールグループを作成<br>
          <span class="tag tag-info">グループ名</span>
          <span class="tag tag-info">必須ロール（複数選択可）</span>
          <span class="tag tag-info">案内メッセージリンク（任意）</span>
        </li>
        <li>
          <strong>合格時ロール操作を設定（任意）</strong>
          「🎁 合格時ロール操作」で合格時に付与・剥奪するロールを設定
        </li>
        <li>
          <strong>パネルを送信</strong>
          「📨 パネル送信」で確認パネルを任意のチャンネルに設置
        </li>
        <li>
          <strong>保存</strong>
          忘れずに「💾 保存」をクリック
        </li>
      </ol>

      <h2>ユーザーの操作フロー</h2>

      <ol class="steps">
        <li>
          <strong>パネルのボタンをクリック</strong>
          設置された確認パネルの「✅ ロールを確認」ボタンを押す
        </li>
        <li>
          <strong>結果を確認</strong>
          <ul>
            <li><strong>合格:</strong> 「すべての必須ロールグループを満たしています！」と表示され、
            設定されていれば自動でロールの付与・剥奪が行われます。</li>
            <li><strong>不足あり:</strong> 不足しているロールグループと、各グループの
            <strong>必須ロール一覧</strong> が表示されます。案内メッセージリンクが設定されている場合は
            「案内メッセージへ」のリンクが表示されます。</li>
          </ul>
        </li>
      </ol>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/必須ロール確認設定</div>
        <div class="cmd-desc">必須ロール確認パネルの設定を管理します</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>設定項目一覧</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>設定名</td>
            <td>管理用の設定名（ユーザーには非表示）</td>
          </tr>
          <tr>
            <td>Embed タイトル</td>
            <td>パネルのタイトル</td>
          </tr>
          <tr>
            <td>Embed 説明</td>
            <td>パネルの説明文（サーバー管理者が自由に記述）</td>
          </tr>
          <tr>
            <td>Embed 色</td>
            <td>パネルのアクセントカラー（#RRGGBB 形式）</td>
          </tr>
          <tr>
            <td>ボタンラベル</td>
            <td>確認ボタンに表示するテキスト</td>
          </tr>
          <tr>
            <td>ボタン色</td>
            <td>確認ボタンの色（緑・赤・青・グレー）</td>
          </tr>
          <tr>
            <td>ロールグループ</td>
            <td>必須ロールのグループ（グループ名・ロール・案内リンク）</td>
          </tr>
          <tr>
            <td>合格時付与ロール</td>
            <td>合格時に自動付与するロール（複数可）</td>
          </tr>
          <tr>
            <td>合格時剥奪ロール</td>
            <td>合格時に自動剥奪するロール（複数可）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>判定ロジック</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>条件</th>
            <th>判定</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>すべてのグループを満たす</td>
            <td><span style="color:#2ECC71;">✅ 合格</span></td>
            <td>付与ロールの追加 / 剥奪ロールの削除</td>
          </tr>
          <tr>
            <td>いずれかのグループを未満たす</td>
            <td><span style="color:#E74C3C;">❌ 不足</span></td>
            <td>不足グループ・必須ロールを表示</td>
          </tr>
        </tbody>
      </table></div>
      <ul>
        <li>グループ内: <strong>OR</strong>（いずれか1つのロールでOK）</li>
        <li>グループ間: <strong>AND</strong>（すべてのグループを満たす必要あり）</li>
      </ul>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> Bot の再起動後も設定は保持されますが、パネル更新が必要な場合は
        「🔄 パネル更新」を実行してください。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
