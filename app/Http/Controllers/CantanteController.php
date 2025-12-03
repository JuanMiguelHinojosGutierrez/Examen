<?php
 
namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Cantante;
 
class CantanteController extends Controller
{
    public function show(){
        return response()->json(Cantante::with('canciones')->get());
    }

    public function showOne(string $id){
        return response()->json(Cantante::with('canciones')->findOrFail($id));
    }

    public function create(Request $request){
        $data = $request->validate([
            'nombre_artistico' => 'required|string',
            'fecha_de_nacimiento' => 'required|date',
            'activo' => 'boolean',
        ]);

        $cantante = Cantante::create($data);
        return response()->json($cantante);
    }

    public function update(Request $request, $id){
        $cantante = Cantante::findOrFail($id);
        $cantante->update($request->only([
            'nombre_artistico', 'fecha_de_nacimiento', 'activo'
        ]));
        return response()->json($cantante);
        
    }

    public function delete(string $id){
        $cantante = Cantante::findOrFail($id);
        $cantante->activo = false;
        $cantante->save();

        return response()->json(['message' => 'El cantante ha sido desactivado']);
    }
}