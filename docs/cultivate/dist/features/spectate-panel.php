<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>見学パネル - Cultivate ドキュメント</title>
<meta name="description" content="見学パネル - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="見学パネル - Cultivate ドキュメント">
<meta property="og:description" content="見学パネル - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\spectate-panel">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="見学パネル - Cultivate ドキュメント">
<meta name="twitter:description" content="見学パネル - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">見学パネル - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">👀</div>
        <h1>見学パネル</h1>
        <p>表示名に「見学」「観戦」タグを付けて参加状態を切り替え</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 見学パネルとは？</strong>
        <a href="king-game">王様ゲーム</a> への参加 / 不参加を
        自分のニックネームの先頭に付けるタグで切り替えられるようにする
        パネルです。「見学」「観戦」タグが付いたメンバーは
        王様の選出対象から除外されます。</p>
      </div>

      <h2>概要</h2>
      <p>
        <code>/見学パネル</code> を実行すると、以下のボタンを持つ
        パネルが表示されます。
      </p>
      <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>🟢 見学</td>
            <td>表示名の先頭に「見学」を付けます。
            既に「見学」が付いている場合は変更しません。
            「観戦」が付いている場合は除去して「見学」に置き換えます</td>
          </tr>
          <tr>
            <td>🔵 観戦</td>
            <td>表示名の先頭に「観戦」を付けます。
            既に「観戦」が付いている場合は変更しません。
            「見学」が付いている場合は除去して「観戦」に置き換えます</td>
          </tr>
          <tr>
            <td>⚪ リセット</td>
            <td>「見学」「観戦」タグを表示名から削除します。
            タグが付いていない場合は何も変更しません</td>
          </tr>
          <tr>
            <td>🔴 閉じる</td>
            <td>パネルのメッセージ自体を削除します</td>
          </tr>
        </tbody>
      </table>
      </div>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/見学パネル</div>
        <div class="cmd-desc">
          見学・観戦タグを切り替えるパネルを表示します。
          実行したチャンネルにパネルが設置されます。
        </div>
        <div class="cmd-meta"><span class="tag tag-user">ユーザー用</span></div>
      </div>

      <h2>タグの動作詳細</h2>
      <h3>タグの付き方</h3>
      <ul>
        <li>タグはニックネーム（表示名）の<strong>先頭</strong>に付きます
        （例: <code>見学たろう</code>）</li>
        <li>ニックネームを設定していない場合も、サーバーニックネームとして
        タグ付きの名前が設定されます</li>
        <li>タグの付け替え時は、別のタグが先頭以外に含まれている場合も
        自動で除去されます</li>
      </ul>

      <h3>リセット時の挙動</h3>
      <ul>
        <li>タグを除去した結果が元のユーザー名と一致する場合は、
        サーバーニックネームを解除します（元の名前を復元）</li>
        <li>タグが付いていない状態でリセットを押しても
        エラーにはならず、その旨が通知されます</li>
      </ul>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> タグの付け外しには
        <strong>ニックネームの変更権限</strong>が必要です。
        Bot に権限がない場合や、変更回数制限（レート制限）に
        達した場合はエラーメッセージが表示されます。</p>
      </div>

      <h2>再起動について</h2>
      <p>
        パネルのボタンは Bot を再起動しても動作します。
        過去に設置したパネルをそのまま使い続けることができます。
      </p>

      <h2>関連機能</h2>
      <p>
        タグを付けたメンバーは
        <a href="king-game">王様ゲーム</a> の選出対象から除外されます。
        ゲームを遊びたいときは「リセット」でタグを外してください。
      </p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
