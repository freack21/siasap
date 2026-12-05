<?php

namespace App\Http\Controllers;

use App\Models\UeqResponse;
use App\Support\Ueq;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Halaman tersembunyi hasil kuesioner UEQ untuk peneliti. Nama responden tidak ditampilkan
 * dan tidak ikut diunduh karena kuesioner dinyatakan anonim.
 */
class UeqResultController extends Controller
{
    public function index(Request $request): Response
    {
        $includeAll = $request->query('data') === 'semua';
        $rows = $this->rows();
        $processed = $includeAll ? $rows : $rows->reject(fn (array $row) => $row['screening']['suspicious']);
        $answers = $processed->pluck('answers')->all();

        return response()
            ->view('hasil-kuesioner.index', [
                'includeAll' => $includeAll,
                'rows' => $rows,
                'totalCount' => $rows->count(),
                'suspiciousCount' => $rows->where('screening.suspicious', true)->count(),
                'summary' => Ueq::summary($answers),
                'itemMeans' => Ueq::itemMeans($answers),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function download(): StreamedResponse
    {
        $rows = $this->rows();

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'id', 'waktu', ...array_keys(config('ueq.scales')), 'skala_rentang_lebih_3', 'jawaban_sama_terbanyak', 'status',
                ...array_map(fn (int $i) => "i{$i}", range(1, Ueq::ITEM_COUNT)),
            ], escape: '');

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['id'],
                    $row['submitted_at']?->format('Y-m-d H:i:s'),
                    ...array_map(fn (float $mean) => number_format($mean, 2, '.', ''), array_values($row['scale_means'])),
                    $row['screening']['inconsistent_scales'],
                    $row['screening']['most_same_answers'],
                    $row['screening']['suspicious'] ? 'dikeluarkan' : 'diolah',
                    ...array_values($row['answers']),
                ], escape: '');
            }

            fclose($handle);
        }, 'hasil-kuesioner-ueq.csv', [
            'Content-Type' => 'text/csv',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    /**
     * @return Collection<int, array{id: int, submitted_at: Carbon|null, answers: array<int, int>, scale_means: array<string, float>, screening: array{ranges: array<string, int>, inconsistent_scales: int, most_same_answers: int, suspicious: bool}}>
     */
    private function rows(): Collection
    {
        return UeqResponse::query()
            ->orderBy('id')
            ->get(['id', 'answers', 'created_at'])
            ->map(fn (UeqResponse $response) => [
                'id' => $response->id,
                'submitted_at' => $response->created_at,
                'answers' => $response->answers,
                'scale_means' => Ueq::scaleMeans($response->answers),
                'screening' => Ueq::screen($response->answers),
            ]);
    }
}
