<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

use App\Models\Genero;
use App\Http\Requests\StoreGeneroRequest;
use App\Http\Requests\UpdateGeneroRequest;

class GeneroController extends Controller
{
    public function index(): JsonResponse
    {
        $generos = Genero::all();

        return response()->json([
            'message' => 'Géneros recuperados',
            'data'    => $generos,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $genero = Genero::findOrFail($id);

        return response()->json([
            'message' => 'Género recuperado',
            'data' => $genero
        ], 200);
    }

	public function store(StoreGeneroRequest $request): JsonResponse
	{
		$genero = Genero::create($request->validated());

		return response()->json([
			'message' => 'Género creado con éxito',
			'data' => $genero
		], 201);
	}

	public function update(UpdateGeneroRequest $request, int $id): JsonResponse
	{
		$genero = Genero::findOrFail($id);
		$genero->update($request->validated());

		return response()->json([
			'message' => 'Género actualizado con éxito',
			'data' => $genero
		], 200);
	}

	public function destroy(int $id): JsonResponse
	{
		$genero = Genero::findOrFail($id);
		$genero->delete();

		return response()->json([
			'message' => 'Género eliminado con éxito'
		], 200);
	}
}
