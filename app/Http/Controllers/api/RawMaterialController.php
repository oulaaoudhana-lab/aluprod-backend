<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    public function index()
    {
        return response()->json(RawMaterial::all());
    }

    public function store(Request $request)
    {
        $material = RawMaterial::create($request->all());
        return response()->json($material, 201);
    }

    public function show($id)
    {
        return response()->json(RawMaterial::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $material = RawMaterial::findOrFail($id);
        $material->update($request->all());
        return response()->json($material);
    }

    public function destroy($id)
    {
        RawMaterial::findOrFail($id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}