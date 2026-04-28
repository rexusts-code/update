<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    protected $table = 'accounts';

    protected $fillable = ['code', 'name', 'category', 'initial_balance'];

    public function entries()
    {
        return $this->hasMany(EntriJurnal::class);
    }
}
