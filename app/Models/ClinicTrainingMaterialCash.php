<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialCash extends Model
{
    protected $table = 'b0339_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'money_note', 'issued_on', 'tax_amount'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
