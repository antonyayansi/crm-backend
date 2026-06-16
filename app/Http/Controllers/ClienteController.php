<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Cliente::query();

        if ($search = trim((string) $request->input('search', ''))) {
            $terms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);

            $query->where(function ($outer) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . $term . '%';

                    $outer->where(function ($inner) use ($like) {
                        $inner->where('nombres', 'like', $like)
                            ->orWhere('dni', 'like', $like)
                            ->orWhere('correo', 'like', $like)
                            ->orWhere('telefono', 'like', $like)
                            ->orWhere('cargo', 'like', $like)
                            ->orWhere('origen', 'like', $like)
                            ->orWhere('lugar', 'like', $like)
                            ->orWhere('situacion_obra', 'like', $like)
                            ->orWhere('horario_llamada', 'like', $like)
                            ->orWhere('comentarios', 'like', $like);
                    });
                }
            });
        }

        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = strtolower((string) $request->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['id', 'nombres', 'dni', 'correo', 'origen', 'created_at', 'updated_at'];

        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);

        $clientes = $query
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Cliente $cliente) => (new ClienteResource($cliente))->resolve());

        return response()->json($clientes->toArray());
    }

    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return response()->json([
            'message' => 'Cliente creado exitosamente',
            'data' => new ClienteResource($cliente),
        ], 201);
    }

    public function show(Cliente $cliente): ClienteResource
    {
        return new ClienteResource($cliente);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente): JsonResponse
    {
        $cliente->update($request->validated());

        return response()->json([
            'message' => 'Cliente actualizado exitosamente',
            'data' => new ClienteResource($cliente->fresh()),
        ]);
    }

    public function destroy(Cliente $cliente): JsonResponse
    {
        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado exitosamente',
        ]);
    }
}
