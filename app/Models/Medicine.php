<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id',
        'name',
        'type',
        'batch_number',
        'quantity',
        'unit_price',
        'expiry_date',
        'manufacturer',
        'store_number',
        'shelf_number',
        'is_resolved',
        'resolved_by',
        'resolved_date',
        'resolve_reason',
        'resolve_notes',
        'resolved_user_id'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'resolved_date' => 'datetime',
        'is_resolved' => 'boolean',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2'
    ];

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'medicine_id', 'id');
    }

    public function disposalLogs()
    {
        return $this->hasMany(DisposalLog::class, 'medicine_id', 'id');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_user_id');
    }
}
