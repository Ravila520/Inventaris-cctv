<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CctvDevice extends Model
{
    use HasFactory;

    protected $table = 'cctv_devices';

    protected $fillable = [
        'camera_name',
        'ip_address',
        'area_zone',
        'device_model',
        'camera_type',
        'status',
        'last_checked',
        'image_path',
    ];

    /**
     * Scope query untuk mengurutkan alfabetis lokasi (area_zone) secara case-insensitive
     */
    public function scopeOrdered($query)
    {
        return $query->orderByRaw('LOWER(area_zone) ASC')->orderByRaw('LOWER(camera_name) ASC');
    }
}
