<?php

/*
|--------------------------------------------------------------------------
| Hasil Kuesioner UEQ
|--------------------------------------------------------------------------
|
| Halaman tersembunyi berisi hasil kuesioner UEQ: ringkasan skala, rata-rata butir,
| dan status penyaringan setiap jawaban. Tidak ditautkan dari menu SIMKU dan tidak
| diindeks mesin pencari. Ganti HASIL_KUESIONER_PATH di .env agar alamatnya hanya
| diketahui peneliti.
|
*/

return [

    'path' => env('HASIL_KUESIONER_PATH', 'hasil-kuesioner-49508770'),

];
