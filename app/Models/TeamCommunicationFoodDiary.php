<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodDiary extends Model
{
    protected $table = 'b0147_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'public_flag', 'diary_note', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
