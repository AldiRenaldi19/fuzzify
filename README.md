# 🚀 Fuzzify - Gadget Decision Support System

**Fuzzify** adalah aplikasi Sistem Pendukung Keputusan (SPK) modern yang dirancang untuk membantu pengguna memilih gadget terbaik berdasarkan kriteria tertentu (Harga, RAM, Desain, dll) menggunakan algoritma **Fuzzy TOPSIS**.

## 🌟 Fitur Utama

- **Dashboard Analisis**: Input data alternatif gadget secara dinamis.
- **Visualisasi Data**: Grafik skor kedekatan menggunakan Chart.js untuk memudahkan perbandingan.
- **Transparansi Algoritma**: Laporan detail mengenai proses perhitungan (Normalisasi & Jarak Euclidean).
- **Export PDF**: Fitur cetak laporan audit perhitungan untuk dokumentasi.
- **Responsive Design**: Antarmuka yang optimal untuk perangkat mobile dan desktop menggunakan Tailwind CSS.

## 🛠️ Teknologi yang Digunakan

- **Framework:** [Laravel 12](https://laravel.com)
- **Styling:** [Tailwind CSS](https://tailwindcss.com)
- **Interactivity:** [Alpine.js](https://alpinejs.dev)
- **Charts:** [Chart.js](https://www.chartjs.org)
- **Database:** MySQL / SQLite

## 📐 Penjelasan Algoritma

Aplikasi ini menggunakan metode **Fuzzy TOPSIS** dengan tahapan:

1. **Fuzzifikasi**: Mengubah nilai kriteria menjadi _Triangular Fuzzy Number_ (TFN).
2. **Normalisasi**: Menyamakan skala nilai untuk kriteria _Benefit_ dan _Cost_.
3. **Optimasi**: Menghitung jarak Euclidean terhadap solusi ideal positif (A+) dan negatif (A-).
4. **Ranking**: Menghasilkan nilai akhir (V) sebagai dasar pengurutan alternatif terbaik.

## 🚀 Cara Instalasi

1. **Clone repositori:**

   ```bash
   git clone [https://github.com/username/fuzzify.git](https://github.com/username/fuzzify.git)
   cd fuzzify
   ```

2. **Instal dependensi:**

   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi Environment:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi Database:**

   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Server:**
   ```bash
   php artisan serve
   ```

---

## 📸 Tampilan Aplikasi

Dashboard Utama: Tempat manajemen alternatif dan input data.

Laporan Audit: Detail perhitungan matematis yang transparan.

## 📄 Lisensi

Proyek ini bersifat open-source di bawah lisensi MIT.
