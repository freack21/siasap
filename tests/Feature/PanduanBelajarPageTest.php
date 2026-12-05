<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanduanBelajarPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_hidden_path_shows_the_study_guide_without_indexing(): void
    {
        $response = $this->get('/'.config('panduan_belajar.path'));

        $response->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Panduan Belajar SIMKU')
            ->assertSee('Overview Skripsi')
            ->assertSee('Overview Web App')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee(route('latihan-sidang'), false);
    }

    public function test_guessable_path_is_not_found(): void
    {
        $this->get('/panduan-belajar')->assertNotFound();
    }

    public function test_public_menu_does_not_link_to_the_study_guide(): void
    {
        $this->get('/panduan')->assertOk()->assertDontSee(config('panduan_belajar.path'));
    }
}
