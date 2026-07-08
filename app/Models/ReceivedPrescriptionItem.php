<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedPrescriptionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'medicine_name',
        'quantity',
        'instruction',
        'dispense_status'
    ];

    public function prescription()
    {
        return $this->belongsTo(ReceivedPrescription::class, 'prescription_id');
    }
}
