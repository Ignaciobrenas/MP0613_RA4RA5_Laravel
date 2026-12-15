<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
        $films = Storage::json('/public/films.json');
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
     * List all films or filter them by year.
     */
    public function listFilmsByYear($year = null)
    {
        return $this->filterFilms(
            $year,
            "Listado de todas las pelis filtrado x año",
            fn (array $film): bool => $film['year'] == $year
        );
    }

    /**
     * List all films or filter them by genre.
     */
    public function listFilmsByGenre($genre = null)
    {
        $targetGenre = is_null($genre) ? '' : mb_strtolower($genre, 'UTF-8');

        return $this->filterFilms(
            $genre,
            "Listado de todas las pelis filtrado x categoria",
            fn (array $film): bool => mb_strtolower($film['genre'], 'UTF-8') === $targetGenre
        );
    }
    
    public function sortFilms()
    {
        $title = "Listado de todas las pelis ordenadas por año";
        $films = FilmController::readFilms();

        usort($films, fn (array $a, array $b): int => (int) $b['year'] <=> (int) $a['year']);

        return view('films.list', ["films" => $films, "title" => $title]);
    }

    /**
     * Count total number of films.
     */
    public function countFilms()
    {
        $title = "Contador de Películas";
        $films = FilmController::readFilms();
        $totalFilms = count($films);

        return view('films.counter', ["totalFilms" => $totalFilms, "title" => $title]);
    }

    public function isFilm(string $name): bool
    {
        $films = FilmController::readFilms();
        $targetName = mb_strtolower(trim($name), 'UTF-8');

        foreach ($films as $film) {
            if (mb_strtolower(trim($film['name']), 'UTF-8') === $targetName) {
                return true;
            }
        }

        return false;
    }

    /**
     * Create a new film and store it in films.json.
     */
    public function createFilm(Request $request)
    {
        // dd($request);
        $name = trim((string) $request->input('name'));

        if ($this->isFilm($name)) {
            return redirect('/')
                ->withInput()
                ->with('error', "La película '{$name}' ya existe.");
        }

        $films = FilmController::readFilms();
//mapear los atributos de las pelis
        $films[] = [
            'name' => $name,
            'year' => (int) $request->input('year'),
            'genre' => $request->input('genre'),
            'country' => $request->input('country'),
            'duration' => (int) $request->input('duration'),
            'img_url' => $request->input('img_url'),
        ];
//meto la peli en el json
        Storage::put(
            '/public/films.json',
            json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

//al añadir peli enseña el listado de peliculas 
        return view('films.list', [
            "films" => $films,
            "title" => "Listado de todas las pelis",
        ]);


    }

    /**
     * Return all films when no filter is given, or filter them with the predicate.
     */
    private function filterFilms($filterValue, string $filteredTitle, callable $predicate)
    {
        $films = FilmController::readFilms();

        if (is_null($filterValue)) {
            return view('films.list', ["films" => $films, "title" => "Listado de todas las pelis"]);
        }

        $films_filtered = array_values(array_filter($films, $predicate));

        return view("films.list", ["films" => $films_filtered, "title" => $filteredTitle]);
    }
}
