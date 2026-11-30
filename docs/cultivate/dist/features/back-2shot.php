<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>裏2shot - Cultivate ドキュメント</title>
<meta name="description" content="裏2shot - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="裏2shot - Cultivate ドキュメント">
<meta property="og:description" content="裏2shot - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\back-2shot">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="裏2shot - Cultivate ドキュメント">
<meta name="twitter:description" content="裏2shot - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">裏2shot - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🔒</div>
        <h1>裏2shot</h1>
        <p>性別ロールに基づいたプライベート VC を作成</p>
      </div>

      <h2>概要</h2>
      <p>
        裏2shot機能は、性別ロールに基づいてプライベートな VC（ボイスチャンネル）を作成できる機能です。
        作成者にしか見えない待機 VC が作成され、その中に入室すると、マッチング相手にだけ見える VC が現れます。
        ノック機能により、安全なコミュニケーションを実現します。
      </p>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "裏2shot設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定パネル",
      "channel": "裏2shot設定",
      "avatar": "🔒",
      "embed": {
        "title": "裏2shot設定「昼2shot」 - 保存済み",
        "color": "green",
        "fields": [
          {"name": "📝 文字列系設定", "value": "**プリセット名**：`昼2shot`<br>**パネル名**：`裏2shot 作成パネル`"},
          {"name": "パネル説明:", "value": "```[作成]ボタンを押下すると裏2shotが作成できます。```<br>**パネル色**：`#5865F2`"},
          {"name": "🎭 ロール設定", "value": "**ベースロール**<br>- @男性<br>- @女性"},
          {"name": "必須ロール", "value": "- @本メンバー"},
          {"name": "マッチングロール", "value": "- @男性<br>&nbsp;&nbsp;↳ @女性, @その他"},
          {"name": "🗂 カテゴリ指定", "value": "- 2shot (`123456789012345678`)"},
          {"name": "🔊VC設定", "value": "**初期VC名**：`🔒2shot-&(display_name)`<br>**ロールVC名**：`未設定`<br>**ロールVC名(正規表現)**：`未設定`<br>**ノックボタン名**：`ノック`"}
        ]
      },
      "select": "変更したい項目を選択してください",
      "buttons": [
        {"label": "保存", "style": "green"},
        {"label": "キャンセル", "style": "danger"}
      ],
      "caption": "▲ <code>/裏2shot 設定変更 &lt;プリセット名&gt;</code> を実行したときの設定パネル。セレクトで項目を選ぶと専用の設定画面が開きます。"
    },
    {
      "tab": "作成パネル",
      "channel": "裏2shot 作成パネル",
      "avatar": "🔒",
      "embed": {
        "title": "裏2shot 作成パネル",
        "desc": "[作成]ボタンを押下すると裏2shotが作成できます。"
      },
      "buttons": [
        {"label": "作成", "style": "green"}
      ],
      "caption": "▲ <code>/裏2shot パネル設置 &lt;プリセット名&gt;</code> でチャンネルに設置されるパネル。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>

      <h3>新規作成</h3>
      <ol class="steps">
        <li>
          <strong>プリセットを作成</strong>
          <code>/裏2shot 新規作成 &lt;プリセット名&gt;</code>
          <br>複数のパターンを作成できるので、用途に応じた名前を設定してください。
        </li>
        <li>
          <strong>設定パネルを開く</strong>
          コマンド実行後に表示されるパネルから各種設定を行います。
        </li>
      </ol>

      <h3>既存設定の変更</h3>
      <ol class="steps">
        <li>
          <strong>設定変更コマンド</strong>
          <code>/裏2shot 設定変更 &lt;プリセット名&gt;</code>
          <br>プリセット名はオートコンプリートに対応しています。
        </li>
        <li>
          <strong>パネルから設定</strong>
          表示されたパネルから各項目を変更します。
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
            <td>プリセット名変更</td>
            <td>任意</td>
            <td>コマンド使用時のプリセット名を変更</td>
          </tr>
          <tr>
            <td>ベースロール登録</td>
            <td><strong>必須</strong></td>
            <td>対象となる性別ロールなどを指定（複数可）</td>
          </tr>
          <tr>
            <td>ベース付属必須ロール</td>
            <td>任意</td>
            <td>裏2shot作成に必要な追加ロール（本メンバー等）</td>
          </tr>
          <tr>
            <td>マッチングロール設定</td>
            <td><strong>必須</strong></td>
            <td>マッチング相手のロールを指定</td>
          </tr>
          <tr>
            <td>パネル名</td>
            <td>任意</td>
            <td>埋め込みタイトル（デフォルト: 裏2shot 作成パネル）</td>
          </tr>
          <tr>
            <td>パネル説明</td>
            <td>任意</td>
            <td>埋め込み説明文</td>
          </tr>
          <tr>
            <td>パネル色</td>
            <td>任意</td>
            <td>埋め込み色（#RRGGBB形式）</td>
          </tr>
          <tr>
            <td>カテゴリ指定</td>
            <td>任意</td>
            <td>VCを作成するカテゴリ（複数可）</td>
          </tr>
          <tr>
            <td>生成VC名</td>
            <td>任意</td>
            <td>作成されるVCの名前（プレースホルダ使用可）</td>
          </tr>
          <tr>
            <td>生成VC名（ロール名）</td>
            <td>任意</td>
            <td>正規表現を使った高度なVC名設定</td>
          </tr>
          <tr>
            <td>生成VC名正規表現（ロール名）</td>
            <td>任意</td>
            <td>ロール名を正規表現でパースする設定</td>
          </tr>
        </tbody>
      </table></div>

      <h3>VC名に使えるプレースホルダ</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>プレースホルダ</th>
            <th>置き換え内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>&(name)</code></td>
            <td>作成者のユーザー名</td>
          </tr>
          <tr>
            <td><code>&(display_name)</code></td>
            <td>作成者のサーバー内表示名</td>
          </tr>
          <tr>
            <td><code>&(role_name)</code></td>
            <td>作成者の持つベースロール名</td>
          </tr>
          <tr>
            <td><code>&(数字)</code></td>
            <td>正規表現の各パーツ（高度設定）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>パネル設置</h2>
      <ol class="steps">
        <li>
          <strong>設置コマンドを実行</strong>
          <code>/裏2shot パネル設置 &lt;プリセット名&gt;</code>
        </li>
        <li>
          <strong>パネルが設置される</strong>
          実行したチャンネルに裏2shot作成パネルが設置されます。
        </li>
      </ol>

      <h2>ユーザーの使い方</h2>

      <h3>VC の作成</h3>
      <ol class="steps">
        <li>パネルの <strong>[作成]</strong> ボタンを押下</li>
        <li>自分にしか見えない裏2shot待機 VC が作成される</li>
        <li>待機 VC に入室すると、マッチング相手にだけ見える VC が現れる</li>
      </ol>

      <h3>入室方法（ノック機能）</h3>
      <ol class="steps">
        <li>入りたい裏2shot VC のインチャを開く</li>
        <li><strong>[ノック]</strong> ボタンを押下</li>
        <li>30秒間入室可能になるので、その間に VC に入室</li>
      </ol>

      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> VC名のプレースホルダを活用することで、作成者やロールに応じた動的な VC 名を設定できます。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> 正規表現を使った高度な VC 名設定は、正規表現にある程度慣れている方向けです。正規表現に関するサポートは行えない場合があります。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
