<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course — Sistem Informasi Manajemen Sertikom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-main: #f8fafc;
            --bg-surface: #ffffff;
            --bg-subtle: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --border-strong: #cbd5e1;
            --brand-primary: #0284c7;
            --brand-hover: #0369a1;
            --brand-light: #e0f2fe;
            --accent-blue: #2563eb;
            --accent-blue-hover: #1d4ed8;
            --accent-sky: #38bdf8;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-text: #94a3b8;
            --success: #16a34a;
            --success-bg: #dcfce7;
            --success-text: #15803d;
            --warning: #d97706;
            --warning-bg: #fef3c7;
            --danger: #dc2626;
            --danger-bg: #fee2e2;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 18px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.07), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
            --shadow-lg: 0 24px 48px -12px rgba(15, 23, 42, 0.14);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
            border: none;
            background: none;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            font-variant-numeric: tabular-nums;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* =========================================================
           1. TOP NAVIGATION
        ========================================================= */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
        }

        .nav-inner {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1.1rem;
            box-shadow: 0 6px 14px -3px rgba(2, 132, 199, 0.4);
        }

        .brand-copy strong {
            display: block;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            line-height: 1.15;
        }

        .brand-copy span {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: color 0.18s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--brand-primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 600;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px -4px rgba(2, 132, 199, 0.42);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px -5px rgba(2, 132, 199, 0.5);
        }

        .btn-outline {
            background: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
        }

        .btn-outline:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: #f0f9ff;
        }

        .btn-ghost {
            color: var(--text-secondary);
            padding: 10px 14px;
        }

        .btn-ghost:hover {
            color: var(--brand-primary);
            background: var(--bg-subtle);
        }

        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .mobile-drawer {
            display: none;
            border-top: 1px solid var(--border-color);
            background: var(--bg-surface);
            padding: 16px 24px 20px;
        }

        .mobile-drawer.open {
            display: block;
        }

        .mobile-drawer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .mobile-drawer-links a {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 6px 0;
        }

        .mobile-drawer-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        /* =========================================================
           2. HERO SECTION + INTERACTIVE SIMULATOR
        ========================================================= */
        .hero-section {
            position: relative;
            padding: 56px 0 72px;
            background-color: var(--bg-main);
            background-image:
                linear-gradient(to right, rgba(2, 132, 199, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(2, 132, 199, 0.045) 1px, transparent 1px);
            background-size: 38px 38px;
            border-bottom: 1px solid var(--border-color);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 82% 24%, rgba(56, 189, 248, 0.14), transparent 45%),
                linear-gradient(to bottom, transparent 70%, var(--bg-main) 100%);
            pointer-events: none;
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.02fr 1.08fr;
            gap: 44px;
            align-items: center;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--brand-light);
            border: 1px solid #bae6fd;
            color: var(--brand-hover);
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.2);
        }

        .hero-title {
            font-size: clamp(2rem, 3.6vw, 3rem);
            font-weight: 800;
            line-height: 1.13;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            margin-bottom: 18px;
        }

        .hero-title .highlight {
            color: var(--brand-primary);
            position: relative;
            display: inline-block;
        }

        .hero-desc {
            font-size: 1.02rem;
            color: var(--text-secondary);
            max-width: 540px;
            margin-bottom: 28px;
        }

        .hero-cta-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 34px;
        }

        .hero-cta-group .btn {
            padding: 12px 22px;
            font-size: 0.94rem;
        }

        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            padding-top: 22px;
            border-top: 1px solid var(--border-color);
        }

        .metric-box {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            box-shadow: var(--shadow-sm);
        }

        .metric-box .metric-val {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .metric-box .metric-label {
            font-size: 0.76rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 3px;
        }

        /* Interactive System Simulator Frame */
        .sim-window {
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .sim-titlebar {
            background: var(--sidebar-bg);
            color: #e2e8f0;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .sim-dots {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sim-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #334155;
        }

        .sim-dots span:first-child {
            background: #ef4444;
        }

        .sim-dots span:nth-child(2) {
            background: #f59e0b;
        }

        .sim-dots span:nth-child(3) {
            background: #22c55e;
        }

        .sim-url {
            font-size: 0.74rem;
            color: var(--sidebar-text);
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 4px 12px;
            border-radius: 999px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sim-badge-live {
            font-size: 0.7rem;
            font-weight: 600;
            color: #38bdf8;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.25);
            padding: 3px 9px;
            border-radius: 999px;
        }

        .sim-tabs {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: var(--bg-subtle);
            border-bottom: 1px solid var(--border-color);
            padding: 6px;
            gap: 6px;
        }

        .sim-tab {
            padding: 9px 8px;
            border-radius: 8px;
            text-align: center;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .sim-tab small {
            font-size: 0.68rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .sim-tab:hover {
            background: rgba(255, 255, 255, 0.65);
            color: var(--text-primary);
        }

        .sim-tab.active {
            background: var(--bg-surface);
            color: var(--brand-primary);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .sim-tab.active small {
            color: var(--brand-hover);
        }

        .sim-body {
            padding: 20px;
            min-height: 330px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #fcfdff;
        }

        .sim-pane {
            display: none;
            animation: fadeSlide 0.25s ease;
        }

        .sim-pane.active {
            display: block;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sim-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 16px;
            margin-bottom: 14px;
        }

        .sim-card-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 10px;
        }

        .sim-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .pill-blue {
            background: var(--brand-light);
            color: var(--brand-hover);
        }

        .pill-green {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .pill-amber {
            background: var(--warning-bg);
            color: #b45309;
        }

        .pill-red {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .sim-file-drop {
            border: 1.5px dashed #94a3b8;
            background: var(--bg-main);
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sim-file-drop.uploaded {
            border-color: var(--success);
            background: #f0fdf4;
        }

        .sim-row-grid {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 10px 12px;
            border-radius: 8px;
            background: var(--bg-main);
            border: 1px solid var(--border-color);
            margin-bottom: 10px;
        }

        .sim-select-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .sim-status-btn {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.74rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
            color: var(--text-secondary);
        }

        .sim-status-btn.selected-ok {
            background: var(--success-bg);
            border-color: #86efac;
            color: var(--success-text);
        }

        .sim-status-btn.selected-no {
            background: var(--danger-bg);
            border-color: #fca5a5;
            color: var(--danger);
        }

        .score-control-box {
            background: var(--bg-main);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 14px;
        }

        .score-slider {
            width: 100%;
            accent-color: var(--brand-primary);
            margin: 10px 0 6px;
            cursor: pointer;
        }

        .cert-mini-frame {
            border: 2px double var(--accent-blue);
            border-radius: 10px;
            padding: 16px;
            text-align: center;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .cert-mini-blocked {
            border: 2px dashed #fca5a5;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            background: #fef2f2;
            color: #991b1b;
        }

        .sim-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* =========================================================
           3. SECTION SHELLS
        ========================================================= */
        .section {
            padding: 80px 0;
        }

        .section-surface {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        .section-kicker {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--brand-primary);
            margin-bottom: 8px;
        }

        .section-title {
            font-size: clamp(1.55rem, 2.6vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .section-sub {
            color: var(--text-secondary);
            max-width: 540px;
            font-size: 0.96rem;
        }

        /* =========================================================
           4. HOW IT WORKS: CONNECTED 4-STAGE STEPPER
        ========================================================= */
        .workflow-shell {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 28px;
            align-items: start;
        }

        .step-rail {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .step-node {
            width: 100%;
            text-align: left;
            background: var(--bg-main);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 18px 20px;
            display: grid;
            grid-template-columns: 44px 1fr auto;
            gap: 16px;
            align-items: center;
            transition: all 0.2s ease;
        }

        .step-node:hover {
            border-color: #7dd3fc;
            background: #f0f9ff;
        }

        .step-node.active {
            background: var(--bg-surface);
            border-color: var(--brand-primary);
            box-shadow: 0 10px 25px -8px rgba(2, 132, 199, 0.22);
        }

        .step-num-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bg-subtle);
            color: var(--text-secondary);
            display: grid;
            place-items: center;
            font-size: 1rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .step-node.active .step-num-circle {
            background: var(--brand-primary);
            color: #ffffff;
            box-shadow: 0 0 0 4px var(--brand-light);
        }

        .step-node-copy strong {
            display: block;
            font-size: 1rem;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .step-node-copy span {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .workflow-inspector {
            background: var(--sidebar-bg);
            color: #f8fafc;
            border-radius: var(--radius-lg);
            padding: 28px;
            position: sticky;
            top: 96px;
            box-shadow: var(--shadow-md);
        }

        .inspector-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .inspector-actor {
            font-size: 0.76rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }

        .inspector-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .inspector-desc {
            color: #cbd5e1;
            font-size: 0.92rem;
            margin-bottom: 20px;
        }

        .inspector-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 22px;
        }

        .inspector-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.87rem;
            color: #e2e8f0;
        }

        .inspector-list i {
            color: var(--accent-sky);
            margin-top: 4px;
        }

        .inspector-rule {
            background: var(--sidebar-hover);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 0.82rem;
            color: #cbd5e1;
        }

        .inspector-rule strong {
            color: #ffffff;
            display: block;
            margin-bottom: 4px;
        }

        /* =========================================================
           5. ROLE ECOSYSTEM SWITCHER (PESERTA, ASESOR, OPERATOR)
        ========================================================= */
        .role-switcher-wrap {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            display: grid;
            grid-template-columns: 320px 1fr;
        }

        .role-sidebar {
            background: var(--sidebar-bg);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }

        .role-menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--sidebar-text);
            font-weight: 700;
            padding: 0 12px 10px;
        }

        .role-tab-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 10px;
            color: var(--sidebar-text);
            text-align: left;
            transition: all 0.2s ease;
            margin-bottom: 6px;
        }

        .role-tab-btn:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }

        .role-tab-btn.active {
            background: var(--accent-blue);
            color: #ffffff;
        }

        .role-tab-btn .role-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .role-tab-btn strong {
            display: block;
            font-size: 0.92rem;
        }

        .role-tab-btn small {
            display: block;
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .role-sidebar-note {
            padding: 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            font-size: 0.79rem;
        }

        .role-panel-body {
            padding: 32px;
        }

        .role-panel {
            display: none;
            animation: fadeSlide 0.24s ease;
        }

        .role-panel.active {
            display: block;
        }

        .role-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
        }

        .role-feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .role-feature-item {
            background: var(--bg-main);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px;
        }

        .role-feature-item h4 {
            font-size: 0.92rem;
            color: var(--text-primary);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .role-feature-item h4 i {
            color: var(--brand-primary);
        }

        .role-feature-item p {
            font-size: 0.83rem;
            color: var(--text-secondary);
        }

        .role-pages-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .route-chip {
            font-size: 0.76rem;
            padding: 5px 11px;
            border-radius: 999px;
            background: var(--bg-subtle);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        /* =========================================================
           6. SCHEMES CATALOG SECTION
        ========================================================= */
        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-pill {
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
            color: var(--text-secondary);
            transition: all 0.18s ease;
        }

        .filter-pill.active,
        .filter-pill:hover {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .schemes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 20px;
        }

        .scheme-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .scheme-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: #bae6fd;
        }

        .scheme-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 10px;
        }

        .scheme-top h3 {
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .scheme-desc {
            font-size: 0.87rem;
            color: var(--text-secondary);
            margin-bottom: 14px;
        }

        .scheme-meta-box {
            background: var(--bg-main);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 16px;
            font-size: 0.82rem;
            color: var(--text-secondary);
        }

        .scheme-meta-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .quota-bar-track {
            height: 7px;
            width: 100%;
            background: var(--border-color);
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .quota-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--brand-primary), var(--accent-sky));
            border-radius: 999px;
        }

        .scheme-req-list {
            margin: 8px 0 0 16px;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .scheme-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 14px;
            border-top: 1px solid var(--bg-subtle);
        }

        /* =========================================================
           7. BENTO SYSTEM GUARANTEES + FAQ
        ========================================================= */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 18px;
        }

        .bento-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-sm);
        }

        .bento-span-7 {
            grid-column: span 7;
        }

        .bento-span-5 {
            grid-column: span 5;
        }

        .bento-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        .bento-card p {
            font-size: 0.88rem;
            color: var(--text-secondary);
        }

        .mini-stepper-visual {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 18px;
        }

        .mini-step-pill {
            padding: 10px 8px;
            border-radius: 8px;
            text-align: center;
            font-size: 0.74rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: var(--bg-main);
        }

        .mini-step-pill.done {
            background: var(--brand-light);
            border-color: #7dd3fc;
            color: var(--brand-hover);
        }

        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 860px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .faq-trigger {
            width: 100%;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            text-align: left;
            font-size: 0.96rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .faq-trigger i {
            color: var(--brand-primary);
            transition: transform 0.2s ease;
        }

        .faq-item.open .faq-trigger i {
            transform: rotate(180deg);
        }

        .faq-answer {
            display: none;
            padding: 0 22px 18px;
            font-size: 0.89rem;
            color: var(--text-secondary);
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        /* =========================================================
           8. CTA BANNER & FOOTER
        ========================================================= */
        .cta-banner {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
            color: #ffffff;
            border-radius: var(--radius-lg);
            padding: 44px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 24px;
            box-shadow: 0 18px 36px -10px rgba(2, 132, 199, 0.45);
        }

        .cta-banner h2 {
            font-size: clamp(1.45rem, 2.5vw, 1.95rem);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .cta-banner p {
            color: rgba(255, 255, 255, 0.9);
            max-width: 560px;
            font-size: 0.95rem;
        }

        .cta-banner-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-white {
            background: #ffffff;
            color: var(--brand-hover);
        }

        .btn-white:hover {
            background: #f0f9ff;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .site-footer {
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding: 42px 0;
            margin-top: 72px;
        }

        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 0.86rem;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */
        @media (max-width: 980px) {
            .hero-grid,
            .workflow-shell,
            .role-switcher-wrap {
                grid-template-columns: 1fr;
            }

            .bento-span-7,
            .bento-span-5 {
                grid-column: span 12;
            }

            .workflow-inspector {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .nav-links,
            .nav-actions {
                display: none;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .hero-section {
                padding: 36px 0 52px;
            }

            .hero-metrics {
                grid-template-columns: 1fr;
            }

            .sim-tabs {
                grid-template-columns: repeat(2, 1fr);
            }

            .role-feature-grid,
            .mini-stepper-visual {
                grid-template-columns: 1fr;
            }

            .cta-banner {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>
    <!-- TOP NAVBAR -->
    <header class="site-header">
        <div class="container nav-inner">
            <a href="/index.php?action=home" class="brand-mark">
                <div class="brand-icon">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <div class="brand-copy">
                    <strong>My Course</strong>
                    <span>Manajemen Sertikom • TRPL</span>
                </div>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#peran-pengguna">Peran Pengguna</a>
                <a href="#skema-sertifikasi">Skema Tersedia</a>
                <a href="#faq">FAQ</a>
            </nav>

            <div class="nav-actions">
                <?php if ($isLoggedIn): ?>
                    <a href="/index.php?action=<?= htmlspecialchars($dashboardAction, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard (<?= htmlspecialchars(ucfirst($userRole ?: 'Akun'), ENT_QUOTES, 'UTF-8'); ?>)
                    </a>
                    <a href="/index.php?action=logout" class="btn btn-outline">Keluar</a>
                <?php else: ?>
                    <a href="/index.php?action=login" class="btn btn-ghost">Masuk</a>
                    <a href="/index.php?action=register" class="btn btn-primary">
                        <i class="fa-solid fa-user-plus"></i> Daftar Peserta
                    </a>
                <?php endif; ?>
            </div>

            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <div class="mobile-drawer" id="mobileDrawer">
            <div class="mobile-drawer-links">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#peran-pengguna">Peran Pengguna</a>
                <a href="#skema-sertifikasi">Skema Tersedia</a>
                <a href="#faq">FAQ</a>
            </div>
            <div class="mobile-drawer-actions">
                <?php if ($isLoggedIn): ?>
                    <a href="/index.php?action=<?= htmlspecialchars($dashboardAction, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">Dashboard</a>
                    <a href="/index.php?action=logout" class="btn btn-outline">Keluar</a>
                <?php else: ?>
                    <a href="/index.php?action=login" class="btn btn-outline">Masuk</a>
                    <a href="/index.php?action=register" class="btn btn-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- HERO + INTERACTIVE LIVE SIMULATOR -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div>
                <div class="hero-eyebrow">
                    <span class="pulse-dot"></span>
                    <span>Politeknik Negeri Batam • Sistem Sertifikasi Kompetensi</span>
                </div>
                <h1 class="hero-title">
                    Dari Pendaftaran Hingga <span class="highlight">Sertifikat Resmi</span> dalam Satu Alur Terpadu.
                </h1>
                <p class="hero-desc">
                    <strong>My Course</strong> menghubungkan <strong>Peserta</strong>, <strong>Operator Jurusan</strong>, dan <strong>Asesor</strong> dalam satu alur kerja transparan—mulai dari unggah berkas, validasi kuota &amp; jadwal, penilaian objektif, hingga unduh sertifikat PDF bernomor resmi.
                </p>

                <div class="hero-cta-group">
                    <?php if ($isLoggedIn): ?>
                        <a href="/index.php?action=<?= htmlspecialchars($dashboardAction, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk ke Dashboard Saya
                        </a>
                    <?php else: ?>
                        <a href="/index.php?action=login" class="btn btn-primary">
                            <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Sistem
                        </a>
                    <?php endif; ?>
                    <a href="#cara-kerja" class="btn btn-outline">
                        <i class="fa-solid fa-diagram-project"></i> Pelajari Cara Kerja
                    </a>
                </div>

                <div class="hero-metrics">
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $statTotalSkema; ?> Skema</div>
                        <div class="metric-label">Sertifikasi Terjadwal</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $statTotalKuota; ?> Kursi</div>
                        <div class="metric-label">Sisa Kuota Tersedia</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val mono">&ge; 70 Poin</div>
                        <div class="metric-label">Standar Kelulusan Asesor</div>
                    </div>
                </div>
            </div>

            <!-- Interactive Mini-App Window -->
            <div class="sim-window" aria-label="Simulasi Interaktif Alur Sistem My Course">
                <div class="sim-titlebar">
                    <div class="sim-dots" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="sim-url mono">mycourse / alur-sertikom-interaktif</div>
                    <span class="sim-badge-live">SIMULASI LIVE</span>
                </div>

                <div class="sim-tabs" role="tablist">
                    <button type="button" class="sim-tab active" data-sim-target="0">
                        <span>01. Daftar</span>
                        <small>Peserta</small>
                    </button>
                    <button type="button" class="sim-tab" data-sim-target="1">
                        <span>02. Validasi</span>
                        <small>Operator</small>
                    </button>
                    <button type="button" class="sim-tab" data-sim-target="2">
                        <span>03. Penilaian</span>
                        <small>Asesor</small>
                    </button>
                    <button type="button" class="sim-tab" data-sim-target="3">
                        <span>04. Sertifikat</span>
                        <small>Hasil PDF</small>
                    </button>
                </div>

                <div class="sim-body">
                    <!-- Pane 1: Peserta Daftar -->
                    <div class="sim-pane active" data-sim-pane="0">
                        <div class="sim-card">
                            <div class="sim-card-head">
                                <div>
                                    <span style="font-size:0.72rem; color:var(--text-muted); font-weight:600;">SKEMA TERPILIH</span>
                                    <h3 style="font-size:1rem; margin-top:2px;">Rekayasa Perangkat Lunak</h3>
                                </div>
                                <span class="sim-pill pill-green"><i class="fa-solid fa-users"></i> Sisa Kuota: 21/35</span>
                            </div>
                            <p style="font-size:0.82rem; color:var(--text-secondary); margin-bottom:12px;">
                                Mahasiswa memilih skema dengan kuota aktif dan mengunggah kelengkapan (Pas Foto + KTM/KTP) dalam 1 file.
                            </p>
                            <div class="sim-file-drop uploaded" id="simFileToggle" title="Klik untuk simulasi pilih ulang berkas">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <i class="fa-solid fa-circle-check" style="color:var(--success); font-size:1.15rem;" id="simFileIcon"></i>
                                    <div>
                                        <strong style="display:block; font-size:0.82rem;" id="simFileName">berkas_rpl_4342601070.pdf</strong>
                                        <small style="color:var(--text-muted); font-size:0.74rem;">Format PDF/ZIP/RAR &bull; Maks. 5 MB</small>
                                    </div>
                                </div>
                                <span class="sim-pill pill-blue">Siap Kirim</span>
                            </div>
                        </div>
                        <div class="sim-footer">
                            <span>Langkah 1/4 &bull; Mengunci pengajuan ganda otomatis</span>
                            <button type="button" class="btn btn-primary" data-sim-next="1">
                                Lanjut ke Validasi <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Pane 2: Operator Validasi -->
                    <div class="sim-pane" data-sim-pane="1">
                        <div class="sim-card">
                            <div class="sim-card-head">
                                <div>
                                    <span style="font-size:0.72rem; color:var(--text-muted); font-weight:600;">VERIFIKASI OPERATOR JURUSAN</span>
                                    <h3 style="font-size:1rem; margin-top:2px;">Maulana Akram Alif <span class="mono" style="font-size:0.78rem; color:var(--text-muted);">(#4342601070)</span></h3>
                                </div>
                                <span class="sim-pill pill-green" id="simVerifBadge">Terverifikasi</span>
                            </div>

                            <div class="sim-row-grid">
                                <div>
                                    <strong style="font-size:0.82rem; display:block;">Status Berkas Persyaratan</strong>
                                    <small style="color:var(--text-muted); font-size:0.75rem;">Klik untuk simulasi status verifikasi operator</small>
                                </div>
                                <div class="sim-select-pills">
                                    <button type="button" class="sim-status-btn selected-ok" id="simBtnApprove">Terverifikasi</button>
                                    <button type="button" class="sim-status-btn" id="simBtnReject">Ditolak</button>
                                </div>
                            </div>

                            <div id="simScheduleBox" style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px; padding:10px 12px; font-size:0.8rem; color:var(--brand-hover);">
                                <i class="fa-solid fa-calendar-check"></i> <strong>Jadwal Asesmen:</strong> Gedung TA lt 8 &bull; 18 Des 2026 &bull; 12:00 WIB
                            </div>
                        </div>
                        <div class="sim-footer">
                            <span>Langkah 2/4 &bull; Operator mengatur jadwal &amp; asesor</span>
                            <button type="button" class="btn btn-primary" data-sim-next="2">
                                Lanjut ke Asesor <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Pane 3: Asesor Input Nilai -->
                    <div class="sim-pane" data-sim-pane="2">
                        <div class="sim-card">
                            <div class="sim-card-head">
                                <div>
                                    <span style="font-size:0.72rem; color:var(--text-muted); font-weight:600;">PANEL PENILAIAN ASESOR</span>
                                    <h3 style="font-size:1rem; margin-top:2px;">Input Nilai Akhir (0 &ndash; 100)</h3>
                                </div>
                                <span class="sim-pill pill-green" id="simScoreStatusBadge">
                                    <i class="fa-solid fa-circle-check"></i> LULUS
                                </span>
                            </div>

                            <div class="score-control-box">
                                <div style="display:flex; justify-content:space-between; align-items:baseline;">
                                    <span style="font-size:0.82rem; font-weight:600; color:var(--text-secondary);">Geser Nilai Asesmen:</span>
                                    <span class="mono" style="font-size:1.45rem; font-weight:800; color:var(--brand-primary);" id="simScoreDisplay">84</span>
                                </div>
                                <input type="range" min="0" max="100" value="84" class="score-slider" id="simScoreSlider" aria-label="Simulasi nilai asesor">
                                <div style="display:flex; justify-content:space-between; font-size:0.74rem; color:var(--text-muted);">
                                    <span>0 (Tidak Lulus)</span>
                                    <span>Batas Lulus: 70</span>
                                    <span>100 (Kompeten)</span>
                                </div>
                            </div>
                        </div>
                        <div class="sim-footer">
                            <span>Langkah 3/4 &bull; Status kelulusan dihitung otomatis</span>
                            <button type="button" class="btn btn-primary" data-sim-next="3">
                                Lihat Hasil Sertifikat <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Pane 4: Sertifikat Terbit -->
                    <div class="sim-pane" data-sim-pane="3">
                        <div class="sim-card" style="margin-bottom:14px;">
                            <div id="simCertApproved" class="cert-mini-frame">
                                <span class="sim-pill pill-green" style="margin-bottom:8px;"><i class="fa-solid fa-award"></i> SERTIFIKAT DITERBITKAN</span>
                                <h4 style="font-size:0.98rem; color:var(--text-primary);">Rekayasa Perangkat Lunak</h4>
                                <p style="font-size:0.8rem; color:var(--text-secondary); margin:4px 0 8px;">Diberikan kepada <strong>Maulana Akram Alif</strong> &bull; Nilai <strong class="mono" id="simCertScore">84</strong></p>
                                <div class="mono" style="font-size:0.72rem; color:var(--brand-hover); background:var(--brand-light); display:inline-block; padding:4px 10px; border-radius:6px;">
                                    No: 85/123/TRPL-BU/2026
                                </div>
                            </div>

                            <div id="simCertBlocked" class="cert-mini-blocked" style="display:none;">
                                <i class="fa-solid fa-lock fa-lg" style="margin-bottom:6px;"></i>
                                <h4 style="font-size:0.95rem;">Unduh Sertifikat Terkunci</h4>
                                <p style="font-size:0.8rem; margin-top:4px;">Nilai di bawah 70 (<strong class="mono" id="simBlockedScore">62</strong>) berstatus <strong>Tidak Lulus</strong>, sehingga sertifikat resmi tidak diterbitkan.</p>
                            </div>
                        </div>
                        <div class="sim-footer">
                            <span>Langkah 4/4 &bull; File PDF siap diunduh peserta</span>
                            <a href="/index.php?action=login" class="btn btn-primary">
                                Masuk Sekarang <i class="fa-solid fa-right-to-bracket"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS: 4-STAGE ARCHITECTURE -->
    <section class="section section-surface" id="cara-kerja">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Arsitektur Alur Kerja</span>
                    <h2 class="section-title">Bagaimana Website Ini Bekerja</h2>
                </div>
                <p class="section-sub">
                    Setiap pendaftaran melewati empat tahap terstruktur yang saling terhubung antar peran. Klik setiap tahap untuk melihat aturan sistemnya.
                </p>
            </div>

            <div class="workflow-shell">
                <div class="step-rail" id="workflowRail">
                    <button type="button" class="step-node active" data-step="0">
                        <div class="step-num-circle"><i class="fa-solid fa-file-pen"></i></div>
                        <div class="step-node-copy">
                            <strong>1. Pendaftaran &amp; Unggah Berkas</strong>
                            <span>Peserta memilih skema aktif &amp; mengirim dokumen persyaratan</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="1">
                        <div class="step-num-circle"><i class="fa-solid fa-user-check"></i></div>
                        <div class="step-node-copy">
                            <strong>2. Validasi Operator &amp; Penjadwalan</strong>
                            <span>Operator memeriksa berkas serta menetapkan jadwal &amp; asesor</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="2">
                        <div class="step-num-circle"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-node-copy">
                            <strong>3. Pelaksanaan Ujian &amp; Input Nilai</strong>
                            <span>Asesor menguji peserta sesuai jadwal lalu menginput nilai 0&ndash;100</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="3">
                        <div class="step-num-circle"><i class="fa-solid fa-award"></i></div>
                        <div class="step-node-copy">
                            <strong>4. Penerbitan &amp; Unduh Sertifikat</strong>
                            <span>Operator menerbitkan PDF bernomor resmi untuk peserta yang lulus</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>
                </div>

                <aside class="workflow-inspector" aria-live="polite">
                    <div class="inspector-meta">
                        <span class="mono" style="font-size:0.78rem; color:#94a3b8;" id="inspStageCode">TAHAP 01 / 04</span>
                        <span class="inspector-actor" id="inspActor">Aktor: Peserta / Mahasiswa</span>
                    </div>
                    <h3 class="inspector-title" id="inspTitle">Pendaftaran &amp; Unggah Berkas</h3>
                    <p class="inspector-desc" id="inspDesc">
                        Mahasiswa mendaftar akun dengan NIM, email, dan nomor telepon unik, lalu memilih skema sertifikasi yang kuotanya masih tersedia.
                    </p>
                    <ul class="inspector-list" id="inspBullets">
                        <li><i class="fa-solid fa-check"></i><span>Data diri (Nama, NIM, Email) terisi otomatis dari akun yang login.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Unggah 1 file gabungan (Pas Foto &amp; KTM/KTP) format PDF, ZIP, atau RAR maksimal 5 MB.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Progres langsung tercatat di stepper Dashboard Peserta &amp; Riwayat Pendaftaran.</span></li>
                    </ul>
                    <div class="inspector-rule">
                        <strong><i class="fa-solid fa-shield-halved" style="color:#38bdf8;"></i> Aturan Sistem:</strong>
                        <span id="inspRule">Selama masih ada pengajuan sertifikasi yang sedang berjalan, formulir pendaftaran baru terkunci otomatis agar peserta fokus menyelesaikan satu proses hingga tuntas.</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- ROLE ECOSYSTEM SWITCHER -->
    <section class="section" id="peran-pengguna">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Login Sesuai Peran</span>
                    <h2 class="section-title">Tiga Dashboard Khusus untuk Setiap Peran</h2>
                </div>
                <p class="section-sub">
                    Saat login di halaman masuk, sistem mengarahkan akun Anda secara otomatis ke dashboard yang sesuai dengan hak akses masing-masing peran.
                </p>
            </div>

            <div class="role-switcher-wrap">
                <div class="role-sidebar">
                    <div>
                        <div class="role-menu-label">Pilih Peran Sistem</div>
                        <button type="button" class="role-tab-btn active" data-role-tab="peserta">
                            <span class="role-icon"><i class="fa-solid fa-user-graduate"></i></span>
                            <span>
                                <strong>Peserta / Mahasiswa</strong>
                                <small>Daftar, Pantau &amp; Unduh PDF</small>
                            </span>
                        </button>
                        <button type="button" class="role-tab-btn" data-role-tab="asesor">
                            <span class="role-icon"><i class="fa-solid fa-user-tie"></i></span>
                            <span>
                                <strong>Asesor / Penguji</strong>
                                <small>Jadwal Ujian &amp; Input Nilai</small>
                            </span>
                        </button>
                        <button type="button" class="role-tab-btn" data-role-tab="operator">
                            <span class="role-icon"><i class="fa-solid fa-user-shield"></i></span>
                            <span>
                                <strong>Operator / Admin Jurusan</strong>
                                <small>Validasi, Rekap &amp; Sertifikat</small>
                            </span>
                        </button>
                    </div>

                    <div class="role-sidebar-note">
                        <strong style="color:#ffffff; display:block; margin-bottom:4px;"><i class="fa-solid fa-circle-info" style="color:#38bdf8;"></i> Catatan Akses</strong>
                        Akun Peserta dapat dibuat langsung lewat menu Register. Akun Asesor &amp; Operator masuk menggunakan role masing-masing pada form Login.
                    </div>
                </div>

                <div class="role-panel-body">
                    <!-- Role: Peserta -->
                    <div class="role-panel active" data-role-panel="peserta">
                        <div class="role-panel-head">
                            <div>
                                <span class="sim-pill pill-blue" style="margin-bottom:8px;">ROLE: PESERTA</span>
                                <h3 style="font-size:1.35rem; font-weight:700;">Ruang Kerja Mahasiswa &amp; Peserta</h3>
                                <p style="color:var(--text-secondary); font-size:0.9rem;">Memantau seluruh perjalanan sertifikasi dari pendaftaran hingga sertifikat terbit.</p>
                            </div>
                            <a href="/index.php?action=login&role=peserta" class="btn btn-primary">
                                Masuk sebagai Peserta <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="role-feature-grid">
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-chart-pie"></i> Stepper Progres Real-Time</h4>
                                <p>Melihat posisi terkini di 4 tahapan (Pendaftaran, Validasi, Ujian Seleksi, Hasil) serta total kuota aktif.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-cloud-arrow-up"></i> Formulir Pendaftaran Terintegrasi</h4>
                                <p>Memilih skema berkuota dan mengunggah berkas kelengkapan (PDF/ZIP/RAR maks. 5 MB) dengan validasi ukuran otomatis.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-clock-rotate-left"></i> Riwayat &amp; Catatan Verifikasi</h4>
                                <p>Memeriksa status Pending, Terverifikasi, atau Ditolak beserta alasan dari operator bila berkas perlu diperbaiki.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-file-arrow-down"></i> Hasil Asesmen &amp; Unduh PDF</h4>
                                <p>Melihat nilai akhir dan mengunduh dokumen sertifikat resmi begitu dinyatakan Lulus dan sertifikat diterbitkan.</p>
                            </div>
                        </div>

                        <div class="role-pages-strip">
                            <span style="font-size:0.78rem; font-weight:600; color:var(--text-muted);">Halaman di Dashboard:</span>
                            <span class="route-chip">Dashboard</span>
                            <span class="route-chip">Pendaftaran</span>
                            <span class="route-chip">Riwayat Pendaftaran</span>
                            <span class="route-chip">Hasil Asesmen</span>
                        </div>
                    </div>

                    <!-- Role: Asesor -->
                    <div class="role-panel" data-role-panel="asesor">
                        <div class="role-panel-head">
                            <div>
                                <span class="sim-pill pill-blue" style="margin-bottom:8px;">ROLE: ASESOR</span>
                                <h3 style="font-size:1.35rem; font-weight:700;">Ruang Kerja Asesor &amp; Penguji</h3>
                                <p style="color:var(--text-secondary); font-size:0.9rem;">Mengelola jadwal pengujian yang ditugaskan serta menilai kompetensi peserta secara objektif.</p>
                            </div>
                            <a href="/index.php?action=login&role=asesor" class="btn btn-primary">
                                Masuk sebagai Asesor <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="role-feature-grid">
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-calendar-days"></i> Ringkasan &amp; Semua Jadwal</h4>
                                <p>Melihat jumlah jadwal, total peserta terdaftar, serta jadwal terdekat lengkap dengan tanggal, waktu, tempat, dan status.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-sliders"></i> Input Nilai &amp; Status Otomatis</h4>
                                <p>Mengisi nilai 0&ndash;100 pada modal penilaian; sistem otomatis menentukan Lulus (&ge; 70) atau Tidak Lulus (&lt; 70).</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-list-check"></i> Antrean Belum Dinilai</h4>
                                <p>Memisahkan peserta yang sudah dan belum dinilai agar tidak ada peserta yang terlewat setelah sesi asesmen.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-pen-ruler"></i> Riwayat &amp; Pembaruan Nilai</h4>
                                <p>Meninjau dan memperbarui nilai peserta melalui halaman Riwayat Penilaian secara terstruktur.</p>
                            </div>
                        </div>

                        <div class="role-pages-strip">
                            <span style="font-size:0.78rem; font-weight:600; color:var(--text-muted);">Halaman di Dashboard:</span>
                            <span class="route-chip">Dashboard Assessor</span>
                            <span class="route-chip">Semua Jadwal</span>
                            <span class="route-chip">Riwayat Penilaian</span>
                        </div>
                    </div>

                    <!-- Role: Operator -->
                    <div class="role-panel" data-role-panel="operator">
                        <div class="role-panel-head">
                            <div>
                                <span class="sim-pill pill-blue" style="margin-bottom:8px;">ROLE: OPERATOR</span>
                                <h3 style="font-size:1.35rem; font-weight:700;">Ruang Kerja Operator / Admin Jurusan</h3>
                                <p style="color:var(--text-secondary); font-size:0.9rem;">Mengorkestrasi seluruh administrasi sertikom mulai dari verifikasi berkas sampai penerbitan sertifikat.</p>
                            </div>
                            <a href="/index.php?action=login&role=operator" class="btn btn-primary">
                                Masuk sebagai Operator <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="role-feature-grid">
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-file-shield"></i> Verifikasi Berkas &amp; Catatan</h4>
                                <p>Memeriksa file berkas peserta lalu menetapkan status Terverifikasi atau Ditolak lengkap dengan catatan alasan.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-calendar-plus"></i> Input Jadwal &amp; Skema Sertikom</h4>
                                <p>Menentukan nama jadwal, ruang/tempat, tanggal, jam, asesor penguji, deskripsi skema, persyaratan, dan kuota.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-file-pdf"></i> Rekapitulasi &amp; Ekspor PDF</h4>
                                <p>Memantau jumlah pendaftar, peserta lulus, dan gagal per skema sekaligus mengekspor laporan rekap ke format PDF.</p>
                            </div>
                            <div class="role-feature-item">
                                <h4><i class="fa-solid fa-certificate"></i> Penerbitan Nomor &amp; File Sertifikat</h4>
                                <p>Mengunggah file sertifikat PDF dan menetapkan nomor sertifikat unik bagi peserta yang telah dinyatakan Lulus.</p>
                            </div>
                        </div>

                        <div class="role-pages-strip">
                            <span style="font-size:0.78rem; font-weight:600; color:var(--text-muted);">Halaman di Dashboard:</span>
                            <span class="route-chip">Dashboard Operator</span>
                            <span class="route-chip">Riwayat Validasi</span>
                            <span class="route-chip">Riwayat Jadwal</span>
                            <span class="route-chip">Riwayat Sertifikasi</span>
                            <span class="route-chip">Riwayat Sertifikat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AVAILABLE SCHEMES -->
    <section class="section section-surface" id="skema-sertifikasi">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Katalog Kompetensi</span>
                    <h2 class="section-title">Skema Sertifikasi yang Dikelola Sistem</h2>
                </div>
                <div class="filter-pills" id="schemeFilters">
                    <button type="button" class="filter-pill active" data-filter="all">Semua Skema</button>
                    <button type="button" class="filter-pill" data-filter="available">Kuota Tersedia</button>
                    <button type="button" class="filter-pill" data-filter="full">Kuota Penuh</button>
                </div>
            </div>

            <div class="schemes-grid" id="schemesGrid">
                <?php foreach ($displaySchemes as $scheme):
                    $kuota = max(1, (int) $scheme['kuota']);
                    $terdaftar = max(0, (int) $scheme['terdaftar']);
                    $isFull = $terdaftar >= $kuota;
                    $percent = min(100, (int) round(($terdaftar / $kuota) * 100));
                    $reqs = array_values(array_filter(array_map('trim', preg_split('/[.,\r\n]+/', $scheme['persyaratan']))));
                ?>
                    <article class="scheme-card" data-status="<?= $isFull ? 'full' : 'available'; ?>">
                        <div>
                            <div class="scheme-top">
                                <h3><?= htmlspecialchars($scheme['nama'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <?php if ($isFull): ?>
                                    <span class="sim-pill pill-red">Ditutup</span>
                                <?php else: ?>
                                    <span class="sim-pill pill-green">Aktif</span>
                                <?php endif; ?>
                            </div>
                            <p class="scheme-desc"><?= htmlspecialchars($scheme['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></p>

                            <div class="scheme-meta-box">
                                <div class="scheme-meta-row">
                                    <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($scheme['tanggal'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($scheme['waktu'], ENT_QUOTES, 'UTF-8'); ?> WIB</span>
                                </div>
                                <div class="quota-bar-track">
                                    <div class="quota-bar-fill" style="width: <?= $percent; ?>%;"></div>
                                </div>
                                <div style="display:flex; justify-content:space-between; font-size:0.76rem; color:var(--text-muted);">
                                    <span>Keterisian Kuota</span>
                                    <strong class="mono"><?= $terdaftar; ?> / <?= $kuota; ?></strong>
                                </div>

                                <?php if (!empty($reqs)): ?>
                                    <ul class="scheme-req-list">
                                        <?php foreach (array_slice($reqs, 0, 3) as $req): ?>
                                            <li><?= htmlspecialchars($req, ENT_QUOTES, 'UTF-8'); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="scheme-foot">
                            <span style="font-size:0.82rem; font-weight:600; color:<?= $isFull ? 'var(--danger)' : 'var(--success-text)'; ?>;">
                                <i class="fa-solid fa-users"></i> <?= max(0, $kuota - $terdaftar); ?> slot tersisa
                            </span>
                            <?php if ($isFull): ?>
                                <span class="btn btn-outline" style="opacity:0.55; cursor:not-allowed;">Kuota Penuh</span>
                            <?php elseif ($isLoggedIn && $userRole === 'peserta' && $scheme['id'] > 0): ?>
                                <a href="/index.php?action=pendaftaran&id=<?= (int) $scheme['id']; ?>" class="btn btn-primary">Daftar Sekarang</a>
                            <?php else: ?>
                                <a href="/index.php?action=login&role=peserta" class="btn btn-primary">Masuk &amp; Daftar</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- BENTO GUARANTEES -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Keandalan Sistem</span>
                    <h2 class="section-title">Dirancang Agar Tidak Ada Tahap yang Terlewat</h2>
                </div>
            </div>

            <div class="bento-grid">
                <div class="bento-card bento-span-7">
                    <span class="sim-pill pill-blue" style="margin-bottom:10px;">PELACAKAN OTOMATIS</span>
                    <h3>Stepper Progres 4 Tahap di Dashboard Peserta</h3>
                    <p>Peserta tidak perlu menebak status pengajuan. Sistem membaca posisi tahapan secara otomatis mulai dari pendaftaran, validasi operator, jadwal asesmen, hingga hasil akhir.</p>
                    <div class="mini-stepper-visual">
                        <div class="mini-step-pill done"><i class="fa-solid fa-check"></i> 1. Daftar</div>
                        <div class="mini-step-pill done"><i class="fa-solid fa-check"></i> 2. Validasi</div>
                        <div class="mini-step-pill done"><i class="fa-solid fa-pen"></i> 3. Asesmen</div>
                        <div class="mini-step-pill">4. Sertifikat</div>
                    </div>
                </div>

                <div class="bento-card bento-span-5">
                    <span class="sim-pill pill-green" style="margin-bottom:10px;">INTEGRITAS DATA</span>
                    <h3>Validasi Duplikasi &amp; Kunci Proses Aktif</h3>
                    <p>Pendaftaran akun memeriksa keunikan NIM, email, dan nomor telepon. Saat satu proses sertifikasi sedang berlangsung, pengajuan baru dikunci otomatis hingga selesai.</p>
                </div>

                <div class="bento-card bento-span-5">
                    <span class="sim-pill pill-amber" style="margin-bottom:10px;">SINKRONISASI JADWAL</span>
                    <h3>Status Jadwal Berubah Sesuai Tanggal</h3>
                    <p>Jadwal ujian tersinkron otomatis ke status <strong>Terjadwal</strong>, <strong>Berlangsung</strong>, atau <strong>Selesai</strong>, sehingga hanya jadwal aktif yang tampil saat pendaftaran.</p>
                </div>

                <div class="bento-card bento-span-7">
                    <span class="sim-pill pill-blue" style="margin-bottom:10px;">DOKUMEN RESMI</span>
                    <h3>Rekapitulasi Operator &amp; Unduh Sertifikat Terproteksi</h3>
                    <p>Operator dapat mengekspor rekapitulasi pendaftar, lulus, dan gagal per skema ke PDF, serta mengunggah sertifikat bernomor resmi yang hanya terbuka bagi peserta berstatus <strong>Lulus</strong>.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section section-surface" id="faq">
        <div class="container">
            <div class="section-head" style="justify-content:center; text-align:center;">
                <div>
                    <span class="section-kicker">Pertanyaan Umum</span>
                    <h2 class="section-title">Hal yang Sering Ditanyakan</h2>
                </div>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button type="button" class="faq-trigger">
                        <span>Bagaimana alur memulai pendaftaran sertifikasi untuk mahasiswa?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Buat akun baru melalui halaman <strong>Register</strong> dengan NIM, email, dan nomor telepon aktif, lalu login sebagai <strong>Peserta / Mahasiswa</strong>. Pilih skema sertifikasi yang kuotanya tersedia di dashboard dan unggah berkas persyaratan.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Dokumen apa saja yang perlu diunggah saat mendaftar?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Scan pas foto dan scan KTM/KTP digabung menjadi satu berkas dalam format <strong>PDF, ZIP, atau RAR</strong> dengan ukuran maksimal <strong>5 MB</strong>.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Berapa nilai minimal untuk dinyatakan lulus dan mendapat sertifikat?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Asesor menginput nilai akhir dalam rentang 0&ndash;100. Peserta dinyatakan <strong>Lulus</strong> apabila memperoleh nilai <strong>&ge; 70</strong>. Setelah Operator mengunggah PDF sertifikat, tombol unduh akan aktif di menu <em>Hasil Asesmen</em>.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Bagaimana jika berkas pendaftaran ditolak oleh Operator?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Operator akan menuliskan catatan alasan penolakan yang dapat dilihat peserta pada menu <strong>Riwayat Pendaftaran</strong> agar peserta mengetahui kendala berkasnya.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA BANNER -->
    <section class="section" style="padding-bottom:0;">
        <div class="container">
            <div class="cta-banner">
                <div>
                    <h2>Siap Mengakses Sistem Manajemen Sertikom?</h2>
                    <p>Masuk sesuai peran Anda (Peserta, Asesor, atau Operator) untuk langsung mengelola pendaftaran, penilaian, dan sertifikat kompetensi.</p>
                </div>
                <div class="cta-banner-actions">
                    <?php if ($isLoggedIn): ?>
                        <a href="/index.php?action=<?= htmlspecialchars($dashboardAction, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-white">
                            <i class="fa-solid fa-gauge-high"></i> Buka Dashboard Sekarang
                        </a>
                    <?php else: ?>
                        <a href="/index.php?action=login" class="btn btn-white">
                            <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Form Login
                        </a>
                        <a href="/index.php?action=register" class="btn btn-glass">
                            <i class="fa-solid fa-user-plus"></i> Daftar Akun Peserta
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong style="color:#ffffff; font-size:1rem;">My Course &mdash; Sistem Informasi Manajemen Sertikom</strong>
                <p style="font-size:0.82rem; margin-top:4px;">&copy; 2026 Politeknik Negeri Batam - Program Studi TRPL</p>
            </div>
            <div class="footer-links">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#peran-pengguna">Peran Sistem</a>
                <a href="#skema-sertifikasi">Skema</a>
                <a href="/index.php?action=login">Login</a>
                <a href="/index.php?action=register">Register</a>
            </div>
        </div>
    </footer>

    <script>
        // 1. Mobile Navigation Drawer
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        if (mobileMenuBtn && mobileDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileDrawer.classList.toggle('open');
            });
            mobileDrawer.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => mobileDrawer.classList.remove('open'));
            });
        }

        // 2. Interactive Hero Simulator
        const simTabs = document.querySelectorAll('[data-sim-target]');
        const simPanes = document.querySelectorAll('[data-sim-pane]');

        function setSimStep(index) {
            simTabs.forEach((tab) => {
                tab.classList.toggle('active', Number(tab.dataset.simTarget) === index);
            });
            simPanes.forEach((pane) => {
                pane.classList.toggle('active', Number(pane.dataset.simPane) === index);
            });
        }

        simTabs.forEach((tab) => {
            tab.addEventListener('click', () => setSimStep(Number(tab.dataset.simTarget)));
        });

        document.querySelectorAll('[data-sim-next]').forEach((btn) => {
            btn.addEventListener('click', () => setSimStep(Number(btn.dataset.simNext)));
        });

        // Simulator Stage 1: Toggle sample file name
        const simFileToggle = document.getElementById('simFileToggle');
        const simFileName = document.getElementById('simFileName');
        const sampleFiles = ['berkas_rpl_4342601070.pdf', 'ktm_pasfoto_4342601070.zip'];
        let fileIdx = 0;
        if (simFileToggle && simFileName) {
            simFileToggle.addEventListener('click', () => {
                fileIdx = (fileIdx + 1) % sampleFiles.length;
                simFileName.textContent = sampleFiles[fileIdx];
            });
        }

        // Simulator Stage 2: Operator approve/reject toggle
        const simBtnApprove = document.getElementById('simBtnApprove');
        const simBtnReject = document.getElementById('simBtnReject');
        const simVerifBadge = document.getElementById('simVerifBadge');
        const simScheduleBox = document.getElementById('simScheduleBox');

        if (simBtnApprove && simBtnReject && simVerifBadge && simScheduleBox) {
            simBtnApprove.addEventListener('click', () => {
                simBtnApprove.classList.add('selected-ok');
                simBtnReject.classList.remove('selected-no');
                simVerifBadge.className = 'sim-pill pill-green';
                simVerifBadge.textContent = 'Terverifikasi';
                simScheduleBox.style.background = '#f0f9ff';
                simScheduleBox.style.borderColor = '#bae6fd';
                simScheduleBox.style.color = '#0369a1';
                simScheduleBox.innerHTML = '<i class="fa-solid fa-calendar-check"></i> <strong>Jadwal Asesmen:</strong> Gedung TA lt 8 &bull; 18 Des 2026 &bull; 12:00 WIB';
            });

            simBtnReject.addEventListener('click', () => {
                simBtnReject.classList.add('selected-no');
                simBtnApprove.classList.remove('selected-ok');
                simVerifBadge.className = 'sim-pill pill-red';
                simVerifBadge.textContent = 'Ditolak';
                simScheduleBox.style.background = '#fef2f2';
                simScheduleBox.style.borderColor = '#fecaca';
                simScheduleBox.style.color = '#b91c1c';
                simScheduleBox.innerHTML = '<i class="fa-solid fa-comment-dots"></i> <strong>Catatan Operator:</strong> Scan KTM kurang jelas, silakan periksa kembali di Riwayat.';
            });
        }

        // Simulator Stage 3 -> 4: Live Score Threshold (>= 70)
        const simScoreSlider = document.getElementById('simScoreSlider');
        const simScoreDisplay = document.getElementById('simScoreDisplay');
        const simScoreStatusBadge = document.getElementById('simScoreStatusBadge');
        const simCertApproved = document.getElementById('simCertApproved');
        const simCertBlocked = document.getElementById('simCertBlocked');
        const simCertScore = document.getElementById('simCertScore');
        const simBlockedScore = document.getElementById('simBlockedScore');

        function syncScoreUI(val) {
            const score = Number(val);
            const passed = score >= 70;
            if (simScoreDisplay) simScoreDisplay.textContent = score;
            if (simScoreStatusBadge) {
                simScoreStatusBadge.className = passed ? 'sim-pill pill-green' : 'sim-pill pill-red';
                simScoreStatusBadge.innerHTML = passed
                    ? '<i class="fa-solid fa-circle-check"></i> LULUS'
                    : '<i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS';
            }
            if (simCertApproved && simCertBlocked) {
                simCertApproved.style.display = passed ? 'block' : 'none';
                simCertBlocked.style.display = passed ? 'none' : 'block';
            }
            if (simCertScore) simCertScore.textContent = score;
            if (simBlockedScore) simBlockedScore.textContent = score;
        }

        if (simScoreSlider) {
            simScoreSlider.addEventListener('input', (e) => syncScoreUI(e.target.value));
            syncScoreUI(simScoreSlider.value);
        }

        // 3. Interactive 4-Step Workflow Inspector
        const workflowData = [
            {
                code: 'TAHAP 01 / 04',
                actor: 'Aktor: Peserta / Mahasiswa',
                title: 'Pendaftaran & Unggah Berkas',
                desc: 'Mahasiswa mendaftar akun dengan NIM, email, dan nomor telepon unik, lalu memilih skema sertifikasi yang kuotanya masih tersedia.',
                bullets: [
                    'Data diri (Nama, NIM, Email) terisi otomatis dari akun yang login.',
                    'Unggah 1 file gabungan (Pas Foto & KTM/KTP) format PDF, ZIP, atau RAR maksimal 5 MB.',
                    'Progres langsung tercatat di stepper Dashboard Peserta & Riwayat Pendaftaran.'
                ],
                rule: 'Selama masih ada pengajuan sertifikasi yang sedang berjalan, formulir pendaftaran baru terkunci otomatis agar peserta fokus menyelesaikan satu proses hingga tuntas.'
            },
            {
                code: 'TAHAP 02 / 04',
                actor: 'Aktor: Operator / Admin Jurusan',
                title: 'Validasi Operator & Penjadwalan',
                desc: 'Operator jurusan memeriksa berkas yang masuk dan memastikan skema memiliki jadwal serta asesor penguji yang siap bertugas.',
                bullets: [
                    'Operator meninjau berkas PDF peserta dan mengubah status menjadi Terverifikasi atau Ditolak.',
                    'Jika ditolak, operator mengisi catatan alasan yang tampil langsung di riwayat peserta.',
                    'Jadwal ujian mencakup nama jadwal, waktu, tempat ruangan, tanggal, serta penugasan Asesor.'
                ],
                rule: 'Status jadwal tersinkronisasi otomatis menjadi Terjadwal, Berlangsung, atau Selesai sesuai tanggal pelaksanaan.'
            },
            {
                code: 'TAHAP 03 / 04',
                actor: 'Aktor: Asesor / Penguji',
                title: 'Pelaksanaan Ujian & Input Nilai',
                desc: 'Asesor memantau jadwal terdekat dan daftar peserta yang ditugaskan, lalu memasukkan nilai akhir setelah asesmen selesai.',
                bullets: [
                    'Dashboard Asesor menampilkan ringkasan jumlah jadwal, peserta terdaftar, sudah dinilai, dan belum dinilai.',
                    'Form penilaian menerima angka 0 sampai 100 dan langsung menghitung status kelulusan.',
                    'Asesor dapat meninjau ulang atau memperbarui nilai pada menu Riwayat Penilaian.'
                ],
                rule: 'Batas kelulusan sistem adalah nilai 70. Nilai >= 70 otomatis berstatus Lulus, sedangkan < 70 berstatus Tidak Lulus.'
            },
            {
                code: 'TAHAP 04 / 04',
                actor: 'Aktor: Operator & Peserta',
                title: 'Penerbitan & Unduh Sertifikat',
                desc: 'Untuk peserta yang dinyatakan lulus, Operator mengunggah file sertifikat PDF beserta nomor sertifikat resmi agar dapat diunduh peserta.',
                bullets: [
                    'Peserta melihat nilai akhir dan status kelulusan di menu Hasil Asesmen.',
                    'Tombol Unduh Sertifikat (PDF) aktif secara otomatis apabila status Lulus dan file telah diterbitkan.',
                    'Operator juga dapat mengekspor rekapitulasi pendaftar, lulus, dan gagal per skema dalam bentuk PDF.'
                ],
                rule: 'Peserta berstatus Tidak Lulus atau yang sertifikatnya belum diunggah Operator tidak dapat mengunduh dokumen sertifikat.'
            }
        ];

        const stepNodes = document.querySelectorAll('#workflowRail .step-node');
        const inspStageCode = document.getElementById('inspStageCode');
        const inspActor = document.getElementById('inspActor');
        const inspTitle = document.getElementById('inspTitle');
        const inspDesc = document.getElementById('inspDesc');
        const inspBullets = document.getElementById('inspBullets');
        const inspRule = document.getElementById('inspRule');

        stepNodes.forEach((node) => {
            node.addEventListener('click', () => {
                const idx = Number(node.dataset.step);
                const data = workflowData[idx];
                if (!data) return;

                stepNodes.forEach((n) => n.classList.remove('active'));
                node.classList.add('active');

                inspStageCode.textContent = data.code;
                inspActor.textContent = data.actor;
                inspTitle.textContent = data.title;
                inspDesc.textContent = data.desc;
                inspRule.textContent = data.rule;
                inspBullets.innerHTML = data.bullets
                    .map((b) => `<li><i class="fa-solid fa-check"></i><span>${b}</span></li>`)
                    .join('');
            });
        });

        // 4. Role Ecosystem Switcher
        const roleTabBtns = document.querySelectorAll('[data-role-tab]');
        const rolePanels = document.querySelectorAll('[data-role-panel]');

        roleTabBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.roleTab;
                roleTabBtns.forEach((b) => b.classList.toggle('active', b.dataset.roleTab === target));
                rolePanels.forEach((p) => p.classList.toggle('active', p.dataset.rolePanel === target));
            });
        });

        // 5. Scheme Availability Filter
        const filterBtns = document.querySelectorAll('#schemeFilters .filter-pill');
        const schemeCards = document.querySelectorAll('#schemesGrid .scheme-card');

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                filterBtns.forEach((b) => b.classList.toggle('active', b === btn));
                schemeCards.forEach((card) => {
                    const match = filter === 'all' || card.dataset.status === filter;
                    card.style.display = match ? 'flex' : 'none';
                });
            });
        });

        // 6. FAQ Accordion
        document.querySelectorAll('.faq-trigger').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const item = trigger.closest('.faq-item');
                const isOpen = item.classList.contains('open');
                document.querySelectorAll('.faq-item').forEach((el) => el.classList.remove('open'));
                if (!isOpen) item.classList.add('open');
            });
        });
    </script>
</body>

</html>
