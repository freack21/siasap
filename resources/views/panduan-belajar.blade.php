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
    <div class="eyebrow">Bahan belajar sidang · SIMKU · naskah v19</div>
    <h1>Panduan Belajar SIMKU</h1>
    <p class="lead">Ringkasan skripsi dari latar belakang sampai kesimpulan, termasuk pengertian istilah seperti UEQ dan ERD, serta ringkasan cara kerja aplikasi web. Setiap bagian ditutup dengan potensi pertanyaan beserta jawaban dan rujukan subbab atau berkasnya.</p>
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
  <footer>Isi bersandar pada naskah v19 dan kode aplikasi. Bila naskah direvisi, cocokkan ulang angka dan nomor subbab. Latihan tanya-jawab per topik juga ada di <a href="{{ route('latihan-sidang') }}">halaman latihan sidang</a>.</footer>
</div>
@verbatim
<script>
// Konten Panduan Belajar SIMKU. Setiap bagian: id, judul, ref (rujukan naskah/kode), isi (blok), qa (pertanyaan potensial).
// Blok isi: {p}, {ul}, {ol}, {tabel:{kepala,baris}}, {rumus}, {catatan}.
const SKRIPSI = [
 {
  id: "s-gambaran", judul: "Gambaran umum skripsi", ref: "Halaman judul, Bab I–V",
  isi: [
   {p: "Judul skripsi: Rancang Bangun Sistem Monitoring Kualitas Udara Ruangan Berbasis IoT. Produk penelitian adalah aplikasi web bernama SIMKU (Sistem Monitoring Kualitas Udara) yang menerima data CO₂, NH₃, CO, dan H₂ dari perangkat IoT, mengubahnya menjadi kategori kualitas udara, menentukan gas penyebab utama, dan memberi saran tindakan preventif sederhana."},
   {p: "Penelitian ini berada di ranah Rekayasa Perangkat Lunak (RPL). Perangkat IoT dikerjakan rekan satu proyek dan hanya berperan sebagai penyedia data. Pengujian dilakukan di Laboratorium Dasar Sistem Kendali (Lab. DSK) Jurusan Teknik Elektro Universitas Riau."},
   {tabel: {kepala: ["Bab", "Isi pokok"], baris: [
     ["I Pendahuluan", "Latar belakang, rumusan masalah, tujuan, batasan, manfaat, sistematika"],
     ["II Landasan Teori", "Penelitian terdahulu dan gap, kualitas udara, IoT, teknologi web, klasifikasi ambang batas, rekomendasi, UML, ERD, Waterfall, black-box, UEQ"],
     ["III Metodologi", "R&D, objek dan sumber data, kebutuhan sistem, arsitektur, perancangan (flowchart, use case, activity, ERD, wireframe), pengolahan data, rencana pengujian"],
     ["IV Hasil dan Pembahasan", "Implementasi, hasil black-box, pengujian tiga kondisi ruangan, hasil UEQ, pembahasan terhadap tiga tujuan"],
     ["V Penutup", "Tiga kesimpulan sesuai tujuan dan lima saran"]]}},
   {catatan: "Cara memakai halaman ini: baca penjelasan tiap bagian, lalu tutup jawaban (tombol “Mode latihan”) dan coba jawab pertanyaannya sendiri sebelum membuka jawaban."}
  ],
  qa: [
   {q: "Jelaskan penelitian Anda dalam satu menit.", a: ["Saya membangun aplikasi web SIMKU yang menerima data empat gas dari perangkat IoT setiap 5 detik, memvalidasinya, mengklasifikasikannya menjadi Baik, Sedang, Tidak Sehat, atau Berbahaya dengan ambang batas, menentukan gas penyebab utama, dan menampilkan saran tindakan preventif. Aplikasi diuji dengan 29 skenario black-box, tiga kondisi ruangan nyata di Lab. DSK, dan evaluasi pengalaman pengguna dengan UEQ."], ref: "Bab I, Bab V"},
   {q: "Apa yang baru dari penelitian ini?", a: ["Tiga hal: aplikasi menampilkan gas penyebab utama, memberi saran tindakan preventif berbasis aturan untuk setiap kategori, dan diuji fungsionalitasnya pada kondisi ruangan nyata serta dievaluasi dengan UEQ. Penelitian terdahulu umumnya berhenti pada nilai sensor, grafik, atau label kategori."], ref: "2.1, Tabel 2.2"},
   {q: "Mengapa penelitian ini termasuk ranah RPL, bukan IoT?", a: ["Yang dikembangkan dan diuji adalah perangkat lunak: kebutuhan, rancangan, implementasi aplikasi web, dan pengujiannya. Perangkat IoT berada di luar lingkup dan hanya menjadi sumber data, sebagaimana digambarkan batasnya pada Gambar 3.1."], ref: "1.4, 3.2, Gambar 3.1"}
  ]
 },
 {
  id: "s-bab1", judul: "Bab I: latar belakang, rumusan, tujuan, batasan", ref: "1.1–1.6",
  isi: [
   {p: "Masalah: data sensor kualitas udara umumnya disajikan sebagai angka ppm dan grafik. Pengguna awam sulit menilai apakah angka itu berbahaya dan apa yang perlu dilakukan. Karena itu aplikasi perlu menerjemahkan data menjadi kategori, menunjukkan gas penyebab, dan memberi saran tindakan."},
   {p: "Pemilihan empat gas dikaitkan dengan kondisi Lab. DSK: ruangan dipakai belajar mengajar dan kadang penuh mahasiswa (CO₂), AC terpasang tetapi tidak berfungsi sehingga pertukaran udara bergantung pada pintu dan jendela, mungkin dipakai praktikum seperti menyolder yang menimbulkan asap (CO dan H₂), dan dibersihkan dengan bahan pembersih (NH₃). Debu tidak dipantau karena perangkat tidak memiliki sensor partikulat."},
   {ol: [
     "Rumusan 1: bagaimana merancang dan membangun sistem berbasis IoT untuk memantau kualitas udara ruangan secara real-time?",
     "Rumusan 2: bagaimana merancang sistem rekomendasi berbasis aturan yang memberi saran tindakan preventif sederhana berdasarkan kondisi terkini?",
     "Rumusan 3: bagaimana menguji fungsionalitas sistem pada beberapa skenario kondisi ruangan dan mengevaluasi pengalaman pengguna?"]},
   {p: "Tujuan penelitian menjawab ketiga rumusan secara berurutan. Tujuan ketiga mencakup pengujian black-box pada beberapa skenario kondisi di satu ruangan uji dan pengukuran pengalaman pengguna dengan UEQ."},
   {ul: [
     "Sensor sumber data: MQ-135 dan MQ-2; parameter dibatasi CO₂, NH₃, CO, dan H₂.",
     "Tidak membahas perangkat keras IoT; kalibrasi, akurasi ppm, dan rumus konversi menjadi tanggung jawab penelitian IoT rekan.",
     "Tidak mengukur PM2.5, PM10, atau VOC secara terkalibrasi.",
     "Satu ruangan uji (Lab. DSK) dengan tiga skenario: normal, tertutup, berasap.",
     "Responden UEQ: mahasiswa Jurusan Teknik Elektro UNRI yang belajar di Lab. DSK.",
     "Interval data 5–10 detik; tanpa analisis tren maupun prediksi.",
     "Satu rujukan ambang (Solihat et al., 2026), bukan baku mutu resmi; nilai ppm adalah indikator relatif.",
     "Tanpa login dan tanpa panel administrator; aktor hanya Pengguna dan Perangkat IoT."]},
   {p: "Manfaat: membantu pemantauan real-time, memberi informasi yang lebih bermakna (kategori dan saran), dan menjadi referensi pengembangan sistem monitoring berbasis IoT di bidang RPL."}
  ],
  qa: [
   {q: "Apa masalah utama yang ingin diselesaikan?", a: ["Data sensor masih berupa angka ppm dan grafik yang sulit dipahami pengguna awam dan belum disertai saran tindakan. Aplikasi menerjemahkannya menjadi kategori, penyebab utama, dan saran."], ref: "1.1"},
   {q: "Mengapa empat gas itu yang dipilih?", a: ["CO₂ berkaitan dengan jumlah penghuni dan ventilasi; CO dan H₂ dengan asap atau gas mudah terbakar, misalnya dari praktikum menyolder; NH₃ dengan bahan pembersih. Ketiganya juga aspek kesehatan udara dalam ruang menurut Permenkes 2/2023 (baku mutu CO dan CO₂, bebas asap dan bau amoniak). Baru setelah itu: keempatnya bisa dibaca sensor MQ-135 dan MQ-2 yang murah dan umum dipakai. Jadi alasannya kesehatan dan studi kasus, perangkat hanya menyesuaikan."], ref: "1.1, 2.2, 3.3"},
   {q: "Apa kaitan setiap gas dengan kesehatan?", a: ["CO₂ dari pernapasan, indikator kecukupan ventilasi (Persily & de Jonge, 2017). CO tidak berwarna dan tidak berbau, dari pembakaran tidak sempurna, berbahaya pada kadar tinggi (EPA). NH₃ dari bahan pembersih, iritan mata, tenggorokan, dan paru-paru pada kadar tinggi (ATSDR). H₂ gas mudah terbakar; dipakai sebagai indikator asap atau gas mudah terbakar, bukan ukuran polutan beracun."], ref: "2.2"},
   {q: "Di proposal ada prediksi 10 menit. Sekarang di mana?", a: ["Prediksi dan analisis tren dikeluarkan dari lingkup sesuai masukan seminar proposal agar fokus RPL dan tidak overclaim. Sistem hanya menyajikan kondisi terkini; grafik dan riwayat hanya ditampilkan."], ref: "1.4 butir 8, 3.10.1"},
   {q: "Mengapa tanpa login?", a: ["Informasi kualitas udara ruangan bersifat publik bagi penghuni, sehingga aktor hanya Pengguna dan Perangkat IoT tanpa panel administrator."], ref: "1.4 butir 10, 3.7.2"},
   {q: "Debu tidak diukur, padahal ruangan dimasuki dengan sepatu. Mengapa?", a: ["Perangkat hanya memiliki sensor gas. Pengukuran partikulat berada di luar lingkup dan menjadi saran penelitian berikutnya."], ref: "1.4 butir 5, 5.2 butir 4"}
  ]
 },
 {
  id: "s-terdahulu", judul: "Bab II: penelitian terdahulu dan gap", ref: "2.1, Tabel 2.1, Tabel 2.2",
  isi: [
   {p: "Sebelas penelitian dirangkum pada Tabel 2.1 dan dibandingkan pada Tabel 2.2 (fokus dan metode, kelebihan, kekurangan, kaitan dengan penelitian ini). Referensi dipilih sesuai metode dan teknik penelitian:"},
   {ul: [
     "Monitoring IoT dan aplikasi web (penelitian nomor 1, 2, 4–8, dan 10 pada Tabel 2.1): acuan alur pengiriman, penyimpanan, dan penyajian data real-time.",
     "Wibowo et al. (2024): acuan pemakaian MQ-135 dan MQ-2 sebagai indikator relatif (studi di halte bus).",
     "Haryanto et al. (2024): acuan klasifikasi berbasis aturan; ambang diambil dari Solihat et al. (2026).",
     "Rivangga et al. (2024): pembanding, karena memakai data historis untuk prediksi, sedangkan penelitian ini tidak memprediksi."]},
   {p: "Gap: penelitian terdahulu umumnya berhenti pada nilai ppm dan label kategori, belum menunjukkan gas penyebab dan saran tindakan preventif, dan pengujiannya lebih banyak pada keakuratan sensor, belum pada fungsionalitas aplikasi di kondisi ruangan nyata dan pengalaman pengguna."}
  ],
  qa: [
   {q: "Apa gap penelitian Anda?", a: ["Tiga celah dari Tabel 2.2: (1) penelitian terdahulu berhenti pada nilai, grafik, atau label kategori, belum menunjukkan gas penyebab dan saran tindakan; (2) aturan dipakai untuk kategori (Haryanto et al., 2024), belum untuk memilih saran; (3) pengujian menilai sensor dan perangkat, belum respons aplikasi di beberapa kondisi ruangan nyata dan belum ada evaluasi UEQ. Penelitian ini mengisinya di ruang belajar Lab. DSK."], ref: "2.1, Tabel 2.2"},
   {q: "Mengapa referensi itu yang dipilih?", a: ["Karena berkaitan dengan metode dan teknik penelitian: arsitektur monitoring IoT dan web, pemakaian sensor MQ sebagai indikator relatif, klasifikasi berbasis aturan, dan prediksi sebagai pembanding."], ref: "2.1 (paragraf sintesis), Tabel 2.2"},
   {q: "Apa beda penelitian Anda dengan Haryanto et al. (2024)?", a: ["Keduanya memakai aturan untuk menentukan kategori. Penelitian ini memakai aturan untuk dua keperluan: kategori setiap gas dan pemilihan saran tindakan untuk setiap kategori, ditambah gas penyebab utama."], ref: "Tabel 2.2 baris 9"},
   {q: "Bisakah semua pustaka ditunjukkan sumbernya?", a: ["Bisa. Seluruh 69 entri daftar pustaka punya DOI atau URL yang sudah diperiksa; daftarnya di docs/naskah/terbaru/daftar-pustaka-bukti.md dan berkas impor Mendeley daftar-pustaka-lengkap.ris. Buku cetak dibuktikan dengan catatan katalog berisi ISBN."], ref: "Daftar Pustaka"},
   {q: "Apa kekurangan penelitian terdahulu menurut Anda?", a: ["Rangkumannya ada di kolom Kekurangan Tabel 2.2, misalnya belum ada saran tindakan, informasi masih berupa nilai dan grafik, atau konteksnya bukan ruang belajar."], ref: "Tabel 2.2"}
  ]
 },
 {
  id: "s-konsep", judul: "Bab II: kualitas udara, IoT, data indikator gas, dashboard", ref: "2.2–2.7",
  isi: [
   {p: "Kualitas udara dalam ruangan (Indoor Air Quality, IAQ) adalah kondisi udara di ruang tertutup yang memengaruhi kesehatan, kenyamanan, dan produktivitas penghuni. Polutan dalam ruangan sering tidak terdeteksi indera manusia sehingga perlu pemantauan terukur."},
   {p: "Internet of Things (IoT) adalah konsep yang menghubungkan objek fisik seperti sensor dan mikrokontroler ke jaringan sehingga dapat mengumpulkan dan mengirim data secara otomatis. Arsitekturnya terdiri atas penginderaan, komunikasi jaringan, dan pemrosesan data (Atzori et al., 2010)."},
   {p: "Data indikator gas: perangkat memakai MQ-135 (CO₂, NH₃) dan MQ-2 (CO, H₂), mengikuti konfigurasi Solihat et al. (2026). Nilai ppm dihitung relatif terhadap kondisi udara saat perangkat dinyalakan (baseline), jadi bukan konsentrasi absolut. Sensor MQ juga tidak selektif (cross-sensitivity): satu sensor merespons beberapa gas sekaligus, sehingga label gas dibaca sebagai indikator perubahan kondisi udara."},
   {p: "Dashboard adalah media visualisasi yang menampilkan grafik, indikator, dan tabel dalam satu layar agar kondisi mudah dipantau."}
  ],
  qa: [
   {q: "Apa itu baseline dan mengapa penting?", a: ["Baseline adalah nilai acuan pembacaan sensor saat perangkat dinyalakan. Nilai ppm dihitung dari selisih terhadap baseline, sehingga 0 ppm berarti tidak ada kenaikan dibanding kondisi awal. Karena itu perangkat tidak dinyalakan ulang di antara skenario pengujian."], ref: "2.5, 3.12.5, 4.3"},
   {q: "Apa itu cross-sensitivity?", a: ["Sifat sensor MQ yang merespons beberapa gas sekaligus. Contohnya pada skenario berasap: CO₂ dan NH₃ dari MQ-135 ikut naik tinggi walaupun sumbernya satu, yaitu asap."], ref: "2.5, 4.3"},
   {q: "Seberapa akurat nilai ppm di aplikasi?", a: ["Nilainya indikator relatif, bukan konsentrasi absolut terkalibrasi. Kalibrasi menjadi tanggung jawab penelitian IoT rekan; aplikasi hanya memvalidasi format data."], ref: "2.5, 1.4 butir 4"},
   {q: "Apa definisi IoT yang Anda pakai?", a: ["Objek fisik seperti sensor dan mikrokontroler yang terhubung jaringan untuk mengumpulkan, mengirim, dan memproses data secara otomatis, dengan arsitektur penginderaan, komunikasi, dan pemrosesan (Atzori et al., 2010)."], ref: "2.3"}
  ]
 },
 {
  id: "s-teknologi", judul: "Bab II: teknologi aplikasi web", ref: "2.8, 2.13.3",
  isi: [
   {p: "HTTP adalah protokol aplikasi yang stateless berupa permintaan (request) dan tanggapan (response). Metode GET mengambil data, POST mengirim data untuk diproses. Kode status yang dipakai SIMKU: 201 Created (data diterima), 401 Unauthorized (kunci API salah, bila kunci diaktifkan), 422 Unprocessable Content (isi data tidak valid)."},
   {p: "REST adalah gaya arsitektur dengan batasan client-server, stateless, cache, antarmuka seragam, dan sistem berlapis (Fielding, 2000). Perangkat IoT adalah klien yang mengirim POST ke endpoint /api/telemetry."},
   {p: "JSON adalah format pertukaran data berbasis teks yang ringan; mendukung tipe string, number, boolean, null, objek, dan array."},
   {p: "Laravel adalah framework PHP dengan routing, controller, templat Blade, validasi, dan akses basis data. Polanya sejalan dengan MVC: model (Eloquent) mengelola data, view (Blade) menampilkan, controller menangani interaksi. Migration mendefinisikan skema basis data seperti version control. Versi yang dipakai: Laravel 13 dengan PHP 8.3."},
   {p: "Livewire membangun antarmuka reaktif dengan PHP. Direktif wire:poll.5s membuat halaman meminta pembaruan ke server setiap 5 detik, sehingga tampilan mengikuti data terbaru tanpa muat ulang. Tailwind CSS menata tampilan dengan kelas utilitas; Chart.js menggambar grafik garis pada canvas."},
   {p: "MySQL adalah DBMS relasional bersumber terbuka dari Oracle yang memakai SQL."}
  ],
  qa: [
   {q: "Mengapa memakai REST API untuk menerima data?", a: ["Karena sederhana dan umum: perangkat cukup mengirim POST berisi JSON, server menjawab dengan kode status yang jelas (201 atau 422), dan klien serta server terpisah sehingga perangkat dan aplikasi bisa dikembangkan sendiri-sendiri."], ref: "2.8.1"},
   {q: "Bagaimana halaman bisa real-time tanpa muat ulang?", a: ["Komponen Livewire memakai wire:poll.5s sehingga peramban meminta pembaruan setiap 5 detik. Pada pengamatan, Beranda berubah sekitar 2,4 detik setelah data baru dikirim."], ref: "2.8.4, 4.2.1"},
   {q: "Apa itu MVC dan di mana di aplikasi Anda?", a: ["Pemisahan model (data), view (tampilan), dan controller (interaksi). Di SIMKU: model Eloquent (Room, Node, SensorLog), view Blade, serta controller API dan komponen Livewire."], ref: "2.8.3"},
   {q: "Apa beda kode 401 dan 422?", a: ["401 berarti permintaan tidak membawa kredensial yang sah (kunci API), 422 berarti format permintaan dipahami tetapi isinya tidak valid, misalnya nilai CO₂ berupa huruf."], ref: "2.8.1"}
  ]
 },
 {
  id: "s-klasifikasi", judul: "Bab II: klasifikasi berbasis ambang batas", ref: "2.9, 2.10, Tabel 2.3",
  isi: [
   {p: "Klasifikasi berbasis ambang batas (threshold-based classification) menentukan kategori dari rentang nilai; dikenal juga sebagai discretization atau binning. Ambang SIMKU diambil dari satu rujukan, Solihat et al. (2026):"},
   {tabel: {kepala: ["Kategori", "CO₂", "NH₃", "CO", "H₂"], baris: [
     ["Baik", "< 50", "< 40", "< 20", "< 15"], ["Sedang", "< 100", "< 80", "< 50", "< 40"],
     ["Tidak Sehat", "< 150", "< 120", "< 80", "< 60"], ["Berbahaya", "≥ 150", "≥ 120", "≥ 80", "≥ 60"]]}},
   {p: "Batas bersifat eksklusif: CO₂ = 50 ppm sudah Sedang, CO₂ = 150 ppm sudah Berbahaya. Kategori keseluruhan diambil dari kategori terburuk:"},
   {rumus: "KU = max(K_CO₂, K_NH₃, K_CO, K_H₂)"},
   {p: "Pembanding Indonesia: Permenkes Nomor 2 Tahun 2023 menetapkan baku mutu udara dalam ruang CO 9 ppm dan CO₂ 1.000 ppm (rata-rata 8 jam, gas analyzer); NH₃ dan H₂ tidak diberi nilai. Angka ini tidak dapat dibandingkan langsung dengan nilai SIMKU karena baku mutu berlaku untuk konsentrasi absolut terkalibrasi rata-rata 8 jam, sedangkan nilai SIMKU indikator relatif setiap 5 detik. Ambang Solihat dipakai karena disusun untuk konfigurasi sensor dan rumus konversi yang sama."}
  ],
  qa: [
   {q: "Dari mana angka ambang 50, 100, 150 ppm untuk CO₂?", a: ["Dari Solihat et al. (2026), yang memakai sensor MQ-135 dan MQ-2 dengan rumus konversi yang sama dengan perangkat penelitian ini. Ambang ini acuan kategori aplikasi, bukan baku mutu resmi."], ref: "2.10, Tabel 2.3, 1.4 butir 9"},
   {q: "Referensi Indonesia apa yang dipakai untuk kualitas udara ruangan?", a: ["Permenkes Nomor 2 Tahun 2023. Dipakai di tiga tempat: (1) pembanding ambang, yaitu baku mutu CO 9 ppm dan CO₂ 1.000 ppm rata-rata 8 jam di subbab 2.10, beserta alasan tidak bisa dibandingkan langsung; (2) dasar bahwa CO₂, CO, amonia, dan asap memang aspek kesehatan udara dalam ruang, sehingga empat gas yang diklasifikasikan relevan; (3) dasar saran tindakan, yaitu persyaratan ventilasi, terhindar dari asap, bebas bau amoniak, anjuran ventilasi alami atau mekanik, dan KIE lewat media elektronik di subbab 2.11 dan 3.10.1."], ref: "2.10, 2.11, 3.10.1"},
   {q: "Apakah ada SNI yang bisa dibandingkan?", a: ["SNI 19-0232-2005 tentang NAB zat kimia di udara tempat kerja: CO 25 ppm, CO₂ 5.000 ppm, NH₃ 25 ppm, H₂ tanpa NAB numerik. NAB adalah rata-rata tertimbang waktu untuk tenaga kerja maksimal 8 jam per hari atau 40 jam per minggu, dengan paparan singkat 15 menit. Permenkes 2/2023 lebih ketat (CO 9 ppm) karena untuk udara dalam ruang yang dipakai masyarakat umum. Keduanya tidak bisa dibandingkan langsung dengan nilai relatif setiap 5 detik, jadi dipakai sebagai pembanding dan dasar relevansi gas."], ref: "2.10"},
   {q: "Mengapa tidak memakai standar Indonesia?", a: ["Permenkes Nomor 2 Tahun 2023 berlaku untuk konsentrasi absolut yang diukur alat terkalibrasi dan dirata-ratakan 8 jam, sedangkan SIMKU menerima indikator relatif setiap 5 detik dari sensor yang tidak selektif. Peraturan itu dipakai sebagai acuan bahwa CO₂, CO, amonia, dan asap adalah aspek kesehatan udara dalam ruang, bukan sebagai ambang kategori."], ref: "2.10"},
   {q: "Bagaimana kategori keseluruhan ditentukan? Mengapa terburuk?", a: ["Diambil dari kategori terburuk di antara keempat gas, karena satu gas yang buruk sudah cukup menandakan penurunan kualitas udara (pendekatan konservatif)."], ref: "3.9.2"},
   {q: "Berapa kategori untuk CO₂ 49,99 ppm dan 50 ppm?", a: ["49,99 ppm Baik, 50 ppm Sedang, karena batasnya eksklusif. Ini diuji dengan analisis nilai batas pada Tabel 4.4."], ref: "2.15, Tabel 4.4"}
  ]
 },
 {
  id: "s-rekomendasi", judul: "Bab II–III: rekomendasi tindakan preventif", ref: "2.11, 3.10, Tabel 3.16",
  isi: [
   {p: "Rekomendasi tindakan preventif adalah saran untuk mencegah atau mengurangi paparan polutan. U.S. EPA menyebut tiga strategi: pengendalian sumber, peningkatan ventilasi, dan pembersihan udara. Tingkat urgensi mengikuti prinsip penyampaian AQI: anjuran makin tegas seiring kategori memburuk."},
   {p: "Permenkes Nomor 2 Tahun 2023 mensyaratkan udara dalam ruang memiliki sirkulasi atau ventilasi, terhindar dari asap, bebas bau terutama H₂S dan amoniak, dan bebas debu; menganjurkan ventilasi alami atau mekanik dan tidak merokok di dalam ruangan; serta menyebut komunikasi, informasi, dan edukasi (KIE) lewat media elektronik."},
   {tabel: {kepala: ["Kategori", "Tingkat", "Saran"], baris: [
     ["Baik", "Normal", "Kondisi udara relatif baik. Pertahankan ventilasi ruangan."],
     ["Sedang", "Waspada", "Tingkatkan sirkulasi udara, misalnya dengan membuka jendela atau pintu."],
     ["Tidak Sehat", "Perlu Tindakan", "Tingkatkan ventilasi, periksa dan kurangi sumber polutan seperti asap atau gas, serta kurangi aktivitas di dalam ruangan."],
     ["Berbahaya", "Segera Bertindak", "Segera tingkatkan ventilasi, hentikan sumber polutan, dan pertimbangkan meninggalkan ruangan sementara sampai kondisi udara membaik."]]}},
   {p: "Satu-satunya masukan aturan adalah kategori keseluruhan dari data terbaru; tidak memakai tren, prediksi, atau durasi paparan. Alasan rule-based: mudah diterapkan real-time, tidak butuh komputasi kompleks, transparan, dan mudah diuji."}
  ],
  qa: [
   {q: "Dari mana sumber isi rekomendasi?", a: ["Jenis tindakan dari tiga strategi U.S. EPA, tingkat urgensi dari prinsip penyampaian AQI, dan selaras dengan persyaratan serta anjuran Permenkes Nomor 2 Tahun 2023. Pemetaannya ke empat kategori adalah rancangan peneliti yang umum dan bukan saran medis."], ref: "2.11, 3.10.1"},
   {q: "Apakah ini health advisory?", a: ["Bukan, namanya rekomendasi tindakan preventif. Anjuran kesehatan resmi seperti pernyataan kehati-hatian AQI disusun lembaga berwenang dari konsentrasi terukur dan risiko kesehatan. SIMKU hanya memetakan kategori indikator relatif ke tindakan umum (ventilasi, kurangi sumber), bukan saran medis atau diagnosis."], ref: "2.11, 3.10.1"},
   {q: "Dari mana durasi paparan untuk rekomendasi?", a: ["Rekomendasi tidak memakai durasi paparan, hanya kategori data terbaru. Angka 8 jam (Permenkes, SNI) dan 15 menit (SNI) adalah periode rata-rata pengukuran dengan alat yang sesuai, sehingga tidak dipakai untuk pembacaan setiap 5 detik. Saran juga tidak menyebut batas waktu berada di ruangan."], ref: "3.10.1"},
   {q: "Mengapa tidak memakai machine learning atau fuzzy?", a: ["Aturan berbasis kategori mudah diterapkan real-time, transparan, dan setiap kategori menghasilkan satu saran pasti sehingga mudah diuji. Prediksi juga berada di luar lingkup."], ref: "3.10.4"},
   {q: "Mengapa rekomendasi hanya dari kategori keseluruhan, bukan per gas?", a: ["Agar saran tunggal dan jelas bagi pengguna awam. Informasi per gas tetap tampil sebagai kategori setiap gas dan penyebab utama di samping rekomendasi."], ref: "3.10.1"}
  ]
 },
 {
  id: "s-pemodelan", judul: "Bab II: flowchart, UML, basis data, dan ERD", ref: "2.12, 2.13, Tabel 2.4–2.6",
  isi: [
   {p: "Flowchart adalah representasi grafis alur penyelesaian masalah dengan simbol standar ISO 5807 (terminator, proses, data, keputusan, garis alir). Flowchart bukan bagian UML."},
   {p: "UML (Unified Modeling Language) adalah bahasa pemodelan visual perangkat lunak. Use case diagram menggambarkan fungsi sistem dari sudut pandang aktor: aktor (orang, sistem, atau perangkat di luar sistem), use case (fungsi bernilai bagi aktor, digambar elips), asosiasi, «include» (selalu menjalankan use case lain), dan «extend» (perilaku tambahan pada kondisi tertentu). Setiap use case dilengkapi skenario: nama, aktor, prakondisi, alur utama, alur alternatif."},
   {p: "Activity diagram menggambarkan aliran aktivitas dengan notasi UML: initial node, activity final node, action, decision node dengan guard [syarat], merge node, partisi atau swimlane, dan time event."},
   {p: "Basis data relasional menyimpan data dalam tabel. Kunci primer (primary key) bernilai unik dan tidak kosong; kunci tamu (foreign key) merujuk kunci primer tabel lain; integritas referensial mewajibkan nilai kunci tamu ada di tabel rujukan atau NULL bila diperbolehkan."},
   {p: "ERD (Entity Relationship Diagram) diperkenalkan Chen (1976): entitas (sesuatu yang dapat dibedakan), atribut (sifat entitas), relasi (keterkaitan), dan kardinalitas (1:1, 1:N, M:N). SIMKU memakai notasi crow's foot:"},
   {tabel: {kepala: ["Simbol di ujung garis", "Makna"], baris: [["Dua garis tegak", "Tepat satu"], ["Lingkaran dan garis tegak", "Nol atau satu"], ["Garis tegak dan kaki gagak", "Satu atau banyak"], ["Lingkaran dan kaki gagak", "Nol atau banyak"]]}}
  ],
  qa: [
   {q: "Apa beda flowchart dan activity diagram?", a: ["Keduanya menggambarkan alur. Flowchart memakai simbol ISO 5807 dan bukan bagian UML; activity diagram adalah notasi UML dengan initial/final node, decision dengan guard, merge, dan swimlane."], ref: "2.12.1, 2.12.4"},
   {q: "Apa beda «include» dan «extend»?", a: ["«include» berarti use case selalu menjalankan use case lain, misalnya Menerima dan Memvalidasi Data ppm selalu menyertakan Menentukan Kategori dan Menghasilkan Rekomendasi. «extend» hanya berjalan pada kondisi tertentu."], ref: "2.12.3"},
   {q: "Apa itu kardinalitas? Beri contoh di sistem Anda.", a: ["Batasan jumlah keterlibatan entitas dalam relasi. Contoh: satu perangkat (nodes) memiliki nol atau banyak data pembacaan (sensor_logs), dan setiap data pembacaan dimiliki tepat satu perangkat (1:N)."], ref: "2.13.2, 3.7.5"},
   {q: "Apa itu kunci tamu dan integritas referensial di sistem Anda?", a: ["sensor_logs.node_id adalah kunci tamu yang merujuk nodes.id, sehingga basis data menolak data pembacaan untuk perangkat yang tidak ada. nodes.room_id juga kunci tamu tetapi boleh kosong."], ref: "2.13.1"}
  ]
 },
 {
  id: "s-metode-teori", judul: "Bab II: Waterfall, black-box, dan UEQ", ref: "2.14–2.16, Tabel 2.7",
  isi: [
   {p: "Waterfall adalah model pengembangan perangkat lunak berurutan: analisis kebutuhan, perancangan, implementasi, pengujian, pemeliharaan (Gambar 2.1). Setiap tahap diselesaikan sebelum tahap berikutnya."},
   {p: "Black-box testing menguji fungsi berdasarkan masukan dan keluaran tanpa melihat kode. Teknik yang dipakai: equivalence partitioning (membagi masukan ke kelas valid dan tidak valid, misalnya empat kelas CO₂) dan boundary value analysis (menguji tepat di batas dan sekitarnya)."},
   {p: "UEQ (User Experience Questionnaire, Laugwitz et al., 2008) berisi 26 butir pasangan kata berlawanan dengan skala 7 titik, dikelompokkan ke enam skala:"},
   {tabel: {kepala: ["Skala", "Kelompok", "Yang diukur", "Butir"], baris: [
     ["Attractiveness", "Daya tarik", "Kesan suka secara keseluruhan", "1, 12, 14, 16, 24, 25"],
     ["Perspicuity", "Pragmatis", "Mudah dikenali dan dipelajari", "2, 4, 13, 21"],
     ["Efficiency", "Pragmatis", "Tugas selesai tanpa usaha berlebih", "9, 20, 22, 23"],
     ["Dependability", "Pragmatis", "Rasa memegang kendali", "8, 11, 17, 19"],
     ["Stimulation", "Hedonis", "Senang dan termotivasi", "5, 6, 7, 18"],
     ["Novelty", "Hedonis", "Kesan inovatif dan kreatif", "3, 10, 15, 26"]]}},
   {p: "Jawaban 1–7 diubah ke −3 sampai +3. Butir 3, 4, 5, 9, 10, 12, 17, 18, 19, 21, 23, 24, dan 25 dibalik karena kata positifnya di kiri. Rata-rata skala > 0,8 berarti positif, −0,8 sampai 0,8 netral, < −0,8 negatif. Cronbach's alpha > 0,7 menandakan butir dalam satu skala konsisten. Rata-rata skala dibandingkan benchmark Schrepp et al. (2017): Excellent, Good, Above Average, Below Average, Bad. Versi Bahasa Indonesia: Santoso et al. (2016)."}
  ],
  qa: [
   {q: "Mengapa Waterfall, bukan Agile?", a: ["Waterfall tepat bila kebutuhan sudah jelas dan kecil kemungkinannya berubah (Sommerville, 2016; Pressman & Maxim, 2020). Di sini format data perangkat, empat gas, ambang Solihat, dan aturan rekomendasi sudah tetap sebelum pembangunan, dan aplikasi dikerjakan satu orang dalam waktu terbatas."], ref: "2.14, 3.5"},
   {q: "Apa kelebihan dan kekurangan Waterfall?", a: ["Kelebihan: setiap tahap menghasilkan dokumen sebelum lanjut, sehingga proses terlihat dan kemajuan mudah dipantau. Kekurangan: tahapnya kaku, sulit menyesuaikan diri bila kebutuhan berubah di tengah jalan."], ref: "2.14"},
   {q: "Bagaimana Waterfall diterapkan di aplikasi Anda?", a: ["Analisis kebutuhan: 13 KF dan 6 KNF (3.5.1). Desain: arsitektur, flowchart, use case, activity diagram, ERD, wireframe (3.6–3.8). Implementasi: Laravel, Livewire, Tailwind CSS, Chart.js, MySQL (4.1). Pengujian: black-box dari kebutuhan dan UEQ (4.2–4.4). Pemeliharaan: terbatas pada perbaikan selama pengembangan."], ref: "3.5"},
   {q: "Mengapa black-box, bukan white-box?", a: ["Tujuannya memastikan fungsi sesuai kebutuhan pengguna, jadi diuji dari masukan dan keluaran tanpa melihat kode, dengan equivalence partitioning dan boundary value analysis."], ref: "2.15"},
   {q: "Mengapa UEQ, bukan SUS?", a: ["UEQ mengukur aspek kegunaan (efisiensi, kejelasan, ketepatan) sekaligus pengalaman (stimulasi, kebaruan), memiliki benchmark, dan sudah tersedia versi Bahasa Indonesia."], ref: "2.16"},
   {q: "Mengapa sebagian butir UEQ dibalik?", a: ["Posisi kata positif diacak; pada 13 butir kata positifnya di kiri, sehingga nilainya dibalik agar +3 selalu berarti paling positif."], ref: "2.16.2, 3.12.6"},
   {q: "Apa arti Cronbach's alpha?", a: ["Ukuran konsistensi butir dalam satu skala; di atas 0,7 dianggap konsisten. Nilainya memakai varians tiap butir dan varians total skor skala."], ref: "2.16.2"}
  ]
 },
 {
  id: "s-bab3-metode", judul: "Bab III: metode R&D, objek, sumber data", ref: "3.1–3.4, Tabel 3.1–3.3",
  isi: [
   {p: "Metode penelitian: Research and Development (R&D) dengan pendekatan pengembangan sistem; produknya aplikasi web yang divalidasi dengan black-box dan UEQ. Penerapan sepuluh langkah R&D Sugiyono (2019):"},
   {tabel: {kepala: ["Langkah", "Status"], baris: [
     ["1 Potensi dan masalah", "Dilakukan"], ["2 Pengumpulan data", "Dilakukan"], ["3 Desain produk", "Dilakukan"],
     ["4 Validasi desain", "Tidak dilakukan terpisah"], ["5 Revisi desain", "Tidak dilakukan terpisah"],
     ["6 Uji coba produk", "Dilakukan (black-box dan tiga kondisi ruangan)"], ["7 Revisi produk", "Tidak diperlukan"],
     ["8 Uji coba pemakaian", "Dilakukan terbatas (UEQ)"], ["9 Revisi produk", "Tidak dilakukan; jadi saran"], ["10 Produksi massal", "Tidak dilakukan"]]}},
   {p: "Produk berhenti pada prototipe yang diuji di satu ruangan, tanpa produksi massal atau komersialisasi."},
   {p: "Lab. DSK dipilih karena: dipakai belajar mengajar mahasiswa Teknik Elektro UNRI (jurusan yang menaungi Prodi S1 Teknik Informatika), ada alat laboratorium sehingga mewakili ruang praktikum, dan AC terpasang tetapi tidak berfungsi sehingga udara tidak dikendalikan pendingin."},
   {p: "Konfigurasi sensor dari sisi aplikasi: sama dengan Solihat et al. (2026) sehingga ambangnya berlaku, sensor murah dan umum dipakai, dan responsnya terhadap asap, gas mudah terbakar, serta amonia sesuai kondisi Lab. DSK dan persyaratan Permenkes. Teknik pengumpulan data: observasi data sensor, wawancara calon pengguna, studi literatur, dokumentasi pengujian, dan kuesioner UEQ."}
  ],
  qa: [
   {q: "Sampai tahap mana penelitian R&D Anda?", a: ["Sampai uji coba produk dan uji coba pemakaian terbatas. Validasi desain oleh ahli, revisi berdasarkan uji pemakaian, dan produksi massal tidak dilakukan; produk berupa prototipe yang diuji di Lab. DSK."], ref: "3.1, Tabel 3.1"},
   {q: "Mengapa revisi produk (langkah 7) tidak diperlukan, padahal ada hasil sesuai sebagian?", a: ["Uji coba tidak menemukan kesalahan fungsi: 29 skenario black-box Valid dan kategori 180 data sesuai ambang. Hasil sesuai sebagian pada ruangan tertutup berasal dari kondisi pengujian, yaitu CO₂ tidak mencapai ambang Sedang, bukan dari kesalahan aplikasi. Jadi yang perlu diulang pengujiannya, bukan produknya, dan itu dicatat sebagai keterbatasan dan saran."], ref: "Tabel 3.1, 4.5, 5.2"},
   {q: "Apa hubungan R&D dan Waterfall?", a: ["R&D adalah metode penelitian, sedangkan Waterfall adalah model pengembangan perangkat lunak di dalam langkah desain dan pembuatan produk. Tahap pengujian Waterfall sekaligus menjadi validasi produk R&D."], ref: "3.1, 3.5"},
   {q: "Mengapa ruang uji di Lab. DSK? Di foto ada AC.", a: ["Ruang belajar mahasiswa Teknik Elektro, ada alat laboratorium, dan AC yang terpasang tidak berfungsi, sehingga udara tidak dikendalikan pendingin dan efek membuka atau menutup ruangan dapat diamati."], ref: "3.2, Gambar 4.19"},
   {q: "Siapa yang diwawancara dan apa hasilnya?", a: ["Naskah menyebut wawancara dengan calon pengguna untuk mengetahui informasi dan bentuk tampilan yang dibutuhkan. Siapkan jawaban lisan atau bukti tentang narasumber dan hasilnya, karena belum dirinci di naskah."], ref: "3.4"}
  ]
 },
 {
  id: "s-bab3-rancang", judul: "Bab III: kebutuhan, arsitektur, dan perancangan", ref: "3.5–3.8",
  isi: [
   {p: "Kebutuhan fungsional ada 13 (KF-01 sampai KF-13): menerima data JSON lewat API, memvalidasi dan mencatat data ditolak, mengklasifikasikan per gas, menentukan kategori keseluruhan dan penyebab utama, menentukan rekomendasi, menyimpan data dan hasil olahan, serta tujuh halaman (Beranda, Detail Ruangan, Riwayat, Rekomendasi, Status Perangkat, Panduan, Kuesioner). Kebutuhan non-fungsional ada 6: aksesibilitas tanpa login, pembaruan otomatis 5 detik, integritas data, kemudahan penggunaan, kemudahan pemeliharaan (ambang dan teks di berkas konfigurasi), dan batasan informasi."},
   {p: "Arsitektur tiga lapisan (Gambar 3.1): IoT Layer (perangkat, di luar lingkup), Processing Layer (validasi, klasifikasi, rekomendasi, penyimpanan di MySQL), dan Presentation Layer (tujuh halaman Livewire untuk pengguna)."},
   {p: "Perancangan: flowchart sistem (Gambar 3.2); use case diagram dengan dua aktor dan sepuluh use case UC-01 sampai UC-10 beserta skenario (Tabel 3.6–3.15); tiga activity diagram (penerimaan dan pengolahan data, melihat Beranda dan rekomendasi, mengisi kuesioner); ERD (Gambar 3.7); dan wireframe tujuh halaman (Gambar 3.8–3.15)."},
   {tabel: {kepala: ["Tabel basis data", "Isi", "Relasi"], baris: [
     ["rooms", "Ruangan (kode, nama, deskripsi)", "Satu ruangan memiliki nol atau banyak perangkat"],
     ["nodes", "Perangkat (kode AIR-001, nama, status aktif)", "room_id boleh kosong; satu perangkat memiliki nol atau banyak pembacaan"],
     ["sensor_logs", "Nilai ppm empat gas, waktu, kategori per gas, kategori keseluruhan, penyebab utama, tingkat rekomendasi", "node_id wajib, merujuk nodes"],
     ["telemetry_rejections", "Payload yang ditolak dan alasannya", "Berdiri sendiri"],
     ["ueq_responses", "Jawaban 26 butir UEQ dan nama opsional", "Berdiri sendiri"]]}}
  ],
  qa: [
   {q: "Jelaskan arsitektur sistem Anda.", a: ["Tiga lapisan: perangkat IoT mengirim JSON lewat HTTP POST ke /api/telemetry; Processing Layer di Laravel memvalidasi, mengklasifikasikan, menentukan rekomendasi, lalu menyimpan ke MySQL; Presentation Layer menampilkan tujuh halaman yang diperbarui setiap 5 detik. Garis putus-putus pada Gambar 3.1 menandai batas lingkup pengembangan."], ref: "3.6, Gambar 3.1"},
   {q: "Siapa saja aktornya dan berapa use case?", a: ["Dua aktor: Pengguna dan Perangkat IoT. Ada sepuluh use case, dari Menerima dan Memvalidasi Data ppm sampai Mengisi Kuesioner UEQ."], ref: "3.7.2, Tabel 3.6–3.15"},
   {q: "Jelaskan ERD Anda.", a: ["Lima tabel: rooms, nodes, sensor_logs, telemetry_rejections, ueq_responses. rooms ke nodes satu ke banyak (room_id boleh kosong), nodes ke sensor_logs satu ke banyak (node_id wajib). telemetry_rejections dan ueq_responses tidak berelasi karena data ditolak bisa berasal dari perangkat tak terdaftar dan jawaban kuesioner tidak terkait perangkat."], ref: "3.7.5, Gambar 3.7"},
   {q: "Mengapa kategori dan rekomendasi disimpan, bukan dihitung ulang setiap tampil?", a: ["Agar setiap data pembacaan menyimpan hasil olahan saat diterima, riwayat dan CSV tetap konsisten, dan halaman tidak perlu menghitung ulang."], ref: "KF-06, 4.1.1"},
   {q: "Ada berapa kebutuhan non-fungsional?", a: ["Enam, KNF-01 sampai KNF-06. Gambar 2.1 juga sudah diperbaiki menjadi enam."], ref: "Tabel 3.5"}
  ]
 },
 {
  id: "s-bab3-olah", judul: "Bab III: pengolahan data dan rencana pengujian", ref: "3.9, 3.12, Tabel 3.18–3.25",
  isi: [
   {p: "Contoh pengolahan: CO₂ 70 (Sedang), NH₃ 30 (Baik), CO 55 (Tidak Sehat), H₂ 10 (Baik) → kategori keseluruhan Tidak Sehat, penyebab utama CO, rekomendasi Perlu Tindakan. Bila beberapa gas sama-sama terburuk, semuanya menjadi penyebab utama; bila Baik, penyebab tidak ditampilkan."},
   {p: "Rencana pengujian lima aspek: fungsional aplikasi (9 skenario), validasi data (5), klasifikasi (7) dan nilai batas (4), rekomendasi (4), sehingga 29 skenario black-box; ditambah tiga kondisi ruangan (Tabel 3.23) dan UEQ."},
   {p: "Jumlah responden UEQ dihitung dari interval kepercayaan 95% (Schrepp, 2023; Montgomery & Runger, 2014):"},
   {rumus: "n = (1,96 × s / E)² = (1,96 × 1,01 / 0,4)² ≈ 24,5 → minimal 25 jawaban layak olah"},
   {p: "s = 1,01 adalah batas atas kesepakatan sedang (konservatif); E = 0,4 membuat skala dengan rata-rata ≥ 1,2 tetap positif karena batas bawah intervalnya ≥ 0,8. Jawaban mencurigakan dikeluarkan dengan heuristik Handbook UEQ: selisih nilai butir dalam satu skala > 3 pada tiga skala atau lebih, atau lebih dari 15 butir dijawab sama."}
  ],
  qa: [
   {q: "Mengapa minimal 25 responden?", a: ["Dari rumus ukuran sampel interval kepercayaan rata-rata dengan simpangan baku konservatif 1,01 dan setengah lebar interval 0,4, hasilnya 24,5 dibulatkan 25. Dengan itu skala ber-rata-rata ≥ 1,2 dapat dinyatakan positif dengan yakin."], ref: "3.12.6"},
   {q: "Ada berapa skenario black-box dan apa saja?", a: ["29: 9 fungsional halaman, 5 validasi data, 7 klasifikasi, 4 nilai batas ambang, 4 rekomendasi."], ref: "3.12, Tabel 4.6"},
   {q: "Bagaimana skenario tiga kondisi ruangan?", a: ["Ruangan normal, tertutup (pintu dan jendela ditutup), dan berasap (sumber asap terkontrol di dekat sensor), masing-masing 5 menit berurutan tanpa menyalakan ulang perangkat."], ref: "3.12.5, Tabel 3.23, 4.3"},
   {q: "Mengapa skenario ventilasi berbeda tidak dipakai?", a: ["Masukan penguji menyebutnya sebagai contoh; tiga kondisi sudah menguji apakah kategori dan rekomendasi mengikuti kondisi ruangan. Pastikan alasan ini sama dengan yang disepakati pembimbing."], ref: "3.12.5"}
  ]
 },
 {
  id: "s-bab4-implementasi", judul: "Bab IV: hasil implementasi dan black-box", ref: "4.1, 4.2, Tabel 4.1–4.6",
  isi: [
   {p: "Aplikasi terdiri atas penerimaan data, klasifikasi, rekomendasi, pengolahan UEQ, dan tujuh halaman (Tabel 4.1). Data masuk setiap 5 detik ke /api/telemetry; perangkat harus terdaftar, nilai gas angka tidak negatif, dan waktu berformat benar. Data tidak valid ditolak dan dicatat terpisah. Basis data diisi satu ruangan (Lab. DSK) dan satu perangkat (AIR-001)."},
   {p: "Hasil black-box: seluruh 29 skenario Valid. Empat bagian tampilan diamati langsung di peramban: Beranda berubah sekitar 2,4 detik setelah data baru dikirim tanpa muat ulang, grafik berganti gas dan rentang, pagination Riwayat berpindah ke halaman 2, dan waktu data terakhir di Status Perangkat sama dengan waktu kirim."},
   {tabel: {kepala: ["Pengujian", "Skenario", "Valid"], baris: [["Fungsional aplikasi", "9", "9"], ["Validasi data", "5", "5"], ["Klasifikasi", "7", "7"], ["Nilai batas ambang", "4", "4"], ["Rekomendasi", "4", "4"], ["Jumlah", "29", "29"]]}}
  ],
  qa: [
   {q: "Apa yang terjadi bila data rusak dikirim?", a: ["Server menjawab 422 dengan pesan galat, data tidak disimpan sebagai pembacaan dan tidak ditampilkan, tetapi dicatat di telemetry_rejections beserta alasannya."], ref: "4.1.1, Tabel 4.2"},
   {q: "Bagaimana Anda membuktikan tampilan berubah tanpa muat ulang?", a: ["Diamati di peramban: data baru berkategori Tidak Sehat dikirim saat Beranda terbuka, dan sekitar 2,4 detik kemudian kategori, rekomendasi, dan nilai gas berubah tanpa navigasi halaman."], ref: "4.2.1, Gambar 4.12"},
   {q: "Seluruh skenario Valid, apakah aplikasi bebas bug?", a: ["Tidak berarti bebas bug; artinya seluruh skenario yang disusun dari kebutuhan fungsional memberi hasil sesuai harapan. Batasan pengujian dibahas di 4.5."], ref: "4.2, 4.5"}
  ]
 },
 {
  id: "s-bab4-ruang", judul: "Bab IV: hasil pengujian tiga kondisi ruangan", ref: "4.3, Tabel 4.7–4.8",
  isi: [
   {p: "Dilaksanakan Jumat, 13 November 2026, pukul 17.45–18.00 WIB di Lab. DSK, masing-masing 5 menit; 180 data diterima (60 per skenario), rata-rata setiap 5 detik, selang terlama 7 detik. Sumber asap: rokok elektronik sekitar 30 cm dari sensor."},
   {tabel: {kepala: ["Skenario", "Kategori dominan", "Rentang ppm", "Rekomendasi", "Kesesuaian"], baris: [
     ["Normal", "Baik (60/60)", "CO₂ 0–3,17; NH₃ 0–2,54; CO 0–5,25; H₂ 0–3,15", "Normal", "Sesuai"],
     ["Tertutup", "Baik (60/60)", "CO₂ 0–13,92; NH₃ 0–11,13; CO 0–4,27; H₂ 0–2,56", "Normal", "Sesuai sebagian"],
     ["Berasap", "Tidak Sehat (29/60)", "CO₂ 2,56–223,88; NH₃ 2,05–179,10; CO 29,24–115,48; H₂ 17,54–69,29", "Waspada, Perlu Tindakan, Segera Bertindak", "Sesuai"]]}},
   {p: "Kategori dan rekomendasi pada seluruh 180 data sesuai ambang dan aturan. Ruangan tertutup sesuai sebagian: kategori benar menurut ambang, tetapi CO₂ hanya naik sesaat (puncak 13,92 ppm) dan tidak mencapai ambang Sedang 50 ppm dalam 5 menit. Pada skenario berasap, CO langsung 115,48 ppm (Berbahaya), lalu CO₂ dan NH₃ ikut naik karena cross-sensitivity; kategori berganti Sedang 7, Tidak Sehat 29, Berbahaya 24 data."}
  ],
  qa: [
   {q: "Mengapa skenario ruangan tertutup hanya sesuai sebagian?", a: ["CO₂ tidak naik bertahap dan tidak mencapai ambang Sedang dalam 5 menit, sehingga perubahan kategori yang diharapkan tidak teramati. Aplikasi tetap bekerja benar: puncak CO₂ 13,92 ppm masih di bawah ambang Sedang 50 ppm, jadi kategori Baik memang yang seharusnya tampil. Yang tidak terjadi adalah kenaikan CO₂ yang diharapkan dari kondisi ruangan, bukan kesalahan klasifikasi. Durasi 5 menit kemungkinan terlalu singkat dan penghuninya sedikit, sehingga pengujian ulang dengan durasi lebih lama dijadikan saran."], ref: "4.3"},
   {q: "Mengapa CO₂ dan NH₃ ikut tinggi saat berasap?", a: ["Karena sensor MQ-135 tidak selektif dan merespons asap; yang dinilai adalah kesesuaian kategori dan rekomendasi dengan nilai yang diterima, bukan ketepatan ppm per gas."], ref: "4.3, 2.5"},
   {q: "Rokok elektronik tidak membakar, kenapa CO sampai 115 ppm?", a: ["Rokok elektronik memanaskan cairan menjadi aerosol (CDC, 2024), jadi angka berlabel CO itu bukan kadar karbon monoksida sebenarnya, melainkan respons MQ-2 yang tidak selektif terhadap aerosol. Kategori naik-turun karena hembusan tidak terus-menerus: kadar dekat sensor naik lalu turun saat aerosol menyebar."], ref: "4.3"},
   {q: "Apakah hasil ruangan tertutup sesuai teori?", a: ["Teorinya CO₂ naik bertahap dari pernapasan saat ventilasi berkurang, lajunya tergantung jumlah penghuni, aktivitas, volume, dan ventilasi (Persily & de Jonge, 2017). Data menunjukkan lonjakan sesaat, bukan kenaikan bertahap, dan NH₃ dari sensor yang sama juga naik, jadi itu respons sensor MQ-135 secara umum. Skenario ini belum membuktikan respons terhadap kenaikan CO₂."], ref: "4.3"},
   {q: "Apakah pengujian ini menilai akurasi ppm?", a: ["Tidak. Yang dinilai apakah kategori dan rekomendasi berubah mengikuti kondisi ruangan dan sesuai ambang serta aturan."], ref: "4.3"},
   {q: "Mengapa nilai banyak yang 0,00 ppm?", a: ["Nilai dihitung relatif terhadap baseline; 0,00 berarti tidak ada kenaikan dibanding kondisi saat perangkat dinyalakan."], ref: "4.3, 2.5"}
  ]
 },
 {
  id: "s-bab4-ueq", judul: "Bab IV: hasil evaluasi UEQ", ref: "4.4, Tabel 4.9–4.11, Gambar 4.19",
  isi: [
   {p: "34 jawaban masuk pada 10–13 November 2026; 7 dikeluarkan dengan heuristik (selisih butir > 3 pada ≥ 3 skala), sehingga 27 diolah (memenuhi minimal 25). Profil: 18 laki-laki, 9 perempuan, seluruhnya angkatan 2023."},
   {tabel: {kepala: ["Skala", "Rata-rata", "SD", "Alpha", "Benchmark"], baris: [
     ["Attractiveness", "1,64", "0,59", "0,12", "Good"], ["Perspicuity", "1,94", "0,45", "−0,62", "Excellent"],
     ["Efficiency", "1,54", "0,87", "0,48", "Good"], ["Dependability", "1,61", "0,64", "−0,10", "Good"],
     ["Stimulation", "1,46", "0,60", "−0,12", "Good"], ["Novelty", "1,46", "0,79", "0,30", "Excellent"]]}},
   {p: "Keenam skala positif dan batas bawah interval 95% semuanya di atas 0,8. Butir tertinggi: rumit–sederhana (2,19) dan jelas–membingungkan (2,15). Terendah: kreatif–monoton dan bermanfaat–kurang bermanfaat (1,22). Cronbach's alpha keenam skala di bawah 0,7, sehingga hasil dibaca sebagai gambaran umum kesan responden. Pembalikan butir sudah diperiksa dan benar: rata-rata jawaban mentah butir yang kata positifnya di kiri 2,44, butir lainnya 5,67, dan hanya 7% jawaban butir positif-kiri yang condong negatif."}
  ],
  qa: [
   {q: "Di basis data ada 34 jawaban, mengapa yang diolah 27?", a: ["Tujuh jawaban dikeluarkan dengan heuristik Handbook UEQ (Schrepp, 2023) karena selisih nilai butir dalam satu skala lebih dari 3 pada tiga skala atau lebih, yang menandakan jawaban tidak konsisten. Tidak ada yang menjawab nilai sama lebih dari 15 butir."], ref: "4.4"},
   {q: "Jawaban mana yang dikeluarkan dan apa buktinya?", a: ["Id 3, 73, 77, 86, 87, 90, dan 95; masing-masing rentangnya lebih dari 3 pada 3–4 skala. Buktinya berkas docs/naskah/terbaru/ueq-bukti-penyaringan.csv: 34 jawaban tanpa nama, rentang tiap skala, jumlah skala yang melanggar, dan statusnya. Perhitungan ulang dari data mentah menghasilkan 27 id yang sama dengan yang diolah."], ref: "4.4, ueq-bukti-penyaringan.csv"},
   {q: "Bagaimana Anda memastikan pembalikan butir sudah benar?", a: ["Butir dan urutan kiri-kanan di formulir sama dengan versi resmi UEQ Bahasa Indonesia, dan daftar butir yang dibalik sesuai versi resmi. Datanya juga menunjukkan responden membaca arah dengan benar: butir positif-kiri rata-rata mentah 2,44, butir positif-kanan 5,67, dan hanya 7% jawaban butir positif-kiri yang condong ke sisi negatif. Korelasi butir dengan total skalanya mendekati nol baik pada butir yang dibalik maupun tidak, jadi alpha rendah bukan akibat salah balik."], ref: "4.4"},
   {q: "Alpha Anda rendah bahkan negatif. Bagaimana menyikapinya?", a: ["Jujur diakui sebagai keterbatasan: jawaban dalam satu skala belum konsisten, sehingga rata-rata skala dibaca sebagai gambaran umum, bukan ukuran yang andal per skala. Naskah menyebut dua kemungkinan penyebab: variasi antarresponden kecil karena hampir semua positif, atau responden belum memperhatikan butir yang kata positifnya di kiri. Bila didesak soal yang kedua, sampaikan bahwa pembalikan sudah diperiksa dan benar (rata-rata mentah butir positif-kiri 2,44 vs positif-kanan 5,67). Variasi antarresponden yang kecil (simpangan baku skala 0,45–0,87) dan jumlah responden yang terbatas dapat membuat alpha tidak stabil, tetapi penyebab pastinya tidak dapat dipastikan dari data ini. Jangan menebak lebih jauh dari itu."], ref: "4.4, 4.5 batasan keempat"},
   {q: "Skala mana yang tertinggi dan apa artinya?", a: ["Perspicuity (1,94, Excellent): responden menilai aplikasi mudah dipahami, sesuai tujuan menyajikan kategori dan saran bagi pengguna awam."], ref: "4.4, 4.5"},
   {q: "Butir terendah apa dan apa tindak lanjutnya?", a: ["Kreatif–monoton dan bermanfaat–kurang bermanfaat (1,22). Tindak lanjutnya menjadi saran 5: fitur pemberitahuan dan tampilan yang lebih menarik."], ref: "4.4, 5.2"}
  ]
 },
 {
  id: "s-pembahasan", judul: "Bab IV–V: pembahasan, kesimpulan, saran", ref: "4.5, 5.1, 5.2",
  isi: [
   {p: "Tujuan 1 tercapai: aplikasi menerima, memvalidasi, menyimpan, dan menyajikan data pada tujuh halaman yang diperbarui otomatis; di Lab. DSK diterima 180 data dalam 15 menit. Tujuan 2 tercapai: empat aturan menghasilkan rekomendasi yang tepat dan mengikuti kategori setiap data. Tujuan 3 tercapai dengan dua catatan: skenario tertutup sesuai sebagian dan konsistensi UEQ rendah."},
   {ul: [
     "Batasan 1: nilai ppm indikator relatif terhadap baseline.",
     "Batasan 2: ambang Tabel 2.3 acuan kategori aplikasi, bukan baku mutu resmi.",
     "Batasan 3: satu ruangan (AC tidak berfungsi) dan satu perangkat; responden terbatas mahasiswa yang belajar di sana.",
     "Batasan 4: Cronbach's alpha UEQ di bawah 0,7."]},
   {ol: [
     "Saran 1: kalibrasi sensor terhadap alat ukur acuan.",
     "Saran 2: pengujian di beberapa ruangan dengan durasi ruangan tertutup lebih lama.",
     "Saran 3: fitur pemberitahuan saat kualitas udara memburuk.",
     "Saran 4: parameter tambahan seperti suhu, kelembapan, PM2.5 dengan ambang resmi.",
     "Saran 5: perbaikan dari butir UEQ terendah, responden lebih banyak, dan penjelasan bahwa kata positif sebagian butir ada di kiri."]}
  ],
  qa: [
   {q: "Apakah ketiga tujuan tercapai?", a: ["Ya. Tujuan 1 dan 2 tercapai penuh; tujuan 3 tercapai dengan catatan skenario tertutup sesuai sebagian dan konsistensi UEQ yang rendah."], ref: "4.5, 5.1"},
   {q: "Apa kelemahan penelitian Anda?", a: ["Nilai ppm relatif, ambang bukan baku mutu resmi, satu ruangan dan satu perangkat, responden terbatas, dan alpha UEQ rendah."], ref: "4.5"},
   {q: "Jika dilanjutkan, apa yang akan dikembangkan?", a: ["Kalibrasi sensor, pengujian beberapa ruangan dengan durasi lebih lama, notifikasi, parameter tambahan dengan ambang resmi, dan evaluasi UEQ yang lebih luas."], ref: "5.2"}
  ]
 }
];

const WEBAPP = [
 {
  id: "w-stack", judul: "Gambaran aplikasi dan teknologi", ref: "Tabel 3.17, composer.json, package.json",
  isi: [
   {tabel: {kepala: ["Komponen", "Teknologi"], baris: [["Backend", "Laravel 13, PHP 8.3"], ["Basis data", "MySQL (pengujian otomatis memakai SQLite di memori)"], ["Frontend", "Blade, Livewire 4, Tailwind CSS 4, Chart.js 4"], ["API", "REST, JSON"], ["Sumber data", "Perangkat IoT eksternal AIR-001 (ESP32, MQ-135, MQ-2)"]]}},
   {p: "Aplikasi bersifat publik tanpa login. Halaman pengguna ada tujuh, ditambah beberapa halaman tersembunyi untuk peneliti (lihat bagian Perintah dan halaman tersembunyi)."},
   {ul: ["app/Http/Controllers/Api/TelemetryApiController.php: penerimaan data.", "app/Support/AirQualityClassifier.php dan Recommendation.php: klasifikasi dan rekomendasi.", "app/Support/Ueq.php: pengolahan UEQ.", "app/Livewire/*: tujuh komponen halaman.", "config/air_quality.php dan config/recommendations.php: ambang dan teks saran.", "database/migrations: skema basis data.", "tests/Feature dan tests/Unit: 204 tes otomatis."]}
  ],
  qa: [
   {q: "Mengapa Laravel?", a: ["Menyediakan routing, validasi, ORM Eloquent, migration, dan ekosistem Livewire sehingga API dan halaman real-time bisa dibangun dalam satu aplikasi PHP."], ref: "2.8.3"},
   {q: "Di mana ambang batas disimpan di kode?", a: ["Di config/air_quality.php (kunci thresholds), terpisah dari logika program, sesuai KNF-05 kemudahan pemeliharaan."], ref: "Tabel 3.5 KNF-05"}
  ]
 },
 {
  id: "w-alur", judul: "Alur data dari perangkat sampai layar", ref: "3.6.4, Gambar 3.1",
  isi: [
   {ol: [
     "Perangkat memanaskan sensor 30 detik, mengukur baseline dari rata-rata 50 pembacaan, lalu setiap 5 detik menghitung ppm = max(0, ADC − baseline) × (5,0/4096) × k (k: CO₂ 100, NH₃ 80, CO 50, H₂ 30).",
     "Perangkat mengirim HTTP POST JSON ke /api/telemetry.",
     "TelemetryApiController memeriksa kunci API (bila diaktifkan), keabsahan JSON, dan aturan validasi.",
     "Data valid dibulatkan 2 desimal, diklasifikasikan, ditentukan penyebab utama dan rekomendasinya, lalu disimpan ke sensor_logs; server menjawab 201.",
     "Data tidak valid disimpan ke telemetry_rejections; server menjawab 422.",
     "Komponen Livewire di peramban melakukan polling setiap 5 detik dan menampilkan data terbaru."]},
   {catatan: "Langkah 1 terjadi di firmware perangkat IoT rekan (arduino/simku_monitor), di luar lingkup skripsi, tetapi penting dipahami untuk menjelaskan arti nilai ppm."}
  ],
  qa: [
   {q: "Jelaskan perjalanan satu data dari sensor sampai tampil.", a: ["Perangkat menghitung ppm relatif terhadap baseline, mengirim POST JSON ke /api/telemetry, controller memvalidasi, mengklasifikasikan, menentukan rekomendasi, menyimpan ke sensor_logs, lalu halaman Livewire mengambil data terbaru pada polling berikutnya (≤ 5 detik)."], ref: "3.6.4"},
   {q: "Waktu yang ditampilkan itu waktu perangkat atau server?", a: ["Waktu terima server (created_at), agar urutan data tetap benar walaupun jam perangkat bergeser. Waktu perangkat disimpan di recorded_at."], ref: "4.1.3"}
  ]
 },
 {
  id: "w-api", judul: "Endpoint API /api/telemetry", ref: "routes/api.php, TelemetryApiController",
  isi: [
   {tabel: {kepala: ["Kolom JSON", "Aturan validasi"], baris: [
     ["device_id", "wajib, teks, harus ada di nodes.code dan is_active = true"],
     ["timestamp", "wajib, format Y-m-d H:i:s"],
     ["co2_ppm, nh3_ppm, co_ppm, h2_ppm", "wajib, angka, 0 sampai 999999,99"]]}},
   {p: "Contoh isi: {\"device_id\": \"AIR-001\", \"timestamp\": \"2026-11-13 17:55:04\", \"co2_ppm\": 2.56, \"nh3_ppm\": 2.05, \"co_ppm\": 115.48, \"h2_ppm\": 69.29}"},
   {ul: [
     "201 Created: data diterima; jawaban memuat kategori per gas, kategori keseluruhan, penyebab utama, dan rekomendasi.",
     "422: JSON rusak atau validasi gagal; isi dan alasannya disimpan ke telemetry_rejections (nilai dipotong 255 karakter, JSON mentah 1.000 karakter).",
     "401: header X-Api-Key tidak cocok, hanya bila TELEMETRY_API_KEY diisi di .env (dibandingkan dengan hash_equals).",
     "Batas permintaan 60 per menit per IP (perangkat mengirim 12 per menit).",
     "Format lama (node_id, co2, nh3, co, h2) masih diterima dan dipetakan ke format baru.",
     "GET /api/telemetry mengembalikan 10 data terakhir."]}
  ],
  qa: [
   {q: "Bagaimana mencegah perangkat tak dikenal mengirim data?", a: ["device_id harus terdaftar dan aktif di tabel nodes; selain itu ada kunci API opsional lewat header X-Api-Key dan pembatasan 60 permintaan per menit per IP."], ref: "4.1.1"},
   {q: "Mengapa data ditolak tetap disimpan?", a: ["Agar penolakan dapat ditelusuri, misalnya untuk mengetahui kesalahan format dari perangkat, tanpa mencampurnya dengan data pembacaan."], ref: "KNF-03, 4.1.1"},
   {q: "Mengapa nilai dibulatkan sebelum diklasifikasikan?", a: ["Kolom basis data menyimpan 2 desimal; pembulatan lebih dulu menjamin kategori konsisten dengan nilai yang tersimpan, misalnya 49,995 disimpan 50,00 dan berkategori Sedang."], ref: "4.2.3"}
  ]
 },
 {
  id: "w-klasifikasi", judul: "Klasifikasi dan rekomendasi di kode", ref: "AirQualityClassifier, Recommendation, config",
  isi: [
   {p: "config/air_quality.php menyimpan urutan kategori (Baik, Sedang, Tidak Sehat, Berbahaya), ambang tiap gas (co2 [50, 100, 150], nh3 [40, 80, 120], co [20, 50, 80], h2 [15, 40, 60]), interval kirim 5 detik, dan batas status terhubung 30 detik."},
   {ul: [
     "AirQualityClassifier::categoryFor(gas, ppm): menelusuri ambang; kategori pertama yang memenuhi ppm < batas dipilih, selebihnya Berbahaya.",
     "AirQualityClassifier::classify(co2, nh3, co, h2): menghasilkan kategori per gas, kategori keseluruhan (peringkat tertinggi), dan daftar gas dominan (gas yang kategorinya sama dengan keseluruhan; kosong bila Baik).",
     "AirQualityClassifier::rank(kategori): urutan 0–3 untuk membandingkan kategori.",
     "Recommendation::forCategory(kategori): mengambil tingkat dan teks dari config/recommendations.php beserta strategi EPA yang dipakai."]}
  ],
  qa: [
   {q: "Bagaimana kode menentukan penyebab utama?", a: ["Setelah kategori keseluruhan diketahui, semua gas yang kategorinya sama dengan kategori keseluruhan dimasukkan ke dominant_gases; bila kategori keseluruhan Baik, daftar dikosongkan."], ref: "3.9.2"},
   {q: "Kalau ambang ingin diganti, apa yang diubah?", a: ["Cukup config/air_quality.php, tanpa mengubah logika program. Tes otomatis akan memeriksa ulang klasifikasinya."], ref: "KNF-05"}
  ]
 },
 {
  id: "w-db", judul: "Skema basis data", ref: "database/migrations, app/Models",
  isi: [
   {tabel: {kepala: ["Tabel", "Kolom penting", "Kunci dan indeks"], baris: [
     ["rooms", "id, code, name, description", "code unik"],
     ["nodes", "id, room_id, code, name, description, is_active", "code unik; room_id → rooms.id (ON DELETE SET NULL)"],
     ["sensor_logs", "id, node_id, co2, nh3, co, h2, recorded_at, co2_category, nh3_category, co_category, h2_category, overall_category, dominant_gases, recommendation_level, created_at", "node_id → nodes.id (ON DELETE CASCADE); indeks (node_id, created_at)"],
     ["telemetry_rejections", "id, device_id, payload, errors, created_at", "indeks created_at"],
     ["ueq_responses", "id, respondent_name, answers (JSON 26 butir), ip_hash", "indeks ip_hash"]]}},
   {p: "Model Eloquent: Room memiliki banyak Node; Node memiliki banyak SensorLog dan dimiliki satu Room; SensorLog dimiliki satu Node dan menyediakan categories(), dominantGases(), dan recommendation(). Tabel lain (users, cache, jobs, uji topologi) bukan bagian rancangan naskah."}
  ],
  qa: [
   {q: "Mengapa ada indeks (node_id, created_at)?", a: ["Halaman paling sering mengambil data terbaru per perangkat dan data pada rentang waktu tertentu; indeks gabungan ini mempercepat kueri tersebut."], ref: "migrations"},
   {q: "Apa beda CASCADE dan SET NULL pada kunci tamu Anda?", a: ["Bila perangkat dihapus, data pembacaannya ikut terhapus (CASCADE). Bila ruangan dihapus, perangkat tetap ada dengan room_id kosong (SET NULL)."], ref: "2.13.1, migrations"},
   {q: "Untuk apa ip_hash di ueq_responses?", a: ["Hash alamat IP (bukan IP asli) untuk membatasi pengisian maksimal 3 kali per jam dari perangkat yang sama tanpa menyimpan data pribadi."], ref: "SurveyForm"}
  ]
 },
 {
  id: "w-halaman", judul: "Tujuh halaman (komponen Livewire)", ref: "routes/web.php, app/Livewire",
  isi: [
   {tabel: {kepala: ["Alamat", "Komponen", "Isi utama"], baris: [
     ["/", "UserDashboard", "Kategori keseluruhan, penyebab utama, rekomendasi, kartu empat gas, status koneksi"],
     ["/ruangan/{room}", "RoomDetail", "Grafik per gas (1 jam, 24 jam, 7 hari), statistik, proporsi kategori, 10 data terakhir"],
     ["/riwayat", "UserHistory", "Filter ruangan, kategori, tanggal; ringkasan; 20 data per halaman; unduh CSV"],
     ["/rekomendasi", "RecommendationPage", "Saran kondisi saat ini dan untuk setiap kategori"],
     ["/perangkat", "DeviceStatus", "Terhubung bila data terakhir ≤ 30 detik, waktu data terakhir, gas dipantau"],
     ["/panduan", "AirQualityGuide", "Cara kerja, cara membaca kategori, tabel ambang dan sumber, batasan, FAQ"],
     ["/kuesioner", "SurveyForm", "26 butir UEQ, nama opsional, validasi kelengkapan, maksimal 3 kali per jam"]]}},
   {p: "Semua halaman data memakai wire:poll.5s. Grafik merata-ratakan data per bucket: 1 jam per 60 detik, 24 jam per 15 menit, 7 hari per 2 jam; bucket tanpa data dibiarkan kosong agar celah terlihat jujur. CSV Riwayat berisi waktu, ruangan, ppm empat gas, kategori empat gas, kategori keseluruhan, penyebab utama, dan teks rekomendasi."}
  ],
  qa: [
   {q: "Bagaimana status Terhubung atau Terputus ditentukan?", a: ["Terhubung bila data terakhir diterima paling lama 30 detik lalu (online_threshold_seconds di config), selebihnya Terputus."], ref: "KF-11"},
   {q: "Mengapa grafik memakai rata-rata per interval?", a: ["Agar grafik 24 jam atau 7 hari tetap ringan dan terbaca; titik data setiap 5 detik terlalu banyak. Interval tanpa data dibiarkan kosong supaya terlihat ada celah."], ref: "4.1.3"},
   {q: "Bagaimana mencegah kuesioner diisi berkali-kali?", a: ["Dibatasi 3 kali per jam per perangkat dengan RateLimiter berbasis hash IP; nama bersifat opsional."], ref: "SurveyForm"}
  ]
 },
 {
  id: "w-ueq", judul: "Pengolahan UEQ di kode", ref: "app/Support/Ueq.php, config/ueq.php",
  isi: [
   {ol: [
     "Ueq::transform: nilai 1–7 menjadi −3 sampai +3; butir terbalik (config ueq.reversed) dibalik.",
     "Rata-rata skala per responden dari butir-butir skalanya (config ueq.scales).",
     "Ringkasan per skala: rata-rata, simpangan baku sampel (n − 1), Cronbach's alpha, dan kategori benchmark."]},
   {rumus: "α = k/(k − 1) × (1 − Σ varians butir / varians total)"},
   {tabel: {kepala: ["Skala", "Excellent ≥", "Good ≥", "Above Avg ≥", "Below Avg ≥"], baris: [
     ["Attractiveness", "1,75", "1,52", "1,17", "0,70"], ["Perspicuity", "1,90", "1,56", "1,08", "0,64"], ["Efficiency", "1,78", "1,47", "0,98", "0,54"],
     ["Dependability", "1,65", "1,48", "1,14", "0,78"], ["Stimulation", "1,55", "1,31", "0,99", "0,50"], ["Novelty", "1,40", "1,05", "0,71", "0,30"]]}},
   {p: "Perintah php artisan ueq:report menampilkan ringkasan dan mengekspor CSV ke storage/app/ueq-export.csv (dengan pengaman formula injection). php artisan ueq:hapus menghapus jawaban tertentu setelah menyimpan cadangan."}
  ],
  qa: [
   {q: "Apakah perhitungan UEQ aplikasi sudah diverifikasi?", a: ["Ya, data diekspor dan dicocokkan dengan UEQ Data Analysis Tool serta hitungan terpisah; hasil skala sama."], ref: "4.4"},
   {q: "Mengapa simpangan baku memakai n − 1?", a: ["Karena responden adalah sampel dari populasi pengguna, sehingga dipakai simpangan baku sampel."], ref: "Ueq.php"}
  ]
 },
 {
  id: "w-perintah", judul: "Perintah artisan dan halaman tersembunyi", ref: "app/Console/Commands, routes/web.php",
  isi: [
   {tabel: {kepala: ["Perintah", "Fungsi"], baris: [
     ["telemetry:ringkasan --dari --sampai", "Ringkasan satu skenario: jumlah data, selang, kategori dominan, rentang ppm, perubahan kategori"],
     ["telemetry:ekspor-uji-ruangan --tanggal --skenario", "Ekspor data dan ringkasan pengujian ruangan ke storage"],
     ["telemetry:sweep", "Hapus data historis pada rentang waktu tertentu"],
     ["telemetry:clear", "Kosongkan data transaksi, sisakan data master"],
     ["ueq:report", "Ringkasan UEQ dan ekspor CSV"],
     ["ueq:hapus 1 2 9-47", "Hapus jawaban UEQ tertentu dengan cadangan CSV"]]}},
   {ul: [
     "Halaman ini (Panduan Belajar): alamat diatur PANDUAN_BELAJAR_PATH.",
     "Latihan sidang: LATIHAN_SIDANG_PATH.",
     "Unduhan hasil pengujian ruangan: UJI_RUANGAN_PATH.",
     "Uji topologi star dan mesh: TOPOLOGY_TEST_PATH; ini fitur tambahan untuk penelitian lain, bukan bagian naskah ini."]},
   {catatan: "Semua halaman tersembunyi tidak ditautkan dari menu dan mengirim noindex. Ganti alamatnya di .env server bila repo bersifat publik."}
  ],
  qa: [
   {q: "Bagaimana data pengujian ruangan diambil dari server?", a: ["Dengan php artisan telemetry:ekspor-uji-ruangan sesuai tanggal dan jam skenario; hasilnya (ringkasan dan CSV) diunduh lewat halaman tersembunyi uji-ruangan."], ref: "4.3"}
  ]
 },
 {
  id: "w-tes", judul: "Pengujian otomatis dan kualitas kode", ref: "tests/, phpunit.xml",
  isi: [
   {p: "Ada 204 tes PHPUnit (feature dan unit) yang lulus seluruhnya. Tes menjalankan skenario black-box secara otomatis: validasi API, klasifikasi termasuk nilai batas, rekomendasi, setiap halaman, kuesioner, ringkasan dan ekspor pengujian, serta halaman tersembunyi."},
   {ul: ["Menjalankan: php artisan test --compact.", "Format kode: vendor/bin/pint.", "Aset frontend: npm run build (Vite)."]},
   {p: "Pengamanan lain: validasi semua masukan, pembatasan permintaan API dan kuesioner, token CSRF bawaan Livewire, keluaran Blade di-escape untuk mencegah XSS, dan sel CSV yang diawali karakter formula diberi awalan petik."}
  ],
  qa: [
   {q: "Apa hubungan tes otomatis dengan black-box di naskah?", a: ["Setiap skenario black-box dijalankan sebagai tes otomatis sehingga bisa diulang dengan hasil yang sama setiap kali aplikasi diubah; bagian tampilan diamati langsung di peramban."], ref: "4.2"},
   {q: "Bagaimana keamanan aplikasi tanpa login?", a: ["Tidak ada data sensitif yang diubah pengguna; data masuk hanya lewat API dengan validasi, pembatasan permintaan, dan kunci API opsional; kuesioner dibatasi per perangkat; keluaran di-escape."], ref: "4.1"}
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
    const qaCocok = s.qa.filter((x) => cocok([x.q, x.a.join(" "), x.ref].join(" "), kata));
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
        el("div", { class: "ans" }, x.a.map((t) => el("p", { text: t })).concat(x.ref ? [el("span", { class: "ref", text: "Rujukan: " + x.ref })] : []))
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
