<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\UsageLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsageLogController extends Controller
{
    public function index(Request $request)
    {
        $query = UsageLog::with('reservation.schedule.laboratory', 'reservation.user:id,name,nim')->latest();

        if (! $request->user()->isAdmin()) {
            $query->whereHas('reservation', fn ($q) => $q->where('user_id', $request->user()->id));
        }
        return response()->json(['data' => $query->get()]);
    }

    // Mulai penggunaan lab: hanya untuk reservasi yang sudah disetujui.
    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            'catatan' => ['nullable', 'string'],
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);

        if (! $request->user()->isAdmin() && $reservation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mencatat penggunaan reservasi ini.');
        }
        if ($reservation->status !== 'approved') {
            return response()->json(['message' => 'Penggunaan hanya dapat dicatat untuk reservasi yang disetujui.'], 409);
        }
        if ($reservation->usageLog()->exists()) {
            return response()->json(['message' => 'Penggunaan untuk reservasi ini sudah dicatat.'], 409);
        }

        $log = UsageLog::create([
            'reservation_id' => $reservation->id,
            'waktu_mulai' => now(),
            'catatan' => $data['catatan'] ?? null,
        ]);

        return response()->json(['message' => 'Penggunaan laboratorium dimulai.', 'data' => $log], 201);
    }

    // Selesai penggunaan: reservasi berubah menjadi completed.
    public function finish(Request $request, UsageLog $usageLog)
    {
        $reservation = $usageLog->reservation;

        if (! $request->user()->isAdmin() && $reservation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengubah catatan ini.');
        }
        if ($usageLog->waktu_selesai) {
            return response()->json(['message' => 'Penggunaan sudah diselesaikan.'], 409);
        }

        DB::transaction(function () use ($usageLog, $reservation) {
            $usageLog->update(['waktu_selesai' => now()]);
            $reservation->update(['status' => 'completed']);
        });

        return response()->json(['message' => 'Penggunaan selesai.', 'data' => $usageLog->fresh()]);
    }
}
