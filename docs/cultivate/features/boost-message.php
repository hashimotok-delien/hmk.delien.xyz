<!DOCTYPE html>
<html lang="ja">
<?php $ROOT = '..'; $PAGE_TITLE = 'ブーストメッセージ - Cultivate ドキュメント'; ?>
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
        <div class="feature-icon">🚀</div>
        <h1>ブーストメッセージ</h1>
        <p>サーバーメンバーのブーストを自動でお祝い</p>
      </div>

      <div class="alert alert-info">
        <p><strong>💡 ブーストメッセージとは？</strong>
        サーバーメンバーが Nitro ブーストした際に、設定したチャンネルへ
        <strong>自動でメッセージを送信</strong>する機能です。
        日中と深夜で内容を切り替えられ、アイコン入りの
        カード画像を添付することもできます。</p>
      </div>

      <h2>概要</h2>
      <p>
        ブーストメッセージ機能は、メンバーがサーバーをブーストしたときに
        お祝いメッセージを自動送信します。
        設定した深夜時間帯（デフォルト: 22:00〜06:00）にブーストした場合は
        深夜用のメッセージに自動で切り替わります。
      </p>
      <ul>
        <li>送信チャンネルは1つまで設定可能（未設定時は送信なし）</li>
        <li>ブーストメッセージ / 深夜メッセージを個別に設定</li>
        <li>メッセージを空欄にすると、その時間帯は送信されません</li>
        <li>アイコン入りカード画像（PNG）の添付を ON/OFF できます</li>
        <li>ブースト中の人が追加でブーストした場合も検知して送信します</li>
        <li>サーバーのブースト数が増えた（レベルアップ）際の通知も設定できます</li>
        <li>Bot アカウントのブーストは対象外です</li>
      </ul>

      <h2>設定画面プレビュー</h2>
      <div class="preview" data-screen-preview>
        <script type="application/json">
{
  "ariaLabel": "ブーストメッセージ設定画面のプレビュー",
  "screens": [
    {
      "v2": true,
      "channel": "ブーストメッセージ設定",
      "avatar": "🚀",
      "embed": {
        "title": "🚀 ブーストメッセージ設定",
        "desc": "サーバーメンバーのブースト時にメッセージを送信します。",
        "fields": [
          {"name": "📌 送信チャンネル", "value": "#boost"},
          {"name": "🎉 ブーストメッセージ", "value": "```{usermention} さん、ブーストありがとう！```"},
          {"name": "🌙 深夜メッセージ", "value": "```深夜のブーストありがとう！```"},
          {"name": "🌃 深夜時間帯", "value": "22:00 〜 06:00"},
          {"name": "📈 ブースト数増加通知", "value": "🟢 ON"},
          {"name": "🎴 カード表示", "value": "🟢 ON"}
        ],
        "footer": "サンプルサーバー"
      },
      "buttons": [
        {"label": "⚙️ 基本設定", "note": "basic", "active": true},
        {"label": "🎛️ 通知・カード設定", "note": "option"}
      ],
      "notes": [
        {"key": "basic", "title": "⚙️ 基本設定", "body": "送信チャンネル（1つだけ）、ブーストメッセージ、深夜ブーストメッセージ、深夜開始時間・終了時間（<code>HH:MM</code>）を設定します。"},
        {"key": "option", "title": "🎛️ 通知・カード設定", "body": "「ブースト数増加を通知」「カード画像を送信」をチェックボックスで切り替えます。"}
      ]
    }
  ]
}
        </script>
      </div>

      <h2>設定方法</h2>

      <h3>設定パネルを開く</h3>
      <ol class="steps">
        <li>
          <strong>コマンドを実行</strong>
          <code>/ブーストメッセージ設定</code>
        </li>
        <li>
          <strong>基本設定を行う</strong>
          「⚙️ 基本設定」ボタンから送信チャンネル・メッセージ・深夜時間帯を設定
        </li>
        <li>
          <strong>通知・カード設定（任意）</strong>
          「🎛️ 通知・カード設定」ボタンからブースト数増加通知とカード表示を ON/OFF
        </li>
      </ol>

      <h2>設定項目</h2>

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
            <td>送信チャンネル</td>
            <td>任意</td>
            <td>メッセージを送信するテキストチャンネル（1つだけ・未選択可）</td>
          </tr>
          <tr>
            <td>ブーストメッセージ</td>
            <td>任意</td>
            <td>ブーストした際のメッセージ（空欄時は送信しない）</td>
          </tr>
          <tr>
            <td>深夜メッセージ</td>
            <td>任意</td>
            <td>深夜にブーストした際のメッセージ（空欄時は送信しない）</td>
          </tr>
          <tr>
            <td>深夜開始時間</td>
            <td><strong>必須</strong></td>
            <td>深夜時間帯の開始時刻（<code>HH:MM</code> 形式、例: 22:00）</td>
          </tr>
          <tr>
            <td>深夜終了時間</td>
            <td><strong>必須</strong></td>
            <td>深夜時間帯の終了時刻（<code>HH:MM</code> 形式、例: 06:00）</td>
          </tr>
          <tr>
            <td>ブースト数増加通知</td>
            <td>任意</td>
            <td>サーバーのブースト数が増えた（レベルアップ）時に通知するか</td>
          </tr>
          <tr>
            <td>カード表示</td>
            <td>任意</td>
            <td>アイコン入りカード画像（PNG）をメッセージに添付するか</td>
          </tr>
        </tbody>
      </table></div>

      <h3>メッセージに使えるプレースホルダー</h3>
      <div class="table-wrapper"><table>
        <thead>
          <tr>
            <th>プレースホルダー</th>
            <th>置き換え内容</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>{usernickname}</code></td>
            <td>ブーストしたメンバーのサーバー内表示名</td>
          </tr>
          <tr>
            <td><code>{username}</code></td>
            <td>ブーストしたメンバーのユーザー名</td>
          </tr>
          <tr>
            <td><code>{usermention}</code></td>
            <td>ブーストしたメンバーへのメンション</td>
          </tr>
          <tr>
            <td><code>{guildname}</code></td>
            <td>サーバー名</td>
          </tr>
          <tr>
            <td><code>{boostcount}</code></td>
            <td>現在のサーバーのブースト数</td>
          </tr>
        </tbody>
      </table></div>

      <h2>カード画像</h2>
      <p>
        カード表示を ON にすると、ブーストしたメンバーのアイコンを丸く切り抜いて
        背景画像に合成したカード画像（840×420px）が添付されます。
        中央にアイコンと「🎉 ブーストありがとう！」+ 表示名、
        現在のブースト数が描画されます。
      </p>
      <p><picture>
  <source srcset="../assets/img/boost_card_sample.webp" type="image/webp">
  <img src="../assets/img/boost_card_sample.png" alt="ブーストカード（サンプル）" width="840" height="420" loading="lazy" decoding="async" style="max-width:100%;height:auto;border:1px solid #ccc;border-radius:8px;">
</picture></p>
      <ul>
        <li>
          背景画像は既定の素材が使われます
          （差し替えたい場合はサポートまでご相談ください）
        </li>
        <li>背景の明るさに応じてテキスト色が自動で切り替わる</li>
        <li>表示名が長い場合はカード幅に収まるよう自動で縮小</li>
        <li>ブースト数はカード下部に「現在 N ブースト」と表示</li>
      </ul>

      <h2>検知の仕組み</h2>
      <p>
        ブーストは以下の2つの仕組みで検知され、それぞれ役割が分かれています。
      </p>
      <ul>
        <li>
          <strong>ブーストシステムメッセージ（個人カード送信）</strong>:
          Discord のブースト通知メッセージを受信してブーストメッセージを送信します。
          初回ブーストだけでなく、ブースト中の人が追加でブーストした場合も
          検知してカードを送信します。
          <br>
          ※ サーバー設定の「このサーバーをブーストした人がいたら、
          メッセージを送信します。」が <strong>ON</strong> の場合のみ動作します。
        </li>
        <li>
          <strong>サーバー更新（ブースト数増加通知のみ）</strong>: サーバーの
          ブースト数が増えた（レベルアップ）場合に通知します。個人カードの
          送信は行いません。
        </li>
      </ul>
      <p>
        個人カードの送信は<strong>ブーストシステムメッセージの受信に一本化</strong>
        されているため、2つの仕組みが同時に発生してもメッセージが重複したり
        取りこぼしたりすることはありません。同一メンバーが短時間に連続で
        ブーストした場合の重複通知は、<strong>60秒間の cooldown</strong> で
        防止されます。
      </p>

      <h2>コマンド一覧</h2>

      <div class="command-block">
        <div class="cmd-name">/ブーストメッセージ設定</div>
        <div class="cmd-desc">
          ブーストメッセージの設定パネルを開きます。
          基本設定（チャンネル・メッセージ・深夜時間帯）と
          通知・カード設定が行えます。
        </div>
        <div class="cmd-meta"><span class="tag tag-admin">管理者専用</span></div>
      </div>

      <h2>注意事項</h2>
      <ul>
        <li>送信チャンネルが未設定の場合はメッセージは送信されません</li>
        <li>ブースト・深夜メッセージが空欄の時間帯は送信されません（カード画像も添付されません）</li>
        <li>深夜時間帯は日を跨ぐ設定（22:00〜06:00 など）にも対応しています</li>
        <li>開始時刻と終了時刻が同じ場合は深夜時間帯なしとして扱われます</li>
        <li>ブースト数を増やす際は上から「サーバーブースト」メニューから行います（本機能は検知・通知のみ行います）</li>
      </ul>

      <?php include __DIR__ . '/../assets/include/footer.php'; ?>
    </div>
  </main>
</body>
</html>
