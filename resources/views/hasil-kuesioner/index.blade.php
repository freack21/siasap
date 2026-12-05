{{-- Halaman hasil kuesioner UEQ: tanpa menu SIMKU dan tidak diindeks mesin pencari. --}}
@php
    $format = fn (?float $value): string => $value === null ? '–' : number_format($value, 2, ',', '.');
    $barWidth = fn (?float $value): float => $value === null ? 0 : min(abs($value), 3) / 3 * 50;
    $processedCount = $summary['count'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => 'Hasil Kuesioner UEQ · SIMKU'])
    <meta name="robots" content="noindex, nofollow">
</head>
<body class="min-h-screen">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <x-ui.brand />
            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                <x-tabler-lock class="size-3.5" /> Halaman peneliti, tidak untuk publik
            </span>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold text-slate-900">Hasil Kuesioner UEQ</h1>
                <p class="text-sm text-slate-600">
                    {{ $totalCount }} jawaban masuk, {{ $suspiciousCount }} ditandai mencurigakan menurut heuristik UEQ Handbook (Schrepp, 2023).
                    Ringkasan di bawah dihitung dari {{ $processedCount }} jawaban.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <div class="inline-flex rounded-lg border border-slate-200 bg-white p-0.5 text-sm font-medium">
                    <a href="{{ route('hasil-kuesioner.index') }}"
                       @class(['rounded-md px-3 py-1.5', 'bg-slate-900 text-white' => ! $includeAll, 'text-slate-700 hover:bg-slate-50' => $includeAll])>
                        Setelah penyaringan
                    </a>
                    <a href="{{ route('hasil-kuesioner.index', ['data' => 'semua']) }}"
                       @class(['rounded-md px-3 py-1.5', 'bg-slate-900 text-white' => $includeAll, 'text-slate-700 hover:bg-slate-50' => ! $includeAll])>
                        Semua jawaban
                    </a>
                </div>
                <a href="{{ route('hasil-kuesioner.download') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <x-tabler-download class="size-4" /> Unduh CSV
                </a>
            </div>
        </div>

        @if ($totalCount === 0)
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-600">
                Belum ada jawaban kuesioner.
            </div>
        @else
            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-slate-900">Skala UEQ dan benchmark</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[40rem] text-sm">
                        <thead class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="py-2 pr-4">Skala</th>
                                <th class="py-2 pr-4 text-right">Rata-rata</th>
                                <th class="w-1/3 py-2 pr-4"><span class="sr-only">Grafik</span></th>
                                <th class="py-2 pr-4 text-right">SD</th>
                                <th class="py-2 pr-4 text-right">Alpha</th>
                                <th class="py-2">Benchmark</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($summary['scales'] as $scale => $row)
                                <tr>
                                    <td class="py-2 pr-4 font-medium text-slate-900">{{ $scale }}</td>
                                    <td class="py-2 pr-4 text-right tabular-nums">{{ $format($row['mean']) }}</td>
                                    <td class="py-2 pr-4">
                                        <div class="relative h-2.5 rounded-full bg-slate-100">
                                            <div class="absolute inset-y-0 left-1/2 w-px bg-slate-300"></div>
                                            <div @class(['absolute inset-y-0 rounded-full', 'bg-emerald-500' => ($row['mean'] ?? 0) >= 0, 'bg-rose-500' => ($row['mean'] ?? 0) < 0])
                                                 style="{{ ($row['mean'] ?? 0) >= 0 ? 'left: 50%' : 'right: 50%' }}; width: {{ $barWidth($row['mean']) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="py-2 pr-4 text-right tabular-nums">{{ $format($row['sd']) }}</td>
                                    <td class="py-2 pr-4 text-right tabular-nums">{{ $format($row['alpha']) }}</td>
                                    <td class="py-2">{{ $row['benchmark'] ?? '–' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-slate-500">Nilai −3 sampai +3. Di atas 0,8 positif, −0,8 sampai 0,8 netral, di bawah −0,8 negatif. Benchmark: Schrepp et al. (2017).</p>
            </section>

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-slate-900">Rata-rata setiap butir</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[36rem] text-sm">
                        <thead class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="py-2 pr-4">No</th>
                                <th class="py-2 pr-4">Kiri</th>
                                <th class="py-2 pr-4">Kanan</th>
                                <th class="py-2 pr-4">Skala</th>
                                <th class="py-2 text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach (config('ueq.items') as $number => [$left, $right])
                                <tr>
                                    <td class="py-1.5 pr-4 tabular-nums text-slate-500">{{ $number }}</td>
                                    <td class="py-1.5 pr-4">{{ $left }}</td>
                                    <td class="py-1.5 pr-4">{{ $right }}</td>
                                    <td class="py-1.5 pr-4 text-slate-600">{{ collect(config('ueq.scales'))->search(fn (array $items) => in_array($number, $items, true)) }}</td>
                                    <td class="py-1.5 text-right tabular-nums">{{ $format($itemMeans[$number]) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5">
                <div class="space-y-1">
                    <h2 class="text-lg font-semibold text-slate-900">Daftar jawaban</h2>
                    <p class="text-sm text-slate-600">
                        Jawaban dikeluarkan bila selisih nilai butir dalam satu skala lebih dari {{ config('ueq.screening.range') }} pada {{ config('ueq.screening.scales') }} skala atau lebih,
                        atau lebih dari {{ config('ueq.screening.same_answers') }} butir dijawab dengan nilai sama. Nama responden tidak ditampilkan.
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[56rem] text-sm">
                        <thead class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="py-2 pr-3">ID</th>
                                <th class="py-2 pr-3">Waktu</th>
                                @foreach (array_keys(config('ueq.scales')) as $scale)
                                    <th class="py-2 pr-3 text-right" title="{{ $scale }}">{{ \Illuminate\Support\Str::limit($scale, 4, '') }}</th>
                                @endforeach
                                <th class="py-2 pr-3 text-right" title="Jumlah skala dengan selisih lebih dari {{ config('ueq.screening.range') }}">Skala &gt;{{ config('ueq.screening.range') }}</th>
                                <th class="py-2 pr-3 text-right" title="Jumlah butir terbanyak dengan nilai sama">Sama</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rows as $row)
                                <tr @class(['bg-rose-50/60' => $row['screening']['suspicious']])>
                                    <td class="py-1.5 pr-3 tabular-nums">{{ $row['id'] }}</td>
                                    <td class="py-1.5 pr-3 whitespace-nowrap text-slate-600">{{ $row['submitted_at']?->format('d/m/Y H.i') }}</td>
                                    @foreach ($row['scale_means'] as $scale => $mean)
                                        <td class="py-1.5 pr-3 text-right tabular-nums" title="Selisih butir: {{ $row['screening']['ranges'][$scale] }}">{{ $format($mean) }}</td>
                                    @endforeach
                                    <td class="py-1.5 pr-3 text-right tabular-nums">{{ $row['screening']['inconsistent_scales'] }}</td>
                                    <td class="py-1.5 pr-3 text-right tabular-nums">{{ $row['screening']['most_same_answers'] }}</td>
                                    <td class="py-1.5">
                                        @if ($row['screening']['suspicious'])
                                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">Dikeluarkan</span>
                                        @else
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Diolah</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </main>
</body>
</html>
