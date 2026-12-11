<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FilmFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::disk('public')->put('films.json', json_encode([
            [
                'name' => 'Película existente',
                'year' => 2000,
                'genre' => 'Drama',
                'country' => 'España',
                'duration' => 100,
                'img_url' => 'https://example.com/poster.jpg',
            ],
        ]));
    }

    public function test_a_film_is_added_to_the_data_file(): void
    {
        $response = $this->post(route('film'), $this->filmData());

        $response->assertOk();
        $films = Storage::disk('public')->json('films.json');

        $this->assertCount(2, $films);
        $this->assertSame('Nueva película', $films[1]['name']);
        $this->assertSame('https://example.com/new-poster.jpg', $films[1]['img_url']);
    }

    public function test_an_invalid_image_url_shows_an_error(): void
    {
        $response = $this->post(route('film'), $this->filmData([
            'image' => 'no-es-una-url',
        ]));

        $response->assertOk()->assertSee('URL invalida');
        $this->assertCount(1, Storage::disk('public')->json('films.json'));
    }

    public function test_an_existing_film_name_shows_an_error(): void
    {
        $response = $this->post(route('film'), $this->filmData([
            'name' => 'Película existente',
        ]));

        $response->assertOk()->assertSee('Ya existe una película con ese nombre.');
        $this->assertCount(1, Storage::disk('public')->json('films.json'));
    }

    public function test_header_and_footer_are_shown_on_all_pages(): void
    {
        foreach (['/', '/filmout/films', '/filmout/countFilm'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Pelis antiguas')
                ->assertSee('Añadir película')
                ->assertSee('Movies List');
        }
    }

    public function test_pages_use_bootstrap_layout_and_image(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('bootstrap/4.3.1/css/bootstrap.min.css')
            ->assertSee('img/transparent-premiere.png')
            ->assertSee('card shadow-sm', false);
    }

    private function filmData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nueva película',
            'age' => 2024,
            'genre' => 'Drama',
            'country' => 'España',
            'duration' => 120,
            'image' => 'https://example.com/new-poster.jpg',
        ], $overrides);
    }
}
