<div class="custom-auth-page">
    <style>
        :root {
            --primary-navy: #1a2744;
            --primary-gold: #c8992a;
            --primary-gold-light: #e8b84b;
            --bg-cream: #fdf8f0;
        }

        .custom-auth-page {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background-color: var(--primary-navy);
            display: flex;
            min-height: 100vh;
            width: 100vw;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            overflow-y: auto;
        }

        .auth-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            z-index: 10;
            min-height: 100vh;
        }

        /* Decorative background patterns */
        .auth-left::before {
            content: '';
            position: absolute;
            width: 1000px;
            height: 1000px;
            border: 1px solid rgba(200, 153, 42, 0.08);
            border-radius: 50%;
            top: -300px;
            left: -300px;
            z-index: -1;
        }

        .auth-right {
            display: none;
            flex: 1.2;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .auth-right {
                display: block;
            }
        }

        .auth-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: zoomEffect 20s infinite alternate linear;
        }

        @keyframes zoomEffect {
            from { transform: scale(1); }
            to { transform: scale(1.1); }
        }

        .auth-right-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to left, var(--primary-navy), transparent 70%);
        }

        .auth-right-content {
            position: absolute;
            bottom: 6rem;
            left: 4rem;
            right: 4rem;
            color: white;
            z-index: 10;
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            margin-bottom: 4rem;
        }

        .logo-box {
            width: 60px;
            height: 60px;
            background: var(--primary-gold);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            box-shadow: 0 10px 25px rgba(200, 153, 42, 0.4);
        }

        .brand-name {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            line-height: 1.1;
        }

        .brand-tagline {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 4px;
        }

        .custom-auth-page .fi-fo-text-input input {
            background-color: rgba(255, 255, 255, 0.08) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 0.875rem 1rem !important;
        }
        
        .custom-auth-page .fi-fo-text-input input:focus {
            border-color: var(--primary-gold) !important;
            box-shadow: 0 0 0 4px rgba(200, 153, 42, 0.15) !important;
            outline: none !important;
        }

        .custom-auth-page label {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600 !important;
            margin-bottom: 0.6rem !important;
            display: block !important;
        }

        .custom-auth-page .fi-btn {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--primary-gold-light) 100%) !important;
            border-radius: 12px !important;
            font-weight: 700 !important;
            padding: 1rem !important;
            color: white !important;
            width: 100% !important;
            border: none !important;
            box-shadow: 0 8px 20px rgba(200, 153, 42, 0.3) !important;
        }

        .custom-auth-page .fi-link {
            color: var(--primary-gold) !important;
            font-weight: 600 !important;
        }

        .footer-text {
            margin-top: 4rem;
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.8rem;
            text-align: center;
        }
    </style>

    <div class="auth-left">
        <div class="form-container">
            <div class="brand-logo">
                <div class="logo-box">GT</div>
                <div>
                    <div class="brand-name">GTTP India</div>
                    <div class="brand-tagline">Global Travel & Tourism</div>
                </div>
            </div>

            {{ $slot }}

            <div class="footer-text">
                <p>© {{ date('Y') }} GTTP India · Empowering the next generation of travel professionals.</p>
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
