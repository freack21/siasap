{{-- Panduan belajar skripsi dan aplikasi SIMKU: tidak ditautkan dari menu dan tidak diindeks mesin pencari. --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
@verbatim
<title>Panduan Belajar SIMKU</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;1,400&family=IBM+Plex+Mono:wght@400;500&family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&display=swap">
<style>
/* Layout: satu kolom bacaan, bilah tab dan pencarian lengket di atas, satu kartu per bagian (penjelasan lalu tanya-jawab). */
:root {
  --bg: #f6f7f5; --surface: #ffffff; --ink: #18231f; --muted: #5a6862; --line: #d9dfdb;
  --accent: #1f6f5c; --accent-soft: #e2efe9; --warn: #8a5a00; --warn-soft: #fbf1dc; --chip: #eef1ef;
  --font-display: "Bricolage Grotesque", "IBM Plex Sans", system-ui, sans-serif;
  --font-body: "IBM Plex Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
  --font-mono: "IBM Plex Mono", ui-monospace, "SFMono-Regular", Menlo, monospace;
}
@media (prefers-color-scheme: dark) {
  :root:not([data-theme="light"]) {
    --bg: #121816; --surface: #1a2220; --ink: #e5ece8; --muted: #9db0a8; --line: #2c3834;
    --accent: #6cc4a8; --accent-soft: #1f322c; --warn: #f0c46a; --warn-soft: #33291a; --chip: #232d2a;
    color-scheme: dark;
  }
}
:root[data-theme="dark"] {
  --bg: #121816; --surface: #1a2220; --ink: #e5ece8; --muted: #9db0a8; --line: #2c3834;
  --accent: #6cc4a8; --accent-soft: #1f322c; --warn: #f0c46a; --warn-soft: #33291a; --chip: #232d2a;
  color-scheme: dark;
}
* { box-sizing: border-box; }
body {
  margin: 0; background: var(--bg); color: var(--ink); font-family: var(--font-body); font-size: 16px; line-height: 1.6;
  padding-left: max(16px, env(safe-area-inset-left, 0px)); padding-right: max(16px, env(safe-area-inset-right, 0px));
}
.wrap { max-width: 800px; margin: 0 auto; padding-block: 40px 64px; display: grid; grid-template-columns: minmax(0, 1fr); gap: 24px; }
header { display: grid; gap: 10px; }
.eyebrow { font: 500 12px/1 var(--font-mono); letter-spacing: .08em; text-transform: uppercase; color: var(--accent); }
h1 { font: 700 clamp(30px, 6vw, 44px)/1.08 var(--font-display); margin: 0; letter-spacing: -.01em; text-wrap: balance; }
.lead { color: var(--muted); margin: 0; max-width: 64ch; }
.toolbar {
  position: sticky; top: 0; z-index: 5; background: var(--bg); padding-block: 12px;
  border-bottom: 1px solid var(--line); display: grid; grid-template-columns: minmax(0, 1fr); gap: 10px;
}
.row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
.tabs button { font-size: 15px; padding: 10px 14px; }
input[type="search"] {
  flex: 1 1 220px; min-width: 0; font: inherit; font-size: 15px; padding: 9px 12px; border-radius: 8px;
  border: 1px solid var(--line); background: var(--surface); color: var(--ink);
}
button, select {
  font: 500 14px/1 var(--font-body); padding: 9px 12px; border-radius: 8px; border: 1px solid var(--line);
  background: var(--surface); color: var(--ink); cursor: pointer;
}
select { max-width: 100%; flex: 1 1 200px; min-width: 0; }
button[aria-pressed="true"], button[aria-selected="true"] { background: var(--accent); border-color: var(--accent); color: var(--bg); }
button:focus-visible, summary:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
.count { font: 13px var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; }
main { display: grid; grid-template-columns: minmax(0, 1fr); gap: 28px; }
article.bagian { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 20px; display: grid; gap: 14px; min-width: 0; scroll-margin-top: 140px; }
article.bagian h2 { font: 600 22px/1.25 var(--font-display); margin: 0; text-wrap: balance; }
.refline { font: 500 12px/1.4 var(--font-mono); color: var(--muted); letter-spacing: .02em; }
.isi { display: grid; gap: 12px; min-width: 0; }
.isi p { margin: 0; max-width: 70ch; }
.isi ul, .isi ol { margin: 0; padding-left: 22px; display: grid; gap: 4px; max-width: 68ch; }
.tabel-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 8px; }
table { border-collapse: collapse; width: 100%; font-size: 14px; }
th, td { text-align: left; vertical-align: top; padding: 8px 10px; border-bottom: 1px solid var(--line); }
th { background: var(--chip); font-weight: 600; white-space: nowrap; }
tr:last-child td { border-bottom: 0; }
.rumus { font: 500 15px/1.5 var(--font-mono); background: var(--accent-soft); padding: 10px 14px; border-radius: 8px; overflow-x: auto; white-space: pre-wrap; }
.catatan { font-size: 14px; background: var(--warn-soft); border-left: 3px solid var(--warn); padding: 8px 12px; border-radius: 0 6px 6px 0; max-width: 70ch; }
h3 { font: 600 13px/1 var(--font-mono); letter-spacing: .06em; text-transform: uppercase; color: var(--accent); margin: 6px 0 0; }
.qa-list { display: grid; gap: 8px; }
details.qa { border: 1px solid var(--line); border-radius: 10px; background: var(--bg); }
details.qa[open] { border-color: var(--accent); }
summary { list-style: none; cursor: pointer; padding: 12px 14px; display: grid; grid-template-columns: auto 1fr auto; gap: 10px; align-items: start; }
summary::-webkit-details-marker { display: none; }
.num { font: 500 13px/1.6 var(--font-mono); color: var(--muted); font-variant-numeric: tabular-nums; min-width: 2.4em; }
.q { font-weight: 600; min-width: 0; }
.chev { color: var(--muted); transition: transform .15s; font-size: 14px; line-height: 1.6; }
details[open] .chev { transform: rotate(90deg); }
.ans { padding: 0 14px 14px calc(14px + 2.4em + 10px); display: grid; gap: 8px; min-width: 0; }
.ans p { margin: 0; max-width: 66ch; }
.bukti { border-left: 3px solid var(--accent); background: var(--chip); border-radius: 0 8px 8px 0; padding: 10px 12px; display: grid; gap: 8px; max-width: 72ch; min-width: 0; }
.bukti-judul { font: 600 12px/1.2 var(--font-mono); letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }
.bukti ul { margin: 0; padding: 0; list-style: none; display: grid; gap: 8px; }
.bukti li { display: grid; gap: 2px; min-width: 0; }
.lok { font: 500 12px/1.4 var(--font-mono); color: var(--accent); overflow-wrap: anywhere; }
.bukti q { font-style: italic; overflow-wrap: anywhere; }
.bukti .cat { color: var(--muted); }
.ref { justify-self: start; font: 500 12px/1 var(--font-mono); padding: 6px 8px; border-radius: 6px; background: var(--chip); }
mark { background: var(--warn-soft); color: inherit; border-radius: 2px; }
.empty { color: var(--muted); text-align: center; padding: 24px 0; }
footer { color: var(--muted); font-size: 13px; border-top: 1px solid var(--line); padding-top: 16px; }
footer a { color: var(--accent); }
@media (max-width: 560px) {
  .toolbar { position: static; }
  article.bagian { padding: 16px; }
  .ans { padding-left: 14px; }
}
@media (prefers-reduced-motion: reduce) { .chev { transition: none; } }
</style>
</head>
<body>
<div class="wrap">
  <header>
    <div class="eyebrow">Bahan belajar sidang · SIMKU · naskah v20</div>
    <h1>Panduan Belajar SIMKU</h1>
    <p class="lead">Ringkasan skripsi dari latar belakang sampai kesimpulan, termasuk pengertian istilah seperti UEQ dan ERD, serta ringkasan cara kerja aplikasi web. Setiap bagian ditutup dengan potensi pertanyaan beserta jawaban dan rujukan subbab atau berkasnya. Jawaban di Overview Skripsi disertai bukti berupa kutipan persis dari naskah v20 lengkap dengan subbab, halaman, dan paragraf atau baris tabelnya.</p>
  </header>

  <div class="toolbar">
    <div class="row tabs" role="tablist" aria-label="Pilih ringkasan">
      <button type="button" role="tab" id="tab-skripsi" aria-selected="true" data-tab="skripsi">Overview Skripsi</button>
      <button type="button" role="tab" id="tab-webapp" aria-selected="false" data-tab="webapp">Overview Web App</button>
    </div>
    <div class="row">
      <input type="search" id="cari" placeholder="Cari istilah, misalnya ERD, alpha, 422, baseline" aria-label="Cari di ringkasan">
      <select id="lompat" aria-label="Lompat ke bagian"></select>
    </div>
    <div class="row">
      <button type="button" id="latihan" aria-pressed="false">Mode latihan</button>
      <button type="button" id="buka">Buka semua jawaban</button>
      <button type="button" id="tutup">Tutup semua jawaban</button>
      <span class="count" id="hitung"></span>
    </div>
  </div>

  <main id="daftar" role="tabpanel"></main>
@endverbatim
  <footer>Isi bersandar pada naskah v20 dan kode aplikasi. Nomor halaman bukti mengikuti nomor halaman cetak naskah v20 (sama dengan Daftar Isi); paragraf dihitung dari awal subbab, termasuk baris rumus dan baris “Keterangan:”. Bila naskah direvisi, cocokkan ulang angka dan nomor subbab. Latihan tanya-jawab per topik juga ada di <a href="{{ route('latihan-sidang') }}">halaman latihan sidang</a>.</footer>
</div>
@verbatim
<script>
// Konten Panduan Belajar SIMKU. Setiap bagian: id, judul, ref (rujukan naskah/kode), isi (blok), qa (pertanyaan potensial).
// Blok isi: {p}, {ul}, {ol}, {tabel:{kepala,baris}}, {rumus}, {catatan}.
const SKRIPSI = [
 {
  id: "s-gambaran", judul: "Gambaran umum skripsi", ref: "Halaman judul, Bab I–V",
  isi: [
   {p: "Judul: Rancang Bangun Sistem Monitoring Kualitas Udara Ruangan Berbasis IoT (Program Studi S1 Teknik Informatika, Universitas Riau, 2026). Produk penelitian adalah aplikasi web SIMKU (Sistem Monitoring Kualitas Udara)."},
   {p: "SIMKU menerima nilai ppm CO₂, NH₃, CO, dan H₂ dari perangkat IoT setiap 5 detik, memvalidasi dan menyimpannya, mengklasifikasikan setiap gas menjadi Baik, Sedang, Tidak Sehat, atau Berbahaya, menentukan kategori keseluruhan dari kategori terburuk beserta gas penyebab utamanya, lalu memberi satu saran tindakan preventif sesuai kategori. Semua itu disajikan pada tujuh halaman yang diperbarui otomatis tanpa login."},
   {p: "Penelitian berada di ranah Rekayasa Perangkat Lunak. Perangkat IoT (sensor MQ-135 dan MQ-2, kalibrasi, rumus ppm) dikerjakan rekan satu proyek dan hanya menjadi penyedia data. Ruang uji: Laboratorium Dasar Sistem Kendali (Lab. DSK) Jurusan Teknik Elektro Universitas Riau, dengan satu perangkat berkode AIR-001."},
   {tabel: {kepala: ["Bab", "Isi pokok"], baris: [
     ["I Pendahuluan", "Latar belakang, 3 rumusan masalah, 3 tujuan, 10 batasan, 3 manfaat, sistematika penulisan"],
     ["II Landasan Teori", "11 penelitian terdahulu dan 3 research gap (2.1), kualitas udara, IoT, data indikator gas, aplikasi web, dashboard, teknologi web, klasifikasi ambang (Tabel 2.3), acuan Permenkes dan SNI, rekomendasi preventif, flowchart dan UML, basis data dan ERD, Waterfall, black-box, UEQ (2.2–2.16)"],
     ["III Metodologi", "R&D sampai tahap uji coba, objek dan lokasi, sumber data, teknik pengumpulan data, Waterfall dan 19 kebutuhan, arsitektur 3 lapis, perancangan (flowchart, 10 use case, 3 activity diagram, ERD, wireframe), pengolahan data, aturan rekomendasi, rencana pengujian"],
     ["IV Hasil dan Pembahasan", "Implementasi SIMKU, 29 skenario black-box Valid, pengujian tiga kondisi ruangan (180 data), hasil UEQ 27 responden, pembahasan terhadap tiga tujuan dan batasan"],
     ["V Penutup", "Tiga kesimpulan (satu per tujuan) dan lima saran"]]}},
   {tabel: {kepala: ["Angka kunci", "Nilai"], baris: [
     ["Interval kirim perangkat / polling halaman", "5 detik / 5 detik"],
     ["Batas status Terhubung", "data terakhir ≤ 30 detik"],
     ["Kebutuhan", "13 fungsional (KF), 6 non-fungsional (KNF)"],
     ["Use case", "10 (UC-01 sampai UC-10), 2 aktor"],
     ["Skenario black-box", "29, semuanya Valid; 4 bagian diamati di peramban"],
     ["Pengujian ruangan", "3 skenario × 5 menit, 180 data, selang terlama 7 detik"],
     ["UEQ", "34 jawaban masuk, 27 diolah (minimal 25), 6 skala positif: 2 Excellent, 4 Good"]]}},
   {catatan: "Cara memakai halaman ini: baca penjelasan, lalu aktifkan Mode latihan dan jawab setiap pertanyaan dengan suara keras sebelum membuka jawaban. Jawaban di sini mengikuti bunyi naskah v20; jangan menambah klaim yang tidak tertulis di naskah."}
  ],
  qa: [
   {q: "Jelaskan penelitian Anda dalam satu menit.", a: ["Saya membangun aplikasi web SIMKU untuk memantau kualitas udara ruangan. Perangkat IoT mengirim nilai ppm empat gas setiap 5 detik ke API. Aplikasi memvalidasi data, mengklasifikasikan setiap gas dengan ambang batas Solihat et al. (2026), mengambil kategori terburuk sebagai kategori keseluruhan, menunjukkan gas penyebabnya, dan memberi satu saran tindakan preventif berbasis aturan.", "Hasilnya diuji dengan 29 skenario black-box yang semuanya Valid, tiga kondisi ruangan nyata di Lab. DSK (normal dan berasap sesuai, tertutup sesuai sebagian), dan UEQ terhadap 27 mahasiswa yang menunjukkan keenam skala positif."], ref: "Bab I, Bab IV, Bab V"},
   {q: "Apa kontribusi atau kebaruan penelitian ini?", a: ["Menjawab tiga gap pada subbab 2.1: (1) menampilkan gas penyebab utama dan menerjemahkan kategori menjadi saran tindakan preventif, bukan berhenti pada angka, grafik, atau label; (2) memakai aturan bukan hanya untuk menentukan kategori, tetapi juga untuk memilih saran; (3) menguji respons aplikasi pada kondisi ruangan nyata dan mengevaluasi pengalaman pengguna dengan UEQ.", "Konteksnya ruang belajar mengajar (Lab. DSK), berbeda dengan halte bus atau pabrik pada penelitian terdahulu."], ref: "2.1, Tabel 2.2, 4.5"},
   {q: "Mengapa penelitian ini ranah RPL, padahal judulnya berbasis IoT?", a: ["Yang dikembangkan dan diuji adalah perangkat lunak: analisis kebutuhan, perancangan (UML, ERD, wireframe), implementasi aplikasi web, dan pengujian black-box serta UEQ. Perangkat IoT berada di luar lingkup (batasan 4) dan hanya berperan sebagai data provider. Kata berbasis IoT menunjukkan sumber datanya, bukan bahwa saya merancang perangkat kerasnya."], ref: "1.4 butir 4, 3.2, Tabel 3.1"},
   {q: "Apa itu SIMKU?", a: ["Nama aplikasi web hasil penelitian, singkatan Sistem Monitoring Kualitas Udara. Dibangun dengan Laravel, Livewire, Tailwind CSS, Chart.js, dan MySQL, dibuka lewat peramban, tanpa login."], ref: "4.1"},
   {q: "Siapa pengguna sasaran aplikasi ini?", a: ["Penghuni ruangan, yaitu masyarakat umum seperti mahasiswa dan orang awam usia remaja sampai dewasa. Karena itu tampilan memakai bahasa Indonesia sehari-hari dan penjelasan teknis dikumpulkan di halaman Panduan Sistem. Responden evaluasinya mahasiswa Teknik Elektro yang belajar di Lab. DSK."], ref: "3.8, KNF-04, 1.4 butir 7"},
   {q: "Apa hasil akhir penelitian dalam satu kalimat per tujuan?", a: ["Tujuan 1: aplikasi berjalan real-time dan menerima 180 data dalam 15 menit di Lab. DSK. Tujuan 2: empat aturan rekomendasi menghasilkan tingkat dan teks yang tepat serta mengikuti kategori data terbaru. Tujuan 3: 29 skenario black-box Valid, dua dari tiga skenario ruangan sesuai dan satu sesuai sebagian, UEQ positif di keenam skala dengan catatan alpha rendah."], ref: "5.1"},
   {q: "Apa yang tidak dilakukan penelitian ini?", a: ["Tidak merancang perangkat keras, tidak mengalibrasi sensor, tidak mengukur PM2.5, PM10, atau VOC, tidak menganalisis tren atau memprediksi, tidak memberi diagnosis atau saran medis, tidak memakai baku mutu resmi sebagai ambang kategori, dan tidak memiliki login atau panel admin."], ref: "1.4, Tabel 3.1"}
  ]
 },
 {
  id: "s-latar", judul: "Bab I: latar belakang masalah", ref: "1.1",
  isi: [
   {p: "Alur argumen latar belakang: (1) kualitas udara dalam ruangan penting bagi kesehatan karena sebagian besar waktu dihabiskan di dalam ruangan; polutan seperti asap, gas mudah terbakar, dan amonia dapat mengganggu pernapasan (Fikri et al., 2025). (2) WHO menyatakan paparan polusi udara terutama lewat saluran pernapasan dan berkontribusi pada jutaan kematian prematur. (3) Tahu udara memburuk saja belum cukup bagi pengguna awam; perlu saran tindakan sederhana, sehingga dipilih rekomendasi berbasis aturan yang tidak bersifat medis."},
   {p: "(4) Pemantauan manual tidak berkelanjutan, padahal perubahan udara bisa bertahap atau tiba-tiba. (5) IoT memungkinkan sensor mengirim data secara real-time ke server dan dashboard web (Khoeriah Utami et al., 2025). (6) Di bidang RPL, aplikasi web berperan menerima, mengolah, menyimpan, dan menyajikan data dengan arsitektur yang baik (Sung & Hsiao, 2021), dan dashboard memudahkan pemahaman (Fikri et al., 2025)."},
   {p: "(7) Analisis tren tidak diperlukan: AQI milik EPA menentukan status dan anjuran berdasarkan konsentrasi terkini (NowCast), bukan peramalan, karena risiko paparan ditentukan besarnya konsentrasi saat itu. (8) Empat gas dipilih sesuai kesehatan dan kondisi Lab. DSK (lihat bagian khusus pemilihan gas). (9) Celah dari Fikri et al. (2025): pengujiannya fokus pada akurasi sensor dan transmisi, belum pada fungsionalitas di beberapa kondisi ruangan nyata, dan parameternya berorientasi udara ambien (CO, NO₂, O₃, PM2.5)."},
   {catatan: "Kalimat penutup 1.1 menegaskan batas: penelitian tidak membahas perangkat keras IoT dan tidak mengukur PM2.5, PM10, atau VOC dengan alat standar laboratorium; nilai ppm dipakai sebagai indikator perubahan kualitas udara."}
  ],
  qa: [
   {q: "Apa masalah utama yang ingin diselesaikan?", a: ["Data sensor kualitas udara umumnya hanya disajikan sebagai angka ppm dan grafik. Pengguna awam sulit menilai apakah angka itu buruk, gas mana penyebabnya, dan apa yang perlu dilakukan. Pemantauan manual juga tidak berkelanjutan. SIMKU menjawabnya dengan pemantauan real-time, kategori yang mudah dibaca, gas penyebab utama, dan saran tindakan preventif."], ref: "1.1"},
   {q: "Mengapa kualitas udara dalam ruangan penting diteliti?", a: ["Sebagian besar aktivitas seperti belajar dan bekerja dilakukan di dalam ruangan. Polutan dari asap, bahan pembersih, ventilasi buruk, dan pembakaran dapat mengganggu pernapasan, dan WHO menyebut polusi udara berkontribusi pada jutaan kematian prematur. Polutan ini sering tidak terdeteksi indera, sehingga perlu pemantauan terukur."], ref: "1.1, 2.2"},
   {q: "Mengapa tidak cukup hanya menampilkan kategori? Mengapa perlu rekomendasi?", a: ["Mengetahui udara memburuk belum tentu membuat pengguna awam tahu tindakan apa yang harus diambil. Saran sederhana seperti membuka ventilasi atau mengurangi sumber polutan membantu pengguna segera mengambil langkah preventif."], ref: "1.1 paragraf 3"},
   {q: "Mengapa sistem tidak menganalisis tren atau memprediksi?", a: ["Karena status dan anjuran cukup ditentukan dari konsentrasi terkini. Prinsip ini sejalan dengan AQI EPA yang memakai data terkini (NowCast) untuk status dan anjuran, bukan peramalan, sebab risiko paparan ditentukan besarnya konsentrasi saat itu, bukan arah perubahannya. Selain itu prediksi berada di luar lingkup (batasan 8) agar fokus pada RPL.", "Grafik dan riwayat tetap ada, tetapi hanya ditampilkan, tidak dianalisis."], ref: "1.1 paragraf 7, 1.4 butir 8"},
   {q: "Di proposal ada prediksi kualitas udara. Mengapa sekarang tidak ada?", a: ["Prediksi dan analisis tren dikeluarkan dari lingkup sesuai masukan seminar proposal agar penelitian fokus pada RPL dan tidak mengklaim lebih dari yang dapat dibuktikan. Dasarnya juga prinsip NowCast pada AQI: kondisi terkini sudah cukup untuk kategori dan saran."], ref: "1.1, 1.4 butir 8, 3.10.1"},
   {q: "Apa kekurangan penelitian Fikri et al. (2025) yang Anda lengkapi?", a: ["Fikri et al. memakai logika fuzzy untuk AQI dari CO, NO₂, O₃, dan PM2.5 dengan dashboard dan notifikasi WhatsApp. Pengujiannya fokus pada akurasi sensor, pengolahan data, dan keandalan transmisi, belum pengujian fungsional pada beberapa kondisi ruangan nyata. Parameternya juga berorientasi udara ambien. Penelitian ini memakai gas yang relevan dengan sumber di dalam ruangan dan menguji aplikasi secara black-box pada tiga kondisi di satu ruangan."], ref: "1.1 paragraf 9"},
   {q: "Mengapa memakai pendekatan rule-based untuk rekomendasi?", a: ["Sederhana untuk memetakan kategori ke saran umum dan preventif, tanpa analisis kompleks dan tanpa klaim medis atau diagnostik. Setiap keputusan bisa ditelusuri ke aturannya, sehingga transparan dan mudah diuji."], ref: "1.1 paragraf 3, 3.10.4"},
   {q: "Apa peran RPL dalam sistem monitoring IoT menurut latar belakang Anda?", a: ["Aplikasi web menjadi media pengolahan, penyimpanan, dan penyajian data sensor. Arsitektur perangkat lunak yang baik membuat data dapat diterima, diolah, disimpan, dan ditampilkan secara terstruktur (Sung & Hsiao, 2021), dan dashboard membuat kondisi mudah dipahami (Fikri et al., 2025)."], ref: "1.1 paragraf 6"}
  ]
 },
 {
  id: "s-gas", judul: "Pemilihan empat gas dan sensor", ref: "1.1, 2.2, 2.5, 3.2, 3.3",
  isi: [
   {p: "Urutan alasan yang ditegaskan naskah: gas dipilih karena kaitannya dengan kesehatan dan dengan sumber pencemar di Lab. DSK; kemampuan sensor menyesuaikan, bukan alasan utama."},
   {tabel: {kepala: ["Gas", "Kaitan dengan Lab. DSK", "Kaitan kesehatan dan rujukan", "Sensor"], baris: [
     ["CO₂", "Ruangan kadang terisi penuh mahasiswa dan belum memiliki AC, pertukaran udara bergantung pintu dan jendela", "Dihasilkan pernapasan; indikator kecukupan ventilasi (Persily & de Jonge, 2017); parameter baku mutu udara dalam ruang Permenkes 2/2023", "MQ-135"],
     ["NH₃", "Lantai yang dimasuki alas kaki dibersihkan dengan bahan pembersih", "Ada di sebagian bahan pembersih; iritan kulit, mata, tenggorokan, paru-paru pada kadar tinggi (ATSDR, 2011); Permenkes: udara bebas bau amoniak", "MQ-135"],
     ["CO", "Praktikum yang menimbulkan asap, misalnya menyolder", "Dari pembakaran tidak sempurna, tidak berwarna dan tidak berbau, berbahaya pada kadar tinggi (EPA, 2026b); parameter baku mutu Permenkes", "MQ-2"],
     ["H₂", "Asap atau gas mudah terbakar", "Gas mudah terbakar; dipakai sebagai indikator asap atau gas mudah terbakar, bukan ukuran polutan beracun (lembar data MQ-2)", "MQ-2"]]}},
   {p: "Alasan konfigurasi sensor dari sisi aplikasi (3.3): (1) konfigurasi dan rumus konversinya sama dengan Solihat et al. (2026), sehingga ambang Tabel 2.3 berlaku pada data yang sejenis; (2) sensor semikonduktor murah untuk gas dan asap yang umum dipakai pada penelitian sejenis (Fajar B et al., 2023; Wibowo et al., 2024); (3) responsnya terhadap asap, gas mudah terbakar, dan amonia sesuai kondisi Lab. DSK dan persyaratan Permenkes 2/2023 (terhindar dari asap dan bau amoniak)."},
   {p: "Yang tidak dipantau: debu yang terbawa alas kaki, PM2.5, PM10, VOC, suhu, dan kelembapan, karena perangkat hanya memiliki dua sensor gas. Pemilihan dan kalibrasi sensor dikerjakan rekan satu proyek."}
  ],
  qa: [
   {q: "Mengapa empat gas itu yang dipilih? Apa alasan akademisnya?", a: ["Karena kaitannya dengan kesehatan dan dengan sumber pencemar yang mungkin muncul di Lab. DSK. CO₂ dari pernapasan penghuni dan dipakai lama sebagai indikator ventilasi (Persily & de Jonge, 2017), relevan karena ruangan kadang penuh dan belum ber-AC. NH₃ dari bahan pembersih (ATSDR, 2011). CO dari pembakaran tidak sempurna (EPA, 2026b) dan H₂ sebagai indikator gas mudah terbakar dan asap, relevan untuk praktikum seperti menyolder.", "Keterkaitan ini sejalan dengan Permenkes 2/2023: CO dan CO₂ parameter baku mutu udara dalam ruang, dan udara disyaratkan terhindar dari asap dan bau amoniak. Bahwa keempatnya bisa dibaca MQ-135 dan MQ-2 adalah kesesuaian perangkat, bukan alasan utama."], ref: "1.1 paragraf 8, 2.2, 3.3"},
   {q: "Bukankah Anda memilih gas karena sensornya sudah ada?", a: ["Naskah menegaskan sebaliknya: gas dipilih dari kebutuhan pemantauan (kesehatan dan sumber pencemar di ruangan), lalu perangkat dengan MQ-135 dan MQ-2 sesuai dengan kebutuhan itu. Kemampuan perangkat bukan alasan utama pemilihan gas."], ref: "1.1 paragraf 8"},
   {q: "Mengapa H₂ dipantau? Hidrogen kan bukan polutan beracun.", a: ["Benar, H₂ tidak diperlakukan sebagai polutan beracun. H₂ dibaca oleh MQ-2 yang dirancang untuk gas mudah terbakar dan asap, sehingga nilainya dipakai sebagai indikator kemunculan asap atau gas mudah terbakar di ruangan, misalnya saat praktikum."], ref: "2.2, 1.1"},
   {q: "Apa hubungan CO₂ dengan ventilasi?", a: ["CO₂ dihasilkan penghuni lewat pernapasan, sehingga konsentrasinya naik bila penghuni bertambah dan pertukaran udara berkurang. Lajunya dipengaruhi jumlah penghuni, aktivitas, volume ruangan, dan laju ventilasi (Persily & de Jonge, 2017). Karena itu CO₂ lama dipakai untuk menilai kecukupan ventilasi."], ref: "2.2, 4.3"},
   {q: "Sensor mana membaca gas apa?", a: ["MQ-135 untuk CO₂ dan NH₃, MQ-2 untuk CO dan H₂, mengikuti konfigurasi Solihat et al. (2026)."], ref: "2.5, 3.3"},
   {q: "Mengapa tidak memantau debu, PM2.5, suhu, dan kelembapan?", a: ["Perangkat hanya memiliki sensor gas MQ-135 dan MQ-2, dan pengukuran partikulat berada di luar lingkup (batasan 5). Penambahan suhu, kelembapan, atau PM2.5 dengan ambang dari rujukan resmi menjadi saran 4."], ref: "1.4 butir 5, 3.3, 5.2 butir 4"},
   {q: "Mengapa memakai MQ-135 dan MQ-2, bukan sensor yang lebih akurat seperti NDIR untuk CO₂?", a: ["Pemilihan sensor adalah bagian penelitian IoT rekan, di luar lingkup saya. Dari sisi aplikasi, konfigurasi ini dipakai karena sama dengan Solihat et al. (2026) sehingga ambangnya berlaku, murah dan umum dipakai, serta responsif terhadap asap, gas mudah terbakar, dan amonia sesuai kondisi Lab. DSK. Konsekuensinya diakui: nilainya indikator relatif, bukan konsentrasi absolut, dan kalibrasi terhadap alat acuan menjadi saran 1."], ref: "3.3, 1.4 butir 4, 5.2 butir 1"},
   {q: "Apakah gas yang dipantau relevan dengan regulasi Indonesia?", a: ["Ya. Permenkes 2/2023 memuat baku mutu udara dalam ruang untuk CO dan CO₂, serta persyaratan udara terhindar dari paparan asap dan tidak berbau tidak sedap terutama dari H₂S dan amoniak. Jadi CO₂, CO, NH₃, dan asap (yang ditandai CO dan H₂) memang aspek kesehatan udara dalam ruang."], ref: "1.1, 2.2, 2.10"}
  ]
 },
 {
  id: "s-rumusan", judul: "Bab I: rumusan, tujuan, batasan, manfaat", ref: "1.2–1.6",
  isi: [
   {tabel: {kepala: ["No", "Rumusan masalah", "Tujuan", "Dijawab di"], baris: [
     ["1", "Bagaimana merancang dan membangun sistem berbasis IoT untuk memantau kualitas udara ruangan secara real-time?", "Merancang dan membangun sistem berbasis IoT untuk memantau kualitas udara ruangan secara real-time", "4.1, 4.2, 4.3; kesimpulan 1"],
     ["2", "Bagaimana merancang sistem rekomendasi berbasis aturan yang memberi saran tindakan preventif sederhana berdasarkan kondisi terkini?", "Merancang sistem rekomendasi berbasis aturan yang memberi saran preventif sederhana sesuai kondisi terkini", "3.10, Tabel 4.5, 4.3; kesimpulan 2"],
     ["3", "Bagaimana menguji fungsionalitas sistem pada beberapa skenario kondisi ruangan serta mengevaluasi pengalaman pengguna?", "Melakukan pengujian black-box pada beberapa skenario kondisi di satu ruangan uji serta mengukur pengalaman pengguna dengan UEQ", "4.2, 4.3, 4.4; kesimpulan 3"]]}},
   {ol: [
     "Sensor sumber data: MQ-135 dan MQ-2.",
     "Parameter adalah indikator perubahan kondisi udara dari sensor perangkat IoT.",
     "Parameter dibatasi CO₂, NH₃, CO, dan H₂.",
     "Tidak membahas perangkat keras IoT; kalibrasi, akurasi ppm, dan rumus konversi tanggung jawab penelitian IoT rekan; aplikasi hanya memvalidasi format data.",
     "Tidak mengukur PM2.5, PM10, atau VOC secara terkalibrasi laboratorium.",
     "Pengujian di satu ruangan (Lab. DSK) dengan tiga skenario: normal, tertutup, berasap.",
     "Responden UEQ: mahasiswa Jurusan Teknik Elektro UNRI yang belajar di Lab. DSK.",
     "Data real-time interval 5–10 detik; grafik dan riwayat hanya ditampilkan; tanpa tren dan prediksi.",
     "Satu rujukan ambang (Solihat et al., 2026), bukan baku mutu resmi; ppm adalah indikator relatif terhadap kondisi saat perangkat dinyalakan.",
     "Tanpa login dan tanpa panel administrator; aktor hanya Pengguna dan Perangkat IoT."]},
   {p: "Manfaat: (1) membantu memantau kualitas udara ruangan secara real-time; (2) memberi informasi yang lebih bermakna berupa kategori dan saran tindakan preventif; (3) menjadi referensi pengembangan sistem monitoring IoT yang terintegrasi dengan pengolahan dan penyajian data di bidang RPL."}
  ],
  qa: [
   {q: "Sebutkan rumusan masalah Anda dan di mana masing-masing dijawab.", a: ["Tiga rumusan: membangun sistem pemantauan real-time (dijawab 4.1–4.3 dan kesimpulan 1), merancang rekomendasi berbasis aturan (3.10, Tabel 4.5, dan kesimpulan 2), serta menguji fungsionalitas pada beberapa kondisi ruangan dan mengevaluasi pengalaman pengguna (4.2–4.4 dan kesimpulan 3)."], ref: "1.2, 1.3, 5.1"},
   {q: "Rumusan 1 menyebut sistem berbasis IoT. Apakah Anda membangun perangkat IoT-nya?", a: ["Tidak. Sistem yang dimaksud adalah sistem monitoring yang memanfaatkan data perangkat IoT; yang saya rancang dan bangun adalah aplikasi webnya. Batasan 4 menyatakan perangkat keras IoT tidak dibahas, dan perangkat berperan sebagai penyedia data."], ref: "1.2, 1.4 butir 4, 3.2"},
   {q: "Apa yang dimaksud real-time di penelitian Anda?", a: ["Data dikirim perangkat setiap 5 detik dan halaman pemantauan diperbarui otomatis setiap 5 detik tanpa memuat ulang (KNF-02). Ini real-time dalam arti pemantauan berkala yang mengikuti data terbaru, bukan sistem kendali hard real-time. Pada pengujian, Beranda berubah sekitar 2,4 detik setelah data baru dikirim."], ref: "1.4 butir 8, KNF-02, 4.2.1"},
   {q: "Batasan menyebut interval 5–10 detik, tetapi perangkat mengirim 5 detik. Mana yang benar?", a: ["Rentang 5–10 detik adalah batasan umum yang diterima sistem, sedangkan perangkat uji mengirim setiap 5 detik, dan polling halaman disamakan dengan interval kirim perangkat uji. Pada pengujian ruangan, rata-rata 5 detik dengan selang terlama 7 detik, masih dalam rentang tersebut."], ref: "1.4 butir 8, KNF-02, 4.3"},
   {q: "Mengapa hanya satu ruangan?", a: ["Ruang lingkup sengaja dibatasi pada satu ruangan uji dengan satu perangkat karena tujuannya memeriksa apakah aplikasi merespons perubahan kondisi dengan kategori dan rekomendasi yang tepat. Konsekuensinya hasil belum dapat digeneralisasi ke ruangan lain, dan pengujian beberapa ruangan menjadi saran 2."], ref: "1.4 butir 6, 4.5, 5.2 butir 2"},
   {q: "Mengapa tanpa login dan tanpa admin?", a: ["Informasi kualitas udara ditujukan bagi semua penghuni ruangan, sehingga cukup dibuka lewat peramban (KNF-01). Aktornya hanya Pengguna dan Perangkat IoT. Ambang dan teks rekomendasi diubah lewat berkas konfigurasi (KNF-05), bukan lewat panel admin."], ref: "1.4 butir 10, KNF-01, KNF-05"},
   {q: "Apa manfaat penelitian bagi bidang RPL?", a: ["Menjadi contoh rancangan sistem monitoring IoT yang lengkap dari sisi perangkat lunak: kebutuhan yang dapat ditelusuri ke use case dan skenario uji, pemisahan lapisan arsitektur, aturan klasifikasi dan rekomendasi yang dapat dikonfigurasi, serta pengujian black-box dan UEQ."], ref: "1.5 butir 3"},
   {q: "Apakah tujuan ketiga terlalu luas, karena menggabungkan black-box dan UEQ?", a: ["Keduanya adalah bagian evaluasi produk: black-box menilai kesesuaian fungsi dengan kebutuhan, UEQ menilai pengalaman pengguna. Dalam kerangka R&D, tahap pengujian sekaligus menjadi validasi produk, sehingga keduanya dijadikan satu tujuan pengujian."], ref: "1.3, 3.1"}
  ]
 },
 {
  id: "s-terdahulu", judul: "Bab II: penelitian terdahulu dan research gap", ref: "2.1, Tabel 2.1, Tabel 2.2",
  isi: [
   {p: "Sebelas penelitian dirangkum pada Tabel 2.1 (peneliti, tahun, judul, metode, hasil) dan dibandingkan pada Tabel 2.2 (fokus dan metode, kelebihan, kekurangan, kaitan dengan penelitian ini). Lestari et al. (2025) juga dibahas dalam teks sebagai pembanding peringatan lewat aplikasi seluler, alarm, dan lampu indikator."},
   {tabel: {kepala: ["No", "Peneliti", "Inti", "Kaitan"], baris: [
     ["1", "Fikri et al. (2025)", "Monitoring gas dan debu, grafik web", "Acuan alur kirim dan sajian real-time; belum ada saran tindakan"],
     ["2", "Khoeriah Utami et al. (2025)", "IoT + web, grafik historis", "Acuan penyimpanan dan halaman Riwayat; belum ada kategori"],
     ["3", "Rivangga et al. (2024)", "Prediksi dari data historis (cloud)", "Pembanding; penelitian ini tidak memprediksi"],
     ["4", "Sung dan Hsiao (2021)", "IAQ berbasis arsitektur IoT, dashboard", "Acuan dashboard dan indikator visual"],
     ["5", "Candra dan Hazimah (2026)", "IAQ real-time", "Acuan sajian real-time; penelitian ini menambah kategori per gas, penyebab, saran"],
     ["6", "Wahyudi et al. (2025)", "Suhu, kelembapan, gas", "Arsitektur sensor–server–basis data–aplikasi sejalan"],
     ["7", "Kamran et al. (2024)", "CO, CO₂, suhu, kelembapan", "Dua dari empat gas sama"],
     ["8", "Rohim dan Saputro (2025)", "Dashboard web di pabrik sawit", "Acuan dashboard; konteks berbeda (industri)"],
     ["9", "Haryanto et al. (2024)", "Rule-based untuk kategori", "Acuan teknik klasifikasi berbasis aturan"],
     ["10", "Prajapati et al. (2023)", "Polusi udara multi sensor", "Mendukung IoT sebagai sumber data"],
     ["11", "Wibowo et al. (2024)", "MQ-135 dan MQ-2 di halte bus", "Acuan MQ sebagai indikator relatif"]]}},
   {p: "Pengelompokan rujukan: nomor 1, 2, 4–8, dan 10 menjadi acuan alur pengiriman, penyimpanan, dan penyajian data real-time; Wibowo et al. acuan sensor; Haryanto et al. acuan teknik aturan dengan ambang dari Solihat et al. (2026); Rivangga et al. pembanding."},
   {ol: [
     "Gap 1: penelitian terdahulu menyajikan nilai, grafik, atau label kategori, belum menunjukkan gas penyebab dan belum menerjemahkannya menjadi saran tindakan preventif.",
     "Gap 2: aturan (Haryanto et al., 2024) dipakai untuk menentukan kategori, belum untuk memilih saran tindakan.",
     "Gap 3: pengujian menilai pembacaan sensor dan perangkat, belum respons aplikasi pada beberapa kondisi ruangan nyata dan belum ada evaluasi pengalaman pengguna."]}
  ],
  qa: [
   {q: "Apa research gap penelitian Anda?", a: ["Tiga celah yang dirumuskan dari Tabel 2.2. Pertama, penelitian terdahulu berhenti pada nilai sensor, grafik, atau label kategori, belum menunjukkan gas penyebab dan belum memberi saran tindakan preventif. Kedua, aturan dipakai untuk menentukan kategori (Haryanto et al., 2024), belum untuk memilih saran. Ketiga, pengujian lebih banyak menilai sensor dan perangkat, belum respons aplikasi pada beberapa kondisi ruangan nyata, dan belum ada evaluasi pengalaman pengguna. Penelitian ini mengisi ketiganya di ruang belajar mengajar Lab. DSK."], ref: "2.1 paragraf gap, Tabel 2.2"},
   {q: "Bagaimana Anda memilih penelitian terdahulu?", a: ["Berdasarkan kaitannya dengan metode dan teknik penelitian ini: arsitektur monitoring IoT dan web, pemakaian MQ-135 dan MQ-2 sebagai indikator relatif, klasifikasi berbasis aturan, dan prediksi sebagai pembanding arah yang tidak ditempuh."], ref: "2.1 paragraf sintesis"},
   {q: "Apa beda Anda dengan Haryanto et al. (2024)?", a: ["Haryanto memakai rule-based untuk menentukan kategori kualitas udara. Saya memakai aturan yang sifatnya sama untuk dua keperluan: kategori setiap gas dengan ambang Solihat et al. (2026), lalu pemilihan saran tindakan untuk setiap kategori. Saya juga menampilkan gas penyebab utama."], ref: "2.1, Tabel 2.2 baris 9"},
   {q: "Apa beda Anda dengan Wibowo et al. (2024) yang sensornya sama?", a: ["Wibowo memakai MQ-135 dan MQ-2 di halte bus dan berfokus pada monitoring serta visualisasi, dengan keterbatasan akurasi absolut. Saya memakai sensor yang sama sebagai indikator relatif, tetapi menambahkan klasifikasi per gas, kategori keseluruhan, penyebab utama, dan saran tindakan berbasis aturan, di ruang belajar."], ref: "2.1, Tabel 2.2 baris 11"},
   {q: "Apa beda Anda dengan Solihat et al. (2026)?", a: ["Solihat et al. mengklasifikasikan data MQ-135 dan MQ-2 ke dalam kategori dan menampilkannya di web; ambang mereka saya pakai. Informasi di sana berhenti pada nilai ppm dan label kategori. Saya menambahkan gas penyebab utama, saran tindakan preventif, pengujian fungsional pada kondisi ruangan nyata, dan evaluasi UEQ."], ref: "2.1 paragraf penutup, 2.10"},
   {q: "Mengapa Rivangga et al. (2024) dicantumkan padahal arahnya prediksi?", a: ["Sebagai pembanding: penelitian itu memanfaatkan data historis untuk prediksi, sedangkan penelitian ini sengaja tidak memprediksi dan hanya menyajikan kondisi terkini. Pembanding ini mempertegas batas lingkup."], ref: "2.1, Tabel 2.2 baris 3"},
   {q: "Apa beda Anda dengan Lestari et al. (2025)?", a: ["Lestari et al. memberi peringatan lewat notifikasi aplikasi seluler, alarm, dan lampu indikator. Penelitian ini menyampaikan kondisi lewat aplikasi web dalam bentuk kategori dan saran tindakan yang dapat dibaca pengguna awam. Notifikasi menjadi saran 3 untuk pengembangan berikutnya."], ref: "2.1, 5.2 butir 3"},
   {q: "Penelitian terdahulu mana yang paling dekat dengan Anda?", a: ["Dari sisi teknik, Haryanto et al. (2024) karena sama-sama berbasis aturan; dari sisi data, Solihat et al. (2026) dan Wibowo et al. (2024) karena sensornya sama; dari sisi konteks, Sung dan Hsiao (2021) serta Candra dan Hazimah (2026) karena sama-sama kualitas udara dalam ruangan."], ref: "Tabel 2.2"},
   {q: "Bisakah semua pustaka ditunjukkan sumbernya?", a: ["Bisa. Setiap entri daftar pustaka punya DOI atau URL; daftar buktinya ada di docs/naskah/terbaru/daftar-pustaka-bukti.md dan berkas impor Mendeley. Buku cetak dibuktikan dengan data katalog berisi ISBN."], ref: "Daftar Pustaka"}
  ]
 },
 {
  id: "s-konsep", judul: "Bab II: kualitas udara, IoT, aplikasi web, dashboard", ref: "2.2–2.4, 2.6, 2.7",
  isi: [
   {p: "Kualitas udara dalam ruangan (Indoor Air Quality, IAQ) adalah kondisi udara di ruang tertutup yang memengaruhi kesehatan, kenyamanan, dan produktivitas penghuni. Faktornya antara lain CO, CO₂, partikel halus (PM2.5, PM10), VOC, suhu, dan kelembapan. Polutan dalam ruangan sering tidak terdeteksi indera, sehingga perlu pemantauan terukur (Nazli et al., 2024, kajian bibliometrik literatur IAQ 2018–2023)."},
   {p: "Internet of Things (IoT) menghubungkan objek fisik seperti sensor dan mikrokontroler ke jaringan agar dapat mengumpulkan, mengirim, dan memproses data secara otomatis. Atzori et al. (2010): arsitekturnya terdiri atas penginderaan, komunikasi jaringan, dan pemrosesan data; sensor mengubah kondisi fisik menjadi data numerik. Ullo dan Sinha (2020): komponen utama pemantauan lingkungan adalah sensor, jaringan komunikasi, dan sistem pengolahan data."},
   {p: "Sistem monitoring kualitas udara berbasis IoT terdiri atas sensor, mikrokontroler, modul komunikasi, server dengan basis data, dan aplikasi pengguna (Anist et al., 2025). Data yang dikirim terus-menerus dapat disimpan sebagai data historis dan ditampilkan sebagai riwayat (Falahuddin et al., 2025)."},
   {p: "Aplikasi berbasis web dijalankan di server dan dibuka lewat peramban tanpa instalasi. Dalam sistem IoT, aplikasi web punya tiga fungsi: visualisasi data sensor, penyimpanan data, dan antarmuka pemantauan real-time. Dashboard adalah tampilan visual satu layar berisi grafik, indikator, dan tabel agar kondisi cepat dipahami (Hariyanti et al., 2011; Adisti & Nugraha, 2025)."},
   {p: "Posisi penelitian: IoT dipakai sebagai sumber data, sedangkan aplikasi web melakukan pengolahan, pengategorian, dan penyajian rekomendasi dalam bentuk dashboard."}
  ],
  qa: [
   {q: "Apa definisi IoT yang Anda pakai?", a: ["Konsep yang memungkinkan objek fisik seperti sensor, mikrokontroler, dan sistem tertanam terhubung ke jaringan sehingga dapat mengumpulkan, mengirim, dan memproses data secara otomatis tanpa interaksi manusia langsung. Atzori et al. (2010) menjelaskan arsitekturnya terdiri atas penginderaan, komunikasi jaringan, dan pemrosesan data."], ref: "2.3"},
   {q: "Di mana posisi aplikasi Anda dalam arsitektur IoT?", a: ["Di bagian pemrosesan dan penyajian. Sensor dan mikrokontroler (perangkat rekan) berada di lapisan penginderaan dan komunikasi; aplikasi saya menerima data lewat jaringan, mengolah, menyimpan, dan menyajikannya. Di Bab III ini menjadi Processing Layer dan Presentation Layer."], ref: "2.3, 3.6"},
   {q: "Apa itu IAQ dan parameternya?", a: ["Indoor Air Quality, kondisi kualitas udara di ruang tertutup yang memengaruhi kesehatan, kenyamanan, dan produktivitas. Parameternya antara lain CO, CO₂, PM2.5, PM10, VOC, suhu, dan kelembapan. Penelitian ini hanya memantau empat indikator gas dari sensor MQ, tidak seluruh parameter IAQ secara terkalibrasi."], ref: "2.2, 2.6 paragraf akhir"},
   {q: "Apa tiga fungsi aplikasi web dalam sistem IoT menurut Anda?", a: ["Media visualisasi data sensor, sarana penyimpanan data, dan antarmuka pengguna untuk memantau kondisi secara real-time. Di SIMKU ditambah fungsi pengolahan menjadi kategori dan rekomendasi."], ref: "2.6"},
   {q: "Apa itu dashboard dan apa isinya di SIMKU?", a: ["Tampilan visual satu layar yang merangkum informasi penting agar cepat dipahami (Hariyanti et al., 2011). Di SIMKU, Beranda berisi kartu kategori keseluruhan dan penyebab utama, kartu rekomendasi, empat kartu gas dengan nilai ppm, kategori, dan rentang ambang, serta legenda kategori; grafik ada di Detail Ruangan dan tabel di Riwayat."], ref: "2.7, 4.1.3"},
   {q: "Mengapa berbasis web, bukan aplikasi Android?", a: ["Aplikasi web dibuka lewat peramban tanpa instalasi, dapat diakses dari komputer maupun ponsel dengan tampilan responsif (KNF-01), dan dapat diakses banyak pengguna sekaligus. Ini sesuai pengguna sasaran, yaitu penghuni ruangan umum."], ref: "2.6, KNF-01"},
   {q: "Apa manfaat data historis dalam sistem Anda?", a: ["Data yang tersimpan ditampilkan di halaman Riwayat dengan filter dan unduhan CSV, dipakai grafik 1 jam, 24 jam, dan 7 hari, serta menjadi log sistem (audit trail). Data historis tidak dianalisis untuk tren atau prediksi."], ref: "2.4, Tabel 3.2, 1.4 butir 8"}
  ]
 },
 {
  id: "s-indikator", judul: "Bab II: data indikator gas, baseline, cross-sensitivity", ref: "2.5, 2.9",
  isi: [
   {p: "Data yang diolah aplikasi berasal dari perangkat IoT rekan satu proyek: MQ-135 untuk CO₂ dan NH₃, MQ-2 untuk CO dan H₂, mengikuti Solihat et al. (2026). Keduanya sensor gas semikonduktor berbiaya rendah untuk gas dan asap (lembar data Winsen, 2015a, 2015b)."},
   {p: "Nilai yang diterima adalah ppm yang sudah dihitung di perangkat, relatif terhadap kondisi udara saat perangkat dinyalakan (baseline). Akibatnya aplikasi memperlakukan nilai ppm sebagai indikator relatif terhadap kondisi awal, bukan konsentrasi absolut hasil alat ukur terkalibrasi. Aplikasi menerimanya apa adanya tanpa konversi (3.1)."},
   {p: "Cross-sensitivity: sensor MQ tidak selektif terhadap satu jenis gas, sehingga satu sensor merespons beberapa gas sekaligus. Label CO₂, NH₃, CO, atau H₂ dibaca sebagai indikator perubahan kondisi udara di sekitar sensor."},
   {p: "Karena itu kategori pada SIMKU tidak dinyatakan sebagai AQI, ISPU, atau standar WHO; kategori menunjukkan perubahan kondisi udara relatif terhadap kondisi awal ruangan, bukan tingkat bahaya menurut standar kesehatan (2.9, 2.10)."},
   {catatan: "Ini poin yang paling sering diserang penguji. Jawaban intinya selalu sama: aplikasi tidak mengklaim akurasi konsentrasi; yang dinilai adalah apakah data diterima, diklasifikasikan sesuai ambang, dan diberi saran sesuai aturan."}
  ],
  qa: [
   {q: "Apa itu baseline dan mengapa penting?", a: ["Baseline adalah nilai acuan pembacaan sensor yang diukur perangkat saat dinyalakan. Nilai ppm dihitung relatif terhadap baseline, sehingga 0 ppm berarti tidak ada kenaikan dibanding kondisi awal. Karena itu pada pengujian ruangan perangkat dinyalakan pada kondisi normal dan tidak dinyalakan ulang di antara skenario, agar semua skenario memakai acuan yang sama."], ref: "2.5, 3.12.5, 4.3"},
   {q: "Kalau perangkat dinyalakan di ruangan yang sudah berasap, bagaimana?", a: ["Baseline akan terukur pada kondisi berasap, sehingga nilai ppm berikutnya relatif terhadap kondisi itu dan bisa tampak rendah. Itulah sebabnya prosedur pengujian mensyaratkan perangkat dinyalakan pada kondisi ruangan normal dengan ventilasi biasa, dan bila terlanjur dinyalakan ulang, pengujian diulang dari skenario pertama. Ini juga alasan nilai ppm disebut indikator relatif dan kalibrasi menjadi saran 1."], ref: "2.5, 4.3, 5.2 butir 1"},
   {q: "Apa itu cross-sensitivity? Beri bukti dari data Anda.", a: ["Sifat sensor MQ yang merespons beberapa gas sekaligus. Buktinya pada skenario berasap: satu sumber aerosol membuat keempat label naik bersamaan, CO₂ sampai 223,88 ppm dan NH₃ 179,10 ppm dari MQ-135, serta CO 115,48 ppm dan H₂ 69,29 ppm dari MQ-2. Pada ruangan tertutup, NH₃ dari MQ-135 juga ikut naik sampai 11,13 ppm saat CO₂ melonjak."], ref: "2.5, 4.3"},
   {q: "Seberapa akurat nilai ppm di aplikasi Anda?", a: ["Aplikasi tidak mengklaim akurasi konsentrasi. Nilai ppm adalah indikator relatif terhadap baseline dari sensor yang tidak selektif, bukan hasil alat ukur terkalibrasi. Kalibrasi, akurasi, dan rumus konversi adalah tanggung jawab penelitian IoT rekan (batasan 4); aplikasi hanya memvalidasi format data."], ref: "2.5, 1.4 butir 4"},
   {q: "Jika nilainya tidak akurat, apa gunanya aplikasi ini?", a: ["Gunanya memantau perubahan kondisi udara relatif terhadap kondisi awal ruangan dan memberi tahu pengguna saat ada kenaikan berarti, beserta saran umum seperti menambah ventilasi atau menghentikan sumber polutan. Pengujian ruangan menunjukkan ini bekerja: saat ruangan diberi asap, kategori langsung naik sampai Berbahaya dan saran berubah. Untuk membaca kadar sebenarnya, perlu kalibrasi (saran 1)."], ref: "2.5, 4.3, 4.5"},
   {q: "Mengapa aplikasi tidak mengoreksi atau mengonversi nilai dari perangkat?", a: ["Karena rumus konversi dan kalibrasi berada di perangkat dan menjadi lingkup penelitian IoT. Aplikasi menerima nilai apa adanya dan hanya memastikan formatnya benar (angka tidak negatif, atribut lengkap, waktu benar). Pemisahan ini menjaga batas lingkup RPL."], ref: "3.1, 1.4 butir 4"},
   {q: "Apa beda indikator relatif dan konsentrasi absolut?", a: ["Konsentrasi absolut adalah kadar sebenarnya gas di udara yang diukur alat terkalibrasi. Indikator relatif menunjukkan perubahan dibanding acuan (baseline saat perangkat dinyalakan). Nilai 50 ppm di SIMKU berarti kenaikan sinyal setara 50 ppm menurut rumus perangkat dibanding kondisi awal, bukan bahwa udara berisi 50 ppm gas tersebut."], ref: "2.5, 2.9"},
   {q: "Apakah kategori SIMKU sama dengan AQI atau ISPU?", a: ["Tidak. Kategori SIMKU hanya mengadopsi konsep penyajian bertingkat, tetapi merupakan kategori internal hasil pengolahan pembacaan sensor. AQI dan ISPU disusun dari konsentrasi polutan yang diukur dengan metode resmi."], ref: "2.9, 2.10, 3.9.3"}
  ]
 },
 {
  id: "s-teknologi", judul: "Bab II: teknologi aplikasi web", ref: "2.8.1–2.8.5, 2.13.3, Tabel 3.16",
  isi: [
   {tabel: {kepala: ["Teknologi", "Konsep", "Peran di SIMKU"], baris: [
     ["HTTP", "Protokol aplikasi stateless berupa request dan response; metode GET/POST; kode status 3 digit (Fielding et al., 2022)", "Perangkat mengirim POST; server menjawab 201 bila diterima atau 422 bila ditolak"],
     ["REST", "Gaya arsitektur: client-server, stateless, cache, uniform interface, berlapis; sumber daya diidentifikasi URI (Fielding, 2000)", "Endpoint POST /api/telemetry; perangkat sebagai klien"],
     ["JSON", "Format teks ringan; tipe string, number, boolean, null, objek, array (Bray, 2017)", "Satu objek per pembacaan: device_id dan timestamp (string), co2_ppm, nh3_ppm, co_ppm, h2_ppm (number); juga untuk respons dan isi data ditolak"],
     ["Laravel 13 / PHP 8.3", "Framework PHP: routing, controller, Blade, validasi, akses basis data; sejalan pola MVC (Sommerville, 2016)", "API, validasi, logika klasifikasi dan rekomendasi"],
     ["Eloquent dan migration", "ORM satu model per tabel; migration seperti version control skema", "Model untuk rooms, nodes, sensor_logs, telemetry_rejections, ueq_responses"],
     ["Livewire 4", "Antarmuka reaktif dengan PHP; komponen = kelas PHP + Blade; wire:poll (bawaan 2,5 detik, dapat diatur)", "wire:poll.5s di Beranda, Detail Ruangan, Riwayat, Rekomendasi, Status Perangkat"],
     ["Tailwind CSS 4", "Kelas utilitas pada markup; dipindai lalu dibangkitkan ke satu berkas CSS", "Tata letak responsif dan warna kategori konsisten"],
     ["Chart.js 4", "Pustaka grafik canvas HTML5 berlisensi MIT", "Grafik ppm per gas dengan garis ambang di Detail Ruangan"],
     ["MySQL", "RDBMS sumber terbuka dari Oracle, memakai SQL", "Basis data pengujian dan penerapan; SQLite dapat dipakai saat pengembangan"]]}},
   {p: "Kode status HTTP yang dijelaskan naskah: 201 Created (berhasil dan sumber daya baru dibuat), 401 Unauthorized (tanpa kredensial autentikasi yang sah), 422 Unprocessable Content (format dipahami tetapi isi tidak dapat diproses)."}
  ],
  qa: [
   {q: "Mengapa memakai REST API untuk menerima data?", a: ["Sederhana dan umum: perangkat cukup mengirim POST berisi JSON ke satu endpoint, server menjawab dengan kode status yang jelas (201 atau 422), dan klien serta server terpisah sehingga perangkat dan aplikasi dapat dikembangkan oleh dua orang secara terpisah. Sifat stateless membuat setiap pembacaan diproses mandiri."], ref: "2.8.1"},
   {q: "Apa beda kode 201, 401, dan 422?", a: ["201 Created: data diterima dan pembacaan baru tersimpan. 401 Unauthorized: permintaan tidak membawa kredensial autentikasi yang sah. 422 Unprocessable Content: format permintaan dipahami tetapi isinya tidak valid, misalnya co2_ppm berupa huruf. Skenario validasi pada Tabel 4.2 seluruhnya menghasilkan 422."], ref: "2.8.1, Tabel 4.2"},
   {q: "Mengapa tidak memakai MQTT yang lazim untuk IoT?", a: ["Naskah memilih HTTP dengan REST karena perangkat cukup mengirim satu permintaan berisi JSON setiap 5 detik ke aplikasi web, dan server langsung menjawab dengan kode status yang menyatakan data diterima atau ditolak. Untuk satu perangkat dengan interval 5 detik, cara ini memadai dan sesuai dengan Laravel. Bila ditanya lebih jauh, sampaikan bahwa protokol pengiriman ditentukan bersama sisi perangkat dan tidak dibandingkan dalam penelitian ini."], ref: "2.8.1"},
   {q: "Apa itu MVC dan bagaimana di Laravel?", a: ["Model-View-Controller memisahkan data, tampilan, dan interaksi (Sommerville, 2016). Model mengelola data dan operasinya, view mengatur tampilan, controller menangani interaksi dan meneruskan ke model dan view. Di Laravel: model Eloquent, templat Blade, dan kelas controller; halaman SIMKU memakai komponen Livewire yang menggabungkan logika PHP dan templat Blade."], ref: "2.8.3"},
   {q: "Apa itu ORM dan migration?", a: ["ORM (object-relational mapper) seperti Eloquent memetakan tabel ke model sehingga operasi data dilakukan lewat objek, bukan SQL mentah. Migration adalah berkas kode yang mendefinisikan skema basis data, berfungsi seperti version control, sehingga skema dapat diterapkan ulang secara konsisten."], ref: "2.8.3"},
   {q: "Bagaimana halaman bisa real-time tanpa muat ulang?", a: ["Komponen Livewire memakai direktif wire:poll.5s: setiap 5 detik peramban meminta pembaruan komponen ke server, server membentuk ulang tampilan dengan data terbaru, lalu bagian yang berubah diperbarui. Intervalnya disamakan dengan interval kirim perangkat. Pada pengamatan, Beranda berubah sekitar 2,4 detik setelah data dikirim."], ref: "2.8.4, 4.2.1"},
   {q: "Polling setiap 5 detik itu boros. Mengapa tidak WebSocket?", a: ["Livewire menyediakan polling bawaan yang cukup untuk satu ruangan dan satu perangkat dengan interval kirim 5 detik, tanpa server tambahan. Keterlambatan maksimum sekitar satu interval masih sesuai KNF-02. Pertimbangan WebSocket tidak dibahas dalam naskah; jawab sebagai pilihan desain yang sesuai skala pengujian."], ref: "2.8.4, KNF-02"},
   {q: "Mengapa Laravel, bukan framework lain?", a: ["Laravel menyediakan routing, validasi, Eloquent, migration, dan Blade yang dibutuhkan untuk API, validasi data, dan halaman, serta terintegrasi dengan Livewire untuk tampilan reaktif tanpa banyak JavaScript. Naskah tidak membandingkan framework; jawaban yang aman adalah kecocokan fitur dengan kebutuhan."], ref: "2.8.3, 2.8.4"},
   {q: "Apa peran Chart.js dan garis putus-putus di grafik?", a: ["Chart.js menggambar grafik garis nilai ppm gas terpilih. Grafik menampilkan rata-rata per interval waktu, dan tiga garis putus-putus menandai ambang kategori gas itu, misalnya 50, 100, 150 ppm untuk CO₂, agar pengguna melihat posisi nilai terhadap batas kategori."], ref: "2.8.5, 4.1.3"},
   {q: "Mengapa MySQL? Di pengembangan memakai SQLite?", a: ["MySQL dipakai pada pengujian dan penerapan karena RDBMS relasional yang umum dan mendukung relasi serta kunci tamu. SQLite dapat dipakai saat pengembangan karena ringan; skemanya sama karena dibuat dari migration Laravel."], ref: "2.13.3, 3.11.2"}
  ]
 },
 {
  id: "s-ambang", judul: "Bab II: klasifikasi berbasis ambang batas", ref: "2.9, 2.10, Tabel 2.3, 3.9",
  isi: [
   {p: "Klasifikasi berbasis ambang batas (threshold-based classification) menentukan kategori dari rentang nilai; dalam pengolahan data dikenal sebagai discretization atau binning, yaitu membagi data kontinu ke interval (Pedregosa et al., 2011). Logikanya sederhana, transparan, dan cocok untuk sistem real-time."},
   {tabel: {kepala: ["Kategori", "CO₂ (ppm)", "NH₃ (ppm)", "CO (ppm)", "H₂ (ppm)"], baris: [
     ["Baik", "< 50", "< 40", "< 20", "< 15"], ["Sedang", "< 100", "< 80", "< 50", "< 40"],
     ["Tidak Sehat", "< 150", "< 120", "< 80", "< 60"], ["Berbahaya", "≥ 150", "≥ 120", "≥ 80", "≥ 60"]]}},
   {p: "Sumber: Solihat et al. (2026), yang memakai MQ-135 dan MQ-2 dengan rumus konversi yang sama dengan perangkat penelitian ini (Tabel 2.3)."},
   {rumus: "KU = max(K_CO₂, K_NH₃, K_CO, K_H₂)   dengan urutan Baik < Sedang < Tidak Sehat < Berbahaya"},
   {ul: [
     "Batas eksklusif: nilai tepat di batas masuk kategori berikutnya (CO₂ 50 → Sedang, 150 → Berbahaya).",
     "Nilai dibulatkan dua desimal lebih dahulu (CO₂ 49,995 disimpan 50,00 → Sedang).",
     "Penyebab utama: gas yang kategorinya sama dengan KU; bisa lebih dari satu; tidak ditampilkan bila KU = Baik.",
     "Pendekatan konservatif: satu gas buruk sudah cukup menandakan penurunan kualitas udara.",
     "Ambang dan teks disimpan di berkas konfigurasi (KNF-05), dapat diubah tanpa mengubah kode."]}
  ],
  qa: [
   {q: "Dari mana angka ambang 50, 100, 150 ppm untuk CO₂?", a: ["Dari Solihat et al. (2026). Alasannya, penelitian itu memakai konfigurasi sensor MQ-135 dan MQ-2 dengan rumus konversi yang sama dengan perangkat penelitian ini, sehingga ambangnya berlaku untuk data yang sejenis. Ambang ini acuan kategori aplikasi, bukan baku mutu resmi (batasan 9)."], ref: "2.10, Tabel 2.3, 3.3"},
   {q: "Mengapa hanya satu rujukan ambang?", a: ["Agar keempat gas memakai satu sumber yang konsisten dan disusun untuk sensor serta rumus yang sama. Menggabungkan ambang dari rujukan berbeda berisiko tidak sebanding karena rujukan lain memakai alat ukur, satuan rata-rata waktu, atau sensor yang berbeda."], ref: "1.4 butir 9, 2.10"},
   {q: "Bagaimana kategori keseluruhan ditentukan dan mengapa memakai yang terburuk?", a: ["KU = kategori terburuk di antara keempat gas. Pendekatan konservatif ini dipakai karena satu parameter yang buruk sudah cukup menandakan penurunan kualitas udara; merata-ratakan justru bisa menyembunyikan satu gas yang tinggi."], ref: "2.10, 3.9.2"},
   {q: "Hitung: CO₂ 70, NH₃ 30, CO 55, H₂ 10. Apa hasilnya?", a: ["CO₂ 70 berada di 50 sampai kurang dari 100, jadi Sedang. NH₃ 30 kurang dari 40, Baik. CO 55 berada di 50 sampai kurang dari 80, Tidak Sehat. H₂ 10 kurang dari 15, Baik. KU = Tidak Sehat, penyebab utama CO, rekomendasi tingkat Perlu Tindakan. Contoh ini dipakai di 3.9.2, diuji di Tabel 4.3 baris 3, dan diamati di Beranda pada 4.2.1."], ref: "3.9.2, Tabel 4.3"},
   {q: "Bagaimana jika dua gas sama-sama terburuk?", a: ["Semua gas pada kategori terburuk ditampilkan sebagai penyebab utama. Contoh di 4.2.3: CO₂ 70, NH₃ 30, CO 55, H₂ 45 menghasilkan Tidak Sehat dengan penyebab CO dan H₂. Pada skenario berasap, 48 dari 60 data penyebabnya mencakup CO₂ dan NH₃."], ref: "3.9.2, 4.2.3, 4.3"},
   {q: "Mengapa batasnya eksklusif? Berapa kategori CO₂ 49,99 dan 50?", a: ["Agar setiap nilai masuk tepat satu kategori tanpa tumpang tindih; tabel ditulis dengan tanda kurang dari. 49,99 ppm Baik, 50 ppm Sedang. Ini diuji dengan analisis nilai batas: 24 data uji (b − 0,01 dan b untuk 12 batas) semuanya sesuai (Tabel 4.4)."], ref: "2.10, Tabel 4.4"},
   {q: "Apa yang terjadi pada nilai tiga desimal seperti 49,995?", a: ["Nilai dibulatkan dua desimal lebih dahulu (UC-02 langkah 1), sehingga 49,995 disimpan sebagai 50,00 dan masuk Sedang. Ini juga diuji pada 4.2.3."], ref: "Tabel 3.6, 4.2.3"},
   {q: "Mengapa penyebab utama tidak ditampilkan saat Baik?", a: ["Karena tidak ada gas yang menurunkan kategori; menampilkan penyebab saat udara Baik justru membingungkan pengguna."], ref: "2.10, 3.9.2"},
   {q: "Apakah klasifikasi ini termasuk machine learning?", a: ["Bukan. Ini aturan deterministik berbasis ambang, bukan model yang dilatih dari data. Istilah discretization dari scikit-learn dipakai hanya untuk menjelaskan konsep mengubah nilai kontinu menjadi kategori."], ref: "2.10"},
   {q: "Bagaimana jika ambang ingin diganti, misalnya setelah kalibrasi?", a: ["Ambang dan teks rekomendasi disimpan di berkas konfigurasi terpisah dari logika program (KNF-05), sehingga dapat diubah tanpa mengubah kode pengolahan."], ref: "KNF-05, 4.1"}
  ]
 },
 {
  id: "s-standar", judul: "Acuan Indonesia: Permenkes 2/2023 dan SNI 19-0232-2005", ref: "2.10, 2.11, 3.10.1",
  isi: [
   {tabel: {kepala: ["Acuan", "CO", "CO₂", "NH₃", "H₂", "Dasar waktu", "Peruntukan"], baris: [
     ["Permenkes 2/2023", "9 ppm", "1.000 ppm", "tanpa nilai; disyaratkan bebas bau amoniak", "tanpa nilai", "rata-rata 8 jam, gas analyzer", "udara dalam ruang permukiman, tempat rekreasi, tempat dan fasilitas umum"],
     ["SNI 19-0232-2005 (NAB)", "25 bds", "5.000 bds", "25 bds", "tanpa NAB numerik", "rata-rata tertimbang waktu ≤ 8 jam/hari atau 40 jam/minggu; paparan singkat ≤ 15 menit", "tenaga kerja di tempat kerja"],
     ["Solihat et al. (2026)", "20/50/80", "50/100/150", "40/80/120", "15/40/60", "pembacaan sensor", "acuan kategori SIMKU"]]}},
   {p: "Mengapa baku mutu tidak dipakai sebagai ambang: baku mutu berlaku untuk konsentrasi absolut terkalibrasi yang dirata-ratakan 8 jam, sedangkan SIMKU menerima indikator relatif setiap 5 detik dari sensor yang tidak selektif. Karena itu Permenkes dan SNI dipakai sebagai pembanding dan dasar relevansi gas, sedangkan ambang kategori mengikuti Solihat et al. (2026)."},
   {p: "Permenkes 2/2023 juga dipakai untuk rekomendasi: persyaratan ventilasi, terhindar dari asap, bebas bau H₂S dan amoniak, bebas debu; anjuran ventilasi alami atau mekanik dan larangan merokok di dalam ruangan; serta KIE (komunikasi, informasi, edukasi) termasuk lewat media elektronik."},
   {catatan: "bds = bagian dalam sejuta, sama dengan ppm. Jangan menyebut nilai SIMKU melanggar atau memenuhi Permenkes/SNI; keduanya tidak dapat dibandingkan langsung."}
  ],
  qa: [
   {q: "Referensi Indonesia apa yang Anda pakai dan untuk apa?", a: ["Permenkes Nomor 2 Tahun 2023 dan SNI 19-0232-2005. Permenkes dipakai untuk tiga hal: pembanding ambang (CO 9 ppm, CO₂ 1.000 ppm rata-rata 8 jam), dasar relevansi gas (CO, CO₂, asap, amoniak adalah aspek kesehatan udara dalam ruang), dan dasar saran (ventilasi, bebas asap, KIE). SNI dipakai sebagai pembanding NAB di tempat kerja."], ref: "2.10, 2.11, 3.10.1"},
   {q: "Mengapa tidak memakai Permenkes sebagai ambang kategori?", a: ["Baku mutu Permenkes berlaku untuk konsentrasi absolut yang diukur gas analyzer dan dirata-ratakan 8 jam. Nilai SIMKU adalah indikator relatif terhadap baseline yang dibaca setiap 5 detik oleh sensor MQ yang tidak selektif. Membandingkan langsung akan menyesatkan, sehingga ambang diambil dari Solihat et al. (2026) yang disusun untuk sensor dan rumus yang sama."], ref: "2.10"},
   {q: "Apakah ada SNI yang relevan?", a: ["SNI 19-0232-2005 tentang Nilai Ambang Batas zat kimia di udara tempat kerja: CO 25 bds, CO₂ 5.000 bds, NH₃ 25 bds, H₂ tanpa NAB numerik. NAB adalah rata-rata tertimbang waktu untuk pekerja paling lama 8 jam per hari atau 40 jam per minggu, dengan batas paparan singkat 15 menit."], ref: "2.10"},
   {q: "Mengapa CO di Permenkes (9 ppm) lebih ketat dari SNI (25 ppm)?", a: ["Karena peruntukannya berbeda: Permenkes untuk udara dalam ruang yang dipakai masyarakat umum di permukiman dan fasilitas umum, SNI untuk tenaga kerja di tempat kerja dengan paparan terbatas jam kerja. Keduanya batas rata-rata dalam jangka waktu tertentu dengan alat yang sesuai."], ref: "2.10"},
   {q: "Ambang Berbahaya CO di SIMKU 80 ppm, jauh di atas Permenkes 9 ppm. Bukankah berbahaya?", a: ["Angka SIMKU tidak dapat dibandingkan langsung dengan Permenkes. 80 ppm di SIMKU adalah ambang kategori untuk indikator relatif sensor MQ-2 terhadap baseline, bukan kadar CO absolut rata-rata 8 jam. Karena itu kategori Tidak Sehat atau Berbahaya tidak dibaca sebagai tingkat bahaya menurut standar kesehatan (batasan kedua di 4.5). Untuk keperluan kesehatan resmi tetap diperlukan alat ukur terkalibrasi."], ref: "2.10, 4.5"},
   {q: "Apakah durasi 8 jam atau 15 menit dipakai dalam rekomendasi?", a: ["Tidak. Durasi tersebut adalah periode rata-rata pengukuran dengan alat yang sesuai, sehingga tidak dipakai untuk menilai pembacaan setiap 5 detik. Saran pada setiap kategori juga tidak menyebut batas waktu berada di dalam ruangan."], ref: "3.10.1"},
   {q: "Apa itu KIE dan kaitannya dengan aplikasi Anda?", a: ["Komunikasi, informasi, dan edukasi, yang disebut Permenkes 2/2023 sebagai bagian upaya pencegahan penurunan kualitas udara, termasuk lewat media elektronik. Penyampaian kategori dan saran lewat aplikasi web dapat dipandang sebagai bentuk KIE kepada penghuni ruangan."], ref: "2.11, 3.10.1"}
  ]
 },
 {
  id: "s-rekomendasi", judul: "Rekomendasi tindakan preventif berbasis aturan", ref: "2.11, 3.10, Tabel 3.15",
  isi: [
   {p: "Rekomendasi tindakan preventif adalah saran untuk mencegah atau mengurangi paparan polutan sebelum kondisi makin buruk. Dasar penyusunannya:"},
   {ul: [
     "Jenis tindakan: tiga strategi U.S. EPA (2026c), yaitu pengendalian sumber (paling efektif), peningkatan ventilasi (buka jendela dan pintu atau kipas; penting saat aktivitas singkat yang menghasilkan polutan tinggi), dan pembersih udara. Pembersih udara tidak dipakai karena umumnya tidak dirancang untuk polutan gas.",
     "Tingkat urgensi: prinsip gradasi pernyataan kehati-hatian AQI (EPA, 2026a), anjuran makin tegas seiring kategori memburuk. Yang diadopsi hanya prinsipnya, bukan angka atau kategori AQI.",
     "Keselarasan lokal: Permenkes 2/2023 (ventilasi alami atau mekanik, terhindar dari asap, tidak merokok di dalam ruangan, KIE).",
     "Mekanisme: sistem berbasis aturan IF–THEN (Hayes-Roth, 1985): kumpulan aturan, memori kerja berisi fakta, dan mesin inferensi yang mencocokkan fakta dengan kondisi; setiap keputusan dapat ditelusuri ke aturannya."]},
   {tabel: {kepala: ["IF KU =", "THEN tingkat", "Saran", "Strategi"], baris: [
     ["Baik", "Normal", "Kondisi udara relatif baik. Pertahankan ventilasi ruangan.", "Ventilasi"],
     ["Sedang", "Waspada", "Tingkatkan sirkulasi udara, misalnya dengan membuka jendela atau pintu.", "Ventilasi"],
     ["Tidak Sehat", "Perlu Tindakan", "Tingkatkan ventilasi, periksa dan kurangi sumber polutan seperti asap atau gas, serta kurangi aktivitas di dalam ruangan.", "Ventilasi + kendali sumber"],
     ["Berbahaya", "Segera Bertindak", "Segera tingkatkan ventilasi, hentikan sumber polutan, dan pertimbangkan meninggalkan ruangan sementara sampai kondisi udara membaik.", "Ventilasi + kendali sumber"]]}},
   {p: "Satu-satunya masukan adalah KU dari data terbaru; tidak ada tren, prediksi, riwayat paparan, atau durasi. Setiap kategori tepat satu aturan, sehingga tidak ada konflik aturan. Tingkat rekomendasi disimpan bersama setiap pembacaan; teks ditampilkan sebagai kartu di Beranda dan Detail Ruangan serta tabel lengkap di halaman Rekomendasi."},
   {p: "Alasan rule-based (3.10.4): mudah diterapkan real-time, tidak butuh komputasi kompleks, transparan dan mudah dipahami, serta mudah diuji karena setiap kategori menghasilkan satu rekomendasi pasti."},
   {catatan: "Sebutan yang benar: rekomendasi tindakan preventif, bukan health advisory. Pemetaan tindakan ke kategori adalah rancangan peneliti, bukan standar kesehatan, dan bukan saran medis."}
  ],
  qa: [
   {q: "Dari mana sumber isi rekomendasi?", a: ["Jenis tindakan dari tiga strategi perbaikan IAQ U.S. EPA (2026c): kendali sumber dan peningkatan ventilasi; pembersih udara tidak dipakai karena umumnya tidak untuk polutan gas. Tingkat urgensi dari prinsip gradasi AQI (EPA, 2026a). Isinya selaras dengan Permenkes 2/2023. Pemetaan ke empat kategori adalah rancangan peneliti yang umum dan bukan saran medis."], ref: "2.11, 3.10.1"},
   {q: "Apakah fitur ini health advisory?", a: ["Bukan. Anjuran kesehatan resmi seperti pernyataan kehati-hatian AQI disusun lembaga berwenang dari konsentrasi polutan terukur dan kaitannya dengan risiko kesehatan. SIMKU hanya memetakan kategori indikator relatif ke tindakan umum seperti meningkatkan ventilasi dan mengurangi sumber polutan, sehingga disebut rekomendasi tindakan preventif. Halaman Rekomendasi juga menyatakan bahwa saran bukan diagnosis medis."], ref: "2.11, 4.1.3"},
   {q: "Mengapa Baik dan Sedang hanya ventilasi, sedangkan Tidak Sehat dan Berbahaya ditambah kendali sumber?", a: ["Gradasi tindakan: pada kondisi ringan cukup menjaga atau menambah pertukaran udara; saat kategori memburuk, kemungkinan ada sumber polutan aktif sehingga perlu diperiksa, dikurangi, atau dihentikan, sesuai EPA yang menyebut pengendalian sumber sebagai cara paling efektif. Pada Berbahaya ditambah saran mempertimbangkan meninggalkan ruangan sementara."], ref: "3.10.1, Tabel 3.15"},
   {q: "Dari mana durasi paparan dalam rekomendasi Anda?", a: ["Rekomendasi tidak memakai durasi paparan. Angka 8 jam (Permenkes, SNI) dan 15 menit (SNI) adalah periode rata-rata pengukuran dengan alat yang sesuai, sehingga tidak dipakai untuk pembacaan setiap 5 detik. Saran tidak menyebut batas waktu berada di ruangan."], ref: "3.10.1"},
   {q: "Mengapa rekomendasi hanya dari kategori keseluruhan, bukan per gas?", a: ["Agar saran tunggal dan jelas bagi pengguna awam. Informasi per gas tetap tersedia lewat kategori setiap gas dan penyebab utama yang tampil di samping rekomendasi, sehingga pengguna tahu sumber masalahnya."], ref: "3.10.1, 4.5"},
   {q: "Jelaskan komponen sistem berbasis aturan pada aplikasi Anda.", a: ["Menurut Hayes-Roth (1985): kumpulan aturan, memori kerja, dan mesin inferensi. Di SIMKU, kumpulan aturannya empat aturan IF KU = kategori THEN tingkat dan saran (disimpan di konfigurasi); faktanya KU dari data terbaru; mekanisme pencocokannya fungsi rekomendasi yang memilih aturan sesuai KU."], ref: "2.11, 3.10.2"},
   {q: "Mengapa tidak memakai fuzzy atau machine learning?", a: ["Masukannya hanya satu fakta kategorikal (KU) dengan empat nilai, sehingga aturan langsung paling tepat: transparan, ringan, setiap keputusan dapat ditelusuri, dan hasilnya pasti sehingga dapat diverifikasi dengan black-box. Fuzzy atau ML berguna untuk masukan kontinu majemuk atau prediksi, yang berada di luar lingkup."], ref: "3.10.4, 1.4 butir 8"},
   {q: "Apa yang terjadi bila kategori tidak dikenal?", a: ["Tidak menghasilkan rekomendasi apa pun. Ini diperiksa pada pengujian rekomendasi (4.2.4)."], ref: "4.2.4"},
   {q: "Apakah rekomendasi terbukti tepat?", a: ["Secara fungsi: keempat aturan menghasilkan tingkat dan teks yang sama persis dengan Tabel 3.15 (Tabel 4.5), dan tingkat yang tersimpan bersama data sesuai kategorinya. Pada pengujian ruangan, saran tetap Normal saat normal dan tertutup, lalu berubah menjadi Waspada, Perlu Tindakan, atau Segera Bertindak saat berasap. Manfaat saran bagi pengguna belum diukur secara langsung, dan ini diakui di 4.5."], ref: "Tabel 4.5, 4.3, 4.5"},
   {q: "Apakah saran meninggalkan ruangan tidak berlebihan untuk data relatif?", a: ["Kalimatnya sengaja berbunyi pertimbangkan meninggalkan ruangan sementara sampai kondisi membaik, bukan perintah evakuasi. Kategori Berbahaya menandakan kenaikan besar relatif terhadap kondisi awal, misalnya ada asap di dekat sensor, sehingga menjauh sementara dari sumber merupakan tindakan preventif yang wajar. Saran ini tetap informatif, bukan saran medis."], ref: "Tabel 3.15, 2.11"},
   {q: "Mengapa sumber utamanya EPA, bukan lembaga Indonesia?", a: ["EPA menyediakan rumusan strategi perbaikan IAQ dan prinsip gradasi anjuran yang eksplisit. Rujukan Indonesia tetap dipakai: Permenkes 2/2023 menganjurkan ventilasi alami atau mekanik dan tidak merokok di dalam ruangan, yang sejalan dengan strategi ventilasi dan kendali sumber dari EPA."], ref: "2.11, 3.10.1"}
  ]
 },
 {
  id: "s-pemodelan", judul: "Bab II: flowchart, UML, basis data, ERD", ref: "2.12, 2.13, Tabel 2.4–2.6",
  isi: [
   {p: "Pemodelan sistem menyusun model abstrak dari beberapa sudut pandang untuk memahami fungsi sistem dan berkomunikasi dengan pengguna serta pengembang (Sommerville, 2016). Penelitian ini memakai flowchart dan tiga bentuk UML: use case diagram, skenario use case, activity diagram."},
   {p: "Flowchart: representasi grafis cara penyelesaian masalah dengan simbol ISO 5807 (terminator, proses, keputusan, data, garis alir, penghubung). Flowchart bukan bagian UML."},
   {p: "UML: bahasa pemodelan standar untuk memvisualisasikan, menspesifikasikan, membangun, dan mendokumentasikan perangkat lunak (Booch et al., 2005), dikelola OMG, versi formal UML 2.5.1 (2017). Use case diagram dan activity diagram termasuk diagram perilaku."},
   {p: "Use case diagram: aktor (orang, sistem, atau perangkat di luar sistem), use case (fungsi bernilai bagi aktor, elips, frasa kerja), asosiasi, «include» (selalu menjalankan use case lain), «extend» (tambahan pada kondisi tertentu). Skenario use case: nama, aktor, prakondisi, alur utama, alur alternatif (Pressman & Maxim, 2020), dan menjadi acuan kasus uji black-box."},
   {p: "Activity diagram: aliran kendali antaraktivitas dengan notasi UML: initial node, activity final node, action, decision node dengan guard [syarat], merge node, swimlane, time event."},
   {p: "Basis data relasional: data dalam tabel (baris = rekaman, kolom = atribut). Kunci primer unik dan tidak kosong; kunci tamu merujuk kunci primer tabel lain; integritas referensial mewajibkan nilai kunci tamu ada di tabel rujukan atau NULL bila diizinkan (Elmasri & Navathe, 2016). ERD dari Chen (1976): entitas, atribut, relasi, kardinalitas (1:1, 1:N, M:N). SIMKU memakai notasi crow's foot (Hoffer et al., 2016)."},
   {tabel: {kepala: ["Simbol crow's foot", "Makna"], baris: [["Dua garis tegak", "Tepat satu"], ["Lingkaran dan garis tegak", "Nol atau satu"], ["Garis tegak dan kaki gagak", "Satu atau banyak"], ["Lingkaran dan kaki gagak", "Nol atau banyak"]]}}
  ],
  qa: [
   {q: "Apa beda flowchart dan activity diagram?", a: ["Keduanya menggambarkan alur. Flowchart memakai simbol ISO 5807 dan berdiri sendiri di luar UML; dipakai untuk alur aplikasi dari penerimaan data sampai tampilan. Activity diagram adalah notasi UML dengan initial dan final node, decision dengan guard, merge, dan swimlane yang memisahkan pihak pelaku (Perangkat IoT, Pengguna, Aplikasi Web)."], ref: "2.12.1, 2.12.4, 3.7.4"},
   {q: "Apa beda «include» dan «extend»? Mana yang Anda pakai?", a: ["«include» berarti use case dasar selalu menjalankan use case yang disertakan; «extend» hanya berjalan pada kondisi tertentu. SIMKU memakai «include»: Menerima dan Memvalidasi Data ppm selalu menyertakan Menentukan Kategori Kualitas Udara dan Menghasilkan Rekomendasi Tindakan Preventif."], ref: "2.12.3, 3.7.2"},
   {q: "Mengapa perangkat IoT dijadikan aktor?", a: ["Aktor adalah pihak di luar sistem yang berinteraksi dengan sistem, bisa orang, sistem lain, atau perangkat. Perangkat IoT berada di luar aplikasi dan memicu use case penerimaan data, sehingga tepat dimodelkan sebagai aktor."], ref: "2.12.3, 3.7.2"},
   {q: "Mengapa use case diagram perlu skenario?", a: ["Diagram hanya menunjukkan fungsi secara garis besar; skenario merinci urutan interaksi, prakondisi, alur alternatif, dan pascakondisi. Skenario juga menjadi acuan kasus uji black-box, misalnya alur alternatif UC-01 menjadi skenario validasi data."], ref: "2.12.3, 3.7.3"},
   {q: "Apa itu kardinalitas? Contoh di sistem Anda?", a: ["Batasan jumlah keterlibatan entitas dalam relasi. Contoh: satu ruangan memiliki nol atau banyak perangkat, dan satu perangkat mencatat nol atau banyak data pembacaan, sedangkan setiap data pembacaan dimiliki tepat satu perangkat (1:N)."], ref: "2.13.2, 3.7.5"},
   {q: "Apa itu kunci tamu dan integritas referensial di sistem Anda?", a: ["sensor_logs.node_id adalah kunci tamu ke nodes.id, sehingga basis data menolak data pembacaan untuk perangkat yang tidak ada. nodes.room_id juga kunci tamu tetapi boleh kosong, artinya perangkat bisa terdaftar sebelum dipasang di ruangan."], ref: "2.13.1, 4.1.2"},
   {q: "Mengapa memakai notasi crow's foot, bukan Chen?", a: ["Crow's foot menampilkan entitas sebagai kotak berisi atribut dan kardinalitas di ujung garis, sehingga lebih ringkas untuk menggambarkan tabel basis data beserta kolomnya. Notasi Chen tetap dijelaskan sebagai asal konsep ERD."], ref: "2.13.2"},
   {q: "Apa beda diagram struktur dan diagram perilaku UML?", a: ["Diagram struktur menggambarkan bagian statis sistem, misalnya class diagram. Diagram perilaku menggambarkan perilaku dinamis, misalnya use case dan activity diagram. Penelitian ini memakai diagram perilaku, sedangkan struktur data digambarkan dengan ERD."], ref: "2.12.2"},
   {q: "Mengapa tidak ada class diagram atau sequence diagram?", a: ["Naskah memilih flowchart, use case diagram beserta skenario, activity diagram, dan ERD karena sudah mencakup alur sistem, fungsi bagi aktor, langkah aktivitas, dan struktur data. Bila ditanya, jawab bahwa pemilihan diagram disesuaikan dengan kebutuhan penjelasan sistem yang tidak kompleks dari sisi objek."], ref: "2.12, 3.7"}
  ]
 },
 {
  id: "s-rnd", judul: "Bab III: metode penelitian R&D dan tahap yang dicapai", ref: "3.1",
  isi: [
   {p: "Metode penelitian: Research and Development (R&D) di bidang RPL. Borg dan Gall (1983) memandang R&D sebagai proses mengembangkan dan memvalidasi produk; Sugiyono (2019) sebagai metode untuk menghasilkan produk tertentu dan menguji keefektifannya. Produknya aplikasi web yang menerima dan menampilkan data, menentukan kategori, dan memberi rekomendasi."},
   {p: "Tahap yang dicapai: rangkaian Sugiyono dimulai dari potensi dan masalah serta pengumpulan data, lalu desain produk dengan validasi dan revisinya, uji coba produk dan uji coba pemakaian, sampai produksi massal. Penelitian ini dikerjakan sampai tahap uji coba, yaitu prototipe aplikasi web yang diuji di laboratorium (Lab. DSK) melalui black-box, tiga kondisi ruangan, dan UEQ. Belum sampai produksi massal maupun komersialisasi."},
   {p: "Pengembangan produk memakai pendekatan pengembangan sistem dengan model Waterfall (Royce, 1970; Sommerville, 2016). Tahap pengujian Waterfall sekaligus menjadi validasi produk R&D, dengan dua cara: black-box (Tabel 3.17–3.22) dan UEQ yang dibandingkan dengan benchmark."},
   {catatan: "Sesuai arahan, naskah v20 tidak menjabarkan langkah R&D satu per satu; cukup jelaskan tahap yang dicapai dan hubungannya dengan Waterfall."}
  ],
  qa: [
   {q: "Metode penelitian Anda apa?", a: ["Research and Development (R&D), karena penelitian menghasilkan produk berupa aplikasi web lalu menguji apakah produk berfungsi sesuai kebutuhan dan dapat diterima pengguna (Borg & Gall, 1983; Sugiyono, 2019). Pengembangan produknya memakai model Waterfall."], ref: "3.1"},
   {q: "Sampai tahap mana R&D Anda?", a: ["Sampai tahap uji coba: prototipe aplikasi web diuji di laboratorium (Lab. DSK) lewat black-box testing, pengujian tiga kondisi ruangan, dan evaluasi pengguna dengan UEQ. Tahap produksi massal dan komersialisasi tidak dilakukan."], ref: "3.1 paragraf 2"},
   {q: "Apa hubungan R&D dan Waterfall?", a: ["R&D adalah metode penelitian yang memayungi seluruh proses menghasilkan dan memvalidasi produk; Waterfall adalah model proses perangkat lunak yang dipakai di dalam tahap desain dan pembuatan produk. Tahap pengujian Waterfall sekaligus menjadi validasi produk dalam kerangka R&D."], ref: "3.1, 3.5"},
   {q: "Mengapa R&D, bukan penelitian eksperimen atau deskriptif?", a: ["Karena luaran utamanya produk perangkat lunak yang dibangun lalu diuji keberfungsiannya dan penerimaannya oleh pengguna. Penelitian ini tidak menguji hipotesis sebab-akibat dengan kelompok kontrol seperti eksperimen, dan tidak sekadar mendeskripsikan kondisi."], ref: "3.1"},
   {q: "Di mana validasi produk dalam penelitian Anda?", a: ["Dua bentuk: validasi fungsi dengan black-box (29 skenario dan tiga kondisi ruangan) dan validasi pengalaman pengguna dengan UEQ yang dibandingkan dengan benchmark Schrepp et al. (2017)."], ref: "3.1, 3.12"},
   {q: "Apakah ada revisi produk setelah uji coba?", a: ["Ada perbaikan selama pengujian: pada pengamatan pertama grafik Detail Ruangan tidak berganti saat tombol gas ditekan, lalu kode grafik diperbaiki dan pengamatan diulang dengan hasil sesuai harapan. Ini masuk tahap pemeliharaan terbatas pada Waterfall (perbaikan kesalahan selama pengembangan dan pengujian)."], ref: "4.2.1 butir 2, 3.5 tahap Maintenance"},
   {q: "Apa produk penelitian Anda?", a: ["Aplikasi web SIMKU untuk menerima dan menampilkan data kualitas udara ruangan, menentukan kategori kualitasnya, serta memberi rekomendasi tindakan preventif sederhana. Produk ini sistem pendukung informasi, bukan alat diagnosis medis atau alat ukur standar laboratorium."], ref: "3.1"}
  ]
 },
 {
  id: "s-waterfall", judul: "Waterfall: teori dan penerapan", ref: "2.14, 3.5, Gambar 2.1",
  isi: [
   {p: "Waterfall adalah model SDLC yang sistematis dan berurutan; setiap tahap diselesaikan sebelum tahap berikutnya (Pratrian et al., 2026; Kafidhah et al., 2026; Maukar et al., 2023)."},
   {tabel: {kepala: ["Tahap", "Teori", "Penerapan di penelitian ini"], baris: [
     ["Requirement Analysis", "Mengidentifikasi kebutuhan pengguna dan spesifikasi; hasil dokumen kebutuhan", "Observasi, wawancara, studi literatur → 13 KF dan 6 KNF (3.5.1)"],
     ["System Design", "Arsitektur, basis data, antarmuka", "Arsitektur 3 lapis, flowchart, use case dan skenario, activity diagram, ERD, wireframe (3.6–3.8)"],
     ["Implementation", "Menerjemahkan desain ke kode", "Laravel, Livewire, Tailwind CSS, Chart.js, MySQL (4.1)"],
     ["Testing", "Memastikan sesuai kebutuhan, menemukan bug", "Black-box dari kebutuhan, tiga kondisi ruangan, UEQ (4.2–4.4)"],
     ["Maintenance", "Perbaikan dan penyesuaian setelah dipakai", "Terbatas pada perbaikan selama pengembangan dan pengujian; jangka panjang di luar lingkup"]]}},
   {p: "Kelebihan (Sommerville, 2016): setiap tahap menghasilkan dokumen sehingga proses terlihat dan kemajuan mudah dipantau; sejalan dengan model proses rekayasa lain. Kekurangan: tahap kaku, sulit menyesuaikan diri bila kebutuhan berubah. Tepat bila kebutuhan sudah dipahami dan kecil kemungkinan berubah drastis (Pressman & Maxim, 2020)."},
   {p: "Alasan memilih Waterfall (3.5): format data perangkat, empat gas, ambang Solihat et al. (2026), dan aturan rekomendasi sudah ditetapkan sebelum pembangunan; aplikasi dikerjakan satu orang dalam waktu terbatas, sehingga alur berurutan dengan dokumen per tahap memudahkan pengerjaan dan pelaporan."}
  ],
  qa: [
   {q: "Mengapa Waterfall, bukan Agile atau prototyping?", a: ["Waterfall tepat bila kebutuhan sudah jelas dan kecil kemungkinannya berubah (Sommerville, 2016). Pada penelitian ini format data perangkat, empat gas, ambang, dan aturan rekomendasi sudah tetap sebelum pembangunan dimulai, dan pengembangnya satu orang dengan waktu terbatas, sehingga alur berurutan yang terdokumentasi per tahap lebih mudah dikerjakan dan dilaporkan. Agile lebih cocok bila kebutuhan sering berubah dan ada tim serta pengguna yang terlibat terus-menerus."], ref: "3.5, 2.14"},
   {q: "Apa kelebihan dan kekurangan Waterfall?", a: ["Kelebihan: setiap tahap menghasilkan dokumen sebelum lanjut, proses terlihat jelas dan kemajuan mudah dipantau. Kekurangan: pembagian tahap kaku, sulit menyesuaikan bila kebutuhan berubah di tengah pengembangan."], ref: "2.14"},
   {q: "Tunjukkan hasil setiap tahap Waterfall di skripsi Anda.", a: ["Analisis: Tabel 3.3 dan 3.4 (13 KF, 6 KNF). Desain: arsitektur di 3.6, flowchart, use case dan skenario Tabel 3.5–3.14, activity diagram, ERD, wireframe di 3.7–3.8. Implementasi: 4.1 dengan teknologi Tabel 3.16. Pengujian: 4.2–4.4. Pemeliharaan: perbaikan bug grafik saat pengujian."], ref: "3.5, Bab IV"},
   {q: "Bukankah Anda memperbaiki kode setelah pengujian? Itu kan iteratif, bukan Waterfall.", a: ["Perbaikan kesalahan yang ditemukan saat pengujian termasuk lingkup tahap pemeliharaan sebagaimana dijelaskan di 3.5: pada penelitian ini pemeliharaan terbatas pada perbaikan kesalahan selama pengembangan dan pengujian. Kebutuhannya sendiri tidak berubah, sehingga alurnya tetap berurutan."], ref: "3.5 tahap Maintenance"},
   {q: "Bagaimana kebutuhan pada tahap analisis ditelusuri sampai pengujian?", a: ["Setiap kebutuhan diberi kode KF dan KNF, dipetakan ke use case (kolom Use Case di Tabel 3.3), lalu skenario use case menjadi acuan skenario black-box di 3.12. Jadi tiap fungsi dapat ditelusuri dari kebutuhan, rancangan, sampai hasil uji."], ref: "3.5.1, 3.7.3, 3.12"},
   {q: "Mengapa tahap pemeliharaan hanya terbatas?", a: ["Pemeliharaan jangka panjang setelah aplikasi dipakai rutin membutuhkan waktu operasional yang berada di luar periode penelitian. Yang dilakukan adalah perbaikan kesalahan selama pengembangan dan pengujian."], ref: "3.5"}
  ]
 },
 {
  id: "s-blackbox-teori", judul: "Bab II: pengujian black-box", ref: "2.15",
  isi: [
   {p: "Pengujian perangkat lunak bertujuan memperlihatkan program melakukan yang dimaksudkan dan menemukan cacat sebelum dipakai (Sommerville, 2016). Black-box (pengujian perilaku atau fungsional) menyusun kasus uji dari spesifikasi kebutuhan, lalu membandingkan keluaran dengan harapan tanpa melihat struktur kode (Myers et al., 2012; Pressman & Maxim, 2020). Dapat menemukan fungsi salah atau hilang, kesalahan antarmuka, struktur data atau akses basis data, perilaku atau kinerja, serta inisialisasi dan penghentian."},
   {p: "Equivalence partitioning: ranah masukan dibagi ke kelas; satu wakil dianggap setara dengan anggota lain. Contoh CO₂: 0 sampai < 50 (Baik), 50 sampai < 100 (Sedang), 100 sampai < 150 (Tidak Sehat), ≥ 150 (Berbahaya) sebagai empat kelas valid; nilai negatif atau bukan angka kelas tidak valid yang harus ditolak."},
   {p: "Boundary value analysis: kasus uji tepat di batas dan di sekitarnya karena kesalahan cenderung terjadi di batas. Karena batas eksklusif, CO₂ 50 harus Sedang dan 150 Berbahaya, sedangkan nilai sedikit di bawahnya tetap kategori sebelumnya."},
   {p: "Lingkup black-box SIMKU: tujuh halaman, validasi endpoint API, klasifikasi, rekomendasi, dan respons pada tiga kondisi ruangan. Kasus uji berhasil bila keluaran sama dengan harapan (status Valid)."}
  ],
  qa: [
   {q: "Mengapa black-box, bukan white-box?", a: ["Tujuannya memastikan fungsi sesuai kebutuhan pengguna, sehingga kasus uji disusun dari kebutuhan dan skenario use case lalu dinilai dari masukan dan keluaran, tanpa melihat kode. White-box menilai struktur internal seperti jalur kode, yang bukan fokus evaluasi kebutuhan ini."], ref: "2.15"},
   {q: "Jelaskan equivalence partitioning dengan contoh dari sistem Anda.", a: ["Masukan dibagi ke kelas yang diperlakukan sama. Untuk CO₂ ada empat kelas valid sesuai kategori dan kelas tidak valid berupa nilai negatif atau bukan angka. Cukup menguji satu wakil tiap kelas, misalnya 30 (Baik) dan 70 (Sedang) pada Tabel 3.20, serta abc untuk kelas tidak valid pada Tabel 3.19."], ref: "2.15, Tabel 3.19–3.20"},
   {q: "Jelaskan boundary value analysis dengan contoh.", a: ["Menguji tepat di batas dan di dekatnya. Untuk setiap batas b diuji b − 0,01 dan b, sehingga 12 batas menghasilkan 24 data uji. Contoh CO₂: 49,99 Baik dan 50 Sedang, 99,99 Sedang dan 100 Tidak Sehat, 149,99 Tidak Sehat dan 150 Berbahaya. Semuanya sesuai (Tabel 4.4)."], ref: "2.15, 4.2.3, Tabel 4.4"},
   {q: "Mengapa nilai b + 0,01 tidak diuji?", a: ["Karena batas eksklusif, nilai b sendiri sudah termasuk kategori di atasnya; b + 0,01 berada di kelas yang sama dengan b sehingga tidak menambah informasi. Pasangan b − 0,01 dan b sudah memastikan perpindahan kategori tepat di batas."], ref: "4.2.3"},
   {q: "Bagaimana black-box Anda dijalankan secara teknis?", a: ["Dua cara: setiap skenario dijalankan sebagai pengujian otomatis yang dapat diulang setiap kali aplikasi diubah (terakhir 10 November 2026, seluruhnya berhasil), dan bagian yang berkaitan dengan tampilan diamati langsung di peramban Chrome pada tanggal yang sama. Data uji dikirim dengan meniru pengiriman perangkat IoT."], ref: "4.2"},
   {q: "Pengujian otomatis kan melihat kode. Apakah masih black-box?", a: ["Masih, karena kasus uji disusun dari kebutuhan dan dinilai dari masukan serta keluaran, misalnya mengirim data lalu memeriksa respons, data tersimpan, atau tampilan, tanpa menilai struktur kode internal. Otomasi hanya cara menjalankan skenario agar dapat diulang dengan hasil yang sama."], ref: "2.15, 4.2"}
  ]
 },
 {
  id: "s-ueq-teori", judul: "Bab II: User Experience Questionnaire (UEQ)", ref: "2.16, Tabel 2.7, 3.12.6, Tabel 3.23–3.24",
  isi: [
   {p: "UEQ (Laugwitz et al., 2008) mengukur pengalaman pengguna produk interaktif secara cepat: aspek kegunaan klasik (efisiensi, kejelasan, ketepatan) dan aspek pengalaman (kebaruan, stimulasi). Versi asli berbahasa Jerman (2005): 229 butir awal → 80 butir → dinilai 153 responden → enam skala lewat analisis komponen utama; divalidasi pada 11 uji kegunaan (144 peserta) dan survei daring (722 peserta)."},
   {p: "26 butir diferensial semantik (pasangan kata berlawanan) dengan 7 pilihan; skala tujuh titik mengurangi kecenderungan memilih nilai tengah. Urutan positif dan negatif diacak: separuh butir tiap skala diawali kata positif."},
   {tabel: {kepala: ["Skala", "Kelompok", "Yang diukur", "Butir"], baris: [
     ["Attractiveness", "Daya tarik (valensi murni, 6 butir)", "Suka atau tidak secara keseluruhan", "1, 12, 14, 16, 24, 25"],
     ["Perspicuity", "Pragmatis", "Mudah dikenal dan dipelajari", "2, 4, 13, 21"],
     ["Efficiency", "Pragmatis", "Tugas selesai tanpa usaha tidak perlu", "9, 20, 22, 23"],
     ["Dependability", "Pragmatis", "Rasa memegang kendali interaksi", "8, 11, 17, 19"],
     ["Stimulation", "Hedonis", "Senang dan termotivasi", "5, 6, 7, 18"],
     ["Novelty", "Hedonis", "Kesan inovatif dan kreatif", "3, 10, 15, 26"]]}},
   {p: "Pengolahan: jawaban 1–7 diubah ke −3 sampai +3; butir 3, 4, 5, 9, 10, 12, 17, 18, 19, 21, 23, 24, 25 dibalik karena kata positifnya di kiri; nilai skala = rata-rata butirnya. Interpretasi (Schrepp, 2023): > 0,8 positif, −0,8 sampai 0,8 netral, < −0,8 negatif; rata-rata di atas +2 jarang. Konsistensi diperiksa dengan Cronbach's alpha."},
   {tabel: {kepala: ["Skala", "Excellent ≥", "Good ≥", "Above Avg ≥", "Below Avg ≥"], baris: [
     ["Attractiveness", "1,75", "1,52", "1,17", "0,70"], ["Perspicuity", "1,90", "1,56", "1,08", "0,64"],
     ["Efficiency", "1,78", "1,47", "0,98", "0,54"], ["Dependability", "1,65", "1,48", "1,14", "0,78"],
     ["Stimulation", "1,55", "1,31", "0,99", "0,50"], ["Novelty", "1,40", "1,05", "0,71", "0,30"]]}},
   {p: "Benchmark Schrepp et al. (2017) dari 246 evaluasi produk dengan 9.905 responden; di bawah batas Below Average = Bad. Excellent = 10% terbaik; Good = 10% lebih baik, 75% lebih buruk; Above Average = 25% lebih baik, 50% lebih buruk; Below Average = 50% lebih baik, 25% lebih buruk; Bad = 25% terburuk. Versi Bahasa Indonesia: Santoso et al. (2016), lewat terjemahan dan terjemahan balik, untuk e-learning mahasiswa."}
  ],
  qa: [
   {q: "Mengapa UEQ, bukan SUS?", a: ["UEQ mengukur aspek kegunaan sekaligus pengalaman hedonis dalam enam skala, memiliki benchmark untuk menafsirkan hasil, dan sudah ada versi Bahasa Indonesia yang tervalidasi (Santoso et al., 2016). SUS menghasilkan satu skor kegunaan saja, sehingga tidak menunjukkan aspek mana yang kuat atau lemah."], ref: "2.16"},
   {q: "Sebutkan enam skala UEQ dan artinya.", a: ["Attractiveness (kesan suka keseluruhan), Perspicuity (mudah dipahami dan dipelajari), Efficiency (tugas selesai tanpa usaha berlebih), Dependability (rasa memegang kendali), Stimulation (senang dan termotivasi), Novelty (inovatif dan kreatif). Tiga pragmatis berorientasi tujuan, dua hedonis tidak berorientasi tujuan, dan Attractiveness valensi murni."], ref: "Tabel 2.7"},
   {q: "Mengapa sebagian butir dibalik?", a: ["Posisi kata positif diacak agar responden membaca setiap butir. Pada 13 butir kata positifnya di kiri, sehingga setelah transformasi ke −3 sampai +3 nilainya dibalik agar +3 selalu berarti paling positif."], ref: "2.16.2, 3.12.6"},
   {q: "Bagaimana cara menghitung skor satu skala?", a: ["Ubah jawaban 1–7 menjadi −3 sampai +3 (jawaban dikurangi 4), balik butir yang kata positifnya di kiri, hitung rata-rata butir skala itu untuk tiap responden, lalu rata-ratakan antarresponden. Hitung juga simpangan baku dan Cronbach's alpha."], ref: "2.16.2, 3.12.6"},
   {q: "Apa arti Cronbach's alpha dan batasnya?", a: ["Ukuran konsistensi internal butir dalam satu skala, dihitung dari varians tiap butir dan varians total skor skala. Nilai di atas 0,7 umumnya dianggap konsisten. Alpha bisa negatif bila rata-rata kovarians antarbutir negatif, artinya butir-butir tidak bergerak searah."], ref: "2.16.2, 4.4"},
   {q: "Bagaimana membaca benchmark?", a: ["Rata-rata skala dibandingkan batas bawah kategori pada Tabel 3.24. Misalnya Perspicuity 1,94 melewati batas Excellent 1,90; Attractiveness 1,64 di atas Good 1,52 tetapi di bawah Excellent 1,75, jadi Good. Excellent berarti termasuk 10% hasil terbaik dari 246 produk dalam data benchmark."], ref: "2.16.3, Tabel 3.24, Tabel 4.10"},
   {q: "Mengapa memakai benchmark 2017, padahal ada pembaruan?", a: ["Data benchmark memang diperbarui berkala (Schrepp, 2023), tetapi penelitian ini memakai batas kategori yang dipublikasikan dalam artikel Schrepp et al. (2017) agar sumbernya dapat dirujuk dan diperiksa. Ini dinyatakan eksplisit di 2.16.3."], ref: "2.16.3"},
   {q: "Apakah UEQ versi Indonesia valid?", a: ["Dikembangkan Santoso et al. (2016) dengan proses terjemahan dan terjemahan balik, lalu dipakai untuk mengukur pengalaman pengguna e-learning mahasiswa. Penelitian ini memakai 26 butir versi tersebut tanpa mengubah susunan kata dan urutan kiri-kanan."], ref: "2.16.3, 4.1.3"}
  ]
 },
 {
  id: "s-objek", judul: "Bab III: objek, lokasi, sumber data, pengumpulan data", ref: "3.2–3.4, Tabel 3.1–3.2",
  isi: [
   {p: "Objek penelitian: aplikasi web untuk monitoring, pengolahan, klasifikasi, dan rekomendasi berdasarkan data indikator kualitas udara. Perangkat IoT hanya data provider (Tabel 3.1: ruang lingkup objek)."},
   {p: "Lokasi: Lab. DSK Jurusan Teknik Elektro UNRI, dengan tiga alasan: (1) dipakai belajar mengajar mahasiswa Teknik Elektro, jurusan yang menaungi Prodi S1 Teknik Informatika, sehingga ada pengguna yang merasakan langsung udara ruangan dan dapat menjadi responden; (2) ada alat laboratorium, mewakili ruang praktikum, bukan hanya kelas biasa; (3) belum memiliki AC, sehingga udara tidak dikendalikan pendingin dan efek membuka atau menutup pintu dan jendela dapat diamati. Ruangan kadang penuh dan dimasuki dengan alas kaki."},
   {tabel: {kepala: ["Data", "Sumber", "Keterangan"], baris: [
     ["ppm CO₂, NH₃, CO, H₂", "Perangkat IoT", "Estimasi konsentrasi (indikator relatif)"],
     ["timestamp", "Perangkat IoT", "Format YYYY-MM-DD HH:MM:SS"],
     ["device_id", "Perangkat IoT", "Harus terdaftar (AIR-001)"],
     ["Data historis", "Basis data aplikasi", "Riwayat dan audit trail"],
     ["Jawaban UEQ", "Mahasiswa yang belajar di Lab. DSK", "26 butir skala 1–7 lewat halaman Kuesioner"]]}},
   {ol: [
     "Observasi data sensor: format, interval, dan penyimpanan data yang diterima aplikasi (tanpa mengamati proses sensor).",
     "Wawancara calon pengguna: informasi yang perlu tampil, bentuk tampilan, bentuk rekomendasi yang mudah dipahami.",
     "Studi literatur: jurnal, buku, dokumentasi teknis tentang IAQ, IoT, web, klasifikasi ambang, rule-based.",
     "Dokumentasi data pengujian: ppm, waktu, kategori, rekomendasi.",
     "Kuesioner UEQ 26 butir setelah responden memakai aplikasi; purposive sampling; nama opsional."]}
  ],
  qa: [
   {q: "Apa objek penelitian Anda?", a: ["Aplikasi web untuk monitoring, pengolahan, klasifikasi, dan rekomendasi tindakan preventif berbasis data indikator kualitas udara ruangan. Perangkat IoT bukan objek, hanya penyedia data."], ref: "3.2, Tabel 3.1"},
   {q: "Mengapa memilih Lab. DSK sebagai ruang uji?", a: ["Tiga alasan di 3.2: ruangannya dipakai belajar mengajar mahasiswa Teknik Elektro sehingga ada pengguna yang dapat menjadi responden; berisi alat laboratorium sehingga mewakili ruang praktikum; dan belum memiliki AC sehingga udara tidak dikendalikan pendingin dan efek membuka atau menutup ruangan dapat diamati. Kondisi itu juga menjadi dasar pemilihan gas."], ref: "3.2"},
   {q: "Di foto dokumentasi terlihat ada AC. Bagaimana?", a: ["Naskah v20 menulis ruangan belum memiliki AC, sedangkan Gambar 4.19 memperlihatkan unit AC. Siapkan penjelasan lisan yang jujur sesuai kondisi sebenarnya, misalnya bila unit tersebut tidak berfungsi atau tidak dinyalakan saat penelitian. Jangan mengarang; bila memang ada AC yang berfungsi, sampaikan dan akui perlunya koreksi kalimat di naskah."], ref: "3.2, 4.5, Gambar 4.19"},
   {q: "Apa itu purposive sampling dan mengapa dipakai?", a: ["Pemilihan responden berdasarkan kriteria tertentu, bukan acak. Kriterianya mahasiswa Teknik Elektro yang belajar di Lab. DSK, karena merekalah yang merasakan langsung kondisi udara ruangan yang dipantau dan menjadi pengguna informasinya."], ref: "3.4 butir 5, 4.4"},
   {q: "Siapa yang diwawancara dan apa hasilnya?", a: ["Naskah menyebut wawancara dengan calon pengguna untuk mengetahui informasi yang perlu ditampilkan, bentuk tampilan, dan bentuk rekomendasi yang mudah dipahami. Narasumber dan hasil rincinya belum ditulis di naskah, jadi siapkan jawaban lisan atau catatan wawancaranya sebelum sidang."], ref: "3.4 butir 2"},
   {q: "Mengapa observasi tidak mengamati proses sensor?", a: ["Karena proses pembacaan sensor adalah lingkup penelitian IoT rekan. Observasi difokuskan pada data yang diterima aplikasi: format, interval, dan cara penyimpanan."], ref: "3.4 butir 1"},
   {q: "Apakah aplikasi bergantung pada perangkat rekan? Bagaimana menguji tanpa perangkat?", a: ["Tidak bergantung untuk pengujian fungsi: pengujian black-box mengirim data uji dengan meniru pengiriman perangkat ke endpoint yang sama. Perangkat nyata AIR-001 dipakai pada pengujian tiga kondisi ruangan."], ref: "4.2, 4.3"}
  ]
 },
 {
  id: "s-kebutuhan", judul: "Bab III: analisis kebutuhan (KF dan KNF)", ref: "3.5.1, Tabel 3.3–3.4",
  isi: [
   {tabel: {kepala: ["Kode", "Kebutuhan fungsional (ringkas)", "UC"], baris: [
     ["KF-01", "Menerima data JSON (identitas, waktu, ppm 4 gas) lewat API", "UC-01"],
     ["KF-02", "Validasi kelengkapan dan format; data tidak valid ditolak dan dicatat beserta alasan", "UC-01"],
     ["KF-03", "Klasifikasi tiap gas berdasarkan Tabel 2.3", "UC-02"],
     ["KF-04", "Kategori keseluruhan terburuk dan gas penyebab utama", "UC-02"],
     ["KF-05", "Rekomendasi dari kategori keseluruhan dengan aturan if-then", "UC-03"],
     ["KF-06", "Simpan data valid + kategori per gas, KU, penyebab, tingkat rekomendasi", "UC-01"],
     ["KF-07", "Beranda: KU, penyebab, ppm dan kategori 4 gas, rekomendasi, status koneksi, waktu pembaruan, auto-update", "UC-04"],
     ["KF-08", "Detail Ruangan: grafik per gas 1 jam/24 jam/7 hari, garis batas, statistik, proporsi kategori, 10 data terakhir", "UC-05"],
     ["KF-09", "Riwayat: filter ruangan, kategori, tanggal; pagination; unduh CSV", "UC-06"],
     ["KF-10", "Rekomendasi: saran saat ini, daftar saran per kategori, keterangan bukan diagnosis medis", "UC-07"],
     ["KF-11", "Status Perangkat: terhubung/terputus, waktu data terakhir, gas yang dipantau", "UC-08"],
     ["KF-12", "Panduan Sistem: cara kerja, isi halaman, cara baca kategori, ambang dan sumber, arti kategori, keterangan gas, dasar rekomendasi, FAQ, batasan", "UC-09"],
     ["KF-13", "Kuesioner: 26 butir 7 titik, nama opsional, validasi lengkap, simpan", "UC-10"]]}},
   {tabel: {kepala: ["Kode", "Aspek", "Isi"], baris: [
     ["KNF-01", "Aksesibilitas", "Peramban tanpa login, responsif komputer dan ponsel"],
     ["KNF-02", "Pembaruan data", "Auto-update 5 detik; terhubung bila data terakhir ≤ 30 detik"],
     ["KNF-03", "Integritas data", "Data tidak valid tidak disimpan sebagai pembacaan, tetapi dicatat dengan alasannya"],
     ["KNF-04", "Kemudahan penggunaan", "Bahasa Indonesia sehari-hari, warna kategori konsisten, penjelasan rinci di Panduan"],
     ["KNF-05", "Kemudahan pemeliharaan", "Ambang dan teks rekomendasi di berkas konfigurasi terpisah"],
     ["KNF-06", "Batasan informasi", "ppm ditampilkan sebagai indikator relatif; rekomendasi informatif, bukan diagnosis medis"]]}},
   {p: "KF-01 sampai KF-06 dijalankan backend saat perangkat mengirim data; KF-07 sampai KF-13 adalah fungsi halaman yang dibuka pengguna tanpa login."}
  ],
  qa: [
   {q: "Berapa kebutuhan sistem Anda dan dari mana asalnya?", a: ["13 kebutuhan fungsional (KF-01 sampai KF-13) dan 6 non-fungsional (KNF-01 sampai KNF-06), dirumuskan dari observasi data sensor, wawancara calon pengguna, dan studi literatur. Setiap kebutuhan diberi kode agar dapat ditelusuri ke use case dan skenario uji."], ref: "3.5.1"},
   {q: "Apa beda kebutuhan fungsional dan non-fungsional? Beri contoh.", a: ["Fungsional menyatakan apa yang dilakukan sistem, misalnya KF-03 mengklasifikasikan setiap gas. Non-fungsional menyatakan batasan dan kualitas, misalnya KNF-02 pembaruan otomatis setiap 5 detik dan KNF-05 ambang di berkas konfigurasi."], ref: "Tabel 3.3–3.4"},
   {q: "Bagaimana KNF diuji?", a: ["Sebagian lewat pengujian fungsional dan pengamatan: KNF-02 diamati saat Beranda berubah sekitar 2,4 detik setelah data dikirim dan status Terhubung diuji pada 10 dan 30 detik; KNF-03 lewat skenario validasi (data ditolak dicatat); KNF-06 lewat keberadaan pernyataan bukan diagnosis medis dan catatan indikator relatif di Beranda. KNF-04 tercermin pada skala Perspicuity UEQ. Naskah tidak menyusun pengujian khusus untuk tiap KNF, jadi jawab dengan contoh bukti tersebut."], ref: "4.1.3, 4.2.1, 4.4"},
   {q: "Mengapa batas terhubung 30 detik?", a: ["Perangkat mengirim setiap 5 detik, sehingga 30 detik setara enam kali pengiriman yang terlewat. Batas ini memberi toleransi keterlambatan jaringan tanpa terlalu lama menandai perangkat yang benar-benar berhenti. Pada pengujian ruangan, selang terlama 7 detik, jauh di bawah 30 detik."], ref: "KNF-02, 4.5"},
   {q: "Kebutuhan mana yang paling penting?", a: ["KF-03 sampai KF-05 karena merupakan inti nilai tambah: klasifikasi per gas, kategori keseluruhan dengan penyebab utama, dan rekomendasi. Tanpa KF-01, KF-02, dan KF-06, data tidak masuk dan tersimpan dengan benar."], ref: "Tabel 3.3"}
  ]
 },
 {
  id: "s-rancang", judul: "Bab III: arsitektur dan perancangan sistem", ref: "3.6–3.8",
  isi: [
   {p: "Arsitektur tiga lapisan agar fungsi terpisah secara modular dan mudah dikembangkan, dipelihara, dan diuji: IoT Layer (perangkat membaca sensor dan mengirim ppm setiap 5 detik lewat REST API; di luar lingkup), Processing Layer (inti: klasifikasi threshold-based dan rekomendasi rule-based, lalu simpan), Presentation Layer (antarmuka web: ppm real-time, kategori per gas dan keseluruhan, rekomendasi, grafik dan tabel historis, penyebab utama, status perangkat, panduan, kuesioner)."},
   {ol: [
     "Perangkat mengirim ppm 4 gas, identitas, dan waktu setiap 5 detik.",
     "Sistem memvalidasi; data tidak valid ditolak dan dicatat.",
     "Data valid disimpan.",
     "Klasifikasi tiap gas, KU, dan penyebab utama.",
     "Rekomendasi dari kategori.",
     "Hasil disimpan dan ditampilkan di dashboard."]},
   {tabel: {kepala: ["UC", "Nama", "Aktor"], baris: [
     ["UC-01", "Menerima dan Memvalidasi Data ppm («include» UC-02, UC-03)", "Perangkat IoT"],
     ["UC-02", "Menentukan Kategori Kualitas Udara", "– (include)"],
     ["UC-03", "Menghasilkan Rekomendasi Tindakan Preventif", "– (include)"],
     ["UC-04", "Melihat Dashboard Real-Time", "Pengguna"],
     ["UC-05", "Melihat Grafik Sensor", "Pengguna"],
     ["UC-06", "Melihat dan Mengekspor Riwayat Data", "Pengguna"],
     ["UC-07", "Melihat Rekomendasi Tindakan Preventif", "Pengguna"],
     ["UC-08", "Melihat Status Perangkat", "Pengguna"],
     ["UC-09", "Membaca Panduan", "Pengguna"],
     ["UC-10", "Mengisi Kuesioner UEQ", "Pengguna"]]}},
   {p: "Activity diagram (swimlane Perangkat IoT, Pengguna, Aplikasi Web): (1) penerimaan dan pengolahan data, (2) melihat Beranda dan Rekomendasi, (3) mengisi kuesioner UEQ."},
   {tabel: {kepala: ["Tabel", "Isi", "Relasi"], baris: [
     ["rooms", "Data ruangan", "1 ruangan : 0..banyak perangkat"],
     ["nodes", "Perangkat (kode AIR-001, status aktif)", "room_id boleh kosong; 1 perangkat : 0..banyak pembacaan"],
     ["sensor_logs", "ppm 4 gas, waktu perangkat dan waktu terima, kategori per gas, KU, penyebab, tingkat rekomendasi", "node_id wajib (kunci tamu)"],
     ["telemetry_rejections", "Payload ditolak, alasan, identitas pengirim", "Dicatat terpisah"],
     ["ueq_responses", "26 jawaban dan nama opsional", "Tidak berelasi"]]}},
   {p: "Wireframe tujuh halaman: Beranda, Detail Ruangan (grafik sensor), Riwayat, Panduan Sistem (dua bagian), Rekomendasi Tindakan, Status Perangkat, Kuesioner UEQ. Tampilan berbahasa sehari-hari; penjelasan teknis dikumpulkan di Panduan Sistem."}
  ],
  qa: [
   {q: "Jelaskan arsitektur sistem Anda.", a: ["Tiga lapisan. IoT Layer: perangkat membaca sensor dan mengirim JSON lewat HTTP POST ke /api/telemetry setiap 5 detik, di luar lingkup penelitian. Processing Layer: aplikasi Laravel memvalidasi, mengklasifikasikan setiap gas, menentukan KU dan penyebab utama, memilih rekomendasi, lalu menyimpan ke MySQL. Presentation Layer: tujuh halaman Livewire yang diperbarui setiap 5 detik.", "Alur ketiga lapisan ini digambarkan pada Gambar 3.1 (Arsitektur Sistem SIMKU) di subbab 3.6.3: dari perangkat ke endpoint API, ke logika klasifikasi dan basis data, lalu ke dashboard yang dibuka pengguna. Saat menjelaskan, tunjuk gambar itu dari kiri ke kanan mengikuti arah data."], ref: "3.6, Gambar 3.1"},
   {q: "Mengapa arsitektur dibagi menjadi lapisan?", a: ["Agar fungsi terpisah secara modular: perubahan pada satu lapisan, misalnya ambang di Processing Layer atau tampilan di Presentation Layer, tidak mengganggu lapisan lain, sehingga lebih mudah dikembangkan, dipelihara, dan diuji. Pembagian ini juga menegaskan batas lingkup: IoT Layer milik penelitian rekan."], ref: "3.6"},
   {q: "Siapa saja aktornya dan berapa use case?", a: ["Dua aktor: Pengguna dan Perangkat IoT, tanpa administrator. Sepuluh use case: UC-01 dipicu perangkat dan menyertakan UC-02 serta UC-03; UC-04 sampai UC-10 diakses pengguna."], ref: "3.7.2, Tabel 3.5–3.14"},
   {q: "Jelaskan skenario UC-01 beserta alur alternatifnya.", a: ["Perangkat mengirim POST berisi device_id, timestamp, dan empat nilai ppm. Sistem memeriksa JSON valid, memvalidasi atribut (lengkap, ppm angka ≥ 0, perangkat terdaftar dan aktif, format waktu benar), menjalankan UC-02 dan UC-03, menyimpan, lalu menjawab 201 berisi kategori dan rekomendasi. Alternatif: bila bukan JSON valid atau tidak lolos validasi, data tidak disimpan sebagai pembacaan, payload dan alasan dicatat di log penolakan, dan sistem menjawab 422."], ref: "Tabel 3.5"},
   {q: "Apa yang terjadi di Beranda bila perangkat belum pernah mengirim data?", a: ["Beranda menampilkan status Perangkat terputus, keterangan Belum pernah menerima data, dan pesan menunggu data tanpa kartu rekomendasi (alur 2b UC-04, Gambar 4.11)."], ref: "Tabel 3.8, 4.2.1"},
   {q: "Jelaskan ERD Anda.", a: ["Lima tabel. rooms ke nodes satu ke banyak, room_id boleh kosong. nodes ke sensor_logs satu ke banyak, node_id wajib sehingga pembacaan tidak bisa disimpan untuk perangkat tak terdaftar. telemetry_rejections menyimpan data ditolak beserta identitas pengirim, dicatat terpisah karena data ditolak bisa berasal dari perangkat yang tidak terdaftar. ueq_responses berdiri sendiri karena tidak terkait perangkat maupun pembacaan."], ref: "3.7.5, 4.1.2"},
   {q: "Mengapa kategori dan rekomendasi disimpan, bukan dihitung saat ditampilkan?", a: ["Agar setiap pembacaan menyimpan hasil olahan pada saat diterima sesuai aturan yang berlaku saat itu, sehingga riwayat dan CSV konsisten walaupun ambang kelak diubah, dan halaman tidak perlu menghitung ulang (KF-06)."], ref: "KF-06, 3.6"},
   {q: "Mengapa data ditolak perlu dicatat?", a: ["Untuk integritas dan penelusuran (KNF-03): data yang salah tidak mencemari tampilan, tetapi tetap bisa diperiksa penyebabnya, misalnya perangkat mengirim format waktu keliru."], ref: "KNF-03, 4.1.1"},
   {q: "Bagaimana wireframe berhubungan dengan implementasi?", a: ["Wireframe menjadi acuan tata letak; di 4.1.3 setiap halaman dinyatakan mengikuti wireframe-nya, dengan beberapa tambahan seperti rentang ambang di kartu gas, catatan bahwa angka ppm bukan hasil alat ukur laboratorium, tombol Grafik sensor, dan bingkai pada kartu gas terpilih."], ref: "3.8, 4.1.3"},
   {q: "Mengapa penjelasan teknis dipusatkan di halaman Panduan Sistem?", a: ["Agar halaman lain cukup menampilkan informasi inti dengan bahasa sederhana bagi pengguna awam (KNF-04), sementara pengguna yang ingin tahu cara kerja, ambang, sumber, dan batasan dapat membacanya di satu tempat."], ref: "3.8, KNF-04"}
  ]
 },
 {
  id: "s-olah", judul: "Bab III: pengolahan data indikator", ref: "3.9, Tabel 3.6",
  isi: [
   {ol: ["Terima data dari perangkat.", "Validasi.", "Klasifikasi ppm tiap gas berdasarkan ambang.", "Tentukan KU terburuk dan penyebab utama.", "Tentukan rekomendasi dari KU.", "Simpan dan tampilkan."]},
   {rumus: 'POST /api/telemetry\n{ "device_id": "AIR-001", "timestamp": "2026-05-01 10:00:00",\n  "co2_ppm": 70, "nh3_ppm": 30, "co_ppm": 55, "h2_ppm": 10 }'},
   {p: "Syarat valid: semua atribut ada, ppm angka ≥ 0, device_id terdaftar (dan aktif), timestamp YYYY-MM-DD HH:MM:SS. Klasifikasi: bulatkan dua desimal, bandingkan berurutan dengan batas eksklusif (<), KU = terburuk, penyebab = gas dengan kategori sama dengan KU (kosong bila Baik)."},
   {p: "Kategori bersifat internal aplikasi, bukan AQI, ISPU, standar WHO, atau hasil pengukuran terkalibrasi."}
  ],
  qa: [
   {q: "Jelaskan alur pengolahan dari data masuk sampai tampil.", a: ["Data JSON masuk ke /api/telemetry, divalidasi; bila lolos, setiap nilai dibulatkan dua desimal dan dibandingkan dengan ambang untuk kategori per gas, lalu diambil kategori terburuk sebagai KU dan gas penyebabnya, dipilih aturan rekomendasi sesuai KU, semuanya disimpan bersama nilai ppm, dan halaman yang polling setiap 5 detik menampilkan pembacaan terbaru."], ref: "3.9"},
   {q: "Apa saja aturan validasi data?", a: ["Semua atribut ada; co2_ppm, nh3_ppm, co_ppm, h2_ppm berupa angka tidak negatif; device_id terdaftar dan aktif; timestamp berformat YYYY-MM-DD HH:MM:SS; isi permintaan JSON yang valid. Selain itu aplikasi menolak nilai negatif dan data bukan JSON, dengan pesan bahasa Indonesia."], ref: "3.9.1, Tabel 3.5, 4.2.2"},
   {q: "Mengapa nilai negatif ditolak?", a: ["Karena ppm adalah kenaikan relatif terhadap baseline yang secara format tidak boleh negatif menurut spesifikasi data; nilai negatif menandakan data rusak atau kesalahan perangkat, sehingga ditolak dan dicatat."], ref: "3.9.1, 4.2.2"},
   {q: "Mengapa waktu di Riwayat memakai waktu server, bukan waktu perangkat?", a: ["Agar urutan data tetap benar walaupun jam perangkat bergeser. Waktu dari perangkat tetap disimpan terpisah dari waktu data diterima aplikasi."], ref: "4.1.3 butir 3, 4.2.2"},
   {q: "Apakah perangkat yang dinonaktifkan masih bisa mengirim?", a: ["Tidak. Data dari perangkat nonaktif ditolak dan dicatat, sama seperti device_id yang tidak terdaftar (Tabel 4.2 baris 4)."], ref: "Tabel 3.5, Tabel 4.2"}
  ]
 },
 {
  id: "s-rencana-uji", judul: "Bab III: rencana pengujian dan ukuran sampel UEQ", ref: "3.12, Tabel 3.17–3.24",
  isi: [
   {tabel: {kepala: ["No", "Jenis pengujian", "Isi", "Tabel"], baris: [
     ["1", "Fungsional aplikasi", "9 skenario tujuh halaman", "3.18"],
     ["2", "Validasi dan pengolahan data sensor", "5 skenario validasi + 7 kombinasi klasifikasi (+ nilai batas)", "3.19, 3.20"],
     ["3", "Rekomendasi tindakan preventif", "4 kategori → 4 saran", "3.21"],
     ["4", "Beberapa kondisi ruangan", "Normal, tertutup, berasap", "3.22"],
     ["5", "Evaluasi pengguna", "UEQ 6 skala dibandingkan benchmark", "3.23, 3.24"]]}},
   {tabel: {kepala: ["Skenario ruangan", "Kondisi", "Diamati", "Harapan"], baris: [
     ["Normal", "Ventilasi biasa, tanpa sumber tambahan", "Kategori dan ppm", "Cenderung Baik, rekomendasi sesuai"],
     ["Tertutup", "Pintu dan jendela ditutup, sirkulasi minim", "Perubahan ppm, terutama CO₂", "Naik bertahap, kategori berubah sesuai ambang"],
     ["Berasap", "Sumber asap terkontrol dekat sensor (contoh: dupa atau solder)", "Perubahan CO dan H₂", "Kategori naik, rekomendasi berubah"]]}},
   {rumus: "n = (1,96 × s / E)² = (1,96 × 1,01 / 0,4)² ≈ 24,5 → minimal 25 jawaban layak olah"},
   {p: "s = 1,01 adalah batas atas kesepakatan sedang (tingkat kesepakatan Schrepp: tinggi < 0,83; sedang 0,83–1,01; rendah > 1,01), dipilih agar tidak terlalu optimistis. E = 0,4 adalah setengah lebar interval kepercayaan 95%: skala dengan rata-rata ≥ 1,2 tetap memiliki batas bawah ≥ 0,8, sehingga tetap positif. Rumus dari Montgomery dan Runger (2014). Jawaban mencurigakan dikeluarkan dengan heuristik Schrepp (2023) sebelum dihitung."}
  ],
  qa: [
   {q: "Ada berapa skenario black-box dan apa saja?", a: ["29: 9 fungsional halaman, 5 validasi data, 7 klasifikasi, 4 nilai batas ambang (satu per gas, berisi 24 data uji), dan 4 rekomendasi. Ditambah pengujian tiga kondisi ruangan dan UEQ."], ref: "3.12, Tabel 4.6"},
   {q: "Mengapa minimal 25 responden UEQ?", a: ["Dihitung dari rumus ukuran sampel agar setengah lebar interval kepercayaan 95% rata-rata tidak lebih dari 0,4: n = (1,96 × 1,01 / 0,4)² ≈ 24,5, dibulatkan 25. Simpangan baku 1,01 dipilih konservatif, dan dengan E = 0,4 skala yang rata-ratanya 1,2 ke atas tetap terbukti positif."], ref: "3.12.6"},
   {q: "Dari mana angka 1,96?", a: ["Nilai z untuk tingkat kepercayaan 95% pada distribusi normal standar."], ref: "3.12.6"},
   {q: "Mengapa E = 0,4, bukan lebih kecil?", a: ["Karena batas positif UEQ adalah 0,8: dengan E = 0,4, rata-rata 1,2 sudah cukup untuk menyatakan positif dengan yakin. E lebih kecil membutuhkan responden jauh lebih banyak, sedangkan populasinya terbatas pada mahasiswa yang belajar di Lab. DSK. Hasilnya bahkan lebih baik: batas bawah interval terendah 1,16 (Novelty)."], ref: "3.12.6, 4.4"},
   {q: "Apa itu heuristik penyaringan jawaban UEQ?", a: ["Aturan dari Handbook UEQ (Schrepp, 2023) untuk mengeluarkan jawaban yang tidak serius: selisih nilai terbesar dan terkecil butir dalam satu skala lebih dari 3 pada tiga skala atau lebih, atau banyak butir dijawab dengan nilai yang sama. Penyaringan dilakukan sebelum menghitung skor."], ref: "3.12.6, 4.4"},
   {q: "Skenario ruangan dirancang dupa atau solder, tetapi yang dipakai rokok elektronik. Mengapa?", a: ["Tabel 3.22 menyebut dupa dan solder sebagai contoh (kata misalnya), dengan syarat sumber asap terkontrol di dekat sensor. Saat pelaksanaan dipakai rokok elektronik sekitar 30 cm dari sensor. Konsekuensinya dibahas jujur di 4.3: aerosolnya hasil pemanasan, bukan pembakaran, sehingga nilai berlabel CO bukan kadar CO sebenarnya. Siapkan alasan praktis pemilihannya secara lisan."], ref: "Tabel 3.22, 4.3"},
   {q: "Mengapa tidak ada skenario ventilasi yang berbeda-beda?", a: ["Tiga kondisi yang dipilih sudah mewakili kondisi tanpa sumber, ventilasi berkurang, dan ada sumber polutan, sehingga cukup untuk menguji apakah kategori dan rekomendasi mengikuti kondisi ruangan. Pastikan alasan ini sama dengan yang disepakati pembimbing."], ref: "3.12.5"},
   {q: "Mengapa setiap skenario hanya 5 menit?", a: ["Rencana menyebut jangka waktu tertentu; pelaksanaannya 5 menit per skenario secara berurutan. Hasil ruangan tertutup menunjukkan 5 menit kemungkinan terlalu singkat untuk menaikkan CO₂ melewati ambang, dan ini diakui sebagai keterbatasan serta saran 2 (durasi tertutup lebih lama)."], ref: "4.3, 5.2 butir 2"}
  ]
 },
 {
  id: "s-implementasi", judul: "Bab IV: hasil implementasi SIMKU", ref: "4.1, Tabel 4.1, Gambar 4.1–4.10",
  isi: [
   {p: "SIMKU dibangun sesuai rancangan 3.6–3.11 dengan Laravel, Livewire, Tailwind CSS, Chart.js, dan MySQL; dibuka lewat peramban tanpa login. Bagian utamanya (Tabel 4.1): penerimaan data, klasifikasi, rekomendasi, pengolahan UEQ (rata-rata, simpangan baku, alpha, benchmark), dan tujuh halaman. Ambang dan aturan rekomendasi disimpan sebagai pengaturan aplikasi."},
   {p: "Basis data: lima tabel sesuai ERD; saat dipasang diisi satu ruangan uji (Lab. DSK) dan satu perangkat (AIR-001)."},
   {tabel: {kepala: ["Halaman", "Isi utama hasil implementasi"], baris: [
     ["Beranda", "Ringkasan Lab. DSK, status koneksi, waktu pembaruan, kartu KU + penyebab, kartu rekomendasi, empat kartu gas (ppm, label, rentang ambang), legenda ke Panduan; tambahan: rentang ambang, catatan angka ppm bukan alat ukur laboratorium, tombol Grafik sensor"],
     ["Detail Ruangan", "Atas: kartu KU, rekomendasi, kartu gas, grafik (tombol CO₂/NH₃/CO/H₂; 1 Jam/24 Jam/7 Hari; rata-rata per interval; 3 garis ambang). Bawah: statistik rata-rata/min/maks, proporsi kategori dan jumlah pembacaan, 10 pembacaan terakhir; kartu gas terpilih berbingkai"],
     ["Riwayat", "Filter ruangan, kategori, rentang tanggal, Reset filter, Unduh CSV; ringkasan jumlah data, kondisi terburuk, sebaran kategori; tabel 20 baris per halaman; tanpa kotak pencarian teks bebas; waktu = waktu diterima server"],
     ["Rekomendasi Tindakan", "Kondisi saat ini per ruangan, tabel saran keempat kategori, pernyataan bukan diagnosis medis, tombol Dasar penyusunan saran ke Panduan"],
     ["Status Perangkat", "Kartu per perangkat: nama, ruangan, AIR-001, Terhubung/Terputus dengan penjelasan, waktu data terakhir, gas yang dipantau; tanpa rincian teknis"],
     ["Panduan Sistem", "Pengantar, cara kerja 6 langkah, isi halaman, cara membaca kategori, arti kategori, tabel ambang dan sumber, keterangan gas, dasar saran, FAQ, Batasan (3 butir)"],
     ["Kuesioner UEQ", "Penjelasan anonim dan petunjuk, nama opsional, 26 butir 7 pilihan, tombol Kirim Jawaban; tersimpan hanya bila 26 butir terisi 1–7"]]}},
   {catatan: "Data pada tangkapan layar Bab IV adalah data contoh untuk memperagakan tampilan (satu data per dua menit pukul 06.00–10.40 WIB plus data 5 detik saat pengambilan), bukan hasil pengukuran atau hasil 4.3. Tangkapan dari Chrome lebar 1.280 piksel."}
  ],
  qa: [
   {q: "Tunjukkan dan jelaskan halaman utama aplikasi Anda.", a: ["Beranda menampilkan ringkasan Lab. DSK: status koneksi dan waktu pembaruan, kartu kategori keseluruhan dengan penyebab utama, kartu rekomendasi, empat kartu gas berisi ppm, label kategori, dan rentang ambangnya, serta legenda kategori yang tertaut ke Panduan. Semuanya diperbarui otomatis setiap 5 detik."], ref: "4.1.3 butir 1, Gambar 4.1"},
   {q: "Data di tangkapan layar itu data sungguhan?", a: ["Bukan. Itu data contoh yang disusun agar melintasi keempat kategori untuk memperagakan tampilan, dan dinyatakan eksplisit di 4.1.3. Hasil pengukuran sebenarnya dengan perangkat ada di subbab 4.3 dan Tabel 4.8."], ref: "4.1.3 paragraf 2"},
   {q: "Apa saja yang ditambahkan dibanding wireframe?", a: ["Di Beranda: keterangan rentang ambang pada kartu gas, catatan bahwa angka ppm menunjukkan perubahan dibanding saat perangkat mulai menyala dan bukan hasil alat ukur laboratorium, serta tombol Grafik sensor. Di Detail Ruangan: bingkai berwarna pada kartu gas yang sedang dipilih."], ref: "4.1.3"},
   {q: "Bagaimana grafik menampilkan data 7 hari yang jumlahnya ribuan?", a: ["Grafik menampilkan rata-rata nilai per interval waktu, bukan setiap titik pembacaan, sehingga tetap terbaca untuk rentang 1 jam, 24 jam, maupun 7 hari."], ref: "4.1.3 butir 2"},
   {q: "Mengapa Riwayat tidak punya kotak pencarian?", a: ["Penelusuran data dilakukan lewat filter ruangan, kategori, dan rentang tanggal karena datanya numerik dan berurutan waktu; pencarian teks bebas tidak relevan. Skenario uji di Tabel 3.18 menyebut mencari dan memfilter; pada implementasi, pencarian diwujudkan lewat filter tersebut."], ref: "4.1.3 butir 3, Tabel 3.18"},
   {q: "Apa isi berkas CSV?", a: ["Berkas riwayat-kualitas-udara-(waktu).csv berisi waktu, ruangan, nilai ppm dan kategori keempat gas, kategori keseluruhan, penyebab utama, dan rekomendasi, hanya untuk data yang sesuai filter (UC-06, Gambar 4.15)."], ref: "Tabel 3.10, 4.2.1 butir 4"},
   {q: "Apa isi bagian Batasan di halaman Panduan?", a: ["Tiga hal yang juga menjadi batasan penelitian: nilai ppm indikator relatif terhadap kondisi saat perangkat dinyalakan, ambang batas acuan kategori aplikasi dan bukan baku mutu resmi, dan rekomendasi bukan diagnosis medis."], ref: "4.1.3 butir 6"},
   {q: "Bagaimana pengolahan UEQ di aplikasi?", a: ["Fitur pengolahan UEQ mengubah jawaban ke −3 sampai +3, membalik butir positif-kiri, lalu menghitung rata-rata, simpangan baku, Cronbach's alpha, dan kategori benchmark per skala. Hasilnya diperiksa ulang dengan UEQ Data Analysis Tool menggunakan data yang diekspor ke CSV."], ref: "Tabel 4.1, 4.4"},
   {q: "Apakah aplikasi mendukung lebih dari satu ruangan?", a: ["Rancangannya mendukung: ERD memungkinkan banyak ruangan dan perangkat, dan UC-04 alur 4a menampilkan ringkasan per ruangan bila lebih dari satu. Pada penelitian ini hanya satu ruangan dan satu perangkat yang dipakai."], ref: "Tabel 3.8, 4.1.2"}
  ]
 },
 {
  id: "s-hasil-blackbox", judul: "Bab IV: hasil pengujian black-box", ref: "4.2, Tabel 4.2–4.6, Gambar 4.11–4.18",
  isi: [
   {tabel: {kepala: ["Pengujian", "Skenario", "Valid", "Diamati di peramban"], baris: [
     ["Fungsional aplikasi (4.2.1)", "9", "9", "4"], ["Validasi data (Tabel 4.2)", "5", "5", "0"],
     ["Klasifikasi (Tabel 4.3)", "7", "7", "0"], ["Nilai batas ambang (Tabel 4.4)", "4", "4", "0"],
     ["Rekomendasi (Tabel 4.5)", "4", "4", "0"], ["Jumlah", "29", "29", "4"]]}},
   {ul: [
     "Beranda: data CO₂ 70, NH₃ 30, CO 55, H₂ 10 dikirim 10 Nov 2026 20.38.35 WIB; sekitar 2,4 detik kemudian KU berubah Baik → Tidak Sehat (penyebab CO), rekomendasi → Perlu Tindakan, tanpa muat ulang (Gambar 4.12). Tanpa data: pesan menunggu, tanpa kartu rekomendasi (Gambar 4.11).",
     "Detail Ruangan: grafik gas terpilih dengan 3 garis ambang; gas tak dikenal → CO₂. Pengamatan pertama menemukan grafik tidak berganti saat tombol gas ditekan; kode diperbaiki dan diulang (Gambar 4.13: CO 7 hari).",
     "Riwayat: filter dan Reset bekerja, kategori tak dikenal diabaikan (Gambar 4.14: 25 data Tidak Sehat); CSV sesuai filter (Gambar 4.15); 189 data, halaman 1 ke 2: Menampilkan 21 sampai 40 dari 189 data (Gambar 4.16).",
     "Status Perangkat: Terhubung pada 10 dan tepat 30 detik; Terputus pada 120 detik atau belum pernah kirim; data 20.38.50 tampil 0 detik yang lalu dengan waktu sama.",
     "Kuesioner: butir kosong atau di luar 1–7 ditolak dengan tanda merah (Gambar 4.17); 26 butir lengkap tersimpan dan muncul pesan terima kasih (Gambar 4.18)."]},
   {p: "Validasi (data dasar AIR-001, 30/20/10/5, satu atribut diubah per baris): lengkap → diterima Baik/Normal; tanpa co_ppm → 422; co2_ppm abc → 422; device_id kosong, AIR-999, atau nonaktif → ditolak; timestamp 01-05-2026 10:00 → 422; semuanya dicatat sebagai data ditolak. Tambahan: menolak ppm negatif dan non-JSON, pesan bahasa Indonesia."},
   {p: "Klasifikasi diuji dua kali: langsung pada fungsi klasifikasi dan lewat pengiriman seperti perangkat sampai tersimpan (sekaligus memeriksa kategori per gas dan tingkat rekomendasi). Nilai batas: 24 data uji (b − 0,01 dan b) semuanya sesuai."}
  ],
  qa: [
   {q: "Bagaimana hasil black-box Anda?", a: ["Seluruh 29 skenario Valid: 9 fungsional, 5 validasi, 7 klasifikasi, 4 nilai batas, 4 rekomendasi. Empat bagian tampilan juga diamati langsung di peramban dan sesuai harapan."], ref: "Tabel 4.6"},
   {q: "Bagaimana membuktikan tampilan berubah tanpa muat ulang?", a: ["Diamati di peramban: Beranda dibuka dengan data terakhir Baik, lalu data CO₂ 70, NH₃ 30, CO 55, H₂ 10 dikirim pada 20.38.35 WIB. Sekitar 2,4 detik kemudian, tanpa memuat ulang, kategori menjadi Tidak Sehat dengan penyebab CO, rekomendasi Perlu Tindakan, dan nilai gas berganti (Gambar 4.12)."], ref: "4.2.1 butir 1"},
   {q: "Mengapa 2,4 detik, padahal polling 5 detik?", a: ["Karena polling berjalan terus setiap 5 detik; data baru akan tampil pada siklus polling berikutnya, sehingga jedanya antara hampir 0 sampai sekitar 5 detik tergantung kapan data masuk relatif terhadap siklus. Pada pengamatan itu jedanya sekitar 2,4 detik."], ref: "2.8.4, 4.2.1"},
   {q: "Apa yang terjadi bila data rusak dikirim?", a: ["Server menjawab 422 dengan pesan galat berbahasa Indonesia, data tidak disimpan sebagai pembacaan sehingga tidak tampil, tetapi dicatat di log penolakan beserta alasannya."], ref: "4.1.1, Tabel 4.2"},
   {q: "Apakah ada bug yang ditemukan saat pengujian?", a: ["Ada satu, dan dilaporkan jujur: pada pengamatan pertama grafik Detail Ruangan tidak berganti saat tombol gas ditekan walaupun tombol sudah tertandai. Kesalahan pada kode grafik diperbaiki, lalu pengamatan diulang dengan hasil sesuai harapan."], ref: "4.2.1 butir 2"},
   {q: "Bagaimana status Terhubung diuji?", a: ["Dengan data terakhir 10 detik dan tepat 30 detik yang lalu (Terhubung) serta 120 detik yang lalu atau belum pernah mengirim (Terputus). Batas 30 detik ikut diuji sebagai nilai batas. Di peramban, data yang dikirim 20.38.50 tampil sebagai diterima 0 detik yang lalu dengan waktu yang sama."], ref: "4.2.1 butir 7"},
   {q: "Seluruh skenario Valid. Apakah aplikasi bebas bug?", a: ["Tidak dapat diklaim bebas bug. Valid berarti seluruh skenario yang disusun dari kebutuhan menghasilkan keluaran sesuai harapan. Pengujian black-box tidak menjamin tidak ada kesalahan di luar skenario yang diuji."], ref: "2.15, 4.2"},
   {q: "Mengapa klasifikasi diuji dua kali?", a: ["Pertama langsung pada fungsi klasifikasi untuk memastikan logikanya; kedua lewat pengiriman data seperti perangkat sampai tersimpan, untuk memastikan integrasi validasi, klasifikasi, rekomendasi, dan penyimpanan juga benar, termasuk kategori per gas dan tingkat rekomendasi yang tersimpan."], ref: "4.2.3"},
   {q: "Apakah pengujian black-box ini memakai perangkat sebenarnya?", a: ["Tidak. Data uji dikirim dengan meniru pengiriman perangkat IoT, sehingga yang diperiksa adalah fungsi aplikasi, bukan kondisi udara sebenarnya. Pengujian dengan perangkat nyata dilakukan pada subbab 4.3."], ref: "4.2"},
   {q: "Apa bukti pengujian validasi data dengan device_id tidak terdaftar?", a: ["Data dengan device_id kosong atau AIR-999 ditolak dan dicatat; data dari perangkat nonaktif juga ditolak (Tabel 4.2 baris 4). Integritas referensial di basis data juga mencegah pembacaan tersimpan untuk perangkat yang tidak ada."], ref: "Tabel 4.2, 2.13.1"}
  ]
 },
 {
  id: "s-ruang", judul: "Bab IV: pengujian tiga kondisi ruangan", ref: "4.3, Tabel 4.7–4.8",
  isi: [
   {p: "Jumat, 13 November 2026, Lab. DSK, perangkat AIR-001 kirim tiap 5 detik, aplikasi di laptop lewat WiFi, diamati di Chrome. Perangkat dinyalakan pada kondisi normal dan tidak dinyalakan ulang; Status Perangkat dipastikan Terhubung. Normal 17.45–17.50, tertutup 17.50–17.55, berasap 17.55–18.00 WIB (rokok elektronik sekitar 30 cm dari sensor). Sumber hasil: data tersimpan diekspor CSV; data tepat di jam pergantian dihitung ke skenario berikutnya; kategori dominan = yang paling sering muncul."},
   {tabel: {kepala: ["Skenario", "Data", "Kategori dominan", "Rentang ppm", "Rekomendasi", "Kesesuaian"], baris: [
     ["Normal", "60", "Baik (60/60)", "CO₂ 0,00–3,17; NH₃ 0,00–2,54; CO 0,00–5,25; H₂ 0,00–3,15", "Normal", "Sesuai"],
     ["Tertutup", "60", "Baik (60/60)", "CO₂ 0,00–13,92; NH₃ 0,00–11,13; CO 0,00–4,27; H₂ 0,00–2,56", "Normal", "Sesuai sebagian"],
     ["Berasap", "60", "Tidak Sehat (29/60)", "CO₂ 2,56–223,88; NH₃ 2,05–179,10; CO 29,24–115,48; H₂ 17,54–69,29", "Waspada, Perlu Tindakan, Segera Bertindak", "Sesuai"]]}},
   {ul: [
     "Normal: awal CO₂ 2,20, NH₃ 1,76, CO 5,07, H₂ 3,04 ppm, lalu turun ke 0,00 di akhir; semua Baik; fluktuasi kecil di sekitar baseline.",
     "Tertutup: CO₂ 0,00 sampai 17.51.54, lalu lonjakan sesaat 13,92 (17.52.04), 10,74 (17.53.19), 10,74 (17.54.19), akhir 1,34; jauh di bawah ambang Sedang 50; tidak naik bertahap seperti teori (Persily & de Jonge, 2017); NH₃ dari MQ-135 yang sama ikut naik sampai 11,13.",
     "Berasap: data pertama 17.55.04 sudah CO 115,48 dan H₂ 69,29 → Berbahaya, penyebab CO dan H₂, Segera Bertindak; mulai 17.55.39 CO₂ dan NH₃ ikut naik, puncak 223,88 dan 179,10 pada 17.58.44; 48/60 data penyebabnya mencakup CO₂ dan NH₃; kategori Sedang 7, Tidak Sehat 29, Berbahaya 24 data.",
     "Seluruh 180 data: diterima rata-rata tiap 5 detik (selang terlama 7 detik), kategori dan rekomendasi sesuai Tabel 2.3 dan 3.15."]},
   {p: "Penjelasan teori: aerosol rokok elektronik berasal dari pemanasan cairan (nikotin, partikel halus, VOC, perasa; CDC, 2024), bukan pembakaran, sehingga nilai berlabel CO 115,48 ppm bukan kadar CO sebenarnya melainkan respons sensor yang tidak selektif. Kategori naik-turun mengikuti hembusan yang tidak terus-menerus; aktivitas singkat penghasil polutan dapat menimbulkan kadar tinggi sesaat dan memerlukan ventilasi (EPA, 2026c). Kondisi berasap termasuk yang perlu dihindari menurut Permenkes 2/2023, dan saran yang tampil sejalan."}
  ],
  qa: [
   {q: "Ceritakan hasil pengujian tiga kondisi ruangan.", a: ["Tiga skenario 5 menit berurutan di Lab. DSK dengan 180 data. Normal: seluruhnya Baik dengan nilai tertinggi 5,25 ppm, rekomendasi Normal, sesuai. Tertutup: tetap Baik karena CO₂ hanya melonjak sesaat sampai 13,92 ppm, jauh di bawah 50, sehingga sesuai ambang tetapi kenaikan bertahap yang diharapkan tidak teramati, jadi sesuai sebagian. Berasap: kategori langsung Berbahaya dan berganti antara Sedang, Tidak Sehat, Berbahaya dengan rekomendasi yang mengikuti, sesuai."], ref: "4.3, Tabel 4.8"},
   {q: "Mengapa skenario ruangan tertutup hanya sesuai sebagian?", a: ["Kategori Baik yang tampil sudah benar menurut ambang karena puncak CO₂ 13,92 ppm di bawah 50 ppm, jadi tidak ada kesalahan klasifikasi. Yang tidak sesuai adalah harapan Tabel 3.22 bahwa nilai naik bertahap dan kategori berubah. CO₂ justru 0,00 hampir 2 menit lalu melonjak sesaat dan turun lagi. Penutupan 5 menit dengan jumlah penghuni saat itu kemungkinan terlalu singkat untuk menaikkan CO₂ secara berarti."], ref: "4.3"},
   {q: "Apakah skenario tertutup membuktikan aplikasi merespons CO₂?", a: ["Tidak, dan naskah mengakuinya: skenario ini belum dapat membuktikan respons aplikasi terhadap kenaikan CO₂ akibat ruangan tertutup. Lonjakan yang ada juga belum pasti CO₂ saja karena NH₃ dari sensor yang sama ikut naik. Respons aplikasi terhadap perubahan kategori dibuktikan pada skenario berasap dan pada pengujian black-box."], ref: "4.3 paragraf teori, 4.2.3"},
   {q: "Menurut teori, seharusnya bagaimana CO₂ di ruangan tertutup?", a: ["CO₂ bertambah dari pernapasan penghuni dan naik ketika pertukaran udara berkurang, dengan laju yang bergantung pada jumlah penghuni, aktivitas, volume ruangan, dan laju ventilasi (Persily & de Jonge, 2017), jadi kenaikannya bertahap. Data tidak menunjukkan pola itu."], ref: "4.3"},
   {q: "Berapa orang di ruangan saat skenario tertutup?", a: ["Naskah hanya menyebut jumlah penghuni saat pengujian tanpa angka. Siapkan jumlah sebenarnya secara lisan bila ditanya, karena faktor ini memengaruhi laju kenaikan CO₂."], ref: "4.3"},
   {q: "Rokok elektronik tidak membakar. Mengapa CO sampai 115 ppm?", a: ["Rokok elektronik memanaskan cairan menjadi aerosol (CDC, 2024), jadi angka berlabel CO itu bukan kadar karbon monoksida sebenarnya, melainkan respons MQ-2 yang tidak selektif terhadap aerosol. Hal yang sama berlaku untuk CO₂, NH₃, dan H₂ yang naik bersamaan. Lembar data MQ-135 dan MQ-2 memang menyebut kepekaan terhadap asap."], ref: "4.3"},
   {q: "Mengapa CO₂ dan NH₃ ikut naik saat berasap?", a: ["Karena cross-sensitivity: MQ-135 yang membaca CO₂ dan NH₃ juga merespons aerosol, sehingga mulai 17.55.39 keduanya naik sampai 223,88 dan 179,10 ppm. Pada 48 dari 60 data, penyebab utama mencakup CO₂ dan NH₃."], ref: "4.3, 2.5"},
   {q: "Mengapa kategori naik-turun selama skenario berasap?", a: ["Kemungkinan mengikuti hembusan aerosol yang tidak terus-menerus: kadar dekat sensor naik setelah hembusan lalu turun ketika aerosol menyebar ke ruangan. Ini sejalan dengan EPA bahwa aktivitas singkat penghasil polutan dapat menimbulkan kadar tinggi sesaat. Setiap data tetap menampilkan rekomendasi yang sesuai kategorinya."], ref: "4.3"},
   {q: "Mengapa banyak nilai 0,00 ppm?", a: ["Nilai dihitung relatif terhadap baseline saat perangkat dinyalakan pada kondisi ruangan yang sama; 0,00 berarti tidak ada kenaikan dibanding kondisi awal. Naik-turun kecil pada ruangan normal adalah fluktuasi pembacaan di sekitar baseline."], ref: "4.3, 2.5"},
   {q: "Apakah pengujian ini menilai akurasi ppm?", a: ["Tidak. Yang dinilai: apakah data diterima sekitar setiap 5 detik dan tersimpan, apakah kategori berubah mengikuti kondisi dan sesuai ambang, dan apakah rekomendasi sesuai kategori. Akurasi ppm adalah lingkup penelitian IoT."], ref: "3.12.5, 4.3"},
   {q: "Mengapa skenario dilakukan berturut-turut tanpa jeda?", a: ["Agar perangkat tidak dinyalakan ulang dan seluruh skenario memakai baseline yang sama. Konsekuensinya, kondisi akhir satu skenario menjadi awal skenario berikutnya; misalnya akhir skenario tertutup CO₂ 1,34 ppm dan CO 0,00 sebelum asap diberikan."], ref: "4.3"},
   {q: "Mengapa pengujian hanya sekali dan 15 menit?", a: ["Pengujian dirancang untuk memeriksa respons fungsional aplikasi pada tiga kondisi, bukan untuk mengukur kualitas udara ruangan secara statistik. Keterbatasan durasi dan satu ruangan diakui di 4.5, dan pengujian di beberapa ruangan dengan durasi tertutup lebih lama menjadi saran 2."], ref: "4.5, 5.2 butir 2"},
   {q: "Apa kaitan hasil berasap dengan acuan Indonesia?", a: ["Permenkes 2/2023 mensyaratkan udara dalam ruang terhindar dari paparan asap. Saran Perlu Tindakan dan Segera Bertindak yang tampil, yaitu meningkatkan ventilasi dan menghentikan sumber polutan, sejalan dengan anjuran itu, walaupun angka ppm-nya tetap indikator relatif."], ref: "4.3 paragraf akhir"}
  ]
 },
 {
  id: "s-ueq-hasil", judul: "Bab IV: hasil evaluasi UEQ", ref: "4.4, Tabel 4.9–4.11, Gambar 4.19",
  isi: [
   {p: "Pelaksanaan 10–13 November 2026. Responden mahasiswa Teknik Elektro yang belajar di Lab. DSK (purposive). Sebelum mengisi, responden memakai aplikasi: melihat Beranda, membuka grafik, memfilter dan mengunduh Riwayat, membaca Rekomendasi, membaca Panduan. Profil 27 responden yang diolah: laki-laki 18 (66,7%), perempuan 9 (33,3%), seluruhnya angkatan 2023."},
   {p: "34 jawaban masuk; 7 dikeluarkan dengan heuristik Schrepp (rentang butir > 3 pada ≥ 3 skala), sehingga 27 diolah (memenuhi minimal 25). Bukti per jawaban ada di docs/naskah/terbaru/ueq-bukti-penyaringan.csv."},
   {tabel: {kepala: ["Skala", "Rata-rata", "SD", "Alpha", "Benchmark"], baris: [
     ["Attractiveness", "1,64", "0,59", "0,12", "Good"], ["Perspicuity", "1,94", "0,45", "−0,62", "Excellent"],
     ["Efficiency", "1,54", "0,87", "0,48", "Good"], ["Dependability", "1,61", "0,64", "−0,10", "Good"],
     ["Stimulation", "1,46", "0,60", "−0,12", "Good"], ["Novelty", "1,46", "0,79", "0,30", "Excellent"]]}},
   {ul: [
     "Semua skala > 0,8 (positif); batas bawah interval 95% semua > 0,8, terendah 1,16 (Novelty).",
     "Tertinggi Perspicuity 1,94; terendah Stimulation dan Novelty 1,46.",
     "Butir tertinggi: rumit–sederhana 2,19 dan jelas–membingungkan 2,15 (Perspicuity).",
     "Butir terendah: kreatif–monoton dan bermanfaat–kurang bermanfaat 1,22; terorganisasi–berantakan 1,33; semuanya tetap positif.",
     "Alpha semua < 0,7 (−0,62 sampai 0,48), negatif pada Perspicuity, Dependability, Stimulation → rata-rata dibaca sebagai gambaran umum kesan, bukan ukuran andal per skala."]},
   {p: "Pengolahan dengan fitur UEQ aplikasi, lalu diperiksa ulang dengan UEQ Data Analysis Tool (Schrepp, 2023) dari data yang diekspor CSV. Pemeriksaan arah pembalikan: rata-rata jawaban mentah butir positif-kiri 2,44 dan butir positif-kanan 5,67; hanya 7% jawaban butir positif-kiri yang condong negatif."}
  ],
  qa: [
   {q: "Bagaimana hasil UEQ Anda?", a: ["Keenam skala positif (di atas 0,8). Dibanding benchmark, Perspicuity (1,94) dan Novelty (1,46) Excellent; Attractiveness (1,64), Efficiency (1,54), Dependability (1,61), dan Stimulation (1,46) Good. Batas bawah interval 95% setiap skala juga di atas 0,8. Catatannya, Cronbach's alpha semua skala di bawah 0,7."], ref: "4.4, Tabel 4.10"},
   {q: "Stimulation dan Novelty sama-sama 1,46, mengapa kategorinya berbeda?", a: ["Karena batas benchmark tiap skala berbeda. Novelty: Excellent mulai 1,40, jadi 1,46 Excellent. Stimulation: Excellent mulai 1,55 dan Good mulai 1,31, jadi 1,46 Good."], ref: "Tabel 3.24, Tabel 4.10"},
   {q: "Di basis data ada 34 jawaban, mengapa yang diolah 27?", a: ["Tujuh jawaban dikeluarkan dengan heuristik Handbook UEQ (Schrepp, 2023) karena selisih nilai terbesar dan terkecil butir dalam satu skala lebih dari 3 pada tiga skala atau lebih, yang menandakan jawaban tidak konsisten atau tidak serius. Tidak ada yang menjawab nilai sama pada lebih dari 15 butir. Sisa 27 memenuhi minimal 25."], ref: "3.12.6, 4.4"},
   {q: "Jawaban mana yang dikeluarkan dan apa buktinya?", a: ["Id 3, 73, 77, 86, 87, 90, dan 95; masing-masing rentangnya lebih dari 3 pada 3–4 skala. Buktinya berkas docs/naskah/terbaru/ueq-bukti-penyaringan.csv berisi 34 jawaban tanpa nama, rentang tiap skala, jumlah skala yang melanggar, dan statusnya. Perhitungan ulang dari data mentah menghasilkan 27 id yang sama."], ref: "4.4, ueq-bukti-penyaringan.csv"},
   {q: "Alpha Anda rendah bahkan negatif. Apakah hasil UEQ masih bisa dipakai?", a: ["Bisa, dengan pembacaan yang tepat dan diakui sebagai batasan keempat: jawaban butir dalam satu skala belum konsisten, sehingga rata-rata skala dibaca sebagai gambaran umum kesan responden, bukan ukuran yang andal untuk masing-masing skala. Kesimpulan bahwa penilaian umumnya positif tetap didukung oleh rata-rata butir yang semuanya positif (1,22 sampai 2,19)."], ref: "4.4, 4.5"},
   {q: "Mengapa alpha bisa negatif? Apa penyebabnya?", a: ["Alpha negatif terjadi bila kovarians rata-rata antarbutir negatif, yaitu butir dalam satu skala tidak bergerak searah antarresponden. Naskah menyebut dua kemungkinan: sebagian besar responden memberi nilai positif sehingga variasi antarresponden kecil (misalnya SD Perspicuity hanya 0,45), atau responden belum memperhatikan bahwa kata positif sebagian butir ada di kiri. Penyebab pastinya tidak dapat dipastikan dari data ini, jadi jangan menebak lebih jauh."], ref: "4.4"},
   {q: "Bagaimana memastikan alpha rendah bukan karena salah membalik butir?", a: ["Butir dan urutan kiri-kanan di formulir sama dengan versi resmi UEQ Bahasa Indonesia, dan daftar butir yang dibalik sesuai versi resmi. Data juga menunjukkan arah dibaca benar: rata-rata mentah butir positif-kiri 2,44 dan positif-kanan 5,67, hanya 7% jawaban butir positif-kiri yang condong negatif. Perhitungan juga dicek ulang dengan UEQ Data Analysis Tool."], ref: "4.4"},
   {q: "Skala mana yang tertinggi dan apa artinya bagi tujuan penelitian?", a: ["Perspicuity 1,94 (Excellent), dengan butir rumit–sederhana 2,19 dan jelas–membingungkan 2,15 tertinggi dari 26 butir. Artinya responden menilai tampilan, termasuk kategori dan saran, mudah dipahami, sejalan dengan tujuan menyajikan informasi bagi pengguna awam. UEQ tidak mengukur manfaat setiap informasi secara terpisah."], ref: "4.4, 4.5"},
   {q: "Butir terendah apa dan bagaimana menafsirkannya?", a: ["Kreatif–monoton dan bermanfaat–kurang bermanfaat (1,22), disusul terorganisasi–berantakan (1,33), semuanya tetap positif. Kreatif–monoton dikaitkan dengan tampilan sederhana yang mirip aplikasi pemantauan pada umumnya; bermanfaat dikaitkan dengan aplikasi yang baru menyampaikan informasi ketika halamannya dibuka. Tindak lanjutnya saran 3 (pemberitahuan) dan saran 5."], ref: "4.4, 5.2"},
   {q: "Butir 5 bermanfaat–kurang bermanfaat masuk Stimulation, bukan Efficiency?", a: ["Ya, sesuai pemetaan resmi UEQ (Tabel 3.23): Stimulation terdiri atas butir 5, 6, 7, dan 18. Pemetaan tidak diubah karena benchmark hanya berlaku bila struktur skala resmi dipakai."], ref: "Tabel 3.23, Tabel 4.11"},
   {q: "Apakah 27 responden cukup?", a: ["Cukup menurut perhitungan minimal 25 dari interval kepercayaan 95% dengan E = 0,4. Hasilnya bahkan lebih presisi dari yang direncanakan karena simpangan baku aktual 0,45–0,87, lebih kecil dari asumsi 1,01, dan batas bawah interval terendah 1,16."], ref: "3.12.6, 4.4"},
   {q: "Responden semuanya angkatan 2023 dan satu jurusan. Apakah bias?", a: ["Itu konsekuensi purposive sampling: hanya mahasiswa yang belajar di Lab. DSK yang merasakan langsung udara ruangan yang dipantau. Karena itu hasil belum dapat digeneralisasi ke pengguna lain (batasan ketiga), dan saran 2 dan 5 menyarankan responden dari pengguna setiap ruangan dan jumlah yang lebih banyak."], ref: "4.4, 4.5, 5.2"},
   {q: "Apakah responden memakai aplikasi dulu sebelum mengisi?", a: ["Ya. Setiap responden melihat kondisi di Beranda, membuka grafik di Detail Ruangan, memfilter dan mengunduh di Riwayat, membaca Rekomendasi, dan membaca Panduan, lalu mengisi 26 butir di halaman Kuesioner. Dokumentasinya Gambar 4.19."], ref: "4.4"}
  ]
 },
 {
  id: "s-pembahasan", judul: "Bab IV: pembahasan terhadap tujuan dan batasan", ref: "4.5",
  isi: [
   {tabel: {kepala: ["Tujuan", "Bukti", "Status"], baris: [
     ["1 Sistem real-time", "Tujuh halaman auto-update 5 detik; Beranda berubah sekitar 2 detik setelah data baru; 180 data dalam 15 menit di Lab. DSK, selang terlama 7 detik (< 30 detik)", "Tercapai"],
     ["2 Rekomendasi berbasis aturan", "Empat aturan tepat (Tabel 4.5); disimpan bersama tiap data; klasifikasi termasuk nilai batas benar (Tabel 4.3–4.4); di ruangan berubah sesuai kategori (Tabel 4.8)", "Tercapai"],
     ["3 Pengujian dan UEQ", "29 skenario Valid; 2 skenario ruangan sesuai, 1 sesuai sebagian; UEQ 6 skala positif Good–Excellent", "Tercapai dengan 2 catatan"]]}},
   {ol: [
     "ppm adalah indikator relatif terhadap baseline, bukan konsentrasi absolut; kategori menunjukkan perubahan terhadap kondisi awal.",
     "Ambang Tabel 2.3 acuan kategori aplikasi, bukan baku mutu; Tidak Sehat atau Berbahaya bukan tingkat bahaya menurut standar kesehatan.",
     "Satu ruangan (Lab. DSK, belum ber-AC), satu perangkat, responden hanya mahasiswa yang belajar di sana; belum dapat digeneralisasi.",
     "Cronbach's alpha keenam skala < 0,7; UEQ dibaca sebagai gambaran umum."]},
   {p: "Posisi terhadap penelitian terdahulu: dibanding Fikri et al. (2025), Khoeriah Utami et al. (2025), dan Wibowo et al. (2024) yang berhenti pada nilai, grafik, dan label, SIMKU menambah (1) gas penyebab utama di Beranda, Detail Ruangan, Riwayat, dan Rekomendasi, dan (2) saran tindakan preventif bertingkat mengacu EPA (2026c). Rekomendasi sengaja sederhana: tanpa analisis tren, prediksi, atau saran medis. Manfaat keduanya bagi pengguna belum diukur langsung; Perspicuity tertinggi menunjukkan tampilan dinilai mudah dipahami."}
  ],
  qa: [
   {q: "Apakah ketiga tujuan tercapai?", a: ["Ya. Tujuan 1 dan 2 tercapai. Tujuan 3 tercapai dengan dua catatan: skenario ruangan tertutup sesuai sebagian, dan konsistensi jawaban UEQ masih rendah."], ref: "4.5, 5.1"},
   {q: "Apa bukti tujuan pertama dengan perangkat nyata?", a: ["Pada pengujian tiga kondisi ruangan, aplikasi menerima 180 data dalam 15 menit atau rata-rata satu data setiap 5 detik dari perangkat AIR-001, dengan selang terlama 7 detik, masih di bawah batas 30 detik yang membuat status Terputus."], ref: "4.5 paragraf 2, Tabel 4.7"},
   {q: "Mengapa ketepatan rekomendasi bergantung pada klasifikasi?", a: ["Karena aturan rekomendasi hanya memakai kategori keseluruhan sebagai masukan. Jika klasifikasi salah, saran ikut salah. Karena itu klasifikasi diuji termasuk nilai tepat di batas ambang (Tabel 4.3 dan 4.4)."], ref: "4.5 paragraf 3"},
   {q: "Apa kelemahan penelitian Anda?", a: ["Empat batasan di 4.5: nilai ppm relatif terhadap baseline, ambang bukan baku mutu resmi, pengujian satu ruangan dan satu perangkat dengan responden terbatas, dan alpha UEQ rendah. Tambahan yang jujur: skenario tertutup belum membuktikan respons terhadap kenaikan CO₂, dan manfaat penyebab utama serta saran belum diukur langsung."], ref: "4.5"},
   {q: "Apakah gas penyebab utama dan saran terbukti bermanfaat?", a: ["Belum diukur secara langsung, dan naskah menyatakannya. Bukti tidak langsung: Perspicuity tertinggi (1,94) dan butir rumit–sederhana serta jelas–membingungkan tertinggi, sehingga tampilan termasuk kategori dan saran dinilai mudah dipahami. UEQ tidak mengukur manfaat tiap informasi secara terpisah."], ref: "4.5 paragraf akhir"},
   {q: "Apa nilai tambah Anda dibanding penelitian terdahulu, berdasarkan hasil?", a: ["Dua informasi tambahan yang terimplementasi dan teruji: gas penyebab utama yang tampil di empat halaman, dan saran tindakan preventif bertingkat untuk setiap kategori. Ditambah pengujian respons aplikasi pada kondisi ruangan nyata dan evaluasi UEQ, yang belum ada pada penelitian terdahulu."], ref: "4.5, 2.1"},
   {q: "Mengapa kategori Tidak Sehat tidak boleh dibaca sebagai berbahaya bagi kesehatan?", a: ["Karena ambangnya bukan baku mutu resmi dan nilainya indikator relatif dari sensor tidak selektif. Kategori menunjukkan seberapa besar perubahan kondisi udara dibanding kondisi awal, sebagai tanda untuk menambah ventilasi atau memeriksa sumber polutan."], ref: "4.5 batasan kedua"}
  ]
 },
 {
  id: "s-penutup", judul: "Bab V: kesimpulan dan saran", ref: "5.1, 5.2",
  isi: [
   {ol: [
     "SIMKU berhasil dibangun untuk memantau secara real-time: menerima CO₂, NH₃, CO, H₂ setiap 5 detik, menolak data tidak lengkap atau salah format, menyimpan data valid, dan menampilkan pada tujuh halaman tanpa muat ulang; di Lab. DSK 180 data dalam 15 menit.",
     "Rekomendasi berbasis aturan memetakan Baik → Normal, Sedang → Waspada, Tidak Sehat → Perlu Tindakan, Berbahaya → Segera Bertindak; empat aturan tepat dan mengikuti data terbaru; di ruangan tetap Normal saat normal dan tertutup, berubah saat berasap.",
     "29 skenario black-box Valid; pada 180 data ruangan, kategori dan rekomendasi sesuai; normal dan berasap sesuai, tertutup sesuai sebagian; UEQ 27 jawaban positif di enam skala (Perspicuity dan Novelty Excellent, empat Good), konsistensi masih rendah."]},
   {ol: [
     "Kalibrasi sensor terhadap alat ukur acuan bersama pengembang IoT agar kategori dapat dibaca sebagai kadar sebenarnya.",
     "Pengujian di beberapa ruangan dengan ukuran, penghuni, dan sumber polutan berbeda, durasi tertutup lebih lama, responden dari pengguna tiap ruangan.",
     "Fitur pemberitahuan (notifikasi peramban atau aplikasi pesan) saat kualitas udara memburuk.",
     "Parameter tambahan sesuai kemampuan perangkat (suhu, kelembapan, PM2.5) dengan ambang dari rujukan resmi.",
     "Tingkatkan manfaat dan daya tarik tampilan berdasarkan butir terendah; UEQ dengan responden lebih banyak dan penjelasan bahwa kata positif sebagian butir ada di kiri."]}
  ],
  qa: [
   {q: "Apa kesimpulan penelitian Anda?", a: ["Tiga, sesuai tujuan: (1) SIMKU berhasil memantau kualitas udara secara real-time dengan data setiap 5 detik dan tujuh halaman yang diperbarui otomatis; (2) rekomendasi berbasis aturan memetakan setiap kategori ke satu saran yang tepat dan mengikuti data terbaru; (3) 29 skenario black-box Valid, dua dari tiga skenario ruangan sesuai dan satu sesuai sebagian, serta UEQ positif di keenam skala walaupun konsistensinya rendah."], ref: "5.1"},
   {q: "Apakah kesimpulan Anda menjawab rumusan masalah?", a: ["Ya, kesimpulan 1 menjawab rumusan 1 (membangun sistem real-time), kesimpulan 2 menjawab rumusan 2 (rekomendasi berbasis aturan), dan kesimpulan 3 menjawab rumusan 3 (pengujian fungsional pada kondisi ruangan dan evaluasi pengalaman pengguna)."], ref: "1.2, 5.1"},
   {q: "Apa saran untuk penelitian berikutnya dan dari mana asalnya?", a: ["Setiap saran berasal dari batasan atau temuan: kalibrasi (dari ppm relatif), beberapa ruangan dan durasi tertutup lebih lama (dari satu ruangan dan hasil tertutup), notifikasi (dari butir bermanfaat yang rendah dan aplikasi yang pasif), parameter tambahan (dari sensor yang terbatas), dan perbaikan UEQ (dari butir terendah dan alpha rendah)."], ref: "5.2"},
   {q: "Jika diberi waktu sebulan lagi, apa yang akan Anda tambahkan?", a: ["Yang paling langsung dari hasil: mengulang skenario ruangan tertutup dengan durasi lebih lama dan penghuni lebih banyak agar respons terhadap CO₂ terbukti, serta menambah notifikasi saat kategori memburuk. Kalibrasi memerlukan kerja sama dengan sisi perangkat."], ref: "5.2 butir 2–3"},
   {q: "Mengapa notifikasi tidak dibuat sejak awal?", a: ["Lingkup aplikasi difokuskan pada penyajian kondisi, kategori, dan saran di halaman web sesuai kebutuhan KF-01 sampai KF-13. Hasil UEQ menunjukkan manfaat akan lebih terasa bila ada pemberitahuan, sehingga dijadikan saran 3."], ref: "Tabel 3.3, 4.4, 5.2 butir 3"}
  ]
 },
 {
  id: "s-kritis", judul: "Pertanyaan kritis dan jebakan penguji", ref: "Lintas bab",
  isi: [
   {p: "Pola jawaban aman: akui batasan dengan bunyi naskah, tunjukkan bukti yang ada, sebut saran yang menindaklanjutinya. Jangan menambah klaim yang tidak diuji, misalnya akurasi sensor, manfaat kesehatan, atau kinerja dengan banyak perangkat."},
   {catatan: "Bila tidak tahu, katakan bahwa hal itu di luar lingkup atau belum diuji, lalu sebut subbab batasan atau saran yang relevan. Itu lebih baik daripada menebak."}
  ],
  qa: [
   {q: "Sensornya tidak akurat, jadi aplikasi Anda tidak ada artinya, bukan?", a: ["Aplikasi tidak mengklaim akurasi konsentrasi. Fungsinya menerima, memvalidasi, mengklasifikasikan, dan menyajikan indikator perubahan kondisi udara beserta saran umum, dan fungsi itu teruji: 29 skenario Valid dan kategori naik sampai Berbahaya saat ruangan diberi asap. Begitu sensor dikalibrasi (saran 1), ambang cukup diganti di konfigurasi tanpa mengubah kode (KNF-05)."], ref: "2.5, 4.3, KNF-05, 5.2"},
   {q: "Apa kontribusi Anda sendiri, bukankah perangkat dibuat rekan?", a: ["Seluruh perangkat lunak: analisis kebutuhan, perancangan arsitektur, UML, ERD, wireframe, implementasi API, validasi, klasifikasi, rekomendasi, tujuh halaman, pengolahan UEQ, serta perancangan dan pelaksanaan pengujian black-box, pengujian ruangan, dan evaluasi UEQ. Perangkat rekan hanya mengirim angka ppm."], ref: "1.4, 3.2, Bab IV"},
   {q: "Klasifikasi Anda cuma if-else. Di mana sisi ilmiahnya?", a: ["Kesederhanaan itu disengaja dan berdasar teori: threshold-based classification dan sistem berbasis aturan dipilih karena transparan, dapat ditelusuri, ringan untuk real-time, dan dapat diverifikasi pasti. Sisi ilmiahnya ada pada dasar ambang (Solihat et al., 2026), dasar saran (EPA, AQI, Permenkes), rekayasa kebutuhan sampai pengujian yang dapat ditelusuri, dan validasi dengan black-box serta UEQ."], ref: "2.10, 2.11, 3.10.4"},
   {q: "Mengapa tidak memakai standar WHO untuk ambang?", a: ["Sama alasannya dengan Permenkes: pedoman resmi berlaku untuk konsentrasi absolut terukur dengan periode rata-rata tertentu, sedangkan data SIMKU indikator relatif setiap 5 detik. Kategori SIMKU dinyatakan bukan AQI, ISPU, atau standar WHO."], ref: "3.9.3, 2.10"},
   {q: "Kalau sensor rusak dan mengirim nilai 0 terus, apa yang terjadi?", a: ["Nilai 0 adalah angka valid, sehingga aplikasi akan menampilkan Baik. Aplikasi hanya memvalidasi format, bukan kewajaran fisik pembacaan; deteksi sensor rusak berada di sisi perangkat. Yang bisa dideteksi aplikasi adalah perangkat berhenti mengirim, lewat status Terputus setelah 30 detik."], ref: "1.4 butir 4, KNF-02"},
   {q: "Apakah aplikasi aman? Siapa saja bisa mengirim data palsu ke API?", a: ["Naskah memvalidasi bahwa device_id terdaftar dan aktif, sehingga data dari perangkat tak dikenal ditolak dan dicatat. Kode status 401 untuk kredensial tidak sah dijelaskan pada teori HTTP. Pengujian keamanan secara khusus tidak termasuk lingkup penelitian; bila ditanya lebih jauh, jelaskan mekanisme yang ada di aplikasi tanpa mengklaim sistem kebal serangan."], ref: "Tabel 3.5, 2.8.1"},
   {q: "Bagaimana jika ada ratusan perangkat? Apakah sistem kuat?", a: ["Rancangan basis data mendukung banyak ruangan dan perangkat, tetapi pengujian hanya satu ruangan dan satu perangkat, sehingga kinerja dengan banyak perangkat belum diuji dan tidak diklaim."], ref: "3.7.5, 1.4 butir 6"},
   {q: "Mengapa judul Anda Rancang Bangun, padahal ada evaluasi UEQ?", a: ["Rancang bangun mencakup perancangan dan pembangunan produk, dan dalam kerangka R&D produk perlu divalidasi. Black-box dan UEQ adalah bagian validasi produk yang dibangun, sesuai tujuan ketiga."], ref: "3.1, 1.3"},
   {q: "Apakah Anda pernah membandingkan kategori SIMKU dengan alat ukur standar?", a: ["Tidak. Itu di luar lingkup karena aplikasi tidak mengukur polutan secara terkalibrasi (batasan 5). Perbandingan dengan alat acuan menjadi bagian saran kalibrasi."], ref: "1.4 butir 5, 5.2 butir 1"},
   {q: "Bagaimana Anda tahu responden mengisi UEQ dengan jujur?", a: ["Kuesioner anonim (nama opsional), responden memakai aplikasi lebih dulu, dan jawaban yang tidak konsisten disaring dengan heuristik Schrepp sehingga 7 dari 34 jawaban dikeluarkan. Konsistensi yang tetap rendah diakui sebagai batasan."], ref: "4.4, 4.5"},
   {q: "Mengapa naskah menyebut wawancara, tetapi hasilnya tidak ada?", a: ["Naskah menyebut tujuan wawancara (informasi yang perlu tampil, bentuk tampilan, dan bentuk rekomendasi), tetapi tidak merinci narasumber dan hasilnya. Siapkan catatan wawancara dan jelaskan bagaimana hasilnya tercermin pada kebutuhan, misalnya bahasa sehari-hari (KNF-04) dan saran yang sederhana."], ref: "3.4, KNF-04"},
   {q: "Ringkas: apa saja yang belum terbukti dari penelitian ini?", a: ["Akurasi konsentrasi gas, respons aplikasi terhadap kenaikan CO₂ akibat ruangan tertutup, manfaat penyebab utama dan saran bagi pengguna secara langsung, keandalan per skala UEQ, serta kinerja pada banyak ruangan atau perangkat. Semuanya diakui di 4.3, 4.4, dan 4.5 dan sebagian dijadikan saran."], ref: "4.3–4.5, 5.2"}
  ]
 }
];

const WEBAPP = [
 {
  id: "w-gambaran", judul: "Gambaran aplikasi, teknologi, dan struktur proyek", ref: "composer.json, package.json, phpunit.xml, README.md, app/, config/, routes/",
  isi: [
   {p: "SIMKU (Sistem Monitoring Kualitas Udara Ruangan Berbasis IoT) adalah aplikasi web publik tanpa login. Aplikasi menerima data gas dari perangkat IoT lewat REST API, mengklasifikasikan kualitas udara dengan ambang per gas, memberi rekomendasi tindakan berbasis aturan, menampilkan data yang diperbarui otomatis dengan polling, dan mengumpulkan penilaian pengguna dengan kuesioner UEQ."},
   {tabel: {kepala: ["Komponen", "Teknologi (batasan versi di manifest)", "Versi terpasang"], baris: [
     ["Bahasa", "PHP ^8.3", "8.3.6"],
     ["Framework backend", "laravel/framework ^13.17", "13.34.0"],
     ["Antarmuka reaktif", "livewire/livewire ^4.4 (Alpine.js ikut dalam Livewire)", "4.4.7"],
     ["CSS", "tailwindcss ^4.0.0 lewat @tailwindcss/vite", "4.3.3"],
     ["Grafik", "chart.js ^4.4.4", "4.4.4"],
     ["Build aset", "vite ^8.0.0, laravel-vite-plugin ^3.1", "vite 8.3.2"],
     ["Ikon", "secondnetwork/blade-tabler-icons ^3.49", "3.49.0"],
     ["Pengujian dan format kode", "phpunit/phpunit ^12.5.12, laravel/pint ^1.27", "PHPUnit 12.5.37"],
     ["Basis data", "MySQL (naskah, produksi); .env.example bawaan DB_CONNECTION=sqlite; tes memakai SQLite :memory: (phpunit.xml)", "-"],
     ["Sumber data", "Perangkat IoT AIR-001 (ESP32, MQ-135, MQ-2), di luar lingkup skripsi", "-"]]}},
   {tabel: {kepala: ["Lokasi", "Isi"], baris: [
     ["routes/web.php", "Tujuh halaman publik dan halaman tersembunyi peneliti"],
     ["routes/api.php", "POST dan GET /api/telemetry, endpoint uji topologi"],
     ["app/Http/Controllers/Api/TelemetryApiController.php", "Penerimaan, validasi, klasifikasi, dan penyimpanan data"],
     ["app/Http/Controllers/", "UeqResultController (hasil kuesioner), RoomTestExportController (unduhan uji ruangan)"],
     ["app/Livewire/", "UserDashboard, RoomDetail, UserHistory, RecommendationPage, DeviceStatus, AirQualityGuide, SurveyForm (ditambah TopologyTest di luar naskah)"],
     ["app/Models/", "Room, Node, SensorLog, TelemetryRejection, UeqResponse (ditambah User dan model uji topologi)"],
     ["app/Support/", "AirQualityClassifier, Recommendation, AirQuality, Ueq, ScenarioSummary (ditambah TopologyQos)"],
     ["app/Console/Commands/", "Enam perintah artisan telemetry:* dan ueq:*"],
     ["config/", "air_quality.php, recommendations.php, ueq.php, services.php (kunci telemetry.api_key), serta config alamat halaman tersembunyi"],
     ["database/", "migrations, seeders/RoomDeviceSeeder.php, factories"],
     ["resources/", "views/livewire/*.blade.php, views/layouts/public.blade.php, js/app.js (komponen grafik), css/app.css (token Tailwind)"],
     ["tests/", "Feature (HTTP, Livewire, perintah) dan Unit (klasifikasi, rekomendasi, UEQ)"]]}},
   {catatan: "Nilai ppm adalah indikator relatif dari sensor MQ-135 dan MQ-2 terhadap baseline saat perangkat dinyalakan, bukan konsentrasi absolut hasil alat ukur referensi."}
  ],
  qa: [
   {q: "Mengapa Anda memilih Laravel?", a: ["Laravel menyediakan routing, validasi, ORM Eloquent, migration, rate limiter, logging, dan test runner dalam satu framework, sehingga API penerima data dan halaman web bisa dibangun dalam satu aplikasi PHP. Contohnya, validasi payload cukup memakai Validator::make dengan aturan seperti numeric|min:0, dan pembatasan laju cukup dengan middleware throttle:60,1 di routes/api.php.", "Ekosistemnya juga punya Livewire untuk halaman yang diperbarui otomatis tanpa harus membangun frontend terpisah."], ref: "composer.json, routes/api.php"},
   {q: "Mengapa memakai Livewire, bukan React atau Vue?", a: ["State dan logika halaman tetap di PHP. Komponen seperti UserDashboard cukup punya method render() yang mengambil data dari basis data, dan view-nya memakai atribut wire:poll.5s agar dirender ulang tiap 5 detik. Tidak perlu membuat API JSON khusus untuk frontend atau mengelola state di JavaScript.", "JavaScript hanya dipakai untuk hal yang memang perlu di peramban, yaitu grafik Chart.js lewat komponen Alpine lineChart di resources/js/app.js. Alpine sudah ikut dalam Livewire sehingga tidak ada dependensi tambahan."], ref: "app/Livewire, resources/js/app.js"},
   {q: "Versi berapa yang Anda pakai dan bagaimana memastikannya?", a: ["Batasan versi ada di composer.json (php ^8.3, laravel/framework ^13.17, livewire/livewire ^4.4) dan package.json (tailwindcss ^4.0.0, chart.js ^4.4.4, vite ^8.0.0). Versi yang benar-benar terpasang dicek dengan composer show --direct: Laravel 13.34.0, Livewire 4.4.7, PHPUnit 12.5.37; dan di node_modules: Tailwind 4.3.3, Chart.js 4.4.4, Vite 8.3.2."], ref: "composer.json, package.json"},
   {q: "Basis data apa yang dipakai, dan mengapa tes memakai SQLite?", a: ["Rancangan dan server memakai MySQL. Konfigurasi Laravel mendukung keduanya; .env.example bawaan memakai DB_CONNECTION=sqlite agar mudah dijalankan lokal.", "Tes otomatis memakai SQLite di memori (phpunit.xml: DB_CONNECTION=sqlite, DB_DATABASE=:memory:) dengan RefreshDatabase, jadi setiap kasus uji mulai dari basis data kosong dan cepat. Agar hasil sama di kedua mesin, pengelompokan waktu grafik di RoomDetail sengaja dihitung di PHP, bukan dengan fungsi tanggal SQL yang berbeda antar-dialek. Dokumen docs/pengujian-black-box.md mencatat rangkaian tes juga dijalankan ulang di MariaDB 10.11 (kompatibel MySQL) dengan hasil sama."], ref: "phpunit.xml, config/database.php"},
   {q: "Apakah aplikasi Anda real-time? Apakah memakai WebSocket?", a: ["Tidak memakai WebSocket. Pembaruan memakai polling Livewire wire:poll.5s, yaitu peramban meminta render ulang komponen setiap 5 detik, sama dengan interval kirim perangkat (send_interval_seconds = 5 di config/air_quality.php).", "Jadi data baru tampil paling lambat sekitar satu interval polling setelah tersimpan. Polling dipilih karena sederhana, tidak butuh server WebSocket terpisah, dan cukup untuk data yang datang tiap 5 detik."], ref: "resources/views/livewire/*.blade.php"},
   {q: "Jelaskan arsitektur aplikasi Anda.", a: ["Polanya MVC Laravel. Model Eloquent di app/Models mewakili tabel. Untuk API, controller TelemetryApiController menerima permintaan. Untuk halaman, peran controller diganti komponen Livewire full-page (kelas PHP di app/Livewire dan view Blade di resources/views/livewire).", "Logika domain diletakkan di kelas statis app/Support: AirQualityClassifier (klasifikasi), Recommendation (rekomendasi), AirQuality (label, warna, ikon), Ueq (skor UEQ), ScenarioSummary (ringkasan pengujian). Kelas ini dipakai bersama oleh controller, komponen, perintah artisan, dan tes. Angka dan teks yang bisa berubah disimpan di config/."], ref: "app/"},
   {q: "Mengapa logika klasifikasi diletakkan di app/Support, bukan di controller atau model?", a: ["Supaya satu sumber kebenaran dipakai di banyak tempat dan mudah diuji. AirQualityClassifier::classify dipanggil oleh TelemetryApiController, sementara AirQualityClassifier::rank dipakai komponen halaman untuk memilih kondisi terburuk. Unit test (tests/Unit/AirQualityClassifierTest.php) bisa menguji fungsi ini langsung tanpa HTTP dan tanpa basis data."], ref: "app/Support/AirQualityClassifier.php"},
   {q: "Bagaimana komponen Livewire dipetakan ke alamat halaman?", a: ["Di routes/web.php rute langsung menunjuk kelas komponen, misalnya Route::get('/', UserDashboard::class)->name('home'). Kelas komponen memakai atribut #[Layout('layouts::public')] untuk tata letak bersama (navigasi atas, footer) dan #[Title(...)] untuk judul tab, misalnya 'Beranda - SIMKU'.", "Properti publik komponen adalah state, misalnya $gas dan $range di RoomDetail, dan method render() mengembalikan view beserta datanya."], ref: "routes/web.php, app/Livewire"},
   {q: "Apa beda routes/web.php dan routes/api.php di proyek ini?", a: ["Rute web memakai middleware group web: sesi, cookie, dan pemeriksaan token CSRF. Rute api diberi awalan /api, tidak memakai sesi dan CSRF karena dipanggil perangkat, bukan peramban.", "Di bootstrap/app.php juga diatur shouldRenderJsonWhen untuk permintaan api/*, sehingga galat seperti 404 atau 429 pada API dijawab dalam JSON, bukan halaman HTML."], ref: "bootstrap/app.php, routes/"},
   {q: "Ada kelas dan tabel uji topologi yang tidak ada di naskah. Apa itu?", a: ["TopologyTest (komponen), TopologyTestController (endpoint), tabel topology_test_logs dan topology_test_devices adalah fitur tambahan untuk penelitian lain tentang topologi star dan mesh tiga perangkat. Fitur ini tersembunyi (alamat diatur TOPOLOGY_TEST_PATH) dan tidak termasuk ruang lingkup skripsi. Ia hanya memakai ulang pemeriksaan kunci API dan pesan validasi dari TelemetryApiController."], ref: "config/topology_test.php"}
  ]
 },
 {
  id: "w-alur", judul: "Alur data dari perangkat sampai layar", ref: "arduino/simku_monitor, routes/api.php, TelemetryApiController::store, app/Livewire",
  isi: [
   {ol: [
     "Perangkat (di luar lingkup skripsi): pemanasan sensor 30 detik, baseline dari rata-rata 50 pembacaan ADC, lalu setiap 5 detik menghitung ppm = max(0, ADC - baseline) x (5,0/4096) x k. CO₂ (k = 100) dan NH₃ (k = 80) dihitung dari ADC MQ-135 yang sama; CO (k = 50) dan H₂ (k = 30) dari ADC MQ-2 yang sama. Waktu diambil dari NTP (WIB) dan data belum dikirim sebelum waktu tersinkron.",
     "Perangkat mengirim HTTP POST JSON ke /api/telemetry dengan header Content-Type: application/json dan, bila dipakai, X-Api-Key.",
     "Middleware throttle:60,1 menghitung permintaan per IP; kelebihan dijawab 429.",
     "TelemetryApiController::store memeriksa kunci API (401), keabsahan JSON (422), memetakan format lama, lalu menjalankan aturan validasi (422). Setiap 422 dicatat ke tabel telemetry_rejections dan log channel telemetry.",
     "Data valid dibulatkan 2 desimal, diklasifikasikan oleh AirQualityClassifier::classify, diberi rekomendasi oleh Recommendation::forCategory, lalu disimpan dengan SensorLog::create. created_at diisi waktu server, recorded_at diisi timestamp perangkat. Server menjawab 201.",
     "Di peramban, komponen Livewire dengan wire:poll.5s meminta render ulang setiap 5 detik. render() mengambil data terbaru, Livewire memperbarui DOM, dan grafik diperbarui lewat MutationObserver di resources/js/app.js."]},
   {catatan: "Langkah 1 adalah firmware perangkat rekan. Dipahami agar dapat menjelaskan arti angka ppm, tetapi bukan objek pengujian skripsi."}
  ],
  qa: [
   {q: "Jelaskan perjalanan satu data dari sensor sampai tampil di layar.", a: ["Perangkat menghitung ppm relatif terhadap baseline lalu mengirim POST JSON ke /api/telemetry. Laravel menjalankan throttle, lalu TelemetryApiController::store memeriksa kunci API, keabsahan JSON, dan validasi. Bila valid, nilai dibulatkan, diklasifikasikan, ditentukan penyebab utama dan tingkat rekomendasinya, lalu disimpan satu baris di sensor_logs dan dijawab 201.", "Halaman yang terbuka di peramban melakukan polling tiap 5 detik. Pada polling berikutnya, render() komponen (misalnya UserDashboard) membaca latestLog setiap perangkat aktif, sehingga data baru tampil tanpa memuat ulang halaman."], ref: "TelemetryApiController::store, UserDashboard::render"},
   {q: "Waktu yang ditampilkan itu waktu perangkat atau waktu server? Mengapa?", a: ["Waktu terima server (kolom created_at). Urutan data, filter tanggal Riwayat, isi CSV, status Terhubung, dan grafik semuanya memakai created_at agar konsisten walaupun jam perangkat bergeser atau salah.", "Waktu perangkat tetap disimpan di recorded_at. Di Detail Ruangan, bila recorded_at berbeda dari created_at, waktu perangkat ditampilkan kecil sebagai keterangan tambahan. Ini diuji oleh TelemetryApiTest::test_device_timestamp_is_kept_while_created_at_is_server_time dan PublicDashboardTest::test_room_detail_shows_server_time_with_device_time_secondary."], ref: "TelemetryApiController, room-detail.blade.php"},
   {q: "Berapa jeda dari data dikirim sampai tampil di layar?", a: ["Proses di server hanya validasi, klasifikasi, dan satu INSERT. Setelah tersimpan, data muncul pada polling berikutnya, jadi paling lambat sekitar 5 detik ditambah waktu jaringan. Karena perangkat juga mengirim tiap 5 detik, layar tertinggal paling banyak sekitar satu interval dari kondisi terbaru."], ref: "wire:poll.5s, config/air_quality.php"},
   {q: "Mengapa klasifikasi dilakukan di server, bukan di perangkat?", a: ["Agar aturan klasifikasi terpusat dan dapat diubah lewat config/air_quality.php tanpa memprogram ulang perangkat. Semua perangkat diklasifikasikan dengan aturan yang sama, dan hasilnya tersimpan bersama data sehingga dapat difilter dan diekspor. Perangkat cukup mengirim angka ppm."], ref: "config/air_quality.php"},
   {q: "Mengapa kategori disimpan di tabel, bukan dihitung ulang setiap kali ditampilkan?", a: ["Kategori per gas, kategori keseluruhan, gas dominan, dan tingkat rekomendasi disimpan saat data diterima. Keuntungannya, Riwayat dapat memfilter langsung dengan where('overall_category', ...), ringkasan dapat dihitung dengan GROUP BY, dan data lama tetap mencerminkan aturan saat data itu diterima.", "Konsekuensinya, bila ambang diubah, data lama tidak diklasifikasikan ulang. Ini disengaja agar riwayat tidak berubah diam-diam."], ref: "sensor_logs, UserHistory::summary"},
   {q: "Bagaimana jika perangkat mati atau jaringan terputus?", a: ["Server tidak menerima data baru, sehingga setelah lebih dari 30 detik perangkat berstatus Terputus di halaman Perangkat, dan Beranda serta Detail Ruangan menampilkan peringatan bahwa yang tampil adalah data terakhir. Firmware hanya mencetak galat ke serial lalu mencoba lagi pada interval berikutnya; tidak ada antrean pengiriman ulang, sehingga data selama terputus memang tidak ada."], ref: "DeviceStatus, PublicDashboardTest::test_single_room_home_warns_when_data_is_stale"},
   {q: "Apakah angka ppm yang tampil adalah konsentrasi sebenarnya?", a: ["Bukan. Angka itu indikator relatif: selisih ADC terhadap baseline saat perangkat dinyalakan, dikalikan konstanta per gas mengikuti metode Solihat et al. (2026). Karena CO₂ dan NH₃ dihitung dari satu ADC MQ-135 dengan konstanta berbeda, keduanya selalu sebanding (100:80); demikian pula CO dan H₂ dari MQ-2 (50:30).", "Karena itu aplikasi menyebut nilai ppm sebagai indikator, dan halaman Panduan menjelaskan batasan ini. Ketelitian sensor di luar lingkup skripsi yang berfokus pada aplikasi web."], ref: "arduino/simku_monitor, AirQualityGuide"},
   {q: "Bagaimana halaman diperbarui tanpa memuat ulang?", a: ["Elemen dengan wire:poll.5s membuat Livewire mengirim permintaan ke endpoint update Livewire setiap 5 detik, membawa token CSRF dan snapshot state komponen. Server menjalankan render() lagi dan mengirim HTML baru, lalu Livewire hanya mengganti bagian DOM yang berubah. Navigasi antarmenu memakai wire:navigate sehingga pindah halaman juga tanpa reload penuh."], ref: "resources/views/livewire, layouts/public.blade.php"}
  ]
 },
 {
  id: "w-api", judul: "Endpoint POST /api/telemetry: payload, validasi, respons", ref: "routes/api.php, app/Http/Controllers/Api/TelemetryApiController.php, tests/Feature/TelemetryApiTest.php",
  isi: [
   {tabel: {kepala: ["Field JSON", "Aturan validasi (persis di kode)"], baris: [
     ["device_id", "required, string, Rule::exists('nodes', 'code')->where('is_active', true)"],
     ["timestamp", "required|date_format:Y-m-d H:i:s (konstanta TIMESTAMP_FORMAT)"],
     ["co2_ppm, nh3_ppm, co_ppm, h2_ppm", "required|numeric|min:0|max:999999.99"]]}},
   {p: "Contoh permintaan (data pengujian ruangan berasap): {\"device_id\": \"AIR-001\", \"timestamp\": \"2026-11-13 17:55:04\", \"co2_ppm\": 2.56, \"nh3_ppm\": 2.05, \"co_ppm\": 115.48, \"h2_ppm\": 69.29}"},
   {p: "Contoh jawaban 201: {\"status\": \"success\", \"data\": {\"id\": 123, \"device_id\": \"AIR-001\", \"recorded_at\": \"2026-11-13 17:55:04\", \"categories\": {\"co2\": \"Baik\", \"nh3\": \"Baik\", \"co\": \"Berbahaya\", \"h2\": \"Berbahaya\"}, \"overall_category\": \"Berbahaya\", \"dominant_gases\": [\"co\", \"h2\"], \"recommendation\": {\"level\": \"Segera Bertindak\", \"text\": \"Segera tingkatkan ventilasi, ...\"}}}"},
   {p: "Contoh jawaban 422: {\"status\": \"error\", \"errors\": {\"co2_ppm\": [\"co2_ppm (CO₂) harus berupa angka.\"]}}"},
   {tabel: {kepala: ["Kode", "Kapan"], baris: [
     ["201 Created", "Data valid dan tersimpan"],
     ["401 Unauthorized", "TELEMETRY_API_KEY diisi dan header X-Api-Key tidak cocok; pesan 'API key tidak valid atau tidak disertakan.'"],
     ["422 Unprocessable Content", "JSON rusak atau validasi gagal; dicatat ke telemetry_rejections"],
     ["429 Too Many Requests", "Lebih dari 60 permintaan per menit dari IP yang sama"],
     ["200 OK (GET)", "GET /api/telemetry: {status, recent_logs} berisi 10 data terakhir"]]}},
   {ul: [
     "Pesan validasi berbahasa Indonesia ada di konstanta VALIDATION_MESSAGES, misalnya 'device_id.exists' => ':attribute tidak terdaftar atau tidak aktif.'",
     "Field tambahan (rssi, seq_number, hop_count, topology_type, timestamp_ms) diabaikan, tidak ditolak.",
     "Format lama (node_id, co2, nh3, co, h2) dipetakan oleh normalizeLegacyPayload ke format baru."]}
  ],
  qa: [
   {q: "Sebutkan aturan validasi setiap field dan alasannya.", a: ["device_id wajib, berupa teks, dan harus ada di kolom nodes.code dengan is_active = true, sehingga hanya perangkat terdaftar dan aktif yang diterima. timestamp wajib berformat Y-m-d H:i:s, sama dengan format strftime di firmware. Keempat nilai ppm wajib, numerik, minimal 0, dan maksimal 999999.99.", "Nilai negatif ditolak karena firmware sudah memotong selisih negatif menjadi 0, sehingga nilai negatif berarti data rusak. Batas maksimum mengikuti kapasitas kolom basis data."], ref: "TelemetryApiController::store"},
   {q: "Mengapa batas maksimum ppm 999999.99?", a: ["Kolom co2, nh3, co, dan h2 di sensor_logs bertipe decimal(8,2): 8 digit total dengan 2 di belakang koma, jadi nilai terbesar 999999.99. Validasi max:999999.99 mencegah nilai yang tidak muat di kolom sehingga tidak terjadi galat basis data atau pemotongan diam-diam."], ref: "migrasi create_sensor_logs_table"},
   {q: "Apa isi respons sukses, dan mengapa server mengembalikan hasil klasifikasi ke perangkat?", a: ["Respons 201 berisi status success, id baris, device_id, recorded_at, kategori per gas, kategori keseluruhan, daftar gas dominan, serta tingkat dan teks rekomendasi. Kode 201 dipakai karena satu sumber daya baru dibuat.", "Hasil klasifikasi dikembalikan agar perangkat dan pengembang dapat langsung memeriksa di monitor serial bahwa data diterima dan diproses dengan benar, tanpa membuka basis data."], ref: "TelemetryApiController::store"},
   {q: "Mengapa memakai 422 untuk data tidak valid, bukan 400 atau 200?", a: ["422 berarti format permintaan dapat dibaca tetapi isinya tidak memenuhi aturan, dan ini konvensi Laravel untuk galat validasi. 200 akan menyesatkan karena data tidak disimpan. Perangkat dapat membedakan 201 (berhasil), 401 (kunci salah), 422 (data salah), dan 429 (terlalu sering); firmware bahkan mencetak isi jawaban khusus untuk 422."], ref: "simku_monitor.ino, TelemetryApiController"},
   {q: "Apa yang terjadi bila isi permintaan bukan JSON yang valid?", a: ["Bila header menyatakan JSON ($request->isJson()) tetapi json_validate($request->getContent()) gagal, controller langsung memanggil rejectPayload dengan galat payload: 'Payload bukan JSON yang valid.' dan menjawab 422.", "Isi mentahnya disimpan di kunci _raw setelah dibersihkan dengan mb_scrub (UTF-8) dan dipotong 1.000 karakter (REJECTION_RAW_LENGTH). Ini diuji oleh test_malformed_json_is_rejected_with_truncated_raw_content."], ref: "TelemetryApiController::store"},
   {q: "Jelaskan kode normalizeLegacyPayload.", a: ["Fungsi ini hanya bekerja bila payload tidak punya device_id tetapi punya node_id, yaitu format firmware versi lama. node_id dianggap id baris di tabel nodes, lalu dicari kode perangkatnya dengan Node::whereKey(...)->value('code'). Karena format lama tidak membawa waktu, timestamp diisi waktu server. Kunci co2, nh3, co, h2 disalin ke co2_ppm dan seterusnya.", "Setelah itu payload tetap melewati validasi yang sama. Bila node_id tidak terdaftar, device_id tidak terisi sehingga ditolak 422 (test_legacy_format_with_unknown_node_is_rejected_and_logged)."], ref: "TelemetryApiController::normalizeLegacyPayload"},
   {q: "Apakah field tambahan pada payload membuat data ditolak?", a: ["Tidak. Validator hanya memeriksa field yang terdaftar di aturan, dan SensorLog::create hanya mengisi kolom yang dipilih controller. Field seperti rssi, seq_number, hop_count, topology_type, atau timestamp_ms diabaikan. Ini diuji oleh test_device_running_topology_firmware_is_accepted_with_extra_fields, sehingga perangkat yang memakai firmware uji topologi tetap bisa mengirim ke endpoint utama."], ref: "TelemetryApiTest"},
   {q: "Apa fungsi GET /api/telemetry?", a: ["Untuk pemeriksaan cepat: TelemetryApiController::index mengembalikan status success dan recent_logs berisi 10 baris terbaru (SensorLog::latest()->take(10)). Bila kunci API diaktifkan, GET ini juga wajib membawa X-Api-Key. Rute GET tidak memakai middleware throttle, hanya POST yang dibatasi."], ref: "routes/api.php, TelemetryApiController::index"},
   {q: "Mengapa memakai Validator::make di controller, bukan Form Request?", a: ["Karena alur kegagalannya khusus: sebelum validasi payload harus dipetakan dari format lama, dan saat gagal data harus dicatat ke telemetry_rejections dan log, lalu dijawab dengan format JSON sendiri ({status: error, errors}). Dengan Validator::make semua langkah itu terlihat berurutan di satu method store. Form Request bisa dipakai juga, tetapi penanganan gagalnya harus ditimpa sehingga alurnya tersebar."], ref: "TelemetryApiController::store"},
   {q: "Bagaimana timestamp perangkat diubah menjadi tanggal di basis data?", a: ["Setelah lolos date_format, nilai diparse dengan Carbon::createFromFormat(self::TIMESTAMP_FORMAT, $input['timestamp']) dan disimpan ke recorded_at. Zona waktu aplikasi adalah Asia/Jakarta (APP_TIMEZONE), sama dengan zona WIB yang dipakai firmware saat sinkronisasi NTP."], ref: "TelemetryApiController::store, config/app.php"}
  ]
 },
 {
  id: "w-penolakan", judul: "Pencatatan penolakan, kunci API, pembatasan laju, dan registrasi perangkat", ref: "TelemetryApiController::rejectPayload, boundedPayload, rejectInvalidApiKey; config/services.php; config/logging.php; database/seeders/RoomDeviceSeeder.php",
  isi: [
   {ul: [
     "rejectPayload: menyimpan TelemetryRejection (device_id, payload, errors) dan menulis Log::channel('telemetry')->warning('Data telemetri ditolak.'), lalu menjawab 422.",
     "Channel telemetry (config/logging.php): driver daily, file storage/logs/telemetry-YYYY-MM-DD.log, level warning, disimpan LOG_DAILY_DAYS hari (bawaan 14).",
     "boundedPayload: hanya 11 kunci yang dikenal (REJECTION_KEYS: device_id, timestamp, co2_ppm, nh3_ppm, co_ppm, h2_ppm, node_id, co2, nh3, co, h2); nilai bukan skalar diubah ke JSON; teks dipotong 255 karakter (REJECTION_VALUE_LENGTH).",
     "Kunci API: config services.telemetry.api_key dari TELEMETRY_API_KEY. Kosong berarti tanpa autentikasi. Bila diisi, dibandingkan dengan header X-Api-Key memakai hash_equals; gagal dijawab 401 dan tidak dicatat sebagai penolakan.",
     "Pembatasan laju: throttle:60,1 pada POST /api/telemetry, yaitu 60 permintaan per 1 menit per kombinasi domain dan IP; kelebihan dijawab 429 dengan header Retry-After.",
     "Registrasi perangkat: tidak ada pendaftaran otomatis. Perangkat harus sudah ada di tabel nodes dengan code = device_id dan is_active = true. RoomDeviceSeeder membuat ruangan ROOM-01 (Lab. DSK) dan perangkat AIR-001 (Perangkat IoT 1)."]}
  ],
  qa: [
   {q: "Bagaimana mencegah perangkat tak dikenal mengirim data?", a: ["Lapis pertama, device_id harus terdaftar dan aktif di tabel nodes (Rule::exists('nodes', 'code')->where('is_active', true)); selain itu dijawab 422 dengan pesan 'device_id tidak terdaftar atau tidak aktif.'. Lapis kedua, kunci API opsional lewat header X-Api-Key. Lapis ketiga, throttle 60 permintaan per menit per IP membatasi banjir permintaan."], ref: "TelemetryApiController"},
   {q: "Mengapa data yang ditolak tetap disimpan? Apakah tidak membebani basis data?", a: ["Agar kesalahan dapat ditelusuri, misalnya firmware salah format timestamp atau device_id salah ketik, tanpa mencampur data rusak dengan data pembacaan di sensor_logs. Setiap penolakan menyimpan payload dan daftar galat validasinya.", "Beban dibatasi: hanya kunci yang dikenal yang disimpan, tiap nilai dipotong 255 karakter, JSON rusak dipotong 1.000 karakter, dan throttle membatasi jumlah permintaan. Penolakan karena kunci API salah tidak dicatat sama sekali."], ref: "boundedPayload, rejectPayload"},
   {q: "Jelaskan kode boundedPayload.", a: ["Fungsi ini menelusuri REJECTION_KEYS dan hanya menyalin kunci yang ada di payload. Nilai yang bukan skalar (array atau objek) diubah menjadi teks JSON. Nilai teks dibersihkan dengan mb_scrub agar UTF-8 valid lalu dipotong 255 karakter dengan mb_substr. Hasilnya disimpan di kolom payload (JSON). Tujuannya mencegah permintaan berukuran besar atau berisi kunci acak membanjiri basis data dan log. Diuji oleh test_rejected_payload_keeps_only_known_keys_with_bounded_values."], ref: "TelemetryApiController::boundedPayload"},
   {q: "Jelaskan kode rejectInvalidApiKey. Mengapa memakai hash_equals?", a: ["Fungsi membaca config('services.telemetry.api_key'). Bila kosong, mengembalikan null artinya lolos. Bila terisi, membaca header X-Api-Key dan membandingkannya dengan hash_equals; cocok berarti null, tidak cocok berarti JSON 401.", "hash_equals membandingkan string dalam waktu konstan, sehingga penyerang tidak bisa menebak kunci karakter demi karakter dari perbedaan waktu respons (timing attack), seperti yang mungkin terjadi pada operator ==."], ref: "TelemetryApiController::rejectInvalidApiKey"},
   {q: "Mengapa penolakan 401 tidak dicatat ke telemetry_rejections?", a: ["Permintaan tanpa kunci yang benar bisa datang dari siapa saja. Bila dicatat, pihak luar dapat mengisi tabel penolakan dengan sampah. telemetry_rejections ditujukan untuk perangkat sah yang mengirim data salah format. Perilaku ini diuji oleh test_api_key_is_enforced_when_configured_without_logging_rejection."], ref: "TelemetryApiTest"},
   {q: "Mengapa batas 60 permintaan per menit?", a: ["Perangkat mengirim tiap 5 detik, yaitu 12 permintaan per menit. Batas 60 memberi ruang lima kali lipat untuk pengiriman ulang atau beberapa perangkat di balik satu IP, tetapi tetap menahan banjir permintaan. Tes test_telemetry_endpoint_is_throttled_to_sixty_requests_per_minute mengirim 60 permintaan yang semuanya 201, lalu permintaan ke-61 dijawab 429."], ref: "routes/api.php"},
   {q: "Bagaimana throttle mengenali pengirim?", a: ["Middleware ThrottleRequests Laravel, untuk pengguna yang tidak login, membuat kunci dari domain rute dan alamat IP ($route->getDomain().'|'.$request->ip()). Hitungan disimpan di cache (CACHE_STORE bawaan database). Bila server berada di belakang reverse proxy, TrustProxies perlu diatur agar IP yang terbaca adalah IP asli, bukan IP proxy."], ref: "vendor ThrottleRequests, config/cache.php"},
   {q: "Bagaimana cara mendaftarkan perangkat baru?", a: ["Tidak ada antarmuka admin. Perangkat didaftarkan dengan menambah baris di tabel nodes (code sama dengan DEVICE_ID di firmware, room_id ruangannya, is_active true), misalnya lewat seeder seperti RoomDeviceSeeder yang memakai updateOrCreate sehingga aman dijalankan berulang. Ini batasan yang disadari karena aplikasi publik tanpa login."], ref: "database/seeders/RoomDeviceSeeder.php"},
   {q: "Apa beda perangkat nonaktif dan perangkat terputus?", a: ["Nonaktif berarti is_active = false: data dari perangkat itu ditolak API (422) dan perangkatnya tidak dipakai di Beranda, Detail Ruangan, dan Rekomendasi, tetapi tetap tampil di halaman Perangkat dengan label Nonaktif. Terputus berarti perangkat aktif tetapi data terakhirnya lebih dari 30 detik lalu atau belum pernah mengirim."], ref: "DeviceStatus, UserDashboard"}
  ]
 },
 {
  id: "w-klasifikasi", judul: "Klasifikasi dan rekomendasi di kode", ref: "app/Support/AirQualityClassifier.php, app/Support/Recommendation.php, config/air_quality.php, config/recommendations.php",
  isi: [
   {tabel: {kepala: ["Gas (kunci config)", "Baik", "Sedang", "Tidak Sehat", "Berbahaya"], baris: [
     ["CO₂ (co2: [50, 100, 150])", "< 50", "50 sampai < 100", "100 sampai < 150", ">= 150"],
     ["NH₃ (nh3: [40, 80, 120])", "< 40", "40 sampai < 80", "80 sampai < 120", ">= 120"],
     ["CO (co: [20, 50, 80])", "< 20", "20 sampai < 50", "50 sampai < 80", ">= 80"],
     ["H₂ (h2: [15, 40, 60])", "< 15", "15 sampai < 40", "40 sampai < 60", ">= 60"]]}},
   {ul: [
     "category_order: ['Baik', 'Sedang', 'Tidak Sehat', 'Berbahaya']; sumber ambang: Solihat et al. (2026), DOI 10.23960/jitet.v14i1.5568 (config air_quality.source).",
     "categoryFor(gas, ppm): kategori pertama yang memenuhi ppm < batas; bila tidak ada, Berbahaya. Gas tak dikenal melempar InvalidArgumentException.",
     "classify(co2, nh3, co, h2): kategori per gas, kategori keseluruhan = peringkat tertinggi (terburuk), dominant = semua gas yang kategorinya sama dengan kategori keseluruhan, kosong bila Baik.",
     "rank(kategori): 0 (Baik) sampai 3 (Berbahaya), dipakai untuk membandingkan kategori.",
     "Sebelum klasifikasi, controller membulatkan setiap ppm dengan round(..., 2)."]},
   {tabel: {kepala: ["Kategori keseluruhan", "level", "strategies"], baris: [
     ["Baik", "Normal", "ventilasi"],
     ["Sedang", "Waspada", "ventilasi"],
     ["Tidak Sehat", "Perlu Tindakan", "ventilasi, kendali_sumber"],
     ["Berbahaya", "Segera Bertindak", "ventilasi, kendali_sumber"]]}},
   {p: "Recommendation::forCategory(kategori) mengembalikan category, level, text, dan strategies dari config recommendations.rules. Recommendation::all() mengembalikan keempat aturan sesuai urutan kategori. Disclaimer: 'Rekomendasi bersifat informatif dan bukan diagnosis medis.'"}
  ],
  qa: [
   {q: "Jelaskan kode AirQualityClassifier::categoryFor.", a: ["Fungsi mengambil daftar batas gas dari config(\"air_quality.thresholds.$gas\"), misalnya [50, 100, 150] untuk co2, dan urutan kategori dari category_order. Ia menelusuri batas satu per satu; pada batas pertama yang memenuhi $ppm < $limit, dikembalikan kategori dengan indeks yang sama. Bila tidak ada yang memenuhi, dikembalikan $order[count($limits)], yaitu Berbahaya.", "Contoh: CO₂ 70 tidak < 50 tetapi < 100, jadi indeks 1 yaitu Sedang."], ref: "AirQualityClassifier::categoryFor"},
   {q: "Bagaimana nilai yang tepat di batas ditangani?", a: ["Batas bersifat eksklusif di atas (ppm < batas), jadi nilai tepat di batas masuk kategori berikutnya: CO₂ 50 menjadi Sedang dan CO₂ 150 menjadi Berbahaya. Ini sesuai tabel ambang yang memakai rentang 'batas bawah sampai kurang dari batas atas'.", "boundaryProvider di AirQualityClassifierTest menguji 24 set data: untuk setiap batas b keempat gas, nilai b - 0,01 dan b, misalnya CO₂ 49,99 Baik dan 50 Sedang."], ref: "tests/Unit/AirQualityClassifierTest.php"},
   {q: "Bagaimana kategori keseluruhan ditentukan di kode?", a: ["Setiap kategori gas diubah ke peringkatnya dengan rank, diambil max-nya, lalu dikembalikan ke nama kategori: config('air_quality.category_order')[max(array_map(self::rank(...), $categories))]. Jadi kategori keseluruhan adalah kategori terburuk di antara empat gas.", "Alasannya, satu gas yang berbahaya sudah cukup membuat ruangan berisiko, dan rata-rata dapat menyamarkannya. Contoh: CO₂ 70 (Sedang), NH₃ 30 (Baik), CO 55 (Tidak Sehat), H₂ 10 (Baik) menghasilkan Tidak Sehat."], ref: "AirQualityClassifier::classify"},
   {q: "Bagaimana kode menentukan penyebab utama?", a: ["Dengan array_keys($categories, $overall, true), yaitu semua kunci gas yang kategorinya sama persis dengan kategori keseluruhan. Bisa lebih dari satu gas; misalnya classify(70, 30, 55, 45) menghasilkan ['co', 'h2']. Bila kategori keseluruhan Baik, daftar dikosongkan karena tidak ada penyebab yang perlu disorot.", "Di basis data disimpan sebagai teks 'co,h2' di kolom dominant_gases (null bila kosong), dan SensorLog::dominantGases() memecahnya kembali menjadi array."], ref: "AirQualityClassifier::classify, SensorLog::dominantGases"},
   {q: "Mengapa nilai dibulatkan sebelum diklasifikasikan?", a: ["Kolom basis data menyimpan 2 desimal. Bila klasifikasi memakai nilai mentah lalu disimpan setelah dibulatkan, kategori bisa tidak cocok dengan angka yang tersimpan. Contoh: 49,995 bila diklasifikasikan mentah menjadi Baik, padahal tersimpan 50,00 yang seharusnya Sedang. Dengan round lebih dulu, 49,995 menjadi 50,00 dan berkategori Sedang. Ini diuji oleh test_ppm_is_rounded_to_two_decimals_before_classification."], ref: "TelemetryApiController::store"},
   {q: "Apa syarat isi config agar klasifikasi benar?", a: ["Batas setiap gas harus urut naik dan berjumlah tiga, karena indeks batas dipetakan langsung ke indeks category_order (tiga batas untuk empat kategori). Kategori di category_order harus urut dari terbaik ke terburuk karena rank memakai posisinya. Kategori tak dikenal pada rank atau Recommendation::forCategory melempar InvalidArgumentException sehingga kesalahan konfigurasi langsung terlihat."], ref: "config/air_quality.php"},
   {q: "Bagaimana rekomendasi dipilih di kode?", a: ["Controller memanggil Recommendation::forCategory($result['overall']), yang mengambil config(\"recommendations.rules.$category\") dan menambahkan kunci category. Yang disimpan di sensor_logs hanya recommendation_level (misalnya Perlu Tindakan). Teks diambil ulang dari config saat ditampilkan lewat SensorLog::recommendation(), sehingga bila teks diperbaiki, tampilan data lama ikut memakai teks terbaru."], ref: "Recommendation::forCategory, SensorLog::recommendation"},
   {q: "Mengapa rekomendasi hanya bergantung pada kategori keseluruhan, bukan pada gas penyebab?", a: ["Rancangan memakai empat aturan, satu per kategori, agar sederhana, konsisten, dan mudah diuji. Gas penyebab tetap ditampilkan terpisah sehingga pengguna tahu sumbernya. Konsekuensinya saran bersifat umum, tidak khusus per gas; ini dicatat sebagai batasan."], ref: "config/recommendations.php"},
   {q: "Apa dasar teks dan tingkat rekomendasi?", a: ["Tindakan mengacu pada tiga strategi U.S. EPA Improving Indoor Air Quality, yaitu kendali sumber, peningkatan ventilasi, dan pembersihan udara; tiap aturan menyimpan kunci strateginya di strategies. Tingkat urgensi yang makin tegas mengikuti prinsip penyampaian AQI EPA, tetapi angka AQI tidak dipakai. Dasar ini ditampilkan di halaman Panduan (config recommendations.basis dan sources)."], ref: "config/recommendations.php"},
   {q: "Bila ambang ingin diganti, apa yang diubah dan apa dampaknya?", a: ["Cukup ubah config/air_quality.php kunci thresholds, tanpa menyentuh logika. Tabel ambang di halaman Panduan dan garis ambang di grafik ikut berubah karena dibaca dari config yang sama (AirQuality::thresholdLabel, RoomDetail::buildTrend).", "Data lama tidak diklasifikasikan ulang. Tes boundaryProvider menulis angka ambang secara eksplisit, jadi tes akan gagal dan mengingatkan bahwa perubahan perlu dicek. Bila konfigurasi di-cache, jalankan php artisan config:clear atau config:cache ulang."], ref: "config/air_quality.php, tests/Unit/AirQualityClassifierTest.php"}
  ]
 },
 {
  id: "w-db", judul: "Skema basis data dan relasi", ref: "database/migrations, app/Models",
  isi: [
   {tabel: {kepala: ["Tabel", "Kolom", "Kunci dan indeks"], baris: [
     ["rooms", "id, name, code (nullable), description (text, nullable), timestamps", "code unik"],
     ["nodes", "id, room_id (nullable), name, code, description, is_active (boolean, bawaan true), timestamps", "code unik; room_id -> rooms.id ON DELETE SET NULL"],
     ["sensor_logs", "id, node_id, co2, nh3, co, h2 (decimal 8,2), recorded_at (nullable), co2_category, nh3_category, co_category, h2_category, overall_category, dominant_gases (nullable), recommendation_level, timestamps", "node_id -> nodes.id ON DELETE CASCADE; indeks (node_id, created_at)"],
     ["telemetry_rejections", "id, device_id (nullable), payload (json), errors (json), created_at", "indeks created_at; tanpa updated_at (UPDATED_AT = null)"],
     ["ueq_responses", "id, respondent_name (nullable), answers (json, 26 butir), ip_hash (string 64, nullable), timestamps", "indeks ip_hash"]]}},
   {ul: [
     "Room: nodes() hasMany Node.",
     "Node: room() belongsTo Room; sensorLogs() hasMany SensorLog; latestLog() hasOne SensorLog ->latestOfMany(); cast is_active boolean.",
     "SensorLog: node() belongsTo Node; cast co2..h2 float dan recorded_at datetime; helper categories(), dominantGases(), recommendation().",
     "TelemetryRejection: cast payload dan errors array. UeqResponse: cast answers array; UeqResponse::hashIp().",
     "Tabel bawaan Laravel (users, sessions, cache, jobs) dan tabel uji topologi bukan bagian rancangan naskah; sessions dan cache dipakai karena SESSION_DRIVER dan CACHE_STORE bernilai database."]}
  ],
  qa: [
   {q: "Jelaskan relasi antartabel di aplikasi Anda.", a: ["Satu ruangan (rooms) memiliki banyak perangkat (nodes), dan satu perangkat memiliki banyak pembacaan (sensor_logs). Di Eloquent: Room::nodes() hasMany, Node::room() belongsTo, Node::sensorLogs() hasMany, SensorLog::node() belongsTo.", "telemetry_rejections dan ueq_responses berdiri sendiri. Penolakan sengaja tidak berelasi ke nodes karena device_id yang ditolak bisa saja tidak terdaftar."], ref: "app/Models"},
   {q: "Mengapa rooms dan nodes dipisah?", a: ["Satu ruangan dapat dipantau lebih dari satu perangkat, dan halaman disusun per ruangan. Beranda dan Rekomendasi memilih pembacaan terakhir terburuk di antara perangkat aktif dalam satu ruangan. Perangkat juga bisa dipindah ruangan cukup dengan mengubah room_id."], ref: "UserDashboard::summarizeRoom"},
   {q: "Apa beda ON DELETE CASCADE dan SET NULL pada kunci tamu Anda?", a: ["sensor_logs.node_id memakai cascadeOnDelete: bila perangkat dihapus, seluruh pembacaannya ikut terhapus sehingga tidak ada data yatim. nodes.room_id memakai nullOnDelete: bila ruangan dihapus, perangkat tetap ada dengan room_id kosong dan tampil di halaman Perangkat sebagai 'Belum ditempatkan di ruangan'. Penghapusan berantai diuji oleh SensorLogNodeRelationTest::test_deleting_a_node_removes_its_sensor_logs."], ref: "migrasi add_node_foreign_key_to_sensor_logs_table, create_rooms_and_nodes_tables"},
   {q: "Mengapa ada indeks gabungan (node_id, created_at)?", a: ["Hampir semua kueri halaman berbentuk 'data perangkat X pada rentang waktu tertentu, urut waktu': pembacaan terakhir per perangkat, grafik 1 jam sampai 7 hari, 10 data terakhir, dan ringkasan skenario. Indeks dengan node_id di depan dan created_at di belakang mempercepat kueri seperti itu, dan sekaligus mendukung kunci tamu node_id."], ref: "migrasi create_sensor_logs_table"},
   {q: "Mengapa kolom ppm bertipe decimal(8,2), bukan float?", a: ["decimal menyimpan angka desimal secara tepat, sehingga nilai 50,00 tersimpan persis 50,00 dan konsisten dengan klasifikasi yang dilakukan setelah pembulatan 2 desimal. Float dapat menyimpan nilai mendekati, misalnya 49,9999. Di model, kolom ini di-cast ke float agar mudah dihitung di PHP."], ref: "migrasi, SensorLog casts"},
   {q: "Mengapa dominant_gases disimpan sebagai teks dipisah koma?", a: ["Isinya paling banyak empat kunci gas, hanya ditulis sekali saat data diterima, dan tidak pernah dicari per gas. Teks seperti 'co,h2' paling sederhana dan sama di SQLite maupun MySQL. Secara normalisasi ini tidak atomik; tabel relasi terpisah dianggap berlebihan untuk kebutuhan ini."], ref: "SensorLog::dominantGases"},
   {q: "Untuk apa ip_hash di ueq_responses dan bagaimana dihitung?", a: ["UeqResponse::hashIp mengembalikan hash('sha256', $ip.config('app.key')), jadi yang tersimpan bukan IP asli dan sulit dibalik karena dicampur APP_KEY. Hash yang sama dipakai sebagai kunci pembatas 'survey-submit:'.$ipHash di SurveyForm. Catatan: bila APP_KEY diganti, hash untuk IP yang sama ikut berubah."], ref: "app/Models/UeqResponse.php"},
   {q: "Apa itu latestOfMany dan mengapa dipakai?", a: ["Node::latestLog() adalah relasi hasOne dengan latestOfMany(), yaitu satu baris sensor_logs dengan id terbesar per perangkat. Dengan eager loading with('latestLog'), Beranda mengambil pembacaan terakhir semua perangkat dalam satu kueri tambahan, bukan satu kueri per perangkat (masalah N+1)."], ref: "app/Models/Node.php, UserDashboard"},
   {q: "Mengapa ada banyak migrasi yang mengubah tabel, bukan satu migrasi bersih?", a: ["Aplikasi dikembangkan bertahap. Versi awal sensor_logs punya kolom indeks lama dan QoS (ku_value, rssi, hop_count, dan lain-lain). Migrasi 2026_10_23_000003_align_sensor_logs_with_thesis menghapus kolom itu dan menambah kolom kategori sesuai naskah, lalu 2026_10_24_011023 menambah kunci tamu. Riwayat migrasi dipertahankan agar basis data yang sudah berjalan di server dapat diperbarui dengan php artisan migrate tanpa dibuat ulang."], ref: "database/migrations"}
  ]
 },
 {
  id: "w-beranda", judul: "Halaman: Beranda dan Detail Ruangan (grafik)", ref: "routes/web.php, app/Livewire/UserDashboard.php, app/Livewire/RoomDetail.php, resources/js/app.js",
  isi: [
   {tabel: {kepala: ["Alamat (nama rute)", "Komponen", "Polling", "Isi utama"], baris: [
     ["/ (home)", "UserDashboard", "5 detik", "Kategori keseluruhan, penyebab utama, kartu empat gas, rekomendasi, status perangkat"],
     ["/ruangan/{room} (rooms.show)", "RoomDetail", "5 detik", "Grafik satu gas dengan garis ambang, statistik rentang, 10 data terakhir"],
     ["/riwayat (history)", "UserHistory", "5 detik", "Filter, ringkasan, tabel 20 baris per halaman, unduh CSV"],
     ["/rekomendasi (recommendations)", "RecommendationPage", "5 detik", "Kondisi saat ini per ruangan, empat aturan, disclaimer"],
     ["/perangkat (devices)", "DeviceStatus", "5 detik", "Terhubung atau Terputus, data terakhir diterima, gas dipantau"],
     ["/panduan (guide)", "AirQualityGuide", "tidak", "Cara kerja, isi halaman, cara membaca kategori, tabel ambang, gas, dasar saran, FAQ, batasan"],
     ["/kuesioner (survey)", "SurveyForm", "tidak", "26 butir UEQ skala 1 sampai 7, nama opsional"]]}},
   {p: "UserDashboard::render mengambil ruangan yang punya perangkat aktif beserta latestLog setiap perangkat aktif. summarizeRoom memilih pembacaan terakhir terburuk (berdasarkan rank), menghitung perangkat terhubung (created_at >= sekarang - 30 detik), dan waktu pembaruan terakhir. Bila tepat satu ruangan, Beranda langsung menampilkan ruangan itu (focus); bila lebih, tiap ruangan menjadi kartu."},
   {tabel: {kepala: ["Rentang (RANGES)", "Durasi", "Ukuran bucket", "Jumlah titik kira-kira"], baris: [
     ["1h (1 Jam)", "3600 detik", "60 detik", "61"],
     ["24h (24 Jam, bawaan)", "86400 detik", "900 detik (15 menit)", "97"],
     ["7d (7 Hari)", "604800 detik", "7200 detik (2 jam)", "85"]]}},
   {p: "RoomDetail memakai route model binding (Room $room), properti #[Url] gas (bawaan co2) dan range (bawaan 24h). buildTrend membaca baris dengan cursor, mengelompokkan per bucket dengan intdiv(timestamp, ukuran) x ukuran, merata-ratakan dan membulatkan 2 desimal, mengisi null untuk bucket kosong, menambah tiga garis ambang putus-putus, serta menghitung jumlah, rata-rata, minimum, maksimum, dan persentase kategori keseluruhan."}
  ],
  qa: [
   {q: "Apa yang ditampilkan Beranda dan bagaimana datanya diambil?", a: ["Komponen UserDashboard mengambil Room::query()->whereHas('nodes', aktif)->with(['nodes' => aktif dengan latestLog]). Untuk setiap ruangan, summarizeRoom menghasilkan pembacaan terburuk, kategori per gas, gas dominan, rekomendasi, jumlah perangkat, jumlah terhubung, dan waktu data terakhir.", "View menampilkan kategori keseluruhan, penyebab utama (disembunyikan bila Baik), kartu ppm dan kategori empat gas, kartu rekomendasi, serta status koneksi. Bila belum ada data, tampil pesan menunggu data tanpa rekomendasi."], ref: "UserDashboard, PublicDashboardTest"},
   {q: "Jika satu ruangan punya beberapa perangkat, data mana yang ditampilkan?", a: ["Pembacaan terakhir dari setiap perangkat aktif diambil, lalu diurutkan dengan sortByDesc berdasarkan AirQualityClassifier::rank(overall_category), dan yang pertama (terburuk) dipakai. Prinsipnya sama dengan kategori keseluruhan: yang ditonjolkan adalah kondisi paling berisiko. Ruangan dianggap terhubung bila minimal satu perangkat mengirim dalam 30 detik terakhir."], ref: "UserDashboard::summarizeRoom"},
   {q: "Mengapa Beranda langsung menampilkan detail bila hanya satu ruangan?", a: ["Pengujian memakai satu ruangan (Lab. DSK) dengan satu perangkat. Menampilkan satu kartu yang harus diklik lagi akan menambah langkah tanpa manfaat. Kode memakai 'focus' => $cards->count() === 1 ? $cards->first() : null, diuji oleh test_home_with_single_room_focuses_on_that_room. Untuk banyak ruangan, tampilan kartu dipakai (test_home_with_multiple_rooms_shows_a_card_per_room)."], ref: "UserDashboard::render"},
   {q: "Jelaskan cara grafik merata-ratakan data.", a: ["Untuk rentang terpilih, buildTrend membaca kolom created_at, overall_category, dan kolom gas terpilih sejak sekarang dikurangi durasi rentang. Setiap baris dimasukkan ke bucket dengan kunci intdiv(strtotime(created_at), ukuran) x ukuran, lalu dijumlah dan dihitung banyaknya. Nilai titik grafik adalah jumlah dibagi banyaknya, dibulatkan 2 desimal.", "Ukuran bucket dipilih agar titik grafik tidak lebih dari sekitar 120: 1 jam per 60 detik, 24 jam per 15 menit, 7 hari per 2 jam. Data tiap 5 detik selama 24 jam berarti 17.280 titik, terlalu padat untuk dibaca."], ref: "RoomDetail::buildTrend"},
   {q: "Mengapa pengelompokan waktu dilakukan di PHP, bukan GROUP BY di SQL?", a: ["Fungsi tanggal SQL berbeda antara SQLite (tes) dan MySQL (server), sehingga pengelompokan di PHP menjamin hasil yang sama di keduanya. Baris dibaca dengan cursor() dan toBase() agar hemat memori karena tidak membuat objek model untuk tiap baris.", "Kekurangannya, semua baris dalam rentang tetap dibaca. Untuk 7 hari dari satu perangkat itu sekitar 120.960 baris; masih wajar untuk skala penelitian, tetapi untuk data besar agregasi di SQL atau tabel ringkasan lebih efisien."], ref: "RoomDetail::buildTrend"},
   {q: "Bagaimana bucket tanpa data ditangani?", a: ["Bucket tanpa data diberi nilai null, bukan 0 dan bukan nilai karangan, sehingga tidak ada titik dan tooltip di waktu itu. Perlu dicatat, di resources/js/app.js dataset utama memakai spanGaps: true, jadi Chart.js menyambung garis melewati bucket kosong; celah terlihat dari tidak adanya titik, bukan dari garis yang terputus. Titik hanya digambar bila data terisi paling banyak 3 bucket, agar satu-dua pembacaan tetap terlihat."], ref: "RoomDetail::buildTrend, resources/js/app.js"},
   {q: "Bagaimana grafik diperbarui saat polling tanpa digambar ulang dari nol?", a: ["Data grafik dikirim sebagai JSON di atribut data-chart pada elemen x-ref='source' yang berada di luar wire:ignore, sedangkan canvas berada di dalam wire:ignore. Setiap polling Livewire memperbarui atribut itu; MutationObserver di komponen Alpine lineChart mendeteksinya lalu mengganti labels dan datasets dan memanggil chart.update('none') tanpa animasi.", "Objek Chart sengaja disimpan di variabel biasa, bukan di data reaktif Alpine, karena bila dibungkus proxy reaktif chart.update() berulang tanpa henti."], ref: "resources/js/app.js"},
   {q: "Apa yang terjadi bila URL diisi ?gas=xyz atau ?range=abc?", a: ["Nilai dari URL dinormalisasi di awal render() dengan setGas dan setRange: gas harus kunci di AirQuality::gases() dan range harus kunci di RANGES; selain itu kembali ke co2 dan 24h. Diuji oleh test_room_detail_unknown_gas_falls_back_to_co2. Ruangan yang tidak ada dijawab 404 oleh route model binding (test_unknown_room_returns_404)."], ref: "RoomDetail::setGas, setRange"},
   {q: "Apa saja yang ditampilkan Detail Ruangan selain grafik?", a: ["Kondisi terkini (pembacaan terakhir terburuk antarperangkat aktif) beserta penyebab dan rekomendasi, status tiap perangkat, statistik gas terpilih dalam rentang (jumlah data, rata-rata, minimum, maksimum), persentase kategori keseluruhan dalam rentang (1 desimal), dan 10 pembacaan terakhir urut created_at lalu id menurun. Garis ambang dibaca dari config sesuai gas terpilih, misalnya 'Batas Baik (50 ppm)' untuk CO₂."], ref: "RoomDetail::render, buildTrend"}
  ]
 },
 {
  id: "w-halaman", judul: "Halaman: Riwayat, Rekomendasi, Perangkat, Panduan, Kuesioner", ref: "app/Livewire/UserHistory.php, RecommendationPage.php, DeviceStatus.php, AirQualityGuide.php, SurveyForm.php",
  isi: [
   {ul: [
     "Riwayat (UserHistory): filter ruangan (?ruangan=id), kategori (?kategori=), tanggal dari dan sampai (?dari=, ?sampai=, format Y-m-d) disimpan di URL dengan #[Url(as: ..., except: '')]. Filter tanggal memakai created_at dari startOfDay sampai endOfDay. paginate(20), urut created_at lalu id menurun. Ringkasan: jumlah, kategori terburuk, sebaran per kategori.",
     "CSV Riwayat: downloadCsv dengan streamDownload, BOM UTF-8, lazy(1000), nama riwayat-kualitas-udara-YmdHis.csv, 13 kolom: waktu, ruangan, co2_ppm, nh3_ppm, co_ppm, h2_ppm, kategori_co2, kategori_nh3, kategori_co, kategori_h2, kategori_keseluruhan, penyebab_utama, rekomendasi.",
     "Rekomendasi (RecommendationPage): kondisi saat ini per ruangan (pembacaan terakhir terburuk antarperangkat aktif), empat aturan dari Recommendation::all(), dan disclaimer.",
     "Perangkat (DeviceStatus): semua perangkat urut code, termasuk yang nonaktif. Terhubung bila ada data dan created_at data terakhir >= sekarang - online_threshold_seconds (30). Menampilkan ruangan, kode, waktu data terakhir (diffForHumans), dan empat gas yang dipantau.",
     "Panduan (AirQualityGuide): cara kerja, isi setiap halaman, cara membaca kategori, tabel ambang dengan sitasi Solihat et al. (2026), keterangan gas, dasar saran, pertanyaan umum, batasan. Semua angka dibaca dari config.",
     "Kuesioner (SurveyForm): 26 butir dari config ueq.items, radio 1 sampai 7, nama opsional (max 100), validasi kelengkapan, maksimal 3 kiriman per jam per perangkat (MAX_PER_HOUR)."]}
  ],
  qa: [
   {q: "Bagaimana filter Riwayat bekerja dan bagaimana masukannya diamankan?", a: ["Semua filter melewati filteredQuery(). Ruangan hanya dipakai bila ctype_digit, lalu dicari node_id-nya dengan subquery Node::where('room_id', ...). Kategori hanya dipakai bila ada di AirQuality::categories(), sehingga nilai asal seperti 'Sangat Baik' diabaikan. Tanggal harus cocok regex Y-m-d dan bisa diparse Carbon; bila tidak, diabaikan.", "Karena semua kueri memakai query builder dengan parameter terikat dan nilainya disaring daftar putih, masukan dari URL tidak bisa menyisipkan SQL."], ref: "UserHistory::filteredQuery, parseDate"},
   {q: "Mengapa filter disimpan di URL?", a: ["Atribut #[Url(as: 'ruangan', except: '')] dan sejenisnya membuat filter muncul di alamat, misalnya /riwayat?kategori=Sedang&dari=2026-11-13. Tampilan terfilter bisa dibagikan, tetap ada saat halaman dimuat ulang, dan tombol kembali peramban bekerja. except: '' membuat URL tetap bersih bila filter kosong."], ref: "UserHistory"},
   {q: "Jelaskan proses unduh CSV di Riwayat.", a: ["Tombol memanggil downloadCsv() lewat wire:click. Method itu memakai filteredQuery yang sama dengan tabel sehingga isi CSV sesuai filter aktif, lalu response()->streamDownload menulis BOM UTF-8 agar terbaca rapi di Excel, baris judul 13 kolom, dan setiap baris data. Kolom waktu memakai created_at, penyebab_utama hasil implode dominantGases(), dan rekomendasi teks dari config.", "Diuji oleh test_csv_download_has_exact_header_and_filtered_rows dan test_csv_download_respects_category_and_date_filters."], ref: "UserHistory::downloadCsv"},
   {q: "Mengapa memakai streamDownload dan lazy(1000)?", a: ["Data tiap 5 detik berarti 17.280 baris per hari per perangkat. lazy(1000) mengambil data per 1.000 baris dan streamDownload langsung menulis ke output, sehingga memori server tetap kecil walaupun ekspor berisi puluhan ribu baris."], ref: "UserHistory::downloadCsv"},
   {q: "Mengapa 20 baris per halaman, dan mengapa halaman kembali ke 1 saat filter berubah?", a: ["20 baris cukup untuk satu layar tanpa membuat tabel terlalu panjang. Hook updated() memanggil resetPage() bila properti room, category, from, atau to berubah, agar pengguna tidak tertinggal di halaman 5 yang mungkin sudah tidak ada setelah filter mempersempit data. Diuji oleh test_history_paginates_twenty_rows_per_page dan test_history_pagination_is_in_indonesian."], ref: "UserHistory"},
   {q: "Bagaimana status Terhubung atau Terputus ditentukan di kode?", a: ["DeviceStatus::devices menghitung $threshold = now()->subSeconds(AirQuality::onlineThresholdSeconds()) dengan nilai config online_threshold_seconds = 30. Untuk setiap perangkat diambil data terakhir (latest created_at, lalu latest id). connected bernilai true bila data ada dan $latest->created_at->gte($threshold).", "Karena memakai gte, data tepat 30 detik lalu masih Terhubung, dan 31 detik menjadi Terputus. Perangkat yang belum pernah mengirim selalu Terputus. Diuji oleh test_device_is_connected_at_exactly_thirty_seconds dan test_device_is_disconnected_when_last_data_is_old."], ref: "DeviceStatus::devices, DeviceStatusTest"},
   {q: "Mengapa batas Terhubung 30 detik?", a: ["30 detik sama dengan enam kali interval kirim 5 detik. Satu atau dua kiriman yang gagal karena gangguan jaringan sesaat tidak langsung membuat status Terputus, tetapi perangkat yang benar-benar mati terdeteksi dalam setengah menit. Nilainya ada di config/air_quality.php sehingga bisa diubah."], ref: "config/air_quality.php"},
   {q: "Apa beda halaman Rekomendasi dengan rekomendasi di Beranda?", a: ["Beranda menampilkan satu rekomendasi sesuai kondisi saat ini. Halaman Rekomendasi menampilkan kondisi saat ini setiap ruangan sekaligus tabel lengkap empat aturan (Normal, Waspada, Perlu Tindakan, Segera Bertindak) dan disclaimer, sehingga pengguna tahu apa yang harus dilakukan pada setiap kategori. Dasar penyusunan saran ditautkan ke halaman Panduan."], ref: "RecommendationPage, RecommendationPageTest"},
   {q: "Bagaimana kuesioner divalidasi dan dibatasi?", a: ["rules() membuat aturan answers.1 sampai answers.26 berupa required, integer, between:1,7, dan respondentName nullable, string, max:100. Pesan galatnya berbahasa Indonesia, misalnya 'Pilih salah satu lingkaran pada baris ini.'.", "Setelah valid, submit() memeriksa RateLimiter::tooManyAttempts('survey-submit:'.$ipHash, 3). Bila belum, RateLimiter::hit dengan masa 3600 detik lalu jawaban disimpan sebagai integer. Kiriman keempat dalam satu jam ditolak dengan pesan 'Silakan coba lagi dalam N menit.' (test_submissions_are_rate_limited_per_ip)."], ref: "SurveyForm"},
   {q: "Mengapa Panduan dan Kuesioner tidak memakai polling?", a: ["Isi Panduan statis dari config, jadi polling hanya membuang permintaan. Pada Kuesioner, polling tidak diperlukan dan dapat mengganggu pengisian formulir. Polling hanya dipasang di halaman yang menampilkan data sensor."], ref: "air-quality-guide.blade.php, survey-form.blade.php"}
  ]
 },
 {
  id: "w-ueq", judul: "Pengolahan UEQ di kode", ref: "app/Support/Ueq.php, config/ueq.php, app/Http/Controllers/UeqResultController.php, tests/Unit/UeqTest.php",
  isi: [
   {ol: [
     "Ueq::transform: 26 jawaban 1 sampai 7 diubah menjadi nilai - 4, yaitu -3 sampai +3. Butir di ueq.reversed dibalik tandanya. Jumlah bukan 26 atau nilai di luar 1 sampai 7 melempar InvalidArgumentException.",
     "Ueq::scaleMeans: rata-rata butir setiap skala untuk satu responden.",
     "Ueq::summary: per skala, rata-rata dari rata-rata responden, simpangan baku sampel (n - 1), Cronbach's alpha, dan kategori benchmark.",
     "Ueq::itemMeans: rata-rata nilai transformasi tiap butir.",
     "Ueq::screen: menandai jawaban mencurigakan."]},
   {tabel: {kepala: ["Skala", "Butir (ueq.scales)"], baris: [
     ["Attractiveness", "1, 12, 14, 16, 24, 25"], ["Perspicuity", "2, 4, 13, 21"], ["Efficiency", "9, 20, 22, 23"],
     ["Dependability", "8, 11, 17, 19"], ["Stimulation", "5, 6, 7, 18"], ["Novelty", "3, 10, 15, 26"]]}},
   {p: "Butir terbalik (ueq.reversed): 3, 4, 5, 9, 10, 12, 17, 18, 19, 21, 23, 24, 25."},
   {rumus: "SD = akar( Σ(x - rata-rata)² / (n - 1) )\nα = k/(k - 1) x (1 - Σ varians butir / varians skor total)"},
   {tabel: {kepala: ["Skala", "Excellent >=", "Good >=", "Above Average >=", "Below Average >="], baris: [
     ["Attractiveness", "1.75", "1.52", "1.17", "0.70"], ["Perspicuity", "1.90", "1.56", "1.08", "0.64"], ["Efficiency", "1.78", "1.47", "0.98", "0.54"],
     ["Dependability", "1.65", "1.48", "1.14", "0.78"], ["Stimulation", "1.55", "1.31", "0.99", "0.50"], ["Novelty", "1.40", "1.05", "0.71", "0.30"]]}},
   {p: "Screening (config ueq.screening): mencurigakan bila selisih nilai terbesar dan terkecil butir dalam satu skala lebih dari 3 (range) pada sedikitnya 3 skala (scales), atau lebih dari 15 butir dijawab dengan nilai yang sama (same_answers). Halaman hasil kuesioner mengolah jawaban yang tidak mencurigakan secara bawaan; ?data=semua mengikutkan semuanya."}
  ],
  qa: [
   {q: "Jelaskan kode Ueq::transform.", a: ["Jawaban diubah ke list dengan array_values, harus tepat 26 (ITEM_COUNT). Setiap nilai dicek numerik, bulat, dan di antara MIN 1 dan MAX 7. Nilai dipusatkan dengan (int) $value - 4, sehingga 1 menjadi -3, 4 menjadi 0, dan 7 menjadi +3. Bila nomor butir ada di config ueq.reversed, tandanya dibalik. Hasilnya array berkunci nomor butir 1 sampai 26."], ref: "Ueq::transform"},
   {q: "Mengapa ada butir yang dibalik? Sebutkan.", a: ["Pada UEQ resmi, sebagian butir menaruh istilah positif di kiri, misalnya butir 3 'kreatif - monoton' dan butir 4 'mudah dipelajari - sulit dipelajari'. Karena skala 1 berarti istilah kiri, jawaban 1 pada butir itu justru positif. Pembalikan membuat +3 selalu berarti positif. Butirnya 3, 4, 5, 9, 10, 12, 17, 18, 19, 21, 23, 24, 25. Diuji oleh test_reversed_item_3_answer_1_becomes_plus_3."], ref: "config/ueq.php"},
   {q: "Bagaimana rata-rata skala dihitung?", a: ["Untuk setiap responden, nilai transformasi butir-butir skala dijumlah dan dibagi banyak butirnya. Rata-rata skala keseluruhan adalah rata-rata dari nilai per responden itu. Contohnya, Perspicuity memakai butir 2, 4, 13, 21. Semua jawaban netral (4) menghasilkan 0 di setiap skala dan semua jawaban terbaik menghasilkan +3 (test_all_neutral_answers_give_zero_on_every_scale, test_best_answers_give_plus_three_on_every_scale)."], ref: "Ueq::summary"},
   {q: "Jelaskan perhitungan Cronbach's alpha di kode Anda.", a: ["cronbachAlpha menghitung jumlah varians setiap butir skala (kuadrat simpangan baku sampel kolom butir antarresponden) dan varians skor total, yaitu jumlah butir skala per responden. Hasilnya k/(k - 1) x (1 - jumlah varians butir / varians total), dengan k banyak butir skala.", "Fungsi mengembalikan null bila responden kurang dari 2, butir kurang dari 2, atau varians total nol, karena rumus tidak terdefinisi. Diuji oleh test_alpha_null_when_fewer_than_two_responses dan test_summary_computes_mean_sd_and_alpha_for_multiple_responses."], ref: "Ueq::cronbachAlpha"},
   {q: "Mengapa simpangan baku memakai n - 1?", a: ["Responden adalah sampel dari populasi pengguna, sehingga dipakai simpangan baku sampel (koreksi Bessel) agar tidak meremehkan sebaran populasi. standardDeviation mengembalikan null bila n < 2 karena pembaginya nol. Cara ini sama dengan UEQ Data Analysis Tool."], ref: "Ueq::standardDeviation"},
   {q: "Bagaimana kategori benchmark ditentukan, termasuk saat nilai tepat di batas?", a: ["benchmarkCategory membandingkan round($mean, 2) secara berurutan dengan batas bawah Excellent, Good, Above Average, Below Average di config ueq.benchmark; kategori pertama yang terpenuhi (>=) dipilih, selain itu Bad. Karena memakai >= dan pembulatan 2 desimal, rata-rata 1,749 dibulatkan 1,75 dan Attractiveness masuk Excellent. Skala tak dikenal melempar InvalidArgumentException."], ref: "Ueq::benchmarkCategory"},
   {q: "Apa itu screening jawaban mencurigakan di kode Anda?", a: ["Ueq::screen menerapkan heuristik UEQ Handbook (Schrepp, 2023). Untuk tiap skala dihitung selisih nilai transformasi terbesar dan terkecil. Jawaban mencurigakan bila selisih lebih dari 3 terjadi pada sedikitnya 3 skala, atau bila lebih dari 15 butir dijawab dengan angka mentah yang sama (dihitung dengan array_count_values).", "UeqResultController::index secara bawaan mengeluarkan jawaban mencurigakan dari perhitungan, dan ?data=semua mengikutkannya. CSV hasil memberi kolom status 'diolah' atau 'dikeluarkan'. Diuji oleh test_screen_flags_answers_inconsistent_on_three_scales dan test_screen_flags_more_than_fifteen_identical_answers."], ref: "Ueq::screen, config/ueq.php"},
   {q: "Bagaimana Anda memastikan perhitungan UEQ di aplikasi benar?", a: ["Pertama, unit test UeqTest (12 kasus) menguji kasus yang hasilnya pasti: netral menjadi 0, terbaik menjadi +3, pembalikan butir, pemetaan 26 butir ke 6 skala masing-masing sekali, batas benchmark, alpha null bila kurang dari 2 responden, dan penolakan jawaban tidak lengkap.", "Kedua, ueq:report mengekspor data mentah (kolom id, waktu, nama, i1 sampai i26 bernilai 1 sampai 7) yang dapat dimasukkan ke UEQ Data Analysis Tool untuk dibandingkan hasilnya."], ref: "tests/Unit/UeqTest.php, UeqReportCommand"},
   {q: "Bagaimana jawaban disimpan dan bagaimana anonimitas dijaga?", a: ["Jawaban disimpan mentah (1 sampai 7) di kolom answers JSON berkunci 1 sampai 26, sehingga bisa diolah ulang bila rumus atau konfigurasi diperbaiki. Nama opsional; IP tidak disimpan, hanya hash-nya.", "Halaman hasil kuesioner dan CSV unduhannya tidak menampilkan nama (diuji test_csv_download_marks_status_and_omits_names). Nama hanya ikut di CSV dari perintah ueq:report yang dijalankan peneliti di server."], ref: "SurveyForm, UeqResultController"}
  ]
 },
 {
  id: "w-perintah", judul: "Perintah artisan dan halaman tersembunyi", ref: "app/Console/Commands, app/Support/ScenarioSummary.php, routes/web.php, config/*_path",
  isi: [
   {tabel: {kepala: ["Perintah dan opsi", "Fungsi"], baris: [
     ["telemetry:ringkasan --dari= --sampai= [--perangkat=AIR-001]", "Ringkasan satu skenario menurut created_at: jumlah data, selang rata-rata dan terlama, kategori dominan, sebaran kategori, ppm awal/terendah/tertinggi/akhir tiap gas, tingkat rekomendasi yang tampil, dan perubahan kategori. Format waktu 'Y-m-d H:i' atau 'Y-m-d H:i:s'."],
     ["telemetry:ekspor-uji-ruangan --tanggal= --skenario=\"Nama=HH:MM-HH:MM\" (boleh diulang) [--perangkat=AIR-001]", "Menulis ringkasan.md, ringkasan.json, dan data-pengujian.csv ke storage/app/private/uji-ruangan/{tanggal}/; rentang skenario setengah terbuka [mulai, selesai)."],
     ["telemetry:sweep --dari= --sampai= [--perangkat=] [--pratinjau] [--force]", "Menghapus sensor_logs pada rentang waktu terima; minimal salah satu dari --dari atau --sampai; tanggal saja dilebarkan ke awal atau akhir hari; --pratinjau tidak menghapus."],
     ["telemetry:clear [--force]", "Mengosongkan sensor_logs dan telemetry_rejections (truncate), rooms dan nodes tetap utuh."],
     ["ueq:report [--csv=storage/app/ueq-export.csv]", "Tabel rerata, SD, alpha, benchmark per skala, dan CSV data mentah id, waktu, nama, i1..i26 dengan pengaman formula injection pada nama."],
     ["ueq:hapus {id*} [--force]", "Menghapus jawaban UEQ per id atau rentang (contoh 1 2 9-47) setelah menyimpan cadangan ke storage/app/private/ueq-cadangan/ueq-hapus-YmdHis.csv."]]}},
   {tabel: {kepala: ["Halaman tersembunyi", "Kunci config (variabel .env)", "Nilai bawaan di repo", "Isi"], baris: [
     ["Panduan belajar (halaman ini)", "panduan_belajar.path (PANDUAN_BELAJAR_PATH)", "panduan-belajar-04fe8293", "View panduan-belajar"],
     ["Latihan sidang", "latihan_sidang.path (LATIHAN_SIDANG_PATH)", "latihan-sidang-8182a219", "View latihan-sidang"],
     ["Hasil uji ruangan", "uji_ruangan.path (UJI_RUANGAN_PATH)", "uji-ruangan-88e38d91", "RoomTestExportController: daftar tanggal dan unduh /{date}/{file}"],
     ["Hasil kuesioner", "hasil_kuesioner.path (HASIL_KUESIONER_PATH)", "hasil-kuesioner-49508770", "UeqResultController: ringkasan, rata-rata butir, screening, /unduh.csv"],
     ["Uji topologi (luar naskah)", "topology_test.path (TOPOLOGY_TEST_PATH)", "uji-topologi", "Komponen TopologyTest dan POST /api/{path} serta /handshake dengan throttle:120,1,uji-topologi"]]}},
   {catatan: "Halaman tersembunyi tidak ditautkan dari menu dan mengirim header X-Robots-Tag: noindex, nofollow. Ini perlindungan lewat alamat yang sulit ditebak, bukan autentikasi. Di server, nilai sebenarnya diatur di .env dan tidak perlu disebutkan."}
  ],
  qa: [
   {q: "Perintah artisan apa saja yang Anda buat dan untuk apa?", a: ["Ada enam: telemetry:ringkasan (ringkasan satu skenario pengujian), telemetry:ekspor-uji-ruangan (ekspor data dan ringkasan pengujian ruangan ke storage), telemetry:sweep (hapus data sensor pada rentang waktu), telemetry:clear (kosongkan data transaksi), ueq:report (ringkasan UEQ dan ekspor CSV), dan ueq:hapus (hapus jawaban UEQ tertentu dengan cadangan).", "Semuanya ada di app/Console/Commands dan terdaftar otomatis oleh Laravel. Perintah dipakai karena aplikasi tidak punya halaman admin."], ref: "app/Console/Commands"},
   {q: "Bagaimana data pengujian kondisi ruangan diambil dari server?", a: ["Setelah pengujian, dijalankan misalnya php artisan telemetry:ekspor-uji-ruangan --tanggal=2026-11-13 --skenario=\"Ruangan normal=17:45-17:50\" --skenario=\"Ruangan tertutup=17:50-17:55\" --skenario=\"Ruangan berasap=17:55-18:00\". Perintah mengambil sensor_logs perangkat AIR-001 per skenario menurut created_at, meringkasnya dengan ScenarioSummary::summarize, dan menulis tiga berkas. Berkas itu diunduh lewat halaman tersembunyi hasil uji ruangan."], ref: "ExportRoomTestCommand"},
   {q: "Mengapa rentang skenario setengah terbuka [mulai, selesai)?", a: ["Skenario berurutan berbagi jam batas, misalnya 17:50 adalah akhir skenario pertama dan awal skenario kedua. Dengan where('created_at', '>=', mulai) dan where('created_at', '<', selesai), data tepat pukul 17:50:00 hanya masuk skenario kedua, sehingga tidak ada data yang dihitung dua kali."], ref: "ExportRoomTestCommand::parseScenarios"},
   {q: "Bagaimana kategori dominan satu skenario ditentukan?", a: ["ScenarioSummary::summarize menghitung frekuensi overall_category dengan countBy, lalu mengurutkan menurun berdasarkan pasangan [jumlah, rank]. Kategori yang paling sering muncul dipilih; bila jumlahnya seri, dipilih kategori yang lebih buruk. Perubahan kategori memuat data pertama dan setiap data yang kategorinya berbeda dari data sebelumnya."], ref: "app/Support/ScenarioSummary.php"},
   {q: "Apa beda telemetry:sweep dan telemetry:clear?", a: ["telemetry:sweep menghapus sebagian data sensor_logs pada rentang waktu tertentu (bisa per perangkat), dengan --pratinjau untuk melihat jumlah baris tanpa menghapus dan konfirmasi sebelum menghapus. telemetry:clear mengosongkan seluruh sensor_logs dan telemetry_rejections dengan truncate, tetapi rooms dan nodes tetap ada. Keduanya tidak menyentuh ueq_responses."], ref: "SweepSensorLogsCommand, ClearTransactionDataCommand"},
   {q: "Bagaimana halaman tersembunyi dilindungi? Apakah itu aman?", a: ["Alamatnya diambil dari config (misalnya config('panduan_belajar.path') yang dibaca dari PANDUAN_BELAJAR_PATH), tidak ditautkan dari menu, dan respons membawa X-Robots-Tag: noindex, nofollow serta meta robots agar tidak diindeks mesin pencari. Tes memastikan alamat yang mudah ditebak seperti /panduan-belajar atau /hasil-kuesioner menghasilkan 404.", "Ini bukan autentikasi; siapa pun yang tahu alamatnya dapat membukanya. Karena isinya bukan data sensitif tinggi dan aplikasi tidak memakai login, cara ini dianggap cukup, dengan catatan alamat diganti di .env server bila repositori publik."], ref: "routes/web.php, PanduanBelajarPageTest, UeqResultPageTest"},
   {q: "Bagaimana unduhan hasil uji ruangan mencegah akses berkas sembarang?", a: ["Rute unduhan dibatasi dengan where: {date} harus cocok \\d{4}-\\d{2}-\\d{2} dan {file} hanya boleh salah satu dari ExportRoomTestCommand::FILES (ringkasan.md, ringkasan.json, data-pengujian.csv). Jadi masukan seperti ../.env tidak cocok rute dan dijawab 404. Controller juga memeriksa keberadaan berkas di disk local dengan abort_unless(..., 404)."], ref: "routes/web.php, RoomTestExportController::download"},
   {q: "Apa yang ditampilkan halaman hasil kuesioner?", a: ["UeqResultController::index menampilkan jumlah seluruh jawaban, jumlah yang mencurigakan, ringkasan per skala (rerata, SD, alpha, benchmark), rata-rata tiap butir, dan status screening tiap jawaban, tanpa nama responden. /unduh.csv berisi id, waktu, rata-rata enam skala, jumlah skala dengan rentang lebih dari 3, jawaban sama terbanyak, status, dan i1 sampai i26."], ref: "app/Http/Controllers/UeqResultController.php"},
   {q: "Mengapa ueq:hapus menyimpan cadangan sebelum menghapus?", a: ["Penghapusan jawaban, misalnya jawaban uji coba, tidak bisa dibatalkan. Cadangan CSV di storage/app/private/ueq-cadangan memuat id, waktu, nama, dan jawaban butir sehingga data dapat dipulihkan bila salah hapus. Perintah juga menampilkan daftar yang akan dihapus dan meminta konfirmasi kecuali memakai --force."], ref: "UeqDeleteCommand"}
  ]
 },
 {
  id: "w-tes", judul: "Pengujian otomatis dan hubungannya dengan black-box", ref: "tests/, phpunit.xml, docs/pengujian-black-box.md",
  isi: [
   {p: "php artisan test --compact menjalankan 211 kasus uji PHPUnit dengan 950 assertion, semuanya lulus. Rinciannya 145 feature test dan 66 unit test. Kasus uji dengan data provider dihitung satu per set data. Basis data tes adalah SQLite :memory: yang di-reset tiap kasus dengan RefreshDatabase."},
   {tabel: {kepala: ["Kelas uji", "Jumlah", "Cakupan"], baris: [
     ["Unit\\AirQualityClassifierTest", "35", "7 baris tabel klasifikasi, 24 set nilai batas, penyebab utama, urutan kategori, gas tak dikenal"],
     ["Feature\\TelemetryApiTest", "27", "Validasi dan pencatatan penolakan, klasifikasi lewat API, pembulatan, format lama, JSON rusak, API key, throttle, waktu perangkat vs server, field tambahan"],
     ["Feature\\PublicDashboardTest", "18", "Beranda (satu/banyak ruangan, tanpa data, data basi) dan Detail Ruangan (gas, rentang, 10 data, 404)"],
     ["Feature\\PublicHistoryTest", "13", "Filter, ringkasan, pagination 20, CSV, waktu terima server"],
     ["Unit\\UeqTest", "12", "Transformasi, skala, benchmark, alpha, SD, screening, rata-rata butir"],
     ["Feature\\SurveyTest", "9", "Kuesioner, validasi, batas 3 per jam, ueq:report dan pengaman formula"],
     ["Unit\\RecommendationTest", "8", "Empat aturan, urutan, strategi EPA, sumber, kategori tak dikenal"],
     ["Feature\\DeviceStatusTest, PublicGuideTest", "7, 7", "Status perangkat termasuk tepat 30 detik; isi Panduan"],
     ["Kelas lain", "51", "Rekomendasi (4), akses publik (3), navigasi (1), seeder dan telemetry:clear (2), relasi FK (2), perintah ringkasan/ekspor/sweep/ueq:hapus (5/3/4/3), halaman hasil kuesioner (4), halaman tersembunyi (3+3), migrasi data (3+2+4), AirQualityTest (4), ExampleTest (1)"],
     ["Uji topologi (luar naskah)", "24", "TopologyTestApiTest 10, TopologyTestPageTest 7, TopologyQosTest 7"]]}},
   {ul: [
     "Status black-box di docs/pengujian-black-box.md: Valid (dibuktikan kasus uji otomatis yang lulus), Valid (peramban) (diamati di Chromium dengan data tiruan perangkat lewat Playwright: F8, F15, F22, F33), Belum diuji (manual).",
     "Pengujian kondisi ruangan dengan perangkat nyata (normal, tertutup, berasap) dilakukan manual; datanya diringkas dengan telemetry:ekspor-uji-ruangan.",
     "Kualitas kode: vendor/bin/pint untuk format, npm run build untuk aset."]}
  ],
  qa: [
   {q: "Berapa jumlah tes otomatis dan bagaimana menjalankannya?", a: ["211 kasus uji dengan 950 assertion, semuanya lulus, dijalankan dengan php artisan test --compact. Dari jumlah itu, 24 kasus menguji fitur uji topologi di luar naskah, jadi sekitar 187 kasus berkaitan langsung dengan SIMKU. Satu kelas dapat menyumbang banyak kasus karena data provider; contohnya AirQualityClassifierTest punya 6 method tetapi 35 kasus."], ref: "tests/"},
   {q: "Apa hubungan tes otomatis dengan pengujian black-box di naskah?", a: ["Setiap skenario black-box (masukan dan hasil yang diharapkan) diterjemahkan menjadi kasus uji yang memeriksa keluaran, bukan struktur internal. Misalnya skenario 'co_ppm tidak dikirim' menjadi set data tabel37Provider yang mengharapkan HTTP 422, galat pada co_ppm, 0 baris sensor_logs, dan 1 baris telemetry_rejections.", "Kolom Kasus Uji di docs/pengujian-black-box.md menyebut KelasUji::metode untuk tiap skenario. Keuntungannya, skenario dapat diulang dengan hasil sama setiap kali kode diubah. Hal yang hanya bisa dilihat mata, seperti grafik tergambar di peramban, diamati langsung."], ref: "docs/pengujian-black-box.md"},
   {q: "Bagaimana Anda menguji nilai batas klasifikasi?", a: ["boundaryProvider membuat 24 set data dari tabel ambang: untuk setiap batas b dari empat gas diuji b - 0,01 dan b. Contohnya CO 19,99 harus Baik dan CO 20 harus Sedang. Selain itu tujuh baris tabel klasifikasi diuji dua kali: langsung pada AirQualityClassifier::classify dan lewat POST /api/telemetry sampai tersimpan."], ref: "AirQualityClassifierTest, TelemetryApiTest"},
   {q: "Bagaimana menguji status perangkat yang bergantung pada waktu?", a: ["Tes membuat data dengan created_at tertentu relatif terhadap waktu sekarang, misalnya 10 detik, tepat 30 detik, dan 120 detik lalu, lalu memeriksa teks Terhubung atau Terputus. Untuk waktu perangkat vs server, tes memakai travelTo untuk membekukan jam aplikasi pada 2026-10-23 12:00:00 sehingga hasilnya pasti."], ref: "DeviceStatusTest, TelemetryApiTest"},
   {q: "Bagaimana menguji pembatasan laju tanpa menunggu satu menit?", a: ["test_telemetry_endpoint_is_throttled_to_sixty_requests_per_minute mengirim 60 POST berturut-turut dan memastikan semuanya 201, lalu permintaan ke-61 harus 429. Tes juga memeriksa tepat 60 baris tersimpan dan tidak ada penolakan tercatat. Kuesioner diuji dengan cara serupa: tiga kiriman berhasil, kiriman keempat mendapat galat rateLimit."], ref: "TelemetryApiTest, SurveyTest"},
   {q: "Bagaimana komponen Livewire diuji?", a: ["Dengan Livewire::test(Komponen::class), lalu ->set() untuk mengisi properti, ->call() untuk memanggil method, dan assertion seperti assertHasErrors, assertSet, atau assertSee. Contoh: SurveyTest mengisi 26 jawaban, memanggil submit, lalu memeriksa ueq_responses. Halaman juga diuji dengan $this->get('/riwayat')->assertSee(...)."], ref: "tests/Feature/SurveyTest.php"},
   {q: "Bagian mana yang tidak diuji otomatis?", a: ["Tampilan visual di peramban: perubahan otomatis saat data baru masuk (F8), grafik tergambar (F15), pindah halaman pagination di peramban (F22), dan waktu data terakhir di halaman Perangkat (F33) diamati di Chromium. Tata letak di layar ponsel (F47) dan pengujian kondisi ruangan dengan perangkat nyata dilakukan manual, karena membutuhkan perangkat dan pengamatan langsung."], ref: "docs/pengujian-black-box.md"},
   {q: "Apa risiko tes memakai SQLite sementara server memakai MySQL?", a: ["Risikonya perbedaan dialek SQL, misalnya fungsi tanggal. Kode menghindarinya: pengelompokan waktu grafik di PHP, kueri lain memakai query builder standar, dan satu-satunya selectRaw adalah COUNT(*) dengan GROUP BY yang sama di kedua mesin. Dokumen pengujian mencatat rangkaian tes dijalankan ulang di MariaDB 10.11 dengan hasil identik."], ref: "RoomDetail::buildTrend, UserHistory::summary"},
   {q: "Apa itu data provider dan mengapa dipakai?", a: ["Data provider adalah method statis yang mengembalikan banyak set masukan untuk satu method tes, ditandai atribut #[DataProvider('nama')]. Contohnya tabel38Provider dipakai ulang oleh AirQualityClassifierTest dan TelemetryApiTest. Dengan begitu satu logika uji dipakai untuk banyak kasus tanpa menyalin kode, dan nama set data seperti 'co2 tepat 50' muncul saat gagal."], ref: "tests/Unit/AirQualityClassifierTest.php"}
  ]
 },
 {
  id: "w-keamanan", judul: "Keamanan aplikasi", ref: "TelemetryApiController, routes/, resources/views, app/Models, UeqReportCommand, SurveyForm",
  isi: [
   {ul: [
     "Tanpa login: tidak ada akun, rute login dan admin lama sudah dihapus (PublicAccessTest::test_admin_and_login_routes_are_gone). Pengguna hanya membaca data dan mengisi kuesioner.",
     "Data masuk hanya lewat POST /api/telemetry: validasi ketat, perangkat terdaftar dan aktif, kunci API opsional dengan hash_equals, throttle:60,1, payload penolakan dibatasi.",
     "CSRF: rute web dan endpoint update Livewire memakai middleware web yang memeriksa token CSRF (meta csrf-token di head). Rute /api tidak memakai CSRF karena stateless dan dipanggil perangkat.",
     "XSS: semua keluaran Blade memakai {{ }} yang di-escape; tidak ada {!! !!} di view aplikasi.",
     "SQL injection: Eloquent dan query builder dengan parameter terikat; nilai filter disaring daftar putih; satu-satunya selectRaw berisi teks tetap.",
     "Mass assignment: setiap model membatasi kolom lewat $fillable.",
     "CSV: ueq:report menambah petik tunggal pada nama yang diawali =, +, -, @, tab, atau carriage return (csvSafe).",
     "Kuesioner: batas 3 kiriman per jam per hash IP; IP tidak disimpan mentah.",
     "Halaman tersembunyi: alamat dari .env, noindex, tidak ditautkan."]}
  ],
  qa: [
   {q: "Bagaimana keamanan aplikasi tanpa login?", a: ["Aplikasi tidak punya data milik pengguna yang perlu dilindungi akun; semua pengguna hanya membaca data ruangan yang memang untuk umum dan mengisi kuesioner. Satu-satunya jalur yang mengubah data sensor adalah API, yang dijaga validasi, keharusan perangkat terdaftar dan aktif, kunci API opsional, dan pembatasan laju. Kuesioner dibatasi 3 kiriman per jam per perangkat."], ref: "TelemetryApiController, SurveyForm"},
   {q: "Bagaimana aplikasi mencegah XSS?", a: ["Blade meng-escape setiap keluaran {{ }} dengan htmlspecialchars, sehingga nama responden atau nama ruangan berisi skrip tampil sebagai teks. Pencarian di view aplikasi tidak menemukan {!! !!}. Data grafik dikirim sebagai JSON di atribut lalu dibaca dengan JSON.parse, bukan disisipkan sebagai HTML."], ref: "resources/views"},
   {q: "Bagaimana aplikasi mencegah SQL injection?", a: ["Semua kueri memakai Eloquent atau query builder dengan parameter terikat (prepared statement). Masukan dari URL disaring lebih dulu: id ruangan harus digit, kategori harus salah satu dari empat kategori, tanggal harus format Y-m-d yang valid, gas dan rentang grafik harus kunci yang dikenal. selectRaw('overall_category, COUNT(*) as total') berisi teks tetap tanpa masukan pengguna."], ref: "UserHistory::filteredQuery, RoomDetail"},
   {q: "Apakah ada perlindungan CSRF? Mengapa API tidak memakainya?", a: ["Rute web dan endpoint update Livewire berada di middleware group web yang memeriksa token CSRF; Livewire menyertakan token itu di setiap permintaan, termasuk polling dan submit kuesioner. API /api/telemetry tidak memakai sesi atau cookie dan dipanggil perangkat, bukan peramban, sehingga CSRF tidak relevan; perlindungannya kunci API dan validasi."], ref: "bootstrap/app.php, layouts/partials/head.blade.php"},
   {q: "Apa itu formula injection pada CSV dan di mana Anda menanganinya?", a: ["Bila sel CSV diawali =, +, -, atau @, aplikasi spreadsheet dapat menjalankannya sebagai rumus. Nama responden berasal dari formulir publik, jadi UeqReportCommand::csvSafe menambahkan petik tunggal di depan nilai seperti itu agar dibaca sebagai teks (test_report_command_neutralizes_formula_in_respondent_name).", "CSV Riwayat tidak memuat teks bebas dari pengguna (isinya angka, kategori, dan nama ruangan dari data master), dan CSV hasil kuesioner tidak memuat nama sama sekali."], ref: "UeqReportCommand::csvSafe"},
   {q: "Seberapa kuat kunci API Anda?", a: ["Kunci API bersifat opsional dan tunggal untuk semua perangkat, dikirim di header X-Api-Key. Perbandingannya memakai hash_equals sehingga aman dari timing attack, tetapi kunci dapat terbaca bila koneksi tidak terenkripsi, sehingga server perlu HTTPS. Kunci per perangkat atau token yang dapat dicabut lebih kuat dan dicatat sebagai pengembangan lanjut."], ref: "config/services.php, TelemetryApiController::rejectInvalidApiKey"},
   {q: "Bagaimana aplikasi menangani privasi responden kuesioner?", a: ["Nama tidak wajib. IP tidak disimpan; yang disimpan hash SHA-256 dari IP digabung APP_KEY. Halaman hasil kuesioner dan CSV unduhannya tidak menampilkan nama dan dikirim dengan noindex."], ref: "UeqResponse::hashIp, UeqResultController"},
   {q: "Apa yang mencegah pengguna mengirim ribuan jawaban kuesioner?", a: ["Validasi mewajibkan 26 jawaban bulat 1 sampai 7, lalu RateLimiter membatasi 3 kiriman per jam untuk setiap hash IP. Batasan ini dapat dilewati dengan mengganti IP, sehingga peneliti juga punya screening jawaban mencurigakan dan perintah ueq:hapus untuk membersihkan data tidak wajar."], ref: "SurveyForm, Ueq::screen"}
  ]
 },
 {
  id: "w-deploy", judul: "Konfigurasi deployment dan batasan aplikasi", ref: ".env.example, config/app.php, config/logging.php, config/services.php, README.md",
  isi: [
   {tabel: {kepala: ["Variabel .env", "Fungsi", "Nilai bawaan / contoh"], baris: [
     ["APP_ENV, APP_DEBUG", "Mode produksi; APP_DEBUG=false agar detail galat tidak bocor", ".env.example: local, true"],
     ["APP_KEY", "Enkripsi sesi dan bahan hash IP kuesioner", "dibuat dengan php artisan key:generate"],
     ["APP_TIMEZONE, APP_LOCALE", "Zona waktu dan bahasa (waktu relatif Carbon berbahasa Indonesia)", "Asia/Jakarta, id"],
     ["DB_CONNECTION dan DB_*", "Koneksi basis data", "sqlite di .env.example; mysql di server"],
     ["TELEMETRY_API_KEY", "Kunci API opsional untuk /api/telemetry", "kosong (tanpa autentikasi)"],
     ["SESSION_DRIVER, CACHE_STORE", "Sesi dan cache (dipakai rate limiter)", "database, database"],
     ["LOG_DAILY_DAYS", "Lama simpan log telemetry harian", "14"],
     ["PANDUAN_BELAJAR_PATH, LATIHAN_SIDANG_PATH, UJI_RUANGAN_PATH, HASIL_KUESIONER_PATH, TOPOLOGY_TEST_PATH", "Alamat halaman tersembunyi", "lihat bagian Perintah dan halaman tersembunyi"]]}},
   {ol: ["composer install", "npm install lalu npm run build", "cp .env.example .env, isi konfigurasi, php artisan key:generate", "php artisan migrate --seed (membuat tabel, ruangan ROOM-01 Lab. DSK, perangkat AIR-001)", "Pastikan DEVICE_ID firmware sama dengan nodes.code dan alamat server firmware menunjuk ke /api/telemetry."]},
   {ul: [
     "Batasan data: ppm relatif terhadap baseline; CO₂ dan NH₃ sebanding karena dari satu sensor, begitu juga CO dan H₂.",
     "Pembaruan memakai polling 5 detik, bukan push; beban server bertambah sebanding jumlah peramban yang terbuka.",
     "Tidak ada antarmuka admin; ruangan dan perangkat dikelola lewat seeder atau basis data.",
     "Tidak ada notifikasi (misalnya ketika kategori Berbahaya); pengguna harus membuka halaman.",
     "Tidak ada penghapusan data otomatis atau penjadwal; sensor_logs bertambah sekitar 17.280 baris per hari per perangkat dan dibersihkan manual dengan telemetry:sweep.",
     "Grafik 7 hari membaca semua baris rentang lalu merata-ratakan di PHP; DeviceStatus mengambil data terakhir dengan satu kueri per perangkat.",
     "Halaman tersembunyi hanya dilindungi alamat; kunci API tunggal untuk semua perangkat.",
     "Rekomendasi umum per kategori, tidak khusus per gas, dan bukan diagnosis medis."]}
  ],
  qa: [
   {q: "Apa saja yang perlu diatur saat aplikasi dipasang di server?", a: ["Isi .env: APP_ENV=production, APP_DEBUG=false, APP_KEY, APP_TIMEZONE=Asia/Jakarta, koneksi MySQL, dan bila perlu TELEMETRY_API_KEY serta alamat halaman tersembunyi. Lalu jalankan composer install, npm run build, php artisan migrate --seed, dan pastikan server memakai HTTPS. Laravel juga menyediakan rute /up untuk pemeriksaan kesehatan aplikasi."], ref: ".env.example, bootstrap/app.php"},
   {q: "Mengapa APP_DEBUG harus false di server?", a: ["Bila true, halaman galat Laravel menampilkan jejak kode, kueri, dan isi konfigurasi yang dapat membocorkan informasi seperti kredensial basis data. Di produksi, pengguna cukup melihat pesan galat umum, dan detail dicatat ke log."], ref: "config/app.php"},
   {q: "Apa yang perlu diperhatikan bila konfigurasi di-cache dengan php artisan config:cache?", a: ["Setelah di-cache, Laravel tidak membaca .env lagi, jadi setiap perubahan .env (misalnya alamat halaman tersembunyi atau kunci API) baru berlaku setelah config:cache dijalankan ulang atau config:clear. Semua env() di proyek ini dipanggil di dalam berkas config, sehingga aman di-cache. Alamat halaman tersembunyi juga dipakai saat rute didaftarkan, jadi route cache perlu diperbarui."], ref: "config/*.php, routes/web.php"},
   {q: "Di mana log dan berkas ekspor disimpan di server?", a: ["Log penolakan data ada di storage/logs/telemetry-YYYY-MM-DD.log (channel telemetry, harian, 14 hari). Ekspor uji ruangan di storage/app/private/uji-ruangan/{tanggal}/, cadangan ueq:hapus di storage/app/private/ueq-cadangan/, dan CSV ueq:report bawaan di storage/app/ueq-export.csv. Folder storage harus dapat ditulis server web."], ref: "config/logging.php, app/Console/Commands"},
   {q: "Apa batasan utama aplikasi Anda?", a: ["Dari sisi data, nilai ppm adalah indikator relatif dan CO₂ dan NH₃ (juga CO dan H₂) berasal dari sensor yang sama sehingga bergerak sebanding. Dari sisi aplikasi, pembaruan memakai polling, tidak ada halaman admin dan notifikasi, data tidak dibersihkan otomatis, rekomendasi bersifat umum per kategori, dan halaman tersembunyi hanya dilindungi alamat.", "Batasan ini sesuai ruang lingkup skripsi yang berfokus pada aplikasi web pemantauan dan rekomendasi, dan menjadi saran pengembangan."], ref: "AirQualityGuide (bagian Batasan)"},
   {q: "Bagaimana aplikasi Anda bila jumlah perangkat dan data bertambah banyak?", a: ["Penyimpanan bertambah sekitar 17.280 baris per hari per perangkat. Indeks (node_id, created_at) menjaga kueri per perangkat tetap cepat, dan Beranda memakai eager loading latestLog. Bagian yang perlu dioptimalkan bila skala besar adalah grafik 7 hari yang membaca semua baris rentang, DeviceStatus yang menjalankan satu kueri per perangkat, serta polling dari banyak peramban. Solusinya agregasi di SQL atau tabel ringkasan, eager loading di DeviceStatus, retensi data, dan push lewat WebSocket."], ref: "RoomDetail, DeviceStatus"},
   {q: "Apa saran pengembangan aplikasi ke depan?", a: ["Halaman admin dengan login untuk mengelola ruangan dan perangkat, notifikasi ketika kategori Tidak Sehat atau Berbahaya, kunci API per perangkat, penjadwal untuk retensi data, pembaruan berbasis WebSocket, dan rekomendasi yang mempertimbangkan gas penyebab. Dari sisi data, kalibrasi sensor terhadap alat ukur referensi agar nilai ppm dapat dibaca sebagai konsentrasi."], ref: "Bab V"},
   {q: "Apa yang perlu dicek bila perangkat sudah mengirim tetapi data tidak muncul?", a: ["Lihat kode jawaban di monitor serial perangkat. 401 berarti X-Api-Key tidak cocok dengan TELEMETRY_API_KEY. 422 berarti data ditolak; alasannya ada di jawaban, di tabel telemetry_rejections, dan di storage/logs/telemetry-*.log, misalnya device_id belum terdaftar atau nonaktif, atau format timestamp salah. 429 berarti melebihi 60 permintaan per menit. Bila 201 tetapi tidak tampil, periksa apakah perangkat aktif dan terhubung ke ruangan (room_id)."], ref: "TelemetryApiController, config/logging.php"}
  ]
 }
];


const TAB = { skripsi: SKRIPSI, webapp: WEBAPP };
const daftar = document.getElementById("daftar");
const cari = document.getElementById("cari");
const lompat = document.getElementById("lompat");
const hitung = document.getElementById("hitung");
const tombolLatihan = document.getElementById("latihan");
let tabAktif = "skripsi";
let modeLatihan = false;

function el(tag, attrs, children) {
  const node = document.createElement(tag);
  Object.entries(attrs || {}).forEach(([k, v]) => { if (k === "text") { node.textContent = v; } else { node.setAttribute(k, v); } });
  (children || []).forEach((c) => node.append(c));
  return node;
}

function teksBlok(b) {
  if (b.p) { return b.p; }
  if (b.ul) { return b.ul.join(" "); }
  if (b.ol) { return b.ol.join(" "); }
  if (b.rumus) { return b.rumus; }
  if (b.catatan) { return b.catatan; }
  if (b.tabel) { return b.tabel.kepala.concat(...b.tabel.baris).join(" "); }
  return "";
}

function blok(b) {
  if (b.p) { return el("p", { text: b.p }); }
  if (b.ul || b.ol) { return el(b.ul ? "ul" : "ol", {}, (b.ul || b.ol).map((t) => el("li", { text: t }))); }
  if (b.rumus) { return el("div", { class: "rumus", text: b.rumus }); }
  if (b.catatan) { return el("div", { class: "catatan", text: b.catatan }); }
  if (b.tabel) {
    const head = el("thead", {}, [el("tr", {}, b.tabel.kepala.map((h) => el("th", { scope: "col", text: h })))]);
    const body = el("tbody", {}, b.tabel.baris.map((r) => el("tr", {}, r.map((c) => el("td", { text: c })))));
    return el("div", { class: "tabel-wrap" }, [el("table", {}, [head, body])]);
  }
  return el("div");
}

function kotakBukti(daftarBukti) {
  return el("div", { class: "bukti" }, [
    el("div", { class: "bukti-judul", text: "Bukti di naskah v20" }),
    el("ul", {}, daftarBukti.map((b) => el("li", {}, b.kutip
      ? [el("span", { class: "lok", text: b.lok }), el("q", { text: b.kutip })]
      : [el("span", { class: "lok", text: "Catatan" }), el("span", { class: "cat", text: b.catatan })])))
  ]);
}

function teksBukti(daftarBukti) { return (daftarBukti || []).map((b) => [b.lok, b.kutip, b.catatan].join(" ")).join(" "); }

function cocok(teks, kata) { return kata === "" || teks.toLowerCase().includes(kata); }

function render() {
  const kata = cari.value.trim().toLowerCase();
  const bagian = TAB[tabAktif];
  daftar.replaceChildren();
  lompat.replaceChildren(el("option", { value: "", text: "Lompat ke bagian…" }));
  let jumlahBagian = 0;
  let jumlahTanya = 0;
  let nomor = 0;

  bagian.forEach((s) => {
    const teksIsi = [s.judul, s.ref].concat(s.isi.map(teksBlok)).join(" ");
    const qaCocok = s.qa.filter((x) => cocok([x.q, x.a.join(" "), x.ref, teksBukti(x.bukti)].join(" "), kata));
    const isiCocok = cocok(teksIsi, kata);
    const awal = nomor;
    nomor += s.qa.length;
    if (!isiCocok && qaCocok.length === 0) { return; }
    const qaTampil = isiCocok ? s.qa : qaCocok;
    jumlahBagian++;
    jumlahTanya += qaTampil.length;

    const qaList = el("div", { class: "qa-list" }, qaTampil.map((x) => {
      const n = awal + s.qa.indexOf(x) + 1;
      const d = el("details", { class: "qa" }, [
        el("summary", {}, [el("span", { class: "num", text: String(n).padStart(2, "0") }), el("span", { class: "q", text: x.q }), el("span", { class: "chev", "aria-hidden": "true", text: "▸" })]),
        el("div", { class: "ans" }, x.a.map((t) => el("p", { text: t })).concat(x.bukti ? [kotakBukti(x.bukti)] : [], x.ref ? [el("span", { class: "ref", text: "Rujukan: " + x.ref })] : []))
      ]);
      if (kata !== "" && !modeLatihan && cocok(x.a.join(" "), kata)) { d.open = true; }
      return d;
    }));

    daftar.append(el("article", { class: "bagian", id: s.id }, [
      el("h2", { text: s.judul }),
      el("div", { class: "refline", text: s.ref }),
      el("div", { class: "isi" }, s.isi.map(blok)),
      el("h3", { text: "Potensi pertanyaan (" + qaTampil.length + ")" }),
      qaList
    ]));
    lompat.append(el("option", { value: s.id, text: s.judul }));
  });

  if (jumlahBagian === 0) { daftar.append(el("p", { class: "empty", text: "Tidak ada bagian yang cocok dengan pencarian." })); }
  hitung.textContent = jumlahBagian + " bagian · " + jumlahTanya + " pertanyaan";
}

document.querySelectorAll("[data-tab]").forEach((b) => b.addEventListener("click", () => {
  tabAktif = b.dataset.tab;
  document.querySelectorAll("[data-tab]").forEach((x) => x.setAttribute("aria-selected", String(x === b)));
  try { localStorage.setItem("panduan-belajar-tab", tabAktif); } catch (e) { /* penyimpanan peramban tidak tersedia */ }
  render();
  window.scrollTo({ top: 0 });
}));
cari.addEventListener("input", render);
lompat.addEventListener("change", () => { const t = document.getElementById(lompat.value); if (t) { t.scrollIntoView({ behavior: "smooth" }); } lompat.value = ""; });
tombolLatihan.addEventListener("click", () => {
  modeLatihan = !modeLatihan;
  tombolLatihan.setAttribute("aria-pressed", String(modeLatihan));
  document.querySelectorAll("details.qa").forEach((d) => { d.open = false; });
});
document.getElementById("buka").addEventListener("click", () => document.querySelectorAll("details.qa").forEach((d) => { d.open = true; }));
document.getElementById("tutup").addEventListener("click", () => document.querySelectorAll("details.qa").forEach((d) => { d.open = false; }));

try { const t = localStorage.getItem("panduan-belajar-tab"); if (t && TAB[t]) { document.querySelector('[data-tab="' + t + '"]').click(); } } catch (e) { /* abaikan */ }
render();
</script>
@endverbatim
</body>
</html>
