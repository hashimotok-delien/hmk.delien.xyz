<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ひみつ便 - Cultivate ドキュメント</title>
<meta name="description" content="ひみつ便 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ひみつ便 - Cultivate ドキュメント">
<meta property="og:description" content="ひみつ便 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\secret-delivery">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ひみつ便 - Cultivate ドキュメント">
<meta name="twitter:description" content="ひみつ便 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ひみつ便 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">💌</div>
        <h1>ひみつ便</h1>
        <p>プロフィールパネルから、こっそりメッセージを届ける</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ひみつ便とは？</strong>
          メンバーごとの<strong>プロフィールパネル</strong>をチャンネルに設置し、
          パネルの「ひみつ便」ボタンから<strong>その本人へメッセージを送れる</strong>
          機能です。受け取ったメッセージには送信者の情報が付き、
          そのまま<strong>返信</strong>することもできます。</p>
      </div>

      <h2>概要</h2>
      <p>
        管理者が「ひみつ便設定」を作成し、
        <code>/ひみつ便パネル送信</code> で対象メンバー分のパネルを
        チャンネルへ送信します。パネルには対象者のプロフィールと
        「ひみつ便」ボタンが表示されます。
      </p>
      <p>
        ボタンを押した人はメッセージを入力して送信でき、
        届いたメッセージは<strong>DM</strong>または
        <strong>プライベートスレッド</strong>で受信者に届きます。
        受信者はその場で<strong>削除</strong>・<strong>返信</strong>ができます。
      </p>

      <h2>機能一覧</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>機能</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>パネル送信</td>
            <td>対象メンバーごとにプロフィールパネルを送信
              （TC / VC / スレッド対応）</td>
          </tr>
          <tr>
            <td>ひみつ便の送信</td>
            <td>パネルのボタンから相手へメッセージを送信</td>
          </tr>
          <tr>
            <td>メッセージ入力</td>
            <td>設定で入力Modalの表示／必須を切り替え（300文字まで）</td>
          </tr>
          <tr>
            <td>通知方法</td>
            <td>DM / スレッド / DM→スレッド（DM失敗時スレッド）を選択</td>
          </tr>
          <tr>
            <td>送信者情報</td>
            <td>表示名・ユーザー名・ID・プロフィールリンクを自動で添付</td>
          </tr>
          <tr>
            <td>削除ボタン</td>
            <td>受け取ったひみつ便をその場で削除</td>
          </tr>
          <tr>
            <td>返信ボタン</td>
            <td>受け取ったひみつ便に返信（返信の受信者には返信ボタンを出さない）</td>
          </tr>
          <tr>
            <td>プロフィール色</td>
            <td>指定ロールを所持していればそのロール色をパネルに使用（上位優先）</td>
          </tr>
          <tr>
            <td>有効/無効切替</td>
            <td>設定ごとに一時的な無効化が可能</td>
          </tr>
          <tr>
            <td>送信先の固定</td>
            <td>送信先チャンネルを固定し、コマンドの指定より優先</td>
          </tr>
          <tr>
            <td>入室時の自動送信</td>
            <td>指定したVC・カテゴリに入室したメンバーのパネルを自動送信
              （WL / BL 対応）</td>
          </tr>
          <tr>
            <td>設定数上限</td>
            <td>有効にできる設定は最大 25 件（コマンド補完の上限）</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ひみつ便の設定画面と送信パネルのプレビュー",
  "screens": [
    {
      "tab": "設定パネル",
      "channel": "ひみつ便設定",
      "embed": {
        "title": "💌 DM便",
        "fields": [
          {"name": "状態", "value": "🟢 有効"},
          {"name": "通知方法", "value": "`DM`"},
          {"name": "embedカラー", "value": "`fdef56`"},
          {"name": "色に使うロール", "value": "`なし`"},
          {"name": "ひみつ便ボタン", "value": "💌 送る / グレー<br>メッセージ入力: `任意`"},
          {"name": "削除ボタン", "value": "表示: `ON`<br>🗑️ 削除"},
          {"name": "返信ボタン", "value": "表示: `ON`<br>↩️ 返信 / メッセージ入力: `任意`"},
          {"name": "プロフィール設定", "value": "メイン設定のプロフ"},
          {"name": "📍 送信先チャンネル", "value": "未固定（コマンドで指定）"}
        ],
        "footer": "1/1"
      },
      "buttons": [
        {"label": "⚙️ 基本設定", "style": "primary"},
        {"label": "🖼️ パネル設定", "style": "primary"},
        {"label": "💌 ひみつ便ボタン", "style": "primary"},
        {"label": "🗑️ 削除ボタン"},
        {"label": "↩️ 返信ボタン"},
        {"label": "👤 プロフィール設定"},
        {"label": "📍 送信先設定"},
        {"label": "📨 自動送信設定"}
      ],
      "caption": "▲ <code>/ひみつ便設定</code> で開く設定パネル。各ボタンからModalで項目を編集します。"
    },
    {
      "tab": "送信パネル",
      "channel": "ひみつ便",
      "avatar": "💌",
      "embed": {
        "title": "DM便",
        "desc": "**ほげほげ**<br>**[プロフィールはコチラ](https://discord.com/channels/123456789012345678/234567890123456789/345678901234567890)**",
        "color": "green"
      },
      "buttons": [
        {"label": "💌 送る", "style": "green"}
      ],
      "caption": "▲ <code>/ひみつ便パネル送信</code> で設置されるパネル。ボタンからひみつ便を送信できます。"
    }
  ]
}
        </script>
      </div>

      <h2>設定項目</h2>

      <h3>基本設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>設定名</td>
            <td><code>設定1</code> など</td>
            <td>設定の管理名。パネルやメッセージにも使用されます</td>
          </tr>
          <tr>
            <td>通知方法</td>
            <td><code>DM</code></td>
            <td><code>DM</code> / <code>スレッド</code> /
              <code>DM→スレッド</code> から選択</td>
          </tr>
        </tbody>
      </table></div>

      <h3>パネル設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>embedタイトル</td>
            <td><code>{setting_name}</code></td>
            <td>パネルの見出し（プレースホルダー対応）</td>
          </tr>
          <tr>
            <td>embed説明文</td>
            <td><code>**{nickname}**</code><br>
              <code>**[プロフィールはコチラ]({profile_link})**</code></td>
            <td>パネル本文（プレースホルダー対応）</td>
          </tr>
          <tr>
            <td>embedカラー</td>
            <td><code>fdef56</code></td>
            <td>カラーコード（<code>#</code>は任意）</td>
          </tr>
          <tr>
            <td>カラーに使うロール</td>
            <td><code>なし</code></td>
            <td>対象者がロールを所持していればその色を使用。
              複数所持時は<strong>最上位ロール</strong>、
              非所持時は embedカラー</td>
          </tr>
          <tr>
            <td>サムネイルにユーザーアイコンを表示</td>
            <td><code>ON</code></td>
            <td>パネル右上に対象者のアイコンを表示</td>
          </tr>
          <tr>
            <td>パネル表示時にメンションする</td>
            <td><code>ON</code></td>
            <td>パネル送信時に対象者へメンション</td>
          </tr>
        </tbody>
      </table></div>

      <h3>ひみつ便ボタン設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>ボタン絵文字</td>
            <td><code>💌</code></td>
            <td>パネルのボタンに表示する絵文字</td>
          </tr>
          <tr>
            <td>ボタンの文字</td>
            <td><code>空欄</code></td>
            <td>空欄なら絵文字のみ表示</td>
          </tr>
          <tr>
            <td>ボタンの色</td>
            <td><code>グレー</code></td>
            <td>グレー / 青 / 緑 / 赤</td>
          </tr>
          <tr>
            <td>メッセージ入力機能</td>
            <td><code>OFF</code></td>
            <td>ONにすると押下時にメッセージ入力Modalを表示</td>
          </tr>
          <tr>
            <td>メッセージ入力を必須にする</td>
            <td><code>OFF</code></td>
            <td>入力機能がONの時のみ有効</td>
          </tr>
        </tbody>
      </table></div>

      <h3>削除ボタン設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>ボタン絵文字</td>
            <td><code>🗑️</code></td>
            <td>受け取ったひみつ便に表示する絵文字</td>
          </tr>
          <tr>
            <td>ボタンの文字</td>
            <td><code>空欄</code></td>
            <td>空欄なら絵文字のみ表示</td>
          </tr>
          <tr>
            <td>ボタンの色</td>
            <td><code>グレー</code></td>
            <td>グレー / 青 / 緑 / 赤</td>
          </tr>
          <tr>
            <td>削除ボタンを表示する</td>
            <td><code>ON</code></td>
            <td>OFFにすると削除ボタンを表示しません</td>
          </tr>
        </tbody>
      </table></div>

      <h3>返信ボタン設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>ボタン絵文字</td>
            <td><code>💌</code></td>
            <td>受け取ったひみつ便に表示する絵文字</td>
          </tr>
          <tr>
            <td>ボタンの文字</td>
            <td><code>空欄</code></td>
            <td>空欄なら絵文字のみ表示</td>
          </tr>
          <tr>
            <td>ボタンの色</td>
            <td><code>グレー</code></td>
            <td>グレー / 青 / 緑 / 赤</td>
          </tr>
          <tr>
            <td>返信ボタンを表示する</td>
            <td><code>ON</code></td>
            <td>OFFにすると返信ボタンを表示しません</td>
          </tr>
          <tr>
            <td>メッセージ入力機能</td>
            <td><code>OFF</code></td>
            <td>ONにすると返信時にModalを表示</td>
          </tr>
          <tr>
            <td>メッセージ入力を必須にする</td>
            <td><code>OFF</code></td>
            <td>入力機能がONの時のみ有効</td>
          </tr>
        </tbody>
      </table></div>

      <h3>プロフィール設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>デフォルトで使用するプロフィール設定</td>
            <td>パネルの <code>{profile_link}</code> に使うプロフィール。
              未選択の場合は<strong>メイン設定のプロフィール</strong>を使用</td>
          </tr>
        </tbody>
      </table></div>

      <h3>📍 送信先チャンネル設定</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>送信先チャンネル</td>
            <td><code>未設定</code></td>
            <td>自動送信や送信先固定で使用するチャンネル
              （TC / VC / スレッド）</td>
          </tr>
          <tr>
            <td>送信先を固定する</td>
            <td><code>OFF</code></td>
            <td>ONにすると、<code>/ひみつ便パネル送信</code> で
              別のチャンネルを指定しても
              <strong>設定したチャンネルへ送信</strong>します</td>
          </tr>
        </tbody>
      </table></div>

      <h3>📨 自動送信設定</h3>
      <p>
        指定したカテゴリ・VCにメンバーが入室したとき、
        そのメンバーのパネルを<strong>送信先チャンネルへ自動送信</strong>します。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>初期値</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>WL VC</td>
            <td><code>なし</code></td>
            <td>このVCに入室したら自動送信</td>
          </tr>
          <tr>
            <td>WL カテゴリ</td>
            <td><code>なし</code></td>
            <td>このカテゴリ内のVCに入室したら自動送信</td>
          </tr>
          <tr>
            <td>BL VC</td>
            <td><code>なし</code></td>
            <td>このVCに入室しても自動送信しない</td>
          </tr>
          <tr>
            <td>BL カテゴリ</td>
            <td><code>なし</code></td>
            <td>このカテゴリ内のVCでは自動送信しない
              （<strong>WLより優先</strong>）</td>
          </tr>
          <tr>
            <td>自動送信を有効にする</td>
            <td><code>OFF</code></td>
            <td>チェックすると入室時の自動送信が動作します</td>
          </tr>
        </tbody>
      </table></div>
      <div class="alert alert-info">
        <p><strong>判定の順番</strong><br>
          ① BL VC / BL カテゴリに一致 → 送信しない<br>
          ② WL VC / WL カテゴリに一致 → 送信する<br>
          ③ どちらにも一致しない → 送信しない</p>
        <p><strong>重複送信の防止</strong><br>
          送信したパネルの<strong>メッセージIDを記録</strong>し、
          そのパネルがまだチャンネルに残っている場合は
          <strong>送信しません</strong>。パネルが削除されると記録も消え、
          次に入室したときに再送されます。</p>
      </div>

      <h2>プレースホルダー</h2>
      <p>パネルのタイトル・説明文で使用できます。</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>変数</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>{setting_name}</code></td>
            <td>設定名</td>
          </tr>
          <tr>
            <td><code>{nickname}</code></td>
            <td>対象者のサーバー内表示名</td>
          </tr>
          <tr>
            <td><code>{profile_link}</code></td>
            <td>対象者のプロフィールメッセージへのリンク</td>
          </tr>
        </tbody>
      </table></div>

      <h2>パネルの送信</h2>
      <p>
        <code>/ひみつ便パネル送信</code> でパネルを送信します。
        設定は<strong>補完（有効な設定のみ）</strong>から選択します。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>オプション</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>設定</code>（必須）</td>
            <td>使用するひみつ便設定</td>
          </tr>
          <tr>
            <td><code>チャンネル</code></td>
            <td>送信先。未指定ならコマンドを実行したチャンネル。
              <strong>TC / VC / スレッド</strong>に送信できます。
              送信先が固定されている場合はこの指定より
              <strong>設定したチャンネルが優先</strong>されます</td>
          </tr>
          <tr>
            <td><code>所持ロール</code></td>
            <td>指定すると、そのロールを持つメンバー<strong>全員</strong>分のパネルを送信</td>
          </tr>
          <tr>
            <td><code>ユーザー</code></td>
            <td>指定すると、そのユーザーのパネルのみ送信</td>
          </tr>
        </tbody>
      </table></div>
      <p><strong>送信対象の決まり方</strong></p>
      <ul>
        <li><code>ユーザー</code> が指定されていれば、そのユーザーのみ</li>
        <li>そうでなく <code>所持ロール</code> が指定されていれば、そのロールを持つ全員</li>
        <li>どちらも未指定なら、<strong>実行者が参加しているVCのメンバー全員</strong></li>
      </ul>

      <h2>ひみつ便の受信</h2>
      <p>届くメッセージは次の2つの埋め込みで構成されます。</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>埋め込み</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1つ目</td>
            <td>タイトル: <code>{送信者名}からの{設定名}</code><br>
              説明: 入力されたメッセージ（未入力なら「未設定」）<br>
              色: 緑</td>
          </tr>
          <tr>
            <td>2つ目</td>
            <td>タイトル: <code>送信者情報</code><br>
              説明: 表示名 / 名前 / ID / プロフィールリンク<br>
              サムネイル: 送信者のアイコン</td>
          </tr>
        </tbody>
      </table></div>
      <p>受信者は以下のボタンで操作できます（設定で表示を切り替え）。</p>
      <ul>
        <li><strong>削除</strong>: 受け取ったひみつ便を削除します</li>
        <li><strong>返信</strong>: 返信を送信します。送信後は受信メッセージに
          「返信しました」と返信内容が追記され、
          <strong>そのメッセージのボタンは削除</strong>されます</li>
      </ul>

      <h2>通知方法</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>通知方法</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>DM</code></td>
            <td>受信者のDMへ送信</td>
          </tr>
          <tr>
            <td><code>スレッド</code></td>
            <td>パネルが設置されているチャンネルにプライベートスレッドを作成し、
              受信者のみを招待して送信</td>
          </tr>
          <tr>
            <td><code>DM→スレッド</code></td>
            <td>まずDMへ送信し、DMを送れない場合のみスレッドへ送信</td>
          </tr>
        </tbody>
      </table></div>

      <h2>コマンド</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>コマンド</th>
            <th>説明</th>
            <th>権限</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>/ひみつ便設定</code></td>
            <td>ひみつ便設定を管理（新規作成・編集・削除・有効/無効）</td>
            <td>管理者</td>
          </tr>
          <tr>
            <td><code>/ひみつ便パネル送信</code></td>
            <td>設定をもとにパネルを送信</td>
            <td>管理者</td>
          </tr>
        </tbody>
      </table></div>

      <h2>注意事項</h2>
      <div class="alert alert-warning">
        <ul>
          <li><strong>DM</strong> で届けるには、受信者がサーバーメンバーからのDMを
            受け取れる設定になっている必要があります。送れない場合は
            <code>DM→スレッド</code> か <code>スレッド</code> を使用してください</li>
          <li>パネルが <strong>VC内</strong> にある場合、Discordの制約により
            スレッドを作成できません。<code>DM</code> または
            <code>DM→スレッド</code> を推奨します</li>
          <li><code>スレッド</code> で届けるには、Botに
            「スレッドの作成」「スレッドでのメッセージ送信」権限が必要です</li>
          <li>返信の受信者に届くメッセージには<strong>返信ボタンが付きません</strong>
            （ひみつ便 → 返信の1往復で終了します）</li>
          <li>有効にできる設定は最大 25 件です。それ以上は
            既存の設定を無効にしてから有効にしてください</li>
          <li>自動送信は<strong>送信先チャンネルが設定されている場合のみ</strong>
            動作します。あわせて「自動送信を有効にする」に
            チェックが必要です</li>
          <li>自動送信は<strong>同一メンバー・同一設定で60秒間</strong>
            連続送信されません（VCを行き来しても連投しません）</li>
          <li>送信済みパネルのメッセージIDを記録しており、
            <strong>パネルが残っている間は再送されません</strong>。
            パネルを削除すると次回の入室時に再度送信されます</li>
          <li>自動送信の対象は<strong>メンバーのみ</strong>です（Botは対象外）</li>
          <li>パネルは<strong>対象者1人につき1メッセージ</strong>送信されます。
            ロール指定などで人数が多い場合は送信に時間がかかります</li>
        </ul>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
