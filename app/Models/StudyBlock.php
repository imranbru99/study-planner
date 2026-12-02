<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyBlock extends Model
{
    protected $table = 'study_blocks';

    protected $fillable = ['for_date', 'subject', 'minutes', 'chapter'];

    protected $casts = ['for_date' => 'date'];
}
