<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>サーバースペック - Cultivate ドキュメント</title>
<meta name="description" content="サーバースペック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="サーバースペック - Cultivate ドキュメント">
<meta property="og:description" content="サーバースペック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/server-spec">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="サーバースペック - Cultivate ドキュメント">
<meta name="twitter:description" content="サーバースペック - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta name="twitter:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<link rel="icon" type="image/svg+xml"
      href="./assets/img/favicon.svg">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="./../assets/fonts/noto-sans-jp-400.woff2?v=1">
<link rel="preload" as="font" type="font/woff2" crossorigin
      href="./../assets/fonts/noto-sans-jp-700.woff2?v=1">
<link rel="stylesheet"
      href="./assets/css/style.css?v=0">
<script src="./assets/js/main.js?v=0"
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
    <a href="./"><span class="nav-icon">🏠</span>トップ</a>
    <a href="./getting-started"><span class="nav-icon">🚀</span>導入方法</a>
    <a href="./commands"><span class="nav-icon">📜</span>コマンド一覧</a>
    <a href="./faq"><span class="nav-icon">❓</span>FAQ</a>
    <a href="./server-spec"><span class="nav-icon">🖥️</span>サーバースペック</a>

    <div class="nav-section">運営系機能</div>
    <!-- <a href="./features/role-panel"><span class="nav-icon">👤</span>役職パネル</a> -->
    <a href="./features/settings"><span class="nav-icon">⚙️</span>設定パネル</a>
    <a href="./features/welcome-message"><span class="nav-icon">👋</span>ウェルカムメッセージ</a>
    <a href="./features/boost-message"><span class="nav-icon">🚀</span>ブーストメッセージ</a>
    <a href="./features/bump-notice"><span class="nav-icon">🔔</span>BUMP通知</a>
    <a href="./features/sticky"><span class="nav-icon">📌</span>吊下げメッセージ</a>
    <a href="./features/category-name"><span class="nav-icon">📂</span>カテゴリ名設定</a>
    <a href="./features/role-check"><span class="nav-icon">🛂</span>必須ロール確認</a>
    <a href="./features/server-cooperation"><span class="nav-icon">🔗</span>サーバー連携</a>
    <a href="./features/role-sync"><span class="nav-icon">🎭</span>ロール同期</a>
    <a href="./features/log"><span class="nav-icon">🗂️</span>ログ</a>
    <a href="./features/auto-kick"><span class="nav-icon">🦵</span>自動KICK</a>
    <a href="./features/dm-friend-certification"><span class="nav-icon">🤝</span>DM/フレンド許可取り</a>
    <a href="./features/author-settings"><span class="nav-icon">👤</span>投稿者設定</a>
    <!-- <a href="./features/ch-role"><span class="nav-icon">📝</span>自動ロール付与</a> -->
    <a href="./features/auto-reaction"><span class="nav-icon">😊</span>自動リアクション</a>
    <a href="./features/category-sync"><span class="nav-icon">📋</span>カテゴリ権限同期</a>
    <a href="./features/template-channel"><span class="nav-icon">📂</span>テンプレチャンネル設定</a>
    <a href="./features/period-message"><span class="nav-icon">⏰</span>定期メッセージ</a>
    <a href="./features/delien-calendar"><span class="nav-icon">📅</span>でりえんカレンダー</a>
    <a href="./features/recruitment"><span class="nav-icon">🔱</span>裏募集</a>
    <a href="./features/secret-delivery"><span class="nav-icon">💌</span>ひみつ便</a>

    <div class="nav-section">VC系機能</div>
    <a href="./features/back-2shot"><span class="nav-icon">🔒</span>裏2shot</a>
    <a href="./features/sleep"><span class="nav-icon">💤</span>寝落ち送り</a>
    <a href="./features/vc-control"><span class="nav-icon">🎤</span>VC制御</a>
    <a href="./features/vc-counter"><span class="nav-icon">📊</span>VCカウンター</a>
    <a href="./features/inchat-clean"><span class="nav-icon">🧹</span>インチャ掃除</a>

    <div class="nav-section">ユーザー機能</div>
    <a href="./features/profile"><span class="nav-icon">🖼️</span>プロフィール(v1)</a>
    <a href="./features/profile-v2"><span class="nav-icon">🆕</span>プロフィール v2</a>
    <a href="./features/profile-judging"><span class="nav-icon">🧑‍⚖️</span>プロフ審査</a>
    <a href="./features/profile-template-check"><span class="nav-icon">📝</span>プロフテンプレ</a>
    <a href="./features/reaction"><span class="nav-icon">❤️</span>プロフリアクション</a>
    <a href="./features/rank"><span class="nav-icon">🏆</span>ランクシステム</a>
    <a href="./features/schedule-message"><span class="nav-icon">📅</span>予約投稿</a>
    <a href="./features/self-message-delete"><span class="nav-icon">🗑️</span>自己メッセージ削除</a>

    <div class="nav-section">🎲 ゲーム・ユーティリティ</div>
    <a href="./features/king-game"><span class="nav-icon">👑</span>王様ゲーム</a>
    <a href="./features/spectate-panel"><span class="nav-icon">👀</span>見学パネル</a>
    <a href="./features/timer"><span class="nav-icon">⏰</span>タイマー</a>
    <a href="./features/dice"><span class="nav-icon">🎲</span>ダイス</a>

    <div class="nav-section">その他</div>
    <a href="./updates"><span class="nav-icon">📋</span>更新履歴</a>
    <a href="./known-issues"><span class="nav-icon">⚠️</span>既知の不具合</a>
    <a href="./features/spoiler-check"><span class="nav-icon">🔞</span>スポイラー判定</a>
    <a href="./features/command-prefix"><span class="nav-icon">⌨️</span>接頭辞変更</a>
    <!-- <a href="./features/analytics"><span class="nav-icon">📊</span>アナリティクス</a> -->
    <a href="./features/mbti"><span class="nav-icon">🧠</span>MBTI機能</a>
    <!-- <a href="./features/character"><span class="nav-icon">🎭</span>キャラクター設定</a> -->
  </nav>
</aside>


  <main class="main-content">
    <div class="topbar">
  <div class="page-title">サーバースペック - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🖥️</div>
        <h1>サーバースペック</h1>
        <p>Cultivate サーバー運営に使用している PC・回線環境</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 サーバー構成について</strong>
        「サーバーPC (m1)」がメインの Discord 用サーバーです。
        「サーバーPC (m2)」はその他の用途で運用中です。</p>
      </div>

      <h2>サーバーPC (m1)</h2>
      <p>
        担当: 各Botの運営・管理
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>パーツ</th>
            <th>製品名</th>
            <th>備考</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>SSD</td>
            <td>
              Western Digital WD Red SATA SSD 1TB
              （WDS100T1R0A-EC SA500）
            </td>
            <td>読取最大 560MB/s / 書込最大 530MB/s・NAS メーカー保証5年</td>
          </tr>
          <tr>
            <td>CPU</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>メモリ</td>
            <td>
              CORSAIR VENGEANCE LPX 16GB（8GB×2枚）
              CMK16GX4M2D3600C18
            </td>
            <td>DDR4-3600MHz</td>
          </tr>
          <tr>
            <td>メモリ</td>
            <td>
              CORSAIR VENGEANCE LPX 16GB（8GB×2枚）
              CMK16GX4M2E3200C16
            </td>
            <td>DDR4-3200MHz（合計 32GB）</td>
          </tr>
          <tr>
            <td>マザーボード</td>
            <td>MSI PRO B660M-P DDR4</td>
            <td>Micro-ATX・Intel B660 チップセット・第12世代 CPU（LGA1700）対応</td>
          </tr>
          <tr>
            <td>電源</td>
            <td>Corsair RM650x 650W（CP-9020198-JP）</td>
            <td>80PLUS Gold 認証・フルモジュラー ATX・2021 モデル</td>
          </tr>
          <tr>
            <td>CPUクーラー</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>ケース</td>
            <td>Scythe 強冷却 ATX ミドルタワーケース「旋風」（SCY-CFS3-BK）</td>
            <td></td>
          </tr>
        </tbody>
      </table></div>

      <h2>サーバーPC (m2)</h2>
      <p>
        担当: その他
      </p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>パーツ</th>
            <th>製品名</th>
            <th>備考</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>SSD</td>
            <td>Kingston SSD A400 480GB（SA400S37/480G）</td>
            <td>2.5 インチ 7mm SATA3・3D NAND 採用・3年保証</td>
          </tr>
          <tr>
            <td>CPU</td>
            <td>Intel Core i7-860</td>
            <td></td>
          </tr>
          <tr>
            <td>メモリ</td>
            <td>調査中（2GB×4）</td>
            <td></td>
          </tr>
          <tr>
            <td>マザーボード</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>電源</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>CPUクーラー</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>ケース</td>
            <td>調査中</td>
            <td></td>
          </tr>
        </tbody>
      </table></div>

      <h2>回線環境</h2>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>製品名</th>
            <th>備考</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>プロバイダー</td>
            <td>ahamo光 10GB</td>
            <td></td>
          </tr>
          <tr>
            <td>ルーター</td>
            <td>調査中</td>
            <td></td>
          </tr>
          <tr>
            <td>スイッチングハブ</td>
            <td>LSW6-GT-5ESL/NBK</td>
            <td></td>
          </tr>
        </tbody>
      </table></div>

    </div>
  </main>
</body>
</html>
