<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>VCカウンター - Cultivate ドキュメント</title>
<meta name="description" content="VCカウンター - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="VCカウンター - Cultivate ドキュメント">
<meta property="og:description" content="VCカウンター - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\vc-counter">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="VCカウンター - Cultivate ドキュメント">
<meta name="twitter:description" content="VCカウンター - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">VCカウンター - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📊</div>
        <h1>VCカウンター</h1>
        <p>サーバー統計情報をVC名で自動表示</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 VCカウンターとは？</strong>
        メンバー数やロール数、チャンネル数などのサーバー統計情報を
        <strong>VCチャンネル名</strong>に自動反映する機能です。
        毎時0分/10分/20分/30分/40分/50分に自動更新され、
        サーバーの状況をひと目で把握できます。</p>
      </div>

      <h2>概要</h2>
      <p>
        VCカウンターは、指定したVCチャンネルの名前を
        設定したテンプレートに従って自動更新します。
        メンバー数・オンライン数・ロール数など多彩なプレースホルダーが
        利用可能で、四則演算によるカスタム計算もサポートします。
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
            <td>グローバルカウンター</td>
            <td>サーバー全体の統計情報をVC名に表示</td>
          </tr>
          <tr>
            <td>ロールカウンター</td>
            <td>特定ロールを保持しているメンバー数を表示（AND/OR）</td>
          </tr>
          <tr>
            <td>計算式カウンター</td>
            <td>複数の値を四則演算で組み合わせた結果を表示</td>
          </tr>
          <tr>
            <td>自動更新</td>
            <td>毎時0分/10分/20分/30分/40分/50分にVC名を自動更新（429回避機能付き）</td>
          </tr>
          <tr>
            <td>日時フォーマット</td>
            <td>yyyy/mm/dd HH:MM:SS などの日時表示に対応</td>
          </tr>
          <tr>
            <td>レート制限回避</td>
            <td>Discord APIの429エラー発生時は30分クールダウン</td>
          </tr>
        </tbody>
      </table></div>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "VCカウンター設定画面のプレビュー",
  "screens": [
    {
      "tab": "プリセット一覧",
      "channel": "サーバーカウンター設定",
      "avatar": "📊",
      "embed": {
        "title": "📊 本男本女カウンター",
        "desc": "🟢 プリセット (ID: 1)",
        "fields": [
          {"name": "🎯 対象VC", "value": "総合カウンター"},
          {"name": "📝 VC名テンプレート", "value": "```本男：{main_men}人 本女：{main_women}人```"},
          {"name": "🔧 プレースホルダー", "value": "2個設定"},
          {"name": "▶️ 自動更新(毎時10分間隔)", "value": "🟢 有効"}
        ],
        "footer": "サーバーID: 123456789 | 1/1"
      },
      "buttons": [
        {"label": "✏️ 編集"},
        {"label": "📄 複製", "style": "primary"},
        {"label": "➕ 新規作成", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"}
      ],
      "caption": "▲ <code>/vcカウンター設定</code> で表示されるプリセット一覧（1ページ1プリセット）。"
    },
    {
      "tab": "プリセット編集",
      "channel": "サーバーカウンター設定",
      "avatar": "📊",
      "embed": {
        "title": "📊 本男本女カウンター",
        "fields": [
          {"name": "🎯 対象VC", "value": "#総合カウンター"},
          {"name": "📝 VC名テンプレート", "value": "```本男：{main_men}人 本女：{main_women}人```"},
          {"name": "🔧 プレースホルダー", "value": "・<code>{main_men}</code> (本男) → ロール(いずれか保持)<br>　@男性<br>・<code>{main_women}</code> (本女) → ロール(いずれか保持)<br>　@女性"},
          {"name": "▶️ 自動更新(毎時10分間隔)", "value": "🟢 有効"}
        ],
        "footer": "123456789 / プリセットID: 1"
      },
      "buttons": [
        {"label": "🎯📝 VC・テンプレート"},
        {"label": "📛 名前変更"},
        {"label": "🔧 プレースホルダー管理"},
        {"label": "▶️ ON/OFF", "style": "primary"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🔙 戻る"}
      ],
      "caption": "▲ 「✏️ 編集」から開くプリセット編集パネル。変更するまで「💾 保存」は押せません。"
    }
  ]
}
        </script>
      </div>

      <h2>プリセット機能</h2>
      <p>
        複数のカウンター設定（プリセット）を作成できます。
        各プリセットには以下の設定項目があります。
      </p>
      <ul>
        <li><strong>名前</strong>: プリセット名（管理用）</li>
        <li><strong>有効/無効</strong>: カウンターの動作ON/OFF</li>
        <li><strong>対象VC</strong>: 名前を更新するVCチャンネル</li>
        <li><strong>VC名テンプレート</strong>: VC名のフォーマット（プレースホルダー使用可）</li>
      </ul>

      <h3>プリセットの複製</h3>
      <p>
        プリセット一覧の「<strong>📄 複製</strong>」ボタンから、
        表示中のページの設定をそのまま複製して
        新しい設定を作成できます。
      </p>
      <ul>
        <li>複製時に<strong>VC・テンプレートのModal</strong>が開き、VC名テンプレートと対象VCを編集できます</li>
        <li>プレースホルダーの設定は元の設定からそのまま引き継がれます</li>
        <li>複製した設定は<strong>必ず無効状態</strong>で作成されます（元の設定が有効でも有効化されません）</li>
        <li>設定名は「〜のコピー」「〜のコピー2」…と重複しないよう自動で採番されます</li>
      </ul>

      <h2>プレースホルダー一覧</h2>

      <h3>グローバルカウンター</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>プレースホルダー</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>{member_count}</code></td>
            <td>総メンバー数（Bot含む）</td>
          </tr>
          <tr>
            <td><code>{user_count}</code></td>
            <td>総ユーザー数（Botを除く）</td>
          </tr>
          <tr>
            <td><code>{bot_count}</code></td>
            <td>Bot数</td>
          </tr>
          <tr>
            <td><code>{online_count}</code></td>
            <td>オンラインメンバー数</td>
          </tr>
          <tr>
            <td><code>{vc_count}</code></td>
            <td>VCチャンネル数</td>
          </tr>
          <tr>
            <td><code>{role_count}</code></td>
            <td>ロール数</td>
          </tr>
          <tr>
            <td><code>{channel_count}</code></td>
            <td>全チャンネル数</td>
          </tr>
          <tr>
            <td><code>{tc_count}</code></td>
            <td>テキストチャンネル数</td>
          </tr>
          <tr>
            <td><code>{thread_count}</code></td>
            <td>スレッド数</td>
          </tr>
          <tr>
            <td><code>{forum_count}</code></td>
            <td>フォーラム数</td>
          </tr>
          <tr>
            <td><code>{category_count}</code></td>
            <td>カテゴリ数</td>
          </tr>
          <tr>
            <td><code>{stage_channel_count}</code></td>
            <td>ステージチャンネル数</td>
          </tr>
          <tr>
            <td><code>{total_thread_count}</code></td>
            <td>総スレッド数（概算）</td>
          </tr>
          <tr>
            <td><code>{open_thread_count}</code></td>
            <td>オープンスレッド数</td>
          </tr>
          <tr>
            <td><code>{current_date}</code></td>
            <td>現在の日時</td>
          </tr>
          <tr>
            <td><code>{last_updated}</code></td>
            <td>最終更新日時</td>
          </tr>
        </tbody>
      </table></div>

      <h3>ロールカウンター</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>モード</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>すべて保持 (AND)</td>
            <td>指定した全ロールを持つメンバー数をカウント</td>
          </tr>
          <tr>
            <td>いずれか保持 (OR)</td>
            <td>指定したロールのいずれかを持つメンバー数をカウント</td>
          </tr>
        </tbody>
      </table></div>

      <h2>日時フォーマット</h2>
      <p>
        <code>{current_date}</code> や <code>{last_updated}</code> では
        以下のトークンを使用して日時表示をカスタマイズできます。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>トークン</th>
            <th>説明</th>
            <th>例</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>yyyy</code></td>
            <td>4桁年</td>
            <td>2026</td>
          </tr>
          <tr>
            <td><code>yy</code></td>
            <td>2桁年</td>
            <td>26</td>
          </tr>
          <tr>
            <td><code>mm</code></td>
            <td>月（2桁）</td>
            <td>07</td>
          </tr>
          <tr>
            <td><code>dd</code></td>
            <td>日（2桁）</td>
            <td>20</td>
          </tr>
          <tr>
            <td><code>HH</code></td>
            <td>時（24時間・2桁）</td>
            <td>14</td>
          </tr>
          <tr>
            <td><code>hh</code></td>
            <td>時（12時間・2桁）</td>
            <td>02</td>
          </tr>
          <tr>
            <td><code>MM</code></td>
            <td>分（2桁）</td>
            <td>05</td>
          </tr>
          <tr>
            <td><code>SS</code></td>
            <td>秒（2桁）</td>
            <td>09</td>
          </tr>
        </tbody>
      </table></div>

      <h2>計算式（四則演算）</h2>
      <p>
        複数のプレースホルダーを組み合わせた計算結果をVC名に表示できます。
        以下のように <code>computed</code> タイプのプレースホルダーで使用します。
      </p>
      <pre><code># オンライン率（%）を表示
{ {online_count} * 100 // {member_count} }%

# メンバー - Bot = 実際のユーザー数
{ {member_count} - {bot_count} }

# TC + VC + フォーラムの合計
{ {tc_count} + {vc_count} + {forum_count} }</code></pre>
      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        計算式内で使用するプレースホルダーは事前に解決されている必要があります。
        未解決のプレースホルダーが残っているとエラーになります。</p>
      </div>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/サーバーカウンター設定</div>
        <div class="cmd-desc">
          サーバーカウンター設定パネルを開きます。
          プリセットの作成・編集・複製・削除が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>VC名の更新は毎時0分/10分/20分/30分/40分/50分に行われます（即時反映ではありません）</li>
        <li>Discord APIのレート制限（429）が発生した場合、該当VCは30分間更新が停止します</li>
        <li>対象VCはBotが名前を変更できる権限を持つ必要があります</li>
        <li>プレースホルダー名は <code>{キー名}</code> の形式で記述します</li>
        <li>計算式の結果は整数に丸められます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
</body>
</html>