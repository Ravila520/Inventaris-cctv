<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'technician_name',
        'activity_date',
        'activity_description',
        'remarks',
        'period',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];
}
