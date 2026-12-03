<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialCrew extends Model
{
    protected $table = 'b0339_crew';

    protected $fillable = ['skill_name', 'review_on', 'crew_note', 'language_name', 'shift_name', 'hours_week'];

    protected $casts = ['review_on' => 'date'];
}
