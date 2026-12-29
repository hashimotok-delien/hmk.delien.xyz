# アナリティクス機能 現状仕様（実装準拠）

> 対象: `utils/system_cogs/analytics_cog.py`
> 記述日: 2026-12-30
> [analytics.md](./analytics.md) は設計仕様書。本書は **現在の実装内容** をまとめたもの。

---

## 1. 概要

Discord サーバーの統計（アナリティクス）を収集・保存・可視化するシステムコグ。
ストレージは MongoDB、グラフは matplotlib で生成し Discord に添付する。

主な機能:

- 性別比率・メンバー数・参加/退会・アクティビティ人数の時系列グラフ
- チャンネル別/ロール別の投稿数
- 期間ランキング（話しかけ王 / リアクション王 / 被リアクション / 絵文字）
- 招待リンク別の参加者追跡
- ランクXP（`rank_cog_period_exp`）の期間ランキング表示
- 日替わり後に前日分を保存。毎日 05:00 (JST) にスナップショットを記録し、非プレミアムサーバーの90日超データを削除

### 依存（オプショナル）

| 依存 | 用途 | 不在時 |
|---|---|---|
| `utils.system_cogs.premium_cog.is_premium_guild` | プレミアム判定（単一ソース） | 常に無料扱い（90日保存） |
| `Var.BETA_SYSTEM_GUILD_IDS` | スラッシュコマンドの `guild_ids` | `Var=None` のときクラス定義時に参照エラー |
| `settings_sync` | 設定値のダッシュボード同期（`_push_dashboard`） | 例外を握りつぶして続行 |
| `utils.db.mongo_core` | 全DB操作 | 必須 |

---

## 2. コマンド一覧（現状 2 サブコマンド）

親コマンド `/アナリティクス` — `guild_only`、`default_permissions=administrator`、`guild_ids=Var.BETA_SYSTEM_GUILD_IDS`。

| コマンド | 引数 | 出力 |
|---|---|---|
| `/アナリティクス 表示` | — | 7ページ構成のアナリティクス画面（CV2 の LayoutView / `PaginatorV2`）を送信 |
| `/アナリティクス 設定` | — | 設定パネルを表示 |

`/アナリティクス 表示` の7ページ:

| ページ | 内容 |
|---|---|
| ① 概要 | 最新メンバー数・期間中の純増減（参加−退会）・期間中の総投稿数。メンバー数 / 参加退会 / アクティブ人数 / 日別投稿数のグラフ4枚。前期間比・増減率・日別アクティブ率の平均も表示。 |
| ② メンバー構成 | 性別比率（カスタム含む）の推移と、選択したロールのメンバー数・投稿数推移。選択ロールの日別アクティブ率の平均も表示。 |
| ③ 活動内訳 | メッセージ・リアクション・VCの日別人数、投稿数上位チャンネル（棒）、選択チャンネルの投稿数推移。曜日・時間帯、チャンネル別人数と反応、VC別統計、急成長・過疎化も表示。 |
| ④ ランキング | 話しかけ王・リアクション王・被リアクション・絵文字使用回数・ランクXPの上位10件、全員のXP活動量比較 |
| ⑤ 招待 | 招待コード別の累計参加者数・招待者・最終使用日と期間参加者数 |
| ⑥ メンバー個人分析 | 選択したメンバーの投稿・反応・被反応・被メンション・VC滞在秒数と日別グラフ |
| ⑦ 交流ネットワーク | 送信者から相手への交流回数と上位組の有向グラフ |

- 引数は画面内の選択メニューで指定する
  - 全ページ: 集計期間（3日 / 1週間 / 2週間 / 30日 / 90日 / カスタム期間。既定は90日）。各プリセットは今日を含む直近N日。カスタム期間はモーダルで `YYYY-MM-DD` 入力
  - ②: ロール（単一選択）
  - ③: チャンネル（単一選択）
  - ⑥: サーバーメンバー（単一選択）
  - ④: ランクXPの期間（今週 / 先週 / 今月 / 先月 / 画面の期間）
- ページ移動は `PaginatorV2` の前へ / 次へ / ページ番号（ページジャンプ選択）
- 選択状態は View をまたいで維持し、変更時は表示内容と添付画像を差し替える
- グラフ画像は `attachment://members.png` などで `MediaGallery` に表示（1ページ最大4枚）
- 応答はすべて ephemeral

---

## 3. データモデル（MongoDB コレクション）

| 定数 | コレクション | 一意キー | 内容 |
|---|---|---|---|
| `C_SNAPSHOT` | `analytics_snapshots` | guild_id + metric_type + recorded_date | 日次スナップショット（`value`） |
| `C_SETTINGS` | `analytics_settings` | guild_id | 設定（`settings_json` を文字列保存） |
| `C_CHANNEL_POSTS` | `analytics_channel_posts` | guild + channel + date | チャンネル別投稿数・チャンネル名 |
| `C_USER_DAILY` | `analytics_user_daily` | guild + user + metric + date | メンション / リアクション回数 |
| `C_EMOJI_DAILY` | `analytics_emoji_daily` | guild + emoji_id + date | 絵文字使用回数（カスタム / Unicode） |
| `C_DETAIL` | `analytics_daily_details` | guild_id + recorded_date + part | 日別指標を最大4,000項目ずつ保存。part=-1 は記録状態 |
| `C_DELIVERY` | `analytics_report_delivery` | _id（ギルド・対象終了日・日数） | 配信の重複防止 |
| `C_INVITES` | `analytics_invites` | guild + invite_code | 累計参加者数・招待者名・最終使用日時 |
| `C_ROLE_MEMBERS` | `analytics_role_members` | guild + role + date | ロール別メンバー数 |
| `C_ROLE_POSTS` | `analytics_role_posts` | guild + role + date | ロール別投稿数 |
| `C_PERIOD_EXP` | `rank_cog_period_exp`（参照のみ） | — | ランクXPの期間別集計 |

インデックスは `create_analytics_tables()` が起動時（`cog_load`）に作成する。

### metric_type 一覧

`members` / `joined` / `left` / `message_users` / `reaction_users` / `vc_users` /
`action_users` / `gender_men` / `gender_women` / `gender_lgbtq` / `gender_unset` /
カスタム集計モードの `custom_gender_{priority}`

---

## 4. 設定（`AnalyticsSettings`）

ギルド単位で保持。プロセス内キャッシュ `_SETTINGS_CACHE` ＋ ギルド単位 `asyncio.Lock` で更新を直列化。

| 項目 | デフォルト | 内容 |
|---|---|---|
| `report_daily` / `report_weekly` | `False` | 日次・週次の配信を個別に有効化 |
| `report_channel` | `0` | 配信先の非公開テキストチャンネルID |
| `auto_record_enabled` | `True` | 自動記録。OFF なら全イベント集計を停止 |
| `gender_mode` | `men_women` | `men_women` / `men_women_lgbtq` / `lgbtq_only` / `custom` |
| `gender_roles` | 空 | `men` / `women` / `lgbtq` のロールIDリスト |
| `target_channel_ids` | `[]` | 空なら全チャンネル対象（投稿数・メンション・絵文字） |
| `target_role_ids` | `[]` | 空なら「@everyone・Bot管理ロール以外の全ロール」 |
| `invite_tracking_enabled` | `True` | 招待差分追跡 |
| `custom_gender_rules` | `[]` | カスタム集計ルール（下記） |
| `include_bots_enabled` | `False` | Botをカスタム集計の対象にできるか |
| `premium` | 生成時判定 | 保存値。実行時の判定は `_is_premium_guild()` |

### カスタム集計ルール

1件の構造: `{label, priority, any_role_ids, all_role_ids, count_users, count_bots}`。
優先度は 1 からの連番に正規化（挿入 / 移動 / 削除のたびに再採番）。

判定条件:

- `any_role_ids`: 選んだロールのいずれかを所持 → 対象
- `all_role_ids`: 選んだロールをすべて所持 → 対象
- どちらも未選択: 全員が対象
- Bot は「基本設定の Bot を集計対象に含める」が ON かつルールの `count_bots` が ON のときのみカウント

---

## 5. 集計フロー

**イベント収集（メモリ） → 日次 flush（DB確定） → 読み取り・表示**

### 5-1. メモリ収集

`_DAILY_DATA[guild_id]` に当日分のみ保持し、日付が変わると `_ensure_daily` が前日分を `_PENDING` に移し、保存成功後に破棄する。

| イベント | 収集内容 | 条件 / フィルタ |
|---|---|---|
| `on_message` | アクティブ人数（メッセージ）、チャンネル別投稿数、ロール別投稿数、メンション被回数、絵文字使用回数 | Bot・DM・自Bot発言は除外、`auto_record` 必須、対象チャンネルのみ、ロールは対象ロールのみ |
| `on_reaction_add` | リアクション人数・回数、絵文字使用回数 | Bot除外。対象チャンネル/ロール設定は適用されない |
| `on_voice_state_update` | VCの参加者・移動・滞在秒数・最大同接 | Bot除外。対象チャンネル設定は適用されない |
| `on_member_join` | `joined` カウント、招待追跡の起動 | `auto_record` 必須。Botの除外なし |
| `on_member_remove` | `left` カウント | `auto_record` 必須 |
| `on_guild_available` / 初回参加 | 招待キャッシュ構築 `_refresh_invite_cache` | — |

**絵文字抽出**: カスタムは `<a?:name:id>` の正規表現、Unicode は U+1F000〜U+1FAFF の1文字単位カウント。
リアクションの絵文字も同じ `emoji_count` に加算される。

**招待追跡** `_track_invite_join`: 初回はキャッシュ構築のみ。以降は `uses` の差分が増えたコードを採用し、
`_upsert_invite` で `joined_count` を加算（特定不能時は `unknown` / 「不明」）。

### 5-2. スナップショット記録（`record_snapshots`）

`auto_record_enabled` のギルドのみ、当日 `recorded_date` で upsert。

- `members`: 全メンバー数
- 性別メトリクス（モード別）
  - `men_women`: 男性優先の排他（men → women → unset）
  - `men_women_lgbtq`: 男女と LGBTQ を別軸で重複計上可
  - `lgbtq_only`: LGBTQ のみ
  - `custom`: ルールごとに `custom_gender_{priority}`
- ロール別メンバー数（`_collect_role_members`、Bot除外、対象ロール指定可）

### 5-3. 日次保存

- `_save_daily_to_db` が日次人数、メンション、リアクション、絵文字、チャンネル・ロール別投稿数、追加指標を保存する。
- 手動の一括記録は対象ギルドの当日累計をコピーし、同じ日付の値を更新する。自動記録OFF時は実行しない。
- `flush_guild_daily` と `flush_daily` は従来の呼び出し用に維持。定期処理では `_flush_pending` で日付別に再試行する。

---

## 6. 定期実行と保存期間

### 定期タスク `daily_analytics_task`

- `sample_task` が毎分VCを確認し、JST 0時01分以降に前日までの未保存分を保存する。失敗した分はメモリに残して再試行する。
- 毎日05時に当日のスナップショット記録、期限切れデータの削除、設定済みのレポート配信を行う。
- 起動時に当日分の保存済み追加指標があれば累計を復元する。停止中の活動や未保存分は復元できない。
- 起動時に接続準備が完了した時点で JST 05:00 以降なら、自動記録が有効で利用可能なサーバーのうち、当日の `members` が未記録のものだけ、起動時点の人数・性別・ロール構成を保存する。記録済みの場合は上書きせず、05:00 前は定期処理を待つ。

### 保存期間（90日）

`purge_expired_data`: プレミアムでないギルドについて `今日 - 90日` より古い `recorded_date` を
`snapshots` / `user_daily` / `emoji_daily` / `channel_posts` / `role_posts` / `role_members` / `analytics_daily_details` / `analytics_report_delivery` から削除。
`analytics_invites` は累計のため削除しない。

プレミアム判定は実行時に `premium_cog.is_premium_guild` を参照（`premium_cog` 未導入なら常に無料）。
設定作成時に `premium` フラグも保存するが、実判定には使わない。

---

## 7. 読み取り層・期間ヘルパー

### 取得関数

`fetch_snapshots` / `fetch_user_daily_totals` / `fetch_emoji_totals` /
`fetch_channel_posts` / `fetch_daily_post_totals` / `fetch_channel_series` /
`fetch_invites` / `fetch_role_series` / `fetch_period_exp`

- `fetch_daily_post_totals`: `analytics_channel_posts` を `recorded_date` で `sum(post_count)` した日別総投稿数（①概要の日別投稿数用）
- ランキング系は aggregation で合計・上位N件（既定10件）
- `fetch_period_exp` は `rank_cog_period_exp` を全プリセット合算として
  `chat_exp + inchat_exp + vc_exp` 降順で集計

### 期間解決

- `_resolve_report_period`: 表示画面の期間プリセット（3日 / 1週間 / 2週間 / 30日 / 90日）を
  「今日を含む直近N日」（開始 = 今日 − (N−1)日、終了 = 今日）に変換。既定は `90日`。カスタムは `(None, None)`
- `resolve_period`: 旧プリセット用（今週 / 先週 / 今月 / 先月 = `PERIOD_PRESETS`）、カスタムは `YYYY-MM-DD`（片側のみ・全期間可）
- `resolve_rank_period`: ランク用に `(period_type, period_key, ラベル)` を返す
  - 週 = `0` + `%Y-W%V`、月 = `1` + `%Y-%m`。「画面の期間」は日次（`2`）の日付範囲を直接使用
- `_week_key` / `_month_key` / `format_period_label`

---

## 8. 設定パネル UI

- `_open_setting_panel` → `_setting_summary_text`（現設定一覧のテキスト）＋ `AnalyticsSettingView`（`LayoutView`・タイムアウト300秒）
  - パネル本体・カスタムルール一覧（`CustomRulePaginatorView`）・削除確認（`RuleDeleteConfirmView`）はすべて
    Component v2 の `LayoutView` + `Container` / `TextDisplay` / `Separator` / `ActionRow` 構成（Embed は使わない）
- ボタン構成:

| ボタン | 動作 |
|---|---|
| ⚙️ 基本設定 | `BasicSettingModal`: 性別集計モード（Radio）・自動記録/招待追跡/Botを含む（CheckboxGroup） |
| 🚻 性別ロール | `GenderRoleModal`: 男性 / 女性 / LGBTQ の RoleSelect（各最大10） |
| 🎯 集計対象 | `TargetSettingModal`: 対象チャンネル（ChannelSelect・最大25） / 対象ロール（RoleSelect・最大25） |
| 📅 定期レポート | 非公開の送信先と日次・週次を選択。両方解除で停止 |
| 📊 一括記録 | `record_snapshots([対象ギルド])` + `_save_daily_to_db`（対象ギルドのみ保存・当日累計は維持） |
| 🗑️ リセット | 設定を初期値へ戻す（`premium` は変更しない） |
| 🎛️ カスタム性別集計設定 | `CustomRulePaginatorView`（ルールのページ送り・有効化・追加/編集/削除・戻る） |

- モーダル・View は discord.py 2.7.1 の **Component v2**（LayoutView / Container / TextDisplay / ActionRow、モーダルは Label / RadioGroup / CheckboxGroup / Select）を使用
- 保存のたびに `_push_dashboard` が `settings_sync.push_value` でキー `analytics_*` を同期

---

## 9. グラフ生成

- matplotlib `Agg` バックエンド、日本語フォントは `data/fonts/meiryo.ttc`（`_setup_font` で遅延設定）
- 描画は `threading.Lock`（`_render_locked`）で排他、`asyncio.to_thread` 実行
- PNG は `io.BytesIO` に生成して `bytes` で返し、表示時に `discord.File` へ変換（一時ファイル不使用）
- 折れ線（`_render_line_chart`） / 横棒（`_render_bar_chart`）、日付ラベルは `MM/DD`
- 概要の人数グラフは図ごとに記録日を選ぶ。連日記録は折れ線、単日・欠測ありは記録日だけを等間隔に並べた棒グラフで表示する。棒グラフでは実測0人を点、未記録を空欄で示し、全日未記録の図は省略する。
- その他のスナップショットの系列間で欠けた値は NaN として線を切る。全系列が未記録の日は軸に含まれない。
- 添付ファイル名: `members.png` / `joins_leaves.png` / `active_users.png` / `posts.png` / `gender.png` / `role_members.png` / `role_posts.png` / `activity_users.png` / `top_channels.png` / `channel_posts.png`

---

## 10. 実装上の注意点・既知の乖離

1. **部分記録** 起動日や自動記録を中断した日は前期間比較とレポートの確定日から除外する。画面の合計には保存済みの部分値が含まれる。
2. **保存前の障害** 当日分はメモリ集計のため、保存前の異常終了で失われる場合がある。

3. **対象チャンネル/ロール設定の適用範囲**: `count_message` のみ判定。
   リアクション・VC参加は対象設定を無視して集計される。
4. **Botの参加カウント**: `count_member_join` / `count_member_remove` は `member.bot` を除外していない。
5. **`Var` 不在環境**: `Var=None` のとき `Var.BETA_SYSTEM_GUILD_IDS` 参照でクラス定義時に例外となる。
6. **カスタム集計キーの衝突可能性**: スナップショット metric が `custom_gender_{priority}` のため、
   ルールの並び替え / 削除で優先度が変わると過去データと意味がずれる。

---

## 11. 表示コマンドの統合とページ構成（実装済み）

第2節の表示系9コマンドを `/アナリティクス 表示` に統合済み。最初に概要を開き、
同じ期間のメンバー数や活動状況を一括で比較できる。

**記録の一本化（実装済み）**

単独の `/アナリティクス 記録` は廃止し、手動記録は `/アナリティクス 設定` パネルに一本化した。
「一括記録」ボタンで対象サーバーのスナップショットと当日分の集計をまとめて保存する
（他サーバーには影響せず、当日のメモリ累計は維持されるため同日の再実行でも上書きされない）。
サブコマンドは `/アナリティクス 表示` と `/アナリティクス 設定` の2つ。

### 11-1. 表示する7ページ

| ページ | 表示内容 |
|---|---|
| ① 概要 | 冒頭に「最新メンバー数」（最新の `members` スナップショット値）、「期間中の純増減」（期間内 `joined` 合計 − `left` 合計。メンバースナップショットの差分ではない）、「期間中の総投稿数」（期間内の対象チャンネル投稿数合計。Bot除外）を表示。メンバー数、参加・退会人数、日別アクティブ人数（`action_users`）、日別投稿数の推移を4枚のグラフで比較する。前期間比・増減率・日別アクティブ率の平均も表示。 |
| ② メンバー構成 | 性別比率またはカスタム集計の推移と、選択した1ロールのメンバー数推移・投稿数推移を表示する。選択ロールの日別アクティブ率の平均も表示。 |
| ③ 活動内訳 | メッセージ投稿者数、リアクションした人数、VC参加人数の日別推移を比較する。投稿数上位のチャンネル（棒グラフ）と、選択した1チャンネルの投稿数の推移も表示する。曜日・時間帯、チャンネル別人数と反応、VC別統計、急成長・過疎化も表示。 |
| ④ ランキング | 話しかけ王、リアクション王、被リアクション、絵文字使用回数、ランクXPの各上位10件を表示する。話しかけ・リアクション・絵文字は選択期間で集計し、ランクXPは週・月または「画面の期間」で集計し、全員のXPを前期間と比較する。 |
| ⑤ 招待 | 招待コード別の累計参加者数、招待者、最終使用日を表示する。期間別の参加人数も別に表示する。 |
| ⑥ メンバー個人分析 | 選択したメンバーの投稿・反応・被反応・被メンション・VC滞在秒数と日別グラフ |
| ⑦ 交流ネットワーク | 送信者から相手への交流回数と上位組の有向グラフ |

### 11-2. 実装内容

1. **ページ単位のグラフ生成** — `_render_line_chart` / `_render_bar_chart` は PNG を
   `io.BytesIO` で生成して `bytes` を返す（一時ファイルなし）。`_chart_image` / `_bar_image` が
   ファイル名・説明・バイト列をまとめ、`_page_components` が表示コンポーネントと
   `discord.File`（`members.png` など）を生成する。
2. **複数の画像を並べる** — `Container` 内に `TextDisplay` と `MediaGallery`
   （`attachment://members.png` で参照）を配置。1ページ最大4枚。CV2 のため
   `content` / `embed` は使わない。
3. **同じメッセージでページを切り替える** — 土台は `utils/discord/paginator_v2.py` の
   `PaginatorV2`（`utils/discord/paginator.py` は Embed / 通常 View ベースで CV2 と併用不可）。
   - ページファクトリが `(コンポーネント, ファイル)` を返せるよう拡張
   - `page_attachments()` を追加し、ページ移動・ジャンプ時の編集で `attachments=` を差し替える
   - `page_descriptions` を追加（ジャンプメニューの説明生成で全ページを解決しないため）
   - ページ切り替えのたびにファクトリが呼ばれ、`discord.File` を作り直す
   - 画像のないページでは `attachments=[]` で前の添付をすべて外す
4. **引数を画面内で選べるようにする** — 全ページに集計期間の Select、②にロール Select、
   ③にチャンネル Select、④にランクXP期間の Select を配置（配列は `_ReportState` が保持）。
   カスタム期間は `_PeriodModal` で `YYYY-MM-DD` を入力し、送信後は状態を更新して
   `state.message.edit(view=..., attachments=...)` で画面を差し替える。
   状態変更時は `_prepare_report_state` で全ページを再生成し、View を作り直す
   （`PaginatorV2._page_cache` は使い回さない）。
5. **読み取り層の追加** — 日別総投稿数 `fetch_daily_post_totals` を追加（①の日別投稿数用）。
6. **周辺の更新** — [analytics.md](./analytics.md) の 4.1 / 4.2、`features/analytics.php` を更新
   （`commands.php` のアナリティクス記載はコメントアウト済みのため未変更）。

### 11-3. 補足

- ランキングページは順位とXP比較のテキスト、最大3枚のグラフを表示する。
- 期間の選択肢は 3日 / 1週間 / 2週間 / 30日 / 90日（既定）/ カスタム期間。各プリセットは今日を含む直近N日。ランクXPは 今週 / 先週 / 今月 / 先月 / 画面の期間
- 主な追加シンボル: `_PageContent` / `_ReportState` / `_collect_*_page` / `_make_report_view` /
  `_prepare_report_state` / `_apply_report_change` / `_PeriodModal`

## 12. 追加指標の読み方と運用

### XP活動量比較

- ④のXP期間は既定で今週。開始日と終了日を指定したカスタム期間を確定すると「画面の期間」に切り替わる。XP期間だけを再選択することもできる。
- 今週は月曜から今日までと先週の同じ曜日まで、今月は1日から今日までと先月の同じ日までを比較する。先月が短い場合は比較のみ先月末の日数に揃える。今日を含むときは集計途中と表示する。
- 先週・先月はその直前の週・月全体と比較する。「画面の期間」は両端が指定され終了日が今日以前なら、直前の同じ日数と比較する。
- 日次XPからサーバー全員のチャット・インチャット・VCの付与額を合計する。同じ活動で複数プリセットから付与された場合は各付与分を含む。
- グラフは日別推移、期間別積み上げ棒、当期構成比。記録のない日は空白とし、欠けた期間の総量・増減は算出しない。前期が0の場合は増減率を算出しない。当期合計が0なら構成比を省略する。
- CSVには記録のある日別XP、期間ごとの合計・記録状況、算出可能な内訳・増減・増減率・構成比を出力する。

### 比較と活動率

- 指定期間のうち昨日までを対象に、その直前の同じ日数と比較する。開始日・終了日がない場合や、片方でも日次記録が不足する場合は比較しない。旧データは従来のグラフ・ランキングに利用できる。追加指標の遡及生成は行わない。
- 参加・退会・純増減・延べ活動人数・投稿数について、差と増減率（差 ÷ 前期間の絶対値）を表示する。前期間が0なら率を出さない。
- チャンネル投稿数は両期間の多い方が10件以上のとき、前期間比1.5倍以上で急成長、半分以下で過疎化。前期間0件から10件以上も急成長。変化量の大きい5件を表示する。
- 日別アクティブ率は、投稿・反応・VC参加のいずれかを行った重複なし人数 ÷ 同日のメンバー数。ロールは活動時の所属で判定する。分母のない日や0人の日を除いた日別率の単純平均を示す。所属変更や退会によりスナップショットと母集団がずれることがある。

### イベントと個人情報

- ヒートマップはJSTの曜日×時刻ごとの投稿とリアクション追加の合計。記録のない曜日は灰色。チャンネル別参加人数は投稿または反応した実人数。リアクションはDiscordのキャッシュからイベントを取得できた分が対象。
- VCは入退室・移動と毎分の確認で滞在時間を日付ごとに分割。各VCの期間実人数、延べ滞在時間、観測した同時接続人数の最大値を表示する。Botは除外する。
- 個人分析の既定は操作した本人。交流はメンション・リアクションを送った側から相手への有向集計。自己宛てとBot宛ては交流・被反応から除外。現メンバー間の上位10組を図、15組を一覧、100組までをCSVに表示する。
- 招待は上段が累計上位15件、下段が選択期間の上位10件。使用回数の差分で追跡するため同時参加などで誤差が生じる。累計から過去の流入日は推定しない。
- メッセージ本文やVC音声は保存しない。追加指標には集計用のユーザーID・チャンネルID・ロールID・招待コードを含む。無料サーバーは90日超の追加指標を削除する。

### CSVと定期レポート

- 管理者権限を実行時にも確認する。全7ページで操作本人だけにCSVを返す。UTF-8 BOM付き、全セルを引用し、文字列先頭の数式記号などを無効化する。上限は8 MiBとサーバーの上限の小さい方。招待コードや表示名を含むファイルは共有範囲に注意する。
- 定期レポートは初期OFF。設定パネルでBotが投稿できる非公開テキストチャンネルを選び、日次・週次を個別に有効化する。日次は前日、週次は月曜に前週月〜日を集計する。毎日JST 05:00のタスクで送る。
- レポートは参加・退会・純増減・投稿数・日平均アクティブ人数のみ。欠測時は不足を通知する。配信先が公開された場合は送らない。送信前に重複防止キーを取得するため、送信失敗時の自動再配信や停止期間の遡及配信は行わない。
