<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal' => 'date'];

    protected static function booted(): void
    {
        static::creating(function (self $m) {
            $m->tanggal ??= now();
            $y = \Illuminate\Support\Carbon::parse($m->tanggal)->year;
            if (!$m->code) {
                $last = static::where('code', 'like', "LP-$y-%")->max('code');
                $n = $last ? (int) substr($last, -4) + 1 : 1;
                $m->code = sprintf('LP-%d-%04d', $y, $n);
            }
        });
    }
}
