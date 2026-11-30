<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>タイマー - Cultivate ドキュメント</title>
<meta name="description" content="タイマー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="タイマー - Cultivate ドキュメント">
<meta property="og:description" content="タイマー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\timer">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="タイマー - Cultivate ドキュメント">
<meta name="twitter:description" content="タイマー - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">タイマー - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">⏰</div>
        <h1>タイマー</h1>
        <p>指定した時間をカウントして、終了時にメンション通知</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 タイマーとは？</strong>
        指定した時間を計測し、カウントアップ（終了）時に
        実行したユーザーへ<strong>メンション通知</strong>する機能です。
        タイマーは DB に保存されるため、<strong>Bot の再起動後も
        動作し続けます</strong>。</p>
      </div>

      <h2>概要</h2>
      <ul>
        <li><code>/タイマー &lt;time&gt;</code> でタイマーを開始</li>
        <li>終了時刻になるとメンション付きで通知</li>
        <li>1秒間隔のチェックで正確に判定</li>
        <li>再起動で通知できなかった場合は復帰後に遅延通知</li>
      </ul>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/タイマー &lt;time&gt;</div>
        <div class="cmd-desc">
          時間を指定してタイマーを開始します。
          開始メッセージには時間と終了時刻が表示されます。
        </div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h2>時間の指定方法</h2>

      <h3>秒数のみ</h3>
      <p>数字だけを指定すると「秒」として扱われます。</p>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>指定例</th>
            <th>意味</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>180</code></td>
            <td>180秒（3分）</td>
          </tr>
          <tr>
            <td><code>3600</code></td>
            <td>3600秒（1時間）</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h3>〇h〇m〇s形式</h3>
      <p>
        <code>h</code> / <code>m</code> / <code>s</code> を組み合わせて
        指定できます。<code>h → m → s</code> の順で記述し、
        各単位は<strong>省略可能</strong>です。
      </p>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>指定例</th>
            <th>意味</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>1h1m1s</code></td>
            <td>1時間1分1秒（3661秒）</td>
          </tr>
          <tr>
            <td><code>1h5s</code></td>
            <td>1時間5秒（3605秒）</td>
          </tr>
          <tr>
            <td><code>5m</code></td>
            <td>5分（300秒）</td>
          </tr>
          <tr>
            <td><code>30s</code></td>
            <td>30秒</td>
          </tr>
          <tr>
            <td><code>2h</code></td>
            <td>2時間（7200秒）</td>
          </tr>
        </tbody>
      </table>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> 全角数字・全角英字も自動で
        半角に変換して解釈されます。<code>０</code> や
        <code>ａｂｃ</code> のような入力でも大丈夫です。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> 単位を混ぜた曖昧な指定
        （例: <code>1h30</code>）や <code>0</code> 以下の値、
        無効な文字列はエラーになります。
        「1以上の整数」もしくは「〇h〇m〇s形式」で指定してください。</p>
      </div>

      <h2>通知の仕組み</h2>

      <h3>カウントアップ時の通知</h3>
      <p>終了時刻になると、コマンドを実行したチャンネルに
      メンション付きで通知されます。</p>
      <pre><code>@ユーザー タイマーが終了しました！
（1h5s）</code></pre>

      <h3>正確な判定（1秒チェック）</h3>
      <ul>
        <li>1秒間隔のタスクで終了時刻を細かくチェックします</li>
        <li>終了時刻は<strong>ミリ秒精度</strong>で保持されるため、
        タイムアップより<strong>前に</strong>通知されることはありません</li>
        <li>1秒未満の端数が切り捨てられる場合も、切り捨てた分の時間を
        確実に経過したことを確認してから通知します</li>
      </ul>

      <h3>再起動後の遅延通知</h3>
      <p>
        タイマーは DB に保存されるため、Bot の再起動中に終了時刻を
        迎えた場合でもタイマーは失われません。再起動完了後に
        <strong>コマンド実行チャンネル</strong>で遅延通知が送信されます。
        その際は通知が遅れた旨も併せて表示されます。
      </p>
      <pre><code>@ユーザー タイマーが終了しました！
（1h5s）
※再起動などの影響で通知が遅れました</code></pre>
      <ul>
        <li>コマンド実行チャンネルが存在しない場合は通知されません
        （タイマー自体は消化されます）</li>
        <li>通知の送信に失敗した場合は、成功するまで再試行されます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
