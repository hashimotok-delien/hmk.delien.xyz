<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>プロフテンプレートチェック - Cultivate ドキュメント</title>
<meta name="description" content="プロフテンプレートチェック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="プロフテンプレートチェック - Cultivate ドキュメント">
<meta property="og:description" content="プロフテンプレートチェック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\profile-template-check">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="プロフテンプレートチェック - Cultivate ドキュメント">
<meta name="twitter:description" content="プロフテンプレートチェック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">プロフテンプレートチェック - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📝</div>
        <h1>プロフテンプレートチェック</h1>
        <p>メッセージが定型フォーマットに沿っているかを自動検証</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 テンプレートチェックとは？</strong>
        ユーザーが送信したメッセージがあらかじめ定義された
        <strong>テンプレート（定型フォーマット）</strong>に従っているかを
        自動検証するシステムです。結果に応じてロールの付与・剥奪を
        自動実行できます。</p>
      </div>

      <h2>概要</h2>
      <p>
        テンプレートチェック機能は、指定された形式でメッセージを書いた
        メンバーを自動で判定し、<strong>ロールの付与・剥奪</strong>を
        行います。例えば「自己紹介テンプレート」を設定しておけば、
        必須項目をすべて埋めたメンバーに自動でロールを付与できます。
      </p>

      <h2>ユースケース</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>シナリオ</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>自己紹介テンプレ</td>
            <td>決められた項目（名前・趣味・ひとこと等）をすべて埋めた
            メンバーにロールを付与</td>
          </tr>
          <tr>
            <td>チケット形式</td>
            <td>報告フォーマットに沿っているかをチェックし、
            違反時は注意ロールを付与</td>
          </tr>
          <tr>
            <td>申請フォーム</td>
            <td>必須項目の漏れを自動検出、完了者に承認ロールを付与</td>
          </tr>
          <tr>
            <td>定時チェック</td>
            <td>タイマー機能を使い、定期的にメンバーのメッセージを検証</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "テンプレートチェック設定画面のプレビュー",
  "screens": [
    {
      "tab": "設定一覧",
      "channel": "テンプレチェック設定",
      "embed": {
        "title": "📋 自己紹介テンプレ",
        "desc": "ID: `1`",
        "fields": [
          {"name": "🔘 状態", "value": "✅"},
          {"name": "📋 プロフ設定", "value": "1個"}
        ],
        "footer": "サーバー: 123456789012345678 | 1/1"
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/プロフィールv2設定</code> →「🔍 テンプレチェック」で開く設定一覧。"
    },
    {
      "tab": "設定編集（基本設定タブ）",
      "channel": "テンプレチェック設定",
      "embed": {
        "title": "📋 基本設定 - 自己紹介テンプレ",
        "fields": [
          {"name": "🔘 状態", "value": "✅ 有効"},
          {"name": "📝 テンプレート", "value": "<code>名前<br>&amp;{required}<br>趣味<br>&amp;{required}<br>ひとこと<br>&amp;{required}</code>"},
          {"name": "🎭 合格付与ロール", "value": "@自己紹介済み"},
          {"name": "🎭 合格剥奪ロール", "value": "<code>未設定</code>"}
        ]
      },
      "buttons": [
        {"label": "📋 基本設定", "style": "primary"},
        {"label": "📋 プロフ設定"},
        {"label": "📋 項目設定"},
        {"label": "🟢 有効にする", "style": "green"},
        {"label": "⚙️ 基本設定", "style": "primary"},
        {"label": "🎭 ロール制御", "style": "primary"},
        {"label": "🔔 通知設定", "style": "primary"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🔙 戻る"}
      ],
      "caption": "▲ 編集画面は「📋 基本設定」「📋 プロフ設定」「📋 項目設定」の3タブ構成です。"
    }
  ]
}
        </script>
      </div>

      <h2>設定の開き方</h2>

      <h3>スラッシュコマンド</h3>
      <p>管理者権限を持つメンバーは以下のコマンドを実行します：</p>
      <pre><code>/プロフィールv2設定</code></pre>
      <p>
        表示されたメニューから「🔍 テンプレチェック」ボタンを
        クリックすると、テンプレートチェック設定の一覧が表示されます。
      </p>

      <h3>オーナーパネル</h3>
      <p>サーバー管理者はオーナーパネルからも設定できます：</p>
      <ol class="steps">
        <li>オーナーパネルを開く</li>
        <li>「プロフィール設定」ボタンをクリック</li>
        <li>「テンプレチェック」セクションの「設定」ボタンをクリック</li>
      </ol>

      <h2>テンプレートの記法</h2>
      <p>
        テンプレートは、検証したい <strong>項目名</strong> と
        <strong>制御構文</strong> で構成されます。
      </p>

      <h3>基本構造</h3>
      <pre><code>名前
&amp;{required}
趣味
&amp;{required}
ひとこと
&amp;{required}</code></pre>
      <p>上記の場合、以下のチェックが行われます：</p>
      <ul>
        <li>「名前」「趣味」「ひとこと」の
        <strong>3項目がすべて存在すること</strong></li>
        <li>各項目に <strong>内容が記入されていること</strong>
        （<code>&amp;{required}</code>）</li>
        <li>項目の <strong>順番</strong> がテンプレート通りであること</li>
      </ul>

      <h3>制御構文一覧</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>制御構文</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>&amp;{required}</code></td>
            <td>その項目の記入が必須</td>
          </tr>
          <tr>
            <td><code>&amp;{min=N}</code></td>
            <td>最小 N 文字以上の記入が必要</td>
          </tr>
          <tr>
            <td><code>&amp;{max=N}</code></td>
            <td>最大 N 文字以内</td>
          </tr>
          <tr>
            <td><code>&amp;{min=N,max=M}</code></td>
            <td>N 文字以上 M 文字以内</td>
          </tr>
          <tr>
            <td><code>&amp;{regex=/パターン/}</code></td>
            <td>正規表現にマッチする必要がある</td>
          </tr>
          <tr>
            <td><code>&amp;{option}</code></td>
            <td>項目の記入は任意（存在すればチェック）</td>
          </tr>
          <tr>
            <td><code>&amp;{no_empty_line}</code></td>
            <td>項目内に空行があるとエラー</td>
          </tr>
          <tr>
            <td><code>&amp;{line}</code></td>
            <td>項目ブロック間に区切り（最低1行）を強制</td>
          </tr>
        </tbody>
      </table></div>

      <h3>記入例</h3>
      <pre><code>名前
&amp;{required}
年齢
&amp;{required,min=1,max=3}
誕生日
&amp;{required,regex=/(\d{4})年(\d{1,2})月(\d{1,2})日/}
趣味
&amp;{option}
ひとこと
&amp;{required}</code></pre>
      <p>このテンプレートの場合：</p>
      <ul>
        <li><strong>名前</strong>: 記入必須</li>
        <li><strong>年齢</strong>: 記入必須、1〜3文字</li>
        <li><strong>誕生日</strong>: 記入必須、
        <code>2026年7月18日</code> のような形式にマッチ</li>
        <li><strong>趣味</strong>: 任意（書いても書かなくてもOK）</li>
        <li><strong>ひとこと</strong>: 記入必須</li>
      </ul>

      <h3>空行制御（<code>&amp;{no_empty_line}</code>）</h3>
      <p>
        項目内に空行が含まれているとエラーにする制御です。
        名前や年齢のように <strong>1行で完結すべき項目</strong>
        に使います。
      </p>
      <pre><code>【名前】&amp;{no_empty_line}
【年齢】&amp;{no_empty_line}
【詳細】</code></pre>
      <p><strong>✅ 合格例：</strong></p>
      <pre><code>【名前】John
【年齢】25
【詳細】
Hello! I'm John.
I like programming.</code></pre>
      <p><strong>❌ 不合格例（名前の後に空行がある）：</strong></p>
      <pre><code>【名前】John

【年齢】25
【詳細】
Hello! I'm John.
I like programming.</code></pre>
      <p><strong>❌ 不合格例（年齢の行の後ろに空行がある）：</strong></p>
      <pre><code>【名前】John
【年齢】25

【詳細】
Hello! I'm John.</code></pre>

      <h3>行間制御（<code>&amp;{line}</code>）</h3>
      <p>
        <code>&amp;{line}</code> は<strong>項目間の制御行</strong>として使い、
        前後の項目ブロックの間に<strong>最低1行の区切り</strong>
        （空行・装飾線・区切り線など）があることを強制します。
        装飾線の前後に空行があっても問題ありません。
      </p>
      <pre><code>【名前】
【年齢】
&amp;{line}
【自己紹介】</code></pre>
      <p><strong>✅ OK（空行で区切る）：</strong></p>
      <pre><code>【名前】けい
【年齢】23

【自己紹介】
よろしく！</code></pre>
      <p><strong>✅ OK（区切り線で区切る）：</strong></p>
      <pre><code>【名前】けい
【年齢】23
----------
【自己紹介】
よろしく！</code></pre>
      <p><strong>❌ NG（区切りなし）：</strong></p>
      <pre><code>【名前】けい
【年齢】23
【自己紹介】
よろしく！</code></pre>
      <p><strong>✅ OK（装飾区切り線＋空行）：</strong></p>
      <pre><code>【名前】けい
【年齢】23

----------

【自己紹介】
よろしく！</code></pre>

      <h2>設定項目一覧</h2>

      <h3>基本設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>有効/無効</td>
            <td>テンプレートチェックのON/OFF</td>
          </tr>
          <tr>
            <td>名前</td>
            <td>設定の名前（管理用）</td>
          </tr>
          <tr>
            <td>テンプレート</td>
            <td>チェックに使用するテンプレート本文</td>
          </tr>
          <tr>
            <td>プロフィール設定</td>
            <td>チェックに関連付けるプロフィールv2設定（紐付けは任意）。
            紐付けたプロフ設定のチャンネルへ投稿されたメッセージは、
            <strong>その設定だけで評価</strong>されます</td>
          </tr>
        </tbody>
      </table></div>

      <h3>ロール設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>合格付与ロール</td>
            <td>テンプレートに適合したメンバーに付与するロール</td>
          </tr>
          <tr>
            <td>合格剥奪ロール</td>
            <td>テンプレートに適合したメンバーから剥奪するロール</td>
          </tr>
          <tr>
            <td>違反ロール</td>
            <td>テンプレートに適合しなかったメンバーに付与するロール</td>
          </tr>
          <tr>
            <td>対象ロール</td>
            <td>このロールを持つメンバーのみチェック対象にする
            （省略時は全員）</td>
          </tr>
          <tr>
            <td>非対象ロール</td>
            <td>このロールを持つメンバーをチェック対象から除外する</td>
          </tr>
        </tbody>
      </table></div>

      <div class="alert alert-warning">
        <p><strong>⚠️ ロールを付与・剥奪できない場合</strong>
        次の場合はロール操作ができず、<strong>Bot のログに記録</strong>
        されます（他のロールの処理は続行されます）。</p>
        <ul>
          <li>Bot の最上位ロールより<strong>上</strong>にあるロール
          （Discord の権限上、付与・剥奪できません）</li>
          <li>サーバーから<strong>削除済み</strong>のロールが設定されている</li>
        </ul>
        <p>ログの目印:
        <code>テンプレチェック: ロール付与に失敗</code> /
        <code>テンプレチェック: ロールが見つかりません</code></p>
      </div>

      <h3>通知設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>通知方法</td>
            <td>違反時の通知方法
            （なし / スレッド作成 / DM / DM→スレッドフォールバック）</td>
          </tr>
          <tr>
            <td>ログメッセージ</td>
            <td>通知時に表示するカスタムメッセージ
            （プレースホルダー使用可能）</td>
          </tr>
        </tbody>
      </table></div>

      <h3>タイマー設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>開始時刻</td>
            <td>タイマーチェックの開始時間（時:分）</td>
          </tr>
          <tr>
            <td>チェック間隔</td>
            <td>チェックを繰り返す間隔（時間単位）。
            未設定の場合は1回のみ</td>
          </tr>
        </tbody>
      </table></div>

      <h2>検証ルール</h2>
      <p>テンプレートチェックエンジンは以下のルールで検証を行います：</p>

      <h3>1. 項目の存在チェック</h3>
      <p>
        テンプレートに書かれた項目名がメッセージ内に存在するか確認します。
        項目名は行頭にあるものとして検出されます。
      </p>

      <h3>2. 順番チェック</h3>
      <p>
        項目はテンプレートに書かれた順番通りに並んでいる必要があります。
        順番が異なる場合はエラーとなります。
      </p>

      <h3>3. 記入内容チェック</h3>
      <p>
        各項目の右側に続く内容と、次の項目までのブロックを内容として抽出し、
        <code>&amp;{required}</code> や <code>&amp;{min=N}</code> などの
        制約に従って検証します。
      </p>

      <h3>4. 空行チェック</h3>
      <p>
        <code>&amp;{no_empty_line}</code> が設定された項目では、
        次の項目までの間に空行が含まれていないか検証します。
        空行がある場合はエラーとなります。
        これは名前や年齢など <strong>1行で完結すべき項目</strong>
        に空行が入るのを防ぎます。
      </p>

      <h3>5. 行間チェック</h3>
      <p>
        <code>&amp;{line}</code> がテンプレートの項目間に書かれている場合、
        実際のメッセージでその2つの項目の間に
        <strong>最低1行</strong>あるか検証します。
        空行・区切り線・装飾線（カスタム絵文字を使ったラインなど）
        いずれでも構いません。
        <strong>0行（密着）のみエラー</strong>となり、複数行あっても許容されます。
      </p>

      <h3>6. 複数設定の評価</h3>
      <p>
        複数のテンプレート設定が有効な場合、すべての設定でチェックを実行し、
        最もマッチ率の高い結果を採用します。同率の場合はエラーが少ない方が
        優先されます。
      </p>
      <p>
        複数設定が同じチャンネルで有効な場合、<strong>合格時のロール操作は
        採用した1設定のみ</strong>行います（A合格/B合格ロールの二重付与を防ぐ）。
        一方、採用しなかった設定が<strong>不合格</strong>だった場合は、
        その設定の「違反ロールの付与／合格ロールの剥奪」を行います。
        これにより、Aプロフ合格／Bプロフ合格のようなロールを
        設定ごとに正しく制御できます（通知は採用した設定のみ）。
      </p>
      <p>
        また「プロフィール設定」タブでプロフ設定を紐付けている場合、
        そのプロフィール設定のチャンネルへ投稿されたメッセージは、
        <strong>紐付いた設定のみ</strong>で評価されます
        （別チャンネル用の設定が採用されてロールが付与されない問題を防ぎます）。
      </p>
      <p>
        タイマーによる定期チェックでは、メンバーごとの
        <strong>最新のプロフ1件</strong>を対象に判定します。
        複数のプロフが走査されて結果が上書きされることはありません。
      </p>

      <h2>処理フロー</h2>
      <ol class="steps">
        <li>メンバーがメッセージを送信</li>
        <li>サーバーの全テンプレート設定を検索</li>
        <li>ロールフィルター（対象/非対象ロール）で対象者を絞り込み</li>
        <li>各設定のテンプレートを使ってメッセージ内容を検証</li>
        <li>最もマッチ率の高い結果を選択</li>
        <li>判定に応じてロールを付与/剥奪
        （合格は採用設定のみ、不合格は各設定の判定で実施）</li>
        <li>違反時は設定に応じて通知（スレッド/DM）</li>
        <li>合格時は違反スレッドを削除、
        プロフメッセージ削除時もスレッドを削除</li>
        <li>タイマー設定がある場合は指定間隔で定期チェックを実行</li>
      </ol>

      <h2>プロフ審査との連携</h2>
      <p>
        プロフ審査とテンプレートチェックの両方が有効になっているチャンネルでは、
        テンプレートチェックに<strong>合格したメッセージのみプロフ審査が開始</strong>されます。
        テンプレートに沿っていないメッセージは審査対象になりません。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>条件</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>テンプレートチェック合格</td>
            <td>プロフ審査が開始される（転送・スレッド作成・投票受付）</td>
          </tr>
          <tr>
            <td>テンプレートチェック不合格</td>
            <td>プロフ審査は開始されない</td>
          </tr>
          <tr>
            <td>テンプレートチェック未設定（有効でない）</td>
            <td>従来どおり、投稿されたメッセージがそのまま審査対象</td>
          </tr>
        </tbody>
      </table></div>
      <p>
        詳細は<a href="profile-judging">プロフ審査機能</a>の
        「テンプレートチェックとの連携」も参照してください。
      </p>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong> テンプレートチェックは
        メッセージの内容のみを検証します。添付ファイルや埋め込みコンテンツは
        チェック対象外です。また、Bot のメッセージはチェック対象外です。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
