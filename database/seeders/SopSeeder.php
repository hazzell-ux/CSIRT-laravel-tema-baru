<?php
namespace Database\Seeders;
use App\Models\SopDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SopSeeder extends Seeder
{
    public function run(): void
    {
        if (SopDocument::count()) return;
        File::ensureDirectoryExists(public_path('uploads/sop'));
        foreach (json_decode(File::get(database_path('seeders/data/sop.json')), true) as $d) {
            File::copy(database_path('seeders/data/sop/' . $d['file']), public_path('uploads/sop/' . $d['file']));
            SopDocument::create(['file' => 'uploads/sop/' . $d['file']] + $d);
        }
    }
}
