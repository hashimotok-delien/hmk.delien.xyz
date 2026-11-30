<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ランクシステム - Cultivate ドキュメント</title>
<meta name="description" content="ランクシステム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ランクシステム - Cultivate ドキュメント">
<meta property="og:description" content="ランクシステム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\rank">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ランクシステム - Cultivate ドキュメント">
<meta name="twitter:description" content="ランクシステム - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ランクシステム - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🏆</div>
        <h1>ランクシステム</h1>
        <p>チャット・VCの活動を計測してレベルアップ</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ランクシステムとは？</strong>
        メッセージ送信やVC接続時間に応じて<strong>経験値（XP）</strong>を
        獲得し、レベルアップしていくシステムです。
        サーバーごとに自由に成長曲線を設計できます。</p>
        <p><strong>🎯 設計思想:</strong>
        レベルは常にXPから<strong>その場計算</strong>されます。
        保存されるのは生のXP値のみで、
        ランク表示時に設定に応じて加算してレベルを算出します。
        そのため、成長曲線を変更すると過去のXPから
        新しいレベルが自動的に再計算されます。</p>
      </div>

      <!-- ============================================================ -->
      <!-- 概要 -->
      <!-- ============================================================ -->
      <h2>概要</h2>
      <p>
        ランクシステムは、ユーザーのDiscord活動量を可視化する機能です。
        チャットでの発言やVCへの接続時間に応じてXPが溜まり、
        一定量貯まると<strong>レベルアップ</strong>します。
      </p>
      <p>
        ミュート勢の利便性を考慮し、VCミュート中もXPが獲得できる設計です。
        また、テキストチャットとインチャットを別々に計測する設定も可能です。
      </p>

      <!-- ============================================================ -->
      <!-- 機能一覧 -->
      <!-- ============================================================ -->
      <h2>機能一覧</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>機能</th><th>説明</th></tr>
        </thead>
        <tbody>
          <tr><td>経験値計測</td><td>メッセージ送信・VC接続時間に応じてXPを付与</td></tr>
          <tr><td>レベルアップ</td><td>累積XPがしきい値を超えると自動でレベルアップ</td></tr>
          <tr><td>ランク付与</td><td>特定レベル到達でロールを自動付与（任意設定）</td></tr>
          <tr><td>ランキング</td><td>サーバー内のXPランキングTOP10を表示（0XP除外）</td></tr>
          <tr><td>期間ランキング</td><td>週間・月間のランキングを表示</td></tr>
          <tr><td>XP集計モード</td><td>全体・VC/チャット・VC/チャット/インチャットの3モード</td></tr>
          <tr><td>ランダムEXP</td><td>固定値・一様ランダム・三角分布・カスタム数式から選択可能</td></tr>
          <tr><td>チャンネルフィルター</td><td>特定のCH/カテゴリのみXP計測（許可/拒否）</td></tr>
          <tr><td>XPキャップ</td><td>日次・週次で獲得XPに上限を設定</td></tr>
          <tr><td>メッセージボーナス</td><td>文字数・添付・スタンプに応じたボーナスXP</td></tr>
          <tr><td>イベントブースト</td><td>期間限定でXP獲得量を増加</td></tr>
          <tr><td>サーバータグボーナス</td><td>サーバータグ表示中のメンバーのXP獲得量を倍率アップ（1回あたり上限あり）</td></tr>
          <tr><td>有効期間</td><td>ランク計測を特定の期間だけ有効化</td></tr>
          <tr><td>VC条件</td><td>VC最小人数・VC同席者/本人ロール要件・人数不足時のXP倍率</td></tr>
          <tr><td>初回1人目ボーナス</td><td>その日最初のTC投稿／インチャ投稿／VC入室（0人→1人）でXP倍率</td></tr>
          <tr><td>チャット条件</td><td>チャット/インチャットXPの本人ロール要件</td></tr>
          <tr><td>VC最小接続時間</td><td>指定分数未満のVC接続ではXP不付与（分単位、デフォルト1分）</td></tr>
          <tr><td>チャット/インチャットロール制限</td><td>特定ロール未所持でチャット・インチャットXP不付与</td></tr>
          <tr><td>VC切断時比例計算</td><td>接続秒数に比例したXP付与（端数も計算）</td></tr>
        </tbody>
      </table></div>

      <!-- ============================================================ -->
      <!-- 経験値の獲得方法 -->
      <!-- ============================================================ -->
      <h2>経験値の獲得方法</h2>

      <h3>チャット経験値</h3>
      <p>
        メッセージを送信するとXPが付与されます。
        ただし、以下の条件で付与されません。
      </p>
      <ul>
        <li>Botユーザーのメッセージ</li>
        <li><code>!</code> や <code>/</code> で始まるコマンド</li>
        <li>クールダウン期間中の連続送信（デフォルト60秒）</li>
        <li>有効期間外（active_start / active_end が設定されている場合）</li>
        <li>チャンネルフィルターで拒否されているチャンネル</li>
        <li><strong>チャット獲得ロール</strong>が設定されている場合、そのロールを1つも持っていない</li>
      </ul>

      <h4>チャットXPの計算フロー</h4>
      <pre><code>1. チャット獲得ロールの要件チェック
   └── 対象ロールを持っていない → 付与なし

2. 基本XPを決定
   ├── 固定値：1メッセージあたりのXP × 倍率
   ├── 一様：最小値〜最大値の間でランダム
   ├── 三角：最小値〜最大値の間で中央寄りのランダム
   └── カスタム：管理者が入力した計算式

3. ＋ メッセージボーナス
   ├── 文字数ボーナス（設定文字数以上で加算）
   ├── 添付ファイルボーナス（1添付ごとに加算）
   └── スタンプボーナス（1スタンプごとに加算）

4. × イベントブースト倍率

5. × サーバータグボーナス倍率（タグ表示時のみ）
   └── 1回あたり上限XPを超える場合は上限で頭打ち

6. XPキャップ適用（1日の上限を超えないよう調整）</code></pre>

      <h4>メッセージボーナス</h4>
      <p>メッセージの質に応じて追加XPが付与されます。管理者が各項目を個別に設定できます。</p>
      <div class="table-wrapper"><table>
        <thead><tr><th>ボーナス種別</th><th>条件</th><th>加算量</th></tr></thead>
        <tbody>
          <tr><td>📝 文字数ボーナス</td><td>設定文字数以上（例: 50文字）</td><td>設定値（例: +5 XP）</td></tr>
          <tr><td>📎 添付ファイル</td><td>メッセージにファイル添付</td><td>設定値 × 添付数（例: +10 × 2）</td></tr>
          <tr><td>🏷️ スタンプ</td><td>メッセージにスタンプ</td><td>設定値 × スタンプ数（例: +3 × 1）</td></tr>
        </tbody>
      </table></div>

      <!-- ============================================================ -->
      <!-- VC経験値 -->
      <!-- ============================================================ -->
      <h3>VC経験値</h3>
      <p>
        VCに接続している間、XPが付与されます。
        接続中は<strong>5分ごと</strong>にまとめて加算され、
        切断時に残りの時間が比例計算で精算されます。
      </p>
      <ul>
        <li>接続中は5分間隔でまとめて付与（レートは1分あたり）</li>
        <li>切断時は接続開始時からの経過秒数で比例計算して精算</li>
        <li>1分あたりのXP × (経過秒数 / 60) で計算（端数あり）</li>
        <li>人数不足時XP倍率は5分ぶんのXPに対して掛かるため、切り捨てで0になりにくくなります</li>
        <li>2人以上が接続している場合のみ有効</li>
        <li>ミュート中でもXPが獲得可能</li>
        <li>1人VCでは獲得できません</li>
        <li>VC CHフィルターで拒否されているVCでは付与されません</li>
        <li><strong>VC最小接続時間</strong>未満の接続では一切XPが付与されません</li>
        <li>VC自分ロール・同席者ロールの要件を満たさない場合は付与されません</li>
        <li><strong>サーバータグボーナス</strong>が有効な場合、タグ表示中のメンバーは倍率が掛かります（上限XPで頭打ち）</li>
      </ul>

      <div class="alert alert-warning">
        <p><strong>⚠️ 注意:</strong>
        VCから切断すると、接続開始時からの経過時間に応じたXPが
        一括で計算されて加算されます。</p>
      </div>

      <!-- ============================================================ -->
      <!-- VC最小接続時間 -->
      <!-- ============================================================ -->
      <h3>⏳ VC最小接続時間</h3>
      <p>
        VC接続後、<strong>指定分数未満</strong>の接続ではXPが一切付与されません。
        デフォルトは<strong>1分</strong>で、1分未満のVC接続はXPなしになります。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>設定値</th><th>経過時間</th><th>結果</th></tr>
        </thead>
        <tbody>
          <tr><td><code>1</code>（デフォルト）</td><td>30秒</td><td>❌ 付与なし（1分未満）</td></tr>
          <tr><td><code>1</code>（デフォルト）</td><td>90秒</td><td>✅ 1.5分分のXP</td></tr>
          <tr><td><code>0</code>（比例計算）</td><td>30秒</td><td>✅ 0.5分分のXP（比例）</td></tr>
          <tr><td><code>3</code></td><td>150秒</td><td>✅ 2.5分分のXP</td></tr>
          <tr><td><code>3</code></td><td>120秒</td><td>❌ 付与なし（3分未満）</td></tr>
        </tbody>
      </table></div>
      <ul>
        <li><strong>0に設定</strong>: 最小接続時間の制限がなくなり、1秒から比例計算でXPが付与されます</li>
        <li><strong>1以上</strong>: 指定分数を超えた場合のみXP付与。超えた分は端数まで比例計算（例: 90秒 = 1.5分分）</li>
        <li>設定は「⏱️ クールダウン設定」Modalから行います（チャットクールダウンと同時設定）</li>
      </ul>

      <!-- ============================================================ -->
      <!-- チャット/インチャット ロール要件 -->
      <!-- ============================================================ -->
      <h3>💬🎙️ チャット・インチャット ロール要件 <span class="tag tag-new">NEW</span></h3>
      <p>
        チャット・インチャットそれぞれに<strong>獲得に必要なロール</strong>を設定できます。
        設定されたロールを1つも持っていないユーザーは、
        そのトラックでXPを一切獲得できません。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>設定項目</th><th>対象</th><th>空の場合</th></tr>
        </thead>
        <tbody>
          <tr><td>💬 チャット獲得ロール</td><td>通常のテキストチャット</td><td>全員がXP獲得可能</td></tr>
          <tr><td>🎙️ インチャット獲得ロール</td><td>VC/ステージ内のテキストチャット</td><td>全員がXP獲得可能</td></tr>
          <tr><td>🎤 VC自分ロール</td><td>VC接続</td><td>全員がXP獲得可能</td></tr>
        </tbody>
      </table></div>
      <p>
        VC条件とチャット条件は設定画面で別々に管理できます。
        初期状態では本人ロール条件を共通にし、以後はそれぞれ独立して変更できます。
        VC条件の「人数不足時XP倍率」は、必要人数に届かない場合に通常のランダムVC XPへ掛ける倍率です（0.0～1.0、デフォルト0.0）。
      </p>
      <div class="alert alert-info">
        <p><strong>💡 ユースケース:</strong>
        例えば「認証済み」ロールを持っている人のみチャットXPを獲得できるようにしたり、
        VC常連ロールを持っている人のみインチャットXPを獲得できるようにするなど、
        活動の質を担保するために使用できます。</p>
      </div>

      <!-- ============================================================ -->
      <!-- XP集計モード -->
      <!-- ============================================================ -->
      <h3>XP集計モード</h3>
      <p>
        プリセットごとに<strong>XP集計モード</strong>を選択できます。
        設定パネルの「XP集計モード」をクリックするたびに
        3つのモードが循環します。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>モード</th><th>チャットXP</th><th>VC経験値</th><th>VC/Stage内チャット</th><th>レベル判定</th></tr>
        </thead>
        <tbody>
          <tr><td>🔄 全体</td><td>チャットXPとして記録</td><td>VC経験値として記録</td><td>チャットXPとして記録</td><td>すべて合算して1つのレベル</td></tr>
          <tr><td>🔀 VC/チャット</td><td>チャットXPとして記録</td><td>VC経験値として記録</td><td>チャットXPとして記録</td><td>チャットとVCで独立（2系統）</td></tr>
          <tr><td>🎙️ VC/チャット/インチャット</td><td>チャットXPとして記録</td><td>VC経験値として記録</td><td>インチャットXPとして記録</td><td>3系統で独立</td></tr>
        </tbody>
      </table></div>
      <ul>
        <li><strong>全体</strong>:
          チャットXP・インチャットXP・VC経験値を
          <strong>合算</strong>して単一レベルを計算します。
          チャットとVCの両方の活動が同じレベルに貢献するシンプルな方式です。</li>
        <li><strong>VC/チャット</strong>:
          チャットXP（VC内チャットを含む）と
          VC経験値を別々に記録し、
          それぞれから独立したレベルを計算します。</li>
        <li><strong>VC/チャット/インチャット</strong>:
          VC/チャット と同様にチャット・VCで独立したレベルを持ちつつ、
          VCチャンネル内のテキストチャットやステージチャンネルでの
          発言は<strong>インチャットXP</strong>として別に記録され、
          <strong>3つ目の独立したレベル</strong>として表示されます。</li>
      </ul>
      <p><strong>🔑 ポイント:</strong>
      レベルは保存されず、すべて表示時にXPから計算されます。
      そのため成長曲線の変更が過去のデータにも即座に反映され、
      レベルがずれる心配はありません。</p>

      <!-- ============================================================ -->
      <!-- ランダムEXPシステム -->
      <!-- ============================================================ -->
      <h2>ランダムEXPシステム</h2>
      <p>
        経験値の獲得量にバラつきを持たせられる<strong>ランダムEXP</strong>機能を
        搭載しています。4つのモードから選択可能です。
      </p>
      <div class="table-wrapper"><table>
        <thead><tr><th>モード</th><th>名称</th><th>挙動</th><th>用途</th></tr></thead>
        <tbody>
          <tr><td>0</td><td>🎲 固定</td><td>常に一定値（設定値 × 倍率）</td><td>安定したXP配分</td></tr>
          <tr><td>1</td><td>🎲 ランダム①</td><td>一様分布 random.randint(min, max)</td><td>シンプルなランダム</td></tr>
          <tr><td>2</td><td>🎲 ランダム②</td><td>三角分布 random.triangular(min, max, min)</td><td>下限寄りの分布</td></tr>
          <tr><td>3</td><td>🎯 カスタム数式</td><td>ユーザー定義の式で計算</td><td>自由な設計</td></tr>
        </tbody>
      </table></div>

      <h3>カスタム数式モード（モード3）</h3>
      <p>以下の変数が利用可能です：</p>
      <div class="table-wrapper"><table>
        <thead><tr><th>変数</th><th>説明</th></tr></thead>
        <tbody>
          <tr><td><code>lo</code></td><td>設定されている下限XP</td></tr>
          <tr><td><code>hi</code></td><td>設定されている上限XP</td></tr>
          <tr><td><code>R</code></td><td><code>random.random()</code> — 0～1のランダム値</td></tr>
        </tbody>
      </table></div>
      <p>設定例：</p>
      <pre><code># 一様ランダムと同じ挙動
lo + int(R * (hi - lo + 1))

# 正規分布風
int((lo + hi) / 2 + (R - 0.5) * (hi - lo))

# 高確率で最大値近く
int(hi * R ** 0.5)</code></pre>

      <!-- ============================================================ -->
      <!-- 拡張機能 -->
      <!-- ============================================================ -->
      <h2>拡張機能</h2>

      <h3>📅 XPキャップ</h3>
      <p>1日・1週間あたりの獲得XPに上限を設定できます。キャップを超えたXPは切り捨てられます。</p>
      <ul>
        <li><strong>日次上限</strong>: その日の0時からの合計獲得XPを制限</li>
        <li><strong>週次上限</strong>: 月曜0時からの合計獲得XPを制限</li>
        <li>0を設定すると上限なし（デフォルト）</li>
      </ul>

      <h3>🚀 イベントブースト</h3>
      <p>特定の期間、XP獲得量に倍率を掛けられるイベント機能です。</p>
      <ul>
        <li>チャット倍率 / VC倍率を個別に設定</li>
        <li>開始日時・終了日時を設定（期間限定ブースト）</li>
        <li>期間外や無効時は倍率1.0x（通常状態）</li>
      </ul>

      <h3>🏷️ サーバータグボーナス <span class="tag tag-new">NEW</span></h3>
      <p>
        プロフィールに<strong>このサーバーのサーバータグ</strong>を
        表示しているメンバーは、獲得XPに倍率が掛かります。
        サーバーへの所属感を高めるための任意機能です。
      </p>
      <ul>
        <li>対象はチャット・インチャット・VCのすべてのXP獲得</li>
        <li>倍率は<strong>1.0以上</strong>で設定（デフォルト <strong>1.5倍</strong>）</li>
        <li><strong>1回あたり上限XP</strong>で頭打ちを設定可能（<code>0</code> で無制限・デフォルト）</li>
        <li>上限が基本XPを下回る設定でも、基本XPを下回ることはありません</li>
        <li>イベントブースト適用後に乗算され、日次・週次のXPキャップはその後段で適用されます</li>
        <li>既定はOFF。プリセットごとに設定するため、既存プリセットの挙動は変わりません</li>
      </ul>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>設定項目</th><th>説明</th><th>初期値</th></tr>
        </thead>
        <tbody>
          <tr><td>🏷️ サーバータグボーナス</td><td>追加機能のON/OFF</td><td>OFF</td></tr>
          <tr><td>XP倍率</td><td>タグ表示中のメンバーに掛ける倍率（1.0以上）</td><td><code>1.5</code></td></tr>
          <tr><td>1回あたり上限XP</td><td>ボーナス適用後の獲得XPの上限（<code>0</code> で無制限）</td><td><code>0</code></td></tr>
        </tbody>
      </table></div>
      <div class="alert alert-info">
        <p><strong>💡 判定について:</strong>
        サーバータグはメンバー自身のプロフィール設定です。
        タグを表示していない（非表示設定）場合は通常のXPとなり、
        他サーバーのタグを表示している場合も対象外です。</p>
      </div>

      <h3>🟢 有効期間</h3>
      <p>ランクシステムの計測自体を特定の期間だけ有効にできます。</p>
      <ul>
        <li><strong>開始日時</strong>のみ設定 → その日時以降のみ計測</li>
        <li><strong>終了日時</strong>のみ設定 → その日時までのみ計測</li>
        <li>両方空欄 → 常時有効（デフォルト）</li>
        <li>有効期間外は一切XPが付与されません</li>
      </ul>

      <!-- ============================================================ -->
      <!-- チャンネルフィルター -->
      <!-- ============================================================ -->
      <h3>#️⃣ チャンネルフィルター</h3>
      <p>
        特定のチャンネル・カテゴリをXP計測の対象・除外に指定できます。
        テキストCH（TC）とVCで独立して設定可能です。
      </p>
      <p>
        フィルターは<strong>ホワイトリスト（許可）</strong>と
        <strong>ブラックリスト（拒否）</strong>の2つを同時に設定できます。
      </p>
      <div class="table-wrapper"><table>
        <thead><tr><th>リスト</th><th>挙動</th></tr></thead>
        <tbody>
          <tr><td>✅ ホワイトリスト</td><td>設定されている場合、該当CH/カテゴリのみXP計測。未設定（空）の場合は全CHが対象。</td></tr>
          <tr><td>❌ ブラックリスト</td><td>該当CH/カテゴリをXP計測から除外。ホワイトリストより優先。</td></tr>
        </tbody>
      </table></div>
      <p>テキストCH（TC）とVCでそれぞれ以下の4項目を設定できます：</p>
      <ul>
        <li>✅ カテゴリWH（そのカテゴリ内の全CHが許可対象）</li>
        <li>✅ チャンネルWH（個別のCHを許可対象）</li>
        <li>❌ カテゴリBL（そのカテゴリ内の全CHを除外）</li>
        <li>❌ チャンネルBL（個別のCHを除外）</li>
      </ul>

      <!-- ============================================================ -->
      <!-- ランキング -->
      <!-- ============================================================ -->
      <h2>📊 ランキング</h2>
      <p>
        <code>/ランキング</code> コマンドでサーバー内のXPランキングを表示できます。
      </p>
      <ul>
        <li>プリセット一覧がページネーションで表示される</li>
        <li>✅ 選択ボタン → Modalで種別（全て/チャット/VC/インチャット）と期間（全期間/週間/月間）を設定</li>
        <li><strong>0XPのユーザーは表示されません</strong></li>
        <li>全期間の「全て」はチャットXP＋インチャットXP＋VC経験値の合計で並びます</li>
      </ul>

      <h3>期間ランキング</h3>
      <ul>
        <li><strong>週間</strong>: ISO週単位（月曜～日曜）。週替わりで自動リセット＆ログ出力（設定時）</li>
        <li><strong>月間</strong>: 暦月単位（1日～月末）。月替わりで自動リセット＆ログ出力（設定時）</li>
        <li>集計値は <strong>チャットXP＋インチャットXP＋VC経験値の合計</strong>から算出されます</li>
        <li>期間終了時のログは、<strong>期間前後のレベルと累積XP</strong>を併記します
          （例: <code>🥇 **名前** - Lv.34 (112,509 XP) -&gt; Lv.35 (113,915 XP) &lt;絵文字&gt; Lv.2 (1,406 XP)</code>）</li>
        <li>レベルが変化していないメンバーも、期間内にXPを獲得していれば表示されます</li>
        <li>右側の絵文字はレベル推移（上昇／変化なし／下降）を表します</li>
      </ul>

      <!-- ============================================================ -->
      <!-- レベル・経験値の仕組み -->
      <!-- ============================================================ -->
      <h2>レベル・経験値の仕組み</h2>

      <h3>成長テンプレート</h3>
      <p>
        4種類のテンプレートから選択できます。デフォルトは
        <strong>🌱 スムーズ成長</strong>（初期が優しめ）です。
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>テンプレート</th><th>次レベルXP式</th><th>Lv.1→2</th><th>Lv.10→11</th><th>特徴</th></tr>
        </thead>
        <tbody>
          <tr><td>🌱 スムーズ成長</td><td><code>5L² + 50L</code></td><td>55 XP</td><td>1,000 XP</td><td>初期がとても優しい</td></tr>
          <tr><td>⚖️ 序盤ハードル+スムーズ成長</td><td><code>5L² + 50L + 100</code></td><td>155 XP</td><td>1,100 XP</td><td>旧デフォルト</td></tr>
          <tr><td>📈 線形成長</td><td><code>30L + 20</code></td><td>50 XP</td><td>320 XP</td><td>安定した伸び</td></tr>
          <tr><td>🍃 緩やか成長</td><td><code>3L² + 30L + 15</code></td><td>48 XP</td><td>630 XP</td><td>全体的に緩やか</td></tr>
        </tbody>
      </table></div>

      <div class="table-wrapper"><table>
        <thead>
          <tr><th>レベル</th><th>🌱 スムーズ成長</th><th>⚖️ 序盤ハードル+スムーズ成長</th><th>📈 線形成長</th><th>🍃 緩やか成長</th></tr>
        </thead>
        <tbody>
          <tr><td>Lv.1 → Lv.2</td><td>55 XP</td><td>155 XP</td><td>50 XP</td><td>48 XP</td></tr>
          <tr><td>Lv.5 → Lv.6</td><td>375 XP</td><td>475 XP</td><td>170 XP</td><td>240 XP</td></tr>
          <tr><td>Lv.10 → Lv.11</td><td>1,000 XP</td><td>1,100 XP</td><td>320 XP</td><td>630 XP</td></tr>
          <tr><td>Lv.50 → Lv.51</td><td>15,000 XP</td><td>15,100 XP</td><td>1,520 XP</td><td>9,030 XP</td></tr>
        </tbody>
      </table></div>

      <h3>📈 成長曲線グラフ</h3>
      <p>各テンプレートの<strong>累積XP</strong>（Lv.1から各レベルに到達するまでの必要総XP）を比較したグラフです。</p>
      <div class="chart-container">
        <canvas id="growthChart" width="860" height="500"></canvas>
        <div class="chart-legend">
          <div class="chart-legend-item"><span class="chart-legend-line easy"></span> 🌱 スムーズ成長</div>
          <div class="chart-legend-item"><span class="chart-legend-line standard"></span> ⚖️ 序盤ハードル+スムーズ成長</div>
          <div class="chart-legend-item"><span class="chart-legend-line hard"></span> 📈 線形成長</div>
          <div class="chart-legend-item"><span class="chart-legend-line linear"></span> 🍃 緩やか成長</div>
        </div>
      </div>

      <h3>高度設定：カスタム数式</h3>
      <p>管理者は任意の数式で成長曲線を設計できます。テンプレートにない独自の曲線も自由に設定可能です。</p>

      <h4>使用可能な構文</h4>
      <div class="table-wrapper"><table>
        <thead><tr><th>要素</th><th>説明</th><th>例</th></tr></thead>
        <tbody>
          <tr><td><code>L</code></td><td>現在のレベル変数</td><td><code>5 * L + 100</code></td></tr>
          <tr><td><code>+ - * / // % **</code></td><td>四則演算・切り捨て除算・剰余・累乗</td><td><code>L ** 2</code></td></tr>
          <tr><td><code>min max abs</code></td><td>最小・最大・絶対値</td><td><code>max(100, 50 * L)</code></td></tr>
          <tr><td><code>pow int float round</code></td><td>累乗・整数化・浮動小数点化・丸め</td><td><code>pow(L, 2.5)</code></td></tr>
        </tbody>
      </table></div>

      <h4>設定例</h4>
      <pre><code># デフォルト（スムーズ成長）
5 * L ** 2 + 50 * L

# 序盤ハードル+スムーズ成長
5 * L ** 2 + 50 * L + 100

# 線形成長
30 * L + 20

# イベント向け
max(100, 50 * L ** 1.5)

# 超長期サーバー向け
200 * L ** 1.8</code></pre>

      <div class="alert alert-info">
        <p><strong>💡 累積XP式について:</strong>
        累積XPの計算式は通常、次レベルXP式から自動導出されます。
        高度な用途で独自に設定したい場合のみ、累積XP式も入力できます。</p>
      </div>

      <!-- ============================================================ -->
      <!-- コマンド一覧 -->
      <!-- ============================================================ -->
      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/ランク [@ユーザー]</div>
        <div class="cmd-desc">
          自分または指定ユーザーのランクを表示します。<br>
          <strong>画像式のランクカード</strong>で表示されます（1100×420）。<br>
          <strong>表示対象:</strong> ⭐ メイン設定されたプリセットのみ表示<br>
          メイン設定がない場合はエラーメッセージが表示されます。<br>
          <strong>全体モード</strong>: チャット・インチャット・VCの合算レベル表示（メーター1本）<br>
          <strong>VC/チャットモード</strong>: チャットXP・VC経験値を個別表示（メーター2本）<br>
          <strong>インチャットモード</strong>: 通常チャット・VC内チャット・VCの3系統を独立表示（メーター3本）<br>
          <strong>カスタマイズ:</strong> 追加機能「🎴 ランクカード設定」で背景画像・パーツごとの色・表示を変更できます（設定しなくても画像で表示）。詳しくは <a href="#rank-card-settings">🎴 ランクカード設定</a> を参照
        </div>
        <div class="cmd-meta"><span class="tag tag-user">全員</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ランキング [period]</div>
        <div class="cmd-desc">
          サーバー内のXPランキングTOP10を表示します。<br>
          プリセット一覧がページネーションで表示され、
          ✅ 選択ボタンでランキングの種別と期間を設定して実行します。<br>
          種別: 全て / チャット / VC / インチャット<br>
          期間: 週間 / 月間（省略時は全期間、Modal内で変更可能）<br>
          <strong>0XPのユーザーは表示されません。</strong>
        </div>
        <div class="cmd-meta"><span class="tag tag-user">全員</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/ランク設定</div>
        <div class="cmd-desc">
          ランクシステムの設定パネルを開きます。<br>
          プリセットの「📌 設置」からランク確認パネルを設定できます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="alert alert-info">
        <p><strong>🏆 ランク確認パネル</strong></p>
        <ul>
          <li>プリセットごとにパネルのタイトル・色・説明を設定し、複数チャンネルへ設置できます。</li>
          <li>「✅確認」を押すと、そのプリセットのランクカードを表示します。</li>
          <li><code>/ランク</code> が表示するのは⭐メイン設定のプリセットですが、パネルは
          プリセットごとに設置できるため、<strong>メイン設定以外のランクも確認</strong>できます。</li>
          <li>吊り下げを有効にすると、チャンネルへの投稿から10秒後に吊り下げパネルを更新します。同一チャンネルに複数設置されている場合はまとめて再投稿します。</li>
          <li>設置先を未選択で送信すると、設置済みの吊り下げパネルを解除します。</li>
          <li>設置可能なチャンネルはテキストチャンネルとスレッドです（VC等は選択できません）。</li>
        </ul>
      </div>

      <!-- ============================================================ -->
      <!-- 設定パネル項目一覧 -->
      <!-- ============================================================ -->
      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ランク設定画面のプレビュー",
  "screens": [
    {
      "tab": "プリセット一覧",
      "channel": "ランク設定",
      "embed": {
        "title": "🏆 メインプリセット",
        "desc": "ID: `1` | 🟢 アクティブ",
        "color": "green",
        "fields": [
          {"name": "有効な機能", "value": "💬 チャット計測<br>🎤 VC計測<br>📅 XPキャップ設定"},
          {"name": "基本設定", "value": "🟢 チャット計測<br>🟢 VC計測"}
        ],
        "footer": "1/3 | 有効化 2/3"
      },
      "buttons": [
        {"label": "📋 新規作成"},
        {"label": "✏️ 編集", "style": "primary"},
        {"label": "📌 設置", "style": "green"},
        {"label": "🎭 現在レベルのロール反映", "style": "green"},
        {"label": "🗑️ 削除", "style": "danger"},
        {"label": "❌ 閉じる", "style": "danger"}
      ],
      "caption": "▲ <code>/ランク設定</code> で開くプリセット一覧。プリセットはページ送りで1件ずつ表示されます。"
    },
    {
      "tab": "設定エディタ",
      "channel": "ランク設定",
      "embed": {
        "title": "📝 メインプリセット を編集中",
        "desc": "🟢 プリセット有効 | ⭐ メイン設定 | ✅ 保存済み | 🟢 2/3",
        "fields": [
          {"name": "基本設定", "value": "🟢 チャット計測<br>🟢 VC計測<br>🔀 XP集計: <strong>全体</strong>"}
        ]
      },
      "select": "🔧 追加機能を選択（複数可）",
      "buttons": [
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "🧮 成長時間を試算"},
        {"label": "↩️ 戻る"}
      ],
      "caption": "▲ プリセットの編集画面。もう一方のSelect「📋 設定を選択」から詳細設定を開きます。"
    },
    {
      "tab": "ランクカード設定",
      "channel": "ランク設定",
      "avatar": "🎴",
      "embed": {
        "title": "🎴 ランクカード設定",
        "desc": "### 🖼️ 背景・画像<br>背景画像：<code>未設定</code><br><br>### 🎚️ ゲージ<br>ゲージ色：<code>#00BFFF</code>",
        "fields": [
          {"name": "非表示", "value": "<code>なし</code>"}
        ]
      },
      "buttons": [
        {"label": "🎚️ ゲージ設定", "style": "primary"},
        {"label": "🎨 アイコン色", "style": "primary"},
        {"label": "⚙️ その他設定", "style": "primary"},
        {"label": "🖼️ 背景・画像"},
        {"label": "🔒 非表示設定"},
        {"label": "📋 コピー"},
        {"label": "📥 貼り付け"},
        {"label": "💾 保存", "style": "green"},
        {"label": "↩️ 戻る"}
      ],
      "caption": "▲ エディタの「🎴 ランクカード設定」から開くパネル。設定変更はプレビューに即時反映されます。"
    }
  ]
}
        </script>
      </div>

      <h2>設定パネル項目一覧</h2>
      <p>
        <code>/ランク設定</code> で開く設定パネルでは、
        2つのSelectメニューとアクションボタンで設定を変更できます。<br>
        <strong>上のSelect</strong>: 追加機能のON/OFF（複数選択可）<br>
        <strong>下のSelect</strong>: 各項目の詳細設定<br>
        設定項目を選ぶとModalが開くか、直接値が切り替わります。
      </p>
      <p>
        プリセット一覧の<strong>現在レベルのロール反映</strong>を押すと、
        そのプリセットのメンバー全員を対象に、
        現在のレベルで条件を満たすロールを付与します。
        <strong>ランクロール制御</strong>は付与ロール、
        <strong>ランクロール高度制御</strong>は付与・剥奪の
        両方を反映します（剥奪は高度制御の「剥奪ロール」のみ）。
        ロール設定を後から追加した場合に使用してください。
        レベルアップ時にも同じ判定でロール操作が行われます。
      </p>

      <div class="alert alert-info">
        <p><strong>🧮 到達時間の試算:</strong>
        設定プレビューには、現在の計算設定でどれぐらいの時間で
        どれぐらいのレベルになるかを試算できるツールへのリンクが
        表示されます。運用によっては到達時間を秘匿したい場合があるため、
        一般公開ページではなく、リンクを知っている人だけが閲覧できます。</p>
      </div>
      <p>以下が設定可能な全項目です：</p>

      <div class="table-wrapper"><table>
        <thead><tr><th>項目</th><th>説明</th></tr></thead>
        <tbody>
          <tr><td>🟢 プリセット有効</td><td>プリセットのアクティブ状態を切り替え（同時に有効化できるのは<strong>最大3つまで</strong>）</td></tr>
          <tr><td>📛 設定名変更</td><td>プリセット名を設定（Modal）</td></tr>
          <tr><td>⭐ メイン設定</td><td>このプリセットをメインに設定。ONにすると他プリセットのメインは自動OFFに</td></tr>
          <tr><td>🔀 XP集計モード</td><td>クリックで combined/separate/inchat を循環</td></tr>
          <tr><td>💬🎤 XP統合設定</td><td>チャットXP・VC XP・ランダムモード・範囲・倍率を一括設定（Modal）</td></tr>
          <tr><td>🎯 ランダム数式設定</td><td>カスタム乱数計算式の設定（Modal）</td></tr>
          <tr><td>⏱️ クールダウン設定</td><td>チャットクールダウン秒数 + VC最小接続時間（分）を設定（Modal）</td></tr>
          <tr><td>📋 成長テンプレート選択</td><td>4種のテンプレートから選択（Select）</td></tr>
          <tr><td>📈 カスタム数式設定</td><td>カスタム成長曲線の数式を設定（Modal）</td></tr>
          <tr><td>📢 通知CH設定</td><td>レベルアップ通知の送信先CHを設定（Modal）</td></tr>
          <tr><td>🔝 上限Lv設定</td><td>最大到達レベルを設定（Modal）</td></tr>
          <tr><td>📋 ログ機能設定</td><td>ログ出力先をカテゴリ別に設定（下記参照）</td></tr>
          <tr><td>📥 CSV読み込み/書き出し</td><td>レベル・XPをCSVで入出力（下記参照）</td></tr>
        </tbody>
      </table></div>

      <!-- ============================================================ -->
      <!-- CSV読み込み/書き出し -->
      <!-- ============================================================ -->
      <h3>📥 CSV読み込み/書き出し</h3>
      <p>
        設定パネルの「📥 CSV読み込み/書き出し」から、
        ランクのレベル・XPをCSVで入出力できます。
      </p>
      <ul>
        <li><strong>CSV読み込み</strong>: ModalにCSVファイルを添付します。
          <code>user_id,text_level,voice_level</code> 形式では、
          反映先（VC／チャット／インチャット）をチェックボックスで選択し、
          <code>text_level</code> は選択した系統に反映されます（未選択なら破棄）。</li>
        <li><strong>CSV書き出し</strong>:
          <code>user_id,display_name,user_name,chat_level,chat_xp,inchat_level,inchat_xp,voice_level,voice_xp,total_level,total_xp</code>
          形式で出力します。</li>
        <li><strong>書き出しCSVの再読み込み</strong>:
          <code>chat_*</code>／<code>inchat_*</code> 列を含むCSVは、
          チェックボックスの状態にかかわらず<strong>チャット・インチャット・VCの全列をそのまま復元</strong>します。</li>
      </ul>

      <div class="command-block">
        <div class="cmd-name">/レベル設定 &lt;設定&gt; &lt;メンバー&gt; &lt;レベル&gt; [プリセット]</div>
        <div class="cmd-desc">
          指定メンバーの
          VC／チャット／インチャットのレベルを直接設定します。<br>
          <strong>設定</strong>: チャット / インチャット / VC<br>
          <strong>プリセット</strong>: 任意。省略時は⭐メイン設定のプリセットに反映されます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="command-block">
        <div class="cmd-name">/経験値設定 &lt;設定&gt; &lt;メンバー&gt; &lt;経験値&gt; [プリセット]</div>
        <div class="cmd-desc">
          指定メンバーの
          VC／チャット／インチャットの経験値を直接設定します。<br>
          <strong>設定</strong>: チャット / インチャット / VC<br>
          <strong>プリセット</strong>: 任意。省略時は⭐メイン設定のプリセットに反映されます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <div class="alert alert-warning">
        <p><strong>⚠️ 有効化上限:</strong>
        同時に有効化できるプリセットは<strong>最大3つまで</strong>です。
        4つ目以降を有効化するには、先に他のプリセットを
        無効化してください。</p>
      </div>

      <h3>拡張機能設定</h3>
      <p>
        拡張機能は上のSelectメニューからON/OFFを切り替えます。
        ONにすると下のSelectに詳細設定項目が出現します。
      </p>
      <div class="table-wrapper"><table>
        <thead><tr><th>機能</th><th>説明</th></tr></thead>
        <tbody>
          <tr><td>💬 チャット計測</td><td>チャットXPの計測ON/OFF</td></tr>
          <tr><td>🎤 VC計測</td><td>VC XPの計測ON/OFF</td></tr>
          <tr><td>#️⃣ チャットWH/BL設定</td><td>テキストCH/カテゴリの許可/拒否を設定（Modal）</td></tr>
          <tr><td>🎤 VC WH/BL設定</td><td>VC CH/カテゴリの許可/拒否を設定（Modal）</td></tr>
          <tr><td>📅 XPキャップ設定</td><td>日次・週次の獲得XP上限を設定（Modal）</td></tr>
          <tr><td>📝 ボーナス設定</td><td>文字数・添付・スタンプのボーナスXPを設定（Modal）</td></tr>
          <tr><td>🎤 VC条件設定</td><td>VC最小人数・同席者/本人ロール要件・人数不足時のXP倍率（Modal）</td></tr>
          <tr><td>🎁 初回1人目ボーナス(VC)</td><td>倍率・VC継続時間・リセット時刻・人数/VC数の上限（Modal）</td></tr>
          <tr><td>🎁 初回1人目ボーナス(TC)</td><td>倍率・リセット時刻・人数/TC数の上限（Modal）</td></tr>
          <tr><td>🎁 初回1人目ボーナス(インチャ)</td><td>倍率・リセット時刻・人数/TC数の上限（Modal）</td></tr>
          <tr><td>💬 チャット条件設定</td><td>チャット/インチャットXPの本人ロール要件（Modal）。VC専用設定では表示されません</td></tr>
          <tr><td>🚀 ブースト設定</td><td>イベントブーストのON/OFF・倍率・期間を設定（Modal）</td></tr>
          <tr><td>🏷️ サーバータグボーナス設定</td><td>サーバータグ表示時のXP倍率・1回あたり上限XPを設定（Modal）</td></tr>
          <tr><td>🟢 有効期間</td><td>ランク計測の有効期間を設定（Modal）</td></tr>
          <tr><td>🎭 ランクロール制御設定</td><td>レベル到達時のロール付与/剥奪を設定（Modal）</td></tr>
          <tr><td>🎭 ランクロール高度制御設定</td><td>複数ロールの段階的付与など高度設定（Modal）</td></tr>
          <tr><td>💬 カスタムメッセージ設定</td><td>レベルアップ時のカスタム通知メッセージを設定（Modal）</td></tr>
          <tr><td>🎴 ランクカード設定</td><td>背景画像のアップロード、パーツごとの色（ゲージ・アイコン・文字）、表示/非表示、プレビュー・保存・スタイルのコピー/貼り付けをまとめて設定するパネルを開きます。設定しなくても <code>/ランク</code> は画像式で表示されます</td></tr>
        </tbody>
      </table></div>

      <!-- ============================================================ -->
      <!-- メイン設定 -->
      <!-- ============================================================ -->
      <h2>⭐ メイン設定</h2>
      <p>
        複数のプリセットを作成できるランクシステムでは、
        <strong>メイン設定</strong>機能で
        <code>/ランク</code> コマンドの表示対象を1つに絞れます。
      </p>
      <div class="alert alert-info">
        <p><strong>💡 仕組み:</strong></p>
        <ul>
          <li>各プリセットのエディタ項目から「⭐ メイン設定」をONにできます</li>
          <li>メインをONにすると、他の全プリセットのメイン設定が自動的にOFFになります</li>
          <li><code>/ランク</code> コマンドはメイン設定されたプリセットのみ表示します</li>
          <li>メイン設定が1つもない場合、<code>/ランク</code> はエラーメッセージを表示します</li>
          <li>設定パネル上ではメイン設定のプリセットに ⭐ アイコンが表示されます</li>
          <li><code>/ランキング</code> やXP計測はメイン設定に関係なく全プリセットが動作します</li>
        </ul>
      </div>

      <!-- ============================================================ -->
      <!-- ログ設定 -->
      <!-- ============================================================ -->
      <h2>📋 ログ設定</h2>
      <p>
        ランクシステムの各イベントを特定のチャンネルにログ出力できます。
        <strong>5つのカテゴリ</strong>に分かれており、それぞれ個別に
        出力先チャンネルを設定可能です。
        設定されていないカテゴリはグローバル設定にフォールバックします。
      </p>

      <h3>ログカテゴリ一覧</h3>
      <div class="table-wrapper"><table>
        <thead><tr><th>カテゴリ</th><th>設定項目</th><th>説明</th></tr></thead>
        <tbody>
          <tr><td rowspan="1">🌐 グローバル</td><td>グローバルCH</td><td>他カテゴリ未設定時のフォールバック先</td></tr>
          <tr><td rowspan="3">📊 レベル</td><td>レベルアップ</td><td>レベルが上がったときのログ</td></tr>
          <tr><td>レベルダウン</td><td>レベルが下がったときのログ</td></tr>
          <tr><td>レベルキャップ</td><td>最大レベル到達時のログ</td></tr>
          <tr><td rowspan="4">🎭 ロール</td><td>ロール付与</td><td>ランクロールが付与されたときのログ</td></tr>
          <tr><td>ロール剥奪</td><td>ランクロールが剥奪されたときのログ</td></tr>
          <tr><td>高度付与</td><td>高度制御によるロール付与のログ</td></tr>
          <tr><td>高度剥奪</td><td>高度制御によるロール剥奪のログ</td></tr>
          <tr><td rowspan="2">⚡ XP</td><td>XPキャップ</td><td>XPキャップに達したときのログ</td></tr>
          <tr><td>VC/チャット条件</td><td>VC/チャット条件不適合でXP不付与のログ</td></tr>
          <tr><td rowspan="4">⚙️ システム</td><td>プリセット切替</td><td>メイン設定が切り替えられたときのログ</td></tr>
          <tr><td>設定変更</td><td>プリセット設定が変更されたときのログ</td></tr>
          <tr><td>エラー</td><td>ランクシステム内部でエラーが発生したときのログ</td></tr>
          <tr><td>警告</td><td>ランクシステムの警告事項のログ</td></tr>
        </tbody>
      </table></div>

      <h3>設定方法</h3>
      <ol>
        <li><code>/ランク設定</code> を実行</li>
        <li>プリセットのエディタを開く</li>
        <li>下のSelectで「📋 ログ機能設定」を選択</li>
        <li>ログ設定Viewでカテゴリを選択 → Modal内でChannelSelect</li>
        <li>未設定のカテゴリはグローバルCHにフォールバック</li>
        <li>全て未設定の場合はログは出力されません</li>
      </ol>

      <!-- ============================================================ -->
      <!-- ランク表示の例 -->
      <!-- ============================================================ -->
      <h2>ランク表示の例</h2>
      <p>
        <code>/ランク</code> を実行すると、以下のような
        <strong>画像式のランクカード</strong>が表示されます。
        XP集計モードに応じてメーターの本数が変化します。
      </p>

      <h3>全体モード（combined・メーター1本）</h3>
      <p><picture>
  <source srcset="../assets/img/rank_card_combined.webp" type="image/webp">
  <img src="../assets/img/rank_card_combined.png" alt="ランクカード（全体モード）" width="1100" height="420" loading="lazy" decoding="async" style="max-width:100%;height:auto;border:1px solid #ccc;border-radius:8px;">
</picture></p>

      <h3>VC/チャットモード（separate・メーター2本）</h3>
      <p><picture>
  <source srcset="../assets/img/rank_card_separate.webp" type="image/webp">
  <img src="../assets/img/rank_card_separate.png" alt="ランクカード（VC/チャットモード）" width="1100" height="420" loading="lazy" decoding="async" style="max-width:100%;height:auto;border:1px solid #ccc;border-radius:8px;">
</picture></p>

      <h3>インチャットモード（inchat・メーター3本）</h3>
      <p><picture>
  <source srcset="../assets/img/rank_card_inchat.webp" type="image/webp">
  <img src="../assets/img/rank_card_inchat.png" alt="ランクカード（インチャットモード）" width="1100" height="420" loading="lazy" decoding="async" style="max-width:100%;height:auto;border:1px solid #ccc;border-radius:8px;">
</picture></p>

      <div class="alert alert-info">
        <p><strong>💡 ランクカードの内容:</strong></p>
        <ul>
          <li><strong>左上</strong>: 丸抜きアイコン＋カラーリング（色はランクカード設定で変更可能）</li>
          <li><strong>中央上部</strong>: 表示名・ユーザー名（絵文字もカラーで表示）</li>
          <li><strong>表示名の文字補完</strong>: 日本語フォントに無い文字（「꒳」「❅」「⟡」などの記号・各国文字）も自動で判別して表示</li>
          <li><strong>アイコン下</strong>: 現在のランク名と、表示中の各系統レベルの合計（LVL＋数字）</li>
          <li><strong>各メーター直上</strong>: 系統別の順位・合計EXP</li>
          <li><strong>各メーター左側</strong>: 系統別のレベル（LVL＋数字）</li>
          <li><strong>メーター内</strong>: 現在Lv内XP / 次Lv必要XP（進捗%）</li>
          <li><strong>右下</strong>: 設定名（<code>/ランク設定</code> のプリセット名）</li>
          <li><strong>背景画像</strong>: ランクカード設定からアップロードして変更できます（下の「🎴 ランクカード設定」参照）</li>
        </ul>
      </div>

      <div class="alert alert-warning">
        <p><strong>🎴 表示の隠し方（ランクカード設定）:</strong></p>
        <ul>
          <li><strong>順位を隠す</strong>: 各メーター直上の順位表示自体を非表示にします</li>
          <li><strong>合計経験値を隠す</strong>: 各メーター直上の合計EXP表示自体を非表示にします</li>
          <li><strong>現在経験値を隠す</strong>: メーター内の現在Lv内XPを <code>???</code> にします</li>
          <li><strong>次レベル必要経験値を隠す</strong>: メーター内の次Lv必要XPを <code>???</code> にします</li>
          <li><strong>現在経験値と次レベル必要経験値の両方を隠す</strong>: メーター内は進捗%（例: <code>45%</code>）のみ表示されます</li>
        </ul>
      </div>

      <!-- ============================================================ -->
      <!-- ランクカード設定 -->
      <!-- ============================================================ -->
      <h2 id="rank-card-settings">🎴 ランクカード設定</h2>
      <p>
        <code>/ランク設定</code> の「設定を選択」から
        <strong>🎴 ランクカード設定</strong> を選ぶと、
        カードの見た目を設定するパネルが開きます。
        パネルには<strong>プレビュー</strong>が表示され、
        設定を変えるたびに自動で更新されます（保存前の内容も反映）。
      </p>

      <h3>ボタン一覧</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr><th>ボタン</th><th>内容</th></tr>
        </thead>
        <tbody>
          <tr><td>🎚️ ゲージ設定</td><td>レベル文字色／アイコン塗りつぶし色／ゲージ色／ゲージ内文字色／ゲージ背景色</td></tr>
          <tr><td>🎨 アイコン色</td><td>アイコン縁色／アイコン下レベル色／アイコン下ランク色／中央表示名色／中央名前色</td></tr>
          <tr><td>⚙️ その他設定</td><td>ゲージ上の順位（順位・合計の文字色）／右下の設定名の色</td></tr>
          <tr><td>🖼️ 背景・画像</td><td>背景画像のアップロード／背景を既定に戻す／全体文字色</td></tr>
          <tr><td>🔒 非表示設定</td><td>次レベル必要経験値／順位／合計経験値／現在経験値の表示切り替え</td></tr>
          <tr><td>📋 コピー</td><td>いまのスタイルをDMへ送信（別のプリセットや別サーバーへ移せます）</td></tr>
          <tr><td>📥 貼り付け</td><td>DMに届いた文字列を貼り付けて送信すると、まとめて反映</td></tr>
          <tr><td>💾 保存</td><td>この画面のまま設定を保存</td></tr>
          <tr><td>↩️ 戻る</td><td>プリセット編集画面へ戻る</td></tr>
        </tbody>
      </table></div>

      <h3>色の指定ルール</h3>
      <ul>
        <li>色は <code>#FFFFFF</code> のような<strong>カラーコード</strong>で入力します</li>
        <li>空欄にすると<strong>上位の設定</strong>が使われます（全体文字色 → カラーコード）</li>
        <li>ゲージ背景色を空欄にすると<strong>透明</strong>、アイコン塗りつぶし色を空欄にすると<strong>元の画像の色</strong>のままになります</li>
      </ul>

      <h3>背景画像</h3>
      <ul>
        <li>画像をアップロードすると、その画像が背景になります</li>
        <li>推奨比率は既定素材と同じ<strong>1100:420</strong>です（それ以外の比率の画像は自動でリサイズされます）</li>
        <li><strong>♻️ 背景を既定に戻す</strong>で元の背景に戻せます</li>
        <li>画像以外のファイルや大きすぎるファイルは登録されません</li>
        <li>アップロードした画像はサーバーごとの保存先チャンネルに保管されます（<code>/基本設定</code> の「🎴 ランクカード保存先」で変更可能。未設定時はグローバル設定 → 既定の保管庫の順で使われます）</li>
      </ul>

      <h3>スタイルのコピー／貼り付け</h3>
      <p>
        <strong>📋 コピー</strong> を押すと、現在のスタイルがDMに届きます。
        <strong>📥 貼り付け</strong> に張り付けて送信すると、一括で反映されます。
        別のプリセットや別サーバーへ見た目をそのまま移せます。
      </p>
      <pre><code>text=#FFFFFF,accent=#7289DA,gauge=#FF0000,label=#AA00AA,bg=https://...</code></pre>
      <ul>
        <li>未設定の項目は省略されます</li>
        <li>値だけをカンマ区切りで並べた<strong>位置指定</strong>にも対応（順序は <code>text, accent, gauge_level, gauge_icon, gauge, gauge_text, gauge_bg, icon_ring, icon_level, icon_rank, name, username, header, label</code>）</li>
        <li><code>bg=-</code> で背景を既定素材に戻す／<code>bg=（URL）</code> で背景を差し替え</li>
        <li>解釈できなかった値は反映されず、件数とともに通知されます</li>
      </ul>

      <!-- ============================================================ -->
      <!-- 注意事項 -->
      <!-- ============================================================ -->
      <h2>注意事項</h2>
      <ul>
        <li>BotユーザーのメッセージはXP計測の対象外です</li>
        <li>同じメッセージの連投はクールダウンで制限されます</li>
        <li>VCは2人以上で接続している場合のみXPが付与されます</li>
        <li>レベルアップ通知は設定したチャンネルに送信されます</li>
        <li>カスタム数式の結果が0以下になった場合、デフォルト式に戻ります</li>
        <li>XPキャップは日次リセット（0時）・週次リセット（月曜0時）でリセットされます</li>
        <li>CHフィルターはCH ID・カテゴリIDで指定します</li>
        <li><strong>VC最小接続時間のデフォルトは1分</strong>です。1分未満のVC接続ではXPが付与されません。0に設定すると比例計算になります</li>
        <li><strong>チャット/インチャット獲得ロール</strong>を設定すると、そのロールを持たないユーザーはXPを獲得できません</li>
        <li><strong>ランキングではXPが0のユーザーは表示されません</strong></li>
        <li><strong>期間ランキングの集計値</strong>はチャットXP＋インチャットXP＋VC経験値の合計から算出されます</li>
        <li>レベルは保存されず、全てXPからその場計算されます。数式を変更しても過去データとの整合性は保たれます</li>
      </ul>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script>
    (function() {
      const canvas = document.getElementById('growthChart');
      if (!canvas) return;

      // ---- 成長曲線の計算 ----
      // 各テンプレートの「次レベル必要XP」式から累積XPを計算
      function nextXpSmooth(l)   { return 5 * l * l + 50 * l; }
      function nextXpStandard(l) { return 5 * l * l + 50 * l + 100; }
      function nextXpLinear(l)   { return 30 * l + 20; }
      function nextXpGentle(l)   { return 3 * l * l + 30 * l + 15; }

      function cumulative(fn, maxLv) {
        const arr = [];
        let sum = 0;
        for (let lv = 1; lv <= maxLv; lv++) {
          sum += fn(lv);
          arr.push(sum);
        }
        return arr;
      }

      const maxLevel = 50;
      const labels = Array.from({length: maxLevel}, (_, i) => i + 1);
      const smoothData   = cumulative(nextXpSmooth,   maxLevel);
      const standardData = cumulative(nextXpStandard, maxLevel);
      const linearData   = cumulative(nextXpLinear,   maxLevel);
      const gentleData   = cumulative(nextXpGentle,   maxLevel);

      new Chart(canvas, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [
            {
              label: '🌱 スムーズ成長',
              data: smoothData,
              borderColor: '#4CAF50',
              backgroundColor: 'rgba(76,175,80,0.08)',
              borderWidth: 2.5,
              tension: 0.3,
              pointRadius: 0,
              fill: false
            },
            {
              label: '⚖️ 序盤ハードル+スムーズ成長',
              data: standardData,
              borderColor: '#FF9800',
              backgroundColor: 'rgba(255,152,0,0.08)',
              borderWidth: 2.5,
              tension: 0.3,
              pointRadius: 0,
              fill: false
            },
            {
              label: '📈 線形成長',
              data: linearData,
              borderColor: '#2196F3',
              backgroundColor: 'rgba(33,150,243,0.08)',
              borderWidth: 2.5,
              tension: 0.3,
              pointRadius: 0,
              fill: false
            },
            {
              label: '🍃 緩やか成長',
              data: gentleData,
              borderColor: '#9C27B0',
              backgroundColor: 'rgba(156,39,176,0.08)',
              borderWidth: 2.5,
              tension: 0.3,
              pointRadius: 0,
              fill: false
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false  // 凡例はHTML側の chart-legend で表示
            },
            tooltip: {
              callbacks: {
                label: function(ctx) {
                  return ctx.dataset.label + ': ' + ctx.parsed.y.toLocaleString() + ' XP';
                }
              }
            }
          },
          scales: {
            x: {
              title: { display: true, text: 'レベル', font: { size: 13 } },
              grid: { color: 'rgba(200,200,200,0.15)' }
            },
            y: {
              title: { display: true, text: '累積XP', font: { size: 13 } },
              ticks: { callback: v => v.toLocaleString() },
              grid: { color: 'rgba(200,200,200,0.15)' }
            }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          }
        }
      });
    })();
  </script>
</body>
</html>
