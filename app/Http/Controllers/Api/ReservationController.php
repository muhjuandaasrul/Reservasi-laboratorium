<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    private const RELATIONS = ['user:id,name,nim', 'schedule.laboratory', 'equipment', 'usageLog'];

    public function index(Request $request)
    {
        $query = Reservation::with(self::RELATIONS)->latest();

        // Mahasiswa hanya melihat reservasinya sendiri.
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        return response()->json(['data' => $query->get()]);
    }

    public function store(ReservationRequest $request)
    {
        $schedule = Schedule::findOrFail($request->schedule_id);

        // Aturan bisnis 1: slot yang sudah disetujui tidak bisa direservasi lagi (anti-bentrok).
        if (Reservation::where('schedule_id', $schedule->id)->where('status', 'approved')->exists()) {
            return response()->json(['message' => 'Jadwal sudah dipesan dan disetujui untuk pengguna lain.'], 409);
        }

        // Satu pengguna tidak boleh punya reservasi aktif ganda pada slot yang sama.
        $duplicate = Reservation::where('schedule_id', $schedule->id)
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
        if ($duplicate) {
            return response()->json(['message' => 'Anda sudah memiliki reservasi aktif pada jadwal ini.'], 409);
        }

        // Peralatan harus milik lab yang sama dan jumlahnya tidak melebihi stok.
        $pivot = [];
        foreach ($request->input('equipment', []) as $i => $item) {
            $eq = Equipment::find($item['id']);
            if ($eq->laboratory_id !== $schedule->laboratory_id) {
                throw ValidationException::withMessages(["equipment.$i.id" => 'Peralatan bukan milik laboratorium pada jadwal ini.']);
            }
            if ($item['jumlah'] > $eq->jumlah) {
                throw ValidationException::withMessages(["equipment.$i.jumlah" => 'Jumlah melebihi stok peralatan.']);
            }
            $pivot[$eq->id] = ['jumlah' => $item['jumlah']];
        }

        $reservation = DB::transaction(function () use ($request, $schedule, $pivot) {
            $r = Reservation::create([
                'user_id' => $request->user()->id,
                'schedule_id' => $schedule->id,
                'keperluan' => $request->keperluan,
                'status' => 'pending',
            ]);
            $r->equipment()->attach($pivot);
            return $r;
        });

        return response()->json(['message' => 'Reservasi diajukan.', 'data' => $reservation->load(self::RELATIONS)], 201);
    }

    public function show(Request $request, Reservation $reservation)
    {
        $this->authorizeAccess($request, $reservation);
        return response()->json(['data' => $reservation->load(self::RELATIONS)]);
    }

    // Pembatalan = ubah status menjadi cancelled (hanya saat masih pending).
    public function destroy(Request $request, Reservation $reservation)
    {
        $this->authorizeAccess($request, $reservation);

        if ($reservation->status !== 'pending') {
            return response()->json(['message' => 'Hanya reservasi berstatus pending yang dapat dibatalkan.'], 409);
        }
        $reservation->update(['status' => 'cancelled']);
        return response()->noContent();
    }

    public function approve(Reservation $reservation)
    {
        if ($reservation->status !== 'pending') {
            return response()->json(['message' => 'Hanya reservasi pending yang dapat disetujui.'], 409);
        }

        $taken = Reservation::where('schedule_id', $reservation->schedule_id)
            ->where('status', 'approved')->exists();
        if ($taken) {
            return response()->json(['message' => 'Jadwal sudah disetujui untuk reservasi lain.'], 409);
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => 'approved']);

            // Reservasi pending lain pada slot yang sama otomatis ditolak.
            Reservation::where('schedule_id', $reservation->schedule_id)
                ->where('id', '!=', $reservation->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected', 'catatan_admin' => 'Jadwal telah disetujui untuk pemohon lain.']);
        });

        return response()->json(['message' => 'Reservasi disetujui.', 'data' => $reservation->fresh(self::RELATIONS)]);
    }

    public function reject(Request $request, Reservation $reservation)
    {
        $request->validate(['catatan_admin' => ['required', 'string', 'max:255']]);

        if ($reservation->status !== 'pending') {
            return response()->json(['message' => 'Hanya reservasi pending yang dapat ditolak.'], 409);
        }
        $reservation->update(['status' => 'rejected', 'catatan_admin' => $request->catatan_admin]);

        return response()->json(['message' => 'Reservasi ditolak.', 'data' => $reservation->fresh(self::RELATIONS)]);
    }

    private function authorizeAccess(Request $request, Reservation $reservation): void
    {
        if (! $request->user()->isAdmin() && $reservation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengakses reservasi ini.');
        }
    }
}
