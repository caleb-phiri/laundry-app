<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="logo text-center text-2xl font-bold text-blue-600">BubbleWash Pro</div>
        </x-slot>

        <!-- Water + Bubbles Background -->
        <canvas id="waterCanvas"></canvas>
        <div id="bubble-container"></div>

        <!-- Error Modal -->
        <div id="errorModal" class="error-modal">
            <div class="error-modal-content">
                <span id="closeModal" class="close">&times;</span>
                <h3>Errors Found</h3>
                <ul id="modalErrors"></ul>
            </div>
        </div>

        @if($errors->any())
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    const errorModal = document.getElementById("errorModal");
                    const modalErrors = document.getElementById("modalErrors");
                    errorModal.style.display = "block";
                    modalErrors.innerHTML = '';
                    @foreach ($errors->all() as $error)
                        const li = document.createElement('li');
                        li.textContent = "{{ $error }}";
                        modalErrors.appendChild(li);
                    @endforeach
                });
            </script>
        @endif

        @if(session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form mt-4">
            @csrf
            <div class="form-group mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="form-group mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center gap-2">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4 gap-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-blue-600" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                <x-button class="bg-blue-600 hover:bg-green-500 text-white">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>

    </x-authentication-card>

    <!-- Styles -->
    <style>
        /* Background & Card */
        #waterCanvas { position: fixed; top:0; left:0; z-index:0; }
        #bubble-container { position: fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:1; }

        .login-form {
            position: relative;
            z-index: 2;
            padding: 2rem;
            border-radius: 16px;
            background: rgba(255,255,255,0.95);
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        }

        .logo { margin-bottom: 1rem; }

        /* Error Modal */
        .error-modal {
            display: none;
            position: fixed; z-index: 9999; left:0; top:0;
            width:100%; height:100%; 
            background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
        }
        .error-modal-content {
            background-color: #fff;
            margin: 10% auto; padding: 2rem; border-radius:16px;
            width:90%; max-width:400px; text-align:center; color:#e74c3c;
            box-shadow:0 4px 20px rgba(0,0,0,0.4);
        }
        .error-modal h3 { margin-bottom:1rem; }
        .error-modal ul { list-style-type: disc; padding-left:20px; text-align:left; }
        .close { position:absolute; top:10px; right:20px; font-size:1.5rem; font-weight:bold; cursor:pointer; color:#e74c3c; }
    </style>

    <!-- Scripts -->
    <script>
        // Water wave effect
        class WaterWaveEffect {
            constructor(canvas){
                this.canvas=canvas;
                this.ctx=canvas.getContext("2d");
                this.width=window.innerWidth;
                this.height=window.innerHeight;
                this.canvas.width=this.width;
                this.canvas.height=this.height;
                this.time=0;
                this.mouseX=0;
                this.mouseY=0;
                window.addEventListener("resize",()=>this.resize());
                window.addEventListener("mousemove",(e)=>{
                    this.mouseX=e.clientX/this.width;
                    this.mouseY=e.clientY/this.height;
                });
                this.animate();
            }
            resize(){ this.width=window.innerWidth; this.height=window.innerHeight; this.canvas.width=this.width; this.canvas.height=this.height; }
            perlinNoise(x){ return (Math.sin(x)+Math.sin(x*0.27)+Math.sin(x*0.13))/3; }
            drawWaterSurface(){
                const {ctx,width,height,time,mouseX,mouseY}=this;
                const gradient=ctx.createLinearGradient(0,0,0,height);
                gradient.addColorStop(0,"rgba(30,144,255,0.6)");
                gradient.addColorStop(1,"rgba(0,50,150,0.9)");
                ctx.fillStyle=gradient;
                ctx.fillRect(0,0,width,height);

                ctx.beginPath();
                ctx.moveTo(0,height/2);
                for(let x=0;x<=width;x+=6){
                    const y=height/2+
                        Math.sin(x*0.02+time+mouseX)*12+
                        this.perlinNoise(x*0.05+time+mouseY)*20+
                        Math.cos(x*0.01+time*0.7+mouseX)*10;
                    ctx.lineTo(x,y);
                }
                ctx.lineTo(width,height); ctx.lineTo(0,height); ctx.closePath();
                const waveGradient=ctx.createLinearGradient(0,height/2,0,height);
                waveGradient.addColorStop(0,"rgba(52,152,219,0.4)");
                waveGradient.addColorStop(1,"rgba(25,100,180,0.8)");
                ctx.fillStyle=waveGradient; ctx.fill();
            }
            animate(){
                this.time+=0.02; this.ctx.clearRect(0,0,this.width,this.height); this.drawWaterSurface();
                requestAnimationFrame(()=>this.animate());
            }
        }
        new WaterWaveEffect(document.getElementById("waterCanvas"));

        // Bubbles
        function createBubbles(){
            const container=document.getElementById("bubble-container");
            for(let i=0;i<25;i++){
                const bubble=document.createElement("div");
                bubble.style.width=bubble.style.height=Math.random()*40+10+"px";
                bubble.style.left=Math.random()*100+"vw";
                bubble.style.position="absolute"; bubble.style.borderRadius="50%";
                bubble.style.background="rgba(255,255,255,0.6)";
                bubble.style.pointerEvents="none";
                bubble.style.animation=`rise ${10+Math.random()*10}s infinite ease-in`;
                container.appendChild(bubble);
            }
        }
        createBubbles();

        // Close modal
        const errorModal=document.getElementById("errorModal");
        const closeModal=document.getElementById("closeModal");
        closeModal.onclick=function(){ errorModal.style.display="none"; }
        window.onclick=function(e){ if(e.target==errorModal){ errorModal.style.display="none"; } }
    </script>
</x-guest-layout>
