<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Genero extends Model
{
    use HasFactory;

    protected $table = 'generos';

    protected $primaryKey = 'id_genero';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'icono'
    ];

    public function videojuegos(): BelongsToMany
    {
        return $this->belongsToMany(
            Videojuego::class,
            'generos_videojuegos',
            'id_genero',
            'id_videojuego'
        )
        ->using(GeneroVideojuego::class)
        ->withPivot('es_principal', 'orden')
        ->withTimestamps()
        ->orderByPivot('orden', 'asc');
    }

    public function videojuegosPrincipales(): BelongsToMany
    {
        return $this->belongsToMany(
            Videojuego::class,
            'generos_videojuegos',
            'id_genero',
            'id_videojuego'
        )
        ->using(GeneroVideojuego::class)
        ->withPivot('es_principal', 'orden', 'created_at')
        ->withTimestamps()
        ->wherePivot('es_principal', true);
    }

    public function scopeConNombre(Builder $query, string $nombre): Builder
    {
        return $query->where('nombre', 'like', "%{$nombre}%");
    }
}