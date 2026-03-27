<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class GeneroVideojuego extends Pivot
{
    protected $table = 'generos_videojuegos';

    protected $primaryKey = 'id';

    public $incrementing = true;

    public $timestamps = true;

     protected $casts = [
        'es_principal' => 'boolean',
    ];

    protected $fillable = [
        'id_videojuego',
        'id_genero',
        'es_principal',
        'orden'
    ];

    public function marcarPrincipal(): void
    {
        self::where('id_videojuego', $this->id_videojuego)
            ->update(['es_principal' => false]);
        
        $this->es_principal = true;
        $this->save();
    }

    public function cambiarOrden(int $orden): void
    {
        $this->orden = $orden;
        $this->save();
    }

    public function videojuego()
    {
        return $this->belongsTo(Videojuego::class, 'id_videojuego');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'id_genero');
    }
}
