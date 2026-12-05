<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="ETHES GATE membantu pengelolaan kas, approval, transfer, dan laporan keuangan secara teratur dan transparan.">
        <meta name="theme-color" content="#1F4D3A">
        <title>ETHES GATE — CASH MANAGEMENT SYSTEM</title>
        <style>
            :root {
                color-scheme: light;
                --green: #1F4D3A;
                --green-deep: #173c2d;
                --green-soft: #eaf0eb;
                --cream: #f7f5ee;
                --white: #fff;
                --gold: #D4AF37;
                --ink: #17251e;
                --muted: #647168;
                --line: #e7e9e3;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
                background: var(--cream);
                color: var(--ink);
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                -webkit-font-smoothing: antialiased;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            a:focus-visible {
                outline: 3px solid var(--gold);
                outline-offset: 4px;
            }

            .page-shell {
                width: min(1160px, calc(100% - 48px));
                margin: 0 auto;
            }

            .topbar {
                display: flex;
                min-height: 92px;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 12px;
            }

            .brand-mark {
                display: grid;
                width: 46px;
                height: 46px;
                place-items: center;
                border-radius: 14px;
                background: var(--green);
                color: var(--gold);
            }

            .brand-mark svg {
                width: 28px;
                height: 28px;
            }

            .brand-name {
                display: block;
                color: var(--green);
                font-size: 15px;
                font-weight: 800;
                letter-spacing: .12em;
                line-height: 1.15;
            }

            .brand-caption {
                display: block;
                margin-top: 5px;
                color: var(--muted);
                font-size: 9px;
                font-weight: 700;
                letter-spacing: .16em;
            }

            .nav-actions {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .button {
                display: inline-flex;
                min-height: 46px;
                align-items: center;
                justify-content: center;
                gap: 9px;
                padding: 0 21px;
                border: 1px solid transparent;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 700;
                transition: background-color .18s ease, color .18s ease, transform .18s ease;
            }

            .button:hover {
                transform: translateY(-1px);
            }

            .button-quiet {
                color: var(--green);
            }

            .button-quiet:hover {
                background: var(--green-soft);
            }

            .button-gold {
                background: var(--gold);
                color: var(--green-deep);
            }

            .button-gold:hover {
                background: #e0bd4b;
            }

            .button-outline {
                border-color: rgba(31, 77, 58, .28);
                color: var(--green);
            }

            .button-outline:hover {
                background: var(--green-soft);
            }

            .hero {
                display: grid;
                min-height: 570px;
                grid-template-columns: 1.02fr .98fr;
                align-items: center;
                gap: 64px;
                padding: 54px 0 76px;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                color: var(--green);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: .16em;
                text-transform: uppercase;
            }

            .eyebrow::before {
                width: 22px;
                height: 2px;
                background: var(--gold);
                content: "";
            }

            .hero h1 {
                margin: 22px 0 0;
                color: var(--green);
                font-size: clamp(56px, 7.5vw, 88px);
                font-weight: 800;
                letter-spacing: -.075em;
                line-height: .96;
            }

            .hero h1 span {
                color: var(--gold);
            }

            .hero-subtitle {
                margin: 21px 0 0;
                color: var(--green-deep);
                font-size: 13px;
                font-weight: 800;
                letter-spacing: .2em;
            }

            .hero-copy {
                max-width: 470px;
                margin: 20px 0 0;
                color: var(--muted);
                font-size: 17px;
                line-height: 1.75;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 31px;
            }

            .hero-actions .button {
                min-height: 52px;
                padding: 0 24px;
            }

            .hero-note {
                display: flex;
                align-items: center;
                gap: 9px;
                margin-top: 25px;
                color: var(--muted);
                font-size: 12px;
            }

            .hero-note svg {
                width: 17px;
                height: 17px;
                color: var(--green);
            }

            .preview-wrap {
                position: relative;
                padding: 22px;
            }

            .preview-wrap::before,
            .preview-wrap::after {
                position: absolute;
                z-index: 0;
                border-radius: 50%;
                content: "";
            }

            .preview-wrap::before {
                top: -5px;
                right: 7%;
                width: 82px;
                height: 82px;
                background: var(--gold);
                opacity: .8;
            }

            .preview-wrap::after {
                bottom: -7px;
                left: -2px;
                width: 53px;
                height: 53px;
                background: #dce5dc;
            }

            .preview-card {
                position: relative;
                z-index: 1;
                overflow: hidden;
                padding: 25px;
                border: 1px solid rgba(255, 255, 255, .14);
                border-radius: 22px;
                background: var(--green);
                box-shadow: 0 28px 65px rgba(31, 77, 58, .2);
                color: var(--white);
            }

            .preview-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .preview-heading {
                display: flex;
                align-items: center;
                gap: 11px;
                font-size: 13px;
                font-weight: 700;
            }

            .preview-icon {
                display: grid;
                width: 37px;
                height: 37px;
                place-items: center;
                border: 1px solid rgba(255, 255, 255, .18);
                border-radius: 11px;
                color: var(--gold);
            }

            .preview-icon svg {
                width: 20px;
                height: 20px;
            }

            .preview-label {
                padding: 7px 10px;
                border: 1px solid rgba(255, 255, 255, .2);
                border-radius: 999px;
                color: #e5e9e3;
                font-size: 9px;
                font-weight: 700;
                letter-spacing: .09em;
                text-transform: uppercase;
            }

            .preview-balance {
                margin-top: 25px;
                padding: 20px;
                border: 1px solid rgba(255, 255, 255, .13);
                border-radius: 15px;
                background: rgba(255, 255, 255, .07);
            }

            .preview-balance p,
            .preview-balance strong {
                display: block;
                margin: 0;
            }

            .preview-balance p {
                color: #d4dfd6;
                font-size: 11px;
            }

            .preview-balance strong {
                margin-top: 8px;
                font-size: 21px;
                font-weight: 700;
                letter-spacing: .01em;
            }

            .preview-chart {
                display: flex;
                height: 105px;
                align-items: end;
                gap: 10px;
                margin-top: 19px;
                padding: 0 5px;
                border-bottom: 1px solid rgba(255, 255, 255, .22);
            }

            .preview-chart span {
                flex: 1;
                min-width: 8px;
                border-radius: 5px 5px 0 0;
                background: linear-gradient(180deg, #e0c65e, #bb9730);
                opacity: .95;
            }

            .preview-chart span:nth-child(1) { height: 34%; }
            .preview-chart span:nth-child(2) { height: 53%; }
            .preview-chart span:nth-child(3) { height: 44%; }
            .preview-chart span:nth-child(4) { height: 72%; }
            .preview-chart span:nth-child(5) { height: 60%; }
            .preview-chart span:nth-child(6) { height: 88%; }
            .preview-chart span:nth-child(7) { height: 76%; }
            .preview-chart span:nth-child(8) { height: 100%; }

            .preview-bottom {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
                margin-top: 15px;
            }

            .preview-stat {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px;
                border: 1px solid rgba(255, 255, 255, .14);
                border-radius: 12px;
                color: #edf2ed;
                font-size: 10px;
                line-height: 1.45;
            }

            .preview-stat svg {
                width: 18px;
                height: 18px;
                flex: 0 0 auto;
                color: var(--gold);
            }

            .features {
                padding: 65px 0 78px;
                border-top: 1px solid var(--line);
            }

            .section-heading {
                display: flex;
                align-items: end;
                justify-content: space-between;
                gap: 24px;
                margin-bottom: 27px;
            }

            .section-heading h2 {
                margin: 12px 0 0;
                color: var(--green);
                font-size: clamp(28px, 4vw, 38px);
                font-weight: 750;
                letter-spacing: -.045em;
            }

            .section-heading > p {
                max-width: 360px;
                margin: 0 0 4px;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.65;
            }

            .feature-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }

            .feature-card {
                min-height: 206px;
                padding: 23px;
                border: 1px solid var(--line);
                border-radius: 16px;
                background: var(--white);
                transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease;
            }

            .feature-card:hover {
                transform: translateY(-3px);
                border-color: #cbd9ce;
                box-shadow: 0 14px 32px rgba(31, 77, 58, .07);
            }

            .feature-icon {
                display: grid;
                width: 44px;
                height: 44px;
                place-items: center;
                border-radius: 13px;
                background: var(--green-soft);
                color: var(--green);
            }

            .feature-card:nth-child(even) .feature-icon {
                background: #f8f1d9;
                color: #806519;
            }

            .feature-icon svg {
                width: 22px;
                height: 22px;
            }

            .feature-card h3 {
                margin: 19px 0 0;
                color: var(--green);
                font-size: 16px;
                font-weight: 750;
            }

            .feature-card p {
                margin: 9px 0 0;
                color: var(--muted);
                font-size: 13px;
                line-height: 1.65;
            }

            .footer {
                display: flex;
                min-height: 76px;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                border-top: 1px solid var(--line);
                color: var(--muted);
                font-size: 12px;
            }

            .footer strong {
                color: var(--green);
                font-weight: 750;
                letter-spacing: .08em;
            }

            @media (max-width: 900px) {
                .hero {
                    min-height: 0;
                    grid-template-columns: 1fr 1fr;
                    gap: 30px;
                    padding: 48px 0 65px;
                }

                .hero h1 {
                    font-size: clamp(54px, 8vw, 76px);
                }

                .preview-wrap {
                    padding: 12px;
                }

                .preview-card {
                    padding: 20px;
                }

                .feature-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 640px) {
                .page-shell {
                    width: min(100% - 36px, 480px);
                }

                .topbar {
                    min-height: 76px;
                    gap: 12px;
                }

                .brand {
                    gap: 9px;
                }

                .brand-mark {
                    width: 40px;
                    height: 40px;
                    border-radius: 12px;
                }

                .brand-name {
                    font-size: 13px;
                }

                .brand-caption {
                    font-size: 8px;
                }

                .nav-actions {
                    gap: 3px;
                }

                .nav-actions .button {
                    min-height: 40px;
                    padding: 0 12px;
                    font-size: 12px;
                }

                .hero {
                    grid-template-columns: 1fr;
                    gap: 30px;
                    padding: 47px 0 55px;
                }

                .hero h1 {
                    margin-top: 18px;
                    font-size: clamp(58px, 17vw, 78px);
                }

                .hero-subtitle {
                    font-size: 11px;
                    letter-spacing: .16em;
                }

                .hero-copy {
                    font-size: 15px;
                }

                .hero-actions {
                    margin-top: 24px;
                }

                .hero-actions .button {
                    min-height: 48px;
                    padding: 0 18px;
                }

                .preview-wrap {
                    padding: 12px 8px;
                }

                .preview-card {
                    padding: 19px;
                }

                .features {
                    padding: 47px 0 55px;
                }

                .section-heading {
                    display: block;
                    margin-bottom: 21px;
                }

                .section-heading > p {
                    margin-top: 11px;
                }

                .feature-grid {
                    grid-template-columns: 1fr;
                    gap: 11px;
                }

                .feature-card {
                    min-height: 0;
                    padding: 19px;
                }

                .feature-card h3 {
                    margin-top: 14px;
                }

                .footer {
                    min-height: 68px;
                    font-size: 10px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                *,
                *::before,
                *::after {
                    scroll-behavior: auto !important;
                    transition-duration: .01ms !important;
                }
            }
        </style>
    </head>
    <body>
        <header class="page-shell topbar">
            <a class="brand" href="{{ url('/') }}" aria-label="ETHES GATE, halaman utama">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M7 25V14a9 9 0 0 1 18 0v11M12 25V15a4 4 0 0 1 8 0v10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M4 25h24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-name">ETHES GATE</span>
                    <span class="brand-caption">CASH MANAGEMENT SYSTEM</span>
                </span>
            </a>

            <nav class="nav-actions" aria-label="Navigasi akun">
                @if (Route::has('login'))
                    <a class="button button-quiet" href="{{ route('login') }}">Login</a>
                @endif
                @if (Route::has('register'))
                    <a class="button button-gold" href="{{ route('register') }}">Register</a>
                @endif
            </nav>
        </header>

        <main>
            <section class="page-shell hero" aria-labelledby="hero-title">
                <div>
                    <p class="eyebrow">Pengelolaan keuangan yang terarah</p>
                    <h1 id="hero-title">ETHES <span>GATE</span></h1>
                    <p class="hero-subtitle">CASH MANAGEMENT SYSTEM</p>
                    <p class="hero-copy">
                        Kelola kas dan bank, ajukan serta setujui transaksi, dan pantau arus keuangan dalam satu sistem yang tertata dan transparan.
                    </p>
                    <div class="hero-actions">
                        @if (Route::has('login'))
                            <a class="button button-gold" href="{{ route('login') }}">
                                Masuk ke sistem
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a class="button button-outline" href="{{ route('register') }}">Buat akun</a>
                        @endif
                    </div>
                    <p class="hero-note">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="m5 10 3.2 3.2L15.5 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="1.4"/>
                        </svg>
                        Alur keuangan tercatat, mudah ditelusuri, dan terkontrol.
                    </p>
                </div>

                <div class="preview-wrap" aria-label="Ilustrasi ringkasan dashboard keuangan">
                    <div class="preview-card">
                        <div class="preview-top">
                            <div class="preview-heading">
                                <span class="preview-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6m4 6V4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Ringkasan keuangan
                            </div>
                            <span class="preview-label">Ilustrasi</span>
                        </div>

                        <div class="preview-balance">
                            <p>Pemantauan arus kas</p>
                            <strong>Kas dan Bank</strong>
                            <div class="preview-chart" aria-hidden="true">
                                <span></span><span></span><span></span><span></span>
                                <span></span><span></span><span></span><span></span>
                            </div>
                        </div>

                        <div class="preview-bottom">
                            <div class="preview-stat">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M8 12.5 10.5 15 16 9.5M12 3l2.4 1.4 2.8-.1.9 2.6 2.2 1.8-.9 2.7.9 2.7-2.2 1.8-.9 2.6-2.8-.1L12 20l-2.4-1.4-2.8.1-.9-2.6-2.2-1.8.9-2.7-.9-2.7 2.2-1.8.9-2.6 2.8.1L12 3Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Proses approval terpantau
                            </div>
                            <div class="preview-stat">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 7h15m0 0-3-3m3 3-3 3M20 17H5m0 0 3-3m-3 3 3 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Transaksi tercatat rapi
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="page-shell features" aria-labelledby="features-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">Fitur utama</p>
                        <h2 id="features-title">Keuangan dalam kendali</h2>
                    </div>
                    <p>Perangkat kerja untuk mendukung pencatatan dan pengawasan transaksi keuangan sehari-hari.</p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M3.5 9h17M5 9V6.5L12 3l7 3.5V9M5 20.5h14M7 9v8m5-8v8m5-8v8M3.5 17h17v3.5h-17V17Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Manajemen Kas</h3>
                        <p>Pantau akun kas dan bank serta catat perubahan saldo dengan lebih teratur.</p>
                    </article>

                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M8 12.5 10.5 15 16 9.5M12 3l2.4 1.4 2.8-.1.9 2.6 2.2 1.8-.9 2.7.9 2.7-2.2 1.8-.9 2.6-2.8-.1L12 20l-2.4-1.4-2.8.1-.9-2.6-2.2-1.8.9-2.7-.9-2.7 2.2-1.8.9-2.6 2.8.1L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Approval</h3>
                        <p>Kelola pengajuan melalui tahapan persetujuan yang jelas dan terdokumentasi.</p>
                    </article>

                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h15m0 0-3-3m3 3-3 3M20 17H5m0 0 3-3m-3 3 3 3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Transfer</h3>
                        <p>Catat perpindahan dana antar akun dengan jejak transaksi yang mudah ditelusuri.</p>
                    </article>

                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 20V10m7 10V4m7 16v-7M3 20.5h18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h3>Laporan</h3>
                        <p>Tinjau catatan Cash Ledger untuk membantu memantau aktivitas keuangan.</p>
                    </article>
                </div>
            </section>
        </main>

        <footer class="page-shell footer">
            <span><strong>ETHES GATE</strong> &nbsp;·&nbsp; Cash Management System</span>
            <span>&copy; {{ date('Y') }} ETHES GATE</span>
        </footer>
    </body>
</html>
