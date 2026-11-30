<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>自動リアクション - Cultivate ドキュメント</title>
<meta name="description" content="自動リアクション - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="自動リアクション - Cultivate ドキュメント">
<meta property="og:description" content="自動リアクション - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\auto-reaction">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="自動リアクション - Cultivate ドキュメント">
<meta name="twitter:description" content="自動リアクション - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">自動リアクション - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">😊</div>
        <h1>自動リアクション機能</h1>
        <p>メッセージ投稿時に自動でリアクションを追加</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 自動リアクションとは？</strong>
        指定したチャンネルにメッセージが投稿された際に、
        <strong>自動で特定の絵文字リアクションを追加</strong>する機能です。
        コミュニケーションの活性化や特定のメッセージへの注意喚起などに
        活用できます。</p>
      </div>

      <h2>概要</h2>
      <p>
        自動リアクション機能は、設定したチャンネルにメッセージが投稿されると
        自動で絵文字リアクションを付与します。
        チャンネルごとに最大 <strong>20個</strong> の絵文字を設定でき、
        設定パネルから現在の設定確認・設定解除・
        既存メッセージへの再付与を行うことができます。
      </p>
      <ul>
        <li>設定はチャンネル単位で管理（コマンドを実行したチャンネルが対象）</li>
        <li>最大20個の絵文字を順番に登録可能</li>
        <li>設定パネルから現在の登録絵文字をいつでも確認可能</li>
        <li>設定解除・既存メッセージへの再付与はパネルのボタンからワンクリック</li>
        <li>Bot のメッセージには自動リアクションを付与しません</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "自動リアクション設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定パネル",
      "channel": "自動リアクション設定",
      "embed": {
        "title": "⚙️ 自動リアクション設定",
        "desc": "対象チャンネル: #general<br><br><strong>登録絵文字</strong><br>- 👍<br>- 👎<br><br><strong>メッセージ内に絵文字がある場合のみ付与</strong>: 無効",
        "footer": "Cultivate"
      },
      "buttons": [
        {"label": "🗑️ 設定解除", "style": "danger"},
        {"label": "➕ 再付与", "style": "primary"}
      ],
      "caption": "▲ 引数なしで <code>/自動リアクション設定</code> を実行したときの設定パネル。"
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
          <code>/自動リアクション設定</code>
        </li>
        <li>
          <strong>現在の設定を確認</strong>
          対象チャンネルと登録済みの絵文字一覧がパネルに表示されます
        </li>
        <li>
          <strong>操作する</strong>
          「🗑️ 設定解除」で設定を解除、「➕ 再付与」で既存メッセージに
          現在の設定でリアクションを付与できます
        </li>
      </ol>

      <h3>絵文字を登録する</h3>
      <ol class="steps">
        <li>
          <strong>コマンドを実行</strong>
          <code>/自動リアクション設定</code> の
          <code>emoji1</code>〜<code>emoji20</code> に付与したい絵文字を指定
        </li>
        <li>
          <strong>既存メッセージにも付与する場合（任意）</strong>
          <code>all_reaction</code> を <code>True</code> にすると、
          チャンネル内の既存メッセージ（最大200件）にも一括付与します
        </li>
      </ol>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/自動リアクション設定</div>
        <div class="cmd-desc">
          自動リアクションの設定を行います。
          絵文字を指定せずに実行すると設定パネルが表示され、
          現在の設定確認・設定解除・再付与が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h3>引数</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>引数</th>
            <th>必須</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>all_reaction</code></td>
            <td>任意</td>
            <td>True にすると既存メッセージ（最大200件）にも一括付与します（デフォルト: False）</td>
          </tr>
          <tr>
            <td><code>emoji1</code>〜<code>emoji20</code></td>
            <td>任意</td>
            <td>付与する絵文字（最大20個）。すべて未指定で実行すると設定パネルを表示します</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定パネルのボタン</h2>

      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>🗑️ 設定解除</td>
            <td>そのチャンネルの自動リアクション設定を解除します</td>
          </tr>
          <tr>
            <td>➕ 再付与</td>
            <td>リアクションが付いていない既存メッセージ（最大200件）に、
                現在の設定でリアクションを付与します</td>
          </tr>
        </tbody>
      </table></div>

      <h3>再付与の仕様</h3>
      <ul>
        <li>対象はコマンドを実行したチャンネルの既存メッセージ（最大200件）</li>
        <li>設定済みの絵文字が1つも付いていないメッセージにのみ付与します</li>
        <li>Bot のメッセージはスキップします</li>
        <li>レート制限対策のため、10件ごとに少し待機しながら処理します</li>
        <li>実行中はボタンの多重実行を防止します</li>
      </ul>

      <div class="alert alert-info">
        <p><strong>💡 活用例:</strong> 提案チャンネルで 👍/👎 リアクションを自動追加、質問チャンネルで ❓ リアクションを追加するなど。</p>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>設定はチャンネルごとに個別です。他のチャンネルには影響しません</li>
        <li>絵文字を再登録すると、以前の設定は上書きされます</li>
        <li>設定解除はパネルの「🗑️ 設定解除」ボタンから行えます（コマンドの引数なし実行では解除されません）</li>
        <li>Bot のメッセージには自動付与されません</li>
        <li>既存メッセージへの一括付与には、Bot に「リアクションの追加」権限が必要です</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
