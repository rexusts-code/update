<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'subject_name',
        'amount',
        'paid_amount',
        'due_date',
        'status',
        'note',
    ];
}
