<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivedPrescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_prescription_id',
        'patient_name',
        'status'
    ];

    public function items()
    {
        return $this->hasMany(ReceivedPrescriptionItem::class, 'prescription_id');
    }
}
