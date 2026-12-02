<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodSupply extends Model
{
    protected $table = 'b0147_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'last_cost', 'lead_days', 'min_order'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
