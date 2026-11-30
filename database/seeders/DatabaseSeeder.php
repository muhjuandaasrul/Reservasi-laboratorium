<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Laboratory;
use App\Models\Reservation;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun dummy (password: password123)
        User::create(['name' => 'Admin Lab', 'email' => 'admin@sirelab.test', 'password' => 'password123', 'role' => 'admin']);
        $m1 = User::create(['name' => 'Mahasiswa Satu', 'email' => 'mhs1@sirelab.test', 'password' => 'password123', 'role' => 'mahasiswa', 'nim' => '2201001']);
        User::create(['name' => 'Mahasiswa Dua', 'email' => 'mhs2@sirelab.test', 'password' => 'password123', 'role' => 'mahasiswa', 'nim' => '2201002']);

        $lab1 = Laboratory::create(['kode' => 'LAB-KOM1', 'nama' => 'Laboratorium Komputer 1', 'lokasi' => 'Gedung A Lt.2', 'kapasitas' => 30, 'deskripsi' => 'Lab pemrograman dan basis data']);
        $lab2 = Laboratory::create(['kode' => 'LAB-JAR', 'nama' => 'Laboratorium Jaringan', 'lokasi' => 'Gedung B Lt.1', 'kapasitas' => 20, 'deskripsi' => 'Lab jaringan komputer']);

        Equipment::create(['laboratory_id' => $lab1->id, 'nama' => 'Proyektor', 'jumlah' => 1]);
        Equipment::create(['laboratory_id' => $lab1->id, 'nama' => 'PC Desktop', 'jumlah' => 30]);
        Equipment::create(['laboratory_id' => $lab2->id, 'nama' => 'Router Mikrotik', 'jumlah' => 10]);
        Equipment::create(['laboratory_id' => $lab2->id, 'nama' => 'Switch 24 Port', 'jumlah' => 5]);

        $s1 = Schedule::create(['laboratory_id' => $lab1->id, 'tanggal' => now()->addDays(2)->toDateString(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00']);
        Schedule::create(['laboratory_id' => $lab1->id, 'tanggal' => now()->addDays(2)->toDateString(), 'jam_mulai' => '10:00', 'jam_selesai' => '12:00']);
        Schedule::create(['laboratory_id' => $lab2->id, 'tanggal' => now()->addDays(3)->toDateString(), 'jam_mulai' => '13:00', 'jam_selesai' => '15:00']);

        $r = Reservation::create(['user_id' => $m1->id, 'schedule_id' => $s1->id, 'keperluan' => 'Praktikum Pengembangan Web']);
        $r->equipment()->attach(Equipment::where('nama', 'Proyektor')->first()->id, ['jumlah' => 1]);
    }
}
