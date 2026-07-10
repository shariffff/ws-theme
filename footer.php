<?php
/**
 * The footer for the theme, extracted from the front page.
 *
 * @package ws-theme
 */
?>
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
                <li><a href="/#how">How it works</a></li>
                <li><a href="/#pricing">Pricing</a></li>
                <li><a href="/#faq">Fair questions</a></li>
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
            <span>© <span id="footer-year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> WordSail</span>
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

<script>
    document.getElementById('footer-year').textContent = new Date().getFullYear();
</script>

<?php wp_footer(); ?>
</body>
</html>
