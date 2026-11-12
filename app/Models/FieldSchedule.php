<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_id',
        'day',
        'open_time',
        'close_time',
        'peak_hour_price',
        'peak_start_time',
        'peak_end_time',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}