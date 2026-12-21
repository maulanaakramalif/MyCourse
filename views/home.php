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
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .metric-box .metric-val {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.25;
        }

        .metric-box .metric-label {
            font-size: 0.76rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 3px;
        }

        /* =========================================================
           MULTI-DEVICE INTERACTIVE SHOWCASE (DESKTOP + MOBILE)
        ========================================================= */
        .device-stage-wrap {
            position: relative;
            padding: 20px 8px 10px;
            perspective: 1200px;
        }

        .device-studio-bg {
            position: relative;
            min-height: 430px;
            border-radius: 26px;
            background:
                radial-gradient(circle at 72% 28%, rgba(56, 189, 248, 0.34), transparent 56%),
                linear-gradient(155deg, #e0f2fe 0%, #bae6fd 52%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            box-shadow: 0 26px 50px -18px rgba(2, 132, 199, 0.25);
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
            padding: 28px 22px 62px 22px;
            overflow: visible;
        }

        .device-studio-bg::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 76px;
            border-radius: 0 0 26px 26px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.42), rgba(248, 250, 252, 0.78));
            border-top: 1px solid rgba(255, 255, 255, 0.65);
            pointer-events: none;
        }

        /* Floating role label pill */
        .stage-floating-tag {
            position: absolute;
            top: 16px;
            left: 18px;
            z-index: 6;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(2, 132, 199, 0.2);
            color: var(--brand-hover);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            box-shadow: 0 8px 18px -6px rgba(15, 23, 42, 0.14);
        }

        /* Tablet background silhouette for subtle depth like reference */
        .mockup-tablet-bg {
            position: absolute;
            top: 26px;
            left: 28px;
            width: 42%;
            height: 66%;
            background: #0f172a;
            border-radius: 16px;
            padding: 10px 8px;
            box-shadow: 0 20px 36px -14px rgba(15, 23, 42, 0.32);
            z-index: 1;
            transform: translateZ(0);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .mockup-tablet-screen {
            width: 100%;
            height: 100%;
            background: #f8fafc;
            border-radius: 9px;
            padding: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .tablet-mini-bar {
            height: 16px;
            border-radius: 5px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            display: flex;
            align-items: center;
            padding: 0 7px;
            gap: 5px;
            color: #fff;
            font-size: 0.56rem;
            font-weight: 700;
        }

        .tablet-mini-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
        }

        .tablet-mini-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 6px;
            font-size: 0.55rem;
            color: #334155;
        }

        .tablet-mini-card strong {
            display: block;
            font-size: 0.68rem;
            color: #0f172a;
        }

        /* Laptop (Desktop) Foreground Right */
        .mockup-laptop {
            position: relative;
            z-index: 3;
            width: 82%;
            transform-style: preserve-3d;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), filter 0.25s ease;
            cursor: pointer;
        }

        .mockup-laptop.is-focused {
            z-index: 5;
            filter: drop-shadow(0 24px 36px rgba(15, 23, 42, 0.28));
        }

        .laptop-lid {
            background: #0f172a;
            border-radius: 14px 14px 4px 4px;
            padding: 12px 10px 10px;
            border: 1px solid #334155;
            box-shadow: 0 18px 40px -14px rgba(15, 23, 42, 0.42);
            position: relative;
        }

        .laptop-cam {
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #475569;
        }

        .laptop-screen {
            background: #f8fafc;
            border-radius: 6px;
            overflow: hidden;
            aspect-ratio: 16 / 10.6;
            display: flex;
            flex-direction: column;
            border: 1px solid #1e293b;
        }

        .laptop-base {
            position: relative;
            width: 110%;
            margin-left: -5%;
            height: 11px;
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 68%, #94a3b8 100%);
            border-radius: 0 0 14px 14px;
            box-shadow: 0 10px 22px -6px rgba(15, 23, 42, 0.38);
        }

        .laptop-base::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 64px;
            height: 4px;
            border-radius: 0 0 6px 6px;
            background: #94a3b8;
        }

        /* Smartphone (Mobile) Foreground Left */
        .mockup-phone {
            position: absolute;
            left: 10px;
            bottom: 30px;
            z-index: 6;
            width: 148px;
            background: #0f172a;
            border-radius: 22px;
            padding: 8px 6px;
            border: 2px solid #334155;
            box-shadow: 0 22px 42px -10px rgba(15, 23, 42, 0.45);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
            cursor: pointer;
        }

        .mockup-phone.is-focused {
            z-index: 7;
            transform: translateY(-6px) scale(1.04);
            box-shadow: 0 26px 46px -10px rgba(2, 132, 199, 0.45);
        }

        .phone-notch {
            width: 44px;
            height: 7px;
            background: #1e293b;
            border-radius: 999px;
            margin: 0 auto 6px;
        }

        .phone-screen {
            background: #f8fafc;
            border-radius: 14px;
            overflow: hidden;
            height: 230px;
            display: flex;
            flex-direction: column;
            border: 1px solid #1e293b;
        }

        .phone-home-bar {
            width: 42px;
            height: 3px;
            border-radius: 999px;
            background: #475569;
            margin: 6px auto 1px;
        }

        /* Inside Desktop App Frame */
        .mini-app {
            display: grid;
            grid-template-columns: 92px 1fr;
            height: 100%;
            font-size: 0.62rem;
        }

        .mini-sidebar {
            background: #0f172a;
            color: #94a3b8;
            padding: 8px 6px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .mini-brand {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.6rem;
            padding: 0 2px 6px;
            margin-bottom: 2px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
        }

        .mini-brand i {
            color: #38bdf8;
        }

        .mini-nav-item {
            padding: 4px 6px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.55rem;
            white-space: nowrap;
            cursor: pointer;
            transition: background 0.16s ease, color 0.16s ease;
        }

        .mini-nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }

        .mini-nav-item.active {
            background: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        .mini-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: #f8fafc;
        }

        .mini-topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 7px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            color: #0f172a;
            font-size: 0.64rem;
        }

        .mini-avatar {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 0.52rem;
            font-weight: 700;
        }

        .mini-content {
            padding: 9px 10px;
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
            overflow: hidden;
        }

        .mini-hero-strip {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            border-radius: 7px;
            padding: 8px 10px;
        }

        .mini-hero-strip strong {
            display: block;
            font-size: 0.68rem;
            line-height: 1.25;
        }

        .mini-hero-strip span {
            font-size: 0.55rem;
            opacity: 0.9;
        }

        .mini-stepper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
        }

        .mini-step-btn {
            padding: 4px 2px;
            border-radius: 5px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 0.52rem;
            font-weight: 700;
            text-align: center;
            transition: all 0.18s ease;
        }

        .mini-step-btn.done {
            background: #e0f2fe;
            border-color: #7dd3fc;
            color: #0369a1;
        }

        .mini-step-btn.current {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.35);
        }

        .mini-cards-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .mini-scheme-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 7px;
        }

        .mini-scheme-card strong {
            display: block;
            font-size: 0.6rem;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .mini-scheme-card small {
            font-size: 0.53rem;
            color: #64748b;
            display: block;
        }

        .mini-badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 0.5rem;
            font-weight: 700;
        }

        .mini-badge.ok {
            background: #dcfce7;
            color: #15803d;
        }

        .mini-badge.warn {
            background: #fef3c7;
            color: #b45309;
        }

        .mini-badge.err {
            background: #fee2e2;
            color: #b91c1c;
        }

        .mini-badge.blue {
            background: #e0f2fe;
            color: #0369a1;
        }

        .mini-action-btn {
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 0.54rem;
            font-weight: 700;
            background: #0284c7;
            color: #ffffff;
            transition: background 0.18s ease;
        }

        .mini-action-btn:hover {
            background: #0369a1;
        }

        .mini-action-btn.alt {
            background: #e2e8f0;
            color: #334155;
        }

        .mini-score-slider {
            width: 100%;
            height: 4px;
            accent-color: #0284c7;
            cursor: pointer;
        }

        /* Inside Mobile App Frame */
        .mobile-app-head {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            color: #ffffff;
            padding: 9px 9px 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.6rem;
            font-weight: 700;
        }

        .mobile-app-body {
            padding: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            overflow: hidden;
            font-size: 0.54rem;
        }

        .mobile-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 7px;
        }

        .mobile-bottom-nav {
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 5px 4px;
            text-align: center;
            font-size: 0.48rem;
            color: #64748b;
        }

        .mobile-bottom-nav span.active {
            color: #0284c7;
            font-weight: 700;
        }

        /* Synchronized Controls Bar */
        .device-controls {
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .device-role-pills {
            display: inline-flex;
            padding: 4px;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 999px;
            box-shadow: var(--shadow-sm);
            gap: 4px;
        }

        .device-role-pill {
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            transition: all 0.2s ease;
        }

        .device-role-pill.active {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-hover));
            color: #ffffff;
            box-shadow: 0 4px 10px -2px rgba(2, 132, 199, 0.4);
        }

        .device-hint {
            font-size: 0.76rem;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .device-pane {
            display: none;
            height: 100%;
            flex-direction: column;
            gap: 7px;
            animation: fadeSlide 0.22s ease;
        }

        .device-pane.active {
            display: flex;
        }

        @media (max-width: 980px) {
            .device-studio-bg {
                min-height: 360px;
                padding: 50px 14px 56px;
                justify-content: center;
            }

            .mockup-laptop {
                width: 94%;
            }

            .mockup-phone {
                width: 112px;
                left: 8px;
                bottom: 22px;
            }

            .phone-screen {
                height: 176px;
            }

            .mockup-tablet-bg {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .mockup-laptop {
                width: 100%;
            }

            .mini-app {
                grid-template-columns: 1fr;
            }

            .mini-sidebar {
                display: none;
            }

            .mockup-phone {
                width: 96px;
                left: 4px;
                bottom: 12px;
                padding: 5px 4px;
                border-radius: 16px;
            }

            .phone-screen {
                height: 148px;
                border-radius: 11px;
            }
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

        /* =========================================================
           FX LAYER 2 - Cara Kerja & Keandalan Sistem (hanya visual)
        ========================================================= */
        @property --ang { syntax: '<angle>'; inherits: false; initial-value: 0deg; }

        /* judul: kilau gradien yang menyapu */
        .fx-title {
            background: linear-gradient(100deg, var(--text-primary) 38%, #0284c7 50%, #6366f1 56%, var(--text-primary) 68%) 100% 0 / 260% 100%;
            -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent;
            animation: fxShimmer 6s ease-in-out infinite;
        }
        @keyframes fxShimmer { 0%, 20% { background-position: 100% 0; } 70%, 100% { background-position: 0 0; } }

        /* garis dekoratif di samping kicker */
        .bento-section .section-kicker::after {
            content: ''; display: inline-block; height: 2px; width: 0; margin-left: 10px; vertical-align: middle;
            background: linear-gradient(90deg, currentColor, transparent);
        }
        .bento-section .section-head.in .section-kicker::after { animation: fxLine 1s cubic-bezier(.2,.8,.2,1) .4s forwards; }
        @keyframes fxLine { to { width: 64px; } }

        /* partikel melayang di latar */
        .fx-dots { position: absolute; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .fx-dots span {
            position: absolute; bottom: -20px; border-radius: 50%; background: rgba(56,189,248,.55);
            box-shadow: 0 0 12px rgba(56,189,248,.6); animation: fxRise linear infinite;
        }
        @keyframes fxRise {
            0% { transform: translate(0, 0) scale(.6); opacity: 0; }
            15% { opacity: .9; }
            100% { transform: translate(var(--dx, 30px), -110vh) scale(1.2); opacity: 0; }
        }

        /* ---- step: spotlight kursor, cincin orbit, kilau ---- */
        .step-node:hover, .step-node.active:hover {
            background-image: radial-gradient(240px circle at var(--mx, 50%) var(--my, 50%), rgba(56,189,248,.2), transparent 70%);
        }
        .step-num-circle { position: relative; }
        .step-node.active .step-num-circle::before {
            content: ''; position: absolute; inset: -7px; border-radius: 50%;
            border: 2px dashed rgba(2,132,199,.55); animation: fxSpin 9s linear infinite;
        }
        @keyframes fxSpin { to { transform: rotate(360deg); } }
        .step-node.active { background-image: linear-gradient(100deg, rgba(56,189,248,.10), transparent 55%); }
        .step-node.passed .step-num-circle i { animation: fxTick 2.6s ease-in-out infinite; }
        @keyframes fxTick { 0%, 85%, 100% { transform: none; } 92% { transform: scale(1.25) rotate(-8deg); } }

        /* ---- inspector: sorotan kursor, garis pindai, judul blur-in ---- */
        .insp-spot {
            position: absolute; inset: 0; z-index: -1; pointer-events: none;
            background: radial-gradient(280px circle at var(--sx, 85%) var(--sy, 8%), rgba(56,189,248,.2), transparent 70%);
        }
        .insp-scan {
            position: absolute; left: 0; right: 0; top: -50px; height: 50px; z-index: 3; pointer-events: none; opacity: 0;
            background: linear-gradient(180deg, transparent, rgba(56,189,248,.3), transparent);
        }
        .insp-scan.go { animation: fxScan 1s ease-out; }
        @keyframes fxScan { 0% { top: -50px; opacity: 1; } 100% { top: 100%; opacity: 0; } }
        .workflow-inspector.swap .inspector-title,
        .workflow-inspector.swap .inspector-desc { animation-name: fxBlurIn; }
        @keyframes fxBlurIn { from { opacity: 0; filter: blur(10px); transform: translateY(14px); } to { opacity: 1; filter: none; transform: none; } }
        .inspector-actor { animation: fxActor 2.8s ease-in-out infinite; }
        @keyframes fxActor { 0%, 100% { box-shadow: 0 0 0 0 rgba(56,189,248,0); } 50% { box-shadow: 0 0 14px 2px rgba(56,189,248,.45); } }

        /* ---- bento: cincin konik berputar saat hover, progress track di stepper ---- */
        .bento-card::after {
            content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; z-index: 2; pointer-events: none;
            opacity: 0; transition: opacity .35s ease;
            background: conic-gradient(from var(--ang), transparent 0 50%, #38bdf8 72%, #6366f1 88%, transparent 100%);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            animation: fxAng 3s linear infinite;
        }
        .bento-card:hover::after { opacity: 1; }
        @keyframes fxAng { to { --ang: 360deg; } }
        .bento-card h3 { transition: color .3s ease, letter-spacing .3s ease; }
        .bento-card:hover h3 { color: var(--brand-hover); }
        .mini-stepper-visual { position: relative; margin-bottom: 16px; }
        .mini-stepper-visual::before, .mini-stepper-visual::after {
            content: ''; position: absolute; left: 0; bottom: -12px; height: 4px; border-radius: 4px;
        }
        .mini-stepper-visual::before { right: 0; background: var(--bg-subtle); }
        .mini-stepper-visual::after { width: 0; background: linear-gradient(90deg, #38bdf8, #0284c7); animation: fxFill 4.2s cubic-bezier(.5,0,.2,1) infinite; }
        @keyframes fxFill { 0% { width: 0; } 55%, 85% { width: 75%; } 100% { width: 75%; opacity: 0; } }

        @media (prefers-reduced-motion: reduce) {
            .fx-title { animation: none; background-position: 0 0; }
            .fx-dots, .insp-scan { display: none; }
            .step-node.active .step-num-circle::before, .step-node.passed .step-num-circle i, .inspector-actor,
            .bento-card::after, .mini-stepper-visual::after { animation: none !important; }
            .mini-stepper-visual::after { width: 75%; }
        }

        /* =========================================================
           SERTIFIKASI CAROUSEL (HORIZONTAL SCROLL + EFEK COVERFLOW)
        ========================================================= */
        .sc-section { overflow: clip; background: linear-gradient(180deg, var(--bg-main) 0%, #eaf4fb 100%); }
        .sc-carousel { position: relative; }
        .sc-carousel::before, .sc-carousel::after {
            content: ''; position: absolute; top: 0; bottom: 70px; width: 70px; z-index: 3; pointer-events: none;
        }
        .sc-carousel::before { left: 0; background: linear-gradient(to right, var(--bg-main), transparent); }
        .sc-carousel::after { right: 0; background: linear-gradient(to left, #eaf4fb, transparent); }

        .sc-glow {
            position: absolute; left: 50%; top: 42%; width: 620px; height: 620px; margin: -310px 0 0 -310px; border-radius: 50%;
            background: radial-gradient(circle, var(--glow) 0%, transparent 65%); opacity: .3; filter: blur(30px);
            transition: background .6s ease; pointer-events: none; animation: scBreath 6s ease-in-out infinite alternate;
        }
        @keyframes scBreath { to { transform: scale(1.15); opacity: .42; } }
        .sc-bignum {
            position: absolute; left: 50%; top: 42%; transform: translate(-50%, -50%); z-index: 0; font-size: clamp(12rem, 30vw, 22rem);
            font-weight: 600; line-height: 1; color: transparent; -webkit-text-stroke: 2px rgba(2,132,199,.16);
            pointer-events: none; user-select: none; white-space: nowrap;
        }
        .sc-bignum.tick { animation: scBigTick .6s cubic-bezier(.2,.8,.2,1); }
        @keyframes scBigTick { from { opacity: 0; transform: translate(-50%, -42%) scale(.9); } }

        .sc-track {
            --cw: 320px;
            position: relative; z-index: 1; display: flex; gap: 22px; overflow-x: auto; scroll-snap-type: x mandatory; perspective: 1300px;
            padding: 30px calc(50% - var(--cw) / 2) 44px;
            scrollbar-width: none; cursor: grab; outline: none; -webkit-overflow-scrolling: touch;
        }
        .sc-track::-webkit-scrollbar { display: none; }
        .sc-track.dragging { cursor: grabbing; scroll-snap-type: none; scroll-behavior: auto; }
        .sc-track.dragging * { user-select: none; pointer-events: none; }

        .sc-card {
            position: relative; flex: 0 0 var(--cw); scroll-snap-align: center; background: var(--bg-surface);
            border: 1px solid var(--border-color); border-radius: 22px; overflow: hidden;
            box-shadow: var(--shadow-md); display: flex; flex-direction: column;
            opacity: 0; transform: translateY(40px) scale(.94);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2,.8,.2,1), box-shadow .4s ease;
            transition-delay: calc(var(--i) * 70ms);
            will-change: translate, rotate, scale;
        }
        .sc-card.in { opacity: 1; transform: none; }
        .sc-card.in:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); transition-delay: 0s; }
        .sc-card.active { box-shadow: 0 34px 55px -22px rgba(2,132,199,.5); }
        .sc-card.is-full { filter: grayscale(.6); }
        /* kartu yang jauh dari tengah memudar */
        .sc-card::after {
            content: ''; position: absolute; inset: 0; z-index: 4; pointer-events: none; background: #eef6fc;
            opacity: calc(var(--at, 0) * .55);
        }
        /* kilau yang menyapu kartu aktif */
        .sc-card::before {
            content: ''; position: absolute; top: 0; left: -90%; width: 60%; height: 100%; z-index: 3; pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.55), transparent); transform: skewX(-20deg);
        }
        .sc-card.active::before { animation: scSheen 1.1s ease-out .15s; }
        @keyframes scSheen { to { left: 150%; } }

        .sc-card-top { position: relative; height: 120px; padding: 16px; color: #fff; overflow: hidden; }
        .sc-card-top::after {
            content: ''; position: absolute; right: -40px; top: -40px; width: 150px; height: 150px; border-radius: 50%;
            background: rgba(255,255,255,.12); transition: transform .6s ease; transform: scale(calc(1 + (1 - var(--at, 1)) * .6));
        }
        .sc-no { position: absolute; left: 16px; bottom: 10px; font-size: 2.6rem; font-weight: 600; opacity: .25; line-height: 1; }
        .sc-ico {
            position: absolute; right: 18px; bottom: 16px; width: 50px; height: 50px; border-radius: 14px; z-index: 1;
            background: rgba(255,255,255,.2); backdrop-filter: blur(6px); display: grid; place-items: center; font-size: 1.3rem;
            transform: rotate(calc(var(--t, 0) * -70deg));
        }
        .sc-card.active .sc-ico { animation: scIco 2.6s ease-in-out infinite; }
        @keyframes scIco { 50% { translate: 0 -5px; } }
        .sc-badge {
            display: inline-flex; align-items: center; gap: 7px; padding: 5px 11px; border-radius: 999px;
            background: rgba(255,255,255,.2); font-size: .72rem; font-weight: 700; letter-spacing: .02em;
        }
        .sc-live { width: 8px; height: 8px; border-radius: 50%; background: #4ade80; animation: scPulse 1.8s infinite; }
        @keyframes scPulse { 0% { box-shadow: 0 0 0 0 rgba(74,222,128,.7); } 100% { box-shadow: 0 0 0 9px rgba(74,222,128,0); } }

        .sc-card-body { padding: 20px; display: flex; flex-direction: column; gap: 12px; flex: 1; }
        .sc-name { font-size: 1.15rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.3; }
        .sc-desc {
            font-size: .85rem; color: var(--text-secondary); display: -webkit-box; -webkit-line-clamp: 3;
            -webkit-box-orient: vertical; overflow: hidden; min-height: 4.1em;
        }
        .sc-meta { list-style: none; display: grid; gap: 6px; font-size: .82rem; color: var(--text-secondary); }
        .sc-meta i { width: 16px; color: var(--brand-primary); margin-right: 4px; }
        .sc-tags { display: flex; flex-wrap: wrap; gap: 6px; }
        .sc-tags span {
            font-size: .7rem; font-weight: 600; padding: 4px 9px; border-radius: 999px;
            background: var(--brand-light); color: var(--brand-hover); max-width: 100%;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .sc-quota { margin-top: auto; }
        .sc-quota-row { display: flex; justify-content: space-between; font-size: .78rem; color: var(--text-muted); margin-bottom: 6px; }
        .sc-quota-row strong { color: var(--text-primary); }
        .sc-bar { height: 8px; border-radius: 99px; background: var(--bg-subtle); overflow: hidden; }
        .sc-bar i { display: block; height: 100%; width: 0; border-radius: 99px; background: linear-gradient(90deg, #38bdf8, #2563eb); transition: width 1.2s cubic-bezier(.2,.8,.2,1) .3s; }
        .sc-card.in .sc-bar i { width: var(--w); }
        .sc-cta {
            display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px; border-radius: 10px;
            font-size: .88rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--brand-primary), var(--brand-hover));
            transition: gap .2s ease, box-shadow .2s ease;
        }
        .sc-cta:hover { gap: 14px; box-shadow: 0 10px 20px -6px rgba(2,132,199,.5); }
        .sc-card.is-full .sc-cta { background: var(--border-strong); pointer-events: none; }

        .sc-controls { display: flex; align-items: center; gap: 20px; position: relative; z-index: 4; }
        .sc-count { display: flex; align-items: baseline; gap: 6px; color: var(--text-muted); font-size: .95rem; }
        .sc-count b { font-size: 2rem; font-weight: 600; color: var(--brand-primary); display: inline-block; }
        .sc-count b.tick { animation: scTick .45s cubic-bezier(.2,.8,.2,1); }
        @keyframes scTick { from { transform: translateY(40%) scale(.8); opacity: 0; } }
        .sc-progress { position: relative; flex: 1; height: 4px; border-radius: 4px; background: var(--border-color); }
        .sc-progress i { position: absolute; top: 0; left: 0; height: 100%; width: 20%; border-radius: 4px; background: linear-gradient(90deg, #38bdf8, var(--brand-primary)); transition: left .12s linear; }
        .sc-hint { font-size: .78rem; font-weight: 600; color: var(--text-muted); animation: scNudge 2s ease-in-out infinite; }
        @keyframes scNudge { 50% { transform: translateX(6px); } }
        .sc-nav { display: flex; gap: 8px; }
        .sc-nav button {
            width: 42px; height: 42px; border-radius: 50%; border: 1px solid var(--border-strong); background: var(--bg-surface);
            color: var(--text-primary); transition: all .2s ease;
        }
        .sc-nav button:hover:not(:disabled) { background: var(--brand-primary); color: #fff; border-color: var(--brand-primary); transform: scale(1.08); }
        .sc-nav button:disabled { opacity: .35; cursor: default; }
        .sc-empty {
            display: flex; flex-direction: column; align-items: center; gap: 6px; text-align: center; padding: 48px 20px;
            background: var(--bg-surface); border: 1px dashed var(--border-strong); border-radius: 18px; color: var(--text-muted);
        }
        .sc-empty i { font-size: 2.2rem; margin-bottom: 6px; }
        .sc-empty strong { color: var(--text-primary); }
        @media (max-width: 600px) {
            .sc-track { --cw: 80vw; }
            .sc-hint { display: none; }
            .sc-carousel::before, .sc-carousel::after { width: 20px; }
            .sc-glow { width: 420px; height: 420px; margin: -210px 0 0 -210px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .sc-glow, .sc-hint, .sc-live, .sc-card.active .sc-ico, .sc-card.active::before, .sc-bignum.tick, .sc-count b.tick { animation: none; }
            .sc-card { transition: none; opacity: 1; transform: none; }
            .sc-bar i, .sc-card .sc-bar i { transition: none; width: var(--w); }
        }

        /* =========================================================
           FX LAYER 3 - efek lebih terasa (Cara Kerja & Keandalan Sistem)
        ========================================================= */
        @property --angG { syntax: '<angle>'; inherits: true; initial-value: 0deg; }
        html { animation: fxAngG 5s linear infinite; }
        @keyframes fxAngG { to { --angG: 360deg; } }

        /* latar: aurora bergerak + grid titik yang melayang pelan */
        #cara-kerja, .bento-section { position: relative; overflow: clip; isolation: isolate; }
        #cara-kerja > .container, .bento-section > .container { position: relative; z-index: 1; }
        #cara-kerja::before, .bento-section::before, #cara-kerja::after, .bento-section::after {
            content: ''; position: absolute; z-index: -1; border-radius: 50%; pointer-events: none; filter: blur(46px);
        }
        #cara-kerja::before, .bento-section::before {
            width: 560px; height: 560px; left: -160px; top: -140px;
            background: radial-gradient(circle, rgba(56,189,248,.5), transparent 65%); animation: fxDrift1 13s ease-in-out infinite alternate;
        }
        #cara-kerja::after, .bento-section::after {
            width: 620px; height: 620px; right: -180px; bottom: -180px;
            background: radial-gradient(circle, rgba(99,102,241,.38), transparent 65%); animation: fxDrift2 17s ease-in-out infinite alternate;
        }
        @keyframes fxDrift1 { to { transform: translate(260px, 150px) scale(1.25); } }
        @keyframes fxDrift2 { to { transform: translate(-300px, -120px) scale(1.2); } }
        #cara-kerja, .bento-section {
            background-image: radial-gradient(rgba(2,132,199,.2) 1.3px, transparent 1.6px);
            background-size: 28px 28px; animation: fxGridMove 30s linear infinite;
        }
        @keyframes fxGridMove { to { background-position: 280px 140px; } }

        /* garis bawah judul menggambar diri */
        .fx-title::after {
            content: ''; display: block; height: 4px; width: 0; margin-top: 12px; border-radius: 4px;
            background: linear-gradient(90deg, #0284c7, #6366f1, #22d3ee);
        }
        .section-head.in .fx-title::after { animation: fxUnder 1.1s cubic-bezier(.2,.8,.2,1) .5s forwards; }
        @keyframes fxUnder { to { width: 96px; } }

        /* partikel lebih terlihat */
        .fx-dots span { background: rgba(14,165,233,.85); box-shadow: 0 0 16px 3px rgba(14,165,233,.5); }

        /* step aktif: border gradien berputar + riak pada lingkaran */
        .step-node.active {
            border-color: transparent;
            background-image: linear-gradient(#f0f9ff, #f0f9ff), conic-gradient(from var(--angG), #bae6fd 0%, #0284c7 30%, #6366f1 55%, #22d3ee 80%, #bae6fd 100%);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .step-node.active:hover {
            background-image: radial-gradient(240px circle at var(--mx, 50%) var(--my, 50%), rgba(56,189,248,.25), transparent 70%),
                linear-gradient(#f0f9ff, #f0f9ff), conic-gradient(from var(--angG), #bae6fd 0%, #0284c7 30%, #6366f1 55%, #22d3ee 80%, #bae6fd 100%);
            background-origin: border-box; background-clip: padding-box, padding-box, border-box;
        }
        .step-node.active .step-num-circle { animation: fxRipple 2.2s ease-out infinite; }
        @keyframes fxRipple { 0% { box-shadow: 0 0 0 0 rgba(2,132,199,.5); } 100% { box-shadow: 0 0 0 18px rgba(2,132,199,0); } }
        .step-node { transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease; }
        .step-node:hover { transform: translateX(8px); }

        /* inspector: grid titik bergerak */
        .insp-spot {
            background: radial-gradient(300px circle at var(--sx, 85%) var(--sy, 8%), rgba(56,189,248,.28), transparent 70%),
                radial-gradient(rgba(125,211,252,.16) 1px, transparent 1.4px);
            background-size: auto, 22px 22px; animation: fxGridIns 8s linear infinite;
        }
        @keyframes fxGridIns { to { background-position: 0 0, 22px 22px; } }

        /* bento: cincin gradien selalu berputar (lebih jelas saat hover) */
        .bento-card::after { opacity: .45; background: conic-gradient(from var(--angG), transparent 0 45%, #38bdf8 70%, #6366f1 88%, transparent 100%); animation: none; }
        .bento-card:hover::after { opacity: 1; }
        .mini-stepper-visual::after { box-shadow: 0 0 12px rgba(56,189,248,.8); }

        @media (prefers-reduced-motion: reduce) {
            html, #cara-kerja, .bento-section, #cara-kerja::before, .bento-section::before, #cara-kerja::after, .bento-section::after,
            .step-node.active .step-num-circle, .insp-spot { animation: none !important; }
            .fx-title::after { width: 96px; animation: none !important; }
        }

        /* =========================================================
           SERTIFIKASI: PINNED, GESER HANYA SAAT SCROLL KE BAWAH
        ========================================================= */
        .sc-section { padding: 0; }
        .sc-sticky {
            position: sticky; top: 0; min-height: 100vh; display: flex; flex-direction: column; justify-content: center;
            padding: 84px 0 20px;
        }
        .sc-sticky .section-head { margin-bottom: 0; }
        .sc-viewport { position: relative; z-index: 1; perspective: 1300px; }
        .sc-track {
            overflow: visible; scroll-snap-type: none; cursor: default; perspective: none; transform-style: preserve-3d;
            will-change: transform; padding-top: 22px; padding-bottom: 34px;
        }
        .sc-card { scroll-snap-align: none; }
        @media (max-height: 820px) {
            .sc-sticky { padding-top: 76px; }
            .sc-card-top { height: 92px; }
            .sc-card-body { padding: 16px; gap: 9px; }
            .sc-desc { min-height: 0; -webkit-line-clamp: 2; }
            .sc-track { padding-top: 12px; padding-bottom: 20px; }
        }

        /* =========================================================
           ORBIT PERANGKAT (Desktop, Tablet, HP berputar mengelilingi)
        ========================================================= */
        #deviceStudioBg { min-height: 470px; perspective: 1100px; align-items: center; justify-content: center; }
        #deviceStudioBg .stage-floating-tag { z-index: 40; }
        #deviceStudioBg .mockup-laptop, #deviceStudioBg .mockup-phone, #deviceStudioBg .mockup-tablet-bg {
            position: absolute; left: 50%; top: 46%; bottom: auto; margin: 0; translate: -50% -50%;
            will-change: translate, scale, rotate, filter; transition: transform .35s cubic-bezier(.22,1,.36,1);
        }
        #deviceStudioBg .mockup-laptop { width: 82%; }
        #deviceStudioBg .mockup-phone { width: 148px; }
        #deviceStudioBg .mockup-tablet-bg { display: block; width: 42%; height: 290px; }
        .orbit-ring {
            position: absolute; left: 50%; top: 46%; translate: -50% -50%; z-index: 1; border-radius: 50%; pointer-events: none;
            border: 2px dashed rgba(2,132,199,.55); box-shadow: 0 0 40px rgba(56,189,248,.25), inset 0 0 40px rgba(56,189,248,.18);
        }
        .orbit-floor {
            position: absolute; left: 50%; top: 46%; translate: -50% -50%; z-index: 0; border-radius: 50%; pointer-events: none;
            background: radial-gradient(ellipse, rgba(2,132,199,.28), transparent 70%); filter: blur(10px);
        }
        .orbit-sat {
            position: absolute; left: 50%; top: 46%; width: 12px; height: 12px; margin: -6px 0 0 -6px; border-radius: 50%; pointer-events: none;
            background: #38bdf8; box-shadow: 0 0 0 4px rgba(56,189,248,.25), 0 0 18px 4px rgba(56,189,248,.8);
        }
        @media (max-width: 980px) { #deviceStudioBg { min-height: 420px; } }
        @media (max-width: 600px) { #deviceStudioBg { min-height: 380px; } }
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
                    <span>Aplikasi Manajemen Sertikom</span>
                </div>
            </a>



            <div class="nav-actions">
                <a href="/index.php?action=login" class="btn btn-ghost">Masuk</a>
                <a href="/index.php?action=register" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Daftar Peserta
                </a>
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
                <a href="/index.php?action=login" class="btn btn-outline">Masuk</a>
                <a href="/index.php?action=register" class="btn btn-primary">Daftar</a>
            </div>
        </div>
    </header>

    <!-- HERO + INTERACTIVE LIVE SIMULATOR -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div>

                <h1 class="hero-title">
                    Dari Pendaftaran Hingga <span class="highlight">Sertifikat Resmi</span> dalam Satu Alur Terpadu.
                </h1>
                <p class="hero-desc">
                    <strong>My Course</strong> adalah Aplikasi Manajemen Sertifikasi Kompetensi (Sertikom) terpadu untuk mengelola seluruh proses uji kompetensi secara digital, cepat, dan terstruktur mulai dari pendaftaran sertifikasi, penjadwalan dan pelaksanaan asesmen, hingga penerbitan sertifikat
                </p>



                <div class="hero-metrics">
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $totalSertifikasi; ?> Skema</div>
                        <div class="metric-label">Sertifikasi Terjadwal</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $totalKuota; ?> Kursi</div>
                        <div class="metric-label">Sisa Kuota Tersedia</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val">Standar BNSP</div>
                        <div class="metric-label">Terakreditasi Resmi</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: INTERACTIVE DESKTOP & MOBILE MULTI-DEVICE SHOWCASE -->
            <div class="device-stage-wrap" id="deviceStageWrap">
                <div class="device-studio-bg" id="deviceStudioBg">
                    <div class="stage-floating-tag">
                        <span class="pulse-dot"></span>
                        <span id="stageRoleLabel">Tampilan Peserta &bull; Desktop &amp; Mobile</span>
                    </div>

                    <!-- Background Tablet Silhouette (depth layer) -->
                    <div class="mockup-tablet-bg" id="mockupTablet" aria-hidden="true">
                        <div class="mockup-tablet-screen">
                            <div class="tablet-mini-bar">
                                <i class="fa-solid fa-certificate"></i> My Course Tablet
                            </div>
                            <div class="tablet-mini-grid">
                                <div class="tablet-mini-card">
                                    <strong><?= $totalSertifikasi; ?></strong>
                                    Skema Aktif
                                </div>
                                <div class="tablet-mini-card">
                                    <strong><?= $totalKuota; ?></strong>
                                    Kuota Sisa
                                </div>
                            </div>
                            <div class="tablet-mini-card" style="flex:1; display:flex; flex-direction:column; justify-content:center; gap:4px;">
                                <span style="font-weight:700; color:#0284c7;">Alur Sertikom</span>
                                <div style="height:5px; background:#bae6fd; border-radius:99px; overflow:hidden;">
                                    <div style="width:72%; height:100%; background:#0284c7;"></div>
                                </div>
                                <span style="font-size:0.5rem; color:#64748b;">Sinkron di semua perangkat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Foreground Right: Desktop Laptop -->
                    <div class="mockup-laptop is-focused" id="mockupLaptop" title="Klik untuk fokus tampilan Desktop">
                        <div class="laptop-lid">
                            <div class="laptop-cam"></div>
                            <div class="laptop-screen">
                                <div class="mini-app">
                                    <aside class="mini-sidebar">
                                        <div class="mini-brand">
                                            <i class="fa-solid fa-certificate"></i>
                                            <span>My Course</span>
                                        </div>
                                        <div class="mini-nav-item" data-side-step="3"><i class="fa-solid fa-chart-pie"></i> Dashboard</div>
                                        <div class="mini-nav-item active" data-side-step="1"><i class="fa-solid fa-file-pen"></i> Daftar</div>
                                        <div class="mini-nav-item" data-side-step="2"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</div>
                                        <div class="mini-nav-item" data-side-step="4"><i class="fa-solid fa-award"></i> Sertifikat</div>
                                    </aside>

                                    <div class="mini-main">
                                        <div class="mini-topbar">
                                            <span id="desktopTopTitle">Pendaftaran Sertikom</span>
                                            <span class="mini-avatar" id="desktopAvatar">MP</span>
                                        </div>

                                        <div class="mini-content" style="padding:7px 9px; gap:6px;">
                                            <!-- Stepper Buttons (Sync Desktop & Mobile Peserta Pages) -->
                                            <div class="mini-stepper" id="desktopStepper">
                                                <button type="button" class="mini-step-btn current" data-sync-step="1">1. Daftar</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="2">2. Validasi</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="3">3. Ujian</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="4">4. Hasil</button>
                                            </div>

                                            <!-- HALAMAN 1: PENDAFTARAN (views/Peserta/pendaftaran.php) -->
                                            <div class="device-pane active" data-peserta-page="1" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Formulir Pendaftaran</strong>
                                                    <span>Pilih skema &amp; unggah berkas persyaratan</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card">
                                                        <small>Nama Peserta</small>
                                                        <strong>Maulana Akram</strong>
                                                        <small class="mono" style="font-size:0.48rem;">NIM: 4342601070</small>
                                                    </div>
                                                    <div class="mini-scheme-card">
                                                        <small>Skema Dipilih</small>
                                                        <strong>Rekayasa Perangkat Lunak</strong>
                                                        <span class="mini-badge ok" style="margin-top:3px;">Kuota Tersedia</span>
                                                    </div>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; border:1px dashed #16a34a; background:#f0fdf4; padding:5px 8px;">
                                                    <span style="font-size:0.54rem; color:#15803d; font-weight:600;"><i class="fa-solid fa-circle-check"></i> pasfoto_ktm.pdf (1.4 MB)</span>
                                                    <span class="mini-badge blue">Siap Kirim</span>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 2: RIWAYAT PENDAFTARAN / VALIDASI (views/Peserta/riwayat_pendaftaran.php) -->
                                            <div class="device-pane" data-peserta-page="2" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Riwayat Pendaftaran &amp; Validasi</strong>
                                                    <span>Pantau status verifikasi berkas dari Operator</span>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                                                    <div>
                                                        <strong>Rekayasa Perangkat Lunak</strong>
                                                        <small>Tgl Daftar: 13 Des 2026 &bull; pasfoto_ktm.pdf</small>
                                                    </div>
                                                    <span class="mini-badge warn"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                                                </div>
                                                <div class="mini-scheme-card" style="background:#f8fafc;">
                                                    <small style="font-weight:700; color:#334155;">Catatan Operator</small>
                                                    <small>Berkas sedang diperiksa. Jika valid, jadwal asesmen akan tampil otomatis.</small>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 3: JADWAL UJIAN / DASHBOARD PESERTA (views/Peserta/dashboard_peserta.php) -->
                                            <div class="device-pane" data-peserta-page="3" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Jadwal Ujian Seleksi</strong>
                                                    <span>Berkas terverifikasi &bull; Hadir tepat waktu</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card">
                                                        <small>Skema &amp; Asesor</small>
                                                        <strong>Asesmen RPL</strong>
                                                        <small>Penguji: Asesor TRPL</small>
                                                    </div>
                                                    <div class="mini-scheme-card">
                                                        <small>Waktu &amp; Tempat</small>
                                                        <strong>18 Des &bull; 12:00</strong>
                                                        <small>Gedung TA lt 8</small>
                                                    </div>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; padding:5px 8px;">
                                                    <small style="font-weight:600; color:#0f172a;"><i class="fa-solid fa-calendar-check" style="color:#0284c7;"></i> Status Jadwal</small>
                                                    <span class="mini-badge blue">Terjadwal</span>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 4: HASIL ASESMEN & SERTIFIKAT (views/Peserta/hasil_asesmen.php) -->
                                            <div class="device-pane" data-peserta-page="4" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Hasil Asesmen &amp; Sertifikat</strong>
                                                    <span>Rincian nilai akhir dan unduh dokumen PDF resmi</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card" style="text-align:center;">
                                                        <small>Nilai Akhir</small>
                                                        <strong class="mono" style="font-size:1rem; color:#0284c7;">84</strong>
                                                        <span class="mini-badge ok">LULUS</span>
                                                    </div>
                                                    <div class="mini-scheme-card" style="display:flex; flex-direction:column; justify-content:center; gap:4px;">
                                                        <small style="font-weight:700; color:#0f172a;">Sertifikat Resmi</small>
                                                        <small class="mono" style="font-size:0.46rem;">85/123/TRPL-BU/2026</small>
                                                        <span class="mini-action-btn" style="text-align:center;"><i class="fa-solid fa-file-pdf"></i> Unduh PDF</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="laptop-base"></div>
                    </div>

                    <!-- Foreground Left: Mobile Phone -->
                    <div class="mockup-phone" id="mockupPhone" title="Klik untuk fokus tampilan Mobile">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="mobile-app-head">
                                <span><i class="fa-solid fa-certificate"></i> My Course</span>
                            </div>

                            <div class="mobile-app-body" style="padding:7px; gap:5px;">
                                <!-- Status Progress Header -->
                                <div class="mobile-card" style="background:#e0f2fe; border-color:#bae6fd; padding:6px;">
                                    <strong style="color:#0369a1; display:block; font-size:0.5rem;">Progres Peserta</strong>
                                    <span id="mobileStepText" style="color:#0f172a; font-weight:700; font-size:0.56rem;">1/4: Pendaftaran</span>
                                    <div style="margin-top:4px; height:4px; background:#ffffff; border-radius:99px; overflow:hidden;">
                                        <div id="mobileStepBar" style="width:25%; height:100%; background:#0284c7; transition:width 0.25s ease;"></div>
                                    </div>
                                </div>

                                <!-- Mobile Page 1: Daftar -->
                                <div class="device-pane active" data-mobile-step="1" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Skema Dipilih</strong>
                                        <span style="color:#475569;">Rekayasa Perangkat Lunak</span>
                                        <div style="margin-top:4px;">
                                            <span class="mini-badge ok"><i class="fa-solid fa-circle-check"></i> pasfoto_ktm.pdf</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile Page 2: Validasi -->
                                <div class="device-pane" data-mobile-step="2" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Status Validasi</strong>
                                        <span class="mini-badge warn">Pending Operator</span>
                                        <small style="display:block; color:#64748b; margin-top:3px; font-size:0.48rem;">Berkas sedang diperiksa</small>
                                    </div>
                                </div>

                                <!-- Mobile Page 3: Ujian -->
                                <div class="device-pane" data-mobile-step="3" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Jadwal Asesmen</strong>
                                        <span style="color:#0f172a; font-weight:600;">18 Des &bull; 12:00 WIB</span>
                                        <small style="display:block; color:#64748b; font-size:0.48rem;">Gedung TA lt 8</small>
                                        <div style="margin-top:3px;"><span class="mini-badge blue">Terjadwal</span></div>
                                    </div>
                                </div>

                                <!-- Mobile Page 4: Hasil -->
                                <div class="device-pane" data-mobile-step="4" style="gap:5px; height:auto;">
                                    <div class="mobile-card" style="text-align:center;">
                                        <strong class="mono" style="font-size:1rem; color:#0284c7;">84</strong>
                                        <span class="mini-badge ok" style="margin-left:3px;">LULUS</span>
                                        <small style="display:block; color:#15803d; margin-top:3px; font-weight:600; font-size:0.48rem;"><i class="fa-solid fa-file-pdf"></i> Sertifikat Siap Diunduh</small>
                                    </div>
                                </div>

                                <button type="button" class="mini-action-btn" style="width:100%; margin-top:auto;" id="mobileNextStepBtn">
                                    Tahap Berikutnya &rarr;
                                </button>
                            </div>
                        </div>
                        <div class="phone-home-bar"></div>
                    </div>
                </div>

                <!-- Synchronized Interactive Role Switcher Controls -->
               
            </div>

        </div>
    </section>

    <!-- HOW IT WORKS: 4-STAGE ARCHITECTURE -->
    <section class="section section-surface" id="cara-kerja">
        <div class="container">
            <div class="section-head">
                <div>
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
                        <span class="inspector-actor" id="inspActor">Peserta</span>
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
    <section class="section sc-section" id="peran-pengguna">
        <div class="sc-sticky" id="scSticky">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Sertifikasi yang Sedang Dibuka</h2>
                </div>
            </div>
        </div>

        <?php
        $scBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $scGrad = [
            'linear-gradient(135deg,#0284c7,#2563eb)',
            'linear-gradient(135deg,#0f172a,#1e40af)',
            'linear-gradient(135deg,#0891b2,#0284c7)',
            'linear-gradient(135deg,#4f46e5,#2563eb)',
            'linear-gradient(135deg,#0d9488,#0284c7)',
        ];
        $scIcons = ['fa-laptop-code', 'fa-network-wired', 'fa-shield-halved', 'fa-robot', 'fa-microchip', 'fa-database'];
        $scGlow = ['#38bdf8', '#6366f1', '#22d3ee', '#818cf8', '#2dd4bf'];
        ?>

        <?php if (empty($cardSertifikasi)): ?>
            <div class="container">
                <div class="sc-empty">
                    <i class="fa-regular fa-folder-open"></i>
                    <strong>Belum ada sertifikasi yang dibuka</strong>
                    <span>Skema baru akan muncul otomatis di sini begitu operator menjadwalkannya.</span>
                </div>
            </div>
        <?php else: ?>
            <div class="sc-carousel" id="scCarousel" style="--glow:<?= $scGlow[0] ?>">
                <div class="sc-glow"></div>
                <div class="sc-bignum mono" id="scBig" aria-hidden="true">01</div>
                <div class="sc-viewport">
                <div class="sc-track" id="scTrack" aria-label="Daftar sertifikasi yang sedang dibuka">
                    <?php foreach ($cardSertifikasi as $i => $c):
                        $kuota = (int) ($c['kuota'] ?? 0);
                        $terisi = (int) $PesertaController->countKuota((int) $c['id_sertifikasi']);
                        $sisa = max(0, $kuota - $terisi);
                        $persen = $kuota > 0 ? min(100, round($terisi / $kuota * 100)) : 100;
                        $penuh = $sisa <= 0;
                        $syarat = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', (string) ($c['persyaratan'] ?? '')))));
                        $tgl = !empty($c['tanggal']) ? strtotime($c['tanggal']) : false;
                        $tglTxt = $tgl ? date('j', $tgl) . ' ' . $scBulan[(int) date('n', $tgl)] . ' ' . date('Y', $tgl) : '-';
                        $wktTxt = !empty($c['waktu']) ? substr($c['waktu'], 0, 5) . ' WIB' : '';
                    ?>
                        <article class="sc-card <?= $penuh ? 'is-full' : '' ?>" style="--i:<?= $i ?>" data-glow="<?= $scGlow[$i % count($scGlow)] ?>">
                            <div class="sc-card-top" style="background:<?= $scGrad[$i % count($scGrad)] ?>">
                                <span class="sc-no mono"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="sc-ico"><i class="fa-solid <?= $scIcons[$i % count($scIcons)] ?>"></i></span>
                                <span class="sc-badge"><?= $penuh ? 'Kuota Penuh' : '<span class="sc-live"></span> Dibuka' ?></span>
                            </div>
                            <div class="sc-card-body">
                                <h3 class="sc-name"><?= htmlspecialchars($c['nama_sertifikasi']) ?></h3>
                                <p class="sc-desc"><?= htmlspecialchars($c['deskripsi'] ?? '') ?></p>

                                <ul class="sc-meta">
                                    <li><i class="fa-regular fa-calendar"></i> <?= $tglTxt ?><?= $wktTxt ? ' &middot; ' . $wktTxt : '' ?></li>
                                    <li><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($c['tempat'] ?? '-') ?></li>
                                </ul>

                                <?php if ($syarat): ?>
                                    <div class="sc-tags">
                                        <?php foreach (array_slice($syarat, 0, 3) as $sy): ?>
                                            <span><?= htmlspecialchars(rtrim($sy, '.')) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($syarat) > 3): ?><span>+<?= count($syarat) - 3 ?></span><?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="sc-quota">
                                    <div class="sc-quota-row">
                                        <span>Sisa kuota</span>
                                        <strong class="mono"><?= $sisa ?> / <?= $kuota ?></strong>
                                    </div>
                                    <div class="sc-bar"><i style="--w:<?= $persen ?>%"></i></div>
                                </div>

                                <a href="/index.php?action=login&amp;role=peserta" class="sc-cta">
                                    Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                </div>

                <div class="container sc-controls">
                    <div class="sc-count mono"><b id="scNum">01</b><span>/ <?= str_pad((string) count($cardSertifikasi), 2, '0', STR_PAD_LEFT) ?></span></div>
                    <div class="sc-progress"><i id="scProgress"></i></div>
                    <div class="sc-hint"><i class="fa-solid fa-computer-mouse"></i> Scroll untuk menggeser</div>
                    <div class="sc-nav">
                        <button type="button" id="scPrev" aria-label="Sebelumnya"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" id="scNext" aria-label="Berikutnya"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        </div>
    </section>

    <!-- AVAILABLE SCHEMES -->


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
                        Scan pas foto dan scan KTM/KTP digabung menjadi satu berkas dalam format <strong>PDF</strong> dengan ukuran maksimal <strong>5 MB</strong>.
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
                    <a href="/index.php?action=login" class="btn btn-white">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Form Login
                    </a>
                    <a href="/index.php?action=register" class="btn btn-glass">
                        <i class="fa-solid fa-user-plus"></i> Daftar Akun Peserta
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong style="color:#ffffff; font-size:1rem;">My Course &mdash; Aplikasi Manajemen Sertikom</strong>
                <p style="font-size:0.82rem; margin-top:4px;">&copy; 2026 Politeknik Negeri Batam &middot; PBL-TRPL-111</p>
            </div>
            <div class="footer-links">
                <a href="#cara-kerja">Cara Kerja</a>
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
                simScheduleBox.innerHTML = '<i class="fa-solid fa-comment-dots"></i> <strong>Catatan:</strong> Scan KTM kurang jelas, silakan periksa kembali di Riwayat.';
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
                simScoreStatusBadge.innerHTML = passed ?
                    '<i class="fa-solid fa-circle-check"></i> LULUS' :
                    '<i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS';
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
        const workflowData = [{
                code: 'TAHAP 01 / 04',
                actor: 'Peserta',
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
                actor: 'Operator',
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
                actor: 'Asesor',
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
                actor: 'Operator',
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

        // 3b. FX: reveal, autoplay workflow, bento tilt
        (function () {
            const cara = document.getElementById('cara-kerja');
            const bentoGrid = document.querySelector('.bento-grid');
            const bento = bentoGrid ? bentoGrid.closest('section') : null;
            if (bento) bento.classList.add('bento-section');

            // ---- reveal on scroll ----
            const mark = (el, type, i) => { if (!el) return; el.classList.add('rv'); el.dataset.rv = type; el.style.setProperty('--i', i); };
            if (cara) {
                mark(cara.querySelector('.section-head'), 'up', 0);
                cara.querySelectorAll('.step-node').forEach((el, i) => mark(el, 'left', i));
                mark(cara.querySelector('.workflow-inspector'), 'right', 1);
            }
            if (bento) {
                mark(bento.querySelector('.section-head'), 'up', 0);
                bento.querySelectorAll('.bento-card').forEach((el, i) => mark(el, 'pop', i));
                const icons = ['fa-route', 'fa-user-shield', 'fa-calendar-check', 'fa-file-signature'];
                bento.querySelectorAll('.bento-card').forEach((el, i) => {
                    const ic = document.createElement('i');
                    ic.className = 'fa-solid ' + icons[i % icons.length] + ' bento-deco';
                    ic.setAttribute('aria-hidden', 'true');
                    el.appendChild(ic);
                });
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
            }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
            document.querySelectorAll('.rv').forEach((el) => io.observe(el));

            // ---- bento: spotlight + tilt ----
            if (window.matchMedia('(hover: hover)').matches) {
                document.querySelectorAll('.bento-card').forEach((card) => {
                    card.addEventListener('mousemove', (e) => {
                        const r = card.getBoundingClientRect();
                        const x = e.clientX - r.left, y = e.clientY - r.top;
                        card.style.setProperty('--mx', x + 'px');
                        card.style.setProperty('--my', y + 'px');
                        card.style.setProperty('--ry', ((x / r.width - 0.5) * 7).toFixed(2) + 'deg');
                        card.style.setProperty('--rx', ((0.5 - y / r.height) * 7).toFixed(2) + 'deg');
                    });
                    card.addEventListener('mouseleave', () => {
                        card.style.setProperty('--rx', '0deg');
                        card.style.setProperty('--ry', '0deg');
                    });
                });
            }

            // ---- workflow: autoplay + progress rail ----
            const rail = document.getElementById('workflowRail');
            const nodes = rail ? Array.from(rail.querySelectorAll('.step-node')) : [];
            const shell = cara ? cara.querySelector('.workflow-shell') : null;
            const insp = cara ? cara.querySelector('.workflow-inspector') : null;
            if (!nodes.length || !shell) return;
            const DELAY = 5200;
            let idx = 0, timer = null, inView = false, hover = false;

            const sync = (i) => {
                idx = i;
                nodes.forEach((n, k) => n.classList.toggle('passed', k < i));
                rail.style.setProperty('--prog', nodes.length > 1 ? i / (nodes.length - 1) : 0);
                if (insp) { insp.classList.remove('swap'); void insp.offsetWidth; insp.classList.add('swap'); }
            };
            const restartBar = () => {
                nodes.forEach((n) => n.classList.remove('run'));
                if (inView && !hover) { void nodes[idx].offsetWidth; nodes[idx].classList.add('run'); }
            };
            const schedule = () => {
                clearTimeout(timer);
                restartBar();
                if (!inView || hover) return;
                timer = setTimeout(() => nodes[(idx + 1) % nodes.length].click(), DELAY);
            };
            const measure = () => rail.style.setProperty('--half', (nodes[0].offsetHeight / 2) + 'px');

            nodes.forEach((n, i) => n.addEventListener('click', () => { sync(i); schedule(); }));
            shell.addEventListener('mouseenter', () => { hover = true; schedule(); });
            shell.addEventListener('mouseleave', () => { hover = false; schedule(); });
            new IntersectionObserver((e) => { inView = e[0].isIntersecting; schedule(); }, { threshold: 0.35 }).observe(shell);
            window.addEventListener('resize', measure);
            window.addEventListener('load', measure);
            measure();
            sync(0);
        })();

        // 3c. FX layer 2 (visual saja, tidak mengubah teks)
        (function () {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const cara = document.getElementById('cara-kerja');
            const bento = document.querySelector('.bento-section');

            [cara, bento].forEach((sec) => {
                if (!sec) return;
                const t = sec.querySelector('.section-title');
                if (t) t.classList.add('fx-title');
                if (reduce) return;
                const wrap = document.createElement('div');
                wrap.className = 'fx-dots';
                wrap.setAttribute('aria-hidden', 'true');
                for (let i = 0; i < 24; i++) {
                    const d = document.createElement('span');
                    const size = 3 + Math.random() * 6;
                    d.style.cssText = 'left:' + (Math.random() * 100).toFixed(1) + '%;width:' + size.toFixed(1) + 'px;height:' + size.toFixed(1) +
                        'px;animation-duration:' + (9 + Math.random() * 10).toFixed(1) + 's;animation-delay:-' + (Math.random() * 14).toFixed(1) +
                        's;--dx:' + Math.round(-60 + Math.random() * 120) + 'px';
                    wrap.appendChild(d);
                }
                sec.appendChild(wrap);
            });

            const hoverOK = window.matchMedia('(hover: hover)').matches;

            // step: spotlight mengikuti kursor + garis pindai inspector saat tahap berganti
            if (cara) {
                if (hoverOK) {
                    cara.querySelectorAll('.step-node').forEach((n) => {
                        n.addEventListener('mousemove', (e) => {
                            const r = n.getBoundingClientRect();
                            n.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                            n.style.setProperty('--my', (e.clientY - r.top) + 'px');
                        });
                    });
                }
                const insp = cara.querySelector('.workflow-inspector');
                if (insp) {
                    const spot = document.createElement('div'); spot.className = 'insp-spot'; spot.setAttribute('aria-hidden', 'true');
                    const scan = document.createElement('div'); scan.className = 'insp-scan'; scan.setAttribute('aria-hidden', 'true');
                    insp.appendChild(spot); insp.appendChild(scan);
                    if (hoverOK) {
                        insp.addEventListener('mousemove', (e) => {
                            const r = insp.getBoundingClientRect();
                            insp.style.setProperty('--sx', (e.clientX - r.left) + 'px');
                            insp.style.setProperty('--sy', (e.clientY - r.top) + 'px');
                        });
                    }
                    cara.querySelectorAll('.step-node').forEach((n) => n.addEventListener('click', () => {
                        scan.classList.remove('go'); void scan.offsetWidth; scan.classList.add('go');
                    }));
                }
            }

            // bento: parallax kedalaman saat scroll
            if (bento && !reduce) {
                const cards = Array.from(bento.querySelectorAll('.bento-card'));
                const depth = [18, 18, 10, 10];
                const tick = () => {
                    const vh = window.innerHeight;
                    cards.forEach((c, i) => {
                        const r = c.getBoundingClientRect();
                        if (r.bottom < -100 || r.top > vh + 100) return;
                        const off = ((r.top + r.height / 2) - vh / 2) / vh;
                        c.style.translate = '0 ' + (-off * depth[i % depth.length]).toFixed(1) + 'px';
                    });
                };
                window.addEventListener('scroll', () => requestAnimationFrame(tick), { passive: true });
                window.addEventListener('resize', tick);
                tick();
            }
        })();

        // 4. Sertifikasi: pinned, kartu bergeser horizontal hanya saat scroll vertikal
        (function () {
            const sec = document.getElementById('peran-pengguna');
            const sticky = document.getElementById('scSticky');
            const track = document.getElementById('scTrack');
            if (!sec || !sticky || !track) return;
            const carousel = document.getElementById('scCarousel');
            const cards = Array.from(track.querySelectorAll('.sc-card'));
            const n = cards.length;
            const prev = document.getElementById('scPrev');
            const next = document.getElementById('scNext');
            const bar = document.getElementById('scProgress');
            const num = document.getElementById('scNum');
            const big = document.getElementById('scBig');
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const pad = (v) => String(v).padStart(2, '0');
            let current = -1, maxX = 0;

            const xOf = (i) => cards[i].offsetLeft + cards[i].offsetWidth / 2 - track.clientWidth / 2;

            const update = () => {
                const top = sec.getBoundingClientRect().top;
                const x = maxX > 0 ? Math.min(maxX, Math.max(0, -top)) : 0;
                const p = maxX > 0 ? x / maxX : 0;
                track.style.transform = 'translate3d(' + (-x).toFixed(1) + 'px,0,0)';
                const mid = x + track.clientWidth / 2;
                let best = 0, bd = Infinity;
                cards.forEach((c, i) => {
                    const w = c.offsetWidth || 320;
                    const dist = (c.offsetLeft + w / 2 - mid) / (w + 22);
                    const t = Math.max(-1.5, Math.min(1.5, dist));
                    const at = Math.min(1, Math.abs(t));
                    c.style.setProperty('--t', t.toFixed(3));
                    c.style.setProperty('--at', at.toFixed(3));
                    if (!reduce) {
                        c.style.rotate = '0 1 0 ' + (-t * 16).toFixed(2) + 'deg';
                        c.style.scale = (1 - at * 0.08).toFixed(3);
                        c.style.translate = '0 ' + (at * 14).toFixed(1) + 'px';
                    }
                    if (Math.abs(dist) < bd) { bd = Math.abs(dist); best = i; }
                });
                const vis = Math.max(100 / n, 12);
                bar.style.width = vis + '%';
                bar.style.left = p * (100 - vis) + '%';
                prev.disabled = best <= 0;
                next.disabled = best >= n - 1;
                if (best !== current) {
                    current = best;
                    cards.forEach((c, i) => c.classList.toggle('active', i === best));
                    if (num) { num.textContent = pad(best + 1); num.classList.remove('tick'); void num.offsetWidth; num.classList.add('tick'); }
                    if (big) { big.textContent = pad(best + 1); big.classList.remove('tick'); void big.offsetWidth; big.classList.add('tick'); }
                    if (carousel) carousel.style.setProperty('--glow', cards[best].dataset.glow || '#38bdf8');
                }
            };

            const layout = () => {
                maxX = n > 1 ? Math.max(0, xOf(n - 1)) : 0;
                sec.style.height = (sticky.offsetHeight + maxX) + 'px';
                update();
            };

            const goTo = (i) => {
                i = Math.max(0, Math.min(n - 1, i));
                const top = sec.getBoundingClientRect().top + window.scrollY;
                window.scrollTo({ top: top + Math.max(0, xOf(i)), behavior: 'smooth' });
            };
            prev.addEventListener('click', () => goTo(current - 1));
            next.addEventListener('click', () => goTo(current + 1));

            window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
            window.addEventListener('resize', layout);
            window.addEventListener('load', layout);

            const io = new IntersectionObserver((entries) => {
                entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
            }, { threshold: 0.15 });
            cards.forEach((c) => io.observe(c));

            layout();
        })();

        // 4b. Orbit perangkat: desktop, tablet, HP berputar mengelilingi
        (function () {
            const stage = document.getElementById('deviceStudioBg');
            const lap = document.getElementById('mockupLaptop');
            const ph = document.getElementById('mockupPhone');
            const tab = document.getElementById('mockupTablet');
            if (!stage || !lap || !ph || !tab) return;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const items = [
                { el: lap, base: 0.76, ang: 0 },
                { el: ph, base: 0.95, ang: 120 },
                { el: tab, base: 0.8, ang: 240 }
            ];
            const mk = (cls) => { const d = document.createElement('div'); d.className = cls; d.setAttribute('aria-hidden', 'true'); stage.appendChild(d); return d; };
            const ring = mk('orbit-ring'), floor = mk('orbit-floor'), sat1 = mk('orbit-sat'), sat2 = mk('orbit-sat');
            sat2.style.transform = 'scale(.6)';
            let W = 0, k = 1, R = 0, Ry = 0;
            let rot = 0, target = null, hold = 0, hover = false, cur = 18, visible = true, raf = 0, last = performance.now();
            const SPEED = 18; // derajat per detik

            const measure = () => {
                W = stage.clientWidth; k = Math.max(0.55, Math.min(1.1, W / 560));
                R = W * 0.235; Ry = 26 * k;
                ring.style.width = (R * 2) + 'px'; ring.style.height = (Ry * 2 + 10) + 'px';
                floor.style.width = (R * 2.2) + 'px'; floor.style.height = (Ry * 2 + 40) + 'px';
            };

            const render = () => {
                items.forEach((it) => {
                    const th = (it.ang + rot) * Math.PI / 180;
                    const s = Math.sin(th), c = Math.cos(th);
                    const depth = (c + 1) / 2;                       // 1 = paling depan
                    const x = R * s, y = Ry * c;
                    const sc = it.base * k * (0.72 + 0.28 * depth);
                    const el = it.el;
                    el.style.translate = 'calc(-50% + ' + x.toFixed(1) + 'px) calc(-50% + ' + y.toFixed(1) + 'px)';
                    el.style.rotate = '0 1 0 ' + (-s * 16).toFixed(1) + 'deg';
                    el.style.scale = sc.toFixed(3);
                    el.style.zIndex = Math.round(5 + depth * 20);
                    el.style.opacity = (0.78 + 0.22 * depth).toFixed(2);
                    el.style.filter = 'blur(' + ((1 - depth) * 1.3).toFixed(2) + 'px) drop-shadow(0 ' + (12 + depth * 14).toFixed(0) + 'px ' + (16 + depth * 12).toFixed(0) + 'px rgba(15,23,42,' + (0.12 + 0.16 * depth).toFixed(2) + '))';
                });
                [[sat1, rot * 1.7 + 40], [sat2, -rot * 1.1 + 200]].forEach(([d, a]) => {
                    const th = a * Math.PI / 180;
                    d.style.translate = (R * 1.04 * Math.sin(th)).toFixed(1) + 'px ' + ((Ry + 5) * Math.cos(th)).toFixed(1) + 'px';
                    d.style.zIndex = Math.cos(th) > 0 ? 40 : 2;
                });
            };

            const tick = (now) => {
                const dt = Math.min(0.05, (now - last) / 1000); last = now;
                if (target !== null) {
                    const d = ((target - rot) % 360 + 540) % 360 - 180;
                    rot += d * Math.min(1, dt * 6);
                    if (Math.abs(d) < 0.3) { rot += d; target = null; hold = 3.5; }
                } else if (hold > 0) {
                    hold -= dt;
                } else {
                    cur += ((hover ? 0 : SPEED) - cur) * Math.min(1, dt * 3);
                    rot += cur * dt;
                }
                render();
                raf = (visible && !reduce) ? requestAnimationFrame(tick) : 0;
            };
            const start = () => { if (!raf && visible && !reduce) { last = performance.now(); raf = requestAnimationFrame(tick); } };

            items.forEach((it) => it.el.addEventListener('click', () => {
                target = -it.ang; hold = 0;
                if (reduce) { rot = target; render(); } else start();
            }));
            stage.addEventListener('mouseenter', () => { hover = true; });
            stage.addEventListener('mouseleave', () => { hover = false; });
            new IntersectionObserver((en) => { visible = en[0].isIntersecting; if (visible) start(); }, { threshold: 0.05 }).observe(stage);
            window.addEventListener('resize', () => { measure(); render(); });
            measure(); render(); start();
        })();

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

        // 7. Interactive Multi-Device Showcase (Desktop + Mobile Sync)
        const deviceRoleButtons = document.querySelectorAll('[data-device-role]');
        const desktopPanes = document.querySelectorAll('[data-device-pane]');
        const mobilePanes = document.querySelectorAll('[data-mobile-pane]');
        const stageRoleLabel = document.getElementById('stageRoleLabel');
        const desktopTopTitle = document.getElementById('desktopTopTitle');
        const desktopAvatar = document.getElementById('desktopAvatar');
        const mobileRoleChip = document.getElementById('mobileRoleChip');

        const roleMeta = {
            peserta: { label: 'Tampilan Peserta • Desktop & Mobile', title: 'Dashboard Peserta', avatar: 'PS', chip: 'Peserta' },
            asesor: { label: 'Tampilan Asesor • Desktop & Mobile', title: 'Dashboard Assessor', avatar: 'AS', chip: 'Asesor' },
            operator: { label: 'Tampilan Operator • Desktop & Mobile', title: 'Dashboard Operator', avatar: 'OP', chip: 'Operator' }
        };

        deviceRoleButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const role = btn.dataset.deviceRole;
                deviceRoleButtons.forEach((b) => b.classList.toggle('active', b === btn));
                desktopPanes.forEach((p) => p.classList.toggle('active', p.dataset.devicePane === role));
                mobilePanes.forEach((p) => p.classList.toggle('active', p.dataset.mobilePane === role));
                const meta = roleMeta[role];
                if (meta) {
                    if (stageRoleLabel) stageRoleLabel.textContent = meta.label;
                    if (desktopTopTitle) desktopTopTitle.textContent = meta.title;
                    if (desktopAvatar) desktopAvatar.textContent = meta.avatar;
                    if (mobileRoleChip) mobileRoleChip.textContent = meta.chip;
                }
            });
        });

        // Device Focus Toggle (Desktop <-> Mobile)
        const mockupLaptop = document.getElementById('mockupLaptop');
        const mockupPhone = document.getElementById('mockupPhone');
        const mockupTablet = document.getElementById('mockupTablet');

        if (mockupLaptop && mockupPhone) {
            mockupLaptop.addEventListener('click', () => {
                mockupLaptop.classList.add('is-focused');
                mockupPhone.classList.remove('is-focused');
            });
            mockupPhone.addEventListener('click', (e) => {
                e.stopPropagation();
                mockupPhone.classList.add('is-focused');
                mockupLaptop.classList.remove('is-focused');
            });
        }

        // Subtle 3D Parallax on Desktop Pointer Move
        const deviceStudioBg = document.getElementById('deviceStudioBg');
        if (deviceStudioBg && mockupLaptop && mockupPhone && window.matchMedia('(pointer: fine)').matches) {
            deviceStudioBg.addEventListener('mousemove', (e) => {
                const rect = deviceStudioBg.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                mockupLaptop.style.transform = `rotateY(${x * 6}deg) rotateX(${-y * 4}deg)`;
                mockupPhone.style.transform = mockupPhone.classList.contains('is-focused')
                    ? `translate(${x * 10}px, ${y * 6 - 6}px) scale(1.04)`
                    : `translate(${x * 10}px, ${y * 6}px)`;
                if (mockupTablet) {
                    mockupTablet.style.transform = `translate(${-x * 6}px, ${-y * 4}px)`;
                }
            });
            deviceStudioBg.addEventListener('mouseleave', () => {
                mockupLaptop.style.transform = '';
                mockupPhone.style.transform = '';
                if (mockupTablet) mockupTablet.style.transform = '';
            });
        }

        // Sync Peserta Stepper & Pages across Desktop & Mobile
        const stepPageMeta = {
            1: { topTitle: 'Pendaftaran Sertikom', mobileText: '1/4: Pendaftaran' },
            2: { topTitle: 'Riwayat Pendaftaran', mobileText: '2/4: Validasi' },
            3: { topTitle: 'Jadwal Asesmen', mobileText: '3/4: Ujian' },
            4: { topTitle: 'Hasil Asesmen', mobileText: '4/4: Hasil' }
        };
        let currentSyncStep = 1;
        const desktopStepBtns = document.querySelectorAll('#desktopStepper .mini-step-btn');
        const desktopSideItems = document.querySelectorAll('[data-side-step]');
        const desktopPesertaPages = document.querySelectorAll('[data-peserta-page]');
        const mobilePesertaPages = document.querySelectorAll('[data-mobile-step]');
        const mobileStepText = document.getElementById('mobileStepText');
        const mobileStepBar = document.getElementById('mobileStepBar');
        const mobileNextStepBtn = document.getElementById('mobileNextStepBtn');

        function applySyncStep(step) {
            currentSyncStep = step;
            desktopStepBtns.forEach((btn) => {
                const s = Number(btn.dataset.syncStep);
                btn.classList.toggle('done', s < step);
                btn.classList.toggle('current', s === step);
            });
            desktopSideItems.forEach((item) => {
                item.classList.toggle('active', Number(item.dataset.sideStep) === step);
            });
            desktopPesertaPages.forEach((pane) => {
                pane.classList.toggle('active', Number(pane.dataset.pesertaPage) === step);
            });
            mobilePesertaPages.forEach((pane) => {
                pane.classList.toggle('active', Number(pane.dataset.mobileStep) === step);
            });
            const meta = stepPageMeta[step];
            if (meta) {
                if (desktopTopTitle) desktopTopTitle.textContent = meta.topTitle;
                if (mobileStepText) mobileStepText.textContent = meta.mobileText;
            }
            if (mobileStepBar) mobileStepBar.style.width = `${step * 25}%`;
        }

        desktopStepBtns.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                applySyncStep(Number(btn.dataset.syncStep));
            });
        });
        desktopSideItems.forEach((item) => {
            item.addEventListener('click', (e) => {
                e.stopPropagation();
                applySyncStep(Number(item.dataset.sideStep));
            });
        });
        if (mobileNextStepBtn) {
            mobileNextStepBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                applySyncStep(currentSyncStep >= 4 ? 1 : currentSyncStep + 1);
            });
        }

        // Sync Asesor Score across Desktop & Mobile
        const desktopScoreSlider = document.getElementById('desktopScoreSlider');
        const desktopScoreVal = document.getElementById('desktopScoreVal');
        const desktopScoreBadge = document.getElementById('desktopScoreBadge');
        const desktopCertState = document.getElementById('desktopCertState');
        const mobileScoreVal = document.getElementById('mobileScoreVal');
        const mobileScoreBadge = document.getElementById('mobileScoreBadge');
        const mobileCertNote = document.getElementById('mobileCertNote');

        function applySyncScore(val) {
            const score = Number(val);
            const passed = score >= 70;
            if (desktopScoreSlider) desktopScoreSlider.value = score;
            if (desktopScoreVal) desktopScoreVal.textContent = score;
            if (mobileScoreVal) mobileScoreVal.textContent = score;
            if (desktopScoreBadge) {
                desktopScoreBadge.className = `mini-badge ${passed ? 'ok' : 'err'}`;
                desktopScoreBadge.textContent = passed ? 'LULUS' : 'TIDAK LULUS';
            }
            if (mobileScoreBadge) {
                mobileScoreBadge.className = `mini-badge ${passed ? 'ok' : 'err'}`;
                mobileScoreBadge.textContent = passed ? 'LULUS' : 'TIDAK LULUS';
            }
            if (desktopCertState) {
                desktopCertState.textContent = passed ? 'Siap Diterbitkan' : 'Terkunci (< 70)';
                desktopCertState.style.color = passed ? '#15803d' : '#b91c1c';
            }
            if (mobileCertNote) {
                mobileCertNote.textContent = passed ? 'Sertifikat PDF dapat diterbitkan' : 'Tidak lulus — sertifikat terkunci';
                mobileCertNote.style.color = passed ? '#15803d' : '#b91c1c';
            }
        }

        if (desktopScoreSlider) {
            desktopScoreSlider.addEventListener('input', (e) => applySyncScore(e.target.value));
            desktopScoreSlider.addEventListener('click', (e) => e.stopPropagation());
        }
        document.querySelectorAll('[data-mobile-preset]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                applySyncScore(btn.dataset.mobilePreset);
            });
        });

        // Sync Operator Verification Toggle across Desktop & Mobile
        let isVerified = false;
        const desktopVerifBadge = document.getElementById('desktopVerifBadge');
        const mobileVerifBadge = document.getElementById('mobileVerifBadge');
        const desktopToggleVerif = document.getElementById('desktopToggleVerif');
        const mobileToggleVerif = document.getElementById('mobileToggleVerif');

        function toggleSyncVerif(e) {
            e.stopPropagation();
            isVerified = !isVerified;
            [desktopVerifBadge, mobileVerifBadge].forEach((badge) => {
                if (!badge) return;
                badge.className = `mini-badge ${isVerified ? 'ok' : 'warn'}`;
                badge.textContent = isVerified ? 'Terverifikasi' : 'Pending';
            });
            if (desktopToggleVerif) {
                desktopToggleVerif.textContent = isVerified ? 'Reset' : 'Verifikasi';
                desktopToggleVerif.classList.toggle('alt', isVerified);
            }
        }

        if (desktopToggleVerif) desktopToggleVerif.addEventListener('click', toggleSyncVerif);
        if (mobileToggleVerif) mobileToggleVerif.addEventListener('click', toggleSyncVerif);
    </script>
</body>

</html>