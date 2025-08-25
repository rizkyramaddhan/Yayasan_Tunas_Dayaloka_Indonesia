<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['donor_name', 'amount', 'date', 'note', 'is_public'];
    protected $casts = ['date' => 'date', 'is_public' => 'boolean', 'amount' => 'integer'];
}
