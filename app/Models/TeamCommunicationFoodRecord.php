<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationFoodRecord extends Model
{
    protected $table = 'b0147_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'quantity_count', 'external_ref'];

    protected $casts = ['bill_total' => 'decimal:2'];
}
