<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - The Grand Maison Royale</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #030408;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Tombol */
        .guest-button, .music-btn {
            position: fixed; top: 20px; z-index: 300;
            background: rgba(0,0,0,0.4); backdrop-filter: blur(15px);
            border: 1px solid rgba(212,175,55,0.5); border-radius: 60px;
            padding: 8px 22px; color: #fff; text-decoration: none;
            display: flex; align-items: center; gap: 8px; font-size: 0.8rem;
            transition: 0.3s; font-weight: 500; letter-spacing: 1px;
        }
        .guest-button { right: 20px; }
        .music-btn { left: 20px; cursor: pointer; }
        .guest-button:hover, .music-btn:hover, .music-btn.playing { border-color: #d4af37; color: #d4af37; box-shadow: 0 0 20px rgba(212,175,55,0.6); transform: scale(1.02); }
        
        /* Canvas Wave & Bintang Jatuh */
        canvas {
            position: fixed; inset: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0;
        }
        #waveCanvas { z-index: 1; }
        #starCanvas { z-index: 2; }
        
        /* Partikel hujan emas */
        .rain {
            position: fixed; inset: 0; z-index: 3; pointer-events: none;
        }
        .rain-drop {
            position: absolute;
            background: radial-gradient(circle, #ffea9e, #d4af37);
            width: 2px; height: 12px;
            border-radius: 2px;
            animation: fall linear infinite;
            filter: blur(0.5px);
        }
        @keyframes fall {
            0% { transform: translateY(-30px) rotate(0deg); opacity: 0.9; }
            100% { transform: translateY(100vh) rotate(15deg); opacity: 0; }
        }
        
        /* Alat musik terbang */
        .flying-instruments {
            position: fixed; inset: 0; z-index: 4; pointer-events: none;
        }
        .instrument {
            position: absolute;
            font-size: 28px;
            filter: drop-shadow(0 0 8px rgba(212,175,55,0.8));
            animation: floatInstrument 14s infinite ease-in-out;
            opacity: 0.5;
            transition: all 0.2s;
        }
        @keyframes floatInstrument {
            0% { transform: translate(0,0) rotate(0deg); opacity: 0.2; }
            50% { transform: translate(20px, -25px) rotate(12deg); opacity: 0.9; }
            100% { transform: translate(-10px, -10px) rotate(0deg); opacity: 0.2; }
        }
        
        /* Sinar dari atas (sorotan) */
        .light-ray {
            position: fixed; top: -20%; left: -20%; width: 140%; height: 60%;
            background: radial-gradient(ellipse at 50% 0%, rgba(212,175,55,0.15), transparent 70%);
            transform: rotate(5deg);
            filter: blur(60px);
            pointer-events: none; z-index: 0;
            animation: rayPulse 6s infinite alternate;
        }
        @keyframes rayPulse { 0% { opacity: 0.3; } 100% { opacity: 0.8; } }
        
        /* Login Card Mewah */
        .login-container {
            position: relative; z-index: 100; width: 100%; max-width: 470px;
            animation: fadeRise 1s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        @keyframes fadeRise { from { opacity: 0; transform: translateY(60px); } to { opacity: 1; transform: translateY(0); } }
        
        .login-card {
            background: rgba(6, 7, 12, 0.65);
            backdrop-filter: blur(28px);
            border-radius: 48px;
            border: 1px solid rgba(212,175,55,0.4);
            padding: 2rem 2rem 2.2rem;
            position: relative;
            box-shadow: 0 35px 70px rgba(0,0,0,0.6), 0 0 0 2px rgba(212,175,55,0.1) inset;
            transition: 0.4s;
        }
        .login-card:hover { border-color: rgba(212,175,55,0.7); box-shadow: 0 35px 70px black, 0 0 18px rgba(212,175,55,0.3); }
        
        /* Lapisan cincin ganda */
        .ring-double {
            position: absolute; inset: -12px; border-radius: 60px;
            border: 1.5px solid rgba(212,175,55,0.4);
            animation: spinRing 18s linear infinite;
            pointer-events: none;
        }
        .ring-double::after {
            content: ''; position: absolute; inset: -8px; border-radius: 70px;
            border: 1px dashed rgba(243,217,139,0.5);
            animation: spinRingRev 22s linear infinite;
        }
        @keyframes spinRing { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes spinRingRev { 0% { transform: rotate(0deg); } 100% { transform: rotate(-360deg); } }
        
        .logo-section { text-align: center; margin-bottom: 1.5rem; }
        .logo-section img { width: 85px; filter: drop-shadow(0 0 20px #d4af37); margin-bottom: 8px; }
        .logo-section h1 {
            font-family: 'Cormorant Garamond', serif; font-size: 1.7rem;
            background: linear-gradient(120deg, #e6cd7a, #f8e6b0, #d4af37);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .card-title {
            font-size: 2.2rem; text-align: center; font-weight: 600;
            background: linear-gradient(135deg, #ffe4a0, #ca9622);
            -webkit-background-clip: text; background-clip: text; color: transparent;
            letter-spacing: 1px;
        }
        .card-subtitle { text-align: center; color: #ccc; font-size: 0.75rem; margin-bottom: 1.8rem; letter-spacing: 2px; }
        
        .form-group { margin-bottom: 1.3rem; }
        label {
            display: block; color: #e5c86b; font-size: 0.7rem;
            letter-spacing: 2.5px; text-transform: uppercase; margin-bottom: 6px;
        }
        input {
            width: 100%; padding: 12px 20px; background: rgba(0,0,0,0.5);
            border: 1px solid rgba(212,175,55,0.4); border-radius: 100px; color: white;
            font-size: 0.9rem; transition: 0.2s;
        }
        input:focus { border-color: #e4bc5a; outline: none; background: rgba(0,0,0,0.7); box-shadow: 0 0 15px rgba(212,175,55,0.3); }
        .btn-login {
            width: 100%; padding: 12px; background: linear-gradient(105deg, #c69c2d, #efcf74);
            border: none; border-radius: 100px; font-weight: bold; font-size: 0.8rem;
            text-transform: uppercase; letter-spacing: 2.5px; margin-top: 12px;
            cursor: pointer; transition: 0.2s; color: #111;
        }
        .btn-login:hover { transform: scale(1.01); box-shadow: 0 5px 30px rgba(212,175,55,0.7); }
        .register-link { text-align: center; margin-top: 1.8rem; font-size: 0.75rem; color: #aaa; }
        .register-link a { color: #eac45a; text-decoration: none; font-weight: 600; }
        .page-footer {
            position: fixed; bottom: 10px; width: 100%; text-align: center;
            font-size: 0.65rem; color: rgba(255,255,240,0.3); z-index: 50;
            background: transparent; letter-spacing: 0.5px;
        }
        .vignette {
            position: fixed; inset: 0; background: radial-gradient(ellipse at center, transparent 45%, rgba(0,0,0,0.7) 100%);
            pointer-events: none; z-index: 6;
        }
        .glow-spark {
            position: fixed; bottom: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 40%, rgba(212,175,55,0.05), transparent 70%);
            pointer-events: none; z-index: 1;
        }
    </style>
</head>
<body>

<div class="light-ray"></div>
<div class="glow-spark"></div>

<canvas id="waveCanvas"></canvas>
<canvas id="starCanvas"></canvas>

<div class="rain" id="rainContainer"></div>
<div class="flying-instruments" id="instrumentsContainer"></div>

<div class="music-btn" id="musicBtn"><i class="fas fa-music"></i> <span id="musicText">Play Music</span></div>
<a href="<?php echo e(route('guest.login')); ?>" class="guest-button"><i class="fas fa-user-check"></i> Guest Mode</a>

<div class="login-container">
    <div class="login-card">
        <div class="ring-double"></div>
        <div class="logo-section">
            <img src="/img/maison.png" alt="Logo">
            <h1>The Grand Maison Royale</h1>
        </div>
        <h2 class="card-title">Login</h2>
        <p class="card-subtitle">Sign in to continue your exclusive experience</p>

        <?php if(session('error')): ?>
        <div style="background:rgba(180,50,50,0.2); border-radius:40px; padding:8px; margin-bottom:20px; text-align:center; color:#ffcf9a;"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.post')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>USERNAME</label>
                <input type="text" name="username" placeholder="admin" required>
            </div>
            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">LOGIN</button>
            <div class="register-link">Don't have an account? <a href="<?php echo e(route('register')); ?>">Register</a></div>
        </form>
    </div>
</div>
<div class="page-footer">© 2025 The Grand Maison Royale. | L'âme de vivre à la française</div>
<div class="vignette"></div>

<script>
    // ========== AUDIO & WAVE REACTIVE (MAGNIFIQUE) ==========
    const audio = new Audio('/music/falling.mp3');
    audio.loop = true; audio.volume = 0.5;
    let isPlaying = false;
    let audioCtx = null, source = null, analyser = null;
    const waveCanvas = document.getElementById('waveCanvas');
    const wCtx = waveCanvas.getContext('2d');
    const musicBtn = document.getElementById('musicBtn');
    const musicText = document.getElementById('musicText');
    
    function resizeWaves() { waveCanvas.width = window.innerWidth; waveCanvas.height = window.innerHeight; }
    resizeWaves(); window.addEventListener('resize', resizeWaves);
    
    function initAudio() { if (audioCtx) return; audioCtx = new (window.AudioContext || window.webkitAudioContext)(); source = audioCtx.createMediaElementSource(audio); analyser = audioCtx.createAnalyser(); analyser.fftSize = 256; source.connect(analyser); analyser.connect(audioCtx.destination); source.connect(audioCtx.destination); }
    
    function drawSymphonyWave() {
        wCtx.clearRect(0, 0, waveCanvas.width, waveCanvas.height);
        let intensity = 0.15;
        if (analyser && isPlaying) {
            const data = new Uint8Array(analyser.frequencyBinCount);
            analyser.getByteFrequencyData(data);
            let sum = 0; for (let i=0;i<30;i++) sum += data[i];
            intensity = Math.min(0.65, sum / 30 / 200);
        }
        const w = waveCanvas.width, h = waveCanvas.height;
        const baseY = h - 50;
        wCtx.beginPath();
        for (let x=0; x<=w; x+=8) {
            const t = Date.now() * 0.0018;
            let y = baseY + Math.sin(x * 0.006 + t) * 18 + Math.sin(x * 0.015 + t*1.3) * 8;
            y += Math.sin(x * 0.03 + t*2) * 4;
            y += intensity * 38 * Math.sin(x * 0.01 + t*2.5);
            if (x===0) wCtx.moveTo(x, y); else wCtx.lineTo(x, y);
        }
        wCtx.strokeStyle = `rgba(212,175,55,${0.5+intensity*0.4})`;
        wCtx.lineWidth = 2.8; wCtx.shadowBlur = 15; wCtx.shadowColor = '#ffd56e';
        wCtx.stroke();
        
        wCtx.beginPath();
        for (let x=0; x<=w; x+=6) {
            let y2 = baseY - 15 + Math.sin(x*0.004 + Date.now()*0.0011) * 12 + intensity*22;
            if (x===0) wCtx.moveTo(x, y2); else wCtx.lineTo(x, y2);
        }
        wCtx.strokeStyle = `rgba(250,225,120,0.5)`; wCtx.lineWidth = 1.8; wCtx.stroke();
        wCtx.shadowBlur = 0;
        requestAnimationFrame(drawSymphonyWave);
    }
    drawSymphonyWave();
    
    async function playMusic() {
        if (isPlaying) { audio.pause(); isPlaying=false; musicText.innerText='Play Music'; musicBtn.classList.remove('playing'); return; }
        initAudio();
        try { await audio.play(); if(audioCtx && audioCtx.state==='suspended') await audioCtx.resume(); isPlaying=true; musicText.innerText='Playing...'; musicBtn.classList.add('playing'); } catch(e) { alert("Klik tombol musik lagi untuk symphony dimulai"); }
    }
    musicBtn.addEventListener('click', playMusic);
    
    // ========== BINTANG JATUH + ORKESTRA VISUAL ==========
    const starCanvas = document.getElementById('starCanvas');
    const sCtx = starCanvas.getContext('2d');
    let meteors = [];
    function resizeStars() { starCanvas.width = window.innerWidth; starCanvas.height = window.innerHeight; }
    resizeStars(); window.addEventListener('resize', resizeStars);
    
    class Meteor {
        constructor() { this.x = Math.random() * starCanvas.width; this.y = -20; this.speedX = (Math.random() - 0.5) * 2.5 + 1; this.speedY = 4 + Math.random() * 7; this.size = 2+Math.random()*3; this.opacity = 0.9; this.tail = []; }
        update() { this.x += this.speedX; this.y += this.speedY; this.tail.unshift({x:this.x, y:this.y}); if(this.tail.length>12) this.tail.pop(); if(this.y > starCanvas.height+50 || this.x < -50 || this.x > starCanvas.width+50) return false; return true; }
        draw(ctx) { ctx.save(); ctx.shadowBlur = 12; ctx.shadowColor = '#ffbb55'; for(let i=0;i<this.tail.length;i++){ let alpha = 0.8 - i*0.07; ctx.beginPath(); ctx.arc(this.tail[i].x, this.tail[i].y, this.size*(1-i/15), 0, Math.PI*2); ctx.fillStyle = `rgba(255,205,80,${alpha})`; ctx.fill(); } ctx.beginPath(); ctx.arc(this.x, this.y, this.size+1, 0, Math.PI*2); ctx.fillStyle = `rgba(255,230,140,0.9)`; ctx.fill(); ctx.restore(); }
    }
    setInterval(() => { if(Math.random()<0.35 && meteors.length<12) meteors.push(new Meteor()); }, 900);
    function drawStarsAndMeteors() {
        sCtx.clearRect(0,0,starCanvas.width,starCanvas.height);
        for(let i=0;i<120;i++){ let x=(i*131)%starCanvas.width, y=(i*253)%starCanvas.height; sCtx.beginPath(); sCtx.arc(x,y,1+ (i%3),0,Math.PI*2); sCtx.fillStyle=`rgba(255,215,100,${0.2+Math.sin(Date.now()*0.001+i)*0.1})`; sCtx.fill(); }
        for(let i=meteors.length-1;i>=0;i--){ if(!meteors[i].update()) meteors.splice(i,1); else meteors[i].draw(sCtx); }
        requestAnimationFrame(drawStarsAndMeteors);
    }
    drawStarsAndMeteors();
    
    // ========== HUJAN EMAS PADAT ==========
    const rainDiv = document.getElementById('rainContainer');
    for(let i=0;i<180;i++){ let d=document.createElement('div'); d.className='rain-drop'; d.style.left=Math.random()*100+'%'; d.style.animationDuration=1.2+Math.random()*2.5+'s'; d.style.animationDelay=Math.random()*6+'s'; d.style.opacity=0.3+Math.random()*0.7; rainDiv.appendChild(d); }
    
    // ========== ALAT MUSIK TERBANG (Biola, Terompet, Piano) ==========
    const instruments = ['fa-violin','fa-trumpet','fa-piano','fa-drum','fa-guitar','fa-head-side-vr'];
    const insContainer = document.getElementById('instrumentsContainer');
    for(let i=0;i<12;i++){ let el=document.createElement('div'); el.className='instrument'; let icon = instruments[Math.floor(Math.random()*instruments.length)]; el.innerHTML=`<i class="fas ${icon}"></i>`; let left=Math.random()*90; let top=Math.random()*85; let dur=12+Math.random()*12; let delay=Math.random()*10; el.style.cssText=`left:${left}%; top:${top}%; animation-duration:${dur}s; animation-delay:${delay}s; font-size:${18+Math.random()*20}px; opacity:0.35;`; insContainer.appendChild(el); }
    
    // efek kedip instrumen saat bass lagu
    setInterval(()=>{ if(isPlaying && analyser){ let data=new Uint8Array(analyser.frequencyBinCount); analyser.getByteFrequencyData(data); let bass=data[2]/255; if(bass>0.5){ document.querySelectorAll('.instrument').forEach((ins,idx)=>{ if(idx%5===0) ins.style.opacity='0.95'; setTimeout(()=>ins.style.opacity='0.45',200); }); } } }, 210);
</script>
</body>
</html><?php /**PATH D:\laragon\www\kantin-digital\resources\views/auth/login.blade.php ENDPATH**/ ?>