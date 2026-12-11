<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAK-NG | Universitas Udayana')</title>

    {{-- Terapkan tema & state sidebar sebelum render agar tidak berkedip --}}
    <script>
        (function () {
            const savedTheme = localStorage.getItem('simak_theme') || 'dark';
            const savedDensity = localStorage.getItem('simak_density') || 'comfort';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-density', savedDensity);
        })();
    </script>

    {{-- Preconnect & DNS Prefetch CDN --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    {{-- Google Fonts: Plus Jakarta Sans + JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* =========================================================
           DESIGN TOKENS: DARK (DEFAULT) & LIGHT
        ========================================================= */
        :root,
        [data-theme="dark"] {
            --bg-canvas: #09090b;
            --bg-sidebar: #0c0c0f;
            --bg-surface: #111114;
            --bg-elevated: #18181c;
            --bg-hover: #1f1f24;
            --bg-subtle: rgba(255, 255, 255, 0.04);
            --border-hairline: #27272a;
            --border-strong: #3f3f46;
            --text-primary: #fafafa;
            --text-secondary: #a1a1aa;
            --text-muted: #71717a;
            --accent: #e11d48;
            --accent-hover: #be123c;
            --accent-soft: rgba(225, 29, 72, 0.14);
            --accent-border: rgba(225, 29, 72, 0.35);
            --gold: #f59e0b;
            --gold-soft: rgba(245, 158, 11, 0.14);
            --emerald: #10b981;
            --emerald-soft: rgba(16, 185, 129, 0.14);
            --sky: #38bdf8;
            --sky-soft: rgba(56, 189, 248, 0.14);
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.4);
            --shadow-md: 0 12px 32px rgba(0, 0, 0, 0.45);
            --shadow-lg: 0 24px 60px rgba(0, 0, 0, 0.65);
            --sidebar-width: 248px;
            --sidebar-collapsed: 74px;
            --topbar-height: 60px;
            --spring: cubic-bezier(0.22, 1, 0.36, 1);
        }

        [data-theme="light"] {
            --bg-canvas: #f6f7f9;
            --bg-sidebar: #ffffff;
            --bg-surface: #ffffff;
            --bg-elevated: #f4f4f5;
            --bg-hover: #eceef2;
            --bg-subtle: rgba(9, 9, 11, 0.035);
            --border-hairline: #e4e4e7;
            --border-strong: #d4d4d8;
            --text-primary: #09090b;
            --text-secondary: #52525b;
            --text-muted: #71717a;
            --accent: #dc2626;
            --accent-hover: #b91c1c;
            --accent-soft: rgba(220, 38, 38, 0.09);
            --accent-border: rgba(220, 38, 38, 0.28);
            --gold: #d97706;
            --gold-soft: rgba(217, 119, 6, 0.12);
            --emerald: #059669;
            --emerald-soft: rgba(5, 150, 105, 0.11);
            --sky: #0284c7;
            --sky-soft: rgba(2, 132, 199, 0.11);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.07);
            --shadow-lg: 0 20px 50px rgba(15, 23, 42, 0.14);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        body.app-shell-active {
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .font-mono-num {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }

        /* =========================================================
           WORKSPACE LAYOUT: COLLAPSIBLE SIDEBAR + TOP UTILITY BAR
        ========================================================= */
        .workspace-wrap {
            display: flex;
            min-height: 100vh;
        }

        .app-sidebar {
            width: var(--sidebar-width);
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-hairline);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: width 0.28s var(--spring), transform 0.28s var(--spring), background-color 0.25s ease;
            user-select: none;
        }

        .app-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-width: 0;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.28s var(--spring);
        }

        /* Collapsed State (Desktop) */
        body.sidebar-collapsed .app-sidebar {
            width: var(--sidebar-collapsed);
        }

        body.sidebar-collapsed .app-main {
            margin-left: var(--sidebar-collapsed);
        }

        body.sidebar-collapsed .sidebar-label,
        body.sidebar-collapsed .sidebar-badge,
        body.sidebar-collapsed .sidebar-section-title,
        body.sidebar-collapsed .brand-meta,
        body.sidebar-collapsed .user-card-meta {
            opacity: 0;
            width: 0;
            padding: 0;
            margin: 0;
            border: 0;
            overflow: hidden;
            pointer-events: none;
            white-space: nowrap;
        }

        body.sidebar-collapsed .nav-item-link {
            justify-content: center;
            padding: 0.65rem 0;
            gap: 0;
        }

        body.sidebar-collapsed .nav-item-link i {
            margin: 0 !important;
            font-size: 1.15rem;
        }

        body.sidebar-collapsed .sidebar-brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .sidebar-user-box {
            justify-content: center;
            padding: 0.55rem;
        }

        /* Mobile Drawer */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(4px);
            z-index: 1035;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }
            .app-main {
                margin-left: 0 !important;
            }
            body.sidebar-mobile-open .app-sidebar {
                transform: translateX(0);
            }
            body.sidebar-mobile-open .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }
        }

        /* Brand Header inside Sidebar */
        .sidebar-brand {
            height: var(--topbar-height);
            padding: 0 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--border-hairline);
            text-decoration: none;
            color: var(--text-primary);
            flex-shrink: 0;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--accent);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            transition: transform 0.25s var(--spring);
        }

        .sidebar-brand:hover .brand-mark {
            transform: scale(1.06) rotate(-4deg);
        }

        .brand-meta {
            transition: opacity 0.2s ease;
            line-height: 1.15;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .sidebar-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--text-muted);
            padding: 0.65rem 0.75rem 0.35rem;
            transition: opacity 0.2s ease;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 0.72rem;
            padding: 0.58rem 0.8rem;
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            position: relative;
            transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s var(--spring);
        }

        .nav-item-link i {
            font-size: 1.02rem;
            flex-shrink: 0;
            transition: transform 0.2s var(--spring);
        }

        .nav-item-link:hover {
            background-color: var(--bg-hover);
            color: var(--text-primary);
        }

        .nav-item-link:hover i {
            transform: translateX(1px);
        }

        .nav-item-link:active {
            transform: scale(0.97);
        }

        .nav-item-link.active {
            background-color: var(--accent-soft);
            color: var(--accent);
            font-weight: 600;
        }

        .nav-item-link.active::before {
            content: "";
            position: absolute;
            left: -0.75rem;
            top: 22%;
            bottom: 22%;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: var(--accent);
        }

        .sidebar-footer {
            padding: 0.8rem 0.75rem;
            border-top: 1px solid var(--border-hairline);
        }

        .sidebar-user-box {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.55rem 0.65rem;
            border-radius: 10px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-hairline);
        }

        .user-avatar-chip {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-weight: 700;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* =========================================================
           SLIM TOP UTILITY BAR
        ========================================================= */
        .app-topbar {
            height: var(--topbar-height);
            background-color: var(--bg-canvas);
            border-bottom: 1px solid var(--border-hairline);
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            backdrop-filter: blur(12px);
        }

        @supports (backdrop-filter: blur(12px)) {
            [data-theme="dark"] .app-topbar { background-color: rgba(9, 9, 11, 0.82); }
            [data-theme="light"] .app-topbar { background-color: rgba(246, 247, 249, 0.85); }
        }

        .icon-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid var(--border-hairline);
            background: var(--bg-surface);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s var(--spring);
        }

        .icon-action-btn:hover {
            background: var(--bg-hover);
            color: var(--text-primary);
            border-color: var(--border-strong);
        }

        .icon-action-btn:active {
            transform: scale(0.93);
        }

        .cmd-trigger-btn {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 2.2rem;
            height: 36px;
            padding: 0 0.75rem;
            border-radius: 9px;
            border: 1px solid var(--border-hairline);
            background: var(--bg-surface);
            color: var(--text-muted);
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.2s var(--spring);
        }

        .cmd-trigger-btn:hover {
            border-color: var(--border-strong);
            color: var(--text-primary);
            background: var(--bg-hover);
        }

        .cmd-trigger-btn:active {
            transform: scale(0.98);
        }

        .kbd-chip {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            padding: 0.12rem 0.42rem;
            border-radius: 5px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-hairline);
            color: var(--text-secondary);
        }

        /* =========================================================
           FLEXIBLE TACTILE BUTTONS & SEGMENTED CONTROLS
        ========================================================= */
        .app-shell-active .btn {
            font-weight: 600;
            font-size: 0.855rem;
            border-radius: 10px;
            transition: transform 0.18s var(--spring), background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.2s ease, color 0.18s ease;
        }

        .app-shell-active .btn:active {
            transform: scale(0.96) !important;
        }

        .btn-simak,
        .app-shell-active .btn-warning {
            background: var(--accent) !important;
            color: #ffffff !important;
            border: 1px solid transparent !important;
            padding: 0.52rem 1.05rem;
            box-shadow: var(--shadow-sm);
        }

        .btn-simak:hover,
        .app-shell-active .btn-warning:hover {
            background: var(--accent-hover) !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px var(--accent-soft);
        }

        .btn-ghost-surface,
        .app-shell-active .btn-outline-dark,
        .app-shell-active .btn-outline-secondary {
            background: var(--bg-surface) !important;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-hairline) !important;
        }

        .btn-ghost-surface:hover,
        .app-shell-active .btn-outline-dark:hover,
        .app-shell-active .btn-outline-secondary:hover {
            background: var(--bg-hover) !important;
            border-color: var(--border-strong) !important;
            color: var(--text-primary) !important;
        }

        .app-shell-active .btn-outline-primary {
            color: var(--sky) !important;
            border: 1px solid var(--border-hairline) !important;
            background: var(--bg-surface) !important;
        }

        .app-shell-active .btn-outline-primary:hover {
            background: var(--sky-soft) !important;
            border-color: var(--sky) !important;
        }

        .app-shell-active .btn-outline-danger {
            color: var(--accent) !important;
            border: 1px solid var(--border-hairline) !important;
            background: var(--bg-surface) !important;
        }

        .app-shell-active .btn-outline-danger:hover {
            background: var(--accent-soft) !important;
            border-color: var(--accent) !important;
        }

        /* Animated Sliding Segmented Control */
        .segmented-control {
            position: relative;
            display: inline-flex;
            align-items: center;
            background: var(--bg-elevated);
            border: 1px solid var(--border-hairline);
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
        }

        .segmented-indicator {
            position: absolute;
            top: 3px;
            bottom: 3px;
            left: 3px;
            border-radius: 7px;
            background: var(--bg-surface);
            border: 1px solid var(--border-hairline);
            box-shadow: var(--shadow-sm);
            transition: transform 0.28s var(--spring), width 0.28s var(--spring);
            z-index: 0;
            pointer-events: none;
        }

        .segmented-btn {
            position: relative;
            z-index: 1;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.36rem 0.78rem;
            border-radius: 7px;
            cursor: pointer;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .segmented-btn:hover {
            color: var(--text-primary);
        }

        .segmented-btn.active {
            color: var(--text-primary);
        }

        /* =========================================================
           CRISP EDITORIAL SURFACES (COMPATIBLE WITH ALL CRUD PAGES)
        ========================================================= */
        .app-shell-active .card-modern,
        .app-shell-active .kelas-card,
        .app-shell-active .surface-panel {
            background: var(--bg-surface) !important;
            border: 1px solid var(--border-hairline) !important;
            border-radius: 14px !important;
            box-shadow: var(--shadow-sm) !important;
            color: var(--text-primary);
            transition: border-color 0.2s ease, transform 0.22s var(--spring), box-shadow 0.22s ease;
        }

        .app-shell-active .kelas-card:hover {
            border-color: var(--border-strong) !important;
            transform: translateY(-3px);
            box-shadow: var(--shadow-md) !important;
        }

        .app-shell-active .kelas-card.is-full {
            border-color: var(--accent-border) !important;
        }

        /* Clean Editorial Header untuk halaman CRUD & Mahasiswa */
        .app-shell-active .admin-hero,
        .app-shell-active .page-header-box,
        .app-shell-active .krs-hero {
            background: var(--bg-surface) !important;
            border: 1px solid var(--border-hairline) !important;
            border-radius: 16px !important;
            color: var(--text-primary) !important;
            box-shadow: var(--shadow-sm) !important;
            padding: 1.5rem 1.75rem !important;
        }

        .app-shell-active .admin-hero::after,
        .app-shell-active .page-header-box::after,
        .app-shell-active .krs-hero::after {
            display: none !important;
        }

        .app-shell-active .admin-hero .text-white-50,
        .app-shell-active .page-header-box .text-white-50,
        .app-shell-active .krs-hero .text-white-50 {
            color: var(--text-secondary) !important;
        }

        .app-shell-active .admin-hero .summary-chip,
        .app-shell-active .krs-hero .summary-chip {
            background: var(--bg-elevated) !important;
            border: 1px solid var(--border-hairline) !important;
            color: var(--text-primary) !important;
        }

        .app-shell-active .card-header.bg-white,
        .app-shell-active .card-header.bg-dark {
            background: transparent !important;
            border-bottom: 1px solid var(--border-hairline) !important;
            color: var(--text-primary) !important;
        }

        .app-shell-active .card-header.bg-dark .text-white-50 {
            color: var(--text-secondary) !important;
        }

        .app-shell-active .bg-white:not(.btn):not(.badge) {
            background-color: var(--bg-surface) !important;
        }

        .app-shell-active .bg-light:not(.btn):not(.badge) {
            background-color: var(--bg-elevated) !important;
            color: var(--text-primary) !important;
        }

        .app-shell-active .text-dark:not(.badge):not(.btn) {
            color: var(--text-primary) !important;
        }

        .app-shell-active .text-muted {
            color: var(--text-muted) !important;
        }

        .app-shell-active .border,
        .app-shell-active .border-bottom,
        .app-shell-active .border-top {
            border-color: var(--border-hairline) !important;
        }

        .app-shell-active .meta-pill {
            background: var(--bg-elevated) !important;
            border: 1px solid var(--border-hairline) !important;
            border-radius: 10px !important;
        }

        /* Semantic Soft Badges */
        .app-shell-active .badge {
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .app-shell-active .badge.bg-dark,
        .app-shell-active .badge.bg-dark-subtle {
            background: var(--bg-elevated) !important;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-hairline);
        }

        .app-shell-active .badge.bg-warning {
            background: var(--gold-soft) !important;
            color: var(--gold) !important;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .app-shell-active .badge.bg-primary-subtle {
            background: var(--sky-soft) !important;
            color: var(--sky) !important;
            border: 1px solid rgba(56, 189, 248, 0.25);
        }

        .app-shell-active .badge.bg-success-subtle {
            background: var(--emerald-soft) !important;
            color: var(--emerald) !important;
            border: 1px solid rgba(16, 185, 129, 0.28) !important;
        }

        .app-shell-active .badge.bg-warning-subtle {
            background: var(--gold-soft) !important;
            color: var(--gold) !important;
            border: 1px solid rgba(245, 158, 11, 0.3) !important;
        }

        .app-shell-active .badge.bg-danger-subtle,
        .app-shell-active .badge.bg-danger {
            background: var(--accent-soft) !important;
            color: var(--accent) !important;
            border: 1px solid var(--accent-border) !important;
        }

        .app-shell-active .badge.bg-info-subtle,
        .app-shell-active .badge.bg-secondary-subtle {
            background: var(--bg-elevated) !important;
            color: var(--text-secondary) !important;
            border: 1px solid var(--border-hairline) !important;
        }

        /* =========================================================
           PRECISION DATA TABLE (ADAPTABLE DENSITY)
        ========================================================= */
        .app-shell-active .table-modern {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-primary);
            --bs-table-hover-bg: var(--bg-subtle);
            --bs-table-hover-color: var(--text-primary);
            margin-bottom: 0;
        }

        .app-shell-active .table-modern thead th {
            background: var(--bg-subtle) !important;
            color: var(--text-muted) !important;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border-hairline) !important;
            padding: 0.72rem 1.15rem;
            white-space: nowrap;
        }

        .app-shell-active .table-modern tbody td {
            border-bottom: 1px solid var(--border-hairline) !important;
            padding: 0.92rem 1.15rem;
            vertical-align: middle;
            transition: padding 0.2s ease, background-color 0.15s ease;
        }

        [data-density="compact"] .table-modern tbody td {
            padding: 0.56rem 1rem !important;
            font-size: 0.84rem;
        }

        .app-shell-active .table-modern tbody tr:last-child td {
            border-bottom: none !important;
        }

        /* Clean Progress Bars */
        .app-shell-active .progress {
            background-color: var(--bg-elevated) !important;
            border-radius: 999px !important;
            height: 7px !important;
            overflow: hidden;
        }

        .app-shell-active .progress-bar {
            border-radius: 999px;
            transition: width 0.75s var(--spring);
        }

        .app-shell-active .progress-bar.bg-success { background-color: var(--emerald) !important; }
        .app-shell-active .progress-bar.bg-warning { background-color: var(--gold) !important; }
        .app-shell-active .progress-bar.bg-danger  { background-color: var(--accent) !important; }

        /* Forms & Inputs */
        .app-shell-active .form-control,
        .app-shell-active .form-select,
        .app-shell-active .input-group-text {
            background-color: var(--bg-elevated) !important;
            border: 1px solid var(--border-hairline) !important;
            color: var(--text-primary) !important;
            border-radius: 10px;
            font-size: 0.875rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .app-shell-active .input-group .input-group-text {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            border-right: none !important;
        }

        .app-shell-active .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .app-shell-active .form-control::placeholder {
            color: var(--text-muted) !important;
        }

        .app-shell-active .form-control:focus,
        .app-shell-active .form-select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px var(--accent-soft) !important;
        }

        .app-shell-active .form-select option {
            background-color: var(--bg-surface);
            color: var(--text-primary);
        }

        [data-theme="dark"] input[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        /* Modals (Dijamin selalu di atas backdrop) */
        .app-shell-active .modal {
            z-index: 1060 !important;
        }

        .app-shell-active .modal-backdrop {
            z-index: 1050 !important;
        }

        .app-shell-active .modal-content {
            background: var(--bg-surface) !important;
            border: 1px solid var(--border-hairline) !important;
            border-radius: 16px !important;
            color: var(--text-primary);
            box-shadow: var(--shadow-lg) !important;
        }

        .app-shell-active .modal-footer {
            background: var(--bg-subtle) !important;
            border-top: 1px solid var(--border-hairline) !important;
        }

        [data-theme="dark"] .btn-close:not(.btn-close-white) {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* Command Palette Overlay */
        .cmd-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.58);
            backdrop-filter: blur(6px);
            z-index: 2000;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 12vh 1rem 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .cmd-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        .cmd-dialog {
            width: 100%;
            max-width: 560px;
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transform: translateY(-10px) scale(0.98);
            transition: transform 0.24s var(--spring);
        }

        .cmd-overlay.open .cmd-dialog {
            transform: translateY(0) scale(1);
        }

        .cmd-input-wrap {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.15rem;
            border-bottom: 1px solid var(--border-hairline);
        }

        .cmd-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .cmd-list {
            max-height: 330px;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .cmd-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.62rem 0.85rem;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.14s ease;
        }

        .cmd-item:hover,
        .cmd-item.selected {
            background: var(--accent-soft);
            color: var(--accent);
        }

        /* Crisp Alerts */
        .alert-precision {
            background: var(--bg-surface) !important;
            border: 1px solid var(--border-hairline) !important;
            border-left-width: 3px !important;
            border-radius: 12px !important;
            color: var(--text-primary) !important;
            box-shadow: var(--shadow-sm);
            animation: slideFadeIn 0.3s var(--spring);
        }

        .alert-precision.is-success { border-left-color: var(--emerald) !important; }
        .alert-precision.is-danger  { border-left-color: var(--accent) !important; }
        .alert-precision.is-warning { border-left-color: var(--gold) !important; }

        /* Smooth Page Entrance (tanpa fill-mode forwards agar tidak mengunci stacking context modal) */
        .page-enter {
            animation: slideFadeIn 0.35s var(--spring);
        }

        @keyframes slideFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: none; }
        }

        .app-content-area {
            flex: 1;
            padding: 1.5rem 1.5rem 2.5rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        @media (max-width: 575.98px) {
            .app-topbar { padding: 0 1rem; }
            .app-content-area { padding: 1.15rem 0.9rem 2rem; }
        }

        .app-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-hairline);
            color: var(--text-muted);
            font-size: 0.78rem;
        }
    </style>

    @stack('styles')
</head>
<body class="@auth app-shell-active @endauth">

@auth
<div class="workspace-wrap">
    {{-- Backdrop Mobile --}}
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- ================= COLLAPSIBLE SIDEBAR ================= --}}
    <aside class="app-sidebar" id="appSidebar">
        @php
            $isAdmin = auth()->user()->role === 'admin';
            $homeRoute = $isAdmin ? route('admin.dashboard') : route('mahasiswa.dashboard');
            $initials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
            $menungguCount = $isAdmin ? \App\Models\PermohonanKelas::where('status', 'menunggu')->count() : 0;
        @endphp

        <a href="{{ $homeRoute }}" class="sidebar-brand">
            <span class="brand-mark">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
            <div class="brand-meta">
                <div class="fw-bold" style="font-size: 0.95rem; letter-spacing: -0.02em;">SIMAK-NG</div>
                <div style="font-size: 0.68rem; color: var(--text-muted);">Universitas Udayana</div>
            </div>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-section-title">Utama</div>

            @if($isAdmin)
                <a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid-1x2"></i>
                    <span class="sidebar-label">Dashboard</span>
                </a>

                <div class="sidebar-section-title mt-2">Data Master</div>

                <a href="{{ route('admin.mata-kuliah.index') }}" class="nav-item-link {{ request()->routeIs('admin.mata-kuliah.*') ? 'active' : '' }}" title="Mata Kuliah">
                    <i class="bi bi-book"></i>
                    <span class="sidebar-label">Mata Kuliah</span>
                </a>
                <a href="{{ route('admin.dosen.index') }}" class="nav-item-link {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}" title="Dosen">
                    <i class="bi bi-person-badge"></i>
                    <span class="sidebar-label">Dosen</span>
                </a>
                <a href="{{ route('admin.mahasiswa.index') }}" class="nav-item-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}" title="Mahasiswa">
                    <i class="bi bi-people"></i>
                    <span class="sidebar-label">Mahasiswa</span>
                </a>

                <div class="sidebar-section-title mt-2">Perkuliahan</div>

                <a href="{{ route('admin.kelas.index') }}" class="nav-item-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" title="Kelas & Kuota">
                    <i class="bi bi-layers"></i>
                    <span class="sidebar-label">Kelas &amp; Kuota</span>
                </a>
                <a href="{{ route('admin.permohonan.index') }}" class="nav-item-link {{ request()->routeIs('admin.permohonan.*') ? 'active' : '' }}" title="Permohonan Kelas">
                    <i class="bi bi-inbox"></i>
                    <span class="sidebar-label flex-grow-1">Permohonan Kelas</span>
                    @if($menungguCount > 0)
                        <span class="badge rounded-pill bg-warning font-mono-num sidebar-badge" style="font-size: 0.7rem;">{{ $menungguCount }}</span>
                    @endif
                </a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}" class="nav-item-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid-1x2"></i>
                    <span class="sidebar-label">Dashboard</span>
                </a>

                <div class="sidebar-section-title mt-2">Rencana Studi</div>

                <a href="{{ route('mahasiswa.kelas.index') }}" class="nav-item-link {{ request()->routeIs('mahasiswa.kelas.*') ? 'active' : '' }}" title="Ambil Kelas">
                    <i class="bi bi-plus-square"></i>
                    <span class="sidebar-label">Ambil Kelas</span>
                </a>
                <a href="{{ route('mahasiswa.krs.index') }}" class="nav-item-link {{ request()->routeIs('mahasiswa.krs.*') ? 'active' : '' }}" title="Kelas Saya">
                    <i class="bi bi-check2-square"></i>
                    <span class="sidebar-label">Kelas Saya</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user-box mb-2">
                <span class="user-avatar-chip">{{ $initials }}</span>
                <div class="user-card-meta overflow-hidden" style="line-height: 1.25;">
                    <div class="fw-semibold text-truncate" style="font-size: 0.82rem; color: var(--text-primary);">{{ auth()->user()->name }}</div>
                    <div class="text-uppercase font-mono-num" style="font-size: 0.65rem; color: var(--accent);">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="nav-item-link w-100 border-0 bg-transparent text-start" title="Logout" style="color: var(--text-muted);">
                    <i class="bi bi-box-arrow-left text-danger"></i>
                    <span class="sidebar-label">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ================= MAIN WORKSPACE AREA ================= --}}
    <div class="app-main">
        {{-- Top Utility Bar --}}
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="icon-action-btn" id="sidebarToggleBtn" title="Lipat / Buka Sidebar">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
                <div class="d-none d-sm-flex align-items-center gap-2 ms-1" style="font-size: 0.84rem;">
                    <span style="color: var(--text-muted);">SIMAK-NG</span>
                    <span style="color: var(--border-strong);">/</span>
                    <span class="fw-semibold" style="color: var(--text-primary);">
                        @php
                            $crumb = 'Dashboard';
                            if (request()->routeIs('admin.mata-kuliah.*')) $crumb = 'Mata Kuliah';
                            elseif (request()->routeIs('admin.dosen.*')) $crumb = 'Dosen';
                            elseif (request()->routeIs('admin.mahasiswa.*')) $crumb = 'Mahasiswa';
                            elseif (request()->routeIs('admin.kelas.*')) $crumb = 'Kelas & Kuota';
                            elseif (request()->routeIs('admin.permohonan.*')) $crumb = 'Permohonan Kelas';
                            elseif (request()->routeIs('mahasiswa.kelas.*')) $crumb = 'Ambil Kelas';
                            elseif (request()->routeIs('mahasiswa.krs.*')) $crumb = 'Kelas Saya';
                        @endphp
                        {{ $crumb }}
                    </span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                {{-- Quick Command Palette Trigger --}}
                <button type="button" class="cmd-trigger-btn d-none d-md-inline-flex" id="openCmdPalette">
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-search"></i> Cari menu atau aksi...
                    </span>
                    <span class="kbd-chip">Ctrl K</span>
                </button>
                <button type="button" class="icon-action-btn d-md-none" id="openCmdPaletteMobile" title="Pencarian Cepat">
                    <i class="bi bi-search"></i>
                </button>

                {{-- Toggle Kerapatan Tabel --}}
                <button type="button" class="icon-action-btn" id="densityToggleBtn" title="Ubah Kerapatan Tabel (Compact / Nyaman)">
                    <i class="bi bi-view-stacked" id="densityIcon"></i>
                </button>

                {{-- Toggle Dark / Light Mode --}}
                <button type="button" class="icon-action-btn" id="themeToggleBtn" title="Ganti Tema Gelap / Terang">
                    <i class="bi bi-sun-fill" id="themeIcon"></i>
                </button>
            </div>
        </header>

        {{-- Content Container --}}
        <main class="app-content-area page-enter">
            {{-- Flash Alerts --}}
            @if(session('success'))
                <div class="alert alert-precision is-success alert-dismissible fade show p-3 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-5" style="color: var(--emerald);"></i>
                        <div>
                            <div class="fw-bold small">Berhasil</div>
                            <div class="small" style="color: var(--text-secondary);">{{ session('success') }}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                @php
                    $errMsg = session('error');
                    $errLower = strtolower($errMsg);
                    if (str_contains($errLower, 'bentrok')) {
                        $errTitle = 'Jadwal Bentrok Terdeteksi';
                        $errBadge = 'BENTROK JADWAL';
                        $errIcon = 'bi-calendar-x-fill';
                    } elseif (str_contains($errLower, 'mata kuliah ini') || str_contains($errLower, 'sudah mengambil')) {
                        $errTitle = 'Pengambilan Ganda Ditolak';
                        $errBadge = 'KELAS / MK GANDA';
                        $errIcon = 'bi-layers-fill';
                    } elseif (str_contains($errLower, 'penuh')) {
                        $errTitle = 'Kuota Kelas Penuh';
                        $errBadge = 'KUOTA PENUH';
                        $errIcon = 'bi-people-fill';
                    } else {
                        $errTitle = 'Permintaan Ditolak';
                        $errBadge = 'GAGAL';
                        $errIcon = 'bi-exclamation-octagon-fill';
                    }
                @endphp
                <div class="alert alert-precision is-danger alert-dismissible fade show p-3 mb-4" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi {{ $errIcon }} fs-5 mt-1" style="color: var(--accent);"></i>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="fw-bold small">{{ $errTitle }}</span>
                                <span class="badge bg-danger rounded-pill font-mono-num" style="font-size: 0.66rem;">{{ $errBadge }}</span>
                            </div>
                            <div class="small" style="color: var(--text-secondary);">{{ $errMsg }}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-precision is-warning alert-dismissible fade show p-3 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-exclamation-triangle-fill fs-5" style="color: var(--gold);"></i>
                        <div>
                            <div class="fw-bold small">Perhatian</div>
                            <div class="small" style="color: var(--text-secondary);">{{ session('warning') }}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-precision is-danger alert-dismissible fade show p-3 mb-4" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-exclamation-circle-fill fs-5 mt-1" style="color: var(--accent);"></i>
                        <div>
                            <div class="fw-bold small mb-1">Periksa Kembali Input Anda</div>
                            <ul class="mb-0 ps-3 small" style="color: var(--text-secondary);">
                                @foreach ($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} SIMAK-NG Universitas Udayana</span>
            <span class="font-mono-num">Tekan <kbd class="kbd-chip">Ctrl+K</kbd> untuk navigasi cepat</span>
        </footer>
    </div>
</div>

{{-- ================= COMMAND PALETTE (CTRL + K) ================= --}}
<div class="cmd-overlay" id="cmdOverlay" aria-hidden="true">
    <div class="cmd-dialog" role="dialog" aria-modal="true">
        <div class="cmd-input-wrap">
            <i class="bi bi-search" style="color: var(--text-muted);"></i>
            <input type="text" id="cmdSearchInput" class="cmd-input" placeholder="Ketik nama menu atau aksi..." autocomplete="off">
            <span class="kbd-chip">ESC</span>
        </div>
        <div class="cmd-list" id="cmdList">
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="cmd-item" data-keywords="dashboard beranda home monitoring">
                    <span><i class="bi bi-grid-1x2 me-2"></i>Dashboard Admin</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="cmd-item" data-keywords="kelas kuota jadwal progress">
                    <span><i class="bi bi-layers me-2"></i>Kelola Kelas &amp; Kuota</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('admin.permohonan.index') }}" class="cmd-item" data-keywords="permohonan kelas penuh ajuan inbox">
                    <span><i class="bi bi-inbox me-2"></i>Permohonan Kelas</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('admin.kelas.create') }}" class="cmd-item" data-keywords="tambah buka kelas baru">
                    <span><i class="bi bi-plus-circle me-2"></i>Buat Kelas Baru</span>
                    <span class="kbd-chip">Aksi</span>
                </a>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="cmd-item" data-keywords="mata kuliah mk sks">
                    <span><i class="bi bi-book me-2"></i>Data Mata Kuliah</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('admin.dosen.index') }}" class="cmd-item" data-keywords="dosen pengampu nidn">
                    <span><i class="bi bi-person-badge me-2"></i>Data Dosen</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('admin.mahasiswa.index') }}" class="cmd-item" data-keywords="mahasiswa nim akun">
                    <span><i class="bi bi-people me-2"></i>Data Mahasiswa</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}" class="cmd-item" data-keywords="dashboard beranda profil sks">
                    <span><i class="bi bi-grid-1x2 me-2"></i>Dashboard Mahasiswa</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('mahasiswa.kelas.index') }}" class="cmd-item" data-keywords="ambil daftar kelas krs kuota">
                    <span><i class="bi bi-plus-square me-2"></i>Ambil Kelas</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
                <a href="{{ route('mahasiswa.krs.index') }}" class="cmd-item" data-keywords="kelas saya krs batal jadwal">
                    <span><i class="bi bi-check2-square me-2"></i>Kelas Saya (KRS)</span>
                    <span class="kbd-chip">Halaman</span>
                </a>
            @endif

            <button type="button" class="cmd-item" data-action="toggle-theme" data-keywords="tema dark light gelap terang mode">
                <span><i class="bi bi-circle-half me-2"></i>Ganti Tema Gelap / Terang</span>
                <span class="kbd-chip">Tampilan</span>
            </button>
            <button type="button" class="cmd-item" data-action="toggle-density" data-keywords="tabel compact rapat nyaman density">
                <span><i class="bi bi-view-stacked me-2"></i>Ubah Kerapatan Tabel</span>
                <span class="kbd-chip">Tampilan</span>
            </button>
            <button type="button" class="cmd-item" data-action="toggle-sidebar" data-keywords="sidebar lipat menu kiri">
                <span><i class="bi bi-layout-sidebar-inset me-2"></i>Lipat / Buka Sidebar</span>
                <span class="kbd-chip">Tampilan</span>
            </button>
        </div>
    </div>
</div>
@else
    @yield('content')
@endauth

{{-- Bootstrap 5 JS Bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@auth
<script>
    (function () {
        const body = document.body;
        const html = document.documentElement;

        // 0. Pindahkan semua Bootstrap Modal ke root <body> agar tidak pernah tertutup backdrop
        document.querySelectorAll('.modal').forEach(modalEl => {
            if (modalEl.parentElement !== body) {
                body.appendChild(modalEl);
            }
        });

        // 1. Restore Sidebar Collapse State on Desktop
        if (window.innerWidth >= 992 && localStorage.getItem('simak_sidebar') === 'collapsed') {
            body.classList.add('sidebar-collapsed');
        }

        function toggleSidebar() {
            if (window.innerWidth < 992) {
                body.classList.toggle('sidebar-mobile-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('simak_sidebar', body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded');
            }
        }

        document.getElementById('sidebarToggleBtn')?.addEventListener('click', toggleSidebar);
        document.getElementById('sidebarBackdrop')?.addEventListener('click', () => {
            body.classList.remove('sidebar-mobile-open');
        });

        // 2. Theme Toggle (Dark <-> Light)
        const themeIcon = document.getElementById('themeIcon');
        function syncThemeIcon() {
            const isDark = html.getAttribute('data-theme') === 'dark';
            if (themeIcon) themeIcon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
        function toggleTheme() {
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('simak_theme', next);
            syncThemeIcon();
        }
        syncThemeIcon();
        document.getElementById('themeToggleBtn')?.addEventListener('click', toggleTheme);

        // 3. Table Density Toggle (Comfort <-> Compact)
        const densityIcon = document.getElementById('densityIcon');
        function syncDensityIcon() {
            const isCompact = html.getAttribute('data-density') === 'compact';
            if (densityIcon) densityIcon.className = isCompact ? 'bi bi-distribute-vertical' : 'bi bi-view-stacked';
        }
        function toggleDensity() {
            const next = html.getAttribute('data-density') === 'compact' ? 'comfort' : 'compact';
            html.setAttribute('data-density', next);
            localStorage.setItem('simak_density', next);
            syncDensityIcon();
        }
        syncDensityIcon();
        document.getElementById('densityToggleBtn')?.addEventListener('click', toggleDensity);

        // 4. Command Palette (Ctrl+K / Cmd+K)
        const cmdOverlay = document.getElementById('cmdOverlay');
        const cmdInput = document.getElementById('cmdSearchInput');
        const cmdItems = Array.from(document.querySelectorAll('#cmdList .cmd-item'));
        let activeIdx = 0;

        function visibleCmdItems() {
            return cmdItems.filter(el => !el.classList.contains('d-none'));
        }

        function highlightItem(idx) {
            const list = visibleCmdItems();
            list.forEach(el => el.classList.remove('selected'));
            if (list.length === 0) return;
            activeIdx = (idx + list.length) % list.length;
            list[activeIdx].classList.add('selected');
            list[activeIdx].scrollIntoView({ block: 'nearest' });
        }

        function openCmd() {
            cmdOverlay.classList.add('open');
            cmdInput.value = '';
            cmdItems.forEach(el => el.classList.remove('d-none'));
            highlightItem(0);
            setTimeout(() => cmdInput.focus(), 40);
        }

        function closeCmd() {
            cmdOverlay.classList.remove('open');
        }

        document.getElementById('openCmdPalette')?.addEventListener('click', openCmd);
        document.getElementById('openCmdPaletteMobile')?.addEventListener('click', openCmd);
        cmdOverlay?.addEventListener('click', e => {
            if (e.target === cmdOverlay) closeCmd();
        });

        cmdInput?.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            cmdItems.forEach(el => {
                const text = (el.textContent + ' ' + (el.dataset.keywords || '')).toLowerCase();
                el.classList.toggle('d-none', q && !text.includes(q));
            });
            highlightItem(0);
        });

        cmdItems.forEach(item => {
            item.addEventListener('click', () => {
                const act = item.dataset.action;
                if (act === 'toggle-theme') toggleTheme();
                if (act === 'toggle-density') toggleDensity();
                if (act === 'toggle-sidebar') toggleSidebar();
                if (act) closeCmd();
            });
        });

        document.addEventListener('keydown', e => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                cmdOverlay.classList.contains('open') ? closeCmd() : openCmd();
            }
            if (!cmdOverlay.classList.contains('open')) return;
            if (e.key === 'Escape') closeCmd();
            if (e.key === 'ArrowDown') { e.preventDefault(); highlightItem(activeIdx + 1); }
            if (e.key === 'ArrowUp') { e.preventDefault(); highlightItem(activeIdx - 1); }
            if (e.key === 'Enter') {
                e.preventDefault();
                const list = visibleCmdItems();
                if (list[activeIdx]) list[activeIdx].click();
            }
        });

        // 5. Global Helper: Animated Sliding Segmented Control
        window.initSegmentedControls = function () {
            document.querySelectorAll('[data-segmented]').forEach(group => {
                const indicator = group.querySelector('.segmented-indicator');
                const buttons = group.querySelectorAll('.segmented-btn');
                if (!indicator || !buttons.length) return;

                function moveIndicator(btn) {
                    indicator.style.width = btn.offsetWidth + 'px';
                    indicator.style.transform = `translateX(${btn.offsetLeft - 3}px)`;
                }

                const activeBtn = group.querySelector('.segmented-btn.active') || buttons[0];
                requestAnimationFrame(() => moveIndicator(activeBtn));

                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        buttons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        moveIndicator(btn);
                    });
                });

                window.addEventListener('resize', () => {
                    const current = group.querySelector('.segmented-btn.active');
                    if (current) moveIndicator(current);
                });
            });
        };

        window.initSegmentedControls();
    })();
</script>
@endauth

@stack('scripts')
</body>
</html>