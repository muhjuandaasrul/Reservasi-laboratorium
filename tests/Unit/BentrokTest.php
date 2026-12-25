<?php
namespace Tests\Unit;
use App\Models\Schedule;
use PHPUnit\Framework\TestCase;
class BentrokTest extends TestCase
{
    public function test_jadwal_beririsan_dianggap_bentrok(): void
    {
        $this->assertTrue(Schedule::bentrok('09:00', '11:00', '08:00:00', '10:00:00'));
        $this->assertTrue(Schedule::bentrok('09:59', '11:00', '08:00', '10:00'));
    }
    public function test_jadwal_berurutan_tidak_bentrok(): void
    {
        $this->assertFalse(Schedule::bentrok('10:00', '11:00', '08:00', '10:00'));
        $this->assertFalse(Schedule::bentrok('10:01', '11:00', '08:00', '10:00'));
    }
}
