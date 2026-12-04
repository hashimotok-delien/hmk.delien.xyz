<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>
// リロード時だけ先頭へ戻す（戻る/進むのスクロール復元は維持）
(function(){
  var nav = window.performance && performance.getEntriesByType
    ? performance.getEntriesByType("navigation")[0]
    : null;
  var isReload = nav
    ? nav.type === "reload"
    : (performance.navigation && performance.navigation.type === 1);
  if (!isReload) return;
  if ("scrollRestoration" in history) history.scrollRestoration = "manual";
  function toTop(){
    var root = document.documentElement;
    var prev = root.style.scrollBehavior;
    root.style.scrollBehavior = "auto";
    window.scrollTo(0, 0);
    root.style.scrollBehavior = prev;
  }
  toTop();
  document.addEventListener("DOMContentLoaded", toTop, { once: true });
  window.addEventListener("load", toTop, { once: true });
})();
</script>
<title>けい Portfolio</title>
<meta name="description" content="けい（hashimotok）のポートフォリオ。Discord Bot「𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮」「RoyalGuide」、予定管理システム「DeLien Calendar」、Windows向けオーディオミキサー「PulseWeaver」などの制作物と、Web・Bot・デスクトップアプリ開発のスキルを紹介します。">
<meta property="og:type" content="website">
<meta property="og:site_name" content="けい Portfolio">
<meta property="og:title" content="けい Portfolio">
<meta property="og:description" content="使えないなら作ってしまえ。Discord Bot・Web・デスクトップアプリを作るエンジニア けい のポートフォリオ。">
<meta property="og:url" content="https://hmk.delien.xyz/">
<meta property="og:locale" content="ja_JP">
<meta property="og:image" content="https://hmk.delien.xyz/assets/img/ogp.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="けい — 使えないなら作ってしまえ。Portfolio">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="けい Portfolio">
<meta name="twitter:description" content="使えないなら作ってしまえ。Discord Bot・Web・デスクトップアプリを作るエンジニア けい のポートフォリオ。">
<meta name="twitter:image" content="https://hmk.delien.xyz/assets/img/ogp.jpg">

<link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
<link rel="icon" type="image/png" sizes="16x16" href="favicon.png">
<link rel="shortcut icon" href="favicon.ico">
<link rel="apple-touch-icon" href="favicon.png">

<style>
/* セルフホストフォント（日本語サブセット） */
@font-face{
  font-family:'Noto Sans JP';
  src:url("./assets/fonts/noto-sans-jp-400.woff2?v=<?= @filemtime(__DIR__ . '/assets/fonts/noto-sans-jp-400.woff2') ?: time() ?>") format("woff2");
  font-weight:400;font-style:normal;font-display:swap;
}
@font-face{
  font-family:'Noto Sans JP';
  src:url("./assets/fonts/noto-sans-jp-600.woff2?v=<?= @filemtime(__DIR__ . '/assets/fonts/noto-sans-jp-600.woff2') ?: time() ?>") format("woff2");
  font-weight:600;font-style:normal;font-display:swap;
}
@font-face{
  font-family:'Noto Sans JP';
  src:url("./assets/fonts/noto-sans-jp-700.woff2?v=<?= @filemtime(__DIR__ . '/assets/fonts/noto-sans-jp-700.woff2') ?: time() ?>") format("woff2");
  font-weight:700;font-style:normal;font-display:swap;
}
@font-face{
  font-family:'Orbitron';
  src:url("./assets/fonts/orbitron.woff2?v=<?= @filemtime(__DIR__ . '/assets/fonts/orbitron.woff2') ?: time() ?>") format("woff2");
  font-weight:400 900;font-style:normal;font-display:swap;
}

:root{
  --bg-primary:#0a0a0f;
  --bg-secondary:#12121a;
  --bg-card:rgba(18,18,26,.8);
  --text-primary:#e0e0e0;
  --text-secondary:rgba(224,224,224,.72);
  --text-muted:rgba(224,224,224,.5);
  --accent:#00e5ff;
  --accent-dim:rgba(0,229,255,.12);
  --accent-glow:rgba(0,229,255,.5);
  --border:rgba(0,229,255,.15);
  --border-accent:rgba(0,229,255,.45);
}

*{box-sizing:border-box;}

html{background:var(--bg-primary);scroll-behavior:smooth;}

body{
  margin:0;
  font-family:'Noto Sans JP',sans-serif;
  background:var(--bg-primary);
  color:var(--text-primary);
  line-height:1.8;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}

/* 背景の静的なグリッド（アニメーションなし＝軽量） */
body::before{
  content:"";
  position:fixed;
  inset:0;
  background:
    linear-gradient(rgba(0,229,255,.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,229,255,.03) 1px, transparent 1px);
  background-size:48px 48px;
  pointer-events:none;
  z-index:-1;
}

a{color:var(--accent);}

#progress-bar{
  position:fixed;top:0;left:0;height:3px;width:0%;
  background:var(--accent);
  box-shadow:0 0 10px var(--accent);
  z-index:9999;
}

.sr-only{
  position:absolute;width:1px;height:1px;padding:0;margin:-1px;
  overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;
}

/* ================= ヒーロー ================= */
.hero{
  position:relative;
  min-height:100vh;
  min-height:100svh;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#000;
  overflow:hidden;
}

/* ターミナル */
.term{
  width:min(880px,92vw);
  border:1px solid rgba(0,229,255,.18);
  border-radius:12px;
  background:#050508;
  box-shadow:0 0 60px rgba(0,229,255,.08);
  overflow:hidden;
}
.term-bar{
  display:flex;align-items:center;gap:7px;
  padding:10px 14px;
  background:#101018;
  border-bottom:1px solid rgba(255,255,255,.06);
}
.term-bar .dot{width:11px;height:11px;border-radius:50%;display:inline-block;}
.dot.r{background:#ff5f57;}
.dot.y{background:#febc2e;}
.dot.g{background:#28c840;}
.term-title{
  margin-left:10px;
  font-family:'Orbitron',monospace;
  font-size:.72rem;
  letter-spacing:1px;
  color:var(--text-muted);
}
.term-body{
  padding:20px 22px 26px;
  overflow-x:auto;
  scrollbar-width:thin;
  scrollbar-color:rgba(0,229,255,.25) transparent;
}
.code-body{
  margin:0;
  font-family:ui-monospace,'SFMono-Regular','Menlo','Consolas','Noto Sans JP',monospace;
  font-size:clamp(.72rem,1.5vw,.9rem);
  line-height:1.75;
  white-space:pre;
  color:#c8ccd4;
}
.code-line{display:block;}
.code-line:empty::after{content:"\200b";}

/* シンタックスハイライト */
.kw{color:#ff79c6;}
.ns{color:#00e5ff;}
.cls{color:#ffd479;}
.fn{color:#82aaff;}
.st{color:#a5e075;}
.cm{color:#5c6370;font-style:italic;}
.pl{color:#c8ccd4;}

.code-cursor{
  display:inline-block;
  width:.55em;height:1.05em;
  margin-left:1px;
  vertical-align:-.18em;
  background:var(--accent);
  animation:blink 1s steps(1) infinite;
}
@keyframes blink{50%{opacity:0;}}

/* 半透明黒オーバーレイ（5秒後に自動でフェードイン） */
.hero-overlay{
  position:absolute;
  inset:0;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  text-align:center;
  padding:24px;
  background:rgba(0,0,0,.8);
  opacity:0;
  pointer-events:none;
  animation:heroIn .9s ease 5s forwards;
}
@keyframes heroIn{
  from{opacity:0;}
  to{opacity:1;}
}

.hero-icon{
  width:104px;height:104px;
  border-radius:50%;
  border:2px solid var(--border-accent);
  box-shadow:0 0 32px var(--accent-glow);
  object-fit:cover;
}

.hero-copy{
  margin:28px 0 0;
  font-weight:700;
  font-size:clamp(1.25rem,3.6vw,2.1rem);
  line-height:1.6;
  letter-spacing:.06em;
  text-shadow:0 0 20px rgba(0,229,255,.45);
}
.hero-copy span{display:block;}

.scroll-cue{
  position:absolute;
  bottom:26px;
  left:50%;
  transform:translateX(-50%);
  font-family:'Orbitron',sans-serif;
  font-size:.72rem;
  letter-spacing:3px;
  color:var(--text-muted);
  animation:bounce 2s ease-in-out infinite;
}
@keyframes bounce{
  50%{transform:translate(-50%,8px);}
}

/* ================= 共通レイアウト ================= */
main{display:block;}

.wrap{
  max-width:1120px;
  margin:0 auto;
  padding:96px 24px;
  opacity:0;
  transform:translateY(32px);
  transition:opacity .7s ease,transform .7s ease;
}
.wrap.in{opacity:1;transform:none;}

h2{
  margin:0 0 28px;
  font-size:clamp(1.15rem,2.6vw,1.5rem);
  border-left:4px solid var(--accent);
  padding-left:12px;
  letter-spacing:.04em;
}

/* About */
.about-head{
  display:flex;
  align-items:center;
  gap:24px;
  margin-bottom:24px;
}
.about-head img{
  width:84px;height:84px;
  border-radius:50%;
  border:2px solid var(--border-accent);
  object-fit:cover;
}
.about-head p{margin:6px 0 0;color:var(--text-secondary);}
.about-head h2{border:0;padding:0;margin:0;}

.skills{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin-top:24px;
}
.skills span{
  padding:5px 12px;
  border-radius:999px;
  border:1px solid var(--border);
  background:rgba(0,229,255,.06);
  color:var(--accent);
  font-size:.8rem;
  font-weight:600;
}

/* 線幅をそろえたアイコン（絵文字は端末ごとに絵柄が変わるため使わない） */
.icon{
  width:1em;height:1em;
  flex:0 0 auto;
  color:var(--accent);
}
.bot-mark{
  width:1em;height:1em;
  margin-left:.16em;
  vertical-align:-.12em;
  color:var(--accent);
}

/* ================= つくったもの ================= */
.service-grid{
  display:grid;
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:20px;
}
.service{
  display:flex;
  flex-direction:column;
  padding:24px;
  border:1px solid var(--border);
  border-radius:18px;
  background:var(--bg-card);
  line-height:1.7;
  transition:border-color .3s;
}
.service.main{
  border-color:var(--border-accent);
}
.service:hover{
  border-color:var(--border-accent);
}
.service h3{
  display:flex;
  align-items:center;
  gap:.45em;
  margin:0 0 8px;
  font-size:1.15rem;
  letter-spacing:.03em;
}
.service .lead{
  margin:0 0 16px;
  font-size:.85rem;
  color:var(--text-secondary);
}
.points{
  list-style:none;
  margin:0 0 24px;
  padding:0;
  display:grid;
  gap:6px;
  font-size:.82rem;
  color:var(--text-secondary);
}
.points li{padding-left:1.1em;position:relative;}
.points li::before{
  content:"▸";
  position:absolute;left:0;
  color:var(--accent);
}
.actions{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  margin-top:auto;
}

.btn{
  display:inline-block;
  padding:9px 18px;
  border-radius:9px;
  border:1px solid var(--border-accent);
  background:transparent;
  color:var(--accent);
  font-size:.82rem;
  font-weight:600;
  text-decoration:none;
  transition:background .3s;
}
.btn:hover{
  background:var(--accent-dim);
}
.btn-solid{
  background:var(--accent);
  color:#000;
  border-color:var(--accent);
}
.btn-solid:hover{
  background:#00c9e0;
}

/* ================= Profile / Links ================= */
.trio{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:20px;
}
.panel{
  padding:24px;
  border:1px solid var(--border);
  border-radius:16px;
  background:var(--bg-card);
  line-height:1.75;
}
.panel h2{
  margin-bottom:16px;
  font-size:1.05rem;
  border:0;
  padding:0;
  color:var(--accent);
}
.panel p{margin:0;color:var(--text-secondary);font-size:.88rem;}
.panel .links{display:flex;flex-direction:column;gap:10px;margin-top:4px;}
.panel .links .btn{text-align:center;}

/* ================= CTA ================= */
.cta{
  text-align:center;
  padding:48px 24px;
  border:1px solid var(--border-accent);
  border-radius:24px;
  background:rgba(0,229,255,.06);
}
.cta h2{
  border:0;
  padding:0;
  margin:0 0 16px;
  font-size:clamp(1.35rem,3vw,1.9rem);
}
.cta p{
  max-width:560px;
  margin:0 auto 24px;
  color:var(--text-secondary);
  font-size:.9rem;
}

/* ================= フッター ================= */
footer{
  max-width:1120px;
  margin:0 auto;
  padding:24px 24px 72px;
  display:flex;
  align-items:center;
  gap:16px;
}
footer span{
  flex:1;
  border-top:1px dashed rgba(0,229,255,.35);
}
footer p{
  margin:0;
  font-size:.78rem;
  letter-spacing:.5px;
  color:var(--text-muted);
  white-space:nowrap;
}

/* ================= About 補足 ================= */
.intro{
  margin:0 0 24px;
  max-width:780px;
  font-size:.92rem;
  color:var(--text-secondary);
}

.stats{
  display:grid;
  grid-template-columns:repeat(5,minmax(0,1fr));
  gap:16px;
  margin:0 0 24px;
}
.stat{
  padding:16px;
  border:1px solid var(--border);
  border-radius:14px;
  background:var(--bg-card);
  text-align:center;
}
.stat .num{
  display:block;
  font-family:'Orbitron',sans-serif;
  font-size:clamp(1.2rem,2.4vw,1.65rem);
  line-height:1.1;
  color:var(--accent);
}
.stat .num .unit{font-size:.5em;margin-left:2px;}
.stat .label{
  display:block;
  margin-top:6px;
  font-size:.72rem;
  color:var(--text-muted);
}

/* ================= 依頼できる内容 ================= */
.note{
  margin:-14px 0 24px;
  font-size:.8rem;
  color:var(--text-muted);
}
.offers{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:16px;
}
.offer{
  padding:20px;
  border:1px solid var(--border);
  border-radius:14px;
  background:var(--bg-card);
  transition:border-color .3s;
}
.offer:hover{
  border-color:var(--border-accent);
}
.offer-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  margin-bottom:6px;
}
.offer-head h3{margin:0;font-size:.98rem;}
.offer p{margin:0;font-size:.82rem;color:var(--text-secondary);}
.badge{
  flex:0 0 auto;
  padding:3px 10px;
  border-radius:999px;
  border:1px solid var(--border-accent);
  background:rgba(0,229,255,.08);
  color:var(--accent);
  font-size:.68rem;
  font-weight:600;
  white-space:nowrap;
}
.badge.ask{
  border-color:rgba(255,212,121,.45);
  background:rgba(255,212,121,.08);
  color:#ffd479;
}

/* ================= 経歴 ================= */
.timeline{
  position:relative;
  list-style:none;
  margin:0;
  padding:0 0 0 6px;
}
.timeline::before{
  content:"";
  position:absolute;
  top:6px;bottom:6px;left:6px;
  width:1px;
  background:linear-gradient(var(--accent),rgba(0,229,255,.05));
}
.timeline li{
  position:relative;
  padding:0 0 22px 30px;
}
.timeline li:last-child{padding-bottom:0;}
.timeline li::before{
  content:"";
  position:absolute;
  top:7px;left:0;
  width:13px;height:13px;
  border:2px solid var(--accent);
  border-radius:50%;
  background:var(--bg-primary);
  box-shadow:0 0 10px rgba(0,229,255,.5);
}
.timeline .when{
  display:block;
  font-family:'Orbitron',sans-serif;
  font-size:.72rem;
  letter-spacing:1px;
  color:var(--accent);
}
.timeline .what{font-size:.9rem;color:var(--text-secondary);}

/* ================= GitHub カード ================= */
.gh{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:14px;
}
.gh-card{
  display:block;
  border:1px solid var(--border);
  border-radius:14px;
  overflow:hidden;
  background:var(--bg-card);
  transition:border-color .3s;
}
.gh-card:hover{
  border-color:var(--border-accent);
}
.gh-card.wide{grid-column:1 / -1;}
.gh-card img{display:block;width:100%;height:auto;}

/* ================= レスポンシブ ================= */
@media (max-width:900px){
  .service-grid{grid-template-columns:1fr;}
  .trio{grid-template-columns:1fr;}
  .stats{grid-template-columns:repeat(3,minmax(0,1fr));}
  .offers{grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media (max-width:600px){
  .wrap{padding:72px 16px;}
  .term-body{padding:16px 14px 22px;}
  .code-body{font-size:.62rem;line-height:1.7;}
  .about-head{flex-direction:column;text-align:center;gap:14px;}
  .stats{grid-template-columns:repeat(2,minmax(0,1fr));}
  .offers{grid-template-columns:1fr;}
  .gh{grid-template-columns:1fr;}
  .gh-card.wide{grid-column:auto;}
  .hero-icon{width:88px;height:88px;}
  footer{flex-direction:column;gap:12px;padding-bottom:48px;text-align:center;}
  footer span{width:100%;flex:0 0 auto;}
}

/* 動きを減らす設定 */
@media (prefers-reduced-motion: reduce){
  html{scroll-behavior:auto;}
  .wrap{transition:none;opacity:1;transform:none;}
  .hero-overlay{animation-delay:0s;}
  .code-cursor,.scroll-cue{animation:none;}
}
</style>
</head>

<body>
<div id="progress-bar"></div>

<h1 class="sr-only">けい Portfolio</h1>

<!-- ============ ヒーロー：コード演出 → コピー ============ -->
<header class="hero">
  <div class="term" aria-hidden="true">
    <div class="term-bar">
      <span class="dot r"></span><span class="dot y"></span><span class="dot g"></span>
      <span class="term-title">kei@dev — python bot.py</span>
    </div>
    <div class="term-body">
      <pre class="code-body" id="codeBody"><span class="code-cursor" id="codeCursor"></span></pre>
    </div>
  </div>

  <div class="hero-overlay">
    <img class="hero-icon"
         src="./assets/img/kei_icon-120.webp?v=<?= @filemtime(__DIR__ . '/assets/img/kei_icon-120.webp') ?: time() ?>"
         alt="けい" width="104" height="104" decoding="async">
    <p class="hero-copy">
      <span>使えないなら作ってしまえ</span>
      <span>気に入らないなら作ってしまえ</span>
    </p>
    <div class="scroll-cue">↓ SCROLL ↓</div>
  </div>
</header>

<main>

<?php
// 開発歴は 2018.10 開始として自動計算する（毎年更新）
$devYears = (new DateTime('2018-10-01'))->diff(new DateTime())->y;
?>

<!-- About -->
<section class="wrap" id="about">
  <div class="about-head">
    <picture>
      <source srcset="./assets/img/kei_icon-120.webp?v=<?= @filemtime(__DIR__ . '/assets/img/kei_icon-120.webp') ?: time() ?> 1x, ./assets/img/kei_icon.webp?v=<?= @filemtime(__DIR__ . '/assets/img/kei_icon.webp') ?: time() ?> 2x" type="image/webp">
      <img src="./assets/img/kei_icon-120.webp?v=<?= @filemtime(__DIR__ . '/assets/img/kei_icon-120.webp') ?: time() ?>" alt="けい" width="84" height="84" decoding="async">
    </picture>
    <div>
      <h2>けい<svg class="bot-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="8" width="14" height="11" rx="3"/><path d="M12 8V5"/><circle cx="12" cy="4" r="1"/><circle cx="9.5" cy="13" r="1" fill="currentColor" stroke="none"/><circle cx="14.5" cy="13" r="1" fill="currentColor" stroke="none"/><path d="M10 16h4"/></svg></h2>
      <p>Discord Bot・Web・デスクトップアプリを作る個人エンジニア。運営の「面倒」を自動化するのが得意です。</p>
    </div>
  </div>

  <p class="intro">Discord サーバーの運営を仕組み化する Bot を中心に、Web サイトや Windows 向けデスクトップアプリまで個人で開発しています。「こう動いてほしい」を形にするのが好きで、使えないなら自分で作るタイプ。企画から設計・実装・運用まで一通り担当します。企業案件なども小規模ですが請け負っています。</p>

  <div class="stats">
    <div class="stat"><span class="num"><?= $devYears ?><span class="unit">年</span></span><span class="label">開発歴</span></div>
    <div class="stat"><span class="num">4<span class="unit">個</span></span><span class="label">公開プロダクト</span></div>
    <div class="stat"><span class="num">51<span class="unit">+</span></span><span class="label">導入サーバー</span></div>
    <div class="stat"><span class="num">5<span class="unit">件+</span></span><span class="label">イベ鯖Bot貸出</span></div>
    <div class="stat"><span class="num">2<span class="unit">件</span></span><span class="label">出店</span></div>
  </div>

  <div class="skills">
    <span>Python</span>
    <span>Java</span>
    <span>C#</span>
    <span>PHP</span>
    <span>HTML</span>
    <span>CSS</span>
    <span>JavaScript</span>
    <span>SQL</span>
  </div>
</section>

<!-- つくったもの -->
<section class="wrap" id="works">
  <h2>つくったもの</h2>

  <div class="service-grid">

    <article class="service main">
      <h3><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20c8 1 16-4 16-16-8 0-16 4-16 12"/><path d="M4 20c0-4 2-8 6-10"/></svg>𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮</h3>
      <p class="lead">これ1つで“運営が回る”界隈サーバーを構築。運営・VC・ユーザー管理の作業を、ボタン操作と自動化でまとめて引き受ける Discord Bot。</p>
      <ul class="points">
        <li>運営パネル・設定・吊下げメッセージ</li>
        <li>VC運用（裏2shot・寝落ち送り・カウンター）</li>
        <li>入退室・ロール同期・カテゴリ権限</li>
        <li>プロフィール・ランク・予約投稿</li>
      </ul>
      <div class="actions">
        <a class="btn" href="./cultivate/">詳細を見る</a>
        <a class="btn" href="https://docs.delien.xyz/cultivate/" target="_blank" rel="noopener">ドキュメント</a>
      </div>
    </article>

    <article class="service">
      <h3><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8l4 3 5-6 5 6 4-3-2 10H5L3 8z"/><path d="M5 18h14"/></svg>RoyalGuide</h3>
      <p class="lead">投稿者プリセット・保存先チャンネル・SoundCloud再生を、この1台にまとめた Discord Bot。設定はスラッシュコマンドとボタンだけで完結。</p>
      <ul class="points">
        <li>投稿者プリセット（最大24件）</li>
        <li>保存先チャンネルの一元管理</li>
        <li>SoundCloud再生（100曲キュー）</li>
        <li>常設の再生コントロールパネル</li>
      </ul>
      <div class="actions">
        <a class="btn" href="./royalguide/">詳細を見る</a>
        <a class="btn" href="https://docs.delien.xyz/royalguide/" target="_blank" rel="noopener">ドキュメント</a>
      </div>
    </article>

    <article class="service">
      <h3><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/><circle cx="9" cy="6" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="8" cy="18" r="2"/></svg>PulseWeaver</h3>
      <p class="lead">H/W入力6・バーチャル入力3の計9系統を、H/W出力A1〜A4へ振り分ける Windows 向けの無料オーディオミキサー。</p>
      <ul class="points">
        <li>9入力 → 4出力の自由なルーティング</li>
        <li>ループバック取り込み</li>
        <li>構成をJSONで保存・即切替</li>
        <li>無料・自動更新</li>
      </ul>
      <div class="actions">
        <a class="btn" href="./pulseweaver/">詳細を見る</a>
        <a class="btn btn-solid" href="https://github.com/hashimotok-delien/PulseWeaver/releases" target="_blank" rel="noopener">ダウンロード</a>
      </div>
    </article>

    <article class="service">
      <h3><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>DeLien Calendar</h3>
      <p class="lead">Googleカレンダー風の予定管理システム。グループ単位で予定を管理し、公開設定・招待・画像出力・Discord通知までこなす。</p>
      <ul class="points">
        <li>月 / 週 / 日表示・複数日バー</li>
        <li>3段階の公開設定</li>
        <li>5段階の権限とメンバー招待</li>
        <li>Discord通知・リマインド</li>
      </ul>
      <div class="actions">
        <a class="btn" href="./deliencalendar/">詳細を見る</a>
        <a class="btn" href="https://calendar.delien.xyz" target="_blank" rel="noopener">サービスを開く</a>
      </div>
    </article>

  </div>
</section>

<!-- 依頼できる内容 -->
<section class="wrap" id="work-with-me">
  <h2>依頼できる内容</h2>
  <p class="note">※いずれも有料です（一部の Bot 機能は無料で利用できます）。企業案件なども小規模ですが受け付けています。</p>
  <div class="offers">
    <div class="offer">
      <div class="offer-head"><h3>Discord Bot 開発</h3><span class="badge">対応可</span></div>
      <p>運営自動化・イベント用の Bot を設計から実装まで</p>
    </div>
    <div class="offer">
      <div class="offer-head"><h3>Web サイト制作</h3><span class="badge">対応可</span></div>
      <p>PHP / 静的サイト。ドキュメントサイトやランディングページ</p>
    </div>
    <div class="offer">
      <div class="offer-head"><h3>Windows デスクトップアプリ</h3><span class="badge">対応可</span></div>
      <p>C#。音声処理・常駐系のツール開発</p>
    </div>
    <div class="offer">
      <div class="offer-head"><h3>既存 Bot の改修・移行</h3><span class="badge ask">応相談</span></div>
      <p>古い Bot の更新や、別フレームワークへの移行</p>
    </div>
    <div class="offer">
      <div class="offer-head"><h3>システム設計・要件整理</h3><span class="badge ask">応相談</span></div>
      <p>実装前の設計相談のみでも対応します</p>
    </div>
  </div>
</section>

<!-- GitHub -->
<section class="wrap" id="github">
  <h2>GitHub</h2>
  <div class="gh">
    <a class="gh-card wide" href="https://github.com/hashimotok-delien" target="_blank" rel="noopener">
      <img src="https://github-profile-summary-cards.vercel.app/api/cards/profile-details?username=hashimotok-delien&theme=github_dark" alt="GitHub プロフィール統計" loading="lazy" decoding="async">
    </a>
    <a class="gh-card" href="https://github.com/hashimotok-delien" target="_blank" rel="noopener">
      <img src="https://github-profile-summary-cards.vercel.app/api/cards/most-commit-language?username=hashimotok-delien&theme=github_dark" alt="よく使う言語" loading="lazy" decoding="async">
    </a>
    <a class="gh-card" href="https://github.com/hashimotok-delien" target="_blank" rel="noopener">
      <img src="https://github-profile-summary-cards.vercel.app/api/cards/productive-time?username=hashimotok-delien&theme=github_dark&utcOffset=9" alt="よく活動する時間帯" loading="lazy" decoding="async">
    </a>
  </div>
</section>

<!-- 経歴 -->
<section class="wrap" id="history">
  <h2>経歴</h2>
  <ol class="timeline">
    <li><span class="when">2018.10</span><span class="what">プログラミング開始（Java）</span></li>
    <li><span class="when">2018.11</span><span class="what">Web サイト制作（現在は閉鎖 / HTML）</span></li>
    <li><span class="when">2019.01</span><span class="what">Python 学習</span></li>
    <li><span class="when">2019.02</span><span class="what">依頼受注開始</span></li>
    <li><span class="when">2020.10</span><span class="what">企業案件受注</span></li>
    <li><span class="when">2021.07</span><span class="what">PHP 学習 / YouTube チャンネル登録者確認ツール作成</span></li>
    <li><span class="when">2021.08</span><span class="what">Web サイト制作（現在は閉鎖 / PHP）</span></li>
    <li><span class="when">2021.10</span><span class="what">テキストエディタ開発（Python）</span></li>
    <li><span class="when">2025.07</span><span class="what">𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮 開発開始</span></li>
    <li><span class="when">2026.04</span><span class="what">ポートフォリオ 公開</span></li>
    <li><span class="when">2026.10</span><span class="what">PulseWeaver 公開</span></li>
  </ol>
</section>

<!-- ブログ（準備中のため非表示。公開時にこのコメントを外す）
<section class="wrap" id="blog">
  <h2>ブログ</h2>
  <div class="service-grid">
    <a class="panel" href="#">
      <h3>記事タイトル</h3>
      <p>2025.xx.xx</p>
      <p>記事の概要がここに入ります。</p>
    </a>
    <a class="panel" href="#">
      <h3>記事タイトル</h3>
      <p>2025.xx.xx</p>
      <p>記事の概要がここに入ります。</p>
    </a>
  </div>
</section>
-->

<!-- Profile / Projects / Links -->
<section class="wrap">
  <div class="trio">
    <div class="panel">
      <h2>Profile</h2>
      <p>Discord Botエンジニア / 鯖主<br>イベ鯖Bot貸出 5件+（非公開含む） / 出店 2件</p>
    </div>

    <div class="panel">
      <h2>Projects</h2>
      <p><strong>Activate</strong> — イベ鯖専用Bot<br><strong>兄弟Bot</strong> — VCイベント自動化</p>
    </div>

    <div class="panel">
      <h2>Links</h2>
      <div class="links">
        <a class="btn" href="https://x.com/hashimotok0808" target="_blank" rel="noopener">X (Twitter)</a>
        <a class="btn" href="https://github.com/hashimotok-delien/" target="_blank" rel="noopener">GitHub</a>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="wrap">
  <div class="cta">
    <h2>𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮を体験しよう</h2>
    <p>運営・VC・ユーザー管理の作業を、ボタン操作と自動化でまとめて引き受ける Discord Bot。まずはサーバーに招待して、その手軽さを体感してください。</p>
    <a class="btn btn-solid" href="./cultivate/">𝓒𝓾𝓵𝓽𝓲𝓿𝓪𝓽𝓮を見る</a>
  </div>
</section>

</main>

<footer>
  <span aria-hidden="true"></span>
  <p>©2026 けい<svg class="bot-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="8" width="14" height="11" rx="3"/><path d="M12 8V5"/><circle cx="12" cy="4" r="1"/><circle cx="9.5" cy="13" r="1" fill="currentColor" stroke="none"/><circle cx="14.5" cy="13" r="1" fill="currentColor" stroke="none"/><path d="M10 16h4"/></svg> All rights reserved.</p>
  <span aria-hidden="true"></span>
</footer>

<script>
(function(){
  "use strict";

  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---- コードのトークン（クラス名, 文字列） ---- */
  var CODE = [
    [["kw","import"],["pl"," "],["ns","discord"]],
    [["kw","from"],["pl"," "],["ns","discord.ext"],["pl"," "],["kw","import"],["pl"," "],["ns","commands"]],
    [],
    [["cm","# 使えないなら、作ってしまえ。"]],
    [["kw","class"],["pl"," "],["cls","KeiBot"],["pl","("],["ns","commands.Bot"],["pl","):"]],
    [["pl","    "],["kw","async def"],["pl"," "],["fn","setup_hook"],["pl","(self):"]],
    [["pl","        "],["kw","await"],["pl"," "],["fn","self.load_extension"],["pl","("],["st","\"cogs.cultivate\""],["pl",")"]],
    [["pl","        "],["kw","await"],["pl"," "],["fn","self.tree.sync"],["pl","()"]],
    [],
    [["pl","    "],["kw","async def"],["pl"," "],["fn","on_ready"],["pl","(self):"]],
    [["pl","        "],["fn","print"],["pl","("],["st","f\"online: {self.user}\""],["pl",")"]],
    [],
    [["cls","KeiBot"],["pl","().run("],["fn","TOKEN"],["pl",")"]]
  ];

  var codeBody = document.getElementById("codeBody");
  var cursor = document.getElementById("codeCursor");
  var chars = [];

  if (codeBody) {
    CODE.forEach(function(tokens){
      var line = document.createElement("div");
      line.className = "code-line";
      tokens.forEach(function(token){
        var cls = token[0];
        var text = token[1];
        for (var i = 0; i < text.length; i++){
          var s = document.createElement("span");
          s.className = cls;
          s.textContent = text.charAt(i);
          s.style.visibility = "hidden";
          line.appendChild(s);
          chars.push(s);
        }
      });
      codeBody.appendChild(line);
    });

    var firstLine = codeBody.querySelector(".code-line");
    if (firstLine) firstLine.appendChild(cursor);

    var total = chars.length;
    var revealed = 0;

    function revealTo(n){
      if (n > total) n = total;
      for (; revealed < n; revealed++){
        chars[revealed].style.visibility = "visible";
      }
      if (revealed > 0){
        chars[revealed - 1].insertAdjacentElement("afterend", cursor);
      }
    }

    if (reduce){
      revealTo(total);
    } else {
      var CPS = 90; // 1秒あたりの文字数
      var start = null;
      var tick = function(t){
        if (start === null) start = t;
        revealTo(Math.floor((t - start) / 1000 * CPS));
        if (revealed < total) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    }
  }

  /* ---- セクションのスクロール表示 ---- */
  var sections = document.querySelectorAll(".wrap");
  if ("IntersectionObserver" in window){
    var io = new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if (entry.isIntersecting){
          entry.target.classList.add("in");
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: "0px 0px -10% 0px", threshold: 0.08 });
    sections.forEach(function(s){ io.observe(s); });
  } else {
    sections.forEach(function(s){ s.classList.add("in"); });
  }

  /* ---- GitHub カードの読み込み失敗時は枠ごと隠す ---- */
  Array.prototype.forEach.call(document.querySelectorAll(".gh-card img"), function(img){
    img.addEventListener("error", function(){
      var card = img.closest(".gh-card");
      if (card) card.hidden = true;
    });
  });

  /* ---- プログレスバー ---- */
  var bar = document.getElementById("progress-bar");
  var range = 0;
  var frame = 0;
  var measure = function(){
    range = document.documentElement.scrollHeight - window.innerHeight;
  };
  requestAnimationFrame(measure);
  window.addEventListener("load", measure);
  window.addEventListener("resize", measure, { passive: true });
  window.addEventListener("scroll", function(){
    if (frame) return;
    frame = requestAnimationFrame(function(){
      frame = 0;
      bar.style.width = (range > 0 ? (window.scrollY / range) * 100 : 0) + "%";
    });
  }, { passive: true });
})();
</script>

</body>
</html>
