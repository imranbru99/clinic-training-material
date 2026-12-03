<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialRecord extends Model
{
    protected $table = 'b0339_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'location_name', 'money_amount', 'tax_amount'];

    protected $casts = ['fee_amount' => 'decimal:2', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
