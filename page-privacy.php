<?php get_header(); ?>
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
<?php get_footer();
