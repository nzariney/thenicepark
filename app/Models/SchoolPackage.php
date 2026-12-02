<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'photo_path',
        'description',
        'price_per_participant',
        'facilities',
        'min_participants',
        'max_participants',
        'duration_minutes',
        'quota',
        'is_active',
    ];

    protected $casts = [
        'facilities' => 'array',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'school_package_id');
    }
}
