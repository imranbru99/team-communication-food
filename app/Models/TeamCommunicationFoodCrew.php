<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodCrew extends Model
{
    protected $table = 'b0147_crew';

    protected $fillable = ['crew_name', 'hours_week', 'overtime_ok', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
