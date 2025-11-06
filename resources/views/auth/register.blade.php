<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="logo">BubbleWash Pro</div>
        </x-slot>

        <!-- Water + Bubbles -->
        <canvas id="waterCanvas"></canvas>
        <div id="bubble-container"></div>

        <!-- Validation Errors styled as laundry bubbles -->
        @if ($errors->any())
            <div class="bubble-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="register-form">
            @csrf
            <div class="form-group mt-4">
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="form-group mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            <div class="form-group mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="form-group mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center gap-2">
                            <x-checkbox name="terms" id="terms" required />
                            <div class="text-sm text-dark">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                    'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline hover:text-blue-600">Terms of Service</a>',
                                    'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline hover:text-blue-600">Privacy Policy</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4 gap-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
                <x-button class="bg-primary hover:bg-green-500 text-white">
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>

    <style>
        /* === Layout & Theme === */
        .register-form { 
            position: relative; 
            z-index: 2; 
            padding: 2rem; 
            border-radius: 16px; 
            background: rgba(255,255,255,0.95);
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        }
        .logo { font-size:2rem; color:#3498db; font-weight:bold; text-align:center; margin-bottom:1rem; }
        #bubble-container { position: fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:1; }
        #waterCanvas { position: fixed; top:0; left:0; z-index:0; }

        /* === Bubble-style Errors === */
        .bubble-errors {
            position: relative;
            z-index: 3;
            background: rgba(52, 152, 219, 0.15);
            border-radius: 50px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(52, 152, 219, 0.3);
            animation: floatBubble 3s ease-in-out infinite alternate;
        }
        .bubble-errors ul {
            margin: 0;
            padding-left: 1.2rem;
            color: #1f3c88;
            font-weight: 600;
        }
        .bubble-errors li {
            margin-bottom: 0.5rem;
        }

        /* === Floating animation === */
        @keyframes floatBubble {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-5px); }
        }

        /* === Inputs Bubble Hover Effect === */
        input[type="text"], input[type="email"], input[type="password"] {
            transition: all 0.3s ease;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            box-shadow: 0 0 12px rgba(52, 152, 219, 0.5);
            border-color: #3498db;
        }
    </style>

    <script>
        /* ========== WATER EFFECT ========== */
        class WaterWaveEffect {
            constructor(canvas) {
                this.canvas = canvas;
                this.ctx = canvas.getContext("2d");
                this.width = window.innerWidth;
                this.height = window.innerHeight;
                this.canvas.width = this.width;
                this.canvas.height = this.height;
                this.time = 0;
                this.mouseX = 0;
                this.mouseY = 0;
                window.addEventListener("resize", () => this.resize());
                window.addEventListener("mousemove", (e) => {
                    this.mouseX = e.clientX / this.width;
                    this.mouseY = e.clientY / this.height;
                });
                this.animate();
            }
            resize() {
                this.width = window.innerWidth;
                this.height = window.innerHeight;
                this.canvas.width = this.width;
                this.canvas.height = this.height;
            }
            perlinNoise(x) {
                return (Math.sin(x) + Math.sin(x * 0.27) + Math.sin(x * 0.13)) / 3;
            }
            drawWaterSurface() {
                const { ctx, width, height, time, mouseX, mouseY } = this;
                const gradient = ctx.createLinearGradient(0, 0, 0, height);
                gradient.addColorStop(0, "rgba(30, 144, 255, 0.6)");
                gradient.addColorStop(1, "rgba(0, 50, 150, 0.9)");
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, width, height);

                ctx.beginPath();
                ctx.moveTo(0, height / 2);
                for (let x = 0; x <= width; x += 6) {
                    const y = height / 2 +
                        Math.sin(x * 0.02 + time + mouseX) * 12 +
                        this.perlinNoise(x * 0.05 + time + mouseY) * 20 +
                        Math.cos(x * 0.01 + time * 0.7 + mouseX) * 10;
                    ctx.lineTo(x, y);
                }
                ctx.lineTo(width, height);
                ctx.lineTo(0, height);
                ctx.closePath();
                const waveGradient = ctx.createLinearGradient(0, height / 2, 0, height);
                waveGradient.addColorStop(0, "rgba(52, 152, 219, 0.4)");
                waveGradient.addColorStop(1, "rgba(25, 100, 180, 0.8)");
                ctx.fillStyle = waveGradient;
                ctx.fill();

                ctx.beginPath();
                ctx.moveTo(0, height / 2 - 3);
                for (let x = 0; x <= width; x += 12) {
                    const y = height / 2 +
                        Math.sin(x * 0.025 + time * 1.2 + mouseX) * 8 +
                        this.perlinNoise(x * 0.03 + time * 0.8 + mouseY) * 12;
                    ctx.lineTo(x, y);
                }
                ctx.strokeStyle = "rgba(255, 255, 255, 0.6)";
                ctx.lineWidth = 1.5;
                ctx.shadowColor = "rgba(255,255,255,0.5)";
                ctx.shadowBlur = 6;
                ctx.stroke();
                ctx.shadowBlur = 0;
            }
            animate() {
                this.time += 0.02;
                this.ctx.clearRect(0, 0, this.width, this.height);
                this.drawWaterSurface();
                requestAnimationFrame(() => this.animate());
            }
        }
        const waterCanvas = document.getElementById("waterCanvas");
        new WaterWaveEffect(waterCanvas);

        /* ========== BUBBLES ========== */
        function createBackgroundBubbles() {
            const container = document.getElementById("bubble-container");
            for (let i = 0; i < 25; i++) {
                const bubble = document.createElement("div");
                bubble.className = "bubble";
                const size = Math.random() * 40 + 10 + "px";
                bubble.style.width = size;
                bubble.style.height = size;
                bubble.style.left = Math.random() * 100 + "vw";
                bubble.style.animationDuration = 10 + Math.random() * 10 + "s";
                bubble.style.opacity = Math.random();
                bubble.style.position = "absolute";
                bubble.style.borderRadius = "50%";
                bubble.style.background = "rgba(255,255,255,0.6)";
                bubble.style.pointerEvents = "none";
                container.appendChild(bubble);
            }
        }
        createBackgroundBubbles();
    </script>
</x-guest-layout>
