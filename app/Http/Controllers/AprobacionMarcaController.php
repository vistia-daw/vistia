<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marca;

class AprobacionMarcaController extends Controller
{
   public function index(Request $request){
    $usuario = $request->user();

    if (!$usuario || $usuario->rol !== 'administrador') {
        abort(403);
    }

    $marcas = Marca::where('estado_marca', 'Pendiente')->get();

    return view('admin.pagina-solicitudes-marcas', ['marcas' => $marcas]);
}

    public function resolver(Request $request, int $id){
        $usuario = $request->user();

        if (!$usuario || $usuario->rol !== 'administrador') {
            abort(403);
        }

        $datos = $request->validate([
            'estado_marca' => 'required|in:Aprobada,Rechazada',
        ]);

        $actualizadas = Marca::where('id', $id)
            ->where('estado_marca', 'Pendiente')
            ->update(['estado_marca' => $datos['estado_marca']]);

        if ($actualizadas === 0) {
            abort(409, 'La solicitud ya no está pendiente.');
        }

        return redirect()->route('admin.solicitudes-marcas');
    }

}

