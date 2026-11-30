<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaboratoryRequest;
use App\Models\Laboratory;

class LaboratoryController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Laboratory::withCount('schedules')->orderBy('nama')->get()]);
    }

    public function store(LaboratoryRequest $request)
    {
        $lab = Laboratory::create($request->validated());
        return response()->json(['message' => 'Laboratorium dibuat.', 'data' => $lab], 201);
    }

    public function show(Laboratory $laboratory)
    {
        return response()->json(['data' => $laboratory->load(['equipment', 'schedules'])]);
    }

    public function update(LaboratoryRequest $request, Laboratory $laboratory)
    {
        $laboratory->update($request->validated());
        return response()->json(['message' => 'Laboratorium diperbarui.', 'data' => $laboratory]);
    }

    public function destroy(Laboratory $laboratory)
    {
        if ($laboratory->schedules()->exists()) {
            return response()->json(['message' => 'Laboratorium masih memiliki jadwal, tidak dapat dihapus.'], 409);
        }
        $laboratory->delete();
        return response()->noContent(); // 204
    }
}
