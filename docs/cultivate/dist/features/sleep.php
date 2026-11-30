<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>寝落ち送り - Cultivate ドキュメント</title>
<meta name="description" content="寝落ち送り - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="寝落ち送り - Cultivate ドキュメント">
<meta property="og:description" content="寝落ち送り - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\sleep">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="寝落ち送り - Cultivate ドキュメント">
<meta name="twitter:description" content="寝落ち送り - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">寝落ち送り - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">💤</div>
        <h1>寝落ち送り</h1>
        <p>VC で寝落ちしたメンバーを移動。コマンド/右クリック/メンションの3方式に対応</p>
      </div>

      <h2>概要</h2>
      <p>
        寝落ち送り機能は、VC で寝落ち（長時間の無音・無反応状態）したメンバーを
        専用の「寝落ち部屋」VC に移動させる機能です。<br>
        <strong>v2.0 から複数プリセットが設定できるようになりました。</strong>
        用途に応じた設定を複数作成し、VC やカテゴリごとに異なる動作を割り当てられます。
      </p>

      <h2>3つの寝落ち送り方法</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>方法</th>
            <th>操作</th>
            <th>備考</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>① スラッシュコマンド</td>
            <td><code>/寝落ち送り &lt;メンバー&gt;</code></td>
            <td>誰でも実行可能。対象メンバーの参加VCからプリセットを自動判定</td>
          </tr>
          <tr>
            <td>② メッセージ右クリック</td>
            <td>メッセージを右クリック → アプリ → <strong>寝落ち送り</strong></td>
            <td>メッセージ投稿者を寝落ち送り</td>
          </tr>
          <tr>
            <td>③ メンバー右クリック</td>
            <td>メンバーを右クリック → アプリ → <strong>寝落ち送り</strong></td>
            <td>選択したメンバーを寝落ち送り</td>
          </tr>
        </tbody>
      </table></div>

      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> ①③ は Bot が入れない VC や、メッセージ参照のない場面でも使えます。</p>
        <p><strong>💬 コメント入力:</strong> プリセットの「コメント入力」が
        <strong>必須</strong>または<strong>任意</strong>の場合、
        上記の実行時にコメント入力のモーダルが開きます
        （「必須」は未入力のまま送信できません）。</p>
      </div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "寝落ち送り設定のプレビュー",
  "screens": [
    {
      "tab": "プリセット一覧",
      "channel": "寝落ち送り設定",
      "avatar": "💤",
      "embed": {
        "title": "💤 寝落ち送り設定 (1/2)",
        "color": "green",
        "fields": [
          {"name": "📛 プリセット名", "value": "```メイン用```"},
          {"name": "状態", "value": "✅ 有効"},
          {"name": "デフォルト動作", "value": "📤 寝落ち送り"},
          {"name": "💬 コメント入力", "value": "💬 任意"},
          {"name": "💬 送信チャンネル", "value": "#寝落ち連絡"},
          {"name": "🔉 送り先VC", "value": "#寝落ち部屋"},
          {"name": "👥 寝落ち送りロール", "value": "@一般"},
          {"name": "🔌 寝落ち切断ロール", "value": "未設定"},
          {"name": "🚫 送信拒否ロール", "value": "@運営"},
          {"name": "📋 ホワイトリスト (CAT/VC)", "value": "カテゴリ: 1件 / VC: 未設定"},
          {"name": "📋 ブラックリスト (CAT/VC)", "value": "カテゴリ: 未設定 / VC: 未設定"}
        ]
      },
      "buttons": [
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "✏️ 編集"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/寝落ち送り設定</code> を実行すると表示されるプリセット一覧（1ページ1プリセット）。"
    },
    {
      "tab": "プリセット編集",
      "channel": "寝落ち送り設定",
      "avatar": "💤",
      "embed": {
        "title": "⚙️ メイン用 の編集",
        "color": "green",
        "fields": [
          {"name": "状態", "value": "✅ 有効"},
          {"name": "デフォルト動作", "value": "📤 寝落ち送り"},
          {"name": "💬 コメント入力", "value": "💬 任意"},
          {"name": "📺 チャンネル設定", "value": "💬 送信: #寝落ち連絡<br>🔉 送り先: #寝落ち部屋"},
          {"name": "👥 ロール設定", "value": "👥 送り: @一般<br>🔌 切断: 未設定<br>🚫 拒否: @運営"},
          {"name": "📋 ホワイトリスト", "value": "カテゴリ: 1件<br>VC: 0件"},
          {"name": "📋 ブラックリスト", "value": "カテゴリ: 0件<br>VC: 0件"}
        ]
      },
      "buttons": [
        {"label": "📛 名前変更"},
        {"label": "✅ 有効/無効切替"},
        {"label": "📺👥 チャンネル・ロール設定"},
        {"label": "💬 コメント入力"},
        {"label": "⚙️ デフォルト動作"},
        {"label": "📋 ホワイトリスト"},
        {"label": "📋 ブラックリスト"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🔙 戻る", "style": "danger"}
      ],
      "caption": "▲ 「✏️ 編集」から開くプリセット編集パネル。変更するまで「💾 保存」は押せません。"
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>

      <h3>設定パネルを開く</h3>
      <p>
        <code>/寝落ち送り設定</code> を実行すると、プリセット一覧が表示されます。<br>
        <em>このコマンドは管理者のみ実行可能です。</em>
      </p>

      <h3>プリセット管理</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>➕ 新規作成</td>
            <td>新しいプリセットを追加します（最大数制限なし）</td>
          </tr>
          <tr>
            <td>✏️ 編集</td>
            <td>選択中のプリセットの詳細設定を開きます</td>
          </tr>
          <tr>
            <td>🗑️ 削除</td>
            <td>任意のプリセットを削除します</td>
          </tr>
        </tbody>
      </table></div>

      <h2>プリセット設定項目</h2>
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
            <td>📛 名前変更</td>
            <td>任意</td>
            <td>プリセットの表示名を変更します</td>
          </tr>
          <tr>
            <td>✅ 有効/無効切替</td>
            <td>—</td>
            <td>このプリセットを使うかどうかを切り替えます</td>
          </tr>
          <tr>
            <td>⚙️ デフォルト動作</td>
            <td>任意</td>
            <td>ロール条件に合致しないメンバーのデフォルト動作（送り/切断/拒否）</td>
          </tr>
          <tr>
            <td>📺👥 チャンネル・ロール設定</td>
            <td>—</td>
            <td>
              <strong>1つのモーダルで以下の5項目をまとめて設定</strong>します。
              現在の設定は初期選択済みで、選択を外すと未設定に戻せます。
              <ul>
                <li>
                  <strong>💬 送信チャンネル</strong>（任意）:
                  寝落ち送りを受け付け、コメントと結果を投稿するテキストチャンネル
                </li>
                <li>
                  <strong>🔉 送り先VC</strong>（<strong>必須</strong>）:
                  寝落ちしたメンバーを移動させるVC
                </li>
                <li>
                  <strong>👥 寝落ち送りロール</strong>（任意）:
                  このロールを持つメンバー<strong>のみ</strong>寝落ち送り対象
                </li>
                <li>
                  <strong>🔌 寝落ち切断ロール</strong>（任意）:
                  このロールを持つメンバーは寝落ち送り時に<strong>切断</strong>
                </li>
                <li>
                  <strong>🚫 送信拒否ロール</strong>（任意）:
                  このロールを持つメンバーは寝落ち送り<strong>されません</strong>
                </li>
              </ul>
            </td>
          </tr>
          <tr>
            <td>💬 コメント入力</td>
            <td>任意</td>
            <td>
              右クリック／スラッシュコマンドで送る際のコメント入力の扱い
              （📝 必須 / 💬 任意 / 🚫 不要）。初期値は「不要」です
            </td>
          </tr>
          <tr>
            <td>📋 ホワイトリスト</td>
            <td>任意</td>
            <td>このプリセットの<strong>適用対象</strong>となるカテゴリ/VC</td>
          </tr>
          <tr>
            <td>📋 ブラックリスト</td>
            <td>任意</td>
            <td>このプリセットの<strong>適用除外</strong>となるカテゴリ/VC</td>
          </tr>
        </tbody>
      </table></div>

      <h2>コメント入力と結果の表示</h2>
      <p>
        「💬 コメント入力」が <strong>📝 必須</strong> または
        <strong>💬 任意</strong> のプリセットでは、
        右クリック／スラッシュコマンドで寝落ち送りを実行すると
        <strong>コメント入力のモーダル</strong>が開きます。
        「📝 必須」のときは未入力のまま送信できません。
      </p>
      <p>
        入力したコメントと寝落ち送りの結果は
        <strong>💬 送信チャンネル</strong>へ投稿されます。
        送信チャンネルが未設定の場合は、実行したチャンネル
        （VCのチャットなど）に<strong>実行者だけに見える形（エフェメラル）</strong>
        で表示されます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>結果の項目</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>💬 コメント</td>
            <td>入力したコメント（未入力・不要の場合は表示されません）</td>
          </tr>
          <tr>
            <td>📤 寝落ち送り成功</td>
            <td>寝落ち部屋へ移動できたメンバー</td>
          </tr>
          <tr>
            <td>🔌 寝落ち切断成功</td>
            <td>切断したメンバー（該当者がいるときのみ）</td>
          </tr>
          <tr>
            <td>⚠️ 寝落ち送り失敗</td>
            <td>条件を満たさず移動できなかったメンバー</td>
          </tr>
          <tr>
            <td>🤖 寝落ち送り失敗(Bot)</td>
            <td>Bot のため対象外となったメンバー</td>
          </tr>
        </tbody>
      </table></div>
      <div class="alert alert-info">
        <p><strong>💡 ヒント:</strong> 結果の投稿は
        <strong>メンションなしの返信</strong>で行われるため、
        対象メンバーへ通知（ピン）は飛びません。</p>
      </div>

      <h2>プリセットの優先順位</h2>
      <p>
        ある VC に複数のプリセットがマッチする場合、<strong>プリセットIDが最も小さい（=先に作られた）ものが優先</strong>されます。
      </p>
      <div class="alert alert-info">
        <p><strong>例:</strong> ID=1 に「一般VC → 寝落ちVC A」、ID=2 に「一般VC → 寝落ちVC B」と設定した場合、ID=1 が優先され「寝落ちVC A」に送られます。</p>
      </div>

      <h2>マッチング条件</h2>
      <p>対象メンバーの参加VCから、以下の条件で最適なプリセットを探します。</p>
      <ol class="steps">
        <li>
          <strong>有効なプリセットのみ</strong>
          無効なプリセットはスキップされます
        </li>
        <li>
          <strong>送り先VCが設定されていること</strong>
          voice_channel_id が未設定のものはスキップ
        </li>
        <li>
          <strong>ホワイトリストチェック</strong>
          設定されている場合、対象VC（またはそのカテゴリ）が含まれなければスキップ
        </li>
        <li>
          <strong>ブラックリストチェック</strong>
          設定されている場合、対象VC（またはそのカテゴリ）が含まれていればスキップ
        </li>
        <li>
          <strong>ID昇順で最初にマッチしたものを使用</strong>
        </li>
      </ol>

      <div class="alert alert-warning">
        <p><strong>⚠️ 設計上の注意:</strong> 重複したカテゴリ/VCにまたがるプリセットを作ることは非推奨です。IDの小さいものが常に優先されることを理解した上で設定してください。</p>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ ロール優先度:</strong> 送信拒否ロール ＞ 寝落ち切断ロール ＞ 寝落ち送りロール ＞ デフォルト動作 の順で判定されます。</p>
      </div>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>
