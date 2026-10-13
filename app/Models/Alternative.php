<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    protected $table = 'alternatives';

    protected $fillable = [
        'name',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'alternative_id');
    }
}