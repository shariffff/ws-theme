<?php
/**
 * The header for the theme.
 *
 * Contains the <head> section, the shared styles, and the site nav,
 * extracted from the front page.
 *
 * @package ws-theme
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo("charset"); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#000000" />
<title><?php echo is_front_page()
	? "Instant WordPress sites — WordSail"
	: esc_html(wp_get_document_title()); ?></title>
<?php if (is_front_page()): ?>
<meta name="description" content="Launch a WordPress site in seconds. Free to start — no servers, no setup, no waiting." />
<?php endif; ?>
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
        background: var(--ls-paper) !important;
        color: var(--ls-ink) !important;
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
        background: var(--ls-abyss);
        color: var(--ls-ink);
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
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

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
        <a href="https://app.wordsail.com/login" class="nav-login">Log in</a>
        <a href="https://app.wordsail.com/register" class="btn-ink" data-cta="header">Launch your site</a>
    </nav>
</header>
