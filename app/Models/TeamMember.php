<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $guarded = [];

    public function getPhotoUrlAttribute(): string
    {
        return $this->foto ? asset($this->foto) : asset('img/radnet.png');
    }
    public function getInitialsAttribute(): string
    {
        $w = preg_split('/\s+/', trim($this->nama)) ?: [];
        return mb_strtoupper(mb_substr($w[0] ?? '', 0, 1) . mb_substr($w[1] ?? '', 0, 1));
    }
}
