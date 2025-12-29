<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alternatif - Fuzzify</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 flex items-center justify-center min-h-screen p-4 md:p-10">
    
    <div class="max-w-2xl w-full bg-white p-8 md:p-12 rounded-[2.5rem] shadow-2xl shadow-indigo-100/50 border border-slate-200 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-50 rounded-full blur-3xl opacity-50"></div>
        
        <div class="relative z-10">
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-10 h-1 bg-indigo-600 rounded-full"></span>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Koreksi Data</h2>
                </div>
                <p class="text-slate-500 font-bold uppercase text-[10px] tracking-[0.2em]">Mengubah: <span class="text-indigo-600">{{ $alternative->name }}</span></p>
            </div>

            <form action="{{ route('spk.update', $alternative->id) }}" method="POST">
                @csrf 
                @method('PUT')
                
                <div class="mb-10">
                    <label class="block text-xs font-black text-slate-400 mb-3 uppercase tracking-widest">Identitas Gadget</label>
                    <input type="text" name="name" value="{{ $alternative->name }}" required 
                        class="w-full p-5 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none transition bg-slate-50/50 font-bold text-lg text-indigo-950 shadow-sm"
                        placeholder="Contoh: MacBook Pro M3">
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-end mb-4">
                        <p class="font-black text-slate-800 text-sm uppercase tracking-tighter">Parameter Kriteria</p>
                        <span class="text-[9px] bg-green-100 text-green-700 px-3 py-1 rounded-full font-black uppercase tracking-widest">Live Sync</span>
                    </div>

                    @foreach($criterias as $c)
                    @php $ev = $alternative->evaluations->where('criteria_id', $c->id)->first(); @endphp
                    <div class="bg-white p-5 rounded-2xl border border-slate-100 group transition hover:border-indigo-300 hover:shadow-xl hover:shadow-indigo-50/50">
                        <div class="flex flex-col md:flex-row md:items-center gap-4">
                            <div class="flex-grow">
                                <label class="block text-xs font-black text-indigo-600 uppercase tracking-widest mb-1">{{ $c->name }}</label>
                                <p class="text-[10px] text-slate-400 font-bold italic">Masukkan Crisp Value (Nilai Tegas)</p>
                            </div>
                            <div class="md:w-40 relative">
                                <input type="number" step="0.01" name="f2_{{ $c->id }}" value="{{ $ev->f2 }}" required
                                    class="w-full p-3 pr-8 border-b-2 border-slate-100 bg-transparent focus:border-indigo-600 outline-none transition text-right font-mono font-black text-slate-700 text-lg">
                                <div class="absolute right-0 bottom-3 text-slate-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-12 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-grow bg-indigo-600 text-white px-10 py-5 rounded-2xl font-black hover:bg-indigo-700 transition shadow-2xl shadow-indigo-200 active:scale-95 flex items-center justify-center gap-2">
                        Simpan Perubahan
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <a href="{{ route('spk.index') }}" class="px-10 py-5 rounded-2xl font-bold text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition text-center border border-transparent hover:border-slate-200">
                        Batalkan
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>