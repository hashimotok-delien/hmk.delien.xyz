(() => {
  "use strict";

  // ------------------------------------------------------------
  // 要素参照
  // ------------------------------------------------------------

  const homeScreen = document.getElementById("home-screen");
  const calculatorApp = document.getElementById("calculator-app");
  const homeIndicator = document.getElementById("home-indicator");
  const toast = document.getElementById("toast");

  const statusTime = document.getElementById("status-time");
  const statusDate = document.getElementById("status-date");
  const calendarMonth = document.getElementById("calendar-month");
  const calendarDay = document.getElementById("calendar-day");
  const clockHour = document.getElementById("clock-hour");
  const clockMinute = document.getElementById("clock-minute");

  const resultEl = document.getElementById("calc-result");
  const expressionEl = document.getElementById("calc-expression");
  const keysEl = document.getElementById("calc-keys");
  const clearKey = document.getElementById("clear-key");
  const operatorButtons = Array.from(
    keysEl.querySelectorAll('[data-action="operator"]')
  );

  const accountWidget = document.getElementById("account-widget");
  const accountAvatar = document.getElementById("account-avatar");
  const accountName = document.getElementById("account-name");
  const accountStatus = document.getElementById("account-status");
  const accountBadge = document.getElementById("account-badge");

  const settingsApp = document.getElementById("settings-app");
  const cultivateApp = document.getElementById("cultivate-app");
  const settingsAvatar = document.getElementById("settings-avatar");
  const settingsDisplayName = document.getElementById("settings-display-name");
  const settingsUsername = document.getElementById("settings-username");
  const settingsUserId = document.getElementById("settings-userid");
  const deviceColorControl = document.getElementById("device-color-control");
  const appearanceControl = document.getElementById("appearance-control");
  const cultivateSubtitle = document.getElementById("cultivate-subtitle");
  const cultivateContent = document.getElementById("cultivate-content");

  // Discord Activity 経由（frame_id あり）以外の直接アクセスは拒否する。
  // ローカル開発（localhost / プライベート IP / file://）はデザイン確認用に許可。
  const hasDiscordFrame = new URLSearchParams(
    window.location.search
  ).has("frame_id");

  function isLocalPreviewHost() {
    if (window.location.protocol === "file:") {
      return true;
    }
    const host = window.location.hostname;
    return (
      host === "localhost" ||
      host === "127.0.0.1" ||
      host === "::1" ||
      host === "[::1]" ||
      /^10\./.test(host) ||
      /^192\.168\./.test(host) ||
      /^172\.(1[6-9]|2\d|3[01])\./.test(host)
    );
  }

  function showBlockedScreen(message) {
    document.body.innerHTML = "";
    const wrap = document.createElement("main");
    wrap.className = "blocked-screen";
    const title = document.createElement("div");
    title.className = "blocked-screen__title";
    title.textContent = "Cultivate";
    const text = document.createElement("div");
    text.className = "blocked-screen__text";
    text.textContent =
      message ||
      "このページは Discord のアクティビティから開いてください。";
    wrap.appendChild(title);
    wrap.appendChild(text);
    document.body.appendChild(wrap);
    document.title = "Cultivate";
  }

  if (!hasDiscordFrame && !isLocalPreviewHost()) {
    showBlockedScreen();
    return;
  }

  // ------------------------------------------------------------
  // 時計・カレンダー
  // ------------------------------------------------------------

  const WEEKDAYS = ["日", "月", "火", "水", "木", "金", "土"];

  const pad2 = (n) => String(n).padStart(2, "0");

  function updateClock() {
    const now = new Date();

    statusTime.textContent = `${pad2(now.getHours())}:${pad2(now.getMinutes())}`;
    statusDate.textContent =
      `${now.getMonth() + 1}月${now.getDate()}日(${WEEKDAYS[now.getDay()]})`;

    if (calendarMonth) {
      calendarMonth.textContent = `${now.getMonth() + 1}月`;
    }
    if (calendarDay) {
      calendarDay.textContent = String(now.getDate());
    }
    if (clockHour) {
      const hourDeg = ((now.getHours() % 12) + now.getMinutes() / 60) * 30;
      clockHour.setAttribute("transform", `rotate(${hourDeg} 32 32)`);
    }
    if (clockMinute) {
      const minuteDeg = (now.getMinutes() + now.getSeconds() / 60) * 6;
      clockMinute.setAttribute("transform", `rotate(${minuteDeg} 32 32)`);
    }
  }

  updateClock();
  window.setInterval(updateClock, 1000);

  // ------------------------------------------------------------
  // ホーム画面 / アプリ起動
  // ------------------------------------------------------------

  const appViews = {
    calculator: calculatorApp,
    settings: settingsApp,
    cultivate: cultivateApp,
  };
  let currentAppId = null;

  function openApp(appId) {
    const view = appViews[appId];
    if (!view || view.classList.contains("is-open")) {
      return;
    }
    view.inert = false;
    view.setAttribute("aria-hidden", "false");
    view.classList.add("is-open");
    homeScreen.classList.add("is-launching");
    currentAppId = appId;
    view.setAttribute("tabindex", "-1");
    view.focus({ preventScroll: true });
    if (appId === "calculator") {
      render();
    } else if (appId === "settings") {
      renderSettingsApp();
    } else if (appId === "cultivate") {
      openCultivateApp();
    }
  }

  function goHome() {
    if (!currentAppId) {
      return;
    }
    const view = appViews[currentAppId];
    if (view) {
      view.classList.remove("is-open");
      view.setAttribute("aria-hidden", "true");
      view.inert = true;
    }
    currentAppId = null;
    homeScreen.classList.remove("is-launching");
  }

  if (homeIndicator) {
    homeIndicator.addEventListener("click", goHome);
  }

  let toastTimer = 0;

  function showToast(message) {
    toast.textContent = message;
    toast.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      toast.classList.remove("is-visible");
    }, 1800);
  }

  document.querySelectorAll(".app-icon").forEach((icon) => {
    icon.addEventListener("click", () => {
      const app = icon.dataset.app;
      if (app === "calculator" || app === "settings" || app === "cultivate") {
        openApp(app);
        return;
      }
      icon.classList.remove("is-bouncing");
      // リフローを挟んでアニメーションを再生し直す
      void icon.offsetWidth;
      icon.classList.add("is-bouncing");
      showToast(`「${icon.dataset.label}」は準備中です`);
    });
  });

  // ------------------------------------------------------------
  // Discord SDK 認証・権限判定・アカウント連携
  // ------------------------------------------------------------

  const smartphoneConfig = window.SMARTPHONE_CONFIG || {};

  const authState = {
    mode: hasDiscordFrame ? "discord" : "browser",
    status: hasDiscordFrame ? "checking" : "preview",
    user: null,
    permission: null,
    smartphone: null,
    guildId: null,
    permissionMessage: "",
    message: "",
    accessToken: null,
  };

  function publicAuthState() {
    return {
      mode: authState.mode,
      status: authState.status,
      user: authState.user,
      permission: authState.permission,
      smartphone: authState.smartphone,
      guildId: authState.guildId,
      message: authState.message,
    };
  }

  function accountStatusText() {
    switch (authState.status) {
      case "checking":
        return "認証を確認中…";
      case "preview":
        return "ブラウザプレビュー（未連携）";
      case "linked":
        if (authState.permission && authState.permission.allowed) {
          return "連携済み・設定権限あり";
        }
        return "連携済み・設定権限なし";
      case "unauthenticated":
        return "Discord アカウント未認証";
      case "error":
        return authState.message || "認証に失敗しました";
      default:
        return "";
    }
  }

  function accountBadgeInfo() {
    switch (authState.status) {
      case "checking":
        return { text: "…", className: "" };
      case "preview":
        return { text: "未連携", className: "is-denied" };
      case "linked":
        if (authState.permission && authState.permission.allowed) {
          return { text: "権限あり", className: "is-allowed" };
        }
        return { text: "権限なし", className: "is-denied" };
      case "unauthenticated":
        return { text: "未認証", className: "is-denied" };
      case "error":
        return { text: "エラー", className: "is-error" };
      default:
        return { text: "", className: "" };
    }
  }

  function buildAvatarUrl(user) {
    if (!user) {
      return "";
    }
    if (user.avatar_url) {
      return user.avatar_url;
    }
    if (user.avatar) {
      return (
        "https://cdn.discordapp.com/avatars/" +
        `${user.id}/${user.avatar}.png?size=64`
      );
    }
    const index = (Number(user.discriminator) || 0) % 5;
    return `https://cdn.discordapp.com/embed/avatars/${index}.png`;
  }

  function renderAccountWidget() {
    if (!accountWidget) {
      return;
    }
    const user = authState.user;
    const displayName = user
      ? (user.global_name || user.username || "Discord ユーザー")
      : "Discord アカウント";
    accountName.textContent = displayName;
    accountStatus.textContent = accountStatusText();

    const badge = accountBadgeInfo();
    accountBadge.textContent = badge.text;
    accountBadge.className = "account-widget__badge";
    if (badge.className) {
      accountBadge.classList.add(badge.className);
    }

    const avatarUrl = buildAvatarUrl(user);
    if (avatarUrl) {
      accountAvatar.style.backgroundImage = `url("${avatarUrl}")`;
      accountAvatar.textContent = "";
    } else {
      accountAvatar.style.backgroundImage = "";
      accountAvatar.textContent = displayName.charAt(0).toUpperCase();
    }
    accountWidget.dataset.status = authState.status;
  }

  function withTimeout(promise, ms, message) {
    let timer = 0;
    const timeout = new Promise((_, reject) => {
      timer = window.setTimeout(() => reject(new Error(message)), ms);
    });
    return Promise.race([promise, timeout]).finally(() => {
      window.clearTimeout(timer);
    });
  }

  function randomState() {
    if (
      window.crypto &&
      typeof window.crypto.randomUUID === "function"
    ) {
      return window.crypto.randomUUID();
    }
    return String(Date.now());
  }

  async function readErrorBody(response, fallback) {
    try {
      const data = await response.json();
      if (data && typeof data.error === "string" && data.error) {
        return data.error;
      }
    } catch (error) {
      // JSON でなければ fallback を使う
    }
    return `${fallback} (${response.status})`;
  }

  async function initAccountAuth() {
    if (!hasDiscordFrame) {
      authState.status = "preview";
      notifyAuthChanged();
      return;
    }

    const sdkLib = window.DiscordEmbeddedAppSDK;
    const clientId = String(smartphoneConfig.clientId || "");
    const apiBase = String(
      smartphoneConfig.apiBase || "/.proxy/api"
    ).replace(/\/$/, "");
    const timeoutMs = Number(smartphoneConfig.authTimeoutMs) || 10000;

    if (!sdkLib || typeof sdkLib.DiscordSDK !== "function") {
      authState.status = "error";
      authState.message = "Embedded App SDK を読み込めませんでした";
      notifyAuthChanged();
      return;
    }
    if (!clientId) {
      authState.status = "error";
      authState.message = "clientId が設定されていません";
      notifyAuthChanged();
      return;
    }

    authState.status = "checking";
    authState.message = "";
    renderAccountWidget();
    renderSettingsAccount();

    try {
      const discordSdk = new sdkLib.DiscordSDK(clientId);
      authState.sdk = discordSdk;
      await withTimeout(
        discordSdk.ready(),
        timeoutMs,
        "Discord への接続がタイムアウトしました"
      );

      const authorizeResult = await discordSdk.commands.authorize({
        client_id: clientId,
        response_type: "code",
        state: randomState(),
        prompt: "none",
        scope: ["identify", "guilds", "guilds.members.read"],
      });
      const code = authorizeResult && authorizeResult.code;
      if (!code) {
        throw new Error("認証コードを取得できませんでした");
      }

      const tokenResponse = await fetch(`${apiBase}/activity/token`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ code }),
      });
      if (!tokenResponse.ok) {
        const tokenError = await readErrorBody(
          tokenResponse, "トークン交換に失敗しました"
        );
        if (tokenResponse.status === 403) {
          showBlockedScreen(tokenError);
          return;
        }
        throw new Error(tokenError);
      }
      const tokenData = await tokenResponse.json();
      const accessToken = tokenData.access_token;
      if (!accessToken) {
        throw new Error("アクセストークンを取得できませんでした");
      }
      authState.accessToken = accessToken;

      const authResult = await discordSdk.commands.authenticate({
        access_token: accessToken,
      });
      if (authResult && authResult.user) {
        const authUser = authResult.user;
        authState.user = {
          id: String(authUser.id || ""),
          username: authUser.username || "",
          global_name: authUser.global_name || null,
          avatar: authUser.avatar || null,
          avatar_url: buildAvatarUrl(authUser),
        };
      }

      const guildId = discordSdk.guildId || "";
      const query = guildId
        ? `?guild_id=${encodeURIComponent(guildId)}`
        : "";
      const sessionResponse = await fetch(
        `${apiBase}/activity/session${query}`,
        { headers: { Authorization: `Bearer ${accessToken}` } }
      );
      if (!sessionResponse.ok) {
        const sessionError = await readErrorBody(
          sessionResponse,
          "セッション情報を取得できませんでした"
        );
        if (sessionResponse.status === 403) {
          showBlockedScreen(sessionError);
          return;
        }
        throw new Error(sessionError);
      }
      const sessionData = await sessionResponse.json();
      if (sessionData.user) {
        authState.user = sessionData.user;
      }
      authState.permission = sessionData.permission || null;
      authState.smartphone = sessionData.smartphone || null;
      authState.guildId = guildId || sessionData.guild_id || null;
      authState.permissionMessage = sessionData.permission_message || "";
      authState.status = "linked";
      authState.message = "";
      const remoteDeviceSettings = applyRemoteDeviceSettings(
        sessionData.smartphone &&
          sessionData.smartphone.device_settings
      );
      if (
        !remoteDeviceSettings &&
        sessionData.smartphone &&
        sessionData.smartphone.linked
      ) {
        syncDeviceSettingsToServer();
      }
      notifyAuthChanged();
    } catch (error) {
      const message =
        error && error.message
          ? String(error.message)
          : "認証に失敗しました";
      const cancelled = /cancel|denied|reject|closed/i.test(message);
      authState.status = cancelled ? "unauthenticated" : "error";
      authState.message = cancelled
        ? "認証がキャンセルされました"
        : message;
      authState.accessToken = null;
      notifyAuthChanged();
    }
  }

  if (accountWidget) {
    accountWidget.addEventListener("click", () => {
      if (authState.status === "error") {
        initAccountAuth();
        return;
      }
      if (authState.status === "linked") {
        const permission = authState.permission || {};
        const reason = authState.permissionMessage || "";
        if (permission.allowed) {
          showToast(`連携済み・設定権限あり${reason ? `（${reason}）` : ""}`);
        } else {
          showToast(`連携済み・設定権限なし${reason ? `（${reason}）` : ""}`);
        }
        return;
      }
      showToast(accountStatusText());
    });
  }

  window.smartphoneAuth = {
    getState: publicAuthState,
    retry: initAccountAuth,
  };

  function notifyAuthChanged() {
    renderAccountWidget();
    renderSettingsAccount();
    if (currentAppId === "cultivate") {
      cultivateState.status = "idle";
      renderCultivateApp();
    }
    window.dispatchEvent(
      new CustomEvent("smartphone:auth", { detail: publicAuthState() })
    );
  }

  // ------------------------------------------------------------
  // 端末設定（外観）
  // ------------------------------------------------------------

  const DEVICE_SETTINGS_KEY = "smartphone.deviceSettings.v1";
  const darkMedia = window.matchMedia
    ? window.matchMedia("(prefers-color-scheme: dark)")
    : null;

  function loadDeviceSettings() {
    const defaults = { color: "white", appearance: "auto" };
    try {
      const raw = window.localStorage.getItem(DEVICE_SETTINGS_KEY);
      if (!raw) {
        return defaults;
      }
      const parsed = JSON.parse(raw) || {};
      return {
        color: parsed.color === "black" ? "black" : "white",
        appearance: ["auto", "light", "dark"].includes(parsed.appearance)
          ? parsed.appearance
          : "auto",
      };
    } catch (error) {
      return defaults;
    }
  }

  const deviceSettings = loadDeviceSettings();

  function saveDeviceSettings() {
    try {
      window.localStorage.setItem(
        DEVICE_SETTINGS_KEY,
        JSON.stringify(deviceSettings)
      );
    } catch (error) {
      // ストレージが使えない場合はメモリのみ
    }
  }

  function resolvedAppearance() {
    if (deviceSettings.appearance === "auto") {
      return darkMedia && darkMedia.matches ? "dark" : "light";
    }
    return deviceSettings.appearance;
  }

  function renderSettingsControls() {
    if (deviceColorControl) {
      deviceColorControl
        .querySelectorAll("[data-color]")
        .forEach((button) => {
          const active = button.dataset.color === deviceSettings.color;
          button.classList.toggle("is-active", active);
          button.setAttribute("aria-pressed", active ? "true" : "false");
        });
    }
    if (appearanceControl) {
      appearanceControl
        .querySelectorAll("[data-appearance]")
        .forEach((button) => {
          const active =
            button.dataset.appearance === deviceSettings.appearance;
          button.classList.toggle("is-active", active);
          button.setAttribute("aria-pressed", active ? "true" : "false");
        });
    }
  }

  function applyDeviceSettings() {
    const device = document.getElementById("device");
    if (device) {
      device.classList.toggle(
        "device--black",
        deviceSettings.color === "black"
      );
    }
    document.documentElement.dataset.appearance = resolvedAppearance();
    renderSettingsControls();
  }

  function normalizeDeviceSettings(raw) {
    if (!raw || typeof raw !== "object") {
      return null;
    }
    const color =
      raw.color === "black" || raw.color === "white"
        ? raw.color
        : null;
    const appearance = ["auto", "light", "dark"].includes(
      raw.appearance
    )
      ? raw.appearance
      : null;
    if (!color || !appearance) {
      return null;
    }
    return { color, appearance };
  }

  function applyRemoteDeviceSettings(raw) {
    const normalized = normalizeDeviceSettings(raw);
    if (!normalized) {
      return false;
    }
    deviceSettings.color = normalized.color;
    deviceSettings.appearance = normalized.appearance;
    saveDeviceSettings();
    applyDeviceSettings();
    return true;
  }

  let deviceSyncTimer = 0;

  function syncDeviceSettingsToServer() {
    if (authState.status !== "linked" || !authState.accessToken) {
      return;
    }
    window.clearTimeout(deviceSyncTimer);
    deviceSyncTimer = window.setTimeout(async () => {
      try {
        const response = await fetch(
          `${getApiBase()}/activity/preferences`,
          {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              Authorization: `Bearer ${authState.accessToken}`,
            },
            body: JSON.stringify({
              device_settings: {
                color: deviceSettings.color,
                appearance: deviceSettings.appearance,
              },
            }),
          }
        );
        if (!response.ok) {
          throw new Error("failed");
        }
      } catch (error) {
        showToast("外観設定を端末間で同期できませんでした");
      }
    }, 350);
  }

  function setDeviceSetting(key, value) {
    deviceSettings[key] = value;
    saveDeviceSettings();
    applyDeviceSettings();
    syncDeviceSettingsToServer();
  }

  if (deviceColorControl) {
    deviceColorControl.addEventListener("click", (event) => {
      const button = event.target.closest("[data-color]");
      if (!button) {
        return;
      }
      const color = button.dataset.color === "black" ? "black" : "white";
      setDeviceSetting("color", color);
    });
  }

  if (appearanceControl) {
    appearanceControl.addEventListener("click", (event) => {
      const button = event.target.closest("[data-appearance]");
      if (!button) {
        return;
      }
      const next = button.dataset.appearance;
      if (!["auto", "light", "dark"].includes(next)) {
        return;
      }
      setDeviceSetting("appearance", next);
    });
  }

  if (darkMedia) {
    const onSchemeChange = () => {
      if (deviceSettings.appearance === "auto") {
        applyDeviceSettings();
      }
    };
    if (typeof darkMedia.addEventListener === "function") {
      darkMedia.addEventListener("change", onSchemeChange);
    } else if (typeof darkMedia.addListener === "function") {
      darkMedia.addListener(onSchemeChange);
    }
  }

  // ------------------------------------------------------------
  // 設定アプリ
  // ------------------------------------------------------------

  function renderSettingsAccount() {
    if (!settingsDisplayName) {
      return;
    }
    const user = authState.user;
    if (user) {
      const displayName =
        user.global_name || user.username || "Discord ユーザー";
      settingsDisplayName.textContent = displayName;
      settingsUsername.textContent = `@${user.username || "unknown"}`;
      settingsUserId.textContent = `ID: ${user.id || "—"}`;
      const avatarUrl = buildAvatarUrl(user);
      if (avatarUrl) {
        settingsAvatar.style.backgroundImage = `url("${avatarUrl}")`;
        settingsAvatar.textContent = "";
      } else {
        settingsAvatar.style.backgroundImage = "";
        settingsAvatar.textContent = displayName.charAt(0).toUpperCase();
      }
    } else {
      settingsDisplayName.textContent = "Discord アカウント未連携";
      settingsUsername.textContent = "@—";
      settingsUserId.textContent = "ID: —";
      settingsAvatar.style.backgroundImage = "";
      settingsAvatar.textContent = "?";
    }
  }

  function renderSettingsApp() {
    renderSettingsAccount();
    renderSettingsControls();
  }

  // ------------------------------------------------------------
  // Cultivate アプリ（Bot 設定）
  // ------------------------------------------------------------

  const cultivateState = {
    status: "idle",
    guildId: null,
    botId: null,
    schema: null,
    settings: {},
    draft: {},
    activeGroupId: null,
    groupControls: [],
    presetSelections: {},
    captureError: "",
    guildMeta: { channels: [], roles: [] },
    error: "",
  };
  let cultivateRequestId = 0;

  function getApiBase() {
    return String(smartphoneConfig.apiBase || "/.proxy/api").replace(
      /\/$/,
      ""
    );
  }

  function createEl(tag, className, text) {
    const el = document.createElement(tag);
    if (className) {
      el.className = className;
    }
    if (text !== undefined && text !== null) {
      el.textContent = text;
    }
    return el;
  }

  function setCultivateContent(nodes) {
    if (!cultivateContent) {
      return;
    }
    cultivateContent.innerHTML = "";
    nodes.forEach((node) => cultivateContent.appendChild(node));
  }

  function makeLockView(icon, title, text) {
    const wrap = createEl("div", "cultivate-lock");
    wrap.appendChild(createEl("div", "cultivate-lock__icon", icon));
    wrap.appendChild(createEl("div", "cultivate-lock__title", title));
    if (text) {
      wrap.appendChild(createEl("div", "cultivate-lock__text", text));
    }
    return wrap;
  }

  function openCultivateApp() {
    cultivateState.status = "idle";
    renderCultivateApp();
  }

  function renderCultivateApp() {
    if (!cultivateContent) {
      return;
    }
    const allowed = !!(
      authState.permission && authState.permission.allowed
    );

    if (cultivateSubtitle) {
      cultivateSubtitle.textContent =
        authState.status === "linked" && allowed
          ? "Bot 設定（このサーバー）"
          : "Bot 設定";
    }

    if (authState.status === "checking") {
      setCultivateContent([
        makeLockView(
          "⏳",
          "確認中…",
          "Discord アカウントを確認しています"
        ),
      ]);
      return;
    }
    if (authState.status !== "linked") {
      const text =
        authState.status === "preview"
          ? "Discord のアクティビティとして開くと、アカウントを連携して Bot 設定を編集できます。"
          : authState.message || "Discord アカウントの認証が必要です。";
      setCultivateContent([
        makeLockView("🔒", "Discord 認証が必要です", text),
      ]);
      return;
    }
    if (!allowed) {
      const reason =
        authState.permissionMessage ||
        "このサーバーの設定を変更する権限がありません。";
      setCultivateContent([
        makeLockView("🔒", "設定権限がありません", reason),
      ]);
      return;
    }
    if (cultivateState.status === "loading") {
      setCultivateContent([
        makeLockView("⏳", "読み込み中…", "Bot 設定を取得しています"),
      ]);
      return;
    }
    if (cultivateState.status === "error") {
      const wrap = createEl("div", "cultivate-lock");
      wrap.appendChild(createEl("div", "cultivate-lock__icon", "⚠️"));
      wrap.appendChild(
        createEl(
          "div",
          "cultivate-lock__title",
          "読み込みに失敗しました"
        )
      );
      wrap.appendChild(
        createEl(
          "div",
          "cultivate-lock__text",
          cultivateState.error || ""
        )
      );
      const retry = createEl("button", "cultivate-save", "再試行");
      retry.type = "button";
      retry.addEventListener("click", loadCultivateSettings);
      wrap.appendChild(retry);
      setCultivateContent([wrap]);
      return;
    }
    if (cultivateState.status !== "ready") {
      loadCultivateSettings();
      return;
    }
    renderCultivateSettings();
  }

  async function loadCultivateSettings() {
    if (
      authState.status !== "linked" ||
      !authState.permission ||
      !authState.permission.allowed
    ) {
      renderCultivateApp();
      return;
    }
    const guildId = authState.guildId || "";
    const accessToken = authState.accessToken;
    if (!guildId) {
      cultivateState.status = "error";
      cultivateState.error = "サーバーが特定できません";
      renderCultivateApp();
      return;
    }
    if (!accessToken) {
      cultivateState.status = "error";
      cultivateState.error = "アクセストークンがありません";
      renderCultivateApp();
      return;
    }

    const requestId = ++cultivateRequestId;
    cultivateState.status = "loading";
    cultivateState.error = "";
    renderCultivateApp();

    try {
      const response = await fetch(
        `${getApiBase()}/activity/settings` +
          `?guild_id=${encodeURIComponent(guildId)}`,
        { headers: { Authorization: `Bearer ${accessToken}` } }
      );
      if (!response.ok) {
        throw new Error(
          await readErrorBody(response, "Bot 設定を取得できませんでした")
        );
      }
      const data = await response.json();
      if (requestId !== cultivateRequestId) {
        return;
      }
      cultivateState.botId = data.bot_id || "";
      cultivateState.guildId = data.guild_id || guildId;
      cultivateState.schema =
        data.schema && Array.isArray(data.schema.groups)
          ? data.schema
          : { groups: [] };
      cultivateState.settings = data.settings || {};
      cultivateState.draft = cloneValue(cultivateState.settings) || {};
      cultivateState.activeGroupId = null;
      cultivateState.presetSelections = {};
      cultivateState.captureError = "";
      const meta = data.guild_meta || {};
      cultivateState.guildMeta = {
        name: meta.name || "",
        channels: Array.isArray(meta.channels) ? meta.channels : [],
        roles: Array.isArray(meta.roles) ? meta.roles : [],
      };
      cultivateState.status = "ready";
      renderCultivateApp();
    } catch (error) {
      if (requestId !== cultivateRequestId) {
        return;
      }
      cultivateState.status = "error";
      cultivateState.error =
        error && error.message
          ? String(error.message)
          : "読み込みに失敗しました";
      renderCultivateApp();
    }
  }

  function currentFieldValue(field) {
    if (
      Object.prototype.hasOwnProperty.call(
        cultivateState.draft,
        field.key
      )
    ) {
      return cultivateState.draft[field.key];
    }
    return field.default === undefined ? null : field.default;
  }

  function channelOptions(field) {
    const channels = (cultivateState.guildMeta.channels || []).map(
      (channel) => ({
        id: channel.id,
        name: channel.name ? `#${channel.name}` : String(channel.id),
        type: channel.type,
      })
    );
    const types = Array.isArray(field.channel_types)
      ? field.channel_types.map((t) => String(t))
      : [];
    if (types.length === 0) {
      return channels;
    }
    const filtered = channels.filter((channel) =>
      types.includes(String(channel.type || ""))
    );
    return filtered.length > 0 ? filtered : channels;
  }

  function roleOptions() {
    return (cultivateState.guildMeta.roles || []).map((role) => ({
      id: role.id,
      name: role.name ? `@${role.name}` : String(role.id),
    }));
  }

  const openSelectClosers = new Set();
  let selectGlobalListenersAttached = false;

  function ensureSelectGlobalListeners() {
    if (selectGlobalListenersAttached) {
      return;
    }
    selectGlobalListenersAttached = true;
    document.addEventListener("click", () => {
      openSelectClosers.forEach((close) => close());
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        openSelectClosers.forEach((close) => close());
      }
    });
  }

  function createDiscordSelect(
    options,
    value,
    multiple,
    onChange,
    ariaLabel,
    disabled
  ) {
    let list = Array.isArray(options) ? options.slice() : [];
    const isMulti = Boolean(multiple);
    let selected = isMulti
      ? new Set(
          (Array.isArray(value) ? value : [])
            .filter((v) => v !== null && v !== undefined && v !== "")
            .map((v) => String(v))
        )
      : value === null || value === undefined
        ? ""
        : String(value);
    let open = false;
    let optionButtons = [];

    const container = createEl("div", "dc-select");
    const trigger = createEl("button", "dc-select__trigger");
    trigger.type = "button";
    trigger.setAttribute("aria-haspopup", "listbox");
    trigger.setAttribute("aria-expanded", "false");
    if (ariaLabel) {
      trigger.setAttribute("aria-label", ariaLabel);
    }
    const valueEl = createEl("span", "dc-select__value");
    const chevron = createEl("span", "dc-select__chevron");
    chevron.setAttribute("aria-hidden", "true");
    trigger.appendChild(valueEl);
    trigger.appendChild(chevron);
    const menu = createEl("div", "dc-select__menu");
    menu.setAttribute("role", "listbox");
    if (isMulti) {
      menu.classList.add("dc-select__menu--multi");
    }

    function readValue() {
      if (isMulti) {
        return Array.from(selected).map((item) => String(item));
      }
      return selected === "" ? null : selected;
    }

    function selectedLabels() {
      if (isMulti) {
        return list
          .filter((option) => selected.has(String(option.value)))
          .map((option) => option.label);
      }
      const found = list.find(
        (option) => String(option.value) === selected
      );
      return found ? [found.label] : [];
    }

    function updateTrigger() {
      const labels = selectedLabels();
      if (labels.length === 0) {
        valueEl.textContent = isMulti
          ? "選択してください"
          : "（未設定）";
        valueEl.classList.add("is-placeholder");
      } else {
        let text = labels.join(", ");
        if (isMulti && labels.length > 2) {
          text =
            `${labels[0]}, ${labels[1]} 他` +
            `${labels.length - 2}件`;
        }
        valueEl.textContent = text;
        valueEl.classList.remove("is-placeholder");
      }
      optionButtons.forEach((button) => {
        const optionValue = button.dataset.value;
        const isSelected = isMulti
          ? selected.has(optionValue)
          : optionValue === selected;
        button.classList.toggle("is-selected", isSelected);
        button.setAttribute(
          "aria-selected",
          isSelected ? "true" : "false"
        );
      });
    }

    function close() {
      if (!open) {
        return;
      }
      open = false;
      container.classList.remove("is-open");
      trigger.setAttribute("aria-expanded", "false");
      openSelectClosers.delete(closeSelf);
    }

    const closeSelf = () => close();

    function openMenu() {
      ensureSelectGlobalListeners();
      openSelectClosers.forEach((fn) => fn());
      open = true;
      container.classList.add("is-open");
      trigger.setAttribute("aria-expanded", "true");
      openSelectClosers.add(closeSelf);
    }

    function makeOption(option) {
      const button = createEl("button", "dc-select__option");
      button.type = "button";
      button.dataset.value = String(option.value);
      button.setAttribute("role", "option");
      button.appendChild(
        createEl("span", "dc-select__option-label", option.label)
      );
      const check = createEl("span", "dc-select__check", "✓");
      check.setAttribute("aria-hidden", "true");
      button.appendChild(check);
      button.addEventListener("click", (event) => {
        event.stopPropagation();
        if (isMulti) {
          const optionValue = String(option.value);
          if (selected.has(optionValue)) {
            selected.delete(optionValue);
          } else {
            selected.add(optionValue);
          }
          updateTrigger();
          if (onChange) {
            onChange(readValue());
          }
        } else {
          selected = String(option.value);
          updateTrigger();
          close();
          if (onChange) {
            onChange(readValue());
          }
        }
      });
      optionButtons.push(button);
      return button;
    }

    function rebuildMenu() {
      menu.innerHTML = "";
      optionButtons = [];
      list.forEach((option) => menu.appendChild(makeOption(option)));
      updateTrigger();
    }

    trigger.addEventListener("click", (event) => {
      event.stopPropagation();
      if (trigger.disabled) {
        return;
      }
      if (open) {
        close();
      } else {
        openMenu();
      }
    });

    container.appendChild(trigger);
    container.appendChild(menu);
    if (disabled) {
      trigger.disabled = true;
    }
    rebuildMenu();

    return {
      node: container,
      read: readValue,
      setDisabled: (nextDisabled) => {
        if (nextDisabled) {
          close();
        }
        trigger.disabled = Boolean(nextDisabled);
      },
      setOptions: (nextOptions) => {
        list = Array.isArray(nextOptions) ? nextOptions.slice() : [];
        rebuildMenu();
      },
    };
  }

  function wrapField(field, inputNode) {
    const wrap = createEl("div", "cultivate-field");
    wrap.appendChild(
      createEl(
        "label",
        "cultivate-field__label",
        field.label || field.key
      )
    );
    wrap.appendChild(inputNode);
    if (field.help) {
      wrap.appendChild(
        createEl("div", "cultivate-field__help", field.help)
      );
    }
    return wrap;
  }

  function buildCultivateField(field, value) {
    const type = field.type || "json";
    const labelText = field.label || field.key;

    if (type === "boolean") {
      const input = createEl("input", "cultivate-switch");
      input.type = "checkbox";
      input.checked = Boolean(value);
      return {
        node: wrapField(field, input),
        read: () => input.checked,
      };
    }

    if (type === "number") {
      const input = createEl("input", "cultivate-input");
      input.type = "number";
      input.step = field.step !== undefined ? String(field.step) : "any";
      if (field.min !== undefined) {
        input.min = String(field.min);
      }
      if (field.max !== undefined) {
        input.max = String(field.max);
      }
      if (value !== null && value !== undefined) {
        input.value = String(value);
      }
      return {
        node: wrapField(field, input),
        read: () => {
          const text = input.value.trim();
          if (text === "") {
            return null;
          }
          const number = Number(text);
          if (!Number.isFinite(number)) {
            throw new Error(`「${labelText}」は数値で入力してください`);
          }
          return number;
        },
      };
    }

    if (type === "text" || type === "datetime" || type === "guild") {
      const input = createEl("input", "cultivate-input");
      input.type = "text";
      if (type === "datetime") {
        input.placeholder = "YYYY-MM-DDTHH:MM:SS+09:00";
      }
      if (field.max_length) {
        input.maxLength = Number(field.max_length);
      }
      if (field.readonly) {
        input.readOnly = true;
      }
      if (value !== null && value !== undefined) {
        input.value = String(value);
      }
      return {
        node: wrapField(field, input),
        read: () => {
          const text = input.value.trim();
          if (type === "text" && field.required && text === "") {
            throw new Error(`「${labelText}」は必須です`);
          }
          return text === "" ? null : text;
        },
      };
    }

    if (type === "textarea") {
      const input = createEl("textarea", "cultivate-textarea");
      input.rows = 3;
      input.value =
        value === null || value === undefined ? "" : String(value);
      return {
        node: wrapField(field, input),
        read: () => input.value,
      };
    }

    if (type === "string_list") {
      const input = createEl("textarea", "cultivate-textarea");
      input.rows = 3;
      input.value = Array.isArray(value) ? value.join("\n") : "";
      return {
        node: wrapField(field, input),
        read: () =>
          input.value
            .split("\n")
            .map((line) => line.trim())
            .filter((line) => line !== ""),
      };
    }

    if (type === "channel" || type === "role") {
      const options =
        type === "channel" ? channelOptions(field) : roleOptions();
      if (options.length === 0) {
        const input = createEl("input", "cultivate-input");
        input.type = "text";
        if (value !== null && value !== undefined) {
          input.value = String(value);
        }
        return {
          node: wrapField(field, input),
          read: () => {
            const text = input.value.trim();
            return text === "" ? null : text;
          },
        };
      }
      const select = createDiscordSelect(
        options.map((option) => ({
          value: String(option.id),
          label: option.name || String(option.id),
        })),
        value,
        false,
        () => notifyCultivateChange(),
        field.label || field.key
      );
      return {
        node: wrapField(field, select.node),
        read: () => select.read(),
      };
    }

    if (type === "multichannel" || type === "multirole") {
      const options =
        type === "multichannel" ? channelOptions(field) : roleOptions();
      if (options.length === 0) {
        const input = createEl("textarea", "cultivate-textarea");
        input.rows = 2;
        input.value = Array.isArray(value) ? value.join("\n") : "";
        return {
          node: wrapField(field, input),
          read: () =>
            input.value
              .split("\n")
              .map((line) => line.trim())
              .filter((line) => line !== ""),
        };
      }
      const select = createDiscordSelect(
        options.map((option) => ({
          value: String(option.id),
          label: option.name || String(option.id),
        })),
        value,
        true,
        () => notifyCultivateChange(),
        field.label || field.key
      );
      return {
        node: wrapField(field, select.node),
        read: () => select.read(),
      };
    }

    if (type === "select" || type === "multiselect") {
      const options = resolveSelectOptions(field);
      if (options.length === 0) {
        return buildUnsupportedControl(
          field,
          value,
          "選択肢を取得できないため編集できません"
        );
      }
      const select = createDiscordSelect(
        options.map((option) => ({
          value: String(option.value),
          label: String(option.label),
        })),
        value,
        type === "multiselect",
        () => notifyCultivateChange(),
        field.label || field.key
      );
      return {
        node: wrapField(field, select.node),
        read: () => select.read(),
      };
    }

    if (type === "object") {
      return buildObjectControl(field, value);
    }
    if (type === "mapping_table") {
      return buildMappingTableControl(field, value);
    }
    if (type === "table") {
      return buildTableControl(field, value);
    }
    if (type === "preset_list") {
      return buildPresetListControl(field, value);
    }
    if (type === "number_list") {
      return buildListControl(field, value, "number");
    }
    if (type === "multiguild") {
      return buildListControl(field, value, "text");
    }

    return buildUnsupportedControl(field, value);
  }

  function cloneValue(value) {
    if (value === undefined) {
      return null;
    }
    try {
      return JSON.parse(JSON.stringify(value));
    } catch (error) {
      return value;
    }
  }

  function defaultFieldValue(field) {
    if (!field) {
      return null;
    }
    if (
      Object.prototype.hasOwnProperty.call(field, "default") &&
      field.default !== undefined
    ) {
      return cloneValue(field.default);
    }
    switch (field.type) {
      case "boolean":
        return false;
      case "multichannel":
      case "multirole":
      case "string_list":
      case "number_list":
      case "multiguild":
      case "multiselect":
      case "table":
      case "preset_list":
        return [];
      case "object":
      case "mapping_table":
        return {};
      default:
        return null;
    }
  }

  function resolveSelectOptions(field) {
    if (Array.isArray(field.options) && field.options.length > 0) {
      return field.options.map((option) => {
        if (option && typeof option === "object") {
          return {
            value: option.value,
            label:
              option.label !== undefined
                ? option.label
                : option.value,
          };
        }
        return { value: option, label: option };
      });
    }
    const from = field.options_from;
    if (from && typeof from === "object" && from.setting_key) {
      const refKey = String(from.setting_key);
      const valueKey = String(from.value_key || "id");
      const labelKey = String(from.label_key || "name");
      const refItems = Array.isArray(cultivateState.settings[refKey])
        ? cultivateState.settings[refKey]
        : [];
      return refItems
        .filter((item) => item && typeof item === "object")
        .map((item) => ({
          value: item[valueKey],
          label:
            item[labelKey] !== undefined && item[labelKey] !== null
              ? item[labelKey]
              : item[valueKey],
        }));
    }
    return [];
  }

  function buildUnsupportedControl(field, value, message) {
    const note = createEl(
      "div",
      "cultivate-field__help",
      message ||
        "この形式の設定は Activity では編集できません（値は変更されません）"
    );
    return {
      node: wrapField(field, note),
      read: () => value,
    };
  }

  function buildObjectControl(field, value) {
    const subs = Array.isArray(field.fields) ? field.fields : [];
    if (subs.length === 0) {
      return buildUnsupportedControl(field, value);
    }
    const source =
      value && typeof value === "object" && !Array.isArray(value)
        ? value
        : {};
    const container = createEl("div", "cultivate-nested");
    const controls = [];
    subs.forEach((sub) => {
      if (!sub || !sub.key) {
        return;
      }
      const subValue = Object.prototype.hasOwnProperty.call(
        source,
        sub.key
      )
        ? source[sub.key]
        : defaultFieldValue(sub);
      const control = buildCultivateField(sub, subValue);
      controls.push({ key: sub.key, read: control.read });
      container.appendChild(control.node);
    });
    return {
      node: wrapField(field, container),
      read: () => {
        const out = {};
        controls.forEach(({ key, read }) => {
          out[key] = read();
        });
        return out;
      },
    };
  }

  function buildMappingTableControl(field, value) {
    const keyField = field.key_field || {
      key: "key",
      label: "キー",
      type: "text",
    };
    const valueField = field.value_field || {
      key: "value",
      label: "値",
      type: "text",
    };
    const entries =
      value && typeof value === "object" && !Array.isArray(value)
        ? Object.entries(value)
        : [];
    const wrap = createEl("div", "cultivate-mapping");
    const rowsWrap = createEl("div", "cultivate-rows");
    const rows = [];

    function addRow(keyValue, valValue) {
      const row = createEl("div", "cultivate-row");
      const keyControl = buildCultivateField(
        Object.assign({}, keyField, {
          label: keyField.label || "キー",
        }),
        keyValue
      );
      const valueControl = buildCultivateField(
        Object.assign({}, valueField, {
          label: valueField.label || "値",
        }),
        valValue
      );
      const remove = createEl("button", "cultivate-remove", "削除");
      remove.type = "button";
      row.appendChild(keyControl.node);
      row.appendChild(valueControl.node);
      row.appendChild(remove);
      const entry = { keyControl, valueControl, row };
      remove.addEventListener("click", () => {
        const index = rows.indexOf(entry);
        if (index !== -1) {
          rows.splice(index, 1);
        }
        row.remove();
        notifyCultivateChange();
      });
      rows.push(entry);
      rowsWrap.appendChild(row);
    }

    entries.forEach(([key, entryValue]) =>
      addRow(key, entryValue)
    );
    const add = createEl(
      "button",
      "cultivate-add",
      `＋ ${field.add_label || "行を追加"}`
    );
    add.type = "button";
    add.addEventListener("click", () => {
      addRow("", defaultFieldValue(valueField));
      notifyCultivateChange();
    });
    wrap.appendChild(rowsWrap);
    wrap.appendChild(add);

    return {
      node: wrapField(field, wrap),
      read: () => {
        const out = {};
        rows.forEach(({ keyControl, valueControl }) => {
          const rawKey = keyControl.read();
          if (rawKey === null || rawKey === undefined) {
            return;
          }
          const key = String(rawKey).trim();
          if (key === "") {
            return;
          }
          out[key] = valueControl.read();
        });
        return out;
      },
    };
  }

  function buildTableControl(field, value) {
    const itemFields = Array.isArray(field.item_fields)
      ? field.item_fields
      : [];
    if (itemFields.length === 0) {
      return buildUnsupportedControl(field, value);
    }
    const items = Array.isArray(value) ? value : [];
    const maxItems =
      Number(field.max_items) > 0 ? Number(field.max_items) : 0;
    const allowAdd =
      field.allow_add !== false &&
      field.key !== "role_sync_links" &&
      !/作成不可/.test(String(field.add_label || ""));
    const addLabel =
      typeof field.add_label === "string" &&
      field.add_label.trim() !== ""
        ? field.add_label.trim()
        : "行を追加";

    const wrap = createEl("div", "cultivate-table");
    const rowsWrap = createEl("div", "cultivate-rows");
    const rows = [];

    function updateAddState() {
      add.disabled =
        !allowAdd || (maxItems > 0 && rows.length >= maxItems);
    }

    function makeRow(item) {
      const source =
        item && typeof item === "object" ? item : {};
      const row = createEl(
        "div",
        "cultivate-row cultivate-row--card"
      );
      const head = createEl("div", "cultivate-row__head");
      const remove = createEl("button", "cultivate-remove", "削除");
      remove.type = "button";
      head.appendChild(remove);
      row.appendChild(head);

      const controls = [];
      itemFields.forEach((sub) => {
        if (!sub || !sub.key) {
          return;
        }
        const subValue = Object.prototype.hasOwnProperty.call(
          source,
          sub.key
        )
          ? source[sub.key]
          : defaultFieldValue(sub);
        const control = buildCultivateField(sub, subValue);
        controls.push({ key: sub.key, read: control.read });
        row.appendChild(control.node);
      });

      const entry = { row, controls };
      remove.addEventListener("click", () => {
        const index = rows.indexOf(entry);
        if (index !== -1) {
          rows.splice(index, 1);
        }
        row.remove();
        updateAddState();
        notifyCultivateChange();
      });
      rows.push(entry);
      rowsWrap.appendChild(row);
      updateAddState();
    }

    const add = createEl(
      "button",
      "cultivate-add",
      `＋ ${addLabel}`
    );
    add.type = "button";
    if (!allowAdd) {
      add.hidden = true;
    }
    add.addEventListener("click", () => {
      if (maxItems > 0 && rows.length >= maxItems) {
        return;
      }
      const blank = {};
      itemFields.forEach((sub) => {
        if (sub && sub.key) {
          blank[sub.key] = defaultFieldValue(sub);
        }
      });
      makeRow(blank);
      notifyCultivateChange();
    });

    items.forEach((item) => makeRow(item));
    wrap.appendChild(rowsWrap);
    wrap.appendChild(add);

    return {
      node: wrapField(field, wrap),
      read: () => {
        const out = rows.map(({ controls }) => {
          const obj = {};
          controls.forEach(({ key, read }) => {
            obj[key] = read();
          });
          return obj;
        });
        if (typeof field.unique_by === "string" && field.unique_by) {
          const seen = new Set();
          out.forEach((obj) => {
            const raw = obj[field.unique_by];
            const key =
              raw === null || raw === undefined
                ? ""
                : String(raw);
            if (key === "") {
              return;
            }
            if (seen.has(key)) {
              throw new Error(
                `「${field.label || field.key}」で重複した値は許可されていません`
              );
            }
            seen.add(key);
          });
        }
        return out;
      },
    };
  }

  function buildPresetListControl(field, value) {
    const itemFields = Array.isArray(field.item_fields)
      ? field.item_fields
      : [];
    if (itemFields.length === 0) {
      return buildUnsupportedControl(field, value);
    }
    const idKey = field.preset_id_key || "id";
    const nameKey = field.preset_name_key || "name";
    const actions = Array.isArray(field.actions)
      ? field.actions
      : ["create", "duplicate", "rename", "delete"];
    const maxItems =
      Number(field.max_items) > 0 ? Number(field.max_items) : 0;
    const canCreate =
      actions.includes("create") &&
      field.key !== "role_sync_links" &&
      !/作成不可/.test(String(field.add_label || ""));
    const canDuplicate = actions.includes("duplicate");
    const canRename = actions.includes("rename");
    const canDelete = actions.includes("delete");

    const items = Array.isArray(value)
      ? value
          .filter((item) => item && typeof item === "object")
          .map((item) => Object.assign({}, item))
      : [];
    let idCounter = 0;

    function usedIds() {
      const ids = new Set();
      items.forEach((item) => {
        if (
          item[idKey] !== undefined &&
          item[idKey] !== null &&
          item[idKey] !== ""
        ) {
          ids.add(String(item[idKey]));
        }
      });
      return ids;
    }

    function nextId() {
      const ids = usedIds();
      let id = "";
      do {
        idCounter += 1;
        id = `${Date.now().toString(36)}-${idCounter}`;
      } while (ids.has(id));
      return id;
    }

    items.forEach((item) => {
      if (
        item[idKey] === undefined ||
        item[idKey] === null ||
        item[idKey] === ""
      ) {
        item[idKey] = nextId();
      }
    });

    const wrap = createEl("div", "cultivate-presets");
    const selectSlot = createEl("div", "cultivate-preset-select");
    const actionsRow = createEl("div", "cultivate-preset-actions");
    const renameRow = createEl("div", "cultivate-preset-rename");
    renameRow.hidden = true;
    const renameInput = createEl("input", "cultivate-input");
    renameInput.type = "text";
    renameInput.placeholder = "プリセット名";
    const renameOk = createEl("button", "cultivate-save", "決定");
    renameOk.type = "button";
    const renameCancel = createEl(
      "button",
      "cultivate-mini",
      "キャンセル"
    );
    renameCancel.type = "button";
    renameRow.appendChild(renameInput);
    renameRow.appendChild(renameOk);
    renameRow.appendChild(renameCancel);
    const fieldsWrap = createEl("div", "cultivate-preset-fields");
    const emptyNote = createEl(
      "div",
      "cultivate-field__help",
      "プリセットがありません。「新規」から作成してください。"
    );

    let selectedId = "";
    let currentControls = [];
    let selectApi = null;
    let titleSyncTimer = 0;

    function findIndex(id) {
      return items.findIndex(
        (item) => String(item[idKey] ?? "") === String(id)
      );
    }

    function currentItem() {
      return items[findIndex(selectedId)] || null;
    }

    function rememberSelection() {
      cultivateState.presetSelections[field.key] = selectedId;
    }

    function itemName(item) {
      const name = item && item[nameKey];
      if (
        name === undefined ||
        name === null ||
        String(name).trim() === ""
      ) {
        return "（無名）";
      }
      return String(name);
    }

    function buildOptions() {
      return items.map((item) => ({
        value: String(item[idKey]),
        label: itemName(item),
      }));
    }

    function captureCurrent() {
      const item = currentItem();
      if (!item || currentControls.length === 0) {
        return;
      }
      const values = {};
      currentControls.forEach(({ field: sub, read }) => {
        values[sub.key] = read();
      });
      Object.keys(values).forEach((key) => {
        item[key] = values[key];
      });
    }

    function captureCurrentSafe() {
      try {
        captureCurrent();
        return true;
      } catch (error) {
        showToast(error.message || "入力値が不正です");
        return false;
      }
    }

    function updateSelectOptions() {
      if (!selectApi) {
        return;
      }
      selectApi.setOptions(buildOptions());
      selectApi.setDisabled(items.length === 0);
    }

    function syncPresetTitle() {
      window.clearTimeout(titleSyncTimer);
      titleSyncTimer = window.setTimeout(() => {
        try {
          captureCurrent();
          updateSelectOptions();
        } catch (error) {
          // 入力途中の不整合は無視する
        }
      }, 120);
    }

    function renderFields() {
      fieldsWrap.innerHTML = "";
      currentControls = [];
      if (items.length === 0) {
        fieldsWrap.appendChild(emptyNote);
        return;
      }
      const item = currentItem();
      if (!item) {
        return;
      }
      itemFields.forEach((sub) => {
        if (!sub || !sub.key || sub.key === idKey) {
          return;
        }
        const subValue = Object.prototype.hasOwnProperty.call(
          item,
          sub.key
        )
          ? item[sub.key]
          : defaultFieldValue(sub);
        const control = buildCultivateField(sub, subValue);
        currentControls.push({
          field: sub,
          read: control.read,
          node: control.node,
        });
        fieldsWrap.appendChild(control.node);
      });
    }

    const createButton = createEl("button", "cultivate-mini", "新規");
    createButton.type = "button";
    createButton.hidden = !canCreate;
    const renameButton = createEl(
      "button",
      "cultivate-mini",
      "名前変更"
    );
    renameButton.type = "button";
    renameButton.hidden = !canRename;
    const deleteButton = createEl(
      "button",
      "cultivate-mini cultivate-mini--danger",
      "削除"
    );
    deleteButton.type = "button";
    deleteButton.hidden = !canDelete;
    const duplicateButton = createEl(
      "button",
      "cultivate-mini",
      "複製"
    );
    duplicateButton.type = "button";
    duplicateButton.hidden = !canDuplicate;

    function updateActionButtons() {
      const empty = items.length === 0;
      const atLimit = maxItems > 0 && items.length >= maxItems;
      createButton.disabled = !canCreate || atLimit;
      renameButton.disabled = !canRename || empty;
      deleteButton.disabled = !canDelete || empty;
      duplicateButton.disabled =
        !canDuplicate || empty || atLimit;
    }

    function handleSelectChange(nextValue) {
      if (
        nextValue === null ||
        nextValue === undefined ||
        nextValue === ""
      ) {
        return;
      }
      if (!captureCurrentSafe()) {
        renderPreset();
        return;
      }
      selectedId = String(nextValue);
      rememberSelection();
      renderPreset();
      notifyCultivateChange();
    }

    function renderPreset() {
      if (items.length === 0) {
        selectedId = "";
      } else if (selectedId === "" || findIndex(selectedId) === -1) {
        const remembered =
          cultivateState.presetSelections[field.key];
        if (
          remembered !== undefined &&
          findIndex(remembered) !== -1
        ) {
          selectedId = String(remembered);
        } else {
          selectedId = String(items[0][idKey]);
        }
      }
      rememberSelection();
      selectSlot.innerHTML = "";
      selectApi = createDiscordSelect(
        buildOptions(),
        selectedId,
        false,
        handleSelectChange,
        field.label || field.key,
        items.length === 0
      );
      selectSlot.appendChild(selectApi.node);
      updateActionButtons();
      renderFields();
      renameRow.hidden = true;
    }

    renameButton.addEventListener("click", () => {
      const item = currentItem();
      if (!item || !captureCurrentSafe()) {
        return;
      }
      renameInput.value = String(item[nameKey] ?? "");
      renameRow.hidden = false;
      renameInput.focus();
      renameInput.select();
    });
    renameCancel.addEventListener("click", () => {
      renameRow.hidden = true;
    });
    renameOk.addEventListener("click", () => {
      const item = currentItem();
      if (!item) {
        return;
      }
      const nextName = renameInput.value.trim();
      item[nameKey] = nextName;
      const nameControl = currentControls.find(
        (entry) => entry.field.key === nameKey
      );
      if (nameControl) {
        const input = nameControl.node.querySelector(
          "input, textarea"
        );
        if (input) {
          input.value = nextName;
        }
      }
      renameRow.hidden = true;
      updateSelectOptions();
      notifyCultivateChange();
    });

    createButton.addEventListener("click", () => {
      if (
        !canCreate ||
        (maxItems > 0 && items.length >= maxItems) ||
        !captureCurrentSafe()
      ) {
        return;
      }
      const blank = {};
      itemFields.forEach((sub) => {
        if (sub && sub.key) {
          blank[sub.key] = defaultFieldValue(sub);
        }
      });
      const newId = nextId();
      blank[idKey] = newId;
      items.push(blank);
      selectedId = newId;
      rememberSelection();
      renderPreset();
      notifyCultivateChange();
    });

    duplicateButton.addEventListener("click", () => {
      if (
        !canDuplicate ||
        items.length === 0 ||
        (maxItems > 0 && items.length >= maxItems) ||
        !captureCurrentSafe()
      ) {
        return;
      }
      const source = currentItem();
      if (!source) {
        return;
      }
      const copy = cloneValue(source);
      const newId = nextId();
      copy[idKey] = newId;
      if (copy[nameKey] !== undefined && copy[nameKey] !== null) {
        copy[nameKey] = `${copy[nameKey]} のコピー`;
      }
      const index = findIndex(selectedId);
      items.splice(index + 1, 0, copy);
      selectedId = newId;
      rememberSelection();
      renderPreset();
      notifyCultivateChange();
    });

    deleteButton.addEventListener("click", () => {
      if (!canDelete || items.length === 0) {
        return;
      }
      const index = findIndex(selectedId);
      if (index === -1) {
        return;
      }
      items.splice(index, 1);
      if (items.length === 0) {
        selectedId = "";
      } else {
        const nextIndex = Math.min(index, items.length - 1);
        selectedId = String(items[nextIndex][idKey]);
      }
      rememberSelection();
      renderPreset();
      notifyCultivateChange();
    });

    actionsRow.appendChild(createButton);
    actionsRow.appendChild(renameButton);
    actionsRow.appendChild(deleteButton);
    actionsRow.appendChild(duplicateButton);

    fieldsWrap.addEventListener("input", syncPresetTitle);
    fieldsWrap.addEventListener("change", syncPresetTitle);

    wrap.appendChild(selectSlot);
    wrap.appendChild(actionsRow);
    wrap.appendChild(renameRow);
    wrap.appendChild(fieldsWrap);

    renderPreset();

    return {
      node: wrapField(field, wrap),
      read: () => {
        captureCurrent();
        return items.map((item) => cloneValue(item));
      },
    };
  }

  function buildListControl(field, value, kind) {
    const wrap = createEl("div", "cultivate-list");
    const rowsWrap = createEl("div", "cultivate-rows");
    const rows = [];
    const maxItems =
      Number(field.max_items) > 0 ? Number(field.max_items) : 0;

    function updateAddState() {
      add.disabled = maxItems > 0 && rows.length >= maxItems;
    }

    function addRow(current) {
      const row = createEl(
        "div",
        "cultivate-row cultivate-row--inline"
      );
      const input = createEl("input", "cultivate-input");
      input.type = kind === "number" ? "number" : "text";
      if (kind === "number") {
        input.step = "any";
      }
      if (current !== null && current !== undefined) {
        input.value = String(current);
      }
      const remove = createEl("button", "cultivate-remove", "削除");
      remove.type = "button";
      row.appendChild(input);
      row.appendChild(remove);
      const entry = { row, input };
      remove.addEventListener("click", () => {
        const index = rows.indexOf(entry);
        if (index !== -1) {
          rows.splice(index, 1);
        }
        row.remove();
        updateAddState();
        notifyCultivateChange();
      });
      rows.push(entry);
      rowsWrap.appendChild(row);
      updateAddState();
    }

    const add = createEl(
      "button",
      "cultivate-add",
      `＋ ${field.add_label || "追加"}`
    );
    add.type = "button";
    add.addEventListener("click", () => {
      addRow(null);
      notifyCultivateChange();
    });

    (Array.isArray(value) ? value : []).forEach((item) =>
      addRow(item)
    );
    wrap.appendChild(rowsWrap);
    wrap.appendChild(add);
    return {
      node: wrapField(field, wrap),
      read: () =>
        rows
          .map(({ input }) => {
            const text = input.value.trim();
            if (kind === "number") {
              if (text === "") {
                return null;
              }
              const number = Number(text);
              if (!Number.isFinite(number)) {
                throw new Error(
                  `「${field.label || field.key}」は数値で入力してください`
                );
              }
              return number;
            }
            return text;
          })
          .filter(
            (item) =>
              item !== null && item !== undefined && item !== ""
          ),
    };
  }

  function setCultivateMessage(el, text, className) {
    el.textContent = text;
    el.className =
      "cultivate-message" + (className ? ` ${className}` : "");
  }

  function getAllCultivateGroups() {
    if (!cultivateState.schema) {
      return [];
    }
    return (cultivateState.schema.groups || []).filter(
      (group) =>
        group && Array.isArray(group.fields) && group.fields.length > 0
    );
  }

  function getActiveCultivateGroup() {
    const groups = getAllCultivateGroups();
    if (groups.length === 0) {
      return null;
    }
    const found = groups.find(
      (group) =>
        String(group.id || "") ===
        String(cultivateState.activeGroupId || "")
    );
    return found || groups[0];
  }

  function stableStringify(value) {
    if (value === null || typeof value !== "object") {
      return JSON.stringify(value);
    }
    if (Array.isArray(value)) {
      return `[${value.map(stableStringify).join(",")}]`;
    }
    return (
      "{" +
      Object.keys(value)
        .sort()
        .map(
          (key) =>
            `${JSON.stringify(key)}:${stableStringify(value[key])}`
        )
        .join(",") +
      "}"
    );
  }

  function valuesEqual(a, b) {
    const left = a === undefined ? null : a;
    const right = b === undefined ? null : b;
    return stableStringify(left) === stableStringify(right);
  }

  function allCultivateFields() {
    const result = [];
    (cultivateState.schema?.groups || []).forEach((group) => {
      (group.fields || []).forEach((field) => {
        if (field && field.key) {
          result.push(field);
        }
      });
    });
    return result;
  }

  function computeDirtyKeys() {
    const keys = [];
    allCultivateFields().forEach((field) => {
      const hasDraft = Object.prototype.hasOwnProperty.call(
        cultivateState.draft,
        field.key
      );
      const hasSaved = Object.prototype.hasOwnProperty.call(
        cultivateState.settings,
        field.key
      );
      const draftValue = hasDraft
        ? cultivateState.draft[field.key]
        : defaultFieldValue(field);
      const savedValue = hasSaved
        ? cultivateState.settings[field.key]
        : defaultFieldValue(field);
      if (!valuesEqual(draftValue, savedValue)) {
        keys.push(field.key);
      }
    });
    return keys;
  }

  function captureActiveGroupDraft() {
    cultivateState.captureError = "";
    const group = getActiveCultivateGroup();
    if (!group || !cultivateState.groupControls) {
      return true;
    }
    try {
      const values = {};
      cultivateState.groupControls.forEach(({ field, read }) => {
        values[field.key] = read();
      });
      Object.assign(cultivateState.draft, values);
      return true;
    } catch (error) {
      cultivateState.captureError =
        error && error.message ? error.message : "入力値が不正です";
      return false;
    }
  }

  function updateCultivateSaveBar() {
    const bar = document.getElementById("cultivate-savebar");
    const text = document.getElementById("cultivate-savebar-text");
    const button = document.getElementById("cultivate-savebar-button");
    if (!bar || !text || !button) {
      return;
    }
    if (
      cultivateState.status !== "ready" ||
      !authState.permission ||
      !authState.permission.allowed
    ) {
      bar.classList.remove("is-visible");
      return;
    }
    const dirtyKeys = computeDirtyKeys();
    const dirty =
      dirtyKeys.length > 0 || Boolean(cultivateState.captureError);
    if (!dirty) {
      bar.classList.remove("is-visible");
      text.textContent = "未保存の変更があります";
      text.className = "cultivate-savebar__text";
      button.disabled = false;
      return;
    }
    bar.classList.add("is-visible");
    if (cultivateState.captureError) {
      text.textContent = cultivateState.captureError;
      text.className = "cultivate-savebar__text is-error";
    } else {
      text.textContent = "未保存の変更があります";
      text.className = "cultivate-savebar__text";
    }
    button.disabled = false;
  }

  function notifyCultivateChange() {
    captureActiveGroupDraft();
    updateCultivateSaveBar();
  }

  function selectCultivateGroup(groupId) {
    if (
      String(cultivateState.activeGroupId || "") ===
      String(groupId || "")
    ) {
      return;
    }
    if (!captureActiveGroupDraft()) {
      updateCultivateSaveBar();
      return;
    }
    cultivateState.activeGroupId = String(groupId || "");
    renderCultivateSettings();
    updateCultivateSaveBar();
  }

  async function saveCultivateDraft() {
    const bar = document.getElementById("cultivate-savebar");
    const text = document.getElementById("cultivate-savebar-text");
    const button = document.getElementById("cultivate-savebar-button");
    if (!bar || !text || !button) {
      return;
    }
    if (!authState.accessToken) {
      updateCultivateSaveBar();
      return;
    }
    if (!captureActiveGroupDraft()) {
      updateCultivateSaveBar();
      return;
    }
    const dirtyKeys = computeDirtyKeys();
    if (dirtyKeys.length === 0) {
      updateCultivateSaveBar();
      return;
    }
    const values = {};
    dirtyKeys.forEach((key) => {
      if (
        Object.prototype.hasOwnProperty.call(cultivateState.draft, key)
      ) {
        values[key] = cloneValue(cultivateState.draft[key]);
      } else {
        const field = allCultivateFields().find(
          (item) => item.key === key
        );
        values[key] = field ? defaultFieldValue(field) : null;
      }
    });
    const guildId = cultivateState.guildId || authState.guildId || "";
    button.disabled = true;
    text.textContent = "保存中…";
    text.className = "cultivate-savebar__text";
    try {
      const response = await fetch(
        `${getApiBase()}/activity/settings`,
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Authorization: `Bearer ${authState.accessToken}`,
          },
          body: JSON.stringify({ guild_id: guildId, values }),
        }
      );
      if (!response.ok) {
        throw new Error(
          await readErrorBody(response, "保存に失敗しました")
        );
      }
      const data = await response.json();
      const applied = Array.isArray(data.applied) ? data.applied : [];
      applied.forEach((key) => {
        if (Object.prototype.hasOwnProperty.call(values, key)) {
          cultivateState.settings[key] = cloneValue(values[key]);
        }
      });
      const skipped = Array.isArray(data.skipped) ? data.skipped : [];
      skipped.forEach((entry) => {
        const key = entry && entry.key ? entry.key : "";
        if (!key) {
          return;
        }
        if (
          Object.prototype.hasOwnProperty.call(
            cultivateState.settings,
            key
          )
        ) {
          cultivateState.draft[key] = cloneValue(
            cultivateState.settings[key]
          );
        }
      });
      updateCultivateSaveBar();
      if (skipped.length > 0) {
        showToast(
          "保存しました（一部の設定はスキップ: " +
            `${skipped.map((s) => s.key).join(", ")}）`
        );
      } else {
        showToast("保存しました");
      }
    } catch (error) {
      text.textContent =
        error && error.message
          ? error.message
          : "保存に失敗しました";
      text.className = "cultivate-savebar__text is-error";
      button.disabled = false;
    }
  }

  function renderCultivateSettings() {
    if (!cultivateContent) {
      return;
    }
    const groups = getAllCultivateGroups();
    if (groups.length === 0) {
      cultivateContent.innerHTML = "";
      cultivateContent.appendChild(
        makeLockView(
          "📭",
          "設定項目がありません",
          "この Bot には設定スキーマが登録されていません。"
        )
      );
      updateCultivateSaveBar();
      return;
    }
    if (cultivateSubtitle) {
      const meta = cultivateState.guildMeta || {};
      const serverName = meta.name || cultivateState.guildId || "";
      cultivateSubtitle.textContent =
        "Bot 設定" + (serverName ? ` / ${serverName}` : "");
    }
    if (
      !cultivateState.activeGroupId ||
      !groups.some(
        (group) =>
          String(group.id || "") ===
          String(cultivateState.activeGroupId)
      )
    ) {
      cultivateState.activeGroupId = String(groups[0].id || "");
    }
    const activeGroup = getActiveCultivateGroup();

    cultivateContent.innerHTML = "";
    const sidebar = createEl("nav", "cultivate-sidebar");
    sidebar.setAttribute("aria-label", "設定カテゴリ");
    groups.forEach((group) => {
      const button = createEl(
        "button",
        "cultivate-nav-item",
        group.label || group.id || "設定"
      );
      button.type = "button";
      const groupId = String(group.id || "");
      if (groupId === String(cultivateState.activeGroupId)) {
        button.classList.add("is-active");
        button.setAttribute("aria-current", "true");
      }
      button.dataset.groupId = groupId;
      button.addEventListener("click", () =>
        selectCultivateGroup(groupId)
      );
      sidebar.appendChild(button);
    });

    const main = createEl("section", "cultivate-main");
    if (activeGroup) {
      const header = createEl("div", "cultivate-main-header");
      header.appendChild(
        createEl(
          "div",
          "cultivate-main-title",
          activeGroup.label || activeGroup.id || "設定"
        )
      );
      if (activeGroup.description) {
        header.appendChild(
          createEl(
            "div",
            "cultivate-main-desc",
            activeGroup.description
          )
        );
      }
      main.appendChild(header);

      const controls = [];
      (activeGroup.fields || []).forEach((field) => {
        if (!field || !field.key) {
          return;
        }
        const control = buildCultivateField(
          field,
          currentFieldValue(field)
        );
        controls.push({ field, read: control.read });
        main.appendChild(control.node);
      });
      cultivateState.groupControls = controls;
    } else {
      cultivateState.groupControls = [];
    }

    main.addEventListener("input", notifyCultivateChange);
    main.addEventListener("change", notifyCultivateChange);

    cultivateContent.appendChild(sidebar);
    cultivateContent.appendChild(main);
    updateCultivateSaveBar();
  }

  const cultivateSidebarToggle = document.getElementById(
    "cultivate-sidebar-toggle"
  );
  if (cultivateSidebarToggle) {
    cultivateSidebarToggle.addEventListener("click", () => {
      const collapsed =
        cultivateApp.classList.toggle("is-sidebar-collapsed");
      cultivateSidebarToggle.setAttribute(
        "aria-expanded",
        collapsed ? "false" : "true"
      );
    });
  }
  const cultivateSaveButton = document.getElementById(
    "cultivate-savebar-button"
  );
  if (cultivateSaveButton) {
    cultivateSaveButton.addEventListener("click", saveCultivateDraft);
  }

  // ------------------------------------------------------------
  // 電卓エンジン
  // ------------------------------------------------------------

  const MAX_DIGITS = 12;

  const calc = {
    current: "0",
    previous: null,
    operator: null,
    waitingForOperand: false,
    lastOperand: null,
    lastOperator: null,
    error: false,
    expressionText: "",
    entryStarted: false,
  };

  function resetAll() {
    calc.current = "0";
    calc.previous = null;
    calc.operator = null;
    calc.waitingForOperand = false;
    calc.lastOperand = null;
    calc.lastOperator = null;
    calc.error = false;
    calc.expressionText = "";
    calc.entryStarted = false;
  }

  function currentValue() {
    const value = Number.parseFloat(calc.current);
    return Number.isFinite(value) ? value : 0;
  }

  function formatNumber(value) {
    if (!Number.isFinite(value)) {
      return "Error";
    }
    if (value === 0) {
      return "0";
    }
    const abs = Math.abs(value);
    if (abs >= 1e12 || abs < 1e-9) {
      return value
        .toExponential(6)
        .replace(/\.?0+e/, "e")
        .replace("e+", "e");
    }
    const rounded = Number.parseFloat(value.toPrecision(12));
    return String(rounded);
  }

  function withGrouping(str) {
    if (str.includes("e") || str.includes("E")) {
      return str;
    }
    const negative = str.startsWith("-");
    const body = negative ? str.slice(1) : str;
    const dot = body.indexOf(".");
    const intPart = dot === -1 ? body : body.slice(0, dot);
    const fracPart = dot === -1 ? "" : body.slice(dot);
    const grouped = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    return (negative ? "-" : "") + grouped + fracPart;
  }

  function compute(a, b, operator) {
    switch (operator) {
      case "+":
        return a + b;
      case "−":
        return a - b;
      case "×":
        return a * b;
      case "÷":
        return b === 0 ? NaN : a / b;
      default:
        return b;
    }
  }

  function setError() {
    calc.error = true;
    calc.current = "0";
    calc.previous = null;
    calc.operator = null;
    calc.waitingForOperand = false;
    calc.lastOperand = null;
    calc.lastOperator = null;
    calc.expressionText = "";
    calc.entryStarted = false;
  }

  function inputDigit(digit) {
    if (calc.error) {
      resetAll();
    }
    if (calc.waitingForOperand) {
      calc.current = digit;
      calc.waitingForOperand = false;
    } else if (calc.current === "0") {
      calc.current = digit;
    } else if (calc.current === "-0") {
      calc.current = "-" + digit;
    } else {
      const digits = calc.current.replace(/[-.]/g, "").length;
      if (digits >= MAX_DIGITS) {
        return;
      }
      calc.current += digit;
    }
    calc.entryStarted = true;
    calc.expressionText = "";
  }

  function inputDecimal() {
    if (calc.error) {
      resetAll();
    }
    if (calc.waitingForOperand) {
      calc.current = "0.";
      calc.waitingForOperand = false;
      calc.entryStarted = true;
      calc.expressionText = "";
      return;
    }
    if (!calc.current.includes(".")) {
      calc.current += ".";
    }
    calc.entryStarted = true;
    calc.expressionText = "";
  }

  function toggleSign() {
    if (calc.error) {
      return;
    }
    if (calc.waitingForOperand) {
      if (calc.operator !== null || calc.current === "0") {
        calc.current = "-0";
      } else {
        calc.current = calc.current.startsWith("-")
          ? calc.current.slice(1)
          : "-" + calc.current;
      }
      calc.waitingForOperand = false;
      calc.entryStarted = true;
      calc.expressionText = "";
      return;
    }
    if (calc.current === "0" || calc.current === "0.") {
      return;
    }
    calc.current = calc.current.startsWith("-")
      ? calc.current.slice(1)
      : "-" + calc.current;
    calc.entryStarted = true;
    calc.expressionText = "";
  }

  function inputPercent() {
    if (calc.error) {
      return;
    }
    let value = currentValue();
    if (calc.operator !== null && calc.previous !== null) {
      if (calc.operator === "+" || calc.operator === "-") {
        value = (calc.previous * value) / 100;
      } else {
        value = value / 100;
      }
    } else {
      value = value / 100;
    }
    if (!Number.isFinite(value)) {
      setError();
      return;
    }
    calc.current = formatNumber(value);
    calc.waitingForOperand = false;
    calc.entryStarted = true;
    calc.expressionText = "";
  }

  function clear() {
    if (!calc.error && calc.entryStarted) {
      calc.current = "0";
      calc.entryStarted = false;
      calc.waitingForOperand = false;
      return;
    }
    resetAll();
  }

  function backspace() {
    if (calc.error) {
      resetAll();
      return;
    }
    if (calc.waitingForOperand) {
      return;
    }
    let s = calc.current;
    if (s.length <= 1 || (s.length === 2 && s.startsWith("-"))) {
      calc.current = "0";
    } else {
      s = s.slice(0, -1);
      calc.current = s === "-" || s === "-0" || s === "" ? "0" : s;
    }
    calc.entryStarted = calc.current !== "0";
    calc.expressionText = "";
  }

  function inputOperator(nextOperator) {
    if (calc.error) {
      return;
    }
    if (calc.operator !== null && calc.waitingForOperand) {
      calc.operator = nextOperator;
      return;
    }
    const value = currentValue();
    if (calc.previous === null) {
      calc.previous = value;
    } else if (calc.operator !== null) {
      const result = compute(calc.previous, value, calc.operator);
      if (!Number.isFinite(result)) {
        setError();
        return;
      }
      calc.previous = result;
      calc.current = formatNumber(result);
    } else {
      calc.previous = value;
    }
    calc.operator = nextOperator;
    calc.waitingForOperand = true;
    calc.lastOperand = null;
    calc.lastOperator = null;
    calc.entryStarted = false;
    calc.expressionText = "";
  }

  function equals() {
    if (calc.error) {
      return;
    }
    if (calc.operator !== null && calc.previous !== null) {
      const right = currentValue();
      const result = compute(calc.previous, right, calc.operator);
      if (!Number.isFinite(result)) {
        setError();
        return;
      }
      calc.lastOperator = calc.operator;
      calc.lastOperand = right;
      calc.expressionText =
        `${withGrouping(formatNumber(calc.previous))} ${calc.operator} ` +
        `${withGrouping(formatNumber(right))} =`;
      calc.current = formatNumber(result);
      calc.previous = null;
      calc.operator = null;
      calc.waitingForOperand = true;
      calc.entryStarted = false;
      return;
    }
    if (calc.lastOperator !== null && calc.lastOperand !== null) {
      const left = currentValue();
      const result = compute(left, calc.lastOperand, calc.lastOperator);
      if (!Number.isFinite(result)) {
        setError();
        return;
      }
      calc.expressionText =
        `${withGrouping(formatNumber(left))} ${calc.lastOperator} ` +
        `${withGrouping(formatNumber(calc.lastOperand))} =`;
      calc.current = formatNumber(result);
      calc.waitingForOperand = true;
      calc.entryStarted = false;
    }
  }

  function render() {
    const displayText = calc.error ? "エラー" : withGrouping(calc.current);
    resultEl.textContent = displayText;
    resultEl.classList.toggle("is-small", displayText.length > 10);
    resultEl.classList.toggle("is-xsmall", displayText.length > 14);

    let expression = "";
    if (!calc.error) {
      if (calc.expressionText) {
        expression = calc.expressionText;
      } else if (calc.operator !== null && calc.previous !== null) {
        expression =
          `${withGrouping(formatNumber(calc.previous))} ${calc.operator}`;
      }
    }
    expressionEl.textContent = expression;

    clearKey.textContent =
      !calc.error && calc.entryStarted ? "C" : "AC";

    operatorButtons.forEach((btn) => {
      const active =
        !calc.error &&
        calc.operator !== null &&
        btn.dataset.value === calc.operator &&
        calc.waitingForOperand;
      btn.classList.toggle("is-active", active);
    });
  }

  keysEl.addEventListener("click", (event) => {
    const button = event.target.closest(".calc-key");
    if (!button) {
      return;
    }
    switch (button.dataset.action) {
      case "digit":
        inputDigit(button.dataset.value);
        break;
      case "decimal":
        inputDecimal();
        break;
      case "operator":
        inputOperator(button.dataset.value);
        break;
      case "equals":
        equals();
        break;
      case "clear":
        clear();
        break;
      case "sign":
        toggleSign();
        break;
      case "percent":
        inputPercent();
        break;
      default:
        break;
    }
    // マウス/タッチ操作後にフォーカスが残ると Enter がボタンを再実行してしまう
    if (event.detail > 0) {
      button.blur();
    }
    render();
  });

  // ------------------------------------------------------------
  // キーボード操作
  // ------------------------------------------------------------

  document.addEventListener("keydown", (event) => {
    if (!calculatorApp.classList.contains("is-open")) {
      if (event.key === "Escape" || event.key === "h" || event.key === "H") {
        goHome();
      }
      return;
    }

    const key = event.key;

    if (/^[0-9]$/.test(key)) {
      inputDigit(key);
      render();
    } else if (key === "." || key === ",") {
      inputDecimal();
      render();
    } else if (key === "+") {
      inputOperator("+");
      render();
    } else if (key === "-") {
      inputOperator("−");
      render();
    } else if (key === "*" || key === "x" || key === "X") {
      inputOperator("×");
      render();
    } else if (key === "/") {
      inputOperator("÷");
      render();
    } else if (key === "Enter" || key === "=") {
      // フォーカス中の電卓ボタン自身のクリックと二重にならないようにする
      if (
        key === "Enter" &&
        document.activeElement &&
        document.activeElement.classList.contains("calc-key")
      ) {
        return;
      }
      event.preventDefault();
      equals();
      render();
    } else if (key === "Backspace") {
      event.preventDefault();
      backspace();
      render();
    } else if (key === "Escape" || key === "c" || key === "C") {
      clear();
      render();
    } else if (key === "%") {
      inputPercent();
      render();
    } else if (key === "h" || key === "H") {
      goHome();
    }
  });

  applyDeviceSettings();
  renderAccountWidget();
  renderSettingsApp();
  initAccountAuth();
  render();
})();
