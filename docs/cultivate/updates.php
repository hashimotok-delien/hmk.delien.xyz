<!DOCTYPE html>
<html lang="ja">
<?php $ROOT = '.'; $PAGE_TITLE = '更新履歴 - Cultivate ドキュメント'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include __DIR__ . '/assets/include/header.php'; ?>
</head>
<body>
  <?php include __DIR__ . '/assets/include/sidebar.php'; ?>

  <main class="main-content">
    <?php include __DIR__ . '/assets/include/topbar.php'; ?>

    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">📋</div>
        <h1>更新履歴</h1>
        <p>Cultivate のアップデート情報</p>
      </div>

      <!-- ========================================================= -->
      <!-- フィルター -->
      <!-- ========================================================= -->

      <div class="filter-bar">
        <span class="filter-label">🔍 絞り込み：</span>
        <button class="filter-tag active" data-filter="all">すべて</button>
        <button class="filter-tag" data-filter="feature">
          <span class="tag tag-feature">新機能 / 機能改善</span>
        </button>
        <button class="filter-tag" data-filter="bug">
          <span class="tag tag-bug">バグ修正</span>
        </button>
        <button class="filter-tag" data-filter="rank">
          <span class="tag tag-rank">ランク</span>
        </button>
        <button class="filter-tag" data-filter="profile">
          <span class="tag tag-profile">プロフィール</span>
        </button>
        <button class="filter-tag" data-filter="info">
          <span class="tag tag-info">システム</span>
        </button>
      </div>

      <!-- ========================================================= -->
      <!-- v1.11.0 — 設定パネルをComponent V2に刷新・カスタムルームパネル改善・ランク／プロフィール不具合修正 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.11.0</div>
        <p class="version-date">2027年1月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            設定パネルをComponent V2に刷新
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              プロフィール v2・基本設定・ブーストメッセージ・ウェルカムメッセージ・
              BUMP通知・自動リアクション・ログ・自動KICK・メインサーバー退出時キック・
              画像スポイラー判定・サーバー連携・チャンネル投稿時ロール・プレミアム管理・
              でりえんカレンダー・カスタムルームパネルの設定画面をComponent V2に変更しました
            </li>
            <li>
              一覧は1ページ1件で表示され、右上の <code>⋯</code> から
              新規作成・編集・削除などの操作を行えます
            </li>
            <li>
              各一覧パネルに右上メニューの案内文を追加しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🎛️</div>
        <div class="update-body">
          <div class="update-title">
            カスタムルームパネルを追加（新機能）
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              指定カテゴリ内のVCに人が入ると、
              インチャに操作パネルを自動投稿します
            </li>
            <li>
              チャンネル編集Modalから、チャンネル名・絵文字・
              人数上限・ビットレートを変更できます
            </li>
            <li>
              ステータス変更は専用ボタン＋専用Modal、
              カテゴリ移動はパネルのボタンから行えます
            </li>
            <li>
              ノック部屋：在室者を部屋ユーザーとして保存し、
              未登録者の入室を切断します。
              ノックボタンは専用の吊り下げメッセージで表示します
            </li>
            <li>
              寝落ち送り機能と連携できます
            </li>
            <li>
              絵文字とVC名の間には空白を入れないようにしました
              （入力欄の先頭に空白を入れた場合はそのまま保持されます）
            </li>
            <li>
              人数上限の入力欄に現在値を既定値として設定し、
              絵文字の順序違いのみは変更なしとして扱います
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🧹</div>
        <div class="update-body">
          <div class="update-title">
            指定チャンネルの投稿自動削除
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              特定チャンネルに投稿されたメッセージを自動で削除します
            </li>
            <li>
              吊り下げ（スティッキー）メッセージのみ削除対象外です
            </li>
            <li>
              ピン留め通知などのシステムメッセージは対象外です
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            プロフィール v2：表示されない・表示が遅い問題を修正
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              DB取得時に有効な設定のチャンネルへ絞り込み、
              候補ごとのメッセージ取得による逐次確認を廃止しました
            </li>
            <li>
              プロフィール保存時のデータ欠落により、移行後に
              2件目以降の保存が失敗していた問題を修正しました
            </li>
            <li>
              起動時に一度だけ全サーバーのプロフィールを再読み込みする
              仕組みを追加しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム：XPキャップ・VC計測の不具合を修正
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              日次・週次XPキャップを累計XPではなく期間ごとの獲得XPで
              判定するよう修正しました
            </li>
            <li>
              VC時間計測モードでレベルアップが反映されない問題を修正しました
            </li>
            <li>
              VC計測の再判定・精算処理を見直し、
              条件を満たさない時間の遡及加算・二重加算を防止しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="info">
        <div class="update-icon">🔔</div>
        <div class="update-body">
          <div class="update-title">
            複数Bot環境で通知が重複しないよう改善
            <span class="update-date">2027/01/01</span>
            <span class="tag tag-info">システム</span>
          </div>
          <ul>
            <li>
              BUMP通知・定期メッセージ・予約投稿・タイマー・
              でりえんカレンダー・プレミアム管理・ランクの期間通知・
              プロフィール v2 の処理を MongoDB 上で排他制御するようにしました
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.10.3 — スティッキー連投セーフガード・ランクボーナス設定基盤・カラーピッカー対応 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.10.3</div>
        <p class="version-date">2026年12月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🧷</div>
        <div class="update-body">
          <div class="update-title">
            スティッキー：連投時の一時的なレート制限セーフガードを追加
            <span class="update-date">2026/12/24</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              5秒間に5件以上の投稿を検知すると、
              サーバー単位でセーフガードを有効にします
            </li>
            <li>
              セーフガード中はスティッキー更新を最低10秒間隔に制限します
            </li>
            <li>
              投稿が収まって10秒経過すると自動で解除され、
              元の投稿回数・秒数設定へ復帰します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム：ボーナス設定の複数設定基盤を追加
            <span class="update-date">2026/12/24</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              これまでのボーナス設定は「チャット・加算式」の設定1件として
              自動的に引き継がれます
            </li>
            <li>
              設定ごとに種別・方式・倍率・対象カテゴリー／チャンネル
              （ホワイトリスト・ブラックリスト）を保存できる形式に整理しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            プロフィール v2：VCインチャにプロフが表示されない人がいる問題を修正
            <span class="update-date">2026/12/24</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              VCインチャ設定が複数あるとき、別のVC向けの設定が先に選ばれてしまい、
              VCインチャにプロフが表示されない人がいる問題を修正しました
            </li>
            <li>
              「プロフなしメッセージ」がONの設定があると、
              実際のプロフを持つ設定より先にそちらが使われてしまう問題を
              修正しました
            </li>
            <li>
              プロフィール設定の「🗳️ 全読み込み」は、保存済みのメッセージを
              スキップして新しいメッセージだけを保存するようにしました
              （保存件数も表示されます）
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🎨</div>
        <div class="update-body">
          <div class="update-title">
            色の設定をカラーピッカーから選べるように変更
            <span class="update-date">2026/12/24</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              カラーコードを手入力していた色設定を、
              カラーピッカーから色を選ぶ形式に変更しました
            </li>
            <li>
              対象: スティッキー・定期メッセージ・プロフィール審査・
              プロフィール v2・ランクカード／ランクパネル／高度ランキング・
              秘密便・交流スタンプラリー・募集・ロール確認・
              DMフレンド認証・入場審査・裏2shot
            </li>
            <li>
              これまで設定した色はそのまま引き継がれます
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.10.2 — 交流スタンプラリーの一括設定・VC計測の修正 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.10.2</div>
        <p class="version-date">2026年12月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🔢</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：スタンプ座標の「🔢 一括設定」
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              スタンプ座標設定画面に「🔢 一括設定」を追加
            </li>
            <li>
              拡大率・縦個数・横個数・縦px・横pxをまとめて入力すると、
              左上から右へ順に並べたグリッド座標を自動生成します
            </li>
            <li>
              生成した座標を各ロールグループへ順番に割り当てます
              （縦個数を超えるグループは続けて下の行へ）
            </li>
            <li>
              設定後はプレビューが自動で更新されます
              （保存は今までどおり保存ボタンから）
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：VCに居続けている間も再判定するように変更
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              入室時に1回だけ判定していたのを、在室中は5秒間隔で継続判定します
            </li>
            <li>
              未取得グループごとに同席時間を計測し、条件を満たした時点で
              グループ単位で付与します
            </li>
            <li>
              自分と同じスタンプグループ（同MBTIなど）の相手も交流相手として
              カウントします（自分自身のみ除外）
            </li>
            <li>
              Bot再起動時、既存VCに居るメンバーの計測を自動で再開します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：スタンプの進捗表示をバー付きに変更
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              「現在 3 / 16  達成率 18.8%」の下に、
              達成度に応じたバーを表示します
            </li>
            <li>
              0%はすべて <code>░</code>、100%はすべて <code>█</code>（24文字）で、
              左から少しずつ埋まります
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            投稿者設定・交流スタンプラリー：画像が表示されない問題を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              画像URLと保存先メッセージIDを保存し、表示時にメッセージIDから
              添付URLを取得し直すようにしました
            </li>
            <li>
              添付URLの署名が失効しても、メッセージが残っていれば
              画像を表示できます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランク：VC計測まわりの不具合を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              時間計測モードで、猶予切れ後の復帰時に経過分を加算せず
              猶予分だけを差し引いていたため、VC経験値が過剰に減る問題を
              修正しました
            </li>
            <li>
              通常VC XPモードで、5分周期の加算と退出時の精算が同じ区間を
              二重付与し得る競合を修正しました
            </li>
            <li>
              時間計測モードで、VCのロール要件（同席者・本人ロール）が
              判定されていなかった問題を修正しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランク：VCの計測時間が実際より極端に多く表示される問題を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              時間計測を ON にしたときに、以前のVC経験値が「時間」として
              表示されてしまう問題を修正しました（切替時は0から計測します）
            </li>
            <li>
              再起動や処理の重なりで、同じ時間が二重に加算されることがある
              問題を修正しました
            </li>
            <li>
              すでに大きく表示されている記録は、高度ランキング設定の
              「🗑️ VC計測時間を全リセット」で0からやり直せます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：スタンプが貯まらないことがある問題を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              ミュート・デフ・カメラ・配信の切り替えで計測がリセットされない
              ようになりました
            </li>
            <li>
              「VC退出時に経過時間をリセットする」を OFF にすると、
              離席中は加算せず、同じVCに戻れば続きから計測します
            </li>
            <li>
              対象カテゴリ・対象VCは、どちらかに一致すれば対象になります
            </li>
            <li>
              設定を保存する前に変更が反映されてしまう問題を修正
            </li>
            <li>
              設定を削除した後にスタンプが付与される問題を修正
            </li>
            <li>
              新規設定の作成をキャンセルしたときに空の設定が残る問題を修正
            </li>
            <li>
              スタンプの達成率が 100% を超えて表示されることがある問題を修正
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：スタンプが付与されないことがある問題を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              交流時間を0分に設定するとスタンプが付与されない問題を修正しました
            </li>
            <li>
              同じVCを対象とする複数プリセットがすべて計測されるようにしました
            </li>
            <li>
              設定を保存・新規作成した時点で、
              既にVCに居るメンバーの計測を開始します
            </li>
            <li>
              ステージチャンネルも計測・起動時復元の対象に追加しました
            </li>
            <li>
              同席時間を実際の経過時間で加算するようにしました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：設定変更や再読み込みまわりの不具合を修正
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              設定（交流時間・退出時リセット）を変更しても、
              VCに居続けているメンバーの計測に反映されない問題を修正しました
            </li>
            <li>
              「取得済みグループは再計測しない」設定が効かない問題を修正しました
            </li>
            <li>
              ロールグループ未設定でも空の計測タスクが残る問題を修正しました
            </li>
            <li>
              Cogリロード時に旧計測タスクが残り、
              二重計測し得る問題を修正しました
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.10.1 — メンバーログ・VC時間計測・高度ランキング・交流スタンプラリー強化 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.10.1</div>
        <p class="version-date">2026年12月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：ミュート等で計測を止めるか選べるようになりました
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              「ミュート中」「スピーカーミュート中」「配信中」を
              個別に ON/OFF できます
            </li>
            <li>
              ON の間は時間が加算されず、解除すると続きから計測します
              （既定はすべて OFF）
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🔍</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：パネルに「🔍交流相手検索」ボタンを追加
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              押すとスタンプの確認に加えて、グループごとの交流相手が表示されます
            </li>
            <li>
              獲得済みは相手のメンションとプロフへのリンク、
              未獲得は「未獲得」と表示されます
            </li>
            <li>
              結果は押した人にだけ表示されます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🗂</div>
        <div class="update-body">
          <div class="update-title">
            メンバーログ：サーバー間の参加履歴ログと自動ロール付与
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              指定ロールを一定期間保持したメンバーを記録できます
              （連続／累積）
            </li>
            <li>
              記録元で発行したトークンを連携先サーバーで登録すると、
              条件を達成したメンバーへ自動でロールを付与します
            </li>
            <li>
              <code>/メンバーログ設定</code> から、記録元リスト・連携先リンク・
              記録一覧／検索・除外管理・CSV出力・公開パネル・ログ設定を
              管理できます
            </li>
            <li>
              退出済みメンバーも ID／名前で検索して、
              記録の削除や除外ができます
            </li>
            <li>
              記録・付与・除外などの操作はログチャンネルへ
              取消ボタン付きで通知します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">⏱️</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム：VC会議時間の計測（時間計測モード）
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              ランク設定に「⏱️ 時間計測(VC)」を追加。
              VCにいた時間をそのまま記録できます
            </li>
            <li>
              1レベルに必要な時間（既定：1時間）／計測を始めるまでの
              継続時間（既定：3分）／再開の猶予（既定：60秒）
            </li>
            <li>
              「ミュート」「スピーカーミュート」「配信」を
              一時停止の条件にするか、それぞれ選べます
            </li>
            <li>
              チャット・インチャットは今までどおり成長テンプレートを使用
              （VCだけ時間制）
            </li>
            <li>
              VCは時間で表示されます（例：<code>3時間42分</code>）。
              時間が0ならLv0、1時間でLv1のイメージ
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム：高度ランキング設定
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <strong>個人ランキングパネル</strong>：投稿先チャンネル・タイトル・色を設定、
              上位10位まで表示、「🔎 自分の順位を確認」ボタンつき
            </li>
            <li>
              <strong>グループ設定</strong>：最大10グループをページ送りで追加・編集・削除
              （グループ名／対象ロール最大25件／タイトル／色／表示順）
            </li>
            <li>
              <strong>グループパネル</strong>：全グループを1つのメッセージにまとめて表示
              （グループごとに上位3位まで）
            </li>
            <li>
              <strong>グループ平均ランキングパネル</strong>：
              グループごとの平均時間で順位を表示（表示ON/OFF・タイトル・色を設定）
            </li>
            <li>
              ランキングの名前は、プロフィール機能がある場合は
              プロフィールへのリンクになります
            </li>
            <li>
              パネルは30分ごとに自動更新（未投稿なら初回に投稿）、
              下に最終更新日時を表示
            </li>
            <li>
              記録が0の人は表示せず、全員が0の間は「⏳ 集計中」と表示します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：獲得ログとパネルの安定化
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              スタンプが押されたタイミングで、設定したログチャンネルへ
              獲得ログを送信します
            </li>
            <li>
              設定画面に「📋 獲得ログ」ボタンを追加（チャンネル指定／解除）
            </li>
            <li>
              同時に複数のスタンプを獲得した場合は1通にまとめて通知し、
              交流相手と達成数もあわせて表示します
            </li>
            <li>
              パネル設置チャンネルに投稿が集中しても、
              パネルが二重投稿・消失しないよう改善しました
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：スタンプ表示とユーザー操作
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              パネルのスタンプ表示を見直し、見出しを「○○さんのスタンプ」に変更、
              進捗は「現在: 3 / 16 (18.8%)」の形式で表示します
            </li>
            <li>
              設定一覧に「👤 ユーザー操作」ボタンを追加（管理者限定）。
              「確認 / 追加 / 削除 / リセット」が使えます
            </li>
            <li>
              全スタンプ達成時に、ログチャンネルと本人のDMへ
              コンプリート通知を送信します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            交流スタンプラリー：計測条件のON/OFF
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              設定画面に「🧩 詳細条件」ボタンを追加
            </li>
            <li>
              BOTアカウントを計測対象外にする（既定ON）／
              AFKチャンネルでは計測しない（既定ON）／
              取得済みグループは再計測しない（既定ON）／
              VC退出時に経過時間をリセットする（既定ON）
            </li>
            <li>
              「退出時リセット」をOFFにすると、退出しても経過時間を保持します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            バックグラウンド処理の安定性向上
            <span class="update-date">2026/12/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              プロフィール・審査・アナリティクス連携などのバックグラウンド処理が
              意図せず中断したり、エラーを取りこぼしたりしないよう改善しました
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.10.0 — ひみつ便 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.10.0</div>
        <p class="version-date">2026年12月</p>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">💌</div>
        <div class="update-body">
          <div class="update-title">
            ひみつ便機能を追加
            <span class="update-date">2026/12/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              メンバーごとの<strong>プロフィールパネル</strong>から、
              本人へメッセージを送れるようになりました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/ひみつ便設定</code> で
              通知方法（DM / スレッド / DM→スレッド）・
              パネルEmbed・ボタン（絵文字／文字／色）・
              メッセージ入力の有無などを設定できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/ひみつ便パネル送信</code> で
              チャンネル・所持ロール・ユーザーを指定してパネルを送信
              （未指定時は実行者がいるVCのメンバー全員）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              届いたひみつ便には<strong>送信者情報</strong>
              （表示名・名前・ID・プロフィールリンク）を添付
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              受け取った側は<strong>削除・返信</strong>が可能。
              返信後は受信メッセージに結果を追記してボタンを削除
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              送信先チャンネルを<strong>固定</strong>でき、
              <strong>指定したVC・カテゴリに入室したら自動でパネルを送信</strong>
              する設定を追加（WL / BL 対応）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <a href="features/secret-delivery">
                詳しい使い方はこちら
              </a>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🔔</div>
        <div class="update-body">
          <div class="update-title">
            リアクション通知設定を追加
            <span class="update-date">2026/12/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/リアクション通知設定</code> で
              設定の一覧・新規作成・編集・削除ができます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              設定名／対象チャンネル／対象絵文字（複数行・空欄で全て）／
              送信先チャンネル（未設定ならDM）／送信時本文を設定できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              プロフィールv2導入時は<strong>プロフカード</strong>、
              未導入時はプロフカード風のEmbedで通知します
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              通知には<strong>押下された絵文字・投稿者へのメンション・
              メッセージリンク・送信時本文</strong>を表示します
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            プロフィールカードの色設定を改善
            <span class="update-date">2026/12/01</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              固定色と<strong>色参照ロールを併用</strong>できるようになりました
            </li>
            <li>
              色参照ロールが設定されている場合は
              <strong>ロールの色を優先</strong>して使用します
            </li>
            <li>
              メンバーがいずれの対象ロールも持っていない場合は
              <strong>固定色</strong>を使用します
            </li>
            <li>
              <a href="features/profile-v2">
                詳しい使い方はこちら
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.9 — VCインチャのプロフィールカードが残る問題・フォーラム作成エラーを修正 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.9</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            VCインチャのプロフィールカードが残る問題を修正
            <span class="update-date">2026/11/26</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              VCへの<strong>入室と退出がほぼ同時</strong>に起きたとき、
              プロフィールカードが削除されずに残ることがある問題を修正しました
            </li>
            <li>
              退出やVCの移動が先に処理された場合は、
              あとから表示されたカードを自動で削除します
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug info">
        <div class="update-icon">📂</div>
        <div class="update-body">
          <div class="update-title">
            テンプレチャンネル設定でフォーラムチャンネルを作成できない問題を修正
            <span class="update-date">2026/11/26</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              「📄 テンプレ設定」で<strong>フォーラム</strong>タイプのチャンネルを登録し、
              「🚀 作成」を実行するとエラーになり作成できなかった問題を修正しました
            </li>
            <li>
              テキスト／VC／フォーラム／ステージの
              すべてのタイプで一括作成できるようになりました
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.8 — 画像の期限切れ対策・スタンプ座標の一括設定 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.8</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="bug rank">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            期限切れで画像が表示されなくなる問題を修正
            <span class="update-date">2026/11/23</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              🏆 <strong>ランクカードのカスタム背景</strong>：
              背景画像のリンクが期限切れになっても、
              保存先メッセージから自動で取得し直します
            </li>
            <li>
              📢 <strong>サーバー宣伝パネルのサムネイル</strong>：
              画像リンクが期限切れになると、
              元の投稿メッセージから自動で取得し直します
            </li>
            <li>
              今後アップロードする画像は、保存先メッセージIDも
              あわせて記録するため、期限切れ時も復元できます
              （ランクカード背景・投稿者設定・交流スタンプラリー）
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="info">
        <div class="update-icon">🧾</div>
        <div class="update-body">
          <div class="update-title">
            エラーログを専用ファイルに保存
            <span class="update-date">2026/11/23</span>
            <span class="tag tag-info">システム</span>
          </div>
          <ul>
            <li>
              警告（WARNING）以上だけを専用ファイルに記録し、
              通常の情報ログとは分けて確認できるようになりました
            </li>
            <li>
              例外発生時は、原因調査に必要な詳細情報も記録されます
            </li>
            <li>
              日次で自動的に切り替え・圧縮され、
              古いログは自動削除されます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="profile feature">
        <div class="update-icon">🧩</div>
        <div class="update-body">
          <div class="update-title">
            プロフィールv2を単体で運用しやすく
            <span class="update-date">2026/11/23</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              プロフィールv2を単体でも運用できるよう整理しました
            </li>
            <li>
              プロフィールv1を導入していないサーバーでも、
              プロフィールv2が動作するようになりました
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.7 — ランクカードのカスタマイズ強化・ロール操作の安定化 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.7</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🎴</div>
        <div class="update-body">
          <div class="update-title">
            ランクカードの見た目を自由にカスタマイズ
            <span class="update-date">2026/11/18</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/ランク設定</code> の「設定を選択」で
              <strong>🎴 ランクカード設定</strong> を選ぶと、
              カードの見た目を設定するパネルが開きます
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              <strong>背景画像</strong>をアップロードして差し替えられます
              （推奨比率は既定素材と同じ <strong>1100:420</strong>。
              それ以外の比率の画像は自動でリサイズされます）
            </li>
            <li>
              パーツごとに色を指定できます
              （<code>#FFFFFF</code> のようなカラーコードで入力）
              <ul>
                <li>
                  🎚️ ゲージ設定：レベル文字色／アイコン塗りつぶし色／
                  ゲージ色／ゲージ内文字色／ゲージ背景色
                </li>
                <li>
                  🎨 アイコン色：アイコン縁色／アイコン下レベル色／
                  アイコン下ランク色／中央表示名色／中央名前色
                </li>
                <li>
                  ⚙️ その他設定：ゲージ上の順位／右下の設定名
                </li>
              </ul>
            </li>
            <li>
              空欄にした項目は上位の設定（全体文字色 → カラーコード）が
              使われます。ゲージ背景色を空欄にすると透明、
              アイコン塗りつぶし色を空欄にすると元の画像の色のままになります
            </li>
            <li>
              設定パネルには<strong>プレビュー</strong>が表示され、
              設定を変えるたびに自動で更新されます
              （保存前の内容も反映されます）
            </li>
            <li>
              <strong>💾 保存</strong>でその場で保存、
              <strong>📋 コピー</strong>でいまのスタイルをDMへ送信、
              <strong>📥 貼り付け</strong>で受け取った文字列を
              まとめて反映できます
              （別のプリセットや別サーバーへ見た目を移せます）
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏅</div>
        <div class="update-body">
          <div class="update-title">
            ランクカードに現在のランク名と設定名を表示
            <span class="update-date">2026/11/18</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              ランクロール制御で設定した<strong>現在のランク名</strong>を
              アイコンの下に表示します
            </li>
            <li>
              カードの<strong>右下に設定名</strong>
              （<code>/ランク設定</code> のプリセット名）を表示します
            </li>
            <li>
              どちらも「非表示設定」から隠せます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🎤</div>
        <div class="update-body">
          <div class="update-title">
            VCホワリス／ブラリス：「同じ名前」のカテゴリ・VCも対象に
            <span class="update-date">2026/11/18</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              VCホワリス／ブラリス設定に、
              <strong>同じ名前のカテゴリ・VCも対象にする</strong>
              オプションを追加しました（4項目・初期設定はすべてOFF）
            </li>
            <li>
              他Botが自動で作るVC
              （カテゴリ内のチャンネルが増えると新しく作られるもの等）
              にも対応できます
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🛡️</div>
        <div class="update-body">
          <div class="update-title">
            ロールの付与・剥奪を安定化
            <span class="update-date">2026/11/18</span>
            <span class="tag tag-info">システム</span>
          </div>
          <ul>
            <li>
              短時間に大量のロール操作をしても失敗しにくいよう、
              順番待ちの仕組みを入れました
            </li>
            <li>
              複数ロールはまとめて1回で反映されます
            </li>
            <li>
              Botの権限より上にあるロールなど、
              <strong>操作できないロールはあらかじめ除外</strong>するため、
              1つのロールのせいで全部が失敗することがなくなります
            </li>
            <li>
              ボタン操作などは優先的に、
              ランクによる自動付与は後回しにして処理します
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.6 — 全体的なパフォーマンス向上 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.6</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="rank feature">
        <div class="update-icon">⚙</div>
        <div class="update-body">
          <div class="update-title">
            軽微な修正
            <span class="update-date">2026/11/17</span>
            <span class="tag tag-system">システム</span>
          </div>
          <ul>
            <li>
              全体的な処理を高速化するために軽微な修正
              <span class="tag tag-system">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.5 — ランク VC経験値の付与間隔変更・期間ランキングログ改善 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.5</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="rank feature">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランク — VC経験値の付与間隔を5分に変更
            <span class="update-date">2026/11/16</span>
            <span class="tag tag-rank">ランク</span>
          </div>
          <ul>
            <li>
              VC接続中のXP付与が<strong>1分ごと → 5分ごと</strong>に
              なりました。人数不足時のXP倍率（例: 0.1）を掛けても
              端数切り捨てでほぼ0にならずに付与されます
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              付与間隔の変更に合わせ、整合性チェックによる
              時刻リセットを<strong>起動時のみ</strong>に限定しました
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              併せて、<strong>VC最小接続時間</strong>の切断時判定が
              常に0分扱いになっていた問題も修正しました
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="rank feature">
        <div class="update-icon">📊</div>
        <div class="update-body">
          <div class="update-title">
            週間・月間ランキングログを期間前後のレベル比較つきに
            <span class="update-date">2026/11/16</span>
            <span class="tag tag-rank">ランク</span>
          </div>
          <ul>
            <li>
              レベルが変わらなかったメンバーも、
              期間内の獲得XPと併せて表示されるようになりました
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <code>Lv.34 (112,509 XP) -&gt; Lv.35 (113,915 XP)</code>
              の形式で、期間前後のレベル・累積XPを併記します
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              右側にレベル推移アイコンを表示
              （上昇／変化なし／下降）
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              期間終了時に<strong>終了した期間</strong>のデータを参照するよう
              修正しました（従来は新しい期間を参照していました）
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              送信間隔・重複送信防止・本文長の上限を追加し、
              APIレート制限に配慮しました
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <code>/ランク設定</code>・<code>/ランキング</code> や
              プリセット作成／削除／戻る操作で、応答前に <code>defer</code>
              するよう修正しました（<code>10062 Unknown interaction</code> 対策）
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              VC XP付与・整合性チェックのループで都度イベントループへ
              制御を返すようにし、同期DBアクセスによる応答遅延を軽減しました
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="rank feature">
        <div class="update-icon">🎁</div>
        <div class="update-body">
          <div class="update-title">
            ランク — 初回1人目ボーナスを追加
            <span class="update-date">2026/11/16</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              その日<strong>最初のTC投稿／インチャット投稿</strong>、
              または<strong>VCに0人→1人で入室</strong>した際の獲得XPに
              倍率を掛けられるようになりました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              設定は<strong>VC／TC／インチャット</strong>の3項目に分かれ、
              それぞれ専用のModalで設定できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              VC: 倍率／<strong>VC継続時間（分）</strong>／リセット時刻／
              1日に何人／1日に何VC。
              TC・インチャット: 倍率／リセット時刻／
              1日に何人／1日に何TC
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              VCは<strong>1人でもセッションを作成</strong>し、
              1人で居た時間ぶん（最大: VC継続時間）を精算して付与します。
              2人目が入室した時点、または退出・移動した時点で
              それまでの接続時間ぶんを精算し、合計がVC継続時間に
              達するまで受給できます（例: 8分→精算、さらに2分→合計10分）。
              1分未満で切断した場合は枠を消費しません
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              人数上限は「1日に何人（全体）」と
              「1日に何VC/TC（VC・TCごとの人数）」の2種類です
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              リセット時刻を基準に「1日」を判定し、
              1日あたりの人数・チャンネル数の上限（既定1）を
              超えた場合は付与しません
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              VC専用設定ではVCのみ、XP集計モードが「全体」の場合は
              インチャット項目を表示しません
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              ONにした時点で<strong>倍率の初期値（2.0）</strong>が入り、
              各設定を変更してもOFFに戻りません。
              倍率がすべて1.0の場合はボーナスが付与されない旨を通知します
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.4 — ランク 通知CHスレッド対応・カスタムメッセージ・ログ出力 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.4</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランク — 通知CHのスレッド対応・カスタムメッセージ・ログ出力基盤
            <span class="update-date">2026/11/13</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              「📢 通知CH設定」で<strong>スレッド</strong>を通知先に
              指定できるようになりました
              （レベルアップ通知CH／ランクアップ通知CHの両方）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              アーカイブ済みのスレッドが指定されている場合は、
              復帰させてから通知を送信します
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>ランクアップ通知CH</strong>（合算XPのレベルアップ）を
              実装しました。トラックのレベルは据え置きで
              ランクだけが上がる場合も通知されます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              「💬 カスタムメッセージ設定」がレベルアップ通知に反映されます
              （チャット／インチャット／VC／ランク）。
              <code>{usermention}</code> <code>{username}</code>
              <code>{old_level}</code> <code>{new_level}</code>
              <code>{old_rank}</code> <code>{new_rank}</code> が使用できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              カスタム文面からのメンションはユーザーのみ有効で、
              <code>@everyone</code> やロールメンションは通知されません
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              「📋 ログ機能設定」の<strong>カテゴリ別チャンネルへ
              実際にログを出力</strong>する基盤を実装しました。
              レベルUP／DOWN／上限到達、ロール付与・剥奪（制御・高度制御）、
              XP上限到達、VC条件不達、プリセット切替、設定変更、
              エラー／警告、期間ランキングに対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              カテゴリ別CHが未設定の場合は
              <strong>「🌐 グローバルログCH」へ自動でフォールバック</strong>します
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              XP上限到達・VC条件不達のログは、同一日の重複出力を抑止します
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <code>/レベル設定</code>・<code>/経験値設定</code> による
              手動変更もレベルUP／DOWNとしてログに記録されます
              （実行者も併記）
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <a href="features/rank">
                詳しい使い方はこちら
              </a>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug rank">
        <div class="update-icon">🩹</div>
        <div class="update-body">
          <div class="update-title">
            通知CH・ログ設定でスレッドが選択済みとして表示されない不具合を修正
            <span class="update-date">2026/11/13</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              通知CHにスレッドを指定しても通知が送信されない不具合を
              修正しました
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              通知CH設定／ログ機能設定を開き直すとスレッドが未選択で表示され、
              そのまま保存すると設定が消えてしまう不具合を修正しました
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug info">
        <div class="update-icon">🗄️</div>
        <div class="update-body">
          <div class="update-title">
            データベース接続エラー時の安定性を改善
            <span class="update-date">2026/11/13</span>
            <span class="tag tag-info">システム</span>
          </div>
          <ul>
            <li>
              DBに接続できない場合でも、タイマー／吊り下げ機能の
              読み込みが失敗せず、処理ループも停止しないようになりました
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              接続エラーのログは60秒間隔に間引き、
              DB復旧後は自動で再試行します
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              <code>/タイマー</code> はDB停止時に登録できなかった旨を
              利用者へ通知します
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.3 — VCカウンター プリセットの複製 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.3</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📊</div>
        <div class="update-body">
          <div class="update-title">
            VCカウンター — プリセットの複製機能を追加
            <span class="update-date">2026/11/12</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/サーバーカウンター設定</code> のプリセット一覧に
              <strong>「📄 複製」</strong>ボタンを追加しました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              現在のページの設定（VC名テンプレート・対象VC・
              プレースホルダー）をそのまま複製して
              新しい設定を作成できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              複製時に<strong>VC・テンプレートのModal</strong>が開き、
              その場でテンプレートと対象VCを編集できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              複製した設定は<strong>必ず無効状態</strong>で作成されるため、
              元の設定が有効でもVC名の更新が競合しません
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              設定名は「〜のコピー」「〜のコピー2」…と
              重複しないよう自動で採番されます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <a href="features/vc-counter">
                詳しい使い方はこちら
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.2 — ランク CSV入出力 / レベル・経験値の直接設定 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.2</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランク — CSV読み込み/書き出しとレベル・経験値の直接設定
            <span class="update-date">2026/11/08</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/ランク設定</code> の各設定に
              <strong>「📥 CSV読み込み/書き出し」</strong>を追加しました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>CSV読み込み</strong>: ModalにCSVファイルを添付し、
              <code>text_level</code> の反映先（チャット／インチャット／VC）を
              チェックボックスで選択できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>CSV書き出し</strong>:
              全系統（チャット／インチャット／VC／合計）のレベル・XPを
              CSVで出力。書き出したCSVはそのまま読み込みでき、
              <strong>全列がそのまま復元</strong>されます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/レベル設定 &lt;設定&gt; &lt;メンバー&gt; &lt;レベル&gt; [プリセット]</code>
              を追加しました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/経験値設定 &lt;設定&gt; &lt;メンバー&gt; &lt;経験値&gt; [プリセット]</code>
              を追加しました。プリセットは任意で、省略時は⭐メイン設定の
              プリセットに反映されます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <a href="features/rank">
                詳しい使い方はこちら
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.1 — プロフ審査 問い合わせスレッド -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.1</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフ審査 — 問い合わせスレッドの招待範囲を修正
            <span class="update-date">2026/11/06</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              転送メッセージの<strong>「問い合わせ」ボタン</strong>で
              スレッドを作成した際、<strong>投票相手（対象者）まで
              招待されてしまう</strong>不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              スレッドの参加者は
              <strong>投票者と結果通知ロール（運営）のみ</strong>に変更
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.9.0 — 定期メッセージ / でりえんカレンダー / 自動KICK / 裏募集 / ロール同期 / ログ / ランク -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.9.0</div>
        <p class="version-date">2026年11月</p>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">⏰</div>
        <div class="update-body">
          <div class="update-title">
            定期メッセージ機能を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/定期メッセージ設定</code> コマンドで
              定期メッセージ設定を管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              指定チャンネル（TC / VC / ステージ / スレッド /
              フォーラムスレッド）へ一定間隔で自動投稿
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              送信後 <code>n</code> 秒での自動削除
              （<code>-1</code> で削除なし）や、
              再投稿時の元メッセージ削除に対応
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📅</div>
        <div class="update-body">
          <div class="update-title">
            でりえんカレンダー連携を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/でりえんカレンダー設定</code> コマンドで
              APIトークンの登録と、カレンダーごとの通知設定を
              管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              DeLien Calender の予定（作成・編集・削除・
              開始前リマインド）を指定チャンネルへ自動通知
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              投稿は「DeLien Calendar」名義のWebhookで行い、
              サーバーごとに投稿者名・アイコンを変更できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/でりえんカレンダー</code> で予定一覧を
              表示できます（今週／今月／今後30日／過去30日）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              APIトークンは登録した本人だけが表示・管理でき、
              カレンダー所有者がサーバーで共有したあとは
              そのサーバーの管理者なら誰でも設定を変更できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              トークンを削除しても各サーバーの共有設定は保持され、
              同じアカウントで再登録すると
              各サーバーでの操作なしに通知が再開します
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              通知本文を予定作成・編集・削除・開始前リマインドで
              個別に設定できます（空欄のイベントは本文なし）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              トークンを再登録するとその場で新しいトークンへ
              購読を貼り直し、旧トークンの購読は自動解除されます
              <span class="tag tag-bugfix">不具合修正</span>
            </li>
            <li>
              トークンを約20秒ごとにDBから読み直すため、
              再起動なしで最新のトークンに追従します
              <span class="tag tag-bugfix">不具合修正</span>
            </li>
            <li>
              古いトークンでの認証エラーが、差し替え後の新しい
              トークンを失効扱いしないようにしました
              <span class="tag tag-bugfix">不具合修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🦵</div>
        <div class="update-body">
          <div class="update-title">
            自動KICK機能を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/自動キック設定</code> コマンドで
              自動KICK設定を管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              参加から指定日数以上経過しても
              必須ロール（いずれか）を所持していないメンバーを
              自動でKICK
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              導入日時を設定すると、導入前に参加していたメンバーは
              導入日時から日数分後にKICK対象となり、
              導入直後の一斉KICKを防げます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/メインサーバー退出時キック設定</code> で、
              サーバー連携したメインサーバーから退出したメンバーを
              サブサーバーから自動KICK（自動KICKとは設定・保存先が
              独立／サーバー連携機能が必要）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              KICK前のDM通知・実行ログチャンネル・
              対象者プレビューに対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              必須ロールがサーバーから削除されている場合は
              そのロールを判定から除外し、実在する必須ロールが
              無い場合は判定をスキップ（全員KICKを防止）
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🎭</div>
        <div class="update-body">
          <div class="update-title">
            サーバー間ロール同期機能を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/ロール同期グループ</code> コマンドで、連携元サーバーの
              グループ（同期対象ロール・トークン）を作成できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/ロール同期設定</code> コマンドで、連携元グループと
              自サーバーのロールを紐づけたリンクを管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              連携元のロールを持つメンバーが参加すると、対応するロールを
              自動で付与します（付与のみ・剥奪はしません）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/ロール同期実行</code> で全メンバー／特定メンバーを
              手動同期できます（進捗表示・中断対応）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              APIレート制限に配慮し、1人ずつ順番に処理するため
              サーバーへの負荷を抑えます
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🗂️</div>
        <div class="update-body">
          <div class="update-title">
            ログ機能を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/ログ設定</code> コマンドで、全30種類の操作ログの
              取得・送信設定を管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              VC入退室・移動、BAN / KICK / タイムアウト、
              メッセージ削除・編集・一括削除、
              ロール付与・剥奪・管理、メンバー操作、
              チャンネル管理、招待リンク、絵文字・スタンプ管理に対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              「全体」「グループ単位」「イベント単位」の3段階で
              送信先チャンネルを設定可能
              （個別設定 &gt; グループ設定 &gt; 全体設定の順で適用）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              イベントごとのON/OFF、除外チャンネル・除外ロール
              （各最大10件）に対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              送信先チャンネルごとにWebhookを自動作成し、
              レート制限に配慮したキューで大量ログを安定送信
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              監査ログから実行者・理由を取得
              （権限がない場合は「不明」として記録を継続）
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🔱</div>
        <div class="update-body">
          <div class="update-title">
            裏募集機能を追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <code>/裏募集設定</code> コマンドで、募集文・対象ロール・
              通知先をまとめた募集プリセットを管理できます
              （新規作成・編集・削除）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/裏募集パネル設定</code> コマンドで、
              パネルプリセットを管理し、チャンネルへパネルを設置できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              パネルの「投稿 / 編集 / 削除」ボタンから募集を管理し、
              募集の「立候補 / 辞退」ボタンから立候補を受け付けます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              立候補の通知方法は「DM / スレッド / DM→スレッド」から
              選択でき、通知対象は複数登録できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              記名／匿名募集、選択式募集、複数立候補禁止、
              アピール文必須、複数宛先への募集に対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              日中／深夜の通知メンションロールと深夜時間帯を設定でき、
              深夜の立候補は深夜用のロールへメンションします
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              プリセット上限は無料 5 / プレミアム 20
              （パネルは無料 3 / プレミアム 10）
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏷️</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム — サーバータグボーナスを追加
            <span class="update-date">2026/11/01</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              プロフィールに自サーバーのサーバータグを表示している
              メンバーは、獲得XPが既定で<strong>1.5倍</strong>になります
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              対象はチャット・インチャット・VCのすべてのXP獲得
              （イベントブースト適用後に乗算）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              「XP倍率」と「1回あたり上限XP」を設定でき、
              上限で頭打ちにできます（<code>0</code> で無制限）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              既定はOFF。プリセット単位でON/OFF・倍率・上限を
              設定できるため、既存プリセットの挙動は変わりません
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.5 — 寝落ち送り / プロフテンプレ / プロフ審査 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.5</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">💤</div>
        <div class="update-body">
          <div class="update-title">
            寝落ち送り — コメント入力と設定の統合
            <span class="update-date">2026/10/28</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              プリセットごとに<strong>コメント入力</strong>
              （📝 必須 / 💬 任意 / 🚫 不要）を設定できるようになりました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              必須・任意の場合はコメント入力のモーダルが開き、
              コメントと送り結果を
              <strong>💬 送信チャンネル</strong>へ投稿します
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              送信チャンネル未設定の場合は、実行したチャンネル
              （VCのチャットなど）に実行者だけの表示で結果を出力
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              設定パネルのチャンネル設定（送信チャンネル・送り先VC）と
              ロール設定（送り・切断・拒否）を
              <strong>1つのモーダルでまとめて設定</strong>できるよう統合
              （現在の設定は初期選択済み）
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              寝落ち送りの結果を、メンション付きの返信から
              <strong>メンションなしの返信</strong>に変更し、
              コメント投稿時と同じ形式に統一
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">📝</div>
        <div class="update-body">
          <div class="update-title">
            プロフテンプレチェック — ロール制御の整理
            <span class="update-date">2026/10/28</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              合格時のロール操作は<strong>採用した1設定のみ</strong>行い、
              A合格 / B合格ロールの二重付与を防止
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              採用しなかった設定が不合格の場合は、その設定の
              違反ロール付与・合格ロール剥奪を行うように整理
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              「プロフィール設定」の紐付けに合わせ、
              <strong>投稿されたチャンネルに紐付く設定のみ</strong>で評価
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              定期チェックはメンバーごとの
              <strong>最新プロフ1件</strong>で判定
              （走査順による上書きを解消）
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフ審査 — 転送メッセージを編集する方式に変更
            <span class="update-date">2026/10/28</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              同じメンバーの転送メッセージが既にある場合は
              <strong>新規転送せず既存メッセージを更新</strong>
              （投票データはメンバー単位で引き継ぎ）
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              編集はデバウンス（1.5秒）と最小編集間隔（2.5秒）で
              レート制限に配慮
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              <code>429</code> 応答時は <code>retry_after</code> 待機して再試行
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフテンプレチェック — 合格時ロール付与／スレッド残存の修正
            <span class="update-date">2026/10/28</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              合格しているのに<strong>合格付与ロールが付与されない</strong>
              不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              プロフメッセージ削除時に
              <strong>テンプレチェックのスレッドが残る</strong>問題を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフ審査設定 — 保存・削除が失敗する不具合を修正
            <span class="update-date">2026/10/28</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              設定パネルの<strong>💾 保存 / 🗑️ 設定削除</strong>を
              押した際、<code>Unknown interaction</code> エラーで
              処理が中断され、設定が保存・削除されないことがある
              不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              <strong>管理メニュー / 投票 / 問い合わせ</strong>ボタンで
              <code>Interaction has already been acknowledged</code>
              エラーが記録される不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              パネル操作時は<strong>先に応答してから</strong>
              保存処理を行うよう変更し、DBへの書き込み中も
              他の操作が止まらないように改善
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              ボタン操作は<strong>interaction 単位で1回だけ処理</strong>
              されるようにし、二重応答を防止
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.4 — ランク / プロフ審査 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.4</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            ランクシステム — ランク確認パネルと経験値設定の拡張
            <span class="update-date">2026/10/23</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/ランク設定</code> から
              <strong>ランク確認パネル</strong>を設置できるようになりました
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              メイン設定のランクだけでなく、<code>/ランク</code> で
              <strong>すべてのランク設定</strong>のランク確認が可能に
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              VC人数が不足している場合（例: 1人待機）でも、
              設定した比率（<code>0.0～1.0</code>）で経験値を付与できるように対応
              （デフォルト <code>0.0</code> のため付与されないまま）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              経験値の付与条件を<strong>チャット条件</strong>と
              <strong>VC条件</strong>に分離
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <code>/ランク設定</code> の設定プレビューから、現在の計算設定で
              どれぐらいの時間でどれぐらいのレベルになるかを
              <strong>試算できるツールへのリンク</strong>を表示
              （運用によっては時間を秘匿したい場合があるため非公開ページ）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              ロール操作設定を後から追加した際に次回レベルアップまで
              反映されないため、手動で一括反映する
              <strong>「🎭 現在レベルのロール反映」</strong>ボタンを追加
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフ審査 — 管理メニュー設定を追加
            <span class="update-date">2026/10/23</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              「管理メニュー設定」を追加し、設定するとプロフ審査の
              転送メッセージに<strong>「管理メニュー」ボタン</strong>が
              表示されるように対応
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              「管理メニュー」ボタンから、設定に応じて
              <strong>プロフ投稿者のロール操作・指定メッセージの送信・KICK</strong>
              が行えるように対応
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフテンプレチェック — 設定解除時のエラーを修正
            <span class="update-date">2026/10/23</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              プロフ設定を複数選択している状態でいずれかを解除しようとすると
              「インタラクションに失敗しました」と表示されて
              解除できない問題を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.3 — 吊り下げ / プロフィール -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.3</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📌</div>
        <div class="update-body">
          <div class="update-title">
            吊り下げメッセージ — <code>/unsticky</code> を追加
            <span class="update-date">2026/10/20</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              実行チャンネルの吊下げメッセージを解除する
              <code>/unsticky</code> コマンドを追加
              （プレフィックスコマンド <code>!?unsticky</code> と同等）
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🌐</div>
        <div class="update-body">
          <div class="update-title">
            プロフィール — v2 対応
            <span class="update-date">2026/10/20</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/プロフィール保存</code> が、リンク先のチャンネルが
              プロフィール v2 の対象チャンネルの場合は
              <strong>v2 のプロフィールとして保存</strong>するように対応
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              <code>/プロフィール再表示</code> が、
              プロフィール v2 の VCインチャ設定があるサーバーでは
              <strong>v2 のプロフカードを再表示</strong>するように対応
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              v1 プロフィール設定が無いサーバーでは、
              プロフィール v2 設定メニューの
              「🔄 v1から移行」ボタンを<strong>非表示</strong>に
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフテンプレチェック — 合格時ロール付与の不具合修正
            <span class="update-date">2026/10/20</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              テンプレチェック合格時に
              <strong>合格付与ロールが正しく付与されない</strong>
              不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.2 — VCカウンター / ページジャンプ -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.2</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📊</div>
        <div class="update-body">
          <div class="update-title">
            VCカウンター機能 — 設定名を追加
            <span class="update-date">2026/10/13</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              各設定（プリセット）に<strong>設定名</strong>を
              付けられるように対応
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              ページジャンプでどの設定か判別できるようにするため、
              既存プリセットの設定名は VC名テンプレートの文字列へ移行
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">⚙️</div>
        <div class="update-body">
          <div class="update-title">
            ページジャンプの動作改善
            <span class="update-date">2026/10/13</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              各設定一覧などで実装されているページ切替のジャンプ機能を、
              <strong>あらゆるページに一気に移動</strong>できるように修正
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">📌</div>
        <div class="update-body">
          <div class="update-title">
            吊り下げ機能 — プレビュー表示の不具合修正
            <span class="update-date">2026/10/13</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              吊り下げ設定のプレビューで<strong>投稿者設定</strong>を
              使用している際に正しく表示されない問題を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🐛</div>
        <div class="update-body">
          <div class="update-title">
            埋め込みタイトルの改行によるエラーを修正
            <span class="update-date">2026/10/13</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              埋め込みのタイトルに改行を設定した際に
              エラーで処理ができなくなる不具合を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              Discord の仕様上は可能ですが設計上禁止のため、
              <strong>改行はすべて削除</strong>されます
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.1 — 自動リアクション設定 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.1</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">😊</div>
        <div class="update-body">
          <div class="update-title">
            自動リアクション設定コマンドを改善
            <span class="update-date">2026/10/10</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/自動リアクション設定</code> コマンドに
              <code>im_msg</code> パラメータを追加
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📅</div>
        <div class="update-body">
          <div class="update-title">
            予約投稿設定 — 編集画面の操作を改善
            <span class="update-date">2026/10/10</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              有効/無効の切り替えボタンが
              <strong>現在の状態（有効／無効）を表示</strong>する
              ように変更（押すと切り替わります）
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              「投稿先設定」で既存の投稿先チャンネルが
              <strong>セレクトの初期値として選択</strong>された
              状態で開くように変更
              （チャンネル名を直接入力する欄は廃止）
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug feature profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            プロフィール審査 — 選択肢の編集画面を刷新
            <span class="update-date">2026/10/10</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              選択肢のラベル・説明を編集しても
              <strong>過去の集計結果が維持されるよう修正</strong>
              （選択肢を内部IDで管理するよう変更）
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              選択肢を持つ質問の編集画面を
              <strong>1ページ1選択肢のページング式</strong>に刷新し、
              回答の情報を embed に整理して見やすく改善
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              「質問事項編集」「選択肢追加」は全ページ共通、
              「選択肢編集」「選択肢削除」は
              <strong>表示中のページの選択肢</strong>を操作
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              選択肢を削除して追加し直した場合は
              <strong>別の集計</strong>として扱われます
              （ラベル名を変えたいだけのときは「選択肢編集」を使用）
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              旧形式の設定・投票データは
              <strong>起動時に自動移行</strong>
              （選択肢への内部ID付与と、
              ラベルで保存されていた投票値のID変換）
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.8.0 — カテゴリ名設定 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.8.0</div>
        <p class="version-date">2026年10月</p>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📂</div>
        <div class="update-body">
          <div class="update-title">
            カテゴリ名設定機能を追加
            <span class="update-date">2026/10/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/カテゴリ名設定</code> コマンドで
              カテゴリ名を自動更新する設定を管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              テンプレート内の <code>{size}</code> が
              カテゴリ内のチャンネル数に置き換わり、
              5分に一度自動更新されます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              既存システムコグと同様のプリセットUIで、
              新規作成・編集・削除（YES/NO確認）に対応
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📂</div>
        <div class="update-body">
          <div class="update-title">
            テンプレチャンネル設定機能を追加
            <span class="update-date">2026/09/26</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/テンプレチャンネル設定</code> コマンドで
              チャンネル構成をテンプレート化して管理できます
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              テンプレートはユーザー単位で登録され、
              サーバーをまたいで使用可能
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              テキスト / VC / フォーラム / ステージの
              4タイプに対応し、指定カテゴリに一括作成
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.7.X — プロフィール審査機能の改善 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.7.X</div>
        <p class="version-date">2026年9月</p>
      </div>

      <div class="update-card" data-tags="feature bug">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            v1.7.X — プロフィール審査機能の改善
            <span class="update-date">2026/09/X</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <strong>転送設定</strong> →
              <strong>転送先・連携設定</strong> に
              <strong>自動転送しない</strong> 項目を追加。
              運営が指定したユーザーのみ審査を行うことが
              できるようになりました
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              プロフメッセージの右クリック（長押し）から
              <strong>アプリ</strong> →
              <strong>管理者オプション</strong> より
              <strong>プロフ関連</strong> →
              <strong>プロフ審査登録</strong> で手動登録可能
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              設定保存ボタンを押下しても即座に設定が
              反映されない問題の修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.7.1 — BUMP通知設定・家来コマンド -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.7.1</div>
        <p class="version-date">2026年9月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📲</div>
        <div class="update-body">
          <div class="update-title">
            v1.7.1 — BUMP通知設定・家来コマンド
            <span class="update-date">2026/09/03</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/bump通知設定</code> コマンドの追加
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              DISBOARD・ディス速の <code>/bump</code> や
              <code>/up</code> 実行時に2時間後通知する機能
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              何回Bumpしたかの計測機能
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/家来</code> コマンドの実装。
              <code>/王様</code> を使わなくても家来を
              出せるようになりました
              <span class="tag tag-feature">新機能</span>
            </li>
          </ul>
          <p class="update-note">
            ※リリース予定の物をリリースするのを忘れて
            いたため v1.7.1 でリリースしました。
          </p>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.7.0 — サーバー管理・お遊び機能 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.7.0</div>
        <p class="version-date">2026年9月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🗑️</div>
        <div class="update-body">
          <div class="update-title">
            v1.7.0 — サーバー管理・お遊び機能
            <span class="update-date">2026/09/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <strong>メッセージ削除系機能</strong>
              <ul>
                <li>
                  <code>/自己メッセージ削除</code> コマンドの実装
                  （⚠️ デフォルトではメッセージ管理権限必須）
                </li>
                <li>
                  <code>/インチャ掃除設定</code> コマンドの実装。
                  固定VCのインチャお掃除目的
                </li>
              </ul>
            </li>
            <li>
              <strong>🔰 ウェルカムメッセージ機能</strong>
              <ul>
                <li><code>/ウェルカムメッセージ設定</code> コマンドの実装</li>
              </ul>
            </li>
            <li>
              <strong>🕐 タイマーコマンド実装</strong>
              <ul>
                <li><code>/タイマー 180/1h30m10s</code> コマンドの実装</li>
              </ul>
            </li>
            <li>
              <strong>⚁ ダイスコマンド実装</strong>
              <ul>
                <li><code>/ダイス 1d100</code> の実装</li>
              </ul>
            </li>
            <li>
              <strong>👑 王様ゲームコマンド実装</strong>
              <ul>
                <li><code>/王様</code> コマンドの実装</li>
              </ul>
            </li>
            <li>
              <strong>👓 見学パネル</strong>
              <ul>
                <li><code>/見学パネル</code> コマンドの実装</li>
              </ul>
            </li>
            <li>
              <strong>😊 自動リアクション機能</strong>
              <ul>
                <li>
                  <code>/自動リアクション</code> コマンドでパラメータを
                  設定せずに実行すると解除・再付与ができるように修正
                </li>
                <li><code>解除</code> は従来通り設定の解除</li>
                <li>
                  <code>再付与</code> はリアクションを付与できていない
                  メッセージにリアクションを追加
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.6.4 — ランクカード「隠す系」オプション -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.6.4</div>
        <p class="version-date">2026年8月</p>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🎴</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.4 — ランクカード設定に「隠す系」オプションを追加
            <span class="update-date">2026/08/10</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              ランクカード設定（<code>/ランク設定</code>）から
              表示項目を個別に非表示にできるようになりました
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              <strong>次レベル必要経験値を隠す</strong>：メーター内の
              次Lv必要XPを <code>???</code> にします
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>順位を隠す</strong>：各メーター直上の順位表示を
              非表示にします
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>合計経験値を隠す</strong>：各メーター直上の
              合計EXP表示を非表示にします
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <strong>現在経験値を隠す</strong>：メーター内の
              現在Lv内XPを <code>???</code> にします
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              現在経験値と次レベル必要経験値を両方隠すと、
              メーター内は進捗%（例: <code>45%</code>）のみ表示されます
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📊</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.4 — VCカウンターの自動更新タイミングを改善
            <span class="update-date">2026/08/11</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              VCカウンターの自動更新タイミングを
              起動時刻基準から現在時刻基準に変更しました
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              毎時 <code>0分/10分/20分/30分/40分/50分</code> に更新されるため、
              Botの再起動後も更新時刻がずれません
              <span class="tag tag-feature">機能改善</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.6.3 — ランク日本語化・画像式表示 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.6.3</div>
        <p class="version-date">2026年8月</p>
      </div>

      <div class="update-card" data-tags="feature rank bug">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.3 — ランク関連コマンドの日本語化・画像式表示
            <span class="update-date">2026/08/10</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              ランク関連コマンドを日本語化しました
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              <code>/ランク</code> コマンドで表示される情報を
              画像式のランクカードに変更
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              ウェルカムカードの文字化けに対応
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.6.2 — 設定選択ページの操作性改善 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.6.2</div>
        <p class="version-date">2026年8月</p>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🧭</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.2 — 各種設定選択ページの操作性改善
            <span class="update-date">2026/08/05</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              いくつかの設定選択ページでページ表示ボタンを
              押下できるようになりました
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              これまで最初・前・次・最後（⏮️◀️▶️⏭️）でしか
              移動できなかったページを、セレクト式で
              任意のページにジャンプできるようになりました
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.6.1 — メッセージ削除システム -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.6.1</div>
        <p class="version-date">2026年8月</p>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🧹</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.1 — メッセージ削除システム
            <span class="update-date">2026/08/09</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/インチャ掃除設定</code> を追加。対象の VC / ステージ
              チャンネルが空になったら、チャンネル内のメッセージを
              自動削除します（管理者専用）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              掃除設定は複数プリセットを作成でき、設定名・対象チャンネル
              （複数選択可）・Bot を含むか・削除遅延秒数・有効/無効を
              1 つのモーダルで一括設定可能に
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              <code>/自己メッセージ削除</code> を追加。実行チャンネル内の
              自分のメッセージを一括削除します（誰でも実行可能）
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              掃除設定は DB に保存されるため、Bot の再起動後も
              設定と自動掃除が保持されます
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.6.x — 投稿者設定 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.6</div>
        <p class="version-date">2026年8月</p>
      </div>

      <div class="update-card" data-tags="feature info profile">
        <div class="update-icon">👤</div>
        <div class="update-body">
          <div class="update-title">
            v1.6.0 — 投稿者設定・プロフ審査連携
            <span class="update-date">2026/08/01</span>
            <span class="tag tag-feature">新機能 / 機能改善</span>
          </div>
          <ul>
            <li>
              <code>/投稿者設定</code> を追加。吊り下げや予約投稿で
              使える投稿者（表示名・アイコン）のプリセットを作成可能に
              <span class="tag tag-feature">新機能</span>
            </li>
            <li>
              吊り下げの編集から投稿者設定を行えるようになり、
              作成した投稿者プリセットを選択可能に
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              予約投稿の編集から投稿者設定を行えるようになり、
              作成した投稿者プリセットを選択可能に
              <span class="tag tag-feature">機能改善</span>
            </li>
            <li>
              プロフ審査とテンプレチェックを両方有効にしている
              チャンネルで、テンプレチェック合格後にプロフ審査を
              開始するように
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              プロフ転送メッセージが元メッセージを編集しても
              転送されない問題を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.5.x — コミュニティ機能拡充 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.5</div>
        <p class="version-date">2026年6月 〜 7月</p>
      </div>

      <div class="update-card" data-tags="bug rank profile">
        <div class="update-icon">🐛</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.9 — 各種バグ修正
            <span class="update-date">2026/07/23</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              ランク設定画面で設定名を変更できない問題を修正
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              ログ機能の設定後、他の設定が操作できなくなる問題を修正
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              ログ設定画面から戻ったあとに保存ボタンが
              反応しなくなる問題を修正
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              プロフ審査の「説明会開始」ボタンが
              正常に動作しない問題を修正
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              ランクのドキュメントに成長曲線グラフを追加
              <span class="tag tag-rank">ランク</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank info">
        <div class="update-icon">🔄</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.8 — VC整合性チェック
            <span class="update-date">2026/07/22</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              Bot起動時と5分おきに、VCセッションの
              整合性を自動チェックするように
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              Bot停止中にVCから抜けた人：
              XPを追加せずセッションのみ正しく削除
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              Bot停止中もVCに残っていた人：
              再開後のXPのみ正しく計測
              <span class="tag tag-rank">ランク</span>
            </li>
            <li>
              バージョン表記を改善
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug profile rank">
        <div class="update-icon">🐛</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.7 — バグ修正
            <span class="update-date">2026/07/21</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              VC退出時にプロフィールカードが消えない問題を修正
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              メッセージ情報を保存し、
              Bot再起動後も正しく削除できるように改善
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              「全て」ランキングが3種のXP合算で
              正しくソートされるように修正
              <span class="tag tag-rank">ランク</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature rank">
        <div class="update-icon">🏆</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.6 — ランクチャンネルフィルタ改善
            <span class="update-date">2026/07/20</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              チャンネル除外設定を
              ホワイトリスト / ブラックリスト方式に変更
              <span class="tag tag-rank">ランク</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">⚙️</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.5 — バージョン表記
            <span class="update-date">2026/07/17</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              Botの現在バージョンを表示する機能を追加
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🔌</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.4 — Bot再起動機能
            <span class="update-date">2026/07/16</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              管理パネルからBotを安全に再起動できるように
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📚</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.3 — ドキュメント拡充
            <span class="update-date">2026/07/09</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              プロフィールv2、ランクシステムなどの
              ヘルプページを大幅追加
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              API制限（レート制限）への対策を強化
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📊</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.2 — VCカウンター機能
            <span class="update-date">2026/07/05</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              VC名にメンバー数や役職数などを自動表示する
              カウンター機能を追加
            </li>
            <li>
              プレースホルダー機能で
              様々な統計値をVC名に表示可能に
            </li>
            <li>
              スレッド数・ステージチャンネル数にも対応
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">⚙️</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.1 — 設定管理の刷新
            <span class="update-date">2026/06/18</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              内部の設定管理の仕組みを刷新し安定性を向上
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🧑‍⚖️</div>
        <div class="update-body">
          <div class="update-title">
            v1.5.0 — プロフ審査 v2
            <span class="update-date">2026/06/16</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              プロフィール審査機能を全面刷新
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              審査フォームのUIと内部ロジックを改善
              <span class="tag tag-profile">プロフィール</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.4.x — 安定化・機能統合 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.4</div>
        <p class="version-date">2026年5月 〜 6月</p>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.5 — プロフィールv1改善
            <span class="update-date">2026/06/19</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              プロフィールv1に使用中設定の表示機能を追加
              <span class="tag tag-profile">プロフィール</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">💬</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.4 — 自動リアクション機能
            <span class="update-date">2026/06/13</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              メッセージ投稿時に自動で
              リアクションをつける機能を追加
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">📋</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.3 — ログシステム刷新
            <span class="update-date">2026/06/06</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              統合ロガーを導入し、
              エラー検知と通知の信頼性を向上
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="bug">
        <div class="update-icon">🐛</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.2 — スティッキー表示バグ修正
            <span class="update-date">2026/05/11</span>
            <span class="tag tag-bug">バグ修正</span>
          </div>
          <ul>
            <li>
              スティッキーメッセージの編集画面で
              親チャンネル未設定時に「none」と
              表示される問題を修正
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🎉</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.1 — キリ番通知機能
            <span class="update-date">2026/05/09</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              サーバーのメンバー数がキリ番（例: 100人）に
              達したときに通知する機能を追加
            </li>
            <li>
              各種ドキュメントを更新
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📌</div>
        <div class="update-body">
          <div class="update-title">
            v1.4.0 — スティッキー機能 安定版統合
            <span class="update-date">2026/05/04</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              開発版のスティッキーメッセージ機能を
              安定版に統合
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.3.x — システム統合 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.3</div>
        <p class="version-date">2026年3月 〜 4月</p>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            v1.3.5 — プロフィールシステム基盤
            <span class="update-date">2026/04/24</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              新プロフィールシステムの
              選択UIとテンプレート登録機能を追加
              <span class="tag tag-profile">プロフィール</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            v1.3.4 — プロフィールv2追加
            <span class="update-date">2026/04/22</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              プロフィールv2システムを追加
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              より柔軟なカスタマイズが可能に
              <span class="tag tag-profile">プロフィール</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature info">
        <div class="update-icon">🤖</div>
        <div class="update-body">
          <div class="update-title">
            v1.3.3 — Botステータス表示
            <span class="update-date">2026/04/19</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              Botの稼働状況を表示するステータス機能を追加
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">💤</div>
        <div class="update-body">
          <div class="update-title">
            v1.3.1 — 寝落ち送りv2
            <span class="update-date">2026/03/14</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              寝落ち送り機能の改良版を開発開始
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🔀</div>
        <div class="update-body">
          <div class="update-title">
            v1.3.0 — カテゴリ権限同期
            <span class="update-date">2026/03/10</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              カテゴリ内のチャンネル権限を一括で同期する
              コマンドを追加
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.2.x — プロフィール機能拡充 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.2</div>
        <p class="version-date">2026年1月 〜 2月</p>
      </div>

      <div class="update-card" data-tags="feature profile bug info">
        <div class="update-icon">🖼️</div>
        <div class="update-body">
          <div class="update-title">
            v1.2.3 〜 v1.2.8 — プロフィール機能拡充
            <span class="update-date">2026/01/18 〜 2026/02/09</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              プロフィールの保存・リンク再送機能を追加
              <span class="tag tag-profile">プロフィール</span>
            </li>
            <li>
              VCクライアント制御コマンドを追加
            </li>
            <li>
              裏2shot VC移動時のプロフィール表示問題を修正
              <span class="tag tag-bug">バグ修正</span>
            </li>
            <li>
              ドキュメントページを大幅追加
            </li>
            <li>
              Bot管理用コマンドを追加
              <span class="tag tag-info">システム</span>
            </li>
            <li>
              コード品質チェックを導入し安定性を向上
              <span class="tag tag-info">システム</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.1.x — コミュニティ機能拡充 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.1</div>
        <p class="version-date">2025年11月 〜 12月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🧠</div>
        <div class="update-body">
          <div class="update-title">
            v1.1.6 — MBTI相性診断
            <span class="update-date">2025/11/21</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              MBTIタイプをもとにした相性診断機能を追加
            </li>
            <li>
              メッセージ表示を改善
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📢</div>
        <div class="update-body">
          <div class="update-title">
            v1.1.4 〜 v1.1.5 — BUMP通知・プレビュー
            <span class="update-date">2025/11/15 〜 2025/11/20</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              DISBOARDのBUMP通知を設定できるように
            </li>
            <li>
              設定変更時のプレビュー表示機能を追加
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🎭</div>
        <div class="update-body">
          <div class="update-title">
            v1.1.0 〜 v1.1.3 — 役職パネル・UI改善
            <span class="update-date">2025/11/05 〜 2025/11/13</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              役職パネルに管理者向けオプションを追加
            </li>
            <li>
              スティッキーメッセージに
              ボタンを追加できるように
            </li>
            <li>
              コマンドの入力補完を改善
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature profile">
        <div class="update-icon">📅</div>
        <div class="update-body">
          <div class="update-title">
            v1.1.7 〜 v1.1.10 — カレンダーキック・プロフィール
            <span class="update-date">2025/11/23 〜 2025/12/18</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              指定時刻にVCメンバーを自動キックする機能を追加
            </li>
            <li>
              エラー発生時にユーザーへ分かりやすい
              メッセージを表示するように改善
            </li>
            <li>
              設定パネルの項目構成を改善
            </li>
            <li>
              プロフィールをスティッキーメッセージに
              表示する機能を追加
              <span class="tag tag-profile">プロフィール</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- v1.0.x — 初回リリース -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">v1.0</div>
        <p class="version-date">2025年10月</p>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📌</div>
        <div class="update-body">
          <div class="update-title">
            v1.0.5 — スティッキーメッセージ改良
            <span class="update-date">2025/10/28</span>
            <span class="tag tag-feature">機能改善</span>
          </div>
          <ul>
            <li>
              Bot再起動後もスティッキーメッセージが
              正しく復元されるように改善
            </li>
            <li>
              メッセージ表示を改善
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">🔒</div>
        <div class="update-body">
          <div class="update-title">
            v1.0.2 〜 v1.0.4 — 裏2shot機能
            <span class="update-date">2025/10/17 〜 2025/10/25</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              性別ロールに応じたプライベートVCを自動作成
            </li>
            <li>
              ノック（参加リクエスト）ボタン機能を追加
            </li>
            <li>
              不要になったVCを自動削除
            </li>
            <li>
              裏2shotの使い方ドキュメントを追加
            </li>
          </ul>
        </div>
      </div>

      <div class="update-card" data-tags="feature">
        <div class="update-icon">📌</div>
        <div class="update-body">
          <div class="update-title">
            v1.0.0 〜 v1.0.1 — 初回リリース
            <span class="update-date">2025/10/10 〜 2025/10/13</span>
            <span class="tag tag-feature">新機能</span>
          </div>
          <ul>
            <li>
              <strong>スティッキーメッセージ機能</strong> —
              指定チャンネルの最下部に常にメッセージを表示
            </li>
            <li>
              ドキュメントページ（トップページ・機能一覧）を公開
            </li>
          </ul>
        </div>
      </div>

      <!-- ========================================================= -->
      <!-- 開発準備期 -->
      <!-- ========================================================= -->

      <div class="update-version">
        <div class="version-badge">🏗️ 開発準備期</div>
        <p class="version-date">2025年7月 〜 9月</p>
      </div>

      <div class="update-card" data-tags="wip">
        <div class="update-icon">🚀</div>
        <div class="update-body">
          <div class="update-title">
            プロジェクト始動 〜 初回リリース前夜
            <span class="update-date">2025/07/30 〜 2025/09/30</span>
            <span class="tag tag-wip">開発中</span>
          </div>
          <ul>
            <li>
              2025年7月30日 — Cultivate Bot プロジェクト始動
            </li>
            <li>
              <strong>寝落ち送り機能</strong> —
              VCで寝落ちしたメンバーを専用VCに自動移動
            </li>
            <li>
              <strong>設定パネル</strong> —
              Bot設定を一元管理できる管理者パネルを追加
            </li>
          </ul>
        </div>
      </div>

      <div class="load-more">
        <button type="button" class="btn btn-outline"
                id="updates-load-more" hidden>
          もっと見る（残り <span data-remaining>0</span> バージョン）
        </button>
      </div>

      <!-- ========================================================= -->
      <!-- 凡例 -->
      <!-- ========================================================= -->

      <div class="legend-box">
        <strong>🏷️ タグ凡例</strong>
        <span class="tag tag-feature">新機能 / 機能改善</span>
        <span class="tag tag-bug">バグ修正</span>
        <span class="tag tag-rank">ランク</span>
        <span class="tag tag-profile">プロフィール</span>
        <span class="tag tag-info">システム</span>
      </div>

      <?php include __DIR__ . '/assets/include/footer.php'; ?>
    </div>
  </main>
</body>
</html>
