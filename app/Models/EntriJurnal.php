<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntriJurnal extends Model
{
    protected $table = 'journal_entries';

    protected $fillable = ['journal_id', 'account_id', 'debit', 'credit'];

    public function journal()
    {
        return $this->belongsTo(Jurnal::class);
    }

    public function account()
    {
        return $this->belongsTo(Akun::class);
    }
}
