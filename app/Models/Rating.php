<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rating extends Model
{
    use HasFactory;

    protected $table = 'ratings';

    public $timestamps = false;

    protected $fillable = [
        'response_id',
        'alternative_id',
        'criterion_id',
        'value',
    ];

    public function response()
    {
        return $this->belongsTo(Response::class);
    }

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}