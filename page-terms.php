<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Terms of Service — WordSail</title>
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
    <h1 class="ls-display">Terms of Service</h1>
    <p class="last-updated">Last updated: July 4, 2026</p>

    <article class="legal-prose">
        <p>
            These Terms of Service (&ldquo;Terms&rdquo;) govern your use of WordSail (&ldquo;WordSail&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo;) — a
            managed WordPress hosting service available at this website. By creating an account or using the service, you agree to these Terms. If you
            do not agree, please do not use WordSail.
        </p>

        <h2>1. The service</h2>
        <p>
            WordSail lets you launch and manage WordPress websites without handling servers, databases, or TLS certificates yourself. Sites are served
            from infrastructure we operate and are reachable at a subdomain of <strong>wordsail.site</strong> that we assign to you.
        </p>
        <p>
            We offer a <strong>Free plan</strong> and a paid <strong>Pro plan</strong>. Plan limits (such as the number of sites you can run at once)
            are shown on our pricing page and may change over time. Changes to plan limits will not retroactively remove sites you already run.
        </p>

        <h2>2. Your account</h2>
        <ul>
            <li>You must provide a working email address and keep it current — service notices (including site expiry warnings) are sent there.</li>
            <li>You must be at least 16 years old, or the minimum age required to consent to these Terms in your country.</li>
            <li>You are responsible for everything that happens under your account. Keep your password safe and enable two-factor authentication.</li>
            <li>One person or organization per account. Accounts created in bulk or with disposable email addresses may be removed.</li>
        </ul>

        <h2>3. Free plan sites</h2>
        <p>Free plan sites are meant for trying ideas, and they are temporary:</p>
        <ul>
            <li>Each free site <strong>expires 7 days after you launch it</strong>. We email you before expiry.</li>
            <li>
                At expiry the site is <strong>suspended</strong> (taken offline but not deleted). It remains recoverable for a further
                <strong>7-day grace period</strong>, during which upgrading to Pro restores it.
            </li>
            <li>
                After the grace period the site and its database are <strong>permanently deleted</strong>. Deletion is irreversible — export anything you
                want to keep before then.
            </li>
        </ul>

        <h2>4. Pro plan and billing</h2>
        <ul>
            <li>
                The Pro plan is a monthly subscription. Payments are processed by <strong>Paddle</strong>, our merchant of record — Paddle&rsquo;s terms
                apply to the payment itself, and we never see or store your card details.
            </li>
            <li>Pro sites do not expire while your subscription is active.</li>
            <li>
                You can cancel at any time. Your subscription runs until the end of the paid period, after which your account moves to the Free plan and
                free-plan rules apply to your sites.
            </li>
            <li>Prices may change; we will give you at least 30 days&rsquo; notice by email before a price change affects you.</li>
        </ul>

        <h2>5. Acceptable use</h2>
        <p>You may not use WordSail to host or transmit:</p>
        <ul>
            <li>anything illegal in your jurisdiction or ours, or content that infringes others&rsquo; intellectual property;</li>
            <li>malware, phishing pages, or content designed to deceive or harm visitors;</li>
            <li>spam or unsolicited bulk email, or sites that exist primarily to manipulate search rankings;</li>
            <li>content that sexually exploits minors, promotes violence, or harasses individuals;</li>
            <li>cryptocurrency miners, proxies/VPN endpoints, or other workloads unrelated to serving a website.</li>
        </ul>
        <p>
            Because sites share infrastructure, we may throttle or suspend sites that consume resources in a way that degrades the service for others.
            We will contact you when practical before taking action.
        </p>

        <h2>6. Your content</h2>
        <p>
            You own the content you publish on your sites. You grant us the technical license needed to host, store, back up, cache, and serve that
            content — nothing more. You are responsible for your content, including having the rights to publish it and complying with laws that apply
            to it (for example, privacy laws covering your own visitors).
        </p>
        <p>
            WordPress and most themes and plugins are third-party software licensed to you under their own terms (typically the GPL). You install and
            use them at your own risk; we do not review or endorse them.
        </p>

        <h2>7. Suspension and termination</h2>
        <p>
            We may suspend or remove sites, or terminate accounts, that violate these Terms — immediately and without notice where the violation is
            serious (such as malware or phishing). You can delete your sites or your account at any time. We may also discontinue the service or parts
            of it; if we do, we will give reasonable notice so you can export your content.
        </p>

        <h2>8. Disclaimers</h2>
        <p>
            WordSail is provided <strong>&ldquo;as is&rdquo;</strong> without warranties of any kind, express or implied, including fitness for a
            particular purpose and non-infringement. We do not guarantee uninterrupted or error-free operation, and free-plan sites are not backed up
            for your retrieval — keep your own copies of anything important.
        </p>

        <h2>9. Limitation of liability</h2>
        <p>
            To the maximum extent permitted by law, WordSail will not be liable for indirect, incidental, special, consequential, or punitive damages,
            or for lost profits, data, or goodwill. Our total liability for any claim arising out of the service is limited to the amount you paid us
            in the 12 months before the claim arose (or $10 if you have paid nothing).
        </p>

        <h2>10. Changes to these Terms</h2>
        <p>
            We may update these Terms as the service evolves. For material changes we will notify you by email or an in-app notice at least 14 days
            before they take effect. Continuing to use the service after that means you accept the updated Terms.
        </p>

        <h2>11. Contact</h2>
        <p>
            Questions about these Terms? Email <a href="mailto:support@wordsail.com">support@wordsail.com</a>. Our privacy practices are described in
            the <a href="/privacy">Privacy Policy</a>.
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

