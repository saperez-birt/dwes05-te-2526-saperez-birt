<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Videojuego;

class VideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        $videojuegos = [
            ['titulo' => 'Grand Theft Auto VI',      'descripcion' => 'Nueva entrega de mundo abierto ambientada en Vice City con historia expansiva.',      'estudio' => 'Rockstar Games',       'editora' => 'Rockstar Games'],
            ['titulo' => 'The Elder Scrolls VI',     'descripcion' => 'RPG de fantasía con mundo abierto masivo y narrativa profunda.',                      'estudio' => 'Bethesda Game Studios', 'editora' => 'Bethesda Softworks'],
            ['titulo' => 'Monster Hunter Wilds',     'descripcion' => 'Acción y caza en ecosistemas dinámicos llenos de criaturas gigantes.',                'estudio' => 'Capcom',               'editora' => 'Capcom'],
            ['titulo' => 'Final Fantasy VII Rebirth','descripcion' => 'Segunda parte del remake del clásico RPG con historia expandida.',                    'estudio' => 'Square Enix',          'editora' => 'Square Enix'],
            ['titulo' => 'Hades II',                 'descripcion' => 'Roguelike de acción con mitología griega y combate dinámico.',                        'estudio' => 'Supergiant Games',     'editora' => 'Supergiant Games'],
            ['titulo' => 'Call of Duty 2025',        'descripcion' => 'Shooter bélico con modos multijugador y campaña cinematográfica.',                    'estudio' => 'Infinity Ward',        'editora' => 'Activision'],
            ['titulo' => 'EA Sports FC 25',          'descripcion' => 'Simulador de fútbol con modos competitivos y Ultimate Team.',                         'estudio' => 'EA Vancouver',         'editora' => 'Electronic Arts'],
            ['titulo' => 'Assassins Creed Shadows',  'descripcion' => 'Aventura de acción ambientada en el Japón feudal.',                                   'estudio' => 'Ubisoft Quebec',       'editora' => 'Ubisoft'],
            ['titulo' => 'Star Wars Outlaws',        'descripcion' => 'Aventura de mundo abierto ambientada en el universo Star Wars.',                      'estudio' => 'Massive Entertainment','editora' => 'Ubisoft'],
            ['titulo' => 'Civilization VII',         'descripcion' => 'Juego de estrategia por turnos centrado en la evolución de civilizaciones.',          'estudio' => 'Firaxis Games',        'editora' => '2K Games'],
        ];

        foreach ($videojuegos as $videojuego) {
            Videojuego::create($videojuego);
        }
    }
}