<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genero;

class GeneroSeeder extends Seeder
{
    public function run(): void
    {
        $generos = [
            ['nombre' => 'RPG',          'descripcion' => 'Juego de rol con progresión de personajes y narrativa profunda',  'icono' => 'rpg.png'],
            ['nombre' => 'Acción',       'descripcion' => 'Juegos centrados en combate y reflejos rápidos',                  'icono' => 'accion.png'],
            ['nombre' => 'Aventura',     'descripcion' => 'Exploración e historia como elementos principales',               'icono' => 'aventura.png'],
            ['nombre' => 'Shooter',      'descripcion' => 'Juegos de disparos en primera o tercera persona',                 'icono' => 'shooter.png'],
            ['nombre' => 'Estrategia',   'descripcion' => 'Planificación táctica y gestión de recursos',                    'icono' => 'estrategia.png'],
            ['nombre' => 'Mundo Abierto','descripcion' => 'Exploración libre en grandes mapas',                             'icono' => 'mundo_abierto.png'],
            ['nombre' => 'Supervivencia','descripcion' => 'Gestión de recursos para sobrevivir',                            'icono' => 'supervivencia.png'],
            ['nombre' => 'Terror',       'descripcion' => 'Experiencia enfocada en el miedo y la tensión',                  'icono' => 'terror.png'],
            ['nombre' => 'Deportes',     'descripcion' => 'Simulación deportiva',                                           'icono' => 'deportes.png'],
            ['nombre' => 'Indie',        'descripcion' => 'Desarrollado por estudios independientes',                       'icono' => 'indie.png'],
        ];

        foreach ($generos as $genero) {
            Genero::create($genero);
        }
    }
}