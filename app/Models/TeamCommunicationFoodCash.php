<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodCash extends Model
{
    protected $table = 'b0147_cash';

    protected $fillable = ['money_title', 'tax_amount', 'chase_on', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}
