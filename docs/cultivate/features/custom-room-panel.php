<!DOCTYPE html>
<html lang="ja">
<?php $ROOT = '..'; $PAGE_TITLE = 'カスタムルームパネル - Cultivate ドキュメント'; ?>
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
        <div class="feature-icon">🎛️</div>
        <h1>カスタムルームパネル</h1>
        <p>指定カテゴリのVCに人が入ったとき、インチャへ操作パネルを自動投稿する機能</p>
      </div>

      <h2>概要</h2>
      <p>
        指定カテゴリ内の既存VCに人が初めて入ったとき、そのVCのインチャ（テキストチャット）に
        パネル（Embed＋ボタン）を自動投稿します。VC自体の作成は行わず、既存VCに対して動作します。
      </p>
      <ul>
        <li>設定はサーバーごとに複数保持でき、<code>/カスタムルームパネル設定</code>（管理者専用）で管理</li>
        <li>設定は MongoDB <code>custom_room_panel_settings</code> に保存</li>
        <li>ノック部屋の部屋ユーザーは MongoDB <code>custom_room_knock_members</code> に保存</li>
        <li>他システムコグとの連携（任意）: 寝落ち送り（<code>send_sleep_cog</code>）、プロフィールリンク（<code>profile_v2_cog</code>）</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "カスタムルームパネル設定画面のプレビュー",
  "screens": [
    {
      "v2": true,
      "tab": "設定一覧",
      "channel": "カスタムルームパネル設定",
      "avatar": "🎛️",
      "embed": {
        "title": "🎛️ サークル部屋",
        "desc": "ID: 1<br><strong>ステータス</strong>: ✅ 有効<br><strong>該当カテゴリ</strong>: #サークル<br><strong>非対象VC</strong>: 🔇 運営会議<br><strong>同名カテゴリ有効化</strong>: 🔴<br><strong>追加オプション</strong>: 📛 カスタムチャンネル名, 🚪 ノック部屋<br>ページ: 1/2<br><br><small class=\"dc-subtext\">-# 右上の⋯から新規作成/編集/削除が可能です。</small>",
        "footer": "サーバー: 123456789012345678"
      },
      "overflow": [
        {"label": "新規作成"},
        {"label": "編集"},
        {"label": "削除", "danger": true}
      ],
      "buttons": [
        {"label": "❌ 閉じる", "style": "danger"}
      ],
      "caption": "▲ <code>/カスタムルームパネル設定</code> で開く設定一覧。設定は1件ずつページ表示され、右上の <code>⋯</code> から新規作成・編集・削除を操作します。"
    },
    {
      "v2": true,
      "tab": "設定編集",
      "channel": "設定編集",
      "avatar": "🎛️",
      "embed": {
        "title": "🎛️ サークル部屋 を編集中",
        "desc": "✅ 保存済み<br><br><strong>該当カテゴリ</strong>: #サークル<br><strong>非対象VC</strong>: 🔇 運営会議<br><strong>同名カテゴリ有効化</strong>: 🔴<br><strong>追加オプション</strong>:<br>🟢 📛 カスタムチャンネル名<br>🔴 📛 名前変更可能<br>🟢 🚪 ノック部屋"
      },
      "select": "🔧 追加オプションを選択（複数可）",
      "buttons": [
        {"label": "🎛️ 基本設定"},
        {"label": "💾 保存", "style": "green", "disabled": true},
        {"label": "↩️ 戻る"}
      ],
      "caption": "▲ 一覧の右上「⋯」→「編集」で開く編集画面。追加オプションを選ぶと、「📋 設定を選択」から各項目の詳細設定を開けます。"
    }
  ]
}
        </script>
      </div>

      <h2>パネルの投稿</h2>
      <ul>
        <li>指定カテゴリのVCが <strong>0人 → 1人</strong> になったタイミングでパネルを投稿</li>
        <li>「メニュー」（再投稿メッセージ設定値）を投稿するとパネルを再投稿</li>
        <li>投稿遅延オプションがONの場合は指定秒数（0〜30秒）待ってから投稿</li>
      </ul>

      <h2>パネルのボタン構成</h2>
      <p>パネルは永続View（タイムアウトなし）で、条件を満たすボタンのみ表示します。</p>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>ボタン</th>
            <th>表示条件</th>
            <th>動作</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>⚙️チャンネル編集</td>
            <td>編集可能な項目が1つ以上</td>
            <td>チャンネル編集Modalを開く</td>
          </tr>
          <tr>
            <td>🔧チャンネル編集 (n/m)</td>
            <td>編集項目がModal上限（5項目）を超える場合のみ分割表示</td>
            <td>それぞれ対応するModalを開く</td>
          </tr>
          <tr>
            <td>📝 ステータス</td>
            <td>ステータス変更可能がON</td>
            <td>ステータス変更専用Modalを開く</td>
          </tr>
          <tr>
            <td>🗂 カテゴリ移動</td>
            <td>カテゴリ移動可能がON かつ 移動先設定がある</td>
            <td>移動先を選ぶModalを開く</td>
          </tr>
          <tr>
            <td>😴 寝落ち送り</td>
            <td>寝落ち送りがON かつ 使用可能なプリセットがある</td>
            <td>寝落ち送り対象の選択へ</td>
          </tr>
        </tbody>
      </table></div>
      <p>ノックボタンはパネルには含めず、専用メッセージ（後述）でインチャに吊り下げます。</p>

      <h2>チャンネル編集Modal</h2>

      <h3>項目と優先順位</h3>
      <p>
        表示する項目は設定のON/OFFで増減します。優先順位はコード上部の
        <code>_CHANNEL_EDIT_MODAL_FIELDS</code> で定義しています。
      </p>
      <pre><code>_CHANNEL_EDIT_MODAL_FIELDS = [
    "name_change",      # チャンネル名
    "emoji_change",     # 絵文字変更（Select）
    "limit_change",     # 人数上限
    "bitrate_change",   # ビットレート
]</code></pre>

      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>項目</th>
            <th>コンポーネント</th>
            <th>表示条件</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>絵文字変更</td>
            <td>Select（複数選択可）</td>
            <td>絵文字変更がON、または ノックの🚪追加がON</td>
          </tr>
          <tr>
            <td>チャンネル名</td>
            <td>TextInput</td>
            <td>名前変更可能がON</td>
          </tr>
          <tr>
            <td>人数上限</td>
            <td>TextInput</td>
            <td>人数変更可能がON</td>
          </tr>
          <tr>
            <td>ビットレート</td>
            <td>TextInput</td>
            <td>ビットレート変更可能がON</td>
          </tr>
        </tbody>
      </table></div>

      <h3>Modal上限と分割</h3>
      <ul>
        <li>DiscordのModalは<strong>最大5アイテム</strong>（<code>_MODAL_MAX_FIELDS = 5</code>）</li>
        <li>有効な項目が5つに収まる場合は「⚙️チャンネル編集」1ボタン</li>
        <li>5つを超える場合は優先順位順に5つずつ分割し、ボタンが増える（例: <code>(1/2)</code>, <code>(2/2)</code>）</li>
        <li>将来項目を追加する場合は <code>_CHANNEL_EDIT_MODAL_FIELDS</code> に追記するだけで分割される</li>
      </ul>

      <h3>ステータスは専用ボタン</h3>
      <ul>
        <li>VCステータスは旧値を取得できず新旧差分を出せないため、チャンネル編集Modalから分離</li>
        <li>パネルの「📝 ステータス」ボタン → 専用Modalから変更（入力欄1つ）</li>
        <li>空欄で送信するとステータスを解除</li>
      </ul>

      <h3>絵文字とチャンネル名</h3>
      <ul>
        <li>現在のVC名の先頭に設定済み絵文字ラベル（登録絵文字・ノックの🚪）があればSelectで選択済みにする</li>
        <li>チャンネル名入力の既定値は、先頭の設定済み絵文字を除いたベース名</li>
      </ul>
      <div class="alert alert-info">
        <p><strong>例:</strong> <code>🚪🍎⛔️みんなで会議</code> の場合、Selectは <code>🚪🍎⛔️</code> が選択済み、入力欄は <code>みんなで会議</code> になります。</p>
      </div>
      <ul>
        <li>絵文字最大数はSelectの <code>max_values</code> に反映（既定選択数が最大数を超える場合は <code>max_values</code> を既定選択数まで引き上げてエラーを防止）</li>
        <li>絵文字の並びは<strong>🚪を常に先頭</strong>にして結合</li>
        <li>絵文字の順序違いだけ（ベース名同一・先頭絵文字が順不同で同一）の場合は<strong>変更なし</strong>として扱い、名前変更の回数を消費しない</li>
        <li>絵文字とVC名の間には<strong>空白を入れません</strong>（例: <code>🚪🍎⛔️みんなで会議</code>）</li>
        <li>ただしチャンネル名入力欄の先頭に空白を入れた場合は、意図した区切りとしてそのまま保持します
            （例: 入力欄が <code>みんなで会議</code> → <code>🚪🍎⛔️みんなで会議</code>、入力欄が <code>&nbsp;みんなで会議</code> → <code>🚪🍎⛔️ みんなで会議</code>）</li>
      </ul>

      <h3>変更の検出と差分表示</h3>
      <ul>
        <li>編集前に旧値（名前・人数・ビットレート）を保持し、編集後に新旧を表示</li>
        <li>変更があった項目だけを <code>vc.edit()</code> に渡し、1回にまとめて適用</li>
        <li>変更が1つもなければ編集せず「変更がなかったため編集しなかった。」と表示</li>
      </ul>
      <pre><code>✅ チャンネルを編集しました。
**名前:** `旧名` → `新名`
**人数:** `3` → `4`
**ビットレート:** `64` → `96`</code></pre>

      <h3>VC名変更のレート制限</h3>
      <ul>
        <li>VC名変更は<strong>10分間に2回まで</strong></li>
        <li>上限を超えると名前の変更のみスキップし、他の項目は通常どおり反映</li>
        <li>スキップ時は「⚠️ このチャンネルの名前は10分間に2回までしか変更できません。あと約◯秒お待ちください。」を表示</li>
        <li>履歴はメモリ保持（VC ID → 変更時刻）</li>
      </ul>

      <h3>人数上限のBot数考慮</h3>
      <ul>
        <li>入力欄の既定値は現在値（無制限は0）。Bot数を考慮するがONの場合は「現在値 − VC内Bot数」を既定値にする</li>
        <li>「Bot数を考慮する」がONの場合、入力した人数に送信時点のVC内Bot数を加算して上限を設定</li>
        <li>上下限（下限・上限）はBot数加算前に入力値へ適用</li>
        <li>最終値はDiscordの上限99で丸める</li>
        <li>空欄/0（無制限）はBot数加算を行わない</li>
      </ul>

      <h3>ビットレート</h3>
      <ul>
        <li>入力はkbps。サーバーブーストの上限内に補正してbpsに変換</li>
        <li>空欄の場合はブースト上限のビットレートになる</li>
      </ul>

      <h2>カテゴリ移動</h2>
      <ul>
        <li>パネルの「🗂 カテゴリ移動」→ 移動先設定を選ぶModalを開く</li>
        <li>Selectには設定された移動先（最大25件）を表示</li>
        <li>選択すると、移動先設定のカテゴリの先頭へVCを移動</li>
        <li>移動先設定がない場合はボタンを表示しない</li>
      </ul>

      <h2>ノック部屋</h2>
      <p>ノック部屋オプションがONのとき、<strong>チャンネル名に「🚪」が含まれる</strong>とノック部屋として扱います。</p>

      <h3>部屋ユーザー</h3>
      <ul>
        <li>MongoDB <code>custom_room_knock_members</code> に保存し、起動時にメモリへロード</li>
        <li>ノック部屋化（🚪付与）した瞬間に、その場にいる人間全員を部屋ユーザーとして登録</li>
        <li>🚪を外したら部屋ユーザーを削除</li>
        <li>再起動後など未初期化の場合は、パネル投稿時・入室時に在室者から初期化</li>
      </ul>

      <h3>入室チェック</h3>
      <ul>
        <li>ノック部屋で、部屋ユーザーに登録されていない人が入室すると切断</li>
        <li>ただしVCが空の状態（入室後1人）は許可</li>
        <li>move_members権限者の許可設定がONなら、権限を持つ人は許可して部屋ユーザーに追加</li>
      </ul>

      <h3>ノックボタンの吊り下げメッセージ</h3>
      <ul>
        <li>パネルとは別の<strong>専用メッセージ</strong>にノックボタン1つのみ表示</li>
        <li>絵文字・ラベル・色はノック部屋設定に従う</li>
        <li>インチャにメッセージが投稿されてから<strong>30秒後</strong>に旧ノックボタンを削除し最下部へ再投稿</li>
        <li>ノック有効化（🚪付与）時に即時投稿、無効化（🚪除去）時に削除</li>
      </ul>

      <h3>ノックの流れ</h3>
      <pre><code>[ノックする人] ノックボタン押下
  → インチャに「ノックされました」Embed＋承認/拒否ボタンを投稿
     （VC内の人間全員をメンション、実行者・日時・プロフィールリンクを表示）
[部屋ユーザー] 「✅ 承認」を押下
  → ノックした人を部屋ユーザーに登録
  → インチャでノックした人をメンション通知（入室してください）
[部屋ユーザー] 「❌ 拒否」を押下
  → 無効化＋メンション通知
[5分以内に承認されない]
  → 自動的に無効化（ボタン消去）</code></pre>
      <ul>
        <li>承認/拒否は<strong>部屋ユーザー（登録済み、または現在VCに在室）のみ</strong>操作可能</li>
        <li>ノックの有効期限は<strong>5分（300秒）</strong></li>
        <li>すでにVCに参加している人がノックボタンを押下すると「既にVCに参加しています。」</li>
      </ul>

      <h2>寝落ち送り</h2>
      <ul>
        <li>寝落ち送りがONで、かつギルドにプリセットが存在するときだけボタンを表示</li>
        <li>ボタン押下で対象メンバーを選択 → 寝落ち送りを実行</li>
        <li>プリセットIDが未設定または存在しない場合は、ID順で最初のプリセットへフォールバック</li>
      </ul>

      <h2>データ設計</h2>

      <h3>custom_room_panel_settings</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>フィールド</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>guild_id</td><td>ギルドID</td></tr>
          <tr><td>panel_id</td><td>設定ID</td></tr>
          <tr><td>name</td><td>設定名</td></tr>
          <tr><td>category_ids</td><td>対象カテゴリID配列（JSON）</td></tr>
          <tr><td>exclude_vc_ids</td><td>非対象VC ID配列（JSON）</td></tr>
          <tr><td>allow_same_name</td><td>同名カテゴリも対象にするか</td></tr>
          <tr><td>options_json</td><td>追加オプション設定（JSON）</td></tr>
          <tr><td>created_at / updated_at</td><td>作成・更新日時</td></tr>
        </tbody>
      </table></div>
      <p>ユニークインデックス: <code>(guild_id, panel_id)</code></p>

      <h3>custom_room_knock_members</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>フィールド</th>
            <th>内容</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>guild_id</td><td>ギルドID</td></tr>
          <tr><td>vc_id</td><td>VCのID</td></tr>
          <tr><td>member_ids</td><td>部屋ユーザーのメンバーID配列（JSON）</td></tr>
          <tr><td>updated_at</td><td>更新日時</td></tr>
        </tbody>
      </table></div>
      <p>ユニークインデックス: <code>(guild_id, vc_id)</code></p>

      <h2>制約・注意点</h2>
      <ul>
        <li>Discord Modalは最大5アイテム → 項目が増えたら優先順位の順で分割される</li>
        <li>Selectの既定選択数が <code>max_values</code> を超えるとエラー → 既定選択数を考慮して調整</li>
        <li>VCステータスは旧値を取得できない → 専用ButtonのModalで編集し差分表示は行わない</li>
        <li>ノック部屋の吊り下げメッセージ参照はメモリ保持のため、再起動後は次の投稿時に新しいノックボタンが投稿される</li>
      </ul>

      <?php include __DIR__ . '/../assets/include/footer.php'; ?>
    </div>
  </main>
</body>
</html>
