<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>定期メッセージ - Cultivate ドキュメント</title>
<meta name="description" content="定期メッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="定期メッセージ - Cultivate ドキュメント">
<meta property="og:description" content="定期メッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\period-message">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="定期メッセージ - Cultivate ドキュメント">
<meta name="twitter:description" content="定期メッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">定期メッセージ - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">⏰</div>
        <h1>定期メッセージ</h1>
        <p>指定したチャンネルに一定間隔で自動投稿</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 定期メッセージとは？</strong>
         指定したチャンネルへ、決めた間隔で
         <strong>自動的にメッセージを投稿し続ける</strong>機能です。
         常時掲示しておきたい案内・ルール・募集文などを
         手動で投稿し直す必要がありません。</p>
      </div>

      <h2>概要</h2>
      <p>
        定期メッセージ機能は、チャンネルごとに設定した
        メッセージを一定間隔（秒）で送信します。
        送信間隔・本文・投稿者（Webhook）などを個別に設定でき、
        投稿したメッセージを自動で削除する、といった
        運用にも対応しています。
      </p>
      <p>
        バックグラウンドループが5秒ごとに動作し、
        前回の送信から設定した間隔を過ぎた設定を自動で処理します。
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
            <td>定期自動投稿</td>
            <td>指定チャンネルへ一定間隔で自動投稿</td>
          </tr>
          <tr>
            <td>送信先指定</td>
            <td>TC / VC / ステージ / スレッド / フォーラムスレッドに対応</td>
          </tr>
          <tr>
            <td>メッセージ内容設定</td>
            <td>本文・埋め込み（タイトル／説明／色／フッター／画像など）を
            細かく設定</td>
          </tr>
          <tr>
            <td>Webhook投稿</td>
            <td>Webhookを使用して名前・アイコンを自由に設定</td>
          </tr>
          <tr>
            <td>投稿者プリセット</td>
            <td><a href="author-settings">投稿者設定</a>
            （<code>/投稿者設定</code>）で作成した投稿者を選択して投稿</td>
          </tr>
          <tr>
            <td>送信後の自動削除</td>
            <td>送信したメッセージを n 秒後に削除（<code>-1</code> で削除しない）</td>
          </tr>
          <tr>
            <td>再投稿時に元を削除</td>
            <td>新しいメッセージを投稿する際に、前回のメッセージを削除</td>
          </tr>
          <tr>
            <td>通知制御</td>
            <td>通知OFF・メンション通知OFFの切り替え</td>
          </tr>
          <tr>
            <td>有効/無効切替</td>
            <td>個別の定期設定を一時的に無効化可能</td>
          </tr>
          <tr>
            <td>今すぐ送信</td>
            <td>設定を保存して即時に1回送信（動作確認用）</td>
          </tr>
          <tr>
            <td>自動ループ</td>
            <td>5秒間隔で送信タイミングをチェック＆自動実行</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "定期メッセージ設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定一覧",
      "channel": "定期メッセージ設定",
      "avatar": "⏰",
      "embed": {
        "title": "⏰ 定期告知",
        "color": "green",
        "fields": [
          {"name": "📌 送信先チャンネル", "value": "#general"},
          {"name": "⏱️ 送信間隔", "value": "`600`秒"},
          {"name": "状態", "value": "🟢 有効"}
        ],
        "footer": "ページ 1/1 | 合計: 1件"
      },
      "buttons": [
        {"label": "✏️ 編集", "style": "primary"},
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/定期メッセージ設定</code> で開く設定一覧。"
    },
    {
      "tab": "編集画面",
      "channel": "定期メッセージ設定",
      "avatar": "⏰",
      "embed": {
        "title": "⏰ 定期告知",
        "fields": [
          {"name": "📌 送信先チャンネル", "value": "#general"},
          {"name": "状態", "value": "🟢 有効"},
          {"name": "⏱️ 送信間隔", "value": "`600`秒"},
          {"name": "🗑️ 送信後の削除", "value": "`削除しない`"},
          {"name": "♻️ 再投稿時に元を削除", "value": "`OFF`"},
          {"name": "👤 投稿者", "value": "`Bot`"},
          {"name": "🕐 次回送信予定", "value": "2025/01/01 12:00:00"}
        ],
        "footer": "ID: 1 | Guild: 123456789"
      },
      "buttons": [
        {"label": "🔗 基本設定"},
        {"label": "⏱️ 送信オプション"},
        {"label": "👤 投稿者設定"},
        {"label": "📝 投稿文設定①"},
        {"label": "📝 投稿文設定②"},
        {"label": "📢 投稿設定"},
        {"label": "🟢 有効/無効", "style": "green"},
        {"label": "▶️ 今すぐ送信"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🔙 戻る"}
      ],
      "caption": "▲ 設定の編集画面。「💾 保存」で変更を確定します。"
    }
  ]
}
        </script>
      </div>

      <h2>設定項目</h2>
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
            <td>設定の管理名</td>
          </tr>
          <tr>
            <td>送信先チャンネル</td>
            <td>メッセージを送信する先のチャンネル
              （TC / VC / ステージ / スレッド / フォーラムスレッド）</td>
          </tr>
          <tr>
            <td>送信間隔</td>
            <td>投稿する間隔（秒）。最小 <code>10</code> 秒</td>
          </tr>
          <tr>
            <td>送信後、削除するまでの秒数</td>
            <td>送信したメッセージを削除するまでの秒数。
              <code>-1</code> で削除しない</td>
          </tr>
          <tr>
            <td>再投稿時に元のメッセージを削除</td>
            <td>ON にすると、次の投稿時に前回のメッセージを削除</td>
          </tr>
          <tr>
            <td>投稿者名 / アイコン</td>
            <td>Webhook使用時の投稿者名・アイコンURL
              （省略時はBotとして送信）</td>
          </tr>
          <tr>
            <td>投稿者プリセット</td>
            <td><a href="author-settings">投稿者設定</a>
              のプリセットを選択（選択時は名前・アイコン入力不要）</td>
          </tr>
          <tr>
            <td>本文 / 埋め込み</td>
            <td>本文・埋め込みタイトル・説明・色・フッター・
              サムネイル・画像・URL・タイムスタンプ</td>
          </tr>
          <tr>
            <td>通知OFF / メンション通知OFF</td>
            <td>送信時の通知やメンション通知を抑制</td>
          </tr>
          <tr>
            <td>有効/無効</td>
            <td>この定期設定を有効にするかどうか</td>
          </tr>
        </tbody>
      </table></div>

      <h2>使い方の流れ</h2>
      <ol class="steps">
        <li>
          <strong>/定期メッセージ設定 を実行</strong>
          設定パネルを開き、「➕ 新規作成」から設定を追加します。
        </li>
        <li>
          <strong>基本設定を行う</strong>
          「🔗 基本設定」から設定名・送信先チャンネル・
          送信間隔（秒）を指定します。
        </li>
        <li>
          <strong>投稿文を作成する</strong>
          「📝 投稿文設定①／②」で本文や埋め込みを入力します。
        </li>
        <li>
          <strong>（任意）送信オプションを設定</strong>
          「⏱️ 送信オプション」で自動削除までの秒数や
          再投稿時の元メッセージ削除を設定します。
        </li>
        <li>
          <strong>有効化して保存</strong>
          「🟢 有効/無効」で有効にし、「💾 保存」で確定します。
          以後、設定した間隔で自動投稿されます。
        </li>
      </ol>

      <h2>送信オプション（自動削除・再投稿時の削除）</h2>
      <p>
        編集画面の「⏱️ 送信オプション」から、投稿したメッセージの
        扱いを設定できます。
      </p>
      <ul>
        <li>
          <strong>送信後、削除するまでの秒数</strong>
          ：指定した秒数後にメッセージを自動削除します。
          <code>-1</code> を指定すると削除されません
          （自動削除なし）。<code>0</code> 以上で自動削除が有効になります。
        </li>
        <li>
          <strong>再投稿時に元のメッセージを削除</strong>
          ：ON にすると、次の定期投稿の直前に前回のメッセージを
          削除します。常に最新の1件だけを残したい場合に便利です。
        </li>
      </ul>

      <h2>投稿者設定（プリセット連携）</h2>
      <p>
        編集画面の「👤 投稿者設定」ボタンから、
        <a href="author-settings">投稿者設定</a>
        （<code>/投稿者設定</code>）で作成した投稿者プリセットを
        選択できます。プリセットを選択すると、そのプリセットに
        設定された表示名・アイコンが自動で適用され、
        個別設定の名前・アイコンは入力不要です。
      </p>
      <ul>
        <li>プリセットも名前・アイコンも未設定の場合は、
        Botとして通常送信されます</li>
        <li>名前かアイコンのいずれかを設定すると、
        Webhookとして送信されます</li>
        <li>プリセットを後から編集すると、この定期メッセージにも
        変更が自動反映されます</li>
      </ul>

      <h2>対応チャンネル</h2>
      <p>送信先として次のチャンネル種別を選択できます。</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>種別</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>テキストチャンネル</td><td>通常のテキストチャンネル</td></tr>
          <tr><td>ボイスチャンネル</td><td>VCのテキストチャット</td></tr>
          <tr><td>ステージチャンネル</td><td>ステージのテキストチャット</td></tr>
          <tr><td>スレッド</td><td>公開スレッド・プライベートスレッド</td></tr>
          <tr><td>フォーラムスレッド</td><td>フォーラム内に作成されたスレッド</td></tr>
        </tbody>
      </table></div>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/定期メッセージ設定</div>
        <div class="cmd-desc">
          定期メッセージ設定パネルを開きます。
          設定の作成・編集・削除・一覧表示が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>送信間隔は最小 <code>10</code> 秒です</li>
        <li>Webhookを使用する場合、BotにWebhook管理権限が必要です</li>
        <li>「送信後、削除するまでの秒数」に <code>-1</code> を指定すると
        自動削除されません</li>
        <li>再投稿時の元メッセージ削除は、Bot／Webhook いずれの送信でも
        自動的に判別して削除します</li>
        <li>Botがメッセージを送信するには、対象チャンネルへの
        送信権限が必要です</li>
        <li>サーバーごとに登録できる設定数には上限があります</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
