<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'type', 'subtotal', 'tax', 'total', 'payment_status'];
}
