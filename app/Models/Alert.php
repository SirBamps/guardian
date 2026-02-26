<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id',
        'medicine_id',
        'alert_type',
        'priority',
        'status',
        'days_until_expiry',
        'snooze_until',
        'snooze_reason',
        'processed_at',
        'processed_by'
    ];

    protected $casts = [
        'snooze_until' => 'datetime',
        'processed_at' => 'datetime',
        'days_until_expiry' => 'integer'
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'id');
    }
}
