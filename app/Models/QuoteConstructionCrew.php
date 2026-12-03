<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteConstructionCrew extends Model
{
    protected $table = 'b0270_crew';

    protected $fillable = ['role_title', 'station_name', 'skill_name', 'badge_code', 'crew_note', 'language_name'];

    protected $casts = [];
}
