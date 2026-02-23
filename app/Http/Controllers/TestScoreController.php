<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestScoreController extends Controller
{
    public function procesarPrueba(Request $request)
    {
        // 1. LÓGICA DE VALIDACIÓN
        // Comprobamos que los datos sean correctos antes de hacer nada
        $request->validate([
            'titulo' => 'required|min:3',
            'autor'  => 'required',
            'archivo_pdf' => 'required|mimes:pdf|max:2048', // Solo PDF y máximo 2MB
        ]);

        // 2. LÓGICA DE MENSAJE PERSONALIZADO (Lo que hicimos de Bach)
        $mensajeExtra = "Partitura recibida correctamente.";

        if (strtolower($request->autor) == 'bach') {
            $mensajeExtra = "¡Atención! Has subido una obra de un maestro del Barroco.";
        }

        // 3. LÓGICA DE ALMACENAMIENTO DE ARCHIVOS
        $ruta = null;
        if ($request->hasFile('archivo_pdf')) {
            // Creamos un nombre único usando el tiempo actual para que no se sobreescriban
            $nombreLimpio = time() . '_' . str_replace(' ', '_', $request->titulo) . '.pdf';
            $ruta = $request->file('archivo_pdf')->storeAs('partituras', $nombreLimpio, 'public');
        }

        // 4. RESPUESTA FINAL
        return response()->json([
            'status' => 'OK',
            'mensaje_personalizado' => $mensajeExtra,
            'resumen' => "Has guardado '{$request->titulo}' de {$request->autor}",
            'ruta_en_servidor' => $ruta
        ]);
    }
}
