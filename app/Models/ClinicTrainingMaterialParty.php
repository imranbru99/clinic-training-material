<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialParty extends Model
{
    protected $table = 'b0339_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'consent_on_file', 'contact_name', 'source_name'];

    protected $casts = ['consent_on_file' => 'boolean'];
}
