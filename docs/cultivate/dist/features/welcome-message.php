<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ウェルカムメッセージ - Cultivate ドキュメント</title>
<meta name="description" content="ウェルカムメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ウェルカムメッセージ - Cultivate ドキュメント">
<meta property="og:description" content="ウェルカムメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\welcome-message">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ウェルカムメッセージ - Cultivate ドキュメント">
<meta name="twitter:description" content="ウェルカムメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ウェルカムメッセージ - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">👋</div>
        <h1>ウェルカムメッセージ</h1>
        <p>新規参加者に自動でメッセージとカード画像を送信</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ウェルカムメッセージとは？</strong>
        サーバーに新規ユーザーが参加した際に、設定したチャンネルへ
        <strong>自動でメッセージを送信</strong>する機能です。
        日中と深夜で内容を切り替えられ、アイコン入りの
        カード画像を添付することもできます。</p>
      </div>

      <h2>概要</h2>
      <p>
        ウェルカムメッセージ機能は、メンバーがサーバーに参加したときに
        あいさつメッセージを自動送信します。
        設定した深夜時間帯（デフォルト: 22:00〜06:00）に参加した場合は
        深夜用のメッセージに自動で切り替わります。
      </p>
      <ul>
        <li>送信チャンネルは1つまで設定可能（未設定時は送信なし）</li>
        <li>日中メッセージ / 深夜メッセージを個別に設定</li>
        <li>メッセージを空欄にすると、その時間帯は送信されません</li>
        <li>アイコン入りカード画像（PNG）の添付を ON/OFF できます</li>
        <li>Bot アカウントの参加は対象外です</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ウェルカムメッセージ設定のプレビュー",
  "screens": [
    {
      "channel": "ウェルカムメッセージ設定",
      "avatar": "👋",
      "embed": {
        "title": "👋 ウェルカムメッセージ設定",
        "desc": "新規参加者にメッセージを送信します。<br>日中と深夜で内容を切り替えられます。",
        "fields": [
          {"name": "📌 送信チャンネル", "value": "#ようこそ"},
          {"name": "☀️ 日中メッセージ", "value": "```ようこそ！{usermention} さん🎉```"},
          {"name": "🌙 深夜メッセージ", "value": "```こんばんは、{usermention} さん。ゆっくりしていってね🌙```"},
          {"name": "🌃 深夜時間帯", "value": "22:00 〜 06:00"},
          {"name": "🎴 カード表示", "value": "🟢 ON"}
        ],
        "footer": "サンプルサーバー"
      },
      "buttons": [
        {"label": "⚙️ 基本設定"},
        {"label": "🎴 カード設定"}
      ],
      "caption": "▲ <code>/ウェルカムメッセージ設定</code> で表示される設定パネル。「⚙️ 基本設定」「🎴 カード設定」から Modal で編集します。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>

      <h3>設定パネルを開く</h3>
      <ol class="steps">
        <li>
          <strong>コマンドを実行</strong>
          <code>/ウェルカムメッセージ設定</code>
        </li>
        <li>
          <strong>基本設定を行う</strong>
          「⚙️ 基本設定」ボタンから送信チャンネル・メッセージ・深夜時間帯を設定
        </li>
        <li>
          <strong>カード表示を設定（任意）</strong>
          「🎴 カード設定」ボタンからカード画像の表示を ON/OFF
        </li>
      </ol>

      <h2>設定項目</h2>

      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>設定項目</th>
            <th>必須</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>送信チャンネル</td>
            <td>任意</td>
            <td>メッセージを送信するテキストチャンネル（1つだけ・未選択可）</td>
          </tr>
          <tr>
            <td>日中メッセージ</td>
            <td>任意</td>
            <td>日中に参加した際のメッセージ（空欄時は送信しない）</td>
          </tr>
          <tr>
            <td>深夜メッセージ</td>
            <td>任意</td>
            <td>深夜に参加した際のメッセージ（空欄時は送信しない）</td>
          </tr>
          <tr>
            <td>深夜開始時間</td>
            <td><strong>必須</strong></td>
            <td>深夜時間帯の開始時刻（<code>HH:MM</code> 形式、例: 22:00）</td>
          </tr>
          <tr>
            <td>深夜終了時間</td>
            <td><strong>必須</strong></td>
            <td>深夜時間帯の終了時刻（<code>HH:MM</code> 形式、例: 06:00）</td>
          </tr>
          <tr>
            <td>カード表示</td>
            <td>任意</td>
            <td>アイコン入りカード画像（PNG）をメッセージに添付するか</td>
          </tr>
        </tbody>
      </table></div>

      <h3>メッセージに使えるプレースホルダー</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>プレースホルダー</th>
            <th>置き換え内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>{usernickname}</code></td>
            <td>参加者のサーバー内表示名</td>
          </tr>
          <tr>
            <td><code>{username}</code></td>
            <td>参加者のユーザー名</td>
          </tr>
          <tr>
            <td><code>{usermention}</code></td>
            <td>参加者へのメンション</td>
          </tr>
          <tr>
            <td><code>{guildname}</code></td>
            <td>サーバー名</td>
          </tr>
        </tbody>
      </table></div>

      <h2>カード画像</h2>
      <p>
        カード表示を ON にすると、参加者アイコンを丸く切り抜いて
        背景画像に合成したカード画像（840×420px）が添付されます。
        中央にアイコンと「ようこそ」+ 表示名が描画されます。
      </p>
      <ul>
        <li>既定の背景画像が使われます</li>
        <li>カードの文字は背景が明るい場合でも読めるよう黒文字＋白影で描画</li>
        <li>表示名の絵文字はカラーで表示</li>
        <li>日本語フォントに無い文字（記号「꒳」「❅」や各国文字など）も自動で判別して表示</li>
        <li>「🐈‍⬛」のような合成絵文字もカラーで表示</li>
      </ul>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/ウェルカムメッセージ設定</div>
        <div class="cmd-desc">
          ウェルカムメッセージの設定パネルを開きます。
          基本設定（チャンネル・メッセージ・深夜時間帯）と
          カード表示の設定が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>送信チャンネルが未設定の場合はメッセージは送信されません</li>
        <li>日中・深夜メッセージが空欄の時間帯は送信されません（カード画像も添付されません）</li>
        <li>深夜時間帯は日を跨ぐ設定（22:00〜06:00 など）にも対応しています</li>
        <li>開始時刻と終了時刻が同じ場合は深夜時間帯なしとして扱われます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
