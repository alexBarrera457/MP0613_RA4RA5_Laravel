<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = json_decode(Storage::disk('public')->get('films.json'), true);
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            } else if ((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            } else if (!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function filmByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis por año";
        $films = FilmController::readFilms();

        //if year are null
        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => $title]);

        foreach ($films as $film) {
            if ((!is_null($year)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function filmByGenre($genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis por genero";
        $films = FilmController::readFilms();

        //if genre are null
        if (is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        foreach ($films as $film) {

            if ((!is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function sortFilmsYear()
    {

        $title = "Ordenar las peliculas por orden descendiente";
        $films = FilmController::readFilms();

        // sort

        $sortFilms = uasort($films, function ($a, $b) {
            return $b["year"] <=> $a["year"];
        });


        return view("films.list", ["films" => $films, "title" => $title]);
    }

    public function countFilm()
    {

        $title = "Contador de Peliculas";
        $films = FilmController::readFilms();

        $countFilms = count($films);

        return view("films.count", ["counter" => $countFilms, "title" => $title]);
    }

    public function createFilm(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
            'genre' => 'required|string',
            'country' => 'required|string',
            'duration' => 'required|integer|min:1',
            'image' => 'required|url',
        ]);

        $name = $request->input('name');
        $age = $request->input('age');
        $genre = $request->get('genre');
        $country = $request->input('country');
        $duration = $request->input('duration');
        $image = $request->input('image');

        if ($this->isFilm($name)) {
            return view('welcome', ['error' => 'Ya existe una película con ese nombre.']);
        }

        $filmJson = [
            'name' => $name,
            'year' => $age,
            'genre' => $genre,
            'country' => $country,
            'duration' => $duration,
            'img_url' => $image,
        ];

        $films = FilmController::readFilms();

        $films[] = $filmJson;

        Storage::disk('public')->put('films.json', json_encode($films, JSON_PRETTY_PRINT));

        return $this->listFilms();
    }

    public function isFilm(string $name): bool
    {

        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ((!is_null($name)) && strtolower($film['name']) == strtolower($name)) {
                return true;
            }
        }

        return false;
    }
}
