<?php
namespace Database\Seeders;
use App\Models\{Alert, Article, ForumThread, IncidentReport};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class DatabaseSeeder extends Seeder
{
    private function json(string $f): array { return json_decode(file_get_contents(database_path("seeders/data/$f")), true); }

    public function run(): void
    {
        $this->call([TeamSeeder::class, SopSeeder::class]);
        if (!IncidentReport::count()) {
            foreach (array_chunk($this->json('reports.json'), 50) as $chunk) {
                IncidentReport::insert(array_map(fn ($r) => $r + ['tlp' => null, 'kronologi' => null, 'ip' => null, 'created_at' => now(), 'updated_at' => now()], $chunk));
            }
        }
        foreach ($this->json('alerts.json') as $a) Alert::updateOrCreate(['slug' => $a['slug']], $a);
        if (!Article::count()) foreach ($this->json('articles.json') as $i => $a) Article::create($a + ['sort_order' => $i]);
        if (!ForumThread::count()) ForumThread::create([
            'nama' => 'Tim SOC', 'instansi' => 'Contoh Thread', 'email' => 'soc@example.id', 'kategori' => 'Koordinasi & SOP (TLP:GREEN)',
            'judul' => 'Panduan format log saat melaporkan indikasi web shell / RCE',
            'isi' => 'Sertakan stempel waktu, alamat IP sumber, path berkas terdampak, dan status mitigasi awal agar triase dapat berjalan cepat.',
        ]);
        $this->seedAdmin();
    }

    private function seedAdmin(): void
    {
        $email = config('csirt.admin.email');
        $password = config('csirt.admin.password');
        if (app()->isProduction() && $password === 'ganti-password-ini') {
            throw new \RuntimeException('Isi ADMIN_PASSWORD di .env sebelum menjalankan seeder di production.');
        }
        DB::table('users')->updateOrInsert(
            ['email' => $email],
            ['name' => 'Administrator', 'password' => Hash::make($password), 'is_admin' => 1, 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
