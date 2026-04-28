<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
    protected $table = 'invoices';

    protected $fillable = ['invoice_number', 'type', 'subtotal', 'tax', 'total', 'payment_status'];
}
