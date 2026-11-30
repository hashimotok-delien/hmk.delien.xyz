<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>テンプレチャンネル設定 - Cultivate ドキュメント</title>
<meta name="description" content="テンプレチャンネル設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="テンプレチャンネル設定 - Cultivate ドキュメント">
<meta property="og:description" content="テンプレチャンネル設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\template-channel">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="テンプレチャンネル設定 - Cultivate ドキュメント">
<meta name="twitter:description" content="テンプレチャンネル設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">テンプレチャンネル設定 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📂</div>
        <h1>テンプレチャンネル設定</h1>
        <p>チャンネル構成をテンプレート化して一括作成</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 テンプレチャンネル設定とは？</strong>
        チャンネル名・タイプ・オプションをまとめた「テンプレート」を
        ユーザー単位で登録し、任意のカテゴリに一括でチャンネルを作成できる機能です。
        登録したテンプレートは<strong>サーバーをまたいで使用可能</strong>です。</p>
      </div>

      <h2>概要</h2>
      <p>
        テンプレチャンネル設定は、よく使うチャンネル構成を
        「テンプレチャンネルグループ」として保存し、
        新しいサーバーやカテゴリにチャンネルを一括作成するための機能です。
        テンプレートは<strong>ユーザー単位</strong>で管理されるため、
        あるサーバーで登録したテンプレートを別のサーバーでもそのまま利用できます。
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
            <td>テンプレート管理</td>
            <td>ユーザーごとに最大3グループまで作成可能</td>
          </tr>
          <tr>
            <td>チャンネル登録</td>
            <td>1グループに最大20チャンネルまで登録可能</td>
          </tr>
          <tr>
            <td>サーバー横断利用</td>
            <td>登録したテンプレートをサーバーをまたいで使用可能</td>
          </tr>
          <tr>
            <td>一括作成</td>
            <td>指定カテゴリに登録済みチャンネルを一括作成</td>
          </tr>
        </tbody>
      </table></div>

      <h2>チャンネルタイプ</h2>
      <p>各チャンネルには以下のタイプを設定できます。</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>タイプ</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>テキスト</td>
            <td>通常のテキストチャンネル</td>
          </tr>
          <tr>
            <td>VC</td>
            <td>ボイスチャンネル</td>
          </tr>
          <tr>
            <td>フォーラム</td>
            <td>フォーラムチャンネル</td>
          </tr>
          <tr>
            <td>ステージ</td>
            <td>ステージチャンネル</td>
          </tr>
        </tbody>
      </table></div>

      <h2>チャンネルオプション</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>オプション</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>デフォルト</td>
            <td>通常のチャンネルとして作成</td>
          </tr>
          <tr>
            <td>年齢制限</td>
            <td>NSFWチャンネルとして作成</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "テンプレチャンネル設定のプレビュー",
  "screens": [
    {
      "tab": "グループ一覧",
      "channel": "テンプレチャンネル設定",
      "avatar": "📂",
      "embed": {
        "title": "📂 メイン用テンプレ",
        "desc": "**登録チャンネル数**: 3/20<br><br>1. **雑談** (text/default)<br>2. **お知らせ** (text/default) 📢<br>3. **VC①** (vc/default)",
        "footer": "グループID: 1 | 1/1"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/テンプレチャンネル設定</code> で表示されるグループ一覧（1ページ1グループ）。"
    },
    {
      "tab": "編集画面",
      "channel": "テンプレチャンネル設定",
      "avatar": "📂",
      "embed": {
        "title": "📂 メイン用テンプレ の編集",
        "desc": "**登録チャンネル数**: 3/20<br><br>1. **雑談** (text/default)<br>2. **お知らせ** (text/default) 📢<br>3. **VC①** (vc/default)<br><br>「📝 基本設定」「📄 テンプレ設定」から編集できます。<br>「🚀 作成」でカテゴリを選んでチャンネルを作成します。<br>変更は **保存** ボタンで確定されます。",
        "footer": "グループID: 1"
      },
      "buttons": [
        {"label": "📝 基本設定", "style": "primary"},
        {"label": "📄 テンプレ設定", "style": "primary"},
        {"label": "🚀 作成", "style": "green"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "↩️ 戻る"}
      ],
      "caption": "▲ 「✏️ 編集」から開く編集画面。チャンネル構成を変更するまで「💾 保存」は押せません。"
    }
  ]
}
        </script>
      </div>

      <h2>設定の流れ</h2>

      <h3>1. グループ一覧</h3>
      <p>
        <code>/テンプレチャンネル設定</code> を実行すると
        テンプレチャンネルグループの一覧が表示されます。
        1ページに1グループずつ表示され、以下のボタンで管理します。
      </p>
      <ul>
        <li><strong>➕ 新規作成</strong>: 新しいグループを作成</li>
        <li><strong>✏️ 編集</strong>: 表示中のグループを編集</li>
        <li><strong>🗑️ 削除</strong>: 表示中のグループを削除（YES/NO確認あり）</li>
      </ul>

      <h3>2. 新規作成</h3>
      <p>
        「➕ 新規作成」を押すと設定名を入力するModalが表示されます。
        作成後は自動的に編集画面へ移動します。
      </p>

      <h3>3. 編集画面</h3>
      <p>編集画面では以下の操作ができます。</p>
      <ul>
        <li><strong>📝 基本設定</strong>: グループ名を変更</li>
        <li><strong>📄 テンプレ設定</strong>: チャンネルの追加・編集・削除</li>
        <li><strong>🚀 作成</strong>: カテゴリを選んでチャンネルを一括作成</li>
        <li><strong>💾 保存</strong>: 変更を確定</li>
        <li><strong>↩️ 戻る</strong>: グループ一覧へ戻る</li>
      </ul>
      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        チャンネルの追加・編集・削除は <strong>💾 保存</strong> ボタンを
        押すまで確定されません。</p>
      </div>

      <h3>4. チャンネル設定</h3>
      <p>
        「📄 テンプレ設定」を押すとチャンネル一覧が表示されます。
        各チャンネルには以下の項目を設定できます。
      </p>
      <ul>
        <li><strong>チャンネル名</strong>: 作成するチャンネルの名前（必須）</li>
        <li><strong>チャンネルタイプ</strong>: テキスト / VC / フォーラム / ステージ</li>
        <li><strong>チャンネルオプション</strong>: デフォルト / 年齢制限</li>
        <li><strong>アナウンスチャンネル</strong>: テキストのみ有効</li>
      </ul>

      <h3>5. チャンネル作成</h3>
      <p>
        「🚀 作成」を押すと作成先カテゴリを選択するModalが表示されます。
        カテゴリを選択すると、登録済みのチャンネルが一括で作成されます。
        作成結果（成功・失敗）が表示されます。
      </p>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/テンプレチャンネル設定</div>
        <div class="cmd-desc">
          テンプレチャンネルグループの一覧を表示します。
          グループの作成・編集・削除・チャンネル一括作成が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>テンプレートはユーザー単位で管理され、サーバーをまたいで使用できます</li>
        <li>ユーザーごとに最大3グループまで作成可能です</li>
        <li>1グループに最大20チャンネルまで登録可能です</li>
        <li>年齢制限オプションはNSFWチャンネルとして作成されます</li>
        <li>アナウンスチャンネルはテキストタイプでのみ有効です</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>