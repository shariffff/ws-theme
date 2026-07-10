<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#000000" />
<title>Instant WordPress sites — WordSail</title>
<meta name="description" content="Launch a WordPress site in seconds. Free to start — no servers, no setup, no waiting." />
<link rel="icon" href="/favicon.ico" sizes="any" />
<link rel="icon" href="/favicon.svg" type="image/svg+xml" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&family=Roboto+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
<script>document.documentElement.classList.add('js');</script>
<style>
    :root {
        color-scheme: dark;
        /* DigitalOcean brand palette */
        --ls-paper: #000000;
        --ls-paper-deep: #001515;               /* deep-50 */
        --ls-ink: #f4f5f5;                      /* deep-1000 */
        --ls-abyss: #031f1e;                    /* deep-100 */
        --ls-ink-soft: #9db5b2;                 /* deep-800 */
        --ls-foam: #ffffff;
        --ls-sea: #6fe0ed;
        --ls-sea-hover: #8ee8f2;
        --ls-sea-tint: rgb(111 224 237 / 0.12);
        --ls-card: #000f0f;
        --ls-sun-tint: #300091;                 /* purple-100 */
        --ls-purple: #6414ee;                   /* purple-200 */
        --ls-purple-soft: #a8a4ee;              /* purple-300 */
        --ls-coral: #d8907e;                    /* coral-200 */
        --ls-coral-tint: #421d14;               /* coral-800 */
        --ls-terracota: #d74623;
        --ls-line: rgb(255 255 255 / 0.1);
        --ls-live: #00c483;                     /* green-200 */
    }
    ::selection { background: var(--ls-sea); color: #000; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { -webkit-text-size-adjust: 100%; }
    body {
        min-height: 100vh;
        background: var(--ls-paper);
        color: var(--ls-ink);
        font-family: 'Roboto', ui-sans-serif, system-ui, sans-serif;
        font-kerning: normal;
        line-height: 1.5;
        position: relative;
    }
    body::after {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 60;
        pointer-events: none;
        opacity: 0.05;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    a { color: inherit; text-decoration: none; }
    ul { list-style: none; }
    svg { display: block; }

    .ls-display {
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .ls-mono {
        font-family: 'Roboto Mono', ui-monospace, 'SF Mono', 'Menlo', monospace;
    }
    .container {
        max-width: 72rem;
        margin: 0 auto;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    /* ── Animations ── */
    @keyframes ls-rise {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes ls-fade {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes ls-ping {
        75%, 100% { transform: scale(2.4); opacity: 0; }
    }
    .ls-rise {
        animation: ls-rise 700ms cubic-bezier(0.22, 1, 0.36, 1) both;
        animation-delay: calc(var(--i, 0) * 110ms);
    }
    .ls-fade { animation: ls-fade 500ms ease-out both; }
    .ls-ping { animation: ls-ping 2.2s cubic-bezier(0, 0, 0.2, 1) infinite; }
    @media (prefers-reduced-motion: reduce) {
        .ls-rise, .ls-fade { animation: ls-fade 150ms ease-out both; animation-delay: 0ms; }
        .ls-ping { animation: none; }
        .ls-plus { transition: none; }
    }

    /* ── Nav ── */
    .site-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--ls-ink);
    }
    .brand svg { width: 1.5rem; height: 1.5rem; color: var(--ls-sea); }
    .brand-name { font-size: 1.25rem; }
    .site-nav { display: flex; align-items: center; gap: 0.5rem; }
    .nav-login {
        padding: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--ls-ink-soft);
        transition: color 150ms;
    }
    .nav-login:hover { color: var(--ls-ink); }
    .btn-ink {
        border-radius: 9999px;
        background: var(--ls-ink);
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #000;
        transition: background-color 150ms, color 150ms;
    }
    .btn-ink:hover { background: var(--ls-sea); color: #000; }
    @media (min-width: 640px) {
        .site-nav { gap: 1.5rem; }
    }

    /* ── Hero ── */
    .hero { position: relative; isolation: isolate; }
    .hero-bg {
        position: absolute;
        inset: 0;
        z-index: -10;
        overflow: hidden;
    }
    .wash-sea {
        position: absolute;
        top: -10rem;
        right: -12%;
        width: 46rem;
        height: 46rem;
        border-radius: 9999px;
        background: radial-gradient(closest-side, rgb(46 154 168 / 0.3), transparent 72%);
    }
    .wash-sun {
        position: absolute;
        bottom: -12rem;
        left: -14%;
        width: 38rem;
        height: 38rem;
        border-radius: 9999px;
        background: radial-gradient(closest-side, rgb(100 20 238 / 0.22), transparent 72%);
    }
    .hero-rings {
        position: absolute;
        top: -8rem;
        right: -6rem;
        width: 26rem;
        height: 26rem;
        color: var(--ls-sea);
        opacity: 0.12;
    }
    .hero-grid {
        display: grid;
        align-items: center;
        gap: 3.5rem;
        padding-top: clamp(3rem, 7vw, 6rem);
        padding-bottom: clamp(4rem, 9vw, 8rem);
    }
    @media (min-width: 1024px) {
        .hero-grid { grid-template-columns: 1.05fr 0.95fr; gap: 5rem; }
    }
    .kicker {
        font-size: 0.8125rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--ls-sea);
    }
    .hero h1 {
        margin-top: 1.25rem;
        font-size: clamp(2.75rem, 5vw + 1rem, 4.625rem);
        line-height: 1.04;
        text-wrap: balance;
    }
    .hero h1 span { color: var(--ls-sea); }
    .lede {
        margin-top: 1.5rem;
        max-width: 52ch;
        font-size: 1.125rem;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }
    .hero-ctas {
        margin-top: 2.25rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        column-gap: 1.75rem;
        row-gap: 1rem;
    }
    .btn-primary {
        border-radius: 9999px;
        background: var(--ls-sea);
        padding: 0.875rem 1.75rem;
        font-size: 1rem;
        font-weight: 600;
        color: #000;
        box-shadow: 0 16px 36px -14px rgb(111 224 237 / 0.4);
        transition: background-color 150ms;
    }
    .btn-primary:hover { background: var(--ls-sea-hover); }
    .link-underline {
        font-size: 1rem;
        font-weight: 600;
        color: var(--ls-ink);
        text-decoration: underline;
        text-decoration-color: var(--ls-line);
        text-decoration-thickness: 2px;
        text-underline-offset: 4px;
        transition: text-decoration-color 150ms;
    }
    .link-underline:hover { text-decoration-color: var(--ls-sea); }
    .hero-note {
        margin-top: 1.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--ls-ink-soft);
    }

    /* ── Launch card ── */
    .launch { position: relative; }
    .launch-backdrop-a {
        position: absolute;
        left: -0.5rem;
        right: -0.5rem;
        top: 1rem;
        bottom: -1rem;
        transform: rotate(1.5deg);
        border-radius: 1rem;
        background: var(--ls-sea-tint);
    }
    .launch-backdrop-b {
        position: absolute;
        left: -0.25rem;
        right: -0.25rem;
        top: 0.5rem;
        bottom: -0.5rem;
        transform: rotate(-0.75deg);
        border-radius: 1rem;
        border: 1px solid var(--ls-line);
        background: rgb(255 255 255 / 0.04);
    }
    .launch-card {
        position: relative;
        border-radius: 1rem;
        border: 1px solid var(--ls-line);
        background: var(--ls-card);
        box-shadow:
            0 40px 70px -30px rgb(0 0 0 / 0.7),
            0 0 80px -20px rgb(111 224 237 / 0.2),
            inset 0 1px 0 rgb(255 255 255 / 0.06);
    }
    .launch-chrome {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-bottom: 1px solid var(--ls-line);
        padding: 0.875rem 1.25rem;
    }
    .launch-dots { display: flex; gap: 0.375rem; }
    .launch-dots span {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 9999px;
        background: var(--ls-line);
    }
    .launch-url {
        display: flex;
        min-width: 0;
        flex: 1;
        align-items: center;
        gap: 0.375rem;
        border-radius: 9999px;
        background: var(--ls-sea-tint);
        padding: 0.375rem 0.875rem;
        font-size: 0.8125rem;
        color: var(--ls-ink-soft);
    }
    .launch-url svg { width: 0.75rem; height: 0.75rem; flex-shrink: 0; color: var(--ls-sea); }
    .launch-url-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .launch-url-text strong { font-weight: 600; color: var(--ls-ink); }
    .launch-steps { padding: 1rem 1.25rem; }
    .launch-steps li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.625rem 0;
        font-size: 0.9375rem;
        color: var(--ls-ink-soft);
    }
    .launch-check {
        display: flex;
        width: 1.25rem;
        height: 1.25rem;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        background: var(--ls-sea);
        color: #000;
        flex-shrink: 0;
    }
    .launch-check svg { width: 0.75rem; height: 0.75rem; }
    .launch-live {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        border-top: 1px solid var(--ls-line);
        border-radius: 0 0 1rem 1rem;
        background: #000a0a;
        padding: 1rem 1.25rem;
    }
    .launch-live-state { display: flex; align-items: center; gap: 0.625rem; }
    .live-dot { position: relative; display: flex; width: 0.625rem; height: 0.625rem; }
    .live-dot .ls-ping {
        position: absolute;
        display: inline-flex;
        width: 100%;
        height: 100%;
        border-radius: 9999px;
        background: var(--ls-live);
    }
    .live-dot i {
        position: relative;
        display: inline-flex;
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 9999px;
        background: var(--ls-live);
    }
    .launch-live-label { font-size: 0.875rem; font-weight: 600; color: var(--ls-ink); }
    .launch-open {
        border-radius: 9999px;
        background: var(--ls-ink);
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #000;
        white-space: nowrap;
    }

    /* ── Sections ── */
    .section-rule { border-top: 1px solid var(--ls-line); }
    .section-pad { padding-top: clamp(4rem, 8vw, 7rem); padding-bottom: clamp(4rem, 8vw, 7rem); }
    .h2 {
        font-size: clamp(1.75rem, 2.5vw + 0.75rem, 2.625rem);
        line-height: 1.12;
        text-wrap: balance;
    }
    #how { scroll-margin-top: 2rem; }
    #how .h2 { max-width: 24ch; }

    /* ── Steps ── */
    .steps-grid {
        margin-top: 3.5rem;
        display: grid;
        gap: 3rem;
    }
    @media (min-width: 768px) {
        .steps-grid { grid-template-columns: repeat(3, 1fr); gap: 2.5rem; }
        .steps-grid > div:nth-child(2) { transform: translateY(2rem); }
    }
    .step-blob {
        display: flex;
        width: 5rem;
        height: 5rem;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ls-sea);
        background: var(--ls-sea-tint);
    }

    .steps-grid h3 { margin-top: 1.25rem; font-size: 1.125rem; font-weight: 700; }
    .steps-grid p {
        margin-top: 0.5rem;
        max-width: 38ch;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }

    /* ── Features ── */
    .features-grid { display: grid; gap: 3rem; }
    @media (min-width: 1024px) {
        .features-grid { grid-template-columns: minmax(0, 20rem) 1fr; gap: 5rem; }
        .features-grid > div:first-child { position: sticky; top: 3rem; align-self: start; }
    }
    .features-list { display: grid; column-gap: 3rem; }
    .feature {
        border-bottom: 1px solid var(--ls-line);
        padding: 1.5rem 0;
    }
    .feature:first-child { padding-top: 0; }
    .feature:last-child { border-bottom: 0; }
    @media (min-width: 640px) {
        .features-list { grid-template-columns: repeat(2, 1fr); }
        .feature:nth-child(2) { padding-top: 0; }
        .feature:nth-last-child(-n+2) { border-bottom: 0; }
    }
    .feature dt {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 700;
    }
    .feature-check {
        display: flex;
        width: 1.5rem;
        height: 1.5rem;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        background: var(--ls-sea-tint);
    }
    .feature-check svg { width: 0.875rem; height: 0.875rem; color: var(--ls-sea); }
    .feature dd {
        margin-top: 0.5rem;
        max-width: 40ch;
        font-size: 0.9375rem;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }

    /* ── Waves ── */
    .wave {
        display: block;
        width: 100%;
        height: 2.5rem;
    }
    @media (min-width: 768px) {
        .wave { height: 4rem; }
    }
    .wave--flip { transform: rotate(180deg); }
    .wave--deep { color: var(--ls-paper-deep); }
    .wave--abyss { color: var(--ls-abyss); }

    /* ── Pricing ── */
    .pricing-band { background: var(--ls-paper-deep); }
    .pricing-pad { padding-top: clamp(3rem, 6vw, 5.5rem); padding-bottom: clamp(3rem, 6vw, 5.5rem); }
    .pricing-intro {
        margin-top: 1rem;
        max-width: 52ch;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }
    .plans {
        margin-top: 3rem;
        display: grid;
        gap: 1.5rem;
        max-width: 56rem;
    }
    @media (min-width: 768px) {
        .plans { grid-template-columns: repeat(2, 1fr); }
        .plan--pro { transform: translateY(-0.75rem); }
    }
    .plan {
        display: flex;
        flex-direction: column;
        border-radius: 1rem;
        border: 1px solid var(--ls-line);
        background: rgb(255 255 255 / 0.03);
        padding: 2rem;
    }
    .plan--pro {
        border-color: var(--ls-sea);
        background: var(--ls-card);
        box-shadow: 0 32px 56px -28px rgb(111 224 237 / 0.25);
    }
    .plan-head { display: flex; align-items: center; justify-content: space-between; }
    .plan h3 { font-size: 1.125rem; font-weight: 700; }
    .plan-badge {
        border-radius: 9999px;
        background: var(--ls-coral-tint);
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.025em;
        text-transform: uppercase;
        color: var(--ls-coral);
    }
    .plan-tag { margin-top: 0.25rem; font-size: 0.875rem; color: var(--ls-ink-soft); }
    .plan-price { margin-top: 1.5rem; }
    .plan-price .ls-display { font-size: 3rem; }
    .plan-price span:last-child:not(.ls-display) { color: var(--ls-ink-soft); }
    .plan ul {
        margin-top: 2rem;
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
        font-size: 0.9375rem;
        color: var(--ls-ink-soft);
    }
    .plan ul li { display: flex; align-items: flex-start; gap: 0.625rem; }
    .plan ul svg {
        margin-top: 0.25rem;
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
        color: var(--ls-ink-soft);
    }
    .plan--pro ul svg { color: var(--ls-sea); }
    .plan-cta {
        margin-top: 2.5rem;
        border-radius: 9999px;
        padding: 0.75rem 1.5rem;
        text-align: center;
        font-size: 0.875rem;
        font-weight: 600;
        transition: background-color 150ms, color 150ms;
    }
    .plan-cta--outline { border: 1px solid var(--ls-line); }
    .plan-cta--outline:hover { background: var(--ls-ink); color: #000; }
    .plan-cta--solid { background: var(--ls-sea); color: #000; }
    .plan-cta--solid:hover { background: var(--ls-sea-hover); }
    .pricing-fine { margin-top: 1.5rem; font-size: 0.875rem; color: var(--ls-ink-soft); }
    #pricing { scroll-margin-top: 2rem; }

    /* ── FAQ ── */
    #faq { scroll-margin-top: 2rem; padding-top: clamp(3rem, 6vw, 5.5rem); padding-bottom: clamp(3rem, 6vw, 5.5rem); }
    .faq-grid { display: grid; gap: 3rem; }
    @media (min-width: 1024px) {
        .faq-grid { grid-template-columns: minmax(0, 20rem) 1fr; gap: 5rem; }
    }
    .faq-grid details { border-bottom: 1px solid var(--ls-line); }
    .faq-grid summary {
        display: flex;
        cursor: pointer;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.25rem 0;
        font-weight: 700;
        list-style: none;
    }
    .faq-grid summary::-webkit-details-marker { display: none; }
    .ls-plus {
        font-size: 1.25rem;
        line-height: 1;
        color: var(--ls-sea);
        transition: transform 250ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    details[open] .ls-plus { transform: rotate(45deg); }
    .faq-grid details p {
        max-width: 62ch;
        padding-bottom: 1.5rem;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }

    /* ── Closing + footer ── */
    .closing { background: var(--ls-abyss); color: var(--ls-ink); }
    .closing-cta {
        padding-top: clamp(3.5rem, 7vw, 6rem);
        padding-bottom: clamp(3.5rem, 7vw, 6rem);
        text-align: center;
    }
    .closing-cta > svg { margin: 0 auto; width: 2rem; height: 2rem; color: var(--ls-sea); }
    .closing-cta h2 {
        margin: 1.5rem auto 0;
        max-width: 20ch;
        font-size: clamp(1.875rem, 3vw + 0.75rem, 3rem);
        line-height: 1.1;
        text-wrap: balance;
    }
    .btn-paper {
        margin-top: 2.25rem;
        display: inline-block;
        border-radius: 9999px;
        background: var(--ls-foam);
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        color: #000;
        transition: background-color 150ms, color 150ms;
    }
    .btn-paper:hover { background: var(--ls-sea); color: #000; }

    .site-footer {
        position: relative;
        overflow: hidden;
        border-top: 1px solid rgb(255 255 255 / 0.1);
    }
    .footer-waves {
        pointer-events: none;
        position: absolute;
        top: -2rem;
        right: -5rem;
        height: 15rem;
        width: 37.5rem;
        color: var(--ls-sea);
        opacity: 0.1;
    }
    .footer-grid {
        position: relative;
        display: grid;
        gap: 3rem;
        padding-top: 3.5rem;
        padding-bottom: 3rem;
    }
    @media (min-width: 768px) {
        .footer-grid { grid-template-columns: 1.4fr 1fr 1fr; }
    }
    .footer-brand-row { display: flex; align-items: center; gap: 0.625rem; }
    .footer-brand-row svg { width: 1.5rem; height: 1.5rem; color: var(--ls-sea); }
    .footer-brand-row .ls-display { font-size: 1.5rem; }
    .footer-tagline {
        margin-top: 1rem;
        max-width: 34ch;
        font-size: 0.875rem;
        line-height: 1.625;
        color: var(--ls-ink-soft);
    }
    .footer-ready {
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.625rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .footer-ready .live-dot,
    .footer-ready .live-dot i { width: 0.5rem; height: 0.5rem; }
    .footer-col h3 {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #6f908c;
    }
    .footer-col ul {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        font-size: 0.875rem;
    }
    .footer-col a { color: var(--ls-ink-soft); transition: color 150ms; }
    .footer-col a:hover { color: var(--ls-foam); }
    .footer-bottom { position: relative; border-top: 1px solid rgb(255 255 255 / 0.1); }
    .footer-bottom-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
        font-size: 0.875rem;
        color: #6f908c;
    }
    .footer-bottom-row nav { display: flex; align-items: center; gap: 1.5rem; }
    .footer-bottom-row a { transition: color 150ms; }
    .footer-bottom-row a:hover { color: var(--ls-foam); }
    .footer-wordmark {
        pointer-events: none;
        user-select: none;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
    .footer-wordmark p {
        margin-bottom: -0.42em;
        text-align: center;
        font-size: clamp(4.5rem, 15vw, 12rem);
        line-height: 1;
        white-space: nowrap;
        color: rgb(249 250 254 / 0.05);
    }

    /* ── Hero accent underline ── */
    .hero-accent { position: relative; white-space: nowrap; }
    /* ── Launch story states ── */
    .launch-btn {
        display: none;
        margin: 0 auto;
        border-radius: 9999px;
        background: var(--ls-sea);
        padding: 0.5rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #000;
        box-shadow: 0 10px 22px -12px rgb(111 224 237 / 0.45);
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .launch-btn.is-pressed { transform: scale(0.92); }
    .launch-result {
        display: flex;
        flex: 1;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .launch-card.is-launching .launch-btn { display: block; }
    .launch-card.is-launching .launch-result { display: none; }
    .launch-meta { transition: opacity 400ms ease-out; }
    .launch-card.meta-hidden .launch-meta { opacity: 0; }

    /* ── Tech accents ── */
    .hero-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgb(111 224 237 / 0.07) 1px, transparent 1px),
            linear-gradient(90deg, rgb(111 224 237 / 0.07) 1px, transparent 1px);
        background-size: 44px 44px;
        -webkit-mask-image: radial-gradient(ellipse 75% 65% at 72% 18%, black, transparent 72%);
        mask-image: radial-gradient(ellipse 75% 65% at 72% 18%, black, transparent 72%);
    }
    .launch-caret {
        display: inline-block;
        width: 2px;
        height: 0.9em;
        margin-left: 2px;
        vertical-align: -0.1em;
        background: var(--ls-sea);
        animation: caret 900ms steps(2, start) infinite;
    }
    @keyframes caret {
        50% { opacity: 0; }
    }
    .step-time {
        margin-left: auto;
        font-size: 0.75rem;
        letter-spacing: 0.02em;
        color: var(--ls-ink-soft);
        opacity: 0.75;
    }
    .launch-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.375rem 1rem;
        border-top: 1px solid var(--ls-line);
        padding: 0.625rem 1.25rem;
        font-size: 0.6875rem;
        font-weight: 500;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--ls-ink-soft);
    }
    .launch-meta span { white-space: nowrap; }
    .launch-meta .ok { color: var(--ls-live); }


    .section-kicker::before {
        content: '';
        width: 2rem;
        height: 1px;
        background: var(--ls-sea);
        opacity: 0.5;
    }
    .feature-tag {
        margin-left: auto;
        padding: 0.125rem 0.5rem;
        border: 1px solid var(--ls-line);
        border-radius: 0.375rem;
        background: var(--ls-paper-deep);
        font-size: 0.6875rem;
        font-weight: 500;
        letter-spacing: 0.04em;
        color: var(--ls-ink-soft);
        white-space: nowrap;
    }

    /* ── Scroll reveals (hidden state only when JS is available) ── */
    .js .reveal {
        opacity: 0;
        transform: translateY(18px);
        transition:
            opacity 700ms cubic-bezier(0.22, 1, 0.36, 1),
            transform 700ms cubic-bezier(0.22, 1, 0.36, 1);
        transition-delay: calc(var(--d, 0) * 90ms);
    }
    .js .reveal.is-in {
        opacity: 1;
        transform: none;
    }

    @media (prefers-reduced-motion: reduce) {
        .ticker-track { animation: none; }
        .launch-caret { display: none; }
        .js .reveal { transition: none; transform: none; opacity: 1; }
    }
</style>
</head>
<body>

<!-- Nav -->
<header class="site-header container">
    <a href="/" class="brand">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M11 2.5v12.5H3.8L11 2.5Z" fill="currentColor" />
            <path d="M13 6v9h6.2L13 6Z" fill="currentColor" opacity="0.55" />
            <path d="M2.8 17.5h18.4l-2.3 3.2H5.1l-2.3-3.2Z" fill="currentColor" />
        </svg>
        <span class="ls-display brand-name">WordSail</span>
    </a>
    <nav class="site-nav">
        <a href="/login" class="nav-login">Log in</a>
        <a href="/register" class="btn-ink" data-cta="header">Launch your site</a>
    </nav>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <div class="wash-sea"></div>
            <svg class="hero-rings" viewBox="0 0 400 400" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="200" cy="200" r="80" />
                <circle cx="200" cy="200" r="130" />
                <circle cx="200" cy="200" r="180" />
            </svg>
        </div>

        <div class="hero-grid container">
            <div>
                <p class="kicker ls-rise" style="--i: 0">Instant WordPress</p>
                <h1 class="ls-display ls-rise" style="--i: 1">Your WordPress site, <span>live in <span class="hero-accent">seconds.</span></span></h1>
                <p class="lede ls-rise" style="--i: 2">
                    Sign up, hit launch, and start writing. WordSail handles the servers, the database, and the
                    HTTPS — you never see a setup screen.
                </p>
                <div class="hero-ctas ls-rise" style="--i: 3">
                    <a href="/register" class="btn-primary" data-cta="hero">Launch your free site</a>
                    <a href="#pricing" class="link-underline">See pricing</a>
                </div>
                <p class="hero-note ls-mono ls-rise" style="--i: 4">Free to start &nbsp;·&nbsp; No credit card &nbsp;</p>
            </div>

            <!-- Launch card -->
            <div class="launch">
                <div class="launch-backdrop-a" aria-hidden="true"></div>
                <div class="launch-backdrop-b" aria-hidden="true"></div>
                <div class="launch-card ls-rise" id="launch-card" style="--i: 3">
                    <div class="launch-chrome">
                        <div class="launch-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                        <div class="launch-url ls-fade" id="launch-url">
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <rect x="3" y="7" width="10" height="7" rx="1.5" fill="currentColor" />
                                <path d="M5.5 7V5.5a2.5 2.5 0 0 1 5 0V7" stroke="currentColor" stroke-width="1.6" fill="none" />
                            </svg>
                            <span class="launch-url-text"><strong id="launch-name" class="ls-mono">misty-river-4e2b</strong><span class="launch-caret" aria-hidden="true"></span><span class="ls-mono">.wordsail.site</span></span>
                        </div>
                    </div>
                    <ul class="launch-steps" id="launch-steps">
                        <li class="ls-rise" style="--i: 0">
                            <span class="launch-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                            WordPress installed
                            <span class="step-time ls-mono">0.4s</span>
                        </li>
                        <li class="ls-rise" style="--i: 1">
                            <span class="launch-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                            Database connected
                            <span class="step-time ls-mono">1.1s</span>
                        </li>
                        <li class="ls-rise" style="--i: 2">
                            <span class="launch-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                            HTTPS certificate active
                            <span class="step-time ls-mono">2.3s</span>
                        </li>
                    </ul>
                    <div class="launch-meta ls-mono" aria-hidden="true">
                        <span class="ok">200 OK</span>
                        <span>TLS 1.3</span>
                        <span>HTTP/3</span>
                        <span>PHP 8.4</span>
                        <span>TTFB 84ms</span>
                    </div>
                    <div class="launch-live">
                        <span class="launch-btn" id="launch-btn" aria-hidden="true">Launch site</span>
                        <div class="launch-result">
                            <div class="launch-live-state">
                                <span class="live-dot"><span class="ls-ping"></span><i></i></span>
                                <span class="launch-live-label">Your site is live</span>
                            </div>
                            <span class="launch-open">Open wp-admin</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- How it works -->
    <section id="how">
        <div class="container section-pad">
            <p class="section-kicker ls-mono">01 · How it works</p>
            <h2 class="ls-display h2 reveal">Three steps, and two of them are easy.</h2>
            <div class="steps-grid">
                <div class="reveal" style="--d: 1">
                    <span class="step-blob" style="border-radius: 58% 42% 45% 55% / 55% 48% 52% 45%" aria-hidden="true">1</span>
                    <h3>Create your account</h3>
                    <p>All you need is an email address. No credit card, no configuration screens, nothing to install.</p>
                </div>
                <div class="reveal" style="--d: 2">
                    <span class="step-blob" style="border-radius: 45% 55% 58% 42% / 48% 55% 45% 52%" aria-hidden="true">2</span>
                    <h3>Launch a site</h3>
                    <p>Hit launch and your site comes online in seconds — WordPress installed, database connected, HTTPS active.</p>
                </div>
                <div class="reveal" style="--d: 3">
                    <span class="step-blob" style="border-radius: 52% 48% 42% 58% / 45% 52% 48% 55%" aria-hidden="true">3</span>
                    <h3>Make it yours</h3>
                    <p>Jump straight into wp-admin with one click. Pick a theme, write your first post, and share the link.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What's included -->
    <section class="section-rule">
        <div class="container section-pad">
            <div class="features-grid">
                <div>
                    <p class="section-kicker ls-mono">02 · What's included</p>
                    <h2 class="ls-display h2 reveal">Everything a site needs, already done.</h2>
                </div>
                <dl class="features-list">
                    <div class="feature reveal" style="--d: 0">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>Real WordPress</dt>
                        <dd>Your own wp-admin, any theme, any plugin. Not a stripped-down site builder.</dd>
                    </div>
                    <div class="feature reveal" style="--d: 1">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>Free web address</dt>
                        <dd>Every site lives at its own yourname.wordsail.site address, secured with HTTPS from the first visit.</dd>
                    </div>
                    <div class="feature reveal" style="--d: 2">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>One-click admin login</dt>
                        <dd>Go straight to wp-admin from your dashboard. No passwords to copy around.</dd>
                    </div>
                    <div class="feature reveal" style="--d: 3">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>Database included</dt>
                        <dd>Created, connected, and managed automatically. You will never think about it.</dd>
                    </div>
                    <div class="feature reveal" style="--d: 4">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>Fast by defaultd</dt>
                        <dd>Sites run on tuned servers with caching already configured — quick before you optimize anything.</dd>
                    </div>
                    <div class="feature reveal" style="--d: 5">
                        <dt><span class="feature-check"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>Room to grow</dt>
                        <dd>Start free. Upgrade when you need more sites, or want them to stick around.</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing">
        <svg class="wave wave--deep" viewBox="0 0 1440 64" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 44 C 180 10 360 10 540 32 C 720 54 900 54 1080 32 C 1260 10 1380 16 1440 26 L 1440 64 L 0 64 Z" fill="currentColor" />
        </svg>
        <div class="pricing-band">
            <div class="container pricing-pad">
                <p class="section-kicker ls-mono">03 · Pricing</p>
                <h2 class="ls-display h2 reveal">Simple, honest pricing.</h2>
                <p class="pricing-intro reveal" style="--d: 1">Start free and launch a site today. Move to Pro when you want your sites to stay up for good.</p>

                <div class="plans">
                    <!-- Free -->
                    <div class="plan reveal" style="--d: 1">
                        <h3>Free</h3>
                        <p class="plan-tag">For trying ideas</p>
                        <p class="plan-price"><span class="ls-display">$0</span></p>
                        <ul>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>2 sites at a time</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Sites last 7 days each</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Full wp-admin access</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Free .wordsail.site address + HTTPS</li>
                        </ul>
                        <a href="/register" class="plan-cta plan-cta--outline" data-cta="pricing-free">Start free</a>
                    </div>

                    <!-- Pro -->
                    <div class="plan plan--pro reveal" style="--d: 2">
                        <div class="plan-head">
                            <h3>Pro</h3>
                            <span class="plan-badge">Sites that stay</span>
                        </div>
                        <p class="plan-tag">For sites that are going somewhere</p>
                        <p class="plan-price"><span class="ls-display">TBD</span><span> / month</span></p>
                        <ul>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>5 sites at a time</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Sites never expire</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Full wp-admin access</li>
                            <li><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>Free .wordsail.site address + HTTPS</li>
                        </ul>
                        <!--<a href="/register" class="plan-cta plan-cta--solid" data-cta="pricing-pro">Start with Pro</a>-->
                    </div>
                </div>
                <p class="pricing-fine">Prices in USD. Cancel anytime — your sites finish out the month.</p>
            </div>
        </div>
        <svg class="wave wave--deep wave--flip" viewBox="0 0 1440 64" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 44 C 180 10 360 10 540 32 C 720 54 900 54 1080 32 C 1260 10 1380 16 1440 26 L 1440 64 L 0 64 Z" fill="currentColor" />
        </svg>
    </section>

    <!-- FAQ -->
    <section id="faq" class="container">
        <div class="faq-grid">
            <div>
                <p class="section-kicker ls-mono">04 · FAQ</p>
                <h2 class="ls-display h2 reveal">Fair questions.</h2>
            </div>
            <div class="reveal" style="--d: 1">
                <details>
                    <summary>Is this real WordPress?<span class="ls-plus" aria-hidden="true">+</span></summary>
                    <p>Yes — the full, standard WordPress. You get complete wp-admin access and can install any theme or plugin, export your content, and work exactly the way you would anywhere else.</p>
                </details>
                <details>
                    <summary>Do sites really launch in seconds?<span class="ls-plus" aria-hidden="true">+</span></summary>
                    <p>Yes. Hit launch and your site is online before you have time to switch tabs — WordPress installed, database connected, HTTPS active. No progress bars, no setup emails, nothing to check back on.</p>
                </details>
                <details>
                    <summary>What happens after 7 days on the free plan?<span class="ls-plus" aria-hidden="true">+</span></summary>
                    <p>Free sites expire 7 days after you launch them. We email you before it happens, and the site is paused — not deleted — for another 7 days after that. Upgrade to Pro at any point in that window and the site stays up.</p>
                </details>
                <details>
                    <summary>Can I use my own domain?<span class="ls-plus" aria-hidden="true">+</span></summary>
                    <p>Not yet. Every site gets a free .wordsail.site address with HTTPS included. Custom domains are on the roadmap.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section>
        <svg class="wave wave--abyss" viewBox="0 0 1440 64" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 44 C 180 10 360 10 540 32 C 720 54 900 54 1080 32 C 1260 10 1380 16 1440 26 L 1440 64 L 0 64 Z" fill="currentColor" />
        </svg>
        <div class="closing">
            <div class="container closing-cta">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M11 2.5v12.5H3.8L11 2.5Z" fill="currentColor" />
                    <path d="M13 6v9h6.2L13 6Z" fill="currentColor" opacity="0.55" />
                    <path d="M2.8 17.5h18.4l-2.3 3.2H5.1l-2.3-3.2Z" fill="currentColor" />
                </svg>
                <h2 class="ls-display reveal">Your next site is seconds away.</h2>
                <a href="/register" class="btn-paper reveal" style="--d: 1" data-cta="closing">Launch your free site</a>
            </div>

            <footer class="site-footer">
                <svg class="footer-waves" viewBox="0 0 600 240" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M0 60 Q 75 30 150 60 T 300 60 T 450 60 T 600 60" stroke-width="1.5" />
                    <path d="M0 120 Q 75 90 150 120 T 300 120 T 450 120 T 600 120" stroke-width="1.5" />
                    <path d="M0 180 Q 75 150 150 180 T 300 180 T 450 180 T 600 180" stroke-width="1.5" />
                </svg>

                <div class="footer-grid container">
                    <div>
                        <span class="footer-brand-row">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M11 2.5v12.5H3.8L11 2.5Z" fill="currentColor" />
                                <path d="M13 6v9h6.2L13 6Z" fill="currentColor" opacity="0.55" />
                                <path d="M2.8 17.5h18.4l-2.3 3.2H5.1l-2.3-3.2Z" fill="currentColor" />
                            </svg>
                            <span class="ls-display">WordSail</span>
                        </span>
                        <p class="footer-tagline">Instant WordPress sites with the servers, database, and HTTPS already handled. You write — we sail.</p>
                        <div class="footer-ready">
                            <span class="live-dot" aria-hidden="true"><span class="ls-ping"></span><i></i></span>
                            Ready when you are
                        </div>
                    </div>

                    <nav class="footer-col" aria-label="Explore">
                        <h3>Explore</h3>
                        <ul>
                            <li><a href="#how">How it works</a></li>
                            <li><a href="#pricing">Pricing</a></li>
                            <li><a href="#faq">Fair questions</a></li>
                        </ul>
                    </nav>

                    <nav class="footer-col" aria-label="Get started">
                        <h3>Get started</h3>
                        <ul>
                            <li><a href="/register">Launch your free site</a></li>
                            <li><a href="/login">Log in</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="footer-bottom">
                    <div class="footer-bottom-row container">
                        <span>© <span id="footer-year">2026</span> WordSail</span>
                        <nav>
                            <a href="/terms">Terms</a>
                            <a href="/privacy">Privacy</a>
                        </nav>
                        <span>No servers. No setup. Just WordPress.</span>
                    </div>
                </div>

                <div class="footer-wordmark" aria-hidden="true">
                    <p class="ls-display">WordSail</p>
                </div>
            </footer>
        </div>
    </section>
</main>

<script>
    (function () {
        document.getElementById('footer-year').textContent = new Date().getFullYear();

        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* Launch card: a complete cause-and-effect story on loop — the
           Launch button is pressed, a fresh site name types out, the
           checklist races through, and the site comes online. */
        var names = ['misty-river-4e2b', 'golden-harbor-9f3c', 'quiet-lagoon-72de', 'coral-reef-b81a', 'silver-breeze-3c9d'];
        var index = 0;
        var card = document.getElementById('launch-card');
        var launchBtn = document.getElementById('launch-btn');
        var nameEl = document.getElementById('launch-name');
        var stepsEl = document.getElementById('launch-steps');
        var steps = stepsEl.querySelectorAll('li');

        function typeName(name, done) {
            var i = 0;
            (function tick() {
                nameEl.textContent = name.slice(0, i);
                if (i <= name.length) {
                    i++;
                    setTimeout(tick, 45);
                } else if (done) {
                    done();
                }
            })();
        }

        function runLaunchStory() {
            /* Reset: show the Launch button, clear the checklist and status. */
            card.classList.add('is-launching', 'meta-hidden');
            steps.forEach(function (li) {
                li.classList.remove('ls-rise');
                li.style.opacity = '0';
            });

            setTimeout(function () {
                /* Press the button… */
                launchBtn.classList.add('is-pressed');

                setTimeout(function () {
                    launchBtn.classList.remove('is-pressed');
                    index = (index + 1) % names.length;

                    /* …the domain types out… */
                    typeName(names[index], function () {
                        /* …the checklist races through… */
                        steps.forEach(function (li) { li.style.opacity = ''; });
                        void stepsEl.offsetWidth;
                        steps.forEach(function (li) { li.classList.add('ls-rise'); });

                        setTimeout(function () {
                            card.classList.remove('meta-hidden');
                        }, 700);

                        /* …and the site comes online. */
                        setTimeout(function () {
                            card.classList.remove('is-launching');
                            var result = card.querySelector('.launch-result');
                            result.classList.remove('ls-fade');
                            void result.offsetWidth;
                            result.classList.add('ls-fade');

                            setTimeout(runLaunchStory, 5200);
                        }, 1100);
                    });
                }, 240);
            }, 900);
        }

        if (!reducedMotion) {
            setTimeout(runLaunchStory, 3800);
        }

        /* Scroll reveals */
        var revealEls = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window && !reducedMotion) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(function (el) { observer.observe(el); });
        } else {
            revealEls.forEach(function (el) { el.classList.add('is-in'); });
        }
    })();
</script>

<!--
    Analytics (PostHog). When served by the WordSail app, the placeholders
    below are replaced with the configured key/host. When hosting this file
    elsewhere, replace them yourself or leave as-is to disable analytics.
-->
<script>
    (function () {
        var KEY = '__POSTHOG_KEY__';
        var HOST = '__POSTHOG_HOST__';
        if (!KEY || KEY.indexOf('__') === 0) {
            return;
        }

        !function(t,e){var o,n,p,r;e.__SV||(window.posthog=e,e._i=[],e.init=function(i,s,a){function g(t,e){var o=e.split(".");2==o.length&&(t=t[o[0]],e=o[1]),t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}}(p=t.createElement("script")).type="text/javascript",p.crossOrigin="anonymous",p.async=!0,p.src=s.api_host.replace(".i.posthog.com","-assets.i.posthog.com")+"/static/array.js",(r=t.getElementsByTagName("script")[0]).parentNode.insertBefore(p,r);var u=e;for(void 0!==a?u=e[a]=[]:a="posthog",u.people=u.people||[],u.toString=function(t){var e="posthog";return"posthog"!==a&&(e+="."+a),t||(e+=" (stub)"),e},u.people.toString=function(){return u.toString(1)+".people (stub)"},o="init capture register register_once register_for_session unregister unregister_for_session getFeatureFlag getFeatureFlagPayload isFeatureEnabled reloadFeatureFlags updateEarlyAccessFeatureEnrollment getEarlyAccessFeatures on onFeatureFlags onSessionId getSurveys getActiveMatchingSurveys renderSurvey canRenderSurvey getNextSurveyStep identify setPersonProperties group resetGroups setPersonPropertiesForFlags resetPersonPropertiesForFlags setGroupPropertiesForFlags resetGroupPropertiesForFlags reset get_distinct_id getGroups get_session_id get_session_replay_url alias set_config startSessionRecording stopSessionRecording sessionRecordingStarted captureException loadToolbar get_property getSessionProperty createPersonProfile opt_in_capturing opt_out_capturing has_opted_in_capturing has_opted_out_capturing clear_opt_in_out_capturing debug".split(" "),n=0;n<o.length;n++)g(u,o[n]);e._i.push([i,s,a])},e.__SV=1)}(document,window.posthog||[]);

        posthog.init(KEY, {
            api_host: HOST || 'https://us.i.posthog.com',
            defaults: '2025-05-24',
            /* localStorage keeps the anonymous id across the landing → register
               full-page navigations without setting cookies. */
            persistence: 'localStorage',
            capture_pageview: 'history_change',
        });

        document.querySelectorAll('[data-cta]').forEach(function (link) {
            link.addEventListener('click', function () {
                posthog.capture('landing_cta_clicked', { location: link.dataset.cta }, { transport: 'sendBeacon' });
            });
        });
    })();
</script>

</body>
</html>
