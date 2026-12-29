<?php
namespace Tests\Feature;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ReservationTest extends TestCase
{
    use RefreshDatabase;
    protected bool $seed = true;
    private function as(string $email): static
    {
        $t = $this->postJson('/api/login', ['email' => $email, 'password' => 'password123'])->json('token');
        return $this->withToken($t);
    }
    public function test_mahasiswa_tidak_boleh_menambah_peralatan(): void
    {
        $data = ['laboratory_id' => 1, 'nama' => 'Kamera', 'jumlah' => 2];
        $this->as('mhs1@sirelab.test')->postJson('/api/equipment', $data)->assertForbidden();
    }
    public function test_admin_crud_peralatan(): void
    {
        $data = ['laboratory_id' => 1, 'nama' => 'Kamera', 'jumlah' => 2];
        $id = $this->as('admin@sirelab.test')->postJson('/api/equipment', $data)->assertCreated()->json('data.id');
        $this->putJson("/api/equipment/$id", ['jumlah' => 3] + $data)->assertOk();
        $this->deleteJson("/api/equipment/$id")->assertNoContent();
    }
    public function test_rekap_dan_pesan_indonesia(): void
    {
        $this->as('admin@sirelab.test')->getJson('/api/reservations?q=999')->assertJsonPath('rekap.pending', 1);
        $this->postJson('/api/schedules', [])->assertStatus(422)->assertJsonPath('errors.jam_mulai.0', 'jam mulai wajib diisi.');
    }
    public function test_u01_ajukan_jadwal_kosong(): void
    {
        $this->as('mhs2@sirelab.test')->postJson('/api/reservations', ['schedule_id' => 2, 'keperluan' => 'Uji'])->assertCreated()->assertJsonPath('data.status', 'pending');
    }
    public function test_u02_jadwal_yang_sudah_disetujui_ditolak(): void
    {
        Reservation::first()->update(['status' => 'approved']);
        $this->as('mhs2@sirelab.test')->postJson('/api/reservations', ['schedule_id' => 1, 'keperluan' => 'Uji'])->assertStatus(409);
        $this->assertDatabaseCount('reservations', 1);
    }
    public function test_u03_jam_terbalik(): void
    {
        $this->as('admin@sirelab.test')->postJson('/api/schedules', ['laboratory_id' => 1, 'tanggal' => now()->addWeek()->toDateString(), 'jam_mulai' => '11:00', 'jam_selesai' => '10:00'])->assertStatus(422)->assertJsonValidationErrors('jam_selesai');
    }
    public function test_u04_tanpa_token(): void { $this->getJson('/api/reservations')->assertUnauthorized(); }
    public function test_u05_mahasiswa_tidak_bisa_menyetujui(): void
    {
        $this->as('mhs1@sirelab.test')->patchJson('/api/reservations/1/approve')->assertForbidden();
        $this->assertDatabaseHas('reservations', ['id' => 1, 'status' => 'pending']);
    }
    public function test_u06_admin_menyetujui(): void
    {
        $this->as('admin@sirelab.test')->patchJson('/api/reservations/1/approve')->assertOk();
        $this->assertDatabaseHas('reservations', ['id' => 1, 'status' => 'approved']);
    }
    public function test_u07_pencarian_kosong(): void
    {
        $this->as('admin@sirelab.test')->getJson('/api/reservations?q=999')->assertOk()->assertJsonCount(0, 'data');
    }
    public function test_jadwal_berurutan_boleh_beririsan_ditolak(): void
    {
        $s = \App\Models\Schedule::find(1);
        $data = ['laboratory_id' => 1, 'tanggal' => \Illuminate\Support\Carbon::parse($s->tanggal)->toDateString()];
        $this->as('admin@sirelab.test')->postJson('/api/schedules', $data + ['jam_mulai' => '09:59', 'jam_selesai' => '11:00'])->assertStatus(409);
        $this->postJson('/api/schedules', $data + ['jam_mulai' => '12:00', 'jam_selesai' => '13:00'])->assertCreated();
    }
}
