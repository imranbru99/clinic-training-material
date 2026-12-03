<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialDiary extends Model
{
    protected $table = 'b0339_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'attachment_ref', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
