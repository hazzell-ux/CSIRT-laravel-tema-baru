<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SopDocument extends Model
{
    protected $guarded = [];

    public function getUrlAttribute(): string { return asset($this->file); }
    public function getNamaFileAttribute(): string { return basename($this->file); }
    public function getUkuranAttribute(): string
    {
        $path = public_path($this->file);
        if (!is_file($path)) return '-';
        $kb = max(1, (int) ceil(filesize($path) / 1024));
        return $kb < 1024 ? $kb . ' KB' : number_format($kb / 1024, 1) . ' MB';
    }
}
