<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposalLog extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'id',
        'medicine_id',
        'medicine_name',
        'batch_number',
        'quantity_disposed',
        'reason',
        'notes',
        'expiry_date',
        'disposed_by'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'disposed_at' => 'datetime',
        'quantity_disposed' => 'integer'
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'id');
    }
}
