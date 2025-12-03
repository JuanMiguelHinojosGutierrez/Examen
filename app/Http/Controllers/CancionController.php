<?php
 
namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Cancion;
 
class CancionController extends Controller
{
    public function show(){
        return response()->json(Cancion::with('cantantes')->get());
    }

    public function showOne(string $id){
        return response()->json(Cancion::with('cantantes')->findOrFail($id));
    }

    public function showAsc(){
        return response()->json(Cancion::with('cantantes')->orderBy('segundos', 'asc')->get());
    }

    public function showDesc(){
        return response()->json(Cancion::with('cantantes')->orderBy('segundos', 'desc')->get());
    }

    public function create(Request $request){
        $data = $request->validate([
            'nombre' => 'required|string',
            'cantante_id' => 'required',
            'segundos' => 'required|integer',
            'activo' => 'boolean',
        ]);

        $cancion = Cancion::create($data);
        return response->json($cancion);
    }

    public function update(Request $request, $id){
        $cancion = Cancion::findOrFail($id);
        $cancion->update($request->only([
            'nombre', 'cantante_id', 'segundos', 'activo'
        ]));
        return response()->json($cancion);
        
    }

    public function delete(string $id){
        $cancion = Cancion::findOrFail($id);
        $cancion->activo = false;
        $cancion->save();

        return response()->json(['message' => 'La canción ha sido desactivada']);
    }
}