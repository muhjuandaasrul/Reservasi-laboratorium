<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('laboratory:id,kode,nama')->orderBy('nama');

        if ($request->filled('laboratory_id')) {
            $query->where('laboratory_id', $request->laboratory_id);
        }
        return response()->json(['data' => $query->get()]);
    }

    public function store(\Illuminate\Http\Request $request)
    {
        return response()->json(['message' => 'Peralatan dibuat.', 'data' => \App\Models\Equipment::create($this->validated($request))], 201);
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Equipment $equipment)
    {
        $equipment->update($this->validated($request));
        return response()->json(['message' => 'Peralatan diperbarui.', 'data' => $equipment]);
    }

    public function destroy(\App\Models\Equipment $equipment)
    {
        if (\Illuminate\Support\Facades\DB::table('reservation_equipment')->where('equipment_id', $equipment->id)->exists()) {
            return response()->json(['message' => 'Peralatan sudah dipakai pada reservasi.'], 409);
        }
        $equipment->delete();
        return response()->noContent();
    }

    private function validated(\Illuminate\Http\Request $request): array
    {
        return $request->validate([
            'laboratory_id' => ['required', 'integer', 'exists:laboratories,id'],
            'nama' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);
    }
}
