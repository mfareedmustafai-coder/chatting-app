<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" />
  <meta name="theme-color" content="#008069" />
  <title>WhatsChat — Real-Time Messaging, Status &amp; Groups</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Noto+Nastaliq+Urdu:wght@400;600&family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --wa-emerald: #008069;
      --wa-accent: #00A884;
      --wa-green-bright: #25D366;
      --wa-teal-dark: #075E54;
      --wa-blue-tick: #53BDEB;

      --bg-app: #EAE6DF;
      --bg-panel: #FFFFFF;
      --bg-elevated: #F7F9FA;
      --bg-header: #F0F2F5;
      --bg-rail: #F0F2F5;
      --bg-search: #F0F2F5;
      --bg-hover: #F5F6F6;
      --bg-active-row: #F0F2F5;
      --bg-wallpaper: #EFEAE2;

      --bubble-out: #D9FDD3;
      --bubble-in: #FFFFFF;
      --bubble-sys: rgba(255, 255, 255, 0.92);

      --text-primary: #111B21;
      --text-secondary: #54656F;
      --text-muted: #667781;
      --border-color: #E9EDEF;
      --border-strong: #D1D7DB;

      --danger: #EA0038;
      --warning: #D97706;
      --shadow-sm: 0 1px 0.5px rgba(11, 20, 26, 0.13);
      --shadow-md: 0 6px 22px rgba(11, 20, 26, 0.14);
      --shadow-lg: 0 14px 40px rgba(11, 20, 26, 0.22);

      --doodle-pattern: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180'%3E%3Cg fill='none' stroke='%23998E7C' stroke-opacity='0.14' stroke-width='1.35' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 28c0-6 5-10 11-10s11 4 11 10c0 5-4 8-7 9l-2 6-4-5c-5-1-9-5-9-10z'/%3E%3Ccircle cx='120' cy='34' r='9'/%3E%3Cpath d='M117 34h6M120 31v6'/%3E%3Cpath d='M70 72l8-15 8 15H70z'/%3E%3Cpath d='M145 96c4-5 12-5 15 0 2 5-2 11-7.5 14-5.5-3-9.5-9-7.5-14z'/%3E%3Crect x='26' y='118' width='18' height='14' rx='3'/%3E%3Ccircle cx='35' cy='125' r='3'/%3E%3Cpath d='M86 144c5 0 9-4 9-9M86 135c-5 0-9 4-9 9'/%3E%3Cpath d='M138 148l12-6-6 12-2-4-4-2z'/%3E%3C/g%3E%3C/svg%3E");
    }

    [data-theme="dark"] {
      --bg-app: #0B141A;
      --bg-panel: #111B21;
      --bg-elevated: #162229;
      --bg-header: #202C33;
      --bg-rail: #202C33;
      --bg-search: #202C33;
      --bg-hover: #202C33;
      --bg-active-row: #2A3942;
      --bg-wallpaper: #0B141A;

      --bubble-out: #005C4B;
      --bubble-in: #202C33;
      --bubble-sys: rgba(32, 44, 51, 0.94);

      --text-primary: #E9EDEF;
      --text-secondary: #8696A0;
      --text-muted: #8696A0;
      --border-color: #222D34;
      --border-strong: #313D45;

      --shadow-sm: 0 1px 0.5px rgba(0, 0, 0, 0.35);
      --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.45);
      --doodle-pattern: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180'%3E%3Cg fill='none' stroke='%238696A0' stroke-opacity='0.08' stroke-width='1.35' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 28c0-6 5-10 11-10s11 4 11 10c0 5-4 8-7 9l-2 6-4-5c-5-1-9-5-9-10z'/%3E%3Ccircle cx='120' cy='34' r='9'/%3E%3Cpath d='M117 34h6M120 31v6'/%3E%3Cpath d='M70 72l8-15 8 15H70z'/%3E%3Cpath d='M145 96c4-5 12-5 15 0 2 5-2 11-7.5 14-5.5-3-9.5-9-7.5-14z'/%3E%3Crect x='26' y='118' width='18' height='14' rx='3'/%3E%3Ccircle cx='35' cy='125' r='3'/%3E%3Cpath d='M138 148l12-6-6 12-2-4-4-2z'/%3E%3C/g%3E%3C/svg%3E");
    }

    * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
    html, body {
      margin: 0; padding: 0; width: 100%; height: 100%; overflow: hidden;
      font-family: "Inter", "Noto Sans Arabic", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--bg-app); color: var(--text-primary);
      -webkit-font-smoothing: antialiased;
    }

    button, input, textarea, select { font-family: inherit; color: inherit; }
    button { cursor: pointer; border: none; background: transparent; padding: 0; }
    .hidden { display: none !important; }

    /* Custom Scrollbars */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(134, 150, 160, 0.34); border-radius: 999px; }

    /* ==================== AUTHENTICATION & ONBOARDING ==================== */
    .auth-screen {
      position: fixed; inset: 0; z-index: 900; overflow-y: auto;
      display: flex; align-items: center; justify-content: center; padding: 20px 14px;
      background:
        linear-gradient(180deg, var(--wa-emerald) 0%, var(--wa-emerald) 210px, var(--bg-app) 210px, var(--bg-app) 100%);
    }
    .auth-card {
      width: 100%; max-width: 440px; background: var(--bg-panel);
      border-radius: 16px; box-shadow: var(--shadow-lg); padding: 26px 24px;
      border: 1px solid var(--border-color);
    }
    .auth-brand {
      display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px;
    }
    .auth-brand-left { display: flex; align-items: center; gap: 12px; }
    .auth-logo {
      width: 46px; height: 46px; border-radius: 13px;
      background: linear-gradient(135deg, var(--wa-green-bright), var(--wa-emerald));
      color: #fff; display: grid; place-items: center; flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0, 168, 132, 0.28);
    }
    .auth-title { margin: 0; font-size: 1.3rem; font-weight: 700; letter-spacing: -0.02em; }
    .auth-sub { margin: 2px 0 0; font-size: 0.8rem; color: var(--text-secondary); }

    .guide-pill-btn {
      display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 999px;
      background: rgba(0, 168, 132, 0.11); color: var(--wa-emerald);
      font-size: 0.77rem; font-weight: 600; border: 1px solid rgba(0, 168, 132, 0.25);
      transition: background 0.16s ease;
    }
    .guide-pill-btn:hover { background: rgba(0, 168, 132, 0.18); }

    .invite-banner {
      background: rgba(0, 168, 132, 0.1); border: 1px solid rgba(0, 168, 132, 0.3);
      color: var(--wa-emerald); border-radius: 10px; padding: 10px 12px;
      font-size: 0.82rem; font-weight: 600; margin-bottom: 14px; line-height: 1.5;
    }

    .btn-google {
      width: 100%; min-height: 44px; border-radius: 10px;
      border: 1px solid var(--border-strong); background: var(--bg-panel);
      display: flex; align-items: center; justify-content: center; gap: 10px;
      font-weight: 600; font-size: 0.9rem; transition: background 0.15s;
    }
    .btn-google:hover { background: var(--bg-hover); }

    .auth-divider {
      display: flex; align-items: center; gap: 10px; margin: 16px 0;
      color: var(--text-muted); font-size: 0.76rem;
    }
    .auth-divider::before, .auth-divider::after { content: ""; flex: 1; height: 1px; background: var(--border-color); }

    .auth-mode-tabs {
      display: grid; grid-template-columns: 1fr 1fr; gap: 4px;
      background: var(--bg-header); padding: 4px; border-radius: 10px; margin-bottom: 14px;
    }
    .auth-mode-tab {
      padding: 8px; border-radius: 8px; font-weight: 600; font-size: 0.84rem; color: var(--text-secondary);
      transition: all 0.15s;
    }
    .auth-mode-tab.active { background: var(--bg-panel); color: var(--text-primary); box-shadow: var(--shadow-sm); }

    .form-group { margin-bottom: 12px; }
    .form-label { display: block; font-size: 0.77rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 5px; }
    .form-input {
      width: 100%; min-height: 42px; padding: 9px 12px; border-radius: 10px;
      border: 1px solid var(--border-strong); background: var(--bg-panel);
      font-size: 0.92rem; outline: none; transition: border-color 0.15s;
    }
    .form-input:focus { border-color: var(--wa-accent); }

    .btn-primary {
      width: 100%; min-height: 42px; border-radius: 10px; padding: 0 16px;
      background: var(--wa-emerald); color: #fff; font-weight: 600; font-size: 0.92rem;
      display: inline-flex; align-items: center; justify-content: center; gap: 7px;
      transition: background 0.15s, opacity 0.15s;
    }
    .btn-primary:hover { background: var(--wa-accent); }
    .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }

    .btn-secondary {
      min-height: 36px; padding: 0 12px; border-radius: 9px;
      background: var(--bg-header); border: 1px solid var(--border-color);
      font-size: 0.82rem; font-weight: 600; color: var(--text-primary);
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      transition: background 0.15s;
    }
    .btn-secondary:hover { background: var(--bg-hover); }

    .auth-error {
      margin-top: 10px; padding: 9px 11px; border-radius: 9px; font-size: 0.81rem;
      background: rgba(234, 0, 56, 0.09); color: var(--danger); border: 1px solid rgba(234, 0, 56, 0.24);
    }

    /* ==================== APP LOCK PIN SCREEN ==================== */
    .applock-screen {
      position: fixed; inset: 0; z-index: 995; background: var(--bg-panel);
      display: flex; align-items: center; justify-content: center; padding: 20px;
    }
    .applock-card {
      width: 100%; max-width: 340px; text-align: center;
      padding: 28px 22px; border-radius: 18px; background: var(--bg-header);
      border: 1px solid var(--border-color); box-shadow: var(--shadow-lg);
    }

    /* ==================== MAIN WHATSAPP SHELL ==================== */
    .app-shell {
      display: flex; width: 100%; height: 100dvh; max-width: 1680px; margin: 0 auto;
      background: var(--bg-panel); overflow: hidden;
    }
    @media (min-width: 1441px) {
      body { padding: 14px; }
      .app-shell { height: calc(100dvh - 28px); border-radius: 12px; box-shadow: var(--shadow-md); }
    }

    /* Left Navigation Rail */
    .left-rail {
      width: 64px; background: var(--bg-rail); border-right: 1px solid var(--border-color);
      display: flex; flex-direction: column; align-items: center; justify-content: space-between;
      padding: 12px 0; flex-shrink: 0; z-index: 30;
    }
    .rail-group { display: flex; flex-direction: column; align-items: center; gap: 8px; width: 100%; }
    .rail-btn {
      position: relative; width: 42px; height: 42px; border-radius: 50%;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      color: var(--text-secondary); transition: background 0.16s, color 0.16s;
    }
    .rail-btn:hover { background: rgba(134, 150, 160, 0.14); color: var(--text-primary); }
    .rail-btn.active { background: rgba(0, 168, 132, 0.15); color: var(--wa-emerald); }
    .rail-btn-label { display: none; font-size: 0.67rem; font-weight: 600; margin-top: 2px; }

    .badge-dot {
      position: absolute; top: 3px; right: 2px; min-width: 17px; height: 17px;
      padding: 0 5px; border-radius: 999px; background: var(--wa-green-bright); color: #fff;
      font-size: 0.64rem; font-weight: 700; display: grid; place-items: center;
      border: 2px solid var(--bg-rail);
    }

    /* Sidebar Pane */
    .sidebar-pane {
      width: 390px; min-width: 310px; max-width: 440px;
      background: var(--bg-panel); border-right: 1px solid var(--border-color);
      display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0; position: relative;
    }
    .sidebar-header {
      height: 60px; padding: 0 12px 0 18px; background: var(--bg-panel);
      display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-shrink: 0;
    }
    .sidebar-title-wrap { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .sidebar-title { font-size: 1.32rem; font-weight: 700; margin: 0; letter-spacing: -0.02em; }
    .my-online-pill {
      display: inline-flex; align-items: center; gap: 5px; padding: 2px 8px; border-radius: 999px;
      font-size: 0.68rem; font-weight: 600; background: rgba(37, 211, 102, 0.14); color: var(--wa-emerald);
    }
    .my-online-pill.offline { background: rgba(234, 0, 56, 0.12); color: var(--danger); }
    .my-online-pill .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

    .sidebar-actions { display: flex; align-items: center; gap: 2px; position: relative; }
    .icon-btn {
      width: 38px; height: 38px; border-radius: 50%;
      display: grid; place-items: center; color: var(--text-secondary);
      transition: background 0.15s, color 0.15s; flex-shrink: 0;
    }
    .icon-btn:hover { background: rgba(134, 150, 160, 0.14); color: var(--text-primary); }

    /* Crisp Dropdown Popover Menu (3-dots) */
    .dropdown-menu {
      position: absolute; top: 46px; right: 6px; min-width: 224px;
      background: var(--bg-panel); border-radius: 12px; box-shadow: var(--shadow-lg);
      border: 1px solid var(--border-color); padding: 6px 0; z-index: 120;
      animation: popIn 0.12s ease-out;
    }
    @keyframes popIn {
      from { opacity: 0; transform: scale(0.96) translateY(-4px); }
      to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .dropdown-item {
      width: 100%; text-align: left; padding: 10px 16px; font-size: 0.87rem; font-weight: 500;
      display: flex; align-items: center; gap: 12px; color: var(--text-primary);
    }
    .dropdown-item:hover { background: var(--bg-hover); }
    .dropdown-item svg { color: var(--text-secondary); flex-shrink: 0; }
    .dropdown-divider { height: 1px; background: var(--border-color); margin: 4px 0; }

    .search-bar-wrap { padding: 6px 14px 8px; }
    .search-box {
      display: flex; align-items: center; gap: 10px; background: var(--bg-search);
      border-radius: 999px; padding: 0 14px; height: 38px;
    }
    .search-box svg { color: var(--text-secondary); flex-shrink: 0; }
    .search-box input {
      width: 100%; border: none; background: transparent; outline: none; font-size: 0.88rem;
    }

    .filter-chips {
      display: flex; gap: 6px; padding: 2px 14px 10px; overflow-x: auto; scrollbar-width: none;
    }
    .filter-chips::-webkit-scrollbar { display: none; }
    .chip {
      padding: 6px 12px; border-radius: 999px; font-size: 0.77rem; font-weight: 600;
      background: var(--bg-header); color: var(--text-secondary); white-space: nowrap;
      transition: background 0.14s, color 0.14s;
    }
    .chip:hover { background: var(--bg-active-row); }
    .chip.active { background: #D9FDD3; color: #008069; }
    [data-theme="dark"] .chip.active { background: #0A332C; color: #25D366; }

    .sidebar-scroll { flex: 1; overflow-y: auto; }

    .list-row {
      display: flex; align-items: center; gap: 12px; padding: 10px 14px; cursor: pointer;
      transition: background 0.12s; position: relative;
    }
    .list-row::after {
      content: ""; position: absolute; bottom: 0; left: 74px; right: 14px;
      height: 1px; background: var(--border-color);
    }
    .list-row:hover { background: var(--bg-hover); }
    .list-row.active { background: var(--bg-active-row); }

    .avatar-wrap { position: relative; flex-shrink: 0; }
    .avatar {
      width: 48px; height: 48px; border-radius: 50%; background: #DFE5E7;
      color: #54656F; font-weight: 700; font-size: 1.05rem;
      display: grid; place-items: center; overflow: hidden; flex-shrink: 0;
    }
    [data-theme="dark"] .avatar { background: #2A3942; color: #D1D7DB; }
    .avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .avatar-sm { width: 40px; height: 40px; font-size: 0.92rem; }
    .avatar-lg { width: 84px; height: 84px; font-size: 1.9rem; }

    .presence-ring {
      position: absolute; right: 1px; bottom: 1px; width: 12px; height: 12px;
      border-radius: 50%; border: 2px solid var(--bg-panel); background: #8696A0;
    }
    .presence-ring.online { background: var(--wa-green-bright); }

    .row-main { flex: 1; min-width: 0; }
    .row-top { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; }
    .row-title { font-weight: 600; font-size: 0.96rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .row-time { font-size: 0.71rem; color: var(--text-muted); white-space: nowrap; display: inline-flex; align-items: center; gap: 4px; }
    .row-time.unread-time { color: var(--wa-green-bright); font-weight: 600; }
    .row-sub { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-top: 3px; }
    .row-preview { font-size: 0.83rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .unread-pill {
      min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px;
      background: var(--wa-green-bright); color: #fff; font-size: 0.7rem; font-weight: 700;
      display: grid; place-items: center; flex-shrink: 0;
    }

    /* ==================== CHAT PANE ==================== */
    .chat-pane {
      flex: 1; display: flex; flex-direction: column; overflow: hidden; position: relative;
      background-color: var(--bg-wallpaper);
      background-image: var(--doodle-pattern);
    }

    .empty-pane {
      flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
      text-align: center; padding: 32px 24px; background: var(--bg-header);
      border-bottom: 6px solid var(--wa-accent);
    }

    .chat-header {
      height: 60px; padding: 0 14px; background: var(--bg-header);
      border-bottom: 1px solid var(--border-color);
      display: flex; align-items: center; justify-content: space-between; gap: 8px; z-index: 20; position: relative;
    }
    .chat-peer-btn { display: flex; align-items: center; gap: 11px; min-width: 0; text-align: left; flex: 1; }
    .chat-peer-meta { min-width: 0; flex: 1; }
    .chat-peer-name { font-weight: 600; font-size: 0.98rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .chat-peer-status { font-size: 0.75rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .chat-peer-status.online { color: var(--wa-emerald); font-weight: 600; }
    .chat-header-actions { display: flex; align-items: center; gap: 2px; flex-shrink: 0; }
    .back-mobile-btn { display: none; }

    .chat-search-bar {
      background: var(--bg-panel); padding: 7px 14px; border-bottom: 1px solid var(--border-color);
      display: flex; align-items: center; gap: 8px; z-index: 15;
    }
    .pinned-msg-bar {
      background: var(--bg-panel); padding: 8px 16px; border-bottom: 1px solid var(--border-color);
      display: flex; align-items: center; justify-content: space-between; gap: 10px;
      font-size: 0.82rem; cursor: pointer; z-index: 15;
    }
    .multi-select-bar {
      background: var(--bg-header); padding: 8px 16px; border-top: 1px solid var(--border-color);
      display: flex; align-items: center; justify-content: space-between; gap: 10px; z-index: 25;
    }

    .messages-feed {
      flex: 1; overflow-y: auto; padding: 14px 6%; display: flex; flex-direction: column; gap: 4px;
    }
    .date-divider {
      align-self: center; background: var(--bubble-sys); color: var(--text-secondary);
      font-size: 0.72rem; font-weight: 600; padding: 5px 12px; border-radius: 8px;
      box-shadow: var(--shadow-sm); margin: 10px 0 6px;
    }

    .msg-row {
      display: flex; flex-direction: column; max-width: 72%; position: relative;
      margin-bottom: 2px; transition: background 0.15s;
    }
    .msg-row.out { align-self: flex-end; align-items: flex-end; }
    .msg-row.in { align-self: flex-start; align-items: flex-start; }
    .msg-row.sys { align-self: center; max-width: 88%; margin: 6px 0; }
    .msg-row.selected-msg { background: rgba(0, 168, 132, 0.14); border-radius: 10px; padding: 2px 6px; }
    .msg-row.search-hit .msg-bubble { outline: 2px solid var(--warning); }
    .msg-row.flash-highlight .msg-bubble { animation: flashMsg 1.4s ease; }
    @keyframes flashMsg {
      0%, 100% { box-shadow: var(--shadow-sm); }
      40% { box-shadow: 0 0 0 3px var(--wa-accent); }
    }

    .sys-pill {
      background: var(--bubble-sys); color: var(--text-secondary); font-size: 0.75rem;
      padding: 5px 12px; border-radius: 8px; text-align: center; box-shadow: var(--shadow-sm);
    }

    .msg-bubble {
      background: var(--bubble-in); color: var(--text-primary);
      padding: 6px 9px 6px; border-radius: 8px; box-shadow: var(--shadow-sm);
      position: relative; min-width: 92px; word-break: break-word;
    }
    .msg-row.out .msg-bubble { background: var(--bubble-out); border-top-right-radius: 0; }
    .msg-row.out .msg-bubble::after {
      content: ""; position: absolute; top: 0; right: -7px;
      border-top: 8px solid var(--bubble-out); border-right: 8px solid transparent;
    }
    .msg-row.in .msg-bubble { border-top-left-radius: 0; }
    .msg-row.in .msg-bubble::before {
      content: ""; position: absolute; top: 0; left: -7px;
      border-top: 8px solid var(--bubble-in); border-left: 8px solid transparent;
    }

    /* Subtle WhatsApp Context Chevron on Hover / Tap */
    .msg-chevron-btn {
      position: absolute; top: 4px; right: 5px; width: 22px; height: 22px; border-radius: 50%;
      background: linear-gradient(90deg, transparent, var(--bubble-in) 35%);
      color: var(--text-secondary); display: grid; place-items: center;
      opacity: 0; transition: opacity 0.14s; z-index: 4;
    }
    .msg-row.out .msg-chevron-btn { background: linear-gradient(90deg, transparent, var(--bubble-out) 35%); }
    .msg-bubble:hover .msg-chevron-btn, .msg-chevron-btn:focus { opacity: 1; }
    @media (hover: none) { .msg-chevron-btn { opacity: 0.65; } }

    .msg-context-menu {
      position: fixed; min-width: 196px; background: var(--bg-panel);
      border-radius: 12px; box-shadow: var(--shadow-lg); border: 1px solid var(--border-color);
      padding: 6px 0; z-index: 970; animation: popIn 0.12s ease-out;
    }
    .ctx-quick-reacts {
      display: flex; justify-content: space-around; padding: 4px 10px 8px;
      border-bottom: 1px solid var(--border-color);
    }
    .ctx-react-btn { font-size: 1.25rem; width: 30px; height: 30px; border-radius: 50%; transition: transform 0.12s; }
    .ctx-react-btn:hover { transform: scale(1.25); background: var(--bg-hover); }

    .msg-forwarded { font-size: 0.72rem; font-style: italic; color: var(--text-muted); margin-bottom: 3px; }
    .msg-sender { font-size: 0.75rem; font-weight: 700; color: var(--wa-emerald); margin-bottom: 3px; padding-right: 18px; }
    .reply-quote {
      border-left: 3.5px solid var(--wa-accent); background: rgba(0, 0, 0, 0.05);
      padding: 5px 8px; border-radius: 6px; font-size: 0.79rem; margin-bottom: 5px;
      color: var(--text-secondary); cursor: pointer;
    }
    [data-theme="dark"] .reply-quote { background: rgba(0, 0, 0, 0.22); }
    .msg-text { font-size: 0.91rem; line-height: 1.44; white-space: pre-wrap; padding-right: 12px; }
    .msg-text a { color: #027EB5; text-decoration: underline; }
    [data-theme="dark"] .msg-text a { color: #53BDEB; }
    .msg-text code { background: rgba(0, 0, 0, 0.08); padding: 1px 4px; border-radius: 4px; font-family: monospace; font-size: 0.84em; }
    .msg-deleted { font-style: italic; color: var(--text-muted); font-size: 0.85rem; }

    .msg-media { position: relative; max-width: 315px; width: 100%; border-radius: 10px; overflow: hidden; margin-bottom: 4px; background: #0B141A; }
    .msg-media img { display: block; width: 100%; max-height: 300px; object-fit: cover; cursor: zoom-in; }
    .msg-media video { display: block; width: 100%; max-height: 320px; background: #000; }
    .msg-sticker img { width: 156px; height: 156px; object-fit: contain; display: block; }

    /* Authentic WhatsApp Media Download / Cancel (X) Overlay */
    .wa-media-placeholder {
      position: relative; width: 270px; max-width: 100%; height: 196px;
      background:
        radial-gradient(circle at 50% 42%, rgba(37, 211, 102, 0.14), transparent 62%),
        linear-gradient(155deg, #18252D 0%, #0D171C 100%);
      display: flex; align-items: center; justify-content: center;
      overflow: hidden; border-radius: 9px;
    }
    .wa-media-center-btn {
      width: 58px; height: 58px; border-radius: 50%;
      background: rgba(11, 20, 26, 0.62); color: #fff;
      border: 1.5px solid rgba(255, 255, 255, 0.25);
      display: grid; place-items: center; cursor: pointer;
      backdrop-filter: blur(8px); transition: transform 0.14s, background 0.14s;
      z-index: 2;
    }
    .wa-media-center-btn:hover { background: rgba(11, 20, 26, 0.82); transform: scale(1.05); }
    .wa-media-bottom-strip {
      position: absolute; left: 9px; bottom: 9px; right: 9px;
      display: flex; align-items: center; gap: 8px; z-index: 3; pointer-events: none;
    }
    .wa-dl-pill {
      pointer-events: auto; display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 11px; border-radius: 999px;
      background: rgba(11, 20, 26, 0.78); color: #E9EDEF;
      border: 1px solid rgba(255, 255, 255, 0.14);
      font-size: 0.76rem; font-weight: 700; backdrop-filter: blur(8px);
      cursor: pointer;
    }
    .wa-dl-ring-wrap {
      pointer-events: auto; position: relative; width: 34px; height: 34px;
      border-radius: 50%; background: rgba(11, 20, 26, 0.78);
      display: grid; place-items: center; flex-shrink: 0;
    }
    .wa-dl-ring-svg { position: absolute; inset: 0; width: 34px; height: 34px; transform: rotate(-90deg); pointer-events: none; }
    .wa-dl-ring-track { fill: none; stroke: rgba(255, 255, 255, 0.18); stroke-width: 2.8; }
    .wa-dl-ring-prog { fill: none; stroke: #25D366; stroke-width: 2.8; stroke-linecap: round; transition: stroke-dashoffset 0.18s linear; }
    .wa-cancel-x {
      position: relative; z-index: 2; width: 28px; height: 28px; border-radius: 50%;
      color: #fff; font-size: 0.92rem; font-weight: 700;
      display: grid; place-items: center; cursor: pointer;
    }
    .wa-dl-eta {
      font-size: 0.74rem; font-weight: 700; color: #fff;
      background: rgba(11, 20, 26, 0.72); padding: 4px 9px; border-radius: 999px;
      backdrop-filter: blur(6px); white-space: nowrap;
    }
    .wa-vid-dur-badge {
      position: absolute; left: 8px; bottom: 8px; z-index: 3;
      display: inline-flex; align-items: center; gap: 5px;
      padding: 2px 7px; border-radius: 6px;
      background: rgba(11, 20, 26, 0.72); color: #fff;
      font-size: 0.71rem; font-weight: 700; pointer-events: none;
    }
    .wa-chan-fwd-btn {
      position: absolute; right: -42px; top: 50%; transform: translateY(-50%);
      width: 34px; height: 34px; border-radius: 50%;
      background: rgba(32, 44, 51, 0.85); color: #E9EDEF;
      border: 1px solid rgba(255, 255, 255, 0.12);
      display: grid; place-items: center; box-shadow: var(--shadow-sm); z-index: 3;
    }
    .msg-row.out .wa-chan-fwd-btn { right: auto; left: -42px; }

    /* Authentic WhatsApp Voice Note Card */
    .voice-player {
      display: flex; align-items: center; gap: 9px; min-width: 248px; max-width: 312px; padding: 3px 2px;
    }
    .voice-player audio { display: none; }
    .wa-voice-avwrap {
      position: relative; width: 42px; height: 42px; flex-shrink: 0;
    }
    .wa-voice-avwrap .avatar { width: 42px; height: 42px; font-size: 0.95rem; }
    .wa-voice-micbadge {
      position: absolute; right: -2px; bottom: -2px; width: 18px; height: 18px; border-radius: 50%;
      background: var(--bubble-in); display: grid; place-items: center;
      color: #53BDEB; border: 1.5px solid var(--bubble-in);
    }
    .msg-row.out .wa-voice-micbadge { background: var(--bubble-out); border-color: var(--bubble-out); color: #25D366; }
    .wa-voice-playbtn {
      width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
      display: grid; place-items: center; color: var(--text-secondary);
      transition: background 0.14s, color 0.14s;
    }
    .wa-voice-playbtn:hover { background: rgba(134, 150, 160, 0.18); color: var(--text-primary); }
    .wa-voice-mid { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 4px; }
    .wa-wave-bars {
      position: relative; display: flex; align-items: center; gap: 2px; height: 24px; cursor: pointer;
    }
    .wa-wave-bar {
      flex: 1; min-width: 2px; border-radius: 999px; background: rgba(134, 150, 160, 0.45);
      transition: background 0.1s;
    }
    .wa-wave-bar.played { background: #53BDEB; }
    .wa-voice-subrow {
      display: flex; align-items: center; justify-content: space-between;
      font-size: 0.69rem; color: var(--text-muted); font-variant-numeric: tabular-nums;
    }
    .voice-speed-btn {
      min-width: 34px; height: 22px; padding: 0 6px; border-radius: 999px;
      background: rgba(134, 150, 160, 0.18); font-size: 0.69rem; font-weight: 700; color: var(--text-primary);
    }

    .doc-card, .contact-card, .event-card {
      display: flex; align-items: center; gap: 10px; padding: 9px 11px; border-radius: 8px;
      background: rgba(0, 0, 0, 0.045); border: 1px solid var(--border-color); margin-bottom: 4px; max-width: 300px;
    }
    [data-theme="dark"] .doc-card, [data-theme="dark"] .contact-card, [data-theme="dark"] .event-card {
      background: rgba(0, 0, 0, 0.22);
    }
    .event-card { flex-direction: column; align-items: stretch; gap: 6px; min-width: 245px; }
    .doc-icon {
      width: 38px; height: 42px; border-radius: 6px; background: #5157AE; color: #fff;
      display: grid; place-items: center; font-weight: 700; font-size: 0.7rem; flex-shrink: 0;
    }
    .view-once-pill {
      display: inline-flex; align-items: center; gap: 8px; padding: 8px 13px; border-radius: 999px;
      background: rgba(0, 168, 132, 0.13); color: var(--wa-emerald); font-weight: 600; font-size: 0.84rem;
    }
    .view-once-pill.opened { background: rgba(134, 150, 160, 0.16); color: var(--text-muted); font-style: italic; }

    .poll-card { min-width: 245px; max-width: 310px; margin-bottom: 4px; }
    .poll-q { font-weight: 700; font-size: 0.93rem; margin-bottom: 8px; }
    .poll-opt-btn {
      width: 100%; text-align: left; padding: 8px 10px; border-radius: 8px;
      border: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.55);
      margin-bottom: 6px; position: relative; overflow: hidden;
    }
    [data-theme="dark"] .poll-opt-btn { background: rgba(0, 0, 0, 0.22); }
    .poll-opt-btn.voted { border-color: var(--wa-accent); }
    .poll-bar-fill { position: absolute; left: 0; top: 0; bottom: 0; background: rgba(0, 168, 132, 0.22); z-index: 0; transition: width 0.25s; }
    .poll-opt-content { position: relative; z-index: 1; display: flex; justify-content: space-between; gap: 8px; font-size: 0.83rem; font-weight: 600; }

    .blob-loader-box { padding: 14px 12px; color: #fff; font-size: 0.8rem; text-align: center; background: #111B21; }

    .video-actions-bar {
      display: flex; align-items: center; justify-content: flex-end; gap: 8px;
      margin-top: 2px; margin-bottom: 2px; min-height: 28px;
    }
    .video-dl-status {
      font-size: 0.72rem; font-weight: 600; color: var(--wa-emerald);
      margin-right: auto; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .video-dots-btn {
      min-width: 34px; height: 28px; padding: 0 7px; border-radius: 999px;
      display: inline-flex; align-items: center; justify-content: center;
      color: var(--text-secondary); background: rgba(0, 0, 0, 0.06);
      cursor: pointer; transition: background 0.15s, color 0.15s;
    }
    [data-theme="dark"] .video-dots-btn { background: rgba(255, 255, 255, 0.09); }
    .video-dots-btn:hover { background: rgba(0, 0, 0, 0.12); color: var(--text-primary); }
    [data-theme="dark"] .video-dots-btn:hover { background: rgba(255, 255, 255, 0.16); }

    .location-card {
      width: 268px; max-width: 100%; border-radius: 8px; overflow: hidden;
      border: 1px solid var(--border-color); background: var(--bg-panel); margin-bottom: 4px;
    }
    .location-map { width: 100%; height: 142px; border: 0; display: block; }
    .location-info { padding: 8px 10px; font-size: 0.78rem; display: flex; flex-direction: column; gap: 4px; }
    .live-badge { display: inline-flex; align-items: center; gap: 5px; font-weight: 700; color: var(--wa-emerald); }
    .live-pulse { width: 8px; height: 8px; border-radius: 50%; background: var(--wa-green-bright); animation: pulse 1.3s infinite; }
    @keyframes pulse {
      0% { opacity: 1; transform: scale(1); }
      70% { opacity: 0.35; transform: scale(1.45); }
      100% { opacity: 1; transform: scale(1); }
    }

    .msg-meta {
      display: flex; align-items: center; justify-content: flex-end; gap: 4px;
      margin-top: 2px; font-size: 0.67rem; color: var(--text-muted);
    }
    .ticks.read { color: var(--wa-blue-tick); }

    .reaction-strip { display: flex; flex-wrap: wrap; gap: 4px; margin-top: -4px; padding: 0 4px; z-index: 2; }
    .reaction-pill {
      background: var(--bg-panel); border: 1px solid var(--border-color); border-radius: 999px;
      padding: 1px 7px; font-size: 0.75rem; box-shadow: var(--shadow-sm); display: inline-flex; align-items: center; gap: 3px;
    }
    .reaction-pill.mine { border-color: var(--wa-accent); background: rgba(0, 168, 132, 0.14); }

    .live-loc-bar {
      background: rgba(0, 168, 132, 0.12); padding: 7px 14px;
      display: flex; align-items: center; justify-content: space-between; gap: 10px;
      font-size: 0.81rem; border-top: 1px solid var(--border-color);
    }
    .upload-bar {
      background: var(--bg-header); padding: 9px 14px;
      border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); font-size: 0.82rem;
    }
    .progress-track { width: 100%; height: 5px; border-radius: 999px; background: var(--border-color); margin-top: 5px; overflow: hidden; }
    .progress-fill { height: 100%; width: 0%; background: var(--wa-accent); transition: width 0.2s; }

    .reply-preview-bar, .recording-bar {
      background: var(--bg-header); padding: 8px 14px; border-top: 1px solid var(--border-color);
      display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 0.82rem;
    }

    /* Composer */
    .composer {
      background: var(--bg-header); padding: 8px 12px; display: flex; align-items: flex-end; gap: 8px;
      border-top: 1px solid var(--border-color); position: relative;
    }
    .composer-pill {
      flex: 1; display: flex; align-items: flex-end; gap: 4px;
      background: var(--bg-panel); border-radius: 24px; padding: 4px 10px 4px 6px;
      border: 1px solid var(--border-color);
    }
    .composer-input {
      flex: 1; min-height: 36px; max-height: 120px; padding: 8px 6px;
      border: none; background: transparent; font-size: 0.93rem; resize: none; outline: none; line-height: 1.35;
    }
    .send-fab {
      width: 44px; height: 44px; border-radius: 50%; background: var(--wa-emerald);
      color: #fff; display: grid; place-items: center; flex-shrink: 0;
      transition: background 0.14s, transform 0.1s;
    }
    .send-fab:hover { background: var(--wa-accent); }
    .send-fab:active { transform: scale(0.95); }

    .attach-menu {
      position: absolute; bottom: 64px; left: 14px; background: var(--bg-panel);
      border: 1px solid var(--border-color); border-radius: 16px; box-shadow: var(--shadow-lg);
      padding: 10px; display: grid; grid-template-columns: repeat(2, minmax(138px, 1fr)); gap: 4px; z-index: 60;
      animation: popIn 0.12s ease-out;
    }
    .attach-item { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 10px; font-size: 0.83rem; font-weight: 500; text-align: left; }
    .attach-item:hover { background: var(--bg-hover); }
    .attach-dot { width: 34px; height: 34px; border-radius: 50%; color: #fff; display: grid; place-items: center; flex-shrink: 0; }

    .emoji-popover {
      position: absolute; bottom: 64px; left: 14px; background: var(--bg-panel);
      border: 1px solid var(--border-color); border-radius: 16px; box-shadow: var(--shadow-lg);
      width: 316px; max-width: calc(100vw - 28px); overflow: hidden; z-index: 60;
    }
    .emoji-tabs { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid var(--border-color); background: var(--bg-header); }
    .emoji-tab-btn { padding: 9px; font-size: 0.8rem; font-weight: 600; color: var(--text-secondary); }
    .emoji-tab-btn.active { color: var(--wa-emerald); border-bottom: 2px solid var(--wa-emerald); background: var(--bg-panel); }
    .emoji-grid { padding: 10px; display: flex; flex-wrap: wrap; gap: 4px; max-height: 210px; overflow-y: auto; }
    .emoji-btn { width: 36px; height: 36px; font-size: 1.3rem; border-radius: 8px; }
    .emoji-btn:hover { background: var(--bg-hover); }
    .sticker-tile {
      width: 68px; height: 68px; border-radius: 10px; padding: 6px; border: 1px solid var(--border-color);
      display: grid; place-items: center; font-size: 2.2rem; background: var(--bg-header);
    }
    .sticker-tile:hover { border-color: var(--wa-accent); transform: scale(1.04); }

    .mention-popover {
      position: absolute; bottom: 64px; left: 14px; right: 14px; max-width: 360px;
      background: var(--bg-panel); border: 1px solid var(--border-color);
      border-radius: 12px; box-shadow: var(--shadow-lg); max-height: 190px; overflow-y: auto; z-index: 65;
    }

    /* ==================== UPDATES (STATUS + CHANNELS) ==================== */
    .status-actions-grid {
      padding: 10px 14px; border-bottom: 1px solid var(--border-color);
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px;
    }
    .status-action-btn {
      min-height: 38px; border-radius: 10px; padding: 6px;
      font-size: 0.74rem; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 4px;
      border: 1px solid var(--border-color); background: var(--bg-header); color: var(--text-primary);
    }
    .status-action-btn.primary { background: var(--wa-emerald); color: #fff; border-color: transparent; }

    .status-ring { padding: 2px; border-radius: 50%; border: 2.5px solid var(--wa-green-bright); }
    .status-ring.viewed { border-color: var(--text-muted); }

    .section-subheader {
      padding: 10px 14px 6px; font-size: 0.76rem; font-weight: 700; color: var(--wa-emerald);
      text-transform: uppercase; letter-spacing: 0.04em; display: flex; justify-content: space-between; align-items: center;
    }

    .status-viewer {
      position: fixed; inset: 0; z-index: 980; background: #0B141A; color: #fff;
      display: flex; flex-direction: column;
    }
    .status-bars { display: flex; gap: 4px; padding: 10px 14px 4px; }
    .status-bar-seg { flex: 1; height: 3px; border-radius: 999px; background: rgba(255, 255, 255, 0.28); overflow: hidden; }
    .status-bar-fill { height: 100%; width: 0%; background: #fff; transition: width 0.15s linear; }
    .status-head { padding: 8px 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .status-stage {
      flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
      padding: 16px; text-align: center; position: relative; overflow: hidden;
    }
    .status-stage img, .status-stage video { max-width: 100%; max-height: 70vh; border-radius: 12px; }
    .status-text-card {
      font-size: 1.48rem; font-weight: 700; max-width: 560px; width: 100%;
      line-height: 1.65; padding: 32px 24px; border-radius: 18px; word-break: break-word;
    }
    .status-voice-card {
      max-width: 420px; width: 100%; padding: 28px 22px; border-radius: 18px;
      display: flex; flex-direction: column; align-items: center; gap: 14px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
    }
    .status-caption-bar {
      margin-top: 10px; background: rgba(0, 0, 0, 0.62); padding: 7px 14px;
      border-radius: 10px; font-size: 0.92rem; max-width: 540px;
    }
    .status-nav-zones {
      position: absolute; inset: 70px 0 85px 0; pointer-events: none;
      display: flex; justify-content: space-between;
    }
    .status-nav-btn {
      pointer-events: auto; width: 44px; height: 44px; margin: auto 10px;
      border-radius: 50%; background: rgba(0, 0, 0, 0.45); color: #fff; font-size: 1.25rem;
      display: grid; place-items: center;
    }
    .status-footer {
      padding: 10px 16px; background: rgba(0, 0, 0, 0.6); font-size: 0.85rem;
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
    }

    /* ==================== MODALS, GUIDE & CALL OVERLAY ==================== */
    .modal-backdrop {
      position: fixed; inset: 0; background: rgba(11, 20, 26, 0.65); z-index: 950;
      display: flex; align-items: center; justify-content: center; padding: 16px;
    }
    .modal-card {
      width: 100%; max-width: 510px; max-height: 90vh; background: var(--bg-panel);
      border-radius: 16px; box-shadow: var(--shadow-lg); border: 1px solid var(--border-color);
      display: flex; flex-direction: column; overflow: hidden;
    }
    .modal-head {
      padding: 14px 18px; background: var(--bg-header); border-bottom: 1px solid var(--border-color);
      display: flex; align-items: center; justify-content: space-between; font-weight: 700; font-size: 0.98rem;
    }
    .modal-body { padding: 16px 18px; overflow-y: auto; }

    .guide-lang-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
    .guide-lang-btn {
      min-height: 42px; border-radius: 10px; border: 1px solid var(--border-color);
      background: var(--bg-header); font-weight: 600; font-size: 0.85rem; padding: 6px;
    }
    .guide-lang-btn.active { background: var(--wa-emerald); color: #fff; border-color: transparent; }
    .guide-section {
      background: var(--bg-header); border: 1px solid var(--border-color); border-radius: 12px;
      padding: 11px 13px; margin-bottom: 10px; line-height: 1.65; font-size: 0.85rem;
    }
    .guide-section h4 { margin: 0 0 5px; font-size: 0.92rem; color: var(--wa-emerald); }

    /* ==================== VOICE & VIDEO CALLING UI ==================== */
    .call-overlay {
      position: fixed; inset: 0; z-index: 990; color: #fff;
      background:
        radial-gradient(circle at 50% 20%, rgba(0, 168, 132, 0.28), transparent 52%),
        linear-gradient(165deg, #06261E 0%, #0B141A 55%, #071915 100%);
      display: flex; flex-direction: column; justify-content: space-between;
      padding: max(22px, env(safe-area-inset-top)) 20px max(26px, env(safe-area-inset-bottom));
    }
    .call-top { text-align: center; z-index: 4; }
    .call-badge-pill {
      display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 999px;
      background: rgba(255, 255, 255, 0.12); font-size: 0.75rem; font-weight: 600; margin-bottom: 10px;
      backdrop-filter: blur(8px);
    }
    .call-peer-title { font-family: "Plus Jakarta Sans", "Inter", sans-serif; font-size: 1.48rem; font-weight: 800; margin: 0; }
    .call-peer-sub { font-size: 0.84rem; opacity: 0.78; margin-top: 3px; }
    .call-status-text { font-size: 0.95rem; font-weight: 600; color: #6EE7B7; margin-top: 8px; }
    .call-media-stage {
      position: relative; flex: 1; display: flex; align-items: center; justify-content: center;
      margin: 14px 0; border-radius: 20px; overflow: hidden;
    }
    .call-remote-video {
      position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
      background: #071216; border-radius: 20px; transition: all 0.18s ease; cursor: pointer;
    }
    .call-remote-video.fit-contain { object-fit: contain; background: #050B0E; }
    .call-local-video {
      position: absolute; right: 12px; bottom: 12px; width: 112px; height: 158px;
      object-fit: cover; border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.35);
      background: #0B141A; z-index: 5; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.48);
      cursor: pointer; transition: all 0.18s ease;
    }
    .call-media-stage.pip-swapped .call-local-video {
      inset: 0; right: 0; bottom: 0; width: 100%; height: 100%;
      border-radius: 20px; border: none; z-index: 2; object-fit: cover;
    }
    .call-media-stage.pip-swapped .call-remote-video {
      inset: auto; right: 12px; bottom: 12px; width: 112px; height: 158px;
      border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.35);
      z-index: 6; box-shadow: 0 10px 26px rgba(0, 0, 0, 0.48);
    }
    .call-voice-stage {
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px; z-index: 3;
    }
    .call-avatar-ring {
      width: 124px; height: 124px; border-radius: 50%; padding: 5px;
      background: radial-gradient(circle, rgba(37, 211, 102, 0.42), rgba(0, 168, 132, 0.12));
      box-shadow: 0 0 0 10px rgba(37, 211, 102, 0.08);
      display: grid; place-items: center;
    }
    .call-controls { display: flex; flex-direction: column; align-items: center; gap: 14px; z-index: 4; }
    .call-btn-row { display: flex; align-items: center; justify-content: center; gap: 16px; flex-wrap: wrap; }
    .call-ctrl-btn {
      width: 56px; height: 56px; border-radius: 50%; background: rgba(255, 255, 255, 0.15); color: #fff;
      display: grid; place-items: center; transition: transform 0.12s, background 0.15s;
      backdrop-filter: blur(8px);
    }
    .call-ctrl-btn:hover { background: rgba(255, 255, 255, 0.24); }
    .call-ctrl-btn.active-off { background: rgba(255, 255, 255, 0.92); color: #111B21; }
    .call-ctrl-btn.accept { width: 64px; height: 64px; background: #25D366; color: #fff; box-shadow: 0 8px 22px rgba(37, 211, 102, 0.42); }
    .call-ctrl-btn.hangup { width: 64px; height: 64px; background: #EA0038; color: #fff; box-shadow: 0 8px 22px rgba(234, 0, 56, 0.42); }
    .call-ctrl-wrap { display: flex; flex-direction: column; align-items: center; gap: 5px; font-size: 0.72rem; opacity: 0.9; }
    .floating-call-banner {
      position: fixed; top: 10px; left: 50%; transform: translateX(-50%); z-index: 960;
      display: flex; align-items: center; gap: 10px; padding: 8px 14px; border-radius: 999px;
      background: #008069; color: #fff; box-shadow: 0 10px 28px rgba(0, 0, 0, 0.34);
      font-size: 0.82rem; font-weight: 600; max-width: 92vw;
    }
    .call-log-status.missed { color: var(--danger); font-weight: 600; }
    .call-log-status.ok { color: var(--wa-emerald); }

    .toast {
      position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%); z-index: 1200;
      background: #111B21; color: #fff; padding: 10px 18px; border-radius: 10px;
      font-size: 0.85rem; font-weight: 500; box-shadow: var(--shadow-md); max-width: 92vw;
      text-align: center; border: 1px solid rgba(255, 255, 255, 0.12);
    }

    @media (max-width: 860px) {
      .app-shell { flex-direction: column-reverse; }
      .left-rail {
        width: 100%; height: 62px; flex-direction: row; border-right: none;
        border-top: 1px solid var(--border-color); padding: 4px 6px; background: var(--bg-panel);
      }
      .rail-group { flex-direction: row; justify-content: space-around; }
      .rail-btn { width: auto; min-width: 56px; height: 50px; border-radius: 12px; padding: 4px 8px; }
      .rail-btn-label { display: block; }
      .rail-bottom-hide-mobile { display: none; }
      .sidebar-pane { width: 100%; max-width: none; flex: 1; border-right: none; }
      .app-shell.chat-open .sidebar-pane { display: none; }
      .app-shell.chat-open .left-rail { display: none; }
      .app-shell:not(.chat-open) .chat-pane { display: none; }
      .back-mobile-btn { display: grid; }
      .messages-feed { padding: 12px 10px; }
      .msg-row { max-width: 86%; }
    }

    /* ==================== WHATSAPP BUSINESS 2025 EXECUTIVE POLISH ==================== */
    .auth-screen {
      background:
        radial-gradient(circle at 18% 0%, rgba(37, 211, 102, 0.24), transparent 44%),
        linear-gradient(180deg, #025144 0%, #008069 240px, var(--bg-app) 240px, var(--bg-app) 100%);
    }
    .auth-card { border-radius: 22px; padding: 28px 26px; }
    .auth-logo {
      border-radius: 15px;
      background: linear-gradient(135deg, #25D366 0%, #008069 65%, #025144 100%);
      box-shadow: 0 8px 20px rgba(0, 128, 105, 0.30);
    }
    .auth-title { font-family: "Plus Jakarta Sans", "Inter", sans-serif; font-weight: 800; letter-spacing: -0.025em; }
    .auth-biz-strip { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 16px; }
    .auth-biz-pill {
      font-size: 0.71rem; font-weight: 600; padding: 4px 10px; border-radius: 999px;
      background: rgba(0, 168, 132, 0.10); color: var(--wa-emerald); border: 1px solid rgba(0, 168, 132, 0.18);
    }
    .form-input:focus { border-color: var(--wa-accent); box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.14); }
    .btn-primary {
      background: linear-gradient(135deg, #00A884 0%, #008069 100%);
      box-shadow: 0 4px 12px rgba(0, 128, 105, 0.22);
      border-radius: 11px;
    }
    .left-rail { width: 68px; }
    .rail-btn { border-radius: 14px; }
    .rail-btn.active { box-shadow: inset 0 0 0 1px rgba(0, 168, 132, 0.24); }
    .sidebar-header { border-bottom: 1px solid var(--border-color); height: 62px; }
    .sidebar-brand-mark {
      width: 30px; height: 30px; border-radius: 9px;
      background: linear-gradient(135deg, #25D366, #008069); color: #fff;
      display: grid; place-items: center; flex-shrink: 0; font-weight: 800; font-size: 0.88rem;
      box-shadow: 0 3px 10px rgba(0, 128, 105, 0.24);
    }
    .sidebar-title { font-family: "Plus Jakarta Sans", "Inter", sans-serif; font-weight: 800; font-size: 1.24rem; }
    .search-box { border-radius: 12px; height: 40px; border: 1px solid transparent; transition: all 0.15s; }
    .search-box:focus-within { background: var(--bg-panel); border-color: var(--wa-accent); }
    .list-row { margin: 2px 8px; padding: 10px 12px; border-radius: 13px; }
    .list-row::after { display: none; }
    .biz-mini-badge {
      display: inline-grid; place-items: center; width: 16px; height: 16px; border-radius: 5px;
      background: var(--wa-emerald); color: #fff; font-size: 0.62rem; font-weight: 800; flex-shrink: 0;
    }
    .row-labels-strip { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 5px; }
    .chat-label-pill {
      display: inline-flex; align-items: center; gap: 4px; padding: 1.5px 7px; border-radius: 6px;
      font-size: 0.67rem; font-weight: 700; border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .chat-header {
      height: 62px; backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    }
    .composer { backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
    .msg-bubble { border-radius: 12px; padding: 7px 10px 6px; }
    .msg-row.out .msg-bubble { border-top-right-radius: 2px; }
    .msg-row.in .msg-bubble { border-top-left-radius: 2px; }
    .msg-auto-tag {
      display: inline-block; font-size: 0.64rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.04em; padding: 1px 6px; border-radius: 5px; margin-bottom: 4px;
      background: rgba(0, 168, 132, 0.15); color: var(--wa-emerald);
    }
    .empty-pane {
      background: radial-gradient(circle at 50% 18%, rgba(0, 168, 132, 0.12), transparent 55%), var(--bg-elevated);
      border-bottom: 5px solid var(--wa-accent);
    }
    .empty-hero-grid {
      display: grid; grid-template-columns: repeat(2, minmax(170px, 215px)); gap: 10px;
      margin: 20px 0 18px; width: 100%; max-width: 450px;
    }
    .empty-feature-card {
      background: var(--bg-panel); border: 1px solid var(--border-color); border-radius: 14px;
      padding: 13px 14px; text-align: left; box-shadow: var(--shadow-sm); cursor: pointer;
      transition: all 0.16s ease;
    }
    .empty-feature-card:hover { border-color: var(--wa-accent); transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .empty-feature-card strong { display: block; font-size: 0.85rem; margin-top: 7px; }
    .empty-feature-card span { display: block; font-size: 0.74rem; color: var(--text-secondary); margin-top: 2px; }

    /* Business Hub & Catalog/Order Cards */
    .biz-hero-card {
      margin: 12px 14px 10px; padding: 16px; border-radius: 16px;
      background: linear-gradient(135deg, #025144 0%, #008069 75%, #00A884 100%);
      color: #fff; box-shadow: 0 10px 24px rgba(0, 128, 105, 0.24);
    }
    .biz-metrics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; }
    .biz-metric-box {
      background: rgba(255, 255, 255, 0.13); border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 11px; padding: 8px 6px; text-align: center;
    }
    .biz-metric-val { font-size: 1.05rem; font-weight: 800; line-height: 1.1; }
    .biz-metric-lbl { font-size: 0.66rem; opacity: 0.88; margin-top: 3px; }
    .biz-section-title {
      padding: 10px 16px 4px; font-size: 0.72rem; font-weight: 700; color: var(--wa-emerald);
      text-transform: uppercase; letter-spacing: 0.05em;
    }
    .biz-tool-row {
      display: flex; align-items: center; gap: 12px; padding: 11px 14px; margin: 4px 10px;
      border-radius: 13px; border: 1px solid var(--border-color); background: var(--bg-panel);
      cursor: pointer; transition: all 0.15s; text-align: left; width: calc(100% - 20px);
    }
    .biz-tool-row:hover { background: var(--bg-hover); border-color: rgba(0, 168, 132, 0.35); transform: translateY(-1px); }
    .biz-tool-icon {
      width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center;
      background: rgba(0, 168, 132, 0.12); color: var(--wa-emerald); flex-shrink: 0;
    }
    .biz-product-card, .biz-order-card {
      width: 274px; max-width: 100%; border-radius: 11px; overflow: hidden;
      border: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.78); margin-bottom: 4px;
    }
    [data-theme="dark"] .biz-product-card, [data-theme="dark"] .biz-order-card { background: rgba(0, 0, 0, 0.28); }
    .biz-product-card img { width: 100%; height: 148px; object-fit: cover; display: block; cursor: zoom-in; }
    .biz-product-body { padding: 10px; }
    .biz-order-head {
      padding: 8px 11px; background: rgba(0, 168, 132, 0.14); color: var(--wa-emerald);
      font-size: 0.76rem; font-weight: 700; display: flex; justify-content: space-between; align-items: center;
    }
    .biz-order-body { padding: 10px 11px; font-size: 0.82rem; }
    .status-ring.seen { border-color: var(--text-muted); }
    .status-bar-track { flex: 1; height: 3px; border-radius: 999px; background: rgba(255, 255, 255, 0.28); overflow: hidden; }
    .section-label { padding: 10px 16px 4px; font-size: 0.73rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em; }

    /* Flagship WhatsApp Desktop 2025 Ergonomics & Business Cards */
    @media (min-width: 861px) {
      .rail-btn.active::before {
        content: ""; position: absolute; left: -12px; top: 9px; bottom: 9px; width: 3.5px;
        border-radius: 0 4px 4px 0; background: var(--wa-emerald);
      }
    }
    .date-divider {
      position: sticky; top: 8px; z-index: 4;
      backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
      border: 1px solid var(--border-color);
    }
    .scroll-bottom-fab {
      position: absolute; right: 18px; bottom: 76px; z-index: 35;
      width: 42px; height: 42px; border-radius: 50%;
      background: var(--bg-panel); color: var(--text-secondary);
      border: 1px solid var(--border-color); box-shadow: var(--shadow-md);
      display: grid; place-items: center; transition: transform 0.14s, background 0.14s;
    }
    .scroll-bottom-fab:hover { background: var(--bg-hover); color: var(--wa-emerald); transform: translateY(-1px); }
    .drop-overlay {
      position: absolute; inset: 10px; z-index: 90; border-radius: 16px;
      background: rgba(0, 128, 105, 0.14); backdrop-filter: blur(6px);
      border: 2.5px dashed var(--wa-emerald); color: var(--wa-emerald);
      display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;
      font-weight: 700; font-size: 1rem; pointer-events: none;
    }
    .link-preview-card {
      display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 9px;
      background: rgba(0, 0, 0, 0.045); border: 1px solid var(--border-color);
      margin-top: 5px; text-decoration: none; color: inherit;
    }
    [data-theme="dark"] .link-preview-card { background: rgba(0, 0, 0, 0.25); }
    .link-preview-card:hover { border-color: var(--wa-accent); }
    .biz-invoice-card {
      width: 282px; max-width: 100%; border-radius: 12px; overflow: hidden;
      border: 1px solid rgba(0, 168, 132, 0.35); background: var(--bg-panel); margin-bottom: 4px;
    }
    .biz-invoice-head {
      padding: 9px 12px; background: linear-gradient(135deg, #025144, #008069); color: #fff;
      display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; font-weight: 700;
    }
    .biz-metrics-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 12px; }
    .shared-media-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }
    .shared-media-thumb {
      aspect-ratio: 1; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color);
      background: #0B141A; cursor: pointer;
    }
    .shared-media-thumb img, .shared-media-thumb video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .biz-tab-strip { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 12px; }
    .biz-tab-btn {
      padding: 7px 6px; border-radius: 9px; font-size: 0.76rem; font-weight: 700;
      background: var(--bg-header); color: var(--text-secondary); border: 1px solid var(--border-color);
    }
    .biz-tab-btn.active { background: var(--wa-emerald); color: #fff; border-color: transparent; }

    /* Creator Page Showcase */
    .creator-page-wrap {
      padding: 16px 14px 36px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      max-width: 720px;
      margin: 0 auto;
      width: 100%;
    }
    .creator-hero-card {
      position: relative;
      border-radius: 22px;
      padding: 24px 16px 20px;
      text-align: center;
      background: linear-gradient(155deg, rgba(0, 168, 132, 0.16) 0%, rgba(212, 175, 55, 0.08) 50%, var(--bg-panel) 100%);
      border: 1px solid rgba(212, 175, 55, 0.38);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
      overflow: hidden;
    }
    .creator-photo-outer {
      position: relative;
      width: 158px;
      height: 158px;
      margin: 0 auto 14px;
      padding: 5px;
      border-radius: 50%;
      background: linear-gradient(135deg, #F6E27A 0%, #D4AF37 32%, #00A884 68%, #F6E27A 100%);
      box-shadow: 0 10px 26px rgba(212, 175, 55, 0.28), 0 0 0 4px rgba(0, 168, 132, 0.16);
    }
    .creator-photo-inner {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      padding: 4px;
      background: #0B141A;
      overflow: hidden;
    }
    .creator-photo-inner img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      object-position: center 14%;
      display: block;
    }
    .creator-badge-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: #F6E27A;
      background: rgba(212, 175, 55, 0.14);
      border: 1px solid rgba(212, 175, 55, 0.35);
      margin-bottom: 8px;
    }
    .creator-en-name {
      margin: 0;
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1.32rem;
      font-weight: 800;
      letter-spacing: -0.01em;
      color: var(--text-primary);
    }
    .creator-lineage-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 14px;
      text-align: center;
    }
    .creator-lineage-box {
      padding: 10px 8px;
      border-radius: 14px;
      background: rgba(0, 0, 0, 0.18);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .creator-lineage-lbl {
      font-size: 0.7rem;
      color: var(--text-secondary);
      margin-bottom: 3px;
    }
    .creator-lineage-val {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--wa-emerald);
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
    }
    .creator-card {
      border-radius: 18px;
      padding: 16px 15px;
      background: var(--bg-panel);
      border: 1px solid var(--border-color);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }
    .creator-en {
      direction: ltr;
      text-align: left;
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 0.91rem;
      line-height: 1.72;
      color: var(--text-primary);
    }
    .creator-card-title {
      margin: 0 0 10px;
      font-size: 1.02rem;
      font-weight: 700;
      color: var(--wa-emerald);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .creator-books-ul {
      margin: 8px 0 10px;
      padding: 0 0 0 20px;
      list-style: disc;
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-weight: 700;
      color: #F6E27A;
    }
    [data-theme="light"] .creator-books-ul { color: #006B54; }
    .creator-site-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      margin-top: 12px;
      padding: 12px 14px;
      border-radius: 14px;
      background: linear-gradient(135deg, #00A884, #008069);
      color: #FFFFFF !important;
      font-weight: 700;
      font-size: 0.9rem;
      text-decoration: none;
      box-shadow: 0 6px 16px rgba(0, 168, 132, 0.28);
    }
    .creator-url-pill {
      display: block;
      margin-top: 8px;
      padding: 8px 10px;
      border-radius: 10px;
      background: var(--bg-header);
      border: 1px dashed var(--border-color);
      font-size: 0.78rem;
      color: var(--wa-emerald);
      text-align: center;
      word-break: break-all;
      direction: ltr;
      text-decoration: none;
    }

    @media (max-width: 860px) {
      .rail-hide-mobile { display: none !important; }
      .rail-btn { min-width: 52px; padding: 4px 2px; border-radius: 999px; background: transparent; gap: 3px; }
      .rail-btn-icon {
        width: 46px; height: 30px; border-radius: 999px; display: grid; place-items: center;
        transition: background 0.16s, color 0.16s;
      }
      .rail-btn.active { background: transparent !important; box-shadow: none !important; color: var(--text-primary); }
      .rail-btn.active .rail-btn-icon { background: #D8FDD2; color: #0B4627; }
      [data-theme="dark"] .rail-btn.active .rail-btn-icon { background: #103629; color: #D8FDD2; }
      .rail-btn.active .rail-btn-label { font-weight: 700; color: var(--text-primary); }
      .empty-hero-grid { grid-template-columns: 1fr 1fr; }
      .biz-metrics-grid-4 { grid-template-columns: repeat(2, 1fr); }
      .sidebar-header {
        background: var(--bg-panel);
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-color);
        box-shadow: none;
      }
      [data-theme="dark"] .sidebar-header {
        background: #0B141A;
        color: #E9EDEF;
        border-bottom: 1px solid var(--border-color);
      }
      .sidebar-header .sidebar-title { color: var(--wa-emerald); }
      [data-theme="dark"] .sidebar-header .sidebar-title { color: #E9EDEF; }
      .sidebar-header .icon-btn { color: var(--text-primary); }
      .sidebar-header .guide-pill-btn {
        background: rgba(0, 168, 132, 0.12);
        color: var(--wa-emerald);
        border-color: rgba(0, 168, 132, 0.28);
      }
      .left-rail {
        height: 68px;
        background: var(--bg-panel);
        box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.12);
      }
      [data-theme="dark"] .left-rail {
        background: #0B141A;
        border-top: 1px solid #1E2A31;
      }
    }
  </style>
</head>
<body>

  <!-- ==================== 1. AUTHENTICATION SCREEN ==================== -->
  <section id="authScreen" class="auth-screen">
    <div class="auth-card">
      <div class="auth-brand">
        <div class="auth-brand-left">
          <div class="auth-logo" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/><path d="M10 8.5h2.2a1.6 1.6 0 0 1 0 3.2H10V8.5zm0 3.2h2.6a1.7 1.7 0 0 1 0 3.4H10v-3.4z" stroke-width="1.7"/></svg>
          </div>
          <div>
            <h1 class="auth-title">WhatsChat Business</h1>
            <p class="auth-sub">Messaging · Business Catalog · Labels · Status</p>
          </div>
        </div>
        <button type="button" id="authGuideBtn" class="guide-pill-btn" title="استعمال کا طریقہ / How to Use">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          <span>Guide</span>
        </button>
      </div>

      <div class="auth-biz-strip">
        <span class="auth-biz-pill">Product Catalog &amp; Cart</span>
        <span class="auth-biz-pill">CRM Labels</span>
        <span class="auth-biz-pill">Auto-Reply &amp; Quick (/)</span>
        <span class="auth-biz-pill">Status &amp; Channels</span>
      </div>

      <div id="pendingInviteBanner" class="invite-banner hidden"></div>

      <button type="button" id="googleSignInBtn" class="btn-google">
        <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.3-2.3 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>
        <span>Continue with Google</span>
      </button>

      <div class="auth-divider">or sign in with email</div>

      <div class="auth-mode-tabs">
        <button type="button" id="authTabLogin" class="auth-mode-tab active">Login</button>
        <button type="button" id="authTabSignup" class="auth-mode-tab">Create Account</button>
      </div>

      <form id="emailAuthForm">
        <div class="form-group hidden" id="authNameWrap">
          <label class="form-label" for="authDisplayName">Full Name</label>
          <input id="authDisplayName" class="form-input" type="text" placeholder="e.g. Muhammad Ali" />
        </div>
        <div class="form-group">
          <label class="form-label" for="authEmail">Email Address</label>
          <input id="authEmail" class="form-input" type="email" required placeholder="name@example.com" />
        </div>
        <div class="form-group">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <label class="form-label" for="authPassword">Password</label>
            <button type="button" id="forgotPasswordBtn" style="font-size:0.75rem; color:var(--wa-emerald); font-weight:600; margin-bottom:4px;">Forgot Password?</button>
          </div>
          <input id="authPassword" class="form-input" type="password" required minlength="6" placeholder="Minimum 6 characters" />
        </div>
        <button type="submit" id="emailAuthSubmitBtn" class="btn-primary">Sign In</button>
      </form>

      <div id="authErrorBox" class="auth-error hidden"></div>
    </div>
  </section>

  <!-- ==================== 2. USERNAME ONBOARDING ==================== -->
  <section id="usernameSetupScreen" class="auth-screen hidden">
    <div class="auth-card">
      <div class="auth-brand">
        <div class="auth-brand-left">
          <div class="auth-logo" style="font-weight:700; font-size:1.3rem;">@</div>
          <div>
            <h2 class="auth-title">Create Your Handle</h2>
            <p class="auth-sub">Friends find and request chats with your unique @username</p>
          </div>
        </div>
      </div>

      <div id="pendingInviteBanner2" class="invite-banner hidden"></div>

      <form id="usernameSetupForm">
        <div class="form-group">
          <label class="form-label" for="setupDisplayName">Display Name</label>
          <input id="setupDisplayName" class="form-input" type="text" required maxlength="40" placeholder="Your name" />
        </div>
        <div class="form-group">
          <label class="form-label" for="setupUsername">Unique @username (letters, numbers, _)</label>
          <input id="setupUsername" class="form-input" type="text" required minlength="3" maxlength="24" placeholder="e.g. fareed_786" />
        </div>
        <div class="form-group">
          <label class="form-label" for="setupBio">About</label>
          <input id="setupBio" class="form-input" type="text" maxlength="90" value="Hey there! I am using WhatsChat." />
        </div>
        <button type="submit" id="saveUsernameBtn" class="btn-primary">Complete Setup</button>
      </form>
      <div id="usernameErrorBox" class="auth-error hidden"></div>
    </div>
  </section>

  <!-- ==================== 2B. APP / CHAT LOCK PIN OVERLAY ==================== -->
  <section id="appLockOverlay" class="applock-screen hidden">
    <div class="applock-card">
      <div style="width:52px; height:52px; border-radius:50%; background:rgba(0,168,132,0.14); color:var(--wa-emerald); display:grid; place-items:center; margin:0 auto 12px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <h3 style="margin:0 0 6px;">WhatsChat Locked</h3>
      <p style="margin:0 0 14px; font-size:0.83rem; color:var(--text-secondary);">Enter your 4-digit security PIN to continue</p>
      <input id="appLockPinInput" class="form-input" type="password" inputmode="numeric" maxlength="6" placeholder="••••" style="text-align:center; font-size:1.3rem; letter-spacing:0.35em; margin-bottom:12px;" />
      <button type="button" id="appLockUnlockBtn" class="btn-primary">Unlock</button>
      <div id="appLockError" class="auth-error hidden"></div>
    </div>
  </section>

  <!-- ==================== 3. MAIN WHATSAPP SHELL ==================== -->
  <div id="appShell" class="app-shell hidden">

    <!-- Left Navigation Rail -->
    <nav class="left-rail" aria-label="Primary Navigation">
      <div class="rail-group">
        <button type="button" class="rail-btn active" data-nav="chats" title="Chats">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></span>
          <span class="rail-btn-label">Chats</span>
          <span id="navUnreadBadge" class="badge-dot hidden">0</span>
        </button>

        <button type="button" class="rail-btn" data-nav="calls" title="Voice &amp; Video Calls">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <span class="rail-btn-label">Calls</span>
          <span id="navCallsBadge" class="badge-dot hidden">0</span>
        </button>

        <button type="button" class="rail-btn" data-nav="status" title="Updates (Status &amp; Channels)">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span>
          <span class="rail-btn-label">Updates</span>
          <span id="navUpdatesBadge" class="badge-dot hidden">0</span>
        </button>

        <button type="button" class="rail-btn" data-nav="business" title="WhatsApp Business Tools">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 9l1.5-5h15L21 9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8"/></svg></span>
          <span class="rail-btn-label">Tools</span>
        </button>

        <button type="button" class="rail-btn" data-nav="creator" title="Creator Profile">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="4.5"/><path d="M5 20a7 7 0 0 1 14 0"/><path d="M17.5 4.5l1 2 2.2.3-1.6 1.5.4 2.2-2-1-2 1 .4-2.2-1.6-1.5 2.2-.3z"/></svg></span>
          <span class="rail-btn-label">Creator</span>
        </button>

        <button type="button" class="rail-btn rail-hide-mobile" data-nav="communities" title="Communities">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <span class="rail-btn-label">Communities</span>
        </button>

        <button type="button" class="rail-btn rail-hide-mobile" data-nav="requests" title="Friends &amp; Requests">
          <span class="rail-btn-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg></span>
          <span class="rail-btn-label">Friends</span>
          <span id="navRequestsBadge" class="badge-dot hidden">0</span>
        </button>
      </div>

      <div class="rail-group rail-bottom-hide-mobile">
        <button type="button" id="railGuideBtn" class="rail-btn" title="استعمال کا طریقہ / How to Use">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </button>
        <button type="button" id="railStarredBtn" class="rail-btn" title="Starred Messages">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </button>
        <button type="button" id="themeToggleBtn" class="rail-btn" title="Dark / Light Theme">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>
        <button type="button" id="openProfileBtn" class="rail-btn" title="Profile &amp; Settings">
          <div id="railMyAvatar" class="avatar" style="width:32px; height:32px; font-size:0.8rem;">U</div>
        </button>
      </div>
    </nav>

    <!-- Sidebar Pane -->
    <aside class="sidebar-pane">
      <header class="sidebar-header">
        <div class="sidebar-title-wrap">
          <span class="sidebar-brand-mark" aria-hidden="true">B</span>
          <h2 id="sidebarHeading" class="sidebar-title">WhatsChat</h2>
          <span id="myConnectionPill" class="my-online-pill"><span class="dot"></span><span>Online</span></span>
        </div>
        <div class="sidebar-actions">
          <button type="button" id="headerGuideBtn" class="guide-pill-btn" title="استعمال کا طریقہ (Urdu / English / Hindi)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span>طریقہ</span>
          </button>
          <button type="button" id="newChatActionBtn" class="icon-btn" title="New Chat / Add Friend">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </button>
          <button type="button" id="sidebarMenuBtn" class="icon-btn" title="Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="12" cy="19" r="1.3"/></svg>
          </button>

          <div id="sidebarMenuPopover" class="dropdown-menu hidden">
            <button type="button" class="dropdown-item" data-smenu="business_tools">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1.5-5h15L21 9"/><path d="M5 12v8h14v-8"/></svg>
              <span>Business Tools &amp; Catalog</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="new_group">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
              <span>New Group</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="new_broadcast">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/></svg>
              <span>New Broadcast List</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="new_community">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
              <span>New Community</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="new_channel">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
              <span>Create Channel</span>
            </button>
            <div class="dropdown-divider"></div>
            <button type="button" class="dropdown-item" data-smenu="starred">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <span>Starred Messages</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="my_qr">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="3" height="3"/><rect x="18" y="18" width="3" height="3"/></svg>
              <span>My QR Code</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="join_link">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
              <span>Join / Open Invite Link</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="app_lock">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <span>App &amp; Chat Lock PIN</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="guide">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
              <span>استعمال کا طریقہ (Guide)</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="creator">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
              <span>Creator Profile</span>
            </button>
            <button type="button" class="dropdown-item" data-smenu="settings">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
              <span>Profile &amp; Settings</span>
            </button>
          </div>
        </div>
      </header>

      <!-- TAB 1: CHATS -->
      <div id="tabChats" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div class="search-bar-wrap">
          <div class="search-box">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input id="chatSearchInput" type="search" placeholder="Search or start new chat" />
          </div>
        </div>
        <div id="chatFilterChips" class="filter-chips">
          <button type="button" class="chip active" data-filter="all">All</button>
          <button type="button" class="chip" data-filter="unread">Unread</button>
          <button type="button" class="chip" id="labelsFilterChip" data-filter="labeled">Labels</button>
          <button type="button" class="chip" data-filter="favorites">Favorites</button>
          <button type="button" class="chip" data-filter="dm">Direct</button>
          <button type="button" class="chip" data-filter="group">Groups</button>
          <button type="button" class="chip" data-filter="broadcast">Broadcasts</button>
          <button type="button" class="chip" data-filter="locked">Locked</button>
          <button type="button" class="chip" data-filter="archived">Archived</button>
        </div>
        <div id="chatListContainer" class="sidebar-scroll"></div>
      </div>

      <!-- TAB 2: UPDATES (STATUS + CHANNELS) -->
      <div id="tabStatus" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div class="status-actions-grid">
          <button type="button" id="addTextStatusBtn" class="status-action-btn primary">Text</button>
          <button type="button" id="addMediaStatusBtn" class="status-action-btn">Photo/Video</button>
          <button type="button" id="addCameraStatusBtn" class="status-action-btn">Camera</button>
          <button type="button" id="addVoiceStatusBtn" class="status-action-btn">Voice</button>
          <input id="statusMediaInput" type="file" accept="image/*,video/*,.mp4,.webm,.mov,.mkv,.3gp" class="hidden" />
        </div>
        <div style="padding:7px 14px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color); font-size:0.76rem;">
          <span style="color:var(--text-secondary);">24h Updates · Single-Part Video</span>
          <button type="button" id="statusPrivacyBtn" style="color:var(--wa-emerald); font-weight:600;">Status Privacy</button>
        </div>
        <div id="statusUploadBar" class="upload-bar hidden">
          <div style="display:flex; justify-content:space-between; gap:8px;">
            <span id="statusUploadLabel">Uploading status...</span>
            <span id="statusUploadPct">0%</span>
          </div>
          <div class="progress-track"><div id="statusUploadFill" class="progress-fill"></div></div>
        </div>
        <div class="sidebar-scroll">
          <div class="section-subheader"><span>Status Updates</span></div>
          <div id="statusListContainer"></div>
          <div class="section-subheader" style="margin-top:8px; border-top:1px solid var(--border-color); padding-top:12px;">
            <span>Channels</span>
            <div style="display:flex; gap:10px; align-items:center;">
              <button type="button" id="exploreChannelsBtn" style="color:var(--text-secondary); font-weight:600; font-size:0.74rem;">Find Channels</button>
              <button type="button" id="createChannelBtn" style="color:var(--wa-emerald); font-weight:700; font-size:0.76rem;">+ New Channel</button>
            </div>
          </div>
          <div style="padding:4px 12px 6px;">
            <div class="search-box" style="margin-bottom:7px;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <input id="channelSearchInput" type="search" placeholder="Search channels or topic..." />
            </div>
            <div id="channelFilterChips" class="filter-chips" style="padding:0; gap:6px;">
              <button type="button" class="chip active" data-chfilter="all">All</button>
              <button type="button" class="chip" data-chfilter="following">Following</button>
              <button type="button" class="chip" data-chfilter="mine">My Channels</button>
              <button type="button" class="chip" data-chfilter="discover">Discover</button>
            </div>
          </div>
          <div id="channelsListContainer"></div>
        </div>
      </div>

      <!-- TAB 2A: CALLS HISTORY & QUICK DIAL -->
      <div id="tabCalls" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div style="padding:10px 14px; border-bottom:1px solid var(--border-color); display:flex; align-items:center; justify-content:space-between; gap:8px;">
          <div>
            <div style="font-weight:700; font-size:0.88rem;">Recent &amp; Missed Calls</div>
            <div style="font-size:0.73rem; color:var(--text-secondary);">Calls available only when friends are online</div>
          </div>
          <div style="display:flex; gap:6px;">
            <button type="button" id="callsFilterAllBtn" class="chip active">All</button>
            <button type="button" id="callsFilterMissedBtn" class="chip">Missed</button>
          </div>
        </div>
        <div id="callsListContainer" class="sidebar-scroll"></div>
      </div>

      <!-- TAB 2B: WHATSAPP BUSINESS TOOLS HUB -->
      <div id="tabBusiness" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div id="businessHubContainer" class="sidebar-scroll"></div>
      </div>

      <!-- TAB 3: COMMUNITIES -->
      <div id="tabCommunities" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div style="padding:12px 14px; border-bottom:1px solid var(--border-color);">
          <button type="button" id="createCommunityBtn" class="btn-primary">New Community</button>
        </div>
        <div id="communityListContainer" class="sidebar-scroll"></div>
      </div>

      <!-- TAB 4: FRIENDS & USERNAME SEARCH -->
      <div id="tabRequests" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div style="padding:12px 14px; border-bottom:1px solid var(--border-color);">
          <form id="usernameSearchForm" style="display:flex; gap:8px;">
            <input id="searchUsernameInput" class="form-input" type="text" placeholder="Search @username or name..." style="min-height:40px;" />
            <button type="submit" class="btn-primary" style="width:auto; padding:0 16px; min-height:40px;">Search</button>
          </form>
          <button type="button" id="reqJoinLinkBtn" class="btn-secondary" style="width:100%; margin-top:8px; justify-content:center; min-height:36px; font-size:0.8rem;">Join Group / Channel / Shop via Link or QR</button>
          <div id="searchUserResultBox" style="margin-top:10px; max-height:220px; overflow-y:auto;"></div>
        </div>
        <div class="section-subheader"><span>Incoming Chat Requests</span></div>
        <div id="requestsListContainer" class="sidebar-scroll"></div>
      </div>

      <!-- TAB 5: CREATOR -->
      <div id="tabCreator" class="hidden" style="display:flex; flex-direction:column; flex:1; overflow:hidden;">
        <div class="sidebar-scroll">
          <div class="creator-page-wrap">
            <div class="creator-hero-card">
              <div class="creator-photo-outer">
                <div class="creator-photo-inner">
                  <img src="data:image/jpeg;base64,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" alt="Muhammad Fareed Mustafai" />
                </div>
              </div>
              <div class="creator-badge-pill">App Creator &amp; Author</div>
              <h2 class="creator-en-name">Muhammad Fareed Mustafai</h2>
              <div class="creator-lineage-grid">
                <div class="creator-lineage-box">
                  <div class="creator-lineage-lbl">Father's Name</div>
                  <div class="creator-lineage-val">Muhammad Irfan</div>
                </div>
                <div class="creator-lineage-box">
                  <div class="creator-lineage-lbl">Grandfather's Name</div>
                  <div class="creator-lineage-val">Muhammad Hanif</div>
                </div>
              </div>
            </div>

            <div class="creator-card creator-en">
              <h3 class="creator-card-title">About the Creator &amp; Educational Journey</h3>
              <p style="margin:0 0 10px;">
                MashaAllah, <strong>Muhammad Fareed Mustafai</strong> (son of <strong>Muhammad Irfan</strong>, grandson of <strong>Muhammad Hanif</strong>) is currently pursuing <strong>Dars-e-Nizami (the Alim Course)</strong> with deep dedication, sincerity, and perseverance. By the grace of Almighty Allah, he is steadily advancing through the classical Islamic sciences and will complete his Alim Course within just a few years.
              </p>
              <p style="margin:0 0 10px;">
                Immediately following the completion of the Alim Course, he intends to begin the <strong>Mufti Course (Specialization in Islamic Jurisprudence &amp; Ifta)</strong> so that he may gain deeper insight into Quranic exegesis, Hadith sciences, and classical jurisprudence to guide the Muslim community with sound, authentic answers.
              </p>
              <p style="margin:0;">
                After completing his Mufti specialization, InshaAllah, he will dedicate himself to <strong>Tadrees (Teaching Islamic Sciences)</strong>, passing on the blessed legacy of prophetic knowledge, mentoring students of sacred learning, and serving the Ummah through both scholarship and beneficial technology.
              </p>
            </div>

            <div class="creator-card creator-en">
              <h3 class="creator-card-title">Authored Books &amp; Publications</h3>
              <p style="margin:0 0 6px;">
                Hazrat Sahib has authored numerous valuable scholarly and Islamic books dedicated to spiritual reform, clarity in creed, and practical guidance for readers. Among his well-known works are:
              </p>
              <ul class="creator-books-ul">
                <li>Jawahir-e-Mustafawiyya</li>
                <li>Ghairullah Se Madad Mangne Ka Hukm</li>
              </ul>
              <p style="margin:0;">
                Beyond these notable titles, he has written many additional books, booklets, and research articles—far too many to list individually here. Every reader can easily explore, read, and download all of his published books and writings directly from his official website below:
              </p>
              <a class="creator-site-btn" href="https://fareed-mustafaiiiii-s32s.vercel.app/" target="_blank" rel="noopener noreferrer">
                <span>Visit Official Website &amp; Download Books</span>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
              <a class="creator-url-pill" href="https://fareed-mustafaiiiii-s32s.vercel.app/" target="_blank" rel="noopener noreferrer">
                https://fareed-mustafaiiiii-s32s.vercel.app/
              </a>
            </div>

            <div class="creator-card creator-en">
              <h3 class="creator-card-title">Why This App Was Built</h3>
              <p style="margin:0 0 10px;">
                Hazrat Sahib did not create this application for any personal agenda, private gain, or self-serving purpose whatsoever. Instead, it was thoughtfully developed solely after seeing the real, everyday communication difficulties experienced by people around the world.
              </p>
              <p style="margin:0 0 10px;">
                Many times, even mainstream messaging platforms like WhatsApp fail to work smoothly—and even when your internet connection is completely healthy and fast, government or network-level throttling ("slow motion") is often applied to WhatsApp traffic. As a result, essential text messages, voice notes, images, videos, documents, and urgent calls become severely delayed or fail to go through when you need them most.
              </p>
              <p style="margin:0 0 10px;">
                In all such situations, this application empowers you to communicate effortlessly, reliably, and without slowdown—letting you stay connected with family, friends, students, and colleagues through instant messaging, media sharing, and real-time audio and video calls.
              </p>
              <p style="margin:0;">
                Best of all, whether you are on regular mobile data or using a <strong>Wi-Fi package</strong>, you can run this app smoothly and stay connected anytime without unnecessary hurdles. May Almighty Allah accept this humble effort and bless all of his scholarly and community services. Ameen.
              </p>
            </div>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Conversation Area -->
    <main id="chatPaneMain" class="chat-pane">
      <div id="chatDropOverlay" class="drop-overlay hidden">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        <span>Drop photo, video, or document to send</span>
      </div>
      <div id="emptyChatState" class="empty-pane">
        <div class="auth-logo" style="width:74px; height:74px; border-radius:22px; margin-bottom:16px;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/><path d="M10 8.5h2.2a1.6 1.6 0 0 1 0 3.2H10V8.5zm0 3.2h2.6a1.7 1.7 0 0 1 0 3.4H10v-3.4z" stroke-width="1.6"/></svg>
        </div>
        <h2 style="margin:0 0 6px; font-family:'Plus Jakarta Sans','Inter',sans-serif; font-weight:800; font-size:1.55rem; letter-spacing:-0.025em;">WhatsChat Business</h2>
        <p style="max-width:460px; line-height:1.58; margin:0; font-size:0.89rem; color:var(--text-secondary);">
          Complete personal &amp; business messaging workspace — Product Catalog, CRM Labels, Automated Greeting &amp; Away Replies, Quick Replies (/), Any-Size Videos &amp; Status.
        </p>
        <div class="empty-hero-grid">
          <button type="button" id="emptyBizProfileBtn" class="empty-feature-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--wa-emerald)" stroke-width="2"><path d="M3 9l1.5-5h15L21 9"/><path d="M5 12v8h14v-8"/></svg>
            <strong>Business Tools</strong>
            <span>Profile, Hours &amp; Insights</span>
          </button>
          <button type="button" id="emptyCatalogBtn" class="empty-feature-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--wa-emerald)" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 0 0-8 0v2"/></svg>
            <strong>Product Catalog</strong>
            <span>Showcase &amp; Take Orders</span>
          </button>
          <button type="button" id="emptyQuickReplyBtn" class="empty-feature-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--wa-emerald)" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            <strong>Automation &amp; /</strong>
            <span>Greeting, Away &amp; Shortcuts</span>
          </button>
          <button type="button" id="emptyNewGroupBtn" class="empty-feature-card">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--wa-emerald)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            <strong>Create Group</strong>
            <span>Share Auto-Join Link &amp; QR</span>
          </button>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:center;">
          <button type="button" id="emptyGuideBtn" class="btn-primary" style="width:auto; padding:0 20px;">استعمال کا طریقہ (How to Use)</button>
          <button type="button" id="emptyFindUserBtn" class="btn-secondary">Add Friend by @username</button>
        </div>
      </div>

      <div id="activeChatView" class="hidden" style="display:flex; flex-direction:column; height:100%;">
        <header class="chat-header">
          <button type="button" id="mobileBackBtn" class="icon-btn back-mobile-btn" aria-label="Back">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"/></svg>
          </button>

          <button type="button" id="chatInfoTrigger" class="chat-peer-btn">
            <div class="avatar-wrap">
              <div id="chatHeaderAvatar" class="avatar avatar-sm">C</div>
              <span id="chatHeaderPresenceDot" class="presence-ring hidden"></span>
            </div>
            <div class="chat-peer-meta">
              <div id="chatHeaderName" class="chat-peer-name">Conversation</div>
              <div id="chatHeaderStatus" class="chat-peer-status">Connecting...</div>
            </div>
          </button>

          <div class="chat-header-actions">
            <button type="button" id="headerVoiceCallBtn" class="icon-btn hidden" title="Voice Call">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </button>
            <button type="button" id="headerVideoCallBtn" class="icon-btn hidden" title="Video Call">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
            </button>
            <button type="button" id="headerCopyInviteBtn" class="icon-btn hidden" title="Share Group Invite Link">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            </button>
            <button type="button" id="headerSearchChatBtn" class="icon-btn" title="Search in Chat">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
            <button type="button" id="headerMenuBtn" class="icon-btn" title="Chat Menu &amp; Info">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="12" cy="19" r="1.3"/></svg>
            </button>
          </div>

          <div id="chatHeaderMenuPopover" class="dropdown-menu hidden">
            <button type="button" class="dropdown-item" data-cmenu="info">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
              <span>Contact / Business / Group Info</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="shared_media">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <span>Media, Links &amp; Docs</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="label_chat">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
              <span>Label Chat (CRM Tag)</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="schedule_msg">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span>Schedule Message</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="select">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              <span>Select Messages</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="mute">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
              <span>Mute / Unmute Notifications</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="lock">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <span>Lock / Unlock Chat</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="disappear">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><polyline points="12 6 12 12 15 15"/></svg>
              <span>Disappearing Messages</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="wallpaper">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 16l5-5 4 4 3-3 6 6"/></svg>
              <span>Chat Wallpaper</span>
            </button>
            <button type="button" class="dropdown-item" data-cmenu="export">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              <span>Export Chat (.txt)</span>
            </button>
            <div class="dropdown-divider"></div>
            <button type="button" class="dropdown-item" data-cmenu="clear" style="color:var(--danger);">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
              <span>Clear Chat</span>
            </button>
          </div>
        </header>

        <div id="chatSearchBar" class="chat-search-bar hidden">
          <input id="inChatSearchInput" class="form-input" type="search" placeholder="Search messages in this chat..." style="min-height:34px; padding:5px 10px;" />
          <span id="inChatSearchCount" style="font-size:0.75rem; color:var(--text-secondary); white-space:nowrap;"></span>
          <button type="button" id="closeChatSearchBtn" class="icon-btn" style="width:32px; height:32px;">×</button>
        </div>

        <div id="pinnedMessageBar" class="pinned-msg-bar hidden">
          <div style="min-width:0; flex:1; display:flex; align-items:center; gap:8px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--wa-emerald)" stroke-width="2"><path d="M12 17v5"/><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"/></svg>
            <span id="pinnedMsgText" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-weight:600;"></span>
          </div>
          <button type="button" id="unpinBannerBtn" class="icon-btn" style="width:28px; height:28px;" title="Unpin">×</button>
        </div>

        <div id="messagesFeed" class="messages-feed"></div>
        <button type="button" id="scrollToBottomBtn" class="scroll-bottom-fab hidden" title="Scroll to latest messages" aria-label="Scroll to bottom">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="6 9 12 15 18 9"/></svg>
        </button>

        <!-- Multi-Select Action Bar -->
        <div id="multiSelectBar" class="multi-select-bar hidden">
          <span id="multiSelectCount" style="font-weight:700; font-size:0.88rem;">0 selected</span>
          <div style="display:flex; gap:6px;">
            <button type="button" id="multiStarBtn" class="btn-secondary">Star</button>
            <button type="button" id="multiCopyBtn" class="btn-secondary">Copy</button>
            <button type="button" id="multiForwardBtn" class="btn-secondary">Forward</button>
            <button type="button" id="multiDeleteBtn" class="btn-secondary" style="color:var(--danger);">Delete</button>
            <button type="button" id="multiCancelBtn" class="btn-secondary">Cancel</button>
          </div>
        </div>

        <div id="blockedBanner" class="live-loc-bar hidden" style="background:rgba(234,0,56,0.1); color:var(--danger); justify-content:center; font-weight:600;"></div>

        <div id="liveLocationActiveBar" class="live-loc-bar hidden">
          <div style="display:flex; align-items:center; gap:8px;">
            <span class="live-pulse"></span>
            <span id="liveLocationBarText">Sharing live location...</span>
          </div>
          <button type="button" id="stopLiveLocationBtn" class="btn-secondary" style="min-height:30px; color:var(--danger);">Stop</button>
        </div>

        <div id="uploadProgressBar" class="upload-bar hidden">
          <div style="display:flex; justify-content:space-between; gap:8px;">
            <span id="uploadProgressLabel">Uploading media...</span>
            <span id="uploadProgressPct">0%</span>
          </div>
          <div class="progress-track"><div id="uploadProgressFill" class="progress-fill"></div></div>
        </div>

        <div id="replyPreviewBar" class="reply-preview-bar hidden">
          <div style="min-width:0; flex:1;">
            <div id="replyPreviewAuthor" style="font-weight:700; color:var(--wa-emerald);"></div>
            <div id="replyPreviewText" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:var(--text-secondary);"></div>
          </div>
          <button type="button" id="cancelReplyBtn" class="icon-btn" style="width:30px; height:30px;">×</button>
        </div>

        <div id="voiceRecordingBar" class="recording-bar hidden">
          <div style="display:flex; align-items:center; gap:8px; color:var(--danger); font-weight:700; font-size:0.88rem;">
            <span class="live-pulse" style="background:var(--danger);"></span>
            <span>Recording <span id="voiceRecordTimer">00:00</span></span>
          </div>
          <div style="display:flex; gap:8px;">
            <button type="button" id="pauseVoiceRecBtn" class="btn-secondary" style="min-height:34px;">Pause</button>
            <button type="button" id="cancelVoiceRecBtn" class="btn-secondary" style="min-height:34px; color:var(--danger);">Discard</button>
            <button type="button" id="sendVoiceRecBtn" class="btn-primary" style="width:auto; min-height:34px; padding:0 14px;">Send</button>
          </div>
        </div>

        <input id="chatImageInput" type="file" accept="image/*" class="hidden" />
        <input id="chatVideoInput" type="file" accept="video/*,.mp4,.webm,.mov,.mkv,.3gp" class="hidden" />
        <input id="chatDocInput" type="file" accept="*/*" class="hidden" />
        <input id="chatViewOnceInput" type="file" accept="image/*,video/*" class="hidden" />
        <input id="stickerUploadInput" type="file" accept="image/png,image/webp,image/jpeg" class="hidden" />

        <div id="mentionPopover" class="mention-popover hidden"></div>
        <div id="quickReplyPopover" class="mention-popover hidden"></div>

        <form id="messageComposerForm" class="composer">
          <div id="attachPopover" class="attach-menu hidden">
            <button type="button" class="attach-item" id="attachCatalogBtn">
              <span class="attach-dot" style="background:#008069;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a4 4 0 0 0-8 0v2"/></svg></span>
              <span>Catalog Item</span>
            </button>
            <button type="button" class="attach-item" id="attachInvoiceBtn">
              <span class="attach-dot" style="background:#059669;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg></span>
              <span>Invoice / Bill</span>
            </button>
            <button type="button" class="attach-item" id="attachQuickReplyBtn">
              <span class="attach-dot" style="background:#0D9488; font-weight:800; font-size:0.9rem;">/</span>
              <span>Quick Reply (/)</span>
            </button>
            <button type="button" class="attach-item" id="attachScheduleBtn">
              <span class="attach-dot" style="background:#7C3AED;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
              <span>Schedule Msg</span>
            </button>
            <button type="button" class="attach-item" id="attachPhotoBtn">
              <span class="attach-dot" style="background:#BF59CF;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span>
              <span>Photo</span>
            </button>
            <button type="button" class="attach-item" id="attachCameraBtn">
              <span class="attach-dot" style="background:#D946EF;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg></span>
              <span>Camera</span>
            </button>
            <button type="button" class="attach-item" id="attachVideoBtn">
              <span class="attach-dot" style="background:#EC407A;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg></span>
              <span>Video (Any Size)</span>
            </button>
            <button type="button" class="attach-item" id="attachDocBtn">
              <span class="attach-dot" style="background:#5157AE;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
              <span>Document / APK / File</span>
            </button>
            <button type="button" class="attach-item" id="attachPollBtn">
              <span class="attach-dot" style="background:#F59E0B;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span>
              <span>Poll</span>
            </button>
            <button type="button" class="attach-item" id="attachEventBtn">
              <span class="attach-dot" style="background:#6366F1;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
              <span>Event</span>
            </button>
            <button type="button" class="attach-item" id="attachViewOnceBtn">
              <span class="attach-dot" style="background:#00A884; font-weight:800; font-size:0.85rem;">1</span>
              <span>View Once</span>
            </button>
            <button type="button" class="attach-item" id="attachContactBtn">
              <span class="attach-dot" style="background:#0EA5E9;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
              <span>Contact</span>
            </button>
            <button type="button" class="attach-item" id="attachLocationBtn">
              <span class="attach-dot" style="background:#0F9D58;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
              <span>Location</span>
            </button>
            <button type="button" class="attach-item" id="attachLiveLocationBtn">
              <span class="attach-dot" style="background:#0284C7;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg></span>
              <span>Live Location</span>
            </button>
          </div>

          <div id="emojiPopover" class="emoji-popover hidden">
            <div class="emoji-tabs">
              <button type="button" id="emojiTabEmojis" class="emoji-tab-btn active">Emojis</button>
              <button type="button" id="emojiTabStickers" class="emoji-tab-btn">Stickers</button>
            </div>
            <div id="emojiPanelGrid" class="emoji-grid"></div>
          </div>

          <div class="composer-pill">
            <button type="button" id="toggleEmojiBtn" class="icon-btn" style="width:34px; height:34px;" title="Emojis &amp; Stickers">
              <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
            </button>
            <textarea id="messageInput" class="composer-input" rows="1" placeholder="Type a message"></textarea>
            <button type="button" id="toggleAttachBtn" class="icon-btn" style="width:34px; height:34px;" title="Attach">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            </button>
            <button type="button" id="composerCamBtn" class="icon-btn" style="width:34px; height:34px;" title="Camera">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </button>
          </div>

          <button type="button" id="voiceRecordBtn" class="send-fab" title="Voice Message">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
          </button>
          <button type="submit" id="sendMsgBtn" class="send-fab hidden" title="Send">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      </div>
    </main>
  </div>

  <!-- ==================== FLOATING CONTEXT MENU, MODALS & OVERLAYS ==================== -->
  <div id="msgContextMenu" class="msg-context-menu hidden"></div>

  <div id="genericModal" class="modal-backdrop hidden" role="dialog" aria-modal="true">
    <div class="modal-card">
      <div class="modal-head">
        <span id="genericModalTitle">Details</span>
        <button type="button" id="closeGenericModalBtn" class="icon-btn" style="width:32px; height:32px;">×</button>
      </div>
      <div id="genericModalBody" class="modal-body"></div>
    </div>
  </div>

  <div id="lightboxModal" class="modal-backdrop hidden">
    <div style="position:relative; max-width:94vw; max-height:92vh;">
      <button type="button" id="saveLightboxBtn" class="btn-secondary" style="position:absolute; top:10px; left:10px; min-height:34px; padding:0 12px; background:rgba(0,0,0,0.7); color:#fff; border-color:rgba(255,255,255,0.28); font-size:0.78rem;">Save</button>
      <button type="button" id="shareLightboxBtn" class="btn-secondary" style="position:absolute; top:10px; left:76px; min-height:34px; padding:0 12px; background:rgba(0,0,0,0.7); color:#fff; border-color:rgba(255,255,255,0.28); font-size:0.78rem;">Share</button>
      <button type="button" id="closeLightboxBtn" class="icon-btn" style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.65); color:#fff;">×</button>
      <img id="lightboxImg" src="" alt="Preview" style="max-width:94vw; max-height:90vh; border-radius:12px;" />
    </div>
  </div>

  <!-- Fullscreen Status Viewer -->
  <section id="statusViewer" class="status-viewer hidden">
    <div id="statusProgressBars" class="status-bars"></div>
    <header class="status-head">
      <div style="display:flex; align-items:center; gap:10px;">
        <div id="statusViewerAvatar" class="avatar avatar-sm">S</div>
        <div>
          <div id="statusViewerName" style="font-weight:700;"></div>
          <div id="statusViewerTime" style="font-size:0.75rem; opacity:0.78;"></div>
        </div>
      </div>
      <div style="display:flex; align-items:center; gap:6px;">
        <button type="button" id="statusPauseBtn" class="btn-secondary" style="min-height:34px; background:rgba(255,255,255,0.16); color:#fff; border-color:rgba(255,255,255,0.22); font-size:0.76rem; padding:0 10px;">Pause</button>
        <button type="button" id="deleteStatusBtn" class="btn-secondary hidden" style="min-height:34px; background:rgba(234,0,56,0.25); color:#fff; border-color:rgba(255,255,255,0.2);">Delete</button>
        <button type="button" id="closeStatusViewerBtn" class="icon-btn" style="color:#fff;">×</button>
      </div>
    </header>
    <div id="statusStage" class="status-stage"></div>
    <div class="status-nav-zones">
      <button type="button" id="statusPrevBtn" class="status-nav-btn" aria-label="Previous">‹</button>
      <button type="button" id="statusNextBtn" class="status-nav-btn" aria-label="Next">›</button>
    </div>
    <footer id="statusFooter" class="status-footer"></footer>
  </section>

  <!-- Floating In-Call Return Banner -->
  <div id="floatingCallBanner" class="floating-call-banner hidden">
    <span class="live-pulse" style="background:#6EE7B7;"></span>
    <span id="floatingCallText" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Call in progress</span>
    <button type="button" id="floatingCallReturnBtn" style="background:rgba(255,255,255,0.22); color:#fff; padding:4px 10px; border-radius:999px; font-size:0.75rem; font-weight:700;">Return</button>
    <button type="button" id="floatingCallEndBtn" style="background:#EA0038; color:#fff; padding:4px 10px; border-radius:999px; font-size:0.75rem; font-weight:700;">End</button>
  </div>

  <!-- Fullscreen Voice & Video Call Overlay -->
  <section id="callOverlay" class="call-overlay hidden" role="dialog" aria-modal="true" aria-label="Call screen">
    <div class="call-top">
      <div id="callTypeBadge" class="call-badge-pill">End-to-end encrypted</div>
      <h2 id="callPeerName" class="call-peer-title">Contact</h2>
      <div id="callPeerSub" class="call-peer-sub">@username</div>
      <div id="callStatusText" class="call-status-text">Calling...</div>
    </div>

    <div id="callMediaStage" class="call-media-stage">
      <audio id="remoteCallAudio" autoplay playsinline style="position:absolute;left:2px;top:2px;width:4px;height:4px;opacity:0.01;pointer-events:none;"></audio>
      <video id="remoteCallVideo" class="call-remote-video hidden" autoplay playsinline></video>
      <video id="localCallVideo" class="call-local-video hidden" autoplay muted playsinline></video>
        <div id="callVoiceStage" class="call-voice-stage">
        <div class="call-avatar-ring">
          <div id="callPeerAvatar" class="avatar" style="width:108px; height:108px; font-size:2.4rem;">C</div>
        </div>
        <div id="callVideoWaitHint" class="hidden" style="font-size:0.82rem; opacity:0.84; background:rgba(0,0,0,0.45); padding:5px 12px; border-radius:999px;">Waiting for camera...</div>
      </div>
    </div>

    <div class="call-controls">
      <div id="callIncomingActions" class="call-btn-row hidden">
        <div class="call-ctrl-wrap">
          <button type="button" id="declineCallBtn" class="call-ctrl-btn hangup" aria-label="Decline Call">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91"/><line x1="23" y1="1" x2="1" y2="23"/></svg>
          </button>
          <span>Decline</span>
        </div>
        <div class="call-ctrl-wrap">
          <button type="button" id="acceptCallBtn" class="call-ctrl-btn accept" aria-label="Accept Call">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </button>
          <span>Accept</span>
        </div>
      </div>

      <div id="callActiveActions" class="call-btn-row hidden">
        <div class="call-ctrl-wrap">
          <button type="button" id="toggleMicCallBtn" class="call-ctrl-btn" title="Mute Mic" aria-label="Mute Mic">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
          </button>
          <span id="toggleMicLabel">Mute</span>
        </div>
        <div id="toggleCamWrap" class="call-ctrl-wrap hidden">
          <button type="button" id="toggleCamCallBtn" class="call-ctrl-btn" title="Toggle Camera" aria-label="Toggle Camera">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
          </button>
          <span id="toggleCamLabel">Camera</span>
        </div>
        <div id="switchCamWrap" class="call-ctrl-wrap hidden">
          <button type="button" id="switchCamCallBtn" class="call-ctrl-btn" title="Flip Camera" aria-label="Flip Camera">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"/></svg>
          </button>
          <span>Flip</span>
        </div>
        <div id="toggleFitWrap" class="call-ctrl-wrap hidden">
          <button type="button" id="toggleVideoFitBtn" class="call-ctrl-btn" title="Fit / Fill Screen" aria-label="Fit Screen">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
          </button>
          <span id="toggleFitLabel">Fit</span>
        </div>
        <div class="call-ctrl-wrap">
          <button type="button" id="toggleSpeakerCallBtn" class="call-ctrl-btn" title="Speaker" aria-label="Speaker">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
          </button>
          <span>Speaker</span>
        </div>
        <div class="call-ctrl-wrap">
          <button type="button" id="inCallChatBtn" class="call-ctrl-btn" title="Message while on call" aria-label="Chat">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          </button>
          <span>Chat</span>
        </div>
        <div class="call-ctrl-wrap">
          <button type="button" id="endCallBtn" class="call-ctrl-btn hangup" title="End Call" aria-label="End Call">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91"/><line x1="23" y1="1" x2="1" y2="23"/></svg>
          </button>
          <span>End</span>
        </div>
      </div>
    </div>
  </section>

  <div id="toast" class="toast hidden" role="status" aria-live="polite"></div>

  <script type="module">
    const FIREBASE_SDK_BASE = "https://www.gstatic.com/firebasejs/10.14.1";
    let initializeApp;
    let getAuth, GoogleAuthProvider, signInWithPopup, signInWithRedirect, getRedirectResult,
      signInWithEmailAndPassword, createUserWithEmailAndPassword, sendPasswordResetEmail,
      updateProfile, onAuthStateChanged, signOut;
    let getDatabase, ref, set, get, push, update, remove, onValue, onDisconnect,
      runTransaction, serverTimestamp, query, limitToLast;
    let getStorage, storageRef, uploadBytesResumable, getDownloadURL;

    const firebaseConfig = {
      apiKey: "AIzaSyDPdaRnyQnGbzmqSfvAy7pCWHt2q-cX9xQ",
      authDomain: "chatting-app-5fc24.firebaseapp.com",
      databaseURL: "https://chatting-app-5fc24-default-rtdb.firebaseio.com",
      projectId: "chatting-app-5fc24",
      storageBucket: "chatting-app-5fc24.firebasestorage.app",
      messagingSenderId: "180248992868",
      appId: "1:180248992868:web:c61875bc5b6999b7a15371",
      measurementId: "G-ZQZWJ09WMM"
    };

    let app = null;
    let auth = null;
    let db = null;
    let storage = null;
    let firebaseReady = false;
    let firebaseAuthAttached = false;
    let firebaseInitPromise = null;

    async function initFirebaseSdk() {
      if (firebaseReady && app && auth && db) return true;
      if (firebaseInitPromise) return firebaseInitPromise;

      firebaseInitPromise = (async () => {
        try {
          const timeoutPromise = new Promise((_, reject) =>
            setTimeout(() => reject(new Error("Firebase SDK offline timeout")), 4500)
          );
          const [appMod, authMod, dbMod, stMod] = await Promise.race([
            Promise.all([
              import(`${FIREBASE_SDK_BASE}/firebase-app.js`),
              import(`${FIREBASE_SDK_BASE}/firebase-auth.js`),
              import(`${FIREBASE_SDK_BASE}/firebase-database.js`),
              import(`${FIREBASE_SDK_BASE}/firebase-storage.js`)
            ]),
            timeoutPromise
          ]);

          ({ initializeApp } = appMod);
          ({
            getAuth, GoogleAuthProvider, signInWithPopup, signInWithRedirect, getRedirectResult,
            signInWithEmailAndPassword, createUserWithEmailAndPassword, sendPasswordResetEmail,
            updateProfile, onAuthStateChanged, signOut
          } = authMod);
          ({
            getDatabase, ref, set, get, push, update, remove, onValue, onDisconnect,
            runTransaction, serverTimestamp, query, limitToLast
          } = dbMod);
          ({
            getStorage, ref: storageRef, uploadBytesResumable, getDownloadURL
          } = stMod);

          app = initializeApp(firebaseConfig);
          auth = getAuth(app);
          db = getDatabase(app);
          storage = getStorage(app);
          firebaseReady = true;
          attachFirebaseAuthListeners();
          if (state.user && state.profile && shellBootedForUid === state.user.uid) {
            attachFirebaseShellListeners();
          }
          return true;
        } catch (_) {
          firebaseReady = false;
          return false;
        } finally {
          firebaseInitPromise = null;
        }
      })();
      return firebaseInitPromise;
    }

    const OFFLINE_SNAP_KEY = "wc_offline_snapshot_v1";
    const PAGE_BOOT_TS = Date.now();
    let firebaseServerOffsetMs = 0;
    function serverNow() { return Date.now() + firebaseServerOffsetMs; }

    const state = {
      user: null,
      profile: null,
      isConnected: false,
      activeNav: "chats",
      chatFilter: "all",
      userChats: {},
      chatMetas: {},
      chatMetaUnsubs: {},
      cachedChatMessages: {},
      pendingAndroidUploads: {},
      friends: {},
      usersCache: {},
      presenceCache: {},
      presenceUnsubs: {},
      incomingRequests: {},
      statusesByUid: {},
      mutedStatusUids: {},
      channels: {},
      broadcastLists: {},
      communities: {},
      activeChatId: null,
      activeChatMessages: [],
      activeGroupData: null,
      activeChannelData: null,
      channelFilter: "all",
      msgUnsub: null,
      typingUnsub: null,
      groupUnsub: null,
      channelUnsub: null,
      replyTo: null,
      editingMsg: null,
      inChatSearchQuery: "",
      multiSelectMode: false,
      selectedMsgIds: new Set(),
      drafts: {},
      blockedUsers: {},
      starredMessages: {},
      statusPrivacy: { mode: "all", allowed: {} },
      wallpaper: localStorage.getItem("wc_wallpaper") || "default",
      customWallpaperUrl: localStorage.getItem("wc_custom_wp") || "",
      appLockPin: localStorage.getItem("wc_applock_pin") || "",
      appUnlocked: false,
      pendingInvite: null,
      pendingChannelInvite: null,
      pendingChatPeer: null,
      pendingCatalogPeer: null,
      pendingCallPeer: null,
      pendingAcceptCall: null,
      selectedLabelFilter: "",
      businessProfile: null,
      catalog: {},
      labels: {},
      businessAutomation: { greeting: { enabled: false, text: "Assalamu Alaikum! Thank you for contacting us. How can we help you today?", audience: "all" }, away: { enabled: false, text: "We are currently unavailable, but we will reply as soon as we return.", schedule: "always" } },
      quickReplies: {},
      peerAutomationCache: {},
      autoReplySent: {},
      cart: { sellerUid: null, items: {} },
      mediaRecorder: null,
      audioChunks: [],
      recTimer: null,
      recSeconds: 0,
      recPaused: false,
      liveWatchId: null,
      liveMsgRef: null,
      blobObjectUrls: {},
      blobPromises: {},
      blobProgress: {},
      blobListeners: {},
      blobAborts: {},
      blobPausedIds: new Set(),
      autoDownloadMedia: localStorage.getItem("wc_auto_download") !== "0",
      autoSaveGallery: localStorage.getItem("wc_auto_save_gallery") !== "0",
      savedMediaKeys: new Set((() => { try { return JSON.parse(localStorage.getItem("wc_saved_media_v1") || "[]"); } catch (_) { return []; } })()),
      sellerOrders: {},
      customerOrders: {},
      scheduledMessages: {},
      callLogs: {},
      callLogsFilter: "all",
      seenMissedCallAt: Number(localStorage.getItem("wc_seen_missed_at") || 0),
      dismissedCallIds: new Set(),
      call: {
        active: false, incoming: false, callId: null, peerUid: null,
        peerName: "", peerUsername: "", peerPhoto: "", isVideo: false,
        role: null, pc: null, localStream: null, remoteStream: null,
        micMuted: false, camOff: false, facingMode: "user", speakerOn: false, fitModeOverride: null,
        callUnsub: null, candUnsub: null, ringTimer: null, aliveTimer: null,
        durationTimer: null, connectedAt: 0, handledCands: new Set(), queuedRemoteCands: [], peerOfflineAtStart: false
      },
      soundEnabled: localStorage.getItem("wc_sound") !== "0",
      lastUnreadTotal: -1,
      schedulerTimer: null
    };

    const $ = (id) => document.getElementById(id);

    function escapeHtml(str) {
      return String(str || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
    }

    function formatRichText(raw) {
      let s = escapeHtml(raw);
      s = s.replace(/(https?:\/\/[^\s<]+)/gi, (u) => `<a href="${u}" target="_blank" rel="noopener noreferrer">${u}</a>`);
      s = s.replace(/`([^`\n]+)`/g, "<code>$1</code>");
      s = s.replace(/\*([^*\n]+)\*/g, "<strong>$1</strong>");
      s = s.replace(/(^|\s)_([^_\n]+)_/g, "$1<em>$2</em>");
      s = s.replace(/~([^~\n]+)~/g, "<del>$1</del>");
      s = s.replace(/(^|\s)(@[a-z0-9_]{3,24})/gi, `$1<span style="color:var(--wa-emerald); font-weight:600;">$2</span>`);
      return s;
    }

    function safeMediaUrl(url) {
      const s = String(url || "").trim();
      if (/^(https:\/\/|http:\/\/|blob:|data:(image|video|audio)\/)/i.test(s)) return s;
      return "";
    }

    function showToast(msg, duration = 3400) {
      const el = $("toast");
      el.textContent = msg;
      el.classList.remove("hidden");
      clearTimeout(showToast._t);
      showToast._t = setTimeout(() => el.classList.add("hidden"), duration);
    }

    function playIncomingChime() {
      if (!state.soundEnabled) return;
      try {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        const ctx = new AudioCtx();
        const now = ctx.currentTime;
        const g = ctx.createGain();
        g.gain.setValueAtTime(0.001, now);
        g.gain.exponentialRampToValueAtTime(0.08, now + 0.02);
        g.gain.exponentialRampToValueAtTime(0.001, now + 0.28);
        g.connect(ctx.destination);
        const o1 = ctx.createOscillator();
        o1.type = "sine";
        o1.frequency.setValueAtTime(660, now);
        o1.frequency.setValueAtTime(880, now + 0.09);
        o1.connect(g);
        o1.start(now);
        o1.stop(now + 0.28);
        setTimeout(() => ctx.close().catch(() => {}), 450);
      } catch (_) {}
    }

    function formatTime(ts) {
      if (!ts) return "";
      return new Date(Number(ts)).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    }

    function formatLastSeen(ts) {
      if (!ts) return "offline";
      const d = new Date(Number(ts));
      const sameDay = d.toDateString() === new Date().toDateString();
      return (sameDay ? "today at " : d.toLocaleDateString() + " ") + formatTime(ts);
    }

    function formatDateLabel(ts) {
      if (!ts) return "";
      const d = new Date(Number(ts));
      const today = new Date();
      const yest = new Date(Date.now() - 86400000);
      if (d.toDateString() === today.toDateString()) return "Today";
      if (d.toDateString() === yest.toDateString()) return "Yesterday";
      return d.toLocaleDateString([], { day: "numeric", month: "short", year: "numeric" });
    }

    function formatBytes(bytes) {
      const b = Number(bytes || 0);
      if (b < 1024) return b + " B";
      if (b < 1048576) return (b / 1024).toFixed(1) + " KB";
      return (b / 1048576).toFixed(2) + " MB";
    }

    const WALLPAPERS = {
      default: { label: "Classic WhatsApp Doodle", bg: "" },
      mint: { label: "Emerald Mist", bg: "linear-gradient(135deg, #D1FAE5 0%, #ECFDF5 100%)" },
      sky: { label: "Ocean Sky", bg: "linear-gradient(135deg, #DBEAFE 0%, #EFF6FF 100%)" },
      sand: { label: "Desert Sand", bg: "linear-gradient(135deg, #FEF3C7 0%, #FFFBEB 100%)" },
      rose: { label: "Soft Rose", bg: "linear-gradient(135deg, #FCE7F3 0%, #FDF2F8 100%)" },
      midnight: { label: "Midnight Slate", bg: "linear-gradient(135deg, #0F172A 0%, #1E293B 100%)" },
      custom: { label: "Custom Uploaded Photo", bg: "custom" }
    };

    function applyChatWallpaper(key = state.wallpaper) {
      state.wallpaper = key || "default";
      localStorage.setItem("wc_wallpaper", state.wallpaper);
      const pane = $("chatPaneMain");
      if (!pane) return;
      if (state.wallpaper === "custom" && state.customWallpaperUrl) {
        pane.style.backgroundImage = `url("${state.customWallpaperUrl}")`;
        pane.style.backgroundSize = "cover";
        pane.style.backgroundPosition = "center";
        return;
      }
      const wp = WALLPAPERS[state.wallpaper] || WALLPAPERS.default;
      pane.style.backgroundSize = "";
      pane.style.backgroundPosition = "";
      if (wp.bg && wp.bg !== "custom") {
        pane.style.backgroundImage = wp.bg;
      } else {
        pane.style.backgroundImage = "";
        pane.style.backgroundColor = "var(--bg-wallpaper)";
      }
    }

    function isPeerStrictlyOnline(p) {
      if (!p || p.online !== true) return false;
      const last = Number(p.lastSeen || 0);
      if (!last) return false;
      return (serverNow() - last) < 15000;
    }

    function renderAvatarInto(el, name, photoURL) {
      if (!el) return;
      const safeUrl = safeMediaUrl(photoURL);
      if (safeUrl) {
        el.innerHTML = `<img src="${escapeHtml(safeUrl)}" alt="${escapeHtml(name || "User")}" />`;
      } else {
        el.textContent = (String(name || "?").trim()[0] || "?").toUpperCase();
      }
    }

    function normalizeUsername(raw) {
      return String(raw || "").trim().replace(/^@+/, "").toLowerCase();
    }

    function isValidUsername(u) {
      return /^[a-z0-9_]{3,24}$/.test(u);
    }

    function getInviteLink(groupId, inviteCode) {
      const base = window.location.href.split("?")[0].split("#")[0];
      return `${base}?join=${encodeURIComponent(groupId)}&code=${encodeURIComponent(inviteCode || "")}`;
    }

    function getChannelInviteLink(chanId, inviteCode) {
      const base = window.location.href.split("?")[0].split("#")[0];
      return `${base}?channel=${encodeURIComponent(chanId)}&code=${encodeURIComponent(inviteCode || "")}`;
    }

    function captureInviteParams() {
      const params = new URLSearchParams(window.location.search);
      const joinId = (params.get("join") || "").trim();
      const chanId = (params.get("channel") || "").trim();
      const code = (params.get("code") || "").trim();
      const chatPeer = (params.get("chatpeer") || "").trim();
      const catalogPeer = (params.get("catalog") || "").trim();
      const callPeer = (params.get("callpeer") || "").trim();
      const callVideo = params.get("video") === "1";
      const prefill = (params.get("prefill") || "").trim();
      if (joinId) {
        const inv = { groupId: joinId, code };
        state.pendingInvite = inv;
        try { sessionStorage.setItem("wc_pending_invite", JSON.stringify(inv)); } catch (_) {}
      } else {
        try {
          const saved = sessionStorage.getItem("wc_pending_invite");
          if (saved) state.pendingInvite = JSON.parse(saved);
        } catch (_) {}
      }
      if (chanId) {
        const chInv = { chanId, code };
        state.pendingChannelInvite = chInv;
        try { sessionStorage.setItem("wc_pending_chan_invite", JSON.stringify(chInv)); } catch (_) {}
      } else {
        try {
          const savedCh = sessionStorage.getItem("wc_pending_chan_invite");
          if (savedCh) state.pendingChannelInvite = JSON.parse(savedCh);
        } catch (_) {}
      }
      if (chatPeer) state.pendingChatPeer = { uid: chatPeer, prefill };
      if (catalogPeer) state.pendingCatalogPeer = catalogPeer;
      if (callPeer) state.pendingCallPeer = { uid: callPeer, isVideo: callVideo };
      if (state.pendingInvite && state.pendingInvite.groupId) {
        const bannerText = "You have a Group Invite Link. Sign in to join the group automatically.";
        $("pendingInviteBanner").textContent = bannerText;
        $("pendingInviteBanner").classList.remove("hidden");
        $("pendingInviteBanner2").textContent = bannerText;
        $("pendingInviteBanner2").classList.remove("hidden");
      } else if (state.pendingChannelInvite && state.pendingChannelInvite.chanId) {
        const chBannerText = "You have a Channel Invite Link. Sign in to follow & open the Channel under Updates.";
        $("pendingInviteBanner").textContent = chBannerText;
        $("pendingInviteBanner").classList.remove("hidden");
        $("pendingInviteBanner2").textContent = chBannerText;
        $("pendingInviteBanner2").classList.remove("hidden");
      }
    }

    function openModal(title, htmlOrNode) {
      $("genericModalTitle").textContent = title;
      const body = $("genericModalBody");
      if (typeof htmlOrNode === "string") body.innerHTML = htmlOrNode;
      else { body.innerHTML = ""; body.appendChild(htmlOrNode); }
      $("genericModal").classList.remove("hidden");
      return body;
    }

    function closeModal() {
      $("genericModal").classList.add("hidden");
      $("genericModalBody").innerHTML = "";
    }

    function openRulesHelpModal(errorDetail = "") {
      const rtdbRules = JSON.stringify({ rules: { ".read": "auth != null", ".write": "auth != null" } }, null, 2);
      const storageRules = `rules_version = '2';\nservice firebase.storage {\n  match /b/{bucket}/o {\n    match /{allPaths=**} {\n      allow read, write: if request.auth != null;\n    }\n  }\n}`;
      const body = openModal("Firebase Rules & Setup (chatting-app-5fc24)", `
        ${errorDetail ? `<div class="auth-error" style="margin-top:0; margin-bottom:12px;">${escapeHtml(errorDetail)}</div>` : ""}
        <p style="font-size:0.84rem; line-height:1.55; margin-top:0;">
          Enable Realtime Database Rules and Authorized Domains in Firebase Console (<strong>chatting-app-5fc24</strong>):
        </p>
        <div class="form-label">1. Realtime Database Rules</div>
        <pre style="background:var(--bg-header); padding:10px; border-radius:8px; font-size:0.77rem; overflow:auto;">${escapeHtml(rtdbRules)}</pre>
        <div class="form-label">2. Storage Rules (Optional)</div>
        <pre style="background:var(--bg-header); padding:10px; border-radius:8px; font-size:0.77rem; overflow:auto;">${escapeHtml(storageRules)}</pre>
      `);
      const copyBtn = document.createElement("button");
      copyBtn.type = "button";
      copyBtn.className = "btn-primary";
      copyBtn.textContent = "Copy RTDB Rules";
      copyBtn.onclick = () => { navigator.clipboard?.writeText(rtdbRules); showToast("Realtime Database rules copied."); };
      body.appendChild(copyBtn);
    }

    /* ==================== INDEXEDDB + SINGLE-PART ANY-SIZE MEDIA ENGINE ==================== */
    function openIdb() {
      return new Promise((resolve) => {
        if (!window.indexedDB) return resolve(null);
        const req = indexedDB.open("WhatsChatMediaCache", 2);
        req.onupgradeneeded = () => {
          const idb = req.result;
          if (!idb.objectStoreNames.contains("blobs")) idb.createObjectStore("blobs");
          if (!idb.objectStoreNames.contains("kv")) idb.createObjectStore("kv");
        };
        req.onsuccess = () => resolve(req.result);
        req.onerror = () => resolve(null);
      });
    }

    async function idbSetKV(key, val) {
      try {
        const idb = await openIdb();
        if (!idb || !idb.objectStoreNames.contains("kv")) return;
        const tx = idb.transaction("kv", "readwrite");
        tx.objectStore("kv").put(val, key);
      } catch (_) {}
    }

    async function idbGetKV(key) {
      try {
        const idb = await openIdb();
        if (!idb || !idb.objectStoreNames.contains("kv")) return null;
        return await new Promise((resolve) => {
          const tx = idb.transaction("kv", "readonly");
          const req = tx.objectStore("kv").get(key);
          req.onsuccess = () => resolve(req.result ?? null);
          req.onerror = () => resolve(null);
        });
      } catch (_) { return null; }
    }

    let _offlineSaveTimer = null;
    function scheduleOfflineSnapshotSave() {
      if (!state.user?.uid || !state.profile) return;
      clearTimeout(_offlineSaveTimer);
      _offlineSaveTimer = setTimeout(() => {
        try {
          const snap = {
            uid: state.user.uid,
            userMeta: {
              uid: state.user.uid,
              email: state.user.email || state.profile.email || "",
              displayName: state.user.displayName || state.profile.displayName || "",
              photoURL: state.user.photoURL || state.profile.photoURL || ""
            },
            profile: state.profile,
            userChats: state.userChats || {},
            chatMetas: state.chatMetas || {},
            usersCache: state.usersCache || {},
            friends: state.friends || {},
            channels: state.channels || {},
            broadcastLists: state.broadcastLists || {},
            statusesByUid: state.statusesByUid || {},
            labels: state.labels || {},
            savedAt: Date.now()
          };
          const json = JSON.stringify(snap);
          try { localStorage.setItem(OFFLINE_SNAP_KEY, json); } catch (_) {}
          idbSetKV("offline_snapshot", snap);
        } catch (_) {}
      }, 450);
    }

    function clearOfflineSnapshot() {
      try { localStorage.removeItem(OFFLINE_SNAP_KEY); } catch (_) {}
      idbSetKV("offline_snapshot", null);
    }

    function applyOfflineSnapshotObject(snap) {
      if (!snap || !snap.uid || !snap.profile) return false;
      if (!state.user) {
        state.user = {
          uid: snap.uid,
          email: snap.userMeta?.email || snap.profile.email || "",
          displayName: snap.userMeta?.displayName || snap.profile.displayName || "",
          photoURL: snap.userMeta?.photoURL || snap.profile.photoURL || "",
          getIdToken: async () => ""
        };
      }
      if (!state.profile) state.profile = snap.profile;
      if (!Object.keys(state.userChats || {}).length && snap.userChats) state.userChats = snap.userChats;
      if (!Object.keys(state.chatMetas || {}).length && snap.chatMetas) state.chatMetas = snap.chatMetas;
      if (!Object.keys(state.usersCache || {}).length && snap.usersCache) state.usersCache = snap.usersCache;
      if (!Object.keys(state.friends || {}).length && snap.friends) state.friends = snap.friends;
      if (!Object.keys(state.channels || {}).length && snap.channels) state.channels = snap.channels;
      if (!Object.keys(state.broadcastLists || {}).length && snap.broadcastLists) state.broadcastLists = snap.broadcastLists;
      if (!Object.keys(state.statusesByUid || {}).length && snap.statusesByUid) state.statusesByUid = snap.statusesByUid;
      if (!Object.keys(state.labels || {}).length && snap.labels) state.labels = snap.labels;
      return true;
    }

    function restoreOfflineSnapshotSync() {
      try {
        const raw = localStorage.getItem(OFFLINE_SNAP_KEY);
        if (!raw) return false;
        const snap = JSON.parse(raw);
        return applyOfflineSnapshotObject(snap);
      } catch (_) { return false; }
    }

    async function cacheBlobLocally(key, blob) {
      if (!blob || Number(blob.size || 0) > 25 * 1024 * 1024) return;
      try {
        const idb = await openIdb();
        if (!idb) return;
        const tx = idb.transaction("blobs", "readwrite");
        tx.objectStore("blobs").put(blob, key);
      } catch (_) {}
    }

    async function getCachedBlobLocally(key) {
      try {
        const idb = await openIdb();
        if (!idb) return null;
        return await new Promise((resolve) => {
          const tx = idb.transaction("blobs", "readonly");
          const req = tx.objectStore("blobs").get(key);
          req.onsuccess = () => resolve(req.result || null);
          req.onerror = () => resolve(null);
        });
      } catch (_) { return null; }
    }

    function arrayBufferToBase64(buffer) {
      const bytes = new Uint8Array(buffer);
      let binary = "";
      const step = 0x8000;
      for (let i = 0; i < bytes.length; i += step) {
        binary += String.fromCharCode.apply(null, bytes.subarray(i, i + step));
      }
      return btoa(binary);
    }

    function base64ToUint8Array(b64) {
      const bin = atob(b64);
      const arr = new Uint8Array(bin.length);
      for (let i = 0; i < bin.length; i++) arr[i] = bin.charCodeAt(i);
      return arr;
    }

    function tryStorageUploadWithWatchdog(file, folderPath, onProgress) {
      return new Promise((resolve, reject) => {
        if (window.__wcStorageDisabled) {
          return reject(new Error("Storage unavailable — using RTDB stream."));
        }
        const cleanName = String(file.name || "media").replace(/[^a-zA-Z0-9._-]/g, "_");
        const sRef = storageRef(storage, `${folderPath}/${state.user.uid}/${Date.now()}_${cleanName}`);
        const task = uploadBytesResumable(sRef, file);
        let settled = false;
        let sawBytes = false;

        const stallTimer = setTimeout(() => {
          if (!settled && !sawBytes) {
            settled = true;
            window.__wcStorageDisabled = true;
            try { task.cancel(); } catch (_) {}
            reject(new Error("Storage unavailable — using RTDB stream."));
          }
        }, 1500);

        task.on(
          "state_changed",
          (snap) => {
            if (snap.bytesTransferred > 0) sawBytes = true;
            const pct = snap.totalBytes ? Math.round((snap.bytesTransferred / snap.totalBytes) * 100) : 0;
            onProgress(pct);
          },
          (err) => {
            clearTimeout(stallTimer);
            if (!settled) { settled = true; reject(err); }
          },
          async () => {
            clearTimeout(stallTimer);
            if (settled) return;
            settled = true;
            try {
              const url = await getDownloadURL(task.snapshot.ref);
              resolve(url);
            } catch (e) {
              reject(e);
            }
          }
        );
      });
    }

    async function uploadAsSingleRtdbBlob(file, onProgress, options = {}) {
      const CHUNK_SIZE = 131072;
      const totalChunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
      const blobId = push(ref(db, "mediaBlobsMeta")).key || `wc_${Date.now()}_${Math.random().toString(36).slice(2, 10)}`;
      const mimeType = file.type || "application/octet-stream";

      try { state.blobObjectUrls[blobId] = URL.createObjectURL(file); } catch (_) {}
      if (file.size <= 25 * 1024 * 1024) {
        cacheBlobLocally(blobId, file).catch(() => {});
      }

      let cachedToken = state.user && typeof state.user.getIdToken === "function"
        ? await state.user.getIdToken().catch(() => "")
        : "";
      let tokenFetchedAt = Date.now();
      const getAuthQuery = async (forceRefresh = false) => {
        if (!state.user || typeof state.user.getIdToken !== "function") return "";
        if (forceRefresh || !cachedToken || (Date.now() - tokenFetchedAt > 2400000)) {
          cachedToken = await state.user.getIdToken(forceRefresh).catch(() => cachedToken);
          tokenFetchedAt = Date.now();
        }
        return cachedToken ? `?auth=${encodeURIComponent(cachedToken)}` : "";
      };

      const rtdbRestPut = async (path, payload, timeoutMs = 9500) => {
        let lastErr = null;
        for (let attempt = 0; attempt < 4; attempt++) {
          const authQuery = await getAuthQuery(attempt > 0);
          const ctrl = typeof AbortController !== "undefined" ? new AbortController() : null;
          const timer = ctrl ? setTimeout(() => { try { ctrl.abort(); } catch (_) {} }, timeoutMs) : null;
          try {
            const resp = await fetch(`${firebaseConfig.databaseURL}/${path}.json${authQuery}`, {
              method: "PUT",
              headers: { "Content-Type": "application/json; charset=utf-8" },
              body: JSON.stringify(payload),
              signal: ctrl ? ctrl.signal : undefined
            });
            if (timer) clearTimeout(timer);
            if (resp.ok) return;
            if (resp.status === 401 || resp.status === 403) {
              await getAuthQuery(true);
            }
            lastErr = new Error(`HTTP ${resp.status}`);
          } catch (e) {
            if (timer) clearTimeout(timer);
            lastErr = e;
          }
          await new Promise((r) => setTimeout(r, 350 * (attempt + 1)));
        }
        await set(ref(db, path), payload);
      };

      const rtdbRestPatch = async (path, payload) => {
        try {
          const authQuery = await getAuthQuery(false);
          const ctrl = typeof AbortController !== "undefined" ? new AbortController() : null;
          const timer = ctrl ? setTimeout(() => { try { ctrl.abort(); } catch (_) {} }, 6000) : null;
          const resp = await fetch(`${firebaseConfig.databaseURL}/${path}.json${authQuery}`, {
            method: "PATCH",
            headers: { "Content-Type": "application/json; charset=utf-8" },
            body: JSON.stringify(payload),
            signal: ctrl ? ctrl.signal : undefined
          });
          if (timer) clearTimeout(timer);
          if (resp.ok) return;
        } catch (_) {}
        await update(ref(db, path), payload).catch(() => {});
      };

      const metaObj = {
        uid: state.user.uid,
        mimeType,
        fileName: file.name || "file",
        size: file.size,
        totalChunks,
        uploadedChunks: 0,
        streaming: totalChunks > 1,
        complete: false,
        createdAt: Date.now()
      };

      const uploadOneChunk = async (idx) => {
        const start = idx * CHUNK_SIZE;
        const end = Math.min(file.size, start + CHUNK_SIZE);
        const buf = await file.slice(start, end).arrayBuffer();
        const b64 = arrayBufferToBase64(buf);
        await rtdbRestPut(`mediaBlobs/${blobId}/chunks/${idx}`, b64, 10000);
      };

      onProgress(1);

      const metaPromise = rtdbRestPut(`mediaBlobs/${blobId}/meta`, metaObj, 8000);
      const chunk0Promise = uploadOneChunk(0);
      const initBothPromise = Promise.all([metaPromise, chunk0Promise]).then(() => "ok");

      if (totalChunks > 1 && typeof options.onEarlyDispatch === "function") {
        await Promise.race([
          initBothPromise.catch(() => "err"),
          new Promise((resolve) => setTimeout(() => resolve("deadline"), 3500))
        ]);
      } else {
        await initBothPromise;
      }

      let uploadedCount = 1;
      onProgress(totalChunks === 1 ? 100 : Math.max(2, Math.min(99, Math.round((1 / totalChunks) * 100))));

      if (totalChunks === 1) {
        await rtdbRestPatch(`mediaBlobs/${blobId}/meta`, {
          uploadedChunks: 1,
          complete: true
        }).catch(() => {});
        const result = { mediaUrl: "", mediaBlobId: blobId, mimeType, totalChunks };
        if (typeof options.onEarlyDispatch === "function") {
          await options.onEarlyDispatch(result);
        }
        return result;
      }

      rtdbRestPatch(`mediaBlobs/${blobId}/meta`, { uploadedChunks: 1 }).catch(() => {});

      window.__wcActiveStreamUploads = (window.__wcActiveStreamUploads || 0) + 1;
      if (!window.__wcBeforeUnloadHooked) {
        window.__wcBeforeUnloadHooked = true;
        window.addEventListener("beforeunload", (ev) => {
          if ((window.__wcActiveStreamUploads || 0) > 0) {
            ev.preventDefault();
            ev.returnValue = "";
          }
        });
      }

      let nextChunk = 1;
      let lastMetaSyncCount = 1;
      const workerCount = Math.min(6, totalChunks - 1);
      const remainingPromise = (async () => {
        await initBothPromise;
        await Promise.all(Array.from({ length: workerCount }, async () => {
          while (true) {
            const i = nextChunk++;
            if (i >= totalChunks) break;
            await uploadOneChunk(i);
            uploadedCount++;
            const pctNow = Math.max(2, Math.min(99, Math.round((uploadedCount / totalChunks) * 100)));
            onProgress(pctNow);
            if (uploadedCount - lastMetaSyncCount >= 6 || uploadedCount === totalChunks) {
              lastMetaSyncCount = uploadedCount;
              rtdbRestPatch(`mediaBlobs/${blobId}/meta`, { uploadedChunks: uploadedCount }).catch(() => {});
            }
          }
        }));
      })().then(async () => {
        await rtdbRestPatch(`mediaBlobs/${blobId}/meta`, {
          uploadedChunks: totalChunks,
          complete: true
        }).catch(() => {});
        onProgress(100);
        if (typeof options.onComplete === "function") {
          try { options.onComplete({ mediaUrl: "", mediaBlobId: blobId, mimeType, totalChunks }); } catch (_) {}
        }
      }).catch((err) => {
        if (typeof options.onError === "function") {
          try { options.onError(err); } catch (_) {}
        }
      }).finally(() => {
        window.__wcActiveStreamUploads = Math.max(0, (window.__wcActiveStreamUploads || 1) - 1);
      });

      const earlyResult = { mediaUrl: "", mediaBlobId: blobId, mimeType, totalChunks, backgroundPromise: remainingPromise };
      if (typeof options.onEarlyDispatch === "function") {
        await options.onEarlyDispatch(earlyResult);
        return earlyResult;
      }

      await remainingPromise;
      return { mediaUrl: "", mediaBlobId: blobId, mimeType, totalChunks };
    }

    function compressImageToBlob(file, maxWidth = 1280, quality = 0.84) {
      return new Promise((resolve) => {
        if (!file.type.startsWith("image/")) return resolve(file);
        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = () => {
          URL.revokeObjectURL(url);
          let w = img.width, h = img.height;
          if (w > maxWidth) { h = Math.round((h * maxWidth) / w); w = maxWidth; }
          const canvas = document.createElement("canvas");
          canvas.width = w; canvas.height = h;
          canvas.getContext("2d").drawImage(img, 0, 0, w, h);
          canvas.toBlob((blob) => resolve(blob || file), "image/jpeg", quality);
        };
        img.onerror = () => { URL.revokeObjectURL(url); resolve(file); };
        img.src = url;
      });
    }

    async function uploadAnySizeMediaReal(rawFile, folderPath, onProgress, options = {}) {
      let fileToUpload = rawFile;
      if (rawFile.type.startsWith("image/") && !options.hd) {
        fileToUpload = await compressImageToBlob(rawFile, options.maxWidth || 1280, 0.84);
      }
      if (options.useRtdbStream || typeof options.onEarlyDispatch === "function") {
        return await uploadAsSingleRtdbBlob(fileToUpload, onProgress, options);
      }
      try {
        const cdnUrl = await tryStorageUploadWithWatchdog(fileToUpload, folderPath, onProgress);
        return { mediaUrl: cdnUrl, mediaBlobId: "", mimeType: fileToUpload.type || rawFile.type };
      } catch (_) {
        return await uploadAsSingleRtdbBlob(fileToUpload, onProgress, options);
      }
    }

    function subscribeBlobState(blobId, listener) {
      if (!blobId || typeof listener !== "function") return () => {};
      state.blobListeners[blobId] = state.blobListeners[blobId] || new Set();
      state.blobListeners[blobId].add(listener);
      if (state.blobProgress[blobId]) {
        try { listener(state.blobProgress[blobId]); } catch (_) {}
      }
      return () => { state.blobListeners[blobId]?.delete(listener); };
    }

    function emitBlobState(blobId, info) {
      state.blobProgress[blobId] = info;
      const setListeners = state.blobListeners[blobId];
      if (!setListeners) return;
      setListeners.forEach((fn) => {
        try { fn(info); } catch (_) {}
      });
    }

    function formatEta(sec) {
      if (sec == null || !Number.isFinite(sec) || sec <= 0) return "";
      if (sec < 60) return `${Math.ceil(sec)}s left`;
      const m = Math.floor(sec / 60);
      const s = Math.round(sec % 60);
      return `${m}m ${s}s left`;
    }

    function cancelMediaBlobLoad(blobId) {
      if (!blobId) return;
      state.blobPausedIds.add(blobId);
      const entry = state.blobAborts?.[blobId];
      if (entry) {
        entry.aborted = true;
        try {
          entry.controllers.forEach((ctrl) => { try { ctrl.abort(); } catch (_) {} });
          entry.controllers.clear();
        } catch (_) {}
      }
      delete state.blobPromises[blobId];
      emitBlobState(blobId, { canceled: true, loaded: 0, total: 0, pct: 0, etaSec: null, fullUrl: "" });
    }

    async function resolvePlayableMediaUrl(item, options = {}) {
      if (!item) return "";
      const direct = safeMediaUrl(item.mediaUrl);
      if (direct) {
        if (state.blobObjectUrls[direct]) return state.blobObjectUrls[direct];
        const cachedDirect = await getCachedBlobLocally("url_" + direct);
        if (cachedDirect) {
          const u = URL.createObjectURL(cachedDirect);
          state.blobObjectUrls[direct] = u;
          return u;
        }
        if (navigator.onLine) {
          fetch(direct).then((r) => (r.ok ? r.blob() : null)).then((b) => {
            if (b && b.size > 0) cacheBlobLocally("url_" + direct, b);
          }).catch(() => {});
        }
        return direct;
      }
      const blobId = item.mediaBlobId;
      if (!blobId) return "";
      if (state.blobObjectUrls[blobId]) return state.blobObjectUrls[blobId];
      if (!options.force && state.blobPausedIds.has(blobId)) return "";
      if (options.force) state.blobPausedIds.delete(blobId);
      if (state.blobPromises[blobId]) return await state.blobPromises[blobId];

      const abortEntry = { aborted: false, controllers: new Set() };
      state.blobAborts[blobId] = abortEntry;

      state.blobPromises[blobId] = (async () => {
        const cached = await getCachedBlobLocally(blobId);
        if (cached) {
          const u = URL.createObjectURL(cached);
          state.blobObjectUrls[blobId] = u;
          emitBlobState(blobId, { loaded: 1, total: 1, pct: 100, loadedBytes: cached.size, totalBytes: cached.size, etaSec: null, canceled: false, fullUrl: u });
          return u;
        }
        if (!firebaseReady || !db || !navigator.onLine || abortEntry.aborted) return "";
        let meta = {};
        try {
          const metaSnap = await get(ref(db, `mediaBlobs/${blobId}/meta`));
          if (metaSnap.exists()) {
            meta = metaSnap.val() || {};
          } else {
            meta = await new Promise((resolve) => {
              let settled = false;
              let unsubInit = null;
              const finish = (val) => {
                if (settled) return;
                settled = true;
                clearTimeout(timer);
                if (typeof unsubInit === "function") unsubInit();
                resolve(val || {});
              };
              const timer = setTimeout(() => finish({}), 6500);
              unsubInit = onValue(ref(db, `mediaBlobs/${blobId}/meta`), (s) => {
                if (s.exists()) finish(s.val() || {});
              });
            });
          }
        } catch (_) {
          return "";
        }
        if (abortEntry.aborted) return "";
        const total = Number(meta.totalChunks || item.totalChunks || 0);
        const totalBytes = Number(meta.size || item.fileSize || (total * 131072));
        const mime = meta.mimeType || item.mimeType || "application/octet-stream";
        if (!total) return "";

        let blobComplete = (meta && Number(meta.totalChunks || 0) > 0)
          ? (!meta.streaming || meta.complete === true)
          : false;
        let knownUploaded = Number(meta.uploadedChunks || (blobComplete ? total : 1));
        const metaWakeWaiters = new Set();
        let unsubMeta = null;
        const notifyMetaWaiters = () => {
          metaWakeWaiters.forEach((fn) => { try { fn(); } catch (_) {} });
          metaWakeWaiters.clear();
        };
        if (!blobComplete) {
          unsubMeta = onValue(ref(db, `mediaBlobs/${blobId}/meta`), (snap) => {
            if (!snap.exists()) return;
            const v = snap.val() || {};
            if (Number(v.totalChunks || 0) > 0 && (!v.streaming || v.complete === true)) {
              blobComplete = true;
            }
            const u = Number(v.uploadedChunks || 0);
            if (u > knownUploaded) knownUploaded = u;
            notifyMetaWaiters();
          });
        }

        const waitForChunkSignal = (ms = 800) => new Promise((resolve) => {
          let done = false;
          const finish = () => {
            if (done) return;
            done = true;
            clearTimeout(t);
            metaWakeWaiters.delete(finish);
            resolve();
          };
          const t = setTimeout(finish, ms);
          metaWakeWaiters.add(finish);
        });

        const arrays = new Array(total);
        const idToken = state.user ? await state.user.getIdToken().catch(() => "") : "";
        const authQuery = idToken ? `?auth=${encodeURIComponent(idToken)}` : "";

        const tryFetchChunkOnce = async (idx) => {
          if (abortEntry.aborted) throw new DOMException("Canceled", "AbortError");
          const ctrl = typeof AbortController !== "undefined" ? new AbortController() : null;
          if (ctrl) abortEntry.controllers.add(ctrl);
          try {
            const resp = await fetch(`${firebaseConfig.databaseURL}/mediaBlobs/${blobId}/chunks/${idx}.json${authQuery}`, {
              signal: ctrl ? ctrl.signal : undefined
            });
            if (resp.ok) {
              const b64 = await resp.json();
              if (typeof b64 === "string" && b64.length > 0) {
                return base64ToUint8Array(b64);
              }
              return null;
            }
          } catch (e) {
            if (abortEntry.aborted || e?.name === "AbortError") throw e;
          } finally {
            if (ctrl) abortEntry.controllers.delete(ctrl);
          }
          if (abortEntry.aborted) throw new DOMException("Canceled", "AbortError");
          try {
            const s = await get(ref(db, `mediaBlobs/${blobId}/chunks/${idx}`));
            if (s.exists() && typeof s.val() === "string" && s.val().length > 0) {
              return base64ToUint8Array(s.val());
            }
          } catch (_) {}
          return null;
        };

        const fetchChunkBytes = async (idx) => {
          const startedWait = Date.now();
          let completeRetries = 0;
          while (true) {
            if (abortEntry.aborted) throw new DOMException("Canceled", "AbortError");
            if (!blobComplete && idx >= knownUploaded && Date.now() - startedWait < 3600_000) {
              await waitForChunkSignal(900);
            }
            if (abortEntry.aborted) throw new DOMException("Canceled", "AbortError");
            const bytes = await tryFetchChunkOnce(idx);
            if (bytes !== null) return bytes;
            if (blobComplete) {
              completeRetries++;
              if (completeRetries >= 3) return new Uint8Array(0);
              await new Promise((r) => setTimeout(r, 350 * completeRetries));
              continue;
            }
            if (Date.now() - startedWait > 3600_000) {
              return new Uint8Array(0);
            }
            await waitForChunkSignal(700);
          }
        };

        let nextIdx = 0;
        let loaded = 0;
        const startedAt = Date.now();
        emitBlobState(blobId, { loaded: 0, total, pct: 0, loadedBytes: 0, totalBytes, etaSec: null, canceled: false, fullUrl: "" });

        const workerCount = blobComplete ? Math.min(12, total) : Math.min(6, total);
        try {
          await Promise.all(Array.from({ length: workerCount }, async () => {
            while (true) {
              if (abortEntry.aborted) throw new DOMException("Canceled", "AbortError");
              const idx = nextIdx++;
              if (idx >= total) break;
              arrays[idx] = await fetchChunkBytes(idx);
              loaded++;
              const elapsedSec = (Date.now() - startedAt) / 1000;
              const etaSec = (loaded >= 2 && elapsedSec > 0.35 && loaded < total)
                ? Math.max(1, Math.ceil((total - loaded) * (elapsedSec / loaded)))
                : null;
              emitBlobState(blobId, {
                loaded,
                total,
                pct: Math.min(99, Math.round((loaded / total) * 100)),
                loadedBytes: Math.min(totalBytes, loaded * 131072),
                totalBytes,
                etaSec,
                canceled: false,
                fullUrl: ""
              });
            }
          }));
        } catch (err) {
          if (abortEntry.aborted || err?.name === "AbortError") {
            return "";
          }
          throw err;
        } finally {
          if (typeof unsubMeta === "function") unsubMeta();
          notifyMetaWaiters();
        }

        if (abortEntry.aborted) return "";
        const fullBlob = new Blob(arrays, { type: mime });
        await cacheBlobLocally(blobId, fullBlob);
        const objUrl = URL.createObjectURL(fullBlob);
        state.blobObjectUrls[blobId] = objUrl;
        emitBlobState(blobId, { loaded: total, total, pct: 100, loadedBytes: fullBlob.size, totalBytes: fullBlob.size, etaSec: 0, canceled: false, fullUrl: objUrl });
        return objUrl;
      })();

      try {
        return await state.blobPromises[blobId];
      } finally {
        delete state.blobPromises[blobId];
        delete state.blobAborts[blobId];
      }
    }

    /* ==================== THEME & APP LOCK ==================== */
    function initTheme() {
      document.documentElement.setAttribute("data-theme", localStorage.getItem("wc_theme") || "dark");
      applyChatWallpaper(state.wallpaper);
    }
    $("themeToggleBtn").addEventListener("click", () => {
      const cur = document.documentElement.getAttribute("data-theme") === "dark" ? "light" : "dark";
      document.documentElement.setAttribute("data-theme", cur);
      localStorage.setItem("wc_theme", cur);
      applyChatWallpaper(state.wallpaper);
    });

    function checkAppLockGate() {
      if (state.appLockPin && !state.appUnlocked) {
        $("appLockOverlay").classList.remove("hidden");
        $("appLockPinInput").value = "";
        $("appLockError").classList.add("hidden");
        return false;
      }
      $("appLockOverlay").classList.add("hidden");
      return true;
    }

    $("appLockUnlockBtn").addEventListener("click", () => {
      const entered = $("appLockPinInput").value.trim();
      if (entered === state.appLockPin) {
        state.appUnlocked = true;
        $("appLockOverlay").classList.add("hidden");
      } else {
        $("appLockError").textContent = "Incorrect PIN. Please try again.";
        $("appLockError").classList.remove("hidden");
      }
    });

    /* ==================== AUTHENTICATION & PASSWORD RESET ==================== */
    let authMode = "login";
    $("authTabLogin").addEventListener("click", () => {
      authMode = "login";
      $("authTabLogin").classList.add("active");
      $("authTabSignup").classList.remove("active");
      $("authNameWrap").classList.add("hidden");
      $("emailAuthSubmitBtn").textContent = "Sign In";
    });
    $("authTabSignup").addEventListener("click", () => {
      authMode = "signup";
      $("authTabSignup").classList.add("active");
      $("authTabLogin").classList.remove("active");
      $("authNameWrap").classList.remove("hidden");
      $("emailAuthSubmitBtn").textContent = "Create Account";
    });

    $("forgotPasswordBtn").addEventListener("click", async () => {
      const email = $("authEmail").value.trim();
      const box = $("authErrorBox");
      if (!email) {
        box.textContent = "Enter your email above first, then click Forgot Password.";
        box.classList.remove("hidden");
        return;
      }
      if (!(await initFirebaseSdk()) || !auth) {
        box.textContent = "No internet connection. Please connect to reset password.";
        box.classList.remove("hidden");
        return;
      }
      try {
        await sendPasswordResetEmail(auth, email);
        box.classList.add("hidden");
        showToast("Password reset link sent to " + email);
      } catch (err) {
        box.textContent = err.message;
        box.classList.remove("hidden");
      }
    });

    $("googleSignInBtn").addEventListener("click", async () => {
      const box = $("authErrorBox");
      box.classList.add("hidden");
      if (!(await initFirebaseSdk()) || !auth) {
        box.textContent = "No internet connection. Please connect to sign in.";
        box.classList.remove("hidden");
        return;
      }
      const provider = new GoogleAuthProvider();
      try {
        await signInWithPopup(auth, provider);
      } catch (err) {
        if (err.code === "auth/popup-blocked" || err.code === "auth/cancelled-popup-request") {
          try { await signInWithRedirect(auth, provider); } catch (e2) {
            box.textContent = e2.message; box.classList.remove("hidden");
          }
        } else {
          box.textContent = err.message || "Google Sign-In failed.";
          box.classList.remove("hidden");
        }
      }
    });

    $("emailAuthForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const box = $("authErrorBox");
      box.classList.add("hidden");
      if (!(await initFirebaseSdk()) || !auth) {
        box.textContent = "No internet connection. Please connect to sign in.";
        box.classList.remove("hidden");
        return;
      }
      const email = $("authEmail").value.trim();
      const pass = $("authPassword").value;
      const name = $("authDisplayName").value.trim();
      const btn = $("emailAuthSubmitBtn");
      btn.disabled = true;
      try {
        if (authMode === "signup") {
          const cred = await createUserWithEmailAndPassword(auth, email, pass);
          if (name) await updateProfile(cred.user, { displayName: name });
        } else {
          await signInWithEmailAndPassword(auth, email, pass);
        }
      } catch (err) {
        box.textContent = err.message || "Authentication failed.";
        box.classList.remove("hidden");
      } finally {
        btn.disabled = false;
      }
    });

    let authRefreshTimer = null;
    async function syncAndroidAuthSession(user) {
      if (!user || !window.AndroidBridge?.syncAuthSession || typeof user.getIdToken !== "function") return;
      try {
        const token = await user.getIdToken();
        window.AndroidBridge.syncAuthSession(user.uid, token || "", user.refreshToken || "");
      } catch (_) {}
    }

    function attachFirebaseAuthListeners() {
      if (firebaseAuthAttached || !firebaseReady || !auth) return;
      firebaseAuthAttached = true;

      getRedirectResult(auth).catch(() => {});

      onAuthStateChanged(auth, async (user) => {
        if (!user) {
          if (!navigator.onLine && restoreOfflineSnapshotSync() && state.user && state.profile) {
            await enterAppShell();
            return;
          }
          state.user = null;
          state.profile = null;
          clearOfflineSnapshot();
          if (authRefreshTimer) { clearInterval(authRefreshTimer); authRefreshTimer = null; }
          try { window.AndroidBridge?.clearAuthSession?.(); } catch (_) {}
          $("authScreen").classList.remove("hidden");
          $("usernameSetupScreen").classList.add("hidden");
          $("appShell").classList.add("hidden");
          return;
        }
        state.user = user;
        $("authScreen").classList.add("hidden");
        syncAndroidAuthSession(user);
        if (authRefreshTimer) clearInterval(authRefreshTimer);
        authRefreshTimer = setInterval(() => { if (state.user) syncAndroidAuthSession(state.user); }, 40 * 60_000);

        const hadCachedProfile = Boolean(state.profile && state.profile.uid === user.uid && state.profile.username);
        if (!hadCachedProfile) {
          try {
            const raw = localStorage.getItem(OFFLINE_SNAP_KEY);
            if (raw) {
              const snap = JSON.parse(raw);
              if (snap?.uid === user.uid && snap?.profile?.username) {
                applyOfflineSnapshotObject(snap);
              }
            }
          } catch (_) {}
        }

        const hasCachedNow = Boolean(state.profile && state.profile.uid === user.uid && state.profile.username);
        if (hasCachedNow) {
          await enterAppShell();
          if (navigator.onLine) {
            get(ref(db, `users/${user.uid}`)).then((snap) => {
              if (snap.exists() && snap.val().username) {
                state.profile = snap.val();
                renderAvatarInto($("railMyAvatar"), state.profile.displayName, state.profile.photoURL);
                scheduleOfflineSnapshotSave();
              }
            }).catch(() => {});
          }
          return;
        }

        try {
          const snap = await get(ref(db, `users/${user.uid}`));
          if (snap.exists() && snap.val().username) {
            state.profile = snap.val();
            scheduleOfflineSnapshotSave();
            await enterAppShell();
          } else {
            $("setupDisplayName").value = user.displayName || (user.email ? user.email.split("@")[0] : "");
            $("usernameSetupScreen").classList.remove("hidden");
          }
        } catch (err) {
          if (state.profile && state.profile.username) {
            await enterAppShell();
          } else {
            showToast("Firebase DB error: " + (err.message || err.code), 5500);
            if (String(err.message || err.code).toLowerCase().includes("permission")) openRulesHelpModal(err.message);
          }
        }
      });
    }

    $("usernameSetupForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      if (!firebaseReady || !db) return showToast("Connect to internet to save profile.");
      const errBox = $("usernameErrorBox");
      errBox.classList.add("hidden");
      const displayName = $("setupDisplayName").value.trim();
      const username = normalizeUsername($("setupUsername").value);
      const bio = $("setupBio").value.trim() || "Hey there! I am using WhatsChat.";
      if (!isValidUsername(username)) {
        errBox.textContent = "Username must be 3-24 characters using a-z, 0-9, or _.";
        errBox.classList.remove("hidden");
        return;
      }
      const btn = $("saveUsernameBtn");
      btn.disabled = true;
      try {
        const tx = await runTransaction(ref(db, `usernames/${username}`), (cur) => {
          if (cur === null || cur === state.user.uid) return state.user.uid;
          return undefined;
        });
        if (!tx.committed) {
          errBox.textContent = `@${username} is already taken. Try another handle.`;
          errBox.classList.remove("hidden");
          btn.disabled = false;
          return;
        }
        const profileObj = {
          uid: state.user.uid,
          username,
          displayName: displayName || username,
          bio,
          photoURL: state.user.photoURL || "",
          email: state.user.email || "",
          createdAt: Date.now()
        };
        await set(ref(db, `users/${state.user.uid}`), profileObj);
        state.profile = profileObj;
        scheduleOfflineSnapshotSave();
        $("usernameSetupScreen").classList.add("hidden");
        await enterAppShell();
      } catch (err) {
        errBox.textContent = err.message || "Could not save profile.";
        errBox.classList.remove("hidden");
      } finally {
        btn.disabled = false;
      }
    });

    /* ==================== SHELL, PRESENCE & REAL-TIME LISTENERS ==================== */
    let shellBootedForUid = null;
    let listenersAttachedForUid = null;

    function attachFirebaseShellListeners() {
      if (!firebaseReady || !db || !state.user?.uid) return;
      if (listenersAttachedForUid === state.user.uid) return;
      listenersAttachedForUid = state.user.uid;
      startPresenceEngine();
      startUserListeners();
      startIncomingCallListener();
    }

    async function enterAppShell() {
      $("authScreen").classList.add("hidden");
      $("usernameSetupScreen").classList.add("hidden");
      $("appShell").classList.remove("hidden");
      if (state.profile) {
        renderAvatarInto($("railMyAvatar"), state.profile.displayName, state.profile.photoURL);
      }
      checkAppLockGate();

      const pill = $("myConnectionPill");
      if (pill && !state.isConnected) {
        pill.classList.add("offline");
        const sp = pill.querySelector("span:last-child");
        if (sp) sp.textContent = "Offline";
      }

      renderChatList();
      renderChannelsList();
      renderStatuses();
      renderCallLogs();
      renderRequestsList();
      renderCommunities();
      renderBusinessHub();

      if (shellBootedForUid !== state.user.uid) {
        shellBootedForUid = state.user.uid;
      }
      if (firebaseReady && db) {
        attachFirebaseShellListeners();
      }

      if (state.pendingInvite && state.pendingInvite.groupId) {
        const inv = state.pendingInvite;
        state.pendingInvite = null;
        try { sessionStorage.removeItem("wc_pending_invite"); } catch (_) {}
        try { history.replaceState(null, "", window.location.pathname); } catch (_) {}
        await joinGroupByInvite(inv.groupId, inv.code);
      }

      if (state.pendingChannelInvite && state.pendingChannelInvite.chanId) {
        const chInv = state.pendingChannelInvite;
        state.pendingChannelInvite = null;
        try { sessionStorage.removeItem("wc_pending_chan_invite"); } catch (_) {}
        try { history.replaceState(null, "", window.location.pathname); } catch (_) {}
        await followChannelByInvite(chInv.chanId, chInv.code);
      }

      if (state.pendingChatPeer) {
        const { uid: tUid, prefill } = state.pendingChatPeer;
        state.pendingChatPeer = null;
        try { history.replaceState(null, "", window.location.pathname); } catch (_) {}
        if (tUid && tUid !== state.user.uid) {
          await ensureOrStartDirectChatWith(tUid, prefill);
        }
      }

      if (state.pendingCatalogPeer) {
        const cUid = state.pendingCatalogPeer;
        state.pendingCatalogPeer = null;
        try { history.replaceState(null, "", window.location.pathname); } catch (_) {}
        openStorefrontCatalogModal(cUid);
      }

      if (state.pendingCallPeer) {
        const { uid: cPeerUid, isVideo: cVid } = state.pendingCallPeer;
        state.pendingCallPeer = null;
        try { history.replaceState(null, "", window.location.pathname); } catch (_) {}
        if (cPeerUid && cPeerUid !== state.user.uid) {
          await ensureOrStartDirectChatWith(cPeerUid);
          setTimeout(() => initiateCallWithPeer(cPeerUid, cVid), 300);
        }
      }

      try {
        const notifChatId = _queuedAndroidOpenChatId || window.AndroidBridge?.consumePendingOpenChatId?.();
        _queuedAndroidOpenChatId = "";
        if (notifChatId) {
          switchNav("chats");
          openChat(notifChatId);
        }
        const extShareJson = _queuedAndroidExternalShare || window.AndroidBridge?.consumePendingExternalShare?.();
        _queuedAndroidExternalShare = "";
        if (extShareJson) {
          setTimeout(() => handleExternalSharePayload(extShareJson), 350);
        }
        const callActionJson = _queuedAndroidCallAction || window.AndroidBridge?.consumePendingCallAction?.();
        _queuedAndroidCallAction = "";
        if (callActionJson) {
          setTimeout(() => handleAndroidCallAction(callActionJson), 120);
        }
      } catch (_) {}
    }

    let _queuedAndroidOpenChatId = "";
    let _queuedAndroidExternalShare = "";
    let _queuedAndroidCallAction = "";

    window.__onAndroidOpenChatNotification = (chatId) => {
      if (!chatId) return "empty";
      if (state.user && $("appShell") && !$("appShell").classList.contains("hidden")) {
        switchNav("chats");
        openChat(chatId);
        return "consumed";
      }
      _queuedAndroidOpenChatId = chatId;
      return "queued";
    };
    window.__onAndroidExternalShare = (jsonStr) => {
      if (!jsonStr) return "empty";
      if (state.user && $("appShell") && !$("appShell").classList.contains("hidden")) {
        handleExternalSharePayload(jsonStr);
        return "consumed";
      }
      _queuedAndroidExternalShare = jsonStr;
      return "queued";
    };
    window.__onAndroidCallAction = (jsonStr) => {
      if (!jsonStr) return "empty";
      if (state.user && firebaseReady && db && $("appShell") && !$("appShell").classList.contains("hidden")) {
        handleAndroidCallAction(jsonStr);
        return "consumed";
      }
      _queuedAndroidCallAction = jsonStr;
      return "queued";
    };

    async function handleExternalSharePayload(jsonStr) {
      let payload = null;
      try { payload = typeof jsonStr === "string" ? JSON.parse(jsonStr) : jsonStr; } catch (_) { return; }
      if (!payload || !state.user) return;
      const files = Array.isArray(payload.files) ? payload.files : [];
      const sharedText = String(payload.text || "").trim();
      if (!files.length && !sharedText) return;

      const myUid = state.user.uid;
      const missingUids = new Set();
      Object.entries(state.userChats || {}).forEach(([, uc]) => {
        if (uc?.peerUid && !state.usersCache[uc.peerUid]) missingUids.add(uc.peerUid);
      });
      Object.keys(state.friends || {}).forEach((fUid) => {
        if (fUid && !state.usersCache[fUid]) missingUids.add(fUid);
      });
      if (missingUids.size) {
        await Promise.all(Array.from(missingUids).slice(0, 40).map((u) => ensureUserCached(u).catch(() => null)));
      }

      const dmMap = new Map();
      const groupList = [];
      const channelMap = new Map();

      Object.entries(state.userChats || {}).forEach(([cid, uc]) => {
        if (!uc) return;
        const meta = state.chatMetas[cid] || {};
        const type = uc.type || meta.type || (cid.startsWith("ch_") ? "channel" : cid.startsWith("dm_") ? "dm" : "dm");
        if (type === "dm") {
          const peer = uc.peerUid ? state.usersCache[uc.peerUid] : null;
          const name = peer?.displayName || uc.title || "Friend";
          const sub = peer?.username ? `@${peer.username}` : "Chat Contact";
          dmMap.set(cid, { cid, type: "dm", peerUid: uc.peerUid || "", name, sub, photo: peer?.photoData || "", updatedAt: uc.updatedAt || 0, needsCreate: false });
        } else if (type === "group" || type === "community") {
          const name = meta.title || uc.title || (type === "community" ? "Community" : "Group");
          const sub = type === "community" ? "Community" : "Group";
          groupList.push({ cid, type, name, sub, photo: meta.avatar || "", updatedAt: uc.updatedAt || 0 });
        } else if (type === "channel") {
          const ch = state.channels[cid] || {};
          const name = ch.title || meta.title || uc.title || "WhatsApp Channel";
          const isPostAdmin = ch.ownerUid === myUid || Boolean(ch.admins?.[myUid]) || meta.ownerUid === myUid;
          channelMap.set(cid, {
            cid,
            type: "channel",
            name,
            sub: isPostAdmin ? "WhatsApp Channel · Admin" : "WhatsApp Channel",
            photo: ch.photoData || "",
            updatedAt: ch.lastMessageAt || uc.updatedAt || 0
          });
        }
      });

      Object.keys(state.friends || {}).forEach((fUid) => {
        if (!fUid || fUid === myUid) return;
        const dmId = `dm_${[myUid, fUid].sort().join("_")}`;
        if (!dmMap.has(dmId)) {
          const peer = state.usersCache[fUid] || {};
          dmMap.set(dmId, {
            cid: dmId,
            type: "dm",
            peerUid: fUid,
            name: peer.displayName || "Contact",
            sub: peer.username ? `@${peer.username}` : "Contact",
            photo: peer.photoData || "",
            updatedAt: 0,
            needsCreate: true
          });
        }
      });

      Object.values(state.channels || {}).forEach((ch) => {
        if (!ch || !ch.id) return;
        const isPostAdmin = ch.ownerUid === myUid || Boolean(ch.admins?.[myUid]);
        const isMember = Boolean(ch.followers?.[myUid]) || Boolean(state.userChats?.[ch.id]);
        if ((isPostAdmin || isMember) && !channelMap.has(ch.id)) {
          channelMap.set(ch.id, {
            cid: ch.id,
            type: "channel",
            name: ch.title || "WhatsApp Channel",
            sub: isPostAdmin ? "WhatsApp Channel · Admin" : "WhatsApp Channel",
            photo: ch.photoData || "",
            updatedAt: ch.lastMessageAt || ch.createdAt || 0
          });
        }
      });

      const dmList = Array.from(dmMap.values()).sort((a, b) => (b.updatedAt || 0) - (a.updatedAt || 0) || a.name.localeCompare(b.name));
      groupList.sort((a, b) => (b.updatedAt || 0) - (a.updatedAt || 0) || a.name.localeCompare(b.name));
      const channelList = Array.from(channelMap.values()).sort((a, b) => (b.updatedAt || 0) - (a.updatedAt || 0) || a.name.localeCompare(b.name));

      const fileSummary = files.length
        ? files.map((f) => `${escapeHtml(f.fileName || "File")} (${escapeHtml(formatBytes(f.size || 0))})`).join("<br/>")
        : `Text: "${escapeHtml(sharedText.slice(0, 120))}"`;

      const body = openModal("Share to WhatsChat Business", `
        <div style="background:var(--bg-header); padding:10px 12px; border-radius:10px; font-size:0.82rem; margin-bottom:10px;">
          <strong>Ready to Send:</strong><br/>${fileSummary}
        </div>
        <div class="form-group" style="margin-bottom:10px;">
          <input id="extShareCaptionIn" class="form-input" type="text" value="${escapeHtml(files.length ? sharedText : "")}" placeholder="Optional caption..." />
        </div>

        <div id="extShareStepMenu">
          <div style="font-size:0.8rem; font-weight:700; color:var(--text-secondary); margin-bottom:8px;">
            Choose where to share (कहाँ भेजना है चुनें):
          </div>
          <div style="display:flex; flex-direction:column; gap:8px;">
            <button type="button" class="list-row ext-share-cat-btn" data-cat="chats" style="width:100%; text-align:left; border:1px solid var(--border-color); border-radius:12px; background:var(--bg-panel); cursor:pointer; padding:10px 12px;">
              <div class="avatar avatar-sm" style="background:#00a884; color:#fff; font-size:1.05rem;">💬</div>
              <div class="row-main">
                <div class="row-title">1. Chats (Contacts)</div>
                <div class="row-sub">Send to direct chat contact · ${dmList.length} available</div>
              </div>
              <span style="font-size:1.1rem; color:var(--text-secondary);">›</span>
            </button>
            <button type="button" class="list-row ext-share-cat-btn" data-cat="groups" style="width:100%; text-align:left; border:1px solid var(--border-color); border-radius:12px; background:var(--bg-panel); cursor:pointer; padding:10px 12px;">
              <div class="avatar avatar-sm" style="background:#0284c7; color:#fff; font-size:1.05rem;">👥</div>
              <div class="row-main">
                <div class="row-title">2. Groups</div>
                <div class="row-sub">Send inside a group · ${groupList.length} available</div>
              </div>
              <span style="font-size:1.1rem; color:var(--text-secondary);">›</span>
            </button>
            <button type="button" class="list-row ext-share-cat-btn" data-cat="channels" style="width:100%; text-align:left; border:1px solid var(--border-color); border-radius:12px; background:var(--bg-panel); cursor:pointer; padding:10px 12px;">
              <div class="avatar avatar-sm" style="background:#7c3aed; color:#fff; font-size:1.05rem;">📢</div>
              <div class="row-main">
                <div class="row-title">3. Channels (WhatsApp Channels)</div>
                <div class="row-sub">Post to WhatsApp Channel · ${channelList.length} available</div>
              </div>
              <span style="font-size:1.1rem; color:var(--text-secondary);">›</span>
            </button>
            <button type="button" class="list-row ext-share-cat-btn" data-cat="status" style="width:100%; text-align:left; border:1px solid var(--border-color); border-radius:12px; background:var(--bg-panel); cursor:pointer; padding:10px 12px;">
              <div class="avatar avatar-sm" style="background:#16a34a; color:#fff; font-size:1.05rem;">⭕</div>
              <div class="row-main">
                <div class="row-title">4. My Status (24h Update)</div>
                <div class="row-sub">Post photo, video, audio or text to Status</div>
              </div>
              <span style="font-size:1.1rem; color:var(--text-secondary);">›</span>
            </button>
          </div>
        </div>

        <div id="extShareStepList" class="hidden">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px;">
            <button type="button" id="extShareBackBtn" class="btn-secondary" style="min-height:34px; padding:0 12px; width:auto;">← Back</button>
            <div id="extShareCatTitle" style="font-size:0.86rem; font-weight:700; color:var(--text-primary); flex:1; text-align:center;">Select Target</div>
            <span id="extShareSelCount" style="font-size:0.75rem; font-weight:700; color:var(--wa-emerald);">0 selected</span>
          </div>
          <div class="form-group" style="margin-bottom:8px;">
            <input id="extShareSearchIn" class="form-input" type="search" placeholder="Search name..." style="min-height:38px;" />
          </div>
          <div id="extShareTargetList" style="max-height:240px; overflow:auto; border:1px solid var(--border-color); border-radius:10px; margin-bottom:12px;"></div>
          <button type="button" id="extShareSendBtn" class="btn-primary">Send Now</button>
        </div>

        <div id="extShareStepStatus" class="hidden">
          <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
            <button type="button" id="extShareStatusBackBtn" class="btn-secondary" style="min-height:34px; padding:0 12px; width:auto;">← Back</button>
            <div style="font-size:0.86rem; font-weight:700; color:var(--text-primary);">Post to My Status (24h)</div>
          </div>
          <p style="font-size:0.82rem; color:var(--text-secondary); margin:0 0 12px;">
            Selected media or text will be posted to your 24-hour Status using the caption above.
          </p>
          <button type="button" id="extSharePostStatusBtn" class="btn-primary">Post to My Status</button>
        </div>
      `);

      const stepMenu = body.querySelector("#extShareStepMenu");
      const stepList = body.querySelector("#extShareStepList");
      const stepStatus = body.querySelector("#extShareStepStatus");
      const targetListEl = body.querySelector("#extShareTargetList");
      const searchIn = body.querySelector("#extShareSearchIn");
      const catTitleEl = body.querySelector("#extShareCatTitle");
      const selCountEl = body.querySelector("#extShareSelCount");
      const sendBtn = body.querySelector("#extShareSendBtn");

      let currentCat = "chats";
      let currentItems = [];
      const selectedIds = new Set();

      const syncSelectedBadge = () => {
        const cnt = selectedIds.size;
        selCountEl.textContent = `${cnt} selected`;
        sendBtn.textContent = cnt > 0 ? `Send Now (${cnt})` : "Send Now";
      };

      const renderCategoryRows = () => {
        const q = (searchIn.value || "").trim().toLowerCase();
        const filtered = q
          ? currentItems.filter((it) => it.name.toLowerCase().includes(q) || it.sub.toLowerCase().includes(q))
          : currentItems;

        if (!filtered.length) {
          const emptyMsg = currentCat === "chats"
            ? "No contacts or chats found."
            : currentCat === "groups"
              ? "No groups found. Create or join a group first."
              : "No WhatsApp Channels found. Create or follow a channel under Updates → Channels.";
          targetListEl.innerHTML = `<div style="padding:20px 14px; text-align:center; font-size:0.82rem; color:var(--text-secondary);">${emptyMsg}</div>`;
          syncSelectedBadge();
          return;
        }

        targetListEl.innerHTML = filtered.map((item) => {
          const isChecked = selectedIds.has(item.cid);
          return `
            <label class="list-row ext-share-row" data-cid="${escapeHtml(item.cid)}" style="cursor:pointer; ${isChecked ? "background:rgba(0,168,132,0.10);" : ""}">
              <input type="checkbox" class="ext-share-target-chk" value="${escapeHtml(item.cid)}" ${isChecked ? "checked" : ""} />
              <div class="avatar avatar-sm">${escapeHtml((item.name || "C")[0].toUpperCase())}</div>
              <div class="row-main">
                <div class="row-title">${escapeHtml(item.name)}</div>
                <div class="row-sub">${escapeHtml(item.sub)}</div>
              </div>
            </label>
          `;
        }).join("");

        targetListEl.querySelectorAll(".ext-share-target-chk").forEach((chk) => {
          chk.onchange = () => {
            if (chk.checked) selectedIds.add(chk.value);
            else selectedIds.delete(chk.value);
            const row = chk.closest(".ext-share-row");
            if (row) row.style.background = chk.checked ? "rgba(0,168,132,0.10)" : "";
            syncSelectedBadge();
          };
        });
        syncSelectedBadge();
      };

      const loadShareFiles = async () => {
        const loadedFiles = [];
        for (const fMeta of files) {
          const resp = await fetch(fMeta.shareUrl);
          const blob = await resp.blob();
          const fileObj = new File([blob], fMeta.fileName || "shared_file", { type: fMeta.mimeType || blob.type || "application/octet-stream" });
          loadedFiles.push(fileObj);
        }
        return loadedFiles;
      };

      body.querySelectorAll(".ext-share-cat-btn").forEach((btn) => {
        btn.onclick = () => {
          const cat = btn.getAttribute("data-cat");
          stepMenu.classList.add("hidden");
          if (cat === "status") {
            stepStatus.classList.remove("hidden");
            return;
          }
          currentCat = cat;
          selectedIds.clear();
          searchIn.value = "";
          if (cat === "chats") {
            currentItems = dmList;
            catTitleEl.textContent = "Chats · Contacts";
          } else if (cat === "groups") {
            currentItems = groupList;
            catTitleEl.textContent = "Groups";
          } else {
            currentItems = channelList;
            catTitleEl.textContent = "WhatsApp Channels";
          }
          if (state.activeChatId && currentItems.some((it) => it.cid === state.activeChatId)) {
            selectedIds.add(state.activeChatId);
          }
          stepList.classList.remove("hidden");
          renderCategoryRows();
        };
      });

      searchIn.oninput = () => renderCategoryRows();
      body.querySelector("#extShareBackBtn").onclick = () => {
        stepList.classList.add("hidden");
        stepMenu.classList.remove("hidden");
      };
      body.querySelector("#extShareStatusBackBtn").onclick = () => {
        stepStatus.classList.add("hidden");
        stepMenu.classList.remove("hidden");
      };

      body.querySelector("#extSharePostStatusBtn").onclick = async () => {
        const caption = body.querySelector("#extShareCaptionIn").value.trim();
        closeModal();
        showToast("Posting to My Status...");
        try {
          if (!files.length && sharedText) {
            const now = Date.now();
            await push(ref(db, `statuses/${myUid}`), {
              uid: myUid, type: "text", text: caption || sharedText,
              bgColor: "#008069", fontFamily: "system-ui, sans-serif",
              createdAt: now, expiresAt: now + 86400000
            });
            switchNav("status");
            showToast("Text status posted!");
            return;
          }
          const loadedFiles = await loadShareFiles();
          let postedCount = 0;
          for (const fileObj of loadedFiles) {
            const mime = (fileObj.type || "").toLowerCase();
            const name = (fileObj.name || "").toLowerCase();
            const isMedia = mime.startsWith("image/") || mime.startsWith("video/") || mime.startsWith("audio/") || /\.(jpg|jpeg|png|webp|gif|mp4|webm|mov|mkv|3gp|mp3|m4a|ogg|wav)$/i.test(name);
            if (!isMedia) {
              showToast("Status supports photos, videos & audio — share APK/docs via Chats, Groups or Channels.", 4500);
              continue;
            }
            await postMediaStatusFile(fileObj, caption);
            postedCount++;
          }
          if (postedCount > 0) switchNav("status");
        } catch (err) {
          showToast("Status post failed: " + (err.message || "Error"), 4500);
        }
      };

      sendBtn.onclick = async () => {
        const targets = Array.from(selectedIds);
        if (!targets.length) return showToast("Please select at least one recipient.");
        const caption = body.querySelector("#extShareCaptionIn").value.trim();
        closeModal();
        showToast("Sending shared item(s)...");

        try {
          const itemMap = new Map(currentItems.map((it) => [it.cid, it]));
          let cachedLoadedFiles = null;
          const getLoadedFiles = async () => {
            if (!cachedLoadedFiles) cachedLoadedFiles = await loadShareFiles();
            return cachedLoadedFiles;
          };

          for (const targetCid of targets) {
            const itemInfo = itemMap.get(targetCid);
            if (itemInfo?.needsCreate && itemInfo.peerUid && !state.userChats[targetCid]) {
              const now = Date.now();
              await update(ref(db), {
                [`chats/${targetCid}/participants/${myUid}`]: true,
                [`chats/${targetCid}/participants/${itemInfo.peerUid}`]: true,
                [`chats/${targetCid}/meta/type`]: "dm",
                [`chats/${targetCid}/meta/lastMessageAt`]: now,
                [`userChats/${myUid}/${targetCid}`]: { type: "dm", peerUid: itemInfo.peerUid, unread: 0, updatedAt: now },
                [`userChats/${itemInfo.peerUid}/${targetCid}`]: { type: "dm", peerUid: myUid, unread: 0, updatedAt: now }
              });
            }

            if (!files.length && sharedText) {
              await dispatchMessage({ type: "text", text: caption ? `${sharedText}\n${caption}` : sharedText }, targetCid);
            } else if (window.AndroidBridge?.startPickedFileUpload) {
              for (const fMeta of files) {
                const mime = (fMeta.mimeType || "").toLowerCase();
                const name = (fMeta.fileName || "").toLowerCase();
                const kind = mime.startsWith("image/") ? "image"
                  : (mime.startsWith("video/") || /\.(mp4|webm|mov|mkv|3gp)$/.test(name)) ? "video"
                  : mime.startsWith("audio/") ? "audio"
                  : "document";
                if (kind === "image") {
                  const resp = await fetch(fMeta.shareUrl);
                  const blob = await resp.blob();
                  const imgFile = new File([blob], fMeta.fileName || "shared_image.jpg", { type: fMeta.mimeType || blob.type || "image/jpeg" });
                  await handleChatMediaUpload(imgFile, kind, { text: caption, caption, targetChatId: targetCid });
                } else {
                  const proxyFile = {
                    name: fMeta.fileName || "shared_file",
                    type: fMeta.mimeType || "application/octet-stream",
                    size: Number(fMeta.size || 0),
                    __shareUrl: fMeta.shareUrl || ""
                  };
                  await handleChatMediaUpload(proxyFile, kind, { text: caption, caption, targetChatId: targetCid });
                }
              }
            } else {
              const loadedFiles = await getLoadedFiles();
              for (const fileObj of loadedFiles) {
                const mime = (fileObj.type || "").toLowerCase();
                const name = (fileObj.name || "").toLowerCase();
                const kind = mime.startsWith("image/") ? "image"
                  : (mime.startsWith("video/") || /\.(mp4|webm|mov|mkv|3gp)$/.test(name)) ? "video"
                  : mime.startsWith("audio/") ? "audio"
                  : "document";
                await handleChatMediaUpload(fileObj, kind, { text: caption, caption, targetChatId: targetCid });
              }
            }
          }
          const firstTarget = targets[0];
          switchNav(firstTarget.startsWith("ch_") ? "status" : "chats");
          openChat(firstTarget);
          showToast("Shared successfully!");
        } catch (err) {
          showToast("Share failed: " + (err.message || "Error"), 4500);
        }
      };
    }

    function startPresenceEngine() {
      const uid = state.user.uid;
      const presRef = ref(db, `presence/${uid}`);
      if (typeof window.__androidForeground !== "boolean") {
        window.__androidForeground = !document.hidden;
      }
      const isActivelyVisible = () => !document.hidden && window.__androidForeground !== false;
      const pushPresenceNow = (isOnlineNow) => {
        if (!state.user || !state.isConnected) return;
        set(presRef, { online: Boolean(isOnlineNow), lastSeen: serverTimestamp() }).catch(() => {});
      };
      window.__onAndroidAppForeground = () => {
        window.__androidForeground = true;
        if (state.user && state.isConnected) {
          onDisconnect(presRef).set({ online: false, lastSeen: serverTimestamp() }).catch(() => {});
          pushPresenceNow(!document.hidden);
        }
      };
      window.__onAndroidAppBackground = () => {
        window.__androidForeground = false;
        pushPresenceNow(false);
      };

      onValue(ref(db, ".info/serverTimeOffset"), (snap) => {
        firebaseServerOffsetMs = Number(snap.val() || 0);
      });
      onValue(ref(db, ".info/connected"), (snap) => {
        const connected = snap.val() === true;
        state.isConnected = connected;
        const pill = $("myConnectionPill");
        pill.classList.toggle("offline", !connected);
        pill.querySelector("span:last-child").textContent = connected ? "Online" : "Offline";
        if (connected) {
          onDisconnect(presRef).set({ online: false, lastSeen: serverTimestamp() });
          set(presRef, { online: isActivelyVisible(), lastSeen: serverTimestamp() });
        }
      });

      document.addEventListener("visibilitychange", () => {
        if (!state.user || !state.isConnected) return;
        pushPresenceNow(isActivelyVisible());
      });
      window.addEventListener("pagehide", () => {
        if (state.user) set(presRef, { online: false, lastSeen: serverTimestamp() });
      });
      window.addEventListener("beforeunload", () => {
        if (state.user) set(presRef, { online: false, lastSeen: serverTimestamp() });
      });
      setInterval(() => {
        if (state.user && state.isConnected && isActivelyVisible()) {
          update(presRef, { online: true, lastSeen: serverTimestamp() });
        }
      }, 6000);
    }

    async function ensureUserCached(uid) {
      if (!uid) return null;
      if (state.usersCache[uid]) return state.usersCache[uid];
      if (!firebaseReady || !db || !navigator.onLine) return null;
      try {
        const snap = await get(ref(db, `users/${uid}`));
        if (snap.exists()) {
          state.usersCache[uid] = snap.val();
          scheduleOfflineSnapshotSave();
          return state.usersCache[uid];
        }
      } catch (_) {}
      return null;
    }

    function watchPresence(uid) {
      if (!uid || state.presenceUnsubs[uid] || !firebaseReady || !db) return;
      state.presenceUnsubs[uid] = onValue(ref(db, `presence/${uid}`), (snap) => {
        state.presenceCache[uid] = snap.exists() ? snap.val() : { online: false, lastSeen: 0 };
        renderChatList();
        updateActiveChatHeaderPresence();
      });
    }

    function startUserListeners() {
      if (!firebaseReady || !db || !state.user?.uid) return;
      const uid = state.user.uid;
      state.chatMetaUnsubs = state.chatMetaUnsubs || {};

      onValue(ref(db, `friends/${uid}`), async (snap) => {
        state.friends = snap.val() || {};
        scheduleOfflineSnapshotSave();
        for (const fUid of Object.keys(state.friends)) {
          await ensureUserCached(fUid);
          watchPresence(fUid);
        }
        renderStatuses();
      });

      onValue(ref(db, `friendRequests/${uid}`), (snap) => {
        state.incomingRequests = snap.val() || {};
        const count = Object.keys(state.incomingRequests).length;
        const badge = $("navRequestsBadge");
        badge.textContent = String(count);
        badge.classList.toggle("hidden", count === 0);
        renderRequestsList();
      });

      state.lastNotifiedChatTs = state.lastNotifiedChatTs || {};
      let seededInitialChats = false;
      onValue(ref(db, `userChats/${uid}`), async (snap) => {
        const chats = snap.val() || {};
        state.userChats = chats;
        scheduleOfflineSnapshotSave();
        let totalUnread = 0;
        const notifyQueue = [];
        Object.entries(chats).forEach(([cid, meta]) => {
          if (!meta?.archived && !meta?.muted) totalUnread += Number(meta?.unread || 0);
          if (meta?.peerUid) {
            ensureUserCached(meta.peerUid).then(() => renderChatList());
            watchPresence(meta.peerUid);
          }
          if (!state.chatMetaUnsubs[cid]) {
            state.chatMetaUnsubs[cid] = onValue(ref(db, `chats/${cid}/meta`), (mSnap) => {
              if (mSnap.exists()) {
                state.chatMetas[cid] = mSnap.val();
                scheduleOfflineSnapshotSave();
                renderChatList();
                if (state.activeChatId === cid) updateActiveChatHeaderPresence();
              }
            });
          }

          const updatedAt = Number(meta?.updatedAt || 0);
          const unread = Number(meta?.unread || 0);
          const isMuted = Boolean(meta?.muted || meta?.archived);
          const isOwn = meta?.lastSenderUid === uid;
          if (!seededInitialChats) {
            if (updatedAt > 0) state.lastNotifiedChatTs[cid] = Math.max(state.lastNotifiedChatTs[cid] || 0, updatedAt);
          } else if (unread > 0 && !isMuted && !isOwn && updatedAt > (state.lastNotifiedChatTs[cid] || 0)) {
            state.lastNotifiedChatTs[cid] = updatedAt;
            notifyQueue.push({ cid, meta, updatedAt });
          }
        });
        seededInitialChats = true;

        const badge = $("navUnreadBadge");
        badge.textContent = String(totalUnread);
        badge.classList.toggle("hidden", totalUnread === 0);
        if (state.lastUnreadTotal >= 0 && totalUnread > state.lastUnreadTotal && !window.AndroidBridge?.showMessageNotification) {
          playIncomingChime();
        }
        state.lastUnreadTotal = totalUnread;
        renderChatList();

        for (const item of notifyQueue) {
          const { cid, meta, updatedAt } = item;
          let title = meta.lastSenderName || meta.title || state.chatMetas[cid]?.title || "";
          if (!title && meta.peerUid) {
            const p = state.usersCache[meta.peerUid] || await ensureUserCached(meta.peerUid);
            title = p?.displayName || (p?.username ? `@${p.username}` : "");
          }
          title = title || "WhatsChat Business";
          const preview = meta.lastPreview || state.chatMetas[cid]?.lastMessage || "New message";
          if (window.AndroidBridge?.showMessageNotification) {
            window.AndroidBridge.showMessageNotification(cid, title, preview, updatedAt);
          } else if ("Notification" in window && Notification.permission === "granted") {
            try { new Notification(title, { body: preview }); } catch (_) {}
          }
        }

        // Individual notifications for incoming reactions (every reaction fires separately)
        const rxStorageKey = `wc_seen_rx_${uid}`;
        if (!state.seenReactionIds) {
          try {
            state.seenReactionIds = new Set(JSON.parse(localStorage.getItem(rxStorageKey) || "[]"));
          } catch (_) {
            state.seenReactionIds = new Set();
          }
        }
        const pendingRx = [];
        const rxCutoffMs = Date.now() - 7 * 86400000;
        Object.entries(chats).forEach(([cid, meta]) => {
          if (!meta || meta.muted || meta.archived || !meta.reactionEvents) return;
          Object.entries(meta.reactionEvents).forEach(([rxId, ev]) => {
            if (!ev || !ev.reactorUid || ev.reactorUid === uid) return;
            const ts = Number(ev.ts || 0);
            if (ts <= 0 || ts < rxCutoffMs) return;
            if (state.seenReactionIds.has(rxId)) return;
            pendingRx.push({ cid, meta, rxId, ev, ts });
          });
        });
        pendingRx.sort((a, b) => a.ts - b.ts);
        for (const item of pendingRx) {
          const { cid, meta, rxId, ev, ts } = item;
          state.seenReactionIds.add(rxId);
          try {
            const arr = Array.from(state.seenReactionIds).slice(-400);
            state.seenReactionIds = new Set(arr);
            localStorage.setItem(rxStorageKey, JSON.stringify(arr));
          } catch (_) {}
          const rName = ev.reactorName || "Someone";
          const rEm = ev.emoji || "👍";
          const rPrev = ev.preview || "message";
          const rTitle = ev.chatTitle || meta.title || state.chatMetas[cid]?.title || rName;
          const rIsGroup = Boolean(ev.isGroupOrChannel || cid.startsWith("grp_") || cid.startsWith("ch_") || cid.startsWith("comm_"));
          if (window.AndroidBridge?.showReactionNotification) {
            window.AndroidBridge.showReactionNotification(rxId, cid, rTitle, rIsGroup, ev.reactorUid, rName, rEm, rPrev, ts);
          } else {
            playIncomingChime();
            if ("Notification" in window && Notification.permission === "granted") {
              try { new Notification(rTitle, { body: `${rName} reacted ${rEm} to: ${rPrev}` }); } catch (_) {}
            }
            showToast(`${rName} reacted ${rEm}`);
          }
          remove(ref(db, `userChats/${uid}/${cid}/reactionEvents/${rxId}`)).catch(() => {});
        }
      });

      onValue(ref(db, `broadcastLists/${uid}`), (snap) => {
        state.broadcastLists = snap.val() || {};
        scheduleOfflineSnapshotSave();
        renderChatList();
      });

      onValue(ref(db, "statuses"), async (snap) => {
        state.statusesByUid = snap.val() || {};
        scheduleOfflineSnapshotSave();
        for (const sUid of Object.keys(state.statusesByUid)) await ensureUserCached(sUid);
        renderStatuses();
      });

      onValue(ref(db, `mutedStatuses/${uid}`), (snap) => {
        state.mutedStatusUids = snap.val() || {};
        renderStatuses();
      });

      onValue(ref(db, "channels"), async (snap) => {
        state.channels = snap.val() || {};
        scheduleOfflineSnapshotSave();
        for (const ch of Object.values(state.channels)) {
          if (ch?.ownerUid) await ensureUserCached(ch.ownerUid);
        }
        renderChannelsList();
        if (state.activeChatId && state.channels[state.activeChatId]) {
          state.activeChannelData = state.channels[state.activeChatId];
          updateActiveChatHeaderPresence();
        }
      });

      onValue(ref(db, "communities"), (snap) => {
        state.communities = snap.val() || {};
        renderCommunities();
      });

      onValue(ref(db, `blocked/${uid}`), (snap) => {
        state.blockedUsers = snap.val() || {};
        updateBlockedComposerState();
      });

      onValue(ref(db, `starred/${uid}`), (snap) => {
        state.starredMessages = snap.val() || {};
        if (state.activeChatId) renderMessages();
      });

      onValue(ref(db, `statusPrivacy/${uid}`), (snap) => {
        state.statusPrivacy = snap.exists() ? snap.val() : { mode: "all", allowed: {} };
      });

      onValue(ref(db, `users/${uid}/businessProfile`), (snap) => {
        state.businessProfile = snap.exists() ? snap.val() : null;
        renderBusinessHub();
      });

      onValue(ref(db, `catalog/${uid}`), (snap) => {
        state.catalog = snap.val() || {};
        renderBusinessHub();
      });

      onValue(ref(db, `labels/${uid}`), async (snap) => {
        if (!snap.exists()) {
          const seed = {
            lbl_new_cust: { id: "lbl_new_cust", name: "New Customer", color: "#3B82F6" },
            lbl_new_order: { id: "lbl_new_order", name: "New Order", color: "#F59E0B" },
            lbl_pending: { id: "lbl_pending", name: "Pending Payment", color: "#EF4444" },
            lbl_paid: { id: "lbl_paid", name: "Paid", color: "#10B981" },
            lbl_done: { id: "lbl_done", name: "Order Complete", color: "#8B5CF6" }
          };
          await set(ref(db, `labels/${uid}`), seed).catch(() => {});
          state.labels = seed;
        } else {
          state.labels = snap.val() || {};
        }
        renderChatList();
        renderBusinessHub();
      });

      onValue(ref(db, `businessAutomation/${uid}`), (snap) => {
        if (snap.exists()) {
          const v = snap.val();
          state.businessAutomation = {
            greeting: v.greeting || state.businessAutomation.greeting,
            away: v.away || state.businessAutomation.away
          };
        }
        renderBusinessHub();
      });

      onValue(ref(db, `quickReplies/${uid}`), async (snap) => {
        if (!snap.exists()) {
          const seedQr = {
            qr_thanks: { id: "qr_thanks", shortcut: "thanks", message: "JazakAllah Khair for messaging us! How can we assist you further?" },
            qr_hours: { id: "qr_hours", shortcut: "hours", message: "Our Business Hours are 9:00 AM to 9:00 PM (Monday - Saturday)." }
          };
          await set(ref(db, `quickReplies/${uid}`), seedQr).catch(() => {});
          state.quickReplies = seedQr;
        } else {
          state.quickReplies = snap.val() || {};
        }
        renderBusinessHub();
      });

      onValue(ref(db, `orders/${uid}`), (snap) => {
        state.sellerOrders = snap.val() || {};
        renderBusinessHub();
      });

      onValue(ref(db, `customerOrders/${uid}`), (snap) => {
        state.customerOrders = snap.val() || {};
        renderBusinessHub();
      });

      onValue(ref(db, `scheduledMessages/${uid}`), (snap) => {
        state.scheduledMessages = snap.val() || {};
        renderBusinessHub();
        processDueScheduledMessages();
      });

      onValue(ref(db, `callLogs/${uid}`), (snap) => {
        state.callLogs = snap.val() || {};
        renderCallLogs();
      });

      clearInterval(state.schedulerTimer);
      state.schedulerTimer = setInterval(processDueScheduledMessages, 15000);
    }

    /* ==================== HOW TO USE GUIDE (URDU / ENGLISH / HINDI) ==================== */
    const GUIDE_CONTENT = {
      choosePrompt: {
        ur: "اپنی زبان منتخب کریں (ایپ چلانے کا مکمل طریقہ پڑھنے کے لیے):",
        en: "Select your language to view the complete App Guide:",
        hi: "ऐप इस्तेमाल करने का पूरा तरीका देखने के लिए भाषा चुनें:"
      },
      ur: [
        { h: "1. اکاؤنٹ، پاس ورڈ ری سیٹ اور چیٹ لاک", t: "Google یا Email/Password سے لاگ ان کریں۔ مینو سے App Lock / Chat Lock PIN سیٹ کریں، نوٹیفکیشن ساؤنڈ آن/آف کریں اور اپنا پورا ڈیٹا JSON بیک اپ کے طور پر محفوظ کریں۔" },
        { h: "2. دوست شامل کرنا اور براڈکاسٹ", t: "Friends ٹیب میں @username سرچ کر کے ریکویسٹ بھیجیں۔ مینو سے Broadcast List بنا کر ایک ساتھ متعدد دوستوں کو ذاتی میسج بھیجیں۔" },
        { h: "3. مکمل چیٹنگ (میڈیا، ڈریگ اینڈ ڈراپ، پول، کسٹم اسٹیکرز)", t: "📎 بٹن یا فائل Drag & Drop کر کے Photo، Camera، کسی بھی سائز کی Video، Document، Poll، Event، View Once، Contact، Invoice، Schedule Msg اور Live Location بھیجیں۔ Emoji پینل سے اپنا Text Sticker بنائیں اور Ctrl+B / Ctrl+I شارٹ کٹس استعمال کریں۔" },
        { h: "4. میسج مینو، ملٹی سلیکٹ اور میڈیا گیلری", t: "کسی بھی پیغام پر (⌄) دبا کر React، Reply، Copy، Forward، Star، Pin، Edit، Message Info اور Delete کریں۔ چیٹ مینو سے Media, Links & Docs گیلری کھولیں۔" },
        { h: "5. اسٹیٹس اور چینلز (Updates)", t: "Updates ٹیب میں رنگین Text، Photo، Camera، Voice یا کسی بھی سائز کی مکمل Video ایک ہی پارٹ میں اسٹیٹس لگائیں۔ اسٹیٹس پر Emoji React، Reply، Delete، Viewers اور Status Privacy سیٹ کریں، اور اپنے Channels بنائیں۔" },
        { h: "6. گروپس، آٹو جوائن لنک اور کمیونٹیز", t: "گروپ بنا کر اس کا Invite Link یا QR Code شیئر کریں — لنک کھولنے والا اکاؤنٹ بنا کر خودکار شامل ہو جائے گا۔ Admins کے لیے گروپ سیٹنگز، صرف Admin میسج موڈ اور کمیونٹیز بھی موجود ہیں۔" },
        { h: "7. HD وائس اور ویڈیو کالز (آن لائن اور آف لائن دونوں وقت)", t: "ڈائریکٹ چیٹ یا Calls ٹیب سے کسی بھی وقت وائس یا ویڈیو کال کریں: سامنے والا آن لائن ہو تو Ringing اور آف لائن ہو تو Calling نظر آتا ہے، اینڈرائیڈ ایپ بند ہونے پر بھی رنگ ٹون اور نوٹیفکیشن آتی ہے، اور نہ اٹھانے پر Missed Call ریکارڈ ہو جاتی ہے۔" },
        { h: "8. WhatsApp Business مکمل بزنس سوٹ", t: "بائیں بار سے Business ٹیب کھولیں: Business Profile و اوقاتِ کار، کیٹیگری اور Edit والا Product Catalog، Orders & Sales Pipeline (رسید ڈاؤن لوڈ کے ساتھ)، چیٹ میں Invoice / Bill بھیجنا، Scheduled Messages، CRM Labels، Broadcast، Greeting/Away آٹو ریپلائی اور '/' Quick Replies استعمال کریں۔" }
      ],
      en: [
        { h: "1. Account, Security PIN, Sound & Backup", t: "Sign in with Google or Email/Password (with Forgot Password), upload a Profile Photo, set a 4-digit App/Chat Lock PIN, toggle notification chimes, and download a Full JSON Backup from Profile & Settings." },
        { h: "2. Friends, Broadcast Lists & QR Code", t: "Search users by @username in Friends, send chat requests, share your profile QR code, or create persistent Broadcast Lists to message multiple friends at once." },
        { h: "3. Rich Composer, Drag & Drop & Text Stickers", t: "Drag & drop files directly into chat or use 📎 for Photos, Camera, Any-Size Videos, Documents, Polls, Events, View Once, Contacts, Invoices, Scheduled Messages, and Live Location. Create Custom Text Stickers in the Sticker picker and use Ctrl+B / Ctrl+I formatting." },
        { h: "4. Context Menu, Media Gallery & Multi-Select", t: "Click (⌄) on any message to React, Reply, Copy, Forward, Star, Pin, Edit, view Read Receipts, or Delete. Open Media, Links & Docs from the chat menu to browse shared files, URLs, and photos." },
        { h: "5. Updates (Status + Channels)", t: "Post Text, Photo, Camera, Voice, or full single-part Video statuses. React to statuses, reply privately, view viewers, mute contacts, set Status Privacy, and create/follow WhatsApp Channels." },
        { h: "6. Groups, Auto-Join Links & Communities", t: "Share Group Invite Links or QR codes (new users sign in and auto-join!). Manage Admin permissions, Only-Admins messaging, Disappearing messages, Custom Wallpapers, Export Chat (.txt), and Communities." },
        { h: "7. HD Voice & Video Calls (Online & Offline)", t: "Start Voice or Video calls anytime from chat or the Calls tab — shows Ringing when the peer is online and Calling when offline, wakes closed Android apps with a Call Notification & ringtone, lets you Mute/Flip Camera/Chat during a call, and logs Missed Calls cleanly." },
        { h: "8. Full WhatsApp Business Suite", t: "Open the Business tab for Business Profile & Hours, Categorized & Editable Product Catalog, Orders & Sales Pipeline (with downloadable HTML Receipts), interactive Chat Invoices, Scheduled Messages, CRM Labels & Label Broadcasts, Auto-Greeting & Away Messages, '/' Quick Replies, and Short Links + QR." }
      ],
      hi: [
        { h: "1. अकाउंट, PIN लॉक, साउंड और बैकअप", t: "Google या Email/Password से लॉग इन करें, DP अपलोड करें, 4-अंकों का App/Chat Lock PIN सेट करें, साउंड अलर्ट चुनें और Settings से Full JSON Backup डाउनलोड करें।" },
        { h: "2. दोस्त, Broadcast Lists और QR कोड", t: "Friends टैब से @username सर्च करें, रिक्वेस्ट भेजें, Broadcast लिस्ट बनाएं या QR कोड शेयर करें।" },
        { h: "3. एडवांस्ड चैट, Drag & Drop और Stickers", t: "फ़ाइल सीधे चैट में Drag & Drop करें या 📎 से Photo, Camera, Video, Document, Poll, Event, View Once, Contact, Invoice, Schedule Msg और Live Location भेजें। Sticker टैब में कस्टम Text Sticker बनाएं।" },
        { h: "4. मेसेज मेनू, Media Gallery और Multi-Select", t: "मेसेज के कोने (⌄) पर क्लिक कर React, Reply, Copy, Forward, Star, Pin, Edit, Read Info और Delete करें। चैट मेनू से Media, Links & Docs देखें।" },
        { h: "5. Updates (Status + Channels)", t: "Text, Photo, Camera, Voice और पूरी लंबी Video एक ही पार्ट में स्टेटस लगाएं। स्टेटस पर React, Reply, Delete, Viewers और Status Privacy सेट करें तथा Channels बनाएं।" },
        { h: "6. Groups, Auto-Join Link और Communities", t: "ग्रुप इनवाइट लिंक शेयर करें (लिंक खोलने वाला लॉग इन करके अपने आप ग्रुप में जुड़ जाएगा), Admin कंट्रोल्स, Disappearing Messages, Custom Wallpaper और Chat Export इस्तेमाल करें।" },
        { h: "7. HD वॉइस और वीडियो कॉल (ऑनलाइन व ऑफलाइन)", t: "चैट या Calls टैब से कभी भी Voice या Video कॉल करें: सामने वाला ऑनलाइन हो तो Ringing और ऑफलाइन हो तो Calling दिखता है, ऐप बंद होने पर भी बैकग्राउंड कॉल रिंग आती है, और कॉल न उठाने पर Missed Call लॉग हो जाती है।" },
        { h: "8. WhatsApp Business पूरा सूट", t: "Business टैब खोलें: Business Profile व समय, Edit व Category वाला Product Catalog, Orders Pipeline (रसीद डाउनलोड के साथ), चैट Invoice / Bill, Scheduled Messages, CRM Labels, Broadcast, Auto-Greeting व Away मेसेज और '/' Quick Replies।" }
      ]
    };

    function openHowToUseGuideModal(initialLang = "") {
      let chosen = initialLang;
      const body = openModal("استعمال کا طریقہ · How to Use", `<div id="guideLangWrap"></div><div id="guideBodyWrap"></div>`);
      const langWrap = body.querySelector("#guideLangWrap");
      const bodyWrap = body.querySelector("#guideBodyWrap");

      function renderGuide() {
        langWrap.innerHTML = `
          <div style="font-size:0.84rem; font-weight:600; color:var(--text-secondary); margin-bottom:10px; text-align:center;">
            ${escapeHtml(GUIDE_CONTENT.choosePrompt[chosen || "ur"])}
          </div>
          <div class="guide-lang-grid">
            <button type="button" class="guide-lang-btn ${chosen === "ur" ? "active" : ""}" data-glang="ur">اردو (Urdu)</button>
            <button type="button" class="guide-lang-btn ${chosen === "en" ? "active" : ""}" data-glang="en">English</button>
            <button type="button" class="guide-lang-btn ${chosen === "hi" ? "active" : ""}" data-glang="hi">हिन्दी (Hindi)</button>
          </div>
        `;
        langWrap.querySelectorAll(".guide-lang-btn").forEach((b) => {
          b.onclick = () => { chosen = b.dataset.glang; renderGuide(); };
        });

        if (!chosen) {
          bodyWrap.innerHTML = `<div style="text-align:center; padding:18px 8px; color:var(--text-secondary); font-size:0.86rem;">براہِ کرم اوپر سے اپنی زبان منتخب کریں۔</div>`;
          return;
        }
        const dir = chosen === "ur" ? "rtl" : "ltr";
        const align = chosen === "ur" ? "right" : "left";
        bodyWrap.innerHTML = `<div dir="${dir}" style="text-align:${align};">
          ${GUIDE_CONTENT[chosen].map((sec) => `<div class="guide-section"><h4>${escapeHtml(sec.h)}</h4><div>${escapeHtml(sec.t)}</div></div>`).join("")}
        </div>`;
      }
      renderGuide();
    }

    /* ==================== NAVIGATION & DROPDOWN MENUS ==================== */
    document.querySelectorAll(".rail-btn[data-nav]").forEach((btn) => {
      btn.addEventListener("click", () => switchNav(btn.dataset.nav));
    });

    function switchNav(nav) {
      state.activeNav = nav;
      document.querySelectorAll(".rail-btn[data-nav]").forEach((b) => b.classList.toggle("active", b.dataset.nav === nav));
      $("tabChats").classList.toggle("hidden", nav !== "chats");
      $("tabStatus").classList.toggle("hidden", nav !== "status");
      $("tabCalls").classList.toggle("hidden", nav !== "calls");
      $("tabBusiness").classList.toggle("hidden", nav !== "business");
      $("tabCommunities").classList.toggle("hidden", nav !== "communities");
      $("tabRequests").classList.toggle("hidden", nav !== "requests");
      $("tabCreator")?.classList.toggle("hidden", nav !== "creator");
      const titles = { chats: "WhatsChat", status: "Updates", calls: "Calls", business: "Business Tools", communities: "Communities", requests: "Friends", creator: "Creator" };
      $("sidebarHeading").textContent = titles[nav] || "WhatsChat";
      if (nav === "calls") {
        state.seenMissedCallAt = Date.now();
        try { localStorage.setItem("wc_seen_missed_at", String(state.seenMissedCallAt)); } catch (_) {}
        renderCallLogs();
      }
      if (nav === "business") renderBusinessHub();
    }

    document.querySelectorAll(".chip[data-filter]").forEach((chip) => {
      chip.addEventListener("click", () => {
        if (chip.dataset.filter === "locked" && state.appLockPin) {
          const pin = prompt("Enter PIN to view Locked Chats:");
          if (pin !== state.appLockPin) return showToast("Incorrect PIN.");
        }
        if (chip.dataset.filter === "labeled") {
          openPickLabelFilterModal();
          return;
        }
        state.selectedLabelFilter = "";
        state.chatFilter = chip.dataset.filter;
        document.querySelectorAll(".chip[data-filter]").forEach((c) => c.classList.toggle("active", c === chip));
        renderChatList();
      });
    });

    $("chatSearchInput").addEventListener("input", renderChatList);
    $("newChatActionBtn").addEventListener("click", () => switchNav("requests"));
    $("emptyFindUserBtn").addEventListener("click", () => switchNav("requests"));
    $("emptyBizProfileBtn").addEventListener("click", () => switchNav("business"));
    $("emptyCatalogBtn").addEventListener("click", () => openCatalogManagerModal());
    $("emptyQuickReplyBtn").addEventListener("click", () => openQuickRepliesManagerModal());
    $("mobileBackBtn").addEventListener("click", () => $("appShell").classList.remove("chat-open"));

    ["authGuideBtn", "railGuideBtn", "headerGuideBtn", "emptyGuideBtn"].forEach((id) => {
      const btn = $(id);
      if (btn) btn.addEventListener("click", () => openHowToUseGuideModal(""));
    });
    $("railStarredBtn").addEventListener("click", openStarredMessagesModal);

    $("sidebarMenuBtn").addEventListener("click", (e) => {
      e.stopPropagation();
      $("chatHeaderMenuPopover").classList.add("hidden");
      $("sidebarMenuPopover").classList.toggle("hidden");
    });
    $("sidebarMenuPopover").addEventListener("click", (e) => {
      const item = e.target.closest("[data-smenu]");
      if (!item) return;
      $("sidebarMenuPopover").classList.add("hidden");
      const act = item.getAttribute("data-smenu");
      if (act === "business_tools") switchNav("business");
      else if (act === "new_group") openCreateGroupModal(null);
      else if (act === "new_broadcast") openCreateBroadcastModal();
      else if (act === "new_community") openCreateCommunityModal();
      else if (act === "new_channel") openCreateChannelModal();
      else if (act === "starred") openStarredMessagesModal();
      else if (act === "my_qr") openQrShareModal(`@${state.profile?.username || ""}`, `${window.location.href.split("?")[0]}?chatpeer=${encodeURIComponent(state.user.uid)}`, "My Business & Chat QR");
      else if (act === "join_link") openJoinByLinkModal();
      else if (act === "app_lock") openAppLockSettingsModal();
      else if (act === "guide") openHowToUseGuideModal("");
      else if (act === "creator") switchNav("creator");
      else if (act === "settings") openMyProfileModal();
    });
    $("reqJoinLinkBtn")?.addEventListener("click", () => openJoinByLinkModal());

    $("headerMenuBtn").addEventListener("click", (e) => {
      e.stopPropagation();
      $("sidebarMenuPopover").classList.add("hidden");
      $("chatHeaderMenuPopover").classList.toggle("hidden");
    });
    $("chatHeaderMenuPopover").addEventListener("click", async (e) => {
      const item = e.target.closest("[data-cmenu]");
      if (!item || !state.activeChatId) return;
      $("chatHeaderMenuPopover").classList.add("hidden");
      const act = item.getAttribute("data-cmenu");
      const cid = state.activeChatId;
      const myUid = state.user.uid;
      const uc = state.userChats[cid] || {};
      if (act === "info") openCurrentChatInfo();
      else if (act === "shared_media") openSharedMediaGalleryModal(cid);
      else if (act === "label_chat") openAssignChatLabelsModal(cid);
      else if (act === "schedule_msg") openScheduleMessageModal(cid);
      else if (act === "select") enterMultiSelectMode();
      else if (act === "mute") {
        await update(ref(db, `userChats/${myUid}/${cid}`), { muted: !uc.muted });
        showToast(uc.muted ? "Notifications unmuted" : "Chat muted");
      } else if (act === "lock") {
        if (!state.appLockPin) {
          showToast("Set a 4-digit App Lock PIN first in Menu -> App & Chat Lock PIN.");
          openAppLockSettingsModal();
          return;
        }
        await update(ref(db, `userChats/${myUid}/${cid}`), { locked: !uc.locked });
        showToast(uc.locked ? "Chat unlocked" : "Chat locked behind PIN");
        if (!uc.locked) {
          state.activeChatId = null;
          $("activeChatView").classList.add("hidden");
          $("emptyChatState").classList.remove("hidden");
        }
      } else if (act === "disappear") openCurrentChatInfo();
      else if (act === "wallpaper") openWallpaperModal();
      else if (act === "export") exportActiveChatTxt();
      else if (act === "clear") {
        const updates = {};
        state.activeChatMessages.forEach((m) => { updates[`chats/${cid}/messages/${m.id}/hiddenFor/${myUid}`] = true; });
        if (Object.keys(updates).length) await update(ref(db), updates);
        showToast("Chat cleared for you.");
      }
    });

    /* ==================== QR GENERATOR & APP LOCK PIN ==================== */
    function generateDeterministicQrSvg(text) {
      let hash = 2166136261;
      for (let i = 0; i < text.length; i++) {
        hash ^= text.charCodeAt(i);
        hash = Math.imul(hash, 16777619);
      }
      const n = 21;
      let cells = "";
      const isFinder = (r, c) => (r < 7 && c < 7) || (r < 7 && c >= n - 7) || (r >= n - 7 && c < 7);
      for (let r = 0; r < n; r++) {
        for (let c = 0; c < n; c++) {
          let on = false;
          if (isFinder(r, c)) {
            const lr = r >= n - 7 ? r - (n - 7) : r;
            const lc = c >= n - 7 ? c - (n - 7) : c;
            on = lr === 0 || lr === 6 || lc === 0 || lc === 6 || (lr >= 2 && lr <= 4 && lc >= 2 && lc <= 4);
          } else {
            const v = (hash ^ (r * 73856093) ^ (c * 19349663) ^ text.charCodeAt((r + c) % text.length)) >>> 0;
            on = (v % 3) === 0;
          }
          if (on) cells += `<rect x="${c * 8 + 12}" y="${r * 8 + 12}" width="7.6" height="7.6" rx="1.2" fill="#111B21"/>`;
        }
      }
      return `<svg viewBox="0 0 ${n * 8 + 24} ${n * 8 + 24}" width="190" height="190" style="background:#fff; border-radius:14px; border:1px solid #E9EDEF;">${cells}</svg>`;
    }

    function openQrShareModal(subtitle, linkOrHandle, title = "Share QR Code") {
      const body = openModal(title, `
        <div style="text-align:center; padding:8px 0;">
          ${generateDeterministicQrSvg(linkOrHandle)}
          <div style="font-weight:700; font-size:1rem; margin-top:10px;">${escapeHtml(subtitle)}</div>
          <div style="font-size:0.78rem; color:var(--text-secondary); word-break:break-all; margin:6px 0 12px;">${escapeHtml(linkOrHandle)}</div>
          <button type="button" id="copyQrLinkBtn" class="btn-primary">Copy Link / Handle</button>
        </div>
      `);
      body.querySelector("#copyQrLinkBtn").onclick = () => {
        navigator.clipboard?.writeText(linkOrHandle);
        showToast("Copied to clipboard!");
      };
    }

    function openAppLockSettingsModal() {
      const hasPin = Boolean(state.appLockPin);
      const body = openModal("App & Chat Lock Security", `
        <form id="appLockSetupForm">
          <p style="margin-top:0; font-size:0.84rem; color:var(--text-secondary);">
            Protect your WhatsChat app and Locked Chats with a 4-digit PIN.
          </p>
          <div class="form-group">
            <label class="form-label">${hasPin ? "Change 4-Digit PIN" : "Set 4-Digit PIN"}</label>
            <input id="newPinInput" class="form-input" type="password" inputmode="numeric" minlength="4" maxlength="6" required placeholder="e.g. 1234" />
          </div>
          <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-primary" style="flex:1;">Save PIN</button>
            ${hasPin ? `<button type="button" id="disablePinBtn" class="btn-secondary" style="color:var(--danger);">Disable Lock</button>` : ""}
          </div>
        </form>
      `);
      body.querySelector("#appLockSetupForm").onsubmit = (e) => {
        e.preventDefault();
        const pin = body.querySelector("#newPinInput").value.trim();
        if (pin.length < 4) return showToast("PIN must be at least 4 digits.");
        state.appLockPin = pin;
        state.appUnlocked = true;
        localStorage.setItem("wc_applock_pin", pin);
        closeModal();
        showToast("App & Chat Lock PIN saved.");
      };
      const dis = body.querySelector("#disablePinBtn");
      if (dis) {
        dis.onclick = () => {
          state.appLockPin = "";
          localStorage.removeItem("wc_applock_pin");
          closeModal();
          showToast("Lock disabled.");
        };
      }
    }

    /* ==================== USERNAME SEARCH & FRIEND REQUESTS ==================== */
    $("usernameSearchForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const raw = $("searchUsernameInput").value.trim();
      const handle = normalizeUsername(raw);
      const box = $("searchUserResultBox");
      if (!handle) return;
      box.innerHTML = `<div style="font-size:0.84rem; color:var(--text-secondary);">Searching @${escapeHtml(handle)}...</div>`;
      try {
        const matches = [];
        const exactSnap = await get(ref(db, `usernames/${handle}`));
        if (exactSnap.exists()) {
          const uSnap = await get(ref(db, `users/${exactSnap.val()}`));
          if (uSnap.exists()) matches.push(uSnap.val());
        }
        const allUsersSnap = await get(ref(db, "users"));
        if (allUsersSnap.exists()) {
          Object.values(allUsersSnap.val()).forEach((u) => {
            if (!u || !u.uid || u.uid === state.user.uid) return;
            if (matches.some((m) => m.uid === u.uid)) return;
            const hay = `${u.username || ""} ${u.displayName || ""}`.toLowerCase();
            if (hay.includes(handle)) matches.push(u);
          });
        }
        const filtered = matches.filter((u) => u.uid !== state.user.uid).slice(0, 12);
        if (!filtered.length) {
          box.innerHTML = `<div class="auth-error">No user found for <strong>@${escapeHtml(handle)}</strong>.</div>`;
          return;
        }
        box.innerHTML = "";
        for (const targetUser of filtered) {
          state.usersCache[targetUser.uid] = targetUser;
          watchPresence(targetUser.uid);
          const alreadyFriend = Boolean(state.friends[targetUser.uid]);
          const sentSnap = await get(ref(db, `sentRequests/${state.user.uid}/${targetUser.uid}`));
          const alreadySent = sentSnap.exists();

          const card = document.createElement("div");
          card.className = "list-row";
          card.style.border = "1px solid var(--border-color)";
          card.style.borderRadius = "12px";
          card.style.marginBottom = "6px";
          card.innerHTML = `
            <div class="avatar avatar-sm"></div>
            <div class="row-main">
              <div class="row-title">${escapeHtml(targetUser.displayName)}</div>
              <div class="row-sub">@${escapeHtml(targetUser.username)}</div>
            </div>
            <button type="button" class="btn-primary req-act-btn" style="width:auto; min-height:34px; padding:0 12px; font-size:0.79rem;">
              ${alreadyFriend ? "Open Chat" : alreadySent ? "Requested" : "Send Request"}
            </button>
          `;
          renderAvatarInto(card.querySelector(".avatar"), targetUser.displayName, targetUser.photoURL);
          const btn = card.querySelector(".req-act-btn");
          if (alreadySent && !alreadyFriend) btn.disabled = true;
          btn.onclick = async () => {
            if (alreadyFriend) {
              const dmId = `dm_${[state.user.uid, targetUser.uid].sort().join("_")}`;
              switchNav("chats");
              openChat(dmId);
              return;
            }
            btn.disabled = true;
            await set(ref(db, `friendRequests/${targetUser.uid}/${state.user.uid}`), {
              fromUid: state.user.uid,
              fromUsername: state.profile.username,
              fromName: state.profile.displayName,
              fromPhoto: state.profile.photoURL || "",
              createdAt: Date.now()
            });
            await set(ref(db, `sentRequests/${state.user.uid}/${targetUser.uid}`), { createdAt: Date.now() });
            btn.textContent = "Requested";
            showToast(`Chat request sent to @${targetUser.username}`);
          };
          box.appendChild(card);
        }
      } catch (err) {
        box.innerHTML = `<div class="auth-error">${escapeHtml(err.message)}</div>`;
      }
    });

    function renderRequestsList() {
      const container = $("requestsListContainer");
      const items = Object.values(state.incomingRequests || {}).sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
      if (!items.length) {
        container.innerHTML = `<div style="padding:24px 16px; text-align:center; color:var(--text-secondary); font-size:0.85rem;">No incoming chat requests yet. Search any @username above to connect.</div>`;
        return;
      }
      container.innerHTML = "";
      items.forEach((req) => {
        const row = document.createElement("div");
        row.className = "list-row";
        row.innerHTML = `
          <div class="avatar avatar-sm"></div>
          <div class="row-main">
            <div class="row-title">${escapeHtml(req.fromName)}</div>
            <div class="row-sub">@${escapeHtml(req.fromUsername)}</div>
          </div>
          <div style="display:flex; gap:6px;">
            <button type="button" class="btn-primary accept-btn" style="width:auto; min-height:34px; padding:0 11px; font-size:0.78rem;">Accept</button>
            <button type="button" class="btn-secondary decline-btn" style="min-height:34px; padding:0 10px; font-size:0.78rem;">Decline</button>
          </div>
        `;
        renderAvatarInto(row.querySelector(".avatar"), req.fromName, req.fromPhoto);
        row.querySelector(".accept-btn").onclick = () => acceptFriendRequest(req);
        row.querySelector(".decline-btn").onclick = () => declineFriendRequest(req.fromUid);
        container.appendChild(row);
      });
    }

    async function acceptFriendRequest(req) {
      const myUid = state.user.uid;
      const peerUid = req.fromUid;
      const chatId = `dm_${[myUid, peerUid].sort().join("_")}`;
      const now = Date.now();
      await update(ref(db), {
        [`friends/${myUid}/${peerUid}`]: { addedAt: now },
        [`friends/${peerUid}/${myUid}`]: { addedAt: now },
        [`friendRequests/${myUid}/${peerUid}`]: null,
        [`sentRequests/${peerUid}/${myUid}`]: null,
        [`chats/${chatId}/meta`]: { type: "dm", createdAt: now, lastMessage: "Request accepted — start chatting!", lastMessageAt: now },
        [`chats/${chatId}/participants`]: { [myUid]: true, [peerUid]: true },
        [`userChats/${myUid}/${chatId}`]: { type: "dm", peerUid, unread: 0, updatedAt: now },
        [`userChats/${peerUid}/${chatId}`]: { type: "dm", peerUid: myUid, unread: 0, updatedAt: now }
      });
      await push(ref(db, `chats/${chatId}/messages`), {
        type: "system", text: `@${state.profile.username} accepted the chat request.`, senderId: myUid, createdAt: now
      });
      showToast(`Connected with @${req.fromUsername}!`);
      switchNav("chats");
      openChat(chatId);
    }

    async function declineFriendRequest(fromUid) {
      await update(ref(db), {
        [`friendRequests/${state.user.uid}/${fromUid}`]: null,
        [`sentRequests/${fromUid}/${state.user.uid}`]: null
      });
      showToast("Request declined.");
    }

    /* ==================== CHATS LIST, BROADCAST LISTS & CONVERSATION ==================== */
    function openCreateBroadcastModal() {
      const fIds = Object.keys(state.friends || {});
      if (!fIds.length) return showToast("Add friends first to create a Broadcast List.");
      const checks = fIds.map((u) => {
        const usr = state.usersCache[u] || { displayName: u, username: "user" };
        return `<label style="display:flex; align-items:center; gap:8px; padding:7px 0; border-bottom:1px solid var(--border-color);">
          <input type="checkbox" class="bc-member-chk" value="${escapeHtml(u)}" />
          <span><strong>${escapeHtml(usr.displayName)}</strong> (@${escapeHtml(usr.username)})</span>
        </label>`;
      }).join("");
      const body = openModal("New Broadcast List", `
        <form id="createBroadcastForm">
          <div class="form-group">
            <label class="form-label">Broadcast List Name</label>
            <input id="bcListNameIn" class="form-input" type="text" required maxlength="40" placeholder="e.g. Family Updates" />
          </div>
          <div class="form-group">
            <label class="form-label">Select Recipients (${fIds.length} friends)</label>
            <div style="max-height:175px; overflow:auto; border:1px solid var(--border-color); border-radius:10px; padding:6px 10px;">${checks}</div>
          </div>
          <button type="submit" class="btn-primary">Create Broadcast List</button>
        </form>
      `);
      body.querySelector("#createBroadcastForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#bcListNameIn").value.trim();
        const recipients = {};
        body.querySelectorAll(".bc-member-chk:checked").forEach((c) => { recipients[c.value] = true; });
        const count = Object.keys(recipients).length;
        if (!title || !count) return showToast("Enter a name and select at least 1 recipient.");
        const bcRef = push(ref(db, `broadcastLists/${state.user.uid}`));
        const bcId = `bc_${bcRef.key}`;
        const now = Date.now();
        await update(ref(db), {
          [`broadcastLists/${state.user.uid}/${bcId}`]: { id: bcId, title, recipients, createdAt: now },
          [`chats/${bcId}/meta`]: { type: "broadcast", title, lastMessage: `Broadcast list (${count} recipients)`, lastMessageAt: now },
          [`chats/${bcId}/participants`]: { [state.user.uid]: true },
          [`userChats/${state.user.uid}/${bcId}`]: { type: "broadcast", title, unread: 0, updatedAt: now }
        });
        closeModal();
        switchNav("chats");
        openChat(bcId);
        showToast(`Broadcast list "${title}" created!`);
      };
    }

    function renderChatList() {
      const container = $("chatListContainer");
      const q = ($("chatSearchInput").value || "").trim().toLowerCase();
      const entries = Object.entries(state.userChats || {}).map(([chatId, uc]) => {
        const meta = state.chatMetas[chatId] || {};
        const type = uc.type || meta.type || "dm";
        const peer = uc.peerUid ? state.usersCache[uc.peerUid] : null;
        const title = type === "dm"
          ? (peer?.displayName || `@${peer?.username || "Friend"}`)
          : (meta.title || uc.title || "Group Chat");
        const draft = state.drafts[chatId];
        const preview = draft ? `Draft: ${draft}` : (meta.lastMessage || "No messages yet");
        const updatedAt = meta.lastMessageAt || uc.updatedAt || 0;
        const pres = uc.peerUid ? state.presenceCache[uc.peerUid] : null;
        const isOnline = type === "dm" && isPeerStrictlyOnline(pres);
        return {
          chatId, uc, meta, type, peer, title, preview, updatedAt, isOnline,
          hasDraft: Boolean(draft),
          pinned: Boolean(uc.pinned), muted: Boolean(uc.muted),
          favorite: Boolean(uc.favorite), archived: Boolean(uc.archived),
          locked: Boolean(uc.locked), unread: Number(uc.unread || 0)
        };
      }).filter((item) => {
        if (item.type === "channel" || item.chatId.startsWith("ch_")) return false;
        if (state.chatFilter === "locked") {
          if (!item.locked) return false;
        } else if (state.chatFilter === "archived") {
          if (!item.archived || item.locked) return false;
        } else {
          if (item.archived || item.locked) return false;
          if (state.chatFilter === "unread" && item.unread <= 0) return false;
          else if (state.chatFilter === "labeled") {
            const chatLabels = item.uc.labels || {};
            if (state.selectedLabelFilter) {
              if (!chatLabels[state.selectedLabelFilter]) return false;
            } else if (!Object.keys(chatLabels).length) return false;
          }
          else if (state.chatFilter === "favorites" && !item.favorite) return false;
          else if (["dm", "group", "broadcast"].includes(state.chatFilter) && item.type !== state.chatFilter) return false;
        }
        if (q && !item.title.toLowerCase().includes(q) && !item.preview.toLowerCase().includes(q)) return false;
        return true;
      }).sort((a, b) => {
        if (a.pinned !== b.pinned) return a.pinned ? -1 : 1;
        return b.updatedAt - a.updatedAt;
      });

      if (!entries.length) {
        container.innerHTML = `<div style="padding:28px 16px; text-align:center; color:var(--text-secondary); font-size:0.85rem;">No conversations match this view.</div>`;
        return;
      }

      container.innerHTML = "";
      entries.forEach((item) => {
        const row = document.createElement("div");
        row.className = "list-row" + (state.activeChatId === item.chatId ? " active" : "");
        const pinSvg = item.pinned ? `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 17v5"/><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"/></svg>` : "";
        const muteSvg = item.muted ? `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>` : "";
        const isPeerBiz = Boolean(item.peer?.businessProfile?.isBusiness);
        const bizBadge = isPeerBiz ? `<span class="biz-mini-badge" title="Business Account">B</span>` : "";
        const lblIds = Object.keys(item.uc.labels || {}).filter((lid) => state.labels[lid]);
        const labelsHtml = lblIds.length ? `<div class="row-labels-strip">${lblIds.slice(0, 3).map((lid) => {
          const l = state.labels[lid];
          return `<span class="chat-label-pill" style="background:${escapeHtml(l.color)}20; color:${escapeHtml(l.color)};">${escapeHtml(l.name)}</span>`;
        }).join("")}</div>` : "";

        row.innerHTML = `
          <div class="avatar-wrap">
            <div class="avatar"></div>
            ${item.type === "dm" ? `<span class="presence-ring ${item.isOnline ? "online" : ""}"></span>` : ""}
          </div>
          <div class="row-main">
            <div class="row-top">
              <span class="row-title"><span>${escapeHtml(item.title)}</span>${bizBadge}</span>
              <span class="row-time ${item.unread > 0 ? "unread-time" : ""}">${formatTime(item.updatedAt)}</span>
            </div>
            <div class="row-sub">
              <span class="row-preview" style="${item.hasDraft ? "color:var(--wa-emerald); font-weight:600;" : ""}">${escapeHtml(item.preview)}</span>
              <span style="display:inline-flex; align-items:center; gap:5px;">
                ${muteSvg}${pinSvg}
                ${item.unread > 0 ? `<span class="unread-pill">${item.unread}</span>` : ""}
              </span>
            </div>
            ${labelsHtml}
          </div>
        `;
        const av = row.querySelector(".avatar");
        if (item.type === "dm") renderAvatarInto(av, item.title, item.peer?.photoURL);
        else if (item.type === "broadcast") av.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><circle cx="12" cy="12" r="2"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/></svg>`;
        else if (item.type === "community") av.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>`;
        else av.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>`;
        row.onclick = () => openChat(item.chatId);
        container.appendChild(row);
      });
    }

    function updatePinnedBanner() {
      const chatId = state.activeChatId;
      const meta = chatId ? (state.chatMetas[chatId] || {}) : {};
      const pin = meta.pinnedMessage;
      const bar = $("pinnedMessageBar");
      if (pin && pin.text) {
        $("pinnedMsgText").textContent = `${pin.senderName ? pin.senderName + ": " : ""}${pin.text}`;
        bar.classList.remove("hidden");
      } else {
        bar.classList.add("hidden");
      }
    }

    function updateBlockedComposerState() {
      const chatId = state.activeChatId;
      const composer = $("messageComposerForm");
      const banner = $("blockedBanner");
      if (!chatId) {
        banner.classList.add("hidden");
        composer.classList.remove("hidden");
        return;
      }
      const uc = state.userChats[chatId] || {};
      const meta = state.chatMetas[chatId] || {};
      const type = uc.type || meta.type || "dm";
      if (type === "dm" && uc.peerUid && state.blockedUsers[uc.peerUid]) {
        banner.textContent = "You blocked this contact. Open Contact Info to unblock.";
        banner.classList.remove("hidden");
        composer.classList.add("hidden");
        return;
      }
      if (type === "group" && meta.announcementOnly) {
        const myRole = state.activeGroupData?.members?.[state.user?.uid]?.role || "member";
        if (myRole !== "admin") {
          banner.textContent = "Only group admins can send messages in this group.";
          banner.classList.remove("hidden");
          composer.classList.add("hidden");
          return;
        }
      }
      if (type === "channel") {
        const ch = state.activeChannelData || state.channels[chatId] || {};
        const myUid = state.user?.uid;
        const isChanAdmin = Boolean(
          (ch.ownerUid && ch.ownerUid === myUid) ||
          (meta.ownerUid && meta.ownerUid === myUid) ||
          (ch.admins && ch.admins[myUid])
        );
        if (!isChanAdmin) {
          banner.textContent = "Only Channel Admins can post updates here. Followers can react with emojis.";
          banner.classList.remove("hidden");
          composer.classList.add("hidden");
          return;
        }
      }
      banner.classList.add("hidden");
      composer.classList.remove("hidden");
    }

    function updateActiveChatHeaderPresence() {
      const chatId = state.activeChatId;
      if (!chatId) return;
      const uc = state.userChats[chatId] || {};
      const meta = state.chatMetas[chatId] || {};
      const ch = state.activeChannelData || state.channels[chatId] || null;
      const type = (uc.type || meta.type || (chatId.startsWith("ch_") ? "channel" : "dm"));
      const statusEl = $("chatHeaderStatus");
      const dotEl = $("chatHeaderPresenceDot");
      const disSuffix = meta.disappearSec ? " · Disappearing ON" : "";

      if (type === "dm" && uc.peerUid) {
        const peer = state.usersCache[uc.peerUid];
        const pres = state.presenceCache[uc.peerUid];
        const online = isPeerStrictlyOnline(pres);
        const peerBiz = peer?.businessProfile?.isBusiness ? peer.businessProfile : null;
        const baseName = peerBiz?.businessName || (peer ? `${peer.displayName} (@${peer.username})` : "Direct Chat");
        $("chatHeaderName").innerHTML = escapeHtml(baseName) + (peerBiz ? ` <span class="biz-mini-badge" title="WhatsChat Business Account">B</span>` : "");
        renderAvatarInto($("chatHeaderAvatar"), baseName, peer?.photoURL);
        dotEl.classList.remove("hidden");
        dotEl.classList.toggle("online", online);
        statusEl.classList.toggle("online", online);
        const bizSuffix = peerBiz?.category ? ` · ${peerBiz.category}` : "";
        statusEl.textContent = (online ? "online" : `last seen ${formatLastSeen(pres?.lastSeen)}`) + bizSuffix + disSuffix;
        $("headerCopyInviteBtn").classList.add("hidden");
        $("headerVoiceCallBtn").classList.remove("hidden");
        $("headerVideoCallBtn").classList.remove("hidden");
        $("headerVoiceCallBtn").onclick = () => initiateCallWithPeer(uc.peerUid, false);
        $("headerVideoCallBtn").onclick = () => initiateCallWithPeer(uc.peerUid, true);
        if (state.call.active && state.call.role === "caller" && state.call.peerUid === uc.peerUid && !state.call.connectedAt) {
          const curTxt = $("callStatusText").textContent;
          if (curTxt === "Calling..." || curTxt === "Ringing...") {
            $("callStatusText").textContent = online ? "Ringing..." : "Calling...";
          }
        }
      } else {
        const titleText = ch?.title || meta.title || uc.title || "Conversation";
        const verifiedBadge = type === "channel" && ch?.verified ? ` <span class="biz-mini-badge" title="Verified Channel" style="background:#00A884;color:#fff;">✓</span>` : "";
        $("chatHeaderName").innerHTML = escapeHtml(titleText) + verifiedBadge;
        if (type === "channel" && ch?.iconUrl) {
          renderAvatarInto($("chatHeaderAvatar"), titleText, ch.iconUrl);
        } else {
          $("chatHeaderAvatar").textContent = (titleText || "G").slice(0, 1).toUpperCase();
        }
        dotEl.classList.add("hidden");
        statusEl.classList.remove("online");
        if (type === "broadcast") {
          const recCount = Object.keys(state.broadcastLists[chatId]?.recipients || {}).length;
          statusEl.textContent = `Broadcast List · ${recCount} recipient(s)`;
        } else if (type === "channel") {
          const fCount = Object.keys(ch?.followers || {}).length;
          const cat = ch?.category ? ` · ${ch.category}` : "";
          const vis = ch?.isPublic === false ? " · Private" : " · Public Channel";
          statusEl.textContent = `${fCount} follower(s)${cat}${vis} · Tap header to add subscribers & manage`;
        } else if (type === "community") {
          statusEl.textContent = "Community Announcement Channel";
        } else {
          statusEl.textContent = "Group Chat · Tap to view info & invite link" + disSuffix;
        }
        $("headerVoiceCallBtn").classList.add("hidden");
        $("headerVideoCallBtn").classList.add("hidden");
        $("headerCopyInviteBtn").classList.toggle("hidden", type !== "group" && type !== "channel");
      }
      updatePinnedBanner();
      updateBlockedComposerState();
    }

    function openChat(chatId) {
      if (!chatId) return;
      if (state.activeChatId && $("messageInput").value.trim()) {
        state.drafts[state.activeChatId] = $("messageInput").value.trim();
      } else if (state.activeChatId) {
        delete state.drafts[state.activeChatId];
      }

      state.activeChatId = chatId;
      state.editingMsg = null;
      state.replyTo = null;
      state.inChatSearchQuery = "";
      state.activeGroupData = null;
      state.activeChannelData = null;
      exitMultiSelectMode(false);
      $("replyPreviewBar").classList.add("hidden");
      $("chatSearchBar").classList.add("hidden");
      $("inChatSearchInput").value = "";

      const draft = state.drafts[chatId] || "";
      $("messageInput").value = draft;
      $("sendMsgBtn").classList.toggle("hidden", !draft);
      $("voiceRecordBtn").classList.toggle("hidden", Boolean(draft));

      $("emptyChatState").classList.add("hidden");
      $("activeChatView").classList.remove("hidden");
      $("appShell").classList.add("chat-open");

      if (firebaseReady && db && state.userChats[chatId]?.unread) {
        update(ref(db, `userChats/${state.user.uid}/${chatId}`), { unread: 0 }).catch(() => {});
      }
      if (state.userChats[chatId]?.updatedAt) {
        const ts = Number(state.userChats[chatId].updatedAt);
        state.lastNotifiedChatTs = state.lastNotifiedChatTs || {};
        state.lastNotifiedChatTs[chatId] = Math.max(state.lastNotifiedChatTs[chatId] || 0, ts);
        try { window.AndroidBridge?.markChatNotifiedTimestamp?.(chatId, ts); } catch (_) {}
      }
      if (state.msgUnsub) { state.msgUnsub(); state.msgUnsub = null; }
      if (state.typingUnsub) { state.typingUnsub(); state.typingUnsub = null; }
      if (state.groupUnsub) { state.groupUnsub(); state.groupUnsub = null; }
      if (state.channelUnsub) { state.channelUnsub(); state.channelUnsub = null; }

      const uc = state.userChats[chatId] || {};
      const meta = state.chatMetas[chatId] || {};
      const resolvedType = uc.type || meta.type || (chatId.startsWith("ch_") ? "channel" : "dm");
      if (firebaseReady && db) {
        if (resolvedType === "group") {
          state.groupUnsub = onValue(ref(db, `groups/${chatId}`), (gSnap) => {
            state.activeGroupData = gSnap.exists() ? gSnap.val() : null;
            if (state.activeGroupData?.members) {
              Object.keys(state.activeGroupData.members).forEach((mUid) => ensureUserCached(mUid));
            }
            updateBlockedComposerState();
          });
        } else if (resolvedType === "channel") {
          state.channelUnsub = onValue(ref(db, `channels/${chatId}`), (cSnap) => {
            state.activeChannelData = cSnap.exists() ? cSnap.val() : null;
            if (state.activeChannelData?.followers) {
              Object.keys(state.activeChannelData.followers).forEach((fUid) => ensureUserCached(fUid));
            }
            if (state.activeChannelData?.admins) {
              Object.keys(state.activeChannelData.admins).forEach((aUid) => ensureUserCached(aUid));
            }
            updateActiveChatHeaderPresence();
          });
        }
      }

      updateActiveChatHeaderPresence();
      renderChatList();

      const memCached = state.cachedChatMessages?.[chatId];
      if (Array.isArray(memCached)) {
        state.activeChatMessages = memCached;
        renderMessages();
      } else {
        state.activeChatMessages = [];
        renderMessages();
      }

      if (state.user?.uid) {
        idbGetKV(`msgs_${state.user.uid}_${chatId}`).then((savedMsgs) => {
          if (state.activeChatId === chatId && Array.isArray(savedMsgs) && savedMsgs.length) {
            if (!state.activeChatMessages.length || !state.isConnected) {
              state.cachedChatMessages[chatId] = savedMsgs;
              state.activeChatMessages = savedMsgs;
              renderMessages();
            }
          }
        }).catch(() => {});
      }

      $("scrollToBottomBtn").classList.add("hidden");

      if (!firebaseReady || !db) return;

      state.msgUnsub = onValue(query(ref(db, `chats/${chatId}/messages`), limitToLast(160)), (snap) => {
        const obj = snap.val() || {};
        const list = Object.entries(obj)
          .map(([id, m]) => ({ id, ...m }))
          .sort((a, b) => (a.createdAt || 0) - (b.createdAt || 0));
        if (list.length || !state.cachedChatMessages[chatId]?.length || state.isConnected) {
          state.activeChatMessages = list;
          state.cachedChatMessages[chatId] = list;
          if (state.user?.uid) idbSetKV(`msgs_${state.user.uid}_${chatId}`, list);
        }
        renderMessages();
        if (state.isConnected) {
          state.activeChatMessages.forEach((m) => {
            if (m.senderId && m.senderId !== state.user.uid && (!m.readBy || !m.readBy[state.user.uid])) {
              update(ref(db, `chats/${chatId}/messages/${m.id}/readBy`), { [state.user.uid]: Date.now() }).catch(() => {});
            }
          });
        }
      });

      state.typingUnsub = onValue(ref(db, `typing/${chatId}`), (snap) => {
        const val = snap.val() || {};
        const activePeers = Object.entries(val)
          .map(([uid, raw]) => {
            const ts = typeof raw === "object" && raw ? Number(raw.ts || 0) : Number(raw || 0);
            const mode = typeof raw === "object" && raw ? (raw.mode || "typing") : "typing";
            return { uid, ts, mode };
          })
          .filter((x) => x.uid !== state.user.uid && x.ts && (Date.now() - x.ts < 6000));
        if (activePeers.length) {
          const anyRec = activePeers.some((x) => x.mode === "recording");
          const names = activePeers.map((x) => state.usersCache[x.uid]?.displayName || "Someone").join(", ");
          $("chatHeaderStatus").textContent = `${names} ${anyRec ? "recording audio..." : "typing..."}`;
          $("chatHeaderStatus").classList.add("online");
        } else {
          updateActiveChatHeaderPresence();
        }
      });
    }

    $("headerSearchChatBtn").addEventListener("click", () => {
      const bar = $("chatSearchBar");
      bar.classList.toggle("hidden");
      if (!bar.classList.contains("hidden")) $("inChatSearchInput").focus();
      else {
        state.inChatSearchQuery = "";
        $("inChatSearchInput").value = "";
        renderMessages();
      }
    });
    $("inChatSearchInput").addEventListener("input", (e) => {
      state.inChatSearchQuery = (e.target.value || "").trim().toLowerCase();
      renderMessages();
    });
    $("closeChatSearchBtn").addEventListener("click", () => {
      $("chatSearchBar").classList.add("hidden");
      state.inChatSearchQuery = "";
      $("inChatSearchInput").value = "";
      renderMessages();
    });
    $("pinnedMessageBar").addEventListener("click", (e) => {
      if (e.target.closest("#unpinBannerBtn")) return;
      const pin = state.chatMetas[state.activeChatId]?.pinnedMessage;
      if (pin?.id) scrollToMessage(pin.id);
    });
    $("unpinBannerBtn").addEventListener("click", async () => {
      if (!state.activeChatId) return;
      await remove(ref(db, `chats/${state.activeChatId}/meta/pinnedMessage`));
      showToast("Pinned message removed.");
    });

    function scrollToMessage(msgId) {
      const el = document.querySelector(`[data-msg-id="${CSS.escape(msgId)}"]`);
      if (el) {
        el.scrollIntoView({ behavior: "smooth", block: "center" });
        el.classList.remove("flash-highlight");
        void el.offsetWidth;
        el.classList.add("flash-highlight");
      }
    }

    /* ==================== MESSAGES ENGINE, CONTEXT MENU & MULTI-SELECT ==================== */
    const QUICK_REACTIONS = ["👍", "❤️", "😂", "😮", "😢", "🙏"];

    function enterMultiSelectMode(initialId = null) {
      state.multiSelectMode = true;
      state.selectedMsgIds = new Set(initialId ? [initialId] : []);
      $("multiSelectBar").classList.remove("hidden");
      $("multiSelectCount").textContent = `${state.selectedMsgIds.size} selected`;
      renderMessages();
    }
    function exitMultiSelectMode(rerender = true) {
      state.multiSelectMode = false;
      state.selectedMsgIds.clear();
      $("multiSelectBar").classList.add("hidden");
      if (rerender && state.activeChatId) renderMessages();
    }
    $("multiCancelBtn").addEventListener("click", () => exitMultiSelectMode(true));
    $("multiCopyBtn").addEventListener("click", () => {
      const txt = state.activeChatMessages
        .filter((m) => state.selectedMsgIds.has(m.id))
        .map((m) => `${m.senderName}: ${m.text || m.pollQuestion || m.eventTitle || "[Media]"}`)
        .join("\n");
      if (txt) navigator.clipboard?.writeText(txt);
      showToast("Copied selected messages!");
      exitMultiSelectMode(true);
    });
    $("multiStarBtn").addEventListener("click", async () => {
      const msgs = state.activeChatMessages.filter((m) => state.selectedMsgIds.has(m.id));
      for (const m of msgs) await toggleStarMessage(m, true);
      showToast(`${msgs.length} message(s) starred!`);
      exitMultiSelectMode(true);
    });
    $("multiForwardBtn").addEventListener("click", () => {
      const msgs = state.activeChatMessages.filter((m) => state.selectedMsgIds.has(m.id) && !m.viewOnce);
      if (!msgs.length) return;
      openForwardMessageModal(msgs);
    });
    $("multiDeleteBtn").addEventListener("click", async () => {
      const cid = state.activeChatId;
      if (!cid || !state.selectedMsgIds.size) return;
      const selectedMsgs = state.activeChatMessages.filter((m) => state.selectedMsgIds.has(m.id));
      if (!selectedMsgs.length) return;
      const canDeleteForEveryone = selectedMsgs.every((m) => m.senderId === state.user.uid && !m.deletedForEveryone);
      const body = openModal(`Delete ${selectedMsgs.length} Message${selectedMsgs.length > 1 ? "s" : ""}`, `
        <p style="margin-top:0; font-size:0.86rem; color:var(--text-secondary);">Choose how to delete the selected message${selectedMsgs.length > 1 ? "s" : ""}:</p>
        <div style="display:flex; flex-direction:column; gap:8px;">
          <button type="button" id="multiDelMeBtn" class="btn-secondary">Delete for Me</button>
          ${canDeleteForEveryone ? `<button type="button" id="multiDelEveryoneBtn" class="btn-primary" style="background:var(--danger);">Delete for Everyone</button>` : ""}
        </div>
      `);
      body.querySelector("#multiDelMeBtn").onclick = async () => {
        const updates = {};
        selectedMsgs.forEach((m) => {
          updates[`chats/${cid}/messages/${m.id}/hiddenFor/${state.user.uid}`] = true;
        });
        if (Object.keys(updates).length) await update(ref(db), updates);
        closeModal();
        showToast("Selected messages deleted for you.");
        exitMultiSelectMode(true);
      };
      const evBtn = body.querySelector("#multiDelEveryoneBtn");
      if (evBtn) {
        evBtn.onclick = async () => {
          for (const m of selectedMsgs) {
            await performDeleteForEveryone(m);
          }
          closeModal();
          showToast("Deleted for everyone.");
          exitMultiSelectMode(true);
        };
      }
    });

    async function shareBinaryExternally(blobOrUrl, fileName, mimeType, caption = "") {
      try {
        if (!blobOrUrl) return false;
        let blob = null;
        if (blobOrUrl instanceof Blob) {
          blob = blobOrUrl;
        } else if (typeof blobOrUrl === "string") {
          if (/^https?:\/\//i.test(blobOrUrl) && window.AndroidBridge?.downloadRemoteUrl) {
            return Boolean(window.AndroidBridge.downloadRemoteUrl(blobOrUrl, fileName, mimeType));
          }
          const resp = await fetch(blobOrUrl);
          if (resp.ok) blob = await resp.blob();
        }
        if (blob instanceof Blob && blob.size > 0) {
          if (window.AndroidBridge?.beginShareMediaChunked && window.AndroidBridge?.appendSaveVideoChunk && window.AndroidBridge?.finishShareMediaChunked) {
            const shareId = window.AndroidBridge.beginShareMediaChunked(fileName, mimeType || blob.type || "application/octet-stream");
            if (shareId) {
              const CHUNK_SIZE = 393216;
              for (let off = 0; off < blob.size; off += CHUNK_SIZE) {
                const buf = await blob.slice(off, Math.min(blob.size, off + CHUNK_SIZE)).arrayBuffer();
                if (!window.AndroidBridge.appendSaveVideoChunk(shareId, arrayBufferToBase64(buf))) {
                  throw new Error("Chunk write failed");
                }
              }
              if (window.AndroidBridge.finishShareMediaChunked(shareId)) return true;
            }
          }
          if (window.AndroidBridge?.shareMediaFile && blob.size <= 4 * 1024 * 1024) {
            const dataUrl = await new Promise((resolve, reject) => {
              const r = new FileReader();
              r.onload = () => resolve(String(r.result || ""));
              r.onerror = () => reject(new Error("Read error"));
              r.readAsDataURL(blob);
            });
            if (dataUrl && window.AndroidBridge.shareMediaFile(dataUrl, fileName, mimeType || blob.type || "application/octet-stream")) {
              return true;
            }
          }
          if (navigator.share) {
            const file = new File([blob], fileName, { type: mimeType || blob.type || "application/octet-stream" });
            if (!navigator.canShare || navigator.canShare({ files: [file] })) {
              await navigator.share({ files: [file], title: fileName, text: caption || undefined });
              return true;
            }
          }
        }
        return await triggerSafeFileDownload(blob || blobOrUrl, fileName, mimeType);
      } catch (err) {
        if (err?.name === "AbortError") return false;
        showToast("Could not share file.");
        return false;
      }
    }

    async function shareMessageExternally(m) {
      if (!m || m.viewOnce || m.deletedForEveryone) return;
      try {
        const directUrl = safeMediaUrl(m.mediaUrl);
        if (m.type === "image" || m.type === "video" || m.type === "audio" || m.type === "document") {
          const fallbackExt = m.type === "video" ? "mp4" : m.type === "image" ? "jpg" : m.type === "audio" ? "webm" : "bin";
          const defaultMime = m.type === "video" ? "video/mp4" : m.type === "image" ? "image/jpeg" : m.type === "audio" ? "audio/webm" : "application/octet-stream";
          const fileName = m.fileName || `WhatsChat_${m.type}_${Date.now()}.${fallbackExt}`;
          const mime = m.mimeType || defaultMime;
          let src = directUrl;
          if (!src && m.mediaBlobId) {
            showToast("Preparing file to share...");
            src = (await getCachedBlobLocally(m.mediaBlobId).catch(() => null)) || (await resolvePlayableMediaUrl(m));
          }
          if (src) {
            await shareBinaryExternally(src, fileName, mime, m.text || "");
            return;
          }
        }
        const text = m.text || m.pollQuestion || m.eventTitle || m.productTitle || "";
        if (!text) return showToast("Nothing to share.");
        if (window.AndroidBridge?.shareWhatsApp) {
          window.AndroidBridge.shareWhatsApp(text);
          return;
        }
        if (navigator.share) {
          await navigator.share({ text });
          return;
        }
        await navigator.clipboard?.writeText(text);
        showToast("Copied to share!");
      } catch (err) {
        if (err?.name !== "AbortError") showToast("Share failed.");
      }
    }

    function openMessageContextMenu(m, anchorEl, point = null) {
      const menu = $("msgContextMenu");
      window.__wcMenuOpenedAt = Date.now();
      const isOut = m.senderId === state.user.uid;
      const isStarred = Boolean(state.starredMessages[`${state.activeChatId}_${m.id}`]);
      if (m.deletedForEveryone) {
        menu.innerHTML = `
          <button type="button" class="dropdown-item" data-mact="delete_me" style="color:var(--danger);"><span>Delete for Me</span></button>
        `;
      } else {
        menu.innerHTML = `
          <div class="ctx-quick-reacts">
            ${QUICK_REACTIONS.map((em) => `<button type="button" class="ctx-react-btn" data-rx="${em}">${em}</button>`).join("")}
          </div>
          <button type="button" class="dropdown-item" data-mact="reply"><span>Reply</span></button>
          ${m.text ? `<button type="button" class="dropdown-item" data-mact="copy"><span>Copy</span></button>` : ""}
          ${!m.viewOnce ? `<button type="button" class="dropdown-item" data-mact="forward"><span>Forward</span></button>` : ""}
          ${!m.viewOnce ? `<button type="button" class="dropdown-item" data-mact="share"><span>Share</span></button>` : ""}
          <button type="button" class="dropdown-item" data-mact="star"><span>${isStarred ? "Unstar" : "Star"}</span></button>
          <button type="button" class="dropdown-item" data-mact="pin"><span>Pin</span></button>
          ${isOut ? `<button type="button" class="dropdown-item" data-mact="info"><span>Message Info</span></button>` : ""}
          ${isOut && m.type === "text" ? `<button type="button" class="dropdown-item" data-mact="edit"><span>Edit</span></button>` : ""}
          <button type="button" class="dropdown-item" data-mact="select"><span>Select</span></button>
          <div class="dropdown-divider"></div>
          <button type="button" class="dropdown-item" data-mact="delete_me" style="color:var(--danger);"><span>Delete for Me</span></button>
          ${isOut ? `<button type="button" class="dropdown-item" data-mact="delete_everyone" style="color:var(--danger); font-weight:700;"><span>Delete for Everyone</span></button>` : ""}
        `;
      }

      const rect = anchorEl.getBoundingClientRect();
      menu.classList.remove("hidden");
      const mw = Math.max(205, menu.offsetWidth || 210);
      const mh = Math.max(80, menu.offsetHeight || 360);
      const baseLeft = point ? (isOut ? point.x - mw + 20 : point.x - 20) : (isOut ? rect.right - mw : rect.left);
      const baseTop = point ? point.y + 8 : rect.bottom + 4;
      const left = Math.max(10, Math.min(window.innerWidth - mw - 10, baseLeft));
      const top = Math.max(10, Math.min(window.innerHeight - mh - 10, baseTop));
      menu.style.left = `${left}px`;
      menu.style.top = `${top}px`;

      menu.querySelectorAll("[data-rx]").forEach((b) => {
        b.onclick = (ev) => { ev.stopPropagation(); menu.classList.add("hidden"); toggleReaction(m.id, b.getAttribute("data-rx")); };
      });
      menu.querySelectorAll("[data-mact]").forEach((b) => {
        b.onclick = async (ev) => {
          ev.stopPropagation();
          menu.classList.add("hidden");
          const act = b.getAttribute("data-mact");
          if (act === "reply") setReplyTo(m);
          else if (act === "copy") { navigator.clipboard?.writeText(m.text || ""); showToast("Copied!"); }
          else if (act === "forward") openForwardMessageModal([m]);
          else if (act === "share") await shareMessageExternally(m);
          else if (act === "star") toggleStarMessage(m);
          else if (act === "pin") pinMessageToChat(m);
          else if (act === "info") openMessageInfoModal(m);
          else if (act === "edit") startEditMessage(m);
          else if (act === "select") enterMultiSelectMode(m.id);
          else if (act === "delete_me") await performDeleteForMe(m);
          else if (act === "delete_everyone") {
            await performDeleteForEveryone(m);
            showToast("Deleted for everyone.");
          }
          else if (act === "delete") openDeleteMessageModal(m);
        };
      });
    }

    function openVideoOptionsMenu(msgOrId, anchorEl) {
      const m = (typeof msgOrId === "string"
        ? state.activeChatMessages.find((x) => x.id === msgOrId)
        : (state.activeChatMessages.find((x) => x.id === msgOrId?.id) || msgOrId));
      if (!m || m.deletedForEveryone) return;
      const menu = $("msgContextMenu");
      window.__wcMenuOpenedAt = Date.now();
      const dlKey = m.mediaBlobId || m.id || "";
      const isDl = Boolean(state.activeVideoDownloads?.[dlKey]);
      menu.innerHTML = `
        <button type="button" class="dropdown-item" data-vact="download">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          <span>${isDl ? "Downloading..." : "Download"}</span>
        </button>
        <button type="button" class="dropdown-item" data-vact="share">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
          <span>Share</span>
        </button>
        <button type="button" class="dropdown-item" data-vact="forward">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 17 20 12 15 7"/><path d="M4 18v-2a4 4 0 0 1 4-4h12"/></svg>
          <span>Forward</span>
        </button>
        <div class="dropdown-divider"></div>
        <button type="button" class="dropdown-item" data-vact="delete" style="color:var(--danger); font-weight:600;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
          <span>Delete</span>
        </button>
      `;
      const rect = anchorEl.getBoundingClientRect();
      menu.classList.remove("hidden");
      const mw = Math.max(185, menu.offsetWidth || 190);
      const mh = Math.max(120, menu.offsetHeight || 168);
      const isOut = m.senderId === state.user.uid;
      const baseLeft = isOut ? rect.right - mw : rect.left;
      const baseTop = rect.bottom + 4;
      const left = Math.max(10, Math.min(window.innerWidth - mw - 10, baseLeft));
      const top = Math.max(10, Math.min(window.innerHeight - mh - 10, baseTop));
      menu.style.left = `${left}px`;
      menu.style.top = `${top}px`;

      menu.querySelectorAll("[data-vact]").forEach((btn) => {
        btn.onclick = async (ev) => {
          ev.stopPropagation();
          menu.classList.add("hidden");
          const act = btn.getAttribute("data-vact");
          if (act === "download") {
            const rowEl = anchorEl.closest("[data-msg-id]");
            await downloadChatVideo(m, rowEl);
          } else if (act === "share") {
            await shareMessageExternally(m);
          } else if (act === "forward") {
            openForwardMessageModal([m]);
          } else if (act === "delete") {
            openDeleteMessageModal(m);
          }
        };
      });
    }

    function openMessageInfoModal(m) {
      const readEntries = Object.entries(m.readBy || {}).filter(([u]) => u !== m.senderId);
      const html = readEntries.length
        ? readEntries.map(([u, ts]) => {
            const usr = state.usersCache[u] || { displayName: u, username: "" };
            return `<div class="list-row" style="cursor:default;">
              <div class="row-main"><div class="row-title">${escapeHtml(usr.displayName)}</div><div class="row-sub">@${escapeHtml(usr.username)}</div></div>
              <span style="font-size:0.78rem; color:var(--wa-blue-tick); font-weight:600;">${typeof ts === "number" ? formatLastSeen(ts) : "Read"}</span>
            </div>`;
          }).join("")
        : `<div style="padding:12px 0; color:var(--text-secondary); font-size:0.86rem;">Delivered — not read yet.</div>`;
      openModal("Message Info", `
        <div style="background:var(--bg-header); padding:10px 12px; border-radius:10px; margin-bottom:12px; font-size:0.86rem;">
          ${escapeHtml(m.text || m.pollQuestion || m.eventTitle || `[${m.type || "Media"}]`)}
          <div style="font-size:0.72rem; color:var(--text-muted); margin-top:4px;">Sent ${formatLastSeen(m.createdAt)}</div>
        </div>
        <div class="form-label">Read By</div>
        ${html}
      `);
    }

    function renderMessages() {
      const feed = $("messagesFeed");
      const sameChat = feed.dataset.renderedChatId === (state.activeChatId || "");
      const preservedVideoRows = new Map();
      const prevMediaState = {};
      if (!sameChat) {
        feed.querySelectorAll("[data-blob-id]").forEach((h) => {
          if (typeof h._blobUnsub === "function") { try { h._blobUnsub(); } catch (_) {} h._blobUnsub = null; }
        });
        feed.innerHTML = "";
        feed.dataset.renderedChatId = state.activeChatId || "";
      } else {
        Array.from(feed.children).forEach((rowEl) => {
          const mid = rowEl.getAttribute("data-msg-id");
          const vKey = rowEl.getAttribute("data-video-msg-key");
          if (mid && vKey && (rowEl.querySelector("video") || rowEl.querySelector("[data-blob-kind='video']"))) {
            preservedVideoRows.set(mid, rowEl);
          }
          const vid = rowEl.querySelector("video");
          if (mid && vid && (vid.currentTime > 0 || !vid.paused)) {
            prevMediaState[mid] = {
              currentTime: vid.currentTime || 0,
              playing: !vid.paused && !vid.ended,
              rate: vid.playbackRate || 1
            };
          }
        });
      }
      if (Array.isArray(state.activeFeedBlobUnsubs)) {
        state.activeFeedBlobUnsubs.forEach((fn) => { try { fn(); } catch (_) {} });
      }
      state.activeFeedBlobUnsubs = [];
      const wasAtBottom = feed.scrollHeight - feed.scrollTop - feed.clientHeight < 140;
      const nextChildren = [];
      const chatMeta = state.chatMetas[state.activeChatId] || {};
      const isGroup = (state.userChats[state.activeChatId]?.type || chatMeta.type) !== "dm";
      const now = Date.now();
      const q = state.inChatSearchQuery || "";
      let searchHits = 0;
      let lastDateLabel = "";

      state.activeChatMessages.forEach((m) => {
        if (m.hiddenFor && m.hiddenFor[state.user.uid]) return;
        if (m.disappearAt && now > Number(m.disappearAt)) return;

        const dLabel = formatDateLabel(m.createdAt);
        if (dLabel && dLabel !== lastDateLabel) {
          lastDateLabel = dLabel;
          const div = document.createElement("div");
          div.className = "date-divider";
          div.textContent = dLabel;
          nextChildren.push(div);
        }

        if (m.type === "system") {
          const s = document.createElement("div");
          s.className = "msg-row sys";
          s.innerHTML = `<div class="sys-pill">${escapeHtml(m.text)}</div>`;
          nextChildren.push(s);
          return;
        }

        const isOut = m.senderId === state.user.uid;
        const directUrlCheck = safeMediaUrl(m.mediaUrl);
        const videoMsgKey = (!m.deletedForEveryone && !m.viewOnce && m.type === "video")
          ? (directUrlCheck ? ("direct:" + directUrlCheck) : (m.mediaBlobId ? ("blob:" + m.mediaBlobId) : ""))
          : "";

        if (videoMsgKey && preservedVideoRows.has(m.id)) {
          const prevRow = preservedVideoRows.get(m.id);
          if (
            prevRow.getAttribute("data-video-msg-key") === videoMsgKey &&
            prevRow.getAttribute("data-video-text") === String(m.text || "") &&
            prevRow.getAttribute("data-video-edited") === String(m.editedAt || 0) &&
            (prevRow.getAttribute("data-multi") === "1") === Boolean(state.multiSelectMode)
          ) {
            prevRow.classList.toggle("selected-msg", state.selectedMsgIds.has(m.id));
            let isHit = false;
            if (q) {
              const hay = `${m.text || ""} ${m.fileName || ""}`.toLowerCase();
              if (hay.includes(q)) { isHit = true; searchHits++; }
            }
            prevRow.classList.toggle("search-hit", isHit);

            const metaEl = prevRow.querySelector(".msg-meta");
            if (metaEl) {
              const isStarred = Boolean(state.starredMessages[`${state.activeChatId}_${m.id}`]);
              const editedBadge = m.editedAt ? `<span>Edited</span>` : "";
              const starBadge = isStarred ? `<span>★</span>` : "";
              const disBadge = m.disappearAt ? `<span>⏱</span>` : "";
              const readCount = m.readBy ? Object.keys(m.readBy).filter((u) => u !== m.senderId).length : 0;
              const ticks = isOut ? `<span class="ticks ${readCount > 0 ? "read" : ""}">✓✓</span>` : "";
              metaEl.innerHTML = `${disBadge}${starBadge}${editedBadge}<span>${formatTime(m.createdAt)}</span>${ticks}`;
            }

            const oldStrip = prevRow.querySelector(".reaction-strip");
            if (oldStrip) oldStrip.remove();
            const activeChatMeta = state.chatMetas[state.activeChatId] || {};
            const activeUc = state.userChats[state.activeChatId] || {};
            const isChannelFeed = (activeUc.type || activeChatMeta.type) === "channel" || String(state.activeChatId || "").startsWith("ch_");
            if ((m.reactions && Object.keys(m.reactions).length) || isChannelFeed) {
              const counts = {}, mine = {};
              Object.entries(m.reactions || {}).forEach(([uid, em]) => {
                if (!em) return;
                counts[em] = (counts[em] || 0) + 1;
                if (uid === state.user.uid) mine[em] = true;
              });
              const strip = document.createElement("div");
              strip.className = "reaction-strip";
              Object.entries(counts).forEach(([em, cnt]) => {
                const pill = document.createElement("button");
                pill.type = "button";
                pill.className = "reaction-pill" + (mine[em] ? " mine" : "");
                pill.textContent = cnt > 1 ? `${em} ${cnt}` : em;
                pill.onclick = () => toggleReaction(m.id, em);
                strip.appendChild(pill);
              });
              if (isChannelFeed) {
                ["👍", "❤️", "😂", "🙏", "🔥"].forEach((quickEm) => {
                  if (!counts[quickEm]) {
                    const qBtn = document.createElement("button");
                    qBtn.type = "button";
                    qBtn.className = "reaction-pill";
                    qBtn.style.opacity = "0.72";
                    qBtn.title = "React to channel post";
                    qBtn.textContent = quickEm;
                    qBtn.onclick = () => toggleReaction(m.id, quickEm);
                    strip.appendChild(qBtn);
                  }
                });
              }
              prevRow.appendChild(strip);
            }

            nextChildren.push(prevRow);
            return;
          }
        }

        const row = document.createElement("div");
        row.className = "msg-row " + (isOut ? "out" : "in") + (state.selectedMsgIds.has(m.id) ? " selected-msg" : "");
        row.setAttribute("data-msg-id", m.id);
        if (videoMsgKey) {
          row.setAttribute("data-video-msg-key", videoMsgKey);
          row.setAttribute("data-video-text", String(m.text || ""));
          row.setAttribute("data-video-edited", String(m.editedAt || 0));
          row.setAttribute("data-multi", state.multiSelectMode ? "1" : "0");
        }

        if (q) {
          const hay = `${m.text || ""} ${m.fileName || ""} ${m.pollQuestion || ""} ${m.eventTitle || ""} ${m.contactName || ""}`.toLowerCase();
          if (hay.includes(q)) { row.classList.add("search-hit"); searchHits++; }
        }

        const bubble = document.createElement("div");
        bubble.className = "msg-bubble";

        let innerHtml = "";
        if (!isOut && isGroup) {
          innerHtml += `<div class="msg-sender">${escapeHtml(m.senderName || "@user")}</div>`;
        }

        const attachLongPressToBubble = (targetBubble, msgItem) => {
          targetBubble.style.webkitTouchCallout = "none";
          let lpTimer = null;
          let lpTriggeredAt = 0;
          let startX = 0, startY = 0;
          const clearLp = () => {
            if (lpTimer) { clearTimeout(lpTimer); lpTimer = null; }
          };
          targetBubble.addEventListener("pointerdown", (ev) => {
            if (state.multiSelectMode) return;
            if (ev.pointerType === "mouse" && ev.button !== 0) return;
            if (ev.target && ev.target.closest("button, a, input, textarea, .reaction-pill")) return;
            clearLp();
            startX = ev.clientX;
            startY = ev.clientY;
            lpTimer = setTimeout(() => {
              lpTimer = null;
              lpTriggeredAt = Date.now();
              try { window.getSelection()?.removeAllRanges?.(); } catch (_) {}
              openMessageContextMenu(msgItem, targetBubble, { x: startX, y: startY });
            }, 460);
          });
          targetBubble.addEventListener("pointermove", (ev) => {
            if (lpTimer && Math.hypot(ev.clientX - startX, ev.clientY - startY) > 10) clearLp();
          });
          targetBubble.addEventListener("pointerup", clearLp);
          targetBubble.addEventListener("pointercancel", clearLp);
          targetBubble.addEventListener("click", (ev) => {
            if (lpTriggeredAt && Date.now() - lpTriggeredAt < 700) {
              ev.preventDefault();
              ev.stopPropagation();
            }
          }, true);
          targetBubble.addEventListener("contextmenu", (ev) => {
            if (state.multiSelectMode) return;
            ev.preventDefault();
            ev.stopPropagation();
            lpTriggeredAt = Date.now();
            openMessageContextMenu(msgItem, targetBubble, { x: ev.clientX, y: ev.clientY });
          });
        };

        if (m.deletedForEveryone) {
          const deletedLabel = isOut ? "You deleted this message" : "This message was deleted";
          innerHtml += `<div class="msg-deleted"><span style="opacity:0.8; margin-right:5px;">🚫</span>${deletedLabel}</div>`;
          innerHtml += `<div class="msg-meta"><span>${formatTime(m.createdAt)}</span></div>`;
          bubble.innerHTML = innerHtml;
          attachLongPressToBubble(bubble, m);
          row.appendChild(bubble);
          nextChildren.push(row);
          return;
        }

        innerHtml += `<button type="button" class="msg-chevron-btn" aria-label="Message Options"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="6 9 12 15 18 9"/></svg></button>`;

        if (m.isAutoReply) innerHtml += `<div class="msg-auto-tag">Business Auto-Reply</div>`;
        if (m.forwarded) innerHtml += `<div class="msg-forwarded">Forwarded</div>`;
        if (m.replyTo && m.replyTo.text) {
          innerHtml += `<div class="reply-quote" data-jump-id="${escapeHtml(m.replyTo.id || "")}"><strong>${escapeHtml(m.replyTo.senderName || "")}</strong><div>${escapeHtml(m.replyTo.text.slice(0, 90))}</div></div>`;
        }

        const sizeLabel = m.fileSize ? formatBytes(m.fileSize) : (m.type === "video" ? "Video" : "Photo");
        const renderMediaLoaderMarkup = (kindLabel) => {
          const isVid = kindLabel === "video";
          const centerIcon = isVid
            ? `<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><polygon points="7 4 20 12 7 20 7 4"/></svg>`
            : `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v12"/><polyline points="7 11 12 16 17 11"/><path d="M5 20h14"/></svg>`;
          const shouldAuto = state.autoDownloadMedia && !state.blobPausedIds.has(m.mediaBlobId);
          return `
            <div class="wa-media-placeholder" data-size-label="${escapeHtml(sizeLabel)}" data-fname="${escapeHtml(m.fileName || "")}">
              <button type="button" class="wa-media-center-btn" aria-label="Load media">${centerIcon}</button>
              <div class="wa-media-bottom-strip">
                <button type="button" class="wa-dl-pill${shouldAuto ? " hidden" : ""}" aria-label="Download media">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 3v12"/><polyline points="7 11 12 16 17 11"/><path d="M5 20h14"/></svg>
                  <span>${escapeHtml(sizeLabel)}</span>
                </button>
                <div class="wa-dl-ring-wrap${shouldAuto ? "" : " hidden"}">
                  <svg class="wa-dl-ring-svg" viewBox="0 0 36 36"><circle class="wa-dl-ring-track" cx="18" cy="18" r="15"/><circle class="wa-dl-ring-prog" cx="18" cy="18" r="15" stroke-dasharray="94.25" stroke-dashoffset="94.25"/></svg>
                  <button type="button" class="wa-cancel-x" title="Stop loading" aria-label="Stop loading">✕</button>
                </div>
                <span class="wa-dl-eta${shouldAuto ? "" : " hidden"}">0%</span>
              </div>
            </div>
          `;
        };
        const buildVoicePlayerShell = (audioSrc = "") => {
          const senderUsr = m.senderId === state.user.uid ? state.profile : (state.usersCache[m.senderId] || {});
          const avName = senderUsr?.displayName || m.senderName || "U";
          const avPhoto = safeMediaUrl(senderUsr?.photoURL || "");
          const avInner = avPhoto
            ? `<img src="${escapeHtml(avPhoto)}" alt="${escapeHtml(avName)}" />`
            : escapeHtml((avName[0] || "U").toUpperCase());
          const barsHtml = [32,58,76,44,88,64,40,92,70,50,82,95,60,38,74,86,52,42,68,90,62,48,80,55,36,64,46,34]
            .map((h) => `<span class="wa-wave-bar" style="height:${Math.round((h / 100) * 21)}px;"></span>`).join("");
          return `
            <div class="wa-voice-avwrap">
              <div class="avatar">${avInner}</div>
              <span class="wa-voice-micbadge"><svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/></svg></span>
            </div>
            <button type="button" class="wa-voice-playbtn" aria-label="Play voice message">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
            </button>
            <div class="wa-voice-mid">
              <div class="wa-wave-bars">${barsHtml}</div>
              <div class="wa-voice-subrow">
                <span class="wa-voice-dur">0:00</span>
                <button type="button" class="voice-speed-btn">1x</button>
              </div>
            </div>
            ${audioSrc ? `<audio src="${escapeHtml(audioSrc)}" preload="metadata"></audio>` : ""}
          `;
        };

        const directUrl = safeMediaUrl(m.mediaUrl);
        if (m.viewOnce) {
          const openedByMe = Boolean(m.viewOnceOpened && m.viewOnceOpened[state.user.uid]);
          const openedByOther = Boolean(isOut && m.viewOnceOpened && Object.keys(m.viewOnceOpened).some((u) => u !== state.user.uid));
          if (openedByMe || openedByOther) {
            innerHtml += `<div class="view-once-pill opened">Opened</div>`;
          } else {
            innerHtml += `<button type="button" class="view-once-pill view-once-trigger">1 · View Once ${m.type === "video" ? "Video" : "Photo"}</button>`;
          }
        } else if (m.type === "sticker") {
          innerHtml += m.stickerSvg ? `<div class="msg-sticker">${m.stickerSvg}</div>` : `<div style="font-size:3.2rem; line-height:1.1; padding:4px 8px;">${escapeHtml(m.stickerEmoji || "✨")}</div>`;
          if (!isOut) autoSaveItemToDeviceFolder(m, m.stickerSvg || "").catch(() => {});
        } else if (m.type === "image") {
          if (directUrl) {
            innerHtml += `<div class="msg-media"><img src="${escapeHtml(directUrl)}" alt="Photo" data-lightbox="${escapeHtml(directUrl)}" /></div>`;
            if (!isOut) autoSaveItemToDeviceFolder(m, directUrl).catch(() => {});
          } else if (m.mediaBlobId) {
            const readyImg = state.blobObjectUrls[m.mediaBlobId] || "";
            innerHtml += readyImg
              ? `<div class="msg-media" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="image" data-mime="${escapeHtml(m.mimeType || "image/jpeg")}" data-preloaded="1"><img src="${escapeHtml(readyImg)}" alt="Photo" data-lightbox="${escapeHtml(readyImg)}" /></div>`
              : `<div class="msg-media" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="image" data-mime="${escapeHtml(m.mimeType || "image/jpeg")}" data-fsize="${Number(m.fileSize || 0)}" data-fname="${escapeHtml(m.fileName || "")}">${renderMediaLoaderMarkup("image")}</div>`;
          }
        } else if (m.type === "video") {
          if (directUrl) innerHtml += `<div class="msg-media"><video src="${escapeHtml(directUrl)}" controls playsinline preload="metadata"></video><span class="wa-vid-dur-badge hidden"></span></div>`;
          else if (m.mediaBlobId) {
            const readyUrl = state.blobObjectUrls[m.mediaBlobId] || "";
            innerHtml += readyUrl
              ? `<div class="msg-media" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="video" data-mime="${escapeHtml(m.mimeType || "video/mp4")}" data-preloaded="1"><video src="${escapeHtml(readyUrl)}" controls playsinline preload="metadata"></video><span class="wa-vid-dur-badge hidden"></span></div>`
              : `<div class="msg-media" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="video" data-mime="${escapeHtml(m.mimeType || "video/mp4")}" data-fsize="${Number(m.fileSize || 0)}" data-fname="${escapeHtml(m.fileName || "")}">${renderMediaLoaderMarkup("video")}</div>`;
          }
          const dlKey = m.mediaBlobId || m.id || "";
          const activeDlStatus = state.activeVideoDownloads?.[dlKey]?.statusText || "";
          innerHtml += `
            <div class="video-actions-bar">
              <span class="video-dl-status${activeDlStatus ? "" : " hidden"}">${escapeHtml(activeDlStatus)}</span>
              <button type="button" class="video-dots-btn" aria-label="Video options" title="Options">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
              </button>
            </div>
          `;
        } else if (m.type === "audio") {
          if (directUrl) innerHtml += `<div class="voice-player">${buildVoicePlayerShell(directUrl)}</div>`;
          else if (m.mediaBlobId) {
            const readyAud = state.blobObjectUrls[m.mediaBlobId] || "";
            innerHtml += readyAud
              ? `<div class="voice-player" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="audio" data-mime="${escapeHtml(m.mimeType || "audio/webm")}" data-preloaded="1">${buildVoicePlayerShell(readyAud)}</div>`
              : `<div class="voice-player" data-blob-id="${escapeHtml(m.mediaBlobId)}" data-blob-kind="audio" data-mime="${escapeHtml(m.mimeType || "audio/webm")}">${buildVoicePlayerShell("")}</div>`;
          }
        } else if (m.type === "document") {
          const ext = escapeHtml(((m.fileName || "FILE").split(".").pop() || "FILE").slice(0, 5).toUpperCase());
          innerHtml += `
            <div class="doc-card">
              <div class="doc-icon">${ext}</div>
              <div style="min-width:0; flex:1;">
                <div style="font-weight:600; font-size:0.84rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(m.fileName || "Document")}</div>
                <div style="font-size:0.72rem; color:var(--text-secondary);">${escapeHtml(formatBytes(m.fileSize || 0))}</div>
              </div>
              <button type="button" class="btn-secondary doc-dl-btn" style="min-height:32px; padding:0 9px; font-size:0.75rem;">Save</button>
            </div>
          `;
        } else if (m.type === "contact") {
          innerHtml += `
            <div class="contact-card">
              <div class="avatar avatar-sm">C</div>
              <div style="min-width:0; flex:1;">
                <div style="font-weight:600; font-size:0.86rem;">${escapeHtml(m.contactName || "Contact")}</div>
                <div style="font-size:0.75rem; color:var(--wa-emerald);">@${escapeHtml(m.contactUsername || "")}</div>
              </div>
              <button type="button" class="btn-primary contact-open-btn" style="width:auto; min-height:32px; padding:0 10px; font-size:0.75rem;">Message</button>
            </div>
          `;
        } else if (m.type === "event") {
          const rsvps = m.eventRsvps || {};
          const goingCnt = Object.values(rsvps).filter((v) => v === "going").length;
          const myRsvp = rsvps[state.user.uid] || "";
          innerHtml += `
            <div class="event-card">
              <div style="font-weight:700; font-size:0.92rem;">${escapeHtml(m.eventTitle || "Event")}</div>
              <div style="font-size:0.78rem; color:var(--wa-emerald); font-weight:600;">${escapeHtml(m.eventDate || "")}</div>
              ${m.eventPlace ? `<div style="font-size:0.78rem; color:var(--text-secondary);">${escapeHtml(m.eventPlace)}</div>` : ""}
              <div style="font-size:0.74rem; color:var(--text-muted);">${goingCnt} going</div>
              <div style="display:flex; gap:6px; margin-top:2px;">
                <button type="button" class="btn-secondary ev-rsvp-btn" data-rsvp="going" style="flex:1; min-height:30px; ${myRsvp === "going" ? "border-color:var(--wa-emerald); color:var(--wa-emerald);" : ""}">Going</button>
                <button type="button" class="btn-secondary ev-rsvp-btn" data-rsvp="no" style="flex:1; min-height:30px; ${myRsvp === "no" ? "border-color:var(--danger); color:var(--danger);" : ""}">Can't go</button>
              </div>
            </div>
          `;
        } else if (m.type === "poll") {
          const opts = Array.isArray(m.pollOptions) ? m.pollOptions : [];
          const votesMap = m.pollVotes || {};
          const voterEntries = Object.entries(votesMap);
          const totalVotes = voterEntries.length;
          innerHtml += `<div class="poll-card"><div class="poll-q">${escapeHtml(m.pollQuestion || "Poll")}</div>`;
          opts.forEach((optText, idx) => {
            const cnt = voterEntries.filter(([, v]) => Array.isArray(v) ? v.includes(idx) : Number(v) === idx).length;
            const pct = totalVotes ? Math.round((cnt / totalVotes) * 100) : 0;
            const myVal = votesMap[state.user.uid];
            const myVote = Array.isArray(myVal) ? myVal.includes(idx) : (myVal !== undefined && Number(myVal) === idx);
            innerHtml += `
              <button type="button" class="poll-opt-btn ${myVote ? "voted" : ""}" data-poll-opt="${idx}">
                <span class="poll-bar-fill" style="width:${pct}%;"></span>
                <span class="poll-opt-content">
                  <span>${myVote ? "✓ " : ""}${escapeHtml(optText)}</span>
                  <span>${cnt}</span>
                </span>
              </button>
            `;
          });
          innerHtml += `<div style="display:flex; justify-content:space-between; font-size:0.72rem; color:var(--text-secondary);"><span>${m.pollMulti ? "Multiple choice" : "Single choice"} · ${totalVotes} vote(s)</span><button type="button" class="poll-view-votes" style="color:var(--wa-emerald); font-weight:600;">View votes</button></div></div>`;
        } else if (m.type === "location" || m.type === "live_location") {
          const coords = m.liveCoords || m.coords || {};
          const lat = Number(coords.lat || 0).toFixed(6);
          const lng = Number(coords.lng || 0).toFixed(6);
          const isLiveActive = m.type === "live_location" && m.liveActive && (!m.expiresAt || Date.now() < m.expiresAt);
          const bbox = `${Number(lng) - 0.005},${Number(lat) - 0.004},${Number(lng) + 0.005},${Number(lat) + 0.004}`;
          const osmEmbed = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat},${lng}`;
          const mapsLink = `https://www.google.com/maps?q=${lat},${lng}`;
          innerHtml += `
            <div class="location-card">
              <iframe class="location-map" src="${escapeHtml(osmEmbed)}" loading="lazy" title="Location"></iframe>
              <div class="location-info">
                ${isLiveActive
                  ? `<div class="live-badge"><span class="live-pulse"></span><span>Live · Updated ${formatTime(coords.updatedAt || m.createdAt)}</span></div>`
                  : `<div><strong>${m.type === "live_location" ? "Live Location Ended" : "Shared Location"}</strong></div>`}
                <a href="${escapeHtml(mapsLink)}" target="_blank" rel="noopener noreferrer" style="color:var(--wa-emerald); font-weight:600; text-decoration:none;">Open in Maps ↗</a>
              </div>
            </div>
          `;
        } else if (m.type === "product") {
          const pImg = safeMediaUrl(m.productImage);
          innerHtml += `
            <div class="biz-product-card">
              ${pImg ? `<img src="${escapeHtml(pImg)}" alt="${escapeHtml(m.productTitle || "Product")}" data-lightbox="${escapeHtml(pImg)}" />` : ""}
              <div class="biz-product-body">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:6px;">
                  <strong style="font-size:0.9rem;">${escapeHtml(m.productTitle || "Product")}</strong>
                  ${m.productSku ? `<span style="font-size:0.68rem; color:var(--text-muted);">${escapeHtml(m.productSku)}</span>` : ""}
                </div>
                <div style="font-size:0.92rem; font-weight:800; color:var(--wa-emerald); margin:4px 0;">${escapeHtml(m.productCurrency || "PKR")} ${Number(m.productPrice || 0).toLocaleString()}</div>
                ${m.productDesc ? `<div style="font-size:0.78rem; color:var(--text-secondary); margin-bottom:8px;">${escapeHtml(m.productDesc)}</div>` : ""}
                <div style="display:flex; gap:6px;">
                  <button type="button" class="btn-secondary prod-view-cat-btn" style="flex:1; min-height:31px; font-size:0.75rem;">View Catalog</button>
                  <button type="button" class="btn-primary prod-add-cart-btn" style="flex:1; min-height:31px; font-size:0.75rem;">Order / Cart</button>
                </div>
              </div>
            </div>
          `;
        } else if (m.type === "order") {
          const items = Array.isArray(m.orderItems) ? m.orderItems : [];
          const ordStatus = m.orderStatus || "Pending";
          const isSeller = m.sellerUid === state.user.uid;
          innerHtml += `
            <div class="biz-order-card">
              <div class="biz-order-head">
                <span>Order #${escapeHtml(String(m.orderId || m.id || "").slice(-6).toUpperCase())}</span>
                <span style="padding:2px 7px; border-radius:999px; background:rgba(255,255,255,0.65); font-size:0.68rem;">${escapeHtml(ordStatus)}</span>
              </div>
              <div class="biz-order-body">
                ${items.map((it) => `<div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:4px;"><span>${Number(it.qty || 1)}× ${escapeHtml(it.title || "Item")}</span><strong>${escapeHtml(m.orderCurrency || "PKR")} ${(Number(it.price || 0) * Number(it.qty || 1)).toLocaleString()}</strong></div>`).join("")}
                <div style="border-top:1px solid var(--border-color); margin-top:6px; padding-top:6px; display:flex; justify-content:space-between; font-weight:800;">
                  <span>Total</span>
                  <span style="color:var(--wa-emerald);">${escapeHtml(m.orderCurrency || "PKR")} ${Number(m.orderTotal || 0).toLocaleString()}</span>
                </div>
                ${m.orderNote ? `<div style="font-size:0.75rem; color:var(--text-secondary); margin-top:5px;">Note: ${escapeHtml(m.orderNote)}</div>` : ""}
                ${isSeller ? `
                  <div style="display:flex; gap:4px; margin-top:8px; flex-wrap:wrap;">
                    <button type="button" class="btn-secondary ord-status-btn" data-ostatus="Confirmed" style="flex:1; min-height:28px; padding:0 6px; font-size:0.7rem;">Confirm</button>
                    <button type="button" class="btn-secondary ord-status-btn" data-ostatus="Paid" style="flex:1; min-height:28px; padding:0 6px; font-size:0.7rem;">Paid</button>
                    <button type="button" class="btn-secondary ord-status-btn" data-ostatus="Shipped" style="flex:1; min-height:28px; padding:0 6px; font-size:0.7rem;">Shipped</button>
                  </div>
                ` : ""}
                <button type="button" class="btn-secondary ord-receipt-btn" style="width:100%; margin-top:6px; min-height:27px; font-size:0.7rem;">Download Receipt (.html)</button>
              </div>
            </div>
          `;
        } else if (m.type === "invoice") {
          const invItems = Array.isArray(m.invoiceItems) ? m.invoiceItems : [];
          const invStatus = m.invoiceStatus || "Unpaid";
          const isIssuer = m.senderId === state.user.uid;
          const badgeBg = invStatus === "Paid" ? "#10B981" : (invStatus === "Payment Sent" ? "#F59E0B" : "rgba(255,255,255,0.22)");
          innerHtml += `
            <div class="biz-invoice-card">
              <div class="biz-invoice-head">
                <span>Invoice #${escapeHtml(String(m.invoiceId || m.id || "").slice(-6).toUpperCase())}</span>
                <span style="padding:2px 8px; border-radius:999px; background:${badgeBg}; font-size:0.68rem;">${escapeHtml(invStatus)}</span>
              </div>
              <div class="biz-order-body">
                ${m.invoiceTitle ? `<div style="font-weight:700; margin-bottom:6px;">${escapeHtml(m.invoiceTitle)}</div>` : ""}
                ${invItems.map((it) => `<div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:4px;"><span>${Number(it.qty || 1)}× ${escapeHtml(it.title || "Item")}</span><strong>${escapeHtml(m.invoiceCurrency || "PKR")} ${(Number(it.price || 0) * Number(it.qty || 1)).toLocaleString()}</strong></div>`).join("")}
                <div style="border-top:1px solid var(--border-color); margin-top:6px; padding-top:6px; display:flex; justify-content:space-between; font-weight:800;">
                  <span>Amount Due</span>
                  <span style="color:var(--wa-emerald);">${escapeHtml(m.invoiceCurrency || "PKR")} ${Number(m.invoiceTotal || 0).toLocaleString()}</span>
                </div>
                ${m.invoiceDue ? `<div style="font-size:0.74rem; color:var(--text-secondary); margin-top:4px;">Due: ${escapeHtml(m.invoiceDue)}</div>` : ""}
                ${m.invoicePaymentRef ? `<div style="font-size:0.74rem; color:var(--wa-emerald); margin-top:3px;">Ref: ${escapeHtml(m.invoicePaymentRef)}</div>` : ""}
                <div style="display:flex; gap:5px; margin-top:8px; flex-wrap:wrap;">
                  ${!isIssuer && invStatus !== "Paid" ? `<button type="button" class="btn-primary inv-pay-btn" style="flex:1; min-height:29px; font-size:0.72rem; padding:0 8px;">Mark Payment Sent</button>` : ""}
                  ${isIssuer ? `<button type="button" class="btn-primary inv-toggle-paid-btn" style="flex:1; min-height:29px; font-size:0.72rem; padding:0 8px;">${invStatus === "Paid" ? "Mark Unpaid" : "Mark Paid"}</button>` : ""}
                  <button type="button" class="btn-secondary inv-receipt-btn" style="min-height:29px; font-size:0.72rem; padding:0 9px;">Receipt</button>
                </div>
              </div>
            </div>
          `;
        }

        if (m.text && !m.viewOnce) {
          innerHtml += `<div class="msg-text">${formatRichText(m.text)}</div>`;
          const urlMatch = String(m.text).match(/https?:\/\/[^\s<>"]+/i);
          if (urlMatch) {
            try {
              const uObj = new URL(urlMatch[0]);
              innerHtml += `
                <a class="link-preview-card" href="${escapeHtml(uObj.href)}" target="_blank" rel="noopener noreferrer">
                  <div style="width:32px; height:32px; border-radius:8px; background:rgba(0,168,132,0.14); color:var(--wa-emerald); display:grid; place-items:center; flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                  </div>
                  <div style="min-width:0; flex:1;">
                    <div style="font-size:0.78rem; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(uObj.hostname)}</div>
                    <div style="font-size:0.7rem; color:var(--text-secondary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${escapeHtml(uObj.pathname === "/" ? uObj.href : uObj.pathname + uObj.search)}</div>
                  </div>
                </a>
              `;
            } catch (_) {}
          }
        }
        const isStarred = Boolean(state.starredMessages[`${state.activeChatId}_${m.id}`]);
        const editedBadge = m.editedAt ? `<span>Edited</span>` : "";
        const starBadge = isStarred ? `<span>★</span>` : "";
        const disBadge = m.disappearAt ? `<span>⏱</span>` : "";
        const readCount = m.readBy ? Object.keys(m.readBy).filter((u) => u !== m.senderId).length : 0;
        const ticks = isOut ? `<span class="ticks ${readCount > 0 ? "read" : ""}">✓✓</span>` : "";
        innerHtml += `<div class="msg-meta">${disBadge}${starBadge}${editedBadge}<span>${formatTime(m.createdAt)}</span>${ticks}</div>`;
        bubble.innerHTML = innerHtml;

        if ((m.type === "image" || m.type === "video" || m.forwarded) && !m.viewOnce && !m.deletedForEveryone) {
          const qFwd = document.createElement("button");
          qFwd.type = "button";
          qFwd.className = "wa-chan-fwd-btn";
          qFwd.title = "Forward";
          qFwd.setAttribute("aria-label", "Forward");
          qFwd.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="15 17 20 12 15 7"/><path d="M4 18v-2a4 4 0 0 1 4-4h12"/></svg>`;
          qFwd.onclick = (ev) => { ev.stopPropagation(); openForwardMessageModal([m]); };
          bubble.appendChild(qFwd);
        }

        const chev = bubble.querySelector(".msg-chevron-btn");
        if (chev) chev.onclick = (ev) => { ev.stopPropagation(); openMessageContextMenu(m, chev); };
        const vDotsBtn = bubble.querySelector(".video-dots-btn");
        if (vDotsBtn) vDotsBtn.onclick = (ev) => { ev.stopPropagation(); openVideoOptionsMenu(m.id, vDotsBtn); };
        attachLongPressToBubble(bubble, m);

        const qJump = bubble.querySelector("[data-jump-id]");
        if (qJump) qJump.onclick = () => { const jid = qJump.getAttribute("data-jump-id"); if (jid) scrollToMessage(jid); };

        const voBtn = bubble.querySelector(".view-once-trigger");
        if (voBtn) voBtn.onclick = () => openViewOnceMedia(m);

        const dlBtn = bubble.querySelector(".doc-dl-btn");
        if (dlBtn) {
          dlBtn.onclick = async () => {
            showToast("Preparing file...");
            const url = await resolvePlayableMediaUrl(m, { force: true });
            if (!url) return showToast("File unavailable.");
            const b = m.mediaBlobId ? await getCachedBlobLocally(m.mediaBlobId).catch(() => null) : await fetch(url).then((r) => r.blob()).catch(() => null);
            if (b instanceof Blob) {
              await saveMediaBlobToFolder(b, "document", m.fileName || `Document_${Date.now()}.bin`, m.mimeType || "application/octet-stream");
            } else {
              await triggerSafeFileDownload(url, m.fileName || "document", m.mimeType || "application/octet-stream");
            }
            showToast("Saved to WhatsChat Business Documents!");
          };
        }

        const cBtn = bubble.querySelector(".contact-open-btn");
        if (cBtn) {
          cBtn.onclick = () => {
            if (!m.contactUid || m.contactUid === state.user.uid) return showToast(`@${m.contactUsername}`);
            if (state.friends[m.contactUid]) openChat(`dm_${[state.user.uid, m.contactUid].sort().join("_")}`);
            else {
              switchNav("requests");
              $("searchUsernameInput").value = m.contactUsername || "";
              $("usernameSearchForm").requestSubmit();
            }
          };
        }

        bubble.querySelectorAll(".ev-rsvp-btn").forEach((eb) => {
          eb.onclick = () => set(ref(db, `chats/${state.activeChatId}/messages/${m.id}/eventRsvps/${state.user.uid}`), eb.getAttribute("data-rsvp"));
        });

        bubble.querySelectorAll(".poll-opt-btn").forEach((pb) => {
          pb.onclick = () => votePoll(m, Number(pb.getAttribute("data-poll-opt")));
        });
        const vv = bubble.querySelector(".poll-view-votes");
        if (vv) vv.onclick = () => openPollVotesModal(m);

        const spd = bubble.querySelector(".voice-speed-btn");
        if (spd) {
          spd.onclick = () => {
            const aud = bubble.querySelector("audio");
            if (!aud) return;
            const next = aud.playbackRate === 1 ? 1.5 : aud.playbackRate === 1.5 ? 2 : 1;
            aud.playbackRate = next;
            spd.textContent = `${next}x`;
          };
        }

        const viewCatBtn = bubble.querySelector(".prod-view-cat-btn");
        if (viewCatBtn) {
          viewCatBtn.onclick = () => openStorefrontCatalogModal(m.sellerUid || m.senderId);
        }
        const addCartBtn = bubble.querySelector(".prod-add-cart-btn");
        if (addCartBtn) {
          addCartBtn.onclick = () => {
            const sellerUid = m.sellerUid || m.senderId;
            if (sellerUid === state.user.uid) {
              openStorefrontCatalogModal(sellerUid);
              return;
            }
            if (state.cart.sellerUid !== sellerUid) state.cart = { sellerUid, items: {} };
            const pid = m.productId || m.id;
            const existing = state.cart.items[pid];
            state.cart.items[pid] = {
              id: pid,
              title: m.productTitle || "Product",
              price: Number(m.productPrice || 0),
              currency: m.productCurrency || "PKR",
              imageUrl: m.productImage || "",
              qty: (existing?.qty || 0) + 1
            };
            openShoppingCartModal(sellerUid);
          };
        }
        bubble.querySelectorAll(".ord-status-btn").forEach((ob) => {
          ob.onclick = async () => {
            const nextSt = ob.getAttribute("data-ostatus");
            const ups = {
              [`chats/${state.activeChatId}/messages/${m.id}/orderStatus`]: nextSt
            };
            if (m.orderId && m.sellerUid) ups[`orders/${m.sellerUid}/${m.orderId}/status`] = nextSt;
            if (m.orderId && m.buyerUid) ups[`customerOrders/${m.buyerUid}/${m.orderId}/status`] = nextSt;
            await update(ref(db), ups);
            showToast(`Order marked ${nextSt}`);
          };
        });
        const ordRecBtn = bubble.querySelector(".ord-receipt-btn");
        if (ordRecBtn) {
          ordRecBtn.onclick = () => downloadHtmlReceipt({
            kind: "Order Receipt",
            id: m.orderId || m.id,
            status: m.orderStatus || "Pending",
            items: m.orderItems || [],
            currency: m.orderCurrency || "PKR",
            total: m.orderTotal || 0,
            note: m.orderNote || "",
            createdAt: m.createdAt
          });
        }
        const invPayBtn = bubble.querySelector(".inv-pay-btn");
        if (invPayBtn) {
          invPayBtn.onclick = () => {
            const pb = openModal("Confirm Invoice Payment", `
              <form id="invPayForm">
                <p style="margin-top:0; font-size:0.84rem; color:var(--text-secondary);">Invoice #${escapeHtml(String(m.invoiceId || m.id).slice(-6).toUpperCase())} · <strong>${escapeHtml(m.invoiceCurrency || "PKR")} ${Number(m.invoiceTotal || 0).toLocaleString()}</strong></p>
                <div class="form-group">
                  <label class="form-label">Transaction ID / Payment Reference (Optional)</label>
                  <input id="invRefIn" class="form-input" type="text" maxlength="60" placeholder="e.g. EasyPaisa / JazzCash / Bank Ref" />
                </div>
                <button type="submit" class="btn-primary">Notify Seller (Payment Sent)</button>
              </form>
            `);
            pb.querySelector("#invPayForm").onsubmit = async (ev) => {
              ev.preventDefault();
              const txnRef = pb.querySelector("#invRefIn").value.trim();
              await update(ref(db, `chats/${state.activeChatId}/messages/${m.id}`), {
                invoiceStatus: "Payment Sent",
                invoicePaymentRef: txnRef || "Sent by customer"
              });
              closeModal();
              showToast("Seller notified of payment!");
            };
          };
        }
        const invTogBtn = bubble.querySelector(".inv-toggle-paid-btn");
        if (invTogBtn) {
          invTogBtn.onclick = async () => {
            const next = m.invoiceStatus === "Paid" ? "Unpaid" : "Paid";
            await update(ref(db, `chats/${state.activeChatId}/messages/${m.id}`), { invoiceStatus: next });
            showToast(`Invoice marked ${next}`);
          };
        }
        const invRecBtn = bubble.querySelector(".inv-receipt-btn");
        if (invRecBtn) {
          invRecBtn.onclick = () => downloadHtmlReceipt({
            kind: "Business Invoice",
            id: m.invoiceId || m.id,
            status: m.invoiceStatus || "Unpaid",
            items: m.invoiceItems || [],
            currency: m.invoiceCurrency || "PKR",
            total: m.invoiceTotal || 0,
            note: m.invoiceDue ? `Due: ${m.invoiceDue}` : "",
            createdAt: m.createdAt
          });
        }

        if (state.multiSelectMode) {
          row.onclick = () => {
            if (state.selectedMsgIds.has(m.id)) state.selectedMsgIds.delete(m.id);
            else state.selectedMsgIds.add(m.id);
            $("multiSelectCount").textContent = `${state.selectedMsgIds.size} selected`;
            row.classList.toggle("selected-msg", state.selectedMsgIds.has(m.id));
          };
        }

        row.appendChild(bubble);

        const activeChatMeta = state.chatMetas[state.activeChatId] || {};
        const activeUc = state.userChats[state.activeChatId] || {};
        const isChannelFeed = (activeUc.type || activeChatMeta.type) === "channel" || String(state.activeChatId || "").startsWith("ch_");

        if ((m.reactions && Object.keys(m.reactions).length) || (isChannelFeed && m.type !== "system")) {
          const counts = {}, mine = {};
          Object.entries(m.reactions || {}).forEach(([uid, em]) => {
            if (!em) return;
            counts[em] = (counts[em] || 0) + 1;
            if (uid === state.user.uid) mine[em] = true;
          });
          const strip = document.createElement("div");
          strip.className = "reaction-strip";
          Object.entries(counts).forEach(([em, cnt]) => {
            const pill = document.createElement("button");
            pill.type = "button";
            pill.className = "reaction-pill" + (mine[em] ? " mine" : "");
            pill.textContent = cnt > 1 ? `${em} ${cnt}` : em;
            pill.onclick = () => toggleReaction(m.id, em);
            strip.appendChild(pill);
          });
          if (isChannelFeed && m.type !== "system") {
            ["👍", "❤️", "😂", "🙏", "🔥"].forEach((quickEm) => {
              if (!counts[quickEm]) {
                const qBtn = document.createElement("button");
                qBtn.type = "button";
                qBtn.className = "reaction-pill";
                qBtn.style.opacity = "0.72";
                qBtn.title = "React to channel post";
                qBtn.textContent = quickEm;
                qBtn.onclick = () => toggleReaction(m.id, quickEm);
                strip.appendChild(qBtn);
              }
            });
          }
          row.appendChild(strip);
        }

          nextChildren.push(row);
      });

      const keepSet = new Set(nextChildren);
      Array.from(feed.children).forEach((ch) => {
        if (!keepSet.has(ch)) {
          ch.querySelectorAll("[data-blob-id]").forEach((h) => {
            if (typeof h._blobUnsub === "function") { try { h._blobUnsub(); } catch (_) {} h._blobUnsub = null; }
          });
          ch.remove();
        }
      });
      let cursorEl = feed.firstElementChild;
      nextChildren.forEach((node) => {
        if (node === cursorEl) {
          cursorEl = cursorEl.nextElementSibling;
        } else {
          feed.insertBefore(node, cursorEl);
        }
      });

      $("inChatSearchCount").textContent = q ? `${searchHits} found` : "";

      const bindVoiceCard = (container, audioSrc = "") => {
        if (!container) return;
        let aud = container.querySelector("audio");
        if (!aud && audioSrc) {
          aud = document.createElement("audio");
          aud.src = audioSrc;
          aud.preload = "metadata";
          container.appendChild(aud);
        }
        const playBtn = container.querySelector(".wa-voice-playbtn");
        const durEl = container.querySelector(".wa-voice-dur");
        const spdBtn = container.querySelector(".voice-speed-btn");
        const waveWrap = container.querySelector(".wa-wave-bars");
        const bars = waveWrap ? Array.from(waveWrap.querySelectorAll(".wa-wave-bar")) : [];

        const fmtDur = (sec) => {
          if (!Number.isFinite(sec) || sec <= 0) return "0:00";
          const m = Math.floor(sec / 60);
          const s = Math.floor(sec % 60);
          return `${m}:${String(s).padStart(2, "0")}`;
        };
        const syncWave = () => {
          if (!aud) return;
          const dur = aud.duration;
          const ratio = (dur && Number.isFinite(dur) && dur > 0) ? Math.min(1, aud.currentTime / dur) : 0;
          const playedCount = Math.round(ratio * bars.length);
          bars.forEach((b, idx) => b.classList.toggle("played", idx < playedCount));
          if (durEl) {
            durEl.textContent = (!aud.paused && aud.currentTime > 0) ? fmtDur(aud.currentTime) : (Number.isFinite(dur) ? fmtDur(dur) : "0:00");
          }
        };
        const setPlayIcon = (playing) => {
          if (!playBtn) return;
          playBtn.innerHTML = playing
            ? `<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>`
            : `<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>`;
        };
        if (aud) {
          aud.onloadedmetadata = syncWave;
          aud.ontimeupdate = syncWave;
          aud.onplay = () => setPlayIcon(true);
          aud.onpause = () => setPlayIcon(false);
          aud.onended = () => { setPlayIcon(false); syncWave(); };
          if (aud.readyState >= 1) syncWave();
        }
        if (playBtn) {
          playBtn.onclick = async () => {
            if (!aud) {
              const bId = container.getAttribute("data-blob-id");
              const bMime = container.getAttribute("data-mime") || "audio/webm";
              if (bId) {
                playBtn.style.opacity = "0.5";
                const resolved = await resolvePlayableMediaUrl({ mediaBlobId: bId, mimeType: bMime }, { force: true });
                playBtn.style.opacity = "1";
                if (!resolved || !container.isConnected) return showToast("Voice note unavailable.");
                bindVoiceCard(container, resolved);
                container.querySelector("audio")?.play().catch(() => {});
              }
              return;
            }
            if (aud.paused) {
              document.querySelectorAll(".voice-player audio").forEach((other) => { if (other !== aud && !other.paused) other.pause(); });
              aud.play().catch(() => {});
            } else {
              aud.pause();
            }
          };
        }
        if (waveWrap) {
          waveWrap.onclick = (ev) => {
            if (!aud || !aud.duration || !Number.isFinite(aud.duration)) return;
            const r = waveWrap.getBoundingClientRect();
            const frac = Math.max(0, Math.min(1, (ev.clientX - r.left) / Math.max(1, r.width)));
            aud.currentTime = frac * aud.duration;
            syncWave();
          };
        }
        if (spdBtn) {
          spdBtn.onclick = () => {
            if (!aud) return;
            const next = aud.playbackRate === 1 ? 1.5 : aud.playbackRate === 1.5 ? 2 : 1;
            aud.playbackRate = next;
            spdBtn.textContent = `${next}x`;
          };
        }
      };

      feed.querySelectorAll(".voice-player").forEach((vp) => {
        if (vp.querySelector("audio")) bindVoiceCard(vp);
      });

      const attachVideoDurationBadge = (holder) => {
        const vid = holder.querySelector("video");
        const badge = holder.querySelector(".wa-vid-dur-badge");
        if (!vid || !badge) return;
        const updateDur = () => {
          const d = vid.duration;
          if (!Number.isFinite(d) || d <= 0) return;
          const m = Math.floor(d / 60);
          const s = Math.floor(d % 60);
          badge.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg><span>${m}:${String(s).padStart(2, "0")}</span>`;
          badge.classList.remove("hidden");
        };
        if (vid.readyState >= 1) updateDur();
        else vid.addEventListener("loadedmetadata", updateDur, { once: true });
        vid.addEventListener("play", () => badge.classList.add("hidden"));
      };

      const startHolderMediaLoad = async (holder, forceLoad = false) => {
        const blobId = holder.getAttribute("data-blob-id");
        const kind = holder.getAttribute("data-blob-kind");
        const mime = holder.getAttribute("data-mime");
        const fSize = Number(holder.getAttribute("data-fsize") || 0);
        const fName = holder.getAttribute("data-fname") || "";
        const msgId = holder.closest("[data-msg-id]")?.getAttribute("data-msg-id") || "";
        const savedMedia = msgId ? prevMediaState[msgId] : null;
        const msgObj = msgId ? state.activeChatMessages.find((x) => x.id === msgId) : null;

        const setIdleUi = () => {
          const ph = holder.querySelector(".wa-media-placeholder");
          if (!ph) return;
          ph.querySelector(".wa-dl-pill")?.classList.remove("hidden");
          ph.querySelector(".wa-dl-ring-wrap")?.classList.add("hidden");
          ph.querySelector(".wa-dl-eta")?.classList.add("hidden");
        };
        const setLoadingUi = (pct = 0, etaTxt = "") => {
          const ph = holder.querySelector(".wa-media-placeholder");
          if (!ph) return;
          ph.querySelector(".wa-dl-pill")?.classList.add("hidden");
          ph.querySelector(".wa-dl-ring-wrap")?.classList.remove("hidden");
          const etaEl = ph.querySelector(".wa-dl-eta");
          if (etaEl) {
            etaEl.classList.remove("hidden");
            etaEl.textContent = etaTxt ? `${pct}% (${etaTxt})` : `${pct}%`;
          }
          const prog = ph.querySelector(".wa-dl-ring-prog");
          if (prog) {
            const C = 94.25;
            prog.style.strokeDashoffset = String(C - (C * Math.max(2, Math.min(100, pct))) / 100);
          }
        };

        if (!state.blobObjectUrls[blobId]) {
          if (typeof holder._blobUnsub === "function") { try { holder._blobUnsub(); } catch (_) {} }
          holder._blobUnsub = subscribeBlobState(blobId, (info) => {
            if (!holder.isConnected) return;
            if (info.canceled) {
              setIdleUi();
              return;
            }
            if (!info.fullUrl) {
              setLoadingUi(Number(info.pct || 0), formatEta(info.etaSec));
            }
          });
        }

        setLoadingUi(0, "");
        const url = await resolvePlayableMediaUrl({ mediaBlobId: blobId, mimeType: mime, fileSize: fSize, fileName: fName }, { force: forceLoad });
        if (typeof holder._blobUnsub === "function") { try { holder._blobUnsub(); } catch (_) {} holder._blobUnsub = null; }
        if (!holder.isConnected) return;
        if (!url) {
          setIdleUi();
          return;
        }

        if (kind === "video") {
          holder.innerHTML = `<video src="${escapeHtml(url)}" controls playsinline preload="metadata"></video><span class="wa-vid-dur-badge hidden"></span>`;
          const vid = holder.querySelector("video");
          if (vid) {
            vid.muted = false;
            vid.volume = 1;
            attachVideoDurationBadge(holder);
            if (savedMedia) {
              const restore = () => {
                try {
                  if (savedMedia.currentTime > 0 && (!vid.duration || savedMedia.currentTime < vid.duration)) {
                    vid.currentTime = savedMedia.currentTime;
                  }
                  vid.playbackRate = savedMedia.rate || 1;
                  if (savedMedia.playing) vid.play().catch(() => {});
                } catch (_) {}
              };
              if (vid.readyState >= 1) restore();
              else vid.addEventListener("loadedmetadata", restore, { once: true });
            }
          }
          if (msgObj && msgObj.senderId !== state.user.uid) {
            autoSaveItemToDeviceFolder(msgObj, url).catch(() => {});
          }
        } else if (kind === "image") {
          holder.innerHTML = `<img src="${escapeHtml(url)}" alt="Photo" />`;
          holder.querySelector("img").onclick = () => { $("lightboxImg").src = url; $("lightboxModal").classList.remove("hidden"); };
          if (msgObj && msgObj.senderId !== state.user.uid) {
            autoSaveItemToDeviceFolder(msgObj, url).catch(() => {});
          }
        } else if (kind === "audio") {
          bindVoiceCard(holder, url);
          if (msgObj && msgObj.senderId !== state.user.uid) {
            autoSaveItemToDeviceFolder(msgObj, url).catch(() => {});
          }
        }
      };

      feed.querySelectorAll("[data-blob-id]").forEach(async (holder) => {
        if (holder.dataset.blobMounted === "1") return;
        holder.dataset.blobMounted = "1";

        const blobId = holder.getAttribute("data-blob-id");
        const kind = holder.getAttribute("data-blob-kind");
        const msgId = holder.closest("[data-msg-id]")?.getAttribute("data-msg-id") || "";
        const savedMedia = msgId ? prevMediaState[msgId] : null;

        if (holder.getAttribute("data-preloaded") === "1") {
          if (kind === "video") {
            const vid = holder.querySelector("video");
            if (vid) {
              vid.muted = false;
              vid.volume = 1;
              attachVideoDurationBadge(holder);
              if (savedMedia) {
                const restore = () => {
                  try {
                    if (savedMedia.currentTime > 0 && (!vid.duration || savedMedia.currentTime < vid.duration)) {
                      vid.currentTime = savedMedia.currentTime;
                    }
                    vid.playbackRate = savedMedia.rate || 1;
                    if (savedMedia.playing) vid.play().catch(() => {});
                  } catch (_) {}
                };
                if (vid.readyState >= 1) restore();
                else vid.addEventListener("loadedmetadata", restore, { once: true });
              }
            }
          } else if (kind === "audio") {
            bindVoiceCard(holder);
          }
          return;
        }

        const ph = holder.querySelector(".wa-media-placeholder");
        if (ph) {
          const cancelBtn = ph.querySelector(".wa-cancel-x");
          const dlPill = ph.querySelector(".wa-dl-pill");
          const centerBtn = ph.querySelector(".wa-media-center-btn");
          if (cancelBtn) {
            cancelBtn.onclick = (ev) => {
              ev.stopPropagation();
              cancelMediaBlobLoad(blobId);
            };
          }
          if (dlPill) {
            dlPill.onclick = (ev) => {
              ev.stopPropagation();
              startHolderMediaLoad(holder, true);
            };
          }
          if (centerBtn) {
            centerBtn.onclick = (ev) => {
              ev.stopPropagation();
              startHolderMediaLoad(holder, true);
            };
          }
        }

        if (kind === "audio") {
          if (state.autoDownloadMedia && !state.blobPausedIds.has(blobId)) {
            startHolderMediaLoad(holder, false);
          }
          return;
        }

        if (state.blobObjectUrls[blobId] || (state.autoDownloadMedia && !state.blobPausedIds.has(blobId))) {
          startHolderMediaLoad(holder, false);
        }
      });

      feed.querySelectorAll("img[data-lightbox]").forEach((img) => {
        img.onclick = () => { $("lightboxImg").src = img.getAttribute("data-lightbox"); $("lightboxModal").classList.remove("hidden"); };
      });
      feed.querySelectorAll("video").forEach((vid) => {
        vid.muted = false;
        if (vid.volume === 0) vid.volume = 1;
        const h = vid.closest(".msg-media");
        if (h) attachVideoDurationBadge(h);
      });

      if (wasAtBottom || state.activeChatMessages.length <= 20) {
        feed.scrollTop = feed.scrollHeight;
        $("scrollToBottomBtn").classList.add("hidden");
      }
    }

    $("messagesFeed").addEventListener("scroll", () => {
      const feed = $("messagesFeed");
      const dist = feed.scrollHeight - feed.scrollTop - feed.clientHeight;
      $("scrollToBottomBtn").classList.toggle("hidden", dist < 180);
    });
    $("scrollToBottomBtn").addEventListener("click", () => {
      const feed = $("messagesFeed");
      feed.scrollTo({ top: feed.scrollHeight, behavior: "smooth" });
    });

    async function votePoll(m, optIndex) {
      if (!state.activeChatId) return;
      const vRef = ref(db, `chats/${state.activeChatId}/messages/${m.id}/pollVotes/${state.user.uid}`);
      if (m.pollMulti) {
        const cur = Array.isArray(m.pollVotes?.[state.user.uid]) ? [...m.pollVotes[state.user.uid]] : [];
        const i = cur.indexOf(optIndex);
        if (i >= 0) cur.splice(i, 1); else cur.push(optIndex);
        await set(vRef, cur);
      } else {
        await set(vRef, optIndex);
      }
    }

    function openPollVotesModal(m) {
      const opts = m.pollOptions || [];
      const votesMap = m.pollVotes || {};
      const html = opts.map((o, idx) => {
        const voters = Object.entries(votesMap)
          .filter(([, v]) => Array.isArray(v) ? v.includes(idx) : Number(v) === idx)
          .map(([uid]) => escapeHtml(state.usersCache[uid]?.displayName || state.usersCache[uid]?.username || uid));
        return `<div style="margin-bottom:12px; border-bottom:1px solid var(--border-color); padding-bottom:8px;">
          <div style="font-weight:700; font-size:0.88rem;">${escapeHtml(o)} (${voters.length})</div>
          <div style="font-size:0.8rem; color:var(--text-secondary); margin-top:4px;">${voters.length ? voters.join(", ") : "No votes yet"}</div>
        </div>`;
      }).join("");
      openModal(`Poll Votes: ${m.pollQuestion || ""}`, html);
    }

    async function openViewOnceMedia(m) {
      if (!state.activeChatId) return;
      if (m.senderId === state.user.uid) return showToast("You sent this View Once media — only recipients can open it once.");
      showToast("Loading View Once media...");
      const url = await resolvePlayableMediaUrl(m);
      if (!url) return showToast("Media unavailable.");
      await update(ref(db, `chats/${state.activeChatId}/messages/${m.id}/viewOnceOpened`), { [state.user.uid]: true });
      const html = m.type === "video"
        ? `<video src="${escapeHtml(url)}" controls autoplay playsinline style="width:100%; max-height:65vh; border-radius:10px; background:#000;"></video>`
        : `<img src="${escapeHtml(url)}" alt="View Once" style="width:100%; max-height:65vh; object-fit:contain; border-radius:10px;" />`;
      openModal("View Once Media", `${html}${m.caption ? `<p style="margin:8px 0 0; font-size:0.86rem;">${escapeHtml(m.caption)}</p>` : ""}<p style="font-size:0.78rem; color:var(--text-secondary); margin:8px 0 0;">This media disappears after closing.</p>`);
    }

    async function toggleStarMessage(m, silent = false) {
      if (!state.activeChatId) return;
      const key = `${state.activeChatId}_${m.id}`;
      const sRef = ref(db, `starred/${state.user.uid}/${key}`);
      if (state.starredMessages[key]) {
        if (!silent) { await remove(sRef); showToast("Removed from Starred Messages."); }
      } else {
        await set(sRef, {
          chatId: state.activeChatId, msgId: m.id, senderName: m.senderName || "User",
          text: m.text || (m.pollQuestion ? `Poll: ${m.pollQuestion}` : `[${m.type || "media"}]`),
          createdAt: m.createdAt || Date.now()
        });
        if (!silent) showToast("Message Starred");
      }
    }

    async function pinMessageToChat(m) {
      if (!state.activeChatId) return;
      const summary = m.text || m.pollQuestion || m.eventTitle || m.fileName || `[${m.type || "media"}]`;
      await set(ref(db, `chats/${state.activeChatId}/meta/pinnedMessage`), {
        id: m.id, senderName: m.senderName || "", text: summary.slice(0, 120), pinnedAt: Date.now()
      });
      showToast("Message pinned to header");
    }

    function openForwardMessageModal(msgs) {
      const list = Array.isArray(msgs) ? msgs : [msgs];
      const chats = Object.entries(state.userChats || {});
      if (!chats.length) return showToast("No chats available to forward to.");
      const listHtml = chats.map(([cid, uc]) => {
        const meta = state.chatMetas[cid] || {};
        const peer = uc.peerUid ? state.usersCache[uc.peerUid] : null;
        const name = (uc.type || meta.type) === "dm" ? (peer?.displayName || "Friend") : (meta.title || uc.title || "Group");
        return `<label class="list-row" style="border-bottom:1px solid var(--border-color);">
          <input type="checkbox" class="fwd-chk" value="${escapeHtml(cid)}" />
          <div class="row-main"><div class="row-title">${escapeHtml(name)}</div></div>
        </label>`;
      }).join("");
      const body = openModal(`Forward (${list.length} message)`, `<div style="max-height:260px; overflow:auto;">${listHtml}</div><button type="button" id="confirmFwdBtn" class="btn-primary" style="margin-top:12px;">Forward Now</button>`);
      body.querySelector("#confirmFwdBtn").onclick = async () => {
        const targetCids = Array.from(body.querySelectorAll(".fwd-chk:checked")).map((c) => c.value);
        if (!targetCids.length) return showToast("Select at least 1 chat.");
        closeModal();
        for (const cid of targetCids) {
          for (const m of list) {
            const payload = { type: m.type || "text", forwarded: true };
            ["text", "mediaUrl", "mediaBlobId", "mimeType", "totalChunks", "fileName", "fileSize", "stickerEmoji", "stickerSvg"].forEach((k) => {
              if (m[k]) payload[k] = m[k];
            });
            await dispatchMessage(payload, cid);
          }
        }
        exitMultiSelectMode(true);
        showToast("Forwarded!");
      };
    }

    async function performDeleteForMe(m) {
      if (!state.activeChatId || !m?.id) return;
      await set(ref(db, `chats/${state.activeChatId}/messages/${m.id}/hiddenFor/${state.user.uid}`), true);
      showToast("Deleted for you.");
    }

    async function performDeleteForEveryone(m) {
      const cid = state.activeChatId;
      if (!cid || !m?.id) return;
      await update(ref(db, `chats/${cid}/messages/${m.id}`), {
        deletedForEveryone: true,
        deletedBy: state.user.uid,
        deletedAt: Date.now(),
        text: "",
        mediaUrl: null,
        mediaBlobId: null,
        type: "text",
        viewOnce: null,
        viewOnceOpened: null,
        replyTo: null,
        reactions: null,
        forwarded: null,
        fileName: null,
        fileSize: null,
        mimeType: null,
        stickerEmoji: null,
        stickerSvg: null,
        pollQuestion: null,
        pollOptions: null,
        pollVotes: null,
        eventTitle: null,
        eventDate: null,
        eventPlace: null,
        eventRsvps: null,
        contactName: null,
        contactUsername: null,
        contactUid: null,
        coords: null,
        liveCoords: null,
        liveActive: null,
        productTitle: null,
        productPrice: null,
        productImage: null,
        orderItems: null,
        invoiceItems: null
      });
      if (m.mediaBlobId) await remove(ref(db, `mediaBlobs/${m.mediaBlobId}`)).catch(() => {});
      const latestMsg = state.activeChatMessages[state.activeChatMessages.length - 1];
      if (!latestMsg || latestMsg.id === m.id) {
        await update(ref(db, `chats/${cid}/meta`), {
          lastMessage: "🚫 This message was deleted"
        }).catch(() => {});
      }
    }

    function openDeleteMessageModal(m) {
      if (!state.activeChatId) return;
      const isOut = m.senderId === state.user.uid && !m.deletedForEveryone;
      const body = openModal("Delete Message", `
        <p style="margin-top:0; font-size:0.86rem; color:var(--text-secondary);">Choose how to delete this message:</p>
        <div style="display:flex; flex-direction:column; gap:8px;">
          <button type="button" id="delForMeBtn" class="btn-secondary">Delete for Me</button>
          ${isOut ? `<button type="button" id="delForEveryoneBtn" class="btn-primary" style="background:var(--danger);">Delete for Everyone</button>` : ""}
        </div>
      `);
      body.querySelector("#delForMeBtn").onclick = async () => {
        await performDeleteForMe(m);
        closeModal();
      };
      const evBtn = body.querySelector("#delForEveryoneBtn");
      if (evBtn) {
        evBtn.onclick = async () => {
          await performDeleteForEveryone(m);
          closeModal();
          showToast("Deleted for everyone.");
        };
      }
    }

    function startEditMessage(m) {
      state.replyTo = null;
      state.editingMsg = m;
      $("replyPreviewAuthor").textContent = "Edit Message";
      $("replyPreviewText").textContent = m.text || "";
      $("replyPreviewBar").classList.remove("hidden");
      $("messageInput").value = m.text || "";
      $("messageInput").dispatchEvent(new Event("input"));
      $("messageInput").focus();
    }

    async function toggleReaction(msgId, emoji) {
      if (!state.activeChatId || !state.user) return;
      const chatId = state.activeChatId;
      const myUid = state.user.uid;
      const rRef = ref(db, `chats/${chatId}/messages/${msgId}/reactions/${myUid}`);
      const snap = await get(rRef);
      if (snap.exists() && snap.val() === emoji) {
        await remove(rRef);
        return;
      }
      await set(rRef, emoji);
      try {
        let msg = (state.activeChatMessages || []).find((x) => x.id === msgId);
        if (!msg) {
          const mSnap = await get(ref(db, `chats/${chatId}/messages/${msgId}`)).catch(() => null);
          if (mSnap?.exists()) msg = mSnap.val();
        }
        const uc = state.userChats[chatId] || {};
        const meta = state.chatMetas[chatId] || {};
        const chatType = uc.type || meta.type || (chatId.startsWith("ch_") ? "channel" : (chatId.startsWith("grp_") ? "group" : "dm"));
        const isGroupOrChannel = chatType === "group" || chatType === "channel" || chatType === "community" || chatId.startsWith("grp_") || chatId.startsWith("ch_") || chatId.startsWith("comm_");
        const targets = new Set();
        if (chatType === "dm" && !isGroupOrChannel) {
          if (uc.peerUid && uc.peerUid !== myUid) targets.add(uc.peerUid);
          if (msg?.senderId && msg.senderId !== myUid) targets.add(msg.senderId);
          if (!targets.size) {
            const pSnap = await get(ref(db, `chats/${chatId}/participants`)).catch(() => null);
            Object.keys(pSnap?.val() || {}).forEach((u) => { if (u && u !== myUid) targets.add(u); });
          }
        } else {
          if (msg?.senderId && msg.senderId !== myUid) targets.add(msg.senderId);
          if (chatType === "channel" || chatId.startsWith("ch_")) {
            Object.keys(state.channels[chatId]?.admins || {}).forEach((u) => { if (u && u !== myUid) targets.add(u); });
          }
          if (!targets.size && chatType === "group") {
            const pSnap = await get(ref(db, `chats/${chatId}/participants`)).catch(() => null);
            Object.keys(pSnap?.val() || {}).forEach((u) => { if (u && u !== myUid) targets.add(u); });
          }
        }
        if (!targets.size) return;
        const mType = msg?.type || "text";
        const rawTxt = String(msg?.caption || msg?.text || "").trim();
        let preview = rawTxt;
        if (mType === "video") preview = rawTxt ? `🎥 ${rawTxt}` : `🎥 ${msg?.fileName || "Video"}`;
        else if (mType === "image") preview = rawTxt ? `📷 ${rawTxt}` : "📷 Photo";
        else if (mType === "audio") preview = "🎤 Voice message";
        else if (mType === "sticker") preview = "Sticker";
        else if (mType === "document") preview = `📄 ${msg?.fileName || "Document"}`;
        else if (!preview) preview = "Message";
        preview = preview.slice(0, 75);
        const reactorName = state.profile?.displayName || (state.profile?.username ? `@${state.profile.username}` : "WhatsChat User");
        const chatTitle = isGroupOrChannel ? (uc.title || meta.title || "WhatsChat") : reactorName;
        const now = Date.now();
        await Promise.all(Array.from(targets).map((targetUid) => {
          const evRef = push(ref(db, `userChats/${targetUid}/${chatId}/reactionEvents`));
          return set(evRef, {
            id: evRef.key,
            msgId,
            emoji,
            reactorUid: myUid,
            reactorName,
            chatTitle,
            isGroupOrChannel,
            preview,
            ts: now
          }).catch(() => {});
        }));
      } catch (_) {}
    }

    function setReplyTo(msg) {
      state.editingMsg = null;
      state.replyTo = {
        id: msg.id, senderName: msg.senderName || "User",
        text: msg.text || (msg.pollQuestion ? `Poll: ${msg.pollQuestion}` : (msg.eventTitle ? `Event: ${msg.eventTitle}` : `[${msg.type || "Media"}]`))
      };
      $("replyPreviewAuthor").textContent = state.replyTo.senderName;
      $("replyPreviewText").textContent = state.replyTo.text;
      $("replyPreviewBar").classList.remove("hidden");
      $("messageInput").focus();
    }
    $("cancelReplyBtn").addEventListener("click", () => {
      state.replyTo = null; state.editingMsg = null;
      $("replyPreviewBar").classList.add("hidden");
    });

    /* ==================== SEND MESSAGES, BROADCAST FAN-OUT & @MENTIONS ==================== */
    const msgInput = $("messageInput");
    function autoGrowMsgInput() {
      msgInput.style.height = "auto";
      msgInput.style.height = `${Math.min(msgInput.scrollHeight, 120)}px`;
    }
    msgInput.addEventListener("input", () => {
      autoGrowMsgInput();
      const val = msgInput.value;
      const hasText = val.trim().length > 0;
      $("sendMsgBtn").classList.toggle("hidden", !hasText);
      $("voiceRecordBtn").classList.toggle("hidden", hasText);
      if (state.activeChatId && state.user) {
        set(ref(db, `typing/${state.activeChatId}/${state.user.uid}`), hasText ? { ts: Date.now(), mode: "typing" } : 0);
      }
      // Slash Quick Replies autocomplete
      const qrPop = $("quickReplyPopover");
      const qrMatch = val.match(/^\/([a-z0-9_-]*)$/i);
      if (qrMatch) {
        const q = qrMatch[1].toLowerCase();
        const matches = Object.values(state.quickReplies || {}).filter((qr) =>
          !q || (qr.shortcut || "").toLowerCase().includes(q) || (qr.message || "").toLowerCase().includes(q)
        ).slice(0, 6);
        if (matches.length) {
          qrPop.innerHTML = matches.map((qr) => `<div class="list-row qr-pick-row" data-qrid="${escapeHtml(qr.id)}"><div class="row-main"><div class="row-title" style="color:var(--wa-emerald);">/${escapeHtml(qr.shortcut)}</div><div class="row-sub">${escapeHtml(qr.message)}</div></div></div>`).join("");
          qrPop.classList.remove("hidden");
          qrPop.querySelectorAll(".qr-pick-row").forEach((r) => {
            r.onclick = () => {
              const found = state.quickReplies[r.getAttribute("data-qrid")];
              if (found) {
                msgInput.value = found.message;
                msgInput.dispatchEvent(new Event("input"));
              }
              qrPop.classList.add("hidden");
              msgInput.focus();
            };
          });
        } else {
          qrPop.classList.add("hidden");
        }
      } else {
        qrPop.classList.add("hidden");
      }

      // Group @mention autocomplete
      const mPop = $("mentionPopover");
      const mMatch = val.match(/@([a-z0-9_]*)$/i);
      if (mMatch && state.activeGroupData?.members) {
        const q = mMatch[1].toLowerCase();
        const cands = Object.keys(state.activeGroupData.members)
          .filter((u) => u !== state.user.uid)
          .map((u) => state.usersCache[u])
          .filter((u) => u && (!q || u.username.includes(q) || u.displayName.toLowerCase().includes(q)))
          .slice(0, 6);
        if (cands.length) {
          mPop.innerHTML = cands.map((u) => `<div class="list-row mention-pick" data-uname="${escapeHtml(u.username)}"><div class="row-main"><div class="row-title">${escapeHtml(u.displayName)}</div><div class="row-sub">@${escapeHtml(u.username)}</div></div></div>`).join("");
          mPop.classList.remove("hidden");
          mPop.querySelectorAll(".mention-pick").forEach((r) => {
            r.onclick = () => {
              msgInput.value = val.replace(/@([a-z0-9_]*)$/i, `@${r.getAttribute("data-uname")} `);
              mPop.classList.add("hidden");
              msgInput.focus();
            };
          });
          return;
        }
      }
      mPop.classList.add("hidden");
    });

    function wrapInputSelection(marker) {
      const start = msgInput.selectionStart ?? msgInput.value.length;
      const end = msgInput.selectionEnd ?? msgInput.value.length;
      const selected = msgInput.value.slice(start, end) || "text";
      msgInput.value = msgInput.value.slice(0, start) + marker + selected + marker + msgInput.value.slice(end);
      msgInput.focus();
      msgInput.setSelectionRange(start + marker.length, start + marker.length + selected.length);
      msgInput.dispatchEvent(new Event("input"));
    }

    msgInput.addEventListener("keydown", (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "b") {
        e.preventDefault(); wrapInputSelection("*"); return;
      }
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "i") {
        e.preventDefault(); wrapInputSelection("_"); return;
      }
      if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === "x") {
        e.preventDefault(); wrapInputSelection("~"); return;
      }
      if (e.key === "Escape") {
        $("emojiPopover").classList.add("hidden");
        $("attachPopover").classList.add("hidden");
        $("quickReplyPopover").classList.add("hidden");
        $("mentionPopover").classList.add("hidden");
        if (state.replyTo || state.editingMsg) $("cancelReplyBtn").click();
        return;
      }
      if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        $("messageComposerForm").requestSubmit();
      }
    });

    async function maybeTriggerPeerBusinessAutoReply(targetChatId) {
      try {
        if (!targetChatId || !targetChatId.startsWith("dm_")) return;
        const uc = state.userChats[targetChatId];
        const peerUid = uc?.peerUid;
        if (!peerUid || peerUid === state.user.uid) return;

        let auto = state.peerAutomationCache[peerUid];
        if (!auto) {
          const aSnap = await get(ref(db, `businessAutomation/${peerUid}`));
          auto = aSnap.exists() ? aSnap.val() : {};
          state.peerAutomationCache[peerUid] = auto;
        }
        const peer = state.usersCache[peerUid] || await ensureUserCached(peerUid);
        const peerBiz = peer?.businessProfile;
        if (!peerBiz?.isBusiness) return;

        const now = Date.now();
        const senderName = peerBiz.businessName || peer?.displayName || "Business";
        const senderUsername = peer?.username || "business";

        const sendAuto = async (kind, text) => {
          const refMsg = push(ref(db, `chats/${targetChatId}/messages`));
          const msgObj = {
            senderId: peerUid,
            senderName,
            senderUsername,
            type: "text",
            text,
            isAutoReply: true,
            autoReplyKind: kind,
            createdAt: Date.now(),
            readBy: { [peerUid]: Date.now(), [state.user.uid]: Date.now() }
          };
          await set(refMsg, msgObj);
          await update(ref(db, `chats/${targetChatId}/meta`), { lastMessage: text.slice(0, 90), lastMessageAt: msgObj.createdAt });
          await update(ref(db, `userChats/${state.user.uid}/${targetChatId}`), { updatedAt: msgObj.createdAt });
        };

        if (auto?.away?.enabled && auto.away.text) {
          const shouldAway = auto.away.schedule === "always" || (auto.away.schedule === "outside_hours" && !isBusinessOpenNow(peerBiz));
          const awayKey = `${targetChatId}_away`;
          if (shouldAway && (!state.autoReplySent[awayKey] || now - state.autoReplySent[awayKey] > 600000)) {
            state.autoReplySent[awayKey] = now;
            await sendAuto("away", auto.away.text);
            return;
          }
        }

        if (auto?.greeting?.enabled && auto.greeting.text) {
          const greetKey = `${targetChatId}_greet`;
          const alreadySent = Boolean(state.autoReplySent[greetKey]);
          if (!alreadySent) {
            const priorPeerMsgs = state.activeChatId === targetChatId
              ? state.activeChatMessages.filter((x) => x.senderId === peerUid).length
              : 0;
            const okAudience = auto.greeting.audience === "all" || priorPeerMsgs === 0;
            if (okAudience) {
              state.autoReplySent[greetKey] = now;
              await sendAuto("greeting", auto.greeting.text);
            }
          }
        }
      } catch (_) {}
    }

    async function dispatchMessage(payload, targetChatId = state.activeChatId) {
      if (!targetChatId) return null;
      if (!firebaseReady || !db) {
        showToast("You are offline. Connect to internet to send messages.");
        return null;
      }
      const now = Date.now();
      const chatMeta = state.chatMetas[targetChatId] || {};
      const msgData = {
        senderId: state.user.uid,
        senderName: state.profile.displayName,
        senderUsername: state.profile.username,
        createdAt: now,
        readBy: { [state.user.uid]: now },
        ...payload
      };
      if (chatMeta.disappearSec && Number(chatMeta.disappearSec) > 0) {
        msgData.disappearAt = now + Number(chatMeta.disappearSec) * 1000;
      }
      if (state.replyTo && targetChatId === state.activeChatId) {
        msgData.replyTo = state.replyTo;
        state.replyTo = null;
        $("replyPreviewBar").classList.add("hidden");
      }

      const newRef = push(ref(db, `chats/${targetChatId}/messages`));
      await set(newRef, msgData);

      const previewText = msgData.text || (
        msgData.viewOnce ? "View Once Media" :
        msgData.type === "sticker" ? "Sticker" :
        msgData.type === "image" ? "Photo" :
        msgData.type === "video" ? "Video" :
        msgData.type === "audio" ? "Voice message" :
        msgData.type === "document" ? `Document: ${msgData.fileName || "File"}` :
        msgData.type === "poll" ? `Poll: ${msgData.pollQuestion || ""}` :
        msgData.type === "event" ? `Event: ${msgData.eventTitle || ""}` :
        msgData.type === "contact" ? `Contact: ${msgData.contactName || ""}` :
        msgData.type === "product" ? `Product: ${msgData.productTitle || "Catalog Item"}` :
        msgData.type === "order" ? `Order: ${msgData.orderCurrency || "PKR"} ${msgData.orderTotal || 0}` :
        msgData.type === "invoice" ? `Invoice: ${msgData.invoiceCurrency || "PKR"} ${msgData.invoiceTotal || 0}` :
        msgData.type === "live_location" ? "Live Location" :
        msgData.type === "location" ? "Location" : "Message"
      );

      const metaUpdates = [
        update(ref(db, `chats/${targetChatId}/meta`), {
          lastMessage: previewText.slice(0, 90),
          lastMessageAt: now
        }).catch(() => {}),
        ...(chatMeta.type === "channel" || targetChatId.startsWith("ch_")
          ? [update(ref(db, `channels/${targetChatId}`), {
              lastMessage: previewText.slice(0, 90),
              lastMessageAt: now
            }).catch(() => {})]
          : [])
      ];

      const pSnap = await get(ref(db, `chats/${targetChatId}/participants`));
      const participants = pSnap.val() || {};
      const chFollowers = (chatMeta.type === "channel" || targetChatId.startsWith("ch_"))
        ? (state.channels[targetChatId]?.followers || {})
        : {};
      const notifyUids = Array.from(new Set([...Object.keys(participants), ...Object.keys(chFollowers)]));
      const senderLabel = state.profile?.displayName || (state.profile?.username ? `@${state.profile.username}` : "WhatsChat User");
      const previewShort = previewText.slice(0, 90);
      try {
        state.lastNotifiedChatTs = state.lastNotifiedChatTs || {};
        state.lastNotifiedChatTs[targetChatId] = Math.max(state.lastNotifiedChatTs[targetChatId] || 0, now);
        window.AndroidBridge?.markChatNotifiedTimestamp?.(targetChatId, now);
      } catch (_) {}

      await Promise.all([
        ...metaUpdates,
        ...notifyUids.map((pUid) => {
          if (pUid === state.user.uid) {
            return update(ref(db, `userChats/${pUid}/${targetChatId}`), {
              type: chatMeta.type || (targetChatId.startsWith("ch_") ? "channel" : undefined),
              updatedAt: now,
              unread: 0,
              lastPreview: previewShort,
              lastSenderName: senderLabel,
              lastSenderUid: state.user.uid
            }).catch(() => {});
          }
          return runTransaction(ref(db, `userChats/${pUid}/${targetChatId}`), (cur) => {
            const obj = cur || {};
            if (chatMeta.type) obj.type = chatMeta.type;
            obj.updatedAt = now;
            obj.unread = Number(obj.unread || 0) + 1;
            obj.lastPreview = previewShort;
            obj.lastSenderName = senderLabel;
            obj.lastSenderUid = state.user.uid;
            return obj;
          }).catch(() => {});
        })
      ]);

      // If sending inside a persistent Broadcast List, also deliver individually to each recipient DM!
      const bc = state.broadcastLists[targetChatId];
      if (bc && bc.recipients) {
        for (const rUid of Object.keys(bc.recipients)) {
          const dmId = `dm_${[state.user.uid, rUid].sort().join("_")}`;
          await dispatchMessage({ ...payload, forwarded: false }, dmId);
        }
      }

      set(ref(db, `typing/${targetChatId}/${state.user.uid}`), 0);
      if (!payload.isAutoReply) maybeTriggerPeerBusinessAutoReply(targetChatId);
      return newRef;
    }

    $("messageComposerForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      const txt = msgInput.value.trim();
      if (!txt) return;
      msgInput.value = "";
      autoGrowMsgInput();
      delete state.drafts[state.activeChatId];
      $("mentionPopover").classList.add("hidden");
      $("quickReplyPopover").classList.add("hidden");
      $("sendMsgBtn").classList.add("hidden");
      $("voiceRecordBtn").classList.remove("hidden");

      if (state.editingMsg && state.activeChatId) {
        const editTarget = state.editingMsg;
        state.editingMsg = null;
        $("replyPreviewBar").classList.add("hidden");
        await update(ref(db, `chats/${state.activeChatId}/messages/${editTarget.id}`), { text: txt, editedAt: Date.now() });
        showToast("Message edited");
        return;
      }
      await dispatchMessage({ type: "text", text: txt });
    });

    /* ==================== EMOJI, STICKERS, MEDIA PREVIEW SHEET, CAMERA, VOICE, POLLS, EVENTS ==================== */
    const PICKER_EMOJIS = ["😀","😂","😍","🥰","😎","😭","🙏","👍","❤️","🔥","🎉","🕌","🌙","✨","🤲","💯","👏","🤝","🥳","🤔","😅","😊","🌹","⭐"];
    const VECTOR_STICKERS = [
      { label: "Salam", svg: `<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="54" fill="#008069"/><text x="60" y="58" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">Assalam</text><text x="60" y="82" text-anchor="middle" fill="#D9FDD3" font-size="16" font-weight="600">o Alaikum</text></svg>` },
      { label: "JazakAllah", svg: `<svg viewBox="0 0 120 120"><rect x="6" y="6" width="108" height="108" rx="28" fill="#1D4ED8"/><text x="60" y="56" text-anchor="middle" fill="#fff" font-size="19" font-weight="700">JazakAllah</text><text x="60" y="80" text-anchor="middle" fill="#DBEAFE" font-size="15">Khair ✨</text></svg>` },
      { label: "Mashallah", svg: `<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="54" fill="#0F766E"/><text x="60" y="64" text-anchor="middle" fill="#fff" font-size="19" font-weight="700">MashaAllah</text></svg>` },
      { label: "Love", svg: `<svg viewBox="0 0 120 120"><path d="M60 102S16 74 16 42a24 24 0 0 1 44-13 24 24 0 0 1 44 13c0 32-44 60-44 60z" fill="#E11D48"/><text x="60" y="58" text-anchor="middle" fill="#fff" font-size="16" font-weight="700">LOVE</text></svg>` },
      { label: "OK!", svg: `<svg viewBox="0 0 120 120"><rect x="10" y="20" width="100" height="80" rx="22" fill="#F59E0B"/><text x="60" y="70" text-anchor="middle" fill="#fff" font-size="34" font-weight="800">OK!</text></svg>` },
      { label: "Thank You", svg: `<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="54" fill="#6D28D9"/><text x="60" y="56" text-anchor="middle" fill="#fff" font-size="18" font-weight="700">Thank</text><text x="60" y="78" text-anchor="middle" fill="#EDE9FE" font-size="18" font-weight="700">You!</text></svg>` }
    ];

    let activeEmojiTab = "emojis";
    function renderEmojiOrStickers() {
      const grid = $("emojiPanelGrid");
      grid.innerHTML = "";
      if (activeEmojiTab === "emojis") {
        PICKER_EMOJIS.forEach((em) => {
          const b = document.createElement("button");
          b.type = "button"; b.className = "emoji-btn"; b.textContent = em;
          b.onclick = () => {
            msgInput.value += em;
            msgInput.dispatchEvent(new Event("input"));
            $("emojiPopover").classList.add("hidden");
            msgInput.focus();
          };
          grid.appendChild(b);
        });
      } else {
        VECTOR_STICKERS.forEach((st) => {
          const b = document.createElement("button");
          b.type = "button"; b.className = "sticker-tile"; b.title = st.label;
          b.innerHTML = st.svg;
          b.onclick = async () => {
            $("emojiPopover").classList.add("hidden");
            await dispatchMessage({ type: "sticker", stickerSvg: st.svg, stickerEmoji: st.label });
          };
          grid.appendChild(b);
        });
        const textStickerBtn = document.createElement("button");
        textStickerBtn.type = "button"; textStickerBtn.className = "sticker-tile";
        textStickerBtn.style.fontSize = "0.72rem"; textStickerBtn.style.fontWeight = "700";
        textStickerBtn.textContent = "Aa Text";
        textStickerBtn.onclick = () => { $("emojiPopover").classList.add("hidden"); openCustomTextStickerModal(); };
        grid.appendChild(textStickerBtn);

        const customBtn = document.createElement("button");
        customBtn.type = "button"; customBtn.className = "sticker-tile";
        customBtn.style.fontSize = "0.72rem"; customBtn.style.fontWeight = "700";
        customBtn.textContent = "+ Photo";
        customBtn.onclick = () => { $("emojiPopover").classList.add("hidden"); $("stickerUploadInput").click(); };
        grid.appendChild(customBtn);
      }
    }

    function openCustomTextStickerModal() {
      if (!state.activeChatId) return showToast("Open a chat first.");
      const colors = ["#008069", "#1D4ED8", "#7C3AED", "#BE123C", "#EA580C", "#0F172A"];
      let bg = colors[0];
      const body = openModal("Create Custom Text Sticker", `
        <form id="txtStickerForm">
          <div class="form-group">
            <label class="form-label">Sticker Text (up to 18 chars)</label>
            <input id="tsCustomTxt" class="form-input" type="text" required maxlength="18" placeholder="e.g. Eid Mubarak!" />
          </div>
          <div style="display:flex; gap:8px; margin-bottom:14px;">
            ${colors.map((c, idx) => `<button type="button" class="tsc-btn" data-c="${c}" style="width:28px; height:28px; border-radius:999px; background:${c}; border:${idx === 0 ? "3px solid var(--text-primary)" : "2px solid transparent"};"></button>`).join("")}
          </div>
          <button type="submit" class="btn-primary">Send Custom Sticker</button>
        </form>
      `);
      body.querySelectorAll(".tsc-btn").forEach((b) => {
        b.onclick = () => {
          bg = b.getAttribute("data-c");
          body.querySelectorAll(".tsc-btn").forEach((x) => { x.style.border = x === b ? "3px solid var(--text-primary)" : "2px solid transparent"; });
        };
      });
      body.querySelector("#txtStickerForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const txt = body.querySelector("#tsCustomTxt").value.trim();
        if (!txt) return;
        const svg = `<svg viewBox="0 0 120 120"><rect x="6" y="16" width="108" height="88" rx="24" fill="${bg}"/><text x="60" y="66" text-anchor="middle" fill="#fff" font-size="${txt.length > 10 ? 15 : 19}" font-weight="800">${escapeHtml(txt)}</text></svg>`;
        closeModal();
        await dispatchMessage({ type: "sticker", stickerSvg: svg, stickerEmoji: txt });
      };
    }
    $("emojiTabEmojis").addEventListener("click", (e) => {
      e.stopPropagation(); activeEmojiTab = "emojis";
      $("emojiTabEmojis").classList.add("active"); $("emojiTabStickers").classList.remove("active");
      renderEmojiOrStickers();
    });
    $("emojiTabStickers").addEventListener("click", (e) => {
      e.stopPropagation(); activeEmojiTab = "stickers";
      $("emojiTabStickers").classList.add("active"); $("emojiTabEmojis").classList.remove("active");
      renderEmojiOrStickers();
    });
    $("stickerUploadInput").addEventListener("change", async (e) => {
      const f = e.target.files[0]; e.target.value = "";
      if (!f || !state.activeChatId) return;
      const small = await compressImageToBlob(f, 256, 0.85);
      await handleChatMediaUpload(small, "image", { text: "" });
    });

    renderEmojiOrStickers();
    $("toggleEmojiBtn").addEventListener("click", (e) => {
      e.stopPropagation(); $("attachPopover").classList.add("hidden"); $("emojiPopover").classList.toggle("hidden");
    });
    $("toggleAttachBtn").addEventListener("click", (e) => {
      e.stopPropagation(); $("emojiPopover").classList.add("hidden"); $("attachPopover").classList.toggle("hidden");
    });
    document.addEventListener("click", (ev) => {
      $("emojiPopover").classList.add("hidden");
      $("attachPopover").classList.add("hidden");
      $("quickReplyPopover").classList.add("hidden");
      $("sidebarMenuPopover").classList.add("hidden");
      $("chatHeaderMenuPopover").classList.add("hidden");
      const ctxMenu = $("msgContextMenu");
      if (!ctxMenu.contains(ev.target) && Date.now() - (window.__wcMenuOpenedAt || 0) > 450) {
        ctxMenu.classList.add("hidden");
      }
    });

    function openMediaPreviewBeforeSend(file, mediaKind, extra = {}) {
      if (!file || !state.activeChatId) return;
      const previewUrl = URL.createObjectURL(file);
      const isImg = mediaKind === "image";
      const isVid = mediaKind === "video";
      const previewHtml = isImg
        ? `<img src="${escapeHtml(previewUrl)}" alt="Preview" style="max-width:100%; max-height:240px; object-fit:contain;" />`
        : isVid
        ? `<video src="${escapeHtml(previewUrl)}" controls playsinline style="max-width:100%; max-height:240px;"></video>`
        : `<div style="padding:26px; color:#fff;">${escapeHtml(file.name)} (${escapeHtml(formatBytes(file.size))})</div>`;

      const body = openModal(extra.viewOnce ? "Send View Once" : `Send ${mediaKind.toUpperCase()}`, `
        <form id="mediaSendPreviewForm">
          <div style="background:#0B141A; border-radius:12px; overflow:hidden; margin-bottom:12px; text-align:center;">${previewHtml}</div>
          ${isImg ? `<label style="display:flex; align-items:center; gap:8px; font-size:0.82rem; margin-bottom:10px;"><input type="checkbox" id="sendHdChk" /> <span>Send in HD Quality</span></label>` : ""}
          <div class="form-group">
            <input id="mediaCaptionInput" class="form-input" type="text" maxlength="200" placeholder="Add a caption..." />
          </div>
          <button type="submit" class="btn-primary">Send</button>
        </form>
      `);
      body.querySelector("#mediaSendPreviewForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const caption = body.querySelector("#mediaCaptionInput").value.trim();
        const hd = Boolean(body.querySelector("#sendHdChk")?.checked);
        closeModal();
        URL.revokeObjectURL(previewUrl);
        await handleChatMediaUpload(file, mediaKind, { ...extra, text: caption, caption, hd });
      };
    }

    function getChatDisplayTitle(chatId) {
      if (!chatId) return "Chat";
      const uc = state.userChats[chatId] || {};
      const meta = state.chatMetas[chatId] || {};
      const ch = state.channels[chatId] || {};
      const type = uc.type || meta.type || (chatId.startsWith("ch_") ? "channel" : chatId.startsWith("dm_") ? "dm" : "dm");
      if (type === "dm" && uc.peerUid) {
        const peer = state.usersCache[uc.peerUid];
        return peer?.displayName || (peer?.username ? `@${peer.username}` : uc.title) || "Contact";
      }
      return ch.title || meta.title || uc.title || "Group";
    }

    window.__onAndroidUploadProgress = (rawPayload) => {
      try {
        const info = typeof rawPayload === "string" ? JSON.parse(rawPayload) : rawPayload;
        if (!info || !info.uploadId) return;
        const bar = $("uploadProgressBar");
        const pct = Number(info.pct || 0);
        const kindLabel = info.mediaKind === "video" ? "Video"
          : info.mediaKind === "image" ? "Photo"
          : info.mediaKind === "audio" ? "Voice message"
          : "File";
        const recip = info.recipientName || getChatDisplayTitle(info.chatId) || "Chat";
        const fname = info.fileName || "file";

        if (info.status === "uploading") {
          bar.classList.remove("hidden");
          const pending = state.pendingAndroidUploads?.[info.uploadId];
          if (pending?.fileBlob && pending.fileBlob.size > 0 && info.blobId && !state.blobObjectUrls[info.blobId]) {
            if (pending.fileBlob.size <= 25 * 1024 * 1024) cacheBlobLocally(info.blobId, pending.fileBlob);
            try { state.blobObjectUrls[info.blobId] = URL.createObjectURL(pending.fileBlob); } catch (_) {}
          }
          $("uploadProgressLabel").textContent = info.blobId
            ? `Sent! Uploading remaining ${kindLabel} to ${recip} · ${fname}`
            : `Sending ${kindLabel} to ${recip} · ${fname}`;
          $("uploadProgressPct").textContent = `${pct}%`;
          $("uploadProgressFill").style.width = `${pct}%`;
        } else if (info.status === "done") {
          $("uploadProgressLabel").textContent = `Sent ${kindLabel} to ${recip}`;
          $("uploadProgressPct").textContent = "100%";
          $("uploadProgressFill").style.width = "100%";
          setTimeout(() => bar.classList.add("hidden"), 900);
          const pending = state.pendingAndroidUploads?.[info.uploadId];
          if (pending?.fileBlob && pending.fileBlob.size > 0 && info.blobId && !state.blobObjectUrls[info.blobId]) {
            if (pending.fileBlob.size <= 25 * 1024 * 1024) cacheBlobLocally(info.blobId, pending.fileBlob);
            try { state.blobObjectUrls[info.blobId] = URL.createObjectURL(pending.fileBlob); } catch (_) {}
          }
          if (state.pendingAndroidUploads) delete state.pendingAndroidUploads[info.uploadId];
          showToast(`Sent ${kindLabel} to ${recip}!`);
        } else if (info.status === "error") {
          bar.classList.add("hidden");
          if (state.pendingAndroidUploads) delete state.pendingAndroidUploads[info.uploadId];
          showToast(`Upload failed (${recip}): ${info.error || "Error"}`, 4500);
        }
      } catch (_) {}
    };

    async function handleChatMediaUpload(file, mediaKind, extra = {}) {
      const targetChatId = extra.targetChatId || state.activeChatId;
      if (!file || !targetChatId) return;
      if (!firebaseReady || !db) {
        return showToast("You are offline. Connect to internet to send media.");
      }
      const recipientName = getChatDisplayTitle(targetChatId);
      const kindLabel = mediaKind === "video" ? "Video"
        : mediaKind === "image" ? "Photo"
        : mediaKind === "audio" ? "Voice message"
        : "File";
      const bar = $("uploadProgressBar");
      bar.classList.remove("hidden");
      $("uploadProgressLabel").textContent = `Sending ${kindLabel} to ${recipientName} (${formatBytes(file.size)})`;
      $("uploadProgressPct").textContent = "0%";
      $("uploadProgressFill").style.width = "0%";

      const isBroadcast = Boolean(state.broadcastLists[targetChatId]);
      const hasAndroidBridge = Boolean(
        !isBroadcast &&
        (window.AndroidBridge?.startPickedFileUpload ||
          (window.AndroidBridge?.beginBackgroundMediaUpload &&
            window.AndroidBridge?.appendBackgroundMediaChunk &&
            window.AndroidBridge?.commitBackgroundMediaUpload))
      );

      if (hasAndroidBridge) {
        try {
          let fileToSend = file;
          if (!file.__shareUrl && file.type?.startsWith("image/") && !extra.hd) {
            fileToSend = await compressImageToBlob(file, extra.maxWidth || 1280, 0.84);
          }
          const chatMeta = state.chatMetas[targetChatId] || {};
          const chatType = (state.userChats[targetChatId]?.type || chatMeta.type || (targetChatId.startsWith("ch_") ? "channel" : ""));
          let replyObj = null;
          if (state.replyTo && targetChatId === state.activeChatId) {
            replyObj = state.replyTo;
            state.replyTo = null;
            $("replyPreviewBar").classList.add("hidden");
          }
          const idToken = state.user && typeof state.user.getIdToken === "function"
            ? await state.user.getIdToken().catch(() => "")
            : "";
          const metaPayload = {
            chatId: targetChatId,
            chatType,
            recipientName,
            mediaKind,
            fileName: file.name || fileToSend.name || "file",
            mimeType: fileToSend.type || file.type || "application/octet-stream",
            fileSize: Number(fileToSend.size || file.size || 0),
            shareUrl: String(file.__shareUrl || ""),
            caption: String(extra.text || extra.caption || "").trim(),
            viewOnce: Boolean(extra.viewOnce),
            disappearSec: Number(chatMeta.disappearSec || 0),
            replyTo: replyObj,
            uid: state.user?.uid || "",
            idToken,
            refreshToken: state.user?.refreshToken || ""
          };

          if (window.AndroidBridge?.startPickedFileUpload && (fileToSend === file || Boolean(file.__shareUrl))) {
            const fastUploadId = window.AndroidBridge.startPickedFileUpload(JSON.stringify(metaPayload));
            if (fastUploadId) {
              state.pendingAndroidUploads = state.pendingAndroidUploads || {};
              state.pendingAndroidUploads[fastUploadId] = {
                chatId: targetChatId,
                recipientName,
                fileName: metaPayload.fileName,
                mediaKind,
                fileBlob: (fileToSend instanceof Blob) ? fileToSend : null
              };
              showToast(`Sending ${kindLabel} to ${recipientName} in background...`);
              return;
            }
          }

          if (file.__shareUrl && !(fileToSend instanceof Blob)) {
            const resp = await fetch(file.__shareUrl);
            const blob = await resp.blob();
            fileToSend = new File([blob], metaPayload.fileName, { type: metaPayload.mimeType || blob.type || "application/octet-stream" });
            metaPayload.fileSize = fileToSend.size;
          }

          if (
            fileToSend.size <= 8 * 1024 * 1024 &&
            window.AndroidBridge?.beginBackgroundMediaUpload &&
            window.AndroidBridge?.appendBackgroundMediaChunk &&
            window.AndroidBridge?.commitBackgroundMediaUpload
          ) {
            const uploadId = window.AndroidBridge.beginBackgroundMediaUpload(JSON.stringify(metaPayload));
            if (uploadId) {
              const CHUNK_SIZE = 131072;
              let chunkIdx = 0;
              for (let offset = 0; offset < fileToSend.size; offset += CHUNK_SIZE) {
                const slice = fileToSend.slice(offset, Math.min(fileToSend.size, offset + CHUNK_SIZE));
                const buf = await slice.arrayBuffer();
                const b64 = arrayBufferToBase64(buf);
                const ok = window.AndroidBridge.appendBackgroundMediaChunk(uploadId, b64);
                if (!ok) throw new Error("Could not buffer file for background upload");
                chunkIdx++;
                if (chunkIdx % 4 === 0) {
                  await new Promise((r) => setTimeout(r, 0));
                }
              }
              if (fileToSend.size === 0) {
                window.AndroidBridge.appendBackgroundMediaChunk(uploadId, "");
              }
              state.pendingAndroidUploads = state.pendingAndroidUploads || {};
              state.pendingAndroidUploads[uploadId] = {
                chatId: targetChatId,
                recipientName,
                fileName: metaPayload.fileName,
                mediaKind,
                fileBlob: (fileToSend instanceof Blob) ? fileToSend : null
              };
              const started = window.AndroidBridge.commitBackgroundMediaUpload(uploadId);
              if (started) {
                showToast(`Sending ${kindLabel} to ${recipientName} in background...`);
                return;
              }
            }
          }
        } catch (bgErr) {
          console.warn("Background upload handoff fallback to web:", bgErr);
        }
      }

      if (file.__shareUrl && !(file instanceof Blob)) {
        const resp = await fetch(file.__shareUrl);
        const blob = await resp.blob();
        file = new File([blob], file.name || "shared_file", { type: file.type || blob.type || "application/octet-stream" });
      }

      let dispatchedEarly = false;
      try {
        const res = await uploadAnySizeMediaReal(file, `chatMedia/${targetChatId}`, (pct) => {
          $("uploadProgressPct").textContent = `${pct}%`;
          $("uploadProgressFill").style.width = `${pct}%`;
          if (dispatchedEarly && pct < 100) {
            $("uploadProgressLabel").textContent = `Sent! Uploading remaining ${kindLabel} to ${recipientName} (${pct}%)`;
          }
          document.title = `${pct}% · Sending ${kindLabel} to ${recipientName}`;
        }, {
          hd: Boolean(extra.hd),
          useRtdbStream: true,
          onEarlyDispatch: async (earlyRes) => {
            dispatchedEarly = true;
            await dispatchMessage({
              type: mediaKind,
              mediaUrl: earlyRes.mediaUrl || "",
              mediaBlobId: earlyRes.mediaBlobId || "",
              mimeType: earlyRes.mimeType || file.type || "",
              totalChunks: earlyRes.totalChunks || 0,
              fileName: file.name || "",
              fileSize: file.size || 0,
              ...extra
            }, targetChatId);
            showToast(`Sent ${kindLabel} to ${recipientName}!`);
          },
          onComplete: () => {
            document.title = "WhatsChat Business";
            bar.classList.add("hidden");
          },
          onError: (err) => {
            document.title = "WhatsChat Business";
            bar.classList.add("hidden");
            showToast("Upload failed: " + (err?.message || "Error"), 4500);
          }
        });

        if (!dispatchedEarly) {
          await dispatchMessage({
            type: mediaKind,
            mediaUrl: res.mediaUrl || "",
            mediaBlobId: res.mediaBlobId || "",
            mimeType: res.mimeType || file.type || "",
            totalChunks: res.totalChunks || 0,
            fileName: file.name || "",
            fileSize: file.size || 0,
            ...extra
          }, targetChatId);
          showToast(`Sent ${kindLabel} to ${recipientName}!`);
          document.title = "WhatsChat Business";
          bar.classList.add("hidden");
        } else if (!res.backgroundPromise) {
          document.title = "WhatsChat Business";
          bar.classList.add("hidden");
        }
      } catch (err) {
        document.title = "WhatsChat Business";
        bar.classList.add("hidden");
        showToast("Upload failed: " + (err.message || "Error"), 4500);
      }
    }

    function openLiveCameraModal(onCaptured) {
      let stream = null;
      const body = openModal("Camera", `
        <div style="background:#000; border-radius:12px; overflow:hidden; margin-bottom:12px; text-align:center;">
          <video id="camPreviewVid" autoplay playsinline muted style="width:100%; max-height:280px; object-fit:cover;"></video>
        </div>
        <div style="display:flex; gap:8px;">
          <button type="button" id="snapPhotoBtn" class="btn-primary" style="flex:1;">Take Photo</button>
        </div>
      `);
      const vid = body.querySelector("#camPreviewVid");
      navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" }, audio: false })
        .then((s) => { stream = s; vid.srcObject = s; })
        .catch((err) => { closeModal(); showToast("Camera error: " + err.message); });

      body.querySelector("#snapPhotoBtn").onclick = () => {
        const canvas = document.createElement("canvas");
        canvas.width = vid.videoWidth || 720; canvas.height = vid.videoHeight || 540;
        canvas.getContext("2d").drawImage(vid, 0, 0, canvas.width, canvas.height);
        if (stream) stream.getTracks().forEach((t) => t.stop());
        canvas.toBlob((blob) => {
          closeModal();
          if (blob) onCaptured(new File([blob], `camera_${Date.now()}.jpg`, { type: "image/jpeg" }));
        }, "image/jpeg", 0.9);
      };
    }

    $("attachPhotoBtn").addEventListener("click", () => $("chatImageInput").click());
    $("attachVideoBtn").addEventListener("click", () => $("chatVideoInput").click());
    $("attachDocBtn").addEventListener("click", () => $("chatDocInput").click());
    $("attachViewOnceBtn").addEventListener("click", () => $("chatViewOnceInput").click());
    $("attachCameraBtn").addEventListener("click", () => openLiveCameraModal((f) => openMediaPreviewBeforeSend(f, "image")));
    $("composerCamBtn").addEventListener("click", () => openLiveCameraModal((f) => openMediaPreviewBeforeSend(f, "image")));
    $("attachCatalogBtn").addEventListener("click", () => openSendCatalogToChatModal());
    $("attachInvoiceBtn").addEventListener("click", () => openCreateInvoiceModal());
    $("attachQuickReplyBtn").addEventListener("click", () => openInsertQuickReplyModal());
    $("attachScheduleBtn").addEventListener("click", () => openScheduleMessageModal(state.activeChatId));

    // Drag & Drop File Sharing into Active Chat
    const chatPaneEl = $("chatPaneMain");
    const dropOverlayEl = $("chatDropOverlay");
    let dragDepth = 0;
    chatPaneEl.addEventListener("dragenter", (e) => {
      if (!state.activeChatId) return;
      if (e.dataTransfer && Array.from(e.dataTransfer.types || []).includes("Files")) {
        e.preventDefault();
        dragDepth++;
        dropOverlayEl.classList.remove("hidden");
      }
    });
    chatPaneEl.addEventListener("dragover", (e) => {
      if (!state.activeChatId) return;
      if (e.dataTransfer && Array.from(e.dataTransfer.types || []).includes("Files")) {
        e.preventDefault();
      }
    });
    chatPaneEl.addEventListener("dragleave", () => {
      dragDepth = Math.max(0, dragDepth - 1);
      if (dragDepth === 0) dropOverlayEl.classList.add("hidden");
    });
    chatPaneEl.addEventListener("drop", (e) => {
      e.preventDefault();
      dragDepth = 0;
      dropOverlayEl.classList.add("hidden");
      if (!state.activeChatId) return showToast("Open a chat first to drop files.");
      const f = e.dataTransfer?.files?.[0];
      if (!f) return;
      const isVid = f.type.startsWith("video/") || /\.(mp4|webm|mov|mkv|3gp)$/i.test(f.name);
      const isImg = f.type.startsWith("image/");
      openMediaPreviewBeforeSend(f, isVid ? "video" : isImg ? "image" : "document");
    });

    $("chatImageInput").addEventListener("change", (e) => { if (e.target.files[0]) openMediaPreviewBeforeSend(e.target.files[0], "image"); e.target.value = ""; });
    $("chatVideoInput").addEventListener("change", (e) => { if (e.target.files[0]) openMediaPreviewBeforeSend(e.target.files[0], "video"); e.target.value = ""; });
    $("chatDocInput").addEventListener("change", (e) => { if (e.target.files[0]) openMediaPreviewBeforeSend(e.target.files[0], "document"); e.target.value = ""; });
    $("chatViewOnceInput").addEventListener("change", (e) => {
      const f = e.target.files[0]; e.target.value = "";
      if (!f) return;
      const isVid = f.type.startsWith("video/") || /\.(mp4|webm|mov|mkv|3gp)$/i.test(f.name);
      openMediaPreviewBeforeSend(f, isVid ? "video" : "image", { viewOnce: true });
    });

    $("attachPollBtn").addEventListener("click", () => {
      if (!state.activeChatId) return;
      const body = openModal("Create Poll", `
        <form id="createPollForm">
          <div class="form-group">
            <label class="form-label">Question</label>
            <input id="pollQuestionIn" class="form-input" type="text" required maxlength="140" placeholder="Ask a question..." />
          </div>
          <div class="form-group">
            <label class="form-label">Options</label>
            <input class="form-input poll-opt-in" type="text" required placeholder="Option 1" style="margin-bottom:6px;" />
            <input class="form-input poll-opt-in" type="text" required placeholder="Option 2" style="margin-bottom:6px;" />
            <input class="form-input poll-opt-in" type="text" placeholder="Option 3 (Optional)" style="margin-bottom:6px;" />
            <input class="form-input poll-opt-in" type="text" placeholder="Option 4 (Optional)" />
          </div>
          <label style="display:flex; align-items:center; gap:8px; font-size:0.84rem; margin-bottom:12px;">
            <input type="checkbox" id="pollMultiChk" checked /> <span>Allow multiple answers</span>
          </label>
          <button type="submit" class="btn-primary">Send Poll</button>
        </form>
      `);
      body.querySelector("#createPollForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const q = body.querySelector("#pollQuestionIn").value.trim();
        const opts = Array.from(body.querySelectorAll(".poll-opt-in")).map((i) => i.value.trim()).filter(Boolean);
        const multi = body.querySelector("#pollMultiChk").checked;
        if (!q || opts.length < 2) return showToast("Enter a question and at least 2 options.");
        closeModal();
        await dispatchMessage({ type: "poll", pollQuestion: q, pollOptions: opts, pollMulti: multi, pollVotes: {} });
      };
    });

    $("attachEventBtn").addEventListener("click", () => {
      if (!state.activeChatId) return;
      const body = openModal("Create Event", `
        <form id="createEventForm">
          <div class="form-group">
            <label class="form-label">Event Name</label>
            <input id="evTitleIn" class="form-input" type="text" required maxlength="80" placeholder="e.g. Weekend Meetup" />
          </div>
          <div class="form-group">
            <label class="form-label">Date &amp; Time</label>
            <input id="evDateIn" class="form-input" type="datetime-local" required />
          </div>
          <div class="form-group">
            <label class="form-label">Location or Link (Optional)</label>
            <input id="evPlaceIn" class="form-input" type="text" maxlength="100" placeholder="Place or link" />
          </div>
          <button type="submit" class="btn-primary">Send Event</button>
        </form>
      `);
      body.querySelector("#createEventForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#evTitleIn").value.trim();
        const dt = body.querySelector("#evDateIn").value;
        const place = body.querySelector("#evPlaceIn").value.trim();
        if (!title || !dt) return;
        closeModal();
        await dispatchMessage({
          type: "event", eventTitle: title,
          eventDate: new Date(dt).toLocaleString(), eventPlace: place,
          eventRsvps: { [state.user.uid]: "going" }
        });
      };
    });

    $("attachContactBtn").addEventListener("click", () => {
      if (!state.activeChatId) return;
      const fUids = Object.keys(state.friends || {});
      if (!fUids.length) return showToast("Add friends first to share a contact.");
      const html = fUids.map((uid) => {
        const u = state.usersCache[uid] || { displayName: uid, username: "user" };
        return `<div class="list-row share-c-row" data-uid="${escapeHtml(uid)}">
          <div class="avatar avatar-sm">${escapeHtml((u.displayName || "U")[0].toUpperCase())}</div>
          <div class="row-main"><div class="row-title">${escapeHtml(u.displayName)}</div><div class="row-sub">@${escapeHtml(u.username)}</div></div>
          <button type="button" class="btn-primary" style="width:auto; min-height:32px; padding:0 12px; font-size:0.78rem;">Share</button>
        </div>`;
      }).join("");
      const body = openModal("Share Contact", `<div>${html}</div>`);
      body.querySelectorAll(".share-c-row").forEach((r) => {
        r.onclick = async () => {
          const uid = r.getAttribute("data-uid");
          const u = state.usersCache[uid] || {};
          closeModal();
          await dispatchMessage({ type: "contact", contactUid: uid, contactName: u.displayName || "User", contactUsername: u.username || "user" });
        };
      });
    });

    // Voice Recording with Pause/Resume
    let voiceShouldSend = false;
    $("voiceRecordBtn").addEventListener("click", async () => {
      if (!state.activeChatId) return;
      try {
        const stream = await acquireCleanMicStream();
        state.audioChunks = []; voiceShouldSend = false; state.recPaused = false;
        const mr = new MediaRecorder(stream);
        state.mediaRecorder = mr; state.recSeconds = 0;
        $("voiceRecordTimer").textContent = "00:00";
        $("pauseVoiceRecBtn").textContent = "Pause";
        $("voiceRecordingBar").classList.remove("hidden");
        const recChatId = state.activeChatId;
        if (recChatId && state.user) {
          set(ref(db, `typing/${recChatId}/${state.user.uid}`), { ts: Date.now(), mode: "recording" });
        }
        clearInterval(state.recTimer);
        state.recTimer = setInterval(() => {
          if (state.recPaused) return;
          state.recSeconds++;
          const m = String(Math.floor(state.recSeconds / 60)).padStart(2, "0");
          const s = String(state.recSeconds % 60).padStart(2, "0");
          $("voiceRecordTimer").textContent = `${m}:${s}`;
          if (state.recSeconds % 3 === 0 && recChatId && state.user) {
            set(ref(db, `typing/${recChatId}/${state.user.uid}`), { ts: Date.now(), mode: "recording" });
          }
        }, 1000);
        mr.ondataavailable = (ev) => { if (ev.data.size > 0) state.audioChunks.push(ev.data); };
        mr.onstop = async () => {
          clearInterval(state.recTimer);
          if (recChatId && state.user) set(ref(db, `typing/${recChatId}/${state.user.uid}`), 0);
          stream.getTracks().forEach((t) => t.stop());
          $("voiceRecordingBar").classList.add("hidden");
          if (!voiceShouldSend || !state.audioChunks.length) return;
          const voiceMime = mr.mimeType || "audio/webm";
          const voiceExt = voiceMime.includes("mp4") ? "m4a" : (voiceMime.includes("ogg") ? "ogg" : "webm");
          const blob = new Blob(state.audioChunks, { type: voiceMime });
          await handleChatMediaUpload(new File([blob], `voice_${Date.now()}.${voiceExt}`, { type: voiceMime }), "audio");
        };
        mr.start();
      } catch (err) {
        showToast("Microphone denied: " + err.message);
      }
    });
    $("pauseVoiceRecBtn").addEventListener("click", () => {
      const mr = state.mediaRecorder;
      if (!mr) return;
      if (mr.state === "recording") { mr.pause(); state.recPaused = true; $("pauseVoiceRecBtn").textContent = "Resume"; }
      else if (mr.state === "paused") { mr.resume(); state.recPaused = false; $("pauseVoiceRecBtn").textContent = "Pause"; }
    });
    $("cancelVoiceRecBtn").addEventListener("click", () => {
      voiceShouldSend = false;
      if (state.mediaRecorder && state.mediaRecorder.state !== "inactive") state.mediaRecorder.stop();
    });
    $("sendVoiceRecBtn").addEventListener("click", () => {
      voiceShouldSend = true;
      if (state.mediaRecorder && state.mediaRecorder.state !== "inactive") state.mediaRecorder.stop();
    });

    // Location & Live Location
    $("attachLocationBtn").addEventListener("click", () => {
      if (!navigator.geolocation) return showToast("Geolocation not supported.");
      showToast("Getting current GPS location...");
      navigator.geolocation.getCurrentPosition(
        async (pos) => {
          await dispatchMessage({ type: "location", coords: { lat: pos.coords.latitude, lng: pos.coords.longitude, updatedAt: Date.now() } });
          showToast("Location sent!");
        },
        (err) => showToast("Location error: " + err.message),
        { enableHighAccuracy: true, timeout: 15000 }
      );
    });

    $("attachLiveLocationBtn").addEventListener("click", () => {
      if (!navigator.geolocation) return showToast("Geolocation not supported.");
      if (state.liveWatchId !== null) return showToast("Live location already active.");
      const body = openModal("Share Live Location", `
        <p style="margin-top:0; font-size:0.86rem; color:var(--text-secondary);">Choose how long to share your live location:</p>
        <div style="display:flex; gap:8px;">
          <button type="button" class="btn-secondary live-dur-btn" data-min="15" style="flex:1;">15 mins</button>
          <button type="button" class="btn-secondary live-dur-btn" data-min="60" style="flex:1;">1 hour</button>
          <button type="button" class="btn-secondary live-dur-btn" data-min="480" style="flex:1;">8 hours</button>
        </div>
      `);
      body.querySelectorAll(".live-dur-btn").forEach((b) => {
        b.onclick = () => {
          const mins = Number(b.getAttribute("data-min"));
          closeModal();
          showToast(`Starting Live Location (${mins} min)...`);
          navigator.geolocation.getCurrentPosition(
            async (pos) => {
              const expiresAt = Date.now() + mins * 60 * 1000;
              const msgRef = await dispatchMessage({
                type: "live_location", liveActive: true, expiresAt,
                liveCoords: { lat: pos.coords.latitude, lng: pos.coords.longitude, updatedAt: Date.now() }
              });
              if (!msgRef) return;
              state.liveMsgRef = msgRef;
              $("liveLocationActiveBar").classList.remove("hidden");
              state.liveWatchId = navigator.geolocation.watchPosition(
                (upd) => {
                  if (Date.now() > expiresAt) { stopLiveLocationSharing(); return; }
                  set(ref(db, `chats/${state.activeChatId}/messages/${msgRef.key}/liveCoords`), {
                    lat: upd.coords.latitude, lng: upd.coords.longitude, updatedAt: Date.now()
                  });
                },
                () => {},
                { enableHighAccuracy: true, maximumAge: 5000 }
              );
            },
            (err) => showToast("Location error: " + err.message),
            { enableHighAccuracy: true, timeout: 15000 }
          );
        };
      });
    });

    function stopLiveLocationSharing() {
      if (state.liveWatchId !== null) { navigator.geolocation.clearWatch(state.liveWatchId); state.liveWatchId = null; }
      if (state.liveMsgRef) { update(state.liveMsgRef, { liveActive: false }); state.liveMsgRef = null; }
      $("liveLocationActiveBar").classList.add("hidden");
      showToast("Live Location stopped.");
    }
    $("stopLiveLocationBtn").addEventListener("click", stopLiveLocationSharing);

    /* ==================== GROUPS, INVITE LINKS & COMMUNITIES ==================== */
    function openCreateGroupModal(communityId = null) {
      const fIds = Object.keys(state.friends || {});
      const membersHtml = fIds.length
        ? fIds.map((u) => {
            const usr = state.usersCache[u] || { displayName: u, username: "user" };
            return `<label style="display:flex; align-items:center; gap:8px; padding:7px 0; border-bottom:1px solid var(--border-color);">
              <input type="checkbox" class="grp-member-chk" value="${escapeHtml(u)}" />
              <span><strong>${escapeHtml(usr.displayName)}</strong> (@${escapeHtml(usr.username)})</span>
            </label>`;
          }).join("")
        : `<div style="font-size:0.82rem; color:var(--text-secondary); padding:8px 0;">You can create the group now and share its Invite Link for others to auto-join.</div>`;

      const body = openModal(communityId ? "Add New Group to Community" : "New Group", `
        <form id="createGroupForm">
          <div class="form-group">
            <label class="form-label">Group Name</label>
            <input id="grpTitleIn" class="form-input" type="text" required maxlength="50" placeholder="e.g. Study Circle" />
          </div>
          <div class="form-group">
            <label class="form-label">Description (Optional)</label>
            <input id="grpDescIn" class="form-input" type="text" maxlength="160" placeholder="What is this group about?" />
          </div>
          <div class="form-group">
            <label class="form-label">Add Friends (${fIds.length})</label>
            <div style="max-height:170px; overflow:auto; border:1px solid var(--border-color); border-radius:10px; padding:6px 10px;">${membersHtml}</div>
          </div>
          <button type="submit" class="btn-primary">Create Group &amp; Get Invite Link</button>
        </form>
      `);

      body.querySelector("#createGroupForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#grpTitleIn").value.trim();
        const description = body.querySelector("#grpDescIn").value.trim();
        if (!title) return;

        const grpRef = push(ref(db, "groups"));
        const groupId = `grp_${grpRef.key}`;
        const inviteCode = Math.random().toString(36).slice(2, 10);
        const now = Date.now();
        const myUid = state.user.uid;

        const members = { [myUid]: { role: "admin", joinedAt: now } };
        const participants = { [myUid]: true };
        body.querySelectorAll(".grp-member-chk:checked").forEach((c) => {
          members[c.value] = { role: "member", joinedAt: now };
          participants[c.value] = true;
        });

        const updates = {
          [`groups/${groupId}`]: {
            id: groupId, title, description, createdBy: myUid, createdAt: now,
            inviteCode, communityId: communityId || "", announcementOnly: false, members
          },
          [`groupInvites/${groupId}`]: { groupId, code: inviteCode, title, active: true, createdAt: now },
          [`chats/${groupId}/meta`]: {
            type: "group", title, description, inviteCode, announcementOnly: false,
            lastMessage: `${state.profile.displayName} created group "${title}"`, lastMessageAt: now
          },
          [`chats/${groupId}/participants`]: participants
        };
        Object.keys(participants).forEach((pUid) => {
          updates[`userChats/${pUid}/${groupId}`] = { type: "group", title, unread: pUid === myUid ? 0 : 1, updatedAt: now };
        });
        if (communityId) {
          updates[`communities/${communityId}/groups/${groupId}`] = { id: groupId, title, addedAt: now };
        }

        await update(ref(db), updates);
        await push(ref(db, `chats/${groupId}/messages`), {
          type: "system", text: `@${state.profile.username} created group "${title}".`, senderId: myUid, createdAt: now
        });

        closeModal();
        switchNav("chats");
        openChat(groupId);
        const link = getInviteLink(groupId, inviteCode);
        openQrShareModal(title, link, "Group Created · Invite Link & QR");
      };
    }

    $("emptyNewGroupBtn").addEventListener("click", () => openCreateGroupModal(null));

    function copyActiveGroupInvite() {
      const cid = state.activeChatId;
      if (!cid) return;
      const uc = state.userChats[cid] || {};
      const meta = state.chatMetas[cid] || {};
      const type = uc.type || meta.type || (cid.startsWith("ch_") ? "channel" : "group");
      if (type === "channel") {
        const ch = state.activeChannelData || state.channels[cid] || {};
        const code = ch.inviteCode || meta.inviteCode || "";
        const link = getChannelInviteLink(cid, code);
        navigator.clipboard?.writeText(link);
        openQrShareModal(ch.title || meta.title || "Channel", link, "Channel Invite Link & QR");
        return;
      }
      const g = state.activeGroupData;
      const code = g?.inviteCode || meta.inviteCode || "";
      if (!code) return showToast("Invite link unavailable.");
      const link = getInviteLink(cid, code);
      navigator.clipboard?.writeText(link);
      openQrShareModal(g?.title || meta.title || "Group", link, "Group Invite Link & QR");
    }
    $("headerCopyInviteBtn").addEventListener("click", copyActiveGroupInvite);

    async function joinGroupByInvite(groupId, code) {
      try {
        const invSnap = await get(ref(db, `groupInvites/${groupId}`));
        if (!invSnap.exists() || !invSnap.val().active) {
          return showToast("This group invite link is invalid or revoked.", 4500);
        }
        const inv = invSnap.val();
        if (inv.code && code && inv.code !== code) {
          return showToast("This group invite link has expired or been reset.", 4500);
        }
        const myUid = state.user.uid;
        const now = Date.now();
        const existing = await get(ref(db, `groups/${groupId}/members/${myUid}`));
        if (!existing.exists()) {
          await update(ref(db), {
            [`groups/${groupId}/members/${myUid}`]: { role: "member", joinedAt: now },
            [`chats/${groupId}/participants/${myUid}`]: true,
            [`userChats/${myUid}/${groupId}`]: { type: "group", title: inv.title || "Group", unread: 0, updatedAt: now }
          });
          await push(ref(db, `chats/${groupId}/messages`), {
            type: "system", text: `@${state.profile.username} joined via invite link.`, senderId: myUid, createdAt: now
          });
          showToast(`Joined "${inv.title || "Group"}"!`);
        } else {
          showToast(`Opened "${inv.title || "Group"}"`);
        }
        switchNav("chats");
        openChat(groupId);
      } catch (err) {
        showToast("Could not join group: " + err.message, 4500);
      }
    }

    /* ==================== CHAT / GROUP / BROADCAST INFO, WALLPAPER, STARRED & EXPORT ==================== */
    $("chatInfoTrigger").addEventListener("click", openCurrentChatInfo);

    async function openCurrentChatInfo() {
      const cid = state.activeChatId;
      if (!cid) return;
      const uc = state.userChats[cid] || {};
      const meta = state.chatMetas[cid] || {};
      const type = uc.type || meta.type || "dm";
      const myUid = state.user.uid;
      const peer = type === "dm" && uc.peerUid ? (state.usersCache[uc.peerUid] || await ensureUserCached(uc.peerUid)) : null;
      const g = type === "group" ? (state.activeGroupData || (await get(ref(db, `groups/${cid}`))).val()) : null;
      const myRole = g?.members?.[myUid]?.role || "member";
      const isAdmin = myRole === "admin";
      const title = type === "dm" ? (peer?.displayName || "Contact") : (g?.title || meta.title || uc.title || "Info");

      let extraHtml = "";
      const assignedLabelIds = Object.keys(uc.labels || {}).filter((lid) => state.labels[lid]);
      const labelsCardHtml = `
        <div style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:12px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
            <span class="form-label" style="margin:0;">CRM Chat Labels</span>
            <button type="button" id="infoAssignLabelsBtn" class="btn-secondary" style="min-height:28px; padding:0 10px; font-size:0.74rem;">Assign Labels</button>
          </div>
          <div style="display:flex; flex-wrap:wrap; gap:5px;">
            ${assignedLabelIds.length ? assignedLabelIds.map((lid) => {
              const l = state.labels[lid];
              return `<span class="chat-label-pill" style="background:${escapeHtml(l.color)}20; color:${escapeHtml(l.color)};">${escapeHtml(l.name)}</span>`;
            }).join("") : `<span style="font-size:0.78rem; color:var(--text-secondary);">No CRM labels assigned yet.</span>`}
          </div>
        </div>
      `;

      if (type === "dm" && peer) {
        const isBlocked = Boolean(state.blockedUsers[peer.uid]);
        const biz = peer.businessProfile?.isBusiness ? peer.businessProfile : null;
        let peerCatCount = 0;
        if (biz) {
          const pcSnap = await get(ref(db, `catalog/${peer.uid}`));
          peerCatCount = pcSnap.exists() ? Object.keys(pcSnap.val() || {}).length : 0;
        }
        const openNow = biz ? isBusinessOpenNow(biz) : false;
        extraHtml = `
          ${biz ? `
            <div style="border:1px solid rgba(0,168,132,0.3); background:rgba(0,168,132,0.06); padding:12px; border-radius:13px; margin-bottom:12px;">
              <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                <strong style="font-size:0.94rem; color:var(--wa-emerald);">${escapeHtml(biz.businessName || peer.displayName)}</strong>
                <span style="font-size:0.7rem; font-weight:700; padding:2px 8px; border-radius:999px; background:${openNow ? "rgba(37,211,102,0.18)" : "rgba(239,68,68,0.14)"}; color:${openNow ? "var(--wa-emerald)" : "var(--danger)"};">${openNow ? "Open Now" : "Closed"}</span>
              </div>
              ${biz.category ? `<div style="font-size:0.76rem; font-weight:600; color:var(--text-secondary); margin-top:2px;">${escapeHtml(biz.category)}</div>` : ""}
              ${biz.description ? `<div style="font-size:0.82rem; margin-top:6px;">${escapeHtml(biz.description)}</div>` : ""}
              ${biz.address ? `<div style="font-size:0.76rem; color:var(--text-secondary); margin-top:5px;">Address: ${escapeHtml(biz.address)}</div>` : ""}
              ${biz.website ? `<div style="font-size:0.76rem; color:var(--wa-emerald); margin-top:3px;">${escapeHtml(biz.website)}</div>` : ""}
              <button type="button" id="infoBrowseBizCatBtn" class="btn-primary" style="margin-top:9px; min-height:36px; font-size:0.82rem;">Browse Business Catalog (${peerCatCount})</button>
            </div>
          ` : ""}
          <div style="background:var(--bg-header); padding:12px; border-radius:12px; margin-bottom:12px;">
            <div style="font-size:0.74rem; color:var(--text-secondary);">About</div>
            <div style="font-size:0.88rem; margin-top:3px;">${escapeHtml(peer.bio || "Hey there! I am using WhatsChat.")}</div>
          </div>
          <div style="display:flex; gap:8px; margin-bottom:12px;">
            <button type="button" id="infoVoiceBtn" class="btn-secondary" style="flex:1; color:var(--wa-emerald);">Voice Call</button>
            <button type="button" id="infoVideoBtn" class="btn-secondary" style="flex:1; color:var(--wa-emerald);">Video Call</button>
            <button type="button" id="infoBlockBtn" class="btn-secondary" style="flex:1; color:var(--danger);">${isBlocked ? "Unblock" : "Block"}</button>
          </div>
        `;
      } else if (type === "group" && g) {
        const link = getInviteLink(cid, g.inviteCode || meta.inviteCode || "");
        const mEntries = Object.entries(g.members || {});
        const membersHtml = mEntries.map(([mUid, mInfo]) => {
          const usr = state.usersCache[mUid] || { displayName: mUid, username: "user" };
          const role = mInfo?.role || "member";
          return `<div class="list-row" style="padding:8px 4px;">
            <div class="avatar avatar-sm">${escapeHtml((usr.displayName || "U")[0].toUpperCase())}</div>
            <div class="row-main">
              <div class="row-title">${escapeHtml(usr.displayName)}${mUid === myUid ? " (You)" : ""}</div>
              <div class="row-sub">@${escapeHtml(usr.username)} · ${role === "admin" ? "Admin" : "Member"}</div>
            </div>
            ${isAdmin && mUid !== myUid ? `
              <div style="display:flex; gap:4px;">
                <button type="button" class="btn-secondary grp-role-btn" data-muid="${escapeHtml(mUid)}" data-role="${role}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">${role === "admin" ? "Demote" : "Make Admin"}</button>
                <button type="button" class="btn-secondary grp-kick-btn" data-muid="${escapeHtml(mUid)}" style="min-height:28px; padding:0 8px; font-size:0.72rem; color:var(--danger);">Remove</button>
              </div>
            ` : ""}
          </div>`;
        }).join("");

        extraHtml = `
          ${g.description ? `<p style="font-size:0.84rem; color:var(--text-secondary); margin:0 0 10px;">${escapeHtml(g.description)}</p>` : ""}
          <div style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:12px;">
            <div class="form-label" style="margin-bottom:4px;">Group Auto-Join Invite Link</div>
            <div style="font-size:0.74rem; word-break:break-all; color:var(--text-secondary); margin-bottom:8px;">${escapeHtml(link)}</div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <button type="button" id="infoCopyInvBtn" class="btn-primary" style="flex:1; min-height:34px; font-size:0.8rem;">Copy &amp; QR</button>
              ${isAdmin ? `<button type="button" id="infoResetInvBtn" class="btn-secondary" style="min-height:34px; font-size:0.8rem;">Reset Link</button>` : ""}
            </div>
          </div>
          ${isAdmin ? `
            <div style="display:flex; gap:8px; margin-bottom:12px; flex-wrap:wrap;">
              <button type="button" id="infoEditGroupBtn" class="btn-secondary" style="flex:1;">Edit Group</button>
              <button type="button" id="infoAddMemberBtn" class="btn-secondary" style="flex:1;">+ Add Friend</button>
              <button type="button" id="infoToggleAnnOnlyBtn" class="btn-secondary" style="width:100%;">${g.announcementOnly ? "Allow All Members to Send" : "Restrict to Only Admins"}</button>
            </div>
          ` : ""}
          <div class="form-label">Members (${mEntries.length})</div>
          <div style="max-height:190px; overflow:auto; margin-bottom:12px;">${membersHtml}</div>
          <button type="button" id="infoLeaveGroupBtn" class="btn-secondary" style="width:100%; color:var(--danger); margin-bottom:10px;">Exit Group</button>
        `;
      } else if (type === "broadcast") {
        const bc = state.broadcastLists[cid] || { recipients: {} };
        const recUids = Object.keys(bc.recipients || {});
        extraHtml = `
          <div style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:12px;">
            <div class="form-label">Broadcast Recipients (${recUids.length})</div>
            <div style="font-size:0.82rem; color:var(--text-secondary);">${recUids.map((u) => escapeHtml(state.usersCache[u]?.displayName || u)).join(", ") || "None"}</div>
            <button type="button" id="infoEditBcBtn" class="btn-secondary" style="margin-top:8px; width:100%;">Edit Recipients</button>
          </div>
        `;
      } else if (type === "channel" || cid.startsWith("ch_")) {
        const chSnap = state.channels[cid] || (await get(ref(db, `channels/${cid}`))).val();
        const ch = chSnap || { id: cid, title: meta.title || uc.title || "Channel", ownerUid: meta.ownerUid || "", followers: {} };
        const isChanOwner = ch.ownerUid === myUid;
        const isChanAdmin = isChanOwner || Boolean(ch.admins?.[myUid]);
        const isFollowing = Boolean(ch.followers?.[myUid]);
        const chLink = getChannelInviteLink(cid, ch.inviteCode || "");
        const followerUids = Object.keys(ch.followers || {});
        for (const fUid of followerUids.slice(0, 40)) {
          await ensureUserCached(fUid);
        }
        const followersHtml = followerUids.map((fUid) => {
          const usr = state.usersCache[fUid] || { displayName: fUid, username: "user" };
          const roleLabel = fUid === ch.ownerUid ? "Owner" : (ch.admins?.[fUid] ? "Channel Admin" : "Follower");
          const fIsAdmin = Boolean(ch.admins?.[fUid]);
          return `<div class="list-row" style="padding:8px 4px;">
            <div class="avatar avatar-sm">${escapeHtml((usr.displayName || "U")[0].toUpperCase())}</div>
            <div class="row-main">
              <div class="row-title">${escapeHtml(usr.displayName)}${fUid === myUid ? " (You)" : ""}</div>
              <div class="row-sub">@${escapeHtml(usr.username)} · ${roleLabel}</div>
            </div>
            ${isChanAdmin && fUid !== ch.ownerUid && fUid !== myUid ? `
              <div style="display:flex; gap:4px;">
                <button type="button" class="btn-secondary ch-role-btn" data-fuid="${escapeHtml(fUid)}" data-isadmin="${fIsAdmin ? "1" : "0"}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">${fIsAdmin ? "Demote" : "Make Admin"}</button>
                <button type="button" class="btn-secondary ch-kick-btn" data-fuid="${escapeHtml(fUid)}" style="min-height:28px; padding:0 8px; font-size:0.72rem; color:var(--danger);">Remove</button>
              </div>
            ` : ""}
          </div>`;
        }).join("") || `<div style="font-size:0.8rem; color:var(--text-secondary); padding:8px 0;">No followers yet.</div>`;

        extraHtml = `
          <div style="display:flex; gap:6px; justify-content:center; flex-wrap:wrap; margin-bottom:10px;">
            ${ch.category ? `<span class="chat-label-pill" style="background:rgba(0,168,132,0.14); color:var(--wa-emerald);">${escapeHtml(ch.category)}</span>` : ""}
            <span class="chat-label-pill" style="background:var(--bg-header); color:var(--text-secondary);">${ch.isPublic === false ? "Invite-Only Channel" : "Public Channel"}</span>
            <span class="chat-label-pill" style="background:var(--bg-header); color:var(--text-secondary);">${followerUids.length} Follower(s)</span>
          </div>
          ${ch.description ? `<p style="font-size:0.84rem; color:var(--text-secondary); margin:0 0 10px; text-align:center;">${escapeHtml(ch.description)}</p>` : ""}
          <div style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:12px;">
            <div class="form-label" style="margin-bottom:4px;">Channel Invite Link &amp; QR</div>
            <div style="font-size:0.74rem; word-break:break-all; color:var(--text-secondary); margin-bottom:8px;">${escapeHtml(chLink)}</div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <button type="button" id="infoCopyChanInvBtn" class="btn-primary" style="flex:1; min-height:34px; font-size:0.8rem;">Copy &amp; QR</button>
              ${isChanAdmin ? `<button type="button" id="infoResetChanInvBtn" class="btn-secondary" style="min-height:34px; font-size:0.8rem;">Reset Link</button>` : ""}
            </div>
          </div>
          ${isChanAdmin ? `
            <div style="display:flex; gap:8px; margin-bottom:12px; flex-wrap:wrap;">
              <button type="button" id="infoAddChanFollowerBtn" class="btn-primary" style="flex:1;">+ Add Subscribers / People</button>
              <button type="button" id="infoEditChannelBtn" class="btn-secondary" style="flex:1;">Edit Channel</button>
              ${isChanOwner ? `<button type="button" id="infoVerifyChannelBtn" class="btn-secondary" style="width:100%;">${ch.verified ? "Remove Verified Badge" : "Enable Verified Badge ✓"}</button>` : ""}
            </div>
          ` : ""}
          <div class="form-label">Followers &amp; Channel Admins (${followerUids.length})</div>
          <div style="max-height:200px; overflow:auto; margin-bottom:12px;">${followersHtml}</div>
          ${!isFollowing
            ? `<button type="button" id="infoFollowChanBtn" class="btn-primary" style="width:100%; margin-bottom:10px;">Follow Channel</button>`
            : (!isChanOwner ? `<button type="button" id="infoUnfollowChanBtn" class="btn-secondary" style="width:100%; color:var(--danger); margin-bottom:10px;">Unfollow Channel</button>` : "")}
          ${isChanOwner ? `<button type="button" id="infoDeleteChanBtn" class="btn-secondary" style="width:100%; color:var(--danger); margin-bottom:10px;">Delete Channel Permanently</button>` : ""}
        `;
      }

      const body = openModal(title, `
        <div style="text-align:center; margin-bottom:14px;">
          <div id="infoAvatarBox" class="avatar avatar-lg" style="margin:0 auto 8px;"></div>
          <div style="font-weight:700; font-size:1.05rem;">${escapeHtml(title)}</div>
          <div style="font-size:0.8rem; color:var(--text-secondary);">${peer ? "@" + escapeHtml(peer.username) : escapeHtml(type.toUpperCase())}</div>
        </div>
        ${extraHtml}
        ${labelsCardHtml}
        <div class="form-label">Chat Preferences</div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:12px;">
          <button type="button" id="prefPinBtn" class="btn-secondary">${uc.pinned ? "Unpin Chat" : "Pin Chat"}</button>
          <button type="button" id="prefMuteBtn" class="btn-secondary">${uc.muted ? "Unmute" : "Mute"}</button>
          <button type="button" id="prefFavBtn" class="btn-secondary">${uc.favorite ? "Unfavorite" : "Favorite"}</button>
          <button type="button" id="prefArchBtn" class="btn-secondary">${uc.archived ? "Unarchive" : "Archive"}</button>
          <button type="button" id="prefLockBtn" class="btn-secondary">${uc.locked ? "Unlock Chat" : "Lock Chat"}</button>
          <button type="button" id="prefUnreadBtn" class="btn-secondary">Mark Unread</button>
        </div>
        <div class="form-group">
          <label class="form-label">Disappearing Messages</label>
          <select id="prefDisappearSel" class="form-input">
            <option value="0" ${!meta.disappearSec ? "selected" : ""}>Off</option>
            <option value="86400" ${Number(meta.disappearSec) === 86400 ? "selected" : ""}>24 Hours</option>
            <option value="604800" ${Number(meta.disappearSec) === 604800 ? "selected" : ""}>7 Days</option>
            <option value="7776000" ${Number(meta.disappearSec) === 7776000 ? "selected" : ""}>90 Days</option>
          </select>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <button type="button" id="prefSharedMediaBtn" class="btn-secondary" style="flex:1;">Media &amp; Docs</button>
          <button type="button" id="prefWallpaperBtn" class="btn-secondary" style="flex:1;">Wallpaper</button>
          <button type="button" id="prefExportBtn" class="btn-secondary" style="flex:1;">Export .txt</button>
        </div>
      `);

      renderAvatarInto(body.querySelector("#infoAvatarBox"), title, peer?.photoURL);

      if (body.querySelector("#infoAssignLabelsBtn")) body.querySelector("#infoAssignLabelsBtn").onclick = () => openAssignChatLabelsModal(cid);
      if (body.querySelector("#infoBrowseBizCatBtn") && peer) body.querySelector("#infoBrowseBizCatBtn").onclick = () => openStorefrontCatalogModal(peer.uid);
      if (body.querySelector("#infoVoiceBtn") && peer) body.querySelector("#infoVoiceBtn").onclick = () => { closeModal(); initiateCallWithPeer(peer.uid, false); };
      if (body.querySelector("#infoVideoBtn") && peer) body.querySelector("#infoVideoBtn").onclick = () => { closeModal(); initiateCallWithPeer(peer.uid, true); };
      if (body.querySelector("#infoBlockBtn") && peer) {
        body.querySelector("#infoBlockBtn").onclick = async () => {
          const bRef = ref(db, `blocked/${myUid}/${peer.uid}`);
          if (state.blockedUsers[peer.uid]) { await remove(bRef); showToast("Contact unblocked."); }
          else { await set(bRef, { at: Date.now() }); showToast("Contact blocked."); }
          closeModal();
        };
      }
      if (body.querySelector("#infoCopyInvBtn")) body.querySelector("#infoCopyInvBtn").onclick = copyActiveGroupInvite;
      if (body.querySelector("#infoResetInvBtn")) {
        body.querySelector("#infoResetInvBtn").onclick = async () => {
          const newCode = Math.random().toString(36).slice(2, 10);
          await update(ref(db), {
            [`groups/${cid}/inviteCode`]: newCode,
            [`chats/${cid}/meta/inviteCode`]: newCode,
            [`groupInvites/${cid}/code`]: newCode
          });
          showToast("Previous link revoked — new Invite Link generated!");
          openCurrentChatInfo();
        };
      }
      if (body.querySelector("#infoEditGroupBtn") && g) {
        body.querySelector("#infoEditGroupBtn").onclick = () => {
          const eb = openModal("Edit Group Details", `
            <form id="editGrpForm">
              <div class="form-group"><label class="form-label">Group Title</label><input id="egTitle" class="form-input" value="${escapeHtml(g.title)}" required /></div>
              <div class="form-group"><label class="form-label">Description</label><input id="egDesc" class="form-input" value="${escapeHtml(g.description || "")}" /></div>
              <button type="submit" class="btn-primary">Save Changes</button>
            </form>
          `);
          eb.querySelector("#editGrpForm").onsubmit = async (ev) => {
            ev.preventDefault();
            const nt = eb.querySelector("#egTitle").value.trim();
            const nd = eb.querySelector("#egDesc").value.trim();
            if (!nt) return;
            const ups = { [`groups/${cid}/title`]: nt, [`groups/${cid}/description`]: nd, [`chats/${cid}/meta/title`]: nt, [`chats/${cid}/meta/description`]: nd, [`groupInvites/${cid}/title`]: nt };
            Object.keys(g.members || {}).forEach((u) => { ups[`userChats/${u}/${cid}/title`] = nt; });
            await update(ref(db), ups);
            closeModal();
            showToast("Group updated.");
          };
        };
      }
      if (body.querySelector("#infoAddMemberBtn") && g) {
        body.querySelector("#infoAddMemberBtn").onclick = () => {
          const addCands = Object.keys(state.friends || {}).filter((u) => !g.members?.[u]);
          if (!addCands.length) return showToast("All your friends are already in this group.");
          const ab = openModal("Add Friends to Group", addCands.map((u) => {
            const usr = state.usersCache[u] || { displayName: u, username: "user" };
            return `<div class="list-row add-gm-row" data-u="${escapeHtml(u)}">
              <div class="row-main"><div class="row-title">${escapeHtml(usr.displayName)}</div><div class="row-sub">@${escapeHtml(usr.username)}</div></div>
              <button type="button" class="btn-primary" style="width:auto; min-height:32px; padding:0 12px;">Add</button>
            </div>`;
          }).join(""));
          ab.querySelectorAll(".add-gm-row").forEach((r) => {
            r.onclick = async () => {
              const u = r.getAttribute("data-u");
              const now = Date.now();
              await update(ref(db), {
                [`groups/${cid}/members/${u}`]: { role: "member", joinedAt: now },
                [`chats/${cid}/participants/${u}`]: true,
                [`userChats/${u}/${cid}`]: { type: "group", title: g.title, unread: 1, updatedAt: now }
              });
              r.remove();
              showToast("Member added!");
            };
          });
        };
      }
      if (body.querySelector("#infoToggleAnnOnlyBtn") && g) {
        body.querySelector("#infoToggleAnnOnlyBtn").onclick = async () => {
          const next = !g.announcementOnly;
          await update(ref(db), { [`groups/${cid}/announcementOnly`]: next, [`chats/${cid}/meta/announcementOnly`]: next });
          showToast(next ? "Only Admins can send messages." : "All members can send messages.");
          openCurrentChatInfo();
        };
      }
      body.querySelectorAll(".grp-role-btn").forEach((b) => {
        b.onclick = async () => {
          const u = b.getAttribute("data-muid");
          const nr = b.getAttribute("data-role") === "admin" ? "member" : "admin";
          await set(ref(db, `groups/${cid}/members/${u}/role`), nr);
          showToast(`Role updated to ${nr}.`);
          openCurrentChatInfo();
        };
      });
      body.querySelectorAll(".grp-kick-btn").forEach((b) => {
        b.onclick = async () => {
          const u = b.getAttribute("data-muid");
          await update(ref(db), {
            [`groups/${cid}/members/${u}`]: null,
            [`chats/${cid}/participants/${u}`]: null,
            [`userChats/${u}/${cid}`]: null
          });
          showToast("Member removed.");
          openCurrentChatInfo();
        };
      });
      if (body.querySelector("#infoLeaveGroupBtn")) {
        body.querySelector("#infoLeaveGroupBtn").onclick = async () => {
          await update(ref(db), {
            [`groups/${cid}/members/${myUid}`]: null,
            [`chats/${cid}/participants/${myUid}`]: null,
            [`userChats/${myUid}/${cid}`]: null
          });
          await push(ref(db, `chats/${cid}/messages`), { type: "system", text: `@${state.profile.username} left the group.`, senderId: myUid, createdAt: Date.now() });
          state.activeChatId = null;
          $("activeChatView").classList.add("hidden");
          $("emptyChatState").classList.remove("hidden");
          closeModal();
          showToast("Left group.");
        };
      }
      if (body.querySelector("#infoCopyChanInvBtn")) {
        body.querySelector("#infoCopyChanInvBtn").onclick = copyActiveGroupInvite;
      }
      if (body.querySelector("#infoResetChanInvBtn")) {
        body.querySelector("#infoResetChanInvBtn").onclick = async () => {
          const newCode = Math.random().toString(36).slice(2, 10);
          await update(ref(db), {
            [`channels/${cid}/inviteCode`]: newCode,
            [`chats/${cid}/meta/inviteCode`]: newCode,
            [`chInvites/${cid}/code`]: newCode
          });
          showToast("Channel invite link reset!");
          openCurrentChatInfo();
        };
      }
      if (body.querySelector("#infoAddChanFollowerBtn")) {
        body.querySelector("#infoAddChanFollowerBtn").onclick = async () => {
          const chNow = state.channels[cid] || (await get(ref(db, `channels/${cid}`))).val() || {};
          const fUids = Object.keys(state.friends || {}).filter((u) => !chNow.followers?.[u]);
          const ab = openModal("Add Subscribers to Channel", `
            <form id="chSearchUserForm" style="display:flex; gap:8px; margin-bottom:12px;">
              <input id="chSearchUserIn" class="form-input" type="text" placeholder="Add any user by @username..." style="flex:1;" />
              <button type="submit" class="btn-primary" style="width:auto; padding:0 14px;">Add</button>
            </form>
            <div class="form-label">Your Friends</div>
            <div id="chFriendsAddList" style="max-height:230px; overflow:auto;">
              ${fUids.length ? fUids.map((u) => {
                const usr = state.usersCache[u] || { displayName: u, username: "user" };
                return `<div class="list-row add-chf-row" data-u="${escapeHtml(u)}">
                  <div class="row-main"><div class="row-title">${escapeHtml(usr.displayName)}</div><div class="row-sub">@${escapeHtml(usr.username)}</div></div>
                  <button type="button" class="btn-primary" style="width:auto; min-height:32px; padding:0 12px;">Add</button>
                </div>`;
              }).join("") : `<div style="font-size:0.82rem; color:var(--text-secondary); padding:8px 0;">All friends are already added. Use @username above to add anyone!</div>`}
            </div>
          `);
          const addFollowerUid = async (u, labelName = "Subscriber") => {
            const now = Date.now();
            await update(ref(db), {
              [`channels/${cid}/followers/${u}`]: true,
              [`chats/${cid}/participants/${u}`]: true,
              [`userChats/${u}/${cid}`]: { type: "channel", title: chNow.title || "Channel", unread: 1, updatedAt: now }
            });
            showToast(`${labelName} added to "${chNow.title || "Channel"}"!`);
          };
          ab.querySelectorAll(".add-chf-row").forEach((r) => {
            r.onclick = async () => {
              const u = r.getAttribute("data-u");
              await addFollowerUid(u, state.usersCache[u]?.displayName || "Friend");
              r.remove();
            };
          });
          ab.querySelector("#chSearchUserForm").onsubmit = async (ev) => {
            ev.preventDefault();
            const uname = normalizeUsername(ab.querySelector("#chSearchUserIn").value);
            if (!isValidUsername(uname)) return showToast("Enter a valid @username (3-24 chars).");
            const uSnap = await get(ref(db, `usernames/${uname}`));
            if (!uSnap.exists()) return showToast(`User @${uname} not found.`);
            const targetUid = uSnap.val();
            await ensureUserCached(targetUid);
            await addFollowerUid(targetUid, `@${uname}`);
            ab.querySelector("#chSearchUserIn").value = "";
          };
        };
      }
      if (body.querySelector("#infoEditChannelBtn")) {
        body.querySelector("#infoEditChannelBtn").onclick = async () => {
          const chNow = state.channels[cid] || (await get(ref(db, `channels/${cid}`))).val() || {};
          const cats = ["General", "Business & Store", "News & Updates", "Education", "Community", "Entertainment"];
          const eb = openModal("Edit Channel Details", `
            <form id="editChanForm">
              <div class="form-group"><label class="form-label">Channel Name</label><input id="ecTitle" class="form-input" value="${escapeHtml(chNow.title || "")}" maxlength="50" required /></div>
              <div class="form-group">
                <label class="form-label">Category</label>
                <select id="ecCat" class="form-input">${cats.map((c) => `<option value="${c}" ${chNow.category === c ? "selected" : ""}>${c}</option>`).join("")}</select>
              </div>
              <div class="form-group"><label class="form-label">Description</label><textarea id="ecDesc" class="form-input" rows="2" maxlength="160">${escapeHtml(chNow.description || "")}</textarea></div>
              <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px; font-size:0.84rem;">
                <input type="checkbox" id="ecPub" ${chNow.isPublic !== false ? "checked" : ""} />
                <span>Public Channel (visible in Updates → Find Channels)</span>
              </label>
              <button type="submit" class="btn-primary">Save Channel</button>
            </form>
          `);
          eb.querySelector("#editChanForm").onsubmit = async (ev) => {
            ev.preventDefault();
            const nt = eb.querySelector("#ecTitle").value.trim();
            const nc = eb.querySelector("#ecCat").value;
            const nd = eb.querySelector("#ecDesc").value.trim();
            const nPub = eb.querySelector("#ecPub").checked;
            if (!nt) return;
            const ups = {
              [`channels/${cid}/title`]: nt,
              [`channels/${cid}/category`]: nc,
              [`channels/${cid}/description`]: nd,
              [`channels/${cid}/isPublic`]: nPub,
              [`chats/${cid}/meta/title`]: nt,
              [`chats/${cid}/meta/description`]: nd,
              [`chInvites/${cid}/title`]: nt
            };
            Object.keys(chNow.followers || {}).forEach((u) => {
              ups[`userChats/${u}/${cid}/title`] = nt;
            });
            await update(ref(db), ups);
            closeModal();
            showToast("Channel updated!");
          };
        };
      }
      if (body.querySelector("#infoVerifyChannelBtn")) {
        body.querySelector("#infoVerifyChannelBtn").onclick = async () => {
          const curVer = Boolean((state.channels[cid] || {}).verified);
          await set(ref(db, `channels/${cid}/verified`), !curVer);
          showToast(!curVer ? "Verified badge enabled ✓" : "Verified badge removed");
          openCurrentChatInfo();
        };
      }
      body.querySelectorAll(".ch-role-btn").forEach((b) => {
        b.onclick = async () => {
          const u = b.getAttribute("data-fuid");
          const wasAdmin = b.getAttribute("data-isadmin") === "1";
          if (wasAdmin) await remove(ref(db, `channels/${cid}/admins/${u}`));
          else await set(ref(db, `channels/${cid}/admins/${u}`), true);
          showToast(wasAdmin ? "Removed Channel Admin role." : "Promoted to Channel Admin!");
          openCurrentChatInfo();
        };
      });
      body.querySelectorAll(".ch-kick-btn").forEach((b) => {
        b.onclick = async () => {
          const u = b.getAttribute("data-fuid");
          await update(ref(db), {
            [`channels/${cid}/followers/${u}`]: null,
            [`channels/${cid}/admins/${u}`]: null,
            [`chats/${cid}/participants/${u}`]: null,
            [`userChats/${u}/${cid}`]: null
          });
          showToast("Subscriber removed from channel.");
          openCurrentChatInfo();
        };
      });
      if (body.querySelector("#infoFollowChanBtn")) {
        body.querySelector("#infoFollowChanBtn").onclick = async () => {
          const chNow = state.channels[cid] || {};
          await update(ref(db), {
            [`channels/${cid}/followers/${myUid}`]: true,
            [`chats/${cid}/participants/${myUid}`]: true,
            [`userChats/${myUid}/${cid}`]: { type: "channel", title: chNow.title || "Channel", unread: 0, updatedAt: Date.now() }
          });
          showToast(`Following "${chNow.title || "Channel"}"!`);
          openCurrentChatInfo();
        };
      }
      if (body.querySelector("#infoUnfollowChanBtn")) {
        body.querySelector("#infoUnfollowChanBtn").onclick = async () => {
          await update(ref(db), {
            [`channels/${cid}/followers/${myUid}`]: null,
            [`channels/${cid}/admins/${myUid}`]: null,
            [`chats/${cid}/participants/${myUid}`]: null,
            [`userChats/${myUid}/${cid}`]: null
          });
          state.activeChatId = null;
          $("activeChatView").classList.add("hidden");
          $("emptyChatState").classList.remove("hidden");
          closeModal();
          showToast("Unfollowed channel.");
        };
      }
      if (body.querySelector("#infoDeleteChanBtn")) {
        body.querySelector("#infoDeleteChanBtn").onclick = async () => {
          const chNow = state.channels[cid] || {};
          const ups = {
            [`channels/${cid}`]: null,
            [`chInvites/${cid}`]: null,
            [`chats/${cid}`]: null
          };
          Object.keys(chNow.followers || {}).forEach((u) => {
            ups[`userChats/${u}/${cid}`] = null;
          });
          await update(ref(db), ups);
          state.activeChatId = null;
          $("activeChatView").classList.add("hidden");
          $("emptyChatState").classList.remove("hidden");
          closeModal();
          showToast("Channel deleted.");
        };
      }
      if (body.querySelector("#infoEditBcBtn")) {
        body.querySelector("#infoEditBcBtn").onclick = () => {
          const bc = state.broadcastLists[cid] || { recipients: {} };
          const fIds = Object.keys(state.friends || {});
          const bb = openModal("Edit Broadcast Recipients", `
            <div style="max-height:220px; overflow:auto;">
              ${fIds.map((u) => {
                const usr = state.usersCache[u] || { displayName: u, username: "user" };
                return `<label style="display:flex; align-items:center; gap:8px; padding:7px 0; border-bottom:1px solid var(--border-color);">
                  <input type="checkbox" class="ebc-chk" value="${escapeHtml(u)}" ${bc.recipients?.[u] ? "checked" : ""} />
                  <span>${escapeHtml(usr.displayName)} (@${escapeHtml(usr.username)})</span>
                </label>`;
              }).join("")}
            </div>
            <button type="button" id="saveEbcBtn" class="btn-primary" style="margin-top:12px;">Save Recipients</button>
          `);
          bb.querySelector("#saveEbcBtn").onclick = async () => {
            const recs = {};
            bb.querySelectorAll(".ebc-chk:checked").forEach((c) => { recs[c.value] = true; });
            if (!Object.keys(recs).length) return showToast("Select at least 1 recipient.");
            await set(ref(db, `broadcastLists/${myUid}/${cid}/recipients`), recs);
            closeModal();
            updateActiveChatHeaderPresence();
            showToast("Broadcast recipients updated!");
          };
        };
      }

      body.querySelector("#prefPinBtn").onclick = async () => { await update(ref(db, `userChats/${myUid}/${cid}`), { pinned: !uc.pinned }); openCurrentChatInfo(); };
      body.querySelector("#prefMuteBtn").onclick = async () => { await update(ref(db, `userChats/${myUid}/${cid}`), { muted: !uc.muted }); openCurrentChatInfo(); };
      body.querySelector("#prefFavBtn").onclick = async () => { await update(ref(db, `userChats/${myUid}/${cid}`), { favorite: !uc.favorite }); openCurrentChatInfo(); };
      body.querySelector("#prefArchBtn").onclick = async () => {
        await update(ref(db, `userChats/${myUid}/${cid}`), { archived: !uc.archived });
        closeModal();
        showToast(uc.archived ? "Chat unarchived" : "Chat archived");
      };
      body.querySelector("#prefLockBtn").onclick = async () => {
        if (!state.appLockPin) { closeModal(); openAppLockSettingsModal(); return; }
        await update(ref(db, `userChats/${myUid}/${cid}`), { locked: !uc.locked });
        closeModal();
        showToast(uc.locked ? "Chat unlocked" : "Chat locked");
      };
      body.querySelector("#prefUnreadBtn").onclick = async () => {
        await update(ref(db, `userChats/${myUid}/${cid}`), { unread: 1 });
        closeModal();
        showToast("Marked as unread");
      };
      body.querySelector("#prefDisappearSel").onchange = async (e) => {
        const sec = Number(e.target.value);
        await update(ref(db, `chats/${cid}/meta`), { disappearSec: sec });
        showToast(sec ? "Disappearing messages enabled!" : "Disappearing messages turned off.");
      };
      body.querySelector("#prefSharedMediaBtn").onclick = () => openSharedMediaGalleryModal(cid);
      body.querySelector("#prefWallpaperBtn").onclick = openWallpaperModal;
      body.querySelector("#prefExportBtn").onclick = exportActiveChatTxt;
    }

    function openWallpaperModal() {
      const swatches = Object.entries(WALLPAPERS).filter(([k]) => k !== "custom").map(([k, wp]) => `
        <button type="button" class="btn-secondary wp-pick-btn" data-wp="${escapeHtml(k)}" style="justify-content:flex-start; gap:10px; ${state.wallpaper === k ? "border-color:var(--wa-emerald);" : ""}">
          <span style="width:24px; height:24px; border-radius:6px; border:1px solid var(--border-color); background:${wp.bg || "var(--bg-wallpaper)"};"></span>
          <span>${escapeHtml(wp.label)}</span>
        </button>
      `).join("");
      const body = openModal("Chat Wallpaper", `
        <div style="display:flex; flex-direction:column; gap:8px; margin-bottom:12px;">${swatches}</div>
        <input id="customWpFileIn" type="file" accept="image/*" class="hidden" />
        <button type="button" id="uploadCustomWpBtn" class="btn-primary">Upload Custom Photo Wallpaper</button>
      `);
      body.querySelectorAll(".wp-pick-btn").forEach((b) => {
        b.onclick = () => { applyChatWallpaper(b.getAttribute("data-wp")); closeModal(); showToast("Wallpaper applied!"); };
      });
      body.querySelector("#uploadCustomWpBtn").onclick = () => body.querySelector("#customWpFileIn").click();
      body.querySelector("#customWpFileIn").onchange = async (e) => {
        const f = e.target.files[0]; if (!f) return;
        const small = await compressImageToBlob(f, 1280, 0.82);
        const reader = new FileReader();
        reader.onload = () => {
          state.customWallpaperUrl = String(reader.result || "");
          try { localStorage.setItem("wc_custom_wp", state.customWallpaperUrl); } catch (_) {}
          applyChatWallpaper("custom");
          closeModal();
          showToast("Custom wallpaper applied!");
        };
        reader.readAsDataURL(small);
      };
    }

    function openStarredMessagesModal() {
      const items = Object.entries(state.starredMessages || {}).sort((a, b) => (b[1].createdAt || 0) - (a[1].createdAt || 0));
      const html = items.length
        ? items.map(([k, st]) => `<div class="list-row star-jump-row" data-cid="${escapeHtml(st.chatId)}" data-mid="${escapeHtml(st.msgId)}" data-skey="${escapeHtml(k)}">
            <div class="row-main">
              <div class="row-title">${escapeHtml(st.senderName || "User")} <span style="font-size:0.72rem; color:var(--text-muted);">${formatLastSeen(st.createdAt)}</span></div>
              <div class="row-sub">${escapeHtml(st.text || "")}</div>
            </div>
            <button type="button" class="btn-secondary unstar-row-btn" style="min-height:30px; padding:0 8px; font-size:0.74rem;">Unstar</button>
          </div>`).join("")
        : `<div style="padding:20px 0; text-align:center; color:var(--text-secondary);">No starred messages yet. Open any message's chevron (⌄) -> Star.</div>`;
      const body = openModal("Starred Messages", html);
      body.querySelectorAll(".star-jump-row").forEach((row) => {
        row.onclick = (ev) => {
          if (ev.target.closest(".unstar-row-btn")) {
            ev.stopPropagation();
            remove(ref(db, `starred/${state.user.uid}/${row.getAttribute("data-skey")}`));
            row.remove();
            return;
          }
          const cid = row.getAttribute("data-cid");
          const mid = row.getAttribute("data-mid");
          closeModal();
          switchNav("chats");
          openChat(cid);
          setTimeout(() => scrollToMessage(mid), 450);
        };
      });
    }

    window.__pendingGallerySaves = window.__pendingGallerySaves || {};
    window.__onAndroidGallerySaveResult = (rawPayload) => {
      try {
        const info = typeof rawPayload === "string" ? JSON.parse(rawPayload) : rawPayload;
        if (!info || !info.saveId) return;
        const resolver = window.__pendingGallerySaves?.[info.saveId];
        if (typeof resolver === "function") {
          delete window.__pendingGallerySaves[info.saveId];
          resolver(info);
        } else if (info.ok) {
          showToast("Video saved to Gallery!");
        }
      } catch (_) {}
    };

    async function saveMediaBlobToFolder(blob, folderKind, fileName, mimeType = "application/octet-stream", onStatus = null) {
      const kind = String(folderKind || "document").toLowerCase();
      const defaultExt = kind === "video" ? "mp4" : (kind === "image" || kind === "sticker" ? "png" : (kind === "audio" ? "m4a" : "bin"));
      const cleanMime = mimeType || (kind === "video" ? "video/mp4" : (kind === "image" || kind === "sticker" ? "image/png" : "application/octet-stream"));
      let cleanName = String(fileName || `WhatsChat_${kind}_${Date.now()}.${defaultExt}`).trim();
      if (!/\.[a-z0-9]{2,5}$/i.test(cleanName)) cleanName += `.${defaultExt}`;

      const hasFolderBridge = Boolean(
        window.AndroidBridge?.beginSaveMediaToFolder &&
        window.AndroidBridge?.appendSaveMediaChunk &&
        window.AndroidBridge?.finishSaveMediaToFolder
      );
      const hasLegacyVideoBridge = kind === "video" && Boolean(
        window.AndroidBridge?.beginSaveVideoToGallery &&
        window.AndroidBridge?.appendSaveVideoChunk &&
        window.AndroidBridge?.finishSaveVideoToGallery
      );

      if (hasFolderBridge || hasLegacyVideoBridge) {
        try {
          const saveId = hasFolderBridge
            ? window.AndroidBridge.beginSaveMediaToFolder(kind, cleanName, cleanMime)
            : window.AndroidBridge.beginSaveVideoToGallery(cleanName, cleanMime);
          if (saveId) {
            const CHUNK_SIZE = 524288;
            let sent = 0;
            let chunkCount = 0;
            for (let offset = 0; offset < blob.size; offset += CHUNK_SIZE) {
              const slice = blob.slice(offset, Math.min(blob.size, offset + CHUNK_SIZE));
              const buf = await slice.arrayBuffer();
              const b64 = arrayBufferToBase64(buf);
              const ok = hasFolderBridge
                ? window.AndroidBridge.appendSaveMediaChunk(saveId, b64)
                : window.AndroidBridge.appendSaveVideoChunk(saveId, b64);
              if (!ok) throw new Error("Write failed");
              sent += slice.size;
              chunkCount++;
              if (typeof onStatus === "function" && blob.size > 0) {
                const savePct = Math.min(99, Math.round((sent / blob.size) * 100));
                onStatus(`Saving... ${savePct}%`);
              }
              if (chunkCount % 4 === 0) {
                await new Promise((r) => setTimeout(r, 0));
              }
            }
            const waitResult = new Promise((resolve) => {
              const timer = setTimeout(() => {
                delete window.__pendingGallerySaves[saveId];
                resolve({ ok: true, timedOut: true });
              }, 25000);
              window.__pendingGallerySaves[saveId] = (res) => {
                clearTimeout(timer);
                resolve(res || { ok: false });
              };
            });
            const started = hasFolderBridge
              ? window.AndroidBridge.finishSaveMediaToFolder(saveId)
              : window.AndroidBridge.finishSaveVideoToGallery(saveId);
            if (started) {
              if (typeof onStatus === "function") onStatus("Saving...");
              const res = await waitResult;
              if (res?.ok) return true;
            } else {
              delete window.__pendingGallerySaves[saveId];
            }
          }
        } catch (err) {
          console.warn("Native media folder save fallback:", err);
        }
      }
      return await triggerSafeFileDownload(blob, cleanName, cleanMime);
    }

    async function rasterizeStickerSvgToPngBlob(svgStr) {
      return await new Promise((resolve) => {
        try {
          let srcSvg = String(svgStr || "").trim();
          if (!srcSvg.includes("xmlns=")) {
            srcSvg = srcSvg.replace("<svg", `<svg xmlns="http://www.w3.org/2000/svg"`);
          }
          const svgBlob = new Blob([srcSvg], { type: "image/svg+xml;charset=utf-8" });
          const u = URL.createObjectURL(svgBlob);
          const img = new Image();
          img.onload = () => {
            try {
              const canvas = document.createElement("canvas");
              canvas.width = 512;
              canvas.height = 512;
              const ctx = canvas.getContext("2d");
              ctx.drawImage(img, 0, 0, 512, 512);
              canvas.toBlob((png) => {
                URL.revokeObjectURL(u);
                resolve(png || svgBlob);
              }, "image/png");
            } catch (_) {
              URL.revokeObjectURL(u);
              resolve(svgBlob);
            }
          };
          img.onerror = () => { URL.revokeObjectURL(u); resolve(svgBlob); };
          img.src = u;
        } catch (_) {
          resolve(null);
        }
      });
    }

    async function autoSaveItemToDeviceFolder(m, sourceUrlOrSvg) {
      if (!m || !state.autoSaveGallery || !window.AndroidBridge?.beginSaveMediaToFolder) return;
      const itemKey = String(m.id || m.mediaBlobId || "");
      if (!itemKey || state.savedMediaKeys.has(itemKey)) return;
      state.savedMediaKeys.add(itemKey);
      try {
        const arr = Array.from(state.savedMediaKeys).slice(-400);
        localStorage.setItem("wc_saved_media_v1", JSON.stringify(arr));
      } catch (_) {}

      try {
        const folderKind = m.type === "video" ? "video"
          : (m.type === "sticker" ? "sticker"
          : (m.type === "audio" ? "audio"
          : (m.type === "document" ? "document" : "image")));

        if (m.type === "sticker" && typeof sourceUrlOrSvg === "string" && sourceUrlOrSvg.trim().startsWith("<svg")) {
          const pngBlob = await rasterizeStickerSvgToPngBlob(sourceUrlOrSvg);
          if (pngBlob) {
            await saveMediaBlobToFolder(pngBlob, "sticker", `WhatsChat_Sticker_${m.id || Date.now()}.png`, "image/png");
          }
          return;
        }

        if (typeof sourceUrlOrSvg === "string" && /^https?:\/\//i.test(sourceUrlOrSvg) && window.AndroidBridge?.saveRemoteMediaToFolder) {
          const ext = folderKind === "video" ? "mp4" : (folderKind === "image" ? "jpg" : "m4a");
          window.AndroidBridge.saveRemoteMediaToFolder(folderKind, sourceUrlOrSvg, m.fileName || `WhatsChat_${folderKind}_${Date.now()}.${ext}`, m.mimeType || "");
          return;
        }

        let blob = null;
        if (m.mediaBlobId) {
          blob = await getCachedBlobLocally(m.mediaBlobId).catch(() => null);
        }
        if (!(blob instanceof Blob) && typeof sourceUrlOrSvg === "string" && sourceUrlOrSvg) {
          const resp = await fetch(sourceUrlOrSvg);
          if (resp.ok) blob = await resp.blob();
        }
        if (blob instanceof Blob && blob.size > 0) {
          const ext = folderKind === "video" ? "mp4" : (folderKind === "image" || folderKind === "sticker" ? "jpg" : "m4a");
          await saveMediaBlobToFolder(blob, folderKind, m.fileName || `WhatsChat_${folderKind}_${Date.now()}.${ext}`, m.mimeType || blob.type || "");
        }
      } catch (_) {}
    }

    async function saveVideoBlobToGallery(blob, fileName, mimeType = "video/mp4", onStatus = null) {
      return await saveMediaBlobToFolder(blob, "video", fileName, mimeType, onStatus);
    }

    async function downloadChatVideo(m, rowEl = null) {
      if (!m) return;
      const dlKey = m.mediaBlobId || m.id;
      state.activeVideoDownloads = state.activeVideoDownloads || {};
      if (state.activeVideoDownloads[dlKey]) {
        return showToast("Download already in progress...");
      }

      const updateStatus = (txt) => {
        if (state.activeVideoDownloads[dlKey]) {
          state.activeVideoDownloads[dlKey].statusText = txt;
        }
        const feed = $("messagesFeed");
        const targetRow = (rowEl && rowEl.isConnected) ? rowEl : feed?.querySelector(`[data-msg-id="${CSS.escape(m.id)}"]`);
        const statusEl = targetRow?.querySelector(".video-dl-status");
        if (statusEl) {
          statusEl.textContent = txt || "";
          statusEl.classList.toggle("hidden", !txt);
        }
      };

      state.activeVideoDownloads[dlKey] = { statusText: "Downloading..." };
      updateStatus("Downloading...");
      showToast("Downloading video...");

      let unsubBlob = null;
      try {
        const direct = safeMediaUrl(m.mediaUrl);
        let cleanName = String(m.fileName || `WhatsChat_Video_${Date.now()}.mp4`).trim();
        if (!/\.[a-z0-9]{2,5}$/i.test(cleanName)) cleanName += ".mp4";
        const mimeType = (m.mimeType && String(m.mimeType).startsWith("video/")) ? m.mimeType : "video/mp4";

        if (direct && window.AndroidBridge?.saveRemoteVideoToGallery) {
          const started = window.AndroidBridge.saveRemoteVideoToGallery(direct, cleanName, mimeType);
          if (started) {
            updateStatus("Saving to Gallery...");
            setTimeout(() => {
              delete state.activeVideoDownloads[dlKey];
              updateStatus("");
            }, 3500);
            showToast("Downloading video to Gallery...");
            return;
          }
        }

        if (m.mediaBlobId) {
          unsubBlob = subscribeBlobState(m.mediaBlobId, (info) => {
            if (!state.activeVideoDownloads[dlKey]) return;
            if (!info.fullUrl && typeof info.pct === "number") {
              updateStatus(info.pct > 0 ? `Downloading... ${info.pct}%` : "Downloading...");
            }
          });
        }

        const playableUrl = await resolvePlayableMediaUrl(m);
        if (typeof unsubBlob === "function") { unsubBlob(); unsubBlob = null; }
        if (!playableUrl) {
          showToast("Video unavailable to download.");
          return;
        }

        let videoBlob = null;
        if (m.mediaBlobId) {
          videoBlob = await getCachedBlobLocally(m.mediaBlobId).catch(() => null);
        } else if (direct) {
          videoBlob = await getCachedBlobLocally("url_" + direct).catch(() => null);
        }
        if (!(videoBlob instanceof Blob) || videoBlob.size === 0) {
          const resp = await fetch(playableUrl);
          if (!resp.ok) throw new Error("Fetch failed");
          videoBlob = await resp.blob();
        }
        if (!videoBlob || videoBlob.size === 0) {
          throw new Error("Empty video data");
        }

        const saved = await saveVideoBlobToGallery(videoBlob, cleanName, mimeType, updateStatus);
        if (saved) {
          updateStatus("Saved to Gallery ✓");
          showToast("Video saved to Gallery!");
          setTimeout(() => {
            if (!state.activeVideoDownloads[dlKey]) updateStatus("");
          }, 2600);
        } else {
          showToast("Could not save video.");
        }
      } catch (err) {
        showToast("Video download failed: " + (err?.message || "Error"), 3500);
      } finally {
        if (typeof unsubBlob === "function") { try { unsubBlob(); } catch (_) {} }
        const curText = state.activeVideoDownloads?.[dlKey]?.statusText || "";
        delete state.activeVideoDownloads[dlKey];
        if (curText !== "Saved to Gallery ✓") {
          updateStatus("");
        }
      }
    }

    async function triggerSafeFileDownload(blobOrDataUrl, fileName, mimeType = "application/octet-stream") {
      try {
        if (typeof blobOrDataUrl === "string" && /^https?:\/\//i.test(blobOrDataUrl) && window.AndroidBridge?.downloadRemoteUrl) {
          if (window.AndroidBridge.downloadRemoteUrl(blobOrDataUrl, fileName, mimeType)) {
            return true;
          }
        }
        if (window.AndroidBridge && typeof window.AndroidBridge.shareMediaFile === "function") {
          let dataUrl = "";
          if (typeof blobOrDataUrl === "string" && blobOrDataUrl.startsWith("data:")) {
            dataUrl = blobOrDataUrl;
          } else if (blobOrDataUrl instanceof Blob) {
            dataUrl = await new Promise((resolve, reject) => {
              const r = new FileReader();
              r.onload = () => resolve(String(r.result || ""));
              r.onerror = () => reject(new Error("Read error"));
              r.readAsDataURL(blobOrDataUrl);
            });
          } else if (typeof blobOrDataUrl === "string") {
            const resp = await fetch(blobOrDataUrl);
            const b = await resp.blob();
            dataUrl = await new Promise((resolve, reject) => {
              const r = new FileReader();
              r.onload = () => resolve(String(r.result || ""));
              r.onerror = () => reject(new Error("Read error"));
              r.readAsDataURL(b);
            });
          }
          if (dataUrl && window.AndroidBridge.shareMediaFile(dataUrl, fileName, mimeType)) {
            return true;
          }
        }
      } catch (_) {}

      const href = blobOrDataUrl instanceof Blob ? URL.createObjectURL(blobOrDataUrl) : String(blobOrDataUrl || "");
      if (!href) return false;
      const a = document.createElement("a");
      a.href = href;
      a.download = fileName;
      a.target = "_blank";
      document.body.appendChild(a);
      a.click();
      a.remove();
      if (blobOrDataUrl instanceof Blob) {
        setTimeout(() => URL.revokeObjectURL(href), 2000);
      }
      return true;
    }

    async function handleLinkStringInApp(rawInput) {
      const clean = String(rawInput || "").trim();
      if (!clean) return false;
      let params = null;
      try {
        const u = new URL(clean.includes("://") ? clean : `https://whatschat.local/?${clean.replace(/^\?/, "")}`);
        params = u.searchParams;
      } catch (_) {
        const qPart = clean.includes("?") ? clean.split("?")[1] : clean;
        params = new URLSearchParams(qPart);
      }
      const joinId = (params.get("join") || "").trim();
      const chanId = (params.get("channel") || "").trim();
      const code = (params.get("code") || "").trim();
      const chatPeer = (params.get("chatpeer") || "").trim();
      const catalogPeer = (params.get("catalog") || "").trim();
      const prefill = (params.get("prefill") || "").trim();

      if (joinId) {
        closeModal();
        await joinGroupByInvite(joinId, code);
        return true;
      }
      if (chanId) {
        closeModal();
        await followChannelByInvite(chanId, code);
        return true;
      }
      if (chatPeer && chatPeer !== state.user.uid) {
        closeModal();
        await ensureOrStartDirectChatWith(chatPeer, prefill);
        return true;
      }
      if (catalogPeer) {
        closeModal();
        openStorefrontCatalogModal(catalogPeer);
        return true;
      }
      showToast("Invalid WhatsChat invite or business link.");
      return false;
    }

    function openJoinByLinkModal() {
      let qrStream = null;
      let qrTimer = null;
      const stopQrScan = () => {
        if (qrTimer) { clearInterval(qrTimer); qrTimer = null; }
        if (qrStream) { qrStream.getTracks().forEach((t) => t.stop()); qrStream = null; }
      };
      const body = openModal("Join via Link or QR Code", `
        <p style="font-size:0.84rem; color:var(--text-secondary); margin-top:0; line-height:1.5;">
          Paste any WhatsChat Group Invite, Channel Link, Business Chat Short Link, or Store Catalog Link below.
        </p>
        <form id="joinByLinkForm" style="display:flex; flex-direction:column; gap:10px;">
          <input id="joinLinkUrlIn" class="form-input" type="text" required placeholder="Paste invite link (e.g. ?join=... or ?channel=...)" />
          <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-primary" style="flex:1;">Open Link in App</button>
            <button type="button" id="scanQrCamBtn" class="btn-secondary">Scan QR</button>
          </div>
        </form>
        <div id="qrCamStage" class="hidden" style="margin-top:12px; position:relative; border-radius:12px; overflow:hidden; background:#000;">
          <video id="qrCamVideo" autoplay playsinline muted style="width:100%; max-height:240px; object-fit:cover; display:block;"></video>
          <button type="button" id="stopQrCamBtn" class="btn-secondary" style="position:absolute; top:8px; right:8px; min-height:30px; padding:0 10px; font-size:0.75rem;">Stop</button>
        </div>
      `);
      const closeWatch = () => {
        if ($("genericModal").classList.contains("hidden")) stopQrScan();
      };
      $("closeGenericModalBtn").addEventListener("click", stopQrScan, { once: true });
      $("genericModal").addEventListener("click", closeWatch, { once: true });

      body.querySelector("#joinByLinkForm").onsubmit = async (ev) => {
        ev.preventDefault();
        stopQrScan();
        await handleLinkStringInApp(body.querySelector("#joinLinkUrlIn").value);
      };

      body.querySelector("#stopQrCamBtn").onclick = () => {
        stopQrScan();
        body.querySelector("#qrCamStage").classList.add("hidden");
      };

      body.querySelector("#scanQrCamBtn").onclick = async () => {
        if (!("BarcodeDetector" in window)) {
          return showToast("Live QR scanner unsupported on this device — please paste the invite link above.", 4000);
        }
        try {
          qrStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" }, audio: false });
          const video = body.querySelector("#qrCamVideo");
          video.srcObject = qrStream;
          body.querySelector("#qrCamStage").classList.remove("hidden");
          const detector = new window.BarcodeDetector({ formats: ["qr_code"] });
          qrTimer = setInterval(async () => {
            try {
              if (!video.videoWidth) return;
              const codes = await detector.detect(video);
              if (codes && codes.length && codes[0].rawValue) {
                const val = codes[0].rawValue;
                stopQrScan();
                body.querySelector("#joinLinkUrlIn").value = val;
                await handleLinkStringInApp(val);
              }
            } catch (_) {}
          }, 450);
        } catch (err) {
          showToast("Camera error: " + (err.message || "Permission denied"));
        }
      };
    }

    async function exportActiveChatTxt() {
      if (!state.activeChatId) return;
      const lines = state.activeChatMessages
        .filter((m) => !(m.hiddenFor && m.hiddenFor[state.user.uid]))
        .map((m) => `[${new Date(m.createdAt || Date.now()).toLocaleString()}] ${m.senderName || "System"}: ${m.deletedForEveryone ? "<deleted>" : (m.text || m.pollQuestion || m.eventTitle || `[${m.type || "media"}]`)}`);
      const blob = new Blob([lines.join("\n")], { type: "text/plain;charset=utf-8" });
      await triggerSafeFileDownload(blob, `WhatsChat_${state.activeChatId}.txt`, "text/plain");
      showToast("Chat exported as .txt!");
    }

    /* ==================== STATUS ENGINE (TEXT / PHOTO / CAMERA / ANY-SIZE VIDEO / VOICE + PRIVACY + REACTIONS) + CHANNELS ==================== */
    const STATUS_COLORS = ["#008069", "#1D4ED8", "#7C3AED", "#BE123C", "#111B21", "#B45309"];
    const STATUS_FONTS = [
      { id: "sans", label: "Classic", css: "system-ui, sans-serif" },
      { id: "serif", label: "Serif", css: "Georgia, serif" },
      { id: "mono", label: "Mono", css: "ui-monospace, monospace" }
    ];

    $("addTextStatusBtn").addEventListener("click", () => {
      let chosenBg = STATUS_COLORS[0];
      let chosenFont = STATUS_FONTS[0];
      const body = openModal("Text Status", `
        <form id="textStatusForm">
          <div id="tsPreviewBox" style="background:${chosenBg}; font-family:${chosenFont.css}; color:#fff; border-radius:14px; padding:26px 16px; text-align:center; font-size:1.25rem; font-weight:700; min-height:140px; display:flex; align-items:center; justify-content:center; margin-bottom:12px;">Type your status...</div>
          <div class="form-group">
            <textarea id="tsInput" class="form-input" rows="2" required maxlength="280" placeholder="Share a thought, verse, or update..."></textarea>
          </div>
          <div style="display:flex; gap:8px; align-items:center; justify-content:space-between; margin-bottom:12px; flex-wrap:wrap;">
            <div style="display:flex; gap:6px;">
              ${STATUS_COLORS.map((c, idx) => `<button type="button" class="ts-col-btn" data-col="${c}" style="width:26px; height:26px; border-radius:50%; background:${c}; border:2px solid ${idx === 0 ? "#fff" : "transparent"}; box-shadow:0 0 0 1px var(--border-color);"></button>`).join("")}
            </div>
            <div style="display:flex; gap:5px;">
              ${STATUS_FONTS.map((f, idx) => `<button type="button" class="btn-secondary ts-font-btn" data-font="${f.css}" style="min-height:28px; padding:0 9px; font-size:0.75rem; ${idx === 0 ? "border-color:var(--wa-emerald);" : ""}">${f.label}</button>`).join("")}
            </div>
          </div>
          <button type="submit" class="btn-primary">Post Status (24h)</button>
        </form>
      `);
      const prev = body.querySelector("#tsPreviewBox");
      const inp = body.querySelector("#tsInput");
      inp.oninput = () => { prev.textContent = inp.value.trim() || "Type your status..."; };
      body.querySelectorAll(".ts-col-btn").forEach((b) => {
        b.onclick = () => { chosenBg = b.getAttribute("data-col"); prev.style.background = chosenBg; };
      });
      body.querySelectorAll(".ts-font-btn").forEach((b) => {
        b.onclick = () => { chosenFont = { css: b.getAttribute("data-font") }; prev.style.fontFamily = chosenFont.css; };
      });
      body.querySelector("#textStatusForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const text = inp.value.trim();
        if (!text) return;
        const now = Date.now();
        await push(ref(db, `statuses/${state.user.uid}`), {
          uid: state.user.uid, type: "text", text, bgColor: chosenBg, fontFamily: chosenFont.css,
          createdAt: now, expiresAt: now + 86400000
        });
        closeModal();
        showToast("Text status posted!");
      };
    });

    async function postMediaStatusFile(file, caption = "") {
      if (!file) return;
      const isVideo = file.type.startsWith("video/") || /\.(mp4|webm|mov|mkv|3gp)$/i.test(file.name);
      const isAudio = file.type.startsWith("audio/");
      const kind = isVideo ? "video" : isAudio ? "audio" : "image";
      const bar = $("statusUploadBar");
      bar.classList.remove("hidden");
      $("statusUploadLabel").textContent = `Uploading single-part ${kind} status (${formatBytes(file.size)})`;
      $("statusUploadPct").textContent = "0%";
      $("statusUploadFill").style.width = "0%";
      try {
        const res = await uploadAnySizeMediaReal(file, "statusMedia", (pct) => {
          $("statusUploadPct").textContent = `${pct}%`;
          $("statusUploadFill").style.width = `${pct}%`;
        });
        const now = Date.now();
        await push(ref(db, `statuses/${state.user.uid}`), {
          uid: state.user.uid, type: kind, caption,
          mediaUrl: res.mediaUrl || "", mediaBlobId: res.mediaBlobId || "",
          mimeType: res.mimeType || file.type || "", totalChunks: res.totalChunks || 0,
          createdAt: now, expiresAt: now + 86400000
        });
        showToast("Status posted (complete single part)!");
      } catch (err) {
        showToast("Status upload failed: " + err.message, 4500);
      } finally {
        bar.classList.add("hidden");
      }
    }

    $("addMediaStatusBtn").addEventListener("click", () => $("statusMediaInput").click());
    $("statusMediaInput").addEventListener("change", (e) => {
      const f = e.target.files[0]; e.target.value = "";
      if (!f) return;
      const body = openModal("Add Status Caption", `
        <form id="stCapForm">
          <p style="margin-top:0; font-size:0.84rem; color:var(--text-secondary);">File: ${escapeHtml(f.name)} (${escapeHtml(formatBytes(f.size))}) — will upload intact as 1 complete status.</p>
          <div class="form-group"><input id="stCapIn" class="form-input" type="text" maxlength="160" placeholder="Optional caption..." /></div>
          <button type="submit" class="btn-primary">Post Status</button>
        </form>
      `);
      body.querySelector("#stCapForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const cap = body.querySelector("#stCapIn").value.trim();
        closeModal();
        await postMediaStatusFile(f, cap);
      };
    });

    $("addCameraStatusBtn").addEventListener("click", () => {
      openLiveCameraModal((file) => postMediaStatusFile(file, ""));
    });

    $("addVoiceStatusBtn").addEventListener("click", async () => {
      let stream = null, mr = null, chunks = [], timer = null, sec = 0, shouldPost = false;
      try {
        stream = await acquireCleanMicStream();
      } catch (err) {
        return showToast("Microphone access denied: " + err.message);
      }
      const body = openModal("Record Voice Status", `
        <div style="text-align:center; padding:18px 0;">
          <div id="vsTimerEl" style="font-size:2rem; font-weight:700; color:var(--wa-emerald); font-variant-numeric:tabular-nums;">00:00</div>
          <p style="font-size:0.84rem; color:var(--text-secondary);">Recording voice note for your 24h Status...</p>
          <div style="display:flex; gap:10px; margin-top:16px;">
            <button type="button" id="vsCancelBtn" class="btn-secondary" style="flex:1; color:var(--danger);">Discard</button>
            <button type="button" id="vsPostBtn" class="btn-primary" style="flex:1;">Post Voice Status</button>
          </div>
        </div>
      `);
      mr = new MediaRecorder(stream);
      mr.ondataavailable = (ev) => { if (ev.data.size > 0) chunks.push(ev.data); };
      mr.onstop = async () => {
        clearInterval(timer);
        stream.getTracks().forEach((t) => t.stop());
        if (!shouldPost || !chunks.length) return;
        const mime = mr.mimeType || "audio/webm";
        const blob = new Blob(chunks, { type: mime });
        await postMediaStatusFile(new File([blob], `voice_status_${Date.now()}.webm`, { type: mime }), "Voice Status");
      };
      mr.start();
      timer = setInterval(() => {
        sec++;
        const m = String(Math.floor(sec / 60)).padStart(2, "0");
        const s = String(sec % 60).padStart(2, "0");
        const el = body.querySelector("#vsTimerEl");
        if (el) el.textContent = `${m}:${s}`;
      }, 1000);
      body.querySelector("#vsCancelBtn").onclick = () => { shouldPost = false; if (mr.state !== "inactive") mr.stop(); closeModal(); };
      body.querySelector("#vsPostBtn").onclick = () => { shouldPost = true; if (mr.state !== "inactive") mr.stop(); closeModal(); };
    });

    $("statusPrivacyBtn").addEventListener("click", () => {
      const fIds = Object.keys(state.friends || {});
      const curMode = state.statusPrivacy?.mode || "all";
      const curAllowed = state.statusPrivacy?.allowed || {};
      const body = openModal("Status Privacy", `
        <form id="stPrivForm">
          <div class="form-group">
            <label class="form-label">Who can see my Status updates?</label>
            <select id="stPrivModeSel" class="form-input">
              <option value="all" ${curMode === "all" ? "selected" : ""}>All My Contacts</option>
              <option value="except" ${curMode === "except" ? "selected" : ""}>My Contacts Except...</option>
              <option value="only" ${curMode === "only" ? "selected" : ""}>Only Share With...</option>
            </select>
          </div>
          <div id="stPrivListWrap" class="${curMode === "all" ? "hidden" : ""}" style="max-height:180px; overflow:auto; border:1px solid var(--border-color); border-radius:10px; padding:6px 10px; margin-bottom:12px;">
            ${fIds.map((u) => {
              const usr = state.usersCache[u] || { displayName: u, username: "user" };
              return `<label style="display:flex; align-items:center; gap:8px; padding:6px 0;"><input type="checkbox" class="stp-chk" value="${escapeHtml(u)}" ${curAllowed[u] ? "checked" : ""} /> <span>${escapeHtml(usr.displayName)} (@${escapeHtml(usr.username)})</span></label>`;
            }).join("") || "<div style='font-size:0.8rem;color:var(--text-secondary);'>No friends yet.</div>"}
          </div>
          <button type="submit" class="btn-primary">Save Status Privacy</button>
        </form>
      `);
      const sel = body.querySelector("#stPrivModeSel");
      const wrap = body.querySelector("#stPrivListWrap");
      sel.onchange = () => wrap.classList.toggle("hidden", sel.value === "all");
      body.querySelector("#stPrivForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const mode = sel.value;
        const allowed = {};
        body.querySelectorAll(".stp-chk:checked").forEach((c) => { allowed[c.value] = true; });
        await set(ref(db, `statusPrivacy/${state.user.uid}`), { mode, allowed });
        closeModal();
        showToast("Status Privacy saved!");
      };
    });

    function getActiveStatusesForUser(uid) {
      const now = Date.now();
      return Object.entries(state.statusesByUid[uid] || {})
        .map(([id, s]) => ({ id, ...s }))
        .filter((s) => !s.expiresAt || s.expiresAt > now)
        .sort((a, b) => (a.createdAt || 0) - (b.createdAt || 0));
    }

    function renderStatuses() {
      const container = $("statusListContainer");
      if (!container || !state.user) return;
      const myUid = state.user.uid;
      const myItems = getActiveStatusesForUser(myUid);

      container.innerHTML = "";
      const myRow = document.createElement("div");
      myRow.className = "list-row";
      myRow.innerHTML = `
        <div class="avatar ${myItems.length ? "status-ring" : ""}"></div>
        <div class="row-main">
          <div class="row-title">My Status</div>
          <div class="row-sub">${myItems.length ? `${myItems.length} active update(s) · Tap to view` : "Tap Text / Photo / Camera / Voice above"}</div>
        </div>
      `;
      renderAvatarInto(myRow.querySelector(".avatar"), state.profile?.displayName || "Me", state.profile?.photoURL);
      myRow.onclick = () => {
        if (myItems.length) openStatusViewer(myUid);
        else $("addTextStatusBtn").click();
      };
      container.appendChild(myRow);

      const recent = [], muted = [];
      Object.keys(state.friends || {}).forEach((fUid) => {
        const items = getActiveStatusesForUser(fUid);
        if (!items.length) return;
        if (state.mutedStatusUids[fUid]) muted.push({ uid: fUid, items });
        else recent.push({ uid: fUid, items });
      });

      const appendGroup = (label, list, isMuted) => {
        if (!list.length) return;
        const hd = document.createElement("div");
        hd.className = "section-label";
        hd.textContent = label;
        container.appendChild(hd);
        list.forEach(({ uid, items }) => {
          const usr = state.usersCache[uid] || { displayName: "Friend", username: "user" };
          const latest = items[items.length - 1];
          const allSeen = items.every((it) => it.views && it.views[myUid]);
          const row = document.createElement("div");
          row.className = "list-row";
          if (isMuted) row.style.opacity = "0.65";
          row.innerHTML = `
            <div class="avatar ${!isMuted && !allSeen ? "status-ring" : "status-ring seen"}"></div>
            <div class="row-main">
              <div class="row-title">${escapeHtml(usr.displayName)}</div>
              <div class="row-sub">${formatLastSeen(latest.createdAt)} · ${items.length} update(s)</div>
            </div>
          `;
          renderAvatarInto(row.querySelector(".avatar"), usr.displayName, usr.photoURL);
          row.onclick = () => openStatusViewer(uid);
          container.appendChild(row);
        });
      };

      appendGroup("Recent Updates", recent, false);
      appendGroup("Muted Updates", muted, true);
    }

    let statusViewState = { uid: null, items: [], idx: 0, timer: null, paused: false };

    function closeStatusViewer() {
      clearTimeout(statusViewState.timer);
      statusViewState.paused = false;
      $("statusViewer").classList.add("hidden");
      $("statusStage").innerHTML = "";
    }
    $("closeStatusViewerBtn").addEventListener("click", closeStatusViewer);
    $("statusPauseBtn").addEventListener("click", () => {
      statusViewState.paused = !statusViewState.paused;
      $("statusPauseBtn").textContent = statusViewState.paused ? "Resume" : "Pause";
      const cur = statusViewState.items[statusViewState.idx];
      const stage = $("statusStage");
      const media = stage.querySelector("video, audio");
      if (statusViewState.paused) {
        clearTimeout(statusViewState.timer);
        if (media && !media.paused) media.pause();
      } else {
        if (media && media.paused) media.play().catch(() => {});
        else if (cur && (cur.type === "text" || cur.type === "image")) {
          statusViewState.timer = setTimeout(() => $("statusNextBtn").click(), 5500);
        }
      }
    });
    $("statusPrevBtn").addEventListener("click", () => {
      if (statusViewState.idx > 0) { statusViewState.idx--; showStatusSlide(); }
    });
    $("statusNextBtn").addEventListener("click", () => {
      if (statusViewState.idx + 1 < statusViewState.items.length) { statusViewState.idx++; showStatusSlide(); }
      else closeStatusViewer();
    });
    $("deleteStatusBtn").addEventListener("click", async () => {
      const cur = statusViewState.items[statusViewState.idx];
      if (!cur || statusViewState.uid !== state.user.uid) return;
      await remove(ref(db, `statuses/${state.user.uid}/${cur.id}`));
      if (cur.mediaBlobId) await remove(ref(db, `mediaBlobs/${cur.mediaBlobId}`)).catch(() => {});
      showToast("Status deleted.");
      statusViewState.items.splice(statusViewState.idx, 1);
      if (!statusViewState.items.length) closeStatusViewer();
      else { statusViewState.idx = Math.min(statusViewState.idx, statusViewState.items.length - 1); showStatusSlide(); }
    });

    function openStatusViewer(uid) {
      const items = getActiveStatusesForUser(uid);
      if (!items.length) return;
      statusViewState = { uid, items, idx: 0, timer: null, paused: false };
      $("statusPauseBtn").textContent = "Pause";
      const usr = uid === state.user.uid ? state.profile : (state.usersCache[uid] || { displayName: "Friend" });
      $("statusViewerName").textContent = usr.displayName || "User";
      renderAvatarInto($("statusViewerAvatar"), usr.displayName, usr.photoURL);
      $("deleteStatusBtn").classList.toggle("hidden", uid !== state.user.uid);
      $("statusViewer").classList.remove("hidden");
      showStatusSlide();
    }

    async function showStatusSlide() {
      clearTimeout(statusViewState.timer);
      statusViewState.paused = false;
      $("statusPauseBtn").textContent = "Pause";
      const { uid, items, idx } = statusViewState;
      const cur = items[idx];
      if (!cur) return closeStatusViewer();

      $("statusProgressBars").innerHTML = items.map((_, i) => `<div class="status-bar-track"><div class="status-bar-fill" style="width:${i < idx ? "100%" : i === idx ? "100%" : "0%"};"></div></div>`).join("");
      $("statusViewerTime").textContent = formatLastSeen(cur.createdAt);

      if (uid !== state.user.uid) {
        update(ref(db, `statuses/${uid}/${cur.id}/views`), { [state.user.uid]: Date.now() });
      }

      const stage = $("statusStage");
      stage.innerHTML = `<div style="color:#fff; opacity:0.8;">Loading status...</div>`;
      if (cur.type === "text") {
        stage.innerHTML = `<div class="status-text-card" style="background:${escapeHtml(cur.bgColor || "#008069")}; font-family:${escapeHtml(cur.fontFamily || "inherit")};">${escapeHtml(cur.text)}</div>`;
        if (!statusViewState.paused) statusViewState.timer = setTimeout(() => $("statusNextBtn").click(), 7000);
      } else {
        const url = await resolvePlayableMediaUrl(cur);
        if (!url) {
          stage.innerHTML = `<div style="color:#fff;">Media unavailable</div>`;
        } else if (cur.type === "image") {
          stage.innerHTML = `<img src="${escapeHtml(url)}" alt="Status" />`;
          statusViewState.timer = setTimeout(() => $("statusNextBtn").click(), 7000);
        } else if (cur.type === "video") {
          stage.innerHTML = `<video src="${escapeHtml(url)}" controls autoplay playsinline></video>`;
          const vid = stage.querySelector("video");
          if (vid) {
            vid.muted = false;
            vid.volume = 1;
            vid.play().catch(() => {});
          }
          vid.onended = () => $("statusNextBtn").click();
        } else if (cur.type === "audio") {
          stage.innerHTML = `<div class="status-text-card" style="background:#0B141A;"><div>Voice Status</div><audio src="${escapeHtml(url)}" controls autoplay style="margin-top:14px; width:100%;"></audio></div>`;
          const aud = stage.querySelector("audio");
          aud.onended = () => $("statusNextBtn").click();
        }
      }

      const footer = $("statusFooter");
      if (uid === state.user.uid) {
        const viewsCount = Object.keys(cur.views || {}).filter((v) => v !== uid).length;
        const reactsCount = Object.keys(cur.reactions || {}).length;
        footer.innerHTML = `
          <div style="width:100%; max-width:520px; display:flex; align-items:center; justify-content:space-between; color:#fff; font-size:0.86rem;">
            <button type="button" id="stViewersBtn" class="btn-secondary" style="background:rgba(255,255,255,0.12); color:#fff; border-color:rgba(255,255,255,0.2);">Viewed by ${viewsCount} · ${reactsCount} reaction(s)</button>
            ${cur.caption ? `<span>${escapeHtml(cur.caption)}</span>` : ""}
          </div>
        `;
        footer.querySelector("#stViewersBtn").onclick = () => {
          const vIds = Object.entries(cur.views || {}).filter(([u]) => u !== uid);
          const list = vIds.map(([u, ts]) => {
            const usr = state.usersCache[u] || { displayName: u, username: "user" };
            const rx = cur.reactions?.[u] ? ` · Reacted ${cur.reactions[u]}` : "";
            return `<div class="list-row"><div class="row-main"><div class="row-title">${escapeHtml(usr.displayName)}${escapeHtml(rx)}</div><div class="row-sub">${formatLastSeen(ts)}</div></div></div>`;
          }).join("") || "<p style='color:var(--text-secondary);'>No viewers yet.</p>";
          openModal("Status Viewers & Reactions", list);
        };
      } else {
        const isMuted = Boolean(state.mutedStatusUids[uid]);
        footer.innerHTML = `
          <div style="width:100%; max-width:540px; display:flex; flex-direction:column; gap:9px;">
            ${cur.caption ? `<div style="color:#fff; text-align:center; font-size:0.88rem; text-shadow:0 1px 4px rgba(0,0,0,0.8);">${escapeHtml(cur.caption)}</div>` : ""}
            <div style="display:flex; gap:6px; justify-content:center; flex-wrap:wrap;">
              ${["❤️", "😂", "😮", "😢", "🙏", "🔥"].map((em) => `<button type="button" class="ctx-react-btn st-react-btn" data-stem="${em}" style="background:rgba(255,255,255,0.14); font-size:1.1rem;">${em}</button>`).join("")}
              <button type="button" id="stMuteToggleBtn" class="btn-secondary" style="min-height:32px; background:rgba(255,255,255,0.12); color:#fff; border-color:rgba(255,255,255,0.2); font-size:0.74rem;">${isMuted ? "Unmute" : "Mute"}</button>
            </div>
            <form id="stReplyForm" style="display:flex; align-items:center; gap:8px;">
              <div style="flex:1; display:flex; align-items:center; gap:6px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.18); border-radius:999px; padding:4px 12px; backdrop-filter:blur(8px);">
                <input id="stReplyInput" type="text" placeholder="Reply" style="flex:1; background:transparent; border:none; outline:none; color:#fff; font-size:0.92rem; min-height:34px;" />
                <button type="button" class="st-react-btn" data-stem="😄" style="font-size:1.18rem;">😄</button>
                <button type="button" class="st-react-btn" data-stem="❤️" style="font-size:1.18rem;">❤️</button>
              </div>
              <button type="submit" aria-label="Send reply" style="width:42px; height:42px; border-radius:50%; background:var(--wa-emerald); color:#fff; display:grid; place-items:center; flex-shrink:0;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
              </button>
            </form>
          </div>
        `;
        footer.querySelectorAll(".st-react-btn").forEach((b) => {
          b.onclick = async () => {
            const em = b.getAttribute("data-stem");
            await set(ref(db, `statuses/${uid}/${cur.id}/reactions/${state.user.uid}`), em);
            const dmId = `dm_${[state.user.uid, uid].sort().join("_")}`;
            await dispatchMessage({ type: "text", text: `Reacted ${em} to your status`, replyTo: { senderName: "Status", text: cur.text || cur.caption || `[${cur.type}]` } }, dmId);
            showToast(`Reacted ${em}`);
          };
        });
        footer.querySelector("#stMuteToggleBtn").onclick = async () => {
          const mRef = ref(db, `mutedStatuses/${state.user.uid}/${uid}`);
          if (state.mutedStatusUids[uid]) { await remove(mRef); showToast("Status unmuted"); }
          else { await set(mRef, true); showToast("Status muted"); }
          closeStatusViewer();
        };
        footer.querySelector("#stReplyForm").onsubmit = async (ev) => {
          ev.preventDefault();
          const txt = footer.querySelector("#stReplyInput").value.trim();
          if (!txt) return;
          const dmId = `dm_${[state.user.uid, uid].sort().join("_")}`;
          await dispatchMessage({ type: "text", text: txt, replyTo: { senderName: "Status", text: cur.text || cur.caption || `[${cur.type}]` } }, dmId);
          closeStatusViewer();
          switchNav("chats");
          openChat(dmId);
          showToast("Status reply sent!");
        };
      }
    }

    // Channels (Strictly inside Updates -> Channels, with full Subscriber/Admin/Invite/Discover support)
    $("createChannelBtn").addEventListener("click", openCreateChannelModal);
    $("exploreChannelsBtn").addEventListener("click", () => {
      state.channelFilter = "discover";
      document.querySelectorAll("#channelFilterChips .chip[data-chfilter]").forEach((c) => {
        c.classList.toggle("active", c.dataset.chfilter === "discover");
      });
      renderChannelsList();
      $("channelSearchInput").focus();
    });
    $("channelSearchInput").addEventListener("input", renderChannelsList);
    document.querySelectorAll("#channelFilterChips .chip[data-chfilter]").forEach((chip) => {
      chip.addEventListener("click", () => {
        state.channelFilter = chip.dataset.chfilter;
        document.querySelectorAll("#channelFilterChips .chip[data-chfilter]").forEach((c) => c.classList.toggle("active", c === chip));
        renderChannelsList();
      });
    });

    async function followChannelByInvite(chanId, code) {
      try {
        const chSnap = await get(ref(db, `channels/${chanId}`));
        if (!chSnap.exists()) return showToast("Channel not found or has been deleted.", 4000);
        const ch = chSnap.val();
        if (ch.inviteCode && code && ch.inviteCode !== code) {
          return showToast("Channel invite link expired or was reset.", 4000);
        }
        const myUid = state.user.uid;
        if (!ch.followers?.[myUid]) {
          await update(ref(db), {
            [`channels/${chanId}/followers/${myUid}`]: true,
            [`chats/${chanId}/participants/${myUid}`]: true,
            [`userChats/${myUid}/${chanId}`]: { type: "channel", title: ch.title || "Channel", unread: 0, updatedAt: Date.now() }
          });
          showToast(`Following "${ch.title}"!`);
        }
        switchNav("status");
        openChat(chanId);
      } catch (err) {
        showToast("Could not open channel: " + err.message);
      }
    }

    function openCreateChannelModal() {
      const fIds = Object.keys(state.friends || {});
      const cats = ["General", "Business & Store", "News & Updates", "Education", "Community", "Entertainment"];
      const body = openModal("Create WhatsChat Channel", `
        <form id="createChanForm">
          <div class="form-group">
            <label class="form-label">Channel Name</label>
            <input id="chanNameIn" class="form-input" type="text" required maxlength="50" placeholder="e.g. Daily Tech & Business Updates" />
          </div>
          <div class="form-group">
            <label class="form-label">Category</label>
            <select id="chanCatIn" class="form-input">${cats.map((c) => `<option value="${c}">${c}</option>`).join("")}</select>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea id="chanDescIn" class="form-input" rows="2" maxlength="160" placeholder="Describe what followers will receive..."></textarea>
          </div>
          <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px; font-size:0.84rem;">
            <input type="checkbox" id="chanPublicChk" checked />
            <span>Public Channel (discoverable in Updates → Channels)</span>
          </label>
          <div class="form-group">
            <label class="form-label">Add Subscribers / Followers Now (Optional)</label>
            <div style="max-height:145px; overflow:auto; border:1px solid var(--border-color); border-radius:10px; padding:6px 10px;">
              ${fIds.length ? fIds.map((u) => {
                const usr = state.usersCache[u] || { displayName: u, username: "user" };
                return `<label style="display:flex; align-items:center; gap:8px; padding:5px 0;">
                  <input type="checkbox" class="chan-init-sub" value="${escapeHtml(u)}" />
                  <span>${escapeHtml(usr.displayName)} (@${escapeHtml(usr.username)})</span>
                </label>`;
              }).join("") : `<div style="font-size:0.8rem; color:var(--text-secondary);">No friends added yet — you can share the Channel Link or add people anytime.</div>`}
            </div>
          </div>
          <button type="submit" class="btn-primary">Create Channel</button>
        </form>
      `);
      body.querySelector("#createChanForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#chanNameIn").value.trim();
        const category = body.querySelector("#chanCatIn").value;
        const description = body.querySelector("#chanDescIn").value.trim();
        const isPublic = body.querySelector("#chanPublicChk").checked;
        if (!title) return;
        const cRef = push(ref(db, "channels"));
        const chanId = `ch_${cRef.key}`;
        const now = Date.now();
        const myUid = state.user.uid;
        const inviteCode = Math.random().toString(36).slice(2, 10);
        const followers = { [myUid]: true };
        body.querySelectorAll(".chan-init-sub:checked").forEach((chk) => {
          if (chk.value) followers[chk.value] = true;
        });

        const ups = {
          [`channels/${chanId}`]: {
            id: chanId, title, category, description, isPublic, inviteCode,
            ownerUid: myUid, admins: { [myUid]: true }, createdAt: now,
            lastMessage: `Channel "${title}" created`, lastMessageAt: now, followers
          },
          [`chInvites/${chanId}`]: { id: chanId, title, code: inviteCode, active: true },
          [`chats/${chanId}/meta`]: {
            type: "channel", title, description, ownerUid: myUid, inviteCode,
            lastMessage: `Channel "${title}" created`, lastMessageAt: now
          },
          [`chats/${chanId}/participants`]: followers
        };
        Object.keys(followers).forEach((fUid) => {
          ups[`userChats/${fUid}/${chanId}`] = { type: "channel", title, unread: fUid === myUid ? 0 : 1, updatedAt: now };
        });

        await update(ref(db), ups);
        await push(ref(db, `chats/${chanId}/messages`), {
          type: "system", text: `Channel "${title}" launched under Updates → Channels.`, senderId: myUid, createdAt: now
        });
        closeModal();
        switchNav("status");
        openChat(chanId);
        showToast(`Channel "${title}" created in Updates → Channels!`);
      };
    }

    function renderChannelsList() {
      const container = $("channelsListContainer");
      if (!container || !state.user) return;
      const myUid = state.user.uid;
      const q = ($("channelSearchInput")?.value || "").trim().toLowerCase();
      const flt = state.channelFilter || "all";

      const allItems = Object.values(state.channels || {}).filter((ch) => {
        if (!ch || !ch.id) return false;
        const isOwnerOrAdmin = ch.ownerUid === myUid || Boolean(ch.admins?.[myUid]);
        const isFollowing = Boolean(ch.followers?.[myUid]);
        if (ch.isPublic === false && !isFollowing && !isOwnerOrAdmin) return false;
        if (flt === "following" && !isFollowing) return false;
        if (flt === "mine" && !isOwnerOrAdmin) return false;
        if (flt === "discover" && isFollowing) return false;
        if (q && !(ch.title || "").toLowerCase().includes(q) && !(ch.description || "").toLowerCase().includes(q) && !(ch.category || "").toLowerCase().includes(q)) {
          return false;
        }
        return true;
      }).sort((a, b) => (b.lastMessageAt || b.createdAt || 0) - (a.lastMessageAt || a.createdAt || 0));

      if (!allItems.length) {
        container.innerHTML = `<div style="padding:14px; font-size:0.82rem; color:var(--text-secondary);">No channels found. Tap "+ New Channel" to create a channel here under Updates.</div>`;
        return;
      }

      const followedGroup = allItems.filter((ch) => Boolean(ch.followers?.[myUid]) || ch.ownerUid === myUid || Boolean(ch.admins?.[myUid]));
      const discoverGroup = allItems.filter((ch) => !ch.followers?.[myUid] && ch.ownerUid !== myUid && !ch.admins?.[myUid]);

      container.innerHTML = "";

      const renderSection = (label, list) => {
        if (!list.length) return;
        const h = document.createElement("div");
        h.className = "section-subheader";
        h.style.fontSize = "0.72rem";
        h.innerHTML = `<span>${escapeHtml(label)} (${list.length})</span>`;
        container.appendChild(h);

        list.forEach((ch) => {
          const following = Boolean(ch.followers && ch.followers[myUid]);
          const isChanAdmin = ch.ownerUid === myUid || Boolean(ch.admins?.[myUid]);
          const count = Object.keys(ch.followers || {}).length;
          const unread = Number(state.userChats?.[ch.id]?.unread || 0);
          const meta = state.chatMetas?.[ch.id] || {};
          const snippet = ch.lastMessage || meta.lastMessage || ch.description || "Channel updates";

          const row = document.createElement("div");
          row.className = "list-row" + (state.activeChatId === ch.id ? " active" : "");
          row.innerHTML = `
            <div class="avatar avatar-sm" style="background:rgba(0,168,132,0.14); color:var(--wa-emerald);">${escapeHtml((ch.title || "C")[0].toUpperCase())}</div>
            <div class="row-main">
              <div class="row-title">
                <span>${escapeHtml(ch.title)}</span>
                ${ch.verified ? `<span class="biz-mini-badge" style="background:#00A884;color:#fff;" title="Verified Channel">✓</span>` : ""}
                ${isChanAdmin ? `<span class="chat-label-pill" style="background:rgba(0,168,132,0.15); color:var(--wa-emerald); margin-left:4px;">Admin</span>` : ""}
              </div>
              <div class="row-sub">${count} follower(s)${ch.category ? " · " + escapeHtml(ch.category) : ""} · ${escapeHtml(snippet)}</div>
            </div>
            <div style="display:flex; align-items:center; gap:6px;">
              ${unread > 0 ? `<span class="unread-pill">${unread}</span>` : ""}
              <button type="button" class="${following ? "btn-secondary" : "btn-primary"} ch-follow-btn" style="width:auto; min-height:32px; padding:0 11px; font-size:0.76rem;">
                ${following ? "Open" : "Follow"}
              </button>
            </div>
          `;
          row.querySelector(".ch-follow-btn").onclick = async (ev) => {
            ev.stopPropagation();
            if (!following) {
              await update(ref(db), {
                [`channels/${ch.id}/followers/${myUid}`]: true,
                [`chats/${ch.id}/participants/${myUid}`]: true,
                [`userChats/${myUid}/${ch.id}`]: { type: "channel", title: ch.title, unread: 0, updatedAt: Date.now() }
              });
              showToast(`Following "${ch.title}"!`);
            }
            switchNav("status");
            openChat(ch.id);
          };
          row.onclick = () => {
            switchNav("status");
            openChat(ch.id);
          };
          container.appendChild(row);
        });
      };

      renderSection("My & Followed Channels", followedGroup);
      renderSection("Discover Channels", discoverGroup);
    }

    /* ==================== COMMUNITIES ==================== */
    $("createCommunityBtn").addEventListener("click", openCreateCommunityModal);
    function openCreateCommunityModal() {
      const body = openModal("New Community", `
        <form id="createCommForm">
          <div class="form-group">
            <label class="form-label">Community Name</label>
            <input id="commTitleIn" class="form-input" type="text" required maxlength="50" placeholder="e.g. Neighborhood Hub" />
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea id="commDescIn" class="form-input" rows="2" maxlength="160" placeholder="Organize related groups & announcements..."></textarea>
          </div>
          <button type="submit" class="btn-primary">Create Community</button>
        </form>
      `);
      body.querySelector("#createCommForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#commTitleIn").value.trim();
        const description = body.querySelector("#commDescIn").value.trim();
        if (!title) return;
        const cRef = push(ref(db, "communities"));
        const commId = `comm_${cRef.key}`;
        const now = Date.now();
        const myUid = state.user.uid;
        await update(ref(db), {
          [`communities/${commId}`]: { id: commId, title, description, createdBy: myUid, createdAt: now, members: { [myUid]: true }, groups: {} },
          [`chats/${commId}/meta`]: { type: "community", title: `${title} Announcements`, lastMessage: "Community created", lastMessageAt: now },
          [`chats/${commId}/participants/${myUid}`]: true,
          [`userChats/${myUid}/${commId}`]: { type: "community", title: `${title} Announcements`, unread: 0, updatedAt: now }
        });
        closeModal();
        showToast(`Community "${title}" created!`);
      };
    }

    function renderCommunities() {
      const container = $("communityListContainer");
      if (!container || !state.user) return;
      const items = Object.values(state.communities || {}).filter((c) => c.members && c.members[state.user.uid]);
      if (!items.length) {
        container.innerHTML = `<div style="padding:24px 16px; text-align:center; color:var(--text-secondary); font-size:0.85rem;">No communities yet. Create a Community to group related chats together.</div>`;
        return;
      }
      container.innerHTML = "";
      items.sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0)).forEach((c) => {
        const gCount = Object.keys(c.groups || {}).length;
        const mCount = Object.keys(c.members || {}).length;
        const row = document.createElement("div");
        row.className = "list-row";
        row.innerHTML = `
          <div class="avatar avatar-sm" style="border-radius:12px;">${escapeHtml((c.title || "C")[0].toUpperCase())}</div>
          <div class="row-main">
            <div class="row-title">${escapeHtml(c.title)}</div>
            <div class="row-sub">${gCount} linked group(s) · ${mCount} member(s) · ${escapeHtml(c.description || "Community")}</div>
          </div>
        `;
        row.onclick = () => openCommunityModal(c);
        container.appendChild(row);
      });
    }

    function openCommunityModal(c) {
      const myUid = state.user.uid;
      const linked = Object.values(c.groups || {});
      const gHtml = linked.length
        ? linked.map((g) => `<div class="list-row open-cg-row" data-gid="${escapeHtml(g.id)}"><div class="row-main"><div class="row-title">${escapeHtml(g.title)}</div></div><span style="color:var(--wa-emerald); font-size:0.78rem; font-weight:600;">Open</span></div>`).join("")
        : `<div style="font-size:0.82rem; color:var(--text-secondary); padding:8px 0;">No groups added to this community yet.</div>`;

      const body = openModal(c.title, `
        <p style="margin-top:0; font-size:0.85rem; color:var(--text-secondary);">${escapeHtml(c.description || "Community Hub")}</p>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:14px;">
          <button type="button" id="openCommAnnBtn" class="btn-primary">Announcements</button>
          <button type="button" id="addGrpToCommBtn" class="btn-secondary">+ New Group</button>
          <button type="button" id="linkExistingGrpBtn" class="btn-secondary">+ Link Existing Group</button>
          <button type="button" id="inviteFriendsCommBtn" class="btn-secondary">+ Invite Friends</button>
        </div>
        <div class="form-label">Community Groups (${linked.length})</div>
        <div style="max-height:200px; overflow:auto;">${gHtml}</div>
        ${c.createdBy !== myUid ? `<button type="button" id="leaveCommBtn" class="btn-secondary" style="width:100%; color:var(--danger); margin-top:12px;">Exit Community</button>` : ""}
      `);
      body.querySelector("#openCommAnnBtn").onclick = () => { closeModal(); switchNav("chats"); openChat(c.id); };
      body.querySelector("#addGrpToCommBtn").onclick = () => { closeModal(); openCreateGroupModal(c.id); };
      body.querySelector("#linkExistingGrpBtn").onclick = () => {
        const myGroups = Object.entries(state.userChats || {})
          .filter(([gid, uc]) => (uc.type || state.chatMetas[gid]?.type) === "group" && !(c.groups && c.groups[gid]));
        if (!myGroups.length) return showToast("No unlinked groups available to link.");
        const lb = openModal("Link Existing Group", myGroups.map(([gid, uc]) => {
          const gTitle = state.chatMetas[gid]?.title || uc.title || "Group";
          return `<div class="list-row link-grp-row" data-gid="${escapeHtml(gid)}" data-gtitle="${escapeHtml(gTitle)}">
            <div class="row-main"><div class="row-title">${escapeHtml(gTitle)}</div></div>
            <button type="button" class="btn-primary" style="width:auto; min-height:32px; padding:0 12px;">Link</button>
          </div>`;
        }).join(""));
        lb.querySelectorAll(".link-grp-row").forEach((r) => {
          r.onclick = async () => {
            const gid = r.getAttribute("data-gid");
            const gTitle = r.getAttribute("data-gtitle");
            await set(ref(db, `communities/${c.id}/groups/${gid}`), { id: gid, title: gTitle, addedAt: Date.now() });
            r.remove();
            showToast(`"${gTitle}" linked to ${c.title}!`);
          };
        });
      };
      body.querySelector("#inviteFriendsCommBtn").onclick = () => {
        const fIds = Object.keys(state.friends || {}).filter((u) => !(c.members && c.members[u]));
        if (!fIds.length) return showToast("All your friends are already in this Community.");
        const ib = openModal("Invite Friends to Community", fIds.map((u) => {
          const usr = state.usersCache[u] || { displayName: u, username: "user" };
          return `<div class="list-row inv-cm-row" data-u="${escapeHtml(u)}">
            <div class="row-main"><div class="row-title">${escapeHtml(usr.displayName)}</div><div class="row-sub">@${escapeHtml(usr.username)}</div></div>
            <button type="button" class="btn-primary" style="width:auto; min-height:32px; padding:0 12px;">Add</button>
          </div>`;
        }).join(""));
        ib.querySelectorAll(".inv-cm-row").forEach((r) => {
          r.onclick = async () => {
            const u = r.getAttribute("data-u");
            await update(ref(db), {
              [`communities/${c.id}/members/${u}`]: true,
              [`chats/${c.id}/participants/${u}`]: true,
              [`userChats/${u}/${c.id}`]: { type: "community", title: `${c.title} Announcements`, unread: 1, updatedAt: Date.now() }
            });
            r.remove();
            showToast("Friend added to Community!");
          };
        });
      };
      const leaveBtn = body.querySelector("#leaveCommBtn");
      if (leaveBtn) {
        leaveBtn.onclick = async () => {
          await update(ref(db), {
            [`communities/${c.id}/members/${myUid}`]: null,
            [`chats/${c.id}/participants/${myUid}`]: null,
            [`userChats/${myUid}/${c.id}`]: null
          });
          closeModal();
          showToast("Left community.");
        };
      }
      body.querySelectorAll(".open-cg-row").forEach((r) => {
        r.onclick = () => { closeModal(); switchNav("chats"); openChat(r.getAttribute("data-gid")); };
      });
    }

    /* ==================== PROFILE, SETTINGS & CLEANUP ==================== */
    $("openProfileBtn").addEventListener("click", openMyProfileModal);

    function openMyProfileModal() {
      const p = state.profile || {};
      const body = openModal("Profile & Settings", `
        <form id="myProfileForm">
          <div style="text-align:center; margin-bottom:14px;">
            <div id="mpAvatarPreview" class="avatar avatar-lg" style="margin:0 auto 10px;"></div>
            <input id="mpPhotoFileIn" type="file" accept="image/*" class="hidden" />
            <button type="button" id="mpUploadDpBtn" class="btn-secondary" style="min-height:34px; font-size:0.8rem;">Change Profile Photo</button>
          </div>
          <div class="form-group">
            <label class="form-label">Display Name</label>
            <input id="mpNameIn" class="form-input" type="text" required maxlength="40" value="${escapeHtml(p.displayName || "")}" />
          </div>
          <div class="form-group">
            <label class="form-label">Username (Unique Handle)</label>
            <input class="form-input" type="text" disabled value="@${escapeHtml(p.username || "")}" />
          </div>
          <div class="form-group">
            <label class="form-label">About / Bio</label>
            <input id="mpBioIn" class="form-input" type="text" maxlength="100" value="${escapeHtml(p.bio || "")}" />
            <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:6px;">
              ${["Available", "Busy", "At work", "In a meeting"].map((pre) => `<button type="button" class="btn-secondary mp-bio-pre" data-bio="${pre}" style="min-height:26px; padding:0 8px; font-size:0.72rem;">${pre}</button>`).join("")}
            </div>
          </div>
          <button type="submit" class="btn-primary">Save Profile</button>
        </form>
        <hr style="border:none; border-top:1px solid var(--border-color); margin:16px 0;" />
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:10px;">
          <button type="button" id="mpGuideBtn" class="btn-secondary">استعمال کا طریقہ / Guide</button>
          <button type="button" id="mpWpBtn" class="btn-secondary">Chat Wallpaper</button>
          <button type="button" id="mpLockBtn" class="btn-secondary">App &amp; Chat Lock</button>
          <button type="button" id="mpStarBtn" class="btn-secondary">Starred Messages</button>
          <button type="button" id="mpThemeBtn" class="btn-secondary">Toggle Dark Mode</button>
          <button type="button" id="mpSoundBtn" class="btn-secondary">Sound Alerts: ${state.soundEnabled ? "ON" : "OFF"}</button>
          <button type="button" id="mpAutoDlBtn" class="btn-secondary">Auto-Load Media: ${state.autoDownloadMedia ? "ON" : "OFF"}</button>
          <button type="button" id="mpAutoSaveBtn" class="btn-secondary">Auto-Save Folders: ${state.autoSaveGallery ? "ON" : "OFF"}</button>
          <button type="button" id="mpBackupBtn" class="btn-secondary">Full Backup (.json)</button>
          <button type="button" id="mpRulesBtn" class="btn-secondary">Firebase Rules</button>
        </div>
        <button type="button" id="mpSignOutBtn" class="btn-secondary" style="width:100%; color:var(--danger);">Sign Out</button>
      `);

      renderAvatarInto(body.querySelector("#mpAvatarPreview"), p.displayName, p.photoURL);
      body.querySelectorAll(".mp-bio-pre").forEach((b) => {
        b.onclick = () => { body.querySelector("#mpBioIn").value = b.getAttribute("data-bio"); };
      });
      body.querySelector("#mpUploadDpBtn").onclick = () => body.querySelector("#mpPhotoFileIn").click();
      body.querySelector("#mpPhotoFileIn").onchange = async (e) => {
        const f = e.target.files[0]; if (!f) return;
        showToast("Uploading profile photo...");
        const res = await uploadAnySizeMediaReal(f, "avatars", () => {}, { maxWidth: 512 });
        let finalUrl = res.mediaUrl;
        if (!finalUrl && res.mediaBlobId) {
          finalUrl = await new Promise((resolve) => {
            const r = new FileReader();
            r.onload = () => resolve(String(r.result || ""));
            compressImageToBlob(f, 256, 0.8).then((b) => r.readAsDataURL(b));
          });
        }
        await update(ref(db, `users/${state.user.uid}`), { photoURL: finalUrl });
        state.profile.photoURL = finalUrl;
        renderAvatarInto($("railMyAvatar"), state.profile.displayName, finalUrl);
        renderAvatarInto(body.querySelector("#mpAvatarPreview"), state.profile.displayName, finalUrl);
        showToast("Profile photo updated!");
      };
      body.querySelector("#myProfileForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const displayName = body.querySelector("#mpNameIn").value.trim() || p.username;
        const bio = body.querySelector("#mpBioIn").value.trim() || "Hey there! I am using WhatsChat.";
        await update(ref(db, `users/${state.user.uid}`), { displayName, bio });
        state.profile.displayName = displayName;
        state.profile.bio = bio;
        renderAvatarInto($("railMyAvatar"), displayName, state.profile.photoURL);
        closeModal();
        showToast("Profile saved!");
      };
      body.querySelector("#mpGuideBtn").onclick = () => { closeModal(); openHowToUseGuideModal(""); };
      body.querySelector("#mpWpBtn").onclick = openWallpaperModal;
      body.querySelector("#mpLockBtn").onclick = openAppLockSettingsModal;
      body.querySelector("#mpStarBtn").onclick = openStarredMessagesModal;
      body.querySelector("#mpThemeBtn").onclick = () => $("themeToggleBtn").click();
      body.querySelector("#mpSoundBtn").onclick = () => {
        state.soundEnabled = !state.soundEnabled;
        localStorage.setItem("wc_sound", state.soundEnabled ? "1" : "0");
        body.querySelector("#mpSoundBtn").textContent = `Sound Alerts: ${state.soundEnabled ? "ON" : "OFF"}`;
        if (state.soundEnabled) playIncomingChime();
        showToast(state.soundEnabled ? "Incoming chime enabled" : "Incoming chime muted");
      };
      body.querySelector("#mpAutoDlBtn").onclick = () => {
        state.autoDownloadMedia = !state.autoDownloadMedia;
        localStorage.setItem("wc_auto_download", state.autoDownloadMedia ? "1" : "0");
        body.querySelector("#mpAutoDlBtn").textContent = `Auto-Load Media: ${state.autoDownloadMedia ? "ON" : "OFF"}`;
        showToast(state.autoDownloadMedia ? "Auto-download ON" : "Auto-download OFF (tap to download)");
      };
      body.querySelector("#mpAutoSaveBtn").onclick = () => {
        state.autoSaveGallery = !state.autoSaveGallery;
        localStorage.setItem("wc_auto_save_gallery", state.autoSaveGallery ? "1" : "0");
        body.querySelector("#mpAutoSaveBtn").textContent = `Auto-Save Folders: ${state.autoSaveGallery ? "ON" : "OFF"}`;
        showToast(state.autoSaveGallery ? "Auto-save to Images/Videos/Stickers folders ON" : "Auto-save folders OFF");
      };
      body.querySelector("#mpBackupBtn").onclick = exportFullBackupJson;
      body.querySelector("#mpRulesBtn").onclick = () => openRulesHelpModal("");
      body.querySelector("#mpSignOutBtn").onclick = async () => {
        try {
          if (firebaseReady && db && state.user) {
            await set(ref(db, `presence/${state.user.uid}`), { online: false, lastSeen: serverTimestamp() }).catch(() => {});
          }
          clearOfflineSnapshot();
          shellBootedForUid = null;
          listenersAttachedForUid = null;
          if (firebaseReady && auth) {
            await signOut(auth);
          } else {
            state.user = null;
            state.profile = null;
            $("authScreen").classList.remove("hidden");
            $("appShell").classList.add("hidden");
          }
          closeModal();
        } catch (err) {
          showToast("Sign out error: " + err.message);
        }
      };
    }

    $("closeGenericModalBtn").addEventListener("click", closeModal);
    $("genericModal").addEventListener("click", (e) => { if (e.target === $("genericModal")) closeModal(); });
    $("closeLightboxBtn").addEventListener("click", () => $("lightboxModal").classList.add("hidden"));
    $("saveLightboxBtn").addEventListener("click", async () => {
      const src = $("lightboxImg")?.src || "";
      if (!src) return;
      try {
        const resp = await fetch(src);
        const blob = await resp.blob();
        await saveMediaBlobToFolder(blob, "image", `WhatsChat_Photo_${Date.now()}.jpg`, blob.type || "image/jpeg");
        showToast("Saved to WhatsChat Business Images!");
      } catch (_) {
        await triggerSafeFileDownload(src, `WhatsChat_Photo_${Date.now()}.png`, "image/png");
        showToast("Photo saved!");
      }
    });
    $("shareLightboxBtn").addEventListener("click", async () => {
      const src = $("lightboxImg")?.src || "";
      if (!src) return;
      await shareBinaryExternally(src, `WhatsChat_Photo_${Date.now()}.png`, "image/png");
    });
    $("lightboxModal").addEventListener("click", (e) => { if (e.target === $("lightboxModal")) $("lightboxModal").classList.add("hidden"); });

    /* ==================== WHATSAPP BUSINESS SUITE ==================== */
    const BUSINESS_CATEGORIES = [
      "Retail & Shopping", "Food & Grocery", "Education & Institute", "Apparel & Clothing",
      "Electronics & Tech", "Health & Beauty", "Services & Consulting", "Real Estate", "Other Business"
    ];
    const LABEL_SWATCHES = ["#3B82F6", "#10B981", "#F59E0B", "#EF4444", "#8B5CF6", "#EC4899", "#0EA5E9", "#64748B"];

    function isBusinessOpenNow(biz) {
      if (!biz || !biz.isBusiness) return false;
      const mode = biz.hoursMode || "always";
      if (mode === "always") return true;
      const now = new Date();
      const dayIdx = now.getDay(); // 0=Sun..6=Sat
      const openDays = Array.isArray(biz.openDays) ? biz.openDays : [1, 2, 3, 4, 5, 6];
      if (!openDays.includes(dayIdx)) return false;
      const [oh, om] = String(biz.openTime || "09:00").split(":").map(Number);
      const [ch, cm] = String(biz.closeTime || "21:00").split(":").map(Number);
      const curMin = now.getHours() * 60 + now.getMinutes();
      const startMin = (oh || 0) * 60 + (om || 0);
      const endMin = (ch || 0) * 60 + (cm || 0);
      return curMin >= startMin && curMin <= endMin;
    }

    async function ensureOrStartDirectChatWith(peerUid, prefillText = "") {
      if (!peerUid || !state.user || peerUid === state.user.uid) return;
      const peer = await ensureUserCached(peerUid);
      if (!peer) return showToast("Business or contact account not found.");
      const myUid = state.user.uid;
      const dmId = `dm_${[myUid, peerUid].sort().join("_")}`;
      const existingSnap = await get(ref(db, `userChats/${myUid}/${dmId}`));
      if (!existingSnap.exists()) {
        const now = Date.now();
        await update(ref(db), {
          [`chats/${dmId}/participants/${myUid}`]: true,
          [`chats/${dmId}/participants/${peerUid}`]: true,
          [`chats/${dmId}/meta/type`]: "dm",
          [`chats/${dmId}/meta/lastMessageAt`]: now,
          [`userChats/${myUid}/${dmId}`]: { type: "dm", peerUid, unread: 0, updatedAt: now },
          [`userChats/${peerUid}/${dmId}`]: { type: "dm", peerUid: myUid, unread: 0, updatedAt: now }
        });
      }
      switchNav("chats");
      openChat(dmId);
      if (prefillText) {
        msgInput.value = prefillText;
        msgInput.dispatchEvent(new Event("input"));
        msgInput.focus();
      }
    }

    function renderBusinessHub() {
      const box = $("businessHubContainer");
      if (!box) return;
      const biz = state.businessProfile || {};
      const isBiz = Boolean(biz.isBusiness);
      const openNow = isBusinessOpenNow(biz);
      const catCount = Object.keys(state.catalog || {}).length;
      const chatCount = Object.keys(state.userChats || {}).length;
      const ordersArr = Object.values(state.sellerOrders || {});
      const pendingSched = Object.values(state.scheduledMessages || {}).filter((s) => s && s.status === "pending").length;
      const paidRev = ordersArr.filter((o) => o && (o.status === "Paid" || o.status === "Shipped")).reduce((acc, o) => acc + Number(o.total || 0), 0);
      const qrCount = Object.keys(state.quickReplies || {}).length;
      const lblCount = Object.keys(state.labels || {}).length;
      const greetOn = Boolean(state.businessAutomation?.greeting?.enabled);
      const awayOn = Boolean(state.businessAutomation?.away?.enabled);

      box.innerHTML = `
        <div class="biz-hero-card">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px;">
            <div>
              <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.06em; opacity:0.85; font-weight:700;">WhatsChat Business Suite</div>
              <div style="font-size:1.12rem; font-weight:800; margin-top:2px;">${escapeHtml(isBiz ? (biz.businessName || state.profile?.displayName || "My Business") : "Activate Business Mode")}</div>
              <div style="font-size:0.78rem; opacity:0.9; margin-top:2px;">
                ${isBiz ? `${escapeHtml(biz.category || "Business")} · ${openNow ? "Open Now" : "Currently Closed"}${paidRev > 0 ? ` · Sales ${paidRev.toLocaleString()}` : ""}` : "Setup your Business Profile, Hours & Storefront"}
              </div>
            </div>
            <button type="button" id="bizHeroEditBtn" style="background:rgba(255,255,255,0.2); color:#fff; padding:6px 11px; border-radius:9px; font-size:0.75rem; font-weight:700;">${isBiz ? "Edit" : "Setup"}</button>
          </div>
          <div class="biz-metrics-grid-4">
            <div class="biz-metric-box">
              <div class="biz-metric-val">${chatCount}</div>
              <div class="biz-metric-lbl">Chats</div>
            </div>
            <div class="biz-metric-box">
              <div class="biz-metric-val">${catCount}</div>
              <div class="biz-metric-lbl">Catalog</div>
            </div>
            <div class="biz-metric-box">
              <div class="biz-metric-val">${ordersArr.length}</div>
              <div class="biz-metric-lbl">Orders</div>
            </div>
            <div class="biz-metric-box">
              <div class="biz-metric-val">${pendingSched}</div>
              <div class="biz-metric-lbl">Scheduled</div>
            </div>
          </div>
        </div>

        <div class="biz-section-title">Storefront &amp; Sales Pipeline</div>
        <button type="button" class="biz-tool-row" id="bizProfileToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
          <div class="row-main">
            <div class="row-title">Business Profile &amp; Hours</div>
            <div class="row-sub">${isBiz ? escapeHtml(biz.category || "Configured") : "Name, category, address, website & schedule"}</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizCatalogToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div>
          <div class="row-main">
            <div class="row-title">Product Catalog &amp; Categories</div>
            <div class="row-sub">${catCount} product(s) · Add, edit &amp; share items</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizOrdersToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 14l2 2 4-4"/></svg></div>
          <div class="row-main">
            <div class="row-title">Orders &amp; Sales Pipeline</div>
            <div class="row-sub">${ordersArr.length} received · Track status &amp; download receipts</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizInvoiceToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg></div>
          <div class="row-main">
            <div class="row-title">Create &amp; Send Invoice / Bill</div>
            <div class="row-sub">Send itemized payment request cards in chat</div>
          </div>
        </button>

        <div class="biz-section-title">Messaging &amp; Automation</div>
        <button type="button" class="biz-tool-row" id="bizScheduledToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
          <div class="row-main">
            <div class="row-title">Scheduled Messages</div>
            <div class="row-sub">${pendingSched} pending queued message(s)</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizGreetingToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
          <div class="row-main">
            <div class="row-title">Greeting Message</div>
            <div class="row-sub">${greetOn ? "ON · Auto-welcome customers" : "OFF · Tap to configure"}</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizAwayToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div class="row-main">
            <div class="row-title">Away Message</div>
            <div class="row-sub">${awayOn ? "ON · Auto-reply when away" : "OFF · Schedule outside hours"}</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizQuickRepliesToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
          <div class="row-main">
            <div class="row-title">Quick Replies (/)</div>
            <div class="row-sub">${qrCount} shortcut(s) · Type / in chat</div>
          </div>
        </button>

        <div class="biz-section-title">CRM &amp; Growth</div>
        <button type="button" class="biz-tool-row" id="bizLabelsToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></div>
          <div class="row-main">
            <div class="row-title">Chat Labels (CRM)</div>
            <div class="row-sub">${lblCount} color tags · Filter &amp; organize leads</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizBroadcastLabelToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><circle cx="12" cy="12" r="2"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/></svg></div>
          <div class="row-main">
            <div class="row-title">Broadcast to Label</div>
            <div class="row-sub">Send offers or catalog items to tagged leads</div>
          </div>
        </button>
        <button type="button" class="biz-tool-row" id="bizShortLinkToolBtn">
          <div class="biz-tool-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></div>
          <div class="row-main">
            <div class="row-title">Short Link &amp; Business QR</div>
            <div class="row-sub">Share wa-link with prefilled message &amp; catalog</div>
          </div>
        </button>
      `;

      box.querySelector("#bizHeroEditBtn").onclick = openBusinessProfileModal;
      box.querySelector("#bizProfileToolBtn").onclick = openBusinessProfileModal;
      box.querySelector("#bizCatalogToolBtn").onclick = openCatalogManagerModal;
      box.querySelector("#bizOrdersToolBtn").onclick = openOrdersManagerModal;
      box.querySelector("#bizInvoiceToolBtn").onclick = () => {
        if (!state.activeChatId) return showToast("Open a customer chat first to send an invoice.");
        openCreateInvoiceModal();
      };
      box.querySelector("#bizScheduledToolBtn").onclick = openScheduledMessagesModal;
      box.querySelector("#bizGreetingToolBtn").onclick = openGreetingMessageModal;
      box.querySelector("#bizAwayToolBtn").onclick = openAwayMessageModal;
      box.querySelector("#bizQuickRepliesToolBtn").onclick = openQuickRepliesManagerModal;
      box.querySelector("#bizLabelsToolBtn").onclick = openLabelsManagerModal;
      box.querySelector("#bizBroadcastLabelToolBtn").onclick = openBroadcastToLabelModal;
      box.querySelector("#bizShortLinkToolBtn").onclick = openBusinessShortLinkModal;
    }

    function openBusinessProfileModal() {
      const biz = state.businessProfile || {};
      const openDays = Array.isArray(biz.openDays) ? biz.openDays : [1, 2, 3, 4, 5, 6];
      const dayLabels = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
      const body = openModal("Business Profile & Hours", `
        <form id="bizProfileForm">
          <label style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:var(--bg-header); border-radius:11px; margin-bottom:12px;">
            <span style="font-weight:700; font-size:0.88rem;">Enable WhatsChat Business Account</span>
            <input type="checkbox" id="bpIsBizChk" ${biz.isBusiness !== false ? "checked" : ""} />
          </label>
          <div class="form-group">
            <label class="form-label">Business Name</label>
            <input id="bpNameIn" class="form-input" type="text" maxlength="60" required value="${escapeHtml(biz.businessName || state.profile?.displayName || "")}" placeholder="e.g. Al-Noor Books & Uniforms" />
          </div>
          <div class="form-group">
            <label class="form-label">Business Category</label>
            <select id="bpCatSel" class="form-input">
              ${BUSINESS_CATEGORIES.map((c) => `<option value="${escapeHtml(c)}" ${(biz.category || "") === c ? "selected" : ""}>${escapeHtml(c)}</option>`).join("")}
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Business Description</label>
            <input id="bpDescIn" class="form-input" type="text" maxlength="160" value="${escapeHtml(biz.description || "")}" placeholder="What do you offer?" />
          </div>
          <div class="form-group">
            <label class="form-label">Address</label>
            <input id="bpAddrIn" class="form-input" type="text" maxlength="120" value="${escapeHtml(biz.address || "")}" placeholder="Shop #, Street, City" />
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
            <div class="form-group">
              <label class="form-label">Website</label>
              <input id="bpWebIn" class="form-input" type="text" maxlength="100" value="${escapeHtml(biz.website || "")}" placeholder="https://..." />
            </div>
            <div class="form-group">
              <label class="form-label">Business Email</label>
              <input id="bpEmailIn" class="form-input" type="email" maxlength="80" value="${escapeHtml(biz.email || state.user?.email || "")}" />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Business Hours</label>
            <select id="bpHoursMode" class="form-input" style="margin-bottom:8px;">
              <option value="always" ${(biz.hoursMode || "always") === "always" ? "selected" : ""}>Always Open (24/7)</option>
              <option value="schedule" ${biz.hoursMode === "schedule" ? "selected" : ""}>Open for Selected Hours</option>
            </select>
            <div id="bpScheduleBox" class="${(biz.hoursMode || "always") === "always" ? "hidden" : ""}" style="background:var(--bg-header); padding:10px; border-radius:10px;">
              <div style="display:flex; gap:8px; margin-bottom:8px;">
                <div style="flex:1;"><label class="form-label">Open</label><input id="bpOpenTime" class="form-input" type="time" value="${escapeHtml(biz.openTime || "09:00")}" /></div>
                <div style="flex:1;"><label class="form-label">Close</label><input id="bpCloseTime" class="form-input" type="time" value="${escapeHtml(biz.closeTime || "21:00")}" /></div>
              </div>
              <div style="display:flex; flex-wrap:wrap; gap:6px;">
                ${dayLabels.map((dl, idx) => `<label style="display:inline-flex; align-items:center; gap:4px; font-size:0.76rem;"><input type="checkbox" class="bp-day-chk" value="${idx}" ${openDays.includes(idx) ? "checked" : ""} />${dl}</label>`).join("")}
              </div>
            </div>
          </div>
          <button type="submit" class="btn-primary">Save Business Profile</button>
        </form>
      `);
      body.querySelector("#bpHoursMode").onchange = (e) => {
        body.querySelector("#bpScheduleBox").classList.toggle("hidden", e.target.value !== "schedule");
      };
      body.querySelector("#bizProfileForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const days = [];
        body.querySelectorAll(".bp-day-chk:checked").forEach((c) => days.push(Number(c.value)));
        const nextBiz = {
          isBusiness: body.querySelector("#bpIsBizChk").checked,
          businessName: body.querySelector("#bpNameIn").value.trim(),
          category: body.querySelector("#bpCatSel").value,
          description: body.querySelector("#bpDescIn").value.trim(),
          address: body.querySelector("#bpAddrIn").value.trim(),
          website: body.querySelector("#bpWebIn").value.trim(),
          email: body.querySelector("#bpEmailIn").value.trim(),
          hoursMode: body.querySelector("#bpHoursMode").value,
          openTime: body.querySelector("#bpOpenTime").value || "09:00",
          closeTime: body.querySelector("#bpCloseTime").value || "21:00",
          openDays: days,
          updatedAt: Date.now()
        };
        await set(ref(db, `users/${state.user.uid}/businessProfile`), nextBiz);
        state.businessProfile = nextBiz;
        if (state.usersCache[state.user.uid]) state.usersCache[state.user.uid].businessProfile = nextBiz;
        closeModal();
        renderBusinessHub();
        showToast("Business Profile updated!");
      };
    }

    function openCatalogManagerModal() {
      const items = Object.values(state.catalog || {}).sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
      const catLink = `${window.location.href.split("?")[0]}?catalog=${encodeURIComponent(state.user.uid)}`;
      const body = openModal("Product Catalog Manager", `
        <div style="display:flex; gap:8px; margin-bottom:12px;">
          <button type="button" id="cmAddProductBtn" class="btn-primary" style="flex:1;">+ Add Product</button>
          <button type="button" id="cmPreviewStoreBtn" class="btn-secondary" style="flex:1;">Storefront</button>
          <button type="button" id="cmCopyLinkBtn" class="btn-secondary">Copy Link</button>
        </div>
        <div id="cmListWrap" style="max-height:360px; overflow:auto;">
          ${items.length ? items.map((p) => {
            const pImg = safeMediaUrl(p.imageUrl);
            return `<div class="list-row" style="align-items:flex-start; cursor:default; border:1px solid var(--border-color); margin-bottom:8px;">
              ${pImg ? `<img src="${escapeHtml(pImg)}" alt="" style="width:54px; height:54px; border-radius:10px; object-fit:cover; flex-shrink:0;" />` : `<div class="avatar avatar-sm" style="border-radius:10px;">P</div>`}
              <div class="row-main">
                <div class="row-title">${escapeHtml(p.title)} ${p.category ? `<span class="chat-label-pill" style="background:rgba(0,168,132,0.12); color:var(--wa-emerald);">${escapeHtml(p.category)}</span>` : ""}</div>
                <div style="font-size:0.82rem; font-weight:700; color:var(--wa-emerald);">${escapeHtml(p.currency || "PKR")} ${Number(p.price || 0).toLocaleString()} ${p.inStock === false ? `<span style="color:var(--danger);">(Out of Stock)</span>` : ""}</div>
                ${p.sku ? `<div style="font-size:0.72rem; color:var(--text-muted);">SKU: ${escapeHtml(p.sku)}</div>` : ""}
                <div style="display:flex; gap:5px; margin-top:6px; flex-wrap:wrap;">
                  ${state.activeChatId ? `<button type="button" class="btn-primary cm-send-btn" data-pid="${escapeHtml(p.id)}" style="width:auto; min-height:28px; padding:0 9px; font-size:0.72rem;">Send in Chat</button>` : ""}
                  <button type="button" class="btn-secondary cm-edit-btn" data-pid="${escapeHtml(p.id)}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Edit</button>
                  <button type="button" class="btn-secondary cm-stock-btn" data-pid="${escapeHtml(p.id)}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">${p.inStock === false ? "In Stock" : "Out of Stock"}</button>
                  <button type="button" class="btn-secondary cm-del-btn" data-pid="${escapeHtml(p.id)}" style="min-height:28px; padding:0 8px; font-size:0.72rem; color:var(--danger);">Delete</button>
                </div>
              </div>
            </div>`;
          }).join("") : `<div style="text-align:center; padding:24px 10px; color:var(--text-secondary); font-size:0.86rem;">No products in your catalog yet. Tap "+ Add Product" to showcase items &amp; receive orders in chat!</div>`}
        </div>
      `);

      body.querySelector("#cmPreviewStoreBtn").onclick = () => openStorefrontCatalogModal(state.user.uid);
      body.querySelector("#cmCopyLinkBtn").onclick = () => { navigator.clipboard?.writeText(catLink); showToast("Catalog Storefront Link copied!"); };
      body.querySelector("#cmAddProductBtn").onclick = () => openAddOrEditProductModal(null);

      body.querySelectorAll(".cm-send-btn").forEach((b) => {
        b.onclick = async () => {
          const p = state.catalog[b.getAttribute("data-pid")];
          if (!p || !state.activeChatId) return;
          await dispatchMessage({
            type: "product",
            sellerUid: state.user.uid,
            productId: p.id,
            productTitle: p.title,
            productPrice: Number(p.price || 0),
            productCurrency: p.currency || "PKR",
            productDesc: p.description || "",
            productSku: p.sku || "",
            productImage: p.imageUrl || ""
          });
          closeModal();
          showToast("Product sent in chat!");
        };
      });
      body.querySelectorAll(".cm-edit-btn").forEach((b) => {
        b.onclick = () => {
          const p = state.catalog[b.getAttribute("data-pid")];
          if (p) openAddOrEditProductModal(p);
        };
      });
      body.querySelectorAll(".cm-stock-btn").forEach((b) => {
        b.onclick = async () => {
          const pid = b.getAttribute("data-pid");
          const p = state.catalog[pid];
          if (!p) return;
          await update(ref(db, `catalog/${state.user.uid}/${pid}`), { inStock: p.inStock === false });
          openCatalogManagerModal();
        };
      });
      body.querySelectorAll(".cm-del-btn").forEach((b) => {
        b.onclick = async () => {
          await remove(ref(db, `catalog/${state.user.uid}/${b.getAttribute("data-pid")}`));
          showToast("Product removed.");
          openCatalogManagerModal();
        };
      });
    }

    function openAddOrEditProductModal(existingProd = null) {
      let uploadedImageUrl = existingProd?.imageUrl || "";
      const isEdit = Boolean(existingProd?.id);
      const body = openModal(isEdit ? "Edit Catalog Product" : "Add Catalog Product", `
        <form id="addProdForm">
          <div class="form-group">
            <label class="form-label">Product Photo</label>
            <input id="apFileIn" type="file" accept="image/*" class="form-input" />
            <div id="apImgStat" style="font-size:0.75rem; color:var(--wa-emerald); margin-top:4px;">${uploadedImageUrl ? "Current photo attached" : ""}</div>
          </div>
          <div class="form-group">
            <label class="form-label">Product / Service Title</label>
            <input id="apTitleIn" class="form-input" type="text" required maxlength="70" value="${escapeHtml(existingProd?.title || "")}" placeholder="e.g. Premium Cotton Kurta" />
          </div>
          <div style="display:grid; grid-template-columns:105px 1fr; gap:8px;">
            <div class="form-group">
              <label class="form-label">Currency</label>
              <select id="apCurSel" class="form-input">
                ${["PKR", "INR", "USD", "AED", "SAR"].map((c) => `<option value="${c}" ${(existingProd?.currency || "PKR") === c ? "selected" : ""}>${c}</option>`).join("")}
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Price</label>
              <input id="apPriceIn" class="form-input" type="number" min="0" step="0.01" required value="${existingProd?.price ?? ""}" placeholder="1500" />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Category / Collection</label>
            <input id="apCatIn" class="form-input" type="text" maxlength="40" value="${escapeHtml(existingProd?.category || "")}" placeholder="e.g. Summer Collection, Books, Electronics" />
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <input id="apDescIn" class="form-input" type="text" maxlength="160" value="${escapeHtml(existingProd?.description || "")}" placeholder="Size, color, delivery info..." />
          </div>
          <div class="form-group">
            <label class="form-label">SKU / Code (Optional)</label>
            <input id="apSkuIn" class="form-input" type="text" maxlength="30" value="${escapeHtml(existingProd?.sku || "")}" placeholder="SKU-101" />
          </div>
          <button type="submit" id="apSaveBtn" class="btn-primary">${isEdit ? "Update Product" : "Save to Catalog"}</button>
        </form>
      `);
      body.querySelector("#apFileIn").onchange = async (e) => {
        const f = e.target.files[0]; if (!f) return;
        body.querySelector("#apImgStat").textContent = "Uploading product image...";
        const res = await uploadAnySizeMediaReal(f, "catalog", () => {}, { maxWidth: 800 });
        uploadedImageUrl = res.mediaUrl || "";
        if (!uploadedImageUrl) {
          uploadedImageUrl = await new Promise((resolve) => {
            const r = new FileReader();
            r.onload = () => resolve(String(r.result || ""));
            compressImageToBlob(f, 480, 0.8).then((b) => r.readAsDataURL(b));
          });
        }
        body.querySelector("#apImgStat").textContent = "Photo ready!";
      };
      body.querySelector("#addProdForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const targetRef = isEdit ? ref(db, `catalog/${state.user.uid}/${existingProd.id}`) : push(ref(db, `catalog/${state.user.uid}`));
        const pid = isEdit ? existingProd.id : targetRef.key;
        await set(targetRef, {
          id: pid,
          title: body.querySelector("#apTitleIn").value.trim(),
          currency: body.querySelector("#apCurSel").value,
          price: Number(body.querySelector("#apPriceIn").value || 0),
          category: body.querySelector("#apCatIn").value.trim() || "General",
          description: body.querySelector("#apDescIn").value.trim(),
          sku: body.querySelector("#apSkuIn").value.trim(),
          imageUrl: uploadedImageUrl,
          inStock: existingProd?.inStock !== false,
          createdAt: existingProd?.createdAt || Date.now(),
          updatedAt: Date.now()
        });
        showToast(isEdit ? "Product updated!" : "Product added to Catalog!");
        openCatalogManagerModal();
      };
    }

    async function openStorefrontCatalogModal(sellerUid) {
      const peer = sellerUid === state.user.uid ? state.profile : (await ensureUserCached(sellerUid) || {});
      const cSnap = await get(ref(db, `catalog/${sellerUid}`));
      const items = Object.values(cSnap.val() || {}).sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
      const biz = peer?.businessProfile || {};
      const isMe = sellerUid === state.user.uid;
      if (state.cart.sellerUid !== sellerUid) state.cart = { sellerUid, items: {} };

      const categories = ["All", ...new Set(items.map((x) => (x.category || "General").trim()).filter(Boolean))];
      let activeCat = "All";
      let searchTerm = "";

      const cartQty = () => Object.values(state.cart.items || {}).reduce((acc, it) => acc + Number(it.qty || 0), 0);
      const body = openModal(biz.businessName || peer?.displayName || "Business Catalog", `
        <div style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; gap:8px;">
          <div>
            <div style="font-weight:700; font-size:0.9rem;">${escapeHtml(biz.businessName || peer?.displayName || "Storefront")}</div>
            <div style="font-size:0.75rem; color:var(--text-secondary);">${escapeHtml(biz.category || "Business Catalog")} · ${items.length} item(s)</div>
          </div>
          ${!isMe ? `<button type="button" id="sfCartBtn" class="btn-primary" style="width:auto; min-height:34px; padding:0 12px; font-size:0.78rem;">Cart (${cartQty()})</button>` : ""}
        </div>
        ${items.length ? `
          <input id="sfSearchIn" class="form-input" type="search" placeholder="Search products..." style="min-height:36px; margin-bottom:8px;" />
          <div style="display:flex; gap:5px; overflow-x:auto; padding-bottom:6px; margin-bottom:8px;" id="sfCatPills">
            ${categories.map((c) => `<button type="button" class="chip sf-cat-btn ${c === "All" ? "active" : ""}" data-cat="${escapeHtml(c)}">${escapeHtml(c)}</button>`).join("")}
          </div>
        ` : ""}
        <div id="sfItemsWrap" style="max-height:310px; overflow:auto;"></div>
        ${!isMe ? `<button type="button" id="sfMsgBizBtn" class="btn-secondary" style="width:100%; margin-top:10px;">Message Business Directly</button>` : ""}
      `);

      function renderSfItems() {
        const wrap = body.querySelector("#sfItemsWrap");
        const filtered = items.filter((p) => {
          const catMatch = activeCat === "All" || (p.category || "General") === activeCat;
          const qMatch = !searchTerm || `${p.title} ${p.description || ""} ${p.sku || ""}`.toLowerCase().includes(searchTerm);
          return catMatch && qMatch;
        });
        wrap.innerHTML = filtered.length ? filtered.map((p) => {
          const pImg = safeMediaUrl(p.imageUrl);
          return `<div class="list-row" style="align-items:flex-start; cursor:default; border:1px solid var(--border-color); margin-bottom:8px;">
            ${pImg ? `<img src="${escapeHtml(pImg)}" alt="" style="width:58px; height:58px; border-radius:10px; object-fit:cover; flex-shrink:0;" />` : `<div class="avatar avatar-sm" style="border-radius:10px;">P</div>`}
            <div class="row-main">
              <div class="row-title">${escapeHtml(p.title)}</div>
              <div style="font-size:0.84rem; font-weight:800; color:var(--wa-emerald);">${escapeHtml(p.currency || "PKR")} ${Number(p.price || 0).toLocaleString()}</div>
              ${p.description ? `<div style="font-size:0.76rem; color:var(--text-secondary); margin-top:2px;">${escapeHtml(p.description)}</div>` : ""}
              ${!isMe ? `<button type="button" class="btn-secondary sf-add-btn" data-pid="${escapeHtml(p.id)}" ${p.inStock === false ? "disabled" : ""} style="margin-top:6px; min-height:28px; padding:0 10px; font-size:0.74rem;">${p.inStock === false ? "Out of Stock" : "+ Add to Cart"}</button>` : ""}
            </div>
          </div>`;
        }).join("") : `<div style="text-align:center; padding:24px; color:var(--text-secondary);">No catalog items match this filter.</div>`;

        wrap.querySelectorAll(".sf-add-btn").forEach((b) => {
          b.onclick = () => {
            const prod = items.find((x) => x.id === b.getAttribute("data-pid"));
            if (!prod) return;
            const prev = state.cart.items[prod.id];
            state.cart.items[prod.id] = {
              id: prod.id,
              title: prod.title,
              price: Number(prod.price || 0),
              currency: prod.currency || "PKR",
              qty: (prev?.qty || 0) + 1
            };
            const cb = body.querySelector("#sfCartBtn");
            if (cb) cb.textContent = `Cart (${cartQty()})`;
            showToast(`${prod.title} added to cart`);
          };
        });
      }

      renderSfItems();
      if (body.querySelector("#sfSearchIn")) {
        body.querySelector("#sfSearchIn").oninput = (e) => { searchTerm = (e.target.value || "").trim().toLowerCase(); renderSfItems(); };
      }
      body.querySelectorAll(".sf-cat-btn").forEach((b) => {
        b.onclick = () => {
          activeCat = b.getAttribute("data-cat");
          body.querySelectorAll(".sf-cat-btn").forEach((x) => x.classList.toggle("active", x === b));
          renderSfItems();
        };
      });
      if (body.querySelector("#sfCartBtn")) {
        body.querySelector("#sfCartBtn").onclick = () => openShoppingCartModal(sellerUid);
      }
      if (body.querySelector("#sfMsgBizBtn")) {
        body.querySelector("#sfMsgBizBtn").onclick = () => {
          closeModal();
          ensureOrStartDirectChatWith(sellerUid, "Assalam o Alaikum! I saw your catalog.");
        };
      }
    }

    function openShoppingCartModal(sellerUid) {
      if (state.cart.sellerUid !== sellerUid) state.cart = { sellerUid, items: {} };
      const list = Object.values(state.cart.items || {});
      const cur = list[0]?.currency || "PKR";
      const total = list.reduce((s, it) => s + Number(it.price || 0) * Number(it.qty || 1), 0);

      const body = openModal("Your Order Cart", `
        <div style="max-height:250px; overflow:auto; margin-bottom:12px;">
          ${list.length ? list.map((it) => `
            <div class="list-row" style="cursor:default; border-bottom:1px solid var(--border-color);">
              <div class="row-main">
                <div class="row-title">${escapeHtml(it.title)}</div>
                <div class="row-sub">${escapeHtml(it.currency || cur)} ${Number(it.price || 0).toLocaleString()} each</div>
              </div>
              <div style="display:flex; align-items:center; gap:6px;">
                <button type="button" class="btn-secondary cart-dec" data-cid="${escapeHtml(it.id)}" style="min-height:28px; width:28px; padding:0;">-</button>
                <strong style="min-width:18px; text-align:center;">${it.qty}</strong>
                <button type="button" class="btn-secondary cart-inc" data-cid="${escapeHtml(it.id)}" style="min-height:28px; width:28px; padding:0;">+</button>
              </div>
            </div>
          `).join("") : `<div style="text-align:center; padding:22px; color:var(--text-secondary);">Your cart is empty.</div>`}
        </div>
        ${list.length ? `
          <div style="display:flex; justify-content:space-between; font-weight:800; font-size:0.96rem; margin-bottom:10px;">
            <span>Order Total</span>
            <span style="color:var(--wa-emerald);">${escapeHtml(cur)} ${total.toLocaleString()}</span>
          </div>
          <div class="form-group">
            <input id="cartNoteIn" class="form-input" type="text" maxlength="140" placeholder="Delivery address or order note (optional)..." />
          </div>
          <button type="button" id="placeOrderChatBtn" class="btn-primary">Send Order to Business Chat</button>
        ` : `<button type="button" id="cartBackCatBtn" class="btn-secondary" style="width:100%;">Browse Catalog</button>`}
      `);

      if (body.querySelector("#cartBackCatBtn")) body.querySelector("#cartBackCatBtn").onclick = () => openStorefrontCatalogModal(sellerUid);
      body.querySelectorAll(".cart-inc").forEach((b) => {
        b.onclick = () => { state.cart.items[b.getAttribute("data-cid")].qty += 1; openShoppingCartModal(sellerUid); };
      });
      body.querySelectorAll(".cart-dec").forEach((b) => {
        b.onclick = () => {
          const id = b.getAttribute("data-cid");
          state.cart.items[id].qty -= 1;
          if (state.cart.items[id].qty <= 0) delete state.cart.items[id];
          openShoppingCartModal(sellerUid);
        };
      });
      if (body.querySelector("#placeOrderChatBtn")) {
        body.querySelector("#placeOrderChatBtn").onclick = async () => {
          const note = body.querySelector("#cartNoteIn").value.trim();
          const orderItems = Object.values(state.cart.items).map((x) => ({ id: x.id, title: x.title, price: x.price, qty: x.qty }));
          const orderId = `ORD${Date.now().toString(36).toUpperCase()}`;
          const now = Date.now();
          await ensureOrStartDirectChatWith(sellerUid, "");
          const dmId = `dm_${[state.user.uid, sellerUid].sort().join("_")}`;
          const sellerPeer = state.usersCache[sellerUid] || {};
          const orderRecord = {
            orderId,
            sellerUid,
            sellerName: sellerPeer.businessProfile?.businessName || sellerPeer.displayName || "Business",
            buyerUid: state.user.uid,
            buyerName: state.profile?.displayName || state.profile?.username || "Customer",
            chatId: dmId,
            items: orderItems,
            total,
            currency: cur,
            status: "Pending",
            note,
            createdAt: now
          };
          await update(ref(db), {
            [`orders/${sellerUid}/${orderId}`]: orderRecord,
            [`customerOrders/${state.user.uid}/${orderId}`]: orderRecord
          });
          await dispatchMessage({
            type: "order",
            orderId,
            sellerUid,
            buyerUid: state.user.uid,
            orderItems,
            orderTotal: total,
            orderCurrency: cur,
            orderStatus: "Pending",
            orderNote: note
          }, dmId);
          state.cart = { sellerUid: null, items: {} };
          closeModal();
          showToast("Order placed & sent to business!");
        };
      }
    }

    function openSendCatalogToChatModal() {
      if (!state.activeChatId) return showToast("Open a chat first.");
      const uc = state.userChats[state.activeChatId] || {};
      const peerUid = uc.type === "dm" ? uc.peerUid : null;
      const peerBiz = peerUid ? state.usersCache[peerUid]?.businessProfile : null;
      const myItems = Object.values(state.catalog || {});

      const body = openModal("Send Catalog Product", `
        ${peerBiz?.isBusiness ? `<button type="button" id="scPeerCatBtn" class="btn-secondary" style="width:100%; margin-bottom:12px;">Browse ${escapeHtml(peerBiz.businessName || "Peer")}'s Storefront</button>` : ""}
        <div style="max-height:320px; overflow:auto;">
          ${myItems.length ? myItems.map((p) => `
            <div class="list-row sc-pick-row" data-pid="${escapeHtml(p.id)}">
              <div class="row-main">
                <div class="row-title">${escapeHtml(p.title)}</div>
                <div class="row-sub" style="color:var(--wa-emerald); font-weight:700;">${escapeHtml(p.currency || "PKR")} ${Number(p.price || 0).toLocaleString()}</div>
              </div>
              <button type="button" class="btn-primary" style="width:auto; min-height:30px; padding:0 10px; font-size:0.75rem;">Send</button>
            </div>
          `).join("") : `<div style="text-align:center; padding:20px; color:var(--text-secondary);">Your catalog is empty. Add products in Business -> Product Catalog first.</div>`}
        </div>
        <button type="button" id="scManageCatBtn" class="btn-secondary" style="width:100%; margin-top:10px;">Manage My Catalog</button>
      `);
      if (body.querySelector("#scPeerCatBtn")) body.querySelector("#scPeerCatBtn").onclick = () => openStorefrontCatalogModal(peerUid);
      body.querySelector("#scManageCatBtn").onclick = openCatalogManagerModal;
      body.querySelectorAll(".sc-pick-row").forEach((r) => {
        r.onclick = async () => {
          const p = state.catalog[r.getAttribute("data-pid")];
          if (!p) return;
          await dispatchMessage({
            type: "product",
            sellerUid: state.user.uid,
            productId: p.id,
            productTitle: p.title,
            productPrice: Number(p.price || 0),
            productCurrency: p.currency || "PKR",
            productDesc: p.description || "",
            productSku: p.sku || "",
            productImage: p.imageUrl || ""
          });
          closeModal();
          showToast("Catalog item sent!");
        };
      });
    }

    function openLabelsManagerModal() {
      const labels = Object.values(state.labels || {});
      let chosenColor = LABEL_SWATCHES[0];
      const body = openModal("CRM Chat Labels", `
        <form id="createLabelForm" style="margin-bottom:14px;">
          <div style="display:flex; gap:8px; margin-bottom:8px;">
            <input id="newLblNameIn" class="form-input" type="text" required maxlength="28" placeholder="New label name (e.g. VIP Client)" />
            <button type="submit" class="btn-primary" style="width:auto; padding:0 14px;">Add</button>
          </div>
          <div style="display:flex; gap:7px; flex-wrap:wrap;" id="lblSwatchRow">
            ${LABEL_SWATCHES.map((c, idx) => `<button type="button" class="lbl-sw-btn" data-color="${c}" style="width:24px; height:24px; border-radius:999px; background:${c}; border:${idx === 0 ? "3px solid var(--text-primary)" : "2px solid transparent"};"></button>`).join("")}
          </div>
        </form>
        <div style="max-height:280px; overflow:auto;">
          ${labels.map((l) => {
            const cnt = Object.values(state.userChats || {}).filter((c) => c?.labels?.[l.id]).length;
            return `<div class="list-row" style="cursor:default; border-bottom:1px solid var(--border-color);">
              <span style="width:14px; height:14px; border-radius:4px; background:${escapeHtml(l.color)}; flex-shrink:0;"></span>
              <div class="row-main">
                <div class="row-title">${escapeHtml(l.name)}</div>
                <div class="row-sub">${cnt} tagged chat(s)</div>
              </div>
              <button type="button" class="btn-secondary lbl-filter-btn" data-lid="${escapeHtml(l.id)}" style="min-height:28px; padding:0 9px; font-size:0.72rem;">View</button>
              <button type="button" class="btn-secondary lbl-del-btn" data-lid="${escapeHtml(l.id)}" style="min-height:28px; padding:0 8px; font-size:0.72rem; color:var(--danger);">×</button>
            </div>`;
          }).join("")}
        </div>
      `);
      body.querySelectorAll(".lbl-sw-btn").forEach((b) => {
        b.onclick = () => {
          chosenColor = b.getAttribute("data-color");
          body.querySelectorAll(".lbl-sw-btn").forEach((x) => { x.style.border = x === b ? "3px solid var(--text-primary)" : "2px solid transparent"; });
        };
      });
      body.querySelector("#createLabelForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const name = body.querySelector("#newLblNameIn").value.trim();
        if (!name) return;
        const lRef = push(ref(db, `labels/${state.user.uid}`));
        await set(lRef, { id: lRef.key, name, color: chosenColor });
        showToast("Label created!");
        openLabelsManagerModal();
      };
      body.querySelectorAll(".lbl-filter-btn").forEach((b) => {
        b.onclick = () => {
          state.chatFilter = "labeled";
          state.selectedLabelFilter = b.getAttribute("data-lid");
          document.querySelectorAll(".chip[data-filter]").forEach((c) => c.classList.toggle("active", c.dataset.filter === "labeled"));
          closeModal();
          switchNav("chats");
          renderChatList();
        };
      });
      body.querySelectorAll(".lbl-del-btn").forEach((b) => {
        b.onclick = async () => {
          await remove(ref(db, `labels/${state.user.uid}/${b.getAttribute("data-lid")}`));
          openLabelsManagerModal();
        };
      });
    }

    function openAssignChatLabelsModal(chatId) {
      const uc = state.userChats[chatId] || {};
      const curLabels = uc.labels || {};
      const labels = Object.values(state.labels || {});
      const body = openModal("Assign CRM Labels", `
        <div style="max-height:280px; overflow:auto; margin-bottom:12px;">
          ${labels.map((l) => `
            <label style="display:flex; align-items:center; gap:10px; padding:9px 6px; border-bottom:1px solid var(--border-color); cursor:pointer;">
              <input type="checkbox" class="acl-chk" value="${escapeHtml(l.id)}" ${curLabels[l.id] ? "checked" : ""} />
              <span style="width:12px; height:12px; border-radius:4px; background:${escapeHtml(l.color)};"></span>
              <span style="font-weight:600; font-size:0.88rem;">${escapeHtml(l.name)}</span>
            </label>
          `).join("")}
        </div>
        <div style="display:flex; gap:8px;">
          <button type="button" id="aclManageBtn" class="btn-secondary">Manage Labels</button>
          <button type="button" id="aclSaveBtn" class="btn-primary" style="flex:1;">Save Labels</button>
        </div>
      `);
      body.querySelector("#aclManageBtn").onclick = openLabelsManagerModal;
      body.querySelector("#aclSaveBtn").onclick = async () => {
        const nextMap = {};
        body.querySelectorAll(".acl-chk:checked").forEach((c) => { nextMap[c.value] = true; });
        await set(ref(db, `userChats/${state.user.uid}/${chatId}/labels`), Object.keys(nextMap).length ? nextMap : null);
        closeModal();
        renderChatList();
        showToast("Chat labels updated!");
      };
    }

    function openPickLabelFilterModal() {
      const labels = Object.values(state.labels || {});
      const body = openModal("Filter Chats by Label", `
        <button type="button" id="plfAllLabeled" class="btn-primary" style="margin-bottom:10px;">Show All Labeled Chats</button>
        <div style="max-height:260px; overflow:auto; margin-bottom:10px;">
          ${labels.map((l) => `<div class="list-row plf-row" data-lid="${escapeHtml(l.id)}">
            <span style="width:14px; height:14px; border-radius:4px; background:${escapeHtml(l.color)};"></span>
            <div class="row-main"><div class="row-title">${escapeHtml(l.name)}</div></div>
          </div>`).join("")}
        </div>
        <button type="button" id="plfClearBtn" class="btn-secondary" style="width:100%;">Clear Label Filter</button>
      `);
      const applyFilter = (filter, lid) => {
        state.chatFilter = filter;
        state.selectedLabelFilter = lid;
        document.querySelectorAll(".chip[data-filter]").forEach((c) => c.classList.toggle("active", c.dataset.filter === filter));
        closeModal();
        renderChatList();
      };
      body.querySelector("#plfAllLabeled").onclick = () => applyFilter("labeled", "");
      body.querySelector("#plfClearBtn").onclick = () => applyFilter("all", "");
      body.querySelectorAll(".plf-row").forEach((r) => {
        r.onclick = () => applyFilter("labeled", r.getAttribute("data-lid"));
      });
    }

    function openBroadcastToLabelModal() {
      const labels = Object.values(state.labels || {});
      const prods = Object.values(state.catalog || {});
      const body = openModal("Broadcast to Label (Campaign)", `
        <form id="lblBcForm">
          <div class="form-group">
            <label class="form-label">Target CRM Label</label>
            <select id="lbcLabelSel" class="form-input">
              <option value="__all_labeled__">All Labeled Chats</option>
              ${labels.map((l) => `<option value="${escapeHtml(l.id)}">${escapeHtml(l.name)}</option>`).join("")}
            </select>
          </div>
          <div id="lbcMatchInfo" style="font-size:0.78rem; color:var(--wa-emerald); font-weight:600; margin-bottom:10px;"></div>
          <div class="form-group">
            <label class="form-label">Attach Catalog Product (Optional)</label>
            <select id="lbcProdSel" class="form-input">
              <option value="">None (Text Message Only)</option>
              ${prods.map((p) => `<option value="${escapeHtml(p.id)}">${escapeHtml(p.title)} (${escapeHtml(p.currency || "PKR")} ${p.price})</option>`).join("")}
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Campaign Message</label>
            <textarea id="lbcMsgIn" class="form-input" rows="3" placeholder="Special offer for our valued customers..."></textarea>
          </div>
          <button type="submit" class="btn-primary">Send Campaign Now</button>
        </form>
      `);
      const getMatchedChatIds = () => {
        const lid = body.querySelector("#lbcLabelSel").value;
        return Object.entries(state.userChats || {})
          .filter(([, uc]) => {
            if (!uc || uc.type === "broadcast" || uc.type === "channel") return false;
            const map = uc.labels || {};
            return lid === "__all_labeled__" ? Object.keys(map).length > 0 : Boolean(map[lid]);
          })
          .map(([cid]) => cid);
      };
      const updateCount = () => {
        const ids = getMatchedChatIds();
        body.querySelector("#lbcMatchInfo").textContent = `${ids.length} matching conversation(s) will receive this broadcast.`;
      };
      body.querySelector("#lbcLabelSel").onchange = updateCount;
      updateCount();

      body.querySelector("#lblBcForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const ids = getMatchedChatIds();
        if (!ids.length) return showToast("No chats match this label yet.");
        const txt = body.querySelector("#lbcMsgIn").value.trim();
        const pid = body.querySelector("#lbcProdSel").value;
        if (!txt && !pid) return showToast("Enter a message or choose a product.");
        const p = pid ? state.catalog[pid] : null;
        for (const cid of ids) {
          if (p) {
            await dispatchMessage({
              type: "product",
              sellerUid: state.user.uid,
              productId: p.id,
              productTitle: p.title,
              productPrice: Number(p.price || 0),
              productCurrency: p.currency || "PKR",
              productDesc: p.description || "",
              productSku: p.sku || "",
              productImage: p.imageUrl || "",
              text: txt
            }, cid);
          } else {
            await dispatchMessage({ type: "text", text: txt }, cid);
          }
        }
        closeModal();
        showToast(`Broadcast delivered to ${ids.length} chat(s)!`);
      };
    }

    function openGreetingMessageModal() {
      const g = state.businessAutomation?.greeting || {};
      const body = openModal("Greeting Message", `
        <form id="greetForm">
          <label style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:var(--bg-header); border-radius:11px; margin-bottom:12px;">
            <span style="font-weight:700; font-size:0.88rem;">Send Greeting Message</span>
            <input type="checkbox" id="grEnabledChk" ${g.enabled ? "checked" : ""} />
          </label>
          <div class="form-group">
            <label class="form-label">Recipients</label>
            <select id="grAudSel" class="form-input">
              <option value="all" ${(g.audience || "all") === "all" ? "selected" : ""}>All Customers</option>
              <option value="new_only" ${g.audience === "new_only" ? "selected" : ""}>New Chats Only</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Greeting Text</label>
            <textarea id="grTextIn" class="form-input" rows="4" required>${escapeHtml(g.text || "Assalamu Alaikum! Welcome to our Business on WhatsChat.")}</textarea>
          </div>
          <button type="submit" class="btn-primary">Save Greeting Message</button>
        </form>
      `);
      body.querySelector("#greetForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const nextG = {
          enabled: body.querySelector("#grEnabledChk").checked,
          audience: body.querySelector("#grAudSel").value,
          text: body.querySelector("#grTextIn").value.trim()
        };
        await set(ref(db, `businessAutomation/${state.user.uid}/greeting`), nextG);
        state.businessAutomation.greeting = nextG;
        closeModal();
        renderBusinessHub();
        showToast("Greeting message saved!");
      };
    }

    function openAwayMessageModal() {
      const a = state.businessAutomation?.away || {};
      const body = openModal("Away Message", `
        <form id="awayForm">
          <label style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:var(--bg-header); border-radius:11px; margin-bottom:12px;">
            <span style="font-weight:700; font-size:0.88rem;">Send Away Message</span>
            <input type="checkbox" id="awEnabledChk" ${a.enabled ? "checked" : ""} />
          </label>
          <div class="form-group">
            <label class="form-label">Schedule</label>
            <select id="awSchedSel" class="form-input">
              <option value="always" ${(a.schedule || "always") === "always" ? "selected" : ""}>Always Send</option>
              <option value="outside_hours" ${a.schedule === "outside_hours" ? "selected" : ""}>Outside Business Hours</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Away Text</label>
            <textarea id="awTextIn" class="form-input" rows="4" required>${escapeHtml(a.text || "Thank you for your message! We are currently unavailable and will respond shortly.")}</textarea>
          </div>
          <button type="submit" class="btn-primary">Save Away Message</button>
        </form>
      `);
      body.querySelector("#awayForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const nextA = {
          enabled: body.querySelector("#awEnabledChk").checked,
          schedule: body.querySelector("#awSchedSel").value,
          text: body.querySelector("#awTextIn").value.trim()
        };
        await set(ref(db, `businessAutomation/${state.user.uid}/away`), nextA);
        state.businessAutomation.away = nextA;
        closeModal();
        renderBusinessHub();
        showToast("Away message saved!");
      };
    }

    function openQuickRepliesManagerModal() {
      const list = Object.values(state.quickReplies || {});
      const body = openModal("Quick Replies (/)", `
        <form id="addQrForm" style="background:var(--bg-header); padding:10px 12px; border-radius:12px; margin-bottom:12px;">
          <div class="form-group" style="margin-bottom:8px;">
            <label class="form-label">Shortcut Word (without /)</label>
            <input id="qrShortIn" class="form-input" type="text" required maxlength="20" placeholder="e.g. price, address, salam" />
          </div>
          <div class="form-group" style="margin-bottom:8px;">
            <label class="form-label">Reply Message</label>
            <textarea id="qrMsgIn" class="form-input" rows="2" required placeholder="Full message inserted when you type /shortcut..."></textarea>
          </div>
          <button type="submit" class="btn-primary">Add Quick Reply</button>
        </form>
        <div style="max-height:240px; overflow:auto;">
          ${list.map((q) => `<div class="list-row" style="cursor:default; border-bottom:1px solid var(--border-color);">
            <div class="row-main">
              <div class="row-title" style="color:var(--wa-emerald);">/${escapeHtml(q.shortcut)}</div>
              <div class="row-sub">${escapeHtml(q.message)}</div>
            </div>
            <button type="button" class="btn-secondary qr-del-btn" data-qrid="${escapeHtml(q.id)}" style="min-height:28px; padding:0 8px; color:var(--danger);">×</button>
          </div>`).join("")}
        </div>
      `);
      body.querySelector("#addQrForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const shortcut = body.querySelector("#qrShortIn").value.trim().replace(/^\/+/, "").toLowerCase().replace(/[^a-z0-9_-]/g, "");
        const message = body.querySelector("#qrMsgIn").value.trim();
        if (!shortcut || !message) return showToast("Enter valid shortcut & message.");
        const qRef = push(ref(db, `quickReplies/${state.user.uid}`));
        await set(qRef, { id: qRef.key, shortcut, message });
        showToast(`Quick reply /${shortcut} saved!`);
        openQuickRepliesManagerModal();
      };
      body.querySelectorAll(".qr-del-btn").forEach((b) => {
        b.onclick = async () => {
          await remove(ref(db, `quickReplies/${state.user.uid}/${b.getAttribute("data-qrid")}`));
          openQuickRepliesManagerModal();
        };
      });
    }

    function openInsertQuickReplyModal() {
      const list = Object.values(state.quickReplies || {});
      const body = openModal("Insert Quick Reply", `
        <div style="max-height:300px; overflow:auto; margin-bottom:10px;">
          ${list.length ? list.map((q) => `
            <div class="list-row iqr-row" data-qrid="${escapeHtml(q.id)}">
              <div class="row-main">
                <div class="row-title" style="color:var(--wa-emerald);">/${escapeHtml(q.shortcut)}</div>
                <div class="row-sub">${escapeHtml(q.message)}</div>
              </div>
            </div>
          `).join("") : `<div style="padding:16px; text-align:center; color:var(--text-secondary);">No Quick Replies saved yet.</div>`}
        </div>
        <button type="button" id="iqrManageBtn" class="btn-secondary" style="width:100%;">Manage Quick Replies</button>
      `);
      body.querySelector("#iqrManageBtn").onclick = openQuickRepliesManagerModal;
      body.querySelectorAll(".iqr-row").forEach((r) => {
        r.onclick = () => {
          const found = state.quickReplies[r.getAttribute("data-qrid")];
          if (found) {
            msgInput.value = found.message;
            msgInput.dispatchEvent(new Event("input"));
            closeModal();
            msgInput.focus();
          }
        };
      });
    }

    function openBusinessShortLinkModal() {
      const base = window.location.href.split("?")[0].split("#")[0];
      const catUrl = `${base}?catalog=${encodeURIComponent(state.user.uid)}`;
      const buildChatUrl = (pre) => `${base}?chatpeer=${encodeURIComponent(state.user.uid)}${pre ? `&prefill=${encodeURIComponent(pre)}` : ""}`;
      const body = openModal("Short Link & Business QR", `
        <div class="form-group">
          <label class="form-label">Prefilled Customer Message (Optional)</label>
          <input id="bslPrefillIn" class="form-input" type="text" maxlength="100" value="Assalam o Alaikum! I would like to inquire about your products." />
        </div>
        <div style="text-align:center; margin:10px 0;" id="bslQrWrap"></div>
        <div class="form-label">Direct Business Chat Short Link</div>
        <div id="bslChatUrlBox" style="background:var(--bg-header); padding:9px 11px; border-radius:10px; font-size:0.75rem; word-break:break-all; margin-bottom:8px;"></div>
        <button type="button" id="bslCopyChatBtn" class="btn-primary" style="margin-bottom:12px;">Copy Business Chat Link</button>
        <div class="form-label">Storefront Catalog Link</div>
        <div style="background:var(--bg-header); padding:9px 11px; border-radius:10px; font-size:0.75rem; word-break:break-all; margin-bottom:8px;">${escapeHtml(catUrl)}</div>
        <button type="button" id="bslCopyCatBtn" class="btn-secondary" style="width:100%;">Copy Catalog Storefront Link</button>
      `);
      const sync = () => {
        const url = buildChatUrl(body.querySelector("#bslPrefillIn").value.trim());
        body.querySelector("#bslChatUrlBox").textContent = url;
        body.querySelector("#bslQrWrap").innerHTML = generateDeterministicQrSvg(url);
      };
      body.querySelector("#bslPrefillIn").oninput = sync;
      body.querySelector("#bslCopyChatBtn").onclick = () => {
        navigator.clipboard?.writeText(body.querySelector("#bslChatUrlBox").textContent);
        showToast("Business Short Link copied!");
      };
      body.querySelector("#bslCopyCatBtn").onclick = () => {
        navigator.clipboard?.writeText(catUrl);
        showToast("Catalog Storefront Link copied!");
      };
      sync();
    }

    async function downloadHtmlReceipt(rec) {
      const bizName = state.businessProfile?.businessName || state.profile?.displayName || "WhatsChat Business";
      const rows = (rec.items || []).map((it) => `<tr><td>${escapeHtml(it.title || "Item")}</td><td>${Number(it.qty || 1)}</td><td>${escapeHtml(rec.currency || "PKR")} ${(Number(it.price || 0) * Number(it.qty || 1)).toLocaleString()}</td></tr>`).join("");
      const htmlDoc = `<!DOCTYPE html><html><head><meta charset="utf-8"><title>${escapeHtml(rec.kind || "Receipt")} #${escapeHtml(String(rec.id || "").slice(-6).toUpperCase())}</title><style>body{font-family:Inter,Arial,sans-serif;padding:32px;color:#111B21;max-width:560px;margin:0 auto;}h2{color:#008069;margin:0 0 6px;}table{width:100%;border-collapse:collapse;margin:16px 0;}th,td{padding:8px 10px;border-bottom:1px solid #E9EDEF;text-align:left;}th{background:#F0F2F5;font-size:12px;}.tot{font-size:18px;font-weight:800;color:#008069;display:flex;justify-content:space-between;}</style></head><body><h2>${escapeHtml(bizName)}</h2><div>${escapeHtml(rec.kind || "Receipt")} #${escapeHtml(String(rec.id || "").slice(-6).toUpperCase())} · Status: <strong>${escapeHtml(rec.status || "Pending")}</strong></div><div style="font-size:12px;color:#54656F;margin-top:4px;">${new Date(rec.createdAt || Date.now()).toLocaleString()}</div><table><thead><tr><th>Item</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>${rows}</tbody></table><div class="tot"><span>Total</span><span>${escapeHtml(rec.currency || "PKR")} ${Number(rec.total || 0).toLocaleString()}</span></div>${rec.note ? `<p style="font-size:13px;color:#54656F;">Note: ${escapeHtml(rec.note)}</p>` : ""}</body></html>`;
      const blob = new Blob([htmlDoc], { type: "text/html;charset=utf-8" });
      await triggerSafeFileDownload(blob, `Receipt_${String(rec.id || Date.now()).slice(-6).toUpperCase()}.html`, "text/html");
      showToast("Receipt downloaded!");
    }

    function openOrdersManagerModal() {
      let activeTab = "received";
      let statusFilter = "All";
      const body = openModal("Orders & Sales Pipeline", `
        <div class="biz-tab-strip">
          <button type="button" class="biz-tab-btn active" data-otab="received">Received</button>
          <button type="button" class="biz-tab-btn" data-otab="purchases">My Purchases</button>
          <button type="button" class="biz-tab-btn" data-otab="summary">Analytics</button>
        </div>
        <div id="ordFilterRow" style="display:flex; gap:5px; overflow-x:auto; margin-bottom:10px;">
          ${["All", "Pending", "Confirmed", "Paid", "Shipped"].map((st) => `<button type="button" class="chip ord-f-btn ${st === "All" ? "active" : ""}" data-of="${st}">${st}</button>`).join("")}
        </div>
        <div id="ordModalBody" style="max-height:360px; overflow:auto;"></div>
      `);

      function renderOrdTab() {
        const container = body.querySelector("#ordModalBody");
        const filterRow = body.querySelector("#ordFilterRow");
        filterRow.classList.toggle("hidden", activeTab === "summary");

        const receivedList = Object.values(state.sellerOrders || {}).sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
        const purchasesList = Object.values(state.customerOrders || {}).sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));

        if (activeTab === "summary") {
          const paidOrders = receivedList.filter((o) => o.status === "Paid" || o.status === "Shipped");
          const pendingOrders = receivedList.filter((o) => o.status === "Pending" || o.status === "Confirmed");
          const paidSum = paidOrders.reduce((s, o) => s + Number(o.total || 0), 0);
          const pendingSum = pendingOrders.reduce((s, o) => s + Number(o.total || 0), 0);
          container.innerHTML = `
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:12px;">
              <div style="background:rgba(0,168,132,0.1); border:1px solid rgba(0,168,132,0.25); padding:12px; border-radius:12px;">
                <div style="font-size:0.74rem; color:var(--text-secondary);">Paid &amp; Shipped Revenue</div>
                <div style="font-size:1.2rem; font-weight:800; color:var(--wa-emerald); margin-top:4px;">${paidSum.toLocaleString()}</div>
              </div>
              <div style="background:var(--bg-header); padding:12px; border-radius:12px;">
                <div style="font-size:0.74rem; color:var(--text-secondary);">Pending Pipeline</div>
                <div style="font-size:1.2rem; font-weight:800; margin-top:4px;">${pendingSum.toLocaleString()}</div>
              </div>
            </div>
            <div style="background:var(--bg-header); padding:12px; border-radius:12px; font-size:0.84rem; line-height:1.6;">
              <div><strong>Total Orders Received:</strong> ${receivedList.length}</div>
              <div><strong>My Purchases Placed:</strong> ${purchasesList.length}</div>
              <div><strong>Catalog Products:</strong> ${Object.keys(state.catalog || {}).length}</div>
            </div>
          `;
          return;
        }

        const raw = activeTab === "received" ? receivedList : purchasesList;
        const filtered = statusFilter === "All" ? raw : raw.filter((o) => (o.status || "Pending") === statusFilter);
        if (!filtered.length) {
          container.innerHTML = `<div style="text-align:center; padding:26px; color:var(--text-secondary); font-size:0.86rem;">No orders in this view yet.</div>`;
          return;
        }
        container.innerHTML = filtered.map((o) => `
          <div style="border:1px solid var(--border-color); border-radius:12px; padding:10px 12px; margin-bottom:8px; background:var(--bg-panel);">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
              <strong>#${escapeHtml(String(o.orderId || "").slice(-6).toUpperCase())} · ${escapeHtml(activeTab === "received" ? (o.buyerName || "Customer") : (o.sellerName || "Business"))}</strong>
              <span class="chat-label-pill" style="background:rgba(0,168,132,0.14); color:var(--wa-emerald);">${escapeHtml(o.status || "Pending")}</span>
            </div>
            <div style="font-size:0.78rem; color:var(--text-secondary); margin:4px 0;">
              ${(o.items || []).map((i) => `${Number(i.qty || 1)}× ${escapeHtml(i.title)}`).join(", ")}
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; font-weight:700; font-size:0.84rem; margin-bottom:7px;">
              <span style="color:var(--wa-emerald);">${escapeHtml(o.currency || "PKR")} ${Number(o.total || 0).toLocaleString()}</span>
              <span style="font-size:0.72rem; color:var(--text-muted);">${formatLastSeen(o.createdAt)}</span>
            </div>
            <div style="display:flex; gap:5px; flex-wrap:wrap;">
              ${activeTab === "received" ? `
                <button type="button" class="btn-secondary om-set-st" data-oid="${escapeHtml(o.orderId)}" data-buid="${escapeHtml(o.buyerUid || "")}" data-st="Confirmed" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Confirm</button>
                <button type="button" class="btn-secondary om-set-st" data-oid="${escapeHtml(o.orderId)}" data-buid="${escapeHtml(o.buyerUid || "")}" data-st="Paid" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Paid</button>
                <button type="button" class="btn-secondary om-set-st" data-oid="${escapeHtml(o.orderId)}" data-buid="${escapeHtml(o.buyerUid || "")}" data-st="Shipped" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Shipped</button>
              ` : ""}
              ${o.chatId ? `<button type="button" class="btn-secondary om-open-chat" data-cid="${escapeHtml(o.chatId)}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Open Chat</button>` : ""}
              <button type="button" class="btn-secondary om-rec-btn" data-oid="${escapeHtml(o.orderId)}" style="min-height:28px; padding:0 8px; font-size:0.72rem;">Receipt</button>
            </div>
          </div>
        `).join("");

        container.querySelectorAll(".om-set-st").forEach((b) => {
          b.onclick = async () => {
            const oid = b.getAttribute("data-oid");
            const buid = b.getAttribute("data-buid");
            const st = b.getAttribute("data-st");
            const ups = { [`orders/${state.user.uid}/${oid}/status`]: st };
            if (buid) ups[`customerOrders/${buid}/${oid}/status`] = st;
            await update(ref(db), ups);
            showToast(`Order #${oid.slice(-6)} marked ${st}`);
            renderOrdTab();
          };
        });
        container.querySelectorAll(".om-open-chat").forEach((b) => {
          b.onclick = () => { closeModal(); switchNav("chats"); openChat(b.getAttribute("data-cid")); };
        });
        container.querySelectorAll(".om-rec-btn").forEach((b) => {
          b.onclick = () => {
            const found = filtered.find((x) => x.orderId === b.getAttribute("data-oid"));
            if (found) downloadHtmlReceipt({ kind: "Order Receipt", id: found.orderId, status: found.status, items: found.items, currency: found.currency, total: found.total, note: found.note, createdAt: found.createdAt });
          };
        });
      }

      body.querySelectorAll(".biz-tab-btn").forEach((b) => {
        b.onclick = () => {
          activeTab = b.getAttribute("data-otab");
          body.querySelectorAll(".biz-tab-btn").forEach((x) => x.classList.toggle("active", x === b));
          renderOrdTab();
        };
      });
      body.querySelectorAll(".ord-f-btn").forEach((b) => {
        b.onclick = () => {
          statusFilter = b.getAttribute("data-of");
          body.querySelectorAll(".ord-f-btn").forEach((x) => x.classList.toggle("active", x === b));
          renderOrdTab();
        };
      });
      renderOrdTab();
    }

    function openCreateInvoiceModal() {
      if (!state.activeChatId) return showToast("Open a chat first.");
      const catItems = Object.values(state.catalog || {});
      const body = openModal("Create & Send Invoice", `
        <form id="createInvForm">
          <div class="form-group">
            <label class="form-label">Invoice Title</label>
            <input id="ciTitleIn" class="form-input" type="text" required maxlength="60" placeholder="e.g. Monthly Service / Custom Order" />
          </div>
          ${catItems.length ? `
            <div class="form-group">
              <label class="form-label">Quick Fill from Catalog (Optional)</label>
              <select id="ciCatPick" class="form-input">
                <option value="">-- Enter custom line item --</option>
                ${catItems.map((p) => `<option value="${escapeHtml(p.id)}">${escapeHtml(p.title)} (${escapeHtml(p.currency || "PKR")} ${p.price})</option>`).join("")}
              </select>
            </div>
          ` : ""}
          <div class="form-group">
            <label class="form-label">Item / Description</label>
            <input id="ciItemIn" class="form-input" type="text" required maxlength="70" placeholder="e.g. Web Design Package" />
          </div>
          <div style="display:grid; grid-template-columns:95px 75px 1fr; gap:8px;">
            <div class="form-group">
              <label class="form-label">Currency</label>
              <select id="ciCurSel" class="form-input"><option value="PKR">PKR</option><option value="INR">INR</option><option value="USD">USD</option><option value="AED">AED</option></select>
            </div>
            <div class="form-group">
              <label class="form-label">Qty</label>
              <input id="ciQtyIn" class="form-input" type="number" min="1" value="1" required />
            </div>
            <div class="form-group">
              <label class="form-label">Unit Price</label>
              <input id="ciPriceIn" class="form-input" type="number" min="0" step="0.01" required placeholder="2500" />
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Due Date / Instructions (Optional)</label>
            <input id="ciDueIn" class="form-input" type="text" maxlength="80" placeholder="e.g. Due within 3 days · EasyPaisa 03XX..." />
          </div>
          <button type="submit" class="btn-primary">Send Invoice to Chat</button>
        </form>
      `);
      const catSel = body.querySelector("#ciCatPick");
      if (catSel) {
        catSel.onchange = () => {
          const p = state.catalog[catSel.value];
          if (!p) return;
          body.querySelector("#ciItemIn").value = p.title;
          body.querySelector("#ciPriceIn").value = p.price;
          body.querySelector("#ciCurSel").value = p.currency || "PKR";
        };
      }
      body.querySelector("#createInvForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const title = body.querySelector("#ciTitleIn").value.trim();
        const item = body.querySelector("#ciItemIn").value.trim();
        const cur = body.querySelector("#ciCurSel").value;
        const qty = Math.max(1, Number(body.querySelector("#ciQtyIn").value || 1));
        const price = Number(body.querySelector("#ciPriceIn").value || 0);
        const due = body.querySelector("#ciDueIn").value.trim();
        const invoiceId = `INV${Date.now().toString(36).toUpperCase()}`;
        closeModal();
        await dispatchMessage({
          type: "invoice",
          invoiceId,
          invoiceTitle: title,
          invoiceItems: [{ title: item, qty, price }],
          invoiceCurrency: cur,
          invoiceTotal: qty * price,
          invoiceStatus: "Unpaid",
          invoiceDue: due
        });
        showToast("Invoice sent!");
      };
    }

    function openScheduleMessageModal(defaultChatId = state.activeChatId) {
      const chatEntries = Object.entries(state.userChats || {});
      if (!chatEntries.length) return showToast("Start a chat first to schedule a message.");
      const defDt = new Date(Date.now() + 300000);
      const localIso = new Date(defDt.getTime() - defDt.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
      const body = openModal("Schedule Message", `
        <form id="schedMsgForm">
          <div class="form-group">
            <label class="form-label">Recipient Chat</label>
            <select id="smChatSel" class="form-input">
              ${chatEntries.map(([cid, uc]) => {
                const meta = state.chatMetas[cid] || {};
                const peer = uc.peerUid ? state.usersCache[uc.peerUid] : null;
                const label = (uc.type || meta.type) === "dm" ? (peer?.displayName || "Friend") : (meta.title || uc.title || "Group");
                return `<option value="${escapeHtml(cid)}" ${cid === defaultChatId ? "selected" : ""}>${escapeHtml(label)}</option>`;
              }).join("")}
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Send Date &amp; Time</label>
            <input id="smTimeIn" class="form-input" type="datetime-local" required value="${localIso}" />
          </div>
          <div class="form-group">
            <label class="form-label">Message Text</label>
            <textarea id="smTextIn" class="form-input" rows="3" required placeholder="Reminder, follow-up, or offer..."></textarea>
          </div>
          <button type="submit" class="btn-primary">Schedule Message</button>
        </form>
      `);
      body.querySelector("#schedMsgForm").onsubmit = async (ev) => {
        ev.preventDefault();
        const chatId = body.querySelector("#smChatSel").value;
        const sendAt = new Date(body.querySelector("#smTimeIn").value).getTime();
        const text = body.querySelector("#smTextIn").value.trim();
        if (!chatId || !text || !Number.isFinite(sendAt)) return showToast("Enter valid schedule details.");
        const uc = state.userChats[chatId] || {};
        const meta = state.chatMetas[chatId] || {};
        const peer = uc.peerUid ? state.usersCache[uc.peerUid] : null;
        const chatTitle = (uc.type || meta.type) === "dm" ? (peer?.displayName || "Friend") : (meta.title || uc.title || "Group");
        const sRef = push(ref(db, `scheduledMessages/${state.user.uid}`));
        await set(sRef, { id: sRef.key, chatId, chatTitle, text, sendAt, status: "pending", createdAt: Date.now() });
        closeModal();
        showToast("Message scheduled!");
        processDueScheduledMessages();
      };
    }

    function openScheduledMessagesModal() {
      const items = Object.values(state.scheduledMessages || {}).sort((a, b) => (a.sendAt || 0) - (b.sendAt || 0));
      const body = openModal("Scheduled Messages", `
        <button type="button" id="smNewBtn" class="btn-primary" style="margin-bottom:12px;">+ Schedule New Message</button>
        <div style="max-height:320px; overflow:auto;">
          ${items.length ? items.map((s) => `
            <div class="list-row" style="cursor:default; border-bottom:1px solid var(--border-color);">
              <div class="row-main">
                <div class="row-title">${escapeHtml(s.chatTitle || "Chat")} <span class="chat-label-pill" style="background:${s.status === "sent" ? "rgba(16,185,129,0.16)" : "rgba(245,158,11,0.16)"}; color:${s.status === "sent" ? "#10B981" : "#D97706"};">${escapeHtml(s.status || "pending")}</span></div>
                <div class="row-sub">${escapeHtml(s.text)}</div>
                <div style="font-size:0.7rem; color:var(--text-muted); margin-top:2px;">${new Date(s.sendAt || Date.now()).toLocaleString()}</div>
              </div>
              <button type="button" class="btn-secondary sm-del-btn" data-sid="${escapeHtml(s.id)}" style="min-height:28px; padding:0 8px; color:var(--danger);">×</button>
            </div>
          `).join("") : `<div style="text-align:center; padding:24px; color:var(--text-secondary); font-size:0.86rem;">No scheduled messages yet. Schedule follow-ups or announcements anytime!</div>`}
        </div>
      `);
      body.querySelector("#smNewBtn").onclick = () => openScheduleMessageModal(state.activeChatId);
      body.querySelectorAll(".sm-del-btn").forEach((b) => {
        b.onclick = async () => {
          await remove(ref(db, `scheduledMessages/${state.user.uid}/${b.getAttribute("data-sid")}`));
          openScheduledMessagesModal();
        };
      });
    }

    let schedulerRunning = false;
    async function processDueScheduledMessages() {
      if (schedulerRunning || !state.user) return;
      const now = Date.now();
      const due = Object.values(state.scheduledMessages || {}).filter((s) => s && s.status === "pending" && Number(s.sendAt || 0) <= now);
      if (!due.length) return;
      schedulerRunning = true;
      try {
        for (const s of due) {
          await update(ref(db, `scheduledMessages/${state.user.uid}/${s.id}`), { status: "sent", sentAt: Date.now() });
          await dispatchMessage({ type: "text", text: s.text }, s.chatId);
          showToast(`Scheduled message sent to ${s.chatTitle || "chat"}!`);
        }
      } catch (_) {} finally {
        schedulerRunning = false;
      }
    }

    function openSharedMediaGalleryModal(chatId) {
      if (!chatId) return;
      const msgs = state.activeChatMessages.filter((m) => !(m.hiddenFor && m.hiddenFor[state.user.uid]) && !m.deletedForEveryone);
      const mediaMsgs = msgs.filter((m) => (m.type === "image" || m.type === "video") && !m.viewOnce);
      const docMsgs = msgs.filter((m) => m.type === "document");
      const linkMsgs = [];
      msgs.forEach((m) => {
        const matches = String(m.text || "").match(/https?:\/\/[^\s<>"]+/gi) || [];
        matches.forEach((u) => linkMsgs.push({ url: u, senderName: m.senderName, createdAt: m.createdAt }));
      });

      let tab = "media";
      const body = openModal("Media, Links & Docs", `
        <div class="biz-tab-strip">
          <button type="button" class="biz-tab-btn active" data-mt="media">Media (${mediaMsgs.length})</button>
          <button type="button" class="biz-tab-btn" data-mt="links">Links (${linkMsgs.length})</button>
          <button type="button" class="biz-tab-btn" data-mt="docs">Docs (${docMsgs.length})</button>
        </div>
        <div id="smgContent" style="max-height:360px; overflow:auto;"></div>
      `);

      function renderSmg() {
        const box = body.querySelector("#smgContent");
        if (tab === "media") {
          if (!mediaMsgs.length) { box.innerHTML = `<div style="text-align:center; padding:26px; color:var(--text-secondary);">No shared photos or videos yet.</div>`; return; }
          box.innerHTML = `<div class="shared-media-grid">${mediaMsgs.map((m, idx) => {
            const url = safeMediaUrl(m.mediaUrl);
            return `<div class="shared-media-thumb" data-midx="${idx}" style="display:grid; place-items:center; color:#fff; font-size:0.75rem;">${url ? (m.type === "video" ? `<video src="${escapeHtml(url)}"></video>` : `<img src="${escapeHtml(url)}" alt="" />`) : `<span>${escapeHtml(m.type.toUpperCase())}</span>`}</div>`;
          }).join("")}</div>`;
          box.querySelectorAll(".shared-media-thumb").forEach((el) => {
            el.onclick = async () => {
              const m = mediaMsgs[Number(el.getAttribute("data-midx"))];
              const url = await resolvePlayableMediaUrl(m);
              if (!url) return showToast("Media unavailable.");
              if (m.type === "image") { $("lightboxImg").src = url; $("lightboxModal").classList.remove("hidden"); }
              else openModal("Video Preview", `<video src="${escapeHtml(url)}" controls autoplay playsinline style="width:100%; max-height:65vh; border-radius:10px; background:#000;"></video>`);
            };
          });
        } else if (tab === "links") {
          box.innerHTML = linkMsgs.length ? linkMsgs.map((l) => `
            <a class="link-preview-card" href="${escapeHtml(l.url)}" target="_blank" rel="noopener noreferrer" style="margin-bottom:8px;">
              <div style="min-width:0; flex:1;">
                <div style="font-size:0.82rem; font-weight:700; color:var(--wa-emerald); word-break:break-all;">${escapeHtml(l.url)}</div>
                <div style="font-size:0.72rem; color:var(--text-secondary);">${escapeHtml(l.senderName || "User")} · ${formatLastSeen(l.createdAt)}</div>
              </div>
            </a>
          `).join("") : `<div style="text-align:center; padding:26px; color:var(--text-secondary);">No links shared in this chat.</div>`;
        } else {
          box.innerHTML = docMsgs.length ? docMsgs.map((d, idx) => `
            <div class="list-row" style="border-bottom:1px solid var(--border-color); cursor:default;">
              <div class="row-main">
                <div class="row-title">${escapeHtml(d.fileName || "Document")}</div>
                <div class="row-sub">${escapeHtml(formatBytes(d.fileSize || 0))} · ${formatLastSeen(d.createdAt)}</div>
              </div>
              <button type="button" class="btn-secondary smg-doc-dl" data-didx="${idx}" style="min-height:30px; padding:0 10px; font-size:0.74rem;">Download</button>
            </div>
          `).join("") : `<div style="text-align:center; padding:26px; color:var(--text-secondary);">No documents shared yet.</div>`;
          box.querySelectorAll(".smg-doc-dl").forEach((b) => {
            b.onclick = async () => {
              const d = docMsgs[Number(b.getAttribute("data-didx"))];
              const url = await resolvePlayableMediaUrl(d);
              if (!url) return showToast("File unavailable.");
              await triggerSafeFileDownload(url, d.fileName || "document", "application/octet-stream");
            };
          });
        }
      }

      body.querySelectorAll(".biz-tab-btn").forEach((b) => {
        b.onclick = () => {
          tab = b.getAttribute("data-mt");
          body.querySelectorAll(".biz-tab-btn").forEach((x) => x.classList.toggle("active", x === b));
          renderSmg();
        };
      });
      renderSmg();
    }

    async function exportFullBackupJson() {
      if (!state.user) return;
      const backup = {
        exportedAt: new Date().toISOString(),
        uid: state.user.uid,
        profile: state.profile,
        businessProfile: state.businessProfile,
        businessAutomation: state.businessAutomation,
        catalog: state.catalog,
        labels: state.labels,
        quickReplies: state.quickReplies,
        sellerOrders: state.sellerOrders,
        customerOrders: state.customerOrders,
        scheduledMessages: state.scheduledMessages,
        starredMessages: state.starredMessages,
        chatsSummary: state.userChats
      };
      const jsonStr = JSON.stringify(backup, null, 2);
      const fname = `WhatsChat_Backup_${state.profile?.username || state.user.uid}_${Date.now()}.json`;
      if (window.AndroidBridge && typeof window.AndroidBridge.shareBackupText === "function" && window.AndroidBridge.shareBackupText(jsonStr, fname)) {
        showToast("Full JSON Backup ready!");
        return;
      }
      const blob = new Blob([jsonStr], { type: "application/json;charset=utf-8" });
      await triggerSafeFileDownload(blob, fname, "application/json");
      showToast("Full JSON Backup downloaded!");
    }

    /* ==================== HD VOICE & VIDEO CALLING ENGINE (ONLINE + OFFLINE) ==================== */
    const RTC_ICE_CONFIG = {
      iceCandidatePoolSize: 8,
      iceServers: [
        { urls: "stun:stun.l.google.com:19302" },
        { urls: "stun:stun1.l.google.com:19302" },
        { urls: "stun:stun2.l.google.com:19302" },
        { urls: "stun:stun3.l.google.com:19302" },
        { urls: "stun:stun4.l.google.com:19302" },
        { urls: "stun:stun.cloudflare.com:3478" }
      ]
    };

    const CALL_AUDIO_PRIMARY = {
      echoCancellation: true,
      noiseSuppression: true,
      autoGainControl: true,
      channelCount: 1,
      googEchoCancellation: true,
      googAutoGainControl: true,
      googNoiseSuppression: true,
      googHighpassFilter: true
    };
    const CALL_AUDIO_FALLBACK = {
      echoCancellation: true,
      noiseSuppression: true,
      autoGainControl: true
    };

    async function acquireCleanMicStream() {
      try {
        return await navigator.mediaDevices.getUserMedia({ audio: CALL_AUDIO_PRIMARY, video: false });
      } catch (err) {
        if (err?.name === "OverconstrainedError" || err?.name === "ConstraintNotSatisfiedError") {
          try {
            return await navigator.mediaDevices.getUserMedia({ audio: CALL_AUDIO_FALLBACK, video: false });
          } catch (_) {}
        }
        return await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
      }
    }

    let _ringAudioEl = null;
    let _ringbackInterval = null;
    let _ringAudioCtx = null;

    function startCallRingtone(isIncoming, callId = "") {
      stopCallRingtone();
      if (isIncoming) {
        if (window.AndroidBridge?.startIncomingCallRingtone) {
          try { window.AndroidBridge.startIncomingCallRingtone(callId || "web_call"); } catch (_) {}
          return;
        }
        try {
          _ringAudioEl = new Audio("./hal_laka_sirrun.mp3");
          _ringAudioEl.loop = true;
          _ringAudioEl.play().catch(() => startWebFallbackRing(true));
        } catch (_) {
          startWebFallbackRing(true);
        }
      } else {
        if (window.AndroidBridge?.startOutgoingRingback) {
          try { window.AndroidBridge.startOutgoingRingback(); } catch (_) {}
          return;
        }
        startWebFallbackRing(false);
      }
    }

    function startWebFallbackRing(isIncoming) {
      try {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        _ringAudioCtx = new Ctx();
        if (_ringAudioCtx.state === "suspended") {
          _ringAudioCtx.resume().catch(() => {});
        }
        const pulse = () => {
          if (!_ringAudioCtx || !state.call.active) return;
          if (_ringAudioCtx.state === "suspended") {
            _ringAudioCtx.resume().catch(() => {});
          }
          const now = _ringAudioCtx.currentTime;
          const gain = _ringAudioCtx.createGain();
          const dur = isIncoming ? 0.65 : 1.05;
          const peak = isIncoming ? 0.16 : 0.24;
          gain.gain.setValueAtTime(0.001, now);
          gain.gain.exponentialRampToValueAtTime(peak, now + 0.035);
          gain.gain.setValueAtTime(peak, Math.max(now + 0.04, now + dur - 0.08));
          gain.gain.exponentialRampToValueAtTime(0.001, now + dur);
          gain.connect(_ringAudioCtx.destination);
          if (isIncoming) {
            const osc = _ringAudioCtx.createOscillator();
            osc.type = "sine";
            osc.frequency.setValueAtTime(520, now);
            osc.frequency.setValueAtTime(660, now + 0.25);
            osc.connect(gain);
            osc.start(now);
            osc.stop(now + dur + 0.03);
          } else {
            const osc1 = _ringAudioCtx.createOscillator();
            const osc2 = _ringAudioCtx.createOscillator();
            osc1.type = "sine";
            osc2.type = "sine";
            osc1.frequency.setValueAtTime(440, now);
            osc2.frequency.setValueAtTime(480, now);
            osc1.connect(gain);
            osc2.connect(gain);
            osc1.start(now);
            osc2.start(now);
            osc1.stop(now + dur + 0.03);
            osc2.stop(now + dur + 0.03);
          }
        };
        pulse();
        _ringbackInterval = setInterval(pulse, isIncoming ? 1700 : 2800);
      } catch (_) {}
    }

    function stopCallRingtone() {
      if (window.AndroidBridge?.stopIncomingCallRingtone) {
        try { window.AndroidBridge.stopIncomingCallRingtone(); } catch (_) {}
      }
      if (window.AndroidBridge?.stopOutgoingRingback) {
        try { window.AndroidBridge.stopOutgoingRingback(); } catch (_) {}
      }
      if (_ringAudioEl) {
        try { _ringAudioEl.pause(); _ringAudioEl.currentTime = 0; } catch (_) {}
        _ringAudioEl = null;
      }
      if (_ringbackInterval) {
        clearInterval(_ringbackInterval);
        _ringbackInterval = null;
      }
      if (_ringAudioCtx) {
        try { _ringAudioCtx.close().catch(() => {}); } catch (_) {}
        _ringAudioCtx = null;
      }
    }

    function formatCallTimer(sec) {
      const m = String(Math.floor(sec / 60)).padStart(2, "0");
      const s = String(sec % 60).padStart(2, "0");
      return `${m}:${s}`;
    }

    function updateCallControlButtonsUi() {
      const c = state.call;
      $("toggleMicCallBtn").classList.toggle("active-off", c.micMuted);
      $("toggleMicLabel").textContent = c.micMuted ? "Unmute" : "Mute";
      $("toggleCamWrap").classList.toggle("hidden", !c.isVideo);
      $("switchCamWrap").classList.toggle("hidden", !c.isVideo);
      $("toggleFitWrap")?.classList.toggle("hidden", !c.isVideo);
      $("toggleCamCallBtn").classList.toggle("active-off", c.camOff);
      $("toggleCamLabel").textContent = c.camOff ? "Cam Off" : "Camera";
      $("toggleSpeakerCallBtn").classList.toggle("active-off", !c.speakerOn);
    }

    function syncRemoteVideoStage() {
      const c = state.call;
      const remoteVideo = $("remoteCallVideo");
      const voiceStage = $("callVoiceStage");
      const waitHint = $("callVideoWaitHint");
      const fitLabel = $("toggleFitLabel");
      if (!remoteVideo || !voiceStage) return;
      if (!c?.active || !c.isVideo) {
        voiceStage.classList.remove("hidden");
        waitHint?.classList.add("hidden");
        remoteVideo.classList.remove("fit-contain");
        return;
      }
      const vw = Number(remoteVideo.videoWidth || 0);
      const vh = Number(remoteVideo.videoHeight || 0);
      const hasFrames = vw > 0 && vh > 0;
      voiceStage.classList.toggle("hidden", hasFrames);
      if (waitHint) {
        waitHint.classList.toggle("hidden", hasFrames || Boolean(c.incoming));
      }
      let useContain = false;
      if (c.fitModeOverride === "contain") {
        useContain = true;
      } else if (c.fitModeOverride === "cover") {
        useContain = false;
      } else if (hasFrames && vw > vh) {
        useContain = true;
      }
      remoteVideo.classList.toggle("fit-contain", useContain);
      if (fitLabel) fitLabel.textContent = useContain ? "Fill" : "Fit";
    }

    function showCallOverlay(mode, peerInfo, statusLabel, isVideo) {
      $("callPeerName").textContent = peerInfo.name || "WhatsChat User";
      $("callPeerSub").textContent = peerInfo.username ? `@${peerInfo.username}` : "";
      $("callTypeBadge").textContent = isVideo ? "HD Video Call" : "HD Voice Call";
      $("callStatusText").textContent = statusLabel || "Calling...";
      renderAvatarInto($("callPeerAvatar"), peerInfo.name || "C", peerInfo.photo || "");

      const isIncoming = mode === "incoming";
      const hasLocalCam = Boolean(isVideo && !state.call.camOff && state.call.localStream?.getVideoTracks?.().length);
      $("callMediaStage")?.classList.remove("pip-swapped");
      $("callIncomingActions").classList.toggle("hidden", !isIncoming);
      $("callActiveActions").classList.toggle("hidden", isIncoming);
      $("remoteCallVideo").classList.toggle("hidden", !isVideo);
      $("localCallVideo").classList.toggle("hidden", !isVideo || isIncoming || !hasLocalCam);
      $("toggleFitWrap")?.classList.toggle("hidden", !isVideo);

      syncRemoteVideoStage();

      $("floatingCallBanner").classList.add("hidden");
      $("callOverlay").classList.remove("hidden");
      updateCallControlButtonsUi();
    }

    function ensureActiveCallAudioPlaying() {
      const c = state.call;
      if (!c?.active) return;
      const audioEl = $("remoteCallAudio");
      const videoEl = $("remoteCallVideo");
      const vol = c.speakerOn ? 0.78 : 0.62;
      if (c.isVideo) {
        if (audioEl) {
          try {
            audioEl.muted = true;
            audioEl.pause?.();
          } catch (_) {}
        }
        if (videoEl) {
          try {
            videoEl.muted = false;
            videoEl.volume = vol;
            if (c.remoteStream && (c.remoteStream.getVideoTracks().length > 0 || c.remoteStream.getAudioTracks().length > 0)) {
              if (videoEl.srcObject !== c.remoteStream) {
                videoEl.srcObject = c.remoteStream;
              }
              videoEl.play?.().catch(() => {});
            }
          } catch (_) {}
        }
      } else {
        if (videoEl) {
          try { videoEl.muted = true; } catch (_) {}
        }
        if (audioEl) {
          try {
            audioEl.muted = false;
            audioEl.volume = vol;
            if (c.remoteAudioStream && c.remoteAudioStream.getAudioTracks().length > 0) {
              if (audioEl.srcObject !== c.remoteAudioStream) {
                audioEl.srcObject = c.remoteAudioStream;
              }
              audioEl.play?.().catch(() => {});
            }
          } catch (_) {}
        }
      }
    }

    async function ensureLocalAudioSenderLive() {
      const c = state.call;
      if (!c?.active || c.incoming || !c.pc) return;
      const desiredEnabled = !c.micMuted;
      const curTracks = c.localStream ? c.localStream.getAudioTracks() : [];
      curTracks.forEach((t) => {
        if (t.enabled !== desiredEnabled) t.enabled = desiredEnabled;
      });
      c.pc.getSenders().forEach((s) => {
        if (s.track && s.track.kind === "audio" && s.track.enabled !== desiredEnabled) {
          s.track.enabled = desiredEnabled;
        }
      });
      if (!curTracks.some((t) => t.readyState === "live")) {
        try {
          const fresh = await acquireCleanMicStream();
          const freshTrack = fresh.getAudioTracks()[0];
          if (!freshTrack || !state.call.active || !state.call.pc) {
            fresh.getTracks().forEach((t) => t.stop());
            return;
          }
          freshTrack.enabled = !state.call.micMuted;
          const sender = state.call.pc.getSenders().find((s) => s.track && s.track.kind === "audio");
          if (sender) {
            await sender.replaceTrack(freshTrack);
          } else {
            state.call.pc.addTrack(freshTrack, state.call.localStream || fresh);
          }
          if (state.call.localStream) {
            curTracks.forEach((old) => {
              try { old.stop(); } catch (_) {}
              try { state.call.localStream.removeTrack(old); } catch (_) {}
            });
            state.call.localStream.addTrack(freshTrack);
          } else {
            state.call.localStream = fresh;
          }
        } catch (_) {}
      }
    }

    function cleanupCallResourcesSync() {
      const c = state.call;
      stopCallRingtone();
      try { window.AndroidBridge?.setCallAudioRouting?.(false, false); } catch (_) {}
      if (c.ringTimer) { clearTimeout(c.ringTimer); c.ringTimer = null; }
      if (c.aliveTimer) { clearInterval(c.aliveTimer); c.aliveTimer = null; }
      if (c.durationTimer) { clearInterval(c.durationTimer); c.durationTimer = null; }
      if (c.iceRestartTimer) { clearTimeout(c.iceRestartTimer); c.iceRestartTimer = null; }
      if (c.audioHealthTimer) { clearTimeout(c.audioHealthTimer); c.audioHealthTimer = null; }
      if (typeof c.callUnsub === "function") { try { c.callUnsub(); } catch (_) {} c.callUnsub = null; }
      if (typeof c.candUnsub === "function") { try { c.candUnsub(); } catch (_) {} c.candUnsub = null; }
      if (c.pc) {
        try {
          c.pc.ontrack = null;
          c.pc.onicecandidate = null;
          c.pc.onconnectionstatechange = null;
          c.pc.oniceconnectionstatechange = null;
          c.pc.close();
        } catch (_) {}
        c.pc = null;
      }
      if (c.localStream) {
        try { c.localStream.getTracks().forEach((t) => t.stop()); } catch (_) {}
        c.localStream = null;
      }
      if (c.remoteStream) {
        try { c.remoteStream.getTracks().forEach((t) => t.stop()); } catch (_) {}
        c.remoteStream = null;
      }
      if (c.remoteAudioStream) {
        try { c.remoteAudioStream.getTracks().forEach((t) => t.stop()); } catch (_) {}
        c.remoteAudioStream = null;
      }
      try { $("remoteCallAudio").srcObject = null; } catch (_) {}
      const rv = $("remoteCallVideo");
      if (rv) {
        rv.onloadedmetadata = null;
        rv.onresize = null;
        rv.onplaying = null;
        rv.classList.remove("fit-contain");
        try { rv.srcObject = null; } catch (_) {}
      }
      const lv = $("localCallVideo");
      if (lv) {
        try { lv.pause?.(); lv.srcObject = null; } catch (_) {}
      }
      $("callMediaStage")?.classList.remove("pip-swapped");
      $("callVideoWaitHint")?.classList.add("hidden");
      $("toggleFitWrap")?.classList.add("hidden");
      $("callOverlay").classList.add("hidden");
      $("floatingCallBanner").classList.add("hidden");

      state.call = {
        active: false, incoming: false, callId: null, peerUid: null,
        peerName: "", peerUsername: "", peerPhoto: "", isVideo: false,
        role: null, pc: null, localStream: null, remoteStream: null, remoteAudioStream: null,
        micMuted: false, camOff: false, facingMode: "user", speakerOn: false, fitModeOverride: null,
        callUnsub: null, candUnsub: null, ringTimer: null, aliveTimer: null,
        durationTimer: null, iceRestartTimer: null, audioHealthTimer: null,
        connectedAt: 0, handledCands: new Set(), queuedRemoteCands: [], peerOfflineAtStart: false
      };
    }

    async function writeCallLogsPair(callSnapshot, callerStatus, calleeStatus, durationSec = 0) {
      if (!firebaseReady || !db || !state.user || !callSnapshot?.callId || !callSnapshot?.peerUid) return;
      const myUid = state.user.uid;
      const now = Date.now();
      const myLog = {
        callId: callSnapshot.callId,
        peerUid: callSnapshot.peerUid,
        peerName: callSnapshot.peerName || "WhatsChat User",
        peerUsername: callSnapshot.peerUsername || "user",
        peerPhoto: callSnapshot.peerPhoto || "",
        isVideo: Boolean(callSnapshot.isVideo),
        direction: callSnapshot.role === "caller" ? "outgoing" : "incoming",
        status: callerStatus,
        createdAt: now,
        durationSec
      };
      const updates = { [`callLogs/${myUid}/${callSnapshot.callId}`]: myLog };
      if (calleeStatus) {
        updates[`callLogs/${callSnapshot.peerUid}/${callSnapshot.callId}`] = {
          callId: callSnapshot.callId,
          peerUid: myUid,
          peerName: state.profile?.displayName || "Caller",
          peerUsername: state.profile?.username || "user",
          peerPhoto: state.profile?.photoURL || "",
          isVideo: Boolean(callSnapshot.isVideo),
          direction: callSnapshot.role === "caller" ? "incoming" : "outgoing",
          status: calleeStatus,
          createdAt: now,
          durationSec
        };
      }
      await update(ref(db), updates).catch(() => {});
    }

    async function endActiveCall(reason = "ended") {
      const snap = {
        callId: state.call.callId,
        peerUid: state.call.peerUid,
        peerName: state.call.peerName,
        peerUsername: state.call.peerUsername,
        peerPhoto: state.call.peerPhoto,
        isVideo: state.call.isVideo,
        role: state.call.role,
        connectedAt: state.call.connectedAt
      };
      if (snap.callId) state.dismissedCallIds.add(snap.callId);
      cleanupCallResourcesSync();

      if (!snap.callId || !firebaseReady || !db || !state.user) return;
      const myUid = state.user.uid;
      const durSec = snap.connectedAt > 0 ? Math.max(1, Math.round((Date.now() - snap.connectedAt) / 1000)) : 0;
      try {
        if (snap.role === "caller") {
          const curInc = await get(ref(db, `incomingCalls/${snap.peerUid}`)).catch(() => null);
          if (curInc?.exists() && curInc.val()?.callId === snap.callId) {
            await remove(ref(db, `incomingCalls/${snap.peerUid}`)).catch(() => {});
          }
          await update(ref(db, `calls/${snap.callId}`), {
            status: reason === "unanswered" ? "missed" : "ended",
            endedAt: Date.now()
          }).catch(() => {});
          if (snap.connectedAt > 0) {
            await writeCallLogsPair(snap, "completed", "completed", durSec);
          } else if (reason !== "declined") {
            await writeCallLogsPair(snap, "unanswered", "missed", 0);
          }
        } else if (snap.role === "callee") {
          await update(ref(db, `calls/${snap.callId}`), {
            status: "ended",
            endedAt: Date.now()
          }).catch(() => {});
          if (snap.connectedAt > 0) {
            await writeCallLogsPair(snap, "completed", "completed", durSec);
          }
        }
      } catch (_) {}
    }

    async function acquireCallMediaStream(isVideo, facingMode = "user") {
      if (!navigator.mediaDevices?.getUserMedia) {
        throw new Error("Microphone/camera access requires HTTPS or the Android app.");
      }
      let stream = null;
      let noLocalCam = false;
      const isDesktop = !/Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent || "");
      const videoConstraints = isDesktop
        ? { width: { ideal: 1280 }, height: { ideal: 720 }, frameRate: { ideal: 24, max: 30 } }
        : { facingMode: { ideal: facingMode }, width: { ideal: 720 }, height: { ideal: 960 }, frameRate: { ideal: 24, max: 30 } };

      if (isVideo) {
        try {
          stream = await navigator.mediaDevices.getUserMedia({
            audio: CALL_AUDIO_PRIMARY,
            video: videoConstraints
          });
        } catch (err) {
          try {
            stream = await navigator.mediaDevices.getUserMedia({
              audio: CALL_AUDIO_FALLBACK,
              video: true
            });
          } catch (_) {
            // Camera missing, busy on laptop, or denied — fall back cleanly to audio+recvonly video
            stream = await acquireCleanMicStream();
            noLocalCam = true;
          }
        }
      } else {
        stream = await acquireCleanMicStream();
      }
      const audioTracks = stream.getAudioTracks();
      if (!audioTracks.length) {
        stream.getTracks().forEach((t) => t.stop());
        throw new Error("Microphone track could not be started.");
      }
      audioTracks.forEach((t) => { t.enabled = true; });
      if (noLocalCam) stream.__noLocalCamera = true;
      return stream;
    }

    async function flushQueuedRemoteCands(pc) {
      const q = state.call?.queuedRemoteCands;
      if (!pc || !pc.remoteDescription || !pc.remoteDescription.type || !Array.isArray(q) || !q.length) return;
      const items = q.splice(0, q.length);
      for (const cand of items) {
        await pc.addIceCandidate(new RTCIceCandidate(cand)).catch(() => {});
      }
    }

    function wirePeerConnectionCommon(pc, callId, myRole, remoteVideoEl) {
      const remoteStream = new MediaStream();
      const remoteAudioStream = new MediaStream();
      state.call.remoteStream = remoteStream;
      state.call.remoteAudioStream = remoteAudioStream;

      const remoteAudioEl = $("remoteCallAudio");
      const vol = state.call.speakerOn ? 0.78 : 0.62;
      remoteVideoEl.onloadedmetadata = () => syncRemoteVideoStage();
      remoteVideoEl.onresize = () => syncRemoteVideoStage();
      remoteVideoEl.onplaying = () => syncRemoteVideoStage();

      if (state.call.isVideo) {
        remoteVideoEl.muted = false;
        remoteVideoEl.volume = vol;
        remoteVideoEl.srcObject = remoteStream;
        if (remoteAudioEl) {
          remoteAudioEl.muted = true;
          remoteAudioEl.srcObject = null;
        }
      } else {
        remoteVideoEl.muted = true;
        remoteVideoEl.srcObject = remoteStream;
        if (remoteAudioEl) {
          remoteAudioEl.muted = false;
          remoteAudioEl.volume = vol;
          remoteAudioEl.srcObject = remoteAudioStream;
        }
      }

      pc.ontrack = (ev) => {
        const tracks = ev.streams?.[0]?.getTracks?.()?.length ? ev.streams[0].getTracks() : (ev.track ? [ev.track] : []);
        let addedAudio = false;
        let addedVideo = false;
        tracks.forEach((t) => {
          if (!t) return;
          try { t.enabled = true; } catch (_) {}
          if (t.kind === "audio") {
            if (!remoteAudioStream.getTracks().some((rt) => rt.id === t.id)) {
              remoteAudioStream.addTrack(t);
              addedAudio = true;
            }
            if (!remoteStream.getTracks().some((rt) => rt.id === t.id)) {
              remoteStream.addTrack(t);
              addedAudio = true;
            }
            t.onunmute = () => ensureActiveCallAudioPlaying();
          } else if (t.kind === "video") {
            if (!remoteStream.getTracks().some((rt) => rt.id === t.id)) {
              remoteStream.addTrack(t);
              addedVideo = true;
            }
            t.onunmute = () => syncRemoteVideoStage();
          }
        });
        const curVol = state.call.speakerOn ? 0.78 : 0.62;
        if (state.call.isVideo) {
          if (remoteAudioEl) {
            remoteAudioEl.muted = true;
            remoteAudioEl.pause?.();
          }
          if (addedVideo) {
            remoteVideoEl.classList.remove("hidden");
          }
          if (addedAudio || addedVideo) {
            remoteVideoEl.muted = false;
            remoteVideoEl.volume = curVol;
            if (remoteVideoEl.srcObject !== remoteStream) remoteVideoEl.srcObject = remoteStream;
            remoteVideoEl.play?.().catch(() => {});
            syncRemoteVideoStage();
          }
        } else {
          remoteVideoEl.muted = true;
          if (addedAudio && remoteAudioEl) {
            remoteAudioEl.muted = false;
            remoteAudioEl.volume = curVol;
            remoteAudioEl.srcObject = null;
            remoteAudioEl.srcObject = remoteAudioStream;
            remoteAudioEl.play?.().catch(() => {});
          }
        }
      };

      const candTarget = myRole === "caller" ? "callerCandidates" : "calleeCandidates";
      const candPeer = myRole === "caller" ? "calleeCandidates" : "callerCandidates";
      pc.onicecandidate = (ev) => {
        if (ev.candidate && state.call.active && state.call.callId === callId) {
          push(ref(db, `calls/${callId}/${candTarget}`), ev.candidate.toJSON()).catch(() => {});
        }
      };

      state.call.candUnsub = onValue(ref(db, `calls/${callId}/${candPeer}`), (snap) => {
        if (!snap.exists() || !state.call.pc || state.call.callId !== callId) return;
        Object.entries(snap.val() || {}).forEach(([k, cand]) => {
          if (state.call.handledCands.has(k) || !cand) return;
          state.call.handledCands.add(k);
          if (state.call.pc.remoteDescription && state.call.pc.remoteDescription.type) {
            state.call.pc.addIceCandidate(new RTCIceCandidate(cand)).catch(() => {});
          } else {
            if (!Array.isArray(state.call.queuedRemoteCands)) state.call.queuedRemoteCands = [];
            state.call.queuedRemoteCands.push(cand);
          }
        });
      });

      const handlePeerConnected = () => {
        if (!state.call.active || state.call.callId !== callId) return;
        stopCallRingtone();
        try { window.AndroidBridge?.setCallAudioRouting?.(true, Boolean(state.call.speakerOn)); } catch (_) {}
        ensureActiveCallAudioPlaying();
        ensureLocalAudioSenderLive();
        if (!state.call.connectedAt) {
          state.call.connectedAt = Date.now();
          clearTimeout(state.call.ringTimer);
          $("callStatusText").textContent = "00:00";
          state.call.durationTimer = setInterval(() => {
            if (!state.call.active || !state.call.connectedAt) return;
            const elapsed = Math.floor((Date.now() - state.call.connectedAt) / 1000);
            const txt = formatCallTimer(elapsed);
            $("callStatusText").textContent = txt;
            $("floatingCallText").textContent = `${state.call.peerName} · ${txt}`;
          }, 1000);
          state.call.audioHealthTimer = setTimeout(() => {
            if (!state.call.active || state.call.callId !== callId) return;
            ensureActiveCallAudioPlaying();
            ensureLocalAudioSenderLive();
          }, 1200);
        }
      };

      pc.onconnectionstatechange = () => {
        if (!state.call.active || state.call.callId !== callId) return;
        const st = pc.connectionState;
        if (st === "connected") {
          if (state.call.iceRestartTimer) { clearTimeout(state.call.iceRestartTimer); state.call.iceRestartTimer = null; }
          handlePeerConnected();
        } else if (st === "failed" || st === "closed") {
          showToast("Call connection lost.");
          endActiveCall("ended");
        }
      };

      pc.oniceconnectionstatechange = () => {
        if (!state.call.active || state.call.callId !== callId) return;
        const ist = pc.iceConnectionState;
        if (ist === "connected" || ist === "completed") {
          if (state.call.iceRestartTimer) { clearTimeout(state.call.iceRestartTimer); state.call.iceRestartTimer = null; }
          handlePeerConnected();
        } else if (ist === "disconnected") {
          if (!state.call.iceRestartTimer) {
            state.call.iceRestartTimer = setTimeout(() => {
              state.call.iceRestartTimer = null;
              if (state.call.active && state.call.callId === callId && pc.iceConnectionState === "disconnected") {
                try { pc.restartIce?.(); } catch (_) {}
              }
            }, 2500);
          }
        } else if (ist === "failed") {
          showToast("Call connection lost.");
          endActiveCall("ended");
        }
      };
    }

    async function initiateCallWithPeer(peerUid, isVideo = false) {
      if (!state.user || !peerUid || peerUid === state.user.uid) return;
      if (!firebaseReady || !db || !navigator.onLine) {
        return showToast("Connect to internet to place a call.");
      }
      if (state.blockedUsers[peerUid]) {
        return showToast("Unblock this contact first to call.");
      }
      if (state.call.active) {
        $("callOverlay").classList.remove("hidden");
        return showToast("You are already on a call.");
      }

      const peer = state.usersCache[peerUid] || await ensureUserCached(peerUid) || { displayName: "Contact", username: "user", photoURL: "" };
      watchPresence(peerUid);
      let livePres = null;
      try {
        const idTok = await auth?.currentUser?.getIdToken?.().catch(() => "");
        const authQ = idTok ? `auth=${encodeURIComponent(idTok)}&` : "";
        const restResp = await fetch(`${firebaseConfig.databaseURL}/presence/${encodeURIComponent(peerUid)}.json?${authQ}t=${Date.now()}`, { cache: "no-store" });
        const dateHdr = restResp.headers.get("Date");
        if (dateHdr) {
          const parsedSrv = Date.parse(dateHdr);
          if (!Number.isNaN(parsedSrv)) firebaseServerOffsetMs = parsedSrv - Date.now();
        }
        if (restResp.ok) {
          livePres = await restResp.json();
        }
      } catch (_) {}
      if (livePres && typeof livePres === "object") {
        state.presenceCache[peerUid] = livePres;
      } else {
        const presSnap = await get(ref(db, `presence/${peerUid}`)).catch(() => null);
        if (presSnap?.exists()) {
          state.presenceCache[peerUid] = presSnap.val();
        } else if (presSnap) {
          state.presenceCache[peerUid] = { online: false, lastSeen: 0 };
        }
      }
      const pres = state.presenceCache[peerUid];
      const peerOnline = isPeerStrictlyOnline(pres);
      if (!peerOnline) {
        const peerName = peer.displayName || peer.username || "This contact";
        const lastSeenTxt = pres?.lastSeen ? `Last seen: ${formatLastSeen(pres.lastSeen)}` : "Currently offline";
        const body = openModal(isVideo ? "Video Call Unavailable" : "Voice Call Unavailable", `
          <div style="text-align:center; padding:8px 4px 4px;">
            <div style="width:62px; height:62px; border-radius:50%; margin:0 auto 12px; background:rgba(234,0,56,0.10); color:var(--danger); display:grid; place-items:center;">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.68 13.31a16 16 0 0 0 3.41 2.6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91"/><line x1="23" y1="1" x2="1" y2="23"/></svg>
            </div>
            <div style="font-weight:700; font-size:1.05rem; margin-bottom:4px;">${escapeHtml(peerName)}</div>
            <div style="font-size:0.78rem; color:var(--text-muted); margin-bottom:12px;">${escapeHtml(lastSeenTxt)}</div>
            <p style="margin:0 0 18px; font-size:0.9rem; line-height:1.45; color:var(--text-secondary);">
              <strong>${escapeHtml(peerName)}</strong> is currently offline. You can only ${isVideo ? "video" : "voice"} call when they are online.
            </p>
            <button type="button" id="offlineCallOkBtn" class="btn-primary" style="width:100%;">OK</button>
          </div>
        `);
        const okBtn = body.querySelector("#offlineCallOkBtn");
        if (okBtn) okBtn.onclick = () => closeModal();
        return;
      }

      let localStream = null;
      try {
        localStream = await acquireCallMediaStream(isVideo, "user");
      } catch (err) {
        return showToast(err?.message || "Microphone/camera permission denied.");
      }

      const myUid = state.user.uid;
      const callRef = push(ref(db, "calls"));
      const callId = callRef.key;
      const now = serverNow();
      const pc = new RTCPeerConnection(RTC_ICE_CONFIG);

      const hasLocalCam = Boolean(isVideo && localStream.getVideoTracks().length > 0);
      state.call = {
        active: true, incoming: false, callId, peerUid,
        peerName: peer.displayName || peer.username || "Contact",
        peerUsername: peer.username || "user",
        peerPhoto: peer.photoURL || "",
        isVideo, role: "caller", pc, localStream, remoteStream: null,
        micMuted: false, camOff: !hasLocalCam, facingMode: "user", speakerOn: Boolean(isVideo), fitModeOverride: null,
        callUnsub: null, candUnsub: null, ringTimer: null, aliveTimer: null,
        durationTimer: null, connectedAt: 0, handledCands: new Set(), queuedRemoteCands: [], peerOfflineAtStart: !peerOnline
      };

      localStream.getTracks().forEach((track) => pc.addTrack(track, localStream));
      if (isVideo && !hasLocalCam) {
        try { pc.addTransceiver("video", { direction: "recvonly" }); } catch (_) {}
      }
      if (isVideo && hasLocalCam) {
        const lv = $("localCallVideo");
        lv.muted = true;
        lv.defaultMuted = true;
        lv.volume = 0;
        lv.srcObject = localStream;
        lv.play?.().catch(() => {});
      } else if (localStream.__noLocalCamera) {
        showToast("Camera unavailable — receiving video");
      }
      wirePeerConnectionCommon(pc, callId, "caller", $("remoteCallVideo"));
      showCallOverlay("outgoing", { name: state.call.peerName, username: state.call.peerUsername, photo: state.call.peerPhoto }, peerOnline ? "Ringing..." : "Calling...", isVideo);
      startCallRingtone(false, callId);

      try {
        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        const callDoc = {
          callId, callerUid: myUid, calleeUid: peerUid, isVideo: Boolean(isVideo),
          status: peerOnline ? "ringing" : "calling",
          peerOffline: !peerOnline,
          createdAt: now, callerAliveAt: now,
          offer: { type: offer.type, sdp: offer.sdp }
        };
        const incomingDoc = {
          callId, callerUid: myUid,
          callerName: state.profile?.displayName || "WhatsChat User",
          callerUsername: state.profile?.username || "user",
          callerPhoto: state.profile?.photoURL || "",
          isVideo: Boolean(isVideo),
          peerOffline: !peerOnline,
          createdAt: now
        };
        await set(callRef, callDoc);
        await set(ref(db, `incomingCalls/${peerUid}`), incomingDoc);
        onDisconnect(ref(db, `calls/${callId}/status`)).set("ended").catch(() => {});
        onDisconnect(ref(db, `incomingCalls/${peerUid}`)).remove().catch(() => {});
      } catch (err) {
        cleanupCallResourcesSync();
        return showToast("Could not start call: " + (err.message || "Error"));
      }

      state.call.aliveTimer = setInterval(() => {
        if (!state.call.active || state.call.callId !== callId) return;
        update(ref(db, `calls/${callId}`), { callerAliveAt: serverNow() }).catch(() => {});
      }, 4000);

      state.call.ringTimer = setTimeout(() => {
        if (state.call.active && state.call.callId === callId && !state.call.connectedAt) {
          showToast("No answer.");
          endActiveCall("unanswered");
        }
      }, 55000);

      let answerApplied = false;
      let answeringExtended = false;
      state.call.callUnsub = onValue(ref(db, `calls/${callId}`), async (snap) => {
        if (!state.call.active || state.call.callId !== callId) return;
        if (!snap.exists()) {
          cleanupCallResourcesSync();
          return;
        }
        const c = snap.val() || {};
        if (c.status === "ringing" && !state.call.connectedAt && !answerApplied && !answeringExtended) {
          $("callStatusText").textContent = "Ringing...";
        } else if (c.status === "answering" && !state.call.connectedAt && !answerApplied) {
          stopCallRingtone();
          try { window.AndroidBridge?.setCallAudioRouting?.(true, Boolean(state.call.speakerOn)); } catch (_) {}
          ensureLocalAudioSenderLive();
          $("callStatusText").textContent = "Connecting...";
          if (!answeringExtended) {
            answeringExtended = true;
            clearTimeout(state.call.ringTimer);
            state.call.ringTimer = setTimeout(() => {
              if (state.call.active && state.call.callId === callId && !state.call.connectedAt) {
                showToast("Connection timed out.");
                endActiveCall("unanswered");
              }
            }, 28000);
          }
        }
        if (c.answer && !answerApplied && state.call.pc) {
          answerApplied = true;
          stopCallRingtone();
          try { window.AndroidBridge?.setCallAudioRouting?.(true, Boolean(state.call.speakerOn)); } catch (_) {}
          ensureLocalAudioSenderLive();
          $("callStatusText").textContent = "Connecting...";
          try {
            await state.call.pc.setRemoteDescription(new RTCSessionDescription(c.answer));
            await flushQueuedRemoteCands(state.call.pc);
            await update(ref(db, `calls/${callId}`), { status: "connected" }).catch(() => {});
          } catch (_) {
            endActiveCall("ended");
          }
        }
        if (c.status === "declined") {
          showToast("Call declined.");
          await writeCallLogsPair(state.call, "declined", null, 0);
          endActiveCall("declined");
        } else if (c.status === "ended" || c.status === "missed") {
          endActiveCall("ended");
        }
      });
    }

    let incomingCallListenerAttached = false;
    function startIncomingCallListener() {
      if (incomingCallListenerAttached || !firebaseReady || !db || !state.user?.uid) return;
      incomingCallListenerAttached = true;
      const myUid = state.user.uid;

      onValue(ref(db, `incomingCalls/${myUid}`), async (snap) => {
        if (!snap.exists()) {
          if (state.call.active && state.call.incoming && !state.call.connectedAt) {
            cleanupCallResourcesSync();
          }
          return;
        }
        const inc = snap.val() || {};
        const callId = String(inc.callId || "").trim();
        if (!callId || !inc.callerUid || inc.callerUid === myUid) return;
        if (state.dismissedCallIds.has(callId)) return;
        if (state.call.active) return;

        const now = serverNow();
        if (inc.createdAt && (now - Number(inc.createdAt)) > 70000) {
          remove(ref(db, `incomingCalls/${myUid}`)).catch(() => {});
          return;
        }

        if (document.hidden || window.__androidForeground === false) {
          return;
        }
        if (Number(inc.createdAt || 0) > 0 && Number(inc.createdAt || 0) < (PAGE_BOOT_TS + firebaseServerOffsetMs - 4000)) {
          remove(ref(db, `incomingCalls/${myUid}`)).catch(() => {});
          return;
        }

        const cSnap = await get(ref(db, `calls/${callId}`)).catch(() => null);
        const c = cSnap?.exists() ? cSnap.val() : null;
        const aliveAt = Number(c?.callerAliveAt || c?.createdAt || 0);
        if (!c || (c.status !== "calling" && c.status !== "ringing") || (aliveAt > 0 && (serverNow() - aliveAt) > 36000)) {
          remove(ref(db, `incomingCalls/${myUid}`)).catch(() => {});
          return;
        }

        // Acknowledge device ringing if still "calling"
        if (c.status === "calling") {
          update(ref(db, `calls/${callId}`), { status: "ringing" }).catch(() => {});
        }

        showIncomingCallPrompt(inc, c);
      });
    }

    function showIncomingCallPrompt(inc, callData) {
      if (state.call.active) return;
      const callId = inc.callId;
      state.call = {
        active: true, incoming: true, callId, peerUid: inc.callerUid,
        peerName: inc.callerName || "WhatsChat Caller",
        peerUsername: inc.callerUsername || "user",
        peerPhoto: inc.callerPhoto || "",
        isVideo: Boolean(inc.isVideo),
        role: "callee", pc: null, localStream: null, remoteStream: null,
        micMuted: false, camOff: false, facingMode: "user", speakerOn: Boolean(inc.isVideo), fitModeOverride: null,
        callUnsub: null, candUnsub: null, ringTimer: null, aliveTimer: null,
        durationTimer: null, connectedAt: 0, handledCands: new Set(), queuedRemoteCands: [],
        pendingOffer: callData?.offer || null
      };

      showCallOverlay("incoming", {
        name: state.call.peerName,
        username: state.call.peerUsername,
        photo: state.call.peerPhoto
      }, inc.isVideo ? "Incoming Video Call..." : "Incoming Voice Call...", Boolean(inc.isVideo));
      startCallRingtone(true, callId);

      state.call.callUnsub = onValue(ref(db, `calls/${callId}`), (snap) => {
        if (!state.call.active || state.call.callId !== callId) return;
        if (!snap.exists()) {
          cleanupCallResourcesSync();
          return;
        }
        const c = snap.val() || {};
        if (c.status === "ended" || c.status === "missed" || c.status === "declined") {
          state.dismissedCallIds.add(callId);
          cleanupCallResourcesSync();
        }
      });
    }

    async function showIncomingCallById(callId) {
      if (!callId || !state.user || !firebaseReady || !db) return;
      if (state.call.active) return;
      const cSnap = await get(ref(db, `calls/${callId}`)).catch(() => null);
      if (!cSnap?.exists()) return;
      const c = cSnap.val() || {};
      if (c.status !== "calling" && c.status !== "ringing") return;
      const peer = await ensureUserCached(c.callerUid) || { displayName: "Caller", username: "user", photoURL: "" };
      showIncomingCallPrompt({
        callId,
        callerUid: c.callerUid,
        callerName: peer.displayName || "Caller",
        callerUsername: peer.username || "user",
        callerPhoto: peer.photoURL || "",
        isVideo: Boolean(c.isVideo)
      }, c);
    }

    async function acceptIncomingCall() {
      const cState = state.call;
      if (!cState.active || !cState.incoming || !cState.callId) return;
      const callId = cState.callId;
      const myUid = state.user.uid;
      stopCallRingtone();
      try { window.AndroidBridge?.setCallAudioRouting?.(true, Boolean(cState.speakerOn)); } catch (_) {}

      // Signal answering immediately so caller waits & background service doesn't show false missed call
      await update(ref(db, `calls/${callId}`), { status: "answering" }).catch(() => {});

      let callData = cState.pendingOffer ? { offer: cState.pendingOffer } : null;
      if (!callData?.offer) {
        const snap = await get(ref(db, `calls/${callId}`)).catch(() => null);
        if (!snap?.exists()) {
          showToast("Call ended.");
          cleanupCallResourcesSync();
          return;
        }
        callData = snap.val();
      }
      if (!callData?.offer) {
        showToast("Call offer unavailable.");
        cleanupCallResourcesSync();
        return;
      }

      let localStream = null;
      try {
        localStream = await acquireCallMediaStream(Boolean(cState.isVideo), "user");
      } catch (err) {
        showToast(err?.message || "Microphone/camera permission denied.");
        declineIncomingCall();
        return;
      }

      if (!state.call.active || state.call.callId !== callId) {
        localStream.getTracks().forEach((t) => t.stop());
        return;
      }

      const pc = new RTCPeerConnection(RTC_ICE_CONFIG);
      const hasLocalCam = Boolean(cState.isVideo && localStream.getVideoTracks().length > 0);
      state.call.incoming = false;
      state.call.pc = pc;
      state.call.localStream = localStream;
      state.call.camOff = !hasLocalCam;
      localStream.getTracks().forEach((track) => pc.addTrack(track, localStream));
      if (state.call.isVideo && hasLocalCam) {
        const lv = $("localCallVideo");
        lv.muted = true;
        lv.defaultMuted = true;
        lv.volume = 0;
        lv.srcObject = localStream;
        lv.play?.().catch(() => {});
      } else if (localStream.__noLocalCamera) {
        showToast("Camera unavailable — receiving video");
      }
      wirePeerConnectionCommon(pc, callId, "callee", $("remoteCallVideo"));
      showCallOverlay("connected", {
        name: state.call.peerName,
        username: state.call.peerUsername,
        photo: state.call.peerPhoto
      }, "Connecting...", Boolean(state.call.isVideo));

      try {
        await remove(ref(db, `incomingCalls/${myUid}`)).catch(() => {});
        await pc.setRemoteDescription(new RTCSessionDescription(callData.offer));
        if (state.call.isVideo && !hasLocalCam) {
          try {
            pc.getTransceivers().forEach((t) => {
              if (t.receiver?.track?.kind === "video") t.direction = "recvonly";
            });
          } catch (_) {}
        }
        await flushQueuedRemoteCands(pc);
        const answer = await pc.createAnswer();
        await pc.setLocalDescription(answer);
        await update(ref(db, `calls/${callId}`), {
          status: "connected",
          connectedAt: Date.now(),
          answer: { type: answer.type, sdp: answer.sdp }
        });
        onDisconnect(ref(db, `calls/${callId}/status`)).set("ended").catch(() => {});
      } catch (err) {
        showToast("Could not connect call.");
        endActiveCall("ended");
      }
    }

    async function acceptIncomingCallById(callId) {
      if (!callId || !state.user || !firebaseReady || !db) return;
      if (state.call.active && state.call.callId === callId && state.call.incoming) {
        return acceptIncomingCall();
      }
      if (state.call.active) return;
      const cSnap = await get(ref(db, `calls/${callId}`)).catch(() => null);
      if (!cSnap?.exists()) {
        showToast("Call has already ended.");
        return;
      }
      const c = cSnap.val() || {};
      if (c.status === "ended" || c.status === "missed" || c.status === "declined") {
        showToast("Call has already ended.");
        return;
      }
      const peer = await ensureUserCached(c.callerUid) || { displayName: "Caller", username: "user", photoURL: "" };
      state.call = {
        active: true, incoming: true, callId, peerUid: c.callerUid,
        peerName: peer.displayName || "Caller",
        peerUsername: peer.username || "user",
        peerPhoto: peer.photoURL || "",
        isVideo: Boolean(c.isVideo),
        role: "callee", pc: null, localStream: null, remoteStream: null,
        micMuted: false, camOff: false, facingMode: "user", speakerOn: Boolean(c.isVideo), fitModeOverride: null,
        callUnsub: null, candUnsub: null, ringTimer: null, aliveTimer: null,
        durationTimer: null, connectedAt: 0, handledCands: new Set(), queuedRemoteCands: [],
        pendingOffer: c.offer || null
      };
      await acceptIncomingCall();
    }

    function declineIncomingCall() {
      const snap = {
        callId: state.call.callId,
        peerUid: state.call.peerUid,
        peerName: state.call.peerName,
        peerUsername: state.call.peerUsername,
        peerPhoto: state.call.peerPhoto,
        isVideo: state.call.isVideo,
        role: "callee"
      };
      if (snap.callId) {
        state.dismissedCallIds.add(snap.callId);
        try { window.AndroidBridge?.markCallDismissed?.(snap.callId); } catch (_) {}
      }
      // Synchronous instant UI dismissal — can NEVER freeze
      cleanupCallResourcesSync();

      if (snap.callId && firebaseReady && db && state.user) {
        const myUid = state.user.uid;
        update(ref(db, `calls/${snap.callId}`), { status: "declined", endedAt: Date.now() }).catch(() => {});
        remove(ref(db, `incomingCalls/${myUid}`)).catch(() => {});
        writeCallLogsPair(snap, "declined", null, 0);
      }
    }

    async function handleAndroidCallAction(jsonStr) {
      let info = null;
      try { info = typeof jsonStr === "string" ? JSON.parse(jsonStr) : jsonStr; } catch (_) { return; }
      if (!info || !state.user) return;
      if (info.peerUid) {
        ensureOrStartDirectChatWith(info.peerUid).catch(() => {});
      }
      if (info.acceptCallId) {
        await acceptIncomingCallById(info.acceptCallId);
      } else if (info.showCallId) {
        await showIncomingCallById(info.showCallId);
      }
    }

    $("acceptCallBtn").addEventListener("click", () => acceptIncomingCall());
    $("declineCallBtn").addEventListener("click", () => declineIncomingCall());
    $("endCallBtn").addEventListener("click", () => endActiveCall("ended"));
    $("floatingCallEndBtn").addEventListener("click", () => endActiveCall("ended"));
    $("floatingCallReturnBtn").addEventListener("click", () => {
      if (!state.call.active) return;
      $("floatingCallBanner").classList.add("hidden");
      $("callOverlay").classList.remove("hidden");
    });
    $("inCallChatBtn").addEventListener("click", () => {
      if (!state.call.active) return;
      $("callOverlay").classList.add("hidden");
      $("floatingCallText").textContent = state.call.connectedAt
        ? `${state.call.peerName} · ${formatCallTimer(Math.floor((Date.now() - state.call.connectedAt) / 1000))}`
        : `${state.call.peerName} · Calling`;
      $("floatingCallBanner").classList.remove("hidden");
      if (state.call.peerUid) {
        ensureOrStartDirectChatWith(state.call.peerUid);
      }
    });

    $("callOverlay").addEventListener("pointerdown", () => {
      if (state.call.active && !state.call.incoming) ensureActiveCallAudioPlaying();
    });

    $("toggleMicCallBtn").addEventListener("click", () => {
      if (!state.call.active || !state.call.localStream) return;
      state.call.micMuted = !state.call.micMuted;
      const enabled = !state.call.micMuted;
      state.call.localStream.getAudioTracks().forEach((t) => { t.enabled = enabled; });
      state.call.pc?.getSenders?.().forEach((s) => {
        if (s.track && s.track.kind === "audio") s.track.enabled = enabled;
      });
      updateCallControlButtonsUi();
    });

    $("toggleCamCallBtn").addEventListener("click", () => {
      if (!state.call.active || !state.call.localStream) return;
      state.call.camOff = !state.call.camOff;
      state.call.localStream.getVideoTracks().forEach((t) => { t.enabled = !state.call.camOff; });
      $("localCallVideo").classList.toggle("hidden", state.call.camOff);
      updateCallControlButtonsUi();
    });

    $("switchCamCallBtn").addEventListener("click", async () => {
      if (!state.call.active || !state.call.isVideo || !state.call.localStream || !state.call.pc) return;
      const nextFacing = state.call.facingMode === "user" ? "environment" : "user";
      try {
        const tmp = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: nextFacing } }, audio: false });
        const newTrack = tmp.getVideoTracks()[0];
        if (!newTrack) return;
        const sender = state.call.pc.getSenders().find((s) => s.track && s.track.kind === "video");
        if (sender) await sender.replaceTrack(newTrack);
        state.call.localStream.getVideoTracks().forEach((old) => {
          old.stop();
          state.call.localStream.removeTrack(old);
        });
        state.call.localStream.addTrack(newTrack);
        state.call.facingMode = nextFacing;
        const lv = $("localCallVideo");
        lv.muted = true;
        lv.defaultMuted = true;
        lv.volume = 0;
        lv.srcObject = state.call.localStream;
        showToast(nextFacing === "environment" ? "Back camera" : "Front camera");
      } catch (_) {
        showToast("Could not switch camera.");
      }
    });

    $("toggleVideoFitBtn")?.addEventListener("click", () => {
      if (!state.call.active || !state.call.isVideo) return;
      const rv = $("remoteCallVideo");
      const nextContain = !rv.classList.contains("fit-contain");
      state.call.fitModeOverride = nextContain ? "contain" : "cover";
      syncRemoteVideoStage();
    });

    const togglePipSwap = () => {
      if (!state.call.active || !state.call.isVideo) return;
      $("callMediaStage")?.classList.toggle("pip-swapped");
    };
    $("localCallVideo")?.addEventListener("click", togglePipSwap);
    $("remoteCallVideo")?.addEventListener("click", togglePipSwap);

    $("toggleSpeakerCallBtn").addEventListener("click", () => {
      if (!state.call.active) return;
      state.call.speakerOn = !state.call.speakerOn;
      const vol = state.call.speakerOn ? 0.78 : 0.62;
      try { window.AndroidBridge?.setCallAudioRouting?.(true, Boolean(state.call.speakerOn)); } catch (_) {}
      try {
        if (state.call.isVideo) {
          $("remoteCallAudio").muted = true;
          $("remoteCallVideo").muted = false;
          $("remoteCallVideo").volume = vol;
        } else {
          $("remoteCallVideo").muted = true;
          $("remoteCallAudio").muted = false;
          $("remoteCallAudio").volume = vol;
        }
      } catch (_) {}
      ensureActiveCallAudioPlaying();
      updateCallControlButtonsUi();
      showToast(state.call.speakerOn ? "Speaker ON" : (window.AndroidBridge ? "Earpiece" : "Low volume"));
    });

    $("callsFilterAllBtn").addEventListener("click", () => {
      state.callLogsFilter = "all";
      $("callsFilterAllBtn").classList.add("active");
      $("callsFilterMissedBtn").classList.remove("active");
      renderCallLogs();
    });
    $("callsFilterMissedBtn").addEventListener("click", () => {
      state.callLogsFilter = "missed";
      $("callsFilterMissedBtn").classList.add("active");
      $("callsFilterAllBtn").classList.remove("active");
      renderCallLogs();
    });

    function renderCallLogs() {
      const box = $("callsListContainer");
      if (!box) return;
      const logs = Object.values(state.callLogs || {}).sort((a, b) => Number(b.createdAt || 0) - Number(a.createdAt || 0));
      const unseenMissed = logs.filter((l) => l && l.status === "missed" && Number(l.createdAt || 0) > (state.seenMissedCallAt || 0)).length;
      const badge = $("navCallsBadge");
      if (badge) {
        badge.textContent = String(unseenMissed);
        badge.classList.toggle("hidden", unseenMissed === 0 || state.activeNav === "calls");
      }

      const shown = state.callLogsFilter === "missed" ? logs.filter((l) => l && l.status === "missed") : logs;
      let html = "";
      if (shown.length) {
        html += `<div class="section-subheader"><span>${state.callLogsFilter === "missed" ? "Missed Calls" : "Call History"}</span></div>`;
        html += shown.map((l) => {
          const isMissed = l.status === "missed";
          const label = l.status === "missed" ? "Missed Call"
            : l.status === "declined" ? "Declined"
            : l.status === "unanswered" ? "Outgoing · No Answer"
            : `${l.direction === "incoming" ? "Incoming" : "Outgoing"}${l.durationSec ? ` · ${formatCallTimer(l.durationSec)}` : ""}`;
          return `
            <div class="list-row call-log-row" data-puid="${escapeHtml(l.peerUid)}">
              <div class="avatar avatar-sm">${escapeHtml((l.peerName || "U")[0].toUpperCase())}</div>
              <div class="row-main">
                <div class="row-title" style="color:${isMissed ? "var(--danger)" : "inherit"};">${escapeHtml(l.peerName || l.peerUsername || "User")}</div>
                <div class="row-sub call-log-status ${isMissed ? "missed" : "ok"}">${l.isVideo ? "📹 " : "📞 "}${escapeHtml(label)} · ${formatLastSeen(l.createdAt)}</div>
              </div>
              <div style="display:flex; gap:4px;">
                <button type="button" class="icon-btn quick-call-btn" data-puid="${escapeHtml(l.peerUid)}" data-vid="0" title="Voice Call" style="color:var(--wa-emerald);">📞</button>
                <button type="button" class="icon-btn quick-call-btn" data-puid="${escapeHtml(l.peerUid)}" data-vid="1" title="Video Call" style="color:var(--wa-emerald);">📹</button>
              </div>
            </div>
          `;
        }).join("");
      }

      const friendIds = Object.keys(state.friends || {});
      if (friendIds.length && state.callLogsFilter === "all") {
        html += `<div class="section-subheader"><span>Quick Dial Friends</span></div>`;
        html += friendIds.map((fUid) => {
          const u = state.usersCache[fUid] || { displayName: fUid, username: "user" };
          const online = isPeerStrictlyOnline(state.presenceCache[fUid]);
          return `
            <div class="list-row">
              <div class="avatar-wrap">
                <div class="avatar avatar-sm">${escapeHtml((u.displayName || "U")[0].toUpperCase())}</div>
                <span class="presence-ring ${online ? "online" : ""}"></span>
              </div>
              <div class="row-main">
                <div class="row-title">${escapeHtml(u.displayName || u.username)}</div>
                <div class="row-sub">@${escapeHtml(u.username)} · ${online ? "Online" : "Offline"}</div>
              </div>
              <div style="display:flex; gap:4px;">
                <button type="button" class="icon-btn quick-call-btn" data-puid="${escapeHtml(fUid)}" data-vid="0" title="Voice Call" style="color:var(--wa-emerald);">📞</button>
                <button type="button" class="icon-btn quick-call-btn" data-puid="${escapeHtml(fUid)}" data-vid="1" title="Video Call" style="color:var(--wa-emerald);">📹</button>
              </div>
            </div>
          `;
        }).join("");
      }

      if (!html) {
        html = `<div style="padding:32px 16px; text-align:center; color:var(--text-secondary); font-size:0.86rem;">No calls yet. Open any chat or add a friend to start an HD Voice or Video call anytime!</div>`;
      }
      box.innerHTML = html;
      box.querySelectorAll(".quick-call-btn").forEach((btn) => {
        btn.onclick = (e) => {
          e.stopPropagation();
          initiateCallWithPeer(btn.getAttribute("data-puid"), btn.getAttribute("data-vid") === "1");
        };
      });
    }

    initTheme();
    captureInviteParams();

    // Instant offline boot: show cached chats, messages, photos & videos even when internet is OFF
    if (restoreOfflineSnapshotSync() && state.user && state.profile) {
      enterAppShell();
    } else {
      idbGetKV("offline_snapshot").then((idbSnap) => {
        if (!state.user && applyOfflineSnapshotObject(idbSnap)) {
          enterAppShell();
        }
      }).catch(() => {});
    }

    initFirebaseSdk();
    window.addEventListener("online", () => {
      initFirebaseSdk();
    });
  </script>
</body>
</html>
