<?php
namespace Database\Seeders;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        if (TeamMember::count()) return;
        foreach ([
            ['nama' => 'Darian Rizaluddin',  'foto' => 'img/team/darian-rizaluddin.jpg'],
            ['nama' => 'Novi Mustar Prihadi', 'foto' => 'img/photo_2026-11-26_19-37-22.jpg'],
            ['nama' => 'Dika Antoni Putra',   'foto' => 'img/photo_2026-11-26_19-37-19.jpg'],
        ] as $i => $m) TeamMember::create($m + ['urutan' => $i + 1]);
    }
}
