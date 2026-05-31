<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Piyush Kumar Portfolio</title>
    <meta name="description" content="{{ $settings['hero_description'] ?? 'Developer portfolio with Laravel, Python, and modern UI' }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <style>
        :root {
            color-scheme: dark;
            --bg: #020617;
            --surface: rgba(14, 20, 48, 0.92);
            --surface-soft: rgba(22, 29, 68, 0.95);
            --surface-alt: rgba(19, 40, 86, 0.95);
            --secondary-bg: rgba(255, 255, 255, 0.08);
            --secondary-bg-hover: rgba(255, 255, 255, 0.14);
            --text: #eef2ff;
            --text-muted: #9bb3d6;
            --border: rgba(148, 163, 184, 0.12);
            --accent: #5f9cff;
            --accent-soft: rgba(95, 156, 255, 0.16);
            --shadow: 0 32px 90px rgba(0, 0, 0, 0.25);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top left, rgba(95, 156, 255, 0.18), transparent 24%),
                        radial-gradient(circle at bottom right, rgba(149, 66, 255, 0.14), transparent 20%),
                        linear-gradient(180deg, #010312 0%, #08102d 100%);
            line-height: 1.65;
            overflow-x: hidden;
            position: relative;
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            z-index: -1;
            pointer-events: none;
            border-radius: 50%;
            filter: blur(140px);
            opacity: 0.35;
        }

        body::before {
            width: 520px;
            height: 520px;
            top: -120px;
            left: -80px;
            background: rgba(95, 156, 255, 0.22);
        }

        body::after {
            width: 420px;
            height: 420px;
            right: -60px;
            bottom: -120px;
            background: rgba(149, 66, 255, 0.18);
        }

        body.light {
            color-scheme: light;
            --bg: #f8fafc;
            --surface: rgba(255, 255, 255, 0.95);
            --surface-soft: rgba(248, 250, 252, 0.98);
            --surface-alt: rgba(248, 250, 252, 0.98);
            --secondary-bg: rgba(15, 23, 42, 0.08);
            --secondary-bg-hover: rgba(15, 23, 42, 0.14);
            --text: #0f172a;
            --text-muted: #64748b;
            --border: rgba(15, 23, 42, 0.08);
            --accent: #2563eb;
            --accent-soft: rgba(37, 99, 235, 0.16);
            --shadow: 0 32px 90px rgba(15, 23, 42, 0.12);
            background: radial-gradient(circle at top left, rgba(37, 99, 235, 0.12), transparent 24%),
                        linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
        }

        .page {
            width: min(1200px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 56px;
        }

        .top-nav {
            position: fixed;
            top: 12px;
            width: 100%;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            background: rgba(4, 10, 30, 0.76);
            border: 1px solid rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            border-radius: 999px;
            z-index: 50;
        }

        body.light .top-nav {
            background: rgba(255, 255, 255, 0.92);
            border-color: rgba(15, 23, 42, 0.1);
        }

        .nav-links,
        .nav-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .section {
            margin-top: 56px;
            scroll-margin-top: 96px;
        }

        .section:first-child {
            margin-top: 0;
        }

        .hero-section {
            padding-top: 0;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(420px, 0.9fr);
            gap: 32px;
            align-items: start;
            margin-top: 48px;
        }

        .hero-copy {
            margin-top: 100px;
            max-width: 640px;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.8rem, 5vw, 4.6rem);
            line-height: 1.02;
        }

        .hero-lead {
            margin: 18px 0 0;
            max-width: 760px;
            color: var(--text-muted);
            font-size: 1.03rem;
            line-height: 1.85;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 24px;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        .hero-badges .badge {
            color: var(--text);
            background: rgba(95, 156, 255, 0.14);
            border: 1px solid rgba(95, 156, 255, 0.22);
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .hero-panel {
            margin-top: 100px;
            display: grid;
            gap: 20px;
            width: min(100%, 520px);
            padding: 26px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 36px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            justify-self: center;
        }

        .profile-card {
            display: grid;
            gap: 18px;
            text-align: center;
            padding: 24px 24px 26px;
            background: var(--surface);
            border-radius: 30px;
            border: 1px solid var(--border);
            justify-items: center;
            overflow: hidden;
        }

        .profile-image-frame {
            width: min(240px, calc(100% - 40px));
            margin: 0 auto;
            aspect-ratio: 1 / 1;
            padding: 14px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.20), rgba(95, 156, 255, 0.08));
            border: 1px solid rgba(255, 255, 255, 0.34);
            border-radius: 34px;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.14);
            overflow: hidden;
        }

        .profile-avatar {
            width: 100%;
            height: 100%;
            border-radius: 26px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.92);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.14);
            display: block;
        }

        .profile-meta {
            display: grid;
            gap: 8px;
            justify-items: center;
            width: 100%;
        }

        .profile-meta strong {
            font-size: 1.35rem;
            color: var(--text);
        }

        .profile-meta span {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .detail-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
        }

        .detail-item {
            padding: 20px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            text-align: left;
        }

        .detail-item span {
            display: block;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .detail-item strong {
            display: block;
            color: var(--text);
            font-size: 1rem;
        }

        .social-panel {
            display: grid;
            gap: 12px;
            padding: 20px;
            border-radius: 24px;
            background: var(--surface-alt);
            border: 1px solid rgba(95, 156, 255, 0.16);
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
        }

        .social-panel a {
            display: inline-flex;
            justify-content: center;
            width: 100%;
            padding: 14px 16px;
            border-radius: 999px;
            background: rgba(19, 40, 86, 0.95);
            color: var(--text);
            font-weight: 600;
            transition: transform 180ms ease, background-color 180ms ease;
        }

        .social-panel a:hover {
            transform: translateY(-2px);
            background: rgba(95, 156, 255, 0.18);
        }

        .surface {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 28px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(20px);
        }

        .about-panel {
            padding: 28px 32px;
            line-height: 1.88;
            color: var(--text-muted);
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 28px;
        }

        .section-heading h2 {
            font-size: clamp(1.75rem, 2.2vw, 2.2rem);
        }

        .feature-grid,
        .project-grid,
        .skill-grid,
        .contact-grid {
            display: grid;
            gap: 24px;
        }

        .feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .feature-card,
        .project-card,
        .skill-card,
        .contact-card {
            padding: 28px;
            border-radius: 28px;
            background: var(--surface);
            border: 1px solid var(--border);
            transition: transform 220ms ease, border-color 220ms ease;
        }

        .feature-card:hover,
        .project-card:hover,
        .skill-card:hover,
        .contact-card:hover {
            transform: translateY(-4px);
            border-color: rgba(95, 156, 255, 0.22);
        }

        .project-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .project-card h3,
        .feature-card h3,
        .skill-card h3 {
            margin: 16px 0 0;
            font-size: 1.3rem;
        }

        .project-card p,
        .feature-card p,
        .skill-card p {
            margin-top: 16px;
            color: var(--text-muted);
            line-height: 1.8;
        }

        .project-card .button.small {
            padding: 10px 16px;
            font-size: 0.9rem;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .skill-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .form-control {
            width: 100%;
            border-radius: 18px;
            border: 1px solid var(--border);
            padding: 16px 18px;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text);
        }

        .form-control:focus {
            outline: none;
            border-color: rgba(95, 156, 255, 0.45);
            box-shadow: 0 0 0 4px rgba(95, 156, 255, 0.08);
            background: rgba(255, 255, 255, 0.12);
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .contact-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .contact-card-link {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 22px;
            border-radius: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-weight: 700;
            text-align: center;
            transition: transform 180ms ease, border-color 180ms ease, background 180ms ease;
        }

        .contact-card-link:hover {
            transform: translateY(-2px);
            border-color: rgba(95, 156, 255, 0.24);
            background: rgba(95, 156, 255, 0.12);
        }

        .contact-action {
            margin-top: 24px;
            display: flex;
            justify-content: center;
        }

        .message {
            padding: 22px;
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            margin-top: 24px;
        }

        footer {
            margin-top: 56px;
            text-align: center;
            color: var(--text-muted);
        }

        .nav-link {
            color: var(--text);
            font-weight: 600;
            transition: color 180ms ease;
        }

        .nav-link:hover {
            color: var(--accent);
        }

        .button,
        .button.secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 22px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 180ms ease, background-color 180ms ease, border-color 180ms ease, color 180ms ease;
        }

        .button {
            background: var(--accent);
            color: var(--text);
        }

        .button.secondary {
            background: var(--secondary-bg);
            color: var(--text);
            border-color: rgba(255, 255, 255, 0.14);
        }

        .button:hover,
        .button.secondary:hover {
            transform: translateY(-2px);
        }

        .button:hover {
            background: var(--accent-soft);
        }

        .button.secondary:hover {
            background: var(--secondary-bg-hover);
        }

        .button.small {
            padding: 10px 16px;
            font-size: 0.95rem;
        }

        @media (max-width: 980px) {
            .hero-grid,
            .feature-grid,
            .project-grid,
            .skill-grid,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .top-nav {
                align-items: flex-start;
                border-radius: 24px;
                padding: 14px;
            }

            .nav-links,
            .nav-actions {
                gap: 8px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .profile-image-frame {
                width: min(240px, calc(100% - 40px));
                padding: 12px;
            }
        }

        @media (max-width: 640px) {
            body {
                line-height: 1.55;
            }

            .page {
                width: min(100% - 20px, 1200px);
                padding: 12px 0 36px;
            }

            .top-nav {
                top: 8px;
                justify-content: center;
            }

            .nav-links,
            .nav-actions {
                justify-content: center;
                width: 100%;
            }

            .section {
                margin-top: 38px;
                scroll-margin-top: 170px;
            }

            .hero-grid {
                gap: 22px;
                margin-top: 28px;
            }

            h1 {
                font-size: clamp(2.25rem, 12vw, 3rem);
            }

            .hero-lead {
                margin-top: 14px;
                font-size: 0.98rem;
                line-height: 1.7;
            }

            .hero-actions,
            .hero-badges {
                gap: 10px;
                margin-top: 18px;
            }

            .button,
            .button.secondary {
                padding: 11px 15px;
                font-size: 0.9rem;
            }

            .hero-panel,
            .profile-card,
            .feature-card,
            .project-card,
            .skill-card,
            .contact-card,
            .surface {
                border-radius: 20px;
            }

            .hero-panel,
            .profile-card,
            .feature-card,
            .project-card,
            .skill-card,
            .about-panel {
                padding: 18px;
            }

            .section-heading {
                display: grid;
                gap: 14px;
                margin-bottom: 18px;
            }

            .search-form {
                align-items: stretch;
            }

            .form-control {
                padding: 13px 15px;
                border-radius: 14px;
            }
        }
    </style>
</head>
<body class="{{ request()->cookie('theme', 'dark') === 'light' ? 'light' : '' }}" data-theme="{{ request()->cookie('theme', 'dark') }}">
    <div class="page">
        @yield('content')
    </div>

    <script>
        const themeToggle = document.querySelector('#themeToggle');
        const root = document.documentElement;
        const body = document.body;

        function updateTheme(theme) {
            if (theme === 'light') {
                body.classList.add('light');
            } else {
                body.classList.remove('light');
            }
            document.cookie = `theme=${theme};path=/;max-age=${60*60*24*365}`;
        }

        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const nextTheme = body.classList.contains('light') ? 'dark' : 'light';
                updateTheme(nextTheme);
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
