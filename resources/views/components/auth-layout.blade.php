<div class="custom-auth-page">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">


    <div class="auth-left">
        <div class="form-container">
            <div class="brand-logo" style="justify-content: center;">
                <img src="{{ asset('images/gttp.png') }}" alt="GTTP Logo" style="height: 6rem; width: auto; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));">
            </div>

            {{ $slot }}

            <div class="footer-text">
                <p>© {{ date('Y') }} GTTP India <a style="color: var(--primary-gold-light);" href="https://gttpindia.org/">gttpindia.org</a> Surat Gujarat</p>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-right-static">
            <!-- Decorative circles -->
            <div class="auth-deco-circle auth-deco-circle-1"></div>
            <div class="auth-deco-circle auth-deco-circle-2"></div>
            <div class="auth-deco-circle auth-deco-circle-3"></div>

            <!-- Branding -->
            <div class="auth-right-brand">
                <div class="auth-right-logo-box">GT</div>
                <div>
                    <div class="auth-right-brand-name">GTTP India</div>
                    <div class="auth-right-brand-tag">GLOBAL TRAVEL &amp; TOURISM</div>
                </div>
            </div>

            <!-- Headline -->
            <div class="auth-right-headline">
                <h2>Your Passport<br>to the <span class="auth-right-gold">World</span></h2>
                <p class="auth-right-sub">Empowering students across India with global tourism education since 2017. Sign in to access your learning portal.</p>
            </div>

            <!-- Stats -->
            <div class="auth-right-stats">
                <div class="auth-stat">
                    <span class="auth-stat-num">500+</span>
                    <span class="auth-stat-label">SCHOOLS</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <span class="auth-stat-num">2017</span>
                    <span class="auth-stat-label">EST. YEAR</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <span class="auth-stat-num">18+</span>
                    <span class="auth-stat-label">STATES</span>
                </div>
            </div>
        </div>
    </div>
</div>
