<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['id', 'description', 'amount', 'category', 'spend_date', 'vendor_id', 'created_at', 'updated_at'];
}
