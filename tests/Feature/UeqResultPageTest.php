<?php

namespace Tests\Feature;

use App\Models\UeqResponse;
use App\Support\Ueq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UeqResultPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Jawaban terbaik pada setiap butir (nilai transformasi +3 semua).
     *
     * @return array<int, int>
     */
    private function bestAnswers(): array
    {
        return array_map(
            fn (int $item) => in_array($item, config('ueq.reversed'), true) ? 1 : 7,
            range(1, Ueq::ITEM_COUNT),
        );
    }

    /**
     * Selisih 6 pada tiga skala: butir 1–14 (Attractiveness), 2–13 (Perspicuity), 20–22 (Efficiency).
     *
     * @return array<int, int>
     */
    private function inconsistentAnswers(): array
    {
        $answers = $this->bestAnswers();
        foreach ([1, 2, 20] as $item) {
            $answers[$item - 1] = 1;
        }

        return $answers;
    }

    private function path(): string
    {
        return '/'.config('hasil_kuesioner.path');
    }

    public function test_hidden_path_summarises_processed_answers_without_names_or_indexing(): void
    {
        UeqResponse::factory()->answers($this->bestAnswers())->create(['respondent_name' => 'Budi Rahasia']);
        UeqResponse::factory()->answers($this->inconsistentAnswers())->create();

        $response = $this->get($this->path());

        $response->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('Hasil Kuesioner UEQ')
            ->assertSee('2 jawaban masuk, 1 ditandai mencurigakan')
            ->assertSee('dihitung dari 1 jawaban')
            ->assertSeeInOrder(['Attractiveness', '3,00', 'Excellent'])
            ->assertSee('Dikeluarkan')
            ->assertDontSee('Budi Rahasia');
    }

    public function test_all_answers_option_includes_suspicious_answers(): void
    {
        UeqResponse::factory()->answers($this->bestAnswers())->create();
        UeqResponse::factory()->answers($this->inconsistentAnswers())->create();

        $this->get($this->path().'?data=semua')
            ->assertOk()
            ->assertSee('dihitung dari 2 jawaban');
    }

    public function test_csv_download_marks_status_and_omits_names(): void
    {
        UeqResponse::factory()->answers($this->bestAnswers())->create(['respondent_name' => 'Budi Rahasia']);
        UeqResponse::factory()->answers($this->inconsistentAnswers())->create();

        $response = $this->get($this->path().'/unduh.csv');

        $response->assertOk()->assertDownload('hasil-kuesioner-ueq.csv');
        $csv = $response->streamedContent();
        $this->assertStringContainsString(',diolah,', $csv);
        $this->assertStringContainsString(',dikeluarkan,', $csv);
        $this->assertStringNotContainsString('Budi Rahasia', $csv);
    }

    public function test_empty_state_and_guessable_path(): void
    {
        $this->get($this->path())->assertOk()->assertSee('Belum ada jawaban kuesioner.');
        $this->get('/hasil-kuesioner')->assertNotFound();
        $this->get('/kuesioner')->assertOk()->assertDontSee(config('hasil_kuesioner.path'));
    }
}
