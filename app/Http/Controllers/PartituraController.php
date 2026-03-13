<?php

namespace App\Http\Controllers;

use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PartituraController extends Controller
{
    private const TIPOS_VALIDOS = [
        'Concierto',
        'Sonata',
        'Viola y piano',
        'Estudios',
        'Técnica',
        'Iniciación',
    ];


    // Se encarga de listar todas las partituras
    public function index()
    {
        $partituras = Partitura::query()
            ->where('user_id', Auth::id())
            ->with('tipo')
            ->orderBy('nombre')
            ->get();

        return response()->json($partituras);
    }


    // trara de mostrar una partitura especifica, si no la encuentra, devolverá un error 404
    public function show(Partitura $partitura)
    {
        return response()->json($partitura->load('tipo'));
    }

    // Crea una nueva partitura, validando los datos de entrada y
    // almacenando el PDF en el sistema de archivos.
    public function store(Request $request)
{
    $validated = $this->validateData($request, true);

    $validated['archivo_pdf'] = Storage::disk('public')->putFile('pdfs', $request->file('archivo_pdf'));

    $validated['user_id'] = Auth::id();

    $tipo = $this->syncTipoCatalogo($validated['tipo_partitura']);

    $validated['tipo_partitura_id'] = $tipo->id;

    unset($validated['tipo_partitura']);

    $partitura = Partitura::create($validated);

    return response()->json($partitura->load('tipo'), Response::HTTP_CREATED);
}


    // Actualiza una partitura existente, permitiendo cambiar su pdf, y eliminando el archivo anterior si es necesario.

    public function update(Request $request, Partitura $partitura)
    {
        $validated = $this->validateData($request, false);

        if ($request->hasFile('archivo_pdf')) {
            if ($partitura->archivo_pdf) {
                Storage::disk('public')->delete($partitura->archivo_pdf);
            }

            $validated['archivo_pdf'] = Storage::disk('public')->putFile('pdfs', $request->file('archivo_pdf'));
        }

        $this->syncTipoCatalogo($validated['tipo_partitura']);
        $partitura->update($validated);
        return response()->json($partitura->fresh()->load('tipo'));
    }


    // Funcion para eliminar una partitura, haciendo borrar el archivo pdf asociado en el sistema de archivos
    public function destroy(Partitura $partitura)
    {
        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }

        $partitura->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function pdf(Partitura $partitura)
    {
        if ($partitura->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $path = $partitura->archivo_pdf;
        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->response($path);
    }


    //Valida los datos comunes para crear o actualizar partituras
    private function validateData(Request $request, bool $isCreate): array
    {
        $rules = [
            'nombre' => ['required', 'string', 'max:255'],
            'compositor' => ['required', 'string', 'max:255'],
            'tipo_partitura' => ['required', 'string', Rule::in(self::TIPOS_VALIDOS)],
            'estante' => ['required', 'string', 'max:255'],
        ];

        $archivoRule = $isCreate ? ['required'] : ['sometimes'];
        $archivoRule = array_merge($archivoRule, ['file', 'mimes:pdf', 'max:20480']);

        $rules['archivo_pdf'] = $archivoRule;

        return $request->validate($rules);
    }


    // funcion para garantizar que el catalogo opcional tenga el tipo solicitado
    private function syncTipoCatalogo(string $nombre): TipoPartitura {
    return TipoPartitura::firstOrCreate(['nombre' => $nombre]);
}
}

