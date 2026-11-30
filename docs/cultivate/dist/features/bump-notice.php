<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>BUMP通知 - Cultivate ドキュメント</title>
<meta name="description" content="BUMP通知 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="BUMP通知 - Cultivate ドキュメント">
<meta property="og:description" content="BUMP通知 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\bump-notice">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="BUMP通知 - Cultivate ドキュメント">
<meta name="twitter:description" content="BUMP通知 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">BUMP通知 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🔔</div>
        <h1>BUMP通知</h1>
        <p>DISBOARD / ディス速のBUMPを検知して自動通知</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 BUMP通知とは？</strong>
        DISBOARD やディス速でサーバーが BUMP（宣伝）されたことを検知し、
        お礼メッセージを自動送信する機能です。
        さらに <strong>2時間後</strong> に「BUMPの時間だよ」と
        次回の BUMP を促す通知も自動で行います。</p>
      </div>

      <h2>概要</h2>
      <p>
        設定したチャンネルで DISBOARD の <code>/bump</code> または
        ディス速の <code>/up</code> が実行されると、実行結果の Embed を
        検知して自動でメッセージを送信します。
      </p>
      <ul>
        <li>DISBOARD / ディス速をそれぞれ個別に設定可能</li>
        <li>日中・深夜でメッセージを自動切り替え</li>
        <li>サービスごとの累計BUMP回数をメッセージに反映（DISBOARD / ディス速で独立してカウント）</li>
        <li>BUMPから2時間後に「BUMPの時間だよ」通知を自動送信</li>
        <li>タイマー通知も日中・深夜で切り替え可能</li>
        <li>タイマーメッセージを空欄にすると通知なし（タイマーは消化）</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "BUMP通知設定画面のプレビュー",
  "screens": [
    {
      "channel": "BUMP通知設定",
      "avatar": "🔔",
      "embed": {
        "title": "🔔 BUMP通知設定",
        "desc": "DISBOARD / ディス速のBUMPを検知して<br>日中・深夜メッセージを自動送信します。<br>各ボタンから設定を変更できます。",
        "color": "green",
        "fields": [
          {"name": "DISBOARD", "value": "**チャンネル**: #bump<br>**日中メッセージ**: BUMPありがとう！<br>**深夜メッセージ**: 深夜のBUMPありがとう！<br>**深夜時間帯**: 22:00〜06:00<br>**タイマー日中**: そろそろBUMPの時間だよ<br>**タイマー深夜**: 未設定（通知なし）"},
          {"name": "ディス速", "value": "**チャンネル**: 未設定<br>**日中メッセージ**: 未設定<br>**深夜メッセージ**: 未設定<br>**深夜時間帯**: 22:00〜06:00<br>**タイマー日中**: 未設定（通知なし）<br>**タイマー深夜**: 未設定（通知なし）"}
        ],
        "footer": "サンプルサーバー"
      },
      "buttons": [
        {"label": "📢 DISBOARD通知設定", "style": "primary", "note": "disboard", "active": true},
        {"label": "⚡ ディス速通知設定", "style": "green", "note": "dissoku"},
        {"label": "⏰ タイマー設定", "note": "timer"}
      ],
      "notes": [
        {"key": "disboard", "title": "📢 DISBOARD通知設定", "body": "DISBOARD のBUMPチャンネル・日中メッセージ・深夜メッセージ・深夜開始時刻・終了時刻を設定します。"},
        {"key": "dissoku", "title": "⚡ ディス速通知設定", "body": "ディス速 のBUMPチャンネル・日中メッセージ・深夜メッセージ・深夜開始時刻・終了時刻を設定します。DISBOARD とは独立して設定できます。"},
        {"key": "timer", "title": "⏰ タイマー設定", "body": "BUMPから2時間後の通知メッセージを、DISBOARD / ディス速 × 日中 / 深夜 の4つに分けて設定します。"}
      ]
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
          <code>/bump通知設定</code>
        </li>
        <li>
          <strong>サービスごとに設定</strong>
          「📢 DISBOARD通知設定」「⚡ ディス速通知設定」ボタンから
          検知チャンネル・メッセージ・深夜時間帯を設定
        </li>
        <li>
          <strong>タイマー通知を設定（任意）</strong>
          「⏰ タイマー設定」ボタンから2時間後通知のメッセージを設定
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
            <td>BUMPチャンネル</td>
            <td>任意</td>
            <td>BUMPを検知するテキストチャンネル（未選択時は通知なし）</td>
          </tr>
          <tr>
            <td>日中メッセージ</td>
            <td>任意</td>
            <td>BUMP検知時の日中メッセージ（未設定時はデフォルト）</td>
          </tr>
          <tr>
            <td>深夜メッセージ</td>
            <td>任意</td>
            <td>BUMP検知時の深夜メッセージ（未設定時はデフォルト）</td>
          </tr>
          <tr>
            <td>深夜開始時刻</td>
            <td>任意</td>
            <td>深夜時間帯の開始時刻（<code>HH:MM</code> 形式、デフォルト: 22:00）</td>
          </tr>
          <tr>
            <td>深夜終了時刻</td>
            <td>任意</td>
            <td>深夜時間帯の終了時刻（<code>HH:MM</code> 形式、デフォルト: 06:00）</td>
          </tr>
          <tr>
            <td>タイマー日中メッセージ</td>
            <td>任意</td>
            <td>2時間後の日中通知メッセージ（空欄時は通知しない）</td>
          </tr>
          <tr>
            <td>タイマー深夜メッセージ</td>
            <td>任意</td>
            <td>2時間後の深夜通知メッセージ（空欄時は通知しない）</td>
          </tr>
        </tbody>
      </table></div>

      <p>
        DISBOARD とディス速は<strong>それぞれ独立して設定</strong>できます。
        一方のサービスだけ設定して使用することも可能です。
        BUMP回数も<strong>サービスごとに独立してカウント</strong>され、
        <code>{count}</code> には実行されたサービスの累計回数が入ります。
      </p>

      <h2>動作の流れ</h2>

      <h3>BUMP検知時</h3>
      <ol class="steps">
        <li>
          <strong>BUMPを検知</strong>
          設定チャンネルで DISBOARD / ディス速の実行結果メッセージを検知
        </li>
        <li>
          <strong>履歴を記録</strong>
          実行ユーザー・実行日時・サービスをデータベースに記録し、
          サービスごとの累計BUMP回数をカウント
        </li>
        <li>
          <strong>お礼メッセージを送信</strong>
          現在時刻に応じて日中/深夜メッセージを選択し、その場のチャンネルに送信
        </li>
        <li>
          <strong>タイマーを登録</strong>
          2時間後の「BUMPの時間だよ」通知タイマーを自動登録
        </li>
      </ol>

      <h3>2時間後（タイマー通知）</h3>
      <ol class="steps">
        <li>
          <strong>バックグラウンドで監視</strong>
          1分間隔で通知時刻を過ぎたタイマーをチェック
        </li>
        <li>
          <strong>通知を送信</strong>
          時刻に応じて日中/深夜のタイマーメッセージを送信
          （メッセージ未設定の場合は送信せずタイマーのみ消化）
        </li>
      </ol>

      <h2>メッセージに使えるプレースホルダー</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>プレースホルダー</th>
            <th>置き換え内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>{user}</code></td>
            <td>BUMP実行ユーザーのメンション（タイマー通知で使用）</td>
          </tr>
          <tr>
            <td><code>{member}</code></td>
            <td>BUMP実行ユーザーの表示名</td>
          </tr>
          <tr>
            <td><code>{count}</code></td>
            <td>そのサービス（DISBOARD / ディス速）での累計BUMP回数</td>
          </tr>
          <tr>
            <td><code>{time}</code></td>
            <td>次回BUMP可能時刻（<code>&lt;t:unix:t&gt;</code> 形式）</td>
          </tr>
          <tr>
            <td><code>{usernickname}</code></td>
            <td>BUMP実行ユーザーの表示名（デフォルトメッセージで使用）</td>
          </tr>
        </tbody>
      </table></div>

      <h3>デフォルトメッセージ（DISBOARD・日中）</h3>
      <pre><code>### {usernickname}さんBUMPありがと！
表示順があがったよ～！

### BUMP回数が更新されました
{count}回目のBUMP

2時間後(&lt;t:{time}:t&gt;)にBUMP通知します。</code></pre>

      <h3>デフォルトタイマーメッセージ（DISBOARD・日中）</h3>
      <pre><code>{user} BUMPの時間だよ！
&lt;/bump:947088344167366698&gt;を実行してね！</code></pre>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/bump通知設定</div>
        <div class="cmd-desc">
          BUMP通知設定パネルを開きます。
          DISBOARD / ディス速の検知チャンネル・メッセージ・
          深夜時間帯・タイマー通知を設定できます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>BUMPチャンネルが未設定の場合は検知・通知は行われません</li>
        <li>検知チャンネルはサービスごとに1つまで設定できます</li>
        <li>BUMP回数はサービスごとに独立してカウントされます（DISBOARDとディス速で別々の回数）</li>
        <li>BUMPを実行したユーザーを特定できない場合は、メッセージは
        ユーザーなし（<code>{user}</code> は「誰か」）で送信されます</li>
        <li>タイマー通知のメッセージが空欄の場合は通知されませんが、
        タイマー自体は消化されるため重複通知はありません</li>
        <li>タイマー通知はBUMP実行チャンネル（検知チャンネル）に送信されます</li>
        <li>Botの再起動後も未通知のタイマーは復元され、通知が継続されます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
