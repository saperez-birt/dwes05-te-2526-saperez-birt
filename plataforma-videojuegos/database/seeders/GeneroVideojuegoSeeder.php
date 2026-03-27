<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Videojuego;

class GeneroVideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        // Usamos el título para buscar el videojuego en lugar del ID
        // así el seeder no depende del orden de inserción
        $relaciones = [
            'Grand Theft Auto VI' => [
                ['id_genero' => 6, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 2, 'es_principal' => false, 'orden' => 2],
            ],
            'The Elder Scrolls VI' => [
                ['id_genero' => 1, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 6, 'es_principal' => false, 'orden' => 2],
                ['id_genero' => 3, 'es_principal' => false, 'orden' => 3],
            ],
            'Monster Hunter Wilds' => [
                ['id_genero' => 2, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 1, 'es_principal' => false, 'orden' => 2],
            ],
            'Final Fantasy VII Rebirth' => [
                ['id_genero' => 1, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 3, 'es_principal' => false, 'orden' => 2],
            ],
            'Hades II' => [
                ['id_genero' => 2,  'es_principal' => true,  'orden' => 1],
                ['id_genero' => 10, 'es_principal' => false, 'orden' => 2],
            ],
            'Call of Duty 2025' => [
                ['id_genero' => 4, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 2, 'es_principal' => false, 'orden' => 2],
            ],
            'EA Sports FC 25' => [
                ['id_genero' => 9, 'es_principal' => true, 'orden' => 1],
            ],
            'Assassins Creed Shadows' => [
                ['id_genero' => 2, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 3, 'es_principal' => false, 'orden' => 2],
                ['id_genero' => 6, 'es_principal' => false, 'orden' => 3],
            ],
            'Star Wars Outlaws' => [
                ['id_genero' => 3, 'es_principal' => true,  'orden' => 1],
                ['id_genero' => 6, 'es_principal' => false, 'orden' => 2],
                ['id_genero' => 2, 'es_principal' => false, 'orden' => 3],
            ],
            'Civilization VII' => [
                ['id_genero' => 5, 'es_principal' => true, 'orden' => 1],
            ],
        ];

        foreach ($relaciones as $titulo => $generos) {
            $videojuego = Videojuego::where('titulo', $titulo)->firstOrFail();

            foreach ($generos as $genero) {
                $videojuego->generos()->attach($genero['id_genero'], [
                    'es_principal' => $genero['es_principal'],
                    'orden'        => $genero['orden'],
                ]);
            }
        }
    }
}