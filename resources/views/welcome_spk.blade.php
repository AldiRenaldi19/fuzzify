<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fuzzify - Smart Decision Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(90deg, #4f46e5, #9333ea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-white text-slate-900" x-data="{ open: false }">

    <nav class="relative px-8 py-6 max-w-7xl mx-auto flex justify-between items-center bg-white z-50">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-slate-800">Fuzzify</span>
        </div>

        <div class="hidden md:flex items-center gap-8">
            <a href="#metode" class="text-sm font-medium text-slate-500 hover:text-indigo-600 transition">Metode</a>
            <a href="/dashboard" class="bg-indigo-50 text-indigo-600 px-6 py-2 rounded-xl text-sm font-bold hover:bg-indigo-100 transition">
                Buka Dashboard →
            </a>
        </div>

        <button @click="open = !open" class="md:hidden text-slate-600 focus:outline-none">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!open">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="open" style="display: none;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             style="display: none;"
             class="absolute top-20 left-0 w-full bg-white shadow-xl border-b border-slate-100 p-6 flex flex-col gap-4 md:hidden">
            <a href="#metode" @click="open = false" class="text-lg font-semibold text-slate-700 p-2">Pelajari Metode</a>
            <a href="/dashboard" class="bg-indigo-600 text-white text-center px-6 py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200">
                Masuk ke Dashboard
            </a>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-8 py-12 md:py-20 flex flex-col md:flex-row items-center gap-12">
        <div class="md:w-1/2 text-center md:text-left">
            <span class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full mb-6 uppercase tracking-widest uppercase">Decision Support System</span>
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-6 text-slate-900">
                Pilih Gadget Tanpa <span class="gradient-text">Ragu.</span>
            </h1>
            <p class="text-lg text-slate-500 mb-10 leading-relaxed max-w-xl mx-auto md:mx-0">
                Fuzzify menggunakan algoritma <b>Fuzzy TOPSIS</b> untuk menganalisis data gadget yang tidak pasti menjadi keputusan yang objektif dan akurat.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <a href="/dashboard" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all hover:-translate-y-1">
                    Mulai Analisis Sekarang
                </a>
                <a href="#metode" class="bg-slate-100 text-slate-700 px-8 py-4 rounded-2xl font-bold hover:bg-slate-200 transition">
                    Pelajari Metode
                </a>
            </div>
        </div>
        <div class="md:w-1/2 relative w-full mt-10 md:mt-0">
            <div class="absolute -inset-4 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&q=80&w=1000" alt="Tech Background" class="relative rounded-3xl shadow-2xl border border-slate-100 w-full object-cover">
        </div>
    </header>

    <section id="metode" class="bg-slate-50 py-24">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black text-slate-900 mb-4">Bagaimana Fuzzify Bekerja?</h2>
                <p class="text-slate-500">Kami mengubah angka mentah menjadi keputusan cerdas melalui 3 tahap utama.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 font-bold text-xl">1</div>
                    <h3 class="text-xl font-bold mb-3">Fuzzifikasi</h3>
                    <p class="text-sm text-slate-500 leading-relaxed text-justify">Mengubah nilai kriteria menjadi angka Fuzzy (TFN) untuk menangani ketidakpastian data di lapangan.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-6 font-bold text-xl">2</div>
                    <h3 class="text-xl font-bold mb-3">Normalisasi Terbobot</h3>
                    <p class="text-sm text-slate-500 leading-relaxed text-justify">Menghitung matriks keputusan yang sudah disesuaikan dengan tingkat kepentingan (bobot) kriteria.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center mb-6 font-bold text-xl">3</div>
                    <h3 class="text-xl font-bold mb-3">Ranking TOPSIS</h3>
                    <p class="text-sm text-slate-500 leading-relaxed text-justify">Menghitung jarak terdekat ke solusi ideal positif dan terjauh dari ideal negatif untuk mendapatkan skor akhir.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-12 border-t border-slate-100 text-center">
        <p class="text-slate-400 text-sm italic">© {{ date('Y') }} Fuzzify SPK System. Built by Aldi Renaldi</p>
    </footer>

</body>
</html>