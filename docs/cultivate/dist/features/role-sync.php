<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ロール同期 - Cultivate ドキュメント</title>
<meta name="description" content="ロール同期 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ロール同期 - Cultivate ドキュメント">
<meta property="og:description" content="ロール同期 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\role-sync">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ロール同期 - Cultivate ドキュメント">
<meta name="twitter:description" content="ロール同期 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ロール同期 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🎭</div>
        <h1>ロール同期</h1>
        <p>連携元サーバーのロールを、連携先サーバーへ自動付与</p>
      </div>

      <div class="alert alert-info">
        <p><strong>🆕 新機能:</strong> この機能は <strong>v1.9.0</strong> で追加されました。</p>
      </div>

      <h2>概要</h2>
      <p>
        ロール同期機能は、連携元サーバー（メインサーバー）で保持しているロールを、
        連携先サーバー（サブサーバーなど）の対応するロールへ <strong>自動で付与</strong>
        する機能です。サーバー連携機能と組み合わせることで、メインサーバーのロール
        構成をそのままサブサーバーへ引き継げます。
      </p>
      <p>
        連携元サーバーでは「グループ」を作成してトークンを発行し、連携先サーバーでは
        そのトークンを使ってロールを紐づけます。以降、連携元のロールを持つメンバーが
        連携先サーバーへ参加すると、対応するロールが自動で付与されます。
      </p>

      <div class="alert alert-info">
        <p><strong>💡 ユースケース:</strong> メインサーバーで「本男」「本女」「学生」などの
        認証ロールを運用している場合、サブサーバーでも同じ意味のロールを
        自動で付与できます。</p>
      </div>

      <h2>機能詳細</h2>

      <h3>連携元サーバー（グループ管理）</h3>
      <p>
        他サーバーへ同期するロールを「グループ」単位でまとめて管理します。グループを
        作成するとトークンが発行され、このトークンを連携先サーバーの管理者へ渡します。
      </p>
      <ul>
        <li>グループごとに同期対象のロールを最大 <strong>60 個</strong> まで登録可能</li>
        <li>グループごとに有効／無効を切り替え可能</li>
        <li>トークンの再発行、グループ名の変更、削除に対応</li>
      </ul>

      <h3>連携先サーバー（リンク管理）</h3>
      <p>
        連携元サーバーのグループを「リンク」として取り込み、連携元のロールごとに
        対応させるロールを設定します。
      </p>
      <ul>
        <li>サーバー連携が成立している相手サーバーのみ指定可能</li>
        <li>連携元ロールと連携先ロールを1対1で紐づけ（最大 60 個）</li>
        <li>「優先付与ロール」を最大 <strong>40 個</strong> まで指定可能</li>
        <li>リンクごとに有効／無効を切り替え可能</li>
      </ul>

      <h3>自動同期</h3>
      <p>
        連携元のロールを持つメンバーが連携先サーバーへ参加した時点で、対応するロールを
        自動で付与します。連携先で既に持っている他のロールには影響しません。
      </p>
      <ul>
        <li>付与のみを行い、<strong>剥奪は行いません</strong></li>
        <li>変更が無いメンバーには API を実行しません</li>
        <li>既存メンバーへまとめて反映したい場合は「🔄 今すぐ同期」を使用</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ロール同期設定画面のプレビュー",
  "screens": [
    {
      "tab": "連携元グループ管理",
      "channel": "ロール同期グループ（連携元）",
      "embed": {
        "title": "🎭 ロール同期グループ（連携元）",
        "desc": "他サーバーへ同期するロールをグループ単位で管理します。<br>作成時に発行されるトークンを連携先サーバーの管理者へ渡してください。",
        "fields": [
          {"name": "#1 本館ロール連携", "value": "<strong>状態</strong>: 🟢 有効<br><strong>対象ロール</strong>: 3 / 60 個<br>・@本男<br>・@本女<br>・@ゲスト"}
        ],
        "footer": "サーバー: 123456789012345678 | 1/1"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 名前変更"},
        {"label": "🎭 対象ロール"},
        {"label": "🔑 トークン再発行"},
        {"label": "🔘 有効/無効"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/ロール同期グループ</code> で開く連携元サーバーの管理パネル。"
    },
    {
      "tab": "連携先リンク管理",
      "channel": "ロール同期リンク（連携先）",
      "avatar": "🔗",
      "embed": {
        "title": "🔗 ロール同期リンク（連携先）",
        "desc": "連携元サーバーのグループとロールを紐づけます。相互にサーバー連携が有効な相手のみ指定できます。",
        "fields": [
          {"name": "#1 本館 / 本館ロール連携", "value": "<strong>状態</strong>: 🟢 有効<br><strong>連携元グループ</strong>: `a1b2c3d4`<br><strong>紐づけ</strong>: 3 / 60 個<br><strong>優先付与</strong>: 1 / 5 個<br><strong>連携元サーバー</strong>: 参加中 ✅"}
        ],
        "footer": "サーバー: 987654321098765432 | 1/1"
      },
      "buttons": [
        {"label": "➕ 新規リンク", "style": "green"},
        {"label": "🔗 紐づけ"},
        {"label": "⭐ 優先ロール"},
        {"label": "🔘 有効/無効"},
        {"label": "🔄 今すぐ同期"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/ロール同期設定</code> で開く連携先サーバーの管理パネル。"
    }
  ]
}
        </script>
      </div>

      <h2>設定手順（連携元サーバー）</h2>

      <ol class="steps">
        <li>
          <strong>グループ管理パネルを開く</strong>
          <code>/ロール同期グループ</code> を実行（管理者専用）
        </li>
        <li>
          <strong>グループを作成</strong>
          「➕ 新規作成」でグループ名を入力し、表示された
          <strong>トークンをコピー</strong> します（再表示はできません）
        </li>
        <li>
          <strong>対象ロールを設定</strong>
          「🎭 対象ロール」で同期対象のロールを選択（最大 60 個）
        </li>
        <li>
          <strong>トークンを渡す</strong>
          コピーしたトークンを、連携先サーバーの管理者へ共有します
        </li>
      </ol>

      <div class="alert alert-warning">
        <p><strong>⚠️ サーバー連携が必須です:</strong>
        この機能は、<strong>連携元サーバーと連携先サーバーの両方</strong>で
        設定が完了して初めて動作します。まず
        <a href="server-cooperation"><code>/サーバー連携設定</code></a>
        で両サーバーの<strong>相互連携</strong>を成立させてください
        （片側だけの設定では連携は成立しません）。そのうえで、
        連携元でグループを作成してトークンを発行し、連携先でその
        <span class="tag tag-info">連携元サーバーID</span> と
        <span class="tag tag-info">グループトークン</span> を登録して
        ロールを紐づけるまで、ロールは同期されません。
        どちらのサーバーにも Cultivate の導入と、
        ロールを管理する権限が必要です。</p>
      </div>

      <h2>設定手順（連携先サーバー）</h2>

      <ol class="steps">
        <li>
          <strong>リンク管理パネルを開く</strong>
          <code>/ロール同期設定</code> を実行（管理者専用）
        </li>
        <li>
          <strong>リンクを作成</strong>
          「➕ 新規リンク」で <span class="tag tag-info">連携元サーバーID</span>
          と <span class="tag tag-info">グループトークン</span> を入力
        </li>
        <li>
          <strong>ロールを紐づけ</strong>
          「🔗 紐づけ」で連携元ロールごとに対応させるサーバーロールを選択
        </li>
        <li>
          <strong>優先付与ロールを設定（任意）</strong>
          「⭐ 優先ロール」で、付与上限に達した場合でも優先するロールを設定
        </li>
        <li>
          <strong>既存メンバーへ反映（任意）</strong>
          「🔄 今すぐ同期」で対象メンバーを一括同期
        </li>
      </ol>

      <h2>動作の流れ</h2>

      <ol class="steps">
        <li>
          <strong>メンバーが参加</strong>
          連携元サーバーのロールを持つメンバーが連携先サーバーへ参加
        </li>
        <li>
          <strong>付与ロールを判定</strong>
          保持ロールに紐づく連携先ロールを算出（優先付与ロールを優先）
        </li>
        <li>
          <strong>不足分のみ付与</strong>
          すでに保持している場合は何も行いません
        </li>
      </ol>

      <h2>コマンド</h2>

      <div class="command-block">
        <div class="cmd-name">/ロール同期グループ</div>
        <div class="cmd-desc">サーバー間ロール同期のグループを管理します（連携元用）。グループの作成・名前変更・対象ロール設定・トークン再発行・有効/無効・削除ができます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ロール同期設定</div>
        <div class="cmd-desc">他サーバーのロール同期グループとの紐づけを管理します（連携先用）。リンクの作成・ロールの紐づけ・優先付与ロール設定・有効/無効・今すぐ同期・削除ができます。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ロール同期実行 [メンバー]</div>
        <div class="cmd-desc">ロール同期を手動で実行します。メンバーを指定しない場合は全対象メンバーを同期します。</div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>上限値</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>上限</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1グループの対象ロール数</td>
            <td>60 個</td>
          </tr>
          <tr>
            <td>1リンクの紐づけ数</td>
            <td>60 個</td>
          </tr>
          <tr>
            <td>優先付与ロール数</td>
            <td>40 個</td>
          </tr>
          <tr>
            <td>1メンバーへ付与するロール数</td>
            <td>60 個</td>
          </tr>
        </tbody>
      </table></div>

      <h2>注意事項</h2>

      <div class="alert alert-warning">
        <p><strong>⚠️ 付与のみ:</strong> この機能はロールの <strong>付与のみ</strong> を行います。
        連携元でロールを外しても、連携先で付与されたロールは自動では剥奪されません。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ トークンの取り扱い:</strong> トークンは作成時にしか表示されません。
        トークンを再発行しても、すでに作成済みのリンクはそのまま動作します。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ ロール階層:</strong> Bot のロールが、付与対象のロールより上位にある
        必要があります。上位にないロールは付与できません。</p>
      </div>

      <div class="alert alert-danger">
        <p><strong>🚫 前提条件:</strong> 連携には <strong>サーバー連携</strong> が相互に
        成立している必要があります。また連携元・連携先の両方に Bot が参加している
        必要があります。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
