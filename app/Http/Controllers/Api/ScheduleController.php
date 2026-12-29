<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('laboratory')->orderBy('tanggal')->orderBy('jam_mulai');

        if ($request->filled('laboratory_id')) {
            $query->where('laboratory_id', $request->laboratory_id);
        }
        return response()->json(['data' => $query->get()]);
    }

    public function store(ScheduleRequest $request)
    {
        if ($this->overlaps($request->validated())) {
            return response()->json(['message' => 'Jadwal bentrok dengan jadwal lain pada laboratorium yang sama.'], 409);
        }
        $schedule = Schedule::create($request->validated());
        return response()->json(['message' => 'Jadwal dibuat.', 'data' => $schedule->load('laboratory')], 201);
    }

    public function show(Schedule $schedule)
    {
        return response()->json(['data' => $schedule->load('laboratory')]);
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        if ($this->overlaps($request->validated(), $schedule->id)) {
            return response()->json(['message' => 'Jadwal bentrok dengan jadwal lain pada laboratorium yang sama.'], 409);
        }
        $schedule->update($request->validated());
        return response()->json(['message' => 'Jadwal diperbarui.', 'data' => $schedule->load('laboratory')]);
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->reservations()->exists()) {
            return response()->json(['message' => 'Jadwal sudah memiliki reservasi, tidak dapat dihapus.'], 409);
        }
        $schedule->delete();
        return response()->noContent();
    }

    private function overlaps(array $data, ?int $ignoreId = null): bool
    {
        return Schedule::where('laboratory_id', $data['laboratory_id'])
            ->where('tanggal', $data['tanggal'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->get()
            ->contains(fn ($s) => Schedule::bentrok($data['jam_mulai'], $data['jam_selesai'], $s->jam_mulai, $s->jam_selesai));
    }
}
