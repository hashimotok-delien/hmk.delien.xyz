<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>カテゴリ名自動設定 - Cultivate ドキュメント</title>
<meta name="description" content="カテゴリ名自動設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="カテゴリ名自動設定 - Cultivate ドキュメント">
<meta property="og:description" content="カテゴリ名自動設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\category-name">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="カテゴリ名自動設定 - Cultivate ドキュメント">
<meta name="twitter:description" content="カテゴリ名自動設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">カテゴリ名自動設定 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📂</div>
        <h1>カテゴリ名設定</h1>
        <p>カテゴリ名にチャンネル数を自動反映</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 カテゴリ名設定とは？</strong>
        カテゴリ内のチャンネル数をカテゴリ名に自動反映する機能です。
        テンプレート内の <code>{size}</code> がチャンネル数に置き換わり、
        <strong>5分に一度</strong>自動更新されます。</p>
      </div>

      <h2>概要</h2>
      <p>
        カテゴリ名設定は、指定したカテゴリの名前を
        設定したテンプレートに従って自動更新します。
        チャンネルが追加・削除されると、5分以内に
        カテゴリ名のチャンネル数が最新の値に更新されます。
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
            <td>プリセット管理</td>
            <td>複数のカテゴリ名設定（プリセット）を管理</td>
          </tr>
          <tr>
            <td>自動更新</td>
            <td>5分間隔でカテゴリ名を自動更新</td>
          </tr>
          <tr>
            <td>チャンネル数自動反映</td>
            <td>テンプレート内の <code>{size}</code> をチャンネル数に置換</td>
          </tr>
          <tr>
            <td>レート制限回避</td>
            <td>Discord APIの429エラー発生時は30分クールダウン</td>
          </tr>
        </tbody>
      </table></div>

      <h2>プリセット機能</h2>
      <p>
        複数のカテゴリ名設定（プリセット）を作成できます。
        各プリセットには以下の設定項目があります。
      </p>
      <ul>
        <li><strong>設定名</strong>: プリセット名（管理用）</li>
        <li><strong>対象カテゴリ</strong>: 名前を更新するカテゴリ（1つのみ）</li>
        <li><strong>カテゴリ名テンプレート</strong>: カテゴリ名のフォーマット
        （<code>{size}</code> はチャンネル数に置換）</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "カテゴリ名設定画面のプレビュー",
  "screens": [
    {
      "tab": "プリセット一覧",
      "channel": "カテゴリ名設定",
      "avatar": "📂",
      "embed": {
        "title": "📂 メインカテゴリ",
        "desc": "**対象カテゴリ**: メイン<br>**チャンネル数**: 12",
        "fields": [
          {"name": "🏷️ カテゴリ名テンプレート", "value": "```メイン({size})```"}
        ],
        "footer": "サーバーID: 123456789 | 1/3"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/カテゴリ名設定</code> を実行したときのプリセット一覧。1ページにつき1プリセット表示されます。"
    },
    {
      "tab": "編集画面",
      "channel": "カテゴリ名設定",
      "avatar": "📂",
      "embed": {
        "title": "📂 メインカテゴリ の編集",
        "desc": "**対象カテゴリ**: メイン（チャンネル数: 12）<br><br>「📝 基本設定」「🏷️ カテゴリ名設定」から編集できます。<br>変更は **保存** ボタンで確定されます。",
        "fields": [
          {"name": "🏷️ カテゴリ名テンプレート", "value": "```メイン({size})```"}
        ],
        "footer": "ID: 1 | 5分間隔で自動更新"
      },
      "buttons": [
        {"label": "📝 基本設定"},
        {"label": "🏷️ カテゴリ名設定"},
        {"label": "↩️ 戻る"},
        {"label": "💾 保存", "style": "primary", "disabled": true}
      ],
      "caption": "▲ 編集画面。未保存の変更があると色が変わり「💾 保存」が押せるようになります。"
    }
  ]
}
        </script>
      </div>

      <h2>設定の流れ</h2>

      <h3>1. プリセット一覧</h3>
      <p>
        <code>/カテゴリ名設定</code> を実行するとプリセット一覧が表示されます。
        1ページに1プリセットずつ表示され、以下のボタンで管理します。
      </p>
      <ul>
        <li><strong>➕ 新規作成</strong>: 新しいプリセットを作成</li>
        <li><strong>✏️ 編集</strong>: 表示中のプリセットを編集</li>
        <li><strong>🗑️ 削除</strong>: 表示中のプリセットを削除（YES/NO確認あり）</li>
      </ul>

      <h3>2. 新規作成</h3>
      <p>
        「➕ 新規作成」を押すと以下のModalが表示されます。
      </p>
      <ul>
        <li><strong>設定名</strong>: プリセット名（任意）</li>
        <li><strong>カテゴリ選択</strong>: 対象カテゴリ（必須）</li>
      </ul>
      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        設定名を空欄にすると、選択したカテゴリの名前が
        設定名として使用されます。</p>
      </div>
      <p>
        送信すると、<strong>「➕ 新規作成」を押したメッセージが
        そのまま編集画面に切り替わります</strong>
        （新しいメッセージは送信されません）。
      </p>

      <h3>3. 編集画面</h3>
      <p>
        新規作成後・「✏️ 編集」ボタンで編集画面が開きます。
        一覧のメッセージをそのまま置き換えて表示され、
        「↩️ 戻る」で同じメッセージが一覧へ戻ります。
        編集画面は以下の2つの設定ボタンを持ちます。
      </p>
      <ul>
        <li><strong>📝 基本設定</strong>: 設定名と対象カテゴリを変更
        （カテゴリは1つのみ選択可能）</li>
        <li><strong>🏷️ カテゴリ名設定</strong>: カテゴリ名テンプレートを入力</li>
        <li><strong>💾 保存</strong>: 変更を確定</li>
        <li><strong>↩️ 戻る</strong>: プリセット一覧へ戻る</li>
      </ul>

      <h2>テンプレートについて</h2>
      <p>
        カテゴリ名のテンプレートでは、<code>{size}</code> が
        <strong>カテゴリ内のチャンネル数</strong>に置き換えられます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>テンプレート</th>
            <th>チャンネル数が5の場合</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>メイン({size})</code></td>
            <td><code>メイン(5)</code></td>
          </tr>
          <tr>
            <td><code>チャンネル数: {size}</code></td>
            <td><code>チャンネル数: 5</code></td>
          </tr>
        </tbody>
      </table></div>
      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        <code>{size}</code> がテンプレートに含まれていない場合は
      </div>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/カテゴリ名設定</div>
        <div class="cmd-desc">
          カテゴリ名設定パネルを開きます。
          プリセットの作成・編集・削除が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>カテゴリ名の更新は5分間隔で行われます（即時反映ではありません）</li>
        <li>Discord APIのレート制限（429）が発生した場合、該当カテゴリは30分間更新が停止します</li>
        <li>対象カテゴリはBotが名前を変更できる権限を持つ必要があります</li>
        <li>1サーバーにつき最大20個まで設定可能です</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>