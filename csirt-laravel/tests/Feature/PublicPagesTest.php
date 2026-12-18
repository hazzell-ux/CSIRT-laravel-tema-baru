<?php

namespace Tests\Feature;

use App\Models\IncidentReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function laporan(array $ubah = []): array
    {
        return $ubah + [
            'pelapor' => 'Dinas Uji', 'tlp' => 'TLP:AMBER', 'kritikalitas' => 'P2',
            'jenis' => 'Phishing', 'kronologi' => 'Email palsu diterima staf.',
        ];
    }

    public function test_semua_halaman_publik_dapat_dibuka(): void
    {
        foreach (['beranda', 'profil', 'pantau', 'peringatan', 'edukasi', 'hubungi'] as $nama) {
            $this->get(route($nama))->assertOk();
        }
    }

    public function test_alamat_lama_html_dialihkan(): void
    {
        $this->get('/pantau.html')->assertStatus(301)->assertRedirect('/log-pengaduan');
    }

    public function test_laporan_insiden_tersimpan_dengan_nomor_otomatis(): void
    {
        $r = $this->postJson('/lapor', $this->laporan())->assertCreated();

        $this->assertDatabaseHas('incident_reports', ['instansi' => 'Dinas Uji', 'status' => 'pending', 'prioritas' => 'P2']);
        $this->assertMatchesRegularExpression('/^LP-\d{4}-0001$/', $r->json('code'));
    }

    public function test_laporan_tidak_valid_ditolak(): void
    {
        $this->postJson('/lapor', $this->laporan(['tlp' => 'NGAWUR']))->assertUnprocessable();
        $this->assertDatabaseCount('incident_reports', 0);
    }

    public function test_thread_forum_tersimpan(): void
    {
        $this->postJson('/forum', [
            'nama' => 'Budi', 'instansi' => 'Dinas A', 'email' => 'budi@example.id',
            'kategori' => 'Koordinasi', 'judul' => 'Judul uji', 'isi' => 'Isi thread uji.',
        ])->assertCreated();

        $this->assertDatabaseHas('forum_threads', ['judul' => 'Judul uji']);
    }

    public function test_log_pengaduan_menampilkan_data_dari_database(): void
    {
        IncidentReport::create([
            'tanggal' => '2026-11-01', 'instansi' => 'Instansi Uji', 'jenis' => 'Phishing',
            'prioritas' => 'P3', 'status' => 'selesai',
        ]);

        $this->get(route('pantau'))->assertOk()->assertSee('Instansi Uji');
    }
}
