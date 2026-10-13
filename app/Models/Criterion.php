<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'name',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class, 'criterion_id');
    }
}