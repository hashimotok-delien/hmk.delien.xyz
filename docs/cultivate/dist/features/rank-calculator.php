<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title>ランク成長計算 - Cultivate ドキュメント</title>
<meta name="description" content="ランク成長計算 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Cultivate ドキュメント">
<meta property="og:title" content="ランク成長計算 - Cultivate ドキュメント">
<meta property="og:description" content="ランク成長計算 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
<meta property="og:url" content="https://hmk.delien.xyz/cultivate/features\rank-calculator">
<meta property="og:image" content="https://hmk.delien.xyz/cultivate/assets/img/social-preview.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ランク成長計算 - Cultivate ドキュメント">
<meta name="twitter:description" content="ランク成長計算 - Cultivate ドキュメント。Cultivate Bot の機能・設定方法を紹介するドキュメントです。">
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
  <div class="page-title">ランク成長計算 - Cultivate ドキュメント</div>
  <div class="topbar-links">
    <a href="https://hmk.delien.xyz/cultivate/" target="_blank">🌐 公式サイト</a>
    <a href="https://discord.gg/AmMkFhhD2D" target="_blank">💬 サポートサーバー</a>
  </div>
</div>


    <div class="content">
      <div class="feature-hero">
        <div class="feature-icon">🧮</div>
        <h1>ランク成長計算</h1>
        <p>成長曲線とXP付与量から目標レベルまでの目安を計算</p>
      </div>

      <div class="alert alert-info">
        <p id="settings-source" hidden></p>
        <p>
          <strong>参考値について:</strong>
          実際のレベルアップ時期を保証するものではありません。
          XPの最低値・最高値を指定し、常に最低値・平均値・最高値が
          付与された場合を比較します。
        </p>
        <p>
          チャットでは「1時間あたりのXP付与回数」をメッセージ数の目安として、
          VCでは1分ごとの付与を1時間あたり60回として入力してください。
          クールダウン、条件、XPキャップ、ボーナス、ブースト、
          サーバータグボーナスなどは
          この単純計算には含めません。
        </p>
      </div>

      <h2>計算条件</h2>
      <div class="calculator-grid">
        <label>
          成長曲線
          <select id="curve">
            <option value="easy_start">🌱 スムーズ成長</option>
            <option value="current">⚖️ 序盤ハードル+スムーズ成長</option>
            <option value="linear">📈 線形成長</option>
            <option value="gentle">🍃 緩やか成長</option>
            <option value="custom">カスタム数式</option>
          </select>
        </label>
        <label>
          XPの種類
          <select id="activity">
            <option value="chat">チャット</option>
            <option value="vc">VC</option>
          </select>
        </label>
        <label>
          目標レベル
          <input id="target-level" type="number" min="2" max="10000" value="10">
        </label>
        <label>
          EXPの最低値（1回あたり）
          <input id="min-exp" type="number" min="0" step="0.01" value="1">
        </label>
        <label>
          EXPの最高値（1回あたり）
          <input id="max-exp" type="number" min="0" step="0.01" value="15">
        </label>
        <label>
          1時間あたりのXP付与回数
          <input id="events-per-hour" type="number" min="0.01" step="0.1" value="1">
        </label>
        <label>
          1日あたりの活動時間
          <input id="hours-per-day" type="number" min="0.01" max="24" step="0.1" value="2">
        </label>
      </div>

      <div id="custom-fields" class="calculator-grid" hidden>
        <label>
          次レベル必要EXPの式（L=現在レベル）
          <input id="next-formula" type="text" maxlength="200" value="5 * L ** 2 + 50 * L">
        </label>
        <label>
          累積EXPの式（任意。空欄なら次レベル式を合算）
          <input id="total-formula" type="text" maxlength="200" placeholder="例: 5 * L ** 3">
        </label>
      </div>

      <p id="calculator-error" role="alert"></p>
      <div class="calculator-results">
        <table>
          <thead>
            <tr>
              <th>付与パターン</th>
              <th>目標までの必要XP</th>
              <th>必要な付与回数</th>
              <th>活動時間の目安</th>
              <th>日数の目安</th>
            </tr>
          </thead>
          <tbody id="results"></tbody>
        </table>
      </div>
      <p class="calculator-note">
        レベル1から目標レベルに到達するまでの累積XPで計算します。
        レベル上限、既に所持しているXP、期間中の設定変更は考慮しません。
      </p>
      <p><a href="rank">← ランクシステムの説明へ戻る</a></p>

      <div class="footer">
  <p>© 2026 <a href="https://hmk.delien.xyz/">けい</a> — Cultivate Bot ／ <a href="https://hmk.delien.xyz/cultivate/terms">利用規約</a></p>
</div>

    </div>
  </main>
  <script>
    (function() {
      const templates = {
        easy_start: '5 * L ** 2 + 50 * L',
        current: '5 * L ** 2 + 50 * L + 100',
        linear: '30 * L + 20',
        gentle: '3 * L ** 2 + 30 * L + 15'
      };
      const curve = document.getElementById('curve');
      const customFields = document.getElementById('custom-fields');
      const results = document.getElementById('results');
      const error = document.getElementById('calculator-error');
      const params = new URLSearchParams(window.location.search);
      const formatter = new Intl.NumberFormat('ja-JP', {
        maximumFractionDigits: 2
      });

      function pythonRound(value, digits) {
        const factor = Math.pow(10, digits || 0);
        const scaled = value * factor;
        const lower = Math.floor(scaled);
        const fraction = scaled - lower;
        let rounded = lower;
        if (fraction > 0.5 || (fraction === 0.5 && lower % 2 !== 0)) {
          rounded++;
        }
        return rounded / factor;
      }

      function evaluate(source, level) {
        const tokens = source.match(
          /\s*(\*\*|\/\/|[()+\-*\/%,]|(?:\d+(?:\.\d*)?|\.\d+)|[A-Za-z_]\w*)/g
        );
        if (!tokens || tokens.join('').replace(/\s/g, '') !== source.replace(/\s/g, '')) {
          throw new Error('数式に使用できない文字があります。');
        }
        const list = tokens.map(token => token.trim());
        let index = 0;
        const peek = () => list[index];
        const take = token => {
          if (peek() !== token) throw new Error('数式の構文を確認してください。');
          index++;
        };
        const primary = () => {
          if (peek() === '(') {
            index++;
            const value = expression();
            take(')');
            return value;
          }
          if (/^(?:\d+(?:\.\d*)?|\.\d+)$/.test(peek() || '')) {
            return Number(list[index++]);
          }
          const name = peek();
          if (!name) throw new Error('数式の構文を確認してください。');
          index++;
          if (name === 'L') return level;
          if (!['min', 'max', 'abs', 'pow', 'int', 'float', 'round'].includes(name)) {
            throw new Error('使える変数はL、関数はmin/max/abs/pow/int/float/roundです。');
          }
          take('(');
          const args = [expression()];
          while (peek() === ',') {
            index++;
            args.push(expression());
          }
          take(')');
          const funcs = {
            min: Math.min,
            max: Math.max,
            abs: Math.abs,
            pow: Math.pow,
            int: Math.trunc,
            float: Number,
            round: pythonRound
          };
          return funcs[name](...args);
        };
        const power = () => {
          const left = primary();
          if (peek() === '**') {
            index++;
            return Math.pow(left, factor());
          }
          return left;
        };
        const factor = () => {
          if (peek() === '+') { index++; return factor(); }
          if (peek() === '-') { index++; return -factor(); }
          return power();
        };
        const term = () => {
          let value = factor();
          while (['*', '/', '//', '%'].includes(peek())) {
            const op = list[index++];
            const right = factor();
            if (op === '*') value *= right;
            if (op === '/') value /= right;
            if (op === '//') value = Math.floor(value / right);
            if (op === '%') value %= right;
          }
          return value;
        };
        const expression = () => {
          let value = term();
          while (peek() === '+' || peek() === '-') {
            const op = list[index++];
            const right = term();
            value = op === '+' ? value + right : value - right;
          }
          return value;
        };
        const value = expression();
        if (index !== list.length || !Number.isFinite(value)) {
          throw new Error('数式の結果が不正です。');
        }
        return Math.max(1, Math.trunc(value));
      }

      function calculate() {
        error.textContent = '';
        results.replaceChildren();
        customFields.hidden = curve.value !== 'custom';
        try {
          const target = Number(document.getElementById('target-level').value);
          const minExp = Number(document.getElementById('min-exp').value);
          const maxExp = Number(document.getElementById('max-exp').value);
          const events = Number(document.getElementById('events-per-hour').value);
          const hours = Number(document.getElementById('hours-per-day').value);
          if (!Number.isInteger(target) || target < 2 || target > 10000) {
            throw new Error('目標レベルは2～10000の整数で入力してください。');
          }
          if (![minExp, maxExp, events, hours].every(Number.isFinite)
              || minExp < 0 || maxExp < minExp || events <= 0
              || hours <= 0 || hours > 24) {
            throw new Error('EXP範囲・付与回数・活動時間を確認してください。');
          }
          const nextFormula = curve.value === 'custom'
            ? document.getElementById('next-formula').value.trim()
            : templates[curve.value];
          const totalFormula = curve.value === 'custom'
            ? document.getElementById('total-formula').value.trim()
            : '';
          let neededXp = 0;
          if (totalFormula) {
            neededXp = evaluate(totalFormula, target);
            if (target > 1 && evaluate(totalFormula, target - 1) > neededXp) {
              throw new Error('累積EXP式はレベルとともに増加する必要があります。');
            }
          } else {
            for (let level = 1; level < target; level++) {
              neededXp += evaluate(nextFormula, level);
              if (neededXp > Number.MAX_SAFE_INTEGER) {
                throw new Error('目標レベルが高すぎて計算できません。');
              }
            }
          }
          const patterns = [
            ['常に最低値', minExp],
            ['常に平均値', (minExp + maxExp) / 2],
            ['常に最高値', maxExp]
          ];
          patterns.forEach(([label, exp]) => {
            const count = exp > 0 ? Math.ceil(neededXp / exp) : Infinity;
            const totalHours = count / events;
            const days = totalHours / hours;
            const row = document.createElement('tr');
            [
              label,
              `${formatter.format(neededXp)} XP`,
              Number.isFinite(count) ? formatter.format(count) : '付与なし',
              Number.isFinite(totalHours) ? formatDuration(totalHours) : '算出不可',
              Number.isFinite(days) ? `${formatter.format(days)}日` : '算出不可'
            ].forEach(value => {
              const cell = document.createElement('td');
              cell.textContent = value;
              row.appendChild(cell);
            });
            results.appendChild(row);
          });
        } catch (exception) {
          error.textContent = exception.message;
        }
      }

      function loadSettingsFromQuery() {
        const modeNames = {
          '0': '固定EXP',
          '1': '一様ランダム',
          '2': '三角分布ランダム',
          '3': 'カスタムEXP数式'
        };
        const modeName = modeNames[params.get('mode')];
        if (modeName) {
          const source = document.getElementById('settings-source');
          source.hidden = false;
          source.textContent =
            `Bot設定プレビューから読み込んだ値です（${modeName}）。`;
        }
        const activity = params.get('activity');
        if (activity === 'chat' || activity === 'vc') {
          document.getElementById('activity').value = activity;
        }
        const curveValue = params.get('curve');
        if (curveValue === 'custom') {
          curve.value = 'custom';
          document.getElementById('next-formula').value =
            params.get('next') || '';
          document.getElementById('total-formula').value =
            params.get('total') || '';
        } else if (curveValue && templates[curveValue]) {
          curve.value = curveValue;
        }
        const prefix = document.getElementById('activity').value;
        const minimum = params.get(`${prefix}_min`);
        const maximum = params.get(`${prefix}_max`);
        const events = params.get(`${prefix}_events`);
        if (minimum !== null) {
          document.getElementById('min-exp').value = minimum;
        }
        if (maximum !== null) {
          document.getElementById('max-exp').value = maximum;
        }
        if (events !== null) {
          document.getElementById('events-per-hour').value = events;
        }
      }

      document.getElementById('activity').addEventListener('change', () => {
        const prefix = document.getElementById('activity').value;
        const minimum = params.get(`${prefix}_min`);
        const maximum = params.get(`${prefix}_max`);
        const events = params.get(`${prefix}_events`);
        if (minimum !== null) {
          document.getElementById('min-exp').value = minimum;
        }
        if (maximum !== null) {
          document.getElementById('max-exp').value = maximum;
        }
        if (events !== null) {
          document.getElementById('events-per-hour').value = events;
        }
        calculate();
      });

      function formatDuration(hours) {
        if (hours < 1) return `${formatter.format(hours * 60)}分`;
        if (hours < 24) return `${formatter.format(hours)}時間`;
        return `${formatter.format(hours / 24)}日相当`;
      }

      document.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', calculate);
        input.addEventListener('change', calculate);
      });
      loadSettingsFromQuery();
      calculate();
    })();
  </script>
</body>
</html>
