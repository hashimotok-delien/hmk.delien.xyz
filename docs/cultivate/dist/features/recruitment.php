<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>裏募集 - Cultivate ドキュメント</title>
<meta name="description" content="裏募集 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="裏募集 - Cultivate ドキュメント">
<meta property="og:description" content="裏募集 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\recruitment">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="裏募集 - Cultivate ドキュメント">
<meta name="twitter:description" content="裏募集 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">裏募集 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🔱</div>
        <h1>裏募集</h1>
        <p>募集パネルから投稿・立候補・通知までをまとめて管理</p>
      </div>

      <div class="alert alert-info">
        <p><strong>🆕 新機能:</strong> この機能は <strong>v1.9.0</strong> で追加されました。</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 裏募集とは？</strong>
        サーバー内に<strong>募集パネル</strong>を設置し、メンバーが
        <strong>募集の投稿・編集・削除</strong>と
        <strong>立候補・辞退</strong>を行えるようにする機能です。
        立候補があったことは、あらかじめ登録した
        <strong>通知対象</strong>へ DM またはスレッドで自動通知されます。</p>
      </div>

      <h2>コマンド一覧</h2>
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
            <td><code>/裏募集設定</code></td>
            <td>募集プリセット（募集文・対象ロール・通知先）を管理します</td>
            <td>管理者</td>
          </tr>
          <tr>
            <td><code>/裏募集パネル設定</code></td>
            <td>パネルプリセット（パネル本文・使用する募集設定）を管理し、チャンネルへ設置します</td>
            <td>管理者</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "裏募集の設定画面のプレビュー",
  "screens": [
    {
      "tab": "プリセット一覧",
      "channel": "裏募集設定",
      "embed": {
        "title": "🔞 裏募集設定 プリセット一覧",
        "desc": "登録済みの募集プリセットをページ送りで表示します。",
        "fields": [
          {"name": "1. 春の裏募集", "value": "通知対象 3件 / 立候補 1件"}
        ],
        "footer": "Cultivate"
      },
      "buttons": [
        {"label": "✏️ 編集", "style": "primary"},
        {"label": "📋 新規作成", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"},
        {"label": "❌ 閉じる"}
      ],
      "caption": "▲ <code>/裏募集設定</code> のプリセット一覧画面。"
    },
    {
      "tab": "募集設定の編集",
      "channel": "裏募集設定",
      "embed": {
        "title": "🔞 春の裏募集",
        "fields": [
          {"name": "基本設定", "value": "通知方式: DM→スレッド"},
          {"name": "ロール登録", "value": "性別ロール 2件 / 必須ロール 1件"},
          {"name": "通知メンション設定", "value": "深夜 0:00〜7:00"}
        ],
        "footer": "Cultivate"
      },
      "buttons": [
        {"label": "📝 基本設定", "note": "basic", "active": true},
        {"label": "🎭 ロール登録", "note": "role"},
        {"label": "🔔 通知対象設定", "note": "notify"},
        {"label": "🌙 通知メンション設定", "note": "mention"},
        {"label": "↩️ 戻る"},
        {"label": "💾 保存", "style": "green"}
      ],
      "notes": [
        {"key": "basic", "title": "📝 基本設定", "body": "通知方式や選択式募集・匿名募集などのオプションを設定します。"},
        {"key": "role", "title": "🎭 ロール登録", "body": "性別ロール、投稿者必須ロール、立候補必須ロールを登録します。"},
        {"key": "notify", "title": "🔔 通知対象設定", "body": "対象ラベル・性別ロール・対象ロール・投稿チャンネルを1件ずつ登録します。"},
        {"key": "mention", "title": "🌙 通知メンション設定", "body": "日中／深夜のメンションロールと、深夜とみなす時間帯を設定します。"}
      ],
      "caption": "▲ 募集プリセットの編集画面。<strong>保存</strong> を押すまで DB には反映されません。"
    }
  ]
}
        </script>
      </div>

      <h2>機能詳細</h2>

      <h3>裏募集設定（募集プリセット）</h3>
      <p>
        募集の内容と通知先をまとめた「募集プリセット」を管理します。
        コマンドを実行するとプリセット一覧がページ送りで表示され、
        各ページから <strong>新規作成 / 編集 / 削除 / 閉じる</strong> を
        操作できます。
      </p>
      <p>
        編集画面では、下のボタンから各項目を設定し、
        <strong>保存</strong> を押したタイミングで反映されます
        （保存するまでプレビューのみが更新されます）。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>🎭 ロール登録</td>
            <td>
              性別ロール（募集の宛先グループ）、投稿者必須ロール、
              立候補必須ロールを登録します。必須ロールは
              「いずれか所持」または「全所持必須」を選べます。
            </td>
          </tr>
          <tr>
            <td>🔔 通知対象設定</td>
            <td>
              対象ラベル・性別ロール・対象ロール・募集投稿チャンネルを
              1件ずつ登録します。立候補はここで登録した宛先へ通知されます。
            </td>
          </tr>
          <tr>
            <td>🌙 通知メンション設定</td>
            <td>
              日中／深夜それぞれの通知メンションロールと、
              深夜とみなす時間帯（初期値 0:00〜7:00）を設定します。
            </td>
          </tr>
        </tbody>
      </table></div>

      <h3>裏募集パネル設定（パネルプリセット）</h3>
      <p>
        募集パネルの見た目と、使用する募集プリセットをまとめた
        「パネルプリセット」を管理します。一覧から
        <strong>新規作成 / 編集 / 削除 / 閉じる</strong> を操作でき、
        編集画面の <strong>設置</strong> からチャンネルへパネルを投稿します。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>📝 基本設定</td>
            <td>
              パネル色・通知方式（DM / スレッド / DM→スレッド）・
              オプション（選択式募集・匿名募集・複数立候補禁止・
              アピール文必須・複数宛先可）を設定します。
              選択式募集を有効にすると投稿者が投稿先（通知対象）を選べ、
              無効の場合は登録した通知対象すべてへ投稿されます。
            </td>
          </tr>
          <tr>
            <td>📄 募集・立候補設定</td>
            <td>
              パネル本文、募集文テンプレートと募集色、
              立候補文テンプレートと立候補色を設定します。
              色が未設定の場合は性別ロールの色を使用します。
            </td>
          </tr>
          <tr>
            <td>🔗 裏募集設定</td>
            <td>
              このパネルで使用する募集プリセットを選択します
              （複数選択でき、解除で外せます）。
            </td>
          </tr>
          <tr>
            <td>📍 設置状態</td>
            <td>
              設置済みチャンネルと投稿中の募集件数を表示します。
            </td>
          </tr>
        </tbody>
      </table></div>

      <h3>募集の投稿と立候補</h3>
      <p>
        設置したパネルの <strong>投稿 / 編集 / 削除</strong> ボタンで
        募集を管理します。同じパネルからの投稿は1件までです。
      </p>
      <ul>
        <li>投稿された募集の <strong>立候補</strong> ボタンから立候補できます</li>
        <li>アピール文必須の設定では、立候補時にアピール文の入力が必要です</li>
        <li><strong>辞退</strong> ボタンは立候補した本人のみ操作できます</li>
        <li>複数立候補禁止の設定では、2件目以降の立候補はできません</li>
        <li>立候補は通知対象へ DM / スレッド / DM→スレッド で通知されます</li>
      </ul>

      <h2>プリセット上限</h2>
      <p>
        作成できるプリセット数はサーバーのプレミアム状態で変わります。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>種類</th>
            <th>無料</th>
            <th>プレミアム</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>裏募集設定（募集プリセット）</td>
            <td>5</td>
            <td>20</td>
          </tr>
          <tr>
            <td>裏募集パネル設定（パネルプリセット）</td>
            <td>3</td>
            <td>10</td>
          </tr>
        </tbody>
      </table></div>

      <h2>注意事項</h2>

      <div class="alert alert-warning">
        <p><strong>⚠️ DM 通知:</strong> DM で通知する場合、通知対象のユーザーが
        DM を受信できる設定になっている必要があります。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ スレッド通知:</strong> スレッド通知は、募集投稿チャンネルに
        スレッドを作成できる権限（スレッド作成）が必要です。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ ロールの並び:</strong> Bot のロールは、通知メンションで
        使用するロールより上位に配置してください。下位の場合、メンションが
        正しく表示されないことがあります。</p>
      </div>

      <div class="alert alert-danger">
        <p><strong>🚫 権限:</strong> どちらのコマンドも <strong>管理者</strong> のみ
        実行できます。パネルの設置・削除には、対象チャンネルへの
        メッセージ送信権限が必要です。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
