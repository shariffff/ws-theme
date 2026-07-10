<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Privacy Policy — WordSail</title>
<link rel="icon" href="/favicon.ico" sizes="any" />
<link rel="icon" href="/favicon.svg" type="image/svg+xml" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<style>
    :root {
        --ls-paper: oklch(0.988 0.004 250);
        --ls-paper-deep: oklch(0.96 0.008 250);
        --ls-ink: oklch(0.27 0.05 257);
        --ls-ink-soft: oklch(0.45 0.04 257);
        --ls-sea: oklch(0.58 0.2 257);
        --ls-line: oklch(0.912 0.01 250);
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { -webkit-text-size-adjust: 100%; }
    body {
        min-height: 100vh;
        background: var(--ls-paper);
        color: var(--ls-ink);
        font-family: 'Roboto', ui-sans-serif, system-ui, sans-serif;
        line-height: 1.5;
    }
    a { color: inherit; text-decoration: none; }
    .ls-display { font-weight: 800; letter-spacing: -0.02em; }
    .container {
        max-width: 56rem;
        margin: 0 auto;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    /* ── Nav ── */
    .site-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
    }
    .brand { display: flex; align-items: center; gap: 0.5rem; color: var(--ls-ink); }
    .brand svg { display: block; width: 1.5rem; height: 1.5rem; color: var(--ls-sea); }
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
        color: var(--ls-paper);
        transition: background-color 150ms;
    }
    .btn-ink:hover { background: var(--ls-sea); }
    @media (min-width: 640px) {
        .site-nav { gap: 1.5rem; }
    }

    /* ── Content ── */
    main.container {
        padding-top: clamp(2rem, 5vw, 4rem);
        padding-bottom: clamp(4rem, 8vw, 6rem);
    }
    h1 {
        font-size: clamp(2rem, 3.5vw + 0.75rem, 3rem);
        line-height: 1.08;
        text-wrap: balance;
    }
    .last-updated {
        margin-top: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--ls-ink-soft);
    }
    .legal-prose {
        margin-top: 2.5rem;
        border-top: 1px solid var(--ls-line);
        padding-top: 0.5rem;
    }
    .legal-prose h2 {
        font-weight: 800;
        letter-spacing: -0.01em;
        font-size: 1.375rem;
        margin-top: 2.75rem;
        margin-bottom: 0.875rem;
    }
    .legal-prose h3 {
        font-weight: 700;
        font-size: 1.0625rem;
        margin-top: 1.75rem;
        margin-bottom: 0.625rem;
    }
    .legal-prose p {
        color: var(--ls-ink-soft);
        line-height: 1.75;
        margin-bottom: 1rem;
        max-width: 72ch;
    }
    .legal-prose ul {
        color: var(--ls-ink-soft);
        line-height: 1.75;
        margin: 0 0 1rem 0;
        padding-left: 1.375rem;
        list-style: disc;
        max-width: 70ch;
    }
    .legal-prose li { margin-bottom: 0.375rem; }
    .legal-prose li::marker { color: var(--ls-sea); }
    .legal-prose strong { color: var(--ls-ink); font-weight: 700; }
    .legal-prose a {
        color: var(--ls-sea);
        font-weight: 600;
        text-decoration: underline;
        text-decoration-color: var(--ls-line);
        text-underline-offset: 4px;
        transition: text-decoration-color 150ms;
    }
    .legal-prose a:hover { text-decoration-color: var(--ls-sea); }

    /* ── Footer ── */
    .site-footer {
        border-top: 1px solid var(--ls-line);
        background: var(--ls-paper-deep);
    }
    .footer-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 2rem;
        padding-bottom: 2rem;
        font-size: 0.875rem;
        color: var(--ls-ink-soft);
    }
    .footer-row nav { display: flex; align-items: center; gap: 1.5rem; }
    .footer-row a { transition: color 150ms; }
    .footer-row a:hover { color: var(--ls-ink); }
</style>
</head>
<body>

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
        <a href="/register" class="btn-ink">Launch your site</a>
    </nav>
</header>

<main class="container">
    <h1 class="ls-display">Privacy Policy</h1>
    <p class="last-updated">Last updated: July 4, 2026</p>

    <article class="legal-prose">
        <p>
            This policy explains what personal data WordSail (&ldquo;we&rdquo;, &ldquo;us&rdquo;) collects when you use our managed WordPress hosting
            service, why we collect it, and the choices you have. The short version: we collect what we need to run the service, we don&rsquo;t sell
            it, and we don&rsquo;t use it for advertising.
        </p>

        <h2>1. Data we collect</h2>
        <h3>Account data</h3>
        <ul>
            <li><strong>Name and email address</strong>, which you provide at sign-up. Passwords are stored hashed — we cannot read them.</li>
            <li>
                If you sign in with <strong>Google</strong>, we receive your name, email address, and Google account ID from Google. We do not receive
                your Google password or access to anything else in your Google account.
            </li>
        </ul>
        <h3>Service data</h3>
        <ul>
            <li>Sites you create and their settings (address, plan, expiry dates), so we can host and manage them.</li>
            <li>
                Operational logs — IP addresses, browser information, and timestamps of requests to our control panel — kept for security, abuse
                prevention, and debugging.
            </li>
        </ul>
        <h3>Payment data</h3>
        <p>
            Payments are processed by <strong>Paddle</strong>, our merchant of record. Paddle collects your payment details under
            <a href="https://www.paddle.com/legal/privacy" rel="noreferrer">its own privacy policy</a>; we receive only what we need to manage your
            subscription (such as its status), never your card number.
        </p>

        <h2>2. How we use your data</h2>
        <ul>
            <li>To provide the service: creating sites, signing you in, managing subscriptions.</li>
            <li>
                To send <strong>transactional email</strong> — verification links, site expiry warnings, billing notices. These are part of the service
                and can&rsquo;t be opted out of while you have an account; we don&rsquo;t send marketing email without separate consent.
            </li>
            <li>To keep the platform safe: rate limiting, blocking abuse, and investigating violations of our Terms.</li>
            <li>To respond when you contact support.</li>
        </ul>

        <h2>3. Cookies</h2>
        <p>
            We use only <strong>essential cookies</strong>: a session cookie to keep you signed in and a CSRF token to protect forms. No advertising or
            cross-site tracking cookies.
        </p>

        <h2>4. Who we share data with</h2>
        <p>We share data only with the providers we need to operate the service, and only what each one needs:</p>
        <ul>
            <li><strong>DigitalOcean</strong> — the cloud provider whose servers host your sites and their databases.</li>
            <li><strong>Amazon Web Services</strong> — runs the automation that creates and manages sites on those servers.</li>
            <li><strong>Paddle</strong> — payment processing and subscription billing.</li>
            <li><strong>Google</strong> — only if you choose Google sign-in.</li>
            <li>Our email delivery provider, to send the transactional messages described above.</li>
        </ul>
        <p>
            We may also disclose data if required by law or to protect the rights, safety, or property of WordSail, our users, or the public. We do not
            sell personal data, and we do not share it with advertisers.
        </p>

        <h2>5. Your sites&rsquo; visitors</h2>
        <p>
            Content published on your WordPress sites — including any personal data your visitors submit to them — is yours, and you are the data
            controller for it. We process that data only as your hosting provider (storing and serving it). You are responsible for giving your own
            visitors any privacy notices the law requires.
        </p>

        <h2>6. Retention and deletion</h2>
        <ul>
            <li>Account data is kept while your account exists and deleted when you delete your account.</li>
            <li>Expired free-plan sites are suspended for a 7-day grace period, then <strong>permanently deleted</strong>, including their databases.</li>
            <li>Operational logs are kept for a limited period (typically no more than 90 days) unless needed for an active investigation.</li>
        </ul>

        <h2>7. Security</h2>
        <p>
            All traffic to the control panel and to hosted sites is encrypted with TLS. Passwords are hashed, two-factor authentication is available on
            every account, and access to production systems is restricted to the people who operate the service. No system is perfectly secure — if a
            breach affects your data, we will notify you as the law requires.
        </p>

        <h2>8. Your rights</h2>
        <p>
            Depending on where you live, you may have the right to access, correct, export, or delete your personal data, or to object to certain
            processing. You can update your name and email in your account settings and delete sites yourself; for anything else, email
            <a href="mailto:support@wordsail.com">support@wordsail.com</a> and we will respond within 30 days.
        </p>

        <h2>9. Children</h2>
        <p>
            WordSail is not directed at children under 16, and we do not knowingly collect their data. If you believe a child has an account, contact
            us and we will remove it.
        </p>

        <h2>10. Changes to this policy</h2>
        <p>
            We may update this policy as the service evolves. For material changes we will notify you by email or an in-app notice before they take
            effect. The date at the top reflects the latest revision.
        </p>

        <h2>11. Contact</h2>
        <p>
            Privacy questions or requests: <a href="mailto:support@wordsail.com">support@wordsail.com</a>. Our terms of use are described in the
            <a href="/terms">Terms of Service</a>.
        </p>
    </article>
</main>

<footer class="site-footer">
    <div class="footer-row container">
        <span>© <span id="footer-year">2026</span> WordSail</span>
        <nav>
            <a href="/terms">Terms of Service</a>
            <a href="/privacy">Privacy Policy</a>
        </nav>
    </div>
</footer>

<script>
    document.getElementById('footer-year').textContent = new Date().getFullYear();
</script>

</body>
</html>

