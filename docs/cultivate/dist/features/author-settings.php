<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>投稿者設定 - Cultivate ドキュメント</title>
<meta name="description" content="投稿者設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="投稿者設定 - Cultivate ドキュメント">
<meta property="og:description" content="投稿者設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\author-settings">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="投稿者設定 - Cultivate ドキュメント">
<meta name="twitter:description" content="投稿者設定 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">投稿者設定 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">👤</div>
        <h1>投稿者設定</h1>
        <p>Webhook 投稿時の表示名・アイコンをプリセットとして一元管理</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 投稿者設定とは？</strong>
         吊下げメッセージや予約投稿など、Webhook を使用して投稿する際の
         <strong>表示名・アイコン</strong> をプリセットとして保存できる機能です。
         事前に投稿者を作っておけば、名前やアイコンを変更したいときに
         各設定を個別に触ることなく<strong>一括で反映</strong>できます。</p>
      </div>

      <h2>概要</h2>
      <p>
        投稿者設定機能は、Webhook 投稿時の投稿者情報（表示名・アイコン）を
        サーバーごとにプリセットとして管理するシステムです。
        吊り下げメッセージや予約投稿の編集画面でプリセットを選択するだけで、
        その投稿者名・アイコンが自動で適用されます。
      </p>
      <p>
        プリセットを編集すると、そのプリセットを使用している
        吊り下げ・予約投稿すべてに変更が反映されるため、
        「アイコンを変更したいけど、設定した場所が多すぎて…」といった
        手間を解消できます。
      </p>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "投稿者設定画面のプレビュー",
  "screens": [
    {
      "tab": "一覧パネル",
      "channel": "投稿者設定",
      "avatar": "👤",
      "embed": {
        "title": "👤 公式BOT通知",
        "desc": "ID: `official_bot`",
        "fields": [
          {"name": "📛 設定名", "value": "公式BOT通知"},
          {"name": "👤 表示名", "value": "公式BOT"},
          {"name": "🔗 アイコンURL", "value": "[リンク](https://example.com/icon.png)"},
          {"name": "📤 アップロード画像", "value": "`未設定`"}
        ],
        "footer": "プリセットID: 1 | 1/3 | 合計: 3件"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/投稿者設定</code> を実行したときの一覧パネル。1ページにつき1プリセット表示されます。"
    },
    {
      "tab": "編集画面",
      "channel": "投稿者設定",
      "avatar": "👤",
      "embed": {
        "title": "👤 公式BOT通知",
        "fields": [
          {"name": "🆔 ID", "value": "`official_bot`"},
          {"name": "📛 設定名", "value": "公式BOT通知"},
          {"name": "👤 表示名", "value": "公式BOT"}
        ],
        "footer": "プリセットID: 1 | Guild: 123456789"
      },
      "buttons": [
        {"label": "⚙️ 設定"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🔙 戻る"}
      ],
      "caption": "▲ 編集画面。変更するとタイトルが赤くなり「💾 保存」が押せるようになります。「⚙️ 設定」でID・設定名・表示名・アイコンURL・画像ファイルの入力モーダルを開きます。"
    }
  ]
}
        </script>
      </div>

      <h2>使い方</h2>

      <h3>スラッシュコマンド</h3>
      <p>管理者権限を持つメンバーは以下のコマンドを実行します：</p>
      <pre><code>/投稿者設定</code></pre>
      <p>投稿者プリセットの一覧パネルが表示されます。</p>

      <h3>プリセットの作成</h3>
      <ol class="steps">
        <li>
          <strong>一覧パネルを開く</strong>
          <code>/投稿者設定</code> を実行し、「➕ 新規作成」ボタンをクリック
        </li>
        <li>
          <strong>各項目を入力</strong>
          設定画面で以下の項目を入力します
        </li>
        <li>
          <strong>保存</strong>
          忘れずに「💾 保存」をクリック
        </li>
      </ol>

      <h2>設定項目</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>必須</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>🆔 ID</td>
            <td>必須</td>
            <td>プリセットを識別するための ID（重複禁止・変更可能）</td>
          </tr>
          <tr>
            <td>📛 設定名</td>
            <td>必須</td>
            <td>管理用のプリセット名（例: 公式BOT通知）</td>
          </tr>
          <tr>
            <td>👤 表示名</td>
            <td>任意</td>
            <td>Webhook 投稿時に表示される名前（省略時は Bot 名）</td>
          </tr>
          <tr>
            <td>🔗 アイコンURL</td>
            <td>任意</td>
            <td>Webhook 投稿時に表示されるアイコンの URL</td>
          </tr>
          <tr>
            <td>📤 画像ファイル</td>
            <td>任意</td>
            <td>アイコンを画像ファイルから直接アップロード（アイコンURLと併用可）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>管理画面の操作</h2>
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
            <td>新しい投稿者プリセットを作成</td>
          </tr>
          <tr>
            <td>✏️ 編集</td>
            <td>選択中のプリセットの設定画面を開く</td>
          </tr>
          <tr>
            <td>🗑️ 削除</td>
            <td>プリセットを削除（削除セレクターから選択）</td>
          </tr>
          <tr>
            <td>💾 保存</td>
            <td>変更内容を保存</td>
          </tr>
          <tr>
            <td>🔙 戻る</td>
            <td>一覧パネルに戻る（未保存の変更がある場合は自動保存）</td>
          </tr>
        </tbody>
      </table></div>

      <div class="alert alert-warning">
        <p><strong>⚠️ 制限:</strong> プリセットは<strong>1サーバーにつき最大24件</strong>
        まで作成できます。</p>
      </div>

      <h2>使用できる機能</h2>
      <p>作成した投稿者プリセットは、以下の機能の「👤 投稿者設定」から選択できます：</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>機能</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>📌 吊下げメッセージ</td>
            <td>吊り下げの編集 → 「👤 投稿者設定」でプリセットを選択可能</td>
          </tr>
          <tr>
            <td>📅 予約投稿</td>
            <td>予約投稿の編集 → 「👤 投稿者設定」でプリセットを選択可能</td>
          </tr>
        </tbody>
      </table></div>
      <p>
        プリセットを選択した場合、個別設定の名前・アイコンを入力する必要はありません。
        プリセット未選択の場合は従来どおり手動で名前・アイコンを設定できます。
      </p>

      <div class="alert alert-success">
        <p><strong>💡 活用例:</strong> 「公式BOT」「お知らせ」「イベント告知」など
        用途ごとにプリセットを作っておけば、アイコンを差し替えたいときも
        プリセットを1回編集するだけで全機能に反映されます。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
