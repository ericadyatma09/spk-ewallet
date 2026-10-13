<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatrixValue extends Model
{
    protected $table = 'matrix_values';

    public $timestamps = false;

    protected $fillable = [
        'calculation_id',
        'alternative_id',
        'criterion_id',
        'value',
    ];

    public function calculation(): BelongsTo
    {
        return $this->belongsTo(Calculation::class);
    }
}
