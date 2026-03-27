<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

use App\Models\GeneroVideojuego;
use App\Models\Genero;
use App\Models\Videojuego;
use App\Http\Requests\StoreGeneroVideojuegoRequest;
use App\Http\Requests\UpdateGeneroVideojuegoRequest;

class GeneroVideojuegoController extends Controller
{
    public function generosPorVideojuego(int $id): JsonResponse
    {
        $videojuego = Videojuego::with('generos')->findOrFail($id);

        return response()->json([
            'message' => 'Géneros del videojuego recuperados',
            'data' => $videojuego->generos
        ], 200);
    }

    public function generoPrincipalPorVideojuego(int $id): JsonResponse
    {
        $videojuego = Videojuego::with('generoPrincipal')->findOrFail($id);
        $principal  = $videojuego->generoPrincipal->first();

        if (!$principal) {
            return response()->json([
                'error' => 'Este videojuego no tiene género principal asignado',
            ], 404);
        }

        return response()->json([
            'message' => 'Género principal recuperado',
            'data'    => $principal,
        ], 200);
    }

    public function asociarGenero(int $id, StoreGeneroVideojuegoRequest $request): JsonResponse
    {
        /* Se obtiene el videojuego al que se quiere añadir el genero y se valida la petición */
        $videojuego = Videojuego::with('generos')->findOrFail($id);
        $validated  = $request->validated();

        /* Se verifica si el género ya está asociado al videojuego */
        $existe = $videojuego->generos
            ->contains('id_genero', $validated['id_genero']);

        /* Si el género ya está asociado, se devuelve un error */
        if ($existe) {
            return response()->json([
                'error' => 'Este género ya está asociado al videojuego',
            ], 409);
        }

        /* Si el género es principal, se opbtienen todos los IDs de los generos con los que
        esta relacionado y se definen como no principales*/
        if (!empty($validated['es_principal']) && $validated['es_principal']) {
            $videojuego->generos()->updateExistingPivot(
                $videojuego->generos->pluck('id_genero')->toArray(),
                ['es_principal' => false]
            );
        }

        /* Se actualiza el nuevo genero con la informacion enviada en el cuerpo */
        $videojuego->generos()->attach($validated['id_genero'], [
            'es_principal' => $validated['es_principal'] ?? false,
            'orden'        => $validated['orden'] ?? 0,
        ]);

        /* Se obtiene el genero actualizado ... */
        $genero = $videojuego->generos()
            ->wherePivot('id_genero', $validated['id_genero'])
            ->first();

        /* ... y se envia como respuesta */
        return response()->json([
            'message' => 'Género asociado al videojuego con éxito',
            'data'    => $genero,
        ], 201);
    }

    public function actualizarRelacion(int $id, int $generoId, UpdateGeneroVideojuegoRequest $request): JsonResponse
    {
        /* Se obtiene el videojuego al que se quiere añadir el genero y se valida la petición */
        $videojuego = Videojuego::with('generos')->findOrFail($id);
        $validated  = $request->validated();

        /* Se verifica si el género está asociado al videojuego */
        $existe = $videojuego->generos
            ->contains('id_genero', $generoId);

        /* Si el género no está asociado, se devuelve un error */
        if (!$existe) {
            return response()->json([
                'error' => 'Este género no está asociado al videojuego',
            ], 404);
        }

        /* Se verifica si el género es principal y se actualiza el estado */
        if (!empty($validated['es_principal']) && $validated['es_principal']) {
            $pivotModel = GeneroVideojuego::where('id_videojuego', $id)
                ->where('id_genero', $generoId)
                ->firstOrFail();

            $pivotModel->marcarPrincipal();
        }

        /* Se actualiza el orden del género si se proporciona */
        if (isset($validated['orden'])) {
            $videojuego->generos()->updateExistingPivot($generoId, [
                'orden' => $validated['orden'],
            ]);
        }

        /* Se obtiene el género actualizado ... */
        $generoActualizado = $videojuego->generos()
            ->wherePivot('id_genero', $generoId)
            ->first();

        /* ... y se envia como respuesta */
        return response()->json([
            'message' => 'Relación actualizada con éxito',
            'data'    => $generoActualizado,
        ], 200);
    }


    public function desasociarGenero(int $id, int $generoId): JsonResponse
    {
        /* Se obtiene el videojuego al que se quiere desasociar el género */
        $videojuego = Videojuego::with('generos')->findOrFail($id);

        /* Se verifica si el género está asociado al videojuego */
        $existe = $videojuego->generos
            ->contains('id_genero', $generoId);

        /* Si el género no está asociado, se devuelve un error */
        if (!$existe) {
            return response()->json([
                'error' => 'Este género no está asociado al videojuego',
            ], 404);
        }

        /* Se obtiene si el género es principal */
        $eraPrincipal = $videojuego->generos
            ->where('id_genero', $generoId)
            ->first()
            ->pivot
            ->es_principal;

        /* Se desasocia el género del videojuego */
        $videojuego->generos()->detach($generoId);
        $mensaje = 'Género desasociado del videojuego con éxito';

        /* Se verifica si el videojuego tiene otros géneros asociados y se notifica
           de que ya no tiene ningun genero principal */
        if ($eraPrincipal && $videojuego->generos()->count() > 0) {
            $mensaje .= '. Advertencia: el videojuego ya no tiene género principal';
        }

        /* Se devuelve un mensaje de éxito */
        return response()->json([
            'message' => $mensaje,
        ], 200);
    }

    public function videojuegosPorGenero(int $id): JsonResponse
    {
        $genero = Genero::with('videojuegos')->findOrFail($id);

        return response()->json([
            'message' => 'Videojuegos del género recuperados',
            'data'    => $genero->videojuegos,
        ], 200);
    }

    public function videojuegosPrincipalesPorGenero(int $id): JsonResponse
    {
        $genero = Genero::with('videojuegosPrincipales')->findOrFail($id);

        return response()->json([
            'message' => 'Videojuegos principales del género recuperados',
            'data'    => $genero->videojuegosPrincipales,
        ], 200);
    }
}
