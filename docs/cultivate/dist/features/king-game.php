<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>王様ゲーム - Cultivate ドキュメント</title>
<meta name="description" content="王様ゲーム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="王様ゲーム - Cultivate ドキュメント">
<meta property="og:description" content="王様ゲーム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\king-game">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="王様ゲーム - Cultivate ドキュメント">
<meta name="twitter:description" content="王様ゲーム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">王様ゲーム - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">👑</div>
        <h1>王様ゲーム</h1>
        <p>VCにいるメンバーから王様をランダム選出して遊べるゲーム</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 王様ゲームとは？</strong>
        VC に参加中のメンバーからランダムで「王様」を選出する
        ゲーム機能です。王様以外のメンバーには自動で
        「家来」の番号が振られます。</p>
      </div>

      <h2>概要</h2>
      <p>
        <code>/王様</code> を実行すると、そのサーバーの VC に
        参加中のメンバー（<a href="spectate-panel">見学・観戦</a>
        タグの付いていないメンバー）からランダムで 1 人を選び、
        王様パネルを表示します。
      </p>
      <ul>
        <li>王様はランダムに選出され、プロフィール画像付きで表示</li>
        <li>過去の王様は履歴として自動記録</li>
        <li>王様以外の対象メンバーはシャッフルして家来番号を付与</li>
        <li>ボタンは Bot の再起動後も動作（永続ビュー）</li>
        <li>1サーバーで複数の王様パネルを並行運用可能</li>
      </ul>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/王様</div>
        <div class="cmd-desc">
          VC にいる対象メンバーから王様をランダム選出し、
          王様パネルを表示します。
        </div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h2>王様パネルの表示</h2>

      <h3>王様（embed 1）</h3>
      <p>
        タイトル「王様に選ばれたのは...」に、選出されたメンバーの
        メンションとプロフィールリンク（保存済みプロフィールがある場合）、
        プロフィール画像が表示されます。
      </p>

      <h3>過去の王様（embed 2）</h3>
      <p>
        これまでに王様として選ばれたメンバーの一覧が表示されます。
        フッターには現在の対象人数に応じた
        「家来番号：1番～〇番」が表示されます
        （〇 = 対象人数 − 1）。
      </p>

      <h3>家来（embed 3）</h3>
      <p>
        「家来」ボタンを押すと表示されます。王様以外の対象メンバーが
        シャッフルされ、<code>1番：@メンバー</code> の形式で
        家来番号が振られます。
      </p>

      <h2>パネルのボタン</h2>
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
            <td>🔄 再表示</td>
            <td>現在の状態を保持したままパネルを新しいメッセージとして
            再投稿します（元のメッセージは削除）</td>
          </tr>
          <tr>
            <td>👑 王様選出</td>
            <td>現在の王様を「過去の王様」に追加して、新しい王様を
            ランダム選出します。家来リストはリセットされます</td>
          </tr>
          <tr>
            <td>🏠 家来</td>
            <td>王様以外の対象メンバー全員にランダムな家来番号を振り、
            家来リストを表示します</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h2>王様選出のルール</h2>
      <ul>
        <li>見学・観戦タグの付いていない VC 参加メンバーが対象</li>
        <li>過去に王様になったメンバーは選出対象から除外されます</li>
        <li>全員が王様経験済みになった場合は履歴をリセットし、
        全員が再度対象になります</li>
        <li>対象メンバーがいない場合はエラーメッセージを表示します</li>
      </ul>

      <h2>再起動・複数パネルについて</h2>
      <p>
        王様パネルのボタンは Bot を再起動しても
        そのまま動作します（過去に送信したパネルも有効です）。
        ゲームの状態（現在の王様・過去の王様・家来）は
        パネル自体に記録されるため、同じサーバー内で
        複数の王様パネルを同時に運用できます。
      </p>

      <h2>関連機能</h2>
      <p>
        ゲームへの参加 / 不参加の切り替えは
        <a href="spectate-panel">見学パネル</a> から行えます。
        見学・観戦タグの付いたメンバーは王様の選出対象から
        除外されます。
      </p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
