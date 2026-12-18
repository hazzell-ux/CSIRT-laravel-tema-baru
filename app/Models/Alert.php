<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $guarded = [];
    protected $casts = ['published_at' => 'date'];
    public function getColorAttribute(): string
    {
        return ['kritis' => '#DC2626', 'tinggi' => '#D97706'][$this->severity] ?? '#1D4ED8';
    }
}
