<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;

class FilmSeeder extends Seeder
{
    public function run()
    {
        $films = [
            ['title' => 'Avventura Epica', 'description' => 'Un film pieno di azione', 'year' => 2021, 'genres' => [1], 'cover' => 'covers/avventura.jpg'],
            ['title' => 'Risate Assicurate', 'description' => 'Commedia esilarante', 'year' => 2020, 'genres' => [2], 'cover' => 'covers/commedia.jpg'],
            ['title' => 'Notte di Terrore', 'description' => 'Horror da brivido', 'year' => 2019, 'genres' => [3], 'cover' => 'covers/horror.jpg'],
            ['title' => 'Lacrime e Emozioni', 'description' => 'Drammatico intenso', 'year' => 2018, 'genres' => [4], 'cover' => 'covers/drammatico.jpg'],
            ['title' => 'Spazio Infinito', 'description' => 'Fantascienza mozzafiato', 'year' => 2022, 'genres' => [5], 'cover' => 'covers/fantascienza.jpg'],
            ['title' => 'Missione Segreta', 'description' => 'Azione e avventura', 'year' => 2020, 'genres' => [1], 'cover' => 'covers/missione.jpg'],
            ['title' => 'Risate in Famiglia', 'description' => 'Commedia leggera', 'year' => 2017, 'genres' => [2], 'cover' => 'covers/risate.jpg'],
            ['title' => 'Casa Maledetta', 'description' => 'Horror thriller', 'year' => 2021, 'genres' => [3], 'cover' => 'covers/casomaledetta.jpg'],
            ['title' => 'Cuore Spezzato', 'description' => 'Drammatico romantico', 'year' => 2016, 'genres' => [4], 'cover' => 'covers/cuorespezzato.jpg'],
            ['title' => 'Galassie Lontane', 'description' => 'Fantascienza epica', 'year' => 2023, 'genres' => [5], 'cover' => 'covers/galassielontane.jpg'],
        ];

        foreach ($films as $f) {
            $film = Film::create([
                'title' => $f['title'],
                'description' => $f['description'],
                'year' => $f['year'],
                'cover' => $f['cover'],
            ]);

            $film->genres()->attach($f['genres']);
        }
    }
}
