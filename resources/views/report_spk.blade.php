<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Audit Algoritma - Fuzzify</title>
    <style>
        /* Base Styling */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #334155;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
        }

        /* Navbar & Hamburger */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #4f46e5;
            padding: 15px 25px;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo { font-weight: bold; font-size: 18px; letter-spacing: 1px; }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 0;
        }
        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }
        .nav-menu a:hover { background: rgba(255,255,255,0.2); }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
            background: none;
            border: none;
        }
        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 2px;
        }

        /* Container & Content */
        .container { 
            width: 95%; 
            max-width: 1100px; 
            margin: 30px auto; 
            padding: 30px; 
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 4px solid #4f46e5;
            padding-bottom: 25px;
            margin-bottom: 35px;
        }
        .header h1 { margin: 0; color: #1e1b4b; font-size: 26px; text-transform: uppercase; }
        .header p { color: #64748b; font-size: 14px; margin-top: 8px; }

        /* Tables */
        .table-wrapper { 
            overflow-x: auto; 
            margin-bottom: 30px; 
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        th { background: #1e293b; color: white; padding: 12px; font-size: 11px; text-transform: uppercase; }
        td { border: 1px solid #e2e8f0; padding: 12px; font-size: 11px; text-align: center; }
        tr:nth-child(even) { background-color: #f8fafc; }

        /* Responsiveness */
        @media (max-width: 768px) {
            .hamburger { display: flex; }
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background: #4f46e5;
                padding: 20px 0;
                box-shadow: 0 10px 15px rgba(0,0,0,0.1);
            }
            .nav-menu.active { display: flex; }
            .container { padding: 15px; margin: 10px auto; }
        }

        /* PDF Printing Rules */
        @media print {
            .no-print, .navbar { display: none !important; }
            body { background: white; }
            .container { 
                width: 100%; 
                max-width: none; 
                margin: 0; 
                padding: 0; 
                box-shadow: none; 
            }
            .table-wrapper { overflow: visible; }
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e1b4b;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title::before {
            content: "";
            width: 4px;
            height: 20px;
            background: #4f46e5;
            display: inline-block;
        }

        .text-indigo { color: #4f46e5; font-weight: bold; }
        .footer-note { text-align: right; font-size: 10px; color: #94a3b8; margin-top: 40px; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

    <nav class="navbar no-print">
        <div class="logo">FUZZIFY AUDIT</div>
        <button class="hamburger" onclick="toggleMenu()" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="{{ route('spk.index') }}">Dashboard Utama</a></li>
            <li><a href="{{ route('spk.download') }}">Simpan Sebagai PDF</a></li>
            <li><a href="#" onclick="window.print()">Cetak Laporan</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Laporan Audit Perhitungan Fuzzy TOPSIS</h1>
            <p>
                Dibuat secara otomatis oleh sistem • 
                <span id="realtime-clock" class="text-indigo">{{ $print_date ?? now()->format('d F Y, H:i') }}</span>
            </p>
        </div>

        <div class="section">
            <div class="section-title">Tahap 1: Normalisasi Matriks Keputusan (R)</div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left; width: 200px;">Nama Alternatif</th>
                            @foreach($criterias as $c) 
                                <th>{{ $c->name }}</th> 
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatives as $a)
                        <tr>
                            <td style="text-align: left; font-weight: bold; color: #1e293b;">{{ $a->name }}</td>
                            @foreach($criterias as $c)
                            <td style="font-family: monospace; letter-spacing: -0.5px;">
                                [{{ number_format($matrix[$a->id][$c->id]['normalized'][0], 2) }}, 
                                 {{ number_format($matrix[$a->id][$c->id]['normalized'][1], 2) }}, 
                                 {{ number_format($matrix[$a->id][$c->id]['normalized'][2], 2) }}]
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Tahap 2: Hasil Jarak Euclidean & Skor Kedekatan (V)</div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="text-align: left;">Nama Alternatif</th>
                            <th>Jarak Positif (d+)</th>
                            <th>Jarak Negatif (d-)</th>
                            <th style="background: #4f46e5;">Skor Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatives as $a)
                        <tr>
                            <td style="text-align: left; font-weight: bold;">{{ $a->name }}</td>
                            <td style="color: #dc2626;">{{ number_format($distances[$a->id]['pos'], 4) }}</td>
                            <td style="color: #16a34a;">{{ number_format($distances[$a->id]['neg'], 4) }}</td>
                            <td style="font-weight: bold; color: #4f46e5; background: #f5f3ff; font-size: 13px;">
                                {{ number_format($scores[$a->id], 4) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer-note">
            Dokumen ini sah dihasilkan oleh mesin audit Fuzzify. <br>
            Metode: Fuzzy Triangular Number + TOPSIS Euclidean Distance.
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('navMenu');
            menu.classList.toggle('active');
        }

        function updateClock() {
            const sekarang = new Date();
            const options = { 
                day: '2-digit', month: 'long', year: 'numeric', 
                hour: '2-digit', minute: '2-digit', second: '2-digit', 
                hour12: false 
            };
            const clockEl = document.getElementById('realtime-clock');
            if(clockEl) {
                clockEl.innerText = sekarang.toLocaleDateString('id-ID', options) + ' WIB';
            }
        }

        if (typeof window !== 'undefined') {
            setInterval(updateClock, 1000);
        }
    </script>
</body>
</html>