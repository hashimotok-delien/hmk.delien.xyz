<!DOCTYPE html>
<html lang="ja">
<?php $ROOT = '..'; $PAGE_TITLE = 'アナリティクス - Cultivate ドキュメント'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include __DIR__ . '/../assets/include/header.php'; ?>
</head>
<body>
  <?php include __DIR__ . '/../assets/include/sidebar.php'; ?>

  <main class="main-content">
    <?php include __DIR__ . '/../assets/include/topbar.php'; ?>

    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📊</div>
        <h1>アナリティクス</h1>
        <p>サーバーのデータをグラフで可視化</p>
      </div>

      <h2>概要</h2>
      <p>
        アナリティクス機能は、サーバーの各種データをグラフで表示する機能です。
        期間ごとのメンバー数・参加退会・アクティビティ・チャンネル別投稿数、
        性別比率やロール別の推移、ランキング、招待リンク別の参加者数を
        1つの画面でまとめて確認できます。
      </p>

      <h2>コマンド</h2>
      <pre><code>/アナリティクス 表示</code></pre>

      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>説明</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>概要</td>
            <td>最新メンバー数・期間中の純増減・総投稿数・前期間比・増減率・アクティブ率と推移グラフ</td>
          </tr>
          <tr>
            <td>メンバー構成</td>
            <td>性別比率と、選択したロールのメンバー数・投稿数推移・アクティブ率</td>
          </tr>
          <tr>
            <td>活動内訳</td>
            <td>日別人数、曜日・時間帯ヒートマップ、チャンネル別投稿・参加人数・反応、VC別人数・滞在時間・最大同接、急成長・過疎化</td>
          </tr>
          <tr>
            <td>ランキング</td>
            <td>話しかけ王・リアクション王・被リアクション・絵文字・ランクXPの上位10件、全員のXP活動量比較（日別推移・期間別合計・構成比）</td>
          </tr>
          <tr>
            <td>招待</td>
            <td>招待リンク別の累計・選択期間の参加者数</td>
          </tr>
          <tr>
            <td>メンバー個人分析</td>
            <td>投稿・リアクション・被リアクション・被メンション・VC滞在時間</td>
          </tr>
          <tr>
            <td>交流ネットワーク</td>
            <td>メンションやリアクションの送信者・相手・回数を示す図と一覧</td>
          </tr>
        </tbody>
      </table></div>

      <p>
        画面下部の選択メニューから集計期間・ロール・チャンネル・
        メンバー・ランクXPの期間を切り替えられます。全ページからCSVを取得できます。カスタム期間はモーダルで入力します。
      </p>

      <pre><code>/アナリティクス 設定</code></pre>
      <p>
        性別ロール・集計対象チャンネル/ロール・自動記録 ON/OFF・招待追跡 ON/OFF などを設定できます。日次・週次レポートは初期OFFです。非公開チャンネルを指定すると毎日または月曜日の朝5時に集計結果を配信します。
      </p>

      <div class="alert alert-info">
        <p><strong>💡 情報:</strong> 全コマンドは管理者のみ実行できます。</p>
      </div>

      <?php include __DIR__ . '/../assets/include/footer.php'; ?>
    </div>
  </main>
</body>
</html>
