<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>吊下げメッセージ - Cultivate ドキュメント</title>
<meta name="description" content="吊下げメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="吊下げメッセージ - Cultivate ドキュメント">
<meta property="og:description" content="吊下げメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\sticky">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="吊下げメッセージ - Cultivate ドキュメント">
<meta name="twitter:description" content="吊下げメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">吊下げメッセージ - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📌</div>
        <h1>吊下げメッセージ（スティッキー）</h1>
        <p>指定チャンネルに常時表示される固定メッセージ</p>
      </div>

      <h2>概要</h2>
      <p>
        吊下げメッセージ機能（スティッキーメッセージ）は、指定した
        チャンネルにおいて設定したメッセージを最下部に常に表示し
        続けることができる機能です。新しいメッセージが送信される
        たびに、自動的に最下部に再投稿されます。
      </p>

      <h2>制限事項</h2>
      <ul>
        <li>吊下げメッセージは <strong>1チャンネルにつき1つ</strong>
        まで設定可能</li>
        <li>設定は Bot の再起動後も保持されます</li>
        <li><strong>1サーバーにつき最大50個</strong> まで設定可能</li>
        <li>Webhook を使用する場合（<code>&amp;name</code> /
        <code>&amp;icon</code> 設定時）、ボタンは使用できません</li>
      </ul>

      <h2>コマンド</h2>

      <h3>設定（プレフィックスコマンド）</h3>
      <pre><code>!?sticky &amp;count=5 &amp;time=5 &amp;name=送信者名
&amp;icon=https://example.com/icon.png
&amp;content=本文 &amp;embed_title=タイトル</code></pre>

      <h3>削除（プレフィックスコマンド）</h3>
      <pre><code>!?unsticky</code></pre>

      <h3>削除（スラッシュコマンド）</h3>
      <pre><code>/unsticky</code></pre>
      <p><code>!?unsticky</code> と同じ動作です。実行チャンネルに
      設定されている吊下げメッセージを解除します。応答は実行者
      にのみ表示されます。</p>

      <h3>一覧表示（スラッシュコマンド）</h3>
      <pre><code>/sticky list</code></pre>

      <h3>編集（スラッシュコマンド）</h3>
      <pre><code>/sticky edit [&lt;チャンネル&gt;]</code></pre>
      <p>チャンネルを省略した場合、コマンド実行チャンネルが
      対象となります。</p>

      <h2>設定オプション一覧</h2>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>オプション</th>
            <th>説明</th>
            <th>デフォルト値</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>&amp;count</code></td>
            <td>メッセージを送信するまでの通常メッセージ数</td>
            <td><code>5</code></td>
          </tr>
          <tr>
            <td><code>&amp;time</code></td>
            <td>メッセージを送信するまでの時間（秒）</td>
            <td><code>5</code></td>
          </tr>
          <tr>
            <td><code>&amp;name</code></td>
            <td>メッセージ送信者名（設定時はWebhook使用）</td>
            <td><code>Cultivate</code></td>
          </tr>
          <tr>
            <td><code>&amp;icon</code></td>
            <td>メッセージ送信者アイコンURL（設定時はWebhook使用）</td>
            <td>Botアイコン</td>
          </tr>
          <tr>
            <td><code>&amp;content</code></td>
            <td>メッセージ本文（改行や空白も可能）</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_title</code></td>
            <td>埋め込みメッセージのタイトル</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_description</code></td>
            <td>埋め込みメッセージの説明文</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_color</code></td>
            <td>埋め込みメッセージのカラー
            （<code>#RRGGBB</code> 形式）</td>
            <td><code>#000000</code></td>
          </tr>
          <tr>
            <td><code>&amp;embed_footer</code></td>
            <td>埋め込みメッセージのフッター文</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_thumbnail</code></td>
            <td>埋め込みメッセージのサムネイルURL</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_image</code></td>
            <td>埋め込みメッセージの画像URL</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_author</code></td>
            <td>埋め込みメッセージの著者名</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_url</code></td>
            <td>埋め込みメッセージのURL（タイトルクリック時）</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;embed_timestamp</code></td>
            <td>埋め込みメッセージにタイムスタンプを追加</td>
            <td>-</td>
          </tr>
          <tr>
            <td><code>&amp;silent</code></td>
            <td>メッセージ送信時の通知を非表示
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
          <tr>
            <td><code>&amp;no_mention</code></td>
            <td>メンション通知を送信しない
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
          <tr>
            <td><code>&amp;no_bot</code></td>
            <td>Botのメッセージで更新しない
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
          <tr>
            <td><code>&amp;profile_toc</code></td>
            <td>プロフィールv2の目次を自動生成
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
          <tr>
            <td><code>&amp;show_my_profile</code></td>
            <td>自分のプロフィールを取得するボタンを表示
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
          <tr>
            <td><code>&amp;show_profile_search</code></td>
            <td>プロフィール検索ボタンを表示
            （<code>true</code>/<code>false</code>）</td>
            <td><code>false</code></td>
          </tr>
        </tbody>
      </table>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> <code>&amp;name</code> または
        <code>&amp;icon</code> を設定した場合、Webhook を使用して
        メッセージが送信されます。カスタムキャラクター機能と
        組み合わせることで、見た目をさらにカスタマイズできます。
        ただし、Webhook モードではプロフィールボタンは使用できません。</p>
      </div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "吊下げメッセージ編集画面のプレビュー",
  "screens": [
    {
      "tab": "編集パネル",
      "channel": "スティッキー編集",
      "avatar": "📌",
      "embed": {
        "title": "🛠️ スティッキーメッセージ編集",
        "fields": [
          {"name": "対象チャンネル", "value": "#雑談"},
          {"name": "🔄 更新条件", "value": "メッセージ回数: `5`<br>秒数: `5`秒<br>Bot反応OFF: `OFF`"},
          {"name": "📢 投稿設定", "value": "通知OFF: `OFF`<br>メンション通知OFF: `OFF`"},
          {"name": "👤 投稿者", "value": "名前: `デフォルト`<br>アイコン: `デフォルト`"},
          {"name": "📝 投稿文", "value": "本文: `設定あり`<br>埋め込み: `設定あり`"},
          {"name": "⚙️ 機能設定", "value": "プロフ目次: ❌ OFF<br>自分のプロフ取得: ❌ OFF<br>プロフ検索: ❌ OFF"}
        ]
      },
      "buttons": [
        {"label": "🔄 更新条件設定"},
        {"label": "📢 投稿設定"},
        {"label": "👤 投稿者設定"},
        {"label": "📝 投稿文設定"},
        {"label": "⚙️ 機能設定"},
        {"label": "🗑️ 削除", "style": "danger"},
        {"label": "💾 保存して再送", "style": "green"},
        {"label": "❌ キャンセル", "style": "danger"}
      ],
      "caption": "▲ <code>/sticky edit</code> で表示される編集パネル。設定を変更すると「⚠️ 現在は未保存です。」の注意書きが出ます。"
    },
    {
      "tab": "投稿文設定",
      "channel": "スティッキー編集",
      "avatar": "📌",
      "embed": {
        "title": "🛠️ スティッキーメッセージ編集",
        "fields": [
          {"name": "📝 投稿文", "value": "本文: `設定あり`<br>埋め込み: `設定あり`"}
        ]
      },
      "buttons": [
        {"label": "📝 投稿文設定①"},
        {"label": "📝 投稿文設定②"},
        {"label": "🔙 戻る"},
        {"label": "💾 保存して再送", "style": "green"},
        {"label": "❌ キャンセル", "style": "danger"}
      ],
      "caption": "▲ 「📝 投稿文設定」を押すと本文・埋め込み系の項目を編集するパネルに切り替わります。"
    }
  ]
}
        </script>
      </div>

      <h2>編集 UI（設定パネル）</h2>
      <p><code>/sticky edit</code> を実行すると、ボタン形式の設定
      パネルが表示されます。</p>

      <h3>編集画面の操作</h3>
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
            <td>📝 投稿条件</td>
            <td>更新メッセージ回数・更新秒数を設定</td>
          </tr>
          <tr>
            <td>✏️ 投稿設定</td>
            <td>投稿者名・アイコンURL・メッセージ本文を設定</td>
          </tr>
          <tr>
            <td>👤 投稿者設定</td>
            <td>投稿者名・アイコンを設定（投稿者設定機能で作成した
            プリセットを選択可能）</td>
          </tr>
          <tr>
            <td>📎 埋め込みURL等</td>
            <td>埋め込みURL・画像・サムネイル・タイムスタンプを設定</td>
          </tr>
          <tr>
            <td>⚙️ 機能設定</td>
            <td>通知OFF・メンションOFF・Bot反応OFF・
            プロフ目次・プロフボタンのON/OFFを設定</td>
          </tr>
          <tr>
            <td>🔄 再投稿</td>
            <td>現在の設定でメッセージを手動で再投稿</td>
          </tr>
          <tr>
            <td>🔁 有効/無効</td>
            <td>吊下げメッセージのON/OFFを切り替え</td>
          </tr>
          <tr>
            <td>🗑️ 削除</td>
            <td>吊下げメッセージ設定を削除（YES/NO 確認あり）</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h3>投稿者設定（プリセット連携）</h3>
      <p>
        「👤 投稿者設定」ボタンを押すと、
        <a href="author-settings">投稿者設定</a>
        （<code>/投稿者設定</code>）で作成した投稿者プリセットを
        選択できます。プリセットを選択すると、そのプリセットに
        設定された表示名・アイコンが自動で適用されるため、
        個別設定の名前・アイコンは入力不要です。
      </p>
      <ul>
        <li>プリセット未選択の場合は、従来どおり名前・アイコンを
        手動で設定できます</li>
        <li>プリセットを後から編集すると、この吊り下げにも
        変更が自動反映されます</li>
      </ul>
      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> Webhook モード（<code>&amp;name</code>
        または <code>&amp;icon</code> 設定時・プリセット選択時）では
        プロフィールボタンは使用できません。</p>
      </div>

      <h3>機能設定の詳細</h3>
      <p>「⚙️ 機能設定」ボタンを押すと、チェックボックス形式で
      以下の項目を個別にON/OFFできます：</p>

      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>通知OFF</td>
            <td>メッセージ送信時の通知を非表示にする</td>
          </tr>
          <tr>
            <td>メンション通知OFF</td>
            <td>メッセージ内のメンション通知を抑制する</td>
          </tr>
          <tr>
            <td>Bot反応OFF</td>
            <td>Botのメッセージによる更新を無視する</td>
          </tr>
          <tr>
            <td>プロフ目次</td>
            <td>プロフィールv2のメッセージ一覧リンクを
            自動生成して追記する</td>
          </tr>
          <tr>
            <td>自分のプロフ取得ボタン</td>
            <td>各ユーザーがワンクリックで自分のプロフィールを
            取得できるボタンを表示</td>
          </tr>
          <tr>
            <td>プロフ検索ボタン</td>
            <td>名前やIDからプロフィールを検索できるボタンを表示</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h2>プロフィールボタン</h2>
      <p>吊り下げメッセージにプロフィール関連のボタンを
      追加できます。</p>

      <h3>自分のプロフィールボタン 👤</h3>
      <ul>
        <li>メッセージ下部に「自分のプロフィールを見る」
        ボタンが表示されます</li>
        <li>クリックするとプロフィールv2またはv1のカードが
        表示されます</li>
        <li>Botメッセージとして送信されるため、他人に
        見られる心配はありません</li>
      </ul>

      <h3>プロフィール検索ボタン 🔍</h3>
      <ul>
        <li>メッセージ下部に「プロフィールを検索」
        ボタンが表示されます</li>
        <li>クリックするとモーダルが開き、ユーザー選択
        または名前での検索が可能です</li>
        <li>部分一致検索に対応し、複数候補がある場合は
        一覧から選択できます</li>
      </ul>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> プロフィールボタンは
        Webhook を使用したメッセージでは表示されません。
        Bot として直接送信されるメッセージでのみ利用可能です。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>