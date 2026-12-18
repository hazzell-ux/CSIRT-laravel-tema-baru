<?php

namespace Tests\Feature;

use App\Models\IncidentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function user(bool $admin): User
    {
        return User::forceCreate([
            'name' => 'Uji', 'email' => ($admin ? 'admin' : 'biasa') . '@example.test',
            'password' => 'rahasia-123', 'is_admin' => $admin,
        ]);
    }

    private function laporan(string $kode, string $instansi, string $status = 'pending', string $prioritas = 'P2', string $tanggal = '2026-11-10'): IncidentReport
    {
        return IncidentReport::create([
            'code' => $kode, 'tanggal' => $tanggal, 'instansi' => $instansi,
            'jenis' => 'Phishing', 'prioritas' => $prioritas, 'status' => $status,
        ]);
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_pengguna_biasa_tidak_boleh_masuk_admin(): void
    {
        $this->actingAs($this->user(false))->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_dapat_masuk_dan_password_salah_ditolak(): void
    {
        $this->user(true);

        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'admin@example.test', 'password' => 'rahasia-123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_dashboard_dapat_dibuka(): void
    {
        $this->actingAs($this->user(true))->get('/admin')->assertOk();
    }

    public function test_cari_dan_filter_laporan(): void
    {
        $this->laporan('LP-2026-0001', 'Universitas Airlangga', 'selesai');
        $this->laporan('LP-2026-0002', 'RSUD Dr. Soetomo', 'pending');
        $this->actingAs($this->user(true));

        $this->get('/admin/laporan?q=Airlangga')->assertSee('LP-2026-0001')->assertDontSee('LP-2026-0002');
        $this->get('/admin/laporan?status=pending')->assertSee('LP-2026-0002')->assertDontSee('LP-2026-0001');
        $this->get('/admin/laporan?dari=2026-11-11')->assertDontSee('LP-2026-0001');
    }

    public function test_sortir_semua_kolom_laporan_berjalan(): void
    {
        $this->laporan('LP-2026-0001', 'A', 'selesai', 'P1');
        $this->laporan('LP-2026-0002', 'B', 'pending', 'P3');
        $this->actingAs($this->user(true));

        foreach (['status', 'tanggal', 'jenis', 'prioritas', 'instansi'] as $kolom) {
            foreach (['asc', 'desc'] as $arah) {
                $this->get("/admin/laporan?sort=$kolom&dir=$arah")->assertOk();
            }
        }
    }

    public function test_status_laporan_dapat_diubah_dari_tabel(): void
    {
        $r = $this->laporan('LP-2026-0001', 'A');

        $this->actingAs($this->user(true))
            ->patch("/admin/laporan/{$r->id}/status", ['status' => 'selesai'])
            ->assertRedirect();

        $this->assertDatabaseHas('incident_reports', ['id' => $r->id, 'status' => 'selesai']);
    }

    public function test_ekspor_csv_menetralkan_rumus(): void
    {
        $this->laporan('LP-2026-0001', '=HYPERLINK("http://x")');

        $res = $this->actingAs($this->user(true))->get('/admin/laporan?export=csv')->assertOk();

        $this->assertStringContainsString("'=HYPERLINK", $res->streamedContent());
    }

    public function test_seeder_mengisi_data_awal(): void
    {
        $this->seed();

        $this->assertDatabaseCount('incident_reports', 122);
        $this->assertDatabaseCount('team_members', 3);
        $this->assertDatabaseCount('alerts', 3);
        $this->assertDatabaseCount('articles', 11);
        $this->assertDatabaseHas('users', ['email' => config('csirt.admin.email'), 'is_admin' => 1]);
    }
}
