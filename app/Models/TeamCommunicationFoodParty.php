<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodParty extends Model
{
    protected $table = 'b0147_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'since_on', 'money_amount'];

    protected $casts = ['since_on' => 'date', 'money_amount' => 'decimal:2'];
}
