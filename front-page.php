<?php
/**
 * The front page template.
 *
 * @package ws-theme
 */

get_header();
?>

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
        </div>
    </section>
</main>

<script>
    (function () {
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

<?php get_footer(); ?>
