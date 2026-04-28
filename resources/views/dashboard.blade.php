<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sentinel IoT - OLED Controller Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .pixelated { image-rendering: pixelated; }
        canvas { background: #000; border: 1px solid #334155; }
        textarea { scrollbar-width: thin; }
    </style>
</head>
<body class="bg-slate-900 text-slate-200 min-h-screen">

    <nav class="bg-slate-800/50 border-b border-slate-700 sticky top-0 z-50 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-2">
                    <span class="text-cyan-400 font-bold text-xl tracking-tight">Sentinel <span class="text-white font-light">IoT</span></span>
                    <span class="bg-cyan-500/10 text-cyan-400 text-[10px] px-2 py-0.5 rounded border border-cyan-500/20 uppercase font-bold">Pro Edition</span>
                </div>
                <div class="flex items-center gap-4">
                    <div id="connectionStatus" class="flex items-center gap-2 text-xs text-slate-400">
                        <span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></span>
                        Offline
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4 space-y-6">
                
                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-cyan-400 font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        1. Input & Media
                    </h3>
                    
                    <div class="space-y-4">
                        <label class="block">
                            <span class="text-sm text-slate-400 mb-2 block">Pilih Video</span>
                            <input type="file" id="upload" accept="video/*" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-500/10 file:text-cyan-400 hover:file:bg-cyan-500/20 cursor-pointer">
                        </label>
                        
                        <button id="rotateBtn" class="w-full py-2 border border-slate-600 rounded-lg text-sm hover:bg-slate-700 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Putar Video 90°
                        </button>
                    </div>
                </div>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-cyan-400 font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        2. Pengaturan Konversi
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs text-slate-400 uppercase font-bold tracking-wider mb-2 block">Warna / Dithering</label>
                            <select id="ditherMode" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm focus:border-cyan-500 outline-none">
                                <option value="threshold">Solid Threshold</option>
                                <option value="bayer" selected>Bayer 8x8 (Optimized)</option>
                                <option value="floyd">Floyd-Steinberg (Smooth)</option>
                                <option value="atkinson">Atkinson (No Clumping)</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-xs text-slate-400 uppercase font-bold tracking-wider mb-2 block">Skala Layar</label>
                            <select id="scaleMode" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm focus:border-cyan-500 outline-none">
                                <option value="fit">Best Fit (Proportional)</option>
                                <option value="cover">Fill Screen (Crop)</option>
                                <option value="stretch">Stretch (128x64)</option>
                            </select>
                        </div>

                        <div class="pt-2">
                            <label class="flex justify-between text-xs text-slate-400 mb-1">
                                <span>Brightness</span>
                                <span id="brightVal">100%</span>
                            </label>
                            <input type="range" id="brightness" min="0" max="200" value="100" class="w-full h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-cyan-500">
                        </div>

                        <div>
                            <label class="flex justify-between text-xs text-slate-400 mb-1">
                                <span>Contrast</span>
                                <span id="contrastVal">100%</span>
                            </label>
                            <input type="range" id="contrast" min="0" max="200" value="100" class="w-full h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-cyan-500">
                        </div>

                        <div class="flex items-center justify-between p-3 bg-slate-900 rounded-xl border border-slate-700">
                            <span class="text-sm">Invert Colors</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="invert" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-700 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-cyan-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-cyan-400 font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        3. Kontrol Teks
                    </h3>
                    <input id="inputText" maxlength="32" placeholder="Teks ke OLED..." class="w-full bg-slate-900 border border-slate-700 rounded-lg p-3 text-sm focus:border-cyan-500 outline-none mb-3">
                    <button onclick="sendText()" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-2 rounded-lg transition-all shadow-lg shadow-cyan-900/20">Kirim Teks</button>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                
                <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                    <div class="bg-slate-700/50 px-6 py-3 border-b border-slate-700 flex justify-between items-center">
                        <span class="text-sm font-medium">Live Monitoring (128x64)</span>
                        <div class="flex gap-2">
                            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                            <span class="text-[10px] text-slate-400 uppercase font-bold">Live</span>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col md:flex-row items-center justify-center gap-8 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]">
                        <div class="text-center">
                            <p class="text-[10px] text-slate-500 uppercase font-bold mb-2">Original Video</p>
                            <video id="video" muted loop class="rounded-lg shadow-2xl w-[160px] h-[80px] object-cover border border-slate-700"></video>
                        </div>
                        
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-cyan-500/20 blur rounded-lg opacity-75 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                            <div class="relative">
                                <p class="text-[10px] text-cyan-500 uppercase font-bold mb-2 text-center">OLED Output</p>
                                <canvas id="canvas" width="128" height="64" class="pixelated w-[256px] h-[128px] rounded border-2 border-cyan-500/50 shadow-2xl"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-900/50 p-6 border-t border-slate-700">
                        <div class="flex flex-wrap gap-4 items-center justify-between">
                            <div class="flex gap-3">
                                <button id="startStreamBtn" disabled class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-full text-sm font-bold transition-all disabled:opacity-50 disabled:cursor-not-allowed">Mulai Streaming</button>
                                <button id="stopStreamBtn" class="hidden bg-rose-600 hover:bg-rose-500 text-white px-6 py-2 rounded-full text-sm font-bold transition-all">Berhenti</button>
                            </div>
                            <div class="text-xs text-slate-400">
                                Status: <span id="status" class="text-yellow-400">Menunggu video...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-cyan-400 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                            VideoFrame.h Generator
                        </h3>
                        <button id="copyArrayBtn" class="bg-slate-700 hover:bg-slate-600 text-[10px] px-3 py-1 rounded-md transition-all uppercase font-bold">Copy Array</button>
                    </div>
                    <textarea id="outputArray" readonly class="w-full h-48 bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs font-mono text-cyan-500 focus:outline-none resize-none" placeholder="// Kode C++ akan muncul di sini setelah ekstraksi..."></textarea>
                    <button id="extractBtn" disabled class="mt-4 w-full bg-slate-700 hover:bg-slate-600 py-2 rounded-lg text-sm font-bold transition-all">Extract Seluruh Frame Video</button>
                </div>

            </div>
        </div>
    </main>

    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
        import { getDatabase, ref, set, onValue } from "https://www.gstatic.com/firebasejs/10.8.1/firebase-database.js";

        // GANTI DENGAN KREDENSIAL FIREBASE ANDA (Sama seperti di monitoring.blade.php)
        const firebaseConfig = {
            apiKey: "AIzaSy...",
            databaseURL: "https://coba-b57da-default-rtdb.asia-southeast1.firebasedatabase.app"
        };

        const app = initializeApp(firebaseConfig);
        const db = getDatabase(app);

        // UI Indicators
        const connInd = document.getElementById("connectionStatus");
        onValue(ref(db, ".info/connected"), (snap) => {
            if (snap.val()) {
                connInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span> Online';
            } else {
                connInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></span> Offline';
            }
        });

        // Elements
        const upload = document.getElementById('upload');
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        const outputArray = document.getElementById('outputArray');
        const statusText = document.getElementById('status');
        const startStreamBtn = document.getElementById('startStreamBtn');
        const stopStreamBtn = document.getElementById('stopStreamBtn');
        const extractBtn = document.getElementById('extractBtn');

        let rotationAngle = 0;
        let isStreaming = false;
        let streamInterval = null;

        // Settings Listeners
        const bindLabel = (id, target) => {
            document.getElementById(id).addEventListener('input', (e) => {
                document.getElementById(target).innerText = e.target.value + (id === 'threshold' ? '' : '%');
                drawFrame();
            });
        };
        bindLabel('brightness', 'brightVal');
        bindLabel('contrast', 'contrastVal');

        ['ditherMode', 'scaleMode', 'invert'].forEach(id => {
            document.getElementById(id).addEventListener('change', drawFrame);
        });

        document.getElementById('rotateBtn').addEventListener('click', () => {
            rotationAngle = (rotationAngle + 90) % 360;
            drawFrame();
        });

        upload.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if(file) {
                video.src = URL.createObjectURL(file);
                startStreamBtn.disabled = false;
                extractBtn.disabled = false;
                statusText.innerText = "Video dimuat.";
            }
        });

        // CORE CONVERTER LOGIC (Ref: triwahyu45)
        const bayer8x8 = [
            [0,32,8,40,2,34,10,42],[48,16,56,24,50,18,58,26],[12,44,4,36,14,46,6,38],[60,28,52,20,62,30,54,22],
            [3,35,11,43,1,33,9,41],[51,19,59,27,49,17,57,25],[15,47,7,39,13,45,5,37],[63,31,55,23,61,29,53,21]
        ];

        function drawFrame() {
            if (video.videoWidth === 0) return;

            let vW = video.videoWidth;
            let vH = video.videoHeight;
            let isRotated = (rotationAngle % 180 !== 0);
            let effW = isRotated ? vH : vW;
            let effH = isRotated ? vW : vH;

            // Clear & Transform
            ctx.clearRect(0, 0, 128, 64);
            ctx.fillStyle = "black";
            ctx.fillRect(0, 0, 128, 64);
            
            const bright = document.getElementById('brightness').value;
            const cont = document.getElementById('contrast').value;
            const inv = document.getElementById('invert').checked ? 'invert(100%)' : 'none';
            ctx.filter = `brightness(${bright}%) contrast(${cont}%) ${inv}`;

            // Scale logic
            let targetW = 128, targetH = 64, targetX = 0, targetY = 0;
            const scaleMode = document.getElementById('scaleMode').value;
            
            if (scaleMode === 'fit') {
                const scale = Math.min(128 / effW, 64 / effH);
                targetW = effW * scale; targetH = effH * scale;
                targetX = (128 - targetW) / 2; targetY = (64 - targetH) / 2;
            } else if (scaleMode === 'cover') {
                const scale = Math.max(128 / effW, 64 / effH);
                targetW = effW * scale; targetH = effH * scale;
                targetX = (128 - targetW) / 2; targetY = (64 - targetH) / 2;
            }

            ctx.save();
            ctx.translate(64, 32);
            ctx.rotate(rotationAngle * Math.PI / 180);
            ctx.drawImage(video, -targetW/2 + (targetX-0), -targetH/2 + (targetY-0), targetW, targetH);
            ctx.restore();
            ctx.filter = 'none';

            // Dithering Process
            const dMode = document.getElementById('ditherMode').value;
            const imageData = ctx.getImageData(0, 0, 128, 64);
            const data = imageData.data;
            let gray = new Int16Array(128 * 64);

            for (let i = 0; i < 128 * 64; i++) {
                gray[i] = (data[i*4] * 0.299) + (data[i*4+1] * 0.587) + (data[i*4+2] * 0.114);
            }

            if (dMode === 'bayer') {
                for (let y = 0; y < 64; y++) {
                    for (let x = 0; x < 128; x++) {
                        let idx = y * 128 + x;
                        let bVal = (bayer8x8[y % 8][x % 8] / 64.0) * 255;
                        let color = gray[idx] >= bVal ? 255 : 0;
                        data[idx*4] = data[idx*4+1] = data[idx*4+2] = color;
                    }
                }
            } else if (dMode === 'threshold') {
                for (let i = 0; i < 128 * 64; i++) {
                    let color = gray[i] >= 128 ? 255 : 0;
                    data[i*4] = data[i*4+1] = data[i*4+2] = color;
                }
            }
            ctx.putImageData(imageData, 0, 0);
        }

        // FIREBASE SYNC
        function getFrameHex() {
            const imageData = ctx.getImageData(0, 0, 128, 64).data;
            let hex = "";
            for (let y = 0; y < 64; y++) {
                for (let x_byte = 0; x_byte < 16; x_byte++) {
                    let byte = 0;
                    for (let bit = 0; bit < 8; bit++) {
                        let x = (x_byte * 8) + bit;
                        let pos = (y * 128 + x) * 4;
                        if (imageData[pos] === 255) byte |= (1 << (7 - bit));
                    }
                    hex += byte.toString(16).padStart(2, '0');
                }
            }
            return hex;
        }

        window.sendText = () => {
            const val = document.getElementById('inputText').value;
            set(ref(db, "oled_control/mode"), "text");
            set(ref(db, "oled_control/text_data"), val);
            statusText.innerText = "Teks dikirim!";
        };

        startStreamBtn.addEventListener('click', () => {
            isStreaming = true;
            video.play();
            startStreamBtn.classList.add('hidden');
            stopStreamBtn.classList.remove('hidden');
            set(ref(db, "oled_control/mode"), "video");
            
            streamInterval = setInterval(() => {
                drawFrame();
                set(ref(db, "oled_control/frame_data"), getFrameHex());
            }, 150); // ~7 FPS
            statusText.innerText = "Streaming aktif...";
        });

        stopStreamBtn.addEventListener('click', () => {
            isStreaming = false;
            video.pause();
            clearInterval(streamInterval);
            stopStreamBtn.classList.add('hidden');
            startStreamBtn.classList.remove('hidden');
            statusText.innerText = "Streaming berhenti.";
        });

        // ARRAY GENERATOR
        extractBtn.addEventListener('click', async () => {
            statusText.innerText = "Mengekstrak frame...";
            video.pause();
            let frames = [];
            const duration = video.duration;
            const fps = 10;
            
            for (let t = 0; t < duration; t += 1/fps) {
                video.currentTime = t;
                await new Promise(r => video.onseeked = r);
                drawFrame();
                
                let byteArray = [];
                const imageData = ctx.getImageData(0, 0, 128, 64).data;
                for (let y = 0; y < 64; y++) {
                    for (let x_byte = 0; x_byte < 16; x_byte++) {
                        let byte = 0;
                        for (let bit = 0; bit < 8; bit++) {
                            let x = (x_byte * 8) + bit;
                            if (imageData[(y * 128 + x) * 4] === 255) byte |= (1 << (7 - bit));
                        }
                        byteArray.push("0x" + byte.toString(16).padStart(2, '0'));
                    }
                }
                frames.push(`  {${byteArray.join(",")}}`);
            }

            outputArray.value = `const unsigned char video_frames[][1024] PROGMEM = {\n${frames.join(",\n")}\n};`;
            statusText.innerText = "Ekstraksi selesai!";
        });

        document.getElementById('copyArrayBtn').addEventListener('click', () => {
            outputArray.select();
            document.execCommand('copy');
            alert("Array berhasil disalin!");
        });

    </script>
</body>
</html>