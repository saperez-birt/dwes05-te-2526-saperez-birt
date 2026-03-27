<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Videojuego extends Model
{
    use HasFactory;

    protected $table = 'videojuegos';

    protected $primaryKey = 'id_videojuego';

    public $timestamps = true;

    protected $fillable = [
        'titulo',
        'descripcion',
        'estudio',
        'editora'
    ];

    public function generos(): BelongsToMany
    {
        return $this->belongsToMany(
            Genero::class,
            'generos_videojuegos',
            'id_videojuego',
            'id_genero'
        )
        ->using(GeneroVideojuego::class)
        ->withPivot('es_principal', 'orden')
        ->withTimestamps()
        ->orderByPivot('orden', 'asc');
    }

    public function generoPrincipal(): BelongsToMany
    {
        return $this->belongsToMany(
            Genero::class,
            'generos_videojuegos',
            'id_videojuego',
            'id_genero'
        )
        ->using(GeneroVideojuego::class)
        ->withPivot('es_principal', 'orden')
        ->withTimestamps()
        ->wherePivot('es_principal', true);
    }

    public function scopePorEstudio(Builder $query, string $estudio): Builder
    {
        return $query->where('estudio', $estudio);
    }

    public function scopePorEditora(Builder $query, string $editora): Builder
    {
        return $query->where('editora', $editora);
    }
}