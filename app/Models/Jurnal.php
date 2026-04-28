<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $table = 'journals';

    protected $fillable = ['date', 'description', 'reference'];

    public function entries()
    {
        return $this->hasMany(EntriJurnal::class);
    }
}
