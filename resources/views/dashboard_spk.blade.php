<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fuzzify - Dashboard SPK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #4f46e5; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900" x-data="{ open: false }">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-md group-hover:rotate-12 transition">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-lg font-black tracking-tight text-slate-800">Fuzzify</span>
            </a>

            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('spk.report') }}" class="text-sm font-bold text-slate-500 hover:text-indigo-600 transition">Detail Hitung</a>
                <a href="{{ route('spk.download') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-xl text-sm font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                    Unduh PDF
                </a>
            </div>

            <button @click="open = !open" class="md:hidden p-2 text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <div x-show="open" @click.away="open = false" class="md:hidden bg-white border-b border-slate-200 p-4 space-y-3">
            <a href="{{ route('spk.report') }}" class="block text-sm font-bold text-slate-600 p-2">Detail Perhitungan</a>
            <a href="{{ route('spk.download') }}" class="block bg-indigo-50 text-indigo-600 text-center py-3 rounded-xl font-bold">Unduh Laporan PDF</a>
        </div>
    </nav>

    

    <div class="max-w-6xl mx-auto py-12 px-4">
        
        @if(session('success'))
            <div class="mb-6 flex items-center bg-green-500 text-white text-sm font-bold px-6 py-4 rounded-2xl shadow-xl shadow-green-100 animate-pulse">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="text-center md:text-left mb-10">
            <h1 class="text-4xl font-black text-indigo-950 tracking-tight">Dashboard Analisis</h1>
            <p class="text-slate-500 mt-2 text-lg">Input data alternatif gadget Anda dan biarkan Fuzzy TOPSIS menentukan pemenangnya.</p>
        </div>

        @if($ranking->count() > 0)
            @php $winner = $ranking->first(); @endphp
            <div class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-8 rounded-[2rem] shadow-2xl mb-10 text-white relative overflow-hidden ring-8 ring-white">
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-yellow-400 text-yellow-900 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-[0.2em] shadow-sm">Pilihan Cerdas</span>
                    </div>
                    <h3 class="text-4xl font-black mb-4">🏆 {{ $winner->name }}</h3>
                    <p class="text-indigo-100 max-w-2xl leading-relaxed text-lg italic font-medium">
                        "Gadget ini memuncaki peringkat dengan skor kedekatan relatif <span class="bg-white/20 px-2 py-0.5 rounded-lg">{{ number_format($winner->score, 4) }}</span>, menjadikannya opsi paling efisien sesuai kriteria Anda."
                    </p>
                </div>
                <div class="absolute right-0 bottom-0 opacity-10 translate-x-1/4 translate-y-1/4 select-none pointer-events-none">
                    <svg width="350" height="350" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
            </div>
        @endif

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200 mb-10 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4">
                <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">Entry Form</span>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800 mb-8 flex items-center gap-3">
                <span class="w-1.5 h-6 bg-indigo-600 rounded-full"></span> Tambah Gadget Baru
            </h2>
            <form action="{{ route('spk.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-tighter">Nama Perangkat</label>
                        <input type="text" name="name" required class="w-full p-4 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition bg-slate-50 font-bold" placeholder="Misal: iPhone 15 Pro">
                    </div>
                    @foreach($criterias as $c)
                    <div class="md:col-span-1 bg-slate-50/50 p-4 rounded-2xl border border-slate-100 hover:border-indigo-200 transition">
                        <label class="block text-[10px] font-black text-indigo-500 uppercase mb-2 tracking-widest">{{ $c->name }} ({{ $c->type }})</label>
                        <input type="number" step="0.01" name="val_{{ $c->id }}" placeholder="0.00" class="w-full p-2 text-sm border-b-2 border-slate-200 bg-transparent focus:border-indigo-500 outline-none transition font-mono" required>
                    </div>
                    @endforeach
                </div>
                <div class="flex justify-end mt-8">
                    <button type="submit" class="bg-indigo-600 text-white font-black py-4 px-10 rounded-2xl hover:bg-indigo-700 transition-all hover:scale-105 shadow-xl shadow-indigo-100">
                        Kalkulasi Data →
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200 flex flex-col">
                <h2 class="text-xl font-extrabold text-slate-800 mb-6">Visualisasi Skor</h2>
                <div class="relative flex-grow min-h-[300px]">
                    <canvas id="rankingChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-white">
                    <h2 class="text-xl font-extrabold text-slate-800">Klasemen Alternatif</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="p-6 font-bold text-slate-400 text-[10px] uppercase tracking-widest text-center w-20">Rank</th>
                                <th class="p-6 font-bold text-slate-400 text-[10px] uppercase tracking-widest">Model Gadget</th>
                                <th class="p-6 font-bold text-slate-400 text-[10px] uppercase tracking-widest text-center">Skor V</th>
                                <th class="p-6 font-bold text-slate-400 text-[10px] uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($ranking as $item)
                            <tr class="hover:bg-indigo-50/20 transition group">
                                <td class="p-6 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl {{ $loop->first ? 'bg-indigo-600 text-white shadow-lg' : 'bg-slate-100 text-slate-500' }} font-black">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="p-6 font-extrabold text-slate-700 uppercase text-sm tracking-tight">{{ $item->name }}</td>
                                <td class="p-6 text-center">
                                    <div class="inline-block px-4 py-1.5 rounded-full text-xs font-black {{ $loop->first ? 'text-green-700 bg-green-50' : 'text-indigo-600 bg-indigo-50' }}">
                                        {{ number_format($item->score, 4) }}
                                    </div>
                                </td>
                                <td class="p-6 text-right opacity-0 group-hover:opacity-100 transition flex justify-end gap-2">
                                    <a href="{{ route('spk.edit', $item->id) }}" class="p-2.5 text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form action="{{ route('spk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus perangkat ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2.5 text-red-500 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm relative overflow-hidden">
             <div class="absolute top-0 right-0 p-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-indigo-400 animate-ping rounded-full"></span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Live Fuzzy TFN Data</span>
                </div>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800 mb-8 flex items-center gap-3">
                <span class="w-1.5 h-6 bg-slate-200 rounded-full"></span> Matriks Keputusan Fuzzy
            </h2>
            <div class="overflow-x-auto custom-scroll">
                <table class="w-full text-[11px]">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-100">
                            <th class="pb-6 text-left font-black uppercase tracking-[0.2em]">Alternatif</th>
                            @foreach($criterias as $c) 
                                <th class="pb-6 text-center font-black uppercase tracking-[0.2em]">{{ $c->name }}</th> 
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($ranking as $item)
                        <tr class="group hover:bg-slate-50/50 transition">
                            <td class="py-6 font-extrabold text-slate-700 uppercase tracking-tighter">{{ $item->name }}</td>
                            @foreach($criterias as $c)
                                @php $ev = $item->evaluations->where('criteria_id', $c->id)->first(); @endphp
                                <td class="py-6 text-center">
                                    <div class="inline-block bg-slate-50 group-hover:bg-white border border-slate-100 rounded-xl py-2 px-3 transition text-slate-500 font-mono shadow-sm">
                                        <span class="text-indigo-600 font-bold">{{ number_format($ev->f1 ?? 0, 0, ',', '.') }}</span>, 
                                        {{ number_format($ev->f2 ?? 0, 0, ',', '.') }}, 
                                        {{ number_format($ev->f3 ?? 0, 0, ',', '.') }}
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('rankingChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.9)');
        gradient.addColorStop(1, 'rgba(147, 51, 234, 0.5)');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($ranking->pluck('name')) !!},
                datasets: [{
                    label: 'Skor Kedekatan',
                    data: {!! json_encode($ranking->pluck('score')) !!},
                    backgroundColor: gradient,
                    borderRadius: 12,
                    borderWidth: 0,
                    barThickness: 35,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { 
                        backgroundColor: '#1e293b',
                        titleFont: { size: 14, weight: 'bold' },
                        padding: 15,
                        cornerRadius: 12,
                        displayColors: false
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        max: 1.0, 
                        grid: { color: 'rgba(0,0,0,0.03)' },
                        ticks: { font: { weight: 'bold', size: 10 }, color: '#94a3b8' } 
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { font: { weight: 'black', size: 10 }, color: '#64748b' } 
                    }
                }
            }
        });
    </script>
</body>
</html>