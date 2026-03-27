<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

use App\Models\Videojuego;
use App\Http\Requests\StoreVideojuegoRequest;
use App\Http\Requests\UpdateVideojuegoRequest;

class VideojuegoController extends Controller
{
    public function index(): JsonResponse
    {
        $videojuegos = Videojuego::with('generos')->get();

        return response()->json([
            'message' => 'Videojuegos recuperados',
            'data'    => $videojuegos,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $videojuego = Videojuego::with('generos')->findOrFail($id);

        return response()->json([
            'message' => 'Videojuego recuperado',
            'data' => $videojuego
        ], 200);
    }

	public function store(StoreVideojuegoRequest $request): JsonResponse
	{
		$videojuego = Videojuego::create($request->validated());

		return response()->json([
			'message' => 'Videojuego creado con éxito',
			'data' => $videojuego
		], 201);
	}

	public function update(UpdateVideojuegoRequest $request, int $id): JsonResponse
	{
		$videojuego = Videojuego::findOrFail($id);
		$videojuego->update($request->validated());

		return response()->json([
			'message' => 'Videojuego actualizado con éxito',
			'data' => $videojuego
		], 200);
	}

	public function destroy(int $id): JsonResponse
	{
		$videojuego = Videojuego::findOrFail($id);
		$videojuego->delete();

		return response()->json([
			'message' => 'Videojuego eliminado con éxito'
		], 200);
	}
}
