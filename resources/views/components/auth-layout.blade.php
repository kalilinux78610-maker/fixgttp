<div class="custom-auth-page">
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
        <img 
            src="{{ asset('images/image.png') }}" 
            alt="Students collaborating"
        />
        <div class="auth-right-overlay"></div>
        <!-- <div class="auth-right-content">
            <h2 class="text-5xl font-extrabold mb-6 leading-tight">Your Passport to <span style="color: var(--primary-gold-light)">Success</span></h2>
            <p class="text-xl text-white/80 max-w-lg leading-relaxed">Join a global community of educators and students dedicated to technical excellence in the tourism industry.</p>
        </div> -->
    </div>
</div>
