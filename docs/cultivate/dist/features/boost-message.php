<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ブーストメッセージ - Cultivate ドキュメント</title>
<meta name="description" content="ブーストメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ブーストメッセージ - Cultivate ドキュメント">
<meta property="og:description" content="ブーストメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\boost-message">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ブーストメッセージ - Cultivate ドキュメント">
<meta name="twitter:description" content="ブーストメッセージ - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ブーストメッセージ - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🚀</div>
        <h1>ブーストメッセージ</h1>
        <p>サーバーメンバーのブーストを自動でお祝い</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ブーストメッセージとは？</strong>
        サーバーメンバーが Nitro ブーストした際に、設定したチャンネルへ
        <strong>自動でメッセージを送信</strong>する機能です。
        日中と深夜で内容を切り替えられ、アイコン入りの
        カード画像を添付することもできます。</p>
      </div>

      <h2>概要</h2>
      <p>
        ブーストメッセージ機能は、メンバーがサーバーをブーストしたときに
        お祝いメッセージを自動送信します。
        設定した深夜時間帯（デフォルト: 22:00〜06:00）にブーストした場合は
        深夜用のメッセージに自動で切り替わります。
      </p>
      <ul>
        <li>送信チャンネルは1つまで設定可能（未設定時は送信なし）</li>
        <li>ブーストメッセージ / 深夜メッセージを個別に設定</li>
        <li>メッセージを空欄にすると、その時間帯は送信されません</li>
        <li>アイコン入りカード画像（PNG）の添付を ON/OFF できます</li>
        <li>ブースト中の人が追加でブーストした場合も検知して送信します</li>
        <li>サーバーのブースト数が増えた（レベルアップ）際の通知も設定できます</li>
        <li>Bot アカウントのブーストは対象外です</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ブーストメッセージ設定画面のプレビュー",
  "screens": [
    {
      "channel": "ブーストメッセージ設定",
      "avatar": "🚀",
      "embed": {
        "title": "🚀 ブーストメッセージ設定",
        "desc": "サーバーメンバーのブースト時にメッセージを送信します。",
        "fields": [
          {"name": "📌 送信チャンネル", "value": "#boost"},
          {"name": "🎉 ブーストメッセージ", "value": "```{usermention} さん、ブーストありがとう！```"},
          {"name": "🌙 深夜メッセージ", "value": "```深夜のブーストありがとう！```"},
          {"name": "🌃 深夜時間帯", "value": "22:00 〜 06:00"},
          {"name": "📈 ブースト数増加通知", "value": "🟢 ON"},
          {"name": "🎴 カード表示", "value": "🟢 ON"}
        ],
        "footer": "サンプルサーバー"
      },
      "buttons": [
        {"label": "⚙️ 基本設定", "note": "basic", "active": true},
        {"label": "🎛️ 通知・カード設定", "note": "option"}
      ],
      "notes": [
        {"key": "basic", "title": "⚙️ 基本設定", "body": "送信チャンネル（1つだけ）、ブーストメッセージ、深夜ブーストメッセージ、深夜開始時間・終了時間（<code>HH:MM</code>）を設定します。"},
        {"key": "option", "title": "🎛️ 通知・カード設定", "body": "「ブースト数増加を通知」「カード画像を送信」をチェックボックスで切り替えます。"}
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
          <code>/ブーストメッセージ設定</code>
        </li>
        <li>
          <strong>基本設定を行う</strong>
          「⚙️ 基本設定」ボタンから送信チャンネル・メッセージ・深夜時間帯を設定
        </li>
        <li>
          <strong>通知・カード設定（任意）</strong>
          「🎛️ 通知・カード設定」ボタンからブースト数増加通知とカード表示を ON/OFF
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
            <td>ブーストメッセージ</td>
            <td>任意</td>
            <td>ブーストした際のメッセージ（空欄時は送信しない）</td>
          </tr>
          <tr>
            <td>深夜メッセージ</td>
            <td>任意</td>
            <td>深夜にブーストした際のメッセージ（空欄時は送信しない）</td>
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
            <td>ブースト数増加通知</td>
            <td>任意</td>
            <td>サーバーのブースト数が増えた（レベルアップ）時に通知するか</td>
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
            <td>ブーストしたメンバーのサーバー内表示名</td>
          </tr>
          <tr>
            <td><code>{username}</code></td>
            <td>ブーストしたメンバーのユーザー名</td>
          </tr>
          <tr>
            <td><code>{usermention}</code></td>
            <td>ブーストしたメンバーへのメンション</td>
          </tr>
          <tr>
            <td><code>{guildname}</code></td>
            <td>サーバー名</td>
          </tr>
          <tr>
            <td><code>{boostcount}</code></td>
            <td>現在のサーバーのブースト数</td>
          </tr>
        </tbody>
      </table></div>

      <h2>カード画像</h2>
      <p>
        カード表示を ON にすると、ブーストしたメンバーのアイコンを丸く切り抜いて
        背景画像に合成したカード画像（840×420px）が添付されます。
        中央にアイコンと「🎉 ブーストありがとう！」+ 表示名、
        現在のブースト数が描画されます。
      </p>
      <p><picture>
  <source srcset="../assets/img/boost_card_sample.webp" type="image/webp">
  <img src="../assets/img/boost_card_sample.png" alt="ブーストカード（サンプル）" width="840" height="420" loading="lazy" decoding="async" style="max-width:100%;height:auto;border:1px solid #ccc;border-radius:8px;">
</picture></p>
      <ul>
        <li>
          背景画像は既定の素材が使われます
          （差し替えたい場合はサポートまでご相談ください）
        </li>
        <li>背景の明るさに応じてテキスト色が自動で切り替わる</li>
        <li>表示名が長い場合はカード幅に収まるよう自動で縮小</li>
        <li>ブースト数はカード下部に「現在 N ブースト」と表示</li>
      </ul>

      <h2>検知の仕組み</h2>
      <p>
        ブーストは以下の2つの仕組みで検知され、それぞれ役割が分かれています。
      </p>
      <ul>
        <li>
          <strong>ブーストシステムメッセージ（個人カード送信）</strong>:
          Discord のブースト通知メッセージを受信してブーストメッセージを送信します。
          初回ブーストだけでなく、ブースト中の人が追加でブーストした場合も
          検知してカードを送信します。
          <br>
          ※ サーバー設定の「このサーバーをブーストした人がいたら、
          メッセージを送信します。」が <strong>ON</strong> の場合のみ動作します。
        </li>
        <li>
          <strong>サーバー更新（ブースト数増加通知のみ）</strong>: サーバーの
          ブースト数が増えた（レベルアップ）場合に通知します。個人カードの
          送信は行いません。
        </li>
      </ul>
      <p>
        個人カードの送信は<strong>ブーストシステムメッセージの受信に一本化</strong>
        されているため、2つの仕組みが同時に発生してもメッセージが重複したり
        取りこぼしたりすることはありません。同一メンバーが短時間に連続で
        ブーストした場合の重複通知は、<strong>60秒間の cooldown</strong> で
        防止されます。
      </p>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/ブーストメッセージ設定</div>
        <div class="cmd-desc">
          ブーストメッセージの設定パネルを開きます。
          基本設定（チャンネル・メッセージ・深夜時間帯）と
          通知・カード設定が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>送信チャンネルが未設定の場合はメッセージは送信されません</li>
        <li>ブースト・深夜メッセージが空欄の時間帯は送信されません（カード画像も添付されません）</li>
        <li>深夜時間帯は日を跨ぐ設定（22:00〜06:00 など）にも対応しています</li>
        <li>開始時刻と終了時刻が同じ場合は深夜時間帯なしとして扱われます</li>
        <li>ブースト数を増やす際は上から「サーバーブースト」メニューから行います（本機能は検知・通知のみ行います）</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
