<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hutang extends Model
{
    protected $table = 'debts';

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
