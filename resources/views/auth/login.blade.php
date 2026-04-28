<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | Ariba SOC Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #ffffff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* --- Animated Background Blobs --- */
        .blob-cont {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: -1;
            overflow: hidden;
            background: #000;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            animation: float 10s infinite ease-in-out alternate;
        }

        .blob-1 {
            width: 500px;
            height: 500px;
            background: #06b6d4;
            top: -100px;
            left: -100px;
            animation-duration: 25s;
        }

        .blob-2 {
            width: 600px;
            height: 600px;
            background: #7c3aed;
            bottom: -150px;
            right: -150px;
            animation-duration: 30s;
        }

        .blob-3 {
            width: 400px;
            height: 400px;
            background: #ec4899;
            bottom: 20%;
            left: 20%;
            animation-duration: 22s;
            opacity: 0.4;
        }

        .blob-4 {
            width: 300px;
            height: 300px;
            background: #3b82f6;
            top: 10%;
            right: 30%;
            animation-duration: 28s;
            opacity: 0.5;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(0, 0) scale(1);
            }
        }

        /* --- Particles --- */
        .particles {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: rise 15s infinite linear;
        }

        @keyframes rise {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }

            50% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-10vh) scale(1);
                opacity: 0;
            }
        }

        /* --- Master Container (Split Screen) --- */
        .master-container {
            display: flex;
            align-items: stretch;
            width: 900px;
            max-width: 95vw;
            background: rgba(0, 0, 0, 0.3);
            /* Darker base container */
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: slideUpFade 0.8s ease-out forwards;
            flex-direction: column;
            /* Default mobile */
        }

        @media(min-width: 768px) {
            .master-container {
                flex-direction: row;
                height: 550px;
                /* Fixed height for desktop look */
            }
        }

        @keyframes slideUpFade {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* --- Left Side: Project Info --- */
        .info-side {
            flex: 1;
            padding: 40px;
            background: rgba(0, 0, 0, 0.4);
            /* Darker */
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-box {
            z-index: 2;
        }

        .project-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .info-item {
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            color: #cbd5e1;
            display: flex;
            align-items: center;
        }

        .info-label {
            font-weight: 600;
            color: #06b6d4;
            /* Cyan accent */
            width: 80px;
        }

        /* --- Right Side: Login Form --- */
        .login-side {
            flex: 1;
            padding: 40px;
            background: rgba(255, 255, 255, 0.05);
            /* Lighter Glass */
            backdrop-filter: blur(15px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        /* Input Styling */
        .input-wrapper {
            position: relative;
            margin-bottom: 18px;
        }

        .input-field {
            width: 100%;
            padding: 12px 12px 12px 40px;
            background: rgba(255, 255, 255, 0.9);
            /* High contrast white input */
            border: 2px solid transparent;
            border-radius: 10px;
            color: #1e293b;
            /* Dark text */
            font-size: 0.9rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .input-field::placeholder {
            color: #94a3b8;
        }

        .input-field:focus {
            background: #ffffff;
            border-color: #06b6d4;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.3);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            transition: color 0.3s;
        }

        .input-field:focus~.input-icon {
            color: #06b6d4;
        }

        /* Button */
        .btn-submit {
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(6, 182, 212, 0.4);
            width: 100%;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(6, 182, 212, 0.6);
        }

        /* Mobile Adjustments */
        @media(max-width: 767px) {
            .info-side {
                padding: 30px;
                text-align: center;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .project-title {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }

            .info-item {
                justify-content: center;
            }

            .info-label {
                text-align: right;
                margin-right: 10px;
                width: auto;
            }
        }
    </style>
</head>

<body>

    <div class="blob-cont">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="blob blob-4"></div>
    </div>
    <div class="particles" id="particles"></div>

    <!-- Dual Box Layout -->
    <div class="master-container">

        <!-- Left Side: Project Info -->
        <div class="info-side">
            <div class="info-box text-center">
                <h2 class="project-title mb-4">Ariba SOAR</h2>
                <p class="text-slate-400 text-sm font-light tracking-widest uppercase opacity-80">Security Operations
                    Center</p>
            </div>
        </div>

        <!-- Right Box: Login Form -->
        <div class="login-side">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-white mb-1">Welcome Back</h1>
                <p class="text-white/50 text-xs">Enter your credentials to access the SOC</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-wrapper">
                    <input type="email" name="email" class="input-field" placeholder="boni@akijgroup.co" required
                        autofocus value="{{ old('email') }}">
                    <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    @error('email') <span class="text-red-400 text-xs mt-1 block pl-2">{{ $message }}</span> @enderror
                </div>

                <div class="input-wrapper">
                    <input type="password" name="password" class="input-field" placeholder="•••••••••••••" required>
                    <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    @error('password') <span class="text-red-400 text-xs mt-1 block pl-2">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between mb-6 text-xs">
                    <label class="flex items-center gap-2 cursor-pointer text-white/70 hover:text-white transition">
                        <input type="checkbox" name="remember"
                            class="rounded border-none bg-white/20 text-cyan-500 focus:ring-0">
                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-white/60 hover:text-white transition">Forgot?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">
                    Secure Login
                </button>

                <div class="text-center mt-5 text-xs">
                    <span class="text-white/40">Don't have an account?</span>
                    <a href="{{ route('register') }}"
                        class="text-cyan-400 font-bold hover:text-cyan-300 ml-1">Register</a>
                </div>
            </form>
        </div>

    </div>

    <!-- Particle Script -->
    <script>
        const particleContainer = document.getElementById('particles');
        const particleCount = 30;
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            const size = Math.random() * 5 + 1;
            particle.style.width = `${size}px`; particle.style.height = `${size}px`;
            particle.style.left = `${Math.random() * 100}vw`;
            particle.style.animationDuration = `${Math.random() * 10 + 10}s`;
            particle.style.animationDelay = `${Math.random() * 5}s`;
            particleContainer.appendChild(particle);
        }
    </script>
</body>

</html>